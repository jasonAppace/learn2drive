<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AvailabilityController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\InstructorController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PusherAuthController;
use App\Http\Controllers\Api\WorkHistoryController;
use App\Http\Controllers\Api\ZoneController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// user login/register
Route::controller(AuthController::class)->group(function () {
    Route::post('register', 'register');
    Route::post('login', 'login');
});


// user forgot verification
Route::middleware('guest')->group(function () {

    Route::controller(AuthController::class)->group(function () {
        Route::post('forgot/password', 'sendOtpForPasswordReset');
        Route::post('verify/otp/password', 'verifyOtpAndResetPassword');
    });

});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::post('email/verify/otp', 'verifyOtp');
        Route::get('email/resend-otp', 'resendOtp');
    });
});

// user email verification
Route::middleware(['auth:sanctum', 'verified'])->group(function () {

    //Email Verification
    Route::controller(AuthController::class)->group(function () {
        Route::get('logout', 'logout');
    });

    //Update Profile
    Route::post('update/profile', [InstructorController::class, 'update_profile']);

    //Delete Account
    Route::get('delete/account', [InstructorController::class, 'delete_account']);


    //Availability Route
    Route::controller(AvailabilityController::class)->group(function () {
        Route::post('store/avaialbility', 'store_availability');
        Route::post('update/avaialbility', 'update_availability');
        Route::get('all/avaialbility', 'all_availability');
    });

    //Booking Route
    Route::controller(BookingController::class)->group(function () {
        Route::get('all/bookings', 'all_bookings');
        Route::get('booking/detail/{id}', 'booking_detail');
        Route::post('booking/go-to-pickup/{id}', 'go_to_pickup');
        Route::post('booking/arrived/{id}', 'arrived');
        Route::post('booking/start-lesson/{id}', 'startLesson');
        Route::post('booking/end-lesson/{id}', 'endLesson');
        Route::get('complete/bookings', 'complete_bookings');
        Route::post('payment/change-status', 'change_bookingPayment_status');
        Route::post('booking/change-status', 'change_booking_status');
    });

    //Work History Route
    Route::controller(WorkHistoryController::class)->group(function () {
        Route::get('instructor/work/history/{month?}/{date?}', 'instructor_work_history');
        Route::get('instructor/wallet', 'instructorWallet');
    });

    Route::controller(PaymentController::class)->group(function () {
        Route::post('/setup/intent', 'createPaymentIntent');
        Route::post('/payment', 'paymentConfirmation');
    });

    //Notification Route
    Route::controller(NotificationController::class)->group(function () {
        Route::get('notification', 'index');
        Route::post('notification/read', 'markAsRead');
        Route::get('notifications/read-all', 'markAllAsRead');
    });

    //Zone Route
    Route::controller(ZoneController::class)->group(function () {
        Route::get('all/zones', 'allZones');
    });

    //Chat Route
    Route::controller(ChatController::class)->group(function () {
        Route::post('send/message', 'sendMessage');
        Route::get('all/message/{id}', 'allMessage');
    });

    Route::post('pusher/auth', [PusherAuthController::class, 'pusherAuth']);








});
