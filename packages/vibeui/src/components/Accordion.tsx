import * as React from 'react';
import { cn } from '../lib/cn';

export type AccordionVariant = 'default' | 'separated' | 'card' | 'flush' | 'filled' | 'muted';
export type AccordionSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';

interface AccordionContextValue {
    groupName?: string;
    variant: AccordionVariant;
    size: AccordionSize;
    chevron: boolean;
    chevronPosition: 'left' | 'right';
    type: 'single' | 'multiple';
    collapsible: boolean;
}

const AccordionContext = React.createContext<AccordionContextValue>({
    variant: 'default',
    size: 'md',
    chevron: true,
    chevronPosition: 'right',
    type: 'single',
    collapsible: true,
});

export interface AccordionProps extends React.HTMLAttributes<HTMLElement> {
    type?: 'single' | 'multiple';
    collapsible?: boolean;
    variant?: AccordionVariant;
    size?: AccordionSize;
    chevron?: boolean;
    chevronPosition?: 'left' | 'right';
}

const ACCORDION_CONTAINER: Record<AccordionVariant, string> = {
    default: 'border border-border bg-card divide-y divide-border overflow-hidden',
    separated: 'space-y-2.5',
    card: 'space-y-2.5',
    flush: 'divide-y divide-border',
    filled: 'bg-muted/40 rounded-xl divide-y divide-border/70 overflow-hidden',
    muted: 'bg-muted/60 rounded-xl border border-border/60 divide-y divide-border/70 overflow-hidden',
};

const ACCORDION_ITEM_CLASSES: Record<AccordionVariant, string> = {
    default: '',
    separated: 'vibe-accordion-card border border-border bg-card shadow-2xs overflow-hidden',
    card: 'vibe-accordion-card border border-border bg-card shadow-xs overflow-hidden',
    flush: '',
    filled: '',
    muted: '',
};

const ACCORDION_SIZES: Record<AccordionSize, { trigger: string; content: string }> = {
    xs: { trigger: 'px-3 py-2 text-xs', content: 'px-3 pb-2.5 text-xs' },
    sm: { trigger: 'px-3.5 py-2.5 text-xs', content: 'px-3.5 pb-3 text-xs' },
    md: { trigger: 'px-4 py-3 text-sm', content: 'px-4 pb-3.5 text-sm' },
    lg: { trigger: 'px-5 py-3.5 text-base', content: 'px-5 pb-4 text-sm' },
    xl: { trigger: 'px-6 py-4 text-base', content: 'px-6 pb-5 text-base' },
};

export function Accordion({
    type = 'single',
    collapsible = true,
    variant = 'default',
    size = 'md',
    chevron = true,
    chevronPosition = 'right',
    className,
    children,
    ...props
}: AccordionProps) {
    const reactId = React.useId();
    const groupName = type === 'single' ? `vibe-acc-${reactId}` : undefined;
    const sectionRef = React.useRef<HTMLDivElement | null>(null);

    React.useEffect(() => {
        const el = sectionRef.current;
        if (!el || type !== 'single' || !groupName) return;
        if (typeof HTMLDetailsElement !== 'undefined' && Object.hasOwn(HTMLDetailsElement.prototype, 'name')) {
            return;
        }
        const onToggle = (event: Event) => {
            const target = event.target;
            if (!(target instanceof HTMLDetailsElement) || !target.open) return;
            el.querySelectorAll<HTMLDetailsElement>(`details[name="${CSS.escape(groupName)}"]`).forEach((other) => {
                if (other !== target) other.open = false;
            });
        };
        el.addEventListener('toggle', onToggle, { capture: true });
        return () => el.removeEventListener('toggle', onToggle, { capture: true });
    }, [groupName, type]);

    return (
        <AccordionContext.Provider
            value={{ groupName, variant, size, chevron, chevronPosition, type, collapsible }}
        >
            <div
                ref={sectionRef}
                className={cn(
                    'vibe-accordion w-full',
                    variant === 'flush' && 'vibe-accordion-flush',
                    variant === 'separated' && 'vibe-accordion-separated',
                    variant === 'card' && 'vibe-accordion-card',
                    ACCORDION_CONTAINER[variant] ?? ACCORDION_CONTAINER.default,
                    className,
                )}
                {...props}
            >
                {children}
            </div>
        </AccordionContext.Provider>
    );
}

export interface AccordionItemProps {
    title: React.ReactNode;
    defaultOpen?: boolean;
    disabled?: boolean;
    children: React.ReactNode;
    className?: string;
}

export function AccordionItem({
    title,
    defaultOpen = false,
    disabled = false,
    children,
    className,
}: AccordionItemProps) {
    const { groupName, variant, size, chevron, chevronPosition, collapsible } = React.useContext(AccordionContext);
    const sc = ACCORDION_SIZES[size] ?? ACCORDION_SIZES.md;
    const [isOpen, setIsOpen] = React.useState(defaultOpen);

    return (
        <details
            name={groupName}
            open={defaultOpen}
            onToggle={(e) => setIsOpen(e.currentTarget.open)}
            className={cn(
                'group/acc open:bg-transparent',
                ACCORDION_ITEM_CLASSES[variant],
                disabled && 'opacity-50 pointer-events-none',
                className,
            )}
        >
            <summary
                aria-disabled={disabled || (!collapsible && isOpen) || undefined}
                onClick={(e) => {
                    if (disabled || (!collapsible && e.currentTarget.parentElement?.hasAttribute('open'))) {
                        e.preventDefault();
                    }
                }}
                className={cn(
                    'flex w-full list-none items-center justify-between gap-3 font-medium text-foreground select-none cursor-pointer hover:bg-muted/40 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring [&::-webkit-details-marker]:hidden',
                    sc.trigger,
                )}
            >
                {chevron && chevronPosition === 'left' ? (
                    <svg
                        className="size-4 shrink-0 text-muted-foreground transition-transform duration-200 group-open/acc:rotate-180"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth="2"
                        aria-hidden="true"
                    >
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                ) : null}
                <span className="flex-1 text-left">{title}</span>
                {chevron && chevronPosition === 'right' ? (
                    <svg
                        className="size-4 shrink-0 text-muted-foreground transition-transform duration-200 group-open/acc:rotate-180"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth="2"
                        aria-hidden="true"
                    >
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                ) : null}
            </summary>
            <div className={cn('text-muted-foreground leading-relaxed', sc.content)}>{children}</div>
        </details>
    );
}
