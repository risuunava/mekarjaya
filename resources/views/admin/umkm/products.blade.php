{{-- Mewarisi layout panel admin dengan sidebar dan header navigasi --}}
@extends('layouts.admin')

{{-- Menentukan judul tab browser untuk kelola produk UMKM --}}
@section('title', 'Produk ' . $umkm->nama_usaha . ' | Admin Desa Mekarjaya')

{{-- Menentukan judul halaman di bagian atas panel admin --}}
@section('page_title', 'Kelola Produk: ' . $umkm->nama_usaha)

{{-- Membuka blok konten utama kelola produk UMKM --}}
@section('content')
    {{-- Baris tautan kembali ke daftar UMKM dan status persetujuan usaha --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        {{-- Tombol kembali ke daftar UMKM --}}
        <a href="{{ route('admin.umkm.index') }}" class="inline-flex items-center gap-2 border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:border-slate-900 hover:text-slate-950">
            <span>Kembali ke Daftar UMKM</span>
        </a>
        {{-- Keterangan pemilik dan status UMKM --}}
        <div class="text-xs text-slate-600">
            <span>Pemilik: <strong class="text-slate-950">{{ $umkm->pemilik }}</strong></span>
            <span class="mx-2">|</span>
            <span>Status: <strong class="uppercase text-slate-950">{{ $umkm->status }}</strong></span>
        </div>
    </div>

    {{-- Menampilkan notifikasi sukses setelah menambah atau menghapus produk --}}
    @if (session('status'))
        {{-- Kotak notifikasi hijau kotak tajam --}}
        <div class="mb-6 flex items-start gap-3 border border-emerald-300 bg-emerald-50 p-4 text-sm text-emerald-900">
            {{-- Ikon Feather centang --}}
            <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-700" />
            {{-- Teks pesan sukses --}}
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Menampilkan kesalahan validasi jika ada input produk yang tidak sesuai --}}
    @if ($errors->any())
        {{-- Kotak peringatan merah kotak tajam --}}
        <div class="mb-6 border border-rose-300 bg-rose-50 p-4 text-sm text-rose-900">
            {{-- Pesan kesalahan pertama --}}
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- Tata letak dua kolom antara form tambah produk dan daftar produk aktif --}}
    <section class="grid gap-6 lg:grid-cols-12">
        {{-- Kolom kiri berisi formulir tambah produk baru --}}
        <div class="border border-slate-200 border-t-2 border-t-desa-crimson bg-white p-6 lg:col-span-5">
            {{-- Judul formulir tambah produk --}}
            <h2 class="text-base font-semibold text-slate-950">Tambah Produk Baru</h2>
            {{-- Keterangan jika UMKM belum disetujui --}}
            @if ($umkm->status !== 'disetujui')
                {{-- Peringatan bahwa produk hanya tampil di katalog publik setelah UMKM disetujui --}}
                <p class="mt-2 border border-amber-300 bg-amber-50 p-3 text-xs text-amber-900">
                    Catatan: UMKM ini berstatus <strong>{{ $umkm->status }}</strong>. Produk akan otomatis tampil di katalog publik setelah UMKM disetujui.
                </p>
            @endif

            {{-- Formulir pengiriman produk baru --}}
            <form method="POST" action="{{ route('admin.umkm.products.store', $umkm) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                {{-- Token keamanan CSRF --}}
                @csrf

                {{-- Input nama produk --}}
                <div>
                    {{-- Label nama produk --}}
                    <label for="nama" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nama Produk</label>
                    {{-- Kolom teks nama produk --}}
                    <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required maxlength="120" placeholder="Contoh: Keripik Pisang Cokelat" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                </div>

                {{-- Input harga satuan produk dalam rupiah --}}
                <div>
                    {{-- Label harga produk --}}
                    <label for="harga" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Harga (Rupiah)</label>
                    {{-- Kolom angka harga produk --}}
                    <input id="harga" name="harga" type="number" min="0" step="500" value="{{ old('harga') }}" required placeholder="Contoh: 15000" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                </div>

                {{-- Input deskripsi produk --}}
                <div>
                    {{-- Label deskripsi produk --}}
                    <label for="deskripsi" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Deskripsi Produk</label>
                    {{-- Textarea deskripsi produk --}}
                    <textarea id="deskripsi" name="deskripsi" rows="4" required maxlength="1000" placeholder="Jelaskan kemasan, berat bersih, atau keunggulan produk..." class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">{{ old('deskripsi') }}</textarea>
                </div>

                {{-- Input unggah foto produk opsional --}}
                <div>
                    {{-- Label unggah foto produk --}}
                    <label for="foto" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Foto Produk (Opsional, JPG/PNG maks 2 MB)</label>
                    {{-- Input file foto produk --}}
                    <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-xs text-slate-700">
                </div>

                {{-- Tombol simpan produk baru --}}
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 bg-desa-crimson px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark">
                    {{-- Ikon Feather tambah --}}
                    <x-icon name="plus" class="h-4 w-4" />
                    {{-- Teks tombol tambah produk --}}
                    <span>Tambah Produk</span>
                </button>
            </form>
        </div>

        {{-- Kolom kanan berisi daftar produk milik UMKM ini --}}
        <div class="border border-slate-200 bg-white p-6 lg:col-span-7">
            {{-- Judul daftar produk UMKM --}}
            <h2 class="border-b border-slate-100 pb-4 text-base font-semibold text-slate-950">Daftar Produk ({{ $products->count() }})</h2>

            {{-- Menampilkan daftar produk atau pesan kosong --}}
            @if ($products->isNotEmpty())
                {{-- Daftar vertikal produk --}}
                <div class="mt-4 divide-y divide-slate-100">
                    {{-- Perulangan setiap produk UMKM --}}
                    @foreach ($products as $product)
                        {{-- Baris satu produk --}}
                        <article class="flex flex-col gap-4 py-4 sm:flex-row sm:items-start sm:justify-between">
                            {{-- Kolom thumbnail dan detail produk --}}
                            <div class="flex gap-4">
                                {{-- Thumbnail foto produk --}}
                                <div class="h-16 w-16 shrink-0 border border-slate-200 bg-slate-100">
                                    {{-- Menampilkan foto jika tersedia --}}
                                    @if ($product->imageUrl())
                                        {{-- Gambar foto produk --}}
                                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->nama }}" class="h-full w-full object-cover">
                                    @endif
                                </div>
                                {{-- Informasi nama, harga, rating, dan deskripsi --}}
                                <div>
                                    {{-- Nama produk --}}
                                    <h3 class="text-sm font-semibold text-slate-950">{{ $product->nama }}</h3>
                                    {{-- Harga produk dalam format Rupiah --}}
                                    <p class="mt-0.5 text-xs font-bold text-desa-crimson">Rp {{ number_format((int) $product->harga, 0, ',', '.') }}</p>
                                    {{-- Ringkasan deskripsi produk --}}
                                    <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit($product->deskripsi, 140) }}</p>
                                    {{-- Informasi rata-rata rating produk --}}
                                    <p class="mt-1 text-[11px] text-slate-500">Rating: {{ $product->ratings_avg_nilai ? number_format((float) $product->ratings_avg_nilai, 1) : 'Belum ada' }} ({{ $product->ratings_count }} ulasan)</p>
                                </div>
                            </div>

                            {{-- Formulir hapus produk --}}
                            <form method="POST" action="{{ route('admin.umkm.products.destroy', [$umkm, $product]) }}" onsubmit="return confirm('Hapus produk ini?');" class="shrink-0">
                                {{-- Token keamanan CSRF --}}
                                @csrf
                                {{-- Spoofing metode DELETE --}}
                                @method('DELETE')
                                {{-- Tombol hapus produk --}}
                                <button type="submit" class="border border-rose-300 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-800 hover:bg-rose-100">
                                    Hapus
                                </button>
                            </form>
                        </article>
                    @endforeach
                </div>
            @else
                {{-- Pesan jika belum ada produk ditambahkan --}}
                <p class="mt-4 text-sm text-slate-500">Belum ada produk untuk UMKM ini. Tambahkan produk melalui formulir di samping.</p>
            @endif
        </div>
    </section>
@endsection
