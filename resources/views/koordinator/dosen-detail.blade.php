@extends('layouts.app', ['role' => 'koordinator'])

@section('title', 'Koordinator: Mahasiswa Bimbingan — MOBKRIP')

@section('content')
<div class="v-page-header">
    <div>
        <h1 class="v-h2">{{ $dosen->fullName() }}</h1>
        <p class="v-sub" style="margin-top:4px;">Mahasiswa yang ditetapkan sebagai bimbingan dosen ini.</p>
    </div>
    <a href="{{ route('koordinator.dosen') }}" class="v-btn v-btn-secondary">Kembali ke Daftar Dosen</a>
</div>

<div class="v-table-card">
    <div class="v-table-wrap">
        <table class="v-table">
            <thead>
                <tr>
                    <th>Mahasiswa &amp; NIM</th>
                    <th>Judul Skripsi</th>
                    <th>Peran Dosen</th>
                    <th>Tahap</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($skripsiList as $skripsi)
                    @php
                        $peran = [];
                        if ((int) $skripsi->pembimbing_1_id === (int) $dosen->id) $peran[] = 'Pembimbing 1';
                        if ((int) $skripsi->pembimbing_2_id === (int) $dosen->id) $peran[] = 'Pembimbing 2';
                    @endphp
                    <tr>
                        <td>
                            <div style="font-weight:600;">{{ $skripsi->mahasiswa->nama_mahasiswa }}</div>
                            <div class="font-mono" style="font-size:12px;color:var(--v-text-sec);">{{ $skripsi->mahasiswa->nim }}</div>
                        </td>
                        <td>{{ $skripsi->judul_final }}</td>
                        <td><span class="v-chip v-chip-neutral">{{ implode(' & ', $peran) }}</span></td>
                        <td>{{ $skripsi->tahap_saat_ini }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;color:var(--v-text-sec);padding:24px;">Belum ada mahasiswa bimbingan aktif untuk dosen ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
