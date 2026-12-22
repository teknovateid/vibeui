---
name: vibeui
description: >-
  Guide for building Laravel Blade, Livewire 3, and Tailwind CSS v4 interfaces
  with Vibe UI (teknovate/vibeui). Use when creating or editing Blade views,
  forms, modals, sheets, tables, DataTables, navigation layouts, authentication
  flows, theme tokens, or running php artisan vibe* commands.
---

# Vibe UI (`teknovate/vibeui`)

Use this skill whenever working in a Laravel project powered by Vibe UI to ensure correct `<vibe:*>` component syntax, Livewire/Alpine integration, theme tokens, and Artisan scaffolding.

## Critical Rules

1. **Always use `<vibe:component>` tag syntax** — never use `<x-vibe::component>`. Vibe UI converts `<vibe:*>` tags via `VibeServiceProvider::parseVibeTags` and registers `vibe:` as a native Livewire Blaze prefix.
2. **Never use a `pill` prop** on `<vibe:input>` or `<vibe:button>`. Use Tailwind's `class="rounded-full"` instead.
3. **Prefer `variant="secondary"` over `variant="outline"` for buttons** — use `variant="secondary"` for all less-important / supporting `<vibe:button>` triggers (Cancel, Close, Back, filters, etc.), and avoid `variant="outline"` on functional buttons.
4. **Use semantic theme tokens, not hardcoded colors** — prefer `bg-background`, `text-foreground`, `bg-card`, `text-card-foreground`, `bg-primary`, `text-primary-foreground`, `bg-muted`, `text-muted-foreground`, `border-border`, `bg-sidebar`, `bg-header`, `bg-table-header`, etc., so light/dark mode and live theme overrides work automatically.
5. **Merge custom component classes with `twMerge`** — when publishing or writing custom components, apply `{{ $attributes->twMerge(['class' => '...']) }}` or `@twMerge(...)`.
6. **Prefer existing `<vibe:*>` primitives and minimal overrides (`ponytail`)** — compose views with built-in components and utilities (`$vibe`, `VibeClipboard`, `VibeFormA11y`) instead of writing custom overlays, form validation scripts, or duplicated CSS/JS.
7. **Respect modern web semantics & accessibility** — `<vibe:modal>` uses native `<dialog>` top-layer semantics, `<vibe:toast>` renders in Top Layer (`popover="manual"`) with `role="status"`, `<vibe:switch>` enhances native `switch` controls, and Vibe UI forms pair `:user-invalid` with `aria-invalid` / `aria-describedby`. Avoid bypassing native semantics (`tabindex="-1"` on interactive toggles, unsafe `innerHTML`, or non-IME-safe Enter handlers).
8. **Never edit `vendor/teknovate/vibeui/` directly**: Customize components by publishing them into `resources/` via `php artisan vibe:component <name>` (published views in `resources/views/vibe/` automatically take precedence over package views), customize theme tokens and defaults in `resources/css/vibe/app.css` and `config/vibe.php`, and **edit `resources/js/vibe/shortcut.js` directly** (published via `php artisan vibe:install` or `php artisan vibe:assets --core`) to add, modify, or remove keyboard shortcuts in your project (avoid passing `--force` to `vibe:assets --core` without preserving your `shortcut.js` edits).
9. **Use class-only styling & `vibe:*` JS hooks**: Never style components or layouts via attribute selectors (`[data-*]`, `[vibe:*]`, `data-[...]`, `group-data-[...]`). Use `vibe-*` component classes (`vibe-card`, `vibe-card-header`, `vibe-card-content`, `vibe-card-footer`, `vibe-sheet`, `vibe-sheet-header`, `vibe-button`, `vibe-modal`, `vibe-tabs`, `vibe-nav`, etc.), layout shell markers (`layout-sidebar`, `sidebar-header`), and semantic state classes (`is-minified`, `is-expanded`, `is-collapsed`, `is-loading`, `scrollbar`) for styling and hierarchical `vibe:<module>:<role>` attributes (e.g., `vibe:loading`, `vibe:clipboard:trigger`, `vibe:show`, `vibe:url`, `vibe:target`, `vibe:scroll`) for JS hooks instead of `data-*`.

## Workflow

### 1. Install & Scaffold with Artisan Generators First

Before hand-rolling layouts, panels, CRUD pages, auth flows, or DataTables:

- **Install in a fresh app** (after `composer require teknovate/vibeui`): `php artisan vibe:install` (publishes core + component assets and only used layout assets; pass `--all-layouts` to publish all layouts), then `php artisan migrate` (creates `theme_settings` and app tables)
- **Interactive console**: `php artisan vibe`
- **Publish or update CSS/JS assets**: `php artisan vibe:assets [--core] [--components] [--layout=<style>] [--all-layouts]`
- **Panel / Layout shell** (automatically publishes `layouts/core.js` and only the chosen layout's CSS/JS, and registers them in Vite): `php artisan vibe:layout <path>`
- **Page / Resource pages**: `php artisan vibe:page <layout> <name> [--resource] [--blank]`
- **Schema-driven CRUD**: `php artisan vibe:crud <layout> <name> [--type=crud-index|crud-sheet|crud-resource] [--model=Model]`
- **Livewire DataTable**: `php artisan vibe:table <NameTable> [--model=Model] [--force]`
- **Authentication suite** (defaults to publishing only the chosen auth layout view + its CSS/JS unless `--all-layouts`): `php artisan vibe:auth [--layout=card|simple|split] [--all-layouts] [--migrate]`
- **Publish component for local customization**: `php artisan vibe:component <name|all>`

See [CLI Commands, Middleware, and Theming](./references/cli-and-theming.md) for full flags, `<head>` layout requirements (`@vibeStyles` and CSRF meta), middleware aliases, and CSS tokens.

### 2. Compose Views with `<vibe:*>` Components

- Check [Component & Props Reference](./references/components.md) before inventing prop names or slots.
- Use `<vibe:form>` for AJAX form submission with built-in loading state, validation error handling (`status="toast"|"alert"`), draft persistence (`saveToStorage`), and automatic HTTP 423 password-confirmation modal (`confirmPassword`). In `onSuccess` / `onError` JS callbacks, use the injected `$vibe`, `data`, `response`, and `$el` variables (not Alpine `$dispatch`).
- Trigger overlays from Blade/Alpine or JS (`window.$vibe`):
  - Modal: `$dispatch('open-modal', 'modal-id')` / `$dispatch('close-modal', 'modal-id')` or `$vibe.modal('modal-id').open()` / `.close()`
  - Sheet / Sidebar: `$dispatch('open-sheet', 'sheet-id')` / `$dispatch('close-sheet', 'sheet-id')` / `$dispatch('toggle-sheet', 'sheet-id')` or `$vibe.sheet('sheet-id').toggle()`
- Trigger feedback from Blade or JS:
  - Directives: `@vibeToast(['type' => 'success', 'title' => 'Saved'])` and `@vibeAlert(['type' => 'success', 'title' => 'Done'])`
  - Events / JS: `$dispatch('toast', { type: 'success', title: '...', message: '...' })` or `$vibe.toast.success('...')` / `$vibe.alert.confirm(...)`

### 3. Customize Keyboard Shortcuts (`resources/js/vibe/shortcut.js`)

Unlike `vendor/teknovate/vibeui/` internals, the published `resources/js/vibe/shortcut.js` file **is meant to be edited directly** inside your Laravel project, or extended dynamically via `window.VibeShortcut`:

- **Add shortcuts permanently (app-wide)**: Append concise definition entries to `SHORTCUT_DEFINITIONS` inside `resources/js/vibe/shortcut.js` (e.g., `{ id: 'pos_checkout', category: 'pos', keys: 'F8', fallbackTitle: 'Checkout', action: () => ... }`).
- **Add shortcuts dynamically (per-page / module)**: Call `window.VibeShortcut?.add('Mod+Shift+E', () => exportCsv(), 'Export CSV')` or `VibeShortcut.register({ id: '...', category: '...', keys: 'Mod+Enter', available: () => Boolean(...), action: () => ... })`, and group custom sections in the `F1` modal with `VibeShortcut.registerCategory('pos', 'POS Actions')`.
- **Remove or disable shortcuts**: Delete or comment out any entry in `SHORTCUT_DEFINITIONS` inside `resources/js/vibe/shortcut.js` (e.g., `back`, `forward`, `fullscreen`)—both the key listener and `F1` modal update automatically. At runtime, you can also disable a default by overriding its `id` with `available: () => false`, or skip automatic form submission (`Mod+S`) with `<form vibe:shortcut:ignore>`.
- **Declarative Blade hooks**: Attach `vibe:shortcut:search="true"`, `vibe:shortcut:add="true"`, `vibe:shortcut:print="true"`, `vibe:shortcut:prev-page="true"`, `vibe:shortcut:next-page="true"`, or `vibe:shortcut:back="true"` on buttons/inputs instead of writing manual DOM listeners.

See [Keyboard Shortcuts Reference](./references/shortcuts.md) for the full `SHORTCUT_DEFINITIONS` schema, key token aliases (`Mod`, `Ctrl`, `Alt`, `Shift`), default bindings table, localization (`window.VibeShortcutI18n`), and `VibeShortcut` runtime API.

### 4. Motion & Animations (`VibeMotion` + `vibe:motion:*`)

- **Declarative attributes**: Attach `vibe:motion="<preset>"` (`fadeIn`, `fadeUp`, `fadeDown`, `slideLeft`, `slideRight`, `zoomIn`, `zoomOut`, `blurIn`, `flipUp`, `popIn`, `bounce`, `pulse`, `shake`, `wiggle`, `float`, `count`, `custom`), `vibe:motion:trigger="load|scroll|hover|click"`, `vibe:motion:ease`, `vibe:motion:duration`, `vibe:motion:delay`, `vibe:motion:stagger`, `vibe:motion:repeat`, and `vibe:motion:to` / `vibe:motion:from`.
- **Runtime API**: Call `window.VibeMotion` (`$vibe.motion`) methods `.play()`, `.preset()`, `.register()`, `.stagger()`, `.sequence()`, `.onReveal()`, `.scroll()`, and `.countTo()`.
- **Built-in component opt-out**: `Modal`, `Sheet`, `Alert`, `Toast`, `Dropdown`, `ContextMenu`, `Tabs`, `Accordion`, `Stepper`, and `Stat` enable `VibeMotion` springs by default; pass `:animation="false"` to disable motion locally.

### 5. Verify Changes

1. Clear Laravel compiled views and caches after edits:
   ```bash
   php artisan optimize:clear
   ```
2. Run relevant Pest / PHPUnit tests (`php artisan test`), and ensure Vite compiles updated CSS/JS/Blade classes (`npm run build` or running `npm run dev`).

> **React / Laravel Rust Stack:** For React 19 + TypeScript + Inertia v3 frontends (without PHP/Livewire/Composer), use the dedicated [Vibe UI React Skill](../vibeui-react/SKILL.md) and `/docs/react` documentation instead.

