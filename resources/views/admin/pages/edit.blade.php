{{-- Mewarisi kerangka layout panel admin yang sudah memuat sidebar tetap dan header responsif --}}
@extends('layouts.admin')

{{-- Menentukan judul tab browser untuk halaman sunting konten --}}
@section('title', 'Edit ' . strtoupper($page->slug) . ' | Desa Mekarjaya')

{{-- Menentukan judul halaman yang tampil pada header atas panel admin --}}
@section('page-title', 'Edit Halaman: ' . strtoupper($page->slug))

{{-- Menentukan subjudul singkat halaman sunting konten --}}
@section('page-subtitle', 'Perbarui judul, isi informasi, dan foto pendukung halaman publik')

{{-- Membuka blok konten utama form sunting konten halaman --}}
@section('content')
    {{-- Tombol kembali ke daftar halaman konten admin --}}
    <div class="mb-5">
        {{-- Tautan kotak kembali ke halaman daftar konten --}}
        <a href="{{ route('admin.pages.index') }}" class="inline-flex items-center gap-2 border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-900 hover:text-slate-950">
            {{-- Ikon Feather panah kiri --}}
            <x-icon name="arrow-left" class="h-3.5 w-3.5" />
            {{-- Teks tombol kembali --}}
            <span>Kembali ke Daftar Konten</span>
        </a>
    </div>

    {{-- Menampilkan kotak peringatan apabila ada validasi input atau unggahan gambar yang gagal --}}
    @if ($errors->any())
        {{-- Kotak error merah bersudut siku di atas form --}}
        <div class="mb-6 border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
            {{-- Menampilkan pesan kesalahan pertama agar mudah segera diperbaiki --}}
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Formulir sunting konten halaman menggunakan metode PUT dan enctype multipart untuk unggah gambar --}}
    <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data" class="border border-slate-200 border-t-2 border-t-desa-crimson bg-white p-6 sm:p-8">
        {{-- Menyertakan token CSRF wajib Laravel --}}
        @csrf
        {{-- Menentukan metode HTTP PUT untuk pembaruan data halaman --}}
        @method('PUT')
        {{-- Grid dua kolom pada layar lebar: kolom input teks di kiri dan pengaturan gambar di kanan --}}
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Kolom kiri (7/12) untuk input judul dan isi konten halaman --}}
            <div class="space-y-5 lg:col-span-7">
                {{-- Kelompok input judul halaman --}}
                <div>
                    {{-- Label kolom judul halaman --}}
                    <label for="judul" class="block text-sm font-medium text-slate-800">Judul Halaman</label>
                    {{-- Input teks judul yang menjaga nilai lama jika terjadi kesalahan validasi --}}
                    <input id="judul" name="judul" type="text" value="{{ old('judul', $page->judul) }}" required maxlength="150" class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">
                </div>
                {{-- Kelompok textarea isi utama konten halaman --}}
                <div>
                    {{-- Label kolom isi konten halaman --}}
                    <label for="isi" class="block text-sm font-medium text-slate-800">Isi Informasi Halaman</label>
                    {{-- Textarea tinggi yang nyaman untuk menulis beberapa paragraf informasi desa --}}
                    <textarea id="isi" name="isi" rows="12" required class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-3 text-sm leading-relaxed text-slate-900 focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">{{ old('isi', $page->isi) }}</textarea>
                    {{-- Petunjuk singkat penulisan paragraf bagi admin --}}
                    <p class="mt-1.5 text-xs text-slate-500">Gunakan baris baru (Enter) untuk memisahkan paragraf agar rapi dibaca warga.</p>
                </div>
            </div>

            {{-- Kolom kanan (5/12) untuk pratinjau gambar aktif dan unggah gambar baru --}}
            <div class="space-y-5 lg:col-span-5">
                {{-- Kotak pratinjau gambar yang sedang terpasang di halaman publik --}}
                <div>
                    {{-- Label bagian pratinjau gambar saat ini --}}
                    <p class="block text-sm font-medium text-slate-800">Gambar Saat Ini</p>
                    {{-- Memeriksa apakah halaman memiliki gambar yang tersimpan --}}
                    @if ($page->imageUrl())
                        {{-- Bingkai gambar bersudut siku menampilkan gambar aktif --}}
                        <div class="mt-1.5 border border-slate-200 bg-desa-sand">
                            {{-- Menampilkan foto saat ini dengan tinggi proporsional --}}
                            <img src="{{ $page->imageUrl() }}" alt="{{ $page->judul }}" class="h-52 w-full object-cover object-top">
                        </div>
                        {{-- Opsi centang untuk menghapus gambar aktif jika admin ingin menampilkan teks saja --}}
                        <label class="mt-3 inline-flex cursor-pointer items-center gap-2 text-xs text-slate-700">
                            {{-- Checkbox konfirmasi hapus gambar --}}
                            <input type="checkbox" name="hapus_gambar" value="1" class="h-4 w-4 border-slate-300 text-desa-crimson focus:ring-desa-crimson">
                            {{-- Keterangan fungsi checkbox hapus gambar --}}
                            <span>Hapus gambar ini (jika tidak mengunggah gambar baru)</span>
                        </label>
                    @else
                        {{-- Kotak penanda bahwa belum ada gambar aktif --}}
                        <div class="mt-1.5 flex h-44 items-center justify-center border border-dashed border-slate-300 bg-desa-sand text-xs text-slate-500">
                            Belum ada gambar terpasang
                        </div>
                    @endif
                </div>
                {{-- Kelompok input unggah gambar pengganti sesuai syarat PRD --}}
                <div>
                    {{-- Label kolom unggah file gambar --}}
                    <label for="gambar" class="block text-sm font-medium text-slate-800">Ganti Gambar (Opsional)</label>
                    {{-- Input berkas hanya menerima gambar JPG dan PNG --}}
                    <input id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 file:mr-3 file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-slate-800">
                    {{-- Aturan batas format dan ukuran berkas sesuai keamanan PRD --}}
                    <p class="mt-1.5 text-xs text-slate-500">Hanya JPG atau PNG dengan ukuran maksimal 2 MB.</p>
                </div>
                {{-- Informasi singkat mode penyimpanan gambar aktif (Supabase Storage vs cadangan lokal) --}}
                <div class="border border-slate-200 bg-slate-50 p-3.5 text-xs leading-relaxed text-slate-600">
                    {{-- Membedakan status konfigurasi Supabase Storage di environment --}}
                    @if ($usesSupabaseStorage)
                        {{-- Keterangan bila kredensial Supabase Storage sudah aktif --}}
                        Penyimpanan aktif: <strong>Supabase Storage</strong> (bucket publik).
                    @else
                        {{-- Keterangan bila menggunakan penyimpanan cadangan sementara sebelum kunci Supabase Storage diisi --}}
                        Penyimpanan saat ini memakai disk lokal sementara. Isi <code>SUPABASE_URL</code> dan <code>SUPABASE_SERVICE_ROLE_KEY</code> di <code>.env</code> untuk menyimpan ke Supabase Storage.
                    @endif
                </div>
            </div>
        </div>
        {{-- Baris tombol simpan perubahan dan lihat hasil publik di bagian bawah form --}}
        <div class="mt-8 flex flex-col items-stretch justify-end gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center">
            {{-- Tautan membuka halaman publik terkait sebelum atau sesudah menyimpan --}}
            <a href="{{ route('pages.' . $page->slug) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:border-slate-900 hover:text-slate-950">
                {{-- Ikon Feather tautan luar --}}
                <x-icon name="external-link" class="h-4 w-4" />
                {{-- Teks tombol lihat publik --}}
                <span>Lihat Halaman Publik</span>
            </a>
            {{-- Tombol simpan perubahan konten ke database --}}
            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-desa-crimson px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark">
                {{-- Ikon Feather centang simpan --}}
                <x-icon name="check" class="h-4 w-4" />
                {{-- Teks tombol simpan perubahan --}}
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>

    {{-- Bagian daftar berita atau jadwal per wilayah khusus halaman ini dengan CTA Hapus --}}
    <section class="mt-8 border border-slate-200 bg-white p-6 sm:p-8">
        {{-- Judul bagian daftar berita wilayah pada halaman edit --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
            {{-- Teks judul daftar berita --}}
            <div>
                <h2 class="text-base font-semibold text-slate-950">Berita &amp; Jadwal Per Wilayah ({{ $items->count() }})</h2>
                <p class="mt-0.5 text-xs text-slate-500">Daftar berita per Blok, RT/RW, atau Dusun untuk halaman ini. Gunakan tombol Hapus untuk menghapus konten.</p>
            </div>
        </div>

        {{-- Menampilkan daftar berita atau pesan kosong jika belum ada --}}
        @if ($items->isNotEmpty())
            {{-- Daftar vertikal item berita --}}
            <div class="mt-4 divide-y divide-slate-100">
                {{-- Perulangan setiap berita wilayah --}}
                @foreach ($items as $item)
                    {{-- Baris satu berita wilayah dengan tombol hapus --}}
                    <article class="flex flex-col gap-3 py-4 sm:flex-row sm:items-start sm:justify-between">
                        {{-- Kolom informasi berita --}}
                        <div class="space-y-1">
                            {{-- Baris badge wilayah dan tanggal kegiatan --}}
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                {{-- Badge keterangan Blok/RT-RW/Dusun --}}
                                <span class="border border-desa-crimson/30 bg-red-50 px-2 py-0.5 font-semibold text-desa-crimson">{{ $item->wilayah }}</span>
                                {{-- Tanggal kegiatan jika diisi --}}
                                @if ($item->tanggal_kegiatan)
                                    <span class="text-slate-500">{{ $item->tanggal_kegiatan->translatedFormat('d M Y') }}</span>
                                @endif
                            </div>
                            {{-- Judul berita --}}
                            <h3 class="text-sm font-semibold text-slate-950">{{ $item->judul }}</h3>
                            {{-- Ringkasan isi berita --}}
                            <p class="text-xs leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit($item->isi, 180) }}</p>
                        </div>

                        {{-- Formulir CTA Hapus berita --}}
                        <form method="POST" action="{{ route('admin.pages.items.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?');" class="shrink-0">
                            {{-- Token keamanan CSRF --}}
                            @csrf
                            {{-- Spoofing metode DELETE --}}
                            @method('DELETE')
                            {{-- Tombol CTA Hapus kotak tajam --}}
                            <button type="submit" class="inline-flex items-center gap-1.5 border border-rose-300 bg-rose-50 px-3.5 py-2 text-xs font-semibold text-rose-800 transition hover:bg-rose-100">
                                {{-- Teks tombol hapus --}}
                                <span>Hapus</span>
                            </button>
                        </form>
                    </article>
                @endforeach
            </div>
        @else
            {{-- Pesan jika belum ada berita wilayah pada halaman ini --}}
            <p class="mt-4 text-sm text-slate-500">Belum ada berita atau jadwal per wilayah untuk halaman ini.</p>
        @endif
    </section>
@endsection
