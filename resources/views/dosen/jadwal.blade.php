@extends('layouts.app', ['role' => 'dosen'])

@section('title', '08 - Dosen: Atur Jadwal Bimbingan — MOBKRIP')
@section('breadcrumb', 'Dosen Pembimbing  /  Atur Jadwal Ketersediaan')

@section('content')
@php
    $firstActive = $jadwalRutin->firstWhere('is_active', true) ?? $jadwalRutin->first();
@endphp

<div class="v-card" style="padding:18px 24px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
    <div>
        <h1 class="v-h3">Atur Jadwal Bimbingan</h1>
        <p style="font-size:13px;color:var(--v-text-sec);margin-top:6px;">
            Atur hari, jam, kuota, dan lokasi pertemuan. Jadwal bisa disiapkan sebelum ada skripsi / penetapan pembimbing.
        </p>
    </div>
    <span class="v-chip v-chip-acc">{{ $dosen->fullName() }}</span>
</div>

<div style="margin-top:16px;">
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
@endsection
