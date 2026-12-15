<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Terintegrasi UPI — MOBKRIP</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fira+Code:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="v-login-page">
    <main class="v-login-main">
        <section class="v-login-info" aria-label="Tentang MOBKRIP">
            <div class="v-login-card-brand">
                <img src="{{ asset('assets/icon.png') }}" alt="MOBKRIP" class="v-login-card-logo">
                <span>MOBKRIP</span>
            </div>
            <img src="{{ asset('assets/logo-upi.png') }}" alt="Universitas Pendidikan Indonesia" class="v-login-upi-logo">
            <p>
                MOBKRIP membantu sivitas akademika dan tenaga kependidikan Universitas Pendidikan Indonesia
                mengakses layanan monitoring bimbingan skripsi dalam satu akun terintegrasi.
            </p>
        </section>

        <form action="{{ route('login.submit') }}" method="POST" class="v-login-card">
        @csrf
        <div class="v-card-body" style="display:flex;flex-direction:column;gap:18px;">
            <div>
                <h1 class="v-h2">Masuk ke MOBKRIP</h1>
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
                <input id="nomor_induk" name="nomor_induk" type="text" class="v-input font-mono" placeholder="Masukkan akun SSO Anda" value="{{ old('nomor_induk') }}" required>
            </div>

            <div class="v-field">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <label class="v-label" for="passwordField">Password</label>
                </div>
                <div style="position:relative;display:flex;align-items:center;">
                    <input id="passwordField" name="password" type="password" class="v-input" style="padding-right:92px;" placeholder="Masukkan kata sandi Anda" required>
                    <button type="button" data-toggle-password="passwordField" style="position:absolute;right:14px;background:none;border:none;font-size:12px;font-weight:500;color:var(--v-text-sec);cursor:pointer;">Tampilkan</button>
                </div>
            </div>

            <button type="submit" class="v-btn v-btn-primary" style="width:100%;">
                → Masuk dengan Akun UPI
            </button>

            <div style="padding:12px 14px;text-align:center;border:1px solid var(--v-border);border-radius:8px;background:var(--v-subtle);">
                <div style="font-size:12px;color:var(--v-text-sec);line-height:1.5;">
                    Belum bisa masuk?
                    <a href="mailto:admin.mobkrip@upi.edu" style="color:var(--v-navy);font-weight:600;text-decoration:none;">Hubungi Admin Staf Prodi</a>
                </div>
                <div style="margin-top:6px;font-size:11px;color:var(--v-text-sec);line-height:1.5;">
                    Jangan bagikan password atau kode verifikasi Anda kepada siapapun.
                </div>
            </div>

        </div>
        </form>
    </main>
    <div class="v-login-footer" data-hover-name="Muhamad Nazriel Purkon" tabindex="0" aria-label="© 2026 MOBKRIP. Dibuat oleh Muhamad Nazriel Purkon.">
        © 2026 MOBKRIP • Monitoring Bimbingan Skripsi — Universitas Pendidikan Indonesia
    </div>
</div>
</body>
</html>
