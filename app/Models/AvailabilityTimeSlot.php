<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AvailabilityTimeSlot extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function availability()
    {
        return $this->belongsTo(Availability::class, 'availability_id');
    }


}
