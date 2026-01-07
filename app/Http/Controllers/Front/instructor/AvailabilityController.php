<?php

namespace App\Http\Controllers\Front\instructor;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Availability;
use App\Models\AvailabilityTimeSlot;
use App\Models\Booking;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AvailabilityController extends Controller
{

    // public function all_availability()
    // {
    //     $instructor = Instructor::with('availability.timeSlots')->findOrFail(auth()->user()->id);
    //     return view('instructor.availability.all-availability', compact('instructor'));
    // }

    public function all_availability(Request $request)
    {
        $instructor = Instructor::with('availability.timeSlots')->findOrFail(auth()->user()->id);

        // Get month and year from request or use current
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        // Validate month/year range
        $month = max(1, min(12, $month));
        $year = max(2020, min(2100, $year));

        // Get all dates with availability for the selected month
        $availableDates = $instructor->availability
            ->filter(function ($item) use ($month, $year) {
                return Carbon::parse($item->date)->month == $month &&
                    Carbon::parse($item->date)->year == $year;
            })
            ->pluck('date')
            ->toArray();

        return view('instructor.availability.all-availability', compact('instructor', 'availableDates', 'month', 'year'));
    }

    public function getAvailabilitySlots(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        try {
            $date = $request->query('date');
            // return response()->json($date);

            $instructor = Instructor::with([
                'availability' => function ($query) use ($date) {
                    $query->where('date', $date)->with([
                        'timeSlots',
                        'bookings' => function ($query) {
                            $query->whereNot('status', 'cancel')->with('user');
                        }
                    ]);
                }
            ])->findOrFail(auth()->id());

            $availabilities = $instructor->availability ?? collect();

            $slots = $availabilities->flatMap(function ($availability) {
                return $availability->timeSlots->map(function ($slot) use ($availability) {
                    // Find all bookings that overlap with the current time slot
                    $matchingBookings = $availability->bookings->filter(function ($booking) use ($slot) {
                        return $booking->from_time < $slot->to_time && $booking->to_time > $slot->from_time;
                    });

                    $isBooked = $matchingBookings->isNotEmpty();

                    return [
                        'from_time' => $slot->from_time,
                        'to_time' => $slot->to_time,
                        'availability_id' => $availability->id,
                        'availability_time_slot_id' => $slot->id,
                        'is_booked' => $isBooked,
                        'booking_details' => $isBooked ? $matchingBookings->map(function ($b) {
                            return [
                                'student_name' => $b->user->f_name . ' ' . $b->user->l_name ?? 'N/A',
                                'start_time' => $b->from_time,
                                'end_time' => $b->to_time,
                                'notes' => $b->notes ?? '',
                            ];
                        })->values() : null, // Use values() to reindex the collection
                    ];
                });
            });

            return response()->json($slots);

        } catch (\Exception $e) {
            Log::error("Error fetching availability slots: " . $e->getMessage());
            return response()->json([], 500);
        }
    }

    public function set_availability()
    {
        return view('instructor.availability.set-availability');
    }

    public function store_availability(Request $request)
    {
        $instructorId = Auth::guard('instructor')->id();

        $request->validate([
            'date' => 'required|date',
            'slots' => 'required|array|min:1',
            'slots.*.from' => 'required|date_format:H:i',
            'slots.*.to' => 'required|date_format:H:i|after:slots.*.from',
        ]);

        DB::beginTransaction();

        try {
            $submittedDate = $request->input('date');
            $submittedSlots = $request->input('slots');

            // Create or get existing availability record
            $availability = Availability::firstOrCreate([
                'instructor_id' => $instructorId,
                'date' => $submittedDate,
            ], [
                'user_id' => null,
            ]);

            foreach ($submittedSlots as $slot) {
                $from = $slot['from'];
                $to = $slot['to'];

                // Check if this slot already exists or overlaps with existing one
                $overlap = AvailabilityTimeSlot::where('availability_id', $availability->id)
                    ->where(function ($query) use ($from, $to) {
                        $query->where(function ($q) use ($from, $to) {
                            $q->where('from_time', '<', $to)
                                ->where('to_time', '>', $from);
                        });
                    })
                    ->exists();

                if ($overlap) {
                    DB::rollBack();
                    return redirect()->back()->withErrors([
                        'error' => "This time slot ($from - $to) already exists or overlaps with another.",
                    ])->withInput();
                }

                AvailabilityTimeSlot::create([
                    'availability_id' => $availability->id,
                    'from_time' => $from,
                    'to_time' => $to,
                ]);
            }

            DB::commit();

            return redirect()->route('all.availability')->with('success', 'Availability saved successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Something went wrong.'])->withInput();
        }
    }

    public function edit_availability($id)
    {
        $availability = Availability::with('timeSlots')
            ->where('instructor_id', auth()->id())
            ->findOrFail($id);

        return view('instructor.availability.edit-availability', compact('availability'));
    }

    public function update_availability(Request $request, $id)
    {
        $availability = Availability::where('instructor_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'date' => 'required|date',
            'time_slots' => 'required|array|min:1',
            'time_slots.*.from_time' => 'required',
            'time_slots.*.to_time' => 'required',
        ]);

        // Validate from < to for each slot
        foreach ($validated['time_slots'] as $slot) {
            if (strtotime($slot['from_time']) >= strtotime($slot['to_time'])) {
                return redirect()->back()->withErrors([
                    'error' => "Slot from time ({$slot['from_time']}) must be before to time ({$slot['to_time']})."
                ])->withInput();
            }
        }

        // First validate all slots against each other
        $slots = collect($validated['time_slots']);

        foreach ($slots as $i => $slot1) {
            foreach ($slots as $j => $slot2) {
                if ($i >= $j)
                    continue; // Skip self and duplicate comparisons

                $start1 = strtotime($slot1['from_time']);
                $end1 = strtotime($slot1['to_time']);
                $start2 = strtotime($slot2['from_time']);
                $end2 = strtotime($slot2['to_time']);

                if (max($start1, $start2) < min($end1, $end2)) {
                    return redirect()->back()->withErrors([
                        'error' => "Time slots overlap between {$slot1['from_time']}-{$slot1['to_time']} and {$slot2['from_time']}-{$slot2['to_time']}"
                    ])->withInput();
                }
            }
        }

        DB::beginTransaction();

        try {
            $availability->update(['date' => $validated['date']]);

            // Get all existing slots
            $existingSlotIds = $availability->timeSlots->pluck('id')->toArray();
            $submittedSlotIds = collect($validated['time_slots'])
                ->pluck('id')
                ->filter()
                ->toArray();

            // Delete slots not in the request
            $slotsToDelete = array_diff($existingSlotIds, $submittedSlotIds);
            if (!empty($slotsToDelete)) {
                AvailabilityTimeSlot::whereIn('id', $slotsToDelete)->delete();
            }

            // Update or create slots
            foreach ($validated['time_slots'] as $slotData) {
                if (!empty($slotData['id'])) {
                    $slot = AvailabilityTimeSlot::find($slotData['id']);
                    if ($slot) {
                        $slot->update([
                            'from_time' => $slotData['from_time'],
                            'to_time' => $slotData['to_time'],
                        ]);
                    }
                } else {
                    AvailabilityTimeSlot::create([
                        'availability_id' => $availability->id,
                        'from_time' => $slotData['from_time'],
                        'to_time' => $slotData['to_time'],
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('all.availability')->with('success', 'Availability updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Something went wrong.'])->withInput();
        }
    }




    // This Commented Code Is To Store Instructor Availability Day Wise

    // public function store_availability(Request $request)
    // {
    //     $request->validate([
    //         'availability' => 'required|array',
    //     ]);

    //     $instructorId = Auth::id();

    //     DB::beginTransaction();

    //     try {
    //         foreach ($request->availability as $day => $slots) {
    //             if (!empty($slots)) {
    //                 $dayName = strtolower($day);
    //                 $dayDate = Carbon::now()->startOfWeek()->addDays($this->getDayIndex($dayName))->toDateString();

    //                 // Create or get availability for this day
    //                 $availability = Availability::firstOrCreate(
    //                     [
    //                         'instructor_id' => $instructorId,
    //                         'day_name' => $dayName,
    //                     ],
    //                     [
    //                         'date' => $dayDate,
    //                     ]
    //                 );

    //                 $submittedSlotIds = [];

    //                 foreach ($slots as $slot) {
    //                     if (!empty($slot['from']) && !empty($slot['to'])) {
    //                         $from = $slot['from'];
    //                         $to = $slot['to'];

    //                         $overlap = AvailabilityTimeSlot::where('availability_id', $availability->id)
    //                             ->where(function ($query) use ($from, $to) {
    //                                 $query->where(function ($q) use ($from, $to) {
    //                                     $q->where('from_time', '<', $to)
    //                                         ->where('to_time', '>', $from);
    //                                 });
    //                             })
    //                             ->exists();

    //                         if ($overlap) {
    //                             DB::rollBack();
    //                             return redirect()->back()->withErrors([
    //                                 'error' => "You have already added this time slot or it overlaps with an existing one ($from - $to)."
    //                             ]);
    //                         }

    //                         $newSlot = AvailabilityTimeSlot::create([
    //                             'availability_id' => $availability->id,
    //                             'from_time' => $from,
    //                             'to_time' => $to,
    //                         ]);

    //                         $submittedSlotIds[] = $newSlot->id;
    //                     }
    //                 }

    //             }
    //         }

    //         DB::commit();
    //         return redirect()->back()->with('success', 'Weekly availability saved successfully.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return redirect()->back()->with('error', 'Failed to save availability: ' . $e->getMessage());
    //     }
    // }

    // private function getDayIndex($dayName)
    // {
    //     $days = [
    //         'monday' => 0,
    //         'tuesday' => 1,
    //         'wednesday' => 2,
    //         'thursday' => 3,
    //         'friday' => 4,
    //         'saturday' => 5,
    //         'sunday' => 6,
    //     ];

    //     return $days[$dayName] ?? 0;
    // }



    // public function update_availability(Request $request, $id)
    // {
    //     $request->validate([
    //         'time_slots' => 'required|array',
    //     ]);

    //     DB::beginTransaction();

    //     try {
    //         $availability = Availability::where('instructor_id', auth()->id())->findOrFail($id);

    //         $dayName = $availability->day_name;
    //         $dayDate = Carbon::now()->startOfWeek()->addDays($this->getDayIndex($dayName))->toDateString();


    //         // Update day and date
    //         $availability->update([
    //             'day_name' => $dayName,
    //             'date' => $dayDate,
    //         ]);

    //         $submittedSlotIds = [];

    //         foreach ($request->time_slots as $slot) {
    //             if (!empty($slot['from_time']) && !empty($slot['to_time'])) {
    //                 if (isset($slot['id'])) {
    //                     // Update existing slot
    //                     $existingSlot = AvailabilityTimeSlot::where('availability_id', $availability->id)
    //                         ->where('id', $slot['id'])
    //                         ->first();

    //                     if ($existingSlot) {
    //                         $existingSlot->update([
    //                             'from_time' => $slot['from_time'],
    //                             'to_time' => $slot['to_time'],
    //                         ]);
    //                         $submittedSlotIds[] = $existingSlot->id;
    //                     }
    //                 } else {
    //                     // Create new slot
    //                     $newSlot = AvailabilityTimeSlot::create([
    //                         'availability_id' => $availability->id,
    //                         'from_time' => $slot['from_time'],
    //                         'to_time' => $slot['to_time'],
    //                     ]);
    //                     $submittedSlotIds[] = $newSlot->id;
    //                 }
    //             }
    //         }

    //         // Remove any slots that were not re-submitted
    //         AvailabilityTimeSlot::where('availability_id', $availability->id)
    //             ->whereNotIn('id', $submittedSlotIds)
    //             ->delete();

    //         DB::commit();
    //         return redirect()->back()->with('success', 'Availability updated successfully.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return redirect()->back()->with('error', 'Failed to update availability: ' . $e->getMessage());
    //     }
    // }



}
