<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'brand', 'model', 'year', 'price', 'engine_type',
        'transmission', 'fuel_type', 'seating', 'color',
        'image_path', 'image_paths', 'description', 'slug', 'meta_description',
        'is_sold'
    ];

    protected $casts = [
        'image_paths' => 'array',
        'is_sold' => 'boolean',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function details()
    {
        return $this->hasOne(CarDetail::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}

