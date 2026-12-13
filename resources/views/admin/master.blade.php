@extends('layouts.app', ['role' => 'admin'])

@section('title', '10 - Admin (Staf Prodi): Kelola Data Master, Dosen & Mahasiswa — MOBKRIP')
@section('breadcrumb', 'Admin (Staf Prodi) / Kelola Data Master')

@section('content')
<div class="v-page-header">
    <div>
        <h1 class="v-h2">
            @if ($activeMasterView === 'dosen')
                Input Data Dosen
            @elseif ($activeMasterView === 'mahasiswa')
                Input Data Mahasiswa
            @elseif ($activeMasterView === 'koordinator')
                Input Data Koordinator Skripsi
            @else
                Input Data Mahasiswa dan Dosen
            @endif
        </h1>
        <p class="v-sub" style="margin-top:4px;">Kelola data akun sesuai menu yang dipilih. Penetapan pembimbing hanya dilakukan oleh Koordinator Skripsi.</p>
    </div>
</div>

@if (!$activeMasterView || in_array($activeMasterView, ['mahasiswa', 'dosen'], true))
<div class="v-grid-2" style="margin-bottom:16px;">
    @if (!$activeMasterView || $activeMasterView === 'mahasiswa')
    <div class="v-card" style="padding:16px 18px;">
        <div class="v-h4">Input Mahasiswa dari Excel</div>
        <p class="v-sub" style="font-size:12px;margin:4px 0 10px;">Format: XLSX, XLS, atau CSV. Kolom: nim, nama_lengkap, email, no_whatsapp, password, angkatan, prodi, dosen_wali_nip.</p>
        <form action="{{ route('admin.import', 'mahasiswa') }}" method="POST" enctype="multipart/form-data" style="display:flex;gap:8px;align-items:end;flex-wrap:wrap;">
            @csrf
            <input type="file" name="excel_file" accept=".xlsx,.xls,.csv" class="v-input" style="flex:1;min-width:220px;" required>
            <a href="{{ route('admin.template', 'mahasiswa') }}" class="v-btn v-btn-secondary v-btn-sm">Unduh Template</a>
            <button type="submit" class="v-btn v-btn-primary v-btn-sm">Impor Mahasiswa</button>
        </form>
    </div>
    @endif
    @if (!$activeMasterView || $activeMasterView === 'dosen')
    <div class="v-card" style="padding:16px 18px;">
        <div class="v-h4">Input Dosen Pembimbing dari Excel</div>
        <p class="v-sub" style="font-size:12px;margin:4px 0 10px;">Format: XLSX, XLS, atau CSV. Kolom: nip, nama_lengkap, email, no_whatsapp, password, kuota_maksimal, keahlian, is_dosen_wali.</p>
        <form action="{{ route('admin.import', 'dosen') }}" method="POST" enctype="multipart/form-data" style="display:flex;gap:8px;align-items:end;flex-wrap:wrap;">
            @csrf
            <input type="file" name="excel_file" accept=".xlsx,.xls,.csv" class="v-input" style="flex:1;min-width:220px;" required>
            <a href="{{ route('admin.template', 'dosen') }}" class="v-btn v-btn-secondary v-btn-sm">Unduh Template</a>
            <button type="submit" class="v-btn v-btn-primary v-btn-sm">Impor Dosen</button>
        </form>
    </div>
    @endif
</div>
@endif

{{-- Form Input / Edit Data Dosen & Mahasiswa (DB POST / PUT) --}}
<form id="adminDbUserForm"
      action="{{ route('admin.master.store') }}"
      enctype="multipart/form-data"
      data-store-url="{{ route('admin.master.store') }}"
      data-active-master-view="{{ $activeMasterView }}"
      data-update-template="{{ route('admin.master.update', ['id' => '__ID__']) }}"
      method="POST"
      class="v-card-stripped">
    @csrf
    <input type="hidden" name="_method" id="adminFormMethod" value="POST">

    <div class="v-card-strip">
        <span id="adminFormBannerTitle">
            @if ($activeMasterView === 'mahasiswa')
                INPUT DATA MAHASISWA BARU
            @elseif ($activeMasterView === 'dosen')
                INPUT DATA DOSEN BARU
            @elseif ($activeMasterView === 'koordinator')
                INPUT DATA KOORDINATOR SKRIPSI BARU
            @else
                INPUT DATA DOSEN / MAHASISWA BARU
            @endif
        </span>
    </div>

    <div class="v-card-body" style="display:flex;flex-direction:column;gap:16px;">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
            <button type="button" id="adminCancelEditBtn" class="v-btn v-btn-ghost v-btn-sm" style="display:none;">Batal Edit</button>
        </div>

        @if (!$activeMasterView)
            <div class="v-filter-row">
                <button type="button" class="v-filter-chip active" data-admin-type="dosen">Input Data Dosen</button>
                <button type="button" class="v-filter-chip" data-admin-type="mahasiswa">Input Data Mahasiswa</button>
                <button type="button" class="v-filter-chip" data-admin-type="koordinator">Koordinator</button>
                <button type="button" class="v-filter-chip" data-admin-type="kaprodi">Kaprodi</button>
            </div>
        @endif

        <input type="hidden" name="role_type" id="newRole" value="{{ old('role_type', $activeMasterView === 'mahasiswa' ? 'mahasiswa' : ($activeMasterView === 'koordinator' ? 'koordinator' : 'dosen')) }}">

        @php
            $oldDosenRoles = old('dosen_roles', []);
            $oldRole1 = $oldDosenRoles[0] ?? '';
            $oldRole2 = $oldDosenRoles[1] ?? '';
        @endphp
        <div id="adminRoleField" class="v-field" style="{{ !in_array($activeMasterView, ['dosen', null], true) ? 'display:none;' : '' }}">
            <label class="v-label" for="newDosenRole1">Role Dosen</label>
            <div class="v-grid-2" style="gap:10px;">
                <select id="newDosenRole1" name="dosen_roles[]" class="v-select">
                    <option value="">-- Role Pertama --</option>
                    <option value="kaprodi" {{ $oldRole1 === 'kaprodi' ? 'selected' : '' }}>Kaprodi</option>
                    <option value="dosen_pembimbing" {{ $oldRole1 === 'dosen_pembimbing' ? 'selected' : '' }}>Dosen Pembimbing</option>
                    <option value="dosen_wali" {{ $oldRole1 === 'dosen_wali' ? 'selected' : '' }}>Dosen Wali</option>
                </select>
                <select id="newDosenRole2" name="dosen_roles[]" class="v-select">
                    <option value="">-- Role Kedua (opsional) --</option>
                    <option value="kaprodi" {{ $oldRole2 === 'kaprodi' ? 'selected' : '' }}>Kaprodi</option>
                    <option value="dosen_pembimbing" {{ $oldRole2 === 'dosen_pembimbing' ? 'selected' : '' }}>Dosen Pembimbing</option>
                    <option value="dosen_wali" {{ $oldRole2 === 'dosen_wali' ? 'selected' : '' }}>Dosen Wali</option>
                </select>
            </div>
            <div style="font-size:11px;color:var(--v-text-sec);margin-top:4px;">Bisa pilih dua, misalnya Dosen Wali + Dosen Pembimbing.</div>
        </div>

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
            <div class="v-field">
                <label class="v-label" for="newPassword">Password Akun</label>
                <div style="position:relative;display:flex;align-items:center;">
                    <input id="newPassword" name="password" type="password" class="v-input" style="padding-right:92px;" placeholder="Kosongkan jika menggunakan NIM/NIP" value="{{ old('password') }}">
                    <button type="button" data-toggle-password="newPassword" style="position:absolute;right:14px;background:none;border:none;font-size:12px;font-weight:500;color:var(--v-text-sec);cursor:pointer;">Tampilkan</button>
                </div>
            </div>
        </div>

        {{-- Field Khusus Dosen / Kaprodi --}}
        <div id="adminDosenFields" class="v-grid-2" style="gap:16px;{{ $activeMasterView === 'mahasiswa' || $activeMasterView === 'koordinator' ? 'display:none;' : '' }}">
            <div class="v-field">
                <label class="v-label" for="newExpertise">Bidang Keahlian (Ketik bebas, pisahkan koma)</label>
                <input id="newExpertise" name="keahlian" type="text" class="v-input" placeholder="Contoh: Computer Vision, Internet of Things, NLP" value="{{ old('keahlian') }}">
            </div>

            <div class="v-field">
                <label class="v-label" for="newQuota">Kuota Maksimal Bimbingan (Mahasiswa)</label>
                <input id="newQuota" name="kuota_maksimal" type="number" min="1" max="40" class="v-input font-mono" value="{{ old('kuota_maksimal') }}">
            </div>
        </div>

        {{-- Field Khusus Mahasiswa --}}
        <div id="adminMhsFields" class="v-grid-2" style="gap:16px;{{ $activeMasterView === 'mahasiswa' ? '' : 'display:none;' }}">
            <div class="v-field">
                <label class="v-label" for="newAngkatan">Angkatan</label>
                <input id="newAngkatan" name="angkatan" type="number" min="2018" max="2030" class="v-input font-mono" value="{{ old('angkatan', date('Y')) }}">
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

            <div class="v-field">
                <label class="v-label" for="newProdi">Program Studi</label>
                <input id="newProdi" name="prodi" type="text" class="v-input" placeholder="Contoh: Pendidikan Ilmu Komputer" value="{{ old('prodi') }}">
            </div>

        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding-top:4px;">
            <button type="submit" id="adminSubmitUserBtn" class="v-btn v-btn-primary">
                @if ($activeMasterView === 'mahasiswa')
                    Simpan Data Mahasiswa
                @elseif ($activeMasterView === 'koordinator')
                    Simpan Akun Koordinator
                @else
                    Simpan Data Dosen
                @endif
            </button>
        </div>
    </div>
</form>

{{-- Filter Master Data --}}
@if (!$activeMasterView)
    <div class="v-filter-row">
        <button type="button" class="v-filter-chip active" data-master-filter="all">Semua ({{ $users->count() }})</button>
        <button type="button" class="v-filter-chip" data-master-filter="dosen">Dosen ({{ $stats['dosen'] }})</button>
        <button type="button" class="v-filter-chip" data-master-filter="mahasiswa">Mahasiswa ({{ $stats['mahasiswa'] }})</button>
        <button type="button" class="v-filter-chip" data-master-filter="koordinator">Koordinator &amp; Admin</button>
    </div>
@endif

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
                                @if ($u->mahasiswa->dokumen_mahasiswa)
                                    <div style="margin-top:4px;">
                                        <a href="{{ asset('storage/' . $u->mahasiswa->dokumen_mahasiswa) }}" target="_blank" style="color:var(--status-info-text);font-weight:600;">Lihat Dokumen PDF</a>
                                    </div>
                                @endif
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
                                        data-dosen-roles="{{ $u->dosen ? implode(',', array_filter([$u->dosen->is_kaprodi ? 'kaprodi' : null, $u->dosen->is_dosen_wali ? 'dosen_wali' : null])) : '' }}"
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

@endsection
