{{-- Mewarisi kerangka layout panel admin yang sudah memuat sidebar tetap dan header responsif --}}
@extends('layouts.admin')

{{-- Menentukan judul tab browser untuk halaman kelola konten informasi desa --}}
@section('title', 'Kelola Konten Halaman | Desa Mekarjaya')

{{-- Menentukan judul halaman yang tampil pada header atas panel admin --}}
@section('page-title', 'Konten Desa, PKK & Posyandu')

{{-- Menentukan subjudul singkat halaman pengelola konten informasi publik --}}
@section('page-subtitle', 'Sunting judul, isi informasi, dan gambar untuk tiga halaman publik warga')

{{-- Membuka blok konten utama daftar halaman yang dapat disunting admin --}}
@section('content')
    {{-- Menampilkan notifikasi sukses apabila admin baru saja memperbarui konten halaman --}}
    @if (session('status'))
        {{-- Kotak pesan konfirmasi hijau bersudut siku --}}
        <div class="mb-6 flex items-center gap-2.5 border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900" role="status">
            {{-- Ikon Feather centang konfirmasi --}}
            <x-icon name="check" class="h-4 w-4 shrink-0 text-emerald-700" />
            {{-- Mencetak pesan keberhasilan pembaruan halaman --}}
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Grid tiga kolom responsif menampilkan kartu pengelolaan untuk Desa, PKK, dan Posyandu --}}
    <section class="grid grid-cols-1 gap-6 lg:grid-cols-3" aria-label="Daftar halaman informasi desa">
        {{-- Melakukan perulangan untuk setiap baris halaman dari tabel pages --}}
        @foreach ($pages as $page)
            {{-- Kartu halaman bersudut siku dengan garis aksen merah di bagian atas --}}
            <article class="flex flex-col justify-between border border-slate-200 border-t-2 border-t-desa-crimson bg-white">
                {{-- Bagian atas kartu berisi gambar halaman, slug, judul, dan cuplikan isi --}}
                <div>
                    {{-- Memeriksa apakah halaman memiliki gambar yang dapat ditampilkan --}}
                    @if ($page->imageUrl())
                        {{-- Menampilkan pratinjau gambar halaman dengan fokus bagian atas --}}
                        <img src="{{ $page->imageUrl() }}" alt="{{ $page->judul }}" class="h-44 w-full border-b border-slate-200 object-cover object-top">
                    @else
                        {{-- Menampilkan kotak placeholder netral jika gambar halaman sedang dikosongkan --}}
                        <div class="flex h-44 w-full items-center justify-center border-b border-slate-200 bg-desa-sand text-xs font-medium text-slate-500">
                            Belum ada gambar halaman
                        </div>
                    @endif
                    {{-- Area isi teks kartu dengan padding nyaman --}}
                    <div class="p-5">
                        {{-- Baris penanda slug halaman dan waktu pembaruan terakhir --}}
                        <div class="flex items-center justify-between gap-2 text-xs">
                            {{-- Lencana kotak nama slug halaman (desa, pkk, posyandu) --}}
                            <span class="border border-slate-300 bg-slate-50 px-2.5 py-0.5 font-semibold uppercase tracking-wider text-slate-800">
                                {{ $page->slug }}
                            </span>
                            {{-- Tanggal pembaruan terakhir di database --}}
                            <span class="text-slate-500">
                                {{ $page->updated_at?->translatedFormat('d M Y') }}
                            </span>
                        </div>
                        {{-- Judul halaman aktif --}}
                        <h2 class="mt-3 text-lg font-semibold text-slate-950">{{ $page->judul }}</h2>
                        {{-- Potongan ringkas isi halaman agar admin mudah mengenali isinya --}}
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            {{ \Illuminate\Support\Str::limit($page->isi, 150) }}
                        </p>
                    </div>
                </div>
                {{-- Baris tombol aksi di bagian bawah kartu untuk melihat halaman publik atau menyuntingnya --}}
                <div class="flex items-center justify-between gap-3 border-t border-slate-100 bg-slate-50 px-5 py-3.5">
                    {{-- Tautan membuka halaman versi publik di tab baru --}}
                    <a href="{{ route('pages.' . $page->slug) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700 transition hover:text-slate-950">
                        {{-- Ikon Feather tautan luar --}}
                        <x-icon name="external-link" class="h-3.5 w-3.5" />
                        {{-- Teks tombol pratinjau publik --}}
                        <span>Lihat Publik</span>
                    </a>
                    {{-- Tombol utama membuka formulir edit konten dan gambar halaman --}}
                    <a href="{{ route('admin.pages.edit', $page) }}" class="inline-flex items-center gap-1.5 bg-desa-crimson px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-desa-crimson-dark">
                        {{-- Ikon Feather dokumen sunting --}}
                        <x-icon name="file-text" class="h-3.5 w-3.5" />
                        {{-- Teks tombol edit konten --}}
                        <span>Edit Konten</span>
                    </a>
                </div>
            </article>
        @endforeach
    </section>
@endsection
