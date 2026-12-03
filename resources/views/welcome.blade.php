<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title>Masuk · EGS-AMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="login-page">
        <aside class="visual-panel" aria-label="Suasana kerja modern">
            <div class="visual-overlay"></div>
        </aside>

        <section class="form-panel" aria-labelledby="welcome-title">
            <div class="login-content">
                <a class="brand" href="/" aria-label="EGS-AMS beranda">
                    <svg class="brand-mark" viewBox="0 0 42 42" fill="none" aria-hidden="true">
                        <path d="M7 6v27l14-8 14 8V6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M14 6v15m14-15v15" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                    </svg>
                    <span>EGS-AMS</span>
                </a>

                <header class="welcome-copy">
                    <h1 id="welcome-title">Selamat Datang</h1>
                    <p>Masuk dengan akun Anda</p>
                </header>

                <form class="login-form" id="login-form" method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="field-group">
                        <label for="username">Nama Pengguna/NIK<span aria-hidden="true">*</span></label>
                        <input id="username" name="username" type="text" value="{{ old('username') }}" placeholder="Masukkan nama pengguna atau NIK" autocomplete="username" required autofocus>
                        @error('username')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field-group">
                        <label for="password">Kata Sandi<span aria-hidden="true">*</span></label>
                        <div class="password-wrap">
                            <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                            <button class="visibility-toggle" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false" data-password-toggle>
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.2 12s3.5-6 9.8-6 9.8 6 9.8 6-3.5 6-9.8 6-9.8-6-9.8-6Z"/><circle cx="12" cy="12" r="2.6"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember-option" for="remember">
                            <input id="remember" name="remember" type="checkbox" value="1">
                            <span>Ingat Saya</span>
                        </label>
                        <a class="forgot-link" href="{{ route('password.request') }}">Lupa Kata Sandi</a>
                    </div>

                    <div class="captcha-placeholder" aria-label="Area verifikasi keamanan">
                        <span class="captcha-checkbox" aria-hidden="true"></span>
                        <span class="captcha-label">Saya bukan robot</span>
                        <span class="captcha-brand"><span class="captcha-symbol" aria-hidden="true">↻</span><span>reCAPTCHA<small>Privasi · Ketentuan</small></span></span>
                    </div>
                    <p class="captcha-note">Area verifikasi ini hanya tampilan. Hubungkan layanan CAPTCHA untuk mengaktifkan verifikasi.</p>

                    <button class="submit-button" type="submit">Masuk</button>
                    <p class="form-message" id="form-message" role="status" aria-live="polite">{{ session('status') }}</p>
                </form>
            </div>
            <p class="footer-note">© {{ date('Y') }} EGS-AMS</p>
        </section>
    </main>
</body>
</html>
