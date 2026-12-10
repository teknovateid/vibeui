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

    const listMarkup = (
        <ul className="space-y-1 border-l border-border/80 text-xs">
            {headings.map((item) => {
                const isActive = activeId === item.id;
                return (
                    <li key={item.id}>
                        <a
                            href={`#${item.id}`}
                            onClick={handleJump(item.id)}
                            className={cn(
                                'block -ml-px border-l-2 py-1 transition-colors truncate',
                                item.level === 3 ? 'pl-5' : 'pl-3',
                                isActive
                                    ? 'border-primary text-foreground font-semibold'
                                    : 'border-transparent text-muted-foreground hover:text-foreground hover:border-border',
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
        <nav aria-label={title} className="vibe-toc">
            {/* Mobile collapsible TOC */}
            <div className="md:hidden rounded-xl border border-border bg-card p-3">
                <button
                    type="button"
                    aria-expanded={mobileOpen}
                    onClick={() => setMobileOpen((v) => !v)}
                    className="flex w-full items-center justify-between text-xs font-semibold text-foreground cursor-pointer"
                >
                    <span>{title}</span>
                    <svg
                        className={cn('size-4 transition-transform', mobileOpen && 'rotate-180')}
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth="2"
                        aria-hidden="true"
                    >
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>
                {mobileOpen ? <div className="mt-3">{listMarkup}</div> : null}
            </div>

            {/* Desktop sticky rail */}
            <div className="hidden md:block space-y-2.5">
                <p className="text-xs font-semibold uppercase tracking-wider text-foreground">
                    {title}
                </p>
                {listMarkup}
            </div>
        </nav>
    );
}
