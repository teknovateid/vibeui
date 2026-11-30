<?php

return [
    'title' => 'Modal Dialog',
    'badge' => 'Komponen',
    'group' => 'Overlay & Dialog',
    'description' => 'Komponen dialog modal modern yang fleksibel dengan animasi transisi halus, backdrop blur, pemfokusan input otomatis, kontrol ukuran (maxWidth), posisi layar, mode statis non-dismissible, dan integrasi event Alpine.js serta Livewire 3.',

    // Section 1: Basic Usage
    'basic_usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Gunakan komponen <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">&lt;vibe:modal&gt;</code> yang dilengkapi dengan subkomponen semantik: <code class="font-mono text-xs text-foreground">&lt;vibe:modal.header&gt;</code>, <code class="font-mono text-xs text-foreground">&lt;vibe:modal.content&gt;</code>, <code class="font-mono text-xs text-foreground">&lt;vibe:modal.footer&gt;</code>, dan <code class="font-mono text-xs text-foreground">&lt;vibe:modal.close&gt;</code>. Untuk membukanya dari tombol mana pun, picu event Alpine <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">$dispatch(\'open-modal\', \'id-modal\')</code>.',
        'preview_title' => 'Modal Sederhana',
        'btn' => 'Buka Modal Sederhana',
        'modal_title' => 'Selamat Datang di Vibe UI',
        'modal_desc' => 'Ini adalah dialog modal berbasis compound components dengan animasi halus, backdrop blur elegan, dan struktur header/footer terpisah.',
        'btn_cancel' => 'Tutup',
        'btn_confirm' => 'Saya Mengerti',
    ],

    // Section 2: Sizes
    'sizes' => [
        'title' => 'Pilihan Ukuran (maxWidth)',
        'desc' => 'Atur lebar maksimum modal melalui prop <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">maxWidth</code>. Pilihan yang didukung: <code class="font-mono text-xs text-foreground">sm</code>, <code class="font-mono text-xs text-foreground">md</code>, <code class="font-mono text-xs text-foreground">lg</code>, <code class="font-mono text-xs text-foreground">xl</code>, <code class="font-mono text-xs text-foreground">2xl</code> (default), <code class="font-mono text-xs text-foreground">3xl</code>, <code class="font-mono text-xs text-foreground">4xl</code>, <code class="font-mono text-xs text-foreground">5xl</code>, <code class="font-mono text-xs text-foreground">6xl</code>, <code class="font-mono text-xs text-foreground">7xl</code>, dan <code class="font-mono text-xs text-foreground">full</code>.',
        'preview_title' => 'Variasi Ukuran Modal',
        'sm_btn' => 'Small (sm)',
        'md_btn' => 'Medium (md)',
        'lg_btn' => 'Large (lg)',
        'xl2_btn' => 'Standard (2xl - Default)',
        'xl4_btn' => 'Extra Large (4xl)',
        'full_btn' => 'Full Width (full)',
        'modal_title' => 'Ukuran Modal: :size',
        'modal_desc' => 'Modal ini ditampilkan dengan prop <code class="font-mono text-xs">maxWidth=":size"</code>. Sesuaikan ukuran modal dengan kebutuhan kerapatan konten Anda.',
        'btn_close' => 'Tutup Modal',
    ],

    // Section 3: Positions
    'positions' => [
        'title' => 'Posisi Vertikal di Layar',
        'desc' => 'Gunakan prop <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">position</code> untuk menentukan perataan vertikal modal: <code class="font-mono text-xs text-foreground">center</code> (default tengah), <code class="font-mono text-xs text-foreground">top</code> (bagian atas layar, cocok untuk search/command palette), dan <code class="font-mono text-xs text-foreground">bottom</code> (bagian bawah layar).',
        'preview_title' => 'Variasi Posisi Modal',
        'top_btn' => 'Posisi Atas (top)',
        'center_btn' => 'Posisi Tengah (center)',
        'bottom_btn' => 'Posisi Bawah (bottom)',
        'modal_title' => 'Posisi: :position',
        'modal_desc' => 'Modal ini diatur dengan prop <code class="font-mono text-xs">position=":position"</code>.',
        'btn_close' => 'Tutup Modal',
    ],

    // Section 4: Non-Dismissible / Static Modal
    'non_dismissible' => [
        'title' => 'Modal Statis (Non-Dismissible & Shake)',
        'desc' => 'Gunakan <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">dismissible="false"</code> (atau <code class="font-mono text-xs text-foreground">:dismissible="false"</code>) untuk mencegah modal ditutup sembarangan. Mengeklik latar belakang luar (backdrop) atau menekan tombol <kbd class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">Escape</kbd> secara otomatis memicu efek <strong>getar (shake)</strong> sebagai indikasi visual bahwa dialog wajib diselesaikan.',
        'preview_title' => 'Modal Konfirmasi Wajib & Efek Shake',
        'btn' => 'Buka Modal Statis (Uji Klik Luar)',
        'modal_title' => 'Konfirmasi Penghapusan Data',
        'modal_desc' => 'Tindakan ini permanen dan tidak dapat dibatalkan. Coba klik area luar modal (backdrop) atau tekan tombol Escape untuk melihat efek getar penolakan.',
        'btn_cancel' => 'Batalkan',
        'btn_confirm' => 'Ya, Hapus Sekarang',
    ],

    // Section: Interactive Animation
    'animation' => [
        'title' => 'Animasi Modal (Pop & Bounce)',
        'desc' => 'Secara default modal menggunakan efek pembuka <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">animation="pop"</code>. Anda dapat menggantinya ke <code class="font-mono text-xs text-foreground">bounce</code>, <code class="font-mono text-xs text-foreground">shake</code>, <code class="font-mono text-xs text-foreground">wobble</code>, <code class="font-mono text-xs text-foreground">pulse</code>, atau <code class="font-mono text-xs text-foreground">:animation="false"</code> untuk transisi halus standar.',
        'preview_title' => 'Modal dengan Animasi Pop',
        'btn' => 'Buka Modal Animasi Pop',
        'modal_title' => 'Pencapaian Berhasil Diraih!',
        'modal_desc' => 'Modal ini terbuka dengan efek pop elastis spring bounce yang memikat perhatian pengguna.',
        'btn_close' => 'Keren, Terima Kasih!',
    ],

    // Section 5: Form Inside Modal
    'form_modal' => [
        'title' => 'Modal dengan Formulir',
        'desc' => 'Letakkan komponen form (<code class="font-mono text-xs">&lt;vibe:input&gt;</code>, <code class="font-mono text-xs">&lt;vibe:select&gt;</code>) di dalam <code class="font-mono text-xs">&lt;vibe:modal.content&gt;</code>. Modal otomatis memfokuskan kursor pada elemen input pertama saat dialog dibuka.',
        'preview_title' => 'Modal Tambah Pengguna',
        'btn' => 'Buka Formulir Modal',
        'modal_title' => 'Tambah Anggota Tim Baru',
        'modal_desc' => 'Lengkapi rincian profil anggota baru di bawah ini.',
        'field_name' => 'Nama Lengkap',
        'field_name_placeholder' => 'Misal: Budi Pratama',
        'field_email' => 'Alamat Email',
        'field_email_placeholder' => 'budi@teknovate.id',
        'field_role' => 'Peran Akun',
        'field_role_placeholder' => 'Pilih peran...',
        'role_admin' => 'Administrator',
        'role_editor' => 'Editor Konten',
        'role_viewer' => 'Viewer (Hanya Lihat)',
        'btn_cancel' => 'Batal',
        'btn_submit' => 'Simpan Pengguna',
    ],

    // Section 6: LocalStorage Persistence
    'persist' => [
        'title' => 'Penyimpanan Status (Persistence)',
        'desc' => 'Tambahkan prop <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">:persist="true"</code> untuk mengingat status modal di LocalStorage browser. Cocok untuk pengumuman atau alur verifikasi penting.',
        'preview_title' => 'Modal dengan State Persistence',
        'btn' => 'Buka Modal Persist',
        'reset_btn' => 'Reset LocalStorage State',
        'reset_toast' => 'Status modal persistence berhasil direset! Anda dapat mencobanya kembali.',
        'modal_title' => 'Pembaruan Sistem v2.4',
        'modal_desc' => 'Status keterbukaan modal ini disimpan di LocalStorage. Jika Anda merefresh halaman saat modal ini sedang terbuka, modal akan otomatis kembali terbuka.',
        'reload_tip' => '💡 <strong>Uji Coba:</strong> Jangan tutup modal ini, coba tekan tombol refresh browser (F5 / Ctrl+R). Modal akan otomatis tetap terbuka kembali!',
        'feature_title' => 'Apa yang Baru?',
        'feature_1' => 'Peningkatan performa Vite sync plugin hingga 40%.',
        'feature_2' => 'Penambahan varian tombol soft dan glassmorphism.',
        'feature_3' => 'Dukungan dark mode adaptif berbasis sistem operasi.',
        'btn_dismiss' => 'Saya Sudah Paham (Tutup Permanen)',
        'btn_understand' => 'Tutup & Simpan Status',
        'announcement_note' => 'Catatan Modal Pengumuman: Untuk membuat modal pengumuman yang langsung muncul di awal dan tidak pernah muncul lagi setelah ditutup, kombinasikan prop <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">:show="true" :persist="true"</code>.',
    ],

    // Section 7: Livewire Integration
    'livewire' => [
        'title' => 'Integrasi dengan Livewire 3',
        'desc' => 'Buka dan tutup modal secara terprogram dari backend component Livewire menggunakan event dispatch <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">$this->dispatch()</code>.',
        'preview_title' => 'Kode Integrasi Livewire',
        'backend_title' => 'Komponen Backend (PHP)',
        'frontend_title' => 'Blade View (Frontend)',
    ],

    // Section 8: Programmatic Control
    'programmatic' => [
        'title' => 'Kontrol Programatik ($vibe.modal & $vibe.modals)',
        'desc' => 'Modal dapat dikontrol secara deklaratif dari template Alpine.js menggunakan magic helper <code class="font-mono text-xs bg-muted px-1.5 py-0.5 rounded text-foreground">$vibe.modal(\'id\')</code> maupun dari vanilla JavaScript dengan <code class="font-mono text-xs bg-muted px-1.5 py-0.5 rounded text-foreground">window.$vibe.modal(\'id\')</code>. Untuk menutup seluruh modal yang sedang aktif, gunakan <code class="font-mono text-xs bg-muted px-1.5 py-0.5 rounded text-foreground">$vibe.modals.close()</code>.',
        'preview_title' => 'Demo Kontrol Programatik Modal',
        'open_btn' => 'Buka Modal ($vibe.modal.show)',
        'toggle_btn' => 'Toggle Modal',
        'close_all_btn' => 'Tutup Semua Modal ($vibe.modals.close)',
        'modal_title' => 'Modal Kontrol Programatik',
        'modal_desc' => 'Modal ini dikontrol melalui API helper $vibe:',
        'close_btn' => 'Tutup via $vibe.modal().close()',
        'close_btn_short' => 'Tutup ($vibe.modal.close)',
        'close_all_modal_btn' => 'Tutup via $vibe.modals.close()',
        'close_all_modal_btn_short' => 'Tutup ($vibe.modals.close)',
    ],

    // Section 9: Props Table
    'props' => [
        'title' => 'Referensi Properti & API',
        'desc' => 'Daftar atribut dan properti yang tersedia untuk komponen <code class="font-mono text-xs text-foreground">&lt;vibe:modal&gt;</code>.',
        'subcomponents_title' => 'Anatomi Subkomponen Modal',
        'subcomponents_desc' => 'Daftar subkomponen modular untuk menyusun layout modal yang fleksibel dan terstruktur rapi.',
        'th_sub' => 'Subkomponen',
        'th_sub_desc' => 'Peran & Keterangan',
        'subcomponents' => [
            [
                'name' => '<vibe:modal.header>',
                'desc' => 'Bagian header atas modal dengan layout vertikal bawaan (flex-col), ukuran teks text-lg font-semibold, dan garis batas bawah (border-b).',
            ],
            [
                'name' => '<vibe:modal.content>',
                'desc' => 'Wadah isi konten utama dengan padding standar (p-6) dan kemampuan scroll vertikal otomatis (overflow-y-auto).',
            ],
            [
                'name' => '<vibe:modal.footer>',
                'desc' => 'Area aksi tombol di bagian bawah dengan flex layout rata kanan, garis batas atas (border-t), dan latar halus.',
            ],
            [
                'name' => '<vibe:modal.close>',
                'desc' => 'Tombol silang penutup modal yang memanggil fungsi Alpine close(). Sudah otomatis dirender di pojok kanan atas jika dismissibleButton aktif.',
            ],
        ],
        'th_prop' => 'Properti',
        'th_type' => 'Tipe',
        'th_default' => 'Default',
        'th_desc' => 'Keterangan',
        'items' => [
            [
                'name' => 'id',
                'type' => 'string',
                'default' => 'uniqid()',
                'desc' => 'ID unik modal untuk pemicu event open-modal dan close-modal.',
            ],
            [
                'name' => 'maxWidth',
                'type' => 'string',
                'default' => '\'2xl\'',
                'desc' => 'Lebar maksimum kontainer modal: sm, md, lg, xl, 2xl, 3xl, 4xl, 5xl, 6xl, 7xl, atau full.',
            ],
            [
                'name' => 'position',
                'type' => 'string',
                'default' => '\'center\'',
                'desc' => 'Posisi vertikal modal: \'top\', \'center\', atau \'bottom\'.',
            ],
            [
                'name' => 'variant',
                'type' => 'string',
                'default' => '\'default\'',
                'desc' => 'Varian tampilan visual kartu modal (\'default\', \'elevated\', \'outline\', \'flat\', \'container\').',
            ],
            [
                'name' => 'dismissible',
                'type' => 'bool',
                'default' => 'true',
                'desc' => 'Mengizinkan penutupan modal via klik pada backdrop luar dan tombol Escape.',
            ],
            [
                'name' => 'dismissibleButton',
                'type' => 'bool',
                'default' => 'true',
                'desc' => 'Menentukan apakah tombol silang penutup (X) di pojok kanan atas ditampilkan.',
            ],
            [
                'name' => 'show',
                'type' => 'bool',
                'default' => 'false',
                'desc' => 'Menentukan apakah modal langsung terbuka saat pertama kali dirender.',
            ],
            [
                'name' => 'persist',
                'type' => 'bool',
                'default' => 'false',
                'desc' => 'Menyimpan status buka/tutup modal ke LocalStorage browser sehingga tetap terbuka saat halaman direfresh jika belum ditutup.',
            ],
            [
                'name' => 'teleport',
                'type' => 'bool',
                'default' => 'true',
                'desc' => 'Memindahkan elemen modal ke tag <body> menggunakan x-teleport untuk mencegah stacking context clipping.',
            ],
            [
                'name' => 'containerClass',
                'type' => 'string',
                'default' => 'null',
                'desc' => 'Class CSS tambahan untuk kontainer modal terluar.',
            ],
            [
                'name' => 'backdropClass',
                'type' => 'string',
                'default' => 'null',
                'desc' => 'Class CSS tambahan untuk backdrop overlay gelap/blur.',
            ],
            [
                'name' => 'animation',
                'type' => "'pop'|'bounce'|'shake'|'pulse'|'wobble'|bool",
                'default' => '\'pop\'',
                'desc' => 'Efek animasi pembuka (pop default, bounce, shake, wobble, pulse) atau false untuk transisi bawaan.',
            ],
        ],
        'events_title' => 'Referensi Event Window (Alpine.js & Livewire)',
        'events_desc' => 'Event global yang didengarkan oleh komponen modal pada objek window browser.',
        'th_event' => 'Nama Event',
        'th_payload' => 'Payload Data',
        'th_event_desc' => 'Keterangan',
        'events' => [
            [
                'name' => "open-modal / \$vibe.modal('id').show()",
                'payload' => 'string (modalId)',
                'desc' => 'Membuka modal dengan ID yang sesuai.',
            ],
            [
                'name' => "close-modal / \$vibe.modal('id').close()",
                'payload' => 'string (modalId)',
                'desc' => 'Menutup modal dengan ID yang sesuai.',
            ],
            [
                'name' => "toggle-modal / \$vibe.modal('id').toggle()",
                'payload' => 'string (modalId)',
                'desc' => 'Mengalihkan (toggle) status buka/tutup modal target.',
            ],
            [
                'name' => "\$vibe.modals.close()",
                'payload' => "'*'",
                'desc' => 'Menutup seluruh modal yang sedang aktif di halaman.',
            ],
        ],
    ],

    'common' => [
        'btn_close' => 'Tutup',
        'btn_cancel' => 'Batal',
        'btn_save' => 'Simpan',
        'compound_desc_code' => 'Struktur modal Vibe UI kini mendukung subkomponen modular yang terstruktur, rapi, dan mudah dikustomisasi: <vibe:modal.header>, <vibe:modal.content>, dan <vibe:modal.footer>.',
        'compound_desc' => 'Dialog modal berbasis compound subcomponents ini memiliki header, konten, dan footer yang terisolasi dengan rapi. Anda juga dapat langsung menambahkan custom styling pada dialog modal melalui atribut class="...".',
        'sm_desc' => 'Ukuran modal sm untuk konten ringkas.',
        'sm_content' => 'Konten modal dengan ukuran sm (max-w-sm).',
        'default_desc' => 'Ukuran default 2xl cocok untuk sebagian besar dialog.',
        'default_content' => 'Konten modal dengan ukuran default 2xl (max-w-2xl).',
        'lg_desc' => 'Ukuran modal 5xl untuk tampilan data lebar.',
        'lg_content' => 'Konten modal dengan ukuran 5xl (max-w-5xl).',
        'full_desc' => 'Ukuran modal fullscreen untuk alur kerja penuh.',
        'full_content' => 'Konten modal dengan ukuran layar penuh (w-screen h-screen).',
        'pos_desc' => 'Modal ini diatur menggunakan prop position="{position}". Dialog akan muncul dan bertransisi dari arah tersebut.',
    ],
];
