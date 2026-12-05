{{-- Mewarisi kerangka layout panel admin yang sudah memuat sidebar buka-tutup dan header responsif --}}
@extends('layouts.admin')

{{-- Menentukan judul tab browser untuk dashboard utama admin --}}
@section('title', 'Dashboard Utama | Desa Mekarjaya')

{{-- Menentukan judul halaman yang tampil pada header atas panel admin --}}
@section('page-title', 'Dashboard Utama')

{{-- Menentukan subjudul singkat halaman dashboard utama --}}
@section('page-subtitle', 'Ikhtisar layanan Desa Mekarjaya dan antrean yang perlu tindak lanjut')

{{-- Membuka blok konten utama dashboard admin --}}
@section('content')
    {{-- Grid empat kartu ringkasan bersudut siku dengan ikon Feather dan tautan ke halaman masing-masing --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Kartu ringkasan layanan">
        {{-- Melakukan perulangan untuk merender keempat kartu ringkasan dummy --}}
        @foreach ($summaryCards as $card)
            {{-- Kartu ringkasan kotak tajam dengan garis aksen atas merah tua --}}
            <div class="flex flex-col justify-between border border-slate-200 border-t-2 border-t-desa-crimson bg-white p-5">
                {{-- Bagian atas kartu berisi judul, ikon Feather, angka utama, dan keterangan --}}
                <div>
                    {{-- Baris judul metrik di kiri dan kotak ikon Feather di kanan --}}
                    <div class="flex items-center justify-between gap-2">
                        {{-- Judul metrik layanan pada bagian atas kartu --}}
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $card['title'] }}</p>
                        {{-- Kotak kecil ikon Feather untuk identitas visual setiap kartu ringkasan --}}
                        <span class="flex h-8 w-8 items-center justify-center border border-slate-200 bg-slate-50 text-desa-crimson">
                            {{-- Memanggil komponen Feather icon sesuai kategori kartu --}}
                            <x-icon :name="$card['icon']" class="h-4 w-4" />
                        </span>
                    </div>
                    {{-- Angka jumlah utama berukuran besar agar cepat dipantau admin --}}
                    <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">{{ $card['value'] }}</p>
                    {{-- Keterangan tambahan singkat di bawah angka --}}
                    <p class="mt-1 text-xs text-slate-600">{{ $card['subtitle'] }}</p>
                </div>
                {{-- Tautan cepat di bagian bawah kartu untuk langsung menuju halaman terkait --}}
                <div class="mt-4 border-t border-slate-100 pt-3">
                    {{-- Link menuju halaman laporan, booking, atau katalog publik --}}
                    <a href="{{ $card['href'] }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-desa-crimson transition hover:text-desa-crimson-dark">
                        {{-- Label aksi cepat kartu --}}
                        <span>{{ $card['cta'] }}</span>
                        {{-- Ikon Feather panah kanan --}}
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </div>
            </div>
        @endforeach
    </section>

    {{-- Grid dua kolom berisi antrean prioritas tindak lanjut dan distribusi status layanan --}}
    <section id="ringkasan-status" class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Kolom kiri (7/12) menampilkan daftar ringkas pengajuan mendesak beserta tombol ke halaman khusus --}}
        <div class="border border-slate-200 bg-white lg:col-span-7">
            {{-- Kepala panel antrean prioritas admin --}}
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                {{-- Judul dan keterangan panel antrean prioritas --}}
                <div>
                    {{-- Judul panel tugas yang perlu ditinjau admin --}}
                    <h2 class="text-base font-semibold text-slate-950">Perlu Tindak Lanjut Segera</h2>
                    {{-- Penjelasan bahwa pengelolaan lengkap tersedia di halaman Laporan dan Booking --}}
                    <p class="text-xs text-slate-500">Daftar singkat pengaduan baru dan booking yang masih menunggu keputusan</p>
                </div>
            </div>
            {{-- Daftar item prioritas dengan pemisah garis horizontal bersih --}}
            <div class="divide-y divide-slate-100">
                {{-- Melakukan perulangan untuk setiap item prioritas mendesak --}}
                @foreach ($priorityQueue as $item)
                    {{-- Baris item prioritas dengan tombol pintas di sisi kanan --}}
                    <div class="flex flex-col justify-between gap-3 px-5 py-4 sm:flex-row sm:items-center">
                        {{-- Blok keterangan jenis, judul, dan pengirim --}}
                        <div class="min-w-0">
                            {{-- Lencana kotak kategori prioritas --}}
                            <span class="inline-flex border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] font-semibold text-slate-700">
                                {{ $item['type'] }}
                            </span>
                            {{-- Ringkasan isi pengaduan atau acara booking --}}
                            <p class="mt-1.5 text-sm font-medium text-slate-950">{{ $item['title'] }}</p>
                            {{-- Nama warga pengirim dan tanggal atau jadwal --}}
                            <p class="mt-0.5 text-xs text-slate-500">{{ $item['meta'] }}</p>
                        </div>
                        {{-- Tombol pintas kotak menuju halaman tabel khusus Laporan atau Booking --}}
                        <a href="{{ $item['href'] }}" class="inline-flex shrink-0 items-center gap-1.5 border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-800 transition hover:border-desa-crimson hover:bg-desa-crimson hover:text-white">
                            {{-- Teks tombol kelola --}}
                            <span>{{ $item['actionLabel'] }}</span>
                            {{-- Ikon Feather panah kanan --}}
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Kolom kanan (5/12) menampilkan distribusi status laporan dan booking secara visual --}}
        <div class="space-y-6 lg:col-span-5">
            {{-- Melakukan perulangan untuk setiap kelompok statistik status layanan --}}
            @foreach ($statusBreakdown as $group)
                {{-- Kartu statistik distribusi status per modul layanan --}}
                <div class="border border-slate-200 bg-white p-5">
                    {{-- Baris judul kelompok layanan dan tautan buka halaman penuh --}}
                    <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                        {{-- Nama kelompok layanan dan jumlah total data --}}
                        <div>
                            {{-- Judul kelompok layanan --}}
                            <h3 class="text-sm font-semibold text-slate-950">{{ $group['group'] }}</h3>
                            {{-- Jumlah keseluruhan data pada layanan ini --}}
                            <p class="text-xs text-slate-500">Total {{ $group['total'] }} data tercatat</p>
                        </div>
                        {{-- Tautan cepat menuju halaman tabel penuh layanan terkait --}}
                        <a href="{{ $group['href'] }}" class="text-xs font-semibold text-desa-crimson hover:underline">
                            Lihat Tabel
                        </a>
                    </div>
                    {{-- Daftar batang kemajuan status untuk setiap kategori --}}
                    <div class="mt-4 space-y-3">
                        {{-- Melakukan perulangan untuk setiap status di dalam kelompok --}}
                        @foreach ($group['items'] as $statusItem)
                            {{-- Menghitung persentase lebar batang secara aman menghindari pembagian nol --}}
                            @php($percent = $group['total'] > 0 ? round(($statusItem['count'] / $group['total']) * 100) : 0)
                            {{-- Blok satu baris status dengan label, angka, dan batang proporsi --}}
                            <div>
                                {{-- Baris nama status di kiri dan jumlah data di kanan --}}
                                <div class="mb-1 flex items-center justify-between text-xs">
                                    {{-- Nama status layanan --}}
                                    <span class="font-medium text-slate-700">{{ $statusItem['label'] }}</span>
                                    {{-- Jumlah item dan persentase --}}
                                    <span class="font-semibold text-slate-950">{{ $statusItem['count'] }} ({{ $percent }}%)</span>
                                </div>
                                {{-- Wadah batang abu-abu bersudut siku penuh --}}
                                <div class="h-2 w-full bg-slate-100">
                                    {{-- Batang isi berwarna sesuai kategori status --}}
                                    <div class="h-2 {{ $statusItem['barClass'] }}" style="width: {{ $percent }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
