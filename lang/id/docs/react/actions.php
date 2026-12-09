<?php

return [
    'button' => [
        'title' => 'Button',
        'description' => 'Tombol aksi serbaguna mendukung 15 varian visual, 17 ukuran (termasuk tombol ikon persegi), pengunci loading, animasi mikro, pembungkus link Inertia, dan ButtonGroup.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Interaksi Inti', 'desc' => 'Padukan tombol utama, pil rounded-full Tailwind, spinner loading, status nonaktif, serta ButtonGroup menyatu.'],
            'variants' => ['title' => 'Varian Warna Semantik', 'desc' => 'Seluruh 14 variasi visual standar (gunakan variant="secondary" bagi tombol pendukung di luar galeri varian).'],
            'sizes' => ['title' => 'Skala Ukuran & Tombol Ikon Persegi', 'desc' => 'Skala ukuran teks xs hingga xl bersama tombol ikon persegi icon-xs sampai icon-2xl.'],
            'animations' => ['title' => 'Animasi Mikro (Pulse, Pop, Shake, Wobble)', 'desc' => 'Berikan isyarat visual halus memakai properti animation maupun shorthand boolean pulse.'],
            'links' => ['title' => 'Tautan Anchor, renderAnchor & Status Loading', 'desc' => 'Otomatis dirender sebagai elemen <a> ketika href diberikan atau didelegasikan ke Inertia <Link> via renderAnchor.'],
            'group' => ['title' => 'ButtonGroup Horizontal, Menyatu & Vertikal', 'desc' => 'Gabungkan beberapa tombol terkait ke dalam segmen menempel atau bilah aksi vertikal.'],
        ],
        'propGroups' => [
            'group' => ['title' => 'Props ButtonGroup', 'desc' => 'Kontainer penyusun grup tombol horizontal, menyatu, maupun vertikal.'],
        ],
    ],
    'badge' => [
        'title' => 'Badge',
        'description' => 'Lencana status ringkas dengan 10 varian warna, titik berdenyut langsung, imbuhan prefix/suffix, tombol tutup interaktif, dan dukungan tautan.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Lencana Dapat Dihapus', 'desc' => 'Tampilkan status berdenyut, tag versi berawalan huruf, serta chip filter yang dapat ditutup.'],
            'variants' => ['title' => 'Varian Semantik', 'desc' => 'Gaya solid, garis luar, ghost, sekunder, hingga warna status lembut transparan.'],
            'sizes' => ['title' => 'Skala Ukuran (xs – xl)', 'desc' => 'Tinggi lencana dan skala huruf yang selaras dengan tabel padat maupun tajuk halaman.'],
            'indicators' => ['title' => 'Titik Status & Animasi Berdenyut', 'desc' => 'Gabungkan dot dan dotPulse untuk menunjukkan status worker langsung atau peringatan.'],
            'affixes' => ['title' => 'Prefix, Suffix & Lencana Tautan', 'desc' => 'Sematkan satuan monospasi atau jadikan lencana dapat diklik layaknya tautan lewat prop href.'],
            'dismiss' => ['title' => 'Daftar Tag Dapat Dihapus Interaktif', 'desc' => 'Sertakan callback onDismiss agar pengguna dapat menyingkirkan filter aktif seketika.'],
        ],
    ],
    'avatar' => [
        'title' => 'Avatar',
        'description' => 'Foto profil lingkaran atau kotak yang otomatis menampilkan inisial deterministik saat gambar kosong dilengkapi indikator kehadiran dan AvatarGroup.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Tumpukan Grup', 'desc' => 'Padukan avatar berindikator status individu dengan barisan tumpuk AvatarGroup tim.'],
            'variants' => ['title' => 'Warna Hash Otomatis & Semantik', 'desc' => 'Tetapkan latar warna deterministik berdasarkan nama maupun palet warna eksplisit.'],
            'sizes' => ['title' => 'Skala Ukuran (xs – 2xl)', 'desc' => 'Ukuran bervariasi mulus mulai avatar kecil 24px hingga potret profil 80px.'],
            'shapes' => ['title' => 'Bentuk Lingkaran vs Persegi & Cadangan Error', 'desc' => 'Pilih bentuk lingkaran penuh atau persegi rounded-xl disertai indikator online/busy/away/offline.'],
            'group' => ['title' => 'AvatarGroup Bertumpuk & Penghitung +N', 'desc' => 'Tumpuk avatar anggota tim lalu ringkas anggota berlebih ke dalam lencana +N otomatis.'],
        ],
        'propGroups' => [
            'group' => ['title' => 'Props AvatarGroup', 'desc' => 'Kontainer penyusun tumpukan avatar dengan batas jumlah max dan ukuran seragam.'],
        ],
    ],
    'swipe' => [
        'title' => 'Swipe Confirm',
        'description' => 'Komponen geser-untuk-konfirmasi yang mencegah tindakan berisiko tidak sengaja lewat ambang batas seret, akses keyboard, serta dukungan Promise asinkron.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Kunci Konfirmasi', 'desc' => 'Gestur geser halus yang mengeksekusi aksi begitu mencapai ambang threshold.'],
            'variants' => ['title' => 'Varian Jalur Semantik', 'desc' => 'Warnai tombol konfirmasi kritis, persetujuan, atau publikasi dengan warna semantik Vibe.'],
            'sizes' => ['title' => 'Skala Ukuran Jalur (xs – xl)', 'desc' => 'Konfirmasi ringkas sebaris hingga penggeser sentuh layar penuh.'],
            'async' => ['title' => 'Promise Asinkron, AutoReset & Nonaktif', 'desc' => 'Tahan spinner loading selama operasi Promise berjalan lalu atur ulang ke status awal secara otomatis.'],
        ],
    ],
    'clipboard' => [
        'title' => 'Clipboard',
        'description' => 'Utilitas salin ke papan klip sekali klik dengan mode tombol sebaris, kotak kode, penyamaran token rahasia, dan gelembung konfirmasi.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Kotak Salin Kode', 'desc' => 'Pembungkus aksesibel navigator.clipboard beserta cadangan execCommand otomatis.'],
            'variants' => ['title' => 'Varian Tampilan', 'desc' => 'Beradaptasi rapi dari tombol sekunder sebaris hingga kotak perintah terminal berawalan simbol.'],
            'sizes' => ['title' => 'Skala Ukuran (xs – xl)', 'desc' => 'Tinggi konsisten beserta tombol pemicu yang pas untuk setiap ukuran.'],
            'modes' => ['title' => 'Mode Inline, Token Tersamar & Prefiks Kode', 'desc' => 'Sembunyikan kunci rahasia secara visual memakai masked={true} sementara nilai asli tersalin utuh.'],
            'bubbles' => ['title' => 'Arah Gelembung Notifikasi', 'desc' => 'Atur letak tooltip konfirmasi tersalin ke atas, bawah, kiri, maupun kanan.'],
        ],
    ],
    'card' => [
        'title' => 'Card',
        'description' => 'Kontainer permukaan modular tersusun atas CardHeader, CardTitle, CardDescription, CardContent, CardFooter, serta spanduk CardAlert.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Slot Anatomi', 'desc' => 'Susun konten rapi meliputi garis pemisah tajuk, deskripsi, isi utama, hingga footer aksi.'],
            'variants' => ['title' => 'Varian Permukaan Kartu', 'desc' => 'Pratinjau terpisah untuk masing-masing varian default, outline, muted, flat, elevated, ghost, dan container.'],
            'sizes' => ['title' => 'Skala Ruang & Jarak Luwes', 'desc' => 'Sesuaikan kerapatan kartu dengan mudah lewat kelas padding Tailwind yang digabungkan via cn().'],
            'alerts' => ['title' => 'Tampilan Spanduk CardAlert Sebaris', 'desc' => 'Sematkan peringatan subtle, accent-left, outline, maupun solid yang dapat ditutup di dalam kartu.'],
            'composition' => ['title' => 'Komposisi Kartu Status Klaster Lengkap', 'desc' => 'Padukan badge status, CardAlert, metrik, serta tombol sekunder dan utama di bagian footer.'],
        ],
        'propGroups' => [
            'subcomponents' => ['title' => 'Subkomponen Struktural Kartu', 'desc' => 'Blok penyusun bagian dalam Card agar tata letak selalu konsisten.'],
            'alert' => ['title' => 'Props CardAlert', 'desc' => 'Peringatan kontekstual khusus yang menyatu rapi di dalam kartu.'],
        ],
    ],
    'separator' => [
        'title' => 'Separator',
        'description' => 'Garis pemisah horizontal dan vertikal aksesibel dilengkapi teks pembagi tepat di tengah garis.',
        'sections' => [
            'overview' => ['title' => 'Pemisah Horizontal, Berlabel & Vertikal', 'desc' => 'Tampilkan garis tipis 1px, pemisah teks seimbang, ataupun penyekat vertikal di bilah tombol.'],
            'context' => ['title' => 'Pemakaian pada Auth & Navigasi', 'desc' => 'Pisahkan tombol masuk SSO dari formulir maupun tautan kebijakan di footer.'],
        ],
    ],
    'header' => [
        'title' => 'Header',
        'description' => 'Bilah atas aplikasi responsif mendukung mode backdrop kaca buram, berbingkai, warna primer, transparan, serta sticky.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Slot Merek', 'desc' => 'Sejajarkan logo di sisi kiri dengan tombol tindakan di ujung kanan header.'],
            'variants' => ['title' => 'Varian Tampilan Header', 'desc' => 'Pratinjau terpisah untuk masing-masing varian default, glass, bordered, transparent, dan primary.'],
            'sizes' => ['title' => 'Skala Tinggi Header (sm – lg)', 'desc' => 'Beralih antara bilah 48px ringkas dan header utama 64px dengan mudah.'],
            'sticky' => ['title' => 'Header Kaca Melekat saat Scroll', 'desc' => 'Gulir kotak pratinjau untuk melihat efek backdrop-blur menempel di tepi atas.'],
        ],
    ],
    'nav' => [
        'title' => 'Nav',
        'description' => 'Menu navigasi sidebar tersinkron konteks mendukung kerapatan padat/lega, bilah indikator aktif, akordeon NavGroup, serta renderLink Inertia.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Kelompok Berhierarki', 'desc' => 'Padukan judul bagian NavLabel, item aktif, serta folder lipat NavGroup.'],
            'variants' => ['title' => 'Varian Sorotan Item Aktif', 'desc' => 'Pratinjau terpisah untuk varian sidebar, primary, subtle, dan garis tepi kiri line.'],
            'density' => ['title' => 'Kerapatan Jarak & Garis Indikator', 'desc' => 'Atur jarak padat untuk dasbor data maupun lega untuk dokumentasi dengan indikator tepi.'],
            'groups' => ['title' => 'Akordeon Lipat, Lencana & Tautan Inertia', 'desc' => 'Padukan akordeon defaultOpen, badge angka di kanan, serta renderLink untuk @inertiajs/react.'],
        ],
        'propGroups' => [
            'subcomponents' => ['title' => 'API NavGroup, NavItem & NavLabel', 'desc' => 'Komponen pembentuk hierarki navigasi yang otomatis membaca konteks Nav induk.'],
        ],
    ],
    'breadcrumb' => [
        'title' => 'Breadcrumb',
        'description' => 'Jejak navigasi ARIA dengan pilihan ikon pemisah kustom, pemendekan elipsis otomatis di tengah jalur, serta tautan beranda opsional.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Jejak Semantik', 'desc' => 'Tandai halaman aktif paling akhir secara aksesibel menggunakan aria-current="page".'],
            'variants' => ['title' => 'Varian Simbol Pemisah', 'desc' => 'Pratinjau terpisah untuk pemisah chevron, slash, arrow, dan dot.'],
            'collapse' => ['title' => 'Pemendekan Elipsis & showHome={false}', 'desc' => 'Ringkas jalur halaman yang panjang secara otomatis lewat maxItems atau sembunyikan ikon Home.'],
        ],
        'propGroups' => [
            'item' => ['title' => 'Kontrak BreadcrumbItemData', 'desc' => 'Properti objek jalur yang diteruskan di dalam array items.'],
        ],
    ],
    'grid' => [
        'title' => 'Grid',
        'description' => 'Kontainer CSS Grid 12 kolom responsif beserta GridItem berfitur colSpan asimetris untuk tata letak dasbor Bento.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan 3 Kolom Responsif', 'desc' => 'Otomatis menumpuk 1 kolom di layar sempit sembari menjaga celah grid merata di desktop.'],
            'columns' => ['title' => 'Jalur 4 Kolom & Celah Rapat', 'desc' => 'Ubah jumlah kolom (`1` sampai `12`) serta celah grid langsung melalui props.'],
            'bento' => ['title' => 'Tata Letak Bento 12 Kolom Asimetris', 'desc' => 'Padukan cols={12} bersama GridItem colSpan={8} dan colSpan={4} untuk panel utama plus laci.'],
        ],
        'propGroups' => [
            'item' => ['title' => 'Props GridItem', 'desc' => 'Sel kartu yang mendukung perentangan kolom responsif asimetris.'],
        ],
    ],
    'grid-list' => [
        'title' => 'Grid List',
        'description' => 'Tajuk koleksi lengkap dengan pengalih tampilan Grid / List interaktif, lencana jumlah, serta slot tombol aksi.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Pengalih Grid/List Langsung', 'desc' => 'Memungkinkan pengguna berganti antara kartu kotak dan daftar baris secara instan tanpa kode tambahan.'],
            'custom' => ['title' => 'Tata Letak Awal List & Tombol Aksi', 'desc' => 'Tampilkan mode daftar secara bawaan sambil menyematkan tombol ekspor sekunder di samping pengalih.'],
        ],
    ],
    'skeleton' => [
        'title' => 'Skeleton',
        'description' => 'Penahan ruang pemuatan animasi menyerupai baris teks, avatar, lingkaran, kotak kanvas, kartu, dan tombol.',
        'sections' => [
            'overview' => ['title' => 'Banyak Baris Teks & Penahan Kartu', 'desc' => 'Gabungkan beberapa baris teks dengan pemegang kartu selama proses hidrasi SSR maupun pemuatan data.'],
            'variants' => ['title' => 'Bentuk Geometri Bawaan', 'desc' => 'Tersedia dalam ukuran proporsional text, avatar, circle, button, rect, dan card.'],
            'toggle' => ['title' => 'Transisi Interaktif Memuat ke Konten Asli', 'desc' => 'Simulasikan peralihan mulus dari blok Skeleton berdenyut dan statis menjadi Card berisi data.'],
        ],
    ],
    'empty' => [
        'title' => 'Empty State',
        'description' => 'Tampilan pemberitahuan koleksi kosong yang terstruktur memakai ikon, penjelasan ramah, dan tombol tindakan di dalam 4 gaya wadah.',
        'sections' => [
            'overview' => ['title' => 'Ringkasan & Tombol Aksi Utama', 'desc' => 'Arahkan pengguna dengan jelas ketika hasil pencarian, tabel, maupun daftar masih kosong.'],
            'variants' => ['title' => 'Varian Wadah Kosong', 'desc' => 'Pratinjau terpisah untuk masing-masing varian default, card, dashed, dan compact.'],
            'sizes' => ['title' => 'Skala Ukuran Ruang (sm – lg)', 'desc' => 'Skala ruang vertikal dan ikon secara proporsional dari tabel ringkas hingga halaman penuh.'],
            'custom' => ['title' => 'Ikon SVG Kustom & Aksi Ganda', 'desc' => 'Gunakan ilustrasi SVG kustom disertai pasangan tombol tindakan sekunder dan utama.'],
        ],
    ],
];
