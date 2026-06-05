<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'car_id',
        'booking_id',
        'order_id',
        'amount',
        'payment_type',
        'bank_name',
        'bank',
        'va_number',
        'gateway',
        'transaction_id',
        'snap_token',
        'status',
        'description',
        'payment_instructions',
        'expires_at',
        'paid_at',
        'proof_path',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
