{{-- Mewarisi kerangka layout publik utama yang sudah memiliki navbar dan footer --}}
@extends('layouts.app')

{{-- Menentukan judul tab browser sesuai judul halaman dari database --}}
@section('title', $page->judul . ' | Desa Mekarjaya')

{{-- Membuka blok konten utama halaman informasi publik --}}
@section('content')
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
                    {{-- Wadah teks isi konten utama hanya ditampilkan jika terisi --}}
                    @if (filled($page->isi))
                        <div class="space-y-4 border-t border-slate-200 pt-6 text-base leading-relaxed text-slate-700">
                            {{-- Mengamankan HTML sekaligus menjaga pergantian baris paragraf dari input admin --}}
                            {!! nl2br(e($page->isi)) !!}
                        </div>
                    @endif

                    {{-- Daftar berita atau jadwal kegiatan per wilayah (Blok / RT-RW / Dusun) jika tersedia --}}
                    @if (isset($items) && $items->isNotEmpty())
                        {{-- Bagian daftar berita wilayah dengan jarak atas dinamis agar sejajar dengan sidebar --}}
                        <div class="{{ filled($page->isi) ? 'mt-10 border-t border-slate-200 pt-8' : '' }}">
                            {{-- Header bagian berita dan jadwal wilayah --}}
                            <div>
                                {{-- Label kecil kategori --}}
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-desa-crimson">{{ $page->judul }}</p>
                                {{-- Judul bagian berita dan jadwal wilayah --}}
                                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-950">Berita &amp; Jadwal Per Wilayah</h2>
                            </div>
                            {{-- Daftar kartu berita per wilayah tanpa batas jumlah --}}
                            <div class="mt-6 space-y-6">
                                {{-- Perulangan setiap item berita wilayah --}}
                                @foreach ($items as $item)
                                    {{-- Kartu satu berita atau jadwal wilayah dengan aksen garis atas merah --}}
                                    <article class="border border-slate-200 border-t-2 border-t-desa-crimson bg-white p-6">
                                        {{-- Baris badge wilayah dan tanggal kegiatan --}}
                                        <div class="flex flex-wrap items-center gap-2 text-xs">
                                            {{-- Badge keterangan Blok / RT-RW / Dusun --}}
                                            <span class="bg-desa-crimson px-2.5 py-1 font-semibold text-white">{{ $item->wilayah }}</span>
                                            {{-- Tanggal pelaksanaan jika diisi --}}
                                            @if ($item->tanggal_kegiatan)
                                                <span class="inline-flex items-center gap-1.5 border border-slate-200 bg-desa-sand px-2.5 py-1 font-medium text-slate-700">
                                                    <x-icon name="calendar" class="h-3.5 w-3.5 text-desa-crimson" />
                                                    <span>{{ $item->tanggal_kegiatan->translatedFormat('d M Y') }}</span>
                                                </span>
                                            @endif
                                        </div>
                                        {{-- Judul berita atau kegiatan --}}
                                        <h3 class="mt-3 text-lg font-semibold text-slate-950">{{ $item->judul }}</h3>
                                        {{-- Gambar pendukung berita jika ada --}}
                                        @if ($item->imageUrl())
                                            <figure class="mt-4 border border-slate-200 bg-desa-sand">
                                                <img src="{{ $item->imageUrl() }}" alt="{{ $item->judul }}" class="max-h-80 w-full object-cover">
                                            </figure>
                                        @endif
                                        {{-- Isi lengkap berita atau keterangan kegiatan --}}
                                        <div class="mt-4 text-sm leading-relaxed text-slate-700">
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
