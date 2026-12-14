<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriKamar extends Model
{
    
    use HasFactory;

    // Nama tabel ditulis manual karena Laravel akan menebak "kategori_kamars"
    protected $table = 'kategori_kamar';

    // Kolom yang boleh diisi secara massal (create / update)
    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'status',
    ];

    // Satu kategori kamar memiliki banyak kamar
    public function kamar()
    {
        return $this->hasMany(Kamar::class, 'kategori_kamar_id');
    }
}