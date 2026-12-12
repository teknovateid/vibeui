import * as React from 'react';
import { cn } from '../lib/cn';
import { Button, type ButtonVariant } from './Button';
import { FieldLabel } from './Field';
import { useOptionalVibeToast } from './Toast';

export type ClipboardVariant = 'outline' | 'ghost' | 'primary' | 'secondary' | 'surface' | 'default' | 'field' | 'input' | 'code' | 'box';
export type ClipboardSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl' | 'icon-xs' | 'icon-sm' | 'icon-md' | 'icon-lg' | 'icon-xl';
export type ClipboardBaseSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';
export type ClipboardBubblePosition = 'top' | 'bottom' | 'left' | 'right' | false;

export interface ClipboardProps {
    value?: string;
    target?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    prefix?: React.ReactNode;
    icon?: React.ReactNode;
    variant?: ClipboardVariant;
    size?: ClipboardSize;
    mode?: 'inline' | 'box';
    masked?: boolean;
    disabled?: boolean;
    buttonText?: string;
    copyLabel?: string;
    copiedText?: string;
    copiedLabel?: string;
    failedText?: string;
    failedLabel?: string;
    bubble?: ClipboardBubblePosition;
    toast?: boolean | string;
    duration?: number;
    ariaLabel?: string;
    tooltip?: string;
    showLabel?: string;
    hideLabel?: string;
    children?: React.ReactNode;
    className?: string;
    wrapperClassName?: string;
    onCopy?: (value: string) => void;
    ref?: React.Ref<HTMLDivElement | HTMLSpanElement>;
}

const BOX_SIZES: Record<ClipboardBaseSize, { h: string; text: string; radius: string; pad: string; trigger: string; icon: string; affix: string }> = {
    xs: { h: 'h-7', text: 'text-xs', radius: 'rounded-md', pad: 'pl-2.5 pr-1', trigger: 'size-5', icon: 'size-3.5', affix: 'text-xs' },
    sm: { h: 'h-8', text: 'text-xs', radius: 'rounded-md', pad: 'pl-3 pr-1', trigger: 'size-6', icon: 'size-3.5', affix: 'text-xs' },
    md: { h: 'h-9', text: 'text-sm', radius: 'rounded-lg', pad: 'pl-3.5 pr-1.5', trigger: 'size-7', icon: 'size-4', affix: 'text-xs' },
    lg: { h: 'h-10', text: 'text-sm', radius: 'rounded-lg', pad: 'pl-4 pr-1.5', trigger: 'size-7.5', icon: 'size-4.5', affix: 'text-sm' },
    xl: { h: 'h-11', text: 'text-base', radius: 'rounded-xl', pad: 'pl-5 pr-2', trigger: 'size-8', icon: 'size-5', affix: 'text-sm' },
};

const BUBBLE_POSITIONS: Record<Exclude<ClipboardBubblePosition, false>, string> = {
    top: 'bottom-full left-1/2 -translate-x-1/2 mb-1.5',
    bottom: 'top-full left-1/2 -translate-x-1/2 mt-1.5',
    left: 'right-full top-1/2 -translate-y-1/2 mr-1.5',
    right: 'left-full top-1/2 -translate-y-1/2 ml-1.5',
};

async function copyTextToClipboard(text: string): Promise<boolean> {
    if (typeof navigator !== 'undefined' && navigator.clipboard?.writeText) {
        try {
            await navigator.clipboard.writeText(text);
            return true;
        } catch {
            // Fall through to execCommand fallback
        }
    }

    if (typeof document === 'undefined') return false;
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    let ok = false;
    try {
        ok = document.execCommand('copy');
    } catch {
        ok = false;
    }
    document.body.removeChild(textarea);
    return ok;
}

export function Clipboard({
    value,
    target,
    label,
    description,
    prefix,
    icon,
    variant = 'outline',
    size = 'md',
    mode,
    masked = false,
    disabled = false,
    buttonText,
    copyLabel,
    copiedText,
    copiedLabel,
    failedText,
    failedLabel,
    bubble = 'top',
    toast: toastProp = false,
    duration = 2000,
    ariaLabel,
    tooltip,
    showLabel = 'Show value',
    hideLabel = 'Hide value',
    children,
    ref,
    className,
    wrapperClassName,
    onCopy,
}: ClipboardProps) {
    const reactId = React.useId();
    const sourceId = `vibe-clipboard-${reactId}`;
    const toastApi = useOptionalVibeToast();
    const [status, setStatus] = React.useState<'idle' | 'copied' | 'failed'>('idle');
    const [revealed, setRevealed] = React.useState(false);
    const timerRef = React.useRef<number | null>(null);

    const idleLabel = buttonText ?? copyLabel;
    const hasButtonText = Boolean(idleLabel || children);
    const doneLabel = copiedText ?? copiedLabel ?? 'Copied!';
    const errLabel = failedText ?? failedLabel ?? 'Failed';

    React.useEffect(() => {
        return () => {
            if (timerRef.current !== null) window.clearTimeout(timerRef.current);
        };
    }, []);

    const normalizedVariant = variant === 'input' ? 'field' : variant === 'box' ? 'code' : variant;
    const baseSize = (size.startsWith('icon-') ? size.slice(5) : size) as ClipboardBaseSize;
    const isBoxMode = mode ? mode === 'box' : (normalizedVariant === 'field' || normalizedVariant === 'code');
    const showButtonLabel = !isBoxMode && hasButtonText;
    const resolvedAriaLabel =
        ariaLabel ?? tooltip ?? (typeof label === 'string' && label.trim() !== '' ? `Copy ${label}` : 'Copy value');
    const bs = BOX_SIZES[baseSize] ?? BOX_SIZES.md;

    const resolveTargetText = (): string => {
        if (target && typeof document !== 'undefined') {
            let el: Element | null = document.getElementById(target);
            if (!el) {
                try {
                    el = document.querySelector(target);
                } catch {
                    el = null;
                }
            }
            if (el) {
                if ('value' in el && typeof (el as HTMLInputElement).value === 'string') {
                    return (el as HTMLInputElement).value;
                }
                const text = el.textContent?.trim() ?? '';
                if (text !== '') return text;
            }
        }
        if (value !== undefined) return value;
        return '';
    };

    const handleCopy = async () => {
        if (disabled) return;
        const text = resolveTargetText();
        const ok = await copyTextToClipboard(text);
        setStatus(ok ? 'copied' : 'failed');
        if (ok) {
            onCopy?.(text);
            if (toastProp && toastApi) {
                toastApi.success(typeof toastProp === 'string' ? toastProp : doneLabel);
            }
        } else if (toastProp && toastApi) {
            toastApi.error(errLabel);
        }
        if (timerRef.current !== null) window.clearTimeout(timerRef.current);
        timerRef.current = window.setTimeout(() => setStatus('idle'), Math.max(300, duration));
    };

    const buttonVariant: ButtonVariant = isBoxMode
        ? 'ghost'
        : normalizedVariant === 'outline' || normalizedVariant === 'ghost' || normalizedVariant === 'primary' || normalizedVariant === 'secondary' || normalizedVariant === 'surface'
          ? normalizedVariant
          : 'outline';

    const iconSizeMap: Record<ClipboardBaseSize, 'icon-xs' | 'icon-sm' | 'icon-md' | 'icon-lg' | 'icon-xl'> = {
        xs: 'icon-xs',
        sm: 'icon-sm',
        md: 'icon-md',
        lg: 'icon-lg',
        xl: 'icon-xl',
    };

    const defaultIdleIcon = (
        <svg className={bs.icon} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <rect width="13" height="13" x="9" y="9" rx="2" />
            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
        </svg>
    );

    const copyButton = (
        <Button
            type="button"
            variant={buttonVariant}
            size={isBoxMode ? 'icon-xs' : showButtonLabel ? baseSize : iconSizeMap[baseSize]}
            disabled={disabled}
            onClick={handleCopy}
            aria-label={!showButtonLabel ? resolvedAriaLabel : undefined}
            title={tooltip ?? (!showButtonLabel ? (copyLabel ?? resolvedAriaLabel) : undefined)}
            className={cn(
                'vibe-clipboard-trigger',
                status === 'copied' && 'is-copied',
                status === 'failed' && 'is-failed',
                isBoxMode &&
                    cn(
                        bs.trigger,
                        "relative p-0 rounded-md text-muted-foreground hover:text-foreground before:content-[''] before:absolute before:inset-1/2 before:-translate-1/2 before:size-6",
                    ),
            )}
        >
            <span className="vibe-clipboard-state-idle inline-flex items-center gap-1.5">
                {!isBoxMode && icon ? icon : defaultIdleIcon}
                {showButtonLabel ? <span>{idleLabel ?? children}</span> : null}
            </span>
            <span className="vibe-clipboard-state-copied items-center gap-1.5">
                <svg className={bs.icon} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <path d="M4 12l5 5L20 7" />
                </svg>
                {showButtonLabel ? <span>{doneLabel}</span> : null}
            </span>
            <span className="vibe-clipboard-state-failed items-center gap-1.5">
                <svg className={bs.icon} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 8v4m0 4h.01" />
                </svg>
                {showButtonLabel ? <span>{errLabel}</span> : null}
            </span>
        </Button>
    );

    const statusRegion = (
        <span
            role="status"
            aria-live="polite"
            className={cn(
                'vibe-clipboard-status',
                bubble
                    ? cn(
                          'vibe-clipboard-tip absolute px-2 py-0.5 rounded-md text-[11px] font-medium bg-foreground text-background shadow-sm whitespace-nowrap z-20 select-none',
                          BUBBLE_POSITIONS[bubble],
                      )
                    : 'sr-only',
            )}
        >
            {status === 'copied' ? doneLabel : status === 'failed' ? errLabel : ''}
        </span>
    );

    if (!isBoxMode) {
        return (
            <span ref={ref as React.Ref<HTMLSpanElement>} className={cn('vibe-clipboard relative inline-flex items-center', wrapperClassName, className)}>
                {copyButton}
                {statusRegion}
            </span>
        );
    }

    const boxSurfaceClasses =
        normalizedVariant === 'code'
            ? 'bg-muted/60 border-border font-mono'
            : 'bg-background border-input focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 shadow-2xs';

    const displayVal = value ?? '';

    return (
        <div ref={ref as React.Ref<HTMLDivElement>} className={cn('vibe-clipboard-box w-full', wrapperClassName)}>
            <FieldLabel
                htmlFor={sourceId}
                label={label}
                description={description}
                descriptionId={description ? `${sourceId}-description` : undefined}
            />

            <div
                className={cn(
                    'vibe-clipboard relative flex items-center gap-2 w-full border transition-colors duration-150',
                    bs.h,
                    bs.text,
                    bs.radius,
                    bs.pad,
                    boxSurfaceClasses,
                    disabled && 'opacity-50 pointer-events-none bg-muted/40',
                    className,
                )}
            >
                {(icon || prefix) ? (
                    <span className={cn('inline-flex items-center gap-1.5 shrink-0 text-muted-foreground select-none', bs.affix)}>
                        {icon ? <span aria-hidden="true" className={cn(bs.icon, 'flex items-center justify-center shrink-0 [&>svg]:size-full')}>{icon}</span> : null}
                        {prefix ? <span className="font-semibold">{prefix}</span> : null}
                    </span>
                ) : null}

                {normalizedVariant === 'code' && !masked ? (
                    <code id={sourceId} className="flex-1 min-w-0 truncate text-foreground select-all cursor-text">
                        {displayVal !== '' ? displayVal : children}
                    </code>
                ) : (
                    <input
                        id={sourceId}
                        type={masked && !revealed ? 'password' : 'text'}
                        readOnly
                        disabled={disabled}
                        value={displayVal}
                        aria-label={!label ? (ariaLabel ?? tooltip ?? 'Copy value') : undefined}
                        aria-describedby={description ? `${sourceId}-description` : undefined}
                        className={cn(
                            'flex-1 min-w-0 h-full bg-transparent border-0 p-0 text-foreground focus:outline-none focus:ring-0 select-all cursor-text',
                            normalizedVariant === 'code' && 'font-mono',
                        )}
                    />
                )}

                <div className="relative inline-flex items-center gap-1 shrink-0">
                    {masked ? (
                        <button
                            type="button"
                            disabled={disabled}
                            onClick={() => setRevealed((prev) => !prev)}
                            aria-label={revealed ? hideLabel : showLabel}
                            title={revealed ? hideLabel : showLabel}
                            aria-pressed={revealed}
                            className={cn(
                                bs.trigger,
                                "relative inline-flex items-center justify-center rounded-md text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring before:content-[''] before:absolute before:inset-1/2 before:-translate-1/2 before:size-6",
                            )}
                        >
                            {revealed ? (
                                <svg className={bs.icon} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="M2 2l20 20M9.88 9.88A3 3 0 1 0 14.12 14.12M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68M6.61 6.61A13.53 13.53 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
                                </svg>
                            ) : (
                                <svg className={bs.icon} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            )}
                        </button>
                    ) : null}

                    {copyButton}
                    {statusRegion}
                </div>
            </div>
        </div>
    );
}
