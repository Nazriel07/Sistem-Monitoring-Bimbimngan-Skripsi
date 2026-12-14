# 🧪 Data Dummy MOBKRIP (generated dari database)

File ini **disamakan dengan isi database saat ini**: dosen **20** (19 di CSV + 1 Kaprodi manual), mahasiswa **38**, koordinator **1**.

- Login pakai **NIP / NIM** di field "NIM / NIP"; admin pakai email.
- Password semua akun dummy: `password`.
- Format tanggal `YYYY-MM-DD`, jam `HH:MM`.

## 0. Admin

| Login | Password | Nama |
|---|---|---|
| `adminmobkrip@upi.edu.id` | `adminmobkrip2026` | `admin` |

## 1. Urutan input / pengecekan

1. Admin: import `dosen_dummy.csv`, input Kaprodi & Koordinator manual, import `mahasiswa_dummy.csv`.
2. Mahasiswa: `/mahasiswa/pengajuan` → judul + P1/P2.
3. Koordinator: `/koordinator/penetapan` → ACC + pembimbing (kuota bisa diedit di kartu kuota).
4. Dosen: `/dosen/jadwal` (bisa sebelum skripsi ada), `/dosen/dashboard`, `/dosen/detail/{nim}`.
5. Mahasiswa: `/mahasiswa/jadwal` booking, `/mahasiswa/progres` (tautan Google Docs), balas revisi.

## 2. Dosen (19 di CSV)

Role Dosen dipilih lewat dua dropdown: **Role Pertama** (wajib) + **Role Kedua** (opsional).
Pilihan: `Dosen Pembimbing`, `Dosen Wali`, `Kaprodi`.

| NIP | Nama | Email | WA | Kuota | Keahlian | Role |
|---|---|---|---|---|---|---|
| `199900000000000001` | Andi Pratama, M.Kom. | dosen01@dummy.upi.edu | 08141000000 | 8 | Rekayasa Perangkat Lunak, Basis Data | Dosen Pembimbing + Dosen Wali |
| `199900000000000002` | Siti Pratama, M.T. | dosen02@dummy.upi.edu | 08141000001 | 10 | Machine Learning, Computer Vision | Dosen Pembimbing + Dosen Wali |
| `199900000000000003` | Rizky Pratama, M.Pd. | dosen03@dummy.upi.edu | 08141000002 | 12 | Sistem Informasi, AI / Data Science | Dosen Pembimbing + Dosen Wali |
| `199900000000000004` | Maya Pratama, S.Kom., M.Kom. | dosen04@dummy.upi.edu | 08141000003 | 14 | Basis Data, Multimedia Pembelajaran | Dosen Pembimbing |
| `199900000000000005` | Fajar Pratama, M.Kom. | dosen05@dummy.upi.edu | 08141000004 | 16 | Computer Vision, Game Edukasi | Dosen Pembimbing + Dosen Wali |
| `199900000000000006` | Lala Pratama, M.T. | dosen06@dummy.upi.edu | 08141000005 | 8 | AI / Data Science, Jaringan Komputer | Dosen Pembimbing + Dosen Wali |
| `199900000000000007` | Gita Pratama, M.Pd. | dosen07@dummy.upi.edu | 08141000006 | 10 | Multimedia Pembelajaran, Keamanan Informasi | Dosen Pembimbing + Dosen Wali |
| `199900000000000008` | Hendra Pratama, S.Kom., M.Kom. | dosen08@dummy.upi.edu | 08141000007 | 12 | Game Edukasi, Data Mining | Dosen Pembimbing |
| `199900000000000009` | Nurul Pratama, M.Kom. | dosen09@dummy.upi.edu | 08141000008 | 14 | Jaringan Komputer, Pendidikan Informatika | Dosen Pembimbing + Dosen Wali |
| `199900000000000010` | Irfan Pratama, M.T. | dosen10@dummy.upi.edu | 08141000009 | 16 | Rekayasa Perangkat Lunak, Keamanan Informasi | Dosen Pembimbing + Dosen Wali |
| `199900000000000011` | Dewi Pratama, M.Pd. | dosen11@dummy.upi.edu | 08141000010 | 8 | Machine Learning, Data Mining | Dosen Pembimbing + Dosen Wali |
| `199900000000000012` | Budi Pratama, S.Kom., M.Kom. | dosen12@dummy.upi.edu | 08141000011 | 10 | Sistem Informasi, Pendidikan Informatika | Dosen Pembimbing |
| `199900000000000013` | Rina Pratama, M.Kom. | dosen13@dummy.upi.edu | 08141000012 | 12 | Rekayasa Perangkat Lunak, Basis Data | Dosen Pembimbing + Dosen Wali |
| `199900000000000014` | Yuni Pratama, M.T. | dosen14@dummy.upi.edu | 08141000013 | 14 | Machine Learning, Computer Vision | Dosen Pembimbing |
| `199900000000000015` | Slamet Pratama, M.Pd. | dosen15@dummy.upi.edu | 08141000014 | 16 | Sistem Informasi, AI / Data Science | Dosen Pembimbing |
| `199900000000000016` | Retno Pratama, S.Kom., M.Kom. | dosen16@dummy.upi.edu | 08141000015 | 8 | Basis Data, Multimedia Pembelajaran | Dosen Pembimbing |
| `199900000000000017` | Agus Pratama, M.Kom. | dosen17@dummy.upi.edu | 08141000016 | 10 | Computer Vision, Game Edukasi | Dosen Pembimbing |
| `199900000000000018` | Fitri Pratama, M.T. | dosen18@dummy.upi.edu | 08141000017 | 12 | AI / Data Science, Jaringan Komputer | Dosen Pembimbing |
| `199900000000000019` | Rahman Pratama, M.Pd. | dosen19@dummy.upi.edu | 08141000018 | 14 | Multimedia Pembelajaran, Keamanan Informasi | Dosen Pembimbing |

## 3. Kaprodi & Koordinator (input manual)

| Peran | NIP | Nama | Email | WA | Kuota |
|---|---|---|---|---|---|
| Kaprodi (tab Dosen → Role Pertama `Kaprodi`) | `199900000000000020` | Lina Pratama, S.Kom., M.Kom. | dosen20@dummy.upi.edu | 08141000019 | 16 |
| Koordinator (tab Koordinator) | `199900000000000090` | Koordinator Skripsi Dummy | koordinator@dummy.upi.edu | 081310000090 | — |

Jadi total dosen = 19 dari CSV + 1 Kaprodi = **20**.

## 4. Mahasiswa (38 di CSV)

| NIM | Nama | Email | WA | Angkatan | Prodi | Dosen Wali (NIP) |
|---|---|---|---|---|---|---|
| `4000001` | ADZKA DZIKRA FAHMA | mahasiswa01@dummy.upi.edu | 08132000000 | 2021 | Pendidikan Ilmu Komputer | 199900000000000001 |
| `4000002` | AISYA SHAFA FAHIRA | mahasiswa02@dummy.upi.edu | 08132000001 | 2022 | Pendidikan Matematika | 199900000000000002 |
| `4000003` | AMELIA ANANDA TIRTAPUTRI | mahasiswa03@dummy.upi.edu | 08132000002 | 2023 | Pendidikan Ilmu Komputer | 199900000000000003 |
| `4000004` | ANANDA DHEA PUSPITA | mahasiswa04@dummy.upi.edu | 08132000003 | 2024 | Pendidikan Matematika | 199900000000000005 |
| `4000005` | ANGGA RENDY DESTARA | mahasiswa05@dummy.upi.edu | 08132000004 | 2025 | Pendidikan Ilmu Komputer | 199900000000000006 |
| `4000006` | AZMI TRIANI PUTRI | mahasiswa06@dummy.upi.edu | 08132000005 | 2021 | Pendidikan Matematika | 199900000000000007 |
| `4000007` | DHAFIN ZIYAN RAMADHAN | mahasiswa07@dummy.upi.edu | 08132000006 | 2022 | Pendidikan Ilmu Komputer | 199900000000000009 |
| `4000008` | DISTI NURAPRILIANI | mahasiswa08@dummy.upi.edu | 08132000007 | 2023 | Pendidikan Matematika | 199900000000000010 |
| `4000009` | FATHIA RACHMA DHINY | mahasiswa09@dummy.upi.edu | 08132000008 | 2024 | Pendidikan Ilmu Komputer | 199900000000000011 |
| `4000010` | FATIHAH AZ ZAHRA EL FAHMY | mahasiswa10@dummy.upi.edu | 08132000009 | 2025 | Pendidikan Matematika | 199900000000000013 |
| `4000011` | FERY HARMAWAN | mahasiswa11@dummy.upi.edu | 08132000010 | 2021 | Pendidikan Ilmu Komputer | 199900000000000001 |
| `4000012` | GALIH STIAWAN | mahasiswa12@dummy.upi.edu | 08132000011 | 2022 | Pendidikan Matematika | 199900000000000003 |
| `4000013` | JAMILAH NUR ZAMZAM | mahasiswa13@dummy.upi.edu | 08132000012 | 2023 | Pendidikan Ilmu Komputer | 199900000000000006 |
| `4000014` | KHANSA LATHIFAH AUDRYA | mahasiswa14@dummy.upi.edu | 08132000013 | 2024 | Pendidikan Matematika | 199900000000000009 |
| `4000015` | MENTARI FEBRIANI SAPUTRI | mahasiswa15@dummy.upi.edu | 08132000014 | 2025 | Pendidikan Ilmu Komputer | 199900000000000011 |
| `4000016` | MOHAMAD THAREQ HANNE | mahasiswa16@dummy.upi.edu | 08132000015 | 2021 | Pendidikan Matematika | 199900000000000001 |
| `4000017` | MUHAMAD NAZRIEL PURKON | mahasiswa17@dummy.upi.edu | 08132000016 | 2022 | Pendidikan Ilmu Komputer | 199900000000000002 |
| `4000018` | MUHAMAD ZALDI NUGRAHA | mahasiswa18@dummy.upi.edu | 08132000017 | 2023 | Pendidikan Matematika | 199900000000000003 |
| `4000019` | MUHAMMAD FIRDAUS | mahasiswa19@dummy.upi.edu | 08132000018 | 2024 | Pendidikan Ilmu Komputer | 199900000000000005 |
| `4000020` | MUHAMMAD GABRIEL VENUSHA | mahasiswa20@dummy.upi.edu | 08132000019 | 2025 | Pendidikan Matematika | 199900000000000006 |
| `4000021` | MUHAMMAD HASYIM HIBBAN | mahasiswa21@dummy.upi.edu | 08132000020 | 2021 | Pendidikan Ilmu Komputer | 199900000000000007 |
| `4000022` | MUHAMMAD YARITSUNAL FIRDAUS | mahasiswa22@dummy.upi.edu | 08132000021 | 2022 | Pendidikan Matematika | 199900000000000009 |
| `4000023` | MUHAMMAD ZAHWAN SIDQI | mahasiswa23@dummy.upi.edu | 08132000022 | 2023 | Pendidikan Ilmu Komputer | 199900000000000010 |
| `4000025` | NAZHIRA NURFATRIYAH | mahasiswa25@dummy.upi.edu | 08132000024 | 2025 | Pendidikan Ilmu Komputer | 199900000000000013 |
| `4000026` | NISA AGUSTIN | mahasiswa26@dummy.upi.edu | 08132000025 | 2021 | Pendidikan Matematika | 199900000000000002 |
| `4000027` | RAFLI ABADISSALAM | mahasiswa27@dummy.upi.edu | 08132000026 | 2022 | Pendidikan Ilmu Komputer | 199900000000000005 |
| `4000028` | RAYHAN ILHAM RABBANI | mahasiswa28@dummy.upi.edu | 08132000027 | 2023 | Pendidikan Matematika | 199900000000000007 |
| `4000029` | REVALDY DEARLY ZALIANDY | mahasiswa29@dummy.upi.edu | 08132000028 | 2024 | Pendidikan Ilmu Komputer | 199900000000000010 |
| `4000030` | RIDWAN NUR ZIDAN | mahasiswa30@dummy.upi.edu | 08132000029 | 2025 | Pendidikan Matematika | 199900000000000013 |
| `4000031` | SALMA NABILA | mahasiswa31@dummy.upi.edu | 08132000030 | 2021 | Pendidikan Ilmu Komputer | 199900000000000001 |
| `4000032` | SALSABILA | mahasiswa32@dummy.upi.edu | 08132000031 | 2022 | Pendidikan Matematika | 199900000000000002 |
| `4000033` | SALWA FADILAH SUBAGJA | mahasiswa33@dummy.upi.edu | 08132000032 | 2023 | Pendidikan Ilmu Komputer | 199900000000000003 |
| `4000034` | SHEILA NUR ASHARIYANI | mahasiswa34@dummy.upi.edu | 08132000033 | 2024 | Pendidikan Matematika | 199900000000000005 |
| `4000035` | SHOHIBUL ULUM | mahasiswa35@dummy.upi.edu | 08132000034 | 2025 | Pendidikan Ilmu Komputer | 199900000000000006 |
| `4000036` | SUHAA ATHIFA KHAIRIYAH | mahasiswa36@dummy.upi.edu | 08132000035 | 2021 | Pendidikan Matematika | 199900000000000007 |
| `4000037` | SYAKIRA AZZAHRA SYIHABUDIN | mahasiswa37@dummy.upi.edu | 08132000036 | 2022 | Pendidikan Ilmu Komputer | 199900000000000009 |
| `4000038` | SYLVIA AMANDA SALSABILA | mahasiswa38@dummy.upi.edu | 08132000037 | 2023 | Pendidikan Matematika | 199900000000000010 |
| `4000039` | TUSKA PRATAMA | mahasiswa39@dummy.upi.edu | 08132000038 | 2024 | Pendidikan Ilmu Komputer | 199900000000000011 |

## 5. Data pendukung (contoh untuk 5 mahasiswa pertama)

Pola yang sama dipakai untuk 33 mahasiswa lainnya.

| NIM | Judul | Bidang | P1 | P2 |
|---|---|---|---|---|
| 4000001 | Skripsi dummy ADZKA DZIKRA FAHMA | Rekayasa Perangkat Lunak | Andi Pratama, M.Kom. | Lala Pratama, M.T. |
| 4000002 | Skripsi dummy AISYA SHAFA FAHIRA | Machine Learning | Siti Pratama, M.T. | Gita Pratama, M.Pd. |
| 4000003 | Skripsi dummy AMELIA ANANDA TIRTAPUTRI | Sistem Informasi | Rizky Pratama, M.Pd. | Hendra Pratama, S.Kom., M.Kom. |
| 4000004 | Skripsi dummy ANANDA DHEA PUSPITA | Basis Data | Maya Pratama, S.Kom., M.Kom. | Nurul Pratama, M.Kom. |
| 4000005 | Skripsi dummy ANGGA RENDY DESTARA | Computer Vision | Fajar Pratama, M.Kom. | Irfan Pratama, M.T. |

- Jadwal dosen: Senin–Sabtu, jam 09:00–12:00 / 13:00–16:00, kuota 1–20, metode `hybrid`.
- Booking: tanggal `2026-12-14` s.d. `2026-12-22`, mode `tatap_muka` / `online`.
- Progres: Bab 1–Bab 5 / Pra-Sidang, tautan `https://docs.google.com/document/d/...`.
- Revisi: `belum_selesai` / `disetujui`, tenggat 5 hari setelahnya.

## 6. Enum valid

`status_verifikasi`: menunggu / revisi_judul / disetujui · `status_aktif_skripsi`: belum_mengajukan / pengajuan_judul / bimbingan / pra_sidang · `tahapan_bab`: Bab 1–Bab 5 / Pra-Sidang / Lainnya · `status_revisi`: belum_selesai / sudah_diperbaiki / disetujui · `mode_pertemuan`: tatap_muka / online · hari: Senin–Sabtu.

## 7. File siap pakai

| File | Isi |
|---|---|
| `dosen_dummy.csv` / `.xlsx` | 19 dosen |
| `mahasiswa_dummy.csv` / `.xlsx` | 38 mahasiswa |

Import dosen dulu, baru mahasiswa (biar NIP wali dikenal).

# ✅ Checklist pengecekan manual

- [ ] Login admin `adminmobkrip@upi.edu.id` / `adminmobkrip2026`.
- [ ] Import 19 dosen + 38 mahasiswa; input Kaprodi & Koordinator manual → total dosen 20.
- [ ] Tab input hanya di halaman utama; Role Dosen (2 dropdown) hanya di form Dosen.
- [ ] Kuota & prodi kosong (contoh di placeholder); password ada tombol Tampilkan.
- [ ] Dosen buka `/dosen/jadwal` sebelum ada skripsi → simpan jadwal.
- [ ] Dosen buka detail tanpa skripsi → tampilan "Belum Ada Laporan Skripsi", bukan 404.
- [ ] Mahasiswa ajukan judul → koordinator ACC (edit kuota di kartu) → skripsi aktif.
- [ ] Mahasiswa input Google Docs di `/mahasiswa/progres` → tombol "Buka Google Docs Draf" muncul di detail dosen.
- [ ] Koordinator, Kaprodi, Perwalian, Profil (foto/keahlian/dokumen), notifikasi.
- [ ] Login & logout tidak kena 419 lagi.
