<?php

namespace App\Http\Controllers\Api;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class InstructorController extends Controller
{

    public function update_profile(Request $request)
    {
        try {
            $instructor = auth()->user();

            // Validate request data
            $validator = Validator::make($request->all(), [
                'email' => 'sometimes|email|unique:instructors,email,' . $instructor->id,
                'f_name' => 'sometimes|string|max:255',
                'l_name' => 'sometimes|string|max:255',
                'image' => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
                'address' => 'sometimes|string',
                'dob' => 'sometimes|date|before_or_equal:' . now()->subYears(18)->format('Y-m-d'),
                'phone' => 'sometimes|string|max:17|unique:instructors,phone,' . $instructor->id,
                'license_number' => 'sometimes|string|max:13',
                'license_expiry' => 'sometimes|date',
                'issuing_authority' => 'sometimes|string',
                'certification' => 'sometimes|string',
                'experience_years' => 'sometimes|string|max:255',
                'vehicle_type' => 'sometimes|string',
                'specialization' => 'sometimes|string',
                'zone_id' => 'sometimes|exists:zones,id',
                'packages_pricing' => 'sometimes|string',
                'license' => 'sometimes|file|mimes:jpg,jpeg,png,pdf|max:2048',
                'payment_method' => 'sometimes|string',
                'bank_info' => 'sometimes|string',
                'bank_account_info' => 'sometimes|string|max:17',
                'password' => 'sometimes|string|min:6|confirmed',
                'device_token' => 'sometimes|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation error.',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $data = $validator->validated();

            // Handle image upload
            if ($request->hasFile('image')) {
                $data['image'] = Helpers::uploadImage('instructor-images/', $request->file('image')->extension(), $request->file('image'));
            }

            // Handle license upload
            if ($request->hasFile('license')) {
                $data['license'] = Helpers::uploadImage('instructor-licenses/', $request->file('license')->extension(), $request->file('license'));
            }

            // Handle password hashing
            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }

            // Update instructor
            $instructor->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Instructor profile updated successfully.',
                'data' => $instructor,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while updating profile.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function delete_account()
    {
        try {
            $instructor = auth()->user(); 

            DB::beginTransaction();

            $instructor->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Your account and related data deleted successfully.',
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Failed to delete account.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

}
