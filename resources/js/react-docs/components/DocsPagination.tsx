import type { DocsAdjacentItem, DocsUiStrings } from '../types';

export function DocsPagination({
    adjacent,
    ui,
    onNavigate,
}: {
    adjacent: { prev: DocsAdjacentItem | null; next: DocsAdjacentItem | null };
    ui: DocsUiStrings;
    onNavigate: (url: string) => void;
}) {
    if (!adjacent.prev && !adjacent.next) return null;

    const handleClick = (url: string) => (event: React.MouseEvent<HTMLAnchorElement>) => {
        if (!event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey) {
            event.preventDefault();
            onNavigate(url);
        }
    };

    return (
        <nav
            aria-label={ui.docs}
            className="pt-8 mt-4 border-t border-border grid grid-cols-1 sm:grid-cols-2 gap-3"
        >
            {adjacent.prev ? (
                <a
                    href={adjacent.prev.url}
                    onClick={handleClick(adjacent.prev.url)}
                    className="group flex items-center justify-between gap-3 rounded-xl border border-border bg-card px-4 py-3.5 transition-colors hover:border-primary/50 hover:bg-muted/30 focus-visible:outline-2 focus-visible:outline-ring"
                >
                    <div className="flex items-center gap-3 min-w-0">
                        <span
                            className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground transition-colors group-hover:bg-primary/10 group-hover:text-primary"
                            aria-hidden="true"
                        >
                            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </span>
                        <div className="min-w-0">
                            <span className="block text-[11px] font-medium uppercase tracking-wider text-muted-foreground">
                                {ui.previous}
                            </span>
                            <span className="block truncate text-sm font-semibold text-foreground group-hover:text-primary transition-colors">
                                {adjacent.prev.label}
                            </span>
                        </div>
                    </div>
                </a>
            ) : (
                <div className="hidden sm:block" aria-hidden="true" />
            )}

            {adjacent.next ? (
                <a
                    href={adjacent.next.url}
                    onClick={handleClick(adjacent.next.url)}
                    className="group flex items-center justify-end gap-3 rounded-xl border border-border bg-card px-4 py-3.5 text-right transition-colors hover:border-primary/50 hover:bg-muted/30 focus-visible:outline-2 focus-visible:outline-ring"
                >
                    <div className="min-w-0">
                        <span className="block text-[11px] font-medium uppercase tracking-wider text-muted-foreground">
                            {ui.next}
                        </span>
                        <span className="block truncate text-sm font-semibold text-foreground group-hover:text-primary transition-colors">
                            {adjacent.next.label}
                        </span>
                    </div>
                    <span
                        className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground transition-colors group-hover:bg-primary/10 group-hover:text-primary"
                        aria-hidden="true"
                    >
                        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </span>
                </a>
            ) : null}
        </nav>
    );
}
