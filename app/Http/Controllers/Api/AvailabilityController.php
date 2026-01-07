<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Availability;
use App\Models\AvailabilityTimeSlot;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class AvailabilityController extends Controller
{
    public function all_availability(Request $request)
    {
        try {
            $instructorId = auth()->id();

            $date = $request->query('date');

            $query = Availability::with('timeSlots')
                ->where('instructor_id', $instructorId);

            if ($date) {
                $query->whereDate('date', $date);
            }

            $availabilities = $query->get();

            // Format response data
            $data = $availabilities->map(function ($availability) {
                return [
                    'date' => $availability->date,
                    'availability_id' => $availability->id,
                    'slots' => $availability->timeSlots->map(function ($slot) {
                        return [
                            'id' => $slot->id,
                            'from' => $slot->from_time,
                            'to' => $slot->to_time,
                        ];
                    }),
                ];
            });

            return response()->json([
                'status' => true,
                'message' => 'Availability with time slots fetched successfully.',
                'data' => $data,
                'date' => $date,
                // 'year' => $year,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch availability.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store_availability(Request $request)
    {
        $instructorId = auth()->id();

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

            $availability = Availability::firstOrCreate([
                'instructor_id' => $instructorId,
                'date' => $submittedDate,
            ], [
                'user_id' => null,
            ]);

            foreach ($submittedSlots as $slot) {
                $from = $slot['from'];
                $to = $slot['to'];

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
                    return response()->json([
                        'status' => false,
                        'message' => "Time slot ($from - $to) overlaps with existing slot.",
                    ], 400);
                }

                AvailabilityTimeSlot::create([
                    'availability_id' => $availability->id,
                    'from_time' => $from,
                    'to_time' => $to,
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Availability saved successfully.',
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while saving availability.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update_availability(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'availability_id' => 'required|exists:availabilities,id',
                'date' => 'required|date',
                'slots' => 'required|array|min:1',
                'slots.*.from' => 'required|date_format:H:i',
                'slots.*.to' => 'required|date_format:H:i',
            ], [
                'availability_id.required' => 'Availability ID is required.',
                'availability_id.exists' => 'The selected availability ID does not exist.',
                'date.required' => 'Date is required.',
                'date.date' => 'Date must be a valid date.',
                'slots.required' => 'At least one time slot is required.',
                'slots.*.from.required' => 'Slot start time is required.',
                'slots.*.from.date_format' => 'Slot start time must be in H:i format.',
                'slots.*.to.required' => 'Slot end time is required.',
                'slots.*.to.date_format' => 'Slot end time must be in H:i format.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $validated = $validator->validated();

            $availability = Availability::where('instructor_id', auth()->id())
                ->findOrFail($validated['availability_id']);

            // Validate time logic
            foreach ($validated['slots'] as $slot) {
                if (strtotime($slot['from']) >= strtotime($slot['to'])) {
                    return response()->json([
                        'status' => false,
                        'message' => "Slot start time ({$slot['from']}) must be before end time ({$slot['to']})."
                    ], 400);
                }
            }

            // Validate overlaps
            $slots = collect($validated['slots']);
            foreach ($slots as $i => $slot1) {
                foreach ($slots as $j => $slot2) {
                    if ($i >= $j)
                        continue;

                    $start1 = strtotime($slot1['from']);
                    $end1 = strtotime($slot1['to']);
                    $start2 = strtotime($slot2['from']);
                    $end2 = strtotime($slot2['to']);

                    if (max($start1, $start2) < min($end1, $end2)) {
                        return response()->json([
                            'status' => false,
                            'message' => "Slots overlap: {$slot1['from']}–{$slot1['to']} and {$slot2['from']}–{$slot2['to']}"
                        ], 400);
                    }
                }
            }

            DB::beginTransaction();

            $availability->update(['date' => $validated['date']]);

            $existingSlotIds = $availability->timeSlots->pluck('id')->toArray();
            $submittedSlotIds = collect($validated['slots'])->pluck('id')->filter()->toArray();

            // Delete removed slots
            $toDelete = array_diff($existingSlotIds, $submittedSlotIds);
            if (!empty($toDelete)) {
                AvailabilityTimeSlot::whereIn('id', $toDelete)->delete();
            }

            // Create or update slots
            foreach ($validated['slots'] as $slot) {
                if (isset($slot['id'])) {
                    $existing = AvailabilityTimeSlot::where('id', $slot['id'])
                        ->where('availability_id', $availability->id)
                        ->first();

                    if ($existing) {
                        $existing->update([
                            'from_time' => $slot['from'],
                            'to_time' => $slot['to'],
                        ]);
                    }
                } else {
                    AvailabilityTimeSlot::create([
                        'availability_id' => $availability->id,
                        'from_time' => $slot['from'],
                        'to_time' => $slot['to'],
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Availability updated successfully.',
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while updating availability.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


}
