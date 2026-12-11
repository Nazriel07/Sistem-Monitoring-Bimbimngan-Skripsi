<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    /**
     * 01 - Desktop - Login
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Handle UPI SSO / NIM-NIP Demo Login
     */
    public function authenticate(Request $request)
    {
        $identifier = trim((string) $request->input('identifier', ''));
        $role = $request->input('demo_role');

        if (!$role) {
            if (str_starts_with($identifier, '1985')) {
                $role = 'dosen';
            } elseif (str_starts_with($identifier, '1980')) {
                $role = 'koordinator';
            } elseif (str_starts_with($identifier, '1975')) {
                $role = 'kaprodi';
            } else {
                $role = 'mahasiswa';
            }
        }

        return match ($role) {
            'dosen' => redirect()->route('dosen.dashboard'),
            'koordinator' => redirect()->route('koordinator.penetapan'),
            'kaprodi' => redirect()->route('kaprodi.overview'),
            default => redirect()->route('mahasiswa.pengajuan'),
        };
    }

    /**
     * 02 - Desktop - Edit Profile
     */
    public function editProfile(Request $request)
    {
        $role = $request->query('role', 'dosen');
        return view('profile.edit', ['role' => $role]);
    }

    /**
     * 03 - Mahasiswa - Pengajuan Judul
     */
    public function mahasiswaPengajuan()
    {
        return view('mahasiswa.pengajuan');
    }

    /**
     * 04 - Mahasiswa - Jadwal Bimbingan
     */
    public function mahasiswaJadwal()
    {
        return view('mahasiswa.jadwal');
    }

    /**
     * 05 - Mahasiswa - Progres Bimbingan
     */
    public function mahasiswaProgres()
    {
        return view('mahasiswa.progres');
    }

    /**
     * 06 & 06B - Dosen - Dashboard Bimbingan (Dark Default + Light Mode Toggle)
     */
    public function dosenDashboard()
    {
        return view('dosen.dashboard');
    }

    /**
     * 07 - Dosen - Detail Bimbingan & Jadwal
     */
    public function dosenDetail(?string $nim = '2104821')
    {
        return view('dosen.detail', ['nim' => $nim]);
    }

    /**
     * 08 - Koordinator - Penetapan Pembimbing
     */
    public function koordinatorPenetapan()
    {
        return view('koordinator.penetapan');
    }

    /**
     * 09 - Kaprodi & Wali - Overview Angkatan
     */
    public function kaprodiOverview()
    {
        return view('kaprodi.overview');
    }
}
