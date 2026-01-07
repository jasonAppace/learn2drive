<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingPayments;
use App\Models\Instructor;
use Illuminate\Http\Request;

class WorkHistoryController extends Controller
{
    public function instructor_work_history($month = null, $date = null)
    {
        try {
            $instructorId = auth()->id();

            // Base query: completed bookings of this instructor
            $bookingQuery = Booking::with([
                'user:id,f_name,l_name,cell_phone',
                'bookingPayments' => function ($q) {
                    $q->where('status', 'paid');
                }
            ])
                ->where('instructor_id', $instructorId)
                ->where('status', 'completed');

            if ($month) {
                $bookingQuery->whereMonth('date', $month);
            }

            if ($date) {
                $bookingQuery->whereDay('date', $date);
            }

            $completedBookings = $bookingQuery->get();

            // Total KM
            $totalKm = $completedBookings->sum(function ($booking) {
                return floatval($booking->km_driven);
            });

            // Total Hours
            $totalHours = $completedBookings->sum(function ($booking) {
                $from = \Carbon\Carbon::parse($booking->from_time);
                $to = \Carbon\Carbon::parse($booking->to_time);
                return $to->diffInMinutes($from) / 60;
            });

            // Lessons Count
            $totalLessons = $completedBookings->count();

            // Filter Payment History based on same conditions
            $paymentHistory = BookingPayments::with(['booking.user:id,f_name,l_name,cell_phone'])
                ->where('status', 'paid')
                ->whereHas('booking', function ($q) use ($instructorId, $month, $date) {
                    $q->where('instructor_id', $instructorId)
                        ->where('status', 'completed');

                    if ($month) {
                        $q->whereMonth('date', $month);
                    }
                    if ($date) {
                        $q->whereDay('date', $date);
                    }
                })
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($payment) {
                    return [
                        'booking_id' => $payment->booking_id,
                        'amount' => $payment->amount,
                        'due_date' => $payment->due_date,
                        'paid_at' => $payment->paid_at,
                        'status' => $payment->status,
                        'user_name' => $payment->booking->user->f_name . ' ' . $payment->booking->user->l_name,
                        'user_phone' => $payment->booking->user->cell_phone,
                    ];
                });

            return response()->json([
                'status' => true,
                'message' => 'Work history fetched successfully.',
                'filter' => [
                    'month' => $month,
                    'date' => $date,
                ],
                'data' => [
                    'total_km_driven' => round($totalKm, 2),
                    'total_hours_worked' => round($totalHours, 2),
                    'total_lessons_completed' => $totalLessons,
                    'booking_history' => $completedBookings,
                    'payment_history' => $paymentHistory,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch work history.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function instructorWallet()
    {
        try {
            $instructor = Instructor::select('id', 'f_name', 'l_name', 'wallet')
                ->where('id', auth()->id())
                ->firstOrFail();

            return response()->json([
                'status' => true,
                'message' => 'Instructor wallet fetched successfully.',
                'data' => $instructor,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch instructor wallet.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }




}
