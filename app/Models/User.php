<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nomor_induk',
        'nama_lengkap',
        'email',
        'no_whatsapp',
        'password',
        'role',
        'foto_profil',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'password' => 'hashed',
    ];

    public function dosen(): HasOne
    {
        return $this->hasOne(Dosen::class, 'user_id');
    }

    public function mahasiswa(): HasOne
    {
        return $this->hasOne(Mahasiswa::class, 'user_id');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(NotifikasiPengingat::class, 'user_id');
    }

    /**
     * Normalize database role into UI portal key.
     */
    public function portalRole(): string
    {
        if ($this->role === 'koordinator_skripsi') {
            return 'koordinator';
        }
        if ($this->role === 'dosen' && $this->dosen?->is_kaprodi) {
            return 'kaprodi';
        }
        return $this->role;
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->nama_lengkap)) ?: [];
        $letters = '';
        foreach ($parts as $part) {
            $clean = preg_replace('/[^A-Za-z]/', '', $part);
            if ($clean === '' || in_array(strtolower($clean), ['dr', 'prof', 'm', 'kom', 'pd', 't', 'st', 'mt', 'mpd', 'mkom'], true)) {
                continue;
            }
            $letters .= strtoupper($clean[0]);
            if (strlen($letters) >= 2) {
                break;
            }
        }
        return $letters !== '' ? $letters : strtoupper(substr((string) $this->nama_lengkap, 0, 2));
    }
}
