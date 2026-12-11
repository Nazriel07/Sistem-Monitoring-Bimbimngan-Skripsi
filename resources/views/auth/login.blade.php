<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>01 - Login Terintegrasi UPI — MOBKRIP</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fira+Code:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="v-login-page">
    <header class="v-login-topbar">
        <div style="display:flex;align-items:center;gap:12px;min-width:0;">
            <img src="{{ asset('assets/icon.png') }}" alt="MOBKRIP" class="v-logo-mark">
            <div style="display:flex;align-items:center;gap:8px;min-width:0;">
                <span style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:var(--v-text);white-space:nowrap;">MOBKRIP</span>
                <span class="v-login-brand-sub" style="font-size:14px;color:var(--v-text-sec);white-space:nowrap;">• Monitoring Bimbingan Skripsi</span>
            </div>
        </div>

        <button type="button" class="v-theme-btn" data-toggle-theme>
            <span data-theme-label aria-label="Tema terang">☀</span>
        </button>
    </header>

    <form action="{{ route('login.submit') }}" method="POST" class="v-login-card">
        @csrf
        <div class="v-card-strip">
            <span>AUTENTIKASI SSO AKADEMIK UPI</span>
            <span class="font-mono" style="color:#94A3B8;font-size:11px;">MySQL Connected</span>
        </div>

        <div class="v-card-body" style="display:flex;flex-direction:column;gap:18px;">
            <div>
                <h1 class="v-h2">Masuk ke Sistem Skripsi</h1>
                <p class="v-sub" style="margin-top:6px;">
                    Gunakan NIM (Mahasiswa) atau NIP (Admin/Dosen/Koordinator/Kaprodi) resmi UPI Anda.
                </p>
            </div>

            @if (session('login_error') || $errors->any())
                <div class="v-alert v-alert-err" style="padding:12px 14px;">
                    <div>
                        <div style="font-size:11px;font-weight:700;letter-spacing:0.5px;color:var(--status-crit-text);">NOTIFIKASI LOGIN GAGAL</div>
                        <div style="font-size:12px;color:var(--v-text);margin-top:2px;">{{ session('login_error') ?: $errors->first() }}</div>
                    </div>
                </div>
            @endif

            @if (session('success'))
                <div class="v-subbox" style="background:var(--status-acc-bg);border-color:var(--v-sage);font-size:12px;color:var(--status-acc-text);font-weight:500;">
                    ✓ {{ session('success') }}
                </div>
            @endif

            <div class="v-field">
                <label class="v-label" for="nomor_induk">NIM / NIP</label>
                <input id="nomor_induk" name="nomor_induk" type="text" class="v-input font-mono" placeholder="Contoh: 2510755 / 198001012005011001" value="{{ old('nomor_induk', '198807152015042001') }}" required>
            </div>

            <div class="v-field">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <label class="v-label" for="passwordField">Password</label>
                    <span class="font-mono" style="font-size:11px;color:var(--v-sage);">Default: password</span>
                </div>
                <div style="position:relative;display:flex;align-items:center;">
                    <input id="passwordField" name="password" type="password" class="v-input" value="password" style="padding-right:92px;" required>
                    <button type="button" data-toggle-password="passwordField" style="position:absolute;right:14px;background:none;border:none;font-size:12px;font-weight:500;color:var(--v-text-sec);cursor:pointer;">Tampilkan</button>
                </div>
            </div>

            <button type="submit" class="v-btn v-btn-primary" style="width:100%;">
                → Masuk dengan Akun UPI
            </button>

            <div class="v-subbox" style="text-align:center;font-size:12px;color:var(--v-text-sec);line-height:1.5;">
                Akun dosen &amp; mahasiswa dikelola oleh <strong>Admin (Staf Prodi)</strong> (tanpa pendaftaran mandiri).
            </div>

            <div>
                <div style="font-size:11px;font-weight:600;letter-spacing:0.5px;color:var(--v-text-sec);margin-bottom:8px;text-align:center;">MASUK CEPAT AKUN DATABASE</div>
                <div class="v-grid-2" style="gap:8px;">
                    <a href="{{ route('login.demo', ['portal' => 'admin']) }}" class="v-btn v-btn-ghost v-btn-sm">Portal Admin</a>
                    <a href="{{ route('login.demo', ['portal' => 'mahasiswa']) }}" class="v-btn v-btn-ghost v-btn-sm">Portal Mahasiswa</a>
                    <a href="{{ route('login.demo', ['portal' => 'dosen']) }}" class="v-btn v-btn-ghost v-btn-sm">Portal Dosen</a>
                    <a href="{{ route('login.demo', ['portal' => 'koordinator']) }}" class="v-btn v-btn-ghost v-btn-sm">Portal Koordinator</a>
                </div>
                <a href="{{ route('login.demo', ['portal' => 'kaprodi']) }}" class="v-btn v-btn-ghost v-btn-sm" style="width:100%;margin-top:8px;">Portal Kaprodi &amp; Wali</a>
            </div>
        </div>
    </form>

    <div class="v-caption" style="text-align:center;">
        © 2026 MOBKRIP • Monitoring Bimbingan Skripsi — Universitas Pendidikan Indonesia
    </div>
</div>
</body>
</html>
