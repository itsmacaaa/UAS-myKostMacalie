<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\KategoriKamar;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Data manual: kamar contoh utama khas Kost MACALIE
        $standard = KategoriKamar::where('nama_kategori', 'Standard')->first() ?? KategoriKamar::first();
        $deluxe   = KategoriKamar::where('nama_kategori', 'Deluxe')->first() ?? KategoriKamar::first();
        $suite    = KategoriKamar::where('nama_kategori', 'Suite')->first() ?? KategoriKamar::first();

        if ($standard) {
            Kamar::updateOrCreate(
                ['nomor_kamar' => 'M-01'],
                [
                    'kategori_kamar_id' => $standard->id,
                    'nama_kamar'        => 'Kamar Sakura',
                    'harga_bulanan'     => 850000,
                    'stok'              => 3,
                    'status'            => 'Tersedia',
                    'fasilitas'         => 'Kasur Single, Lemari Pakaian, Meja Belajar, Kipas Angin, Wi-Fi',
                    'deskripsi'         => 'Kamar nyaman dengan pencahayaan hangat dan sirkulasi udara baik.',
                    'foto'              => 'kamar/1.png',
                ]
            );
        }

        if ($deluxe) {
            Kamar::updateOrCreate(
                ['nomor_kamar' => 'M-02'],
                [
                    'kategori_kamar_id' => $deluxe->id,
                    'nama_kamar'        => 'Kamar Melati',
                    'harga_bulanan'     => 1350000,
                    'stok'              => 2,
                    'status'            => 'Tersedia',
                    'fasilitas'         => 'Kasur Queen, AC, Kamar Mandi Dalam, Lemari, Meja Belajar, Wi-Fi',
                    'deskripsi'         => 'Kamar tipe Deluxe dengan AC dan kamar mandi pribadi di dalam.',
                    'foto'              => 'kamar/2.png',
                ]
            );
        }

        if ($suite) {
            Kamar::updateOrCreate(
                ['nomor_kamar' => 'M-03'],
                [
                    'kategori_kamar_id' => $suite->id,
                    'nama_kamar'        => 'Kamar Mawar',
                    'harga_bulanan'     => 1800000,
                    'stok'              => 0,
                    'status'            => 'Penuh',
                    'fasilitas'         => 'Kasur King, AC, Water Heater, Kamar Mandi Dalam, Sofa Kecil, Wi-Fi',
                    'deskripsi'         => 'Kamar paling luas dengan fasilitas lengkap dan suasana tenang.',
                    'foto'              => 'kamar/3.png',
                ]
            );
        }

        // 2) Data dummy: kamar acak dibuat oleh KamarFactory
        Kamar::factory()->count(12)->create();
    }
}