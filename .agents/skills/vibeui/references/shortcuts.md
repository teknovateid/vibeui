# Vibe UI Keyboard Shortcuts Reference (`shortcut.js`)

`resources/js/vibe/shortcut.js` powers Vibe UI's global keyboard shortcut engine (`window.VibeShortcut`), declarative Blade DOM hooks (`vibe:shortcut:*`), and the built-in `F1` Shortcuts Modal (`#shortcut-list-modal`).

## Editing Rules & Publishing

- **Directly editable in your project**: `resources/js/vibe/shortcut.js` is published as a core JS asset by `php artisan vibe:install` or `php artisan vibe:assets --core` (imported via `resources/js/vibe/app.js`). You **are encouraged to edit `resources/js/vibe/shortcut.js` directly** to add project-wide shortcuts, change default key combos, or remove built-in shortcuts you do not need.
- **Never edit `vendor/teknovate/vibeui/`**: Always edit the published file in `resources/js/vibe/shortcut.js`. If you later run `php artisan vibe:assets --core --force`, back up or merge your `shortcut.js` changes first.

---

## How to Add Shortcuts

### Option A: Edit `SHORTCUT_DEFINITIONS` Directly in `resources/js/vibe/shortcut.js`

Add an object to the `SHORTCUT_DEFINITIONS` array in `resources/js/vibe/shortcut.js`. Keys can be a concise `'+'`-separated string (`'Mod+Shift+E'`, `'F8'`, `'Alt+p'`) or an array (`['Mod', 'Shift', 'e']`):

```js
// Inside SHORTCUT_DEFINITIONS in resources/js/vibe/shortcut.js:
{
    id: 'export_csv',
    category: 'crud', // 'global', 'crud', or a custom category via CUSTOM_CATEGORIES / registerCategory()
    keys: 'Mod+Shift+E',
    altKeys: ['Alt+e'],
    canQuickRun: true, // Shows clickable "Run" button in the F1 modal when available
    fallbackTitle: 'Export CSV',
    fallbackDescription: 'Download filtered table rows as CSV.',
    available: () => Boolean(document.getElementById('btn-export-csv')),
    action: () => document.getElementById('btn-export-csv')?.click(),
},
```

### Option B: Register Dynamically via `window.VibeShortcut` (Per-Page / POS / Livewire)

Use `VibeShortcut.add()` for quick bindings or `VibeShortcut.register()` for full definitions without modifying the core file:

```js
// Shorthand: VibeShortcut.add(keys, action, titleOrOptions)
window.VibeShortcut?.add('Mod+Shift+E', () => exportCsv(), 'Export CSV');

// Register a custom category shown in the F1 modal
window.VibeShortcut?.registerCategory('pos', 'POS Actions');

// Full object definition with explicit ID & page-scoped availability
window.VibeShortcut?.add('F8', () => window.Livewire?.dispatch('open-checkout'), {
    id: 'pos_checkout',
    category: 'pos',
    title: 'Checkout Order',
    description: 'Open payment dialog for current cart.',
    triggerInInputs: true,
    canQuickRun: true,
    available: () => Boolean(document.getElementById('pos-cart-panel')),
});
```

> Guard page-specific runtime shortcuts with `available: () => Boolean(document.querySelector(...))` so they stay inert outside that page across `wire:navigate` transitions. Wait for `vibe-chart-ready` is not needed here; check `window.VibeShortcut` or wait once if inline script runs before `app.js` loads.

---

## How to Remove or Disable Shortcuts

### Option A: Remove Directly from `SHORTCUT_DEFINITIONS` in `resources/js/vibe/shortcut.js`

Delete or comment out any entry inside `SHORTCUT_DEFINITIONS` that does not fit your application (for example `back`, `forward`, `fullscreen`, or `theme` in a dedicated POS / kiosk interface):

```js
// Remove or comment out unwanted defaults directly in resources/js/vibe/shortcut.js:
// {
//     id: 'back', keys: 'Backspace', altKeys: ['Alt+ArrowLeft'], ...
// },
// {
//     id: 'forward', keys: 'Shift+Backspace', altKeys: ['Alt+ArrowRight'], ...
// },
```

Removing an entry from `SHORTCUT_DEFINITIONS` cleanly removes both its keyboard listener and its row inside the `F1` Shortcuts Modal.

### Option B: Disable Conditionally at Runtime or on Specific Forms

- **Override an ID to disable it without editing core defaults**:
  ```js
  window.VibeShortcut?.register({
      id: 'fullscreen',
      keys: 'F11',
      available: () => false,
      action: () => {},
  });
  ```
- **Exclude a `<form>` from `Mod+S` (`save_form`)**: Add `vibe:shortcut:ignore` on the form element (`<form vibe:shortcut:ignore>`). Note that `#global-search-modal`, `#shortcut-list-modal`, and forms with `role="search"` or without a visible submit control are ignored automatically.

---

## Built-in Default Shortcuts (`SHORTCUT_DEFINITIONS`)

| ID | Category | Default Keys | Alt Keys | Purpose |
| :--- | :--- | :--- | :--- | :--- |
| `help` | `global` | `F1` | `?` | Open/close the built-in `#shortcut-list-modal` (`F1` allowed inside inputs). |
| `search` | `global` | `Mod+k` | `Mod+/` | Toggle `#global-search-modal` (triggerable inside inputs). |
| `sidebar` | `global` | `Mod+b` | — | Toggle navigation sidebar sheet (`vibe:sidebar:id`, `#sidebar-menu`, or `.vibe-sheet-sidebar[id]`). |
| `theme` | `global` | `Mod+d` | — | Toggle Light / Dark theme via `VibeTheme.toggle()`. |
| `fullscreen` | `global` | `F11` | — | Toggle browser fullscreen mode (triggerable inside inputs). |
| `back` | `global` | `Backspace` | `Alt+ArrowLeft` | Trigger `[vibe:shortcut:back]` or browser history back outside inputs/overlays. |
| `forward` | `global` | `Shift+Backspace` | `Alt+ArrowRight` | Browser history forward outside inputs/overlays. |
| `close_overlay` | `global` | `Escape` | — | Cancel active alert dialog or blur focused input (delegates open modals/sheets/lightbox). |
| `confirm_alert` | `global` | `Enter` | — | Confirm active `[role="alertdialog"]` confirm button. |
| `search_data` | `crud` | `Mod+f` | `/` | Focus & select active search input (`Mod+f` works inside inputs). |
| `prev_page` | `crud` | `ArrowLeft` | `[` | Trigger previous pagination link/button (`[vibe:shortcut:prev-page]`, DataTable, `[rel="prev"]`). |
| `next_page` | `crud` | `ArrowRight` | `]` | Trigger next pagination link/button (`[vibe:shortcut:next-page]`, DataTable, `[rel="next"]`). |
| `add_data` | `crud` | `Alt+n` | — | Trigger create/add button (`[vibe:shortcut:add]` or `.vibe-btn-add`). |
| `save_form` | `crud` | `Mod+s` | — | Submit active visible form (`findActiveForm()`, triggerable inside inputs). |
| `print` | `crud` | `Mod+p` | — | Trigger `[vibe:shortcut:print]` / `#print-button` (or show no-printable warning toast). |

---

## Declarative HTML / Blade Hooks (`vibe:shortcut:*`)

| Attribute / Selector | Matched Built-in Action | Example |
| :--- | :--- | :--- |
| `vibe:shortcut:search="true"` | `Mod+f` / `/` (`search_data`) | `<vibe:input vibe:shortcut:search="true" placeholder="Search..." />` |
| `vibe:shortcut:add="true"` | `Alt+n` (`add_data`) | `<vibe:button vibe:shortcut:add="true" variant="primary" wire:click="create">Add</vibe:button>` |
| `vibe:shortcut:print="true"` | `Mod+p` (`print`) | `<vibe:button vibe:shortcut:print="true" @click="window.print()">Print</vibe:button>` |
| `vibe:shortcut:prev-page="true"` | `ArrowLeft` / `[` (`prev_page`) | `<vibe:button vibe:shortcut:prev-page="true">Prev</vibe:button>` |
| `vibe:shortcut:next-page="true"` | `ArrowRight` / `]` (`next_page`) | `<vibe:button vibe:shortcut:next-page="true">Next</vibe:button>` |
| `vibe:shortcut:back="true"` | `Backspace` / `Alt+ArrowLeft` (`back`) | `<vibe:button vibe:shortcut:back="true" :href="route('index')">Back</vibe:button>` |
| `vibe:shortcut:ignore` | Excludes `<form>` from `Mod+s` | `<form vibe:shortcut:ignore>...</form>` |
| `vibe:sidebar:id="custom-id"` | Targets custom sidebar sheet for `Mod+b` | `<div class="layout-root" vibe:sidebar:id="admin-sidebar">...</div>` |

---

## Definition Properties, Key Tokens & JS API

### Shortcut Definition Fields (`SHORTCUT_DEFINITIONS` / `register()`)
- `id` (`string`, required for `register()`): Stable unique identifier.
- `category` (`string`, default `'global'`): `'global'`, `'crud'`, or any ID registered via `registerCategory(id, fallbackLabel)`.
- `keys` (`string | string[]`): Primary combo (e.g. `'Mod+k'`, `'Alt+Shift+n'`, `'F8'`). Tokens: `'Mod'` (Command on Apple platforms, Ctrl elsewhere), `'Ctrl'`/`'Control'`, `'Cmd'`/`'Command'`/`'Meta'`, `'Alt'`, `'Shift'`, `'Space'`, `'Esc'`/`'Escape'`, `'Del'`/`'Delete'`, `'Plus'`/`'+'`, `'ArrowLeft'`/`'ArrowRight'`/`'ArrowUp'`/`'ArrowDown'`, letters/digits/`F1`–`F12`.
- `altKeys` (`(string | string[])[]`): Secondary key bindings.
- `triggerInInputs` (`bool | (event, comboIndex) => bool`): Whether shortcut fires while focused inside `<input>`, `<textarea>`, `<select>`, or `[contenteditable]`. Receives matching `comboIndex` (`0` for primary `keys`, `1+` for `altKeys`). Engine ignores IME composition events (`event.isComposing || event.keyCode === 229`).
- `allowWhenShortcutModalOpen` (`bool`), `allowRepeat` (`bool`), `preventDefault` (`bool`, default `true`), `canQuickRun` (`bool`).
- `fallbackTitle` / `title` (`string`), `fallbackDescription` / `description` (`string`).
- `available` (`(event?) => bool`): Predicate evaluated before running action and shown as active/unavailable badge in `F1` modal.
- `action` (`(event) => void`): Handler invoked on match or via `VibeShortcut.run(id)`.

### `window.VibeShortcut` API
- `VibeShortcut.add(keys, action, optionsOrTitle?)` -> returns `id`
- `VibeShortcut.register(definitionOrList)` -> replaces existing entry with same `id` or appends
- `VibeShortcut.registerCategory(id, fallbackLabel)` -> registers category section heading in `F1` modal
- `VibeShortcut.getShortcuts()` / `VibeShortcut.getCategories()`
- `VibeShortcut.run(id)` -> runs action if `available()` returns `true`
- `VibeShortcut.openModal()` / `VibeShortcut.closeModal()` / `VibeShortcut.toggleModal()`
- `VibeShortcut.formatKeys(combo)` / `VibeShortcut.isMac()`

### Localization (`window.VibeShortcutI18n`)
Define optional translations before shortcuts render:
```js
window.VibeShortcutI18n = {
    modal: { title: 'Keyboard Shortcuts', subtitle: 'Quick commands', close: 'Close' },
    categories: { global: 'Global', crud: 'Tables & Forms', pos: 'POS Actions' },
    labels: { run: 'Run', unavailable: 'Unavailable' },
    items: {
        pos_checkout: { title: 'Checkout Order', description: 'Open POS payment modal.' },
    },
};
```
