<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wali_nikah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pernikahan_id')->constrained('pernikahan')->cascadeOnDelete();
            $table->string('nama');
            $table->string('hubungan', 50)->nullable(); // mis. ayah kandung (AK)
            $table->enum('jenis_wali', ['nasab', 'hakim'])->default('nasab');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wali_nikah');
    }
};
