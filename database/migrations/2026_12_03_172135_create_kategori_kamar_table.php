<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function up(): void
    {
        Schema::create('kategori_kamar', function (Blueprint $table) {
            $table->id();                                    // id (primary key, auto increment)
            $table->string('nama_kategori', 100);            // VARCHAR(100), misal: VIP, Standar, AC
            $table->text('deskripsi')->nullable();           // Keterangan tambahan kategori (opsional)
            $table->timestamps();                            // created_at & updated_at
        });
    }

    /**
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori_kamar');
    }
};
