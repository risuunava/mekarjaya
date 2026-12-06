{{-- Mewarisi layout utama agar halaman login tetap memiliki navbar dan footer yang konsisten --}}
@extends('layouts.app')

{{-- Menentukan judul halaman di tab browser tanpa tanda pisah panjang --}}
@section('title', 'Login Admin | Desa Mekarjaya')

{{-- Membuka bagian konten utama halaman login admin --}}
@section('content')
    {{-- Area latar lembut yang memusatkan kartu login kotak tajam di tengah layar --}}
    <section class="flex min-h-[70vh] items-center justify-center bg-desa-sand px-4 py-14 sm:px-6 lg:px-8">
        {{-- Kartu form login bersudut siku dengan garis aksen merah tua di bagian atas --}}
        <div class="w-full max-w-md border border-slate-200 border-t-4 border-t-desa-crimson bg-white p-7 sm:p-9">
            {{-- Bagian atas kartu berisi logo resmi desa dan judul login admin --}}
            <div class="text-center">
                {{-- Menampilkan logo resmi Desa Mekarjaya bersudut siku di bagian atas form login --}}
                <img src="{{ asset('images/icon.jpeg') }}" alt="Logo Desa Mekarjaya" class="mx-auto h-14 w-14 border border-slate-200 object-cover">
                {{-- Judul utama kartu login admin --}}
                <h1 class="mt-4 text-2xl font-semibold tracking-tight text-slate-950">Masuk Admin Desa</h1>
                {{-- Penjelasan singkat bahwa akun login hanya untuk admin desa, bukan warga --}}
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Halaman ini khusus perangkat Desa Mekarjaya. Warga dapat menggunakan layanan langsung dari beranda tanpa login.
                </p>
            </div>
            {{-- Menampilkan pesan status singkat setelah logout atau pengalihan sesi --}}
            @if (session('status'))
                {{-- Kotak notifikasi hijau bersudut siku untuk pesan status autentikasi --}}
                <div class="mt-6 border border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-900" role="status">
                    {{-- Mencetak pesan status dari sesi Laravel --}}
                    {{ session('status') }}
                </div>
            @endif
            {{-- Menampilkan kotak peringatan jika validasi atau kredensial login gagal --}}
            @if ($errors->any())
                {{-- Kotak peringatan merah bersudut siku agar kesalahan login langsung terlihat --}}
                <div class="mt-6 border border-red-300 bg-red-50 px-4 py-3 text-xs font-medium text-red-900" role="alert">
                    {{-- Menampilkan pesan error pertama yang terjadi saat percobaan masuk --}}
                    {{ $errors->first() }}
                </div>
            @endif
            {{-- Form autentikasi admin menggunakan metode POST dan perlindungan CSRF --}}
            <form action="{{ route('login.attempt') }}" method="POST" class="mt-7 space-y-5">
                {{-- Menyertakan token CSRF wajib Laravel untuk mencegah pengiriman form palsu --}}
                @csrf
                {{-- Kelompok input alamat email admin desa --}}
                <div>
                    {{-- Label kolom email yang terhubung dengan input lewat atribut for --}}
                    <label for="email" class="block text-sm font-medium text-slate-800">Email Admin</label>
                    {{-- Pembungkus input email agar dapat menampilkan ikon amplop Feather di sisi kiri --}}
                    <div class="relative mt-1.5">
                        {{-- Wadah ikon amplop di dalam kolom input sebelah kiri --}}
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            {{-- Memanggil ikon Feather email --}}
                            <x-icon name="mail" class="h-4 w-4" />
                        </span>
                        {{-- Input email bersudut siku yang mempertahankan isian sebelumnya saat gagal --}}
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="admin@mekarjaya.desa.id" class="block w-full border border-slate-300 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder-slate-400 transition focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">
                    </div>
                </div>
                {{-- Kelompok input kata sandi admin desa --}}
                <div>
                    {{-- Label kolom password untuk perangkat desa --}}
                    <label for="password" class="block text-sm font-medium text-slate-800">Password</label>
                    {{-- Pembungkus input password agar dapat menampilkan ikon gembok Feather di sisi kiri --}}
                    <div class="relative mt-1.5">
                        {{-- Wadah ikon gembok di dalam kolom password sebelah kiri --}}
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            {{-- Memanggil ikon Feather gembok --}}
                            <x-icon name="lock" class="h-4 w-4" />
                        </span>
                        {{-- Input password wajib diisi bertipe tersembunyi bersudut siku --}}
                        <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan password admin" class="block w-full border border-slate-300 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder-slate-400 transition focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">
                    </div>
                </div>
                {{-- Baris opsi ingat perangkat ini untuk mempertahankan sesi login admin --}}
                <div class="flex items-center justify-between text-xs text-slate-600">
                    {{-- Checkbox opsional agar sesi admin tetap masuk pada perangkat tepercaya --}}
                    <label class="inline-flex cursor-pointer items-center gap-2">
                        {{-- Kotak centang bersudut siku untuk ingat sesi saya --}}
                        <input type="checkbox" name="remember" class="h-4 w-4 border-slate-300 text-desa-crimson focus:ring-desa-crimson">
                        {{-- Label keterangan checkbox --}}
                        <span>Ingat perangkat ini</span>
                    </label>
                    {{-- Penanda koneksi aman khusus admin --}}
                    <span class="text-slate-500">Akses Terbatas</span>
                </div>
                {{-- Tombol kirim kotak tajam disertai ikon masuk Feather --}}
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 bg-desa-crimson px-4 py-3 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark">
                    {{-- Ikon Feather pintu masuk --}}
                    <x-icon name="log-in" class="h-4 w-4" />
                    {{-- Teks tombol submit login --}}
                    <span>Masuk ke Dashboard Admin</span>
                </button>
            </form>
            {{-- Kotak catatan kecil bersudut siku di bawah form untuk kembali ke layanan warga --}}
            <div class="mt-6 border border-slate-200 bg-slate-50 px-4 py-3 text-center text-xs text-slate-600">
                {{-- Tautan kembali ke beranda publik dengan ikon panah kiri --}}
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-semibold text-desa-crimson hover:underline">
                    {{-- Ikon Feather panah kiri --}}
                    <x-icon name="arrow-left" class="h-3.5 w-3.5" />
                    {{-- Teks tautan kembali ke beranda --}}
                    <span>Kembali ke Beranda Warga</span>
                </a>
            </div>
        </div>
    </section>
@endsection
