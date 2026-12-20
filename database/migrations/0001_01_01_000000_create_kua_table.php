<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kua', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kua', 30)->unique();
            $table->string('nama');
            $table->string('kecamatan');
            $table->string('kabupaten');
            $table->text('alamat')->nullable();
            $table->string('telepon', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kua');
    }
};
