import React from 'react';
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
    goTo: (index: number, options?: {
        instant?: boolean;
        announce?: boolean;
        fromMarker?: boolean;
    }) => void;
    prev: () => void;
    next: () => void;
    toggleAutoplay: () => void;
    openFullscreen: (index?: number) => void;
    registerSlideMedia: (index: number, meta: SlideMediaMeta | null) => void;
}
export declare function useSlider(): SliderContextValue;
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
export declare const SliderItem: React.ForwardRefExoticComponent<SliderItemProps & React.RefAttributes<HTMLDivElement>>;
export interface SliderCaptionProps extends React.HTMLAttributes<HTMLDivElement> {
    children?: React.ReactNode;
}
export declare const SliderCaption: React.ForwardRefExoticComponent<SliderCaptionProps & React.RefAttributes<HTMLDivElement>>;
export interface SliderNavButtonProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    children?: React.ReactNode;
}
export declare const SliderPrev: React.ForwardRefExoticComponent<SliderNavButtonProps & React.RefAttributes<HTMLButtonElement>>;
export declare const SliderNext: React.ForwardRefExoticComponent<SliderNavButtonProps & React.RefAttributes<HTMLButtonElement>>;
export declare const SliderFullscreen: React.ForwardRefExoticComponent<SliderNavButtonProps & React.RefAttributes<HTMLButtonElement>>;
export declare const SliderIndicators: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLElement> & React.RefAttributes<HTMLElement>>;
export declare const Slider: React.ForwardRefExoticComponent<SliderProps & React.RefAttributes<HTMLElement>>;
export {};
