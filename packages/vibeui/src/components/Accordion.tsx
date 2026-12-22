import * as React from 'react';
import { cn } from '../lib/cn';
import { canAnimateElement, playManagedMotion } from '../lib/motion';
import { Badge, type BadgeVariant } from './Badge';

export type AccordionVariant = 'default' | 'separated' | 'card' | 'flush' | 'filled' | 'muted';
export type AccordionSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';

interface AccordionContextValue {
    variant: AccordionVariant;
    size: AccordionSize;
    chevron: boolean;
    chevronPosition: 'left' | 'right';
    type: 'single' | 'multiple';
    collapsible: boolean;
    disabled: boolean;
    animation: boolean | 'auto';
    openValues: string[];
    toggleValue: (value: string, itemDisabled?: boolean) => void;
    registerDefaultOpen: (value: string) => void;
}

const AccordionContext = React.createContext<AccordionContextValue>({
    variant: 'default',
    size: 'md',
    chevron: true,
    chevronPosition: 'right',
    type: 'single',
    collapsible: true,
    disabled: false,
    animation: 'auto',
    openValues: [],
    toggleValue: () => {},
    registerDefaultOpen: () => {},
});

interface AccordionItemContextValue {
    value: string;
    isOpen: boolean;
    disabled: boolean;
    headingId: string;
    panelId: string;
    toggle: () => void;
}

const AccordionItemContext = React.createContext<AccordionItemContextValue | null>(null);

function useAccordionItemContext(): AccordionItemContextValue {
    const ctx = React.useContext(AccordionItemContext);
    if (!ctx) {
        throw new Error('AccordionHeading and AccordionContent must be rendered inside <AccordionItem>.');
    }
    return ctx;
}

export interface AccordionProps extends React.HTMLAttributes<HTMLDivElement> {
    type?: 'single' | 'multiple';
    collapsible?: boolean;
    disabled?: boolean;
    variant?: AccordionVariant;
    size?: AccordionSize;
    chevron?: boolean;
    chevronPosition?: 'left' | 'right';
    value?: string | string[];
    selected?: string | string[];
    defaultValue?: string | string[];
    onValueChange?: (value: string | string[]) => void;
    animation?: boolean | 'auto';
}

const ACCORDION_CONTAINER: Record<AccordionVariant, string> = {
    default: 'border border-border bg-card shadow-2xs divide-y divide-border overflow-hidden',
    separated: 'vibe-accordion-separated space-y-3',
    card: 'vibe-accordion-separated space-y-3',
    flush: 'vibe-accordion-flush divide-y divide-border border-b border-border',
    filled: 'vibe-accordion-filled divide-y divide-border/60 bg-muted/35 border border-border/70 overflow-hidden',
    muted: 'vibe-accordion-muted divide-y divide-border/60 bg-muted/35 border border-border/70 overflow-hidden',
};

const ACCORDION_SIZES: Record<AccordionSize, { trigger: string; content: string; chevron: string }> = {
    xs: { trigger: 'py-2 px-3 text-xs gap-2', content: 'px-3 pb-2.5 pt-0 text-xs', chevron: 'size-3' },
    sm: { trigger: 'py-2.5 px-3.5 text-xs gap-2.5', content: 'px-3.5 pb-3 pt-0 text-xs', chevron: 'size-3.5' },
    md: { trigger: 'py-3.5 px-4 text-sm gap-3', content: 'px-4 pb-4 pt-0 text-sm', chevron: 'size-4' },
    lg: { trigger: 'py-4 px-5 text-base gap-3.5', content: 'px-5 pb-5 pt-0.5 text-base', chevron: 'size-4.5' },
    xl: { trigger: 'py-4.5 px-5.5 text-base gap-4', content: 'px-5.5 pb-6 pt-1 text-base', chevron: 'size-5' },
};

function normalizeValueList(val: string | string[] | undefined): string[] {
    if (val === undefined) return [];
    return Array.isArray(val) ? val : val !== '' ? [val] : [];
}

function mergeRefs<T>(...refs: Array<React.Ref<T> | undefined>): React.RefCallback<T> {
    return (node) => {
        for (const ref of refs) {
            if (typeof ref === 'function') ref(node);
            else if (ref && typeof ref === 'object') (ref as React.MutableRefObject<T | null>).current = node;
        }
    };
}

export const Accordion = React.forwardRef<HTMLDivElement, AccordionProps>(function Accordion(
    {
        type = 'single',
        collapsible = true,
        disabled = false,
        variant = 'default',
        size = 'md',
        chevron = true,
        chevronPosition = 'right',
        value,
        selected,
        defaultValue,
        onValueChange,
        animation = 'auto',
        className,
        children,
        ...props
    },
    ref,
) {
    const controlledInput = value ?? selected;
    const isControlled = controlledInput !== undefined;
    const hasExplicitDefault = defaultValue !== undefined;
    const [uncontrolledValues, setUncontrolledValues] = React.useState<string[]>(() =>
        normalizeValueList(defaultValue),
    );
    const seededDefaultsRef = React.useRef<Set<string>>(new Set());

    const openValues = isControlled ? normalizeValueList(controlledInput) : uncontrolledValues;

    const commitValues = React.useCallback(
        (nextList: string[]) => {
            if (!isControlled) {
                setUncontrolledValues(nextList);
            }
            if (onValueChange) {
                onValueChange(type === 'multiple' ? nextList : (nextList[0] ?? ''));
            }
        },
        [isControlled, onValueChange, type],
    );

    const toggleValue = React.useCallback(
        (itemValue: string, itemDisabled = false) => {
            if (disabled || itemDisabled) return;
            const currentlyOpen = openValues.includes(itemValue);

            if (type === 'multiple') {
                if (currentlyOpen) {
                    if (!collapsible && openValues.length <= 1) return;
                    commitValues(openValues.filter((v) => v !== itemValue));
                } else {
                    commitValues([...openValues, itemValue]);
                }
                return;
            }

            if (currentlyOpen) {
                if (!collapsible) return;
                commitValues([]);
            } else {
                commitValues([itemValue]);
            }
        },
        [collapsible, commitValues, disabled, openValues, type],
    );

    const registerDefaultOpen = React.useCallback(
        (itemValue: string) => {
            if (isControlled || hasExplicitDefault || seededDefaultsRef.current.has(itemValue)) {
                return;
            }
            seededDefaultsRef.current.add(itemValue);
            setUncontrolledValues((prev) => {
                if (prev.includes(itemValue)) return prev;
                return type === 'multiple' ? [...prev, itemValue] : prev.length === 0 ? [itemValue] : prev;
            });
        },
        [hasExplicitDefault, isControlled, type],
    );

    return (
        <AccordionContext.Provider
            value={{
                variant,
                size,
                chevron,
                chevronPosition,
                type,
                collapsible,
                disabled,
                animation,
                openValues,
                toggleValue,
                registerDefaultOpen,
            }}
        >
            <div
                ref={ref}
                className={cn(
                    'vibe-accordion w-full',
                    ACCORDION_CONTAINER[variant] ?? ACCORDION_CONTAINER.default,
                    className,
                )}
                {...props}
            >
                {children}
            </div>
        </AccordionContext.Provider>
    );
});

Accordion.displayName = 'Accordion';

export interface AccordionHeadingProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    headingLevel?: 'h2' | 'h3' | 'h4' | 'h5' | 'h6' | 'div';
    subtitle?: React.ReactNode;
    icon?: React.ReactNode;
    badge?: React.ReactNode;
    badgeVariant?: BadgeVariant;
    chevron?: boolean;
    chevronPosition?: 'left' | 'right';
}

export const AccordionHeading = React.forwardRef<HTMLButtonElement, AccordionHeadingProps>(function AccordionHeading(
    {
        headingLevel = 'h3',
        subtitle,
        icon,
        badge,
        badgeVariant = 'secondary',
        chevron: chevronOverride,
        chevronPosition: chevronPosOverride,
        className,
        children,
        onClick,
        ...props
    },
    ref,
) {
    const accCtx = React.useContext(AccordionContext);
    const itemCtx = useAccordionItemContext();
    const sc = ACCORDION_SIZES[accCtx.size] ?? ACCORDION_SIZES.md;
    const showChevron = chevronOverride ?? accCtx.chevron;
    const resolvedChevronPos = chevronPosOverride ?? accCtx.chevronPosition;
    const isSeparated = accCtx.variant === 'separated' || accCtx.variant === 'card';
    const isNonCollapsibleOpen =
        !accCtx.collapsible &&
        itemCtx.isOpen &&
        (accCtx.type === 'single' || accCtx.openValues.length <= 1);
    const HeadingTag = headingLevel;

    const chevronSvg = showChevron ? (
        <span
            className={cn(
                'shrink-0 text-muted-foreground transition-transform duration-200 ease-out inline-flex items-center justify-center',
                sc.chevron,
                itemCtx.isOpen && 'rotate-180 text-foreground',
            )}
            aria-hidden="true"
        >
            <svg className="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M19 9l-7 6-7-6" />
            </svg>
        </span>
    ) : null;

    return (
        <HeadingTag className="m-0 p-0 font-normal">
            <button
                ref={ref}
                id={itemCtx.headingId}
                type="button"
                aria-expanded={itemCtx.isOpen}
                aria-disabled={isNonCollapsibleOpen ? 'true' : undefined}
                aria-controls={itemCtx.panelId}
                disabled={itemCtx.disabled}
                onClick={(e) => {
                    onClick?.(e);
                    if (!e.defaultPrevented) {
                        itemCtx.toggle();
                    }
                }}
                className={cn(
                    'vibe-accordion-heading w-full flex items-center justify-between text-left font-medium transition-all duration-200 select-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring/50 focus-visible:ring-offset-1',
                    sc.trigger,
                    resolvedChevronPos === 'left' && 'flex-row-reverse',
                    isSeparated && (itemCtx.isOpen ? 'rounded-t-[inherit]' : 'rounded-[inherit]'),
                    itemCtx.disabled
                        ? 'cursor-not-allowed opacity-50'
                        : isNonCollapsibleOpen
                          ? 'cursor-default text-foreground'
                          : 'cursor-pointer hover:bg-muted/40 text-foreground',
                    className,
                )}
                {...props}
            >
                <div className="flex items-center gap-2.5 min-w-0 flex-1">
                    {icon ? (
                        <div className="shrink-0 text-muted-foreground group-hover/item:text-foreground transition-colors flex items-center justify-center" aria-hidden="true">
                            {icon}
                        </div>
                    ) : null}
                    <div className="min-w-0 flex-1 flex flex-col">
                        <div className="flex items-center gap-2 flex-wrap">
                            <span className="truncate font-semibold text-foreground group-hover/item:text-foreground transition-colors">
                                {children}
                            </span>
                            {badge !== undefined && badge !== null ? (
                                <Badge variant={badgeVariant} size="xs" className="font-medium shrink-0">
                                    {badge}
                                </Badge>
                            ) : null}
                        </div>
                        {subtitle ? (
                            <span className="text-xs text-muted-foreground font-normal mt-0.5 truncate">
                                {subtitle}
                            </span>
                        ) : null}
                    </div>
                </div>
                {chevronSvg}
            </button>
        </HeadingTag>
    );
});

AccordionHeading.displayName = 'AccordionHeading';

export const AccordionTrigger = AccordionHeading;

export interface AccordionContentProps extends React.HTMLAttributes<HTMLDivElement> {
    forceMount?: boolean;
}

export const AccordionContent = React.forwardRef<HTMLDivElement, AccordionContentProps>(function AccordionContent(
    {
        forceMount = false,
        className,
        children,
        ...props
    },
    ref,
) {
    const accCtx = React.useContext(AccordionContext);
    const itemCtx = useAccordionItemContext();
    const sc = ACCORDION_SIZES[accCtx.size] ?? ACCORDION_SIZES.md;
    const regionRef = React.useRef<HTMLDivElement | null>(null);
    const innerRef = React.useRef<HTMLDivElement | null>(null);
    const wasOpenRef = React.useRef(itemCtx.isOpen);
    const animDisabled = accCtx.animation === false;

    React.useLayoutEffect(() => {
        const el = regionRef.current;
        if (!el) return;
        if (!itemCtx.isOpen && !forceMount) {
            el.setAttribute('hidden', 'until-found');
        } else {
            el.removeAttribute('hidden');
        }
        const onBeforeMatch = () => {
            if (!itemCtx.isOpen && !itemCtx.disabled) {
                itemCtx.toggle();
            }
        };
        el.addEventListener('beforematch', onBeforeMatch);
        return () => el.removeEventListener('beforematch', onBeforeMatch);
    }, [itemCtx, forceMount]);

    React.useLayoutEffect(() => {
        const prev = wasOpenRef.current;
        wasOpenRef.current = itemCtx.isOpen;
        if (!prev && itemCtx.isOpen && innerRef.current && canAnimateElement(accCtx.animation)) {
            const ctrl = playManagedMotion(
                innerRef.current,
                { opacity: [0.001, 1], y: [4, 0] },
                { duration: 0.22, ease: 'outExpo' },
            );
            return () => ctrl?.stop?.();
        }
        return undefined;
    }, [itemCtx.isOpen, accCtx.animation]);

    return (
        <div
            ref={mergeRefs(regionRef, ref)}
            id={itemCtx.panelId}
            role="region"
            aria-labelledby={itemCtx.headingId}
            className={cn(
                'vibe-accordion-content grid overflow-hidden',
                animDisabled ? 'transition-none duration-0' : 'transition-[grid-template-rows,opacity] duration-200 ease-out',
                itemCtx.isOpen ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0',
            )}
        >
            <div className="overflow-hidden">
                <div ref={innerRef} className={cn('text-muted-foreground leading-relaxed', sc.content, className)} {...props}>
                    {children}
                </div>
            </div>
        </div>
    );
});

AccordionContent.displayName = 'AccordionContent';

export const AccordionPanel = AccordionContent;

export interface AccordionItemProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    value?: string;
    title?: React.ReactNode;
    subtitle?: React.ReactNode;
    icon?: React.ReactNode;
    badge?: React.ReactNode;
    badgeVariant?: BadgeVariant;
    defaultOpen?: boolean;
    open?: boolean;
    disabled?: boolean;
    headingLevel?: 'h2' | 'h3' | 'h4' | 'h5' | 'h6' | 'div';
    children: React.ReactNode;
}

export const AccordionItem = React.forwardRef<HTMLDivElement, AccordionItemProps>(function AccordionItem(
    {
        value: providedValue,
        title,
        subtitle,
        icon,
        badge,
        badgeVariant = 'secondary',
        defaultOpen = false,
        open = false,
        disabled = false,
        headingLevel = 'h3',
        children,
        className,
        ...props
    },
    ref,
) {
    const reactId = React.useId();
    const itemValue = providedValue ?? `item-${reactId}`;
    const headingId = `vibe-acc-head-${reactId.replace(/:/g, '')}`;
    const panelId = `vibe-acc-panel-${reactId.replace(/:/g, '')}`;

    const accCtx = React.useContext(AccordionContext);
    const isSeparated = accCtx.variant === 'separated' || accCtx.variant === 'card';
    const isOpen = accCtx.openValues.includes(itemValue);
    const effectiveDisabled = accCtx.disabled || disabled;

    React.useLayoutEffect(() => {
        if (defaultOpen || open) {
            accCtx.registerDefaultOpen(itemValue);
        }
        // Only register initial defaultOpen once per value
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, []);

    const toggle = React.useCallback(() => {
        accCtx.toggleValue(itemValue, effectiveDisabled);
    }, [accCtx, effectiveDisabled, itemValue]);

    const hasTitleShorthand = title !== undefined && title !== null;

    return (
        <AccordionItemContext.Provider
            value={{ value: itemValue, isOpen, disabled: effectiveDisabled, headingId, panelId, toggle }}
        >
            <div
                ref={ref}
                data-accordion-item=""
                data-state={isOpen ? 'open' : 'closed'}
                className={cn(
                    'vibe-accordion-item group/item w-full relative transition-colors',
                    isSeparated && 'vibe-accordion-card border border-border bg-card shadow-2xs transition-all duration-200 overflow-hidden',
                    isSeparated && isOpen && 'border-primary/40 ring-1 ring-primary/20 shadow-xs',
                    effectiveDisabled && 'opacity-60 pointer-events-none select-none',
                    className,
                )}
                {...props}
            >
                {hasTitleShorthand ? (
                    <>
                        <AccordionHeading
                            headingLevel={headingLevel}
                            subtitle={subtitle}
                            icon={icon}
                            badge={badge}
                            badgeVariant={badgeVariant}
                        >
                            {title}
                        </AccordionHeading>
                        <AccordionContent>{children}</AccordionContent>
                    </>
                ) : (
                    children
                )}
            </div>
        </AccordionItemContext.Provider>
    );
});

AccordionItem.displayName = 'AccordionItem';
