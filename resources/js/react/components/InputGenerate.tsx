import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { INPUT_SIZE_CONFIG, getInputVariantClasses, type InputSize, type InputVariant } from './Input';

export type InputGenerateMode = 'random' | 'uuid' | 'pattern' | 'slug' | 'none';
export type InputGenerateCharset =
    | 'alphanumeric'
    | 'numeric'
    | 'alphabetic'
    | 'uppercase'
    | 'lowercase'
    | 'hex'
    | string;

export interface InputGenerateProps
    extends Omit<React.InputHTMLAttributes<HTMLInputElement>, 'size' | 'value' | 'defaultValue' | 'prefix'> {
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    value?: string;
    defaultValue?: string;
    onValueChange?: (value: string) => void;
    onGenerate?: (value: string) => void;
    generator?: InputGenerateMode;
    length?: number;
    charset?: InputGenerateCharset;
    pattern?: string;
    prefix?: string;
    suffix?: string;
    separator?: string;
    chunk?: number;
    uppercase?: boolean;
    copyable?: boolean;
    size?: InputSize;
    variant?: InputVariant;
    wrapperClassName?: string;
}

const CHARSETS: Record<string, string> = {
    alphanumeric: 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789',
    numeric: '0123456789',
    alphabetic: 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz',
    uppercase: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
    lowercase: 'abcdefghijklmnopqrstuvwxyz0123456789',
    hex: '0123456789abcdef',
};

function randomIndex(max: number): number {
    if (typeof crypto !== 'undefined' && typeof crypto.getRandomValues === 'function') {
        const arr = new Uint32Array(1);
        crypto.getRandomValues(arr);
        return arr[0] % max;
    }
    return Math.floor(Math.random() * max);
}

function buildGeneratedValue(opts: {
    generator: InputGenerateMode;
    length: number;
    charset: string;
    pattern?: string;
    prefix?: string;
    suffix?: string;
    separator?: string;
    chunk?: number;
    uppercase: boolean;
}): string {
    if (opts.generator === 'uuid') {
        if (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function') {
            return opts.uppercase ? crypto.randomUUID().toUpperCase() : crypto.randomUUID();
        }
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (c) => {
            const r = randomIndex(16);
            const v = c === 'x' ? r : (r & 0x3) | 0x8;
            return v.toString(16);
        });
    }

    let core = '';
    if (opts.generator === 'pattern' && opts.pattern) {
        const letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        const digits = '0123456789';
        const alnum = CHARSETS.uppercase;
        core = opts.pattern
            .split('')
            .map((ch) => {
                if (ch === '#') return digits[randomIndex(digits.length)];
                if (ch === '@') return letters[randomIndex(letters.length)];
                if (ch === '*') return alnum[randomIndex(alnum.length)];
                return ch;
            })
            .join('');
    } else if (opts.generator === 'slug') {
        const pool = CHARSETS.lowercase;
        const left = Array.from({ length: 4 }, () => pool[randomIndex(pool.length)]).join('');
        const right = Array.from({ length: Math.max(4, opts.length - 4) }, () => pool[randomIndex(pool.length)]).join('');
        core = `${left}-${right}`;
    } else {
        const pool = CHARSETS[opts.charset] ?? opts.charset;
        core = Array.from({ length: opts.length }, () => pool[randomIndex(pool.length)]).join('');
        if (opts.chunk && opts.chunk > 0 && opts.separator) {
            const parts: string[] = [];
            for (let i = 0; i < core.length; i += opts.chunk) {
                parts.push(core.slice(i, i + opts.chunk));
            }
            core = parts.join(opts.separator);
        }
    }

    if (opts.uppercase && opts.generator !== 'slug') {
        core = core.toUpperCase();
    }
    return `${opts.prefix ?? ''}${core}${opts.suffix ?? ''}`;
}

export function InputGenerate({
    id,
    name,
    label,
    description,
    info,
    error,
    value,
    defaultValue = '',
    onValueChange,
    onGenerate,
    generator = 'random',
    length = 10,
    charset = 'uppercase',
    pattern,
    prefix,
    suffix,
    separator = '-',
    chunk,
    uppercase = true,
    copyable = true,
    size = 'md',
    variant = 'primary',
    disabled = false,
    readOnly = false,
    wrapperClassName,
    className,
    ...props
}: InputGenerateProps) {
    const reactId = React.useId();
    const inputId = id ?? name ?? `vibe-generate-${reactId}`;
    const hasError = Boolean(error);
    const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;
    const describedBy = buildDescribedBy(inputId, { error, description, info });

    const [uncontrolled, setUncontrolled] = React.useState(defaultValue);
    const [copied, setCopied] = React.useState(false);
    const current = value !== undefined ? value : uncontrolled;

    const triggerGenerate = () => {
        if (disabled || readOnly || generator === 'none') return;
        const generated = buildGeneratedValue({
            generator,
            length,
            charset,
            pattern,
            prefix,
            suffix,
            separator,
            chunk,
            uppercase,
        });
        if (value === undefined) setUncontrolled(generated);
        onValueChange?.(generated);
        onGenerate?.(generated);
    };

    const handleCopy = () => {
        if (!current || typeof navigator === 'undefined' || !navigator.clipboard) return;
        navigator.clipboard.writeText(current).then(() => {
            setCopied(true);
            window.setTimeout(() => setCopied(false), 1800);
        }).catch(() => {});
    };

    return (
        <div className={cn('vibe-input-generate w-full', wrapperClassName)}>
            <FieldLabel
                htmlFor={inputId}
                label={label}
                description={description}
                descriptionId={description ? `${inputId}-description` : undefined}
            />

            <div
                className={cn(
                    'vibe-input-control relative w-full flex items-center overflow-hidden transition-colors duration-150',
                    variant === 'flush' ? `${sc.heightText} rounded-none` : `${sc.heightText} ${sc.radius}`,
                    getInputVariantClasses(variant, hasError),
                    disabled && 'opacity-50 pointer-events-none bg-muted/40',
                    className,
                )}
            >
                <input
                    {...props}
                    id={inputId}
                    name={name}
                    type="text"
                    value={current}
                    disabled={disabled}
                    readOnly={readOnly}
                    aria-invalid={hasError ? 'true' : 'false'}
                    aria-describedby={describedBy}
                    onChange={(e) => {
                        const next = e.currentTarget.value;
                        if (value === undefined) setUncontrolled(next);
                        onValueChange?.(next);
                    }}
                    className={cn(
                        'w-full flex-1 min-w-0 h-full bg-transparent border-0 font-mono focus:outline-none focus:ring-0',
                        sc.plDefault,
                        sc.inputFont,
                    )}
                />

                <div className={cn('flex items-center gap-1 shrink-0', sc.trailingPad)}>
                    {copyable ? (
                        <button
                            type="button"
                            onClick={handleCopy}
                            aria-label={copied ? 'Copied' : 'Copy generated value'}
                            className="inline-flex size-6 items-center justify-center rounded-md text-muted-foreground hover:text-foreground hover:bg-muted cursor-pointer"
                        >
                            {copied ? (
                                <svg className="size-3.5 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                    <path d="M5 13l4 4L19 7" />
                                </svg>
                            ) : (
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                    <rect x="9" y="9" width="13" height="13" rx="2" />
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                                </svg>
                            )}
                        </button>
                    ) : null}

                    {generator !== 'none' ? (
                        <button
                            type="button"
                            onClick={triggerGenerate}
                            disabled={disabled || readOnly}
                            aria-label="Generate code"
                            className="inline-flex items-center gap-1 rounded-md bg-muted px-2 py-1 text-xs font-medium text-foreground hover:bg-muted/80 cursor-pointer"
                        >
                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                <path d="M3 3v5h5" />
                                <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
                                <path d="M16 16h5v5" />
                            </svg>
                            <span className="hidden sm:inline">Generate</span>
                        </button>
                    ) : null}
                </div>
            </div>

            <FieldMessage id={inputId} error={error} info={info} />
        </div>
    );
}
