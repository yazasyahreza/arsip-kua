<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Profil milik pengguna yang sedang login: ubah nama, nomor HP, username, dan kata sandi.
 * Email, peran, dan KUA tidak bisa diubah sendiri, melainkan lewat Kepala KUA.
 */
class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profil.edit', ['user' => $request->user()->loadMissing('kua')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',
        ]);

        $user = $request->user();
        $lama = $user->only(['name', 'no_hp']);
        $user->update($data);

        LogAktivitas::catat('ubah_profil', 'users', $user->id, $lama, $user->only(['name', 'no_hp']));

        return redirect()->route('profile.edit')->with('status', 'Profil berhasil diperbarui.');
    }

    public function ubahUsername(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($boleh = $user->tungguGanti('username_diubah_pada')) {
            return back()->withErrors(['username' => 'Username baru bisa diganti lagi pada ' . $boleh->format('d/m/Y H:i') . '.']);
        }

        $request->merge(['username' => strtolower(trim((string) $request->input('username')))]);

        $data = $request->validate([
            'username' => ['required', 'regex:/^[a-z0-9._]{4,30}$/', Rule::unique('users', 'username')->ignore($user->id)],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.regex' => 'Username 4-30 karakter: huruf kecil, angka, titik, atau garis bawah, tanpa spasi.',
            'username.unique' => 'Username ini sudah dipakai akun lain.',
        ]);

        // Menyimpan username yang sama tidak memulai masa tunggu
        if ($data['username'] === $user->username) {
            return back()->withErrors(['username' => 'Username baru harus berbeda dari yang sekarang.']);
        }

        $lama = $user->only(['username']);
        $user->update($data + ['username_diubah_pada' => now()]);

        LogAktivitas::catat('ubah_username', 'users', $user->id, $lama, $user->only(['username']));

        return redirect()->route('profile.edit')->with('status', 'Username berhasil diganti.');
    }

    public function ubahSandi(Request $request): RedirectResponse
    {
        if ($boleh = $request->user()->tungguGanti('sandi_diubah_pada')) {
            return back()->withErrors(['password' => 'Kata sandi baru bisa diganti lagi pada ' . $boleh->format('d/m/Y H:i') . '.']);
        }

        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sama.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
            'password.min' => 'Kata sandi baru minimal :min karakter.',
        ]);

        $user = $request->user();
        $user->update(['password' => $data['password'], 'harus_ganti_sandi' => false, 'sandi_diubah_pada' => now()]);

        // Perangkat lain yang masih login dengan akun ini dikeluarkan (sesi disimpan di database)
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        // Aplikasi Android yang masih login dengan sandi lama juga keluar
        if (method_exists($user, 'tokens')) {
            $user->tokens()->delete();
        }

        LogAktivitas::catat('ganti_sandi', 'users', $user->id);

        return redirect()->route('profile.edit')->with('status', 'Kata sandi berhasil diganti.');
    }
}
