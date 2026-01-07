<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Booking;
use App\Models\Message;
use Illuminate\Http\Request;

class ChatController extends Controller
{

    public function adminChatView($booking_id)
    {
        $booking = Booking::with('user', 'instructor')->find($booking_id);
        $messages = Message::with('sender')->where('booking_id', $booking_id)->get();

        return view('admin.chat.chat-view', compact('booking','messages'));
    }


}
