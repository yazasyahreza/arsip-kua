<?php

namespace Database\Seeders;

use App\Models\JenisArsip;
use App\Models\Kua;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Empat kategori arsip
        foreach ([
            ['kode' => JenisArsip::NIKAH, 'nama' => 'Nikah'],
            ['kode' => JenisArsip::WAKAF, 'nama' => 'Wakaf'],
            ['kode' => JenisArsip::MASJID, 'nama' => 'Masjid'],
            ['kode' => JenisArsip::MAJELIS, 'nama' => 'Majelis Taklim'],
        ] as $jenis) {
            JenisArsip::updateOrCreate(['kode' => $jenis['kode']], $jenis);
        }

        // KUA pertama (pilot). Ganti kode_kua dengan kode resmi bila ada.
        $kua = Kua::updateOrCreate(
            ['kode_kua' => 'PAITON'],
            [
                'nama' => 'KUA Kecamatan Paiton',
                'kecamatan' => 'Paiton',
                'kabupaten' => 'Probolinggo',
            ]
        );

        // Akun pertama dibuat lewat seeder karena tidak ada tombol register.
        // Kata sandi acak ditampilkan sekali di terminal, wajib diganti saat login pertama.
        $sandiKepala = Str::random(12);
        User::updateOrCreate(
            ['email' => 'kepala@kua-paiton.test'],
            [
                'kua_id' => $kua->id,
                'name' => 'Kepala KUA Paiton',
                'username' => 'kepala',
                'role' => User::ROLE_KEPALA_KUA,
                'password' => $sandiKepala,
                'is_active' => true,
                'harus_ganti_sandi' => true,
            ]
        );

        $sandiAdmin = Str::random(12);
        User::updateOrCreate(
            ['email' => 'admin@kemenag-probolinggo.test'],
            [
                'kua_id' => null,
                'name' => 'Admin Kabupaten',
                'username' => 'admin',
                'role' => User::ROLE_ADMIN_KABUPATEN,
                'password' => $sandiAdmin,
                'is_active' => true,
                'harus_ganti_sandi' => true,
            ]
        );

        $this->command?->info('Akun awal (ganti email dan kata sandi sebelum dipakai sungguhan):');
        $this->command?->info("  Kepala KUA : kepala@kua-paiton.test / {$sandiKepala}");
        $this->command?->info("  Admin      : admin@kemenag-probolinggo.test / {$sandiAdmin}");
    }
}
