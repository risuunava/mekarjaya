{{-- Menentukan tipe dokumen HTML5 untuk halaman panel admin --}}
<!DOCTYPE html>
{{-- Membuka elemen HTML dengan bahasa utama Bahasa Indonesia --}}
<html lang="id">
{{-- Bagian kepala dokumen berisi metadata responsif, favicon, dan aset CSS/JS Vite --}}
<head>
    {{-- Menentukan encoding UTF-8 agar teks Indonesia tampil sempurna --}}
    <meta charset="utf-8">
    {{-- Mengatur skala layar agar dashboard admin rapi di ponsel maupun desktop --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Menyertakan token CSRF untuk keamanan aksi form admin nantinya --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Memasang logo resmi Desa Mekarjaya sebagai ikon tab browser (favicon) --}}
    <link rel="icon" type="image/jpeg" href="{{ asset('images/icon.jpeg') }}">
    {{-- Judul tab browser khusus panel pengelola admin desa tanpa tanda pisah panjang --}}
    <title>@yield('title', 'Dashboard Admin | Desa Mekarjaya')</title>
    {{-- Memuat CSS Tailwind dan skrip drawer serta tabel interaktif dari Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- Tubuh halaman panel admin dengan latar abu-abu lembut agar kartu statistik menonjol --}}
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    {{-- Lapisan gelap transparan di belakang sidebar saat drawer dibuka di layar ponsel --}}
    <div id="admin-sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-950/60 lg:hidden" aria-hidden="true"></div>
    {{-- Kontainer fleksibel utama yang membagi layar menjadi sidebar tetap di kiri dan area kerja di kanan --}}
    <div class="flex min-h-screen">
        {{-- Sidebar admin yang menempel tetap (sticky) setinggi layar agar tidak ikut tergulir saat konten di-scroll --}}
        <aside id="admin-sidebar" data-collapsed="false" class="fixed inset-y-0 left-0 z-50 flex h-screen w-64 shrink-0 -translate-x-full flex-col border-r border-slate-800 bg-slate-950 text-slate-200 transition-all duration-200 ease-out lg:sticky lg:top-0 lg:translate-x-0">
            {{-- Bagian kepala sidebar berisi logo desa dan tombol buka-tutup sidebar di dalam sidebar sendiri --}}
            <div id="admin-sidebar-header" class="flex items-center justify-between gap-2 border-b border-slate-800 px-4 py-4">
                {{-- Tautan logo menuju dashboard utama admin --}}
                <a href="{{ route('admin.dashboard') }}" title="Dashboard Utama Desa Mekarjaya" class="flex min-w-0 items-center gap-3">
                    {{-- Menampilkan logo resmi Desa Mekarjaya bersudut siku tanpa border-radius --}}
                    <img src="{{ asset('images/icon.jpeg') }}" alt="Logo Desa Mekarjaya" class="h-9 w-9 shrink-0 border border-slate-700 object-cover">
                    {{-- Teks penanda panel admin yang disembunyikan saat sidebar dilipat menjadi rel ikon --}}
                    <div data-sidebar-text class="min-w-0">
                        {{-- Nama desa pengelola portal --}}
                        <p class="truncate text-sm font-semibold text-white">Desa Mekarjaya</p>
                        {{-- Subjudul penanda panel internal admin --}}
                        <p class="truncate text-[11px] text-slate-400">Panel Admin Desa</p>
                    </div>
                </a>
                {{-- Tombol buka-tutup sidebar khusus desktop yang ditempatkan langsung di dalam sidebar --}}
                <button id="admin-sidebar-toggle" type="button" aria-expanded="true" aria-controls="admin-sidebar" aria-label="Lipat atau perluas sidebar admin" title="Buka atau tutup sidebar" class="hidden shrink-0 border border-slate-700 p-1.5 text-slate-300 transition hover:border-slate-500 hover:bg-slate-800 hover:text-white lg:inline-flex">
                    {{-- Ikon Feather panah kiri saat sidebar dalam keadaan terbuka lebar --}}
                    <span id="admin-sidebar-icon-collapse">
                        {{-- Memanggil komponen Feather icon panah kiri --}}
                        <x-icon name="chevron-left" class="h-4 w-4" />
                    </span>
                    {{-- Ikon Feather panah kanan saat sidebar terlipat menyisakan ikon --}}
                    <span id="admin-sidebar-icon-expand" class="hidden">
                        {{-- Memanggil komponen Feather icon panah kanan --}}
                        <x-icon name="chevron-right" class="h-4 w-4" />
                    </span>
                </button>
                {{-- Tombol silang bersudut siku untuk menutup drawer sidebar khusus pada layar ponsel --}}
                <button id="admin-sidebar-close" type="button" aria-label="Tutup menu admin" class="shrink-0 border border-slate-800 p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden">
                    {{-- Memanggil ikon Feather silang untuk menutup drawer ponsel --}}
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
            {{-- Daftar menu navigasi fitur admin dengan gulir mandiri agar tetap rapi jika tinggi layar terbatas --}}
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5 text-sm" aria-label="Menu admin">
                {{-- Menu dashboard utama yang disorot merah tua saat rute admin.dashboard aktif --}}
                <a href="{{ route('admin.dashboard') }}" title="Dashboard Utama" data-sidebar-link class="flex items-center gap-3 px-3.5 py-2.5 transition {{ request()->routeIs('admin.dashboard') ? 'bg-desa-crimson font-semibold text-white' : 'font-medium text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    {{-- Ikon Feather grid yang selalu terlihat baik saat sidebar terbuka maupun tertutup --}}
                    <x-icon name="grid" class="h-4 w-4 shrink-0" />
                    {{-- Label teks menu yang disembunyikan saat sidebar dilipat --}}
                    <span data-sidebar-text class="truncate">Dashboard Utama</span>
                </a>
                {{-- Menu halaman khusus tabel laporan pengaduan warga --}}
                <a href="{{ route('admin.reports') }}" title="Laporan Pengaduan" data-sidebar-link class="flex items-center justify-between gap-2 px-3.5 py-2.5 transition {{ request()->routeIs('admin.reports*') ? 'bg-desa-crimson font-semibold text-white' : 'font-medium text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    {{-- Kelompok ikon dan nama menu laporan pengaduan --}}
                    <span class="flex items-center gap-3 min-w-0">
                        {{-- Ikon Feather balon pesan yang selalu terlihat --}}
                        <x-icon name="message-square" class="h-4 w-4 shrink-0" />
                        {{-- Nama menu laporan pengaduan warga --}}
                        <span data-sidebar-text class="truncate">Laporan Pengaduan</span>
                    </span>
                    {{-- Menghitung jumlah pengaduan berstatus baru secara langsung bila tabel sudah tersedia --}}
                    @php($newComplaintCount = \Illuminate\Support\Facades\Schema::hasTable('complaints') ? \App\Models\Complaint::where('status', 'baru')->count() : 0)
                    {{-- Penanda kotak jumlah laporan baru yang selalu akurat --}}
                    <span data-sidebar-badge data-sidebar-count="laporan-baru" class="shrink-0 border border-red-500/40 bg-red-500/20 px-2 py-0.5 text-xs font-semibold text-red-200">{{ $newComplaintCount }}</span>
                </a>
                {{-- Menu halaman khusus tabel booking lapangan dan aula --}}
                <a href="{{ route('admin.bookings') }}" title="Booking Lapangan &amp; Aula" data-sidebar-link class="flex items-center justify-between gap-2 px-3.5 py-2.5 transition {{ request()->routeIs('admin.bookings*') ? 'bg-desa-crimson font-semibold text-white' : 'font-medium text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    {{-- Kelompok ikon dan nama menu booking fasilitas --}}
                    <span class="flex items-center gap-3 min-w-0">
                        {{-- Ikon Feather kalender jadwal yang selalu terlihat --}}
                        <x-icon name="calendar" class="h-4 w-4 shrink-0" />
                        {{-- Nama menu persetujuan booking lapangan dan aula --}}
                        <span data-sidebar-text class="truncate">Booking Lapangan &amp; Aula</span>
                    </span>
                    {{-- Menghitung jumlah pengajuan booking berstatus menunggu secara langsung bila tabel tersedia --}}
                    @php($pendingBookingCount = \Illuminate\Support\Facades\Schema::hasTable('bookings') ? \App\Models\Booking::where('status', 'menunggu')->count() : 0)
                    {{-- Penanda kotak jumlah booking menunggu yang selalu akurat --}}
                    <span data-sidebar-badge data-sidebar-count="booking-menunggu" class="shrink-0 border border-amber-500/40 bg-amber-500/20 px-2 py-0.5 text-xs font-semibold text-amber-200">{{ $pendingBookingCount }}</span>
                </a>
                {{-- Menu pengelolaan konten dan gambar halaman desa, PKK, dan Posyandu --}}
                <a href="{{ route('admin.pages.index') }}" title="Konten Desa, PKK &amp; Posyandu" data-sidebar-link class="flex items-center justify-between gap-2 px-3.5 py-2.5 transition {{ request()->routeIs('admin.pages.*') ? 'bg-desa-crimson font-semibold text-white' : 'font-medium text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    {{-- Kelompok ikon dan nama menu konten desa --}}
                    <span class="flex items-center gap-3 min-w-0">
                        {{-- Ikon Feather dokumen teks yang selalu terlihat --}}
                        <x-icon name="file-text" class="h-4 w-4 shrink-0" />
                        {{-- Nama menu pengelolaan konten informasi desa --}}
                        <span data-sidebar-text class="truncate">Konten Desa &amp; PKK</span>
                    </span>
                    {{-- Menghitung jumlah halaman dan berita wilayah aktif di database --}}
                    @php($contentCount = \App\Models\Page::count() + \App\Models\ContentItem::count())
                    {{-- Penanda kotak jumlah halaman dan berita informasi yang dikelola --}}
                    <span data-sidebar-badge class="shrink-0 border border-slate-700 bg-slate-800 px-2 py-0.5 text-xs font-semibold text-slate-200">{{ $contentCount }}</span>
                </a>
                {{-- Menu verifikasi pendaftaran UMKM Wanita dan kelola katalog produk --}}
                <a href="{{ route('admin.umkm.index') }}" title="UMKM &amp; Produk" data-sidebar-link class="flex items-center justify-between gap-2 px-3.5 py-2.5 transition {{ request()->routeIs('admin.umkm.*') ? 'bg-desa-crimson font-semibold text-white' : 'font-medium text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    {{-- Kelompok ikon dan nama menu UMKM --}}
                    <span class="flex items-center gap-3 min-w-0">
                        {{-- Ikon Feather tas belanja UMKM yang selalu terlihat --}}
                        <x-icon name="shopping-bag" class="h-4 w-4 shrink-0" />
                        {{-- Nama menu pengelolaan UMKM Wanita --}}
                        <span data-sidebar-text class="truncate">UMKM &amp; Produk</span>
                    </span>
                    {{-- Menghitung jumlah pendaftaran UMKM berstatus menunggu di database --}}
                    @php($pendingUmkmCount = \App\Models\Umkm::where('status', 'menunggu')->count())
                    {{-- Penanda kotak jumlah UMKM menunggu persetujuan --}}
                    <span data-sidebar-badge class="shrink-0 border border-slate-700 bg-slate-800 px-2 py-0.5 text-xs font-semibold text-slate-200">{{ $pendingUmkmCount }}</span>
                </a>
            </nav>
            {{-- Bagian bawah sidebar untuk kembali ke web publik atau halaman login --}}
            <div class="space-y-2 border-t border-slate-800 p-3">
                {{-- Tautan kotak dengan ikon Feather untuk melihat tampilan publik halaman warga --}}
                <a href="{{ route('home') }}" title="Lihat Beranda Publik" data-sidebar-link class="flex w-full items-center justify-center gap-2 border border-slate-700 px-3 py-2 text-xs font-semibold text-slate-200 transition hover:bg-slate-900">
                    {{-- Ikon Feather tautan luar yang tetap terlihat saat sidebar tertutup --}}
                    <x-icon name="external-link" class="h-4 w-4 shrink-0" />
                    {{-- Teks tombol beranda publik --}}
                    <span data-sidebar-text class="truncate">Lihat Beranda Publik</span>
                </a>
                {{-- Tautan kotak dengan ikon keluar berupa form POST agar logout terlindungi CSRF --}}
                <form action="{{ route('logout') }}" method="POST">
                    {{-- Menyertakan token CSRF agar permintaan keluar sesi valid dan aman --}}
                    @csrf
                    {{-- Tombol keluar sesi admin dengan perilaku tata letak rel ikon yang sama --}}
                    <button type="submit" title="Keluar" data-sidebar-link class="flex w-full items-center justify-center gap-2 border border-slate-800 px-3 py-2 text-xs font-medium text-slate-300 transition hover:bg-slate-900 hover:text-white">
                        {{-- Ikon Feather pintu keluar yang tetap terlihat saat sidebar tertutup --}}
                        <x-icon name="log-out" class="h-4 w-4 shrink-0" />
                        {{-- Teks tombol keluar sesi admin --}}
                        <span data-sidebar-text class="truncate">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>
        {{-- Kolom utama kanan yang otomatis melebar atau menyempit menyesuaikan lebar sidebar --}}
        <div class="flex min-w-0 flex-1 flex-col transition-all duration-200">
            {{-- Bar atas dashboard admin berisi tombol menu ponsel saja (tombol desktop berada di sidebar) dan profil admin --}}
            <header class="sticky top-0 z-30 flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3.5 sm:px-6 lg:px-8">
                {{-- Kelompok kiri header: tombol drawer khusus ponsel dan judul halaman aktif --}}
                <div class="flex items-center gap-3">
                    {{-- Tombol buka drawer sidebar yang hanya muncul pada layar ponsel dan tablet (< lg) --}}
                    <button id="admin-sidebar-mobile-open" type="button" aria-expanded="false" aria-controls="admin-sidebar" aria-label="Buka menu sidebar admin" class="inline-flex items-center justify-center border border-slate-300 p-2 text-slate-700 transition hover:border-slate-900 hover:bg-slate-100 lg:hidden">
                        {{-- Ikon Feather menu untuk membuka sidebar drawer di ponsel --}}
                        <x-icon name="menu" class="h-4 w-4" />
                    </button>
                    {{-- Judul halaman dashboard yang tampil di bar atas --}}
                    <div>
                        {{-- Judul ringkas panel aktif --}}
                        <h1 class="text-base font-semibold text-slate-950 sm:text-lg">@yield('page-title', 'Dashboard Admin')</h1>
                        {{-- Keterangan subjudul halaman admin yang sedang dibuka --}}
                        <p class="text-xs text-slate-500">@yield('page-subtitle', 'Panel Pengelola Desa Mekarjaya (Data Dummy Tahap 2)')</p>
                    </div>
                </div>
                {{-- Penanda profil petugas admin yang sedang login di sudut kanan atas --}}
                <div class="flex items-center gap-2.5">
                    {{-- Mengambil nama dan email admin yang sedang terautentikasi secara aman --}}
                    @php($adminUser = auth()->user())
                    {{-- Kotak avatar inisial dua huruf dari nama admin yang sedang masuk --}}
                    <span class="flex h-9 w-9 items-center justify-center bg-slate-900 text-xs font-semibold text-white">
                        {{-- Menampilkan dua huruf awal nama admin dalam huruf kapital --}}
                        {{ strtoupper(substr($adminUser?->name ?? 'AD', 0, 2)) }}
                    </span>
                    {{-- Nama dan email admin aktif yang disembunyikan pada layar sangat kecil --}}
                    <div class="hidden text-right sm:block">
                        {{-- Nama admin aktif dari tabel users --}}
                        <p class="text-xs font-semibold text-slate-900">{{ $adminUser?->name ?? 'Admin Desa' }}</p>
                        {{-- Email admin aktif dari tabel users --}}
                        <p class="text-[11px] text-slate-500">{{ $adminUser?->email ?? 'admin@mekarjaya.desa.id' }}</p>
                    </div>
                </div>
            </header>
            {{-- Area isi utama dashboard admin yang otomatis menyesuaikan lebar layar --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                {{-- Slot konten spesifik masing-masing halaman admin --}}
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
