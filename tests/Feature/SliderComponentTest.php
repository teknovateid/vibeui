<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Teknovate\VibeUi\Commands\InstallCommand;
use Teknovate\VibeUi\Mcp\Registry\VibeMetadataRegistry;
use Teknovate\VibeUi\Support\AssetPublisher;

test('slider renders accessible carousel markup, responsive multi-column css vars, and opt-in keyboard prop', function () {
    $defaultHtml = Blade::render(<<<'BLADE'
        <vibe:slider cols="1 sm:2 lg:3" gap="lg" peek="sm" step="page" label="Featured Products">
            <vibe:slider.item src="/images/one.jpg" title="One" />
            <vibe:slider.item src="/images/two.jpg" title="Two" />
            <vibe:slider.item src="/images/three.jpg" title="Three" />
            <vibe:slider.item src="/images/four.jpg" title="Four" />
        </vibe:slider>
    BLADE);

    expect($defaultHtml)
        ->toContain('vibe-slider')
        ->toContain('vibe-slider-track')
        ->toContain('vibe-slider-item')
        ->toContain('vibe-slider-prev')
        ->toContain('vibe-slider-next')
        ->toContain('vibe-slider-indicators')
        ->toContain('role="region"')
        ->toContain('aria-roledescription="carousel"')
        ->toContain('aria-label="Featured Products"')
        ->toContain('aria-roledescription="slide"')
        ->toContain('role="status"')
        ->toContain('aria-live="polite"')
        ->toContain('--vibe-slider-cols: 1')
        ->toContain('--vibe-slider-cols-sm: 2')
        ->toContain('--vibe-slider-cols-lg: 3')
        ->toContain('--vibe-slider-gap: 1.5rem')
        ->toContain('--vibe-slider-peek: calc(1.5rem + 1.75rem)')
        ->toContain('keyboard: false')
        ->not->toContain('<figcaption')
        ->not->toContain('vibe:slider:keyboard="true"');

    $keyboardHtml = Blade::render(<<<'BLADE'
        <vibe:slider keyboard :cols="['default' => 1, 'md' => 2, 'xl' => 4]">
            <vibe:slider.item>Slide A</vibe:slider.item>
            <vibe:slider.item>Slide B</vibe:slider.item>
        </vibe:slider>
    BLADE);

    expect($keyboardHtml)
        ->toContain('vibe:slider:keyboard="true"')
        ->toContain('keyboard: true')
        ->toContain('--vibe-slider-cols-md: 2')
        ->toContain('--vibe-slider-cols-xl: 4');
});

test('slider supports text cards, custom slots, subcomponents, and all indicator modes without data-* or pill attributes', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:slider :controls="false" keyboard fullscreen loop orientation="vertical">
            <x-slot:header>
                <div class="flex justify-between">
                    <vibe:slider.prev variant="outline" size="sm">Back</vibe:slider.prev>
                    <vibe:slider.next variant="primary" size="sm">Forward</vibe:slider.next>
                    <vibe:slider.fullscreen />
                </div>
            </x-slot:header>

            <vibe:slider.item label="Card 1">
                <vibe:slider.caption badge="New" title="Text Slide" description="Custom body" align="center" :scrim="false">
                    <x-slot:actions>
                        <vibe:button size="xs">Action</vibe:button>
                    </x-slot:actions>
                </vibe:slider.caption>
            </vibe:slider.item>

            <vibe:slider.item src="/img/photo.jpg" title="Image Slide" />

            <x-slot:indicators>
                <vibe:slider.indicators type="thumbnails" />
            </x-slot:indicators>
        </vibe:slider>
    BLADE);

    expect($html)
        ->toContain('vibe-slider-vertical')
        ->toContain('vibe-slider-loop')
        ->toContain('vibe-slider-caption')
        ->toContain('vibe-slider-fullscreen-btn')
        ->toContain('vibe:slider:indicators="thumbnails"')
        ->toContain('vibe:slider:lightbox-type="slide"')
        ->toContain('vibe:slider:lightbox-type="image"')
        ->toContain('Back')
        ->toContain('Forward')
        ->toContain('vibe:slider:fullscreen="true"')
        ->not->toContain('<figcaption');

    expect(substr_count($html, 'vibe-slider-fullscreen-btn'))->toBe(1);

    expect(Blade::render('<vibe:slider.caption title="Standalone Card" description="Normal flow" />'))
        ->toContain('vibe-slider-caption')
        ->not->toContain('absolute inset-x-0');

    expect(Blade::render(<<<'BLADE'
        <vibe:slider :controls="false" :indicators="false">
            <vibe:slider.item title="Text only" description="Card flow" />
        </vibe:slider>
    BLADE))
        ->toContain('bg-card')
        ->toContain('vibe-slider-caption')
        ->not->toContain('absolute inset-x-0');

    expect(Blade::render(<<<'BLADE'
        <vibe:slider zoom>
            <vibe:slider.item src="/img/zoomed.jpg" title="Zoomed" description="Zoom caption" />
        </vibe:slider>
    BLADE))
        ->toContain('vibe:image:caption="Zoomed — Zoom caption"')
        ->not->toContain('<figcaption');

    expect(File::get(resource_path('views/vibe/slider/index.blade.php')))
        ->toContain('resources/js/vibe/slider.js')
        ->toContain('resources/js/vibe/image-lightbox.js');

    foreach (['index.blade.php', 'item.blade.php', 'caption.blade.php', 'prev.blade.php', 'next.blade.php', 'indicators.blade.php', 'fullscreen.blade.php'] as $file) {
        $source = File::get(resource_path("views/vibe/slider/{$file}"));
        expect($source)
            ->not->toContain('data-')
            ->not->toContain('<x-vibe::');
    }
});

test('slider supports indicator variants, items shorthand, and pushes vibe:image.lightbox when fullscreen is active', function () {
    foreach (['dots', 'pills', 'bars', 'numbers', 'fraction', 'progress', 'thumbnails'] as $type) {
        $rendered = Blade::render(<<<BLADE
            <vibe:slider indicators="{$type}" :items="[
                ['src' => '/a.jpg', 'title' => 'Alpha'],
                ['src' => '/b.jpg', 'title' => 'Beta'],
            ]" />
        BLADE);

        expect($rendered)->toContain("vibe:slider:indicators=\"{$type}\"");
    }

    $fullscreenView = Blade::render(<<<'BLADE'
        <div>
            <vibe:slider fullscreen>
                <vibe:slider.item src="/hero.jpg" title="Hero" />
            </vibe:slider>
            @stack('body')
        </div>
    BLADE);

    expect($fullscreenView)
        ->toContain('vibe-image-lightbox')
        ->toContain('<dialog')
        ->toContain('closedby="any"');
});

test('slider.js and image-lightbox.js handle multi-column stepping, keyboard guards, loop fallback, and unified fullscreen sync', function () {
    $nvmNode = glob('/home/fahril/.nvm/versions/node/*/bin/node');
    $nodeBin = $nvmNode ? end($nvmNode) : trim((string) shell_exec('command -v node || echo ""'));

    expect($nodeBin)->not->toBe('');

    $sliderPath = resource_path('js/vibe/slider.js');
    $lightboxPath = resource_path('js/vibe/image-lightbox.js');

    $script = <<<'JS'
import assert from 'node:assert/strict';
import { pathToFileURL } from 'node:url';

const makeClassList = (initial = []) => {
    const set = new Set(initial);
    return {
        add: (...cls) => cls.forEach((c) => set.add(c)),
        remove: (...cls) => cls.forEach((c) => set.delete(c)),
        toggle: (c, force) => (force === undefined ? (set.has(c) ? set.delete(c) : set.add(c)) : (force ? set.add(c) : set.delete(c))),
        contains: (c) => set.has(c),
        [Symbol.iterator]: () => set.values(),
    };
};

const makeEl = (tag = 'DIV', { attrs = {}, classes = [], rect = { left: 0, right: 300, top: 0, bottom: 200, width: 300, height: 200 }, textContent = '' } = {}) => {
    const attributes = new Map(Object.entries(attrs));
    const el = {
        nodeType: 1,
        tagName: tag.toUpperCase(),
        classList: makeClassList(classes),
        style: {
            _props: new Map(),
            setProperty(k, v) { this._props.set(k, String(v)); },
            getPropertyValue(k) { return this._props.get(k) || ''; },
            display: '',
        },
        children: [],
        _children: [],
        _listeners: {},
        textContent,
        offsetWidth: rect.width,
        clientWidth: rect.width,
        clientHeight: rect.height,
        scrollWidth: rect.width * 3,
        scrollHeight: rect.height,
        scrollLeft: 0,
        scrollTop: 0,
        loading: 'lazy',
        getBoundingClientRect() { return rect; },
        hasAttribute(k) { return attributes.has(k); },
        getAttribute(k) { return attributes.has(k) ? attributes.get(k) : null; },
        setAttribute(k, v) { attributes.set(k, String(v)); },
        removeAttribute(k) { attributes.delete(k); },
        addEventListener(type, fn) { (this._listeners[type] ||= []).push(fn); },
        querySelector() { return null; },
        querySelectorAll() { return []; },
        closest(sel) {
            if (sel === '.vibe-slider') return this._sliderRoot || null;
            return null;
        },
        scrollTo(opts) {
            if (typeof opts?.left === 'number') this.scrollLeft = opts.left;
            if (typeof opts?.top === 'number') this.scrollTop = opts.top;
        },
        replaceChildren(...nodes) { this._children = nodes; },
        appendChild(node) { this._children.push(node); },
        cloneNode() {
            const cloned = makeEl(this.tagName, { attrs: Object.fromEntries(attributes), classes: [...this.classList], textContent: this.textContent });
            cloned._removedIds = true;
            return cloned;
        },
    };
    return el;
};

const storeMap = new Map();
globalThis.window = {
    location: { origin: 'http://localhost' },
    matchMedia: () => ({ matches: true }),
    Alpine: {
        store(name, def) {
            if (def !== undefined) storeMap.set(name, def);
            return storeMap.get(name);
        },
    },
    addEventListener() {},
    removeEventListener() {},
    dispatchEvent() {},
};
globalThis.document = {
    body: { style: { overflow: '' } },
    hidden: false,
    addEventListener() {},
    querySelectorAll() { return []; },
};
globalThis.CSS = { supports: () => false };
globalThis.getComputedStyle = (el) => ({
    direction: 'ltr',
    order: '0',
    getPropertyValue(prop) {
        return el.style.getPropertyValue(prop);
    },
});
globalThis.requestAnimationFrame = (cb) => { cb(); return 1; };
globalThis.cancelAnimationFrame = () => {};
globalThis.CustomEvent = class CustomEvent { constructor(type, init = {}) { this.type = type; this.detail = init.detail; } };

const { default: tryInitLightbox } = await import(process.env.LIGHTBOX_URL);
tryInitLightbox();
const lightboxStore = globalThis.window.Alpine.store('vibeImageLightbox');
assert.ok(lightboxStore, 'vibeImageLightbox store should initialize');

const { vibeSlider } = await import(process.env.SLIDER_URL);

const slide1 = makeEl('DIV', {
    attrs: { 'vibe:slider:item': '', 'vibe:slider:lightbox-type': 'image', 'vibe:slider:src': '/img/1.jpg', 'vibe:slider:alt': 'First', 'vibe:slider:title': 'First Slide' },
    rect: { left: 0, right: 300, top: 0, bottom: 200, width: 300, height: 200 },
});
const slide2 = makeEl('DIV', {
    attrs: { id: 'dup-id', 'vibe:slider:item': '', 'vibe:slider:lightbox-type': 'slide', 'vibe:slider:title': 'Card Slide' },
    rect: { left: 300, right: 600, top: 0, bottom: 200, width: 300, height: 200 },
    textContent: 'Card body',
});
const slide3 = makeEl('DIV', {
    attrs: { 'vibe:slider:item': '', 'vibe:slider:lightbox-type': 'image', 'vibe:slider:src': '/img/3.jpg', 'vibe:slider:alt': 'Third' },
    rect: { left: 600, right: 900, top: 0, bottom: 200, width: 300, height: 200 },
});

const track = makeEl('DIV', { attrs: { 'vibe:slider:track': '' }, rect: { left: 0, right: 900, top: 0, bottom: 200, width: 900, height: 200 } });
track.style.setProperty('--_cols', '2');
track.children = [slide1, slide2, slide3];

const root = makeEl('SECTION', { classes: ['vibe-slider'] });
[slide1, slide2, slide3, track, root].forEach((el) => { el._sliderRoot = root; });

const slider = vibeSlider({
    id: 'test-slider',
    cols: 2,
    step: 'page',
    keyboard: true,
    fullscreen: true,
    fullscreenSync: true,
});
slider.$el = root;
slider.$refs = { track };
slider.$nextTick = (fn) => fn();
slider.$dispatch = () => {};

slider.init();
assert.equal(slider.totalSlides, 3);
assert.equal(slider.visibleCols, 2);
assert.equal(slider.maxIndex, 1);
assert.equal(track.style.getPropertyValue('--children-count'), '3');

// Keyboard navigation: ArrowRight advances, input target is ignored
let prevented = false;
slider.handleKeydown({
    key: 'ArrowRight',
    defaultPrevented: false,
    isComposing: false,
    ctrlKey: false, metaKey: false, altKey: false,
    target: track,
    preventDefault() { prevented = true; },
});
assert.equal(prevented, true);
assert.equal(slider.activeIndex, 1);

let inputPrevented = false;
const inputTarget = makeEl('INPUT');
inputTarget._sliderRoot = root;
inputTarget.closest = (sel) => (sel === '.vibe-slider' ? root : (sel.includes('input') ? inputTarget : null));
slider.handleKeydown({
    key: 'ArrowLeft',
    defaultPrevented: false,
    isComposing: false,
    ctrlKey: false, metaKey: false, altKey: false,
    target: inputTarget,
    preventDefault() { inputPrevented = true; },
});
assert.equal(inputPrevented, false);
assert.equal(slider.activeIndex, 1);

// Fullscreen integration with vibeImageLightbox (mixed image & rich slide + bidirectional sync)
slider.openFullscreen(0);
assert.equal(lightboxStore.isOpen, true);
assert.equal(lightboxStore.total, 3);
assert.equal(lightboxStore.currentIndex, 0);
assert.equal(lightboxStore.isSlideMode, false);

lightboxStore.next();
assert.equal(lightboxStore.currentIndex, 1);
assert.equal(lightboxStore.isSlideMode, true);
assert.equal(slider.activeIndex, 1, 'Navigating lightbox should sync active slide back to slider');

const stage = makeEl('DIV');
lightboxStore.mountSlideContent(stage);
assert.equal(stage._children.length, 1);
assert.equal(stage._children[0].hasAttribute('id'), false, 'Cloned slide must strip duplicate id attributes');

lightboxStore.close();
assert.equal(lightboxStore.isOpen, false);
console.log('SLIDER_JS_OK');
JS;

    $tmpFile = tempnam(sys_get_temp_dir(), 'vibe_slider_test_').'.mjs';
    file_put_contents($tmpFile, $script);

    try {
        $cmd = sprintf(
            'SLIDER_URL=%s LIGHTBOX_URL=%s %s %s 2>&1',
            escapeshellarg('file://'.$sliderPath),
            escapeshellarg('file://'.$lightboxPath),
            escapeshellarg($nodeBin),
            escapeshellarg($tmpFile)
        );
        $output = shell_exec($cmd);
        expect($output)->toContain('SLIDER_JS_OK');
    } finally {
        @unlink($tmpFile);
    }
});

test('slider registers assets in InstallCommand, AssetPublisher, MCP registry, and docs route across en and id', function () {
    $assets = (new InstallCommand)->getVibeAssets();
    expect($assets)
        ->toContain('resources/js/vibe/slider.js')
        ->toContain('resources/js/vibe/image-lightbox.js');

    expect(AssetPublisher::COMPONENT_ASSET_MAP['slider'] ?? null)
        ->toBe(['js' => ['slider.js', 'image-lightbox.js']]);

    $this->artisan('vibe:component', ['name' => 'slider', '--silent' => true])
        ->assertSuccessful();

    $registry = app(VibeMetadataRegistry::class);
    $component = $registry->components->get('vibe:slider');
    expect($component)->not->toBeNull()
        ->and($component['tag'])->toBe('vibe:slider')
        ->and(array_column($component['props'], 'name'))->toContain('cols', 'keyboard', 'fullscreen', 'indicators')
        ->and(array_column($component['subcomponents'], 'tag'))->toContain('vibe:slider.item', 'vibe:slider.caption', 'vibe:slider.prev', 'vibe:slider.next', 'vibe:slider.indicators', 'vibe:slider.fullscreen');

    foreach (['en', 'id'] as $locale) {
        $this->withSession(['locale' => $locale])
            ->get(route('docs.slider.index'))
            ->assertStatus(200)
            ->assertSee('vibe-slider', false)
            ->assertSee('vibe:slider', false)
            ->assertSee('vibe-image-lightbox', false);
    }
});
