<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'car_id', 'booking_date', 'preferred_time',
        'customer_name', 'customer_email', 'customer_phone',
        'message', 'status'
    ];

    protected $casts = [
        'booking_date' => 'date',
        'preferred_time' => 'time',
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

