<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function assignInstructor(Request $request, Booking $booking)
    {
        $request->validate([
            'instructor_id' => 'required|exists:instructors,id',
        ]);

        $booking->update([
            'instructor_id' => $request->instructor_id,
            'status' => 'pending', 
            'cancel_reason' => null
        ]);

        return back()->with('success', 'Instructor reassigned successfully.');
    }




}
