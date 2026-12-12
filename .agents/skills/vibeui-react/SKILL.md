---
name: vibeui-react
description: >-
  Guide for building React 19, TypeScript, Inertia v3, and Tailwind CSS v4
  interfaces with Vibe UI React (vibeui), tailored for
  Laravel for Rust (Axum + Tera + Vite Plus) and standalone React frontends.
  Use when installing via npm, configuring theme tokens, building forms with
  useForm/Inertia errors, modals, sheets, toasts, charts, or UI layouts.
---

# Vibe UI React (`vibeui`)

Use this skill whenever working on the **React + TypeScript** frontend (including Laravel for Rust `laravel-rust` + Inertia v3 + Vite Plus apps).

## Critical Stack Differences (Important)

1. **Zero PHP, Composer, Artisan, Blade, or Livewire** — Never suggest `composer require`, `php artisan vibe:*`, `<vibe:*>` Blade tags, or Livewire `wire:model` in a Rust/React codebase. Install cleanly with **npm / npx**:
   - Package install: `npm install vibeui clsx tailwind-merge`
   - Optional CLI copy mode: `npx vibeui init` and `npx vibeui add <components|all>`
2. **Excluded Blade/Livewire Features** — `Editor`, `FilePond`, and PHP starter `Auth` scaffolding belong solely to `/docs/blade/*` and are **not** included in `vibeui`. Use `<InputFile>` with Inertia props or `DataTable` / `<Table>` from `vibeui` instead.
3. **Never pass a `pill` prop** on `<Button>` or `<Input>` — use Tailwind utility `className="rounded-full"`. Use `variant="secondary"` (never `variant="outline"`) for less-important / supporting React buttons.
4. **Strict TypeScript (`tsc --noEmit` / `vp check`)** — Keep all props strictly typed (no implicit `any`, no suppressed warnings), and preserve SSR safety (`typeof window !== 'undefined'`, DOM/storage inside `useEffect`) so `npm run build:ssr` / Vite Plus SSR builds succeed cleanly.
5. **Dual Dark Mode Sync (`useVibeTheme`)** — Vibe UI CSS matches both `<html class="dark">` and `<meta name="color-scheme" content="dark">` (used by Tera `app.html` shells). Use `useVibeTheme()` to toggle both cleanly without FOUC.
6. **Accessible Top-Layer Overlays & MWG Compliance**:
   - `<Modal>` and `<Sheet>` use native `<dialog>.showModal()`, `closedby="any"|"none"` + `pointerdown`/`pointerup` light-dismiss fallback, and reset `returnValue` before opening.
   - `<ToastProvider>` renders `[popover="manual"]` in the Top Layer, pauses dismissal timers on hover/focus, includes explicit dismiss buttons, and exposes `useInertiaFlashToast(flash)`.
   - `<Switch>` uses `<input type="checkbox" role="switch">`, `<CheckboxGroup>` & `<SwitchGroup>` support coordinated select-all toggles (`checkAll`, `CheckboxGroupAll`, `SwitchGroupAll`), `<Tabs>` uses full `Arrow`/`Home`/`End` keyboard navigation with `hidden` inactive panels, and `<VibeChart>` re-themes live on light/dark switches.

## Common Usage Patterns

### Stylesheet Import (`resources/css/app.css`)

```css
@import "tailwindcss";
@import "vibeui/styles.css";
```

### Root Providers (`resources/js/app.tsx`)

Wrap the Inertia `<App {...props} />` with `<ToastProvider>` and `<AlertProvider>`:

```tsx
import { ToastProvider, AlertProvider } from 'vibeui';

root.render(
  <ToastProvider position="bottom-right">
    <AlertProvider>
      <App {...props} />
    </AlertProvider>
  </ToastProvider>
);
```

### Inertia v3 Forms (`useForm` + `VibeForm`)

```tsx
import { useForm } from '@inertiajs/react';
import { VibeForm, Input, Button, normalizeInertiaError } from 'vibeui';

const { data, setData, post, processing, errors } = useForm({ email: '' });

<VibeForm
  errors={errors}
  processing={processing}
  onSubmit={(e) => {
    e.preventDefault();
    post('/settings');
  }}
>
  <Input
    name="email"
    type="email"
    label="Work Email"
    value={data.email}
    onChange={(e) => setData('email', e.currentTarget.value)}
    error={normalizeInertiaError(errors, 'email')}
  />
  <Button type="submit" loading={processing}>Save</Button>
</VibeForm>
```

### Keyboard Shortcuts (`useVibeShortcut` + `ShortcutModal`)

```tsx
import { useVibeShortcut, ShortcutModal } from 'vibeui';

useVibeShortcut([
  { id: 'search', keys: 'mod+k', action: () => openSearch() },
]);
```

## Full Component Export Catalog (`vibeui`)

All Vibe UI React primitives, hooks, utilities, and 2 layouts export cleanly from `'vibeui'` (and can also be copied individually via `npx vibeui add <slug>`):

- **Forms & Inputs**: `VibeForm`, `FormSection`, `FormActions`, `normalizeInertiaError`, `Input`, `InputOtp`, `InputCurrency`, `InputNumber`, `InputPhone`, `InputQuantity`, `InputGenerate`, `InputMultiple`, `InputFile`, `Textarea`, `TextareaPrompt`, `Select`, `Checkbox`, `CheckboxGroup`, `Radio`, `RadioGroup`, `Switch`, `Range`, `DateTime`, `Editable`, `DynamicForm`
- **Actions, Navigation & Surfaces**: `Button`, `ButtonGroup`, `Badge`, `Avatar`, `AvatarGroup`, `Swipe`, `Clipboard`, `Card`, `CardHeader`, `CardTitle`, `CardDescription`, `CardContent`, `CardFooter`, `CardAlert`, `Separator`, `Header`, `Nav`, `NavLabel`, `NavGroup`, `NavItem`, `Breadcrumb`, `Grid`, `GridItem`, `GridList`, `Skeleton`, `Empty`
- **Overlays, Data & Feedback**: `Dropdown`, `DropdownTrigger`, `DropdownMenu`, `DropdownItem`, `DropdownLabel`, `DropdownSeparator`, `ContextMenu`, `ContextMenuTrigger`, `ContextMenuContent`, `ContextMenuItem`, `Modal`, `Sheet`, `ShortcutModal`, `Tabs`, `TabsList`, `TabsTrigger`, `TabsPanels`, `TabsPanel`, `Accordion`, `AccordionItem`, `Stepper`, `Slider`, `VibeImage`, `ImageLightbox`, `AlertProvider`, `AlertBanner`, `useVibeAlert`, `useOptionalVibeAlert`, `ToastProvider`, `useVibeToast`, `useOptionalVibeToast`, `useInertiaFlashToast`, `Table`, `TableHeader`, `TableBody`, `TableFooter`, `TableRow`, `TableHead`, `TableCell`, `TableEmpty`, `TablePagination`, `DataTable`, `applyDataTableQuery`, `useDataTableState`, `computeDragRangeSelection`, `Stat`, `Highlight`, `Todo`, `Calendar`, `Chat`, `ChatBubble`, `ChatTyping`, `ChatDate`, `QrCode`, `ShowModal`, `ShowList`, `VibeChart`
- **Layouts, Theme & Helpers**: `SidebarLayout`, `TopbarLayout`, `useVibeTheme`, `useVibeShortcut`, `useDialogController`, `cn`, `generateQrMatrix`, `parseNumericString`, `formatNumericDisplay`, `applyVibeChartTheme`
- **Note on `Highlight` & `QrCode`**: `QrCode` is 100% dependency-free ISO/IEC 18004 SVG generation; `Highlight` gracefully renders safe text or uses `window.hljs` / an optional `highlighter` prop (`highlight.js` is declared only as an optional peerDependency).

