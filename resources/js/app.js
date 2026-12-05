// Peta warna badge Tailwind untuk setiap nilai status agar konsisten saat dirender ulang
const STATUS_BADGE_CLASSES = {
    // Status baru pada pengaduan diberi warna merah lembut yang mencolok
    Baru: 'bg-red-50 text-red-700 ring-red-600/20',
    // Status sedang ditangani diberi warna biru langit
    Diproses: 'bg-sky-50 text-sky-700 ring-sky-600/20',
    // Status pengaduan tuntas diberi warna hijau zamrud
    Selesai: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
    // Status menunggu persetujuan admin diberi warna kuning amber
    Menunggu: 'bg-amber-50 text-amber-800 ring-amber-600/20',
    // Status pengajuan diterima diberi warna hijau zamrud
    Disetujui: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
    // Status pengajuan ditolak diberi warna merah lembut
    Ditolak: 'bg-red-50 text-red-700 ring-red-600/20',
};

// Menerapkan warna dan teks badge status yang sesuai pada satu baris tabel
function applyRowStatusBadge(row, status) {
    // Mengambil elemen span badge di dalam baris tabel aktif
    const badge = row.querySelector('[data-status-badge]');
    // Menghentikan fungsi jika baris tidak memiliki elemen badge
    if (!badge) return;
    // Menyimpan nilai status terbaru pada atribut data baris agar filter tetap akurat
    row.dataset.status = status;
    // Mengubah teks lencana sesuai status baru
    badge.textContent = status;
    // Mengatur ulang class dasar badge beserta warna yang sesuai status baru
    badge.className = `inline-flex items-center px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset ${STATUS_BADGE_CLASSES[status] || 'bg-slate-100 text-slate-700 ring-slate-300'}`;
}

// Menghitung ulang angka kartu ringkasan dan lencana sidebar dari tabel aktif di halaman
function syncDashboardSummaryCounts() {
    // Menyiapkan peta hitungan terbaru untuk laporan dan booking jika tabelnya ada di halaman ini
    const counts = {};
    // Mengambil tabel laporan pengaduan apabila admin sedang berada di halaman laporan
    const reportsTable = document.querySelector('[data-admin-table="reports"]');
    // Menghitung ulang status laporan apabila tabel laporan ditemukan
    if (reportsTable) {
        // Mengambil seluruh baris laporan pengaduan warga
        const reportRows = Array.from(reportsTable.querySelectorAll('[data-table-row]'));
        // Menyimpan jumlah laporan berstatus Baru
        counts['laporan-baru'] = reportRows.filter((r) => r.dataset.status === 'Baru').length;
        // Menyimpan jumlah laporan berstatus Diproses
        counts['laporan-diproses'] = reportRows.filter((r) => r.dataset.status === 'Diproses').length;
        // Menyimpan jumlah laporan berstatus Selesai
        counts['laporan-selesai'] = reportRows.filter((r) => r.dataset.status === 'Selesai').length;
    }

    // Mengambil tabel booking fasilitas apabila admin sedang berada di halaman booking
    const bookingsTable = document.querySelector('[data-admin-table="bookings"]');
    // Menghitung ulang status booking apabila tabel booking ditemukan
    if (bookingsTable) {
        // Mengambil seluruh baris pengajuan booking lapangan dan aula
        const bookingRows = Array.from(bookingsTable.querySelectorAll('[data-table-row]'));
        // Menyimpan jumlah booking berstatus Menunggu
        counts['booking-menunggu'] = bookingRows.filter((r) => r.dataset.status === 'Menunggu').length;
        // Menyimpan jumlah booking berstatus Disetujui
        counts['booking-disetujui'] = bookingRows.filter((r) => r.dataset.status === 'Disetujui').length;
        // Menyimpan jumlah booking berstatus Ditolak
        counts['booking-ditolak'] = bookingRows.filter((r) => r.dataset.status === 'Ditolak').length;
    }

    // Memperbarui setiap angka pada kartu ringkasan dan badge angka di sidebar admin
    Object.entries(counts).forEach(([key, total]) => {
        // Memperbarui angka kartu ringkasan yang memiliki atribut data-summary-value cocok
        document.querySelectorAll(`[data-summary-value="${key}"]`).forEach((el) => {
            // Menuliskan nilai hitungan terbaru ke kartu
            el.textContent = String(total);
        });
        // Memperbarui angka lencana sidebar yang memiliki atribut data-sidebar-count cocok
        document.querySelectorAll(`[data-sidebar-count="${key}"]`).forEach((el) => {
            // Menuliskan nilai hitungan terbaru ke sidebar
            el.textContent = String(total);
        });
    });
}

// Menampilkan banner konfirmasi singkat di atas tabel saat admin menekan CTA ubah status
function showStatusFeedback(message) {
    // Mengambil elemen banner notifikasi perubahan status
    const banner = document.getElementById('status-feedback-banner');
    // Mengambil elemen teks di dalam banner
    const textEl = document.getElementById('status-feedback-text');
    // Menghentikan fungsi jika elemen banner tidak ada di halaman
    if (!banner || !textEl) return;
    // Mengisi pesan konfirmasi status terbaru
    textEl.textContent = message;
    // Menampilkan banner dengan menghapus class hidden dan mengaktifkan flex
    banner.classList.remove('hidden');
    // Memastikan tata letak flex aktif saat banner tampil
    banner.classList.add('flex');
}

// Memasang logika menu navigasi ponsel pada header publik
function initPublicNavbar() {
    // Mengambil tombol pembuka menu navigasi publik pada tampilan ponsel
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    // Mengambil panel daftar menu navigasi publik versi ponsel
    const mobileMenuPanel = document.getElementById('mobile-menu-panel');
    // Mengambil ikon garis tiga saat menu sedang tertutup
    const iconMenuOpen = document.getElementById('icon-menu-open');
    // Mengambil ikon silang saat menu sedang terbuka
    const iconMenuClose = document.getElementById('icon-menu-close');

    // Menghentikan inisialisasi jika halaman tidak memakai navbar publik
    if (!mobileMenuButton || !mobileMenuPanel) return;

    // Membuka atau menutup menu ponsel saat tombol hamburger ditekan
    mobileMenuButton.addEventListener('click', () => {
        // Membalik status tersembunyi pada panel menu ponsel
        const isHidden = mobileMenuPanel.classList.toggle('hidden');
        // Memperbarui atribut aksesibilitas pembaca layar sesuai status panel
        mobileMenuButton.setAttribute('aria-expanded', String(!isHidden));
        // Menampilkan atau menyembunyikan ikon garis tiga agar sesuai kondisi menu
        if (iconMenuOpen) iconMenuOpen.classList.toggle('hidden', !isHidden);
        // Menampilkan atau menyembunyikan ikon silang saat menu terbuka
        if (iconMenuClose) iconMenuClose.classList.toggle('hidden', isHidden);
    });

    // Menutup menu ponsel secara otomatis setiap kali salah satu tautan diklik
    mobileMenuPanel.querySelectorAll('a').forEach((link) => {
        // Memasang aksi tutup pada klik tautan menu ponsel
        link.addEventListener('click', () => {
            // Menyembunyikan kembali panel menu ponsel
            mobileMenuPanel.classList.add('hidden');
            // Mengatur ulang atribut aksesibilitas ke tertutup
            mobileMenuButton.setAttribute('aria-expanded', 'false');
            // Mengembalikan ikon garis tiga ke tampilan awal
            if (iconMenuOpen) iconMenuOpen.classList.remove('hidden');
            // Menyembunyikan ikon silang kembali
            if (iconMenuClose) iconMenuClose.classList.add('hidden');
        });
    });
}

// Memasang logika buka-tutup sidebar admin: lipat ke rel ikon di desktop dan drawer geser di ponsel
function initAdminSidebar() {
    // Mengambil elemen sidebar admin
    const sidebar = document.getElementById('admin-sidebar');
    // Mengambil wadah header di dalam sidebar untuk menyesuaikan susunan saat terlipat
    const sidebarHeader = document.getElementById('admin-sidebar-header');
    // Mengambil tombol buka-tutup sidebar yang terletak di dalam sidebar desktop
    const desktopToggleBtn = document.getElementById('admin-sidebar-toggle');
    // Mengambil ikon panah kiri saat sidebar terbuka lebar
    const collapseIcon = document.getElementById('admin-sidebar-icon-collapse');
    // Mengambil ikon panah kanan saat sidebar terlipat menyisakan ikon
    const expandIcon = document.getElementById('admin-sidebar-icon-expand');
    // Mengambil tombol pembuka drawer sidebar khusus tampilan ponsel di header atas
    const mobileOpenBtn = document.getElementById('admin-sidebar-mobile-open');
    // Mengambil tombol silang penutup drawer sidebar versi ponsel
    const mobileCloseBtn = document.getElementById('admin-sidebar-close');
    // Mengambil lapisan backdrop gelap di belakang drawer ponsel
    const backdrop = document.getElementById('admin-sidebar-backdrop');
    // Mengambil semua teks label menu dan brand di dalam sidebar yang disembunyikan saat dilipat
    const textElements = Array.from(document.querySelectorAll('[data-sidebar-text]'));
    // Mengambil semua lencana angka atau tahap di sidebar yang disembunyikan saat dilipat
    const badgeElements = Array.from(document.querySelectorAll('[data-sidebar-badge]'));
    // Mengambil semua tautan menu di sidebar agar perataan ikonnya rapi saat terlipat
    const sidebarLinks = Array.from(document.querySelectorAll('[data-sidebar-link]'));

    // Menghentikan inisialisasi jika halaman aktif bukan panel admin
    if (!sidebar) return;

    // Mendeteksi apakah layar sedang berada pada ukuran desktop (>= 1024px)
    const isDesktop = () => window.matchMedia('(min-width: 1024px)').matches;

    // Mengatur tampilan mode desktop: terbuka penuh (lg:w-64) atau terlipat menyisakan ikon (lg:w-20)
    const applyDesktopCollapsed = (collapsed) => {
        // Menyimpan status lipat desktop pada atribut data sidebar
        sidebar.dataset.collapsed = collapsed ? 'true' : 'false';
        // Mengubah lebar sidebar antara w-64 penuh dan w-20 rel ikon saja
        sidebar.classList.toggle('lg:w-64', !collapsed);
        // Menetapkan lebar rel ikon 80px saat sidebar ditutup di desktop
        sidebar.classList.toggle('lg:w-20', collapsed);
        // Menyusun header sidebar secara vertikal saat terlipat agar logo dan tombol tetap muat rapi
        if (sidebarHeader) {
            // Mengubah arah susunan header menjadi vertikal saat terlipat
            sidebarHeader.classList.toggle('flex-col', collapsed);
            // Mengurangi padding horizontal header saat terlipat
            sidebarHeader.classList.toggle('px-2', collapsed);
            // Mengembalikan padding normal saat terbuka lebar
            sidebarHeader.classList.toggle('px-4', !collapsed);
        }
        // Menyembunyikan teks label saat terlipat atau menampilkannya kembali saat terbuka
        textElements.forEach((el) => el.classList.toggle('hidden', collapsed));
        // Menyembunyikan badge angka dan tahap saat terlipat agar rel ikon tetap bersih
        badgeElements.forEach((el) => el.classList.toggle('hidden', collapsed));
        // Memusatkan ikon di setiap tautan menu saat sidebar terlipat ke rel ikon
        sidebarLinks.forEach((link) => {
            // Memusatkan isi tautan saat terlipat
            link.classList.toggle('justify-center', collapsed);
            // Menghapus jarak kanan-kiri ekstra saat terlipat
            link.classList.toggle('px-2', collapsed);
            // Mengembalikan padding horizontal normal saat terbuka
            link.classList.toggle('px-3.5', !collapsed);
        });
        // Menampilkan ikon panah kanan saat terlipat dan panah kiri saat terbuka
        if (collapseIcon) collapseIcon.classList.toggle('hidden', collapsed);
        // Menampilkan ikon perluas saat terlipat
        if (expandIcon) expandIcon.classList.toggle('hidden', !collapsed);
        // Memperbarui atribut aksesibilitas tombol toggle di dalam sidebar
        if (desktopToggleBtn) desktopToggleBtn.setAttribute('aria-expanded', String(!collapsed));
    };

    // Membuka atau menutup drawer geser khusus pada layar ponsel dan tablet kecil
    const setMobileDrawerOpen = (open) => {
        // Menggeser drawer masuk atau keluar pada layar ponsel
        sidebar.classList.toggle('-translate-x-full', !open);
        // Menampilkan atau menyembunyikan backdrop gelap di belakang drawer ponsel
        if (backdrop) backdrop.classList.toggle('hidden', !open);
        // Memperbarui atribut aksesibilitas pada tombol menu ponsel
        if (mobileOpenBtn) mobileOpenBtn.setAttribute('aria-expanded', String(open));
    };

    // Menyetel kondisi awal sidebar sesuai ukuran layar saat halaman selesai dimuat
    if (isDesktop()) {
        // Memastikan sidebar desktop dimulai dalam keadaan terbuka penuh dan backdrop tertutup
        applyDesktopCollapsed(false);
        // Menyembunyikan backdrop khusus ponsel
        if (backdrop) backdrop.classList.add('hidden');
    } else {
        // Memastikan teks menu tampil penuh di dalam drawer ponsel saat dibuka nanti
        applyDesktopCollapsed(false);
        // Menutup drawer secara bawaan pada pemuatan awal ponsel
        setMobileDrawerOpen(false);
    }

    // Melipat atau membuka kembali sidebar desktop saat tombol di dalam sidebar ditekan
    if (desktopToggleBtn) {
        // Memasang event klik pada tombol buka-tutup di dalam sidebar
        desktopToggleBtn.addEventListener('click', () => {
            // Membalik status lipat saat ini antara rel ikon dan lebar penuh
            applyDesktopCollapsed(sidebar.dataset.collapsed !== 'true');
        });
    }

    // Membuka drawer sidebar di layar ponsel saat tombol menu header ditekan
    if (mobileOpenBtn) {
        // Membuka drawer beserta latar gelapnya
        mobileOpenBtn.addEventListener('click', () => setMobileDrawerOpen(true));
    }

    // Menutup drawer sidebar saat tombol silang di dalam sidebar ponsel ditekan
    if (mobileCloseBtn) {
        // Menutup drawer ponsel
        mobileCloseBtn.addEventListener('click', () => setMobileDrawerOpen(false));
    }

    // Menutup drawer sidebar saat pengguna menekan area gelap di luar sidebar ponsel
    if (backdrop) {
        // Menutup drawer ponsel
        backdrop.addEventListener('click', () => setMobileDrawerOpen(false));
    }

    // Menyesuaikan ulang keadaan sidebar saat ukuran jendela diubah antara ponsel dan desktop
    window.addEventListener('resize', () => {
        // Menyesuaikan tata letak berdasarkan ukuran layar baru
        if (isDesktop()) {
            // Menyembunyikan backdrop ponsel saat berpindah ke layar desktop
            if (backdrop) backdrop.classList.add('hidden');
            // Menghapus kelas geser ponsel agar sidebar selalu terlihat di desktop
            sidebar.classList.remove('-translate-x-full');
            // Menerapkan status lipat desktop yang tersimpan
            applyDesktopCollapsed(sidebar.dataset.collapsed === 'true');
        } else {
            // Memastikan seluruh label teks tampil di drawer ponsel
            applyDesktopCollapsed(false);
            // Menutup drawer secara default ketika masuk ke mode layar ponsel
            setMobileDrawerOpen(false);
        }
    });
}

// Memasang fitur search, filter, paginasi, dan CTA ubah status secara terpadu pada satu tabel admin
function initAdminTable(section) {
    // Mengambil seluruh baris data di dalam tabel ini
    const rows = Array.from(section.querySelectorAll('[data-table-row]'));
    // Mengambil input pencarian teks tabel
    const searchInput = section.querySelector('[data-table-search]');
    // Mengambil seluruh dropdown filter kolom tabel
    const filterSelects = Array.from(section.querySelectorAll('[data-table-filter]'));
    // Mengambil pesan kosong jika tidak ada baris yang cocok
    const emptyState = section.querySelector('[data-table-empty]');
    // Mengambil lencana jumlah total data yang cocok dengan filter
    const totalBadge = section.querySelector('[data-table-total]');
    // Mengambil teks keterangan rentang halaman paginasi
    const paginationInfo = section.querySelector('[data-pagination-info]');
    // Mengambil tombol halaman sebelumnya
    const prevBtn = section.querySelector('[data-page-prev]');
    // Mengambil tombol halaman berikutnya
    const nextBtn = section.querySelector('[data-page-next]');
    // Mengambil wadah tombol nomor halaman
    const pageNumbersWrap = section.querySelector('[data-page-numbers]');
    // Menentukan batas jumlah baris per halaman dari atribut data atau bawaan 5
    const pageSize = Number(section.dataset.pageSize || 5);
    // Menyimpan nomor halaman aktif yang sedang dilihat admin
    let currentPage = 1;

    // Menginisialisasi tampilan badge status awal untuk setiap baris tabel
    rows.forEach((row) => {
        // Menerapkan warna lencana sesuai status awal dari server
        applyRowStatusBadge(row, row.dataset.status || '');
    });

    // Menyaring baris berdasarkan input pencarian dan semua dropdown filter aktif, lalu memperbarui paginasi
    const renderTable = () => {
        // Mengambil kata kunci pencarian dalam huruf kecil tanpa spasi tepi
        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        // Menyimpan daftar baris yang lolos seluruh kriteria pencarian dan filter
        const matchedRows = rows.filter((row) => {
            // Memeriksa kecocokan kata kunci dengan teks pencarian baris
            const matchesSearch = !query || (row.dataset.search || '').includes(query);
            // Memeriksa kecocokan setiap dropdown filter terhadap atribut data baris
            const matchesFilters = filterSelects.every((select) => {
                // Mengambil nama kunci filter (misalnya category, venue, atau status)
                const filterKey = select.dataset.tableFilter;
                // Mengambil nilai filter yang dipilih admin
                const filterValue = select.value;
                // Mengembalikan benar jika filter belum dipilih atau nilainya sama persis
                return !filterValue || row.dataset[filterKey] === filterValue;
            });
            // Baris hanya lolos jika cocok dengan pencarian sekaligus seluruh filter
            return matchesSearch && matchesFilters;
        });

        // Menghitung jumlah total halaman minimal satu agar kontrol paginasi tetap rapi
        const totalPages = Math.max(1, Math.ceil(matchedRows.length / pageSize));
        // Menjaga agar nomor halaman aktif tidak melebihi jumlah halaman hasil filter
        if (currentPage > totalPages) currentPage = totalPages;

        // Menentukan indeks awal dan akhir baris yang tampil pada halaman aktif
        const startIndex = (currentPage - 1) * pageSize;
        // Menentukan batas akhir irisan baris pada halaman aktif
        const endIndex = startIndex + pageSize;
        // Membuat himpunan baris yang boleh ditampilkan di layar saat ini
        const visibleSet = new Set(matchedRows.slice(startIndex, endIndex));

        // Menampilkan baris yang masuk halaman aktif dan menyembunyikan sisanya
        rows.forEach((row) => {
            // Mengubah kelas hidden sesuai keanggotaan baris pada halaman aktif
            row.classList.toggle('hidden', !visibleSet.has(row));
        });

        // Menampilkan kotak pesan kosong hanya jika tidak ada baris yang cocok sama sekali
        if (emptyState) {
            // Menampilkan pesan kosong ketika matchedRows berjumlah nol
            emptyState.classList.toggle('hidden', matchedRows.length > 0);
        }

        // Memperbarui lencana jumlah total baris yang lolos filter di kepala tabel
        if (totalBadge) {
            // Menuliskan jumlah baris cocok dengan label yang jelas
            totalBadge.textContent = `${matchedRows.length} data ditemukan`;
        }

        // Memperbarui teks rentang baris yang sedang ditampilkan di bar paginasi
        if (paginationInfo) {
            // Menampilkan angka 0 jika tidak ada data, atau rentang mulai-akhir saat ada data
            paginationInfo.textContent = matchedRows.length === 0
                ? 'Menampilkan 0 data'
                : `Menampilkan ${startIndex + 1} s.d. ${Math.min(endIndex, matchedRows.length)} dari ${matchedRows.length} data`;
        }

        // Mengatur status aktif/nonaktif tombol halaman sebelumnya dan berikutnya
        if (prevBtn) prevBtn.disabled = currentPage <= 1 || matchedRows.length === 0;
        // Menonaktifkan tombol berikutnya jika sudah di halaman terakhir atau data kosong
        if (nextBtn) nextBtn.disabled = currentPage >= totalPages || matchedRows.length === 0;

        // Merender ulang deretan tombol nomor halaman sesuai jumlah halaman hasil filter
        if (pageNumbersWrap) {
            // Mengosongkan tombol nomor halaman sebelumnya
            pageNumbersWrap.innerHTML = '';
            // Membuat tombol angka untuk setiap halaman yang tersedia
            for (let page = 1; page <= totalPages; page += 1) {
                // Membuat elemen tombol HTML bersudut siku tanpa border-radius
                const pageBtn = document.createElement('button');
                // Menentukan tipe tombol agar tidak memicu submit form
                pageBtn.type = 'button';
                // Menuliskan angka nomor halaman pada tombol
                pageBtn.textContent = String(page);
                // Menandai tombol halaman aktif dengan warna merah tua identitas desa
                pageBtn.className = page === currentPage
                    ? 'border border-desa-crimson bg-desa-crimson px-2.5 py-1.5 text-xs font-semibold text-white'
                    : 'border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100';
                // Berpindah ke halaman yang dipilih saat tombol angka ditekan
                pageBtn.addEventListener('click', () => {
                    // Memperbarui halaman aktif ke nomor tombol yang diklik
                    currentPage = page;
                    // Merender ulang baris tabel untuk halaman tersebut
                    renderTable();
                });
                // Menambahkan tombol halaman ke dalam wadah paginasi
                pageNumbersWrap.appendChild(pageBtn);
            }
        }
    };

    // Mereset ke halaman pertama dan menyaring ulang tabel setiap kali admin mengetik di kolom search
    if (searchInput) {
        // Memasang event input agar hasil pencarian tampil langsung tanpa reload
        searchInput.addEventListener('input', () => {
            // Kembali ke halaman 1 agar hasil pencarian langsung terlihat
            currentPage = 1;
            // Menyaring dan menampilkan ulang tabel
            renderTable();
        });
    }

    // Mereset ke halaman pertama dan menyaring ulang tabel setiap kali filter dropdown diubah
    filterSelects.forEach((select) => {
        // Memasang event change pada setiap dropdown filter
        select.addEventListener('change', () => {
            // Kembali ke halaman 1 agar hasil filter langsung terlihat
            currentPage = 1;
            // Menyaring dan menampilkan ulang tabel
            renderTable();
        });
    });

    // Menangani klik tombol halaman sebelumnya
    if (prevBtn) {
        // Mundur satu halaman jika belum berada di halaman pertama
        prevBtn.addEventListener('click', () => {
            // Memastikan nomor halaman tidak turun di bawah 1
            if (currentPage > 1) {
                // Mengurangi nomor halaman aktif
                currentPage -= 1;
                // Menampilkan ulang baris pada halaman sebelumnya
                renderTable();
            }
        });
    }

    // Menangani klik tombol halaman berikutnya
    if (nextBtn) {
        // Maju satu halaman menuju daftar data selanjutnya
        nextBtn.addEventListener('click', () => {
            // Menambah nomor halaman aktif (dibatasi otomatis di renderTable)
            currentPage += 1;
            // Menampilkan ulang baris pada halaman berikutnya
            renderTable();
        });
    }

    // Menangani aksi CTA perubahan status lewat dropdown pengaduan maupun tombol Setujui/Tolak
    section.addEventListener('change', (event) => {
        // Memastikan event berasal dari dropdown pengubah status baris
        const select = event.target.closest('[data-status-select]');
        // Mengabaikan event jika berasal dari filter header atau elemen lain
        if (!select) return;
        // Mencari baris tabel tempat dropdown tersebut berada
        const row = select.closest('[data-table-row]');
        // Menghentikan jika baris tidak ditemukan
        if (!row) return;
        // Memperbarui badge status baris dengan nilai baru yang dipilih admin
        applyRowStatusBadge(row, select.value);
        // Memperbarui angka kartu ringkasan serta badge sidebar
        syncDashboardSummaryCounts();
        // Menampilkan pesan konfirmasi perubahan status di atas tabel
        showStatusFeedback(`Status ${row.dataset.label} diubah menjadi "${select.value}".`);
        // Merender ulang tabel agar filter status tetap konsisten
        renderTable();
    });

    // Menangani klik tombol CTA Setujui atau Tolak pada baris tabel booking dan UMKM
    section.addEventListener('click', (event) => {
        // Memeriksa apakah elemen yang diklik merupakan tombol CTA ubah status
        const actionBtn = event.target.closest('[data-status-action]');
        // Mengabaikan klik di luar tombol CTA ubah status
        if (!actionBtn) return;
        // Mencari baris tabel induk tempat tombol CTA diklik
        const row = actionBtn.closest('[data-table-row]');
        // Menghentikan jika baris tidak ditemukan
        if (!row) return;
        // Mengambil status target dari atribut data tombol (Disetujui atau Ditolak)
        const nextStatus = actionBtn.dataset.statusAction;
        // Memperbarui badge status baris dengan warna dan teks terbaru
        applyRowStatusBadge(row, nextStatus);
        // Memperbarui angka kartu ringkasan serta badge sidebar
        syncDashboardSummaryCounts();
        // Menampilkan pesan konfirmasi aksi keputusan admin
        showStatusFeedback(`Pengajuan ${row.dataset.label} ditandai "${nextStatus}".`);
        // Merender ulang tabel agar tetap sinkron dengan filter aktif
        renderTable();
    });

    // Merender tabel pertama kali saat halaman dashboard dibuka
    renderTable();
}

// Menjalankan seluruh inisialisasi antarmuka setelah struktur HTML selesai dimuat
document.addEventListener('DOMContentLoaded', () => {
    // Mengaktifkan toggle menu navigasi publik di ponsel
    initPublicNavbar();
    // Mengaktifkan tombol buka-tutup sidebar admin yang responsif
    initAdminSidebar();
    // Mengaktifkan search, filter, paginasi, dan CTA status pada setiap tabel dashboard admin
    document.querySelectorAll('[data-admin-table]').forEach((tableSection) => initAdminTable(tableSection));
    // Menyinkronkan angka kartu ringkasan dan lencana sidebar pada pemuatan awal
    syncDashboardSummaryCounts();

    // Memasang tombol tutup pada banner umpan balik perubahan status jika ada di halaman
    const feedbackClose = document.getElementById('status-feedback-close');
    // Menyembunyikan banner notifikasi saat tombol silang ditekan admin
    if (feedbackClose) {
        // Memasang event klik untuk menutup banner konfirmasi
        feedbackClose.addEventListener('click', () => {
            // Mengambil elemen banner notifikasi
            const banner = document.getElementById('status-feedback-banner');
            // Menyembunyikan banner kembali
            if (banner) {
                // Menambahkan class hidden agar banner tertutup
                banner.classList.add('hidden');
                // Menghapus class flex agar tata letak kembali ringkas
                banner.classList.remove('flex');
            }
        });
    }
});
