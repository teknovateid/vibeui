import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from './Button';

export type PopoverPosition =
    | 'bottom'
    | 'bottom-start'
    | 'bottom-end'
    | 'top'
    | 'top-start'
    | 'top-end'
    | 'left'
    | 'right';

export type PopoverTriggerMode = 'click' | 'hover';

export interface PopoverProps {
    id?: string;
    title?: React.ReactNode;
    description?: React.ReactNode;
    trigger: React.ReactNode;
    footer?: React.ReactNode;
    position?: PopoverPosition;
    width?: string;
    on?: PopoverTriggerMode;
    hover?: boolean;
    offset?: number;
    arrow?: boolean;
    closeButton?: boolean;
    closeOutside?: boolean;
    closeOnEscape?: boolean;
    bare?: boolean;
    open?: boolean;
    defaultOpen?: boolean;
    onOpenChange?: (open: boolean) => void;
    className?: string;
    panelClassName?: string;
    children?: React.ReactNode;
}

const VIEWPORT_PADDING = 8;
const ARROW_EDGE_PADDING = 14;
const HOVER_OPEN_DELAY = 120;
const HOVER_CLOSE_DELAY = 180;
const SYNTHETIC_CLICK_GUARD = 150;

const OPEN_POPOVER_EVENT = 'vibe:popover:open';
const CLOSE_POPOVER_EVENT = 'vibe:popover:close';
const TOGGLE_POPOVER_EVENT = 'vibe:popover:toggle';

interface ActivePopoverEntry {
    id: string;
    root: HTMLElement | null;
    panel: HTMLElement | null;
    close: () => void;
}

let activePopover: ActivePopoverEntry | null = null;

function clamp(value: number, min: number, max: number): number {
    return Math.max(min, Math.min(value, Math.max(min, max)));
}

function parsePlacement(position: PopoverPosition): { side: 'top' | 'bottom' | 'left' | 'right'; align: 'start' | 'center' | 'end' } {
    if (position === 'top' || position === 'top-start' || position === 'top-end') {
        return { side: 'top', align: position.includes('start') ? 'start' : position.includes('end') ? 'end' : 'center' };
    }
    if (position === 'left') return { side: 'left', align: 'center' };
    if (position === 'right') return { side: 'right', align: 'center' };
    return { side: 'bottom', align: position.includes('start') ? 'start' : position.includes('end') ? 'end' : 'center' };
}

function extractTargetId(detail: unknown): string | undefined {
    if (typeof detail === 'string') return detail;
    if (Array.isArray(detail)) return typeof detail[0] === 'string' ? detail[0] : undefined;
    if (detail && typeof detail === 'object') {
        const obj = detail as Record<string, unknown>;
        if (typeof obj.id === 'string') return obj.id;
        const first = Object.values(obj)[0];
        return typeof first === 'string' ? first : undefined;
    }
    return undefined;
}

export function openPopover(id: string): void {
    if (typeof window === 'undefined') return;
    window.dispatchEvent(new CustomEvent<string>(OPEN_POPOVER_EVENT, { detail: id }));
}

export function closePopover(id = '*'): void {
    if (typeof window === 'undefined') return;
    window.dispatchEvent(new CustomEvent<string>(CLOSE_POPOVER_EVENT, { detail: id }));
}

export function togglePopover(id: string): void {
    if (typeof window === 'undefined') return;
    window.dispatchEvent(new CustomEvent<string>(TOGGLE_POPOVER_EVENT, { detail: id }));
}

export function closeAllPopovers(): void {
    closePopover('*');
}

interface PopoverContextValue {
    close: (restoreFocus?: boolean) => void;
    bodyScrollable: boolean;
}

const PopoverContext = React.createContext<PopoverContextValue | null>(null);

export function usePopoverClose(): () => void {
    const ctx = React.useContext(PopoverContext);
    return React.useCallback(() => ctx?.close(false), [ctx]);
}

function hasPopoverLayoutSlots(children: React.ReactNode, depth = 0): boolean {
    if (depth > 2) return false;
    return React.Children.toArray(children).some((child) => {
        if (!React.isValidElement<{ children?: React.ReactNode }>(child)) return false;
        if (child.type === PopoverHeader || child.type === PopoverContent || child.type === PopoverFooter) {
            return true;
        }
        if ((child.type === React.Fragment || child.type === 'form') && child.props?.children) {
            return hasPopoverLayoutSlots(child.props.children, depth + 1);
        }
        return false;
    });
}

function supportsNativePopover(): boolean {
    return typeof HTMLElement !== 'undefined' && Object.hasOwn(HTMLElement.prototype, 'popover');
}

export const Popover = React.forwardRef<HTMLDivElement, PopoverProps>(function Popover(
    {
        id,
        title,
        description,
        trigger,
        footer,
        position = 'bottom',
        width = 'w-72',
        on = 'click',
        hover = false,
        offset = 8,
        arrow = false,
        closeButton = false,
        closeOutside = true,
        closeOnEscape = true,
        bare = false,
        open: controlledOpen,
        defaultOpen = false,
        onOpenChange,
        className,
        panelClassName,
        children,
    },
    forwardedRef,
) {
    const reactId = React.useId();
    const popoverId = id ?? `vibe-popover-${reactId.replace(/:/g, '')}`;
    const panelId = `${popoverId}-panel`;
    const titleId = `${popoverId}-title`;
    const mode: PopoverTriggerMode = hover || on === 'hover' ? 'hover' : 'click';
    const widthClass = width.startsWith('w-') || width.startsWith('max-w-') ? width : `w-${width}`;
    const hasCompoundSlots = !bare && hasPopoverLayoutSlots(children);
    const hasPropHeader = !bare && (Boolean(title) || Boolean(description) || (closeButton && !hasCompoundSlots));
    const showFloatingClose = !bare && closeButton && hasCompoundSlots && !hasPropHeader;
    const hasFooter = !bare && Boolean(footer);

    const rootRef = React.useRef<HTMLDivElement | null>(null);
    const triggerRef = React.useRef<HTMLDivElement | null>(null);
    const panelRef = React.useRef<HTMLDivElement | null>(null);
    const bodyRef = React.useRef<HTMLDivElement | null>(null);
    const lastTriggerTimeRef = React.useRef(0);
    const hoverOpenTimerRef = React.useRef<ReturnType<typeof setTimeout> | null>(null);
    const hoverCloseTimerRef = React.useRef<ReturnType<typeof setTimeout> | null>(null);
    const usingNativePopoverRef = React.useRef(false);

    const [uncontrolledOpen, setUncontrolledOpen] = React.useState(defaultOpen);
    const [bodyScrollable, setBodyScrollable] = React.useState(false);
    const [resolvedPlacement, setResolvedPlacement] = React.useState<'top' | 'bottom' | 'left' | 'right'>(
        parsePlacement(position).side,
    );

    const isControlled = controlledOpen !== undefined;
    const isOpen = isControlled ? controlledOpen : uncontrolledOpen;
    const isOpenRef = React.useRef(isOpen);
    isOpenRef.current = isOpen;

    const assignRootRef = React.useCallback(
        (node: HTMLDivElement | null) => {
            rootRef.current = node;
            if (typeof forwardedRef === 'function') forwardedRef(node);
            else if (forwardedRef) forwardedRef.current = node;
        },
        [forwardedRef],
    );

    const clearHoverTimers = React.useCallback(() => {
        if (hoverOpenTimerRef.current) {
            clearTimeout(hoverOpenTimerRef.current);
            hoverOpenTimerRef.current = null;
        }
        if (hoverCloseTimerRef.current) {
            clearTimeout(hoverCloseTimerRef.current);
            hoverCloseTimerRef.current = null;
        }
    }, []);

    const setOpenState = React.useCallback(
        (next: boolean, restoreFocus = false) => {
            clearHoverTimers();
            if (!isControlled) setUncontrolledOpen(next);
            onOpenChange?.(next);
            if (!next && restoreFocus) {
                requestAnimationFrame(() => {
                    const host = triggerRef.current;
                    const target = host?.querySelector<HTMLElement>(
                        'button:not([disabled]), a[href], [tabindex]:not([tabindex="-1"])',
                    ) ?? host;
                    target?.focus();
                });
            }
        },
        [clearHoverTimers, isControlled, onOpenChange],
    );

    const close = React.useCallback(
        (restoreFocus = false) => setOpenState(false, restoreFocus),
        [setOpenState],
    );

    const show = React.useCallback(() => {
        lastTriggerTimeRef.current = Date.now();
        if (activePopover && activePopover.id !== popoverId) {
            const insideOther = Boolean(
                (activePopover.root && rootRef.current && activePopover.root.contains(rootRef.current))
                || (activePopover.panel && rootRef.current && activePopover.panel.contains(rootRef.current)),
            );
            if (!insideOther) {
                activePopover.close();
            }
        }
        setOpenState(true);
    }, [popoverId, setOpenState]);

    const toggle = React.useCallback(() => {
        if (isOpenRef.current) close(false);
        else show();
    }, [close, show]);

    const positionPanel = React.useCallback(() => {
        if (typeof window === 'undefined') return;
        const triggerEl = triggerRef.current;
        const panelEl = panelRef.current;
        if (!triggerEl || !panelEl) return;

        const tr = triggerEl.getBoundingClientRect();
        const vw = window.innerWidth || 1024;
        const vh = window.innerHeight || 768;

        panelEl.style.position = 'fixed';
        panelEl.style.inset = 'auto';
        panelEl.style.margin = '0';
        panelEl.style.maxWidth = `calc(100vw - ${VIEWPORT_PADDING * 2}px)`;

        const pr = panelEl.getBoundingClientRect();
        const { side: preferredSide, align } = parsePlacement(position);
        const space = {
            top: tr.top - VIEWPORT_PADDING,
            bottom: vh - tr.bottom - VIEWPORT_PADDING,
            left: tr.left - VIEWPORT_PADDING,
            right: vw - tr.right - VIEWPORT_PADDING,
        };

        let side = preferredSide;
        if (side === 'bottom' && space.bottom < pr.height + offset && space.top > space.bottom) side = 'top';
        else if (side === 'top' && space.top < pr.height + offset && space.bottom > space.top) side = 'bottom';
        else if (side === 'right' && space.right < pr.width + offset && space.left > space.right) side = 'left';
        else if (side === 'left' && space.left < pr.width + offset && space.right > space.left) side = 'right';

        let top = 0;
        let left = 0;
        if (side === 'top' || side === 'bottom') {
            top = clamp(side === 'top' ? tr.top - offset - pr.height : tr.bottom + offset, VIEWPORT_PADDING, vh - pr.height - VIEWPORT_PADDING);
            if (align === 'start') left = tr.left;
            else if (align === 'end') left = tr.right - pr.width;
            else left = tr.left + (tr.width - pr.width) / 2;
            left = clamp(left, VIEWPORT_PADDING, vw - pr.width - VIEWPORT_PADDING);
        } else {
            left = clamp(side === 'left' ? tr.left - offset - pr.width : tr.right + offset, VIEWPORT_PADDING, vw - pr.width - VIEWPORT_PADDING);
            top = clamp(tr.top + (tr.height - pr.height) / 2, VIEWPORT_PADDING, vh - pr.height - VIEWPORT_PADDING);
        }

        panelEl.style.top = `${Math.round(top)}px`;
        panelEl.style.left = `${Math.round(left)}px`;
        panelEl.dataset.placement = side;
        setResolvedPlacement(side);

        const bodyEl = bodyRef.current ?? panelEl.querySelector<HTMLElement>('.vibe-popover-content');
        if (bodyEl) {
            setBodyScrollable(bodyEl.scrollHeight > Math.round(vh * 0.75) + 1);
        }

        if (arrow) {
            const arrowX = clamp(tr.left + tr.width / 2 - left, ARROW_EDGE_PADDING, pr.width - ARROW_EDGE_PADDING);
            const arrowY = clamp(tr.top + tr.height / 2 - top, ARROW_EDGE_PADDING, pr.height - ARROW_EDGE_PADDING);
            panelEl.style.setProperty('--vibe-popover-arrow-x', `${Math.round(arrowX)}px`);
            panelEl.style.setProperty('--vibe-popover-arrow-y', `${Math.round(arrowY)}px`);
        }
    }, [arrow, offset, position]);

    // Sync native Top Layer popover state and active singleton
    React.useLayoutEffect(() => {
        const panelEl = panelRef.current as (HTMLDivElement & { showPopover?: () => void; hidePopover?: () => void }) | null;
        if (!panelEl) return;

        if (isOpen) {
            panelEl.hidden = false;
            if (supportsNativePopover() && typeof panelEl.showPopover === 'function') {
                if (panelEl.getAttribute('popover') !== 'manual') {
                    panelEl.setAttribute('popover', 'manual');
                }
                try {
                    if (!panelEl.matches(':popover-open')) panelEl.showPopover();
                    usingNativePopoverRef.current = true;
                } catch {
                    usingNativePopoverRef.current = false;
                }
            }
            positionPanel();
            if (!panelEl.hasAttribute('aria-labelledby') && !panelEl.hasAttribute('aria-label')) {
                const headerEl = panelEl.querySelector<HTMLElement>('.vibe-popover-header');
                if (headerEl) {
                    if (!headerEl.id) headerEl.id = titleId;
                    panelEl.setAttribute('aria-labelledby', headerEl.id);
                }
            }
            if (!panelEl.hasAttribute('aria-describedby')) {
                const contentEl = panelEl.querySelector<HTMLElement>('.vibe-popover-content[id]');
                if (contentEl) panelEl.setAttribute('aria-describedby', contentEl.id);
            }
            panelEl.setAttribute('data-open', 'true');
            activePopover = {
                id: popoverId,
                root: rootRef.current,
                panel: panelEl,
                close: () => close(false),
            };

            window.addEventListener('resize', positionPanel, { passive: true });
            window.addEventListener('scroll', positionPanel, { capture: true, passive: true });

            return () => {
                window.removeEventListener('resize', positionPanel);
                window.removeEventListener('scroll', positionPanel, { capture: true });
            };
        }

        panelEl.querySelectorAll?.('[popover]:popover-open').forEach((child) => {
            try {
                (child as HTMLElement & { hidePopover?: () => void }).hidePopover?.();
            } catch {
                // Ignore detached children
            }
        });
        panelEl.removeAttribute('data-open');
        if (usingNativePopoverRef.current && typeof panelEl.hidePopover === 'function') {
            try {
                if (panelEl.matches(':popover-open')) panelEl.hidePopover();
            } catch {
                // Ignore detached element
            }
        }
        panelEl.hidden = true;
        if (activePopover?.id === popoverId) activePopover = null;
    }, [close, isOpen, popoverId, positionPanel, titleId]);

    // Outside click & Escape dismissal
    React.useEffect(() => {
        if (!isOpen || typeof document === 'undefined') return;

        const onPointerDown = (event: MouseEvent) => {
            if (!closeOutside) return;
            if (Date.now() - lastTriggerTimeRef.current < SYNTHETIC_CLICK_GUARD) return;
            const target = event.target as HTMLElement | null;
            if (!target) return;
            if (rootRef.current?.contains(target) || panelRef.current?.contains(target)) return;
            if (target.closest?.('.flatpickr-calendar, .vibe-select-dropdown[popover], .vibe-date-time-panel[popover]')) return;
            close(false);
        };

        const onKeyDown = (event: KeyboardEvent) => {
            if (event.key === 'Escape' && closeOnEscape && !event.defaultPrevented) {
                event.preventDefault();
                close(true);
            }
        };

        document.addEventListener('mousedown', onPointerDown);
        window.addEventListener('keydown', onKeyDown);
        return () => {
            document.removeEventListener('mousedown', onPointerDown);
            window.removeEventListener('keydown', onKeyDown);
        };
    }, [close, closeOnEscape, closeOutside, isOpen]);

    // Programmatic window events
    React.useEffect(() => {
        if (typeof window === 'undefined') return;
        const onOpen = (e: Event) => {
            if (extractTargetId((e as CustomEvent).detail) === popoverId) show();
        };
        const onClose = (e: Event) => {
            const target = extractTargetId((e as CustomEvent).detail);
            if (!target || target === '*' || target === popoverId) close(false);
        };
        const onToggle = (e: Event) => {
            if (extractTargetId((e as CustomEvent).detail) === popoverId) toggle();
        };
        window.addEventListener(OPEN_POPOVER_EVENT, onOpen);
        window.addEventListener(CLOSE_POPOVER_EVENT, onClose);
        window.addEventListener(TOGGLE_POPOVER_EVENT, onToggle);
        return () => {
            window.removeEventListener(OPEN_POPOVER_EVENT, onOpen);
            window.removeEventListener(CLOSE_POPOVER_EVENT, onClose);
            window.removeEventListener(TOGGLE_POPOVER_EVENT, onToggle);
        };
    }, [close, popoverId, show, toggle]);

    React.useEffect(() => () => clearHoverTimers(), [clearHoverTimers]);

    const handleMouseEnter = () => {
        if (mode !== 'hover') return;
        if (hoverCloseTimerRef.current) {
            clearTimeout(hoverCloseTimerRef.current);
            hoverCloseTimerRef.current = null;
        }
        if (isOpenRef.current) return;
        hoverOpenTimerRef.current = setTimeout(show, HOVER_OPEN_DELAY);
    };

    const handleMouseLeave = () => {
        if (mode !== 'hover') return;
        if (hoverOpenTimerRef.current) {
            clearTimeout(hoverOpenTimerRef.current);
            hoverOpenTimerRef.current = null;
        }
        hoverCloseTimerRef.current = setTimeout(() => close(false), HOVER_CLOSE_DELAY);
    };

    const handleFocusIn = () => {
        if (mode !== 'hover') return;
        if (hoverCloseTimerRef.current) {
            clearTimeout(hoverCloseTimerRef.current);
            hoverCloseTimerRef.current = null;
        }
        // Never steal focus on hover/focus open (WCAG 3.2.1)
        if (!isOpenRef.current) show();
    };

    const handleFocusOut = (event: React.FocusEvent) => {
        if (mode !== 'hover' || !isOpenRef.current) return;
        const next = event.relatedTarget as Node | null;
        if (next && (rootRef.current?.contains(next) || panelRef.current?.contains(next))) return;
        hoverCloseTimerRef.current = setTimeout(() => close(false), HOVER_CLOSE_DELAY);
    };

    const renderedTrigger = React.isValidElement<Record<string, unknown>>(trigger)
        ? React.cloneElement(trigger, mode === 'click'
            ? {
                  'aria-expanded': isOpen,
                  'aria-controls': panelId,
              }
            : {
                  'aria-describedby': panelId,
              })
        : trigger;

    const contextValue = React.useMemo<PopoverContextValue>(
        () => ({ close, bodyScrollable }),
        [bodyScrollable, close],
    );

    return (
        <PopoverContext.Provider value={contextValue}>
            <div
                ref={assignRootRef}
                id={popoverId}
                className={cn('vibe-popover relative inline-block text-left', className)}
                onMouseEnter={handleMouseEnter}
                onMouseLeave={handleMouseLeave}
                onFocus={handleFocusIn}
                onBlur={handleFocusOut}
            >
                <div
                    ref={triggerRef}
                    className="vibe-popover-trigger inline-block cursor-pointer"
                    onClick={(event) => {
                        if (mode === 'hover') {
                            if ((event.nativeEvent as PointerEvent).pointerType === 'touch') toggle();
                            return;
                        }
                        toggle();
                    }}
                    onKeyDown={(event) => {
                        if (mode === 'click' && event.target === triggerRef.current && (event.key === 'Enter' || event.key === ' ')) {
                            event.preventDefault();
                            toggle();
                        }
                    }}
                    {...(!React.isValidElement(trigger)
                        ? mode === 'click'
                            ? { role: 'button', tabIndex: 0, 'aria-expanded': isOpen, 'aria-controls': panelId }
                            : { tabIndex: 0, 'aria-describedby': panelId }
                        : {})}
                >
                    {renderedTrigger}
                </div>

                <div
                    ref={panelRef}
                    id={panelId}
                    hidden={!isOpen}
                    data-placement={resolvedPlacement}
                    role={mode === 'hover' ? 'tooltip' : undefined}
                    aria-labelledby={title && !bare ? titleId : undefined}
                    onMouseEnter={handleMouseEnter}
                    onMouseLeave={handleMouseLeave}
                    onBlur={handleFocusOut}
                    className={cn('vibe-popover-panel fixed z-50', widthClass, panelClassName)}
                >
                    <div className="vibe-popover-surface relative flex flex-col bg-popover border border-border text-popover-foreground shadow-xl">
                        {showFloatingClose && (
                            <div className="absolute top-2.5 inset-e-2.5 z-20">
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon-sm"
                                    onClick={() => close(false)}
                                    aria-label="Close popover"
                                    className="vibe-popover-close size-6 shrink-0 rounded-md text-muted-foreground hover:bg-muted hover:text-foreground"
                                >
                                    <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <path d="M18 6 6 18" />
                                        <path d="m6 6 12 12" />
                                    </svg>
                                </Button>
                            </div>
                        )}

                        {hasPropHeader && (
                            <PopoverHeader className="flex-row items-start justify-between gap-3">
                                <div className="min-w-0 flex-1 space-y-0.5">
                                    {title && <PopoverTitle id={titleId}>{title}</PopoverTitle>}
                                    {description && <PopoverDescription>{description}</PopoverDescription>}
                                </div>
                                {closeButton && (
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        onClick={() => close(false)}
                                        aria-label="Close popover"
                                        className="vibe-popover-close size-6 shrink-0 rounded-md text-muted-foreground hover:bg-muted hover:text-foreground"
                                    >
                                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                            <path d="M18 6 6 18" />
                                            <path d="m6 6 12 12" />
                                        </svg>
                                    </Button>
                                )}
                            </PopoverHeader>
                        )}

                        {bare || hasCompoundSlots ? (
                            children
                        ) : (
                            <PopoverContent ref={bodyRef}>{children}</PopoverContent>
                        )}

                        {hasFooter && <PopoverFooter>{footer}</PopoverFooter>}

                        {arrow && <span className="vibe-popover-arrow" aria-hidden="true" />}
                    </div>
                </div>
            </div>
        </PopoverContext.Provider>
    );
});
Popover.displayName = 'Popover';

export const PopoverHeader = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    function PopoverHeader({ className, ...props }, ref) {
        return (
            <div
                ref={ref}
                className={cn(
                    'vibe-popover-header relative z-10 flex flex-col gap-0.5 px-4 pt-3.5 pb-2.5 border-b border-border/60 rounded-t-[inherit] shrink-0',
                    className,
                )}
                {...props}
            />
        );
    },
);
PopoverHeader.displayName = 'PopoverHeader';

export const PopoverTitle = React.forwardRef<HTMLHeadingElement, React.HTMLAttributes<HTMLHeadingElement>>(
    function PopoverTitle({ className, ...props }, ref) {
        return (
            <h3
                ref={ref}
                className={cn('text-sm font-semibold leading-snug text-popover-foreground truncate', className)}
                {...props}
            />
        );
    },
);
PopoverTitle.displayName = 'PopoverTitle';

export const PopoverDescription = React.forwardRef<HTMLParagraphElement, React.HTMLAttributes<HTMLParagraphElement>>(
    function PopoverDescription({ className, ...props }, ref) {
        return (
            <p
                ref={ref}
                className={cn('text-xs leading-relaxed text-muted-foreground', className)}
                {...props}
            />
        );
    },
);
PopoverDescription.displayName = 'PopoverDescription';

export const PopoverContent = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    function PopoverContent({ className, ...props }, ref) {
        const ctx = React.useContext(PopoverContext);
        return (
            <div
                ref={ref}
                className={cn(
                    'vibe-popover-content relative z-10 flex-1 min-h-0 max-h-[75dvh] p-4 text-sm text-popover-foreground',
                    ctx?.bodyScrollable ? 'overflow-y-auto scrollbar' : 'overflow-visible',
                    className,
                )}
                {...props}
            />
        );
    },
);
PopoverContent.displayName = 'PopoverContent';

export const PopoverFooter = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    function PopoverFooter({ className, ...props }, ref) {
        return (
            <div
                ref={ref}
                className={cn(
                    'vibe-popover-footer relative z-10 px-4 py-2.5 flex items-center justify-end gap-2 border-t border-border/60 bg-muted/30 rounded-b-[inherit] shrink-0',
                    className,
                )}
                {...props}
            />
        );
    },
);
PopoverFooter.displayName = 'PopoverFooter';

export const PopoverClose = React.forwardRef<HTMLButtonElement, React.ButtonHTMLAttributes<HTMLButtonElement>>(
    function PopoverClose({ children, onClick, className, ...props }, ref) {
        const ctx = React.useContext(PopoverContext);
        return (
            <Button
                ref={ref}
                type="button"
                variant="secondary"
                onClick={(e) => {
                    onClick?.(e);
                    if (!e.defaultPrevented) ctx?.close(false);
                }}
                className={className}
                {...props}
            >
                {children ?? 'Close'}
            </Button>
        );
    },
);
PopoverClose.displayName = 'PopoverClose';
