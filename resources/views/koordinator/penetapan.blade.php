@extends('layouts.app', ['role' => 'koordinator'])

@section('title', '08 - Koordinator: Ploting Pembimbing & Kuota — MOBKRIP')
@section('breadcrumb', 'Koordinator Skripsi  /  Ploting Pembimbing & Kuota')

@section('content')
<div class="v-page-header">
    <div>
        <h1 class="v-h2">Ploting Pembimbing &amp; Distribusi Kuota</h1>
        <p class="v-sub" style="margin-top:4px;">Verifikasi kelayakan judul (Setujui / Minta Perbaikan), lalu ploting P1 &amp; P2 secara merata.</p>
    </div>
    <span class="v-chip v-chip-info font-mono" style="font-size:12px;">{{ $queue->count() }} ANTREAN PENGAJUAN JUDUL</span>
</div>

{{-- Widget Proporsi Kuota Bimbingan per Tahun --}}
<div class="v-card" style="padding:20px 24px;display:flex;flex-direction:column;gap:14px;">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <h2 class="v-h4">Proporsi Kuota Bimbingan per Tahun</h2>
    </div>

    <div class="v-grid-4" style="gap:14px;">
        @foreach ($bebanDosen as $bd)
            @php
                $kuotaMax = max(1, (int) $bd->kuota_bimbingan_default);
                $aktif = (int) $bd->total_bimbingan_aktif;
                $sisaLama = (int) $bd->sisa_angkatan_lama_aktif;
                $baru = max(0, $aktif - $sisaLama);
                $pct = min(100, (int) round(($aktif / $kuotaMax) * 100));
                $isIdeal = $pct < 75;
            @endphp
            <div class="v-subbox" style="display:flex;flex-direction:column;gap:8px;padding:12px 14px;">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                    <span style="font-size:13px;font-weight:600;">{{ $bd->nama_dosen }}</span>
                    <span class="font-mono" style="font-size:13px;font-weight:600;color:{{ $isIdeal ? 'var(--v-sage)' : 'var(--status-warn-text)' }};">
                        {{ $aktif }}/{{ $kuotaMax }}
                    </span>
                </div>
                <div style="height:8px;border-radius:4px;background:var(--v-border);overflow:hidden;">
                    <div style="width:{{ $pct }}%;height:100%;background:{{ $isIdeal ? 'var(--v-sage)' : '#EAB308' }};border-radius:4px;"></div>
                </div>
                <div class="font-mono" style="font-size:11px;color:{{ $isIdeal ? 'var(--v-sage)' : 'var(--v-text-sec)' }};">
                    Kuota tersedia: {{ max(0, $kuotaMax - $aktif) }} {{ $isIdeal ? '(Ideal)' : '' }}
                </div>
                <form action="{{ route('koordinator.kuota.update', $bd->dosen_id) }}" method="POST" style="display:flex;align-items:center;gap:6px;margin-top:2px;">
                    @csrf
                    <input type="number" name="kuota_maksimal" min="1" max="40" value="{{ $kuotaMax }}" class="v-input font-mono" style="height:28px;width:66px;font-size:12px;padding:0 6px;" aria-label="Kuota {{ $bd->nama_dosen }}">
                    <button type="submit" class="v-btn v-btn-secondary v-btn-sm" style="height:28px;font-size:11px;padding:0 10px;">Simpan Kuota</button>
                </form>
            </div>
        @endforeach
    </div>
</div>

{{-- Tabel Antrean Pengajuan Judul --}}
<div class="v-table-card">
    <div class="v-table-wrap">
        <table class="v-table">
            <thead>
                <tr>
                    <th style="width:190px;">Mahasiswa &amp; NIM</th>
                    <th>Judul Diajukan</th>
                    <th style="width:190px;">Preferensi &amp; Keahlian</th>
                    <th style="width:165px;">Surat Rekomendasi</th>
                    <th style="width:240px;">Assign P1 &amp; P2</th>
                    <th style="width:205px;">Aksi Verifikasi &amp; SK</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($queue as $pj)
                    <tr>
                        <td>
                            <div style="font-weight:600;">
                                {{ $pj->mahasiswa->nama_mahasiswa }} • <span class="font-mono">{{ $pj->mahasiswa->nim }}</span>
                            </div>
                            @if ($pj->status_verifikasi === 'revisi_judul')
                                <div style="margin-top:6px;">
                                    <span class="v-chip v-chip-warn">MENUNGGU PERBAIKAN MHS</span>
                                </div>
                            @endif
                        </td>
                        <td style="font-size:13px;line-height:1.4;">{{ $pj->judul_skripsi }}</td>
                        <td>
                            <div style="font-size:13px;font-weight:500;">P1: {{ $pj->preferensiPembimbing1?->fullName() ?? 'Belum Memilih' }}</div>
                            @if ($pj->bidangKeahlian)
                                <span class="v-chip v-chip-acc" style="margin-top:6px;">{{ $pj->bidangKeahlian->nama_keahlian }}</span>
                            @endif
                        </td>
                        <td>
                            @if ($pj->file_surat_rekomendasi)
                                <a href="{{ asset('storage/' . $pj->file_surat_rekomendasi) }}" target="_blank" class="v-chip v-chip-info font-mono">
                                    {{ basename($pj->file_surat_rekomendasi) }} ↗
                                </a>
                            @else
                                <span style="font-size:12px;color:var(--v-text-sec);">— (Opsional kosong)</span>
                            @endif
                        </td>
                        <td>
                            <form id="approveForm-{{ $pj->id }}" action="{{ route('koordinator.penetapan.approve', $pj->id) }}" method="POST" style="display:flex;flex-direction:column;gap:6px;">
                                @csrf
                                <select name="pembimbing_1_id" class="v-select" style="height:32px;font-size:12px;padding:0 10px;" required>
                                    @foreach ($allDosen as $d)
                                        @php $cnt = $bebanMap[$d->id]->total_bimbingan_aktif ?? 0; @endphp
                                        <option value="{{ $d->id }}" {{ (string) $pj->preferensi_pembimbing_1_id === (string) $d->id ? 'selected' : '' }}>
                                            P1: {{ $d->fullName() }} ({{ $cnt }}/{{ $d->kuota_bimbingan_default }})
                                        </option>
                                    @endforeach
                                </select>
                                <select name="pembimbing_2_id" class="v-select" style="height:32px;font-size:12px;padding:0 10px;">
                                    <option value="">-- Pilih Pembimbing 2 --</option>
                                    @foreach ($allDosen as $d)
                                        @php $cnt = $bebanMap[$d->id]->total_bimbingan_aktif ?? 0; @endphp
                                        <option value="{{ $d->id }}" {{ (string) $pj->preferensi_pembimbing_2_id === (string) $d->id ? 'selected' : '' }}>
                                            P2: {{ $d->fullName() }} ({{ $cnt }}/{{ $d->kuota_bimbingan_default }})
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td>
                            <div style="display:flex;flex-direction:column;gap:6px;">
                                <button type="submit" form="approveForm-{{ $pj->id }}" class="v-btn v-btn-primary v-btn-sm" style="height:36px;width:100%;">
                                    Tetapkan &amp; Terbitkan SK
                                </button>
                                <button type="button" class="v-btn v-btn-danger v-btn-sm" style="height:32px;width:100%;" onclick="document.getElementById('revBox-{{ $pj->id }}').style.display='flex';">
                                    Minta Perbaikan Judul
                                </button>
                                <form id="revBox-{{ $pj->id }}" action="{{ route('koordinator.penetapan.revisi', $pj->id) }}" method="POST" style="display:none;flex-direction:column;gap:6px;margin-top:4px;">
                                    @csrf
                                    <input type="text" name="catatan_koordinator" class="v-input" style="height:32px;font-size:12px;" placeholder="Alasan perbaikan..." required>
                                    <button type="submit" class="v-btn v-btn-secondary v-btn-sm" style="height:30px;">Kirim Catatan</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:var(--v-text-sec);padding:24px;">Semua pengajuan judul telah diproses dan ditetapkan pembimbingnya.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
