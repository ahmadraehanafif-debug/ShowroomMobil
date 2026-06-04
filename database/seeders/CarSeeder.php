<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        $cars = [
            ['Toyota', 'Avanza', 2024, 165000000, 'Petrol', 'Manual', 'Bensin', 7, 'Silver', 'MPV 7 penumpang terpopuler'],
            ['Toyota', 'Innova', 2024, 220000000, 'Diesel', 'Automatic', 'Solar', 8, 'Black', 'SUV mewah dengan interior premium'],
            ['Toyota', 'Fortuner', 2024, 350000000, 'Diesel', 'Automatic', 'Solar', 7, 'Grey', 'SUV off-road legendaris'],
            ['Toyota', 'Corolla', 2024, 250000000, 'Petrol', 'Automatic', 'Bensin', 5, 'White', 'Sedan compact hemat bahan bakar'],
            ['Toyota', 'Camry', 2024, 450000000, 'Petrol', 'Automatic', 'Bensin', 5, 'Black', 'Sedan flagship premium'],
            ['Honda', 'Mobilio', 2024, 185000000, 'Petrol', 'Manual', 'Bensin', 7, 'Silver', 'MPV modern dengan teknologi terkini'],
            ['Honda', 'CR-V', 2024, 350000000, 'Petrol', 'Automatic', 'Bensin', 5, 'Blue', 'SUV compact hybrid berkualitas'],
            ['Honda', 'Civic', 2024, 320000000, 'Petrol', 'Automatic', 'Bensin', 5, 'Red', 'Sedan sport performa tinggi'],
            ['Honda', 'Accord', 2024, 450000000, 'Petrol', 'Automatic', 'Bensin', 5, 'White', 'Sedan premium dengan akselerasi responsif'],
            ['Daihatsu', 'Sigra', 2024, 145000000, 'Petrol', 'Manual', 'Bensin', 7, 'Silver', 'LCGC 7 penumpang terjangkau'],
            ['Daihatsu', 'Terios', 2024, 235000000, 'Petrol', 'Automatic', 'Bensin', 7, 'Black', 'SUV kompak untuk keluarga'],
            ['Daihatsu', 'Xenia', 2024, 155000000, 'Petrol', 'Manual', 'Bensin', 7, 'White', 'Mobil keluarga murah dan handal'],
            ['Mitsubishi', 'Xpander', 2024, 215000000, 'Petrol', 'Manual', 'Bensin', 7, 'Grey', 'MPV dengan desain modern'],
            ['Mitsubishi', 'Pajero', 2024, 450000000, 'Diesel', 'Automatic', 'Solar', 7, 'Black', 'SUV legendaris dengan 4WD'],
            ['Mitsubishi', 'Mirage', 2024, 135000000, 'Petrol', 'Manual', 'Bensin', 5, 'Silver', 'City car hemat untuk urban'],
            ['Suzuki', 'Ertiga', 2024, 195000000, 'Petrol', 'Manual', 'Bensin', 7, 'White', 'MPV handal dengan harga kompetitif'],
            ['Suzuki', 'Vitara', 2024, 285000000, 'Petrol', 'Automatic', 'Bensin', 5, 'Blue', 'SUV compact dengan gaya modern'],
            ['Suzuki', 'Swift', 2024, 185000000, 'Petrol', 'Automatic', 'Bensin', 5, 'Red', 'Hatchback sport dan irit'],
            ['Hyundai', 'Creta', 2024, 275000000, 'Petrol', 'Automatic', 'Bensin', 5, 'Black', 'SUV subcompact stylish'],
            ['Hyundai', 'Tucson', 2024, 350000000, 'Petrol', 'Automatic', 'Bensin', 5, 'White', 'SUV compact dengan fitur canggih'],
        ];

        foreach ($cars as $car) {
            Car::create([
                'brand' => $car[0],
                'model' => $car[1],
                'year' => $car[2],
                'price' => $car[3],
                'engine_type' => $car[4],
                'transmission' => $car[5],
                'fuel_type' => $car[6],
                'seating' => $car[7],
                'color' => $car[8],
                'description' => $car[9],
                'slug' => Str::slug($car[0] . ' ' . $car[1] . ' ' . $car[2]),
                'meta_description' => $car[0] . ' ' . $car[1] . ' ' . $car[2] . ' - ' . $car[9]
            ]);
        }
    }
}

