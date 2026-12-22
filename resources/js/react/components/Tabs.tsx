import * as React from 'react';
import { cn } from '../lib/cn';
import { canAnimateElement, playManagedMotion } from '../lib/motion';
import { Badge, type BadgeVariant } from './Badge';

export type TabsVariant = 'pill' | 'underline' | 'button' | 'sidebar';
export type TabsLayout = 'rows' | 'cols' | 'columns' | '2-cols' | 'vertical';
export type TabsOrientation = 'horizontal' | 'vertical';
export type TabsMobileMode = 'auto' | 'collapsible' | 'scroll' | 'stack';
export type TabsSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';
export type TabsButtonVariant =
    | 'primary'
    | 'secondary'
    | 'outline'
    | 'ghost'
    | 'surface'
    | 'destructive'
    | 'danger'
    | 'success'
    | 'warning'
    | 'info'
    | 'default';

const TAB_BUTTON_VARIANT_MAP: Record<TabsButtonVariant, string> = {
    primary: 'bg-primary text-primary-foreground shadow-xs hover:bg-primary/90',
    secondary: 'bg-secondary text-secondary-foreground shadow-2xs hover:bg-secondary/80',
    outline: 'border border-input bg-background text-foreground shadow-2xs hover:bg-muted hover:text-foreground',
    ghost: 'text-foreground hover:bg-muted hover:text-foreground active:bg-muted/80',
    surface: 'bg-card border border-border/80 text-card-foreground shadow-2xs hover:bg-muted/60',
    destructive: 'bg-destructive text-destructive-foreground shadow-xs hover:bg-destructive/90 focus-visible:ring-destructive',
    danger: 'bg-destructive text-destructive-foreground shadow-xs hover:bg-destructive/90 focus-visible:ring-destructive',
    success: 'bg-success text-success-foreground shadow-xs hover:bg-success/90 focus-visible:ring-success',
    warning: 'bg-warning text-warning-foreground shadow-xs hover:bg-warning/90 focus-visible:ring-warning',
    info: 'bg-info text-info-foreground shadow-xs hover:bg-info/90 focus-visible:ring-info',
    default: 'border border-border bg-card text-card-foreground shadow-2xs hover:bg-muted hover:text-foreground',
};

function mergeRefs<T>(...refs: Array<React.Ref<T> | undefined>): React.RefCallback<T> {
    return (node) => {
        for (const ref of refs) {
            if (typeof ref === 'function') ref(node);
            else if (ref && typeof ref === 'object') (ref as React.MutableRefObject<T | null>).current = node;
        }
    };
}

interface TabsContextValue {
    baseId: string;
    activeTab: string;
    setActiveTab: (value: string) => void;
    registerTab: (value: string, disabled?: boolean) => void;
    variant: TabsVariant;
    layout: 'rows' | 'cols';
    size: TabsSize;
    fitted: boolean;
    animation: boolean | 'auto';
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
    animation?: boolean | 'auto';
}

export const Tabs = React.forwardRef<HTMLDivElement, TabsProps>(function Tabs(
    {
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
        animation = 'auto',
        className,
        children,
        ...props
    },
    ref,
) {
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
    const enabledTabsRef = React.useRef<string[]>([]);

    const registerTab = React.useCallback(
        (tabValue: string, isDisabled = false) => {
            if (isDisabled) return;
            if (!enabledTabsRef.current.includes(tabValue)) {
                enabledTabsRef.current.push(tabValue);
            }
            if (controlledValue === undefined && !uncontrolled) {
                setUncontrolled((prev) => prev || enabledTabsRef.current[0] || tabValue);
            }
        },
        [controlledValue, uncontrolled],
    );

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

    const isCols =
        variant === 'sidebar' ||
        orientation === 'vertical' ||
        layout === 'cols' ||
        layout === 'columns' ||
        layout === '2-cols' ||
        layout === 'vertical';
    const resolvedLayout: 'rows' | 'cols' = isCols ? 'cols' : 'rows';
    const resolvedMobileMode: Exclude<TabsMobileMode, 'auto'> =
        mobileMode === 'auto' ? (resolvedLayout === 'cols' ? 'collapsible' : 'scroll') : mobileMode;

    return (
        <TabsContext.Provider
            value={{
                baseId,
                activeTab,
                setActiveTab,
                registerTab,
                variant,
                layout: resolvedLayout,
                size,
                fitted,
                animation,
                mobileMode: resolvedMobileMode,
                mobileOpen,
                setMobileOpen,
            }}
        >
            <div
                ref={ref}
                id={baseId}
                className={cn(
                    'vibe-tabs',
                    `vibe-tabs-variant-${variant}`,
                    `vibe-tabs-layout-${resolvedLayout}`,
                    variant === 'sidebar'
                        ? 'flex flex-col md:flex-row w-full items-stretch gap-0'
                        : resolvedLayout === 'cols'
                          ? 'flex flex-col md:flex-row gap-6 w-full items-start'
                          : 'flex flex-col gap-4 w-full',
                    className,
                )}
                {...props}
            >
                {children}
            </div>
        </TabsContext.Provider>
    );
});

Tabs.displayName = 'Tabs';

export interface TabsListProps extends React.HTMLAttributes<HTMLDivElement> {
    fitted?: boolean;
    grow?: boolean;
    footer?: React.ReactNode;
    mobileTitle?: string;
    label?: string;
}

export const TabsList = React.forwardRef<HTMLDivElement, TabsListProps>(function TabsList(
    {
        fitted: listFitted,
        grow = false,
        footer,
        mobileTitle = 'Select tab',
        label,
        'aria-label': ariaLabel,
        'aria-labelledby': ariaLabelledBy,
        className,
        children,
        onKeyDown,
        ...props
    },
    ref,
) {
    const { variant, layout, fitted, activeTab, mobileMode, mobileOpen, setMobileOpen } = useTabsContext();
    const listRef = React.useRef<HTMLDivElement | null>(null);
    const isFitted = listFitted || grow || fitted;

    const hasCustomRadius = typeof className === 'string' && /(?:^|\s)(?:[a-z0-9-]+:)*rounded(?:-[^\s]+)?(?=\s|$)/.test(className);

    const variantListClasses = (() => {
        if (variant === 'sidebar') {
            return mobileMode === 'scroll'
                ? 'flex flex-row md:flex-col overflow-x-auto md:overflow-visible hide-scroll border-b md:border-b-0 md:border-r border-border w-full md:w-60 shrink-0 self-stretch p-2 md:p-3.5 gap-1.5 md:gap-1'
                : 'flex flex-col overflow-visible border-b md:border-b-0 md:border-r border-border w-full md:w-60 shrink-0 self-stretch p-2 md:p-3.5 gap-1.5 md:gap-1';
        }
        if (layout === 'cols') {
            if (variant === 'underline') {
                return mobileMode === 'scroll'
                    ? 'flex flex-row md:flex-col overflow-x-auto md:overflow-visible hide-scroll border-b md:border-b-0 md:border-r border-border w-full md:w-60 shrink-0'
                    : 'flex flex-col overflow-visible border-b md:border-b-0 md:border-r border-border w-full md:w-60 shrink-0';
            }
            if (variant === 'button') {
                return mobileMode === 'scroll'
                    ? 'flex flex-row md:flex-col overflow-x-auto md:overflow-visible hide-scroll gap-2 w-full md:w-60 shrink-0'
                    : 'flex flex-col overflow-visible gap-2 w-full md:w-60 shrink-0';
            }
            return mobileMode === 'scroll'
                ? 'flex flex-row md:flex-col overflow-x-auto md:overflow-visible hide-scroll gap-1 p-1.5 bg-muted rounded-xl border border-border/40 w-full md:w-60 shrink-0'
                : 'flex flex-col overflow-visible gap-1 p-1.5 bg-muted rounded-xl border border-border/40 w-full md:w-60 shrink-0';
        }
        if (variant === 'underline') {
            return mobileMode === 'collapsible'
                ? 'flex flex-col border-b border-border w-full p-1.5 overflow-visible'
                : 'flex items-center gap-6 border-b border-border w-full overflow-x-auto hide-scroll snap-x';
        }
        if (variant === 'button') {
            return mobileMode === 'collapsible'
                ? 'flex flex-col gap-1.5 w-full overflow-visible'
                : 'flex flex-wrap items-center gap-2 w-full';
        }
        return mobileMode === 'collapsible'
            ? 'flex flex-col w-full gap-1 p-1.5 bg-muted rounded-xl border border-border/40 overflow-visible'
            : 'inline-flex items-center gap-1 p-1 bg-muted rounded-xl border border-border/40 max-w-full overflow-x-auto hide-scroll snap-x';
    })();

    const activeTriggerMeta = React.useMemo<{
        label: React.ReactNode;
        icon?: React.ReactNode;
        badge?: string | number;
        badgeVariant?: BadgeVariant;
    }>(() => {
        const items = React.Children.toArray(children);
        for (const child of items) {
            if (
                React.isValidElement<TabsTriggerProps>(child) &&
                child.props.value === activeTab
            ) {
                return {
                    label: child.props.children ?? activeTab,
                    icon: child.props.icon,
                    badge: child.props.badge,
                    badgeVariant: child.props.badgeVariant,
                };
            }
        }
        return { label: activeTab || mobileTitle };
    }, [activeTab, children, mobileTitle]);

    const handleKeyDown = (event: React.KeyboardEvent<HTMLDivElement>) => {
        onKeyDown?.(event);
        if (event.defaultPrevented) return;
        const container = listRef.current;
        if (!container) return;

        const tabs = Array.from(container.querySelectorAll<HTMLElement>('[role="tab"]:not([disabled]):not([aria-disabled="true"])'));
        const currentIdx = tabs.findIndex((t) => t === document.activeElement);
        if (currentIdx === -1 || tabs.length === 0) return;

        const isRtl = layout === 'rows' && typeof getComputedStyle === 'function' && getComputedStyle(container).direction === 'rtl';
        const nextKeys = layout === 'cols' ? ['ArrowDown'] : ['ArrowRight'];
        const prevKeys = layout === 'cols' ? ['ArrowUp'] : ['ArrowLeft'];

        let nextIdx: number | null = null;
        if (nextKeys.includes(event.key)) {
            const delta = isRtl ? -1 : 1;
            nextIdx = (currentIdx + delta + tabs.length) % tabs.length;
        } else if (prevKeys.includes(event.key)) {
            const delta = isRtl ? 1 : -1;
            nextIdx = (currentIdx + delta + tabs.length) % tabs.length;
        } else if (event.key === 'Home') {
            nextIdx = 0;
        } else if (event.key === 'End') {
            nextIdx = tabs.length - 1;
        }

        if (nextIdx !== null) {
            event.preventDefault();
            const targetTab = tabs[nextIdx];
            targetTab.focus();
            targetTab.scrollIntoView?.({ block: 'nearest', inline: 'nearest' });
            if (!targetTab.hasAttribute('href')) {
                targetTab.click();
            }
        }
    };

    const resolvedTablistLabel = ariaLabel ?? label ?? (ariaLabelledBy ? undefined : mobileTitle);

    return (
        <div
            ref={mergeRefs(listRef, ref)}
            onKeyDown={handleKeyDown}
            className={cn(
                'vibe-tabs-list select-none hide-scroll relative',
                hasCustomRadius && 'vibe-rounded-custom',
                variantListClasses,
                (mobileMode === 'collapsible' || mobileMode === 'stack') && 'max-md:flex-col max-md:overflow-visible',
                isFitted && '*:flex-1 w-full',
                className,
            )}
            {...props}
        >
            {mobileMode === 'collapsible' ? (
                <div className={cn('flex md:hidden items-center justify-between w-full', mobileOpen && 'pb-2.5 border-b border-border/50')}>
                    <button
                        type="button"
                        aria-expanded={mobileOpen}
                        onClick={() => setMobileOpen((prev) => !prev)}
                        className="vibe-tabs-mobile-toggle group w-full flex items-center justify-between px-3.5 py-2.5 min-h-10 rounded-xl border border-border/80 bg-card hover:bg-muted/40 text-foreground shadow-2xs hover:border-border transition-all duration-150 active:scale-[0.99] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer"
                    >
                        <div className="flex items-center gap-2.5 min-w-0">
                            {activeTriggerMeta.icon ? (
                                <span className="size-4 shrink-0 inline-flex items-center justify-center text-primary [&>svg]:size-4 [&>svg]:shrink-0" aria-hidden="true">
                                    {activeTriggerMeta.icon}
                                </span>
                            ) : (
                                <span className="size-4 shrink-0 inline-flex items-center justify-center text-muted-foreground" aria-hidden="true">
                                    <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <rect width="7" height="7" x="3" y="3" rx="1.5" />
                                        <rect width="7" height="7" x="14" y="3" rx="1.5" />
                                        <rect width="7" height="7" x="14" y="14" rx="1.5" />
                                        <rect width="7" height="7" x="3" y="14" rx="1.5" />
                                    </svg>
                                </span>
                            )}
                            <span className="truncate font-semibold text-sm text-foreground">{activeTriggerMeta.label}</span>
                            {activeTriggerMeta.badge !== undefined && activeTriggerMeta.badge !== '' ? (
                                <span className="inline-flex shrink-0 [&_.vibe-badge]:h-4 [&_.vibe-badge]:px-1.5 [&_.vibe-badge]:text-[10px]">
                                    <Badge variant={activeTriggerMeta.badgeVariant ?? 'secondary'} size="xs" className="rounded-full font-mono">
                                        {activeTriggerMeta.badge}
                                    </Badge>
                                </span>
                            ) : null}
                        </div>
                        <div className="flex items-center gap-1.5 shrink-0 ml-2">
                            <span className="size-6 rounded-lg bg-muted/60 border border-border/50 flex items-center justify-center group-hover:bg-muted group-hover:border-border transition-all">
                                <svg
                                    className={cn(
                                        'size-3.5 text-muted-foreground group-hover:text-foreground transition-transform duration-200',
                                        mobileOpen && 'rotate-180',
                                    )}
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    strokeWidth="2"
                                    strokeLinecap="round"
                                    strokeLinejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </span>
                        </div>
                    </button>
                </div>
            ) : null}
            <div
                role="tablist"
                aria-label={resolvedTablistLabel}
                aria-labelledby={ariaLabelledBy}
                aria-orientation={layout === 'cols' ? 'vertical' : 'horizontal'}
                className={cn(
                    'contents md:contents',
                    mobileMode === 'collapsible' && !mobileOpen && 'max-md:hidden',
                    mobileMode === 'collapsible' && mobileOpen && 'max-md:flex max-md:flex-col max-md:gap-0.5 max-md:w-full max-md:pt-1',
                    mobileMode === 'stack' && 'max-md:flex max-md:flex-col max-md:gap-1 max-md:w-full',
                )}
            >
                {children}
                {footer && mobileMode !== 'scroll' ? (
                    <div className="mt-2 pt-2 border-t border-border/40 md:hidden">{footer}</div>
                ) : null}
            </div>
            {footer ? <div className="hidden md:block mt-auto p-3 border-t border-border/40">{footer}</div> : null}
        </div>
    );
});

TabsList.displayName = 'TabsList';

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
    right?: React.ReactNode;
    badge?: string | number;
    badgeVariant?: BadgeVariant;
    href?: string;
    target?: string;
    rel?: string;
    activeVariant?: TabsButtonVariant;
    inactiveVariant?: TabsButtonVariant;
    size?: TabsSize;
}

export const TabsTrigger = React.forwardRef<HTMLElement, TabsTriggerProps>(function TabsTrigger(
    {
        value,
        icon,
        right,
        badge,
        badgeVariant = 'secondary',
        href,
        target,
        rel,
        activeVariant,
        inactiveVariant,
        size: sizeOverride,
        disabled,
        className,
        children,
        onClick,
        ...props
    },
    ref,
) {
    const { baseId, activeTab, setActiveTab, registerTab, variant, layout, size: ctxSize, mobileMode } = useTabsContext();
    const resolvedSize = sizeOverride ?? ctxSize;
    const isActive = activeTab === value;
    const tabId = `${baseId}-tab-${value}`;
    const panelId = `${baseId}-panel-${value}`;
    const hasCustomRadius = typeof className === 'string' && /(?:^|\s)(?:[a-z0-9-]+:)*rounded(?:-[^\s]+)?(?=\s|$)/.test(className);

    React.useLayoutEffect(() => {
        registerTab(value, Boolean(disabled));
    }, [disabled, registerTab, value]);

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
            const btnCls = activeVariant ? TAB_BUTTON_VARIANT_MAP[activeVariant] : TAB_BUTTON_VARIANT_MAP.primary;
            return `${btnCls} font-medium shadow-xs forced-colors:outline-2 forced-colors:outline-solid`;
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
            const btnCls = inactiveVariant ? TAB_BUTTON_VARIANT_MAP[inactiveVariant] : TAB_BUTTON_VARIANT_MAP.default;
            return `${btnCls} font-medium shadow-2xs`;
        }
        return 'text-muted-foreground hover:text-foreground hover:bg-muted/60 font-medium';
    })();

    const sharedClassName = cn(
        'vibe-tabs-tab relative inline-flex items-center select-none font-medium !transition-colors duration-150 gap-2 shrink-0 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50',
        disabled && href && 'pointer-events-none opacity-50',
        hasCustomRadius && 'vibe-rounded-custom',
        layout === 'cols' || variant === 'sidebar' ? 'w-auto md:w-full justify-start text-left whitespace-nowrap' : 'justify-center',
        mobileMode === 'scroll'
            ? 'shrink-0 snap-start whitespace-nowrap'
            : mobileMode === 'collapsible' || mobileMode === 'stack'
              ? 'max-md:w-full max-md:justify-start max-md:text-left'
              : '',
        TAB_SIZES[variant][resolvedSize],
        isActive ? activeClasses : inactiveClasses,
        className,
    );

    const innerContent = (
        <>
            {icon ? (
                <span className="vibe-tabs-icon inline-flex shrink-0 items-center justify-center [&>svg]:size-4 text-current" aria-hidden="true">
                    {icon}
                </span>
            ) : null}
            <span className="vibe-tabs-label truncate">{children}</span>
            {right ? (
                <span className="vibe-tabs-right ms-auto inline-flex items-center shrink-0">{right}</span>
            ) : badge !== undefined && badge !== '' ? (
                <span className="vibe-tabs-badge ms-auto inline-flex items-center shrink-0">
                    <Badge variant={badgeVariant} size="xs" className="rounded-full px-1.5 py-0 text-[10px] font-mono leading-tight">
                        {badge}
                    </Badge>
                </span>
            ) : null}
        </>
    );

    if (href) {
        return (
            <a
                ref={ref as React.Ref<HTMLAnchorElement>}
                id={tabId}
                href={href}
                target={target}
                rel={rel}
                role="tab"
                aria-selected={isActive}
                aria-controls={panelId}
                aria-disabled={disabled ? 'true' : undefined}
                tabIndex={isActive ? 0 : -1}
                onClick={(event) => {
                    if (disabled) {
                        event.preventDefault();
                        return;
                    }
                    onClick?.(event as unknown as React.MouseEvent<HTMLButtonElement>);
                    if (!event.defaultPrevented) {
                        setActiveTab(value);
                    }
                }}
                className={sharedClassName}
                {...(props as React.AnchorHTMLAttributes<HTMLAnchorElement>)}
            >
                {innerContent}
            </a>
        );
    }

    return (
        <button
            ref={ref as React.Ref<HTMLButtonElement>}
            id={tabId}
            type="button"
            role="tab"
            aria-selected={isActive}
            aria-controls={panelId}
            tabIndex={isActive ? 0 : -1}
            disabled={disabled}
            onClick={(event) => {
                onClick?.(event);
                if (!disabled) {
                    setActiveTab(value);
                    if (mobileMode === 'scroll') {
                        const reduced = typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches;
                        event.currentTarget.scrollIntoView?.({
                            behavior: reduced ? 'auto' : 'smooth',
                            block: 'nearest',
                            inline: 'nearest',
                        });
                    }
                }
            }}
            className={sharedClassName}
            {...props}
        >
            {innerContent}
        </button>
    );
});

TabsTrigger.displayName = 'TabsTrigger';

export interface TabsPanelsProps extends React.HTMLAttributes<HTMLDivElement> {}

export const TabsPanels = React.forwardRef<HTMLDivElement, TabsPanelsProps>(function TabsPanels({ className, ...props }, ref) {
    return <div ref={ref} className={cn('vibe-tabs-panels flex-1 min-w-0', className)} {...props} />;
});

TabsPanels.displayName = 'TabsPanels';

export interface TabsPanelProps extends React.HTMLAttributes<HTMLDivElement> {
    value: string;
    lazy?: boolean;
}

export const TabsPanel = React.forwardRef<HTMLDivElement, TabsPanelProps>(function TabsPanel(
    { value, lazy = false, className, children, ...props },
    ref,
) {
    const { baseId, activeTab, setActiveTab, layout, variant, animation } = useTabsContext();
    const isActive = activeTab === value;
    const tabId = `${baseId}-tab-${value}`;
    const panelId = `${baseId}-panel-${value}`;
    const panelRef = React.useRef<HTMLDivElement | null>(null);
    const wasActiveRef = React.useRef(isActive);
    const [mountedOnce, setMountedOnce] = React.useState(isActive);

    React.useEffect(() => {
        if (isActive) setMountedOnce(true);
    }, [isActive]);

    React.useLayoutEffect(() => {
        const prev = wasActiveRef.current;
        wasActiveRef.current = isActive;
        if (!prev && isActive && panelRef.current && canAnimateElement(animation)) {
            const ctrl = playManagedMotion(
                panelRef.current,
                { opacity: [0.001, 1], y: [6, 0] },
                { duration: 0.24, ease: 'outExpo' },
            );
            return () => ctrl?.stop?.();
        }
        return undefined;
    }, [isActive, animation]);

    React.useLayoutEffect(() => {
        const el = panelRef.current;
        if (!el) return;
        if (isActive) {
            el.removeAttribute('hidden');
        } else if (lazy && !mountedOnce) {
            el.setAttribute('hidden', '');
        } else {
            el.setAttribute('hidden', 'until-found');
        }
        const onBeforeMatch = () => setActiveTab(value);
        el.addEventListener('beforematch', onBeforeMatch);
        return () => el.removeEventListener('beforematch', onBeforeMatch);
    }, [isActive, lazy, mountedOnce, setActiveTab, value]);

    return (
        <div
            ref={mergeRefs(panelRef, ref)}
            id={panelId}
            role="tabpanel"
            aria-labelledby={tabId}
            tabIndex={isActive ? 0 : undefined}
            className={cn(
                'vibe-tabs-panel w-full focus:outline-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring/50 rounded-md',
                (layout === 'cols' || variant === 'sidebar') && 'flex-1 min-w-0',
                className,
            )}
            {...props}
        >
            {!lazy || mountedOnce ? children : null}
        </div>
    );
});

TabsPanel.displayName = 'TabsPanel';

export const TabsItem = React.forwardRef<HTMLElement, TabsTriggerProps>(function TabsItem({ className, ...props }, ref) {
    return <TabsTrigger ref={ref} className={cn('vibe-tabs-item', className)} {...props} />;
});

TabsItem.displayName = 'TabsItem';

export const Tab = TabsTrigger;

export const TabsContent = React.forwardRef<HTMLDivElement, TabsPanelProps>(function TabsContent({ className, ...props }, ref) {
    return <TabsPanel ref={ref} className={cn('vibe-tabs-content', className)} {...props} />;
});

TabsContent.displayName = 'TabsContent';
