<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStatusRevisi extends Model
{
    protected $table = 'riwayat_status_revisi';

    public $timestamps = false;

    protected $fillable = ['revisi_id', 'status_dari', 'status_ke', 'catatan', 'diubah_oleh', 'created_at'];
}
