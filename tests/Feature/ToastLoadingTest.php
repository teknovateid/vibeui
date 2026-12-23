<?php

use Illuminate\Support\Facades\Blade;

test('toast renders loading variant, native progress element, update-toast listener, and persistent silent defaults', function () {
    $html = Blade::render('<vibe:toast />');

    expect($html)
        ->toContain("loading: 'bg-card/95 text-card-foreground border border-primary/30'")
        ->toContain("loading: 'bg-primary/15 text-primary'")
        ->toContain('animate-spin')
        ->toContain('resolveTimeout(type, rawTimeout)')
        ->toContain("type === 'loading' ? false :")
        ->toContain('resolveItemSound(type, rawSound)')
        ->toContain("if (type === 'loading' && rawSound === undefined)")
        ->toContain('x-on:update-toast.window=')
        ->toContain('<progress')
        ->toContain('class="vibe-toast-progress"')
        ->toContain(':value="typeof toast.progress === \'number\' ? toast.progress : null"')
        ->toContain('window.vibeToast = Object.assign(')
        ->toContain('promise:');

    $css = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($css)
        ->toContain('progress.vibe-toast-progress')
        ->toContain('progress.vibe-toast-progress::-webkit-progress-bar')
        ->toContain('progress.vibe-toast-progress::-webkit-progress-value')
        ->toContain('progress.vibe-toast-progress::-moz-progress-bar')
        ->not->toContain('progress.vibe-toast-progress::-webkit-progress-value, progress.vibe-toast-progress::-moz-progress-bar')
        ->toContain('--progress-bar-indeterminate-animation-duration: 10s;')
        ->toContain('.vibe-toast-icon svg.animate-spin');

    $stateJs = file_get_contents(resource_path('js/vibe/state.js'));
    expect($stateJs)
        ->toContain('loading: (msg, titleOrOpts, opts)')
        ->toContain('update: (id, next = {})')
        ->toContain('promise: (promiseOrFn, messages = {}, opts = {})')
        ->toContain('progress(progress, message, extra = {})');
});

test('toast docs render cleanly in both english and indonesian with key parity and loading upload coverage', function () {
    $enLang = require lang_path('en/docs/toast.php');
    $idLang = require lang_path('id/docs/toast.php');
    $enCompLang = require lang_path('en/vibe/toast.php');
    $idCompLang = require lang_path('id/vibe/toast.php');

    $flattenKeys = function (array $array, string $prefix = '') use (&$flattenKeys): array {
        $keys = [];
        foreach ($array as $k => $v) {
            $path = $prefix === '' ? (string) $k : "{$prefix}.{$k}";
            if (is_array($v) && array_is_list($v) === false) {
                $keys = array_merge($keys, $flattenKeys($v, $path));
            } else {
                $keys[] = $path;
            }
        }
        sort($keys);

        return $keys;
    };

    expect($flattenKeys($idLang))->toBe($flattenKeys($enLang));
    expect(array_keys($idCompLang))->toBe(array_keys($enCompLang));

    app()->setLocale('en');
    $enResponse = $this->get(route('docs.toast.index'));
    $enResponse->assertStatus(200);
    expect($enResponse->getContent())
        ->toContain('Loading Toast')
        ->toContain('Loading, Upload Progress')
        ->toContain('$vibe.toast.promise')
        ->not->toContain('docs/toast.');

    app()->setLocale('id');
    $idResponse = $this->get(route('docs.toast.index'));
    $idResponse->assertStatus(200);
    expect($idResponse->getContent())
        ->toContain('Simulasi Upload Berkas (%)')
        ->toContain('Kanan Bawah (Default)')
        ->not->toContain('docs/toast.');

    app()->setLocale('en');
});

test('toast state handle manages loading, live progress ticks, and finish transitions in JS runtime', function () {
    $nodeBin = trim((string) shell_exec('which node 2>/dev/null'));
    if ($nodeBin === '') {
        $this->markTestSkipped('Node.js not available in test environment.');
    }

    $toastBladeHtml = Blade::render('<vibe:toast />');
    preg_match('/x-data="([^"]+)"/s', $toastBladeHtml, $xDataMatch);
    expect($xDataMatch)->not->toBeEmpty();

    $xDataExpr = html_entity_decode($xDataMatch[1], ENT_QUOTES | ENT_HTML5);

    preg_match('/<script\b[^>]*>(.*?)<\/script>/s', $toastBladeHtml, $scriptMatch);
    expect($scriptMatch)->not->toBeEmpty();

    $encodedXData = json_encode($xDataExpr, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    $tmpFile = tempnam(sys_get_temp_dir(), 'vibe_toast_test_') . '.js';
    $harness = <<<'JS'
const listeners = {};
globalThis.window = {
    VibeCore: null,
    addEventListener(type, fn) {
        (listeners[type] = listeners[type] || []).push(fn);
    },
    dispatchEvent(evt) {
        for (const fn of listeners[evt.type] || []) fn(evt);
    },
};
globalThis.document = {
    readyState: 'complete',
    querySelector: () => ({ _x_dataStack: [{}] }),
    getElementById: () => null,
    addEventListener() {},
};
globalThis.CustomEvent = class CustomEvent {
    constructor(type, init = {}) {
        this.type = type;
        this.detail = init.detail;
    }
};
JS . "\n" . $scriptMatch[1] . "\n" . <<<JS
const store = (new Function('return (' + {$encodedXData} + ')'))();
window.addEventListener('toast', (e) => store.add(e.detail));
window.addEventListener('update-toast', (e) => {
    const p = Array.isArray(e.detail) ? e.detail[0] : e.detail;
    if (p && p.id) store.update(p.id, p);
});
window.addEventListener('close-toast', (e) => store.remove(e.detail));

const handle = window.vibeToast.loading('Uploading archive.zip', 'Upload', { progress: 0 });
if (store.toasts.length !== 1) throw new Error('Expected 1 toast after loading');
if (store.toasts[0].timeout !== false) throw new Error('Expected sticky timeout false on loading toast');
if (store.toasts[0].sound !== false) throw new Error('Expected muted sound false on loading toast');
if (store.toasts[0].progress !== 0) throw new Error('Expected progress 0');

handle.progress(140, 'Uploading 100%');
if (store.toasts.length !== 1) throw new Error('Expected in-place update without duplicate toast');
if (store.toasts[0].progress !== 100) throw new Error('Expected progress clamped to 100');

handle.success('Done uploading', 'Uploaded');
if (store.toasts[0].type !== 'success') throw new Error('Expected transition to success');
if (store.toasts[0].progress !== null) throw new Error('Expected progress cleared on success transition');
if (store.toasts[0].timeout !== 2800) throw new Error('Expected timeout restored to 2800 on success');

(async () => {
    const out = await window.vibeToast.promise(
        (h) => Promise.resolve().then(() => { h.progress(50); return 'ok-42'; }),
        {
            loading: { title: 'Sync', message: 'Syncing...' },
            success: (v) => ({ title: 'Done', message: 'Result: ' + v }),
            error: 'Fail',
        }
    );
    if (out !== 'ok-42') throw new Error('Expected promise result forwarded');
    const doneToast = store.toasts.find((t) => t.title === 'Done');
    if (!doneToast || doneToast.message !== 'Result: ok-42') throw new Error('Expected promise success update');
    store.toasts.forEach((t) => store.remove(t.id));
    console.log('TOAST_RUNTIME_OK');
})();
JS;

    try {
        file_put_contents($tmpFile, $harness);
        $out = shell_exec(escapeshellarg($nodeBin) . ' ' . escapeshellarg($tmpFile) . ' 2>&1');
        expect($out)->toContain('TOAST_RUNTIME_OK');
    } finally {
        @unlink($tmpFile);
    }
});

test('blade toast renders custom action buttons, safe href checks, roomy spacing, and action announcement label', function () {
    $html = Blade::render('<vibe:toast />');

    expect($html)
        ->toContain('normalizeActions(raw)')
        ->toContain('runAction(toast, btn, $event)')
        ->toContain('vibe-toast-actions')
        ->toContain('x-text="btn.label"')
        ->toContain('isSafeHref(btn.href)')
        ->toContain('Math.max(5000,')
        ->toContain('actionsLabel:')
        ->toContain('sm:w-100')
        ->toContain('size-9 rounded-xl');

    $css = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($css)
        ->toContain('.vibe-toast-actions')
        ->toContain('.vibe-toast');
});
