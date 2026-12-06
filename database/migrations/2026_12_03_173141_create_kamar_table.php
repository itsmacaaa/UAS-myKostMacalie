<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Dijalankan saat: php artisan migrate
     */
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table) {
            $table->id();                                                              // id (primary key, auto increment)
            $table->foreignId('kategori_kamar_id')
                  ->constrained('kategori_kamar')
                  ->cascadeOnDelete();                                                // relasi ke kategori_kamar
            $table->string('nama_kamar', 100);                                          // contoh: Kamar Melati 01
            $table->string('nomor_kamar', 30)->nullable();                              // contoh: A-01
            $table->unsignedInteger('harga_bulanan');                                   // harga sewa per bulan
            $table->unsignedInteger('stok')->default(0);                                // jumlah unit tersedia
            $table->string('status', 30)->default('Tersedia');                          // Tersedia / Penuh / Perbaikan
            $table->text('fasilitas')->nullable();                                      // fasilitas kamar
            $table->text('deskripsi')->nullable();                                       // deskripsi tambahan
            $table->string('foto')->nullable();                                         // path foto kamar di storage
            $table->timestamps();
        });
    }

    /**
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
