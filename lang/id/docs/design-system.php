<?php

return [
    'seo_title' => 'Desain Sistem Warna — Vibe UI',
    'seo_description' => 'Rumus lengkap penggunaan warna semantik dalam Vibe UI: token CSS, pola variant per komponen, formula match(), dan panduan konsistensi warna di seluruh sistem.',
    'breadcrumb' => 'Desain Sistem Warna',

    'header' => [
        'badge' => 'Desain Sistem',
        'subtitle' => 'Panduan & Referensi',
        'title' => 'Desain Sistem Warna',
        'desc' => 'Panduan lengkap tentang token warna semantik Vibe UI, rumus `match()` variant per komponen, pola penggunaan `color-mix()`, dan aturan konsistensi warna di seluruh sistem komponen.',
    ],

    'sections' => [
        'tokens' => [
            'title' => 'Token Warna Semantik',
            'desc' => 'Vibe UI menggunakan CSS Custom Properties sebagai sumber kebenaran tunggal warna. Semua komponen <strong>wajib</strong> menggunakan token ini — bukan nilai hex langsung — agar theme light/dark berfungsi otomatis.',
            'palette' => [
                'primary' => ['name' => 'primary', 'role' => 'Aksi utama, foreground default'],
                'secondary' => ['name' => 'secondary', 'role' => 'Aksi sekunder, surface muted'],
                'success' => ['name' => 'success', 'role' => 'Konfirmasi, selesai, hemat'],
                'warning' => ['name' => 'warning', 'role' => 'Peringatan, ambang batas'],
                'destructive' => ['name' => 'destructive', 'role' => 'Error, bahaya, hapus'],
                'info' => ['name' => 'info', 'role' => 'Informasi, bantuan, sistem'],
                'accent' => ['name' => 'accent', 'role' => 'Hover surface, highlight halus'],
                'muted' => ['name' => 'muted', 'role' => 'Teks sekunder, placeholder'],
            ],
            'surface_table' => [
                'title' => 'Token Surface & Struktur',
                'columns' => [
                    'token' => 'Token CSS',
                    'light' => 'Light',
                    'dark' => 'Dark',
                    'usage' => 'Kegunaan',
                ],
                'items' => [
                    'background' => 'Latar halaman utama',
                    'foreground' => 'Teks utama di atas background',
                    'card' => 'Surface kartu & panel',
                    'card_foreground' => 'Teks di atas kartu',
                    'popover' => 'Surface dropdown, tooltip, popover',
                    'border' => 'Garis pembatas, outline',
                    'input' => 'Background input kosong / track',
                    'ring' => 'Focus ring outline',
                    'muted_foreground' => 'Teks placeholder, hint, caption',
                    'sidebar' => 'Background sidebar nav',
                    'header' => 'Background header/topbar',
                ],
            ],
        ],

        'formulas' => [
            'title' => 'Rumus Variant: Solid vs Soft',
            'desc' => 'Vibe UI memakai dua formula utama untuk komponen interaktif. Pilih formula berdasarkan <strong>bobot visual</strong> yang diinginkan.',
            'solid' => [
                'title' => 'Formula SOLID',
                'badge' => 'Button, Switch Track, Range',
                'desc' => 'Digunakan untuk elemen interaktif utama: tombol primary, track slider aktif, toggle switch.',
                'code_title' => 'Pola Variant Solid',
            ],
            'soft' => [
                'title' => 'Formula SOFT (Tinted)',
                'badge' => 'Badge, Alert, Card Highlight',
                'desc' => 'Digunakan untuk indikator status, badge, dan highlight ringan agar tidak terlalu dominan secara visual.',
                'code_title' => 'Pola Variant Soft Tinted',
            ],
            'opacity' => [
                'title' => 'Aturan Opacity Modifier Standar',
                'columns' => [
                    'modifier' => 'Modifier',
                    'usage' => 'Kegunaan',
                    'example' => 'Contoh Kelas',
                ],
                'items' => [
                    ['/90', 'hover:bg-primary/90', 'Hover state tombol solid'],
                    ['/80', 'hover:bg-secondary/80', 'Hover state kontrol secondary/muted'],
                    ['/15', 'bg-success/15', 'Background soft badge dan alert'],
                    ['/20', 'border-success/20', 'Border soft badge dan alert'],
                    ['/10', 'hover:bg-foreground/10', 'Hover overlay tombol ghost dan ikon'],
                    ['/25–35', 'color-mix(in srgb, var(--primary) 25%, transparent)', 'Focus ring dinamis melalui `color-mix()`'],
                    ['/50', 'disabled:opacity-50', 'Opacity status disabled'],
                    ['/70', 'text-muted-foreground/70', 'Teks sekunder dan caption halus'],
                ],
            ],
        ],

        'components' => [
            'title' => 'Rumus Warna Per Komponen',
            'desc' => 'Tabel referensi pola warna untuk setiap komponen. Semua komponen menggunakan `match($variant)` PHP untuk men-generate class Tailwind secara bersih.',
            'button' => [
                'title' => 'Button',
                'columns' => [
                    'variant' => 'Variant',
                    'formula' => 'Formula Warna',
                    'hover' => 'Hover & State',
                ],
            ],
            'badge' => [
                'title' => 'Badge',
                'formula_label' => 'Rumus Badge (Soft/Tinted — berbeda dari Button):',
                'code_title' => 'resources/views/vibe/badge/index.blade.php',
                'note' => 'Badge menggunakan pola <strong>soft tinted</strong> (opacity `/15` background + warna teks langsung), bukan solid background seperti Button.',
            ],
            'switch' => [
                'title' => 'Switch',
                'formula_label' => 'Rumus Track Switch (Checked State):',
                'code_title' => 'resources/views/vibe/switch/index.blade.php',
                'note' => 'Switch menggunakan <strong>pola SOLID</strong> pada track aktif, dengan thumb memakai `bg-white` / `dark:bg-zinc-200` (`dark:peer-checked:bg-primary-foreground`) untuk kontras maksimal.',
            ],
            'range' => [
                'title' => 'Range Slider',
                'formula_label' => 'Rumus Range (CSS Custom Property via PHP match()):',
                'code_title' => 'resources/views/vibe/range/index.blade.php',
            ],
            'form_group' => [
                'title' => 'Input, Textarea, Select, Date-Time',
                'badge' => 'Kelompok Form',
                'labels' => [
                    'default' => 'Default',
                    'default_placeholder' => 'Nilai normal',
                    'error' => 'Error State',
                    'error_placeholder' => 'Nilai tidak valid',
                    'error_msg' => 'Field ini wajib diisi.',
                    'info' => 'Info State',
                    'info_placeholder' => 'Nilai dengan petunjuk',
                    'info_msg' => 'Format: dd/mm/yyyy',
                    'readonly' => 'Readonly',
                    'readonly_val' => 'Tidak bisa diubah',
                ],
                'formula_label' => 'Rumus Kelompok Form (state-based, tidak ada prop variant warna):',
                'code_title' => 'resources/views/vibe/input/index.blade.php',
                'note' => 'Komponen form <strong>tidak memiliki prop `variant` warna semantik</strong>. Warna status berubah berdasarkan state validasi/input (`normal`, `error`, `disabled`, `readonly`).',
            ],
            'dropdown' => [
                'title' => 'Dropdown',
                'formula_label' => 'Rumus Warna Item Dropdown:',
                'code_title' => 'resources/views/vibe/dropdown/item.blade.php',
                'note' => 'Item dropdown memakai pola netral `hover:bg-muted` secara bawaan, sedangkan item `destructive` / `danger` memakai `text-destructive` + `hover:bg-destructive/10`.',
            ],
            'modal_sheet' => [
                'title' => 'Modal & Sheet',
                'formula_label' => 'Rumus Modal & Sheet:',
                'code_title' => 'resources/views/vibe/modal/index.blade.php',
            ],
        ],

        'color_mix' => [
            'title' => 'Formula color-mix() — Focus Ring & Hover Glow',
            'desc' => 'CSS `color-mix(in srgb, ...)` digunakan untuk membuat warna semi-transparan dari token padat — sangat berguna untuk focus ring dan efek active glow.',
            'columns' => [
                'formula' => 'Formula',
                'usage' => 'Kegunaan',
                'where' => 'Tempat Digunakan',
            ],
            'items' => [
                ['color-mix(in srgb, var(--primary) 25%, transparent)', 'Button :active ring, Input focus', 'Focus ring lembut untuk tombol dan input'],
                ['color-mix(in srgb, var(--range-active-color) 25%, transparent)', 'Range Slider :active state', 'Active ring di sekitar thumb slider'],
                ['color-mix(in srgb, var(--ring) 35%, transparent)', 'Range Slider :focus-visible', 'Indikator utama fokus keyboard (`focus-visible`)'],
                ['color-mix(in srgb, var(--primary-foreground) 35%, transparent)', 'NProgress bar ::after', 'Efek kilau shimmer pada progress bar'],
            ],
            'faq_title' => 'Mengapa color-mix() dan bukan opacity modifier Tailwind?',
            'faq_desc' => 'Tailwind opacity modifier (`bg-primary/25`) bekerja pada class utility, sedangkan aturan CSS kustom untuk `box-shadow`, `backdrop`, dan properti dinamis (`--range-active-color`) memakai `color-mix()` agar transparansi tetap terikat ke token tema di semua browser modern.',
        ],

        'dark_mode' => [
            'title' => 'Aturan Dark Mode',
            'desc' => 'Karena semua warna komponen menggunakan token CSS (bukan hex langsung), dark mode otomatis berfungsi hanya dengan mengganti nilai variabel CSS di root `.dark` — tanpa perlu menulis kelas `dark:` per komponen.',
            'correct_title' => 'Pattern yang Benar',
            'correct_code_title' => 'Penggunaan Token Semantik',
            'correct_desc' => 'Token ini otomatis berubah nilai saat tema berganti.',
            'avoid_title' => 'Pattern yang Harus Dihindari',
            'avoid_code_title' => 'Warna Literal Tetap',
            'avoid_desc' => 'Nilai literal tidak responsif terhadap perubahan tema.',
            'exceptions_title' => 'Pengecualian yang Diizinkan',
            'exceptions' => [
                'Warna `bg-black/50` / `backdrop:bg-black/60` untuk backdrop overlay modal (nilai absolut yang diinginkan di kedua tema).',
                'Warna chart (`--chart-1` s/d `--chart-5`) yang dapat berbeda antara light dan dark.',
            ],
        ],

        'guidelines' => [
            'title' => 'Panduan Memilih Variant',
            'desc' => 'Gunakan tabel ini sebagai acuan cepat untuk memilih variant yang tepat secara semantik di setiap konteks UI.',
            'columns' => [
                'context' => 'Konteks / Skenario',
                'variant' => 'Variant yang Tepat',
                'note' => 'Catatan',
            ],
            'items' => [
                ['Aksi utama (Submit, Save, Konfirmasi)', 'primary', 'Selalu gunakan `primary` untuk CTA paling penting di halaman'],
                ['Aksi sekunder (Cancel, Back, Reset)', 'secondary', 'Gunakan `secondary` untuk tombol pendukung atau fungsional (hindari `outline` pada tombol fungsional)'],
                ['Hapus / Destruktif / Tidak bisa dibatalkan', 'destructive', 'Gunakan `destructive` (atau alias `danger`) untuk aksi permanen yang tidak bisa di-undo'],
                ['Berhasil / Selesai / Aktif / Hemat', 'success', 'Konfirmasi pembayaran, badge status aktif, slider kapasitas optimal'],
                ['Peringatan / Threshold / Hampir penuh', 'warning', 'Ambang batas penggunaan, validasi ringan, konfigurasi penting'],
                ['Informasi / Panduan / Bantuan sistem', 'info', 'Alert informatif, badge informasi, range parameter sistem'],
                ['Aksi ghost/navigasi dalam card/list', 'ghost', 'Tombol edit inline, icon action, menu konteks'],
                ['Surface card/panel/container', 'surface', 'Tombol yang menyatu dengan kartu untuk aksi berprioritas rendah'],
            ],
        ],
    ],
];
