<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('user');
            $table->string('kode')->unique();
            $table->string('no_meja');
            $table->string('nama_pemesan')->nullable();
            $table->enum('status', ['diproses', 'selesai'])->default('diproses');
            $table->integer('total_harga')->default(0);
            $table->enum('metode_bayar', ['cash', 'qris'])->nullable();
            $table->string('bukti_transfer')->nullable();
            $table->integer('jumlah_bayar')->nullable();
            $table->integer('kembalian')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
