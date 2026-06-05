<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AddTestUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'achmadraihanafif28@gmail.com'],
            [
                'name' => 'Test Recipient',
                'password' => Hash::make('password123'),
                'is_admin' => false,
            ]
        );
    }
}
