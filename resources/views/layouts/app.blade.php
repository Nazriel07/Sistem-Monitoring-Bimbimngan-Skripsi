<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMBIRA UPI — Monitoring Bimbingan Skripsi')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@php
    $activeRole = $role ?? 'dosen';
    $roleProfiles = [
        'mahasiswa' => [
            'sub' => 'Portal Mahasiswa',
            'initials' => 'RP',
            'badge_label' => 'Raka Pratama • 220511042',
            'items' => [
                ['label' => 'Pengajuan Judul', 'route' => 'mahasiswa.pengajuan', 'count' => 'ACC', 'count_class' => 'pill-acc'],
                ['label' => 'Jadwal & Booking', 'route' => 'mahasiswa.jadwal', 'count' => '2', 'count_class' => 'pill-info'],
                ['label' => 'Progres & Riwayat', 'route' => 'mahasiswa.progres', 'count' => '1', 'count_class' => 'pill-warn'],
            ],
        ],
        'dosen' => [
            'sub' => 'Portal Dosen',
            'initials' => 'HW',
            'badge_label' => 'Dr. Hendra Wijaya • Dosen',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'dosen.dashboard', 'count' => '3', 'count_class' => 'pill-crit'],
                ['label' => 'Detail & Jadwal', 'route' => 'dosen.detail', 'count' => '2', 'count_class' => 'pill-warn'],
            ],
        ],
        'koordinator' => [
            'sub' => 'Portal Koordinator',
            'initials' => 'KS',
            'badge_label' => 'Dr. Kurniawan • Koordinator',
            'items' => [
                ['label' => 'Ploting Pembimbing', 'route' => 'koordinator.penetapan', 'count' => '6', 'count_class' => 'pill-info'],
            ],
        ],
        'kaprodi' => [
            'sub' => 'Portal Kaprodi & Wali',
            'initials' => 'KP',
            'badge_label' => 'Prof. Budi S. • Kaprodi',
            'items' => [
                ['label' => 'Overview Angkatan', 'route' => 'kaprodi.overview', 'count' => '148', 'count_class' => 'pill-info'],
            ],
        ],
    ];
    $currentProfile = $roleProfiles[$activeRole] ?? $roleProfiles['dosen'];
@endphp

<div id="sidebarBackdrop" class="sidebar-backdrop"></div>

<div class="bento-shell">
    <aside id="bentoSidebar" class="bento-sidebar">
        <div class="sidebar-top">
            <div class="brand-row">
                <a href="{{ route('login') }}" class="brand-left">
                    <div class="logo-mark">
                        <svg width="20" height="17" viewBox="0 0 20 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 0L0 5.5L10 11L20 5.5L10 0Z" fill="white"/>
                            <path d="M3 8.5V13C3 14.9 6.1 16.5 10 16.5C13.9 16.5 17 14.9 17 13V8.5L10 12.1L3 8.5Z" fill="white"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:15px;font-weight:700;color:var(--text-primary);">SIMBIRA UPI</div>
                        <div style="font-size:11px;font-weight:500;color:var(--text-secondary);">{{ $currentProfile['sub'] }}</div>
                    </div>
                </a>
                <button type="button" id="mobileCloseBtn" class="circle-btn mobile-close-btn" aria-label="Tutup Menu" style="width:32px;height:32px;font-size:14px;">✕</button>
            </div>

            <nav class="nav-list">
                @foreach ($currentProfile['items'] as $item)
                    @php $isActive = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}" class="nav-pill {{ $isActive ? 'active' : '' }}">
                        <span>{{ $item['label'] }}</span>
                        @if (!empty($item['count']))
                            <span class="nav-count {{ $isActive ? '' : $item['count_class'] }}">{{ $item['count'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div style="padding-top:10px;border-top:1px solid var(--border-color);">
                <div style="font-size:11px;font-weight:600;color:var(--text-muted);padding:0 12px 6px;">PORTAL PERAN</div>
                <nav class="nav-list">
                    <a href="{{ route('mahasiswa.pengajuan') }}" class="nav-pill" style="height:36px;font-size:13px;"><span>Mahasiswa</span></a>
                    <a href="{{ route('dosen.dashboard') }}" class="nav-pill" style="height:36px;font-size:13px;"><span>Dosen</span></a>
                    <a href="{{ route('koordinator.penetapan') }}" class="nav-pill" style="height:36px;font-size:13px;"><span>Koordinator</span></a>
                    <a href="{{ route('kaprodi.overview') }}" class="nav-pill" style="height:36px;font-size:13px;"><span>Kaprodi &amp; Wali</span></a>
                </nav>
            </div>
        </div>

        <div class="sidebar-bottom">
            <a href="{{ route('profil.edit', ['role' => $activeRole]) }}" class="nav-pill {{ request()->routeIs('profil.edit') ? 'active' : '' }}">
                <span>Edit Profil</span>
            </a>
            <a href="{{ route('login') }}" class="nav-pill" style="color:var(--status-crit-text);">
                <span>Keluar</span>
            </a>
        </div>
    </aside>

    <div class="bento-main">
        <header class="bento-topbar">
            <div class="topbar-left">
                <button type="button" id="mobileMenuBtn" class="circle-btn mobile-menu-btn" aria-label="Buka Menu">
                    <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 1H17M1 7H17M1 13H17" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
                <div class="topbar-title">@yield('header_title', 'SIMBIRA UPI')</div>
            </div>

            <div class="topbar-controls">
                <button type="button" class="circle-btn" aria-label="Cari" onclick="showSimbiraToast('Gunakan kolom filter atau pencarian pada tabel.')">
                    <span style="font-size:15px;color:var(--text-secondary);">⌕</span>
                </button>

                <div style="position:relative;">
                    <button type="button" id="notifBellBtn" class="circle-btn" aria-label="Notifikasi">
                        <svg width="14" height="16" viewBox="0 0 14 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 0.5C4.79 0.5 3 2.29 3 4.5V8.5L1 10.5V11.5H13V10.5L11 8.5V4.5C11 2.29 9.21 0.5 7 0.5ZM5.5 12.5C5.5 13.33 6.17 14 7 14C7.83 14 8.5 13.33 8.5 12.5H5.5Z" fill="currentColor" style="color:var(--text-primary);"/>
                        </svg>
                        <span class="alert-dot"></span>
                    </button>

                    <div id="notifDropdown" class="notif-dropdown">
                        <div class="h-card">Notifikasi Monitoring</div>
                        <div class="bento-subcard" style="background:var(--status-warn-bg);border:none;">
                            <div style="font-size:12px;font-weight:700;color:var(--status-warn-text);">⏰ Pengingat H-1</div>
                            <div style="font-size:12px;color:var(--status-warn-text);">Budi Santoso — Revisi Bab 3 jatuh tempo besok.</div>
                        </div>
                        <div class="bento-subcard" style="background:var(--status-crit-bg);border:none;">
                            <div style="font-size:12px;font-weight:700;color:var(--status-crit-text);">🚨 Pasif &gt; 1 Bulan</div>
                            <div style="font-size:12px;color:var(--status-crit-text);">Dimas Kusuma belum bimbingan 38 hari.</div>
                        </div>
                    </div>
                </div>

                <button type="button" class="pill-toggle" data-toggle-theme>
                    <span data-theme-label>☀ Light Bento</span>
                </button>

                <div class="profile-pill">
                    <span class="avatar-circle">{{ $currentProfile['initials'] }}</span>
                    <span class="profile-pill-text">{{ $currentProfile['badge_label'] }}</span>
                </div>
            </div>
        </header>

        @yield('content')
    </div>
</div>

<div id="simbiraToast" class="toast"></div>
</body>
</html>
