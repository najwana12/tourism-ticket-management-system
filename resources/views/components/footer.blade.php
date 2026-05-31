<footer class="bg-dark text-light text-center py-3 mt-auto">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3 mb-md-0">
                <h5><i class="fas fa-umbrella-beach"></i> PariwisataKu</h5>
                <p>Jelajahi, Pesan, dan Nikmati keindahan Indonesia.</p>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <h5>Link Cepat</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="text-light text-decoration-none">Beranda</a></li>
                    <li><a href="{{ route('pelanggan.objek-wisata') }}" class="text-light text-decoration-none">Objek Wisata</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Ikuti Kami</h5>
                <a href="#" class="text-light me-2"><i class="fab fa-facebook fa-2x"></i></a>
                <a href="#" class="text-light me-2"><i class="fab fa-twitter fa-2x"></i></a>
                <a href="#" class="text-light"><i class="fab fa-instagram fa-2x"></i></a>
            </div>
        </div>
        <hr class="bg-light">
        <p class="mb-0">&copy; {{ date('Y') }} Sistem Informasi Pariwisata. All Rights Reserved.</p>
    </div>
</footer>