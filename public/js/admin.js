// public/js/admin.js

// Fungsi untuk dijalankan setelah halaman dimuat
document.addEventListener('DOMContentLoaded', function () {
    // Contoh: Mengaktifkan semua tooltips di halaman admin
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});