{{-- Header navigasi utama bersudut tegas yang menempel di atas layar saat halaman digulir --}}
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
    {{-- Kontainer pembatas lebar konten agar sejajar rapi di layar lebar maupun ponsel --}}
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
        {{-- Tautan logo yang membawa pengguna kembali ke bagian paling atas beranda --}}
        <a href="{{ route('home') }}" class="group flex items-center gap-3">
            {{-- Menampilkan logo resmi Desa Mekarjaya bersudut siku tanpa border-radius --}}
            <img src="{{ asset('images/icon.jpeg') }}" alt="Logo Desa Mekarjaya" class="h-10 w-10 shrink-0 border border-slate-200 object-cover">
            {{-- Blok teks nama desa dan keterangan portal di samping logo --}}
            <span class="flex flex-col">
                {{-- Nama resmi desa dengan ketebalan tinggi agar mudah dikenali --}}
                <span class="text-base font-semibold leading-tight tracking-tight text-slate-950">Desa Mekarjaya</span>
                {{-- Keterangan singkat jenis situs web desa --}}
                <span class="text-xs font-medium text-slate-500">Portal Resmi Pemerintah Desa</span>
            </span>
        </a>
        {{-- Menu navigasi horizontal yang hanya tampil mulai ukuran layar desktop (lg) --}}
        <nav class="hidden items-center gap-2 lg:flex" aria-label="Navigasi utama">
            {{-- Tautan menuju bagian awal beranda --}}
            <a href="{{ route('home') }}" class="px-3 py-1.5 text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-desa-crimson text-white font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-desa-crimson' }}">Beranda</a>
            {{-- Tautan menuju halaman publik Program PKK Desa --}}
            <a href="{{ route('pages.pkk') }}" class="px-3 py-1.5 text-sm font-medium transition {{ request()->routeIs('pages.pkk') ? 'bg-desa-crimson text-white font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-desa-crimson' }}">PKK</a>
            {{-- Tautan menuju halaman publik Jadwal Posyandu --}}
            <a href="{{ route('pages.posyandu') }}" class="px-3 py-1.5 text-sm font-medium transition {{ request()->routeIs('pages.posyandu') ? 'bg-desa-crimson text-white font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-desa-crimson' }}">Posyandu</a>
            {{-- Tautan menuju halaman formulir pengaduan masyarakat tanpa login --}}
            <a href="{{ route('complaints.create') }}" class="px-3 py-1.5 text-sm font-medium transition {{ request()->routeIs('complaints.*') ? 'bg-desa-crimson text-white font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-desa-crimson' }}">Pengaduan</a>
            {{-- Tautan menuju halaman formulir booking tempat dan fasilitas desa --}}
            <a href="{{ route('bookings.create') }}" class="px-3 py-1.5 text-sm font-medium transition {{ request()->routeIs('bookings.*') ? 'bg-desa-crimson text-white font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-desa-crimson' }}">Booking</a>
            {{-- Tautan menuju etalase katalog produk UMKM Wanita Desa Mekarjaya --}}
            <a href="{{ route('umkm.index') }}" class="px-3 py-1.5 text-sm font-medium transition {{ request()->routeIs('umkm.*') ? 'bg-desa-crimson text-white font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-desa-crimson' }}">UMKM</a>
        </nav>
        {{-- Kelompok tombol aksi cepat bersudut siku di sisi kanan navbar untuk layar desktop --}}
        <div class="hidden items-center gap-3 lg:flex">
            {{-- Menampilkan tombol langsung ke dashboard jika admin sedang login, atau tombol login jika belum --}}
            @auth
                {{-- Tautan cepat menuju dashboard admin saat sesi admin masih aktif --}}
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 border border-slate-300 px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-900 hover:text-slate-950">
                    {{-- Ikon Feather grid penanda panel dashboard --}}
                    <x-icon name="grid" class="h-3.5 w-3.5" />
                    {{-- Teks tombol dashboard admin --}}
                    <span>Dashboard Admin</span>
                </a>
            @else
                {{-- Tautan tegas dengan Feather icon menuju halaman login khusus perangkat/admin desa --}}
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 border border-slate-300 px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-900 hover:text-slate-950">
                    {{-- Ikon Feather gembok kecil penanda akses admin --}}
                    <x-icon name="lock" class="h-3.5 w-3.5" />
                    {{-- Teks tombol masuk admin --}}
                    <span>Masuk Admin</span>
                </a>
            @endauth
            {{-- Tombol utama kotak berwarna merah tua untuk mengarahkan warga langsung ke layanan online --}}
            <a href="{{ route('home') }}#layanan" class="inline-flex items-center gap-2 bg-desa-crimson px-4 py-2 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark">
                {{-- Teks tombol layanan online --}}
                <span>Layanan Online</span>
                {{-- Ikon Feather panah kanan untuk penanda aksi cepat --}}
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
        {{-- Tombol hamburger kotak tanpa radius untuk membuka dan menutup menu di layar ponsel --}}
        <button id="mobile-menu-button" type="button" aria-expanded="false" aria-controls="mobile-menu-panel" aria-label="Buka menu navigasi" class="inline-flex items-center justify-center border border-slate-300 p-2 text-slate-700 transition hover:bg-slate-100 lg:hidden">
            {{-- Ikon Feather tiga garis saat panel menu ponsel dalam keadaan tertutup --}}
            <span id="icon-menu-open">
                {{-- Memanggil komponen ikon menu --}}
                <x-icon name="menu" class="h-5 w-5" />
            </span>
            {{-- Ikon Feather silang yang muncul menggantikan garis tiga saat menu terbuka --}}
            <span id="icon-menu-close" class="hidden">
                {{-- Memanggil komponen ikon tutup --}}
                <x-icon name="x" class="h-5 w-5" />
            </span>
        </button>
    </div>
    {{-- Panel menu navigasi lipat ke bawah yang tampil khusus pada perangkat ponsel --}}
    <div id="mobile-menu-panel" class="hidden border-t border-slate-200 bg-white px-4 pb-5 pt-3 lg:hidden">
        {{-- Daftar tautan menu vertikal tanpa sudut membulat untuk layar ponsel --}}
        <div class="flex flex-col space-y-1">
            {{-- Tautan beranda versi ponsel --}}
            <a href="{{ route('home') }}" class="px-3 py-2.5 text-sm font-medium {{ request()->routeIs('home') ? 'bg-desa-crimson text-white font-semibold' : 'text-slate-800 hover:bg-slate-100' }}">Beranda</a>
            {{-- Tautan halaman PKK desa versi ponsel --}}
            <a href="{{ route('pages.pkk') }}" class="px-3 py-2.5 text-sm font-medium {{ request()->routeIs('pages.pkk') ? 'bg-desa-crimson text-white font-semibold' : 'text-slate-800 hover:bg-slate-100' }}">PKK</a>
            {{-- Tautan halaman Posyandu versi ponsel --}}
            <a href="{{ route('pages.posyandu') }}" class="px-3 py-2.5 text-sm font-medium {{ request()->routeIs('pages.posyandu') ? 'bg-desa-crimson text-white font-semibold' : 'text-slate-800 hover:bg-slate-100' }}">Posyandu</a>
            {{-- Tautan menuju halaman form pengaduan masyarakat versi ponsel --}}
            <a href="{{ route('complaints.create') }}" class="px-3 py-2.5 text-sm font-medium {{ request()->routeIs('complaints.*') ? 'bg-desa-crimson text-white font-semibold' : 'text-slate-800 hover:bg-slate-100' }}">Pengaduan Warga</a>
            {{-- Tautan menuju halaman booking tempat dan fasilitas versi ponsel --}}
            <a href="{{ route('bookings.create') }}" class="px-3 py-2.5 text-sm font-medium {{ request()->routeIs('bookings.*') ? 'bg-desa-crimson text-white font-semibold' : 'text-slate-800 hover:bg-slate-100' }}">Booking Tempat &amp; Fasilitas</a>
            {{-- Tautan layanan warga tanpa login versi ponsel --}}
            <a href="{{ route('home') }}#layanan" class="px-3 py-2.5 text-sm font-medium text-slate-800 hover:bg-slate-100">Layanan Warga</a>
            {{-- Tautan katalog produk UMKM versi ponsel --}}
            <a href="{{ route('umkm.index') }}" class="px-3 py-2.5 text-sm font-medium {{ request()->routeIs('umkm.*') ? 'bg-desa-crimson text-white font-semibold' : 'text-slate-800 hover:bg-slate-100' }}">Katalog UMKM</a>
            {{-- Garis pemisah antara menu warga dan akses admin desa --}}
            <div class="my-2 flex flex-col gap-2 border-t border-slate-200 pt-3">
                {{-- Tombol akses cepat layanan warga di menu ponsel --}}
                <a href="{{ route('home') }}#layanan" class="inline-flex items-center justify-center gap-2 bg-desa-crimson px-4 py-2.5 text-sm font-semibold text-white">
                    {{-- Teks tombol layanan online --}}
                    <span>Layanan Online</span>
                    {{-- Ikon panah kanan --}}
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
                {{-- Menampilkan link dashboard jika sudah login admin, atau link login untuk tamu --}}
                @auth
                    {{-- Tautan cepat ke dashboard admin di menu ponsel --}}
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center gap-2 border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700">
                        {{-- Ikon grid dashboard --}}
                        <x-icon name="grid" class="h-4 w-4" />
                        {{-- Teks tombol dashboard admin --}}
                        <span>Dashboard Admin</span>
                    </a>
                @else
                    {{-- Tautan menuju halaman login admin desa di menu ponsel --}}
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700">
                        {{-- Ikon gembok untuk login admin --}}
                        <x-icon name="lock" class="h-4 w-4" />
                        {{-- Teks tombol masuk admin --}}
                        <span>Masuk Admin</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>
