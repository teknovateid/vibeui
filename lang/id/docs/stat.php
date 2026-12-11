<?php

return [
    'title' => 'Stat',
    'badge' => 'Komponen',
    'group' => 'Komponen UI',
    'description' => 'Kartu metrik KPI berangka tabular dengan lencana tren semantik (`up`, `down`, `neutral`), empat varian permukaan, slot `#icon`, dan tautan `href` opsional.',

    'hero_preview' => [
        'title' => 'Kartu KPI Eksekutif',
        'revenue_label' => 'Pendapatan Bulanan',
        'revenue_value' => 'Rp 748 jt',
        'revenue_change' => '+14,2%',
        'revenue_desc' => 'dibanding 30 hari lalu',
        'churn_label' => 'Rasio Churn',
        'churn_value' => '1,8%',
        'churn_change' => '-0,4%',
        'churn_desc' => 'retensi membaik',
        'latency_label' => 'Latensi Median',
        'latency_value' => '42 ms',
        'latency_change' => '0,0%',
        'latency_desc' => 'garis dasar stabil',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan di Vibe UI; publikasikan template Blade kapan saja:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan',
        'desc' => 'Render `<vibe:stat>` di dalam baris grid responsif bersama `label`, `value` tabular, dan lencana tren opsional.',
        'blade_title' => 'resources/views/example.blade.php',
        'active_users' => 'Pengguna Aktif',
        'vs_last_week' => 'sejak pekan lalu',
    ],

    'variants' => [
        'title' => 'Varian Permukaan Kartu',
        'desc' => 'Pilih gaya `default`, `outline`, `flat` (`muted`), atau `elevated` sesuai kebutuhan dasbor.',
        'preview_title' => 'Semua 4 Varian Stat',
        'orders_label' => 'Pesanan Dikirim',
        'outline_label' => 'Rasio Konversi',
        'flat_label' => 'Rasio Hit Cache',
        'elevated_label' => 'Skor NPS',
        'footer_note' => 'Sinkron 2m lalu',
    ],

    'trends_links' => [
        'title' => 'Delta Tren, Ikon & Kartu Tautan Interaktif',
        'desc' => 'Atur `trend="up"` / `"down"` / `"neutral"`, sisipkan ikon lewat `#icon`, tambah konten bawah lewat `$slot`, atau isi `href` agar kartu menjadi tautan `wire:navigate`.',
        'preview_title' => 'Tautan Stat Interaktif & Slot Ekstra',
        'api_label' => 'Permintaan API (24j)',
        'api_desc' => 'Klik kartu untuk meninjau telemetri rute',
        'quota_label' => 'Kapasitas Terpakai',
        'quota_change' => '78% dari 500 GB',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Daftar lengkap prop dan slot terverifikasi dari `resources/views/vibe/stat/index.blade.php`.',
        'main_title' => 'Props <vibe:stat>',
        'slots_title' => 'Slot',
        'main_props' => [
            ['label', 'string | null', 'null', 'Label judul metrik yang tampil di atas angka utama `value`.'],
            ['title', 'string | null', 'null', 'Alias prop alternatif ketika `label` tidak diisi.'],
            ['value', 'string | int | float | null', 'null', 'Nilai utama KPI dalam ukuran besar bertipografi `tabular-nums`.'],
            ['change', 'string | null', 'null', 'Teks delta di dalam lencana tren beserta panah arah.'],
            ['trend', "'up' | 'down' | 'neutral' | 'positive' | 'negative' | 'success' | 'destructive'", "'neutral'", 'Mengatur skema warna dan arah panah pada pil delta `change`.'],
            ['description', 'string | null', 'null', 'Keterangan konteks di samping pil perubahan tren.'],
            ['variant', "'default' | 'outline' | 'flat' | 'muted' | 'elevated'", "'default'", 'Permukaan kartu dari tanpa tepi `flat` hingga kartu terangkat `elevated`.'],
            ['href', 'string | null', 'null', 'Mengubah seluruh kartu menjadi tautan `<a href>` dengan `wire:navigate`.'],
            ['class', 'string | null', 'null', 'Class Tailwind tambahan pada kontainer akar kartu stat.'],
        ],
        'slots' => [
            ['default ($slot)', 'Area tambahan opsional di bagian bawah `.vibe-stat-extra` untuk badge atau indikator kemajuan.'],
            ['icon', 'Named slot berisi ikon terbingkai `40x40` di pojok kanan atas.'],
        ],
    ],
];
