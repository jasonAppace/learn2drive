<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;
use App\Models\Notification as ModelsNotification;
use Carbon\Carbon;

class SendInstructorNotifications extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'instructors:notify';

    /**
     * The console command description.
     */
    protected $description = 'Send real-time notifications to instructors about their bookings.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Log::info('🔔 instructors:notify command started');

        $now = now();

        $bookings = Booking::whereDate('date', $now->toDateString())
            ->whereHas('instructor')
            ->get();

        Log::info('📦 Fetched bookings count: ' . $bookings->count());

        foreach ($bookings as $booking) {
            $instructor = $booking->instructor;
            $from = Carbon::parse($booking->from_time);
            $to = Carbon::parse($booking->to_time);

            // 1. Notify: Lesson is scheduled today
            if (!$this->wasNotified($booking->id, $instructor->id, 'today_class')) {
                $title = 'Today\'s Lesson Reminder';
                $body = "You have a lesson today from {$from->format('h:i A')} to {$to->format('h:i A')}.";

                $this->sendNotification($instructor, $booking, $title, $body, 'today_class');
            }

            // 2. Notify: Instructor is late
            if (!$booking->lesson_started_at && $now->greaterThan($from->copy()->addMinutes(15))) {
                if (!$this->wasNotified($booking->id, $instructor->id, 'instructor_late')) {
                    $title = 'You Are Late!';
                    $body = "Your lesson scheduled at {$from->format('h:i A')} hasn’t started yet.";

                    $this->sendNotification($instructor, $booking, $title, $body, 'instructor_late');
                }
            }

            // 3. Notify: Lesson expired
            if (!$booking->lesson_started_at && $now->greaterThan($to)) {
                if (!$this->wasNotified($booking->id, $instructor->id, 'lesson_expired')) {
                    $title = 'Lesson Expired';
                    $body = "Your scheduled lesson (from {$from->format('h:i A')} to {$to->format('h:i A')}) has expired.";

                    $this->sendNotification($instructor, $booking, $title, $body, 'lesson_expired');
                }
            }
        }
    }

    /**
     * Check if a notification was already sent.
     */
    protected function wasNotified($bookingId, $instructorId, $type)
    {
        return DB::table('instructor_notification_logs')
            ->where('booking_id', $bookingId)
            ->where('instructor_id', $instructorId)
            ->where('type', $type)
            ->exists();
    }

    /**
     * Send notification to instructor and store logs.
     */
    protected function sendNotification($instructor, $booking, $title, $body, $type)
    {
        // 1. Store in main notifications table
        ModelsNotification::create([
            'instructor_id' => $instructor->id,
            'title' => $title,
            'body' => $body,
            'type' => $type,
            'booking_id' => $booking->id,
            'created_at' => now(),
            'updated_at' => now(),
            'expires_at' => now()->addDays(7),
        ]);

        // 2. Send via Firebase
        if ($instructor->device_token) {
            try {
                $firebase = (new Factory)->withServiceAccount(
                    base_path('learn2drive-cfc1b-firebase-adminsdk-fbsvc-0aaf1054b5.json')
                );

                $messaging = $firebase->createMessaging();

                $message = CloudMessage::withTarget('token', $instructor->device_token)
                    ->withNotification(FirebaseNotification::create($title, $body))
                    ->withData([
                        'type' => $type,
                        'booking_id' => (string) $booking->id,
                        'status' => $booking->status,
                    ]);

                $messaging->send($message);
            } catch (\Exception $e) {
                Log::error('Firebase notification failed: ' . $e->getMessage());
            }
        }

        // 3. Record that notification was sent
        DB::table('instructor_notification_logs')->insert([
            'booking_id' => $booking->id,
            'instructor_id' => $instructor->id,
            'type' => $type,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
