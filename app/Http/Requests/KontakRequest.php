<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KontakRequest extends FormRequest
{
  protected $errorBag = 'kontak';       // error tidak bercampur dengan form pencarian
  protected $redirect = '/#kontak';     // kembali ke bagian kontak, bukan ke atas halaman

  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'pengirim' => ['required', 'string', 'min:3', 'max:100'],
      'email' => ['required', 'email:rfc', 'max:150'],   // di produksi bisa 'email:rfc,dns'
      'pesan' => ['required', 'string', 'min:20', 'max:1500', function ($attr, $nilai, $gagal) {
        if (preg_match('~https?://|www\.~i', $nilai)) {
          $gagal('Pesan tidak boleh memuat tautan.');
        }
      }],
      'jawaban_kontak' => ['required'],
    ];
  }

  public function messages(): array
  {
    return [
      'pengirim.required' => 'Nama wajib diisi.',
      'pengirim.min' => 'Nama terlalu pendek.',
      'email.required' => 'Email wajib diisi.',
      'email.email' => 'Format email tidak valid.',
      'pesan.required' => 'Pesan wajib diisi.',
      'pesan.min' => 'Pesan terlalu pendek (minimal 20 karakter).',
      'pesan.max' => 'Pesan terlalu panjang (maksimal 1500 karakter).',
      'jawaban_kontak.required' => 'Jawab pertanyaan penjumlahan terlebih dahulu.',
    ];
  }
}
