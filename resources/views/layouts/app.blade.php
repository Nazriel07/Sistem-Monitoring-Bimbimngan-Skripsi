<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MOBKRIP — Monitoring Bimbingan Skripsi')</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fira+Code:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@php
    $authUser = auth()->user();
    $activeRole = $role ?? ($authUser ? $authUser->portalRole() : 'mahasiswa');
    $portalMeta = [
        'mahasiswa' => [
            'chip' => 'PORTAL MAHASISWA',
            'chip_class' => 'v-chip-info',
            'items' => [
                ['label' => 'Pengajuan Judul', 'route' => 'mahasiswa.pengajuan', 'icon' => 'doc'],
                ['label' => 'Jadwal & Booking', 'route' => 'mahasiswa.jadwal', 'icon' => 'cal'],
                ['label' => 'Progres & Riwayat', 'route' => 'mahasiswa.progres', 'icon' => 'chart'],
            ],
        ],
        'dosen' => [
            'chip' => 'PORTAL DOSEN PEMBIMBING',
            'chip_class' => 'v-chip-acc',
            'items' => [
                ['label' => 'Dashboard Bimbingan', 'route' => 'dosen.dashboard', 'icon' => 'grid'],
                ['label' => 'Detail Bimbingan', 'route' => 'dosen.detail', 'icon' => 'doc'],
                ['label' => 'Atur Jadwal', 'route' => 'dosen.jadwal', 'icon' => 'cal'],
            ],
        ],
        'koordinator' => [
            'chip' => 'KOORDINATOR SKRIPSI',
            'chip_class' => 'v-chip-neutral',
            'items' => [
                ['label' => 'Ploting & Kuota', 'route' => 'koordinator.penetapan', 'icon' => 'grid'],
                ['label' => 'Dosen Pembimbing', 'route' => 'koordinator.dosen', 'icon' => 'grid'],
            ],
        ],
        'kaprodi' => [
            'chip' => 'KAPRODI & DOSEN WALI',
            'chip_class' => 'v-chip-neutral',
            'items' => [
                ['label' => 'Overview Angkatan', 'route' => 'kaprodi.overview', 'icon' => 'grid'],
            ],
        ],
        'admin' => [
            'chip' => 'PORTAL ADMIN',
            'chip_class' => 'v-chip-info',
            'items' => [
                ['label' => 'Data Master & Akun', 'route' => 'admin.master', 'icon' => 'grid'],
            ],
        ],
    ];
    if ($activeRole === 'admin') {
        $portalMeta['admin']['items'] = [
            ['label' => 'Input Data Mahasiswa & Dosen', 'route' => 'admin.master', 'icon' => 'grid', 'params' => []],
            ['label' => 'Dosen', 'route' => 'admin.master', 'icon' => 'grid', 'params' => ['view' => 'dosen']],
            ['label' => 'Mahasiswa', 'route' => 'admin.master', 'icon' => 'grid', 'params' => ['view' => 'mahasiswa']],
            ['label' => 'Koordinator Skripsi', 'route' => 'admin.master', 'icon' => 'grid', 'params' => ['view' => 'koordinator']],
        ];
    }
    $meta = $portalMeta[$activeRole] ?? $portalMeta['mahasiswa'];
    $userInitials = $authUser ? $authUser->initials() : 'SU';
    $userName = $authUser?->nama_lengkap ?? 'Pengguna UPI';
    $userCode = $authUser?->nomor_induk ?? '-';
    $userPhoto = $authUser?->foto_profil ? asset('storage/' . $authUser->foto_profil) : null;
    $hasAlertDot = ($topDeadlineReminders ?? collect())->isNotEmpty() || ($topInactiveStudents ?? collect())->isNotEmpty();
    $hasAlertDot = $hasAlertDot || ($topNotifications ?? collect())->isNotEmpty();
@endphp

<div id="sidebarBackdrop" class="v-sidebar-backdrop"></div>

<div class="v-shell">
    <aside id="verdanaSidebar" class="v-sidebar">
        <div class="v-sidebar-top">
            <div class="v-brand-row">
                <a href="{{ route('login') }}" class="v-brand-link">
                    <img src="{{ asset('assets/icon.png') }}" alt="MOBKRIP" class="v-logo-mark">
                    <div>
                        <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:16px;font-weight:700;color:var(--v-text);">MOBKRIP</div>
                        <div style="font-size:11px;color:var(--v-text-sec);line-height:1.25;">Monitoring Bimbingan Skripsi</div>
                    </div>
                </a>
                <button type="button" id="mobileCloseBtn" class="v-icon-btn v-mobile-close-btn" aria-label="Tutup Menu">✕</button>
            </div>

            <div>
                <span class="v-chip {{ $meta['chip_class'] }}">{{ $meta['chip'] }}</span>
            </div>

            <nav class="v-nav-list">
                @foreach ($meta['items'] as $item)
                    @php
                        $itemParams = $item['params'] ?? [];
                        $isActive = request()->routeIs($item['route']);
                        if ($activeRole === 'admin') {
                            $isActive = empty($itemParams)
                                ? request()->query('view') === null
                                : request()->query('view') === ($itemParams['view'] ?? null);
                        }
                    @endphp
                    <a href="{{ route($item['route'], $itemParams) }}" class="v-nav-item {{ $isActive ? 'active' : '' }}">
                        @if ($item['icon'] === 'grid')
                            <svg viewBox="0 0 14 14" fill="currentColor"><path d="M0 0H6V6H0V0ZM8 0H14V6H8V0ZM0 8H6V14H0V8ZM8 8H14V14H8V8Z"/></svg>
                        @elseif ($item['icon'] === 'cal')
                            <svg viewBox="0 0 14 14" fill="currentColor"><path d="M2 0H12C13.1 0 14 0.9 14 2V12C14 13.1 13.1 14 12 14H2C0.9 14 0 13.1 0 12V2C0 0.9 0.9 0 2 0ZM2 4V12H12V4H2Z"/></svg>
                        @elseif ($item['icon'] === 'chart')
                            <svg viewBox="0 0 17 10" fill="currentColor"><path d="M0 10L5 5L9 9L15 2V6H17V0H11V2H13.5L9 7L5 3L0 8V10Z"/></svg>
                        @else
                            <svg viewBox="0 0 14 15" fill="currentColor"><path d="M2 0H10L14 4V14C14 14.55 13.55 15 13 15H2C1.45 15 1 14.55 1 14V1C1 0.45 1.45 0 2 0ZM9 1.5V5H12.5L9 1.5Z"/></svg>
                        @endif
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach

                @if (in_array($activeRole, ['kaprodi', 'dosen'], true) && ($dosenWaliList ?? collect())->isNotEmpty())
                    @php
                        $visibleDosenWali = $activeRole === 'kaprodi'
                            ? $dosenWaliList
                            : ($authUser?->dosen?->is_dosen_wali
                                ? $dosenWaliList->where('id', $authUser->dosen->id)
                                : collect());
                    @endphp
                    @if ($visibleDosenWali->isNotEmpty())
                        <div class="v-nav-divider"></div>
                        <div style="font-size:11px;font-weight:600;letter-spacing:0.5px;color:var(--v-text-sec);padding:4px 12px;">DOSEN WALI</div>
                        @foreach ($visibleDosenWali as $wali)
                            @php
                                $waliUrl = $activeRole === 'dosen'
                                    ? route('dosen.perwalian')
                                    : route('kaprodi.overview', ['wali' => $wali->id]);
                                $waliActive = $activeRole === 'dosen'
                                    ? request()->routeIs('dosen.perwalian')
                                    : request()->routeIs('kaprodi.overview') && (int) request()->query('wali') === (int) $wali->id;
                            @endphp
                            <a href="{{ $waliUrl }}" class="v-nav-item {{ $waliActive ? 'active' : '' }}" style="height:auto;min-height:38px;padding:7px 12px;">
                                <svg viewBox="0 0 14 14" fill="currentColor"><path d="M7 7C9.21 7 11 5.21 11 3.5C11 1.79 9.21 0 7 0C4.79 0 3 1.79 3 3.5C3 5.21 4.79 7 7 9C3.67 9 0 10.67 0 13V14H14V13C14 10.67 10.33 9 7 9Z"/></svg>
                                <span style="font-size:12px;">{{ $wali->fullName() }}</span>
                            </a>
                        @endforeach
                    @endif
                @endif

                @if ($activeRole === 'dosen' && ($dosenStudents ?? collect())->isNotEmpty())
                    <div class="v-nav-divider"></div>
                    <div style="font-size:11px;font-weight:600;letter-spacing:0.5px;color:var(--v-text-sec);padding:4px 12px;">DOSEN PEMBIMBING</div>
                    <div style="position:relative;">
                        <button type="button" class="v-nav-item" data-student-menu-toggle aria-expanded="false" style="width:100%;border:0;background:none;text-align:left;cursor:pointer;">
                            <svg viewBox="0 0 14 14" fill="currentColor"><path d="M7 7C9.21 7 11 5.21 11 3.5C11 1.79 9.21 0 7 0C4.79 0 3 1.79 3 3.5C3 5.21 4.79 7 7 7ZM7 9C3.67 9 0 10.67 0 13V14H14V13C14 10.67 10.33 9 7 9Z"/></svg>
                            <span style="flex:1;">Daftar Mahasiswa</span>
                            <span data-student-menu-arrow style="font-size:10px;">▼</span>
                        </button>
                        <div data-student-menu style="display:none;margin:4px 0 4px 22px;padding-left:8px;border-left:1px solid var(--v-border);">
                            @foreach ($dosenStudents as $student)
                                <a href="{{ route('dosen.detail', ['nim' => $student->nim]) }}" class="v-nav-item {{ request()->route('nim') === $student->nim ? 'active' : '' }}" style="height:auto;min-height:38px;padding:7px 10px;">
                                    <span>
                                        <span style="display:block;font-size:12px;font-weight:600;">{{ $student->nama_mahasiswa }}</span>
                                        <span class="font-mono" style="display:block;font-size:10px;color:var(--v-text-sec);">{{ $student->nim }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="v-nav-divider"></div>

                <a href="{{ route('profil.edit') }}" class="v-nav-item {{ request()->routeIs('profil.edit') ? 'active' : '' }}">
                    <svg viewBox="0 0 14 14" fill="currentColor"><path d="M7 7C9.21 7 11 5.21 11 3.5C11 1.79 9.21 0 7 0C4.79 0 3 1.79 3 3.5C3 5.21 4.79 7 7 7ZM7 9C3.67 9 0 10.67 0 13V14H14V13C14 10.67 10.33 9 7 9Z"/></svg>
                    <span>Edit Profil</span>
                </a>

                @if ($authUser && $authUser->role === 'admin')
                    <div class="v-nav-divider"></div>
                    <div style="font-size:11px;font-weight:600;letter-spacing:0.5px;color:var(--v-text-sec);padding:4px 12px;">GANTI PORTAL PERAN</div>
                    <a href="{{ route('admin.master') }}" class="v-nav-item" style="height:36px;font-size:13px;"><span>Admin (Staf Prodi)</span></a>
                    <a href="{{ route('mahasiswa.pengajuan') }}" class="v-nav-item" style="height:36px;font-size:13px;"><span>Mahasiswa</span></a>
                    <a href="{{ route('dosen.dashboard') }}" class="v-nav-item" style="height:36px;font-size:13px;"><span>Dosen Pembimbing</span></a>
                    <a href="{{ route('koordinator.penetapan') }}" class="v-nav-item" style="height:36px;font-size:13px;"><span>Koordinator Skripsi</span></a>
                    <a href="{{ route('kaprodi.overview') }}" class="v-nav-item" style="height:36px;font-size:13px;"><span>Kaprodi &amp; Wali</span></a>
                    <div class="v-nav-divider"></div>
                @endif

                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="v-nav-item" style="width:100%;height:36px;font-size:13px;color:var(--status-crit-text);background:none;border:none;cursor:pointer;text-align:left;">
                        <span>Keluar</span>
                    </button>
                </form>
            </nav>
        </div>

        <div class="v-sidebar-user">
            @if ($userPhoto)
                <img src="{{ $userPhoto }}" alt="Foto {{ $userName }}" class="v-avatar v-av-36" style="object-fit:cover;">
            @else
                <div class="v-avatar v-av-36">{{ $userInitials }}</div>
            @endif
            <div style="min-width:0;">
                <div style="font-size:13px;font-weight:600;color:var(--v-text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $userName }}</div>
                <div class="font-mono" style="font-size:11px;color:var(--v-text-sec);">{{ $userCode }}</div>
            </div>
        </div>
    </aside>

    <div class="v-main">
        <header class="v-topbar">
            <div class="v-topbar-left">
                <button type="button" id="mobileMenuBtn" class="v-icon-btn v-mobile-menu-btn" aria-label="Buka Menu">
                    <svg width="18" height="14" viewBox="0 0 18 14" fill="none">
                        <path d="M1 1H17M1 7H17M1 13H17" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>

            <div class="v-topbar-actions">
                <div style="position:relative;">
                    <button type="button" id="notifBellBtn" class="v-icon-btn" aria-label="Notifikasi">
                        <svg width="14" height="15" viewBox="0 0 14 15" fill="currentColor">
                            <path d="M7 0C4.79 0 3 1.79 3 4V8L1 10V11H13V10L11 8V4C11 1.79 9.21 0 7 0ZM5.5 12C5.5 12.83 6.17 13.5 7 13.5C7.83 13.5 8.5 12.83 8.5 12H5.5Z"/>
                        </svg>
                        @if ($hasAlertDot)
                            <span class="v-bell-dot"></span>
                        @endif
                    </button>

                    <div id="notifDropdown" class="v-notif-dropdown">
                        <div class="v-h4">Notifikasi Monitoring</div>
                        @forelse ($topNotifications ?? [] as $notif)
                            @php
                                $notifStyle = match ($notif->jenis_pengingat) {
                                    'jadwal_bimbingan' => ['var(--status-info-bg)', 'var(--status-info-border)', 'var(--status-info-text)', 'BOOKING BIMBINGAN'],
                                    'verifikasi_judul' => [$notif->judul === 'Pengajuan Judul Perlu Perbaikan' ? 'var(--status-crit-bg)' : 'var(--status-acc-bg)', $notif->judul === 'Pengajuan Judul Perlu Perbaikan' ? 'var(--status-crit-border)' : 'var(--status-acc-border)', $notif->judul === 'Pengajuan Judul Perlu Perbaikan' ? 'var(--status-crit-text)' : 'var(--status-acc-text)', 'VERIFIKASI JUDUL'],
                                    'h_min_1_revisi', 'hari_h_revisi', 'terlambat' => ['var(--status-warn-bg)', 'var(--status-warn-border)', 'var(--status-warn-text)', 'REVISI BIMBINGAN'],
                                    default => ['var(--v-subtle)', 'var(--v-border)', 'var(--v-text-sec)', 'NOTIFIKASI'],
                                };
                            @endphp
                            <div style="background:{{ $notifStyle[0] }};border:1px solid {{ $notifStyle[1] }};border-radius:8px;padding:10px 12px;">
                                <div style="font-size:11px;font-weight:700;letter-spacing:0.5px;color:{{ $notifStyle[2] }};">{{ $notifStyle[3] }}</div>
                                <div style="font-size:12px;font-weight:600;color:var(--v-text);margin-top:2px;">{{ $notif->judul }}</div>
                                <div style="font-size:12px;color:var(--v-text-sec);margin-top:2px;">{{ $notif->pesan }}</div>
                            </div>
                        @empty
                            <div class="v-subbox" style="font-size:12px;color:var(--v-text-sec);">
                                Tidak ada notifikasi baru.
                            </div>
                        @endforelse
                    </div>
                </div>

                <button type="button" class="v-theme-btn" data-toggle-theme>
                    <span data-theme-label aria-label="Tema terang">☀</span>
                </button>

                <div class="v-user-pill">
                    @if ($userPhoto)
                        <img src="{{ $userPhoto }}" alt="Foto {{ $userName }}" class="v-avatar v-av-24" style="object-fit:cover;">
                    @else
                        <span class="v-avatar v-av-24" style="background:var(--v-sage);">{{ substr($userInitials, 0, 1) }}</span>
                    @endif
                    <span class="v-user-pill-name">{{ $userName }}</span>
                </div>
            </div>
        </header>

        <main class="v-content">
            @if (session('success'))
                <div class="v-subbox" style="border-color:var(--v-sage);background:var(--status-acc-bg);color:var(--status-acc-text);font-weight:500;display:flex;align-items:center;justify-content:space-between;gap:12px;">
                    <span>✓ {{ session('success') }}</span>
                </div>
            @endif

            @if (session('error') || $errors->any())
                <div class="v-alert v-alert-err" style="padding:12px 16px;">
                    <div style="font-size:13px;font-weight:500;color:var(--status-crit-text);">
                        {{ session('error') ?: $errors->first() }}
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<div id="mokribToast" class="v-toast"></div>
</body>
</html>
