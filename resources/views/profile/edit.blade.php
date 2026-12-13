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
        @if ($profileUser->foto_profil)
            <img src="{{ asset('storage/' . $profileUser->foto_profil) }}" alt="Foto {{ $profileUser->nama_lengkap }}" class="v-avatar v-av-72" style="object-fit:cover;">
        @else
            <div class="v-avatar v-av-72">{{ $profileUser->initials() }}</div>
        @endif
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

    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="v-card" style="display:flex;flex-direction:column;gap:20px;">
        @csrf
        @method('PUT')
        <input type="hidden" name="target_user_id" value="{{ $profileUser->id }}">

        <div class="v-field">
            <label class="v-label" for="fotoProfil">Foto Profil</label>
            <input id="fotoProfil" name="foto_profil" type="file" class="v-input" accept="image/jpeg,image/png,image/webp">
            <span class="v-caption">JPG, PNG, atau WEBP. Maksimal 2 MB.</span>
        </div>

        <div class="v-h4">Informasi Kontak Aktif</div>

        <div class="v-grid-2">
            <div class="v-field">
                <label class="v-label" for="namaLengkap">Nama Lengkap</label>
                <input id="namaLengkap" name="nama_lengkap" type="text" class="v-input" value="{{ old('nama_lengkap', $profileUser->nama_lengkap) }}" required>
            </div>
            <div class="v-field">
                <label class="v-label" for="nomorInduk">{{ $profileUser->mahasiswa ? 'NIM' : 'NIP' }}</label>
                <input id="nomorInduk" name="nomor_induk" type="text" class="v-input font-mono" value="{{ old('nomor_induk', $profileUser->nomor_induk) }}" required>
            </div>
        </div>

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

        @if ($profileUser->mahasiswa)
            <div style="height:1px;background:var(--v-divider);"></div>
            <div class="v-h4">Data Mahasiswa</div>
            <div class="v-grid-2">
                <div class="v-field">
                    <label class="v-label" for="angkatanInput">Angkatan</label>
                    <input id="angkatanInput" name="angkatan" type="number" min="2018" max="2030" class="v-input font-mono" value="{{ old('angkatan', $profileUser->mahasiswa->angkatan) }}">
                </div>
                <div class="v-field">
                    <label class="v-label" for="prodiInput">Program Studi</label>
                    <input id="prodiInput" name="prodi" type="text" class="v-input" value="{{ old('prodi', $profileUser->mahasiswa->prodi) }}">
                </div>
                <div class="v-field">
                    <label class="v-label" for="waliInput">Dosen Wali</label>
                    <select id="waliInput" name="dosen_wali_id" class="v-select">
                        <option value="">-- Pilih Dosen Wali --</option>
                        @foreach ($dosenWaliList as $wali)
                            <option value="{{ $wali->id }}" {{ (string) old('dosen_wali_id', $profileUser->mahasiswa->dosen_wali_id) === (string) $wali->id ? 'selected' : '' }}>{{ $wali->fullName() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="v-field">
                    <label class="v-label" for="dokumenMahasiswa">Dokumen Mahasiswa (PDF)</label>
                    <input id="dokumenMahasiswa" name="dokumen_mahasiswa" type="file" class="v-input" accept="application/pdf">
                    @if ($profileUser->mahasiswa->dokumen_mahasiswa)
                        <a href="{{ asset('storage/' . $profileUser->mahasiswa->dokumen_mahasiswa) }}" target="_blank" class="v-btn v-btn-sage-outline v-btn-sm" style="margin-top:8px;">Lihat Dokumen PDF</a>
                    @endif
                </div>
            </div>
        @endif

        @if ($profileUser->dosen)
            <div style="height:1px;background:var(--v-divider);"></div>

            <div style="display:flex;flex-direction:column;gap:12px;">
                <div>
                    <div class="v-h4">Bidang Keahlian Pembimbingan (Role Dosen)</div>
                    <p class="v-sub" style="font-size:13px;margin-top:4px;">Ketik dan kelola sendiri bidang keahlian pembimbingan Anda (tekan Enter atau klik Tambah).</p>
                </div>

                <div class="v-field" style="max-width:240px;">
                    <label class="v-label" for="kuotaInput">Kuota Maksimal Bimbingan</label>
                    <input id="kuotaInput" name="kuota_maksimal" type="number" min="1" max="40" class="v-input font-mono" value="{{ old('kuota_maksimal', $profileUser->dosen->kuota_bimbingan_default) }}">
                </div>

                <div class="v-tag-input-row">
                    <input id="expertiseInput" type="text" class="v-input" placeholder="Ketik bidang keahlian baru (misal: Keamanan Jaringan, EdTech, NLP)...">
                    <button type="button" id="addExpertiseBtn" class="v-btn v-btn-secondary">Tambah</button>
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
