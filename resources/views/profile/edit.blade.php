@extends('layouts.app', ['role' => $role])

@section('title', '02 - Edit Profil & Bidang Keahlian — MOBKRIP')
@section('breadcrumb', 'Akun & Preferensi  /  Edit Profil & Bidang Keahlian')

@section('content')
<div>
    <h1 class="v-h2">Edit Profil &amp; Bidang Keahlian</h1>
    <p class="v-sub" style="margin-top:4px;">Kelola informasi kontak aktif dan preferensi bidang keahlian pembimbingan skripsi.</p>
</div>

<div class="v-split-profile">
    <div class="v-card" style="display:flex;flex-direction:column;align-items:center;gap:14px;text-align:center;">
        <div class="v-avatar v-av-72">{{ $profileUser->initials() }}</div>
        <div>
            <div class="v-h3" style="font-size:18px;">{{ $profileUser->nama_lengkap }}</div>
            <div style="margin-top:8px;">
                <span class="v-chip v-chip-acc">{{ strtoupper(str_replace('_', ' ', $profileUser->role)) }} AKTIF</span>
            </div>
        </div>

        <div class="v-subbox" style="width:100%;text-align:left;display:flex;flex-direction:column;gap:6px;">
            <div class="font-mono" style="font-size:12px;color:var(--v-text-sec);">
                {{ $profileUser->mahasiswa ? 'NIM' : 'NIP' }}: {{ $profileUser->nomor_induk }}
            </div>
            @if ($profileUser->dosen)
                <div style="font-size:13px;color:var(--v-text-sec);">Prodi: Pendidikan Ilmu Komputer</div>
                <div class="font-mono" style="font-size:13px;font-weight:600;color:var(--v-sage);">
                    Kuota Bimbingan: {{ $bebanAktif }}/{{ $profileUser->dosen->kuota_bimbingan_default }}
                </div>
            @elseif ($profileUser->mahasiswa)
                <div style="font-size:13px;color:var(--v-text-sec);">Prodi: {{ $profileUser->mahasiswa->prodi }}</div>
                <div class="font-mono" style="font-size:13px;font-weight:600;color:var(--v-sage);">
                    Angkatan: {{ $profileUser->mahasiswa->angkatan }}
                </div>
            @endif
        </div>
    </div>

    <form action="{{ route('profil.update') }}" method="POST" class="v-card" style="display:flex;flex-direction:column;gap:20px;">
        @csrf
        @method('PUT')
        <input type="hidden" name="target_user_id" value="{{ $profileUser->id }}">

        <div class="v-h4">Informasi Kontak Aktif</div>

        <div class="v-grid-2">
            <div class="v-field">
                <label class="v-label" for="waInput">No. WhatsApp</label>
                <input id="waInput" name="no_whatsapp" type="text" class="v-input font-mono" value="{{ old('no_whatsapp', $profileUser->no_whatsapp) }}">
            </div>
            <div class="v-field">
                <label class="v-label" for="emailInput">Email Institusi</label>
                <input id="emailInput" name="email" type="email" class="v-input" value="{{ old('email', $profileUser->email) }}" required>
            </div>
        </div>

        @if ($profileUser->dosen)
            <div style="height:1px;background:var(--v-divider);"></div>

            <div style="display:flex;flex-direction:column;gap:12px;">
                <div>
                    <div class="v-h4">Bidang Keahlian Pembimbingan (Role Dosen)</div>
                    <p class="v-sub" style="font-size:13px;margin-top:4px;">Ketik dan kelola sendiri bidang keahlian pembimbingan Anda (tekan Enter atau klik Tambah).</p>
                </div>

                <div class="v-tag-input-row">
                    <input id="expertiseInput" type="text" class="v-input" placeholder="Ketik bidang keahlian baru (misal: Keamanan Jaringan, EdTech, NLP)...">
                    <button type="button" id="addExpertiseBtn" class="v-btn v-btn-secondary">+ Tambah</button>
                </div>

                <input type="hidden" id="expertiseHiddenInput" name="keahlian" value="{{ implode(', ', $keahlianList) }}">

                <div id="expertiseTagList" class="v-filter-row" style="gap:8px;">
                    @foreach ($keahlianList as $tag)
                        <span class="v-custom-tag" data-expertise-tag="{{ $tag }}">
                            <span class="v-custom-tag-text" title="Klik untuk ubah">{{ $tag }}</span>
                            <button type="button" class="v-custom-tag-remove" aria-label="Hapus {{ $tag }}">×</button>
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        <div style="display:flex;justify-content:flex-end;gap:12px;flex-wrap:wrap;">
            <a href="{{ url()->previous() }}" class="v-btn v-btn-secondary">Kembali</a>
            <button type="submit" class="v-btn v-btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
