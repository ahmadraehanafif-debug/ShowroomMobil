<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'brand', 'model', 'year', 'price', 'engine_type',
        'transmission', 'fuel_type', 'seating', 'color',
        'image_path', 'description', 'slug', 'meta_description'
    ];

    public function details()
    {
        return $this->hasOne(CarDetail::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}

