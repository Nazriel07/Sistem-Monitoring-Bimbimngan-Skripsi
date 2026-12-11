@extends('layouts.app', ['role' => 'kaprodi'])

@section('title', '09 - Kaprodi & Dosen Wali: Overview Angkatan — MOBKRIP')
@section('breadcrumb', 'Kaprodi & Dosen Wali  /  Overview Angkatan (Read-Only)')

@section('content')
<div class="v-page-header">
    <div>
        <h1 class="v-h2">Overview Progres Angkatan &amp; Perwalian</h1>
        <p class="v-sub" style="margin-top:4px;">Pantau rekap status bimbingan seluruh angkatan dan mahasiswa perwalian secara read-only.</p>
    </div>
    <span class="v-chip v-chip-neutral">MODE READ-ONLY (PEMANTAUAN)</span>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;">
    <div class="v-filter-row">
        <span style="font-size:12px;font-weight:600;letter-spacing:0.5px;color:var(--v-text-sec);">ANGKATAN:</span>
        <button type="button" class="v-filter-chip active" data-filter-angkatan="all">SEMUA</button>
        @foreach (['2020', '2021', '2022', '2023', '2024', '2025'] as $angk)
            <button type="button" class="v-filter-chip font-mono" data-filter-angkatan="{{ $angk }}">{{ $angk }}</button>
        @endforeach
    </div>

    <button type="button" id="filterWaliToggle" class="v-check-chip" data-checkbox-toggle style="border-color:var(--v-navy);">
        <span class="v-checkbox-box"></span>
        <span>Tampilkan Hanya Mahasiswa Perwalian Saya ({{ $perwalianCount }})</span>
    </button>
</div>

{{-- 4 KPI Cards (padding: 24px, Plus Jakarta Sans 32px Bold) --}}
<div class="v-grid-4">
    <div class="v-card" style="display:flex;flex-direction:column;gap:8px;">
        <div style="font-size:12px;font-weight:600;letter-spacing:0.5px;color:var(--v-text-sec);">TOTAL MAHASISWA SKRIPSI</div>
        <div class="v-h1">{{ $stats['total'] }}</div>
        <div class="font-mono" style="font-size:12px;color:var(--v-text-sec);">Terdata di Database</div>
    </div>

    <div class="v-card" style="display:flex;flex-direction:column;gap:8px;">
        <div style="font-size:12px;font-weight:600;letter-spacing:0.5px;color:var(--v-text-sec);">BIMBINGAN AKTIF</div>
        <div class="v-h1" style="color:var(--v-sage);">{{ $stats['aktif'] }}</div>
        <div style="font-size:12px;font-weight:500;color:var(--v-sage);">Progres reguler berjalan</div>
    </div>

    <div class="v-card" style="display:flex;flex-direction:column;gap:8px;">
        <div style="font-size:12px;font-weight:600;letter-spacing:0.5px;color:var(--v-text-sec);">PASIF &gt; 1 BULAN</div>
        <div class="v-h1" style="color:var(--status-crit-solid);">{{ $stats['pasif'] }}</div>
        <div style="font-size:12px;font-weight:500;color:var(--status-crit-text);">Perlu koordinasi dosen wali</div>
    </div>

    <div class="v-card" style="display:flex;flex-direction:column;gap:8px;">
        <div style="font-size:12px;font-weight:600;letter-spacing:0.5px;color:var(--v-text-sec);">SIAP PRA-SIDANG</div>
        <div class="v-h1" style="color:var(--status-info-text);">{{ $stats['prasidang'] }}</div>
        <div style="font-size:12px;font-weight:500;color:var(--status-info-text);">Tahap Pra-Sidang</div>
    </div>
</div>

{{-- Tabel Rekap Progres (Read-Only) --}}
<div class="v-table-card">
    <div class="v-table-wrap">
        <table class="v-table">
            <thead>
                <tr>
                    <th style="width:190px;">Mahasiswa &amp; NIM</th>
                    <th style="width:80px;">Angk.</th>
                    <th style="width:170px;">Dosen Wali</th>
                    <th>Pembimbing 1 &amp; 2</th>
                    <th style="width:145px;">Tahap Saat Ini</th>
                    <th style="width:155px;">Status</th>
                    <th style="width:125px;">Update Terakhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mapped as $row)
                    @php $isWaliSaya = $dosenWali && (int) $row->dosen_wali_id === (int) $dosenWali->id; @endphp
                    <tr data-angkatan-row="{{ $row->angkatan }}" data-wali-saya="{{ $isWaliSaya ? '1' : '0' }}">
                        <td>
                            <div style="font-weight:500;">{{ $row->nama }}</div>
                            <div class="font-mono" style="font-size:12px;color:var(--v-text-sec);">{{ $row->nim }}</div>
                        </td>
                        <td class="font-mono" style="font-size:13px;">{{ $row->angkatan }}</td>
                        <td style="font-size:13px;color:var(--v-text-sec);">{{ $row->dosen_wali }}</td>
                        <td style="font-size:13px;">{{ $row->pembimbing }}</td>
                        <td style="font-size:13px;font-weight:500;">{{ $row->tahap }}</td>
                        <td><span class="v-chip {{ $row->statusClass }}">{{ $row->statusLabel }}</span></td>
                        <td class="font-mono" style="font-size:12px;color:{{ $row->isPasif ? 'var(--status-crit-text)' : 'var(--v-text-sec)' }};">{{ $row->updated }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:var(--v-text-sec);padding:24px;">Belum ada data mahasiswa di database.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
