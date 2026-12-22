import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import {
    MOTION_EASE,
    MOTION_SPRING,
    VibeMotion,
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
        for (const alias of ['fadeIn', 'fadeUp', 'fadeDown', 'slideLeft', 'slideRight', 'zoomIn', 'zoomOut', 'blurIn', 'flipUp', 'popIn']) {
            expect(VibeMotion.preset(alias, box)).toBeTruthy();
        }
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

            animateSpy.mockClear();
            document.getElementById('docs-content')!.setAttribute('vibe:motion:page', 'false');
            VibeMotion.animatePage(document, { force: true });
            expect(animateSpy).not.toHaveBeenCalled();
            stop();
        } finally {
            Element.prototype.animate = originalAnimate;
        }
    });
});
