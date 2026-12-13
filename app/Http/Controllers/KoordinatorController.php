<?php

namespace App\Http\Controllers;

use App\Models\BebanBimbinganTahunan;
use App\Models\Dosen;
use App\Models\NotifikasiPengingat;
use App\Models\PengajuanJudul;
use App\Models\SkripsiBimbingan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KoordinatorController extends Controller
{
    private function ensureKoordinator(): void
    {
        abort_unless(
            Auth::user()?->role === 'koordinator_skripsi',
            403,
            'Hanya Koordinator Skripsi yang berhak menetapkan pembimbing mahasiswa.'
        );
    }

    public function index()
    {
        $this->ensureKoordinator();

        $bebanDosen = DB::table('v_beban_bimbingan_dosen')
            ->orderBy('total_bimbingan_aktif')
            ->get();

        $allDosen = Dosen::with(['user', 'keahlian'])
            ->orderBy('nama_dosen')
            ->get();

        $bebanMap = $bebanDosen->keyBy('dosen_id');

        $queue = PengajuanJudul::with([
            'mahasiswa.user',
            'bidangKeahlian',
            'preferensiPembimbing1.keahlian',
            'preferensiPembimbing2.keahlian',
        ])
            ->whereIn('status_verifikasi', ['menunggu', 'revisi_judul'])
            ->orderByDesc('tanggal_pengajuan')
            ->get();

        $recentApproved = SkripsiBimbingan::with(['mahasiswa', 'pembimbing1.user', 'pembimbing2.user'])
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('koordinator.penetapan', compact('bebanDosen', 'bebanMap', 'allDosen', 'queue', 'recentApproved'));
    }

    public function dosenIndex()
    {
        $this->ensureKoordinator();

        $dosen = Dosen::with('user')->orderBy('nama_dosen')->get();
        $assignments = DB::table('skripsi_bimbingan')
            ->where('status_skripsi', 'aktif')
            ->whereNotNull('pembimbing_1_id')
            ->select('pembimbing_1_id as dosen_id')
            ->unionAll(
                DB::table('skripsi_bimbingan')
                    ->where('status_skripsi', 'aktif')
                    ->whereNotNull('pembimbing_2_id')
                    ->select('pembimbing_2_id as dosen_id')
            )
            ->get()
            ->countBy('dosen_id');

        return view('koordinator.dosen', compact('dosen', 'assignments'));
    }

    public function dosenDetail(int $id)
    {
        $this->ensureKoordinator();

        $dosen = Dosen::with('user')->findOrFail($id);
        $skripsiList = SkripsiBimbingan::with('mahasiswa')
            ->where('status_skripsi', 'aktif')
            ->where(function ($query) use ($dosen) {
                $query->where('pembimbing_1_id', $dosen->id)
                    ->orWhere('pembimbing_2_id', $dosen->id);
            })
            ->orderBy('judul_final')
            ->get();

        return view('koordinator.dosen-detail', compact('dosen', 'skripsiList'));
    }

    public function updateKuota(Request $request, int $dosenId): RedirectResponse
    {
        $this->ensureKoordinator();

        $data = $request->validate([
            'kuota_maksimal' => ['required', 'integer', 'min:1', 'max:40'],
        ]);

        $dosen = Dosen::findOrFail($dosenId);
        $kuota = (int) $data['kuota_maksimal'];

        DB::transaction(function () use ($dosen, $kuota) {
            $dosen->update(['kuota_bimbingan_default' => $kuota]);
            BebanBimbinganTahunan::updateOrCreate(
                ['dosen_id' => $dosen->id, 'tahun_akademik' => '2026/2027'],
                ['kuota_maksimal' => $kuota, 'sisa_angkatan_lama' => 0]
            );
        });

        return redirect()->route('koordinator.penetapan')
            ->with('success', "Kuota bimbingan {$dosen->fullName()} diperbarui menjadi {$kuota}.");
    }

    public function approve(Request $request, int $id): RedirectResponse
    {
        $this->ensureKoordinator();

        $data = $request->validate([
            'pembimbing_1_id' => ['required', 'exists:dosen,id'],
            'pembimbing_2_id' => ['nullable', 'exists:dosen,id', 'different:pembimbing_1_id'],
        ], [
            'pembimbing_2_id.different' => 'Pembimbing 2 harus berbeda dengan Pembimbing 1.',
        ]);

        $pengajuan = PengajuanJudul::with('mahasiswa.user')->findOrFail($id);

        DB::transaction(function () use ($pengajuan, $data) {
            $pengajuan->update([
                'status_verifikasi' => 'disetujui',
                'diverifikasi_oleh' => Auth::id(),
                'tanggal_verifikasi' => now(),
                'catatan_koordinator' => 'Judul disetujui dan pembimbing ditetapkan.',
            ]);

            $nomorSk = sprintf('SK/FPMIPA/%s/%03d', date('Y'), $pengajuan->id);

            $skripsi = SkripsiBimbingan::updateOrCreate(
                ['pengajuan_judul_id' => $pengajuan->id],
                [
                    'mahasiswa_id' => $pengajuan->mahasiswa_id,
                    'judul_final' => $pengajuan->judul_skripsi,
                    'bidang_keahlian_id' => $pengajuan->bidang_keahlian_id,
                    'pembimbing_1_id' => $data['pembimbing_1_id'],
                    'pembimbing_2_id' => $data['pembimbing_2_id'] ?? null,
                    'nomor_sk' => $nomorSk,
                    'tanggal_sk' => now()->toDateString(),
                    'file_sk' => 'sk_pembimbing_' . $pengajuan->mahasiswa->nim . '.pdf',
                    'tahun_akademik' => '2026/2027',
                    'tahap_saat_ini' => 'Bab 1',
                    'status_skripsi' => 'aktif',
                    'ditetapkan_oleh' => Auth::id(),
                ]
            );

            $pengajuan->mahasiswa->update([
                'status_aktif_skripsi' => 'bimbingan',
                'last_activity_at' => now(),
            ]);

            if ($pengajuan->mahasiswa->user_id) {
                NotifikasiPengingat::create([
                    'user_id' => $pengajuan->mahasiswa->user_id,
                    'skripsi_id' => $skripsi->id,
                    'jenis_pengingat' => 'verifikasi_judul',
                    'judul' => 'Pengajuan Judul Disetujui (ACC)',
                    'pesan' => "Judul Anda disetujui dengan SK {$nomorSk}. Silakan mulai booking jadwal bimbingan.",
                    'channel' => 'sistem',
                    'status_terkirim' => 'terkirim',
                    'sent_at' => now(),
                ]);
            }
        });

        return redirect()->route('koordinator.penetapan')
            ->with('success', "Pembimbing untuk {$pengajuan->mahasiswa->nama_mahasiswa} ditetapkan & SK berhasil diterbitkan.");
    }

    public function requestRevision(Request $request, int $id): RedirectResponse
    {
        $this->ensureKoordinator();

        $data = $request->validate([
            'catatan_koordinator' => ['required', 'string', 'max:500'],
        ]);

        $pengajuan = PengajuanJudul::with('mahasiswa.user')->findOrFail($id);

        DB::transaction(function () use ($pengajuan, $data) {
            $pengajuan->update([
                'status_verifikasi' => 'revisi_judul',
                'diverifikasi_oleh' => Auth::id(),
                'tanggal_verifikasi' => now(),
                'catatan_koordinator' => trim($data['catatan_koordinator']),
            ]);

            if ($pengajuan->mahasiswa->user_id) {
                NotifikasiPengingat::create([
                    'user_id' => $pengajuan->mahasiswa->user_id,
                    'jenis_pengingat' => 'verifikasi_judul',
                    'judul' => 'Pengajuan Judul Perlu Perbaikan',
                    'pesan' => trim($data['catatan_koordinator']),
                    'channel' => 'sistem',
                    'status_terkirim' => 'terkirim',
                    'sent_at' => now(),
                ]);
            }
        });

        return redirect()->route('koordinator.penetapan')
            ->with('success', "Pengajuan {$pengajuan->mahasiswa->nama_mahasiswa} dikembalikan untuk perbaikan mahasiswa.");
    }
}
