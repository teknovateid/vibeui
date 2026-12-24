<?php

use Illuminate\Support\Facades\Blade;

describe('Vibe DataTable Component & Boot Lifecycle', function () {
    it('renders the datatable wrapper and bordered styles properly', function () {
        $html = Blade::render('<vibe:datatable bordered><div>Table Content</div></vibe:datatable>');

        expect($html)
            ->toContain('Table Content')
            ->toContain('border-collapse')
            ->toContain('[&_th]:border-table-border');
    });

    it('pushes datatable.js via @pushOnce to head without importing it in app.js or theme.js', function () {
        $appJs = file_get_contents(resource_path('js/vibe/app.js'));
        $themeJs = file_get_contents(resource_path('js/vibe/theme.js'));
        $indexBlade = file_get_contents(resource_path('views/vibe/datatable/index.blade.php'));
        $datatableBlade = file_get_contents(resource_path('views/vibe/datatable/datatable.blade.php'));

        expect($appJs)->not->toContain('datatable')
            ->and($themeJs)->not->toContain("from './datatable'")
            ->and($indexBlade)->toContain("@pushOnce('head', 'vibe-datatable-scripts')")
            ->and($indexBlade)->toContain("@vite(['resources/js/vibe/datatable.js'])")
            ->and($datatableBlade)->toContain("@pushOnce('head', 'vibe-datatable-scripts')")
            ->and($datatableBlade)->toContain("@vite(['resources/js/vibe/datatable.js'])");
    });

    it('guards Alpine.initTree with wireRoot.__livewire check, defines Rappasoft v3 bulk action methods, and clears _x_marker on subtree reset in datatable.js', function () {
        $datatableJs = file_get_contents(resource_path('js/vibe/datatable.js'));
        $datatableBlade = file_get_contents(resource_path('views/vibe/datatable/datatable.blade.php'));

        expect($datatableJs)
            ->toContain('export function registerLivewireTableComponents')
            ->toContain('export function ensureDatatablesReady')
            ->toContain('export function resetAlpineSubtree')
            ->toContain('setAlpineBulkActions(e)')
            ->toContain('setPrimaryKeyName(e)')
            ->toContain("hideBulkActionsWhenEmpty: validWire ? i.entangle('hideBulkActionsWhenEmpty') : true")
            ->toContain('delete node._x_marker;')
            ->toContain('delete node._x_dataStack;')
            ->toContain("const wireRoot = el.closest('[wire\\\\:id]');")
            ->toContain('if (!wireRoot.__livewire)')
            ->toContain("document.addEventListener('livewire:initialized'")
            ->toContain("document.addEventListener('livewire:navigated'")
            ->toContain("window.dispatchEvent(new CustomEvent('vibe-datatable-ready'));")
            ->and($datatableBlade)
            ->toContain('setAlpineBulkActions() {}')
            ->toContain('setPrimaryKeyName() {}')
            ->toContain('hideBulkActionsWhenEmpty: @js((bool) $this->getHideBulkActionsWhenEmptyStatus())');
    });

    it('does not strip x-cloak from child elements inside datatable views or theme.js', function () {
        $themeJs = file_get_contents(resource_path('js/vibe/theme.js'));
        $indexBlade = file_get_contents(resource_path('views/vibe/datatable/index.blade.php'));
        $datatableBlade = file_get_contents(resource_path('views/vibe/datatable/datatable.blade.php'));

        expect($themeJs)->not->toContain('.vibe-datatable-root [x-cloak]')
            ->and($indexBlade)->not->toContain("querySelectorAll('[x-cloak]')")
            ->and($datatableBlade)->not->toContain("querySelectorAll('[x-cloak]')");
    });

    it('renders the /docs/datatable documentation page and Livewire DemoBasicTable component cleanly', function () {
        $this->withVite();

        $response = $this->get('/docs/blade/datatable');

        $response->assertStatus(200);
        $response->assertSee('datatable.js', false);
        $response->assertSee('window.VibeInitDataTable', false);
        $response->assertSee('kolom-editable', false);
        $response->assertSee('DemoEditableTable', false);
        $response->assertSee('data-vibe-shared-template', false);
        $response->assertSee('editable.js', false);

        \Livewire\Livewire::test(\App\Livewire\DemoBasicTable::class)
            ->assertStatus(200)
            ->assertSee('vibe-datatable-root', false)
            ->assertSee('laravellivewiretable', false)
            ->assertDontSee('vibe:datatable:bulk-select', false)
            ->assertDontSee('vibe:datatable:drag-select', false);

        \Livewire\Livewire::test(\App\Livewire\DemoBulkTable::class)
            ->assertStatus(200)
            ->assertSee('vibe:datatable:bulk-select="true"', false)
            ->assertSee('vibe:datatable:confirm-unselect-title="', false)
            ->assertSee('vibe:datatable:drag-select="true"', false);
    });

    it('respects setDragSelectDisabled on VibeDataTableComponent', function () {
        $table = new class extends \Teknovate\VibeUi\DataTable\VibeDataTableComponent {
            public function configure(): void
            {
                parent::configure();
                $this->setPrimaryKey('id')
                    ->setBulkActions(['export' => 'Export'])
                    ->setDragSelectDisabled();
            }

            public function columns(): array
            {
                return [\Rappasoft\LaravelLivewireTables\Views\Column::make('ID', 'id')];
            }

            public function builder(): \Illuminate\Database\Eloquent\Builder
            {
                return \App\Models\User::query();
            }
        };

        $table->configure();
        expect($table->getDragSelectStatus())->toBeFalse();
    });

    it('synchronizes DataTable Shift+Drag selection with selectedItems, selectAllStatus, rowIsSelectable, and reordering guard in datatable.js', function () {
        $nodeBin = trim((string) shell_exec('which node'));
        if ($nodeBin === '') {
            $this->markTestSkipped('Node.js binary not found in environment.');
        }

        $script = <<<'JS'
import assert from 'node:assert/strict';
import fs from 'node:fs';
import { pathToFileURL } from 'node:url';

const makeEl = (tag) => {
    const attrs = new Map();
    const listeners = new Map();
    const classes = new Set();
    const el = {
        tagName: tag.toUpperCase(),
        nodeType: 1,
        children: [],
        parentNode: null,
        dataset: {},
        style: {},
        classList: {
            add: (...c) => c.forEach((x) => classes.add(x)),
            remove: (...c) => c.forEach((x) => classes.delete(x)),
            contains: (c) => classes.has(c),
            toggle: (c, f) => { const add = f === undefined ? !classes.has(c) : Boolean(f); if (add) classes.add(c); else classes.delete(c); return add; },
        },
        setAttribute(k, v) { attrs.set(k, String(v)); if (k === 'id') el.id = String(v); if (k === 'type') el.type = String(v); if (k === 'class') { el.className = v; String(v).split(/\s+/).filter(Boolean).forEach((c) => classes.add(c)); } },
        getAttribute(k) { return attrs.has(k) ? attrs.get(k) : null; },
        hasAttribute(k) { return attrs.has(k); },
        removeAttribute(k) { attrs.delete(k); },
        appendChild(c) { c.parentNode = el; el.children.push(c); return c; },
        remove() { if (el.parentNode) el.parentNode.children = el.parentNode.children.filter((x) => x !== el); el.parentNode = null; },
        addEventListener(t, fn) { if (!listeners.has(t)) listeners.set(t, []); listeners.get(t).push(fn); },
        removeEventListener(t, fn) { listeners.set(t, (listeners.get(t) || []).filter((f) => f !== fn)); },
        dispatchEvent(evt) {
            evt.target = evt.target || el;
            (listeners.get(evt.type) || []).slice().forEach((fn) => fn.call(el, evt));
            if (evt.bubbles && el.parentNode) el.parentNode.dispatchEvent(evt);
            return !evt.defaultPrevented;
        },
        closest(sel) {
            let cur = el;
            const parts = sel.split(',').map((s) => s.trim());
            while (cur && cur.nodeType === 1) {
                for (const p of parts) {
                    if (matchesPart(cur, p)) return cur;
                }
                cur = cur.parentNode;
            }
            return null;
        },
        matches(sel) { return sel.split(',').some((p) => matchesPart(el, p.trim())); },
        querySelectorAll(sel) {
            const res = [];
            const visit = (n) => {
                for (const c of n.children || []) {
                    if (c.matches(sel)) res.push(c);
                    visit(c);
                }
            };
            visit(el);
            return res;
        },
        querySelector(sel) { return el.querySelectorAll(sel)[0] || null; },
        getBoundingClientRect: () => el._rect || { left: 0, top: 0, right: 0, bottom: 0, width: 0, height: 0 },
    };
    return el;
};

const matchesPart = (el, p) => {
    if (p === 'tr') return el.tagName === 'TR';
    if (p === 'table') return el.tagName === 'TABLE';
    if (p === 'tbody > tr[rowpk]') return el.tagName === 'TR' && el.hasAttribute('rowpk') && el.parentNode?.tagName === 'TBODY';
    if (p === 'td input[type="checkbox"][value]') return el.tagName === 'INPUT' && el.type === 'checkbox' && el.hasAttribute('value') && Boolean(el.closest('td'));
    if (p === 'td') return el.tagName === 'TD';
    if (p === '[wire\\:id]') return el.hasAttribute('wire:id');
    if (p === '[x-data*="laravellivewiretable"]') return (el.getAttribute('x-data') || '').includes('laravellivewiretable');
    if (p === 'table[vibe\\:datatable\\:drag-select="true"]') return el.tagName === 'TABLE' && el.getAttribute('vibe:datatable:drag-select') === 'true';
    if (p === '.vibe-datatable-root') return el.classList.contains('vibe-datatable-root');
    if (p === '.vibe-drag-select-indicator') return el.classList.contains('vibe-drag-select-indicator');
    if (p === 'table[vibe\\:datatable\\:bulk-select="true"]') return el.tagName === 'TABLE' && el.getAttribute('vibe:datatable:bulk-select') === 'true';
    if (p === 'dialog[open]') return el.tagName === 'DIALOG' && (el.open || el.hasAttribute('open'));
    if (p === '.vibe-sheet.is-expanded.vibe-sheet-fixed') return el.classList.contains('vibe-sheet') && el.classList.contains('is-expanded') && el.classList.contains('vibe-sheet-fixed');
    if (p === '.vibe-dropdown-menu') return el.classList.contains('vibe-dropdown-menu');
    if (p === '.vibe-editable.is-editing') return el.classList.contains('vibe-editable') && el.classList.contains('is-editing');
    if (p === '[role="alertdialog"]') return el.getAttribute('role') === 'alertdialog';
    if (p === '[id]') return el.hasAttribute('id');
    if (p === '.overflow-x-auto' || p === '.overflow-y-auto') return el.classList.contains(p.slice(1));
    return false;
};

const winListeners = new Map();
const docListeners = new Map();
const dispatchedAlerts = [];
const body = makeEl('body');
class FakeEvent {
    constructor(type, opts = {}) {
        this.type = type;
        this.bubbles = !!opts.bubbles;
        this.defaultPrevented = false;
        Object.assign(this, opts);
    }
    preventDefault() { this.defaultPrevented = true; }
    stopPropagation() {}
}
const dispatchWin = (evt) => (winListeners.get(evt.type) || []).slice().forEach((fn) => fn(evt));
const dispatchEscape = (evtOpts = {}) => {
    const evt = new FakeEvent('keydown', { key: 'Escape', ...evtOpts });
    (docListeners.get('keydown') || []).slice().forEach((fn) => fn(evt));
    dispatchWin(evt);
    return evt;
};

globalThis.Element = class {};
globalThis.window = {
    innerWidth: 1200,
    innerHeight: 800,
    Alpine: { data() {}, initTree() {}, destroyTree() {} },
    Livewire: { initialRenderIsFinished: true },
    addEventListener(t, fn) { if (!winListeners.has(t)) winListeners.set(t, []); winListeners.get(t).push(fn); },
    removeEventListener(t, fn) { winListeners.set(t, (winListeners.get(t) || []).filter((f) => f !== fn)); },
    dispatchEvent(evt) { if (evt?.type === 'alert') dispatchedAlerts.push(evt.detail); },
    getSelection: () => ({ removeAllRanges() {} }),
};
globalThis.document = {
    nodeType: 1,
    body,
    documentElement: { clientWidth: 1200, clientHeight: 800 },
    createElement: (tag) => makeEl(tag),
    getElementById: (id) => (id === 'vibe-alert-container' ? body.querySelectorAll('[id]').find((n) => n.id === id) || null : null),
    addEventListener(t, fn) { if (!docListeners.has(t)) docListeners.set(t, []); docListeners.get(t).push(fn); },
    removeEventListener(t, fn) { docListeners.set(t, (docListeners.get(t) || []).filter((f) => f !== fn)); },
    querySelector: (s) => body.querySelector(s),
    querySelectorAll: (s) => body.querySelectorAll(s),
};
globalThis.CustomEvent = FakeEvent;
globalThis.Event = FakeEvent;

const coreUrl = pathToFileURL(process.argv[2]).href;
const tempDt = fs.mkdtempSync('/tmp/vibe_dt_test_') + '/datatable.mjs';
const dtSrc = fs.readFileSync(process.argv[3], 'utf8').replace("from './core.js'", `from '${coreUrl}'`);
fs.writeFileSync(tempDt, dtSrc);

const { ensureDatatablesReady } = await import(pathToFileURL(tempDt).href);

const wireRoot = makeEl('div');
wireRoot.setAttribute('wire:id', 'dt-1');
wireRoot.__livewire = {};

const alpineRoot = makeEl('div');
alpineRoot.setAttribute('x-data', 'laravellivewiretable($wire)');
const scope = {
    setTableId() {},
    setAlpineBulkActions() {},
    setPrimaryKeyName() {},
    __hasLivewireWire: true,
    showBulkActionsAlpine: true,
    currentlyReorderingStatus: false,
    selectAllStatus: false,
    selectedItems: ['1'], // Pre-existing selection on page 1
};
alpineRoot._x_dataStack = [scope];

const dtTable = makeEl('table');
dtTable.setAttribute('vibe:datatable:bulk-select', 'true');
dtTable.setAttribute('vibe:datatable:drag-select', 'true');
dtTable.setAttribute('vibe:datatable:drag-label-select', 'Memilih :count data');
dtTable.setAttribute('vibe:datatable:drag-label-deselect', 'Membatalkan :count data');
dtTable.setAttribute('vibe:datatable:confirm-unselect-title', 'Batalkan Pilihan?');
dtTable.setAttribute('vibe:datatable:confirm-unselect-message', 'Batalkan :count data?');
dtTable.setAttribute('vibe:datatable:confirm-unselect-confirm', 'Batalkan Pilihan');
dtTable.setAttribute('vibe:datatable:confirm-unselect-cancel', 'Batal');
const tbody = makeEl('tbody');

const makeRow = (pk, idx, selectable = true) => {
    const tr = makeEl('tr');
    if (pk !== null) tr.setAttribute('rowpk', pk);
    tr._rect = { left: 0, top: idx * 44, right: 500, bottom: (idx + 1) * 44, width: 500, height: 44 };
    const tdCb = makeEl('td');
    tdCb.setAttribute('class', 'vibe-datatable-bulk-cell');
    let cb = null;
    if (selectable) {
        cb = makeEl('input');
        cb.setAttribute('type', 'checkbox');
        cb.setAttribute('value', pk);
        cb.checked = false;
        tdCb.appendChild(cb);
    }
    const tdName = makeEl('td');
    const tdSwitch = makeEl('td');
    const statusSwitch = makeEl('input');
    statusSwitch.setAttribute('type', 'checkbox');
    statusSwitch.setAttribute('role', 'switch');
    statusSwitch.setAttribute('value', '1');
    statusSwitch.checked = true;
    tdSwitch.appendChild(statusSwitch);
    tr.appendChild(tdCb);
    tr.appendChild(tdName);
    tr.appendChild(tdSwitch);
    tbody.appendChild(tr);
    return { tr, tdName, cb, statusSwitch };
};

const r10 = makeRow('10', 0, true);
const r11 = makeRow('11', 1, true);
const r12 = makeRow('12', 2, false); // Not selectable ($this->rowIsSelectable === false)
const r13 = makeRow('13', 3, true);
makeRow(null, 4, false); // Skeleton row without rowpk

dtTable.appendChild(tbody);
alpineRoot.appendChild(dtTable);
wireRoot.appendChild(alpineRoot);
body.appendChild(wireRoot);

ensureDatatablesReady(body);

// 0) Shift readiness indicator on table hover when Shift is held
dtTable.dispatchEvent(new FakeEvent('mouseenter', { shiftKey: false }));
dispatchWin(new FakeEvent('keydown', { key: 'Shift' }));
assert.equal(dtTable.classList.contains('vibe-table-shift-ready'), true, 'Shift key while hovering must activate readiness indicator');
dispatchWin(new FakeEvent('keyup', { key: 'Shift' }));
assert.equal(dtTable.classList.contains('vibe-table-shift-ready'), false, 'Releasing Shift key must clear readiness indicator');

// 1) Shift + Drag across rows 10..13 adds 10, 11, 13 while preserving '1' and skipping non-selectable row 12
r10.tdName.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 80, clientY: 15, bubbles: true }));
assert.equal(dtTable.classList.contains('vibe-table-drag-selecting'), true, 'mousedown must mark active drag-selecting table immediately');
assert.equal(r10.tr.classList.contains('vibe-row-drag-selecting'), true, 'Anchor row must highlight immediately on mousedown');
assert.equal(r10.cb.checked, true, 'Anchor checkbox must preview-check live on mousedown');
dispatchWin(new FakeEvent('mousemove', { shiftKey: true, buttons: 1, clientX: 80, clientY: 140, target: r13.tdName }));
assert.equal(r11.tr.classList.contains('vibe-row-drag-selecting'), true, 'Hovered range rows must highlight live during drag');
assert.equal(r11.cb.checked, true, 'Hovered checkboxes must preview-check live during drag');
const pill = body.querySelectorAll('.vibe-drag-select-indicator')[0];
assert.ok(pill, 'Floating drag-select indicator pill must appear while dragging');
assert.equal(pill.classList.contains('is-deselect'), false);
assert.equal(pill.textContent, 'Memilih 3 data');
assert.match(String(pill.style.transform || ''), /^translate3d\(/, 'Floating pill must move via GPU translate3d without layout thrash');
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 80, clientY: 140 }));
assert.equal(body.querySelectorAll('.vibe-drag-select-indicator').length, 0, 'Floating indicator pill must remove on mouseup');
assert.deepEqual(scope.selectedItems.sort(), ['1', '10', '11', '13']);

// 1b) Escape during active drag cancels preview checkboxes, highlight classes, and indicator pill
r10.tr.classList.remove('vibe-row-drag-selecting');
r10.cb.checked = true;
r11.cb.checked = true;
r10.tdName.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 80, clientY: 15, bubbles: true }));
dispatchWin(new FakeEvent('mousemove', { shiftKey: true, buttons: 1, clientX: 80, clientY: 60, target: r11.tdName }));
assert.equal(r11.tr.classList.contains('vibe-row-drag-deselecting'), true);
assert.equal(r11.cb.checked, false);
dispatchWin(new FakeEvent('keydown', { key: 'Escape' }));
assert.equal(body.querySelectorAll('.vibe-drag-select-indicator').length, 0);
assert.equal(r11.tr.classList.contains('vibe-row-drag-deselecting'), false);
assert.equal(r11.cb.checked, true, 'Escape must restore pre-drag checkbox state');

// 2) Deselect Shift + Drag clears selectAllStatus when deselecting selected rows
scope.selectAllStatus = true;
r10.tdName.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 80, clientY: 15, bubbles: true }));
dispatchWin(new FakeEvent('mousemove', { shiftKey: true, buttons: 1, clientX: 80, clientY: 60, target: r11.tdName }));
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 80, clientY: 60 }));
assert.deepEqual(scope.selectedItems.sort(), ['1', '13']);
assert.equal(scope.selectAllStatus, false, 'Deselecting rows must clear selectAllStatus');

// 3) Disabled during reordering mode
scope.currentlyReorderingStatus = true;
r10.tdName.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 80, clientY: 15, bubbles: true }));
dispatchWin(new FakeEvent('mousemove', { shiftKey: true, buttons: 1, clientX: 80, clientY: 60, target: r11.tdName }));
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 80, clientY: 60 }));
assert.deepEqual(scope.selectedItems.sort(), ['1', '13'], 'Reordering mode must block Shift+Drag selection');

// 4) Shift + Click (0px movement) toggles 1 row when reordering is inactive
scope.currentlyReorderingStatus = false;
r11.tdName.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 80, clientY: 55, bubbles: true }));
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 80, clientY: 55 }));
assert.deepEqual(scope.selectedItems.sort(), ['1', '11', '13'], 'Shift+Click must select 1 DataTable row cleanly');

r11.tdName.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 80, clientY: 55, bubbles: true }));
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 80, clientY: 55 }));
assert.deepEqual(scope.selectedItems.sort(), ['1', '13'], 'Second Shift+Click must deselect that 1 DataTable row');

// 5) Escape-to-unselect confirmation respects blocking modals, sheets, dropdowns, and inline editors
const alertContainer = makeEl('div');
alertContainer.setAttribute('id', 'vibe-alert-container');
body.appendChild(alertContainer);
scope.clearSelected = () => { scope.selectedItems = []; scope.selectAllStatus = false; };

const modal = makeEl('dialog');
modal.open = true;
modal.setAttribute('open', '');
body.appendChild(modal);
dispatchEscape();
assert.equal(dispatchedAlerts.length, 0, 'Escape must NOT show unselect alert while a modal is open');
modal.remove();

const sheet = makeEl('aside');
sheet.setAttribute('class', 'vibe-sheet is-expanded vibe-sheet-fixed');
body.appendChild(sheet);
dispatchEscape();
assert.equal(dispatchedAlerts.length, 0, 'Escape must NOT show unselect alert while an overlay sheet is open');
sheet.remove();

const menu = makeEl('div');
menu.setAttribute('class', 'vibe-dropdown-menu');
body.appendChild(menu);
dispatchEscape();
assert.equal(dispatchedAlerts.length, 0, 'Escape must NOT show unselect alert while a dropdown menu is open');
menu.remove();

const inlineEd = makeEl('span');
inlineEd.setAttribute('class', 'vibe-editable is-editing');
body.appendChild(inlineEd);
dispatchEscape();
assert.equal(dispatchedAlerts.length, 0, 'Escape must NOT show unselect alert while an inline editor is open');
inlineEd.remove();

// With no blocking overlay open, Escape opens confirmation alert with count and clears on confirm
dispatchEscape();
assert.equal(dispatchedAlerts.length, 1, 'Escape must open unselect confirmation alert when selection exists and no overlay is open');
assert.equal(dispatchedAlerts[0].type, 'confirm');
assert.equal(dispatchedAlerts[0].animation, 'shake');
assert.equal(dispatchedAlerts[0].blocking, true);
assert.equal(dispatchedAlerts[0].closeOnOutside, false);
assert.equal(dispatchedAlerts[0].persist, false);
assert.equal(dispatchedAlerts[0].message, 'Batalkan 2 data?');
assert.deepEqual(scope.selectedItems.sort(), ['1', '13'], 'Selection must remain until user confirms');
dispatchedAlerts[0].confirmButton.action();
assert.deepEqual(scope.selectedItems, [], 'Confirming alert must clear selected rows');
assert.equal(r10.statusSwitch.checked, true, 'Confirming bulk unselect must leave non-bulk switches checked');

// Escape with empty selection does not trigger confirmation alert
dispatchedAlerts.length = 0;
dispatchEscape();
assert.equal(dispatchedAlerts.length, 0, 'Escape must do nothing when no data is selected');

console.log('datatable.js Shift+Drag, Shift+Click & Escape unselect tests passed');
JS;

        $tmpFile = tempnam(sys_get_temp_dir(), 'vibe_dt_js_');
        file_put_contents($tmpFile, $script);

        try {
            $cmd = escapeshellarg($nodeBin)
                . ' ' . escapeshellarg($tmpFile)
                . ' ' . escapeshellarg(resource_path('js/vibe/core.js'))
                . ' ' . escapeshellarg(resource_path('js/vibe/datatable.js'))
                . ' 2>&1';
            exec($cmd, $output, $exitCode);
            expect($exitCode)->toBe(0, implode("\n", $output));
        } finally {
            @unlink($tmpFile);
        }
    });

    it('aligns bulk-actions header and body checkboxes identically and renders vertical dropdown menu items with overflow protection', function () {
        $html = \Livewire\Livewire::test(\App\Livewire\DemoBulkTable::class)->html();

        expect(preg_match('/<th[^>]*wire:key="bulk_table-thead-bulk-actions"[^>]*class="([^"]+)"/s', $html, $thMatch))->toBe(1)
            ->and($thMatch[1])->toContain('w-14', 'min-w-14', 'px-2', 'text-center', 'align-middle')
            ->and(preg_match('/<td[^>]*wire:key="bulk_table-tbody-td-bulk-actions-td-[^"]*"[^>]*class="([^"]+)"/s', $html, $tdMatch))->toBe(1)
            ->and($tdMatch[1])->toContain('w-14', 'min-w-14', 'px-2', 'text-center', 'align-middle')
            ->and($html)->toContain('vibe:datatable:drag-label-select="')
            ->and($html)->toContain('vibe:datatable:drag-label-deselect="')
            ->and(preg_match('/<th[^>]*bulk-actions[^>]*>.*?<\/th>/s', $html, $fullTh))->toBe(1)
            ->and($fullTh[0])->toContain('class="flex items-center justify-center"')
            ->and($fullTh[0])->toContain('left-full top-1/2 -translate-y-1/2')
            ->and($fullTh[0])->toContain('w-56')
            ->and($fullTh[0])->toContain('flex flex-col gap-0.5 whitespace-normal normal-case tracking-normal')
            ->and($fullTh[0])->toContain('hasClippingAncestor')
            ->and($fullTh[0])->toContain('resetPosition')
            ->and($html)->toContain('sticky bottom-5 z-20')
            ->and($html)->not->toContain('sticky bottom-4 z-40')
            ->and($html)->toContain('sm:rounded-full')
            ->and($html)->toContain('backdrop-blur-xl')
            ->and($html)->toContain('dark:border-border/80')
            ->and($html)->not->toContain('dark:border-white/10')
            ->and($html)->not->toContain('inset_0_1px_0')
            ->and($html)->toContain('role="toolbar"')
            ->and($html)->toContain('focusgroup="toolbar wrap"')
            ->and($html)->toContain('data-vibe-bulk-toolbar="true"')
            ->and($html)->toContain('clearSelected()')
            ->and($html)->toContain('setAllSelected()')
            ->and($html)->toContain('dark:border-foreground/30')
            ->and($html)->toContain('bg-secondary text-secondary-foreground')
            ->and($html)->toContain('bg-destructive text-destructive-foreground')
            ->and($html)->toContain('vibe-button-delete')
            ->and($html)->not->toContain('bulk-select-message');

        $vibeCss = file_get_contents(resource_path('css/vibe/vibe.css'));
        expect($vibeCss)
            ->toContain('table.vibe-table-shift-ready')
            ->toContain('table[vibe\:datatable\:drag-select] tbody tr.vibe-row-drag-selecting')
            ->toContain('table[vibe\:datatable\:drag-select]:not(.vibe-table-drag-selecting) tbody tr:has(td.vibe-datatable-bulk-cell input[type="checkbox"]:checked)')
            ->toContain('td input[type="checkbox"]:not([role="switch"]):checked')
            ->not->toContain('body:not(.vibe-body-drag-selecting)')
            ->not->toContain('tbody tr:has(td input[type="checkbox"]:checked)')
            ->not->toContain('body.vibe-body-drag-selecting *')
            ->not->toContain(':not(:has(td.vibe-datatable-bulk-cell))')
            ->toContain('.vibe-datatable-drag-active [data-vibe-bulk-toolbar]')
            ->toContain('backdrop-filter: none !important;')
            ->toContain('.vibe-drag-select-indicator')
            ->toContain('contain: layout style paint;')
            ->toContain('transition: none !important;')
            ->toContain('.vibe-datatable-striped tbody > tr:nth-child(even):not(:hover, .is-selected)')
            ->toContain('color-mix(in oklab, var(--muted)')
            ->not->toContain('box-shadow: inset');

        expect($html)->toContain('vibe-datatable-bulk-cell');
    });

    it('supports striped and zebra variants on <vibe:datatable>, VibeDataTableComponent, and DemoStripedTable', function () {
        foreach ([
            '<vibe:datatable variant="striped"><div>Rows</div></vibe:datatable>',
            '<vibe:datatable variant="zebra"><div>Rows</div></vibe:datatable>',
            '<vibe:datatable striped><div>Rows</div></vibe:datatable>',
            '<vibe:datatable zebra><div>Rows</div></vibe:datatable>',
            '<vibe:datatable class="striped"><div>Rows</div></vibe:datatable>',
            '<vibe:datatable class="zebra"><div>Rows</div></vibe:datatable>',
        ] as $markup) {
            expect(Blade::render($markup))
                ->toContain('Rows')
                ->toContain('vibe-datatable-striped')
                ->not->toContain('[&_th]:border-table-border');
        }

        expect(Blade::render('<vibe:datatable variant="bordered"><div>Rows</div></vibe:datatable>'))
            ->toContain('border-collapse')
            ->toContain('[&_th]:border-table-border')
            ->not->toContain('vibe-datatable-striped');

        expect(Blade::render('<vibe:datatable variant="zebra" bordered><div>Rows</div></vibe:datatable>'))
            ->toContain('vibe-datatable-striped')
            ->toContain('border-collapse')
            ->toContain('[&_th]:border-table-border');

        $table = new class extends \Teknovate\VibeUi\DataTable\VibeDataTableComponent {
            public function configure(): void
            {
                parent::configure();
                $this->setPrimaryKey('id')
                    ->setBorderedEnabled()
                    ->setStripedEnabled();
            }

            public function columns(): array
            {
                return [];
            }

            public function builder(): \Illuminate\Database\Eloquent\Builder
            {
                return \App\Models\User::query();
            }
        };

        $table->configure();

        expect($table->getBorderedStatus())->toBeTrue()
            ->and($table->getStripedStatus())->toBeTrue()
            ->and($table->getTableAttributes()['class'])
            ->toContain('vibe-datatable-striped')
            ->toContain('border-collapse')
            ->toContain('[&_th]:border-table-border');

        $table->setZebraDisabled();
        expect($table->getStripedStatus())->toBeFalse()
            ->and($table->getBorderedStatus())->toBeTrue()
            ->and($table->getTableAttributes()['class'])
            ->not->toContain('vibe-datatable-striped')
            ->toContain('border-collapse');

        $table->setVariant('zebra');
        expect($table->getStripedStatus())->toBeTrue()
            ->and($table->getBorderedStatus())->toBeFalse()
            ->and($table->getTableAttributes()['class'])
            ->toContain('vibe-datatable-striped')
            ->not->toContain('border-collapse');

        $table->setVariant('default');
        expect($table->getStripedStatus())->toBeFalse()
            ->and($table->getBorderedStatus())->toBeFalse()
            ->and($table->getTableAttributes()['class'])->not->toContain('vibe-datatable-striped');

        expect(fn () => $table->setVariant('unknown'))->toThrow(\InvalidArgumentException::class);

        \Livewire\Livewire::test(\App\Livewire\DemoStripedTable::class)
            ->assertStatus(200)
            ->assertSee('vibe-datatable-striped', false);

        $this->withVite();
        $response = $this->get('/docs/blade/datatable');
        $response->assertStatus(200)
            ->assertSee('striped-table', false)
            ->assertSee('DemoStripedTable', false)
            ->assertSee('setVariant', false)
            ->assertSee('variant="zebra"', false)
            ->assertSee('context-menu', false)
            ->assertSee('DemoContextMenuTable', false)
            ->assertSee('full-spec-datatable', false)
            ->assertSee('DemoFullSpecTable', false);
    });

    it('renders full-spec datatable with zebra rows, context menu, column search, filters, editable cells, bulk actions, modals, and footer', function () {
        \Livewire\Livewire::test(\App\Livewire\DemoContextMenuTable::class)
            ->assertStatus(200)
            ->assertSee('demo_context_menu_table-context-menu', false)
            ->assertSee('normal-case tracking-normal', false)
            ->assertSee('@contextmenu.prevent', false)
            ->assertSee('Open Preview', false)
            ->assertDontSee('docs/context.datatable.preview_action', false);

        $users = \App\Models\User::query()->orderBy('id')->take(2)->get();
        expect($users)->toHaveCount(2);

        $user = $users[0];
        $secondUser = $users[1];

        $originals = $users->mapWithKeys(fn (\App\Models\User $u) => [
            $u->id => [
                'name' => $u->name,
                'email' => $u->email,
                'role' => $u->role,
                'email_verified_at' => $u->email_verified_at,
            ],
        ]);
        $totalUsersBefore = \App\Models\User::query()->count();

        $fullSpec = \Livewire\Livewire::test(\App\Livewire\DemoFullSpecTable::class)
            ->assertStatus(200)
            ->assertSet('selectAll', false)
            ->assertSee('vibe-datatable-striped', false)
            ->assertSee('full_spec_table-secondary-header', false)
            ->assertSee('full_spec_table-footer', false)
            ->assertSee('full_spec_table-context-menu', false)
            ->assertSee('vibe-context-label px-3 py-1.5 text-xs font-semibold text-muted-foreground select-none normal-case tracking-normal', false)
            ->assertSee('full-spec-detail-modal', false)
            ->assertSee('full-spec-edit-modal', false)
            ->assertSee('full-spec-detail', false)
            ->assertSee('full-spec-edit', false)
            ->assertSee('data-row-record', false)
            ->assertSee('saveEditPayload', false)
            ->assertSee("x-on:click.stop=\"\$dispatch(&#039;full-spec-edit&#039;", false)
            ->assertDontSee('wire:click="openDetailModal', false)
            ->assertDontSee('wire:click="openEditModal', false)
            ->assertSee('deactivateSelected', false)
            ->assertSee('@contextmenu.prevent', false)
            ->assertSee('vibe:datatable:bulk-select="true"', false)
            ->assertSee('vibe:datatable:drag-select="true"', false)
            ->assertSee("dt-full-spec-name-{$user->id}", false)
            ->assertSee("dt-full-spec-role-{$user->id}", false)
            ->assertSee('setAllSelected()', false)
            ->assertSee('x-bind:disabled="(selectedItems?.length ?? 0) === 0 && !selectAllStatus"', false)
            ->assertSee('data-vibe-shared-template', false)
            ->assertSee('Baris:', false)
            ->assertSee('Klik kanan baris', false);

        try {
            $pageName = $fullSpec->instance()->getComputedPageName();
            $fullSpec
                ->call('setPage', 2, $pageName)
                ->assertSet("paginators.{$pageName}", 2)
                ->set('searchId', (string) $user->id)
                ->assertSet("paginators.{$pageName}", 1)
                ->assertSee($user->email, false)
                ->set('searchId', '')
                ->call('setPage', 2, $pageName)
                ->set('searchName', $user->name)
                ->assertSet("paginators.{$pageName}", 1)
                ->assertSee($user->name, false)
                ->set('searchName', '')
                ->call('setPage', 2, $pageName)
                ->set('searchEmail', $user->email)
                ->assertSet("paginators.{$pageName}", 1)
                ->assertSee($user->email, false)
                ->set('searchEmail', '');

            $fullSpec
                ->call('updateCell', $user->id, 'name', 'a')
                ->assertHasErrors(['name' => 'min']);

            $errorHtml = $fullSpec->html();
            expect($errorHtml)
                ->toContain('vibe:datatable:errors=')
                ->and(substr_count($errorHtml, 'vibe-editable-error'))->toBe(0)
                ->and($user->fresh()->name)->toBe($originals[$user->id]['name']);

            $fullSpec
                ->call('updateCell', $user->id, 'name', 'Updated Full Spec User')
                ->assertHasNoErrors('name')
                ->assertDispatched('toast')
                ->assertSee('Updated Full Spec User', false);

            expect($user->fresh()->name)->toBe('Updated Full Spec User');

            $fullSpec
                ->call('updateCell', $user->id, 'role', 'invalid-role')
                ->assertHasErrors(['role' => 'in']);

            $fullSpec
                ->call('updateCell', $user->id, 'role', 'editor')
                ->assertHasNoErrors('role')
                ->assertDispatched('toast');

            expect($user->fresh()->role)->toBe('editor');

            $invalidSave = $fullSpec
                ->call('saveEditPayload', [
                    'id' => $user->id,
                    'name' => 'ab',
                    'email' => $secondUser->email,
                    'role' => 'editor',
                    'is_active' => true,
                ]);

            $invalidReturned = data_get($invalidSave->effects, 'returns.0');
            expect($invalidReturned['ok'] ?? null)->toBeFalse()
                ->and($invalidReturned['errors']['name'] ?? null)->not->toBeEmpty()
                ->and($invalidReturned['errors']['email'] ?? null)->not->toBeEmpty();

            $updatedEmail = "fullspec-updated-{$user->id}@example.com";
            $validSave = $fullSpec
                ->call('saveEditPayload', [
                    'id' => $user->id,
                    'name' => 'Modal Edited User',
                    'email' => $updatedEmail,
                    'role' => 'viewer',
                    'is_active' => false,
                ])
                ->assertDispatched('toast')
                ->assertSee('Modal Edited User', false)
                ->assertSee($updatedEmail, false);

            $validReturned = data_get($validSave->effects, 'returns.0');
            expect($validReturned['ok'] ?? null)->toBeTrue()
                ->and(data_get($validReturned, 'record.role'))->toBe('viewer')
                ->and(data_get($validReturned, 'record.is_active'))->toBeFalse();

            $freshEdited = $user->fresh();
            expect($freshEdited->name)->toBe('Modal Edited User')
                ->and($freshEdited->email)->toBe($updatedEmail)
                ->and($freshEdited->role)->toBe('viewer')
                ->and($freshEdited->email_verified_at)->toBeNull();

            $fullSpec
                ->set('searchEmail', $updatedEmail)
                ->call('setFilter', 'status', 'pending')
                ->assertSee("full_spec_table-row-{$user->id}", false)
                ->assertSee($updatedEmail, false)
                ->call('setFilter', 'status', 'active')
                ->assertDontSee("full_spec_table-row-{$user->id}", false)
                ->call('setFilterDefaults');

            $fullSpec
                ->set('selected', [(string) $user->id])
                ->call('activateSelected')
                ->assertDispatched('toast')
                ->assertSet('selected', []);

            expect($user->fresh()->email_verified_at)->not->toBeNull();

            $fullSpec
                ->call('setFilter', 'status', 'active')
                ->assertSee("full_spec_table-row-{$user->id}", false)
                ->call('setFilterDefaults');

            $fullSpec
                ->set('selected', [(string) $user->id])
                ->call('deactivateSelected')
                ->assertDispatched('toast')
                ->assertSet('selected', []);

            expect($user->fresh()->email_verified_at)->toBeNull();

            $fullSpec
                ->call('setAllSelected')
                ->assertSet('selectAll', true)
                ->call('activateSelected')
                ->assertDispatched('toast')
                ->assertSet('selectAll', false)
                ->assertSet('selected', []);

            expect($user->fresh()->email_verified_at)->not->toBeNull();

            $fullSpec
                ->set('searchEmail', '')
                ->call('exportSelected')
                ->assertDispatched('toast')
                ->assertNoFileDownloaded();

            $downloadTest = $fullSpec
                ->set('selected', [(string) $user->id])
                ->call('exportSelected')
                ->assertDispatched('toast')
                ->assertSet('selected', [])
                ->assertFileDownloaded();

            $downloadedEffect = data_get($downloadTest->effects, 'download.content');
            if (is_string($downloadedEffect)) {
                $csv = base64_decode($downloadedEffect);
                expect($csv)
                    ->toContain('ID,Name,Email,Role,Status')
                    ->toContain('Modal Edited User')
                    ->toContain($updatedEmail);
            }

            $fullSpec
                ->set('selected', [(string) $user->id])
                ->call('deleteSelected')
                ->assertDispatched('toast')
                ->assertSet('selected', [])
                ->call('deleteRow', $user->id)
                ->assertDispatched('toast');

            expect(\App\Models\User::query()->count())->toBe($totalUsersBefore)
                ->and(\App\Models\User::query()->find($user->id))->not->toBeNull();
        } finally {
            foreach ($users as $u) {
                \App\Models\User::query()->whereKey($u->id)->update($originals[$u->id]);
            }
        }
    });

    it('renders DemoCollapseAlwaysTable with Vibe UI themed collapsing column views and docs section', function () {
        $enDocs = require lang_path('en/docs/datatable.php');
        $idDocs = require lang_path('id/docs/datatable.php');
        expect(array_keys(\Illuminate\Support\Arr::dot($enDocs)))
            ->toBe(array_keys(\Illuminate\Support\Arr::dot($idDocs)));

        $html = \Livewire\Livewire::test(\App\Livewire\DemoCollapseAlwaysTable::class)
            ->assertStatus(200)
            ->html();

        expect($html)
            ->toContain('collapse_always_table')
            ->toContain('vibe-datatable-collapse-btn')
            ->toContain('vibe-datatable-collapsed-row')
            ->toContain('aria-expanded="open.toString()"')
            ->toContain('toggle-row-content')
            ->toContain('Username')
            ->toContain('Phone')
            ->toContain('Verification')
            ->toContain('Joined At')
            ->not->toContain('dark:bg-gray-800')
            ->not->toContain('text-green-600');

        $this->withVite();
        foreach (['en', 'id'] as $locale) {
            $this->withSession(['locale' => $locale])
                ->get('/docs/blade/datatable')
                ->assertStatus(200)
                ->assertSee('id="kolom-collapse-always"', false)
                ->assertSee('id="api-collapse-column"', false)
                ->assertSee('DemoCollapseAlwaysTable', false)
                ->assertSee('collapseAlways', false);
        }
    });

    it('supports VibeDataTableComponent resize, column reorder, density toggle, storageKey, and DemoLayoutTable docs', function () {
        $component = \Livewire\Livewire::test(\App\Livewire\DemoLayoutTable::class)
            ->assertStatus(200);

        $html = $component->html();
        expect($html)
            ->toContain('layout_table')
            ->toContain('vibe:datatable:resizable="true"')
            ->toContain('vibe:datatable:column-reorder="true"')
            ->toContain('vibe:datatable:storage-key="docs-datatable-layout"')
            ->toContain('vibe-datatable-resizable')
            ->toContain('vibe-datatable-col-reorder')
            ->toContain('vibe-datatable-density-default')
            ->toContain('vibe:datatable:resize-handle')
            ->toContain('vibe:datatable:col-handle')
            ->toContain('role="separator"');

        $component
            ->call('setDensity', 'compact')
            ->assertSet('density', 'compact')
            ->assertSee('vibe-datatable-density-compact', false)
            ->call('setDensity', 'relaxed')
            ->assertSet('density', 'relaxed')
            ->assertSee('vibe-datatable-density-relaxed', false)
            ->call('updateColumnOrder', ['email', 'name', 'id', 'created-at'])
            ->assertSet('columnOrder', ['email', 'name', 'id', 'created-at'])
            ->call('moveColumnOrder', 'name', -1)
            ->assertSet('columnOrder', ['name', 'email', 'id', 'created-at'])
            ->call('resetColumnOrder')
            ->assertSet('columnOrder', []);

        $this->withVite();
        foreach (['en', 'id'] as $locale) {
            $this->withSession(['locale' => $locale])
                ->get('/docs/blade/datatable')
                ->assertStatus(200)
                ->assertSee('id="reorder-resize"', false)
                ->assertSee('id="sticky-pinned"', false)
                ->assertSee('DemoLayoutTable', false)
                ->assertSee('DemoStickyPinnedTable', false)
                ->assertSee('setResizableColumnsEnabled', false)
                ->assertSee('setColumnReorderEnabled', false)
                ->assertSee('setDensityToggleEnabled', false)
                ->assertSee('setLayoutStorageKey', false)
                ->assertSee('setStickyHeaderEnabled', false)
                ->assertSee('setStickyFooterEnabled', false)
                ->assertSee('setTableMaxHeight', false)
                ->assertSee('setPinnedColumns', false);
        }
    });

    it('supports stickyHeader, stickyFooter, tableMaxHeight, pinned columns, and DemoStickyPinnedTable', function () {
        $component = \Livewire\Livewire::test(\App\Livewire\DemoStickyPinnedTable::class)
            ->assertStatus(200);

        $html = $component->html();
        expect($html)
            ->toContain('sticky_pinned_table')
            ->toContain('vibe-table-scrollable overflow-auto')
            ->not->toContain('overflow-x-auto')
            ->not->toContain('border-collapse')
            ->toContain('--vibe-table-max-height: 320px;')
            ->toContain('vibe-datatable-sticky-header')
            ->toContain('vibe-datatable-sticky-footer')
            ->toContain('vibe-datatable-has-pinned')
            ->toContain('vibe:datatable:pinned="true"')
            ->toContain('vibe:datatable:pin="left"')
            ->toContain('vibe:datatable:pin="right"')
            ->toContain('vibe-table-pin-left')
            ->toContain('vibe-table-pin-right');

        $layoutComp = \Livewire\Livewire::test(\App\Livewire\DemoLayoutTable::class)
            ->assertStatus(200)
            ->call('updateColumnOrder', ['email', 'name', 'id', 'created-at']);

        $orderedHtml = $layoutComp->html();
        expect(strpos($orderedHtml, 'vibe:datatable:col-key="email"'))
            ->toBeLessThan(strpos($orderedHtml, 'vibe:datatable:col-key="id"'));
    });
});
