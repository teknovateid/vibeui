<?php

return [
    'title' => 'Toast',
    'badge' => 'Komponen',
    'group' => 'Feedback & Notifikasi',
    'description' => 'Komponen notifikasi toast mengambang yang modern dan kaya fitur. Mendukung penumpukan dinamis (stacked cards), audio chime, 6 posisi layar, integrasi Laravel flash message, dan pemanggilan via fungsi global JavaScript.',

    // Section 1: Basic Usage
    'basic_usage' => [
        'title' => 'Penggunaan Dasar & Tipe',
        'desc' => 'Panggil fungsi global JavaScript <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">vibeToast()</code> dari mana saja untuk memunculkan notifikasi instan. Tersedia 4 tipe semantik: <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">info</code>, <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">success</code>, <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">warning</code>, dan <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">error</code>.',
        'preview_title' => 'Pemicu Tipe Toast Dasar',
        'types' => [
            'info' => [
                'btn' => 'Info Toast',
                'title' => 'Pemberitahuan Sistem',
                'msg' => 'Sinkronisasi data cloud sedang berjalan di latar belakang.',
            ],
            'success' => [
                'btn' => 'Success Toast',
                'title' => 'Berhasil Disimpan',
                'msg' => 'Profil dan preferensi pengguna telah berhasil diperbarui.',
            ],
            'warning' => [
                'btn' => 'Warning Toast',
                'title' => 'Peringatan Kuota',
                'msg' => 'Penyimpanan server Anda telah mencapai 85% kapasitas.',
            ],
            'error' => [
                'btn' => 'Error Toast',
                'title' => 'Gagal Memproses',
                'msg' => 'Terjadi kesalahan saat mengunggah berkas ke server.',
            ],
        ],
    ],

    // Section 2: Stacked Toasts
    'stacked' => [
        'title' => 'Penumpukan Kartu (Stacked Cards)',
        'desc' => 'Ketika beberapa toast aktif bersamaan di posisi yang sama, kartu akan otomatis tertumpuk rapi dengan efek kedalaman (scale & translateY). Arahkan kursor (*hover*) ke tumpukan kartu untuk membukanya secara berjarak dinamis.',
        'preview_title' => 'Demonstrasi Penumpukan Toast',
        'trigger_btn' => 'Munculkan 3 Toast Berurutan',
        'toast_1' => [
            'title' => 'Pesanan Baru Masuk',
            'msg' => 'Invoice #INV-2025-001 senilai Rp 750.000 telah diterima.',
        ],
        'toast_2' => [
            'title' => 'Pesan dari Dukungan',
            'msg' => 'Tiket kendala #TK-4821 telah dijawab oleh tim teknis.',
        ],
        'toast_3' => [
            'title' => 'Pembaruan Siap Dipasang',
            'msg' => 'Versi 2.4.0 siap diperbarui pada sistem produksi.',
        ],
    ],

    // Section 3: Positions
    'positions' => [
        'title' => 'Posisi Layar',
        'desc' => 'Toast dapat ditempatkan di 6 titik sudut layar berbeda via opsi <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">position</code>: <code class="font-mono text-xs text-foreground">top-right</code> (default), <code class="font-mono text-xs text-foreground">top-left</code>, <code class="font-mono text-xs text-foreground">top-center</code>, <code class="font-mono text-xs text-foreground">bottom-right</code>, <code class="font-mono text-xs text-foreground">bottom-left</code>, dan <code class="font-mono text-xs text-foreground">bottom-center</code>.',
        'preview_title' => '6 Titik Posisi Layar',
        'demo_title' => 'Toast Posisi',
        'demo_msg' => 'Ini adalah contoh toast di posisi :position.',
        'items' => [
            'top_right' => 'Top Right (Bawaan)',
            'top_left' => 'Top Left',
            'top_center' => 'Top Center',
            'bottom_right' => 'Bottom Right',
            'bottom_left' => 'Bottom Left',
            'bottom_center' => 'Bottom Center',
        ],
    ],

    // Section 4: Sound & Timeout
    'sound_timeout' => [
        'title' => 'Durasi & Efek Suara (Audio)',
        'desc' => 'Atur durasi tampil melalui properti <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">timeout</code> (dalam milidetik). Gunakan nilai <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">0</code> untuk membuat toast tetap terbuka (*sticky*) sampai tombol close diklik. Suara bawaan per tipe mengikuti <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">config/vibe.php</code> (<code class="font-mono text-xs text-foreground">sounds.toast</code>; isi <code class="font-mono text-xs text-foreground">null</code> atau hapus key untuk mute) dan dapat ditimpa via <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">sound: "chime" | "pop" | URL | false</code>.',
        'timeout_preview' => 'Pilihan Durasi Waktu',
        'sound_preview' => 'Efek Audio Notifikasi',
        'fast_btn' => 'Cepat (2 Detik)',
        'sticky_btn' => 'Sticky (Tanpa Batas)',
        'chime_btn' => 'Suara Chime',
        'pop_btn' => 'Suara Pop',
        'silent_btn' => 'Tanpa Suara (Mute)',
    ],

    // Section: Interactive Animations
    'animation' => [
        'title' => 'Animasi Toast (Shake, Pop, Pulse, Wobble)',
        'desc' => 'Gunakan opsi <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">animation: "shake" | "pop" | "pulse" | "wobble" | "auto"</code> pada payload atau tag container toast. Opsi <code class="font-mono text-xs text-foreground">auto</code> otomatis menerapkan efek <em>shake</em> untuk error dan <em>pop</em> untuk sukses.',
        'preview_title' => 'Uji Efek Animasi Toast',
        'shake_btn' => 'Shake (Error)',
        'pop_btn' => 'Pop / Bounce (Sukses)',
        'pulse_btn' => 'Pulse (Warning)',
        'wobble_btn' => 'Wobble (Info)',
    ],

    // Section 5: Integration
    'integration' => [
        'title' => 'Integrasi Laravel Flash Session & Event',
        'desc' => 'Komponen Toast otomatis mendengarkan session flash dari Controller Laravel serta Event Browser Livewire <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">window.dispatchEvent(new CustomEvent("vibe-toast", ...))</code>.',
        'preview_title' => 'Simulasi Laravel Flash Session',
        'success_btn' => 'Flash Session Berhasil',
        'error_btn' => 'Flash Session Gagal',
    ],

    // Section 6: Programmatic Control
    'programmatic' => [
        'title' => 'Kontrol Programatik ($vibe.toast & $vibe.toasts)',
        'desc' => 'Notifikasi toast dapat dimunculkan atau dibersihkan secara fleksibel menggunakan Alpine magic helper <code class="font-mono text-xs bg-muted px-1.5 py-0.5 rounded text-foreground">$vibe.toast</code> di template Alpine.js atau <code class="font-mono text-xs bg-muted px-1.5 py-0.5 rounded text-foreground">window.$vibe.toast</code> di vanilla JavaScript. Untuk menutup seluruh toast yang aktif, gunakan <code class="font-mono text-xs bg-muted px-1.5 py-0.5 rounded text-foreground">$vibe.toasts.close()</code>.',
        'preview_title' => 'Demo Kontrol Programatik Toast',
        'success_btn' => 'Success Toast',
        'error_btn' => 'Error Toast',
        'warning_btn' => 'Warning Toast',
        'info_btn' => 'Info Toast',
        'close_all_btn' => 'Tutup Semua Toast ($vibe.toasts.close)',
        'success_title' => 'Berhasil Disimpan',
        'success_msg' => 'Perubahan data Anda telah berhasil disimpan ke sistem.',
        'error_title' => 'Gagal Memproses',
        'error_msg' => 'Terjadi kendala saat menghubungkan ke server.',
        'warning_title' => 'Peringatan Kuota',
        'warning_msg' => 'Sisa ruang penyimpanan Anda kurang dari 10%.',
        'info_title' => 'Pemberitahuan Baru',
        'info_msg' => 'Ada 3 berkas baru yang belum Anda tinjau.',
    ],

    // Section 7: Props Reference
    'props' => [
        'title' => 'Referensi Opsi (Payload API)',
        'desc' => 'Daftar parameter konfigurasi yang diterima oleh pemanggilan fungsi <code class="font-mono text-xs text-foreground">vibeToast(options)</code> atau helper <code class="font-mono text-xs text-foreground">$vibe.toast</code>.',
        'columns' => [
            'prop' => 'Opsi',
            'type' => 'Tipe',
            'default' => 'Default',
            'desc' => 'Deskripsi',
        ],
        'events_title' => 'Referensi Event Window & Helper $vibe',
        'events_desc' => 'Event browser global dan helper Alpine.js $vibe untuk memicu atau membersihkan toast.',
        'th_event' => 'Nama Event / Helper',
        'th_payload' => 'Payload Data',
        'th_event_desc' => 'Keterangan',
        'events' => [
            [
                'name' => "toast / \$vibe.toast(payload)",
                'payload' => 'object|string',
                'desc' => 'Memunculkan notifikasi toast baru dengan pesan dan opsi yang ditentukan.',
            ],
            [
                'name' => "\$vibe.toast.success(pesan, judul?)",
                'payload' => 'string, string?',
                'desc' => 'Shorthand untuk memunculkan notifikasi toast sukses.',
            ],
            [
                'name' => "\$vibe.toast.error(pesan, judul?)",
                'payload' => 'string, string?',
                'desc' => 'Shorthand untuk memunculkan notifikasi toast error.',
            ],
            [
                'name' => "\$vibe.toast.warning(pesan, judul?)",
                'payload' => 'string, string?',
                'desc' => 'Shorthand untuk memunculkan notifikasi toast peringatan.',
            ],
            [
                'name' => "\$vibe.toast.info(pesan, judul?)",
                'payload' => 'string, string?',
                'desc' => 'Shorthand untuk memunculkan notifikasi toast info.',
            ],
            [
                'name' => "close-toast / \$vibe.toast.close(id)",
                'payload' => 'string (toastId)',
                'desc' => 'Menutup toast spesifik berdasarkan ID.',
            ],
            [
                'name' => "\$vibe.toasts.close()",
                'payload' => "'*'",
                'desc' => 'Menutup dan membersihkan seluruh toast yang sedang aktif di layar.',
            ],
        ],
    ],

    'props_items' => [
        'container' => [
            'position' => 'Posisi penempatan default container tumpukan toast pada layar.',
            'timeout' => 'Waktu tunda auto-dismiss dalam milidetik (atau false untuk toast persisten).',
            'sound' => 'Mapping/preset suara bawaan per tipe dari config/vibe.php (sounds.toast), URL file audio eksternal, preset Web Audio ("auto"|"chime"|"pop"|"beep"), atau false untuk mute.',
            'animation' => 'Animasi default untuk semua toast ("auto", "pop", "shake", atau false). Default: false.',
        ],
        'payload' => [
            'type' => 'Jenis status notifikasi toast yang menentukan palet warna, badge, dan ikon otomatis.',
            'title' => 'Judul utama notifikasi toast (opsional).',
            'message' => 'Pesan deskripsi lengkap toast yang ingin disampaikan kepada pengguna.',
            'icon' => 'Kustomisasi elemen SVG ikon untuk menggantikan ikon bawaan status.',
            'timeout' => 'Menimpa durasi auto-dismiss (false agar toast tetap terbuka hingga tombol close diklik).',
            'sound' => 'Menimpa preferensi efek suara saat toast muncul (URL/path audio, nama preset, true, atau false/null untuk mute).',
            'animation' => 'Efek animasi saat toast muncul ("shake", "pop", "pulse", "wobble", "auto", atau false).',
        ],
    ],
];
