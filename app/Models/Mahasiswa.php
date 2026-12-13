<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $fillable = [
        'user_id',
        'nim',
        'nama_mahasiswa',
        'angkatan',
        'prodi',
        'dosen_wali_id',
        'dokumen_mahasiswa',
        'status_aktif_skripsi',
        'last_activity_at',
    ];

    protected $casts = [
        'last_activity_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dosenWali(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_wali_id');
    }

    public function pengajuanJudul(): HasMany
    {
        return $this->hasMany(PengajuanJudul::class, 'mahasiswa_id');
    }

    public function skripsiAktif(): HasOne
    {
        return $this->hasOne(SkripsiBimbingan::class, 'mahasiswa_id')->where('status_skripsi', 'aktif')->latestOfMany();
    }

    public function skripsiBimbingan(): HasMany
    {
        return $this->hasMany(SkripsiBimbingan::class, 'mahasiswa_id');
    }
}
