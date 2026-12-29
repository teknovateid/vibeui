import * as React from 'react';
import { cn } from '../lib/cn';
import {
    canAnimateElement,
    hasWaapiSupport,
    playManagedMotion,
    presetManagedMotion,
    VibeMotion,
} from '../lib/motion';
import { Button } from './Button';
import { useDialogController } from '../hooks/useDialogController';
import { useResizableSize, type ResizableEdge } from '../hooks/useResizableSize';

export type SheetPosition = 'right' | 'left' | 'top' | 'bottom';
export type SheetSize = 'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full' | number;
export type SheetVariant = 'default' | 'card' | 'muted' | 'sidebar';
export type SheetLayout = 'fixed' | 'absolute' | 'relative' | 'sticky';
export type SheetBehavior = 'collapsible' | 'static' | 'minify';
export type SheetAnimation =
    | 'slide'
    | 'fade-up'
    | 'pop'
    | 'bounce'
    | 'shake'
    | 'pulse'
    | 'wobble'
    | 'auto'
    | 'none'
    | 'false'
    | boolean;

export type SheetGroupCloseMode = 'one' | 'all';
export type SheetGroupUnderlayClick = 'dismiss' | 'focus';

const OPEN_SHEET_EVENT = 'vibe:sheet:open';
const CLOSE_SHEET_EVENT = 'vibe:sheet:close';
const TOGGLE_SHEET_EVENT = 'vibe:sheet:toggle';
const CLOSE_SHEET_GROUP_EVENT = 'close-sheet-group';
const SHEET_GROUP_CHANGE_EVENT = 'sheet-group-change';

interface SheetGroupConfig {
    id: string;
    closeMode: SheetGroupCloseMode;
    escapeMode: SheetGroupCloseMode;
    stackedEffect: boolean;
    singleBackdrop: boolean;
    underlayClick: SheetGroupUnderlayClick;
    offset: number;
    maxVisibleDepth: number;
    baseZIndex: number;
    zStep: number;
}

interface SheetGroupEntry {
    id: string;
    isOpen: () => boolean;
    isDismissible: () => boolean;
    close: () => void;
    triggerPop: () => void;
    getElement: () => HTMLElement | null;
    reopenOnTop?: () => void;
}

interface SheetGroupRecord {
    id: string;
    config: SheetGroupConfig;
    entries: Map<string, SheetGroupEntry>;
    stack: string[];
    _lastSig: string;
    _dismissClickLock: boolean;
    _dismissEscapeLock: boolean;
}

const DEFAULT_SHEET_GROUP_CONFIG: Omit<SheetGroupConfig, 'id'> = {
    closeMode: 'one',
    escapeMode: 'one',
    stackedEffect: true,
    singleBackdrop: true,
    underlayClick: 'dismiss',
    offset: 16,
    maxVisibleDepth: 3,
    baseZIndex: 60,
    zStep: 10,
};

const reactSheetGroups = new Map<string, SheetGroupRecord>();
const SheetGroupContext = React.createContext<SheetGroupConfig | null>(null);

function lockReactGroupDismiss(group: SheetGroupRecord | null | undefined, channel: 'click' | 'escape'): void {
    if (!group) return;
    const key = channel === 'escape' ? '_dismissEscapeLock' : '_dismissClickLock';
    group[key] = true;
    window.setTimeout(() => {
        group[key] = false;
    }, 0);
}

function isReactGroupDismissLocked(group: SheetGroupRecord | null | undefined, channel: 'click' | 'escape'): boolean {
    if (!group) return false;
    return Boolean(channel === 'escape' ? group._dismissEscapeLock : group._dismissClickLock);
}

function ensureReactSheetGroup(groupId: string, configPatch?: Partial<SheetGroupConfig>): SheetGroupRecord {
    let group = reactSheetGroups.get(groupId);
    if (!group) {
        group = {
            id: groupId,
            config: { id: groupId, ...DEFAULT_SHEET_GROUP_CONFIG },
            entries: new Map(),
            stack: [],
            _lastSig: '',
            _dismissClickLock: false,
            _dismissEscapeLock: false,
        };
        reactSheetGroups.set(groupId, group);
    }
    if (configPatch) {
        const nextCloseMode: SheetGroupCloseMode = configPatch.closeMode === 'all' ? 'all' : 'one';
        const nextEscapeMode: SheetGroupCloseMode =
            configPatch.escapeMode === 'all' || configPatch.escapeMode === 'one'
                ? configPatch.escapeMode
                : nextCloseMode;
        group.config = {
            ...group.config,
            ...configPatch,
            id: groupId,
            closeMode: nextCloseMode,
            escapeMode: nextEscapeMode,
            maxVisibleDepth: Math.max(1, Number(configPatch.maxVisibleDepth ?? group.config.maxVisibleDepth) || 3),
            baseZIndex: Number(configPatch.baseZIndex ?? group.config.baseZIndex) || 60,
            zStep: Math.max(1, Number(configPatch.zStep ?? group.config.zStep) || 10),
            offset: Number.isFinite(Number(configPatch.offset)) ? Number(configPatch.offset) : group.config.offset,
            underlayClick: configPatch.underlayClick === 'focus' ? 'focus' : 'dismiss',
        };
        syncReactGroupVisuals(group);
    }
    return group;
}

function resetReactSheetGroupStyles(el: HTMLElement | null): void {
    if (!el) return;
    el.classList.remove('vibe-sheet-underlay', 'vibe-sheet-backdrop-ghost', 'vibe-sheet-backdrop-passthrough');
    el.style.zIndex = '';
    el.style.removeProperty('--vibe-sheet-depth');
    el.style.removeProperty('--vibe-sheet-offset');
}

function syncReactGroupVisuals(group: SheetGroupRecord): void {
    group.stack = group.stack.filter((id) => {
        const entry = group.entries.get(id);
        return Boolean(entry && entry.isOpen());
    });

    const activeIds = new Set(group.stack);
    for (const [id, entry] of group.entries.entries()) {
        if (!activeIds.has(id)) {
            resetReactSheetGroupStyles(entry.getElement());
        }
    }

    const total = group.stack.length;
    group.stack.forEach((id, index) => {
        const entry = group.entries.get(id);
        const el = entry?.getElement() ?? null;
        if (!el) return;
        const depth = total - 1 - index;
        const clampedDepth = Math.min(depth, Math.max(1, group.config.maxVisibleDepth));
        const z = group.config.baseZIndex + index * group.config.zStep;
        el.style.zIndex = String(z);

        const isGhost = Boolean(group.config.singleBackdrop && index > 0);
        el.classList.toggle('vibe-sheet-backdrop-ghost', isGhost);

        const isUnderlay = Boolean(group.config.stackedEffect && depth > 0);
        el.classList.toggle('vibe-sheet-underlay', isUnderlay);
        if (isUnderlay) {
            el.style.setProperty('--vibe-sheet-depth', String(clampedDepth));
            el.style.setProperty('--vibe-sheet-offset', `${group.config.offset}px`);
        } else {
            el.style.removeProperty('--vibe-sheet-depth');
            el.style.removeProperty('--vibe-sheet-offset');
        }
    });

    const sig = group.stack.join('|');
    if (sig !== group._lastSig) {
        group._lastSig = sig;
        if (typeof window !== 'undefined') {
            window.dispatchEvent(
                new CustomEvent(SHEET_GROUP_CHANGE_EVENT, {
                    detail: {
                        id: group.id,
                        stack: [...group.stack],
                        count: total,
                        topId: total > 0 ? group.stack[total - 1] : null,
                    },
                }),
            );
        }
    }
}

function promoteReactSheetInGroup(groupId: string, sheetId: string, reorderTopLayer = false): void {
    const group = ensureReactSheetGroup(groupId);
    if (!group.entries.has(sheetId)) return;
    group.stack = group.stack.filter((id) => id !== sheetId);
    group.stack.push(sheetId);
    if (reorderTopLayer) {
        group.entries.get(sheetId)?.reopenOnTop?.();
    }
    syncReactGroupVisuals(group);
}

function removeReactSheetFromGroup(groupId: string, sheetId: string): void {
    const group = reactSheetGroups.get(groupId);
    if (!group) return;
    group.stack = group.stack.filter((id) => id !== sheetId);
    resetReactSheetGroupStyles(group.entries.get(sheetId)?.getElement() ?? null);
    syncReactGroupVisuals(group);
}

function isTopInReactGroup(groupId: string | null, sheetId: string): boolean {
    if (!groupId) return true;
    const group = reactSheetGroups.get(groupId);
    if (!group || group.stack.length === 0) return true;
    return group.stack[group.stack.length - 1] === sheetId;
}

function findUnderlayEntryByPoint(
    group: SheetGroupRecord,
    excludeId: string,
    point?: { clientX: number; clientY: number },
): SheetGroupEntry | null {
    if (!point) return null;
    for (let i = group.stack.length - 1; i >= 0; i--) {
        const id = group.stack[i];
        if (id === excludeId) continue;
        const entry = group.entries.get(id);
        const el = entry?.getElement();
        if (!el) continue;
        const rect = el.getBoundingClientRect();
        if (
            rect.width > 0 &&
            rect.height > 0 &&
            point.clientX >= rect.left &&
            point.clientX <= rect.right &&
            point.clientY >= rect.top &&
            point.clientY <= rect.bottom
        ) {
            return entry ?? null;
        }
    }
    return null;
}

export function closeSheetGroup(groupId: string): void {
    const group = reactSheetGroups.get(groupId);
    if (!group) return;
    const order = [...group.stack].reverse();
    for (const id of order) {
        const entry = group.entries.get(id);
        if (!entry || !entry.isOpen()) continue;
        if (!entry.isDismissible()) {
            entry.triggerPop();
            break;
        }
        entry.close();
    }
}

export function closeTopSheet(groupId: string): void {
    const group = reactSheetGroups.get(groupId);
    if (!group || group.stack.length === 0) return;
    const topId = group.stack[group.stack.length - 1];
    group.entries.get(topId)?.close();
}

export function getSheetGroupStack(groupId: string): string[] {
    const group = reactSheetGroups.get(groupId);
    return group ? [...group.stack] : [];
}

export function getSheetGroupCount(groupId: string): number {
    return reactSheetGroups.get(groupId)?.stack.length ?? 0;
}

export function getSheetGroupTop(groupId: string): string | null {
    const group = reactSheetGroups.get(groupId);
    if (!group || group.stack.length === 0) return null;
    return group.stack[group.stack.length - 1];
}

export interface SheetGroupProps {
    id?: string;
    closeMode?: SheetGroupCloseMode;
    escapeMode?: SheetGroupCloseMode;
    stackedEffect?: boolean;
    singleBackdrop?: boolean;
    underlayClick?: SheetGroupUnderlayClick;
    offset?: number;
    maxVisibleDepth?: number;
    baseZIndex?: number;
    zStep?: number;
    children?: React.ReactNode;
}

/** Coordinates stacked `<Sheet>` overlays with dynamic z-index/top-layer order, single backdrop, depth offset, and `one`/`all` dismissal. */
export function SheetGroup({
    id,
    closeMode = 'one',
    escapeMode,
    stackedEffect = true,
    singleBackdrop = true,
    underlayClick = 'dismiss',
    offset = 16,
    maxVisibleDepth = 3,
    baseZIndex = 60,
    zStep = 10,
    children,
}: SheetGroupProps) {
    const reactId = React.useId();
    const groupId = id ?? `vibe-sheet-group-${reactId}`;
    const resolvedEscapeMode: SheetGroupCloseMode = escapeMode ?? closeMode;

    const config = React.useMemo<SheetGroupConfig>(
        () => ({
            id: groupId,
            closeMode,
            escapeMode: resolvedEscapeMode,
            stackedEffect,
            singleBackdrop,
            underlayClick,
            offset,
            maxVisibleDepth,
            baseZIndex,
            zStep,
        }),
        [baseZIndex, closeMode, groupId, maxVisibleDepth, offset, resolvedEscapeMode, singleBackdrop, stackedEffect, underlayClick, zStep],
    );

    React.useLayoutEffect(() => {
        ensureReactSheetGroup(groupId, config);
    }, [config, groupId]);

    React.useEffect(() => {
        if (typeof window === 'undefined') return;
        const onCloseGroup = (e: Event) => {
            if (extractSheetEventTarget((e as CustomEvent).detail) === groupId) {
                closeSheetGroup(groupId);
            }
        };
        window.addEventListener(CLOSE_SHEET_GROUP_EVENT, onCloseGroup);
        return () => {
            window.removeEventListener(CLOSE_SHEET_GROUP_EVENT, onCloseGroup);
            const group = reactSheetGroups.get(groupId);
            if (group && group.entries.size === 0) {
                reactSheetGroups.delete(groupId);
            }
        };
    }, [groupId]);

    return <SheetGroupContext.Provider value={config}>{children}</SheetGroupContext.Provider>;
}
SheetGroup.displayName = 'SheetGroup';

function extractSheetEventTarget(detail: unknown): string | undefined {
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

function normalizeSheetAnimation(
    animation: SheetAnimation,
): 'slide' | 'fade-up' | 'pop' | 'bounce' | 'shake' | 'pulse' | 'wobble' | false {
    if (!animation || animation === 'false' || animation === 'none') return false;
    if (animation === true || animation === 'auto') return 'slide';
    return animation;
}

export function openSheet(id: string): void {
    if (typeof window === 'undefined') return;
    window.dispatchEvent(new CustomEvent<string>(OPEN_SHEET_EVENT, { detail: id }));
}

export function closeSheet(id = '*'): void {
    if (typeof window === 'undefined') return;
    window.dispatchEvent(new CustomEvent<string>(CLOSE_SHEET_EVENT, { detail: id }));
}

export function toggleSheet(id: string): void {
    if (typeof window === 'undefined') return;
    window.dispatchEvent(new CustomEvent<string>(TOGGLE_SHEET_EVENT, { detail: id }));
}

export function closeAllSheets(): void {
    closeSheet('*');
}

interface SheetContextValue {
    requestClose: () => void;
    minified: boolean;
    resizable: boolean;
    isResizing: boolean;
    position: SheetPosition;
    valueNow: number;
    valueMin: number;
    valueMax: number;
    onStartResize?: (event: React.MouseEvent | React.TouchEvent) => void;
    onStepResize?: (event: React.KeyboardEvent) => void;
}

const SheetContext = React.createContext<SheetContextValue | null>(null);

export interface SheetProps extends Omit<React.DialogHTMLAttributes<HTMLDialogElement>, 'title'> {
    group?: string;
    open?: boolean;
    defaultOpen?: boolean;
    onOpenChange?: (open: boolean) => void;
    position?: SheetPosition;
    size?: SheetSize;
    variant?: SheetVariant;
    layout?: SheetLayout;
    behavior?: SheetBehavior;
    animation?: SheetAnimation;
    resizable?: boolean;
    resizeHandle?: 'auto' | 'edge' | 'both' | 'none' | false | React.ReactNode;
    showToggle?: boolean;
    persist?: boolean;
    backdrop?: boolean;
    backdropClassName?: string;
    minSize?: number;
    maxSize?: number;
    minifiedSize?: number;
    minified?: boolean;
    onMinifiedChange?: (minified: boolean) => void;
    dismissible?: boolean;
    closeOnOutsideClick?: boolean;
    showClose?: boolean;
    dismissibleButton?: boolean;
    title?: React.ReactNode;
    description?: React.ReactNode;
    footer?: React.ReactNode;
}

export interface SheetResizeHandleProps {
    edge: ResizableEdge;
    isResizing: boolean;
    valueNow: number;
    valueMin: number;
    valueMax: number;
    onStartResize: (event: React.MouseEvent | React.TouchEvent) => void;
    onStepResize?: (event: React.KeyboardEvent) => void;
    label?: string;
    children?: React.ReactNode;
    className?: string;
}

/** Shared resizer strip matching Blade `sheet-body.blade.php` edge handle & active hairline. */
export const SheetResizeHandle = React.forwardRef<HTMLDivElement, SheetResizeHandleProps>(
    function SheetResizeHandle(
        {
            edge,
            isResizing,
            valueNow,
            valueMin,
            valueMax,
            onStartResize,
            onStepResize,
            label = 'Resize panel',
            children,
            className,
        },
        ref,
    ) {
        const isHorizontal = edge === 'left' || edge === 'right';
        const hasCustomIndicator = children !== undefined && children !== null;
        const hitClass = hasCustomIndicator
            ? edge === 'left'
                ? 'top-1/2 -translate-y-1/2 right-0 translate-x-1/2 cursor-col-resize'
                : edge === 'right'
                  ? 'top-1/2 -translate-y-1/2 left-0 -translate-x-1/2 cursor-col-resize'
                  : edge === 'top'
                    ? 'left-1/2 -translate-x-1/2 bottom-0 translate-y-1/2 cursor-row-resize'
                    : 'left-1/2 -translate-x-1/2 top-0 -translate-y-1/2 cursor-row-resize'
            : edge === 'left'
              ? 'inset-y-0 -right-2.5 w-5 cursor-col-resize'
              : edge === 'right'
                ? 'inset-y-0 -left-2.5 w-5 cursor-col-resize'
                : edge === 'top'
                  ? 'inset-x-0 -bottom-2.5 h-5 cursor-row-resize'
                  : 'inset-x-0 -top-2.5 h-5 cursor-row-resize';

        return (
            <div
                ref={ref}
                role="separator"
                tabIndex={0}
                aria-label={label}
                aria-orientation={isHorizontal ? 'vertical' : 'horizontal'}
                aria-valuenow={Math.round(valueNow)}
                aria-valuemin={Math.round(valueMin)}
                aria-valuemax={Math.round(valueMax)}
                onMouseDown={onStartResize}
                onTouchStart={onStartResize}
                onKeyDown={onStepResize}
                className={cn(
                    'vibe-sheet-resize-handle absolute z-30 items-center justify-center group/resizer touch-none select-none [-webkit-user-select:none] focus-visible:outline-none',
                    hasCustomIndicator
                        ? (isHorizontal ? 'hidden md:inline-flex' : 'inline-flex')
                        : (isHorizontal ? 'hidden md:flex' : 'flex'),
                    hitClass,
                    className,
                )}
            >
                {children ?? (
                    <div
                        className={cn(
                            'rounded-full transition-opacity duration-150',
                            isHorizontal ? 'h-full w-0.5' : 'w-full h-0.5',
                            isResizing
                                ? 'opacity-100 bg-primary'
                                : 'opacity-0 group-hover/resizer:opacity-100 group-focus-visible/resizer:opacity-100 bg-muted-foreground/60',
                        )}
                    />
                )}
            </div>
        );
    },
);
SheetResizeHandle.displayName = 'SheetResizeHandle';

const SHEET_POSITION_CLASSES: Record<SheetPosition, string> = {
    right: 'inset-y-0 right-0 left-auto h-dvh max-h-dvh border-l',
    left: 'inset-y-0 left-0 right-auto h-dvh max-h-dvh border-r',
    top: 'inset-x-0 top-0 bottom-auto w-full max-w-full border-b',
    bottom: 'inset-x-0 bottom-0 top-auto w-full max-w-full border-t',
};

const SHEET_VARIANT_CLASSES: Record<SheetVariant, string> = {
    default: 'bg-card text-card-foreground border-border',
    card: 'bg-card text-card-foreground border-border',
    muted: 'bg-muted text-muted-foreground border-border',
    sidebar: 'vibe-sheet-variant-sidebar bg-sidebar text-sidebar-foreground border-sidebar-border',
};

const NUMERIC_PRESET_MAP: Record<'sm' | 'md' | 'lg' | 'xl' | '2xl', number> = {
    sm: 300,
    md: 380,
    lg: 500,
    xl: 640,
    '2xl': 768,
};

const HORIZONTAL_SIZES: Record<'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full', string> = {
    sm: 'w-full max-w-[300px]',
    md: 'w-full max-w-[380px]',
    lg: 'w-full max-w-[500px]',
    xl: 'w-full max-w-[640px]',
    '2xl': 'w-full max-w-[768px]',
    full: 'w-full max-w-full',
};

const VERTICAL_SIZES: Record<'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full', string> = {
    sm: 'max-h-[300px]',
    md: 'max-h-[380px]',
    lg: 'max-h-[500px]',
    xl: 'max-h-[640px]',
    '2xl': 'max-h-[768px]',
    full: 'h-dvh max-h-dvh',
};

function hasSheetLayoutSlots(children: React.ReactNode, depth = 0): boolean {
    if (depth > 2) return false;
    return React.Children.toArray(children).some((child) => {
        if (!React.isValidElement<{ children?: React.ReactNode }>(child)) return false;
        if (child.type === SheetHeader || child.type === SheetContent || child.type === SheetFooter) {
            return true;
        }
        if ((child.type === React.Fragment || child.type === 'form') && child.props?.children) {
            return hasSheetLayoutSlots(child.props.children, depth + 1);
        }
        return false;
    });
}

function hasSheetHandleChild(children: React.ReactNode, depth = 0): boolean {
    if (depth > 4) return false;
    return React.Children.toArray(children).some((child) => {
        if (!React.isValidElement<{ children?: React.ReactNode }>(child)) return false;
        if (child.type === SheetHandle) {
            return true;
        }
        if (child.props?.children) {
            return hasSheetHandleChild(child.props.children, depth + 1);
        }
        return false;
    });
}

export const Sheet = React.forwardRef<HTMLElement, SheetProps>(function Sheet(
    {
        id,
        group: groupProp,
        open: controlledOpen,
        defaultOpen,
        onOpenChange,
        position = 'right',
        size = 'md',
        variant = 'default',
        layout = 'fixed',
        behavior = 'collapsible',
        animation = 'slide',
        resizable = false,
        resizeHandle = 'auto',
        showToggle = false,
        minSize = 180,
        maxSize = 640,
        minifiedSize = 80,
        minified: controlledMinified,
        onMinifiedChange,
        persist = false,
        backdrop = true,
        backdropClassName,
        dismissible,
        closeOnOutsideClick,
        showClose,
        dismissibleButton,
        title,
        description,
        footer,
        style,
        className,
        children,
        ...props
    },
    forwardedRef,
) {
    const reactId = React.useId();
    const sheetId = id ?? `vibe-sheet-${reactId}`;
    const groupCtx = React.useContext(SheetGroupContext);
    const resolvedGroupId = groupProp ?? groupCtx?.id ?? null;
    const titleId = `${sheetId}-title`;
    const descId = `${sheetId}-description`;
    const isHorizontal = position === 'left' || position === 'right';
    const isFixed = layout === 'fixed';
    const isAbsolute = layout === 'absolute';
    const isOverlay = isFixed || isAbsolute;
    const resolvedDismissible = closeOnOutsideClick ?? dismissible ?? isOverlay;
    const resolvedShowClose = showClose ?? dismissibleButton ?? true;
    const normalizedAnimation = normalizeSheetAnimation(animation);
    const persistStorageKey = persist && id ? `vibe-sheet:${id}` : null;
    const isControlled = controlledOpen !== undefined;

    const [uncontrolledOpen, setUncontrolledOpen] = React.useState<boolean>(() => {
        if (!isControlled && persistStorageKey && typeof window !== 'undefined') {
            try {
                const raw = window.localStorage.getItem(persistStorageKey);
                if (raw) {
                    const parsed = JSON.parse(raw) as { open?: boolean };
                    if (typeof parsed.open === 'boolean') return parsed.open;
                }
            } catch {
                // ignore storage errors
            }
        }
        return defaultOpen !== undefined ? defaultOpen : true;
    });

    const resolvedOpen = isControlled ? controlledOpen : uncontrolledOpen;
    const effectiveOpen = behavior === 'static' ? true : resolvedOpen;
    const effectiveOpenRef = React.useRef(effectiveOpen);
    effectiveOpenRef.current = effectiveOpen;

    const setOpen = React.useCallback(
        (next: boolean) => {
            if (!isControlled) setUncontrolledOpen(next);
            onOpenChange?.(next);
        },
        [isControlled, onOpenChange],
    );

    React.useEffect(() => {
        if (typeof window === 'undefined') return;
        const onOpen = (e: Event) => {
            if (extractSheetEventTarget((e as CustomEvent).detail) === sheetId) setOpen(true);
        };
        const onClose = (e: Event) => {
            const target = extractSheetEventTarget((e as CustomEvent).detail);
            if (!target || target === sheetId || target === '*') setOpen(false);
        };
        const onToggle = (e: Event) => {
            if (extractSheetEventTarget((e as CustomEvent).detail) === sheetId) setOpen(!effectiveOpenRef.current);
        };
        window.addEventListener(OPEN_SHEET_EVENT, onOpen);
        window.addEventListener(CLOSE_SHEET_EVENT, onClose);
        window.addEventListener(TOGGLE_SHEET_EVENT, onToggle);
        window.addEventListener('open-sheet', onOpen);
        window.addEventListener('close-sheet', onClose);
        window.addEventListener('toggle-sheet', onToggle);
        return () => {
            window.removeEventListener(OPEN_SHEET_EVENT, onOpen);
            window.removeEventListener(CLOSE_SHEET_EVENT, onClose);
            window.removeEventListener(TOGGLE_SHEET_EVENT, onToggle);
            window.removeEventListener('open-sheet', onOpen);
            window.removeEventListener('close-sheet', onClose);
            window.removeEventListener('toggle-sheet', onToggle);
        };
    }, [setOpen, sheetId]);
    const dimensionLimitClasses =
        variant === 'sidebar'
            ? isHorizontal
                ? 'max-w-[calc(100vw-3rem)] md:max-w-full max-h-full'
                : 'max-h-[calc(100dvh-3rem)] md:max-h-full max-w-full'
            : 'max-w-full max-h-full';

    const initialNumericPx =
        typeof size === 'number'
            ? size
            : size === 'full'
              ? 420
              : (NUMERIC_PRESET_MAP[size] ?? 350);
    const [customSizePx, setCustomSizePx] = React.useState<number>(() => {
        if (persistStorageKey && typeof window !== 'undefined') {
            try {
                const raw = window.localStorage.getItem(persistStorageKey);
                if (raw) {
                    const parsed = JSON.parse(raw) as { sizePx?: number };
                    if (typeof parsed.sizePx === 'number' && Number.isFinite(parsed.sizePx)) {
                        return parsed.sizePx;
                    }
                }
            } catch {
                // ignore storage errors
            }
        }
        return initialNumericPx;
    });
    const [uncontrolledMinified, setUncontrolledMinified] = React.useState<boolean>(() => {
        if (persistStorageKey && typeof window !== 'undefined') {
            try {
                const raw = window.localStorage.getItem(persistStorageKey);
                if (raw) {
                    const parsed = JSON.parse(raw) as { minified?: boolean };
                    if (typeof parsed.minified === 'boolean') return parsed.minified;
                }
            } catch {
                // ignore
            }
        }
        return false;
    });
    const isMinified = (controlledMinified ?? uncontrolledMinified) && behavior === 'minify';

    React.useEffect(() => {
        if (!persistStorageKey || typeof window === 'undefined') return;
        try {
            window.localStorage.setItem(
                persistStorageKey,
                JSON.stringify({ sizePx: customSizePx, minified: isMinified, open: effectiveOpen }),
            );
        } catch {
            // ignore quota errors
        }
    }, [customSizePx, effectiveOpen, isMinified, persistStorageKey]);

    const getSlideEnterKeyframes = React.useCallback(() => {
        if (position === 'left') return { x: ['-100%', '0%'], opacity: [0.6, 1] };
        if (position === 'top') return { y: ['-100%', '0%'], opacity: [0.6, 1] };
        if (position === 'bottom') return { y: ['100%', '0%'], opacity: [0.6, 1] };
        return { x: ['100%', '0%'], opacity: [0.6, 1] };
    }, [position]);

    const getSlideExitKeyframes = React.useCallback((startOpacity = 1) => {
        if (position === 'left') return { x: ['0%', '-100%'], opacity: [startOpacity, 0] };
        if (position === 'top') return { y: ['0%', '-100%'], opacity: [startOpacity, 0] };
        if (position === 'bottom') return { y: ['0%', '100%'], opacity: [startOpacity, 0] };
        return { x: ['0%', '100%'], opacity: [startOpacity, 0] };
    }, [position]);

    const getSheetEntrySpec = React.useCallback(() => {
        if (normalizedAnimation === 'slide') {
            return { keyframes: getSlideEnterKeyframes(), options: VibeMotion.SPRING.sheet, centerOrigin: false };
        }
        if (normalizedAnimation === 'fade-up') {
            return {
                keyframes: { opacity: [0.001, 1], y: [14, 0] },
                options: { duration: 0.34, ease: VibeMotion.EASE.outExpo },
                centerOrigin: false,
            };
        }
        if (normalizedAnimation === 'pop') {
            return {
                keyframes: { opacity: [0.001, 1, 1], scale: [0.92, 1.018, 1] },
                options: { duration: 0.38, times: [0, 0.62, 1], ease: VibeMotion.EASE.outExpo },
                centerOrigin: false,
            };
        }
        if (normalizedAnimation === 'bounce') {
            return {
                keyframes: { opacity: [0.001, 1, 1, 1, 1], scale: [0.88, 1.03, 0.985, 1.008, 1] },
                options: { duration: 0.52, times: [0, 0.42, 0.68, 0.86, 1], ease: VibeMotion.EASE.outQuart },
                centerOrigin: false,
            };
        }
        if (normalizedAnimation === 'wobble') {
            return {
                keyframes: { opacity: [0.001, 1, 1, 1, 1, 1], rotate: [-2.4, 2, -1.3, 0.8, -0.35, 0] },
                options: { duration: 0.54, ease: VibeMotion.EASE.outQuart },
                centerOrigin: true,
            };
        }
        if (normalizedAnimation === 'shake') {
            return {
                keyframes: { opacity: [0.001, 1, 1, 1, 1, 1], x: [0, -10, 8, -5, 3, 0] },
                options: { duration: 0.46, ease: VibeMotion.EASE.outQuart },
                centerOrigin: false,
            };
        }
        if (normalizedAnimation === 'pulse') {
            return {
                keyframes: { opacity: [0.001, 1] },
                options: { duration: 0.28, ease: VibeMotion.EASE.outExpo },
                centerOrigin: false,
            };
        }
        return null;
    }, [normalizedAnimation, getSlideEnterKeyframes]);

    const shouldWaapiEntry = Boolean(
        normalizedAnimation &&
            normalizedAnimation !== 'pulse' &&
            canAnimateElement(normalizedAnimation) &&
            hasWaapiSupport(),
    );
    const isManagedMotion = shouldWaapiEntry || !normalizedAnimation;
    const useCssEntryFallback = Boolean(normalizedAnimation && (!shouldWaapiEntry || normalizedAnimation === 'pulse'));

    const resolvedDismissibleRef = React.useRef(resolvedDismissible);
    resolvedDismissibleRef.current = resolvedDismissible;

    const triggerGroupPopRef = React.useRef<() => void>(() => {});
    const setOpenRef = React.useRef(setOpen);
    setOpenRef.current = setOpen;

    const handleGroupDismiss = React.useCallback(
        (reason: 'backdrop' | 'escape', point?: { clientX: number; clientY: number }): boolean => {
            if (!resolvedGroupId) return false;
            const group = reactSheetGroups.get(resolvedGroupId);
            if (!group) return false;
            const channel = reason === 'escape' ? 'escape' : 'click';
            if (isReactGroupDismissLocked(group, channel)) return true;
            if (!isTopInReactGroup(resolvedGroupId, sheetId)) return true;

            if (reason === 'backdrop' && group.config.underlayClick === 'focus') {
                const hit = findUnderlayEntryByPoint(group, sheetId, point);
                if (hit) {
                    lockReactGroupDismiss(group, 'click');
                    promoteReactSheetInGroup(resolvedGroupId, hit.id, true);
                    return true;
                }
            }

            const mode = reason === 'escape' ? group.config.escapeMode : group.config.closeMode;
            lockReactGroupDismiss(group, channel);
            if (mode === 'all') {
                closeSheetGroup(resolvedGroupId);
                return true;
            }
            setOpenRef.current(false);
            return true;
        },
        [resolvedGroupId, sheetId],
    );

    const { dialogRef, popping, entranceSettled, requestClose, dialogEventProps } = useDialogController({
        open: isFixed ? effectiveOpen : false,
        onOpenChange: (next) => {
            if (!next && resolvedGroupId) {
                const group = reactSheetGroups.get(resolvedGroupId);
                if (group && effectiveOpenRef.current) {
                    lockReactGroupDismiss(group, 'click');
                }
            }
            setOpen(next);
        },
        onDismiss: resolvedGroupId ? handleGroupDismiss : undefined,
        dismissible: resolvedDismissible,
        shouldUseManagedMotion: isManagedMotion,
        onEnter: (dialog, markSettled) => {
            if (!shouldWaapiEntry) return;
            const spec = getSheetEntrySpec();
            if (!spec) {
                presetManagedMotion(normalizedAnimation as string, dialog, { keepManagedClass: true, onSettled: markSettled });
                return;
            }
            VibeMotion.reset?.(dialog);
            if (spec.centerOrigin) {
                dialog.style.transformOrigin = 'center';
            }
            if (backdrop && typeof dialog.animate === 'function') {
                try {
                    const backdropAnim = dialog.animate([{ opacity: 0 }, { opacity: 1 }], {
                        duration: 240,
                        easing: 'ease-out',
                        fill: 'both',
                        pseudoElement: '::backdrop',
                    });
                    Promise.resolve(backdropAnim?.finished)
                        .catch(() => {})
                        .finally(() => {
                            try {
                                backdropAnim?.cancel?.();
                            } catch {
                                // ignore unsupported pseudo-element cancel
                            }
                        });
                } catch {
                    // ignore environments without ::backdrop WAAPI support
                }
            }
            playManagedMotion(dialog, spec.keyframes, {
                ...spec.options,
                keepManagedClass: true,
                onSettled: () => {
                    dialog.style.transformOrigin = '';
                    markSettled();
                },
            });
        },
        onExit: (dialog, finishClose) => {
            if (!canAnimateElement(normalizedAnimation) || !hasWaapiSupport()) return false;
            const rect = dialog.getBoundingClientRect();
            if (rect.width === 0) return false;
            const rawOpacity = Number.parseFloat(window.getComputedStyle(dialog).opacity);
            const startOpacity = Number.isFinite(rawOpacity) && rawOpacity > 0 ? Math.min(1, rawOpacity) : 1;
            dialog.style.transformOrigin = '';
            dialog.classList.add('is-closing', 'vibe-motion-managed');
            let backdropAnim: Animation | null = null;
            if (backdrop && typeof dialog.animate === 'function') {
                try {
                    backdropAnim = dialog.animate([{ opacity: startOpacity }, { opacity: 0 }], {
                        duration: 420,
                        easing: 'cubic-bezier(0.4, 0, 0.2, 1)',
                        fill: 'forwards',
                        pseudoElement: '::backdrop',
                    });
                } catch {
                    backdropAnim = null;
                }
            }
            const exitCtrl = playManagedMotion(dialog, getSlideExitKeyframes(startOpacity), {
                duration: 0.42,
                ease: [0.4, 0, 0.2, 1],
                keepTransform: true,
                keepManagedClass: true,
            });
            Promise.race([
                Promise.allSettled([exitCtrl?.finished, backdropAnim?.finished].filter(Boolean)),
                new Promise((resolve) => window.setTimeout(resolve, 600)),
            ]).finally(() => {
                finishClose();
                try {
                    backdropAnim?.cancel?.();
                } catch {
                    // ignore unsupported pseudo-element cancel
                }
                VibeMotion.reset?.(dialog);
            });
            return true;
        },
        onPop: (dialog) => {
            if (!canAnimateElement(normalizedAnimation)) return;
            const popAxis = position === 'top' || position === 'bottom' ? { y: [0, position === 'top' ? 6 : -6, 0] } : { x: [0, position === 'left' ? 6 : -6, 0] };
            playManagedMotion(dialog, popAxis, { duration: 0.28, ease: 'outExpo', keepManagedClass: true });
        },
    });
    const absRef = React.useRef<HTMLDivElement | null>(null);
    const previousFocusRef = React.useRef<HTMLElement | null>(null);
    const [absMounted, setAbsMounted] = React.useState(isAbsolute && effectiveOpen);

    triggerGroupPopRef.current = () => {
        const el = (isAbsolute ? absRef.current : dialogRef.current) as HTMLElement | null;
        if (!el) return;
        el.classList.remove('animate-vibe-dismiss-pop');
        void el.offsetWidth;
        el.classList.add('animate-vibe-dismiss-pop');
        if (canAnimateElement(normalizedAnimation)) {
            const popAxis = position === 'top' || position === 'bottom'
                ? { y: [0, position === 'top' ? 6 : -6, 0] }
                : { x: [0, position === 'left' ? 6 : -6, 0] };
            playManagedMotion(el, popAxis, { duration: 0.28, ease: 'outExpo', keepManagedClass: true });
        }
        window.setTimeout(() => el.classList.remove('animate-vibe-dismiss-pop'), 450);
    };

    React.useLayoutEffect(() => {
        if (!resolvedGroupId || !isOverlay) return;
        const group = ensureReactSheetGroup(resolvedGroupId);
        const entry: SheetGroupEntry = {
            id: sheetId,
            isOpen: () => effectiveOpenRef.current,
            isDismissible: () => resolvedDismissibleRef.current,
            close: () => setOpenRef.current(false),
            triggerPop: () => triggerGroupPopRef.current(),
            getElement: () => (isAbsolute ? absRef.current : dialogRef.current),
            reopenOnTop: isFixed
                ? () => {
                      const dlg = dialogRef.current;
                      if (dlg && dlg.open && typeof dlg.close === 'function' && typeof dlg.showModal === 'function') {
                          dlg.close();
                          dlg.showModal();
                      }
                  }
                : undefined,
        };
        group.entries.set(sheetId, entry);
        return () => {
            const current = reactSheetGroups.get(resolvedGroupId);
            if (!current) return;
            current.entries.delete(sheetId);
            current.stack = current.stack.filter((sid) => sid !== sheetId);
            resetReactSheetGroupStyles(entry.getElement());
            syncReactGroupVisuals(current);
            if (current.entries.size === 0 && current.stack.length === 0) {
                reactSheetGroups.delete(resolvedGroupId);
            }
        };
    }, [dialogRef, isAbsolute, isFixed, isOverlay, resolvedGroupId, sheetId]);

    React.useLayoutEffect(() => {
        if (!resolvedGroupId || !isOverlay) return;
        if (effectiveOpen) {
            promoteReactSheetInGroup(resolvedGroupId, sheetId);
        } else {
            removeReactSheetFromGroup(resolvedGroupId, sheetId);
        }
    }, [effectiveOpen, isOverlay, resolvedGroupId, sheetId]);

    React.useLayoutEffect(() => {
        if (!isAbsolute) return;
        if (effectiveOpen) {
            setAbsMounted(true);
        }
        const node = absRef.current;

        if (effectiveOpen) {
            if (!node || !shouldWaapiEntry) return;
            node.classList.remove('is-closing');
            const spec = getSheetEntrySpec();
            if (!spec) {
                const ctrl = presetManagedMotion(normalizedAnimation as string, node, { keepManagedClass: true });
                return () => ctrl?.stop?.();
            }
            VibeMotion.reset?.(node);
            if (spec.centerOrigin) {
                node.style.transformOrigin = 'center';
            }
            const ctrl = playManagedMotion(node, spec.keyframes, {
                ...spec.options,
                keepManagedClass: true,
                onSettled: () => {
                    node.style.transformOrigin = '';
                },
            });
            return () => {
                node.style.transformOrigin = '';
                ctrl?.stop?.();
            };
        }

        if (!absMounted || !node || !shouldWaapiEntry || !canAnimateElement(normalizedAnimation)) {
            if (absMounted) setAbsMounted(false);
            return;
        }

        const rect = node.getBoundingClientRect();
        if (rect.width === 0) {
            setAbsMounted(false);
            return;
        }

        let cancelled = false;
        const rawOpacity = Number.parseFloat(window.getComputedStyle(node).opacity);
        const startOpacity = Number.isFinite(rawOpacity) && rawOpacity > 0 ? Math.min(1, rawOpacity) : 1;
        node.style.transformOrigin = '';
        node.classList.add('is-closing', 'vibe-motion-managed');
        const exitCtrl = playManagedMotion(node, getSlideExitKeyframes(startOpacity), {
            duration: 0.42,
            ease: [0.4, 0, 0.2, 1],
            keepTransform: true,
            keepManagedClass: true,
        });
        Promise.race([
            Promise.resolve(exitCtrl?.finished).catch(() => {}),
            new Promise((resolve) => window.setTimeout(resolve, 600)),
        ]).finally(() => {
            if (cancelled) return;
            node.classList.remove('is-closing');
            VibeMotion.reset?.(node);
            setAbsMounted(false);
        });
        return () => {
            cancelled = true;
            exitCtrl?.stop?.();
        };
    }, [absMounted, effectiveOpen, getSheetEntrySpec, getSlideExitKeyframes, isAbsolute, normalizedAnimation, shouldWaapiEntry]);

    React.useEffect(() => {
        if (!isAbsolute || !effectiveOpen) return;
        const active = typeof document !== 'undefined' ? (document.activeElement as HTMLElement | null) : null;
        if (active && (!absRef.current || !absRef.current.contains(active))) {
            previousFocusRef.current = active;
        }
        const autoTarget = absRef.current?.querySelector<HTMLElement>('[autofocus]');
        if (autoTarget) {
            autoTarget.focus({ preventScroll: true });
        }
        const onKeyDown = (e: KeyboardEvent) => {
            if (e.key === 'Escape' && resolvedDismissible) {
                if (resolvedGroupId && handleGroupDismiss('escape')) {
                    e.preventDefault();
                    return;
                }
                e.preventDefault();
                setOpen(false);
            }
        };
        const onPointerDown = (e: MouseEvent) => {
            if (!resolvedDismissible || !absRef.current) return;
            if (!absRef.current.contains(e.target as Node)) {
                if (resolvedGroupId && handleGroupDismiss('backdrop', { clientX: e.clientX, clientY: e.clientY })) {
                    return;
                }
                setOpen(false);
            }
        };
        document.addEventListener('keydown', onKeyDown);
        document.addEventListener('mousedown', onPointerDown);
        return () => {
            document.removeEventListener('keydown', onKeyDown);
            document.removeEventListener('mousedown', onPointerDown);
            if (previousFocusRef.current?.isConnected) {
                previousFocusRef.current.focus();
            }
            previousFocusRef.current = null;
        };
    }, [effectiveOpen, handleGroupDismiss, isAbsolute, resolvedDismissible, resolvedGroupId, setOpen]);

    React.useEffect(() => {
        if (!effectiveOpen || !isOverlay) return;
        const autoTarget = dialogRef.current?.querySelector<HTMLElement>('[autofocus]');
        if (autoTarget) {
            autoTarget.focus();
        }
    }, [dialogRef, effectiveOpen, isOverlay]);

    const handleMinifiedChange = React.useCallback(
        (nextMinified: boolean) => {
            if (controlledMinified === undefined) {
                setUncontrolledMinified(nextMinified);
            }
            onMinifiedChange?.(nextMinified);
        },
        [controlledMinified, onMinifiedChange],
    );

    const { isResizing, isSnapping, startResize, stepResize, minBound, maxBound } = useResizableSize({
        enabled: resizable,
        edge: position,
        size: customSizePx,
        onSizeChange: setCustomSizePx,
        minSize,
        maxSize,
        behavior,
        minifiedSize,
        isMinified,
        isCollapsed: !effectiveOpen,
        onMinifiedChange: handleMinifiedChange,
        onCollapsedChange: (collapsed) => setOpen(!collapsed),
        desktopOnly: isHorizontal,
    });

    const hasCompoundSlots = hasSheetLayoutSlots(children);
    const hasCustomHandle = hasSheetHandleChild(children) || hasSheetHandleChild(title);
    const isCustomEdgeNode =
        resizeHandle !== undefined &&
        resizeHandle !== null &&
        resizeHandle !== false &&
        resizeHandle !== 'auto' &&
        resizeHandle !== 'edge' &&
        resizeHandle !== 'both' &&
        resizeHandle !== 'none';
    const showEdgeResizeHandle =
        resizable &&
        (isCustomEdgeNode
            ? true
            : resizeHandle === 'none' || resizeHandle === false
              ? false
              : resizeHandle === 'edge' || resizeHandle === 'both'
                ? true
                : !hasCustomHandle);

    const resolvedSizeStyle: React.CSSProperties | undefined = (() => {
        if (isMinified) {
            return isHorizontal ? { width: `${minifiedSize}px`, ...style } : { height: `${minifiedSize}px`, ...style };
        }
        if (resizable || typeof size === 'number') {
            return isHorizontal
                ? {
                      width: `${customSizePx}px`,
                      maxWidth: isOverlay ? 'calc(100vw - 3rem)' : '100%',
                      ...style,
                  }
                : {
                      height: `${customSizePx}px`,
                      maxHeight: isOverlay ? 'calc(100dvh - 3rem)' : '100dvh',
                      ...style,
                  };
        }
        return style;
    })();

    const slideAnimClass =
        normalizedAnimation === 'slide'
            ? `animate-vibe-slide-${position}`
            : normalizedAnimation
              ? `animate-vibe-${normalizedAnimation}`
              : '';

    const closeOverlay = React.useCallback(() => {
        if (isAbsolute) {
            setOpen(false);
            return;
        }
        requestClose();
    }, [isAbsolute, setOpen, requestClose]);

    const sheetContextValue = React.useMemo<SheetContextValue>(
        () => ({
            requestClose: closeOverlay,
            minified: isMinified,
            resizable,
            isResizing,
            position,
            valueNow: isMinified ? minifiedSize : customSizePx,
            valueMin: minBound,
            valueMax: maxBound,
            onStartResize: startResize,
            onStepResize: stepResize,
        }),
        [closeOverlay, customSizePx, isMinified, isResizing, maxBound, minBound, minifiedSize, position, resizable, startResize, stepResize],
    );

    const bodyTree = (
        <>
            <div className="vibe-sheet-body flex-1 flex flex-col w-full h-full min-w-0 max-h-full min-h-0 overflow-visible group-[.is-collapsed]/sheet:overflow-hidden">
                {title || description || resolvedShowClose ? (
                    title || description ? (
                        <div className="vibe-sheet-header flex items-center justify-between gap-4 px-4 py-3 border-b border-border group-[.vibe-sheet-variant-sidebar]/sheet:border-sidebar-border shrink-0">
                            <div className="space-y-0.5 min-w-0">
                                {title ? (
                                    <h3 id={titleId} className="text-base font-semibold text-foreground truncate">
                                        {title}
                                    </h3>
                                ) : null}
                                {description ? (
                                    <p id={descId} className="text-xs text-muted-foreground">
                                        {description}
                                    </p>
                                ) : null}
                            </div>
                            {resolvedShowClose ? (
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon-sm"
                                    onClick={closeOverlay}
                                    aria-label="Close panel"
                                    className="vibe-sheet-close text-muted-foreground hover:text-foreground cursor-pointer rounded-lg shrink-0"
                                >
                                    <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <path d="M19 5L5 19M19 19L5 5" />
                                    </svg>
                                </Button>
                            ) : null}
                        </div>
                    ) : (
                        <div className="absolute top-3 inset-e-3 z-30 pointer-events-auto transition-opacity duration-200 group-[.is-collapsed]/sheet:hidden group-[.is-collapsed]/sheet:opacity-0 group-[.is-minified]/sheet:hidden">
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon-sm"
                                onClick={closeOverlay}
                                aria-label="Close panel"
                                className="vibe-sheet-close text-muted-foreground hover:text-foreground cursor-pointer rounded-lg shrink-0"
                            >
                                <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="M19 5L5 19M19 19L5 5" />
                                </svg>
                            </Button>
                        </div>
                    )
                ) : null}

                {children ? (hasCompoundSlots ? children : <SheetContent>{children}</SheetContent>) : null}

                {footer ? <SheetFooter>{footer}</SheetFooter> : null}
            </div>

            {showToggle && behavior !== 'static' ? (
                <Button
                    type="button"
                    variant="secondary"
                    size="icon-sm"
                    onClick={() => {
                        if (behavior === 'minify') {
                            handleMinifiedChange(!isMinified);
                        } else {
                            setOpen(!effectiveOpen);
                        }
                    }}
                    aria-label="Toggle panel"
                    aria-expanded={effectiveOpen && !isMinified}
                    className={cn(
                        'vibe-sheet-toggle absolute rounded-full w-6 h-6 flex items-center justify-center text-muted-foreground hover:text-foreground shadow-sm z-30 transition-colors p-0',
                        position === 'left'
                            ? '-right-3 top-4'
                            : position === 'right'
                              ? '-left-3 top-4'
                              : position === 'top'
                                ? '-bottom-3 left-1/2 -translate-x-1/2'
                                : '-top-3 left-1/2 -translate-x-1/2',
                    )}
                >
                    <svg
                        className={cn(
                            'size-4 transition-transform duration-300',
                            ((position === 'left' && !(effectiveOpen && !isMinified)) ||
                                (position === 'right' && effectiveOpen && !isMinified)) &&
                                'rotate-180',
                            ((position === 'top' && effectiveOpen && !isMinified) ||
                                (position === 'bottom' && !(effectiveOpen && !isMinified))) &&
                                'rotate-90',
                            ((position === 'bottom' && effectiveOpen && !isMinified) ||
                                (position === 'top' && !(effectiveOpen && !isMinified))) &&
                                '-rotate-90',
                        )}
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth="1.5"
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M15 19l-7-7 7-7" />
                    </svg>
                </Button>
            ) : null}

            {showEdgeResizeHandle ? (
                <SheetResizeHandle
                    edge={position}
                    isResizing={isResizing}
                    valueNow={isMinified ? minifiedSize : customSizePx}
                    valueMin={minBound}
                    valueMax={maxBound}
                    onStartResize={startResize}
                    onStepResize={stepResize}
                >
                    {isCustomEdgeNode ? resizeHandle : undefined}
                </SheetResizeHandle>
            ) : null}
        </>
    );

    const assignForwardedRef = (node: HTMLElement | null) => {
        if (typeof forwardedRef === 'function') {
            forwardedRef(node);
        } else if (forwardedRef) {
            forwardedRef.current = node;
        }
    };

    const {
        'aria-labelledby': callerAriaLabelledBy,
        'aria-describedby': callerAriaDescribedBy,
        ...restProps
    } = props;
    const ariaLabelledBy = callerAriaLabelledBy ?? (props['aria-label'] ? undefined : title ? titleId : undefined);
    const ariaDescribedBy = callerAriaDescribedBy ?? (description ? descId : undefined);

    if (!isOverlay) {
        if (!effectiveOpen) return null;
        return (
            <SheetContext.Provider value={sheetContextValue}>
                <aside
                    ref={assignForwardedRef}
                    id={sheetId}
                    aria-labelledby={ariaLabelledBy}
                    aria-describedby={ariaDescribedBy}
                    style={resolvedSizeStyle}
                    className={cn(
                        'vibe-sheet group/sheet relative flex flex-col shrink-0',
                        resizable ? 'overflow-visible' : 'overflow-hidden',
                        `vibe-sheet-${layout}`,
                        `vibe-sheet-${position}`,
                        `vibe-sheet-variant-${variant}`,
                        variant === 'sidebar' && 'vibe-sheet-sidebar',
                        dimensionLimitClasses,
                        isMinified ? 'is-minified' : 'is-expanded',
                        SHEET_VARIANT_CLASSES[variant],
                        layout === 'sticky' && (isHorizontal ? 'sticky top-0 h-dvh' : 'sticky left-0 w-full'),
                        position === 'left'
                            ? 'border-r'
                            : position === 'right'
                              ? 'border-l order-last'
                              : position === 'top'
                                ? 'border-b w-full'
                                : 'border-t w-full order-last',
                        !resizable &&
                            !isMinified &&
                            typeof size !== 'number' &&
                            (isHorizontal ? (HORIZONTAL_SIZES[size] ?? HORIZONTAL_SIZES.md) : (VERTICAL_SIZES[size] ?? VERTICAL_SIZES.md)),
                        (!isResizing || isSnapping) && 'transition-[width,height] duration-200 ease-out motion-reduce:transition-none',
                        className,
                    )}
                >
                    {bodyTree}
                </aside>
            </SheetContext.Provider>
        );
    }

    if (isAbsolute) {
        if (!effectiveOpen && !absMounted) return null;
        const absPositionClasses =
            position === 'left'
                ? 'left-0 top-0 bottom-0 h-full border-r'
                : position === 'top'
                  ? 'top-0 left-0 right-0 w-full border-b'
                  : position === 'bottom'
                    ? 'bottom-0 left-0 right-0 w-full border-t'
                    : 'right-0 top-0 bottom-0 h-full border-l';

        return (
            <SheetContext.Provider value={sheetContextValue}>
                <div
                    ref={(node) => {
                        absRef.current = node;
                        assignForwardedRef(node);
                    }}
                    id={sheetId}
                    role="dialog"
                    aria-modal="false"
                    aria-labelledby={ariaLabelledBy}
                    aria-describedby={ariaDescribedBy}
                    style={resolvedSizeStyle}
                    className={cn(
                        'vibe-sheet vibe-sheet-absolute group/sheet absolute z-60 flex flex-col shrink-0 shadow-2xl',
                        resizable ? 'overflow-visible' : 'overflow-hidden',
                        `vibe-sheet-${position}`,
                        `vibe-sheet-variant-${variant}`,
                        variant === 'sidebar' && 'vibe-sheet-sidebar',
                        dimensionLimitClasses,
                        effectiveOpen ? 'is-expanded' : 'is-closing pointer-events-none',
                        SHEET_VARIANT_CLASSES[variant],
                        absPositionClasses,
                        !resizable &&
                            typeof size !== 'number' &&
                            (isHorizontal ? (HORIZONTAL_SIZES[size] ?? HORIZONTAL_SIZES.md) : (VERTICAL_SIZES[size] ?? VERTICAL_SIZES.md)),
                        isManagedMotion && 'vibe-motion-managed',
                        useCssEntryFallback && effectiveOpen && slideAnimClass,
                        className,
                    )}
                >
                    {bodyTree}
                </div>
            </SheetContext.Provider>
        );
    }

    const dialogAttrs: Record<string, unknown> = {
        closedby: resolvedDismissible ? 'any' : 'none',
    };

    return (
        <SheetContext.Provider value={sheetContextValue}>
            <div className="vibe-sheet-root contents">
                <dialog
                    ref={(node) => {
                        dialogRef.current = node;
                        assignForwardedRef(node);
                    }}
                    id={sheetId}
                    aria-labelledby={ariaLabelledBy}
                    aria-describedby={ariaDescribedBy}
                    style={resolvedSizeStyle}
                    {...dialogAttrs}
                    {...dialogEventProps}
                    className={cn(
                        'vibe-sheet vibe-sheet-fixed group/sheet m-0 fixed open:flex flex-col shadow-2xl',
                        backdrop ? 'backdrop:bg-black/50 backdrop:backdrop-blur-xs' : 'backdrop:bg-transparent backdrop:backdrop-blur-none',
                        resizable ? 'overflow-visible' : 'overflow-hidden',
                        `vibe-sheet-${position}`,
                        `vibe-sheet-variant-${variant}`,
                        variant === 'sidebar' && 'vibe-sheet-sidebar',
                        dimensionLimitClasses,
                        effectiveOpen ? 'is-expanded' : 'is-collapsed',
                        SHEET_VARIANT_CLASSES[variant],
                        SHEET_POSITION_CLASSES[position],
                        !resizable &&
                            typeof size !== 'number' &&
                            (isHorizontal ? (HORIZONTAL_SIZES[size] ?? HORIZONTAL_SIZES.md) : (VERTICAL_SIZES[size] ?? VERTICAL_SIZES.md)),
                        isManagedMotion && 'vibe-motion-managed',
                        useCssEntryFallback &&
                            effectiveOpen &&
                            (normalizedAnimation === 'pulse' || !entranceSettled) &&
                            slideAnimClass,
                        popping && 'animate-vibe-dismiss-pop',
                        backdropClassName,
                        className,
                    )}
                    {...restProps}
                >
                    {bodyTree}
                </dialog>
            </div>
        </SheetContext.Provider>
    );
});
Sheet.displayName = 'Sheet';

export const SheetHeader = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    function SheetHeader({ className, ...props }, ref) {
        return (
            <div
                ref={ref}
                className={cn(
                    'vibe-sheet-header flex items-center justify-between gap-4 px-4 py-3 border-b border-border group-[.vibe-sheet-variant-sidebar]/sheet:border-sidebar-border shrink-0',
                    className,
                )}
                {...props}
            />
        );
    },
);
SheetHeader.displayName = 'SheetHeader';

export const SheetTitle = React.forwardRef<HTMLHeadingElement, React.HTMLAttributes<HTMLHeadingElement>>(
    function SheetTitle({ className, ...props }, ref) {
        return <h3 ref={ref} className={cn('text-base font-semibold text-foreground truncate', className)} {...props} />;
    },
);
SheetTitle.displayName = 'SheetTitle';

export const SheetDescription = React.forwardRef<HTMLParagraphElement, React.HTMLAttributes<HTMLParagraphElement>>(
    function SheetDescription({ className, ...props }, ref) {
        return <p ref={ref} className={cn('text-xs text-muted-foreground', className)} {...props} />;
    },
);
SheetDescription.displayName = 'SheetDescription';

export const SheetContent = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    function SheetContent({ className, ...props }, ref) {
        return (
            <div
                ref={ref}
                className={cn('vibe-sheet-content flex-1 overflow-y-auto min-h-0 p-4 text-sm scrollbar', className)}
                {...props}
            />
        );
    },
);
SheetContent.displayName = 'SheetContent';

export const SheetFooter = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    function SheetFooter({ className, ...props }, ref) {
        return (
            <div
                ref={ref}
                className={cn(
                    'vibe-sheet-footer px-4 py-3 border-t border-border group-[.vibe-sheet-variant-sidebar]/sheet:border-sidebar-border flex flex-col-reverse sm:flex-row sm:justify-end gap-2 shrink-0 mt-auto',
                    className,
                )}
                {...props}
            />
        );
    },
);
SheetFooter.displayName = 'SheetFooter';

export interface SheetHandleProps extends React.HTMLAttributes<HTMLDivElement> {
    children?: React.ReactNode;
    label?: string;
}

/** Custom in-sheet drag handle (default pill or custom SVG/children) bound to the parent Sheet resize controller. */
export const SheetHandle = React.forwardRef<HTMLDivElement, SheetHandleProps>(
    function SheetHandle({ children, label = 'Resize panel', className, onMouseDown, onTouchStart, onKeyDown, ...props }, ref) {
        const ctx = React.useContext(SheetContext);
        const position = ctx?.position ?? 'right';
        const isHorizontal = position === 'left' || position === 'right';
        const isResizing = ctx?.isResizing ?? false;

        return (
            <div
                ref={ref}
                role="separator"
                tabIndex={0}
                aria-label={label}
                aria-orientation={isHorizontal ? 'vertical' : 'horizontal'}
                aria-valuenow={Math.round(ctx?.valueNow ?? 0)}
                aria-valuemin={Math.round(ctx?.valueMin ?? 0)}
                aria-valuemax={Math.round(ctx?.valueMax ?? 0)}
                onMouseDown={(event) => {
                    onMouseDown?.(event);
                    if (!event.defaultPrevented) ctx?.onStartResize?.(event);
                }}
                onTouchStart={(event) => {
                    onTouchStart?.(event);
                    if (!event.defaultPrevented) ctx?.onStartResize?.(event);
                }}
                onKeyDown={(event) => {
                    onKeyDown?.(event);
                    if (!event.defaultPrevented) ctx?.onStepResize?.(event);
                }}
                className={cn(
                    'vibe-sheet-custom-handle group/handle inline-flex w-fit shrink-0 self-center items-center justify-center p-1.5 touch-none select-none [-webkit-user-select:none] rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring',
                    isHorizontal ? 'cursor-col-resize' : 'cursor-row-resize',
                    className,
                )}
                {...props}
            >
                {children ?? (
                    <span
                        aria-hidden="true"
                        className={cn(
                            'block rounded-full transition-colors bg-muted-foreground/30 group-hover/handle:bg-muted-foreground/60',
                            isHorizontal ? 'w-1.5 h-10' : 'h-1.5 w-12',
                            isResizing && 'bg-primary!',
                        )}
                    />
                )}
            </div>
        );
    },
);
SheetHandle.displayName = 'SheetHandle';

export const SheetClose = React.forwardRef<HTMLButtonElement, React.ButtonHTMLAttributes<HTMLButtonElement>>(
    function SheetClose({ children, onClick, className, ...props }, ref) {
        const ctx = React.useContext(SheetContext);
        return (
            <Button
                ref={ref}
                type="button"
                variant="secondary"
                onClick={(e) => {
                    onClick?.(e);
                    if (!e.defaultPrevented) ctx?.requestClose();
                }}
                className={className}
                {...props}
            >
                {children ?? 'Close'}
            </Button>
        );
    },
);
SheetClose.displayName = 'SheetClose';

