import * as React from 'react';
import { Input } from '../../react/components/Input';
import { Modal, ModalContent, ModalFooter, ModalHeader } from '../../react/components/Modal';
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
    onSwitchLocale,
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
    onSwitchLocale?: (code: LocaleCode, url: string) => void;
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
                tag: modalStrings?.tagTheme ?? '⌘J',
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
                    if (onSwitchLocale) {
                        onSwitchLocale(targetLocale.code, targetLocale.url);
                    } else {
                        onNavigate(targetLocale.url);
                    }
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
            tag: modalStrings?.tagReset ?? 'Reset',
            onSelect: () => {
                setRecentUrls([]);
                writeStoredList(RECENT_STORAGE_KEY, []);
                setNotice(modalStrings?.clearHistoryToast ?? 'History cleared.');
            },
        });

        return list;
    }, [modalStrings, locales, locale, onToggleTheme, onNavigate, onSwitchLocale, closeAndReset]);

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

    const handleKeyDown = (event: React.KeyboardEvent<HTMLDialogElement>) => {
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
            id="global-search-modal"
            open={open}
            onOpenChange={(next) => {
                onOpenChange(next);
                if (!next) {
                    setQuery('');
                    setNotice(null);
                }
            }}
            position="top"
            size="2xl"
            showClose={false}
            aria-label={modalStrings?.title ?? 'Search documentation'}
            onKeyDown={handleKeyDown}
        >
                <ModalHeader className="p-0 gap-0 border-b border-border font-normal">
                    <div className="relative px-4 sm:px-5 py-3 sm:py-3.5 bg-card">
                        <div className="rounded-xl bg-muted/70 border border-border/70 focus-within:bg-muted focus-within:border-primary/40 transition-colors">
                            <Input
                                type="search"
                                variant="ghost"
                                size="lg"
                                value={query}
                                onChange={(e) => {
                                    setNotice(null);
                                    setQuery(e.currentTarget.value);
                                }}
                                placeholder={strings.searchPlaceholder}
                                autoFocus
                                className="hover:bg-transparent focus-within:ring-0"
                                leadingIcon={
                                    <svg className="size-5 text-muted-foreground/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <circle cx="11.5" cy="11.5" r="9.5" />
                                        <path d="M18.5 18.5L22 22" />
                                    </svg>
                                }
                                trailingIcon={
                                    query ? (
                                        <button
                                            type="button"
                                            onClick={() => setQuery('')}
                                            aria-label={modalStrings?.clear ?? 'Clear search'}
                                            className="p-1 rounded-md text-muted-foreground hover:text-foreground hover:bg-muted transition-colors cursor-pointer"
                                        >
                                            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <path d="M19 5L5 19M19 19L5 5" />
                                            </svg>
                                        </button>
                                    ) : undefined
                                }
                            />
                        </div>
                    </div>

                    <div
                        className="flex items-center gap-1 px-4 sm:px-5 py-2 border-t border-border/60 overflow-x-auto scrollbar bg-card text-xs select-none"
                        role="tablist"
                        aria-label={modalStrings?.filterAria ?? 'Search category filters'}
                    >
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
                                        'inline-flex items-center justify-center gap-1.5 h-7 px-3 rounded-full text-xs transition-colors duration-150 shrink-0 cursor-pointer',
                                        active
                                            ? 'bg-primary text-primary-foreground shadow-xs font-semibold'
                                            : 'text-muted-foreground hover:text-foreground hover:bg-muted/70 font-medium',
                                    )}
                                >
                                    <span className="leading-none">{filterLabels[mode]}</span>
                                </button>
                            );
                        })}
                    </div>
                </ModalHeader>

                <ModalContent className="p-2 sm:p-2.5 max-h-96 sm:max-h-104 space-y-1 scrollbar">
                    {notice ? (
                        <div className="rounded-lg bg-primary/10 border border-primary/20 px-3 py-2 text-xs text-primary font-medium">
                            {notice}
                        </div>
                    ) : null}

                    {filtered.length === 0 ? (
                        <div className="py-12 px-4 text-center flex flex-col items-center justify-center">
                            <div className="size-12 rounded-full bg-muted flex items-center justify-center text-muted-foreground mb-3 shadow-inner border border-border/60">
                                <svg className="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <circle cx="11.5" cy="11.5" r="9.5" />
                                    <path d="M18.5 18.5L22 22" />
                                    <path d="M9 11.5h5" />
                                </svg>
                            </div>
                            <h3 className="text-sm font-semibold text-foreground">{strings.searchEmptyTitle}</h3>
                            <p className="text-xs text-muted-foreground max-w-xs mt-1">
                                {query && modalStrings?.emptyDesc
                                    ? modalStrings.emptyDesc.replace(':query', query)
                                    : (modalStrings?.emptyHint ?? '')}
                            </p>
                        </div>
                    ) : (
                        <ul className="flex flex-col gap-1" role="listbox">
                            {filtered.map((item, idx) => {
                                const isPinned = item.url ? pinnedUrls.includes(item.url) : false;
                                const activeRow = idx === selectedIdx;

                                return (
                                    <li key={item.id} role="option" aria-selected={activeRow} className="group/search-row flex items-center gap-1">
                                        <button
                                            type="button"
                                            onClick={item.onSelect}
                                            onMouseEnter={() => setSelectedIdx(idx)}
                                            className={cn(
                                                'relative overflow-hidden flex-1 min-w-0 flex items-center gap-3 px-3 py-2.5 rounded-xl cursor-pointer transition-all duration-150 text-left group/search-item',
                                                activeRow
                                                    ? 'bg-secondary text-foreground shadow-2xs ring-1 ring-border'
                                                    : 'text-foreground/85 hover:bg-muted/50 hover:text-foreground',
                                            )}
                                        >
                                            <div
                                                className={cn(
                                                    'shrink-0 size-9 rounded-lg flex items-center justify-center transition-colors border',
                                                    activeRow
                                                        ? 'bg-background text-foreground border-border shadow-2xs'
                                                        : 'bg-muted/60 text-muted-foreground border-border/50 group-hover/search-item:text-foreground',
                                                )}
                                            >
                                                <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                    <circle cx="11.5" cy="11.5" r="9.5" />
                                                    <path d="M18.5 18.5L22 22" />
                                                </svg>
                                            </div>

                                            <div className="flex-1 min-w-0">
                                                <p className={cn('text-xs sm:text-sm font-medium truncate tracking-tight text-foreground', activeRow && 'font-semibold')}>
                                                    {item.label}
                                                </p>
                                                {item.description ? (
                                                    <p className="text-[11px] sm:text-xs text-muted-foreground truncate mt-0.5">
                                                        {item.description}
                                                    </p>
                                                ) : null}
                                            </div>

                                            <div className="shrink-0 flex items-center gap-1.5">
                                                {item.groupLabel ? (
                                                    <span
                                                        className={cn(
                                                            'hidden sm:inline-flex items-center h-5 px-2.5 rounded-full text-[10px] font-medium shrink-0 border transition-colors',
                                                            activeRow
                                                                ? 'bg-background/80 text-secondary-foreground border-border/80'
                                                                : 'bg-secondary text-secondary-foreground border-border/60',
                                                        )}
                                                    >
                                                        {item.groupLabel}
                                                    </span>
                                                ) : null}

                                                {item.tag ? (
                                                    <kbd
                                                        className={cn(
                                                            'hidden sm:inline-flex items-center h-5 px-2 text-[10px] font-mono rounded-full shrink-0 border transition-colors',
                                                            activeRow
                                                                ? 'bg-background/80 text-secondary-foreground border-border/80'
                                                                : 'bg-secondary text-secondary-foreground border-border/60',
                                                        )}
                                                    >
                                                        {item.tag}
                                                    </kbd>
                                                ) : null}

                                                {item.category !== 'menu' ? (
                                                    <span className="inline-flex items-center h-5 px-2.5 rounded-full text-[10px] font-semibold shrink-0 bg-primary text-primary-foreground shadow-2xs transition-colors">
                                                        {categoryBadgeLabel(item.category)}
                                                    </span>
                                                ) : null}

                                                <svg
                                                    className={cn(
                                                        'size-4 transition-transform shrink-0 opacity-0 group-hover/search-item:opacity-100',
                                                        activeRow ? 'opacity-100 translate-x-0.5 text-foreground' : 'text-muted-foreground',
                                                    )}
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    strokeWidth="1.5"
                                                    strokeLinecap="round"
                                                    strokeLinejoin="round"
                                                    aria-hidden="true"
                                                >
                                                    <path d="M9 5l7 7-7 7" />
                                                </svg>
                                            </div>
                                        </button>

                                        {item.url ? (
                                            <button
                                                type="button"
                                                onClick={(e) => {
                                                    e.stopPropagation();
                                                    togglePin(item.url!);
                                                }}
                                                aria-label={
                                                    isPinned
                                                        ? (modalStrings?.unpin ? modalStrings.unpin.replace(':label', item.label) : `Unpin ${item.label}`)
                                                        : (modalStrings?.pin ? modalStrings.pin.replace(':label', item.label) : `Pin ${item.label}`)
                                                }
                                                title={
                                                    isPinned
                                                        ? (modalStrings?.unpin ? modalStrings.unpin.replace(':label', item.label) : 'Unpin')
                                                        : (modalStrings?.pin ? modalStrings.pin.replace(':label', item.label) : 'Pin')
                                                }
                                                className={cn(
                                                    'size-7 shrink-0 rounded-lg items-center justify-center transition-colors cursor-pointer',
                                                    isPinned
                                                        ? 'inline-flex text-primary bg-primary/10 hover:bg-primary/20'
                                                        : 'hidden group-hover/search-row:inline-flex group-focus-within/search-row:inline-flex text-muted-foreground hover:text-foreground hover:bg-muted',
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
                </ModalContent>

                <ModalFooter className="justify-between px-4 sm:px-5 py-2.5 text-[11px] select-none border-t border-border bg-card">
                    <div className="flex items-center gap-3 text-muted-foreground">
                        <span className="flex items-center gap-1">
                            <kbd className="font-mono bg-muted text-muted-foreground border border-border/70 rounded px-1.5 py-0.5 text-[10px]">↑↓</kbd>
                            <span>{footerStrings?.navigation ?? 'Navigate'}</span>
                        </span>
                        <span className="flex items-center gap-1">
                            <kbd className="font-mono bg-muted text-muted-foreground border border-border/70 rounded px-1.5 py-0.5 text-[10px]">↵</kbd>
                            <span>{footerStrings?.select ?? 'Select'}</span>
                        </span>
                        <span className="hidden sm:flex items-center gap-1">
                            <kbd className="font-mono bg-muted text-muted-foreground border border-border/70 rounded px-1.5 py-0.5 text-[10px]">Tab</kbd>
                            <span>{footerStrings?.category ?? 'Category'}</span>
                        </span>
                        <span className="hidden sm:flex items-center gap-1">
                            <kbd className="font-mono bg-muted text-muted-foreground border border-border/70 rounded px-1.5 py-0.5 text-[10px]">ESC</kbd>
                            <span>{footerStrings?.close ?? 'Close'}</span>
                        </span>
                    </div>

                    <div className="flex items-center gap-2">
                        <span>
                            {filtered.length} {footerStrings?.results ?? 'results'}
                        </span>
                        <span className="text-border">•</span>
                        <span className="font-medium text-foreground/80">{footerStrings?.branding ?? 'Vibe Search'}</span>
                    </div>
                </ModalFooter>
        </Modal>
    );
}

