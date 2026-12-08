{{-- Mewarisi kerangka layout publik utama yang sudah memiliki navbar dan footer --}}
@extends('layouts.app')

{{-- Menentukan judul tab browser untuk halaman katalog UMKM Wanita --}}
@section('title', 'Katalog UMKM Wanita | Desa Mekarjaya')

{{-- Membuka blok konten utama katalog UMKM --}}
@section('content')
    {{-- Bagian kepala halaman katalog UMKM Wanita --}}
    <section class="border-b border-slate-200 bg-slate-950 text-white">
        {{-- Kontainer pembatas lebar header katalog UMKM --}}
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            {{-- Breadcrumb navigasi kembali ke beranda --}}
            <nav class="flex items-center gap-2 text-xs text-slate-400" aria-label="Breadcrumb">
                {{-- Tautan beranda --}}
                <a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a>
                {{-- Pemisah hierarki --}}
                <span>/</span>
                {{-- Nama halaman aktif --}}
                <span class="font-medium text-slate-200">Katalog UMKM Wanita</span>
            </nav>
            {{-- Baris judul dan tombol daftar UMKM di sisi kanan --}}
            <div class="mt-5 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                {{-- Blok judul halaman katalog dengan garis kiri merah --}}
                <div class="max-w-2xl border-l-4 border-desa-crimson pl-5">
                    {{-- Label kategori ekonomi kreatif warga --}}
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-300">Ekonomi Kreatif Warga</p>
                    {{-- Judul utama halaman katalog UMKM --}}
                    <h1 class="mt-2 text-2xl font-semibold tracking-tight text-white sm:text-4xl">Katalog Produk UMKM Wanita Desa Mekarjaya</h1>
                    {{-- Keterangan singkat pemesanan via WhatsApp dan rating pembeli --}}
                    <p class="mt-3 text-sm leading-relaxed text-slate-300 sm:text-base">
                        Dukung pelaku usaha perempuan Desa Mekarjaya. Pesan langsung ke penjual melalui WhatsApp dan berikan rating untuk produk yang Anda beli.
                    </p>
                </div>
                {{-- Tombol menuju formulir pendaftaran UMKM baru --}}
                <a href="{{ route('umkm.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 bg-desa-crimson px-5 py-3 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark">
                    {{-- Ikon Feather tambah --}}
                    <x-icon name="plus" class="h-4 w-4" />
                    {{-- Teks tombol daftar UMKM --}}
                    <span>Daftarkan UMKM Anda</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Bagian daftar produk UMKM, pencarian, pemesanan WhatsApp, dan rating --}}
    <section class="bg-desa-sand py-12 sm:py-16">
        {{-- Kontainer pembatas lebar konten katalog --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Menampilkan notifikasi sukses setelah rating dikirim --}}
            @if (session('status'))
                {{-- Kotak notifikasi hijau kotak tajam --}}
                <div class="mb-6 flex items-start gap-3 border border-emerald-300 bg-emerald-50 p-4 text-sm text-emerald-900">
                    {{-- Ikon Feather centang --}}
                    <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-700" />
                    {{-- Teks pesan sukses --}}
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            {{-- Menampilkan pesan error validasi rating jika ada --}}
            @if ($errors->any())
                {{-- Kotak peringatan merah kotak tajam --}}
                <div class="mb-6 border border-rose-300 bg-rose-50 p-4 text-sm text-rose-900">
                    {{-- Teks pesan kesalahan pertama --}}
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Kotak akses mandiri pemilik UMKM menggunakan kode NIK KTP 16 digit --}}
            <div class="mb-6 border border-slate-200 border-t-2 border-t-slate-900 bg-white p-5">
                {{-- Tata letak responsif antara keterangan dan formulir masuk NIK --}}
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    {{-- Keterangan akses edit mandiri untuk pemilik UMKM --}}
                    <div>
                        {{-- Judul kotak akses pemilik UMKM --}}
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-950">Kelola Produk UMKM Saya</h2>
                        {{-- Penjelasan singkat penggunaan NIK KTP sebagai kode akses --}}
                        <p class="mt-1 text-xs text-slate-600">Sudah mendaftar? Masukkan 16 digit NIK KTP Anda untuk menambah produk, mengubah harga, atau memperbarui data usaha.</p>
                    </div>
                    {{-- Formulir masuk menggunakan 16 digit NIK KTP --}}
                    <form method="POST" action="{{ route('umkm.access') }}" class="flex w-full flex-col gap-2 sm:flex-row lg:w-auto">
                        {{-- Token keamanan CSRF --}}
                        @csrf
                        {{-- Input 16 digit NIK KTP --}}
                        <input name="nik" type="text" inputmode="numeric" pattern="[0-9]{16}" minlength="16" maxlength="16" value="{{ old('nik') }}" required placeholder="Masukkan 16 digit NIK KTP..." class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none sm:w-64">
                        {{-- Tombol masuk ke halaman kelola UMKM --}}
                        <button type="submit" class="inline-flex shrink-0 items-center justify-center gap-2 bg-slate-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-desa-crimson">
                            {{-- Ikon Feather kunci akses --}}
                            <x-icon name="lock" class="h-4 w-4" />
                            {{-- Teks tombol masuk edit UMKM --}}
                            <span>Masuk Kelola UMKM</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Baris formulir pencarian produk atau nama usaha --}}
            <form method="GET" action="{{ route('umkm.index') }}" class="mb-8 flex flex-col gap-3 border border-slate-200 bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
                {{-- Input kata kunci pencarian produk atau usaha --}}
                <div class="relative flex-1">
                    {{-- Input teks pencarian --}}
                    <input name="q" type="text" value="{{ $search }}" placeholder="Cari nama produk, deskripsi, atau nama usaha UMKM..." class="w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                </div>
                {{-- Kelompok tombol cari dan reset --}}
                <div class="flex items-center gap-2">
                    {{-- Tombol cari produk --}}
                    <button type="submit" class="inline-flex items-center gap-2 bg-desa-crimson px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark">
                        {{-- Ikon Feather pencarian --}}
                        <x-icon name="search" class="h-4 w-4" />
                        {{-- Teks tombol cari --}}
                        <span>Cari Produk</span>
                    </button>
                    {{-- Tautan reset pencarian jika sedang memfilter --}}
                    @if ($search !== '')
                        {{-- Tombol kembali ke semua produk --}}
                        <a href="{{ route('umkm.index') }}" class="border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">Reset</a>
                    @endif
                </div>
            </form>

            {{-- Grid tiga kolom produk UMKM yang sudah disetujui admin --}}
            @if ($products->isNotEmpty())
                {{-- Kontainer grid kartu produk --}}
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    {{-- Perulangan setiap produk dari UMKM berstatus disetujui --}}
                    @foreach ($products as $product)
                        {{-- Menghitung rata-rata rating produk dalam format satu angka desimal --}}
                        @php($averageRating = $product->ratings_avg_nilai ? number_format((float) $product->ratings_avg_nilai, 1) : 'Belum ada')
                        {{-- Kartu produk UMKM bersudut siku --}}
                        <article class="flex flex-col justify-between border border-slate-200 border-t-2 border-t-desa-crimson bg-white">
                            {{-- Bagian atas kartu berisi foto, detail produk, dan ulasan --}}
                            <div>
                                {{-- Bingkai foto produk atau placeholder jika belum ada foto --}}
                                <div class="h-52 w-full border-b border-slate-200 bg-slate-100">
                                    {{-- Menampilkan foto produk jika tersedia --}}
                                    @if ($product->imageUrl())
                                        {{-- Gambar foto produk --}}
                                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->nama }}" class="h-full w-full object-cover">
                                    @else
                                        {{-- Penanda kosong jika belum ada foto produk --}}
                                        <div class="flex h-full items-center justify-center text-xs font-medium text-slate-500">
                                            Belum ada foto produk
                                        </div>
                                    @endif
                                </div>

                                {{-- Konten informasi produk --}}
                                <div class="p-6">
                                    {{-- Baris badge nama usaha dan rata-rata rating --}}
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                        {{-- Nama usaha UMKM pemilik produk --}}
                                        <span class="bg-slate-900 px-2.5 py-1 font-semibold text-white">{{ $product->umkm?->nama_usaha ?? 'UMKM Desa' }}</span>
                                        {{-- Badge rating rata-rata dan jumlah ulasan --}}
                                        <span class="inline-flex items-center gap-1 border border-amber-300 bg-amber-50 px-2 py-1 font-semibold text-amber-900">
                                            {{-- Ikon Feather bintang --}}
                                            <x-icon name="star" class="h-3.5 w-3.5 text-amber-600" />
                                            {{-- Nilai rata-rata dan jumlah pemberi rating --}}
                                            <span>{{ $averageRating }} ({{ $product->ratings_count }})</span>
                                        </span>
                                    </div>

                                    {{-- Nama produk UMKM --}}
                                    <h2 class="mt-3 text-lg font-semibold text-slate-950">{{ $product->nama }}</h2>
                                    {{-- Harga satuan produk dalam format Rupiah --}}
                                    <p class="mt-1 text-base font-bold text-desa-crimson">Rp {{ number_format((int) $product->harga, 0, ',', '.') }}</p>
                                    {{-- Deskripsi produk --}}
                                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $product->deskripsi }}</p>

                                    {{-- Daftar ulasan terbaru jika sudah ada rating pembeli --}}
                                    @if ($product->ratings->isNotEmpty())
                                        {{-- Kotak ulasan pembeli terbaru --}}
                                        <div class="mt-4 border-t border-slate-100 pt-3">
                                            {{-- Judul kecil ulasan terbaru --}}
                                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Ulasan Pembeli</p>
                                            {{-- Daftar ringkas komentar terbaru --}}
                                            <div class="mt-2 space-y-1.5 text-xs text-slate-600">
                                                {{-- Perulangan ulasan --}}
                                                @foreach ($product->ratings->take(2) as $rating)
                                                    {{-- Satu baris rating dan komentar --}}
                                                    <p>
                                                        <strong class="text-slate-900">{{ $rating->nilai }}/5</strong>
                                                        @if ($rating->komentar)
                                                            <span> {{ $rating->komentar }}</span>
                                                        @endif
                                                    </p>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Bagian bawah kartu berisi tombol Pesan via WhatsApp dan form Rating --}}
                            <div class="border-t border-slate-200 bg-slate-50 p-5">
                                {{-- Tombol pemesanan langsung melalui WhatsApp penjual --}}
                                @if ($product->umkm)
                                    {{-- Tautan eksternal ke wa.me dengan teks pesanan otomatis --}}
                                    <a href="{{ $product->umkm->whatsappOrderUrl($product->nama) }}" target="_blank" rel="noopener noreferrer" class="inline-flex w-full items-center justify-center gap-2 bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800">
                                        {{-- Ikon Feather pesan WhatsApp --}}
                                        <x-icon name="message-circle" class="h-4 w-4" />
                                        {{-- Teks tombol pesan WA --}}
                                        <span>Pesan via WhatsApp</span>
                                    </a>
                                @endif

                                {{-- Formulir pemberian rating bintang 1-5 dan komentar opsional --}}
                                <form method="POST" action="{{ route('umkm.ratings.store', $product) }}" class="mt-3 space-y-2 border-t border-slate-200 pt-3">
                                    {{-- Token keamanan CSRF --}}
                                    @csrf
                                    {{-- Label kecil form rating --}}
                                    <p class="text-xs font-semibold text-slate-700">Beri Rating Produk Ini</p>
                                    {{-- Baris pilihan bintang dan tombol kirim --}}
                                    <div class="flex gap-2">
                                        {{-- Pilihan nilai rating 1 sampai 5 --}}
                                        <select name="nilai" required class="w-full border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 focus:border-desa-crimson focus:outline-none">
                                            {{-- Opsi 5 bintang --}}
                                            <option value="5">5 Bintang (Sangat Baik)</option>
                                            {{-- Opsi 4 bintang --}}
                                            <option value="4">4 Bintang (Baik)</option>
                                            {{-- Opsi 3 bintang --}}
                                            <option value="3">3 Bintang (Cukup)</option>
                                            {{-- Opsi 2 bintang --}}
                                            <option value="2">2 Bintang (Kurang)</option>
                                            {{-- Opsi 1 bintang --}}
                                            <option value="1">1 Bintang (Buruk)</option>
                                        </select>
                                        {{-- Tombol kirim rating --}}
                                        <button type="submit" class="shrink-0 bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-desa-crimson">
                                            Kirim
                                        </button>
                                    </div>
                                    {{-- Input komentar singkat opsional --}}
                                    <input name="komentar" type="text" maxlength="500" placeholder="Komentar singkat (opsional)..." class="w-full border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Navigasi paginasi halaman katalog --}}
                @if ($products->hasPages())
                    {{-- Pembungkus paginasi bawaan Laravel --}}
                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @endif
            @else
                {{-- Kotak pesan kosong jika belum ada produk UMKM yang disetujui --}}
                <div class="border border-slate-200 bg-white p-10 text-center">
                    {{-- Pesan informasi --}}
                    <p class="text-base font-semibold text-slate-900">Belum ada produk UMKM yang tampil.</p>
                    {{-- Ajakan mendaftar UMKM --}}
                    <p class="mt-1 text-sm text-slate-600">Pelaku UMKM Wanita Desa Mekarjaya dapat mendaftarkan usahanya melalui tombol di bawah ini.</p>
                    {{-- Tombol menuju formulir pendaftaran UMKM --}}
                    <a href="{{ route('umkm.create') }}" class="mt-4 inline-flex items-center gap-2 bg-desa-crimson px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark">
                        <span>Daftarkan UMKM Sekarang</span>
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
