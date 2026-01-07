<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingPayments;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function all_bookings(Request $request)
    {
        try {
            $query = Booking::with(['user:id,f_name,l_name,cell_phone,image', 'bookingPayments:id,booking_id,amount,due_date,status'])
                ->where('instructor_id', auth()->id())
                ->orderBy('date', 'desc')
                ->orderBy('from_time', 'desc');

            // Check if date parameter exists in the request
            if ($request->has('date') && $request->date) {
                $query->where('date', $request->date);
            }

            $data = $query->get(['id', 'user_id', 'instructor_id', 'date', 'from_time', 'to_time', 'status']);

            return response()->json([
                'status' => true,
                'message' => $request->has('date') ? 'Date-wise bookings fetched successfully.' : 'All bookings fetched successfully.',
                'data' => $data,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch bookings.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function booking_detail(Request $request, $id)
    {
        try {
            $bookings = $booking = Booking::with(['user:id,f_name,l_name,cell_phone,image', 'addOn:id,text', 'bookingPayments:id,booking_id,amount,due_date,status'])
                ->where('instructor_id', auth()->id())
                ->orderBy('date', 'desc')
                ->orderBy('from_time', 'desc')
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Booking detail fetched successfully.',
                'data' => $bookings,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found or an error occurred.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function go_to_pickup(Request $request, $id)
    {
        try {
            $request->validate([
                'start_lat' => 'required|numeric',
                'start_lng' => 'required|numeric',
            ]);

            $booking = Booking::where('id', $id)
                ->where('instructor_id', auth()->id())
                ->where('status', 'confirmed')
                ->firstOrFail();

            if ($booking->go_to_pickup_at) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already started pickup for this booking.',
                ], 400);
            }

            // Setup correct times
            $lessonStart = Carbon::parse($booking->date . ' ' . $booking->from_time, 'Asia/Karachi');
            $now = Carbon::now('Asia/Karachi');

            // Check if too early (more than 60 minutes before)
            if ($now->lt($lessonStart->copy()->subMinutes(60))) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pickup can only be started within 60 minutes before the lesson start time.',
                ], 400);
            }

            // Check if too late (more than 15 minutes after)
            if ($now->gt($lessonStart->copy()->addMinutes(15))) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pickup cannot be started after 15 minutes of the lesson start time.',
                ], 400);
            }

            // Valid time: update booking
            $booking->update([
                'start_lat' => $request->start_lat,
                'start_lng' => $request->start_lng,
                'go_to_pickup_at' => $now,
                'status' => 'go-to-pickup',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Instructor started pickup. Location, time, and status recorded.',
                'data' => $booking->fresh(),
            ]);

        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $ve->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to start pickup.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function arrived(Request $request, $id)
    {
        try {
            $booking = Booking::where('id', $id)
                ->where('instructor_id', auth()->id())
                ->where('status', 'go-to-pickup')
                ->firstOrFail();

            // Prevent duplicate arrival
            if ($booking->arrived_at) {
                return response()->json([
                    'success' => false,
                    'message' => 'You already marked this booking as arrived.',
                ], 400);
            }

            $now = Carbon::now('Asia/Karachi');
            $today = $now->toDateString();

            // Check if booking date is today
            if ($booking->date !== $today) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only mark arrival on the booking date.',
                ], 400);
            }

            $lessonStart = Carbon::parse($booking->date . ' ' . $booking->from_time, 'Asia/Karachi');

            // Check if instructor is late (more than 15 minutes after from_time)
            $isLate = $now->gt($lessonStart->copy()->addMinutes(15));

            // Save arrival
            $booking->update([
                'arrived_at' => $now,
                'status' => 'arrived',
            ]);

            return response()->json([
                'success' => true,
                'message' => $isLate ? 'Arrival recorded, but you are late.' : 'Arrival recorded successfully.',
                'data' => $booking->fresh(),
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while recording arrival.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function startLesson(Request $request, $id)
    {
        try {
            $booking = Booking::where('instructor_id', auth()->id())
                ->where('status', 'arrived')
                ->findOrFail($id);

            // Check if lesson already started
            if ($booking->lesson_started_at) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lesson has already started.'
                ], 400);
            }

            $now = Carbon::now('Asia/Karachi');
            $today = $now->toDateString();

            // Validate current date matches booking date
            if ($booking->date !== $today) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lesson can only be started on the booking date.',
                ], 400);
            }

            // Combine date and from_time
            $lessonStartTime = Carbon::parse($booking->date . ' ' . $booking->from_time, 'Asia/Karachi');

            // Don't allow starting lesson before from_time
            if ($now->lt($lessonStartTime)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lesson cannot be started before the scheduled time.',
                ], 400);
            }

            // Start lesson
            $booking->update([
                'lesson_started_at' => $now,
                'status' => 'lesson-start',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Lesson started successfully.',
                'booking' => $booking->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error starting lesson.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function endLesson(Request $request, $id)
    {
        try {
            $request->validate([
                'end_lat' => 'required|numeric',
                'end_lng' => 'required|numeric',
            ]);

            $booking = Booking::where('id', $id)
                ->where('instructor_id', auth()->id())
                ->where('status', 'lesson-start')
                ->firstOrFail();

            // Check if lesson already ended
            if ($booking->lesson_ended_at) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lesson has already been ended.',
                ], 400);
            }

            $now = Carbon::now('Asia/Karachi');
            $today = $now->toDateString();

            // Check if it's the booking date
            if ($booking->date !== $today) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lesson can only be ended on the scheduled booking date.',
                ], 400);
            }

            // Ensure lesson was actually started
            if (!$booking->lesson_started_at) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot end lesson that has not been started.',
                ], 400);
            }

            $startTime = Carbon::parse($booking->lesson_started_at, 'Asia/Karachi');
            $endTime = $now;

            // Calculate lesson duration
            $durationMinutes = $endTime->diffInMinutes($startTime);
            $durationTime = gmdate('H:i:s', $durationMinutes * 60);

            // Calculate km driven
            $kmDriven = null;
            if ($booking->start_lat && $booking->start_lng) {
                $kmDriven = $this->calculateDistance(
                    $booking->start_lat,
                    $booking->start_lng,
                    $request->end_lat,
                    $request->end_lng
                );
            }

            // Update booking with end info
            $booking->update([
                'end_lat' => $request->end_lat,
                'end_lng' => $request->end_lng,
                'lesson_ended_at' => $endTime,
                'status' => 'completed',
                'km_driven' => $kmDriven,
                'lesson_duration' => $durationTime,
            ]);

            // Wallet update
            $walletBalance = null;
            $payment = BookingPayments::where('booking_id', $booking->id)
                ->where('status', 'pending')
                ->first();

            if ($payment) {
                $amount = $payment->amount;

                $instructor = Instructor::find($booking->instructor_id);
                if ($instructor) {
                    $instructor->wallet += $amount;
                    $instructor->save();

                    $walletBalance = $instructor->wallet;
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Lesson ended. Time & distance calculated, wallet updated.',
                'data' => [
                    'duration_minutes' => $durationMinutes,
                    'km_driven' => $kmDriven,
                    'wallet' => $walletBalance,
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $ve->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to end lesson.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    //Helper Function To Calculate Km_Driven After Lesson End
    protected function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Radius of Earth in KM

        $lat1 = deg2rad($lat1);
        $lon1 = deg2rad($lon1);
        $lat2 = deg2rad($lat2);
        $lon2 = deg2rad($lon2);

        $dLat = $lat2 - $lat1;
        $dLon = $lon2 - $lon1;

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos($lat1) * cos($lat2) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;

        return round($distance, 2); // in kilometers
    }

    public function complete_bookings()
    {
        try {
            $bookings = Booking::with(['user:id,f_name,l_name,cell_phone,image', 'bookingPayments:id,booking_id,amount,due_date,status'])
                ->where('status', 'completed')
                ->where('instructor_id', auth()->id())
                ->orderBy('date', 'desc')
                ->orderBy('from_time', 'desc')
                ->get([
                    'id',
                    'user_id',
                    'instructor_id',
                    'from_time',
                    'to_time',
                    'lesson_duration',
                    'status',
                    'date'
                ])
                ->map(function ($booking) {
                    return [
                        'id' => $booking->id,
                        'date' => $booking->date,
                        'from_time' => $booking->from_time,
                        'to_time' => $booking->to_time,
                        'lesson_duration' => $booking->lesson_duration,
                        'status' => $booking->status,
                        'user' => $booking->user
                    ];
                });

            return response()->json([
                'status' => true,
                'message' => 'Bookings fetched successfully.',
                'data' => $bookings,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch bookings.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function change_bookingPayment_status(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'status' => 'required|in:pending,paid',
            'amount' => 'nullable|numeric|min:0',
        ]);

        try {
            // Ensure booking belongs to the instructor
            $booking = Booking::where('id', $request->booking_id)
                ->where('instructor_id', auth()->id())
                ->firstOrFail();

            $payment = BookingPayments::where('booking_id', $booking->id)->firstOrFail();

            // Use existing amount if none provided
            $amount = $request->amount ?? $payment->amount;

            // If already paid, prevent double update
            if ($payment->status === 'paid' && $request->status === 'paid') {
                return response()->json([
                    'status' => false,
                    'message' => 'This booking payment is already marked as paid.',
                ], 400);
            }

            // Update payment
            $payment->status = $request->status;
            $payment->amount = $amount;
            $payment->paid_at = $request->status === 'paid' ? now() : null;
            $payment->save();

            $walletBalance = null;

            // If status changed to 'paid', update instructor's wallet
            if ($request->status === 'paid') {
                $instructor = Instructor::find($booking->instructor_id);
                if ($instructor) {
                    $instructor->wallet += $amount;
                    $instructor->save();
                    $walletBalance = $instructor->wallet;
                }
            }

            return response()->json([
                'status' => true,
                'message' => "Payment status updated to {$request->status}.",
                'data' => [
                    'payment' => $payment,
                    'wallet_balance' => $walletBalance,
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update payment status.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function change_booking_status(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'cancel_reason' => 'required|string|max:255',
        ]);

        try {
            $booking = Booking::where('instructor_id', auth()->id())
                ->findOrFail($request->booking_id);

            if (in_array($booking->status, ['completed', 'cancel'])) {
                return response()->json([
                    'status' => false,
                    'message' => "This booking cannot be cancelled because it is already {$booking->status}.",
                ], 403);
            }

            $booking->update([
                'status' => 'cancel',
                'cancel_reason' => $request->cancel_reason,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Booking cancelled successfully.',
                'data' => $booking,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to cancel booking.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


}
