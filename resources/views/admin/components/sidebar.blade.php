
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar admin-sidebar collapse">
    <div class="position-sticky pt-3">

        <ul class="nav flex-column">

        
            <li class="nav-item">
                    <i class="fas fa-umbrella-beach me-2"></i> WISATA ALAM
                </a>
            </li>

        
        <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                    href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.objek-wisata*') ? 'active' : '' }}" 
                    href="{{ route('admin.objek-wisata') }}">
                    <i class="fas fa-map-marked-alt me-2"></i> Objek Wisata
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.tiket*') ? 'active' : '' }}" 
                    href="{{ route('admin.tiket') }}">
                    <i class="fas fa-ticket-alt me-2"></i> Manajemen Tiket
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.pelanggan') ? 'active' : '' }}" 
                    href="{{ route('admin.pelanggan') }}">
                    <i class="fas fa-users me-2"></i> Pelanggan
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.laporan') ? 'active' : '' }}" 
                    href="{{ route('admin.laporan') }}">
                    <i class="fas fa-chart-bar me-2"></i> Laporan
                </a>
            </li>

        </ul>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.profil') ? 'active' : '' }}" 
                href="{{ route('admin.profil') }}">
                <i class="fas fa-user-circle me-2"></i> Profil Saya
            </a>
        </li>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>Akun</span>
        </h6>

        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link text-danger" href="{{ route('admin.logout') }}" 
                    onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
                <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>

    </div>
</nav>
