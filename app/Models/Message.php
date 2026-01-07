<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function sender()
    {
        return $this->morphTo();
    }

    public function getMessageAttribute($value)
    {
        return $this->type === 'image' ? asset('storage/message-images/' . $value) : $value;
    }
}

