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
});
