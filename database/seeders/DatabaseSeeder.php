<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KategoriKamarSeeder::class,
            KamarSeeder::class,
            UserSeeder::class,
            PemesananSeeder::class,
            PembayaranSeeder::class,
            PesanKontakSeeder::class,
        ]);
    }
}