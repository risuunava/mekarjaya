<?php

// Mendefinisikan namespace controller agar autoload PSR-4 Laravel mengenali kelas ini
namespace App\Http\Controllers;

// Mengimpor tipe View agar return type method halaman terdefinisi dengan jelas
use Illuminate\View\View;

// Controller sementara untuk menyajikan tampilan UI Tahap 2 menggunakan data dummy
class PageController extends Controller
{
    // Menampilkan halaman beranda publik dengan statistik, layanan, kegiatan, dan cuplikan UMKM dummy
    public function home(): View
    {
        // Daftar angka statistik utama desa beserta nama ikon Feather masing-masing
        $stats = [
            // Jumlah penduduk desa sebagai gambaran cakupan pelayanan warga
            ['value' => '4.850+', 'label' => 'Jiwa Penduduk Desa', 'note' => 'Data dummy profil awal', 'icon' => 'users'],
            // Jumlah satuan lingkungan aktif untuk koordinasi RT dan RW
            ['value' => '12 / 4', 'label' => 'RT & RW Aktif', 'note' => 'Tersebar di seluruh dusun', 'icon' => 'map-pin'],
            // Jumlah pelaku usaha perempuan lokal yang terdata untuk program promosi desa
            ['value' => '28', 'label' => 'UMKM Wanita Terdaftar', 'note' => 'Kuliner, kerajinan, & batik', 'icon' => 'shopping-bag'],
            // Jumlah sarana umum desa yang dapat dipinjam secara online tanpa bentrok
            ['value' => '2', 'label' => 'Fasilitas Umum Desa', 'note' => 'Lapangan & Aula Desa', 'icon' => 'calendar'],
        ];

        // Daftar empat layanan inti sesuai cakupan PRD agar warga tahu apa saja yang bisa diakses
        $services = [
            // Kartu layanan pertama untuk informasi resmi desa, PKK, dan jadwal Posyandu
            [
                // Nama ikon Feather untuk layanan informasi desa
                'icon' => 'file-text',
                // Tag kategori singkat di bagian atas kartu
                'tag' => 'Informasi Desa',
                // Judul layanan yang tampil menonjol pada kartu
                'title' => 'Profil Desa, PKK & Posyandu',
                // Penjelasan singkat manfaat fitur bagi warga
                'description' => 'Akses profil Desa Mekarjaya, program kerja PKK, serta jadwal rutin pelayanan Posyandu balita dan lansia.',
                // Tautan jangkar sementara di beranda sebelum halaman khusus dibuat pada Tahap 4
                'href' => '#pkk-posyandu',
                // Teks tombol ajakan di bagian bawah kartu
                'cta' => 'Lihat Informasi',
            ],
            // Kartu layanan kedua untuk mengirim aspirasi atau keluhan warga tanpa login
            [
                // Nama ikon Feather untuk layanan pengaduan masyarakat
                'icon' => 'message-square',
                // Tag kategori singkat di bagian atas kartu
                'tag' => 'Tanpa Login',
                // Judul layanan pengaduan warga
                'title' => 'Pengaduan Masyarakat',
                // Penjelasan singkat alur kirim aduan warga
                'description' => 'Sampaikan laporan infrastruktur, kebersihan, atau layanan desa dengan identitas valid dan pantauan status admin.',
                // Tautan jangkar sementara sebelum form pengaduan dibuat pada Tahap 5
                'href' => '#layanan',
                // Teks tombol kartu yang menjelaskan tahap pengembangan berikutnya
                'cta' => 'Siap di Tahap 5',
            ],
            // Kartu layanan ketiga untuk memesan lapangan atau aula desa
            [
                // Nama ikon Feather untuk layanan booking fasilitas umum
                'icon' => 'calendar',
                // Tag kategori singkat di bagian atas kartu
                'tag' => 'Anti Bentrok',
                // Judul layanan booking sarana desa
                'title' => 'Booking Lapangan & Aula',
                // Penjelasan singkat cara pengajuan jadwal fasilitas umum
                'description' => 'Ajukan penggunaan lapangan olahraga atau aula balai desa secara online dengan pengecekan jadwal anti-bentrok.',
                // Tautan jangkar sementara sebelum form booking dibuat pada Tahap 6
                'href' => '#layanan',
                // Teks tombol kartu yang menjelaskan tahap pengembangan berikutnya
                'cta' => 'Siap di Tahap 6',
            ],
            // Kartu layanan keempat untuk pendaftaran dan katalog UMKM Wanita
            [
                // Nama ikon Feather untuk layanan UMKM Wanita
                'icon' => 'shopping-bag',
                // Tag kategori singkat di bagian atas kartu
                'tag' => 'Ekonomi Lokal',
                // Judul layanan UMKM Wanita Mekarjaya
                'title' => 'UMKM Wanita Mekarjaya',
                // Penjelasan singkat pendaftaran usaha dan katalog pesan via WhatsApp
                'description' => 'Promosikan usaha warga, lihat ulasan produk, dan hubungi langsung penjual melalui WhatsApp tanpa perantara.',
                // Tautan jangkar menuju cuplikan katalog produk UMKM di beranda
                'href' => '#umkm',
                // Teks tombol ajakan melihat katalog produk
                'cta' => 'Lihat Katalog',
            ],
        ];

        // Daftar program unggulan PKK dan Posyandu untuk bagian informasi masyarakat
        $communityPrograms = [
            // Kartu informasi program Pemberdayaan dan Kesejahteraan Keluarga
            [
                // Nama ikon Feather untuk program pemberdayaan keluarga
                'icon' => 'users',
                // Label kelompok lembaga desa
                'badge' => 'PKK Desa Mekarjaya',
                // Judul program utama PKK
                'title' => 'Pemberdayaan Keluarga & Ketahanan Pangan',
                // Ringkasan agenda kegiatan PKK untuk warga
                'summary' => 'Pendampingan rumah tangga sehat, pengelolaan kebun gizi pekarangan, dan pelatihan keterampilan usaha bagi ibu-ibu desa.',
                // Jadwal rutin kegiatan PKK dalam format teks yang bersih tanpa tanda pisah panjang
                'schedule' => 'Pertemuan rutin tiap minggu kedua pukul 09.00 WIB di Aula Desa',
            ],
            // Kartu informasi layanan kesehatan ibu, anak, dan lansia
            [
                // Nama ikon Feather untuk layanan kesehatan Posyandu
                'icon' => 'heart',
                // Label kelompok layanan kesehatan desa
                'badge' => 'Posyandu Melati & Mawar',
                // Judul layanan Posyandu
                'title' => 'Pemeriksaan Balita, Ibu Hamil & Lansia',
                // Ringkasan kegiatan rutin Posyandu
                'summary' => 'Penimbangan bulanan, imunisasi dasar, pemberian makanan tambahan, serta pemeriksaan tekanan darah untuk warga lanjut usia.',
                // Jadwal rutin pelayanan Posyandu tiap bulan memakai keterangan waktu yang rapi
                'schedule' => 'Setiap tanggal 10 dan 20 pukul 08.00 s.d. 11.30 WIB di Balai Dusun',
            ],
        ];

        // Daftar tiga kegiatan desa terbaru yang disesuaikan dengan foto sementara di public/images/berita-dummy
        $activities = [
            // Kegiatan pertama sesuai foto penyaluran insentif guru PAUD tanggal 1 Desember 2026
            [
                // Kategori kegiatan untuk label kartu
                'category' => 'Pendidikan & Desa',
                // Tanggal pelaksanaan sesuai stempel waktu pada foto kegiatan
                'date' => '01 Desember 2026',
                // Judul berita penyaluran insentif guru PAUD
                'title' => 'Penyaluran Insentif Guru PAUD Desa Mekarjaya',
                // Deskripsi singkat isi kegiatan sesuai dokumentasi foto
                'excerpt' => 'Pemerintah Desa Mekarjaya menyerahkan insentif bagi para guru PAUD di kantor desa sebagai bentuk dukungan pendidikan usia dini.',
                // Path foto di public/images/berita-dummy dengan encoding URL agar spasi aman di server
                'image' => 'images/berita-dummy/' . rawurlencode('penerimaan insentif guru paud.jpeg'),
            ],
            // Kegiatan kedua sesuai foto peringatan 17 Agustus 2026 di Kecamatan Gantar
            [
                // Kategori kegiatan peringatan hari besar nasional
                'category' => 'Kecamatan Gantar',
                // Tanggal pelaksanaan kegiatan sesuai nama file foto
                'date' => '17 Agustus 2026',
                // Judul kegiatan perayaan kemerdekaan tingkat kecamatan
                'title' => 'Peringatan HUT RI & Raih Juara 1 Tingkat Kecamatan Gantar',
                // Deskripsi singkat dokumentasi kebersamaan perangkat desa dan warga
                'excerpt' => 'Jajaran pemerintah Desa Mekarjaya bersama unsur kecamatan dan kader setempat merayakan HUT Kemerdekaan RI di Kecamatan Gantar.',
                // Path foto kedua di public/images/berita-dummy dengan encoding URL aman
                'image' => 'images/berita-dummy/' . rawurlencode('17 Agustus 2026, kecamatan gantar.jpeg'),
            ],
            // Kegiatan ketiga memakai foto kantor desa yang sudah tersedia di public/images
            [
                // Kategori kegiatan pemerintahan desa
                'category' => 'Pemerintahan Desa',
                // Tanggal pelaksanaan kegiatan musyawarah dummy
                'date' => '28 November 2026',
                // Judul berita kegiatan musyawarah desa
                'title' => 'Musyawarah Rencana Kerja Pembangunan Desa Tahun 2027',
                // Deskripsi singkat hasil musyawarah perencanaan desa
                'excerpt' => 'Perwakilan RT/RW, tokoh masyarakat, dan pengurus PKK menyusun prioritas perbaikan saluran air dan fasilitas warga.',
                // Path gambar kantor desa yang sudah tersedia di folder public/images
                'image' => 'images/hero.jpeg',
            ],
        ];

        // Daftar tiga contoh produk UMKM Wanita untuk pratinjau katalog di halaman depan
        $products = [
            // Produk dummy pertama berupa makanan ringan olahan warga
            [
                // Nama produk UMKM yang tampil di kartu dan pesan WhatsApp
                'name' => 'Keripik Singkong Balado Renyah',
                // Nama usaha pemilik produk
                'umkm' => 'Dapur Ibu Sari',
                // Harga jual produk dalam format Rupiah
                'price' => 'Rp15.000',
                // Nilai rating rata-rata dummy skala 1 sampai 5
                'rating' => '4.9',
                // Jumlah ulasan dummy produk
                'reviews' => 24,
                // Nomor WhatsApp tujuan pemesanan dummy sesuai aturan prototipe PRD
                'wa' => '6281200000001',
            ],
            // Produk dummy kedua berupa sambal kemasan rumahan
            [
                // Nama produk UMKM kedua
                'name' => 'Sambal Terasi Rumahan Botol 200g',
                // Nama usaha pemilik produk kedua
                'umkm' => 'Warung Mbak Yanti',
                // Harga produk kedua
                'price' => 'Rp22.000',
                // Nilai rating rata-rata dummy
                'rating' => '4.8',
                // Jumlah ulasan dummy
                'reviews' => 17,
                // Nomor WhatsApp dummy untuk tautan pesan produk
                'wa' => '6281200000002',
            ],
            // Produk dummy ketiga berupa kerajinan anyaman atau batik lokal
            [
                // Nama produk UMKM ketiga
                'name' => 'Tas Anyaman Pandan Motif Mekar',
                // Nama usaha pemilik produk ketiga
                'umkm' => 'Karya Perempuan Mekar',
                // Harga produk ketiga
                'price' => 'Rp65.000',
                // Nilai rating rata-rata dummy
                'rating' => '5.0',
                // Jumlah ulasan dummy
                'reviews' => 11,
                // Nomor WhatsApp dummy untuk tautan pesan produk
                'wa' => '6281200000003',
            ],
        ];

        // Mengirim seluruh data dummy ke view beranda agar dirender rapi dengan Blade
        return view('home', compact('stats', 'services', 'communityPrograms', 'activities', 'products'));
    }

    // Menampilkan halaman login khusus admin desa (tahap 2 baru tampilan saja)
    public function login(): View
    {
        // Merender template form login admin tanpa proses autentikasi dulu
        return view('auth.login');
    }

    // Menampilkan halaman dashboard utama admin berisi ringkasan eksekutif, antrean prioritas, dan distribusi status
    public function adminDashboard(): View
    {
        // Mengambil daftar laporan pengaduan dummy sebagai sumber hitungan ringkasan
        $reports = collect($this->dummyReportsData());
        // Mengambil daftar pengajuan booking dummy sebagai sumber hitungan ringkasan
        $bookings = collect($this->dummyBookingsData());

        // Menghitung angka ringkasan utama untuk empat kartu di dashboard admin
        $summaryCards = [
            // Kartu ringkasan jumlah pengaduan berstatus baru beserta tautan ke halaman laporan
            [
                // Nama ikon Feather kartu pengaduan
                'icon' => 'message-square',
                // Judul kartu laporan baru
                'title' => 'Laporan Baru',
                // Menghitung jumlah laporan berstatus Baru dari data dummy
                'value' => $reports->where('status', 'Baru')->count(),
                // Keterangan singkat di bawah angka
                'subtitle' => 'Perlu tindak lanjut perangkat desa',
                // Tautan langsung ke halaman tabel laporan
                'href' => route('admin.reports'),
                // Teks tautan di bagian bawah kartu
                'cta' => 'Buka Halaman Laporan',
            ],
            // Kartu ringkasan jumlah pengajuan booking berstatus menunggu beserta tautan ke halaman booking
            [
                // Nama ikon Feather kartu booking
                'icon' => 'calendar',
                // Judul kartu booking menunggu
                'title' => 'Booking Menunggu',
                // Menghitung jumlah booking berstatus Menunggu dari data dummy
                'value' => $bookings->where('status', 'Menunggu')->count(),
                // Keterangan fasilitas desa
                'subtitle' => 'Lapangan & Aula Desa',
                // Tautan langsung ke halaman tabel booking
                'href' => route('admin.bookings'),
                // Teks tautan di bagian bawah kartu
                'cta' => 'Buka Halaman Booking',
            ],
            // Kartu ringkasan jumlah pendaftar UMKM Wanita dummy
            [
                // Nama ikon Feather kartu pengguna UMKM
                'icon' => 'users',
                // Judul kartu pendaftar UMKM
                'title' => 'Pendaftar UMKM',
                // Angka contoh pendaftar menunggu verifikasi
                'value' => 3,
                // Keterangan tahap implementasi modul UMKM
                'subtitle' => 'Menunggu verifikasi (Tahap 7)',
                // Tautan jangkar menuju bagian ringkasan status dashboard
                'href' => route('admin.dashboard') . '#ringkasan-status',
                // Teks tautan kartu
                'cta' => 'Lihat Ringkasan',
            ],
            // Kartu ringkasan jumlah produk UMKM tayang dummy
            [
                // Nama ikon Feather kartu produk UMKM
                'icon' => 'shopping-bag',
                // Judul kartu produk tayang
                'title' => 'Produk UMKM Tayang',
                // Angka contoh produk aktif di katalog
                'value' => 18,
                // Keterangan jumlah pemilik UMKM aktif
                'subtitle' => 'Dari 12 UMKM aktif',
                // Tautan ke cuplikan katalog UMKM di beranda publik
                'href' => route('home') . '#umkm',
                // Teks tautan kartu
                'cta' => 'Lihat Katalog Publik',
            ],
        ];

        // Daftar antrean prioritas ringkas di dashboard utama agar admin tahu tugas mendesak tanpa tabel besar
        $priorityQueue = [
            // Item prioritas laporan baru paling awal
            [
                // Label jenis antrean
                'type' => 'Laporan Baru',
                // Isi ringkasan laporan pertama yang belum ditangani
                'title' => $reports->firstWhere('status', 'Baru')['detail'],
                // Nama pelapor dan tanggal masuk laporan
                'meta' => $reports->firstWhere('status', 'Baru')['name'] . ' (' . $reports->firstWhere('status', 'Baru')['date'] . ')',
                // Tautan menuju halaman khusus laporan pengaduan
                'href' => route('admin.reports'),
                // Teks tombol aksi pintas
                'actionLabel' => 'Kelola Laporan',
            ],
            // Item prioritas pengajuan booking menunggu paling awal
            [
                // Label jenis antrean booking
                'type' => 'Booking Menunggu',
                // Nama tempat dan keperluan acara pemohon pertama
                'title' => $bookings->firstWhere('status', 'Menunggu')['venue'] . ' untuk ' . $bookings->firstWhere('status', 'Menunggu')['purpose'],
                // Nama pemohon dan jadwal pengajuan
                'meta' => $bookings->firstWhere('status', 'Menunggu')['applicant'] . ' (' . $bookings->firstWhere('status', 'Menunggu')['schedule'] . ')',
                // Tautan menuju halaman khusus booking fasilitas
                'href' => route('admin.bookings'),
                // Teks tombol aksi pintas
                'actionLabel' => 'Kelola Booking',
            ],
            // Item prioritas laporan kedua yang masuk hari berikutnya
            [
                // Label jenis antrean laporan kedua
                'type' => 'Laporan Baru',
                // Isi ringkasan laporan baru kedua
                'title' => $reports->where('status', 'Baru')->values()->get(1)['detail'],
                // Nama pelapor dan tanggal masuk laporan kedua
                'meta' => $reports->where('status', 'Baru')->values()->get(1)['name'] . ' (' . $reports->where('status', 'Baru')->values()->get(1)['date'] . ')',
                // Tautan menuju halaman khusus laporan pengaduan
                'href' => route('admin.reports'),
                // Teks tombol aksi pintas
                'actionLabel' => 'Kelola Laporan',
            ],
        ];

        // Ringkasan distribusi status per layanan untuk panel statistik dashboard utama
        $statusBreakdown = [
            // Kelompok statistik status pengaduan warga
            [
                // Nama kelompok layanan laporan
                'group' => 'Laporan Pengaduan Warga',
                // Total seluruh laporan dummy
                'total' => $reports->count(),
                // Tautan menuju halaman laporan
                'href' => route('admin.reports'),
                // Rincian jumlah tiap status laporan
                'items' => [
                    // Jumlah laporan berstatus Baru
                    ['label' => 'Baru', 'count' => $reports->where('status', 'Baru')->count(), 'barClass' => 'bg-red-600'],
                    // Jumlah laporan berstatus Diproses
                    ['label' => 'Diproses', 'count' => $reports->where('status', 'Diproses')->count(), 'barClass' => 'bg-sky-600'],
                    // Jumlah laporan berstatus Selesai
                    ['label' => 'Selesai', 'count' => $reports->where('status', 'Selesai')->count(), 'barClass' => 'bg-emerald-600'],
                ],
            ],
            // Kelompok statistik status booking lapangan dan aula
            [
                // Nama kelompok layanan booking
                'group' => 'Booking Lapangan & Aula',
                // Total seluruh pengajuan booking dummy
                'total' => $bookings->count(),
                // Tautan menuju halaman booking
                'href' => route('admin.bookings'),
                // Rincian jumlah tiap status booking
                'items' => [
                    // Jumlah booking berstatus Menunggu
                    ['label' => 'Menunggu', 'count' => $bookings->where('status', 'Menunggu')->count(), 'barClass' => 'bg-amber-500'],
                    // Jumlah booking berstatus Disetujui
                    ['label' => 'Disetujui', 'count' => $bookings->where('status', 'Disetujui')->count(), 'barClass' => 'bg-emerald-600'],
                    // Jumlah booking berstatus Ditolak
                    ['label' => 'Ditolak', 'count' => $bookings->where('status', 'Ditolak')->count(), 'barClass' => 'bg-red-600'],
                ],
            ],
        ];

        // Mengirim data ringkasan dashboard utama ke view admin.dashboard
        return view('admin.dashboard', compact('summaryCards', 'priorityQueue', 'statusBreakdown'));
    }

    // Menampilkan halaman khusus tabel Laporan Pengaduan Warga lengkap dengan search, filter, paginasi, dan CTA ubah status
    public function adminReports(): View
    {
        // Mengambil seluruh data dummy laporan pengaduan masyarakat
        $reports = $this->dummyReportsData();
        // Menghitung ringkasan angka status khusus halaman laporan
        $reportSummary = [
            // Jumlah laporan berstatus Baru
            'baru' => collect($reports)->where('status', 'Baru')->count(),
            // Jumlah laporan berstatus Diproses
            'diproses' => collect($reports)->where('status', 'Diproses')->count(),
            // Jumlah laporan berstatus Selesai
            'selesai' => collect($reports)->where('status', 'Selesai')->count(),
        ];

        // Mengirim data laporan dan ringkasan status ke view admin.reports
        return view('admin.reports', compact('reports', 'reportSummary'));
    }

    // Menampilkan halaman khusus tabel Booking Lapangan & Aula lengkap dengan search, filter, paginasi, dan CTA Setujui/Tolak
    public function adminBookings(): View
    {
        // Mengambil seluruh data dummy pengajuan dan jadwal booking fasilitas
        $bookings = $this->dummyBookingsData();
        // Menghitung ringkasan angka status khusus halaman booking
        $bookingSummary = [
            // Jumlah pengajuan booking berstatus Menunggu
            'menunggu' => collect($bookings)->where('status', 'Menunggu')->count(),
            // Jumlah pengajuan booking berstatus Disetujui
            'disetujui' => collect($bookings)->where('status', 'Disetujui')->count(),
            // Jumlah pengajuan booking berstatus Ditolak
            'ditolak' => collect($bookings)->where('status', 'Ditolak')->count(),
        ];

        // Mengirim data booking dan ringkasan status ke view admin.bookings
        return view('admin.bookings', compact('bookings', 'bookingSummary'));
    }

    // Menyediakan kumpulan data dummy laporan pengaduan warga agar konsisten antara dashboard dan halaman laporan
    private function dummyReportsData(): array
    {
        // Mengembalikan 8 contoh laporan pengaduan warga lintas status Baru, Diproses, dan Selesai
        return [
            // Laporan pertama berstatus Baru
            [
                'id' => 1,
                'name' => 'Ahmad Supriadi',
                'address' => 'RT 03 / RW 01, Dusun Krajan',
                'wa' => '0812-1111-0001 (Dummy)',
                'detail' => 'Lampu penerangan jalan di RT 03 RW 01 mati sejak kemarin malam',
                'date' => '05 Des 2026',
                'status' => 'Baru',
            ],
            // Laporan kedua berstatus Baru
            [
                'id' => 2,
                'name' => 'Yusuf Pratama',
                'address' => 'RT 07 / RW 02, Blok Masjid',
                'wa' => '0812-1111-0002 (Dummy)',
                'detail' => 'Jalan paving di gang Masjid Al Ikhlas amblas setelah hujan deras',
                'date' => '04 Des 2026',
                'status' => 'Baru',
            ],
            // Laporan ketiga berstatus Baru
            [
                'id' => 3,
                'name' => 'Sri Rahayu',
                'address' => 'RT 05 / RW 02, Dusun Tengah',
                'wa' => '0812-1111-0003 (Dummy)',
                'detail' => 'Pipa air bersih warga bocor di dekat perempatan Posyandu Mawar',
                'date' => '04 Des 2026',
                'status' => 'Baru',
            ],
            // Laporan keempat berstatus Diproses
            [
                'id' => 4,
                'name' => 'Dedi Kurniawan',
                'address' => 'RT 04 / RW 01, Dusun Krajan',
                'wa' => '0812-1111-0004 (Dummy)',
                'detail' => 'Saluran drainase tersumbat lumpur di depan SDN Mekarjaya',
                'date' => '02 Des 2026',
                'status' => 'Diproses',
            ],
            // Laporan kelima berstatus Diproses
            [
                'id' => 5,
                'name' => 'Bambang Hermanto',
                'address' => 'RT 09 / RW 03, Dusun Timur',
                'wa' => '0812-1111-0005 (Dummy)',
                'detail' => 'Dahan pohon besar di pinggir jalan desa rawan patah saat angin kencang',
                'date' => '01 Des 2026',
                'status' => 'Diproses',
            ],
            // Laporan keenam berstatus Selesai
            [
                'id' => 6,
                'name' => 'Nurhayati',
                'address' => 'RT 02 / RW 01, Simpang Pasar',
                'wa' => '0812-1111-0006 (Dummy)',
                'detail' => 'Pengangkutan tumpukan sampah di simpang Pasar Desa RT 02',
                'date' => '29 Nov 2026',
                'status' => 'Selesai',
            ],
            // Laporan ketujuh berstatus Selesai
            [
                'id' => 7,
                'name' => 'Mulyono',
                'address' => 'RT 11 / RW 04, Dusun Barat',
                'wa' => '0812-1111-0007 (Dummy)',
                'detail' => 'Perbaikan papan penunjuk jalan dusun yang miring',
                'date' => '27 Nov 2026',
                'status' => 'Selesai',
            ],
            // Laporan kedelapan berstatus Selesai
            [
                'id' => 8,
                'name' => 'Kartini',
                'address' => 'RT 06 / RW 02, Dusun Tengah',
                'wa' => '0812-1111-0008 (Dummy)',
                'detail' => 'Pembersihan rumput liar di area sekitar TPS Dusun Tengah',
                'date' => '25 Nov 2026',
                'status' => 'Selesai',
            ],
        ];
    }

    // Menyediakan kumpulan data dummy pengajuan dan jadwal booking lapangan serta aula desa
    private function dummyBookingsData(): array
    {
        // Mengembalikan 8 contoh pengajuan booking lintas tempat dan status Menunggu, Disetujui, serta Ditolak
        return [
            // Pengajuan booking pertama berstatus Menunggu di Aula
            [
                'id' => 1,
                'venue' => 'Aula Balai Desa',
                'schedule' => 'Minggu, 08 Des 2026 (09.00 s.d. 12.00)',
                'applicant' => 'Siti Aminah',
                'wa' => '0813-2222-0001 (Dummy)',
                'purpose' => 'Rapat Karang Taruna Desa',
                'status' => 'Menunggu',
            ],
            // Pengajuan booking kedua berstatus Menunggu di Lapangan
            [
                'id' => 2,
                'venue' => 'Lapangan Desa',
                'schedule' => 'Rabu, 11 Des 2026 (15.30 s.d. 17.30)',
                'applicant' => 'Bagus Santoso',
                'wa' => '0813-2222-0002 (Dummy)',
                'purpose' => 'Latihan Sepak Bola Pemuda RW 02',
                'status' => 'Menunggu',
            ],
            // Pengajuan booking ketiga berstatus Menunggu di Aula
            [
                'id' => 3,
                'venue' => 'Aula Balai Desa',
                'schedule' => 'Sabtu, 14 Des 2026 (08.00 s.d. 12.00)',
                'applicant' => 'Kelompok Tani Subur',
                'wa' => '0813-2222-0003 (Dummy)',
                'purpose' => 'Penyuluhan Pupuk Organik Warga',
                'status' => 'Menunggu',
            ],
            // Jadwal booking keempat berstatus Disetujui di Lapangan
            [
                'id' => 4,
                'venue' => 'Lapangan Desa',
                'schedule' => 'Sabtu, 07 Des 2026 (15.00 s.d. 17.30)',
                'applicant' => 'Hendra Wijaya',
                'wa' => '0813-2222-0004 (Dummy)',
                'purpose' => 'Turnamen Bola Voli Antar RW',
                'status' => 'Disetujui',
            ],
            // Jadwal booking kelima berstatus Disetujui di Aula
            [
                'id' => 5,
                'venue' => 'Aula Balai Desa',
                'schedule' => 'Selasa, 10 Des 2026 (08.00 s.d. 11.30)',
                'applicant' => 'Kader Posyandu Melati',
                'wa' => '0813-2222-0005 (Dummy)',
                'purpose' => 'Pelayanan Posyandu Balita & Lansia',
                'status' => 'Disetujui',
            ],
            // Jadwal booking keenam berstatus Disetujui di Aula
            [
                'id' => 6,
                'venue' => 'Aula Balai Desa',
                'schedule' => 'Kamis, 12 Des 2026 (13.00 s.d. 16.00)',
                'applicant' => 'Pengurus PKK Desa',
                'wa' => '0813-2222-0006 (Dummy)',
                'purpose' => 'Pelatihan Kemasan Produk UMKM Wanita',
                'status' => 'Disetujui',
            ],
            // Jadwal booking ketujuh berstatus Disetujui di Lapangan
            [
                'id' => 7,
                'venue' => 'Lapangan Desa',
                'schedule' => 'Minggu, 15 Des 2026 (15.00 s.d. 17.30)',
                'applicant' => 'Persatuan Pemuda RT 04',
                'wa' => '0813-2222-0007 (Dummy)',
                'purpose' => 'Pertandingan Persahabatan Sepak Bola',
                'status' => 'Disetujui',
            ],
            // Pengajuan booking kedelapan berstatus Ditolak di Lapangan
            [
                'id' => 8,
                'venue' => 'Lapangan Desa',
                'schedule' => 'Minggu, 15 Des 2026 (07.00 s.d. 10.00)',
                'applicant' => 'Komunitas Senam Pagi',
                'wa' => '0813-2222-0008 (Dummy)',
                'purpose' => 'Senam Bersama (Bentrok Kerja Bakti Desa)',
                'status' => 'Ditolak',
            ],
        ];
    }
}
