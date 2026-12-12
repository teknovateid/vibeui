import * as React from 'react';
import { cn } from '../../react/lib/cn';

interface TocHeading {
    id: string;
    label: string;
    level: number;
}

function getScrollContainer(el: HTMLElement | null): HTMLElement | Window {
    if (typeof window === 'undefined') return globalThis as unknown as Window;
    const scrollMain = document.querySelector<HTMLElement>('.scroll-main, #docs-main-scroll, .main-shell');
    if (scrollMain) {
        const st = window.getComputedStyle(scrollMain);
        if (st.overflowY === 'auto' || st.overflowY === 'scroll') {
            return scrollMain;
        }
    }
    let parent = el?.parentElement ?? null;
    while (parent && parent !== document.body) {
        const st = window.getComputedStyle(parent);
        if (st.overflowY === 'auto' || st.overflowY === 'scroll') {
            return parent;
        }
        parent = parent.parentElement;
    }
    return window;
}

function getStickyOffset(scrollContainer: HTMLElement | Window): number {
    const header =
        scrollContainer !== window
            ? (scrollContainer as HTMLElement).querySelector<HTMLElement>(
                  'header.vibe-header-variant-sticky, header.sticky, .has-sticky-header > header',
              )
            : document.querySelector<HTMLElement>(
                  'header.vibe-header-variant-sticky, header.sticky, header.topbar-header',
              );
    if (header) {
        return (header.offsetHeight || 56) + 24;
    }
    return 40;
}

export function DocsToc({
    title,
    pageKey,
}: {
    title: string;
    pageKey: string;
}) {
    const rootRef = React.useRef<HTMLDivElement | null>(null);
    const [headings, setHeadings] = React.useState<TocHeading[]>([]);
    const [activeId, setActiveId] = React.useState<string>('');
    const [mobileOpen, setMobileOpen] = React.useState(false);
    const isClickScrollingRef = React.useRef(false);
    const clickTimeoutRef = React.useRef<number | null>(null);

    React.useEffect(() => {
        const container = document.getElementById('docs-content');
        if (!container) {
            setHeadings([]);
            return;
        }

        const collected: TocHeading[] = [];
        const nodes = container.querySelectorAll<HTMLElement>('h2, h3');
        nodes.forEach((node, index) => {
            if (
                node.closest('.vibe-toc-ignore, [vibe\\:toc\\:ignore], [id$="-canvas"], [id$="-wrapper"]') ||
                node.hasAttribute('vibe:toc:ignore')
            ) {
                return;
            }
            const label = (node.textContent ?? '').replace(/#\s*$/, '').trim();
            if (!label) return;

            let id = node.id;
            if (!id) {
                const slug = label
                    .toLowerCase()
                    .replace(/[^\w\s-]/g, '')
                    .replace(/[\s_-]+/g, '-')
                    .replace(/^-+|-+$/g, '');
                let candidate = slug || `toc-section-${index + 1}`;
                let count = 1;
                while (document.getElementById(candidate) && document.getElementById(candidate) !== node) {
                    candidate = `${slug || 'toc-section'}-${count++}`;
                }
                node.id = candidate;
                id = candidate;
            }

            collected.push({
                id,
                label,
                level: node.tagName === 'H3' ? 3 : 2,
            });
        });

        setHeadings(collected);

        const scrollContainer = getScrollContainer(rootRef.current);

        const computeActive = () => {
            if (isClickScrollingRef.current || collected.length === 0) return;

            const isWindow = scrollContainer === window;
            const scrollTop = isWindow ? window.scrollY : (scrollContainer as HTMLElement).scrollTop;
            const scrollHeight = isWindow
                ? document.documentElement.scrollHeight
                : (scrollContainer as HTMLElement).scrollHeight;
            const clientHeight = isWindow
                ? window.innerHeight
                : (scrollContainer as HTMLElement).clientHeight;

            if (scrollTop < 50) {
                setActiveId(collected[0].id);
                return;
            }
            if (scrollHeight > 0 && scrollTop + clientHeight >= scrollHeight - 30) {
                setActiveId(collected[collected.length - 1].id);
                return;
            }

            const containerTop = isWindow ? 0 : (scrollContainer as HTMLElement).getBoundingClientRect().top;
            const threshold = getStickyOffset(scrollContainer) + 40;
            let nextActive = collected[0].id;

            for (let i = 0; i < collected.length; i++) {
                const el = document.getElementById(collected[i].id);
                if (!el) continue;
                const rect = el.getBoundingClientRect();
                const top = rect.top - containerTop;
                const nextEl = i < collected.length - 1 ? document.getElementById(collected[i + 1].id) : null;
                const bottom = nextEl ? nextEl.getBoundingClientRect().top - containerTop : rect.bottom - containerTop;
                if (top <= threshold && bottom > threshold) {
                    nextActive = collected[i].id;
                    break;
                }
                if (top <= threshold) {
                    nextActive = collected[i].id;
                }
            }

            setActiveId(nextActive);
        };

        computeActive();

        let ticking = false;
        const onScroll = () => {
            if (isClickScrollingRef.current || ticking) return;
            ticking = true;
            window.requestAnimationFrame(() => {
                ticking = false;
                computeActive();
            });
        };

        if (scrollContainer !== window) {
            (scrollContainer as HTMLElement).addEventListener('scroll', onScroll, { passive: true });
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll, { passive: true });

        return () => {
            if (scrollContainer !== window) {
                (scrollContainer as HTMLElement).removeEventListener('scroll', onScroll);
            }
            window.removeEventListener('scroll', onScroll);
            window.removeEventListener('resize', onScroll);
            if (clickTimeoutRef.current !== null) {
                window.clearTimeout(clickTimeoutRef.current);
            }
        };
    }, [pageKey]);

    if (headings.length === 0) return null;

    const handleJump = (id: string) => (event: React.MouseEvent<HTMLAnchorElement>) => {
        event.preventDefault();
        const target = document.getElementById(id);
        if (!target) return;

        setActiveId(id);
        setMobileOpen(false);
        isClickScrollingRef.current = true;
        if (clickTimeoutRef.current !== null) {
            window.clearTimeout(clickTimeoutRef.current);
        }

        const scrollContainer = getScrollContainer(rootRef.current);
        const offset = getStickyOffset(scrollContainer);

        if (scrollContainer === window) {
            const top = target.getBoundingClientRect().top + window.scrollY - offset;
            window.scrollTo({ top, behavior: 'smooth' });
        } else {
            const sc = scrollContainer as HTMLElement;
            const cRect = sc.getBoundingClientRect();
            const tRect = target.getBoundingClientRect();
            sc.scrollTo({
                top: sc.scrollTop + (tRect.top - cRect.top) - offset,
                behavior: 'smooth',
            });
        }

        window.history.replaceState(null, '', `#${id}`);
        clickTimeoutRef.current = window.setTimeout(() => {
            isClickScrollingRef.current = false;
        }, 800);
    };

    const listIcon = (
        <svg
            className="size-3.5 text-muted-foreground shrink-0"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth="1.5"
            strokeLinecap="round"
            strokeLinejoin="round"
            aria-hidden="true"
        >
            <path d="M20 7H4M14 12H4M16 17H4" />
        </svg>
    );

    const desktopListMarkup = (
        <div className="relative border-l border-border">
            <ul className="vibe-toc-items space-y-0.5">
                {headings.map((item) => {
                    const isActive = activeId === item.id;
                    return (
                        <li key={item.id} className="relative">
                            <a
                                href={`#${item.id}`}
                                onClick={handleJump(item.id)}
                                style={{
                                    paddingLeft: item.level === 3 ? '1.25rem' : '0.75rem',
                                    fontSize: item.level === 3 ? '0.725rem' : undefined,
                                }}
                                className={cn(
                                    'vibe-toc-link group flex items-center py-1 text-xs transition-all duration-150 border-s-2 -ms-px cursor-pointer select-none rounded-e-md',
                                    isActive
                                        ? 'text-card-foreground font-semibold border-primary bg-muted/60'
                                        : 'text-muted-foreground hover:text-card-foreground hover:border-border border-transparent',
                                )}
                            >
                                <span className="truncate leading-relaxed">{item.label}</span>
                            </a>
                        </li>
                    );
                })}
            </ul>
        </div>
    );

    const mobileListMarkup = (
        <ul className="space-y-1">
            {headings.map((item) => {
                const isActive = activeId === item.id;
                return (
                    <li key={item.id}>
                        <a
                            href={`#${item.id}`}
                            onClick={handleJump(item.id)}
                            style={item.level === 3 ? { paddingInlineStart: '1.5rem' } : undefined}
                            className={cn(
                                'vibe-toc-link block py-1.5 px-2 rounded-md transition-colors text-xs cursor-pointer',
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

    return (
        <div
            ref={rootRef}
            className="vibe-toc w-full text-xs bg-card text-card-foreground border border-border p-4 shadow-2xs"
        >
            {/* Mobile collapsible TOC */}
            <div className="md:hidden">
                <button
                    type="button"
                    aria-expanded={mobileOpen}
                    onClick={() => setMobileOpen((v) => !v)}
                    className="flex w-full items-center justify-between font-medium text-card-foreground text-xs select-none cursor-pointer"
                >
                    <span className="flex items-center gap-2">
                        {listIcon}
                        <span>{title}</span>
                    </span>
                    <svg
                        className={cn('size-4 text-muted-foreground transition-transform duration-200', mobileOpen && 'rotate-180')}
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth="1.5"
                        aria-hidden="true"
                    >
                        <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 6-7-6" />
                    </svg>
                </button>
                {mobileOpen ? (
                    <div className="vibe-toc-mobile-items mt-3 pt-3 border-t border-border space-y-1">{mobileListMarkup}</div>
                ) : null}
            </div>

            {/* Desktop Sticky TOC Card */}
            <nav aria-label={title} className="hidden md:flex flex-col gap-3">
                <div className="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-card-foreground">
                    {listIcon}
                    <span>{title}</span>
                </div>
                {desktopListMarkup}
            </nav>
        </div>
    );
}
