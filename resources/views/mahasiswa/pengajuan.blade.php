@extends('layouts.app', ['role' => 'mahasiswa'])

@section('title', '03 - Mahasiswa: Pengajuan Judul & Pembimbing — MOBKRIP')
@section('breadcrumb', 'Mahasiswa  /  Pengajuan Judul & Pembimbing')

@section('content')
{{-- Card 1: State Sudah ACC --}}
@if ($skripsiAktif)
    <div class="v-card-stripped">
        <div class="v-card-strip">
            <span>STATE SUDAH ACC • PENETAPAN PEMBIMBING SKRIPSI</span>
        </div>

        <div class="v-card-body" style="display:flex;flex-direction:column;gap:18px;">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;">
                <div style="flex:1;min-width:260px;">
                    <span class="v-chip v-chip-acc">DISETUJUI (ACC)</span>
                    <h1 class="v-h3" style="margin-top:10px;">{{ $skripsiAktif->judul_final }}</h1>
                </div>
                <a href="{{ route('mahasiswa.sk.download', $skripsiAktif->id) }}" class="v-btn v-btn-sage-outline">
                    ↓ Unduh SK Pembimbing
                </a>
            </div>

            <div class="v-grid-2" style="gap:16px;">
                <div class="v-subbox" style="display:flex;align-items:center;gap:12px;">
                    <div class="v-avatar v-av-44">P1</div>
                    <div style="min-width:0;">
                        <div style="font-size:14px;font-weight:600;color:var(--v-text);">Pembimbing 1: {{ $skripsiAktif->pembimbing1?->fullName() ?? '—' }}</div>
                        <div class="font-mono" style="font-size:12px;color:var(--v-text-sec);margin-top:2px;">
                            NIP {{ $skripsiAktif->pembimbing1?->nip ?? '—' }}
                            @if ($skripsiAktif->pembimbing1?->keahlian->isNotEmpty())
                                • {{ $skripsiAktif->pembimbing1->keahlian->pluck('nama_keahlian')->first() }}
                            @endif
                        </div>
                    </div>
                </div>

                <div class="v-subbox" style="display:flex;align-items:center;gap:12px;">
                    <div class="v-avatar v-av-44" style="background:var(--v-sage);">P2</div>
                    <div style="min-width:0;">
                        <div style="font-size:14px;font-weight:600;color:var(--v-text);">Pembimbing 2: {{ $skripsiAktif->pembimbing2?->fullName() ?? 'Belum Ditentukan' }}</div>
                        <div class="font-mono" style="font-size:12px;color:var(--v-text-sec);margin-top:2px;">
                            @if ($skripsiAktif->pembimbing2)
                                NIP {{ $skripsiAktif->pembimbing2->nip }}
                                @if ($skripsiAktif->pembimbing2->keahlian->isNotEmpty())
                                    • {{ $skripsiAktif->pembimbing2->keahlian->pluck('nama_keahlian')->first() }}
                                @endif
                            @else
                                Menunggu penugasan
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@elseif ($latestPengajuan && $latestPengajuan->status_verifikasi === 'revisi_judul')
    <div class="v-alert v-alert-warn">
        <div>
            <div style="font-size:12px;font-weight:700;letter-spacing:0.5px;color:var(--status-warn-text);">PERBAIKAN PENGAJUAN JUDUL (DARI KOORDINATOR)</div>
            <div style="font-size:13px;color:var(--v-text);margin-top:4px;">{{ $latestPengajuan->catatan_koordinator }}</div>
        </div>
        <span class="v-chip v-chip-warn">PERLU REVISI JUDUL</span>
    </div>
@elseif ($latestPengajuan)
    <div class="v-subbox" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <div>
            <div style="font-size:12px;font-weight:600;color:var(--status-info-text);">MENUNGGU VERIFIKASI KOORDINATOR</div>
            <div style="font-size:14px;font-weight:600;margin-top:4px;">{{ $latestPengajuan->judul_skripsi }}</div>
        </div>
        <span class="v-chip v-chip-info">MENUNGGU PLOTING</span>
    </div>
@endif

{{-- Card 2: Form Pengajuan Judul --}}
<form action="{{ route('mahasiswa.pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="v-card" style="display:flex;flex-direction:column;gap:18px;">
    @csrf
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <h2 class="v-h3">Form Pengajuan Judul &amp; Preferensi Pembimbing</h2>
        <span class="v-chip v-chip-info">PENGAJUAN BARU</span>
    </div>

    <div class="v-grid-2" style="gap:16px;">
        <div class="v-field">
            <label class="v-label" for="judulSkripsi">Judul Skripsi yang Diajukan</label>
            <input id="judulSkripsi" name="judul_skripsi" type="text" class="v-input" placeholder="Tuliskan usulan judul skripsi..." value="{{ old('judul_skripsi', $latestPengajuan?->judul_skripsi ?? '') }}" required>
        </div>

        <div class="v-field">
            <label class="v-label" for="bidangSelect">Topik / Bidang Keahlian</label>
            <select id="bidangSelect" name="bidang_keahlian_id" class="v-select">
                <option value="">-- Pilih Bidang Keahlian --</option>
                @foreach ($bidangList as $b)
                    <option value="{{ $b->id }}" {{ (string) old('bidang_keahlian_id', $latestPengajuan?->bidang_keahlian_id) === (string) $b->id ? 'selected' : '' }}>
                        {{ $b->nama_keahlian }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="v-field">
        <label class="v-label" for="bidangLainInput">Atau ketik Topik / Bidang Keahlian sendiri (opsional)</label>
        <input id="bidangLainInput" name="bidang_keahlian_lain" type="text" class="v-input" maxlength="120" placeholder="Contoh: Internet of Things, EdTech, NLP..." value="{{ old('bidang_keahlian_lain') }}">
        <div style="font-size:11px;color:var(--v-text-sec);margin-top:4px;">
            Kalau diisi, topik ini yang dipakai (dan otomatis jadi pilihan baru di dropdown).
        </div>
    </div>

    <div class="v-field">
        <label class="v-label" for="deskripsiSkripsi">Deskripsi Singkat &amp; Rumusan Masalah</label>
        <textarea id="deskripsiSkripsi" name="ringkasan_masalah" class="v-textarea" required>{{ old('ringkasan_masalah', $latestPengajuan?->ringkasan_masalah ?? '') }}</textarea>
    </div>

    <div class="v-grid-2" style="gap:16px;">
        <div class="v-field">
            <label class="v-label" for="prefP1">Preferensi Dosen Pembimbing 1 (Opsional)</label>
            <select id="prefP1" name="preferensi_pembimbing_1_id" class="v-select">
                <option value="">-- Tidak ada preferensi (opsional) --</option>
                @foreach ($dosenList as $d)
                    <option value="{{ $d->id }}" {{ (string) old('preferensi_pembimbing_1_id', $latestPengajuan?->preferensi_pembimbing_1_id) === (string) $d->id ? 'selected' : '' }}>
                        {{ $d->fullName() }} ({{ $d->keahlian->pluck('nama_keahlian')->implode(', ') ?: 'Umum' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="v-field">
            <label class="v-label" for="prefP2">Preferensi Dosen Pembimbing 2 (Opsional)</label>
            <select id="prefP2" name="preferensi_pembimbing_2_id" class="v-select">
                <option value="">-- Tidak ada preferensi (opsional) --</option>
                @foreach ($dosenList as $d)
                    <option value="{{ $d->id }}" {{ (string) old('preferensi_pembimbing_2_id', $latestPengajuan?->preferensi_pembimbing_2_id) === (string) $d->id ? 'selected' : '' }}>
                        {{ $d->fullName() }} ({{ $d->keahlian->pluck('nama_keahlian')->implode(', ') ?: 'Umum' }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div style="font-size:11px;color:var(--v-text-sec);margin-top:-8px;line-height:1.7;">
        Preferensi boleh dikosongkan — Koordinator Skripsi yang akan menetapkan dosen pembimbing.<br>
        <span style="color:var(--status-warn-text);font-weight:600;">
            Catatan: jika ingin memilih dosen pembimbing, wajib mengunggah Surat Rekomendasi Dosen (PDF, maks. 5 MB).
        </span>
    </div>

    <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
        <label class="v-subbox" style="flex:1;min-width:260px;height:48px;padding:0 16px;display:flex;align-items:center;justify-content:space-between;cursor:pointer;">
            <span id="rekomLabel" style="font-size:13px;color:var(--v-text-sec);">Upload PDF: Surat Rekomendasi Dosen (Maks. 5 MB)</span>
            <span class="v-chip v-chip-neutral">OPSIONAL</span>
            <input type="file" name="surat_rekomendasi" accept=".pdf" style="display:none;" onchange="document.getElementById('rekomLabel').textContent = this.files[0]?.name || 'File dipilih';">
        </label>

        <button type="submit" class="v-btn v-btn-primary">
            Kirim Pengajuan Judul
        </button>
    </div>
</form>
@endsection
