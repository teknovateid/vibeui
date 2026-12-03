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
        'title' => 'Slider dengan Teks Overlay & Kartu Kustom',
        'desc' => 'Slide media menampilkan teks sebagai overlay langsung di atas gambar/video tanpa latar belakang bawaan (aktifkan <code>scrim</code> bila butuh gradien). Untuk slide teks penuh tanpa media, susun dengan <code>&lt;vibe:slider.caption&gt;</code> atau kartu Blade bebas.',
        'preview_title' => 'Kartu Teks Kaya & Preview Fullscreen Campuran',
    ],

    'customization' => [
        'title' => 'Kustomisasi Penuh Tombol & Indikator',
        'desc' => 'Ubah kontrol lewat <code>controlsPosition</code>, slot (<code>header</code>, <code>prev</code>, <code>next</code>, <code>controls</code>, <code>indicators</code>), maupun subkomponen (<code>&lt;vibe:slider.prev&gt;</code>, <code>&lt;vibe:slider.next&gt;</code>, <code>&lt;vibe:slider.indicators&gt;</code>, <code>&lt;vibe:slider.fullscreen&gt;</code>). Secara bawaan tombol Prev/Next berbentuk <code>rounded-full</code> dan hanya tampil saat hover atau fokus (tambahkan <code>controls</code> agar tampil permanen).',
        'preview_title' => 'Tombol Header Kustom & Indikator Thumbnail',
        'preview_progress' => 'Indikator Progress Bar & Counter Bawah',
        'preview_numbers' => 'Indikator Angka & Kontrol Luar',
    ],

    'indicator_positions' => [
        'title' => 'Posisi Indikator (Bawah, Atas, Kiri & Kanan)',
        'desc' => 'Atur posisi indikator melalui prop <code>indicatorsPosition</code>: <code>bottom</code> (bawaan), <code>top</code>, <code>left</code>, <code>right</code>, atau varian di dalam track (<code>bottom-inside</code>, <code>top-inside</code>, <code>left-inside</code>, <code>right-inside</code>). Posisi kiri/kanan otomatis menata pills, bars, progress, angka, dan thumbnail secara vertikal.',
        'preview_top' => 'Indikator di Atas Slider (indicatorsPosition="top")',
        'preview_left' => 'Indikator di Samping Kiri (indicatorsPosition="left")',
        'preview_right' => 'Indikator di Samping Kanan (indicatorsPosition="right")',
    ],

    'animations' => [
        'title' => 'Varian Animasi Slide & Scroll-Driven',
        'desc' => 'Setiap varian animasi ditampilkan terpisah: transisi tumpuk satu kolom (<code>fade</code>, <code>zoom-fade</code>, <code>slide-up</code>, <code>ken-burns</code>) dan efek scroll-driven berbasis CSS timeline (<code>coverflow</code>, <code>scale</code>, <code>lift</code>), aman terhadap <code>prefers-reduced-motion</code> beserta fallback WAAPI.',
        'preview_stacked' => 'Efek Tumpuk (Fade, Zoom Fade, Slide Up, Ken Burns)',
        'preview_coverflow' => 'Efek Scroll-Driven: Coverflow (effect="coverflow")',
        'preview_scale' => 'Efek Scroll-Driven: Scale (effect="scale")',
        'preview_lift' => 'Efek Scroll-Driven: Lift (effect="lift")',
    ],

    'video' => [
        'title' => 'Slider Video & Media Interaktif',
        'desc' => 'Gunakan prop <code>video</code> dan <code>poster</code> langsung di <code>&lt;vibe:slider.item&gt;</code> (atau sisipkan elemen <code>&lt;video&gt;</code> kustom ke <code>&lt;x-slot:media&gt;</code>). Video otomatis berputar bisu (<code>muted</code>) dan berulang dengan kontrol player tersembunyi secara bawaan (aktifkan lewat <code>videoControls</code>), patuh <code>prefers-reduced-motion</code>, berhenti saat berpindah slide, dan dapat dibuka fullscreen di <code>&lt;vibe:image.lightbox&gt;</code>.',
        'preview_title' => 'Carousel Video dengan Poster Thumbnail & Fullscreen',
    ],

    'autoslide' => [
        'title' => 'Autoslide & Pengaturan Durasi',
        'desc' => 'Aktifkan perpindahan slide otomatis lewat prop <code>autoplay</code> (<code>true</code> untuk <code>4000ms</code> atau angka milidetik seperti <code>:autoplay="3000"</code>), atur jeda interaksi dengan <code>pauseOnHover</code>, <code>pauseOnFocus</code>, dan <code>playButton</code>, serta kendalikan kecepatan transisi animasi lewat <code>duration</code> (misalnya <code>:duration="700"</code> atau <code>duration="0.8s"</code>).',
        'preview_interval' => 'Autoslide & Durasi Interval (autoplay)',
        'preview_transition' => 'Durasi Transisi Animasi (duration)',
        'status_active' => 'Aktif',
        'status_paused' => 'Dijeda',
        'status_off' => 'Mati',
    ],

    'keyboard_autoplay' => [
        'title' => 'Navigasi Keyboard & Orientasi Vertikal',
        'desc' => 'Tambahkan attribute <code>keyboard</code> untuk mengaktifkan navigasi Panah, <code>Home</code>/<code>End</code>, <code>PageUp</code>/<code>PageDown</code>, <code>Space</code> (autoplay), dan <code>F</code> (fullscreen) tanpa mengganggu input atau tautan di dalam slide, dan kombinasikan dengan <code>orientation="vertical"</code> bila dibutuhkan.',
        'preview_title' => 'Slider Vertikal dengan Keyboard Navigation & Loop',
        'keyboard_hint' => 'Fokuskan area slider lalu tekan ArrowUp / ArrowDown / Home / End atau tombol F untuk fullscreen.',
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
        'effect' => 'Efek animasi: <code>slide</code>, <code>fade</code>, <code>zoom-fade</code>, <code>slide-up</code>, <code>ken-burns</code>, <code>scale</code>, <code>coverflow</code>, atau <code>lift</code>.',
        'duration' => 'Durasi transisi / animasi Ken Burns dalam ms atau waktu CSS (<code>500</code>, <code>\'0.8s\'</code>) melalui <code>--vibe-slider-duration</code>; bisa diubah dinamis lewat <code>setDuration()</code>.',
        'loop' => 'Aktifkan looping tak terbatas (menggunakan CSS order parking pada tampilan tunggal).',
        'autoplay' => 'Interval putar otomatis dalam ms atau <code>true</code> (<code>4000ms</code>); dapat diubah dinamis lewat <code>setAutoplay(ms)</code>.',
        'pause_behavior' => 'Otomatis menjeda autoslide saat cursor hover atau fokus berada di dalam slider.',
        'play_button' => 'Tampilkan tombol Play/Pause (<code>auto</code> menampilkannya otomatis saat <code>autoplay</code> aktif).',
        'keyboard' => 'Aktifkan navigasi keyboard opt-in (Panah, Home/End, PageUp/Down, Space, F).',
        'fullscreen' => 'Aktifkan indikator tombol fullscreen bulat di tengah media saat hover/fokus &amp; integrasi <code>&lt;vibe:image.lightbox&gt;</code>.',
        'fullscreenPosition' => 'Letak pemicu fullscreen: <code>media</code> (bawaan di tengah saat hover, otomatis ditiadakan bila gambar memakai <code>zoom</code>), <code>top-right</code>, <code>top-left</code>, <code>controls</code>, <code>custom</code>, atau <code>none</code>.',
        'controls' => 'Visibilitas tombol Prev/Next: <code>hover</code> (bawaan <code>rounded-full</code> tampil saat hover/fokus), <code>true</code> (selalu tampil), atau <code>false</code>.',
        'controlsPosition' => 'Letak tombol: <code>inside</code>, <code>outside</code>, <code>top-right</code>, <code>bottom-right</code>, <code>bottom-between</code>.',
        'indicators' => 'Gaya indikator: <code>dots</code>, <code>pills</code>, <code>bars</code>, <code>numbers</code>, <code>fraction</code>, <code>progress</code>, <code>thumbnails</code>, <code>none</code>.',
        'indicatorsPosition' => 'Letak indikator: <code>bottom</code> (bawaan), <code>bottom-inside</code>, <code>top</code>, <code>top-inside</code>, <code>left</code>, <code>left-inside</code>, <code>right</code>, <code>right-inside</code>.',
        'items' => 'Array opsional untuk merender daftar slide secara ringkas.',
        'item_src' => 'URL gambar yang dirender memakai <code>&lt;vibe:image&gt;</code>.',
        'item_video' => 'URL video HTML5 (<code>mp4</code>/<code>webm</code>/<code>ogg</code>) dengan auto-jeda saat berpindah slide.',
        'item_poster' => 'URL gambar poster &amp; thumbnail untuk slide video.',
        'item_video_controls' => 'Perilaku pemutaran video: otomatis berputar bisu &amp; loop dengan player bar tersembunyi (tampilkan kontrol bawaan lewat <code>videoControls</code>).',
        'item_textPosition' => 'Posisi overlay teks di atas media: <code>overlay-bottom</code> (bawaan), <code>overlay-center</code>, <code>overlay-top</code>, atau <code>none</code> (otomatis mode kartu bila tanpa media).',
        'item_scrim' => 'Gradien latar di belakang teks overlay (<code>false</code> secara bawaan agar teks melayang tanpa background).',
        'item_zoom' => 'Aktifkan klik untuk zoom pada gambar slide lewat <code>&lt;vibe:image zoom&gt;</code> (memakai tombol hover saja tanpa tombol pojok).',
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
