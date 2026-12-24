<?php

namespace App\Models;

use App\Support\Kategori;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    public const ROLE_PETUGAS = 'petugas';
    public const ROLE_KEPALA_KUA = 'kepala_kua';
    public const ROLE_ADMIN_KABUPATEN = 'admin_kabupaten';

    protected $table = 'users';

    protected $fillable = [
        'kua_id', 'name', 'username', 'username_diubah_pada', 'sandi_diubah_pada', 'email', 'no_hp', 'password', 'role', 'bidang',
        'is_active', 'harus_ganti_sandi', 'terakhir_login', 'dibuat_oleh',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'terakhir_login' => 'datetime',
        'password' => 'hashed',
        'username_diubah_pada' => 'datetime',
        'sandi_diubah_pada' => 'datetime',
        'is_active' => 'boolean',
        'harus_ganti_sandi' => 'boolean',
    ];

    /** Cari akun dari isian login: berisi "@" berarti email, selain itu username. */
    public static function dariLogin(string $login): ?self
    {
        return self::where(self::kolomLogin($login), $login)->first();
    }

    public static function kolomLogin(string $login): string
    {
        return str_contains($login, '@') ? 'email' : 'username';
    }

    /** Jeda minimal antara dua kali mengganti username atau kata sandi sendiri. */
    public const HARI_JEDA_GANTI = 7;

    /** Waktu boleh mengganti lagi, atau null bila sekarang sudah boleh. */
    public function tungguGanti(string $kolom): ?\Illuminate\Support\Carbon
    {
        $boleh = $this->{$kolom}?->copy()->addDays(self::HARI_JEDA_GANTI);

        return $boleh?->isFuture() ? $boleh : null;
    }

    public function kua(): BelongsTo
    {
        return $this->belongsTo(Kua::class, 'kua_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(self::class, 'dibuat_oleh');
    }

    public function isPetugas(): bool
    {
        return $this->role === self::ROLE_PETUGAS;
    }

    public function isKepalaKua(): bool
    {
        return $this->role === self::ROLE_KEPALA_KUA;
    }

    public function isAdminKabupaten(): bool
    {
        return $this->role === self::ROLE_ADMIN_KABUPATEN;
    }

    /** Boleh menambah dan mengubah data arsip. */
    public function bisaMengelolaArsip(): bool
    {
        return $this->is_active && $this->isPetugas() && Kategori::ada($this->bidang);
    }

    /**
     * Boleh melihat arsip kategori ini. Petugas hanya bidang tugasnya sendiri,
     * Kepala KUA dan admin kabupaten semua kategori.
     */
    public function bolehKategori(string $slug): bool
    {
        return ! $this->isPetugas() || $this->bidang === $slug;
    }

    /** Daftar kategori yang boleh dilihat, dengan format seperti Kategori::semua(). */
    public function daftarKategori(): array
    {
        return array_filter(Kategori::semua(), fn (string $slug) => $this->bolehKategori($slug), ARRAY_FILTER_USE_KEY);
    }

    public function labelPeran(): string
    {
        if ($this->isPetugas()) {
            return Kategori::ada($this->bidang) ? 'Petugas ' . Kategori::nama($this->bidang) : 'Petugas (belum ada tugas)';
        }

        return $this->isKepalaKua() ? 'Kepala KUA' : 'Admin Kabupaten';
    }

    /** Boleh membuat akun petugas di KUA-nya. */
    public function bisaMengelolaAkun(): bool
    {
        return $this->is_active && ($this->isKepalaKua() || $this->isAdminKabupaten());
    }
}
