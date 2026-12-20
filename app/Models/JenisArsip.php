<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisArsip extends Model
{
    public const NIKAH = 'NKH';
    public const WAKAF = 'WKF';
    public const MASJID = 'MSJ';
    public const MAJELIS = 'MJL';

    protected $table = 'jenis_arsip';

    protected $fillable = ['kode', 'nama'];

    public function arsip(): HasMany
    {
        return $this->hasMany(Arsip::class, 'jenis_arsip_id');
    }
}
