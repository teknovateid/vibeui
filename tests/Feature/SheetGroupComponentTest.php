<?php

use Illuminate\Support\Facades\Blade;

test('sheet.group renders wrapper with group config, close-sheet-group listener, and passes group prop from vibe:sheet', function () {
    $html = Blade::render(
        <<<'BLADE'
        <vibe:sheet.group id="order-stack" close-mode="all" escape-mode="one" :offset="20" underlay-click="focus">
            <vibe:sheet id="order-main">Main</vibe:sheet>
            <vibe:sheet id="order-detail" group="external-stack">Detail</vibe:sheet>
        </vibe:sheet.group>
        BLADE
    );

    expect($html)
        ->toContain('id="order-stack"')
        ->toContain('vibe-sheet-group contents')
        ->toContain('wire:ignore.self')
        ->toContain('wire:key="order-stack-group"')
        ->toContain('window.vibeSheetGroup(')
        ->toContain('@close-sheet-group.window')
        ->toContain('\u0022closeMode\u0022:\u0022all\u0022')
        ->toContain('\u0022escapeMode\u0022:\u0022one\u0022')
        ->toContain('\u0022offset\u0022:20')
        ->toContain('\u0022underlayClick\u0022:\u0022focus\u0022')
        ->toContain('\u0022group\u0022:\u0022external-stack\u0022');

    // Ensure no duplicate class attribute on group wrapper
    expect(preg_match('/<div[^>]*id="order-stack"[^>]*>/', $html, $groupMatch))->toBe(1)
        ->and(substr_count($groupMatch[0], 'class="'))->toBe(1);

    $css = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($css)
        ->toContain('.vibe-sheet-backdrop.vibe-sheet-backdrop-ghost')
        ->toContain('.vibe-sheet-backdrop.vibe-sheet-backdrop-passthrough')
        ->toContain('.vibe-sheet.vibe-sheet-underlay')
        ->not->toMatch('/\.vibe-sheet[^\n{]*\[data-/');
});

test('sheet.group coordinates stacking order, z-index, single backdrop, closeMode one/all, escapeMode, locked sheets, underlay focus, and cleanup', function () {
    $nvmNode = glob('/home/fahril/.nvm/versions/node/*/bin/node');
    $nodeBin = $nvmNode ? end($nvmNode) : trim((string) shell_exec('command -v node 2>/dev/null'));
    if ($nodeBin === '') {
        $this->markTestSkipped('Node binary is not available for JS execution verification.');
    }

    $sheetPath = realpath(resource_path('js/vibe/sheet.js'));
    expect($sheetPath)->not->toBeFalse();

    $script = <<<'JS'
import assert from 'node:assert/strict';
import { createRequire } from 'node:module';
import { pathToFileURL } from 'node:url';

const require = createRequire(process.argv[2]);
const { JSDOM } = require('jsdom');

const dom = new JSDOM(`<!doctype html><html><body>
    <div id="outside"></div>
    <div id="grp-one" class="vibe-sheet-group contents">
        <div id="root-a" class="vibe-sheet-root contents"></div>
        <div id="root-b" class="vibe-sheet-root contents"></div>
    </div>
    <div id="ov-a" class="vibe-sheet-overlay-container"><div id="bd-a" class="vibe-sheet-backdrop"></div><div id="sheet-a" class="vibe-sheet vibe-sheet-fixed vibe-sheet-right is-collapsed"></div></div>
    <div id="ov-b" class="vibe-sheet-overlay-container"><div id="bd-b" class="vibe-sheet-backdrop"></div><div id="sheet-b" class="vibe-sheet vibe-sheet-fixed vibe-sheet-right is-collapsed"></div></div>

    <div id="grp-all" class="vibe-sheet-group contents">
        <div id="root-c" class="vibe-sheet-root contents"><div id="bd-c" class="vibe-sheet-backdrop"></div><div id="sheet-c" class="vibe-sheet vibe-sheet-fixed vibe-sheet-right is-collapsed"></div></div>
        <div id="root-d" class="vibe-sheet-root contents"><div id="bd-d" class="vibe-sheet-backdrop"></div><div id="sheet-d" class="vibe-sheet vibe-sheet-fixed vibe-sheet-right is-collapsed"></div></div>
    </div>

    <div id="grp-lock" class="vibe-sheet-group contents">
        <div id="root-e" class="vibe-sheet-root contents"><div id="bd-e" class="vibe-sheet-backdrop"></div><div id="sheet-e" class="vibe-sheet vibe-sheet-fixed vibe-sheet-right is-collapsed"></div></div>
        <div id="root-f" class="vibe-sheet-root contents"><div id="bd-f" class="vibe-sheet-backdrop"></div><div id="sheet-f" class="vibe-sheet vibe-sheet-fixed vibe-sheet-right is-collapsed"></div></div>
        <div id="root-g" class="vibe-sheet-root contents"><div id="bd-g" class="vibe-sheet-backdrop"></div><div id="sheet-g" class="vibe-sheet vibe-sheet-fixed vibe-sheet-right is-collapsed"></div></div>
    </div>

    <div id="ov-x" class="vibe-sheet-overlay-container"><div id="bd-x" class="vibe-sheet-backdrop"></div><div id="sheet-x" class="vibe-sheet vibe-sheet-fixed vibe-sheet-right is-collapsed"></div></div>
    <div id="ov-y" class="vibe-sheet-overlay-container"><div id="bd-y" class="vibe-sheet-backdrop"></div><div id="sheet-y" class="vibe-sheet vibe-sheet-fixed vibe-sheet-right is-collapsed"></div></div>
</body></html>`);

globalThis.window = dom.window;
globalThis.document = dom.window.document;
globalThis.HTMLElement = dom.window.HTMLElement;
globalThis.Element = dom.window.Element;
globalThis.SVGElement = dom.window.SVGElement;
globalThis.NodeList = dom.window.NodeList;
globalThis.Node = dom.window.Node;
globalThis.CustomEvent = dom.window.CustomEvent;
globalThis.getComputedStyle = dom.window.getComputedStyle;
globalThis.requestAnimationFrame = (fn) => fn();

const { vibeSheet, vibeSheetGroup } = await import(pathToFileURL(process.argv[2]).href);

// Simulate Alpine teleportBack link for grp-one (teleported overlays live under body)
document.getElementById('sheet-a')._x_teleportBack = document.getElementById('root-a');
document.getElementById('sheet-b')._x_teleportBack = document.getElementById('root-b');

const makeGroup = (cfg) => {
    const cleanups = [];
    const g = vibeSheetGroup(cfg);
    g.$cleanup = (fn) => cleanups.push(fn);
    g.init();
    return { g, cleanup: () => cleanups.forEach((fn) => fn()) };
};

const makeSheet = (id, rootId, extra = {}) => {
    const el = document.getElementById(id);
    const root = rootId ? document.getElementById(rootId) : el;
    el.getBoundingClientRect = () => ({ width: 320, height: 800 });
    const cleanups = [];
    const s = vibeSheet({
        id,
        position: 'right',
        layout: 'fixed',
        backdrop: true,
        closeOnOutsideClick: true,
        state: 'collapsed',
        ...extra,
    });
    s.$el = root;
    s.$nextTick = (cb) => cb();
    s.$watch = () => {};
    s.$cleanup = (fn) => cleanups.push(fn);
    s.init();
    return { s, el, cleanup: () => cleanups.forEach((fn) => fn()) };
};

const groupChanges = [];
window.addEventListener('sheet-group-change', (e) => groupChanges.push(e.detail));

// 1. closeMode="one" with teleported _x_teleportBack detection
makeGroup({ id: 'grp-one', closeMode: 'one', stackedEffect: true, singleBackdrop: true, baseZIndex: 60, zStep: 10, offset: 16 });
const a = makeSheet('sheet-a', 'root-a');
const b = makeSheet('sheet-b', 'root-b');

// Open B first, then A — A must be on top regardless of DOM order
b.s.open();
a.s.open();
assert.deepEqual(window.vibeSheetGroups.getStack('grp-one'), ['sheet-b', 'sheet-a']);
assert.equal(window.vibeSheetGroups.count('grp-one'), 2);
assert.equal(window.vibeSheetGroups.top('grp-one'), 'sheet-a');
assert.equal(document.getElementById('ov-b').style.zIndex, '60');
assert.equal(document.getElementById('ov-a').style.zIndex, '70');
assert.equal(document.getElementById('bd-b').classList.contains('vibe-sheet-backdrop-ghost'), false);
assert.equal(document.getElementById('bd-a').classList.contains('vibe-sheet-backdrop-ghost'), true);
assert.equal(b.el.classList.contains('vibe-sheet-underlay'), true);
assert.equal(b.el.style.getPropertyValue('--vibe-sheet-depth'), '1');
assert.equal(a.el.classList.contains('vibe-sheet-underlay'), false);

// Non-top sheet ignores outside/backdrop click & Escape
a.s.lastTriggerTime = Date.now() - 200;
b.s.lastTriggerTime = Date.now() - 200;
b.s.handleBackdropClick();
b.s.handleEscape();
assert.equal(b.s.state, 'expanded');

// Top sheet backdrop click closes ONLY A; B returns to depth 0
a.s.handleBackdropClick();
assert.equal(a.s.state, 'collapsed');
assert.equal(b.s.state, 'expanded');
assert.equal(b.el.classList.contains('vibe-sheet-underlay'), false);
assert.equal(document.getElementById('bd-b').classList.contains('vibe-sheet-backdrop-ghost'), false);

// Second Escape closes B
b.s.handleEscape();
assert.equal(b.s.state, 'collapsed');
assert.equal(window.vibeSheetGroups.count('grp-one'), 0);

// 1b. Same-tick cascade regression: backdrop click, close button click, and Escape must only close ONE layer
await new Promise((r) => setTimeout(r, 10));
b.s.open();
a.s.open();
a.s.lastTriggerTime = Date.now() - 200;
b.s.lastTriggerTime = Date.now() - 200;
a.s.handleBackdropClick();
b.s.handleOutsideClick({ target: document.getElementById('outside') }); // same click event bubbling to document
assert.equal(a.s.state, 'collapsed');
assert.equal(b.s.state, 'expanded', 'Same-tick outside click must not cascade-close underlay sheet B');

await new Promise((r) => setTimeout(r, 10));
a.s.open();
a.s.lastTriggerTime = Date.now() - 200;
b.s.lastTriggerTime = Date.now() - 200;
a.s.close(); // simulates clicking close button inside sheet A
b.s.handleOutsideClick({ target: document.getElementById('outside') }); // same click event bubbling to document
assert.equal(a.s.state, 'collapsed');
assert.equal(b.s.state, 'expanded', 'Clicking close button on A must not cascade-close underlay sheet B');

await new Promise((r) => setTimeout(r, 10));
a.s.open();
a.s.lastTriggerTime = Date.now() - 200;
b.s.lastTriggerTime = Date.now() - 200;
a.s.handleEscape();
b.s.handleEscape(); // same Escape keydown event hitting B's window listener
assert.equal(a.s.state, 'collapsed');
assert.equal(b.s.state, 'expanded', 'Same-tick Escape must not cascade-close underlay sheet B');

await new Promise((r) => setTimeout(r, 10));
b.s.handleEscape();
assert.equal(b.s.state, 'collapsed');

// 2. closeMode="all" with escapeMode="one"
makeGroup({ id: 'grp-all', closeMode: 'all', escapeMode: 'one' });
const c = makeSheet('sheet-c', 'root-c');
const d = makeSheet('sheet-d', 'root-d');
c.s.open();
d.s.open();
c.s.lastTriggerTime = Date.now() - 200;
d.s.lastTriggerTime = Date.now() - 200;

// Escape closes only top (D)
d.s.handleEscape();
assert.equal(d.s.state, 'collapsed');
assert.equal(c.s.state, 'expanded');

// Re-open D, backdrop click closes both C and D
d.s.open();
d.s.lastTriggerTime = Date.now() - 200;
d.s.handleBackdropClick();
assert.equal(d.s.state, 'collapsed');
assert.equal(c.s.state, 'collapsed');

// 3. closeMode="all" stops at locked sheet (closeOnOutsideClick: false) and pops it
makeGroup({ id: 'grp-lock', closeMode: 'all' });
const e = makeSheet('sheet-e', 'root-e');
const f = makeSheet('sheet-f', 'root-f', { closeOnOutsideClick: false });
const g = makeSheet('sheet-g', 'root-g');
e.s.open();
f.s.open();
g.s.open();
e.s.lastTriggerTime = Date.now() - 200;
f.s.lastTriggerTime = Date.now() - 200;
g.s.lastTriggerTime = Date.now() - 200;

g.s.handleOutsideClick({ target: document.getElementById('outside') });
assert.equal(g.s.state, 'collapsed');
assert.equal(f.s.state, 'expanded');
assert.equal(f.s.isPopping, true);
assert.equal(e.s.state, 'expanded');

// 4. Detached group prop + underlayClick="focus" + passthrough ghost backdrop + cleanup
makeGroup({ id: 'detached-focus', closeMode: 'one', underlayClick: 'focus' });
const x = makeSheet('sheet-x', 'sheet-x', { group: 'detached-focus' });
const y = makeSheet('sheet-y', 'sheet-y', { group: 'detached-focus' });
x.s.open();
y.s.open();
assert.equal(document.getElementById('bd-y').classList.contains('vibe-sheet-backdrop-passthrough'), true);
y.s.lastTriggerTime = Date.now() - 200;
y.s.handleOutsideClick({ target: x.el });
assert.equal(window.vibeSheetGroups.top('detached-focus'), 'sheet-x');
assert.equal(x.el.classList.contains('vibe-sheet-underlay'), false);
assert.equal(y.el.classList.contains('vibe-sheet-underlay'), true);

// Cleanup removes sheet from group stack
x.cleanup();
assert.equal(window.vibeSheetGroups.top('detached-focus'), 'sheet-y');
assert.equal(window.vibeSheetGroups.count('detached-focus'), 1);

assert.ok(groupChanges.length >= 6);
console.log('SHEET_GROUP_OK');
JS;

    $tmpFile = sys_get_temp_dir() . '/vibe_sheet_group_test_' . uniqid() . '.mjs';
    file_put_contents($tmpFile, $script);
    try {
        $out = shell_exec(escapeshellarg($nodeBin) . ' ' . escapeshellarg($tmpFile) . ' ' . escapeshellarg($sheetPath) . ' 2>&1');
        expect((string) $out)->toContain('SHEET_GROUP_OK');
    } finally {
        @unlink($tmpFile);
    }
});
