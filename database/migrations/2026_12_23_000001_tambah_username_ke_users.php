<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 30)->nullable()->unique()->after('name');
        });

        // Akun lama diberi username dari bagian depan emailnya, contoh: reza@gmail.com -> reza
        foreach (DB::table('users')->orderBy('id')->get(['id', 'email']) as $user) {
            $depan = strtolower(strstr($user->email, '@', true) ?: $user->email);
            $dasar = substr(preg_replace('/[^a-z0-9._]/', '', $depan), 0, 25);
            if (strlen($dasar) < 4) {
                $dasar .= 'user';
            }

            $username = $dasar;
            for ($i = 2; DB::table('users')->where('username', $username)->exists(); $i++) {
                $username = $dasar . $i;
            }

            DB::table('users')->where('id', $user->id)->update(['username' => $username]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
