<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function addOn()
    {
        return $this->belongsTo(PackageAddOn::class, 'addon_id');
    }

    public function bookingPayments()
    {
        return $this->hasMany(BookingPayments::class, 'booking_id');
    }

    // public function bookingPayments()
    // {
    //     return $this->hasOne(BookingPayments::class);
    // }

    public function completedPayment()
    {
        return $this->hasOne(BookingPayments::class)
            ->where('status', 'paid');
    }

    public function timeSlot()
    {
        return $this->belongsTo(AvailabilityTimeSlot::class, 'availability_time_slot_id');
    }



}
