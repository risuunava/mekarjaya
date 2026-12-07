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
                    {{-- Kelompok tombol aksi Hapus dan Edit Konten di sisi kanan kartu --}}
                    <div class="flex items-center gap-2">
                        {{-- Tombol Hapus isi dan gambar konten di sisi tombol Edit --}}
                        <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" onsubmit="return confirm('Hapus isi dan gambar konten ini?');">
                            {{-- Token keamanan CSRF --}}
                            @csrf
                            {{-- Spoofing metode DELETE --}}
                            @method('DELETE')
                            {{-- Tombol CTA Hapus kotak tajam --}}
                            <button type="submit" class="inline-flex items-center gap-1.5 border border-rose-300 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-800 transition hover:bg-rose-100">
                                {{-- Teks tombol hapus --}}
                                <span>Hapus</span>
                            </button>
                        </form>
                        {{-- Tombol utama membuka formulir edit konten dan gambar halaman --}}
                        <a href="{{ route('admin.pages.edit', $page) }}" class="inline-flex items-center gap-1.5 bg-desa-crimson px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-desa-crimson-dark">
                            {{-- Ikon Feather dokumen sunting --}}
                            <x-icon name="file-text" class="h-3.5 w-3.5" />
                            {{-- Teks tombol edit konten --}}
                            <span>Edit Konten</span>
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </section>

    {{-- Bagian tambah dan daftar berita atau jadwal kegiatan per wilayah (Blok / RT-RW / Dusun) --}}
    <section class="mt-8 grid gap-6 lg:grid-cols-12">
        {{-- Kolom formulir tambah berita atau jadwal kegiatan baru tanpa batas jumlah --}}
        <div class="border border-slate-200 border-t-2 border-t-desa-crimson bg-white p-6 lg:col-span-5">
            {{-- Judul formulir tambah berita wilayah --}}
            <h2 class="text-base font-semibold text-slate-950">Tambah Berita / Jadwal Per Wilayah</h2>
            {{-- Keterangan singkat untuk admin desa --}}
            <p class="mt-1 text-xs text-slate-500">Tambahkan berita Posyandu, PKK, atau Desa per Blok, RT/RW, atau Dusun. Jumlah konten tidak dibatasi.</p>

            {{-- Formulir pengiriman berita wilayah baru --}}
            <form method="POST" action="{{ route('admin.pages.items.store') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                {{-- Token keamanan CSRF --}}
                @csrf

                {{-- Pilihan halaman tujuan berita (default Posyandu) --}}
                <div>
                    {{-- Label pilihan halaman --}}
                    <label for="page_slug" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Halaman Tujuan</label>
                    {{-- Dropdown pilihan halaman desa, pkk, atau posyandu --}}
                    <select id="page_slug" name="page_slug" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none">
                        {{-- Opsi Posyandu sebagai default --}}
                        <option value="posyandu" @selected(old('page_slug', 'posyandu') === 'posyandu')>Posyandu</option>
                        {{-- Opsi PKK --}}
                        <option value="pkk" @selected(old('page_slug') === 'pkk')>PKK</option>
                        {{-- Opsi Profil Desa --}}
                        <option value="desa" @selected(old('page_slug') === 'desa')>Profil Desa</option>
                    </select>
                </div>

                {{-- Input judul berita atau kegiatan --}}
                <div>
                    {{-- Label input judul --}}
                    <label for="item_judul" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Judul Berita / Kegiatan</label>
                    {{-- Kolom teks judul --}}
                    <input id="item_judul" name="judul" type="text" value="{{ old('judul') }}" required maxlength="150" placeholder="Contoh: Jadwal Posyandu Balita" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                </div>

                {{-- Input keterangan Blok, RT/RW, atau Dusun --}}
                <div>
                    {{-- Label input wilayah --}}
                    <label for="wilayah" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Keterangan Blok / RT-RW / Dusun</label>
                    {{-- Kolom teks wilayah --}}
                    <input id="wilayah" name="wilayah" type="text" value="{{ old('wilayah') }}" required maxlength="120" placeholder="Contoh: Dusun A / Blok A atau RT 02 / RW 01" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                </div>

                {{-- Input tanggal kegiatan opsional --}}
                <div>
                    {{-- Label input tanggal kegiatan --}}
                    <label for="tanggal_kegiatan" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Tanggal Kegiatan (Opsional)</label>
                    {{-- Kolom input tanggal --}}
                    <input id="tanggal_kegiatan" name="tanggal_kegiatan" type="date" value="{{ old('tanggal_kegiatan') }}" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none">
                </div>

                {{-- Input isi berita atau keterangan kegiatan --}}
                <div>
                    {{-- Label textarea isi --}}
                    <label for="item_isi" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Isi Berita / Keterangan</label>
                    {{-- Textarea isi berita --}}
                    <textarea id="item_isi" name="isi" rows="4" required maxlength="5000" placeholder="Tuliskan jadwal, lokasi pos, atau informasi kegiatan untuk wilayah tersebut..." class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">{{ old('isi') }}</textarea>
                </div>

                {{-- Input unggah gambar opsional --}}
                <div>
                    {{-- Label input gambar --}}
                    <label for="item_gambar" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Gambar Pendukung (Opsional, JPG/PNG maks 2 MB)</label>
                    {{-- Input file gambar --}}
                    <input id="item_gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-xs text-slate-700">
                </div>

                {{-- Tombol simpan berita baru --}}
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 bg-desa-crimson px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark">
                    {{-- Ikon Feather tambah --}}
                    <x-icon name="plus" class="h-4 w-4" />
                    {{-- Teks tombol tambah berita --}}
                    <span>Tambah Berita</span>
                </button>
            </form>
        </div>

        {{-- Kolom daftar berita atau jadwal per wilayah yang sudah tersimpan --}}
        <div class="border border-slate-200 bg-white p-6 lg:col-span-7">
            {{-- Judul daftar berita wilayah --}}
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-4">
                {{-- Teks judul daftar --}}
                <h2 class="text-base font-semibold text-slate-950">Daftar Berita &amp; Jadwal Per Wilayah ({{ $items->count() }})</h2>
            </div>

            {{-- Menampilkan daftar item atau pesan kosong jika belum ada --}}
            @if ($items->isNotEmpty())
                {{-- Daftar vertikal item berita --}}
                <div class="mt-4 divide-y divide-slate-100">
                    {{-- Perulangan untuk setiap item berita --}}
                    @foreach ($items as $item)
                        {{-- Baris satu item berita wilayah --}}
                        <article class="flex flex-col gap-3 py-4 sm:flex-row sm:items-start sm:justify-between">
                            {{-- Kolom informasi berita --}}
                            <div class="space-y-1">
                                {{-- Baris badge halaman, wilayah, dan tanggal --}}
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    {{-- Badge halaman induk --}}
                                    <span class="bg-slate-900 px-2 py-0.5 font-semibold uppercase text-white">{{ $item->page_slug }}</span>
                                    {{-- Badge keterangan wilayah Blok/RT-RW/Dusun --}}
                                    <span class="border border-desa-crimson/30 bg-red-50 px-2 py-0.5 font-semibold text-desa-crimson">{{ $item->wilayah }}</span>
                                    {{-- Tanggal kegiatan jika diisi --}}
                                    @if ($item->tanggal_kegiatan)
                                        <span class="text-slate-500">{{ $item->tanggal_kegiatan->translatedFormat('d M Y') }}</span>
                                    @endif
                                </div>
                                {{-- Judul berita --}}
                                <h3 class="text-sm font-semibold text-slate-950">{{ $item->judul }}</h3>
                                {{-- Ringkasan isi berita --}}
                                <p class="text-xs leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit($item->isi, 160) }}</p>
                            </div>

                            {{-- Tombol hapus berita --}}
                            <form method="POST" action="{{ route('admin.pages.items.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?');" class="shrink-0">
                                {{-- Token keamanan CSRF --}}
                                @csrf
                                {{-- Spoofing metode DELETE --}}
                                @method('DELETE')
                                {{-- Tombol hapus kotak tajam --}}
                                <button type="submit" class="inline-flex items-center gap-1.5 border border-rose-300 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-800 transition hover:bg-rose-100">
                                    {{-- Teks tombol hapus --}}
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </article>
                    @endforeach
                </div>
            @else
                {{-- Pesan jika belum ada berita wilayah yang ditambahkan --}}
                <p class="mt-4 text-sm text-slate-500">Belum ada berita atau jadwal per wilayah. Tambahkan melalui formulir di samping.</p>
            @endif
        </div>
    </section>
@endsection
