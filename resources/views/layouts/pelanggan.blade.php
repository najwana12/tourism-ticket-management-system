<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Pelanggan')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/pelanggan.css') }}" rel="stylesheet">
</head>

<body>

    <!-- TOMBOL MOBILE MENU -->
    <button class="mobile-menu-btn" onclick="document.querySelector('.sidebar').classList.toggle('show')">
        ☰ Menu
    </button>

    <div class="container-fluid">
        <div class="row">

            @include('pelanggan.components.sidebar')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pelanggan-main">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">@yield('title', 'Dashboard')</h1>
                </div>

                @include('components.flash-messages')

                @yield('content')
            </main>

        </div>
    </div>

    <!-- TOMBOL SCROLL KE ATAS -->
    <button id="btnToTop" class="btn-to-top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SCRIPT HALAMAN -->
    @yield('scripts')

    <!-- SCRIPT TOMBOL SCROLL -->
    <script>
        const btnToTop = document.getElementById("btnToTop");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 200) {
                btnToTop.classList.add("show");
            } else {
                btnToTop.classList.remove("show");
            }
        });

        btnToTop.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>

</body>
</html>
