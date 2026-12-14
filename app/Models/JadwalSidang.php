<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalSidang extends Model
{
    protected $table = 'jadwal_sidang';

    protected $fillable = ['skripsi_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'ruang_atau_tautan', 'status'];

    protected $casts = ['tanggal' => 'date'];
}
