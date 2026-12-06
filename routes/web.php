<?php

// Mengimpor AuthController untuk menangani tampilan dan proses login serta logout admin
use App\Http\Controllers\AuthController;
// Mengimpor PageController yang melayani halaman publik dan panel admin
use App\Http\Controllers\PageController;
// Mengimpor facade Route untuk mendaftarkan rute halaman web Laravel
use Illuminate\Support\Facades\Route;

// Rute halaman beranda publik Desa Mekarjaya tanpa memerlukan login warga
Route::get('/', [PageController::class, 'home'])->name('home');

// Kelompok rute login yang hanya dapat diakses ketika admin belum masuk (tamu)
Route::middleware('guest')->group(function () {
    // Menampilkan formulir login khusus perangkat dan admin desa
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // Memproses autentikasi email dan password admin dengan validasi dan CSRF
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Rute keluar sesi admin yang hanya dapat dijalankan oleh pengguna terautentikasi
Route::post('/logout', [AuthController::class, 'logout'])
    // Melindungi rute logout dengan middleware auth agar hanya sesi aktif yang bisa keluar
    ->middleware('auth')
    // Memberi nama rute logout untuk dipanggil pada tombol keluar sidebar admin
    ->name('logout');

// Kelompok rute panel admin yang seluruh halamannya diproteksi middleware auth
Route::middleware('auth')
    // Menambahkan awalan URL /admin untuk seluruh halaman pengelola desa
    ->prefix('admin')
    // Menambahkan awalan nama rute admin. agar konsisten di seluruh template Blade
    ->name('admin.')
    // Mendefinisikan daftar rute halaman internal panel admin
    ->group(function () {
        // Rute dashboard utama admin berisi kartu ringkasan dan pantauan prioritas layanan
        Route::get('/', [PageController::class, 'adminDashboard'])->name('dashboard');
        // Rute halaman khusus tabel laporan pengaduan masyarakat
        Route::get('/laporan', [PageController::class, 'adminReports'])->name('reports');
        // Rute halaman khusus tabel booking lapangan dan aula
        Route::get('/booking', [PageController::class, 'adminBookings'])->name('bookings');
    });
