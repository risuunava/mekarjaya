<?php

// Mendefinisikan namespace pengujian fitur Laravel
namespace Tests\Feature;

// Mengimpor model Booking untuk menguji relasi tempat dan booking
use App\Models\Booking;
// Mengimpor model Product untuk menguji relasi produk dan rating
use App\Models\Product;
// Mengimpor model Rating untuk menguji relasi rating produk
use App\Models\Rating;
// Mengimpor model Umkm untuk menguji relasi UMKM dan produk
use App\Models\Umkm;
// Mengimpor model User untuk menguji autentikasi dan seeder admin
use App\Models\User;
// Mengimpor model Venue untuk menguji seeder dan relasi tempat
use App\Models\Venue;
// Mengimpor AdminSeeder untuk menguji pembuatan akun admin dari konfigurasi
use Database\Seeders\AdminSeeder;
// Mengimpor VenueSeeder untuk menguji pengisian master tempat lapangan dan aula
use Database\Seeders\VenueSeeder;
// Mengimpor trait RefreshDatabase agar seluruh migrasi berjalan di SQLite memori
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor facade Hash untuk memverifikasi password tersimpan dalam bentuk terenkripsi
use Illuminate\Support\Facades\Hash;
// Mengimpor facade Schema untuk memeriksa keberadaan seluruh tabel PRD
use Illuminate\Support\Facades\Schema;
// Mengimpor kelas dasar TestCase Laravel
use Tests\TestCase;

// Kumpulan pengujian Tahap 3 untuk memverifikasi skema database, model, seeder, dan autentikasi admin
class StageThreeAuthAndDatabaseTest extends TestCase
{
    // Menjalankan seluruh migrasi ulang sebelum setiap kasus uji dieksekusi
    use RefreshDatabase;

    // Memastikan seluruh tabel inti yang tertulis di PRD terbentuk setelah migrasi
    public function test_all_prd_database_tables_exist(): void
    {
        // Memastikan kedelapan tabel inti PRD tersedia di skema database
        foreach (['users', 'pages', 'complaints', 'venues', 'bookings', 'umkms', 'products', 'ratings'] as $table) {
            // Menguji keberadaan setiap nama tabel di skema aktif
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} seharusnya ada.");
        }
    }

    // Memastikan seeder admin dan seeder tempat berjalan aman dan idempoten
    public function test_seeders_create_admin_and_venues_without_duplication(): void
    {
        // Menetapkan kredensial dummy khusus di memori konfigurasi saat tes berlangsung
        config([
            // Menetapkan nama admin uji di konfigurasi sementara
            'services.admin_seed.name' => 'Admin Uji',
            // Menetapkan email admin uji di konfigurasi sementara
            'services.admin_seed.email' => 'uji@mekarjaya.desa.id',
            // Menetapkan password dummy khusus sesi tes
            'services.admin_seed.password' => 'rahasia-uji-123',
        ]);

        // Menjalankan seeder admin dan tempat sebanyak dua kali untuk menguji idempotensi
        $this->seed(AdminSeeder::class);
        // Menjalankan seeder tempat untuk memastikan master lapangan dan aula tercipta
        $this->seed(VenueSeeder::class);
        // Menjalankan ulang kedua seeder untuk memastikan tidak ada data ganda
        $this->seed([AdminSeeder::class, VenueSeeder::class]);

        // Mengambil akun admin yang baru dibuat seeder
        $admin = User::where('email', 'uji@mekarjaya.desa.id')->first();
        // Memastikan akun admin ada di tabel users
        $this->assertNotNull($admin);
        // Memastikan password disimpan dalam bentuk hash yang cocok dengan nilai asli
        $this->assertTrue(Hash::check('rahasia-uji-123', $admin->password));
        // Memastikan jumlah tempat master hanya dua (lapangan dan aula)
        $this->assertSame(2, Venue::count());
        // Memastikan slug lapangan tersedia
        $this->assertDatabaseHas('venues', ['slug' => 'lapangan']);
        // Memastikan slug aula tersedia
        $this->assertDatabaseHas('venues', ['slug' => 'aula']);
    }

    // Memastikan seeder admin tidak membuat akun jika password environment kosong
    public function test_admin_seeder_skips_when_password_is_missing(): void
    {
        // Mengosongkan password admin pada konfigurasi sementara
        config([
            // Email admin tetap terisi
            'services.admin_seed.email' => 'kosong@mekarjaya.desa.id',
            // Password dikosongkan seperti kondisi default sebelum .env diisi
            'services.admin_seed.password' => null,
        ]);

        // Menjalankan AdminSeeder tanpa password
        $this->seed(AdminSeeder::class);

        // Memastikan akun tidak dibuat ketika password kosong
        $this->assertDatabaseMissing('users', ['email' => 'kosong@mekarjaya.desa.id']);
    }

    // Memastikan relasi antar model Eloquent berjalan benar sesuai skema PRD
    public function test_eloquent_model_relationships_work(): void
    {
        // Menjalankan seeder tempat untuk mendapatkan master Lapangan
        $this->seed(VenueSeeder::class);
        // Mengambil data tempat lapangan
        $venue = Venue::where('slug', 'lapangan')->firstOrFail();

        // Membuat satu data booking uji yang terhubung ke tempat lapangan
        $booking = Booking::create([
            // Menghubungkan ke ID lapangan
            'venue_id' => $venue->id,
            // Nama pemohon dummy
            'nama' => 'Budi Santoso',
            // Alamat pemohon dummy
            'alamat' => 'RT 01 RW 01',
            // Nomor WA dummy
            'wa' => '081200000010',
            // Path KTP dummy
            'ktp_path' => 'ktp/dummy-1.jpg',
            // Waktu mulai dummy
            'mulai' => now()->addDay(),
            // Waktu selesai dummy
            'selesai' => now()->addDay()->addHours(2),
            // Keperluan acara dummy
            'keperluan' => 'Pertandingan persahabatan',
            // Status awal menunggu
            'status' => 'menunggu',
        ]);

        // Membuat satu UMKM dummy beserta produk dan ratingnya
        $umkm = Umkm::create([
            // Nama pemilik UMKM
            'pemilik' => 'Sari',
            // Alamat usaha
            'alamat' => 'RT 02 RW 01',
            // Nomor WA penjual
            'wa' => '081200000020',
            // Path KTP dummy
            'ktp_path' => 'ktp/dummy-2.jpg',
            // Nama usaha UMKM
            'nama_usaha' => 'Dapur Ibu Sari',
            // Status disetujui
            'status' => 'disetujui',
        ]);

        // Menambahkan satu produk di bawah UMKM Ibu Sari
        $product = Product::create([
            // Menghubungkan ke ID UMKM pemilik
            'umkm_id' => $umkm->id,
            // Nama produk
            'nama' => 'Keripik Singkong',
            // Harga satuan rupiah
            'harga' => 15000,
            // Deskripsi singkat produk
            'deskripsi' => 'Renyah dan gurih',
        ]);

        // Menambahkan satu rating pada produk tersebut
        Rating::create([
            // Menghubungkan ke ID produk
            'product_id' => $product->id,
            // Nilai bintang maksimal 5
            'nilai' => 5,
            // Komentar pembeli
            'komentar' => 'Sangat enak',
        ]);

        // Memastikan relasi dua arah Venue <-> Booking bekerja
        $this->assertTrue($venue->bookings->contains($booking));
        // Memastikan booking mengenal tempat induknya
        $this->assertSame($venue->id, $booking->venue->id);
        // Memastikan relasi UMKM -> Product -> Rating bekerja
        $this->assertSame(1, $umkm->products()->count());
        // Memastikan produk memiliki satu ulasan rating
        $this->assertSame(1, $product->ratings()->count());
    }

    // Memastikan seluruh halaman admin menolak pengunjung yang belum login dan mengarahkannya ke login
    public function test_admin_routes_require_authentication(): void
    {
        // Menguji rute dashboard utama tanpa login
        $this->get('/admin')->assertRedirect('/login');
        // Menguji rute halaman laporan tanpa login
        $this->get('/admin/laporan')->assertRedirect('/login');
        // Menguji rute halaman booking tanpa login
        $this->get('/admin/booking')->assertRedirect('/login');
    }

    // Memastikan login admin berhasil dengan kredensial benar, menolak yang salah, dan logout membersihkan sesi
    public function test_admin_can_login_and_logout_safely(): void
    {
        // Membuat akun admin dengan password ter-hash untuk pengujian login
        $admin = User::factory()->create([
            // Email admin uji
            'email' => 'admin@mekarjaya.desa.id',
            // Password uji yang otomatis di-hash model User
            'password' => 'password-uji-admin',
        ]);

        // Mencoba login dengan password salah harus ditolak dan tetap sebagai tamu
        $failedResponse = $this->from('/login')->post('/login', [
            // Memakai email admin yang benar
            'email' => $admin->email,
            // Memakai password yang salah
            'password' => 'salah-sekali',
        ]);

        // Memastikan pengguna diarahkan kembali ke halaman login dengan error di kolom email
        $failedResponse->assertRedirect('/login')->assertSessionHasErrors('email');
        // Memastikan sesi tetap belum terautentikasi
        $this->assertGuest();

        // Mencoba login dengan kredensial valid
        $loginResponse = $this->post('/login', [
            // Email admin valid
            'email' => $admin->email,
            // Password admin valid
            'password' => 'password-uji-admin',
        ]);

        // Memastikan admin diarahkan ke dashboard utama dan terautentikasi
        $loginResponse->assertRedirect('/admin');
        // Memastikan user yang masuk adalah akun admin tersebut
        $this->assertAuthenticatedAs($admin);

        // Admin yang sudah login jika membuka /login otomatis diarahkan ke /admin
        $this->get('/login')->assertRedirect('/admin');

        // Menjalankan aksi keluar sesi admin
        $logoutResponse = $this->post('/logout');
        // Memastikan setelah logout pengguna kembali ke /login dan status tamu aktif
        $logoutResponse->assertRedirect('/login');
        // Memastikan status autentikasi sudah kosong
        $this->assertGuest();
        // Memastikan akses ke /admin kembali ditolak setelah logout
        $this->get('/admin')->assertRedirect('/login');
    }

    // Memastikan pembatas laju login menahan percobaan gagal beruntun
    public function test_login_rate_limiter_blocks_repeated_failed_attempts(): void
    {
        // Membuat akun admin uji
        $admin = User::factory()->create([
            // Email admin untuk pengujian throttle
            'email' => 'throttle@mekarjaya.desa.id',
            // Password valid akun uji
            'password' => 'rahasia-12345',
        ]);

        // Mengirim lima kali percobaan password salah berturut-turut
        for ($attempt = 0; $attempt < 5; $attempt++) {
            // Mengirim permintaan login gagal
            $this->from('/login')->post('/login', [
                // Memakai email target
                'email' => $admin->email,
                // Memakai password salah
                'password' => 'tebakan-salah',
            ]);
        }

        // Percobaan keenam harus langsung ditahan oleh rate limiter dengan pesan tunggu detik
        $blockedResponse = $this->from('/login')->post('/login', [
            // Memakai email yang sama
            'email' => $admin->email,
            // Bahkan saat mencoba lagi, akses ditahan sementara
            'password' => 'rahasia-12345',
        ]);

        // Memastikan diarahkan kembali dengan pesan pembatasan percobaan login
        $blockedResponse->assertRedirect('/login')->assertSessionHasErrors('email');
        // Memastikan tidak terautentikasi selama masa blokir sementara
        $this->assertGuest();
    }
}
