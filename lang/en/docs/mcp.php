<?php

return [
    'badge' => 'MCP Server',
    'subtitle' => 'Get Started / AI Integration',
    'title' => 'AI & Model Context Protocol (MCP)',
    'seo_description' => 'Connect Antigravity, Cursor, Claude Code, Claude Desktop, and Windsurf directly to your Laravel project via Vibe UI MCP so your AI assistant inspects real components, props, layouts, CSS theme tokens, CLI generators, and coding rules.',
    'description' => 'Connect Antigravity, Cursor, Claude Code, Claude Desktop, and Windsurf directly to your Laravel project via Vibe UI MCP so your AI assistant inspects real `<vibe:*>` components, `@props`, layouts, CSS theme tokens, CLI generators, and coding rules instead of guessing.',

    'hero_actions' => [
        'quick_setup' => 'Connect AI Client',
        'tools' => 'Tools & Resources',
        'prompts' => 'Example Prompts',
    ],

    'sections' => [
        'setup' => [
            'title' => '1. Connect an AI Client in Seconds',
            'desc' => 'Vibe UI includes a zero-dependency stdio MCP server (`php artisan vibe:mcp`) and a generator command (`php artisan vibe:mcp:install`) to configure workspace files or print ready-to-paste client JSON.',
            'cli_callout_title' => 'Automatic CLI Helper',
            'cli_callout_desc' => 'Run `php artisan vibe:mcp:install --client=claude-code` or `--client=cursor` to write project configs automatically, or pass `--print` to copy snippets for GUI clients like Antigravity, Claude Desktop, and Windsurf without touching workspace files.',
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
                    'note' => 'Generate the exact snippet for your local PHP binary and project path using `php artisan vibe:mcp:install --client=antigravity --print`, then add it under MCP Servers.',
                ],
                'cursor' => [
                    'path' => '.cursor/mcp.json (project workspace)',
                    'note' => 'Run `php artisan vibe:mcp:install --client=cursor` to create or merge `.cursor/mcp.json` cleanly inside your Laravel project.',
                ],
                'claude_code' => [
                    'path' => '.mcp.json (project root)',
                    'note' => 'Run `php artisan vibe:mcp:install --client=claude-code` to create or update `.mcp.json` in the repository root for shared team use.',
                ],
                'claude_desktop' => [
                    'path' => 'claude_desktop_config.json',
                    'note' => 'Run `php artisan vibe:mcp:install --client=claude-desktop --print` and paste the `vibe-ui` server entry into your Claude Desktop config (use absolute PHP & `artisan` paths because GUI apps start outside your repo).',
                ],
                'windsurf' => [
                    'path' => '~/.codeium/windsurf/mcp_config.json',
                    'note' => 'Run `php artisan vibe:mcp:install --client=windsurf --print` and merge the printed server entry into Windsurf MCP settings.',
                ],
            ],
        ],

        'capabilities' => [
            'title' => '2. What AI Discovers via MCP',
            'desc' => 'Rather than relying on static prompts alone, the MCP server introspects both package defaults and your published overrides under `resources/views/vibe/` and `resources/views/components/**/layouts/` in real time.',
            'tools_title' => 'MCP Tools (Read-Only Introspection & Validation)',
            'tools_headers' => ['Tool', 'Arguments', 'Default', 'Purpose'],
            'tools' => [
                ['list_components', 'category? | search? | published_only?', '—', 'Lists all `<vibe:*>` tags, subcomponents, categories, prop counts, and local override flags.'],
                ['get_component', 'name, include_source?', 'include_source: true', 'Returns full `@props` schema (defaults & inline option comments), slots, paired JS/CSS assets, caveats, example, and Blade source.'],
                ['search_vibe', 'query, scope?', 'scope: all', 'Searches components, prop names, layouts, CSS variables, Artisan CLI commands, and JS helpers.'],
                ['get_layouts', 'include_source?', 'include_source: false', 'Inspects built-in panel/auth layouts plus custom layouts and per-layout assets in your project.'],
                ['get_theme_tokens', 'mode?', 'mode: both', 'Extracts Light & Dark CSS custom properties (`--primary`, `--sidebar`, etc.), `@theme inline` bindings, and storage mode.'],
                ['get_cli_and_rules', 'topic?', 'topic: all', 'Returns critical syntax rules, Artisan scaffolding flags, `$vibe` JS APIs, and Blade directives.'],
                ['inspect_project', '—', '—', 'Reports Vibe UI, Laravel & PHP versions, published assets/skills status, registered layouts, and safe `config/vibe.php` flags.'],
                ['validate_blade_snippet', 'blade', 'required', 'Statically validates Blade code against Vibe rules (flags `<x-vibe::*>`, forbidden `pill` prop, unknown tags/props, and `data-*` selectors).'],
            ],
            'resources_title' => 'MCP Resources & Prompts',
            'resources_headers' => ['URI / Prompt', 'Type', 'Description'],
            'resources' => [
                ['vibe://rules', 'text/markdown', 'Core Vibe UI coding rules and conventions (`SKILL.md`).'],
                ['vibe://components', 'text/markdown', 'Compact markdown matrix of Vibe UI components and key props.'],
                ['vibe://theming', 'text/markdown', 'CLI commands, Base HTML Layout Contract, middleware, and CSS token reference.'],
                ['vibe://tokens.json', 'application/json', 'Live parsed Light/Dark CSS variables and `@theme inline` map as JSON.'],
                ['vibe://project', 'application/json', 'Live project Vibe setup snapshot as JSON.'],
                ['vibe://component/{name}', 'Resource Template', 'Full schema and Blade source for any single component tag (e.g. `vibe://component/select.remote`).'],
                ['build-vibe-page', 'MCP Prompt', 'Guided workflow that inspects layouts and props before composing a Vibe UI Blade/Livewire page.'],
                ['scaffold-custom-layout', 'MCP Prompt', 'Guided workflow for isolated panel layouts using `php artisan vibe:layout` and scoped CSS tokens.'],
            ],
        ],

        'config_security' => [
            'title' => '3. Configuration, Security & Smoke Testing',
            'desc' => 'All MCP capabilities are strictly read-only, avoid code execution when parsing templates, and guard file reads inside Vibe UI directories.',
            'config_title' => 'Options in config/vibe.php',
            'safety_callout_title' => 'Read-Only & Secret-Safe Design',
            'safety_callout_desc' => 'The MCP server never executes shell commands, mutates files, reads `.env` secrets/credentials, or runs `eval()` on Blade files (it uses PHP `token_get_all()` with strict directory checks). You can disable component source sharing or the entire server via `.env`.',
            'verify_title' => 'Verify Stdio JSON-RPC Response Manually',
        ],

        'prompts_troubleshooting' => [
            'title' => '4. Example Prompts & Troubleshooting',
            'desc' => 'Once connected, your AI assistant automatically sees the `vibe-ui` MCP server and can inspect your project before editing.',
            'prompt_examples_title' => 'Practical Prompts to Try',
            'prompt_examples' => [
                'Inspect my project with Vibe UI MCP and build an invoice management modal using `<vibe:modal>`, `<vibe:form>`, and `<vibe:select.remote>`.',
                'Check `get_layouts` and `get_theme_tokens`, then scaffold an isolated billing panel with white cards and a blue primary accent.',
                'Validate my Blade snippet with `validate_blade_snippet` and fix any invalid props or deprecated tags.',
            ],
            'troubleshooting_title' => 'Common Troubleshooting',
            'troubleshooting_headers' => ['Symptom', 'Cause / Context', 'Resolution'],
            'troubleshooting' => [
                ['Client cannot find php or artisan', 'GUI apps (Antigravity, Claude Desktop) often do not inherit shell $PATH or workspace cwd.', 'Use absolute paths generated by `php artisan vibe:mcp:install --client=... --print` or pass `--cwd=/abs/path/to/app`.'],
                ['MCP parse error / malformed JSON', 'Extra console noise or display_errors=On printing before JSON-RPC.', 'Use `php artisan vibe:mcp` directly (suppresses STDOUT banners/display errors) and check PHP logs in `storage/logs/`.'],
                ['Docker / Laravel Sail setup', 'App runs inside a container rather than host PHP.', 'Set `"command": "./vendor/bin/sail"` with `"args": ["artisan", "vibe:mcp"]` inside your project MCP config.'],
            ],
        ],
    ],
];
