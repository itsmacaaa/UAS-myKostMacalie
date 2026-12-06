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
            ['email' => 'admin@kostmacalie.test'],
            [
                'name' => 'Admin Kost MACALIE',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'no_telepon' => '081234567890',
                'alamat' => 'Jl. Veteran No. 12, Purwakarta',
            ]
        );

        User::updateOrCreate(
            ['email' => 'penyewa1@kostmacalie.test'],
            [
                'name' => 'Nadia Putri',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'no_telepon' => '085678901234',
                'alamat' => 'Jl. Sudirman No. 45, Karawang',
            ]
        );

        User::updateOrCreate(
            ['email' => 'penyewa2@kostmacalie.test'],
            [
                'name' => 'Rizky Pratama',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'no_telepon' => '087811223344',
                'alamat' => 'Jl. Raya Cikampek No. 8, Cikampek',
            ]
        );
    }
}