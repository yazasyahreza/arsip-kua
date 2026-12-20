<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kua_id')->constrained('kua')->cascadeOnDelete();
            $table->foreignId('jenis_arsip_id')->constrained('jenis_arsip');
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('diubah_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nomor_arsip', 50);
            $table->string('judul'); // ringkasan untuk pencarian
            // Lokasi diketik manual petugas, mis. "Rak 1 - Baris 3 - Kolom 4"
            $table->string('lokasi_penyimpanan')->index();
            $table->text('catatan_lokasi')->nullable();
            $table->enum('sumber', ['baru', 'arsip_lama'])->default('baru');
            $table->boolean('tampil_publik')->default(true);
            $table->date('tanggal_arsip')->nullable();
            $table->timestamps();

            $table->unique(['kua_id', 'nomor_arsip']);
            $table->index('judul');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip');
    }
};
