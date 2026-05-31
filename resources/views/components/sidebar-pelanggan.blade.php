<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('pelanggan.dashboard') ? 'active' : '' }}" href="{{ route('pelanggan.dashboard') }}">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('pelanggan.objek-wisata*') ? 'active' : '' }}" href="{{ route('pelanggan.objek-wisata') }}">
                    <i class="fas fa-map-marked-alt me-2"></i> Objek Wisata
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('pelanggan.tiket-saya') ? 'active' : '' }}" href="{{ route('pelanggan.tiket-saya') }}">
                    <i class="fas fa-ticket-alt me-2"></i> Tiket Saya
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('pelanggan.profil') ? 'active' : '' }}" href="{{ route('pelanggan.profil') }}">
                    <i class="fas fa-user me-2"></i> Profil Saya
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>Akun</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link text-danger" href="{{ route('pelanggan.logout') }}" onclick="event.preventDefault(); document.getElementById('pelanggan-logout-form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
                <form id="pelanggan-logout-form" action="{{ route('pelanggan.logout') }}" method="POST" style="display: none;">@csrf</form>
            </li>
        </ul>
    </div>
</nav>