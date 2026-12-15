<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

test('modal renders with default fade-up animation, selectable presets, and backdrop pop feedback', function () {
    $html = Blade::render('<vibe:modal id="test-modal">Modal Content</vibe:modal>');
    $noAnimHtml = Blade::render('<vibe:modal id="test-modal-plain" :animation="false">Modal Content</vibe:modal>');
    $shownHtml = Blade::render('<vibe:modal id="test-modal-open" :show="true">Modal Content</vibe:modal>');

    expect($html)
        ->toContain('vibe:show="false"')
        ->toContain('isPopping: false')
        ->toContain('isEntering: false')
        ->toContain('isClosing: false')
        ->toContain('triggerPop()')
        ->toContain('onBackdropClick')
        ->toContain('VibeModalCore')
        ->toContain('@animationend=')
        ->toContain('animate-vibe-dismiss-pop')
        ->toContain('animate-vibe-shake')
        ->toContain('animate-vibe-fade-up')
        ->toContain('animate-vibe-bounce')
        ->toContain("const a = 'fade-up'");

    expect($noAnimHtml)->toContain('const a = false;');

    expect($shownHtml)
        ->toContain('vibe:show="true"')
        ->toContain("\$el.getAttribute('vibe:show') === 'true'");

    $appJs = file_get_contents(resource_path('js/vibe/app.js'));
    expect($appJs)->not->toContain("import './modal'");

    $modalBlade = file_get_contents(resource_path('views/vibe/modal/index.blade.php'));
    expect($modalBlade)
        ->toContain("@pushOnce('head', 'vibe-modal-scripts')")
        ->toContain("@vite(['resources/js/vibe/modal.js'])")
        ->toContain('vibe-modal-ready');

    $vibeCss = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($vibeCss)
        ->toContain('dialog.vibe-modal[open]:where(:not(.is-closing))')
        ->toContain('dialog.vibe-modal:is(:not([open]), .is-closing)::backdrop')
        ->toContain('opacity: 0;');
    $animationCss = file_get_contents(resource_path('css/vibe/animation.css'));
    expect($animationCss)
        ->toContain('@keyframes vibe-dismiss-pop')
        ->toContain('.animate-vibe-dismiss-pop')
        ->toContain('@keyframes vibe-sheet-dismiss-pop')
        ->toContain('.vibe-sheet.animate-vibe-dismiss-pop');
});

test('modal.js handles non-dismissible pop feedback, top-layer exit fallback, and Livewire morph preservation', function () {
    $nvmNode = glob('/home/fahril/.nvm/versions/node/*/bin/node');
    $nodeBin = $nvmNode ? end($nvmNode) : trim((string) shell_exec('command -v node || echo ""'));

    expect($nodeBin)->not->toBe('');

    $modalPath = resource_path('js/vibe/modal.js');
    $script = <<<'JS'
import assert from 'node:assert/strict';
import { pathToFileURL } from 'node:url';

const makeClassList = (initial = []) => {
    const set = new Set(initial);
    return {
        add: (...cls) => cls.forEach((c) => set.add(c)),
        remove: (...cls) => cls.forEach((c) => set.delete(c)),
        contains: (c) => set.has(c),
        toArray: () => Array.from(set),
    };
};

const makeElement = (tag, { id = '', classes = [], attrs = {} } = {}) => {
    const listeners = {};
    const attributes = new Map(Object.entries(attrs));
    const el = {
        nodeType: 1,
        tagName: tag.toUpperCase(),
        id,
        classList: makeClassList(classes),
        dataset: {},
        style: { cssText: '', display: '' },
        offsetWidth: 100,
        isConnected: true,
        returnValue: '',
        _listeners: listeners,
        _rect: { left: 100, right: 500, top: 100, bottom: 400, width: 400, height: 300 },
        getBoundingClientRect() { return this._rect; },
        hasAttribute(name) { return attributes.has(name); },
        getAttribute(name) { return attributes.has(name) ? attributes.get(name) : null; },
        setAttribute(name, val = '') {
            attributes.set(name, String(val));
            if (name === 'open') this.open = true;
        },
        removeAttribute(name) {
            attributes.delete(name);
            if (name === 'open') this.open = false;
        },
        matches(sel) {
            if (sel === ':modal') return Boolean(this._isModal);
            if (sel === 'dialog') return this.tagName === 'DIALOG';
            return false;
        },
        querySelector() { return null; },
        querySelectorAll() { return []; },
        closest() { return null; },
        addEventListener(type, fn) {
            (listeners[type] ||= []).push(fn);
        },
        dispatchEvent(evt) {
            evt.target ??= this;
            for (const fn of (listeners[evt.type] || [])) {
                fn(evt);
            }
        },
    };
    return el;
};

const docListeners = {};
const hooks = {};
let activeDialogs = [];
let openAutoPopovers = [];

globalThis.HTMLDialogElement = { prototype: {} }; // omit closedBy to test fallback too
globalThis.CSS = { supports: () => false }; // exercise Firefox/Safari exit fallback
globalThis.requestAnimationFrame = (fn) => fn();
globalThis.getComputedStyle = () => ({ display: 'none' });

globalThis.document = {
    body: { appendChild: () => {} },
    activeElement: null,
    addEventListener(type, fn, capture) {
        (docListeners[type] ||= []).push({ fn, capture: Boolean(capture) });
    },
    getElementById(id) {
        return activeDialogs.find((d) => d.id === id) || null;
    },
    querySelector(sel) {
        if (sel === '[popover]:not([popover="manual"]):popover-open') return openAutoPopovers[0] || null;
        return null;
    },
    querySelectorAll(sel) {
        if (sel === 'dialog.vibe-modal[open]') return activeDialogs.filter((d) => d.open);
        return [];
    },
    createElement(tag) {
        return makeElement(tag);
    },
};

const dispatchedWindowEvents = [];
globalThis.window = {
    CSS: globalThis.CSS,
    dispatchEvent(evt) {
        dispatchedWindowEvents.push(evt.type);
    },
    Livewire: {
        hook(name, fn) {
            (hooks[name] ||= []).push(fn);
        },
    },
};

const { VibeModalCore } = await import(pathToFileURL(process.argv[2]).href);
assert.equal(dispatchedWindowEvents.includes('vibe-modal-ready'), true);

// 1. Non-dismissible outside click & drag behavior + Escape pop feedback
const lockedDialog = makeElement('dialog', {
    id: 'payment-status-modal',
    classes: ['vibe-modal'],
    attrs: { closedby: 'none' },
});
lockedDialog.open = false;
lockedDialog._isModal = false;
lockedDialog.showModal = function () { this.setAttribute('open', ''); this._isModal = true; };
lockedDialog.close = function () { this.removeAttribute('open'); this._isModal = false; };
activeDialogs.push(lockedDialog);

let popCount = 0;
let dismissCount = 0;
VibeModalCore.openDialog(lockedDialog, {
    dismissible: false,
    autoFocus: false,
    onDismiss: () => { dismissCount++; },
    onBlockedDismiss: () => { popCount++; },
});

// Outside pointerdown + pointerup triggers pop AND directly applies animate-vibe-dismiss-pop on dialog
lockedDialog.dispatchEvent({ type: 'pointerdown', clientX: 20, clientY: 20, target: lockedDialog });
lockedDialog.dispatchEvent({ type: 'pointerup', clientX: 20, clientY: 20, target: lockedDialog });
assert.equal(popCount, 1);
assert.equal(dismissCount, 0);

const directPopState = { isPopping: false };
assert.equal(VibeModalCore.triggerDialogShake, VibeModalCore.triggerDialogPop);
VibeModalCore.triggerDialogPop(lockedDialog, directPopState);
assert.equal(directPopState.isPopping, true);
assert.equal(lockedDialog.classList.contains('animate-vibe-dismiss-pop'), true);
assert.equal(lockedDialog.classList.contains('animate-vibe-shake'), false);

// morph.updating preserves x-data on .vibe-modal-root so Alpine state never splits from teleported dialog,
// and syncs vibe:show only when its server value actually transitions
let closeCalls = 0;
const reactiveState = { open: false, close() { closeCalls++; this.open = false; } };
const fromRoot = makeElement('div', { classes: ['vibe-modal-root'], attrs: { 'x-data': '{ open: false }', 'vibe:show': 'false' } });
fromRoot._x_dataStack = [reactiveState];
const toRoot = makeElement('div', { classes: ['vibe-modal-root'], attrs: { 'x-data': '{ open: true }', 'vibe:show': 'true' } });
hooks['morph.updating'].forEach((fn) => fn({ el: fromRoot, toEl: toRoot }));
assert.equal(toRoot.getAttribute('x-data'), '{ open: false }');
assert.equal(reactiveState.open, true);

// Unchanged vibe:show="true" -> "true" must not force open when user already closed client-side
reactiveState.open = false;
fromRoot.setAttribute('vibe:show', 'true');
hooks['morph.updating'].forEach((fn) => fn({ el: fromRoot, toEl: toRoot }));
assert.equal(reactiveState.open, false);

// Transitioning vibe:show="true" -> "false" closes via close()
toRoot.setAttribute('vibe:show', 'false');
hooks['morph.updating'].forEach((fn) => fn({ el: fromRoot, toEl: toRoot }));
assert.equal(closeCalls, 1);
assert.equal(reactiveState.open, false);

// Drag starting inside and releasing outside does NOT pop
lockedDialog.dispatchEvent({ type: 'pointerdown', clientX: 200, clientY: 200, target: lockedDialog });
lockedDialog.dispatchEvent({ type: 'pointerup', clientX: 20, clientY: 20, target: lockedDialog });
assert.equal(popCount, 1);

// Click on child element even outside dialog box does NOT pop
const childEl = makeElement('div');
lockedDialog.dispatchEvent({ type: 'pointerdown', clientX: 20, clientY: 450, target: childEl });
lockedDialog.dispatchEvent({ type: 'pointerup', clientX: 20, clientY: 450, target: childEl });
assert.equal(popCount, 1);

// Escape keydown on closedby="none" triggers pop unless an auto popover is open
for (const { fn } of (docListeners.keydown || [])) {
    fn({ key: 'Escape', defaultPrevented: false });
}
assert.equal(popCount, 2);
openAutoPopovers = [makeElement('div')];
for (const { fn } of (docListeners.keydown || [])) {
    fn({ key: 'Escape', defaultPrevented: false });
}
assert.equal(popCount, 2);
openAutoPopovers = [];

// 2. Dismissible light-dismiss fallback when closedBy is missing
const openDialog2 = makeElement('dialog', {
    id: 'light-modal',
    classes: ['vibe-modal'],
    attrs: { closedby: 'any' },
});
openDialog2.showModal = function () { this.setAttribute('open', ''); this._isModal = true; };
openDialog2.close = function () { this.removeAttribute('open'); this._isModal = false; };
let lightClosed = 0;
VibeModalCore.openDialog(openDialog2, {
    dismissible: true,
    autoFocus: false,
    onDismiss: () => { lightClosed++; openDialog2.close(); },
});
openDialog2.dispatchEvent({ type: 'pointerdown', clientX: 10, clientY: 10, target: openDialog2 });
openDialog2.dispatchEvent({ type: 'pointerup', clientX: 10, clientY: 10, target: openDialog2 });
assert.equal(lightClosed, 1);

// 3. Top-layer exit fallback (.is-closing + finite animations only + abort on reopen)
let finishExit;
const exitDialog = makeElement('dialog', { id: 'exit-modal', classes: ['vibe-modal'] });
exitDialog.open = true;
exitDialog._isModal = true;
exitDialog.close = function () { this.removeAttribute('open'); this._isModal = false; };
exitDialog.getAnimations = () => [
    { effect: { getComputedTiming: () => ({ iterations: Infinity }) }, finished: new Promise(() => {}) },
    { effect: { getComputedTiming: () => ({ iterations: 1 }) }, finished: new Promise((r) => { finishExit = r; }) },
];
const closingPromise = VibeModalCore.closeDialog(exitDialog);
assert.equal(exitDialog.classList.contains('is-closing'), true);
assert.equal(exitDialog.open, true);
finishExit();
await closingPromise;
assert.equal(exitDialog.classList.contains('is-closing'), false);
assert.equal(exitDialog.open, false);

// 4. Livewire morph guard preserves open modal across morphs & respects server close-modal
const modalRoot = {
    _x_dataStack: [{ modalId: 'payment-status-modal', open: true, isClosing: false }],
    querySelectorAll() { return []; },
    querySelector() { return null; },
};
lockedDialog._x_teleportBack = { closest: (sel) => (sel === '.vibe-modal-root' ? modalRoot : null) };

// morph.updating preserves open and animate-vibe-dismiss-pop attributes on server toEl
const serverToEl = makeElement('dialog', { id: 'payment-status-modal', classes: ['vibe-modal'] });
assert.equal(serverToEl.hasAttribute('open'), false);
hooks['morph.updating'].forEach((fn) => fn({ el: lockedDialog, toEl: serverToEl }));
assert.equal(serverToEl.hasAttribute('open'), true);
assert.equal(serverToEl.classList.contains('animate-vibe-dismiss-pop'), true);

// Spurious close event during morph is stopped in capture phase
let childCloseSeen = false;
const closeEvt = {
    type: 'close',
    target: lockedDialog,
    stopImmediatePropagation() { this._stopped = true; },
};
for (const { fn, capture } of (docListeners.close || [])) {
    if (capture) fn(closeEvt);
}
if (!closeEvt._stopped) childCloseSeen = true;
assert.equal(childCloseSeen, false);

// commit respond + succeed restores top-layer modal if morph dropped :modal state
let onRespond;
let onSucceed;
hooks.commit.forEach((fn) => fn({
    component: { el: { querySelectorAll: (sel) => (sel === '.vibe-modal-root' ? [modalRoot] : []) } },
    respond: (cb) => { onRespond = cb; },
    succeed: (cb) => { onSucceed = cb; },
    fail: () => {},
}));
onRespond();
lockedDialog._isModal = false; // simulate browser dropping top-layer during DOM reparent
onSucceed({ effects: { dispatches: [] } });
assert.equal(lockedDialog.open, true);
assert.equal(lockedDialog._isModal, true);

// commit with server close-modal dispatch does NOT re-open
let onRespond2;
let onSucceed2;
hooks.commit.forEach((fn) => fn({
    component: { el: { querySelectorAll: (sel) => (sel === '.vibe-modal-root' ? [modalRoot] : []) } },
    respond: (cb) => { onRespond2 = cb; },
    succeed: (cb) => { onSucceed2 = cb; },
    fail: () => {},
}));
onRespond2();
modalRoot._x_dataStack[0].open = false;
lockedDialog.close();
onSucceed2({ effects: { dispatches: [{ name: 'close-modal', params: ['payment-status-modal'] }] } });
assert.equal(lockedDialog.open, false);

console.log('MODAL_RUNTIME_OK');
JS;

    $tmpFile = sys_get_temp_dir() . '/vibe_modal_runtime_test_' . uniqid() . '.mjs';
    file_put_contents($tmpFile, $script);
    try {
        $out = shell_exec(escapeshellarg($nodeBin) . ' ' . escapeshellarg($tmpFile) . ' ' . escapeshellarg($modalPath) . ' 2>&1');
        expect((string) $out)->toContain('MODAL_RUNTIME_OK');
    } finally {
        @unlink($tmpFile);
    }
});

test('toast renders with fade-up transition, animation support, and default false', function () {
    $html = Blade::render('<vibe:toast />');

    expect($html)
        ->toContain('globalAnimation: false')
        ->toContain('getAnimationClass(toast)')
        ->toContain('opacity-0 translate-y-2')
        ->not->toContain('scale-95');
});

test('blade dropdown, select, date-time, and context menus use fade-up transitions without scale-95 pop', function () {
    $selectHtml = Blade::render('<vibe:select name="role"><vibe:select.option value="admin">Admin</vibe:select.option></vibe:select>');
    $dropdownHtml = Blade::render('<vibe:dropdown><vibe:dropdown.items><vibe:dropdown.item>One</vibe:dropdown.item></vibe:dropdown.items></vibe:dropdown>');
    $dateTimeHtml = Blade::render('<vibe:date-time name="due_at" />');

    foreach ([$selectHtml, $dropdownHtml, $dateTimeHtml] as $markup) {
        expect($markup)
            ->toContain('translate-y-2')
            ->not->toContain('scale-95')
            ->not->toContain('scale-98');
    }
});

test('card alert renders with animation classes when specified', function () {
    $default = Blade::render('<vibe:card.alert title="Info" />');
    expect($default)->not->toContain('animate-vibe-');

    $shake = Blade::render('<vibe:card.alert title="Error" animation="shake" />');
    expect($shake)->toContain('animate-vibe-shake');

    $pop = Blade::render('<vibe:card.alert title="Success" animation="pop" />');
    expect($pop)->toContain('animate-vibe-pop');

    $autoDestructive = Blade::render('<vibe:card.alert variant="destructive" animation="auto" />');
    expect($autoDestructive)->toContain('animate-vibe-shake');
});

test('badge renders with animation and pulse when specified', function () {
    $default = Blade::render('<vibe:badge>Normal</vibe:badge>');
    expect($default)->not->toContain('animate-vibe-pulse');

    $pulse = Blade::render('<vibe:badge pulse>Live</vibe:badge>');
    expect($pulse)->toContain('animate-vibe-pulse');

    $animated = Blade::render('<vibe:badge animation="pop">New</vibe:badge>');
    expect($animated)->toContain('animate-vibe-pop');
});

test('input renders with shake animation when requested or on error', function () {
    $default = Blade::render('<vibe:input name="username" />');
    expect($default)->not->toContain('animate-vibe-shake');

    $shake = Blade::render('<vibe:input name="password" animation="shake" />');
    expect($shake)->toContain('animate-vibe-shake');

    $autoWithError = Blade::render('<vibe:input name="email" error="Format salah" :animation="true" />');
    expect($autoWithError)->toContain('animate-vibe-shake');
});

test('button renders with pulse and animation when specified', function () {
    $default = Blade::render('<vibe:button>Click me</vibe:button>');
    expect($default)->not->toContain('animate-vibe-pulse');

    $pulse = Blade::render('<vibe:button pulse>Hot Deal</vibe:button>');
    expect($pulse)->toContain('animate-vibe-pulse');

    $shake = Blade::render('<vibe:button animation="shake">Failed</vibe:button>');
    expect($shake)->toContain('animate-vibe-shake');
});

test('sheet renders default slide animation, selectable presets, opt-out, and non-dismissible pop bindings', function () {
    $defaultHtml = Blade::render('<vibe:sheet id="anim-default-sheet">Content</vibe:sheet>');
    $disabledHtml = Blade::render('<vibe:sheet id="anim-disabled-sheet" :animation="false">Content</vibe:sheet>');
    $popHtml = Blade::render('<vibe:sheet id="anim-pop-sheet" position="left" animation="pop" :dismissible="false">Content</vibe:sheet>');
    $relativeSlideHtml = Blade::render('<vibe:sheet id="anim-rel-sheet" layout="relative" position="bottom" animation="slide">Content</vibe:sheet>');

    expect($defaultHtml)
        ->toContain('sheet-transition-gpu')
        ->toContain('animate-vibe-slide-right')
        ->toContain('triggerPop()')
        ->toContain('animate-vibe-dismiss-pop')
        ->toContain('handleEscape()')
        ->toContain('handleAnimationEnd($event)')
        ->toContain('sheet-right')
        ->toContain('\u0022animation\u0022:\u0022slide\u0022');

    expect($disabledHtml)
        ->toContain('\u0022animation\u0022:false');

    expect($popHtml)
        ->toContain('sheet-left')
        ->toContain('\u0022animation\u0022:\u0022pop\u0022')
        ->toContain('\u0022closeOnOutsideClick\u0022:false');

    expect($relativeSlideHtml)
        ->toContain('sheet-bottom')
        ->toContain('\u0022animation\u0022:\u0022slide\u0022');

    $animationCss = file_get_contents(resource_path('css/vibe/animation.css'));
    expect($animationCss)
        ->toContain('@keyframes vibe-slide-right')
        ->toContain('@keyframes vibe-slide-left')
        ->toContain('@keyframes vibe-slide-top')
        ->toContain('@keyframes vibe-slide-bottom')
        ->toContain('.animate-vibe-slide-right')
        ->toContain('@media (prefers-reduced-motion: no-preference)');
});

test('sheet.js supports selectable animations, directional slide classes, and locked pop feedback', function () {
    $nvmNode = glob('/home/fahril/.nvm/versions/node/*/bin/node');
    $nodeBin = $nvmNode ? end($nvmNode) : trim((string) shell_exec('command -v node || echo ""'));

    expect($nodeBin)->not->toBe('');

    $sheetPath = resource_path('js/vibe/sheet.js');
    $script = <<<'JS'
import assert from 'node:assert/strict';
import { pathToFileURL } from 'node:url';

const makeClassList = (initial = []) => {
    const set = new Set(initial);
    return {
        add: (...cls) => cls.forEach((c) => set.add(c)),
        remove: (...cls) => cls.forEach((c) => set.delete(c)),
        contains: (c) => set.has(c),
    };
};

const sheetEl = {
    id: 'demo-sheet',
    classList: makeClassList(['sheet']),
    offsetWidth: 340,
    querySelector: () => null,
};

globalThis.requestAnimationFrame = (fn) => fn();
globalThis.document = {
    body: { classList: makeClassList() },
    getElementById: (id) => (id === 'demo-sheet' ? sheetEl : null),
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

const createInstance = (cfg) => {
    const watchers = [];
    const inst = vibeSheet(cfg);
    inst.$el = sheetEl;
    inst.$nextTick = (cb) => cb();
    inst.$watch = (prop, cb) => watchers.push({ prop, cb });
    inst.init();
    inst._setState = (next) => {
        const prev = inst.state;
        inst.state = next;
        watchers.filter((w) => w.prop === 'state').forEach((w) => w.cb(next, prev));
    };
    return inst;
};

// Slide animation uses position-aware class & clears on animationend
const slideSheet = createInstance({ id: 'demo-sheet', position: 'left', layout: 'fixed', animation: 'slide', state: 'collapsed' });
assert.equal(slideSheet.normalizedAnimation, 'slide');
assert.equal(slideSheet.usesOverlayEntryKeyframe, true);
slideSheet._setState('expanded');
assert.equal(slideSheet.isEntering, true);
assert.equal(slideSheet.activeAnimationClass, 'animate-vibe-slide-left');
assert.equal(slideSheet.isExpanding, false);
slideSheet.handleAnimationEnd({ target: sheetEl, animationName: 'vibe-slide-left' });
assert.equal(slideSheet.isEntering, false);
assert.equal(slideSheet.activeAnimationClass, '');

// Bounce maps to animate-vibe-bounce, wobble maps to wobble, pulse stays active while open
const bounceSheet = createInstance({ id: 'demo-sheet', position: 'right', layout: 'fixed', animation: 'bounce', state: 'collapsed' });
bounceSheet._setState('expanded');
assert.equal(bounceSheet.activeAnimationClass, 'animate-vibe-bounce');

const wobbleSheet = createInstance({ id: 'demo-sheet', position: 'top', layout: 'fixed', animation: 'wobble', state: 'collapsed' });
wobbleSheet._setState('expanded');
assert.equal(wobbleSheet.activeAnimationClass, 'animate-vibe-wobble');

const pulseSheet = createInstance({ id: 'demo-sheet', position: 'right', layout: 'fixed', animation: 'pulse', state: 'collapsed' });
assert.equal(pulseSheet.usesOverlayEntryKeyframe, false);
pulseSheet._setState('expanded');
assert.equal(pulseSheet.activeAnimationClass, 'animate-vibe-pulse');
pulseSheet._setState('collapsed');
assert.equal(pulseSheet.activeAnimationClass, '');

// Non-dismissible overlay sheet pops on outside click and Escape without closing
const lockedSheet = createInstance({ id: 'demo-sheet', position: 'right', layout: 'fixed', closeOnOutsideClick: false, state: 'expanded' });
lockedSheet.lastTriggerTime = 0;
lockedSheet.handleOutsideClick({ target: { closest: () => null } });
assert.equal(lockedSheet.state, 'expanded');
assert.equal(lockedSheet.isPopping, true);
assert.equal(sheetEl.classList.contains('animate-vibe-dismiss-pop'), true);
assert.equal(sheetEl.classList.contains('animate-vibe-shake'), false);
lockedSheet.handleAnimationEnd({ target: sheetEl, animationName: 'vibe-dismiss-pop' });
assert.equal(lockedSheet.isPopping, true); // keeps pop active until its timer finishes
lockedSheet.handleAnimationEnd({ target: sheetEl, animationName: 'vibe-sheet-dismiss-pop' });
assert.equal(lockedSheet.isPopping, true);

lockedSheet.isPopping = false;
sheetEl.classList.remove('animate-vibe-dismiss-pop');
lockedSheet.handleEscape();
assert.equal(lockedSheet.state, 'expanded');
assert.equal(lockedSheet.isPopping, true);
assert.equal(sheetEl.classList.contains('animate-vibe-dismiss-pop'), true);

console.log('SHEET_ANIMATION_OK');
JS;

    $tmpFile = sys_get_temp_dir() . '/vibe_sheet_anim_test_' . uniqid() . '.mjs';
    file_put_contents($tmpFile, $script);
    try {
        $out = shell_exec(escapeshellarg($nodeBin) . ' ' . escapeshellarg($tmpFile) . ' ' . escapeshellarg($sheetPath) . ' 2>&1');
        expect((string) $out)->toContain('SHEET_ANIMATION_OK');
    } finally {
        @unlink($tmpFile);
    }
});

test('animated vibe buttons replay keyframe classes on click while respecting disabled and reduced motion states', function () {
    $animCss = file_get_contents(resource_path('css/vibe/animation.css'));
    expect($animCss)
        ->toContain('@keyframes vibe-button-pop')
        ->toContain('.vibe-button:is(.animate-vibe-pop, .animate-vibe-bounce)');

    $nodeBin = trim((string) shell_exec('command -v node 2>/dev/null'));
    if ($nodeBin === '') {
        $this->markTestSkipped('Node binary is not available for JS execution verification.');
    }

    $corePath = realpath(resource_path('js/vibe/core.js'));
    expect($corePath)->not->toBeFalse();

    $script = <<<'JS'
import assert from 'node:assert/strict';

const listeners = {};
let reducedMotion = false;
globalThis.window = {
    matchMedia: () => ({ matches: reducedMotion }),
    addEventListener: () => {},
};
globalThis.document = {
    readyState: 'complete',
    querySelectorAll: () => [],
    addEventListener: (evt, cb) => {
        (listeners[evt] ||= []).push(cb);
    },
};

const makeButton = (initialClasses, extra = {}) => {
    const ops = [];
    const classes = new Set(initialClasses);
    let widthReads = 0;
    return {
        ...extra,
        ops,
        get widthReads() { return widthReads; },
        get offsetWidth() { widthReads += 1; ops.push('reflow'); return 120; },
        getAttribute: () => extra['aria-disabled'] ?? null,
        classList: {
            contains: (c) => classes.has(c),
            remove: (...items) => { items.forEach((c) => classes.delete(c)); ops.push('remove:' + items.join(',')); },
            add: (...items) => { items.forEach((c) => classes.add(c)); ops.push('add:' + items.join(',')); },
        },
        closest: (sel) => sel === '.vibe-button' && classes.has('vibe-button') ? null : null,
    };
};

const core = await import(process.argv[2]);
assert.equal(typeof core.replayButtonAnimation, 'function');

// 1. Clicking an animated shake button removes -> flushes layout -> re-adds the animation class
const shakeBtn = makeButton(['vibe-button', 'animate-vibe-shake']);
shakeBtn.closest = (sel) => (sel === '.vibe-button' ? shakeBtn : null);
(listeners.click || []).forEach((cb) => cb({ target: shakeBtn }));
assert.deepEqual(shakeBtn.ops, ['remove:animate-vibe-shake', 'reflow', 'add:animate-vibe-shake']);
assert.equal(shakeBtn.classList.contains('animate-vibe-shake'), true);

// 2. Disabled or reduced-motion buttons do not replay animations
const disabledBtn = makeButton(['vibe-button', 'animate-vibe-wobble'], { disabled: true });
disabledBtn.closest = (sel) => (sel === '.vibe-button' ? disabledBtn : null);
(listeners.click || []).forEach((cb) => cb({ target: disabledBtn }));
assert.deepEqual(disabledBtn.ops, []);

reducedMotion = true;
const popBtn = makeButton(['vibe-button', 'animate-vibe-pop']);
popBtn.closest = (sel) => (sel === '.vibe-button' ? popBtn : null);
(listeners.click || []).forEach((cb) => cb({ target: popBtn }));
assert.deepEqual(popBtn.ops, []);

console.log('BUTTON_ANIMATION_REPLAY_OK');
JS;

    $tmpFile = sys_get_temp_dir() . '/vibe_button_anim_test_' . uniqid() . '.mjs';
    file_put_contents($tmpFile, $script);
    try {
        $out = shell_exec(escapeshellarg($nodeBin) . ' ' . escapeshellarg($tmpFile) . ' ' . escapeshellarg($corePath) . ' 2>&1');
        expect((string) $out)->toContain('BUTTON_ANIMATION_REPLAY_OK');
    } finally {
        @unlink($tmpFile);
    }
});
