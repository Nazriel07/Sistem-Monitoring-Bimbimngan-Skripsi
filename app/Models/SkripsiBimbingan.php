<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SkripsiBimbingan extends Model
{
    protected $table = 'skripsi_bimbingan';

    protected $fillable = [
        'mahasiswa_id',
        'pengajuan_judul_id',
        'judul_final',
        'bidang_keahlian_id',
        'pembimbing_1_id',
        'pembimbing_2_id',
        'nomor_sk',
        'file_sk',
        'tanggal_sk',
        'tahun_akademik',
        'tahap_saat_ini',
        'status_skripsi',
        'ditetapkan_oleh',
    ];

    protected $casts = [
        'tanggal_sk' => 'date',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    public function pembimbing1(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'pembimbing_1_id');
    }

    public function pembimbing2(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'pembimbing_2_id');
    }

    public function booking(): HasMany
    {
        return $this->hasMany(BookingBimbingan::class, 'skripsi_id');
    }

    public function progres(): HasMany
    {
        return $this->hasMany(ProgresSkripsi::class, 'skripsi_id');
    }

    public function catatanRevisi(): HasMany
    {
        return $this->hasMany(CatatanBimbinganRevisi::class, 'skripsi_id');
    }
}
