<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title>Dashboard · EGS-AMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-page">
    @include('partials.dashboard-sidebar')

    <div class="dashboard-main">
        <header class="dashboard-topbar">
            <button class="menu-toggle" type="button" aria-label="Buka navigasi" data-menu-toggle>☰</button>
            <h1>Dashboard</h1>
            <div class="topbar-actions">
                <button class="icon-button notification-button" type="button" aria-label="Notifikasi">♟<span>2</span></button>
                <div class="user-menu"><span class="avatar">{{ mb_substr($user->name, 0, 1) }}</span><span class="user-name">{{ $user->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit">Keluar</button></form>
                </div>
            </div>
        </header>

        <main class="dashboard-content">
            <section class="greeting-banner">
                <h2>Halo, {{ $user->name }}!</h2>
                <p>Berikut update terkini aktivitas di EGS-AMS.</p>
            </section>

            <section class="stats-grid" aria-label="Ringkasan surat">
                <article class="stat-card"><div><p>Jumlah Surat Masuk</p><strong>{{ number_format($incomingCount, 0, ',', '.') }}</strong><span class="stat-badge blue">+{{ number_format($newCount, 0, ',', '.') }} Baru</span></div><span class="stat-icon icon-blue">⇩</span></article>
                <article class="stat-card"><div><p>Jumlah Surat Keluar</p><strong>{{ number_format($outgoingCount, 0, ',', '.') }}</strong><span class="stat-badge gray">{{ number_format($pendingCount, 0, ',', '.') }} Pending</span></div><span class="stat-icon icon-green">➤</span></article>
                <article class="stat-card"><div><p>Perlu Disposisi/Teruskan</p><strong>{{ number_format($actionCount, 0, ',', '.') }}</strong><span class="stat-badge red">Perlu tindakan</span></div><span class="stat-icon icon-orange">↗</span></article>
                <article class="stat-card"><div><p>Draft Surat</p><strong>{{ number_format($draftCount, 0, ',', '.') }}</strong></div><span class="stat-icon icon-gray">▤</span></article>
                <article class="stat-card"><div><p>Schedule (Acara)</p><strong>{{ number_format($scheduledCount, 0, ',', '.') }}</strong><span class="stat-badge blue">3 Hari ini</span></div><span class="stat-icon icon-yellow">▣</span></article>
                <article class="stat-card"><div><p>Perlu Verifikasi/Setujui</p><strong>{{ number_format($verificationCount, 0, ',', '.') }}</strong><span class="stat-badge gray">Menunggu</span></div><span class="stat-icon icon-purple">✿</span></article>
            </section>

        </main>
    </div>
</body>
</html>
