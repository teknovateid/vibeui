<?php

return [
    'badge' => 'Percakapan & Pesan',
    'group' => 'Data, Overlays & Feedback',
    'title' => 'Chat Bubble',
    'description' => 'Komponen utas percakapan dan gelembung pesan (`<vibe:chat>`, `<vibe:chat.bubble>`, `<vibe:chat.typing>`, `<vibe:chat.date>`) yang mendukung tata letak dua sisi kiri & kanan, rata kiri semua, dan rata kanan semua, pengelompokan pesan berurutan, status pengiriman, kutipan balasan, ubin lampiran seragam `size-16` dengan zoom Lightbox, reaksi emoji, serta integrasi langsung `<vibe:textarea>` dan `<vibe:textarea.prompt>`.',

    'hero_preview' => [
        'title' => 'Utas Percakapan Interaktif (Balasan, Lampiran, Reaksi & Indikator Mengetik)',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan templat Blade Chat, pengendali Alpine `chat.js`, utilitas CSS bersama, dan kamus terjemahan EN/ID lewat Artisan CLI Vibe UI.',
        'cli_title' => 'Artisan CLI',
    ],

    'usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Bungkus elemen `<vibe:chat.bubble>` di dalam `<vibe:chat>`. Teruskan `position="start"` untuk pesan masuk dan `position="end"` untuk pesan keluar (`variant="auto"` otomatis memadukan gaya `secondary` dan `primary`).',
        'blade_title' => 'Utas Dua Sisi Dasar',
    ],

    'alignments' => [
        'title' => 'Mode Perataan (Dua Sisi, Kiri Semua & Kanan Semua)',
        'desc' => 'Ubah arah tampilan utas secara global melalui `<vibe:chat align="...">` tanpa mengubah prop `position` pada tiap bubble. Pilih `align="split"` (dua sisi kiri & kanan, default), `align="left"` (seluruh pesan rata kiri seperti feed tim/channel), atau `align="right"` (seluruh pesan rata kanan).',
        'interactive_title' => 'Pengalih Perataan Interaktif (`split` / `left` / `right`)',
        'split_label' => 'Dua Sisi (`split`)',
        'left_label' => 'Kiri Semua (`left`)',
        'right_label' => 'Kanan Semua (`right`)',
        'split_title' => '1. Dua Sisi Kiri & Kanan (`align="split"`)',
        'left_title' => '2. Rata Kiri Semua (`align="left"`)',
        'right_title' => '3. Rata Kanan Semua (`align="right"`)',
    ],

    'variants' => [
        'title' => 'Varian, Pengelompokan, Ekor & Status',
        'desc' => 'Pilih gaya `auto`, `default`, `primary`, `secondary`, `soft`, `bordered`, `minimal`, `info`, `success`, `warning`, dan `destructive`, atur `size` (`sm` | `md` | `lg`), hilangkan sudut lancip via `:tail="false"`, kelompokkan pesan berturut-turut dengan `:grouped="true"`, serta tampilkan status `sending`, `sent`, `delivered`, `read`, atau `error`.',
        'variants_title' => 'Varian Gelembung, Kontrol Ekor & Ukuran',
        'grouping_title' => 'Pesan Berurutan (`grouped`) & Siklus Status Pengiriman',
    ],

    'rich' => [
        'title' => 'Balasan, Lampiran `size-16`, Reaksi & Mengetik',
        'desc' => 'Pisahkan hari dengan `<vibe:chat.date>`, kutip pesan sebelumnya lewat `:reply`, tampilkan gambar maupun dokumen sebagai ubin seragam `size-16 rounded-xl` (gambar otomatis membuka ImageLightbox saat diklik), aktifkan pil `reactions`, serta tampilkan animasi `<vibe:chat.typing>`.',
        'preview_title' => 'Metadata Lengkap, Ubin Lampiran, Lightbox & Indikator Mengetik',
    ],

    'composer_textarea' => [
        'title' => 'Chat Interaktif dengan `<vibe:textarea>` Standar',
        'desc' => 'Sematkan `<vibe:textarea>` ke dalam slot `x-slot:composer` milik `<vibe:chat>` untuk antarmuka kirim pesan teks dengan `autoResize`, pintasan `Enter` untuk kirim (`Shift+Enter` baris baru), simulasi progres status (`sending` -> `sent` -> `read`), dan balasan otomatis.',
        'preview_title' => 'Utas Dukungan Langsung + Komposer `<vibe:textarea>`',
        'placeholder' => 'Tulis pesan (Enter untuk kirim, Shift+Enter baris baru)...',
        'send_label' => 'Kirim Pesan',
        'reset_label' => 'Atur Ulang',
        'header_title' => 'Kanal Dukungan Produk',
        'header_subtitle' => 'Komposer langsung menggunakan `<vibe:textarea>`',
    ],

    'composer_prompt' => [
        'title' => 'Chat Asisten AI dengan `<vibe:textarea.prompt>`',
        'desc' => 'Padukan `<vibe:chat>` bersama `<vibe:textarea.prompt>` untuk prompt multimodal yang mendukung tempel tangkapan layar (`Ctrl/Cmd+V`), tarik-dan-lepas berkas ke halaman, gelembung lampiran `size-16` dengan zoom Lightbox, serta tombol Hentikan saat streaming.',
        'preview_title' => 'Utas Asisten AI + Komposer `<vibe:textarea.prompt>`',
        'placeholder' => 'Tanyakan apa saja, tempel screenshot (Ctrl/Cmd+V), atau seret berkas...',
        'info' => 'Mendukung lampiran gambar & dokumen; gambar terkirim dapat diperbesar di ImageLightbox.',
        'header_title' => 'Vibe AI Copilot',
        'header_subtitle' => 'Lampiran multimodal + kontrol Stop streaming',
        'reset_label' => 'Reset Utas',
    ],

    'props' => [
        'title' => 'Referensi API',
        'desc' => 'Spesifikasi lengkap seluruh prop untuk `<vibe:chat>`, `<vibe:chat.bubble>`, `<vibe:chat.typing>`, `<vibe:chat.date>`, slot bernama, serta event DOM.',
        'chat_title' => 'Props <vibe:chat>',
        'bubble_title' => 'Props <vibe:chat.bubble>',
        'helpers_title' => 'Props <vibe:chat.typing> & <vibe:chat.date>',
        'slots_title' => 'Slot Bernama (Named Slots)',
        'events_title' => 'Event DOM & Payload',
        'chat_items' => [
            'id' => 'ID DOM unik untuk mengisolasi state Alpine chat dan observer gulir otomatis.',
            'align' => 'Mode perataan global: `\'split\'` (dua sisi kiri/kanan), `\'left\'` (rata kiri semua), atau `\'right\'` (rata kanan semua).',
            'gap' => 'Skala jarak vertikal antarbaris pesan (`\'sm\' | \'md\' | \'lg\'`).',
            'autoScroll' => 'Menggulir otomatis ke pesan terbaru kecuali pengguna menggulir naik lebih dari 120px.',
            'surface' => 'Membungkus utas di dalam bingkai kartu berbatas garis dengan pemisah header/komposer.',
            'label' => 'Atribut `aria-label` aksesibel pada kontainer `role="log"`.',
            'emptyTitle' => 'Judul fallback di dalam `<vibe:empty>` saat utas belum berisi pesan.',
            'emptyDescription' => 'Deskripsi bantuan fallback saat utas belum berisi pesan.',
            'locale' => 'Penimpa kamus bahasa terjemahan (`\'en\' | \'id\' | null`).',
        ],
        'bubble_items' => [
            'id' => 'ID DOM opsional yang dikirimkan di payload event `vibe:chat-retry`.',
            'position' => 'Sisi pengirim logis (`\'start\' | \'left\' | \'incoming\'` atau `\'end\' | \'right\' | \'outgoing\'`).',
            'variant' => 'Gaya permukaan (`\'auto\'` memetakan masuk ke `secondary` dan keluar ke `primary`, serta `default`, `soft`, `bordered`, `minimal`, `info`, `success`, `warning`, `destructive`).',
            'size' => 'Skala padding dan ukuran teks gelembung (`\'sm\' | \'md\' | \'lg\'`).',
            'tail' => 'Menampilkan sudut lancip searah tepi pengirim bila aktif (`:tail="false"` untuk sudut seragam).',
            'grouped' => 'Menyembunyikan avatar & header nama untuk pesan beruntun sambil mempertahankan ruang indentasi avatar.',
            'avatar' => 'String URL gambar atau array konfigurasi (`src`, `name`, `initials`, `indicator`, `color`).',
            'avatarSize' => 'Ukuran dimensi avatar (`\'xs\' | \'sm\' | \'md\'`).',
            'showAvatar' => 'Mengaktifkan tampilan avatar dan reservasi indentasi.',
            'name' => 'Nama pengirim yang ditampilkan di atas gelembung non-grup.',
            'role' => 'Lencana peran singkat opsional di samping nama pengirim.',
            'time' => 'Label waktu pesan di header (atau di footer saat mode `grouped`).',
            'edited' => 'Boolean atau label kustom untuk menampilkan penanda `Diedit`.',
            'status' => 'Indikator status pengiriman (`\'sending\' | \'sent\' | \'delivered\' | \'read\' | \'error\'`).',
            'reply' => 'Array kutipan balasan (`author`, `text`) yang ditampilkan di atas teks pesan.',
            'attachments' => 'Daftar array lampiran (`name`, `type`/`mime`, `src`/`url`, `size`) sebagai ubin seragam `size-16`.',
            'lightbox' => 'Membuka lampiran gambar di ImageLightbox saat diklik apabila bernilai `true`.',
            'reactions' => 'Pil reaksi emoji interaktif (`emoji`, `count`, `active`).',
            'maxWidth' => 'Kelas batas lebar maksimum kolom gelembung pesan.',
            'locale' => 'Penimpa bahasa untuk status, penanda edit, serta label ARIA.',
        ],
        'helper_items' => [
            'typing_position' => '(`typing`) Sisi penempatan (`\'start\' | \'end\'`).',
            'typing_variant' => '(`typing`) Varian permukaan (`\'secondary\' | \'primary\' | \'soft\' | \'bordered\'`).',
            'typing_avatar' => '(`typing`) URL gambar atau konfigurasi avatar.',
            'typing_name' => '(`typing`) Nama pengirim opsional di atas tiga titik animasi.',
            'typing_label' => '(`typing`) Teks bantu terlihat sekaligus label pengumuman status aksesibel.',
            'typing_tail' => '(`typing`) Menentukan sudut lancip pada gelembung mengetik.',
            'date_label' => '(`date`) Teks pil pemisah tanggal di tengah (atau lewat slot default).',
        ],
        'slots' => [
            'header' => '(`<vibe:chat>`) Bilah atas lengket di atas daftar pesan.',
            'composer' => '(`<vibe:chat>`) Area pengetikan di bagian bawah yang cocok untuk `<vibe:textarea>` atau `<vibe:textarea.prompt>`.',
            'footer' => '(`<vibe:chat>`) Catatan kaki tipis di bawah komposer.',
            'empty' => '(`<vibe:chat>`) Keadaan kosong kustom menggantikan `<vibe:empty>` bawaan.',
            'avatarSlot' => '(`<vibe:chat.bubble>`) Elemen avatar kustom menggantikan `<vibe:avatar>`.',
            'replySlot' => '(`<vibe:chat.bubble>`) Konten kutipan balasan kustom di dalam gelembung.',
            'attachmentsSlot' => '(`<vibe:chat.bubble>`) Konten lampiran kustom di dalam gelembung.',
            'actions' => '(`<vibe:chat.bubble>`) Tombol aksi saat hover/fokus di samping gelembung.',
        ],
        'dom_events' => [
            'reaction' => 'Dipicu ketika pil reaksi diklik (`{ emoji, active, count }`).',
            'retry' => 'Dipicu saat tombol Kirim ulang ditekan pada pesan berstatus `error` (`{ id }`).',
            'copy' => 'Event pembantu ketika memanggil `$vibeChat.copyMessage(text)` (`{ text }`).',
        ],
    ],
];
