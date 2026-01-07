<?php

namespace App\Http\Controllers\Front\User;

use App\Http\Controllers\Controller;

use App\Events\BookingSubmit;
use App\Models\Availability;
use App\Models\Booking;
use App\Models\BookingPayments;
use App\Models\Instructor;
use App\Models\Package;
use App\Models\PackageAddOn;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvoiceMail;
use Illuminate\Support\Facades\Validator;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;
use App\Models\Notification as ModelsNotification;

class AppointmentController extends Controller
{
    public function appointment()
    {
        $packages = Package::with('addOns')->get();
        return view('web.appointment', compact('packages'));
    }

    public function appointment_store(Request $request)
    {
        if (!$request->session()->exists('booking')) {
            $request->session()->put('booking', $request->all());
        }

        if (!Auth::guard('web')->check()) {
            return redirect()->route('user.login');
        }

        $request->validate([
            'package_id' => 'required|exists:packages,id',
            'addon_id' => 'required|exists:package_add_ons,id',
            'user_id' => 'required|exists:users,id',
            'instructor_id' => 'required|exists:instructors,id',
            'availability_id' => 'required|exists:availabilities,id',
            'date' => 'required|date',
            'time' => 'required',
            'description' => 'nullable|string',
            'payment_type' => 'required|string',
            'pickup_address' => 'required|string',
            'pickup_lat' => 'required|numeric',
            'pickup_lng' => 'required|numeric',
        ]);

        $availability = Availability::with('timeSlots')->findOrFail($request->availability_id);
        $selectedTime = Carbon::parse($request->time)->format('H:i:s');

        $timeSlot = $availability->timeSlots->first(function ($slot) use ($selectedTime) {
            $slotStart = Carbon::parse($slot->from_time)->format('H:i:s');
            $slotEnd = Carbon::parse($slot->to_time)->format('H:i:s');
            return $selectedTime >= $slotStart && $selectedTime <= $slotEnd;
        });

        if (!$timeSlot) {
            return back()->withErrors(['error' => 'The selected time is no longer available.']);
        }

        $date = Carbon::parse($request->date)->format('Y-m-d');
        $time = $timeSlot->from_time;
        $fromTime = $selectedTime;
        $toTime = Carbon::parse($selectedTime)->addHours(2)->format('H:i:s');

        // Check for user time conflicts
        $userHasConflict = Booking::where('user_id', $request->user_id)
            ->where('date', $date)
            ->where(function ($query) use ($fromTime, $toTime) {
                $query->where(function ($q) use ($fromTime, $toTime) {
                    $q->where('from_time', '<', $toTime)
                        ->where('to_time', '>', $fromTime);
                });
            })
            ->exists();

        if ($userHasConflict) {
            return back()->withErrors(['error' => 'You already have a booking at this time with another instructor.']);
        }

        // Check availability expiration
        $slotStartDateTime = Carbon::parse("{$date} {$fromTime}");
        $currentDateTime = now();

        $minutesDifference = $currentDateTime->diffInMinutes($slotStartDateTime, false);

        // Block booking if less than 60 minutes remaining
        if ($minutesDifference < 60) {
            return back()->withErrors(['error' => 'This slot can only be booked at least 60 minutes in advance.']);
        }


        $pickupAddress = $request->pickup_address;
        $pickupLat = $request->pickup_lat;
        $pickupLng = $request->pickup_lng;

        // Parse the addon to get lesson count
        $addon = PackageAddOn::findOrFail($request->addon_id);
        preg_match('/(\d+)\s*Pack/', $addon->text, $matches);
        $lessonCount = $matches[1] ?? 1;

        // Create collections to store created records
        $createdBookings = collect();

        $booking = Booking::create([
            'user_id' => $request->user_id,
            'package_id' => $request->package_id,
            'addon_id' => $request->addon_id,
            'instructor_id' => $request->instructor_id,
            'availability_id' => $request->availability_id,
            'date' => $date,
            'from_time' => $fromTime,
            'to_time' => $toTime,
            'payment_type' => $request->payment_type,
            'pickup_address' => $pickupAddress,
            'pickup_lat' => $pickupLat,
            'pickup_lng' => $pickupLng,
        ]);

        $createdBookings->push($booking);

        // Create additional appointments and bookings if needed
        if ($lessonCount > 1) {
            // Get the additional lessons from the request
            $additionalLessons = $request->multi_lessons ?? [];

            // If no additional lessons provided via form, create default ones
            if (empty($additionalLessons)) {
                for ($i = 1; $i < $lessonCount; $i++) {
                    $additionalLessons[] = [
                        'date' => Carbon::parse($date)->addDays($i * 7)->format('Y-m-d'),
                        'time' => $time
                    ];
                }
            }

            foreach ($additionalLessons as $lesson) {
                $lessonDate = Carbon::parse($lesson['date'])->format('Y-m-d');
                $lessonTime = Carbon::parse($lesson['time'])->format('H:i:s');

                // Check if this time slot is available
                $slot = $availability->timeSlots->first(function ($s) use ($lessonTime) {
                    $start = Carbon::parse($s->from_time)->format('H:i:s');
                    $end = Carbon::parse($s->to_time)->format('H:i:s');
                    return $lessonTime >= $start && $lessonTime <= $end;
                });

                if (!$slot)
                    continue;

                // Check for conflicts
                $alreadyBookedExtra = Booking::where('instructor_id', $request->instructor_id)
                    ->where('date', $lessonDate)
                    ->where('from_time', $slot->from_time)
                    ->where('to_time', $slot->to_time)
                    ->exists();

                if ($alreadyBookedExtra)
                    continue;

                // Create additional booking
                $additionalBooking = Booking::create([
                    'user_id' => $request->user_id,
                    'package_id' => $request->package_id,
                    'addon_id' => $request->addon_id,
                    'instructor_id' => $request->instructor_id,
                    'availability_id' => $request->availability_id,
                    'date' => $lessonDate,
                    'from_time' => $slot->from_time,
                    'to_time' => $slot->to_time,
                    'payment_type' => $request->payment_type,
                    'pickup_address' => $pickupAddress,
                    'pickup_lat' => $pickupLat,
                    'pickup_lng' => $pickupLng,

                ]);

                $createdBookings->push($additionalBooking);
            }
        }

        event(new BookingSubmit($booking));

        // Payment handling
        preg_match('/\$(\d+(?:\.\d{1,2})?)/', $addon->text, $priceMatches);
        $totalAmount = $priceMatches[1] ?? 0;

        if ($request->payment_type === 'installment') {
            preg_match('/\$(\d+(?:\.\d{1,2})?)\-\$(\d+(?:\.\d{1,2})?) (\d+) Payments/', $addon->text, $matches);

            $installmentAmount = isset($matches[2]) ? $matches[2] : ($totalAmount / $lessonCount);
            $totalPayments = isset($matches[3]) ? $matches[3] : $lessonCount;

            foreach ($createdBookings as $i => $booking) {
                if ($i < $totalPayments) {
                    BookingPayments::create([
                        'booking_id' => $booking->id,
                        'amount' => $installmentAmount,
                        'due_date' => now()->addDays($i * 7),
                        'status' => 'pending',
                    ]);
                }
            }
        } else {
            // For full payment, divide total amount equally across all lessons
            $amountPerLesson = $totalAmount / $lessonCount;

            foreach ($createdBookings as $booking) {
                BookingPayments::create([
                    'booking_id' => $booking->id,
                    'amount' => $amountPerLesson,
                    'due_date' => now(),
                    'status' => 'pending',
                ]);
            }
        }

        // Generate invoices
        $invoiceDir = storage_path('app/public/invoices');
        if (!file_exists($invoiceDir)) {
            mkdir($invoiceDir, 0755, true);
        }

        $invoicePaths = [];

        foreach ($createdBookings as $booking) {
            $booking->load(['user', 'package']);
            $bookingPayments = BookingPayments::where('booking_id', $booking->id)->get();

            $pdf = Pdf::loadView('invoice.invoice', [
                'booking' => $booking,
                'bookingPayments' => $bookingPayments,
            ]);

            $pdfPath = $invoiceDir . '/invoice_' . $booking->id . '.pdf';
            $pdf->save($pdfPath);

            $invoicePaths[] = $pdfPath;
        }

        // Send email with invoices
        Mail::to($request->user()->email)->send(new InvoiceMail($request->user()->f_name, $invoicePaths));

        // Send notification to instructor
        $instructor = Instructor::find($request->instructor_id);

        if ($instructor) {

            $title = 'New Booking Received';
            $fullName = ucfirst($request->user()->f_name) . ' ' . ucfirst($request->user()->l_name);
            $lessonText = $lessonCount == 1 ? 'lesson' : 'lessons';
            $body = "You have a new booking from {$fullName} for {$lessonCount} {$lessonText}.";

            // Create database notification
            ModelsNotification::create([
                'instructor_id' => $instructor->id,
                'title' => $title,
                'body' => $body,
                'type' => 'new_booking',
                'created_at' => now(),
                'updated_at' => now(),
                'expires_at' => now()->addDays(7),
            ]);

            // Send Firebase notification if instructor has device token
            if ($instructor->device_token) {
                try {
                    $firebase = (new Factory)->withServiceAccount(
                        base_path('learn2drive-cfc1b-firebase-adminsdk-fbsvc-0aaf1054b5.json')
                    );
                    $messaging = $firebase->createMessaging();

                    $message = CloudMessage::withTarget('token', $instructor->device_token)
                        ->withNotification(FirebaseNotification::create($title, $body))
                        ->withData([
                            'type' => 'new_booking',
                            'booking_id' => $booking->id,
                            'status' => $booking->status,
                        ])
                        ->withDefaultSounds();

                    $messaging->send($message);
                } catch (\Exception $e) {
                    Log::error('Failed to send Firebase notification: ' . $e->getMessage());
                }
            }
        }

        $request->session()->forget('booking');

        return redirect()->route('user.bookings')->with([
            'success' => 'Your ' . $lessonCount . ' lessons have been booked successfully!',
            'booking' => $booking
        ]);
    }

    public function showBookingConfirmation()
    {
        $bookingData = session('booking');
        unset($bookingData['_token']);

        if (!$bookingData) {
            return redirect()->route('user.bookings')->with('success', 'Booking Confirmed Successfully');
        }

        // Load related models
        $package = Package::findOrFail($bookingData['package_id']);
        $instructor = Instructor::findOrFail($bookingData['instructor_id']);
        $addon = isset($bookingData['addon_id']) ? PackageAddOn::find($bookingData['addon_id']) : null;

        return view('web.booking-confirmation', [
            'bookingData' => $bookingData,
            'package' => $package,
            'instructor' => $instructor,
            'addon' => $addon
        ]);
    }

    public function showBookingForm(Request $request)
    {
        return view('web.appointment', [
            'preFill' => $request->only(['date', 'from_time', 'instructor_id', 'availability_id']),
            'packages' => Package::with('addOns')->get(),
        ]);
    }




}
