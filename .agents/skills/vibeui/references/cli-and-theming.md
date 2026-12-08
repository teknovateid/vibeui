# Vibe UI CLI, Layout Setup & Theming Reference

## Artisan Commands

| Command | Purpose |
| :--- | :--- |
| `php artisan vibe` | Interactive console menu for Vibe UI generators and maintenance. |
| `php artisan vibe:install [--skip-npm] [--all-layouts]` | Publishes `config/vibe.php` and `lang/` localization files (preserving existing keys/values and adding only missing defaults), core/component `resources/{css,js}/vibe/`, `public/`, and `.agents/skills/vibeui/`, registers Vite entry points (only detected/used layouts unless `--all-layouts`) & Bunny fonts, injects CSS/JS imports, updates `package.json`, and registers `/locale/{locale}` in `routes/web.php`. Run `php artisan migrate` afterward. |
| `php artisan vibe:assets [--core] [--component=*] [--layout=*] [--used] [--all] [--sync-vite] [--skip-vite] [--force]` | Publishes selective Vibe UI CSS/JS/public assets (`--core` includes editable `resources/js/vibe/shortcut.js`, `--component=`, `--layout=sidebar\|...\|used`, `--used`, or `--all`) and synchronizes Vite entries (`--sync-vite` prunes unused layout assets and entries). Back up or merge local `shortcut.js` edits before running with `--force`. |
| `php artisan vibe:layout <path> [--style=] [--with-assets] [--no-route] [--skip-vite]` | Generates a panel layout (`sidebar`, `sidebar-classic`, `topbar`, or custom) under `resources/views/components/<path>/layouts/`, `partials/`, `resources/views/<path>/`, settings views, `routes/<path>.php`, and automatically publishes `layouts/core.js` + only the chosen layout CSS/JS + registers its Vite entries. Pass `--with-assets` to generate panel-specific CSS/JS overrides importing the chosen layout assets. |
| `php artisan vibe:page <layout> <name> [--style=] [-r\|--resource] [-b\|--blank]` | Generates views inside an existing layout group and appends routes & navigation menu entries (`sidebar`, `sidebar-classic`, or `topbar`). |
| `php artisan vibe:crud <layout> <name> [--type=] [--model=]` | Generates schema-driven CRUD views (`crud-index` modal, `crud-sheet` slide-over, or `crud-resource` index/create/edit). |
| `php artisan vibe:table <name> [--model=] [--force]` | Creates a Livewire DataTable extending `Teknovate\VibeUi\DataTable\VibeDataTableComponent` and ensures `config/livewire-tables.php` disables core/third-party asset auto-injection. |
| `php artisan vibe:auth [--layout=card\|simple\|split] [--login-by=] [--with-passkeys\|--without-passkeys] [--with-qr-login\|--without-qr-login] [--all-layouts] [--migrate] [--skip-vite] [--force\|--skip-existing]` | Scaffolds auth Livewire components (`app/Livewire/Auth/*`), the selected auth layout view + its layout CSS/JS (or all auth layouts with `--all-layouts`), `routes/auth.php`, settings, `config/passkeys.php`, 2FA, QR login, and migrations (`add_vibe_auth_tables`, `create_passkeys_table`). |
| `php artisan vibe:component <name\|all> [--silent]` | Publishes component Blade views (plus matching JS/CSS if present; ensures `config/livewire-tables.php` for `datatable`) into `resources/` for local customization. |
| `php artisan vibe:clean [--layouts] [--force]` | Removes published components in `resources/views/vibe/` that are unused in `resources/views/`; pass `--layouts` to also remove unused layout CSS/JS assets and prune their Vite entries. |
| `php artisan vibe:mcp [--cwd=]` | Starts the stdio Model Context Protocol (MCP) server exposing components, props, layouts, theme tokens, rules, and Blade validation to AI clients. |
| `php artisan vibe:mcp:install [--client=] [--print]` | Configures workspace `.mcp.json` / `.cursor/mcp.json` or prints MCP snippets for Antigravity, Claude Desktop, and Windsurf. |
| `php artisan vendor:publish --tag=vibe-skills --force` | Publishes/updates `.agents/skills/vibeui/`. Granular asset tags: `vibe-core-assets`, `vibe-component-assets`, `vibe-layout-sidebar`, `vibe-layout-sidebar-classic`, `vibe-layout-topbar`, `vibe-layout-auth-card`, `vibe-layout-auth-simple`, `vibe-layout-auth-split` (or meta tag `vibe-assets`). Other tags: `vibe-config`, `vibe-lang`, `vibe-migrations`. |

## Base HTML Layout Contract & Custom Layouts

Layouts wrapping Vibe UI pages must include `color-scheme` metadata, a `csrf-token` meta tag, and `@vibeStyles` in `<head>` (emits `<meta name="color-scheme">`, loads fonts, anti-FOUC theme override, dark class restoration, `vibe:scroll` anti-FOUC restoration, and `window.VIBE_*` globals) along with `@vite` and Livewire hooks. Every built-in panel/auth layout (`sidebar`, `sidebar-classic`, `topbar`, `auth-card`, `auth-simple`, `auth-split`) loads only its own scoped CSS & JS from `resources/{css,js}/vibe/layouts/` via `@vite(...)` inside a unique `@pushOnce('head', 'vibe-layout-<key>')` guard (`layouts/core.js` also synchronizes active layout stylesheets on `livewire:navigated`), scopes CSS rules strictly under `.layout-<style>` / `body:has(.layout-<style>)` so layouts never leak into one another, exposes props (`panel`, `shell`, `bodyClass`, `styles`, `scripts`, `cssVars`, `includeDefaultAssets`) plus named slots (`brand`, `brandMini`, `sidebarHeader`, `sidebarMenu`, `sidebarFooter`, `topbarMenu`, `sheetMenu`, `headerStart`, `headerCenter`, `headerActions`, `subHeader`, `footer`, `modals`, `overlays`), and applies `layout-theme-<style>`, `panel-<panel>`, and `$cssVarsStyle` onto `<body>` as well as `.layout-root` so teleported modals/alerts/toasts inherit layout tokens (for instance, `.layout-sidebar` styles overlay `.vibe-sheet` panels as floating surfaces while `sidebar-classic` and `topbar` keep them flush). Because `resources/css/vibe/app.css` uses `@theme inline` and `:where(:root)`, `Vibe::cssVarsStyle()` supports theme color/font keys with or without `--` (e.g., `'background'`, `'primary'`, `'card'`, `'sidebar'`) and panel CSS should always scope rules under `.panel-*`, `.layout-*`, or `.layout-theme-*` (+ `.dark`) rather than bare `:root`. For custom JS behavior, import `./core` and register callbacks with `registerLayoutHook(flag, callback)` while cleaning up listeners/observers on `livewire:navigating`.

```blade
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vibeStyles
    @stack('seo')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('head')
</head>
<body class="font-medium font-sans antialiased bg-background text-foreground scrollbar layout-theme-<style> panel-<panel>">
    {{ $slot }}
    <vibe:alert position="top-right" />
    <vibe:toast position="top-right" />
    <script data-navigate-once="true">
        window.VibeCommonI18n = @js(__('vibe/common'));
    </script>
    @livewireScripts
    @stack('body')
</body>
```

## Middleware, Package Routes & Helpers

`VibeServiceProvider` automatically loads theme API routes (`/vibe-api/theme/*`, `vibe.theme.*`), the `create_theme_settings_table` migration, and excludes the theme cookie (`config('vibe.prefix', 'vibe') . '_theme'`) from `EncryptCookies`. The `prefix` setting is a root-level key in `config/vibe.php` (not `theme.prefix`); it defaults to `'vibe'`. If your published config is missing it, add `'prefix' => env('VIBE_PREFIX', 'vibe')`. It registers these middleware aliases and `web` middleware:
- `confirm` / `password.confirm` (`RequirePasswordConfirmation`) — single-page password/passkey confirmation support.
- `idle` (`VibeIdleTimeout`) — locks inactive sessions (e.g., `idle:300`) and sets `vibeIdleTimeout`.
- `locale` / `setlocale` (`SetLocale`) — also pushed to the `web` group alongside `TrackNavigationState`.

Global PHP helpers, attribute bag macros & facade methods:
- `twMerge(...$args)` and `$attributes->twMerge(...)` / `$attributes->twMergeFor($for, ...)` / `$attributes->withoutTwMergeClasses()` / `@twMerge(...)`
- `vibe_parse_template($content, $data = [], $escape = true, $stripMissing = false)` / `Teknovate\VibeUi\Vibe::parseTemplate(...)`
- `Teknovate\VibeUi\Vibe::version()`

## Theme Tokens, Custom Variants & Config

- **CSS entry**: `resources/css/app.css` imports `./vibe/app.css` before `@import 'tailwindcss';` (`app.css` imports `vibe.css`, `custom-variant.css`, and `animation.css`). `vibe.css` and every `resources/css/vibe/layouts/*.css` entry declare `@layer theme, base, components, utilities;` upfront. Keep Tailwind utilities in component Blade templates for tree-shaking; reserve `vibe.css` `@layer components` `:where(...)` rules strictly for cross-layout overridable defaults (`vibe-card`, `vibe-grid-card`, `vibe-modal`, `vibe-toc`, `vibe-alert`, `vibe-form-confirm-dialog` radii) and non-utility browser/pseudo primitives (`::backdrop`, `::-webkit-*`, `@starting-style`, `:autofill`, `:has(...)`). Layout stylesheets use `@reference "tailwindcss";` + `@reference "../app.css";` so `@layer components` rules (e.g. `@apply rounded-5xl;` in `sidebar.css`) override `vibe.css` defaults cleanly while remaining overridable by per-page Tailwind utilities.
- **Theme CSS variables** (`resources/css/vibe/app.css`):
  - Surfaces, borders & radius scale: `--background`, `--foreground`, `--card`, `--card-foreground`, `--popover`, `--popover-foreground`, `--container`, `--container-foreground`, `--container-border`, `--border`, `--input`, `--ring`, `--radius` (`--radius-xs`..`--radius-5xl`)
  - Semantic states: `--primary`, `--secondary`, `--muted`, `--destructive`, `--success`, `--warning`, `--info` (plus `*-foreground`) and `--chart-1`..`--chart-5`
  - Shell & tables: `--sidebar`, `--sidebar-foreground`, `--sidebar-border`, `--nav-active-bg`, `--nav-active-fg`, `--nav-hover-bg`, `--nav-hover-fg`, `--nav-indicator`, `--header`, `--header-foreground`, `--header-border`, `--table-header`, `--table-header-foreground`, `--table-body`, `--table-footer`, `--table-row-hover`, `--table-row-selected`, `--table-border`
- **Typography & Editorial Helpers** (`resources/css/vibe/vibe.css`, `@layer components`):
  - `.vibe-prose`: scoped article/markdown typography container (`line-height: 1.65`, balanced headings, styled lists, links, blockquotes, horizontal rules, inline `code` and `kbd`).
  - `.vibe-lead`: responsive intro lead paragraph (`clamp(1rem, 0.96rem + 0.2vw, 1.125rem)`, `max-width: 65ch`, `text-wrap: pretty`, `var(--muted-foreground)`).
  - `.vibe-kbd`: physical-keycap inline shortcut chip (`font-mono`, raised bottom border, `--muted` surface).
  - `.vibe-code-inline`: inline code token pill (`font-mono`, `overflow-wrap: anywhere`, `--muted` background, subtle border).
- **Custom Tailwind v4 variants** (`resources/css/vibe/custom-variant.css`):
  `minified`, `expanded`, `collapsed`, `sidebar-minified`, `sidebar-collapsed`, `sidebar-expanded`, `select`, and scoped `dark` (matches class state `.is-minified`, `.is-expanded`, `.is-collapsed`, `#sidebar-menu.is-*`, and respects `.light` and `.canvas-theme-light`).
- **Config (`config/vibe.php` & `config/passkeys.php`)**:
  - `prefix`: localStorage/cookie prefix (default `'vibe'`)
  - `theme.storage_mode`: `'hybrid'`, `'local_only'`, or `'global_only'` (`VIBE_THEME_STORAGE_MODE`)
  - `theme.gate`: optional Laravel Gate name controlling global theme persistence (`VIBE_THEME_GATE`)
  - `sounds`: default per-type alert/toast audio paths under `public/vibe/sounds/` (`success`, `error`, `warning`, `info`, and `confirm` for alert; resolved through `asset()` at render time; set to `null` or remove any key to mute that type/channel or all notifications).
  - `auth`, `history`, `seo`, `models`, `notifications`: defaults for auth layouts/login modes/2FA password confirmation/QR login, page history tracking, `<vibe:seo>`, and custom model/notification overrides.
