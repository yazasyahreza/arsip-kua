<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Arsip extends Model
{
    protected $table = 'arsip';

    protected $fillable = [
        'kua_id', 'jenis_arsip_id', 'dibuat_oleh', 'diubah_oleh',
        'nomor_arsip', 'judul', 'lokasi_penyimpanan', 'catatan_lokasi',
        'tampil_publik', 'tanggal_arsip',
    ];

    protected $casts = [
        'tampil_publik' => 'boolean',
        'tanggal_arsip' => 'date',
    ];

    public function kua(): BelongsTo
    {
        return $this->belongsTo(Kua::class, 'kua_id');
    }

    public function jenisArsip(): BelongsTo
    {
        return $this->belongsTo(JenisArsip::class, 'jenis_arsip_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diubah_oleh');
    }

    public function pernikahan(): HasOne
    {
        return $this->hasOne(Pernikahan::class, 'arsip_id');
    }

    public function wakaf(): HasOne
    {
        return $this->hasOne(Wakaf::class, 'arsip_id');
    }

    public function masjid(): HasOne
    {
        return $this->hasOne(Masjid::class, 'arsip_id');
    }

    public function majelisTaklim(): HasOne
    {
        return $this->hasOne(MajelisTaklim::class, 'arsip_id');
    }

    public function pengurus(): HasMany
    {
        return $this->hasMany(Pengurus::class, 'arsip_id');
    }

    public function scopeUntukKua(Builder $query, int $kuaId): Builder
    {
        return $query->where('kua_id', $kuaId);
    }

    public function scopeTampilPublik(Builder $query): Builder
    {
        return $query->where('tampil_publik', true);
    }
}
