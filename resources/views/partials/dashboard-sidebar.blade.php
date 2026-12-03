<aside class="dashboard-sidebar" id="dashboard-sidebar">
    <a class="sidebar-brand" href="{{ route('dashboard') }}">
        <svg class="brand-mark" viewBox="0 0 42 42" fill="none" aria-hidden="true"><path d="M7 6v27l14-8 14 8V6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 6v15m14-15v15" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
        <span>EGS-AMS</span>
    </a>
    <nav class="sidebar-nav" aria-label="Navigasi utama">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="nav-icon">⌂</span>Dashboard</a>
        <a class="nav-link" href="#surat-masuk"><span class="nav-icon">⇩</span>Surat Masuk<span class="nav-chevron">⌄</span></a>
        <a class="nav-link {{ request()->routeIs('outgoing-letters.*') ? 'active' : '' }}" href="{{ route('outgoing-letters.create') }}"><span class="nav-icon">➤</span>Surat Keluar<span class="nav-chevron">⌄</span></a>
        @if (request()->routeIs('outgoing-letters.*'))
            <a class="nav-sublink {{ request()->routeIs('outgoing-letters.create') ? 'active' : '' }}" href="{{ route('outgoing-letters.create') }}">Buat Surat Keluar</a>
            <a class="nav-sublink" href="#daftar-surat-keluar">Daftar Surat Keluar</a>
        @endif
        <a class="nav-link" href="#file-manager"><span class="nav-icon">▰</span>File Manajer</a>
    </nav>
    <div class="sidebar-bottom">EGS-AMS · Sistem Manajemen Arsip</div>
</aside>
