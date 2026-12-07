<?php

// Mengimpor controller pengelola booking lapangan dan aula pada panel admin
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
// Mengimpor controller pengelola pengaduan warga pada panel admin
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
// Mengimpor controller pengelola konten halaman desa, PKK, dan Posyandu di panel admin
use App\Http\Controllers\Admin\PageContentController;
// Mengimpor AuthController untuk menangani tampilan dan proses login serta logout admin
use App\Http\Controllers\AuthController;
// Mengimpor controller publik booking lapangan dan aula tanpa login warga
use App\Http\Controllers\BookingController;
// Mengimpor controller publik pengaduan masyarakat tanpa login warga
use App\Http\Controllers\ComplaintController;
// Mengimpor PageController yang melayani halaman publik dan panel admin
use App\Http\Controllers\PageController;
// Mengimpor facade Route untuk mendaftarkan rute halaman web Laravel
use Illuminate\Support\Facades\Route;

// Rute halaman beranda publik Desa Mekarjaya tanpa memerlukan login warga
Route::get('/', [PageController::class, 'home'])->name('home');

// Rute tiga halaman informasi publik desa, PKK, dan Posyandu yang dapat diakses warga tanpa login
Route::get('/desa', [PageController::class, 'showDesa'])->name('pages.desa');
// Rute halaman publik informasi Program PKK Desa Mekarjaya
Route::get('/pkk', [PageController::class, 'showPkk'])->name('pages.pkk');
// Rute halaman publik informasi dan jadwal Posyandu desa
Route::get('/posyandu', [PageController::class, 'showPosyandu'])->name('pages.posyandu');

// Rute formulir pengaduan masyarakat tanpa login warga
Route::get('/pengaduan', [ComplaintController::class, 'create'])->name('complaints.create');
// Rute pengiriman pengaduan masyarakat dengan validasi, pembatasan spam, dan upload KTP privat
Route::post('/pengaduan', [ComplaintController::class, 'store'])->name('complaints.store');

// Rute formulir booking lapangan dan aula tanpa login warga
Route::get('/booking', [BookingController::class, 'create'])->name('bookings.create');
// Rute pengiriman booking dengan validasi, cek bentrok jadwal, pembatasan spam, dan upload KTP privat
Route::post('/booking', [BookingController::class, 'store'])->name('bookings.store');

// Rute penyajian gambar publik cadangan dari disk lokal apabila Supabase Storage belum dikonfigurasi
Route::get('/media/{path}', [PageController::class, 'servePublicMedia'])
    // Mengizinkan path bertingkat seperti pages/nama-file.jpg pada parameter URL
    ->where('path', '.*')
    // Memberi nama rute media publik untuk referensi internal
    ->name('media.public');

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
        // Rute halaman daftar pengaduan warga nyata dari database
        Route::get('/laporan', [AdminComplaintController::class, 'index'])->name('reports');
        // Rute pembaruan status pengaduan warga oleh admin
        Route::patch('/laporan/{complaint}/status', [AdminComplaintController::class, 'updateStatus'])->name('reports.status');
        // Rute pembangkit signed URL berdurasi singkat untuk melihat foto KTP pelapor
        Route::get('/laporan/{complaint}/ktp', [AdminComplaintController::class, 'showKtp'])->name('reports.ktp');
        // Rute penyajian foto KTP cadangan lokal yang mewajibkan admin login sekaligus tanda tangan URL valid
        Route::get('/ktp-lokal/{path}', [AdminComplaintController::class, 'serveLocalKtp'])
            // Mengizinkan path bertingkat di bawah ktp/
            ->where('path', '.*')
            // Memaksa verifikasi signed URL sementara agar tautan kedaluwarsa ditolak
            ->middleware('signed')
            // Memberi nama rute penyajian KTP lokal
            ->name('ktp.local');
        // Rute halaman daftar pengajuan dan jadwal booking lapangan serta aula dari database
        Route::get('/booking', [AdminBookingController::class, 'index'])->name('bookings');
        // Rute keputusan setujui atau tolak booking beserta cek anti-bentrok jadwal
        Route::patch('/booking/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
        // Rute pembangkit signed URL berdurasi singkat untuk melihat foto KTP pemohon booking
        Route::get('/booking/{booking}/ktp', [AdminBookingController::class, 'showKtp'])->name('bookings.ktp');
        // Rute penambahan tempat atau fasilitas booking baru oleh admin
        Route::post('/booking/venue', [AdminBookingController::class, 'storeVenue'])->name('bookings.venues.store');
        // Rute penghapusan tempat booking yang belum memiliki riwayat pengajuan
        Route::delete('/booking/venue/{venue}', [AdminBookingController::class, 'destroyVenue'])->name('bookings.venues.destroy');
        // Rute daftar konten halaman desa, PKK, dan Posyandu yang dapat diedit admin
        Route::get('/konten', [PageContentController::class, 'index'])->name('pages.index');
        // Rute formulir edit konten dan gambar untuk satu halaman berdasarkan slug
        Route::get('/konten/{page}/edit', [PageContentController::class, 'edit'])->name('pages.edit');
        // Rute penyimpanan pembaruan konten dan gambar halaman ke database
        Route::put('/konten/{page}', [PageContentController::class, 'update'])->name('pages.update');
        // Rute penghapusan/pengosongan isi dan gambar halaman utama dari kartu admin
        Route::delete('/konten/{page}', [PageContentController::class, 'destroy'])->name('pages.destroy');
        // Rute penambahan item berita atau kegiatan per wilayah (bisa lebih dari 3)
        Route::post('/konten/item', [PageContentController::class, 'storeItem'])->name('pages.items.store');
        // Rute penghapusan satu item berita atau kegiatan
        Route::delete('/konten/item/{item}', [PageContentController::class, 'destroyItem'])->name('pages.items.destroy');
    });
