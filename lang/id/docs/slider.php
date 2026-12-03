<?php

return [
    'badge' => 'Carousel & Slider',
    'group' => 'Komponen UI',
    'title' => 'Slider',
    'description' => 'Komponen slider & carousel serbaguna dengan dukungan multi-kolom responsif, slide teks/kartu, kustomisasi penuh isi/tombol/indikator, navigasi keyboard opt-in, serta fullscreen terintegrasi dengan <vibe:image.lightbox>.',

    'basic' => [
        'title' => 'Slider Dasar & Fullscreen Lightbox',
        'desc' => 'Gunakan <code>&lt;vibe:slider&gt;</code> bersama <code>&lt;vibe:slider.item&gt;</code>. Slide gambar otomatis memakai <code>&lt;vibe:image&gt;</code>, sedangkan prop <code>fullscreen</code> membuka <code>&lt;vibe:image.lightbox&gt;</code> lengkap dengan zoom, pan, unduh, dan sinkronisasi index.',
        'preview_title' => 'Slider Hero Tunggal dengan Fullscreen & Keyboard',
    ],

    'columns' => [
        'title' => 'Slider Beberapa Kolom Responsif',
        'desc' => 'Atur <code>cols="1 sm:2 lg:3"</code> (atau array asosiatif), <code>gap</code>, <code>peek</code>, dan <code>step="page"</code> agar jumlah kolom menyesuaikan ukuran layar secara otomatis.',
        'preview_title' => 'Carousel 3 Kolom Responsif dengan Peek',
    ],

    'text_cards' => [
        'title' => 'Slider dengan Teks, Overlay & Kartu Kustom',
        'desc' => 'Susun slide dengan <code>textPosition</code> (<code>overlay-bottom</code>, <code>overlay-center</code>, <code>overlay-top</code>, <code>bottom</code>, <code>top</code>, <code>card</code>), <code>&lt;vibe:slider.caption&gt;</code>, atau kartu Blade bebas. Slide teks/kartu juga tampil rapi secara fullscreen di dalam <code>&lt;vibe:image.lightbox&gt;</code>.',
        'preview_title' => 'Kartu Teks Kaya & Preview Fullscreen Campuran',
    ],

    'customization' => [
        'title' => 'Kustomisasi Penuh Tombol & Indikator',
        'desc' => 'Ubah kontrol lewat <code>controlsPosition</code>, slot (<code>header</code>, <code>prev</code>, <code>next</code>, <code>controls</code>, <code>indicators</code>), maupun subkomponen (<code>&lt;vibe:slider.prev&gt;</code>, <code>&lt;vibe:slider.next&gt;</code>, <code>&lt;vibe:slider.indicators&gt;</code>, <code>&lt;vibe:slider.fullscreen&gt;</code>). Varian indikator meliputi <code>dots</code>, <code>pills</code>, <code>bars</code>, <code>numbers</code>, <code>fraction</code>, <code>progress</code>, dan <code>thumbnails</code>.',
        'preview_title' => 'Tombol Header Kustom & Indikator Thumbnail',
        'preview_indicators' => 'Varian Indikator (Progress & Angka)',
    ],

    'keyboard_autoplay' => [
        'title' => 'Navigasi Keyboard, Loop, Vertikal & Autoplay',
        'desc' => 'Tambahkan attribute <code>keyboard</code> untuk mengaktifkan navigasi Panah, <code>Home</code>/<code>End</code>, <code>PageUp</code>/<code>PageDown</code>, <code>Space</code> (autoplay), dan <code>F</code> (fullscreen) tanpa mengganggu input atau tautan di dalam slide.',
        'preview_title' => 'Slider Vertikal dengan Keyboard, Autoplay & Loop',
        'keyboard_hint' => 'Fokuskan area slider lalu tekan Panah Kiri/Kanan/Home/End atau tombol F untuk fullscreen.',
    ],

    'props' => [
        'title' => 'Referensi API',
        'desc' => 'Daftar prop, subkomponen, slot, dan event yang tersedia pada <code>&lt;vibe:slider&gt;</code>.',
        'slider_title' => 'Prop &lt;vibe:slider&gt;',
        'item_title' => 'Prop &lt;vibe:slider.item&gt;',
        'sub_title' => 'Subkomponen',
        'slots_title' => 'Slot',
        'events_title' => 'Event',
    ],

    'props_items' => [
        'cols' => 'Jumlah kolom yang tampil sekaligus: angka, <code>auto</code>, string responsif (<code>1 sm:2 lg:3</code>), atau array.',
        'gap' => 'Jarak antar slide (<code>none</code>, <code>xs</code>, <code>sm</code>, <code>md</code>, <code>lg</code>, <code>xl</code>, atau nilai CSS).',
        'step' => 'Jumlah slide yang bergeser tiap klik Prev/Next: angka atau <code>page</code> (mengikuti jumlah kolom).',
        'orientation' => 'Arah gulir: <code>horizontal</code> atau <code>vertical</code>.',
        'align' => 'Posisi snap CSS: <code>start</code>, <code>center</code>, atau <code>end</code>.',
        'snap' => 'Mode scroll-snap: <code>mandatory</code>, <code>proximity</code>, atau <code>none</code>.',
        'peek' => 'Tampilkan intipan slide berikutnya (<code>false</code>, <code>true</code>, <code>sm</code>, <code>md</code>, <code>lg</code>).',
        'effect' => 'Efek transisi: <code>slide</code>, <code>scale</code> (scroll-driven), atau <code>fade</code>.',
        'loop' => 'Aktifkan looping tak terbatas (menggunakan CSS order parking pada tampilan tunggal).',
        'autoplay' => 'Interval putar otomatis (ms) atau <code>true</code> (4000ms); otomatis jeda saat hover/fokus.',
        'keyboard' => 'Aktifkan navigasi keyboard opt-in (Panah, Home/End, PageUp/Down, Space, F).',
        'fullscreen' => 'Aktifkan tombol fullscreen &amp; integrasi terpadu <code>&lt;vibe:image.lightbox&gt;</code>.',
        'controls' => 'Tampilkan tombol Prev/Next (<code>true</code>, <code>false</code>, atau <code>hover</code>).',
        'controlsPosition' => 'Letak tombol: <code>inside</code>, <code>outside</code>, <code>top-right</code>, <code>bottom-right</code>, <code>bottom-between</code>.',
        'indicators' => 'Gaya indikator: <code>dots</code>, <code>pills</code>, <code>bars</code>, <code>numbers</code>, <code>fraction</code>, <code>progress</code>, <code>thumbnails</code>, <code>none</code>.',
        'indicatorsPosition' => 'Letak indikator: <code>bottom</code>, <code>bottom-inside</code>, <code>top</code>, <code>top-inside</code>.',
        'items' => 'Array opsional untuk merender daftar slide secara ringkas.',
        'item_src' => 'URL gambar yang dirender memakai <code>&lt;vibe:image&gt;</code>.',
        'item_textPosition' => 'Posisi teks caption: <code>overlay-bottom</code>, <code>overlay-center</code>, <code>overlay-top</code>, <code>bottom</code>, <code>top</code>, <code>card</code>, <code>none</code>.',
        'item_zoom' => 'Aktifkan klik untuk zoom pada gambar slide lewat <code>&lt;vibe:image zoom&gt;</code>.',
    ],

    'subcomponents_items' => [
        'item' => 'Wadah slide individual yang mendukung prop gambar, teks, slot bernama, atau konten Blade bebas.',
        'caption' => 'Blok teks overlay atau kartu (badge, judul, deskripsi, tombol aksi) yang dapat dikustomisasi.',
        'prev' => 'Tombol slide sebelumnya yang membungkus <code>&lt;vibe:button&gt;</code>.',
        'next' => 'Tombol slide berikutnya yang membungkus <code>&lt;vibe:button&gt;</code>.',
        'indicators' => 'Bar indikator kustom (<code>dots</code>, <code>pills</code>, <code>bars</code>, <code>numbers</code>, <code>fraction</code>, <code>progress</code>, <code>thumbnails</code>, atau slot bebas).',
        'fullscreen' => 'Tombol pemicu fullscreen untuk membuka <code>&lt;vibe:image.lightbox&gt;</code>.',
    ],

    'slots_items' => [
        'default' => 'Daftar slide (<code>&lt;vibe:slider.item&gt;</code>) atau konten bebas di dalam item.',
        'header' => 'Area header di atas track (cocok untuk judul &amp; tombol navigasi kustom).',
        'prev_next' => 'Kustomisasi isi atau pengganti tombol Prev/Next.',
        'controls' => 'Mengganti seluruh grup kontrol Prev/Next.',
        'indicators' => 'Mengganti seluruh bar indikator.',
        'footer' => 'Area footer di bawah track dan indikator.',
    ],

    'events_items' => [
        'slider_change' => 'Dipancarkan saat slide aktif berhenti pada index baru.',
    ],
];
