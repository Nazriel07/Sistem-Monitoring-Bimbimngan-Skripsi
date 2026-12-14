-- ============================================================================
-- BASIS DATA: Sistem Informasi Monitoring Bimbingan Skripsi (MOBKRIP)
-- Disusun berdasarkan:
--   1. Dokumen Analisis Kebutuhan & Transkrip Wawancara
--      (Sistem Monitoring Bimbingan Skripsi - Ruang Lingkup Terpisah dari Validasi Ahli)
--   2. Proposal Tugas Besar Pemrograman Internet (2510755 - Muhamad Nazriel Purkon)
-- Target DBMS : MySQL 8.0+ / MariaDB 10.4+ (Laragon / phpMyAdmin)
-- Charset     : utf8mb4_unicode_ci
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `mobkrip`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `mobkrip`;

SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- Hapus view & tabel jika sudah ada (untuk re-import bersih)
-- ----------------------------------------------------------------------------
DROP VIEW IF EXISTS `v_pengingat_tenggat_revisi`;
DROP VIEW IF EXISTS `v_beban_bimbingan_dosen`;
DROP VIEW IF EXISTS `v_monitoring_ketidakaktifan`;

DROP TABLE IF EXISTS `catatan_perwalian`;
DROP TABLE IF EXISTS `pengumuman`;
DROP TABLE IF EXISTS `dokumen_skripsi`;
DROP TABLE IF EXISTS `jadwal_sidang`;
DROP TABLE IF EXISTS `riwayat_status_revisi`;
DROP TABLE IF EXISTS `lampiran_draf`;
DROP TABLE IF EXISTS `log_aktivitas_bimbingan`;
DROP TABLE IF EXISTS `notifikasi_pengingat`;
DROP TABLE IF EXISTS `catatan_bimbingan_revisi`;
DROP TABLE IF EXISTS `progres_skripsi`;
DROP TABLE IF EXISTS `booking_bimbingan`;
DROP TABLE IF EXISTS `jadwal_ketersediaan_dosen`;
DROP TABLE IF EXISTS `skripsi_bimbingan`;
DROP TABLE IF EXISTS `pengajuan_judul`;
DROP TABLE IF EXISTS `mahasiswa`;
DROP TABLE IF EXISTS `beban_bimbingan_tahunan`;
DROP TABLE IF EXISTS `dosen_keahlian`;
DROP TABLE IF EXISTS `dosen`;
DROP TABLE IF EXISTS `bidang_keahlian`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- 1. TABEL USERS (Autentikasi Terintegrasi NIP / NIM & Hak Akses)
--    - Login menggunakan NIP (Admin/TU, Koordinator Skripsi, Dosen) atau NIM (Mahasiswa)
--    - Tanpa fitur pendaftaran mandiri; data awal diinput Admin/TU
--    - Mendukung fitur Edit Profile (email, no_whatsapp, foto_profil)
-- ============================================================================
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nomor_induk` VARCHAR(30) NOT NULL COMMENT 'NIP untuk dosen/staf atau NIM untuk mahasiswa',
  `nama_lengkap` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NULL DEFAULT NULL,
  `no_whatsapp` VARCHAR(25) NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'koordinator_skripsi', 'dosen', 'mahasiswa') NOT NULL,
  `foto_profil` VARCHAR(255) NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_nomor_induk` (`nomor_induk`),
  UNIQUE KEY `uk_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 2. TABEL BIDANG KEAHLIAN (Master Data Topik / Keahlian Dosen)
--    Contoh: Game, Sistem Informasi, Multimedia Pembelajaran, Data Mining, dll.
-- ============================================================================
CREATE TABLE `bidang_keahlian` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_keahlian` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_bidang_keahlian_nama` (`nama_keahlian`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. TABEL DOSEN (Data Master Dosen + Jabatan Akademik/Struktural)
--    Mencakup peran Dosen Pembimbing, Dosen Wali (PA), dan Kaprodi
-- ============================================================================
CREATE TABLE `dosen` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `nip` VARCHAR(30) NOT NULL,
  `nama_dosen` VARCHAR(150) NOT NULL,
  `gelar_depan` VARCHAR(30) NULL DEFAULT NULL,
  `gelar_belakang` VARCHAR(50) NULL DEFAULT NULL,
  `is_kaprodi` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 jika menjabat sebagai Kaprodi',
  `is_dosen_wali` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 jika dapat menjadi Pembimbing Akademik',
  `kuota_bimbingan_default` INT UNSIGNED NOT NULL DEFAULT 10 COMMENT 'Batas ideal mahasiswa bimbingan per tahun',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_dosen_user_id` (`user_id`),
  UNIQUE KEY `uk_dosen_nip` (`nip`),
  CONSTRAINT `fk_dosen_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. TABEL DOSEN_KEAHLIAN (Relasi Many-to-Many Dosen & Bidang Keahlian)
--    Dosen dapat memperbarui bidang keahlian pada fitur Edit Profile
-- ============================================================================
CREATE TABLE `dosen_keahlian` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `dosen_id` BIGINT UNSIGNED NOT NULL,
  `bidang_keahlian_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_dosen_keahlian` (`dosen_id`, `bidang_keahlian_id`),
  CONSTRAINT `fk_dk_dosen` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_dk_keahlian` FOREIGN KEY (`bidang_keahlian_id`) REFERENCES `bidang_keahlian` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 5. TABEL BEBAN BIMBINGAN TAHUNAN
--    Memantau proporsi beban bimbingan per tahun agar merata dengan
--    memperhitungkan kuota baru + sisa mahasiswa angkatan lama yang belum lulus
-- ============================================================================
CREATE TABLE `beban_bimbingan_tahunan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `dosen_id` BIGINT UNSIGNED NOT NULL,
  `tahun_akademik` VARCHAR(9) NOT NULL COMMENT 'Format: 2026/2027',
  `kuota_maksimal` INT UNSIGNED NOT NULL DEFAULT 10,
  `sisa_angkatan_lama` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Jumlah mahasiswa bimbingan angkatan lama yg belum lulus',
  `catatan` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_beban_dosen_tahun` (`dosen_id`, `tahun_akademik`),
  CONSTRAINT `fk_beban_dosen` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 6. TABEL MAHASISWA (Data Master Mahasiswa & Dosen Wali / PA)
-- ============================================================================
CREATE TABLE `mahasiswa` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `nim` VARCHAR(20) NOT NULL,
  `nama_mahasiswa` VARCHAR(150) NOT NULL,
  `angkatan` YEAR NOT NULL,
  `dosen_wali_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Pembimbing Akademik (Dosen Wali)',
  `status_aktif_skripsi` ENUM(
    'belum_mengajukan',
    'pengajuan_judul',
    'bimbingan',
    'pra_sidang',
    'sidang',
    'lulus',
    'nonaktif'
  ) NOT NULL DEFAULT 'belum_mengajukan',
  `last_activity_at` DATETIME NULL DEFAULT NULL COMMENT 'Waktu progres/bimbingan terakhir untuk deteksi pasif >1 bulan',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_mahasiswa_user_id` (`user_id`),
  UNIQUE KEY `uk_mahasiswa_nim` (`nim`),
  KEY `idx_mahasiswa_angkatan` (`angkatan`),
  KEY `idx_mahasiswa_status` (`status_aktif_skripsi`),
  CONSTRAINT `fk_mahasiswa_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_mahasiswa_dosen_wali` FOREIGN KEY (`dosen_wali_id`) REFERENCES `dosen` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 7. TABEL PENGAJUAN JUDUL (Halaman 1 Mahasiswa: Pengajuan Judul & Preferensi)
--    Mahasiswa mengajukan judul, topik/keahlian, preferensi pembimbing, dan
--    opsional surat rekomendasi penelitian dosen. Diverifikasi Koordinator Skripsi.
-- ============================================================================
CREATE TABLE `pengajuan_judul` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `judul_skripsi` VARCHAR(255) NOT NULL,
  `bidang_keahlian_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Topik / bidang keahlian yang dipilih',
  `preferensi_pembimbing_1_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `preferensi_pembimbing_2_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `file_surat_rekomendasi` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Lampiran surat rekomendasi jika sudah diskusi/ikut riset dosen',
  `ringkasan_masalah` TEXT NULL DEFAULT NULL,
  `status_verifikasi` ENUM('menunggu', 'revisi_judul', 'disetujui', 'ditolak') NOT NULL DEFAULT 'menunggu',
  `diverifikasi_oleh` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'User ID Koordinator Skripsi',
  `catatan_koordinator` TEXT NULL DEFAULT NULL,
  `tanggal_pengajuan` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `tanggal_verifikasi` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pj_mahasiswa` (`mahasiswa_id`),
  KEY `idx_pj_status` (`status_verifikasi`),
  CONSTRAINT `fk_pj_mahasiswa` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_pj_keahlian` FOREIGN KEY (`bidang_keahlian_id`) REFERENCES `bidang_keahlian` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_pj_pref1` FOREIGN KEY (`preferensi_pembimbing_1_id`) REFERENCES `dosen` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_pj_pref2` FOREIGN KEY (`preferensi_pembimbing_2_id`) REFERENCES `dosen` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_pj_verifikator` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 8. TABEL SKRIPSI_BIMBINGAN (Penetapan Resmi Dosen Pembimbing & Surat SK)
--    Dibuat setelah pengajuan judul disetujui Koordinator Skripsi.
--    Menampilkan langsung nama Pembimbing 1 & 2 beserta Nomor & File Surat SK.
-- ============================================================================
CREATE TABLE `skripsi_bimbingan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `pengajuan_judul_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `judul_final` VARCHAR(255) NOT NULL,
  `bidang_keahlian_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `pembimbing_1_id` BIGINT UNSIGNED NOT NULL COMMENT 'Dosen Pembimbing Utama',
  `pembimbing_2_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Dosen Pembimbing Pendamping',
  `nomor_sk` VARCHAR(100) NULL DEFAULT NULL,
  `file_sk` VARCHAR(255) NULL DEFAULT NULL,
  `tanggal_sk` DATE NULL DEFAULT NULL,
  `tahun_akademik` VARCHAR(9) NOT NULL COMMENT 'Format: 2026/2027',
  `tahap_saat_ini` ENUM('Bab 1', 'Bab 2', 'Bab 3', 'Bab 4', 'Bab 5', 'Pra-Sidang', 'Sidang', 'Selesai') NOT NULL DEFAULT 'Bab 1',
  `status_skripsi` ENUM('aktif', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'aktif',
  `ditetapkan_oleh` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'User ID Koordinator Skripsi / Admin',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_skripsi_pengajuan` (`pengajuan_judul_id`),
  KEY `idx_skripsi_mhs` (`mahasiswa_id`),
  KEY `idx_skripsi_p1` (`pembimbing_1_id`),
  KEY `idx_skripsi_p2` (`pembimbing_2_id`),
  KEY `idx_skripsi_tahun` (`tahun_akademik`),
  CONSTRAINT `fk_skripsi_mhs` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_skripsi_pengajuan` FOREIGN KEY (`pengajuan_judul_id`) REFERENCES `pengajuan_judul` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_skripsi_keahlian` FOREIGN KEY (`bidang_keahlian_id`) REFERENCES `bidang_keahlian` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_skripsi_p1` FOREIGN KEY (`pembimbing_1_id`) REFERENCES `dosen` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_skripsi_p2` FOREIGN KEY (`pembimbing_2_id`) REFERENCES `dosen` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_skripsi_penetap` FOREIGN KEY (`ditetapkan_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 9. TABEL JADWAL KETERSEDIAAN DOSEN
--    Dosen menetapkan hari ketersediaan bimbingan (misal: setiap hari Sabtu),
--    jam mulai-selesai, kuota pertemuan, dan lokasi/tautan
-- ============================================================================
CREATE TABLE `jadwal_ketersediaan_dosen` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `dosen_id` BIGINT UNSIGNED NOT NULL,
  `hari` ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu') NOT NULL,
  `jam_mulai` TIME NOT NULL,
  `jam_selesai` TIME NOT NULL,
  `kuota_pertemuan` INT UNSIGNED NOT NULL DEFAULT 5 COMMENT 'Maksimal mahasiswa per hari/sesi',
  `metode` ENUM('luring', 'daring', 'hybrid') NOT NULL DEFAULT 'luring',
  `lokasi_atau_tautan` VARCHAR(255) NOT NULL COMMENT 'Ruang dosen / lab atau link Zoom/GMeet',
  `keterangan` VARCHAR(255) NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_jadwal_dosen_hari` (`dosen_id`, `hari`, `is_active`),
  CONSTRAINT `fk_jadwal_dosen` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 10. TABEL BOOKING BIMBINGAN (Halaman 2 Mahasiswa: Jadwal & Booking)
--     Mahasiswa memilih jadwal dosen yang tersedia untuk sesi pertemuan
-- ============================================================================
CREATE TABLE `booking_bimbingan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `skripsi_id` BIGINT UNSIGNED NOT NULL,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `dosen_id` BIGINT UNSIGNED NOT NULL,
  `jadwal_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `tanggal_bimbingan` DATE NOT NULL,
  `jam_rencana` TIME NULL DEFAULT NULL,
  `topik_bahasan` VARCHAR(255) NOT NULL,
  `status_booking` ENUM('menunggu', 'disetujui', 'ditolak', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'menunggu',
  `catatan_dosen` TEXT NULL DEFAULT NULL COMMENT 'Alasan penolakan atau instruksi pertemuan',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_booking_skripsi` (`skripsi_id`),
  KEY `idx_booking_mhs_tgl` (`mahasiswa_id`, `tanggal_bimbingan`),
  KEY `idx_booking_dosen_tgl` (`dosen_id`, `tanggal_bimbingan`),
  KEY `idx_booking_status` (`status_booking`),
  CONSTRAINT `fk_booking_skripsi` FOREIGN KEY (`skripsi_id`) REFERENCES `skripsi_bimbingan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_booking_mhs` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_booking_dosen` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_booking_jadwal` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal_ketersediaan_dosen` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 11. TABEL PROGRES SKRIPSI (Halaman 3 Mahasiswa: Unggah Draf & Log Aktivitas)
--     Disarankan tautan Google Docs agar dosen bisa komentar langsung,
--     didukung unggah file draf, log aktivitas terkini (mis. penelitian sekolah)
-- ============================================================================
CREATE TABLE `progres_skripsi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `skripsi_id` BIGINT UNSIGNED NOT NULL,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `booking_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Opsional jika terkait sesi booking tertentu',
  `tahapan_bab` ENUM('Bab 1', 'Bab 2', 'Bab 3', 'Bab 4', 'Bab 5', 'Pra-Sidang', 'Lainnya') NOT NULL,
  `tautan_google_docs` VARCHAR(500) NULL DEFAULT NULL COMMENT 'Tautan Google Docs untuk komentar langsung dosen',
  `file_draf_skripsi` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Path file PDF/DOCX draf skripsi',
  `aktivitas_terkini` VARCHAR(255) NOT NULL COMMENT 'Contoh: Penelitian lapangan di SMPN X / Revisi Bab 3',
  `catatan_mahasiswa` TEXT NULL DEFAULT NULL,
  `tanggal_lapor` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_progres_skripsi` (`skripsi_id`),
  KEY `idx_progres_mhs_tgl` (`mahasiswa_id`, `tanggal_lapor`),
  CONSTRAINT `fk_progres_skripsi` FOREIGN KEY (`skripsi_id`) REFERENCES `skripsi_bimbingan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_progres_mhs` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_progres_booking` FOREIGN KEY (`booking_id`) REFERENCES `booking_bimbingan` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 12. TABEL CATATAN BIMBINGAN & REVISI (Riwayat Resmi & Tenggat Revisi)
--     Menyimpan catatan revisi dosen, file koreksi, dan tenggat revisi
--     sebagai dasar pengiriman pengingat otomatis H-1 dan Hari H
-- ============================================================================
CREATE TABLE `catatan_bimbingan_revisi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `skripsi_id` BIGINT UNSIGNED NOT NULL,
  `booking_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `progres_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `dosen_id` BIGINT UNSIGNED NOT NULL,
  `tanggal_bimbingan` DATE NOT NULL,
  `tahap_terkait` ENUM('Bab 1', 'Bab 2', 'Bab 3', 'Bab 4', 'Bab 5', 'Pra-Sidang', 'Umum') NOT NULL DEFAULT 'Umum',
  `ringkasan_catatan` TEXT NOT NULL COMMENT 'Poin-poin revisi resmi dari dosen pembimbing',
  `file_koreksi` VARCHAR(255) NULL DEFAULT NULL COMMENT 'File coretan/koreksi dari dosen',
  `tenggat_revisi` DATE NULL DEFAULT NULL COMMENT 'Target penyelesaian revisi (dasar pengingat H-1 & Hari H)',
  `status_revisi` ENUM('belum_selesai', 'sudah_diperbaiki', 'disetujui') NOT NULL DEFAULT 'belum_selesai',
  `tanggal_selesai` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_revisi_skripsi` (`skripsi_id`),
  KEY `idx_revisi_tenggat_status` (`tenggat_revisi`, `status_revisi`),
  CONSTRAINT `fk_revisi_skripsi` FOREIGN KEY (`skripsi_id`) REFERENCES `skripsi_bimbingan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_revisi_booking` FOREIGN KEY (`booking_id`) REFERENCES `booking_bimbingan` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_revisi_progres` FOREIGN KEY (`progres_id`) REFERENCES `progres_skripsi` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_revisi_dosen` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 13. TABEL NOTIFIKASI & PENGINGAT
--     Mencakup pengingat H-1 revisi, Hari H revisi, jadwal bimbingan,
--     serta peringatan mahasiswa pasif > 1 bulan
-- ============================================================================
CREATE TABLE `notifikasi_pengingat` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT 'Penerima notifikasi (mahasiswa atau dosen)',
  `skripsi_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `revisi_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `booking_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `jenis_pengingat` ENUM(
    'h_min_1_revisi',
    'hari_h_revisi',
    'jadwal_bimbingan',
    'peringatan_pasif_1_bulan',
    'verifikasi_judul',
    'umum'
  ) NOT NULL,
  `judul` VARCHAR(150) NOT NULL,
  `pesan` TEXT NOT NULL,
  `channel` ENUM('sistem', 'whatsapp', 'email') NOT NULL DEFAULT 'sistem',
  `status_terkirim` ENUM('pending', 'terkirim', 'gagal') NOT NULL DEFAULT 'pending',
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `scheduled_at` DATETIME NULL DEFAULT NULL,
  `sent_at` DATETIME NULL DEFAULT NULL,
  `read_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notif_user_read` (`user_id`, `is_read`),
  KEY `idx_notif_jenis_status` (`jenis_pengingat`, `status_terkirim`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_notif_skripsi` FOREIGN KEY (`skripsi_id`) REFERENCES `skripsi_bimbingan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_notif_revisi` FOREIGN KEY (`revisi_id`) REFERENCES `catatan_bimbingan_revisi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_notif_booking` FOREIGN KEY (`booking_id`) REFERENCES `booking_bimbingan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 14-20. TABEL PENDUKUNG (melengkapi menjadi 20 tabel aplikasi)
-- ============================================================================
CREATE TABLE `log_aktivitas_bimbingan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `skripsi_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `aksi` VARCHAR(100) NOT NULL,
  `keterangan` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_log_skripsi` FOREIGN KEY (`skripsi_id`) REFERENCES `skripsi_bimbingan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `lampiran_draf` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `progres_id` BIGINT UNSIGNED NOT NULL,
  `nama_file` VARCHAR(255) NOT NULL,
  `path` VARCHAR(255) NOT NULL,
  `ukuran_kb` INT UNSIGNED NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_lampiran_progres` FOREIGN KEY (`progres_id`) REFERENCES `progres_skripsi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `riwayat_status_revisi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `revisi_id` BIGINT UNSIGNED NOT NULL,
  `status_dari` VARCHAR(40) NULL DEFAULT NULL,
  `status_ke` VARCHAR(40) NOT NULL,
  `catatan` TEXT NULL DEFAULT NULL,
  `diubah_oleh` BIGINT UNSIGNED NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_riwayat_revisi` FOREIGN KEY (`revisi_id`) REFERENCES `catatan_bimbingan_revisi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_riwayat_user` FOREIGN KEY (`diubah_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jadwal_sidang` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `skripsi_id` BIGINT UNSIGNED NOT NULL,
  `tanggal` DATE NOT NULL,
  `jam_mulai` TIME NOT NULL,
  `jam_selesai` TIME NULL DEFAULT NULL,
  `ruang_atau_tautan` VARCHAR(255) NOT NULL,
  `status` ENUM('dijadwalkan', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'dijadwalkan',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_sidang_skripsi` FOREIGN KEY (`skripsi_id`) REFERENCES `skripsi_bimbingan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `dokumen_skripsi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `skripsi_id` BIGINT UNSIGNED NOT NULL,
  `jenis` ENUM('draf', 'final', 'turnitin', 'sk') NOT NULL,
  `path` VARCHAR(255) NOT NULL,
  `versi` INT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_dokumen_skripsi` FOREIGN KEY (`skripsi_id`) REFERENCES `skripsi_bimbingan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pengumuman` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(200) NOT NULL,
  `isi` TEXT NOT NULL,
  `target_role` ENUM('semua', 'mahasiswa', 'dosen', 'koordinator', 'kaprodi', 'admin') NOT NULL DEFAULT 'semua',
  `penulis_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `tanggal` DATE NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_pengumuman_penulis` FOREIGN KEY (`penulis_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `catatan_perwalian` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `dosen_id` BIGINT UNSIGNED NOT NULL,
  `catatan` TEXT NOT NULL,
  `tanggal` DATE NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_perwalian_mhs` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_perwalian_dosen` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- VIEWS UNTUK DASHBOARD MONITORING & PENGINGAT OTOMATIS
-- ============================================================================

-- View 1: Dashboard Monitoring Ketidakaktifan Mahasiswa (> 30 hari tanpa kabar/progres)
CREATE OR REPLACE VIEW `v_monitoring_ketidakaktifan` AS
SELECT
  m.id AS mahasiswa_id,
  m.nim,
  m.nama_mahasiswa,
  m.angkatan,
  m.status_aktif_skripsi,
  sb.id AS skripsi_id,
  sb.judul_final,
  sb.tahap_saat_ini,
  d1.id AS pembimbing_1_id,
  d1.nama_dosen AS nama_pembimbing_1,
  d2.id AS pembimbing_2_id,
  d2.nama_dosen AS nama_pembimbing_2,
  dw.id AS dosen_wali_id,
  dw.nama_dosen AS nama_dosen_wali,
  COALESCE(MAX(p.tanggal_lapor), m.last_activity_at, sb.created_at) AS aktivitas_terakhir,
  DATEDIFF(CURDATE(), DATE(COALESCE(MAX(p.tanggal_lapor), m.last_activity_at, sb.created_at))) AS hari_tidak_aktif,
  CASE
    WHEN DATEDIFF(CURDATE(), DATE(COALESCE(MAX(p.tanggal_lapor), m.last_activity_at, sb.created_at))) > 30
     AND m.status_aktif_skripsi IN ('bimbingan', 'pra_sidang')
    THEN 1
    ELSE 0
  END AS is_pasif_lebih_sebulan
FROM mahasiswa m
LEFT JOIN skripsi_bimbingan sb ON sb.mahasiswa_id = m.id AND sb.status_skripsi = 'aktif'
LEFT JOIN dosen d1 ON d1.id = sb.pembimbing_1_id
LEFT JOIN dosen d2 ON d2.id = sb.pembimbing_2_id
LEFT JOIN dosen dw ON dw.id = m.dosen_wali_id
LEFT JOIN progres_skripsi p ON p.skripsi_id = sb.id
GROUP BY
  m.id, m.nim, m.nama_mahasiswa, m.angkatan, m.status_aktif_skripsi,
  sb.id, sb.judul_final, sb.tahap_saat_ini,
  d1.id, d1.nama_dosen, d2.id, d2.nama_dosen, dw.id, dw.nama_dosen,
  m.last_activity_at, sb.created_at;

-- View 2: Proporsi Beban Bimbingan Dosen per Tahun (untuk Koordinator Skripsi)
CREATE OR REPLACE VIEW `v_beban_bimbingan_dosen` AS
SELECT
  d.id AS dosen_id,
  d.nip,
  d.nama_dosen,
  d.kuota_bimbingan_default,
  COUNT(DISTINCT CASE WHEN sb.pembimbing_1_id = d.id AND sb.status_skripsi = 'aktif' THEN sb.id END) AS total_pembimbing_1_aktif,
  COUNT(DISTINCT CASE WHEN sb.pembimbing_2_id = d.id AND sb.status_skripsi = 'aktif' THEN sb.id END) AS total_pembimbing_2_aktif,
  COUNT(DISTINCT CASE WHEN (sb.pembimbing_1_id = d.id OR sb.pembimbing_2_id = d.id) AND sb.status_skripsi = 'aktif' THEN sb.id END) AS total_bimbingan_aktif,
  COUNT(DISTINCT CASE WHEN (sb.pembimbing_1_id = d.id OR sb.pembimbing_2_id = d.id) AND sb.status_skripsi = 'aktif' AND m.angkatan < YEAR(CURDATE()) - 4 THEN sb.id END) AS sisa_angkatan_lama_aktif
FROM dosen d
LEFT JOIN skripsi_bimbingan sb ON sb.pembimbing_1_id = d.id OR sb.pembimbing_2_id = d.id
LEFT JOIN mahasiswa m ON m.id = sb.mahasiswa_id
GROUP BY d.id, d.nip, d.nama_dosen, d.kuota_bimbingan_default;

-- View 3: Daftar Revisi Mendekati Tenggat (H-1 dan Hari H) untuk Notifikasi Otomatis
CREATE OR REPLACE VIEW `v_pengingat_tenggat_revisi` AS
SELECT
  c.id AS revisi_id,
  c.skripsi_id,
  sb.mahasiswa_id,
  m.user_id AS mahasiswa_user_id,
  m.nim,
  m.nama_mahasiswa,
  c.dosen_id,
  d.user_id AS dosen_user_id,
  d.nama_dosen,
  c.tahap_terkait,
  c.ringkasan_catatan,
  c.tenggat_revisi,
  c.status_revisi,
  DATEDIFF(c.tenggat_revisi, CURDATE()) AS sisa_hari,
  CASE
    WHEN DATEDIFF(c.tenggat_revisi, CURDATE()) = 1 THEN 'h_min_1_revisi'
    WHEN DATEDIFF(c.tenggat_revisi, CURDATE()) = 0 THEN 'hari_h_revisi'
    WHEN DATEDIFF(c.tenggat_revisi, CURDATE()) < 0 THEN 'terlambat'
    ELSE 'aman'
  END AS kategori_pengingat
FROM catatan_bimbingan_revisi c
JOIN skripsi_bimbingan sb ON sb.id = c.skripsi_id
JOIN mahasiswa m ON m.id = sb.mahasiswa_id
JOIN dosen d ON d.id = c.dosen_id
WHERE c.status_revisi = 'belum_selesai'
  AND c.tenggat_revisi IS NOT NULL;

-- ============================================================================
-- DATA CONTOH (SEEDER AWAL UNTUK PENGUJIAN)
-- Password default contoh: '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' ("password")
-- ============================================================================

INSERT INTO `users` (`id`, `nomor_induk`, `nama_lengkap`, `email`, `no_whatsapp`, `password`, `role`) VALUES
(1, '198001012005011001', 'Staf TU Prodi', 'admin.prodi@upi.edu', '081200000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(2, '198503122010121002', 'Koordinator Skripsi Prodi', 'koor.skripsi@upi.edu', '081200000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'koordinator_skripsi'),
(3, '198807152015042001', 'Nusuki Syariati Fatimah, M.Pd.', 'nusuki@upi.edu', '081200000003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dosen'),
(4, '197911202006041003', 'Dr. Budi Santoso, M.Kom.', 'budi.santoso@upi.edu', '081200000004', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dosen'),
(5, '2510755', 'Muhamad Nazriel Purkon', 'nazriel@upi.edu', '081200000005', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa');

INSERT INTO `bidang_keahlian` (`id`, `nama_keahlian`, `deskripsi`) VALUES
(1, 'Sistem Informasi', 'Pengembangan sistem informasi web, manajemen data, dan rekayasa perangkat lunak'),
(2, 'Game Edukasi', 'Pengembangan gim pembelajaran interaktif dan gamifikasi'),
(3, 'Multimedia Pembelajaran', 'Media pembelajaran digital interaktif, AR/VR, dan animasi');

INSERT INTO `dosen` (`id`, `user_id`, `nip`, `nama_dosen`, `gelar_belakang`, `is_kaprodi`, `is_dosen_wali`, `kuota_bimbingan_default`) VALUES
(1, 3, '198807152015042001', 'Nusuki Syariati Fatimah', 'M.Pd.', 0, 1, 10),
(2, 4, '197911202006041003', 'Dr. Budi Santoso', 'M.Kom.', 1, 1, 8);

INSERT INTO `dosen_keahlian` (`dosen_id`, `bidang_keahlian_id`) VALUES
(1, 1),
(1, 3),
(2, 1),
(2, 2);

INSERT INTO `beban_bimbingan_tahunan` (`dosen_id`, `tahun_akademik`, `kuota_maksimal`, `sisa_angkatan_lama`) VALUES
(1, '2026/2027', 10, 2),
(2, '2026/2027', 8, 1);

INSERT INTO `mahasiswa` (`id`, `user_id`, `nim`, `nama_mahasiswa`, `angkatan`, `dosen_wali_id`, `status_aktif_skripsi`, `last_activity_at`) VALUES
(1, 5, '2510755', 'Muhamad Nazriel Purkon', 2025, 1, 'bimbingan', NOW());

INSERT INTO `pengajuan_judul` (`id`, `mahasiswa_id`, `judul_skripsi`, `bidang_keahlian_id`, `preferensi_pembimbing_1_id`, `preferensi_pembimbing_2_id`, `status_verifikasi`, `diverifikasi_oleh`, `tanggal_verifikasi`) VALUES
(1, 1, 'Sistem Informasi Monitoring Bimbingan Skripsi Berbasis Web', 1, 1, 2, 'disetujui', 2, NOW());

INSERT INTO `skripsi_bimbingan` (`id`, `mahasiswa_id`, `pengajuan_judul_id`, `judul_final`, `bidang_keahlian_id`, `pembimbing_1_id`, `pembimbing_2_id`, `nomor_sk`, `tanggal_sk`, `tahun_akademik`, `tahap_saat_ini`, `status_skripsi`, `ditetapkan_oleh`) VALUES
(1, 1, 1, 'Sistem Informasi Monitoring Bimbingan Skripsi Berbasis Web', 1, 1, 2, 'SK/FPMIPA/2026/001', '2026-11-30', '2026/2027', 'Bab 3', 'aktif', 2);

INSERT INTO `jadwal_ketersediaan_dosen` (`id`, `dosen_id`, `hari`, `jam_mulai`, `jam_selesai`, `kuota_pertemuan`, `metode`, `lokasi_atau_tautan`) VALUES
(1, 1, 'Sabtu', '09:00:00', '12:00:00', 5, 'luring', 'Ruang Dosen FPMIPA Lt. 2'),
(2, 2, 'Rabu', '13:00:00', '15:00:00', 4, 'daring', 'https://meet.google.com/contoh-link');

INSERT INTO `booking_bimbingan` (`id`, `skripsi_id`, `mahasiswa_id`, `dosen_id`, `jadwal_id`, `tanggal_bimbingan`, `jam_rencana`, `topik_bahasan`, `status_booking`) VALUES
(1, 1, 1, 1, 1, '2026-12-05', '09:30:00', 'Review Metodologi Penelitian Bab 3', 'selesai');

INSERT INTO `progres_skripsi` (`id`, `skripsi_id`, `mahasiswa_id`, `booking_id`, `tahapan_bab`, `tautan_google_docs`, `aktivitas_terkini`, `catatan_mahasiswa`) VALUES
(1, 1, 1, 1, 'Bab 3', 'https://docs.google.com/document/d/contoh-draf-skripsi', 'Penyusunan instrumen wawancara dan observasi di sekolah', 'Mohon masukan untuk bagian alur pengumpulan data Bab 3');

INSERT INTO `catatan_bimbingan_revisi` (`id`, `skripsi_id`, `booking_id`, `progres_id`, `dosen_id`, `tanggal_bimbingan`, `tahap_terkait`, `ringkasan_catatan`, `tenggat_revisi`, `status_revisi`) VALUES
(1, 1, 1, 1, 1, '2026-12-05', 'Bab 3', 'Lengkapi diagram alur penelitian dan perbaiki teknik sampling di Bab 3.', DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'belum_selesai');

INSERT INTO `notifikasi_pengingat` (`user_id`, `skripsi_id`, `revisi_id`, `jenis_pengingat`, `judul`, `pesan`, `channel`, `status_terkirim`, `scheduled_at`) VALUES
(5, 1, 1, 'h_min_1_revisi', 'Pengingat H-1 Tenggat Revisi Bab 3', 'Besok adalah batas akhir pengumpulan revisi Bab 3. Segera unggah perbaikan draf Anda.', 'sistem', 'pending', NOW());

