import * as React from 'react';
import { cn } from '../lib/cn';
import { Badge, type BadgeVariant } from './Badge';

export type TabsVariant = 'pill' | 'underline' | 'button' | 'sidebar';
export type TabsLayout = 'rows' | 'cols';
export type TabsOrientation = 'horizontal' | 'vertical';
export type TabsMobileMode = 'auto' | 'collapsible' | 'scroll' | 'stack';
export type TabsSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';

interface TabsContextValue {
    baseId: string;
    activeTab: string;
    setActiveTab: (value: string) => void;
    variant: TabsVariant;
    layout: TabsLayout;
    size: TabsSize;
    fitted: boolean;
    mobileMode: Exclude<TabsMobileMode, 'auto'>;
    mobileOpen: boolean;
    setMobileOpen: React.Dispatch<React.SetStateAction<boolean>>;
}

const TabsContext = React.createContext<TabsContextValue | null>(null);

function useTabsContext(): TabsContextValue {
    const ctx = React.useContext(TabsContext);
    if (!ctx) {
        throw new Error('Tabs subcomponents must be rendered inside <Tabs>.');
    }
    return ctx;
}

export interface TabsProps extends React.HTMLAttributes<HTMLDivElement> {
    id?: string;
    value?: string;
    selected?: string;
    defaultValue?: string;
    default?: string;
    onValueChange?: (value: string) => void;
    variant?: TabsVariant;
    layout?: TabsLayout;
    orientation?: TabsOrientation;
    mobileMode?: TabsMobileMode;
    persist?: boolean;
    syncUrl?: boolean | string;
    size?: TabsSize;
    fitted?: boolean;
}

export function Tabs({
    id,
    value,
    selected,
    defaultValue,
    default: defaultAlias,
    onValueChange,
    variant = 'pill',
    layout = 'rows',
    orientation,
    mobileMode = 'auto',
    persist = false,
    syncUrl = false,
    size = 'md',
    fitted = false,
    className,
    children,
    ...props
}: TabsProps) {
    const reactId = React.useId();
    const baseId = id ?? `vibe-tabs-${reactId.replace(/:/g, '')}`;
    const controlledValue = value ?? selected;
    const initialFallback = defaultValue ?? defaultAlias ?? '';
    const storageKey = `vibe-tabs-${baseId}`;
    const syncParam = typeof syncUrl === 'string' ? syncUrl : syncUrl ? 'tab' : null;

    const [uncontrolled, setUncontrolled] = React.useState<string>(() => {
        if (typeof window !== 'undefined') {
            if (syncParam) {
                const urlVal = new URLSearchParams(window.location.search).get(syncParam);
                if (urlVal) return urlVal;
            }
            if (persist) {
                try {
                    const stored = window.localStorage.getItem(storageKey);
                    if (stored) return stored;
                } catch {
                    // Ignore storage restrictions
                }
            }
        }
        return initialFallback;
    });
    const [mobileOpen, setMobileOpen] = React.useState(false);
    const activeTab = controlledValue !== undefined ? controlledValue : uncontrolled;

    const setActiveTab = React.useCallback(
        (next: string) => {
            if (controlledValue === undefined) {
                setUncontrolled(next);
            }
            if (typeof window !== 'undefined') {
                if (persist) {
                    try {
                        window.localStorage.setItem(storageKey, next);
                    } catch {
                        // Ignore storage failures
                    }
                }
                if (syncParam) {
                    try {
                        const url = new URL(window.location.href);
                        url.searchParams.set(syncParam, next);
                        window.history.replaceState({}, '', url.toString());
                    } catch {
                        // Ignore URL rewrite errors in non-browser environments
                    }
                }
            }
            setMobileOpen(false);
            onValueChange?.(next);
        },
        [controlledValue, onValueChange, persist, storageKey, syncParam],
    );

    const resolvedLayout: TabsLayout =
        variant === 'sidebar' || orientation === 'vertical' ? 'cols' : layout;
    const resolvedMobileMode: Exclude<TabsMobileMode, 'auto'> =
        mobileMode === 'auto' ? (resolvedLayout === 'cols' ? 'collapsible' : 'scroll') : mobileMode;

    return (
        <TabsContext.Provider
            value={{
                baseId,
                activeTab,
                setActiveTab,
                variant,
                layout: resolvedLayout,
                size,
                fitted,
                mobileMode: resolvedMobileMode,
                mobileOpen,
                setMobileOpen,
            }}
        >
            <div
                id={baseId}
                className={cn(
                    'vibe-tabs',
                    `vibe-tabs-variant-${variant}`,
                    resolvedLayout === 'cols' ? 'vibe-tabs-layout-cols flex flex-col md:flex-row gap-6' : 'vibe-tabs-layout-rows flex flex-col gap-4',
                    className,
                )}
                {...props}
            >
                {children}
            </div>
        </TabsContext.Provider>
    );
}

export interface TabsListProps extends React.HTMLAttributes<HTMLDivElement> {
    fitted?: boolean;
    grow?: boolean;
    mobileTitle?: string;
}

export function TabsList({ fitted: listFitted, grow = false, mobileTitle = 'Select tab', className, children, ...props }: TabsListProps) {
    const { variant, layout, fitted, activeTab, mobileMode, mobileOpen, setMobileOpen } = useTabsContext();
    const listRef = React.useRef<HTMLDivElement | null>(null);
    const isFitted = listFitted ?? grow ?? fitted;

    const hasCustomRadius = typeof className === 'string' && /(?:^|\s)(?:[a-z0-9-]+:)*rounded(?:-[^\s]+)?(?=\s|$)/.test(className);

    const variantListClasses = (() => {
        if (variant === 'sidebar') {
            return 'flex flex-col border-b md:border-b-0 md:border-r border-border w-full md:w-60 shrink-0 self-stretch p-2 md:p-3.5 gap-1.5 md:gap-1';
        }
        if (layout === 'cols') {
            if (variant === 'underline') return 'flex flex-row md:flex-col overflow-x-auto md:overflow-visible hide-scroll border-b md:border-b-0 md:border-r border-border w-full md:w-60 shrink-0';
            if (variant === 'button') return 'flex flex-row md:flex-col overflow-x-auto md:overflow-visible hide-scroll gap-2 w-full md:w-60 shrink-0';
            return 'flex flex-row md:flex-col overflow-x-auto md:overflow-visible hide-scroll gap-1 p-1.5 bg-muted rounded-xl border border-border/40 w-full md:w-60 shrink-0';
        }
        if (variant === 'underline') return 'flex items-center gap-6 border-b border-border w-full overflow-x-auto hide-scroll snap-x';
        if (variant === 'button') return 'flex flex-wrap items-center gap-2 w-full';
        return 'inline-flex items-center gap-1 p-1 bg-muted rounded-xl border border-border/40 max-w-full overflow-x-auto hide-scroll snap-x';
    })();

    const activeTriggerLabel = React.useMemo(() => {
        const items = React.Children.toArray(children);
        for (const child of items) {
            if (React.isValidElement<{ value?: string; children?: React.ReactNode }>(child) && child.props.value === activeTab) {
                return child.props.children ?? activeTab;
            }
        }
        return activeTab || mobileTitle;
    }, [activeTab, children, mobileTitle]);

    const handleKeyDown = (event: React.KeyboardEvent<HTMLDivElement>) => {
        const container = listRef.current;
        if (!container) return;

        const tabs = Array.from(container.querySelectorAll<HTMLButtonElement>('[role="tab"]:not([disabled])'));
        const currentIdx = tabs.findIndex((t) => t === document.activeElement);
        if (currentIdx === -1 || tabs.length === 0) return;

        const nextKeys = layout === 'cols' ? ['ArrowDown'] : ['ArrowRight'];
        const prevKeys = layout === 'cols' ? ['ArrowUp'] : ['ArrowLeft'];

        let nextIdx: number | null = null;
        if (nextKeys.includes(event.key)) {
            nextIdx = (currentIdx + 1) % tabs.length;
        } else if (prevKeys.includes(event.key)) {
            nextIdx = (currentIdx - 1 + tabs.length) % tabs.length;
        } else if (event.key === 'Home') {
            nextIdx = 0;
        } else if (event.key === 'End') {
            nextIdx = tabs.length - 1;
        }

        if (nextIdx !== null) {
            event.preventDefault();
            tabs[nextIdx].focus();
            tabs[nextIdx].click();
        }
    };

    return (
        <div
            ref={listRef}
            onKeyDown={handleKeyDown}
            className={cn(
                'vibe-tabs-list select-none hide-scroll relative',
                hasCustomRadius && 'vibe-rounded-custom',
                variantListClasses,
                isFitted && '*:flex-1 w-full',
                className,
            )}
            {...props}
        >
            {mobileMode === 'collapsible' ? (
                <div className={cn('flex md:hidden items-center justify-between w-full', mobileOpen && 'pb-2 border-b border-border/50')}>
                    <button
                        type="button"
                        aria-expanded={mobileOpen}
                        onClick={() => setMobileOpen((prev) => !prev)}
                        className="vibe-tabs-mobile-toggle w-full flex items-center justify-between px-3.5 py-2.5 min-h-10 rounded-xl border border-border/80 bg-card hover:bg-muted/40 text-foreground shadow-2xs transition-colors cursor-pointer"
                    >
                        <span className="truncate font-semibold text-sm">{activeTriggerLabel}</span>
                        <svg
                            className={cn('size-4 text-muted-foreground transition-transform duration-200', mobileOpen && 'rotate-180')}
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            strokeWidth="2"
                            aria-hidden="true"
                        >
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                </div>
            ) : null}
            <div
                role="tablist"
                aria-orientation={layout === 'cols' ? 'vertical' : 'horizontal'}
                className={cn('contents', mobileMode === 'collapsible' && !mobileOpen && 'max-md:hidden')}
            >
                {children}
            </div>
        </div>
    );
}

const TAB_SIZES: Record<TabsVariant, Record<TabsSize, string>> = {
    pill: {
        xs: 'h-6 px-2 text-xs rounded-md',
        sm: 'h-7 px-2.5 text-xs rounded-md',
        md: 'h-8 px-3 text-sm rounded-lg',
        lg: 'h-9 px-3.5 text-sm rounded-lg',
        xl: 'h-10 px-4 text-base rounded-xl',
    },
    underline: {
        xs: 'h-7 px-2.5 text-xs pb-1.5 pt-1',
        sm: 'h-8 px-3 text-xs pb-2 pt-1.5',
        md: 'h-9 px-3.5 text-sm pb-2.5 pt-2',
        lg: 'h-10 px-4 text-sm pb-3 pt-2.5',
        xl: 'h-11 px-5 text-base pb-3 pt-2.5',
    },
    button: {
        xs: 'h-7 px-2.5 text-xs rounded-md',
        sm: 'h-8 px-3 text-xs rounded-md',
        md: 'h-9 px-3.5 text-sm rounded-lg',
        lg: 'h-10 px-4 text-sm rounded-lg',
        xl: 'h-11 px-5 text-base rounded-xl',
    },
    sidebar: {
        xs: 'min-h-7 px-2.5 py-1 text-xs rounded-md',
        sm: 'min-h-8 px-3 py-1.5 text-xs rounded-md',
        md: 'min-h-9 px-3.5 py-2 text-sm rounded-lg',
        lg: 'min-h-10 px-4 py-2.5 text-sm rounded-lg',
        xl: 'min-h-11 px-5 py-2.5 text-base rounded-xl',
    },
};

export interface TabsTriggerProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    value: string;
    icon?: React.ReactNode;
    badge?: string | number;
    badgeVariant?: BadgeVariant;
}

export function TabsTrigger({
    value,
    icon,
    badge,
    badgeVariant = 'secondary',
    disabled,
    className,
    children,
    onClick,
    ...props
}: TabsTriggerProps) {
    const { baseId, activeTab, setActiveTab, variant, layout, size } = useTabsContext();
    const isActive = activeTab === value;
    const tabId = `${baseId}-tab-${value}`;
    const panelId = `${baseId}-panel-${value}`;
    const hasCustomRadius = typeof className === 'string' && /(?:^|\s)(?:[a-z0-9-]+:)*rounded(?:-[^\s]+)?(?=\s|$)/.test(className);

    const activeClasses = (() => {
        if (variant === 'sidebar') {
            return 'bg-muted text-foreground font-semibold shadow-2xs forced-colors:outline-2 forced-colors:outline-solid';
        }
        if (variant === 'underline') {
            return layout === 'cols'
                ? 'border-b-2 md:border-b-0 md:border-r-2 border-primary text-foreground font-semibold -mb-px md:-mb-0 md:-mr-px rounded-none bg-transparent hover:bg-transparent shadow-none forced-colors:border-current'
                : 'border-b-2 border-primary text-foreground font-semibold -mb-px rounded-none bg-transparent hover:bg-transparent shadow-none forced-colors:border-current';
        }
        if (variant === 'button') {
            return 'bg-primary text-primary-foreground shadow-xs font-medium forced-colors:outline-2 forced-colors:outline-solid';
        }
        return 'bg-card text-foreground shadow-xs font-semibold ring-1 ring-border/50 forced-colors:outline-2 forced-colors:outline-solid';
    })();

    const inactiveClasses = (() => {
        if (variant === 'underline') {
            return layout === 'cols'
                ? 'border-b-2 md:border-b-0 md:border-r-2 border-transparent text-muted-foreground hover:text-foreground hover:border-muted-foreground/40 rounded-none bg-transparent font-medium hover:bg-transparent shadow-none'
                : 'border-b-2 border-transparent text-muted-foreground hover:text-foreground hover:border-muted-foreground/40 rounded-none bg-transparent font-medium hover:bg-transparent shadow-none';
        }
        if (variant === 'button') {
            return 'border border-border bg-card text-card-foreground shadow-2xs hover:bg-muted hover:text-foreground font-medium';
        }
        return 'text-muted-foreground hover:text-foreground hover:bg-muted/60 font-medium';
    })();

    return (
        <button
            id={tabId}
            type="button"
            role="tab"
            aria-selected={isActive}
            aria-controls={panelId}
            tabIndex={isActive ? 0 : -1}
            disabled={disabled}
            onClick={(event) => {
                onClick?.(event);
                if (!disabled) setActiveTab(value);
            }}
            className={cn(
                'vibe-tabs-tab relative inline-flex items-center select-none font-medium !transition-colors duration-150 gap-2 shrink-0 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50',
                hasCustomRadius && 'vibe-rounded-custom',
                layout === 'cols' || variant === 'sidebar' ? 'w-auto md:w-full justify-start text-left whitespace-nowrap' : 'justify-center',
                TAB_SIZES[variant][size],
                isActive ? activeClasses : inactiveClasses,
                className,
            )}
            {...props}
        >
            {icon ? (
                <span className="vibe-tabs-icon inline-flex shrink-0 items-center justify-center [&>svg]:size-4 text-current">
                    {icon}
                </span>
            ) : null}
            <span className="vibe-tabs-label truncate">{children}</span>
            {badge !== undefined && badge !== '' ? (
                <span className="vibe-tabs-badge ms-auto inline-flex items-center shrink-0">
                    <Badge variant={badgeVariant} size="xs" className="rounded-full px-1.5 py-0 text-[10px] font-mono leading-tight">
                        {badge}
                    </Badge>
                </span>
            ) : null}
        </button>
    );
}

export interface TabsPanelsProps extends React.HTMLAttributes<HTMLDivElement> {}

export function TabsPanels({ className, ...props }: TabsPanelsProps) {
    return <div className={cn('vibe-tabs-panels flex-1 min-w-0', className)} {...props} />;
}

export interface TabsPanelProps extends React.HTMLAttributes<HTMLDivElement> {
    value: string;
    lazy?: boolean;
}

export function TabsPanel({ value, lazy = false, className, children, ...props }: TabsPanelProps) {
    const { baseId, activeTab, setActiveTab } = useTabsContext();
    const isActive = activeTab === value;
    const tabId = `${baseId}-tab-${value}`;
    const panelId = `${baseId}-panel-${value}`;
    const panelRef = React.useRef<HTMLDivElement | null>(null);
    const [mountedOnce, setMountedOnce] = React.useState(isActive);

    React.useEffect(() => {
        if (isActive) setMountedOnce(true);
    }, [isActive]);

    React.useEffect(() => {
        const el = panelRef.current;
        if (!el) return;
        const onBeforeMatch = () => setActiveTab(value);
        el.addEventListener('beforematch', onBeforeMatch);
        return () => el.removeEventListener('beforematch', onBeforeMatch);
    }, [setActiveTab, value]);

    return (
        <div
            ref={panelRef}
            id={panelId}
            role="tabpanel"
            aria-labelledby={tabId}
            tabIndex={0}
            hidden={!isActive}
            className={cn('vibe-tabs-panel focus-visible:outline-none', className)}
            {...props}
        >
            {!lazy || mountedOnce ? children : null}
        </div>
    );
}

export const TabsItem = TabsTrigger;
export const Tab = TabsTrigger;
export const TabsContent = TabsPanels;
