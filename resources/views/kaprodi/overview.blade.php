@extends('layouts.app', ['role' => 'kaprodi'])

@section('title', '09 - Kaprodi & Dosen Wali: Overview Angkatan — SIMBIRA UPI')
@section('header_title', 'Overview Angkatan & Mahasiswa Perwalian (Read-Only)')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;">
    <div class="filter-pills">
        <button type="button" class="filter-pill active" data-filter-angkatan="all">Semua Angkatan</button>
        <button type="button" class="filter-pill" data-filter-angkatan="2021">2021</button>
        <button type="button" class="filter-pill" data-filter-angkatan="2022">2022</button>
        <button type="button" class="filter-pill" data-filter-angkatan="2023">2023</button>
    </div>

    <select class="bento-input wali-select">
        <option>Perwalian: Semua Mahasiswa Prodi (148)</option>
        <option>Hanya Mahasiswa Perwalian Saya (24)</option>
    </select>
</div>

{{-- 5 KPI Bento Cards --}}
<div class="grid-5">
    <div class="bento-card" style="padding:18px;border-radius:20px;">
        <div class="text-sec" style="font-size:12px;font-weight:600;">Total Mahasiswa</div>
        <div style="font-size:26px;font-weight:700;margin:4px 0;">148</div>
        <div class="text-sec" style="font-size:12px;">Angkatan 2021–2023</div>
    </div>

    <div class="pastel-lavender" style="padding:18px;border-radius:20px;">
        <div style="font-size:12px;font-weight:600;">Pengajuan Judul</div>
        <div style="font-size:26px;font-weight:700;margin:4px 0;">18</div>
        <div style="font-size:12px;font-weight:500;">Menunggu SK Koordinator</div>
    </div>

    <div class="bento-card" style="padding:18px;border-radius:20px;border-color:var(--accent);">
        <div class="text-sec" style="font-size:12px;font-weight:600;">Bimbingan Aktif</div>
        <div style="font-size:26px;font-weight:700;color:var(--accent);margin:4px 0;">94</div>
        <div style="font-size:12px;font-weight:500;color:var(--accent);">63.5% progres rutin</div>
    </div>

    <div style="background:var(--status-crit-bg);color:var(--status-crit-text);padding:18px;border-radius:20px;">
        <div style="font-size:12px;font-weight:600;">Pasif (&gt;1 Bulan)</div>
        <div style="font-size:26px;font-weight:700;margin:4px 0;">12</div>
        <div style="font-size:12px;font-weight:500;">Perlu atensi Dosen Wali</div>
    </div>

    <div class="pastel-lime" style="padding:18px;border-radius:20px;">
        <div style="font-size:12px;font-weight:600;">Siap Pra-Sidang</div>
        <div style="font-size:26px;font-weight:700;margin:4px 0;">24</div>
        <div style="font-size:12px;font-weight:500;">ACC Pembimbing 1 &amp; 2</div>
    </div>
</div>

{{-- Tabel Rekap Progres (Read-Only) --}}
<div class="bento-card" style="display:flex;flex-direction:column;gap:12px;">
    <div style="display:flex;align-items:center;justify-content:space-between;">
        <h2 class="h-section">Rekap Progres Mahasiswa (Read-Only)</h2>
        <span class="status-pill pill-info">Read-Only • Tanpa Input Teknis</span>
    </div>

    <div class="table-wrap">
        <table class="bento-table">
            <thead>
                <tr>
                    <th style="width:200px;">Nama &amp; Angkatan</th>
                    <th style="width:170px;">Dosen Wali (PA)</th>
                    <th>Pembimbing 1 &amp; 2</th>
                    <th style="width:180px;">Progres Bab</th>
                    <th style="width:160px;">Status Monitoring</th>
                </tr>
            </thead>
            <tbody>
                <tr data-angkatan-row="2021">
                    <td style="font-weight:600;">Dimas Kusuma (2021)</td>
                    <td class="text-sec" style="font-size:13px;">Prof. Dr. Budi S.</td>
                    <td class="text-sec" style="font-size:13px;">Hendra Wijaya • Siti Rahma</td>
                    <td style="font-size:13px;font-weight:600;">Bab 2 • 38 hari pasif</td>
                    <td><span class="status-pill pill-crit">Pasif (&gt;1 Bulan)</span></td>
                </tr>
                <tr data-angkatan-row="2022">
                    <td style="font-weight:600;">Aulia Rahman (2022)</td>
                    <td class="text-sec" style="font-size:13px;">Dr. Agus Setiawan</td>
                    <td class="text-sec" style="font-size:13px;">Hendra Wijaya • Rina Novita</td>
                    <td style="font-size:13px;font-weight:600;">Bab 5 • Lengkap (100%)</td>
                    <td><span class="status-pill pill-acc">Siap Pra-Sidang</span></td>
                </tr>
                <tr data-angkatan-row="2021">
                    <td style="font-weight:600;">Budi Santoso (2021)</td>
                    <td class="text-sec" style="font-size:13px;">Prof. Dr. Budi S.</td>
                    <td class="text-sec" style="font-size:13px;">Hendra Wijaya • Rina Novita</td>
                    <td style="font-size:13px;font-weight:600;">Bab 3 • Metodologi (65%)</td>
                    <td><span class="status-pill pill-warn">Revisi H-1</span></td>
                </tr>
                <tr data-angkatan-row="2022">
                    <td style="font-weight:600;">Raka Pratama (2022)</td>
                    <td class="text-sec" style="font-size:13px;">Rina Novita, M.T.</td>
                    <td class="text-sec" style="font-size:13px;">Hendra Wijaya • Rina Novita</td>
                    <td style="font-size:13px;font-weight:600;">Bab 3 • Penelitian (72%)</td>
                    <td><span class="status-pill pill-info">Penelitian Lapangan</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
