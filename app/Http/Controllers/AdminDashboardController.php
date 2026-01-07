<?php

namespace App\Http\Controllers;

use App\CentralLogics\Helpers;
use App\Models\Appointment;
use App\Models\Availability;
use App\Models\AvailabilityTimeSlot;
use App\Models\Booking;
use App\Models\Instructor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminDashboardController extends Controller
{
    public function admin_index()
    {
        $userCount = User::where('is_admin', 0)->count();
        $scheduleCount = AvailabilityTimeSlot::count();

        return view('admin.index', compact('userCount','scheduleCount'));
    }

    public function edit_admin_profile()
    {
        $admin = Auth::user();
        return view('admin.update-admin-profile', compact('admin'));
    }

    public function update_admin_profile(Request $request)
    {
        $admin = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $admin->id,
            'password' => 'nullable|string|min:6|confirmed',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);


        if ($request->filled('name') && $request->name !== $admin->name) {
            $admin->name = $request->name;
        }

        if ($request->filled('email') && $request->email !== $admin->email) {
            $admin->email = $request->email;
        }


        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }


        if ($request->hasFile('image')) {
            if ($admin->image && file_exists(public_path('user-image/' . $admin->image))) {
                unlink(public_path('user-image/' . $admin->image));
            }

            $imagePath = Helpers::uploadImage('user-image/', $request->file('image')->extension(), $request->file('image'));
            $admin->image = $imagePath;
        }

        $admin->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
    public function all_users()
    {
        $users = User::where('is_admin', 0)->get();
        return view('admin.user.all-user', compact('users'));
    }
    public function users_detail($id)
    {
        $user = User::with('bookings')->findOrFail($id);
        return view('admin.user.user-detail', compact('user'));
    }

    public function all_instructor()
    {
        $instructors = Instructor::get();
        return view('admin.instructor.all-instructor', compact('instructors'));
    }
    public function instructor_detail($id)
    {
        $instructor = Instructor::with('availability.timeSlots')->findOrFail($id);
        return view('admin.instructor.instructor-detail', compact('instructor'));
    }

    public function all_user_bookings()
    {
        $bookings = Booking::with('user', 'instructor')->get();
        $instructors = Instructor::all();
        return view('admin.appointment.all-bookings', compact('bookings', 'instructors'));
    }

    public function all_instructor_schedules()
    {
        $schedules = Availability::with('timeSlots', 'instructor')->get();
        return view('admin.schedule.all-schedule', compact('schedules'));
    }

}
