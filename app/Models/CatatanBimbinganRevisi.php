<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatatanBimbinganRevisi extends Model
{
    protected $table = 'catatan_bimbingan_revisi';

    protected $fillable = [
        'skripsi_id',
        'booking_id',
        'progres_id',
        'dosen_id',
        'tanggal_bimbingan',
        'tahap_terkait',
        'ringkasan_catatan',
        'balasan_mahasiswa',
        'balasan_at',
        'file_koreksi',
        'tenggat_revisi',
        'status_revisi',
        'tanggal_selesai',
    ];

    protected $casts = [
        'tanggal_bimbingan' => 'date',
        'tenggat_revisi' => 'date',
        'balasan_at' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    public function skripsi(): BelongsTo
    {
        return $this->belongsTo(SkripsiBimbingan::class, 'skripsi_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }
}
