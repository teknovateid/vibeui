import * as React from 'react';
export interface VibeGalleryImageItem {
    src: string;
    alt?: string;
    caption?: React.ReactNode;
}
export interface ImageGalleryProps extends React.HTMLAttributes<HTMLDivElement> {
    group?: string;
}
export declare const ImageGallery: React.ForwardRefExoticComponent<ImageGalleryProps & React.RefAttributes<HTMLDivElement>>;
export interface ImageLightboxProps {
    open?: boolean;
    onOpenChange?: (open: boolean) => void;
    src?: string;
    alt?: string;
    caption?: React.ReactNode;
}
export declare const ImageLightbox: React.ForwardRefExoticComponent<ImageLightboxProps & React.RefAttributes<HTMLDialogElement>>;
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
export declare const VibeImage: React.ForwardRefExoticComponent<VibeImageProps & React.RefAttributes<HTMLImageElement>>;
