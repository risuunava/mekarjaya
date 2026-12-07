{{-- Mewarisi kerangka layout publik utama yang sudah memiliki navbar dan footer --}}
@extends('layouts.app')

{{-- Menentukan judul tab browser untuk halaman pengaduan masyarakat --}}
@section('title', 'Pengaduan Masyarakat | Desa Mekarjaya')

{{-- Membuka blok konten utama form pengaduan warga --}}
@section('content')
    {{-- Bagian kepala halaman pengaduan berwarna gelap dengan garis aksen merah tua --}}
    <section class="border-b border-slate-200 bg-slate-950 text-white">
        {{-- Kontainer pembatas lebar header halaman pengaduan --}}
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            {{-- Breadcrumb navigasi kembali ke beranda --}}
            <nav class="flex items-center gap-2 text-xs text-slate-400" aria-label="Breadcrumb">
                {{-- Tautan ke halaman beranda --}}
                <a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a>
                {{-- Pemisah hierarki rute --}}
                <span>/</span>
                {{-- Nama halaman aktif --}}
                <span class="font-medium text-slate-200">Pengaduan Masyarakat</span>
            </nav>
            {{-- Blok judul halaman pengaduan dengan garis tepi merah tua --}}
            <div class="mt-5 max-w-2xl border-l-4 border-desa-crimson pl-5">
                {{-- Label keterangan layanan warga tanpa login --}}
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-300">
                    Layanan Warga Tanpa Login
                </p>
                {{-- Judul utama halaman form pengaduan --}}
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-white sm:text-4xl">
                    Sampaikan Pengaduan Masyarakat
                </h1>
                {{-- Penjelasan singkat fungsi form dan keamanan privasi KTP warga --}}
                <p class="mt-3 text-sm leading-relaxed text-slate-300 sm:text-base">
                    Laporkan keluhan fasilitas umum, jalan, penerangan, atau pelayanan desa secara langsung tanpa perlu membuat akun.
                </p>
            </div>
        </div>
    </section>

    {{-- Bagian formulir pengaduan dan panel panduan privasi data --}}
    <section class="bg-desa-sand py-12 sm:py-16">
        {{-- Kontainer pembatas lebar form dan panduan --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Grid dua kolom responsif: formulir utama di kiri dan catatan keamanan di kanan --}}
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                {{-- Kolom utama formulir pengiriman pengaduan warga --}}
                <div class="lg:col-span-8">
                    {{-- Menampilkan banner hijau apabila pengaduan warga berhasil dikirim --}}
                    @if (session('status'))
                        {{-- Kotak notifikasi sukses bersudut siku dengan ikon centang Feather --}}
                        <div class="mb-6 flex items-start gap-3 border border-emerald-300 bg-emerald-50 p-4 text-sm font-medium text-emerald-900" role="status">
                            {{-- Ikon Feather centang --}}
                            <x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-700" />
                            {{-- Pesan konfirmasi pengiriman pengaduan --}}
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    {{-- Menampilkan kotak peringatan apabila validasi atau batas spam terpicu --}}
                    @if ($errors->any())
                        {{-- Kotak error merah bersudut siku di atas form --}}
                        <div class="mb-6 border border-red-300 bg-red-50 p-4 text-sm text-red-900" role="alert">
                            {{-- Judul singkat kotak peringatan --}}
                            <p class="font-semibold">Mohon periksa kembali isian Anda:</p>
                            {{-- Daftar pesan error validasi agar warga tahu bagian yang perlu diperbaiki --}}
                            <ul class="mt-2 list-disc space-y-1 pl-5 text-xs">
                                {{-- Melakukan perulangan untuk setiap pesan kesalahan --}}
                                @foreach ($errors->all() as $error)
                                    {{-- Mencetak satu pesan kesalahan --}}
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Formulir pengiriman pengaduan dengan metode POST, CSRF, dan unggahan berkas --}}
                    <form action="{{ route('complaints.store') }}" method="POST" enctype="multipart/form-data" class="border border-slate-200 border-t-4 border-t-desa-crimson bg-white p-6 sm:p-8">
                        {{-- Menyertakan token CSRF wajib Laravel --}}
                        @csrf
                        {{-- Judul bagian isi formulir --}}
                        <h2 class="text-lg font-semibold text-slate-950">Identitas Pelapor &amp; Isi Aduan</h2>
                        {{-- Keterangan ringkas pengisian kolom wajib --}}
                        <p class="mt-1 text-xs text-slate-500">Semua kolom bertanda wajib diisi agar petugas dapat menindaklanjuti laporan Anda.</p>

                        {{-- Kelompok input form tersusun rapi secara vertikal --}}
                        <div class="mt-6 space-y-5">
                            {{-- Grid dua kolom untuk nama lengkap dan nomor WhatsApp pelapor --}}
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                {{-- Kolom input nama lengkap warga --}}
                                <div>
                                    {{-- Label kolom nama lengkap --}}
                                    <label for="nama" class="block text-sm font-medium text-slate-800">Nama Lengkap</label>
                                    {{-- Input teks nama dengan nilai lama terjaga bila validasi gagal --}}
                                    <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required maxlength="100" placeholder="Contoh: Ahmad Supriadi" class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">
                                </div>
                                {{-- Kolom input nomor WhatsApp aktif --}}
                                <div>
                                    {{-- Label kolom nomor WhatsApp --}}
                                    <label for="wa" class="block text-sm font-medium text-slate-800">Nomor WhatsApp</label>
                                    {{-- Input nomor telepon/WhatsApp untuk konfirmasi tindak lanjut --}}
                                    <input id="wa" name="wa" type="text" value="{{ old('wa') }}" required maxlength="20" placeholder="Contoh: 081234567890" class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">
                                </div>
                            </div>

                            {{-- Kolom input alamat domisili di desa --}}
                            <div>
                                {{-- Label kolom alamat --}}
                                <label for="alamat" class="block text-sm font-medium text-slate-800">Alamat Lengkap (RT / RW / Dusun)</label>
                                {{-- Input teks alamat pelapor --}}
                                <input id="alamat" name="alamat" type="text" value="{{ old('alamat') }}" required maxlength="255" placeholder="Contoh: RT 03 / RW 01, Dusun Krajan, Desa Mekarjaya" class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">
                            </div>

                            {{-- Kolom unggah foto KTP ke bucket privat --}}
                            <div>
                                {{-- Label kolom unggah foto KTP --}}
                                <label for="ktp" class="block text-sm font-medium text-slate-800">Foto KTP (Untuk Verifikasi Warga)</label>
                                {{-- Input unggah file khusus gambar JPG atau PNG --}}
                                <input id="ktp" name="ktp" type="file" required accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 file:mr-3 file:border-0 file:bg-slate-900 file:px-3 py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-slate-800">
                                {{-- Keterangan batas ukuran dan keamanan demo dengan KTP dummy --}}
                                <p class="mt-1.5 text-xs text-slate-500">Hanya format JPG atau PNG, maksimal 2 MB. Untuk demo atau uji coba gunakan gambar KTP dummy.</p>
                            </div>

                            {{-- Kolom textarea isi pengaduan masyarakat --}}
                            <div>
                                {{-- Label kolom isi pengaduan --}}
                                <label for="isi" class="block text-sm font-medium text-slate-800">Isi Pengaduan</label>
                                {{-- Textarea keluhan atau laporan warga --}}
                                <textarea id="isi" name="isi" rows="6" required maxlength="3000" placeholder="Jelaskan lokasi dan kejadian yang ingin dilaporkan secara singkat dan jelas..." class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-3 text-sm leading-relaxed text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">{{ old('isi') }}</textarea>
                            </div>

                            {{-- Kotak pernyataan persetujuan penggunaan data pribadi wajib PRD --}}
                            <div class="border border-slate-200 bg-slate-50 p-4">
                                {{-- Label pembungkus checkbox persetujuan data --}}
                                <label for="persetujuan" class="flex cursor-pointer items-start gap-3 text-xs leading-relaxed text-slate-700 sm:text-sm">
                                    {{-- Checkbox persetujuan penggunaan data bersudut siku --}}
                                    <input id="persetujuan" name="persetujuan" type="checkbox" value="1" @checked(old('persetujuan')) required class="mt-0.5 h-4 w-4 shrink-0 border-slate-300 text-desa-crimson focus:ring-desa-crimson">
                                    {{-- Kalimat persetujuan penggunaan data sesuai ketentuan keamanan PRD --}}
                                    <span>
                                        Saya menyetujui penggunaan data diri dan foto KTP ini oleh Pemerintah Desa Mekarjaya untuk keperluan verifikasi serta tindak lanjut pengaduan masyarakat.
                                    </span>
                                </label>
                            </div>

                            {{-- Baris tombol kirim pengaduan warga --}}
                            <div class="pt-2">
                                {{-- Tombol kirim kotak tajam berwarna merah tua --}}
                                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 bg-desa-crimson px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark sm:w-auto">
                                    {{-- Ikon Feather balon pesan --}}
                                    <x-icon name="message-square" class="h-4 w-4" />
                                    {{-- Teks tombol kirim pengaduan --}}
                                    <span>Kirim Pengaduan</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Kolom samping berisi fitur cek status laporan, keamanan KTP, dan alur tindak lanjut --}}
                <aside class="space-y-6 lg:col-span-4">
                    {{-- Kotak fitur cek status laporan menggunakan nomor referensi # --}}
                    <div class="border border-slate-200 border-t-2 border-t-desa-crimson bg-white p-6">
                        {{-- Baris ikon pencarian Feather dan judul cek laporan --}}
                        <div class="flex items-center gap-2.5">
                            {{-- Ikon Feather pencarian --}}
                            <x-icon name="search" class="h-4 w-4 text-desa-crimson" />
                            {{-- Judul kotak cek status laporan --}}
                            <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-950">Cek Status Laporan</h2>
                        </div>
                        {{-- Penjelasan singkat cara mengecek status pengaduan --}}
                        <p class="mt-2 text-xs text-slate-500">Masukkan angka nomor referensi pengaduan Anda (contoh: 12 atau #12) untuk melihat status penanganan.</p>

                        {{-- Formulir pencarian status laporan via GET --}}
                        <form method="GET" action="{{ route('complaints.create') }}" class="mt-4 flex gap-2">
                            {{-- Input nomor referensi laporan --}}
                            <input name="kode" type="text" value="{{ $checkedCode ?? '' }}" placeholder="Contoh: 12" class="w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                            {{-- Tombol kirim pencarian status --}}
                            <button type="submit" class="shrink-0 bg-desa-crimson px-4 py-2 text-xs font-semibold text-white transition hover:bg-desa-crimson-dark">
                                Cek
                            </button>
                        </form>

                        {{-- Menampilkan hasil pencarian status laporan jika warga sudah memasukkan kode --}}
                        @if (!empty($checkedCode))
                            {{-- Kotak hasil pencarian laporan --}}
                            <div class="mt-4 border border-slate-200 bg-slate-50 p-4 text-xs">
                                {{-- Jika laporan dengan nomor referensi tersebut ditemukan --}}
                                @if ($checkedComplaint)
                                    {{-- Menentukan warna badge sesuai status laporan --}}
                                    @php
                                        // Memilih kelas warna badge berdasarkan status baru, diproses, atau selesai
                                        $complaintBadge = match ($checkedComplaint->status) {
                                            'selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                            'diproses' => 'bg-blue-50 text-blue-800 border-blue-200',
                                            default => 'bg-amber-50 text-amber-800 border-amber-200',
                                        };
                                    @endphp
                                    {{-- Baris nomor referensi dan badge status --}}
                                    <div class="flex items-center justify-between gap-2">
                                        {{-- Nomor referensi laporan --}}
                                        <span class="font-semibold text-slate-950">Laporan #{{ $checkedComplaint->id }}</span>
                                        {{-- Badge status penanganan --}}
                                        <span class="border px-2 py-0.5 text-[11px] font-semibold uppercase {{ $complaintBadge }}">{{ $checkedComplaint->status }}</span>
                                    </div>
                                    {{-- Tanggal masuk laporan --}}
                                    <p class="mt-1.5 text-slate-500">Dikirim: {{ $checkedComplaint->created_at?->translatedFormat('d M Y H:i') }}</p>
                                    {{-- Ringkasan isi laporan tanpa menampilkan data pribadi pelapor --}}
                                    <p class="mt-2 leading-relaxed text-slate-700">{{ \Illuminate\Support\Str::limit($checkedComplaint->isi, 120) }}</p>
                                @else
                                    {{-- Pesan jika nomor referensi laporan tidak ditemukan --}}
                                    <p class="font-medium text-rose-700">Laporan dengan nomor #{{ $checkedCode }} tidak ditemukan. Periksa kembali angka referensi Anda.</p>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- Kotak penjelasan keamanan foto KTP warga --}}
                    <div class="border border-slate-200 border-t-2 border-t-slate-900 bg-white p-6">
                        {{-- Baris ikon gembok Feather dan judul keamanan data --}}
                        <div class="flex items-center gap-2.5">
                            {{-- Ikon Feather gembok keamanan --}}
                            <x-icon name="lock" class="h-4 w-4 text-desa-crimson" />
                            {{-- Judul kotak keamanan privasi KTP --}}
                            <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-950">Keamanan Foto KTP</h2>
                        </div>
                        {{-- Daftar poin jaminan privasi sesuai PRD --}}
                        <ul class="mt-4 space-y-2.5 text-sm leading-relaxed text-slate-600">
                            {{-- Penjelasan penyimpanan tertutup di bucket privat --}}
                            <li>Foto KTP disimpan di ruang privat dan tidak dapat diakses oleh publik.</li>
                            {{-- Penjelasan akses admin berdurasi singkat --}}
                            <li>Hanya admin desa terautentikasi yang dapat membuka KTP lewat tautan berdurasi singkat.</li>
                            {{-- Penjelasan pembatasan spam form --}}
                            <li>Pengiriman form dibatasi per perangkat untuk mencegah laporan spam.</li>
                        </ul>
                    </div>

                    {{-- Kotak alur status penanganan aduan oleh admin desa --}}
                    <div class="border border-slate-200 bg-white p-6">
                        {{-- Judul kotak tahapan status pengaduan --}}
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-950">Tahapan Penanganan</h2>
                        {{-- Penjelasan tiga status baku pengaduan sesuai PRD --}}
                        <div class="mt-4 space-y-3 text-sm text-slate-600">
                            {{-- Keterangan status Baru --}}
                            <p><strong class="text-slate-950">1. Baru:</strong> Laporan telah masuk dan menunggu pemeriksaan perangkat desa.</p>
                            {{-- Keterangan status Diproses --}}
                            <p><strong class="text-slate-950">2. Diproses:</strong> Petugas desa sedang menindaklanjuti atau meninjau lokasi.</p>
                            {{-- Keterangan status Selesai --}}
                            <p><strong class="text-slate-950">3. Selesai:</strong> Laporan telah tuntas ditangani.</p>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
