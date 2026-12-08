{{-- Mewarisi kerangka layout publik utama yang sudah memiliki navbar dan footer --}}
@extends('layouts.app')

{{-- Menentukan judul tab browser tanpa tanda pisah panjang sesuai arahan desain --}}
@section('title', 'Desa Mekarjaya | Portal Resmi & Layanan Masyarakat')

{{-- Membuka blok konten utama yang akan disisipkan ke dalam <main> layout --}}
@section('content')
    {{-- Section hero besar dengan foto asli Kantor Desa Mekarjaya dan tata letak tajam tanpa radius --}}
    <section class="relative isolate overflow-hidden bg-slate-950 text-white">
        {{-- Menampilkan foto kantor desa dari folder public/images/hero.jpeg sebagai latar penuh --}}
        <img src="{{ asset('images/hero.jpeg') }}" alt="Kantor Pemerintah Desa Mekarjaya" class="absolute inset-0 -z-20 h-full w-full object-cover object-center">
        {{-- Lapisan gradien gelap dari kiri ke kanan agar tulisan hero terbaca jelas di desktop maupun ponsel --}}
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-slate-950/90 via-slate-950/70 to-slate-950/35"></div>
        {{-- Lapisan gradien tambahan dari bawah agar batas antara foto hero dan bagian statistik terasa halus --}}
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-slate-950/80 via-transparent to-slate-950/30"></div>
        {{-- Kontainer pembatas lebar konten hero dengan ruang vertikal yang lega --}}
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 sm:py-28 lg:px-8 lg:py-36">
            {{-- Pembatas lebar teks hero dengan garis aksen vertikal merah tua di sisi kiri --}}
            <div class="max-w-2xl space-y-6 border-l-4 border-desa-crimson pl-5 sm:pl-7">
                {{-- Label teks singkat pemerintah desa tanpa badge berkedip atau tanda titik --}}
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-200">
                    Pemerintah Desa Mekarjaya
                </p>
                {{-- Judul utama hero berukuran besar dan tegas --}}
                <h1 class="text-3xl font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl lg:leading-[1.1]">
                    Melayani Warga Mekarjaya Lebih Cepat, Terbuka, dan Terpadu.
                </h1>
                {{-- Paragraf pengantar singkat tentang fungsi utama website desa --}}
                <p class="text-base leading-relaxed text-slate-200 sm:text-lg">
                    Akses profil desa, informasi PKK dan Posyandu, kirim pengaduan warga, ajukan booking lapangan atau aula, serta dukung produk UMKM Wanita Desa Mekarjaya dari satu tempat.
                </p>
                {{-- Kelompok tombol ajakan utama bersudut siku dengan Feather icon --}}
                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
                    {{-- Tombol utama kotak berwarna merah tua mengarah ke daftar layanan warga --}}
                    <a href="#layanan" class="inline-flex items-center justify-center gap-2 bg-desa-crimson px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark">
                        {{-- Teks ajakan layanan warga --}}
                        <span>Jelajahi Layanan Warga</span>
                        {{-- Ikon Feather panah kanan --}}
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    {{-- Tombol sekunder kotak transparan mengarah ke cuplikan katalog UMKM Wanita --}}
                    <a href="#umkm" class="inline-flex items-center justify-center gap-2 border border-white/40 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/20">
                        {{-- Ikon Feather tas belanja produk UMKM --}}
                        <x-icon name="shopping-bag" class="h-4 w-4" />
                        {{-- Teks tombol katalog UMKM --}}
                        <span>Lihat Katalog UMKM</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Section angka statistik desa bergaya grid arsitektural tajam tanpa sudut membulat --}}
    <section id="profil-desa" class="border-b border-slate-200 bg-white py-16 sm:py-20 lg:py-24">
        {{-- Kontainer pembatas lebar konten statistik dan profil singkat desa --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Baris pengantar di atas grid statistik desa --}}
            <div class="flex flex-col justify-between gap-4 pb-8 lg:flex-row lg:items-end">
                {{-- Kolom kiri judul bagian statistik desa --}}
                <div>
                    {{-- Label kategori kecil berwarna merah tua --}}
                    <p class="text-xs font-semibold uppercase tracking-widest text-desa-crimson">Sekilas Desa Mekarjaya</p>
                    {{-- Judul section profil dan angka statistik --}}
                    <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl">
                        Potret Singkat Wilayah &amp; Masyarakat
                    </h2>
                </div>
                {{-- Penjelasan singkat di sisi kanan tentang transparansi data desa --}}
                <p class="max-w-xl text-sm leading-relaxed text-slate-600">
                    Desa Mekarjaya terus mendorong keterbukaan informasi dan kemudahan pelayanan publik agar warga dapat mengakses layanan desa kapan saja melalui ponsel.
                </p>
            </div>
            {{-- Grid empat kolom terhubung garis tegas tanpa radius seperti gaya editorial korporasi --}}
            <div class="grid grid-cols-1 divide-y divide-slate-200 border border-slate-200 bg-desa-sand sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
                {{-- Melakukan perulangan untuk merender setiap item statistik dari controller --}}
                @foreach ($stats as $stat)
                    {{-- Sel statistik dengan ikon Feather dan garis aksen atas tipis saat diarahkan kursor --}}
                    <div class="border-t-2 border-t-transparent p-7 transition hover:border-t-desa-crimson hover:bg-white sm:border-b lg:border-b-0">
                        {{-- Kotak ikon Feather untuk membedakan tiap metrik statistik --}}
                        <div class="mb-4 inline-flex h-10 w-10 items-center justify-center border border-slate-200 bg-white text-desa-crimson">
                            {{-- Memanggil komponen Feather icon sesuai data statistik --}}
                            <x-icon :name="$stat['icon']" class="h-5 w-5" />
                        </div>
                        {{-- Angka statistik berukuran besar agar langsung terbaca saat memindai halaman --}}
                        <p class="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">{{ $stat['value'] }}</p>
                        {{-- Nama metrik statistik desa --}}
                        <p class="mt-2 text-sm font-semibold text-slate-800">{{ $stat['label'] }}</p>
                        {{-- Keterangan tambahan singkat di bawah nama metrik --}}
                        <p class="mt-1 text-xs text-slate-500">{{ $stat['note'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section layanan utama warga yang dirancang lega dengan kartu bersudut siku --}}
    <section id="layanan" class="bg-desa-sand py-16 sm:py-20 lg:py-24">
        {{-- Kontainer pembatas lebar daftar kartu layanan warga --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Blok judul section layanan warga --}}
            <div class="max-w-2xl">
                {{-- Label kecil kategori layanan --}}
                <p class="text-xs font-semibold uppercase tracking-widest text-desa-crimson">Layanan Terpadu</p>
                {{-- Judul utama bagian kartu layanan warga --}}
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950 sm:text-4xl">
                    Layanan Desa yang Mudah Diakses Tanpa Akun Warga
                </h2>
                {{-- Deskripsi singkat bahwa warga tidak perlu membuat akun untuk memakai layanan --}}
                <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Seluruh layanan warga dirancang ringkas agar dapat langsung digunakan dari ponsel tanpa perlu registrasi akun.
                </p>
            </div>
            {{-- Grid kartu layanan responsif tanpa border-radius --}}
            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Melakukan perulangan untuk setiap kartu layanan sesuai cakupan PRD --}}
                @foreach ($services as $index => $service)
                    {{-- Kartu layanan kotak tajam dengan garis atas merah tua dan tanpa sudut membulat --}}
                    <article class="flex flex-col justify-between border border-slate-200 border-t-2 border-t-desa-crimson bg-white p-6 transition hover:border-slate-400">
                        {{-- Bagian atas kartu berisi ikon Feather, nomor urut, tag kotak, judul, dan uraian --}}
                        <div>
                            {{-- Baris ikon Feather kotak di kiri dan label tag kotak di kanan --}}
                            <div class="flex items-center justify-between gap-2">
                                {{-- Kotak ikon Feather berlatar merah lembut sebagai penanda layanan --}}
                                <span class="inline-flex h-10 w-10 items-center justify-center border border-red-200 bg-red-50 text-desa-crimson">
                                    {{-- Memanggil ikon Feather sesuai layanan --}}
                                    <x-icon :name="$service['icon']" class="h-5 w-5" />
                                </span>
                                {{-- Nomor urut dan lencana tag layanan tanpa radius --}}
                                <span class="border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                    0{{ $index + 1 }} / {{ $service['tag'] }}
                                </span>
                            </div>
                            {{-- Judul kartu layanan --}}
                            <h3 class="mt-5 text-lg font-semibold text-slate-950">{{ $service['title'] }}</h3>
                            {{-- Uraian singkat manfaat dan cara kerja layanan --}}
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $service['description'] }}</p>
                        </div>
                        {{-- Tombol aksi di bagian bawah kartu dengan border merah agar jelas dapat diklik --}}
                        <div class="mt-6 border-t border-slate-100 pt-4">
                            {{-- Tombol kotak penuh ber-border merah tua sebagai penanda aksi yang dapat diklik --}}
                            <a href="{{ $service['href'] }}" class="group inline-flex w-full items-center justify-center gap-2 border-2 border-desa-crimson px-4 py-2.5 text-sm font-semibold text-desa-crimson transition hover:bg-desa-crimson hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-desa-crimson/40">
                                {{-- Label tombol aksi kartu --}}
                                <span>{{ $service['cta'] }}</span>
                                {{-- Ikon Feather panah kanan yang bergeser saat kursor diarahkan --}}
                                <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section khusus informasi PKK dan jadwal Posyandu Desa Mekarjaya --}}
    <section id="pkk-posyandu" class="bg-white py-16 sm:py-20 lg:py-24">
        {{-- Kontainer pembatas lebar blok informasi PKK dan Posyandu --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Header section dengan judul di kiri dan keterangan di kanan --}}
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                {{-- Blok judul section PKK & Posyandu --}}
                <div>
                    {{-- Label kecil kategori pemberdayaan masyarakat --}}
                    <p class="text-xs font-semibold uppercase tracking-widest text-desa-crimson">Pemberdayaan &amp; Kesehatan</p>
                    {{-- Judul section informasi PKK dan Posyandu --}}
                    <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl">
                        Informasi PKK &amp; Jadwal Posyandu
                    </h2>
                </div>
                {{-- Keterangan bahwa isi dan jadwal dapat diperbarui admin desa secara berkala --}}
                <p class="max-w-lg text-sm text-slate-600">
                    Rangkuman program pemberdayaan keluarga dan pelayanan kesehatan ibu, anak, serta lansia di Desa Mekarjaya.
                </p>
            </div>
            {{-- Grid dua kolom bersudut siku untuk kartu PKK dan Posyandu --}}
            <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-2">
                {{-- Melakukan perulangan untuk dua program utama PKK dan Posyandu --}}
                @foreach ($communityPrograms as $program)
                    {{-- Kartu program berbentuk kotak tegas dengan border gelap di sisi kiri --}}
                    <article class="border border-slate-200 border-l-4 border-l-slate-900 bg-slate-50/70 p-7 sm:p-8">
                        {{-- Baris ikon Feather dan badge kotak nama lembaga desa --}}
                        <div class="flex items-center gap-3">
                            {{-- Kotak ikon Feather untuk lembaga desa --}}
                            <span class="flex h-9 w-9 items-center justify-center bg-slate-900 text-white">
                                {{-- Memanggil ikon Feather sesuai lembaga PKK atau Posyandu --}}
                                <x-icon :name="$program['icon']" class="h-4 w-4" />
                            </span>
                            {{-- Badge kotak nama lembaga desa pengelola program --}}
                            <span class="inline-flex border border-slate-300 bg-white px-3 py-1 text-xs font-semibold text-slate-900">
                                {{ $program['badge'] }}
                            </span>
                        </div>
                        {{-- Judul program PKK atau Posyandu --}}
                        <h3 class="mt-4 text-xl font-semibold text-slate-950">{{ $program['title'] }}</h3>
                        {{-- Ringkasan deskripsi kegiatan program --}}
                        <p class="mt-2.5 text-sm leading-relaxed text-slate-600">{{ $program['summary'] }}</p>
                        {{-- Tautan menuju halaman publik lengkap PKK atau Posyandu --}}
                        <div class="mt-5">
                            {{-- Link kotak menuju detail halaman informasi --}}
                            <a href="{{ $program['href'] }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-desa-crimson transition hover:text-desa-crimson-dark">
                                {{-- Label tautan baca selengkapnya --}}
                                <span>Baca Halaman Lengkap</span>
                                {{-- Ikon Feather panah kanan --}}
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section kartu bergambar bersudut siku untuk kegiatan terbaru Desa Mekarjaya --}}
    <section id="kegiatan" class="border-t border-slate-200 bg-desa-sand py-16 sm:py-20 lg:py-24">
        {{-- Kontainer pembatas lebar bagian berita dan kegiatan desa --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Judul dan subjudul bagian kegiatan desa --}}
            <div class="max-w-2xl">
                {{-- Label kategori kabar desa --}}
                <p class="text-xs font-semibold uppercase tracking-widest text-desa-crimson">Kabar &amp; Dokumentasi</p>
                {{-- Judul utama section kegiatan desa --}}
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl">
                    Kegiatan Terbaru Desa Mekarjaya
                </h2>
                {{-- Keterangan singkat tentang informasi agenda warga --}}
                <p class="mt-2 text-sm text-slate-600">
                    Dokumentasi musyawarah, kegiatan kader Posyandu, dan pemberdayaan warga desa.
                </p>
            </div>
            {{-- Grid tiga kolom responsif untuk kartu kegiatan desa tanpa border-radius --}}
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                {{-- Melakukan perulangan untuk tiga kartu kegiatan dummy --}}
                @foreach ($activities as $activity)
                    {{-- Kartu kegiatan kotak tajam dengan gambar di atas dan ringkasan di bawah --}}
                    <article class="flex flex-col border border-slate-200 bg-white transition hover:border-slate-400">
                        {{-- Memeriksa apakah kegiatan sudah memiliki path foto di public/images --}}
                        @if ($activity['image'])
                            {{-- Menampilkan foto kegiatan dengan sudut siku penuh dan fokus bagian atas agar wajah tidak terpotong --}}
                            <img src="{{ asset($activity['image']) }}" alt="{{ $activity['title'] }}" class="h-52 w-full object-cover object-top">
                        @else
                            {{-- Menampilkan panel visual ilustratif tajam sementara jika foto kegiatan belum diunggah --}}
                            <div class="flex h-48 w-full flex-col justify-between bg-gradient-to-br from-slate-900 via-slate-800 to-desa-crimson p-5 text-white">
                                {{-- Label kotak kategori kegiatan di pojok kiri atas --}}
                                <span class="w-fit border border-white/25 bg-white/10 px-3 py-1 text-xs font-medium">{{ $activity['category'] }}</span>
                                {{-- Catatan singkat bahwa slot ini siap diisi foto dokumentasi desa --}}
                                <p class="text-sm font-medium text-slate-100">Dokumentasi {{ $activity['category'] }} Desa Mekarjaya</p>
                            </div>
                        @endif
                        {{-- Isi teks kartu kegiatan dengan padding lega --}}
                        <div class="flex flex-1 flex-col justify-between p-6">
                            {{-- Blok kategori, tanggal, judul, dan ringkasan kegiatan --}}
                            <div>
                                {{-- Baris metadata kategori dan tanggal dengan ikon kalender Feather --}}
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-medium text-slate-500">
                                    {{-- Nama kategori kegiatan --}}
                                    <span class="font-semibold uppercase tracking-wider text-desa-crimson">{{ $activity['category'] }}</span>
                                    {{-- Tanggal pelaksanaan kegiatan disertai ikon kalender --}}
                                    <span class="inline-flex items-center gap-1.5">
                                        {{-- Ikon Feather kalender kecil --}}
                                        <x-icon name="calendar" class="h-3.5 w-3.5" />
                                        {{-- Teks tanggal kegiatan --}}
                                        <span>{{ $activity['date'] }}</span>
                                    </span>
                                </div>
                                {{-- Judul kegiatan desa --}}
                                <h3 class="mt-3 text-base font-semibold leading-snug text-slate-950">{{ $activity['title'] }}</h3>
                                {{-- Ringkasan singkat jalannya kegiatan --}}
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $activity['excerpt'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section pratinjau katalog UMKM Wanita bersudut tajam dengan rating dan tombol WhatsApp --}}
    <section id="umkm" class="bg-white py-16 sm:py-20 lg:py-24">
        {{-- Kontainer pembatas lebar bagian etalase UMKM Wanita --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Header bagian katalog UMKM Wanita --}}
            <div class="flex flex-col justify-between gap-4 border-b border-slate-200 pb-8 lg:flex-row lg:items-end">
                {{-- Blok judul katalog UMKM --}}
                <div>
                    {{-- Label kecil kategori ekonomi warga --}}
                    <p class="text-xs font-semibold uppercase tracking-widest text-desa-crimson">Ekonomi Kreatif Warga</p>
                    {{-- Judul bagian cuplikan katalog UMKM Wanita --}}
                    <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl">
                        Produk UMKM Wanita Desa Mekarjaya
                    </h2>
                </div>
                {{-- Kelompok tombol lihat semua katalog dan daftar UMKM --}}
                <div class="flex flex-wrap items-center gap-3">
                    {{-- Tautan ke halaman katalog lengkap UMKM --}}
                    <a href="{{ route('umkm.index') }}" class="inline-flex items-center gap-2 border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 transition hover:border-slate-900">
                        <span>Lihat Semua Produk</span>
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    {{-- Tautan ke formulir pendaftaran UMKM tanpa login --}}
                    <a href="{{ route('umkm.create') }}" class="inline-flex items-center gap-2 bg-desa-crimson px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark">
                        <span>Daftar UMKM</span>
                    </a>
                </div>
            </div>
            {{-- Grid tiga kolom responsif untuk kartu produk UMKM nyata atau pesan kosong --}}
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                {{-- Melakukan perulangan untuk setiap produk UMKM dari database --}}
                @forelse ($products as $product)
                    {{-- Kartu produk UMKM kotak tajam dengan tombol pesan WhatsApp --}}
                    <article class="flex flex-col justify-between border border-slate-200 bg-white p-6 transition hover:border-slate-400">
                        {{-- Bagian atas kartu berisi gambar produk dan detail --}}
                        <div>
                            {{-- Wadah thumbnail produk kotak tanpa sudut membulat --}}
                            <div class="flex h-44 items-center justify-center overflow-hidden border border-slate-200 bg-desa-sand">
                                {{-- Menampilkan foto produk jika tersedia --}}
                                @if (!empty($product['image']))
                                    {{-- Gambar foto produk --}}
                                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="h-full w-full object-cover">
                                @else
                                    {{-- Ikon tas belanja Feather jika foto belum tersedia --}}
                                    <div class="px-4 text-center">
                                        {{-- Memanggil komponen Feather icon tas belanja --}}
                                        <x-icon name="shopping-bag" class="mx-auto h-10 w-10 text-desa-crimson/80" />
                                        {{-- Nama usaha pemilik produk di dalam area thumbnail --}}
                                        <p class="mt-2 text-xs font-medium text-slate-500">{{ $product['umkm'] }}</p>
                                    </div>
                                @endif
                            </div>
                            {{-- Baris nama usaha dan rating bintang Feather --}}
                            <div class="mt-4 flex items-center justify-between text-xs">
                                {{-- Nama usaha UMKM --}}
                                <span class="font-medium text-slate-500">{{ $product['umkm'] }}</span>
                                {{-- Kotak rating rata-rata memakai ikon bintang Feather tanpa radius --}}
                                <span class="inline-flex items-center gap-1 border border-amber-200 bg-amber-50 px-2.5 py-0.5 font-semibold text-amber-800">
                                    {{-- Ikon Feather bintang rating --}}
                                    <x-icon name="star" class="h-3.5 w-3.5" />
                                    {{-- Angka rating dan jumlah ulasan --}}
                                    <span>{{ $product['rating'] }} ({{ $product['reviews'] }})</span>
                                </span>
                            </div>
                            {{-- Nama produk UMKM --}}
                            <h3 class="mt-2 text-lg font-semibold text-slate-950">{{ $product['name'] }}</h3>
                            {{-- Harga satuan produk --}}
                            <p class="mt-1 text-base font-semibold text-desa-crimson">{{ $product['price'] }}</p>
                        </div>
                        {{-- Tombol pesan langsung ke WhatsApp penjual tanpa border-radius --}}
                        <div class="mt-6">
                            {{-- Tautan wa.me dengan ikon pesan Feather yang membuka tab baru WhatsApp --}}
                            <a href="{{ $product['wa_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex w-full items-center justify-center gap-2 bg-slate-950 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                                {{-- Ikon Feather pesan WhatsApp --}}
                                <x-icon name="message-square" class="h-4 w-4" />
                                {{-- Teks tombol pesan WhatsApp --}}
                                <span>Pesan via WhatsApp</span>
                            </a>
                        </div>
                    </article>
                @empty
                    {{-- Pesan jika belum ada produk UMKM yang disetujui --}}
                    <div class="col-span-full border border-slate-200 bg-desa-sand p-8 text-center text-sm text-slate-600">
                        Belum ada produk UMKM yang tayang. Pelaku usaha dapat mendaftar melalui halaman <a href="{{ route('umkm.create') }}" class="font-semibold text-desa-crimson underline">Daftar UMKM</a>.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
