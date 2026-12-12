<?php

return [
    'badge' => 'Jadwal & Agenda',
    'group' => 'Data, Overlays & Feedback',
    'title' => 'Kalender',
    'description' => 'Komponen kalender jadwal & agenda lengkap (`<vibe:calendar>`) dengan tampilan Bulan, Minggu, Hari, dan Agenda, kalkulasi tanggal murni bebas pergeseran zona waktu, tata letak jam tumpang-tindih otomatis, filter kategori, navigasi keyboard kisi, serta modal detail bawaan.',

    'hero_preview' => [
        'title' => 'Kalender Jadwal Interaktif (Bulan / Minggu / Hari / Agenda)',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan berkas view Blade Calendar, mesin `calendar.js`, serta terjemahan EN/ID langsung lewat Artisan CLI Vibe UI.',
        'cli_title' => 'Artisan CLI',
    ],

    'usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Teruskan array `events` (`id`, `title`, `start` berformat `YYYY-MM-DD` atau `YYYY-MM-DDTHH:mm`, opsional `end`, `allDay`, `category`, `color`, `location`, `description`, `url`) dan `categories`. Secara default `<vibe:calendar>` membuka mode `month` dengan ke-4 tampilan aktif, awal pekan Senin (`firstDayOfWeek="1"`), gaya `card`, dan modal detail acara aktif.',
        'blade_title' => 'Kalender Jadwal Standar',
    ],

    'views' => [
        'title' => 'Beragam Tampilan (Bulan, Minggu, Hari & Agenda)',
        'desc' => 'Beralih mulus antara mode `month`, `week`, `day`, dan `agenda`, atau batasi tab yang tersedia melalui `views` serta `defaultView`.',
        'preview_month' => 'Mode Bulan & Multi-Tampilan',
        'preview_agenda' => 'Mode Daftar Agenda (`defaultView="agenda"`)',
    ],

    'filtering' => [
        'title' => 'Kategori, Warna Semantik & Pencarian Langsung',
        'desc' => 'Kelompokkan agenda berdasarkan `categories` semantik (`primary`, `info`, `success`, `warning`, `destructive`, `secondary`, `violet`), aktifkan chip filter kategori, serta pencarian real-time lewat `:searchable="true"`.',
        'preview_title' => 'Kalender dengan Pencarian & Filter Kategori',
    ],

    'timed' => [
        'title' => 'Agenda Berjam, Lajur Tumpang-Tindih & Multi-Hari',
        'desc' => 'Jadwal berjam pada mode Minggu dan Hari otomatis memecah pertemuan yang waktunya bertumpuk ke lajur berdampingan, sementara agenda multi-hari dan seharian menempel rapi di sel tanggal serta baris Seharian.',
        'preview_title' => 'Pertemuan Bertumpuk pada Mode Minggu (`defaultView="week"`)',
    ],

    'callbacks' => [
        'title' => 'Event Interaktif, Slot Header & Kontrol Modal Detail',
        'desc' => 'Tangkap event `vibe:calendar-event-click` (bisa dibatalkan via `$event.preventDefault()` untuk menonaktifkan modal bawaan), `vibe:calendar-date-click`, `vibe:calendar-view-change`, dan `vibe:calendar-navigate`, serta sisipkan tombol kustom pada slot `headerStart` / `headerEnd` / `empty`.',
        'preview_title' => 'Slot Kustom + Intercept Event Click & Notifikasi Toast',
    ],

    'variants' => [
        'title' => 'Varian & Preferensi Kisi',
        'desc' => 'Pilih `variant="card"` (default), `variant="bordered"`, atau `variant="minimal"`, serta atur `firstDayOfWeek="0"` (Minggu), `startHour`/`endHour`, `maxEventsPerDay`, `showOutsideDays`, dan `weekendTint`.',
        'preview_bordered' => 'Bordered & Mulai Hari Minggu (`variant="bordered"`, `firstDayOfWeek="0"`)',
        'preview_minimal' => 'Permukaan Minimal (`variant="minimal"`)',
    ],

    'props' => [
        'title' => 'Referensi API',
        'desc' => 'Spesifikasi lengkap seluruh prop, struktur data acara/kategori, slot bernama, dan event DOM pada `<vibe:calendar>`.',
        'main_title' => 'Props <vibe:calendar>',
        'slots_title' => 'Slot <vibe:calendar>',
        'events_title' => 'Event DOM & Payload',
        'items' => [
            'id' => 'ID DOM unik untuk mengisolasi state kalender serta `<dialog>` detail bawaan.',
            'events' => 'Daftar objek acara (`id`, `title`, `start` berformat `YYYY-MM-DD` atau `YYYY-MM-DDTHH:mm`, opsional `end`, `allDay`, `category`, `color`, `location`, `description`, `url`).',
            'categories' => 'Daftar konfigurasi kategori (`key`, `label`, opsional `color` semantik).',
            'defaultView' => 'Mode tampilan awal saat komponen dimuat (`\'month\' | \'week\' | \'day\' | \'agenda\'`).',
            'views' => 'Daftar dan urutan tombol tab tampilan yang tersedia di bilah atas.',
            'date' => 'Tanggal patokan awal (`YYYY-MM-DD`). Otomatis memakai hari ini bila dikosongkan.',
            'firstDayOfWeek' => 'Indeks hari awal pekan (`0` = Minggu, `1` = Senin, ..., `6` = Sabtu).',
            'startHour' => 'Jam awal yang digambar pada kisi waktu Minggu/Hari (`0`–`22`).',
            'endHour' => 'Batas jam akhir pada kisi waktu Minggu/Hari (`1`–`24`).',
            'hourHeight' => 'Tinggi piksel setiap baris satu jam pada kisi waktu Minggu/Hari.',
            'maxEventsPerDay' => 'Batas jumlah chip acara per sel tanggal pada mode Bulan sebelum menampilkan `+N lainnya`.',
            'showTodayButton' => 'Menampilkan atau menyembunyikan tombol lompat cepat `Hari Ini`.',
            'showViewSwitcher' => 'Menampilkan atau menyembunyikan grup tombol pemilih tampilan.',
            'showCategoryFilter' => 'Menampilkan chip filter kategori interaktif di bawah header bila `categories` tersedia.',
            'searchable' => 'Menampilkan kolom pencarian langsung yang menyaring judul, lokasi, deskripsi, dan kategori.',
            'showOutsideDays' => 'Menjaga tanggal bulan sebelum/sesudahnya tetap terlihat jelas pada sel tepi mode Bulan.',
            'weekendTint' => 'Memberi arsiran latar lembut untuk kolom hari Sabtu dan Minggu.',
            'detailModal' => 'Membuka `<dialog>` Top-Layer detail acara otomatis saat chip/blok diklik.',
            'contextMenu' => 'Mengaktifkan menu konteks klik kanan & keyboard (`Shift+F10` / `ContextMenu`) bawaan untuk menambah, mengubah, atau menghapus acara.',
            'locale' => 'Override bahasa terjemahan komponen (`\'en\'` atau `\'id\'`). Default mengikuti `app()->getLocale()`.',
            'emptyTitle' => 'Judul keadaan kosong khusus pada mode Agenda bila tidak ada acara cocok.',
            'emptyDescription' => 'Deskripsi keadaan kosong khusus pada mode Agenda.',
            'variant' => 'Gaya bingkai kontainer luar (`\'card\' | \'bordered\' | \'minimal\'`).',
        ],
        'slots' => [
            'headerStart' => 'Kontrol kustom di sisi kiri header tepat sebelah judul periode.',
            'headerEnd' => 'Kontrol kustom di sisi kanan header tepat sebelah kolom cari dan pemilih tampilan.',
            'empty' => 'Mengganti blok `<vibe:empty>` bawaan saat tampilan Agenda tidak memiliki agenda.',
        ],
        'dom_events' => [
            'event_click' => 'Dipancarkan saat mengklik chip/blok acara (`{ event, date, view }`). Panggil `$event.preventDefault()` untuk menahan modal detail bawaan.',
            'date_click' => 'Dipancarkan saat mengklik tanggal mode Bulan, header hari, atau slot jam (`{ date, time, view, events }`).',
            'view_change' => 'Dipancarkan setelah berpindah mode tampilan (`{ view, currentDate, start, end }`).',
            'navigate' => 'Dipancarkan saat menekan `Sebelumnya`, `Berikutnya`, `Hari Ini`, atau navigasi keyboard lintas bulan (`{ currentDate, view, start, end }`).',
            'event_create' => 'Dipancarkan saat membuat acara baru lewat modal menu konteks (`{ event, date, events }`). Panggil `$event.preventDefault()` bila ingin menangani penyimpanan secara kustom.',
            'event_update' => 'Dipancarkan saat menyimpan perubahan acara (`{ event, previousEvent, events }`). Panggil `$event.preventDefault()` bila ingin menangani penyimpanan secara kustom.',
            'event_delete' => 'Dipancarkan saat menghapus acara lewat menu konteks atau modal (`{ event, events }`). Panggil `$event.preventDefault()` untuk menahan penghapusan.',
        ],
    ],
];
