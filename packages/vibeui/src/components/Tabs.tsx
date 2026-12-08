import * as React from 'react';
import { cn } from '../lib/cn';
import { Badge, type BadgeVariant } from './Badge';

export type TabsVariant = 'pill' | 'underline' | 'button' | 'sidebar';
export type TabsLayout = 'rows' | 'cols';
export type TabsSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';

interface TabsContextValue {
    baseId: string;
    activeTab: string;
    setActiveTab: (value: string) => void;
    variant: TabsVariant;
    layout: TabsLayout;
    size: TabsSize;
    fitted: boolean;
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
    value?: string;
    defaultValue?: string;
    onValueChange?: (value: string) => void;
    variant?: TabsVariant;
    layout?: TabsLayout;
    size?: TabsSize;
    fitted?: boolean;
}

export function Tabs({
    value,
    defaultValue = '',
    onValueChange,
    variant = 'pill',
    layout = 'rows',
    size = 'md',
    fitted = false,
    className,
    children,
    ...props
}: TabsProps) {
    const baseId = React.useId();
    const [uncontrolled, setUncontrolled] = React.useState(defaultValue);
    const activeTab = value !== undefined ? value : uncontrolled;

    const setActiveTab = React.useCallback(
        (next: string) => {
            if (value === undefined) {
                setUncontrolled(next);
            }
            onValueChange?.(next);
        },
        [value, onValueChange],
    );

    const resolvedLayout: TabsLayout = variant === 'sidebar' ? 'cols' : layout;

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
            }}
        >
            <div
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

export interface TabsListProps extends React.HTMLAttributes<HTMLDivElement> {}

export function TabsList({ className, children, ...props }: TabsListProps) {
    const { variant, layout, fitted } = useTabsContext();
    const listRef = React.useRef<HTMLDivElement | null>(null);

    const hasCustomRadius = typeof className === 'string' && /(?:^|\s)(?:[a-z0-9-]+:)*rounded(?:-[^\s]+)?(?=\s|$)/.test(className);

    const variantListClasses = (() => {
        if (variant === 'sidebar') {
            return 'flex flex-row md:flex-col overflow-x-auto md:overflow-visible hide-scroll border-b md:border-b-0 md:border-r border-border w-full md:w-60 shrink-0 self-stretch p-2 md:p-3.5 gap-1.5 md:gap-1';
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
            role="tablist"
            aria-orientation={layout === 'cols' ? 'vertical' : 'horizontal'}
            onKeyDown={handleKeyDown}
            className={cn(
                'vibe-tabs-list select-none hide-scroll relative',
                hasCustomRadius && 'vibe-rounded-custom',
                variantListClasses,
                fitted && '*:flex-1 w-full',
                className,
            )}
            {...props}
        >
            {children}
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
}

export function TabsPanel({ value, className, children, ...props }: TabsPanelProps) {
    const { baseId, activeTab } = useTabsContext();
    const isActive = activeTab === value;
    const tabId = `${baseId}-tab-${value}`;
    const panelId = `${baseId}-panel-${value}`;

    return (
        <div
            id={panelId}
            role="tabpanel"
            aria-labelledby={tabId}
            tabIndex={0}
            hidden={!isActive}
            className={cn('vibe-tabs-panel focus-visible:outline-none', className)}
            {...props}
        >
            {children}
        </div>
    );
}
