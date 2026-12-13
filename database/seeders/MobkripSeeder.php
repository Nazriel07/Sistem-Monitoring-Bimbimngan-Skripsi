<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MobkripSeeder extends Seeder
{
    public function run(): void
    {
        $bidangs = [
            ['nama_keahlian' => 'Sistem Informasi', 'deskripsi' => 'Pengembangan sistem informasi web, manajemen data, dan rekayasa perangkat lunak'],
            ['nama_keahlian' => 'Game Development', 'deskripsi' => 'Pengembangan gim pembelajaran interaktif dan gamifikasi'],
            ['nama_keahlian' => 'Multimedia Pembelajaran', 'deskripsi' => 'Media pembelajaran digital interaktif, AR/VR, dan animasi'],
            ['nama_keahlian' => 'AI / Data Science', 'deskripsi' => 'Machine learning, computer vision, data mining, dan NLP'],
        ];

        foreach ($bidangs as $bidang) {
            DB::table('bidang_keahlian')->updateOrInsert(
                ['nama_keahlian' => $bidang['nama_keahlian']],
                ['deskripsi' => $bidang['deskripsi'], 'updated_at' => now()]
            );
        }
    }
}
