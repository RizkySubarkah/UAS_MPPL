<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Kelurahan Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body style="background: #ffffff;">
    <div class="kd-login-split">
        <!-- Panel Kiri: Identitas & Ilustrasi Balai -->
        <aside class="kd-login-aside">
            <div style="position: relative; z-index: 1; display: flex; align-items: center; gap: 12px;">
                <span style="width: 44px; height: 44px; border-radius: 14px; background: #F2A93B; color: #0B2F2C; display: flex; align-items: center; justify-content: center;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 21V8l8-5 8 5v13M9 21v-6h6v6M4 21h16"></path>
                    </svg>
                </span>
                <span style="display: flex; flex-direction: column; line-height: 1.2;">
                    <b style="font-size: 18px; font-weight: 800;">Kelurahan Digital</b>
                    <span style="font-size: 12px; font-weight: 600; color: rgba(255,255,255,0.78);">Portal Petugas</span>
                </span>
            </div>

            <div style="position: relative; z-index: 1; display: flex; flex-direction: column; gap: 16px; max-width: 460px;">
                <span style="font-size: 12px; font-weight: 800; letter-spacing: 0.12em; color: #F2A93B;">PETUGAS KELURAHAN</span>
                <h1 style="margin: 0; font-size: clamp(32px, 3.6vw, 48px); line-height: 1.08; font-weight: 800; letter-spacing: -0.02em;">
                    Kelola pengajuan warga dengan rapi.
                </h1>
                <p style="margin: 0; font-size: 17px; line-height: 1.6; color: rgba(255,255,255,0.85);">
                    Periksa dokumen, putuskan status, dan beri catatan yang jelas untuk warga.
                </p>
            </div>

            @include('partials.svg-balai-login')
        </aside>

        <!-- Panel Kanan: Formulir Masuk -->
        <main class="kd-login-main">
            <div style="width: 100%; max-width: 400px; display: flex; flex-direction: column; gap: 28px;">
                <a href="{{ url('/') }}" class="kd-back-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 12H5M11 6l-6 6 6 6"></path>
                    </svg>
                    <span>Kembali ke beranda</span>
                </a>

                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <h2 style="margin: 0; font-size: 40px; font-weight: 800; letter-spacing: -0.02em; color: #0B4F4A;">Masuk</h2>
                    <p style="margin: 0; font-size: 16px; line-height: 1.5; color: #35524F;">Khusus petugas kelurahan.</p>
                </div>

                @include('partials.flash-alerts')

                @if ($errors->any())
                    <div role="alert" class="kd-alert kd-alert--error">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex: none;">
                            <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM9 9l6 6M15 9l-6 6"></path>
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
                    @csrf

                    <div class="kd-field">
                        <label for="email" class="kd-label">Email</label>
                        <div class="kd-input-wrap">
                            <span class="kd-input-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zM22 6l-10 7L2 6"></path>
                                </svg>
                            </span>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="petugas@contoh.id"
                                   autocomplete="username"
                                   autofocus
                                   required
                                   class="kd-input kd-input--with-icon @error('email') is-invalid @enderror">
                        </div>
                        @error('email')
                            <span class="kd-invalid-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="kd-field">
                        <label for="password" class="kd-label">Password</label>
                        <div class="kd-input-wrap">
                            <span class="kd-input-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 11h14v10H5zM8 11V7a4 4 0 0 1 8 0v4"></path>
                                </svg>
                            </span>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   placeholder="Masukkan password"
                                   autocomplete="current-password"
                                   required
                                   class="kd-input kd-input--with-icon kd-input--with-toggle @error('password') is-invalid @enderror">
                            <button type="button"
                                    id="togglePwBtn"
                                    class="kd-pw-toggle"
                                    aria-label="Tampilkan password">
                                <svg id="iconEyeOpen" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7zM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"></path>
                                </svg>
                                <svg id="iconEyeClosed" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display: none;">
                                    <path d="M17.9 17.9A10.1 10.1 0 0 1 12 19c-6.5 0-10-7-10-7a18 18 0 0 1 5.1-5.9M9.9 5.2A9.7 9.7 0 0 1 12 5c6.5 0 10 7 10 7a18 18 0 0 1-2.2 3.2M1 1l22 22M14.1 14.1a3 3 0 0 1-4.2-4.2"></path>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <span class="kd-invalid-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <label style="display: inline-flex; align-items: center; gap: 10px; font-size: 14px; color: #35524F; cursor: pointer;">
                        <input type="checkbox" name="remember" value="1" style="width: 18px; height: 18px; accent-color: #0B4F4A; cursor: pointer;">
                        <span>Ingat sesi saya</span>
                    </label>

                    <button type="submit" class="kd-btn kd-btn--primary kd-btn--lg" style="width: 100%;">
                        <span>Masuk</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6"></path>
                        </svg>
                    </button>
                </form>

                <div style="display: flex; align-items: center; gap: 10px; padding-top: 4px; font-size: 14px; line-height: 1.5; color: #4B6662;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex: none;">
                        <path d="M7 2h10a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zM12 18h.01"></path>
                    </svg>
                    <span>Warga? Gunakan aplikasi Kelurahan Digital di HP.</span>
                </div>
            </div>
        </main>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('togglePwBtn');
            var input = document.getElementById('password');
            var eyeOpen = document.getElementById('iconEyeOpen');
            var eyeClosed = document.getElementById('iconEyeClosed');

            if (btn && input && eyeOpen && eyeClosed) {
                btn.addEventListener('click', function () {
                    var show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                    eyeOpen.style.display = show ? 'none' : 'block';
                    eyeClosed.style.display = show ? 'block' : 'none';
                });
            }
        })();
    </script>
</body>
</html>
