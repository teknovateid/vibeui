<?php

return [
    'title' => 'Swipe Button',
    'badge' => 'Komponen',
    'group' => 'Aksi & Tombol',
    'description' => 'Tombol konfirmasi geser interaktif dengan alias `<vibe:button.swipe>`, dukungan `@click` & `form.requestSubmit()` native, 5 skala ergonomis, gaya kapsul `rounded-full`, umpan balik haptik, dan status loading Livewire.',

    'hero_preview' => [
        'title' => 'Pratinjau Swipe Button',
        'label' => 'Geser untuk otorisasi pembayaran',
        'confirmed' => 'Pembayaran Disetujui!',
        'toast' => 'Transaksi berhasil diotorisasi!',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan pada Vibe UI; publish template Swipe yang dapat dimodifikasi kapan saja:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Letakkan `<vibe:swipe>` (atau `<vibe:button.swipe>`) di dalam kartu, modal, atau `<form>`. Sambungkan handler `@click`, `wire:click`, maupun `type="submit"`.',
        'blade_title' => 'resources/views/example.blade.php',
        'label' => 'Geser untuk konfirmasi',
        'confirmed' => 'Terkonfirmasi!',
    ],

    'basic_usage' => [
        'title' => 'Geser Konfirmasi & Interoperabilitas Klik',
        'desc' => 'Saat melewati ambang batas `threshold` (default `0.88`), komponen otomatis memicu event klik native dan mengunci posisi di ujung sukses.',
        'preview_title' => 'Konfirmasi Pesanan & Penghitung Klik Native',
        'card_title' => 'Konfirmasi Pengiriman',
        'card_desc' => 'Geser pegangan ke ujung kanan untuk memicu `@click` secara langsung.',
        'label' => 'Geser untuk eksekusi',
        'confirmed' => 'Berhasil Dieksekusi!',
        'counter' => 'Total Pemicuan Klik:',
        'toast' => 'Pesanan berhasil diproses!',
    ],

    'form_submit' => [
        'title' => 'Pengiriman Formulir (`type="submit"`)',
        'desc' => 'Dengan `type="submit"` dan `name`, `<vibe:swipe>` menjalankan validasi HTML5 via `form.requestSubmit()` sebelum mengirim form.',
        'preview_title' => 'Formulir Otorisasi Checkout',
        'input_label' => 'Nomor Rekening Tujuan',
        'input_ph' => 'Misal: 8219-3910-2910',
        'label' => 'Geser untuk Bayar Rp 250.000',
        'confirmed' => 'Pembayaran Terkirim!',
        'toast' => 'Formulir pembayaran berhasil dikirim!',
    ],

    'sizes' => [
        'title' => 'Skala Ukuran Ergonomis (`xs` hingga `xl`)',
        'desc' => 'Tersedia dalam 5 ukuran nyaman sentuh: `xs` (32px), `sm` (36px), `md` (44px default), `lg` (48px), dan `xl` (56px).',
        'preview_title' => 'Perbandingan Skala Tinggi',
        'label' => 'Geser untuk konfirmasi',
    ],

    'corner_shape' => [
        'title' => 'Gaya Kapsul Penuh (`class="rounded-full"`)',
        'desc' => 'Gunakan kelengkungan sudut default yang selaras dengan komponen Vibe lain, atau pasang utility `class="rounded-full"` untuk bentuk pil/kapsul — jangan gunakan prop `pill`.',
        'preview_title' => 'Sudut Standar vs Kapsul Rounded-Full',
        'standard_label' => 'Sudut Standar (Default)',
        'pill_label' => 'Kapsul (`class="rounded-full"`)',
        'label_standard' => 'Geser sudut standar',
        'label_pill' => 'Geser kapsul rounded-full',
    ],

    'variants' => [
        'title' => 'Varian Warna Semantik',
        'desc' => 'Sesuaikan warna jalur dan pegangan memakai `primary`, `success`, `destructive` (`danger`), `warning`, `info`, maupun `secondary`.',
        'preview_title' => 'Pilihan Varian Warna',
        'slide_continue' => 'Primary: Lanjutkan',
        'slide_pay' => 'Success: Bayar Tagihan',
        'slide_delete' => 'Destructive: Hapus Akun',
        'slide_cancel' => 'Warning: Batalkan Paket',
        'slide_sync' => 'Info: Sinkronkan Cloud',
        'slide_archive' => 'Secondary: Arsipkan',
    ],

    'reset_disabled' => [
        'title' => 'Auto-Reset, Reset Eksternal & Status Disabled',
        'desc' => 'Gunakan `:autoReset="true"` (2000ms) atau milidetik kustom, kirim `$dispatch(\'reset-swipe\', id)`, atau kunci interaksi via `:disabled="true"` / `:loading="true"`.',
        'preview_title' => 'Event Reset & Status Nonaktif',
        'label' => 'Geser untuk uji reset',
        'confirmed' => 'Selesai!',
        'btn_reset' => 'Reset Posisi',
        'disabled_label' => 'Tombol Geser Nonaktif',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Props dan custom event yang diverifikasi langsung dari `resources/views/vibe/swipe/index.blade.php`.',
        'main_title' => 'Props <vibe:swipe> & <vibe:button.swipe>',
        'events_title' => 'Event DOM & Window',
        'events_headers' => ['Nama Event', 'Payload Detail', 'Keterangan'],
        'main_props' => [
            ['name', 'string | null', 'null', 'Atribut `name` input tersembunyi ketika digunakan di dalam `<form>`.'],
            ['value', 'string', "'1'", 'Nilai input yang dikirim saat konfirmasi geser di dalam form.'],
            ['id', 'string | null', 'Auto (`vibe-swipe-*`)', 'ID unik elemen untuk menargetkan event `$dispatch(\'reset-swipe\', id)`.'],
            ['type', "'button' | 'submit'", "'button'", '`submit` otomatis memicu validasi `form.requestSubmit()` saat geseran tuntas.'],
            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Skala tinggi ergonomis jalur geser (32px, 36px, 44px, 48px, 56px).'],
            ['variant', "'primary' | 'success' | 'destructive' | 'danger' | 'warning' | 'info' | 'secondary'", "'primary'", 'Tema warna semantik pada jalur, progres isi, dan pegangan tombol.'],
            ['label', 'string | null', 'Teks terlokalisasi', 'Teks panduan saat tombol dalam posisi awal (idle).'],
            ['confirmedLabel', 'string | null', 'Teks terlokalisasi', 'Teks konfirmasi setelah pegangan melewati batas geser.'],
            ['loadingLabel', 'string | null', 'Teks terlokalisasi', 'Teks pendamping spinner ketika status `loading` aktif.'],
            ['threshold', 'float', '0.88', 'Persentase rasio jarak geser (`0`–`1`) yang memicu aksi selesai.'],
            ['autoReset', 'bool | int', 'false', 'Otomatis mengembalikan pegangan ke awal (`true` = 2000ms, atau isi ms kustom).'],
            ['disabled', 'bool', 'false', 'Menonaktifkan interaksi geser dan meredupkan jalur tombol.'],
            ['readonly', 'bool', 'false', 'Menonaktifkan interaksi sambil tetap menjaga visibilitas penuh.'],
            ['loading', 'bool', 'false', 'Mengunci pegangan dan menampilkan spinner saat proses asinkron berjalan.'],
            ['haptic', 'bool', 'true', 'Memberikan getaran haptik singkat via Web Vibration API pada perangkat mobile.'],
            ['icon', 'string | null', 'null', 'Markup SVG kustom untuk ikon pada pegangan awal.'],
            ['confirmedIcon', 'string | null', 'null', 'Markup SVG kustom saat tombol berada dalam status selesai.'],
            ['loadingIcon', 'string | null', 'null', 'Markup SVG kustom menggantikan spinner bawaan saat status `loading`.'],
            ['wrapperClass', 'string | null', 'null', 'Class CSS tambahan yang digabung pada kontainer pembungkus luar.'],
        ],
        'events' => [
            ['click', 'MouseEvent', 'Dipicu otomatis lewat `<button>` internal saat geseran menyentuh ambang batas.'],
            ['swipe:confirmed', '{ id, value }', 'Dipancarkan saat pegangan melewati rasio konfirmasi `threshold`.'],
            ['swipe:start', 'none', 'Dipancarkan ketika pengguna mulai menyentuh atau menarik pegangan.'],
            ['swipe:swiping', '{ progress, currentX, maxX }', 'Dipancarkan terus-menerus selama proses tarikan berlangsung.'],
            ['swipe:reset', 'none', 'Dipancarkan saat pegangan kembali ke posisi awal sebelah kiri.'],
            ['reset-swipe', 'string (id)', 'Event Window global untuk mengembalikan `<vibe:swipe>` target secara eksternal.'],
        ],
    ],
];
