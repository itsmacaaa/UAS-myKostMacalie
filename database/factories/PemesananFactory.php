<?php

namespace Database\Factories;

use App\Models\Kamar;
use App\Models\Pemesanan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class PemesananFactory extends Factory
{
    protected $model = Pemesanan::class;

    public function definition(): array
    {
        $mulai = fake()->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d');
        $durasi = fake()->numberBetween(1, 3);
        $kamar = Kamar::inRandomOrder()->first();
        $harga = (int) ($kamar?->harga_bulanan ?? 1200000);
        $status = fake()->randomElement(['Menunggu Pembayaran', 'Check-In', 'Selesai']);

        return [
            'user_id'         => User::where('role', 'user')->inRandomOrder()->value('id') ?? User::inRandomOrder()->value('id') ?? User::factory(),
            'kamar_id'        => $kamar?->id ?? Kamar::factory(),
            'kode_booking'    => 'BK-' . strtoupper(fake()->unique()->bothify('??????-###')),
            'tanggal_mulai'   => $mulai,
            'durasi_bulan'    => $durasi,
            'tanggal_selesai' => Carbon::parse($mulai)->addMonths($durasi)->toDateString(),
            'total_harga'     => $harga * $durasi,
            'status'          => $status,
            'waktu_checkin'   => $status !== 'Menunggu Pembayaran' ? now()->subDays(2) : null,
            'waktu_checkout'  => $status === 'Selesai' ? now()->subDay() : null,
            'catatan'         => fake()->sentence(),
        ];
    }
}