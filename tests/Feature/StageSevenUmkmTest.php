<?php

// Mendefinisikan namespace pengujian fitur Laravel
namespace Tests\Feature;

// Mengimpor model Product untuk membuat data produk uji coba
use App\Models\Product;
// Mengimpor model Umkm untuk memverifikasi pendaftaran dan status UMKM
use App\Models\Umkm;
// Mengimpor model User untuk simulasi login admin desa
use App\Models\User;
// Mengimpor trait RefreshDatabase agar setiap pengujian memakai database bersih
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor UploadedFile untuk membuat gambar KTP dan foto produk tiruan
use Illuminate\Http\UploadedFile;
// Mengimpor kelas dasar TestCase Laravel
use Tests\TestCase;

// Pengujian fitur lengkap Tahap 7: Pendaftaran UMKM Wanita, Verifikasi Admin, Produk, Katalog, WA, dan Rating
class StageSevenUmkmTest extends TestCase
{
    // Mereset database di antara setiap metode pengujian
    use RefreshDatabase;

    // Menguji warga dapat mendaftarkan UMKM tanpa login dengan KTP JPG/PNG dan persetujuan data
    public function test_public_user_can_register_umkm_without_login(): void
    {
        // Membuka halaman formulir pendaftaran UMKM
        $this->get('/umkm/daftar')
            ->assertOk()
            ->assertSee('Pendaftaran UMKM Wanita Desa Mekarjaya');

        // Mengirim formulir pendaftaran UMKM dengan NIK 16 digit, foto KTP palsu, dan checkbox persetujuan
        $response = $this->post('/umkm/daftar', [
            'pemilik' => 'Ibu Siti Aminah',
            'nik' => '3212012345670001',
            'nama_usaha' => 'Dapur Kue Melati',
            'wa' => '081234567890',
            'alamat' => 'RT 03 / RW 02, Dusun Krajan',
            'ktp' => UploadedFile::fake()->image('ktp-dummy.jpg', 600, 400),
            'persetujuan' => '1',
        ]);

        // Memastikan pengguna diarahkan kembali ke halaman daftar dengan pesan sukses
        $response->assertRedirect('/umkm/daftar');
        $response->assertSessionHas('status');

        // Memastikan data UMKM tersimpan dengan status awal menunggu dan NIK 16 digit
        $this->assertDatabaseHas('umkms', [
            'pemilik' => 'Ibu Siti Aminah',
            'nik' => '3212012345670001',
            'nama_usaha' => 'Dapur Kue Melati',
            'status' => 'menunggu',
        ]);
    }

    // Menguji admin dapat menyetujui UMKM, menambah produk, dan katalog publik hanya menampilkan UMKM disetujui
    public function test_admin_can_approve_umkm_and_manage_products_shown_on_public_catalog(): void
    {
        // Membuat akun admin untuk mengakses panel /admin/umkm
        $admin = User::factory()->create();
        // Membuat satu UMKM menunggu dan satu UMKM lain tetap menunggu
        $approvedUmkm = Umkm::create([
            'pemilik' => 'Ibu Yanti',
            'nama_usaha' => 'Sambal Rumahan Yanti',
            'wa' => '081299998888',
            'alamat' => 'RT 01 / RW 01',
            'ktp_path' => 'ktp/umkm/dummy-1.jpg',
            'status' => 'menunggu',
        ]);
        $pendingUmkm = Umkm::create([
            'pemilik' => 'Ibu Rina',
            'nama_usaha' => 'Toko Belum Disetujui',
            'wa' => '081277776666',
            'alamat' => 'RT 02 / RW 01',
            'ktp_path' => 'ktp/umkm/dummy-2.jpg',
            'status' => 'menunggu',
        ]);

        // Menambahkan produk untuk UMKM yang masih menunggu (tidak boleh tampil di katalog publik)
        Product::create([
            'umkm_id' => $pendingUmkm->id,
            'nama' => 'Produk Rahasia Pending',
            'harga' => 10000,
            'deskripsi' => 'Belum diverifikasi admin',
        ]);

        // Admin menyetujui UMKM pertama dan menambahkan satu produk baru
        $this->actingAs($admin)
            ->patch("/admin/umkm/{$approvedUmkm->id}/status", ['status' => 'disetujui'])
            ->assertRedirect();

        $this->actingAs($admin)
            ->post("/admin/umkm/{$approvedUmkm->id}/produk", [
                'nama' => 'Sambal Terasi Botol',
                'harga' => 25000,
                'deskripsi' => 'Sambal rumahan pedas gurih kemasan botol 200gr.',
                'foto' => UploadedFile::fake()->image('sambal.jpg', 500, 500),
            ])
            ->assertRedirect("/admin/umkm/{$approvedUmkm->id}/produk");

        // Memastikan katalog publik menampilkan produk UMKM disetujui beserta tautan WhatsApp 62...
        $this->get('/umkm')
            ->assertOk()
            ->assertSee('Sambal Terasi Botol')
            ->assertSee('https://wa.me/6281299998888?text=')
            ->assertDontSee('Produk Rahasia Pending');
    }

    // Menguji warga dapat memberi rating 1-5 pada produk disetujui dan rata-rata rating terhitung
    public function test_public_user_can_submit_product_rating_and_review(): void
    {
        // Membuat UMKM berstatus disetujui beserta satu produk
        $umkm = Umkm::create([
            'pemilik' => 'Ibu Dewi',
            'nama_usaha' => 'Kerajinan Anyam Dewi',
            'wa' => '081311112222',
            'alamat' => 'RT 04 / RW 02',
            'ktp_path' => 'ktp/umkm/dummy-3.jpg',
            'status' => 'disetujui',
        ]);
        $product = Product::create([
            'umkm_id' => $umkm->id,
            'nama' => 'Tas Anyaman Pandan',
            'harga' => 75000,
            'deskripsi' => 'Tas anyaman tangan rapi dan kuat.',
        ]);

        // Mengirim rating bintang 5 dan komentar pembeli
        $this->post("/umkm/produk/{$product->id}/rating", [
            'nilai' => 5,
            'komentar' => 'Jahitan sangat rapi dan pengiriman cepat.',
        ])->assertRedirect();

        // Memastikan rating tersimpan di database dan tampil di katalog publik
        $this->assertDatabaseHas('ratings', [
            'product_id' => $product->id,
            'nilai' => 5,
            'komentar' => 'Jahitan sangat rapi dan pengiriman cepat.',
        ]);

        $this->get('/umkm')
            ->assertOk()
            ->assertSee('5.0 (1)')
            ->assertSee('Jahitan sangat rapi dan pengiriman cepat.');
    }

    // Menguji pemilik UMKM dapat masuk memakai NIK 16 digit untuk menambah dan mengedit harga/produk sendiri
    public function test_umkm_owner_can_access_and_edit_products_with_nik(): void
    {
        // Membuat dua UMKM berbeda dengan NIK unik masing-masing
        $ownerUmkm = Umkm::create([
            'pemilik' => 'Ibu Sari',
            'nik' => '3212010000000001',
            'nama_usaha' => 'Kue Basah Sari',
            'wa' => '081211110001',
            'alamat' => 'RT 01 / RW 01',
            'ktp_path' => 'ktp/umkm/sari.jpg',
            'status' => 'disetujui',
        ]);
        $otherUmkm = Umkm::create([
            'pemilik' => 'Ibu Ani',
            'nik' => '3212010000000002',
            'nama_usaha' => 'Warung Ani',
            'wa' => '081211110002',
            'alamat' => 'RT 02 / RW 01',
            'ktp_path' => 'ktp/umkm/ani.jpg',
            'status' => 'disetujui',
        ]);
        $otherProduct = Product::create([
            'umkm_id' => $otherUmkm->id,
            'nama' => 'Produk Milik Ani',
            'harga' => 10000,
            'deskripsi' => 'Produk toko lain.',
        ]);

        // Masuk ke mode kelola UMKM dengan NIK Ibu Sari
        $this->post('/umkm/akses', ['nik' => '3212010000000001'])
            ->assertRedirect('/umkm/kelola');

        // Menambah produk baru sebagai Ibu Sari
        $this->post('/umkm/kelola/produk', [
            'nama' => 'Lapis Legit',
            'harga' => 45000,
            'deskripsi' => 'Kue lapis legit ukuran loyang kecil.',
        ])->assertRedirect('/umkm/kelola');

        // Mengambil produk yang baru dibuat lalu mengubah nama dan harganya
        $ownProduct = $ownerUmkm->products()->firstOrFail();
        $this->put("/umkm/kelola/produk/{$ownProduct->id}", [
            'nama' => 'Lapis Legit Spesial',
            'harga' => 55000,
            'deskripsi' => 'Kue lapis legit kemasan baru.',
        ])->assertRedirect('/umkm/kelola');

        // Memastikan harga dan nama produk terbarui di database
        $this->assertDatabaseHas('products', [
            'id' => $ownProduct->id,
            'nama' => 'Lapis Legit Spesial',
            'harga' => 55000,
        ]);

        // Memastikan Ibu Sari ditolak (403) saat mencoba mengedit produk milik UMKM lain
        $this->put("/umkm/kelola/produk/{$otherProduct->id}", [
            'nama' => 'Bajakan',
            'harga' => 1000,
            'deskripsi' => 'Tidak boleh diubah.',
        ])->assertForbidden();
    }
}
