<?php

namespace App\Models;

use Carbon\Carbon;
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
    ];

    public function getPreferredTimeAttribute($value)
    {
        return $value ? Carbon::parse($value) : null;
    }

    public function setPreferredTimeAttribute($value)
    {
        $this->attributes['preferred_time'] = $value
            ? Carbon::parse($value)->format('H:i:s')
            : null;
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

