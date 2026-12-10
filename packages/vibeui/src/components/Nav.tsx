import * as React from 'react';
import { cn } from '../lib/cn';

export type NavVariant = 'sidebar' | 'primary' | 'subtle' | 'line';
export type NavDensity = 'compact' | 'default' | 'relaxed';

interface NavContextValue {
    variant: NavVariant;
    density: NavDensity;
    indicator: boolean;
}

const NavContext = React.createContext<NavContextValue>({
    variant: 'sidebar',
    density: 'default',
    indicator: false,
});

export interface NavProps extends React.HTMLAttributes<HTMLElement> {
    variant?: NavVariant;
    density?: NavDensity;
    indicator?: boolean;
}

export function Nav({
    variant = 'sidebar',
    density = 'default',
    indicator = false,
    className,
    children,
    ...props
}: NavProps) {
    return (
        <NavContext.Provider value={{ variant, density, indicator }}>
            <nav
                className={cn(
                    'vibe-nav flex flex-col gap-1',
                    indicator && 'vibe-nav-indicator',
                    className,
                )}
                {...props}
            >
                {children}
            </nav>
        </NavContext.Provider>
    );
}

export interface NavLabelProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title' | 'onToggle'> {
    collapsible?: boolean;
    defaultOpen?: boolean;
    open?: boolean;
    onToggle?: (open: boolean) => void;
    children?: React.ReactNode;
    title?: string;
}

export function NavLabel({
    collapsible = false,
    defaultOpen = true,
    open: controlledOpen,
    onToggle,
    className,
    children,
    title,
    ...props
}: NavLabelProps) {
    const [uncontrolledOpen, setUncontrolledOpen] = React.useState(defaultOpen);
    const isOpen = controlledOpen !== undefined ? controlledOpen : uncontrolledOpen;

    if (!collapsible) {
        return (
            <div
                className={cn(
                    'px-2.5 pt-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground first:pt-1',
                    className,
                )}
                {...props}
            >
                {title ?? children}
            </div>
        );
    }

    const handleClick = () => {
        const next = !isOpen;
        if (controlledOpen === undefined) {
            setUncontrolledOpen(next);
        }
        onToggle?.(next);
    };

    return (
        <div className={cn('pt-2 first:pt-0 space-y-1', className)} {...props}>
            <button
                type="button"
                aria-expanded={isOpen}
                onClick={handleClick}
                className="flex items-center gap-1.5 w-full px-1 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground hover:text-foreground transition-colors cursor-pointer select-none"
            >
                <svg
                    className={cn('size-3 shrink-0 transition-transform duration-200', !isOpen && '-rotate-90')}
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth="1.75"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    aria-hidden="true"
                >
                    <path d="M19 9l-7 6-7-6" />
                </svg>
                <span className="truncate">{title ?? children}</span>
            </button>
            {isOpen && title ? <div className="space-y-0.5">{children}</div> : null}
        </div>
    );
}

export interface NavGroupProps {
    title: React.ReactNode;
    icon?: React.ReactNode;
    defaultOpen?: boolean;
    children: React.ReactNode;
    className?: string;
}

export function NavGroup({ title, icon, defaultOpen = false, children, className }: NavGroupProps) {
    const [open, setOpen] = React.useState(defaultOpen);
    const { density } = React.useContext(NavContext);
    const pad = density === 'compact' ? 'py-1.5 px-2.5' : density === 'relaxed' ? 'py-2.5 px-3' : 'py-2 px-2.5';

    return (
        <div className={cn('vibe-nav-group space-y-0.5', className)}>
            <button
                type="button"
                aria-expanded={open}
                onClick={() => setOpen((p) => !p)}
                className={cn(
                    'vibe-nav-group-trigger flex w-full items-center justify-between gap-2 rounded-lg text-sm font-medium text-foreground/80 hover:bg-nav-hover-bg hover:text-nav-hover-fg transition-colors cursor-pointer',
                    pad,
                )}
            >
                <span className="flex items-center gap-2 min-w-0">
                    {icon ? <span className="size-4 shrink-0 text-muted-foreground">{icon}</span> : null}
                    <span className="truncate">{title}</span>
                </span>
                <svg
                    className={cn('size-3.5 shrink-0 text-muted-foreground transition-transform', open && 'rotate-180')}
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth="2"
                    aria-hidden="true"
                >
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </button>
            {open ? <div className="pl-4 ml-2 border-l border-border/70 space-y-0.5">{children}</div> : null}
        </div>
    );
}

export interface NavItemProps extends React.AnchorHTMLAttributes<HTMLAnchorElement> {
    active?: boolean;
    icon?: React.ReactNode;
    badge?: React.ReactNode;
    renderLink?: (props: {
        href?: string;
        className: string;
        children: React.ReactNode;
        'aria-current'?: 'page';
    }) => React.ReactNode;
}

export function NavItem({
    href,
    active = false,
    icon,
    badge,
    renderLink,
    className,
    children,
    ...props
}: NavItemProps) {
    const { variant, density, indicator } = React.useContext(NavContext);
    const pad = density === 'compact' ? 'py-1.5 px-2.5 text-xs' : density === 'relaxed' ? 'py-2.5 px-3 text-sm' : 'py-2 px-2.5 text-sm';

    const activeClasses: Record<NavVariant, string> = {
        sidebar: 'bg-nav-active-bg text-nav-active-fg font-medium',
        primary: 'bg-primary text-primary-foreground font-medium',
        subtle: 'bg-muted text-foreground font-medium',
        line: 'border-l-2 border-primary bg-muted/50 text-foreground font-medium rounded-l-none',
    };

    const resolvedClass = cn(
        'vibe-nav-item relative flex items-center gap-3 rounded-xl transition-colors font-medium',
        pad,
        active
            ? cn('vibe-nav-item-active font-semibold', activeClasses[variant], indicator && 'before:content-[""] before:absolute before:left-0 before:inset-y-1.5 before:w-0.5 before:rounded-full before:bg-nav-indicator')
            : 'text-muted-foreground hover:bg-nav-hover-bg hover:text-nav-hover-fg',
        className,
    );

    const content = (
        <>
            {icon ? <span className="size-4 shrink-0">{icon}</span> : null}
            <span className="flex-1 truncate">{children}</span>
            {badge ? <span className="ml-auto shrink-0">{badge}</span> : null}
        </>
    );

    if (renderLink) {
        return (
            <>
                {renderLink({
                    href,
                    className: resolvedClass,
                    children: content,
                    'aria-current': active ? 'page' : undefined,
                })}
            </>
        );
    }

    return (
        <a href={href ?? '#'} aria-current={active ? 'page' : undefined} className={resolvedClass} {...props}>
            {content}
        </a>
    );
}
