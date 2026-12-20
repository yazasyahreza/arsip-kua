<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pernikahan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->unique()->constrained('arsip')->cascadeOnDelete();
            // Kolom dibuat nullable di database; kewajiban isi diatur di validasi form
            // (arsip lama boleh tidak lengkap).
            $table->string('no_akta', 50)->nullable()->unique();
            $table->date('tgl_akad')->nullable()->index();
            $table->enum('tempat_akad', ['KT', 'BD'])->nullable();
            $table->date('tgl_pencatatan')->nullable();
            $table->string('nama_penghulu')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pernikahan');
    }
};
