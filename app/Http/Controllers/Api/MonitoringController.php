<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Support\Kategori;
use App\Support\KelengkapanArsip;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MonitoringController extends Controller
{
    /** Kepala KUA hanya melihat KUA-nya, admin kabupaten melihat semua (null = semua). */
    private function kuaId(Request $request): ?int
    {
        $user = $request->user();

        return $user->isAdminKabupaten() ? null : $user->kua_id;
    }

    public function ringkasan(Request $request): JsonResponse
    {
        $kuaId = $this->kuaId($request);
        $dasar = fn () => Arsip::query()->when($kuaId, fn ($q) => $q->where('kua_id', $kuaId));

        // Per kategori: total dan yang diinput bulan ini
        $mulaiBulan = now()->startOfMonth();
        $hitung = $dasar()
            ->selectRaw('jenis_arsip_id, COUNT(*) as total, SUM(created_at >= ?) as bulan_ini', [$mulaiBulan->toDateTimeString()])
            ->groupBy('jenis_arsip_id')
            ->get()
            ->keyBy('jenis_arsip_id');

        $perKategori = [];
        $total = 0;
        foreach (Kategori::semua() as $slug => $info) {
            $baris = $hitung->get(Kategori::jenisId($slug));
            $jumlah = (int) ($baris->total ?? 0);
            $total += $jumlah;
            $perKategori[] = [
                'slug' => $slug,
                'nama' => $info['nama'],
                'total' => $jumlah,
                'bulan_ini' => (int) ($baris->bulan_ini ?? 0),
            ];
        }

        // Jumlah arsip yang diinput per bulan, 6 bulan terakhir
        $awal = now()->startOfMonth()->subMonths(5);
        $dataBulan = $dasar()
            ->where('created_at', '>=', $awal->toDateTimeString())
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as bulan, COUNT(*) as total")
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $perBulan = [];
        for ($i = 0; $i < 6; $i++) {
            $b = $awal->copy()->addMonths($i);
            $perBulan[] = [
                'bulan' => $b->format('Y-m'),
                'label' => $b->translatedFormat('M y'),
                'total' => (int) ($dataBulan[$b->format('Y-m')] ?? 0),
            ];
        }

        $terbaru = $dasar()->with('jenisArsip')->latest('id')->limit(5)->get()->map(fn ($a) => [
            'id' => $a->id,
            'kategori' => Kategori::slugDariKode($a->jenisArsip->kode),
            'kategori_nama' => $a->jenisArsip->nama,
            'judul' => $a->judul,
            'lokasi_penyimpanan' => $a->lokasi_penyimpanan,
            'dibuat' => $a->created_at->format('d/m/Y'),
        ])->values();

        $kelengkapan = KelengkapanArsip::ringkasan($kuaId);

        return response()->json([
            'kua' => $request->user()->kua->nama ?? 'Semua KUA',
            'total' => $total,
            'bulan_ini' => $perBulan[5]['total'],
            'bulan_lalu' => $perBulan[4]['total'],
            'per_kategori' => $perKategori,
            'per_bulan' => $perBulan,
            'terbaru' => $terbaru,
            'belum_lengkap' => $kelengkapan['belum_lengkap'],
            'rata_kelengkapan' => $kelengkapan['rata_rata'],
        ]);
    }

    public function rekapDesa(Request $request): JsonResponse
    {
        $kuaId = $this->kuaId($request);

        $sumber = [
            'nikah' => fn () => DB::table('calon_pengantin as t')
                ->join('pernikahan as p', 'p.id', '=', 't.pernikahan_id')
                ->join('arsip as a', 'a.id', '=', 'p.arsip_id')
                ->where('t.peran', 'suami'),
            'wakaf' => fn () => DB::table('wakaf as t')->join('arsip as a', 'a.id', '=', 't.arsip_id'),
            'masjid' => fn () => DB::table('masjid as t')->join('arsip as a', 'a.id', '=', 't.arsip_id'),
            'majelis' => fn () => DB::table('majelis_taklim as t')->join('arsip as a', 'a.id', '=', 't.arsip_id'),
        ];

        $hasil = [];
        foreach ($sumber as $slug => $buat) {
            $baris = $buat()
                ->when($kuaId, fn ($q) => $q->where('a.kua_id', $kuaId))
                ->whereNotNull('t.desa')
                ->where('t.desa', '!=', '')
                ->selectRaw('t.desa as desa, COUNT(*) as total')
                ->groupBy('t.desa')
                ->get();

            foreach ($baris as $b) {
                $kunci = Str::lower(trim($b->desa));
                $hasil[$kunci] ??= [
                    'desa' => Str::title(trim($b->desa)),
                    'nikah' => 0, 'wakaf' => 0, 'masjid' => 0, 'majelis' => 0, 'total' => 0,
                ];
                $hasil[$kunci][$slug] += (int) $b->total;
                $hasil[$kunci]['total'] += (int) $b->total;
            }
        }

        usort($hasil, fn ($x, $y) => $y['total'] <=> $x['total']);

        return response()->json(['data' => array_slice(array_values($hasil), 0, 50)]);
    }
}
