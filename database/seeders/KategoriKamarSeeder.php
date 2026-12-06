<?php

namespace Database\Seeders;

use App\Models\KategoriKamar;
use Illuminate\Database\Seeder;

class KategoriKamarSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Data manual: kategori kamar utama Kost MACALIE
        $daftarKategori = [
            [
                'nama_kategori' => 'Standard',
                'deskripsi' => 'Kamar nyaman dengan fasilitas dasar untuk kebutuhan harian.',
            ],
            [
                'nama_kategori' => 'Deluxe',
                'deskripsi' => 'Kamar lebih luas dengan fasilitas tambahan seperti AC dan kamar mandi dalam.',
            ],
            [
                'nama_kategori' => 'Suite',
                'deskripsi' => 'Kamar tipe tertinggi dengan ruang luas dan fasilitas lengkap.',
            ],
            [
                'nama_kategori' => 'VIP',
                'deskripsi' => 'Kamar eksklusif dengan kenyamanan ekstra dan privasi terjaga.',
            ],
            [
                'nama_kategori' => 'Ekonomis',
                'deskripsi' => 'Pilihan kamar fungsional dengan harga bulanan terjangkau.',
            ],
        ];

        foreach ($daftarKategori as $item) {
            KategoriKamar::updateOrCreate(
                ['nama_kategori' => $item['nama_kategori']],
                ['deskripsi' => $item['deskripsi']]
            );
        }
    }
}