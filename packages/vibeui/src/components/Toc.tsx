import * as React from 'react';
import { cn } from '../lib/cn';

export interface TocItem {
    id: string;
    label: string;
    depth: number;
}

export interface TocLinkProps extends Omit<React.AnchorHTMLAttributes<HTMLAnchorElement>, 'onSelect'> {
    href: string;
    depth?: number;
    active?: boolean;
    onSelectTarget?: (id: string) => void;
    children: React.ReactNode;
}

interface TocContextValue {
    activeId: string;
    onSelect: (id: string, e?: React.MouseEvent<HTMLAnchorElement>) => void;
}

const TocContext = React.createContext<TocContextValue | null>(null);

const TOC_DEPTH_CLASSES: Record<number, string> = {
    1: 'ps-3 text-xs',
    2: 'ps-5 text-[11.5px]',
    3: 'ps-8 text-[11px]',
};

function getScrollContainer(el: HTMLElement | null): HTMLElement | Window {
    if (typeof window === 'undefined') return globalThis as unknown as Window;
    const namedContainer = document.querySelector<HTMLElement>('.scroll-main, #docs-main-scroll');
    if (namedContainer && el && namedContainer.contains(el)) {
        const st = window.getComputedStyle(namedContainer);
        if (st.overflowY === 'auto' || st.overflowY === 'scroll') return namedContainer;
    }
    let parent = el?.parentElement ?? null;
    while (parent && parent !== document.body && parent !== document.documentElement) {
        const st = window.getComputedStyle(parent);
        if (st.overflowY === 'auto' || st.overflowY === 'scroll') return parent;
        parent = parent.parentElement;
    }
    return window;
}

export const TocLink = React.forwardRef<HTMLAnchorElement, TocLinkProps>(function TocLink(
    { href, depth = 1, active = false, onSelectTarget, className, children, onClick, ...props },
    ref,
) {
    const ctx = React.useContext(TocContext);
    const targetId = href.replace(/^#/, '');
    const isActive = ctx ? (ctx.activeId ? ctx.activeId === targetId : active) : active;
    const clampedDepth = depth >= 3 ? 3 : depth === 2 ? 2 : 1;

    return (
        <li className="relative">
            <a
                ref={ref}
                href={href}
                aria-current={isActive ? 'location' : undefined}
                onClick={(e) => {
                    onClick?.(e);
                    if (ctx) {
                        ctx.onSelect(targetId, e);
                    }
                    onSelectTarget?.(targetId);
                }}
                className={cn(
                    'vibe-toc-link group flex items-center py-1 pe-2 transition-all duration-150 border-s-2 -ms-px rounded-e-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                    TOC_DEPTH_CLASSES[clampedDepth],
                    isActive
                        ? 'text-card-foreground font-semibold border-primary bg-muted/60'
                        : 'text-muted-foreground hover:text-card-foreground hover:border-border border-transparent',
                    className,
                )}
                {...props}
            >
                <span className="truncate leading-relaxed">{children}</span>
            </a>
        </li>
    );
});

TocLink.displayName = 'TocLink';

export interface TocProps extends React.HTMLAttributes<HTMLElement> {
    title?: string;
    selector?: string;
    levels?: string;
    offset?: number;
    collapsible?: boolean;
    bordered?: boolean;
    items?: TocItem[];
    children?: React.ReactNode;
}

export const Toc = React.forwardRef<HTMLElement, TocProps>(function Toc(
    {
        title = 'On this page',
        selector = 'main',
        levels = 'h2, h3',
        offset = 72,
        collapsible = false,
        bordered = true,
        items: itemsProp,
        children,
        className,
        ...props
    },
    forwardedRef,
) {
    const mobileListId = React.useId();
    const rootRef = React.useRef<HTMLElement | null>(null);
    const setRootRef = React.useCallback(
        (node: HTMLElement | null) => {
            rootRef.current = node;
            if (typeof forwardedRef === 'function') {
                forwardedRef(node);
            } else if (forwardedRef) {
                forwardedRef.current = node;
            }
        },
        [forwardedRef],
    );
    const [scannedItems, setScannedItems] = React.useState<TocItem[]>([]);
    const [activeId, setActiveId] = React.useState('');
    const [mobileOpen, setMobileOpen] = React.useState(false);
    const clickLockRef = React.useRef<number | null>(null);

    const hasChildren = React.Children.count(children) > 0;
    const items = itemsProp ?? (hasChildren ? [] : scannedItems);

    React.useEffect(() => {
        if (itemsProp || hasChildren || typeof document === 'undefined') return;
        const container = selector ? document.querySelector(selector) : document.body;
        if (!container) return;

        const headings = Array.from(container.querySelectorAll(levels)) as HTMLElement[];
        const next: TocItem[] = [];
        const used = new Set<string>();

        headings.forEach((h) => {
            if (h.closest('.vibe-toc-ignore, [vibe\\:toc\\:ignore], .vibe-preview-frame, [id$="-canvas"], [id$="-wrapper"]')) return;
            const text = h.textContent?.trim() ?? '';
            if (!text) return;
            let id = h.id;
            if (!id) {
                id = text
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/(^-|-$)/g, '');
                let unique = id;
                let count = 2;
                while (used.has(unique) || document.getElementById(unique)) {
                    unique = `${id}-${count++}`;
                }
                id = unique;
                h.id = id;
            }
            used.add(id);
            const rawDepth = Number.parseInt(h.tagName.replace(/\D/g, ''), 10) || 2;
            const depth = Math.max(1, rawDepth - 1);
            next.push({ id, label: text, depth });
        });

        setScannedItems(next);
        if (next.length > 0) {
            setActiveId((prev) => prev || next[0].id);
        }
    }, [hasChildren, itemsProp, levels, selector]);

    const { trackedIds, explicitActiveId } = React.useMemo(() => {
        if (items.length > 0) {
            return { trackedIds: items.map((i) => i.id), explicitActiveId: '' };
        }
        if (!hasChildren) return { trackedIds: [] as string[], explicitActiveId: '' };
        const ids: string[] = [];
        let foundActive = '';
        React.Children.forEach(children, (child) => {
            if (React.isValidElement<{ href?: string; active?: boolean }>(child) && typeof child.props.href === 'string') {
                const tid = child.props.href.replace(/^#/, '');
                ids.push(tid);
                if (child.props.active && !foundActive) {
                    foundActive = tid;
                }
            }
        });
        return { trackedIds: ids, explicitActiveId: foundActive };
    }, [children, hasChildren, items]);

    const resolvedActiveId = activeId || explicitActiveId || items[0]?.id || '';

    React.useEffect(() => {
        if (trackedIds.length === 0 || typeof window === 'undefined') return;
        const firstEl = document.getElementById(trackedIds[0]);
        const scrollTarget = getScrollContainer(firstEl);

        const onScroll = () => {
            if (clickLockRef.current !== null) return;
            const isWin = !(scrollTarget instanceof HTMLElement);
            const scrollTop = isWin ? window.scrollY : scrollTarget.scrollTop;
            const scrollHeight = isWin ? document.documentElement.scrollHeight : scrollTarget.scrollHeight;
            const clientHeight = isWin ? window.innerHeight : scrollTarget.clientHeight;

            if (scrollTop < 50) {
                setActiveId(trackedIds[0]);
                return;
            }
            if (scrollHeight > 0 && clientHeight > 0 && scrollTop + clientHeight >= scrollHeight - 30) {
                setActiveId(trackedIds[trackedIds.length - 1]);
                return;
            }

            const containerTop = isWin ? 0 : scrollTarget.getBoundingClientRect().top;
            let current = trackedIds[0];
            for (const tid of trackedIds) {
                const el = document.getElementById(tid);
                if (!el) continue;
                if (el.getBoundingClientRect().top - containerTop <= offset + 24) {
                    current = tid;
                }
            }
            setActiveId(current);
        };

        onScroll();
        scrollTarget.addEventListener('scroll', onScroll, { passive: true });
        if (scrollTarget !== window) window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll, { passive: true });
        return () => {
            scrollTarget.removeEventListener('scroll', onScroll);
            if (scrollTarget !== window) window.removeEventListener('scroll', onScroll);
            window.removeEventListener('resize', onScroll);
        };
    }, [offset, trackedIds]);

    const scrollToHeading = React.useCallback(
        (id: string, e?: React.MouseEvent<HTMLAnchorElement>) => {
            e?.preventDefault();
            const target = document.getElementById(id);
            setActiveId(id);
            setMobileOpen(false);
            if (!target) return;
            if (!target.hasAttribute('tabindex')) {
                target.setAttribute('tabindex', '-1');
            }
            try {
                target.focus({ preventScroll: true });
            } catch {
                // ignore focus failure in restricted containers
            }

            const prefersReduced =
                typeof window !== 'undefined' &&
                typeof window.matchMedia === 'function' &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const behavior = prefersReduced ? 'auto' : 'smooth';

            if (clickLockRef.current !== null) window.clearTimeout(clickLockRef.current);
            if (!prefersReduced) {
                clickLockRef.current = window.setTimeout(() => {
                    clickLockRef.current = null;
                }, 800);
            } else {
                clickLockRef.current = null;
            }

            const scrollContainer = getScrollContainer(target);
            if (scrollContainer instanceof HTMLElement) {
                const containerRect = scrollContainer.getBoundingClientRect();
                const elRect = target.getBoundingClientRect();
                scrollContainer.scrollTo({
                    top: scrollContainer.scrollTop + (elRect.top - containerRect.top) - offset,
                    behavior,
                });
            } else {
                const top = target.getBoundingClientRect().top + window.scrollY - offset;
                window.scrollTo({ top, behavior });
            }
        },
        [offset],
    );

    if (!hasChildren && items.length === 0) return null;

    const desktopListBody = (
        <TocContext.Provider value={{ activeId: resolvedActiveId, onSelect: scrollToHeading }}>
            <ul className="vibe-toc-items space-y-0.5">
                {hasChildren
                    ? children
                    : items.map((item) => (
                          <TocLink key={item.id} href={`#${item.id}`} depth={item.depth}>
                              {item.label}
                          </TocLink>
                      ))}
            </ul>
        </TocContext.Provider>
    );

    const mobileListBody = (
        <ul className="space-y-1">
            {items.map((item) => {
                const isActive = resolvedActiveId === item.id;
                return (
                    <li key={item.id}>
                        <a
                            href={`#${item.id}`}
                            aria-current={isActive ? 'location' : undefined}
                            onClick={(e) => scrollToHeading(item.id, e)}
                            style={
                                item.depth >= 3
                                    ? { paddingInlineStart: '2.25rem' }
                                    : item.depth === 2
                                      ? { paddingInlineStart: '1.5rem' }
                                      : undefined
                            }
                            className={cn(
                                'vibe-toc-link block py-1.5 px-2 rounded-md transition-colors text-xs cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                isActive
                                    ? 'bg-muted text-foreground font-semibold'
                                    : 'text-muted-foreground hover:text-card-foreground hover:bg-muted/60',
                            )}
                        >
                            {item.label}
                        </a>
                    </li>
                );
            })}
        </ul>
    );

    const outlineIcon = (
        <svg className="size-3.5 text-muted-foreground shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.5} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="M20 7H4M14 12H4M16 17H4" />
        </svg>
    );

    return (
        <aside
            ref={setRootRef}
            className={cn('vibe-toc w-full text-xs bg-card text-card-foreground border border-border p-4 shadow-2xs', className)}
            {...props}
        >
            {collapsible ? (
                <div className="md:hidden">
                    <button
                        type="button"
                        aria-expanded={mobileOpen}
                        aria-controls={mobileListId}
                        onClick={() => setMobileOpen((o) => !o)}
                        className="flex w-full items-center justify-between font-medium text-card-foreground text-xs select-none cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-md"
                    >
                        <span className="flex items-center gap-2">
                            {outlineIcon}
                            <span>{title}</span>
                        </span>
                        <svg className={cn('size-4 text-muted-foreground transition-transform duration-200', mobileOpen && 'rotate-180')} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.5} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="M19 9l-7 6-7-6" />
                        </svg>
                    </button>
                    {mobileOpen ? (
                        <nav id={mobileListId} aria-label={title || 'Table of contents'} className="vibe-toc-mobile-items mt-3 pt-3 border-t border-border space-y-1">
                            {hasChildren ? desktopListBody : mobileListBody}
                        </nav>
                    ) : null}
                </div>
            ) : null}

            <nav aria-label={title || 'Table of contents'} className={cn(collapsible ? 'hidden md:flex' : 'flex', 'flex-col gap-3')}>
                {title ? (
                    <div className="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-card-foreground">
                        {outlineIcon}
                        <span>{title}</span>
                    </div>
                ) : null}
                <div className={cn('relative', bordered && 'border-l border-border')}>{desktopListBody}</div>
            </nav>
        </aside>
    );
});

Toc.displayName = 'Toc';
