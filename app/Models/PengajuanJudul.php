<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanJudul extends Model
{
    protected $table = 'pengajuan_judul';

    protected $fillable = [
        'mahasiswa_id',
        'judul_skripsi',
        'bidang_keahlian_id',
        'preferensi_pembimbing_1_id',
        'preferensi_pembimbing_2_id',
        'file_surat_rekomendasi',
        'ringkasan_masalah',
        'status_verifikasi',
        'diverifikasi_oleh',
        'catatan_koordinator',
        'tanggal_pengajuan',
        'tanggal_verifikasi',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'datetime',
        'tanggal_verifikasi' => 'datetime',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    public function bidangKeahlian(): BelongsTo
    {
        return $this->belongsTo(BidangKeahlian::class, 'bidang_keahlian_id');
    }

    public function preferensiPembimbing1(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'preferensi_pembimbing_1_id');
    }

    public function preferensiPembimbing2(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'preferensi_pembimbing_2_id');
    }
}
