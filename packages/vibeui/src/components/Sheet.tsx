import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from './Button';
import { useDialogController } from '../hooks/useDialogController';

export type SheetPosition = 'right' | 'left' | 'top' | 'bottom';
export type SheetSize = 'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full' | number;
export type SheetVariant = 'default' | 'card' | 'muted' | 'sidebar';

export interface SheetProps extends Omit<React.DialogHTMLAttributes<HTMLDialogElement>, 'title'> {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    position?: SheetPosition;
    size?: SheetSize;
    variant?: SheetVariant;
    dismissible?: boolean;
    showClose?: boolean;
    title?: React.ReactNode;
    description?: React.ReactNode;
    footer?: React.ReactNode;
}

const SHEET_POSITION_CLASSES: Record<SheetPosition, string> = {
    right: 'inset-y-0 right-0 left-auto h-dvh max-h-dvh border-l rounded-none',
    left: 'inset-y-0 left-0 right-auto h-dvh max-h-dvh border-r rounded-none',
    top: 'inset-x-0 top-0 bottom-auto w-full max-w-full border-b rounded-none',
    bottom: 'inset-x-0 bottom-0 top-auto w-full max-w-full border-t rounded-none',
};

const SHEET_VARIANT_CLASSES: Record<SheetVariant, string> = {
    default: 'bg-card text-card-foreground border-border',
    card: 'bg-card text-card-foreground border-border',
    muted: 'bg-muted text-muted-foreground border-border',
    sidebar: 'vibe-sheet-variant-sidebar bg-sidebar text-sidebar-foreground border-sidebar-border',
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

export function Sheet({
    id,
    open,
    onOpenChange,
    position = 'right',
    size = 'md',
    variant = 'default',
    dismissible = true,
    showClose = true,
    title,
    description,
    footer,
    style,
    className,
    children,
    ...props
}: SheetProps) {
    const reactId = React.useId();
    const sheetId = id ?? `vibe-sheet-${reactId}`;
    const titleId = `${sheetId}-title`;
    const descId = `${sheetId}-description`;
    const isHorizontal = position === 'left' || position === 'right';

    const { dialogRef, shaking, requestClose, dialogEventProps } = useDialogController({
        open,
        onOpenChange,
        dismissible,
    });

    const dialogAttrs: Record<string, unknown> = {
        closedby: dismissible ? 'any' : 'none',
    };

    const isNumericSize = typeof size === 'number';
    const numericStyle: React.CSSProperties | undefined = isNumericSize
        ? isHorizontal
            ? { width: `min(${size}px, calc(100vw - 3rem))`, maxWidth: '100%', ...style }
            : { height: `min(${size}px, calc(100dvh - 3rem))`, maxHeight: '100dvh', ...style }
        : style;

    return (
        <dialog
            ref={dialogRef}
            id={sheetId}
            aria-labelledby={title ? titleId : undefined}
            aria-describedby={description ? descId : undefined}
            style={numericStyle}
            {...dialogAttrs}
            {...dialogEventProps}
            className={cn(
                'vibe-modal vibe-sheet vibe-sheet-fixed group/sheet m-0 fixed open:flex open:flex-col overflow-hidden shadow-2xl backdrop:bg-black/50 backdrop:backdrop-blur-xs',
                variant === 'sidebar' && 'vibe-sheet-sidebar',
                SHEET_VARIANT_CLASSES[variant],
                SHEET_POSITION_CLASSES[position],
                !isNumericSize &&
                    (isHorizontal ? (HORIZONTAL_SIZES[size] ?? HORIZONTAL_SIZES.md) : (VERTICAL_SIZES[size] ?? VERTICAL_SIZES.md)),
                shaking && 'animate-vibe-shake',
                className,
            )}
            {...props}
        >
            {(title || description || showClose) ? (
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
                    {showClose ? (
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon-sm"
                            onClick={requestClose}
                            aria-label="Close panel"
                            className="vibe-sheet-close text-muted-foreground hover:text-foreground cursor-pointer rounded-lg shrink-0"
                        >
                            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M19 5L5 19M19 19L5 5" />
                            </svg>
                        </Button>
                    ) : null}
                </div>
            ) : null}

            <div className="vibe-sheet-content flex-1 overflow-y-auto min-h-0 p-4 text-sm scrollbar">{children}</div>

            {footer ? (
                <div className="vibe-sheet-footer px-4 py-3 border-t border-border group-[.vibe-sheet-variant-sidebar]/sheet:border-sidebar-border flex flex-col-reverse sm:flex-row sm:justify-end gap-2 shrink-0 mt-auto">
                    {footer}
                </div>
            ) : null}
        </dialog>
    );
}
