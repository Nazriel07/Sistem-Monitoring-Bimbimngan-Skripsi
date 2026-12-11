<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BebanBimbinganTahunan extends Model
{
    protected $table = 'beban_bimbingan_tahunan';

    protected $fillable = [
        'dosen_id',
        'tahun_akademik',
        'kuota_maksimal',
        'sisa_angkatan_lama',
        'catatan',
    ];

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }
}
