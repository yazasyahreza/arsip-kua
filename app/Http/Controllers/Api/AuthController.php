<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private const MAKS_GAGAL = 5;
    private const DETIK_KUNCI = 900; // 15 menit
    private const HARI_BERLAKU = 7;

    public function login(Request $request): JsonResponse
    {
        // Aplikasi Android lama masih mengirim "email", jadi keduanya diterima
        $request->merge(['login' => trim((string) ($request->input('login') ?? $request->input('email')))]);

        $data = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $user = User::dariLogin($data['login']);
        $kunci = 'api-login:' . ($user?->id ?? Str::lower($data['login'])) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($kunci, self::MAKS_GAGAL)) {
            $menit = (int) ceil(RateLimiter::availableIn($kunci) / 60);

            return response()->json([
                'message' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$menit} menit.",
            ], 429);
        }

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($kunci, self::DETIK_KUNCI);
            LogAktivitas::catat('login_gagal', 'users', $user?->id);

            // Pesan sama untuk akun salah maupun sandi salah
            return response()->json(['message' => 'Username/email atau kata sandi salah.'], 422);
        }

        RateLimiter::clear($kunci);

        // Pemeriksaan di bawah ini baru dilakukan setelah sandi benar
        if (! $user->is_active) {
            return response()->json(['message' => 'Akun Anda dinonaktifkan. Silakan hubungi admin.'], 403);
        }

        if (! in_array($user->role, [User::ROLE_KEPALA_KUA, User::ROLE_ADMIN_KABUPATEN], true)) {
            return response()->json(['message' => 'Aplikasi ini khusus Kepala KUA. Petugas menggunakan website.'], 403);
        }

        if ($user->harus_ganti_sandi) {
            return response()->json([
                'message' => 'Anda harus mengganti kata sandi sementara terlebih dahulu lewat website, lalu login kembali di sini.',
            ], 403);
        }

        $perangkat = $data['device_name'] ?? 'android';
        $user->tokens()->where('name', $perangkat)->delete(); // satu token aktif per perangkat

        $berlaku = now()->addDays(self::HARI_BERLAKU);
        $token = $user->createToken($perangkat, ['*'], $berlaku)->plainTextToken;

        $user->forceFill(['terakhir_login' => now()])->saveQuietly();
        LogAktivitas::create([
            'user_id' => $user->id,
            'aksi' => 'login_api',
            'nama_tabel' => 'users',
            'record_id' => $user->id,
            'ip_address' => $request->ip(),
            'waktu' => now(),
        ]);

        return response()->json([
            'token' => $token,
            'berlaku_hingga' => $berlaku->toIso8601String(),
            'user' => $this->dataUser($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Berhasil keluar.']);
    }

    public function saya(Request $request): JsonResponse
    {
        return response()->json($this->dataUser($request->user()));
    }

    private function dataUser(User $user): array
    {
        $user->loadMissing('kua');

        return [
            'id' => $user->id,
            'nama' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'peran' => $user->role,
            'peran_label' => $user->isAdminKabupaten() ? 'Admin Kabupaten' : 'Kepala KUA',
            'kua' => $user->kua->nama ?? 'Semua KUA',
        ];
    }
}
