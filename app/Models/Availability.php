<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\AvailabilityTimeSlot;
use Illuminate\Database\Eloquent\SoftDeletes;


class Availability extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function instructor()
    {
        return $this->belongsTo(Instructor::class, 'instructor_id');
    }

    public function timeSlots()
    {
        return $this->hasMany(AvailabilityTimeSlot::class, 'availability_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'availability_id');
    }


}
