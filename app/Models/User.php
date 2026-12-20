<?php

namespace App\Models;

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
        'kua_id', 'name', 'email', 'no_hp', 'password', 'role',
        'is_active', 'harus_ganti_sandi', 'terakhir_login', 'dibuat_oleh',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'terakhir_login' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'harus_ganti_sandi' => 'boolean',
    ];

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
        return $this->is_active && $this->isPetugas();
    }

    /** Boleh membuat akun petugas di KUA-nya. */
    public function bisaMengelolaAkun(): bool
    {
        return $this->is_active && ($this->isKepalaKua() || $this->isAdminKabupaten());
    }
}
