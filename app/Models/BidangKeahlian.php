<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BidangKeahlian extends Model
{
    protected $table = 'bidang_keahlian';

    protected $fillable = ['nama_keahlian', 'deskripsi'];

    public function dosen(): BelongsToMany
    {
        return $this->belongsToMany(Dosen::class, 'dosen_keahlian', 'bidang_keahlian_id', 'dosen_id');
    }
}
