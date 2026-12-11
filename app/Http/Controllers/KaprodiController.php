<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KaprodiController extends Controller
{
    public function overview(Request $request)
    {
        $user = Auth::user();
        $dosenWali = $user?->dosen ?: Dosen::where('is_kaprodi', true)->first() ?: Dosen::first();

        $rows = Mahasiswa::with([
            'dosenWali.user',
            'skripsiAktif.pembimbing1.user',
            'skripsiAktif.pembimbing2.user',
        ])
            ->orderBy('angkatan')
            ->orderBy('nama_mahasiswa')
            ->get();

        $inactiveIds = DB::table('v_monitoring_ketidakaktifan')
            ->where('is_pasif_lebih_sebulan', 1)
            ->pluck('mahasiswa_id')
            ->flip();

        $mapped = $rows->map(function (Mahasiswa $m) use ($inactiveIds) {
            $s = $m->skripsiAktif;
            $isPasif = $inactiveIds->has($m->id)
                || ($m->last_activity_at && $m->last_activity_at->diffInDays(now()) > 30);

            if ($isPasif) {
                $statusLabel = 'PASIF >1 BULAN';
                $statusClass = 'v-chip-err';
            } elseif ($m->status_aktif_skripsi === 'pra_sidang' || ($s && $s->tahap_saat_ini === 'Pra-Sidang')) {
                $statusLabel = 'SIAP PRA-SIDANG';
                $statusClass = 'v-chip-acc';
            } elseif ($m->status_aktif_skripsi === 'pengajuan_judul') {
                $statusLabel = 'PENGAJUAN JUDUL';
                $statusClass = 'v-chip-info';
            } elseif ($m->status_aktif_skripsi === 'bimbingan') {
                $statusLabel = 'BIMBINGAN AKTIF';
                $statusClass = 'v-chip-acc';
            } else {
                $statusLabel = strtoupper(str_replace('_', ' ', $m->status_aktif_skripsi));
                $statusClass = 'v-chip-neutral';
            }

            $p1 = $s?->pembimbing1?->fullName();
            $p2 = $s?->pembimbing2?->fullName();

            return (object) [
                'id' => $m->id,
                'nim' => $m->nim,
                'nama' => $m->nama_mahasiswa,
                'angkatan' => (string) $m->angkatan,
                'dosen_wali_id' => $m->dosen_wali_id,
                'dosen_wali' => $m->dosenWali?->fullName() ?? '—',
                'pembimbing' => $p1 ? ($p2 ? "{$p1} / {$p2}" : $p1) : 'Menunggu Penetapan Koordinator',
                'tahap' => $s?->tahap_saat_ini ?? ($m->status_aktif_skripsi === 'pengajuan_judul' ? 'Pengajuan Judul' : 'Belum Mengajukan'),
                'statusLabel' => $statusLabel,
                'statusClass' => $statusClass,
                'isPasif' => $isPasif,
                'updated' => $m->last_activity_at ? $m->last_activity_at->format('d/m/Y') : '—',
            ];
        });

        $stats = [
            'total' => $mapped->count(),
            'aktif' => $mapped->filter(fn ($r) => !$r->isPasif && in_array($r->statusLabel, ['BIMBINGAN AKTIF', 'SIAP PRA-SIDANG'], true))->count(),
            'pasif' => $mapped->where('isPasif', true)->count(),
            'prasidang' => $mapped->where('statusLabel', 'SIAP PRA-SIDANG')->count(),
        ];

        $perwalianCount = $dosenWali ? $mapped->where('dosen_wali_id', $dosenWali->id)->count() : 0;

        return view('kaprodi.overview', compact('mapped', 'stats', 'dosenWali', 'perwalianCount'));
    }
}
