<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Support\Kategori;
use App\Support\KelengkapanArsip;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Data arsip untuk aplikasi monitoring. Sengaja TIDAK mengirim NIK, alamat pribadi,
 * dan nomor seri buku nikah, agar data sensitif tidak tersimpan di ponsel.
 */
class ArsipApiController extends Controller
{
    private function dapatDilihat(Request $request): Builder
    {
        $user = $request->user();

        return Arsip::query()
            ->when(! $user->isAdminKabupaten(), fn ($q) => $q->where('kua_id', $user->kua_id))
            ->with(KelengkapanArsip::RELASI);
    }

    public function index(Request $request): JsonResponse
    {
        $cari = $request->string('q')->trim()->toString();
        $slug = $request->string('kategori')->toString();

        $halaman = $this->dapatDilihat($request)
            ->when(Kategori::ada($slug), fn (Builder $q) => $q->where('jenis_arsip_id', Kategori::jenisId($slug)))
            ->when($cari !== '', fn (Builder $q) => $q->where(fn (Builder $w) => $w
                ->where('judul', 'like', "%{$cari}%")
                ->orWhere('nomor_arsip', 'like', "%{$cari}%")
                ->orWhere('lokasi_penyimpanan', 'like', "%{$cari}%")))
            ->latest('id')
            ->paginate(20);

        return response()->json([
            'data' => $halaman->getCollection()->map(fn (Arsip $a) => $this->ringkas($a))->values(),
            'halaman' => $halaman->currentPage(),
            'terakhir' => $halaman->lastPage(),
            'total' => $halaman->total(),
        ]);
    }

    public function show(Request $request, int $arsip): JsonResponse
    {
        $a = $this->dapatDilihat($request)->with(['kua', 'pembuat', 'pengubah'])->findOrFail($arsip);
        $slug = Kategori::slugDariKode($a->jenisArsip->kode);

        return response()->json($this->ringkas($a) + [
            'catatan_lokasi' => $a->catatan_lokasi,
            'tampil_publik' => $a->tampil_publik,
            'kua' => $a->kua->nama ?? null,
            'diinput_oleh' => $a->pembuat->name ?? null,
            'diubah' => $a->updated_at->format('d/m/Y H:i'),
            'rincian' => $this->rincian($a, $slug),
            'kelengkapan' => KelengkapanArsip::hitung($a),
        ]);
    }

    private function ringkas(Arsip $a): array
    {
        $slug = Kategori::slugDariKode($a->jenisArsip->kode);

        return [
            'id' => $a->id,
            'nomor_arsip' => $a->nomor_arsip,
            'kategori' => $slug,
            'kategori_nama' => $a->jenisArsip->nama,
            'judul' => $a->judul,
            'lokasi_penyimpanan' => $a->lokasi_penyimpanan,
            'kelengkapan_persen' => KelengkapanArsip::hitung($a)['persen'],
            'dibuat' => $a->created_at->format('d/m/Y'),
        ];
    }

    /** Daftar label dan nilai yang ditampilkan di layar detail. */
    private function rincian(Arsip $a, string $slug): array
    {
        $baris = [];
        $tambah = function (string $label, mixed $nilai) use (&$baris) {
            $baris[] = ['label' => $label, 'nilai' => filled($nilai) ? (string) $nilai : null];
        };

        if ($slug === 'nikah' && ($p = $a->pernikahan)) {
            $tambah('Suami', $p->calonPengantin->firstWhere('peran', 'suami')?->nama);
            $tambah('Istri', $p->calonPengantin->firstWhere('peran', 'istri')?->nama);
            $tambah('Tanggal akad', $p->tgl_akad?->format('d/m/Y'));
            $tambah('Tempat akad', $p->tempat_akad);
            $tambah('Nomor akta', $p->no_akta);
            $tambah('Penghulu', $p->nama_penghulu);
            $tambah('Desa suami', $p->calonPengantin->firstWhere('peran', 'suami')?->desa);
        }

        if ($slug === 'wakaf' && ($k = $a->wakaf)) {
            $tambah('Nomor AIW', $k->no_aiw);
            $tambah('Tanggal ikrar', $k->tgl_ikrar?->format('d/m/Y'));
            $tambah('Peruntukan', $k->peruntukan);
            $tambah('Jenis harta', $k->jenis_harta);
            $tambah('Luas', $k->luas_m2 !== null ? $k->luas_m2 . ' m2' : null);
            $tambah('Desa', $k->desa);
            $tambah('Wakif', $k->pihak->firstWhere('peran', 'wakif')?->nama);
            $tambah('Nazhir', $k->pihak->firstWhere('peran', 'nazhir')?->nama);
        }

        if ($slug === 'masjid' && ($m = $a->masjid)) {
            $tambah('Nama', $m->nama);
            $tambah('Jenis', ucfirst((string) $m->jenis));
            $tambah('Alamat', $m->alamat);
            $tambah('Desa', $m->desa);
            $tambah('Tahun berdiri', $m->tahun_berdiri);
            $tambah('Daya tampung', $m->daya_tampung);
            $tambah('Jumlah pengurus', $a->pengurus->count());
        }

        if ($slug === 'majelis' && ($j = $a->majelisTaklim)) {
            $tambah('Nama', $j->nama);
            $tambah('Pengasuh', $j->pengasuh);
            $tambah('Alamat', $j->alamat);
            $tambah('Desa', $j->desa);
            $tambah('Tahun berdiri', $j->tahun_berdiri);
            $tambah('Jumlah jamaah', $j->jumlah_jamaah);
            $tambah('Jumlah pengurus', $a->pengurus->count());
        }

        return $baris;
    }
}
