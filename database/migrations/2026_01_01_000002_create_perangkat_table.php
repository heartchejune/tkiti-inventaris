<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perangkat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ruangan_id')->constrained('ruangan')->restrictOnDelete();
            $table->string('kode_aset', 40)->unique();
            $table->string('nama_perangkat', 150);
            $table->enum('kategori', [
                'Komputer / PC Klien',
                'Server Lokal CBT',
                'Perangkat Jaringan',
                'Kabel & Infrastruktur Jaringan',
                'Keamanan & Monitoring',
                'Daya & Pendukung',
            ]);
            $table->text('merk_spesifikasi')->nullable();
            $table->unsignedTinyInteger('no_meja')->nullable();
            $table->unsignedTinyInteger('no_bilik')->nullable();
            $table->string('lokasi_detail', 120)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->year('tahun_pengadaan')->nullable();
            $table->unsignedInteger('jumlah')->default(1);
            $table->enum('kondisi', [
                'Baik',
                'Rusak Ringan',
                'Rusak Berat',
                'Sedang Diperbaiki',
                'Diganti',
            ])->default('Baik');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['ruangan_id', 'no_meja', 'no_bilik']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perangkat');
    }
};
