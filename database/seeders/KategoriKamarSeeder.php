<?php

namespace Database\Seeders;

use App\Models\KategoriKamar;
use Illuminate\Database\Seeder;

class KategoriKamarSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Data manual: kategori warna kamar utama Kost MACALIE
        $daftarKategori = [
            [
                'nama_kategori' => 'Soft & Pastel',
                'deskripsi'     => 'Kamar bernuansa pastel yang lembut, cerah, dan menenangkan untuk istirahat nyaman.',
            ],
            [
                'nama_kategori' => 'Warm & Earth Tone',
                'deskripsi'     => 'Kamar bernuansa hangat dan alami seperti kayu dan tanah dengan kesan homey serta estetik.',
            ],
            [
                'nama_kategori' => 'Monochrome & Bold',
                'deskripsi'     => 'Kamar dengan karakter warna tegas, bersih, dan modern mulai dari monokrom hingga warna gelap elegan.',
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