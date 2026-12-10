import * as React from 'react';
import { cn } from '../../react/lib/cn';

interface TocHeading {
    id: string;
    label: string;
    level: number;
}

export function DocsToc({
    title,
    pageKey,
}: {
    title: string;
    pageKey: string;
}) {
    const [headings, setHeadings] = React.useState<TocHeading[]>([]);
    const [activeId, setActiveId] = React.useState<string>('');
    const [mobileOpen, setMobileOpen] = React.useState(false);

    React.useEffect(() => {
        const container = document.getElementById('docs-content');
        if (!container) {
            setHeadings([]);
            return;
        }

        const collected: TocHeading[] = [];
        const nodes = container.querySelectorAll<HTMLElement>('h2[id], h3[id]');
        nodes.forEach((node) => {
            if (node.closest('.vibe-toc-ignore') || node.hasAttribute('vibe:toc:ignore')) {
                return;
            }
            const id = node.id;
            const text = (node.textContent ?? '').replace(/#\s*$/, '').trim();
            if (!id || !text) return;
            collected.push({
                id,
                label: text,
                level: node.tagName === 'H3' ? 3 : 2,
            });
        });

        setHeadings(collected);
        setActiveId(collected[0]?.id ?? '');

        if (collected.length === 0 || typeof IntersectionObserver === 'undefined') {
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {
                const visible = entries.filter((entry) => entry.isIntersecting);
                if (visible.length > 0) {
                    const topMost = visible.reduce((prev, cur) =>
                        prev.boundingClientRect.top < cur.boundingClientRect.top ? prev : cur,
                    );
                    if (topMost.target.id) {
                        setActiveId(topMost.target.id);
                    }
                }
            },
            { rootMargin: '-80px 0px -65% 0px', threshold: 0.1 },
        );

        nodes.forEach((node) => {
            if (node.id && !node.closest('.vibe-toc-ignore')) {
                observer.observe(node);
            }
        });

        return () => observer.disconnect();
    }, [pageKey]);

    if (headings.length === 0) return null;

    const handleJump = (id: string) => (event: React.MouseEvent<HTMLAnchorElement>) => {
        event.preventDefault();
        const target = document.getElementById(id);
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            window.history.replaceState(null, '', `#${id}`);
            setActiveId(id);
            setMobileOpen(false);
        }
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

    const listMarkup = (
        <ul className="space-y-0.5 border-l border-border">
            {headings.map((item) => {
                const isActive = activeId === item.id;
                return (
                    <li key={item.id}>
                        <a
                            href={`#${item.id}`}
                            onClick={handleJump(item.id)}
                            className={cn(
                                'block -ml-px border-l-2 py-1.5 pr-2.5 text-xs leading-snug transition-colors truncate rounded-r-md',
                                item.level === 3 ? 'pl-5' : 'pl-3',
                                isActive
                                    ? 'border-primary bg-muted/60 text-card-foreground font-semibold'
                                    : 'border-transparent text-muted-foreground hover:text-card-foreground hover:bg-muted/30',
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
        <div className="vibe-toc w-full text-xs bg-card text-card-foreground border border-border rounded-xl p-4 shadow-2xs">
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
                {mobileOpen ? <div className="mt-3 pt-3 border-t border-border">{listMarkup}</div> : null}
            </div>

            {/* Desktop Sticky TOC Card */}
            <nav aria-label={title} className="hidden md:flex flex-col gap-3">
                <div className="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-card-foreground">
                    {listIcon}
                    <span>{title}</span>
                </div>
                {listMarkup}
            </nav>
        </div>
    );
}
