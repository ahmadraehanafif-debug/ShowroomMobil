<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarDetail extends Model
{
    protected $fillable = [
        'car_id', 'mileage', 'horsepower', 'torque',
        'fuel_consumption', 'dimensions', 'weight', 'warranty'
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}

