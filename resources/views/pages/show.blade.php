{{-- Mewarisi kerangka layout publik utama yang sudah memiliki navbar dan footer --}}
@extends('layouts.app')

{{-- Menentukan judul tab browser sesuai judul halaman dari database --}}
@section('title', $page->judul . ' | Desa Mekarjaya')

{{-- Membuka blok konten utama halaman informasi publik --}}
@section('content')
    {{-- Bagian kepala halaman berwarna gelap tegas dengan navigasi tab antar halaman informasi --}}
    <section class="border-b border-slate-200 bg-slate-950 text-white">
        {{-- Kontainer pembatas lebar konten header halaman --}}
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            {{-- Breadcrumb navigasi singkat kembali ke beranda --}}
            <nav class="flex items-center gap-2 text-xs text-slate-400" aria-label="Breadcrumb">
                {{-- Link kembali ke halaman beranda --}}
                <a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a>
                {{-- Pemisah hierarki rute menggunakan garis miring bersih --}}
                <span>/</span>
                {{-- Nama halaman yang sedang dibuka warga --}}
                <span class="font-medium text-slate-200">{{ $page->judul }}</span>
            </nav>
            {{-- Blok judul halaman dengan garis aksen merah tua di sisi kiri --}}
            <div class="mt-5 max-w-3xl border-l-4 border-desa-crimson pl-5">
                {{-- Label kategori halaman resmi desa --}}
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-300">
                    Informasi Resmi Desa Mekarjaya
                </p>
                {{-- Judul halaman dinamis dari kolom judul pada tabel pages --}}
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-white sm:text-4xl">
                    {{ $page->judul }}
                </h1>
                {{-- Tanggal pembaruan terakhir agar warga tahu informasi selalu mutakhir --}}
                <p class="mt-3 inline-flex items-center gap-2 text-xs text-slate-300">
                    {{-- Ikon Feather jam pembaruan --}}
                    <x-icon name="clock" class="h-3.5 w-3.5" />
                    {{-- Format tanggal pembaruan halaman --}}
                    <span>Diperbarui {{ $page->updated_at?->translatedFormat('d F Y') ?? date('d F Y') }}</span>
                </p>
            </div>
            {{-- Baris tab perpindahan cepat antar halaman Profil Desa, PKK, dan Posyandu --}}
            <div class="mt-8 flex flex-wrap gap-2">
                {{-- Melakukan perulangan untuk ketiga tautan halaman informasi publik --}}
                @foreach ($pageTabs as $tab)
                    {{-- Tombol tab kotak tajam yang disorot merah tua saat halaman terkait sedang aktif --}}
                    <a href="{{ $tab['href'] }}" class="border px-4 py-2 text-xs font-semibold transition sm:text-sm {{ $page->slug === $tab['slug'] ? 'border-desa-crimson bg-desa-crimson text-white' : 'border-slate-700 bg-slate-900 text-slate-300 hover:border-slate-500 hover:text-white' }}">
                        {{-- Nama tab halaman informasi --}}
                        {{ $tab['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Bagian isi artikel dan panel informasi pendukung di sisi kanan --}}
    <section class="bg-white py-12 sm:py-16 lg:py-20">
        {{-- Kontainer pembatas lebar area baca konten --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Grid dua kolom responsif: konten utama 8 kolom, panel bantu 4 kolom --}}
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                {{-- Kolom utama gambar dan isi artikel halaman --}}
                <article class="lg:col-span-8">
                    {{-- Menampilkan gambar utama halaman apabila tersedia di database --}}
                    @if ($page->imageUrl())
                        {{-- Bingkai gambar bersudut siku dengan rasio lebar penuh yang rapi di ponsel maupun desktop --}}
                        <div class="mb-8 border border-slate-200 bg-desa-sand">
                            {{-- Elemen gambar dari Supabase Storage atau aset public/images --}}
                            <img src="{{ $page->imageUrl() }}" alt="{{ $page->judul }}" class="max-h-[460px] w-full object-cover object-top">
                        </div>
                    @endif
                    {{-- Wadah teks isi konten dengan spasi antar paragraf yang nyaman dibaca --}}
                    <div class="space-y-4 border-t border-slate-200 pt-6 text-base leading-relaxed text-slate-700">
                        {{-- Mengamankan HTML sekaligus menjaga pergantian baris paragraf dari input admin --}}
                        {!! nl2br(e($page->isi)) !!}
                    </div>

                    {{-- Daftar berita atau jadwal kegiatan per wilayah (Blok / RT-RW / Dusun) jika tersedia --}}
                    @if (isset($items) && $items->isNotEmpty())
                        {{-- Bagian daftar berita wilayah --}}
                        <div class="mt-10 border-t border-slate-200 pt-8">
                            {{-- Judul bagian berita dan jadwal wilayah --}}
                            <h2 class="text-lg font-semibold text-slate-950">Berita &amp; Jadwal Per Wilayah</h2>
                            {{-- Daftar kartu berita per wilayah tanpa batas jumlah --}}
                            <div class="mt-4 space-y-4">
                                {{-- Perulangan setiap item berita wilayah --}}
                                @foreach ($items as $item)
                                    {{-- Kartu satu berita atau jadwal wilayah --}}
                                    <article class="border border-slate-200 bg-slate-50 p-5">
                                        {{-- Baris badge wilayah dan tanggal kegiatan --}}
                                        <div class="flex flex-wrap items-center gap-2 text-xs">
                                            {{-- Badge keterangan Blok / RT-RW / Dusun --}}
                                            <span class="bg-desa-crimson px-2.5 py-1 font-semibold text-white">{{ $item->wilayah }}</span>
                                            {{-- Tanggal pelaksanaan jika diisi --}}
                                            @if ($item->tanggal_kegiatan)
                                                <span class="border border-slate-300 bg-white px-2.5 py-1 font-medium text-slate-700">{{ $item->tanggal_kegiatan->translatedFormat('d M Y') }}</span>
                                            @endif
                                        </div>
                                        {{-- Judul berita atau kegiatan --}}
                                        <h3 class="mt-3 text-base font-semibold text-slate-950">{{ $item->judul }}</h3>
                                        {{-- Gambar pendukung berita jika ada --}}
                                        @if ($item->imageUrl())
                                            <figure class="mt-3 border border-slate-200 bg-white">
                                                <img src="{{ $item->imageUrl() }}" alt="{{ $item->judul }}" class="max-h-72 w-full object-cover">
                                            </figure>
                                        @endif
                                        {{-- Isi lengkap berita atau keterangan kegiatan --}}
                                        <div class="mt-2 text-sm leading-relaxed text-slate-700">
                                            {!! nl2br(e($item->isi)) !!}
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </article>

                {{-- Kolom samping berisi pintasan layanan warga dan informasi jam operasional balai desa --}}
                <aside class="space-y-6 lg:col-span-4">
                    {{-- Kotak informasi pelayanan tatap muka Kantor Desa Mekarjaya --}}
                    <div class="border border-slate-200 border-t-2 border-t-desa-crimson bg-desa-sand p-6">
                        {{-- Judul kotak informasi pelayanan balai desa --}}
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-950">Pelayanan Balai Desa</h2>
                        {{-- Daftar alamat dan jam buka dengan Feather icons --}}
                        <div class="mt-4 space-y-3 text-sm text-slate-700">
                            {{-- Baris lokasi kantor desa --}}
                            <p class="flex items-start gap-2.5">
                                {{-- Ikon Feather pin peta --}}
                                <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-desa-crimson" />
                                {{-- Alamat balai desa --}}
                                <span>Jl. Raya Desa Mekarjaya No. 01, Kec. Gantar, Kab. Indramayu</span>
                            </p>
                            {{-- Baris jam kerja pelayanan --}}
                            <p class="flex items-start gap-2.5">
                                {{-- Ikon Feather jam operasional --}}
                                <x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-desa-crimson" />
                                {{-- Jam pelayanan warga --}}
                                <span>Senin s.d. Jumat, 08.00 s.d. 15.00 WIB</span>
                            </p>
                        </div>
                    </div>
                    {{-- Kotak tautan cepat kembali ke layanan online warga di beranda --}}
                    <div class="border border-slate-200 bg-white p-6">
                        {{-- Judul kotak navigasi layanan warga --}}
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-950">Layanan Warga Tanpa Login</h2>
                        {{-- Keterangan singkat layanan lain yang tersedia di portal --}}
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Butuh menyampaikan pengaduan, memesan lapangan atau aula, atau melihat katalog produk UMKM Wanita?
                        </p>
                        {{-- Tombol kembali ke daftar layanan di halaman beranda --}}
                        <a href="{{ route('home') }}#layanan" class="mt-5 inline-flex w-full items-center justify-center gap-2 border-2 border-desa-crimson px-4 py-2.5 text-sm font-semibold text-desa-crimson transition hover:bg-desa-crimson hover:text-white">
                            {{-- Teks tombol layanan online --}}
                            <span>Lihat Layanan Warga</span>
                            {{-- Ikon Feather panah kanan --}}
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
