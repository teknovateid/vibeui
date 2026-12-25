<?php

return [
    'title' => 'Document Editor',
    'badge' => 'External',
    'group' => 'External',
    'description' => 'Editor TipTap v3 bergaya Word / Google Docs dengan kanvas kertas A4/Letter/Legal/A5, margin, header & footer, zoom, split preview, fullscreen, impor DOCX (Mammoth lazy-loaded), ekspor docx, dan cetak PDF.',

    'hero_preview' => [
        'title' => 'Editor Dokumen NDA (DOCX / PDF / Pengaturan Halaman)',
        'header_left' => 'Non-disclosure agreement',
        'header_right' => 'Vibe UI Document',
        'footer_left' => 'Vibe UI © 2026',
        'footer_center' => 'Confidential',
        'footer_right' => '1 of 1',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan komponen Blade beserta asetnya melalui Artisan, lalu pasang paket TipTap v3 dan paket DOCX lazy-loaded melalui npm.',
        'cli_title' => 'Artisan CLI',
        'npm_title' => 'Dependensi NPM',
    ],

    'usage' => [
        'title' => 'Penggunaan',
        'desc' => 'Letakkan `<vibe:document-editor>` di dalam form atau komponen Livewire mana pun. HTML awal dapat diberikan via prop `value` maupun slot default.',
        'blade_title' => 'Document Editor Dasar',
    ],

    'page_setup' => [
        'title' => 'Pengaturan Halaman, Margin & Header/Footer',
        'desc' => 'Atur preset ukuran kertas (`A4`, `Letter`, `Legal`, `A5`), `orientation` (`portrait` atau `landscape`), `margins` dalam sentimeter, serta teks header/footer langsung dari Blade. Pengguna juga dapat mengubahnya secara langsung melalui drawer **Document Settings**.',
        'blade_title' => 'Layout Letter Landscape Kustom',
        'header_left' => 'Laporan Kuartalan',
        'header_right' => 'Q4 2026',
        'footer_left' => 'Penggunaan Internal',
        'footer_center' => 'Acme Corp',
        'footer_right' => 'Draf',
    ],

    'image_upload' => [
        'title' => 'Upload Gambar Inline & Mode',
        'desc' => 'Sisipkan gambar melalui URL eksternal, unggah file langsung, atau keduanya. Saat `uploadUrl` diisi, `imageMode` otomatis memakai `both`; tanpa itu, default-nya `url`. File dikirim sebagai `multipart/form-data` dengan `X-CSRF-TOKEN` dan dicek terhadap `maxImageSize` (MB) sebelum diunggah.',
        'preview_title' => 'Mode Upload Gambar',
        'both_caption' => 'Mode gabungan unggah file dan URL (default saat `uploadUrl` diisi):',
        'both_title' => 'Upload + URL (both)',
        'upload_only_caption' => 'Batasi pengguna hanya untuk mengunggah file gambar lokal dengan nama field dan batas ukuran kustom:',
        'upload_only_title' => 'Upload Saja (upload)',
        'url_only_caption' => 'Izinkan hanya URL gambar eksternal tanpa endpoint upload backend:',
        'url_only_title' => 'URL Saja (url)',
    ],

    'backend' => [
        'title' => 'Integrasi Backend (Laravel)',
        'desc' => 'Ikuti kontrak berikut untuk menangani upload gambar, memvalidasi serta menyaring (sanitize) HTML yang dikirim, dan menampilkan dokumen tersimpan secara aman dalam mode read-only.',
        'modes_title' => 'Resep Endpoint & Controller',
        'route_caption' => 'Daftarkan route upload dan penyimpanan yang terautentikasi di `routes/web.php`:',
        'route_title' => 'routes/web.php',
        'upload_caption' => 'Buat endpoint upload yang mengembalikan JSON `{ "url": "..." }` saat berhasil (HTTP 200) atau `{ "message": "..." }` saat gagal validasi:',
        'upload_title' => 'DocumentUploadController.php',
        'storage_note' => 'Jalankan `php artisan storage:link` satu kali agar file di disk `public` dapat diakses melalui `Storage::url($path)`.',
        'store_caption' => 'Validasi dan sanitasi HTML kiriman pengguna sebelum disimpan ke database memakai `DocumentEditor::sanitize()`:',
        'store_title' => 'DocumentController.php (Store / Update)',
        'response_caption' => 'Kontrak respons JSON yang diharapkan untuk `uploadUrl`:',
        'response_title' => 'Kontrak Respons JSON',
        'readonly_caption' => 'Tampilkan dokumen tersimpan dengan rapi tanpa toolbar maupun drawer pengaturan memakai `readonly`:',
        'readonly_title' => 'Tampilan Dokumen Read-Only',
    ],

    'livewire' => [
        'title' => 'Integrasi Livewire (`wire:model`)',
        'desc' => 'Semua atribut `wire:*` pada `<vibe:document-editor>` diteruskan langsung ke `<textarea>` tersembunyi yang tersinkron. Setiap perubahan dokumen mengirim event bubbling `input` dan `change` (tanpa placeholder upload sementara), dan instance TipTap otomatis dibersihkan saat `wire:navigate`.',
        'php_title' => 'EditDocument.php (Komponen Livewire)',
        'blade_title' => 'edit-document.blade.php',
    ],

    'docx_pdf' => [
        'title' => 'Impor/Ekspor DOCX & Cetak PDF',
        'desc' => 'Baik `mammoth` (impor) maupun `docx` (ekspor) dimuat secara lazy via dynamic `import()` hanya ketika dipicu pengguna, sehingga beban halaman awal tetap ringan. Ekspor PDF membuka iframe cetak terisolasi sesuai ukuran `@page`, orientasi, margin, header, dan footer aktif. Nonaktifkan fitur tertentu dengan `:allowImportDocx="false"`, `:allowExportDocx="false"`, atau `:allowExportPdf="false"`.',
        'blade_title' => 'Matikan Impor DOCX (Hanya Ekspor & PDF)',
    ],

    'js_api' => [
        'title' => 'Kontrol Programatik (`window.VibeDocumentEditor`)',
        'desc' => 'Akses handle editor berdasarkan ID elemen untuk membaca/mengubah HTML, mengekspor DOCX, membuka pratinjau cetak PDF, mengatur zoom, atau berlangganan event `change`.',
        'code_title' => 'API window.VibeDocumentEditor',
    ],

    'sanitization' => [
        'title' => 'Sanitasi Server-Side (`DocumentEditor::sanitize`)',
        'desc' => 'Selalu sanitasi HTML kiriman pengguna di server sebelum disimpan atau dirender dengan `Teknovate\\VibeUi\\Support\\DocumentEditor::sanitize()`. Mempertahankan tipografi aman, tabel, task list, gambar, tautan, dan page break sembari membuang script, iframe, handler `on*`, dan ekspresi CSS berbahaya.',
        'code_title' => 'Sanitasi di Controller Laravel',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Spesifikasi lengkap untuk prop `<vibe:document-editor>`, slot, event, dan metode API JavaScript.',
        'main_title' => 'Prop (`<vibe:document-editor>`)',
        'main_props' => [
            ['id', 'string | null', 'auto', 'ID elemen root untuk `window.VibeDocumentEditor.get(id)`. Dibuat otomatis jika dikosongkan.'],
            ['name', 'string | null', 'null', 'Atribut `name` pada `<textarea>` tersembunyi untuk submit form dan `wire:model`.'],
            ['value', 'string | null', 'null', 'Konten HTML awal (ditimpa bila slot default tidak kosong).'],
            ['filename', 'string', "'document'", 'Nama file dasar (tanpa `.docx`) untuk ekspor Word maupun cetak PDF.'],
            ['placeholder', 'string', "'Start writing your document...'", 'Teks placeholder saat dokumen masih kosong.'],
            ['pageFormat', "'A4' | 'Letter' | 'Legal' | 'A5'", "'A4'", 'Preset ukuran kertas dari `DocumentEditor::PAGE_FORMATS`.'],
            ['orientation', "'portrait' | 'landscape'", "'portrait'", 'Orientasi halaman untuk kanvas kertas, ekspor DOCX, dan cetak PDF.'],
            ['margins', 'array', "['top'=>2.54,...]", 'Margin default dalam sentimeter (`top`, `right`, `bottom`, `left`).'],
            ['headerLeft', 'string', "''", 'Teks header kiri pada kertas dan hasil ekspor DOCX/PDF.'],
            ['headerRight', 'string', "''", 'Teks header kanan pada kertas dan hasil ekspor DOCX/PDF.'],
            ['footerLeft', 'string', "''", 'Teks footer kiri pada kertas dan hasil ekspor DOCX/PDF.'],
            ['footerCenter', 'string', "''", 'Teks footer tengah pada kertas dan hasil ekspor DOCX/PDF.'],
            ['footerRight', 'string', "''", 'Teks footer kanan pada kertas dan hasil ekspor DOCX/PDF.'],
            ['uploadUrl', 'string | null', 'null', 'URL endpoint `POST` opsional untuk unggah gambar inline (`multipart/form-data` + `X-CSRF-TOKEN`, mengembalikan `{ url }`).'],
            ['imageMode', "'both' | 'upload' | 'url' | null", 'auto', 'Mode penyisipan gambar. Default `both` jika `uploadUrl` diisi, selain itu `url`.'],
            ['maxImageSize', 'int', '5', 'Batas ukuran unggah gambar di sisi klien dalam MB.'],
            ['uploadField', 'string', "'image'", 'Nama field multipart FormData yang dikirim ke `uploadUrl`.'],
            ['height', 'string', "'760px'", 'Tinggi CSS wadah workspace editor.'],
            ['allowImportDocx', 'bool', 'true', 'Mengaktifkan impor `.docx` di browser via `mammoth` lazy-loaded.'],
            ['allowExportDocx', 'bool', 'true', 'Mengaktifkan ekspor `.docx` di browser via `docx` lazy-loaded.'],
            ['allowExportPdf', 'bool', 'true', 'Mengaktifkan cetak PDF siap pakai sesuai aturan `@page`.'],
            ['disabled', 'bool', 'false', 'Menonaktifkan penyuntingan dan `<textarea>` tersinkron.'],
            ['readonly', 'bool', 'false', 'Menampilkan kertas dokumen tanpa toolbar maupun drawer pengaturan.'],
        ],
        'slots_title' => 'Slot',
        'slots' => [
            ['default', 'Konten HTML dokumen awal (diprioritaskan di atas prop `value` jika tidak kosong).'],
        ],
        'events_title' => 'Event',
        'events' => [
            ['input', 'Event (bubbles: true)', 'Dikirim pada `#<id>-input` setiap kali HTML dokumen berubah untuk Livewire `wire:model` dan listener form.'],
            ['change', 'Event (bubbles: true)', 'Dikirim bersamaan dengan `input` setelah placeholder unggah sementara dibersihkan.'],
        ],
        'js_title' => 'API JavaScript (`window.VibeDocumentEditor`)',
        'js_headers' => ['Metode', 'Signature', 'Deskripsi'],
        'js_methods' => [
            ['get', '(idOrEl) => DocHandle | null', 'Mengembalikan handle editor untuk ID elemen atau node DOM yang diberikan.'],
            ['editor', 'Editor | null', 'Mengakses instance asli TipTap v3 `Editor`.'],
            ['getHTML', '() => string', 'Mengembalikan HTML dokumen saat ini tanpa placeholder unggah sementara.'],
            ['getText', '() => string', 'Mengembalikan konten teks polos dari dokumen.'],
            ['setContent', '(html: string) => void', 'Mengganti isi dokumen dan memicu event `input`/`change`.'],
            ['exportDocx', '(filename?: string) => Promise<void>', 'Memuat `docx` secara lazy lalu mengunduh file `.docx` terformat.'],
            ['printPdf', '() => void', 'Membuka iframe cetak terisolasi dengan ukuran `@page`, margin, header, dan footer aktif.'],
            ['setZoom', "(pct: number | '+10' | '-10' | 'reset') => void", 'Mengatur persentase zoom kanvas antara `50` dan `150`.'],
            ['on', "('change', fn) => () => void", 'Berlangganan event `change` (`{ id, html, text }`). Mengembalikan fungsi unsubscribe.'],
        ],
    ],
];
