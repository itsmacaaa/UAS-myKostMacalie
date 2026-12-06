<?php

namespace Database\Seeders;

use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Data manual: 2 contoh pembayaran
        $booking1 = Pemesanan::where('kode_booking', 'BK-202612-001')->first();
        $booking2 = Pemesanan::where('kode_booking', 'BK-202612-002')->first();

        if ($booking1) {
            Pembayaran::updateOrCreate(
                ['kode_transaksi' => 'TRX-202612-001'],
                [
                    'pemesanan_id' => $booking1->id,
                    'metode_pembayaran' => 'Transfer Bank',
                    'jumlah_bayar' => $booking1->total_harga,
                    'bukti_pembayaran' => null,
                    'status_pembayaran' => 'Menunggu Verifikasi',
                    'tanggal_bayar' => null,
                ]
            );
        }

        if ($booking2) {
            Pembayaran::updateOrCreate(
                ['kode_transaksi' => 'TRX-202612-002'],
                [
                    'pemesanan_id' => $booking2->id,
                    'metode_pembayaran' => 'QRIS',
                    'jumlah_bayar' => $booking2->total_harga,
                    'bukti_pembayaran' => 'bukti-pembayaran/contoh-struk-2.jpg',
                    'status_pembayaran' => 'Lunas',
                    'tanggal_bayar' => '2026-12-02 13:15:00',
                ]
            );
        }

        // 2) Data dummy: pembayaran acak dibuat oleh PembayaranFactory
        Pembayaran::factory()->count(4)->create();
    }
}