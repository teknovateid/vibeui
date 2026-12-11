<?php

return [
    'form' => [
        'title' => 'Form',
        'description' => 'Wadah `<VibeForm>` React yang terintegrasi penuh dengan `@inertiajs/react` `useForm()`, penyimpanan draf otomatis `sessionStorage`/`localStorage` (`saveToStorage` & `useVibeFormDraft()`), mode `ajax` dengan pemetaan galat 422 otomatis, umpan balik toast/alert (`status`), dialog konfirmasi (`confirmSubmit`), serta helper `<FormSection>`, `<FormActions>`, dan `useFieldError()`.',
        'usage' => [
            'desc' => 'Bungkus input Vibe UI di dalam `<VibeForm>` bersama `errors`, `processing`, dan `onSubmit` (atau aktifkan `ajax` + `action`). Input turunan otomatis membaca pesan galat lewat konteks `useFieldError()`.',
        ],
        'sections' => [
            'session_storage' => [
                'title' => 'Pemulihan Draf Sementara (`storageType="session"`)',
                'desc' => 'Aktifkan `saveToStorage` bersama `id` dan `storageType="session"` untuk menyimpan isian di `sessionStorage` sehingga penyegaran tab tidak menghilangkan ketikan dan bersih otomatis saat terkirim.',
            ],
            'local_storage' => [
                'title' => 'Draf Lokal Persisten & Hook `useVibeFormDraft()`',
                'desc' => 'Atur `storageType="local"` dan `expireHours={48}` pada `<VibeForm>`, atau pakai hook `useVibeFormDraft()` secara langsung bersama state terkontrol React lengkap dengan masa berlaku otomatis.',
                'security_title' => 'Pengecualian Field Sensitif',
                'security_body' => 'Input kata sandi, unggahan berkas, dan input tersembunyi otomatis dilewati dari penyimpanan lokal serta dihapus segera saat submit sukses atau memanggil `clearDraft()`.',
            ],
            'sections_context' => [
                'title' => 'Tata Letak 2-Kolom `<FormSection>`, `<FormActions>` & Konteks Validasi',
                'desc' => 'Susun form desktop dua kolom menggunakan `<FormSection>` dan baca pesan validasi skalar atau array dari server tanpa perlu meneruskan prop `error` secara manual.',
                'rust_title' => 'Format Respon Galat 422 Backend (Axum / Laravel)',
            ],
            'card_modal' => [
                'title' => 'Formulir di Dalam `<Modal>` & Laci `<Sheet>`',
                'desc' => 'Letakkan `<VibeForm>` langsung di dalam dialog `<Modal>` Top-Layer atau laci geser `<Sheet>` dengan perataan footer dan penutupan dialog yang rapi.',
            ],
            'notifications_confirm' => [
                'title' => 'Notifikasi Status (`status`) & Konfirmasi Sebelum Kirim (`confirmSubmit`)',
                'desc' => 'Tampilkan toast atau modal konfirmasi otomatis setelah selesai (`status="toast"` / `status="alert"`) dan lindungi aksi penting memakai dialog `confirmSubmit`.',
            ],
        ],
        'props' => [
            'id' => 'ID DOM unik yang wajib ada saat mengaktifkan penyimpanan draf `saveToStorage`.',
            'errors' => 'Kamus pesan validasi (string tunggal maupun `string[]`, termasuk format indeks `items[0][name]`).',
            'processing' => 'Menandai `<form aria-busy="true">`, mencegah klik ganda, dan menyalurkan status ke `useFormStatus()`.',
            'isDirty' => 'Penanda manual status perubahan belum tersimpan bila dipadukan dengan `preventUnsaved`.',
            'preventUnsaved' => 'Mengaktifkan peringatan browser `beforeunload` saat pengguna meninggalkan form yang diubah.',
            'autoSubmit' => 'Mengizinkan pengiriman bawaan form (`true` default; tombol Enter saat komposisi IME aman tidak ikut mengirim).',
            'saveToStorage' => 'Menyimpan nilai input non-sensitif otomatis ke Web Storage di bawah kunci `vibe-form:<id>`.',
            'storageType' => 'Target penyimpanan Web Storage pemulihan draf (`session` atau `local`).',
            'expireHours' => 'Batas jam kedaluwarsa sebelum draf tersimpan otomatis dibersihkan.',
            'ajax' => 'Mengambil alih submit dengan `fetch()` otomatis termasuk header CSRF dan pemetaan pesan validasi 422.',
            'headers' => 'Header HTTP tambahan untuk panggilan `fetch` mode `ajax`.',
            'params' => 'Parameter kunci/nilai tambahan yang disisipkan ke `FormData` sebelum dikirim.',
            'credentials' => 'Mode kredensial Fetch (`same-origin`, `include`, `omit`).',
            'beforeRequest' => 'Callback sebelum `fetch` dijalankan; kembalikan `false` untuk membatalkan atau ubah `RequestInit`.',
            'requestInit' => 'Opsi `RequestInit` lanjutan yang diteruskan ke `fetch()`.',
            'status' => 'Gaya umpan balik otomatis selesai kirim (`toast`, `alert`, boolean, atau `false`).',
            'statusMessages' => 'Kustomisasi pesan teks untuk status `success`, `error`, dan `validationError`.',
            'confirmSubmit' => 'Memunculkan konfirmasi `AlertProvider` (atau fallback `window.confirm`) sebelum formulir dikirim.',
            'delay' => 'Jeda waktu milidetik opsional sebelum menjalankan pengalihan `redirectTo`.',
            'redirectTo' => 'URL tujuan pengalihan otomatis setelah submit berhasil.',
            'clearErrors' => 'Callback pembersih galat validasi sebelumnya.',
            'onSuccess' => 'Callback membawa data respon dan objek `Response` setelah status HTTP 2xx.',
            'onError' => 'Callback membawa informasi galat ketika permintaan `ajax` gagal.',
            'onSubmit' => 'Handler submit kustom setelah validasi gerbang konfirmasi dan kunci ganda lolos.',
            'className' => 'Class utilitas Tailwind tambahan pada `<form>`.',
        ],
        'propGroups' => [
            'layout' => [
                'title' => 'Primitif Tata Letak & Label Form',
                'desc' => 'Komponen tata letak dan pembantu teks aksesibilitas yang digunakan bersama di seluruh input Vibe UI.',
                'headers' => ['Ekspor', 'Prop / Tanda Tangan', 'Kegunaan'],
                'items' => [
                    'FormSection' => 'Kelompok dua kolom responsif memasangkan judul deskripsi di kiri dengan input kontrol di kanan.',
                    'FormActions' => 'Baris aksi fleksibel rata kanan untuk tombol Batal, Reset, dan Simpan.',
                    'FieldLabel' => 'Elemen `<label>` aksesibel lengkap dengan tanda wajib merah `*` dan subjudul.',
                    'FieldMessage' => 'Menampilkan pesan galat validasi maupun catatan info sekunder tertaut lewat ID.',
                    'buildDescribedBy' => 'Menyusun string `aria-describedby` yang bersih ketika deskripsi, info, atau galat tersedia.',
                ],
            ],
            'hooks' => [
                'title' => 'Hook Draf & Konteks (`useVibeFormDraft`, `useFieldError`, `normalizeInertiaError`)',
                'desc' => 'Hook dan utilitas validasi yang dapat diakses di mana saja di dalam `<VibeForm>`.',
                'headers' => ['Helper / Hook', 'Tanda Tangan', 'Kegunaan'],
                'items' => [
                    'useVibeFormDraft' => 'Hook draf berdebounce mengembalikan `{ clearDraft }` untuk state form React terkontrol.',
                    'useFormErrors' => 'Membaca kamus galat gabungan Inertia + AJAX dari `<VibeForm>` terdekat.',
                    'useFormStatus' => 'Membaca status langsung `{ processing, dirty }` untuk mematikan atau menampilkan spinner tombol kirim.',
                    'useFieldError' => 'Mengambil string galat ternormalisasi bagi nama input bersarang atau tanda kurung siku.',
                    'normalizeInertiaError' => 'Menormalisasi `string | string[] | undefined` dan notasi kurung `items[0][url]` dengan aman.',
                ],
            ],
        ],
    ],
];
