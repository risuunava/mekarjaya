{{-- Mewarisi kerangka layout publik utama yang sudah memiliki navbar dan footer --}}
@extends('layouts.app')

{{-- Menentukan judul tab browser untuk halaman pendaftaran UMKM Wanita --}}
@section('title', 'Daftar UMKM Wanita | Desa Mekarjaya')

{{-- Membuka blok konten utama halaman pendaftaran UMKM --}}
@section('content')
    {{-- Bagian kepala halaman berwarna gelap tegas dengan garis aksen merah tua --}}
    <section class="border-b border-slate-200 bg-slate-950 text-white">
        {{-- Kontainer pembatas lebar header halaman pendaftaran UMKM --}}
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            {{-- Breadcrumb navigasi kembali ke beranda dan katalog UMKM --}}
            <nav class="flex items-center gap-2 text-xs text-slate-400" aria-label="Breadcrumb">
                {{-- Tautan kembali ke beranda --}}
                <a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a>
                {{-- Pemisah hierarki rute --}}
                <span>/</span>
                {{-- Tautan menuju katalog UMKM --}}
                <a href="{{ route('umkm.index') }}" class="transition hover:text-white">UMKM Wanita</a>
                {{-- Pemisah hierarki rute --}}
                <span>/</span>
                {{-- Nama halaman aktif --}}
                <span class="font-medium text-slate-200">Daftar UMKM</span>
            </nav>
            {{-- Blok judul halaman dengan garis tepi merah tua --}}
            <div class="mt-5 max-w-2xl border-l-4 border-desa-crimson pl-5">
                {{-- Label kategori layanan ekonomi warga --}}
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-300">Pemberdayaan Ekonomi Warga</p>
                {{-- Judul utama halaman pendaftaran UMKM Wanita --}}
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-white sm:text-4xl">Pendaftaran UMKM Wanita Desa Mekarjaya</h1>
                {{-- Penjelasan singkat agar pelaku usaha perempuan dapat mendaftar tanpa login --}}
                <p class="mt-3 text-sm leading-relaxed text-slate-300 sm:text-base">
                    Daftarkan usaha kuliner, kerajinan, atau produk unggulan Anda tanpa perlu membuat akun. Setelah disetujui admin desa, produk Anda dapat tampil di katalog resmi portal desa.
                </p>
            </div>
        </div>
    </section>

    {{-- Bagian formulir pendaftaran UMKM dan informasi alur verifikasi --}}
    <section class="bg-desa-sand py-12 sm:py-16">
        {{-- Kontainer utama pembatas lebar formulir --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Tata letak dua kolom responsif antara formulir dan panel samping --}}
            <div class="grid gap-8 lg:grid-cols-12">
                {{-- Kolom kiri berisi formulir pendaftaran UMKM Wanita --}}
                <div class="border border-slate-200 border-t-2 border-t-desa-crimson bg-white p-6 sm:p-8 lg:col-span-8">
                    {{-- Menampilkan notifikasi sukses setelah pendaftaran berhasil dikirim --}}
                    @if (session('status'))
                        {{-- Kotak notifikasi hijau kotak tajam --}}
                        <div class="mb-6 flex items-start gap-3 border border-emerald-300 bg-emerald-50 p-4 text-sm text-emerald-900">
                            {{-- Ikon Feather centang sukses --}}
                            <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-700" />
                            {{-- Teks pesan sukses dari controller --}}
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    {{-- Menampilkan ringkasan kesalahan validasi apabila ada kolom yang belum sesuai --}}
                    @if ($errors->any())
                        {{-- Kotak peringatan kesalahan merah kotak tajam --}}
                        <div class="mb-6 border border-rose-300 bg-rose-50 p-4 text-sm text-rose-900">
                            {{-- Judul kotak kesalahan --}}
                            <p class="font-semibold">Periksa kembali data pendaftaran Anda:</p>
                            {{-- Daftar pesan kesalahan --}}
                            <ul class="mt-2 list-disc pl-5 text-xs leading-relaxed">
                                {{-- Perulangan setiap pesan error --}}
                                @foreach ($errors->all() as $error)
                                    {{-- Satu baris pesan error --}}
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Judul formulir pendaftaran UMKM --}}
                    <h2 class="text-lg font-semibold text-slate-950">Formulir Pendaftaran Usaha</h2>
                    {{-- Penjelasan singkat pengisian formulir --}}
                    <p class="mt-1 text-sm text-slate-600">Lengkapi data pemilik usaha dan unggah foto KTP untuk proses verifikasi perangkat desa.</p>

                    {{-- Formulir pengiriman pendaftaran UMKM dengan unggahan foto KTP --}}
                    <form method="POST" action="{{ route('umkm.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
                        {{-- Token keamanan CSRF Laravel --}}
                        @csrf

                        {{-- Baris dua kolom untuk nama pemilik dan nama usaha --}}
                        <div class="grid gap-5 sm:grid-cols-2">
                            {{-- Kolom nama pemilik usaha --}}
                            <div>
                                {{-- Label nama pemilik --}}
                                <label for="pemilik" class="block text-sm font-medium text-slate-800">Nama Pemilik Usaha</label>
                                {{-- Input teks nama pemilik --}}
                                <input id="pemilik" name="pemilik" type="text" value="{{ old('pemilik') }}" required maxlength="100" placeholder="Contoh: Ibu Siti Aminah" class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                            </div>
                            {{-- Kolom nama usaha UMKM --}}
                            <div>
                                {{-- Label nama usaha --}}
                                <label for="nama_usaha" class="block text-sm font-medium text-slate-800">Nama Usaha / Toko</label>
                                {{-- Input teks nama usaha --}}
                                <input id="nama_usaha" name="nama_usaha" type="text" value="{{ old('nama_usaha') }}" required maxlength="120" placeholder="Contoh: Dapur Kue Melati" class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                            </div>
                        </div>

                        {{-- Kolom wajib NIK KTP 16 digit sebagai kode akses edit produk --}}
                        <div>
                            {{-- Label NIK KTP --}}
                            <label for="nik" class="block text-sm font-medium text-slate-800">NIK KTP Pemilik (16 Digit)</label>
                            {{-- Input 16 digit angka NIK --}}
                            <input id="nik" name="nik" type="text" inputmode="numeric" pattern="[0-9]{16}" minlength="16" maxlength="16" value="{{ old('nik') }}" required placeholder="Contoh: 3212012345670001" class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                            {{-- Keterangan fungsi NIK sebagai kode akses edit UMKM --}}
                            <p class="mt-1 text-xs text-slate-500">Wajib diisi 16 digit angka. NIK ini akan menjadi kode akses Anda untuk menambah atau mengubah harga dan produk di halaman UMKM.</p>
                        </div>

                        {{-- Kolom nomor WhatsApp penjual --}}
                        <div>
                            {{-- Label nomor WhatsApp --}}
                            <label for="wa" class="block text-sm font-medium text-slate-800">Nomor WhatsApp Penjual</label>
                            {{-- Input nomor WhatsApp --}}
                            <input id="wa" name="wa" type="text" value="{{ old('wa') }}" required maxlength="20" placeholder="Contoh: 081234567890" class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                            {{-- Keterangan penggunaan nomor WA untuk tombol pesan pembeli --}}
                            <p class="mt-1 text-xs text-slate-500">Nomor ini akan digunakan untuk tombol Pesan via WhatsApp pada katalog produk Anda.</p>
                        </div>

                        {{-- Kolom alamat tempat usaha --}}
                        <div>
                            {{-- Label alamat usaha --}}
                            <label for="alamat" class="block text-sm font-medium text-slate-800">Alamat Lengkap Usaha (RT / RW / Dusun)</label>
                            {{-- Input alamat usaha --}}
                            <input id="alamat" name="alamat" type="text" value="{{ old('alamat') }}" required maxlength="255" placeholder="Contoh: RT 03 / RW 02, Dusun Krajan, Desa Mekarjaya" class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                        </div>

                        {{-- Kolom unggah foto KTP ke bucket privat --}}
                        <div>
                            {{-- Label foto KTP --}}
                            <label for="ktp" class="block text-sm font-medium text-slate-800">Foto KTP Pemilik Usaha</label>
                            {{-- Input unggah file JPG/PNG --}}
                            <input id="ktp" name="ktp" type="file" required accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 file:mr-3 file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-slate-800">
                            {{-- Keterangan batas ukuran dan keamanan demo --}}
                            <p class="mt-1.5 text-xs text-slate-500">Hanya format JPG atau PNG, maksimal 2 MB. Untuk demo atau uji coba gunakan gambar KTP dummy.</p>
                        </div>

                        {{-- Kotak pernyataan persetujuan penggunaan data pribadi wajib PRD --}}
                        <div class="border border-slate-200 bg-slate-50 p-4">
                            {{-- Label pembungkus checkbox persetujuan --}}
                            <label for="persetujuan" class="flex cursor-pointer items-start gap-3 text-xs leading-relaxed text-slate-700 sm:text-sm">
                                {{-- Checkbox persetujuan penggunaan data --}}
                                <input id="persetujuan" name="persetujuan" type="checkbox" value="1" @checked(old('persetujuan')) required class="mt-0.5 h-4 w-4 shrink-0 border-slate-300 text-desa-crimson focus:ring-desa-crimson">
                                {{-- Kalimat persetujuan sesuai ketentuan keamanan PRD --}}
                                <span>
                                    Saya menyetujui penggunaan data usaha dan foto KTP ini oleh Pemerintah Desa Mekarjaya untuk keperluan verifikasi UMKM Wanita serta penayangan nomor WhatsApp usaha di katalog publik setelah disetujui.
                                </span>
                            </label>
                        </div>

                        {{-- Baris tombol kirim pendaftaran dan tautan lihat katalog --}}
                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            {{-- Tombol kirim pendaftaran UMKM --}}
                            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-desa-crimson px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark">
                                {{-- Ikon Feather tas belanja --}}
                                <x-icon name="shopping-bag" class="h-4 w-4" />
                                {{-- Teks tombol daftar UMKM --}}
                                <span>Kirim Pendaftaran UMKM</span>
                            </button>
                            {{-- Tautan melihat katalog UMKM publik --}}
                            <a href="{{ route('umkm.index') }}" class="inline-flex items-center justify-center gap-2 border border-slate-300 bg-white px-5 py-3.5 text-sm font-medium text-slate-700 transition hover:border-slate-900 hover:text-slate-950">
                                <span>Lihat Katalog UMKM</span>
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Kolom samping berisi informasi alur verifikasi dan keamanan KTP --}}
                <aside class="space-y-6 lg:col-span-4">
                    {{-- Kotak alur verifikasi pendaftaran UMKM --}}
                    <div class="border border-slate-200 border-t-2 border-t-slate-900 bg-white p-6">
                        {{-- Judul kotak alur pendaftaran --}}
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-950">Alur Verifikasi UMKM</h2>
                        {{-- Daftar tahapan pendaftaran hingga tayang --}}
                        <div class="mt-4 space-y-3 text-sm text-slate-600">
                            {{-- Tahap 1 kirim pendaftaran --}}
                            <p><strong class="text-slate-950">1. Kirim Data:</strong> Isi formulir tanpa perlu login warga.</p>
                            {{-- Tahap 2 pemeriksaan admin --}}
                            <p><strong class="text-slate-950">2. Verifikasi Admin:</strong> Perangkat desa memeriksa kelayakan usaha dan KTP.</p>
                            {{-- Tahap 3 tayang di katalog --}}
                            <p><strong class="text-slate-950">3. Tayang di Katalog:</strong> Produk usaha Anda tampil di portal desa dengan tombol pesan WhatsApp.</p>
                        </div>
                    </div>

                    {{-- Kotak penjelasan keamanan foto KTP pendaftar --}}
                    <div class="border border-slate-200 bg-white p-6">
                        {{-- Baris ikon gembok Feather dan judul keamanan KTP --}}
                        <div class="flex items-center gap-2.5">
                            {{-- Ikon Feather gembok --}}
                            <x-icon name="lock" class="h-4 w-4 text-desa-crimson" />
                            {{-- Judul keamanan KTP --}}
                            <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-950">Keamanan Foto KTP</h2>
                        </div>
                        {{-- Keterangan penyimpanan privat foto KTP --}}
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Foto KTP pendaftar disimpan di ruang privat, dikompres otomatis, dan hanya dapat dilihat admin desa lewat tautan berdurasi singkat.
                        </p>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
