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
        $softPastel = KategoriKamar::where('nama_kategori', 'Soft & Pastel')->first() ?? KategoriKamar::first();
        $warmEarthTone   = KategoriKamar::where('nama_kategori', 'Warm & Earth Tone')->first() ?? KategoriKamar::first();
        $monochromeBold    = KategoriKamar::where('nama_kategori', 'Monochrome & Bold')->first() ?? KategoriKamar::first();

        if ($monochromeBold) {
            Kamar::updateOrCreate(
                ['nomor_kamar' => 'M-01'],
                [
                    'kategori_kamar_id' => $monochromeBold->id,
                    'nama_kamar'        => 'Kamar Ash Grey',
                    'harga_bulanan'     => 850000,
                    'stok'              => 3,
                    'status'            => 'Tersedia',
                    'fasilitas'         => 'Kasur Queen Abu, Sofa Sudut, Meja Belajar, Lemari, Karpet, Wi-Fi',
                    'deskripsi'         => 'Kamar dengan karakter warna tegas, bersih, dan modern.',
                    'foto'              => 'abu.jpg',
                ]
            );
        }

        if ($warmEarthTone) {
            Kamar::updateOrCreate(
                ['nomor_kamar' => 'M-02'],
                [
                    'kategori_kamar_id' => $warmEarthTone->id,
                    'nama_kamar'        => 'Kamar Sage Army',
                    'harga_bulanan'     => 1350000,
                    'stok'              => 2,
                    'status'            => 'Tersedia',
                    'fasilitas'         => 'Kasur Queen, AC, Kamar Mandi Dalam, Lemari, Meja Belajar, Wi-Fi',
                    'deskripsi'         => 'Kamar bernuansa hangat dan alami dengan kesan homey serta estetik.',
                    'foto'              => 'army.jpg',
                ]
            );
        }

        if ($softPastel) {
            Kamar::updateOrCreate(
                ['nomor_kamar' => 'M-03'],
                [
                    'kategori_kamar_id' => $softPastel->id,
                    'nama_kamar'        => 'Kamar Sky Blue',
                    'harga_bulanan'     => 1800000,
                    'stok'              => 0,
                    'status'            => 'Penuh',
                    'fasilitas'         => 'Kasur Queen Biru, Meja Belajar, Rak Buku, Lemari, Kursi Kerja, Wi-Fi',
                    'deskripsi'         => 'Kamar bernuansa pastel yang lembut, cerah, dan menenangkan.',
                    'foto'              => 'biru.jpg',
                ]
            );
        }

        // 2) Data dummy: kamar acak dibuat oleh KamarFactory
        Kamar::factory()->count(12)->create();
    }
}