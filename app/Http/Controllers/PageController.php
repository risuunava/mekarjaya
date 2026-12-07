<?php

// Mendefinisikan namespace controller agar autoload PSR-4 Laravel mengenali kelas ini
namespace App\Http\Controllers;

// Mengimpor model Booking untuk menampilkan statistik dan antrean booking nyata di dashboard
use App\Models\Booking;
// Mengimpor model Complaint untuk menampilkan statistik dan antrean laporan nyata di dashboard
use App\Models\Complaint;
// Mengimpor model Page untuk membaca konten dinamis halaman desa, PKK, dan Posyandu
use App\Models\Page;
// Mengimpor facade Schema untuk memeriksa kesiapan tabel pages secara aman
use Illuminate\Support\Facades\Schema;
// Mengimpor facade Storage untuk menyajikan berkas gambar lokal cadangan
use Illuminate\Support\Facades\Storage;
// Mengimpor helper Str untuk membatasi ringkasan teks konten di beranda
use Illuminate\Support\Str;
// Mengimpor tipe View untuk menampilkan template Blade halaman web
use Illuminate\View\View;
// Mengimpor StreamedResponse untuk tipe pengembalian berkas media publik
use Symfony\Component\HttpFoundation\StreamedResponse;

// Controller utama untuk halaman publik dan panel ringkasan admin Desa Mekarjaya
class PageController extends Controller
{
    // Menampilkan halaman beranda publik dengan statistik, layanan, info PKK/Posyandu, kegiatan, dan UMKM
    public function home(): View
    {
        // Mengambil konten halaman desa, PKK, dan Posyandu dari database apabila tabel sudah tersedia
        $storedPages = Schema::hasTable('pages')
            // Mengambil baris berdasarkan tiga slug utama agar tidak berulang kueri
            ? Page::whereIn('slug', ['desa', 'pkk', 'posyandu'])->get()->keyBy('slug')
            // Menyediakan koleksi kosong apabila tabel belum dimigrasi
            : collect();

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
                // Mengarahkan warga langsung ke halaman publik profil desa
                'href' => route('pages.desa'),
                // Teks tombol ajakan di bagian bawah kartu
                'cta' => 'Lihat Profil Desa',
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
                // Mengarahkan warga langsung ke form pengaduan masyarakat tanpa login
                'href' => route('complaints.create'),
                // Teks tombol ajakan mengisi form pengaduan
                'cta' => 'Kirim Pengaduan',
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
                // Mengarahkan warga langsung ke formulir booking fasilitas desa
                'href' => route('bookings.create'),
                // Teks tombol ajakan mengisi form booking
                'cta' => 'Ajukan Booking',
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

        // Mengambil baris halaman PKK dari database jika sudah tersedia
        $pkkPage = $storedPages->get('pkk');
        // Mengambil baris halaman Posyandu dari database jika sudah tersedia
        $posyanduPage = $storedPages->get('posyandu');

        // Daftar program unggulan PKK dan Posyandu yang terhubung dengan isi database halaman masing-masing
        $communityPrograms = [
            // Kartu informasi program Pemberdayaan dan Kesejahteraan Keluarga
            [
                // Nama ikon Feather untuk program pemberdayaan keluarga
                'icon' => 'users',
                // Label kelompok lembaga desa
                'badge' => 'PKK Desa Mekarjaya',
                // Menggunakan judul dari database bila tersedia agar sinkron dengan suntingan admin
                'title' => $pkkPage?->judul ?? 'Pemberdayaan Keluarga & Ketahanan Pangan',
                // Mengambil ringkasan isi dari database atau teks cadangan bila kosong
                'summary' => $pkkPage ? Str::limit($pkkPage->isi, 180) : 'Pendampingan rumah tangga sehat, pengelolaan kebun gizi pekarangan, dan pelatihan keterampilan usaha bagi ibu-ibu desa.',
                // Jadwal rutin kegiatan PKK dalam format teks yang bersih
                'schedule' => 'Pertemuan rutin tiap minggu kedua pukul 09.00 WIB di Aula Desa',
                // Tautan menuju halaman publik lengkap PKK
                'href' => route('pages.pkk'),
            ],
            // Kartu informasi layanan kesehatan ibu, anak, dan lansia
            [
                // Nama ikon Feather untuk layanan kesehatan Posyandu
                'icon' => 'heart',
                // Label kelompok layanan kesehatan desa
                'badge' => 'Posyandu Melati & Mawar',
                // Menggunakan judul dari database bila tersedia agar sinkron dengan suntingan admin
                'title' => $posyanduPage?->judul ?? 'Pemeriksaan Balita, Ibu Hamil & Lansia',
                // Mengambil ringkasan isi dari database atau teks cadangan bila kosong
                'summary' => $posyanduPage ? Str::limit($posyanduPage->isi, 180) : 'Penimbangan bulanan, imunisasi dasar, pemberian makanan tambahan, serta pemeriksaan tekanan darah untuk warga lanjut usia.',
                // Jadwal rutin pelayanan Posyandu tiap bulan
                'schedule' => 'Setiap tanggal 10 dan 20 pukul 08.00 s.d. 11.30 WIB di Balai Dusun',
                // Tautan menuju halaman publik lengkap Posyandu
                'href' => route('pages.posyandu'),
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

        // Mengirim seluruh data ke view beranda agar dirender rapi dengan Blade
        return view('home', compact('stats', 'services', 'communityPrograms', 'activities', 'products'));
    }

    // Menampilkan halaman publik Profil & Informasi Desa
    public function showDesa(): View
    {
        // Memanggil helper bersama untuk merender konten slug desa
        return $this->renderPublicPage('desa');
    }

    // Menampilkan halaman publik Informasi PKK Desa
    public function showPkk(): View
    {
        // Memanggil helper bersama untuk merender konten slug pkk
        return $this->renderPublicPage('pkk');
    }

    // Menampilkan halaman publik Informasi dan Jadwal Posyandu
    public function showPosyandu(): View
    {
        // Memanggil helper bersama untuk merender konten slug posyandu
        return $this->renderPublicPage('posyandu');
    }

    // Menyajikan berkas gambar publik cadangan dari disk public tanpa bergantung symlink storage
    public function servePublicMedia(string $path): StreamedResponse
    {
        // Membersihkan karakter garis miring awal agar path konsisten
        $cleanPath = ltrim($path, '/');

        // Menolak path yang mengandung lompatan direktori atau berada di luar folder publik yang diizinkan
        if (str_contains($cleanPath, '..') || (! str_starts_with($cleanPath, 'pages/') && ! str_starts_with($cleanPath, 'products/'))) {
            // Mengembalikan respons 404 agar berkas selain aset halaman atau produk tidak dapat diakses
            abort(404);
        }

        // Memastikan berkas benar-benar ada di disk public lokal
        if (! Storage::disk('public')->exists($cleanPath)) {
            // Mengembalikan respons 404 apabila berkas belum ada atau sudah dihapus
            abort(404);
        }

        // Mengirim berkas gambar langsung ke browser dengan header Content-Type yang sesuai
        return Storage::disk('public')->response($cleanPath);
    }

    // Menampilkan halaman dashboard utama admin berisi ringkasan eksekutif, antrean prioritas, dan distribusi status
    public function adminDashboard(): View
    {
        // Memeriksa kesiapan tabel complaints agar dashboard tetap aman sebelum migrasi dijalankan
        $hasComplaintsTable = Schema::hasTable('complaints');
        // Menghitung jumlah pengaduan berstatus baru, diproses, dan selesai dari database
        $complaintCounts = [
            // Jumlah aduan baru menunggu tindak lanjut
            'baru' => $hasComplaintsTable ? Complaint::where('status', 'baru')->count() : 0,
            // Jumlah aduan sedang ditangani
            'diproses' => $hasComplaintsTable ? Complaint::where('status', 'diproses')->count() : 0,
            // Jumlah aduan selesai
            'selesai' => $hasComplaintsTable ? Complaint::where('status', 'selesai')->count() : 0,
        ];
        // Menghitung total seluruh pengaduan masuk di tabel complaints
        $totalComplaints = array_sum($complaintCounts);

        // Memeriksa kesiapan tabel bookings agar dashboard tetap aman sebelum migrasi dijalankan
        $hasBookingsTable = Schema::hasTable('bookings');
        // Menghitung jumlah booking per status dari database
        $bookingCounts = [
            // Jumlah booking menunggu persetujuan
            'menunggu' => $hasBookingsTable ? Booking::where('status', 'menunggu')->count() : 0,
            // Jumlah booking yang sudah disetujui
            'disetujui' => $hasBookingsTable ? Booking::where('status', 'disetujui')->count() : 0,
            // Jumlah booking yang ditolak
            'ditolak' => $hasBookingsTable ? Booking::where('status', 'ditolak')->count() : 0,
        ];
        // Menghitung total seluruh pengajuan booking di tabel bookings
        $totalBookings = array_sum($bookingCounts);

        // Menghitung angka ringkasan utama untuk empat kartu di dashboard admin
        $summaryCards = [
            // Kartu ringkasan jumlah pengaduan berstatus baru nyata dari database
            [
                // Nama ikon Feather kartu pengaduan
                'icon' => 'message-square',
                // Judul kartu laporan baru
                'title' => 'Laporan Baru',
                // Jumlah laporan berstatus baru dari tabel complaints
                'value' => $complaintCounts['baru'],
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
                // Jumlah booking berstatus menunggu dari tabel bookings
                'value' => $bookingCounts['menunggu'],
                // Keterangan fasilitas desa
                'subtitle' => 'Lapangan & Aula Desa',
                // Tautan langsung ke halaman tabel booking
                'href' => route('admin.bookings'),
                // Teks tautan di bagian bawah kartu
                'cta' => 'Buka Halaman Booking',
            ],
            // Kartu ringkasan jumlah halaman informasi desa, PKK, dan Posyandu yang dikelola admin
            [
                // Nama ikon Feather kartu konten halaman
                'icon' => 'file-text',
                // Judul kartu konten informasi
                'title' => 'Halaman Informasi',
                // Menghitung jumlah halaman publik aktif dari tabel pages bila sudah tersedia
                'value' => Schema::hasTable('pages') ? Page::count() : 3,
                // Keterangan tiga halaman informasi resmi desa
                'subtitle' => 'Profil Desa, PKK, & Posyandu',
                // Tautan langsung ke halaman kelola konten admin
                'href' => route('admin.pages.index'),
                // Teks tautan kartu menuju pengelolaan konten
                'cta' => 'Kelola Konten Halaman',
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

        // Menyiapkan antrean prioritas ringkas dari pengaduan terbaru yang nyata dan booking menunggu
        $priorityQueue = [];
        // Mengambil maksimal dua pengaduan baru terkini dari database bila tabel sudah ada
        if ($hasComplaintsTable) {
            // Mengambil dua pengaduan terbaru berstatus baru
            $latestComplaints = Complaint::where('status', 'baru')->latest()->take(2)->get();
            // Menambahkan setiap pengaduan baru ke daftar antrean prioritas dashboard
            foreach ($latestComplaints as $complaint) {
                // Memasukkan item prioritas pengaduan baru ke antrean
                $priorityQueue[] = [
                    // Label jenis antrean pengaduan
                    'type' => 'Laporan Baru',
                    // Ringkasan isi laporan pengaduan
                    'title' => Str::limit($complaint->isi, 90),
                    // Nama pelapor dan tanggal masuk laporan
                    'meta' => $complaint->nama . ' (' . $complaint->created_at?->translatedFormat('d M Y') . ')',
                    // Tautan menuju halaman khusus laporan pengaduan
                    'href' => route('admin.reports'),
                    // Teks tombol aksi pintas
                    'actionLabel' => 'Kelola Laporan',
                ];
            }
        }

        // Menambahkan satu pengajuan booking menunggu teratas dari database bila ada
        if ($hasBookingsTable) {
            // Mengambil satu pengajuan booking terbaru berstatus menunggu
            $firstPendingBooking = Booking::with('venue')->where('status', 'menunggu')->latest()->first();
            // Memastikan item booking menunggu tersedia sebelum ditambahkan ke antrean
            if ($firstPendingBooking) {
                // Memasukkan item prioritas pengajuan booking ke antrean
                $priorityQueue[] = [
                    // Label jenis antrean booking
                    'type' => 'Booking Menunggu',
                    // Nama tempat dan keperluan acara pemohon pertama
                    'title' => ($firstPendingBooking->venue?->nama ?? 'Fasilitas Desa') . ' untuk ' . Str::limit($firstPendingBooking->keperluan, 70),
                    // Nama pemohon dan jadwal pengajuan
                    'meta' => $firstPendingBooking->nama . ' (' . $firstPendingBooking->mulai?->translatedFormat('d M Y, H:i') . ')',
                    // Tautan menuju halaman khusus booking fasilitas
                    'href' => route('admin.bookings'),
                    // Teks tombol aksi pintas
                    'actionLabel' => 'Kelola Booking',
                ];
            }
        }

        // Ringkasan distribusi status per layanan untuk panel statistik dashboard utama
        $statusBreakdown = [
            // Kelompok statistik status pengaduan warga nyata dari database
            [
                // Nama kelompok layanan laporan
                'group' => 'Laporan Pengaduan Warga',
                // Total seluruh laporan masuk di tabel complaints
                'total' => $totalComplaints,
                // Tautan menuju halaman laporan
                'href' => route('admin.reports'),
                // Rincian jumlah tiap status laporan
                'items' => [
                    // Jumlah laporan berstatus baru
                    ['label' => 'Baru', 'count' => $complaintCounts['baru'], 'barClass' => 'bg-red-600'],
                    // Jumlah laporan berstatus diproses
                    ['label' => 'Diproses', 'count' => $complaintCounts['diproses'], 'barClass' => 'bg-sky-600'],
                    // Jumlah laporan berstatus selesai
                    ['label' => 'Selesai', 'count' => $complaintCounts['selesai'], 'barClass' => 'bg-emerald-600'],
                ],
            ],
            // Kelompok statistik status booking lapangan dan aula nyata dari database
            [
                // Nama kelompok layanan booking
                'group' => 'Booking Lapangan & Aula',
                // Total seluruh pengajuan booking di tabel bookings
                'total' => $totalBookings,
                // Tautan menuju halaman booking
                'href' => route('admin.bookings'),
                // Rincian jumlah tiap status booking
                'items' => [
                    // Jumlah booking berstatus menunggu
                    ['label' => 'Menunggu', 'count' => $bookingCounts['menunggu'], 'barClass' => 'bg-amber-500'],
                    // Jumlah booking berstatus disetujui
                    ['label' => 'Disetujui', 'count' => $bookingCounts['disetujui'], 'barClass' => 'bg-emerald-600'],
                    // Jumlah booking berstatus ditolak
                    ['label' => 'Ditolak', 'count' => $bookingCounts['ditolak'], 'barClass' => 'bg-red-600'],
                ],
            ],
        ];

        // Mengirim data ringkasan dashboard utama ke view admin.dashboard
        return view('admin.dashboard', compact('summaryCards', 'priorityQueue', 'statusBreakdown'));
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

    // Helper terpusat untuk merender halaman publik desa, pkk, dan posyandu tanpa duplikasi logika
    private function renderPublicPage(string $slug): View
    {
        // Mengambil data halaman dari tabel pages atau memunculkan 404 bila belum tersedia
        $page = Page::where('slug', $slug)->firstOrFail();

        // Daftar tab navigasi cepat antar tiga halaman informasi publik sesuai PRD
        $pageTabs = [
            // Tab menuju halaman Profil Desa
            ['slug' => 'desa', 'label' => 'Profil Desa', 'href' => route('pages.desa')],
            // Tab menuju halaman PKK
            ['slug' => 'pkk', 'label' => 'PKK Desa', 'href' => route('pages.pkk')],
            // Tab menuju halaman Posyandu
            ['slug' => 'posyandu', 'label' => 'Posyandu', 'href' => route('pages.posyandu')],
        ];

        // Mengambil daftar berita atau jadwal kegiatan per wilayah untuk halaman ini
        $items = \App\Models\ContentItem::where('page_slug', $slug)
            // Mengurutkan dari tanggal kegiatan terdekat atau terbaru
            ->orderByDesc('tanggal_kegiatan')
            // Mengurutkan berdasarkan ID terbaru jika tanggal sama atau kosong
            ->orderByDesc('id')
            // Mengeksekusi kueri ke database
            ->get();

        // Mengirim data halaman aktif, tab navigasi, dan daftar berita wilayah ke template pages.show
        return view('pages.show', compact('page', 'pageTabs', 'items'));
    }

    // Menyediakan kumpulan data dummy laporan pengaduan warga agar konsisten antara dashboard dan halaman laporan
    private function dummyReportsData(): array
    {
        // Mengembalikan 8 contoh laporan pengaduan warga lintas status Baru, Diproses, dan Selesai
        return [
            // Laporan pertama berstatus Baru
            [
                // ID unik laporan pertama
                'id' => 1,
                // Nama warga pelapor
                'name' => 'Ahmad Supriadi',
                // Alamat lengkap RT/RW pelapor
                'address' => 'RT 03 / RW 01, Dusun Krajan',
                // Nomor WhatsApp dummy pelapor
                'wa' => '0812-1111-0001 (Dummy)',
                // Isi aduan pelapor
                'detail' => 'Lampu penerangan jalan di RT 03 RW 01 mati sejak kemarin malam',
                // Tanggal masuk laporan
                'date' => '05 Des 2026',
                // Status awal Baru
                'status' => 'Baru',
            ],
            // Laporan kedua berstatus Baru
            [
                // ID unik laporan kedua
                'id' => 2,
                // Nama warga pelapor
                'name' => 'Yusuf Pratama',
                // Alamat RT/RW pelapor
                'address' => 'RT 07 / RW 02, Blok Masjid',
                // Nomor WhatsApp dummy pelapor
                'wa' => '0812-1111-0002 (Dummy)',
                // Isi aduan jalan amblas
                'detail' => 'Jalan paving di gang Masjid Al Ikhlas amblas setelah hujan deras',
                // Tanggal masuk laporan
                'date' => '04 Des 2026',
                // Status awal Baru
                'status' => 'Baru',
            ],
            // Laporan ketiga berstatus Baru
            [
                // ID unik laporan ketiga
                'id' => 3,
                // Nama warga pelapor
                'name' => 'Sri Rahayu',
                // Alamat RT/RW pelapor
                'address' => 'RT 05 / RW 02, Dusun Tengah',
                // Nomor WhatsApp dummy pelapor
                'wa' => '0812-1111-0003 (Dummy)',
                // Isi aduan kebocoran pipa air
                'detail' => 'Pipa air bersih warga bocor di dekat perempatan Posyandu Mawar',
                // Tanggal masuk laporan
                'date' => '04 Des 2026',
                // Status awal Baru
                'status' => 'Baru',
            ],
            // Laporan keempat berstatus Diproses
            [
                // ID unik laporan keempat
                'id' => 4,
                // Nama warga pelapor
                'name' => 'Dedi Kurniawan',
                // Alamat RT/RW pelapor
                'address' => 'RT 04 / RW 01, Dusun Krajan',
                // Nomor WhatsApp dummy pelapor
                'wa' => '0812-1111-0004 (Dummy)',
                // Isi aduan saluran drainase
                'detail' => 'Saluran drainase tersumbat lumpur di depan SDN Mekarjaya',
                // Tanggal masuk laporan
                'date' => '02 Des 2026',
                // Status sedang Diproses
                'status' => 'Diproses',
            ],
            // Laporan kelima berstatus Diproses
            [
                // ID unik laporan kelima
                'id' => 5,
                // Nama warga pelapor
                'name' => 'Bambang Hermanto',
                // Alamat RT/RW pelapor
                'address' => 'RT 09 / RW 03, Dusun Timur',
                // Nomor WhatsApp dummy pelapor
                'wa' => '0812-1111-0005 (Dummy)',
                // Isi aduan dahan pohon rawan patah
                'detail' => 'Dahan pohon besar di pinggir jalan desa rawan patah saat angin kencang',
                // Tanggal masuk laporan
                'date' => '01 Des 2026',
                // Status sedang Diproses
                'status' => 'Diproses',
            ],
            // Laporan keenam berstatus Selesai
            [
                // ID unik laporan keenam
                'id' => 6,
                // Nama warga pelapor
                'name' => 'Nurhayati',
                // Alamat RT/RW pelapor
                'address' => 'RT 02 / RW 01, Simpang Pasar',
                // Nomor WhatsApp dummy pelapor
                'wa' => '0812-1111-0006 (Dummy)',
                // Isi aduan tumpukan sampah
                'detail' => 'Pengangkutan tumpukan sampah di simpang Pasar Desa RT 02',
                // Tanggal masuk laporan
                'date' => '29 Nov 2026',
                // Status sudah Selesai
                'status' => 'Selesai',
            ],
            // Laporan ketujuh berstatus Selesai
            [
                // ID unik laporan ketujuh
                'id' => 7,
                // Nama warga pelapor
                'name' => 'Mulyono',
                // Alamat RT/RW pelapor
                'address' => 'RT 11 / RW 04, Dusun Barat',
                // Nomor WhatsApp dummy pelapor
                'wa' => '0812-1111-0007 (Dummy)',
                // Isi aduan papan penunjuk jalan
                'detail' => 'Perbaikan papan penunjuk jalan dusun yang miring',
                // Tanggal masuk laporan
                'date' => '27 Nov 2026',
                // Status sudah Selesai
                'status' => 'Selesai',
            ],
            // Laporan kedelapan berstatus Selesai
            [
                // ID unik laporan kedelapan
                'id' => 8,
                // Nama warga pelapor
                'name' => 'Kartini',
                // Alamat RT/RW pelapor
                'address' => 'RT 06 / RW 02, Dusun Tengah',
                // Nomor WhatsApp dummy pelapor
                'wa' => '0812-1111-0008 (Dummy)',
                // Isi aduan pembersihan area TPS
                'detail' => 'Pembersihan rumput liar di area sekitar TPS Dusun Tengah',
                // Tanggal masuk laporan
                'date' => '25 Nov 2026',
                // Status sudah Selesai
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
                // ID unik booking pertama
                'id' => 1,
                // Nama tempat fasilitas
                'venue' => 'Aula Balai Desa',
                // Jadwal pemakaian fasilitas
                'schedule' => 'Minggu, 08 Des 2026 (09.00 s.d. 12.00)',
                // Nama warga pemohon
                'applicant' => 'Siti Aminah',
                // Nomor WhatsApp dummy pemohon
                'wa' => '0813-2222-0001 (Dummy)',
                // Keperluan acara peminjaman
                'purpose' => 'Rapat Karang Taruna Desa',
                // Status menunggu konfirmasi
                'status' => 'Menunggu',
            ],
            // Pengajuan booking kedua berstatus Menunggu di Lapangan
            [
                // ID unik booking kedua
                'id' => 2,
                // Nama tempat fasilitas
                'venue' => 'Lapangan Desa',
                // Jadwal pemakaian fasilitas
                'schedule' => 'Rabu, 11 Des 2026 (15.30 s.d. 17.30)',
                // Nama warga pemohon
                'applicant' => 'Bagus Santoso',
                // Nomor WhatsApp dummy pemohon
                'wa' => '0813-2222-0002 (Dummy)',
                // Keperluan latihan olahraga
                'purpose' => 'Latihan Sepak Bola Pemuda RW 02',
                // Status menunggu konfirmasi
                'status' => 'Menunggu',
            ],
            // Pengajuan booking ketiga berstatus Menunggu di Aula
            [
                // ID unik booking ketiga
                'id' => 3,
                // Nama tempat fasilitas
                'venue' => 'Aula Balai Desa',
                // Jadwal pemakaian fasilitas
                'schedule' => 'Sabtu, 14 Des 2026 (08.00 s.d. 12.00)',
                // Nama lembaga pemohon
                'applicant' => 'Kelompok Tani Subur',
                // Nomor WhatsApp dummy pemohon
                'wa' => '0813-2222-0003 (Dummy)',
                // Keperluan kegiatan penyuluhan
                'purpose' => 'Penyuluhan Pupuk Organik Warga',
                // Status menunggu konfirmasi
                'status' => 'Menunggu',
            ],
            // Jadwal booking keempat berstatus Disetujui di Lapangan
            [
                // ID unik booking keempat
                'id' => 4,
                // Nama tempat fasilitas
                'venue' => 'Lapangan Desa',
                // Jadwal pemakaian fasilitas
                'schedule' => 'Sabtu, 07 Des 2026 (15.00 s.d. 17.30)',
                // Nama panitia pemohon
                'applicant' => 'Hendra Wijaya',
                // Nomor WhatsApp dummy pemohon
                'wa' => '0813-2222-0004 (Dummy)',
                // Keperluan turnamen olahraga
                'purpose' => 'Turnamen Bola Voli Antar RW',
                // Status sudah disetujui
                'status' => 'Disetujui',
            ],
            // Jadwal booking kelima berstatus Disetujui di Aula
            [
                // ID unik booking kelima
                'id' => 5,
                // Nama tempat fasilitas
                'venue' => 'Aula Balai Desa',
                // Jadwal pemakaian fasilitas
                'schedule' => 'Selasa, 10 Des 2026 (08.00 s.d. 11.30)',
                // Nama kader pemohon
                'applicant' => 'Kader Posyandu Melati',
                // Nomor WhatsApp dummy pemohon
                'wa' => '0813-2222-0005 (Dummy)',
                // Keperluan pelayanan Posyandu
                'purpose' => 'Pelayanan Posyandu Balita & Lansia',
                // Status sudah disetujui
                'status' => 'Disetujui',
            ],
            // Jadwal booking keenam berstatus Disetujui di Aula
            [
                // ID unik booking keenam
                'id' => 6,
                // Nama tempat fasilitas
                'venue' => 'Aula Balai Desa',
                // Jadwal pemakaian fasilitas
                'schedule' => 'Kamis, 12 Des 2026 (13.00 s.d. 16.00)',
                // Nama pengurus pemohon
                'applicant' => 'Pengurus PKK Desa',
                // Nomor WhatsApp dummy pemohon
                'wa' => '0813-2222-0006 (Dummy)',
                // Keperluan pelatihan UMKM
                'purpose' => 'Pelatihan Kemasan Produk UMKM Wanita',
                // Status sudah disetujui
                'status' => 'Disetujui',
            ],
            // Jadwal booking ketujuh berstatus Disetujui di Lapangan
            [
                // ID unik booking ketujuh
                'id' => 7,
                // Nama tempat fasilitas
                'venue' => 'Lapangan Desa',
                // Jadwal pemakaian fasilitas
                'schedule' => 'Minggu, 15 Des 2026 (15.00 s.d. 17.30)',
                // Nama komunitas pemohon
                'applicant' => 'Persatuan Pemuda RT 04',
                // Nomor WhatsApp dummy pemohon
                'wa' => '0813-2222-0007 (Dummy)',
                // Keperluan pertandingan sepak bola
                'purpose' => 'Pertandingan Persahabatan Sepak Bola',
                // Status sudah disetujui
                'status' => 'Disetujui',
            ],
            // Pengajuan booking kedelapan berstatus Ditolak di Lapangan
            [
                // ID unik booking kedelapan
                'id' => 8,
                // Nama tempat fasilitas
                'venue' => 'Lapangan Desa',
                // Jadwal pemakaian yang ditolak
                'schedule' => 'Minggu, 15 Des 2026 (07.00 s.d. 10.00)',
                // Nama komunitas pemohon
                'applicant' => 'Komunitas Senam Pagi',
                // Nomor WhatsApp dummy pemohon
                'wa' => '0813-2222-0008 (Dummy)',
                // Keperluan acara yang berbenturan jadwal
                'purpose' => 'Senam Bersama (Bentrok Kerja Bakti Desa)',
                // Status ditolak admin
                'status' => 'Ditolak',
            ],
        ];
    }
}
