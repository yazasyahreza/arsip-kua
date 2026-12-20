<?php

namespace App\Http\Requests\Auth;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /** Gagal login berturut-turut untuk satu email dari satu IP sebelum dikunci. */
    private const MAKS_GAGAL_PER_AKUN = 5;

    /** Gagal login dari satu IP (ke email mana pun) sebelum IP itu dikunci. */
    private const MAKS_GAGAL_PER_IP = 20;

    /** Lama penguncian dan jendela penghitungan: 15 menit. */
    private const DETIK_KUNCI = 900;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Mencoba login. "Ingat saya" sengaja dimatikan: komputer kantor dipakai bergantian.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->pastikanTidakTerkunci();

        if (! Auth::attempt($this->only('email', 'password'))) {
            RateLimiter::hit($this->kunciAkun(), self::DETIK_KUNCI);
            RateLimiter::hit($this->kunciIp(), self::DETIK_KUNCI);
            $this->catatGagal();

            // Pesan sama untuk email salah maupun sandi salah, agar email tidak bisa ditebak
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi salah.',
            ]);
        }

        RateLimiter::clear($this->kunciAkun());
    }

    public function pastikanTidakTerkunci(): void
    {
        $daftar = [
            [$this->kunciAkun(), self::MAKS_GAGAL_PER_AKUN],
            [$this->kunciIp(), self::MAKS_GAGAL_PER_IP],
        ];

        foreach ($daftar as [$kunci, $batas]) {
            if (! RateLimiter::tooManyAttempts($kunci, $batas)) {
                continue;
            }

            event(new Lockout($this));

            $menit = (int) ceil(RateLimiter::availableIn($kunci) / 60);

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login yang gagal. Silakan coba lagi dalam {$menit} menit.",
            ]);
        }
    }

    /** Dicatat tanpa menyimpan email yang diketik (orang kadang salah mengetik sandi di kolom email). */
    private function catatGagal(): void
    {
        $user = User::where('email', $this->input('email'))->first();

        LogAktivitas::catat('login_gagal', 'users', $user?->id);
    }

    private function kunciAkun(): string
    {
        return 'login-akun:' . Str::transliterate(Str::lower((string) $this->input('email')) . '|' . $this->ip());
    }

    private function kunciIp(): string
    {
        return 'login-ip:' . $this->ip();
    }
}
