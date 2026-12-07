{{-- Footer institusional berwarna gelap bersudut tegas tanpa border-radius --}}
<footer class="border-t border-slate-800 bg-slate-950 text-slate-300">
    {{-- Kontainer utama footer dengan ruang bernapas yang lega di desktop maupun ponsel --}}
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
        {{-- Grid empat kolom responsif: satu kolom di ponsel, dua di tablet, empat di desktop --}}
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Kolom pertama berisi identitas resmi, deskripsi singkat, dan alamat balai desa --}}
            <div class="space-y-4">
                {{-- Baris logo dan nama desa di bagian footer --}}
                <div class="flex items-center gap-3">
                    {{-- Menampilkan logo resmi Desa Mekarjaya bersudut siku tanpa border-radius --}}
                    <img src="{{ asset('images/icon.jpeg') }}" alt="Logo Desa Mekarjaya" class="h-10 w-10 shrink-0 border border-slate-700 object-cover">
                    {{-- Judul identitas pemerintah desa --}}
                    <div>
                        {{-- Nama desa berwarna putih agar kontras di atas latar gelap --}}
                        <p class="text-sm font-semibold text-white">Pemerintah Desa Mekarjaya</p>
                        {{-- Wilayah administratif kecamatan dan kabupaten (data prototipe) --}}
                        <p class="text-xs text-slate-400">Kecamatan Gantar, Kabupaten Indramayu</p>
                    </div>
                </div>
                {{-- Penjelasan ringkas tujuan portal pelayanan desa tanpa login warga --}}
                <p class="text-sm leading-relaxed text-slate-400">
                    Portal layanan informasi desa, pengaduan masyarakat, pemesanan fasilitas umum, dan promosi UMKM Wanita Desa Mekarjaya.
                </p>
                {{-- Daftar alamat dan jam layanan balai desa dengan Feather icons --}}
                <div class="space-y-2 text-xs text-slate-400">
                    {{-- Baris alamat kantor desa dengan ikon penanda lokasi --}}
                    <p class="flex items-start gap-2">
                        {{-- Ikon Feather pin peta --}}
                        <x-icon name="map-pin" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400" />
                        {{-- Alamat balai desa --}}
                        <span>Jl. Raya Desa Mekarjaya No. 01</span>
                    </p>
                    {{-- Baris jam layanan tatap muka dengan ikon jam --}}
                    <p class="flex items-start gap-2">
                        {{-- Ikon Feather jam operasional --}}
                        <x-icon name="clock" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400" />
                        {{-- Jam buka pelayanan balai desa --}}
                        <span>Senin s.d. Jumat, 08.00 s.d. 15.00 WIB</span>
                    </p>
                </div>
            </div>
            {{-- Kolom kedua menampung tautan informasi desa, PKK, dan Posyandu --}}
            <div>
                {{-- Judul kelompok tautan informasi publik --}}
                <h3 class="text-xs font-semibold uppercase tracking-wider text-white">Informasi Publik</h3>
                {{-- Daftar tautan informasi desa yang mengarah ke halaman publik masing-masing --}}
                <ul class="mt-4 space-y-2.5 text-sm">
                    {{-- Tautan ke halaman publik Profil & Informasi Desa --}}
                    <li><a href="{{ route('pages.desa') }}" class="transition hover:text-white">Profil &amp; Informasi Desa</a></li>
                    {{-- Tautan ke halaman publik Program PKK Desa --}}
                    <li><a href="{{ route('pages.pkk') }}" class="transition hover:text-white">Program PKK Desa</a></li>
                    {{-- Tautan ke halaman publik Jadwal Posyandu --}}
                    <li><a href="{{ route('pages.posyandu') }}" class="transition hover:text-white">Jadwal Posyandu</a></li>
                    {{-- Tautan ke dokumentasi kegiatan terbaru desa --}}
                    <li><a href="{{ route('home') }}#kegiatan" class="transition hover:text-white">Agenda &amp; Kegiatan</a></li>
                </ul>
            </div>
            {{-- Kolom ketiga menampung tautan seluruh layanan online warga --}}
            <div>
                {{-- Judul kelompok tautan layanan warga --}}
                <h3 class="text-xs font-semibold uppercase tracking-wider text-white">Layanan Warga</h3>
                {{-- Daftar layanan inti yang tersedia tanpa login warga --}}
                <ul class="mt-4 space-y-2.5 text-sm">
                    {{-- Tautan langsung ke formulir pengaduan masyarakat --}}
                    <li><a href="{{ route('complaints.create') }}" class="transition hover:text-white">Pengaduan Masyarakat</a></li>
                    {{-- Tautan langsung ke formulir booking lapangan dan aula --}}
                    <li><a href="{{ route('bookings.create') }}" class="transition hover:text-white">Booking Lapangan &amp; Aula</a></li>
                    {{-- Tautan menuju pendaftaran UMKM Wanita --}}
                    <li><a href="{{ route('home') }}#layanan" class="transition hover:text-white">Pendaftaran UMKM Wanita</a></li>
                    {{-- Tautan menuju etalase katalog produk UMKM --}}
                    <li><a href="{{ route('home') }}#umkm" class="transition hover:text-white">Katalog Produk UMKM</a></li>
                </ul>
            </div>
            {{-- Kolom keempat memuat kontak layanan desa (dummy) dan akses admin --}}
            <div>
                {{-- Judul kolom kontak dan pengelolaan --}}
                <h3 class="text-xs font-semibold uppercase tracking-wider text-white">Kontak &amp; Pengelola</h3>
                {{-- Daftar informasi kontak prototipe serta pintu masuk admin --}}
                <ul class="mt-4 space-y-3 text-sm text-slate-400">
                    {{-- Baris nomor WhatsApp layanan dengan ikon telepon --}}
                    <li class="flex items-center gap-2">
                        {{-- Ikon Feather telepon --}}
                        <x-icon name="phone" class="h-4 w-4 shrink-0 text-slate-400" />
                        {{-- Nomor WhatsApp layanan informasi dummy untuk prototipe --}}
                        <span>+62 812-0000-0000 (Dummy)</span>
                    </li>
                    {{-- Baris email resmi desa dengan ikon amplop --}}
                    <li class="flex items-center gap-2">
                        {{-- Ikon Feather surat elektronik --}}
                        <x-icon name="mail" class="h-4 w-4 shrink-0 text-slate-400" />
                        {{-- Alamat email resmi desa prototipe --}}
                        <span>pemdes@mekarjaya.desa.id</span>
                    </li>
                    {{-- Tautan langsung menuju halaman login khusus perangkat desa --}}
                    <li class="pt-1">
                        {{-- Tombol kotak garis tepi halus dengan ikon masuk admin --}}
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 border border-slate-700 px-3.5 py-2 text-xs font-semibold text-white transition hover:border-slate-400 hover:bg-slate-900">
                            {{-- Ikon Feather masuk login --}}
                            <x-icon name="log-in" class="h-3.5 w-3.5" />
                            {{-- Teks tombol login admin --}}
                            <span>Login Admin Desa</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        {{-- Garis pemisah bagian bawah footer untuk catatan hak cipta --}}
        <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-slate-800/80 pt-8 text-xs text-slate-500 sm:flex-row sm:items-center">
            {{-- Keterangan hak cipta tahun berjalan --}}
            <p>&copy; {{ date('Y') }} Pemerintah Desa Mekarjaya. Seluruh hak cipta dilindungi.</p>
            {{-- Catatan bahwa tampilan tahap awal memakai data prototipe tanpa tanda titik pemisah --}}
            <p>Prototipe Layanan Digital Desa (Data tampilan awal bersifat dummy)</p>
        </div>
    </div>
</footer>
