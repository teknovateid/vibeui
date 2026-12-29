<?php

use Illuminate\Support\Facades\Blade;

test('sheet renders default and card variant with card colors', function ($variant) {
    $html = Blade::render(
        '<vibe:sheet id="test-sheet" variant="' . $variant . '">Content</vibe:sheet>'
    );

    expect($html)
        ->toContain('bg-card')
        ->toContain('text-card-foreground')
        ->toContain('border-border');
})->with(['default', 'card']);

test('sheet renders sidebar variant with sidebar colors', function () {
    $html = Blade::render(
        '<vibe:sheet id="test-sidebar-sheet" variant="sidebar">Content</vibe:sheet>'
    );

    expect($html)
        ->toContain('bg-sidebar')
        ->toContain('text-sidebar-foreground')
        ->toContain('border-sidebar-border')
        ->toContain('sheet-variant-sidebar');
});

test('sheet renders muted variant with respective colors', function () {
    $mutedHtml = Blade::render(
        '<vibe:sheet id="test-muted-sheet" variant="muted">Content</vibe:sheet>'
    );
    expect($mutedHtml)
        ->toContain('bg-muted')
        ->toContain('text-muted-foreground');
});

test('sheet header and footer support variant sidebar styling', function () {
    $html = Blade::render(
        <<<'BLADE'
        <vibe:sheet id="test-sub-sheet" variant="sidebar">
            <vibe:sheet.header>Header</vibe:sheet.header>
            <vibe:sheet.content>Content</vibe:sheet.content>
            <vibe:sheet.footer>Footer</vibe:sheet.footer>
        </vibe:sheet>
        BLADE
    );

    expect($html)
        ->toContain('group-[.vibe-sheet-variant-sidebar]/sheet:border-sidebar-border');
});

test('sheet with position right uses right: 0 in inner styling', function () {
    $html = Blade::render(
        '<vibe:sheet id="test-right-sheet" position="right" layout="fixed" default-size="400">Content</vibe:sheet>'
    );

    expect($html)
        ->toContain('top: 0; right: 0; bottom: 0; width: 400px')
        ->toContain('top: 0; right: 0; bottom: 0; width: ${size}px');
});

test('sheet defaults to fixed full height drawer with backdrop and collapsed state', function () {
    $html = Blade::render(
        '<vibe:sheet id="demo-sheet-basic" position="right" behavior="collapsible" :defaultSize="320">Content</vibe:sheet>'
    );

    expect($html)
        ->toContain('fixed right-0 top-0 bottom-0 h-dvh shadow-2xl')
        ->toContain('sheet-fixed')
        ->toContain('is-collapsed')
        ->toContain('sheet-dismissible')
        ->toContain('x-teleport="body"')
        ->toContain('backdrop-blur-xs');
});

test('sheet supports size presets', function () {
    $htmlSm = Blade::render(
        '<vibe:sheet id="test-sm" size="sm">Content</vibe:sheet>'
    );
    expect($htmlSm)->toContain('width: 300px');

    $htmlMd = Blade::render(
        '<vibe:sheet id="test-md" size="md">Content</vibe:sheet>'
    );
    expect($htmlMd)->toContain('width: 380px');

    $htmlLg = Blade::render(
        '<vibe:sheet id="test-lg" size="lg">Content</vibe:sheet>'
    );
    expect($htmlLg)->toContain('width: 500px');
});

test('sheet with layout relative defaults to expanded state without backdrop', function () {
    $html = Blade::render(
        '<vibe:sheet id="test-relative-sheet" layout="relative">Content</vibe:sheet>'
    );

    expect($html)
        ->toContain('sheet-relative')
        ->toContain('is-expanded')
        ->not->toContain('sheet-dismissible')
        ->not->toContain('x-teleport="body"');
});

test('sheet applies responsive mobile width constraint on sidebar variant and supports mobileSize prop', function () {
    $htmlSidebar = Blade::render(
        '<vibe:sheet id="test-mobile-sheet" variant="sidebar" position="left" layout="relative">Content</vibe:sheet>'
    );

    expect($htmlSidebar)
        ->toContain('max-w-[calc(100vw-3rem)]')
        ->toContain('md:max-w-full')
        ->toContain('\u0022mobileSize\u0022:\u0022280\u0022');

    $htmlCustom = Blade::render(
        '<vibe:sheet id="test-custom-mobile" position="left" layout="relative" mobileSize="260">Content</vibe:sheet>'
    );

    expect($htmlCustom)
        ->toContain('\u0022mobileSize\u0022:\u0022260\u0022');
});

test('sheet supports mobileSize full and w-full class on mobile with max-w on larger screens', function () {
    $htmlFull = Blade::render(
        '<vibe:sheet id="test-full-sheet" position="right" layout="absolute" mobileSize="full" class="w-full sm:max-w-md">Content</vibe:sheet>'
    );

    expect($htmlFull)
        ->toContain('\u0022mobileSize\u0022:\u0022full\u0022')
        ->toContain('w-full')
        ->toContain('sm:max-w-md')
        ->not->toContain('max-w-[calc(100vw-3rem)]');
});

test('sheet with dismissibleButton false does not render outer floating close button', function () {
    $htmlWithoutBtn = Blade::render(
        '<vibe:sheet id="test-no-dismiss-btn" layout="absolute" :dismissibleButton="false"><vibe:sheet.header>Header</vibe:sheet.header></vibe:sheet>'
    );

    expect($htmlWithoutBtn)
        ->not->toContain('absolute top-3 inset-e-3 z-30');
});

test('overlay sheet suppresses floating dismiss button automatically when header already renders vibe:sheet.close', function () {
    $htmlWithHeaderClose = Blade::render(
        '<vibe:sheet id="test-single-close" layout="fixed" position="right"><vibe:sheet.header><div class="flex items-center justify-between"><span>Header</span><vibe:sheet.close /></div></vibe:sheet.header><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>'
    );
    $htmlWithoutHeaderClose = Blade::render(
        '<vibe:sheet id="test-auto-close" layout="fixed" position="right"><vibe:sheet.header>Header</vibe:sheet.header><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>'
    );

    expect(substr_count($htmlWithHeaderClose, 'vibe-sheet-close'))->toBe(1)
        ->and(substr_count($htmlWithoutHeaderClose, 'vibe-sheet-close'))->toBe(1);
});

test('sheet delegates logic to vibeSheet module in both teleport and non-teleport modes', function () {
    $htmlTeleport = Blade::render(
        '<vibe:sheet id="test-teleport-sheet" layout="fixed">Content</vibe:sheet>'
    );
    $htmlRelative = Blade::render(
        '<vibe:sheet id="test-relative-sheet" layout="relative">Content</vibe:sheet>'
    );

    expect($htmlTeleport)
        ->toContain('window.vibeSheet(')
        ->toContain('x-teleport="body"')
        ->not->toContain('doResize(e)');

    expect($htmlRelative)
        ->toContain('window.vibeSheet(')
        ->not->toContain('x-teleport="body"')
        ->not->toContain('doResize(e)');

    $sheetJs = file_get_contents(resource_path('js/vibe/sheet.js'));
    expect($sheetJs)
        ->toContain('function vibeSheet(')
        ->toContain('window.vibeSheet')
        ->toContain('vibe-sheet-ready');
});

test('sheet allows overflow when expanded or minified so dropdowns and popovers are not clipped', function () {
    $relativeHtml = Blade::render(
        '<vibe:sheet id="test-sidebar-overflow" variant="sidebar" position="left" layout="relative" behavior="minify">Content</vibe:sheet>'
    );
    $fixedHtml = Blade::render(
        '<vibe:sheet id="test-fixed-overflow" position="right" layout="fixed">Content</vibe:sheet>'
    );

    expect($relativeHtml)
        ->toContain('overflow-visible group-[.is-collapsed]/sheet:overflow-hidden')
        ->not->toContain('group-[.is-minified]/sheet:overflow-visible');

    expect($fixedHtml)
        ->toContain('overflow-visible group-[.is-collapsed]/sheet:overflow-hidden')
        ->not->toContain('group-[.is-minified]/sheet:overflow-visible');
});

test('resizable sheet supports customizable in-sheet handle, both handles, and custom edge SVG slot', function () {
    $edgeOnlyHtml = Blade::render(
        '<vibe:sheet id="test-edge-handle" layout="relative" position="left" :resizable="true"><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>'
    );
    $customInSheetHtml = Blade::render(
        '<vibe:sheet id="test-custom-handle" layout="absolute" position="bottom" :resizable="true"><vibe:sheet.handle><svg class="custom-grip" /></vibe:sheet.handle><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>'
    );
    $bothHandlesHtml = Blade::render(
        '<vibe:sheet id="test-both-handles" layout="relative" position="left" :resizable="true" resizeHandle="both"><vibe:sheet.handle /><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>'
    );
    $customEdgeSlotHtml = Blade::render(
        '<vibe:sheet id="test-edge-slot" layout="relative" position="left" :resizable="true"><x-slot:resizeHandle><svg class="edge-svg" /></x-slot:resizeHandle><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>'
    );

    expect($edgeOnlyHtml)
        ->toContain('vibe-sheet-resize-handle')
        ->not->toContain('vibe-sheet-custom-handle');

    expect($customInSheetHtml)
        ->toContain('vibe-sheet-custom-handle')
        ->toContain('inline-flex w-fit')
        ->toContain('custom-grip')
        ->not->toContain('vibe-sheet-resize-handle');

    expect(preg_match('/<div[^>]*vibe-sheet-custom-handle[^>]*>/', $customInSheetHtml, $handleMatch))->toBe(1)
        ->and($handleMatch[0])
        ->toContain('inline-flex w-fit')
        ->not->toContain('w-full');

    expect($bothHandlesHtml)
        ->toContain('vibe-sheet-custom-handle')
        ->toContain('vibe-sheet-resize-handle');

    expect($customEdgeSlotHtml)
        ->toContain('vibe-sheet-resize-handle')
        ->toContain('top-1/2 -translate-y-1/2')
        ->toContain('edge-svg')
        ->not->toContain('top-0 bottom-0');
});

test('resizable overlay sheet stays open when dragged to maxSize and released outside the sheet', function () {
    $html = Blade::render(
        '<vibe:sheet id="test-resize-overlay" layout="fixed" position="right" :backdrop="true" :resizable="true"><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>'
    );

    expect($html)
        ->toContain('handleBackdropClick()')
        ->toContain('handleOutsideClick($event)')
        ->toContain('stopResize()');

    $nvmNode = glob('/home/fahril/.nvm/versions/node/*/bin/node');
    $nodeBin = $nvmNode ? end($nvmNode) : trim((string) shell_exec('command -v node 2>/dev/null'));
    if ($nodeBin === '') {
        $this->markTestSkipped('Node binary is not available for JS execution verification.');
    }

    $sheetPath = realpath(resource_path('js/vibe/sheet.js'));
    expect($sheetPath)->not->toBeFalse();

    $script = <<<'JS'
import assert from 'node:assert/strict';
import { pathToFileURL } from 'node:url';

const sheetEl = {
    id: 'resize-overlay-sheet',
    classList: { add() {}, remove() {}, contains: (c) => c === 'vibe-sheet' },
    offsetWidth: 320,
    getBoundingClientRect: () => ({ width: 320, height: 800 }),
    querySelector: () => null,
};

globalThis.requestAnimationFrame = (fn) => fn();
globalThis.document = {
    body: { classList: { add() {}, remove() {}, contains: () => false }, style: {} },
    getElementById: (id) => (id === 'resize-overlay-sheet' ? sheetEl : null),
    querySelector: () => null,
    querySelectorAll: () => [],
    addEventListener: () => {},
};
globalThis.window = {
    innerWidth: 1280,
    innerHeight: 800,
    addEventListener: () => {},
    removeEventListener: () => {},
    dispatchEvent: () => {},
};
globalThis.CustomEvent = class { constructor(type) { this.type = type; } };

const { vibeSheet } = await import(pathToFileURL(process.argv[2]).href);

const sheet = vibeSheet({
    id: 'resize-overlay-sheet',
    position: 'right',
    layout: 'fixed',
    size: 320,
    minSize: 200,
    maxSize: 500,
    resizable: true,
    closeOnOutsideClick: true,
    state: 'expanded',
});
sheet.$el = sheetEl;
sheet.$nextTick = (cb) => cb();
sheet.$watch = () => {};
sheet.init();

// Simulate cooldown expired after opening, then drag past maxSize and release outside
sheet.lastTriggerTime = 0;
sheet.startResize({ clientX: 960, clientY: 200 });
assert.equal(sheet.isResizing, true);
sheet.doResize({ clientX: 100, clientY: 200 });
assert.equal(sheet.size, 500);
sheet.stopResize();
assert.equal(sheet.isResizing, false);

sheet.handleBackdropClick();
sheet.handleOutsideClick({ target: { closest: () => null } });
assert.equal(sheet.state, 'expanded');

// Normal outside/backdrop click after cooldown still dismisses the sheet
sheet.lastTriggerTime = Date.now() - 200;
sheet.handleBackdropClick();
assert.equal(sheet.state, 'collapsed');

console.log('SHEET_RESIZE_DISMISS_OK');
JS;

    $tmpFile = sys_get_temp_dir() . '/vibe_sheet_resize_test_' . uniqid() . '.mjs';
    file_put_contents($tmpFile, $script);
    try {
        $out = shell_exec(escapeshellarg($nodeBin) . ' ' . escapeshellarg($tmpFile) . ' ' . escapeshellarg($sheetPath) . ' 2>&1');
        expect((string) $out)->toContain('SHEET_RESIZE_DISMISS_OK');
    } finally {
        @unlink($tmpFile);
    }
});

test('sheet presets (slide, pop, bounce, pulse, wobble, shake) animate cleanly without retaining exit translateX(100%)', function () {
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

const dom = new JSDOM('<!doctype html><html><body><aside id="anim-sheet" class="vibe-sheet vibe-sheet-fixed vibe-sheet-right is-collapsed" style="width:340px"></aside></body></html>');
globalThis.window = dom.window;
globalThis.document = dom.window.document;
globalThis.HTMLElement = dom.window.HTMLElement;
globalThis.Element = dom.window.Element;
globalThis.SVGElement = dom.window.SVGElement;
globalThis.NodeList = dom.window.NodeList;
globalThis.Node = dom.window.Node;
globalThis.CustomEvent = dom.window.CustomEvent;
globalThis.getComputedStyle = dom.window.getComputedStyle;
globalThis.requestAnimationFrame = (fn) => setTimeout(() => fn(performance.now()), 16);
globalThis.cancelAnimationFrame = clearTimeout;

const { vibeSheet } = await import(pathToFileURL(process.argv[2]).href);
const sheetEl = document.getElementById('anim-sheet');

const watchers = [];
const sheet = vibeSheet({
    id: 'anim-sheet',
    position: 'right',
    layout: 'fixed',
    animation: 'slide',
    size: 340,
    state: 'collapsed',
});
sheet.$el = sheetEl;
sheet.$nextTick = (cb) => Promise.resolve().then(cb);
sheet.$watch = (prop, cb) => watchers.push({ prop, cb });
sheet.init();
sheet.isInitialized = true;

const setState = async (next) => {
    const prev = sheet.state;
    sheet.state = next;
    sheetEl.classList.toggle('is-collapsed', next === 'collapsed');
    sheetEl.classList.toggle('is-expanded', next === 'expanded');
    watchers.filter((w) => w.prop === 'state').forEach((w) => w.cb(next, prev));
    await Promise.resolve();
};

// 1. Open with slide, then close (triggers exit x: ['0%', '100%'])
await setState('expanded');
await sheet._motionCtrl?.finished;
await setState('collapsed');
await sheet._motionCtrl?.finished;
assert.equal(sheet.isClosing, false);
assert.equal(sheetEl.classList.contains('is-closing'), false);
assert.equal(sheetEl.style.transform, '');

// 2. Re-open with pop, bounce, pulse, wobble, shake — none may carry translateX(100%)
for (const preset of ['pop', 'bounce', 'pulse', 'wobble', 'shake']) {
    sheet.animation = preset;
    await setState('expanded');
    await new Promise((r) => setTimeout(r, 30));
    assert.equal(
        sheetEl.style.transform.includes('translateX(100%)'),
        false,
        `Preset ${preset} leaked translateX(100%): ${sheetEl.style.transform}`,
    );
    if (preset === 'wobble') {
        assert.equal(sheetEl.style.transformOrigin, 'center');
    }
    await sheet._motionCtrl?.finished;
    assert.equal(sheetEl.style.transform, '');
    assert.equal(sheetEl.style.transformOrigin, '');
    assert.equal(sheetEl.classList.contains('vibe-motion-managed'), false);

    await setState('collapsed');
    await sheet._motionCtrl?.finished;
}

console.log('SHEET_PRESETS_CLEAN_OK');
JS;

    $tmpFile = sys_get_temp_dir() . '/vibe_sheet_presets_test_' . uniqid() . '.mjs';
    file_put_contents($tmpFile, $script);
    try {
        $out = shell_exec(escapeshellarg($nodeBin) . ' ' . escapeshellarg($tmpFile) . ' ' . escapeshellarg($sheetPath) . ' 2>&1');
        expect((string) $out)->toContain('SHEET_PRESETS_CLEAN_OK');
    } finally {
        @unlink($tmpFile);
    }
});

test('persisted sheet wraps x-persist on a plain Alpine-free container and uses pointerdown resize handle', function () {
    $html = Blade::render(
        '<vibe:sheet id="persisted-sidebar" layout="relative" :resizable="true" x-persist="vibe-sidebar-test"><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>'
    );

    expect($html)
        ->toContain('<div x-persist="vibe-sidebar-test" class="contents">')
        ->toContain('@pointerdown.prevent="startResize($event)"')
        ->not->toContain('@mousemove.window=')
        ->not->toContain('@touchmove.window=');

    expect(preg_match('/<div x-persist="vibe-sidebar-test"[^>]*>/', $html, $wrapperMatch))->toBe(1)
        ->and($wrapperMatch[0])->not->toContain('x-data');

    expect(preg_match('/<div[^>]*id="persisted-sidebar"[^>]*>/', $html, $sheetMatch))->toBe(1)
        ->and($sheetMatch[0])
        ->toContain('x-data=')
        ->not->toContain('x-persist=');
});

test('sheet drag resize uses document-level pointer listeners and cleans up on pointerup and livewire:navigating', function () {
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

const dom = new JSDOM('<!doctype html><html><body><div id="sidebar-test" class="vibe-sheet vibe-sheet-relative vibe-sheet-left is-expanded" style="width:260px"></div></body></html>');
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

const { vibeSheet } = await import(pathToFileURL(process.argv[2]).href);
const sheetEl = document.getElementById('sidebar-test');
sheetEl.getBoundingClientRect = () => ({ width: 260, height: 800 });

const sheet = vibeSheet({
    id: 'sidebar-test',
    position: 'left',
    layout: 'relative',
    behavior: 'minify',
    size: 260,
    minSize: 150,
    maxSize: 420,
    minifiedSize: 76,
    resizable: true,
    state: 'expanded',
});
sheet.$el = sheetEl;
sheet.$nextTick = (cb) => cb();
sheet.$watch = () => {};
sheet.init();

// Right-click must not initiate drag resize
sheet.startResize({ type: 'pointerdown', button: 2, clientX: 260, clientY: 100 });
assert.equal(sheet.isResizing, false);

// Primary pointer button attaches document listeners and tracks move
sheet.startResize({ type: 'pointerdown', button: 0, clientX: 260, clientY: 100 });
assert.equal(sheet.isResizing, true);
assert.equal(document.body.style.cursor, 'col-resize');
assert.equal(document.body.style.webkitUserSelect, 'none');
assert.equal(document.body.style.userSelect, 'none');

const moveEvt = new dom.window.Event('pointermove');
moveEvt.clientX = 340;
moveEvt.clientY = 100;
document.dispatchEvent(moveEvt);
assert.equal(sheet.size, 340);

// pointerup finishes resize and clears body styles + listeners
document.dispatchEvent(new dom.window.Event('pointerup'));
assert.equal(sheet.isResizing, false);
assert.equal(document.body.style.cursor, '');
assert.equal(document.body.style.webkitUserSelect, '');
assert.equal(document.body.style.userSelect, '');

const moveAfterUp = new dom.window.Event('pointermove');
moveAfterUp.clientX = 400;
moveAfterUp.clientY = 100;
document.dispatchEvent(moveAfterUp);
assert.equal(sheet.size, 340);

// Mid-drag livewire:navigating stops resize and cleans up
sheet.startResize({ type: 'pointerdown', button: 0, clientX: 340, clientY: 100 });
assert.equal(sheet.isResizing, true);
document.dispatchEvent(new dom.window.Event('livewire:navigating'));
assert.equal(sheet.isResizing, false);
assert.equal(document.body.style.cursor, '');
assert.equal(document.body.style.webkitUserSelect, '');
assert.equal(document.body.style.userSelect, '');

console.log('SHEET_POINTER_RESIZE_OK');
JS;

    $tmpFile = sys_get_temp_dir() . '/vibe_sheet_pointer_test_' . uniqid() . '.mjs';
    file_put_contents($tmpFile, $script);
    try {
        $out = shell_exec(escapeshellarg($nodeBin) . ' ' . escapeshellarg($tmpFile) . ' ' . escapeshellarg($sheetPath) . ' 2>&1');
        expect((string) $out)->toContain('SHEET_POINTER_RESIZE_OK');
    } finally {
        @unlink($tmpFile);
    }
});

test('sheet renders backdrop consistently in teleport and non-teleport modes without static pointer-events conflicts', function (bool $teleport) {
    $id = $teleport ? 'sheet-tp-on' : 'sheet-tp-off';
    $html = Blade::render(
        '<vibe:sheet id="' . $id . '" layout="fixed" :teleport="' . ($teleport ? 'true' : 'false') . '" :backdrop="true" :closeOnOutsideClick="true">Body</vibe:sheet>'
    );

    expect($html)
        ->toContain('vibe-sheet-root contents')
        ->toContain('wire:ignore.self')
        ->toContain('wire:key="' . $id . '-backdrop"')
        ->toContain('wire:key="' . $id . '-dialog"')
        ->toContain('@click="handleBackdropClick()"')
        ->toContain('data-state="collapsed"')
        ->toContain(':data-state="state"')
        ->toContain('{ open(); }')
        ->toContain('{ close(); }')
        ->not->toContain("state = 'expanded'; saveToStorage();")
        ->not->toContain("state = 'collapsed'; saveToStorage();");

    if ($teleport) {
        expect($html)->toContain('x-teleport="body"')
            ->toContain('wire:key="' . $id . '-overlay"');
    } else {
        expect($html)->not->toContain('x-teleport="body"')
            ->toContain('z-50');
    }

    expect(preg_match('/<div[^>]*vibe-sheet-backdrop[^>]*>/', $html, $backdropMatch))->toBe(1);
    expect(preg_match('/\sclass="([^"]*)"/', $backdropMatch[0], $classMatch))->toBe(1);
    $staticBackdropClasses = preg_split('/\s+/', trim($classMatch[1]));

    expect($staticBackdropClasses)
        ->not->toContain('pointer-events-none')
        ->not->toContain('pointer-events-auto')
        ->not->toContain('opacity-0')
        ->not->toContain('opacity-100')
        ->not->toContain('invisible')
        ->not->toContain('visible');

    // Backdrop must appear BEFORE (outside) the sheet dialog element
    $backdropPos = strpos($html, 'vibe-sheet-backdrop');
    $dialogPos = strpos($html, 'id="' . $id . '"');
    expect($backdropPos)->toBeLessThan($dialogPos);

    $css = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($css)
        ->toContain('.vibe-sheet-backdrop.is-expanded')
        ->not->toContain('.vibe-sheet-backdrop[data-state');
})->with([true, false]);

test('sheet backdrop and outside clicks dismiss reliably after open-sheet, pointercancel, window blur, and stale resize state, and emit open/close events', function () {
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
    <div id="outside-el"></div>
    <div id="backdrop-tp" class="vibe-sheet-backdrop"></div>
    <div id="sheet-tp" class="vibe-sheet vibe-sheet-fixed vibe-sheet-right is-collapsed" style="width:320px"></div>
    <div id="backdrop-inline" class="vibe-sheet-backdrop"></div>
    <div id="sheet-inline" class="vibe-sheet vibe-sheet-fixed vibe-sheet-right is-collapsed" style="width:320px"></div>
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

const { vibeSheet } = await import(pathToFileURL(process.argv[2]).href);

const createSheet = (id, teleport) => {
    const el = document.getElementById(id);
    el.getBoundingClientRect = () => ({ width: 320, height: 800 });
    const cleanups = [];
    const sheet = vibeSheet({
        id,
        position: 'right',
        layout: 'fixed',
        teleport,
        backdrop: true,
        resizable: true,
        closeOnOutsideClick: true,
        size: 320,
        minSize: 0,
        maxSize: 500,
        state: 'collapsed',
    });
    sheet.$el = el;
    sheet.$nextTick = (cb) => cb();
    sheet.$watch = () => {};
    sheet.$cleanup = (fn) => cleanups.push(fn);
    sheet.init();
    return { sheet, el, cleanup: () => cleanups.forEach((fn) => fn()) };
};

// 1. Backdrop click closes sheet in both teleport=true and teleport=false
for (const [id, teleport, backdropId] of [
    ['sheet-tp', true, 'backdrop-tp'],
    ['sheet-inline', false, 'backdrop-inline'],
]) {
    const events = [];
    const onOpened = (e) => events.push({ type: 'sheet-opened', detail: e.detail });
    const onClosed = (e) => events.push({ type: 'sheet-closed', detail: e.detail });
    window.addEventListener('sheet-opened', onOpened);
    window.addEventListener('sheet-closed', onClosed);

    const { sheet, cleanup } = createSheet(id, teleport);
    const backdrop = document.getElementById(backdropId);

    // Simulate stuck isResizing before open() (e.g. open-sheet event calls open())
    sheet.isResizing = true;
    sheet.open();
    assert.equal(sheet.state, 'expanded');
    assert.equal(sheet.isResizing, false);

    // After trigger cooldown expires, backdrop click must close
    sheet.lastTriggerTime = Date.now() - 200;
    backdrop.addEventListener('click', () => sheet.handleBackdropClick(), { once: true });
    backdrop.dispatchEvent(new dom.window.MouseEvent('click', { bubbles: true }));
    assert.equal(sheet.state, 'collapsed', `Backdrop click failed to close ${id}`);

    // Re-open, start resize, trigger pointercancel, then click outside immediately
    sheet.open();
    sheet.startResize({ type: 'pointerdown', button: 0, pointerId: 1, clientX: 960, clientY: 200 });
    assert.equal(sheet.isResizing, true);
    document.dispatchEvent(new dom.window.Event('pointercancel'));
    assert.equal(sheet.isResizing, false);
    assert.equal(document.body.style.cursor, '');
    sheet.lastTriggerTime = Date.now() - 200;
    sheet.handleOutsideClick({ target: document.getElementById('outside-el') });
    assert.equal(sheet.state, 'collapsed', `Outside click after pointercancel failed for ${id}`);

    // Re-open, start resize, trigger window.blur, then click backdrop
    sheet.open();
    sheet.lastTriggerTime = Date.now() - 200;
    sheet.startResize({ type: 'pointerdown', button: 0, pointerId: 2, clientX: 960, clientY: 200 });
    assert.equal(sheet.isResizing, true);
    window.dispatchEvent(new dom.window.Event('blur'));
    assert.equal(sheet.isResizing, false);
    sheet.handleBackdropClick();
    assert.equal(sheet.state, 'collapsed', `Backdrop click after window.blur failed for ${id}`);

    // Re-open, simulate stale isResizing without pointerdown, click outside (capture resets isResizing)
    sheet.open();
    sheet.lastTriggerTime = Date.now() - 200;
    sheet.isResizing = true;
    const outsideEl = document.getElementById('outside-el');
    outsideEl.addEventListener('click', (ev) => sheet.handleOutsideClick(ev), { once: true });
    outsideEl.dispatchEvent(new dom.window.MouseEvent('click', { bubbles: true }));
    assert.equal(sheet.isResizing, false);
    assert.equal(sheet.state, 'collapsed', `Outside click with stale isResizing failed for ${id}`);

    // Drag-to-collapse emits sheet-closed once
    sheet.open();
    sheet.lastTriggerTime = Date.now() - 200;
    sheet.startResize({ type: 'pointerdown', button: 0, clientX: 960, clientY: 200 });
    sheet.doResize({ clientX: 1600, clientY: 200 });
    assert.equal(sheet.state, 'collapsed');
    sheet.stopResize();

    const openedCount = events.filter((e) => e.type === 'sheet-opened' && e.detail.id === id).length;
    const closedCount = events.filter((e) => e.type === 'sheet-closed' && e.detail.id === id).length;
    assert.equal(openedCount, 5, `Expected 5 sheet-opened events for ${id}, got ${openedCount}`);
    assert.equal(closedCount, 5, `Expected 5 sheet-closed events for ${id}, got ${closedCount}`);

    cleanup();
    window.removeEventListener('sheet-opened', onOpened);
    window.removeEventListener('sheet-closed', onClosed);
}

console.log('SHEET_BACKDROP_AND_STALE_RESIZE_OK');
JS;

    $tmpFile = sys_get_temp_dir() . '/vibe_sheet_backdrop_test_' . uniqid() . '.mjs';
    file_put_contents($tmpFile, $script);
    try {
        $out = shell_exec(escapeshellarg($nodeBin) . ' ' . escapeshellarg($tmpFile) . ' ' . escapeshellarg($sheetPath) . ' 2>&1');
        expect((string) $out)->toContain('SHEET_BACKDROP_AND_STALE_RESIZE_OK');
    } finally {
        @unlink($tmpFile);
    }
});

test('persisted overlay sheet defers open restore so entry animation runs on refresh, and persisted modal waits for VibeModalCore', function () {
    $sheetHtml = Blade::render(
        '<vibe:sheet id="persist-anim-sheet" layout="fixed" :persist="true">Body</vibe:sheet>'
    );
    expect($sheetHtml)
        ->toContain('isOverlayCollapsible')
        ->toContain('if (!isOverlayCollapsible || state === \'collapsed\')');

    $modalHtml = Blade::render(
        '<vibe:modal id="persist-anim-modal" :persist="true">Body</vibe:modal>'
    );
    expect($modalHtml)
        ->toContain("window.addEventListener('vibe-modal-ready', run, { once: true })")
        ->toContain('requestAnimationFrame(openPersisted)');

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

const dom = new JSDOM('<!doctype html><html><body><div id="persist-anim-sheet" class="vibe-sheet vibe-sheet-fixed vibe-sheet-right is-collapsed" style="width:320px"></div><div id="persist-inline" class="vibe-sheet vibe-sheet-relative vibe-sheet-left is-collapsed" style="width:260px"></div></body></html>', { url: 'https://example.test' });
globalThis.window = dom.window;
globalThis.document = dom.window.document;
globalThis.localStorage = dom.window.localStorage;
globalThis.HTMLElement = dom.window.HTMLElement;
globalThis.Element = dom.window.Element;
globalThis.SVGElement = dom.window.SVGElement;
globalThis.NodeList = dom.window.NodeList;
globalThis.Node = dom.window.Node;
globalThis.CustomEvent = dom.window.CustomEvent;
globalThis.getComputedStyle = dom.window.getComputedStyle;
globalThis.requestAnimationFrame = (fn) => setTimeout(fn, 0);

localStorage.setItem('vibe-sheet', JSON.stringify([
    { id: 'persist-anim-sheet', size: 420, status: 'expanded' },
    { id: 'persist-inline', size: 300, status: 'expanded' },
]));

const { vibeSheet } = await import(pathToFileURL(process.argv[2]).href);

// 1. Fixed collapsible overlay sheet starts collapsed, then transitions to expanded so animation fires
const opened = [];
window.addEventListener('sheet-opened', (e) => opened.push(e.detail.id));

const watchedTransitions = [];
const overlaySheet = vibeSheet({
    id: 'persist-anim-sheet',
    layout: 'fixed',
    behavior: 'collapsible',
    persist: true,
    persistKey: 'vibe-sheet',
    state: 'collapsed',
});
overlaySheet.$el = document.getElementById('persist-anim-sheet');
overlaySheet.$nextTick = (cb) => Promise.resolve().then(cb);
let _state = overlaySheet.state;
let stateWatcher = null;
Object.defineProperty(overlaySheet, 'state', {
    get: () => _state,
    set: (next) => {
        const prev = _state;
        _state = next;
        if (stateWatcher && next !== prev) stateWatcher(next, prev);
    },
});
overlaySheet.$watch = (prop, cb) => {
    if (prop === 'state') {
        stateWatcher = (val, old) => {
            watchedTransitions.push([old, val]);
            cb(val, old);
        };
    }
};
overlaySheet.init();
assert.equal(overlaySheet.state, 'collapsed');
assert.equal(overlaySheet.size, 420);

await new Promise((r) => setTimeout(r, 25));
assert.equal(overlaySheet.isInitialized, true);
assert.equal(overlaySheet.state, 'expanded');
assert.deepEqual(watchedTransitions, [['collapsed', 'expanded']]);
assert.equal(opened.includes('persist-anim-sheet'), true);

// 2. Relative inline sidebar restores immediately without overlay pop-in delay
const inlineSheet = vibeSheet({
    id: 'persist-inline',
    layout: 'relative',
    behavior: 'collapsible',
    persist: true,
    persistKey: 'vibe-sheet',
    state: 'collapsed',
});
inlineSheet.$el = document.getElementById('persist-inline');
inlineSheet.$nextTick = () => {};
inlineSheet.$watch = () => {};
inlineSheet.init();
assert.equal(inlineSheet.state, 'expanded');
assert.equal(inlineSheet.size, 300);

console.log('PERSIST_ANIMATION_OK');
JS;

    $tmpFile = sys_get_temp_dir() . '/vibe_sheet_persist_anim_test_' . uniqid() . '.mjs';
    file_put_contents($tmpFile, $script);
    try {
        $out = shell_exec(escapeshellarg($nodeBin) . ' ' . escapeshellarg($tmpFile) . ' ' . escapeshellarg($sheetPath) . ' 2>&1');
        expect((string) $out)->toContain('PERSIST_ANIMATION_OK');
    } finally {
        @unlink($tmpFile);
    }
});

