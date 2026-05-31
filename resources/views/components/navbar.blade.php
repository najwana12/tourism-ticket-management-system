<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="fas fa-umbrella-beach me-2"></i>PariwisataKu
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pelanggan.objek-wisata*') ? 'active' : '' }}" href="{{ route('pelanggan.objek-wisata') }}">Objek Wisata</a>
                </li>
            </ul>
            <ul class="navbar-nav">
                @guest('pelanggan')
                    <li class="nav-item"><a class="nav-link" href="{{ route('pelanggan.login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pelanggan.register') }}">Daftar</a></li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> {{ Auth::guard('pelanggan')->user()->nama }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('pelanggan.dashboard') }}">Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('pelanggan.tiket-saya') }}">Tiket Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('pelanggan.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
                            <form id="logout-form" action="{{ route('pelanggan.logout') }}" method="POST" style="display: none;">@csrf</form>
                        </ul>
                    </li>
                @endguest
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.login') }}" onclick="return confirmAdminLogin()">
                        <i class="fas fa-user-shield me-1"></i> Admin
                    </a>

                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
function confirmAdminLogin() {
    return confirm("⚠ Halaman khusus Admin!\nApakah Anda yakin ingin melanjutkan?");
}
</script>