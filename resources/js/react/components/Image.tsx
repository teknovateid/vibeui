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
    unregister: (src: string) => void;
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

export const ImageGallery = React.forwardRef<HTMLDivElement, ImageGalleryProps>(
    ({ group = 'default', className, children, ...props }, ref) => {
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

        const unregister = React.useCallback((src: string) => {
            setItems((prev) => prev.filter((x) => x.src !== src));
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

        const contextValue = React.useMemo(
            () => ({ register, unregister, openLightboxAt, isOpen, closeLightbox, items, currentIndex, setCurrentIndex }),
            [closeLightbox, currentIndex, isOpen, items, openLightboxAt, register, unregister],
        );

        return (
            <ImageGalleryContext.Provider value={contextValue}>
                <div ref={ref} data-vibe-gallery={group} className={cn('vibe-image-gallery', className)} {...props}>
                    {children}
                    <ImageLightbox />
                </div>
            </ImageGalleryContext.Provider>
        );
    },
);
ImageGallery.displayName = 'ImageGallery';

export interface ImageLightboxProps {
    open?: boolean;
    onOpenChange?: (open: boolean) => void;
    src?: string;
    alt?: string;
    caption?: React.ReactNode;
}

export const ImageLightbox = React.forwardRef<HTMLDialogElement, ImageLightboxProps>(
    ({ open: controlledOpen, onOpenChange, src: standaloneSrc, alt: standaloneAlt, caption: standaloneCaption }, forwardedRef) => {
        const galleryCtx = React.useContext(ImageGalleryContext);
        const [zoomLevel, setZoomLevel] = React.useState(1);
        const [panOffset, setPanOffset] = React.useState({ x: 0, y: 0 });
        const [isPanning, setIsPanning] = React.useState(false);
        const [isDownloading, setIsDownloading] = React.useState(false);
        const stageRef = React.useRef<HTMLDivElement | null>(null);
        const dragRef = React.useRef<{ active: boolean; startX: number; startY: number; originX: number; originY: number }>({
            active: false,
            startX: 0,
            startY: 0,
            originX: 0,
            originY: 0,
        });

        const isOpen = controlledOpen ?? galleryCtx?.isOpen ?? false;
        const setOpen = onOpenChange ?? ((next: boolean) => !next && galleryCtx?.closeLightbox());

        const activeItem: VibeGalleryImageItem | null = standaloneSrc
            ? { src: standaloneSrc, alt: standaloneAlt, caption: standaloneCaption }
            : (galleryCtx?.items[galleryCtx.currentIndex] ?? null);

        const total = galleryCtx?.items.length ?? 0;
        const idx = galleryCtx?.currentIndex ?? 0;

        React.useEffect(() => {
            if (isOpen) {
                setZoomLevel(1);
                setPanOffset({ x: 0, y: 0 });
                setIsPanning(false);
            }
        }, [isOpen, idx]);

        React.useEffect(() => {
            if (zoomLevel <= 1) {
                setPanOffset({ x: 0, y: 0 });
            }
        }, [zoomLevel]);

        const applyZoom = React.useCallback((updater: number | ((z: number) => number)) => {
            setZoomLevel((prev) => {
                const raw = typeof updater === 'function' ? updater(prev) : updater;
                return Math.min(3, Math.max(1, Number(raw.toFixed(2))));
            });
        }, []);

        React.useEffect(() => {
            if (!isOpen || typeof window === 'undefined') return;
            const handleKeyDown = (e: KeyboardEvent) => {
                if (e.metaKey || e.ctrlKey || e.altKey) return;
                if (e.key === 'ArrowLeft' && galleryCtx && total > 1) {
                    e.preventDefault();
                    galleryCtx.setCurrentIndex((i) => (i - 1 + total) % total);
                } else if (e.key === 'ArrowRight' && galleryCtx && total > 1) {
                    e.preventDefault();
                    galleryCtx.setCurrentIndex((i) => (i + 1) % total);
                } else if (e.key === '+' || e.key === '=') {
                    e.preventDefault();
                    applyZoom((z) => z + 0.5);
                } else if (e.key === '-' || e.key === '_') {
                    e.preventDefault();
                    applyZoom((z) => z - 0.5);
                } else if (e.key === '0') {
                    e.preventDefault();
                    setZoomLevel(1);
                    setPanOffset({ x: 0, y: 0 });
                }
            };
            window.addEventListener('keydown', handleKeyDown);
            return () => window.removeEventListener('keydown', handleKeyDown);
        }, [applyZoom, galleryCtx, isOpen, total]);

        const { dialogRef, requestClose, dialogEventProps } = useDialogController({
            open: isOpen,
            onOpenChange: setOpen,
            dismissible: true,
        });

        const setDialogRef = React.useCallback(
            (node: HTMLDialogElement | null) => {
                (dialogRef as React.MutableRefObject<HTMLDialogElement | null>).current = node;
                if (typeof forwardedRef === 'function') {
                    forwardedRef(node);
                } else if (forwardedRef && typeof forwardedRef === 'object') {
                    (forwardedRef as React.MutableRefObject<HTMLDialogElement | null>).current = node;
                }
            },
            [dialogRef, forwardedRef],
        );

        React.useEffect(() => {
            const targetEl: HTMLElement | null = dialogRef.current ?? stageRef.current;
            if (!isOpen || !targetEl) return;
            const onWheel = (e: WheelEvent) => {
                if (!e.ctrlKey && !e.metaKey) return;
                if (Math.abs(e.deltaY) < 1) return;
                e.preventDefault();
                const step = e.deltaY < 0 ? 0.25 : -0.25;
                applyZoom((z) => z + step);
            };
            targetEl.addEventListener('wheel', onWheel, { passive: false });
            return () => targetEl.removeEventListener('wheel', onWheel);
        }, [applyZoom, dialogRef, isOpen]);

        if (!activeItem) return null;

        const handleDownload = async () => {
            if (!activeItem.src || typeof document === 'undefined' || isDownloading) return;
            const url = activeItem.src;
            let baseName = (activeItem.alt || 'image')
                .trim()
                .toLowerCase()
                .replace(/[^a-z0-9_\-\s]/gi, '')
                .replace(/\s+/g, '-');
            if (!baseName || baseName === '-') baseName = 'image';

            const resolveExt = (mime: string) => {
                if (mime.includes('png')) return 'png';
                if (mime.includes('webp')) return 'webp';
                if (mime.includes('svg')) return 'svg';
                if (mime.includes('gif')) return 'gif';
                if (mime.includes('avif')) return 'avif';
                if (mime.includes('jpeg') || mime.includes('jpg')) return 'jpg';
                const match = url.match(/\.([a-zA-Z0-9]{2,5})(?:[?#].*)?$/);
                return match?.[1] ? match[1].toLowerCase() : 'png';
            };
            const buildFilename = (mime = '') => {
                const ext = resolveExt(mime);
                return baseName.endsWith(`.${ext}`) ? baseName : `${baseName}.${ext}`;
            };
            const triggerBlobDownload = (blob: Blob, filename: string) => {
                const blobUrl = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.style.display = 'none';
                a.href = blobUrl;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                setTimeout(() => URL.revokeObjectURL(blobUrl), 3000);
            };

            let sameOrigin = false;
            try {
                const parsed = new URL(url, window.location.href);
                sameOrigin = parsed.protocol === 'data:' || parsed.protocol === 'blob:' || parsed.origin === window.location.origin;
            } catch {
                sameOrigin = true;
            }

            setIsDownloading(true);
            try {
                try {
                    const response = await fetch(
                        url,
                        sameOrigin ? {} : { mode: 'cors', credentials: 'omit', cache: 'no-store' },
                    );
                    if (response.ok) {
                        const blob = await response.blob();
                        if (blob.size > 0 && (!blob.type || !blob.type.includes('text/html'))) {
                            triggerBlobDownload(blob, buildFilename(blob.type));
                            return;
                        }
                    }
                } catch {
                    // Fallback below
                }

                if (!sameOrigin && !url.startsWith('data:') && !url.startsWith('blob:')) {
                    try {
                        const win = window as unknown as { VIBE_IMAGE_DOWNLOAD_URL?: string };
                        const proxyEndpoint = win.VIBE_IMAGE_DOWNLOAD_URL || '/vibe-api/media/download';
                        const proxyUrl = `${proxyEndpoint}?url=${encodeURIComponent(url)}&name=${encodeURIComponent(baseName)}`;
                        const proxyRes = await fetch(proxyUrl, { credentials: 'same-origin' });
                        const proxyType = (proxyRes.headers.get('content-type') || '').toLowerCase();
                        if (proxyRes.ok && proxyType && !proxyType.includes('text/html')) {
                            const blob = await proxyRes.blob();
                            if (blob.size > 0) {
                                triggerBlobDownload(blob, buildFilename(blob.type || proxyType));
                                return;
                            }
                        }
                    } catch {
                        // Fallback below
                    }
                }

                const a = document.createElement('a');
                a.style.display = 'none';
                a.href = url;
                a.download = buildFilename();
                if (!sameOrigin) {
                    a.target = '_blank';
                    a.rel = 'noopener noreferrer';
                }
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            } finally {
                setIsDownloading(false);
            }
        };

        const handleStagePointerDown = (e: React.PointerEvent<HTMLImageElement>) => {
            if (zoomLevel <= 1 || e.button !== 0) return;
            dragRef.current = {
                active: true,
                startX: e.clientX,
                startY: e.clientY,
                originX: panOffset.x,
                originY: panOffset.y,
            };
            setIsPanning(true);
            try {
                e.currentTarget.setPointerCapture?.(e.pointerId);
            } catch {
                // ignore unsupported capture
            }
        };

        const handleStagePointerMove = (e: React.PointerEvent<HTMLImageElement>) => {
            if (!dragRef.current.active) return;
            setPanOffset({
                x: dragRef.current.originX + (e.clientX - dragRef.current.startX),
                y: dragRef.current.originY + (e.clientY - dragRef.current.startY),
            });
        };

        const endPan = () => {
            dragRef.current.active = false;
            setIsPanning(false);
        };

        return (
            <dialog
                ref={setDialogRef}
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
                            onClick={() => applyZoom((z) => z - 0.5)}
                            aria-label="Zoom out"
                            className="size-9 rounded-full bg-white/10 hover:bg-white/20 disabled:opacity-30 text-neutral-200 hover:text-white flex items-center justify-center cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80"
                        >
                            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                <circle cx="11" cy="11" r="8" />
                                <line x1="21" x2="16.65" y1="21" y2="16.65" />
                                <line x1="8" x2="14" y1="11" y2="11" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            onClick={() => {
                                setZoomLevel(1);
                                setPanOffset({ x: 0, y: 0 });
                            }}
                            aria-label="Reset zoom"
                            className="px-2.5 min-h-9 py-1 rounded-full bg-white/10 hover:bg-white/20 text-xs font-mono font-medium text-neutral-200 cursor-pointer min-w-12 text-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80"
                        >
                            {Math.round(zoomLevel * 100)}%
                        </button>
                        <button
                            type="button"
                            disabled={zoomLevel >= 3}
                            onClick={() => applyZoom((z) => z + 0.5)}
                            aria-label="Zoom in"
                            className="size-9 rounded-full bg-white/10 hover:bg-white/20 disabled:opacity-30 text-neutral-200 hover:text-white flex items-center justify-center cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80"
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
                            disabled={isDownloading}
                            onClick={handleDownload}
                            aria-label="Download image"
                            className="size-9 rounded-full bg-white/10 hover:bg-white/20 disabled:opacity-50 text-neutral-200 hover:text-white flex items-center justify-center cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80"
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
                            className="size-9 rounded-full bg-white/10 hover:bg-white/20 text-neutral-200 hover:text-white flex items-center justify-center cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80"
                        >
                            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M18 6 6 18M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div
                    ref={stageRef}
                    onClick={(e) => {
                        if (e.target === e.currentTarget) requestClose();
                    }}
                    className="relative flex-1 flex items-center justify-center p-4 overflow-hidden"
                >
                    {galleryCtx && total > 1 ? (
                        <button
                            type="button"
                            onClick={() => galleryCtx.setCurrentIndex((i) => (i - 1 + total) % total)}
                            aria-label="Previous image"
                            className="absolute left-4 z-20 size-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80"
                        >
                            <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                <path strokeLinecap="round" strokeLinejoin="round" d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                    ) : null}

                    <img
                        src={activeItem.src}
                        alt={activeItem.alt ?? ''}
                        draggable={false}
                        onPointerDown={handleStagePointerDown}
                        onPointerMove={handleStagePointerMove}
                        onPointerUp={endPan}
                        onPointerCancel={endPan}
                        onDoubleClick={() => {
                            if (zoomLevel > 1) {
                                setZoomLevel(1);
                                setPanOffset({ x: 0, y: 0 });
                            } else {
                                setZoomLevel(2);
                            }
                        }}
                        style={{
                            transform: `translate3d(${panOffset.x}px, ${panOffset.y}px, 0) scale(${zoomLevel})`,
                            touchAction: zoomLevel > 1 ? 'none' : 'auto',
                        }}
                        className={cn(
                            'max-h-[82dvh] max-w-full rounded-xl object-contain select-none',
                            isPanning ? 'transition-none cursor-grabbing' : 'transition-transform duration-200',
                            zoomLevel > 1 && !isPanning && 'cursor-grab',
                        )}
                    />

                    {galleryCtx && total > 1 ? (
                        <button
                            type="button"
                            onClick={() => galleryCtx.setCurrentIndex((i) => (i + 1) % total)}
                            aria-label="Next image"
                            className="absolute right-4 z-20 size-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80"
                        >
                            <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                <path strokeLinecap="round" strokeLinejoin="round" d="m9 18 6-6-6-6" />
                            </svg>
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
    },
);
ImageLightbox.displayName = 'ImageLightbox';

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
    standalone?: boolean;
    zoomIcon?: boolean;
    aspectRatio?: 'auto' | 'square' | 'video' | 'portrait';
    aspect?: 'auto' | 'square' | 'video' | 'portrait' | '4/3' | '3/2' | '21/9' | '1/1' | '16/9' | (string & {});
    wrapperClassName?: string;
    imgClassName?: string;
    initialsClassName?: string;
}

const ASPECT_MAP: Record<string, string> = {
    auto: '',
    square: 'aspect-square',
    '1/1': 'aspect-square',
    '1:1': 'aspect-square',
    video: 'aspect-video',
    '16/9': 'aspect-video',
    '16:9': 'aspect-video',
    portrait: 'aspect-[3/4]',
    '3/4': 'aspect-[3/4]',
    '4/3': 'aspect-[4/3]',
    '4:3': 'aspect-[4/3]',
    '3/2': 'aspect-[3/2]',
    '3:2': 'aspect-[3/2]',
    '21/9': 'aspect-[21/9]',
    '21:9': 'aspect-[21/9]',
};

function resolveAspectClass(raw?: string): string {
    if (!raw || raw === 'auto') return '';
    if (raw in ASPECT_MAP) return ASPECT_MAP[raw];
    return raw.startsWith('aspect-') ? raw : `aspect-[${raw}]`;
}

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

export const VibeImage = React.forwardRef<HTMLImageElement, VibeImageProps>(
    (
        {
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
            standalone = false,
            zoomIcon = true,
            aspectRatio = 'auto',
            aspect,
            wrapperClassName,
            imgClassName,
            initialsClassName,
            className,
            fetchPriority,
            decoding = 'async',
            ...props
        },
        ref,
    ) => {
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
        const effectiveGallery = standalone ? null : galleryCtx;
        const registerInGallery = effectiveGallery?.register;
        const unregisterInGallery = effectiveGallery?.unregister;

        React.useEffect(() => {
            if (!registerInGallery || !unregisterInGallery || !canZoom || !lightboxSrc) return;
            registerInGallery({ src: lightboxSrc, alt: resolvedAlt, caption });
            return () => unregisterInGallery(lightboxSrc);
        }, [canZoom, caption, lightboxSrc, registerInGallery, resolvedAlt, unregisterInGallery]);

        const derivedInitials = initials?.trim().toUpperCase() || deriveInitials(name ?? (fallback === 'initials' ? resolvedAlt : ''));
        const isBroken = failed || !hasValidSrc;
        const useNoneFallback = isBroken && fallback === 'none';
        const useInitialsFallback = isBroken && (fallback === 'initials' || (Boolean(derivedInitials) && fallback === FALLBACK_SVG));
        const usePlaceholderFallback = isBroken && fallback === 'placeholder';
        const resolvedSrc = isBroken
            ? typeof fallback === 'string' && !['initials', 'placeholder', 'none'].includes(fallback)
                ? fallback
                : FALLBACK_SVG
            : src;

        const handleOpenZoom = React.useCallback(() => {
            if (!canZoom) return;
            if (effectiveGallery) {
                effectiveGallery.openLightboxAt(lightboxSrc, resolvedAlt, caption);
            } else {
                setLightboxOpen(true);
            }
        }, [canZoom, caption, effectiveGallery, lightboxSrc, resolvedAlt]);

        const resolvedAspectClass = resolveAspectClass(aspect ?? aspectRatio);
        const resolvedFetchPriority = priority ? 'high' : fetchPriority;

        return (
            <figure
                className={cn(
                    'vibe-image relative inline-flex flex-col group/image',
                    !caption && 'bg-secondary text-secondary-foreground',
                    canZoom && 'vibe-image-zoom',
                    canZoom && !zoomIcon && 'cursor-zoom-in focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                    wrapperClassName,
                )}
                role={canZoom && !zoomIcon ? 'button' : undefined}
                tabIndex={canZoom && !zoomIcon ? 0 : undefined}
                aria-label={canZoom && !zoomIcon ? `Zoom image: ${resolvedAlt || 'preview'}` : undefined}
                onClick={canZoom && !zoomIcon ? handleOpenZoom : undefined}
                onKeyDown={
                    canZoom && !zoomIcon
                        ? (e) => {
                              if (e.key === 'Enter' || e.key === ' ') {
                                  e.preventDefault();
                                  handleOpenZoom();
                              }
                          }
                        : undefined
                }
            >
                <div className={cn('relative w-full overflow-hidden rounded-[inherit]', resolvedAspectClass)}>
                    {skeleton && !loaded && !useInitialsFallback && !usePlaceholderFallback && !useNoneFallback ? (
                        <div aria-hidden="true" className="vibe-image-skeleton absolute inset-0 animate-pulse bg-muted rounded-[inherit] z-10 pointer-events-none" />
                    ) : null}

                    {useNoneFallback ? null : useInitialsFallback ? (
                        <div
                            className={cn(
                                'vibe-image-fallback w-full h-full min-h-25 flex items-center justify-center bg-muted text-muted-foreground font-semibold text-lg select-none rounded-[inherit] transition-opacity duration-300',
                                initialsClassName,
                            )}
                        >
                            {derivedInitials || '?'}
                        </div>
                    ) : usePlaceholderFallback ? (
                        <div className="vibe-image-fallback w-full h-full min-h-25 flex flex-col items-center justify-center p-4 bg-muted/50 border border-dashed border-border text-muted-foreground rounded-[inherit] transition-opacity duration-300">
                            <svg className="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <circle cx="8.5" cy="8.5" r="1.5" />
                                <path d="M2.5 12c0-4.714 0-7.071 1.464-8.536C5.43 2 7.786 2 12.5 2c4.714 0 7.071 0 8.536 1.464C22.5 4.93 22.5 7.286 22.5 12c0 4.714 0 7.071-1.464 8.536C19.57 22 17.214 22 12.5 22c-4.714 0-7.071 0-8.536-1.464C2.5 19.07 2.5 16.714 2.5 12Z" />
                                <path d="m2.5 16.5 5.5-5.5a2 2 0 0 1 2.8 0l7.2 7.2" />
                                <path d="m15.5 15.5 1.8-1.8a2 2 0 0 1 2.8 0l2.4 2.3" />
                            </svg>
                            <span className="text-xs mt-1 font-medium text-center line-clamp-1 max-w-full px-1">
                                {resolvedAlt || 'Failed to load image'}
                            </span>
                        </div>
                    ) : (
                        <img
                            ref={ref}
                            src={resolvedSrc}
                            alt={resolvedAlt}
                            loading={priority ? 'eager' : lazy ? 'lazy' : undefined}
                            decoding={decoding}
                            fetchPriority={resolvedFetchPriority}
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
                                imgClassName,
                            )}
                            onClick={canZoom && zoomIcon ? handleOpenZoom : undefined}
                            {...props}
                        />
                    )}

                    {canZoom && zoomIcon ? (
                        <button
                            type="button"
                            aria-label={`Zoom image: ${resolvedAlt || 'preview'}`}
                            onClick={handleOpenZoom}
                            className="absolute inset-0 bg-black/25 opacity-0 group-hover/image:opacity-100 focus-visible:opacity-100 transition-opacity duration-200 flex items-center justify-center rounded-[inherit] z-20 cursor-zoom-in focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            <span className="size-10 rounded-full p-2 bg-black/40 backdrop-blur-md border border-white/20 text-white flex items-center justify-center shadow-lg transform scale-90 group-hover/image:scale-100 transition-transform duration-200">
                                <svg className="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <circle cx="11" cy="11" r="8" />
                                    <line x1="21" x2="16.65" y1="21" y2="16.65" />
                                    <line x1="11" x2="11" y1="8" y2="14" />
                                    <line x1="8" x2="14" y1="11" y2="11" />
                                </svg>
                            </span>
                        </button>
                    ) : null}
                </div>

                {caption ? <figcaption className="shrink-0 text-xs text-muted-foreground mt-2 text-center w-full px-1">{caption}</figcaption> : null}

                {!effectiveGallery && canZoom ? (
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
    },
);
VibeImage.displayName = 'VibeImage';

