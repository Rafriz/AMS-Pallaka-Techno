<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title>Lupa Kata Sandi · EGS-AMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="forgot-page">
    <main class="forgot-layout">
        <section class="forgot-card" aria-labelledby="forgot-title">
            <a class="brand forgot-brand" href="{{ route('login') }}" aria-label="EGS-AMS kembali ke halaman masuk">
                <svg class="brand-mark" viewBox="0 0 42 42" fill="none" aria-hidden="true">
                    <path d="M7 6v27l14-8 14 8V6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M14 6v15m14-15v15" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                </svg>
                <span>EGS-AMS</span>
            </a>

            <header class="forgot-copy">
                <h1 id="forgot-title">Lupa Kata Sandi?</h1>
                <p>No worries, we’ll send you reset instructions.</p>
            </header>

            <div class="forgot-form">
                <div class="field-group">
                    <label for="email">Email<span aria-hidden="true">*</span></label>
                    <input id="email" name="email" type="email" placeholder="Ketik disini..." autocomplete="email">
                </div>
                <button class="submit-button" type="button">Ganti Kata Sandi</button>
            </div>

            <a class="back-to-login" href="{{ route('login') }}">Back to log in</a>
        </section>
    </main>
    <footer class="forgot-footer">COPYRIGHT © {{ date('Y') }} <span>DESIGN BY</span> <strong>PALLAKA TECHNO</strong></footer>
</body>
</html>
