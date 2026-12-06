<?php

namespace Database\Factories;

use App\Models\PesanKontak;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PesanKontak>
 */
class PesanKontakFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama'   => fake()->name(),
            'email'  => fake()->unique()->safeEmail(),
            'subjek' => fake()->randomElement([
                'Tanya Ketersediaan Kamar',
                'Jadwal Survei Lokasi',
                'Informasi Fasilitas Kost',
                'Pertanyaan Pembayaran Bulanan',
            ]),
            'pesan'  => fake()->paragraph(),
        ];
    }
}