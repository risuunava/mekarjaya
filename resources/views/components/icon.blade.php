{{-- Mendefinisikan properti nama ikon dan kelas CSS tambahan yang bisa diteruskan ke komponen --}}
@props(['name', 'class' => 'h-4 w-4'])

{{-- Wadah elemen SVG bergaya Feather Icons dengan garis 2px yang bersih dan konsisten --}}
<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    {{-- Memilih jalur vektor ikon Feather yang sesuai dengan parameter nama ikon --}}
    @switch($name)
        {{-- Ikon rumah untuk identitas beranda dan balai desa --}}
        @case('home')
            {{-- Garis atap dan dinding rumah sederhana --}}
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
            {{-- Garis pintu di bagian tengah bangunan --}}
            <polyline points="9 22 9 12 15 12 15 22" />
            @break
        {{-- Ikon menu tiga garis untuk membuka navigasi pada ponsel --}}
        @case('menu')
            {{-- Garis horizontal bagian tengah --}}
            <line x1="3" y1="12" x2="21" y2="12" />
            {{-- Garis horizontal bagian atas --}}
            <line x1="3" y1="6" x2="21" y2="6" />
            {{-- Garis horizontal bagian bawah --}}
            <line x1="3" y1="18" x2="21" y2="18" />
            @break
        {{-- Ikon silang untuk menutup drawer menu atau notifikasi --}}
        @case('x')
            {{-- Garis diagonal pertama tombol tutup --}}
            <line x1="18" y1="6" x2="6" y2="18" />
            {{-- Garis diagonal kedua tombol tutup --}}
            <line x1="6" y1="6" x2="18" y2="18" />
            @break
        {{-- Ikon panel kiri untuk tombol buka-tutup sidebar dashboard admin --}}
        @case('sidebar')
            {{-- Bingkai kotak layar utama panel --}}
            <rect x="3" y="3" width="18" height="18" rx="0" ry="0" />
            {{-- Garis vertikal pemisah kolom sidebar kiri --}}
            <line x1="9" y1="3" x2="9" y2="21" />
            @break
        {{-- Ikon grid empat kotak untuk menu ringkasan dashboard admin --}}
        @case('grid')
            {{-- Kotak kiri atas ringkasan --}}
            <rect x="3" y="3" width="7" height="7" />
            {{-- Kotak kanan atas ringkasan --}}
            <rect x="14" y="3" width="7" height="7" />
            {{-- Kotak kanan bawah ringkasan --}}
            <rect x="14" y="14" width="7" height="7" />
            {{-- Kotak kiri bawah ringkasan --}}
            <rect x="3" y="14" width="7" height="7" />
            @break
        {{-- Ikon sekelompok warga untuk data penduduk dan PKK --}}
        @case('users')
            {{-- Garis bahu pengguna utama --}}
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
            {{-- Lingkaran kepala pengguna utama --}}
            <circle cx="9" cy="7" r="4" />
            {{-- Garis bahu anggota warga kedua --}}
            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
            {{-- Garis kepala anggota warga kedua --}}
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            @break
        {{-- Ikon peta untuk penanda wilayah RT, RW, dan alamat desa --}}
        @case('map-pin')
            {{-- Bentuk penanda lokasi peta --}}
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
            {{-- Titik pusat penanda lokasi --}}
            <circle cx="12" cy="10" r="3" />
            @break
        {{-- Ikon tas belanja untuk kategori UMKM Wanita dan katalog produk --}}
        @case('shopping-bag')
            {{-- Badan kantong belanja produk lokal --}}
            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
            {{-- Garis lipatan atas tas --}}
            <line x1="3" y1="6" x2="21" y2="6" />
            {{-- Tali pegangan tas belanja --}}
            <path d="M16 10a4 4 0 0 1-8 0" />
            @break
        {{-- Ikon kalender untuk jadwal Posyandu dan booking lapangan atau aula --}}
        @case('calendar')
            {{-- Kotak badan kalender jadwal --}}
            <rect x="3" y="4" width="18" height="18" rx="0" ry="0" />
            {{-- Pin pengait kanan kalender --}}
            <line x1="16" y1="2" x2="16" y2="6" />
            {{-- Pin pengait kiri kalender --}}
            <line x1="8" y1="2" x2="8" y2="6" />
            {{-- Garis pemisah header bulan kalender --}}
            <line x1="3" y1="10" x2="21" y2="10" />
            @break
        {{-- Ikon dokumen teks untuk halaman profil desa, konten, dan kegiatan --}}
        @case('file-text')
            {{-- Bentuk lembar dokumen berlipat di pojok kanan atas --}}
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            {{-- Garis lipatan sudut kertas --}}
            <polyline points="14 2 14 8 20 8" />
            {{-- Baris teks isi dokumen atas --}}
            <line x1="16" y1="13" x2="8" y2="13" />
            {{-- Baris teks isi dokumen bawah --}}
            <line x1="16" y1="17" x2="8" y2="17" />
            {{-- Baris pendek judul atas dokumen --}}
            <polyline points="10 9 9 9 8 9" />
            @break
        {{-- Ikon balon pesan untuk fitur pengaduan masyarakat dan pesan WhatsApp --}}
        @case('message-square')
            {{-- Kotak percakapan pesan aduan warga --}}
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
            @break
        {{-- Ikon hati untuk layanan kesehatan Posyandu dan kesejahteraan keluarga --}}
        @case('heart')
            {{-- Garis lengkung simbol kepedulian dan kesehatan --}}
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
            @break
        {{-- Ikon panah kanan untuk tombol aksi dan tautan detail --}}
        @case('arrow-right')
            {{-- Batang garis panah horizontal --}}
            <line x1="5" y1="12" x2="19" y2="12" />
            {{-- Kepala panah menunjuk ke kanan --}}
            <polyline points="12 5 19 12 12 19" />
            @break
        {{-- Ikon panah kiri untuk tombol kembali ke halaman sebelumnya --}}
        @case('arrow-left')
            {{-- Batang garis panah horizontal --}}
            <line x1="19" y1="12" x2="5" y2="12" />
            {{-- Kepala panah menunjuk ke kiri --}}
            <polyline points="12 19 5 12 12 5" />
            @break
        {{-- Ikon gembok untuk halaman keamanan dan login khusus admin desa --}}
        @case('lock')
            {{-- Badan gembok keamanan --}}
            <rect x="3" y="11" width="18" height="11" rx="0" ry="0" />
            {{-- Lengkung kunci gembok di bagian atas --}}
            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            @break
        {{-- Ikon masuk pintu untuk tombol login admin --}}
        @case('log-in')
            {{-- Garis bingkai pintu masuk --}}
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
            {{-- Kepala panah mengarah masuk --}}
            <polyline points="10 17 15 12 10 7" />
            {{-- Batang panah menuju pintu --}}
            <line x1="15" y1="12" x2="3" y2="12" />
            @break
        {{-- Ikon keluar untuk kembali dari panel admin --}}
        @case('log-out')
            {{-- Garis bingkai pintu keluar --}}
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
            {{-- Kepala panah mengarah keluar --}}
            <polyline points="16 17 21 12 16 7" />
            {{-- Batang panah keluar --}}
            <line x1="21" y1="12" x2="9" y2="12" />
            @break
        {{-- Ikon amplop untuk kolom email admin dan kontak desa --}}
        @case('mail')
            {{-- Badan amplop surat elektronik --}}
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
            {{-- Garis lipatan tutup amplop --}}
            <polyline points="22,6 12,13 2,6" />
            @break
        {{-- Ikon telepon untuk informasi nomor WhatsApp layanan desa --}}
        @case('phone')
            {{-- Bentuk gagang telepon kontak layanan --}}
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
            @break
        {{-- Ikon jam untuk informasi jam pelayanan kantor desa dan jadwal --}}
        @case('clock')
            {{-- Lingkaran wajah jam operasional --}}
            <circle cx="12" cy="12" r="10" />
            {{-- Jarum penunjuk jam dan menit --}}
            <polyline points="12 6 12 12 16 14" />
            @break
        {{-- Ikon bintang untuk menampilkan rating produk UMKM --}}
        @case('star')
            {{-- Garis lima sudut ikon bintang rating --}}
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
            @break
        {{-- Ikon kaca pembesar untuk kolom pencarian tabel dashboard admin --}}
        @case('search')
            {{-- Lensa lingkaran pencarian --}}
            <circle cx="11" cy="11" r="8" />
            {{-- Gagang kaca pembesar --}}
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
            @break
        {{-- Ikon corong untuk filter kategori dan status di tabel admin --}}
        @case('filter')
            {{-- Bentuk corong penyaring data tabel --}}
            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
            @break
        {{-- Ikon centang untuk tombol aksi setujui booking atau UMKM --}}
        @case('check')
            {{-- Garis centang persetujuan --}}
            <polyline points="20 6 9 17 4 12" />
            @break
        {{-- Ikon panah kiri kecil untuk tombol halaman sebelumnya pada paginasi --}}
        @case('chevron-left')
            {{-- Sudut panah kiri paginasi --}}
            <polyline points="15 18 9 12 15 6" />
            @break
        {{-- Ikon panah kanan kecil untuk tombol halaman berikutnya pada paginasi --}}
        @case('chevron-right')
            {{-- Sudut panah kanan paginasi --}}
            <polyline points="9 18 15 12 9 6" />
            @break
        {{-- Ikon tautan luar untuk membuka beranda publik dari panel admin --}}
        @case('external-link')
            {{-- Kotak jendela tampilan luar --}}
            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
            {{-- Sudut panah buka tab --}}
            <polyline points="15 3 21 3 21 9" />
            {{-- Batang diagonal panah buka tautan --}}
            <line x1="10" y1="14" x2="21" y2="3" />
            @break
    @endswitch
</svg>
