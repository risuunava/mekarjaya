<?php

// Mendefinisikan namespace pengujian fitur aplikasi Laravel
namespace Tests\Feature;

// Mengimpor model User untuk membuat sesi admin uji saat membuka halaman panel admin
use App\Models\User;
// Mengimpor trait RefreshDatabase agar tabel users tersedia di SQLite memori pengujian
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor kelas dasar TestCase Laravel untuk simulasi permintaan HTTP
use Tests\TestCase;

// Kumpulan pengujian fitur untuk memastikan tampilan Tahap 2, dashboard utama, halaman laporan, dan halaman booking berjalan baik
class StageTwoUiTest extends TestCase
{
    // Mereset database pengujian di memori sebelum setiap metode test dijalankan
    use RefreshDatabase;
    // Memastikan halaman beranda publik tampil lengkap dengan Feather icon, tanpa radius sudut, tanpa titik pemisah, dan tanpa teks yang dihapus
    public function test_landing_page_renders_required_sections_and_sharp_ui(): void
    {
        // Mengirim permintaan GET ke halaman utama beranda
        $response = $this->get('/');

        // Memastikan server merespons dengan status sukses 200
        $response->assertStatus(200);
        // Memastikan foto hero dan logo resmi desa dipanggil di halaman beranda
        $response->assertSee('images/hero.jpeg');
        // Memastikan logo resmi desa dari public/images/icon.jpeg tampil di navbar dan footer
        $response->assertSee('images/icon.jpeg');
        // Memastikan komponen Feather icon sudah dirender ke dalam HTML
        $response->assertSee('stroke-linecap="round"', false);
        // Memastikan teks label lama yang diminta dihapus sudah tidak muncul
        $response->assertDontSee('Portal Digital Desa Mekarjaya');
        // Memastikan tidak ada kelas border-radius Tailwind di HTML halaman beranda
        $response->assertDontSee('rounded-');
        // Memastikan tidak ada tanda pisah panjang atau titik peluru di HTML halaman beranda
        $response->assertDontSee('—');
        // Memastikan tidak ada titik pemisah bullet di halaman beranda
        $response->assertDontSee('•');
        // Memastikan bagian profil statistik, layanan, PKK/Posyandu, kegiatan, dan UMKM tampil
        $response->assertSee('Potret Singkat Wilayah');
        // Memastikan section kartu layanan warga tampil
        $response->assertSee('Layanan Desa yang Mudah Diakses');
        // Memastikan section informasi PKK dan jadwal Posyandu tampil
        $response->assertSee('Informasi PKK');
        // Memastikan section berita kegiatan terbaru desa beserta foto dummy-nya tampil
        $response->assertSee('Kegiatan Terbaru Desa Mekarjaya');
        // Memastikan foto berita insentif guru PAUD tampil di kartu kegiatan
        $response->assertSee('penerimaan%20insentif%20guru%20paud.jpeg');
        // Memastikan foto berita 17 Agustus Kecamatan Gantar tampil di kartu kegiatan
        $response->assertSee('17%20Agustus%202026%2C%20kecamatan%20gantar.jpeg');
        // Memastikan cuplikan katalog UMKM Wanita dan tombol WhatsApp tampil
        $response->assertSee('Pesan via WhatsApp');
    }

    // Memastikan halaman login admin tampil tajam tanpa border-radius sebagai pratinjau antarmuka
    public function test_login_page_renders_without_border_radius(): void
    {
        // Mengirim permintaan GET ke rute halaman login admin
        $response = $this->get('/login');

        // Memastikan halaman login dapat diakses dan merespons status 200
        $response->assertStatus(200);
        // Memastikan tidak ada kelas border-radius pada elemen form login
        $response->assertDontSee('rounded-');
        // Memastikan judul dan kolom input login admin muncul di halaman
        $response->assertSee('Masuk Admin Desa');
        // Memastikan kolom email admin ada di form login
        $response->assertSee('Email Admin');
    }

    // Memastikan halaman dashboard utama menampilkan ringkasan eksekutif, antrean prioritas, dan sidebar buka-tutup tanpa tabel besar
    public function test_admin_dashboard_renders_executive_overview_only(): void
    {
        // Membuat akun admin sementara agar dapat lolos proteksi autentikasi rute admin
        $admin = User::factory()->create();
        // Mengirim permintaan GET ke rute dashboard utama admin sebagai admin terautentikasi
        $response = $this->actingAs($admin)->get('/admin');

        // Memastikan halaman dashboard dapat diakses dengan status 200
        $response->assertStatus(200);
        // Memastikan tidak ada kelas border-radius pada sidebar maupun kartu ringkasan
        $response->assertDontSee('rounded-');
        // Memastikan tombol buka-tutup sidebar berada di dalam sidebar dan sidebar bersifat sticky
        $response->assertSee('id="admin-sidebar-toggle"', false);
        // Memastikan sidebar memakai kelas sticky dan tinggi penuh agar tidak ikut tergulir saat konten di-scroll
        $response->assertSee('lg:sticky lg:top-0', false);
        // Memastikan sidebar memakai kelas h-screen
        $response->assertSee('h-screen', false);
        // Memastikan logo resmi desa tampil di sidebar dan favicon admin
        $response->assertSee('images/icon.jpeg');
        // Memastikan bagian antrean prioritas dan distribusi status tampil di dashboard utama
        $response->assertSee('Perlu Tindak Lanjut Segera');
        // Memastikan link menu halaman laporan dan booking terpisah ada di halaman
        $response->assertSee('/admin/laporan');
        // Memastikan link menu halaman booking tersedia
        $response->assertSee('/admin/booking');
    }

    // Memastikan halaman laporan pengaduan terpisah memiliki search, filter, paginasi, dan CTA ubah status
    public function test_admin_reports_page_renders_table_and_controls(): void
    {
        // Membuat akun admin sementara untuk mengakses halaman laporan terproteksi
        $admin = User::factory()->create();
        // Mengirim permintaan GET ke rute halaman laporan pengaduan
        $response = $this->actingAs($admin)->get('/admin/laporan');

        // Memastikan halaman laporan merespons status 200
        $response->assertStatus(200);
        // Memastikan tidak ada border-radius di halaman laporan
        $response->assertDontSee('rounded-');
        // Memastikan judul dan tabel laporan pengaduan tampil
        $response->assertSee('Daftar Laporan Pengaduan Masyarakat');
        // Memastikan kontrol search, filter status, paginasi, dan dropdown CTA status tersedia
        $response->assertSee('data-table-search', false);
        // Memastikan filter status tersedia
        $response->assertSee('data-table-filter="status"', false);
        // Memastikan kontrol paginasi tersedia
        $response->assertSee('data-page-prev', false);
        // Memastikan dropdown pengubah status laporan tersedia
        $response->assertSee('data-status-select', false);
    }

    // Memastikan halaman booking fasilitas terpisah memiliki search, filter tempat & status, paginasi, dan CTA Setujui/Tolak
    public function test_admin_bookings_page_renders_table_and_controls(): void
    {
        // Membuat akun admin sementara untuk mengakses halaman booking terproteksi
        $admin = User::factory()->create();
        // Mengirim permintaan GET ke rute halaman booking lapangan dan aula
        $response = $this->actingAs($admin)->get('/admin/booking');

        // Memastikan halaman booking merespons status 200
        $response->assertStatus(200);
        // Memastikan tidak ada border-radius di halaman booking
        $response->assertDontSee('rounded-');
        // Memastikan judul dan tabel daftar pengajuan booking tampil
        $response->assertSee('Daftar Pengajuan &amp; Jadwal Booking', false);
        // Memastikan kontrol search, filter tempat, filter status, paginasi, dan CTA Setujui/Tolak tersedia
        $response->assertSee('data-table-search', false);
        // Memastikan filter tempat tersedia
        $response->assertSee('data-table-filter="venue"', false);
        // Memastikan filter status tersedia
        $response->assertSee('data-table-filter="status"', false);
        // Memastikan kontrol paginasi tersedia
        $response->assertSee('data-page-prev', false);
        // Memastikan tombol CTA Setujui tersedia
        $response->assertSee('data-status-action="Disetujui"', false);
        // Memastikan tombol CTA Tolak tersedia
        $response->assertSee('data-status-action="Ditolak"', false);
    }
}
