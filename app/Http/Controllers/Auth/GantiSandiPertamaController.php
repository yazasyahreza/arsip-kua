<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class GantiSandiPertamaController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if (! $request->user()->harus_ganti_sandi) {
            return redirect()->route('dashboard');
        }

        return view('auth.ganti-sandi');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Kata sandi sementara wajib diisi.',
            'current_password.current_password' => 'Kata sandi sementara tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sama.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi sementara.',
            'password.min' => 'Kata sandi baru minimal :min karakter.',
        ]);

        $user = $request->user();
        $user->update([
            'password' => $validated['password'], // di-hash otomatis oleh cast pada model User
            'harus_ganti_sandi' => false,
        ]);

        LogAktivitas::catat('ganti_sandi', 'users', $user->id);

        return redirect()->route('dashboard')->with('status', 'Kata sandi berhasil diganti.');
    }
}
