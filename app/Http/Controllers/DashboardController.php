<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\User;
use App\Support\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $dasar = fn() => Arsip::query()
            ->when(! $user->isAdminKabupaten(), fn($q) => $q->where('kua_id', $user->kua_id))
            ->when($user->isPetugas(), fn($q) => $q->whereIn('jenis_arsip_id', array_map(
                fn(string $slug) => Kategori::jenisId($slug),
                array_keys($user->daftarKategori())
            )));

        // Petugas yang sudah punya bidang mendapat dashboard khusus satu bidang
        if ($user->bisaMengelolaArsip()) {
            return view('dashboard-petugas', [
                'bidang' => $user->bidang,
                'namaBidang' => Kategori::nama($user->bidang),
                'total' => $dasar()->count(),
                'bulanIni' => $dasar()->where('created_at', '>=', now()->startOfMonth())->count(),
                'hariIni' => $dasar()->where('created_at', '>=', now()->startOfDay())->count(),
                'terbaru' => $dasar()->latest('id')->limit(3)->get(),
            ]);
        }

        $mulaiBulan = now()->startOfMonth();

        $perJenis = $dasar()
            ->selectRaw('jenis_arsip_id, COUNT(*) as total')
            ->groupBy('jenis_arsip_id')
            ->pluck('total', 'jenis_arsip_id');

        $perJenisBulanIni = $dasar()
            ->where('created_at', '>=', $mulaiBulan)
            ->selectRaw('jenis_arsip_id, COUNT(*) as total')
            ->groupBy('jenis_arsip_id')
            ->pluck('total', 'jenis_arsip_id');

        $kategori = [];
        foreach ($user->daftarKategori() as $slug => $info) {
            $id = Kategori::jenisId($slug);
            $kategori[] = [
                'slug' => $slug,
                'nama' => $info['nama'],
                'total' => (int) ($perJenis[$id] ?? 0),
                'bulanIni' => (int) ($perJenisBulanIni[$id] ?? 0),
            ];
        }

        $data = [
            'total' => (int) $perJenis->sum(),
            'bulanIni' => (int) $perJenisBulanIni->sum(),
            'kategori' => $kategori,
            'terbaru' => $dasar()->with('jenisArsip')->latest('id')->limit(3)->get(),
        ];

        // Petugas yang belum diberi bidang
        if ($user->isPetugas()) {
            abort(403, 'Anda belum diberi bidang tugas. Silakan hubungi Kepala KUA.');
        }

        // Kepala KUA: petugas di KUA-nya. Admin kabupaten: petugas semua KUA.
        $petugas = User::query()
            ->where('role', User::ROLE_PETUGAS)
            ->when(! $user->isAdminKabupaten(), fn($q) => $q->where('kua_id', $user->kua_id))
            ->with('kua')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        return view('dashboard-kepala', $data + [
            'petugas' => $petugas,
            // Jumlah arsip yang diinput tiap petugas pada bulan ini
            'inputPetugas' => $dasar()
                ->where('created_at', '>=', $mulaiBulan)
                ->selectRaw('dibuat_oleh, COUNT(*) as total')
                ->groupBy('dibuat_oleh')
                ->pluck('total', 'dibuat_oleh'),
        ]);
    }
}
