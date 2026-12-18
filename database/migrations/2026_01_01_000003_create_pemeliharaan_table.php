<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeliharaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perangkat_id')->constrained('perangkat')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal_cek');
            $table->enum('kondisi_temuan', ['Baik', 'Rusak Ringan', 'Rusak Berat']);
            $table->text('keluhan')->nullable();
            $table->enum('tindakan', [
                'Tidak Ada',
                'Perbaikan',
                'Ganti Komponen',
                'Ganti Unit',
            ])->default('Tidak Ada');
            $table->enum('status_penanganan', [
                'Menunggu',
                'Diproses',
                'Selesai',
            ])->default('Menunggu');
            $table->text('catatan_teknisi')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeliharaan');
    }
};
