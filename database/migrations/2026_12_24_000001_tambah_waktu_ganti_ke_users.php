<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kosong = belum pernah mengganti sendiri, jadi boleh mengganti kapan saja
            $table->timestamp('username_diubah_pada')->nullable();
            $table->timestamp('sandi_diubah_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username_diubah_pada', 'sandi_diubah_pada']);
        });
    }
};
