<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Bidang tugas petugas: nikah, wakaf, masjid, atau majelis.
            // Kosong = belum diberi tugas (petugas) atau tidak dipakai (Kepala KUA dan admin).
            $table->string('bidang', 20)->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('bidang');
        });
    }
};
