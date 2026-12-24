<?php

use Illuminate\Support\Facades\Blade;

test('vibe:table renders with table token classes', function () {
    $rendered = Blade::render('<vibe:table><tbody><tr><td>Data</td></tr></tbody></vibe:table>');

    expect($rendered)
        ->toContain('border-table-border')
        ->toContain('[&_tbody_tr:hover]:bg-table-row-hover');
});

test('vibe:table.header renders with table-header background and foreground tokens', function () {
    $rendered = Blade::render('<vibe:table.header><vibe:table.column>Name</vibe:table.column></vibe:table.header>');

    expect($rendered)
        ->toContain('bg-table-header')
        ->toContain('text-table-header-foreground')
        ->toContain('border-table-border');
});

test('vibe:table.header sticky mode applies solid bg-table-header without transparent bleed', function () {
    $rendered = Blade::render('<vibe:table.header :sticky="true"><vibe:table.column>Name</vibe:table.column></vibe:table.header>');

    expect($rendered)
        ->toContain('sticky top-0 bg-table-header')
        ->not->toContain('bg-background/95');
});

test('vibe:table.footer renders with table-footer and table-border tokens', function () {
    $rendered = Blade::render('<vibe:table.footer><vibe:table.cell>Total</vibe:table.cell></vibe:table.footer>');

    expect($rendered)
        ->toContain('bg-table-footer')
        ->toContain('border-table-border')
        ->toContain('text-table-header-foreground');
});

test('vibe:table.rows renders with divide-table-border token', function () {
    $rendered = Blade::render('<vibe:table.rows><tr><td>Data</td></tr></vibe:table.rows>');

    expect($rendered)
        ->toContain('divide-table-border')
        ->not->toContain('divide-border/60');
});

test('VibeDataTableComponent sets table appearance tokens by default', function () {
    $component = new class extends \Teknovate\VibeUi\DataTable\VibeDataTableComponent {
        public function columns(): array { return []; }
        public function builder(): \Illuminate\Database\Eloquent\Builder {
            return \App\Models\User::query();
        }
    };

    $component->configure();

    expect($component->getTableWrapperAttributes()['class'])
        ->toContain('border-table-border')
        ->not->toContain('border-border');

    expect($component->getTheadAttributes()['class'])
        ->toContain('border-table-border')
        ->toContain('bg-table-header')
        ->toContain('text-table-header-foreground')
        ->not->toContain('border-border');

    expect($component->getTbodyAttributes()['class'])
        ->toContain('divide-table-border')
        ->not->toContain('divide-border');

    $trAttrs = $component->getTrAttributes(new \App\Models\User(), 0);
    expect($trAttrs['class'])
        ->toContain('hover:bg-table-row-hover')
        ->not->toContain('hover:bg-muted/50');

    $thAttrs = $component->getThAttributes(new \Rappasoft\LaravelLivewireTables\Views\Column('Test'));
    expect($thAttrs['class'])
        ->toContain('text-table-header-foreground');
});

test('vibe:table selectable and row value attributes render opt-in and on docs page', function () {
    $plainHtml = Blade::render('<vibe:table><vibe:table.rows><vibe:table.row><vibe:table.cell>A</vibe:table.cell></vibe:table.row></vibe:table.rows></vibe:table>');
    expect($plainHtml)->not->toContain('vibe:table:selectable');

    $selectableHtml = Blade::render('<vibe:table selectable><vibe:table.rows><vibe:table.row value="row-42"><vibe:table.cell>A</vibe:table.cell></vibe:table.row></vibe:table.rows></vibe:table>');
    expect($selectableHtml)
        ->toContain('vibe:table:selectable="true"')
        ->toContain('vibe:table:value="row-42"');

    $docsHtml = $this->get('/docs/blade/table')->assertStatus(200)->getContent();
    expect($docsHtml)
        ->toContain('vibe:table:selectable="true"')
        ->toContain('vibe-table-selection-change')
        ->toContain('vibe-checkbox')
        ->toContain('vibe:table:select-all')
        ->not->toContain('class="rounded border-input text-primary focus:ring-primary size-4"');
});

test('core.js and table.js execute Shift+Drag multi-row selection, backtracking, deselect, editor guard, and trailing click suppression', function () {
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
        style: {},
        dataset: {},
        checked: false,
        indeterminate: false,
        textContent: '',
        classList: {
            add: (...c) => c.forEach((x) => classes.add(x)),
            remove: (...c) => c.forEach((x) => classes.delete(x)),
            contains: (c) => classes.has(c),
            toggle: (c, force) => {
                const add = force === undefined ? !classes.has(c) : Boolean(force);
                if (add) classes.add(c);
                else classes.delete(c);
                return add;
            },
        },
        get className() { return Array.from(classes).join(' '); },
        set className(v) { classes.clear(); String(v).split(/\s+/).filter(Boolean).forEach((x) => classes.add(x)); },
        setAttribute(k, v) {
            attrs.set(k, String(v));
            if (k === 'id') el.id = String(v);
            if (k === 'type') el.type = String(v);
            if (k === 'class') el.className = v;
        },
        getAttribute(k) { return attrs.has(k) ? attrs.get(k) : null; },
        hasAttribute(k) { return attrs.has(k); },
        removeAttribute(k) { attrs.delete(k); },
        appendChild(c) { c.parentNode = el; el.children.push(c); return c; },
        contains(target) {
            let cur = target;
            while (cur) {
                if (cur === el) return true;
                cur = cur.parentNode;
            }
            return false;
        },
        addEventListener(t, fn) { if (!listeners.has(t)) listeners.set(t, []); listeners.get(t).push(fn); },
        removeEventListener(t, fn) { listeners.set(t, (listeners.get(t) || []).filter((f) => f !== fn)); },
        dispatchEvent(evt) {
            evt.target = evt.target || el;
            const queue = (listeners.get(evt.type) || []).slice();
            for (const f of queue) {
                if (evt._stopImmediate) break;
                f.call(el, evt);
            }
            if (evt.bubbles && el.parentNode && !evt._stopProp) {
                el.parentNode.dispatchEvent(evt);
            }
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
    if (p === 'td') return el.tagName === 'TD';
    if (p === 'th') return el.tagName === 'TH';
    if (p === 'tbody') return el.tagName === 'TBODY';
    if (p === 'thead') return el.tagName === 'THEAD';
    if (p === 'tfoot') return el.tagName === 'TFOOT';
    if (p === 'table') return el.tagName === 'TABLE';
    if (p === '[role="region"]') return el.getAttribute('role') === 'region';
    if (p === '.vibe-table-empty') return el.classList.contains('vibe-table-empty');
    if (p === '[vibe\\:table\\:empty]') return el.hasAttribute('vibe:table:empty');
    if (p === '.vibe-editable-editor') return el.classList.contains('vibe-editable-editor');
    if (p === '[vibe\\:editable]') return el.hasAttribute('vibe:editable');
    if (p === 'input:not([type="checkbox"])') return el.tagName === 'INPUT' && el.type !== 'checkbox';
    if (p === 'input[type="checkbox"]') return el.tagName === 'INPUT' && el.type === 'checkbox';
    if (p === 'thead input[type="checkbox"]') return el.tagName === 'INPUT' && el.type === 'checkbox' && Boolean(el.closest('thead'));
    if (p === 'thead input[type="checkbox"][vibe\\:table\\:select-all]') return el.tagName === 'INPUT' && el.type === 'checkbox' && el.hasAttribute('vibe:table:select-all') && Boolean(el.closest('thead'));
    if (p === 'table[vibe\\:table\\:selectable="true"]') return el.tagName === 'TABLE' && el.getAttribute('vibe:table:selectable') === 'true';
    if (p === '[vibe\\:table\\:status]') return el.hasAttribute('vibe:table:status');
    if (p === '.vibe-table-status') return el.classList.contains('vibe-table-status');
    if (p === 'a[href]') return el.tagName === 'A' && el.hasAttribute('href');
    if (p === 'button:not(.vibe-editable-trigger)') return el.tagName === 'BUTTON' && !el.classList.contains('vibe-editable-trigger');
    if (p === '[role="button"]:not(.vibe-editable-trigger)') return el.getAttribute('role') === 'button' && !el.classList.contains('vibe-editable-trigger');
    if (p === 'label') return el.tagName === 'LABEL';
    if (p === '[id]') return el.hasAttribute('id');
    if (p === '.vibe-table-wrapper') return el.classList.contains('vibe-table-wrapper');
    return false;
};

const winListeners = new Map();
const docListeners = new Map();
const dispatchedTableAlerts = [];
const body = makeEl('body');
class FakeEvent {
    constructor(type, opts = {}) {
        this.type = type;
        this.bubbles = !!opts.bubbles;
        this.cancelable = !!opts.cancelable;
        this.defaultPrevented = false;
        this._stopProp = false;
        this._stopImmediate = false;
        Object.assign(this, opts);
    }
    preventDefault() { this.defaultPrevented = true; }
    stopPropagation() { this._stopProp = true; }
    stopImmediatePropagation() { this._stopImmediate = true; }
}
const dispatchWin = (evt) => (winListeners.get(evt.type) || []).slice().forEach((fn) => fn(evt));
const dispatchTableEscape = () => {
    const evt = new FakeEvent('keydown', { key: 'Escape' });
    (docListeners.get('keydown') || []).slice().forEach((fn) => fn(evt));
    dispatchWin(evt);
    return evt;
};
const dispatchDocCaptureClick = (target) => {
    const evt = new FakeEvent('click', { bubbles: true, cancelable: true, target });
    (docListeners.get('click') || []).slice().forEach((fn) => {
        if (!evt._stopImmediate) fn(evt);
    });
    return evt;
};

let selCleared = 0;
let rafSeq = 0;
const rafQueue = new Map();
globalThis.requestAnimationFrame = (fn) => {
    const id = ++rafSeq;
    rafQueue.set(id, fn);
    return id;
};
globalThis.cancelAnimationFrame = (id) => {
    rafQueue.delete(id);
};
const flushRaf = (ts = 16.67) => {
    const pending = Array.from(rafQueue.entries());
    rafQueue.clear();
    pending.forEach(([, fn]) => fn(ts));
};
const scrollByCalls = [];
globalThis.window = {
    innerHeight: 800,
    innerWidth: 1280,
    scrollY: 0,
    scrollBy(x, y) {
        const dy = typeof x === 'object' ? (x.top || 0) : (y || 0);
        scrollByCalls.push(dy);
        globalThis.window.scrollY = Math.max(0, globalThis.window.scrollY + dy);
    },
    addEventListener(t, fn) { if (!winListeners.has(t)) winListeners.set(t, []); winListeners.get(t).push(fn); },
    removeEventListener(t, fn) { winListeners.set(t, (winListeners.get(t) || []).filter((f) => f !== fn)); },
    dispatchEvent(evt) { if (evt?.type === 'alert') dispatchedTableAlerts.push(evt.detail); },
    getSelection: () => ({ removeAllRanges() { selCleared += 1; } }),
};
globalThis.document = {
    nodeType: 1,
    body,
    readyState: 'complete',
    documentElement: { clientHeight: 800 },
    getElementById: (id) => (id === 'vibe-alert-container' ? body.querySelectorAll('[id]').find((n) => n.id === id) || null : null),
    addEventListener(t, fn) { if (!docListeners.has(t)) docListeners.set(t, []); docListeners.get(t).push(fn); },
    removeEventListener(t, fn) { docListeners.set(t, (docListeners.get(t) || []).filter((f) => f !== fn)); },
    matches: () => false,
    querySelectorAll: (s) => body.querySelectorAll(s),
    querySelector: (s) => body.querySelector(s),
};
globalThis.CustomEvent = FakeEvent;
globalThis.Event = FakeEvent;

const coreUrl = pathToFileURL(process.argv[2]).href;
const tempTable = fs.mkdtempSync('/tmp/vibe_tbl_test_') + '/table.mjs';
const tableSrc = fs.readFileSync(process.argv[3], 'utf8').replace("from './core.js'", `from '${coreUrl}'`);
fs.writeFileSync(tempTable, tableSrc);

const { initSelectableTables } = await import(pathToFileURL(tempTable).href);

const region = makeEl('div');
region.setAttribute('role', 'region');
const statusEl = makeEl('div');
statusEl.className = 'vibe-table-status';
statusEl.setAttribute('vibe:table:status', '');
region.appendChild(statusEl);

const table = makeEl('table');
table.className = 'vibe-table';
table.setAttribute('vibe:table:selectable', 'true');
const thead = makeEl('thead');
const selectAllCb = makeEl('input');
selectAllCb.setAttribute('type', 'checkbox');
selectAllCb.setAttribute('vibe:table:select-all', '');
thead.appendChild(selectAllCb);
table.appendChild(thead);

const tbody = makeEl('tbody');
const rows = [1, 2, 3, 4].map((num, idx) => {
    const tr = makeEl('tr');
    tr.setAttribute('vibe:table:value', `row-${num}`);
    tr._rect = { left: 0, top: idx * 40, right: 400, bottom: (idx + 1) * 40, width: 400, height: 40 };
    const td1 = makeEl('td');
    const cb = makeEl('input');
    cb.setAttribute('type', 'checkbox');
    td1.appendChild(cb);
    const td2 = makeEl('td');
    tr.appendChild(td1);
    tr.appendChild(td2);
    tbody.appendChild(tr);
    return { tr, td2, cb };
});
table.appendChild(tbody);
region.appendChild(table);
body.appendChild(region);

let lastDetail = null;
table.addEventListener('vibe-table-selection-change', (e) => { lastDetail = e.detail; });

initSelectableTables(body);
assert.equal(rows[0].tr.getAttribute('aria-selected'), 'false');

// 1) Shift + Drag fast swipe from row 1 (y=10) -> row 4 (y=130) selects all 4 rows cleanly
rows[0].td2.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 50, clientY: 10, bubbles: true }));
dispatchWin(new FakeEvent('mousemove', { shiftKey: true, buttons: 1, clientX: 50, clientY: 130, target: rows[3].td2 }));
assert.ok(table.classList.contains('vibe-table-drag-selecting'));
assert.ok(rows[1].tr.classList.contains('vibe-row-drag-selecting'), 'Skipped middle row must still preview');

// Backtrack to row 3 (y=90) before mouseup -> only rows 1..3 stay selected on commit
dispatchWin(new FakeEvent('mousemove', { shiftKey: true, buttons: 1, clientX: 50, clientY: 90, target: rows[2].td2 }));
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 50, clientY: 90 }));

assert.deepEqual(lastDetail.values, ['row-1', 'row-2', 'row-3']);
assert.equal(rows[2].cb.checked, true);
assert.equal(rows[3].cb.checked, false);
assert.equal(rows[3].tr.getAttribute('aria-selected'), 'false');
assert.equal(statusEl.textContent, '3 rows selected');

// Trailing click immediately after drag must be suppressed
const trailingClick = dispatchDocCaptureClick(rows[2].td2);
assert.equal(trailingClick.defaultPrevented, true, 'Trailing click right after drag must be suppressed');

// 2) Shift + Drag starting on selected row 2 -> row 3 deselects rows 2..3 while keeping row 1 selected
rows[1].td2.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 50, clientY: 50, bubbles: true }));
dispatchWin(new FakeEvent('mousemove', { shiftKey: true, buttons: 1, clientX: 50, clientY: 90, target: rows[2].td2 }));
assert.ok(rows[1].tr.classList.contains('vibe-row-drag-deselecting'));
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 50, clientY: 90 }));
assert.deepEqual(lastDetail.values, ['row-1']);

// 3) Shift + Drag inside active .vibe-editable-editor is ignored
const activeEditor = makeEl('div');
activeEditor.className = 'vibe-editable-editor';
const editorInput = makeEl('input');
editorInput.setAttribute('type', 'text');
activeEditor.appendChild(editorInput);
rows[3].td2.appendChild(activeEditor);
editorInput.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 60, clientY: 130, bubbles: true }));
dispatchWin(new FakeEvent('mousemove', { shiftKey: true, buttons: 1, clientX: 60, clientY: 10 }));
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 60, clientY: 10 }));
assert.deepEqual(lastDetail.values, ['row-1'], 'Drag inside active inline editor must not change row selection');

// 4) Non-Shift drag does not alter selection
rows[2].td2.dispatchEvent(new FakeEvent('mousedown', { shiftKey: false, button: 0, clientX: 50, clientY: 90, bubbles: true }));
dispatchWin(new FakeEvent('mousemove', { shiftKey: false, buttons: 1, clientX: 50, clientY: 130 }));
dispatchWin(new FakeEvent('mouseup', { shiftKey: false, button: 0, clientX: 50, clientY: 130 }));
assert.deepEqual(lastDetail.values, ['row-1'], 'Normal non-Shift drag must keep text selection free');

// 5) Shift + Click (0px movement) selects 1 row, and 2nd Shift + Click deselects it
rows[2].td2.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 50, clientY: 90, bubbles: true }));
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 50, clientY: 90 }));
assert.deepEqual(lastDetail.values, ['row-1', 'row-3'], 'Shift+Click must select single row without needing drag');
const postShiftClick = dispatchDocCaptureClick(rows[2].td2);
assert.equal(postShiftClick.defaultPrevented, true, 'Trailing click after Shift+Click on cell must be suppressed');

rows[2].td2.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 50, clientY: 90, bubbles: true }));
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 50, clientY: 90 }));
dispatchDocCaptureClick(rows[2].td2);
assert.deepEqual(lastDetail.values, ['row-1'], 'Second Shift+Click on selected row must deselect that single row');

// 6) Shift + Click directly on checkbox does not suppress native click or double-toggle
rows[1].cb.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 15, clientY: 50, bubbles: true }));
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 15, clientY: 50 }));
const cbClick = dispatchDocCaptureClick(rows[1].cb);
assert.equal(cbClick.defaultPrevented, false, 'Shift+Click on checkbox must let native checkbox handle itself without suppressing click');

// 7) Escape skips confirmation while inline editor is open, then triggers unselect alert once closed
const tableAlertContainer = makeEl('div');
tableAlertContainer.setAttribute('id', 'vibe-alert-container');
body.appendChild(tableAlertContainer);
dispatchTableEscape();
assert.equal(dispatchedTableAlerts.length, 0, 'Escape must NOT show unselect alert while inline editor is open');

rows[3].td2.children = [];
dispatchTableEscape();
assert.equal(dispatchedTableAlerts.length, 1, 'Escape must trigger unselect confirmation alert on selectable table');
dispatchedTableAlerts[0].confirmButton.action();
assert.deepEqual(lastDetail.values, [], 'Confirming table unselect alert must clear selected rows');

// 8) Large 200-row scrollable table: edge auto-scroll, binary-search O(log N) hit lookup, body text lock, wheel sync, and Shift release continuation
const scroller = makeEl('div');
scroller.className = 'overflow-y-auto';
scroller.clientHeight = 320;
scroller.scrollHeight = 8000;
let scrollerTop = 0;
let rectReadCount = 0;
Object.defineProperty(scroller, 'scrollTop', {
    get: () => scrollerTop,
    set: (v) => {
        scrollerTop = Math.max(0, Math.min(8000 - 320, Number(v) || 0));
    },
});
scroller._rect = { left: 0, top: 100, right: 600, bottom: 420, width: 600, height: 320 };

const bigTable = makeEl('table');
bigTable.className = 'vibe-table';
bigTable.setAttribute('vibe:table:selectable', 'true');
const bigBody = makeEl('tbody');
const bigRows = Array.from({ length: 200 }, (_, idx) => {
    const tr = makeEl('tr');
    tr.setAttribute('vibe:table:value', `big-${idx + 1}`);
    tr.getBoundingClientRect = () => {
        rectReadCount += 1;
        const top = 100 + idx * 40 - scrollerTop;
        return { left: 0, top, right: 600, bottom: top + 40, width: 600, height: 40 };
    };
    const td1 = makeEl('td');
    const cb = makeEl('input');
    cb.setAttribute('type', 'checkbox');
    td1.appendChild(cb);
    const td2 = makeEl('td');
    tr.appendChild(td1);
    tr.appendChild(td2);
    bigBody.appendChild(tr);
    return { tr, td2, cb };
});
bigTable.appendChild(bigBody);
scroller.appendChild(bigTable);
body.appendChild(scroller);

let bigSelected = [];
bigTable.addEventListener('vibe-table-selection-change', (e) => { bigSelected = e.detail.values; });
initSelectableTables(scroller);

rectReadCount = 0;
// Start Shift+Drag on row 1 (index 0, top=100..140), move near bottom edge (y=410 within 56px container edge) -> triggers auto-scroll!
bigRows[0].td2.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 60, clientY: 120, bubbles: true }));
dispatchWin(new FakeEvent('mousemove', { shiftKey: true, buttons: 1, clientX: 60, clientY: 410 }));
assert.ok(body.classList.contains('vibe-body-drag-selecting'), 'Active drag must lock page text selection');

// Run several rAF frames (with dt = 25ms steps) to simulate holding pointer at bottom edge while scrolling down
for (let frame = 1; frame <= 8; frame++) {
    flushRaf(frame * 25);
}
assert.ok(scrollerTop > 80, `Scroller should advance smoothly down via rAF, got scrollTop=${scrollerTop}`);
assert.ok(rectReadCount < 180, `Binary search should keep rect reads well below O(N * frames), got ${rectReadCount} across 9 checks on 200 rows`);

// Releasing Shift after dragActivated is true + wheel scrolling while pointer stays stationary still updates range cleanly
scrollerTop = 800; // simulate extra wheel scroll down (row under y=410 is now ~index 27!)
dispatchWin(new FakeEvent('mousemove', { shiftKey: false, buttons: 1, clientX: 60, clientY: 410 }));
dispatchWin(new FakeEvent('mouseup', { shiftKey: false, button: 0, clientX: 60, clientY: 410 }));
assert.ok(!body.classList.contains('vibe-body-drag-selecting'), 'Mouseup must clear body drag-selecting lock');
assert.ok(bigSelected.length > 20, `Should select rolled-over rows cleanly after scrolling, got count=${bigSelected.length}`);

// 9) Viewport window scroll fallback when inner wrapper cannot scroll vertically
scroller.clientHeight = 8000;
scroller.scrollHeight = 8000;
globalThis.document.documentElement.scrollHeight = 4000;
globalThis.window.scrollY = 0;
scrollByCalls.length = 0;
bigRows[10].td2.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 60, clientY: 160, bubbles: true }));
dispatchWin(new FakeEvent('mousemove', { shiftKey: true, buttons: 1, clientX: 60, clientY: 790 }));
flushRaf(20);
flushRaf(45);
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 60, clientY: 790 }));
assert.ok(scrollByCalls.length >= 1 && globalThis.window.scrollY > 0, 'Viewport scroll fallback must scroll window smoothly near bottom edge');

// 10) Scroller whose direct scrollTop setter is guarded/blocked (e.g. external scroll lock) still auto-scrolls via native el.scrollTo()
const lockedScroller = makeEl('div');
lockedScroller.className = 'overflow-y-auto scroll-main';
lockedScroller.clientHeight = 320;
lockedScroller.scrollHeight = 8000;
let lockedTop = 200;
let scrollToCalls = 0;
Object.defineProperty(lockedScroller, 'scrollTop', {
    get: () => lockedTop,
    set: () => { /* Simulate host app scrollTop setter trap dropping direct assignments */ },
});
lockedScroller.scrollTo = (opts) => {
    scrollToCalls += 1;
    if (opts && typeof opts.top === 'number') {
        lockedTop = Math.max(0, Math.min(8000 - 320, opts.top));
    }
};
lockedScroller._rect = { left: 0, top: 0, right: 600, bottom: 420, width: 600, height: 320 };
const lockedTable = makeEl('table');
lockedTable.className = 'vibe-table';
lockedTable.setAttribute('vibe:table:selectable', 'true');
const lockedBody = makeEl('tbody');
const lockedRows = Array.from({ length: 40 }, (_, idx) => {
    const tr = makeEl('tr');
    tr.setAttribute('vibe:table:value', `lock-${idx + 1}`);
    tr.getBoundingClientRect = () => {
        const top = idx * 40 - lockedTop;
        return { left: 0, top, right: 600, bottom: top + 40, width: 600, height: 40 };
    };
    const td1 = makeEl('td');
    const cb = makeEl('input');
    cb.setAttribute('type', 'checkbox');
    td1.appendChild(cb);
    const td2 = makeEl('td');
    tr.appendChild(td1);
    tr.appendChild(td2);
    lockedBody.appendChild(tr);
    return { tr, td2 };
});
lockedTable.appendChild(lockedBody);
lockedScroller.appendChild(lockedTable);
body.appendChild(lockedScroller);
initSelectableTables(lockedScroller);
lockedRows[5].td2.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 60, clientY: 20, bubbles: true }));
dispatchWin(new FakeEvent('mousemove', { shiftKey: true, buttons: 1, clientX: 60, clientY: 410 }));
flushRaf(25);
flushRaf(50);
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 60, clientY: 410 }));
assert.ok(scrollToCalls >= 1 && lockedTop > 200, `Auto-scroll must succeed via el.scrollTo even when scrollTop setter drops writes (got lockedTop=${lockedTop})`);

// 11) Center-of-table drag (away from scroll edges) must NOT schedule continuous auto-scroll rAF work
scroller.clientHeight = 320;
scroller.scrollHeight = 8000;
scrollerTop = 0;
rectReadCount = 0;
bigRows[4].td2.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 60, clientY: 200, bubbles: true }));
dispatchWin(new FakeEvent('mousemove', { shiftKey: true, buttons: 1, clientX: 60, clientY: 260, target: bigRows[5].td2 }));
flushRaf(16);
assert.equal(rafQueue.size, 0, 'Center-of-table drag away from edges must leave zero pending auto-scroll rAF frames');
assert.equal(rectReadCount, 0, 'Direct row target lookup in center drag must not read row rects via binary search');
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 60, clientY: 260 }));

// 12) Quick Shift+Click (0px movement) must NOT mutate document.body.classList or read any row rects
rectReadCount = 0;
let bodyDragLockAdded = false;
const origBodyAdd = body.classList.add;
body.classList.add = (...cls) => {
    if (cls.includes('vibe-body-drag-selecting')) bodyDragLockAdded = true;
    return origBodyAdd(...cls);
};
bigRows[6].td2.dispatchEvent(new FakeEvent('mousedown', { shiftKey: true, button: 0, clientX: 60, clientY: 300, bubbles: true }));
dispatchWin(new FakeEvent('mouseup', { shiftKey: true, button: 0, clientX: 60, clientY: 300 }));
body.classList.add = origBodyAdd;
assert.equal(bodyDragLockAdded, false, 'Quick Shift+Click must NOT toggle body.vibe-body-drag-selecting');
assert.equal(rectReadCount, 0, 'Quick Shift+Click must read zero row rects');

console.log('table.js Shift+Drag, Shift+Click, Auto-Scroll & Escape unselect tests passed');
JS;

    $tmpFile = tempnam(sys_get_temp_dir(), 'vibe_table_js_');
    file_put_contents($tmpFile, $script);

    try {
        $cmd = escapeshellarg($nodeBin)
            . ' ' . escapeshellarg($tmpFile)
            . ' ' . escapeshellarg(resource_path('js/vibe/core.js'))
            . ' ' . escapeshellarg(resource_path('js/vibe/table.js'))
            . ' 2>&1';
        exec($cmd, $output, $exitCode);
        expect($exitCode)->toBe(0, implode("\n", $output));
    } finally {
        @unlink($tmpFile);
    }
});

test('vibe:table renders resize, reorder, density size control, ARIA separator, and zero data-* attributes', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:table size="sm" show-size-control resizable reorder-rows reorder-columns storage-key="test-layout">
            <vibe:table.header>
                <vibe:table.column column-key="task" width="200" min-width="100">Task</vibe:table.column>
                <vibe:table.column column-key="fixed" :resizable="false" :reorderable="false">Fixed</vibe:table.column>
            </vibe:table.header>
            <vibe:table.rows>
                <vibe:table.row value="r-1">
                    <vibe:table.cell>Row 1</vibe:table.cell>
                    <vibe:table.cell>OK</vibe:table.cell>
                </vibe:table.row>
                <vibe:table.row value="r-2" :reorderable="false">
                    <vibe:table.cell>Row 2</vibe:table.cell>
                    <vibe:table.cell>Locked</vibe:table.cell>
                </vibe:table.row>
            </vibe:table.rows>
        </vibe:table>
    BLADE);

    expect($html)
        ->toContain('vibe-table-size-sm')
        ->toContain('vibe-table-resizable')
        ->toContain('vibe:table:resizable="true"')
        ->toContain('vibe:table:reorder-rows="true"')
        ->toContain('vibe:table:reorder-columns="true"')
        ->toContain('vibe:table:storage-key="test-layout"')
        ->toContain('vibe:table:col-key="task"')
        ->toContain('vibe:table:col-width="200"')
        ->toContain('vibe:table:col-min-width="100"')
        ->toContain('role="separator"')
        ->toContain('aria-orientation="vertical"')
        ->toContain('vibe:table:resize-handle')
        ->toContain('vibe:table:col-handle')
        ->toContain('vibe:table:row-reorderable="true"')
        ->not->toContain('data-')
        ->not->toContain('variant="outline"')
        ->not->toContain(' pill ');

    // Confirm :resizable="false", :reorderable="false" omit handles cleanly
    expect(substr_count($html, 'vibe:table:resize-handle'))->toBe(1);
    expect(substr_count($html, 'vibe:table:col-handle'))->toBe(1);
    expect(substr_count($html, 'vibe:table:row-reorderable="true"'))->toBe(1);

    $this->withVite();
    foreach (['en', 'id'] as $locale) {
        $this->withSession(['locale' => $locale])
            ->get('/docs/blade/table')
            ->assertStatus(200)
            ->assertSee('id="reorder"', false)
            ->assertSee('id="resize-density"', false)
            ->assertSee('id="sticky-pinned"', false)
            ->assertSee('docs-table-layout', false);
    }
});

test('vibe:table supports sticky-header, sticky-footer, max-height scrollable wrapper, and pinned columns', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:table sticky-header sticky-footer max-height="320">
            <vibe:table.header>
                <vibe:table.column pin="left">ID</vibe:table.column>
                <vibe:table.column>Name</vibe:table.column>
                <vibe:table.column pin="right" align="right">Status</vibe:table.column>
            </vibe:table.header>
            <vibe:table.rows>
                <vibe:table.row>
                    <vibe:table.cell pin="left">1</vibe:table.cell>
                    <vibe:table.cell>Alice</vibe:table.cell>
                    <vibe:table.cell pin="right" align="right">Active</vibe:table.cell>
                </vibe:table.row>
            </vibe:table.rows>
            <vibe:table.footer :sticky="true">
                <vibe:table.cell colspan="2">Total</vibe:table.cell>
                <vibe:table.cell align="right">1 row</vibe:table.cell>
            </vibe:table.footer>
        </vibe:table>
    BLADE);

    expect($html)
        ->toContain('vibe-table-scrollable overflow-auto')
        ->toContain('--vibe-table-max-height: 320px;')
        ->toContain('vibe-table-sticky-header')
        ->toContain('vibe-table-sticky-footer')
        ->toContain('vibe-table-has-pinned')
        ->toContain('vibe:table:sticky-header="true"')
        ->toContain('vibe:table:sticky-footer="true"')
        ->toContain('vibe-table-pin-left')
        ->toContain('vibe-table-pin-right')
        ->toContain('vibe:table:pin="left"')
        ->toContain('vibe:table:pin="right"')
        ->toContain('sticky bottom-0 bg-table-footer');
});

test('vibe:table.empty and datatable empty view delegate to vibe:empty single source of truth', function () {
    $tableEmptyHtml = Blade::render(<<<'BLADE'
        <vibe:table>
            <vibe:table.header>
                <vibe:table.column>Name</vibe:table.column>
            </vibe:table.header>
            <vibe:table.rows>
                <vibe:table.empty description="Try resetting filters.">
                    <x-slot:actions>
                        <vibe:button variant="secondary">Reset</vibe:button>
                    </x-slot:actions>
                </vibe:table.empty>
            </vibe:table.rows>
        </vibe:table>
    BLADE);

    expect($tableEmptyHtml)
        ->toContain('vibe-table-row vibe-table-empty')
        ->toContain('vibe:table:empty="true"')
        ->toContain('vibe-empty')
        ->toContain('<p class="vibe-empty-title')
        ->toContain('Try resetting filters.')
        ->toContain('Reset');

    $datatableEmptySrc = file_get_contents(resource_path('views/vibe/datatable/components/table/empty.blade.php'));
    expect($datatableEmptySrc)
        ->toContain('<vibe:empty')
        ->toContain('getEmptyDescription')
        ->toContain('getEmptyIcon');

    $dummy = new class extends \Teknovate\VibeUi\DataTable\VibeDataTableComponent {
        public function configure(): void
        {
            parent::configure();
            $this->setEmptyDescription('No orders matched.')->setEmptyIcon('database');
        }

        public function builder(): \Illuminate\Database\Eloquent\Builder
        {
            return \App\Models\User::query();
        }

        public function columns(): array
        {
            return [];
        }
    };
    $dummy->configure();

    expect($dummy->getEmptyDescription())->toBe('No orders matched.')
        ->and($dummy->getEmptyIcon())->toBe('database');

    $tableSlotHtml = \Illuminate\Support\Facades\Blade::render(<<<'BLADE'
        <vibe:table.empty title="Empty rows">
            <x-slot:icon>
                <svg data-custom-table-empty-icon="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /></svg>
            </x-slot:icon>
        </vibe:table.empty>
    BLADE);

    expect($tableSlotHtml)
        ->toContain('vibe-table-empty')
        ->toContain('vibe-empty-icon')
        ->toContain('data-custom-table-empty-icon="true"')
        ->and(substr_count($tableSlotHtml, '<svg'))->toBe(1);
});

