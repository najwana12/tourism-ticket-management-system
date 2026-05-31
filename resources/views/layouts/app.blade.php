<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Pariwisata')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="@auth('pelanggan') pelanggan-mode @endauth">

@auth('pelanggan')

    <!-- SIDEBAR MODE (pelanggan login) -->
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar-pelanggan')
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">@yield('title', 'Dashboard')</h1>
                </div>

                @include('components.flash-messages')
                @yield('content')
            </main>
        </div>
    </div>

@else

    <!-- NAVBAR UNTUK PENGUNJUNG -->
    @include('components.navbar')

    <!-- HERO FULL WIDTH -->
    @yield('hero')

    <!-- BAGIAN KONTEN TANPA BACKGROUND PUTIH -->
    <main class="py-4" style="background: transparent; padding-left:0; padding-right:0;">
        <div class="content-wrapper mx-auto" style="max-width: 1200px;">
            @yield('content')
        </div>
    </main>

    @include('components.footer')

@endauth


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<!-- PASSWORD TOGGLE -->
<script>
(function() {
    'use strict';

    function initPasswordToggles() {
        const toggleButtons = document.querySelectorAll('.toggle-password');

        toggleButtons.forEach(button => {
            button.replaceWith(button.cloneNode(true));
            const newButton = document.querySelector(`.toggle-password[data-id="${button.dataset.id}"]`);

            newButton.addEventListener('click', function() {
                const input = this.previousElementSibling;

                if (input.type === 'password') {
                    input.type = 'text';
                    this.innerHTML = '<i class="fas fa-eye-slash"></i>';
                } else {
                    input.type = 'password';
                    this.innerHTML = '<i class="fas fa-eye"></i>';
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', initPasswordToggles);

    const observer = new MutationObserver(initPasswordToggles);
    observer.observe(document.body, { childList: true, subtree: true });

})();
</script>

<!-- ===================================== -->
<!-- TOMBOL BACK TO TOP (MUNCUL OTOMATIS) -->
<!-- ===================================== -->

<button id="backToTopBtn" class="btn btn-primary"
    style="
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        display: none;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    ">
    <i class="fas fa-arrow-up"></i>
</button>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const btn = document.getElementById("backToTopBtn");

    // Show/hide button saat scroll
    window.addEventListener("scroll", function () {
        if (window.scrollY > 200) {
            btn.style.display = "block"; // tampil otomatis
        } else {
            btn.style.display = "none"; // hilang otomatis
        }
    });

    // Scroll ke atas saat tombol ditekan
    btn.addEventListener("click", function () {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });
});
</script>

@yield('scripts')

</body>
</html>
