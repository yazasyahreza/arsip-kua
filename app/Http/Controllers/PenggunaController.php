<?php

namespace App\Http\Controllers;

use App\Models\Kua;
use App\Models\LogAktivitas;
use App\Models\User;
use App\Support\Kategori;
use App\Support\SandiSementara;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Pengelolaan akun.
 * - Kepala KUA     : hanya akun petugas di KUA-nya sendiri.
 * - Admin kabupaten: akun Kepala KUA dan petugas di semua KUA.
 * Tidak ada yang bisa mengelola akunnya sendiri di sini, dan tidak ada akun yang dihapus.
 */
class PenggunaController extends Controller
{
    /** Hanya akun yang berhak dikelola oleh pengguna yang sedang login. */
    private function dapatDikelola(): Builder
    {
        $saya = auth()->user();
        $query = User::query()->with('kua')->where('id', '!=', $saya->id);

        if ($saya->isAdminKabupaten()) {
            return $query->whereIn('role', [User::ROLE_KEPALA_KUA, User::ROLE_PETUGAS]);
        }

        return $query->where('kua_id', $saya->kua_id)->where('role', User::ROLE_PETUGAS);
    }

    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('q', ''));

        $pengguna = $this->dapatDikelola()
            ->when($cari !== '', function (Builder $q) use ($cari) {
                $q->where(function (Builder $w) use ($cari) {
                    $w->where('name', 'like', "%{$cari}%")
                      ->orWhere('username', 'like', "%{$cari}%")
                      ->orWhere('email', 'like', "%{$cari}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('pengguna.index', compact('pengguna', 'cari'));
    }

    public function create(Request $request): View
    {
        $saya = $request->user();

        return view('pengguna.create', [
            'adalahAdmin' => $saya->isAdminKabupaten(),
            'daftarKua' => $saya->isAdminKabupaten() ? Kua::orderBy('nama')->get() : collect(),
            'kuaSaya' => $saya->kua,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $saya = $request->user();
        $adalahAdmin = $saya->isAdminKabupaten();

        // Kepala KUA hanya boleh membuat petugas di KUA-nya
        if (! $adalahAdmin) {
            $request->merge(['role' => User::ROLE_PETUGAS]);
        }

        $request->merge(['username' => strtolower(trim((string) $request->input('username')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'regex:/^[a-z0-9._]{4,30}$/', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in($adalahAdmin
                ? [User::ROLE_PETUGAS, User::ROLE_KEPALA_KUA]
                : [User::ROLE_PETUGAS])],
            // Petugas wajib punya tepat satu bidang tugas
            'bidang' => ['nullable', 'required_if:role,' . User::ROLE_PETUGAS, Rule::in(array_keys(Kategori::semua()))],
            'kua_id' => [$adalahAdmin ? 'required' : 'nullable', 'exists:kua,id'],
        ], $this->pesan());

        $sandi = SandiSementara::buat();

        $baru = User::create([
            'kua_id' => $adalahAdmin ? $data['kua_id'] : $saya->kua_id,
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
            'role' => $data['role'],
            'bidang' => $data['role'] === User::ROLE_PETUGAS ? $data['bidang'] : null,
            'password' => $sandi,
            'is_active' => true,
            'harus_ganti_sandi' => true,
            'dibuat_oleh' => $saya->id,
        ]);

        LogAktivitas::catat('tambah', 'users', $baru->id, null, [
            'name' => $baru->name, 'username' => $baru->username, 'email' => $baru->email,
            'role' => $baru->role, 'bidang' => $baru->bidang, 'kua_id' => $baru->kua_id,
        ]);

        return redirect()->route('pengguna.index')->with('sandi_baru', [
            'jenis' => 'dibuat',
            'nama' => $baru->name,
            'username' => $baru->username,
            'email' => $baru->email,
            'sandi' => $sandi,
        ]);
    }

    public function edit(int $pengguna): View
    {
        return view('pengguna.edit', [
            'target' => $this->dapatDikelola()->findOrFail($pengguna),
        ]);
    }

    public function update(Request $request, int $pengguna): RedirectResponse
    {
        $target = $this->dapatDikelola()->findOrFail($pengguna);

        $request->merge(['username' => strtolower(trim((string) $request->input('username')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'regex:/^[a-z0-9._]{4,30}$/', Rule::unique('users', 'username')->ignore($target->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($target->id)],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ] + ($target->isPetugas()
            ? ['bidang' => ['required', Rule::in(array_keys(Kategori::semua()))]]
            : []), $this->pesan());

        $lama = $target->only(['name', 'username', 'email', 'no_hp', 'bidang']);
        $target->update($data);

        LogAktivitas::catat('ubah', 'users', $target->id, $lama, $target->only(['name', 'username', 'email', 'no_hp', 'bidang']));

        return redirect()->route('pengguna.index')->with('status', "Data {$target->name} berhasil diperbarui.");
    }

    public function resetSandi(int $pengguna): RedirectResponse
    {
        $target = $this->dapatDikelola()->findOrFail($pengguna);
        $sandi = SandiSementara::buat();

        $target->update([
            'password' => $sandi,
            'harus_ganti_sandi' => true,
        ]);

        $this->akhiriSesi($target);
        LogAktivitas::catat('reset_sandi', 'users', $target->id);

        return redirect()->route('pengguna.index')->with('sandi_baru', [
            'jenis' => 'direset',
            'nama' => $target->name,
            'username' => $target->username,
            'email' => $target->email,
            'sandi' => $sandi,
        ]);
    }

    public function toggleAktif(int $pengguna): RedirectResponse
    {
        $target = $this->dapatDikelola()->findOrFail($pengguna);

        $target->update(['is_active' => ! $target->is_active]);

        if (! $target->is_active) {
            $this->akhiriSesi($target);
        }

        LogAktivitas::catat($target->is_active ? 'aktifkan' : 'nonaktifkan', 'users', $target->id);

        $pesan = $target->is_active ? 'diaktifkan kembali' : 'dinonaktifkan';

        return redirect()->route('pengguna.index')->with('status', "Akun {$target->name} {$pesan}.");
    }

    /** Memaksa pengguna keluar dari semua perangkat (sesi disimpan di database). */
    private function akhiriSesi(User $user): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }

        // Token aplikasi Android juga dicabut
        if (method_exists($user, 'tokens')) {
            $user->tokens()->delete();
        }
    }

    private function pesan(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.regex' => 'Username 4-30 karakter: huruf kecil, angka, titik, atau garis bawah, tanpa spasi.',
            'username.unique' => 'Username ini sudah dipakai akun lain.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'role.required' => 'Peran wajib dipilih.',
            'role.in' => 'Peran yang dipilih tidak diizinkan.',
            'bidang.required' => 'Bidang tugas wajib dipilih.',
            'bidang.required_if' => 'Bidang tugas wajib dipilih untuk petugas.',
            'bidang.in' => 'Bidang tugas yang dipilih tidak valid.',
            'kua_id.required' => 'KUA wajib dipilih.',
            'kua_id.exists' => 'KUA yang dipilih tidak ditemukan.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',
        ];
    }
}
