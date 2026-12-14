<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenSkripsi extends Model
{
    protected $table = 'dokumen_skripsi';

    protected $fillable = ['skripsi_id', 'jenis', 'path', 'versi'];
}
