<?php

namespace App\Http\Controllers\Front\instructor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BookingController extends Controller
{
    public function all_bookings()
    {
        $this->expireOldBookings();

        $bookings = Booking::with('user')
            ->where('instructor_id', auth()->id())
            ->orderBy('date', 'desc')
            ->orderBy('from_time', 'desc')
            ->get();

        return view('instructor.booking.all-bookings', compact('bookings'));
    }

    protected function expireOldBookings()
    {
        $now = Carbon::now();

        Booking::where('status', 'pending')
            ->where(function ($query) use ($now) {
                $query->where('date', '<', $now->format('Y-m-d'))
                    ->orWhere(function ($q) use ($now) {
                        $q->where('date', $now->format('Y-m-d'))
                            ->where('to_time', '<', $now->format('H:i:s'));
                    });
            })
            ->update(['status' => 'expire']);
    }

    public function pending_bookings()
    {
        $bookings = Booking::with('user')
            ->where('instructor_id', auth()->id())
            ->where('status', 'pending')
            ->orderBy('date', 'desc')
            ->orderBy('from_time', 'desc')
            ->get();

        return view('instructor.booking.pending-bookings', compact('bookings'));
    }

    public function completed_bookings()
    {
        $bookings = Booking::with('user')
            ->where('instructor_id', auth()->id())
            ->where('status', 'completed')
            ->orderBy('date', 'desc')
            ->orderBy('from_time', 'desc')
            ->get();

        return view('instructor.booking.complete-bookings', compact('bookings'));
    }

    public function cancel_bookings()
    {
        $bookings = Booking::with('user')
            ->where('instructor_id', auth()->id())
            ->where('status', 'cancel')
            ->orderBy('date', 'desc')
            ->orderBy('from_time', 'desc')
            ->get();

        return view('instructor.booking.cancel-bookings', compact('bookings'));
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required',
        ]);

        $booking = Booking::where('id', $id)
            ->where('instructor_id', auth()->id())
            ->firstOrFail();

        $booking->status = $request->status;
        $booking->save();

        return redirect()->back()->with('success', 'Booking status updated successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = $request->status;

        if ($request->status === 'cancel' && $request->has('cancel_reason')) {
            $booking->cancel_reason = $request->cancel_reason;
        }

        $booking->save();

        return back()->with('success', 'Booking status updated successfully.');
    }





}
