<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class ExpireBookingsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically expire past pending bookings';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();

        $count = Booking::where('status', 'pending')
            ->where(function ($query) use ($now) {
                $query->where('date', '<', $now->format('Y-m-d'))
                    ->orWhere(function ($q) use ($now) {
                        $q->where('date', $now->format('Y-m-d'))
                            ->where('to_time', '<', $now->format('H:i:s'));
                    });
            })
            ->update(['status' => 'expire']);

        $this->info("Expired {$count} bookings.");
    }
}
