---
name: vibeui-docs-standard
description: >-
  Gold-standard documentation authoring, refactoring, and auditing blueprint for
  Vibe UI Blade (/docs/blade/*) and React (/docs/react/*) docs modeled on
  /docs/blade/button. Use when creating, standardizing, translating (EN/ID),
  or aligning component documentation pages, previews, code blocks, or API
  Reference tables.
---

# Vibe UI Documentation Standard (`vibeui-docs-standard`)

Follow this blueprint whenever creating, refactoring, or auditing documentation pages in Vibe UI. The gold-standard reference implementation is `/docs/blade/button`:

- Main Blade view: [resources/views/docs/button/index.blade.php](../../../resources/views/docs/button/index.blade.php)
- Modular partials (split when a page exceeds ~350–400 lines): `resources/views/docs/button/partials/{basics,states-and-links,group,crud-actions,api-reference}.blade.php`
- Translations: [lang/en/docs/button.php](../../../lang/en/docs/button.php) & [lang/id/docs/button.php](../../../lang/id/docs/button.php)
- Shared Docs UI primitives: `resources/views/components/docs/ui/{page,hero,section,props-table,callout,pagination,react-preview}.blade.php`
- Inline prose formatter: [app/Support/DocsText.php](../../../app/Support/DocsText.php)
- React docs renderer & registry: [resources/views/docs/react/component.blade.php](../../../resources/views/docs/react/component.blade.php), [app/Support/ReactDocsRegistry.php](../../../app/Support/ReactDocsRegistry.php), `app/Support/ReactDocs/*.php`, `resources/js/react/demos/*.tsx`

---

## 1. Mandatory Repository Rules (`AGENTS.md`)

1. **Always use `<vibe:component>` tag syntax** in Blade views and Blade examples — never `<x-vibe::component>`.
2. **Never use a `pill` prop** on `<vibe:button>`, `<vibe:input>`, React `<Button>`, or `<Input>` — use Tailwind `class="rounded-full"` (Blade) or `className="rounded-full"` (React).
3. **Never use `variant="outline"` on functional buttons** — use `variant="secondary"` for supporting/functional triggers. Only render `variant="outline"` inside a dedicated Variant showcase.
4. **Omit unnecessary `size="sm"` on docs demo buttons** — use the default button size (`md`) everywhere except inside Size showcases or compact icon/table-row demos.
5. **Single Source of Truth**: Never edit synced files inside `packages/vibe/` directly. Edit only `resources/`, `lang/`, `app/`, or `.agents/skills/`, then verify sync with `php artisan vibe:sync --check`.
6. **Build Restriction**: **NEVER** run `npm run build` (Vite dev server runs in the background).
7. **Cache Clearing**: **ALWAYS** run `php artisan optimize:clear` after completing code or docs edits.
8. **Scope & Simplicity**: Follow `ponytail` simplicity (smallest clean change, no speculative props) and run `modern-web-guidance` whenever modifying component HTML/CSS/client JS.

---

## 2. Canonical Page Structure (shadcn/ui + Vibe UI Flow)

Every component documentation page (both Blade and React) MUST follow this top-to-bottom flow inside `<x-docs.ui.page>`:

### Step A — Page Shell & Clean Hero
```blade
<x-docs.ui.page
    :title="__('docs/<slug>.title')"
    :description="__('docs/<slug>.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/<slug>.title'), 'url' => route('docs.<slug>.index')],
    ]"
    currentRoute="docs.<slug>.index"
>
    <x-docs.ui.hero
        :badge="__('docs/<slug>.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:<slug>"
        :group="__('docs/<slug>.group')"
        :title="__('docs/<slug>.title')"
        :description="__('docs/<slug>.description')"
        currentRoute="docs.<slug>.index"
    />
```
- Keep the hero uncluttered: use `badge`, `secondaryBadge` (`vibe:<slug>` for Blade, `<Component>` for React), `group`, `title`, and a crisp 1–2 sentence `description`. Do **not** stack 4–7 feature pill badges inside the hero slot.

### Step B — Hero Preview (1 Focused Showcase)
Place one concise `<vibe:preview>` (Blade) or `<x-docs.ui.react-preview>` (React) directly under `<x-docs.ui.hero>` demonstrating the signature primary experience of the component.

### Step C — Installation (`id="installation"`, when installable/publishable)
- **Blade**:
  ```blade
  <x-docs.ui.section id="installation" :title="__('docs/<slug>.installation.title')" :description="__('docs/<slug>.installation.desc')" divider>
      <vibe:highlight language="bash" :title="__('docs/<slug>.installation.cli_title')" code="php artisan vibe:component <slug>" />
  </x-docs.ui.section>
  ```
  Never place `php artisan vibe:install` on individual component pages; always pass the real `resources/views/vibe/<dir>` component name to `php artisan vibe:component <dir>` (e.g., `input` for `<vibe:input.otp>` / `currency` / `phone` / etc., `button` for `<vibe:button.swipe>`, and `display` for `<vibe:display.qrcode>`).
- **React**:
  Show `npx vibe add <slug>` (matching `packages/vibeui/bin/cli.mjs`, or `npm install @teknovate/vibeui`) inside `<vibe:highlight language="bash">`. Never include PHP, Composer, Artisan, Blade, or Livewire commands in React docs.

### Step D — Usage (`id="usage"`)
One minimal copy-paste `<vibe:highlight>` snippet showing the shortest working call and stating key defaults in the section description.

### Step E — Examples (One Concept per `<x-docs.ui.section>`)
- Break features into focused sections, each with a stable kebab-case `id`, `<x-docs.ui.section ... divider>`, and centered `<vibe:preview>` canvas (`flex flex-wrap items-center justify-center gap-3`).
- Recommended ordering when applicable:
  1. `size` (scales)
  2. `variants` (group `Core Variants` and `Semantic Variants` with centered uppercase mono sub-labels `text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center` separated by `border-t border-border/60 pt-4`)
  3. Core feature examples (icons, rounded/pill `class="rounded-full"`, loading/validation/states, animations, links/slots)
  4. Subcomponents in logical order, titled uniformly as `Name (<vibe:foo.bar>)` (Blade) or `Name (<FooBar>)` (React).
- **Execution Modes / Multi-Snippet Pattern**:
  - Use a uniform subheading (`<h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/<slug>.execution_modes_title') }}</h3>`).
  - Stack `<vibe:highlight>` blocks in a **single vertical column** (`<div class="space-y-5">`) with a 1-line `DocsText::inline()` caption above each block. Never cram `<vibe:highlight>` cards into `md:grid-cols-2` or `grid-cols-3`, which clips horizontal code lines.

### Step F — API Reference (`id="api-reference"`)
```blade
<x-docs.ui.section id="api-reference" :title="__('docs/<slug>.api.title')" :description="__('docs/<slug>.api.desc')" divider>
    <div class="space-y-8">
        <div class="space-y-2.5">
            <h3 id="api-<slug>" class="text-base font-semibold text-foreground">{{ __('docs/<slug>.api.main_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/<slug>.api.main_props')" />
        </div>

        {{-- Repeat separate <h3> + <x-docs.ui.props-table> for every subcomponent --}}

        <div class="space-y-2.5">
            <h3 id="api-slots" class="text-base font-semibold text-foreground">{{ __('docs/<slug>.api.slots_title') }}</h3>
            <x-docs.ui.props-table mode="slots" :items="__('docs/<slug>.api.slots')" />
        </div>

        {{-- Optional Events / Helpers table --}}
        <div class="space-y-2.5">
            <h3 id="api-events" class="text-base font-semibold text-foreground">{{ __('docs/<slug>.api.events_title') }}</h3>
            <x-docs.ui.props-table mode="events" :items="__('docs/<slug>.api.events')" />
        </div>
    </div>
</x-docs.ui.section>
```

---

## 3. Visual, Layout, TOC & Code Block Standards

1. **TOC & Headings**:
   - Every section MUST use `<x-docs.ui.section id="...">` (never raw `<section>` / standalone `<h2>`).
   - Add `vibe:toc:ignore` to decorative `<h3>`/`<h4>` elements inside previews, modals, sheets, or Execution Modes sub-labels so the right-hand `<vibe:toc>` stays clean and accurate.
2. **Anti-Clipping Props Tables (`<x-docs.ui.props-table>`)**:
   - Always use `<x-docs.ui.props-table>` (never manual `<vibe:table>` or `<table>` for API specs).
   - It enforces `w-full min-w-[740px] table-fixed` with widths `18% / 34% / 12% / 36%` (`min-w-[260px]` on Description) and `whitespace-normal [overflow-wrap:anywhere]`.
   - **Strict 1 Row = 1 Prop**: Never combine multiple props with `/` (e.g., `url / ajax / method` or `type / disabled / className`). Split every prop onto its own row.
   - **Union Formatting**: Always separate union values with spaces around pipes (`'primary' | 'secondary' | 'ghost'`) so `props-table` renders wrap-friendly `<vibe:badge>` chips automatically.
3. **Code Blocks (`<vibe:highlight>` & `<vibe:preview.code>`)**:
   - Never use raw `<pre>` blocks in documentation pages; always use `<vibe:highlight>` with a `:title` (so the icon-only `<vibe:button>` copy button sits cleanly in `.vibe-highlight-header` without overlapping code, and long lines scroll via `overflow-x-auto`).
   - Inside `<vibe:preview.code>` and `<vibe:highlight>` Blade slots, escape Vibe tags as `<\vibe:foo>...</\vibe:foo>` and Blade directives as `@@if`, `@@vibeToast`, etc.
4. **Inline Code Badges & Callouts**:
   - Write inline code mentions using Markdown backticks (`` `variant="primary"` ``, `` `<vibe:button>` ``) and render through `{!! \App\Support\DocsText::inline(...) !!}` (built into `hero`, `section`, and `props-table`). Never put raw `<code class="px-1.5 ...">` tags inside translation files or Blade prose.
   - Use `<vibe:card.alert variant="info">` or `<x-docs.ui.callout>` for callout notes.
5. **Safe Interactive Alpine Demos in Blade**:
   - Never embed `@js([...])` or HTML SVG strings with double quotes directly inside `<vibe:button @click="...">` attributes (Blade/HTML attribute parsing will break Alpine).
   - Build demo arrays in a `@php` block, pass them once via `x-data="{ demos: {{ \Illuminate\Support\Js::from($demos) }} }"` on a wrapper `<div>`, and call pure JS handlers from `<vibe:button :x-data="false" @click="run(demos.foo)">`.

---

## 4. API Accuracy & Source-of-Truth Verification

Before authoring or editing any docs page, **read the real component source files first**:

- **Blade components**: `resources/views/vibe/<slug>/**/*.blade.php`, related JS in `resources/js/vibe/*.js`, CSS in `resources/css/vibe/*.css`, and defaults in `config/vibe.php`.
- **React components**: `resources/js/react/components/<Name>.tsx`, `resources/js/react/hooks/*.ts`, `resources/js/react/index.ts`.

Verify directly against source code:
- Exact prop names, accepted union values, and default values (do not copy stale defaults from old docs).
- Subcomponents, named slots, dispatched window/Livewire events, and ARIA/keyboard behaviors.
- Interactive demo scripts match real runtime behavior (e.g., animations replay on click, reactive Alpine bindings do not pre-lock controls).

---

## 5. i18n Parity (`EN` & `ID`)

1. **Zero Hardcoded UI Copy**: All titles, descriptions, preview labels, button labels, callout text, and prop descriptions MUST come from `lang/en/docs/<slug>.php` and `lang/id/docs/<slug>.php` (or `lang/{en,id}/docs/react.php` for React docs).
2. **100% Key Parity**: `array_keys(Arr::dot($en))` MUST match `array_keys(Arr::dot($id))` identically.
3. **No Untranslated Leftovers**: Every Indonesian value in `lang/id/docs/` must be natural Indonesian (keeping technical identifiers/prop names in backticks).
4. **No Translation Key Leaks**: Rendered HTML outside `<pre>`/`<code>` must never contain raw `docs/<slug>.*` keys.

---

## 6. Blade & React Alignment Rules

When updating React documentation (`/docs/react/*`) to align with a standardized Blade page:

1. **Structural Parity**: Match Blade's section sequence, concept depth, interactive scenarios, and subcomponent API Reference tables (excluding Livewire-only features: `DataTable`, `Editor`, `FilePond`, and PHP `Auth`).
2. **React Component Page Schema (`resources/views/docs/react/component.blade.php` + `app/Support/ReactDocs/*.php`)**:
   - Replace cluttered hero `$spec['badges']` lists with clean `secondaryBadge` (`<ComponentName>`).
   - Include Hero Preview, Installation (`npx vibe add <slug>`), Usage (minimal TSX), focused one-concept Examples (`<x-docs.ui.react-preview>` centered with registered demos in `resources/js/react/demos/index.tsx`), and a unified `#api-reference` section with 1-row-per-prop `<x-docs.ui.props-table>` tables.
   - Move hardcoded English prop descriptions out of `app/Support/ReactDocs/*.php` into `lang/en/docs/react.php` and `lang/id/docs/react.php`.
3. **Stack Isolation**: React pages use React 19 + TypeScript + Inertia v3 (`renderAnchor`, `useForm`, `className="rounded-full"`) with zero PHP/Blade/Artisan references.

---

## 7. Refactoring Workflow & Verification Checklist

For every documentation batch (3–5 components):

1. **Inspect Source of Truth**: Read actual component view/TSX/JS files to list exact props, subcomponents, defaults, slots, and events.
2. **Refactor Translations (`EN` & `ID`)**: Convert raw `<code>` tags to backticks, split combined ` / ` props to 1-row-per-prop, align union types (`'a' | 'b'`), and verify 100% EN/ID key parity.
3. **Refactor View(s)**: Apply `<x-docs.ui.page>`, `<x-docs.ui.hero>`, Hero Preview, `#installation`, `#usage`, one-concept `<x-docs.ui.section>` examples, single-column `<vibe:highlight>` blocks, and `<x-docs.ui.props-table>` API Reference.
4. **Sync & Clear Cache**:
   ```bash
   php artisan vibe:sync --check
   php artisan optimize:clear
   ```
5. **Run Verification Tests**:
   ```bash
   ./vendor/bin/pest tests/Feature/DocsPagesTest.php tests/Feature/ReactDocsTest.php
   ```
   (Add or update targeted assertions for newly standardized pages: section order, EN/ID `Arr::dot` parity, 1-prop-per-row check, zero raw `<code>` / `<pre>` / `vibe:install` leaks, and valid Alpine expressions.)
6. **Visual Sign-Off** (1280px, 1440px, mobile; Light & Dark mode):
   - No clipped or squished Description column in any `<x-docs.ui.props-table>`.
   - No horizontal code truncation overlapped by copy buttons.
   - All TOC anchor links scroll to the exact matching `<x-docs.ui.section>` or `<h3>` API sub-table.
   - Interactive previews (tabs, viewport switcher, copy buttons, modals/sheets/toasts/Alpine demos) operate with zero console errors.
