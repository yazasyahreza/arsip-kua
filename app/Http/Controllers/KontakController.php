<?php

namespace App\Http\Controllers;

use App\Http\Requests\KontakRequest;
use App\Mail\PesanKontak;
use App\Models\LogAktivitas;
use App\Support\CaptchaSederhana;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class KontakController extends Controller
{
  private const BATAS_PER_JAM = 3;
  private const BATAS_PER_HARI = 10;

  public function kirim(KontakRequest $request): RedirectResponse
  {
    $kembali = route('beranda') . '#kontak';
    $sukses = 'Pesan Anda sudah terkirim. Terima kasih.';

    // Kolom jebakan terisi = robot. Pura-pura sukses supaya robot tidak belajar.
    if ($request->filled('website')) {
      return redirect($kembali)->with('kontak_status', $sukses);
    }

    $jam = 'kontak-jam:' . $request->ip();
    $hari = 'kontak-hari:' . $request->ip();

    if (
      RateLimiter::tooManyAttempts($jam, self::BATAS_PER_JAM)
      || RateLimiter::tooManyAttempts($hari, self::BATAS_PER_HARI)
    ) {
      $menit = (int) ceil(max(RateLimiter::availableIn($jam), RateLimiter::availableIn($hari)) / 60);

      return redirect($kembali)->withInput($request->except('jawaban_kontak'))->withErrors([
        'pesan' => "Terlalu banyak pesan dari alamat ini. Coba lagi dalam {$menit} menit.",
      ], 'kontak');
    }

    if (! CaptchaSederhana::periksa($request->input('jawaban_kontak'))) {
      return redirect($kembali)->withInput($request->except('jawaban_kontak'))->withErrors([
        'jawaban_kontak' => 'Jawaban penjumlahan salah. Silakan coba lagi.',
      ], 'kontak');
    }

    // Kuota dihitung per email yang benar-benar dikirim
    RateLimiter::hit($jam, 3600);
    RateLimiter::hit($hari, 86400);

    $d = $request->validated();
    $nama = preg_replace('/\s+/', ' ', trim($d['pengirim']));

    try {
      Mail::to(config('kontak.tujuan'))
        ->send(new PesanKontak($nama, $d['email'], $d['pesan'], (string) $request->ip()));
    } catch (\Throwable $e) {
      report($e);

      return redirect($kembali)->withInput($request->except('jawaban_kontak'))->withErrors([
        'pesan' => 'Pesan gagal dikirim. Silakan coba lagi nanti.',
      ], 'kontak');
    }

    // Isi pesan tidak dicatat, hanya fakta bahwa ada pesan masuk
    LogAktivitas::catat('kontak_publik', 'kontak', null, null, ['panjang_pesan' => mb_strlen($d['pesan'])]);

    return redirect($kembali)->with('kontak_status', $sukses);
  }
}
