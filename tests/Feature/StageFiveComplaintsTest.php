<?php

// Mendefinisikan namespace pengujian fitur Laravel
namespace Tests\Feature;

// Mengimpor model Complaint untuk memeriksa data aduan yang tersimpan di database
use App\Models\Complaint;
// Mengimpor model User untuk membuat sesi admin uji
use App\Models\User;
// Mengimpor trait RefreshDatabase agar database memori bersih sebelum tiap tes
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor helper UploadedFile untuk membuat berkas gambar KTP dummy
use Illuminate\Http\UploadedFile;
// Mengimpor facade Http untuk menyimulasikan API Supabase Storage
use Illuminate\Support\Facades\Http;
// Mengimpor facade RateLimiter agar sisa hitungan batas spam bersih antar tes
use Illuminate\Support\Facades\RateLimiter;
// Mengimpor facade Storage untuk memeriksa KTP hanya tersimpan di disk privat
use Illuminate\Support\Facades\Storage;
// Mengimpor kelas dasar TestCase Laravel
use Tests\TestCase;

// Kumpulan pengujian Tahap 5 untuk pengaduan masyarakat tanpa login, KTP privat, signed URL, dan panel admin
class StageFiveComplaintsTest extends TestCase
{
    // Mereset database pengujian di memori sebelum setiap metode test dijalankan
    use RefreshDatabase;

    // Memastikan warga dapat membuka form pengaduan tanpa login dengan tampilan bersih tanpa border-radius
    public function test_public_complaint_form_is_accessible_without_login(): void
    {
        // Mengirim permintaan GET ke rute form pengaduan publik
        $response = $this->get('/pengaduan');

        // Memastikan halaman form tampil sukses dengan status 200
        $response->assertStatus(200);
        // Memastikan checkbox persetujuan data wajib tampil di form
        $response->assertSee('persetujuan');
        // Memastikan desain tetap tanpa border-radius
        $response->assertDontSee('rounded-');
    }

    // Memastikan warga dapat mengirim pengaduan, KTP masuk disk privat, dan tidak ada di disk publik
    public function test_citizen_can_submit_complaint_with_private_ktp_and_consent(): void
    {
        // Memalsukan kedua disk local (privat) dan public untuk memverifikasi lokasi penyimpanan KTP
        Storage::fake('local');
        // Memalsukan disk publik untuk memastikan KTP tidak bocor ke folder publik
        Storage::fake('public');
        // Mengosongkan kunci Supabase sementara agar pengujian memeriksa penyimpanan privat lokal
        config(['services.supabase.url' => null, 'services.supabase.service_role_key' => null]);

        // Membuat gambar KTP dummy berformat PNG di bawah batas 2 MB
        $ktpImage = UploadedFile::fake()->image('ktp-dummy.png', 800, 500)->size(400);

        // Mengirim pengaduan warga tanpa login
        $response = $this->post('/pengaduan', [
            // Nama warga pelapor
            'nama' => 'Siti Rohmah',
            // Alamat warga pelapor
            'alamat' => 'RT 04 / RW 02, Dusun Tengah',
            // Nomor WhatsApp warga
            'wa' => '081234567890',
            // Foto KTP dummy
            'ktp' => $ktpImage,
            // Isi pengaduan warga
            'isi' => 'Lampu penerangan jalan di dekat mushola RT 04 padam sejak tiga hari lalu.',
            // Checkbox persetujuan penggunaan data dicentang
            'persetujuan' => '1',
        ]);

        // Memastikan pengalihan berhasil disertai pesan konfirmasi status
        $response->assertRedirect('/pengaduan')->assertSessionHas('status');

        // Mengambil baris pengaduan yang baru dibuat dari database
        $complaint = Complaint::firstOrFail();
        // Memastikan status awal pengaduan adalah baru
        $this->assertSame('baru', $complaint->status);
        // Memastikan ktp_path menggunakan penanda penyimpanan privat lokal
        $this->assertStringStartsWith('local:ktp/complaints/', $complaint->ktp_path);

        // Mengambil path relatif file KTP di disk local privat
        $relativeKtpPath = substr($complaint->ktp_path, strlen('local:'));
        // Memastikan berkas KTP benar-benar ada di disk local (privat)
        Storage::disk('local')->assertExists($relativeKtpPath);
        // Memastikan berkas KTP tidak pernah disimpan di disk public
        Storage::disk('public')->assertMissing($relativeKtpPath);
    }

    // Memastikan form menolak jika persetujuan tidak dicentang, file KTP bukan JPG/PNG, atau melebihi 2 MB
    public function test_complaint_validation_enforces_consent_file_type_and_size(): void
    {
        // Mengosongkan kunci Supabase sementara
        config(['services.supabase.url' => null, 'services.supabase.service_role_key' => null]);

        // Menguji pengiriman tanpa mencentang persetujuan data dan berkas PDF ilegal
        $response = $this->from('/pengaduan')->post('/pengaduan', [
            // Nama pelapor
            'nama' => 'Budi Santoso',
            // Alamat pelapor
            'alamat' => 'RT 01 / RW 01, Desa Mekarjaya',
            // Nomor WhatsApp valid
            'wa' => '081299998888',
            // Berkas PDF yang dilarang PRD
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 200, 'application/pdf'),
            // Isi pengaduan cukup panjang
            'isi' => 'Saluran air di pinggir jalan utama tersumbat lumpur dan berbau.',
        ]);

        // Memastikan validator menolak berkas non-gambar dan persetujuan yang tidak dicentang
        $response->assertRedirect('/pengaduan')->assertSessionHasErrors(['ktp', 'persetujuan']);

        // Menguji pengiriman dengan gambar JPG melebihi batas 2 MB (2500 KB)
        $oversizeResponse = $this->from('/pengaduan')->post('/pengaduan', [
            // Nama pelapor
            'nama' => 'Budi Santoso',
            // Alamat pelapor
            'alamat' => 'RT 01 / RW 01, Desa Mekarjaya',
            // Nomor WhatsApp valid
            'wa' => '081299998888',
            // Gambar berukuran 2500 KB di atas batas 2048 KB
            'ktp' => UploadedFile::fake()->image('ktp-besar.jpg')->size(2500),
            // Isi pengaduan valid
            'isi' => 'Saluran air di pinggir jalan utama tersumbat lumpur dan berbau.',
            // Persetujuan dicentang
            'persetujuan' => '1',
        ]);

        // Memastikan gambar di atas 2 MB ditolak
        $oversizeResponse->assertRedirect('/pengaduan')->assertSessionHasErrors('ktp');
        // Memastikan tidak ada baris pengaduan yang tersimpan dari dua percobaan gagal tersebut
        $this->assertDatabaseCount('complaints', 0);
    }

    // Memastikan pembatasan jumlah kiriman (rate limit) mencegah spam pengaduan beruntun
    public function test_complaint_rate_limiter_blocks_spam_submissions(): void
    {
        // Memalsukan disk privat lokal
        Storage::fake('local');
        // Mengosongkan kunci Supabase sementara
        config(['services.supabase.url' => null, 'services.supabase.service_role_key' => null]);
        // Membersihkan catatan rate limiter sebelum memulai tes spam
        RateLimiter::clear('complaint-submit:127.0.0.1');

        // Mengirim lima pengaduan sah berturut-turut dalam batas wajar
        for ($i = 1; $i <= 5; $i++) {
            // Mengirim satu pengaduan valid
            $this->post('/pengaduan', [
                'nama' => "Warga Uji {$i}",
                'alamat' => 'RT 02 / RW 01, Mekarjaya',
                'wa' => '081200001111',
                'ktp' => UploadedFile::fake()->image("ktp-{$i}.jpg"),
                'isi' => 'Laporan uji pembatas spam pengaduan warga ke-' . $i,
                'persetujuan' => '1',
            ])->assertRedirect('/pengaduan')->assertSessionHas('status');
        }

        // Pengiriman keenam berturut-turut harus ditahan oleh pembatas spam
        $blocked = $this->from('/pengaduan')->post('/pengaduan', [
            'nama' => 'Warga Spam 6',
            'alamat' => 'RT 02 / RW 01, Mekarjaya',
            'wa' => '081200001111',
            'ktp' => UploadedFile::fake()->image('ktp-6.jpg'),
            'isi' => 'Laporan keenam ini seharusnya ditolak sementara oleh pembatas spam.',
            'persetujuan' => '1',
        ]);

        // Memastikan kiriman keenam ditolak dengan pesan error dan jumlah data tetap 5
        $blocked->assertRedirect('/pengaduan')->assertSessionHasErrors('nama');
        // Memastikan hanya lima pengaduan yang tersimpan
        $this->assertDatabaseCount('complaints', 5);
    }

    // Memastikan admin dapat mencari, menyaring, mengubah status aduan, dan membuka KTP lewat signed URL sementara
    public function test_admin_can_filter_update_status_and_view_signed_ktp_while_guests_cannot(): void
    {
        // Memalsukan disk privat lokal
        Storage::fake('local');
        // Mengosongkan kunci Supabase sementara
        config(['services.supabase.url' => null, 'services.supabase.service_role_key' => null]);

        // Mengirim satu pengaduan warga lewat form publik agar berkas KTP benar-benar terbuat
        $this->post('/pengaduan', [
            'nama' => 'Dewi Anggraini',
            'alamat' => 'RT 08 / RW 03, Dusun Timur',
            'wa' => '081377778888',
            'ktp' => UploadedFile::fake()->image('ktp-dewi.png'),
            'isi' => 'Pipa saluran air bersih retak di depan balai dusun timur.',
            'persetujuan' => '1',
        ]);

        // Mengambil pengaduan yang baru dibuat dan membuat akun admin uji
        $complaint = Complaint::firstOrFail();
        // Membuat akun admin
        $admin = User::factory()->create();

        // Memastikan tamu tanpa login ditolak saat mencoba mengakses KTP atau mengubah status
        $this->get("/admin/laporan/{$complaint->id}/ktp")->assertRedirect('/login');
        // Memastikan tamu tanpa login ditolak saat mengirim ubah status
        $this->patch("/admin/laporan/{$complaint->id}/status", ['status' => 'selesai'])->assertRedirect('/login');

        // Memastikan pencarian dan filter status di daftar aduan admin bekerja akurat
        $this->actingAs($admin)
            ->get('/admin/laporan?q=Dewi&status=baru')
            ->assertStatus(200)
            ->assertSee('Dewi Anggraini')
            ->assertSee('Lihat KTP');

        // Memastikan admin dapat mengubah status aduan dari baru menjadi diproses lalu selesai
        $this->actingAs($admin)
            ->from('/admin/laporan')
            ->patch("/admin/laporan/{$complaint->id}/status", ['status' => 'diproses'])
            ->assertRedirect('/admin/laporan')
            ->assertSessionHas('status');

        // Memastikan status di database sudah berubah menjadi diproses
        $this->assertDatabaseHas('complaints', ['id' => $complaint->id, 'status' => 'diproses']);

        // Meminta signed URL KTP sebagai admin terautentikasi
        $ktpRedirect = $this->actingAs($admin)->get("/admin/laporan/{$complaint->id}/ktp");
        // Mengambil alamat signed URL tujuan pengalihan
        $signedUrl = $ktpRedirect->headers->get('Location');
        // Memastikan signed URL berhasil dibentuk
        $this->assertNotNull($signedUrl);
        // Memastikan URL mengandung signature keamanan Laravel
        $this->assertStringContainsString('signature=', $signedUrl);

        // Mengakses signed URL tersebut sebagai admin harus berhasil (200)
        $this->actingAs($admin)->get($signedUrl)->assertStatus(200);

        // Mengakses rute KTP lokal tanpa tanda tangan valid harus ditolak (403) oleh middleware signed
        $relativeKtpPath = substr($complaint->ktp_path, strlen('local:'));
        // Memastikan URL palsu tanpa signature ditolak
        $this->actingAs($admin)->get('/admin/ktp-lokal/' . $relativeKtpPath)->assertStatus(403);
    }

    // Memastikan integrasi API bucket private Supabase Storage menghasilkan upload dan signed URL sesuai format
    public function test_supabase_private_bucket_upload_and_signed_url_integration(): void
    {
        // Menyetel konfigurasi Supabase uji sementara di memori
        config([
            // URL proyek Supabase tiruan
            'services.supabase.url' => 'https://demo-project.supabase.co',
            // Service role key tiruan khusus pengujian HTTP fake
            'services.supabase.service_role_key' => 'service-role-uji',
            // Nama bucket privat KTP
            'services.supabase.bucket_ktp' => 'ktp-private',
        ]);

        // Memalsukan respons HTTP Supabase Storage untuk unggah objek dan pembuatan signed URL
        Http::fake([
            // Respons sukses saat upload objek ke bucket privat
            'https://demo-project.supabase.co/storage/v1/object/ktp-private/*' => Http::response(['Key' => 'ktp-private/ktp/dummy.jpg'], 200),
            // Respons sukses saat membuat signed URL berdurasi singkat
            'https://demo-project.supabase.co/storage/v1/object/sign/ktp-private/*' => Http::response(['signedURL' => '/object/sign/ktp-private/ktp/dummy.jpg?token=abc123'], 200),
        ]);

        // Mengirim pengaduan warga saat Supabase Storage aktif
        $this->post('/pengaduan', [
            'nama' => 'Rudi Hartono',
            'alamat' => 'RT 01 / RW 01, Krajan',
            'wa' => '081211122233',
            'ktp' => UploadedFile::fake()->image('ktp-rudi.jpg'),
            'isi' => 'Pohon tumbang menutup separuh jalan usaha tani desa.',
            'persetujuan' => '1',
        ])->assertRedirect('/pengaduan')->assertSessionHas('status');

        // Memastikan path tersimpan berawalan supabase:ktp/complaints/
        $complaint = Complaint::firstOrFail();
        // Memastikan penanda bucket privat Supabase tersimpan
        $this->assertStringStartsWith('supabase:ktp/complaints/', $complaint->ktp_path);

        // Membuat akun admin dan menguji pengalihan ke signed URL Supabase
        $admin = User::factory()->create();
        // Memastikan admin diarahkan ke signed URL lengkap dari Supabase
        $this->actingAs($admin)
            ->get("/admin/laporan/{$complaint->id}/ktp")
            ->assertRedirect('https://demo-project.supabase.co/storage/v1/object/sign/ktp-private/ktp/dummy.jpg?token=abc123');
    }

    // Memastikan foto KTP beresolusi besar otomatis dikompres dan diperkecil dimensinya sebelum disimpan
    public function test_large_ktp_photo_is_compressed_before_private_storage(): void
    {
        // Memalsukan penyimpanan privat lokal
        Storage::fake('local');
        // Mengosongkan kunci Supabase sementara agar berkas hasil kompresi dapat diperiksa langsung
        config(['services.supabase.url' => null, 'services.supabase.service_role_key' => null]);

        // Membuat gambar JPEG beresolusi besar 2400x1600 piksel untuk menyimulasikan foto kamera ponsel
        $largeKtp = UploadedFile::fake()->image('ktp-kamera-besar.jpg', 2400, 1600);

        // Mengirim pengaduan warga memakai foto beresolusi besar
        $this->post('/pengaduan', [
            'nama' => 'Suharti',
            'alamat' => 'RT 03 / RW 02, Dusun Tengah',
            'wa' => '081255556666',
            'ktp' => $largeKtp,
            'isi' => 'Pengajuan pengujian kompresi otomatis foto KTP beresolusi tinggi.',
            'persetujuan' => '1',
        ])->assertRedirect('/pengaduan')->assertSessionHas('status');

        // Mengambil path relatif file hasil penyimpanan
        $complaint = Complaint::firstOrFail();
        // Menghapus prefix local: untuk membaca biner hasil simpanan
        $relativePath = substr($complaint->ktp_path, strlen('local:'));
        // Membaca isi biner file yang tersimpan
        $storedBytes = Storage::disk('local')->get($relativePath);
        // Membaca dimensi dan format gambar hasil simpanan lewat GD getimagesizefromstring
        $imageInfo = getimagesizefromstring($storedBytes);

        // Memastikan dimensi sisi terpanjang tidak melebihi batas maksimal 1280 piksel dan terkompresi ke JPEG
        $this->assertNotFalse($imageInfo);
        // Memastikan lebar gambar sudah diperkecil ke maksimal 1280 piksel
        $this->assertLessThanOrEqual(1280, $imageInfo[0]);
        // Memastikan format keluaran hasil kompresi adalah JPEG
        $this->assertSame('image/jpeg', $imageInfo['mime']);
    }
}
