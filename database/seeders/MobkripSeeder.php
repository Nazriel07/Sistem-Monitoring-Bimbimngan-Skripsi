<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MobkripSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');
        $now = now();

        // 1. Bidang Keahlian
        $bidangs = [
            ['nama_keahlian' => 'Sistem Informasi', 'deskripsi' => 'Pengembangan sistem informasi web, manajemen data, dan rekayasa perangkat lunak'],
            ['nama_keahlian' => 'Game Development', 'deskripsi' => 'Pengembangan gim pembelajaran interaktif dan gamifikasi'],
            ['nama_keahlian' => 'Multimedia Pembelajaran', 'deskripsi' => 'Media pembelajaran digital interaktif, AR/VR, dan animasi'],
            ['nama_keahlian' => 'AI / Data Science', 'deskripsi' => 'Machine learning, computer vision, data mining, dan NLP'],
        ];
        foreach ($bidangs as $b) {
            DB::table('bidang_keahlian')->updateOrInsert(
                ['nama_keahlian' => $b['nama_keahlian']],
                ['deskripsi' => $b['deskripsi'], 'updated_at' => $now]
            );
        }
        $bidangIds = DB::table('bidang_keahlian')->pluck('id', 'nama_keahlian');

        // 2. Tambah akun Dosen & Mahasiswa tambahan agar seluruh alur dashboard hidup
        $extraUsers = [
            [
                'nomor_induk' => '198609182012122001',
                'nama_lengkap' => 'Rina Marlina, S.T., M.T.',
                'email' => 'rina.marlina@upi.edu',
                'no_whatsapp' => '+62 813-4567-8899',
                'role' => 'dosen',
            ],
            [
                'nomor_induk' => '199004122018032001',
                'nama_lengkap' => 'Yuni Lestari, M.Kom.',
                'email' => 'yuni.lestari@upi.edu',
                'no_whatsapp' => '+62 812-7788-9900',
                'role' => 'dosen',
            ],
            [
                'nomor_induk' => '2103891',
                'nama_lengkap' => 'Nadia Putri Rahayu',
                'email' => 'nadia.putri@upi.edu',
                'no_whatsapp' => '+62 857-2233-4455',
                'role' => 'mahasiswa',
            ],
            [
                'nomor_induk' => '2005110',
                'nama_lengkap' => 'Dimas Kusuma',
                'email' => 'dimas.kusuma@upi.edu',
                'no_whatsapp' => '+62 812-3344-5566',
                'role' => 'mahasiswa',
            ],
            [
                'nomor_induk' => '2201944',
                'nama_lengkap' => 'Siti Aminah',
                'email' => 'siti.aminah@upi.edu',
                'no_whatsapp' => '+62 858-1122-9900',
                'role' => 'mahasiswa',
            ],
            [
                'nomor_induk' => '2204819',
                'nama_lengkap' => 'Fauzan Akbar',
                'email' => 'fauzan.akbar@upi.edu',
                'no_whatsapp' => '+62 858-9988-7766',
                'role' => 'mahasiswa',
            ],
            [
                'nomor_induk' => '2205104',
                'nama_lengkap' => 'Aulia Zahra',
                'email' => 'aulia.zahra@upi.edu',
                'no_whatsapp' => '+62 856-5544-3322',
                'role' => 'mahasiswa',
            ],
        ];

        foreach ($extraUsers as $u) {
            DB::table('users')->updateOrInsert(
                ['nomor_induk' => $u['nomor_induk']],
                [
                    'nama_lengkap' => $u['nama_lengkap'],
                    'email' => $u['email'],
                    'no_whatsapp' => $u['no_whatsapp'],
                    'password' => $password,
                    'role' => $u['role'],
                    'is_active' => 1,
                    'updated_at' => $now,
                ]
            );
        }

        // 3. Data Master Dosen tambahan
        $rinaUser = DB::table('users')->where('nomor_induk', '198609182012122001')->first();
        $yuniUser = DB::table('users')->where('nomor_induk', '199004122018032001')->first();

        DB::table('dosen')->updateOrInsert(
            ['nip' => '198609182012122001'],
            [
                'user_id' => $rinaUser->id,
                'nama_dosen' => 'Rina Marlina',
                'gelar_belakang' => 'S.T., M.T.',
                'is_kaprodi' => 0,
                'is_dosen_wali' => 1,
                'kuota_bimbingan_default' => 14,
                'updated_at' => $now,
            ]
        );
        DB::table('dosen')->updateOrInsert(
            ['nip' => '199004122018032001'],
            [
                'user_id' => $yuniUser->id,
                'nama_dosen' => 'Yuni Lestari',
                'gelar_belakang' => 'M.Kom.',
                'is_kaprodi' => 0,
                'is_dosen_wali' => 1,
                'kuota_bimbingan_default' => 14,
                'updated_at' => $now,
            ]
        );

        $dosen1 = DB::table('dosen')->where('nip', '198807152015042001')->first();
        $dosen2 = DB::table('dosen')->where('nip', '197911202006041003')->first();
        $dosen3 = DB::table('dosen')->where('nip', '198609182012122001')->first();
        $dosen4 = DB::table('dosen')->where('nip', '199004122018032001')->first();
        $koorUser = DB::table('users')->where('role', 'koordinator_skripsi')->first();

        // Sync keahlian dosen baru & beban tahunan
        DB::table('dosen_keahlian')->insertOrIgnore([
            ['dosen_id' => $dosen3->id, 'bidang_keahlian_id' => $bidangIds['AI / Data Science']],
            ['dosen_id' => $dosen3->id, 'bidang_keahlian_id' => $bidangIds['Sistem Informasi']],
            ['dosen_id' => $dosen4->id, 'bidang_keahlian_id' => $bidangIds['Multimedia Pembelajaran']],
            ['dosen_id' => $dosen4->id, 'bidang_keahlian_id' => $bidangIds['Game Development']],
        ]);

        foreach ([$dosen3->id => 1, $dosen4->id => 2] as $dId => $sisaLama) {
            DB::table('beban_bimbingan_tahunan')->updateOrInsert(
                ['dosen_id' => $dId, 'tahun_akademik' => '2026/2027'],
                ['kuota_maksimal' => 14, 'sisa_angkatan_lama' => $sisaLama, 'updated_at' => $now]
            );
        }

        // Jadwal rutin dosen tambahan
        if (!DB::table('jadwal_ketersediaan_dosen')->where('dosen_id', $dosen3->id)->exists()) {
            DB::table('jadwal_ketersediaan_dosen')->insert([
                'dosen_id' => $dosen3->id,
                'hari' => 'Selasa',
                'jam_mulai' => '10:00:00',
                'jam_selesai' => '12:00:00',
                'kuota_pertemuan' => 5,
                'metode' => 'hybrid',
                'lokasi_atau_tautan' => 'Lab RPL FPMIPA / Google Meet',
                'is_active' => 1,
            ]);
        }
        if (!DB::table('jadwal_ketersediaan_dosen')->where('dosen_id', $dosen4->id)->exists()) {
            DB::table('jadwal_ketersediaan_dosen')->insert([
                'dosen_id' => $dosen4->id,
                'hari' => 'Kamis',
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '15:00:00',
                'kuota_pertemuan' => 4,
                'metode' => 'luring',
                'lokasi_atau_tautan' => 'Ruang Dosen Gedung A Lt. 2',
                'is_active' => 1,
            ]);
        }

        // 4. Data Master Mahasiswa tambahan
        $mhsSeeds = [
            ['nim' => '2103891', 'nama' => 'Nadia Putri Rahayu', 'angkatan' => 2021, 'prodi' => 'Pendidikan Ilmu Komputer', 'wali' => $dosen1->id, 'status' => 'bimbingan', 'last' => $now->copy()->subDays(2)],
            ['nim' => '2005110', 'nama' => 'Dimas Kusuma', 'angkatan' => 2020, 'prodi' => 'Pendidikan Ilmu Komputer', 'wali' => $dosen2->id, 'status' => 'bimbingan', 'last' => $now->copy()->subDays(38)],
            ['nim' => '2201944', 'nama' => 'Siti Aminah', 'angkatan' => 2022, 'prodi' => 'Ilmu Komputer', 'wali' => $dosen2->id, 'status' => 'pra_sidang', 'last' => $now->copy()->subDays(1)],
            ['nim' => '2204819', 'nama' => 'Fauzan Akbar', 'angkatan' => 2022, 'prodi' => 'Ilmu Komputer', 'wali' => $dosen3->id, 'status' => 'pengajuan_judul', 'last' => $now->copy()->subDays(1)],
            ['nim' => '2205104', 'nama' => 'Aulia Zahra', 'angkatan' => 2022, 'prodi' => 'Pendidikan Ilmu Komputer', 'wali' => $dosen4->id, 'status' => 'pengajuan_judul', 'last' => $now],
        ];

        foreach ($mhsSeeds as $m) {
            $u = DB::table('users')->where('nomor_induk', $m['nim'])->first();
            DB::table('mahasiswa')->updateOrInsert(
                ['nim' => $m['nim']],
                [
                    'user_id' => $u->id,
                    'nama_mahasiswa' => $m['nama'],
                    'angkatan' => $m['angkatan'],
                    'prodi' => $m['prodi'],
                    'dosen_wali_id' => $m['wali'],
                    'status_aktif_skripsi' => $m['status'],
                    'last_activity_at' => $m['last'],
                    'updated_at' => $now,
                ]
            );
        }

        // 5. Pengajuan Judul Menunggu Koordinator (Fauzan & Aulia)
        $mFauzan = DB::table('mahasiswa')->where('nim', '2204819')->first();
        $mAulia = DB::table('mahasiswa')->where('nim', '2205104')->first();

        if (!DB::table('pengajuan_judul')->where('mahasiswa_id', $mFauzan->id)->exists()) {
            DB::table('pengajuan_judul')->insert([
                'mahasiswa_id' => $mFauzan->id,
                'judul_skripsi' => 'Deteksi Kantuk Pengemudi Berbasis Computer Vision Real-Time',
                'bidang_keahlian_id' => $bidangIds['AI / Data Science'],
                'preferensi_pembimbing_1_id' => $dosen3->id,
                'preferensi_pembimbing_2_id' => $dosen1->id,
                'file_surat_rekomendasi' => 'rekom_fauzan.pdf',
                'ringkasan_masalah' => 'Mendeteksi eye aspect ratio dan kantuk pengemudi secara real-time menggunakan CNN ringan.',
                'status_verifikasi' => 'menunggu',
                'tanggal_pengajuan' => $now->copy()->subDays(1),
            ]);
        }

        if (!DB::table('pengajuan_judul')->where('mahasiswa_id', $mAulia->id)->exists()) {
            DB::table('pengajuan_judul')->insert([
                'mahasiswa_id' => $mAulia->id,
                'judul_skripsi' => 'Pengembangan Media Pembelajaran Interaktif 3D AR Mata Pelajaran Biologi',
                'bidang_keahlian_id' => $bidangIds['Multimedia Pembelajaran'],
                'preferensi_pembimbing_1_id' => $dosen4->id,
                'preferensi_pembimbing_2_id' => $dosen1->id,
                'file_surat_rekomendasi' => 'rekom_aulia.pdf',
                'ringkasan_masalah' => 'Visualisasi organ tubuh manusia berbasis Augmented Reality untuk siswa SMA.',
                'status_verifikasi' => 'menunggu',
                'tanggal_pengajuan' => $now,
            ]);
        }

        // 6. Skripsi Bimbingan & Revisi untuk Nadia (Hari H), Dimas (Pasif 38 hari), Siti (Pra-Sidang)
        $mNadia = DB::table('mahasiswa')->where('nim', '2103891')->first();
        $mDimas = DB::table('mahasiswa')->where('nim', '2005110')->first();
        $mSiti = DB::table('mahasiswa')->where('nim', '2201944')->first();

        if (!DB::table('skripsi_bimbingan')->where('mahasiswa_id', $mNadia->id)->exists()) {
            $nadiaSkripsiId = DB::table('skripsi_bimbingan')->insertGetId([
                'mahasiswa_id' => $mNadia->id,
                'judul_final' => 'Analisis Sentimen Kebijakan Pendidikan Menggunakan IndoBERT',
                'bidang_keahlian_id' => $bidangIds['AI / Data Science'],
                'pembimbing_1_id' => $dosen1->id,
                'pembimbing_2_id' => $dosen3->id,
                'nomor_sk' => 'SK/FPMIPA/2026/002',
                'tanggal_sk' => '2026-10-15',
                'tahun_akademik' => '2026/2027',
                'tahap_saat_ini' => 'Bab 2',
                'status_skripsi' => 'aktif',
                'ditetapkan_oleh' => $koorUser?->id,
            ]);
            DB::table('progres_skripsi')->insert([
                'skripsi_id' => $nadiaSkripsiId,
                'mahasiswa_id' => $mNadia->id,
                'tahapan_bab' => 'Bab 2',
                'tautan_google_docs' => 'https://docs.google.com/document/d/draf-nadia-2103891/edit',
                'aktivitas_terkini' => 'Revisi literatur penelitian terdahulu SINTA 2',
                'tanggal_lapor' => $now->copy()->subDays(2),
            ]);
            DB::table('catatan_bimbingan_revisi')->insert([
                'skripsi_id' => $nadiaSkripsiId,
                'dosen_id' => $dosen1->id,
                'tanggal_bimbingan' => $now->copy()->subDays(5)->toDateString(),
                'tahap_terkait' => 'Bab 2',
                'ringkasan_catatan' => 'Tambahkan matriks perbandingan 5 jurnal IndoBERT 2022–2025.',
                'tenggat_revisi' => $now->toDateString(),
                'status_revisi' => 'belum_selesai',
            ]);
        }

        if (!DB::table('skripsi_bimbingan')->where('mahasiswa_id', $mDimas->id)->exists()) {
            $dimasSkripsiId = DB::table('skripsi_bimbingan')->insertGetId([
                'mahasiswa_id' => $mDimas->id,
                'judul_final' => 'Rancang Bangun E-Learning Gamifikasi untuk Pemrograman Dasar',
                'bidang_keahlian_id' => $bidangIds['Game Development'],
                'pembimbing_1_id' => $dosen1->id,
                'pembimbing_2_id' => $dosen4->id,
                'nomor_sk' => 'SK/FPMIPA/2025/089',
                'tanggal_sk' => '2025-11-10',
                'tahun_akademik' => '2026/2027',
                'tahap_saat_ini' => 'Bab 4',
                'status_skripsi' => 'aktif',
                'ditetapkan_oleh' => $koorUser?->id,
            ]);
            DB::table('progres_skripsi')->insert([
                'skripsi_id' => $dimasSkripsiId,
                'mahasiswa_id' => $mDimas->id,
                'tahapan_bab' => 'Bab 4',
                'tautan_google_docs' => 'https://docs.google.com/document/d/draf-dimas-2005110/edit',
                'aktivitas_terkini' => 'Belum ada unggahan bimbingan sejak 38 hari lalu',
                'tanggal_lapor' => $now->copy()->subDays(38),
            ]);
        }

        if (!DB::table('skripsi_bimbingan')->where('mahasiswa_id', $mSiti->id)->exists()) {
            $sitiSkripsiId = DB::table('skripsi_bimbingan')->insertGetId([
                'mahasiswa_id' => $mSiti->id,
                'judul_final' => 'Sistem Rekomendasi Pemilihan Topik Skripsi Berbasis Cosine Similarity',
                'bidang_keahlian_id' => $bidangIds['Sistem Informasi'],
                'pembimbing_1_id' => $dosen1->id,
                'pembimbing_2_id' => $dosen2->id,
                'nomor_sk' => 'SK/FPMIPA/2026/003',
                'tanggal_sk' => '2026-09-20',
                'tahun_akademik' => '2026/2027',
                'tahap_saat_ini' => 'Pra-Sidang',
                'status_skripsi' => 'aktif',
                'ditetapkan_oleh' => $koorUser?->id,
            ]);
            DB::table('progres_skripsi')->insert([
                'skripsi_id' => $sitiSkripsiId,
                'mahasiswa_id' => $mSiti->id,
                'tahapan_bab' => 'Pra-Sidang',
                'tautan_google_docs' => 'https://docs.google.com/document/d/draf-siti-2201944/edit',
                'aktivitas_terkini' => 'Finalisasi abstrak & cek plagiarisme',
                'tanggal_lapor' => $now->copy()->subDays(1),
            ]);
            DB::table('catatan_bimbingan_revisi')->insert([
                'skripsi_id' => $sitiSkripsiId,
                'dosen_id' => $dosen1->id,
                'tanggal_bimbingan' => $now->copy()->subDays(3)->toDateString(),
                'tahap_terkait' => 'Pra-Sidang',
                'ringkasan_catatan' => 'Seluruh bab disetujui, siap mendaftar pra-sidang.',
                'tenggat_revisi' => $now->copy()->addDays(7)->toDateString(),
                'status_revisi' => 'disetujui',
                'tanggal_selesai' => $now->copy()->subDays(1),
            ]);
        }
    }
}
