<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LampiranDraf extends Model
{
    protected $table = 'lampiran_draf';

    public $timestamps = false;

    protected $fillable = ['progres_id', 'nama_file', 'path', 'ukuran_kb', 'created_at'];
}
