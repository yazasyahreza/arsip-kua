<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aksi', 50); // tambah, ubah, hapus, pindah_lokasi, login
            $table->string('nama_tabel', 50)->nullable();
            $table->unsignedBigInteger('record_id')->nullable();
            $table->longText('nilai_lama')->nullable();
            $table->longText('nilai_baru')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('waktu')->useCurrent();

            $table->index(['nama_tabel', 'record_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
