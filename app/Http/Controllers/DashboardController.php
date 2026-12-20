<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Support\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $dasar = fn () => Arsip::query()
            ->when(! $user->isAdminKabupaten(), fn ($q) => $q->where('kua_id', $user->kua_id));

        $perJenis = $dasar()
            ->selectRaw('jenis_arsip_id, COUNT(*) as total')
            ->groupBy('jenis_arsip_id')
            ->pluck('total', 'jenis_arsip_id');

        $kategori = [];
        foreach (Kategori::semua() as $slug => $info) {
            $kategori[] = [
                'slug' => $slug,
                'nama' => $info['nama'],
                'total' => (int) ($perJenis[Kategori::jenisId($slug)] ?? 0),
            ];
        }

        return view('dashboard', [
            'total' => (int) $perJenis->sum(),
            'bulanIni' => $dasar()->where('created_at', '>=', now()->startOfMonth())->count(),
            'kategori' => $kategori,
            'terbaru' => $dasar()->with('jenisArsip')->latest('id')->limit(5)->get(),
        ]);
    }
}
