@extends('layouts.app', ['role' => 'dosen'])

@section('title', '06 - Dosen: Dashboard Monitoring Bimbingan — MOBKRIP')
@section('breadcrumb', 'Dosen Pembimbing  /  Dashboard Monitoring Bimbingan')

@section('content')
<div class="v-page-header">
    <div>
        <h1 class="v-h2">Dashboard Monitoring Bimbingan</h1>
        <p class="v-sub" style="margin-top:4px;">Pantau progres bab seluruh mahasiswa bimbingan, pengingat tenggat revisi, dan status keaktifan.</p>
    </div>
    <span class="v-chip v-chip-neutral font-mono" style="font-size:12px;">TOTAL BIMBINGAN: {{ $counts['all'] }} MHS</span>
</div>

{{-- Banner Notifikasi Pengingat dari DB Views --}}
<div class="v-grid-2" style="gap:16px;">
    <div class="v-alert v-alert-warn">
        <div>
            <div style="font-size:12px;font-weight:600;letter-spacing:0.5px;color:var(--status-warn-text);">PENGINGAT TENGGAT REVISI (H-1 &amp; HARI H)</div>
            <div style="font-size:13px;font-weight:500;color:var(--v-text);margin-top:4px;">
                @if ($deadlineAlerts->isNotEmpty())
                    {{ $deadlineAlerts->map(fn ($a) => $a->nama_mahasiswa . ' (' . $a->tahap_terkait . ' • ' . \Carbon\Carbon::parse($a->tenggat_revisi)->format('d/m') . ')')->implode(' • ') }}
                @else
                    Tidak ada revisi yang jatuh tempo H-1 atau Hari H saat ini.
                @endif
            </div>
        </div>
        @if ($deadlineAlerts->isNotEmpty())
            <a href="{{ route('dosen.detail', ['nim' => $deadlineAlerts->first()->nim]) }}" class="v-btn v-btn-sm" style="background:var(--v-surface);border:1px solid var(--status-warn-border);color:var(--status-warn-text);">Tinjau</a>
        @endif
    </div>

    <div class="v-alert v-alert-err">
        <div>
            <div style="font-size:12px;font-weight:600;letter-spacing:0.5px;color:var(--status-crit-text);">TIDAK BIMBINGAN &gt; 1 BULAN ({{ $inactiveAlerts->count() }} MAHASISWA)</div>
            <div style="font-size:13px;font-weight:500;color:var(--v-text);margin-top:4px;">
                @if ($inactiveAlerts->isNotEmpty())
                    {{ $inactiveAlerts->map(fn ($p) => $p->nama_mahasiswa . ' (' . $p->hari_tidak_aktif . ' hari pasif)')->implode(' • ') }}
                @else
                    Seluruh mahasiswa bimbingan aktif dalam 30 hari terakhir.
                @endif
            </div>
        </div>
        @if ($inactiveAlerts->isNotEmpty())
            @php $firstPasif = $rows->firstWhere('isPasif', true); @endphp
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', (string) ($firstPasif->whatsapp ?? '6281200000000')) }}?text={{ urlencode('Halo ' . $inactiveAlerts->first()->nama_mahasiswa . ', mohon segera konfirmasi progres bimbingan skripsi Anda.') }}" target="_blank" class="v-btn v-btn-danger v-btn-sm">Hubungi via WhatsApp</a>
        @endif
    </div>
</div>

{{-- Timeline Alur Bimbingan --}}
<div class="v-card" style="display:flex;flex-direction:column;gap:6px;">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:6px;">
        <div>
            <h2 class="v-h4">Alur Bimbingan Terkini</h2>
            <p class="v-sub" style="font-size:12px;margin-top:2px;">Draf masuk → Revisi dosen → Dibalas mahasiswa → ACC.</p>
        </div>
        <span class="v-chip v-chip-neutral">MONITORING REAL-TIME DARI DATABASE</span>
    </div>

    @forelse ($timeline as $t)
        <div class="v-timeline-row">
            <div class="v-timeline-nama">
                <div style="font-weight:600;">{{ $t->nama }}</div>
                <div class="font-mono" style="font-size:11px;color:var(--v-text-sec);">{{ $t->nim }}</div>
            </div>
            <div class="v-timeline-steps">
                @foreach ($t->steps as $i => $step)
                    <div class="v-timeline-step {{ $step['done'] ? 'done' : '' }} {{ $loop->index === $t->current ? 'current' : '' }}">
                        <span class="v-timeline-dot">{{ $step['done'] ? '✓' : $loop->iteration }}</span>
                        <span class="v-timeline-label">{{ $step['label'] }}</span>
                        <span class="v-timeline-date font-mono">{{ $step['tanggal'] ?? '—' }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div style="padding:16px;text-align:center;color:var(--v-text-sec);font-size:13px;">Belum ada mahasiswa bimbingan.</div>
    @endforelse
</div>

{{-- Filter Chips --}}
<div class="v-filter-row">
    <button type="button" class="v-filter-chip active" data-status-filter="all">SEMUA ({{ $counts['all'] }})</button>
    <button type="button" class="v-filter-chip" data-status-filter="aktif">AKTIF ({{ $counts['aktif'] }})</button>
    <button type="button" class="v-filter-chip" data-status-filter="revisi">REVISI H-1 / HARI H ({{ $counts['revisi'] }})</button>
    <button type="button" class="v-filter-chip" data-status-filter="pasif">PASIF &gt;1 BULAN ({{ $counts['pasif'] }})</button>
</div>

{{-- Tabel Mahasiswa Bimbingan --}}
<div class="v-table-card">
    <div class="v-table-wrap">
        <table class="v-table">
            <thead>
                <tr>
                    <th style="width:190px;">Mahasiswa &amp; NIM</th>
                    <th style="width:80px;">Angk.</th>
                    <th>Judul Skripsi</th>
                    <th style="width:185px;">Pendamping (P2)</th>
                    <th style="width:130px;">Progres Bab</th>
                    <th>Aktivitas Terkini</th>
                    <th style="width:145px;">Status</th>
                    <th style="width:145px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $r)
                    <tr data-student-row data-student-status="{{ $r->statusKey }}">
                        <td>
                            <div style="font-weight:500;">{{ $r->nama }}</div>
                            <div class="font-mono" style="font-size:12px;color:var(--v-text-sec);">{{ $r->nim }}</div>
                        </td>
                        <td class="font-mono" style="font-size:13px;">{{ $r->angkatan }}</td>
                        <td style="font-size:13px;">{{ $r->judul }}</td>
                        <td style="font-size:13px;color:var(--v-text-sec);">{{ $r->pendamping }}</td>
                        <td style="font-size:13px;font-weight:500;">{{ $r->tahap }}</td>
                        <td style="font-size:13px;color:{{ $r->isPasif ? 'var(--status-crit-text)' : 'var(--v-text-sec)' }};font-weight:{{ $r->isPasif ? '500' : '400' }};">
                            {{ $r->aktivitas }}
                        </td>
                        <td><span class="v-chip {{ $r->statusClass }}">{{ $r->statusLabel }}</span></td>
                        <td><a href="{{ route('dosen.detail', ['nim' => $r->nim]) }}" class="v-btn v-btn-ghost v-btn-sm">Detail &amp; Riwayat</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;color:var(--v-text-sec);padding:24px;">Belum ada mahasiswa bimbingan terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
