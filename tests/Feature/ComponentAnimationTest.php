<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

test('modal renders with animation support and backdrop shake', function () {
    $html = Blade::render('<vibe:modal id="test-modal">Modal Content</vibe:modal>');
    $shownHtml = Blade::render('<vibe:modal id="test-modal-open" :show="true">Modal Content</vibe:modal>');

    expect($html)
        ->toContain('vibe:show="false"')
        ->toContain('isShaking: false')
        ->toContain('isEntering: false')
        ->toContain('isClosing: false')
        ->toContain('triggerShake()')
        ->toContain('onBackdropClick')
        ->toContain('VibeModalCore')
        ->toContain('@animationend=')
        ->toContain('animate-vibe-shake');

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
        ->toContain('dialog.modal-dialog[open]:where(:not(.is-closing))')
        ->toContain('dialog.modal-dialog:is(:not([open]), .is-closing)::backdrop')
        ->toContain('backdrop-filter: blur(0px);');
});

test('modal.js handles non-dismissible shake, top-layer exit fallback, and Livewire morph preservation', function () {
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
        if (sel === 'dialog.modal-dialog[open]') return activeDialogs.filter((d) => d.open);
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

// 1. Non-dismissible outside click & drag behavior + Escape shake
const lockedDialog = makeElement('dialog', {
    id: 'payment-status-modal',
    classes: ['modal-dialog'],
    attrs: { closedby: 'none' },
});
lockedDialog.open = false;
lockedDialog._isModal = false;
lockedDialog.showModal = function () { this.setAttribute('open', ''); this._isModal = true; };
lockedDialog.close = function () { this.removeAttribute('open'); this._isModal = false; };
activeDialogs.push(lockedDialog);

let shakeCount = 0;
let dismissCount = 0;
VibeModalCore.openDialog(lockedDialog, {
    dismissible: false,
    autoFocus: false,
    onDismiss: () => { dismissCount++; },
    onBlockedDismiss: () => { shakeCount++; },
});

// Outside pointerdown + pointerup triggers shake AND directly applies animate-vibe-shake on dialog
lockedDialog.dispatchEvent({ type: 'pointerdown', clientX: 20, clientY: 20, target: lockedDialog });
lockedDialog.dispatchEvent({ type: 'pointerup', clientX: 20, clientY: 20, target: lockedDialog });
assert.equal(shakeCount, 1);
assert.equal(dismissCount, 0);

const directShakeState = { isShaking: false };
VibeModalCore.triggerDialogShake(lockedDialog, directShakeState);
assert.equal(directShakeState.isShaking, true);
assert.equal(lockedDialog.classList.contains('animate-vibe-shake'), true);

// morph.updating preserves x-data on .modal-root so Alpine state never splits from teleported dialog,
// and syncs vibe:show only when its server value actually transitions
let closeCalls = 0;
const reactiveState = { open: false, close() { closeCalls++; this.open = false; } };
const fromRoot = makeElement('div', { classes: ['modal-root'], attrs: { 'x-data': '{ open: false }', 'vibe:show': 'false' } });
fromRoot._x_dataStack = [reactiveState];
const toRoot = makeElement('div', { classes: ['modal-root'], attrs: { 'x-data': '{ open: true }', 'vibe:show': 'true' } });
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

// Drag starting inside and releasing outside does NOT shake
lockedDialog.dispatchEvent({ type: 'pointerdown', clientX: 200, clientY: 200, target: lockedDialog });
lockedDialog.dispatchEvent({ type: 'pointerup', clientX: 20, clientY: 20, target: lockedDialog });
assert.equal(shakeCount, 1);

// Click on child element even outside dialog box does NOT shake
const childEl = makeElement('div');
lockedDialog.dispatchEvent({ type: 'pointerdown', clientX: 20, clientY: 450, target: childEl });
lockedDialog.dispatchEvent({ type: 'pointerup', clientX: 20, clientY: 450, target: childEl });
assert.equal(shakeCount, 1);

// Escape keydown on closedby="none" triggers shake unless an auto popover is open
for (const { fn } of (docListeners.keydown || [])) {
    fn({ key: 'Escape', defaultPrevented: false });
}
assert.equal(shakeCount, 2);
openAutoPopovers = [makeElement('div')];
for (const { fn } of (docListeners.keydown || [])) {
    fn({ key: 'Escape', defaultPrevented: false });
}
assert.equal(shakeCount, 2);
openAutoPopovers = [];

// 2. Dismissible light-dismiss fallback when closedBy is missing
const openDialog2 = makeElement('dialog', {
    id: 'light-modal',
    classes: ['modal-dialog'],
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
const exitDialog = makeElement('dialog', { id: 'exit-modal', classes: ['modal-dialog'] });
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
lockedDialog._x_teleportBack = { closest: (sel) => (sel === '.modal-root' ? modalRoot : null) };

// morph.updating preserves open attribute on server toEl
const serverToEl = makeElement('dialog', { id: 'payment-status-modal', classes: ['modal-dialog'] });
assert.equal(serverToEl.hasAttribute('open'), false);
hooks['morph.updating'].forEach((fn) => fn({ el: lockedDialog, toEl: serverToEl }));
assert.equal(serverToEl.hasAttribute('open'), true);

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
    component: { el: { querySelectorAll: (sel) => (sel === '.modal-root' ? [modalRoot] : []) } },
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
    component: { el: { querySelectorAll: (sel) => (sel === '.modal-root' ? [modalRoot] : []) } },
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

test('toast renders with animation support and default false', function () {
    $html = Blade::render('<vibe:toast />');

    expect($html)
        ->toContain('globalAnimation: false')
        ->toContain('getAnimationClass(toast)');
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
