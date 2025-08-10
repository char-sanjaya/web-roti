<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo" style="background-color: #007bff !important;">
        <a href="{{ route('dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo" style="font-size: 8px;">
                <i class="fas fa-store-alt fa-2x text-white"></i>
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2"
                style="text-transform: uppercase !important; color: white;">Terie Bakery</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item mt-2 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons fas fa-tachometer-alt"></i>
                <div data-i18n="Dashboard">Dashboard</div>
            </a>
        </li>


        {{-- =================================================================== --}}
        {{-- ======================== MENU UNTUK ADMIN ========================= --}}
        {{-- =================================================================== --}}
        @if (auth()->user()->role == 'admin')
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Manajemen Toko</span></li>
            
            <li class="menu-item {{ request()->routeIs('dashboard.settings.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.settings.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons fas fa-cogs"></i>
                        <div data-i18n="Settings">Pengaturan Toko</div>
                    </a>
            
            </li>
            {{-- Pesanan --}}
            <li class="menu-item {{ request()->routeIs('dashboard.orders.*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.orders.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons fas fa-receipt"></i>
                    <div data-i18n="Orders">Pesanan</div>
                </a>
            </li>

            {{-- Produk --}}
            <li class="menu-item {{ request()->routeIs('dashboard.products.*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.products.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons fas fa-box-open"></i>
                    <div data-i18n="Products">Produk</div>
                </a>
            </li>

            {{-- Pekerja --}}
            <li class="menu-item {{ request()->routeIs('dashboard.workers.*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.workers.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons fas fa-users-cog"></i>
                    <div data-i18n="Workers">Pekerja</div>
                </a>
            </li>

            <li class="menu-header small text-uppercase"><span class="menu-header-text">Keuangan & Laporan</span></li>

            {{-- Pembayaran --}}
            <li class="menu-item {{ request()->routeIs('dashboard.payments.*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.payments.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons fas fa-credit-card"></i>
                    <div data-i18n="Payments">Pembayaran</div>
                </a>
            </li>

            {{-- Riwayat Tugas (Semua) --}}
            <li class="menu-item {{ request()->routeIs('dashboard.tasks.*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.tasks.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons fas fa-history"></i>
                    <div data-i18n="Tasks">Riwayat Tugas</div>
                </a>
            </li>
        @endif


        {{-- =================================================================== --}}
        {{-- ======================= MENU UNTUK WORKER ========================= --}}
        {{-- =================================================================== --}}
        @if (auth()->user()->role == 'worker')
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Pekerjaan</span></li>
            <li class="menu-item {{ request()->routeIs('dashboard.tasks.*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.tasks.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons fas fa-tasks"></i>
                    <div data-i18n="My Tasks">Tugas Saya</div>
                </a>
            </li>
        @endif


        {{-- =================================================================== --}}
        {{-- ======================== MENU UNTUK USER ========================== --}}
        {{-- =================================================================== --}}
        @if (auth()->user()->role == 'user')
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Akun Saya</span></li>

            {{-- Riwayat Pesanan Saya --}}
            <li class="menu-item {{ request()->routeIs('account.orders.*') ? 'active' : '' }} ">
                <a href="{{ route('account.orders.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons fas fa-receipt"></i>
                    <div data-i18n="My Orders">Pesanan Saya</div>
                </a>
            </li>

            {{-- Profil Saya --}}
            <li class="menu-item {{ request()->routeIs('account.profile') ? 'active' : '' }} ">
                <a href="{{ route('account.profile') }}" class="menu-link">
                    <i class="menu-icon tf-icons fas fa-user-circle"></i>
                    <div data-i18n="My Profile">Profil Saya</div>
                </a>
            </li>

            <li class="menu-header small text-uppercase"><span class="menu-header-text">Toko</span></li>
            <li class="menu-item">
                <a href="{{ route('products.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons fas fa-store"></i>
                    <div data-i18n="Back to Shop">Kembali ke Toko</div>
                </a>
            </li>
        @endif


        {{-- Menu Keluar --}}
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Sesi</span></li>
        <li class="menu-item">
            <a href="{{ route('logout') }}" class="menu-link"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="menu-icon tf-icons fas fa-sign-out-alt"></i>
                <div data-i18n="Logout">Keluar</div>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>

    </ul>
</aside>
<!-- / Menu -->
