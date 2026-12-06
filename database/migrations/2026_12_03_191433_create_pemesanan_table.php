<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan saat: php artisan migrate:rollback
     */
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kamar_id')->constrained('kamar')->restrictOnDelete();
            $table->string('kode_booking', 30)->unique();
            $table->date('tanggal_mulai');
            $table->unsignedInteger('durasi_bulan');
            $table->date('tanggal_selesai');
            $table->unsignedInteger('total_harga');
            $table->string('status', 30)->default('Menunggu Pembayaran');
            $table->dateTime('waktu_checkin')->nullable();
            $table->dateTime('waktu_checkout')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Jalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};