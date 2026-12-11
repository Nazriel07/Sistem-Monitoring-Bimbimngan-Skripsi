@extends('layouts.app', ['role' => 'dosen'])

@section('title', '06 - Dosen: Dashboard Monitoring Bimbingan — SIMBIRA UPI')
@section('header_title', 'Dashboard Monitoring Bimbingan')

@section('content')
{{-- Banner Alert Pengingat --}}
<div class="grid-2">
    <div class="bento-alert-banner" style="background:var(--status-warn-bg);">
        <div>
            <div style="font-size:13px;font-weight:700;color:var(--status-warn-text);">⏰ Pengingat Tenggat H-1 &amp; Hari H</div>
            <div style="font-size:13px;font-weight:500;color:var(--status-warn-text);margin-top:2px;">H-1 Bab 3 (Budi Santoso) • Hari H Bab 2 (Nadia Putri)</div>
        </div>
        <a href="{{ route('dosen.detail', ['nim' => '2104821']) }}" class="btn-pill btn-dark btn-pill-sm">Cek Revisi</a>
    </div>

    <div class="bento-alert-banner" style="background:var(--status-crit-bg);">
        <div>
            <div style="font-size:13px;font-weight:700;color:var(--status-crit-text);">🚨 Tidak Bimbingan &gt; 1 Bulan</div>
            <div style="font-size:13px;font-weight:500;color:var(--status-crit-text);margin-top:2px;">Dimas Kusuma (38 hari pasif) &amp; Fajar N. (32 hari pasif).</div>
        </div>
        <a href="https://wa.me/6281223456789?text=Halo%20Dimas,%20mohon%20segera%20konfirmasi%20progres%20bimbingan%20skripsi%20Anda." target="_blank" class="btn-pill btn-danger-solid btn-pill-sm">WhatsApp Cepat</a>
    </div>
</div>

{{-- Tabel Bento Daftar Mahasiswa Bimbingan --}}
<div class="bento-card" style="display:flex;flex-direction:column;gap:16px;">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <div class="filter-pills">
            <button type="button" class="filter-pill active" data-status-filter="all">Semua (12)</button>
            <button type="button" class="filter-pill" data-status-filter="aktif">Aktif</button>
            <button type="button" class="filter-pill" data-status-filter="revisi">Revisi H-1</button>
            <button type="button" class="filter-pill" data-status-filter="pasif">Pasif &gt;1 Bulan</button>
            <button type="button" class="filter-pill" data-status-filter="prasidang">Pra-Sidang</button>
        </div>
        <span class="text-sec" style="font-size:12px;font-weight:500;">Menampilkan 4 mahasiswa prioritas</span>
    </div>

    <div class="table-wrap">
        <table class="bento-table">
            <thead>
                <tr>
                    <th style="width:190px;">Mahasiswa &amp; Angkatan</th>
                    <th style="width:160px;">Pembimbing Pendamping</th>
                    <th style="width:180px;">Progres Bab</th>
                    <th>Aktivitas Terkini</th>
                    <th style="width:140px;">Status</th>
                    <th style="width:110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr data-student-row data-student-status="revisi">
                    <td>
                        <div style="font-weight:600;">Budi Santoso</div>
                        <div class="text-sec" style="font-size:12px;">2104821 • Angkatan 2021</div>
                    </td>
                    <td class="text-sec" style="font-size:13px;">Rina Novita, M.T.</td>
                    <td>
                        <div style="font-size:12px;font-weight:600;margin-bottom:5px;">Bab 3 (65%)</div>
                        <div class="striped-track striped-track-sm"><div class="striped-fill" style="width:65%;"></div></div>
                    </td>
                    <td class="text-sec" style="font-size:13px;">Revisi uji validitas angket sekolah</td>
                    <td><span class="status-pill pill-warn">Revisi H-1</span></td>
                    <td><a href="{{ route('dosen.detail', ['nim' => '2104821']) }}" class="btn-pill btn-dark btn-pill-sm">Detail →</a></td>
                </tr>
                <tr data-student-row data-student-status="pasif">
                    <td>
                        <div style="font-weight:600;">Dimas Kusuma</div>
                        <div class="text-sec" style="font-size:12px;">2103319 • Angkatan 2021</div>
                    </td>
                    <td class="text-sec" style="font-size:13px;">Siti Rahma, M.Cs.</td>
                    <td>
                        <div style="font-size:12px;font-weight:600;margin-bottom:5px;">Bab 2 (35%)</div>
                        <div class="striped-track striped-track-sm"><div class="striped-fill striped-fill-red" style="width:35%;"></div></div>
                    </td>
                    <td style="font-size:13px;font-weight:500;color:var(--status-crit-text);">Tidak ada log bimbingan 38 hari terakhir</td>
                    <td><span class="status-pill pill-crit">Hilang &gt;1 Bulan</span></td>
                    <td><a href="{{ route('dosen.detail', ['nim' => '2103319']) }}" class="btn-pill btn-soft btn-pill-sm">Detail →</a></td>
                </tr>
                <tr data-student-row data-student-status="prasidang">
                    <td>
                        <div style="font-weight:600;">Aulia Rahman</div>
                        <div class="text-sec" style="font-size:12px;">2201904 • Angkatan 2022</div>
                    </td>
                    <td class="text-sec" style="font-size:13px;">Rina Novita, M.T.</td>
                    <td>
                        <div style="font-size:12px;font-weight:600;margin-bottom:5px;">Bab 5 (100%)</div>
                        <div class="striped-track striped-track-sm"><div class="striped-fill striped-fill-green" style="width:100%;"></div></div>
                    </td>
                    <td class="text-sec" style="font-size:13px;">Naskah lengkap &amp; siap daftar pra-sidang</td>
                    <td><span class="status-pill pill-acc">Siap Pra-Sidang</span></td>
                    <td><a href="{{ route('dosen.detail', ['nim' => '2201904']) }}" class="btn-pill btn-soft btn-pill-sm">Detail →</a></td>
                </tr>
                <tr data-student-row data-student-status="aktif">
                    <td>
                        <div style="font-weight:600;">Raka Pratama</div>
                        <div class="text-sec" style="font-size:12px;">2205110 • Angkatan 2022</div>
                    </td>
                    <td class="text-sec" style="font-size:13px;">Rina Novita, M.T.</td>
                    <td>
                        <div style="font-size:12px;font-weight:600;margin-bottom:5px;">Bab 3 (72%)</div>
                        <div class="striped-track striped-track-sm"><div class="striped-fill" style="width:72%;"></div></div>
                    </td>
                    <td class="text-sec" style="font-size:13px;">Pengambilan data di SMAN 5 Bandung</td>
                    <td><span class="status-pill pill-info">Penelitian Lapangan</span></td>
                    <td><a href="{{ route('dosen.detail', ['nim' => '2205110']) }}" class="btn-pill btn-soft btn-pill-sm">Detail →</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
