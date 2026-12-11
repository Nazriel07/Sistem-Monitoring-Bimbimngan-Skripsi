<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>01 - Login Terintegrasi UPI — SIMBIRA UPI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="login-bento-page">
    <header class="bento-topbar" style="width:100%;">
        <div style="display:flex;align-items:center;gap:12px;min-width:0;">
            <div class="logo-mark">
                <svg width="20" height="17" viewBox="0 0 20 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 0L0 5.5L10 11L20 5.5L10 0Z" fill="white"/>
                    <path d="M3 8.5V13C3 14.9 6.1 16.5 10 16.5C13.9 16.5 17 14.9 17 13V8.5L10 12.1L3 8.5Z" fill="white"/>
                </svg>
            </div>
            <span class="topbar-title" style="font-size:15px;">SIMBIRA UPI • Monitoring Skripsi</span>
        </div>

        <div class="filter-pills" style="background:var(--bg-row);border:1px solid var(--border-color);padding:4px;border-radius:999px;">
            <button type="button" class="filter-pill active" data-theme-pill="light" data-set-theme="light">☀ Light Bento</button>
            <button type="button" class="filter-pill" data-theme-pill="dark" data-set-theme="dark">☾ Dark</button>
        </div>
    </header>

    <div class="login-grid-wrap">
        <div class="bento-card" style="padding:32px;display:flex;flex-direction:column;justify-content:space-between;gap:24px;">
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div><span class="status-pill pill-info">SSO Akademik Terintegrasi UPI</span></div>
                <h1 style="font-size:26px;font-weight:700;line-height:34px;">Monitoring Bimbingan Skripsi Lebih Terstruktur.</h1>
                <p class="text-sec" style="line-height:22px;">
                    Satu portal untuk pengajuan judul, penjadwalan rutin dosen, log revisi Google Docs, dan pantauan progres per angkatan.
                </p>
            </div>

            <div style="display:flex;flex-direction:column;gap:12px;">
                <div class="pastel-lime">
                    <div style="font-size:14px;font-weight:700;">Mahasiswa &amp; Dosen Pembimbing</div>
                    <div style="font-size:12px;font-weight:500;margin-top:4px;">Booking jadwal mingguan &amp; pengingat deadline H-1 otomatis.</div>
                </div>
                <div class="pastel-lavender">
                    <div style="font-size:14px;font-weight:700;">Koordinator, Kaprodi &amp; Dosen Wali</div>
                    <div style="font-size:12px;font-weight:500;margin-top:4px;">Ploting beban pembimbing adil &amp; pantauan pasif &gt;1 bulan.</div>
                </div>
            </div>
        </div>

        <form action="{{ route('login.submit') }}" method="POST" class="bento-card" style="padding:36px;display:flex;flex-direction:column;gap:20px;">
            @csrf
            <div>
                <h2 style="font-size:24px;font-weight:700;">Masuk Portal Skripsi</h2>
                <p class="text-sec" style="margin-top:6px;line-height:20px;">
                    Gunakan NIM (Mahasiswa) atau NIP (Dosen/Koordinator/Kaprodi) yang terdaftar di akun UPI.
                </p>
            </div>

            <div class="form-group">
                <label class="form-label" for="identifier">NIM atau NIP</label>
                <input id="identifier" name="identifier" type="text" class="bento-input" placeholder="Contoh: 220511042 / 198503122010121001" value="198503122010121001" required>
            </div>

            <div class="form-group">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <label class="form-label" for="passwordField">Password</label>
                    <a href="https://sso.upi.edu" target="_blank" style="font-size:12px;font-weight:600;color:var(--accent);">Lupa Password SSO?</a>
                </div>
                <div style="position:relative;display:flex;align-items:center;">
                    <input id="passwordField" name="password" type="password" class="bento-input" value="password123" style="padding-right:92px;" required>
                    <button type="button" data-toggle-password="passwordField" style="position:absolute;right:14px;background:none;border:none;font-size:12px;font-weight:500;color:var(--text-secondary);cursor:pointer;">Tampilkan</button>
                </div>
            </div>

            <button type="submit" class="btn-pill btn-dark btn-pill-lg" style="width:100%;">Masuk dengan Akun UPI</button>

            <div class="bento-subcard" style="padding:12px 16px;text-align:center;font-size:12px;color:var(--text-secondary);">
                Akun otomatis terhubung melalui direktori UPI (tanpa pendaftaran mandiri).
            </div>

            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px;">
                <a href="{{ route('mahasiswa.pengajuan') }}" class="btn-pill btn-soft btn-pill-sm">Demo Mahasiswa</a>
                <a href="{{ route('dosen.dashboard') }}" class="btn-pill btn-soft btn-pill-sm">Demo Dosen</a>
                <a href="{{ route('koordinator.penetapan') }}" class="btn-pill btn-soft btn-pill-sm">Demo Koordinator</a>
                <a href="{{ route('kaprodi.overview') }}" class="btn-pill btn-soft btn-pill-sm">Demo Kaprodi</a>
            </div>
        </form>
    </div>

    <div style="font-size:12px;font-weight:500;color:var(--text-secondary);">
        © 2026 SIMBIRA UPI • Soft Bento Edition
    </div>
</div>
</body>
</html>
