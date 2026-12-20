<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kua extends Model
{
    protected $table = 'kua';

    protected $fillable = ['kode_kua', 'nama', 'kecamatan', 'kabupaten', 'alamat', 'telepon'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'kua_id');
    }

    public function arsip(): HasMany
    {
        return $this->hasMany(Arsip::class, 'kua_id');
    }
}
