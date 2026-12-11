<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgresSkripsi extends Model
{
    protected $table = 'progres_skripsi';

    protected $fillable = [
        'skripsi_id',
        'mahasiswa_id',
        'booking_id',
        'tahapan_bab',
        'tautan_google_docs',
        'file_draf_skripsi',
        'aktivitas_terkini',
        'catatan_mahasiswa',
        'tanggal_lapor',
    ];

    protected $casts = [
        'tanggal_lapor' => 'datetime',
    ];

    public function skripsi(): BelongsTo
    {
        return $this->belongsTo(SkripsiBimbingan::class, 'skripsi_id');
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }
}
