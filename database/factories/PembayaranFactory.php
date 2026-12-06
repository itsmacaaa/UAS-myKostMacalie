<?php

namespace Database\Factories;

use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pembayaran>
 */
class PembayaranFactory extends Factory
{
    public function definition(): array
    {
        $pemesanan = Pemesanan::inRandomOrder()->first();
        $status = fake()->randomElement(['Menunggu Verifikasi', 'Lunas', 'Ditolak']);

        return [
            'pemesanan_id'      => $pemesanan?->id ?? Pemesanan::factory(),
            'kode_transaksi'    => 'TRX-' . strtoupper(fake()->unique()->bothify('??????-###')),
            'metode_pembayaran' => fake()->randomElement(['Transfer Bank', 'E-Wallet', 'QRIS']),
            'jumlah_bayar'      => (int) ($pemesanan?->total_harga ?? 1200000),
            'bukti_pembayaran'  => $status === 'Lunas' ? 'bukti-pembayaran/dummy-' . fake()->numberBetween(1, 5) . '.jpg' : null,
            'status_pembayaran' => $status,
            'tanggal_bayar'     => $status === 'Lunas' ? now() : null,
        ];
    }
}