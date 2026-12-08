import * as React from 'react';
import { cn } from '../lib/cn';
import { useDialogController } from '../hooks/useDialogController';

export interface VibeImageProps extends React.ImgHTMLAttributes<HTMLImageElement> {
    fallback?: string;
    caption?: React.ReactNode;
    skeleton?: boolean;
    zoom?: boolean;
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

export function VibeImage({
    src,
    alt = '',
    fallback = FALLBACK_SVG,
    caption,
    skeleton = true,
    zoom = false,
    aspectRatio = 'auto',
    wrapperClassName,
    className,
    ...props
}: VibeImageProps) {
    const [loaded, setLoaded] = React.useState(false);
    const [failed, setFailed] = React.useState(false);
    const [lightboxOpen, setLightboxOpen] = React.useState(false);

    React.useEffect(() => {
        setFailed(false);
        setLoaded(false);
    }, [src]);

    const resolvedSrc = failed || !src ? fallback : src;
    const { dialogRef, requestClose, dialogEventProps } = useDialogController({
        open: lightboxOpen,
        onOpenChange: setLightboxOpen,
        dismissible: true,
    });

    return (
        <figure className={cn('space-y-1.5', wrapperClassName)}>
            <div
                className={cn(
                    'vibe-image relative overflow-hidden bg-muted border border-border/70',
                    ASPECT_MAP[aspectRatio],
                )}
            >
                {skeleton && !loaded ? (
                    <div aria-hidden="true" className="absolute inset-0 animate-pulse bg-muted" />
                ) : null}

                <img
                    src={resolvedSrc}
                    alt={alt}
                    onLoad={() => setLoaded(true)}
                    onError={() => {
                        setFailed(true);
                        setLoaded(true);
                    }}
                    className={cn(
                        'w-full h-full object-cover transition-opacity duration-300',
                        loaded ? 'opacity-100' : 'opacity-0',
                        zoom && 'cursor-zoom-in',
                        className,
                    )}
                    onClick={zoom ? () => setLightboxOpen(true) : undefined}
                    {...props}
                />

                {zoom ? (
                    <button
                        type="button"
                        aria-label={`Zoom image: ${alt || 'preview'}`}
                        onClick={() => setLightboxOpen(true)}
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

            {zoom ? (
                <dialog
                    ref={dialogRef}
                    aria-label={alt || 'Image lightbox'}
                    {...({ closedby: 'any' } as Record<string, unknown>)}
                    {...dialogEventProps}
                    className="vibe-modal vibe-image-lightbox relative max-w-4xl w-[calc(100%-2rem)] m-auto bg-transparent p-0 border-0 shadow-none backdrop:bg-black/80 backdrop:backdrop-blur-sm"
                >
                    <div className="relative">
                        <button
                            type="button"
                            onClick={requestClose}
                            aria-label="Close image preview"
                            className="absolute top-3 right-3 inline-flex size-8 items-center justify-center rounded-full bg-background/90 text-foreground border border-border shadow-md cursor-pointer"
                        >
                            ×
                        </button>
                        <img
                            src={resolvedSrc}
                            alt={alt}
                            className="max-h-[85dvh] w-full rounded-xl object-contain"
                        />
                    </div>
                </dialog>
            ) : null}
        </figure>
    );
}
