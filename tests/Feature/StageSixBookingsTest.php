<?php

// Mendefinisikan namespace pengujian fitur Laravel
namespace Tests\Feature;

// Mengimpor model Booking untuk memeriksa data dan status persetujuan di database
use App\Models\Booking;
// Mengimpor model User untuk membuat sesi admin uji
use App\Models\User;
// Mengimpor model Venue untuk mengambil ID Lapangan dan Aula
use App\Models\Venue;
// Mengimpor VenueSeeder untuk mengisi master tempat lapangan dan aula
use Database\Seeders\VenueSeeder;
// Mengimpor trait RefreshDatabase agar database memori bersih sebelum tiap tes
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor helper UploadedFile untuk membuat berkas gambar KTP dummy
use Illuminate\Http\UploadedFile;
// Mengimpor facade RateLimiter agar sisa hitungan batas spam bersih antar tes
use Illuminate\Support\Facades\RateLimiter;
// Mengimpor facade Storage untuk memeriksa KTP hanya tersimpan di disk privat
use Illuminate\Support\Facades\Storage;
// Mengimpor kelas dasar TestCase Laravel
use Tests\TestCase;

// Kumpulan pengujian Tahap 6 untuk booking lapangan dan aula, KTP privat, dan cek anti-bentrok jadwal
class StageSixBookingsTest extends TestCase
{
    // Mereset database pengujian di memori sebelum setiap metode test dijalankan
    use RefreshDatabase;

    // Memastikan form booking publik dapat diakses warga tanpa login dan menampilkan daftar tempat
    public function test_public_booking_form_is_accessible_without_login(): void
    {
        // Mengisi master tempat lapangan dan aula
        $this->seed(VenueSeeder::class);

        // Mengirim permintaan GET ke rute form booking publik
        $response = $this->get('/booking');

        // Memastikan halaman tampil sukses dengan status 200
        $response->assertStatus(200);
        // Memastikan kedua tempat dari database tampil pada pilihan form
        $response->assertSee('Lapangan Desa Mekarjaya');
        // Memastikan tempat aula tampil pada pilihan form
        $response->assertSee('Aula Balai Desa Mekarjaya');
        // Memastikan desain tetap tanpa border-radius
        $response->assertDontSee('rounded-');
    }

    // Memastikan warga dapat mengirim booking dengan KTP privat dan persetujuan data
    public function test_citizen_can_submit_booking_with_private_ktp(): void
    {
        // Memalsukan disk local (privat) dan public untuk memverifikasi lokasi penyimpanan KTP
        Storage::fake('local');
        // Memalsukan disk public untuk memastikan KTP tidak bocor ke folder publik
        Storage::fake('public');
        // Mengosongkan kunci Supabase sementara agar pengujian memeriksa penyimpanan privat lokal
        config(['services.supabase.url' => null, 'services.supabase.service_role_key' => null]);
        // Mengisi master tempat lapangan dan aula
        $this->seed(VenueSeeder::class);

        // Mengambil ID tempat Lapangan Desa
        $lapangan = Venue::where('slug', 'lapangan')->firstOrFail();

        // Mengirim pengajuan booking warga tanpa login
        $response = $this->post('/booking', [
            'venue_id' => $lapangan->id,
            'nama' => 'Hendra Wijaya',
            'alamat' => 'RT 03 / RW 01, Dusun Krajan',
            'wa' => '081312345678',
            'mulai' => now()->addDays(2)->setTime(15, 0)->format('Y-m-d H:i:s'),
            'selesai' => now()->addDays(2)->setTime(17, 0)->format('Y-m-d H:i:s'),
            'keperluan' => 'Turnamen Bola Voli Pemuda RW 01',
            'ktp' => UploadedFile::fake()->image('ktp-hendra.jpg', 800, 500),
            'persetujuan' => '1',
        ]);

        // Memastikan pengalihan berhasil disertai pesan konfirmasi status
        $response->assertRedirect('/booking')->assertSessionHas('status');

        // Mengambil baris booking yang baru disimpan dari database
        $booking = Booking::firstOrFail();
        // Memastikan status awal booking adalah menunggu
        $this->assertSame('menunggu', $booking->status);
        // Memastikan ktp_path memakai penyimpanan privat lokal
        $this->assertStringStartsWith('local:ktp/bookings/', $booking->ktp_path);

        // Memastikan berkas KTP ada di disk privat local dan tidak ada di disk public
        $relativeKtpPath = substr($booking->ktp_path, strlen('local:'));
        // Mengecek keberadaan di disk local
        Storage::disk('local')->assertExists($relativeKtpPath);
        // Memastikan tidak ada di disk public
        Storage::disk('public')->assertMissing($relativeKtpPath);
    }

    // Memastikan sistem menolak jadwal bentrok baik saat pengajuan warga maupun saat admin menyetujui
    public function test_overlapping_approved_bookings_are_blocked_while_different_venue_or_adjacent_slot_is_allowed(): void
    {
        // Memalsukan disk privat lokal
        Storage::fake('local');
        // Mengosongkan kunci Supabase sementara
        config(['services.supabase.url' => null, 'services.supabase.service_role_key' => null]);
        // Mengisi master tempat lapangan dan aula
        $this->seed(VenueSeeder::class);
        // Membersihkan rate limiter sebelum mengirim beberapa pengajuan uji
        RateLimiter::clear('booking-submit:127.0.0.1');

        // Mengambil data tempat Lapangan dan Aula
        $lapangan = Venue::where('slug', 'lapangan')->firstOrFail();
        // Mengambil data tempat Aula
        $aula = Venue::where('slug', 'aula')->firstOrFail();
        // Membuat akun admin uji
        $admin = User::factory()->create();

        // Menentukan rentang waktu dasar (besok jam 09:00 s.d. 12:00)
        $start = now()->addDays(3)->setTime(9, 0)->format('Y-m-d H:i:s');
        // Menentukan waktu selesai jam 12:00
        $end = now()->addDays(3)->setTime(12, 0)->format('Y-m-d H:i:s');

        // Mengirim dua pengajuan menunggu untuk tempat dan waktu yang sama (bentrok)
        $this->post('/booking', [
            'venue_id' => $lapangan->id,
            'nama' => 'Pemohon Satu',
            'alamat' => 'RT 01 / RW 01',
            'wa' => '081200000001',
            'mulai' => $start,
            'selesai' => $end,
            'keperluan' => 'Acara Pemohon Pertama',
            'ktp' => UploadedFile::fake()->image('ktp-1.jpg'),
            'persetujuan' => '1',
        ])->assertRedirect('/booking')->assertSessionHas('status');

        // Mengirim pengajuan kedua di rentang yang beririsan (10:00 s.d. 13:00)
        $this->post('/booking', [
            'venue_id' => $lapangan->id,
            'nama' => 'Pemohon Dua',
            'alamat' => 'RT 02 / RW 01',
            'wa' => '081200000002',
            'mulai' => now()->addDays(3)->setTime(10, 0)->format('Y-m-d H:i:s'),
            'selesai' => now()->addDays(3)->setTime(13, 0)->format('Y-m-d H:i:s'),
            'keperluan' => 'Acara Pemohon Kedua',
            'ktp' => UploadedFile::fake()->image('ktp-2.jpg'),
            'persetujuan' => '1',
        ])->assertRedirect('/booking')->assertSessionHas('status');

        // Mengambil kedua baris booking dari database
        [$bookingOne, $bookingTwo] = Booking::orderBy('id')->get();

        // Admin menyetujui pengajuan pertama -> harus berhasil
        $this->actingAs($admin)
            ->from('/admin/booking')
            ->patch("/admin/booking/{$bookingOne->id}/status", ['status' => 'disetujui'])
            ->assertRedirect('/admin/booking')
            ->assertSessionHas('status');

        // Memastikan booking pertama berstatus disetujui
        $this->assertDatabaseHas('bookings', ['id' => $bookingOne->id, 'status' => 'disetujui']);

        // Admin mencoba menyetujui pengajuan kedua yang bentrok -> harus ditolak dengan error
        $this->actingAs($admin)
            ->from('/admin/booking')
            ->patch("/admin/booking/{$bookingTwo->id}/status", ['status' => 'disetujui'])
            ->assertRedirect('/admin/booking')
            ->assertSessionHasErrors('status');

        // Memastikan booking kedua tetap berstatus menunggu (tidak berubah menjadi disetujui)
        $this->assertDatabaseHas('bookings', ['id' => $bookingTwo->id, 'status' => 'menunggu']);

        // Warga mencoba mengajukan slot baru di Lapangan pada jam bentrok (11:00 s.d. 12:30) -> langsung ditolak
        $this->from('/booking')
            ->post('/booking', [
                'venue_id' => $lapangan->id,
                'nama' => 'Pemohon Tiga',
                'alamat' => 'RT 03 / RW 01',
                'wa' => '081200000003',
                'mulai' => now()->addDays(3)->setTime(11, 0)->format('Y-m-d H:i:s'),
                'selesai' => now()->addDays(3)->setTime(12, 30)->format('Y-m-d H:i:s'),
                'keperluan' => 'Acara Bentrok Warga',
                'ktp' => UploadedFile::fake()->image('ktp-3.jpg'),
                'persetujuan' => '1',
            ])
            ->assertRedirect('/booking')
            ->assertSessionHasErrors('mulai');

        // Warga mengajukan slot berurutan tepat setelah selesai (12:00 s.d. 14:00) di Lapangan -> harus diizinkan
        $this->post('/booking', [
            'venue_id' => $lapangan->id,
            'nama' => 'Pemohon Berurutan',
            'alamat' => 'RT 04 / RW 01',
            'wa' => '081200000004',
            'mulai' => $end,
            'selesai' => now()->addDays(3)->setTime(14, 0)->format('Y-m-d H:i:s'),
            'keperluan' => 'Acara Lanjutan Siang',
            'ktp' => UploadedFile::fake()->image('ktp-4.jpg'),
            'persetujuan' => '1',
        ])->assertRedirect('/booking')->assertSessionHas('status');

        // Warga mengajukan jam yang sama (09:00 s.d. 12:00) di tempat berbeda (Aula) -> harus diizinkan
        $this->post('/booking', [
            'venue_id' => $aula->id,
            'nama' => 'Pemohon Aula',
            'alamat' => 'RT 05 / RW 01',
            'wa' => '081200000005',
            'mulai' => $start,
            'selesai' => $end,
            'keperluan' => 'Rapat di Aula',
            'ktp' => UploadedFile::fake()->image('ktp-5.jpg'),
            'persetujuan' => '1',
        ])->assertRedirect('/booking')->assertSessionHas('status');
    }

    // Memastikan tamu tidak dapat mengakses rute admin booking dan admin dapat membuka KTP via signed URL
    public function test_admin_booking_protection_and_signed_ktp_url(): void
    {
        // Memalsukan disk privat lokal
        Storage::fake('local');
        // Mengosongkan kunci Supabase sementara
        config(['services.supabase.url' => null, 'services.supabase.service_role_key' => null]);
        // Mengisi master tempat lapangan dan aula
        $this->seed(VenueSeeder::class);
        // Mengambil ID tempat Aula
        $aula = Venue::where('slug', 'aula')->firstOrFail();

        // Mengirim satu pengajuan booking publik
        $this->post('/booking', [
            'venue_id' => $aula->id,
            'nama' => 'Rina Kartika',
            'alamat' => 'RT 06 / RW 02',
            'wa' => '081355556666',
            'mulai' => now()->addDays(4)->setTime(9, 0)->format('Y-m-d H:i:s'),
            'selesai' => now()->addDays(4)->setTime(11, 0)->format('Y-m-d H:i:s'),
            'keperluan' => 'Pertemuan Kader Posyandu',
            'ktp' => UploadedFile::fake()->image('ktp-rina.png'),
            'persetujuan' => '1',
        ])->assertRedirect('/booking')->assertSessionHas('status');

        // Mengambil baris booking yang baru dibuat
        $booking = Booking::firstOrFail();
        // Membuat akun admin uji
        $admin = User::factory()->create();

        // Memastikan tamu ditolak saat mengakses KTP atau mengubah status booking
        $this->get("/admin/booking/{$booking->id}/ktp")->assertRedirect('/login');
        // Memastikan tamu ditolak saat mengirim keputusan booking
        $this->patch("/admin/booking/{$booking->id}/status", ['status' => 'ditolak'])->assertRedirect('/login');

        // Memastikan admin dapat membuka signed URL KTP pemohon booking
        $ktpRedirect = $this->actingAs($admin)->get("/admin/booking/{$booking->id}/ktp");
        // Mengambil URL bertanda tangan dari header Location
        $signedUrl = $ktpRedirect->headers->get('Location');
        // Memastikan signed URL tersedia dan mengembalikan status 200 saat dibuka admin
        $this->assertNotNull($signedUrl);
        // Mengakses signed URL sebagai admin terautentikasi
        $this->actingAs($admin)->get($signedUrl)->assertStatus(200);
    }
}
