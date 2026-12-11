<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotifikasiPengingat extends Model
{
    protected $table = 'notifikasi_pengingat';

    protected $fillable = [
        'user_id',
        'skripsi_id',
        'revisi_id',
        'booking_id',
        'jenis_pengingat',
        'judul',
        'pesan',
        'channel',
        'status_terkirim',
        'is_read',
        'scheduled_at',
        'sent_at',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
        'read_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
