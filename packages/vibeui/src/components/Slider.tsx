import * as React from 'react';
import { cn } from '../lib/cn';

export type SliderVariant = 'default' | 'card' | 'flush' | 'elevated' | 'muted';
export type SliderGap = 'none' | 'xs' | 'sm' | 'md' | 'lg';

export interface SliderProps extends React.HTMLAttributes<HTMLElement> {
    label?: string;
    cols?: 1 | 2 | 3 | 4;
    gap?: SliderGap;
    variant?: SliderVariant;
    loop?: boolean;
    autoplay?: boolean | number;
    controls?: boolean | 'hover';
    markers?: boolean;
    children: React.ReactNode;
}

const SLIDER_GAPS: Record<SliderGap, string> = {
    none: '0px',
    xs: '0.5rem',
    sm: '0.75rem',
    md: '1rem',
    lg: '1.5rem',
};

const SLIDER_VARIANTS: Record<SliderVariant, string> = {
    default: '',
    card: 'vibe-slider-surface bg-card border border-border p-3 shadow-xs',
    flush: 'vibe-slider-flush',
    elevated: 'vibe-slider-surface bg-card border border-border/80 p-3 shadow-md',
    muted: 'vibe-slider-surface bg-muted/50 border border-border/60 p-3',
};

export function Slider({
    label = 'Carousel showcase',
    cols = 1,
    gap = 'md',
    variant = 'default',
    loop = true,
    autoplay = false,
    controls = true,
    markers = true,
    className,
    children,
    ...props
}: SliderProps) {
    const trackRef = React.useRef<HTMLDivElement | null>(null);
    const items = React.Children.toArray(children);
    const total = items.length;
    const [activeIndex, setActiveIndex] = React.useState(0);
    const [paused, setPaused] = React.useState(false);

    const scrollToSlide = React.useCallback(
        (nextIndex: number) => {
            if (total === 0) return;
            const resolved = loop ? (nextIndex + total) % total : Math.max(0, Math.min(total - 1, nextIndex));
            setActiveIndex(resolved);
            const track = trackRef.current;
            const slide = track?.children[resolved] as HTMLElement | undefined;
            if (track && slide) {
                track.scrollTo({
                    left: slide.offsetLeft,
                    behavior:
                        typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches
                            ? 'auto'
                            : 'smooth',
                });
            }
        },
        [loop, total],
    );

    React.useEffect(() => {
        if (!autoplay || paused || total <= 1) return;
        const interval = typeof autoplay === 'number' ? autoplay : 4000;
        const id = window.setInterval(() => {
            scrollToSlide(activeIndex + 1);
        }, interval);
        return () => window.clearInterval(id);
    }, [activeIndex, autoplay, paused, scrollToSlide, total]);

    const handleScroll = () => {
        const track = trackRef.current;
        if (!track || total === 0) return;
        const childrenArr = Array.from(track.children) as HTMLElement[];
        let bestIdx = 0;
        let bestDist = Number.POSITIVE_INFINITY;
        childrenArr.forEach((child, idx) => {
            const dist = Math.abs(child.offsetLeft - track.scrollLeft);
            if (dist < bestDist) {
                bestDist = dist;
                bestIdx = idx;
            }
        });
        if (bestIdx !== activeIndex) setActiveIndex(bestIdx);
    };

    return (
        <section
            role="region"
            aria-roledescription="carousel"
            aria-label={label}
            onMouseEnter={() => setPaused(true)}
            onMouseLeave={() => setPaused(false)}
            onFocus={() => setPaused(true)}
            onBlur={(e) => {
                if (!e.currentTarget.contains(e.relatedTarget as Node | null)) setPaused(false);
            }}
            className={cn(
                'vibe-slider group/slider relative w-full space-y-3',
                SLIDER_VARIANTS[variant] ?? SLIDER_VARIANTS.default,
                className,
            )}
            {...props}
        >
            <div className="vibe-slider-viewport relative overflow-hidden">
                <div
                    ref={trackRef}
                    tabIndex={0}
                    role="group"
                    aria-label="Slides"
                    onScroll={handleScroll}
                    style={
                        {
                            '--vibe-slider-cols': String(cols),
                            '--vibe-slider-gap': SLIDER_GAPS[gap] ?? '1rem',
                        } as React.CSSProperties
                    }
                    className="vibe-slider-track focus:outline-none"
                >
                    {items.map((child, idx) => (
                        <div
                            key={idx}
                            role="group"
                            aria-roledescription="slide"
                            aria-label={`${idx + 1} of ${total}`}
                            className="vibe-slider-item"
                        >
                            {child}
                        </div>
                    ))}
                </div>

                {controls && total > 1 ? (
                    <div
                        className={cn(
                            'pointer-events-none absolute inset-y-0 inset-x-2 flex items-center justify-between transition-opacity',
                            controls === 'hover' ? 'opacity-0 group-hover/slider:opacity-100 focus-within:opacity-100' : 'opacity-100',
                        )}
                    >
                        <button
                            type="button"
                            aria-label="Previous slide"
                            disabled={!loop && activeIndex === 0}
                            onClick={() => scrollToSlide(activeIndex - 1)}
                            className="pointer-events-auto inline-flex size-8 items-center justify-center rounded-full bg-background/90 border border-border text-foreground shadow-sm hover:bg-background cursor-pointer disabled:opacity-35 disabled:pointer-events-none touch-manipulation"
                        >
                            ‹
                        </button>
                        <button
                            type="button"
                            aria-label="Next slide"
                            disabled={!loop && activeIndex >= total - 1}
                            onClick={() => scrollToSlide(activeIndex + 1)}
                            className="pointer-events-auto inline-flex size-8 items-center justify-center rounded-full bg-background/90 border border-border text-foreground shadow-sm hover:bg-background cursor-pointer disabled:opacity-35 disabled:pointer-events-none touch-manipulation"
                        >
                            ›
                        </button>
                    </div>
                ) : null}
            </div>

            {markers && total > 1 ? (
                <div className="flex items-center justify-center gap-2">
                    {autoplay ? (
                        <button
                            type="button"
                            onClick={() => setPaused((p) => !p)}
                            aria-label={paused ? 'Play carousel' : 'Pause carousel'}
                            className="inline-flex size-6 items-center justify-center rounded-md border border-border bg-card text-[11px] text-muted-foreground hover:text-foreground cursor-pointer"
                        >
                            {paused ? '▶' : '⏸'}
                        </button>
                    ) : null}
                    <nav aria-label="Choose slide" className="flex items-center gap-1.5">
                        {items.map((_, idx) => (
                            <button
                                key={idx}
                                type="button"
                                aria-label={`Go to slide ${idx + 1}`}
                                aria-current={idx === activeIndex ? 'true' : undefined}
                                onClick={() => scrollToSlide(idx)}
                                className={cn(
                                    'relative size-2 rounded-full transition-all cursor-pointer before:content-[""] before:absolute before:-inset-2',
                                    idx === activeIndex
                                        ? 'w-5 bg-primary ring-1 ring-primary/30'
                                        : 'bg-muted-foreground/35 hover:bg-muted-foreground/60',
                                )}
                            />
                        ))}
                    </nav>
                </div>
            ) : null}

            <p className="sr-only" role="status" aria-live="polite">
                {`Slide ${activeIndex + 1} of ${total}`}
            </p>
        </section>
    );
}
