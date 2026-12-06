<?php

// Mendefinisikan namespace pengujian fitur Laravel
namespace Tests\Feature;

// Mengimpor model Page untuk memeriksa perubahan konten di database
use App\Models\Page;
// Mengimpor model User untuk membuat sesi admin uji
use App\Models\User;
// Mengimpor PageSeeder untuk mengisi tiga halaman awal (desa, pkk, posyandu)
use Database\Seeders\PageSeeder;
// Mengimpor trait RefreshDatabase agar database memori bersih sebelum tiap tes
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor helper UploadedFile untuk membuat berkas gambar uji
use Illuminate\Http\UploadedFile;
// Mengimpor facade Storage untuk memalsukan disk penyimpanan lokal saat tes
use Illuminate\Support\Facades\Storage;
// Mengimpor kelas dasar TestCase Laravel
use Tests\TestCase;

// Kumpulan pengujian Tahap 4 untuk halaman publik desa, PKK, Posyandu serta fitur edit admin
class StageFourPagesTest extends TestCase
{
    // Mereset database pengujian di memori sebelum setiap metode test dijalankan
    use RefreshDatabase;

    // Memastikan seeder halaman mengisi tiga slug wajib dan menjaga hasil suntingan admin
    public function test_page_seeder_creates_three_pages_and_preserves_edits(): void
    {
        // Menjalankan PageSeeder untuk mengisi data awal desa, pkk, dan posyandu
        $this->seed(PageSeeder::class);

        // Memastikan ketiga halaman publik tersedia di tabel pages
        $this->assertDatabaseHas('pages', ['slug' => 'desa']);
        // Memastikan slug pkk tersedia
        $this->assertDatabaseHas('pages', ['slug' => 'pkk']);
        // Memastikan slug posyandu tersedia
        $this->assertDatabaseHas('pages', ['slug' => 'posyandu']);

        // Mengubah judul halaman PKK untuk menyimulasikan suntingan admin
        Page::where('slug', 'pkk')->update(['judul' => 'PKK Mekarjaya Terbaru']);
        // Menjalankan ulang PageSeeder
        $this->seed(PageSeeder::class);

        // Memastikan suntingan admin tidak tertimpa oleh seeder ulang
        $this->assertDatabaseHas('pages', ['slug' => 'pkk', 'judul' => 'PKK Mekarjaya Terbaru']);
    }

    // Memastikan halaman publik desa, PKK, dan Posyandu dapat dibuka warga tanpa login
    public function test_public_pages_are_accessible_without_login_and_sharp(): void
    {
        // Mengisi konten awal tiga halaman
        $this->seed(PageSeeder::class);

        // Menguji halaman publik Desa, PKK, dan Posyandu secara bergantian
        foreach (['/desa', '/pkk', '/posyandu'] as $url) {
            // Mengirim permintaan GET sebagai warga tanpa login
            $response = $this->get($url);
            // Memastikan respons sukses 200
            $response->assertStatus(200);
            // Memastikan desain tetap tanpa border-radius sesuai masukan desain
            $response->assertDontSee('rounded-');
        }
    }

    // Memastikan halaman kelola konten admin terlindungi dari akses tamu
    public function test_admin_content_routes_require_authentication(): void
    {
        // Mengisi konten awal agar rute model binding {page} tersedia
        $this->seed(PageSeeder::class);

        // Memastikan daftar konten admin mengarahkan tamu ke /login
        $this->get('/admin/konten')->assertRedirect('/login');
        // Memastikan form edit konten admin mengarahkan tamu ke /login
        $this->get('/admin/konten/desa/edit')->assertRedirect('/login');
        // Memastikan aksi simpan perubahan konten mengarahkan tamu ke /login
        $this->put('/admin/konten/desa', ['judul' => 'Ubah', 'isi' => 'Isi'])->assertRedirect('/login');
    }

    // Memastikan admin dapat menyunting judul, isi, dan mengunggah gambar PNG baru hingga tampil di halaman publik
    public function test_admin_can_update_page_content_and_upload_image(): void
    {
        // Mengaktifkan penyimpanan palsu agar file gambar tes tidak mengotori folder proyek
        Storage::fake('public');
        // Mengosongkan kunci Supabase sementara agar pengujian memakai jalur cadangan disk lokal
        config(['services.supabase.url' => null, 'services.supabase.service_role_key' => null]);
        // Mengisi konten awal tiga halaman dan membuat akun admin uji
        $this->seed(PageSeeder::class);
        // Membuat akun admin untuk login pengujian
        $admin = User::factory()->create();

        // Membuat gambar PNG palsu berukuran ringan di bawah batas 2 MB
        $image = UploadedFile::fake()->image('kegiatan-pkk.png', 800, 600);

        // Mengirim permintaan PUT pembaruan halaman PKK dari akun admin
        $response = $this->actingAs($admin)->put('/admin/konten/pkk', [
            // Judul baru halaman PKK
            'judul' => 'Program PKK Mekarjaya 2027',
            // Isi paragraf baru halaman PKK
            'isi' => 'Pelatihan kewirausahaan perempuan dan kebun gizi keluarga.',
            // Berkas gambar baru
            'gambar' => $image,
        ]);

        // Memastikan diarahkan ke daftar konten dengan pesan sukses
        $response->assertRedirect('/admin/konten')->assertSessionHas('status');

        // Mengambil ulang baris halaman PKK dari database
        $pkk = Page::where('slug', 'pkk')->firstOrFail();
        // Memastikan judul dan isi baru tersimpan di database
        $this->assertSame('Program PKK Mekarjaya 2027', $pkk->judul);
        // Memastikan path gambar diawali prefix media/pages/
        $this->assertStringStartsWith('media/pages/', (string) $pkk->gambar);
        // Memastikan berkas benar-benar tersimpan di disk public
        $relativePath = substr((string) $pkk->gambar, strlen('media/'));
        // Menguji keberadaan berkas di penyimpanan palsu
        Storage::disk('public')->assertExists($relativePath);

        // Memastikan konten terbaru langsung tampil di halaman publik /pkk
        $this->get('/pkk')
            ->assertStatus(200)
            ->assertSee('Program PKK Mekarjaya 2027')
            ->assertSee('Pelatihan kewirausahaan perempuan');

        // Memastikan berkas gambar dapat disajikan melalui rute /media/pages/...
        $this->get('/' . $pkk->gambar)->assertStatus(200);
    }

    // Memastikan validasi menolak format file selain JPG/PNG atau ukuran di atas 2 MB dan menolak akses path ilegal
    public function test_image_validation_and_media_path_protection(): void
    {
        // Mengisi data halaman awal dan membuat akun admin
        $this->seed(PageSeeder::class);
        // Membuat akun admin uji
        $admin = User::factory()->create();

        // Menguji penolakan berkas non-gambar (PDF) pada form edit konten
        $badTypeResponse = $this->actingAs($admin)
            ->from('/admin/konten/desa/edit')
            ->put('/admin/konten/desa', [
                // Judul valid
                'judul' => 'Profil Desa Mekarjaya',
                // Isi valid
                'isi' => 'Informasi resmi desa.',
                // Mengunggah berkas PDF yang melanggar aturan JPG/PNG
                'gambar' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ]);

        // Memastikan diarahkan kembali dengan pesan error validasi pada kolom gambar
        $badTypeResponse->assertRedirect('/admin/konten/desa/edit')->assertSessionHasErrors('gambar');

        // Menguji penolakan gambar yang melebihi batas maksimal 2 MB (2048 KB)
        $oversizeResponse = $this->actingAs($admin)
            ->from('/admin/konten/desa/edit')
            ->put('/admin/konten/desa', [
                // Judul valid
                'judul' => 'Profil Desa Mekarjaya',
                // Isi valid
                'isi' => 'Informasi resmi desa.',
                // Membuat gambar JPG palsu berukuran 2500 KB (di atas 2 MB)
                'gambar' => UploadedFile::fake()->image('besar.jpg')->size(2500),
            ]);

        // Memastikan unggahan terlalu besar ditolak oleh validator Laravel
        $oversizeResponse->assertRedirect('/admin/konten/desa/edit')->assertSessionHasErrors('gambar');

        // Memastikan rute media menolak permintaan di luar folder pages/ dan products/
        $this->get('/media/ktp/rahasia.jpg')->assertStatus(404);
    }
}
