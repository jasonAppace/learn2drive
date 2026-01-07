<?php

namespace App\Http\Controllers\Front;

use App\Events\UserRegister;
use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Models\Package;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\CentralLogics\Helpers;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailVerify;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{

    public function register()
    {
        return view('auth.register');
    }

    public function instructor_register_index()
    {
        $packages = Package::with('addOns')->get();
        $zones = Zone::get();
        return view('auth.instructor-register', compact('packages', 'zones'));
    }

    public function user_register(Request $request)
    {
        // Validate the input
        $validate = $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
            'cell_phone' => 'required|string|max:13',
            'f_name' => 'required|string|max:255',
            'l_name' => 'required|string|max:255',
            'image' => 'required|file|max:255',
            'address' => 'required|string',
            'dob' => ['required', 'date', 'before_or_equal:' . now()->subYears(18)->format('Y-m-d')],
            'city' => 'required|string|max:255',
            'zip_code' => 'required|digits_between:4,10',
            'res_phone' => 'required|string|max:20',
            'guardian_name' => 'required|string|max:255',
            'school' => 'required|string|max:255',
            'news_source' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Name is required',
            'email.required' => 'Email is required',
            'password.required' => 'Password is required',
            'password.confirmed' => 'Password confirmation does not match',
        ]);

        $user = new User();
        $user->email = $request->email;
        $user->f_name = $request->f_name;
        $user->l_name = $request->l_name;
        $user->address = $request->address;
        $user->dob = $request->dob;
        $user->city = $request->city;
        $user->zip_code = $request->zip_code;
        $user->res_phone = $request->res_phone;
        $user->cell_phone = $request->cell_phone;
        $user->school = $request->school;
        $user->guardian_name = $request->guardian_name;
        $user->news_source = $request->news_source;
        $user->password = Hash::make($request->password);

        if ($request->hasFile('image')) {
            $imagePath = Helpers::uploadImage('user-images/', $request->file('image')->extension(), $request->file('image'));
            $user->image = $imagePath;
        }

        if ($user->save()) {
            $verificationUrl = URL::temporarySignedRoute(
                'verification.verify',
                now()->addMinutes(60),
                ['id' => $user->id]
            );

            event(new UserRegister($user));

            // Send the email with the verification URL
            Mail::to($user->email)->send(new EmailVerify($user, $verificationUrl));

            return redirect()->route('user.login')->with('success', 'You Had Register Successfully');
        } else {
            return redirect()->back()->with('error', 'Something went wrong. Please try again');
        }
    }

    public function instructor_register(Request $request)
    {
        $validate = $request->validate([
            'email' => 'required|email|max:255|unique:instructors,email',
            'f_name' => 'required|string|max:255',
            'l_name' => 'required|string|max:255',
            'image' => 'required|file|max:2048',
            'address' => 'required|string',
            'dob' => ['required', 'date', 'before_or_equal:' . now()->subYears(18)->format('Y-m-d')],
            'phone' => 'required|string|max:17',
            'license_number' => 'required|string|max:13',
            'license_expiry' => 'required|date',
            'issuing_authority' => 'required',
            'certification' => 'required',
            'experience_years' => 'required|string|max:255',
            'vehicle_type' => 'required',
            'specialization' => 'required',
            'zone_id' => 'required|exists:zones,id',
            'packages_pricing' => 'required',
            'license' => 'required|file|max:2048',
            'payment_method' => 'required',
            'bank_info' => 'required',
            'bank_account_info' => 'required|max:17',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'user_name.required' => 'Username is required',
            'email.required' => 'Email is required',
            'password.required' => 'Password is required',
            'password.confirmed' => 'Password confirmation does not match',
        ]);

        $user = new Instructor();
        $user->email = $request->email;
        $user->f_name = $request->f_name;
        $user->l_name = $request->l_name;
        $user->address = $request->address;
        $user->dob = $request->dob;
        $user->phone = $request->phone;
        $user->license_number = $request->license_number;
        $user->license_expiry = $request->license_expiry;
        $user->issuing_authority = $request->issuing_authority;
        $user->certification = $request->certification;
        $user->experience_years = $request->experience_years;
        $user->vehicle_type = $request->vehicle_type;
        $user->specialization = $request->specialization;
        $user->service_area = $request->service_area;
        $user->packages_pricing = $request->packages_pricing;
        $user->payment_method = $request->payment_method;
        $user->bank_info = $request->bank_info;
        $user->bank_account_info = $request->bank_account_info;
        $user->password = Hash::make($request->password);

        if ($request->hasFile('image')) {
            $imagePath = Helpers::uploadImage('instructor-images/', $request->file('image')->extension(), $request->file('image'));
            $user->image = $imagePath;
        }

        // Handle license file upload if needed (proof of identity)
        if ($request->hasFile('license')) {
            $licensePath = Helpers::uploadImage('instructor-license/', $request->file('license')->extension(), $request->file('license'));
            $user->license = $licensePath;
        }

        if ($user->save()) {
            $verificationUrl = URL::temporarySignedRoute(
                'verification.verify',
                now()->addMinutes(60),
                ['id' => $user->id]
            );

            event(new UserRegister($user));

            // Send the email with the verification URL
            Mail::to($user->email)->send(new EmailVerify($user, $verificationUrl));

            return redirect()->back()->with('success', 'You Had Register Successfully');
        } else {
            return redirect()->back()->with('error', 'Something went wrong. Please try again');
        }
    }

    public function user_login()
    {
        return view('auth.login');
    }

    public function login_action(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        // Try to log in as user (web guard)
        if (Auth::guard('web')->attempt($credentials)) {
            $user = Auth::guard('web')->user();

            // Check if email is verified
            if (is_null($user->email_verified_at)) {
                Auth::guard('web')->logout();
                return back()->withErrors([
                    'email' => 'Please verify your email address before logging in.',
                ])->withInput($request->only('email'));
            }

            $request->session()->regenerate();

            if ($user->is_admin == 1) {
                return redirect()->route('admin.index')->with('success', 'Admin login successful');
            } else {
                if ($request->session()->has('booking')) {
                    $booking = $request->session()->get('booking');
                    $booking['user_id'] = $user->id;
                    $request->session()->put('booking', $booking);

                    return redirect()->route('booking.confirm');
                }
                return redirect()->route('web.index')->with('success', 'Login successful');
            }
        }

        // Try to log in as instructor
        if (Auth::guard('instructor')->attempt($credentials)) {
            $instructor = Auth::guard('instructor')->user();
            if ($request->filled('device_token')) {
                $instructor->device_token = $request->device_token;
                $instructor->save();
            }
            $request->session()->regenerate();
            return redirect()->route('instructor.index')->with('success', 'Instructor login successful');
        }

        // If both fail
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email'));
    }

    public function verifyEmail(Request $request, $id)
    {
        // Check if the link has a valid signature
        if (!$request->hasValidSignature()) {
            abort(401, 'Invalid or expired verification link.');
        }

        // Find the user by ID
        $user = User::find($id);

        if (!$user) {
            return redirect()->route('user.login')->with('error', 'User not found.');
        }

        // Verify the email and save the timestamp
        $user->email_verified_at = now();
        $user->save();

        // Redirect back with success message
        return redirect()->route('user.login')->with('success', 'Your email has been verified. You can now log in.');
    }

    public function logout(Request $request)
    {

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('web.index')->with('success', 'Logged out successfully');

    }

    public function admin_logout(Request $request)
    {
        Auth::logout(); // Log out the user

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('web.index')->with('success', 'Logged out successfully');
    }

    public function instructor_logout(Request $request)
    {
        // return 'test';
        Auth::logout(); // Log out the user

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('web.index')->with('success', 'Logged out successfully');
    }


}
