<?php

return [
    'dropdown' => [
        'title' => 'Dropdown Menu',
        'description' => 'Menu popover aksesibel dipicu klik atau ArrowDown lengkap dengan perataan start/end, jarak compact, pintasan keyboard, item destruktif, dan fokus penuh.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Navigasi Keyboard', 'desc' => 'Susun label kategori, petunjuk tombol pintasan, pemisah, dan aksi destruktif rapi di dalam menu.'],
            'variants' => ['title' => 'Varian Kerapatan (Default & Compact)', 'desc' => 'Beralih antara baris menu standar yang lega hingga baris padat untuk tabel admin.'],
            'controlled' => ['title' => 'State Terkontrol, Perataan Ujung & Item Nonaktif', 'desc' => 'Kendalikan buka-tutup lewat prop open/onOpenChange, ratakan menu via align="end", dan nonaktifkan opsi.'],
        ],
        'propGroups' => [
            'subcomponents' => ['title' => 'Subkomponen Menu & Peran Aksesibilitas', 'desc' => 'Primitif penyusun yang mengoordinasikan atribut ARIA menu secara otomatis.'],
        ],
    ],
    'context' => [
        'title' => 'Context Menu',
        'description' => 'Menu klik-kanan yang otomatis menjaga koordinat panel tetap berada di dalam batas viewport lengkap dengan navigasi panah dan tombol Escape.',
        'sections' => [
            'overview' => ['title' => 'Area Klik-Kanan & Penjagaan Viewport', 'desc' => 'Klik kanan di dalam ContextMenuTrigger untuk membuka daftar tindakan tanpa terpotong tepi layar.'],
            'rows' => ['title' => 'Aksi Baris Tabel / Kartu & Callback', 'desc' => 'Ikat aksi spesifik entitas beserta pintasan keyboard dan pemisah aksi berisiko.'],
        ],
    ],
    'modal' => [
        'title' => 'Modal',
        'description' => 'Dialog <dialog>.showModal() Top-Layer native dilengkapi umpan balik getar saat backdrop diklik, 12 ukuran lebar, 3 posisi vertikal, dan 7 varian visual.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Alur Dialog Formulir', 'desc' => 'Tampilkan dialog konfirmasi maupun penyuntingan tepat di atas semua layer memakai native Top Layer.'],
            'variants' => ['title' => 'Varian Permukaan Serasi Kartu', 'desc' => 'Coba gaya default, outline, ghost, flat, muted, elevated, hingga container secara langsung.'],
            'sizes' => ['title' => '12 Pilihan Lebar (xs – 7xl & full)', 'desc' => 'Sesuaikan skala lebar dari modal input singkat sampai jendela laporan seluas 7xl.'],
            'positions' => ['title' => 'Posisi Vertikal & Efek Getar Non-Dismissible', 'desc' => 'Sandarkan di atas, tengah, atau bawah serta uji dismissible={false} untuk mencegah penutupan tidak sengaja.'],
            'composition' => ['title' => 'Isi Dapat Digulir & Footer Aksi Melekat', 'desc' => 'Tampung dokumen persetujuan panjang di dalam badan gulir sembari menjaga tajuk dan tombol aksi tetap terlihat.'],
        ],
        'propGroups' => [
            'subcomponents' => ['title' => 'Subkomponen Modal & useDialogController', 'desc' => 'Ekspor komposisi struktural dan hook pengontrol dialog Top-Layer.'],
        ],
    ],
    'sheet' => [
        'title' => 'Sheet',
        'description' => 'Panel laci geser di Top-Layer dari tepi kiri, kanan, atas, maupun bawah layar disertai pilihan ukuran piksel khusus dan pelindung tutup tidak sengaja.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Laci Samping', 'desc' => 'Ideal bagi penyunting metadata detail, baki notifikasi, maupun navigasi laci seluler responsif.'],
            'variants' => ['title' => 'Varian Permukaan & Tema Sidebar', 'desc' => 'Mendukung gaya default, card, muted, serta token warna khusus sidebar.'],
            'sizes' => ['title' => 'Skala Ukuran & Angka Piksel Kustom', 'desc' => 'Teruskan ukuran sm..2xl, full, maupun angka piksel pasti seperti 480 secara langsung.'],
            'edges' => ['title' => 'Empat Tepi Layar & Kunci Panel Statis', 'desc' => 'Tambatkan laci dari kiri, kanan, atas, atau bawah dilengkapi pengunci dismissible={false}.'],
        ],
    ],
    'tabs' => [
        'title' => 'Tabs',
        'description' => 'Tab navigasi berstandar WAI-ARIA mendukung panah/Home/End di dalam gaya visual pill, underline, button, dan sidebar vertikal.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Lencana Penghitung', 'desc' => 'Berpindah panel cepat via klik atau tombol panah lengkap dengan penempelan atribut hidden dan badge.'],
            'variants' => ['title' => 'Varian Tampilan Tab', 'desc' => 'Pratinjau terpisah untuk masing-masing varian pill, underline, button, dan sidebar vertikal.'],
            'sizes' => ['title' => 'Skala Ukuran (xs – xl)', 'desc' => 'Lima tingkat ketinggian pemicu mulai dari sub-navigasi rapat sampai judul halaman lega.'],
            'controlled' => ['title' => 'Lebar Merata (fitted), State Terkontrol & Tab Nonaktif', 'desc' => 'Rentangkan setiap tab sama lebar memakai fitted sembari mencegah klik pada tab terkunci.'],
        ],
        'propGroups' => [
            'subcomponents' => ['title' => 'Subkomponen Tab & Pengkabelan WAI-ARIA', 'desc' => 'Penyelarasan otomatis ID tab dan panel lewat React Context.'],
        ],
    ],
    'accordion' => [
        'title' => 'Accordion',
        'description' => 'Akordeon berbasis elemen semantik <details>/<summary> mendukung mode tunggal maupun banyak terbuka, 6 varian wadah, serta letak panah kustom.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Panel Dapat Dilipat', 'desc' => 'Panel buka-tutup tanpa dependensi luar lengkap dengan rotasi panah halus dan defaultOpen.'],
            'variants' => ['title' => 'Varian Wadah Akordeon', 'desc' => 'Pratinjau terpisah untuk masing-masing varian default, separated, card, flush, filled, dan muted.'],
            'sizes' => ['title' => 'Skala Ukuran (xs – xl)', 'desc' => 'Jarak pemicu rapat untuk sidebar hingga blok tanya-jawab berjarak lega.'],
            'options' => ['title' => 'Banyak Panel Terbuka, Panah Kiri & Nonaktif', 'desc' => 'Buka beberapa panel sekaligus via type="multiple" serta letakkan ikon panah di sisi kiri.'],
        ],
        'propGroups' => [
            'item' => ['title' => 'Props AccordionItem', 'desc' => 'Properti konfigurasi masing-masing baris akordeon.'],
        ],
    ],
    'stepper' => [
        'title' => 'Stepper',
        'description' => 'Pelacak wizard multi-langkah menawarkan 5 gaya visual, orientasi horizontal/vertikal, kunci langkah berurutan, dan klik navigasi langsung.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Alur Wizard', 'desc' => 'Bimbing pengguna melewati pendaftaran atau proses deploy dilengkapi tanda centang tahap selesai.'],
            'variants' => ['title' => 'Varian Visual Stepper', 'desc' => 'Pratinjau terpisah untuk gaya default, dots, progress, cards, dan pill.'],
            'sizes' => ['title' => 'Skala Ukuran (sm – lg)', 'desc' => 'Sesuaikan diameter lingkaran angka serta teks judul untuk widget maupun halaman penuh.'],
            'linear' => ['title' => 'Orientasi Vertikal & Mode Linear Ketat', 'desc' => 'Wajibkan penyelesaian langkah berurutan lewat prop linear bersama tombol Previous sekunder.'],
        ],
    ],
    'slider' => [
        'title' => 'Slider Carousel',
        'description' => 'Karusel CSS scroll-snap ringan mendukung tampilan 1–4 kolom, kontrol panah saat hover, putar otomatis melingkar, serta penanda titik bawah.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan Scroll-Snap Multi-Kolom', 'desc' => 'Pergeseran slide responsif memanfaatkan akselerasi CSS scroll-snap tanpa menguras frame JS.'],
            'variants' => ['title' => 'Varian Bingkai Karusel', 'desc' => 'Pratinjau terpisah untuk masing-masing varian default, card, flush, elevated, dan muted.'],
            'options' => ['title' => 'Kontrol Hover, Jarak Slide & Batas Non-Loop', 'desc' => 'Munculkan panah hanya saat kursor melayang sambil mengatur celah antar kartu dan jumlah kolom.'],
        ],
    ],
    'image' => [
        'title' => 'Gambar & Lightbox',
        'description' => 'Pembungkus <img> progresif menampilkan penahan skeleton, rasio terkunci, SVG pengganti otomatis saat rusak, takarir, serta zoom lightbox.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Zoom Lightbox', 'desc' => 'Muat gambar halus di atas skeleton dan buka pembesaran layar penuh di Top-Layer saat diklik.'],
            'aspects' => ['title' => 'Rasio Persegi, Video 16:9 & Cadangan SVG Rusak', 'desc' => 'Kunci rasio bingkai agar bebas lonjakan tata letak sekaligus gantikan gambar gagal muat dengan SVG bersih.'],
        ],
    ],
    'alert' => [
        'title' => 'Alert & Confirm',
        'description' => 'Dialog konfirmasi dan peringatan Top-Layer berbasis Promise asinkron dipadukan spanduk status AlertBanner ber-4 gaya tampilan.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan: Dialog Asinkron & Spanduk Sebaris', 'desc' => 'Gantikan window.confirm() bawaan yang memblokir thread dengan dialog Promise asinkron serta AlertBanner.'],
            'variants' => ['title' => 'Varian Semantik Alert', 'desc' => 'Gaya visual jelas untuk info, berhasil, peringatan, hingga kesalahan kritis.'],
            'sizes' => ['title' => 'Ukuran & Bobot Tampilan Spanduk', 'desc' => 'Sesuaikan intensitas AlertBanner mulai dari strip subtle ringkas sampai blok solid menonjol.'],
            'promise' => ['title' => 'Resolusi Promise Asinkron & Label Tombol Kustom', 'desc' => 'Tunggu nilai boolean hasil klik konfirmasi langsung lewat await beserta label aksi kustom.'],
        ],
        'propGroups' => [
            'options' => ['title' => 'API useVibeAlert() & AlertOptions', 'desc' => 'Metode pemicu dialog asinkron global dan properti opsinya.'],
        ],
    ],
    'toast' => [
        'title' => 'Notifikasi Toast',
        'description' => 'Tumpukan toast Top-Layer [popover="manual"] mendukung jeda saat dihover, cegah duplikasi cepat, 6 posisi sudut, serta jembatan flash Inertia.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Metode Pemanggilan Toast', 'desc' => 'Kirim notifikasi sukses, peringatan, gagal, maupun info di mana pun lewat hook useVibeToast().'],
            'options' => ['title' => 'Posisi Layar, Toast Menetap (0ms) & Jembatan Flash Inertia', 'desc' => 'Sesuaikan tepi letak atau durasi persisten per notifikasi serta tangkap payload flash Rust/Axum otomatis.'],
        ],
        'propGroups' => [
            'hooks' => ['title' => 'Hook Toast & Kontrak Payload Flash', 'desc' => 'Utilitas tambahan di bawah ToastProvider untuk notifikasi imperatif maupun flash redirect Inertia.'],
        ],
    ],
    'table' => [
        'title' => 'Table',
        'description' => 'Komponen tabel data responsif menyediakan 4 varian gaya, pengurutan TableHead, header melekat, status kosong TableEmpty, serta paginasi tanpa state.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan: Kolom Sortir & Paginasi', 'desc' => 'Gabungkan tajuk sortir aksesibel dengan tombol TablePagination untuk kunjungan halaman Inertia.'],
            'variants' => ['title' => 'Varian Tampilan Tabel', 'desc' => 'Pratinjau terpisah untuk masing-masing varian default, striped, bordered, dan flush.'],
            'features' => ['title' => 'Baris Padat, Pilihan Klik, Header Melekat & Footer', 'desc' => 'Sematkan judul tabel tetap di atas daftar gulir sekaligus sorot baris aktif serta total di kaki tabel.'],
            'empty' => ['title' => 'Baris Kosong TableEmpty Terpusat', 'desc' => 'Tampilkan pesan informatif dan tombol atur ulang tepat di tengah tabel saat data kosong.'],
        ],
        'propGroups' => [
            'subcomponents' => ['title' => 'Subkomponen Tabel & API Paginasi', 'desc' => 'Elemen modular penyusun tabel berbasis data klien maupun respons JSON server.'],
        ],
    ],
    'stat' => [
        'title' => 'Stat KPI',
        'description' => 'Kartu indikator kinerja menampilkan label ringkas, angka utama tabular, lencana tren naik/turun/netral, serta teks pembanding.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Kartu Metrik Dasbor', 'desc' => 'Tampilkan metrik analitik utama secara jelas lengkap bersama lencana persentase perubahan.'],
            'variants' => ['title' => 'Varian Permukaan Kartu', 'desc' => 'Tersedia dalam bingkai kartu default, outline, flat, maupun elevated.'],
            'trends' => ['title' => 'Tren Naik, Turun & Netral Semantik', 'desc' => 'Padukan warna arah tren pertumbuhan bersama deskripsi periode dan ikon tambahan.'],
        ],
    ],
    'highlight' => [
        'title' => 'Highlight Kode',
        'description' => 'Blok tampilan kode beraneka tema mendukung penomoran baris, tombol salin, pembungkus kata wrap, batas tinggi gulir, serta hook highlighter kustom.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan, Judul Berkas & Nomor Baris', 'desc' => 'Tampilkan potongan kode rapi berpenomoran baris dan tombol salin bawaan sekali klik.'],
            'variants' => ['title' => 'Pilihan Tema Editor Terkurasi', 'desc' => 'Pratinjau terpisah untuk tema vibe, github-dark, github-light, dracula, tokyo-night, dan nord (termasuk one-dark & monokai).'],
            'features' => ['title' => 'Pembungkus Kata & Gulir Max-Height', 'desc' => 'Atasi baris kode Rust/TSX panjang memakai wrap serta kontainer tinggi tetap berfitur scroll.'],
        ],
    ],
    'todo' => [
        'title' => 'Todo List & Papan',
        'description' => 'Pengatur tugas interaktif berpindah mulus antara daftar urut vertikal hingga papan Kanban 2 kolom lengkap bersama callback sinkronisasi backend.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan: Tambah, Centang, Urut Ulang & Hapus', 'desc' => 'Pembaruan optimis langsung di browser berpadu rapi dengan callback mutasi backend asinkron.'],
            'variants' => ['title' => 'Mode Tata Letak Daftar & Papan Kanban', 'desc' => 'Pratinjau terpisah untuk masing-masing mode tampilan list dan papan kolom board.'],
            'callbacks' => ['title' => 'Callback Asinkron Backend & Lencana Prioritas', 'desc' => 'Hubungkan event onAdd, onToggle, dan onDelete langsung ke API REST atau catat log aksi.'],
        ],
        'propGroups' => [
            'task' => ['title' => 'Struktur Item TodoTask', 'desc' => 'Properti objek tugas yang diterima oleh daftar items atau defaultItems.'],
        ],
    ],
    'qrcode' => [
        'title' => 'Kode QR',
        'description' => 'Generator vektor SVG QR Code 100% tanpa dependensi mengikuti standar ISO/IEC 18004 dengan 4 tingkat koreksi galat, warna kustom, unduh SVG, dan salin nilai.',
        'sections' => [
            'overview' => ['title' => 'Encoder Langsung, Unduh SVG & Salin Nilai', 'desc' => 'Ubah URL, sandi Wi-Fi, ataupun URI TOTP menjadi grafik jalur SVG presisi secara murni di TypeScript.'],
            'sizes' => ['title' => 'Pilihan Ukuran Piksel', 'desc' => 'Skalakan dimensi bujur sangkar SVG secara presisi di layar kepadatan tinggi apa pun.'],
            'options' => ['title' => 'Koreksi Galat Tinggi (Q/H) & Palet Kustom', 'desc' => 'Atur pemulihan data Reed-Solomon bersama warna tinta/latar belakang dan label khusus.'],
        ],
        'propGroups' => [
            'engine' => ['title' => 'Utilitas Mandiri generateQrMatrix', 'desc' => 'Fungsi generator matriks murni yang juga diekspor langsung dari vibeui.'],
        ],
    ],
    'show' => [
        'title' => 'Show Inspector',
        'description' => 'Daftar pembacaan detail kunci/nilai semantik <dl> (ShowList) beserta dialog inspeksi Top-Layer ShowModal mendukung badge, font monospasi, dan footer kustom.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan: ShowList & ShowModal', 'desc' => 'Gunakan kembali satu skema ShowFieldItem baik untuk tampilan halaman maupun jendela inspeksi modal.'],
            'sizes' => ['title' => 'Ukuran Dialog Inspeksi (sm – 2xl)', 'desc' => 'Sesuaikan lebar jendela ShowModal mengikuti kepadatan data entitas.'],
            'custom_footer' => ['title' => 'Lencana Status, Monospasi, Lebar Penuh & Footer Kustom', 'desc' => 'Tampilkan badge status, hash penuh satu baris, serta tombol tindakan verifikasi di footer.'],
        ],
        'propGroups' => [
            'field' => ['title' => 'Skema ShowList & ShowFieldItem', 'desc' => 'Struktur daftar objek yang dikonsumsi baik oleh ShowList maupun ShowModal.'],
        ],
    ],
    'chart' => [
        'title' => 'Grafik (Chart)',
        'description' => 'Pembungkus React Chart.js v4 yang menyinkronkan warna OKLCH Vibe, sumbu grafik, skeleton saat memuat, serta peralihan mode gelap/terang secara otomatis.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Transisi Skeleton Loading', 'desc' => 'Beralih halus dari penahan muat ke kanvas Chart.js interaktif tanpa konfigurasi warna berulang.'],
            'variants' => ['title' => 'Visualisasi Grafik Bar, Line & Doughnut', 'desc' => 'Pratinjau terpisah untuk masing-masing grafik batang, garis, maupun donat.'],
            'dataset' => ['title' => 'Peralihan Dataset & Jenis Grafik Reaktif', 'desc' => 'Ubah konfigurasi dataset secara dinamis lewat state React sembari menjaga adaptasi palet tema OKLCH.'],
        ],
        'propGroups' => [
            'theme' => ['title' => 'Utilitas Tema Grafik OKLCH', 'desc' => 'Pembantu pembacaan variabel CSS tema aktif untuk plugin Chart.js kustom.'],
        ],
    ],
];
