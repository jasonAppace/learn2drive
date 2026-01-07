<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Front\AuthController;
use App\Http\Controllers\Front\DashboardController;
use App\Http\Controllers\Front\instructor\AvailabilityController as InstructorAvailabilityController;
use App\Http\Controllers\Front\instructor\BookingController as InstructorBookingController;
use App\Http\Controllers\Front\instructor\DashboardController as InstructorDashboardController;
use App\Http\Controllers\Front\user\AppointmentController as UserAppointmentController;
use App\Http\Controllers\Front\user\AvailabilityController as UserAvailabilityController;
use App\Http\Controllers\Front\user\UserDashboardController;
use App\Http\Controllers\PackageController as ControllersPackageController;
use App\Http\Controllers\PusherAuthController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\ZoneController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// ******Admin Middleware Routes
Route::middleware(['auth'])->group(function () {

  //***** Admin Dashboard Routes
  Route::get('admin/index', [AdminDashboardController::class, 'admin_index'])->name('admin.index');
  Route::get('/profile', [AdminDashboardController::class, 'edit_admin_profile'])->name('edit.admin.profile');
  Route::post('update/admin/profile', [AdminDashboardController::class, 'update_admin_profile'])->name('update.admin.profile');
  Route::post('admin/logout', [AuthController::class, 'admin_logout'])->name('admin.logout');


  //***** User Routes
  Route::get('all/users', [AdminDashboardController::class, 'all_users'])->name('all.users');
  Route::get('users/detail/{id}', [AdminDashboardController::class, 'users_detail'])->name('user.detail');


  //***** Instructor Routes
  Route::get('all/instructor', [AdminDashboardController::class, 'all_instructor'])->name('all.instructor');
  Route::get('instructor/detail/{id}', [AdminDashboardController::class, 'instructor_detail'])->name('instructor.detail');

  //*****User Booking Routes
  Route::get('all/user/bookings', [AdminDashboardController::class, 'all_user_bookings'])->name('all.user.bookings');
  Route::patch('/admin/booking/{booking}/assign-instructor', [BookingController::class, 'assignInstructor'])->name('admin.booking.assignInstructor');


  //*****Instructor Schedule  Routes
  Route::get('all/instructor/schedules', [AdminDashboardController::class, 'all_instructor_schedules'])->name('all.instructor.schedules');

  //***** Pakages Routes
  Route::get('all/packages', [ControllersPackageController::class, 'all_packages'])->name('all.packages');
  Route::get('add/packages', [ControllersPackageController::class, 'add_packages'])->name('add.packages');
  Route::post('store/packages', [ControllersPackageController::class, 'store_packages'])->name('store.packages');

  //*****Zone Route
  Route::controller(ZoneController::class)->group(function () {
    Route::get('zone-list', 'zoneList')->name('zoneList');
    Route::get('zone-create', 'zoneCreate')->name('zoneCreate');
    Route::post('zone-store', 'zoneStore')->name('zoneStore');
    Route::get('zone-edit/{zoneId}', 'zoneEdit')->name('zoneEdit');
    Route::post('zone-update', 'zoneUpdate')->name('zoneUpdate');
    Route::get('zone-show/{zoneId}', 'zoneShow')->name('zoneShow');
    Route::get('zone-delete/{zoneId}', 'zoneDelete')->name('zoneDelete');
    Route::post('zone-update-status/{zoneId}', 'zoneUpdateStatus')->name('zoneUpdateStatus');
  });

  //***** Chat Routes
  Route::controller(ChatController::class)->group(function () {
    Route::get('chats', 'allChats')->name('chat.list');
    Route::get('chat/{booking_id}', 'adminChatView')->name('chat.view');
  });




});


//*****Front Web Routes*****

// ******User Auth Routes
Route::prefix('web/auth')->group(function () {
  // Authenctication Routes //
  Route::get('/register/index', [AuthController::class, 'register'])->name('register');
  Route::get('/instructor/register/index', [AuthController::class, 'instructor_register_index'])->name('instructor.register.index');
  Route::post('user/register', [AuthController::class, 'user_register'])->name('user.register');
  Route::post('instructor/register', [AuthController::class, 'instructor_register'])->name('instructor.register');
  Route::get('/login', [AuthController::class, 'user_login'])->name('user.login');
  Route::post('/login/action', [AuthController::class, 'login_action'])->name('login.action');
  Route::get('/email/verify/{id}', [AuthController::class, 'verifyEmail'])->name('verification.verify');


});


// ******User Web Routes
Route::get('/', [DashboardController::class, 'index'])->name('web.index');
Route::get('about-us', [DashboardController::class, 'about'])->name('web.about');
Route::get('services', [DashboardController::class, 'services'])->name('web.services');
Route::get('instructors', [DashboardController::class, 'instructors'])->name('web.instructors');

//*****Front Contact Us Routes 
Route::get('contact-us', [DashboardController::class, 'contact_us'])->name('web.contactus');

//*****Front Packages Routes 
Route::get('packages', [DashboardController::class, 'packages'])->name('web.packages');

//*****Front Appointment Route 
Route::get('appointment', [UserAppointmentController::class, 'appointment'])->name('web.appointment');

//***** User Check Availability Routes 
Route::get('check-availability', [UserAvailabilityController::class, 'check_availability'])->name('check.availability');

Route::get('availability/all', [UserAvailabilityController::class, 'allAvailabilities'])->name('availability.all');


//***** User Appointment Routes 
Route::post('appointment/store', [UserAppointmentController::class, 'appointment_store'])->name('appointment.store');

//***** User Appointment Routes After Login And All Details Save In Session
Route::post('/store-booking-session', [UserAppointmentController::class, 'storeBookingSession'])->name('store.booking.session')->middleware('auth');

Route::get('/book/appointment', [UserAppointmentController::class, 'showBookingForm'])->name('booking.form');





// ******Student Middleware Routes
Route::middleware(['auth'])->group(function () {
  //***** User Logout Route 
  Route::post('user/logout', [AuthController::class, 'logout'])->name('user.logout');

  //***** User Dashboard Routes
  Route::get('user/profile', [UserDashboardController::class, 'user_profile'])->name('user.profile');
  Route::post('/profile/update', [UserDashboardController::class, 'update_profile'])->name('user.profile.update');
  Route::get('user/bookings', [UserDashboardController::class, 'user_bookings'])->name('user.bookings');
  Route::get('user/invoices', [UserDashboardController::class, 'user_invoices'])->name('user.invoices');
  Route::get('booking/view/{id}', [UserDashboardController::class, 'bookingView'])->name('booking.view');
  //***** User Lesson Download Invoices Routes
  Route::get('/download-invoice/{booking_id}', function ($booking_id) {
    $path = storage_path('app/public/invoices/invoice_' . $booking_id . '.pdf');

    if (!file_exists($path)) {
      abort(404, 'Invoice not found.');
    }

    return response()->file($path);
  });
  Route::get('user/chats/{id}', [UserDashboardController::class, 'user_chats'])->name('user.chats');
  Route::post('/user/chat/send', [UserDashboardController::class, 'sendMessage'])->name('user.chat.send');

  //***** User Booking Confirm Routes After Login
  Route::get('booking/confirm', [UserAppointmentController::class, 'showBookingConfirmation'])->name('booking.confirm');



});


// ******Instructor Middleware Routes
Route::middleware(['auth:instructor'])->group(function () {
  //***** User Logout Route 
  Route::post('instructor/logout', [AuthController::class, 'instructor_logout'])->name('instructor.logout');

  //***** User Logout Route
  Route::get('instructor/index', [InstructorDashboardController::class, 'instructor_index'])->name('instructor.index');

  //*****Set Availability Route 
  Route::get('all/availability', [InstructorAvailabilityController::class, 'all_availability'])->name('all.availability');
  Route::get('/set/availability', [InstructorAvailabilityController::class, 'set_availability'])->name('set.availability');
  Route::post('store/availability', [InstructorAvailabilityController::class, 'store_availability'])->name('store.availability');
  Route::get('/instructor/availability/edit/{id}', [InstructorAvailabilityController::class, 'edit_availability'])->name('edit.availability');
  Route::put('/instructor/availability/update/{id}', [InstructorAvailabilityController::class, 'update_availability'])->name('update.availability');


  Route::get('/instructor/availability/slots', [InstructorAvailabilityController::class, 'getAvailabilitySlots'])->name('instructor.availability.slots');


  //*****Booking Routes
  Route::get('all/bookings', [InstructorBookingController::class, 'all_bookings'])->name('all.bookings');
  Route::get('pending/bookings', [InstructorBookingController::class, 'pending_bookings'])->name('pending.bookings');
  Route::get('completed/bookings', [InstructorBookingController::class, 'completed_bookings'])->name('completed.bookings');
  Route::get('cancel/bookings', [InstructorBookingController::class, 'cancel_bookings'])->name('cancel.bookings');
  Route::patch('/instructor/bookings/{id}/status', [InstructorBookingController::class, 'updateBookingStatus'])->name('instructor.booking.updateStatus');
  Route::patch('/instructor/booking/update-status/{id}', [InstructorBookingController::class, 'updateStatus'])->name('instructor.booking.updateStatus');




});

//get zone details
Route::get('get-zone-data/{id}', [ZoneController::class, 'getZoneData'])->name('get.zone.data');

// pusher auth
Route::post('/pusher/auth', [PusherAuthController::class, 'pusherAuth'])->name('pusherAuth');

// Social Auth Login //
Route::controller(SocialController::class)->group(function () {
  Route::get('social/auth/{provider}', 'providerRedirect')->name('provider.redirect');
  Route::match(['get', 'post'], '/social/auth/callback/{provider}', 'providerCallback')->name('provider.callback');
});