<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanPerwalian extends Model
{
    protected $table = 'catatan_perwalian';

    protected $fillable = ['mahasiswa_id', 'dosen_id', 'catatan', 'tanggal'];

    protected $casts = ['tanggal' => 'date'];
}
