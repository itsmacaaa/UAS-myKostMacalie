<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory; // agar model dapat memakai KamarFactory

    protected $table = 'kamar';

    protected $fillable = [
        'kategori_kamar_id',
        'nama_kamar',
        'nomor_kamar',
        'harga_bulanan',
        'stok',
        'status',
        'fasilitas',
        'deskripsi',
        'foto',
    ];

    // Setiap kamar dimiliki oleh satu kategori kamar
    public function kategoriKamar()
    {
        return $this->belongsTo(KategoriKamar::class, 'kategori_kamar_id');
    }

    // Alias relasi agar aman jika ada view/controller yang memanggil $kamar->kategori
    public function kategori()
    {
        return $this->belongsTo(KategoriKamar::class, 'kategori_kamar_id');
    }
}