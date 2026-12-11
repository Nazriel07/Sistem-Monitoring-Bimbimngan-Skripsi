@extends('layouts.app', ['role' => 'koordinator'])

@section('title', '08 - Koordinator: Ploting Pembimbing & Beban Kerja — SIMBIRA UPI')
@section('header_title', 'Ploting Pembimbing & Proporsi Beban Kerja')

@section('content')
{{-- Statistik Proporsi Beban Dosen --}}
<div class="bento-card" style="padding:20px 24px;display:flex;flex-direction:column;gap:14px;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <h2 style="font-size:16px;font-weight:600;">Proporsi Beban Bimbingan Dosen per Tahun (Akumulasi Sisa Lama + Baru)</h2>
        <div class="text-sec" style="font-size:12px;font-weight:500;">
            <span style="color:#F59E0B;">■</span> Angkatan Lama (2021–2022) &nbsp;&nbsp;
            <span style="color:#EA580C;">■</span> Angkatan Baru (2023)
        </div>
    </div>

    <div class="grid-4">
        <div class="bento-subcard" style="display:flex;flex-direction:column;gap:8px;padding:14px;">
            <div style="font-weight:600;">Dr. Hendra Wijaya</div>
            <div style="height:10px;border-radius:999px;background:var(--border-color);overflow:hidden;display:flex;gap:2px;">
                <div style="width:42%;background:#F59E0B;"></div>
                <div style="width:50%;background:#EA580C;"></div>
            </div>
            <div style="font-size:12px;font-weight:600;color:var(--status-warn-text);">5 Lama + 6 Baru = 11 / 12 Kuota</div>
        </div>

        <div class="bento-subcard" style="display:flex;flex-direction:column;gap:8px;padding:14px;">
            <div style="font-weight:600;">Rina Novita, M.T.</div>
            <div style="height:10px;border-radius:999px;background:var(--border-color);overflow:hidden;display:flex;gap:2px;">
                <div style="width:25%;background:#F59E0B;"></div>
                <div style="width:42%;background:#EA580C;"></div>
            </div>
            <div style="font-size:12px;font-weight:600;color:var(--status-acc-text);">3 Lama + 5 Baru = 8 / 12 Kuota</div>
        </div>

        <div class="bento-subcard" style="display:flex;flex-direction:column;gap:8px;padding:14px;">
            <div style="font-weight:600;">Siti Rahma, M.Cs.</div>
            <div style="height:10px;border-radius:999px;background:var(--border-color);overflow:hidden;display:flex;gap:2px;">
                <div style="width:17%;background:#F59E0B;"></div>
                <div style="width:33%;background:#EA580C;"></div>
            </div>
            <div style="font-size:12px;font-weight:600;color:var(--status-acc-text);">2 Lama + 4 Baru = 6 / 12 Kuota</div>
        </div>

        <div class="bento-subcard" style="background:var(--status-crit-bg);border:none;display:flex;flex-direction:column;gap:8px;padding:14px;">
            <div style="font-weight:700;color:var(--status-crit-text);">Dr. Agus Setiawan, M.Pd.</div>
            <div style="height:10px;border-radius:999px;background:rgba(255,255,255,0.5);overflow:hidden;display:flex;gap:2px;">
                <div style="width:50%;background:#F59E0B;"></div>
                <div style="width:50%;background:#B91C1C;"></div>
            </div>
            <div style="font-size:12px;font-weight:700;color:var(--status-crit-text);">6 Lama + 6 Baru = 12 / 12 (Penuh)</div>
        </div>
    </div>
</div>

{{-- Antrean Pengajuan Judul & Penetapan SK --}}
<div class="bento-card" style="display:flex;flex-direction:column;gap:14px;">
    <div style="display:flex;align-items:center;justify-content:space-between;">
        <h2 class="h-section">Antrean Pengajuan Judul &amp; Penetapan SK Otomatis</h2>
        <span class="status-pill pill-info">6 Pengajuan Menunggu Ploting</span>
    </div>

    <div class="bento-subcard queue-row" style="border-color:var(--accent);">
        <div>
            <div style="font-weight:600;">Raka Pratama (2205110) • Angkatan 2022</div>
            <div class="text-sec" style="font-size:13px;margin-top:4px;">Pengembangan Gim Edukasi Matematika Adaptif Berbasis Gamifikasi</div>
        </div>
        <div>
            <div style="font-size:12px;font-weight:500;">Pref: Hendra W. &amp; Siti R.</div>
            <span class="status-pill pill-acc" style="font-size:11px;margin-top:6px;">Cocok 95% (Game Dev)</span>
        </div>
        <div>
            <button type="button" class="status-pill pill-info" style="border:none;cursor:pointer;" data-demo-toast="Membuka Surat Rekomendasi_Raka.pdf">📄 Rekomendasi.pdf</button>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px;">
            <select class="bento-input" style="height:32px;font-size:12px;padding:0 12px;">
                <option>P1: Dr. Hendra Wijaya</option>
                <option>P1: Rina Novita, M.T.</option>
            </select>
            <select class="bento-input" style="height:32px;font-size:12px;padding:0 12px;">
                <option>P2: Siti Rahma, M.Cs.</option>
                <option>P2: Rina Novita, M.T.</option>
            </select>
        </div>
        <button type="button" class="btn-pill btn-orange btn-pill-sm" style="height:40px;" data-demo-toast="Pembimbing ditetapkan & SK resmi diterbitkan.">Tetapkan &amp; Terbit SK</button>
    </div>

    <div class="bento-subcard queue-row">
        <div>
            <div style="font-weight:600;">Nadia Putri (2301124) • Angkatan 2023</div>
            <div class="text-sec" style="font-size:13px;margin-top:4px;">Model Prediksi Kelulusan Tepat Waktu Menggunakan XGBoost</div>
        </div>
        <div>
            <div class="text-sec" style="font-size:12px;font-weight:500;">Pref: Rina N. &amp; Agus S.</div>
            <span class="status-pill pill-info" style="font-size:11px;margin-top:6px;">Cocok 88% (AI/Data)</span>
        </div>
        <div>
            <span class="status-pill" style="background:var(--bg-surface);border:1px solid var(--border-color);color:var(--text-secondary);">Tanpa Lampiran</span>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px;">
            <select class="bento-input" style="height:32px;font-size:12px;padding:0 12px;">
                <option>P1: Rina Novita, M.T.</option>
            </select>
            <select class="bento-input" style="height:32px;font-size:12px;padding:0 12px;background:var(--status-warn-bg);color:var(--status-warn-text);font-weight:600;">
                <option>P2: Pilih Alternatif ▾</option>
                <option>P2: Siti Rahma, M.Cs.</option>
            </select>
        </div>
        <button type="button" class="btn-pill btn-dark btn-pill-sm" style="height:40px;" data-demo-toast="Pilih Pembimbing 2 alternatif terlebih dahulu.">Tetapkan &amp; Terbit SK</button>
    </div>
</div>
@endsection
