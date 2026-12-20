<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('masjid', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->unique()->constrained('arsip')->cascadeOnDelete();
            $table->string('nama')->index();
            $table->enum('jenis', ['masjid', 'musala'])->default('masjid');
            $table->text('alamat')->nullable();
            $table->string('desa')->nullable();
            $table->unsignedSmallInteger('tahun_berdiri')->nullable();
            $table->unsignedInteger('daya_tampung')->nullable();
            $table->enum('status_tanah', ['wakaf', 'hak_milik', 'sewa', 'lainnya'])->nullable();
            $table->timestamps();
        });

        Schema::create('majelis_taklim', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->unique()->constrained('arsip')->cascadeOnDelete();
            $table->string('nama')->index();
            $table->text('alamat')->nullable();
            $table->string('desa')->nullable();
            $table->string('pengasuh')->nullable();
            $table->unsignedSmallInteger('tahun_berdiri')->nullable();
            $table->unsignedInteger('jumlah_jamaah')->nullable();
            $table->string('jadwal_kegiatan')->nullable();
            $table->timestamps();
        });

        // Dipakai bersama oleh masjid dan majelis taklim
        Schema::create('pengurus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->constrained('arsip')->cascadeOnDelete();
            $table->string('nama');
            $table->string('jabatan')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengurus');
        Schema::dropIfExists('majelis_taklim');
        Schema::dropIfExists('masjid');
    }
};
