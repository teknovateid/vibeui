import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import { INPUT_SIZE_CONFIG, getInputVariantClasses, type InputSize, type InputVariant } from './Input';

export type InputMultipleBadgeVariant =
    | 'auto'
    | 'default'
    | 'primary'
    | 'secondary'
    | 'info'
    | 'success'
    | 'warning'
    | 'destructive';
export type InputMultiplePostFormat = 'csv' | 'array' | 'json';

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
    delimiters?: string[];
    maxItems?: number;
    max?: number;
    allowDuplicates?: boolean;
    caseSensitive?: boolean;
    clearable?: boolean;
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
    'bg-primary/10 text-primary border-primary/20',
    'bg-info/10 text-info border-info/20',
    'bg-success/10 text-success border-success/20',
    'bg-secondary text-secondary-foreground border-border',
];

const STATIC_CHIP_VARIANTS: Record<Exclude<InputMultipleBadgeVariant, 'auto'>, string> = {
    default: 'bg-secondary text-secondary-foreground border-border',
    primary: 'bg-primary/10 text-primary border-primary/20',
    secondary: 'bg-secondary text-secondary-foreground border-border',
    info: 'bg-info/10 text-info border-info/20',
    success: 'bg-success/10 text-success border-success/20',
    warning: 'bg-warning/15 text-warning-foreground border-warning/25',
    destructive: 'bg-destructive/10 text-destructive border-destructive/20',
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
    delimiters = [',', 'Enter', ';'],
    maxItems,
    max,
    allowDuplicates = false,
    caseSensitive = false,
    clearable = false,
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
                    value={postFormat === 'json' ? JSON.stringify(tags) : tags.join(separator)}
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
                        badgeVariant === 'auto'
                            ? colorCycle
                                ? CHIP_COLORS[idx % CHIP_COLORS.length]
                                : STATIC_CHIP_VARIANTS.default
                            : (STATIC_CHIP_VARIANTS[badgeVariant] ?? STATIC_CHIP_VARIANTS.default);
                    return (
                        <span
                            key={`${tag}-${idx}`}
                            className={cn(
                                'vibe-badge inline-flex items-center gap-1 rounded-md border px-2 py-0.5 text-xs font-medium',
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

                {clearable && tags.length > 0 && !disabled && !readOnly ? (
                    <button
                        type="button"
                        aria-label="Clear all tags"
                        onClick={(e) => {
                            e.stopPropagation();
                            commit([]);
                            setDraft('');
                        }}
                        className="ml-auto inline-flex size-5 items-center justify-center rounded-xs text-muted-foreground hover:text-destructive cursor-pointer"
                    >
                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M18 6 6 18M6 6l12 12" />
                        </svg>
                    </button>
                ) : null}
            </div>

            <FieldMessage id={inputId} error={resolvedError} info={info} />
        </div>
    );
}

export type InputTagsProps = InputMultipleProps;
export const InputTags = InputMultiple;
