import * as React from 'react';
import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import {
    Highlight,
    ImageGallery,
    ImageLightbox,
    QrCode,
    Slider,
    SliderCaption,
    SliderFullscreen,
    SliderIndicators,
    SliderItem,
    SliderNext,
    SliderPrev,
    VibeImage,
} from '..';

describe('Batch 15: Image, Slider, QrCode & Highlight React parity', () => {
    it('aligns VibeImage, ImageGallery, and ImageLightbox with optimize-image-priority, fallback="none", standalone zoom, and forwardRef', () => {
        const galleryRef = React.createRef<HTMLDivElement>();
        const imgRef = React.createRef<HTMLImageElement>();
        const heroRef = React.createRef<HTMLImageElement>();
        const lightboxRef = React.createRef<HTMLDialogElement>();

        expect(ImageGallery.displayName).toBe('ImageGallery');
        expect(ImageLightbox.displayName).toBe('ImageLightbox');
        expect(VibeImage.displayName).toBe('VibeImage');

        const { container } = render(
            <>
                <ImageGallery ref={galleryRef}>
                    <VibeImage ref={imgRef} src="/lazy.jpg" alt="Lazy Photo" zoom aspect="4/3" />
                    <VibeImage ref={heroRef} src="/hero.jpg" alt="Hero Banner" priority />
                    <VibeImage src="/solo.jpg" alt="Solo Preview" zoom standalone zoomIcon={false} />
                    <VibeImage src="" alt="No Fallback" fallback="none" />
                </ImageGallery>
                <ImageLightbox ref={lightboxRef} open={false} src="/modal.jpg" alt="Direct Modal" />
            </>,
        );

        expect(galleryRef.current).toBeInstanceOf(HTMLDivElement);
        expect(imgRef.current).toBeInstanceOf(HTMLImageElement);
        expect(heroRef.current).toBeInstanceOf(HTMLImageElement);
        expect(lightboxRef.current).toBeInstanceOf(HTMLDialogElement);

        expect(imgRef.current).toHaveAttribute('loading', 'lazy');
        expect(imgRef.current).toHaveAttribute('decoding', 'async');
        expect(imgRef.current).not.toHaveAttribute('fetchpriority');
        expect(heroRef.current).toHaveAttribute('loading', 'eager');
        expect(heroRef.current).toHaveAttribute('fetchpriority', 'high');
        const figures = container.querySelectorAll('figure');
        expect(figures).toHaveLength(4);
        expect(container.querySelectorAll('figure > div > img')).toHaveLength(3); // 4th image uses fallback="none" and omits fallback img
        expect(figures[3].querySelector('img')).toBeNull();

        // Keyboard activation when zoomIcon is false on standalone image opens its own lightbox
        const soloTrigger = screen.getByRole('button', { name: 'Zoom image: Solo Preview' });
        fireEvent.keyDown(soloTrigger, { key: 'Enter' });
        const openDialog = screen.getByRole('dialog', { name: 'Solo Preview' });
        expect(openDialog).toBeInTheDocument();
        expect(openDialog.querySelector('[aria-label="Next image"]')).toBeNull();

        // Plain scroll does not zoom; Ctrl+scroll zooms in/out cleanly
        fireEvent.wheel(openDialog, { deltaY: -120 });
        expect(openDialog).toHaveTextContent('100%');
        fireEvent.wheel(openDialog, { deltaY: -120, ctrlKey: true });
        expect(openDialog).toHaveTextContent('125%');
        fireEvent.wheel(openDialog, { deltaY: 120, ctrlKey: true });
        expect(openDialog).toHaveTextContent('100%');
    });

    it('downloads cross-origin lightbox images via CORS/proxy blob without redirecting current tab', async () => {
        const remoteSrc = 'https://s3.teknovate.co.id/pos/public/products/matcha-latte.jpg';
        const originalFetch = globalThis.fetch;
        const originalCreateObjectURL = URL.createObjectURL;
        const originalRevokeObjectURL = URL.revokeObjectURL;

        const fakeBlob = new Blob(['image-bytes'], { type: 'image/jpeg' });
        const fetchMock = vi
            .fn()
            .mockRejectedValueOnce(new TypeError('CORS blocked'))
            .mockResolvedValueOnce(
                new Response(fakeBlob, {
                    status: 200,
                    headers: { 'Content-Type': 'image/jpeg' },
                }),
            );

        globalThis.fetch = fetchMock as typeof fetch;
        URL.createObjectURL = vi.fn(() => 'blob:http://localhost/downloaded-matcha');
        URL.revokeObjectURL = vi.fn();

        const clickedLinks: Array<{ href: string; download: string; target: string }> = [];
        const anchorClickSpy = vi.spyOn(HTMLAnchorElement.prototype, 'click').mockImplementation(function (this: HTMLAnchorElement) {
            clickedLinks.push({ href: this.href, download: this.download, target: this.target });
        });

        try {
            render(<ImageLightbox open src={remoteSrc} alt="Matcha Latte" />);
            fireEvent.click(screen.getByRole('button', { name: 'Download image' }));

            await waitFor(() => {
                expect(clickedLinks).toHaveLength(1);
            });

            expect(fetchMock).toHaveBeenNthCalledWith(1, remoteSrc, {
                mode: 'cors',
                credentials: 'omit',
                cache: 'no-store',
            });
            expect(fetchMock).toHaveBeenNthCalledWith(
                2,
                `/vibe-api/media/download?url=${encodeURIComponent(remoteSrc)}&name=matcha-latte`,
                { credentials: 'same-origin' },
            );
            expect(clickedLinks[0].href).toBe('blob:http://localhost/downloaded-matcha');
            expect(clickedLinks[0].download).toBe('matcha-latte.jpg');
            expect(clickedLinks[0].target).toBe('');
        } finally {
            anchorClickSpy.mockRestore();
            globalThis.fetch = originalFetch;
            URL.createObjectURL = originalCreateObjectURL;
            URL.revokeObjectURL = originalRevokeObjectURL;
        }
    });

    it('aligns Slider DOM order, group labels, off-screen fetchpriority="low", polite status region, and disabled-control focus redirection', () => {
        const sliderRef = React.createRef<HTMLElement>();
        const itemRef = React.createRef<HTMLDivElement>();
        const captionRef = React.createRef<HTMLDivElement>();

        expect(Slider.displayName).toBe('Slider');
        expect(SliderItem.displayName).toBe('SliderItem');
        expect(SliderCaption.displayName).toBe('SliderCaption');
        expect(SliderPrev.displayName).toBe('SliderPrev');
        expect(SliderNext.displayName).toBe('SliderNext');
        expect(SliderFullscreen.displayName).toBe('SliderFullscreen');
        expect(SliderIndicators.displayName).toBe('SliderIndicators');

        const { container } = render(
            <>
                <Slider ref={sliderRef} label="Showcase" loop={false} aspect="16/9">
                    <SliderItem ref={itemRef} src="/s1.jpg" alt="First slide" />
                    <SliderItem src="/s2.jpg" alt="Second slide" />
                    <SliderItem src="/s3.jpg" alt="Third slide" />
                </Slider>
                <SliderCaption ref={captionRef}>Caption check</SliderCaption>
            </>,
        );

        expect(sliderRef.current).toBeInstanceOf(HTMLElement);
        expect(itemRef.current).toBeInstanceOf(HTMLDivElement);
        expect(captionRef.current).toBeInstanceOf(HTMLDivElement);

        const prevBtn = screen.getByRole('button', { name: 'Previous slide' });
        const nextBtn = screen.getByRole('button', { name: 'Next slide' });
        const track = container.querySelector('.vibe-slider-track')!;
        expect(track).toHaveAttribute('role', 'group');
        expect(track).toHaveAttribute('tabindex', '0');
        expect(prevBtn.compareDocumentPosition(track) & Node.DOCUMENT_POSITION_FOLLOWING).toBeTruthy();

        const slides = container.querySelectorAll('[aria-roledescription="slide"]');
        expect(slides[0]).toHaveAttribute('role', 'group');
        expect(slides[0]).toHaveAttribute('aria-label', 'Slide 1 of 3');

        // Off-screen carousel images get fetchpriority="low" per optimize-image-priority
        const slideImgs = Array.from(track.querySelectorAll('img'));
        expect(slideImgs[0]).not.toHaveAttribute('fetchpriority');
        expect(slideImgs[1]).toHaveAttribute('fetchpriority', 'low');

        // Indicators use <nav> and 24x24px minimum target sizing
        const nav = screen.getByRole('navigation', { name: 'Choose a slide' });
        expect(nav).toBeInTheDocument();
        expect(nav.querySelector('.vibe-slider-indicator-btn')?.className).toContain('min-w-6 min-h-6');

        // Live region is silent on mount and updates on slide change
        const status = container.querySelector('p[role="status"][aria-live="polite"]')!;
        expect(status.textContent).toBe('');

        nextBtn.focus();
        fireEvent.click(nextBtn);
        expect(status.textContent).toBe('Slide 2 of 3');

        // Reaching final slide redirects focus from now-disabled Next button to Prev button
        fireEvent.click(nextBtn);
        expect(nextBtn).toBeDisabled();
        expect(document.activeElement).toBe(prevBtn);
    });

    it('forwards custom rounded utilities on Slider to viewport and track even with flush variant', () => {
        const { container } = render(
            <Slider label="Rounded showcase" variant="flush" className="rounded-3xl md:rounded-[28px] border">
                <SliderItem src="/s1.jpg" alt="First slide" />
            </Slider>,
        );

        const root = container.querySelector('.vibe-slider')!;
        const viewport = container.querySelector('.vibe-slider-viewport')!;
        const track = container.querySelector('.vibe-slider-track')!;

        expect(root.className).toContain('vibe-slider-flush');
        expect(root.className).toContain('vibe-slider-custom-radius');
        expect(root.className).toContain('rounded-3xl');
        expect(viewport.className).toContain('overflow-hidden');
        expect(viewport.className).toContain('rounded-3xl');
        expect(viewport.className).toContain('md:rounded-[28px]');
        expect(track.className).toContain('rounded-3xl');
        expect(track.className).toContain('md:rounded-[28px]');

        const { container: bannerContainer } = render(
            <Slider
                label="Flush banner"
                variant="flush"
                cols={1}
                gap="none"
                controlsPosition="inside"
                indicators="pills"
                indicatorsPosition="bottom-inside"
                className="rounded-2xl border h-50"
            >
                <SliderItem src="/banner.jpg" alt="Banner 1" />
                <SliderItem src="/banner-2.jpg" alt="Banner 2" />
            </Slider>,
        );

        const bannerRoot = bannerContainer.querySelector('.vibe-slider')!;
        const bannerViewport = bannerContainer.querySelector('.vibe-slider-viewport')!;
        const activeBannerIndicator = bannerContainer.querySelector('.vibe-slider-indicator-btn span')!;
        expect(bannerRoot.className).toContain('vibe-slider-has-height');
        expect(bannerRoot.className).toContain('vibe-slider-root-clip');
        expect(bannerRoot.className).toContain('overflow-hidden');
        expect(bannerRoot.className).not.toContain('vibe-slider-custom-radius');
        expect(bannerViewport.className).not.toContain('overflow-hidden');
        expect(activeBannerIndicator.className).toContain('bg-white');
        expect(activeBannerIndicator.className).not.toContain('bg-primary');

        const bannerPrevBtn = bannerContainer.querySelector('[data-vibe-slider-control="prev"]')!;
        const bannerNextBtn = bannerContainer.querySelector('[data-vibe-slider-control="next"]')!;
        expect(bannerPrevBtn.className).toContain('bg-black/40');
        expect(bannerPrevBtn.className).toContain('backdrop-blur-md');
        expect(bannerNextBtn.className).toContain('border-white/15');
    });

    it('aligns QrCode forwardRef, SVG role="img", stable Copy aria-label, and polite copy status region', async () => {
        const qrRef = React.createRef<HTMLDivElement>();
        expect(QrCode.displayName).toBe('QrCode');

        const writeText = vi.fn().mockResolvedValue(undefined);
        Object.assign(navigator, { clipboard: { writeText } });

        const { container } = render(
            <QrCode ref={qrRef} value="https://vibeui.dev" label="Docs QR" downloadable copyable />,
        );

        expect(qrRef.current).toBeInstanceOf(HTMLDivElement);
        expect(screen.getByRole('img', { name: 'Docs QR' })).toBeInTheDocument();

        const copyBtn = screen.getByRole('button', { name: 'Copy Value' });
        fireEvent.click(copyBtn);

        await waitFor(() => {
            expect(writeText).toHaveBeenCalledWith('https://vibeui.dev');
            const status = container.querySelector('[role="status"][aria-live="polite"]');
            expect(status).toHaveTextContent('Copied!');
        });
        expect(copyBtn).toHaveAttribute('aria-label', 'Copy Value');
    });

    it('aligns Highlight forwardRef, stable Copy aria-label, polite status announcement, icon="file", and focus-visible rings', async () => {
        const hlRef = React.createRef<HTMLDivElement>();
        expect(Highlight.displayName).toBe('Highlight');

        const writeText = vi.fn().mockResolvedValue(undefined);
        Object.assign(navigator, { clipboard: { writeText } });

        const { container } = render(
            <Highlight ref={hlRef} language="php" title="routes/web.php" icon="file" lineNumbers code="Route::get('/', fn () => 'ok');" />,
        );

        expect(hlRef.current).toBeInstanceOf(HTMLDivElement);
        expect(container.querySelector('.vibe-highlight-gutter')).toHaveAttribute('aria-hidden', 'true');
        expect(container.querySelector('pre')?.className).toContain('focus-visible:ring-2');

        const copyBtn = screen.getByRole('button', { name: 'Copy routes/web.php' });
        expect(copyBtn.className).toContain('focus-visible:ring-2');
        fireEvent.click(copyBtn);

        await waitFor(() => {
            expect(writeText).toHaveBeenCalledWith("Route::get('/', fn () => 'ok');");
            const status = container.querySelector('[role="status"][aria-live="polite"]');
            expect(status).toHaveTextContent('Copied!');
        });
        expect(copyBtn).toHaveAttribute('aria-label', 'Copy routes/web.php');
    });

    it('synchronizes React Slider CSS-order loop parking, visual Next/Prev stepping, and indicator jumps without jumping back', () => {
        const prevCssSupports = globalThis.CSS?.supports;
        Object.defineProperty(globalThis, 'CSS', {
            configurable: true,
            value: { supports: () => false },
        });
        const origScrollend = (window as unknown as Record<string, unknown>).onscrollend;
        (window as unknown as Record<string, unknown>).onscrollend = null;
        const origMatchMedia = window.matchMedia;
        window.matchMedia = vi.fn().mockReturnValue({ matches: false }) as typeof window.matchMedia;

        const computeOrder3 = (idx: number, total: number, curStr: string): number => {
            const cur = Number.parseInt(curStr, 10);
            if (Number.isNaN(cur)) return 0;
            if (idx === 0) return Math.max(0, Math.min(1, cur - (total - 2)));
            if (idx === total - 1) return -Math.max(0, Math.min(1, 1 - cur));
            return 0;
        };

        const origGetBoundingClientRect = HTMLElement.prototype.getBoundingClientRect;
        const origScrollTo = HTMLElement.prototype.scrollTo;
        const origGetComputedStyle = window.getComputedStyle;
        const origClientHeightDesc = Object.getOwnPropertyDescriptor(HTMLElement.prototype, 'clientHeight');
        const origScrollHeightDesc = Object.getOwnPropertyDescriptor(HTMLElement.prototype, 'scrollHeight');

        Object.defineProperty(HTMLElement.prototype, 'clientHeight', {
            configurable: true,
            get() {
                return (this as HTMLElement).classList?.contains('vibe-slider-track') ? 256 : 0;
            },
        });
        Object.defineProperty(HTMLElement.prototype, 'scrollHeight', {
            configurable: true,
            get() {
                return (this as HTMLElement).classList?.contains('vibe-slider-track') ? 800 : 0;
            },
        });
        HTMLElement.prototype.scrollTo = function (this: HTMLElement, opts?: ScrollToOptions) {
            if (typeof opts?.top === 'number') {
                this.scrollTop = opts.top;
            }
            if (typeof opts?.left === 'number') {
                this.scrollLeft = opts.left;
            }
        } as typeof HTMLElement.prototype.scrollTo;
        HTMLElement.prototype.getBoundingClientRect = function () {
            if (this.classList?.contains('vibe-slider-track')) {
                return { left: 0, right: 400, top: 0, bottom: 256, width: 400, height: 256 } as DOMRect;
            }
            if (this.getAttribute('aria-roledescription') === 'slide' && this.parentElement) {
                const track = this.parentElement;
                const siblings = Array.from(track.children) as HTMLElement[];
                const curStr = track.style.getPropertyValue('--current');
                const visual = siblings.slice().sort((a, b) => {
                    const oa = computeOrder3(siblings.indexOf(a), siblings.length, curStr);
                    const ob = computeOrder3(siblings.indexOf(b), siblings.length, curStr);
                    return oa !== ob ? oa - ob : siblings.indexOf(a) - siblings.indexOf(b);
                });
                const vPos = visual.indexOf(this);
                const top = vPos * 272 - track.scrollTop;
                return { left: 0, right: 400, top, bottom: top + 256, width: 400, height: 256 } as DOMRect;
            }
            return origGetBoundingClientRect.call(this);
        };
        const spyComputedStyle = vi.spyOn(window, 'getComputedStyle').mockImplementation((el: Element) => {
            const htmlEl = el as HTMLElement;
            if (htmlEl.getAttribute?.('aria-roledescription') === 'slide' && htmlEl.parentElement) {
                const track = htmlEl.parentElement;
                const siblings = Array.from(track.children) as HTMLElement[];
                const idx = siblings.indexOf(htmlEl);
                const order = String(computeOrder3(idx, siblings.length, track.style.getPropertyValue('--current')));
                return {
                    direction: 'ltr',
                    order,
                    getPropertyValue: (p: string) => htmlEl.style.getPropertyValue(p),
                } as CSSStyleDeclaration;
            }
            return origGetComputedStyle(el);
        });

        try {
            const { container } = render(
                <Slider orientation="vertical" loop indicators="bars" controlsPosition="top-right" label="Vertical loop">
                    <SliderItem title="Step 1" />
                    <SliderItem title="Step 2" />
                    <SliderItem title="Step 3" />
                </Slider>,
            );

            const track = container.querySelector('.vibe-slider-track') as HTMLDivElement;
            const prevBtn = screen.getByRole('button', { name: 'Previous slide' });
            const nextBtn = screen.getByRole('button', { name: 'Next slide' });
            const bar1 = screen.getByRole('button', { name: 'Go to slide 1' });
            const bar2 = screen.getByRole('button', { name: 'Go to slide 2' });
            const bar3 = screen.getByRole('button', { name: 'Go to slide 3' });

            // On mount, Slide 2 parks before Slide 0 and track centers on Slide 0 (scrollTop = 272)
            expect(track.style.getPropertyValue('--current')).toBe('0');
            expect(track.scrollTop).toBe(272);
            expect(bar1).toHaveAttribute('aria-current', 'true');

            // Step forward: 0 -> 1 -> 2 -> 0
            fireEvent.click(nextBtn);
            expect(bar2).toHaveAttribute('aria-current', 'true');
            expect(track.scrollTop).toBe(544);
            fireEvent(track, new Event('scrollend'));
            expect(track.style.getPropertyValue('--current')).toBe('1');
            expect(track.scrollTop).toBe(272);

            fireEvent.click(nextBtn);
            expect(bar3).toHaveAttribute('aria-current', 'true');
            expect(track.scrollTop).toBe(544);
            fireEvent(track, new Event('scrollend'));
            expect(track.style.getPropertyValue('--current')).toBe('2');
            expect(track.scrollTop).toBe(272);

            fireEvent.click(nextBtn);
            expect(bar1).toHaveAttribute('aria-current', 'true');
            expect(track.scrollTop).toBe(544);
            fireEvent(track, new Event('scrollend'));
            expect(track.style.getPropertyValue('--current')).toBe('0');
            expect(track.scrollTop).toBe(272);

            // Indicator jump 0 -> 2 restores DOM order with delta compensation (272 -> 0), then scrolls to 544 & re-parks at 2
            track.scrollTo = ((opts?: ScrollToOptions) => {
                // Simulate mid-flight then settle
                if (typeof opts?.top === 'number') track.scrollTop = opts.top;
            }) as typeof track.scrollTo;
            fireEvent.click(bar3);
            expect(bar3).toHaveAttribute('aria-current', 'true');
            expect(track.scrollTop).toBe(544);
            fireEvent(track, new Event('scrollend'));
            expect(track.style.getPropertyValue('--current')).toBe('2');
            expect(track.scrollTop).toBe(272);
            expect(bar3).toHaveAttribute('aria-current', 'true');

            // Prev from 2 -> 1 -> 0 -> wraps to 2
            fireEvent.click(prevBtn);
            expect(bar2).toHaveAttribute('aria-current', 'true');
            fireEvent(track, new Event('scrollend'));
            expect(track.style.getPropertyValue('--current')).toBe('1');

            fireEvent.click(prevBtn);
            expect(bar1).toHaveAttribute('aria-current', 'true');
            fireEvent(track, new Event('scrollend'));
            expect(track.style.getPropertyValue('--current')).toBe('0');

            fireEvent.click(prevBtn);
            expect(bar3).toHaveAttribute('aria-current', 'true');
            fireEvent(track, new Event('scrollend'));
            expect(track.style.getPropertyValue('--current')).toBe('2');
        } finally {
            spyComputedStyle.mockRestore();
            HTMLElement.prototype.getBoundingClientRect = origGetBoundingClientRect;
            HTMLElement.prototype.scrollTo = origScrollTo;
            if (origClientHeightDesc) Object.defineProperty(HTMLElement.prototype, 'clientHeight', origClientHeightDesc);
            if (origScrollHeightDesc) Object.defineProperty(HTMLElement.prototype, 'scrollHeight', origScrollHeightDesc);
            window.matchMedia = origMatchMedia;
            (window as unknown as Record<string, unknown>).onscrollend = origScrollend;
            if (prevCssSupports) {
                Object.defineProperty(globalThis, 'CSS', {
                    configurable: true,
                    value: { supports: prevCssSupports },
                });
            }
        }
    });
});
