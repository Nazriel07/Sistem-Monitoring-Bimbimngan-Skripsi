@extends('layouts.app', ['role' => 'admin'])

@section('title', '10 - Admin (Staf Prodi): Kelola Data Master, Dosen & Mahasiswa — MOBKRIP')
@section('breadcrumb', 'Admin (Staf Prodi)  /  Kelola Data Master: Dosen, Mahasiswa & SK')

@section('content')
<div class="v-page-header">
    <div>
        <h1 class="v-h2">Kelola Data Master: Dosen &amp; Mahasiswa</h1>
        <p class="v-sub" style="margin-top:4px;">Input data dosen baru maupun mahasiswa, edit atau hapus akun terdaftar, atur kuota, dan terbitkan SK resmi.</p>
    </div>
    <span class="v-chip v-chip-info">ADMIN STAF PRODI • DATABASE LIVE</span>
</div>

{{-- Ringkasan Master Data --}}
<div class="v-grid-4">
    <div class="v-card" style="padding:18px 20px;display:flex;flex-direction:column;gap:6px;">
        <div style="font-size:11px;font-weight:600;letter-spacing:0.5px;color:var(--v-text-sec);">TOTAL DOSEN AKTIF</div>
        <div class="v-h1" style="font-size:28px;">{{ $stats['dosen'] }}</div>
        <div style="font-size:12px;color:var(--v-sage);font-weight:500;">Terdaftar sebagai Pembimbing</div>
    </div>

    <div class="v-card" style="padding:18px 20px;display:flex;flex-direction:column;gap:6px;">
        <div style="font-size:11px;font-weight:600;letter-spacing:0.5px;color:var(--v-text-sec);">MAHASISWA TERDAFTAR</div>
        <div class="v-h1" style="font-size:28px;">{{ $stats['mahasiswa'] }}</div>
        <div class="font-mono" style="font-size:12px;color:var(--v-text-sec);">Data Master Aktif</div>
    </div>

    <div class="v-card" style="padding:18px 20px;display:flex;flex-direction:column;gap:6px;">
        <div style="font-size:11px;font-weight:600;letter-spacing:0.5px;color:var(--v-text-sec);">KOORDINATOR &amp; KAPRODI</div>
        <div class="v-h1" style="font-size:28px;">{{ $stats['koordinator_kaprodi'] }}</div>
        <div style="font-size:12px;color:var(--v-text-sec);">Akses Verifikasi &amp; Overview</div>
    </div>

    <div class="v-card" style="padding:18px 20px;display:flex;flex-direction:column;gap:6px;">
        <div style="font-size:11px;font-weight:600;letter-spacing:0.5px;color:var(--v-text-sec);">SK MENUNGGU TERBIT</div>
        <div class="v-h1" style="font-size:28px;color:var(--status-warn-text);">{{ $stats['sk_pending'] }}</div>
        <div style="font-size:12px;color:var(--status-warn-text);font-weight:500;">Belum bernomor SK resmi</div>
    </div>
</div>

{{-- Form Input / Edit Data Dosen & Mahasiswa (DB POST / PUT) --}}
<form id="adminDbUserForm"
      action="{{ route('admin.master.store') }}"
      data-store-url="{{ route('admin.master.store') }}"
      data-update-template="{{ route('admin.master.update', ['id' => '__ID__']) }}"
      method="POST"
      class="v-card-stripped">
    @csrf
    <input type="hidden" name="_method" id="adminFormMethod" value="POST">

    <div class="v-card-strip">
        <span id="adminFormBannerTitle">INPUT DATA DOSEN / MAHASISWA BARU</span>
        <span id="adminFormModeBadge" style="color:#94A3B8;font-size:11px;">MODE TAMBAH • SIMPAN KE MYSQL</span>
    </div>

    <div class="v-card-body" style="display:flex;flex-direction:column;gap:16px;">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
            <div class="v-filter-row">
                <span style="font-size:12px;font-weight:600;letter-spacing:0.5px;color:var(--v-text-sec);">TIPE INPUT:</span>
                <button type="button" class="v-filter-chip active" data-admin-type="dosen">+ Input Data Dosen</button>
                <button type="button" class="v-filter-chip" data-admin-type="mahasiswa">+ Input Data Mahasiswa</button>
                <button type="button" class="v-filter-chip" data-admin-type="koordinator">+ Koordinator</button>
                <button type="button" class="v-filter-chip" data-admin-type="kaprodi">+ Kaprodi</button>
            </div>
            <button type="button" id="adminCancelEditBtn" class="v-btn v-btn-ghost v-btn-sm" style="display:none;">Batal Edit</button>
        </div>

        <input type="hidden" name="role_type" id="newRole" value="{{ old('role_type', 'dosen') }}">

        <div class="v-grid-2" style="gap:16px;">
            <div class="v-field">
                <label id="lblNewCode" class="v-label" for="newNip">NIP Dosen (Akun SSO UPI)</label>
                <input id="newNip" name="nomor_induk" type="text" class="v-input font-mono" placeholder="Contoh: 199104222019031004" value="{{ old('nomor_induk') }}" required>
            </div>

            <div class="v-field">
                <label id="lblNewName" class="v-label" for="newName">Nama Lengkap &amp; Gelar Dosen</label>
                <input id="newName" name="nama_lengkap" type="text" class="v-input" placeholder="Contoh: Dr. Bayu Pratama, M.Kom." value="{{ old('nama_lengkap') }}" required>
            </div>
        </div>

        <div class="v-grid-2" style="gap:16px;">
            <div class="v-field">
                <label class="v-label" for="newEmail">Email Institusi UPI</label>
                <input id="newEmail" name="email" type="email" class="v-input" placeholder="nama@upi.edu" value="{{ old('email') }}" required>
            </div>

            <div class="v-field">
                <label class="v-label" for="newWa">No. WhatsApp Aktif</label>
                <input id="newWa" name="no_whatsapp" type="text" class="v-input font-mono" placeholder="+62 812-xxxx-xxxx" value="{{ old('no_whatsapp') }}">
            </div>
        </div>

        {{-- Field Khusus Dosen / Kaprodi --}}
        <div id="adminDosenFields" class="v-grid-2" style="gap:16px;">
            <div class="v-field">
                <label class="v-label" for="newExpertise">Bidang Keahlian (Ketik bebas, pisahkan koma)</label>
                <input id="newExpertise" name="keahlian" type="text" class="v-input" placeholder="Contoh: Computer Vision, Internet of Things, NLP" value="{{ old('keahlian') }}">
            </div>

            <div class="v-field">
                <label class="v-label" for="newQuota">Kuota Maksimal Bimbingan (Mahasiswa)</label>
                <input id="newQuota" name="kuota_maksimal" type="number" min="1" max="40" class="v-input font-mono" value="{{ old('kuota_maksimal', 14) }}">
            </div>
        </div>

        {{-- Field Khusus Mahasiswa --}}
        <div id="adminMhsFields" class="v-grid-2" style="gap:16px;display:none;">
            <div class="v-field">
                <label class="v-label" for="newAngkatan">Angkatan &amp; Program Studi</label>
                <div style="display:flex;gap:10px;">
                    <select id="newAngkatan" name="angkatan" class="v-select font-mono" style="width:120px;">
                        @foreach ([2025, 2024, 2023, 2022, 2021, 2020] as $th)
                            <option value="{{ $th }}" {{ (string) old('angkatan', '2023') === (string) $th ? 'selected' : '' }}>{{ $th }}</option>
                        @endforeach
                    </select>
                    <input id="newProdi" name="prodi" type="text" class="v-input" value="{{ old('prodi', 'Pendidikan Ilmu Komputer') }}">
                </div>
            </div>

            <div class="v-field">
                <label class="v-label" for="newWali">Dosen Wali (Pembimbing Akademik)</label>
                <select id="newWali" name="dosen_wali_id" class="v-select">
                    <option value="">-- Pilih Dosen Wali --</option>
                    @foreach ($dosenWaliList as $dw)
                        <option value="{{ $dw->id }}">{{ $dw->fullName() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding-top:4px;">
            <span class="v-caption">Password default untuk akun baru adalah <span class="font-mono">password</span>.</span>
            <button type="submit" id="adminSubmitUserBtn" class="v-btn v-btn-primary">
                + Simpan Data Dosen
            </button>
        </div>
    </div>
</form>

{{-- Filter Master Data --}}
<div class="v-filter-row">
    <button type="button" class="v-filter-chip active" data-master-filter="all">SEMUA AKUN ({{ $users->count() }})</button>
    <button type="button" class="v-filter-chip" data-master-filter="dosen">DOSEN ({{ $stats['dosen'] }})</button>
    <button type="button" class="v-filter-chip" data-master-filter="mahasiswa">MAHASISWA ({{ $stats['mahasiswa'] }})</button>
    <button type="button" class="v-filter-chip" data-master-filter="koordinator">KOORDINATOR &amp; ADMIN</button>
</div>

{{-- Tabel Data Master Pengguna (Real DB Edit & Delete) --}}
<div class="v-table-card">
    <div class="v-table-wrap">
        <table class="v-table">
            <thead>
                <tr>
                    <th>Nama &amp; NIP / NIM</th>
                    <th style="width:140px;">Peran</th>
                    <th>Bidang Keahlian / Prodi &amp; Wali</th>
                    <th style="width:105px;">Kuota / Angk.</th>
                    <th style="width:95px;">Status</th>
                    <th style="width:200px;">Aksi (Edit / Hapus)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                    @php
                        $pRole = $u->portalRole();
                        $filterGroup = in_array($pRole, ['dosen', 'kaprodi'], true) ? 'dosen' : ($pRole === 'mahasiswa' ? 'mahasiswa' : 'koordinator');
                        $roleBadge = match ($pRole) {
                            'dosen' => ['v-chip-acc', 'DOSEN'],
                            'kaprodi' => ['v-chip-neutral', 'KAPRODI / DOSEN'],
                            'koordinator' => ['v-chip-neutral', 'KOORDINATOR'],
                            'mahasiswa' => ['v-chip-info', 'MAHASISWA'],
                            default => ['v-chip-info', 'ADMIN'],
                        };
                        $keahlianCsv = $u->dosen ? $u->dosen->keahlian->pluck('nama_keahlian')->implode(', ') : '';
                        $usedQuota = $u->dosen ? (int) ($bebanMap[$u->dosen->id] ?? 0) : 0;
                    @endphp
                    <tr data-master-row="{{ $filterGroup }}">
                        <td>
                            <div style="font-weight:600;">{{ $u->nama_lengkap }}</div>
                            <div class="font-mono" style="font-size:12px;color:var(--v-text-sec);">{{ $u->nomor_induk }} • {{ $u->email }}</div>
                        </td>
                        <td><span class="v-chip {{ $roleBadge[0] }}">{{ $roleBadge[1] }}</span></td>
                        <td style="font-size:13px;color:var(--v-text-sec);">
                            @if ($u->dosen)
                                {{ $keahlianCsv ?: 'Belum ada tag keahlian' }}
                            @elseif ($u->mahasiswa)
                                {{ $u->mahasiswa->prodi }} • Wali: {{ $u->mahasiswa->dosenWali?->fullName() ?? '—' }}
                            @else
                                Staf Prodi • Manajemen Master Data &amp; SK
                            @endif
                        </td>
                        <td class="font-mono" style="font-size:13px;font-weight:600;">
                            @if ($u->dosen)
                                {{ $usedQuota }} / {{ $u->dosen->kuota_bimbingan_default }}
                            @elseif ($u->mahasiswa)
                                {{ $u->mahasiswa->angkatan }}
                            @else
                                —
                            @endif
                        </td>
                        <td><span class="v-chip {{ $u->is_active ? 'v-chip-acc' : 'v-chip-err' }}">{{ $u->is_active ? 'AKTIF' : 'NONAKTIF' }}</span></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                <button type="button"
                                        class="v-btn v-btn-ghost v-btn-sm"
                                        data-admin-edit-db
                                        data-id="{{ $u->id }}"
                                        data-role="{{ $pRole }}"
                                        data-code="{{ $u->nomor_induk }}"
                                        data-name="{{ $u->nama_lengkap }}"
                                        data-email="{{ $u->email }}"
                                        data-wa="{{ $u->no_whatsapp }}"
                                        data-expertise="{{ $keahlianCsv }}"
                                        data-quota="{{ $u->dosen?->kuota_bimbingan_default ?? 14 }}"
                                        data-angkatan="{{ $u->mahasiswa?->angkatan ?? 2023 }}"
                                        data-prodi="{{ $u->mahasiswa?->prodi ?? 'Pendidikan Ilmu Komputer' }}"
                                        data-wali="{{ $u->mahasiswa?->dosen_wali_id ?? '' }}">
                                    Edit
                                </button>

                                @if ($u->id !== auth()->id())
                                    <form action="{{ route('admin.master.destroy', $u->id) }}" method="POST" style="display:inline;" data-confirm-delete-form>
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="v-btn v-btn-err-outline v-btn-sm" data-admin-delete-trigger>Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Tabel Penerbitan SK Pembimbing oleh Admin (Flowchart g6) --}}
<div class="v-table-card">
    <div style="background:var(--v-subtle);border-bottom:1px solid var(--v-border);padding:14px 20px;display:flex;align-items:center;justify-content:space-between;">
        <h2 class="v-h4">Daftar Penetapan Pembimbing &amp; Penerbitan SK Resmi</h2>
        <span class="v-caption">Admin menerbitkan SK setelah pembimbing ditetapkan Koordinator</span>
    </div>
    <div class="v-table-wrap">
        <table class="v-table">
            <thead>
                <tr>
                    <th>Mahasiswa &amp; Judul</th>
                    <th style="width:240px;">Pembimbing 1 &amp; 2</th>
                    <th style="width:170px;">Nomor SK</th>
                    <th style="width:160px;">Aksi SK</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($skReadyList as $sk)
                    <tr>
                        <td>
                            <div style="font-weight:600;">{{ $sk->mahasiswa->nama_mahasiswa }} (<span class="font-mono">{{ $sk->mahasiswa->nim }}</span>)</div>
                            <div style="font-size:13px;color:var(--v-text-sec);margin-top:2px;">{{ $sk->judul_final }}</div>
                        </td>
                        <td style="font-size:13px;">
                            <div>P1: {{ $sk->pembimbing1?->fullName() ?? '—' }}</div>
                            <div style="color:var(--v-text-sec);">P2: {{ $sk->pembimbing2?->fullName() ?? '—' }}</div>
                        </td>
                        <td class="font-mono" style="font-size:12px;">
                            {{ $sk->nomor_sk ?: 'Belum Terbit' }}
                        </td>
                        <td>
                            <form action="{{ route('admin.sk.issue', $sk->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="v-btn v-btn-sage-outline v-btn-sm">
                                    {{ $sk->nomor_sk ? 'Terbitkan Ulang SK' : 'Terbitkan SK' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
