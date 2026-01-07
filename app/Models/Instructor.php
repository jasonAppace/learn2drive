<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;

class Instructor extends Authenticatable
{
    use HasApiTokens, HasFactory, SoftDeletes;

    protected $guarded = [];


    public function availability()
    {
        return $this->hasMany(Availability::class, 'instructor_id');
    }

    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn($value) => !$value ? asset('assets/images/user_default.jpg') : asset('storage/instructor-images/' . $value)
        );
    }

    protected function license(): Attribute
    {
        return Attribute::make(
            get: fn($value) => !$value ? asset('assets/images/user_default.jpg') : asset('storage/instructor-license/' . $value)
        );
    }

    public function sentMessages()
    {
        return $this->morphMany(Message::class, 'sender');
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class, 'zone_id');
    }


}
