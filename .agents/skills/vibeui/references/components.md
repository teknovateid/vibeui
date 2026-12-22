# Vibe UI Component & Props Reference

Always write components using `<vibe:name>` (not `<x-vibe::name>`). Compound subcomponents use dot notation (`<vibe:card.header>`, `<vibe:modal.footer>`, etc.).

## Layout & Navigation

| Component | Subcomponents | Key Props |
| :--- | :--- | :--- |
| `<vibe:header>` | `.heading`, `.subheading`, `.actions` | `variant` (`default`, `header`, `muted`, `card`, `sticky`), `size` (`sm`, `default`, `lg`), `sticky`, `scrolledClass`, `unscrolledClass`, `threshold` |
| Panel & Auth Layouts (`<x-<group>.layouts.*>`, `auth.layouts.*`) | `brand`, `sidebarMenu`, `topbarMenu`, `headerStart`, `headerCenter`, `headerActions`, `sidebarFooter`, `subHeader`, `footer`, `modals` | Panel: `sidebar` (`shell="inset"`), `sidebar-classic` (`shell="flush"`), `topbar` (`shell="horizontal"`); Auth: `card`, `simple`, `split`; Shared customization props: `shell`, `panel`, `styles`, `scripts`, `cssVars`, `includeDefaultAssets`, `navVariant`, `navDensity`, `navIndicator` |
| `<vibe:sheet>` | `.header`, `.content`, `.footer`, `.close` | `id`, `variant` (`default`, `card`, `muted`, `sidebar`), `layout` (`fixed`, `relative`, `sticky`, `absolute`), `position` (`left`, `right`, `top`, `bottom`), `behavior` (`collapsible`, `static`, `minify`), `resizable`, `size`, `defaultSize`, `mobileSize`, `minSize`, `maxSize`, `minifiedSize`, `persist`, `defaultState`, `backdrop`, `teleport`, `dismissible`, `dismissibleButton`, `animation` (`slide` default, `pop`, `bounce`, `pulse`, `wobble`, `shake`, `false`) |
| `<vibe:nav>` | `.label`, `.item`, `.group`, `.pinned`, `.history` | `id`, `variant` (`sidebar`, `primary`, `subtle`, `line`), `density` (`compact`, `default`, `relaxed`), `indicator`, `collapsed`, `pinnable`, `maxpin` |
| `<vibe:nav.item>` | — | `href`, `active`, `badge`, `badgeColor`, `collapsed`, `pinnable`, `id`, `variant`, `density`, `indicator`, `navigate`; slot `icon` |
| `<vibe:nav.group>` | — | `title`, `active`, `open`, `persist`, `id`, `pinnable`, `variant`, `density`, `indicator`; slot `icon` |
| `<vibe:breadcrumb>` | `.item` | `title`, `separator`, `wrap`, `titleClass`, `titleTag`; item: `href`, `active`, `navigate` |
| `<vibe:tabs>` | `.list`, `.tab`, `.panels`, `.panel`, `.content`, `.item` | `selected`, `default`, `layout`, `orientation`, `variant`, `size`, `persist`, `id`, `syncUrl`, `mobileMode` |
| `<vibe:stepper>` | `.header`, `.step`, `.panels`, `.panel`, `.actions`, `.previous`, `.next`, `.finish` | `step`, `value`, `default`, `linear`, `orientation`, `variant`, `size`, `clickable`, `persist`, `syncUrl`, `id` |
| `<vibe:toc>` | `.item` | `title`, `selector`, `levels`, `offset`, `collapsible`, `bordered`, `id` |
| `<vibe:pagination>` | — | `scrollTo` (styled Tailwind pagination links view) |
| `<vibe:separator>` | — | `text`, `orientation` |

## Actions, Menus & Overlays

| Component | Subcomponents | Key Props |
| :--- | :--- | :--- |
| `<vibe:button>` | `.group`, `.edit`, `.delete`, `.show`, `.swipe` | `variant` (`primary`, `secondary`, `outline`, `ghost`, `surface`, `destructive`/`danger`, `success`, `warning`, `info`, `link`, `default`), `size` (`xs`, `sm`, `md`, `lg`, `xl`, `icon-xs`..`icon-2xl`, `icon-10`, `icon-12`, `auto`, `none`), `type`, `href`, `loading`, `disabled`, `pulse`, `animation`, `navigate` (emits `.is-loading` & `vibe:loading`). **Use `class="rounded-full"` instead of `pill`.** |
| `<vibe:button.delete>` | — | `variant`, `size`, `title`, `message`, `confirmText`, `cancelText`, `action`, `url`, `ajax`, `method`, `headers`, `params`, `credentials`, `beforeRequest`, `request`, `onSuccess`, `onError` (also accepts `wire:click` / `@click`; shows confirmation alert before executing) |
| `<vibe:button.edit>` | — | `variant`, `size`, `href`, `url`, `method`, `headers`, `params`, `credentials`, `beforeRequest`, `request`, `target`, `action`, `data`, `onSuccess`, `onError`, `resetErrors`, `title` |
| `<vibe:button.show>` | — | `variant`, `size`, `url`, `target`, `method`, `headers`, `params`, `body`, `credentials`, `beforeRequest`, `request`, `title` |
| `<vibe:swipe>` | — | `name`, `value`, `id`, `type`, `size`, `variant`, `label`, `confirmedLabel`, `loadingLabel`, `threshold`, `autoReset`, `disabled`, `readonly`, `loading`, `haptic` |
| `<vibe:dropdown>` | `.trigger`, `.content`, `.items`, `.item`, `.label`, `.divider`, `.sub`, `.sub-trigger`, `.sub-items` | `id`, `keyboard`; content: `align`, `width`; item: `href`, `type`, `destructive`, `variant` |
| `<vibe:context>` | `.menu`, `.label`, `.item`, `.item.delete`, `.divider`, `.sub` | `menu` (matches `<vibe:context.menu id="...">`); menu: `id`, `width`, `closeOnClick` |
| `<vibe:modal>` | `.header`, `.content`, `.footer`, `.close` | Native `<dialog>` top-layer: `id`, `persist`, `dismissible`, `dismissibleButton`, `show`, `position` (`top`, `center`, `bottom`), `maxWidth`/`size` (`sm`..`7xl`, `full`), `teleport`, `variant`, `animation` (`pop` default, `bounce`, `shake`, `pulse`, `wobble`, `false`), `containerClass`, `backdropClass` |

## Forms & Inputs

| Component | Subcomponents | Key Props |
| :--- | :--- | :--- |
| `<vibe:form>` | — | `id`, `ajax` (default `true`), `saveToStorage`, `storageType` (`session`, `local`), `expireHours`, `status` (`toast`, `alert`, `true`, `false`), `delay`, `redirectTo`, `onSuccess`, `onError`, `confirmPassword`, `confirmPasswordUrl`, `headers`, `params`, `credentials`, `beforeRequest`, `request`, `locale` |
| `<vibe:input>` | `.currency`, `.number`, `.phone`, `.otp`, `.quantity`, `.generate`, `.multiple`, `.file`, `.tags` | `label`, `id`, `type`, `name`, `description`, `size` (`xs`..`xl`), `variant` (`primary`, `outline`, `filled`, `flush`, `ghost`), `info`, `error`, `errorName`, `wrapperClass`, `icon`, `trailingIcon`, `prefix`, `suffix`, `disabled`, `readonly`, `viewable` (for `type="password"`), `animation`; `.generate` also supports `url`, `method`, `checkUrl`, `checkMethod`, `headers`, `checkHeaders`, `params`, `credentials`, `beforeRequest`, `request`. **Use `class="rounded-full"` instead of `pill`.** |
| `<vibe:textarea>` | `.prompt` | `label`, `id`, `name`, `rows`, `placeholder`, `size`, `variant`, `autoResize`, `showCount`, `maxlength`, `description`, `info`, `error`, `errorName`, `wrapperClass`, `animation`; `.prompt` AI composer adds `filesName`, `filesWireModel`, `accept`, `multiple`, `maxFiles`, `maxSize`, `allowPaste`, `allowDrop`, `preview`, `previewPosition`, `lightbox`, `enterToSubmit`, `showAttachButton`, `showSubmitButton`, `loading`, `clearOnSubmit`, `maxHeight`, plus slots `header`, `toolbarStart`, `toolbarEnd`, `submitButton` |
| `<vibe:select>` | `.option`, `.group`, `.remote` | `label`, `id`, `name`, `options`, `value`, `placeholder`, `searchable`, `searchPlaceholder`, `multiple`, `clearable`, `min`, `max`, `separator`, `badgeVariant`, `colorCycle`, `placement`, `keyboard`, `size`, `variant`, `error`, `info`; `.remote` adds `api`, `method`, `searchParam`, `minChars`, `debounce`, `headers`, `params`, `credentials`, `beforeRequest`, `request`, `initialLabel`, `initialAvatar`, `initialIcon` |
| `<vibe:checkbox>` | `.group`, `.all` | `label`, `id`, `name`, `value`, `checked`, `indeterminate`, `description`, `info`, `error`, `size`, `variant`, `color`, `card`, `indicator`, `hideIndicator`; `.group`: `orientation`, `columns`, `required`, `disabled`, `checkAll`, `checkAllLabel`, `checkAllDescription`, `variant`, `size`; `.all`: master check-all trigger |
| `<vibe:radio>` | `.group` | `label`, `id`, `name`, `value`, `checked`, `description`, `size`, `variant`, `color`, `card`, `error`, `indicator`, `hideIndicator`; `.group`: `orientation`, `columns`, `required` |
| `<vibe:switch>` | `.group`, `.all` | `label`, `id`, `name`, `value`, `checked`, `description`, `size`, `variant`, `labelPlacement`, `disabled`, `error`; `.group`: `orientation`, `columns`, `required`, `disabled`, `checkAll`, `checkAllLabel`, `checkAllDescription`, `variant`, `size`, `labelPlacement`; `.all`: master toggle-all trigger |
| `<vibe:range>` | — | `label`, `id`, `name`, `min`, `max`, `step`, `value`, `size`, `variant`, `showValue`, `valuePrefix`, `valueSuffix`, `minLabel`, `maxLabel`, `marks`, `checkpoints`, `strict` |
| `<vibe:date-time>` | `.calendar`, `.header`, `.presets`, `.time` | `id`, `name`, `startName`, `endName`, `label`, `type`, `mode`, `value`, `format`, `displayFormat`, `time24`, `minDate`, `maxDate`, `disabledDates`, `disabledDaysOfWeek`, `inline`, `clearable`, `presets`, `dualMonth`, `size`, `variant`, `error` |
| `<vibe:editor>` | — | TinyMCE wrapper: `label`, `name`, `value`, `preset`, `height`, `minHeight`, `maxHeight`, `autoresize`, `menubar`, `toolbar`, `plugins`, `variables`, `uploadUrl`, `uploadDisk`, `uploadFolder`, `headers`, `uploadHeaders`, `params`, `uploadParams`, `credentials`, `uploadCredentials`, `beforeRequest`, `request` |
| `<vibe:filepond>` | — | `label`, `name`, `multiple`, `maxFiles`, `maxFileSize`, `acceptedFileTypes`, `accept`, `imagePreview`, `imageCrop`, `imageResize`, `avatar`, `server`, `presignUrl`, `headers`, `params`, `credentials`, `beforeRequest`, `request`, `chunkUploads`, `files`, `existingFiles`, `instantUpload`, `allowReorder`, `protectUpload` |
| `<vibe:dynamic-form>` | `.item`, `.empty` | Repeater field builder: `id`, `name`, `label`, `min`, `max`, `default`, `value`, `variant`, `allowReorder`, `allowDuplicate`, `collapsible`, `confirmDelete`, `schema`, `addText` |
| `<vibe:editable>` | Slots: `display`, `editor`, `icon`, `prefix`, `suffix` | Minimal zero-idle-DOM inline editor (Hybrid persistence): use `:url` + `method` (default `PATCH`) shorthand for standalone table cells, wrap inside `<vibe:form>` for multi-field cards/advanced HTTP hooks (auto-submits when submitless, or batch submits with submit button & `422` field error mapping), or use `wire:model` / `wireSave` + `:wireParams` for Livewire/DataTables (no built-in pencil icon—use `<x-slot:icon>`; buttonless `actions=false` default using Enter/blur/Esc, optional `:actions="true"`; auto-mounts `<vibe:select>`, `<vibe:date-time>`, `<vibe:textarea>` unless `:native="true"`): `name`, `value`, `displayValue`, `url`, `method`, `type`, `options`, `searchable`, `clearable`, `native`, `label`, `description`, `placeholder`, `emptyText`, `variant`, `size`, `trigger`, `icon`, `showEditIcon`, `block`, `actions`, `actionLayout`, `saveOnBlur`, `saveOnChange`, `submitOnEnter`, `autoResize`, `rows`, `disabled`, `readonly`, `required`, `error`, `errorName`, `savedToast`, `editLabel`, `saveLabel`, `cancelLabel`, `wrapperClass` |

## Data Display, Feedback & Utilities

| Component | Subcomponents | Key Props |
| :--- | :--- | :--- |
| `<vibe:card>` | `.header`, `.title`, `.description`, `.content`, `.footer`, `.alert`, `.empty` | Anatomy classes `.card`, `.card-header`, `.card-title`, `.card-description`, `.card-content`, `.card-footer`, `.card-alert`, `.card-empty`; `variant` (`default`, `outline`, `ghost`, `flat`, `muted`, `elevated`, `container`); `.alert`: `variant`, `appearance`, `size`, `title`, `description`, `icon`, `dismissible`, `rounded`, `animation`; `.empty`: delegates to `<vibe:empty variant="compact">` |
| `<vibe:badge>` | — | `variant`, `size`, `icon`, `trailingIcon`, `prefix`, `suffix`, `dot`, `dotPulse`, `pulse`, `animation`, `dismissible`, `href`, `navigate` |
| `<vibe:avatar>` | `.group` | `src`, `alt`, `name`, `initials`, `size`, `shape`, `indicator`, `color`; `.group`: `limit`, `total`, `size`, `overlap` |
| `<vibe:table>` | `.header`, `.column`, `.rows`, `.row`, `.cell`, `.footer`, `.empty` | `variant`, `size` (`sm`/`md`/`lg`), `show-size-control`, `dense`, `hoverable`, `caption`, `containerClass`, `sticky-header`, `sticky-footer`, `max-height`, `selectable` (enables Shift+Click & Shift+Drag + `vibe-table-selection-change`), `resizable`, `min-column-width`, `reorder-rows`, `reorder-columns`, `storage-key`; `.column`: `column-key`, `width`, `min-width`, `max-width`, `resizable`, `reorderable`, `pin` (`left`/`right`); `.footer`: `sticky`; `.cell`: `pin` (`left`/`right`); `.row`: `selected`, `clickable`, `value`, `reorderable` |
| `<vibe:datatable>` | — | `component` (Livewire DataTable alias/class), `variant` (`default`, `striped`, `zebra`, `bordered`), `bordered`, `striped`, `zebra`, `lazy`; supports `collapseAlways()` / `collapseOnTablet()` / `collapseOnMobile()` detail rows with Vibe-themed chevron drawer |
| `<vibe:grid>` | `.toolbar`, `.item`, `.card`, `.empty` | Resizable/reorderable dashboard grid: `id`, `cols`, `gap`, `responsive`, `persist`, `resizable`, `reorderable`, `storageKey`; `.empty` spans full columns (`grid-column: 1 / -1`) via `<vibe:empty variant="dashed">` |
| `<vibe:grid-list>` | `.item`, `.card`, `.empty` | Switchable grid/list container: `id`, `title`, `description`, `badge`, `defaultLayout`, `gridClasses`, `listClasses`, `showSwitcher` |
| `<vibe:todo>` | `.header`, `.title`, `.description`, `.input`, `.group`, `.item`, `.content`, `.subitem`, `.subtask`, `.footer`, `.empty` | `id`, `mode`, `name`, `reorderable`, `persist`, `endpoint`, `reorderUrl`, `toggleUrl`, `deleteUrl`, `addUrl`, `updateUrl`, `headers`, `params`, `credentials`, `beforeRequest`, `request`, `wireReorder`, `wireToggle`, `wireDelete`, `wireAdd`, `wireUpdate`, `layout`, `editable`, `quickAdd`, `searchable` |
| `<vibe:calendar>` | `headerStart`, `headerEnd`, `empty` | Schedule & agenda calendar (`month`, `week`, `day`, `agenda`): `id`, `events`, `categories`, `defaultView`, `views`, `date`, `firstDayOfWeek`, `startHour`, `endHour`, `hourHeight`, `maxEventsPerDay`, `showTodayButton`, `showViewSwitcher`, `showCategoryFilter`, `searchable`, `showOutsideDays`, `weekendTint`, `detailModal`, `locale`, `emptyTitle`, `emptyDescription`, `variant` (`card`, `bordered`, `minimal`); dispatches `vibe:calendar-event-click` (cancelable), `vibe:calendar-date-click`, `vibe:calendar-view-change`, `vibe:calendar-navigate` |
| `<vibe:chat>` | `header`, `composer`, `footer`, `empty` (.bubble: `header`, `avatarSlot`, `replySlot`, `attachmentsSlot`, `extras`, `actions`, `buttons`, `footer`; .confirm: `header`, `body`, `actions`, `resolved`) | Conversation log (`<vibe:chat>`, `.header`, `.content`, `.footer`) + message bubble (`<vibe:chat.bubble>`), human-in-the-loop confirmation (`<vibe:chat.confirm>` with `type="action\|code\|question\|summary"`, `blocking`, `expiresAt`), typing dots (`<vibe:chat.typing>`), and date divider (`<vibe:chat.date>`): `align` (`split`, `left`, `right`), `gap`, `autoScroll`, `fullHeight`, `surface`, `label`, `locale` |
| `<vibe:chart>` | `.empty` | Chart.js v4 wrapper: `id`, `config`, `type`, `data`, `options`, `height`, `sparkline`, `zoom`, `label`/`aria-label`, default fallback `<canvas>` slot (supports vertical/horizontal `indexAxis`, grouped stacks, `fill.above`/`below`, `segment` & tick/`onClick` string callbacks, `logarithmic` scale, object `parsing`, `plugins.title`/`subtitle`/`beforeDraw` hooks, `decimation`, `VibeChart.{create,update,download,zoom,resetZoom,pan,resolveColor}`); `.empty`: `<vibe:empty variant="card" icon="chart">` with optional `height` |
| `<vibe:highlight>` | — | Syntax-highlighted code block: `code`, `language`/`lang`, `title`, `filename`, `theme`, `copyable`, `lineNumbers`, `lines`, `wrap`, `maxHeight` |
| `<vibe:clipboard>` | — | Accessible copy trigger / read-only field: `value`, `target`, `variant` (`outline`, `ghost`, `primary`, `secondary`, `surface`, `default`, `field`, `code`), `size` (`xs`..`xl`), `label`, `description`, `copyLabel`, `copiedLabel`, `failedLabel`, `bubble` (`top`, `bottom`, `left`, `right`, `false`), `duration`, `toast`, `masked`, `prefix`, `ariaLabel`, `disabled` (powered by `VibeClipboard` / `$vibe.copy`) |
| `<vibe:display.qrcode>` | — | `value`, `size`, `level`, `color`, `background`, `margin`, `downloadable`, `copyable`, `label`, `id` |
| `<vibe:image>` | `.gallery`, `.lightbox` | `src`, `alt`, `name`, `initials`, `lazy`, `priority`, `fallback`, `skeleton`, `caption`, `zoom`, `zoomIcon`, `preview`, `previewSrc`, `group` |
| `<vibe:slider>` | `.item`, `.caption`, `.prev`, `.next`, `.indicators`, `.fullscreen` | `id`, `label`, `value`, `default`, `cols` (int, `'auto'`, responsive string/array), `gap`, `step` (`1`, `'page'`), `orientation`, `align`, `snap`, `peek`, `aspect`, `variant`, `effect` (`slide`, `fade`, `zoom-fade`, `slide-up`, `ken-burns`, `scale`, `coverflow`, `lift`), `duration`, `loop`, `draggable`, `autoplay`, `pauseOnHover`, `pauseOnFocus`, `playButton`, `keyboard`, `fullscreen`, `fullscreenPosition` (`media`, `top-right`, `top-left`, `controls`, `custom`, `none`), `fullscreenSync`, `group`, `zoom`, `controls`, `controlsPosition`, `controlsVariant`, `controlsSize`, `counter`, `indicators` (`dots`, `pills`, `bars`, `numbers`, `fraction`, `progress`, `thumbnails`, `none`), `indicatorsPosition` (`bottom`, `bottom-inside`, `top`, `top-inside`, `left`, `left-inside`, `right`, `right-inside`), `indicatorVariant`, `items` (plus `<vibe:slider.item>` `video`/`poster`/`autoplayVideo`/`videoControls`/`muted`/`loopVideo`/`scrim`) |
| `<vibe:accordion>` | `.item`, `.heading`, `.trigger`, `.content`, `.panel` | `type` (`single`, `multiple`), `collapsible`, `selected`/`value`/`default`, `variant`, `size`, `chevron`, `chevronPosition`, `disabled` |
| `<vibe:alert>` | — | Global alert host: `position` (`center`, `top-right`, `top-left`, `bottom-right`, `bottom-left`, `top-center`, `bottom-center`), `align`, `timeout`, `sound` (inherits `config('vibe.sounds.alert')`), `blur`, `closeOnOutside`, `persist`, `animation` |
| `<vibe:toast>` | — | Global toast host: `position`, `timeout`, `sound` (inherits `config('vibe.sounds.toast')`), `animation`, `max`, `dedupMs`, `compact` |
| `<vibe:show>` | `.each` | Client-side reactive display for modals/drawers (`vibe:show`, `vibe:show:each`, `vibe:show:attr`, `vibe:show:html`, `vibe:show:empty`): `key`, `as`, `html`, `attr` |
| `<vibe:preview>` | `.content`, `.code` | Interactive component showcase with code preview and theme/viewport switcher |
| `<vibe:seo>` | `.favicon` | `title`, `titleTemplate`, `siteName`, `description`, `keywords`, `image`, `canonical`, `robots`, `schema`, `breadcrumbs`, `faq`, `socials` |

## Common Usage Patterns

### Modal & Confirmed Delete
```blade
<vibe:button variant="primary" @click="$dispatch('open-modal', 'create-user')">
    Add User
</vibe:button>

<vibe:modal id="create-user" maxWidth="lg">
    <vibe:modal.header>
        <h3 class="text-base font-semibold">Create User</h3>
    </vibe:modal.header>
    <vibe:form action="{{ route('users.store') }}" method="POST" onSuccess="$vibe.modal('create-user').close(); $vibe.toast.success('User saved');">
        @csrf
        <vibe:modal.content class="space-y-4">
            <vibe:input name="name" label="Name" required />
            <vibe:input name="email" type="email" label="Email" required />
        </vibe:modal.content>
        <vibe:modal.footer>
            <vibe:modal.close>
                <vibe:button variant="ghost">Cancel</vibe:button>
            </vibe:modal.close>
            <vibe:button type="submit" variant="primary">Save</vibe:button>
        </vibe:modal.footer>
    </vibe:form>
</vibe:modal>

<vibe:button.delete wire:click="delete({{ $user->id }})" />
```

### Livewire DataTable
Extend `Teknovate\VibeUi\DataTable\VibeDataTableComponent` (generated by `php artisan vibe:table UsersTable --model=User`), configure visual variants with `$this->setVariant('zebra'|'striped'|'bordered'|'default')` or composable `$this->setBorderedEnabled()` / `$this->setStripedEnabled()` / `$this->setZebraEnabled()`, enable layout features via `setResizableColumnsEnabled()`, `setColumnReorderEnabled()`, `setDensityToggleEnabled()`, `setDensity('compact'|'default'|'relaxed')`, `setLayoutStorageKey('key')`, `setStickyHeaderEnabled()`, `setStickyFooterEnabled()`, `setTableMaxHeight('420px')`, and `setPinnedColumns(['id' => 'left', 'actions' => 'right'])`, enable full-spec features via `setSecondaryHeaderStatus(true)` (per-column search), `setFooterStatus(true)` + `->footer(...)` (aggregates), `setBulkActions([...])` (floating bulk dock + Select All + Shift+Click/Shift+Drag unless `setDragSelectDisabled()`), `setContextMenuEnabled()` + `contextData($row)` / `contextMenu()` (right-click row context menu), and `Teknovate\VibeUi\DataTable\EditableColumn::make(...)` (or `$this->editableColumn(...)`) with unique `->idPrefix(...)` when multiple editable tables share a page, and render in Blade with:
```blade
<vibe:datatable component="users-table" variant="zebra" />
```

### Custom API Requests & Auth Tokens
API-enabled components (`<vibe:select.remote>`, `<vibe:form>`, `<vibe:input.generate>`, `<vibe:todo mode="api">`, `<vibe:button.show>`, `<vibe:button.edit>`, `<vibe:button.delete ajax>`, `<vibe:context.item.delete ajax>`, `<vibe:editor>`, `<vibe:filepond>`) accept `headers`, `params`, `credentials`, `beforeRequest`, and `request` (pass `null` header values such as `['X-Requested-With' => null]` to omit default headers on strict CORS APIs), and share global config via:
```js
window.$vibe?.configureApi({ headers: () => ({ Authorization: `Bearer ${localStorage.getItem('token')}` }) });
```
