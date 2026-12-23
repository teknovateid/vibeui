import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage } from './Field';
import { useFieldError } from './Form';

export type FilepondVariant = 'default' | 'compact' | 'avatar';
export type FilepondSize = 'sm' | 'md' | 'lg';
export type FilepondDragHandle = 'visible' | 'hover' | 'hidden';
export type FilepondIcon = 'cloud' | 'upload' | 'folder' | 'none' | React.ReactNode;

export interface FilepondExistingFile {
    source?: string;
    url?: string;
    key?: string;
    name?: string;
    size?: number;
    type?: string;
}

export interface FilepondItem {
    id: string;
    name: string;
    size: number;
    type: string;
    file?: File;
    source?: string;
    previewUrl?: string;
    isImage: boolean;
    status: 'idle' | 'uploading' | 'done' | 'error';
    progress: number;
    serverKey?: string;
    errorMessage?: string;
}

export interface FilepondProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'onChange' | 'onError'> {
    label?: React.ReactNode;
    id?: string;
    name?: string;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    wrapperClass?: string;
    title?: string;
    subtitle?: string;
    hint?: string;
    browseLabel?: string;
    buttonText?: string;
    icon?: FilepondIcon;
    variant?: FilepondVariant;
    size?: FilepondSize;
    dashed?: boolean;
    dropHeight?: number | string;
    multiple?: boolean;
    maxFiles?: number;
    maxFileSize?: number | string;
    minFileSize?: number | string;
    maxTotalFileSize?: number | string;
    acceptedFileTypes?: string[] | string;
    accept?: string[] | string;
    imagePreview?: boolean;
    avatar?: boolean;
    existingFiles?: Array<string | FilepondExistingFile>;
    value?: FilepondItem[];
    disabled?: boolean;
    required?: boolean;
    instantUpload?: boolean;
    reorder?: boolean;
    allowReorder?: boolean;
    dragHandle?: FilepondDragHandle;
    dragIndicator?: boolean;
    handle?: FilepondDragHandle;
    onChange?: (items: FilepondItem[]) => void;
    onFilesChange?: (files: File[]) => void;
    onUpload?: (file: File, helpers: { onProgress: (pct: number) => void }) => Promise<string | void>;
    onRemove?: (item: FilepondItem) => void;
    onReorder?: (items: FilepondItem[]) => void;
    onError?: (message: string) => void;
    ref?: React.Ref<HTMLDivElement>;
}

export function parseFileSizeLimit(limit?: number | string | null): number | null {
    if (limit === undefined || limit === null || limit === '') return null;
    if (typeof limit === 'number') return Number.isFinite(limit) ? limit : null;
    const match = String(limit)
        .trim()
        .match(/^(\d+(?:\.\d+)?)\s*(B|KB|MB|GB|KIB|MIB|GIB)?$/i);
    if (!match) return null;
    const value = Number.parseFloat(match[1]);
    const unit = (match[2] ?? 'B').toUpperCase();
    const factors: Record<string, number> = {
        B: 1,
        KB: 1024,
        KIB: 1024,
        MB: 1024 * 1024,
        MIB: 1024 * 1024,
        GB: 1024 * 1024 * 1024,
        GIB: 1024 * 1024 * 1024,
    };
    return Math.round(value * (factors[unit] ?? 1));
}

export function formatFileSize(bytes: number): string {
    if (!Number.isFinite(bytes) || bytes <= 0) return '0 B';
    const units = ['B', 'KB', 'MB', 'GB'];
    const i = Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), units.length - 1);
    const val = bytes / Math.pow(1024, i);
    return `${val >= 10 || i === 0 ? Math.round(val) : val.toFixed(1)} ${units[i]}`;
}

export function matchesAcceptedType(file: File, acceptList: string[]): boolean {
    if (acceptList.length === 0) return true;
    const fileType = (file.type || '').toLowerCase();
    const fileName = (file.name || '').toLowerCase();

    return acceptList.some((rawRule) => {
        const rule = rawRule.trim().toLowerCase();
        if (!rule || rule === '*/*') return true;
        if (rule.startsWith('.')) {
            return fileName.endsWith(rule);
        }
        if (rule.endsWith('/*')) {
            const prefix = rule.slice(0, -1);
            return fileType.startsWith(prefix);
        }
        return fileType === rule;
    });
}

function normalizeAcceptList(acceptedFileTypes?: string[] | string, accept?: string[] | string): string[] {
    const raw = acceptedFileTypes ?? accept;
    if (!raw) return [];
    if (Array.isArray(raw)) return raw.map((s) => s.trim()).filter(Boolean);
    return String(raw)
        .split(',')
        .map((s) => s.trim())
        .filter(Boolean);
}

function isImageName(nameOrType: string): boolean {
    if (nameOrType.startsWith('image/')) return true;
    return /\.(png|jpe?g|gif|webp|avif|svg|bmp)$/i.test(nameOrType);
}

function mapExistingFile(entry: string | FilepondExistingFile, idx: number): FilepondItem {
    if (typeof entry === 'string') {
        const cleanName = entry.split('/').pop() || `file-${idx + 1}`;
        return {
            id: `existing-${idx}-${cleanName}`,
            name: cleanName,
            size: 0,
            type: '',
            source: entry,
            previewUrl: isImageName(entry) ? entry : undefined,
            isImage: isImageName(entry),
            status: 'done',
            progress: 100,
            serverKey: entry,
        };
    }
    const src = entry.source ?? entry.url ?? entry.key ?? '';
    const name = entry.name ?? (src.split('/').pop() || `file-${idx + 1}`);
    const type = entry.type ?? '';
    const isImg = isImageName(type || name || src);
    return {
        id: `existing-${idx}-${name}`,
        name,
        size: entry.size ?? 0,
        type,
        source: src,
        previewUrl: isImg && src ? src : undefined,
        isImage: isImg,
        status: 'done',
        progress: 100,
        serverKey: entry.key ?? src,
    };
}

function renderDropIcon(icon: FilepondIcon, isAvatar: boolean, isCompact: boolean) {
    if (isAvatar) {
        return (
            <div className="size-9 rounded-full bg-muted/70 border border-border/60 flex items-center justify-center text-muted-foreground">
                <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <circle cx="12" cy="6" r="4" />
                    <path d="M20 18c0-2.761-3.582-5-8-5s-8 2.239-8 5" />
                </svg>
            </div>
        );
    }
    if (icon === 'none') return null;
    if (icon && typeof icon !== 'string') {
        return <span aria-hidden="true">{icon}</span>;
    }
    const sizeCls = isCompact ? 'size-6 text-foreground/75 shrink-0' : 'size-10 text-foreground/80';
    if (icon === 'upload') {
        return (
            <svg className={sizeCls} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M12 15V3m0 0l-4 4m4-4l4 4M2 17l.621 2.485A3.987 3.987 0 0 0 6.5 22h11a3.987 3.987 0 0 0 3.879-2.515L22 17" />
            </svg>
        );
    }
    if (icon === 'folder') {
        return (
            <svg className={sizeCls} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M2 7c0-1.886 0-2.828.586-3.414C3.172 3 4.114 3 6 3h2.172a3 3 0 0 1 2.121.879l1.414 1.414A3 3 0 0 0 13.828 6H18c1.886 0 2.828 0 3.414.586C22 7.172 22 8.114 22 10v7c0 1.886 0 2.828-.586 3.414C20.828 21 19.886 21 18 21H6c-1.886 0-2.828 0-3.414-.586C2 19.828 2 18.886 2 17V7Z" />
            </svg>
        );
    }
    return (
        <svg className={sizeCls} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96Z" />
            <path d="m8.5 14.5 3.5-3.5 3.5 3.5M12 11v7" />
        </svg>
    );
}

export function Filepond({
    label,
    id: providedId,
    name,
    description,
    info,
    error,
    errorName,
    wrapperClass,
    title,
    subtitle,
    hint,
    browseLabel,
    buttonText,
    icon = 'cloud',
    variant = 'default',
    size = 'md',
    dashed = true,
    dropHeight,
    multiple = false,
    maxFiles,
    maxFileSize,
    minFileSize,
    maxTotalFileSize,
    acceptedFileTypes,
    accept,
    imagePreview = true,
    avatar = false,
    existingFiles = [],
    value,
    disabled = false,
    required = false,
    instantUpload = true,
    reorder = false,
    allowReorder = false,
    dragHandle,
    dragIndicator,
    handle,
    className,
    style,
    onChange,
    onFilesChange,
    onUpload,
    onRemove,
    onReorder,
    onError,
    ref,
    ...rest
}: FilepondProps) {
    const reactId = React.useId();
    const sanitizedName = name ? name.replace(/[^a-zA-Z0-9_-]+/g, '-').replace(/^-|-$/g, '') : '';
    const id = providedId ?? (sanitizedName ? `filepond-${sanitizedName}` : `filepond-${reactId}`);
    const errorKey = errorName ?? (name ? name.replace(/\]$/, '').replace(/\[|\]/g, '.') : '');
    const contextError = useFieldError(errorKey);

    const isAvatar = variant === 'avatar' || avatar;
    const isCompact = !isAvatar && variant === 'compact';
    const isReorderable = (reorder || allowReorder) && multiple;
    const resolvedDragHandle: FilepondDragHandle =
        dragHandle ?? handle ?? (dragIndicator === false ? 'hidden' : 'visible');
    const acceptList = React.useMemo(() => normalizeAcceptList(acceptedFileTypes, accept), [acceptedFileTypes, accept]);

    const isControlled = value !== undefined;
    const [internalItems, setInternalItems] = React.useState<FilepondItem[]>(() =>
        existingFiles.map(mapExistingFile),
    );
    const items = isControlled ? value : internalItems;

    const [runtimeError, setRuntimeError] = React.useState<string | null>(null);
    const [isDraggingOver, setIsDraggingOver] = React.useState(false);
    const [dragItemId, setDragItemId] = React.useState<string | null>(null);
    const [announcement, setAnnouncement] = React.useState<string>('');

    const inputRef = React.useRef<HTMLInputElement>(null);
    const createdUrlsRef = React.useRef<Set<string>>(new Set());
    const moveUpRefs = React.useRef<Map<string, HTMLButtonElement>>(new Map());
    const moveDownRefs = React.useRef<Map<string, HTMLButtonElement>>(new Map());

    const resolvedError = runtimeError ?? (error !== undefined && error !== null && error !== false ? error : contextError);
    const hasError = Boolean(resolvedError);
    const errorMessage = typeof resolvedError === 'string' && resolvedError.trim() !== '' ? resolvedError : null;

    // Cleanup created object URLs on unmount
    React.useEffect(() => {
        const urls = createdUrlsRef.current;
        return () => {
            urls.forEach((url) => {
                if (typeof URL.revokeObjectURL === 'function') {
                    URL.revokeObjectURL(url);
                }
            });
            urls.clear();
        };
    }, []);

    const updateItems = React.useCallback(
        (updater: FilepondItem[] | ((prev: FilepondItem[]) => FilepondItem[])) => {
            if (isControlled) {
                const next = typeof updater === 'function' ? updater(items) : updater;
                onChange?.(next);
                onFilesChange?.(next.map((i) => i.file).filter((f): f is File => Boolean(f)));
                return;
            }
            setInternalItems((prev) => {
                const next = typeof updater === 'function' ? updater(prev) : updater;
                onChange?.(next);
                onFilesChange?.(next.map((i) => i.file).filter((f): f is File => Boolean(f)));
                return next;
            });
        },
        [isControlled, items, onChange, onFilesChange],
    );

    const reportValidationError = (msg: string) => {
        setRuntimeError(msg);
        onError?.(msg);
    };

    const runUploadForItem = async (itemId: string, file: File) => {
        if (!onUpload || !instantUpload) return;
        updateItems((prev) =>
            prev.map((item) => (item.id === itemId ? { ...item, status: 'uploading', progress: 5 } : item)),
        );
        try {
            const serverKey = await onUpload(file, {
                onProgress: (pct) => {
                    const bounded = Math.max(0, Math.min(100, pct));
                    updateItems((prev) =>
                        prev.map((item) => (item.id === itemId ? { ...item, status: 'uploading', progress: bounded } : item)),
                    );
                },
            });
            updateItems((prev) =>
                prev.map((item) =>
                    item.id === itemId
                        ? { ...item, status: 'done', progress: 100, serverKey: serverKey ?? item.name }
                        : item,
                ),
            );
        } catch (err) {
            const msg = err instanceof Error ? err.message : 'Upload failed';
            updateItems((prev) =>
                prev.map((item) =>
                    item.id === itemId ? { ...item, status: 'error', errorMessage: msg } : item,
                ),
            );
            reportValidationError(msg);
        }
    };

    const handleIncomingFiles = (fileList: FileList | File[]) => {
        if (disabled) return;
        const incoming = Array.from(fileList);
        if (incoming.length === 0) return;

        setRuntimeError(null);
        const minBytes = parseFileSizeLimit(minFileSize);
        const maxBytes = parseFileSizeLimit(maxFileSize);
        const maxTotalBytes = parseFileSizeLimit(maxTotalFileSize);
        const baseItems = multiple ? items : [];

        if (maxFiles && baseItems.length + incoming.length > maxFiles) {
            reportValidationError(`Maximum ${maxFiles} file${maxFiles === 1 ? '' : 's'} allowed.`);
            return;
        }

        const acceptedNew: FilepondItem[] = [];
        let runningTotal = baseItems.reduce((acc, item) => acc + item.size, 0);

        for (const file of incoming) {
            if (!matchesAcceptedType(file, acceptList)) {
                reportValidationError(`File "${file.name}" is not an accepted file type.`);
                continue;
            }
            if (minBytes !== null && file.size < minBytes) {
                reportValidationError(`File "${file.name}" is smaller than ${formatFileSize(minBytes)}.`);
                continue;
            }
            if (maxBytes !== null && file.size > maxBytes) {
                reportValidationError(`File "${file.name}" exceeds maximum size of ${formatFileSize(maxBytes)}.`);
                continue;
            }
            if (maxTotalBytes !== null && runningTotal + file.size > maxTotalBytes) {
                reportValidationError(`Total size exceeds ${formatFileSize(maxTotalBytes)}.`);
                continue;
            }

            runningTotal += file.size;
            const isImg = isImageName(file.type || file.name);
            let previewUrl: string | undefined;
            if (imagePreview && isImg && typeof URL.createObjectURL === 'function') {
                previewUrl = URL.createObjectURL(file);
                createdUrlsRef.current.add(previewUrl);
            }

            acceptedNew.push({
                id: `${file.name}-${file.size}-${Math.random().toString(36).slice(2, 8)}`,
                name: file.name,
                size: file.size,
                type: file.type,
                file,
                previewUrl,
                isImage: isImg,
                status: onUpload && instantUpload ? 'uploading' : 'done',
                progress: onUpload && instantUpload ? 0 : 100,
            });
        }

        if (acceptedNew.length === 0) return;
        const nextList = multiple ? [...baseItems, ...acceptedNew] : [acceptedNew[0]];
        updateItems(nextList);

        if (onUpload && instantUpload) {
            for (const item of acceptedNew) {
                if (item.file) void runUploadForItem(item.id, item.file);
            }
        }
    };

    const removeItem = (target: FilepondItem) => {
        if (disabled) return;
        if (target.previewUrl && createdUrlsRef.current.has(target.previewUrl)) {
            if (typeof URL.revokeObjectURL === 'function') {
                URL.revokeObjectURL(target.previewUrl);
            }
            createdUrlsRef.current.delete(target.previewUrl);
        }
        const next = items.filter((i) => i.id !== target.id);
        updateItems(next);
        onRemove?.(target);
        setAnnouncement(`Removed ${target.name}`);
    };

    const moveItem = (index: number, direction: -1 | 1) => {
        const targetIndex = index + direction;
        if (targetIndex < 0 || targetIndex >= items.length) return;
        const moved = items[index];
        const next = [...items];
        const [removed] = next.splice(index, 1);
        next.splice(targetIndex, 0, removed);
        updateItems(next);
        onReorder?.(next);
        setAnnouncement(`Moved ${moved.name} to position ${targetIndex + 1} of ${next.length}`);

        // Maintain focus inside item controls when a directional button hits a boundary
        const willBeAtStart = direction === -1 && targetIndex === 0;
        const willBeAtEnd = direction === 1 && targetIndex === next.length - 1;
        if (willBeAtStart || willBeAtEnd) {
            const targetFocusRef = willBeAtStart
                ? moveDownRefs.current.get(moved.id)
                : moveUpRefs.current.get(moved.id);
            if (targetFocusRef) {
                if (typeof requestAnimationFrame === 'function') {
                    requestAnimationFrame(() => targetFocusRef.focus());
                } else {
                    targetFocusRef.focus();
                }
            }
        }
    };

    const resolvedTitle = title ?? 'Choose a file or drag & drop it here';
    const resolvedSubtitle =
        subtitle ??
        hint ??
        [
            acceptList.length > 0 ? acceptList.join(', ') : 'Any file format',
            maxFileSize ? `Up to ${typeof maxFileSize === 'number' ? formatFileSize(maxFileSize) : maxFileSize}` : null,
        ]
            .filter(Boolean)
            .join(', ');
    const resolvedBrowseLabel = browseLabel ?? buttonText ?? (isAvatar ? 'Choose Photo' : 'Browse File');
    const resolvedDropHeight = dropHeight
        ? typeof dropHeight === 'number'
            ? `${dropHeight}px`
            : dropHeight
        : undefined;
    const describedBy =
        [
            description ? `${id}-description` : null,
            info && !errorMessage ? `${id}-info` : null,
            hasError && errorMessage ? `${id}-error` : null,
        ]
            .filter(Boolean)
            .join(' ') || undefined;

    const latestAvatarPreview = isAvatar ? items[0]?.previewUrl : undefined;
    const [avatarImgError, setAvatarImgError] = React.useState(false);

    React.useEffect(() => {
        setAvatarImgError(false);
    }, [latestAvatarPreview]);

    return (
        <div
            ref={ref}
            data-vibe-filepond={name ?? ''}
            data-variant={isAvatar ? 'avatar' : isCompact ? 'compact' : 'default'}
            data-size={size}
            data-drag-handle={resolvedDragHandle}
            className={cn('vibe-filepond-field w-full', wrapperClass, className)}
            style={style}
            {...rest}
        >
            <FieldLabel
                labelId={`${id}-label`}
                htmlFor={id}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${id}-description` : undefined}
                labelClassName={cn('cursor-pointer', isAvatar && 'text-center')}
                descriptionClassName={cn(isAvatar && 'text-center')}
            />

            <div className="relative w-full" style={resolvedDropHeight ? { minHeight: resolvedDropHeight } : undefined}>
                <input
                    ref={inputRef}
                    id={id}
                    type="file"
                    name={name ? (multiple ? `${name}[]` : name) : 'file'}
                    multiple={multiple}
                    accept={acceptList.length > 0 ? acceptList.join(',') : undefined}
                    required={required && items.length === 0}
                    disabled={disabled}
                    aria-invalid={hasError ? 'true' : 'false'}
                    aria-describedby={describedBy}
                    onChange={(e) => {
                        if (e.target.files) {
                            handleIncomingFiles(e.target.files);
                            e.target.value = '';
                        }
                    }}
                    className="sr-only"
                />

                <div
                    role="button"
                    tabIndex={disabled ? -1 : 0}
                    aria-label={typeof label === 'string' && label ? label : resolvedTitle}
                    aria-disabled={disabled ? 'true' : undefined}
                    aria-describedby={describedBy}
                    onClick={() => {
                        if (!disabled) inputRef.current?.click();
                    }}
                    onKeyDown={(e) => {
                        if (disabled) return;
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            inputRef.current?.click();
                        }
                    }}
                    onDragOver={(e) => {
                        if (disabled) return;
                        e.preventDefault();
                        setIsDraggingOver(true);
                    }}
                    onDragLeave={() => setIsDraggingOver(false)}
                    onDrop={(e) => {
                        if (disabled) return;
                        e.preventDefault();
                        setIsDraggingOver(false);
                        if (e.dataTransfer?.files?.length) {
                            handleIncomingFiles(e.dataTransfer.files);
                        }
                    }}
                    className={cn(
                        'filepond--dropzone relative transition-all cursor-pointer select-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2',
                        dashed ? 'border-2 border-dashed' : 'border',
                        isAvatar
                            ? 'size-32 mx-auto rounded-full bg-card flex flex-col items-center justify-center overflow-hidden p-2 text-center'
                            : isCompact
                              ? 'w-full rounded-xl bg-card px-4 py-3 flex items-center justify-between gap-3'
                              : cn(
                                    'w-full rounded-xl bg-card flex flex-col items-center justify-center text-center gap-3',
                                    size === 'sm' ? 'p-4' : size === 'lg' ? 'p-8' : 'p-6',
                                ),
                        hasError
                            ? 'border-destructive bg-destructive/5'
                            : isDraggingOver
                              ? 'border-primary bg-primary/5 ring-2 ring-primary/20'
                              : 'border-border hover:border-foreground/30 hover:bg-muted/30',
                        disabled && 'opacity-50 pointer-events-none cursor-not-allowed',
                    )}
                >
                    {isAvatar && latestAvatarPreview && !avatarImgError ? (
                        <img
                            src={latestAvatarPreview}
                            alt={items[0]?.name || 'Uploaded avatar'}
                            onError={() => setAvatarImgError(true)}
                            className="absolute inset-0 size-full object-cover"
                        />
                    ) : isAvatar && latestAvatarPreview ? (
                        <div className="flex flex-col items-center justify-center gap-1.5 min-w-0 max-w-full px-3 text-muted-foreground">
                            {renderDropIcon(icon, true, false)}
                            <span className="block max-w-full min-w-0 truncate text-[11px] font-medium">
                                {items[0]?.name || 'Avatar'}
                            </span>
                        </div>
                    ) : isAvatar ? (
                        <div className="flex flex-col items-center justify-center gap-2">
                            {renderDropIcon(icon, true, false)}
                            <span className="text-[11px] font-semibold text-primary">{resolvedBrowseLabel}</span>
                        </div>
                    ) : isCompact ? (
                        <>
                            <div className="flex items-center gap-3 min-w-0">
                                {renderDropIcon(icon, false, true)}
                                <div className="text-left min-w-0">
                                    <p className="text-xs font-semibold text-foreground truncate">{resolvedTitle}</p>
                                    {resolvedSubtitle ? (
                                        <p className="text-[11px] text-muted-foreground truncate">{resolvedSubtitle}</p>
                                    ) : null}
                                </div>
                            </div>
                            <span className="inline-flex items-center justify-center min-h-7 px-3 py-1 rounded-md border border-border bg-secondary text-secondary-foreground text-xs font-medium shrink-0">
                                {resolvedBrowseLabel}
                            </span>
                        </>
                    ) : (
                        <>
                            {renderDropIcon(icon, false, false)}
                            <div className="space-y-1">
                                <p className="text-sm font-medium text-foreground">{resolvedTitle}</p>
                                {resolvedSubtitle ? (
                                    <p className="text-xs text-muted-foreground">{resolvedSubtitle}</p>
                                ) : null}
                            </div>
                            <span className="inline-flex items-center justify-center min-h-8 px-3.5 py-1.5 rounded-lg bg-secondary text-secondary-foreground text-xs font-medium shadow-2xs">
                                {resolvedBrowseLabel}
                            </span>
                        </>
                    )}
                </div>

                {items.length > 0 && !isAvatar ? (
                    <ul className="mt-2.5 space-y-2" aria-label="Selected files">
                        {items.map((item, idx) => (
                            <li
                                key={item.id}
                                draggable={isReorderable && !disabled}
                                onDragStart={() => setDragItemId(item.id)}
                                onDragOver={(e) => {
                                    if (isReorderable && dragItemId && dragItemId !== item.id) {
                                        e.preventDefault();
                                    }
                                }}
                                onDrop={(e) => {
                                    e.preventDefault();
                                    if (!isReorderable || !dragItemId || dragItemId === item.id) return;
                                    const fromIdx = items.findIndex((x) => x.id === dragItemId);
                                    if (fromIdx === -1) return;
                                    const next = [...items];
                                    const [moved] = next.splice(fromIdx, 1);
                                    next.splice(idx, 0, moved);
                                    updateItems(next);
                                    onReorder?.(next);
                                    setAnnouncement(`Moved ${moved.name} to position ${idx + 1} of ${next.length}`);
                                    setDragItemId(null);
                                }}
                                onDragEnd={() => setDragItemId(null)}
                                className={cn(
                                    'group/fp-item flex items-center gap-3 rounded-lg border border-border bg-card p-2.5 text-xs transition-colors',
                                    dragItemId === item.id && 'opacity-50',
                                )}
                            >
                                {isReorderable && resolvedDragHandle !== 'hidden' ? (
                                    <span
                                        data-drag-handle={resolvedDragHandle}
                                        aria-hidden="true"
                                        className={cn(
                                            'inline-flex items-center justify-center text-muted-foreground cursor-grab shrink-0 transition-opacity',
                                            resolvedDragHandle === 'hover' &&
                                                'opacity-0 group-hover/fp-item:opacity-100 group-focus-within/fp-item:opacity-100',
                                        )}
                                    >
                                        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round">
                                            <circle cx="9" cy="5" r="1" />
                                            <circle cx="9" cy="12" r="1" />
                                            <circle cx="9" cy="19" r="1" />
                                            <circle cx="15" cy="5" r="1" />
                                            <circle cx="15" cy="12" r="1" />
                                            <circle cx="15" cy="19" r="1" />
                                        </svg>
                                    </span>
                                ) : null}

                                {item.isImage && item.previewUrl ? (
                                    <img
                                        src={item.previewUrl}
                                        alt={item.name}
                                        className="size-10 rounded-md object-cover border border-border shrink-0"
                                    />
                                ) : (
                                    <div className="size-10 rounded-md bg-muted/70 border border-border/70 flex items-center justify-center text-[10px] font-semibold uppercase text-muted-foreground shrink-0">
                                        {item.name.split('.').pop()?.slice(0, 4) || 'FILE'}
                                    </div>
                                )}

                                <div className="min-w-0 flex-1 space-y-1">
                                    <div className="flex items-center justify-between gap-2">
                                        <span className="font-medium text-foreground truncate">{item.name}</span>
                                        {item.size > 0 ? (
                                            <span className="text-[11px] text-muted-foreground shrink-0">
                                                {formatFileSize(item.size)}
                                            </span>
                                        ) : null}
                                    </div>
                                    {item.status === 'uploading' ? (
                                        <div
                                            role="progressbar"
                                            aria-label={`Uploading ${item.name}`}
                                            aria-valuemin={0}
                                            aria-valuemax={100}
                                            aria-valuenow={item.progress}
                                            className="h-1.5 w-full rounded-full bg-muted overflow-hidden"
                                        >
                                            <div
                                                className="h-full bg-primary transition-all duration-150"
                                                style={{ width: `${item.progress}%` }}
                                            />
                                        </div>
                                    ) : null}
                                </div>

                                <div className="flex items-center gap-1 shrink-0">
                                    {isReorderable ? (
                                        <>
                                            <button
                                                ref={(el) => {
                                                    if (el) moveUpRefs.current.set(item.id, el);
                                                    else moveUpRefs.current.delete(item.id);
                                                }}
                                                type="button"
                                                disabled={idx === 0 || disabled}
                                                aria-label={`Move ${item.name} up`}
                                                onClick={() => moveItem(idx, -1)}
                                                className="inline-flex items-center justify-center min-w-7 min-h-7 rounded-md text-muted-foreground hover:bg-muted hover:text-foreground disabled:opacity-35 disabled:pointer-events-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer"
                                            >
                                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                    <path d="m18 15-6-6-6 6" />
                                                </svg>
                                            </button>
                                            <button
                                                ref={(el) => {
                                                    if (el) moveDownRefs.current.set(item.id, el);
                                                    else moveDownRefs.current.delete(item.id);
                                                }}
                                                type="button"
                                                disabled={idx === items.length - 1 || disabled}
                                                aria-label={`Move ${item.name} down`}
                                                onClick={() => moveItem(idx, 1)}
                                                className="inline-flex items-center justify-center min-w-7 min-h-7 rounded-md text-muted-foreground hover:bg-muted hover:text-foreground disabled:opacity-35 disabled:pointer-events-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer"
                                            >
                                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                    <path d="m6 9 6 6 6-6" />
                                                </svg>
                                            </button>
                                        </>
                                    ) : null}
                                    <button
                                        type="button"
                                        disabled={disabled}
                                        aria-label={`Remove ${item.name}`}
                                        onClick={() => removeItem(item)}
                                        className="inline-flex items-center justify-center min-w-7 min-h-7 rounded-md text-muted-foreground hover:bg-destructive/10 hover:text-destructive focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer"
                                    >
                                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                            <path d="M18 6 6 18M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </li>
                        ))}
                    </ul>
                ) : null}

                {items.map((item, idx) =>
                    item.serverKey && name ? (
                        <input
                            key={`hidden-${item.id}`}
                            type="hidden"
                            name={multiple ? `${name}[${idx}]` : name}
                            value={item.serverKey}
                        />
                    ) : null,
                )}
            </div>

            <div role="status" aria-live="polite" aria-atomic="true" className="sr-only">
                {announcement}
            </div>

            <FieldMessage
                id={id}
                error={errorMessage ?? (hasError ? true : null)}
                info={info}
                marginClassName={cn('mt-1.5', isAvatar && 'justify-center text-center')}
            />
        </div>
    );
}

Filepond.displayName = 'Filepond';
