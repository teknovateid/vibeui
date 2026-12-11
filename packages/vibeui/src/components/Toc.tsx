import * as React from 'react';
import { cn } from '../lib/cn';

export interface TocItem {
    id: string;
    label: string;
    depth: number;
}

export interface TocProps extends React.HTMLAttributes<HTMLDivElement> {
    title?: string;
    selector?: string;
    levels?: string;
    offset?: number;
    collapsible?: boolean;
    bordered?: boolean;
    items?: TocItem[];
}

export function Toc({
    title = 'On this page',
    selector = 'main',
    levels = 'h2, h3',
    offset = 72,
    collapsible = false,
    bordered = true,
    items: itemsProp,
    className,
    ...props
}: TocProps) {
    const [scannedItems, setScannedItems] = React.useState<TocItem[]>([]);
    const [activeId, setActiveId] = React.useState('');
    const [mobileOpen, setMobileOpen] = React.useState(false);
    const clickLockRef = React.useRef<number | null>(null);

    const items = itemsProp ?? scannedItems;

    React.useEffect(() => {
        if (itemsProp || typeof document === 'undefined') return;
        const container = selector ? document.querySelector(selector) : document.body;
        if (!container) return;

        const headings = Array.from(container.querySelectorAll(levels)) as HTMLElement[];
        const next: TocItem[] = [];
        const used = new Set<string>();

        headings.forEach((h) => {
            if (h.closest('.vibe-toc-ignore, .vibe-preview-frame')) return;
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
            const depth = Number.parseInt(h.tagName.replace(/\D/g, ''), 10) || 2;
            next.push({ id, label: text, depth });
        });

        setScannedItems(next);
        if (next.length > 0 && !activeId) {
            setActiveId(next[0].id);
        }
    }, [itemsProp, levels, selector]);

    React.useEffect(() => {
        if (items.length === 0 || typeof window === 'undefined') return;

        const onScroll = () => {
            if (clickLockRef.current !== null) return;
            let current = items[0].id;
            for (const item of items) {
                const el = document.getElementById(item.id);
                if (!el) continue;
                if (el.getBoundingClientRect().top <= offset + 24) {
                    current = item.id;
                }
            }
            setActiveId(current);
        };

        window.addEventListener('scroll', onScroll, { passive: true });
        return () => window.removeEventListener('scroll', onScroll);
    }, [items, offset]);

    const scrollToHeading = (id: string) => {
        const target = document.getElementById(id);
        if (!target) return;
        setActiveId(id);
        setMobileOpen(false);
        if (clickLockRef.current !== null) window.clearTimeout(clickLockRef.current);
        clickLockRef.current = window.setTimeout(() => {
            clickLockRef.current = null;
        }, 700);
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    if (items.length === 0) return null;

    const list = (
        <ul className={cn('space-y-1 text-xs', bordered && 'border-l border-border pl-3')}>
            {items.map((item) => {
                const isActive = item.id === activeId;
                return (
                    <li key={item.id} className={cn(item.depth > 2 && 'pl-3')}>
                        <a
                            href={`#${item.id}`}
                            onClick={(e) => {
                                e.preventDefault();
                                scrollToHeading(item.id);
                            }}
                            aria-current={isActive ? 'location' : undefined}
                            className={cn(
                                'block py-1 transition-colors leading-snug',
                                isActive
                                    ? 'font-semibold text-primary'
                                    : 'text-muted-foreground hover:text-foreground',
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
        <aside className={cn('vibe-toc space-y-2', className)} {...props}>
            {collapsible ? (
                <div className="lg:hidden">
                    <button
                        type="button"
                        aria-expanded={mobileOpen}
                        onClick={() => setMobileOpen((o) => !o)}
                        className="flex w-full items-center justify-between rounded-lg border border-border bg-card px-3 py-2 text-xs font-semibold text-foreground cursor-pointer"
                    >
                        <span>{title}</span>
                        <svg className={cn('size-3.5 transition-transform', mobileOpen && 'rotate-180')} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                    {mobileOpen && <div className="mt-2 rounded-lg border border-border bg-card p-3">{list}</div>}
                </div>
            ) : null}

            <div className={cn(collapsible ? 'hidden lg:block' : 'block', 'space-y-2')}>
                {title ? (
                    <p className="text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
                        {title}
                    </p>
                ) : null}
                {list}
            </div>
        </aside>
    );
}
