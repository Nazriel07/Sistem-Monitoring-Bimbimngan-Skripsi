@extends('layouts.app', ['role' => 'dosen'])

@section('title', '07 - Dosen: Detail Bimbingan — MOBKRIP')
@section('breadcrumb', 'Dosen Pembimbing  /  Detail Bimbingan')

@section('content')
<div class="v-card" style="padding:48px 24px;text-align:center;max-width:760px;margin:40px auto;">
    <div style="width:64px;height:64px;margin:0 auto 18px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:28px;background:var(--v-surface);border:1.5px solid var(--v-border);">
        📄
    </div>

    <h1 class="v-h3" style="margin-bottom:8px;">Belum Ada Laporan Skripsi</h1>
    <p style="font-size:14px;color:var(--v-text-sec);line-height:1.7;max-width:520px;margin:0 auto;">
        @if ($nim)
            Mahasiswa dengan NIM <strong class="font-mono">{{ $nim }}</strong> belum memiliki skripsi aktif.
        @else
            Belum ada mahasiswa bimbingan dengan skripsi aktif untuk dosen ini.
        @endif
        <br>
        Detail bimbingan akan muncul setelah mahasiswa mengajukan judul dan Koordinator Skripsi menetapkan pembimbing.
    </p>

    <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:24px;">
        <a href="{{ route('dosen.dashboard') }}" class="v-btn v-btn-primary v-btn-sm">Kembali ke Dashboard</a>
        <a href="{{ route('dosen.jadwal') }}" class="v-btn v-btn-secondary v-btn-sm">Atur Jadwal Dulu</a>
    </div>

    <div class="v-subbox" style="margin-top:28px;text-align:left;font-size:12px;color:var(--v-text-sec);line-height:1.8;">
        <strong>Alur selanjutnya:</strong><br>
        1. Mahasiswa mengajukan judul di <span class="font-mono">/mahasiswa/pengajuan</span><br>
        2. Koordinator menyetujui & menetapkan pembimbing di <span class="font-mono">/koordinator/penetapan</span><br>
        3. Skripsi aktif terbentuk, lalu halaman Detail & riwayat revisi bisa dibuka.
    </div>
</div>
@endsection
