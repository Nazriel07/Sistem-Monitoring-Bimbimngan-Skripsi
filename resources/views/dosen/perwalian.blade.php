@extends('layouts.app', ['role' => 'dosen'])

@section('title', 'Dosen Wali: Mahasiswa Perwalian — MOBKRIP')

@section('content')
<div class="v-page-header">
    <div>
        <h1 class="v-h2">Mahasiswa Perwalian Saya</h1>
        <p class="v-sub" style="margin-top:4px;">Data mahasiswa yang berada dalam perwalian {{ $dosen->fullName() }}.</p>
    </div>
</div>

<div class="v-table-card">
    <div class="v-table-wrap">
        <table class="v-table">
            <thead>
                <tr>
                    <th>Mahasiswa &amp; NIM</th>
                    <th>Angkatan</th>
                    <th>Pembimbing 1 &amp; 2</th>
                    <th>Tahap Saat Ini</th>
                    <th>Status</th>
                    <th>Update Terakhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mapped as $row)
                    <tr>
                        <td>
                            <div style="font-weight:600;">{{ $row->nama }}</div>
                            <div class="font-mono" style="font-size:12px;color:var(--v-text-sec);">{{ $row->nim }}</div>
                        </td>
                        <td class="font-mono">{{ $row->angkatan }}</td>
                        <td>{{ $row->pembimbing }}</td>
                        <td>{{ $row->tahap }}</td>
                        <td><span class="v-chip {{ $row->statusClass }}">{{ $row->statusLabel }}</span></td>
                        <td class="font-mono" style="font-size:12px;">{{ $row->updated }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:24px;color:var(--v-text-sec);">Belum ada mahasiswa dalam perwalian Anda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
