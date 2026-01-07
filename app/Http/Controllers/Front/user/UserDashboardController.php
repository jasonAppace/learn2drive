<?php

namespace App\Http\Controllers\Front\user;

use App\CentralLogics\Helpers;
use App\Events\NewMessageSent;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserDashboardController extends Controller
{

    public function user_profile()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    public function update_profile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'f_name' => 'required|string|max:255',
            'l_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'cell_phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user->f_name = $request->f_name;
        $user->l_name = $request->l_name;
        $user->email = $request->email;
        $user->cell_phone = $request->cell_phone;

        //  Handle Image Upload
        if ($request->hasFile('image')) {
            $extension = $request->file('image')->getClientOriginalExtension();
            $filename = Helpers::uploadImage('user-images', $extension, $request->file('image'));

            // get old image filename from DB (not accessor)
            $oldImage = $user->getRawOriginal('image');

            // remove old image if exists
            if ($oldImage && file_exists(public_path('storage/user-images/' . $oldImage))) {
                unlink(public_path('storage/user-images/' . $oldImage));
            }

            // save new filename
            $user->image = $filename;
        }


        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }


    public function user_bookings()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with(['instructor', 'package.addOns'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.bookings', compact('bookings'));
    }

    public function user_invoices()
    {
        $bookings = Booking::with(['bookingPayments'])->where('user_id', Auth::id())->get();
        return view('user.invoices', compact('bookings'));
    }

    public function user_chats($id)
    {
        $booking = Booking::with('user', 'instructor')->find($id);
        $messages = Message::with('sender')->where('booking_id', $id)->get();

        return view('user.chat', compact('messages', 'booking'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'message' => 'required|string|max:1000',
        ]);

        $user = auth('web')->user();

        $message = $user->sentMessages()->create([
            'booking_id' => $request->booking_id,
            'type' => 'text',
            'message' => $request->message,
        ]);

        event(new NewMessageSent($message));

        return back();
    }

    public function bookingView($id)
    {
        $booking = Booking::findOrFail($id);
        return view('user.booking-view', compact('booking'));
    }



}
