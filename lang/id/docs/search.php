<?php

return [
    'placeholder' => 'Cari menu, database, riwayat, pinned, atau aksi...',
    'clear_search' => 'Hapus pencarian',

    'categories' => [
        'menu' => 'Menu',
        'database' => 'Database',
        'history' => 'Riwayat',
        'pinned' => 'Disematkan',
        'action' => 'Aksi',
    ],

    'filters' => [
        'all' => 'Semua',
        'menu' => 'Menu',
        'database' => 'Database',
        'history' => 'Riwayat',
        'pinned' => 'Disematkan',
        'action' => 'Aksi',
    ],

    'sections' => [
        'start' => 'Mulai',
        'auth' => 'Autentikasi',
        'forms' => 'Komponen Form',
        'ui' => 'Komponen UI',
        'navigation' => 'Komponen Navigasi',
        'layout' => 'Komponen Layout',
        'data' => 'Komponen Data',
        'feedback' => 'Komponen Feedback',
        'extra' => 'Komponen Ekstra',
        'display' => 'Komponen Display',
        'dashboard' => 'Halaman Dashboard',
        'settings' => 'Halaman Pengaturan',
        'quick_actions' => 'Pintasan Cepat',
        'recent_pages' => 'Halaman Terakhir',
        'favorites' => 'Favorit',
    ],

    'no_results' => [
        'title' => 'Tidak ada hasil ditemukan',
        'desc' => 'Tidak ada kecocokan untuk kata kunci ":query". Coba kata kunci lain atau pilih tab filter di atas.',
        'desc_prefix' => 'Tidak ada kecocokan untuk kata kunci "',
        'desc_suffix' => '". Coba kata kunci lain atau pilih tab filter di atas.',
    ],

    'footer' => [
        'navigation' => 'Navigasi',
        'select' => 'Pilih',
        'category' => 'Kategori',
        'close' => 'Tutup',
        'results' => 'hasil',
        'branding' => 'Vibe Search',
    ],

    'actions' => [
        'theme_title' => 'Ganti Tema Gelap / Terang',
        'theme_subtitle' => 'Beralih antara tema Dark Mode dan Light Mode',
        'switch_lang_en' => 'Ganti Bahasa ke English (EN)',
        'switch_lang_id' => 'Ganti Bahasa ke Indonesia (ID)',
        'switch_lang_target' => 'Ganti Bahasa ke English (EN)',
        'target_locale' => 'en',
        'switch_lang_subtitle' => 'Ubah bahasa antarmuka aplikasi',
        'settings_title' => 'Kustomisasi Tampilan & Warna',
        'settings_subtitle' => 'Buka studio pengaturan kustom sidebar dan header',
        'fullscreen_title' => 'Toggle Mode Layar Penuh (Fullscreen)',
        'fullscreen_subtitle' => 'Buka atau tutup tampilan layar penuh peramban',
        'clear_history_title' => 'Bersihkan Semua Riwayat Kunjungan',
        'clear_history_subtitle' => 'Hapus jejak riwayat halaman dari penyimpanan lokal',
        'clear_history_toast' => 'Riwayat pencarian & halaman berhasil dibersihkan.',
    ],

    'history' => [
        'subtitle' => 'Riwayat kunjungan: :url',
    ],

    'pinned' => [
        'subtitle' => 'Item disematkan di navigasi',
        'fallback_title' => 'Item :id',
        'fallback_subtitle' => 'Navigasi favorit',
    ],

    'menu_items' => [
        'docs' => [
            'title' => 'Dokumentasi',
            'subtitle' => 'Panduan pengantar dan konsep Vibe UI',
        ],
        'instalation' => [
            'title' => 'Instalasi',
            'subtitle' => 'Petunjuk setup dan instalasi paket Vibe UI',
        ],
        'directories' => [
            'title' => 'Direktori',
            'subtitle' => 'Struktur folder dan arsitektur kode sumber',
        ],
        'layouts' => [
            'title' => 'Layouts',
            'subtitle' => 'Aset CSS/JS per layout, sidebar, topbar, props, dan named slots',
        ],
        'pages' => [
            'title' => 'Membuat Halaman',
            'subtitle' => 'Buat halaman lewat vibe:page / vibe:crud atau template Blade & Livewire 3 manual',
        ],
        'design_system' => [
            'title' => 'Desain Sistem Warna',
            'subtitle' => 'Aturan semantik varian warna, pedoman UI, dan palet',
        ],
        'typography' => [
            'title' => 'Tipografi',
            'subtitle' => 'Font stack, hierarki skala teks, .vibe-prose, dan warna teks semantik',
        ],
        'appearance' => [
            'title' => 'Appearance & Tema',
            'subtitle' => 'Pengaturan tema dengan dual storage (Local Storage & Global Database + Cache)',
        ],
        'mcp' => [
            'title' => 'AI & MCP Server',
            'subtitle' => 'Hubungkan Antigravity, Cursor, Claude Code, dan Windsurf ke Vibe UI melalui Model Context Protocol',
        ],
        'shortcut' => [
            'title' => 'Keyboard Shortcuts',
            'subtitle' => 'Edit resources/js/vibe/shortcut.js untuk tambah/hapus shortcut, VibeShortcut.add(), dan atribut Blade',
        ],
        'sound' => [
            'title' => 'Suara & Umpan Balik Audio',
            'subtitle' => 'Preset Web Audio hangat (chime, pop, beep), aset MP3/WAV bawaan, dan konfigurasi config/vibe.php',
        ],
        'motion' => [
            'title' => 'Motion & Animasi',
            'subtitle' => 'Fisika pegas VibeMotion, 15 preset, paralaks scroll, countTo, dan animasi bawaan komponen',
        ],
        'form' => [
            'title' => 'Form',
            'subtitle' => 'Container form, validasi, dan handling input',
        ],
        'input' => [
            'title' => 'Input',
            'subtitle' => 'Komponen input teks, email, password, icon',
        ],
        'textarea' => [
            'title' => 'Textarea',
            'subtitle' => 'Input teks multi-baris dengan auto-resize',
        ],
        'select' => [
            'title' => 'Select',
            'subtitle' => 'Pilihan dropdown select tunggal dan ganda',
        ],
        'checkbox' => [
            'title' => 'Checkbox',
            'subtitle' => 'Pilihan multi-opsi checkbox interaktif',
        ],
        'radio' => [
            'title' => 'Radio',
            'subtitle' => 'Pilihan opsi tunggal radio button',
        ],
        'switch' => [
            'title' => 'Switch',
            'subtitle' => 'Sakelar toggle on/off modern',
        ],
        'range' => [
            'title' => 'Range Slider',
            'subtitle' => 'Slider pemilihan nilai numerik',
        ],
        'date_time' => [
            'title' => 'Date & Time',
            'subtitle' => 'Pemilih tanggal, waktu, dan rentang tanggal',
        ],
        'filepond' => [
            'title' => 'FilePond',
            'subtitle' => 'File upload drag-and-drop dengan preview',
        ],
        'editable' => [
            'title' => 'Editable',
            'subtitle' => 'Edit nilai langsung (inline) ultra-ringan untuk Livewire, REST API, tabel & kartu',
        ],
        'button' => [
            'title' => 'Button',
            'subtitle' => 'Varian tombol: primary, secondary, outline, ghost',
        ],
        'dropdown' => [
            'title' => 'Dropdown',
            'subtitle' => 'Menu dropdown kontekstual & keyboard navigate',
        ],
        'popover' => [
            'title' => 'Popover',
            'subtitle' => 'Panel interaktif melayang, hovercard & panah arah',
        ],
        'tooltip' => [
            'title' => 'Tooltip',
            'subtitle' => 'Petunjuk hover & fokus aksesibel, toggletip & atribut vibe:tooltip',
        ],
        'context' => [
            'title' => 'Context Menu',
            'subtitle' => 'Menu kontekstual klik kanan dengan positioning dinamis',
        ],
        'badge' => [
            'title' => 'Badge',
            'subtitle' => 'Pill dan tag indikator status warna-warni',
        ],
        'avatar' => [
            'title' => 'Avatar',
            'subtitle' => 'Foto profil, inisial fallback, dan indikator aktif',
        ],
        'image' => [
            'title' => 'Image',
            'subtitle' => 'Gambar teroptimasi dengan rasio aspek dan lazy load',
        ],
        'slider' => [
            'title' => 'Slider',
            'subtitle' => 'Carousel multi-kolom dengan teks, navigasi keyboard, dan fullscreen lightbox',
        ],
        'card' => [
            'title' => 'Card',
            'subtitle' => 'Wadah konten terstruktur dengan varian desain',
        ],
        'separator' => [
            'title' => 'Separator',
            'subtitle' => 'Garis pemisah horizontal dan vertikal beserta label teks opsional',
        ],
        'skeleton' => [
            'title' => 'Skeleton',
            'subtitle' => 'Placeholder animasi pemuatan untuk baris teks, avatar, dan kartu',
        ],
        'empty' => [
            'title' => 'Empty',
            'subtitle' => 'Tampilan data kosong siap pakai lengkap dengan ikon dan slot aksi',
        ],
        'list' => [
            'title' => 'List',
            'subtitle' => 'List semantik ul/ol/dl, baris, marker & detail key-value',
        ],
        'document-editor' => [
            'title' => 'Document Editor',
            'subtitle' => 'Editor TipTap v3 ala Word dengan impor/ekspor DOCX & cetak PDF',
        ],
        'grid_list' => [
            'title' => 'Grid List',
            'subtitle' => 'Daftar item berbasis kartu grid interaktif',
        ],
        'header' => [
            'title' => 'Header',
            'subtitle' => 'Bilah navigasi atas (sticky & default)',
        ],
        'nav' => [
            'title' => 'Nav',
            'subtitle' => 'Navigasi pohon, pinnable items, dan riwayat',
        ],
        'breadcrumb' => [
            'title' => 'Breadcrumb',
            'subtitle' => 'Navigasi hierarki jejak halaman pengguna',
        ],
        'table' => [
            'title' => 'Table',
            'subtitle' => 'Penyajian data tabel HTML sederhana dan elegan',
        ],
        'grid' => [
            'title' => 'Grid',
            'subtitle' => 'Sistem tata letak kolom responsif CSS grid',
        ],
        'datatable' => [
            'title' => 'DataTable',
            'subtitle' => 'Tabel canggih dengan sorting, filter, pagination',
        ],
        'pagination' => [
            'title' => 'Pagination',
            'subtitle' => 'Navigasi halaman Tailwind + Livewire lengkap dengan target gulir scrollTo',
        ],
        'stat' => [
            'title' => 'Stat',
            'subtitle' => 'Kartu metrik KPI dengan indikator tren naik/turun dan tautan interaktif',
        ],
        'toc' => [
            'title' => 'Daftar Isi (TOC)',
            'subtitle' => 'Daftar isi sticky otomatis dengan pemindai heading DOM dan scrollspy Alpine',
        ],
        'alert' => [
            'title' => 'Alert',
            'subtitle' => 'Pemberitahuan peringatan info, sukses, bahaya',
        ],
        'toast' => [
            'title' => 'Toast',
            'subtitle' => 'Notifikasi pop-up dinamis via JavaScript/Alpine',
        ],
        'modal' => [
            'title' => 'Modal',
            'subtitle' => 'Dialog overlay, spotlight, dan popup konfirmasi',
        ],
        'sheet' => [
            'title' => 'Sheet',
            'subtitle' => 'Panel laci samping geser (drawer sidebar)',
        ],
        'tabs' => [
            'title' => 'Tabs',
            'subtitle' => 'Peralihan panel konten berbasis tab',
        ],
        'highlight' => [
            'title' => 'Highlight',
            'subtitle' => 'Penyorot sintaks kode dengan tema bervariasi',
        ],
        'highlightjs' => [
            'title' => 'Highlight',
            'subtitle' => 'Penyorot sintaks kode dengan tema bervariasi',
        ],
        'clipboard' => [
            'title' => 'Clipboard',
            'subtitle' => 'Tombol salin ke clipboard, target & kotak read-only',
        ],
        'chart' => [
            'title' => 'Chart',
            'subtitle' => 'Grafik batang, garis, donat, dan tren performa',
        ],
        'calendar' => [
            'title' => 'Kalender',
            'subtitle' => 'Kalender jadwal acara interaktif dengan tampilan Bulan, Minggu, Hari, dan Agenda',
        ],
        'chat' => [
            'title' => 'Chat Bubble',
            'subtitle' => 'Utas obrolan dua sisi, kiri semua, atau kanan semua dengan lampiran, reaksi, dan komposer live',
        ],
        'dashboard_products' => [
            'title' => 'Dashboard: Semua Produk',
            'subtitle' => 'Ringkasan analitik penjualan, inventori, dan produk',
        ],
        'settings' => [
            'title' => 'Pengaturan Tampilan',
            'subtitle' => 'Kustomisasi tema warna, palet, sidebar, dan header',
        ],
        'auth_overview' => [
            'title' => 'Ikhtisar Autentikasi',
            'subtitle' => 'Arsitektur, starter kit, dan panduan fitur sistem autentikasi Vibe UI',
        ],
        'auth_installation' => [
            'title' => 'Instalasi Autentikasi',
            'subtitle' => 'Scaffolding CLI vibe:auth, starter kit, dan setup dependensi WebAuthn',
        ],
        'auth_confirm' => [
            'title' => 'Konfirmasi Password',
            'subtitle' => 'Sudo mode konfirmasi kata sandi sebelum aksi sensitif dijalankan',
        ],
        'auth_idle' => [
            'title' => 'Idle Timeout',
            'subtitle' => 'Kunci sesi otomatis dengan hitung mundur karena inaktivitas pengguna',
        ],
        'auth_two_factor' => [
            'title' => 'Two-Factor Authentication (2FA)',
            'subtitle' => 'Verifikasi dua langkah berbasis TOTP dan pemindaian QR Code',
        ],
        'auth_passkey' => [
            'title' => 'Passkey (WebAuthn)',
            'subtitle' => 'Autentikasi biometrik modern tanpa password via TouchID, FaceID, & FIDO2',
        ],
        'auth_qr_login' => [
            'title' => 'Login QR Code',
            'subtitle' => 'Login lintas perangkat dengan Pusher (default) atau driver broadcasting Laravel yang dapat diganti',
        ],
        'input_standard' => [
            'title' => 'Input Standar',
            'subtitle' => 'Input teks, password, email, prefix icon, dan helper text',
        ],
        'input_otp' => [
            'title' => 'Input OTP',
            'subtitle' => 'Input One-Time Password multi-kotak interaktif dengan auto-focus',
        ],
        'input_currency' => [
            'title' => 'Input Currency',
            'subtitle' => 'Input format mata uang Rupiah dan angka terformat otomatis secara real-time',
        ],
        'input_number' => [
            'title' => 'Input Number',
            'subtitle' => 'Input angka numerik dengan pemisah ribuan otomatis, kontrol data bersih, dan stepper',
        ],
        'input_phone' => [
            'title' => 'Input Phone',
            'subtitle' => 'Input nomor telepon dengan pemilih kode negara otomatis',
        ],
        'show' => [
            'title' => 'Show Component',
            'subtitle' => 'Data binding reaktif dan populating data klien otomatis ke elemen HTML',
        ],
        'accordion' => [
            'title' => 'Accordion',
            'subtitle' => 'Panel lipat collapsible disclosure & daftar FAQ interaktif',
        ],
        'dynamic_form' => [
            'title' => 'Dynamic Form',
            'subtitle' => 'Form repeater penambahan baris input dinamis (add more row)',
        ],
        'display_qrcode' => [
            'title' => 'Display QR Code',
            'subtitle' => 'Generator SVG QR Code vektor standar ISO/IEC 18004 tanpa dependensi pihak ketiga',
        ],
        'settings_appearance' => [
            'title' => 'Pengaturan Tampilan',
            'subtitle' => 'Kustomisasi tema warna, palet, sidebar, dan header studio',
        ],
        'settings_account' => [
            'title' => 'Pengaturan Akun',
            'subtitle' => 'Profil pengguna, username, email, dan informasi akun',
        ],
        'settings_security' => [
            'title' => 'Pengaturan Keamanan',
            'subtitle' => 'Ubah kata sandi, sudo mode, dan proteksi akun pengguna',
        ],
        'settings_passkey' => [
            'title' => 'Pengaturan Passkey',
            'subtitle' => 'Manajemen kunci keamanan biometrik dan kredensial FIDO2',
        ],
        'settings_login_history' => [
            'title' => 'Riwayat Login',
            'subtitle' => 'Log aktivitas sesi login, browser, dan alamat IP pengguna',
        ],
    ],
];
