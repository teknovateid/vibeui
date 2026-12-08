import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { INPUT_SIZE_CONFIG, type InputSize } from './Input';

export type InputFileVariant = 'default' | 'dropzone' | 'avatar' | 'logo';
export type InputFileAspect = 'auto' | 'horizontal' | 'square' | 'video';

export interface InputFileProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    variant?: InputFileVariant;
    size?: InputSize;
    aspectRatio?: InputFileAspect;
    accept?: string;
    multiple?: boolean;
    maxFiles?: number;
    maxSize?: number; // MB
    preview?: boolean;
    browseText?: string;
    dropText?: string;
    existingUrl?: string;
    onFilesChange?: (files: File[]) => void;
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

export function InputFile({
    id,
    name,
    label,
    description,
    info,
    error,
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
    existingUrl,
    onFilesChange,
    disabled = false,
    readOnly = false,
    required = false,
    wrapperClassName,
    className,
}: InputFileProps) {
    const reactId = React.useId();
    const inputId = id ?? name ?? `vibe-file-${reactId}`;
    const hasError = Boolean(error);
    const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;
    const describedBy = buildDescribedBy(inputId, { error, description, info });
    const inputRef = React.useRef<HTMLInputElement | null>(null);

    const [files, setFiles] = React.useState<File[]>([]);
    const [dragging, setDragging] = React.useState(false);
    const [previews, setPreviews] = React.useState<string[]>([]);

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

    const acceptFiles = (incoming: FileList | null) => {
        if (!incoming || disabled || readOnly) return;
        let next = Array.from(incoming);
        if (maxSize !== undefined) {
            next = next.filter((f) => f.size <= maxSize * 1024 * 1024);
        }
        const combined = multiple ? [...files, ...next] : next.slice(0, 1);
        const bounded = maxFiles !== undefined ? combined.slice(0, maxFiles) : combined;
        setFiles(bounded);
        onFilesChange?.(bounded);
    };

    const removeAt = (idx: number) => {
        const next = files.filter((_, i) => i !== idx);
        setFiles(next);
        onFilesChange?.(next);
    };

    const firstPreview = previews.find(Boolean) ?? existingUrl;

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
                ref={inputRef}
                id={inputId}
                name={name}
                type="file"
                accept={accept}
                multiple={multiple}
                disabled={disabled}
                required={required && files.length === 0}
                aria-invalid={hasError ? 'true' : 'false'}
                aria-describedby={describedBy}
                onChange={(e) => acceptFiles(e.currentTarget.files)}
                className="sr-only"
            />

            {variant === 'default' ? (
                <div
                    className={cn(
                        'vibe-input-control flex items-center justify-between gap-2 border px-2 transition-colors',
                        sc.heightText,
                        sc.radius,
                        hasError ? 'border-destructive' : 'border-input bg-background',
                        disabled && 'opacity-50 pointer-events-none',
                        className,
                    )}
                >
                    <button
                        type="button"
                        disabled={disabled || readOnly}
                        onClick={() => inputRef.current?.click()}
                        className="rounded-md bg-muted px-2.5 py-1 text-xs font-medium text-foreground hover:bg-muted/80 cursor-pointer shrink-0"
                    >
                        {browseText}
                    </button>
                    <span className="flex-1 truncate text-xs text-muted-foreground">
                        {files.length > 0 ? files.map((f) => f.name).join(', ') : 'No file selected'}
                    </span>
                    {files.length > 0 ? (
                        <button
                            type="button"
                            onClick={() => removeAt(0)}
                            aria-label="Clear selected files"
                            className="text-xs text-muted-foreground hover:text-destructive cursor-pointer px-1"
                        >
                            ×
                        </button>
                    ) : null}
                </div>
            ) : (
                <button
                    type="button"
                    disabled={disabled || readOnly}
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
                        'w-full flex flex-col items-center justify-center gap-2 border-2 border-dashed text-center transition-colors cursor-pointer bg-muted/20 hover:bg-muted/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                        variant === 'avatar' ? 'size-28 rounded-full p-2' : cn('rounded-xl', DROP_PADDING[size] ?? DROP_PADDING.md, ASPECT_CLASSES[aspectRatio]),
                        dragging && 'border-primary bg-primary/5',
                        hasError ? 'border-destructive' : 'border-border',
                        disabled && 'opacity-50 pointer-events-none',
                        className,
                    )}
                >
                    {firstPreview && (variant === 'avatar' || variant === 'logo') ? (
                        <img
                            src={firstPreview}
                            alt="Preview"
                            className={cn('size-full object-cover', variant === 'avatar' ? 'rounded-full' : 'rounded-lg max-h-24 w-auto')}
                        />
                    ) : (
                        <>
                            <svg className="size-6 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                                <path d="M12 16V4m0 0-4 4m4-4 4 4" strokeLinecap="round" strokeLinejoin="round" />
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" strokeLinecap="round" />
                            </svg>
                            <span className="font-medium text-foreground">{dropText}</span>
                            {accept || maxSize ? (
                                <span className="text-xs text-muted-foreground">
                                    {[accept, maxSize ? `Max ${maxSize} MB` : null].filter(Boolean).join(' · ')}
                                </span>
                            ) : null}
                        </>
                    )}
                </button>
            )}

            {files.length > 0 && variant !== 'default' ? (
                <ul className="mt-2 space-y-1.5">
                    {files.map((file, idx) => (
                        <li
                            key={`${file.name}-${idx}`}
                            className="flex items-center justify-between gap-2 rounded-lg border border-border bg-card px-3 py-1.5 text-xs"
                        >
                            <div className="flex items-center gap-2 min-w-0">
                                {previews[idx] ? (
                                    <img src={previews[idx]} alt="" className="size-7 rounded object-cover shrink-0" />
                                ) : null}
                                <span className="truncate font-medium text-foreground">{file.name}</span>
                                <span className="text-muted-foreground shrink-0">
                                    {(file.size / 1024).toFixed(0)} KB
                                </span>
                            </div>
                            <button
                                type="button"
                                onClick={() => removeAt(idx)}
                                aria-label={`Remove ${file.name}`}
                                className="text-muted-foreground hover:text-destructive cursor-pointer px-1"
                            >
                                ×
                            </button>
                        </li>
                    ))}
                </ul>
            ) : null}

            <FieldMessage id={inputId} error={error} info={info} />
        </div>
    );
}
