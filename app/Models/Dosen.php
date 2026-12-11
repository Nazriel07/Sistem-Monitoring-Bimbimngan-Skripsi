<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosen extends Model
{
    protected $table = 'dosen';

    protected $fillable = [
        'user_id',
        'nip',
        'nama_dosen',
        'gelar_depan',
        'gelar_belakang',
        'is_kaprodi',
        'is_dosen_wali',
        'kuota_bimbingan_default',
    ];

    protected $casts = [
        'is_kaprodi' => 'boolean',
        'is_dosen_wali' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function keahlian(): BelongsToMany
    {
        return $this->belongsToMany(BidangKeahlian::class, 'dosen_keahlian', 'dosen_id', 'bidang_keahlian_id');
    }

    public function jadwalKetersediaan(): HasMany
    {
        return $this->hasMany(JadwalKetersediaanDosen::class, 'dosen_id');
    }

    public function mahasiswaPerwalian(): HasMany
    {
        return $this->hasMany(Mahasiswa::class, 'dosen_wali_id');
    }

    public function bebanTahunan(): HasMany
    {
        return $this->hasMany(BebanBimbinganTahunan::class, 'dosen_id');
    }

    public function fullName(): string
    {
        return $this->user?->nama_lengkap ?: trim(implode(' ', array_filter([$this->gelar_depan, $this->nama_dosen, $this->gelar_belakang])));
    }
}
