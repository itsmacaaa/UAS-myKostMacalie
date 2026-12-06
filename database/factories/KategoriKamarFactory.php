<?php

namespace Database\Factories;

use App\Models\KategoriKamar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KategoriKamar>
 */
class KategoriKamarFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_kategori' => fake()->unique()->randomElement([
                'Eksklusif',
                'Paviliun',
                'Single Room',
                'Double Room',
                'Studio',
            ]),
            'deskripsi'     => fake()->sentence(10),
        ];
    }
}