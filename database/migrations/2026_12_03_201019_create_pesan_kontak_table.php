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
        Schema::create('pesan_kontak', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email', 150);
            $table->string('subjek', 150)->nullable();
            $table->text('pesan');
            $table->timestamps();
        });
    }

    /**
     * Jalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('pesan_kontak');
    }
};
