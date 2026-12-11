<?php

namespace Tests\Feature;

use Tests\TestCase;

class SimbiraViewsTest extends TestCase
{
    public function test_all_simbira_screens_render_successfully(): void
    {
        $routes = [
            '/' => 'Masuk dengan Akun UPI',
            '/profil' => 'Edit Profil & Bidang Keahlian',
            '/mahasiswa/pengajuan' => 'Pengajuan Judul & Pembimbing Skripsi',
            '/mahasiswa/jadwal' => 'Jadwal & Booking Bimbingan',
            '/mahasiswa/progres' => 'Progres Bimbingan Skripsi',
            '/dosen/dashboard' => 'Dashboard Monitoring Bimbingan',
            '/dosen/detail/2104821' => 'Budi Santoso',
            '/koordinator/penetapan' => 'Ploting Pembimbing & Proporsi Beban Kerja',
            '/kaprodi/overview' => 'Overview Angkatan & Mahasiswa Perwalian (Read-Only)',
        ];

        foreach ($routes as $uri => $expectedText) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee($expectedText, false);
        }
    }

    public function test_login_redirects_by_nim_or_nip_prefix(): void
    {
        $this->post('/login', ['identifier' => '220511042'])
            ->assertRedirect(route('mahasiswa.pengajuan'));

        $this->post('/login', ['identifier' => '198503122010121001'])
            ->assertRedirect(route('dosen.dashboard'));

        $this->post('/login', ['identifier' => '198001012008011002'])
            ->assertRedirect(route('koordinator.penetapan'));

        $this->post('/login', ['identifier' => '197505102001121001'])
            ->assertRedirect(route('kaprodi.overview'));
    }
}
