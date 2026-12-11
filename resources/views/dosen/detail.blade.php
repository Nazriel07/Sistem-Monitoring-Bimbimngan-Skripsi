@extends('layouts.app', ['role' => 'dosen'])

@section('title', '07 - Dosen: Detail Mahasiswa & Atur Jadwal — SIMBIRA UPI')
@section('header_title', 'Detail Mahasiswa & Atur Jadwal Rutin')

@section('content')
<div class="bento-card" style="padding:20px 24px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:14px;">
        <div class="avatar-circle avatar-md" style="background:var(--pastel-lime-bg);color:var(--pastel-lime-text);">BS</div>
        <div>
            <div style="font-size:18px;font-weight:700;">Budi Santoso  •  NIM {{ $nim }} (Angkatan 2021)</div>
            <div class="text-sec" style="font-size:13px;margin-top:2px;">Klasifikasi Minat Bakat Siswa SMA Berbasis Machine Learning  •  Pendamping: Rina Novita, M.T.</div>
        </div>
    </div>

    <div style="display:flex;align-items:center;gap:10px;">
        <a href="https://wa.me/6281223456789" target="_blank" class="btn-pill btn-soft btn-pill-sm" style="height:40px;padding:0 18px;">WhatsApp</a>
        <a href="https://docs.google.com/document/d/1xK9m-skripsi-budi/edit" target="_blank" class="btn-pill btn-orange btn-pill-sm" style="height:40px;padding:0 18px;">Buka Google Docs ↗</a>
    </div>
</div>

<div class="split-bento-right">
    <div class="bento-card" style="display:flex;flex-direction:column;gap:12px;">
        <h2 class="h-section">Riwayat Lengkap Catatan Bimbingan (Bab 1 – Terbaru)</h2>

        <div class="bento-subcard" style="background:var(--status-warn-bg);border:none;display:flex;flex-direction:column;gap:6px;">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span style="font-weight:700;color:var(--status-warn-text);">Bab 3 — Metodologi • 09 Des 2026</span>
                <span style="font-size:12px;font-weight:700;color:var(--status-warn-text);">Revisi H-1 • Belum Tuntas</span>
            </div>
            <p style="font-size:13px;font-weight:500;color:var(--status-warn-text);line-height:19px;">
                Perbaiki uji validitas angket &amp; pembagian data latih 80:20 pada sub-bab 3.4 sebelum pengambilan data.
            </p>
        </div>

        <div class="bento-subcard" style="display:flex;flex-direction:column;gap:6px;">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span style="font-weight:600;">Bab 2 — Kajian Pustaka • 22 Nov 2026</span>
                <span style="font-size:12px;font-weight:600;color:var(--status-acc-text);">ACC ✓</span>
            </div>
            <p class="text-sec" style="font-size:13px;">Tinjauan literatur Random Forest vs SVM sudah lengkap dan format sitasi rapi.</p>
        </div>

        <div class="bento-subcard" style="display:flex;flex-direction:column;gap:6px;">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span style="font-weight:600;">Bab 1 — Pendahuluan • 05 Nov 2026</span>
                <span style="font-size:12px;font-weight:600;color:var(--status-acc-text);">ACC ✓</span>
            </div>
            <p class="text-sec" style="font-size:13px;">Rumusan masalah &amp; tujuan penelitian telah disetujui.</p>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:18px;">
        <form class="bento-card" style="padding:20px;display:flex;flex-direction:column;gap:12px;" onsubmit="return false;">
            <h2 style="font-size:16px;font-weight:600;">Tambah Catatan Revisi Baru</h2>
            <textarea class="bento-input" style="min-height:80px;" placeholder="Tuliskan poin revisi atau arahan perbaikan Google Docs untuk mahasiswa..."></textarea>
            <div class="form-group">
                <label class="form-label" style="font-size:13px;">📅 Target Deadline Revisi</label>
                <input type="date" class="bento-input" style="height:44px;" value="2026-12-19">
            </div>
            <button type="submit" class="btn-pill btn-dark" style="width:100%;" data-demo-toast="Catatan revisi & target deadline tersimpan.">
                Simpan Catatan &amp; Set Deadline
            </button>
        </form>

        <form class="bento-card" style="padding:20px;display:flex;flex-direction:column;gap:12px;" onsubmit="return false;">
            <h2 style="font-size:16px;font-weight:600;">Pengaturan Hari Rutin Bimbingan</h2>
            <div style="display:grid;grid-template-columns:repeat(6,1fr);gap:6px;">
                <button type="button" class="filter-pill" data-day-chip style="justify-content:center;padding:0;">Sen</button>
                <button type="button" class="filter-pill" data-day-chip style="justify-content:center;padding:0;">Sel</button>
                <button type="button" class="filter-pill" data-day-chip style="justify-content:center;padding:0;">Rab</button>
                <button type="button" class="filter-pill" data-day-chip style="justify-content:center;padding:0;">Kam</button>
                <button type="button" class="filter-pill" data-day-chip style="justify-content:center;padding:0;">Jum</button>
                <button type="button" class="filter-pill active" data-day-chip style="justify-content:center;padding:0;background:var(--accent);border-color:var(--accent);">Sab</button>
            </div>
            <div class="bento-subcard" style="height:40px;padding:0 14px;display:flex;align-items:center;justify-content:space-between;">
                <span style="font-size:13px;font-weight:500;">09.00 – 12.00 WIB • Lab RPL / Zoom</span>
                <span style="font-size:12px;font-weight:600;color:var(--status-acc-text);">Aktif</span>
            </div>
            <button type="submit" class="btn-pill btn-soft" style="width:100%;height:40px;" data-demo-toast="Hari rutin bimbingan dosen berhasil disimpan.">
                Simpan Jadwal Rutin
            </button>
        </form>
    </div>
</div>
@endsection
