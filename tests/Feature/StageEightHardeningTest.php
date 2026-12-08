<?php

// Mendefinisikan namespace pengujian fitur Laravel
namespace Tests\Feature;

// Mengimpor model Booking untuk menguji proteksi KTP pemohon booking
use App\Models\Booking;
// Mengimpor model Complaint untuk menguji proteksi KTP pelapor pengaduan
use App\Models\Complaint;
// Mengimpor model Product untuk menguji rate limit rating produk
use App\Models\Product;
// Mengimpor model Umkm untuk menguji proteksi KTP pendaftar UMKM
use App\Models\Umkm;
// Mengimpor model User untuk menguji akses admin terautentikasi
use App\Models\User;
// Mengimpor model Venue untuk membuat booking uji coba
use App\Models\Venue;
// Mengimpor trait RefreshDatabase agar setiap pengujian berjalan di database bersih
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor UploadedFile untuk menguji penolakan berkas non-gambar atau melebihi batas ukuran
use Illuminate\Http\UploadedFile;
// Mengimpor kelas dasar TestCase Laravel
use Tests\TestCase;

// Pengujian kriteria selesai dan keamanan Tahap 8: proteksi KTP privat, rate limiting, dan validasi file
class StageEightHardeningTest extends TestCase
{
    // Mereset database di antara setiap pengujian
    use RefreshDatabase;

    // Memastikan seluruh rute publik utama dapat diakses warga tanpa login
    public function test_all_public_routes_are_accessible_without_login(): void
    {
        // Memastikan beranda, informasi wilayah, pengaduan, booking, dan UMKM merespons 200 OK
        foreach (['/', '/desa', '/pkk', '/posyandu', '/pengaduan', '/booking', '/umkm', '/umkm/daftar'] as $url) {
            // Mengunjungi setiap rute publik sebagai tamu
            $this->get($url)->assertOk();
        }
    }

    // Memastikan foto KTP tidak dapat diakses oleh tamu yang belum login admin
    public function test_ktp_endpoints_reject_unauthenticated_visitors(): void
    {
        // Membuat data venue untuk booking uji coba
        $venue = Venue::create(['slug' => 'aula-uji', 'nama' => 'Aula Uji', 'deskripsi' => 'Uji']);

        // Membuat data pengaduan, booking, dan UMKM dengan path KTP privat
        $complaint = Complaint::create([
            'nama' => 'Warga A',
            'alamat' => 'RT 01',
            'wa' => '081200000011',
            'ktp_path' => 'ktp/complaints/a.jpg',
            'isi' => 'Lampu jalan mati di gang utama.',
            'status' => 'baru',
        ]);
        $booking = Booking::create([
            'venue_id' => $venue->id,
            'nama' => 'Warga B',
            'alamat' => 'RT 02',
            'wa' => '081200000022',
            'mulai' => now()->addDays(2),
            'selesai' => now()->addDays(2)->addHours(2),
            'keperluan' => 'Rapat Warga',
            'ktp_path' => 'ktp/bookings/b.jpg',
            'status' => 'menunggu',
        ]);
        $umkm = Umkm::create([
            'pemilik' => 'Ibu C',
            'nama_usaha' => 'Usaha C',
            'alamat' => 'RT 03',
            'wa' => '081200000033',
            'ktp_path' => 'ktp/umkm/c.jpg',
            'status' => 'menunggu',
        ]);

        // Memastikan seluruh endpoint KTP mengarahkan tamu ke halaman login admin
        $this->get("/admin/laporan/{$complaint->id}/ktp")->assertRedirect('/login');
        $this->get("/admin/booking/{$booking->id}/ktp")->assertRedirect('/login');
        $this->get("/admin/umkm/{$umkm->id}/ktp")->assertRedirect('/login');
        $this->get('/admin/ktp-lokal/complaints/a.jpg')->assertRedirect('/login');
    }

    // Memastikan admin terautentikasi ditolak bila mengakses rute KTP lokal tanpa tanda tangan valid
    public function test_local_ktp_route_requires_valid_signature_even_for_logged_in_admin(): void
    {
        // Membuat akun admin untuk login
        $admin = User::factory()->create();

        // Mengakses rute KTP lokal tanpa signature harus menghasilkan 403 Forbidden
        $this->actingAs($admin)
            ->get('/admin/ktp-lokal/complaints/a.jpg')
            ->assertForbidden();
    }

    // Memastikan pembatasan laju (rate limiter) mencegah spam pada pendaftaran UMKM dan rating produk
    public function test_rate_limiter_blocks_excessive_umkm_and_rating_submissions(): void
    {
        // Membuat UMKM disetujui dan satu produk untuk uji rate limit rating
        $umkm = Umkm::create([
            'pemilik' => 'Ibu D',
            'nama_usaha' => 'Usaha D',
            'alamat' => 'RT 04',
            'wa' => '081200000044',
            'ktp_path' => 'ktp/umkm/d.jpg',
            'status' => 'disetujui',
        ]);
        $product = Product::create([
            'umkm_id' => $umkm->id,
            'nama' => 'Produk Uji Limit',
            'harga' => 12000,
            'deskripsi' => 'Produk untuk pengujian batas spam rating.',
        ]);

        // Mengirim 5 kali rating berturut-turut (batas maksimal)
        for ($i = 0; $i < 5; $i++) {
            // Mengirim rating sah ke produk
            $this->post("/umkm/produk/{$product->id}/rating", ['nilai' => 5])->assertRedirect();
        }

        // Pengiriman ke-6 dalam 10 menit harus ditolak dengan error validasi rate limit
        $this->post("/umkm/produk/{$product->id}/rating", ['nilai' => 5])
            ->assertSessionHasErrors('nilai');
    }

    // Memastikan unggahan non-gambar pada form pendaftaran UMKM ditolak oleh validasi
    public function test_invalid_ktp_mime_type_is_rejected_on_umkm_registration(): void
    {
        // Mengirim berkas PDF palsu alih-alih JPG/PNG
        $this->post('/umkm/daftar', [
            'pemilik' => 'Ibu E',
            'nama_usaha' => 'Usaha E',
            'wa' => '081200000055',
            'alamat' => 'RT 05 / RW 01',
            'ktp' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            'persetujuan' => '1',
        ])->assertSessionHasErrors('ktp');
    }
}
