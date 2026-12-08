import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { INPUT_SIZE_CONFIG, getInputVariantClasses, type InputSize, type InputVariant } from './Input';

export interface InputMultipleProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    value?: string[];
    defaultValue?: string[];
    onValueChange?: (tags: string[]) => void;
    placeholder?: string;
    separator?: string;
    delimiters?: string[];
    maxItems?: number;
    allowDuplicates?: boolean;
    size?: InputSize;
    variant?: InputVariant;
    disabled?: boolean;
    readOnly?: boolean;
    wrapperClassName?: string;
    className?: string;
}

const CHIP_COLORS = [
    'bg-primary/10 text-primary border-primary/20',
    'bg-info/10 text-info border-info/20',
    'bg-success/10 text-success border-success/20',
    'bg-secondary text-secondary-foreground border-border',
];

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
    value,
    defaultValue = [],
    onValueChange,
    placeholder = 'Type & press Enter...',
    separator = ',',
    delimiters = [',', 'Enter', ';'],
    maxItems,
    allowDuplicates = false,
    size = 'md',
    variant = 'primary',
    disabled = false,
    readOnly = false,
    wrapperClassName,
    className,
}: InputMultipleProps) {
    const reactId = React.useId();
    const inputId = id ?? name ?? `vibe-multiple-${reactId}`;
    const hasError = Boolean(error);
    const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;
    const describedBy = buildDescribedBy(inputId, { error, description, info });

    const [uncontrolled, setUncontrolled] = React.useState<string[]>(defaultValue);
    const [draft, setDraft] = React.useState('');
    const inputRef = React.useRef<HTMLInputElement | null>(null);
    const tags = value !== undefined ? value : uncontrolled;

    const commit = (next: string[]) => {
        if (value === undefined) setUncontrolled(next);
        onValueChange?.(next);
    };

    const addTag = (raw: string) => {
        if (disabled || readOnly) return;
        const clean = raw.trim();
        if (!clean) return;
        if (maxItems !== undefined && tags.length >= maxItems) return;
        if (!allowDuplicates && tags.includes(clean)) {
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
                description={description}
                descriptionId={description ? `${inputId}-description` : undefined}
            />
            {name ? <input type="hidden" name={name} value={tags.join(separator)} /> : null}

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
                {tags.map((tag, idx) => (
                    <span
                        key={`${tag}-${idx}`}
                        className={cn(
                            'vibe-badge inline-flex items-center gap-1 rounded-md border px-2 py-0.5 text-xs font-medium',
                            CHIP_COLORS[idx % CHIP_COLORS.length],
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
                                className="hover:text-destructive cursor-pointer leading-none"
                            >
                                ×
                            </button>
                        ) : null}
                    </span>
                ))}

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
                    onChange={(e) => {
                        const val = e.currentTarget.value;
                        if (val.includes(separator)) {
                            const parts = val.split(separator);
                            const last = parts.pop() ?? '';
                            const merged = [...tags];
                            for (const p of parts) {
                                const trimmed = p.trim();
                                if (trimmed && (allowDuplicates || !merged.includes(trimmed))) {
                                    if (maxItems === undefined || merged.length < maxItems) merged.push(trimmed);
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
            </div>

            <FieldMessage id={inputId} error={error} info={info} />
        </div>
    );
}
