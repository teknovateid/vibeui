<?php

return [
    'badge' => 'MCP Server',
    'subtitle' => 'Mulai / Integrasi AI',
    'title' => 'AI & Model Context Protocol (MCP)',
    'description' => 'Hubungkan Antigravity, Cursor, Claude Code, Claude Desktop, dan Windsurf langsung ke proyek Laravel Anda via Vibe UI MCP agar AI membaca komponen <vibe:*>, @props, layout aktif, theme token CSS, perintah CLI, dan aturan kode secara real-time tanpa menebak.',

    'hero_actions' => [
        'quick_setup' => 'Hubungkan Client AI',
        'tools' => 'Tools & Resources',
        'prompts' => 'Contoh Prompt',
    ],

    'sections' => [
        'setup' => [
            'title' => '1. Hubungkan Client AI dalam Hitungan Detik',
            'desc' => 'Vibe UI sudah membawa server MCP stdio tanpa dependency tambahan (<code>php artisan vibe:mcp</code>) serta perintah bantu (<code>php artisan vibe:mcp:install</code>) untuk menulis konfigurasi workspace atau mencetak JSON siap tempel.',
            'cli_callout_title' => 'Helper CLI Otomatis',
            'cli_callout_desc' => 'Jalankan <code>php artisan vibe:mcp:install --client=claude-code</code> atau <code>--client=cursor</code> untuk menulis file konfigurasi proyek otomatis, atau tambahkan flag <code>--print</code> untuk menyalin snippet bagi client GUI seperti Antigravity, Claude Desktop, dan Windsurf.',
            'tabs' => [
                'antigravity' => 'Antigravity',
                'cursor' => 'Cursor',
                'claude_code' => 'Claude Code',
                'claude_desktop' => 'Claude Desktop',
                'windsurf' => 'Windsurf',
            ],
            'clients' => [
                'antigravity' => [
                    'path' => 'Pengaturan MCP Antigravity / ~/.gemini/antigravity/mcp_config.json',
                    'note' => 'Generate snippet JSON dengan path absolut binary PHP &amp; <code>artisan</code> lokal Anda via <code>php artisan vibe:mcp:install --client=antigravity --print</code>, lalu masukkan ke daftar MCP Servers.',
                ],
                'cursor' => [
                    'path' => '.cursor/mcp.json (workspace proyek)',
                    'note' => 'Jalankan <code>php artisan vibe:mcp:install --client=cursor</code> untuk membuat atau menggabungkan konfigurasi <code>.cursor/mcp.json</code> secara aman di proyek Laravel Anda.',
                ],
                'claude_code' => [
                    'path' => '.mcp.json (root proyek)',
                    'note' => 'Jalankan <code>php artisan vibe:mcp:install --client=claude-code</code> untuk membuat atau memperbarui file <code>.mcp.json</code> di root repositori agar siap dipakai satu tim.',
                ],
                'claude_desktop' => [
                    'path' => 'claude_desktop_config.json',
                    'note' => 'Jalankan <code>php artisan vibe:mcp:install --client=claude-desktop --print</code> lalu salin entri server <code>vibe-ui</code> ke konfigurasi Claude Desktop (memakai path absolut karena aplikasi GUI tidak selalu berjalan dari folder proyek).',
                ],
                'windsurf' => [
                    'path' => '~/.codeium/windsurf/mcp_config.json',
                    'note' => 'Jalankan <code>php artisan vibe:mcp:install --client=windsurf --print</code> dan tempel hasilnya ke pengaturan MCP Windsurf Anda.',
                ],
            ],
        ],

        'capabilities' => [
            'title' => '2. Apa yang Diketahui AI Melalui MCP',
            'desc' => 'Alih-alih mengandalkan prompt statis yang mudah usang, server MCP menginspeksi bawaan paket maupun file override milik proyek Anda di <code>resources/views/vibe/</code> dan <code>resources/views/components/**/layouts/</code> secara langsung.',
            'tools_title' => 'MCP Tools (Inspeksi Read-Only & Validasi)',
            'tools_headers' => ['Tool', 'Argumen', 'Default', 'Fungsi'],
            'tools' => [
                ['list_components', 'category?, search?, published_only?', 'none', 'Daftar seluruh tag <code>&lt;vibe:*&gt;</code>, subkomponen, kategori, jumlah prop, serta status publish override lokal.'],
                ['get_component', 'name, include_source?', 'include_source: true', 'Mengembalikan skema lengkap <code>@props</code> (default &amp; komentar opsi), slot, aset JS/CSS terkait, aturan khusus, contoh penggunaan, dan source Blade.'],
                ['search_vibe', 'query, scope?', 'scope: all', 'Pencarian cepat lintas komponen, nama prop, layout, variabel CSS, perintah CLI Artisan, dan helper JS.'],
                ['get_layouts', 'include_source?', 'include_source: false', 'Membaca daftar layout panel/auth bawaan serta custom layout dan aset per-layout yang ada di proyek Anda.'],
                ['get_theme_tokens', 'mode?', 'mode: both', 'Mengekstrak token CSS Light & Dark (<code>--primary</code>, <code>--sidebar</code>, dll.), mapping <code>@theme inline</code>, serta mode <code>ThemeService</code>.'],
                ['get_cli_and_rules', 'topic?', 'topic: all', 'Mengembalikan aturan wajib sintaks, daftar command generator <code>vibe:*</code>, API <code>$vibe</code> JS, dan direktif Blade.'],
                ['inspect_project', '—', '—', 'Melaporkan versi Vibe UI, Laravel & PHP, status aset/skills ter-publish, layout terdaftar, dan flag aman <code>config/vibe.php</code>.'],
                ['validate_blade_snippet', 'blade', 'required', 'Memvalidasi kode Blade secara statis (mendeteksi tag lama <code>&lt;x-vibe::*&gt;</code>, prop <code>pill</code> terlarang, tag/prop tak dikenal, dan selector <code>data-*</code>).'],
            ],
            'resources_title' => 'MCP Resources & Prompts',
            'resources_headers' => ['URI / Prompt', 'Tipe', 'Keterangan'],
            'resources' => [
                ['vibe://rules', 'text/markdown', 'Aturan inti penulisan kode Vibe UI (<code>SKILL.md</code>).'],
                ['vibe://components', 'text/markdown', 'Tabel ringkas seluruh komponen <code>&lt;vibe:*&gt;</code> dan prop kuncinya.'],
                ['vibe://theming', 'text/markdown', 'Referensi CLI, kontrak Base HTML Layout, middleware, dan token CSS.'],
                ['vibe://tokens.json', 'application/json', 'Token CSS Light/Dark dan binding <code>@theme inline</code> dalam format JSON live.'],
                ['vibe://project', 'application/json', 'Snapshot JSON status instalasi Vibe UI pada proyek host.'],
                ['vibe://component/{name}', 'Resource Template', 'Detail skema dan source Blade komponen tertentu (mis. <code>vibe://component/select.remote</code>).'],
                ['build-vibe-page', 'MCP Prompt', 'Alur kerja terarah agar AI memeriksa layout dan prop lebih dulu sebelum membuat halaman Blade/Livewire Vibe UI.'],
                ['scaffold-custom-layout', 'MCP Prompt', 'Alur pembuatan layout panel terisolasi berbasis <code>php artisan vibe:layout</code> dan scoped CSS token.'],
            ],
        ],

        'config_security' => [
            'title' => '3. Konfigurasi, Keamanan & Verifikasi Manual',
            'desc' => 'Seluruh operasi MCP berjalan read-only tanpa mengeksekusi kode Blade/shell dan menjaga batas akses direktori proyek.',
            'config_title' => 'Pengaturan di config/vibe.php',
            'safety_callout_title' => 'Aman, Read-Only & Bebas Kebocoran Secret',
            'safety_callout_desc' => 'Server MCP tidak mengeksekusi perintah shell, tidak mengubah file, tidak membaca isi <code>.env</code>/kredensial, dan tidak pernah menjalankan <code>eval()</code> saat membaca template Blade (memakai tokenizer PHP <code>token_get_all()</code> dengan validasi path ketat). Akses source template atau seluruh server MCP dapat dimatikan kapan saja lewat <code>.env</code>.',
            'verify_title' => 'Uji Respons JSON-RPC Stdio Secara Manual',
        ],

        'prompts_troubleshooting' => [
            'title' => '4. Contoh Prompt & Troubleshooting',
            'desc' => 'Setelah terhubung, AI assistant otomatis mengenali server <code>vibe-ui</code> dan dapat memeriksa komponen Anda sebelum menulis kode.',
            'prompt_examples_title' => 'Contoh Prompt yang Efektif',
            'prompt_examples' => [
                'Cek proyek saya lewat MCP Vibe UI lalu buatkan form modal transaksi memakai <vibe:modal>, <vibe:form>, dan <vibe:select.remote>.',
                'Periksa get_layouts dan get_theme_tokens, lalu buatkan panel billing terisolasi dengan latar putih dan warna primary biru.',
                'Validasi potongan kode Blade saya memakai validate_blade_snippet dan perbaiki jika ada prop atau tag yang melanggar aturan Vibe UI.',
            ],
            'troubleshooting_title' => 'Solusi Masalah Umum',
            'troubleshooting_headers' => ['Kendala', 'Penyebab / Konteks', 'Solusi'],
            'troubleshooting' => [
                ['Client tidak menemukan `php` atau `artisan`', 'Aplikasi GUI (Antigravity, Claude Desktop) sering tidak mewarisi `$PATH` shell atau folder proyek aktif.', 'Gunakan path absolut hasil <code>php artisan vibe:mcp:install --client=... --print</code> atau tambahkan <code>--cwd=/path/absolut/proyek</code>.'],
                ['Error JSON / parse error saat startup', 'Ada output PHP notice atau echo sebelum JSON-RPC pada `STDOUT`.', 'Pastikan memakai <code>php artisan vibe:mcp</code> standar (sudah mematikan output ANSI &amp; error stdout) dan cek log di <code>storage/logs/</code>.'],
                ['Proyek memakai Docker / Laravel Sail', 'PHP berjalan di dalam container, bukan langsung di host.', 'Gunakan <code>"command": "./vendor/bin/sail"</code> dan <code>"args": ["artisan", "vibe:mcp"]</code> pada konfigurasi MCP proyek Anda.'],
            ],
        ],
    ],
];
