<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan saat: php artisan migrate
     */
    public function up(): void
    {
        Schema::table('kategori_kamar', function (Blueprint $table) {
            $table->string('status')->default('aktif')->after('deskripsi');
        });
    }

    /**
     * * Jalankan saat: php artisan migrate
     */
    public function down(): void
    {
        Schema::table('kategori_kamar', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};