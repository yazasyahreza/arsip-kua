<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calon_pengantin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pernikahan_id')->constrained('pernikahan')->cascadeOnDelete();
            $table->enum('peran', ['suami', 'istri']);
            // NIK disimpan terenkripsi (cast 'encrypted'), pencarian lewat nik_hash
            $table->text('nik')->nullable();
            $table->string('nik_hash', 64)->nullable()->index();
            $table->string('nama')->index();
            $table->string('tempat_lahir')->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->string('pendidikan', 50)->nullable();
            $table->text('alamat')->nullable();
            $table->string('desa')->nullable();
            $table->string('no_seri_buku', 50)->nullable()->unique();
            $table->string('foto_path')->nullable();
            $table->timestamps();

            $table->unique(['pernikahan_id', 'peran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calon_pengantin');
    }
};
