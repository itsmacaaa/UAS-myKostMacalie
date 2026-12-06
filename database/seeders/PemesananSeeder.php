<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Pemesanan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PemesananSeeder extends Seeder
{
    public function run(): void
    {
        $penyewa = User::where('email', 'penyewa@kostmacalie.test')->first() ?? User::first();
        $kamars = Kamar::orderBy('id')->get();

        if (! $penyewa || $kamars->isEmpty()) {
            return;
        }

        $kamar1 = $kamars->first();
        $kamar2 = $kamars->skip(1)->first() ?? $kamar1;
        $harga1 = (int) ($kamar1->harga_bulanan ?? $kamar1->harga ?? 1200000);
        $harga2 = (int) ($kamar2->harga_bulanan ?? $kamar2->harga ?? 1500000);

        // 1) Data manual: 2 contoh pemesanan
        Pemesanan::updateOrCreate(
            ['kode_booking' => 'BK-202612-001'],
            [
                'user_id' => $penyewa->id,
                'kamar_id' => $kamar1->id,
                'tanggal_mulai' => '2026-12-01',
                'durasi_bulan' => 1,
                'tanggal_selesai' => Carbon::parse('2026-12-01')->addMonth()->toDateString(),
                'total_harga' => $harga1 * 1,
                'status' => 'Menunggu Pembayaran',
                'waktu_checkin' => null,
                'waktu_checkout' => null,
                'catatan' => 'Contoh pemesanan pertama.',
            ]
        );

        Pemesanan::updateOrCreate(
            ['kode_booking' => 'BK-202612-002'],
            [
                'user_id' => $penyewa->id,
                'kamar_id' => $kamar2->id,
                'tanggal_mulai' => '2026-12-02',
                'durasi_bulan' => 2,
                'tanggal_selesai' => Carbon::parse('2026-12-02')->addMonths(2)->toDateString(),
                'total_harga' => $harga2 * 2,
                'status' => 'Check-In',
                'waktu_checkin' => '2026-12-02 14:00:00',
                'waktu_checkout' => null,
                'catatan' => 'Contoh pemesanan kedua.',
            ]
        );

        // 2) Data dummy: pemesanan acak dibuat oleh PemesananFactory
        Pemesanan::factory()->count(4)->create();
    }
}