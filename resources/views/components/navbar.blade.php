<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-name">Toko<span>Ku</span></div>
        <small>Sistem Manajemen Toko</small>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>

        <a href="{{ route('dashboard', ['username' => $username ?? 'Guest']) }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ route('pengelolaan', ['username' => $username ?? 'Guest']) }}"
           class="{{ request()->routeIs('pengelolaan') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Pengelolaan Produk
        </a>

        <div class="nav-label">Akun</div>

        <a href="{{ route('profile', ['username' => $username ?? 'Guest']) }}"
           class="{{ request()->routeIs('profile') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> Profil Saya
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="{{ route('logout') }}">
            <i class="bi bi-box-arrow-left"></i> Keluar
        </a>
    </div>
</aside>
