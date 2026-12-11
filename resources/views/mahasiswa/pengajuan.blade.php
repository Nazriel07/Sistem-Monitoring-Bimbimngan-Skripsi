@extends('layouts.app', ['role' => 'mahasiswa'])

@section('title', '03 - Mahasiswa: Pengajuan Judul & Pembimbing — SIMBIRA UPI')
@section('header_title', 'Pengajuan Judul & Pembimbing Skripsi')

@section('content')
<div class="split-bento-right">
    {{-- Kolom Kiri: Form Pengajuan Judul --}}
    <form class="bento-card" style="display:flex;flex-direction:column;gap:16px;" onsubmit="return false;">
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <h2 class="h-section">Form Usulan Judul &amp; Preferensi Dosen</h2>
            <span class="status-pill pill-info">Pengajuan Aktif</span>
        </div>

        <div class="form-group">
            <label class="form-label" for="judulSkripsi">Judul Skripsi yang Diajukan</label>
            <input id="judulSkripsi" type="text" class="bento-input" value="Rancang Bangun Sistem Monitoring Bimbingan Skripsi Berbasis Web">
        </div>

        <div class="form-group">
            <label class="form-label" for="deskripsiSkripsi">Deskripsi Singkat &amp; Rumusan Masalah</label>
            <textarea id="deskripsiSkripsi" class="bento-input">Mengembangkan portal bimbingan skripsi terintegrasi penjadwalan rutin dosen, log revisi Google Docs, dan notifikasi tenggat H-1.</textarea>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Preferensi Pembimbing 1</label>
                <div class="bento-subcard" style="display:flex;flex-direction:column;gap:8px;padding:14px;">
                    <div style="font-weight:600;">Dr. Hendra Wijaya, M.Kom. ▾</div>
                    <div><span class="status-pill pill-info" style="font-size:11px;">Sistem Informasi • Game Dev</span></div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Preferensi Pembimbing 2</label>
                <div class="bento-subcard" style="display:flex;flex-direction:column;gap:8px;padding:14px;">
                    <div style="font-weight:600;">Rina Novita, M.T. ▾</div>
                    <div><span class="status-pill pill-acc" style="font-size:11px;">AI/Data • Software Eng</span></div>
                </div>
            </div>
        </div>

        <label class="bento-subcard dropzone-row" style="height:64px;padding:0 18px;display:flex;align-items:center;justify-content:space-between;cursor:pointer;">
            <span class="text-sec">📄 Upload PDF: Surat Rekomendasi Dosen (Opsional)</span>
            <span class="btn-pill btn-soft btn-pill-sm">Pilih File PDF</span>
            <input type="file" accept=".pdf" style="display:none;" onchange="showSimbiraToast('Surat Rekomendasi PDF siap dikirim.')">
        </label>

        <button type="submit" class="btn-pill btn-dark btn-pill-lg" style="width:100%;" data-demo-toast="Pengajuan judul berhasil dikirim ke antrean Koordinator.">
            Kirim Pengajuan Judul
        </button>
    </form>

    {{-- Kolom Kanan: Kartu Status Pastel & Unduh SK --}}
    <div class="bento-card" style="display:flex;flex-direction:column;gap:16px;">
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <h2 class="h-section">Status Penetapan ACC</h2>
            <span class="status-pill pill-acc">✓ Judul ACC</span>
        </div>

        <div class="pastel-lime">
            <div style="font-size:11px;font-weight:700;letter-spacing:0.06em;">PEMBIMBING 1 • DISETUJUI</div>
            <div style="font-size:18px;font-weight:700;margin-top:6px;">Dr. Hendra Wijaya, M.Kom.</div>
            <div style="font-size:13px;font-weight:500;margin-top:6px;">Keahlian: Sistem Informasi &amp; Game Dev</div>
        </div>

        <div class="pastel-lavender">
            <div style="font-size:11px;font-weight:700;letter-spacing:0.06em;">PEMBIMBING 2 • DISETUJUI</div>
            <div style="font-size:18px;font-weight:700;margin-top:6px;">Rina Novita, M.T.</div>
            <div style="font-size:13px;font-weight:500;margin-top:6px;">Keahlian: AI/Data &amp; Software Eng</div>
        </div>

        <div class="bento-subcard" style="display:flex;flex-direction:column;gap:12px;">
            <div class="h-card">Surat Keputusan (SK) Pembimbing</div>
            <p class="text-sec" style="font-size:13px;line-height:19px;">
                SK No. 114/UN40.A5/SK/2026 • Ditetapkan oleh Koordinator Skripsi pada 10 Okt 2026.
            </p>
            <button type="button" class="btn-pill btn-orange btn-pill-lg" style="width:100%;" data-demo-toast="Mengunduh SK_Pembimbing_220511042.pdf...">
                ⬇  Unduh Surat Keputusan (PDF)
            </button>
        </div>
    </div>
</div>
@endsection
