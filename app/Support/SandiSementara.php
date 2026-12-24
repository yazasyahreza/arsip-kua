<?php

namespace App\Support;

class SandiSementara
{
    /** Sandi awal yang sama untuk akun baru dan reset sandi. Wajib diganti saat login pertama. */
    public const BAWAAN = '12345678';

    public static function buat(): string
    {
        return self::BAWAAN;
    }
}
