<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            $table->string('nama_lengkap');
            $table->string('nomor_wa');
            $table->string('file_path');
            $table->string('file_name');
            $table->enum('color_mode', ['grayscale', 'full_color'])->default('grayscale');
            $table->enum('paper_size', ['A4', 'A4s', 'F4'])->default('A4');
            $table->integer('jumlah_halaman')->default(1);
            $table->integer('jumlah_rangkap')->default(1);
            $table->integer('base_total')->default(0);
            $table->integer('unique_code')->default(0);
            $table->integer('grand_total')->default(0);
            $table->enum('status', ['menunggu', 'diproses', 'selesai', 'dibatalkan'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
