<?php

namespace App\Http\Controllers\Api;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Mail\PasswordReset;
use App\Mail\SendCodeResetPassword;
use App\Models\Instructor;
use App\Models\User;
use App\Models\UserPasswordResetOtp;
use App\Notifications\OtpVerificationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('instructors', 'email')->whereNull('deleted_at')
            ],
            'f_name' => 'required|string|max:255',
            'l_name' => 'required|string|max:255',
            'image' => 'required|file|mimes:jpeg,png,jpg|max:2048',
            'address' => 'required|string',
            'dob' => ['required', 'date', 'before_or_equal:' . now()->subYears(18)->format('Y-m-d')],
            'phone' => [
                'required',
                'string',
                'max:17',
                Rule::unique('instructors', 'phone')->whereNull('deleted_at')
            ],
            'license_number' => 'required|string|max:13',
            'license_expiry' => 'required|date',
            'issuing_authority' => 'required|string',
            'certification' => 'required|string',
            'experience_years' => 'required|string|max:255',
            'vehicle_type' => 'required|string',
            'specialization' => 'required|string',
            'service_area' => 'required|string',
            'packages_pricing' => 'required|string',
            'license' => 'required|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'payment_method' => 'required|string',
            'bank_info' => 'required|string',
            'bank_account_info' => 'required|string|max:17',
            'password' => 'required|string|min:6|confirmed',
            'device_token' => 'nullable|string',
        ], [
            'email.required' => 'Email is required',
            'password.required' => 'Password is required',
            'password.confirmed' => 'Password confirmation does not match',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Save image and license file
            $imagePath = null;
            $licensePath = null;

            if ($request->hasFile('image')) {
                $imagePath = Helpers::uploadImage('instructor-images/', $request->file('image')->extension(), $request->file('image'));
            }

            if ($request->hasFile('license')) {
                $licensePath = Helpers::uploadImage('instructor-licenses/', $request->file('license')->extension(), $request->file('license'));
            }

            // Create user
            $instructor = Instructor::create([
                'email' => $request->email,
                'f_name' => $request->f_name,
                'l_name' => $request->l_name,
                'image' => $imagePath,
                'address' => $request->address,
                'dob' => $request->dob,
                'phone' => $request->phone,
                'license_number' => $request->license_number,
                'license_expiry' => $request->license_expiry,
                'issuing_authority' => $request->issuing_authority,
                'certification' => $request->certification,
                'experience_years' => $request->experience_years,
                'vehicle_type' => $request->vehicle_type,
                'specialization' => $request->specialization,
                'service_area' => $request->service_area,
                'packages_pricing' => $request->packages_pricing,
                'license' => $licensePath,
                'payment_method' => $request->payment_method,
                'bank_info' => $request->bank_info,
                'bank_account_info' => $request->bank_account_info,
                'password' => Hash::make($request->password),
                'device_token' => $request->device_token,
            ]);

            $token = $instructor->createToken('instructor')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'Instructor registration successful.',
                'user' => $instructor,
                'token' => $token,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Server error',
                'errors' => [$e->getMessage()]
            ], 500);
        }
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $instructor = Instructor::where('email', $request->email)->first();

            if (!$instructor || !Hash::check($request->password, $instructor->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Email & Password do not match.',
                ], 400);
            }

            // Optionally skip admin instructors (if any flag exists)
            // if (isset($instructor->is_admin) && $instructor->is_admin == 1) {
            //     return response()->json([
            //         'status' => false,
            //         'message' => 'Unauthorized login attempt.',
            //     ], 400);
            // }

            if ($request->has('device_token')) {
                $instructor->device_token = $request->device_token;
                $instructor->save();
            }

            // Generate token (only if Instructor uses HasApiTokens and extends Authenticatable)
            $token = $instructor->createToken('instructor')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'Instructor logged in successfully',
                'token' => $token,
                'token_type' => 'bearer',
                'data' => $instructor,
            ], 200);

        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => 'Server error',
                'errors' => [$ex->getMessage()]
            ], 500);
        }
    }

    public function sendOtpForPasswordReset(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:instructors,email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $otp = rand(100000, 999999);
            $expiresAt = Carbon::now()->addMinutes(10);
            UserPasswordResetOtp::updateOrCreate(
                ['email' => $request->email],
                ['otp' => $otp, 'expires_at' => $expiresAt]
            );

            Mail::to($request->email)->send(new SendCodeResetPassword($otp));
            return response()->json([
                'status' => true,
                'message' => 'OTP sent successfully.'
            ]);

        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => 'Server error',
                'errors' => [$ex->getMessage()]
            ], 500);
        }
    }

    public function verifyOtpAndResetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:instructors,email',
            'otp' => 'required|digits:6',
            'password' => 'required|string|min:8',
            'password_confirmation' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        try {

            $otpRecord = UserPasswordResetOtp::where([
                ['email', '=', $request->email],
                ['otp', '=', $request->otp],
            ])->first();

            if (!$otpRecord || $otpRecord->expires_at < now()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid or expired OTP.'
                ], 401);
            }

            $user = Instructor::where('email', $request->email)->first();
            $user->update(['password' => Hash::make($request->password)]);
            $otpRecord->delete();

            return response()->json([
                'status' => true,
                'message' => 'Password reset successful.'
            ]);

        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => 'Server error',
                'errors' => [$ex->getMessage()]
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            if ($request->user()) {
                $request->user()->currentAccessToken()->delete();

                return response()->json([
                    'status' => true,
                    'message' => 'User logged out successfully.',
                ], 200);
            }

            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated or invalid token.',
            ], 401);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Server error during logout.',
                'errors' => [$e->getMessage()]
            ], 500);
        }
    }

}
