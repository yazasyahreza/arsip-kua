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
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'login.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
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

        $login = trim((string) $this->input('login'));

        if (! Auth::attempt([User::kolomLogin($login) => $login, 'password' => $this->input('password')])) {
            RateLimiter::hit($this->kunciAkun(), self::DETIK_KUNCI);
            RateLimiter::hit($this->kunciIp(), self::DETIK_KUNCI);
            $this->catatGagal();

            // Pesan sama untuk akun salah maupun sandi salah, agar akun tidak bisa ditebak
            throw ValidationException::withMessages([
                'login' => 'Username/email atau kata sandi salah.',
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
                'login' => "Terlalu banyak percobaan login yang gagal. Silakan coba lagi dalam {$menit} menit.",
            ]);
        }
    }

    /** Dicatat tanpa menyimpan isian yang diketik (orang kadang salah mengetik sandi di kolom ini). */
    private function catatGagal(): void
    {
        $user = User::dariLogin(trim((string) $this->input('login')));

        LogAktivitas::catat('login_gagal', 'users', $user?->id);
    }

    private function kunciAkun(): string
    {
        // Username dan email milik akun yang sama berbagi satu penghitung percobaan
        $login = trim((string) $this->input('login'));
        $akun = User::dariLogin($login)?->id ?? Str::lower($login);

        return 'login-akun:' . Str::transliterate($akun . '|' . $this->ip());
    }

    private function kunciIp(): string
    {
        return 'login-ip:' . $this->ip();
    }
}
