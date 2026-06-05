<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;
use App\Models\Wishlist;
use App\Models\User;
use App\Models\Car;

class AddDemoPurchasesSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'achmadraihanafif28@gmail.com')->first();
        if (! $user) return;

        // create demo payments
        Payment::create([
            'user_id' => $user->id,
            'amount' => 150000000,
            'method' => 'transfer',
            'status' => 'completed',
            'description' => 'Pembelian mobil - Demo',
        ]);

        // add a wishlist item if there is at least one car
        $car = Car::first();
        if ($car) {
            Wishlist::firstOrCreate(['user_id' => $user->id, 'car_id' => $car->id]);
        }
    }
}
