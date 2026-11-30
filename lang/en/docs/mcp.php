<?php

return [
    'badge' => 'MCP Server',
    'subtitle' => 'Get Started / AI Integration',
    'title' => 'AI & Model Context Protocol (MCP)',
    'description' => 'Connect Antigravity, Cursor, Claude Code, Claude Desktop, and Windsurf directly to your Laravel project via Vibe UI MCP so your AI assistant inspects real <vibe:*> components, @props, layouts, CSS theme tokens, CLI generators, and coding rules instead of guessing.',

    'hero_actions' => [
        'quick_setup' => 'Connect AI Client',
        'tools' => 'Tools & Resources',
        'prompts' => 'Example Prompts',
    ],

    'sections' => [
        'setup' => [
            'title' => '1. Connect an AI Client in Seconds',
            'desc' => 'Vibe UI includes a zero-dependency stdio MCP server (<code>php artisan vibe:mcp</code>) and a generator command (<code>php artisan vibe:mcp:install</code>) to configure workspace files or print ready-to-paste client JSON.',
            'cli_callout_title' => 'Automatic CLI Helper',
            'cli_callout_desc' => 'Run <code>php artisan vibe:mcp:install --client=claude-code</code> or <code>--client=cursor</code> to write project configs automatically, or pass <code>--print</code> to copy snippets for GUI clients like Antigravity, Claude Desktop, and Windsurf without touching workspace files.',
            'tabs' => [
                'antigravity' => 'Antigravity',
                'cursor' => 'Cursor',
                'claude_code' => 'Claude Code',
                'claude_desktop' => 'Claude Desktop',
                'windsurf' => 'Windsurf',
            ],
            'clients' => [
                'antigravity' => [
                    'path' => 'Antigravity MCP Settings / ~/.gemini/antigravity/mcp_config.json',
                    'note' => 'Generate the exact snippet for your local PHP binary and project path using <code>php artisan vibe:mcp:install --client=antigravity --print</code>, then add it under MCP Servers.',
                ],
                'cursor' => [
                    'path' => '.cursor/mcp.json (project workspace)',
                    'note' => 'Run <code>php artisan vibe:mcp:install --client=cursor</code> to create or merge <code>.cursor/mcp.json</code> cleanly inside your Laravel project.',
                ],
                'claude_code' => [
                    'path' => '.mcp.json (project root)',
                    'note' => 'Run <code>php artisan vibe:mcp:install --client=claude-code</code> to create or update <code>.mcp.json</code> in the repository root for shared team use.',
                ],
                'claude_desktop' => [
                    'path' => 'claude_desktop_config.json',
                    'note' => 'Run <code>php artisan vibe:mcp:install --client=claude-desktop --print</code> and paste the <code>vibe-ui</code> server entry into your Claude Desktop config (use absolute PHP &amp; <code>artisan</code> paths because GUI apps start outside your repo).',
                ],
                'windsurf' => [
                    'path' => '~/.codeium/windsurf/mcp_config.json',
                    'note' => 'Run <code>php artisan vibe:mcp:install --client=windsurf --print</code> and merge the printed server entry into Windsurf MCP settings.',
                ],
            ],
        ],

        'capabilities' => [
            'title' => '2. What AI Discovers via MCP',
            'desc' => 'Rather than relying on static prompts alone, the MCP server introspects both package defaults and your published overrides under <code>resources/views/vibe/</code> and <code>resources/views/components/**/layouts/</code> in real time.',
            'tools_title' => 'MCP Tools (Read-Only Introspection & Validation)',
            'tools_headers' => ['Tool', 'Arguments', 'Default', 'Purpose'],
            'tools' => [
                ['list_components', 'category?, search?, published_only?', 'none', 'Lists all <code>&lt;vibe:*&gt;</code> tags, subcomponents, categories, prop counts, and local override flags.'],
                ['get_component', 'name, include_source?', 'include_source: true', 'Returns full <code>@props</code> schema (defaults &amp; inline option comments), slots, paired JS/CSS assets, caveats, example, and Blade source.'],
                ['search_vibe', 'query, scope?', 'scope: all', 'Searches components, prop names, layouts, CSS variables, Artisan CLI commands, and JS helpers.'],
                ['get_layouts', 'include_source?', 'include_source: false', 'Inspects built-in panel/auth layouts plus custom layouts and per-layout assets in your project.'],
                ['get_theme_tokens', 'mode?', 'mode: both', 'Extracts Light & Dark CSS custom properties (<code>--primary</code>, <code>--sidebar</code>, etc.), <code>@theme inline</code> bindings, and storage mode.'],
                ['get_cli_and_rules', 'topic?', 'topic: all', 'Returns critical syntax rules, Artisan scaffolding flags, <code>$vibe</code> JS APIs, and Blade directives.'],
                ['inspect_project', '—', '—', 'Reports Vibe UI, Laravel & PHP versions, published assets/skills status, registered layouts, and safe <code>config/vibe.php</code> flags.'],
                ['validate_blade_snippet', 'blade', 'required', 'Statically validates Blade code against Vibe rules (flags <code>&lt;x-vibe::*&gt;</code>, forbidden <code>pill</code> prop, unknown tags/props, and <code>data-*</code> selectors).'],
            ],
            'resources_title' => 'MCP Resources & Prompts',
            'resources_headers' => ['URI / Prompt', 'Type', 'Description'],
            'resources' => [
                ['vibe://rules', 'text/markdown', 'Core Vibe UI coding rules and conventions (<code>SKILL.md</code>).'],
                ['vibe://components', 'text/markdown', 'Compact markdown matrix of Vibe UI components and key props.'],
                ['vibe://theming', 'text/markdown', 'CLI commands, Base HTML Layout Contract, middleware, and CSS token reference.'],
                ['vibe://tokens.json', 'application/json', 'Live parsed Light/Dark CSS variables and <code>@theme inline</code> map as JSON.'],
                ['vibe://project', 'application/json', 'Live project Vibe setup snapshot as JSON.'],
                ['vibe://component/{name}', 'Resource Template', 'Full schema and Blade source for any single component tag (e.g. <code>vibe://component/select.remote</code>).'],
                ['build-vibe-page', 'MCP Prompt', 'Guided workflow that inspects layouts and props before composing a Vibe UI Blade/Livewire page.'],
                ['scaffold-custom-layout', 'MCP Prompt', 'Guided workflow for isolated panel layouts using <code>php artisan vibe:layout</code> and scoped CSS tokens.'],
            ],
        ],

        'config_security' => [
            'title' => '3. Configuration, Security & Smoke Testing',
            'desc' => 'All MCP capabilities are strictly read-only, avoid code execution when parsing templates, and guard file reads inside Vibe UI directories.',
            'config_title' => 'Options in config/vibe.php',
            'safety_callout_title' => 'Read-Only & Secret-Safe Design',
            'safety_callout_desc' => 'The MCP server never executes shell commands, mutates files, reads <code>.env</code> secrets/credentials, or runs <code>eval()</code> on Blade files (it uses PHP <code>token_get_all()</code> with strict directory checks). You can disable component source sharing or the entire server via <code>.env</code>.',
            'verify_title' => 'Verify Stdio JSON-RPC Response Manually',
        ],

        'prompts_troubleshooting' => [
            'title' => '4. Example Prompts & Troubleshooting',
            'desc' => 'Once connected, your AI assistant automatically sees the <code>vibe-ui</code> MCP server and can inspect your project before editing.',
            'prompt_examples_title' => 'Practical Prompts to Try',
            'prompt_examples' => [
                'Inspect my project with Vibe UI MCP and build an invoice management modal using <vibe:modal>, <vibe:form>, and <vibe:select.remote>.',
                'Check get_layouts and get_theme_tokens, then scaffold an isolated billing panel with white cards and a blue primary accent.',
                'Validate my Blade snippet with validate_blade_snippet and fix any invalid props or deprecated tags.',
            ],
            'troubleshooting_title' => 'Common Troubleshooting',
            'troubleshooting_headers' => ['Symptom', 'Cause / Context', 'Resolution'],
            'troubleshooting' => [
                ['Client cannot find `php` or `artisan`', 'GUI apps (Antigravity, Claude Desktop) often do not inherit shell `$PATH` or workspace cwd.', 'Use absolute paths generated by <code>php artisan vibe:mcp:install --client=... --print</code> or pass <code>--cwd=/abs/path/to/app</code>.'],
                ['MCP parse error / malformed JSON', 'Extra console noise or `display_errors=On` printing before JSON-RPC.', 'Use <code>php artisan vibe:mcp</code> directly (suppresses STDOUT banners/display errors) and check PHP logs in <code>storage/logs/</code>.'],
                ['Docker / Laravel Sail setup', 'App runs inside a container rather than host PHP.', 'Set <code>"command": "./vendor/bin/sail"</code> with <code>"args": ["artisan", "vibe:mcp"]</code> inside your project MCP config.'],
            ],
        ],
    ],
];
