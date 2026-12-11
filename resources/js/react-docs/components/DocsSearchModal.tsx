import * as React from 'react';
import { Badge } from '../../react/components/Badge';
import { Input } from '../../react/components/Input';
import { Modal } from '../../react/components/Modal';
import { useVibeShortcut } from '../../react/hooks/useVibeShortcut';
import { cn } from '../../react/lib/cn';
import type { DocsLocaleOption, DocsSearchEntry, DocsUiStrings, LocaleCode } from '../types';

type SearchCategory = 'menu' | 'history' | 'pinned' | 'action';
type FilterMode = 'all' | SearchCategory;

interface ResolvedSearchItem {
    id: string;
    category: SearchCategory;
    label: string;
    description: string;
    tag?: string | null;
    groupLabel?: string;
    url?: string;
    onSelect: () => void;
    pinnable?: { route: string; url: string; label: string; description: string; tag?: string | null; groupLabel: string };
}

const RECENT_STORAGE_KEY = 'vibe-docs-react-recent';
const PINNED_STORAGE_KEY = 'vibe-docs-react-pinned';
const FILTER_ORDER: FilterMode[] = ['all', 'menu', 'history', 'pinned', 'action'];

function readStoredList(key: string): string[] {
    if (typeof window === 'undefined') return [];
    try {
        const raw = window.localStorage.getItem(key);
        const parsed = raw ? JSON.parse(raw) : [];
        return Array.isArray(parsed) ? parsed.filter((v): v is string => typeof v === 'string') : [];
    } catch {
        return [];
    }
}

function writeStoredList(key: string, items: string[]): void {
    if (typeof window === 'undefined') return;
    try {
        window.localStorage.setItem(key, JSON.stringify(items));
    } catch {
        // Ignore storage quota / private mode failures
    }
}

export function DocsSearchModal({
    open,
    onOpenChange,
    entries,
    strings,
    onNavigate,
    locale,
    locales = [],
    currentPath,
    onToggleTheme,
}: {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    entries: DocsSearchEntry[];
    strings: Pick<DocsUiStrings, 'searchPlaceholder' | 'searchEmptyTitle' | 'searchModal'>;
    onNavigate: (url: string) => void;
    locale?: LocaleCode;
    locales?: DocsLocaleOption[];
    currentPath?: string;
    onToggleTheme?: () => void;
}) {
    const [query, setQuery] = React.useState('');
    const [filter, setFilter] = React.useState<FilterMode>('all');
    const [selectedIdx, setSelectedIdx] = React.useState(0);
    const [recentUrls, setRecentUrls] = React.useState<string[]>(() => readStoredList(RECENT_STORAGE_KEY));
    const [pinnedUrls, setPinnedUrls] = React.useState<string[]>(() => readStoredList(PINNED_STORAGE_KEY));
    const [notice, setNotice] = React.useState<string | null>(null);

    const modalStrings = strings.searchModal;

    React.useEffect(() => {
        if (!currentPath) return;
        const matched = entries.find((item) => item.url === currentPath);
        if (!matched) return;
        setRecentUrls((prev) => {
            const next = [matched.url, ...prev.filter((u) => u !== matched.url)].slice(0, 8);
            writeStoredList(RECENT_STORAGE_KEY, next);
            return next;
        });
    }, [currentPath, entries]);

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

    const entryByUrl = React.useMemo(() => {
        const map = new Map<string, DocsSearchEntry>();
        entries.forEach((entry) => map.set(entry.url, entry));
        return map;
    }, [entries]);

    const togglePin = React.useCallback((url: string) => {
        setPinnedUrls((prev) => {
            const next = prev.includes(url) ? prev.filter((u) => u !== url) : [url, ...prev].slice(0, 12);
            writeStoredList(PINNED_STORAGE_KEY, next);
            return next;
        });
    }, []);

    const closeAndReset = React.useCallback(() => {
        onOpenChange(false);
        setQuery('');
        setNotice(null);
    }, [onOpenChange]);

    const quickActions = React.useMemo<ResolvedSearchItem[]>(() => {
        const actionsStrings = modalStrings?.actions;
        const targetLocale = locales.find((loc) => loc.code !== locale);
        const list: ResolvedSearchItem[] = [];

        if (onToggleTheme) {
            list.push({
                id: 'action-theme',
                category: 'action',
                label: actionsStrings?.themeTitle ?? 'Toggle Dark / Light Mode',
                description: actionsStrings?.themeSubtitle ?? 'Switch between Dark Mode and Light Mode',
                groupLabel: modalStrings?.categories.action ?? 'Action',
                tag: '⌘J',
                onSelect: () => {
                    onToggleTheme();
                    closeAndReset();
                },
            });
        }

        if (targetLocale) {
            list.push({
                id: 'action-locale',
                category: 'action',
                label: actionsStrings?.switchLangTitle ?? `Switch Language (${targetLocale.label})`,
                description: actionsStrings?.switchLangSubtitle ?? 'Change documentation interface language',
                groupLabel: modalStrings?.categories.action ?? 'Action',
                tag: targetLocale.label,
                onSelect: () => {
                    closeAndReset();
                    onNavigate(targetLocale.url);
                },
            });
        }

        list.push({
            id: 'action-fullscreen',
            category: 'action',
            label: actionsStrings?.fullscreenTitle ?? 'Toggle Fullscreen Mode',
            description: actionsStrings?.fullscreenSubtitle ?? 'Enter or exit browser fullscreen view',
            groupLabel: modalStrings?.categories.action ?? 'Action',
            tag: 'F11',
            onSelect: () => {
                if (typeof document !== 'undefined') {
                    if (document.fullscreenElement) {
                        void document.exitFullscreen?.();
                    } else {
                        void document.documentElement.requestFullscreen?.();
                    }
                }
                closeAndReset();
            },
        });

        list.push({
            id: 'action-clear-history',
            category: 'action',
            label: actionsStrings?.clearHistoryTitle ?? 'Clear All Browsing History',
            description: actionsStrings?.clearHistorySubtitle ?? 'Remove page visit history from local storage',
            groupLabel: modalStrings?.categories.action ?? 'Action',
            tag: 'Reset',
            onSelect: () => {
                setRecentUrls([]);
                writeStoredList(RECENT_STORAGE_KEY, []);
                setNotice(modalStrings?.clearHistoryToast ?? 'History cleared.');
            },
        });

        return list;
    }, [modalStrings, locales, locale, onToggleTheme, onNavigate, closeAndReset]);

    const filtered = React.useMemo<ResolvedSearchItem[]>(() => {
        const q = query.trim().toLowerCase();

        const mapEntry = (entry: DocsSearchEntry, category: SearchCategory): ResolvedSearchItem => ({
            id: `${category}-${entry.route}`,
            category,
            label: entry.label,
            description: entry.description,
            tag: entry.tag,
            groupLabel: entry.groupLabel,
            url: entry.url,
            pinnable: entry,
            onSelect: () => {
                closeAndReset();
                onNavigate(entry.url);
            },
        });

        const recentItems = recentUrls
            .map((url) => entryByUrl.get(url))
            .filter((e): e is DocsSearchEntry => Boolean(e))
            .map((e) => mapEntry(e, 'history'));

        const pinnedItems = pinnedUrls
            .map((url) => entryByUrl.get(url))
            .filter((e): e is DocsSearchEntry => Boolean(e))
            .map((e) => mapEntry(e, 'pinned'));

        const menuItems = entries.map((e) => mapEntry(e, 'menu'));

        const pool =
            filter === 'all'
                ? [...pinnedItems, ...recentItems, ...menuItems, ...quickActions]
                : filter === 'history'
                  ? recentItems
                  : filter === 'pinned'
                    ? pinnedItems
                    : filter === 'action'
                      ? quickActions
                      : menuItems;

        if (!q) {
            // Avoid duplicating URLs in 'all' default view while prioritizing pinned -> recent -> menu -> actions
            const seen = new Set<string>();
            const deduped: ResolvedSearchItem[] = [];
            for (const item of pool) {
                const key = item.url ?? item.id;
                if (filter === 'all' && seen.has(key)) continue;
                seen.add(key);
                deduped.push(item);
                if (deduped.length >= 24) break;
            }
            return deduped;
        }

        const seen = new Set<string>();
        const matched: ResolvedSearchItem[] = [];
        for (const item of pool) {
            const hay = `${item.label} ${item.tag ?? ''} ${item.description} ${item.groupLabel ?? ''}`.toLowerCase();
            if (!hay.includes(q)) continue;
            const key = item.url ?? item.id;
            if (filter === 'all' && seen.has(key)) continue;
            seen.add(key);
            matched.push(item);
            if (matched.length >= 24) break;
        }
        return matched;
    }, [query, filter, entries, entryByUrl, recentUrls, pinnedUrls, quickActions, closeAndReset, onNavigate]);

    React.useEffect(() => {
        setSelectedIdx(0);
    }, [query, filter, open]);

    const handleKeyDown = (event: React.KeyboardEvent<HTMLDivElement>) => {
        if (event.key === 'Tab') {
            event.preventDefault();
            const currentPos = FILTER_ORDER.indexOf(filter);
            const nextPos = event.shiftKey
                ? (currentPos - 1 + FILTER_ORDER.length) % FILTER_ORDER.length
                : (currentPos + 1) % FILTER_ORDER.length;
            setFilter(FILTER_ORDER[nextPos]);
            return;
        }

        if (filtered.length === 0) return;

        if (event.key === 'ArrowDown') {
            event.preventDefault();
            setSelectedIdx((i) => (i + 1) % filtered.length);
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            setSelectedIdx((i) => (i - 1 + filtered.length) % filtered.length);
        } else if (event.key === 'Enter' && filtered[selectedIdx]) {
            event.preventDefault();
            filtered[selectedIdx].onSelect();
        }
    };

    const filterLabels: Record<FilterMode, string> = {
        all: modalStrings?.filters.all ?? 'All',
        menu: modalStrings?.filters.menu ?? 'Menu',
        history: modalStrings?.filters.history ?? 'History',
        pinned: modalStrings?.filters.pinned ?? 'Pinned',
        action: modalStrings?.filters.action ?? 'Actions',
    };

    const categoryBadgeLabel = (cat: SearchCategory): string =>
        modalStrings?.categories[cat] ??
        (cat === 'history' ? 'History' : cat === 'pinned' ? 'Pinned' : cat === 'action' ? 'Action' : 'Menu');

    const footerStrings = modalStrings?.footer;

    return (
        <Modal
            open={open}
            onOpenChange={(next) => {
                onOpenChange(next);
                if (!next) {
                    setQuery('');
                    setNotice(null);
                }
            }}
            size="lg"
            title={modalStrings?.title ?? 'Quick Search'}
        >
            <div className="space-y-3" onKeyDown={handleKeyDown}>
                <div className="relative">
                    <Input
                        type="search"
                        value={query}
                        onChange={(e) => {
                            setNotice(null);
                            setQuery(e.currentTarget.value);
                        }}
                        placeholder={strings.searchPlaceholder}
                        autoFocus
                        className={query ? 'pr-9' : undefined}
                    />
                    {query ? (
                        <button
                            type="button"
                            onClick={() => setQuery('')}
                            aria-label={modalStrings?.clear ?? 'Clear search'}
                            className="absolute right-2.5 top-1/2 -translate-y-1/2 size-6 rounded-md inline-flex items-center justify-center text-muted-foreground hover:text-foreground hover:bg-muted transition-colors cursor-pointer"
                        >
                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                <path d="M18 6 6 18M6 6l12 12" />
                            </svg>
                        </button>
                    ) : null}
                </div>

                <div className="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Search category filters">
                    {FILTER_ORDER.map((mode) => {
                        const active = filter === mode;
                        return (
                            <button
                                key={mode}
                                type="button"
                                role="tab"
                                aria-selected={active}
                                onClick={() => setFilter(mode)}
                                className={cn(
                                    'px-2.5 py-1 rounded-full text-xs font-medium transition-colors cursor-pointer border',
                                    active
                                        ? 'bg-primary text-primary-foreground border-primary'
                                        : 'bg-muted/50 text-muted-foreground border-border/60 hover:text-foreground hover:bg-muted',
                                )}
                            >
                                {filterLabels[mode]}
                            </button>
                        );
                    })}
                </div>

                {notice ? (
                    <div className="rounded-lg bg-primary/10 border border-primary/20 px-3 py-2 text-xs text-primary font-medium">
                        {notice}
                    </div>
                ) : null}

                {filtered.length === 0 ? (
                    <div className="py-10 text-center space-y-1.5">
                        <p className="text-sm font-semibold text-foreground">{strings.searchEmptyTitle}</p>
                        <p className="text-xs text-muted-foreground max-w-sm mx-auto">
                            {query && modalStrings?.emptyDesc
                                ? modalStrings.emptyDesc.replace(':query', query)
                                : (modalStrings?.emptyHint ?? '')}
                        </p>
                    </div>
                ) : (
                    <ul className="max-h-80 overflow-y-auto space-y-1 pr-1 scrollbar" role="listbox">
                        {filtered.map((item, idx) => {
                            const isPinned = item.url ? pinnedUrls.includes(item.url) : false;

                            return (
                                <li key={item.id} role="option" aria-selected={idx === selectedIdx} className="group flex items-center gap-1">
                                    <button
                                        type="button"
                                        onClick={item.onSelect}
                                        onMouseEnter={() => setSelectedIdx(idx)}
                                        className={cn(
                                            'flex-1 min-w-0 flex items-center justify-between gap-3 rounded-xl px-3.5 py-2.5 text-left transition-colors cursor-pointer',
                                            idx === selectedIdx ? 'bg-muted text-foreground' : 'hover:bg-muted/60',
                                        )}
                                    >
                                        <div className="min-w-0">
                                            <div className="flex items-center gap-2">
                                                <span className="text-sm font-medium text-foreground truncate">
                                                    {item.label}
                                                </span>
                                                {item.groupLabel ? (
                                                    <span className="text-[11px] text-muted-foreground truncate">
                                                        {item.groupLabel}
                                                    </span>
                                                ) : null}
                                            </div>
                                            {item.description ? (
                                                <p className="text-xs text-muted-foreground truncate mt-0.5">
                                                    {item.description}
                                                </p>
                                            ) : null}
                                        </div>
                                        <div className="flex items-center gap-1.5 shrink-0">
                                            {item.category !== 'menu' ? (
                                                <Badge variant="primary" size="xs" className="rounded-full">
                                                    {categoryBadgeLabel(item.category)}
                                                </Badge>
                                            ) : null}
                                            {item.tag ? (
                                                <Badge variant="secondary" size="xs" className="rounded-full font-mono">
                                                    {item.tag}
                                                </Badge>
                                            ) : null}
                                        </div>
                                    </button>
                                    {item.url ? (
                                        <button
                                            type="button"
                                            onClick={(e) => {
                                                e.stopPropagation();
                                                togglePin(item.url!);
                                            }}
                                            aria-label={isPinned ? `Unpin ${item.label}` : `Pin ${item.label}`}
                                            title={isPinned ? 'Unpin' : 'Pin'}
                                            className={cn(
                                                'size-7 shrink-0 rounded-lg inline-flex items-center justify-center transition-colors cursor-pointer',
                                                isPinned
                                                    ? 'text-primary bg-primary/10 hover:bg-primary/20'
                                                    : 'text-muted-foreground/50 opacity-0 group-hover:opacity-100 hover:text-foreground hover:bg-muted',
                                            )}
                                        >
                                            <svg className="size-3.5" viewBox="0 0 24 24" fill={isPinned ? 'currentColor' : 'none'} stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                                <path d="M12 17v5M9 10.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24V16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V7a1 1 0 0 1 1-1 2 2 0 0 0 0-4H8a2 2 0 0 0 0 4 1 1 0 0 1 1 1z" />
                                            </svg>
                                        </button>
                                    ) : null}
                                </li>
                            );
                        })}
                    </ul>
                )}

                <div className="pt-2 border-t border-border/60 flex flex-wrap items-center justify-between gap-2 text-[11px] text-muted-foreground">
                    <div className="flex flex-wrap items-center gap-3">
                        <span className="inline-flex items-center gap-1">
                            <kbd className="px-1.5 py-0.5 rounded bg-muted border border-border/70 font-mono text-[10px]">↑↓</kbd>
                            <span>{footerStrings?.navigation ?? 'Navigate'}</span>
                        </span>
                        <span className="inline-flex items-center gap-1">
                            <kbd className="px-1.5 py-0.5 rounded bg-muted border border-border/70 font-mono text-[10px]">↵</kbd>
                            <span>{footerStrings?.select ?? 'Select'}</span>
                        </span>
                        <span className="inline-flex items-center gap-1">
                            <kbd className="px-1.5 py-0.5 rounded bg-muted border border-border/70 font-mono text-[10px]">Tab</kbd>
                            <span>{footerStrings?.category ?? 'Category'}</span>
                        </span>
                        <span className="inline-flex items-center gap-1">
                            <kbd className="px-1.5 py-0.5 rounded bg-muted border border-border/70 font-mono text-[10px]">Esc</kbd>
                            <span>{footerStrings?.close ?? 'Close'}</span>
                        </span>
                    </div>
                    <div className="flex items-center gap-2 font-medium">
                        <span>
                            {filtered.length} {footerStrings?.results ?? 'results'}
                        </span>
                        <span className="text-border">·</span>
                        <span className="text-foreground/80">{footerStrings?.branding ?? 'Vibe Search'}</span>
                    </div>
                </div>
            </div>
        </Modal>
    );
}

