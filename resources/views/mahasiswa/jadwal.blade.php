@extends('layouts.app', ['role' => 'mahasiswa'])

@section('title', '04 - Mahasiswa: Jadwal & Booking Bimbingan — MOBKRIP')
@section('breadcrumb', 'Mahasiswa  /  Jadwal & Booking Bimbingan')

@section('content')
<div class="v-page-header">
    <div>
        <h1 class="v-h2">Jadwal &amp; Booking Bimbingan</h1>
        <p class="v-sub" style="margin-top:4px;">Pilih jadwal ketersediaan rutin dosen pembimbing Anda untuk mengonfirmasi sesi bimbingan.</p>
    </div>
    <span class="v-chip v-chip-acc">{{ $confirmedCount }} JADWAL AKTIF MINGGU INI</span>
</div>

@if (!$skripsiAktif)
    <div class="v-card">
        <div class="v-h4">Pembimbing Belum Ditetapkan</div>
        <p class="v-sub" style="margin-top:6px;">Silakan ajukan judul terlebih dahulu di menu <strong>Pengajuan Judul</strong> dan tunggu penetapan dari Koordinator Skripsi.</p>
    </div>
@else
    <div class="v-split-right-modal">
        {{-- Kolom Kiri: Jadwal Rutin P1 & P2 + Riwayat Booking --}}
        <div style="display:flex;flex-direction:column;gap:20px;">
            @foreach ([['label' => 'PEMBIMBING 1 • UTAMA', 'dosen' => $skripsiAktif->pembimbing1, 'bg' => 'var(--v-strip-bg)'], ['label' => 'PEMBIMBING 2 • PENDAMPING', 'dosen' => $skripsiAktif->pembimbing2, 'bg' => 'var(--v-sage)']] as $slot)
                @if ($slot['dosen'])
                    @php
                        $d = $slot['dosen'];
                        $jadwals = $d->jadwalKetersediaan;
                    @endphp
                    <div class="v-card-stripped">
                        <div class="v-card-strip">
                            <span>{{ $slot['label'] }}</span>
                            <span style="color:#22C55E;font-weight:600;">{{ $jadwals->isNotEmpty() ? $jadwals->pluck('hari')->implode(' & ') : 'BELUM ATUR JADWAL' }}</span>
                        </div>

                        <div class="v-card-body" style="display:flex;flex-direction:column;gap:14px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <div class="v-avatar v-av-44" style="background:{{ $slot['bg'] }};">{{ $d->user?->initials() ?? 'DS' }}</div>
                                    <div>
                                        <div class="v-h4">{{ $d->fullName() }}</div>
                                        <div class="font-mono" style="font-size:12px;color:var(--v-text-sec);">NIP {{ $d->nip }}</div>
                                    </div>
                                </div>
                                <span class="v-chip v-chip-info">{{ $d->keahlian->pluck('nama_keahlian')->first() ?? 'PEMBIMBING' }}</span>
                            </div>

                            @forelse ($jadwals as $jw)
                                <div class="v-subbox" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                                    <div>
                                        <div class="v-h4" style="font-size:15px;">
                                            {{ $jw->hari }}, {{ substr($jw->jam_mulai, 0, 5) }} – {{ substr($jw->jam_selesai, 0, 5) }} WIB
                                        </div>
                                        <div style="font-size:13px;color:var(--v-text-sec);margin-top:2px;">
                                            {{ $jw->lokasi_atau_tautan }} • <span class="font-mono" style="color:var(--v-sage);font-weight:600;">Kuota {{ $jw->kuota_pertemuan }} Sesi</span>
                                        </div>
                                    </div>
                                    <button type="button"
                                            class="v-btn v-btn-primary v-btn-sm"
                                            data-select-booking-dosen
                                            data-dosen-id="{{ $d->id }}"
                                            data-jadwal-id="{{ $jw->id }}"
                                            data-dosen-label="{{ $slot['label'] }}: {{ $d->fullName() }} ({{ $jw->hari }}, {{ substr($jw->jam_mulai, 0, 5) }}–{{ substr($jw->jam_selesai, 0, 5) }})">
                                        Booking {{ $jw->hari }}
                                    </button>
                                </div>
                            @empty
                                <div class="v-subbox" style="color:var(--v-text-sec);font-size:13px;">
                                    Dosen belum mengatur jadwal rutin bimbingan.
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endif
            @endforeach

            @if ($bookings->isNotEmpty())
                <div class="v-card" style="display:flex;flex-direction:column;gap:12px;">
                    <h2 class="v-h4">Riwayat Booking Bimbingan Anda</h2>
                    @foreach ($bookings as $bk)
                        <div class="v-subbox" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                            <div>
                                <div style="font-weight:600;">
                                    <span class="font-mono">{{ $bk->tanggal_bimbingan->format('d/m/Y') }}</span>
                                    @if ($bk->jam_rencana)
                                        • <span class="font-mono">{{ substr($bk->jam_rencana, 0, 5) }} WIB</span>
                                    @endif
                                    — {{ $bk->dosen?->fullName() }}
                                </div>
                                <div style="font-size:13px;color:var(--v-text-sec);margin-top:2px;">{{ $bk->topik_bahasan }}</div>
                            </div>
                            <span class="v-chip {{ $bk->status_booking === 'disetujui' || $bk->status_booking === 'selesai' ? 'v-chip-acc' : 'v-chip-warn' }}">
                                {{ strtoupper($bk->status_booking) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Modal Form Booking Bimbingan (Real POST DB) --}}
        @php
            $defaultDosen = $skripsiAktif->pembimbing1 ?? $skripsiAktif->pembimbing2;
            $defaultJadwal = $defaultDosen?->jadwalKetersediaan->first();
        @endphp
        <form action="{{ route('mahasiswa.booking.store') }}" method="POST" class="v-card-stripped" style="border:1.5px solid var(--v-navy);border-radius:12px;box-shadow:var(--shadow-lg);">
            @csrf
            <input type="hidden" id="bookingDosenId" name="dosen_id" value="{{ $defaultDosen?->id }}">
            <input type="hidden" id="bookingJadwalId" name="jadwal_id" value="{{ $defaultJadwal?->id }}">
            <input type="hidden" id="bookingJamInput" name="jam_rencana" value="09:30">
            <input type="hidden" id="bookingModeInput" name="mode_pertemuan" value="tatap_muka">

            <div class="v-card-strip" style="padding:14px 24px;">
                <span>FORM BOOKING BIMBINGAN</span>
                <span class="font-mono" style="color:#94A3B8;font-size:11px;">SIMPAN KE DB</span>
            </div>

            <div class="v-card-body" style="display:flex;flex-direction:column;gap:16px;">
                <div>
                    <h2 class="v-h3" style="font-size:18px;">Konfirmasi Sesi Bimbingan</h2>
                    <p id="modalDosenSub" class="v-sub" style="font-size:13px;font-weight:500;margin-top:4px;">
                        {{ $defaultDosen ? 'Pembimbing 1: ' . $defaultDosen->fullName() : 'Pilih dosen pembimbing' }}
                    </p>
                </div>

                <div class="v-field">
                    <label class="v-label" for="tglBooking">Tanggal Pertemuan</label>
                    <input id="tglBooking" name="tanggal_bimbingan" type="date" class="v-input font-mono" value="{{ now()->next('Saturday')->toDateString() }}" required>
                </div>

                <div class="v-field">
                    <label class="v-label">Pilih Sesi Waktu (WIB)</label>
                    <div class="v-filter-row">
                        <button type="button" class="v-filter-chip font-mono" data-session-pill data-jam="09:00">09:00-09:30</button>
                        <button type="button" class="v-filter-chip font-mono active" data-session-pill data-jam="09:30">09:30-10:00</button>
                        <button type="button" class="v-filter-chip font-mono" data-session-pill data-jam="10:00">10:00-10:30</button>
                    </div>
                </div>

                <div class="v-field">
                    <label class="v-label" for="topikBooking">Topik &amp; Agenda Bimbingan</label>
                    <textarea id="topikBooking" name="topik_bahasan" class="v-textarea" style="border:1.5px solid var(--v-navy);" placeholder="Tuliskan topik dan agenda bimbingan..." required>{{ old('topik_bahasan') }}</textarea>
                </div>

                <button type="button" id="modePertemuanToggle" class="v-check-chip active" data-checkbox-toggle style="justify-content:flex-start;border:none;padding:0;height:auto;background:transparent;">
                    <span class="v-checkbox-box checked">✓</span>
                    <span style="font-size:13px;">Pertemuan Tatap Muka (Kampus)</span>
                </button>

                <div style="height:1px;background:var(--v-divider);"></div>

                <div style="display:flex;justify-content:flex-end;gap:12px;">
                    <button type="reset" class="v-btn v-btn-secondary">Reset</button>
                    <button type="submit" class="v-btn v-btn-primary">Konfirmasi Booking</button>
                </div>
            </div>
        </form>
    </div>
@endif
@endsection
