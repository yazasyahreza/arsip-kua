<?php

namespace App\Support;

/**
 * Captcha penjumlahan sederhana, tanpa layanan luar dan tanpa JavaScript.
 * Jawaban disimpan di sesi server dan hanya berlaku satu kali.
 * Jika nanti dibutuhkan perlindungan lebih kuat, bagian ini bisa diganti
 * dengan Cloudflare Turnstile atau reCAPTCHA tanpa mengubah bagian lain.
 */
class CaptchaSederhana
{
    private const KUNCI = 'captcha_jawaban';

    public static function buat(): string
    {
        $a = random_int(2, 9);
        $b = random_int(2, 9);

        session([self::KUNCI => $a + $b]);

        return "Berapa hasil {$a} + {$b} ?";
    }

    public static function periksa(mixed $jawaban): bool
    {
        $benar = session()->pull(self::KUNCI);

        return $benar !== null
            && is_numeric($jawaban)
            && (int) $jawaban === (int) $benar;
    }
}
