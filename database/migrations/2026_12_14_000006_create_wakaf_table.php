<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wakaf', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->unique()->constrained('arsip')->cascadeOnDelete();
            $table->string('no_aiw', 50)->nullable()->unique(); // Akta Ikrar Wakaf
            $table->date('tgl_ikrar')->nullable();
            $table->string('jenis_harta', 100)->nullable();
            $table->decimal('luas_m2', 12, 2)->nullable();
            $table->text('alamat_objek')->nullable();
            $table->string('desa')->nullable();
            $table->string('peruntukan')->nullable(); // masjid, musala, makam, sekolah
            $table->string('no_sertifikat', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('pihak_wakaf', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wakaf_id')->constrained('wakaf')->cascadeOnDelete();
            $table->enum('peran', ['wakif', 'nazhir']);
            $table->enum('jenis', ['perorangan', 'organisasi'])->default('perorangan');
            $table->string('nama');
            $table->text('alamat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pihak_wakaf');
        Schema::dropIfExists('wakaf');
    }
};
