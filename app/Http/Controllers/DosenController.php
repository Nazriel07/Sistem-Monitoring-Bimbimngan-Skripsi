<?php

namespace App\Http\Controllers;

use App\Models\BookingBimbingan;
use App\Models\CatatanBimbinganRevisi;
use App\Models\Dosen;
use App\Models\JadwalKetersediaanDosen;
use App\Models\Mahasiswa;
use App\Models\NotifikasiPengingat;
use App\Models\ProgresSkripsi;
use App\Models\SkripsiBimbingan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DosenController extends Controller
{
    private function currentDosen(): Dosen
    {
        $user = Auth::user();
        if ($user && $user->dosen) {
            return $user->dosen->load(['user', 'keahlian', 'jadwalKetersediaan']);
        }
        return Dosen::with(['user', 'keahlian', 'jadwalKetersediaan'])->orderBy('id')->firstOrFail();
    }

    public function perwalian()
    {
        $dosen = $this->currentDosen();
        abort_unless(
            $dosen->is_dosen_wali,
            403,
            'Hanya dosen dengan fungsi Dosen Wali yang dapat membuka halaman perwalian.'
        );

        $rows = Mahasiswa::with([
            'user',
            'skripsiAktif.pembimbing1.user',
            'skripsiAktif.pembimbing2.user',
        ])
            ->where('dosen_wali_id', $dosen->id)
            ->orderBy('angkatan')
            ->orderBy('nama_mahasiswa')
            ->get();

        $mapped = $rows->map(function (Mahasiswa $m) {
            $skripsi = $m->skripsiAktif;
            $p1 = $skripsi?->pembimbing1?->fullName();
            $p2 = $skripsi?->pembimbing2?->fullName();
            $isPasif = $m->last_activity_at && $m->last_activity_at->diffInDays(now()) > 30;

            if ($isPasif) {
                $statusLabel = 'PASIF >1 BULAN';
                $statusClass = 'v-chip-err';
            } elseif ($m->status_aktif_skripsi === 'pra_sidang' || $skripsi?->tahap_saat_ini === 'Pra-Sidang') {
                $statusLabel = 'SIAP PRA-SIDANG';
                $statusClass = 'v-chip-acc';
            } elseif ($m->status_aktif_skripsi === 'bimbingan') {
                $statusLabel = 'BIMBINGAN AKTIF';
                $statusClass = 'v-chip-acc';
            } elseif ($m->status_aktif_skripsi === 'pengajuan_judul') {
                $statusLabel = 'PENGAJUAN JUDUL';
                $statusClass = 'v-chip-info';
            } else {
                $statusLabel = strtoupper(str_replace('_', ' ', $m->status_aktif_skripsi));
                $statusClass = 'v-chip-neutral';
            }

            return (object) [
                'nim' => $m->nim,
                'nama' => $m->nama_mahasiswa,
                'angkatan' => (string) $m->angkatan,
                'whatsapp' => $m->user?->no_whatsapp,
                'pembimbing' => $p1 ? ($p2 ? "{$p1} / {$p2}" : $p1) : 'Menunggu Penetapan Koordinator',
                'tahap' => $skripsi?->tahap_saat_ini ?? 'Belum Mengajukan',
                'statusLabel' => $statusLabel,
                'statusClass' => $statusClass,
                'isPasif' => (bool) $isPasif,
                'updated' => $m->last_activity_at ? $m->last_activity_at->format('d/m/Y') : '—',
            ];
        });

        return view('dosen.perwalian', compact('dosen', 'mapped'));
    }

    public function dashboard()
    {
        $dosen = $this->currentDosen();

        $skripsiList = SkripsiBimbingan::with([
            'mahasiswa.user',
            'pembimbing1.user',
            'pembimbing2.user',
            'progres' => fn ($q) => $q->latest('tanggal_lapor'),
            'catatanRevisi' => fn ($q) => $q->latest('tenggat_revisi'),
        ])
            ->where('status_skripsi', 'aktif')
            ->where(function ($q) use ($dosen) {
                $q->where('pembimbing_1_id', $dosen->id)
                    ->orWhere('pembimbing_2_id', $dosen->id);
            })
            ->orderByDesc('updated_at')
            ->get();

        $deadlineAlerts = DB::table('v_pengingat_tenggat_revisi')
            ->where('dosen_id', $dosen->id)
            ->whereIn('kategori_pengingat', ['h_min_1_revisi', 'hari_h_revisi', 'terlambat'])
            ->get();

        $inactiveAlerts = DB::table('v_monitoring_ketidakaktifan')
            ->where('is_pasif_lebih_sebulan', 1)
            ->where(function ($q) use ($dosen) {
                $q->where('pembimbing_1_id', $dosen->id)
                    ->orWhere('pembimbing_2_id', $dosen->id);
            })
            ->get();

        $inactiveIds = $inactiveAlerts->pluck('mahasiswa_id')->flip();
        $deadlineMap = $deadlineAlerts->keyBy('skripsi_id');

        $rows = $skripsiList->map(function (SkripsiBimbingan $s) use ($dosen, $inactiveIds, $deadlineMap) {
            $mhs = $s->mahasiswa;
            $latestProg = $s->progres->first();
            $pendamping = ($s->pembimbing_1_id === $dosen->id)
                ? ($s->pembimbing2?->fullName() ?? '—')
                : ($s->pembimbing1?->fullName() ?? '—');

            $isPasif = $inactiveIds->has($mhs->id)
                || ($mhs->last_activity_at && $mhs->last_activity_at->diffInDays(now()) > 30);

            $revAlert = $deadlineMap->get($s->id);

            if ($isPasif) {
                $statusKey = 'pasif';
                $statusLabel = 'PASIF >1 BULAN';
                $statusClass = 'v-chip-err';
            } elseif ($revAlert) {
                $statusKey = 'revisi';
                $statusLabel = $revAlert->kategori_pengingat === 'hari_h_revisi' ? 'REVISI HARI H' : 'REVISI H-1';
                $statusClass = 'v-chip-warn';
            } elseif ($s->tahap_saat_ini === 'Pra-Sidang' || $mhs->status_aktif_skripsi === 'pra_sidang') {
                $statusKey = 'aktif';
                $statusLabel = 'SIAP PRA-SIDANG';
                $statusClass = 'v-chip-acc';
            } else {
                $statusKey = 'aktif';
                $statusLabel = 'AKTIF';
                $statusClass = 'v-chip-info';
            }

            return (object) [
                'nim' => $mhs->nim,
                'nama' => $mhs->nama_mahasiswa,
                'angkatan' => $mhs->angkatan,
                'judul' => $s->judul_final,
                'whatsapp' => $mhs->user?->no_whatsapp,
                'pendamping' => $pendamping,
                'tahap' => $s->tahap_saat_ini,
                'aktivitas' => $latestProg?->aktivitas_terkini ?? ($isPasif ? 'Tidak ada unggahan bimbingan > 30 hari' : 'Belum ada log terbaru'),
                'statusKey' => $statusKey,
                'statusLabel' => $statusLabel,
                'statusClass' => $statusClass,
                'isPasif' => $isPasif,
            ];
        });

        $counts = [
            'all' => $rows->count(),
            'aktif' => $rows->where('statusKey', 'aktif')->count(),
            'revisi' => $rows->where('statusKey', 'revisi')->count(),
            'pasif' => $rows->where('statusKey', 'pasif')->count(),
        ];

        // Timeline alur bimbingan: Draf masuk → Revisi → Dibalas → ACC
        $timeline = $skripsiList->map(function (SkripsiBimbingan $s) {
            $draf = $s->progres->first();
            $revisiList = $s->catatanRevisi;
            $revisi = $revisiList->first();
            $dibalas = $revisiList->first(fn ($r) => $r->balasan_at);
            $acc = $revisiList->first(fn ($r) => $r->status_revisi === 'disetujui');

            $steps = [
                ['label' => 'Draf Masuk', 'done' => (bool) $draf, 'tanggal' => $draf?->tanggal_lapor?->format('d/m')],
                ['label' => 'Revisi', 'done' => (bool) $revisi, 'tanggal' => $revisi?->tanggal_bimbingan?->format('d/m')],
                ['label' => 'Dibalas', 'done' => (bool) $dibalas, 'tanggal' => $dibalas?->balasan_at?->format('d/m')],
                ['label' => 'ACC', 'done' => (bool) $acc, 'tanggal' => $acc?->tanggal_selesai?->format('d/m')],
            ];

            $current = collect($steps)->search(fn ($step) => ! $step['done']);
            if ($current === false) {
                $current = count($steps); // semua selesai
            }

            return (object) [
                'nim' => $s->mahasiswa?->nim,
                'nama' => $s->mahasiswa?->nama_mahasiswa,
                'steps' => $steps,
                'current' => $current,
            ];
        });

        return view('dosen.dashboard', compact(
            'dosen',
            'rows',
            'counts',
            'timeline',
            'deadlineAlerts',
            'inactiveAlerts'
        ));
    }

    public function jadwal()
    {
        $dosen = $this->currentDosen();
        $jadwalRutin = $dosen->jadwalKetersediaan->keyBy('hari');

        return view('dosen.jadwal', compact('dosen', 'jadwalRutin'));
    }

    public function detail(?string $nim = null)
    {
        $dosen = $this->currentDosen();

        $skripsi = SkripsiBimbingan::with([
            'mahasiswa.user',
            'pembimbing1.user',
            'pembimbing2.user',
        ])
            ->where('status_skripsi', 'aktif')
            ->when($nim, fn ($q) => $q->whereHas('mahasiswa', fn ($mq) => $mq->where('nim', $nim)))
            ->when(!$nim, fn ($q) => $q->where(function ($sub) use ($dosen) {
                $sub->where('pembimbing_1_id', $dosen->id)->orWhere('pembimbing_2_id', $dosen->id);
            }))
            ->latest('id')
            ->first();

        if (!$skripsi) {
            return view('dosen.detail-kosong', compact('dosen', 'nim'));
        }

        $latestProgres = ProgresSkripsi::where('skripsi_id', $skripsi->id)
            ->latest('tanggal_lapor')
            ->first();

        $riwayatRevisi = CatatanBimbinganRevisi::with('dosen.user')
            ->where('skripsi_id', $skripsi->id)
            ->orderByDesc('tanggal_bimbingan')
            ->orderByDesc('id')
            ->get();

        $jadwalRutin = JadwalKetersediaanDosen::where('dosen_id', $dosen->id)
            ->get()
            ->keyBy('hari');

        $pendingBookings = BookingBimbingan::with('mahasiswa')
            ->where('dosen_id', $dosen->id)
            ->where('skripsi_id', $skripsi->id)
            ->orderByDesc('tanggal_bimbingan')
            ->limit(4)
            ->get();

        return view('dosen.detail', compact('dosen', 'skripsi', 'latestProgres', 'riwayatRevisi', 'jadwalRutin', 'pendingBookings'));
    }

    public function storeRevisi(Request $request, string $nim): RedirectResponse
    {
        $dosen = $this->currentDosen();
        $mahasiswa = Mahasiswa::where('nim', $nim)->firstOrFail();
        $skripsi = $mahasiswa->skripsiAktif()->firstOrFail();

        $data = $request->validate([
            'tahap_terkait' => ['required', 'in:Bab 1,Bab 2,Bab 3,Bab 4,Bab 5,Pra-Sidang,Umum'],
            'ringkasan_catatan' => ['required', 'string', 'max:2000'],
            'tenggat_revisi' => ['nullable', 'date'],
            'status_revisi' => ['required', 'in:belum_selesai,disetujui'],
            'file_koreksi' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        $fileKoreksi = null;
        if ($request->hasFile('file_koreksi')) {
            $fileKoreksi = $request->file('file_koreksi')->store('koreksi', 'public');
        }

        $progresId = ProgresSkripsi::where('skripsi_id', $skripsi->id)->latest('id')->value('id');

        DB::transaction(function () use ($dosen, $mahasiswa, $skripsi, $data, $fileKoreksi, $progresId) {
            $revisi = CatatanBimbinganRevisi::create([
                'skripsi_id' => $skripsi->id,
                'progres_id' => $progresId,
                'dosen_id' => $dosen->id,
                'tanggal_bimbingan' => now()->toDateString(),
                'tahap_terkait' => $data['tahap_terkait'],
                'ringkasan_catatan' => trim($data['ringkasan_catatan']),
                'file_koreksi' => $fileKoreksi,
                'tenggat_revisi' => $data['tenggat_revisi'] ?? null,
                'status_revisi' => $data['status_revisi'],
                'tanggal_selesai' => $data['status_revisi'] === 'disetujui' ? now() : null,
            ]);

            if ($data['status_revisi'] === 'disetujui' && $data['tahap_terkait'] === 'Pra-Sidang') {
                $skripsi->update(['tahap_saat_ini' => 'Pra-Sidang']);
                $mahasiswa->update(['status_aktif_skripsi' => 'pra_sidang']);
            }

            if ($mahasiswa->user_id) {
                $adaTenggat = ! empty($data['tenggat_revisi']);
                NotifikasiPengingat::create([
                    'user_id' => $mahasiswa->user_id,
                    'skripsi_id' => $skripsi->id,
                    'revisi_id' => $revisi->id,
                    'jenis_pengingat' => $adaTenggat ? 'h_min_1_revisi' : 'umum',
                    'judul' => $data['status_revisi'] === 'disetujui'
                        ? "Tahap {$data['tahap_terkait']} disetujui dosen"
                        : "Catatan Revisi {$data['tahap_terkait']}",
                    'pesan' => Str::limit(trim($data['ringkasan_catatan']), 160),
                    'channel' => 'sistem',
                    'status_terkirim' => 'terkirim',
                    'scheduled_at' => $adaTenggat ? $data['tenggat_revisi'] . ' 08:00:00' : null,
                    'sent_at' => now(),
                ]);
            }
        });

        $msg = $data['status_revisi'] === 'disetujui'
            ? "Tahap {$data['tahap_terkait']} dinyatakan ACC dan tersimpan."
            : 'Catatan revisi & target deadline berhasil disimpan ke database.';

        return redirect()->route('dosen.detail', ['nim' => $nim])->with('success', $msg);
    }

    public function storeJadwal(Request $request): RedirectResponse
    {
        $dosen = $this->currentDosen();

        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $data = $request->validate([
            'jadwal' => ['required', 'array'],
            'lokasi_atau_tautan' => ['required', 'string', 'max:255'],
        ]);

        $activeRows = [];
        foreach ($days as $hari) {
            $row = $data['jadwal'][$hari] ?? [];
            if (!empty($row['aktif'])) {
                $mulai = trim((string) ($row['jam_mulai'] ?? '09:00'));
                $selesai = trim((string) ($row['jam_selesai'] ?? '12:00'));
                $kuota = max(1, min(20, (int) ($row['kuota'] ?? 5)));

                if ($selesai <= $mulai) {
                    return back()->withInput()->with('error', "Jam selesai hari {$hari} harus lebih besar dari jam mulai.");
                }

                $activeRows[$hari] = [
                    'jam_mulai' => strlen($mulai) === 5 ? $mulai . ':00' : $mulai,
                    'jam_selesai' => strlen($selesai) === 5 ? $selesai . ':00' : $selesai,
                    'kuota_pertemuan' => $kuota,
                ];
            }
        }

        if (empty($activeRows)) {
            return back()->withInput()->with('error', 'Pilih minimal satu hari ketersediaan bimbingan.');
        }

        DB::transaction(function () use ($dosen, $days, $activeRows, $data) {
            foreach ($days as $hari) {
                if (isset($activeRows[$hari])) {
                    JadwalKetersediaanDosen::updateOrCreate(
                        ['dosen_id' => $dosen->id, 'hari' => $hari],
                        [
                            'jam_mulai' => $activeRows[$hari]['jam_mulai'],
                            'jam_selesai' => $activeRows[$hari]['jam_selesai'],
                            'kuota_pertemuan' => $activeRows[$hari]['kuota_pertemuan'],
                            'metode' => 'hybrid',
                            'lokasi_atau_tautan' => trim($data['lokasi_atau_tautan']),
                            'is_active' => true,
                        ]
                    );
                } else {
                    JadwalKetersediaanDosen::where('dosen_id', $dosen->id)
                        ->where('hari', $hari)
                        ->update(['is_active' => false]);
                }
            }
        });

        return back()->with('success', 'Jadwal ketersediaan per hari berhasil disimpan ke database.');
    }

    public function accRevisi(int $revisiId): RedirectResponse
    {
        $dosen = $this->currentDosen();
        $revisi = CatatanBimbinganRevisi::with('skripsi.mahasiswa')->findOrFail($revisiId);
        $skripsi = $revisi->skripsi;

        abort_unless(
            $skripsi && in_array($dosen->id, [$skripsi->pembimbing_1_id, $skripsi->pembimbing_2_id], true),
            403,
            'Revisi ini bukan untuk mahasiswa bimbingan Anda.'
        );

        if ($revisi->status_revisi !== 'disetujui') {
            DB::transaction(function () use ($revisi, $skripsi, $dosen) {
                $revisi->update([
                    'status_revisi' => 'disetujui',
                    'tanggal_selesai' => now(),
                ]);

                $mahasiswa = $skripsi->mahasiswa;
                if ($mahasiswa?->user_id) {
                    NotifikasiPengingat::create([
                        'user_id' => $mahasiswa->user_id,
                        'skripsi_id' => $skripsi->id,
                        'revisi_id' => $revisi->id,
                        'jenis_pengingat' => 'umum',
                        'judul' => "Revisi {$revisi->tahap_terkait} disetujui",
                        'pesan' => $dosen->fullName() . ' menyetujui revisi tahap ' . $revisi->tahap_terkait . '.',
                        'channel' => 'sistem',
                        'status_terkirim' => 'terkirim',
                        'sent_at' => now(),
                    ]);
                }
            });
        }

        return back()->with('success', 'Revisi dinyatakan selesai & mahasiswa telah diberi tahu.');
    }
}
