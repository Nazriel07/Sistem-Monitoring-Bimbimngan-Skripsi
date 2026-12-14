<?php

namespace Database\Seeders;

use App\Models\BebanBimbinganTahunan;
use App\Models\BidangKeahlian;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data dummy: 20 dosen (termasuk 1 kaprodi), 1 koordinator, 39 mahasiswa.
 * Aman diulang: akun dengan NIP/NIM yang sama dilewati.
 */
class DummyBesarSeeder extends Seeder
{
    private array $bidangList = [
        'Rekayasa Perangkat Lunak', 'Machine Learning', 'Sistem Informasi', 'Basis Data',
        'Computer Vision', 'AI / Data Science', 'Multimedia Pembelajaran', 'Game Edukasi',
        'Jaringan Komputer', 'Keamanan Informasi', 'Data Mining', 'Pendidikan Informatika',
    ];

    private array $namaDepan = [
        'Andi', 'Siti', 'Rizky', 'Maya', 'Fajar', 'Lala', 'Gita', 'Hendra',
        'Nurul', 'Irfan', 'Dewi', 'Budi', 'Rina', 'Yuni', 'Slamet', 'Retno',
        'Agus', 'Fitri', 'Rahman', 'Lina', 'Dedi', 'Sari', 'Tono', 'Wulan', 'Bambang',
    ];

    private array $namaBelakang = [
        'Pratama', 'Nurhaliza', 'Ramadhan', 'Sari', 'Nugroho', 'Aprilia',
        'Puspita', 'Wijaya', 'Hidayah', 'Maulana',
    ];

    private array $gelarDosen = ['M.Kom.', 'M.T.', 'M.Pd.', 'S.Kom., M.Kom.'];

    private array $namaMahasiswa = [
        'ADZKA DZIKRA FAHMA',
        'AISYA SHAFA FAHIRA',
        'AMELIA ANANDA TIRTAPUTRI',
        'ANANDA DHEA PUSPITA',
        'ANGGA RENDY DESTARA',
        'AZMI TRIANI PUTRI',
        'DHAFIN ZIYAN RAMADHAN',
        'DISTI NURAPRILIANI',
        'FATHIA RACHMA DHINY',
        'FATIHAH AZ ZAHRA EL FAHMY',
        'FERY HARMAWAN',
        'GALIH STIAWAN',
        'JAMILAH NUR ZAMZAM',
        'KHANSA LATHIFAH AUDRYA',
        'MENTARI FEBRIANI SAPUTRI',
        'MOHAMAD THAREQ HANNE',
        'MUHAMAD NAZRIEL PURKON',
        'MUHAMAD ZALDI NUGRAHA',
        'MUHAMMAD FIRDAUS',
        'MUHAMMAD GABRIEL VENUSHA',
        'MUHAMMAD HASYIM HIBBAN',
        'MUHAMMAD YARITSUNAL FIRDAUS',
        'MUHAMMAD ZAHWAN SIDQI',
        'NADIA PUTRI BAHIRA',
        'NAZHIRA NURFATRIYAH',
        'NISA AGUSTIN',
        'RAFLI ABADISSALAM',
        'RAYHAN ILHAM RABBANI',
        'REVALDY DEARLY ZALIANDY',
        'RIDWAN NUR ZIDAN',
        'SALMA NABILA',
        'SALSABILA',
        'SALWA FADILAH SUBAGJA',
        'SHEILA NUR ASHARIYANI',
        'SHOHIBUL ULUM',
        'SUHAA ATHIFA KHAIRIYAH',
        'SYAKIRA AZZAHRA SYIHABUDIN',
        'SYLVIA AMANDA SALSABILA',
        'TUSKA PRATAMA',
    ];

    public function run(): void
    {
        $waliIds = [];

        DB::transaction(function () use (&$waliIds) {
            // 20 dosen: yang ke-20 = kaprodi
            for ($i = 0; $i < 20; $i++) {
                $nip = sprintf('1999%014d', $i + 1);
                if (User::where('nomor_induk', $nip)->exists()) {
                    continue;
                }

                $nama = $this->namaDepan[$i % count($this->namaDepan)]
                    . ' ' . $this->namaBelakang[intdiv($i, count($this->namaDepan)) % count($this->namaBelakang)]
                    . ', ' . $this->gelarDosen[$i % count($this->gelarDosen)];
                $email = sprintf('dosen%02d@dummy.upi.edu', $i + 1);
                $kuota = 8 + ($i % 5) * 2;
                $isKaprodi = $i === 19;
                $isWali = !$isKaprodi && ($i % 4 !== 3);

                $user = User::create([
                    'nomor_induk' => $nip,
                    'nama_lengkap' => $nama,
                    'email' => $email,
                    'no_whatsapp' => sprintf('0814%07d', 1000000 + $i),
                    'password' => 'password',
                    'role' => 'dosen',
                    'is_active' => true,
                ]);

                $dosen = Dosen::create([
                    'user_id' => $user->id,
                    'nip' => $nip,
                    'nama_dosen' => $nama,
                    'is_kaprodi' => $isKaprodi,
                    'is_dosen_wali' => $isWali,
                    'kuota_bimbingan_default' => $kuota,
                ]);

                BebanBimbinganTahunan::create([
                    'dosen_id' => $dosen->id,
                    'tahun_akademik' => '2026/2027',
                    'kuota_maksimal' => $kuota,
                    'sisa_angkatan_lama' => 0,
                ]);

                $keahlian = [
                    $this->bidangList[$i % count($this->bidangList)],
                    $this->bidangList[($i + 3) % count($this->bidangList)],
                ];
                $ids = [];
                foreach ($keahlian as $namaBidang) {
                    $bidang = BidangKeahlian::firstOrCreate(
                        ['nama_keahlian' => $namaBidang],
                        ['deskripsi' => 'Bidang keahlian ' . $namaBidang]
                    );
                    $ids[] = $bidang->id;
                }
                $dosen->keahlian()->sync(array_unique($ids));

                if ($isWali) {
                    $waliIds[] = $dosen->id;
                }
            }

            // Koordinator (biar alur ACC jalan)
            $nipKoor = '199900000000000090';
            if (!User::where('nomor_induk', $nipKoor)->exists()) {
                User::create([
                    'nomor_induk' => $nipKoor,
                    'nama_lengkap' => 'Koordinator Skripsi Dummy',
                    'email' => 'koordinator@dummy.upi.edu',
                    'no_whatsapp' => '081310000090',
                    'password' => 'password',
                    'role' => 'koordinator_skripsi',
                    'is_active' => true,
                ]);
            }

            // 40 mahasiswa
            foreach ($this->namaMahasiswa as $i => $nama) {
                $nim = sprintf('40%05d', $i + 1);
                if (User::where('nomor_induk', $nim)->exists()) {
                    continue;
                }

                $user = User::create([
                    'nomor_induk' => $nim,
                    'nama_lengkap' => $nama,
                    'email' => sprintf('mahasiswa%02d@dummy.upi.edu', $i + 1),
                    'no_whatsapp' => sprintf('0813%07d', 2000000 + $i),
                    'password' => 'password',
                    'role' => 'mahasiswa',
                    'is_active' => true,
                ]);

                Mahasiswa::create([
                    'user_id' => $user->id,
                    'nim' => $nim,
                    'nama_mahasiswa' => $nama,
                    'angkatan' => 2021 + ($i % 5),
                    'prodi' => $i % 2 === 0 ? 'Pendidikan Ilmu Komputer' : 'Pendidikan Matematika',
                    'dosen_wali_id' => $waliIds[$i % max(1, count($waliIds))] ?? null,
                    'status_aktif_skripsi' => 'belum_mengajukan',
                    'last_activity_at' => now(),
                ]);
            }
        });
    }
}
