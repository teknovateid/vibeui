<?php

return [
    'badge' => 'Arsitektur Layout',
    'subtitle' => 'Panduan Kustomisasi Penuh, Isolasi Tema & Asset Per-Layout',
    'title' => 'Layouts & Kustomisasi Mendalam',
    'description' => 'Setiap panel maupun auth layout di Vibe UI memiliki CSS, JavaScript, struktur DOM, Named Slots, dan token warna terisolasi yang dapat di-override per layout tanpa saling bocor saat navigasi SPA maupun Livewire wire:navigate.',

    'hero_actions' => [
        'demo' => 'Demo Switcher Live',
        'tutorial' => 'Buat Layout Kustom',
        'theming' => 'Warna Berbeda per Layout',
    ],

    'sections' => [
        'architecture' => [
            'title' => '1. Pilihan Panel & Auth Layout Bawaan',
            'desc' => 'Vibe UI memaketkan layout panel (<code>sidebar</code>, <code>sidebar-classic</code>, <code>topbar</code>) dan layout autentikasi (<code>auth.layouts.card</code>, <code>auth.layouts.simple</code>, <code>auth.layouts.split</code>). Masing-masing me-load bundle CSS/JS sendiri melalui <code>@vite</code> di dalam komponennya.',
            'preview_demo' => 'Buka Demo Live',
            'cards' => [
                'sidebar' => [
                    'title' => 'Modern Sidebar (sidebar)',
                    'tag' => 'Inset / Floating',
                    'desc' => 'Kanvas inset membulat di layar md+, sticky header mulus tanpa border pemisah, nav pill modern, dan icon-rail minify.',
                ],
                'sidebar_classic' => [
                    'title' => 'Classic Sidebar (sidebar-classic)',
                    'tag' => 'Flush Admin',
                    'desc' => 'Grid admin klasik datar penuh tanpa inset, batas border tegas, densitas kompak, dan indikator garis kiri.',
                ],
                'topbar' => [
                    'title' => 'Horizontal Topbar (topbar)',
                    'tag' => 'Responsive Navbar',
                    'desc' => 'Header navigasi horizontal satu struktur DOM yang otomatis mengukur overflow lalu berpindah ke menu popover/drawer.',
                ],
            ],
            'auth_note' => 'Butuh halaman login/register terpisah? Gunakan <code class="font-mono text-foreground">&lt;x-auth.layouts.card&gt;</code>, <code class="font-mono text-foreground">&lt;x-auth.layouts.simple&gt;</code>, atau <code class="font-mono text-foreground">&lt;x-auth.layouts.split&gt;</code> yang juga mendukung <code class="font-mono text-foreground">panel</code>, <code class="font-mono text-foreground">cssVars</code>, <code class="font-mono text-foreground">styles</code>, dan <code class="font-mono text-foreground">scripts</code>.',
        ],

        'anatomy' => [
            'title' => '2. Anatomi Base Layout & Kontrak Isolasi',
            'desc' => 'Semua layout panel maupun kustom idealnya membungkus base shell (<code>base.blade.php</code>) atau memenuhi kontrak HTML di bawah agar Anti-FOUC, theme switcher, overlay teleport, dan Livewire <code>wire:navigate</code> berjalan konsisten.',
            'callout_title' => 'Mengapa class scope dan inline style ditaruh pada <body> sekaligus .layout-root?',
            'callout_desc' => 'Overlay seperti <code>&lt;vibe:alert&gt;</code>, <code>&lt;vibe:toast&gt;</code>, <code>@isset($overlays)</code>, dan modal/dropdown dengan <code>x-teleport="body"</code> dirender sebagai anak langsung <code>&lt;body&gt;</code> di luar <code>.layout-root</code>. Dengan menempelkan <code>style="$cssVarsStyle"</code> dan class <code>panel-{nama}</code> serta <code>layout-theme-{style}</code> pada <code>&lt;body&gt;</code> sekaligus <code>.layout-root</code>, warna tema ikut terwarisi ke seluruh overlay sementara selektor JS <code>document.querySelector(\'.layout-*\')</code> tetap menunjuk ke shell utama.',
            'layers' => [
                'head_title' => '<head> Kontrak Asset & Anti-FOUC',
                'head_desc' => 'Wajib menyertakan <code>@vibeStyles</code> (injeksi mode terang/gelap & restore scroll), <code>csrf-token</code>, entry global <code>resources/css/app.css</code>, serta aset per-layout di dalam <code>@pushOnce(\'head\', \'vibe-layout-...\')</code> berkey unik.',
                'body_title' => '<body> Scope Warna & Overlay',
                'body_desc' => 'Membawa class <code>layout-theme-{layout}</code>, <code>panel-{panel}</code>, dan inline <code>style</code> token tema sehingga body, halaman, toast, alert, dan modal teleport mewarisi palet yang identik.',
                'root_title' => '.layout-root Shell Struktural',
                'root_desc' => 'Menampung class struktural <code>layout-{style}</code>, <code>shell-{shell}</code>, dan state sidebar. <code>core.js</code> menyinkronkan class ini ke <code>&lt;html&gt;</code> setiap selesai <code>wire:navigate</code>.',
            ],
        ],

        'theming' => [
            'title' => '3. Warna, Tipografi & Dark Mode Berbeda per Layout',
            'desc' => 'Berkat Tailwind v4 <code>@theme inline</code> dan <code>:where(:root)</code> di <code>resources/css/vibe/app.css</code>, setiap layout atau panel bebas memakai warna latar, primary, radius, font, dan chart yang bertolak belakang satu sama lain.',
            'tab_inline' => 'Cara A: Prop :cssVars (Cepat & Dinamis)',
            'tab_css' => 'Cara B: File CSS Per-Layout + Dark Mode',
            'inline_desc' => 'Kirimkan array ke prop <code>:cssVars</code> (boleh langsung nama token tanpa prefix <code>--</code> untuk token tema, seperti <code>background</code>, <code>primary</code>, <code>sidebar</code>, <code>card</code>, maupun dengan <code>--</code>). Misal layout sidebar memakai latar putih & primary hitam, sementara layout admin/topbar memakai latar abu-abu & primary biru.',
            'css_desc' => 'Untuk perbedaan kompleks beserta dukungan Mode Gelap otomatis, deklarasikan CSS custom properties di file CSS layout masing-masing di bawah selector <code>.panel-{nama}</code> / <code>.layout-{nama}</code> beserta varian <code>.dark</code>-nya.',
            'warning_title' => 'Hindari override :root tanpa scope di CSS per-layout',
            'warning_desc' => 'Livewire <code>wire:navigate</code> mempertahankan tag <code>&lt;link&gt;</code>/<code>&lt;style&gt;</code> yang sudah pernah dimuat di <code>&lt;head&gt;</code>. Jika CSS layout A menulis <code>:root { --primary: black; }</code>, warna tersebut akan bocor ke layout B saat berpindah halaman. Selalu scope di dalam <code>.panel-*</code>, <code>.layout-theme-*</code>, atau <code>.layout-*</code>.',
            'tokens_title' => 'Daftar Token Semantik yang Bisa Di-Override per Layout',
            'tokens_columns' => ['Kategori', 'Token (tulis dengan atau tanpa -- di :cssVars)', 'Pengaruh Visual'],
            'tokens_rows' => [
                ['Permukaan Utama', 'background, foreground, card, card-foreground, popover, popover-foreground', 'Warna dasar body, kanvas konten, kartu, popover, dan teks utama.'],
                ['Aksen & Interaksi', 'primary, primary-foreground, secondary, secondary-foreground, muted, muted-foreground, ring', 'Tombol utama, badge aktif, focus ring, highlight input, dan surface redup.'],
                ['Sidebar & Header', 'sidebar, sidebar-foreground, sidebar-border, header, header-foreground, header-border, nav-active-bg, nav-active-fg, nav-hover-bg, nav-indicator', 'Warna tray navigasi samping, bar atas, border shell, serta item menu aktif/hover.'],
                ['Status & Chart', 'success, warning, destructive, info, chart-1..chart-5', 'Alert, toast, validasi form, serta palet grafik Vibe Chart otomatis.'],
                ['Geometri & Font', 'font-sans, radius, radius-xs..4xl, --vibe-layout-radius, --vibe-layout-gap, --vibe-layout-content-padding, --vibe-layout-content-max-width', 'Membulatkan/menajamkan sudut shell, jarak antar panel, lebar maksimum kontainer, dan jenis font.'],
            ],
        ],

        'props_slots' => [
            'title' => '4. Referensi Lengkap Props & Named Slots',
            'desc' => 'Setiap layout mengekspos props konfigurasi serta named slots Blade agar Anda bisa mengganti logo, menu, header, footer, hingga latar belakang tanpa menyentuh file inti komponen.',
            'tab_sidebar' => 'Sidebar & Classic',
            'tab_topbar' => 'Topbar',
            'tab_auth' => 'Auth Layouts',
            'tab_slots' => 'Semua Named Slots',
            'sidebar_props' => [
                ['panel', 'string|null', 'null', 'Identifier panel (menambahkan class <code>panel-{nama}</code> pada <code>&lt;body&gt;</code>, <code>.layout-root</code>, dan <code>&lt;html&gt;</code>).'],
                ['shell', 'string', 'inset / flush', 'Arsitektur frame konten: <code>inset</code>, <code>floating</code> (pada <code>sidebar</code>), atau <code>flush</code> (default <code>sidebar-classic</code>).'],
                ['headerVariant', 'string', 'sticky / default', 'Mode bar atas panel (<code>sticky</code> atau <code>default</code> statis).'],
                ['sticky', 'bool', 'true / false', 'Aktifkan posisi lengket header serta efek <code>sticky-header</code>.'],
                ['headerSize', 'string', 'sm', 'Ukuran padding bar header (<code>sm</code>, <code>default</code>, <code>lg</code>).'],
                ['sidebarPosition', 'string', 'left', 'Letak tray sidebar: <code>left</code> atau <code>right</code>.'],
                ['sidebarBehavior', 'string', 'minify', 'Perilaku collapse sidebar desktop: <code>minify</code> (icon-rail) atau collapse penuh.'],
                ['sidebarSize / minSize / maxSize / minifiedSize / mobileSize', 'int', '260 / 150 / 420 / 76 / 280', 'Ukuran pixel default, batas drag resize, ukuran minify rail, dan drawer mobile.'],
                ['sidebarResizable / sidebarPersist', 'bool', 'true / true', 'Izinkan drag-resize lebar sidebar dan simpan lebar di storage browser.'],
                ['navVariant / navDensity / navIndicator / navPinnable', 'string / bool', 'null / default / false / true', 'Gaya item navigasi (<code>null</code>, <code>primary</code>, <code>line</code>), kerapatan (<code>default</code>, <code>compact</code>), garis aksen, serta fitur pin menu.'],
                ['showSearch / showFullscreen / showNotifications / showHistory / showUserMenu', 'bool', 'true', 'Toggle utilitas bawaan header & footer sidebar secara selektif.'],
                ['containerMaxWidth', 'string', '1600px', 'Lebar maksimum area konten utama (mengisi <code>--vibe-layout-content-max-width</code>).'],
                ['cssVars', 'array', '[]', 'Peta token CSS kustom (mis. <code>[\'background\' => \'white\', \'primary\' => \'black\', \'radius\' => \'1rem\']</code>).'],
                ['styles / scripts', 'array', '[] / []', 'Daftar aset CSS/JS tambahan lokal Vite atau URL eksternal khusus halaman ini.'],
                ['includeDefaultAssets', 'bool', 'true', 'Setel ke <code>false</code> jika layout ingin 100% mengganti CSS & JS bawaannya dengan stylesheet sendiri.'],
                ['bodyClass', 'string|null', 'null', 'Class Tailwind tambahan pada tag <code>&lt;body&gt;</code> yang digabung via <code>twMerge</code>.'],
            ],
            'topbar_props' => [
                ['panel', 'string|null', 'null', 'Identifier panel (menambahkan class <code>panel-{nama}</code> untuk isolasi CSS/JS).'],
                ['shell', 'string', 'horizontal', 'Penanda class shell horizontal (<code>shell-horizontal</code>).'],
                ['headerVariant / sticky', 'string / bool', 'sticky / true', 'Menjadikan navbar topbar menempel di atas viewport saat scroll.'],
                ['collapseMode', 'string', 'auto', 'Mode overflow menu horizontal ke tombol hamburger/sheet (<code>auto</code>).'],
                ['hoverPreview', 'bool', 'true', 'Tampilkan preview dropdown submenu horizontal saat hover.'],
                ['showSearch / showFullscreen / showNotifications / showUserMenu', 'bool', 'true', 'Menampilkan atau menyembunyikan tombol aksi di sisi kanan navbar.'],
                ['containerMaxWidth', 'string', '1600px', 'Lebar maksimum konten halaman.'],
                ['cssVars / styles / scripts / includeDefaultAssets / bodyClass', 'mixed', '[] / [] / [] / true / null', 'Override token warna, injeksi aset per halaman, nonaktifkan aset bawaan, atau tambah class body.'],
            ],
            'auth_props' => [
                ['title / description / status', 'string|null', 'null', 'Judul halaman, subjudul form auth, serta status sesi/validasi.'],
                ['hideHeader', 'bool', 'false', 'Sembunyikan blok judul header default untuk halaman login full-custom.'],
                ['maxWidth', 'string', '28rem / 24rem', 'Lebar kotak form auth (mengisi variabel <code>--vibe-auth-max-width</code>).'],
                ['surface', 'string', 'elevated', 'Khusus <code>auth.layouts.card</code>: gaya kartu seperti <code>elevated</code> atau <code>glass</code>.'],
                ['backdropPattern', 'string', 'radial', 'Pola latar auth <code>card</code>/<code>simple</code> (<code>radial</code>, <code>grid</code>, <code>none</code>).'],
                ['mediaPosition / ambientGlow', 'string / bool', 'left / true', 'Khusus <code>auth.layouts.split</code>: posisi panel showcase (<code>left</code>/<code>right</code>) & efek glow aksen.'],
                ['panel / bodyClass / cssVars / styles / scripts / includeDefaultAssets', 'mixed', 'null / null / []', 'Mendukung tema per panel auth, override warna via <code>:cssVars</code>, serta CSS/JS terpisah.'],
            ],
            'slots_rows' => [
                ['default ($slot)', 'Konten utama halaman di dalam <code>&lt;main&gt;</code> (panel) atau kotak form (auth).'],
                ['brand / brandMini', 'Logo penuh sidebar/navbar serta logo ringkas saat sidebar berada pada mode <code>is-minified</code>.'],
                ['sidebarHeader / sidebarBeforeMenu / sidebarMenu / sidebarAfterMenu / sidebarFooter', 'Kustomisasi penuh kepala sidebar, widget di atas/bawah menu, daftar navigasi, hingga kartu profil bawah.'],
                ['topbarMenu / sheetMenu', 'Ganti menu horizontal topbar desktop sekaligus menu drawer responsif layar kecil.'],
                ['headerStart / headerCenter / headerActions', 'Tambahkan breadcrumb, command switcher, filter global, atau tombol aksi di header.'],
                ['subHeader / footer', 'Pita sekunder persis di bawah navbar (<code>topbar</code>) dan footer halaman bawah (<code>topbar</code> / <code>auth</code>).'],
                ['backdrop / modals / overlays', 'Kustomisasi backdrop mobile sidebar, inject modal yang ikut <code>wire:navigate</code>, atau overlay bebas di akhir <code>&lt;body&gt;</code>.'],
                ['seo / head / body', 'Tag meta tambahan dalam <code>&lt;head&gt;</code> atau script sebelum <code>&lt;/body&gt;</code>.'],
                ['branding (auth.layouts.split) & header (auth)', 'Ganti total kolom visual showcase kiri/kanan pada layout split dan header di atas form auth.'],
            ],
        ],

        'custom_tutorial' => [
            'title' => '5. Tutorial Lengkap: Membuat Custom Layout yang Sangat Berbeda',
            'desc' => 'Ingin membuat workspace bergaya IDE / Cockpit 3 kolom dengan rail ikon di kiri, panel inspector di kanan, dock mobile di bawah, palet warna Indigo-Slate + aksen Amber, dan shortcut keyboard <code>Cmd/Ctrl+I</code>? Ikuti 4 langkah lengkap di bawah ini.',
            'base_vs_scratch_title' => 'Membungkus base.blade.php vs Membuat HTML Penuh Dari Nol',
            'base_vs_scratch_desc' => 'Di aplikasi pengguna (setelah menjalankan <code>php artisan vibe:layout ...</code>), Anda dapat langsung membungkus <code>&lt;x-panel.layouts.base&gt;</code> (atau <code>&lt;x-docs.layouts.base&gt;</code> di repo pengembangan ini) agar tidak perlu menulis ulang tag <code>&lt;head&gt;</code>, <code>@vibeStyles</code>, Livewire hooks, idle tracker, toast, dan alert. Jika ingin HTML 100% mandiri, ikuti kontrak <code>&lt;head&gt;</code> + <code>&lt;body&gt;</code> pada Bagian 2.',
            'step1_title' => 'Langkah 1 — Komponen Blade Struktur DOM Baru (3 Kolom + Dock Mobile)',
            'step2_title' => 'Langkah 2 — CSS Terisolasi (.layout-cockpit & .panel-studio) dengan Warna & Grid Sendiri',
            'step3_title' => 'Langkah 3 — JavaScript Lifecycle Aman wire:navigate (Toggle Inspector & Shortcut)',
            'step4_title' => 'Langkah 4 — Registrasi Vite Entry & Pemakaian di Halaman',
        ],

        'js_lifecycle' => [
            'title' => '6. Siklus Hidup JavaScript & Event Layout (core.js)',
            'desc' => 'File <code>resources/js/vibe/layouts/core.js</code> menyediakan runtime bersama agar layout baru tetap sinkron setelah navigasi <code>wire:navigate</code> dan pergantian tema.',
            'hooks' => [
                ['registerLayoutHook(flag, callback)', 'Mendaftarkan runtime global lalu otomatis menjalankan <code>callback</code> pada load awal dan setiap event <code>livewire:navigated</code> tanpa duplikasi listener.'],
                ['syncRootAttributes()', 'Menyalin class <code>layout-*</code>, <code>layout-group-*</code>, <code>panel-*</code>, <code>shell-*</code>, dan <code>sidebar-state-*</code> ke elemen <code>&lt;html&gt;</code> serta memicu event <code>vibe:layout-changed</code> jika layout berganti.'],
                ['vibeLayoutShell({ sidebarId })', 'Helper Alpine <code>x-data</code> untuk sinkronisasi tema (<code>isDark</code>, <code>toggleTheme</code>), fullscreen, state sidebar, dan penutupan mobile backdrop.'],
                ['initStickyHeaders(scope)', 'Fallback <code>IntersectionObserver</code> otomatis untuk menambahkan class <code>.is-stuck</code> pada <code>.sticky-header</code> bagi browser yang belum mendukung CSS <code>scroll-state(stuck: top)</code>.'],
            ],
            'events_title' => 'Window Events yang Dapat Didengarkan',
            'events_rows' => [
                ['vibe:layout-changed', '{ previous, current }', 'Dipicu otomatis saat berpindah antar layout berbeda (mis. dari <code>layout-sidebar</code> ke <code>layout-topbar</code> atau <code>layout-cockpit</code>).'],
                ['vibe-theme-changed', '{ mode, isDark }', 'Dipicu setiap pengguna mengganti mode terang/gelap atau preset tampilan.'],
                ['livewire:navigated / livewire:navigating', 'Event Livewire', 'Gunakan <code>livewire:navigated</code> untuk menginisialisasi DOM baru dan <code>livewire:navigating</code> untuk membersihkan listener/observer DOM lama.'],
            ],
        ],

        'cli' => [
            'title' => '7. Scaffolding Panel Baru via Artisan CLI',
            'desc' => 'Gunakan perintah Artisan bawaan agar route, view settings, menu terpisah, dan file override CSS/JS langsung terbentuk rapi tanpa konfigurasi manual yang panjang.',
            'tree_title' => 'Struktur File yang Dihasilkan untuk Panel "studio"',
        ],

        'checklist' => [
            'title' => '8. Checklist & Praktik Terbaik Layout Kustom',
            'desc' => 'Pastikan hal-hal berikut terpenuhi sebelum membawa layout baru ke produksi:',
            'dos_title' => 'Wajib Dilakukan (Do)',
            'dos' => [
                'Scope semua aturan CSS layout baru di bawah class <code>.layout-nama</code>, <code>.panel-nama</code>, atau <code>.layout-theme-nama</code> + varian <code>.dark</code>.',
                'Gunakan kunci unik di <code>@pushOnce(\'head\', \'vibe-layout-{panel}-{style}\')</code> agar multi-panel dengan base style sama tidak bertabrakan.',
                'Wariskan prop <code>:cssVars</code> dan class scope ke <code>&lt;body&gt;</code> dan <code>.layout-root</code> (otomatis jika membungkus <code>base.blade.php</code>) supaya modal/alert/toast ikut berubah warna.',
                'Gunakan tag <code>&lt;vibe:*&gt;</code>, styling berbasis class (bukan <code>[data-*]</code>), serta properti logis CSS (<code>inline-size</code>, <code>padding-inline</code>, <code>100dvh</code>).',
                'Jalankan <code>php artisan optimize:clear</code> (dan <code>php artisan vibe:sync</code> jika mengubah folder <code>resources/</code> paket) setiap selesai mengubah aset.',
            ],
            'donts_title' => 'Hindari (Don\'t)',
            'donts' => [
                'Jangan menaruh selector telanjang <code>:root { --primary: ...; }</code> di file CSS per-layout karena akan mencemari layout lain saat <code>wire:navigate</code>.',
                'Jangan menambahkan class <code>layout-sidebar</code> atau <code>layout-topbar</code> pada <code>&lt;body&gt;</code> (pakai <code>layout-theme-*</code>) agar <code>document.querySelector(\'.layout-sidebar\')</code> tidak salah memilih <code>&lt;body&gt;</code>.',
                'Jangan lupa membersihkan <code>keydown</code>, <code>PointerEvent</code>, atau <code>ResizeObserver</code> pada event <code>livewire:navigating</code>.',
                'Jangan menonaktifkan Vite dengan <code>npm run build</code> saat pengembangan aktif memakai server <code>vite</code>.',
            ],
        ],
    ],

    'demo' => [
        'title' => 'Demo Live Switcher Layout',
        'subtitle' => 'Menampilkan gaya layout: :style',
        'back_to_docs' => 'Kembali ke Dokumentasi',
        'switch_hint' => 'Pilih style layout di bawah ini untuk melihat perbedaan CSS, JS, warna, dan tata letak shell secara langsung:',
        'sample_card_title' => 'Inspeksi Shell Terisolasi',
        'sample_card_desc' => 'Perhatikan bagaimana radius kanvas, header, navigasi, dan tata letak utama berubah total per layout tanpa kebocoran style saat wire:navigate.',
    ],
];
