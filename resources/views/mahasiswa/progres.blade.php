@extends('layouts.app', ['role' => 'mahasiswa'])

@section('title', '05 - Mahasiswa: Progres Bimbingan & Riwayat — MOBKRIP')
@section('breadcrumb', 'Mahasiswa  /  Progres Bimbingan & Riwayat')

@section('content')
<div class="v-page-header">
    <div>
        <h1 class="v-h2">Progres Bimbingan &amp; Riwayat</h1>
        <p class="v-sub" style="margin-top:4px;">Laporkan aktivitas terkini, tautkan draf Google Docs, dan balas komentar revisi dosen.</p>
    </div>
    <a href="{{ route('mahasiswa.jadwal') }}" class="v-btn v-btn-primary">Ajukan Booking Bimbingan</a>
</div>

<div class="v-filter-row">
    <button type="button" class="v-filter-chip active" data-stage-filter="all">SEMUA</button>
    <button type="button" class="v-filter-chip" data-stage-filter="Bab 1">BAB 1</button>
    <button type="button" class="v-filter-chip" data-stage-filter="Bab 2">BAB 2</button>
    <button type="button" class="v-filter-chip" data-stage-filter="Bab 3">BAB 3</button>
    <button type="button" class="v-filter-chip" data-stage-filter="Bab 4">BAB 4</button>
    <button type="button" class="v-filter-chip" data-stage-filter="Pra-Sidang">PRA-SIDANG</button>
</div>

@if (!$skripsiAktif)
    <div class="v-card">
        <div class="v-h4">Belum Ada Skripsi Aktif</div>
        <p class="v-sub" style="margin-top:6px;">Progres dapat dilaporkan setelah pengajuan judul disetujui Koordinator Skripsi.</p>
    </div>
@else
    <form action="{{ route('mahasiswa.progres.store') }}" method="POST" enctype="multipart/form-data" class="v-card" style="display:flex;flex-direction:column;gap:14px;">
        @csrf
        <div class="v-grid-2" style="gap:16px;">
            <div class="v-field">
                <label class="v-label" for="tahapSelect">Tahap Skripsi Saat Ini</label>
                <select id="tahapSelect" name="tahapan_bab" class="v-select">
                    @foreach (['Bab 1', 'Bab 2', 'Bab 3', 'Bab 4', 'Bab 5', 'Pra-Sidang'] as $thp)
                        <option value="{{ $thp }}" {{ ($skripsiAktif->tahap_saat_ini === $thp) ? 'selected' : '' }}>{{ $thp }}</option>
                    @endforeach
                </select>
            </div>

            <div class="v-field">
                <label class="v-label" for="gdocsInput">Tautan Draf Google Docs</label>
                <div style="position:relative;display:flex;align-items:center;">
                    <input id="gdocsInput" name="tautan_google_docs" type="url" class="v-input" value="{{ old('tautan_google_docs', $latestProgres?->tautan_google_docs ?? 'https://docs.google.com/document/d/contoh-draf-skripsi') }}" style="color:var(--v-sage);font-weight:500;padding-right:126px;">
                    @if ($latestProgres?->tautan_google_docs)
                        <a href="{{ $latestProgres->tautan_google_docs }}" target="_blank" class="v-chip v-chip-acc" style="position:absolute;right:8px;">BUKA DRAF ↗</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="v-field">
            <label class="v-label" for="fileDraf">Kirim File Draf Skripsi (PDF / DOC / DOCX, maks. 5 MB)</label>
            <input id="fileDraf" name="file_draf_skripsi" type="file" class="v-input" accept=".pdf,.doc,.docx">
            @if ($latestProgres?->file_draf_skripsi)
                <a href="{{ asset('storage/' . $latestProgres->file_draf_skripsi) }}" target="_blank" class="v-btn v-btn-sage-outline v-btn-sm" style="margin-top:8px;align-self:flex-start;">
                    ↓ Draf Terakhir: {{ basename($latestProgres->file_draf_skripsi) }}
                </a>
            @endif
            <span class="v-caption">Draf yang dikirim langsung tampil di halaman detail dosen pembimbing.</span>
        </div>

        <div style="display:flex;align-items:flex-end;gap:16px;flex-wrap:wrap;">
            <div class="v-field" style="flex:1;min-width:260px;">
                <label class="v-label" for="aktTextarea">Catatan Aktivitas Terkini</label>
                <textarea id="aktTextarea" name="aktivitas_terkini" class="v-textarea" style="min-height:76px;" required>{{ old('aktivitas_terkini', $latestProgres?->aktivitas_terkini ?? '') }}</textarea>
            </div>
            <button type="submit" class="v-btn v-btn-primary">
                Perbarui Laporan Progres
            </button>
        </div>
    </form>

    {{-- Riwayat Laporan Progres yang sudah dikirim ke dosen --}}
    <div class="v-table-card">
        <div style="background:var(--v-subtle);border-bottom:1px solid var(--v-border);padding:14px 20px;">
            <h2 class="v-h4">Riwayat Laporan Progres Terkirim</h2>
        </div>
        <div class="v-table-wrap">
            <table class="v-table">
                <thead>
                    <tr>
                        <th style="width:145px;">Waktu Lapor</th>
                        <th style="width:120px;">Tahap</th>
                        <th>Aktivitas Terkini</th>
                        <th style="width:190px;">Draf / Tautan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatProgres as $rp)
                        <tr>
                            <td class="font-mono" style="font-size:13px;">{{ $rp->tanggal_lapor->format('d/m/Y H:i') }}</td>
                            <td style="font-weight:500;">{{ $rp->tahapan_bab }}</td>
                            <td style="font-size:13px;color:var(--v-text-sec);">{{ $rp->aktivitas_terkini }}</td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    @if ($rp->file_draf_skripsi)
                                        <a href="{{ asset('storage/' . $rp->file_draf_skripsi) }}" target="_blank" class="v-chip v-chip-info font-mono">↓ Draf</a>
                                    @endif
                                    @if ($rp->tautan_google_docs)
                                        <a href="{{ $rp->tautan_google_docs }}" target="_blank" class="v-chip v-chip-acc">↗ Docs</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;color:var(--v-text-sec);padding:24px;">Belum ada laporan progres yang dikirim.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="v-table-card">
        <div style="background:var(--v-subtle);border-bottom:1px solid var(--v-border);padding:14px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
            <h2 class="v-h4">Riwayat Bimbingan, File Koreksi &amp; Catatan Revisi</h2>
            <span class="font-mono" style="font-size:12px;color:var(--v-text-sec);">{{ $riwayatRevisi->count() }} CATATAN</span>
        </div>
        <div class="v-table-wrap">
            <table class="v-table">
                <thead>
                    <tr>
                        <th style="width:120px;">Tanggal</th>
                        <th style="width:120px;">Tahap</th>
                        <th style="width:185px;">Pembimbing</th>
                        <th>Catatan Revisi Dosen &amp; File Koreksi</th>
                        <th style="width:120px;">Deadline</th>
                        <th style="width:140px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatRevisi as $rev)
                        @php
                            $stBadge = match ($rev->status_revisi) {
                                'disetujui' => ['v-chip-acc', 'ACC'],
                                'sudah_diperbaiki' => ['v-chip-info', 'SUDAH DIBALAS'],
                                default => ['v-chip-warn', 'REVISI AKTIF'],
                            };
                        @endphp
                        <tr data-stage-row="{{ $rev->tahap_terkait }}">
                            <td class="font-mono" style="font-size:13px;">{{ $rev->tanggal_bimbingan->format('d/m/Y') }}</td>
                            <td style="font-weight:500;">{{ $rev->tahap_terkait }}</td>
                            <td style="color:var(--v-text-sec);">{{ $rev->dosen?->fullName() }}</td>
                            <td>
                                <div>{{ $rev->ringkasan_catatan }}</div>
                                @if ($rev->file_koreksi)
                                    <div style="margin-top:6px;">
                                        <a href="{{ asset('storage/' . $rev->file_koreksi) }}" target="_blank" class="v-chip v-chip-info font-mono">↓ File Koreksi ↗</a>
                                    </div>
                                @endif
                                @if ($rev->balasan_mahasiswa)
                                    <div style="margin-top:6px;font-size:12px;color:var(--v-sage);font-weight:500;">
                                        Balasan Anda: "{{ $rev->balasan_mahasiswa }}"
                                    </div>
                                @endif
                            </td>
                            <td class="font-mono" style="font-size:13px;">
                                {{ $rev->tenggat_revisi ? $rev->tenggat_revisi->format('d/m/Y') : '—' }}
                            </td>
                            <td><span class="v-chip {{ $stBadge[0] }}">{{ $stBadge[1] }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;color:var(--v-text-sec);padding:24px;">Belum ada catatan revisi dari dosen pembimbing.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Baca Catatan & Balas Komentar Dosen (Flowchart g10b) --}}
    @if ($latestRevisi)
        <form action="{{ route('mahasiswa.revisi.reply', $latestRevisi->id) }}" method="POST" class="v-card" style="display:flex;flex-direction:column;gap:14px;">
            @csrf
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                <h2 class="v-h4">Diskusi &amp; Balas Komentar Dosen ({{ $latestRevisi->tahap_terkait }})</h2>
                <span class="v-chip {{ $latestRevisi->status_revisi === 'disetujui' ? 'v-chip-acc' : 'v-chip-warn' }}">
                    {{ strtoupper(str_replace('_', ' ', $latestRevisi->status_revisi)) }}
                </span>
            </div>

            <div style="display:flex;flex-direction:column;gap:10px;">
                <div class="v-subbox" style="display:flex;flex-direction:column;gap:4px;">
                    <div style="display:flex;justify-content:space-between;font-size:12px;">
                        <span style="font-weight:600;">{{ $latestRevisi->dosen?->fullName() }}</span>
                        <span class="font-mono" style="color:var(--v-text-sec);">{{ $latestRevisi->tanggal_bimbingan->format('d/m/Y') }}</span>
                    </div>
                    <div style="font-size:13px;color:var(--v-text-sec);">{{ $latestRevisi->ringkasan_catatan }}</div>
                </div>

                @if ($latestRevisi->balasan_mahasiswa)
                    <div class="v-subbox" style="display:flex;flex-direction:column;gap:4px;border-color:var(--v-sage);">
                        <div style="display:flex;justify-content:space-between;font-size:12px;">
                            <span style="font-weight:600;color:var(--v-sage);">{{ $mahasiswa->nama_mahasiswa }} (Balasan Anda)</span>
                            <span class="font-mono" style="color:var(--v-text-sec);">{{ $latestRevisi->balasan_at?->format('d/m/Y H:i') }}</span>
                        </div>
                        <div style="font-size:13px;color:var(--v-text);">{{ $latestRevisi->balasan_mahasiswa }}</div>
                    </div>
                @endif
            </div>

            <div class="v-tag-input-row">
                <input name="balasan_mahasiswa" type="text" class="v-input" placeholder="Tulis balasan komentar atau konfirmasi revisi ke dosen..." required>
                <button type="submit" class="v-btn v-btn-primary">Kirim Balasan</button>
            </div>
        </form>
    @endif
@endif
@endsection
