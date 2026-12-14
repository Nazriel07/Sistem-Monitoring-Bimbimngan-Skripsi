<?php

namespace Database\Seeders;

use App\Models\BookingBimbingan;
use App\Models\CatatanBimbinganRevisi;
use App\Models\CatatanPerwalian;
use App\Models\DokumenSkripsi;
use App\Models\Dosen;
use App\Models\JadwalKetersediaanDosen;
use App\Models\JadwalSidang;
use App\Models\LampiranDraf;
use App\Models\LogAktivitasBimbingan;
use App\Models\Mahasiswa;
use App\Models\NotifikasiPengingat;
use App\Models\PengajuanJudul;
use App\Models\Pengumuman;
use App\Models\ProgresSkripsi;
use App\Models\RiwayatStatusRevisi;
use App\Models\SkripsiBimbingan;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo alur bimbingan memakai akun yang sudah dibuat DummyBesarSeeder.
 * Aman diulang: data dengan kunci yang sama dilewati / diperbarui.
 */
class DemoInteraksiSeeder extends Seeder
{
    public function run(): void
    {
        $koordinator = User::where('role', 'koordinator_skripsi')->first();
        $bidang = \App\Models\BidangKeahlian::first();

        $scenarios = [
            [
                'nim' => '4000001',
                'judul' => 'Sistem Informasi Monitoring Bimbingan Skripsi Berbasis Web',
                'tahap' => 'Bab 3',
                'p1' => '199900000000000001',
                'p2' => '199900000000000002',
                'aktivitas' => 'Pengumpulan data lapangan di SMP Negeri 2 Bandung',
                'draf' => 'draf/demo_draf_bab3.pdf',
                'catatan' => 'Lengkapi diagram alur penelitian dan perbaiki teknik sampling pada Bab 3.',
                'tenggat' => now()->addDay()->toDateString(),
                'status_revisi' => 'belum_selesai',
                'balasan' => null,
                'status_mhs' => 'bimbingan',
                'pasif' => false,
            ],
            [
                'nim' => '4000002',
                'judul' => 'Pengembangan Media Pembelajaran Interaktif Berbasis Augmented Reality',
                'tahap' => 'Bab 2',
                'p1' => '199900000000000002',
                'p2' => '199900000000000003',
                'aktivitas' => 'Menyusun matriks perbandingan penelitian terdahulu',
                'draf' => 'draf/demo_draf_bab2.pdf',
                'catatan' => 'Lengkapi tabel matriks perbandingan 3 jurnal sebelum lanjut ke Bab 4.',
                'tenggat' => now()->addDays(3)->toDateString(),
                'status_revisi' => 'sudah_diperbaiki',
                'balasan' => 'Baik Bu, matriks perbandingan sudah saya lengkapi dan draf diperbarui.',
                'status_mhs' => 'bimbingan',
                'pasif' => false,
            ],
            [
                'nim' => '4000003',
                'judul' => 'Rancang Bangun Aplikasi Deteksi Kantuk Pengemudi Real-Time',
                'tahap' => 'Pra-Sidang',
                'p1' => '199900000000000003',
                'p2' => '199900000000000001',
                'aktivitas' => 'Finalisasi abstrak, daftar pustaka, dan cek plagiarisme',
                'draf' => 'draf/demo_draf_prasidang.pdf',
                'catatan' => 'Perbaikan sitasi dan konsistensi diagram UML sudah sesuai. Siap pra-sidang.',
                'tenggat' => now()->subDays(2)->toDateString(),
                'status_revisi' => 'disetujui',
                'balasan' => 'Terima kasih Pak, seluruh revisi sudah saya terapkan.',
                'status_mhs' => 'pra_sidang',
                'pasif' => false,
            ],
            [
                'nim' => '4000004',
                'judul' => 'Sistem Rekomendasi Bahan Ajar Berbasis Data Mining',
                'tahap' => 'Bab 1',
                'p1' => '199900000000000001',
                'p2' => '199900000000000002',
                'aktivitas' => 'Menyusun latar belakang dan rumusan masalah',
                'draf' => 'draf/demo_draf_bab1.pdf',
                'catatan' => null,
                'tenggat' => null,
                'status_revisi' => 'belum_selesai',
                'balasan' => null,
                'status_mhs' => 'bimbingan',
                'pasif' => true,
            ],
        ];

        foreach ($scenarios as $sc) {
            $mhs = Mahasiswa::where('nim', $sc['nim'])->first();
            $p1 = Dosen::where('nip', $sc['p1'])->first();
            $p2 = Dosen::where('nip', $sc['p2'])->first();
            if (! $mhs || ! $p1 || ! $p2) {
                continue;
            }

            $waktuLapor = $sc['pasif'] ? now()->subDays(38) : now()->subDays(2);

            $pengajuan = PengajuanJudul::firstOrCreate(
                ['mahasiswa_id' => $mhs->id, 'judul_skripsi' => $sc['judul']],
                [
                    'bidang_keahlian_id' => $bidang?->id,
                    'preferensi_pembimbing_1_id' => $p1->id,
                    'preferensi_pembimbing_2_id' => $p2->id,
                    'ringkasan_masalah' => 'Penelitian yang diusulkan mahasiswa untuk penyusunan skripsi.',
                    'status_verifikasi' => 'disetujui',
                    'diverifikasi_oleh' => $koordinator?->id,
                    'catatan_koordinator' => 'Judul disetujui, silakan mulai bimbingan.',
                    'tanggal_pengajuan' => now()->subDays(30),
                    'tanggal_verifikasi' => now()->subDays(25),
                ]
            );
            $pengajuan->update(['status_verifikasi' => 'disetujui']);

            $skripsi = SkripsiBimbingan::firstOrCreate(
                ['mahasiswa_id' => $mhs->id, 'status_skripsi' => 'aktif'],
                [
                    'pengajuan_judul_id' => $pengajuan->id,
                    'judul_final' => $sc['judul'],
                    'bidang_keahlian_id' => $bidang?->id,
                    'pembimbing_1_id' => $p1->id,
                    'pembimbing_2_id' => $p2->id,
                    'nomor_sk' => 'SK/FPMIPA/2026/DEMO-' . $mhs->nim,
                    'tanggal_sk' => now()->subDays(24)->toDateString(),
                    'tahun_akademik' => '2026/2027',
                    'tahap_saat_ini' => $sc['tahap'],
                    'status_skripsi' => 'aktif',
                    'ditetapkan_oleh' => $koordinator?->id,
                ]
            );

            $progres = ProgresSkripsi::firstOrCreate(
                ['skripsi_id' => $skripsi->id, 'tahapan_bab' => $sc['tahap'], 'file_draf_skripsi' => $sc['draf']],
                [
                    'mahasiswa_id' => $mhs->id,
                    'tautan_google_docs' => 'https://docs.google.com/document/d/demo-' . $mhs->nim,
                    'aktivitas_terkini' => $sc['aktivitas'],
                    'catatan_mahasiswa' => 'Draf dikirim untuk ditinjau dosen pembimbing.',
                    'tanggal_lapor' => $waktuLapor,
                ]
            );

            if (! LampiranDraf::where('progres_id', $progres->id)->exists()) {
                LampiranDraf::create([
                    'progres_id' => $progres->id,
                    'nama_file' => basename($sc['draf']),
                    'path' => $sc['draf'],
                    'ukuran_kb' => 24,
                ]);
            }

            if (! DokumenSkripsi::where('skripsi_id', $skripsi->id)->where('jenis', 'draf')->exists()) {
                DokumenSkripsi::create([
                    'skripsi_id' => $skripsi->id,
                    'jenis' => 'draf',
                    'path' => $sc['draf'],
                    'versi' => 1,
                ]);
            }

            if ($sc['catatan']) {
                $revisi = CatatanBimbinganRevisi::firstOrCreate(
                    ['skripsi_id' => $skripsi->id, 'ringkasan_catatan' => $sc['catatan']],
                    [
                        'progres_id' => $progres->id,
                        'dosen_id' => $p1->id,
                        'tanggal_bimbingan' => now()->subDay()->toDateString(),
                        'tahap_terkait' => $sc['tahap'],
                        'file_koreksi' => 'koreksi/demo_koreksi_' . $mhs->nim . '.pdf',
                        'tenggat_revisi' => $sc['tenggat'],
                        'status_revisi' => $sc['status_revisi'],
                        'balasan_mahasiswa' => $sc['balasan'],
                        'balasan_at' => $sc['balasan'] ? now()->subHours(6) : null,
                        'tanggal_selesai' => $sc['status_revisi'] === 'disetujui' ? now()->subDays(2) : null,
                    ]
                );

                if (! RiwayatStatusRevisi::where('revisi_id', $revisi->id)->exists()) {
                    RiwayatStatusRevisi::create([
                        'revisi_id' => $revisi->id,
                        'status_ke' => 'belum_selesai',
                        'catatan' => 'Catatan revisi dibuat oleh dosen pembimbing.',
                        'diubah_oleh' => $p1->user_id,
                    ]);
                }
                if ($sc['status_revisi'] === 'sudah_diperbaiki' || $sc['status_revisi'] === 'disetujui') {
                    RiwayatStatusRevisi::firstOrCreate([
                        'revisi_id' => $revisi->id,
                        'status_ke' => 'sudah_diperbaiki',
                    ], [
                        'status_dari' => 'belum_selesai',
                        'catatan' => 'Mahasiswa mengirim balasan revisi.',
                        'diubah_oleh' => $mhs->user_id,
                    ]);
                }
                if ($sc['status_revisi'] === 'disetujui') {
                    RiwayatStatusRevisi::firstOrCreate([
                        'revisi_id' => $revisi->id,
                        'status_ke' => 'disetujui',
                    ], [
                        'status_dari' => 'sudah_diperbaiki',
                        'catatan' => 'Dosen menyetujui revisi.',
                        'diubah_oleh' => $p1->user_id,
                    ]);
                }

                if ($mhs->user_id) {
                    NotifikasiPengingat::firstOrCreate(
                        ['user_id' => $mhs->user_id, 'judul' => 'DEMO Catatan Revisi ' . $mhs->nim],
                        [
                            'skripsi_id' => $skripsi->id,
                            'revisi_id' => $revisi->id,
                            'jenis_pengingat' => 'umum',
                            'pesan' => 'Dosen pembimbing memberikan catatan revisi: ' . $sc['catatan'],
                            'channel' => 'sistem',
                            'status_terkirim' => 'terkirim',
                            'sent_at' => now()->subDay(),
                        ]
                    );
                }
            }

            if ($sc['balasan'] && $p1->user_id) {
                NotifikasiPengingat::firstOrCreate(
                    ['user_id' => $p1->user_id, 'judul' => 'DEMO Revisi Dibalas ' . $mhs->nim],
                    [
                        'skripsi_id' => $skripsi->id,
                        'jenis_pengingat' => 'umum',
                        'pesan' => $mhs->nama_mahasiswa . ': ' . $sc['balasan'],
                        'channel' => 'sistem',
                        'status_terkirim' => 'terkirim',
                        'sent_at' => now()->subHours(6),
                    ]
                );
            }

            if ($sc['status_revisi'] === 'disetujui' && $mhs->user_id) {
                NotifikasiPengingat::firstOrCreate(
                    ['user_id' => $mhs->user_id, 'judul' => 'DEMO Revisi Disetujui ' . $mhs->nim],
                    [
                        'skripsi_id' => $skripsi->id,
                        'jenis_pengingat' => 'umum',
                        'pesan' => 'Revisi tahap ' . $sc['tahap'] . ' dinyatakan selesai oleh dosen pembimbing.',
                        'channel' => 'sistem',
                        'status_terkirim' => 'terkirim',
                        'sent_at' => now()->subDays(2),
                    ]
                );

                if (! JadwalSidang::where('skripsi_id', $skripsi->id)->exists()) {
                    JadwalSidang::create([
                        'skripsi_id' => $skripsi->id,
                        'tanggal' => now()->addDays(7)->toDateString(),
                        'jam_mulai' => '09:00:00',
                        'jam_selesai' => '11:00:00',
                        'ruang_atau_tautan' => 'Ruang Sidang FPMIPA Lt. 3',
                        'status' => 'dijadwalkan',
                    ]);
                }
            }

            $logAksi = [
                'Draf skripsi dikirim mahasiswa' => $mhs->user_id,
                'Catatan revisi diberikan dosen' => $p1->user_id,
            ];
            if ($sc['balasan']) {
                $logAksi['Balasan revisi dikirim mahasiswa'] = $mhs->user_id;
            }
            if ($sc['status_revisi'] === 'disetujui') {
                $logAksi['Revisi disetujui dosen'] = $p1->user_id;
            }
            foreach ($logAksi as $aksi => $userId) {
                if (! $userId || LogAktivitasBimbingan::where('skripsi_id', $skripsi->id)->where('aksi', $aksi)->exists()) {
                    continue;
                }
                LogAktivitasBimbingan::create([
                    'skripsi_id' => $skripsi->id,
                    'user_id' => $userId,
                    'aksi' => $aksi,
                    'keterangan' => 'Data demo alur bimbingan.',
                ]);
            }

            if ($mhs->dosen_wali_id && ! CatatanPerwalian::where('mahasiswa_id', $mhs->id)->exists()) {
                CatatanPerwalian::create([
                    'mahasiswa_id' => $mhs->id,
                    'dosen_id' => $mhs->dosen_wali_id,
                    'catatan' => 'Mahasiswa aktif mengikuti bimbingan skripsi.',
                    'tanggal' => now()->subDays(10)->toDateString(),
                ]);
            }

            $mhs->update([
                'status_aktif_skripsi' => $sc['status_mhs'],
                'last_activity_at' => $sc['pasif'] ? now()->subDays(38) : now(),
            ]);
        }

        $dosenPertamaId = Dosen::where('nip', '199900000000000001')->value('id');
        $jadwal = $dosenPertamaId ? JadwalKetersediaanDosen::firstOrCreate(
            ['dosen_id' => $dosenPertamaId, 'hari' => 'Sabtu'],
            [
                'jam_mulai' => '09:00:00',
                'jam_selesai' => '12:00:00',
                'kuota_pertemuan' => 6,
                'metode' => 'hybrid',
                'lokasi_atau_tautan' => 'Ruang Dosen FPMIPA Lt. 2',
                'is_active' => true,
            ]
        ) : null;

        $skripsiDemo = SkripsiBimbingan::whereHas('mahasiswa', fn ($q) => $q->where('nim', '4000001'))->first();
        if ($jadwal && $skripsiDemo && ! BookingBimbingan::where('skripsi_id', $skripsiDemo->id)->exists()) {
            BookingBimbingan::create([
                'skripsi_id' => $skripsiDemo->id,
                'mahasiswa_id' => Mahasiswa::where('nim', '4000001')->value('id'),
                'dosen_id' => $jadwal->dosen_id,
                'jadwal_id' => $jadwal->id,
                'tanggal_bimbingan' => now()->next('Saturday')->toDateString(),
                'jam_rencana' => '09:30:00',
                'topik_bahasan' => 'Review draf Bab 3 dan jadwal pengumpulan data',
                'mode_pertemuan' => 'tatap_muka',
                'status_booking' => 'disetujui',
            ]);
        }

        if ($koordinator) {
            Pengumuman::firstOrCreate(
                ['judul' => 'Pengumuman Demo: Jadwal Monitoring Bimbingan'],
                [
                    'isi' => 'Seluruh mahasiswa diminta memperbarui laporan progres minimal sekali seminggu melalui menu Progres & Riwayat.',
                    'target_role' => 'semua',
                    'penulis_id' => $koordinator->id,
                    'tanggal' => now()->toDateString(),
                ]
            );
        }
    }
}
