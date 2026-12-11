@extends('layouts.app', ['role' => $role])

@section('title', '02 - Edit Profil & Bidang Keahlian — SIMBIRA UPI')
@section('header_title', 'Edit Profil & Bidang Keahlian')

@section('content')
<div class="split-profile">
    <div class="bento-card" style="display:flex;flex-direction:column;align-items:center;gap:16px;text-align:center;">
        <div class="avatar-circle avatar-lg" style="background:var(--pastel-lavender-bg);color:var(--pastel-lavender-text);">HW</div>
        <div class="h-section">Dr. Hendra Wijaya, M.Kom.</div>
        <span class="status-pill pill-acc">Dosen Pembimbing Aktif</span>

        <div class="bento-subcard" style="width:100%;text-align:left;display:flex;flex-direction:column;gap:8px;font-size:13px;">
            <div class="text-sec">NIP: 198503122010121001</div>
            <div class="text-sec">Prodi: Pendidikan Ilmu Komputer</div>
            <div style="font-weight:600;">Beban Bimbingan: 11 / 12 Mhs</div>
        </div>
    </div>

    <form class="bento-card" style="display:flex;flex-direction:column;gap:22px;" onsubmit="return false;">
        <div>
            <h2 class="h-section" style="margin-bottom:14px;">Informasi Kontak (WhatsApp &amp; Email)</h2>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="waInput">No. WhatsApp Aktif</label>
                    <input id="waInput" type="text" class="bento-input" value="+62 812-2345-6789">
                </div>
                <div class="form-group">
                    <label class="form-label" for="emailInput">Email UPI</label>
                    <input id="emailInput" type="email" class="bento-input" value="hendra.wijaya@upi.edu">
                </div>
            </div>
        </div>

        <div class="bento-subcard" style="display:flex;flex-direction:column;gap:12px;">
            <div>
                <div style="font-size:16px;font-weight:600;">Tag Bidang Keahlian (Khusus Role Dosen)</div>
                <p class="text-sec" style="font-size:13px;margin-top:4px;">Pilih bidang keahlian pembimbingan untuk pencocokan otomatis pengajuan judul mahasiswa.</p>
            </div>
            <div class="filter-pills">
                <button type="button" class="filter-pill active" data-chip-toggle data-chip-name="Game Development">✓  Game Development</button>
                <button type="button" class="filter-pill active" data-chip-toggle data-chip-name="Sistem Informasi">✓  Sistem Informasi</button>
                <button type="button" class="filter-pill active" data-chip-toggle data-chip-name="AI/Data">✓  AI/Data</button>
                <button type="button" class="filter-pill" data-chip-toggle data-chip-name="Multimedia">+  Multimedia</button>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:12px;">
            <a href="{{ route('dosen.dashboard') }}" class="btn-pill btn-soft">Batal</a>
            <button type="submit" class="btn-pill btn-orange" data-demo-toast="Profil & tag keahlian berhasil disimpan.">Simpan Profil</button>
        </div>
    </form>
</div>
@endsection
