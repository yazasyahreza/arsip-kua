<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    public $timestamps = false;

    protected $fillable = [
        'user_id', 'aksi', 'nama_tabel', 'record_id',
        'nilai_lama', 'nilai_baru', 'ip_address', 'waktu',
    ];

    protected $casts = [
        'waktu' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Catat satu aktivitas. Dipanggil dari controller. */
    public static function catat(string $aksi, ?string $tabel = null, ?int $recordId = null, $lama = null, $baru = null): self
    {
        return self::create([
            'user_id' => auth()->id(),
            'aksi' => $aksi,
            'nama_tabel' => $tabel,
            'record_id' => $recordId,
            'nilai_lama' => $lama === null ? null : json_encode($lama, JSON_UNESCAPED_UNICODE),
            'nilai_baru' => $baru === null ? null : json_encode($baru, JSON_UNESCAPED_UNICODE),
            'ip_address' => request()->ip(),
            'waktu' => now(),
        ]);
    }
}
