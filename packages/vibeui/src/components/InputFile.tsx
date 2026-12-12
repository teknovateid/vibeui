import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import {
    INPUT_SIZE_CONFIG,
    getFieldAnimationClass,
    type InputAnimation,
    type InputSize,
} from './Input';

export type InputFileVariant = 'default' | 'dropzone' | 'avatar' | 'logo';
export type InputFileAspect = 'auto' | 'horizontal' | 'square' | 'video';

export interface InputFileProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    variant?: InputFileVariant;
    size?: InputSize;
    aspectRatio?: InputFileAspect;
    accept?: string;
    multiple?: boolean;
    maxFiles?: number;
    maxSize?: number | string; // MB or '2MB' / '500KB'
    preview?: boolean;
    browseText?: string;
    dropText?: string;
    removeText?: string;
    hint?: string;
    placeholder?: string;
    icon?: React.ReactNode;
    animation?: InputAnimation;
    existingUrl?: string;
    onFilesChange?: (files: File[]) => void;
    onRemoveExisting?: () => void;
    disabled?: boolean;
    readOnly?: boolean;
    required?: boolean;
    wrapperClassName?: string;
    className?: string;
}

const ASPECT_CLASSES: Record<InputFileAspect, string> = {
    auto: '',
    horizontal: 'aspect-[3/1]',
    square: 'aspect-square max-w-44',
    video: 'aspect-video',
};

const DROP_PADDING: Record<InputSize, string> = {
    xs: 'p-3 text-xs',
    sm: 'p-4 text-xs',
    md: 'p-6 text-sm',
    lg: 'p-8 text-sm',
    xl: 'p-10 text-base',
};

function parseMaxSizeBytes(maxSize?: number | string): number | null {
    if (maxSize === undefined || maxSize === null || maxSize === '') return null;
    if (typeof maxSize === 'number') {
        return Number.isFinite(maxSize) && maxSize > 0 ? maxSize * 1024 * 1024 : null;
    }
    const raw = String(maxSize).trim().toUpperCase();
    const numeric = Number.parseFloat(raw);
    if (!Number.isFinite(numeric) || numeric <= 0) return null;
    if (raw.endsWith('GB')) return numeric * 1024 * 1024 * 1024;
    if (raw.endsWith('KB')) return numeric * 1024;
    if (raw.endsWith('B') && !raw.endsWith('MB')) return numeric;
    return numeric * 1024 * 1024;
}

function formatBytes(bytes: number): string {
    if (!bytes || bytes <= 0) return '0 B';
    const k = 1024;
    const units = ['B', 'KB', 'MB', 'GB'];
    const i = Math.min(Math.floor(Math.log(bytes) / Math.log(k)), units.length - 1);
    return `${Number.parseFloat((bytes / Math.pow(k, i)).toFixed(1))} ${units[i]}`;
}

export const InputFile = React.forwardRef<HTMLInputElement, InputFileProps>(function InputFile(
    {
        id,
        name,
        label,
        description,
        info,
        error,
        errorName,
        variant = 'default',
        size = 'md',
        aspectRatio = 'auto',
        accept,
        multiple = false,
        maxFiles,
        maxSize,
        preview = true,
        browseText = 'Choose file',
        dropText = 'Drop files here or click to browse',
        removeText = 'Remove',
        hint,
        placeholder = 'No file selected',
        icon,
        animation = false,
        existingUrl,
        onFilesChange,
        onRemoveExisting,
        disabled = false,
        readOnly = false,
        required = false,
        wrapperClassName,
        className,
    },
    ref,
) {
    const reactId = React.useId();
    const inputId = id ?? name ?? `vibe-file-${reactId}`;
    const formError = useFieldError(errorName ?? name ?? '');
    const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;
    const inputRef = React.useRef<HTMLInputElement | null>(null);
    const setRefs = React.useCallback(
        (node: HTMLInputElement | null) => {
            inputRef.current = node;
            if (typeof ref === 'function') {
                ref(node);
            } else if (ref) {
                ref.current = node;
            }
        },
        [ref],
    );

    const [files, setFiles] = React.useState<File[]>([]);
    const [dragging, setDragging] = React.useState(false);
    const [previews, setPreviews] = React.useState<string[]>([]);
    const [clientError, setClientError] = React.useState<string | null>(null);
    const [statusMessage, setStatusMessage] = React.useState('');
    const [clearedExisting, setClearedExisting] = React.useState(false);

    const resolvedError = error !== undefined ? error : clientError ?? formError;
    const hasError = Boolean(resolvedError);
    const describedBy = buildDescribedBy(inputId, { error: resolvedError, description, info });
    const maxSizeBytes = parseMaxSizeBytes(maxSize);

    const announce = React.useCallback((message: string) => {
        setStatusMessage('');
        window.setTimeout(() => setStatusMessage(message), 20);
    }, []);

    React.useEffect(() => {
        if (!preview || typeof URL === 'undefined') {
            setPreviews([]);
            return;
        }
        const urls = files.map((file) => (file.type.startsWith('image/') ? URL.createObjectURL(file) : ''));
        setPreviews(urls);
        return () => {
            urls.forEach((u) => {
                if (u) URL.revokeObjectURL(u);
            });
        };
    }, [files, preview]);

    const syncInputFiles = (nextFiles: File[]) => {
        if (!inputRef.current || typeof DataTransfer === 'undefined') return;
        try {
            const dt = new DataTransfer();
            nextFiles.forEach((f) => dt.items.add(f));
            inputRef.current.files = dt.files;
        } catch {
            // jsdom fallback
        }
    };

    const acceptFiles = (incoming: FileList | null) => {
        if (!incoming || disabled || readOnly) return;
        let next = Array.from(incoming);
        let rejectedMsg: string | null = null;

        if (maxSizeBytes !== null) {
            const oversized = next.filter((f) => f.size > maxSizeBytes);
            if (oversized.length > 0) {
                rejectedMsg = `File exceeds maximum allowed size (${typeof maxSize === 'number' ? `${maxSize} MB` : maxSize}).`;
                next = next.filter((f) => f.size <= maxSizeBytes);
            }
        }

        const combined = multiple ? [...files, ...next] : next.slice(0, 1);
        const bounded =
            maxFiles !== undefined && combined.length > maxFiles
                ? ((rejectedMsg = `Maximum ${maxFiles} files allowed.`), combined.slice(0, maxFiles))
                : combined;

        setClientError(rejectedMsg);
        setClearedExisting(true);
        setFiles(bounded);
        syncInputFiles(bounded);
        onFilesChange?.(bounded);
        if (bounded.length > 0) {
            announce(
                bounded.length === 1
                    ? `Selected ${bounded[0].name}.`
                    : `${bounded.length} files selected.`,
            );
        }
    };

    const removeAt = (idx: number) => {
        if (disabled || readOnly) return;
        const removed = files[idx];
        const next = files.filter((_, i) => i !== idx);
        setClientError(null);
        setFiles(next);
        syncInputFiles(next);
        if (next.length === 0 && inputRef.current) {
            inputRef.current.value = '';
        }
        onFilesChange?.(next);
        if (removed) {
            announce(`Removed ${removed.name}.`);
        }
    };

    const clearAll = () => {
        if (disabled || readOnly) return;
        const hadExisting = Boolean(existingUrl) && !clearedExisting;
        setClientError(null);
        setClearedExisting(true);
        setFiles([]);
        syncInputFiles([]);
        if (inputRef.current) {
            inputRef.current.value = '';
        }
        if (hadExisting) {
            onRemoveExisting?.();
        }
        onFilesChange?.([]);
        announce('Cleared selected files.');
    };

    const firstPreview = previews.find(Boolean) ?? (clearedExisting ? undefined : existingUrl);
    const showVisualPreview =
        Boolean(firstPreview) &&
        preview &&
        (variant === 'avatar' || variant === 'logo' || (variant === 'dropzone' && !multiple));
    const maxHintLabel = maxSizeBytes !== null ? (typeof maxSize === 'number' ? `${maxSize} MB` : String(maxSize)) : null;
    const resolvedHint =
        hint ??
        ([accept, maxHintLabel ? `Max ${maxHintLabel}` : null]
            .filter(Boolean)
            .join(' · ') || undefined);
    const animClass = getFieldAnimationClass(animation, hasError);

    const logoClasses =
        aspectRatio === 'square'
            ? size === 'sm' || size === 'xs'
                ? 'size-20'
                : size === 'lg' || size === 'xl'
                  ? 'size-32'
                  : 'size-24 sm:size-28'
            : aspectRatio === 'video'
              ? size === 'sm' || size === 'xs'
                  ? 'w-36 h-20'
                  : size === 'lg' || size === 'xl'
                    ? 'w-56 h-32'
                    : 'w-48 h-28 sm:w-56 sm:h-32'
              : size === 'sm' || size === 'xs'
                ? 'w-36 h-14'
                : size === 'lg' || size === 'xl'
                  ? 'w-64 h-24'
                  : 'w-48 h-18 sm:w-56 sm:h-20';

    const avatarClasses =
        size === 'sm' || size === 'xs'
            ? 'size-16'
            : size === 'lg' || size === 'xl'
              ? 'size-28 sm:size-32'
              : 'size-20 sm:size-24';

    return (
        <div className={cn('vibe-input-file w-full', wrapperClassName)}>
            <FieldLabel
                htmlFor={inputId}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${inputId}-description` : undefined}
            />

            <input
                ref={setRefs}
                id={inputId}
                name={name}
                type="file"
                accept={accept}
                multiple={multiple}
                disabled={disabled}
                required={required && files.length === 0 && !firstPreview}
                aria-invalid={hasError ? 'true' : 'false'}
                aria-describedby={describedBy}
                onChange={(e) => acceptFiles(e.currentTarget.files)}
                className="sr-only"
            />

            {variant === 'default' ? (
                <div
                    className={cn(
                        'vibe-input-control vibe-input-file-control flex items-center justify-between gap-2 border px-2 transition-colors',
                        sc.heightText,
                        sc.radius,
                        hasError ? 'border-destructive ring-2 ring-destructive/20' : 'border-input bg-background',
                        disabled && 'opacity-50 pointer-events-none bg-muted/40 cursor-not-allowed',
                        !disabled && readOnly && 'bg-muted/20 cursor-default',
                        animClass,
                        className,
                    )}
                >
                    <button
                        type="button"
                        disabled={disabled || readOnly}
                        aria-label={label ? `${browseText}: ${label}` : browseText}
                        onClick={() => inputRef.current?.click()}
                        className="rounded-md bg-muted px-2.5 py-1 text-xs font-medium text-foreground hover:bg-muted/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer shrink-0 disabled:opacity-50 disabled:pointer-events-none"
                    >
                        {browseText}
                    </button>
                    <span className="flex-1 truncate text-xs text-muted-foreground">
                        {files.length > 0 ? files.map((f) => f.name).join(', ') : placeholder}
                    </span>
                    {files.length > 0 && !disabled && !readOnly ? (
                        <button
                            type="button"
                            onClick={clearAll}
                            disabled={disabled || readOnly}
                            aria-label={removeText === 'Remove' ? 'Clear selected files' : removeText}
                            title={removeText}
                            className="inline-flex size-6 items-center justify-center rounded-sm text-muted-foreground hover:text-destructive hover:bg-muted/60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer shrink-0"
                        >
                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M18 6 6 18M6 6l12 12" />
                            </svg>
                        </button>
                    ) : null}
                </div>
            ) : (
                <div className="relative inline-flex w-full">
                    <button
                        type="button"
                        disabled={disabled || readOnly}
                        aria-label={label ? `${browseText}: ${label}` : browseText}
                        onClick={() => inputRef.current?.click()}
                        onDragOver={(e) => {
                            e.preventDefault();
                            if (!disabled && !readOnly) setDragging(true);
                        }}
                        onDragLeave={() => setDragging(false)}
                        onDrop={(e) => {
                            e.preventDefault();
                            setDragging(false);
                            acceptFiles(e.dataTransfer.files);
                        }}
                        className={cn(
                            'flex flex-col items-center justify-center gap-2 border-2 border-dashed text-center transition-all cursor-pointer bg-muted/20 hover:bg-muted/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring overflow-hidden',
                            variant === 'avatar'
                                ? cn('vibe-input-file-avatar rounded-full p-2', avatarClasses)
                                : variant === 'logo'
                                    ? cn('vibe-input-file-cover rounded-xl p-2', logoClasses)
                                    : cn('vibe-input-file-dropzone w-full rounded-xl', DROP_PADDING[size] ?? DROP_PADDING.md, ASPECT_CLASSES[aspectRatio]),
                            animClass,
                            dragging && 'border-primary bg-primary/5',
                            hasError ? 'border-destructive' : 'border-border',
                            disabled && 'opacity-50 pointer-events-none cursor-not-allowed',
                            !disabled && readOnly && 'bg-muted/20 cursor-default',
                            className,
                        )}
                    >
                        {showVisualPreview && firstPreview ? (
                            <img
                                src={firstPreview}
                                alt="Preview"
                                className={cn(
                                    'size-full object-cover',
                                    variant === 'avatar'
                                        ? 'rounded-full'
                                        : variant === 'logo'
                                            ? 'rounded-lg object-contain'
                                            : 'max-h-56 rounded-lg object-contain',
                                )}
                            />
                        ) : variant === 'avatar' ? (
                            icon ?? (
                                <div className="size-full flex items-center justify-center bg-muted text-muted-foreground/50 rounded-full">
                                    <svg className="size-2/5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 2c-5.33 0-8 2.67-8 4v1h16v-1c0-1.33-2.67-4-8-4Z" />
                                    </svg>
                                </div>
                            )
                        ) : (
                            <>
                                {icon ?? (
                                    <svg className="size-6 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                                        <path d="M12 16V4m0 0-4 4m4-4 4 4" strokeLinecap="round" strokeLinejoin="round" />
                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" strokeLinecap="round" />
                                    </svg>
                                )}
                                <span className="font-medium text-foreground text-xs">{dropText}</span>
                                {resolvedHint ? (
                                    <span className="text-[11px] text-muted-foreground">{resolvedHint}</span>
                                ) : null}
                            </>
                        )}
                    </button>

                    {showVisualPreview && !disabled && !readOnly ? (
                        <button
                            type="button"
                            aria-label={`${removeText} preview`}
                            title={removeText}
                            onClick={clearAll}
                            className="ml-2 self-start inline-flex size-7 items-center justify-center rounded-md border border-border bg-background text-muted-foreground hover:text-destructive hover:border-destructive/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer shrink-0"
                        >
                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M18 6 6 18M6 6l12 12" />
                            </svg>
                        </button>
                    ) : null}
                </div>
            )}

            {files.length > 0 && variant !== 'avatar' && variant !== 'logo' && (variant !== 'default' || (multiple && files.length > 1)) ? (
                <ul className="mt-2 space-y-1.5">
                    {files.map((file, idx) => (
                        <li
                            key={`${file.name}-${idx}`}
                            className="vibe-input-file-card group/card flex items-center justify-between gap-2 rounded-xl border border-border bg-background px-3 py-2 text-xs shadow-2xs hover:shadow-sm transition-shadow duration-150"
                        >
                            <div className="flex items-center gap-2 min-w-0">
                                {previews[idx] ? (
                                    <img src={previews[idx]} alt="" className="size-7 rounded object-cover shrink-0" />
                                ) : null}
                                <span className="truncate font-medium text-foreground">{file.name}</span>
                                <span className="text-muted-foreground shrink-0">
                                    {formatBytes(file.size)}
                                </span>
                            </div>
                            {!disabled && !readOnly ? (
                                <button
                                    type="button"
                                    onClick={() => removeAt(idx)}
                                    aria-label={`${removeText} ${file.name}`}
                                    title={removeText}
                                    className="inline-flex size-6 items-center justify-center rounded-sm text-muted-foreground hover:text-destructive hover:bg-muted/60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer shrink-0"
                                >
                                    <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M18 6 6 18M6 6l12 12" />
                                    </svg>
                                </button>
                            ) : null}
                        </li>
                    ))}
                </ul>
            ) : null}

            <p role="status" aria-live="polite" className="sr-only">
                {statusMessage}
            </p>

            <FieldMessage id={inputId} error={resolvedError} info={info} />
        </div>
    );
});
