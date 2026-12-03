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
    <aside class="dashboard-sidebar" id="dashboard-sidebar">
        <a class="sidebar-brand" href="{{ route('dashboard') }}">
            <svg class="brand-mark" viewBox="0 0 42 42" fill="none" aria-hidden="true"><path d="M7 6v27l14-8 14 8V6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 6v15m14-15v15" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            <span>EGS-AMS</span>
        </a>
        <nav class="sidebar-nav" aria-label="Navigasi utama">
            <a class="nav-link active" href="{{ route('dashboard') }}"><span class="nav-icon">⌂</span>Dashboard</a>
            <a class="nav-link" href="#surat-masuk"><span class="nav-icon">⇩</span>Surat Masuk<span class="nav-chevron">⌄</span></a>
            <a class="nav-link" href="#surat-keluar"><span class="nav-icon">➤</span>Surat Keluar<span class="nav-chevron">⌄</span></a>
            <a class="nav-link" href="#file-manager"><span class="nav-icon">▰</span>File Manajer</a>
        </nav>
        <div class="sidebar-bottom">EGS-AMS · Sistem Manajemen Arsip</div>
    </aside>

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

            <section class="activity-card">
                <div class="activity-heading"><h2>Aktifitas Surat Terbaru</h2><a href="#aktivitas">Lihat semua aktifitas</a></div>
                <div class="table-scroll">
                    <table class="letters-table">
                        <thead><tr><th>Jenis Surat</th><th>Nomor Surat</th><th>Perihal</th><th>Tanggal</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse ($recentLetters as $letter)
                                <tr>
                                    <td><span class="type-badge {{ $letter->type === 'incoming' ? 'incoming' : 'outgoing' }}">{{ $letter->type === 'incoming' ? 'Surat Masuk' : 'Surat Keluar' }}</span></td>
                                    <td class="muted-cell">{{ $letter->number }}</td>
                                    <td>{{ $letter->subject }}</td>
                                    <td>{{ $letter->document_date->translatedFormat('d F Y') }}</td>
                                    <td><span class="status-badge status-{{ $letter->status }}">{{ match ($letter->status) { 'new' => 'Baru', 'pending' => 'Pending', 'action' => 'Perlu tindakan', 'draft' => 'Draft', 'scheduled' => 'Terjadwal', 'verification' => 'Menunggu', default => 'Selesai' } }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="empty-row">Belum ada data surat. Jalankan seeder untuk menampilkan data contoh.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
