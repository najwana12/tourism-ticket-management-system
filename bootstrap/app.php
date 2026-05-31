<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
        // --- AWAL TAMBAHAN: ATURAN REDIRECT LOGIN ---
        //
        
        // Ini akan menangkap pengunjung (guest) yang mencoba mengakses halaman terproteksi.
        $middleware->redirectGuestsTo(function (Request $request) {
            // Jika URL yang diakses adalah /admin/ apapun, arahkan ke login admin.
            if ($request->is('admin/*')) {
                return route('admin.login');
            }
            
            // Selain itu (termasuk halaman pelanggan), arahkan ke login pelanggan.
            return route('pelanggan.login');
        });
        
        //
        // --- AKHIR TAMBAHAN ---
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();