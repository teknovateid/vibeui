import * as React from 'react';
import { Badge } from '../../react/components/Badge';
import { Input } from '../../react/components/Input';
import { Modal } from '../../react/components/Modal';
import { useVibeShortcut } from '../../react/hooks/useVibeShortcut';
import { cn } from '../../react/lib/cn';
import type { DocsSearchEntry, DocsUiStrings } from '../types';

export function DocsSearchModal({
    open,
    onOpenChange,
    entries,
    strings,
    onNavigate,
}: {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    entries: DocsSearchEntry[];
    strings: Pick<DocsUiStrings, 'searchPlaceholder' | 'searchEmptyTitle'>;
    onNavigate: (url: string) => void;
}) {
    const [query, setQuery] = React.useState('');
    const [selectedIdx, setSelectedIdx] = React.useState(0);

    useVibeShortcut(
        [
            {
                id: 'react-docs-search',
                keys: 'mod+k',
                triggerInInputs: true,
                action: () => onOpenChange(!open),
            },
        ],
        true,
    );

    const filtered = React.useMemo(() => {
        const q = query.trim().toLowerCase();
        if (!q) return entries.slice(0, 18);
        return entries
            .filter((item) => {
                const hay = `${item.label} ${item.tag ?? ''} ${item.description} ${item.groupLabel}`.toLowerCase();
                return hay.includes(q);
            })
            .slice(0, 24);
    }, [entries, query]);

    React.useEffect(() => {
        setSelectedIdx(0);
    }, [query, open]);

    const handleSelect = (item: DocsSearchEntry) => {
        onOpenChange(false);
        setQuery('');
        onNavigate(item.url);
    };

    const handleKeyDown = (event: React.KeyboardEvent<HTMLDivElement>) => {
        if (filtered.length === 0) return;
        if (event.key === 'ArrowDown') {
            event.preventDefault();
            setSelectedIdx((i) => (i + 1) % filtered.length);
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            setSelectedIdx((i) => (i - 1 + filtered.length) % filtered.length);
        } else if (event.key === 'Enter' && filtered[selectedIdx]) {
            event.preventDefault();
            handleSelect(filtered[selectedIdx]);
        }
    };

    return (
        <Modal
            open={open}
            onOpenChange={(next) => {
                onOpenChange(next);
                if (!next) setQuery('');
            }}
            size="lg"
            title="Quick Search"
        >
            <div className="space-y-4" onKeyDown={handleKeyDown}>
                <Input
                    type="search"
                    value={query}
                    onChange={(e) => setQuery(e.currentTarget.value)}
                    placeholder={strings.searchPlaceholder}
                    autoFocus
                />

                {filtered.length === 0 ? (
                    <div className="py-10 text-center text-sm text-muted-foreground">
                        {strings.searchEmptyTitle}
                    </div>
                ) : (
                    <ul className="max-h-80 overflow-y-auto space-y-1 pr-1 scrollbar" role="listbox">
                        {filtered.map((item, idx) => (
                            <li key={item.route} role="option" aria-selected={idx === selectedIdx}>
                                <button
                                    type="button"
                                    onClick={() => handleSelect(item)}
                                    onMouseEnter={() => setSelectedIdx(idx)}
                                    className={cn(
                                        'w-full flex items-center justify-between gap-3 rounded-xl px-3.5 py-2.5 text-left transition-colors cursor-pointer',
                                        idx === selectedIdx ? 'bg-muted text-foreground' : 'hover:bg-muted/60',
                                    )}
                                >
                                    <div className="min-w-0">
                                        <div className="flex items-center gap-2">
                                            <span className="text-sm font-medium text-foreground truncate">
                                                {item.label}
                                            </span>
                                            <span className="text-[11px] text-muted-foreground">
                                                {item.groupLabel}
                                            </span>
                                        </div>
                                        {item.description ? (
                                            <p className="text-xs text-muted-foreground truncate mt-0.5">
                                                {item.description}
                                            </p>
                                        ) : null}
                                    </div>
                                    {item.tag ? (
                                        <Badge variant="secondary" size="xs" className="rounded-full font-mono shrink-0">
                                            {item.tag}
                                        </Badge>
                                    ) : null}
                                </button>
                            </li>
                        ))}
                    </ul>
                )}
            </div>
        </Modal>
    );
}
