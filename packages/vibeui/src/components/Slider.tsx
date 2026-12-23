import React, {
    createContext,
    useCallback,
    useContext,
    useEffect,
    useId,
    useMemo,
    useRef,
    useState,
} from 'react';
import { cn } from '../lib/cn';

export type SliderVariant = 'default' | 'card' | 'flush' | 'elevated' | 'muted';
export type SliderGap = 'none' | 'xs' | 'sm' | 'md' | 'lg' | 'xl';
export type SliderEffect = 'slide' | 'fade' | 'zoom-fade' | 'slide-up' | 'ken-burns' | 'scale' | 'coverflow' | 'lift';
export type SliderOrientation = 'horizontal' | 'vertical';
export type SliderAlign = 'start' | 'center' | 'end';
export type SliderSnap = 'mandatory' | 'proximity' | 'none';
export type SliderIndicatorMode = 'dots' | 'pills' | 'bars' | 'numbers' | 'fraction' | 'progress' | 'thumbnails' | 'none';
export type SliderIndicatorPosition = 'bottom' | 'bottom-inside' | 'inside' | 'top' | 'top-inside';
export type SliderIndicatorVariant = 'default' | 'primary' | 'light' | 'dark' | 'muted';
export type SliderControlsPosition = 'sides' | 'inside' | 'outside' | 'top-right' | 'bottom-right' | 'bottom-left' | 'bottom' | 'bottom-between';

export interface SliderResponsiveCols {
    base?: number;
    sm?: number;
    md?: number;
    lg?: number;
    xl?: number;
    '2xl'?: number;
}

export type SliderCols = number | 'auto' | SliderResponsiveCols;

export interface SliderThumbnailItem {
    src: string;
    alt?: string;
}

interface SlideMediaMeta {
    src: string;
    alt?: string;
    caption?: React.ReactNode;
}

interface SliderContextValue {
    id: string;
    activeIndex: number;
    totalSlides: number;
    visibleCols: number;
    isStacked: boolean;
    isVertical: boolean;
    isPlaying: boolean;
    canPrev: boolean;
    canNext: boolean;
    navStops: number[];
    activeStopIndex: number;
    fullscreen: boolean;
    aspect?: string;
    controlsPosition: SliderControlsPosition;
    indicators: SliderIndicatorMode;
    indicatorsPosition: SliderIndicatorPosition;
    indicatorVariant: SliderIndicatorVariant;
    thumbnails: SliderThumbnailItem[];
    goTo: (index: number, options?: { instant?: boolean; announce?: boolean; fromMarker?: boolean }) => void;
    prev: () => void;
    next: () => void;
    toggleAutoplay: () => void;
    openFullscreen: (index?: number) => void;
    registerSlideMedia: (index: number, meta: SlideMediaMeta | null) => void;
}

const SliderContext = createContext<SliderContextValue | null>(null);
const SlideIndexContext = createContext<number>(0);

export function useSlider() {
    const ctx = useContext(SliderContext);
    if (!ctx) {
        throw new Error('useSlider must be used inside <Slider>');
    }
    return ctx;
}

const STACKED_EFFECTS = new Set<SliderEffect>(['fade', 'zoom-fade', 'slide-up', 'ken-burns']);
const SCROLL_EFFECTS = new Set<SliderEffect>(['scale', 'coverflow', 'lift']);

const GAP_VALUES: Record<SliderGap, string> = {
    none: '0px',
    xs: '0.5rem',
    sm: '0.75rem',
    md: '1rem',
    lg: '1.5rem',
    xl: '2rem',
};

const VARIANT_CLASSES: Record<SliderVariant, string> = {
    default: '',
    card: 'vibe-slider-surface bg-card border border-border p-3 sm:p-4 shadow-2xs',
    flush: 'vibe-slider-flush rounded-none',
    elevated: 'vibe-slider-surface bg-card border border-border/80 p-3 sm:p-4 shadow-sm',
    muted: 'vibe-slider-surface bg-muted/40 border border-border/60 p-3 sm:p-4',
};

const ASPECT_CLASSES: Record<string, string> = {
    video: 'aspect-video',
    square: 'aspect-square',
    '4/3': 'aspect-[4/3]',
    '16/9': 'aspect-video',
    '3/2': 'aspect-[3/2]',
};

function resolveResponsiveCols(cols: SliderCols): {
    base: number;
    isAuto: boolean;
    vars: Record<string, string>;
} {
    if (cols === 'auto') {
        return { base: 1, isAuto: true, vars: {} };
    }
    if (typeof cols === 'number') {
        const clamped = Math.max(1, cols);
        return {
            base: clamped,
            isAuto: false,
            vars: { '--vibe-slider-cols': String(clamped) },
        };
    }
    const base = Math.max(1, cols.base ?? 1);
    const vars: Record<string, string> = {
        '--vibe-slider-cols': String(base),
    };
    if (cols.sm) vars['--vibe-slider-cols-sm'] = String(cols.sm);
    if (cols.md) vars['--vibe-slider-cols-md'] = String(cols.md);
    if (cols.lg) vars['--vibe-slider-cols-lg'] = String(cols.lg);
    if (cols.xl) vars['--vibe-slider-cols-xl'] = String(cols.xl);
    if (cols['2xl']) vars['--vibe-slider-cols-2xl'] = String(cols['2xl']);
    return { base, isAuto: false, vars };
}

function getEffectiveCols(cols: SliderCols, width: number): number {
    if (cols === 'auto') return 1;
    if (typeof cols === 'number') return Math.max(1, cols);
    let current = Math.max(1, cols.base ?? 1);
    if (width >= 640 && cols.sm) current = cols.sm;
    if (width >= 768 && cols.md) current = cols.md;
    if (width >= 1024 && cols.lg) current = cols.lg;
    if (width >= 1280 && cols.xl) current = cols.xl;
    if (width >= 1536 && cols['2xl']) current = cols['2xl'];
    return Math.max(1, current);
}

function extractRoundedClasses(cls?: string): string {
    if (!cls) return '';
    const matches = cls.match(
        /(?<=^|\s)(?:[a-zA-Z0-9\-_:!]+:)?!?rounded(?:-[a-zA-Z0-9\-_\/[\]().]+)?(?=\s|$)/g,
    );
    return matches ? matches.join(' ') : '';
}

function hasBoundedHeightClass(cls?: string): boolean {
    if (!cls) return false;
    return /(?<=^|\s)!?(?:max-)?h-(?!auto\b|fit\b|min\b|max\b)[a-zA-Z0-9\-_\/[\]().]+(?=\s|$)/.test(
        cls,
    );
}

export interface SliderItemConfig extends Omit<SliderItemProps, 'children' | 'id' | 'content'> {
    id?: string | number;
    key?: string | number;
    content?: React.ReactNode;
}

export interface SliderProps extends Omit<React.HTMLAttributes<HTMLElement>, 'onChange'> {
    /** Accessible region label */
    label?: string;
    /** Shorthand declarative items configuration */
    items?: SliderItemConfig[];
    /** Show autoplay play/pause button ('auto' shows when autoplay active) */
    playButton?: 'auto' | boolean | React.ReactNode;
    /** Columns per view: fixed count, `'auto'`, or responsive breakpoints */
    cols?: SliderCols;
    /** Gap between slides */
    gap?: SliderGap;
    /** Surface container style */
    variant?: SliderVariant;
    /** Transition or scroll-driven effect */
    effect?: SliderEffect;
    /** Track axis */
    orientation?: SliderOrientation;
    /** Track snap alignment */
    align?: SliderAlign;
    /** CSS scroll-snap behavior */
    snap?: SliderSnap;
    /** Horizontal peek padding CSS value (e.g. `'2rem'`) */
    peek?: string;
    /** Default aspect ratio propagated to SliderItem children */
    aspect?: string;
    /** Effect duration in ms */
    duration?: number;
    /** Slides per navigation step */
    step?: number | 'page';
    /** Controlled active index */
    value?: number;
    /** Initial slide index */
    defaultValue?: number;
    /** Initial slide index alias */
    initial?: number;
    /** Loop at track boundaries */
    loop?: boolean;
    /** Enable autoplay (ms or boolean defaulting to 4000ms) */
    autoplay?: boolean | number;
    /** Pause autoplay on pointer hover */
    pauseOnHover?: boolean;
    /** Pause autoplay on focus within */
    pauseOnFocus?: boolean;
    /** Controls visibility mode */
    controls?: boolean | 'hover' | 'always';
    /** Controls layout position */
    controlsPosition?: SliderControlsPosition;
    /** Indicator style (`false` or `'none'` hides) */
    indicators?: SliderIndicatorMode | boolean;
    /** Back-compat alias for toggling indicators */
    markers?: boolean;
    /** Indicator container position */
    indicatorsPosition?: SliderIndicatorPosition;
    /** Indicator color style */
    indicatorVariant?: SliderIndicatorVariant;
    /** Thumbnail sources for `indicators="thumbnails"` */
    thumbnails?: Array<string | SliderThumbnailItem>;
    /** Allow pointer drag scrolling */
    draggable?: boolean;
    /** Opt-in keyboard ArrowLeft/Right/Home/End navigation */
    keyboard?: boolean;
    /** Display slide counter badge */
    counter?: boolean;
    /** Enable fullscreen Top-Layer lightbox zoom */
    fullscreen?: boolean;
    /** Callback when active slide changes */
    onSlideChange?: (index: number) => void;
    children?: React.ReactNode;
}

const CONTROL_MARKER = Symbol('VibeSliderControlSlot');

function markControlSlot<T extends object>(Component: T, kind: string): T {
    (Component as unknown as Record<symbol, string>)[CONTROL_MARKER] = kind;
    return Component;
}

function getControlSlotKind(node: React.ReactNode): string | null {
    if (!React.isValidElement(node)) return null;
    const type = node.type as unknown as Record<symbol, string> | string;
    if (typeof type === 'object' || typeof type === 'function') {
        return (type as Record<symbol, string>)[CONTROL_MARKER] ?? null;
    }
    return null;
}

export interface SliderItemProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    src?: string;
    previewSrc?: string;
    alt?: string;
    imgClassName?: string;
    video?: string;
    poster?: string;
    videoType?: string;
    muted?: boolean;
    loopVideo?: boolean;
    videoControls?: boolean;
    autoplayVideo?: boolean;
    playsinline?: boolean;
    videoWidth?: number;
    videoHeight?: number;
    trackSrc?: string;
    trackLabel?: string;
    trackSrclang?: string;
    videoClassName?: string;
    lazy?: boolean;
    priority?: boolean;
    title?: React.ReactNode;
    subtitle?: React.ReactNode;
    description?: React.ReactNode;
    badge?: React.ReactNode;
    badgeVariant?: 'primary' | 'secondary' | 'success' | 'warning' | 'destructive';
    textPosition?: 'overlay-bottom' | 'overlay-center' | 'overlay-top' | 'card' | 'none';
    textAlign?: 'left' | 'center' | 'right';
    scrim?: boolean;
    href?: string;
    contentClassName?: string;
    overlayClassName?: string;
    titleClassName?: string;
    descriptionClassName?: string;
    caption?: React.ReactNode;
    thumbnail?: string;
    fullscreenSrc?: string;
    aspectRatio?: 'video' | 'square' | '4/3' | '16/9' | '3/2' | string;
    children?: React.ReactNode;
}

const SLIDE_BADGE_CLASSES: Record<NonNullable<SliderItemProps['badgeVariant']>, string> = {
    primary: 'bg-primary text-primary-foreground',
    secondary: 'bg-secondary text-secondary-foreground',
    success: 'bg-success text-success-foreground',
    warning: 'bg-warning text-warning-foreground',
    destructive: 'bg-destructive text-destructive-foreground',
};

export const SliderItem = React.forwardRef<HTMLDivElement, SliderItemProps>(
    (
        {
            src,
            previewSrc,
            alt = '',
            imgClassName,
            video,
            poster,
            videoType,
            muted = true,
            loopVideo = true,
            videoControls = false,
            autoplayVideo = true,
            playsinline = true,
            videoWidth = 1280,
            videoHeight = 720,
            trackSrc,
            trackLabel = 'Captions',
            trackSrclang = 'en',
            videoClassName,
            lazy = true,
            priority = false,
            title,
            subtitle,
            description,
            badge,
            badgeVariant = 'primary',
            textPosition = 'overlay-bottom',
            textAlign = 'left',
            scrim = false,
            href,
            contentClassName,
            overlayClassName,
            titleClassName,
            descriptionClassName,
            caption,
            thumbnail,
            fullscreenSrc,
            aspectRatio,
            className,
            children,
            ...props
        },
        forwardedRef,
    ) => {
        const {
            activeIndex,
            totalSlides,
            visibleCols,
            isStacked,
            fullscreen,
            aspect: contextAspect,
            openFullscreen,
            registerSlideMedia,
        } = useSlider();
        const index = useContext(SlideIndexContext);
        const itemRef = useRef<HTMLDivElement>(null);

        const setItemRef = useCallback(
            (node: HTMLDivElement | null) => {
                (itemRef as React.MutableRefObject<HTMLDivElement | null>).current = node;
                if (typeof forwardedRef === 'function') {
                    forwardedRef(node);
                } else if (forwardedRef && typeof forwardedRef === 'object') {
                    (forwardedRef as React.MutableRefObject<HTMLDivElement | null>).current = node;
                }
            },
            [forwardedRef],
        );

        const resolvedThumb = thumbnail ?? poster ?? previewSrc ?? src;
        const resolvedFullscreen = fullscreenSrc ?? previewSrc ?? src ?? thumbnail;
        const hasFullscreenSource = Boolean(resolvedFullscreen);
        const hasStructuredText = Boolean(title || subtitle || description || badge);

        useEffect(() => {
            if (resolvedFullscreen || resolvedThumb) {
                registerSlideMedia(index, {
                    src: resolvedFullscreen ?? resolvedThumb ?? '',
                    alt: alt || (typeof caption === 'string' ? caption : typeof title === 'string' ? title : undefined),
                    caption: caption ?? title,
                });
                return () => registerSlideMedia(index, null);
            }

            const el = itemRef.current;
            if (!el) return;
            const img = el.querySelector('img');
            if (img?.src) {
                registerSlideMedia(index, {
                    src: img.currentSrc || img.src,
                    alt: img.alt || undefined,
                    caption,
                });
                return () => registerSlideMedia(index, null);
            }
            return undefined;
        }, [alt, caption, index, registerSlideMedia, resolvedFullscreen, resolvedThumb, title]);

        const effectiveAspect = aspectRatio ?? contextAspect;
        const aspectClass = effectiveAspect ? (ASPECT_CLASSES[effectiveAspect] ?? '') : '';
        const slideFetchPriority = priority ? 'high' : index >= visibleCols ? 'low' : undefined;

        const mediaNode = children ?? (
            video ? (
                <video
                    poster={poster}
                    muted={muted}
                    loop={loopVideo}
                    controls={videoControls}
                    autoPlay={autoplayVideo}
                    playsInline={playsinline}
                    width={videoWidth}
                    height={videoHeight}
                    preload={priority ? 'auto' : lazy ? 'metadata' : 'auto'}
                    className={cn('w-full h-full object-cover block', videoClassName)}
                >
                    <source src={video} type={videoType} />
                    {trackSrc ? <track kind="captions" src={trackSrc} label={trackLabel} srcLang={trackSrclang} /> : null}
                </video>
            ) : src ? (
                <img
                    src={src}
                    alt={alt}
                    loading={priority ? 'eager' : lazy ? 'lazy' : undefined}
                    decoding="async"
                    fetchPriority={slideFetchPriority}
                    className={cn('w-full h-full object-cover block', imgClassName)}
                />
            ) : null
        );

    const alignCls =
        textAlign === 'center' ? 'text-center items-center' : textAlign === 'right' ? 'text-right items-end' : 'text-left items-start';

    const structuredTextBlock =
        hasStructuredText && textPosition !== 'none' ? (
            <div
                className={cn(
                    'flex flex-col gap-1',
                    alignCls,
                    textPosition === 'card'
                        ? cn('vibe-slider-caption px-4 py-3 bg-card/95 border-t border-border/60 text-foreground', contentClassName)
                        : cn(
                              'vibe-slider-caption pointer-events-none absolute inset-x-0 z-10 text-white',
                              textPosition === 'overlay-top'
                                  ? cn('vibe-slider-caption-overlay-top top-0', scrim && 'bg-linear-to-b from-black/75 via-black/40 to-transparent')
                                  : textPosition === 'overlay-center'
                                    ? cn('vibe-slider-caption-overlay-center inset-y-0 flex justify-center', scrim && 'bg-black/45')
                                    : cn('vibe-slider-caption-overlay-bottom bottom-0', scrim && 'bg-linear-to-t from-black/80 via-black/45 to-transparent'),
                              overlayClassName,
                          ),
                )}
            >
                {badge ? (
                    <span
                        className={cn(
                            'inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded-md',
                            SLIDE_BADGE_CLASSES[badgeVariant],
                        )}
                    >
                        {badge}
                    </span>
                ) : null}
                {subtitle ? (
                    <span className={cn('text-xs font-medium uppercase tracking-wider', textPosition === 'card' ? 'text-muted-foreground' : 'text-white/80')}>
                        {subtitle}
                    </span>
                ) : null}
                {title ? (
                    href ? (
                        <a
                            href={href}
                            className={cn(
                                'pointer-events-auto text-sm sm:text-base font-semibold leading-snug hover:underline',
                                textPosition === 'card' ? 'text-foreground' : 'text-white',
                                titleClassName,
                            )}
                        >
                            {title}
                        </a>
                    ) : (
                        <h4
                            className={cn(
                                'text-sm sm:text-base font-semibold leading-snug',
                                textPosition === 'card' ? 'text-foreground' : 'text-white',
                                titleClassName,
                            )}
                        >
                            {title}
                        </h4>
                    )
                ) : null}
                {description ? (
                    <p
                        className={cn(
                            'text-xs leading-relaxed line-clamp-2',
                            textPosition === 'card' ? 'text-muted-foreground' : 'text-white/85',
                            descriptionClassName,
                        )}
                    >
                        {description}
                    </p>
                ) : null}
            </div>
        ) : null;

        return (
            <div
                ref={setItemRef}
                role="group"
                data-slide-index={index}
                aria-roledescription="slide"
                aria-label={props['aria-label'] ?? `Slide ${index + 1} of ${totalSlides}`}
                className={cn(
                    'vibe-slider-item group/slide relative overflow-hidden',
                    isStacked && index === activeIndex && 'is-active',
                    className,
                )}
                {...props}
            >
                <div
                    className={cn(
                        'vibe-slider-media relative w-full',
                        aspectClass && 'vibe-slider-media-aspect overflow-hidden',
                        aspectClass,
                    )}
                    style={
                        effectiveAspect && !ASPECT_CLASSES[effectiveAspect]
                            ? ({ '--vibe-slider-aspect': effectiveAspect } as React.CSSProperties)
                            : undefined
                    }
                >
                    {mediaNode}
                    {textPosition !== 'card' ? structuredTextBlock : null}
                    {fullscreen && hasFullscreenSource && (
                        <button
                            type="button"
                            onClick={(e) => {
                                e.stopPropagation();
                                openFullscreen(index);
                            }}
                            aria-label={`Inspect slide ${index + 1} fullscreen`}
                            className="vibe-slider-media-fullscreen vibe-slider-control-btn absolute top-2.5 right-2.5 z-10 inline-flex size-9 min-w-6 min-h-6 items-center justify-center rounded-full bg-black/40 hover:bg-black/70 active:scale-95 text-white/85 hover:text-white shadow-lg border border-white/15 backdrop-blur-md transition-all cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80"
                        >
                            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" />
                            </svg>
                        </button>
                    )}
                </div>
                {textPosition === 'card' ? structuredTextBlock : null}
                {caption ? <SliderCaption>{caption}</SliderCaption> : null}
            </div>
        );
    },
);
SliderItem.displayName = 'SliderItem';

export interface SliderCaptionProps extends React.HTMLAttributes<HTMLDivElement> {
    children?: React.ReactNode;
}

export const SliderCaption = React.forwardRef<HTMLDivElement, SliderCaptionProps>(
    ({ className, children, ...props }, ref) => {
        return (
            <div
                ref={ref}
                className={cn(
                    'px-3 py-2 text-xs text-muted-foreground bg-card/80 border-t border-border/60',
                    className,
                )}
                {...props}
            >
                {children}
            </div>
        );
    },
);
SliderCaption.displayName = 'SliderCaption';

export interface SliderNavButtonProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    children?: React.ReactNode;
}

const PrevButtonBase = React.forwardRef<HTMLButtonElement, SliderNavButtonProps>(
    ({ className, children, onClick, ...props }, ref) => {
        const { prev, canPrev, isVertical } = useSlider();
        return (
            <button
                ref={ref}
                type="button"
                data-vibe-slider-control="prev"
                disabled={!canPrev}
                onClick={(e) => {
                    onClick?.(e);
                    if (!e.defaultPrevented) prev();
                }}
                aria-label="Previous slide"
                className={cn(
                    'vibe-slider-control-btn vibe-slider-prev inline-flex size-9 min-w-6 min-h-6 items-center justify-center rounded-full border border-white/15 bg-black/40 text-white/85 shadow-lg backdrop-blur-md transition-all hover:bg-black/70 hover:text-white active:scale-95 disabled:opacity-40 disabled:pointer-events-none cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80',
                    className,
                )}
                {...props}
            >
                {children ?? (
                    <svg
                        className={cn('size-5 -ml-0.5', isVertical && 'ml-0 rotate-90')}
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth={2.2}
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        aria-hidden="true"
                    >
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                )}
            </button>
        );
    },
);
PrevButtonBase.displayName = 'SliderPrev';

const NextButtonBase = React.forwardRef<HTMLButtonElement, SliderNavButtonProps>(
    ({ className, children, onClick, ...props }, ref) => {
        const { next, canNext, isVertical } = useSlider();
        return (
            <button
                ref={ref}
                type="button"
                data-vibe-slider-control="next"
                disabled={!canNext}
                onClick={(e) => {
                    onClick?.(e);
                    if (!e.defaultPrevented) next();
                }}
                aria-label="Next slide"
                className={cn(
                    'vibe-slider-control-btn vibe-slider-next inline-flex size-9 min-w-6 min-h-6 items-center justify-center rounded-full border border-white/15 bg-black/40 text-white/85 shadow-lg backdrop-blur-md transition-all hover:bg-black/70 hover:text-white active:scale-95 disabled:opacity-40 disabled:pointer-events-none cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80',
                    className,
                )}
                {...props}
            >
                {children ?? (
                    <svg
                        className={cn('size-5 -mr-0.5', isVertical && 'mr-0 rotate-90')}
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth={2.2}
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        aria-hidden="true"
                    >
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                )}
            </button>
        );
    },
);
NextButtonBase.displayName = 'SliderNext';

const FullscreenButtonBase = React.forwardRef<HTMLButtonElement, SliderNavButtonProps>(
    ({ className, children, onClick, ...props }, ref) => {
        const { activeIndex, openFullscreen } = useSlider();
        return (
            <button
                ref={ref}
                type="button"
                onClick={(e) => {
                    onClick?.(e);
                    if (!e.defaultPrevented) openFullscreen(activeIndex);
                }}
                aria-label="View current slide fullscreen"
                className={cn(
                    'vibe-slider-media-fullscreen vibe-slider-media-fullscreen-explicit vibe-slider-control-btn inline-flex size-9 min-w-6 min-h-6 items-center justify-center rounded-full border border-white/15 bg-black/40 text-white/85 shadow-lg backdrop-blur-md transition-all hover:bg-black/70 hover:text-white active:scale-95 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80',
                    className,
                )}
                {...props}
            >
                {children ?? (
                    <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                        <path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" />
                    </svg>
                )}
            </button>
        );
    },
);
FullscreenButtonBase.displayName = 'SliderFullscreen';

const IndicatorsBase = React.forwardRef<HTMLElement, React.HTMLAttributes<HTMLElement>>(
    ({ className, ...props }, ref) => {
        const {
            indicators,
            indicatorVariant,
            totalSlides,
            navStops,
            activeStopIndex,
            activeIndex,
            thumbnails,
            goTo,
        } = useSlider();

        if (indicators === 'none' || totalSlides <= 1) return null;

        const inactiveBg =
            indicatorVariant === 'light'
                ? 'bg-white/55 hover:bg-white/85 shadow-[0_1px_2px_rgba(0,0,0,0.35)]'
                : indicatorVariant === 'dark'
                    ? 'bg-neutral-900/35 hover:bg-neutral-900/60'
                    : indicatorVariant === 'muted'
                        ? 'bg-muted-foreground/35 hover:bg-muted-foreground/60'
                        : 'bg-muted-foreground/30 hover:bg-muted-foreground/55';
        const activeBg =
            indicatorVariant === 'light'
                ? 'bg-white ring-2 ring-white/50 shadow-[0_1px_3px_rgba(0,0,0,0.45)]'
                : indicatorVariant === 'dark'
                    ? 'bg-neutral-900 ring-2 ring-neutral-900/30'
                    : indicatorVariant === 'muted'
                        ? 'bg-foreground ring-2 ring-foreground/25'
                        : 'bg-primary ring-2 ring-primary/30';
        const activeTextTone =
            indicatorVariant === 'light'
                ? 'bg-white text-neutral-900 border-white shadow-xs'
                : indicatorVariant === 'dark'
                    ? 'bg-neutral-900 text-white border-neutral-900'
                    : indicatorVariant === 'muted'
                        ? 'bg-foreground text-background border-foreground'
                        : 'bg-primary text-primary-foreground border-primary';

        if (indicators === 'fraction') {
            return (
                <nav
                    ref={ref}
                    aria-label="Choose a slide"
                    className={cn(
                        'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-card/90 backdrop-blur-xs border border-border/80 text-xs font-mono font-medium text-foreground',
                        className,
                    )}
                    {...props}
                >
                    {activeIndex + 1} / {totalSlides}
                </nav>
            );
        }

        if (indicators === 'progress') {
            const pct = totalSlides > 1 ? ((activeIndex + 1) / totalSlides) * 100 : 100;
            return (
                <nav
                    ref={ref}
                    aria-label="Choose a slide"
                    className={cn('vibe-slider-progress-track relative w-full max-w-xs mx-auto h-1.5 rounded-full bg-muted overflow-hidden', className)}
                    role="progressbar"
                    aria-valuemin={1}
                    aria-valuemax={totalSlides}
                    aria-valuenow={activeIndex + 1}
                    {...props}
                >
                    <div
                        className={cn('vibe-slider-progress-fill h-full rounded-full transition-all duration-150 ease-out', indicatorVariant === 'light' ? 'bg-white' : indicatorVariant === 'dark' ? 'bg-neutral-900' : indicatorVariant === 'muted' ? 'bg-foreground' : 'bg-primary')}
                        style={{ width: `${pct}%` }}
                    />
                </nav>
            );
        }

        if (indicators === 'thumbnails' && thumbnails.length > 0) {
            return (
                <nav ref={ref} aria-label="Choose a slide" className={cn('vibe-slider-indicators flex items-center justify-center gap-2 flex-wrap p-1', className)} {...props}>
                    {thumbnails.map((thumb, idx) => {
                        const isActive = idx === activeIndex;
                        return (
                            <button
                                key={idx}
                                type="button"
                                onClick={() => goTo(idx, { fromMarker: true })}
                                aria-label={`Go to slide ${idx + 1}`}
                                aria-current={isActive ? 'true' : undefined}
                                className={cn(
                                    'vibe-slider-indicator-btn relative shrink-0 size-12 sm:size-14 rounded-lg overflow-hidden border-2 transition-all cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                    isActive ? 'border-primary ring-1 ring-primary/15 opacity-100' : 'border-border/70 opacity-65 hover:opacity-100',
                                )}
                            >
                                <img src={thumb.src} alt={thumb.alt ?? `Slide ${idx + 1}`} className="size-full object-cover" />
                            </button>
                        );
                    })}
                </nav>
            );
        }

        return (
            <nav ref={ref} aria-label="Choose a slide" className={cn('vibe-slider-indicators flex items-center justify-center gap-1.5', className)} {...props}>
                {navStops.map((stopIdx, idx) => {
                    const isActive = idx === activeStopIndex;
                    if (indicators === 'numbers') {
                        return (
                            <button
                                key={stopIdx}
                                type="button"
                                onClick={() => goTo(stopIdx, { fromMarker: true })}
                                aria-label={`Go to slide ${stopIdx + 1}`}
                                aria-current={isActive ? 'true' : undefined}
                                className={cn(
                                    'vibe-slider-indicator-btn size-7 rounded-full border text-xs font-mono font-semibold inline-flex items-center justify-center transition-all cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                    isActive ? cn(activeTextTone, 'shadow-xs') : 'bg-card border-border text-muted-foreground hover:text-foreground hover:bg-muted',
                                )}
                            >
                                {stopIdx + 1}
                            </button>
                        );
                    }

                    if (indicators === 'bars') {
                        return (
                            <button
                                key={stopIdx}
                                type="button"
                                onClick={() => goTo(stopIdx, { fromMarker: true })}
                                aria-label={`Go to slide ${stopIdx + 1}`}
                                aria-current={isActive ? 'true' : undefined}
                                className="vibe-slider-indicator-btn group inline-flex items-center justify-center min-w-6 min-h-6 p-1.5 rounded-full cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            >
                                <span
                                    className={cn(
                                        'block h-1.5 rounded-full transition-all duration-200',
                                        isActive ? cn('w-8', activeBg) : cn('w-4', inactiveBg),
                                    )}
                                />
                            </button>
                        );
                    }

                    if (indicators === 'pills') {
                        return (
                            <button
                                key={stopIdx}
                                type="button"
                                onClick={() => goTo(stopIdx, { fromMarker: true })}
                                aria-label={`Go to slide ${stopIdx + 1}`}
                                aria-current={isActive ? 'true' : undefined}
                                className="vibe-slider-indicator-btn group inline-flex items-center justify-center min-w-6 min-h-6 p-1.5 rounded-full cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            >
                                <span
                                    className={cn(
                                        'block rounded-full transition-all duration-200',
                                        isActive ? cn('h-2 w-6', activeBg) : cn('size-2', inactiveBg),
                                    )}
                                />
                            </button>
                        );
                    }

                    return (
                        <button
                            key={stopIdx}
                            type="button"
                            onClick={() => goTo(stopIdx, { fromMarker: true })}
                            aria-label={`Go to slide ${stopIdx + 1}`}
                            aria-current={isActive ? 'true' : undefined}
                            className="vibe-slider-indicator-btn group inline-flex items-center justify-center min-w-6 min-h-6 p-1.5 rounded-full cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            <span
                                className={cn(
                                    'block rounded-full transition-all duration-200',
                                    isActive ? cn('size-2.5 scale-110', activeBg) : cn('size-2', inactiveBg),
                                )}
                            />
                        </button>
                    );
                })}
            </nav>
        );
    },
);
IndicatorsBase.displayName = 'SliderIndicators';

export const SliderPrev = markControlSlot(PrevButtonBase, 'prev');
export const SliderNext = markControlSlot(NextButtonBase, 'next');
export const SliderFullscreen = markControlSlot(FullscreenButtonBase, 'fullscreen');
export const SliderIndicators = markControlSlot(IndicatorsBase, 'indicators');

export const Slider = React.forwardRef<HTMLElement, SliderProps>(
    (
        {
            label,
            items,
            playButton = 'auto',
            cols = 1,
            gap = 'md',
            variant = 'default',
            effect = 'slide',
            orientation = 'horizontal',
            align = 'start',
            snap = 'mandatory',
            peek,
            aspect,
            duration,
            step = 1,
            value,
            defaultValue,
            initial,
            loop = true,
            autoplay = false,
            pauseOnHover = true,
            pauseOnFocus = true,
            controls = true,
            controlsPosition = 'sides',
            indicators: indicatorsProp,
            markers = true,
            indicatorsPosition = 'bottom',
            indicatorVariant: indicatorVariantProp,
            thumbnails: thumbnailsProp,
            draggable = true,
            keyboard = false,
            counter = false,
            fullscreen = false,
            onSlideChange,
            className,
            style,
            children,
            ...props
        },
        forwardedRef,
    ) => {
        const id = useId();
        const rootRef = useRef<HTMLElement>(null);
        const trackRef = useRef<HTMLDivElement>(null);
        const lightboxRef = useRef<HTMLDialogElement>(null);
        const lastNavRef = useRef<'prev' | 'next' | null>(null);
        const [statusMessage, setStatusMessage] = useState('');

        const setRootRef = useCallback(
            (node: HTMLElement | null) => {
                (rootRef as React.MutableRefObject<HTMLElement | null>).current = node;
                if (typeof forwardedRef === 'function') {
                    forwardedRef(node);
                } else if (forwardedRef && typeof forwardedRef === 'object') {
                    (forwardedRef as React.MutableRefObject<HTMLElement | null>).current = node;
                }
            },
            [forwardedRef],
        );

    const { slideNodes, customSlots } = useMemo(() => {
        const slides: React.ReactNode[] = [];
        const slots: {
            prev: React.ReactNode | null;
            next: React.ReactNode | null;
            indicators: React.ReactNode | null;
            fullscreen: React.ReactNode | null;
        } = { prev: null, next: null, indicators: null, fullscreen: null };

        React.Children.forEach(children, (child) => {
            if (child === null || child === undefined || typeof child === 'boolean') return;
            const kind = getControlSlotKind(child);
            if (kind === 'prev') slots.prev = child;
            else if (kind === 'next') slots.next = child;
            else if (kind === 'indicators') slots.indicators = child;
            else if (kind === 'fullscreen') slots.fullscreen = child;
            else slides.push(child);
        });

        if (slides.length === 0 && items && items.length > 0) {
            items.forEach(({ id: itemId, key: itemKey, content, ...itemProps }, idx) => {
                slides.push(
                    <SliderItem key={itemId ?? itemKey ?? idx} {...itemProps}>
                        {content}
                    </SliderItem>,
                );
            });
        }

        return { slideNodes: slides, customSlots: slots };
    }, [children, items]);

    const totalSlides = slideNodes.length;
    const isVertical = orientation === 'vertical';
    const [visibleCols, setVisibleCols] = useState<number>(() =>
        typeof window === 'undefined'
            ? resolveResponsiveCols(cols).base
            : getEffectiveCols(cols, window.innerWidth),
    );
    const [uncontrolledIndex, setUncontrolledIndex] = useState<number>(() =>
        Math.max(0, Math.min(value ?? defaultValue ?? initial ?? 0, Math.max(0, totalSlides - 1))),
    );
    const [mediaRegistry, setMediaRegistry] = useState<Record<number, SlideMediaMeta>>({});
    const [lightboxOpen, setLightboxOpen] = useState(false);
    const [lightboxIndex, setLightboxIndex] = useState(0);
    const [isPlaying, setIsPlaying] = useState<boolean>(Boolean(autoplay));
    const [isPausedByHover, setIsPausedByHover] = useState(false);
    const [isPausedByFocus, setIsPausedByFocus] = useState(false);
    const [isDragging, setIsDragging] = useState(false);
    const dragState = useRef<{ active: boolean; startPos: number; scrollStart: number }>({
        active: false,
        startPos: 0,
        scrollStart: 0,
    });

    const isControlled = value !== undefined;
    const activeIndex = isControlled
        ? Math.max(0, Math.min(value, Math.max(0, totalSlides - 1)))
        : uncontrolledIndex;
    const activeIndexRef = useRef(activeIndex);
    activeIndexRef.current = activeIndex;
    const settledIndexRef = useRef(activeIndex);
    const pendingTargetRef = useRef<number | null>(null);
    const scriptedDeadlineRef = useRef<number>(0);
    const lastScrollPosRef = useRef<number>(0);
    const isCompensatingRef = useRef<boolean>(false);
    const pendingNavReplayRef = useRef<number>(0);
    const settleTimerRef = useRef<number | null>(null);
    const scrollRafRef = useRef<number | null>(null);
    const parkRafRef = useRef<{ r1: number | null; r2: number | null; r3: number | null }>({
        r1: null,
        r2: null,
        r3: null,
    });
    const isDraggingRef = useRef(false);

    const autoplayMs = typeof autoplay === 'number' ? autoplay : autoplay ? 4000 : 0;
    const resolvedIndicators: SliderIndicatorMode =
        indicatorsProp === false || indicatorsProp === 'none'
            ? 'none'
            : indicatorsProp === true
                ? 'dots'
                : indicatorsProp ?? (markers ? 'dots' : 'none');

    const isInsideIndicatorsPosition =
        indicatorsPosition === 'inside' ||
        indicatorsPosition === 'bottom-inside' ||
        indicatorsPosition === 'top-inside';
    const indicatorVariant: SliderIndicatorVariant =
        indicatorVariantProp ?? (isInsideIndicatorsPosition ? 'light' : 'default');

    const isStacked = STACKED_EFFECTS.has(effect) && visibleCols <= 1 && !isVertical;
    const isSingleParkingLoop = loop && !isStacked && visibleCols <= 1 && totalSlides >= 3;
    const maxIndex = useMemo(() => {
        if (totalSlides <= 0) return 0;
        if (isSingleParkingLoop || (align === 'center' && !isVertical && !isStacked)) {
            return totalSlides - 1;
        }
        return Math.max(0, totalSlides - Math.max(1, Math.floor(visibleCols)));
    }, [align, isSingleParkingLoop, isStacked, isVertical, totalSlides, visibleCols]);

    const pageSize = step === 'page' ? Math.max(1, Math.floor(visibleCols)) : Math.max(1, step);
    const navStops = useMemo(() => {
        if (totalSlides <= 1) return [0];
        if (isSingleParkingLoop || pageSize === 1) {
            return Array.from({ length: maxIndex + 1 }, (_, i) => i);
        }
        const stops: number[] = [];
        for (let i = 0; i < maxIndex; i += pageSize) {
            stops.push(i);
        }
        if (stops[stops.length - 1] !== maxIndex) {
            stops.push(maxIndex);
        }
        return stops;
    }, [isSingleParkingLoop, maxIndex, pageSize, totalSlides]);

    const activeStopIndex = useMemo(() => {
        let best = 0;
        let bestDist = Infinity;
        navStops.forEach((stop, idx) => {
            const dist = Math.abs(stop - activeIndex);
            if (dist < bestDist) {
                bestDist = dist;
                best = idx;
            }
        });
        return best;
    }, [activeIndex, navStops]);

    useEffect(() => {
        const update = () => {
            setVisibleCols(getEffectiveCols(cols, window.innerWidth));
        };
        update();
        window.addEventListener('resize', update);
        return () => window.removeEventListener('resize', update);
    }, [cols]);

    const getSlideElements = useCallback((): HTMLElement[] => {
        const track = trackRef.current;
        if (!track) return [];
        return Array.from(track.children).filter(
            (el): el is HTMLElement => el.nodeType === 1 && el.getAttribute('aria-roledescription') === 'slide',
        );
    }, []);

    const getVisualSlideElements = useCallback((): HTMLElement[] => {
        const els = getSlideElements();
        return els.slice().sort((a, b) => {
            const oa = Number.parseInt(getComputedStyle(a).order || '0', 10) || 0;
            const ob = Number.parseInt(getComputedStyle(b).order || '0', 10) || 0;
            if (oa !== ob) return oa - ob;
            return els.indexOf(a) - els.indexOf(b);
        });
    }, [getSlideElements]);

    const isRtlTrack = useCallback((track: HTMLElement): boolean => {
        if (typeof getComputedStyle !== 'function') return false;
        return getComputedStyle(track).direction === 'rtl';
    }, []);

    const getSlideOffset = useCallback(
        (track: HTMLElement, slideEl: HTMLElement): number => {
            const trackRect = track.getBoundingClientRect();
            const slideRect = slideEl.getBoundingClientRect();
            if (isVertical) {
                return slideRect.top - trackRect.top + track.scrollTop;
            }
            return slideRect.left - trackRect.left + track.scrollLeft;
        },
        [isVertical],
    );

    const getClampedTargetScroll = useCallback(
        (track: HTMLElement, slideEl: HTMLElement): number => {
            const trackRect = track.getBoundingClientRect();
            const slideRect = slideEl.getBoundingClientRect();
            const elAlign = (
                (typeof getComputedStyle === 'function'
                    ? getComputedStyle(slideEl).getPropertyValue('--vibe-slider-align')
                    : '') ||
                align ||
                'start'
            ).trim();

            if (isVertical) {
                const base = track.scrollTop + (slideRect.top - trackRect.top);
                let rawTarget = base;
                if (elAlign === 'center') rawTarget = base - (track.clientHeight - slideRect.height) / 2;
                else if (elAlign === 'end') rawTarget = base - (track.clientHeight - slideRect.height);
                const maxScroll = Math.max(0, track.scrollHeight - track.clientHeight);
                return Math.max(0, Math.min(maxScroll, rawTarget));
            }

            const base = track.scrollLeft + (slideRect.left - trackRect.left);
            let rawTarget = base;
            if (elAlign === 'center') rawTarget = base - (track.clientWidth - slideRect.width) / 2;
            else if (elAlign === 'end') rawTarget = base - (track.clientWidth - slideRect.width);
            if (isRtlTrack(track)) return rawTarget;
            const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
            return Math.max(0, Math.min(maxScroll, rawTarget));
        },
        [align, isRtlTrack, isVertical],
    );

    const computeNearestIndex = useCallback((): number => {
        const track = trackRef.current;
        const els = getSlideElements();
        if (!track || els.length === 0) return activeIndexRef.current;

        const trackRect = track.getBoundingClientRect();
        const firstRect = els[0].getBoundingClientRect();
        // Preserve logical activeIndex in headless test environments with zero layout boxes
        if (trackRect.width === 0 && trackRect.height === 0 && firstRect.width === 0 && firstRect.height === 0) {
            return activeIndexRef.current;
        }

        const elAlign = (
            (typeof getComputedStyle === 'function'
                ? getComputedStyle(els[0]).getPropertyValue('--vibe-slider-align')
                : '') ||
            align ||
            'start'
        ).trim();
        const rtl = isRtlTrack(track);

        let bestIndex = 0;
        let bestDist = Infinity;

        els.forEach((el, idx) => {
            const rect = el.getBoundingClientRect();
            let dist: number;
            if (isVertical) {
                if (elAlign === 'center') {
                    dist = Math.abs(rect.top + rect.height / 2 - (trackRect.top + trackRect.height / 2));
                } else if (elAlign === 'end') {
                    dist = Math.abs(rect.bottom - trackRect.bottom);
                } else {
                    dist = Math.abs(rect.top - trackRect.top);
                }
            } else if (elAlign === 'center') {
                dist = Math.abs(rect.left + rect.width / 2 - (trackRect.left + trackRect.width / 2));
            } else if (elAlign === 'end') {
                dist = rtl ? Math.abs(rect.left - trackRect.left) : Math.abs(rect.right - trackRect.right);
            } else {
                dist = rtl ? Math.abs(rect.right - trackRect.right) : Math.abs(rect.left - trackRect.left);
            }

            if (dist < bestDist) {
                bestDist = dist;
                bestIndex = idx;
            }
        });

        return bestIndex;
    }, [align, getSlideElements, isRtlTrack, isVertical]);

    const cancelParkRestore = useCallback(() => {
        const rafs = parkRafRef.current;
        if (rafs.r1 !== null) {
            cancelAnimationFrame(rafs.r1);
            rafs.r1 = null;
        }
        if (rafs.r2 !== null) {
            cancelAnimationFrame(rafs.r2);
            rafs.r2 = null;
        }
        if (rafs.r3 !== null) {
            cancelAnimationFrame(rafs.r3);
            rafs.r3 = null;
        }
        const track = trackRef.current;
        if (track) {
            track.classList.remove('is-snapping-disabled', 'is-overflow-locked', 'is-instant');
        }
        isCompensatingRef.current = false;
    }, []);

    const updateParkState = useCallback(
        (index: number, { instant = false, skipLock = false }: { instant?: boolean; skipLock?: boolean } = {}) => {
            const track = trackRef.current;
            const els = getSlideElements();
            if (!track) return;
            if (!isSingleParkingLoop || els.length < 3) {
                track.classList.remove('is-loop-parked');
                if (track.style.getPropertyValue('--current') && track.style.getPropertyValue('--current') !== 'initial') {
                    track.style.setProperty('--current', 'initial');
                }
                return;
            }

            if (typeof CSS !== 'undefined' && typeof CSS.supports === 'function' && !CSS.supports('order: sibling-count()')) {
                track.style.setProperty('--children-count', String(els.length));
            }

            track.classList.add('is-loop-parked');
            const currentSlide = els[index];
            if (!currentSlide) return;

            const prevParked = track.style.getPropertyValue('--current');
            const nextVal = String(index);
            if (prevParked === nextVal && !instant) return;

            cancelParkRestore();
            const beforeOffset = getSlideOffset(track, currentSlide);

            isCompensatingRef.current = true;
            track.classList.add('is-instant', 'is-snapping-disabled');
            if (!skipLock && !instant) {
                track.classList.add('is-overflow-locked');
            }

            track.style.setProperty('--current', nextVal);
            const afterOffset = getSlideOffset(track, currentSlide);
            const delta = afterOffset - beforeOffset;

            if (Math.abs(delta) > 0.5) {
                if (isVertical) {
                    track.scrollTop += delta;
                } else {
                    track.scrollLeft += delta;
                }
            }

            const restore = () => {
                parkRafRef.current.r1 = null;
                parkRafRef.current.r2 = null;
                track.classList.remove('is-snapping-disabled', 'is-overflow-locked');
                isCompensatingRef.current = false;
                parkRafRef.current.r3 = requestAnimationFrame(() => {
                    parkRafRef.current.r3 = null;
                    track.classList.remove('is-instant');
                });
            };

            if (skipLock || instant) {
                restore();
            } else {
                parkRafRef.current.r1 = requestAnimationFrame(() => {
                    parkRafRef.current.r1 = null;
                    parkRafRef.current.r2 = requestAnimationFrame(restore);
                });
            }
        },
        [cancelParkRestore, getSlideElements, getSlideOffset, isSingleParkingLoop, isVertical],
    );

    const applyActiveIndex = useCallback(
        (nextIdx: number, options?: { announce?: boolean; notify?: boolean }) => {
            if (!isControlled) setUncontrolledIndex(nextIdx);
            activeIndexRef.current = nextIdx;
            if (options?.notify !== false) {
                onSlideChange?.(nextIdx);
            }
            if (options?.announce !== false && totalSlides > 0) {
                setStatusMessage(`Slide ${nextIdx + 1} of ${totalSlides}`);
            }
        },
        [isControlled, onSlideChange, totalSlides],
    );

    const scrollToSlideEl = useCallback(
        (track: HTMLElement, slideEl: HTMLElement, instant = false): boolean => {
            const target = getClampedTargetScroll(track, slideEl);
            const current = isVertical ? track.scrollTop : track.scrollLeft;
            lastScrollPosRef.current = current;

            if (settleTimerRef.current !== null) {
                window.clearTimeout(settleTimerRef.current);
                settleTimerRef.current = null;
            }

            if (Math.abs(target - current) < 1) {
                scriptedDeadlineRef.current = 0;
                return false;
            }

            const reduced =
                typeof window !== 'undefined' &&
                window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

            if (instant || reduced) {
                scriptedDeadlineRef.current = 0;
                track.classList.add('is-instant');
                if (isVertical) track.scrollTop = target;
                else track.scrollLeft = target;
                requestAnimationFrame(() => track.classList.remove('is-instant'));
                return false;
            }

            const distance = Math.abs(target - current);
            scriptedDeadlineRef.current =
                Date.now() + Math.max(1200, Math.min(2500, Math.round(distance * 1.1) + 500));
            track.scrollTo?.({
                top: isVertical ? target : track.scrollTop,
                left: isVertical ? track.scrollLeft : target,
                behavior: 'smooth',
            });
            return true;
        },
        [getClampedTargetScroll, isVertical],
    );

    const commitIndex = useCallback(
        (
            rawIdx: number,
            options?: { instant?: boolean; announce?: boolean; fromMarker?: boolean; notify?: boolean },
        ) => {
            if (totalSlides === 0) return;
            const nextIdx = isSingleParkingLoop
                ? ((rawIdx % totalSlides) + totalSlides) % totalSlides
                : Math.max(0, Math.min(rawIdx, maxIndex));

            if (isStacked) {
                settledIndexRef.current = nextIdx;
                pendingTargetRef.current = null;
                applyActiveIndex(nextIdx, options);
                return;
            }

            const track = trackRef.current;
            const els = getSlideElements();
            const targetEl = els[nextIdx];
            if (!track || !targetEl) {
                applyActiveIndex(nextIdx, options);
                return;
            }

            cancelParkRestore();
            pendingNavReplayRef.current = 0;

            const needsDomRestore =
                Boolean(options?.fromMarker) &&
                isSingleParkingLoop &&
                (nextIdx !== activeIndexRef.current ||
                    pendingTargetRef.current !== null ||
                    track.style.getPropertyValue('--current') === 'initial');
            if (needsDomRestore) {
                const anchorIdx = pendingTargetRef.current !== null ? computeNearestIndex() : activeIndexRef.current;
                const currentEl = els[anchorIdx];
                const before = currentEl ? getSlideOffset(track, currentEl) : 0;
                isCompensatingRef.current = true;
                track.classList.add('is-instant', 'is-snapping-disabled');
                track.style.setProperty('--current', 'initial');
                if (currentEl) {
                    const delta = getSlideOffset(track, currentEl) - before;
                    if (Math.abs(delta) > 0.5) {
                        if (isVertical) track.scrollTop += delta;
                        else track.scrollLeft += delta;
                    }
                }
            }

            pendingTargetRef.current = nextIdx;
            applyActiveIndex(nextIdx, options);
            const didAnimate = scrollToSlideEl(track, targetEl, Boolean(options?.instant));

            if (isCompensatingRef.current) {
                track.classList.remove('is-snapping-disabled');
                isCompensatingRef.current = false;
                parkRafRef.current.r3 = requestAnimationFrame(() => {
                    parkRafRef.current.r3 = null;
                    track.classList.remove('is-instant');
                });
            }

            if (!didAnimate) {
                pendingTargetRef.current = null;
                scriptedDeadlineRef.current = 0;
                settledIndexRef.current = nextIdx;
                if (isSingleParkingLoop) {
                    updateParkState(nextIdx, { instant: true });
                }
            }
        },
        [
            applyActiveIndex,
            cancelParkRestore,
            computeNearestIndex,
            getSlideElements,
            getSlideOffset,
            isSingleParkingLoop,
            isStacked,
            isVertical,
            maxIndex,
            scrollToSlideEl,
            totalSlides,
            updateParkState,
        ],
    );

    const stepVisual = useCallback(
        (direction: -1 | 1) => {
            if (totalSlides <= 1) return;
            const baseIndex = pendingTargetRef.current !== null ? pendingTargetRef.current : activeIndexRef.current;

            if (isStacked) {
                const nextIdx = loop
                    ? (baseIndex + direction + totalSlides) % totalSlides
                    : Math.max(0, Math.min(maxIndex, baseIndex + direction));
                commitIndex(nextIdx);
                return;
            }

            const track = trackRef.current;
            const els = getSlideElements();

            if (isSingleParkingLoop && track) {
                cancelParkRestore();

                if (track.style.getPropertyValue('--current') === 'initial') {
                    const nextDomIdx = baseIndex + direction;
                    if (nextDomIdx >= 0 && nextDomIdx < totalSlides && els[nextDomIdx]) {
                        pendingTargetRef.current = nextDomIdx;
                        applyActiveIndex(nextDomIdx);
                        const didAnimate = scrollToSlideEl(track, els[nextDomIdx], false);
                        if (!didAnimate) {
                            pendingTargetRef.current = null;
                            scriptedDeadlineRef.current = 0;
                            settledIndexRef.current = nextDomIdx;
                            updateParkState(nextDomIdx, { instant: true });
                        }
                        return;
                    }
                    pendingNavReplayRef.current += direction;
                    return;
                }

                let visual = getVisualSlideElements();
                let currentEl = els[baseIndex];
                let visualPos = visual.indexOf(currentEl);
                let nextVisualEl = visual[visualPos + direction];

                if (!nextVisualEl && pendingTargetRef.current !== null) {
                    updateParkState(baseIndex, { instant: true, skipLock: true });
                    visual = getVisualSlideElements();
                    currentEl = els[baseIndex];
                    visualPos = visual.indexOf(currentEl);
                    nextVisualEl = visual[visualPos + direction];
                }
                if (!nextVisualEl) return;

                const targetDomIdx = els.indexOf(nextVisualEl);
                pendingTargetRef.current = targetDomIdx;
                applyActiveIndex(targetDomIdx);
                const didAnimate = scrollToSlideEl(track, nextVisualEl, false);
                if (!didAnimate) {
                    pendingTargetRef.current = null;
                    scriptedDeadlineRef.current = 0;
                    settledIndexRef.current = targetDomIdx;
                    updateParkState(targetDomIdx, { instant: true });
                }
                return;
            }

            const stepDelta = direction * pageSize;
            let nextIdx = baseIndex + stepDelta;
            if (loop) {
                if (direction > 0 && baseIndex >= maxIndex) nextIdx = 0;
                else if (direction < 0 && baseIndex <= 0) nextIdx = maxIndex;
                else nextIdx = Math.max(0, Math.min(maxIndex, nextIdx));
            } else {
                nextIdx = Math.max(0, Math.min(maxIndex, nextIdx));
            }

            if (nextIdx === baseIndex && !loop) return;
            commitIndex(nextIdx);
        },
        [
            applyActiveIndex,
            cancelParkRestore,
            commitIndex,
            getSlideElements,
            getVisualSlideElements,
            isSingleParkingLoop,
            isStacked,
            loop,
            maxIndex,
            pageSize,
            scrollToSlideEl,
            totalSlides,
            updateParkState,
        ],
    );

    const stepVisualRef = useRef(stepVisual);
    stepVisualRef.current = stepVisual;

    const canPrev = totalSlides > 1 && (loop || activeIndex > 0);
    const canNext = totalSlides > 1 && (loop || activeIndex < maxIndex);

    useEffect(() => {
        const track = trackRef.current;
        if (!track || totalSlides === 0 || isStacked) return;

        if (isSingleParkingLoop) {
            updateParkState(activeIndexRef.current, { instant: true });
        } else {
            track.classList.remove('is-loop-parked');
            if (track.style.getPropertyValue('--current') && track.style.getPropertyValue('--current') !== 'initial') {
                track.style.setProperty('--current', 'initial');
            }
            if (activeIndexRef.current > 0) {
                const els = getSlideElements();
                if (els[activeIndexRef.current]) {
                    scrollToSlideEl(track, els[activeIndexRef.current], true);
                }
            }
        }

        const hasSettleEvent = typeof window !== 'undefined' && 'onscrollend' in window;

        const handleScrollEnd = () => {
            if (isStacked) return;
            if (isCompensatingRef.current && pendingTargetRef.current === null) {
                if (!hasSettleEvent) {
                    if (settleTimerRef.current !== null) window.clearTimeout(settleTimerRef.current);
                    settleTimerRef.current = window.setTimeout(handleScrollEnd, 120);
                }
                return;
            }

            const currentScroll = isVertical ? track.scrollTop : track.scrollLeft;
            if (pendingTargetRef.current !== null && !isDraggingRef.current) {
                const withinDeadline = Date.now() < scriptedDeadlineRef.current;
                if (Math.abs(currentScroll - lastScrollPosRef.current) < 1 && withinDeadline) {
                    if (!hasSettleEvent) {
                        if (settleTimerRef.current !== null) window.clearTimeout(settleTimerRef.current);
                        settleTimerRef.current = window.setTimeout(handleScrollEnd, 120);
                    }
                    return;
                }

                const pendingEl = getSlideElements()[pendingTargetRef.current];
                if (pendingEl && withinDeadline) {
                    const targetScroll = getClampedTargetScroll(track, pendingEl);
                    const nearestNow = computeNearestIndex();
                    if (Math.abs(currentScroll - targetScroll) > 4 && nearestNow !== pendingTargetRef.current) {
                        if (!hasSettleEvent) {
                            if (settleTimerRef.current !== null) window.clearTimeout(settleTimerRef.current);
                            settleTimerRef.current = window.setTimeout(handleScrollEnd, 120);
                        }
                        return;
                    }
                }
            }

            const settled = computeNearestIndex();
            pendingTargetRef.current = null;
            scriptedDeadlineRef.current = 0;

            if (settled !== activeIndexRef.current) {
                applyActiveIndex(settled, { announce: settled !== settledIndexRef.current });
            } else if (settled !== settledIndexRef.current && totalSlides > 0) {
                setStatusMessage(`Slide ${settled + 1} of ${totalSlides}`);
            }
            settledIndexRef.current = settled;

            if (isSingleParkingLoop) {
                updateParkState(settled, { skipLock: pendingNavReplayRef.current !== 0 });
            }

            if (pendingNavReplayRef.current !== 0) {
                const dir: -1 | 1 = pendingNavReplayRef.current > 0 ? 1 : -1;
                pendingNavReplayRef.current -= dir;
                requestAnimationFrame(() => stepVisualRef.current(dir));
            }
        };

        const handleScroll = () => {
            if (isCompensatingRef.current || isStacked) return;
            if (!hasSettleEvent) {
                if (settleTimerRef.current !== null) window.clearTimeout(settleTimerRef.current);
                settleTimerRef.current = window.setTimeout(handleScrollEnd, 120);
            }
            if (scrollRafRef.current !== null) return;
            scrollRafRef.current = requestAnimationFrame(() => {
                scrollRafRef.current = null;
                if (pendingTargetRef.current !== null) return;
                const nearest = computeNearestIndex();
                if (nearest !== activeIndexRef.current) {
                    applyActiveIndex(nearest, { announce: false });
                }
            });
        };

        track.addEventListener('scroll', handleScroll, { passive: true });
        if (hasSettleEvent) {
            track.addEventListener('scrollend', handleScrollEnd, { passive: true });
        }

        return () => {
            track.removeEventListener('scroll', handleScroll);
            if (hasSettleEvent) {
                track.removeEventListener('scrollend', handleScrollEnd);
            }
            if (scrollRafRef.current !== null) {
                cancelAnimationFrame(scrollRafRef.current);
                scrollRafRef.current = null;
            }
            if (settleTimerRef.current !== null) {
                window.clearTimeout(settleTimerRef.current);
                settleTimerRef.current = null;
            }
            cancelParkRestore();
        };
    }, [
        applyActiveIndex,
        cancelParkRestore,
        computeNearestIndex,
        getClampedTargetScroll,
        getSlideElements,
        isSingleParkingLoop,
        isStacked,
        isVertical,
        scrollToSlideEl,
        totalSlides,
        updateParkState,
    ]);

    useEffect(() => {
        if (!isControlled) return;
        const clampedVal = Math.max(0, Math.min(value ?? 0, Math.max(0, totalSlides - 1)));
        if (clampedVal !== settledIndexRef.current && clampedVal !== pendingTargetRef.current) {
            commitIndex(clampedVal, { announce: false, notify: false });
        }
    }, [commitIndex, isControlled, totalSlides, value]);

    useEffect(() => {
        const root = rootRef.current;
        const pendingNav = lastNavRef.current;
        lastNavRef.current = null;
        if (!root || typeof document === 'undefined') return;
        const active = document.activeElement;
        const prevBtn = root.querySelector<HTMLButtonElement>('[data-vibe-slider-control="prev"]');
        const nextBtn = root.querySelector<HTMLButtonElement>('[data-vibe-slider-control="next"]');
        const prevWasFocused = Boolean(
            prevBtn && (active === prevBtn || (pendingNav === 'prev' && (!active || active === document.body))),
        );
        const nextWasFocused = Boolean(
            nextBtn && (active === nextBtn || (pendingNav === 'next' && (!active || active === document.body))),
        );
        if (!canPrev && prevWasFocused && canNext && nextBtn) {
            nextBtn.focus();
        } else if (!canNext && nextWasFocused && canPrev && prevBtn) {
            prevBtn.focus();
        }
    }, [canNext, canPrev]);

    const prev = useCallback(() => {
        if (!canPrev) return;
        lastNavRef.current = 'prev';
        stepVisual(-1);
    }, [canPrev, stepVisual]);

    const next = useCallback(() => {
        if (!canNext) return;
        lastNavRef.current = 'next';
        stepVisual(1);
    }, [canNext, stepVisual]);

    const toggleAutoplay = useCallback(() => {
        setIsPlaying((p) => !p);
    }, []);

    useEffect(() => {
        if (!isPlaying || autoplayMs <= 0 || totalSlides <= 1) return;
        if ((pauseOnHover && isPausedByHover) || (pauseOnFocus && isPausedByFocus) || lightboxOpen) return;
        const reduced =
            typeof window !== 'undefined' &&
            window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
        if (reduced) return;

        const timer = window.setInterval(() => {
            if (canNext) stepVisualRef.current(1);
            else commitIndex(0);
        }, autoplayMs);
        return () => window.clearInterval(timer);
    }, [
        autoplayMs,
        canNext,
        commitIndex,
        isPausedByFocus,
        isPausedByHover,
        isPlaying,
        lightboxOpen,
        pauseOnFocus,
        pauseOnHover,
        totalSlides,
    ]);

    const registerSlideMedia = useCallback((index: number, meta: SlideMediaMeta | null) => {
        setMediaRegistry((prev) => {
            if (!meta) {
                if (!(index in prev)) return prev;
                const copy = { ...prev };
                delete copy[index];
                return copy;
            }
            const existing = prev[index];
            if (existing?.src === meta.src && existing?.alt === meta.alt) return prev;
            return { ...prev, [index]: meta };
        });
    }, []);

    const openFullscreen = useCallback((idx?: number) => {
        setLightboxIndex(idx ?? activeIndex);
        setLightboxOpen(true);
    }, [activeIndex]);

    useEffect(() => {
        const dialog = lightboxRef.current;
        if (!dialog) return;
        if (lightboxOpen && !dialog.open) {
            if (typeof dialog.showModal === 'function') dialog.showModal();
            else dialog.setAttribute('open', '');
        } else if (!lightboxOpen && dialog.open) {
            if (typeof dialog.close === 'function') dialog.close();
            else dialog.removeAttribute('open');
        }
    }, [lightboxOpen]);

    useEffect(() => {
        if (!lightboxOpen || typeof window === 'undefined') return;
        const onLightboxKey = (e: KeyboardEvent) => {
            if (e.metaKey || e.ctrlKey || e.altKey || totalSlides <= 1) return;
            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                setLightboxIndex((curr) => {
                    const nextIdx = (curr - 1 + totalSlides) % totalSlides;
                    commitIndex(nextIdx, { instant: true });
                    return nextIdx;
                });
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                setLightboxIndex((curr) => {
                    const nextIdx = (curr + 1) % totalSlides;
                    commitIndex(nextIdx, { instant: true });
                    return nextIdx;
                });
            }
        };
        window.addEventListener('keydown', onLightboxKey);
        return () => window.removeEventListener('keydown', onLightboxKey);
    }, [commitIndex, lightboxOpen, totalSlides]);

    const resolvedThumbnails = useMemo<SliderThumbnailItem[]>(() => {
        if (thumbnailsProp && thumbnailsProp.length > 0) {
            return thumbnailsProp.map((item, idx) =>
                typeof item === 'string'
                    ? { src: item, alt: `Slide ${idx + 1}` }
                    : { src: item.src, alt: item.alt ?? `Slide ${idx + 1}` },
            );
        }
        return slideNodes.map((_, idx) => ({
            src: mediaRegistry[idx]?.src ?? '',
            alt: mediaRegistry[idx]?.alt ?? `Slide ${idx + 1}`,
        })).filter((t) => Boolean(t.src));
    }, [mediaRegistry, slideNodes, thumbnailsProp]);

    const colConfig = useMemo(() => resolveResponsiveCols(cols), [cols]);
    const trackStyle = {
        ...colConfig.vars,
        '--vibe-slider-gap': GAP_VALUES[gap],
        '--vibe-slider-align': align,
        ...(peek ? { '--vibe-slider-peek': peek } : {}),
        ...(duration ? { '--vibe-slider-duration': `${duration}ms` } : {}),
    } as React.CSSProperties;

    const isSidePosition = controlsPosition === 'sides' || controlsPosition === 'inside';
    const isOutsidePosition = controlsPosition === 'outside';
    const showSideControls = Boolean(controls && isSidePosition && totalSlides > 1);
    const showOutsideControls = Boolean(controls && isOutsidePosition && totalSlides > 1);
    const showGroupedControls = Boolean(controls && !isSidePosition && !isOutsidePosition && totalSlides > 1);
    const showPlayButton = playButton === true || (playButton === 'auto' && autoplayMs > 0) || React.isValidElement(playButton);
    const hoverRevealClass = controls === 'hover' ? 'vibe-slider-controls-hover' : '';

    const effectClass = isStacked
        ? `vibe-slider-effect-stacked vibe-slider-effect-${effect}`
        : SCROLL_EFFECTS.has(effect)
            ? `vibe-slider-effect-${effect}`
            : '';

    const handleKeyDown = (e: React.KeyboardEvent<HTMLElement>) => {
        if (!keyboard) return;
        const target = e.target as HTMLElement;
        if (['INPUT', 'TEXTAREA', 'SELECT'].includes(target.tagName) || target.isContentEditable) return;
        if (e.key === (isVertical ? 'ArrowUp' : 'ArrowLeft')) {
            e.preventDefault();
            prev();
        } else if (e.key === (isVertical ? 'ArrowDown' : 'ArrowRight')) {
            e.preventDefault();
            next();
        } else if (e.key === 'Home') {
            e.preventDefault();
            commitIndex(0);
        } else if (e.key === 'End') {
            e.preventDefault();
            commitIndex(maxIndex);
        }
    };

    const handlePointerDown = (e: React.PointerEvent<HTMLDivElement>) => {
        if (!draggable || isStacked || e.button !== 0) return;
        const target = e.target as HTMLElement;
        if (target.closest('button, a, input, select, textarea, [role="button"]')) return;
        const track = trackRef.current;
        if (!track) return;
        cancelParkRestore();
        pendingTargetRef.current = null;
        scriptedDeadlineRef.current = 0;
        pendingNavReplayRef.current = 0;
        isDraggingRef.current = true;
        dragState.current = {
            active: true,
            startPos: isVertical ? e.clientY : e.clientX,
            scrollStart: isVertical ? track.scrollTop : track.scrollLeft,
        };
        setIsDragging(true);
    };

    const handlePointerMove = (e: React.PointerEvent<HTMLDivElement>) => {
        if (!dragState.current.active || !trackRef.current) return;
        const delta = dragState.current.startPos - (isVertical ? e.clientY : e.clientX);
        if (isVertical) trackRef.current.scrollTop = dragState.current.scrollStart + delta;
        else trackRef.current.scrollLeft = dragState.current.scrollStart + delta;
    };

    const endDrag = () => {
        if (!dragState.current.active) return;
        dragState.current.active = false;
        isDraggingRef.current = false;
        setIsDragging(false);
    };

    const ctxValue = useMemo<SliderContextValue>(
        () => ({
            id,
            activeIndex,
            totalSlides,
            visibleCols,
            isStacked,
            isVertical,
            isPlaying,
            canPrev,
            canNext,
            navStops,
            activeStopIndex,
            fullscreen,
            aspect,
            controlsPosition,
            indicators: resolvedIndicators,
            indicatorsPosition,
            indicatorVariant,
            thumbnails: resolvedThumbnails,
            goTo: commitIndex,
            prev,
            next,
            toggleAutoplay,
            openFullscreen,
            registerSlideMedia,
        }),
        [
            activeIndex,
            activeStopIndex,
            aspect,
            canNext,
            canPrev,
            commitIndex,
            controlsPosition,
            fullscreen,
            id,
            indicatorVariant,
            indicatorsPosition,
            isPlaying,
            isStacked,
            isVertical,
            navStops,
            next,
            openFullscreen,
            prev,
            registerSlideMedia,
            resolvedIndicators,
            resolvedThumbnails,
            toggleAutoplay,
            totalSlides,
            visibleCols,
        ],
    );

    const renderedIndicators =
        customSlots.indicators ??
        (resolvedIndicators !== 'none' && totalSlides > 1 ? <SliderIndicators /> : null);

    const renderedPrev = customSlots.prev ?? <SliderPrev />;
    const renderedNext = customSlots.next ?? <SliderNext />;

    const topControlsHeader =
        controlsPosition === 'top-right' || indicatorsPosition === 'top' || counter ? (
            <div className="vibe-slider-outside-chrome mb-3 flex items-center justify-between gap-3">
                <div className="flex items-center gap-2">
                    {counter && totalSlides > 0 && (
                        <span className="inline-flex items-center rounded-md bg-muted/80 px-2 py-0.5 text-xs font-mono text-muted-foreground">
                            {activeIndex + 1} / {totalSlides}
                        </span>
                    )}
                </div>
                <div className="flex items-center gap-2">
                    {indicatorsPosition === 'top' && renderedIndicators}
                    {showGroupedControls && controlsPosition === 'top-right' && (
                        <div className="flex items-center gap-1.5">
                            {renderedPrev}
                            {renderedNext}
                        </div>
                    )}
                </div>
            </div>
        ) : null;

    const currentLightboxMedia = mediaRegistry[lightboxIndex];
    const customRoundedClasses = extractRoundedClasses(className);
    const hasHeightClass = hasBoundedHeightClass(className);
    const isSingleFlushCols = !colConfig.isAuto && Object.keys(colConfig.vars).length === 1 && colConfig.base <= 1;
    const hasOuterChrome =
        variant === 'card' ||
        variant === 'elevated' ||
        variant === 'muted' ||
        isOutsidePosition ||
        controlsPosition === 'top-right' ||
        controlsPosition.startsWith('bottom') ||
        indicatorsPosition === 'top' ||
        indicatorsPosition === 'bottom' ||
        Boolean(topControlsHeader) ||
        Boolean(showPlayButton);
    const clipOnRoot = Boolean(customRoundedClasses) && !hasOuterChrome && gap === 'none' && isSingleFlushCols;
    const forwardRoundedClasses = clipOnRoot ? '' : customRoundedClasses;

    const insetStyle: Record<string, string> = {};
    if (renderedIndicators && (indicatorsPosition === 'bottom-inside' || indicatorsPosition === 'inside')) {
        insetStyle['--vibe-slider-bottom-inset'] =
            resolvedIndicators === 'thumbnails' ? '4rem' : resolvedIndicators === 'progress' ? '1rem' : '2.25rem';
    }
    if (renderedIndicators && indicatorsPosition === 'top-inside') {
        insetStyle['--vibe-slider-top-inset'] =
            resolvedIndicators === 'thumbnails' ? '4rem' : resolvedIndicators === 'progress' ? '1rem' : '2.25rem';
    } else if (customSlots.fullscreen) {
        insetStyle['--vibe-slider-top-inset'] = '2.25rem';
    }
    if (showSideControls) {
        insetStyle['--vibe-slider-controls-inset'] = '2.5rem';
    }

    return (
        <SliderContext.Provider value={ctxValue}>
            <section
                ref={setRootRef}
                role="region"
                aria-roledescription="carousel"
                aria-label={label ?? 'Image slider'}
                tabIndex={keyboard ? 0 : undefined}
                onKeyDown={handleKeyDown}
                onMouseEnter={() => pauseOnHover && setIsPausedByHover(true)}
                onMouseLeave={() => pauseOnHover && setIsPausedByHover(false)}
                onFocusCapture={() => pauseOnFocus && setIsPausedByFocus(true)}
                onBlurCapture={() => pauseOnFocus && setIsPausedByFocus(false)}
                className={cn(
                    'vibe-slider group relative',
                    VARIANT_CLASSES[variant],
                    hoverRevealClass,
                    colConfig.isAuto && 'vibe-slider-cols-auto',
                    align === 'center' && 'vibe-slider-align-center',
                    isVertical && 'vibe-slider-vertical',
                    snap === 'proximity' && 'vibe-slider-snap-proximity',
                    snap === 'none' && 'vibe-slider-snap-none',
                    isSingleParkingLoop && 'vibe-slider-loop',
                    effectClass,
                    customSlots.fullscreen && 'vibe-slider-custom-fullscreen',
                    hasHeightClass && 'vibe-slider-has-height',
                    clipOnRoot && 'vibe-slider-root-clip overflow-hidden',
                    forwardRoundedClasses && 'vibe-slider-custom-radius',
                    className,
                )}
                style={{ ...trackStyle, ...insetStyle, ...style }}
                {...props}
            >
                {topControlsHeader}

                <div
                    className={cn(
                        'vibe-slider-viewport relative',
                        showOutsideControls && 'flex items-center gap-2 sm:gap-3',
                        !showOutsideControls && forwardRoundedClasses && cn('overflow-hidden', forwardRoundedClasses),
                    )}
                >
                    {showOutsideControls && <div className="shrink-0 z-20">{renderedPrev}</div>}

                    {showSideControls && (
                        <>
                            <div
                                className={cn(
                                    'pointer-events-none absolute z-10 flex items-center',
                                    isVertical ? 'top-2 left-1/2 -translate-x-1/2' : 'top-1/2 left-2 -translate-y-1/2',
                                )}
                            >
                                <div className="pointer-events-auto">{renderedPrev}</div>
                            </div>
                            <div
                                className={cn(
                                    'pointer-events-none absolute z-10 flex items-center',
                                    isVertical ? 'bottom-2 left-1/2 -translate-x-1/2' : 'top-1/2 right-2 -translate-y-1/2',
                                )}
                            >
                                <div className="pointer-events-auto">{renderedNext}</div>
                            </div>
                        </>
                    )}

                    {indicatorsPosition === 'top-inside' && renderedIndicators && (
                        <div className="pointer-events-none absolute inset-x-0 top-3 z-20 flex justify-center px-3">
                            <div className="pointer-events-auto">{renderedIndicators}</div>
                        </div>
                    )}

                    <div
                        ref={trackRef}
                        role="group"
                        tabIndex={0}
                        aria-label="Slides"
                        onPointerDown={handlePointerDown}
                        onPointerMove={handlePointerMove}
                        onPointerUp={endDrag}
                        onPointerCancel={endDrag}
                        className={cn(
                            'vibe-slider-track focus-visible:outline-2 focus-visible:outline-ring focus-visible:outline-offset-2',
                            showOutsideControls && 'flex-1 min-w-0',
                            forwardRoundedClasses,
                            isDragging && 'is-dragging cursor-grabbing',
                            peek && 'px-(--vibe-slider-peek)',
                        )}
                    >
                        {slideNodes.map((slide, idx) => {
                            const isSliderItemElement =
                                React.isValidElement(slide) && slide.type === SliderItem;
                            return (
                                <SlideIndexContext.Provider key={(React.isValidElement(slide) && slide.key) || idx} value={idx}>
                                    {isSliderItemElement ? (
                                        slide
                                    ) : (
                                        <div
                                            role="group"
                                            data-slide-index={idx}
                                            aria-roledescription="slide"
                                            aria-label={`Slide ${idx + 1} of ${totalSlides}`}
                                            className={cn(
                                                'vibe-slider-item',
                                                isStacked && idx === activeIndex && 'is-active',
                                            )}
                                        >
                                            {slide}
                                        </div>
                                    )}
                                </SlideIndexContext.Provider>
                            );
                        })}
                    </div>

                    {showOutsideControls && <div className="shrink-0 z-20">{renderedNext}</div>}

                    {customSlots.fullscreen && (
                        <div className="absolute top-2.5 right-2.5 z-10">{customSlots.fullscreen}</div>
                    )}

                    {(indicatorsPosition === 'inside' || indicatorsPosition === 'bottom-inside') && renderedIndicators && (
                        <div className="absolute inset-x-0 bottom-3 z-10 flex justify-center px-3">
                            {renderedIndicators}
                        </div>
                    )}
                </div>

                {(showPlayButton || (indicatorsPosition === 'bottom' && renderedIndicators) || (showGroupedControls && controlsPosition !== 'top-right')) && (
                    <div
                        className={cn(
                            'vibe-slider-outside-chrome mt-3 flex flex-wrap items-center gap-3',
                            controlsPosition === 'bottom-right' || controlsPosition === 'bottom-between'
                                ? 'justify-between'
                                : controlsPosition === 'bottom-left'
                                    ? 'justify-between flex-row-reverse'
                                    : 'justify-center',
                        )}
                    >
                        {showPlayButton &&
                            (React.isValidElement(playButton) ? (
                                playButton
                            ) : (
                                <button
                                    type="button"
                                    onClick={toggleAutoplay}
                                    aria-label={isPlaying ? 'Pause autoplay' : 'Play autoplay'}
                                    className="vibe-slider-control-btn inline-flex size-9 min-w-6 min-h-6 items-center justify-center rounded-full border border-white/15 bg-black/40 text-white/85 shadow-lg backdrop-blur-md transition-all hover:bg-black/70 hover:text-white active:scale-95 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80"
                                >
                                    {isPlaying ? (
                                        <svg className="size-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <rect x="6" y="4" width="4" height="16" rx="1" />
                                            <rect x="14" y="4" width="4" height="16" rx="1" />
                                        </svg>
                                    ) : (
                                        <svg className="size-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <polygon points="6 3 20 12 6 21 6 3" />
                                        </svg>
                                    )}
                                </button>
                            ))}

                        {indicatorsPosition === 'bottom' && renderedIndicators}

                        {showGroupedControls && controlsPosition !== 'top-right' && (
                            <div className="flex items-center gap-1.5">
                                {renderedPrev}
                                {renderedNext}
                            </div>
                        )}
                    </div>
                )}

                <p className="sr-only" role="status" aria-live="polite">
                    {statusMessage}
                </p>

                {fullscreen && (
                    <dialog
                        ref={lightboxRef}
                        aria-label="Fullscreen slide preview"
                        {...({ closedby: 'any' } as Record<string, unknown>)}
                        onClose={() => setLightboxOpen(false)}
                        onClick={(e) => {
                            if (e.target === lightboxRef.current) setLightboxOpen(false);
                        }}
                        className="vibe-modal vibe-image-lightbox m-auto max-w-4xl w-[94vw] rounded-2xl bg-neutral-950/95 text-white p-4 border border-white/10 shadow-2xl backdrop:bg-black/80"
                    >
                        <div className="flex items-center justify-between gap-3 pb-3 border-b border-white/10">
                            <span className="text-xs font-mono text-white/75">
                                {lightboxIndex + 1} / {Math.max(1, totalSlides)}
                            </span>
                            <div className="flex items-center gap-2">
                                <button
                                    type="button"
                                    onClick={() => {
                                        const nextIdx = (lightboxIndex - 1 + totalSlides) % Math.max(1, totalSlides);
                                        setLightboxIndex(nextIdx);
                                        commitIndex(nextIdx, { instant: true });
                                    }}
                                    aria-label="Previous fullscreen slide"
                                    className="inline-flex size-8 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80"
                                >
                                    <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <path d="m15 18-6-6 6-6" />
                                    </svg>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => {
                                        const nextIdx = (lightboxIndex + 1) % Math.max(1, totalSlides);
                                        setLightboxIndex(nextIdx);
                                        commitIndex(nextIdx, { instant: true });
                                    }}
                                    aria-label="Next fullscreen slide"
                                    className="inline-flex size-8 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80"
                                >
                                    <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setLightboxOpen(false)}
                                    aria-label="Close fullscreen"
                                    className="inline-flex size-8 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80"
                                >
                                    <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <path d="M18 6 6 18M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div className="vibe-lightbox-slide-stage mt-3 flex flex-col items-center justify-center min-h-75">
                            {currentLightboxMedia?.src ? (
                                <img
                                    src={currentLightboxMedia.src}
                                    alt={currentLightboxMedia.alt ?? `Slide ${lightboxIndex + 1}`}
                                    className="max-h-[75vh] w-auto rounded-lg object-contain"
                                />
                            ) : (
                                <div className="w-full p-4">{slideNodes[lightboxIndex]}</div>
                            )}
                            {currentLightboxMedia?.caption && (
                                <p className="mt-2 text-xs text-white/75">{currentLightboxMedia.caption}</p>
                            )}
                        </div>
                    </dialog>
                )}
            </section>
        </SliderContext.Provider>
    );
},
);
Slider.displayName = 'Slider';
