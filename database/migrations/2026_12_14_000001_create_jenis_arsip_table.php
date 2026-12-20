<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_arsip', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique(); // NKH, WKF, MSJ, MJL
            $table->string('nama');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_arsip');
    }
};
