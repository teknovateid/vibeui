import * as React from 'react';
import { cn } from '../lib/cn';

export type HeaderVariant = 'default' | 'header' | 'muted' | 'card' | 'glass' | 'bordered' | 'transparent' | 'primary' | 'sticky';
export type HeaderSize = 'sm' | 'md' | 'lg' | 'default';

export interface HeaderProps extends React.HTMLAttributes<HTMLElement> {
    variant?: HeaderVariant;
    size?: HeaderSize;
    sticky?: boolean;
    threshold?: number;
    scrolledClassName?: string;
    unscrolledClassName?: string;
    brand?: React.ReactNode;
    actions?: React.ReactNode;
}

const HEADER_VARIANTS: Record<Exclude<HeaderVariant, 'sticky'>, string> = {
    default: 'bg-header text-header-foreground border-b border-header-border',
    header: 'vibe-header-variant-header bg-header text-header-foreground border-b border-header-border',
    card: 'bg-card text-card-foreground border-b border-border',
    muted: 'bg-muted text-muted-foreground border-b border-border',
    glass: 'bg-header/80 text-header-foreground backdrop-blur-md border-b border-header-border/70',
    bordered: 'bg-card text-card-foreground border border-border rounded-xl',
    transparent: 'bg-transparent text-foreground border-b border-transparent',
    primary: 'bg-primary text-primary-foreground border-b border-primary/80',
};

const HEADER_SIZES: Record<HeaderSize, string> = {
    sm: 'h-12 px-4',
    md: 'h-14 px-5',
    default: 'h-14 px-5',
    lg: 'h-16 px-6',
};

export function HeaderHeading({ className, children, ...props }: React.HTMLAttributes<HTMLHeadingElement>) {
    return (
        <h2
            className={cn(
                'vibe-header-heading text-lg font-semibold tracking-tight text-inherit group-[.vibe-header-variant-header]/header:text-header-foreground',
                className,
            )}
            {...props}
        >
            {children}
        </h2>
    );
}

export function HeaderSubheading({ className, children, ...props }: React.HTMLAttributes<HTMLParagraphElement>) {
    return (
        <p
            className={cn(
                'vibe-header-subheading text-sm text-muted-foreground group-[.vibe-header-variant-header]/header:text-header-foreground/70 mt-0.5',
                className,
            )}
            {...props}
        >
            {children}
        </p>
    );
}

export function HeaderActions({ className, children, ...props }: React.HTMLAttributes<HTMLDivElement>) {
    return (
        <div className={cn('vibe-header-actions flex items-center gap-3 shrink-0', className)} {...props}>
            {children}
        </div>
    );
}

export function Header({
    variant = 'default',
    size = 'md',
    sticky = false,
    threshold = 10,
    scrolledClassName,
    unscrolledClassName,
    brand,
    actions,
    className,
    children,
    ...props
}: HeaderProps) {
    const headerRef = React.useRef<HTMLElement | null>(null);
    const isSticky = variant === 'sticky' || sticky;
    const toneKey: Exclude<HeaderVariant, 'sticky'> = variant === 'sticky' ? 'header' : variant;
    const [isScrolled, setIsScrolled] = React.useState(false);

    React.useEffect(() => {
        if (!isSticky || typeof window === 'undefined') return;

        let scrollTarget: HTMLElement | Window = window;
        let parent = headerRef.current?.parentElement ?? null;
        while (parent && parent !== document.body && parent !== document.documentElement) {
            const st = window.getComputedStyle(parent);
            if (st.overflowY === 'auto' || st.overflowY === 'scroll') {
                scrollTarget = parent;
                break;
            }
            parent = parent.parentElement;
        }

        const onScroll = () => {
            const containerY = scrollTarget instanceof HTMLElement ? scrollTarget.scrollTop : 0;
            const winY = window.scrollY || document.documentElement.scrollTop || 0;
            setIsScrolled(Math.max(containerY, winY) > threshold);
        };

        onScroll();
        scrollTarget.addEventListener('scroll', onScroll, { passive: true });
        if (scrollTarget !== window) window.addEventListener('scroll', onScroll, { passive: true });
        return () => {
            scrollTarget.removeEventListener('scroll', onScroll);
            if (scrollTarget !== window) window.removeEventListener('scroll', onScroll);
        };
    }, [isSticky, threshold]);

    const hasCustomScrollClasses = Boolean(scrolledClassName || unscrolledClassName);

    return (
        <header
            ref={headerRef}
            className={cn(
                'vibe-header group/header flex w-full items-center justify-between gap-4 transition-[background-color,border-color,backdrop-filter,box-shadow] duration-200',
                isSticky && 'vibe-header-sticky vibe-header-variant-sticky sticky top-0 z-40',
                isSticky && isScrolled && 'is-scrolled',
                isSticky && !hasCustomScrollClasses
                    ? 'bg-transparent border-b border-transparent [&.is-scrolled]:bg-header/80 [&.is-scrolled]:border-header-border/80 [&.is-scrolled]:backdrop-blur-md [&.is-scrolled]:shadow-2xs'
                    : !isSticky && (HEADER_VARIANTS[toneKey] ?? HEADER_VARIANTS.default),
                isSticky && isScrolled && scrolledClassName,
                isSticky && !isScrolled && unscrolledClassName,
                HEADER_SIZES[size] ?? HEADER_SIZES.md,
                className,
            )}
            {...props}
        >
            {brand ? <div className="flex items-center gap-2.5 shrink-0 font-semibold">{brand}</div> : null}
            {children ? <div className="flex items-center gap-2 min-w-0 flex-1">{children}</div> : <div className="flex-1" />}
            {actions ? <HeaderActions>{actions}</HeaderActions> : null}
        </header>
    );
}
