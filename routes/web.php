<?php

// Mengimpor facade Route untuk mendaftarkan rute halaman web Laravel
use Illuminate\Support\Facades\Route;
// Mengimpor PageController yang melayani halaman publik, login, dan panel admin
use App\Http\Controllers\PageController;

// Rute halaman beranda publik Desa Mekarjaya tanpa memerlukan login warga
Route::get('/', [PageController::class, 'home'])->name('home');

// Rute halaman login khusus admin desa (tahap 2 hanya menampilkan antarmuka)
Route::get('/login', [PageController::class, 'login'])->name('login');

// Rute dashboard utama admin berisi kartu ringkasan dan pantauan prioritas layanan
Route::get('/admin', [PageController::class, 'adminDashboard'])->name('admin.dashboard');

// Rute halaman khusus tabel laporan pengaduan masyarakat dengan search, filter, dan paginasi
Route::get('/admin/laporan', [PageController::class, 'adminReports'])->name('admin.reports');

// Rute halaman khusus tabel booking lapangan dan aula dengan search, filter, dan paginasi
Route::get('/admin/booking', [PageController::class, 'adminBookings'])->name('admin.bookings');
