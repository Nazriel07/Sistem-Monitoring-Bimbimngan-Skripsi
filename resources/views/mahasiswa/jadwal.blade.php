@extends('layouts.app', ['role' => 'mahasiswa'])

@section('title', '04 - Mahasiswa: Jadwal & Booking Bimbingan — SIMBIRA UPI')
@section('header_title', 'Jadwal & Booking Bimbingan')

@section('content')
<div class="split-bento-right">
    <div style="display:flex;flex-direction:column;gap:20px;">
        <div class="bento-card" style="display:flex;flex-direction:column;gap:14px;">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <h2 class="h-section">Jadwal Ketersediaan Dosen Pembimbing</h2>
                <span class="status-pill" style="background:var(--bg-row);border:1px solid var(--border-color);color:var(--text-secondary);">Minggu 14 • Des 2026</span>
            </div>

            <div class="bento-subcard bento-alert-banner" style="border-color:var(--accent);">
                <div style="display:flex;align-items:center;gap:14px;">
                    <div class="avatar-circle avatar-md" style="background:var(--pastel-lime-bg);color:var(--pastel-lime-text);">HW</div>
                    <div>
                        <div class="h-card">Dr. Hendra Wijaya, M.Kom. (Pembimbing 1)</div>
                        <div style="font-size:13px;font-weight:600;color:var(--accent);margin-top:2px;">Setiap Sabtu • 09.00 – 12.00 WIB  •  Lab RPL / Zoom</div>
                    </div>
                </div>
                <button type="button" class="btn-pill btn-orange btn-pill-sm" onclick="document.getElementById('modalDosenRole').textContent='PEMBIMBING 1 • SABTU RUTIN'; document.getElementById('modalDosenName').textContent='Dr. Hendra Wijaya, M.Kom.';">Booking Jadwal</button>
            </div>

            <div class="bento-subcard bento-alert-banner">
                <div style="display:flex;align-items:center;gap:14px;">
                    <div class="avatar-circle avatar-md" style="background:var(--pastel-lavender-bg);color:var(--pastel-lavender-text);">RN</div>
                    <div>
                        <div class="h-card">Rina Novita, M.T. (Pembimbing 2)</div>
                        <div style="font-size:13px;font-weight:600;color:var(--status-acc-text);margin-top:2px;">Setiap Rabu • 13.00 – 15.00 WIB  •  Ruang Dosen Lt. 2</div>
                    </div>
                </div>
                <button type="button" class="btn-pill btn-dark btn-pill-sm" onclick="document.getElementById('modalDosenRole').textContent='PEMBIMBING 2 • RABU RUTIN'; document.getElementById('modalDosenName').textContent='Rina Novita, M.T.';">Booking Jadwal</button>
            </div>
        </div>

        <div class="bento-card" style="display:flex;flex-direction:column;gap:12px;">
            <h2 class="h-section">Jadwal Bimbingan Saya Minggu Ini</h2>

            <div class="bento-row" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
                <div>
                    <div style="font-weight:600;">Sabtu, 14 Des 2026 • 09.00 – 09.30 WIB</div>
                    <div class="text-sec" style="font-size:13px;margin-top:2px;">Review Bab 3 Metodologi bersama Dr. Hendra Wijaya</div>
                </div>
                <span class="status-pill pill-acc">Disetujui (ACC)</span>
            </div>

            <div class="bento-row" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
                <div>
                    <div style="font-weight:600;">Rabu, 18 Des 2026 • 13.30 – 14.00 WIB</div>
                    <div class="text-sec" style="font-size:13px;margin-top:2px;">Konsultasi instrumen observasi bersama Rina Novita, M.T.</div>
                </div>
                <span class="status-pill pill-warn">Menunggu Konfirmasi</span>
            </div>
        </div>
    </div>

    {{-- Modal Form Booking Bimbingan --}}
    <form class="bento-card" style="border-color:var(--accent);box-shadow:var(--shadow-bento);display:flex;flex-direction:column;gap:16px;" onsubmit="return false;">
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <h2 class="h-section">Modal Booking Jadwal</h2>
            <span class="text-sec" style="font-weight:600;">✕</span>
        </div>

        <div class="pastel-lime">
            <div id="modalDosenRole" style="font-size:11px;font-weight:700;">PEMBIMBING 1 • SABTU RUTIN</div>
            <div id="modalDosenName" style="font-size:15px;font-weight:700;margin-top:4px;">Dr. Hendra Wijaya, M.Kom.</div>
        </div>

        <div class="form-group">
            <label class="form-label">Tanggal Pertemuan</label>
            <select class="bento-input">
                <option>Sabtu, 14 Desember 2026</option>
                <option>Sabtu, 21 Desember 2026</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Pilih Sesi (30 Menit)</label>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;">
                <button type="button" class="filter-pill" data-session-pill style="justify-content:center;">09.00 WIB</button>
                <button type="button" class="filter-pill active" data-session-pill style="justify-content:center;">10.00 WIB</button>
                <button type="button" class="filter-pill" data-session-pill style="justify-content:center;">11.00 WIB</button>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="topikBooking">Topik Bimbingan</label>
            <textarea id="topikBooking" class="bento-input" style="min-height:110px;">Konsultasi hasil uji validitas instrumen angket &amp; skenario pengumpulan data sekolah Bab 3.</textarea>
        </div>

        <button type="submit" class="btn-pill btn-orange btn-pill-lg" style="width:100%;" data-demo-toast="Booking jadwal bimbingan berhasil dikonfirmasi.">
            Konfirmasi Booking Jadwal
        </button>
    </form>
</div>
@endsection
