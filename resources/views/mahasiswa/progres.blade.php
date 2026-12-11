@extends('layouts.app', ['role' => 'mahasiswa'])

@section('title', '05 - Mahasiswa: Progres Bimbingan & Riwayat — SIMBIRA UPI')
@section('header_title', 'Progres Bimbingan & Riwayat Revisi')

@section('content')
<div class="split-eduway">
    {{-- Kolom Tengah (Referensi EduWay): Progres Bimbingan --}}
    <form class="bento-card" style="display:flex;flex-direction:column;gap:18px;" onsubmit="return false;">
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <h2 class="h-section">Progres Bimbingan Skripsi</h2>
            <span style="font-size:18px;font-weight:700;color:var(--accent);">72% Selesai</span>
        </div>

        <div class="filter-pills">
            <span class="status-pill pill-acc">✓ Bab 1–2</span>
            <button type="button" class="filter-pill active">Bab 3 • Penelitian</button>
            <button type="button" class="filter-pill">Bab 4–5</button>
            <button type="button" class="filter-pill">Pra-Sidang</button>
        </div>

        {{-- Diagonal Striped Progress Bar --}}
        <div class="striped-track">
            <div class="striped-fill" style="width:72%;"></div>
        </div>

        <div class="form-group">
            <label class="form-label" for="gdocsLink">Tautan Google Docs Draf Skripsi</label>
            <div class="bento-subcard" style="height:48px;padding:0 16px;display:flex;align-items:center;justify-content:space-between;gap:12px;">
                <input id="gdocsLink" type="url" value="https://docs.google.com/document/d/1xK9m-skripsi-raka/edit" style="flex:1;background:transparent;border:none;outline:none;font-size:13px;">
                <span style="font-size:12px;font-weight:600;color:var(--status-acc-text);white-space:nowrap;">Terhubung ✓</span>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="aktTerkini">Catatan Aktivitas Terkini</label>
            <textarea id="aktTerkini" class="bento-input" style="min-height:190px;">Sedang pengambilan data penelitian di sekolah (SMAN 5 Bandung) &amp; rekap hasil uji validitas instrumen siswa kelas VIII.</textarea>
        </div>

        <button type="submit" class="btn-pill btn-dark btn-pill-lg" style="width:100%;" data-demo-toast="Progres bimbingan & pengajuan pertemuan tersimpan.">
            Simpan Progres &amp; Ajukan Pertemuan
        </button>
    </form>

    {{-- Kolom Kanan: Pastel Catatan Revisi + Riwayat Pertemuan --}}
    <div style="display:flex;flex-direction:column;gap:18px;">
        <div class="bento-card" style="display:flex;flex-direction:column;gap:14px;">
            <h2 class="h-section">Catatan Revisi Dosen Terbaru</h2>

            <div class="grid-2" style="gap:12px;">
                <div class="pastel-lime" style="display:flex;flex-direction:column;gap:8px;">
                    <div style="font-size:11px;font-weight:700;">PEMBIMBING 1 • DR. HENDRA</div>
                    <div style="font-size:13px;font-weight:600;line-height:18px;">Perbaiki uji validitas angket &amp; alur Bab 3.4.</div>
                    <div style="font-size:11px;font-weight:700;">Deadline: 12 Des (H-1)</div>
                </div>

                <div class="pastel-lavender" style="display:flex;flex-direction:column;gap:8px;">
                    <div style="font-size:11px;font-weight:700;">PEMBIMBING 2 • RINA NOVITA</div>
                    <div style="font-size:13px;font-weight:600;line-height:18px;">Lengkapi lampiran izin observasi sekolah.</div>
                    <div style="font-size:11px;font-weight:700;">Status: ACC Selesai ✓</div>
                </div>
            </div>
        </div>

        <div class="bento-card" style="display:flex;flex-direction:column;gap:12px;">
            <h2 class="h-section">Riwayat &amp; Jadwal Pertemuan</h2>

            <div class="bento-row" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="avatar-circle" style="width:36px;height:36px;background:var(--pastel-lime-bg);color:var(--pastel-lime-text);">HW</div>
                    <div>
                        <div style="font-size:13px;font-weight:600;">Bab 3 • Uji Validitas Angket</div>
                        <div class="text-sec" style="font-size:12px;">10 Des 2026 • Dr. Hendra Wijaya</div>
                    </div>
                </div>
                <span class="status-pill pill-warn">Revisi H-1</span>
            </div>

            <div class="bento-row" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="avatar-circle" style="width:36px;height:36px;background:var(--pastel-lavender-bg);color:var(--pastel-lavender-text);">RN</div>
                    <div>
                        <div style="font-size:13px;font-weight:600;">Penelitian Lapangan SMAN 5</div>
                        <div class="text-sec" style="font-size:12px;">25 Nov 2026 • Rina Novita, M.T.</div>
                    </div>
                </div>
                <span class="status-pill pill-acc">ACC Selesai</span>
            </div>

            <div class="bento-row" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="avatar-circle" style="width:36px;height:36px;background:var(--pastel-lime-bg);color:var(--pastel-lime-text);">HW</div>
                    <div>
                        <div style="font-size:13px;font-weight:600;">Bab 2 • Kajian Pustaka SINTA 2</div>
                        <div class="text-sec" style="font-size:12px;">10 Nov 2026 • Dr. Hendra Wijaya</div>
                    </div>
                </div>
                <span class="status-pill pill-acc">ACC Selesai</span>
            </div>
        </div>
    </div>
</div>
@endsection
