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

        $response = $this->get('/docs/datatable');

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
    let cb = null;
    if (selectable) {
        cb = makeEl('input');
        cb.setAttribute('type', 'checkbox');
        cb.setAttribute('value', pk);
        cb.checked = false;
        tdCb.appendChild(cb);
    }
    const tdName = makeEl('td');
    tr.appendChild(tdCb);
    tr.appendChild(tdName);
    tbody.appendChild(tr);
    return { tr, tdName, cb };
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
            ->and($fullTh[0])->toContain('resetPosition');

        $vibeCss = file_get_contents(resource_path('css/vibe/vibe.css'));
        expect($vibeCss)
            ->toContain('table.vibe-table-shift-ready')
            ->toContain('table[vibe\:datatable\:drag-select] tbody tr.vibe-row-drag-selecting')
            ->toContain('.vibe-drag-select-indicator')
            ->toContain('transition: none !important;')
            ->not->toContain('box-shadow: inset');
    });
});
