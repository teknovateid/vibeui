<?php

return [
    'chart' => [
        'title' => 'Grafik (Chart)',
        'description' => 'Pembungkus React Chart.js v4 yang mendukung grafik Kartesius, Radial, dan Relasional, prop ringkas (`type`, `data`, `options`), sparkline, zoom & pan, resolusi token warna OKLCH otomatis, reaktivitas tema terang/gelap lewat MutationObserver, serta API imperatif `ref` (`VibeChartHandle`).',
        'usage' => [
            'desc' => 'Berikan objek `config` Chart.js standar — atau prop ringkas terpisah `type`, `data`, dan `options` — ke `<VibeChart>`. Default memakai `type="line"`, `height={300}`, serta sinkronisasi OKLCH terang/gelap otomatis.',
        ],
        'sections' => [
            'variants' => [
                'title' => 'Tipe Grafik Utama (`bar`, `line`, `doughnut`)',
                'desc' => 'Tampilkan diagram batang vertikal, kurva garis berarsir, atau donat secara langsung dengan token warna Vibe serta tinggi responsif.',
            ],
            'bar_variations' => [
                'title' => 'Variasi Batang (Horizontal, Bertumpuk, Mengambang & Divergen)',
                'desc' => 'Atur batang horizontal (`indexAxis: \'y\'`), seri bertumpuk vertikal/horizontal, rentang interval `[min, max]`, serta arus kas divergen positif/negatif.',
            ],
            'line_variations' => [
                'title' => 'Variasi Garis & Area (Bertangga, Putus-putus, Bertumpuk & Batas Nol)',
                'desc' => 'Gabungkan data aktual solid dengan target garis putus-putus, kurva bertangga (`stepped`), area bertumpuk, dan isian warna di atas/bawah sumbu nol via `fill: { target: \'origin\', above, below }`.',
            ],
            'radial_relational' => [
                'title' => 'Grafik Radial & Relasional (Gauge, Pie, Radar, Polar Area, Scatter & Bubble)',
                'desc' => 'Render pengukur setengah lingkaran (`circumference: 180`), pie, poligon radar multi-sumbu, polar area, korelasi sebar `{x, y}`, serta bubble berbobot `{x, y, r}`.',
            ],
            'mixed_sparkline' => [
                'title' => 'Grafik Campuran & Kartu KPI Sparkline',
                'desc' => 'Gabungkan seri Batang dan Garis pada dua sumbu (`y` dan `y1`), atau aktifkan `sparkline` di dalam kartu `<Stat>` untuk menyembunyikan legenda dan sumbu secara otomatis.',
            ],
            'dataset' => [
                'title' => 'Prop Ringkas (`type`, `data`, `options`) & Pergantian Reaktif',
                'desc' => 'Berikan `type`, `data`, dan `options` secara terpisah tanpa harus merakit objek `config` utuh. Perubahan tipe atau dataset memperbarui kanvas dengan bersih tanpa kebocoran memori.',
            ],
            'colors' => [
                'title' => 'Token Warna Vibe & Sinkronisasi Mode Gelap Otomatis',
                'desc' => 'Gunakan token semantik (`chart-1`–`chart-5`, `primary`, `success`, `warning`, `destructive`) lengkap dengan opasitas garis miring (`success/20`, `chart-1/25`). Tema terang/gelap memperbarui grid, sumbu, tooltip, dan seri secara instan.',
            ],
            'custom_scales' => [
                'title' => 'Format Label Sumbu, Dua Sumbu Y & Drilldown Klik',
                'desc' => 'Format label angka sumbu lewat `scales.*.ticks.callback`, padukan dua sumbu Y kiri/kanan (`y`/`y1`), dan tangkap titik atau batang yang diklik melalui `options.onClick`.',
            ],
            'zoom_pan' => [
                'title' => 'Eksplorasi Data: Zoom, Pan & Ekspor PNG via `ref`',
                'desc' => 'Aktifkan `zoom` (memuat `chartjs-plugin-zoom` secara malas hanya di browser agar aman untuk SSR) lalu hubungkan `ref` bertipe `VibeChartHandle` untuk memanggil `zoom()`, `resetZoom()`, `pan()`, dan `download()`.',
                'callout_title' => 'Pemuatan Malas Plugin Zoom yang Aman SSR',
                'callout_body' => '`chartjs-plugin-zoom` diimpor secara dinamis hanya di lingkungan browser saat `zoom` atau `config.options.plugins.zoom` aktif sehingga bundle SSR tetap aman.',
            ],
            'states' => [
                'title' => 'Skeleton Memuat, State Kosong & Tinggi Responsif',
                'desc' => 'Aktifkan `loading` untuk menampilkan skeleton animasi batang sesuai tinggi kontainer, beralih ke `<ChartEmpty>` saat query kosong, atau gunakan unit CSS cair seperti `clamp(200px, 32vw, 280px)`.',
            ],
            'plugins' => [
                'title' => 'Skala Logaritmik, Judul Bawaan & Plugin Kanvas `beforeDraw`',
                'desc' => 'Jalankan skala logaritmik Chart.js lengkap bersama `plugins.title`, `plugins.subtitle`, serta plugin kanvas kustom `beforeDraw`.',
            ],
            'performance' => [
                'title' => 'Animasi Progresif & Desimasi Data LTTB',
                'desc' => 'Rampingkan dataset telemetri berfrekuensi tinggi (600+ titik) tanpa kehilangan bentuk puncak visual menggunakan `parsing: false` dan `plugins.decimation: { algorithm: \'lttb\' }` pada skala linier.',
            ],
            'a11y' => [
                'title' => 'Aksesibilitas (`label` / `ariaLabel`) & Tabel Cadangan',
                'desc' => 'Teruskan deskripsi ringkas lewat `label` langsung ke `<canvas role="img">` dan sertakan tabel HTML semantik pada `fallback` di dalam `<canvas>` untuk pembaca layar.',
            ],
        ],
        'props' => [
            'id' => 'ID DOM opsional pada elemen pembungkus `<div>`.',
            'config' => 'Objek lengkap `ChartConfiguration` Chart.js v4 yang diklon dan diberi tema otomatis.',
            'type' => 'Tipe grafik ringkas ketika `config` tidak diberikan.',
            'data' => 'Objek `ChartData` ringkas saat menggunakan prop terpisah.',
            'options' => 'Objek `ChartOptions` ringkas saat menggunakan prop terpisah.',
            'sparkline' => 'Menyembunyikan legenda dan skala `x`/`y` otomatis untuk grafik KPI mini.',
            'zoom' => 'Mendaftarkan `chartjs-plugin-zoom` secara malas untuk zoom roda/cubit dan geser horizontal, atau menerima konfigurasi plugin kustom.',
            'height' => 'Tinggi wadah kanvas dalam `px` (`number`) atau unit CSS valid (`string`).',
            'loading' => 'Menampilkan animasi skeleton batang sebelum grafik dimuat.',
            'label' => 'Deskripsi aksesibel yang diteruskan ke `<canvas role="img" aria-label>` (prioritas di atas `ariaLabel`).',
            'ariaLabel' => 'Label aksesibel cadangan pada `<canvas role="img">` ketika `label` kosong.',
            'fallback' => 'Konten `ReactNode` cadangan (mis. `<table>` semantik) di dalam `<canvas>` untuk pembaca layar.',
            'className' => 'Kelas utilitas Tailwind tambahan pada pembungkus luar `.vibe-chart`.',
        ],
        'propGroups' => [
            'handle' => [
                'title' => '`VibeChartHandle` (Metode `ref`)',
                'desc' => 'Metode imperatif yang diekspos melalui `useRef<VibeChartHandle>(null)` pada `<VibeChart ref={...} />`.',
                'headers' => ['Metode', 'Tanda Tangan', 'Deskripsi'],
                'items' => [
                    'getChart' => 'Mengembalikan instance Chart.js aktif (atau `null` saat memuat/belum terpasang).',
                    'getCanvas' => 'Mengembalikan elemen DOM `<canvas>` yang mendasarinya.',
                    'zoom' => 'Melakukan zoom masuk (`> 1`) atau keluar (`< 1`) secara terprogram saat plugin zoom aktif.',
                    'resetZoom' => 'Mengembalikan batas zoom dan pan ke posisi viewport awal.',
                    'pan' => 'Menggeser viewport grafik berdasarkan delta piksel atau objek `{ x, y }`.',
                    'download' => 'Mengekspor kanvas grafik aktif menjadi unduhan gambar PNG (`vibe-chart.png` default).',
                    'update' => 'Memicu pembaruan `chart.update(mode)` secara manual untuk mutasi data imperatif.',
                ],
            ],
            'theme' => [
                'title' => 'Utilitas Tema OKLCH Grafik',
                'desc' => 'Fungsi utilitas yang diekspor dari `vibeui` untuk menyelesaikan token CSS Vibe pada plugin Chart.js kustom.',
                'headers' => ['Utilitas', 'Tanda Tangan', 'Catatan'],
                'items' => [
                    'applyVibeChartTheme' => 'Mengkloning `ChartConfiguration` lalu menerapkan palet Vibe, grid, sumbu, kontras legenda, dan tooltip.',
                    'getDefaultChartPalette' => 'Mengembalikan 5 warna teresolusi `chart-1` hingga `chart-5` sesuai skema terang/gelap aktif.',
                    'resolveVibeColor' => 'Menerjemahkan token warna (termasuk opasitas seperti `chart-1/20`), variabel CSS, `#hex`, atau `oklch()` dengan bersih.',
                    'isVibeDarkActive' => 'Mendeteksi mode gelap aktif dari `.dark`, `.canvas-theme-dark`, atau `meta[name="color-scheme"]`.',
                    'cloneChartConfig' => 'Menyalin konfigurasi Chart secara mendalam dengan aman sembari mempertahankan fungsi, tanggal, regex, dan node DOM.',
                ],
            ],
        ],
    ],
];
