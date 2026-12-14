<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitasBimbingan extends Model
{
    protected $table = 'log_aktivitas_bimbingan';

    public $timestamps = false;

    protected $fillable = ['skripsi_id', 'user_id', 'aksi', 'keterangan', 'created_at'];
}
