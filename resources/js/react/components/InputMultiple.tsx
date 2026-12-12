import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import { INPUT_SIZE_CONFIG, getInputVariantClasses, type InputSize, type InputVariant } from './Input';

export type InputMultipleBadgeVariant =
    | 'auto'
    | 'cycle'
    | 'default'
    | 'primary'
    | 'secondary'
    | 'info'
    | 'success'
    | 'warning'
    | 'destructive';
export type InputMultiplePostFormat = 'csv' | 'string' | 'array' | 'json';

export interface InputMultipleProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    value?: string[];
    defaultValue?: string[];
    onValueChange?: (tags: string[]) => void;
    placeholder?: string;
    separator?: string;
    postSeparator?: string;
    delimiters?: string[];
    maxItems?: number;
    min?: number;
    max?: number;
    allowDuplicates?: boolean;
    caseSensitive?: boolean;
    clearable?: boolean;
    copyable?: boolean;
    badgeVariant?: InputMultipleBadgeVariant;
    colorCycle?: boolean;
    postFormat?: InputMultiplePostFormat;
    size?: InputSize;
    variant?: InputVariant;
    disabled?: boolean;
    readOnly?: boolean;
    required?: boolean;
    wrapperClassName?: string;
    className?: string;
}

const CHIP_COLORS = [
    'bg-info/10 text-info border-info/20',
    'bg-primary/10 text-primary border-primary/20',
    'bg-success/10 text-success border-success/20',
    'bg-warning/15 text-warning-foreground border-warning/25',
    'bg-secondary text-secondary-foreground border-border',
    'bg-purple-500/10 text-purple-600 dark:text-purple-400 border-purple-500/20',
];

const STATIC_CHIP_VARIANTS: Record<Exclude<InputMultipleBadgeVariant, 'auto' | 'cycle'>, string> = {
    default: 'bg-secondary text-secondary-foreground border-border',
    primary: 'bg-primary/10 text-primary border-primary/20',
    secondary: 'bg-secondary text-secondary-foreground border-border',
    info: 'bg-info/10 text-info border-info/20',
    success: 'bg-success/10 text-success border-success/20',
    warning: 'bg-warning/15 text-warning-foreground border-warning/25',
    destructive: 'bg-destructive/10 text-destructive border-destructive/20',
};

const TAG_BADGE_SIZES: Record<InputSize, string> = {
    xs: 'px-1.5 py-0 text-[11px] rounded',
    sm: 'px-2 py-0.5 text-xs rounded-md',
    md: 'px-2 py-0.5 text-xs rounded-md',
    lg: 'px-2.5 py-0.5 text-sm rounded-md',
    xl: 'px-3 py-1 text-sm rounded-lg',
};

const TAG_MIN_HEIGHTS: Record<InputSize, string> = {
    xs: 'min-h-7 py-0.5 text-xs',
    sm: 'min-h-8 py-1 text-xs',
    md: 'min-h-9 py-1 text-sm',
    lg: 'min-h-10 py-1.5 text-sm',
    xl: 'min-h-11 py-1.5 text-base',
};

export function InputMultiple({
    id,
    name,
    label,
    description,
    info,
    error,
    errorName,
    value,
    defaultValue = [],
    onValueChange,
    placeholder = 'Type & press Enter...',
    separator = ',',
    postSeparator,
    delimiters = [',', 'Enter', ';'],
    maxItems,
    min,
    max,
    allowDuplicates = false,
    caseSensitive = false,
    clearable = false,
    copyable = false,
    badgeVariant = 'auto',
    colorCycle = true,
    postFormat = 'csv',
    size = 'md',
    variant = 'primary',
    disabled = false,
    readOnly = false,
    required = false,
    wrapperClassName,
    className,
}: InputMultipleProps) {
    const reactId = React.useId();
    const inputId = id ?? name ?? `vibe-multiple-${reactId}`;
    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const hasError = Boolean(resolvedError);
    const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;
    const describedBy = buildDescribedBy(inputId, { error: resolvedError, description, info });
    const limit = maxItems ?? max;

    const [uncontrolled, setUncontrolled] = React.useState<string[]>(defaultValue);
    const [draft, setDraft] = React.useState('');
    const [copied, setCopied] = React.useState(false);
    const inputRef = React.useRef<HTMLInputElement | null>(null);
    const tags = value !== undefined ? value : uncontrolled;

    const commit = (next: string[]) => {
        if (value === undefined) setUncontrolled(next);
        onValueChange?.(next);
    };

    const hasTag = (candidate: string, list: string[]) => {
        if (caseSensitive) return list.includes(candidate);
        const lower = candidate.toLowerCase();
        return list.some((t) => t.toLowerCase() === lower);
    };

    const addTag = (raw: string) => {
        if (disabled || readOnly) return;
        const clean = raw.trim();
        if (!clean) return;
        if (limit !== undefined && tags.length >= limit) return;
        if (!allowDuplicates && hasTag(clean, tags)) {
            setDraft('');
            return;
        }
        commit([...tags, clean]);
        setDraft('');
    };

    const removeAt = (idx: number) => {
        if (disabled || readOnly) return;
        if (min !== undefined && tags.length <= min) return;
        commit(tags.filter((_, i) => i !== idx));
    };

    return (
        <div className={cn('vibe-input-multiple w-full', wrapperClassName)}>
            <FieldLabel
                htmlFor={inputId}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${inputId}-description` : undefined}
            />
            {name && postFormat === 'array' ? (
                tags.map((tag, idx) => (
                    <input key={`${tag}-${idx}`} type="hidden" name={name.endsWith('[]') ? name : `${name}[]`} value={tag} />
                ))
            ) : name ? (
                <input
                    type="hidden"
                    name={name}
                    value={postFormat === 'json' ? JSON.stringify(tags) : tags.join(postSeparator ?? separator)}
                />
            ) : null}

            <div
                onClick={() => inputRef.current?.focus()}
                className={cn(
                    'vibe-input-control relative w-full flex flex-wrap items-center gap-1.5 px-2.5 transition-colors duration-150 cursor-text',
                    TAG_MIN_HEIGHTS[size] ?? TAG_MIN_HEIGHTS.md,
                    variant === 'flush' ? 'rounded-none px-0' : sc.radius,
                    getInputVariantClasses(variant, hasError),
                    disabled && 'opacity-50 pointer-events-none bg-muted/40',
                    className,
                )}
            >
                {tags.map((tag, idx) => {
                    const chipTone =
                        badgeVariant === 'auto' || badgeVariant === 'cycle'
                            ? colorCycle || badgeVariant === 'cycle'
                                ? CHIP_COLORS[idx % CHIP_COLORS.length]
                                : STATIC_CHIP_VARIANTS.default
                            : (STATIC_CHIP_VARIANTS[badgeVariant] ?? STATIC_CHIP_VARIANTS.default);
                    return (
                        <span
                            key={`${tag}-${idx}`}
                            className={cn(
                                'vibe-badge inline-flex items-center gap-1 border font-medium',
                                TAG_BADGE_SIZES[size] ?? TAG_BADGE_SIZES.md,
                                chipTone,
                            )}
                        >
                            <span>{tag}</span>
                            {!disabled && !readOnly ? (
                                <button
                                    type="button"
                                    aria-label={`Remove ${tag}`}
                                    onClick={(e) => {
                                        e.stopPropagation();
                                        removeAt(idx);
                                    }}
                                    className="inline-flex size-3.5 items-center justify-center rounded-xs hover:text-destructive cursor-pointer leading-none"
                                >
                                    <svg className="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.25" aria-hidden="true">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M18 6 6 18M6 6l12 12" />
                                    </svg>
                                </button>
                            ) : null}
                        </span>
                    );
                })}

                <input
                    ref={inputRef}
                    id={inputId}
                    type="text"
                    value={draft}
                    disabled={disabled}
                    readOnly={readOnly}
                    placeholder={tags.length === 0 ? placeholder : ''}
                    aria-invalid={hasError ? 'true' : 'false'}
                    aria-describedby={describedBy}
                    onPaste={(e) => {
                        if (disabled || readOnly) return;
                        const text = e.clipboardData.getData('text');
                        if (!text || !text.includes(separator)) return;
                        e.preventDefault();
                        const merged = [...tags];
                        text.split(separator).forEach((part) => {
                            const trimmed = part.trim();
                            if (trimmed && (allowDuplicates || !hasTag(trimmed, merged))) {
                                if (limit === undefined || merged.length < limit) merged.push(trimmed);
                            }
                        });
                        commit(merged);
                    }}
                    onChange={(e) => {
                        const val = e.currentTarget.value;
                        if (val.includes(separator)) {
                            const parts = val.split(separator);
                            const last = parts.pop() ?? '';
                            const merged = [...tags];
                            for (const p of parts) {
                                const trimmed = p.trim();
                                if (trimmed && (allowDuplicates || !hasTag(trimmed, merged))) {
                                    if (limit === undefined || merged.length < limit) merged.push(trimmed);
                                }
                            }
                            commit(merged);
                            setDraft(last);
                            return;
                        }
                        setDraft(val);
                    }}
                    onKeyDown={(e) => {
                        if (delimiters.includes(e.key)) {
                            e.preventDefault();
                            addTag(draft);
                        } else if (e.key === 'Backspace' && draft === '' && tags.length > 0) {
                            e.preventDefault();
                            removeAt(tags.length - 1);
                        }
                    }}
                    onBlur={() => addTag(draft)}
                    className={cn(
                        'flex-1 min-w-28 bg-transparent border-0 py-0.5 focus:outline-none focus:ring-0 text-foreground placeholder:text-muted-foreground',
                        sc.inputFont,
                    )}
                />

                {(copyable || clearable) && tags.length > 0 && !disabled && !readOnly ? (
                    <div className="ml-auto inline-flex items-center gap-1 shrink-0">
                        {copyable ? (
                            <button
                                type="button"
                                aria-label={copied ? 'Copied tags' : 'Copy all tags'}
                                onClick={(e) => {
                                    e.stopPropagation();
                                    const text = tags.join(postSeparator ?? separator);
                                    if (typeof navigator !== 'undefined' && navigator.clipboard) {
                                        void navigator.clipboard.writeText(text).then(() => {
                                            setCopied(true);
                                            window.setTimeout(() => setCopied(false), 1800);
                                        });
                                    }
                                }}
                                className="inline-flex size-5 items-center justify-center rounded-xs text-muted-foreground hover:text-foreground cursor-pointer"
                            >
                                {copied ? (
                                    <svg className="size-3.5 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                ) : (
                                    <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                        <rect x="9" y="9" width="13" height="13" rx="2" />
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                                    </svg>
                                )}
                            </button>
                        ) : null}
                        {clearable ? (
                            <button
                                type="button"
                                aria-label="Clear all tags"
                                onClick={(e) => {
                                    e.stopPropagation();
                                    if (min !== undefined && min > 0) {
                                        commit(tags.slice(0, min));
                                    } else {
                                        commit([]);
                                    }
                                    setDraft('');
                                }}
                                className="inline-flex size-5 items-center justify-center rounded-xs text-muted-foreground hover:text-destructive cursor-pointer"
                            >
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M18 6 6 18M6 6l12 12" />
                                </svg>
                            </button>
                        ) : null}
                    </div>
                ) : null}
            </div>

            <FieldMessage id={inputId} error={resolvedError} info={info} />
        </div>
    );
}

export type InputTagsProps = InputMultipleProps;
export const InputTags = InputMultiple;
