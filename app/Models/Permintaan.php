<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Permintaan extends Model
{
    protected $table = 'permintaans';

    // user_id sengaja TIDAK di-fillable: diisi server lewat relasi user()->permintaans().
    protected $fillable = ['kode', 'jenis_surat_id', 'catatan', 'status', 'catatan_admin'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jenisSurat(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class);
    }

    /** Helper pembentuk kode baru: SR01, SR02, SR03, ... */
    public static function buatKode(): string
    {
        $terbesar = static::query()->pluck('kode')
            ->map(fn (string $kode) => (int) substr($kode, 2))
            ->max() ?? 0;

        return 'SR'.str_pad((string) ($terbesar + 1), 2, '0', STR_PAD_LEFT);
    }
}
