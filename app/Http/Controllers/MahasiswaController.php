<?php

namespace App\Http\Controllers;

use App\Models\BidangKeahlian;
use App\Models\BookingBimbingan;
use App\Models\CatatanBimbinganRevisi;
use App\Models\Dosen;
use App\Models\JadwalKetersediaanDosen;
use App\Models\Mahasiswa;
use App\Models\NotifikasiPengingat;
use App\Models\PesanBimbingan;
use App\Models\PengajuanJudul;
use App\Models\ProgresSkripsi;
use App\Models\SkripsiBimbingan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MahasiswaController extends Controller
{
    private function currentMahasiswa(): Mahasiswa
    {
        $user = Auth::user();
        if ($user && $user->mahasiswa) {
            return $user->mahasiswa->load(['user', 'dosenWali.user']);
        }
        return Mahasiswa::with(['user', 'dosenWali.user'])->orderBy('id')->firstOrFail();
    }

    public function pengajuan()
    {
        $mahasiswa = $this->currentMahasiswa();

        $skripsiAktif = SkripsiBimbingan::with([
            'pembimbing1.user',
            'pembimbing1.keahlian',
            'pembimbing2.user',
            'pembimbing2.keahlian',
        ])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->where('status_skripsi', 'aktif')
            ->latest('id')
            ->first();

        $latestPengajuan = PengajuanJudul::with(['bidangKeahlian', 'preferensiPembimbing1.user', 'preferensiPembimbing2.user'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest('id')
            ->first();

        $dosenList = Dosen::with(['user', 'keahlian'])->orderBy('nama_dosen')->get();
        $bidangList = BidangKeahlian::orderBy('nama_keahlian')->get();

        return view('mahasiswa.pengajuan', compact('mahasiswa', 'skripsiAktif', 'latestPengajuan', 'dosenList', 'bidangList'));
    }

    public function storePengajuan(Request $request): RedirectResponse
    {
        $mahasiswa = $this->currentMahasiswa();

        $data = $request->validate([
            'judul_skripsi' => ['required', 'string', 'max:255'],
            'ringkasan_masalah' => ['required', 'string', 'max:2000'],
            'bidang_keahlian_id' => ['nullable', 'exists:bidang_keahlian,id'],
            'bidang_keahlian_lain' => ['nullable', 'string', 'max:120'],
            'preferensi_pembimbing_1_id' => ['nullable', 'exists:dosen,id'],
            'preferensi_pembimbing_2_id' => ['nullable', 'exists:dosen,id', 'different:preferensi_pembimbing_1_id'],
            'surat_rekomendasi' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'preferensi_pembimbing_2_id.different' => 'Preferensi Pembimbing 2 harus berbeda dengan Pembimbing 1.',
        ]);

        $filePath = null;
        if ($request->hasFile('surat_rekomendasi')) {
            $filePath = $request->file('surat_rekomendasi')->store('rekomendasi', 'public');
        }

        DB::transaction(function () use ($mahasiswa, $data, $filePath) {
            $bidangId = $data['bidang_keahlian_id'] ?? null;
            $topikLain = trim((string) ($data['bidang_keahlian_lain'] ?? ''));
            if ($topikLain !== '') {
                $bidang = BidangKeahlian::firstOrCreate(
                    ['nama_keahlian' => $topikLain],
                    ['deskripsi' => 'Bidang keahlian usulan mahasiswa: ' . $topikLain]
                );
                $bidangId = $bidang->id;
            }

            PengajuanJudul::create([
                'mahasiswa_id' => $mahasiswa->id,
                'judul_skripsi' => trim($data['judul_skripsi']),
                'bidang_keahlian_id' => $bidangId,
                'preferensi_pembimbing_1_id' => $data['preferensi_pembimbing_1_id'] ?? null,
                'preferensi_pembimbing_2_id' => $data['preferensi_pembimbing_2_id'] ?? null,
                'file_surat_rekomendasi' => $filePath,
                'ringkasan_masalah' => trim($data['ringkasan_masalah']),
                'status_verifikasi' => 'menunggu',
                'tanggal_pengajuan' => now(),
            ]);

            if ($mahasiswa->status_aktif_skripsi === 'belum_mengajukan') {
                $mahasiswa->update([
                    'status_aktif_skripsi' => 'pengajuan_judul',
                    'last_activity_at' => now(),
                ]);
            }
        });

        return redirect()->route('mahasiswa.pengajuan')->with('success', 'Pengajuan judul skripsi berhasil dikirim ke Koordinator Skripsi.');
    }

    public function downloadSk(int $skripsiId)
    {
        $skripsi = SkripsiBimbingan::with(['mahasiswa', 'pembimbing1.user', 'pembimbing2.user'])->findOrFail($skripsiId);
        $nomor = $skripsi->nomor_sk ?: ('SK/FPMIPA/' . date('Y') . '/' . str_pad((string) $skripsi->id, 3, '0', STR_PAD_LEFT));
        $p1 = $skripsi->pembimbing1?->fullName() ?? '-';
        $p2 = $skripsi->pembimbing2?->fullName() ?? '-';
        $tgl = $skripsi->tanggal_sk ? $skripsi->tanggal_sk->format('d F Y') : now()->format('d F Y');

        $content = "SURAT KEPUTUSAN PEMBIMBING SKRIPSI\n"
            . "Nomor: {$nomor}\n"
            . "Tanggal: {$tgl}\n\n"
            . "Mahasiswa : {$skripsi->mahasiswa->nama_mahasiswa} (NIM: {$skripsi->mahasiswa->nim})\n"
            . "Judul     : {$skripsi->judul_final}\n"
            . "Pembimbing 1 : {$p1}\n"
            . "Pembimbing 2 : {$p2}\n\n"
            . "Ditetapkan melalui MOKRIB (Monitoring Bimbingan Skripsi UPI).\n";

        $filename = 'SK_Pembimbing_' . $skripsi->mahasiswa->nim . '.txt';
        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function jadwal()
    {
        $mahasiswa = $this->currentMahasiswa();
        $skripsiAktif = SkripsiBimbingan::with([
            'pembimbing1.user',
            'pembimbing1.keahlian',
            'pembimbing1.jadwalKetersediaan' => fn ($q) => $q->where('is_active', true),
            'pembimbing2.user',
            'pembimbing2.keahlian',
            'pembimbing2.jadwalKetersediaan' => fn ($q) => $q->where('is_active', true),
        ])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->where('status_skripsi', 'aktif')
            ->latest('id')
            ->first();

        $bookings = BookingBimbingan::with('dosen.user')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->orderByDesc('tanggal_bimbingan')
            ->limit(6)
            ->get();

        $confirmedCount = BookingBimbingan::where('mahasiswa_id', $mahasiswa->id)
            ->whereIn('status_booking', ['menunggu', 'disetujui'])
            ->count();

        return view('mahasiswa.jadwal', compact('mahasiswa', 'skripsiAktif', 'bookings', 'confirmedCount'));
    }

    public function storeBooking(Request $request): RedirectResponse
    {
        $mahasiswa = $this->currentMahasiswa();
        $skripsi = $mahasiswa->skripsiAktif()->firstOrFail();

        $data = $request->validate([
            'dosen_id' => ['required', 'exists:dosen,id'],
            'jadwal_id' => ['nullable', 'exists:jadwal_ketersediaan_dosen,id'],
            'tanggal_bimbingan' => ['required', 'date'],
            'jam_rencana' => ['required', 'string', 'max:10'],
            'topik_bahasan' => ['required', 'string', 'max:255'],
            'mode_pertemuan' => ['nullable', 'in:tatap_muka,online'],
        ]);

        $booking = BookingBimbingan::create([
            'skripsi_id' => $skripsi->id,
            'mahasiswa_id' => $mahasiswa->id,
            'dosen_id' => $data['dosen_id'],
            'jadwal_id' => $data['jadwal_id'] ?? null,
            'tanggal_bimbingan' => $data['tanggal_bimbingan'],
            'jam_rencana' => $data['jam_rencana'] . ':00',
            'topik_bahasan' => trim($data['topik_bahasan']),
            'mode_pertemuan' => $data['mode_pertemuan'] ?? 'tatap_muka',
            'status_booking' => 'menunggu',
        ]);

        $mahasiswa->update(['last_activity_at' => now()]);

        $dosen = Dosen::find($data['dosen_id']);
        if ($dosen?->user_id) {
            NotifikasiPengingat::create([
                'user_id' => $dosen->user_id,
                'skripsi_id' => $skripsi->id,
                'booking_id' => $booking->id,
                'jenis_pengingat' => 'jadwal_bimbingan',
                'judul' => 'Booking Bimbingan Baru',
                'pesan' => "{$mahasiswa->nama_mahasiswa} ({$mahasiswa->nim}) mengajukan booking pada {$data['tanggal_bimbingan']}.",
                'channel' => 'sistem',
                'status_terkirim' => 'terkirim',
                'sent_at' => now(),
            ]);
        }

        return redirect()->route('mahasiswa.jadwal')->with('success', 'Booking sesi bimbingan berhasil disimpan ke database.');
    }

    public function progres()
    {
        $mahasiswa = $this->currentMahasiswa();
        $skripsiAktif = $mahasiswa->skripsiAktif()->with(['pembimbing1.user', 'pembimbing2.user'])->first();

        $latestProgres = $skripsiAktif
            ? ProgresSkripsi::where('skripsi_id', $skripsiAktif->id)->latest('tanggal_lapor')->first()
            : null;

        $riwayatRevisi = $skripsiAktif
            ? CatatanBimbinganRevisi::with('dosen.user')
                ->where('skripsi_id', $skripsiAktif->id)
                ->orderByDesc('tanggal_bimbingan')
                ->orderByDesc('id')
                ->get()
            : collect();

        $latestRevisi = $riwayatRevisi->first();

        return view('mahasiswa.progres', compact('mahasiswa', 'skripsiAktif', 'latestProgres', 'riwayatRevisi', 'latestRevisi'));
    }

    public function storeProgres(Request $request): RedirectResponse
    {
        $mahasiswa = $this->currentMahasiswa();
        $skripsi = $mahasiswa->skripsiAktif()->firstOrFail();

        $data = $request->validate([
            'tahapan_bab' => ['required', 'in:Bab 1,Bab 2,Bab 3,Bab 4,Bab 5,Pra-Sidang,Lainnya'],
            'tautan_google_docs' => ['nullable', 'url', 'max:500'],
            'aktivitas_terkini' => ['required', 'string', 'max:255'],
            'catatan_mahasiswa' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($mahasiswa, $skripsi, $data) {
            ProgresSkripsi::create([
                'skripsi_id' => $skripsi->id,
                'mahasiswa_id' => $mahasiswa->id,
                'tahapan_bab' => $data['tahapan_bab'],
                'tautan_google_docs' => $data['tautan_google_docs'] ?? null,
                'aktivitas_terkini' => trim($data['aktivitas_terkini']),
                'catatan_mahasiswa' => $data['catatan_mahasiswa'] ?? null,
                'tanggal_lapor' => now(),
            ]);

            if (in_array($data['tahapan_bab'], ['Bab 1', 'Bab 2', 'Bab 3', 'Bab 4', 'Bab 5', 'Pra-Sidang'], true)) {
                $skripsi->update(['tahap_saat_ini' => $data['tahapan_bab']]);
            }

            $mahasiswa->update([
                'status_aktif_skripsi' => $data['tahapan_bab'] === 'Pra-Sidang' ? 'pra_sidang' : 'bimbingan',
                'last_activity_at' => now(),
            ]);
        });

        return redirect()->route('mahasiswa.progres')->with('success', 'Laporan progres & tautan Google Docs berhasil tersimpan.');
    }

    public function replyRevisi(Request $request, int $revisiId): RedirectResponse
    {
        $data = $request->validate([
            'balasan_mahasiswa' => ['required', 'string', 'max:1000'],
        ]);

        $revisi = CatatanBimbinganRevisi::with('dosen.user', 'skripsi.mahasiswa')->findOrFail($revisiId);
        $revisi->update([
            'balasan_mahasiswa' => trim($data['balasan_mahasiswa']),
            'balasan_at' => now(),
            'status_revisi' => $revisi->status_revisi === 'belum_selesai' ? 'sudah_diperbaiki' : $revisi->status_revisi,
        ]);

        if ($revisi->skripsi?->mahasiswa) {
            $revisi->skripsi->mahasiswa->update(['last_activity_at' => now()]);
        }

        return redirect()->route('mahasiswa.progres')->with('success', 'Balasan komentar Anda tersimpan & dikirim ke dosen.');
    }

    public function chat(Request $request)
    {
        $mahasiswa = $this->currentMahasiswa();

        $skripsi = $mahasiswa->skripsiAktif()->with(['pembimbing1.user', 'pembimbing2.user'])->first();
        $dosenList = $skripsi
            ? collect([$skripsi->pembimbing1, $skripsi->pembimbing2])->filter()->values()
            : collect();

        $dosenId = (int) $request->query('dosen', $dosenList->first()?->id ?? 0);
        $dosen = $dosenList->firstWhere('id', $dosenId) ?? $dosenList->first();

        $belumDibaca = collect();
        if ($skripsi) {
            $belumDibaca = PesanBimbingan::where('skripsi_id', $skripsi->id)
                ->where('pengirim', 'dosen')
                ->whereNull('dibaca_at')
                ->selectRaw('dosen_id, COUNT(*) as jumlah')
                ->groupBy('dosen_id')
                ->pluck('jumlah', 'dosen_id');
        }

        $pesans = collect();
        if ($skripsi && $dosen) {
            $pesans = PesanBimbingan::with(['dosen', 'mahasiswa'])
                ->where('skripsi_id', $skripsi->id)
                ->where('dosen_id', $dosen->id)
                ->oldest('id')
                ->get();

            PesanBimbingan::where('skripsi_id', $skripsi->id)
                ->where('dosen_id', $dosen->id)
                ->where('pengirim', 'dosen')
                ->whereNull('dibaca_at')
                ->update(['dibaca_at' => now()]);

            $belumDibaca->put($dosen->id, 0);
        }

        return view('mahasiswa.chat', compact('mahasiswa', 'skripsi', 'dosenList', 'dosen', 'pesans', 'belumDibaca'));
    }

    public function storeChat(Request $request): RedirectResponse
    {
        $mahasiswa = $this->currentMahasiswa();
        $skripsi = $mahasiswa->skripsiAktif()->firstOrFail();

        $data = $request->validate([
            'dosen_id' => ['required', 'exists:dosen,id'],
            'isi_pesan' => ['required', 'string', 'max:1000'],
        ]);

        $dosenId = (int) $data['dosen_id'];
        abort_unless(
            in_array($dosenId, [$skripsi->pembimbing_1_id, $skripsi->pembimbing_2_id], true),
            403,
            'Dosen tersebut bukan pembimbing skripsi Anda.'
        );

        $dosen = Dosen::findOrFail($dosenId);
        $isi = trim($data['isi_pesan']);

        DB::transaction(function () use ($skripsi, $dosen, $mahasiswa, $isi) {
            PesanBimbingan::create([
                'skripsi_id' => $skripsi->id,
                'dosen_id' => $dosen->id,
                'mahasiswa_id' => $mahasiswa->id,
                'pengirim' => 'mahasiswa',
                'isi_pesan' => $isi,
            ]);

            if ($dosen->user_id) {
                NotifikasiPengingat::create([
                    'user_id' => $dosen->user_id,
                    'skripsi_id' => $skripsi->id,
                    'jenis_pengingat' => 'umum',
                    'judul' => 'Pesan baru dari ' . $mahasiswa->nama_mahasiswa,
                    'pesan' => Str::limit($isi, 120),
                    'channel' => 'sistem',
                    'status_terkirim' => 'terkirim',
                    'sent_at' => now(),
                ]);
            }

            $mahasiswa->update(['last_activity_at' => now()]);
        });

        return redirect()->route('mahasiswa.chat', ['dosen' => $dosen->id])
            ->with('success', 'Pesan berhasil dikirim ke dosen pembimbing.');
    }
}
