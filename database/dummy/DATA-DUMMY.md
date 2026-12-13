# 🧪 Data Dummy MOBKRIP (untuk input manual lewat website)

Paket data dummy untuk mengisi website **MOBKRIP (Monitoring Bimbingan Skripsi)** secara manual lewat UI.
File ini sengaja dipertahankan untuk input manual — **jangan dihapus**.

**Jumlah data:** dosen **12** (11 dosen di CSV + 1 Kaprodi input manual) dan mahasiswa **10**.

- Format tanggal: `YYYY-MM-DD`; jam: `HH:MM`
- Login pakai **NIP / NIM** di field "NIM / NIP", kecuali admin pakai email
- Password semua akun dummy: `password`
- Email dummy pakai domain `@dummy.upi.edu`

---

## 0. Akun Admin

| Portal | Login | Password | Nama |
|---|---|---|---|
| Admin | `adminmobkrip@upi.edu.id` | `adminmobkrip2026` | `admin` |

Saat ini database berisi akun admin + data yang sudah lu import. Sisanya bisa ditambah manual dari data di bawah.

---

## 1. Urutan input

| Urutan | Login | Halaman | Yang diisi |
|---|---|---|---|
| 1 | Admin | `/admin/master` | Dosen (CSV/asli) → Kaprodi → Koordinator → Mahasiswa (CSV/asli) |
| 2 | Mahasiswa | `/mahasiswa/pengajuan` | Pengajuan judul |
| 3 | Koordinator | `/koordinator/penetapan` | Setujui + tetapkan pembimbing |
| 4 | Dosen | `/dosen/dashboard` | Jadwal ketersediaan |
| 5 | Mahasiswa | `/mahasiswa/jadwal` | Booking |
| 6 | Mahasiswa | `/mahasiswa/progres` | Progres /Docs |
| 7 | Dosen | `/dosen/detail/{nim}` | Revisi & deadline |
| 8 | Mahasiswa | `/mahasiswa/progres` | Balas revisi |

---

## 2. Data Dosen (11 dosen — di CSV)

Import dari `dosen_dummy.csv` atau input manual di `/admin/master` tab **Input Data Dosen**.
Kolom **Role Dosen** memakai dua dropdown: **Role Pertama** (wajib) dan **Role Kedua** (opsional).
Pilihannya: `Kaprodi`, `Dosen Pembimbing`, `Dosen Wali` — jadi bisa dua peran sekaligus.

| NIP | Nama | Email | WA | Password | Kuota | Keahlian | Role Dosen |
|---|---|---|---|---|---|---|---|
| `199911012024011001` | Dr. Andi Pratama, M.Kom. | andi.pratama@dummy.upi.edu | 081310000001 | `password` | 12 | Rekayasa Perangkat Lunak, Machine Learning | Dosen Pembimbing + Dosen Wali |
| `199912022024011002` | Siti Nurhaliza, S.Kom., M.T. | siti.nurhaliza@dummy.upi.edu | 081310000002 | `password` | 10 | Sistem Informasi, Basis Data | Dosen Pembimbing + Dosen Wali |
| `199913032024011003` | Dr. Rizky Ramadhan, M.Kom. | rizky.ramadhan@dummy.upi.edu | 081310000003 | `password` | 8 | Computer Vision, AI / Data Science | Dosen Pembimbing + Dosen Wali |
| `199914042024011004` | Maya Sari, S.Pd., M.Kom. | maya.sari@dummy.upi.edu | 081310000004 | `password` | 14 | Multimedia Pembelajaran, Game Edukasi | Dosen Pembimbing + Dosen Wali |
| `199915052024011005` | Dr. Fajar Nugroho, M.Kom. | fajar.nugroho@dummy.upi.edu | 081310000005 | `password` | 10 | Jaringan Komputer, Keamanan Informasi | Dosen Pembimbing |
| `199916062024011006` | Lala Aprilia, S.Kom., M.T. | lala.aprilia@dummy.upi.edu | 081310000006 | `password` | 12 | Data Mining, Sistem Informasi | Dosen Pembimbing + Dosen Wali |
| `199917072024011007` | Dr. Gita Puspita, M.Pd. | gita.puspita@dummy.upi.edu | 081310000007 | `password` | 8 | Pendidikan Informatika, Media Pembelajaran | Dosen Pembimbing |
| `199918082024011008` | Hendra Wijaya, S.Kom., M.Kom. | hendra.wijaya@dummy.upi.edu | 081310000008 | `password` | 12 | Web Development, Mobile Development | Dosen Pembimbing + Dosen Wali |
| `199919092024011009` | Nurul Hidayah, S.Pd., M.Kom. | nurul.hidayah@dummy.upi.edu | 081310000009 | `password` | 10 | Game Edukasi, Multimedia Pembelajaran | Dosen Pembimbing + Dosen Wali |
| `199920102024011010` | Dr. Irfan Maulana, M.Kom. | irfan.maulana@dummy.upi.edu | 081310000010 | `password` | 8 | AI / Data Science, NLP | Dosen Pembimbing |
| `199921112024011011` | Dewi Anggraini, S.Kom., M.T. | dewi.anggraini@dummy.upi.edu | 081310000011 | `password` | 14 | Basis Data, Sistem Informasi | Dosen Pembimbing + Dosen Wali |

> Dosen yang ber-role **Wali** akan muncul di dropdown Dosen Wali & halaman `/dosen/perwalian`.
> Dosen yang hanya **Pembimbing** tetap bisa jadi dospem.

---

## 3. Kaprodi (dosen ke-12) & Koordinator (input manual)

### 3a. Kaprodi

| Role Dosen | NIP | Nama | Email | WA | Password | Kuota | Keahlian |
|---|---|---|---|---|---|---|---|
| Role Pertama: `Kaprodi`, Role Kedua: `Dosen Pembimbing` | `197912312005011002` | Prof. Dr. H. Slamet Riyadi, M.Pd. | slamet.riyadi@dummy.upi.edu | 081310000012 | `password` | 6 | Pendidikan Informatika |

Jadi total dosen = 11 dari CSV + 1 Kaprodi = **12**.

### 3b. Koordinator Skripsi (3 akun — input manual)

Tidak ada file import untuk Koordinator, jadi input satu per satu lewat form.

| No | NIP | Nama Lengkap | Email | No. WA | Password |
|---|---|---|---|---|---|
| 1 | `199515052018011001` | Dwi Handayani, S.Kom., M.Kom. | dwi.handayani@dummy.upi.edu | 081310000020 | `password` |
| 2 | `199516062018011002` | Andri Wibowo, S.Kom., M.Kom. | andri.wibowo@dummy.upi.edu | 081310000021 | `password` |
| 3 | `199517072018011003` | Ratna Dewi, S.Pd., M.Pd. | ratna.dewi@dummy.upi.edu | 081310000022 | `password` |

**Cara input:**
1. Login admin → `/admin/master`
2. Klik tab **Koordinator** (di halaman utama Input Data Mahasiswa & Dosen)
3. Isi **NIP Pegawai**, **Nama Lengkap**, **Email**, **No. WhatsApp**, **Password** sesuai tabel
4. Klik **Simpan Akun**
5. Role tersimpan sebagai `koordinator_skripsi`

**Cara login koordinator:** di `/login`, isi field "NIM / NIP" dengan NIP di atas + password `password`, atau klik tombol demo **Portal Koordinator**. Setelah masuk, halaman yang dibuka `/koordinator/penetapan`.

> Minimal input 1 koordinator supaya alur pengajuan judul → ACC → skripsi aktif bisa jalan.

---

## 4. Data Mahasiswa (10 — di CSV)

| NIM | Nama | Email | WA | Password | Angkatan | Prodi | Dosen Wali (NIP) |
|---|---|---|---|---|---|---|---|
| `2311001` | Alfarizi Ramadhan | alfarizi@dummy.upi.edu | 081320000001 | `password` | 2023 | Pendidikan Ilmu Komputer | 199911012024011001 |
| `2311002` | Putri Aisyah | putri.aisyah@dummy.upi.edu | 081320000002 | `password` | 2023 | Pendidikan Ilmu Komputer | 199911012024011001 |
| `2311003` | Bagas Prakoso | bagas.prakoso@dummy.upi.edu | 081320000003 | `password` | 2023 | Pendidikan Ilmu Komputer | 199912022024011002 |
| `2311004` | Zahra Amalia | zahra.amalia@dummy.upi.edu | 081320000004 | `password` | 2023 | Pendidikan Matematika | 199912022024011002 |
| `2211005` | Rendi Saputra | rendi.saputra@dummy.upi.edu | 081320000005 | `password` | 2022 | Pendidikan Matematika | 199913032024011003 |
| `2211006` | Nabila Zahwa | nabila.zahwa@dummy.upi.edu | 081320000006 | `password` | 2022 | Pendidikan Matematika | 199913032024011003 |
| `2311007` | Daffa Pratama | daffa.pratama@dummy.upi.edu | 081320000007 | `password` | 2023 | Pendidikan Ilmu Komputer | 199916062024011006 |
| `2311008` | Kinanti Larasati | kinanti.larasati@dummy.upi.edu | 081320000008 | `password` | 2023 | Pendidikan Matematika | 199918082024011008 |
| `2311009` | Bima Saputra | bima.saputra@dummy.upi.edu | 081320000009 | `password` | 2023 | Pendidikan Ilmu Komputer | 199919092024011009 |
| `2211010` | Nadia Maharani | nadia.maharani@dummy.upi.edu | 081320000010 | `password` | 2022 | Pendidikan Matematika | 199921112024011011 |

**Prodi dua:** 5 mahasiswa `Pendidikan Ilmu Komputer`, 5 mahasiswa `Pendidikan Matematika`.

**Import:** `dosen_dummy.csv` dulu → baru `mahasiswa_dummy.csv` (biar NIP wali dikenal). Password boleh dikosongkan → otomatis NIP/NIM.

---

## 5. Pengajuan judul (10 mahasiswa)

| NIM | Judul | Bidang | P1 | P2 | Ringkasan |
|---|---|---|---|---|---|
| 2311001 | Sistem Rekomendasi Materi Pembelajaran Berbasis Machine Learning | AI / Data Science | Andi | Rizky | Personalisasi materi sesuai gaya belajar. |
| 2311002 | Aplikasi Mobile Bimbingan Skripsi dengan Notifikasi Real-Time | Sistem Informasi | Siti | Andi | Bimbingan terpusat + pengingat deadline. |
| 2311003 | Deteksi Dini Kerusakan Bangunan dari Citra Drone | AI / Data Science | Rizky | Andi | Inspeksi visual otomatis. |
| 2311004 | Game Edukasi Sistem Operasi untuk Siswa SMK | Game Edukasi | Maya | Siti | Konsep abstrak dibuat interaktif. |
| 2311005 | Dashboard Monitoring Ketidakaktifan Mahasiswa Bimbingan | Sistem Informasi | Siti | Rizky | Peringatan dini mahasiswa pasif. |
| 2211006 | Analisis UX Aplikasi E-Learning | Multimedia Pembelajaran | Maya | Andi | Mengukur kepuasan pengguna. |
| 2311007 | Analisis Sentimen Ulasan Aplikasi E-Learning | AI / Data Science | Irfan | Andi | Mengolah feedback teks pengguna. |
| 2311008 | Media Pembelajaran Matematika Berbasis Augmented Reality | Multimedia Pembelajaran | Nurul | Maya | Visualisasi konsep geometri. |
| 2311009 | Sistem Informasi Inventarisasi Laboratorium | Sistem Informasi | Lala | Dewi | Pendataan aset lab. |
| 2211010 | Deteksi Plagiarisme Teks Skripsi dengan NLP | AI / Data Science | Irfan | Fajar | Pencegahan duplikasi naskah. |

P1 ≠ P2 wajib. Upload surat rekomendasi PDF opsional.

---

## 6. Penetapan pembimbing (Koordinator)

Sama seperti tabel di atas (P1/P2). Setelah ACC: SK `SK/FPMIPA/2026/xxx`, tahap `Bab 1`, status `bimbingan`.

**Uji revisi koordinator** (NIM `2311004`):

> "Judul terlalu luas, fokus pada satu tingkat pendidikan dan sebutkan metode evaluasinya."

Ajukan ulang: "Pengembangan Game Edukasi Sistem Operasi untuk Siswa Kelas X SMK: Studi Efektivitas dan Pengalaman Pengguna".

---

## 7. Jadwal ketersediaan dosen (metode `hybrid`)

| Dosen | Hari | Jam | Kuota | Lokasi / Tautan |
|---|---|---|---|---|
| Andi | Senin | 09:00–12:00 | 5 | Ruang 3.12 / meet.google.com/mobkrip-andi |
| Andi | Rabu | 13:00–16:00 | 4 | Ruang 3.12 / meet.google.com/mobkrip-andi |
| Siti | Selasa | 10:00–13:00 | 4 | Lab. Sistem Informasi / meet.google.com/mobkrip-siti |
| Siti | Kamis | 13:00–16:00 | 4 | Lab. Sistem Informasi / meet.google.com/mobkrip-siti |
| Rizky | Senin | 13:00–16:00 | 3 | Lab. AI / meet.google.com/mobkrip-rizky |
| Rizky | Kamis | 09:00–12:00 | 3 | Lab. AI / meet.google.com/mobkrip-rizky |
| Maya | Selasa | 08:00–11:00 | 5 | Ruang Media / meet.google.com/mobkrip-maya |
| Maya | Jumat | 13:00–16:00 | 4 | Ruang Media / meet.google.com/mobkrip-maya |
| Fajar | Rabu | 08:00–11:00 | 4 | Lab. Jaringan / meet.google.com/mobkrip-fajar |
| Irfan | Jumat | 09:00–12:00 | 3 | Lab. AI / meet.google.com/mobkrip-irfan |
| Dewi | Selasa | 13:00–16:00 | 5 | Lab. Basis Data / meet.google.com/mobkrip-dewi |

Jam selesai > jam mulai, kuota 1–20.

---

## 8. Booking bimbingan

| NIM | Dosen | Tanggal | Jam | Topik | Mode |
|---|---|---|---|---|---|
| 2311001 | Andi | 2026-12-14 | 09:00 | Kerangka Bab 1 | tatap_muka |
| 2311002 | Siti | 2026-12-15 | 10:00 | Requirement aplikasi | online |
| 2311003 | Rizky | 2026-12-17 | 09:00 | Dataset & model CV | tatap_muka |
| 2311004 | Maya | 2026-12-15 | 08:00 | Desain game edukasi | online |
| 2211005 | Siti | 2026-12-17 | 13:00 | Dashboard monitoring | tatap_muka |
| 2211006 | Maya | 2026-12-18 | 13:00 | Kuesioner UX | online |
| 2311007 | Irfan | 2026-12-19 | 09:00 | Labeling dataset sentimen | tatap_muka |
| 2311008 | Nurul | 2026-12-19 | 10:00 | Desain media AR | online |
| 2311009 | Lala | 2026-12-21 | 13:00 | Desain tabel inventaris | tatap_muka |
| 2211010 | Irfan | 2026-12-22 | 09:00 | Dataset plagiarisme | online |

---

## 9. Progres skripsi

| NIM | Tahap | Tautan Docs | Aktivitas | Catatan |
|---|---|---|---|---|
| 2311001 | Bab 1 | https://docs.google.com/document/d/dummy-2311001/edit | Latar belakang Bab 1 | Menunggu masukan. |
| 2311002 | Bab 2 | https://docs.google.com/document/d/dummy-2311002/edit | Studi literatur | Perlu arahan metode. |
| 2311003 | Bab 2 | https://docs.google.com/document/d/dummy-2311003/edit | Preprocessing citra | Augmentasi data. |
| 2311004 | Bab 3 | https://docs.google.com/document/d/dummy-2311004/edit | Prototipe game | Uji coba. |
| 2211005 | Bab 4 | https://docs.google.com/document/d/dummy-2311005/edit | Query analitik | Validasi threshold. |
| 2211006 | Pra-Sidang | https://docs.google.com/document/d/dummy-2211006/edit | Finalisasi naskah | Menunggu ACC. |
| 2311007 | Bab 2 | https://docs.google.com/document/d/dummy-2311007/edit | Pelabelan sentimen | Dataset belum seimbang. |
| 2311008 | Bab 1 | https://docs.google.com/document/d/dummy-2311008/edit | Studi AR | Perlu referensi. |
| 2311009 | Bab 3 | https://docs.google.com/document/d/dummy-2311009/edit | Implementasi form | Validasi input. |
| 2211010 | Bab 4 | https://docs.google.com/document/d/dummy-2211010/edit | Model deteksi | Evaluasi akurasi. |

---

## 10. Catatan revisi dosen

| NIM | Dosen | Tahap | Catatan | Tenggat | Status |
|---|---|---|---|---|---|
| 2311001 | Andi | Bab 1 | Perjelas rumusan & research gap. | 2026-12-20 | belum_selesai |
| 2311002 | Siti | Bab 2 | Lengkapi tabel perbandingan metode. | 2026-12-21 | belum_selesai |
| 2311003 | Rizky | Bab 2 | Tambah augmentasi & evaluasi. | 2026-12-19 | belum_selesai |
| 2311004 | Maya | Bab 3 | Perbaiki navigasi prototype. | 2026-12-22 | belum_selesai |
| 2211005 | Siti | Bab 4 | Validasi batas 30 hari. | 2026-12-20 | belum_selesai |
| 2211006 | Maya | Pra-Sidang | Rapikan daftar pustaka. | 2026-12-18 | disetujui |
| 2311007 | Irfan | Bab 2 | Seimbangkan kelas dataset. | 2026-12-23 | belum_selesai |
| 2311008 | Nurul | Bab 1 | Tambah landasan teori AR. | 2026-12-24 | belum_selesai |
| 2311009 | Lala | Bab 3 | Tambah validasi stok. | 2026-12-25 | belum_selesai |
| 2211010 | Irfan | Bab 4 | Bandingkan dua model. | 2026-12-26 | belum_selesai |

---

## 11. Balasan mahasiswa

| NIM | Balasan |
|---|---|
| 2311001 | Research gap sudah ditambahkan di 1.3. |
| 2311002 | Tabel perbandingan sudah dilengkapi. |
| 2311003 | Augmentasi & confusion matrix sudah ada. |
| 2311004 | Navigasi diperbaiki. |
| 2211005 | Threshold & legend sudah diperbarui. |
| 2211006 | Daftar pustaka sesuai pedoman UPI. |
| 2311007 | Dataset sudah diseimbangkan. |
| 2311008 | Landasan teori AR ditambahkan. |
| 2311009 | Validasi stok ditambahkan. |
| 2211010 | Perbandingan model ditampilkan. |

---

## 12. Enum valid

`status_verifikasi`: menunggu / revisi_judul / disetujui · `status_aktif_skripsi`: belum_mengajukan / pengajuan_judul / bimbingan / pra_sidang · `tahapan_bab`: Bab 1–Bab 5 / Pra-Sidang / Lainnya · `tahap_terkait`: Bab 1–Bab 5 / Pra-Sidang / Umum · `status_revisi`: belum_selesai / sudah_diperbaiki / disetujui · `status_booking`: menunggu / disetujui · `mode_pertemuan`: tatap_muka / online · `metode`: hybrid · hari: Senin–Sabtu.

---

## 13. File siap import

| File | Isi | Header |
|---|---|---|
| `dosen_dummy.csv` / `.xlsx` | 11 dosen | `nip,nama_lengkap,email,no_whatsapp,password,kuota_maksimal,keahlian,is_dosen_wali` |
| `mahasiswa_dummy.csv` / `.xlsx` | 10 mahasiswa | `nim,nama_lengkap,email,no_whatsapp,password,angkatan,prodi,dosen_wali_nip` |

Import dosen dulu, baru mahasiswa. Kaprodi input manual lewat tab **Input Data Dosen** → Role Pertama `Kaprodi`.

---

# ✅ Checklist pengecekan manual

- [ ] Admin login `adminmobkrip@upi.edu.id` / `adminmobkrip2026`.
- [ ] Import `dosen_dummy.xlsx` (11 dosen) → cek 11 baris dosen; lalu `mahasiswa_dummy.xlsx` (10 mahasiswa).
- [ ] Input Kaprodi manual: tab Dosen → Role Pertama `Kaprodi`, Role Kedua `Dosen Pembimbing` → total dosen 12.
- [ ] Input Koordinator manual (minimal 1 dari 3 akun di bagian 3b): tab Koordinator → isi NIP/nama/email/WA/password → Simpan.
- [ ] Tab pilihan input hanya muncul di `/admin/master` (halaman utama), tidak di `?view=dosen|mahasiswa|koordinator`.
- [ ] Role Dosen (dua dropdown) hanya ada di form Dosen, tidak di Mahasiswa/Koordinator/Kaprodi.
- [ ] Edit dosen → dua dropdown terisi sesuai role lama; simpan → perubahan role tampil.
- [ ] Filter master: `Semua (...)` tanpa kata "Akun", Dosen (12), Mahasiswa (10).
- [ ] Password field ada tombol Tampilkan/Sembunyikan; kuota & prodi kosong (contoh di placeholder).
- [ ] Pengajuan: 10 judul, P1 ≠ P2, upload PDF.
- [ ] Koordinator: ACC/revisi; SK terbit.
- [ ] Dosen: jadwal, dashboard filter, perwalian (hanya yang ber-role Wali), detail + revisi/ACC.
- [ ] Mahasiswa: booking, progres, balasan revisi.
- [ ] Kaprodi: filter angkatan (2022/2023).
- [ ] Profil: foto, keahlian tags, dokumen PDF; keahlian baru otomatis masuk dropdown pengajuan.
- [ ] Uji negatif: login salah, duplikat, role >2 pilihan, URL bukan https.
