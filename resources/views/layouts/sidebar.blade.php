<div class="sidebar-wrapper active">
    <div class="sidebar-header">
        <div class="d-flex justify-content-between align-items-center">
            <div class="logo">
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none">
                    <img src="{{ asset('img/silab-logo.png') }}" alt="SiLab Logo" style="height: 40px;" class="me-2" onerror="this.style.display='none'">
                    <span class="fs-4 fw-bold text-primary">Si<span class="text-success">Lab</span></span>
                </a>
            </div>
            <div class="toggler">
                <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
            </div>
        </div>

        @auth
        <!-- Status Role User di Sidebar -->
        <div class="mt-3 p-2 rounded bg-light border d-flex align-items-center">
            @if (Auth::user()->profile_photo_url)
                <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="rounded-circle me-2 border" style="width: 36px; height: 36px; object-fit: cover; flex-shrink: 0;">
            @else
                <div class="avatar avatar-md bg-{{ Auth::user()->isAdmin() ? 'primary' : 'success' }} text-white me-2 d-flex align-items-center justify-content-center rounded-circle" style="width: 36px; height: 36px; flex-shrink: 0;">
                    <i class="bi {{ Auth::user()->isAdmin() ? 'bi-shield-check' : 'bi-mortarboard' }}"></i>
                </div>
            @endif
            <div class="overflow-hidden">
                <div class="fw-bold text-truncate" style="font-size: 13px;">{{ Auth::user()->name }}</div>
                <span class="badge {{ Auth::user()->isAdmin() ? 'bg-primary' : 'bg-success' }}" style="font-size: 11px;">
                    Role: {{ Auth::user()->role_name }}
                </span>
            </div>
        </div>
        @endauth
    </div>
    <div class="sidebar-menu">
        <ul class="menu">
            <li class="sidebar-title">Menu Utama</li>

            <li class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}" class="sidebar-link">
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('alat.*') || request()->is('data-barang*') ? 'active' : '' }}">
                <a href="{{ route('alat.index') }}" class="sidebar-link">
                    <i class="bi bi-tools"></i>
                    <span>Data Alat Lab</span>
                </a>
            </li>

            @if(Auth::user()->isAdmin())
            <li class="sidebar-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <a href="{{ route('users.index') }}" class="sidebar-link">
                    <i class="bi bi-people-fill"></i>
                    <span>Data User <span class="badge bg-primary ms-1" style="font-size: 10px;">Admin</span></span>
                </a>
            </li>
            @endif

            <li class="sidebar-title">Transaksi &amp; Lainnya</li>

            <li class="sidebar-item {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                <a href="{{ route('peminjaman.index') }}" class="sidebar-link">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Peminjaman Alat</span>
                </a>
            </li>

            @if(Auth::user()->isAdmin())
            <li class="sidebar-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <a href="{{ route('kategori.index') }}" class="sidebar-link">
                    <i class="bi bi-tags-fill"></i>
                    <span>Kategori Alat <span class="badge bg-primary ms-1" style="font-size: 10px;">Admin</span></span>
                </a>
            </li>
            @endif

            <li class="sidebar-title">Lab &amp; Jadwal</li>

            <li class="sidebar-item {{ request()->routeIs('laboratorium.*') ? 'active' : '' }}">
                <a href="{{ route('laboratorium.index') }}" class="sidebar-link">
                    <i class="bi bi-building"></i>
                    <span>Data Laboratorium</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('jadwal-praktikum.*') ? 'active' : '' }}">
                <a href="{{ route('jadwal-praktikum.index') }}" class="sidebar-link">
                    <i class="bi bi-calendar-week"></i>
                    <span>Jadwal Praktikum</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="{{ url('/') }}" class="sidebar-link" target="_blank">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span>Halaman Tamu (Guest)</span>
                </a>
            </li>

            <li class="sidebar-title">Akun</li>

            <li class="sidebar-item">
                <form method="POST" action="{{ route('logout') }}" id="sidebar-logout-form">
                    @csrf
                    <a href="#" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();" class="sidebar-link text-danger">
                        <i class="bi bi-box-arrow-right text-danger"></i>
                        <span>Logout</span>
                    </a>
                </form>
            </li>
        </ul>
    </div>
    <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
</div>
