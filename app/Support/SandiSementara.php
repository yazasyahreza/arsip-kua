<?php

namespace App\Support;

class SandiSementara
{
    /**
     * Membuat kata sandi sementara 10 karakter (2 huruf besar, 5 huruf kecil, 3 angka).
     * Huruf yang mudah tertukar (I, O, l, 0, 1) tidak dipakai agar mudah dibaca dan diketik.
     */
    public static function buat(): string
    {
        return self::ambil('ABCDEFGHJKLMNPQRSTUVWXYZ', 2)
            . self::ambil('abcdefghjkmnpqrstuvwxyz', 5)
            . self::ambil('23456789', 3);
    }

    private static function ambil(string $karakter, int $jumlah): string
    {
        $hasil = '';
        $batas = strlen($karakter) - 1;

        for ($i = 0; $i < $jumlah; $i++) {
            $hasil .= $karakter[random_int(0, $batas)];
        }

        return $hasil;
    }
}
