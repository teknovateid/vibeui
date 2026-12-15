<?php

return [
    'title' => 'Form',
    'badge' => 'Komponen',
    'group' => 'Komponen UI',
    'description' => 'Komponen wrapper formulir cerdas untuk pengiriman AJAX otomatis, penyimpanan draf ter-debounce ke sessionStorage atau localStorage, pemulihan status saat modal/sheet dibuka, notifikasi error otomatis, dan konfirmasi kata sandi in-place pada HTTP 423.',

    'hero_preview' => [
        'title' => 'Pratinjau Pengiriman Form AJAX',
        'name_label' => 'Nama Lengkap',
        'name_placeholder' => 'Alex Morgan',
        'email_label' => 'Email Kerja',
        'email_placeholder' => 'alex@perusahaan.com',
        'submit_btn' => 'Simpan Profil',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan komponen Form beserta aset `form.js` dan skrip Passkey pendukung menggunakan Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan',
        'desc' => 'Bungkus field standar di dalam `<vibe:form>` untuk mendapatkan pengiriman AJAX dan umpan balik toast secara otomatis.',
        'blade_title' => 'Form AJAX Dasar',
    ],

    // Section 1: Basic Usage
    'basic_usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Gunakan komponen `<vibe:form>` untuk membungkus field input dan tombol aksi. Mendukung atribut HTML form standar seperti `action`, `method`, dan direktif Alpine/Livewire.',
        'preview_title' => 'Formulir Kontak Sederhana',
        'name_label' => 'Nama Lengkap',
        'name_placeholder' => 'Masukkan nama lengkap...',
        'email_label' => 'Alamat Email',
        'email_placeholder' => 'nama@contoh.com',
        'message_label' => 'Pesan / Pertanyaan',
        'message_placeholder' => 'Tuliskan pesan Anda di sini...',
        'submit_btn' => 'Kirim Pesan',
    ],

    // Section 2: Session Storage (storageType="session")
    'session_storage' => [
        'title' => 'Penyimpanan Draf di Session Storage (storageType="session")',
        'desc' => 'Untuk formulir sementara atau sensitif, gunakan `storage-type="session"` bersama `:save-to-storage="true"`. Draf disimpan di `window.sessionStorage`, bertahan saat reload halaman, dan terhapus otomatis saat tab browser ditutup.',
        'preview_title' => 'Formulir dengan Penyimpanan Session Storage',
        'checkout_title' => 'Data Pembayaran & Transaksi Sementara',
        'card_holder' => 'Nama Pemegang Rekening / Kartu',
        'card_number' => 'Nomor Identitas Transaksi / Akun',
        'notes' => 'Instruksi Khusus Transaksi',
        'notes_placeholder' => 'Masukkan catatan khusus...',
        'submit_btn' => 'Proses Transaksi',
        'clear_btn' => 'Hapus Draf Session',
        'badge' => 'Session Storage Aktif',
        'hint' => 'Data tersimpan di `sessionStorage` tab ini. Refresh halaman untuk menguji pemulihan draf, atau tutup tab untuk memverifikasi penghapusan otomatis.',
    ],

    // Section 3: Local Storage (storageType="local")
    'local_storage' => [
        'title' => 'Penyimpanan Draf di Local Storage (storageType="local")',
        'desc' => 'Gunakan `storage-type="local"` untuk formulir panjang seperti artikel atau wizard multi-langkah. Data disimpan di `window.localStorage` dan tetap aman meski browser ditutup hingga melewati batas `expire-hours`.',
        'preview_title' => 'Formulir Draf Artikel (Local Storage)',
        'article_title' => 'Judul Artikel / Catatan Panjang',
        'article_placeholder' => 'Ketik draf artikel Anda...',
        'content_label' => 'Konten Lengkap',
        'content_placeholder' => 'Ketik draf isi artikel yang ingin disimpan jangka panjang...',
        'submit_btn' => 'Publikasikan',
        'reset_btn' => 'Kosongkan Form',
        'hint' => 'Data disimpan di `localStorage` sehingga draf tetap terjaga meski browser ditutup dan dibuka kembali.',
        'security_title' => 'Peringatan Keamanan: Jangan Menyimpan Data Rahasia / Sensitif di Local Storage',
        'security_desc' => '`window.localStorage` menyimpan data teks biasa tanpa enkripsi yang dapat dibaca skrip JavaScript pada origin domain yang sama.',
        'security_points' => [
            'sensitive' => 'Hindari data rahasia: jangan menyimpan kata sandi, nomor kartu kredit, CVV, PIN, token otentikasi, atau data PII sensitif.',
            'shared_device' => 'Perangkat bersama: data di `localStorage` tidak otomatis terhapus saat jendela browser ditutup sehingga berisiko dilihat pengguna lain.',
            'alternative' => 'Gunakan session storage: untuk checkout atau data sementara, pilih `storage-type="session"` agar draf terhapus saat tab ditutup.',
        ],
    ],

    // Section 4: Multi-Column Grid Layout
    'grid_layout' => [
        'title' => 'Tata Letak Multi-Kolom (Grid Layout)',
        'desc' => 'Kelompokkan bidang isian secara responsif menggunakan utility grid Tailwind langsung pada `<vibe:form class="grid grid-cols-1 md:grid-cols-2 gap-4">`.',
        'preview_title' => 'Formulir Pendaftaran Multi-Kolom',
        'first_name' => 'Nama Depan',
        'last_name' => 'Nama Belakang',
        'phone' => 'Nomor WhatsApp / Telepon',
        'role' => 'Peran Pekerjaan',
        'address' => 'Alamat Lengkap Kantor / Rumah',
        'address_placeholder' => 'Alamat jalan, nomor gedung, kelurahan...',
        'save_btn' => 'Daftarkan Akun',
        'cancel_btn' => 'Batal',
    ],

    // Section 5: Card Form Layout
    'card_form' => [
        'title' => 'Integrasi Form di Dalam Card',
        'desc' => 'Gabungkan `<vibe:card>` dan `<vibe:form>` untuk menyusun halaman pengaturan atau formulir input yang rapi dan terstruktur.',
        'preview_title' => 'Pengaturan Profil Akun',
        'card_title' => 'Informasi Profil Akun',
        'card_desc' => 'Perbarui data pribadi Anda dan preferensi akun yang digunakan di platform.',
        'username' => 'Nama Pengguna (Username)',
        'bio' => 'Bio Singkat',
        'bio_placeholder' => 'Ceritakan sedikit tentang keahlian atau pekerjaan Anda...',
        'save_changes' => 'Simpan Perubahan',
        'cancel_btn' => 'Batal',
    ],

    // Section 5b: All Vibe Components in Form
    'all_components' => [
        'title' => 'Seluruh Komponen Vibe dalam Form (Uji Payload Server)',
        'desc' => 'Seluruh komponen input Blade Vibe UI langsung terserialisasi menuju `FormController::store` di dalam `<vibe:form>`—mencakup input khusus (`vibe:input.otp`, `currency`, `phone`, `multiple`), `vibe:select` & `vibe:select.remote`, kontrol pilihan, `vibe:range`, `vibe:date-time`, `vibe:input.file`, `vibe:filepond`, `vibe:editor`, dan `vibe:dynamic-form`. Klik Submit pada tiap formulir untuk membuka modal data yang diterima server.',
        'inputs_preview' => '1. Input Khusus & Textarea (Input, OTP, Currency, Phone, Multiple, Prompt)',
        'selection_preview' => '2. Select, Select Remote, Pilihan, Range & DateTime',
        'rich_media_preview' => '3. Unggah Berkas (Input File, Filepond), Editor & Dynamic Form',
        'reset_btn' => 'Reset',
        'submit_btn' => 'Kirim & Lihat Data Server',
    ],

    // Section 6: Modal & Sheet Awareness
    'modal_sheet' => [
        'title' => 'Integrasi dengan Modal & Sheet',
        'desc' => 'Komponen `<vibe:form>` mendengarkan event `open-modal` dan `open-sheet` secara otomatis sehingga draf formulir terisi kembali saat dialog atau drawer geser dibuka.',
        'preview_title' => 'Pratinjau Kirim Form dari Modal & Sheet',
        'open_modal_btn' => 'Buka Form Modal',
        'open_sheet_btn' => 'Buka Form Sheet',
        'modal_title' => 'Buat Workspace (Form Modal)',
        'modal_submit_btn' => 'Simpan & Lihat Data Server',
        'sheet_title' => 'Catatan Cepat (Form Sheet)',
        'sheet_submit_btn' => 'Kirim & Lihat Data Server',
        'card_title' => 'Dukungan Otomatis Window Events',
        'card_subtitle' => 'Kompatibel dengan reset Livewire dan dialog modal dinamis.',
        'card_desc' => 'Saat `<vibe:form>` disematkan di dalam `<vibe:modal>` atau `<vibe:sheet>`, event browser `open-modal` dan `open-sheet` otomatis memulihkan nilai draf meski komponen Livewire merender ulang.',
    ],

    // Section 7: Notifications
    'notifications' => [
        'title' => 'Notifikasi Error Otomatis (:status="true")',
        'desc' => 'Aktifkan `:status="true"` (atau `status="toast"`) agar `<vibe:form>` otomatis menampilkan toast error saat request gagal, atau setel `status="alert"` untuk pop-up Alert. Atur notifikasi sukses melalui `onSuccess`.',
        'toast_preview' => 'status="toast" — Error Toast (default)',
        'alert_preview' => 'status="alert" — Error Alert Pop-up',
        'error_parsing_title' => 'Error Parsing Otomatis',
        'error_parsing_desc' => 'Saat request gagal, status HTTP dari server dipetakan otomatis ke pesan yang jelas.',
        'columns' => [
            'status' => 'HTTP Status',
            'title' => 'Judul Notifikasi',
            'message' => 'Pesan',
        ],
        'rows' => [
            ['422 Unprocessable Entity', 'Gagal Validasi', 'Menampilkan ringkasan pesan error validasi per-field dari Laravel.'],
            ['405 Method Not Allowed', '405 Method Not Allowed', 'Metode HTTP tidak didukung. Periksa method form atau route.'],
            ['419 Page Expired', '419 Sesi Kedaluwarsa', 'Token CSRF kedaluwarsa. Silakan refresh halaman.'],
            ['401 Unauthorized', '401 Tidak Terautentikasi', 'Sesi login Anda telah berakhir.'],
            ['403 Forbidden', '403 Akses Ditolak', 'Anda tidak memiliki izin untuk aksi ini.'],
            ['404 Not Found', '404 Endpoint Tidak Ditemukan', 'Endpoint yang dituju tidak ditemukan di server.'],
            ['423 Locked', '423 Konfirmasi Kata Sandi Diperlukan', 'Memunculkan modal verifikasi kata sandi in-place lalu replay submit.'],
            ['429 Too Many Requests', '429 Terlalu Banyak Permintaan', 'Terlalu banyak permintaan. Harap tunggu beberapa saat.'],
            ['500 Server Error', '500 Terjadi Kesalahan Server', 'Error dari server (`data.message`) atau pesan generik.'],
            ['Network Failure', 'Kesalahan Jaringan', 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.'],
        ],
    ],

    // Section 8: Post-Submit Actions
    'post_submit' => [
        'title' => 'Aksi Pasca-Submit (onSuccess, delay, redirect-to)',
        'desc' => 'Gunakan `onSuccess` untuk menjalankan ekspresi JavaScript setelah submit sukses dengan variabel scope `$el`, `$vibe`, `data`, dan `response`.',
        'preview_sheet' => 'onSuccess: Toast + Tutup Sheet setelah submit',
        'preview_reset' => 'onSuccess: Reset Form Otomatis via $el.reset()',
        'reset_hint' => 'Ketik nama dan pesan, lalu submit untuk melihat formulir mengosongkan input otomatis lewat `$el.reset()`.',
        'sheet_btn' => 'Buka Sheet Form',
        'sheet_title' => 'Form di dalam Sheet',
        'sheet_save' => 'Simpan',
        'columns' => [
            'prop' => 'Atribut',
            'example' => 'Contoh Nilai',
            'desc' => 'Keterangan',
        ],
        'rows' => [
            ['onSuccess', "\$el.reset(); \$vibe.toast.success('Data terkirim!')", 'Mengosongkan seluruh input form via `$el.reset()` dan menampilkan toast sukses.'],
            ['onSuccess', "\$vibe.sheet('demo-form-sheet').close(); \$vibe.toast.success('Disimpan!')", 'Menutup drawer sheet lalu menampilkan toast sukses setelah submit.'],
            ['onSuccess', "\$vibe.modal('demo-form-modal').close(); \$vibe.toast.success('Disimpan!')", 'Menutup modal lalu menampilkan toast sukses setelah submit.'],
            ['delay', '500', 'Jeda (ms) sebelum `onSuccess` atau `redirectTo` dieksekusi.'],
            ['redirectTo', '/users', 'URL tujuan setelah submit sukses (atau dari `data.redirect` respons server).'],
        ],
        'scope_title' => 'Variabel Scope Callback (onSuccess & onError)',
        'scope_desc' => 'Variabel yang otomatis disuntikkan ke dalam scope eksekusi handler `onSuccess` dan `onError`:',
        'scope_columns' => [
            'variable' => 'Variabel',
            'type' => 'Tipe Data',
            'desc' => 'Fungsi & Keterangan',
        ],
        'scope_rows' => [
            ['$el', 'HTMLFormElement', 'Referensi langsung ke elemen `<form>` DOM (`$el.reset()`, `$el.querySelector(...)`).'],
            ['$vibe', 'Object', 'Akses instan helper UI global seperti `$vibe.toast`, `$vibe.alert`, `$vibe.sheet()`, dan `$vibe.modal()`.'],
            ['data', 'Object | string', 'Payload JSON yang diparsing dari server (`data.message`, `data.redirect`, dll.).'],
            ['response', 'Response', 'Objek Response standar Fetch API (`response.status`, `response.ok`, `response.headers`).'],
        ],
    ],

    // Section 9: Confirm Submit
    'confirm_submit' => [
        'title' => 'Konfirmasi Submit (submit())',
        'desc' => 'Tampilkan konfirmasi sebelum form dikirim menggunakan `$vibe.alert.confirm(message, callback, title?)` bersama method `submit()` dari scope form (`() => submit()`, tanpa `this`).',
        'preview_confirm' => 'Konfirmasi via $vibe.alert.confirm + submit()',
        'preview_custom' => 'Konfirmasi dengan Judul Kustom',
        'btn_confirm' => 'Simpan dengan Konfirmasi',
        'btn_delete' => 'Hapus Data',
        'confirm_message' => 'Apakah Anda yakin ingin menyimpan data ini?',
        'delete_confirm_message' => 'Tindakan ini tidak dapat dibatalkan. Yakin ingin menghapus?',
        'delete_confirm_title' => 'Konfirmasi Penghapusan',
        'columns' => [
            'api' => 'API',
            'signature' => 'Signature',
            'desc' => 'Keterangan',
        ],
        'rows' => [
            ['submit()', 'submit()', 'Method AJAX built-in di dalam scope `<vibe:form>` (`() => submit()`).'],
            ['$vibe.alert.confirm()', 'confirm(message, onConfirm, title?)', 'Menampilkan Alert konfirmasi; menjalankan `onConfirm` jika dikonfirmasi.'],
            ['$vibe.alert.confirm()', 'confirm({ message, title, ... })', 'Bentuk objek yang mendukung opsi ikon, gaya, dan blur Alert lengkap.'],
        ],
    ],

    // Section 10: Password Confirm
    'password_confirm' => [
        'title' => 'Konfirmasi Kata Sandi In-Place (Sudo Mode / HTTP 423)',
        'desc' => 'Saat route mengembalikan `HTTP 423` (Locked) dari middleware `confirm` Laravel, `<vibe:form>` menampilkan modal verifikasi kata sandi/passkey di tempat lalu otomatis mengirim ulang submit tertunda.',
        'preview_title' => 'Auto-Replay Submit dengan Konfirmasi Kata Sandi In-Place',
        'btn_submit' => 'Simpan Data Terlindungi',
        'card_title' => 'Area Berisiko Tinggi / Terlindungi',
        'card_desc' => 'Jika sesi konfirmasi kedaluwarsa, modal verifikasi kata sandi otomatis muncul tanpa menghilangkan isian form.',
        'features_title' => 'Keunggulan Konfirmasi In-Place',
        'features' => [
            [
                'title' => 'Tidak Pernah Kehilangan Input',
                'desc' => 'Pengguna tidak dialihkan ke halaman lain sehingga semua data input tetap aman.',
            ],
            [
                'title' => 'Otomatis Melanjutkan Submit',
                'desc' => 'Setelah verifikasi berhasil, permintaan AJAX POST/PUT otomatis dikirim ulang.',
            ],
            [
                'title' => 'Nol Konfigurasi',
                'desc' => 'Aktif otomatis pada seluruh form AJAX; matikan dengan `:confirm-password="false"`.',
            ],
        ],
    ],

    // Section 11: Props Reference
    'props' => [
        'title' => 'Referensi API',
        'desc' => 'Spesifikasi lengkap prop, perbandingan penyimpanan, dan mekanisme otomatis pada komponen `<vibe:form>`.',
        'form_title' => 'Prop <vibe:form>',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Tipe',
            'default' => 'Default',
            'desc' => 'Deskripsi',
        ],
    ],

    'features' => [
        'title' => 'Mekanisme & Fitur Otomatis',
        'columns' => [
            'feature' => 'Fitur / Event',
            'desc' => 'Mekanisme Kerja',
        ],
    ],

    'ajax_alert' => [
        'success_title' => 'Pengujian Form (AJAX / Fetch) Berhasil Diposting ke FormController!',
        'time_prefix' => 'Waktu:',
        'fields_suffix' => 'fields diterima via JSON (tanpa refresh)',
        'view_payload_btn' => 'Lihat Payload JSON',
    ],

    'props_items' => [
        'id' => 'ID unik formulir. Wajib diisi sebagai kunci pembeda saat `saveToStorage` aktif.',
        'ajax' => 'Aktifkan pengiriman AJAX/fetch. Jika `false`, melakukan submit browser penuh dengan reload.',
        'saveToStorage' => 'Simpan draf isian formulir ke browser storage secara otomatis (`butuh id`).',
        'storageType' => 'Jenis penyimpanan browser (`session` terhapus saat tab ditutup; `local` bertahan antar sesi).',
        'expireHours' => 'Masa berlaku draf dalam hitungan jam sebelum otomatis dibersihkan.',
        'status' => 'Gaya notifikasi error otomatis setelah submit gagal (`toast`, `alert`, `true`, atau `false`).',
        'delay' => 'Jeda (milidetik) sebelum `onSuccess` atau `redirectTo` dijalankan (`null` jeda otomatis `1000ms` bila aktif).',
        'redirectTo' => 'URL tujuan redirect setelah submit sukses (menggantikan perilaku reload bawaan).',
        'onSuccess' => 'Ekspresi JavaScript yang dieksekusi setelah submit sukses (`$el`, `$vibe`, `data`, `response`).',
        'onError' => 'Ekspresi JavaScript yang dieksekusi saat submit gagal (`$el`, `$vibe`, `data`, `response`).',
        'confirmPassword' => 'Tangkap respons `HTTP 423` dengan modal verifikasi in-place dan kirim ulang submit secara otomatis.',
        'confirmPasswordUrl' => 'Endpoint POST verifikasi kata sandi kustom menimpa rute default `password.confirm.post`.',
        'headers' => 'Header HTTP tambahan yang digabung ke dalam request `fetch` AJAX.',
        'params' => 'Parameter kueri tambahan yang ditempelkan pada URL pengiriman.',
        'credentials' => 'Kebijakan kredensial `fetch` (`same-origin`, `include`, atau `omit`).',
        'beforeRequest' => 'Hook callback JavaScript yang dipanggil sebelum pengiriman request dimulai.',
        'request' => 'Array opsi `RequestInit` tambahan untuk konfigurasi `fetch`.',
        'autoSubmit' => 'Kontrol pengiriman otomatis saat field di dalam berubah (`auto`, `true`, atau `false`).',
        'locale' => 'Kode bahasa eksplisit menimpa locale aplikasi aktif untuk teks umpan balik form.',
    ],

    'storage_comparison' => [
        'title' => 'Perbandingan sessionStorage vs localStorage',
        'columns' => [
            'mechanism' => 'Mekanisme',
            'location' => 'Lokasi',
            'lifetime' => 'Masa Hidup Data',
            'best_for' => 'Kasus Penggunaan Terbaik',
        ],
        'session_location' => 'Browser (`sessionStorage`)',
        'session_lifetime' => 'Selama tab browser aktif (terhapus saat tab ditutup)',
        'session_best_for' => 'Formulir checkout, transaksi pembayaran, form wizard, data sensitif.',
        'local_location' => 'Browser (`localStorage`)',
        'local_lifetime' => 'Tetap ada meski browser ditutup (hingga `expireHours`)',
        'local_best_for' => 'Draf artikel panjang, formulir profil besar, dokumen kerja berulang (hindari kredensial).',
    ],

    'features_items' => [
        'debounce' => 'Menunda penulisan draf sebesar `500ms` setelah ketikan agar performa input tetap ringan.',
        'clear' => 'Menghapus draf form dari storage secara otomatis saat formulir berhasil dikirim.',
        'modal_sheet' => 'Memulihkan draf form secara otomatis ketika modal atau slide-out sheet induk dibuka.',
        'sanitize' => 'Menyaring file biner, token CSRF (`_token`), dan state internal Livewire agar tidak tersimpan ke storage.',
    ],
];
