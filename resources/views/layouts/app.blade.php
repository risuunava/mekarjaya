{{-- Menentukan tipe dokumen HTML5 agar browser merender halaman dalam mode standar --}}
<!DOCTYPE html>
{{-- Membuka elemen root HTML dengan bahasa utama Bahasa Indonesia --}}
<html lang="id">
{{-- Bagian kepala dokumen untuk metadata, judul halaman, dan pemuatan aset Vite --}}
<head>
    {{-- Menentukan encoding karakter UTF-8 agar huruf dan simbol tampil benar --}}
    <meta charset="utf-8">
    {{-- Mengatur skala tampilan agar halaman responsif dan rapi di layar ponsel --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Menyertakan token CSRF Laravel agar seluruh form aman dari serangan lintas situs --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Memasang logo resmi Desa Mekarjaya sebagai ikon tab browser (favicon) --}}
    <link rel="icon" type="image/jpeg" href="{{ asset('images/icon.jpeg') }}">
    {{-- Menampilkan judul halaman dinamis dengan akhiran nama resmi Desa Mekarjaya --}}
    <title>@yield('title', 'Portal Resmi Desa Mekarjaya')</title>
    {{-- Memuat CSS Tailwind dan skrip navigasi JavaScript yang dikelola oleh Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- Tubuh halaman publik dengan latar putih bersih dan teks gelap ber-kontras tinggi --}}
<body class="min-h-screen bg-white text-slate-900 antialiased flex flex-col">
    {{-- Menyisipkan bilah navigasi atas yang konsisten di seluruh halaman warga --}}
    @include('partials.navbar')
    {{-- Area konten utama yang meluas mengisi tinggi layar agar footer selalu berada di bawah --}}
    <main class="flex-1">
        {{-- Slot konten spesifik masing-masing halaman yang memakai layout ini --}}
        @yield('content')
    </main>
    {{-- Menyisipkan footer institusional lengkap di bagian paling bawah halaman --}}
    @include('partials.footer')
</body>
</html>
