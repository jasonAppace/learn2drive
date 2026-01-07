<?php

namespace App\Http\Controllers\Api;

use App\CentralLogics\Helpers;
use App\Events\MessageSent;
use App\Events\NewMessageSent;
use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'type' => 'required|in:text,image',
            'message' => 'required_if:type,text|string',
            'image' => 'required_if:type,image|image',
        ]);

        $sender = Auth::guard('instructorApi')->user();
        // return $sender;
        if ($request->type === 'image') {
            $messageContent = Helpers::uploadImage('chat-images/', $request->file('image')->extension(), $request->file('image'));
        } else {
            $messageContent = $request->message;
        }

        $message = $sender->sentMessages()->create([
            'booking_id' => $request->booking_id,
            'type' => $request->type,
            'message' => $messageContent,
        ]);

        event(new NewMessageSent($message));

        
        return response()->json(['status' => true, 'message' => $message]);
    }
    public function allMessage($id)
    {
        $messages = Message::with('sender:id,f_name,l_name,image')->where('booking_id', $id)->get();
        return response()->json([
                'success' => true,
                'data' => $messages,
                'message' => 'Messages retrieved successfully',
            ]);
    }
}
