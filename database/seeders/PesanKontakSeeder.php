<?php

namespace Database\Seeders;

use App\Models\PesanKontak;
use Illuminate\Database\Seeder;

class PesanKontakSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Data manual: 2 contoh pesan kontak
        PesanKontak::firstOrCreate(
            [
                'email' => 'pengunjung1@example.test',
                'subjek' => 'Tanya Ketersediaan Kamar',
            ],
            [
                'nama' => 'Pengunjung Satu',
                'pesan' => 'Halo, apakah kamar bulanan masih tersedia?',
            ]
        );

        PesanKontak::firstOrCreate(
            [
                'email' => 'pengunjung2@example.test',
                'subjek' => 'Jadwal Survei Lokasi',
            ],
            [
                'nama' => 'Pengunjung Dua',
                'pesan' => 'Permisi, kapan jam buka untuk survei lokasi kost?',
            ]
        );

        // 2) Data dummy: pesan kontak acak dibuat oleh PesanKontakFactory
        PesanKontak::factory()->count(4)->create();
    }
}