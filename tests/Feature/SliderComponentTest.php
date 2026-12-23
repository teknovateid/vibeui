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
        <vibe:slider :controls="false" keyboard fullscreen fullscreenPosition="custom" loop orientation="vertical">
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

    // When both fullscreen and zoom are active on image slides, suppress duplicate top-right fullscreen button
    $zoomFullscreen = Blade::render(<<<'BLADE'
        <vibe:slider fullscreen zoom>
            <vibe:slider.item src="/img/zoom-one.jpg" title="Zoom One" />
            <vibe:slider.item src="/img/zoom-two.jpg" title="Zoom Two" />
        </vibe:slider>
    BLADE);

    expect($zoomFullscreen)
        ->toContain('vibe-image-zoom')
        ->toContain('group-hover/image:opacity-100')
        ->not->toContain('vibe-slider-media-fullscreen')
        ->not->toContain('vibe-slider-fullscreen-btn');

    // Default fullscreen puts trigger inside each media container only (not on text slides or outer viewport)
    $perMediaFullscreen = Blade::render(<<<'BLADE'
        <vibe:slider fullscreen>
            <vibe:slider.item src="/img/one.jpg" title="Image Card" textPosition="bottom" />
            <vibe:slider.item title="Text Card" description="Should not render fullscreen trigger" />
            <vibe:slider.item label="Video Slide">
                <x-slot:media>
                    <video src="/clip.mp4" class="w-full aspect-video"></video>
                </x-slot:media>
            </vibe:slider.item>
        </vibe:slider>
    BLADE);

    expect($perMediaFullscreen)
        ->toContain('vibe-slider-media')
        ->toContain('vibe-slider-media-fullscreen');
    expect(substr_count($perMediaFullscreen, 'vibe-slider-fullscreen-btn'))->toBe(2);

    // Explicit top-right overrides per-media placement to single viewport trigger
    $viewportFullscreen = Blade::render(<<<'BLADE'
        <vibe:slider fullscreen fullscreenPosition="top-right">
            <vibe:slider.item src="/img/one.jpg" />
            <vibe:slider.item src="/img/two.jpg" />
        </vibe:slider>
    BLADE);

    expect($viewportFullscreen)->not->toContain('vibe-slider-media-fullscreen');
    expect(substr_count($viewportFullscreen, 'vibe-slider-fullscreen-btn'))->toBe(1);

    // Per-item fullscreen opt-in works even without parent fullscreen prop and pushes lightbox once
    $perItemOptIn = Blade::render(<<<'BLADE'
        <div>
            <vibe:slider>
                <vibe:slider.item src="/img/optin.jpg" fullscreen />
                <vibe:slider.item src="/img/plain.jpg" />
            </vibe:slider>
            @stack('body')
        </div>
    BLADE);

    expect($perItemOptIn)
        ->toContain('vibe-image-lightbox')
        ->toContain('vibe-slider-media-fullscreen');
    expect(substr_count($perItemOptIn, 'vibe-slider-fullscreen-btn'))->toBe(1);

    // Aspect ratio propagates via @aware with native CSS variable + no h-full stretching on aspectless images
    expect(Blade::render(<<<'BLADE'
        <vibe:slider aspect="21/9">
            <vibe:slider.item src="/img/wide.jpg" title="Wide" />
        </vibe:slider>
    BLADE))
        ->toContain('aspect-[21/9]')
        ->toContain('--vibe-slider-aspect: 21 / 9; aspect-ratio: 21 / 9;')
        ->toContain('vibe-slider-media-aspect');

    expect(Blade::render(<<<'BLADE'
        <vibe:slider>
            <vibe:slider.item src="/img/natural.jpg" title="Natural" />
        </vibe:slider>
    BLADE))
        ->not->toContain('vibe-slider-media relative w-full overflow-hidden h-full');

    // Default transparent overlay (scrim=false), opt-in scrim, centered frosted fullscreen trigger, rounded-full hover Prev/Next, and side indicators
    $transparentOverlay = Blade::render('<vibe:slider.caption position="overlay-bottom" title="No Background" />');
    expect($transparentOverlay)
        ->toContain('text-white')
        ->toContain('pointer-events-none')
        ->not->toContain('from-black')
        ->not->toContain('bg-black');

    $softOverlay = Blade::render('<vibe:slider.caption position="overlay-bottom" :scrim="true" title="Soft Scrim" />');
    expect($softOverlay)
        ->toContain('from-black/35')
        ->not->toContain('from-black/85');

    $mediaItemNormalized = Blade::render('<vibe:slider :controls="false"><vibe:slider.item src="/img/a.jpg" title="Always Overlay" textPosition="bottom" /></vibe:slider>');
    expect($mediaItemNormalized)
        ->toContain('absolute inset-x-0 bottom-0')
        ->toContain('text-white')
        ->not->toContain('bg-card')
        ->not->toContain('from-black');

    $defaultSliderControls = Blade::render('<vibe:slider fullscreen><vibe:slider.item src="/img/a.jpg" /></vibe:slider>');
    expect($defaultSliderControls)
        ->toContain('vibe-slider-controls-hover')
        ->toContain('vibe-slider-prev rounded-full')
        ->toContain('vibe-slider-next rounded-full')
        ->toContain('vibe-slider-media-fullscreen pointer-events-none absolute inset-0 z-20 flex items-center justify-center')
        ->toContain('vibe-slider-fullscreen-btn rounded-full')
        ->toContain('pointer-events-auto size-10');

    foreach (['top', 'left', 'right', 'left-inside', 'right-inside'] as $pos) {
        $posHtml = Blade::render("<vibe:slider indicators=\"pills\" indicatorsPosition=\"{$pos}\"><vibe:slider.item src=\"/a.jpg\" /></vibe:slider>");
        expect($posHtml)->toContain('vibe:slider:indicators="pills"');
        if (in_array($pos, ['left', 'right', 'left-inside', 'right-inside'], true)) {
            expect($posHtml)->toContain('flex-col');
        }
    }
    expect(Blade::render('<vibe:slider indicators="progress" indicatorsPosition="right"><vibe:slider.item src="/a.jpg" /></vibe:slider>'))
        ->toContain('scaleY(');

    $thumbsHtml = Blade::render('<vibe:slider indicators="thumbnails"><vibe:slider.item src="/a.jpg" /></vibe:slider>');
    expect($thumbsHtml)
        ->toContain('ring-1 ring-primary/15')
        ->not->toContain('ring-2 ring-primary/30 scale-105');

    expect(File::get(resource_path('css/vibe/slider.css')))
        ->toContain('.vibe-slider-media:is(:hover, :focus-within) .vibe-slider-media-fullscreen')
        ->toContain('.vibe-slider-controls-hover .vibe-slider-control-btn');

    // Animation variants (stacked + scroll-driven) & transition duration prop + WCAG playButton without aria-pressed
    foreach (['fade', 'zoom-fade', 'slide-up', 'ken-burns'] as $stackedEffect) {
        $fxHtml = Blade::render("<vibe:slider effect=\"{$stackedEffect}\"><vibe:slider.item src=\"/a.jpg\" /></vibe:slider>");
        expect($fxHtml)
            ->toContain('vibe-slider-effect-stacked')
            ->toContain("vibe-slider-effect-{$stackedEffect}");
    }
    foreach (['scale', 'coverflow', 'lift'] as $scrollEffect) {
        $fxHtml = Blade::render("<vibe:slider effect=\"{$scrollEffect}\" cols=\"1 sm:3\"><vibe:slider.item src=\"/a.jpg\" /></vibe:slider>");
        expect($fxHtml)
            ->not->toContain('vibe-slider-effect-stacked')
            ->toContain("vibe-slider-effect-{$scrollEffect}");
    }

    $autoplayDurationHtml = Blade::render('<vibe:slider effect="zoom-fade" :duration="700" :autoplay="3000"><vibe:slider.item src="/a.jpg" /><vibe:slider.item src="/b.jpg" /></vibe:slider>');
    expect($autoplayDurationHtml)
        ->toContain('--vibe-slider-duration: 700ms;')
        ->toContain('autoplayInterval: 3000')
        ->not->toContain('aria-pressed');

    expect(Blade::render('<vibe:slider duration="0.8s"><vibe:slider.item src="/a.jpg" /></vibe:slider>'))
        ->toContain('--vibe-slider-duration: 0.8s;');

    // Native video slides default to hidden player controls + muted looping autoplay, with opt-in controls
    $videoHtml = Blade::render(<<<'BLADE'
        <vibe:slider fullscreen aspect="video" indicators="thumbnails">
            <vibe:slider.item video="/clips/hero.mp4" poster="/img/hero-poster.jpg" title="Hero Clip" :priority="true" />
            <vibe:slider.item video="/clips/second.webm" poster="/img/second-poster.jpg" title="Second Clip" />
        </vibe:slider>
    BLADE);

    preg_match_all('/<video\b[^>]*>/i', $videoHtml, $defaultVideoTags);
    expect($defaultVideoTags[0] ?? [])->toHaveCount(2);
    expect($defaultVideoTags[0][0])
        ->toContain('width="1280"')
        ->toContain('height="720"')
        ->toContain('preload="metadata"')
        ->toContain('autoplay')
        ->toContain('muted')
        ->toContain('loop')
        ->toContain('playsinline')
        ->toContain('aria-hidden="true"')
        ->not->toContain('loading="lazy"')
        ->not->toContain('controls');
    expect($defaultVideoTags[0][1])
        ->toContain('loading="lazy"')
        ->toContain('preload="metadata"')
        ->toContain('autoplay')
        ->toContain('aria-hidden="true"')
        ->not->toContain('controls');

    expect($videoHtml)
        ->toContain('type="video/mp4"')
        ->toContain('type="video/webm"')
        ->toContain('vibe:slider:thumb="/img/hero-poster.jpg"')
        ->toContain('vibe:slider:lightbox-type="slide"')
        ->toContain('vibe-slider-media-fullscreen');
    expect(substr_count($videoHtml, 'vibe-slider-fullscreen-btn'))->toBe(2);

    $manualVideoHtml = Blade::render('<vibe:slider><vibe:slider.item video="/clips/manual.mp4" :videoControls="true" :autoplayVideo="false" /></vibe:slider>');
    preg_match('/<video\b[^>]*>/i', $manualVideoHtml, $manualVideoTag);
    expect($manualVideoTag[0] ?? '')
        ->toContain('controls')
        ->toContain('preload="none"')
        ->not->toContain('aria-hidden="true"')
        ->not->toContain('autoplay');

    expect(File::get(resource_path('views/vibe/slider/index.blade.php')))
        ->toContain('resources/css/vibe/slider.css')
        ->toContain('resources/js/vibe/slider.js')
        ->toContain('resources/js/vibe/image-lightbox.js');

    expect(File::isFile(resource_path('css/vibe/slider.css')))->toBeTrue();
    expect(File::get(resource_path('css/vibe/vibe.css')))
        ->not->toContain('.vibe-slider-track');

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
        ->toContain('closedby="any"')
        ->toContain('vibe-lightbox-slide-stage')
        ->not->toContain('vibe-lightbox-slide-stage relative w-full max-w-4xl max-h-[80vh] overflow-y-auto scrollbar rounded-2xl bg-card');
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

// Per-media fullscreen button opens lightbox directly at the owning media slide index
const slide3Btn = makeEl('BUTTON');
slide3Btn.closest = (sel) => (sel.includes('vibe\\:slider\\:item') ? slide3 : null);
slider.openFullscreen(null, slide3Btn);
assert.equal(lightboxStore.isOpen, true);
assert.equal(lightboxStore.currentIndex, 2, 'Clicking fullscreen inside slide 3 media must open index 2 directly');
lightboxStore.close();

// Per-item vibe:slider:fullscreen="true" works even if parent slider.fullscreen is false
const nonFullscreenSlider = vibeSlider({ id: 'per-item-slider', cols: 2, fullscreen: false, fullscreenSync: false });
const perItemSlide = makeEl('DIV', {
    attrs: { 'vibe:slider:item': '', 'vibe:slider:lightbox-type': 'image', 'vibe:slider:src': '/img/optin.jpg', 'vibe:slider:fullscreen': 'true' },
    rect: { left: 0, right: 300, top: 0, bottom: 200, width: 300, height: 200 },
});
const perItemTrack = makeEl('DIV', { attrs: { 'vibe:slider:track': '' }, rect: { left: 0, right: 600, top: 0, bottom: 200, width: 600, height: 200 } });
perItemTrack.children = [perItemSlide];
const perItemRoot = makeEl('SECTION', { classes: ['vibe-slider'] });
nonFullscreenSlider.$el = perItemRoot;
nonFullscreenSlider.$refs = { track: perItemTrack };
nonFullscreenSlider.$nextTick = (fn) => fn();
nonFullscreenSlider.$dispatch = () => {};
nonFullscreenSlider.init();

const perItemBtn = makeEl('BUTTON');
perItemBtn.closest = (sel) => (sel.includes('vibe\\:slider\\:item') ? perItemSlide : null);
nonFullscreenSlider.openFullscreen(null, perItemBtn);
assert.equal(lightboxStore.isOpen, true, 'Per-item fullscreen media trigger should still open lightbox');
lightboxStore.close();

// Dynamic setEffect(), pause on inactive video, and auto-play on newly active autoplay video
const videoMock = { paused: false, pause() { this.paused = true; } };
const autoplayVideoMock = {
    tagName: 'VIDEO',
    paused: true,
    preload: 'none',
    _attrs: new Set(['autoplay', 'loading']),
    hasAttribute(k) { return this._attrs.has(k); },
    removeAttribute(k) { this._attrs.delete(k); },
    pause() { this.paused = true; },
    play() { this.paused = false; return Promise.resolve(); },
};
slide1.querySelectorAll = (sel) => (sel.includes('video') ? [videoMock] : []);
slide2.querySelectorAll = (sel) => (sel.includes('video') ? [autoplayVideoMock] : []);

globalThis.window.matchMedia = () => ({ matches: false });
const dynSlider = vibeSlider({ id: 'dyn-slider', cols: 1, effect: 'slide' });
const dynRoot = makeEl('SECTION', { classes: ['vibe-slider'] });
const dynTrack = makeEl('DIV', { attrs: { 'vibe:slider:track': '' }, rect: { left: 0, right: 300, top: 0, bottom: 200, width: 300, height: 200 } });
dynTrack.children = [slide1, slide2];
dynSlider.$el = dynRoot;
dynSlider.$refs = { track: dynTrack };
dynSlider.$nextTick = (fn) => fn();
dynSlider.$dispatch = () => {};
dynSlider.init();

dynSlider.setEffect('zoom-fade');
assert.equal(dynSlider.isStacked, true, 'zoom-fade should activate stacked single-view mode');
assert.equal(dynRoot.classList.contains('vibe-slider-effect-stacked'), true);
assert.equal(dynRoot.classList.contains('vibe-slider-effect-zoom-fade'), true);

dynSlider.goTo(1);
assert.equal(videoMock.paused, true, 'Navigating away from slide 0 must pause inactive video playback');
assert.equal(autoplayVideoMock.paused, false, 'Navigating to an active slide with video[autoplay] must wake lazy loading and start playback');
assert.equal(autoplayVideoMock.hasAttribute('loading'), false, 'Activated slide video should strip deferred loading attribute');
assert.equal(autoplayVideoMock.preload, 'metadata');

dynSlider.setEffect('coverflow');
assert.equal(dynSlider.isStacked, false);
assert.equal(dynRoot.classList.contains('vibe-slider-effect-coverflow'), true);
assert.equal(dynRoot.classList.contains('vibe-slider-effect-stacked'), false);

dynSlider.setDuration(750);
assert.equal(dynSlider.duration, '750ms');
assert.equal(dynTrack.style.getPropertyValue('--vibe-slider-duration'), '750ms');
dynSlider.setDuration('1.2s');
assert.equal(dynSlider.duration, '1.2s');
assert.equal(dynTrack.style.getPropertyValue('--vibe-slider-duration'), '1.2s');

dynSlider.setAutoplay(2500);
assert.equal(dynSlider.autoplayInterval, 2500);
assert.equal(dynSlider.isPlaying, true);
dynSlider.setAutoplay(0);
assert.equal(dynSlider.autoplayInterval, 0);
assert.equal(dynSlider.isPlaying, false);

// Lightbox mountSlideContent autoplays cloned video[autoplay] when reduced-motion is off
const lightboxVideo = { paused: true, hasAttribute: () => true, play() { this.paused = false; return Promise.resolve(); } };
const clonedWithVideo = makeEl('DIV');
clonedWithVideo.querySelectorAll = (sel) => (sel === 'video[autoplay]' ? [lightboxVideo] : []);
const lightboxVideoSource = makeEl('DIV');
lightboxVideoSource.querySelectorAll = () => [];
lightboxVideoSource.cloneNode = () => clonedWithVideo;
lightboxStore.openWithItems([{ type: 'slide', sourceEl: lightboxVideoSource, slideIndex: 0 }], 0);
const videoStage = makeEl('DIV');
lightboxStore.mountSlideContent(videoStage);
assert.equal(lightboxVideo.paused, false, 'Opening a video[autoplay] slide in lightbox must trigger playback');
lightboxStore.close();

// Guard against premature aborted scrollend & rapid Prev/Next clicks in single-column CSS-order loop
globalThis.window.matchMedia = () => ({ matches: false });
globalThis.window.onscrollend = null;
const loopTrack = makeEl('DIV', { attrs: { 'vibe:slider:track': '' }, rect: { left: 0, right: 300, top: 0, bottom: 200, width: 300, height: 200 } });
loopTrack.scrollWidth = 1500;
loopTrack.scrollTo = () => {}; // Simulate smooth scroll in progress without instant jump
const loopSlides = Array.from({ length: 5 }, (_, i) => {
    const s = makeEl('DIV', { attrs: { 'vibe:slider:item': '' } });
    s.getBoundingClientRect = () => {
        const cur = Number.parseInt(loopTrack.style.getPropertyValue('--current'), 10);
        const visualOrder = loopSlides.slice().sort((a, b) => {
            const ord = (node, idx) => {
                if (Number.isNaN(cur)) return 0;
                if (idx === 0) return Math.max(0, Math.min(1, cur - (loopSlides.length - 2)));
                if (idx === loopSlides.length - 1) return -Math.max(0, Math.min(1, 1 - cur));
                return 0;
            };
            const oa = ord(a, loopSlides.indexOf(a));
            const ob = ord(b, loopSlides.indexOf(b));
            return oa !== ob ? oa - ob : loopSlides.indexOf(a) - loopSlides.indexOf(b);
        });
        const vPos = visualOrder.indexOf(s);
        const left = vPos * 300 - loopTrack.scrollLeft;
        return { left, right: left + 300, top: 0, bottom: 200, width: 300, height: 200 };
    };
    return s;
});
loopTrack.children = loopSlides;
loopTrack.style.setProperty('--_cols', '1');
const origGetComputedStyle = globalThis.getComputedStyle;
globalThis.getComputedStyle = (el) => {
    const idx = loopSlides.indexOf(el);
    if (idx !== -1) {
        const cur = Number.parseInt(loopTrack.style.getPropertyValue('--current'), 10);
        let order = 0;
        if (!Number.isNaN(cur)) {
            if (idx === 0) order = Math.max(0, Math.min(1, cur - (loopSlides.length - 2)));
            else if (idx === loopSlides.length - 1) order = -Math.max(0, Math.min(1, 1 - cur));
        }
        return { direction: 'ltr', order: String(order), getPropertyValue: (p) => el.style.getPropertyValue(p) };
    }
    return origGetComputedStyle(el);
};
const loopRoot = makeEl('SECTION', { classes: ['vibe-slider', 'vibe-slider-loop'] });
const loopSlider = vibeSlider({ id: 'loop-nav', cols: 1, loop: true });
loopSlider.$el = loopRoot;
loopSlider.$refs = { track: loopTrack };
loopSlider.$nextTick = (fn) => fn();
loopSlider.$dispatch = () => {};
loopSlider.init();

assert.equal(loopSlider.isSingleParkingLoop, true);
assert.equal(loopTrack.classList.contains('is-loop-parked'), true);
assert.equal(loopTrack.style.getPropertyValue('--current'), '0');
loopTrack.scrollLeft = 300; // parked slide 4 at x=0, slide 0 at x=300
// Clamped no-op goTo(0) must clear pendingTarget instead of leaving it stuck
loopSlider.goTo(0);
assert.equal(loopSlider.pendingTarget, null, 'No-op scroll to current slide must clear pendingTarget');

// Click Next -> Slide 1 (visual target 600), simulate mid-flight aborted scrollend at 360 -> must NOT jump back to 0!
loopSlider.next();
assert.equal(loopSlider.activeIndex, 1);
assert.equal(loopSlider.pendingTarget, 1);
loopTrack.scrollLeft = 360;
loopSlider.onTrackScrollEnd();
assert.equal(loopSlider.activeIndex, 1, 'Aborted intermediate scrollend must not snap activeIndex back to slide 0');
assert.equal(loopSlider.pendingTarget, 1, 'pendingTarget must stay active until target settles');

// Rapid second Next mid-flight advances to Slide 2 without skipping or stalling, then settles cleanly at 900
loopSlider.next();
assert.equal(loopSlider.activeIndex, 2);
assert.equal(loopSlider.pendingTarget, 2);
// Simulate Slide 2 arriving at 600 (once slide 4 releases order -1 -> 0 upon updateParkState or current scroll position)
loopTrack.scrollLeft = loopSlider.getClampedTargetScroll(loopTrack, loopSlides[2]);
loopSlider.onTrackScrollEnd();
assert.equal(loopSlider.pendingTarget, null);
assert.equal(loopSlider.settledIndex, 2);

// Prev twice from Slide 0 wraps smoothly across end boundary (0 -> 4 -> 3) without stalling at visual index 0
loopSlider.goTo(0, { instant: true, announce: false });
loopSlider.prev();
assert.equal(loopSlider.activeIndex, 4, 'Prev from Slide 0 in loop mode should wrap to last slide 4');
loopSlider.prev();
assert.equal(loopSlider.activeIndex, 3, 'Rapid second Prev mid-flight in loop mode must still find visual neighbor 3');
globalThis.getComputedStyle = origGetComputedStyle;

// 3-slide vertical CSS-order loop must step cyclically without reversing visual order at middle slide (0 -> 1 -> 2 -> 0 and 0 -> 2 -> 1 -> 0)
const vertTrack = makeEl('DIV', { attrs: { 'vibe:slider:track': '' }, rect: { left: 0, right: 400, top: 0, bottom: 256, width: 400, height: 256 } });
vertTrack.scrollHeight = 800;
const vertSlides = Array.from({ length: 3 }, () => makeEl('DIV', { attrs: { 'vibe:slider:item': '' } }));
const computeOrder3 = (idx, curStr) => {
    const cur = Number.parseInt(curStr, 10);
    if (Number.isNaN(cur)) return 0;
    if (idx === 0) return Math.max(0, Math.min(1, cur - (vertSlides.length - 2)));
    if (idx === vertSlides.length - 1) return -Math.max(0, Math.min(1, 1 - cur));
    return 0;
};
const sortVertVisual = () => vertSlides.slice().sort((a, b) => {
    const curStr = vertTrack.style.getPropertyValue('--current');
    const oa = computeOrder3(vertSlides.indexOf(a), curStr);
    const ob = computeOrder3(vertSlides.indexOf(b), curStr);
    return oa !== ob ? oa - ob : vertSlides.indexOf(a) - vertSlides.indexOf(b);
});
vertSlides.forEach((s) => {
    s.getBoundingClientRect = () => {
        const vPos = sortVertVisual().indexOf(s);
        const top = vPos * 272 - vertTrack.scrollTop;
        return { left: 0, right: 400, top, bottom: top + 256, width: 400, height: 256 };
    };
});
vertTrack.children = vertSlides;
vertTrack.style.setProperty('--_cols', '1');
vertTrack.scrollTo = (opts) => {
    if (typeof opts?.top === 'number') vertTrack.scrollTop = opts.top;
};
globalThis.getComputedStyle = (el) => {
    const idx = vertSlides.indexOf(el);
    if (idx !== -1) {
        const order = computeOrder3(idx, vertTrack.style.getPropertyValue('--current'));
        return { direction: 'ltr', order: String(order), getPropertyValue: (p) => el.style.getPropertyValue(p) };
    }
    return origGetComputedStyle(el);
};
const vertRoot = makeEl('SECTION', { classes: ['vibe-slider', 'vibe-slider-vertical', 'vibe-slider-loop'] });
const vertSlider = vibeSlider({ id: 'vert-3-loop', orientation: 'vertical', loop: true });
vertSlider.$el = vertRoot;
vertSlider.$refs = { track: vertTrack };
vertSlider.$nextTick = (fn) => fn();
vertSlider.$dispatch = () => {};
vertSlider.init();

assert.equal(vertSlider.activeIndex, 0);
vertSlider.next();
vertSlider.onTrackScrollEnd();
assert.equal(vertSlider.activeIndex, 1, '3-slide loop Next from 0 must settle on 1');
vertSlider.next();
vertSlider.onTrackScrollEnd();
assert.equal(vertSlider.activeIndex, 2, '3-slide loop Next from 1 must advance to 2 (not jump back to 0)');
vertSlider.next();
vertSlider.onTrackScrollEnd();
assert.equal(vertSlider.activeIndex, 0, '3-slide loop Next from 2 must wrap forward to 0');
vertSlider.prev();
vertSlider.onTrackScrollEnd();
assert.equal(vertSlider.activeIndex, 2, '3-slide loop Prev from 0 must wrap backward to 2');
vertSlider.prev();
vertSlider.onTrackScrollEnd();
assert.equal(vertSlider.activeIndex, 1, '3-slide loop Prev from 2 must step to 1');
vertSlider.prev();
vertSlider.onTrackScrollEnd();
assert.equal(vertSlider.activeIndex, 0, '3-slide loop Prev from 1 must step to 0 (not jump back to 2)');

// Rapid double Next & Prev without waiting for scrollend on 3-slide vertical loop
vertTrack.scrollTo = () => {};
vertSlider.next();
vertSlider.next();
assert.equal(vertSlider.activeIndex, 2, 'Rapid double Next from 0 on 3-slide loop must reach 2 cleanly');
vertSlider.pendingTarget = null;
vertSlider.goTo(2, { instant: true, announce: false });
vertSlider.prev();
vertSlider.prev();
assert.equal(vertSlider.activeIndex, 0, 'Rapid double Prev from 2 on 3-slide loop must reach 0 cleanly');

// Interior Next -> Prev mid-flight must NOT re-park mid-scroll and must preserve --current = '0'
vertSlider.pendingTarget = null;
vertSlider.goTo(0, { instant: true, announce: false });
assert.equal(vertTrack.style.getPropertyValue('--current'), '0');
assert.equal(vertTrack.scrollTop, 272);
vertSlider.next();
assert.equal(vertSlider.activeIndex, 1);
assert.equal(vertTrack.style.getPropertyValue('--current'), '0');
vertSlider.prev();
assert.equal(vertSlider.activeIndex, 0, 'Prev mid-flight back to 0 must step smoothly inside visual order without re-parking');
assert.equal(vertTrack.style.getPropertyValue('--current'), '0');
vertTrack.scrollTop = 272;
vertSlider.onTrackScrollEnd();
assert.equal(vertSlider.pendingTarget, null);
assert.equal(vertSlider.activeIndex, 0);

// Indicator click (fromMarker) during loop: restores DOM order, clears stale pendingNavReplay, uses visible slide anchor mid-flight, and accepts subpixel snap settle
let lastScrollTarget = null;
vertTrack.scrollTo = (opts) => {
    lastScrollTarget = opts.top;
};
vertSlider.goTo(0, { instant: true, announce: false });
assert.equal(vertTrack.scrollTop, 272);
vertSlider.next(); // starts moving 272 -> 544 toward Slide 1, activeIndex = 1 while viewport still near Slide 0 (scrollTop = 285)
vertTrack.scrollTop = 285;
// Queue a wrapped Prev while un-parked via indicator, then switch indicator target -> stale pendingNavReplay must clear
vertSlider.goTo(0, { fromMarker: true });
assert.equal(vertTrack.style.getPropertyValue('--current'), 'initial');
assert.equal(vertTrack.scrollTop, 13, 'Mid-flight marker jump from viewport near Slide 0 must anchor delta on visible Slide 0 (285 - 272 = 13)');
vertSlider.prev(); // at index 0 in DOM order -> queued in pendingNavReplay
assert.equal(vertSlider.pendingNavReplay, -1);
vertSlider.goTo(2, { fromMarker: true });
assert.equal(vertSlider.pendingNavReplay, 0, 'Explicit marker click must clear stale pendingNavReplay');
assert.equal(lastScrollTarget, 544);
vertTrack.scrollTop = 538; // Simulate 6px subpixel snap landing within Slide 2
vertSlider.onTrackScrollEnd();
assert.equal(vertSlider.pendingTarget, null, 'Landing cleanly on target slide within subpixel rounding must clear pendingTarget');
assert.equal(vertSlider.activeIndex, 2);
assert.equal(vertTrack.style.getPropertyValue('--current'), '2');

globalThis.getComputedStyle = origGetComputedStyle;

// Multi-column align="center" + loop allows centering every slide (maxIndex = totalSlides - 1) & wraps 0 <-> 7
const centerSlides = Array.from({ length: 8 }, (_, i) => makeEl('DIV', {
    attrs: { 'vibe:slider:item': '' },
    rect: { left: i * 200, right: i * 200 + 200, top: 0, bottom: 150, width: 200, height: 150 },
}));
const centerTrack = makeEl('DIV', { attrs: { 'vibe:slider:track': '' }, rect: { left: 0, right: 600, top: 0, bottom: 150, width: 600, height: 150 } });
centerTrack.scrollWidth = 2000;
centerTrack.style.setProperty('--_cols', '3');
centerTrack.children = centerSlides;
const centerRoot = makeEl('SECTION', { classes: ['vibe-slider', 'vibe-slider-align-center', 'vibe-slider-loop'] });
const centerSlider = vibeSlider({ id: 'center-loop', cols: '1 sm:3', align: 'center', loop: true });
centerSlider.$el = centerRoot;
centerSlider.$refs = { track: centerTrack };
centerSlider.$nextTick = (fn) => fn();
centerSlider.$dispatch = () => {};
centerSlider.init();

assert.equal(centerSlider.maxIndex, 7, 'Horizontal align="center" slider must allow navigating to all 8 slides');
assert.equal(centerTrack.classList.contains('vibe-slider-has-center-edges'), true, 'align="center" with 3 cols must toggle vibe-slider-has-center-edges spacer class');
centerSlider.prev();
assert.equal(centerSlider.activeIndex, 7, 'Prev from Slide 0 on multi-col loop should wrap to Slide 7');
centerSlider.activeIndex = 7;
centerSlider.pendingTarget = null;
centerSlider.next();
assert.equal(centerSlider.activeIndex, 0, 'Next from Slide 7 on multi-col loop should wrap back to Slide 0');

// Multi-column default align="start" + loop (cols="1 sm:3", 8 slides): single-click movement at both first and last slides
let lastMultiScroll = null;
const multiSlides = Array.from({ length: 8 }, (_, i) => makeEl('DIV', {
    attrs: { 'vibe:slider:item': '' },
    rect: { left: i * 300 - 0, right: i * 300 + 300, top: 0, bottom: 200, width: 300, height: 200 },
}));
const multiTrack = makeEl('DIV', { attrs: { 'vibe:slider:track': '' }, rect: { left: 0, right: 900, top: 0, bottom: 200, width: 900, height: 200 } });
multiTrack.scrollWidth = 2400;
multiTrack.scrollTo = (opts) => {
    lastMultiScroll = opts.left;
    multiTrack.scrollLeft = opts.left;
};
multiSlides.forEach((s, i) => {
    s.getBoundingClientRect = () => ({ left: i * 300 - multiTrack.scrollLeft, right: (i + 1) * 300 - multiTrack.scrollLeft, top: 0, bottom: 200, width: 300, height: 200 });
});
multiTrack.style.setProperty('--_cols', '3');
multiTrack.children = multiSlides;
const multiRoot = makeEl('SECTION', { classes: ['vibe-slider', 'vibe-slider-loop'] });
const multiSlider = vibeSlider({ id: 'multi-start-loop', cols: '1 sm:3', align: 'start', loop: true });
multiSlider.$el = multiRoot;
multiSlider.$refs = { track: multiTrack };
multiSlider.$nextTick = (fn) => fn();
multiSlider.$dispatch = () => {};
multiSlider.init();

assert.equal(multiSlider.maxIndex, 5, '3-col start-aligned 8-slide carousel must have maxIndex 5 (6 stops)');
assert.equal(multiTrack.classList.contains('vibe-slider-has-center-edges'), false);
multiSlider.next();
assert.equal(multiSlider.activeIndex, 1, 'First Next click from index 0 must advance immediately to index 1');
assert.equal(lastMultiScroll, 300, 'First Next click must scroll track immediately (no 2x click required)');
multiSlider.pendingTarget = null;
multiSlider.goTo(5, { instant: true, announce: false });
assert.equal(multiTrack.scrollLeft, 1500);
multiSlider.prev();
assert.equal(multiSlider.activeIndex, 4, 'First Prev click from last stop 5 must step back immediately to index 4');
assert.equal(lastMultiScroll, 1200, 'First Prev click from end must scroll track immediately (no 2x click required)');
multiSlider.pendingTarget = null;
multiSlider.goTo(5, { instant: true, announce: false });
multiSlider.next();
assert.equal(multiSlider.activeIndex, 0, 'Next at last stop 5 with loop must wrap straight to 0 in one click');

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
        ->toContain('resources/css/vibe/slider.css')
        ->toContain('resources/js/vibe/slider.js')
        ->toContain('resources/js/vibe/image-lightbox.js');

    expect(AssetPublisher::COMPONENT_ASSET_MAP['slider'] ?? null)
        ->toBe(['css' => ['slider.css'], 'js' => ['slider.js', 'image-lightbox.js']]);

    $this->artisan('vibe:component', ['name' => 'slider', '--silent' => true])
        ->assertSuccessful();

    $registry = app(VibeMetadataRegistry::class);
    $component = $registry->components->get('vibe:slider');
    expect($component)->not->toBeNull()
        ->and($component['tag'])->toBe('vibe:slider')
        ->and(array_column($component['props'], 'name'))->toContain('cols', 'duration', 'autoplay', 'keyboard', 'fullscreen', 'indicators')
        ->and(array_column($component['subcomponents'], 'tag'))->toContain('vibe:slider.item', 'vibe:slider.caption', 'vibe:slider.prev', 'vibe:slider.next', 'vibe:slider.indicators', 'vibe:slider.fullscreen');

    foreach (['en', 'id'] as $locale) {
        $this->withSession(['locale' => $locale])
            ->get(route('docs.slider.index'))
            ->assertStatus(200)
            ->assertSee('vibe-slider', false)
            ->assertSee('vibe:slider', false)
            ->assertSee('vibe-image-lightbox', false)
            ->assertSee('autoslide-dan-durasi', false)
            ->assertSee('unlimited-loop', false)
            ->assertSee('posisi-indikator', false)
            ->assertSee('vibe-slider-effect-coverflow', false)
            ->assertSee('Coverflow 8', false)
            ->assertSee('Scale 8', false)
            ->assertSee('Lift 8', false)
            ->assertSee('vibe:slider:indicators="thumbnails"', false)
            ->assertSee('wadah-dan-shorthand', false)
            ->assertSee('event-dan-api', false)
            ->assertSee('praktik-terbaik', false)
            ->assertSee('referensi-api', false)
            ->assertSee('setAutoplay', false)
            ->assertSee('setDuration', false)
            ->assertSee('openFullscreen(activeIndex)', false)
            ->assertSee('vibe-slider-effect-scale', false)
            ->assertSee('vibe:slider:indicators="fraction"', false)
            ->assertSee('trackClass', false)
            ->assertSee('fullscreenSync', false)
            ->assertSee('controlsVariant', false)
            ->assertSee('--vibe-slider-duration', false)
            ->assertSee('playButton', false);
    }
});

test('slider forwards custom rounded utility classes to viewport, track, and CSS inheritance even with flush variant', function () {
    $flushCustomHtml = Blade::render(<<<'BLADE'
        <vibe:slider variant="flush" class="rounded-3xl md:rounded-[28px] border border-border">
            <vibe:slider.item src="/img/1.jpg" alt="Slide 1" />
        </vibe:slider>
    BLADE);

    expect($flushCustomHtml)
        ->toContain('vibe-slider-flush')
        ->toContain('vibe-slider-custom-radius')
        ->toContain('rounded-3xl md:rounded-[28px]')
        ->toContain('vibe-slider-viewport relative w-full overflow-hidden rounded-3xl md:rounded-[28px]')
        ->toContain('vibe-slider-track w-full min-w-0 focus-visible:outline-2 focus-visible:outline-ring focus-visible:outline-offset-2 rounded-3xl md:rounded-[28px]');

    $outsideControlsHtml = Blade::render(<<<'BLADE'
        <vibe:slider variant="flush" controlsPosition="outside" class="rounded-2xl">
            <vibe:slider.item src="/img/1.jpg" alt="Slide 1" />
        </vibe:slider>
    BLADE);

    expect($outsideControlsHtml)
        ->toContain('vibe-slider-custom-radius')
        ->toContain('vibe-slider-track w-full min-w-0 focus-visible:outline-2 focus-visible:outline-ring focus-visible:outline-offset-2 flex-1 rounded-2xl')
        ->not->toContain('vibe-slider-viewport relative w-full flex items-center gap-2 sm:gap-3 overflow-hidden');

    $singleBannerHtml = Blade::render(<<<'BLADE'
        <vibe:slider variant="flush" :cols="1" gap="none" controlsPosition="inside" indicatorsPosition="bottom-inside" class="rounded-2xl border border-border/80 h-50">
            <vibe:slider.item src="/img/1.jpg" alt="Banner" />
        </vibe:slider>
    BLADE);

    expect($singleBannerHtml)
        ->toContain('vibe-slider-has-height')
        ->toContain('vibe-slider-root-clip overflow-hidden')
        ->toContain('rounded-2xl border border-border/80 h-50')
        ->toContain('bg-transparent rounded-none')
        ->toContain('bg-white ring-2 ring-white/50 shadow-[0_1px_3px_rgba(0,0,0,0.45)]')
        ->not->toContain('vibe-slider-custom-radius');

    $outsidePrimaryIndicatorsHtml = Blade::render(<<<'BLADE'
        <vibe:slider indicatorsPosition="bottom">
            <vibe:slider.item src="/img/1.jpg" alt="Slide 1" />
        </vibe:slider>
    BLADE);
    expect($outsidePrimaryIndicatorsHtml)->toContain('bg-primary ring-2 ring-primary/30');

    $explicitDarkInsideHtml = Blade::render(<<<'BLADE'
        <vibe:slider indicatorsPosition="bottom-inside" indicatorVariant="dark">
            <vibe:slider.item src="/img/1.jpg" alt="Slide 1" />
        </vibe:slider>
    BLADE);
    expect($explicitDarkInsideHtml)->toContain('bg-neutral-900 ring-2 ring-neutral-900/30');

    $glassControlsHtml = Blade::render(<<<'BLADE'
        <vibe:slider :autoplay="3000" fullscreen fullscreenPosition="top-right">
            <vibe:slider.item src="/img/1.jpg" alt="Slide 1" />
            <vibe:slider.item src="/img/2.jpg" alt="Slide 2" />
        </vibe:slider>
    BLADE);
    expect($glassControlsHtml)
        ->toContain('bg-black/40 hover:bg-black/70 active:scale-95 text-white/85 hover:text-white backdrop-blur-md border border-white/15 shadow-lg')
        ->toContain('vibe-slider-prev rounded-full')
        ->toContain('vibe-slider-next rounded-full')
        ->toContain('vibe-slider-fullscreen-btn rounded-full');

    $css = file_get_contents(resource_path('css/vibe/slider.css'));
    expect($css)
        ->toContain(':where(.vibe-slider.vibe-slider-custom-radius) :where(.vibe-slider-item)')
        ->toContain(':where(.vibe-slider-track[class*="rounded"]) > :where(.vibe-slider-item)')
        ->toContain(':where(.vibe-slider.vibe-slider-root-clip) :where(.vibe-slider-track, .vibe-slider-item)')
        ->toContain('.vibe-slider.vibe-slider-has-height')
        ->toContain('border-radius: inherit;')
        ->toContain('border-radius: 0px;');
});

test('slider applies fixed-height cascade rules in @layer utilities and safe overlay/caption clearance variables for inside indicators and controls', function () {
    $bottomInsideBanner = Blade::render(<<<'BLADE'
        <vibe:slider
            variant="flush"
            gap="none"
            aspect="16/9"
            indicators="pills"
            indicatorsPosition="bottom-inside"
            controlsPosition="inside"
            class="rounded-2xl h-64 sm:h-80 lg:h-96"
        >
            <vibe:slider.item src="/img/1.jpg" title="Promo" textPosition="overlay-bottom" :scrim="true">
                <x-slot:actions>
                    <vibe:button size="sm" variant="primary">Order Now</vibe:button>
                </x-slot:actions>
            </vibe:slider.item>
            <vibe:slider.item src="/img/2.jpg">
                <x-slot:overlay>
                    <span>Custom Overlay CTA</span>
                </x-slot:overlay>
            </vibe:slider.item>
        </vibe:slider>
    BLADE);

    expect($bottomInsideBanner)
        ->toContain('vibe-slider-has-height')
        ->toContain('--vibe-slider-bottom-inset: 2.25rem;')
        ->toContain('--vibe-slider-controls-inset: 2.5rem;')
        ->toContain('vibe-slider-caption-overlay-bottom')
        ->toContain('vibe-slider-overlay')
        ->toContain('Order Now')
        ->toContain('Custom Overlay CTA');

    $topInsideHtml = Blade::render(<<<'BLADE'
        <vibe:slider indicators="dots" indicatorsPosition="top-inside" :controls="false" class="h-72">
            <vibe:slider.item src="/img/1.jpg" title="Top Overlay" textPosition="overlay-top" />
        </vibe:slider>
    BLADE);

    expect($topInsideHtml)
        ->toContain('--vibe-slider-top-inset: 2.25rem;')
        ->toContain('vibe-slider-caption-overlay-top')
        ->not->toContain('--vibe-slider-bottom-inset:')
        ->not->toContain('--vibe-slider-controls-inset:');

    $thumbProgressHtml = Blade::render(<<<'BLADE'
        <vibe:slider indicators="thumbnails" indicatorsPosition="bottom-inside" :controls="false">
            <vibe:slider.item src="/img/1.jpg" title="Thumb" />
        </vibe:slider>
        <vibe:slider indicators="progress" indicatorsPosition="top-inside" :controls="false">
            <vibe:slider.item src="/img/2.jpg" title="Progress" />
        </vibe:slider>
        <vibe:slider indicators="dots" indicatorsPosition="left-inside" :controls="false">
            <vibe:slider.item src="/img/3.jpg" title="Left" />
        </vibe:slider>
        <vibe:slider indicators="dots" indicatorsPosition="right-inside" :controls="false">
            <vibe:slider.item src="/img/4.jpg" title="Right" />
        </vibe:slider>
    BLADE);

    expect($thumbProgressHtml)
        ->toContain('--vibe-slider-bottom-inset: 4rem;')
        ->toContain('--vibe-slider-top-inset: 1rem;')
        ->toContain('--vibe-slider-inline-start-inset: 2.25rem;')
        ->toContain('--vibe-slider-inline-end-inset: 2.25rem;');

    // Outside indicators & card mode must NOT receive inside bottom/top insets
    $outsideHtml = Blade::render(<<<'BLADE'
        <vibe:slider indicators="dots" indicatorsPosition="bottom" :controls="false" class="h-80">
            <x-slot:header><span>Header</span></x-slot:header>
            <vibe:slider.item src="/img/1.jpg" title="Outside Indicators" />
            <x-slot:footer><span>Footer</span></x-slot:footer>
        </vibe:slider>
    BLADE);

    expect($outsideHtml)
        ->toContain('vibe-slider-has-height')
        ->toContain('vibe-slider-outside-chrome')
        ->not->toContain('--vibe-slider-bottom-inset:')
        ->not->toContain('--vibe-slider-top-inset:');

    $cardModeHtml = Blade::render(<<<'BLADE'
        <vibe:slider indicators="dots" indicatorsPosition="bottom" :controls="false">
            <vibe:slider.item title="Card Mode" description="Non-overlay card slide" textPosition="card" />
        </vibe:slider>
    BLADE);

    expect($cardModeHtml)
        ->toContain('vibe-slider-caption')
        ->toContain('p-4 sm:p-5 text-card-foreground')
        ->not->toContain('vibe-slider-caption-overlay-');

    // Vertical & stacked fixed height + CSS verification
    $css = file_get_contents(resource_path('css/vibe/slider.css'));
    expect($css)
        ->toContain('@layer utilities')
        ->toContain('.vibe-slider.vibe-slider-has-height > .vibe-slider-body')
        ->toContain('.vibe-slider.vibe-slider-has-height.vibe-slider-effect-stacked .vibe-slider-viewport > .vibe-slider-track')
        ->toContain('grid-template-rows: minmax(0, 1fr);')
        ->toContain('.vibe-slider.vibe-slider-has-height.vibe-slider-vertical .vibe-slider-track > .vibe-slider-item')
        ->toContain('max-height: 100%;')
        ->toContain(':where(.vibe-slider-caption-overlay-bottom)')
        ->toContain(':where(.vibe-slider-overlay)')
        ->toContain('calc(var(--vibe-slider-overlay-pad) + var(--vibe-slider-bottom-inset, 0px))')
        ->toContain('calc(var(--vibe-slider-overlay-pad) + var(--vibe-slider-top-inset, 0px))');
});
