import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { syncRootAttributes } from '../layouts/core.js';
import { VibeModalCore } from '../modal.js';
import {
    MOTION_EASE,
    MOTION_SPRING,
    VibeMotion,
    animateTableBody,
    countMotionTo,
    destroyVibeMotion,
    getMotionPresets,
    initVibeMotion,
    isReducedMotion,
    playMotion,
    presetMotion,
    registerMotion,
    scrollMotion,
    sequenceMotion,
    staggerMotion,
    unregisterMotion,
} from '../motion.js';

describe('VibeMotion engine', () => {
    beforeEach(() => {
        document.body.innerHTML = '';
        window.localStorage.clear();
        destroyVibeMotion();
    });

    afterEach(() => {
        destroyVibeMotion();
        unregisterMotion('custom-test-pop');
        document.documentElement.className = '';
        vi.restoreAllMocks();
    });

    it('exposes all 15 built-in presets plus camelCase aliases, SPRING and EASE curves', () => {
        const list = getMotionPresets();
        expect(list).toEqual(
            expect.arrayContaining([
                'fade-in',
                'fade-up',
                'fade-down',
                'slide-left',
                'slide-right',
                'zoom-in',
                'zoom-out',
                'blur-in',
                'flip-up',
                'pop',
                'bounce',
                'pulse',
                'shake',
                'wiggle',
                'float',
            ]),
        );
        const box = document.createElement('div');
        document.body.appendChild(box);
        for (const alias of ['fadeIn', 'fadeUp', 'fadeDown', 'slideLeft', 'slideRight', 'zoomIn', 'zoomOut', 'blurIn', 'flipUp', 'popIn', 'wobble']) {
            expect(VibeMotion.preset(alias, box)).toBeTruthy();
        }
        expect(typeof VibeMotion.wobble).toBe('function');
        expect(typeof MOTION_SPRING.popover.type).toBe('function');
        expect(MOTION_SPRING.popover.stiffness).toBe(450);
        expect(MOTION_EASE.outExpo).toHaveLength(4);
    });

    it('registers and unregisters custom presets cleanly', () => {
        const ok = registerMotion('custom-test-pop', {
            opacity: [0.001, 1],
            scale: [0.85, 1],
        }, { duration: 0.3 });

        expect(ok).toBe(true);
        expect(VibeMotion.presets()).toContain('custom-test-pop');

        const el = document.createElement('div');
        document.body.appendChild(el);
        const ctrl = presetMotion('custom-test-pop', el);
        expect(ctrl).toBeTruthy();

        expect(unregisterMotion('custom-test-pop')).toBe(true);
        expect(VibeMotion.presets()).not.toContain('custom-test-pop');
    });

    it('respects both prefers-reduced-motion media query and vibe-appearance reduceMotion setting', () => {
        expect(isReducedMotion()).toBe(false);

        window.localStorage.setItem('vibe-appearance', JSON.stringify({ reduceMotion: true }));
        expect(isReducedMotion()).toBe(true);

        window.localStorage.removeItem('vibe-appearance');
        const originalMatchMedia = window.matchMedia;
        window.matchMedia = vi.fn().mockImplementation((query: string) => ({
            matches: query.includes('prefers-reduced-motion'),
            media: query,
            onchange: null,
            addListener: vi.fn(),
            removeListener: vi.fn(),
            addEventListener: vi.fn(),
            removeEventListener: vi.fn(),
            dispatchEvent: vi.fn(),
        }));
        expect(isReducedMotion()).toBe(true);
        window.matchMedia = originalMatchMedia;
    });

    it('preserves non-numeric values in countMotionTo and resolves formatted currency under reduced motion', () => {
        const labelEl = document.createElement('div');
        labelEl.textContent = 'Active';
        document.body.appendChild(labelEl);
        countMotionTo(labelEl);
        expect(labelEl.textContent).toBe('Active');

        window.localStorage.setItem('vibe-appearance', JSON.stringify({ reduceMotion: true }));
        const numEl = document.createElement('div');
        numEl.textContent = '0';
        document.body.appendChild(numEl);
        countMotionTo(numEl, 0, '$12,450');
        expect(numEl.textContent).toBe('$12,450');
    });

    it('handles play, stagger, sequence, scroll, and declarative vibe:motion click/hover triggers', () => {
        document.body.innerHTML = `
            <div id="click-box" vibe:motion="popIn" vibe:motion:trigger="click">Click Me</div>
            <div id="hover-box" data-vibe-motion="bounce" data-motion-trigger="hover">Hover Me</div>
            <div class="stagger-el">One</div>
            <div class="stagger-el">Two</div>
        `;

        const cleanup = initVibeMotion(document);
        const clickEl = document.getElementById('click-box')!;
        const hoverEl = document.getElementById('hover-box')!;

        clickEl.dispatchEvent(new MouseEvent('click', { bubbles: true }));
        hoverEl.dispatchEvent(new MouseEvent('mouseenter', { bubbles: true }));

        const grp = playMotion(clickEl, { opacity: [0.001, 1] }, { duration: 0.2 });
        expect(grp).toBeTruthy();

        const stg = staggerMotion('.stagger-el', 'fadeUp', { stagger: 0.05 });
        expect(stg).toBeTruthy();

        const seq = sequenceMotion([
            [clickEl, { opacity: [0.5, 1] }, { duration: 0.15 }],
            [hoverEl, { scale: [0.95, 1] }, { duration: 0.15 }],
        ]);
        expect(seq).toBeTruthy();

        const stopScroll = scrollMotion(clickEl, { scaleX: [0, 1] });
        expect(typeof stopScroll).toBe('function');
        stopScroll();

        cleanup();
    });

    it('animates page blocks via animatePage and respects opt-out attribute', () => {
        document.body.innerHTML = `
            <main>
                <div id="docs-content">
                    <header>Hero</header>
                    <section>Section 1</section>
                    <section>Section 2</section>
                </div>
            </main>
        `;

        const animateSpy = vi.fn().mockReturnValue({
            finished: Promise.resolve(),
            cancel: vi.fn(),
            pause: vi.fn(),
            play: vi.fn(),
        });
        const originalAnimate = Element.prototype.animate;
        Element.prototype.animate = animateSpy as unknown as typeof Element.prototype.animate;

        try {
            const stop = VibeMotion.animatePage(document);
            expect(typeof stop).toBe('function');
            expect(animateSpy).toHaveBeenCalled();

            // Calling animatePage a second time without force should NOT re-run or cancel active blocks
            const initialCalls = animateSpy.mock.calls.length;
            VibeMotion.animatePage(document);
            expect(animateSpy.mock.calls.length).toBe(initialCalls);

            animateSpy.mockClear();
            document.getElementById('docs-content')!.setAttribute('vibe:motion:page', 'false');
            VibeMotion.animatePage(document, { force: true });
            expect(animateSpy).not.toHaveBeenCalled();
            stop();
        } finally {
            Element.prototype.animate = originalAnimate;
        }
    });

    it('clears inline blur and opacity when blurIn is stopped and targets cohesive auth-container blocks', async () => {
        document.body.innerHTML = `
            <div class="layout-root layout-auth-card">
                <div class="auth-container">
                    <div class="brand-header">Logo</div>
                    <div class="vibe-card auth-card">
                        <main id="vibe-main-content">
                            <div class="space-y-5">
                                <div class="space-y-1">Heading</div>
                                <form>Form</form>
                            </div>
                        </main>
                    </div>
                    <div class="auth-footer">Footer</div>
                </div>
            </div>
        `;

        const animatedTargets: Element[] = [];
        const animateSpy = vi.fn().mockImplementation(function (this: HTMLElement) {
            animatedTargets.push(this);
            return {
                finished: Promise.resolve(),
                cancel: vi.fn(),
                pause: vi.fn(),
                play: vi.fn(),
            };
        });
        const originalAnimate = Element.prototype.animate;
        const originalAnimation = (globalThis as Record<string, unknown>).Animation;
        const originalKeyframeEffect = (globalThis as Record<string, unknown>).KeyframeEffect;

        (globalThis as Record<string, unknown>).KeyframeEffect = class {
            target: Element;
            constructor(el: Element) {
                this.target = el;
                animatedTargets.push(el);
            }
            getTiming() {
                return {};
            }
            getKeyframes() {
                return [];
            }
        };
        (globalThis as Record<string, unknown>).Animation = class {
            effect: unknown;
            finished = Promise.resolve();
            constructor(effect: unknown) {
                this.effect = effect;
            }
            play() {}
            cancel() {}
            pause() {}
            commitStyles() {}
            addEventListener() {}
        };
        Element.prototype.animate = animateSpy as unknown as typeof Element.prototype.animate;

        try {
            VibeMotion.configure({ enabled: true, page: true, feel: 'popover', preset: 'blurIn' });

            const targetEl = document.querySelector('.auth-card') as HTMLElement;
            const ctrl = VibeMotion.preset('blurIn', targetEl, { ease: 'popover' });
            await Promise.resolve();
            targetEl.style.filter = 'blur(6px)';
            targetEl.style.opacity = '0.2';
            ctrl.stop();
            expect(targetEl.style.filter).toBe('');
            expect(targetEl.style.opacity).toBe('');

            animatedTargets.length = 0;
            const stopPage = VibeMotion.animatePage(document, { force: true });
            await Promise.resolve();
            expect(animatedTargets).toContain(targetEl);
            expect(animatedTargets).not.toContain(document.querySelector('form'));
            stopPage();
            expect(targetEl.style.filter).toBe('');
            expect(targetEl.style.opacity).toBe('');
        } finally {
            VibeMotion.configure({ enabled: null, page: null, feel: null, preset: null });
            Element.prototype.animate = originalAnimate;
            (globalThis as Record<string, unknown>).Animation = originalAnimation;
            (globalThis as Record<string, unknown>).KeyframeEffect = originalKeyframeEffect;
        }
    });

    it('resets cached motion visualElement transforms so pop/scale/rotate after a slide exit never stays translated off-screen', async () => {
        const originalAnimate = Element.prototype.animate;
        delete (Element.prototype as unknown as { animate?: unknown }).animate;

        const el = document.createElement('aside');
        el.style.width = '340px';
        document.body.appendChild(el);

        try {
            // Simulate a Sheet exit animation translating 100% off-screen with keepTransform: true
            const exitCtrl = VibeMotion.play(el, { x: ['0%', '100%'] }, { duration: 0.02, keepTransform: true });
            await exitCtrl.finished;
            VibeMotion.reset(el);
            expect(el.style.transform).toBe('');

            // Now run a scale-only pop animation on the same element
            const popCtrl = VibeMotion.play(el, { opacity: [0.001, 1, 1], scale: [0.92, 1.018, 1] }, { duration: 0.05 });
            await new Promise((r) => setTimeout(r, 20));
            expect(el.style.transform).not.toContain('translateX(100%)');
            await popCtrl.finished;
            expect(el.style.transform).toBe('');

            // Also test without explicit reset between non-keepTransform slide exit and preset('pop')
            const slideOut = VibeMotion.play(el, { x: ['0%', '100%'] }, { duration: 0.02 });
            await slideOut.finished;
            const popPreset = VibeMotion.preset('pop', el, { duration: 0.05, ease: 'outExpo' });
            await new Promise((r) => setTimeout(r, 20));
            expect(el.style.transform).not.toContain('translateX(100%)');
            await popPreset.finished;
            expect(el.style.transform).toBe('');
        } finally {
            if (originalAnimate !== undefined) {
                Element.prototype.animate = originalAnimate;
            }
            el.remove();
        }
    });

    it('defers initial and navigated page entrances to painted frame, includes docs TOC aside, and restores opacity on cancel', async () => {
        document.body.innerHTML = `
            <main id="vibe-main-content">
                <div class="grid grid-cols-12">
                    <div id="docs-content">
                        <header>Title</header>
                        <div class="vibe-preview">Preview</div>
                    </div>
                    <aside>TOC</aside>
                </div>
            </main>
        `;

        const animatedEls: Element[] = [];
        const originalAnimate = Element.prototype.animate;
        const originalAnimation = (globalThis as Record<string, unknown>).Animation;
        const originalKeyframeEffect = (globalThis as Record<string, unknown>).KeyframeEffect;

        (globalThis as Record<string, unknown>).KeyframeEffect = class {
            target: Element;
            constructor(el: Element) {
                this.target = el;
                animatedEls.push(el);
            }
            getTiming() {
                return {};
            }
            getKeyframes() {
                return [];
            }
        };
        (globalThis as Record<string, unknown>).Animation = class {
            effect: unknown;
            finished = Promise.resolve();
            constructor(effect: unknown) {
                this.effect = effect;
            }
            play() {}
            cancel() {}
            pause() {}
            commitStyles() {}
            addEventListener() {}
        };
        Element.prototype.animate = vi.fn().mockImplementation(function (this: Element) {
            animatedEls.push(this);
            return {
                finished: Promise.resolve(),
                cancel: vi.fn(),
                pause: vi.fn(),
                play: vi.fn(),
            };
        }) as unknown as typeof Element.prototype.animate;

        vi.useFakeTimers();

        try {
            const header = document.querySelector('header') as HTMLElement;
            const aside = document.querySelector('aside') as HTMLElement;

            // Cancel before double-rAF completes -> pre-hidden opacity must restore immediately
            const stopCancelled = VibeMotion.animatePage(document, { deferFrame: true });
            expect(header.style.opacity).toBe('0.001');
            expect(aside.style.opacity).toBe('0.001');
            expect(animatedEls.length).toBe(0);
            stopCancelled();
            expect(header.style.opacity).toBe('');
            expect(aside.style.opacity).toBe('');

            // Normal completion across painted frame starts native WAAPI (fill: 'backwards') on #docs-content blocks + <aside>
            const stop = VibeMotion.animatePage(document, { force: true, deferFrame: true });
            expect(header.style.opacity).toBe('0.001');
            expect(animatedEls.length).toBe(0);

            await vi.advanceTimersByTimeAsync(80);

            expect(header.style.opacity).toBe('');
            expect(aside.style.opacity).toBe('');
            expect(animatedEls).toContain(header);
            expect(animatedEls).toContain(aside);
            stop();
            await vi.advanceTimersByTimeAsync(20);
        } finally {
            vi.useRealTimers();
            if (originalAnimate === undefined) {
                delete (Element.prototype as unknown as { animate?: unknown }).animate;
            } else {
                Element.prototype.animate = originalAnimate;
            }
            if (originalAnimation === undefined) {
                delete (globalThis as Record<string, unknown>).Animation;
            } else {
                (globalThis as Record<string, unknown>).Animation = originalAnimation;
            }
            if (originalKeyframeEffect === undefined) {
                delete (globalThis as Record<string, unknown>).KeyframeEffect;
            } else {
                (globalThis as Record<string, unknown>).KeyframeEffect = originalKeyframeEffect;
            }
        }
    });

    it('runs wobble WAAPI motion cleanly on Modal dialogs and keeps pulse/close state unblocked', async () => {
        const calls: Array<{ el: Element; keyframes: unknown; options: unknown }> = [];
        const originalAnimate = Element.prototype.animate;
        const originalAnimation = (globalThis as Record<string, unknown>).Animation;
        const originalKeyframeEffect = (globalThis as Record<string, unknown>).KeyframeEffect;

        (globalThis as Record<string, unknown>).KeyframeEffect = class {
            target: Element;
            keyframes: unknown;
            constructor(el: Element, keyframes: unknown) {
                this.target = el;
                this.keyframes = keyframes;
                calls.push({ el, keyframes, options: null });
            }
            getTiming() {
                return {};
            }
            getKeyframes() {
                return [];
            }
        };
        (globalThis as Record<string, unknown>).Animation = class {
            finished = Promise.resolve();
            play() {}
            cancel() {}
            pause() {}
            commitStyles() {}
            addEventListener() {}
        };
        Element.prototype.animate = vi.fn().mockImplementation(function (this: Element, keyframes: unknown, options: unknown) {
            calls.push({ el: this, keyframes, options });
            return {
                finished: Promise.resolve(),
                cancel: vi.fn(),
                pause: vi.fn(),
                play: vi.fn(),
            };
        }) as unknown as typeof Element.prototype.animate;

        try {
            const dlg = document.createElement('dialog') as HTMLDialogElement & {
                showModal?: () => void;
                close?: () => void;
            };
            dlg.className = 'vibe-modal';
            dlg.showModal = () => {
                dlg.open = true;
                dlg.setAttribute('open', '');
            };
            dlg.close = () => {
                dlg.open = false;
                dlg.removeAttribute('open');
            };
            document.body.appendChild(dlg);

            VibeModalCore.openDialog(dlg, { animation: 'wobble', autoFocus: false });
            expect(dlg.open).toBe(true);
            expect(dlg.classList.contains('vibe-motion-managed')).toBe(true);
            // Flush motion-dom batched transform microtask before asserting KeyframeEffect / animate calls
            await new Promise((r) => setTimeout(r, 30));
            expect(calls.length).toBeGreaterThanOrEqual(2);

            await VibeModalCore.closeDialog(dlg, { animation: 'wobble' });
            await new Promise((r) => setTimeout(r, 30));
            expect(dlg.open).toBe(false);
            expect(dlg.classList.contains('vibe-motion-managed')).toBe(false);
            expect(dlg.classList.contains('is-closing')).toBe(false);

            // Pulse relies on CSS .animate-vibe-pulse continuous ring, so entry must not trap it under vibe-motion-managed
            calls.length = 0;
            VibeModalCore.openDialog(dlg, { animation: 'pulse', autoFocus: false });
            await new Promise((r) => setTimeout(r, 30));
            expect(dlg.open).toBe(true);
            expect(dlg.classList.contains('vibe-motion-managed')).toBe(false);
        } finally {
            destroyVibeMotion();
            if (originalAnimate === undefined) {
                delete (Element.prototype as unknown as { animate?: unknown }).animate;
            } else {
                Element.prototype.animate = originalAnimate;
            }
            if (originalAnimation === undefined) {
                delete (globalThis as Record<string, unknown>).Animation;
            } else {
                (globalThis as Record<string, unknown>).Animation = originalAnimation;
            }
            if (originalKeyframeEffect === undefined) {
                delete (globalThis as Record<string, unknown>).KeyframeEffect;
            } else {
                (globalThis as Record<string, unknown>).KeyframeEffect = originalKeyframeEffect;
            }
        }
    });

    it('runs auto animatePage only from pre-hidden html.vibe-page-pending state after livewire:navigating', async () => {
        document.body.innerHTML = `
            <main>
                <div id="docs-content">
                    <header>Hero</header>
                    <section>Section 1</section>
                </div>
            </main>
        `;

        const animatedEls: Element[] = [];
        const originalAnimate = Element.prototype.animate;
        Element.prototype.animate = vi.fn().mockImplementation(function (this: Element) {
            animatedEls.push(this);
            return {
                finished: Promise.resolve(),
                cancel: vi.fn(),
                pause: vi.fn(),
                play: vi.fn(),
            };
        }) as unknown as typeof Element.prototype.animate;

        vi.useFakeTimers();

        try {
            const header = document.querySelector('header') as HTMLElement;

            // Initial livewire:navigated (or refresh) without livewire:navigating must not hide or animate blocks
            document.dispatchEvent(new Event('livewire:navigated'));
            expect(header.style.opacity).toBe('');
            await vi.advanceTimersByTimeAsync(80);
            expect(animatedEls.length).toBe(0);

            // Real SPA navigation with onSwap marks html.vibe-page-pending right before swap/paint,
            // then livewire:navigated starts WAAPI synchronously WITHOUT re-hiding inline opacity to 0.001
            let swapCallback: (() => void) | null = null;
            document.dispatchEvent(new CustomEvent('livewire:navigating', {
                detail: { onSwap: (cb: () => void) => { swapCallback = cb; } },
            }));
            expect(document.documentElement.classList.contains('vibe-page-pending')).toBe(false);
            swapCallback?.();
            expect(document.documentElement.classList.contains('vibe-page-pending')).toBe(true);

            document.dispatchEvent(new Event('livewire:navigated'));
            expect(header.style.opacity).toBe('');
            expect(document.documentElement.classList.contains('vibe-page-pending')).toBe(false);
            expect(animatedEls).toContain(header);

            // If safety timeout already cleared vibe-page-pending (content already painted),
            // livewire:navigated must NOT re-hide or re-animate blocks.
            animatedEls.length = 0;
            document.dispatchEvent(new CustomEvent('livewire:navigating', {
                detail: { onSwap: (cb: () => void) => { swapCallback = cb; } },
            }));
            swapCallback?.();
            await vi.advanceTimersByTimeAsync(950);
            expect(document.documentElement.classList.contains('vibe-page-pending')).toBe(false);

            document.dispatchEvent(new Event('livewire:navigated'));
            expect(header.style.opacity).toBe('');
            expect(animatedEls.length).toBe(0);
        } finally {
            document.documentElement.classList.remove('vibe-page-pending');
            destroyVibeMotion();
            vi.useRealTimers();
            if (originalAnimate === undefined) {
                delete (Element.prototype as unknown as { animate?: unknown }).animate;
            } else {
                Element.prototype.animate = originalAnimate;
            }
        }
    });

    it('upgrades Alpine stub component in place without destroying reactive target or accessors', async () => {
        const { upgradeAlpineComponent } = await import('../core');
        let entangledVal = '2026-12-29';
        let initCalls = 0;

        const raw: Record<string, unknown> = {
            count: 0,
            label: 'stub',
            get summary() {
                return 'stub-summary';
            },
            act() {
                return 'stub-act';
            },
            init() {},
        };
        Object.defineProperty(raw, 'value', {
            enumerable: true,
            configurable: true,
            get() {
                return entangledVal;
            },
            set(v: string) {
                entangledVal = v;
            },
        });

        const assignedKeys: string[] = [];
        const proxy = new Proxy(raw, {
            set(target, prop, value, receiver) {
                assignedKeys.push(String(prop));
                return Reflect.set(target, prop, value, receiver);
            },
        });

        upgradeAlpineComponent(proxy, {
            count: 5,
            value: 'should-not-overwrite-accessor',
            get summary() {
                return `real:${(this as Record<string, unknown>).count}`;
            },
            act() {
                return 'real-act';
            },
            init() {
                initCalls++;
                (this as Record<string, unknown>).label = 'upgraded';
            },
        });

        expect(initCalls).toBe(1);
        expect(proxy.count).toBe(5);
        expect(proxy.label).toBe('upgraded');
        expect(proxy.summary).toBe('real:5');
        expect((proxy.act as () => string)()).toBe('real-act');
        expect(proxy.value).toBe('2026-12-29');
        expect(entangledVal).toBe('2026-12-29');
        expect(assignedKeys).toContain('count');
        expect(assignedKeys).toContain('label');
        expect(assignedKeys).not.toContain('value');
    });

    it('does not toggle link.disabled when layout stylesheet state is unchanged', () => {
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.setAttribute('href', '/resources/css/vibe/layouts/sidebar.css');
        document.head.appendChild(link);

        const sets: boolean[] = [];
        let backing = false;
        Object.defineProperty(link, 'disabled', {
            configurable: true,
            get() {
                return backing;
            },
            set(val: boolean) {
                sets.push(val);
                backing = val;
            },
        });

        document.body.innerHTML = `
            <div class="layout-root layout-sidebar layout-group-panel shell-inset sidebar-state-expanded">
                <main>Content</main>
            </div>
        `;

        try {
            syncRootAttributes();
            syncRootAttributes();
            expect(sets.length).toBe(0);
        } finally {
            link.remove();
        }
    });

    it('clears html.vibe-page-pending synchronously when animatePage runs or page motion is disabled', () => {
        document.body.innerHTML = `
            <main>
                <div id="docs-content">
                    <header>Hero</header>
                </div>
            </main>
        `;

        const originalAnimate = Element.prototype.animate;
        Element.prototype.animate = vi.fn().mockImplementation(() => ({
            finished: Promise.resolve(),
            cancel: vi.fn(),
            pause: vi.fn(),
            play: vi.fn(),
        })) as unknown as typeof Element.prototype.animate;

        try {
            document.documentElement.classList.add('vibe-page-pending');
            VibeMotion.animatePage(document, { deferFrame: false });
            expect(document.documentElement.classList.contains('vibe-page-pending')).toBe(false);

            document.documentElement.classList.add('vibe-page-pending');
            VibeMotion.configure({ page: false });
            VibeMotion.animatePage(document, { force: true, deferFrame: false });
            expect(document.documentElement.classList.contains('vibe-page-pending')).toBe(false);
        } finally {
            VibeMotion.configure({ enabled: null, page: null, feel: null, preset: null });
            destroyVibeMotion();
            if (originalAnimate === undefined) {
                delete (Element.prototype as unknown as { animate?: unknown }).animate;
            } else {
                Element.prototype.animate = originalAnimate;
            }
        }
    });

    it('keeps layout classes on html across repeated syncRootAttributes calls without flipping layout-changed to null', () => {
        document.body.innerHTML = `
            <div class="layout-root layout-sidebar layout-group-panel shell-inset sidebar-state-expanded">
                <main>Content</main>
            </div>
        `;

        const events: Array<{ previous: string | null; current: string | null }> = [];
        const handler = (e: Event) => {
            events.push((e as CustomEvent).detail);
        };
        window.addEventListener('vibe:layout-changed', handler);

        try {
            syncRootAttributes();
            syncRootAttributes();
            syncRootAttributes();

            expect(document.documentElement.classList.contains('layout-sidebar')).toBe(true);
            expect(document.documentElement.classList.contains('shell-inset')).toBe(true);
            expect(document.documentElement.classList.contains('sidebar-state-expanded')).toBe(true);
            expect(events).toEqual([{ previous: null, current: 'layout-sidebar' }]);
        } finally {
            window.removeEventListener('vibe:layout-changed', handler);
        }
    });

    it('synchronously primes initial opacity before rAF keyframe resolution so WAAPI entrances never flash visible on frame 0', async () => {
        const el = document.createElement('div');
        document.body.appendChild(el);

        const originalAnimate = Element.prototype.animate;
        const originalAnimation = (globalThis as Record<string, unknown>).Animation;
        const originalKeyframeEffect = (globalThis as Record<string, unknown>).KeyframeEffect;

        (globalThis as Record<string, unknown>).KeyframeEffect = class {
            target: Element;
            constructor(target: Element) {
                this.target = target;
            }
            getTiming() {
                return {};
            }
            getKeyframes() {
                return [];
            }
        };
        (globalThis as Record<string, unknown>).Animation = class {
            effect: unknown;
            onfinish: (() => void) | null = null;
            finished: Promise<void>;
            constructor(effect: unknown) {
                this.effect = effect;
                this.finished = new Promise<void>((resolve) => {
                    setTimeout(() => {
                        this.onfinish?.();
                        resolve();
                    }, 25);
                });
            }
            play() {}
            cancel() {}
            pause() {}
            commitStyles() {}
            addEventListener() {}
        };
        Element.prototype.animate = vi.fn().mockImplementation(() => {
            const anim: Record<string, unknown> = {
                cancel: vi.fn(),
                pause: vi.fn(),
                play: vi.fn(),
                commitStyles: vi.fn(),
                addEventListener: vi.fn(),
            };
            anim.finished = new Promise<void>((resolve) => {
                setTimeout(() => {
                    if (typeof anim.onfinish === 'function') (anim.onfinish as () => void)();
                    resolve();
                }, 25);
            });
            return anim;
        }) as unknown as typeof Element.prototype.animate;

        try {
            const ctrl = presetMotion('pop', el);
            // Synchronously hidden before DOMKeyframesResolver flushes on next rAF
            expect(el.style.opacity).toBe('0.001');

            ctrl.stop();
            expect(el.style.opacity).toBe('');

            const enterCtrl = playMotion(el, { opacity: [0.001, 1], scale: [0.94, 1] }, { duration: 0.02 });
            expect(el.style.opacity).toBe('0.001');
            await enterCtrl.finished;
            expect(el.style.opacity).toBe('');
        } finally {
            if (originalAnimate === undefined) {
                delete (Element.prototype as unknown as { animate?: unknown }).animate;
            } else {
                Element.prototype.animate = originalAnimate;
            }
            (globalThis as Record<string, unknown>).Animation = originalAnimation;
            (globalThis as Record<string, unknown>).KeyframeEffect = originalKeyframeEffect;
        }
    });

    it('launches distinct sequenceMotion targets together with resolved `at` delays so cards do not pop out one by one', async () => {
        const s1 = document.createElement('div');
        const s2 = document.createElement('div');
        const s3 = document.createElement('div');
        document.body.append(s1, s2, s3);

        const originalAnimate = Element.prototype.animate;
        const originalAnimation = (globalThis as Record<string, unknown>).Animation;
        const originalKeyframeEffect = (globalThis as Record<string, unknown>).KeyframeEffect;

        const recordedDelays = new Map<Element, number>();
        (globalThis as Record<string, unknown>).KeyframeEffect = class {
            target: Element;
            constructor(target: Element, _kf?: unknown, opts?: KeyframeAnimationOptions) {
                this.target = target;
                if (opts?.delay !== undefined) {
                    recordedDelays.set(target, Number(opts.delay));
                }
            }
            getTiming() {
                return {};
            }
            getKeyframes() {
                return [];
            }
        };
        (globalThis as Record<string, unknown>).Animation = class {
            effect: { target?: Element };
            onfinish: (() => void) | null = null;
            finished: Promise<void>;
            constructor(effect: { target?: Element }) {
                this.effect = effect;
                this.finished = new Promise<void>((resolve) => {
                    setTimeout(() => {
                        this.onfinish?.();
                        resolve();
                    }, 20);
                });
            }
            play() {}
            cancel() {}
            pause() {}
            commitStyles() {}
            addEventListener() {}
        };
        Element.prototype.animate = vi.fn().mockImplementation(function (this: Element, _kf: unknown, opts?: KeyframeAnimationOptions) {
            recordedDelays.set(this, Number(opts?.delay ?? 0));
            const anim: Record<string, unknown> = {
                cancel: vi.fn(),
                pause: vi.fn(),
                play: vi.fn(),
                commitStyles: vi.fn(),
                addEventListener: vi.fn(),
            };
            anim.finished = new Promise<void>((resolve) => {
                setTimeout(() => {
                    if (typeof anim.onfinish === 'function') (anim.onfinish as () => void)();
                    resolve();
                }, 20);
            });
            return anim;
        }) as unknown as typeof Element.prototype.animate;

        try {
            const seq = sequenceMotion([
                [s1, { opacity: [0.001, 1] }, { duration: 0.25, ease: 'outExpo' }],
                [s2, { opacity: [0.001, 1] }, { at: '-0.08', duration: 0.3, ease: 'outExpo' }],
                [s3, { opacity: [0.001, 1] }, { at: '+0.04', ...MOTION_SPRING.popover }],
            ]);

            // All distinct targets are primed synchronously on frame 0 so none sit at opacity:1 and flicker later.
            await Promise.resolve();
            expect(s1.style.opacity).toBe('0.001');
            expect(s2.style.opacity).toBe('0.001');
            expect(s3.style.opacity).toBe('0.001');

            await new Promise((r) => setTimeout(r, 40));
            expect(recordedDelays.get(s1)).toBeCloseTo(0, 0);
            expect(recordedDelays.get(s2)).toBeCloseTo(170, 0);
            expect(recordedDelays.get(s3)).toBeCloseTo(510, 0);

            await seq.finished;
            expect(s1.style.opacity).toBe('');
            expect(s2.style.opacity).toBe('');
            expect(s3.style.opacity).toBe('');
        } finally {
            if (originalAnimate === undefined) {
                delete (Element.prototype as unknown as { animate?: unknown }).animate;
            } else {
                Element.prototype.animate = originalAnimate;
            }
            (globalThis as Record<string, unknown>).Animation = originalAnimation;
            (globalThis as Record<string, unknown>).KeyframeEffect = originalKeyframeEffect;
        }
    });

    it('animateTableBody runs once per tbody, respects opt-out attribute, and replays only when forced', async () => {
        const table = document.createElement('table');
        const tbody = document.createElement('tbody');
        table.appendChild(tbody);
        document.body.appendChild(table);

        const originalAnimate = Element.prototype.animate;
        const originalAnimation = (globalThis as Record<string, unknown>).Animation;
        const originalKeyframeEffect = (globalThis as Record<string, unknown>).KeyframeEffect;

        let animCalls = 0;
        (globalThis as Record<string, unknown>).KeyframeEffect = class {
            target: Element;
            constructor(target: Element) {
                this.target = target;
            }
            getTiming() {
                return {};
            }
            getKeyframes() {
                return [];
            }
        };
        (globalThis as Record<string, unknown>).Animation = class {
            effect: unknown;
            onfinish: (() => void) | null = null;
            finished = new Promise<void>((resolve) => {
                setTimeout(() => {
                    this.onfinish?.();
                    resolve();
                }, 15);
            });
            constructor(effect: unknown) {
                animCalls += 1;
                this.effect = effect;
            }
            play() {}
            cancel() {}
            pause() {}
            commitStyles() {}
            addEventListener() {}
        };
        Element.prototype.animate = vi.fn().mockImplementation(() => {
            animCalls += 1;
            const anim: Record<string, unknown> = {
                cancel: vi.fn(),
                pause: vi.fn(),
                play: vi.fn(),
                commitStyles: vi.fn(),
                addEventListener: vi.fn(),
            };
            anim.finished = new Promise<void>((resolve) => {
                setTimeout(() => {
                    if (typeof anim.onfinish === 'function') (anim.onfinish as () => void)();
                    resolve();
                }, 15);
            });
            return anim;
        }) as unknown as typeof Element.prototype.animate;

        try {
            const first = animateTableBody(tbody);
            expect(first).toBeTruthy();
            expect(tbody.style.opacity).toBe('0.001');
            await first?.finished;
            expect(tbody.style.opacity).toBe('');

            // Repeated init/morph call without force must be a no-op
            expect(animateTableBody(tbody)).toBeNull();

            // Page change uses force: true
            const forced = animateTableBody(tbody, { force: true });
            expect(forced).toBeTruthy();
            await forced?.finished;
            expect(animCalls).toBeGreaterThanOrEqual(2);

            // Opt-out via vibe:table:animation="false"
            table.setAttribute('vibe:table:animation', 'false');
            expect(animateTableBody(tbody, { force: true })).toBeNull();
        } finally {
            if (originalAnimate === undefined) {
                delete (Element.prototype as unknown as { animate?: unknown }).animate;
            } else {
                Element.prototype.animate = originalAnimate;
            }
            (globalThis as Record<string, unknown>).Animation = originalAnimation;
            (globalThis as Record<string, unknown>).KeyframeEffect = originalKeyframeEffect;
        }
    });
});
