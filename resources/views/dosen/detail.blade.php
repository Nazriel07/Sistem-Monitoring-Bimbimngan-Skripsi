@extends('layouts.app', ['role' => 'dosen'])

@section('title', '07 - Dosen: Detail Mahasiswa & Atur Jadwal — MOBKRIP')
@section('breadcrumb', 'Dosen Pembimbing  /  Detail Bimbingan: ' . $skripsi->mahasiswa->nama_mahasiswa . ' (' . $skripsi->mahasiswa->nim . ')')

@section('content')
{{-- Header Profil Mahasiswa + Google Docs --}}
<div class="v-card" style="padding:18px 24px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
    <div style="flex:1;min-width:260px;">
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <h1 class="v-h3">{{ $skripsi->mahasiswa->nama_mahasiswa }}</h1>
            <span class="v-chip v-chip-neutral font-mono" style="color:var(--v-text);">{{ $skripsi->mahasiswa->nim }} • {{ $skripsi->mahasiswa->angkatan }}</span>
            <span class="v-chip v-chip-info">{{ strtoupper($skripsi->tahap_saat_ini) }}</span>
        </div>
        <p style="font-size:13px;color:var(--v-text-sec);margin-top:6px;">
            Judul: {{ $skripsi->judul_final }} • P1: {{ $skripsi->pembimbing1?->fullName() ?? '—' }} • P2: {{ $skripsi->pembimbing2?->fullName() ?? '—' }}
        </p>
    </div>

    <a href="{{ $latestProgres?->tautan_google_docs ?: 'https://docs.google.com' }}" target="_blank" class="v-btn v-btn-sage">
        Buka Google Docs Draf ↗
    </a>
</div>

<div class="v-split-detail">
    {{-- Kolom Kiri: Riwayat Lengkap Catatan Revisi (Bab 1 – Terbaru) --}}
    <div class="v-card-stripped">
        <div style="background:var(--v-subtle);border-bottom:1px solid var(--v-border);padding:14px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;">
            <h2 class="v-h4">Riwayat Lengkap Catatan Revisi (Bab 1 – Terbaru)</h2>
            <span class="font-mono" style="font-size:12px;font-weight:500;color:var(--v-text-sec);">{{ $riwayatRevisi->count() }} SESI TERCATAT</span>
        </div>

        <div>
            @forelse ($riwayatRevisi as $rev)
                @php
                    $isOpen = $rev->status_revisi !== 'disetujui';
                    $badgeColor = $rev->status_revisi === 'disetujui' ? 'var(--status-acc-text)' : ($rev->status_revisi === 'sudah_diperbaiki' ? 'var(--status-info-text)' : 'var(--status-warn-text)');
                @endphp
                <div style="padding:14px 20px;border-bottom:1px solid var(--v-divider);{{ $rev->status_revisi === 'belum_selesai' ? 'background:var(--status-warn-bg);' : '' }}display:flex;flex-direction:column;gap:8px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                        <span style="font-size:13px;font-weight:600;">{{ $rev->tahap_terkait }} • {{ $rev->dosen?->fullName() }}</span>
                        <span class="font-mono" style="font-size:12px;font-weight:500;color:{{ $badgeColor }};">
                            {{ $rev->tanggal_bimbingan->format('d/m/Y') }}
                            @if ($rev->tenggat_revisi)
                                • Deadline: {{ $rev->tenggat_revisi->format('d/m/Y') }}
                            @endif
                            ({{ strtoupper($rev->status_revisi) }})
                        </span>
                    </div>
                    <p style="font-size:13px;color:var(--v-text);line-height:19px;">{{ $rev->ringkasan_catatan }}</p>

                    @if ($rev->file_koreksi || $rev->balasan_mahasiswa)
                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                            @if ($rev->file_koreksi)
                                <a href="{{ asset('storage/' . $rev->file_koreksi) }}" target="_blank" class="v-chip v-chip-info font-mono">↓ File Koreksi ↗</a>
                            @endif
                            @if ($rev->balasan_mahasiswa)
                                <span style="font-size:12px;color:var(--v-sage);font-weight:500;">Balasan Mahasiswa: "{{ $rev->balasan_mahasiswa }}"</span>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div style="padding:24px;text-align:center;color:var(--v-text-sec);">Belum ada riwayat catatan revisi untuk mahasiswa ini.</div>
            @endforelse
        </div>
    </div>

    {{-- Kolom Kanan: Input Revisi Baru + Atur Jadwal Rutin --}}
    <div style="display:flex;flex-direction:column;gap:16px;">
        <form action="{{ route('dosen.revisi.store', ['nim' => $skripsi->mahasiswa->nim]) }}" method="POST" enctype="multipart/form-data" class="v-card-stripped">
            @csrf
            <div class="v-card-strip" style="padding:10px 20px;">
                <span>BERI CATATAN REVISI BARU</span>
            </div>

            <div class="v-card-body" style="padding:18px 20px 20px;display:flex;flex-direction:column;gap:14px;">
                <div class="v-field">
                    <label class="v-label" for="babReview" style="font-size:13px;">Tahap / Bab Direview</label>
                    <select id="babReview" name="tahap_terkait" class="v-select">
                        @foreach (['Bab 1', 'Bab 2', 'Bab 3', 'Bab 4', 'Bab 5', 'Pra-Sidang', 'Umum'] as $thp)
                            <option value="{{ $thp }}" {{ $skripsi->tahap_saat_ini === $thp ? 'selected' : '' }}>{{ $thp }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="v-field">
                    <label class="v-label" for="noteRevisi" style="font-size:13px;">Catatan Revisi Dosen</label>
                    <textarea id="noteRevisi" name="ringkasan_catatan" class="v-textarea" style="min-height:84px;border:1.5px solid var(--v-navy);" placeholder="Tuliskan poin revisi dan arahan perbaikan draf..." required>{{ old('ringkasan_catatan') }}</textarea>
                </div>

                <div class="v-field">
                    <label class="v-label" for="deadlineRevisi" style="font-size:13px;">Target Deadline Revisi (Date-Picker)</label>
                    <input id="deadlineRevisi" name="tenggat_revisi" type="date" class="v-input font-mono" value="{{ old('tenggat_revisi', now()->addDays(7)->toDateString()) }}">
                </div>

                <label class="v-subbox" style="height:42px;padding:0 12px;display:flex;align-items:center;justify-content:space-between;cursor:pointer;">
                    <span id="koreksiLabel" style="font-size:12px;color:var(--v-text-sec);">Lampirkan File Koreksi (PDF/DOCX, Opsional)</span>
                    <span class="v-chip v-chip-neutral" style="font-size:10px;padding:2px 8px;">UNGGAH</span>
                    <input type="file" name="file_koreksi" accept=".pdf,.doc,.docx" style="display:none;" onchange="document.getElementById('koreksiLabel').textContent = this.files[0]?.name || 'File dipilih';">
                </label>

                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;">
                    <button type="submit" name="status_revisi" value="belum_selesai" class="v-btn v-btn-secondary" style="height:40px;padding:0 12px;font-size:13px;">Simpan Status Revisi</button>
                    <button type="submit" name="status_revisi" value="disetujui" class="v-btn v-btn-primary" style="height:40px;padding:0 12px;font-size:13px;">ACC Tahap Ini</button>
                </div>
            </div>
        </form>

        @php
            $firstActive = $jadwalRutin->firstWhere('is_active', true) ?? $jadwalRutin->first();
        @endphp
        <form action="{{ route('dosen.jadwal.store') }}" method="POST" class="v-card" style="padding:18px 20px 20px;display:flex;flex-direction:column;gap:12px;">
            @csrf
            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                <h2 class="v-h4">Pengaturan Hari &amp; Jam Bimbingan</h2>
                <span class="v-caption">Jam &amp; kuota per hari</span>
            </div>

            <div style="display:flex;flex-direction:column;gap:8px;">
                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                    @php
                        $row = $jadwalRutin->get($hari);
                        $isChecked = $row ? (bool) $row->is_active : ($jadwalRutin->isEmpty() && $hari === 'Sabtu');
                        $mulai = $row ? substr($row->jam_mulai, 0, 5) : '09:00';
                        $selesai = $row ? substr($row->jam_selesai, 0, 5) : '12:00';
                        $kuota = $row?->kuota_pertemuan ?? 5;
                    @endphp
                    <div class="v-subbox" style="padding:8px 10px;display:flex;align-items:center;justify-content:space-between;gap:8px;opacity:{{ $isChecked ? '1' : '0.62' }};" data-day-row>
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;min-width:86px;">
                            <input type="checkbox"
                                   name="jadwal[{{ $hari }}][aktif]"
                                   value="1"
                                   {{ $isChecked ? 'checked' : '' }}
                                   style="display:none;"
                                   onchange="const r=this.closest('[data-day-row]'); r.style.opacity=this.checked?'1':'0.62'; const b=this.parentElement.querySelector('.v-checkbox-box'); b.classList.toggle('checked',this.checked); b.textContent=this.checked?'✓':''; r.querySelectorAll('input[type=time],input[type=number]').forEach(el=>el.readOnly=!this.checked);">
                            <span class="v-checkbox-box {{ $isChecked ? 'checked' : '' }}">{{ $isChecked ? '✓' : '' }}</span>
                            <span style="font-size:13px;font-weight:600;color:var(--v-text);">{{ $hari }}</span>
                        </label>

                        <div style="display:flex;align-items:center;gap:4px;flex:1;justify-content:flex-end;">
                            <input type="time" name="jadwal[{{ $hari }}][jam_mulai]" class="v-input font-mono" style="width:94px;height:32px;padding:0 6px;font-size:12px;" value="{{ $mulai }}" {{ $isChecked ? '' : 'readonly' }}>
                            <span style="font-size:12px;color:var(--v-text-sec);">–</span>
                            <input type="time" name="jadwal[{{ $hari }}][jam_selesai]" class="v-input font-mono" style="width:94px;height:32px;padding:0 6px;font-size:12px;" value="{{ $selesai }}" {{ $isChecked ? '' : 'readonly' }}>
                            <input type="number" name="jadwal[{{ $hari }}][kuota]" min="1" max="20" title="Kuota sesi {{ $hari }}" class="v-input font-mono" style="width:48px;height:32px;padding:0 6px;font-size:12px;text-align:center;" value="{{ $kuota }}" {{ $isChecked ? '' : 'readonly' }}>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="v-field">
                <label class="v-label" style="font-size:12px;">Lokasi / Tautan Pertemuan</label>
                <input type="text" name="lokasi_atau_tautan" class="v-input" style="height:36px;font-size:12px;" value="{{ $firstActive?->lokasi_atau_tautan ?? 'Ruang Dosen FPMIPA Lt. 2 / Google Meet' }}" required>
            </div>

            <button type="submit" class="v-btn v-btn-primary v-btn-sm" style="height:36px;width:100%;">Simpan Jadwal Rutin</button>
        </form>
    </div>
</div>
@endsection
