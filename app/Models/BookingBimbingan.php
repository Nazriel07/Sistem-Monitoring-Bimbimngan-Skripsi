<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingBimbingan extends Model
{
    protected $table = 'booking_bimbingan';

    protected $fillable = [
        'skripsi_id',
        'mahasiswa_id',
        'dosen_id',
        'jadwal_id',
        'tanggal_bimbingan',
        'jam_rencana',
        'topik_bahasan',
        'mode_pertemuan',
        'status_booking',
        'catatan_dosen',
    ];

    protected $casts = [
        'tanggal_bimbingan' => 'date',
    ];

    public function skripsi(): BelongsTo
    {
        return $this->belongsTo(SkripsiBimbingan::class, 'skripsi_id');
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalKetersediaanDosen::class, 'jadwal_id');
    }
}
