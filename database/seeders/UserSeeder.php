<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@macalie.test'],
            [
                'name' => 'Admin Kost MACALIE',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'penghuni@macalie.test'],
            [
                'name' => 'Penghuni MACALIE',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );
    }
}