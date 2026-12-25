<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\MajelisTaklim;
use App\Models\Masjid;
use App\Models\Pernikahan;
use App\Models\Wakaf;
use App\Support\CaptchaSederhana;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

/**
 * Halaman publik (tanpa login, hanya melihat).
 *
 * PENTING: semua query di sini sengaja memilih kolom satu per satu (select) agar
 * NIK, alamat pribadi, nomor seri, foto, wali, dan lokasi penyimpanan tidak pernah
 * ikut dimuat ke halaman publik. Jangan ganti dengan "select semua kolom".
 *
 * Form kontak ada di KontakController.
 */
class PublikController extends Controller
{
    /** Hasil pencarian nikah dibatasi agar data tidak bisa diambil massal. */
    private const MAKS_HASIL_NIKAH = 10;

    /** Batas pencarian nikah per alamat IP. */
    private const BATAS_PER_MENIT = 10;
    private const BATAS_PER_JAM = 60;

    public function beranda(): View
    {
        return view('publik.beranda', [
            'pertanyaan' => CaptchaSederhana::buat(),
            'hasil' => null,
            'nama' => '',
            'tanggal' => '',
            'jumlah' => $this->jumlahLembaga(),
        ]);
    }

    public function cariNikah(Request $request): View|RedirectResponse
    {
        // Kolom jebakan untuk robot: manusia tidak melihatnya, jadi tidak pernah mengisinya
        if ($request->filled('situs')) {
            return redirect()->route('beranda');
        }

        $menit = 'cari-nikah-menit:' . $request->ip();
        $jam = 'cari-nikah-jam:' . $request->ip();

        if (
            RateLimiter::tooManyAttempts($menit, self::BATAS_PER_MENIT)
            || RateLimiter::tooManyAttempts($jam, self::BATAS_PER_JAM)
        ) {
            $detik = max(RateLimiter::availableIn($menit), RateLimiter::availableIn($jam));

            return redirect()->route('beranda')->withInput($request->except('jawaban'))->withErrors([
                'nama' => "Terlalu banyak pencarian. Silakan coba lagi dalam {$detik} detik.",
            ]);
        }
        RateLimiter::hit($menit, 60);
        RateLimiter::hit($jam, 3600);

        // Nama (satu kata maupun lebih) SELALU wajib disertai tanggal akad, agar hasilnya tepat
        // dan data tidak bisa diambil massal hanya dengan menebak nama.
        $data = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:100'],
            'tanggal_akad' => ['required', 'date'],
            'jawaban' => ['required'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.min' => 'Nama terlalu pendek.',
            'nama.max' => 'Nama terlalu panjang.',
            'tanggal_akad.required' => 'Tanggal akad wajib diisi.',
            'tanggal_akad.date' => 'Tanggal akad tidak valid.',
            'jawaban.required' => 'Jawab pertanyaan penjumlahan terlebih dahulu.',
        ]);

        if (! CaptchaSederhana::periksa($data['jawaban'])) {
            return redirect()->route('beranda')->withInput($request->except('jawaban'))->withErrors([
                'jawaban' => 'Jawaban penjumlahan salah. Silakan coba lagi.',
            ]);
        }

        $nama = preg_replace('/\s+/', ' ', trim($data['nama']));

        $hasil = Pernikahan::query()
            ->select('pernikahan.id', 'pernikahan.arsip_id', 'pernikahan.tgl_akad')
            ->whereHas('arsip', fn($a) => $a->where('tampil_publik', true))
            ->whereHas('calonPengantin', fn($c) => $c->where('nama', $nama)) // cocok persis, huruf besar-kecil diabaikan
            ->when($data['tanggal_akad'] ?? null, fn($q, $tgl) => $q->whereDate('tgl_akad', $tgl))
            ->with([
                'calonPengantin:id,pernikahan_id,peran,nama',
                'arsip:id,kua_id',
                'arsip.kua:id,nama',
            ])
            ->orderByDesc('tgl_akad')
            ->limit(self::MAKS_HASIL_NIKAH)
            ->get();

        // Nama yang dicari sengaja TIDAK dicatat, hanya jumlah hasil dan alamat IP (untuk mendeteksi penyalahgunaan)
        LogAktivitas::catat('cari_publik', 'pernikahan', null, null, ['jumlah_hasil' => $hasil->count()]);

        return view('publik.beranda', [
            'pertanyaan' => CaptchaSederhana::buat(),
            'hasil' => $hasil,
            'nama' => $nama,
            'tanggal' => $data['tanggal_akad'] ?? '',
            'jumlah' => $this->jumlahLembaga(),
        ]);
    }

    /** Jumlah data lembaga yang boleh tampil ke publik, untuk kotak di beranda. */
    private function jumlahLembaga(): array
    {
        $tampil = fn($a) => $a->where('tampil_publik', true);

        return [
            'masjid' => Masjid::query()->whereHas('arsip', $tampil)->count(),
            'majelis' => MajelisTaklim::query()->whereHas('arsip', $tampil)->count(),
            'wakaf' => Wakaf::query()->whereHas('arsip', $tampil)->count(),
        ];
    }

    /** Daftar masjid, majelis taklim, atau wakaf. Data lembaga, bukan data pribadi. */
    public function daftar(Request $request, string $jenis): View
    {
        $cari = $request->string('q')->trim()->toString();
        $like = "%{$cari}%";

        $query = match ($jenis) {
            'masjid' => Masjid::query()
                ->select('id', 'arsip_id', 'nama', 'jenis', 'alamat', 'desa', 'tahun_berdiri')
                ->when($cari !== '', fn($q) => $q->where(fn($w) => $w
                    ->where('nama', 'like', $like)->orWhere('desa', 'like', $like)->orWhere('alamat', 'like', $like)))
                ->orderBy('nama'),

            'majelis' => MajelisTaklim::query()
                ->select('id', 'arsip_id', 'nama', 'pengasuh', 'alamat', 'desa', 'tahun_berdiri')
                ->when($cari !== '', fn($q) => $q->where(fn($w) => $w
                    ->where('nama', 'like', $like)->orWhere('pengasuh', 'like', $like)->orWhere('desa', 'like', $like)))
                ->orderBy('nama'),

            'wakaf' => Wakaf::query()
                ->select('id', 'arsip_id', 'jenis_harta', 'peruntukan', 'desa', 'tgl_ikrar')
                ->when($cari !== '', fn($q) => $q->where(fn($w) => $w
                    ->where('peruntukan', 'like', $like)->orWhere('jenis_harta', 'like', $like)->orWhere('desa', 'like', $like)))
                ->orderByDesc('tgl_ikrar')->orderByDesc('id'),
        };

        $data = $query
            ->whereHas('arsip', fn($a) => $a->where('tampil_publik', true))
            ->with(['arsip:id,kua_id', 'arsip.kua:id,nama'])
            ->paginate(20)
            ->withQueryString();

        return view('publik.daftar', [
            'jenis' => $jenis,
            'judul' => ['masjid' => 'Masjid dan Musala', 'majelis' => 'Majelis Taklim', 'wakaf' => 'Wakaf'][$jenis],
            'data' => $data,
            'cari' => $cari,
        ]);
    }
}
