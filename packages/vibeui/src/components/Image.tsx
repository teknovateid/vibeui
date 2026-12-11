import * as React from 'react';
import { cn } from '../lib/cn';
import { useDialogController } from '../hooks/useDialogController';

export interface VibeGalleryImageItem {
    src: string;
    alt?: string;
    caption?: React.ReactNode;
}

interface ImageGalleryContextValue {
    register: (item: VibeGalleryImageItem) => number;
    openLightboxAt: (src: string, alt?: string, caption?: React.ReactNode) => void;
    isOpen: boolean;
    closeLightbox: () => void;
    items: VibeGalleryImageItem[];
    currentIndex: number;
    setCurrentIndex: React.Dispatch<React.SetStateAction<number>>;
}

const ImageGalleryContext = React.createContext<ImageGalleryContextValue | null>(null);

export interface ImageGalleryProps extends React.HTMLAttributes<HTMLDivElement> {
    group?: string;
}

export function ImageGallery({ group = 'default', className, children, ...props }: ImageGalleryProps) {
    const [items, setItems] = React.useState<VibeGalleryImageItem[]>([]);
    const [isOpen, setIsOpen] = React.useState(false);
    const [currentIndex, setCurrentIndex] = React.useState(0);

    const register = React.useCallback((item: VibeGalleryImageItem) => {
        setItems((prev) => {
            const exists = prev.findIndex((x) => x.src === item.src);
            if (exists !== -1) return prev;
            return [...prev, item];
        });
        return 0;
    }, []);

    const openLightboxAt = React.useCallback(
        (src: string, alt?: string, caption?: React.ReactNode) => {
            setItems((prev) => {
                const idx = prev.findIndex((x) => x.src === src);
                if (idx !== -1) {
                    setCurrentIndex(idx);
                    return prev;
                }
                const next = [...prev, { src, alt, caption }];
                setCurrentIndex(next.length - 1);
                return next;
            });
            setIsOpen(true);
        },
        [],
    );

    const closeLightbox = React.useCallback(() => setIsOpen(false), []);

    return (
        <ImageGalleryContext.Provider
            value={{ register, openLightboxAt, isOpen, closeLightbox, items, currentIndex, setCurrentIndex }}
        >
            <div data-vibe-gallery={group} className={cn('vibe-image-gallery', className)} {...props}>
                {children}
                <ImageLightbox />
            </div>
        </ImageGalleryContext.Provider>
    );
}

export interface ImageLightboxProps {
    open?: boolean;
    onOpenChange?: (open: boolean) => void;
    src?: string;
    alt?: string;
    caption?: React.ReactNode;
}

export function ImageLightbox({
    open: controlledOpen,
    onOpenChange,
    src: standaloneSrc,
    alt: standaloneAlt,
    caption: standaloneCaption,
}: ImageLightboxProps) {
    const galleryCtx = React.useContext(ImageGalleryContext);
    const [zoomLevel, setZoomLevel] = React.useState(1);

    const isOpen = controlledOpen ?? galleryCtx?.isOpen ?? false;
    const setOpen = onOpenChange ?? ((next: boolean) => !next && galleryCtx?.closeLightbox());

    const activeItem: VibeGalleryImageItem | null = standaloneSrc
        ? { src: standaloneSrc, alt: standaloneAlt, caption: standaloneCaption }
        : (galleryCtx?.items[galleryCtx.currentIndex] ?? null);

    const total = galleryCtx?.items.length ?? 0;
    const idx = galleryCtx?.currentIndex ?? 0;

    React.useEffect(() => {
        if (isOpen) setZoomLevel(1);
    }, [isOpen, idx]);

    const { dialogRef, requestClose, dialogEventProps } = useDialogController({
        open: isOpen,
        onOpenChange: setOpen,
        dismissible: true,
    });

    if (!activeItem) return null;

    const handleDownload = () => {
        if (!activeItem.src || typeof document === 'undefined') return;
        const a = document.createElement('a');
        a.href = activeItem.src;
        a.download = activeItem.alt ? `${activeItem.alt.replace(/\s+/g, '-').toLowerCase()}.png` : 'image';
        a.click();
    };

    return (
        <dialog
            ref={dialogRef}
            aria-label={activeItem.alt || 'Image lightbox'}
            {...({ closedby: 'any' } as Record<string, unknown>)}
            {...dialogEventProps}
            className="vibe-modal vibe-image-lightbox open:flex m-0 max-w-none max-h-none w-full h-full flex-col justify-between bg-black/95 backdrop-blur-md select-none text-white overflow-hidden border-0 p-0 backdrop:bg-black/90"
        >
            <div className="relative z-30 flex items-center justify-between px-4 py-3 sm:px-6 bg-linear-to-b from-black/80 via-black/40 to-transparent">
                <div>
                    {galleryCtx && total > 1 ? (
                        <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-medium text-neutral-200 tabular-nums">
                            {idx + 1} / {total}
                        </div>
                    ) : null}
                </div>

                <div className="flex items-center gap-1.5 sm:gap-2">
                    <button
                        type="button"
                        disabled={zoomLevel <= 1}
                        onClick={() => setZoomLevel((z) => Math.max(1, Number((z - 0.5).toFixed(1))))}
                        aria-label="Zoom out"
                        className="size-8 sm:size-9 rounded-full bg-white/10 hover:bg-white/20 disabled:opacity-30 text-neutral-200 hover:text-white flex items-center justify-center cursor-pointer"
                    >
                        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" x2="16.65" y1="21" y2="16.65" />
                            <line x1="8" x2="14" y1="11" y2="11" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        onClick={() => setZoomLevel(1)}
                        aria-label="Reset zoom"
                        className="px-2.5 py-1 rounded-full bg-white/10 hover:bg-white/20 text-xs font-mono font-medium text-neutral-200 cursor-pointer min-w-12 text-center"
                    >
                        {Math.round(zoomLevel * 100)}%
                    </button>
                    <button
                        type="button"
                        disabled={zoomLevel >= 3}
                        onClick={() => setZoomLevel((z) => Math.min(3, Number((z + 0.5).toFixed(1))))}
                        aria-label="Zoom in"
                        className="size-8 sm:size-9 rounded-full bg-white/10 hover:bg-white/20 disabled:opacity-30 text-neutral-200 hover:text-white flex items-center justify-center cursor-pointer"
                    >
                        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" x2="16.65" y1="21" y2="16.65" />
                            <line x1="11" x2="11" y1="8" y2="14" />
                            <line x1="8" x2="14" y1="11" y2="11" />
                        </svg>
                    </button>
                    <div className="h-4 w-px bg-white/20 mx-1" />
                    <button
                        type="button"
                        onClick={handleDownload}
                        aria-label="Download image"
                        className="size-8 sm:size-9 rounded-full bg-white/10 hover:bg-white/20 text-neutral-200 hover:text-white flex items-center justify-center cursor-pointer"
                    >
                        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" x2="12" y1="15" y2="3" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        onClick={requestClose}
                        aria-label="Close image preview"
                        className="size-8 sm:size-9 rounded-full bg-white/10 hover:bg-white/20 text-neutral-200 hover:text-white flex items-center justify-center cursor-pointer"
                    >
                        ×
                    </button>
                </div>
            </div>

            <div className="relative flex-1 flex items-center justify-center p-4 overflow-hidden">
                {galleryCtx && total > 1 ? (
                    <button
                        type="button"
                        onClick={() => galleryCtx.setCurrentIndex((i) => (i - 1 + total) % total)}
                        aria-label="Previous image"
                        className="absolute left-4 z-20 size-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer"
                    >
                        ‹
                    </button>
                ) : null}

                <img
                    src={activeItem.src}
                    alt={activeItem.alt ?? ''}
                    style={{ transform: `scale(${zoomLevel})` }}
                    className="max-h-[82dvh] max-w-full rounded-xl object-contain transition-transform duration-200"
                />

                {galleryCtx && total > 1 ? (
                    <button
                        type="button"
                        onClick={() => galleryCtx.setCurrentIndex((i) => (i + 1) % total)}
                        aria-label="Next image"
                        className="absolute right-4 z-20 size-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer"
                    >
                        ›
                    </button>
                ) : null}
            </div>

            {activeItem.caption ? (
                <div className="px-6 py-3 text-center text-xs text-neutral-300 bg-linear-to-t from-black/75 to-transparent">
                    {activeItem.caption}
                </div>
            ) : (
                <div />
            )}
        </dialog>
    );
}

export interface VibeImageProps extends React.ImgHTMLAttributes<HTMLImageElement> {
    name?: string;
    initials?: string;
    fallback?: string | 'initials' | 'placeholder' | 'none';
    caption?: React.ReactNode;
    skeleton?: boolean;
    lazy?: boolean;
    priority?: boolean;
    zoom?: boolean;
    preview?: boolean;
    previewSrc?: string;
    zoomIcon?: boolean;
    aspectRatio?: 'auto' | 'square' | 'video' | 'portrait';
    wrapperClassName?: string;
}

const ASPECT_MAP = {
    auto: '',
    square: 'aspect-square',
    video: 'aspect-video',
    portrait: 'aspect-[3/4]',
};

const FALLBACK_SVG =
    'data:image/svg+xml;utf8,' +
    encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 180" fill="none"><rect width="320" height="180" fill="#18181b"/><path d="M125 112l22-24 18 19 14-14 26 26H110l15-7z" fill="#3f3f46"/><circle cx="136" cy="70" r="10" fill="#52525b"/></svg>',
    );

function deriveInitials(raw?: string): string {
    if (!raw?.trim()) return '';
    const words = raw.trim().split(/\s+/);
    if (words.length >= 2) return `${words[0][0]}${words[words.length - 1][0]}`.toUpperCase();
    return words[0].slice(0, 2).toUpperCase();
}

export function VibeImage({
    src,
    alt = '',
    name,
    initials,
    fallback = FALLBACK_SVG,
    caption,
    skeleton = true,
    lazy = true,
    priority = false,
    zoom = false,
    preview = false,
    previewSrc,
    zoomIcon = true,
    aspectRatio = 'auto',
    wrapperClassName,
    className,
    ...props
}: VibeImageProps) {
    const galleryCtx = React.useContext(ImageGalleryContext);
    const [loaded, setLoaded] = React.useState(false);
    const [failed, setFailed] = React.useState(false);
    const [lightboxOpen, setLightboxOpen] = React.useState(false);

    React.useEffect(() => {
        setFailed(false);
        setLoaded(false);
    }, [src]);

    const hasValidSrc = Boolean(src && src !== 'null' && src !== 'undefined' && src !== '/storage' && src !== '/storage/');
    const resolvedAlt = alt || name || '';
    const canZoom = Boolean((zoom || preview) && hasValidSrc);
    const lightboxSrc = previewSrc ?? src ?? '';

    React.useEffect(() => {
        if (galleryCtx && canZoom && lightboxSrc) {
            galleryCtx.register({ src: lightboxSrc, alt: resolvedAlt, caption });
        }
    }, [canZoom, caption, galleryCtx, lightboxSrc, resolvedAlt]);

    const derivedInitials = initials?.trim().toUpperCase() || deriveInitials(name ?? (fallback === 'initials' ? resolvedAlt : ''));
    const useInitialsFallback = (failed || !hasValidSrc) && (fallback === 'initials' || (Boolean(derivedInitials) && fallback === FALLBACK_SVG));
    const usePlaceholderFallback = (failed || !hasValidSrc) && fallback === 'placeholder';
    const resolvedSrc = failed || !hasValidSrc ? (typeof fallback === 'string' && !['initials', 'placeholder', 'none'].includes(fallback) ? fallback : FALLBACK_SVG) : src;

    const handleOpenZoom = () => {
        if (!canZoom) return;
        if (galleryCtx) {
            galleryCtx.openLightboxAt(lightboxSrc, resolvedAlt, caption);
        } else {
            setLightboxOpen(true);
        }
    };

    return (
        <figure className={cn('space-y-1.5', wrapperClassName)}>
            <div className={cn('vibe-image relative overflow-hidden bg-muted', ASPECT_MAP[aspectRatio])}>
                {skeleton && !loaded && !useInitialsFallback && !usePlaceholderFallback ? (
                    <div aria-hidden="true" className="vibe-image-skeleton absolute inset-0 animate-pulse bg-muted" />
                ) : null}

                {useInitialsFallback ? (
                    <div className="w-full h-full min-h-24 flex items-center justify-center bg-muted text-muted-foreground font-semibold text-lg select-none">
                        {derivedInitials || '?'}
                    </div>
                ) : usePlaceholderFallback ? (
                    <div className="w-full h-full min-h-24 flex items-center justify-center bg-muted text-muted-foreground/50">
                        <svg className="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                            <rect width="18" height="18" x="3" y="3" rx="2" />
                            <circle cx="8.5" cy="8.5" r="1.5" />
                            <path d="m21 15-5-5L5 21" />
                        </svg>
                    </div>
                ) : (
                    <img
                        src={resolvedSrc}
                        alt={resolvedAlt}
                        loading={priority ? 'eager' : lazy ? 'lazy' : undefined}
                        fetchPriority={priority ? 'high' : undefined}
                        onLoad={() => setLoaded(true)}
                        onError={() => {
                            setFailed(true);
                            setLoaded(true);
                        }}
                        className={cn(
                            'w-full h-full object-cover transition-opacity duration-300',
                            loaded ? 'opacity-100' : 'opacity-0',
                            canZoom && 'cursor-zoom-in',
                            className,
                        )}
                        onClick={canZoom ? handleOpenZoom : undefined}
                        {...props}
                    />
                )}

                {canZoom && zoomIcon ? (
                    <button
                        type="button"
                        aria-label={`Zoom image: ${resolvedAlt || 'preview'}`}
                        onClick={handleOpenZoom}
                        className="absolute bottom-2.5 right-2.5 inline-flex size-7 items-center justify-center rounded-lg bg-background/85 text-foreground border border-border shadow-xs hover:bg-background cursor-pointer"
                    >
                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.3-4.3M11 8v6M8 11h6" strokeLinecap="round" />
                        </svg>
                    </button>
                ) : null}
            </div>

            {caption ? <figcaption className="text-xs text-muted-foreground">{caption}</figcaption> : null}

            {!galleryCtx && canZoom ? (
                <ImageLightbox
                    open={lightboxOpen}
                    onOpenChange={setLightboxOpen}
                    src={lightboxSrc}
                    alt={resolvedAlt}
                    caption={caption}
                />
            ) : null}
        </figure>
    );
}

