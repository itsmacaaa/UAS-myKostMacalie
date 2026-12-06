<?php

namespace Database\Factories;

use App\Models\KategoriKamar;
use Illuminate\Database\Eloquent\Factories\Factory;

class KamarFactory extends Factory
{
    public function definition(): array
    {
        $daftarFasilitas = [
            'Kasur Single, Lemari Pakaian, Meja Belajar, Wi-Fi',
            'Kasur Queen, AC, Kamar Mandi Dalam, Lemari, Wi-Fi',
            'Kasur Single, Kipas Angin, Meja Belajar, Wi-Fi, Kamar Mandi Luar',
            'Kasur Queen, AC, Water Heater, Kamar Mandi Dalam, Meja Kerja, Wi-Fi',
        ];

        $stok = fake()->numberBetween(0, 5);

        return [
            'kategori_kamar_id' => KategoriKamar::inRandomOrder()->value('id') ?? KategoriKamar::factory(),
            'nama_kamar'        => 'Kamar ' . fake()->unique()->firstName(),
            'nomor_kamar'       => fake()->randomElement(['A', 'B', 'C']) . '-' . fake()->unique()->numerify('##'),
            'harga_bulanan'     => fake()->randomElement([750000, 950000, 1200000, 1500000, 1850000]),
            'stok'              => $stok,
            'status'            => $stok > 0 ? 'Tersedia' : 'Penuh',
            'fasilitas'         => fake()->randomElement($daftarFasilitas),
            'deskripsi'         => fake()->sentence(12),
            'foto'              => 'kamar/' . fake()->numberBetween(1, 3) . '.png',
        ];
    }
}