import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import { ImageLightbox } from './Image';
import type { InputSize, InputVariant } from './Input';

export type TextareaPromptVariant = Extract<InputVariant, 'default' | 'primary' | 'outline' | 'filled'>;

export interface TextareaPromptProps
    extends Omit<React.TextareaHTMLAttributes<HTMLTextAreaElement>, 'onSubmit' | 'size'> {
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    size?: Extract<InputSize, 'sm' | 'md' | 'lg'>;
    variant?: TextareaPromptVariant;
    maxHeight?: string;
    showCount?: boolean;
    accept?: string;
    multiple?: boolean;
    maxFiles?: number;
    maxSize?: number | string;
    allowPaste?: boolean;
    allowDrop?: boolean;
    preview?: boolean;
    previewPosition?: 'top' | 'bottom';
    lightbox?: boolean;
    filesName?: string;
    showAttachButton?: boolean;
    attachLabel?: string;
    showPasteHint?: boolean;
    enterToSubmit?: boolean;
    showSubmitButton?: boolean;
    submitLabel?: string;
    stopLabel?: string;
    loading?: boolean;
    clearOnSubmit?: boolean;
    files?: File[];
    onFilesChange?: (files: File[]) => void;
    onValueChange?: (value: string) => void;
    onSubmitPrompt?: (payload: { value: string; files: File[] }) => void | Promise<void>;
    onStop?: () => void;
    header?: React.ReactNode;
    toolbarStart?: React.ReactNode;
    wrapperClassName?: string;
}

function parseBytes(maxSize?: number | string): number | null {
    if (maxSize === undefined || maxSize === null || maxSize === '') return null;
    if (typeof maxSize === 'number') return maxSize * 1024 * 1024;
    const raw = String(maxSize).trim().toUpperCase();
    const num = Number.parseFloat(raw);
    if (!Number.isFinite(num)) return null;
    if (raw.endsWith('GB')) return num * 1024 * 1024 * 1024;
    if (raw.endsWith('KB')) return num * 1024;
    if (raw.endsWith('B') && !raw.endsWith('MB')) return num;
    return num * 1024 * 1024;
}

export function TextareaPrompt({
    id,
    name,
    label,
    description,
    info,
    error,
    errorName,
    value,
    defaultValue = '',
    onChange,
    onValueChange,
    onSubmitPrompt,
    onStop,
    placeholder = 'Ask anything or paste files...',
    rows = 2,
    maxHeight = '12rem',
    size = 'md',
    variant = 'primary',
    showCount = false,
    maxLength,
    accept,
    multiple = true,
    maxFiles = 10,
    maxSize = '10MB',
    allowPaste = true,
    allowDrop = true,
    preview = true,
    previewPosition = 'top',
    lightbox = true,
    filesName,
    showAttachButton = true,
    attachLabel = 'Attach',
    showPasteHint = true,
    enterToSubmit = true,
    showSubmitButton = true,
    submitLabel = 'Send',
    stopLabel = 'Stop',
    loading = false,
    clearOnSubmit = false,
    files: filesProp,
    onFilesChange,
    disabled = false,
    readOnly = false,
    required = false,
    header,
    toolbarStart,
    wrapperClassName,
    className,
    ...props
}: TextareaPromptProps) {
    const reactId = React.useId();
    const promptId = id ?? name ?? `vibe-prompt-${reactId}`;
    const formError = useFieldError(errorName ?? name ?? '');

    const textareaRef = React.useRef<HTMLTextAreaElement | null>(null);
    const fileInputRef = React.useRef<HTMLInputElement | null>(null);

    const [uncontrolledText, setUncontrolledText] = React.useState(String(defaultValue ?? ''));
    const [uncontrolledFiles, setUncontrolledFiles] = React.useState<File[]>([]);
    const [previews, setPreviews] = React.useState<string[]>([]);
    const [dragging, setDragging] = React.useState(false);
    const [clientError, setClientError] = React.useState<string | null>(null);
    const [lightboxFile, setLightboxFile] = React.useState<{ src: string; alt: string } | null>(null);

    const isControlledText = value !== undefined;
    const currentText = isControlledText ? String(value) : uncontrolledText;
    const isControlledFiles = filesProp !== undefined;
    const currentFiles = isControlledFiles ? filesProp : uncontrolledFiles;

    const resolvedError = error !== undefined ? error : clientError ?? formError;
    const hasError = Boolean(resolvedError);
    const describedBy = buildDescribedBy(promptId, { error: resolvedError, description, info });
    const maxBytes = parseBytes(maxSize);

    React.useEffect(() => {
        if (!preview || typeof URL === 'undefined') {
            setPreviews([]);
            return;
        }
        const urls = currentFiles.map((f) => (f.type.startsWith('image/') ? URL.createObjectURL(f) : ''));
        setPreviews(urls);
        return () => {
            urls.forEach((u) => {
                if (u) URL.revokeObjectURL(u);
            });
        };
    }, [currentFiles, preview]);

    const addFiles = React.useCallback(
        (incoming: FileList | File[]) => {
            if (disabled || readOnly) return;
            let list = Array.from(incoming);
            let rejected: string | null = null;
            if (maxBytes !== null) {
                const oversized = list.filter((f) => f.size > maxBytes);
                if (oversized.length > 0) {
                    rejected = `File exceeds max size (${typeof maxSize === 'number' ? `${maxSize}MB` : maxSize}).`;
                    list = list.filter((f) => f.size <= maxBytes);
                }
            }
            const merged = multiple ? [...currentFiles, ...list] : list.slice(0, 1);
            const bounded =
                maxFiles && merged.length > maxFiles
                    ? ((rejected = `Maximum ${maxFiles} attachments allowed.`), merged.slice(0, maxFiles))
                    : merged;
            setClientError(rejected);
            if (!isControlledFiles) setUncontrolledFiles(bounded);
            onFilesChange?.(bounded);
        },
        [currentFiles, disabled, isControlledFiles, maxBytes, maxFiles, maxSize, multiple, onFilesChange, readOnly],
    );

    const removeFile = (idx: number) => {
        const next = currentFiles.filter((_, i) => i !== idx);
        setClientError(null);
        if (!isControlledFiles) setUncontrolledFiles(next);
        onFilesChange?.(next);
    };

    const syncHeight = (el: HTMLTextAreaElement | null) => {
        if (!el) return;
        el.style.height = 'auto';
        el.style.height = `${el.scrollHeight}px`;
    };

    const submit = async () => {
        if (disabled || readOnly || loading) return;
        if (!currentText.trim() && currentFiles.length === 0) return;
        const payload = { value: currentText, files: currentFiles };
        await onSubmitPrompt?.(payload);
        if (clearOnSubmit) {
            if (!isControlledText) setUncontrolledText('');
            if (!isControlledFiles) setUncontrolledFiles([]);
            onValueChange?.('');
            onFilesChange?.([]);
            if (textareaRef.current) textareaRef.current.style.height = 'auto';
        }
    };

    const variantClasses: Record<TextareaPromptVariant, string> = {
        default: 'bg-background border-input focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 shadow-2xs',
        primary: 'bg-background border-input focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 shadow-2xs',
        outline: 'bg-background border-input focus-within:border-ring focus-within:ring-2 focus-within:ring-ring/20 shadow-2xs',
        filled: 'bg-muted/60 border-transparent focus-within:bg-background focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
    };

    const attachmentBar =
        currentFiles.length > 0 ? (
            <div className="flex flex-wrap gap-2 px-3 py-2 border-border/60 bg-muted/20">
                {currentFiles.map((file, idx) => (
                    <div
                        key={`${file.name}-${idx}`}
                        className="inline-flex items-center gap-1.5 rounded-lg border border-border bg-background px-2 py-1 text-xs shadow-2xs"
                    >
                        {previews[idx] ? (
                            lightbox ? (
                                <button
                                    type="button"
                                    aria-label={`Preview ${file.name}`}
                                    onClick={() => setLightboxFile({ src: previews[idx], alt: file.name })}
                                    className="rounded overflow-hidden cursor-zoom-in shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                >
                                    <img src={previews[idx]} alt={file.name} className="size-6 object-cover" />
                                </button>
                            ) : (
                                <img src={previews[idx]} alt={file.name} className="size-5 rounded object-cover shrink-0" />
                            )
                        ) : null}
                        <span className="max-w-36 truncate font-medium text-foreground">{file.name}</span>
                        {!disabled && !readOnly ? (
                            <button
                                type="button"
                                aria-label={`Remove ${file.name}`}
                                onClick={() => removeFile(idx)}
                                className="inline-flex size-4 items-center justify-center rounded-xs text-muted-foreground hover:text-destructive cursor-pointer"
                            >
                                <svg className="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.25" aria-hidden="true">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M18 6 6 18M6 6l12 12" />
                                </svg>
                            </button>
                        ) : null}
                    </div>
                ))}
            </div>
        ) : null;

    return (
        <div className={cn('vibe-textarea-prompt w-full space-y-1.5', wrapperClassName)}>
            <FieldLabel
                htmlFor={promptId}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${promptId}-description` : undefined}
            />

            <input
                ref={fileInputRef}
                type="file"
                name={filesName}
                accept={accept}
                multiple={multiple}
                disabled={disabled || readOnly}
                onChange={(e) => {
                    if (e.currentTarget.files) addFiles(e.currentTarget.files);
                    if (!filesName) e.currentTarget.value = '';
                }}
                className="sr-only"
            />

            <div
                onDragOver={(e) => {
                    if (!allowDrop || disabled || readOnly) return;
                    e.preventDefault();
                    setDragging(true);
                }}
                onDragLeave={() => setDragging(false)}
                onDrop={(e) => {
                    if (!allowDrop || disabled || readOnly) return;
                    e.preventDefault();
                    setDragging(false);
                    if (e.dataTransfer.files?.length) addFiles(e.dataTransfer.files);
                }}
                className={cn(
                    'vibe-prompt-composer border transition-colors overflow-hidden',
                    size === 'sm' && 'vibe-prompt-sm',
                    hasError ? 'border-destructive ring-2 ring-destructive/15' : variantClasses[variant],
                    dragging && 'border-primary ring-2 ring-primary/25 bg-primary/5',
                    disabled && 'opacity-50 pointer-events-none',
                    className,
                )}
            >
                {header ? (
                    <div className="flex flex-wrap items-center justify-between gap-2 px-3.5 py-2 border-b border-border/50 bg-muted/20 text-xs">
                        {header}
                    </div>
                ) : null}

                {previewPosition === 'top' && attachmentBar}

                <textarea
                    ref={textareaRef}
                    id={promptId}
                    name={name}
                    rows={rows}
                    required={required}
                    maxLength={maxLength}
                    disabled={disabled}
                    readOnly={readOnly}
                    placeholder={placeholder}
                    value={currentText}
                    aria-invalid={hasError ? 'true' : 'false'}
                    aria-describedby={describedBy}
                    style={{ maxHeight }}
                    onPaste={(e) => {
                        if (!allowPaste || disabled || readOnly) return;
                        const items = Array.from(e.clipboardData?.files ?? []);
                        if (items.length > 0) addFiles(items);
                    }}
                    onChange={(e) => {
                        const next = e.currentTarget.value;
                        if (!isControlledText) setUncontrolledText(next);
                        onValueChange?.(next);
                        onChange?.(e);
                        syncHeight(e.currentTarget);
                    }}
                    onKeyDown={(e) => {
                        if (
                            enterToSubmit &&
                            e.key === 'Enter' &&
                            !e.shiftKey &&
                            !e.nativeEvent.isComposing
                        ) {
                            e.preventDefault();
                            void submit();
                        }
                    }}
                    className={cn(
                        'block w-full resize-none bg-transparent border-0 px-3.5 pt-3 pb-2 text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-0 overflow-y-auto',
                        size === 'sm' ? 'text-xs' : size === 'lg' ? 'text-base' : 'text-sm',
                    )}
                    {...props}
                />

                {previewPosition === 'bottom' && attachmentBar}

                <div className="flex items-center justify-between gap-2 px-3 py-2 border-t border-border/50 bg-muted/15">
                    <div className="flex items-center gap-2">
                        {toolbarStart}
                        {showAttachButton && (
                            <button
                                type="button"
                                disabled={disabled || readOnly}
                                onClick={() => fileInputRef.current?.click()}
                                className="inline-flex items-center gap-1.5 rounded-lg px-2 py-1 text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted transition-colors cursor-pointer"
                            >
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                                </svg>
                                <span>{attachLabel}</span>
                            </button>
                        )}
                        {showPasteHint && allowPaste && (
                            <span className="hidden sm:inline text-[11px] text-muted-foreground">
                                Enter to send · Shift+Enter newline
                            </span>
                        )}
                    </div>

                    <div className="flex items-center gap-2">
                        {showCount && maxLength && (
                            <span className="text-[11px] font-mono text-muted-foreground tabular-nums">
                                {currentText.length}/{maxLength}
                            </span>
                        )}

                        {loading ? (
                            <button
                                type="button"
                                onClick={onStop}
                                className="inline-flex items-center gap-1.5 rounded-lg bg-secondary text-secondary-foreground px-3 py-1.5 text-xs font-medium hover:bg-secondary/80 cursor-pointer"
                            >
                                <span className="size-2.5 rounded-xs bg-current" aria-hidden="true" />
                                <span>{stopLabel}</span>
                            </button>
                        ) : showSubmitButton ? (
                            <button
                                type="button"
                                disabled={disabled || readOnly || (!currentText.trim() && currentFiles.length === 0)}
                                onClick={() => void submit()}
                                className="inline-flex items-center gap-1.5 rounded-lg bg-primary text-primary-foreground px-3 py-1.5 text-xs font-medium hover:bg-primary/90 disabled:opacity-45 disabled:pointer-events-none cursor-pointer"
                            >
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="m5 12 7-7 7 7" />
                                    <path d="M12 19V5" />
                                </svg>
                                <span>{submitLabel}</span>
                            </button>
                        ) : null}
                    </div>
                </div>
            </div>

            <FieldMessage id={promptId} error={resolvedError} info={info} />
            {lightbox && lightboxFile ? (
                <ImageLightbox
                    open={Boolean(lightboxFile)}
                    onOpenChange={(open) => {
                        if (!open) setLightboxFile(null);
                    }}
                    src={lightboxFile.src}
                    alt={lightboxFile.alt}
                />
            ) : null}
        </div>
    );
}
