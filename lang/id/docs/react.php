<?php

return [
    'groups' => [
        'get_started' => 'Mulai Cepat',
        'forms' => 'Formulir & Kontrol',
        'actions' => 'Aksi & Permukaan',
        'data_nav' => 'Overlay, Data & Grafik',
    ],
    'nav' => [
        'overview' => 'Ringkasan',
        'installation' => 'Instalasi (Rust / NPM)',
        'theming' => 'Tema & Mode Gelap',
        'layouts' => 'Tata Letak (Sidebar & Topbar)',
        'shortcut' => 'Pintasan Keyboard',
        'form' => 'Form & Adaptor Inertia',
        'input' => 'Input',
        'textarea' => 'Textarea',
        'select' => 'Select',
        'checkbox' => 'Checkbox',
        'radio' => 'Radio',
        'switch' => 'Switch',
        'button' => 'Button',
        'badge' => 'Badge',
        'card' => 'Card',
        'clipboard' => 'Clipboard',
        'table' => 'Table',
        'modal' => 'Modal',
        'sheet' => 'Sheet',
        'tabs' => 'Tabs',
        'alert' => 'Alert & Konfirmasi',
        'toast' => 'Notifikasi Toast',
        'chart' => 'Grafik (Chart)',
    ],
    'search' => [
        'overview' => 'Paket komponen React 19 + TypeScript untuk Laravel Rust, Inertia v3, dan Vite Plus',
        'installation' => 'Pasang vibeui via npm atau salin source TSX via CLI',
        'theming' => 'Mode gelap ganda (.dark + meta color-scheme) dengan token OKLCH',
        'layouts' => 'Shell SidebarLayout dan TopbarLayout siap pakai untuk link Inertia',
        'shortcut' => 'Hook useVibeShortcut dan perekam pintasan interaktif ShortcutModal',
        'form' => 'Pembungkus VibeForm dan helper validasi untuk Inertia useForm',
        'input' => 'Input teks aksesibel dengan prefix/suffix, toggle sandi, dan error binding',
        'textarea' => 'Textarea otomatis melebar dengan CSS field-sizing dan fallback',
        'select' => 'Dropdown tunggal & multi dengan pencarian dan navigasi keyboard ARIA',
        'checkbox' => 'Checkbox standar, status indeterminate, CheckboxGroup, dan varian kartu',
        'radio' => 'Konteks RadioGroup dengan indikator lingkaran standar atau kartu',
        'switch' => 'Kontrol toggle berbasis input switch dengan varian posisi label',
        'button' => 'Tombol aksi, indikator loading, tombol ikon, dan ButtonGroup',
        'badge' => 'Lencana status semantik, titik indikator berdenyut, dan tombol hapus',
        'card' => 'Kontainer kartu terstruktur dengan header, banner alert, konten, dan footer',
        'clipboard' => 'Input salin sekali klik dan kolom rahasia bermasker',
        'table' => 'Tabel responsif, status kosong, dan paginasi stateless Inertia',
        'modal' => 'Modal Top-Layer <dialog> native dengan light dismiss dan efek shake',
        'sheet' => 'Panel laci Top-Layer geser dari keempat sisi layar',
        'tabs' => 'Tab aksesibel keyboard dengan varian pill, underline, button, dan sidebar',
        'alert' => 'Dialog konfirmasi/alert berbasis Promise plus banner AlertBanner inline',
        'toast' => 'Tumpukan toast Top-Layer [popover="manual"] dan pendengar flash Inertia',
        'chart' => 'Pembungkus Chart.js v4 dengan observer otomatis mode terang/gelap',
    ],
    'pages' => [
        'badge' => 'React 19 · TypeScript',
        'group' => 'Vibe UI React',
        'overview' => [
            'title' => 'Vibe UI untuk React & Laravel Rust',
            'description' => 'Primitif UI TypeScript ketat berbasis token CSS OKLCH Vibe UI yang sama—dirancang khusus untuk React 19, Inertia v3, Tailwind CSS v4, dan Vite Plus tanpa ketergantungan PHP maupun Livewire.',
            'callout_title' => 'Pemisahan Bersih dari Dokumentasi Livewire',
            'callout_body' => 'Modul yang terikat Livewire seperti DataTable dan scaffolding Auth PHP tetap berada secara eksklusif di /docs/livewire. Di sini Anda mendapatkan komponen React murni yang dikendalikan oleh state lokal, API JSON, atau props Inertia v3 dari backend Rust/Axum.',
            'pillars_title' => 'Dirancang untuk Laravel for Rust + Vite Plus',
            'pillars' => [
                ['title' => 'Alur Kerja Murni NPM', 'desc' => 'Pasang vibeui lewat npm atau salin file TSX lokal via npx vibeui add—tanpa Composer atau Artisan.'],
                ['title' => 'TypeScript Ketat & Aman SSR', 'desc' => 'Tanpa implicit any, bebas error window pada build:ssr, serta lulus pemeriksaan Vite Plus (vp check).'],
                ['title' => 'Standar Web Platform Native', 'desc' => 'Memanfaatkan <dialog> Top Layer, [popover="manual"], CSS field-sizing, dan semantik ARIA penuh.'],
            ],
            'catalog_title' => 'Katalog Komponen Fase 1',
            'cta_install' => 'Baca Panduan Instalasi NPM',
            'cta_livewire' => 'Beralih ke Dokumentasi Livewire',
        ],
        'installation' => [
            'title' => 'Instalasi (NPM & Laravel Rust)',
            'description' => 'Siapkan vibeui pada aplikasi Laravel for Rust (Axum + Tera + Inertia v3 + Vite Plus) atau aplikasi React 19 + Tailwind CSS v4 standar sepenuhnya memakai npm.',
            'callout_title' => 'Tanpa PHP Maupun Composer',
            'callout_body' => 'Berbeda dengan versi Blade, proyek Laravel Rust downstream mengelola paket UI murni melalui package.json dan Vite Plus (vp dev / vp check).',
            'step1_title' => '1. Pasang Paket & Utilitas Peer',
            'step1_desc' => 'Tambahkan vibeui beserta clsx dan tailwind-merge. Sertakan chart.js bila aplikasi memakai <VibeChart>.',
            'step2_title' => '2. Opsi A: Impor NPM · Opsi B: Salin Kode TSX',
            'step2_desc' => 'Impor langsung dari npm ATAU hasilkan file komponen lokal ke resources/js/components/vibe/ memakai CLI.',
            'step3_title' => '3. Impor Token CSS & Konfigurasi Template Tera',
            'step3_desc' => 'Muat token desain OKLCH Vibe di resources/css/app.css dan pertahankan tag meta color-scheme di Tera resources/views/app.html agar mode gelap bebas kedipan.',
            'step4_title' => '4. Pasang Provider Global di Root Inertia',
            'step4_desc' => 'Bungkus <App {...props} /> dengan ToastProvider dan AlertProvider di resources/js/app.tsx agar useVibeToast() dan useVibeAlert() aktif di seluruh halaman.',
            'step5_title' => '5. Verifikasi dengan Vite Plus & SSR Check',
            'step5_desc' => 'Pastikan TypeScript ketat, linter, dan build SSR berjalan bersih dengan vp check atau npx tsc --noEmit.',
        ],
        'theming' => [
            'title' => 'Tema & Mode Gelap Ganda',
            'description' => 'Gunakan token warna OKLCH yang seragam di Blade maupun React. useVibeTheme() menyinkronkan kelas .dark Tailwind sekaligus meta[name="color-scheme"] Tera secara otomatis.',
            'demo_title' => 'Pengalih Tema Interaktif',
            'demo_desc' => 'Ubah mode light, dark, atau system di bawah ini—kelas .dark maupun kontrol bawaan peramban langsung diperbarui.',
            'props_title' => 'API Kembalian useVibeTheme()',
        ],
        'layouts' => [
            'title' => 'Tata Letak Navigasi',
            'description' => 'Shell aplikasi SidebarLayout dan TopbarLayout responsif dengan laci seluler <dialog> native serta prop renderLink yang fleksibel untuk Inertia <Link>.',
            'demo_title' => 'Pratinjau Shell Interaktif',
            'demo_desc' => 'Bandingkan struktur tata letak responsif SidebarLayout dan TopbarLayout.',
            'inertia_title' => 'Menghubungkan Inertia v3 <Link>',
            'inertia_desc' => 'Operkan prop renderLink agar navigasi sidebar dan header berpindah halaman secara SPA tanpa muat ulang penuh.',
            'props_title' => 'Props SidebarLayout',
        ],
        'shortcut' => [
            'title' => 'Pintasan Keyboard',
            'description' => 'Daftarkan pintasan keyboard global lewat useVibeShortcut() serta biarkan pengguna meninjau dan merekam ulang kombinasi via <ShortcutModal>.',
            'demo_title' => 'Uji Hook & Perekam Pintasan',
            'demo_desc' => 'Tekan Ctrl/Cmd + K atau buka modal pintasan, lalu klik Record untuk mengganti kombinasi tombol.',
            'props_title' => 'API VibeShortcutBinding & ShortcutModal',
        ],
        'form' => [
            'title' => 'Formulir & Adaptor Inertia v3',
            'description' => 'Gabungkan VibeForm, FormSection, dan normalizeInertiaError() bersama useForm() milik @inertiajs/react dari respons validasi Axum.',
            'demo_title' => 'Alur Validasi Interaktif',
            'demo_desc' => 'Coba aturan validasi sisi klien atau tekan Simulate 422 Errors untuk melihat penanganan galat server.',
            'props_title' => 'API VibeForm & Helper',
        ],
        'common' => [
            'live_preview' => 'Pratinjau Interaktif & Kode TSX',
            'props_title' => 'Referensi Props & API Komponen',
        ],
    ],
    'components' => [
        'button' => [
            'title' => 'Button',
            'description' => 'Tombol aksi dan tautan aksesibel dengan varian semantik, indikator loading, ButtonGroup, serta bentuk pill memakai className="rounded-full".',
            'sections' => [
                'variants' => ['title' => 'Varian Semantik & Pill', 'desc' => 'Gunakan className="rounded-full" untuk sudut membulat penuh tanpa prop pill.'],
                'sizes' => ['title' => 'Ukuran Tombol & Ikon (xs – xl)', 'desc' => 'Mendukung ukuran teks xs, sm, md, lg, xl serta ukuran ikon icon-xs hingga icon-2xl, 10, 12, auto, dan none.'],
                'states' => ['title' => 'Loading, Nonaktif & ButtonGroup', 'desc' => 'Indikator putar menonaktifkan klik ganda saat proses berjalan.'],
            ],
        ],
        'badge' => [
            'title' => 'Badge',
            'description' => 'Lencana status ringkas dengan titik indikator berdenyut opsional dan aksi tutup.',
            'sections' => [
                'overview' => ['title' => 'Varian, Titik Status & Ukuran', 'desc' => 'Tampilkan status sistem, penanda versi, atau label kategori secara konsisten.'],
            ],
        ],
        'card' => [
            'title' => 'Card',
            'description' => 'Kontainer permukaan modular mencakup CardHeader, CardTitle, CardDescription, CardContent, CardAlert, dan CardFooter.',
            'sections' => [
                'composition' => ['title' => 'Komposisi Kartu Terstruktur', 'desc' => 'Padukan bagian tajuk dan kaki kartu dengan banner status CardAlert.'],
            ],
        ],
        'clipboard' => [
            'title' => 'Clipboard',
            'description' => 'Kolom salin cepat mendukung mode kotak kode, tombol inline, masking rahasia, serta pengumuman aria-live.',
            'sections' => [
                'boxes' => ['title' => 'Salin Perintah Kode & Kunci Rahasia', 'desc' => 'Buka masker sejenak untuk memeriksa token webhook sebelum menyalin.'],
            ],
        ],
        'input' => [
            'title' => 'Input',
            'description' => 'Input teks satu baris dengan prefix/suffix, tombol lihat kata sandi, dan ikatan pesan galat.',
            'sections' => [
                'variants' => ['title' => 'Prefix, Sandi Terlihat & Pesan Galat', 'desc' => 'Mendukung gaya filled, outline, flush, ghost, dan state error validasi.'],
                'sizes' => ['title' => 'Skala Ukuran Input (xs – xl)', 'desc' => 'Skala tinggi dan tipografi konsisten mulai dari xs (h-7) hingga xl (h-11).'],
            ],
        ],
        'textarea' => [
            'title' => 'Textarea',
            'description' => 'Area teks multi-baris dengan pelebaran tinggi otomatis berbasis CSS field-sizing serta penghitung karakter.',
            'sections' => [
                'autoresize' => ['title' => 'Auto-Resize & Penghitung Karakter', 'desc' => 'Melebar otomatis mengikuti isi teks sekaligus memantau batas maxLength.'],
            ],
        ],
        'select' => [
            'title' => 'Select',
            'description' => 'Combobox ARIA mendukung filter pencarian, pilihan ganda dalam bentuk chip, tombol bersih, dan navigasi keyboard penuh.',
            'sections' => [
                'searchable' => ['title' => 'Select Tunggal & Ganda dengan Pencarian', 'desc' => 'Daftar pilihan aksesibel dengan chip nilai yang mudah dihapus.'],
            ],
        ],
        'checkbox' => [
            'title' => 'Checkbox',
            'description' => 'Kotak centang kustom dengan dukungan indeterminate, CheckboxGroup, dan tampilan kartu pilihan.',
            'sections' => [
                'groups' => ['title' => 'Grup Indeterminate & Varian Kartu', 'desc' => 'Sinkronkan pilihan induk-anak atau gunakan gaya kartu interaktif.'],
            ],
        ],
        'radio' => [
            'title' => 'Radio',
            'description' => 'Pilihan tunggal berbasis konteks RadioGroup dalam gaya lingkaran klasik maupun kartu pilihan.',
            'sections' => [
                'group' => ['title' => 'Pilihan Paket dengan RadioGroup Card', 'desc' => 'Kelola satu pilihan aktif dengan kontrol state yang ringkas.'],
            ],
        ],
        'switch' => [
            'title' => 'Switch',
            'description' => 'Sakelar toggle di atas <input type="checkbox" role="switch"> dengan variasi posisi label dan warna semantik.',
            'sections' => [
                'overview' => ['title' => 'Sakelar Inline & Rata Kanan-Kiri', 'desc' => 'Cocok untuk panel pengaturan fitur beserta teks keterangan singkat.'],
            ],
        ],
        'modal' => [
            'title' => 'Modal',
            'description' => 'Dialog modal Top-Layer <dialog> native dengan dukungan closedby, fallback pointer light-dismiss, dan efek shake.',
            'sections' => [
                'dialog' => ['title' => 'Modal Bisa Ditutup & Wajib Konfirmasi', 'desc' => 'Rendering Top-Layer bawaan browser bebas bentrok z-index.'],
            ],
        ],
        'sheet' => [
            'title' => 'Sheet',
            'description' => 'Panel laci geser di atas Top-Layer <dialog> yang dapat ditambatkan ke salah satu dari empat sisi layar.',
            'sections' => [
                'positions' => ['title' => 'Laci Geser Empat Arah', 'desc' => 'Buka laci inspeksi dari sisi kanan, kiri, atas, atau bawah layar.'],
            ],
        ],
        'tabs' => [
            'title' => 'Tabs',
            'description' => 'Panel tab WAI-ARIA dalam varian pill, underline, button, dan sidebar vertikal dengan navigasi Arrow/Home/End.',
            'sections' => [
                'variants' => ['title' => 'Varian Tab Pill & Underline', 'desc' => 'Aksesibel lewat keyboard dengan atribut hidden pada panel nonaktif.'],
            ],
        ],
        'alert' => [
            'title' => 'Alert & Konfirmasi',
            'description' => 'Dialog konfirmasi berbasis Promise (useVibeAlert) bersama komponen banner statis AlertBanner.',
            'sections' => [
                'confirm' => ['title' => 'Konfirmasi Async & Banner Inline', 'desc' => 'Tunggu persetujuan pengguna langsung di dalam event handler async.'],
            ],
        ],
        'toast' => [
            'title' => 'Notifikasi Toast',
            'description' => 'Tumpukan toast Top-Layer [popover="manual"] dengan jeda otomatis saat kursor melayang serta adapter flash Inertia.',
            'sections' => [
                'overview' => ['title' => 'Toast Top-Layer Interaktif', 'desc' => 'Arahkan kursor atau fokus ke notifikasi untuk menjeda timer tutup otomatis.'],
            ],
        ],
        'table' => [
            'title' => 'Table',
            'description' => 'Tabel data semantik dengan varian belang/berbingkai, TableEmpty, serta TablePagination tanpa ketergantungan Livewire.',
            'sections' => [
                'overview' => ['title' => 'Tabel Telemetri & Paginasi Stateless', 'desc' => 'Terhubung langsung dengan array data atau paginator dari endpoint Rust/Axum.'],
            ],
        ],
        'chart' => [
            'title' => 'Grafik (Chart)',
            'description' => 'Pembungkus Chart.js v4 yang otomatis membaca token OKLCH Vibe dan memperbarui warna sumbu saat mode gelap berubah.',
            'sections' => [
                'bar' => ['title' => 'Grafik Batang (Bar)', 'desc' => 'Komponen pratinjau tersendiri untuk membandingkan seri data per bulan.'],
                'line' => ['title' => 'Grafik Garis (Line)', 'desc' => 'Grafik tren trafik dengan observer otomatis tema gelap/terang.'],
                'doughnut' => ['title' => 'Grafik Donat (Doughnut)', 'desc' => 'Komposisi kategori yang diwarnai otomatis menggunakan palet semantik Vibe.'],
            ],
        ],
    ],
];
