<?php

// Mengimpor kelas Application untuk mengonfigurasi inti aplikasi Laravel
use Illuminate\Foundation\Application;
// Mengimpor kelas Exceptions untuk mengatur perilaku penanganan error
use Illuminate\Foundation\Configuration\Exceptions;
// Mengimpor kelas Middleware untuk mengatur pengalihan rute tamu dan admin
use Illuminate\Foundation\Configuration\Middleware;
// Mengimpor Request untuk memeriksa format respons permintaan masuk
use Illuminate\Http\Request;

// Mengonfigurasi aplikasi Laravel beserta rute, middleware autentikasi, dan pengecualian
return Application::configure(basePath: dirname(__DIR__))
    // Mendaftarkan file rute web, perintah konsol, dan endpoint pengecekan kesehatan server
    ->withRouting(
        // Menentukan berkas rute utama halaman web publik dan admin
        web: __DIR__.'/../routes/web.php',
        // Menentukan berkas rute perintah artisan kustom
        commands: __DIR__.'/../routes/console.php',
        // Menyediakan endpoint /up untuk memantau kesiapan server
        health: '/up',
    )
    // Mengatur perilaku middleware pengalihan login dan proteksi panel admin
    ->withMiddleware(function (Middleware $middleware): void {
        // Mengarahkan pengunjung yang belum login ke halaman login saat mengakses rute terproteksi
        $middleware->redirectGuestsTo(fn () => route('login'));
        // Mengarahkan admin yang sudah login ke dashboard jika membuka halaman login lagi
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    // Mengatur format respons error agar permintaan API atau JSON tetap menerima JSON
    ->withExceptions(function (Exceptions $exceptions): void {
        // Mengembalikan JSON hanya bila rute diawali api/ atau klien meminta format JSON
        $exceptions->shouldRenderJsonWhen(
            // Mengecek awalan URL api atau header Accept JSON
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
