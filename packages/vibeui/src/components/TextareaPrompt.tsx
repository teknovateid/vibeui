import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import { ImageLightbox } from './Image';
import { getFieldAnimationClass, type InputAnimation, type InputSize, type InputVariant } from './Input';
import { useOptionalVibeToast } from './Toast';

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
    animation?: InputAnimation;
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
    filesId?: string;
    showAttachButton?: boolean;
    attachLabel?: string;
    showPasteHint?: boolean;
    enterToSubmit?: boolean;
    showSubmitButton?: boolean;
    submitLabel?: string;
    submitType?: 'submit' | 'button';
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
    toolbarEnd?: React.ReactNode;
    submitButton?: React.ReactNode;
    dropLabel?: string;
    locale?: string;
    textareaClassName?: string;
    wrapperClassName?: string;
}

const PROMPT_I18N = {
    en: {
        placeholder: 'Ask anything, or paste / drop files here...',
        toolbarLabel: 'Prompt actions',
        attachAria: 'Attach files from device',
        submitLabel: 'Send prompt',
        stopLabel: 'Stop generating',
        dropOverlay: 'Drop files here',
        pasteHint: 'Paste or drop files • Shift+Enter for new line',
        pasteHintNoEnter: 'Paste or drop files to attach',
        previewImageAria: 'Preview image :name',
        removeFileAria: 'Remove :name',
        clearFiles: 'Clear all',
        statusAddedOne: '1 file attached. Total :total.',
        statusAddedMany: ':count files attached. Total :total.',
        statusRemoved: 'Removed :name.',
        fileMaxFilesError: 'Maximum :count files allowed.',
        fileMaxSizeError: "File ':name' exceeds the :max limit.",
        fileTypeError: "File ':name' does not match accepted formats (:accept).",
        unsupportedFileTitle: 'Unsupported file',
        unsupportedDropError: 'Only supported files can be dropped here.',
    },
    id: {
        placeholder: 'Tulis prompt apa saja, atau tempel / seret file ke sini...',
        toolbarLabel: 'Aksi prompt',
        attachAria: 'Lampirkan file dari perangkat',
        submitLabel: 'Kirim prompt',
        stopLabel: 'Hentikan proses',
        dropOverlay: 'Lepaskan file di sini',
        pasteHint: 'Tempel atau seret file • Shift+Enter baris baru',
        pasteHintNoEnter: 'Tempel atau seret file untuk melampirkan',
        previewImageAria: 'Pratinjau gambar :name',
        removeFileAria: 'Hapus :name',
        clearFiles: 'Hapus semua',
        statusAddedOne: '1 file dilampirkan. Total :total.',
        statusAddedMany: ':count file dilampirkan. Total :total.',
        statusRemoved: 'Menghapus :name.',
        fileMaxFilesError: 'Maksimal :count file diperbolehkan.',
        fileMaxSizeError: "Ukuran file ':name' melebihi batas :max.",
        fileTypeError: "File ':name' tidak sesuai format yang diizinkan (:accept).",
        unsupportedFileTitle: 'File tidak didukung',
        unsupportedDropError: 'Hanya file yang didukung yang dapat dilepas di sini.',
    },
} as const;

function resolvePromptLocale(explicit?: string): 'en' | 'id' {
    const raw = explicit ?? (typeof document !== 'undefined' ? document.documentElement.lang : 'en');
    return raw.toLowerCase().startsWith('id') ? 'id' : 'en';
}

function parseBytes(maxSize?: number | string): number | null {
    if (maxSize === undefined || maxSize === null || maxSize === '') return null;
    if (typeof maxSize === 'number') {
        return Number.isFinite(maxSize) && maxSize > 0 ? maxSize * 1024 * 1024 : null;
    }
    const raw = String(maxSize).trim().toUpperCase();
    const num = Number.parseFloat(raw);
    if (!Number.isFinite(num) || num <= 0) return null;
    if (raw.endsWith('GB')) return num * 1024 * 1024 * 1024;
    if (raw.endsWith('KB')) return num * 1024;
    if (raw.endsWith('B') && !raw.endsWith('MB')) return num;
    return num * 1024 * 1024;
}

function formatBytes(bytes: number): string {
    if (!bytes || bytes <= 0) return '0 B';
    const k = 1024;
    const units = ['B', 'KB', 'MB', 'GB'];
    const i = Math.min(Math.floor(Math.log(bytes) / Math.log(k)), units.length - 1);
    return `${Number.parseFloat((bytes / Math.pow(k, i)).toFixed(1))} ${units[i]}`;
}

function resolveExtension(name?: string, mime?: string): string {
    if (name && name.includes('.')) {
        const ext = name.split('.').pop()?.trim().toLowerCase();
        if (ext && ext.length <= 8) return ext;
    }
    if (mime && mime.includes('/')) {
        const sub = mime.split('/').pop()?.split('+')[0]?.trim().toLowerCase();
        if (sub === 'jpeg') return 'jpg';
        if (sub === 'plain') return 'txt';
        if (sub) return sub.slice(0, 8);
    }
    return 'file';
}

function matchesAccept(file: File, acceptString?: string): boolean {
    if (!acceptString || typeof acceptString !== 'string') return true;
    const tokens = acceptString
        .split(',')
        .map((t) => t.trim().toLowerCase())
        .filter(Boolean);
    if (tokens.length === 0) return true;

    const fileName = (file.name || '').toLowerCase();
    const fileMime = (file.type || '').toLowerCase();

    return tokens.some((token) => {
        if (token === '*' || token === '*/*') return true;
        if (token.startsWith('.')) return fileName.endsWith(token);
        if (token.endsWith('/*')) return fileMime.startsWith(token.slice(0, -1));
        return fileMime === token;
    });
}

function hasDraggedFiles(dataTransfer?: DataTransfer | null): boolean {
    const types = dataTransfer?.types;
    if (!types) return false;
    return Array.from(types).includes('Files');
}

function extractDroppedFiles(dataTransfer?: DataTransfer | null): { files: File[]; hasUnsupportedEntry: boolean } {
    const files: File[] = [];
    let hasUnsupportedEntry = false;
    const rawItems = dataTransfer?.items ? Array.from(dataTransfer.items) : [];

    if (rawItems.length > 0) {
        for (const item of rawItems) {
            if (item.kind !== 'file') {
                hasUnsupportedEntry = true;
                continue;
            }
            const withEntry = item as DataTransferItem & { webkitGetAsEntry?: () => { isDirectory?: boolean } | null };
            const entry = typeof withEntry.webkitGetAsEntry === 'function' ? withEntry.webkitGetAsEntry() : null;
            if (entry?.isDirectory) {
                hasUnsupportedEntry = true;
                continue;
            }
            const file = item.getAsFile();
            if (file) files.push(file);
        }
    }

    if (files.length === 0 && !hasUnsupportedEntry && dataTransfer?.files?.length) {
        return { files: Array.from(dataTransfer.files), hasUnsupportedEntry };
    }

    return { files, hasUnsupportedEntry };
}

export const TextareaPrompt = React.forwardRef<HTMLTextAreaElement, TextareaPromptProps>(
    function TextareaPrompt(
        {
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
            placeholder,
            rows = 2,
            maxHeight = '12rem',
            size = 'md',
            variant = 'primary',
            animation = false,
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
            filesId,
            showAttachButton = true,
            attachLabel,
            showPasteHint = true,
            enterToSubmit = true,
            showSubmitButton = true,
            submitLabel,
            submitType = 'button',
            stopLabel,
            loading = false,
            clearOnSubmit = false,
            files: filesProp,
            onFilesChange,
            onPaste: userOnPaste,
            onKeyDown: userOnKeyDown,
            disabled = false,
            readOnly = false,
            required = false,
            header,
            toolbarStart,
            toolbarEnd,
            submitButton,
            dropLabel,
            locale,
            textareaClassName,
            wrapperClassName,
            className,
            ...props
        },
        ref,
    ) {
        const reactId = React.useId();
        const promptId = id ?? name ?? `vibe-prompt-${reactId}`;
        const resolvedFilesId = filesId ?? `${promptId}-files`;
        const formError = useFieldError(errorName ?? name ?? '');
        const toast = useOptionalVibeToast();
        const i18n = PROMPT_I18N[resolvePromptLocale(locale)];

        const textareaRef = React.useRef<HTMLTextAreaElement | null>(null);
        const setTextareaRef = React.useCallback(
            (node: HTMLTextAreaElement | null) => {
                textareaRef.current = node;
                if (typeof ref === 'function') {
                    ref(node);
                } else if (ref) {
                    ref.current = node;
                }
            },
            [ref],
        );
        const toolbarRef = React.useRef<HTMLDivElement | null>(null);
        const fileInputRef = React.useRef<HTMLInputElement | null>(null);
        const pasteSeqRef = React.useRef(0);
        const composerDragDepthRef = React.useRef(0);
        const windowDragDepthRef = React.useRef(0);

        const [uncontrolledText, setUncontrolledText] = React.useState(String(defaultValue ?? ''));
        const [uncontrolledFiles, setUncontrolledFiles] = React.useState<File[]>([]);
        const [previews, setPreviews] = React.useState<string[]>([]);
        const [composerDragging, setComposerDragging] = React.useState(false);
        const [pageDragging, setPageDragging] = React.useState(false);
        const [clientError, setClientError] = React.useState<string | null>(null);
        const [statusMessage, setStatusMessage] = React.useState('');
        const [lightboxFile, setLightboxFile] = React.useState<{ src: string; alt: string; size: number } | null>(null);

        const isControlledText = value !== undefined;
        const currentText = isControlledText ? String(value) : uncontrolledText;
        const isControlledFiles = filesProp !== undefined;
        const currentFiles = isControlledFiles ? filesProp : uncontrolledFiles;

        const resolvedError = error !== undefined ? error : clientError ?? formError;
        const hasError = Boolean(resolvedError);
        const describedBy = buildDescribedBy(promptId, { error: resolvedError, description, info });
        const maxBytes = parseBytes(maxSize);
        const maxSizeLabel =
            maxBytes !== null ? (typeof maxSize === 'number' ? `${maxSize}MB` : String(maxSize || '')) : '';
    const supportsFieldSizing =
        typeof CSS !== 'undefined' && typeof CSS.supports === 'function' && CSS.supports('field-sizing', 'content');

    const resolvedPlaceholder = placeholder ?? i18n.placeholder;
    const resolvedAttachAria = attachLabel ?? i18n.attachAria;
    const resolvedSubmitAria = submitLabel ?? i18n.submitLabel;
    const resolvedStopAria = stopLabel ?? i18n.stopLabel;
    const resolvedDropLabel = dropLabel ?? i18n.dropOverlay;

    const isDragging = allowDrop && !disabled && !readOnly && (composerDragging || pageDragging);
    const hasContent = currentText.trim().length > 0 || currentFiles.length > 0;
    const canSubmit = !disabled && !readOnly && !loading && hasContent;

    const announce = React.useCallback((text: string) => {
        setStatusMessage('');
        setTimeout(() => setStatusMessage(text), 20);
    }, []);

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

    React.useEffect(() => {
        const input = fileInputRef.current;
        if (!input || typeof DataTransfer === 'undefined') return;
        try {
            if (currentFiles.length === 0) {
                input.value = '';
                return;
            }
            const dt = new DataTransfer();
            currentFiles.forEach((f) => dt.items.add(f));
            input.files = dt.files;
        } catch {
            // jsdom or read-only file inputs ignore programmatic assignment
        }
    }, [currentFiles]);

    React.useEffect(() => {
        const bar = toolbarRef.current;
        if (!bar || typeof HTMLElement === 'undefined' || 'focusGroup' in HTMLElement.prototype) return;

        const getAllControls = () =>
            Array.from(bar.querySelectorAll<HTMLElement>('button, [role="button"], select'));
        const getItems = () =>
            getAllControls().filter((el) => {
                const disabledEl = el as HTMLButtonElement | HTMLSelectElement;
                return !disabledEl.disabled && !el.closest('[hidden], [role="menu"], [role="listbox"]');
            });

        const syncTabStops = (active?: HTMLElement) => {
            const items = getItems();
            const resolvedActive = active && items.includes(active) ? active : items[0];
            for (const el of getAllControls()) {
                el.tabIndex = el === resolvedActive ? 0 : -1;
            }
        };

        syncTabStops();

        const onFocusIn = (event: FocusEvent) => {
            const target = event.target as HTMLElement | null;
            if (!target) return;
            const items = getItems();
            if (items.includes(target)) syncTabStops(target);
        };

        const onKeyDown = (event: KeyboardEvent) => {
            const target = event.target as HTMLElement | null;
            if (target?.closest('[role="menu"], [role="listbox"], input, textarea')) return;
            const items = getItems();
            const activeEl = document.activeElement as HTMLElement | null;
            const idx = activeEl ? items.indexOf(activeEl) : -1;
            if (idx === -1 || items.length < 2) return;

            const rtl = getComputedStyle(bar).direction === 'rtl';
            const step =
                event.key === 'ArrowRight'
                    ? rtl
                        ? -1
                        : 1
                    : event.key === 'ArrowLeft'
                      ? rtl
                          ? 1
                          : -1
                      : event.key === 'Home'
                        ? -idx
                        : event.key === 'End'
                          ? items.length - 1 - idx
                          : 0;

            if (!step && event.key !== 'Home' && event.key !== 'End') return;
            event.preventDefault();
            const next = items[(idx + step + items.length) % items.length];
            if (next) {
                syncTabStops(next);
                next.focus();
            }
        };

        bar.addEventListener('focusin', onFocusIn);
        bar.addEventListener('keydown', onKeyDown);

        return () => {
            bar.removeEventListener('focusin', onFocusIn);
            bar.removeEventListener('keydown', onKeyDown);
        };
    }, [currentFiles.length, disabled, readOnly, loading, showAttachButton, showSubmitButton]);

    React.useEffect(() => {
        if (typeof window === 'undefined' || !allowDrop || disabled || readOnly) {
            setPageDragging(false);
            windowDragDepthRef.current = 0;
            return;
        }

        const isExternalDropzone = (target: EventTarget | null) =>
            target instanceof Element && Boolean(target.closest('.vibe-filepond'));

        const onWindowDragEnter = (event: DragEvent) => {
            if (!hasDraggedFiles(event.dataTransfer)) return;
            if (isExternalDropzone(event.target)) return;
            windowDragDepthRef.current += 1;
            setPageDragging(true);
        };

        const onWindowDragOver = (event: DragEvent) => {
            if (!hasDraggedFiles(event.dataTransfer)) return;
            if (isExternalDropzone(event.target)) {
                setPageDragging(false);
                return;
            }
            setPageDragging(true);
        };

        const onWindowDragLeave = (event: DragEvent) => {
            windowDragDepthRef.current = Math.max(0, windowDragDepthRef.current - 1);
            const leftViewport =
                windowDragDepthRef.current <= 0 ||
                (!event.relatedTarget && (event.target === document.documentElement || event.target === document)) ||
                event.clientX <= 0 ||
                event.clientY <= 0 ||
                event.clientX >= window.innerWidth ||
                event.clientY >= window.innerHeight;
            if (leftViewport) {
                windowDragDepthRef.current = 0;
                setPageDragging(false);
            }
        };

        const resetDragState = () => {
            composerDragDepthRef.current = 0;
            windowDragDepthRef.current = 0;
            setComposerDragging(false);
            setPageDragging(false);
        };

        window.addEventListener('dragenter', onWindowDragEnter);
        window.addEventListener('dragover', onWindowDragOver);
        window.addEventListener('dragleave', onWindowDragLeave);
        window.addEventListener('drop', resetDragState);
        window.addEventListener('dragend', resetDragState);
        window.addEventListener('blur', resetDragState);

        return () => {
            window.removeEventListener('dragenter', onWindowDragEnter);
            window.removeEventListener('dragover', onWindowDragOver);
            window.removeEventListener('dragleave', onWindowDragLeave);
            window.removeEventListener('drop', resetDragState);
            window.removeEventListener('dragend', resetDragState);
            window.removeEventListener('blur', resetDragState);
        };
    }, [allowDrop, disabled, readOnly]);

    const validateFile = React.useCallback(
        (file: File): string | null => {
            if (accept && !matchesAccept(file, accept)) {
                return i18n.fileTypeError
                    .replace(':name', file.name || 'file')
                    .replace(':accept', accept);
            }
            if (maxBytes !== null && file.size > maxBytes) {
                return i18n.fileMaxSizeError
                    .replace(':name', file.name || 'file')
                    .replace(':max', maxSizeLabel || formatBytes(maxBytes));
            }
            return null;
        },
        [accept, i18n.fileMaxSizeError, i18n.fileTypeError, maxBytes, maxSizeLabel],
    );

    const normalizeClipboardFile = React.useCallback((file: File): File => {
        const rawName = (file.name || '').trim();
        const needsName = !rawName || rawName === 'image.png' || rawName === 'blob';
        if (!needsName) return file;

        pasteSeqRef.current += 1;
        const ext = resolveExtension(rawName, file.type);
        const prefix = (file.type || '').startsWith('image/') ? 'pasted-image' : 'pasted-file';
        const nextName = `${prefix}-${pasteSeqRef.current}.${ext}`;
        try {
            return new File([file], nextName, {
                type: file.type || 'application/octet-stream',
                lastModified: file.lastModified || Date.now(),
            });
        } catch {
            return file;
        }
    }, []);

    const notifyRejection = React.useCallback(
        (rejections: string[]) => {
            if (rejections.length === 0) return;
            const first = rejections[0];
            setClientError(first);
            announce(first);
            const toastMessage = rejections.length > 1 ? `${first} (+${rejections.length - 1})` : first;
            toast?.error(toastMessage, i18n.unsupportedFileTitle);
        },
        [announce, i18n.unsupportedFileTitle, toast],
    );

    const addFiles = React.useCallback(
        (incomingList: FileList | File[], meta?: { hasUnsupportedEntry?: boolean }) => {
            if (disabled || readOnly) return;
            const incoming = Array.from(incomingList);
            if (incoming.length === 0 && !meta?.hasUnsupportedEntry) return;

            setClientError(null);
            const rejections: string[] = [];
            if (meta?.hasUnsupportedEntry) {
                rejections.push(i18n.unsupportedDropError);
            }

            if (!multiple) {
                const candidate = incoming[0];
                if (!candidate) {
                    notifyRejection(rejections);
                    return;
                }
                const err = validateFile(candidate);
                if (err) {
                    rejections.push(err);
                    notifyRejection(rejections);
                    return;
                }
                const next = [candidate];
                if (!isControlledFiles) setUncontrolledFiles(next);
                onFilesChange?.(next);
                announce(i18n.statusAddedOne.replace(':total', '1'));
                if (rejections.length > 0) notifyRejection(rejections);
                return;
            }

            const nextFiles = [...currentFiles];
            let added = 0;

            for (const file of incoming) {
                if (maxFiles && nextFiles.length >= maxFiles) {
                    rejections.push(i18n.fileMaxFilesError.replace(':count', String(maxFiles)));
                    break;
                }
                const err = validateFile(file);
                if (err) {
                    rejections.push(err);
                    continue;
                }
                const isDuplicate = nextFiles.some(
                    (existing) =>
                        existing.name === file.name &&
                        existing.size === file.size &&
                        existing.lastModified === file.lastModified,
                );
                if (isDuplicate) continue;

                nextFiles.push(file);
                added += 1;
            }

            if (added > 0) {
                if (!isControlledFiles) setUncontrolledFiles(nextFiles);
                onFilesChange?.(nextFiles);
                const status =
                    added === 1
                        ? i18n.statusAddedOne.replace(':total', String(nextFiles.length))
                        : i18n.statusAddedMany
                              .replace(':count', String(added))
                              .replace(':total', String(nextFiles.length));
                announce(status);
            }

            if (rejections.length > 0) {
                notifyRejection(rejections);
            }
        },
        [
            announce,
            currentFiles,
            disabled,
            i18n.fileMaxFilesError,
            i18n.statusAddedMany,
            i18n.statusAddedOne,
            i18n.unsupportedDropError,
            isControlledFiles,
            maxFiles,
            multiple,
            notifyRejection,
            onFilesChange,
            readOnly,
            validateFile,
        ],
    );

    const removeFile = (idx: number) => {
        const removed = currentFiles[idx];
        const next = currentFiles.filter((_, i) => i !== idx);
        setClientError(null);
        if (!isControlledFiles) setUncontrolledFiles(next);
        onFilesChange?.(next);
        if (removed) {
            announce(i18n.statusRemoved.replace(':name', removed.name));
        }
    };

    const clearFiles = () => {
        setClientError(null);
        if (!isControlledFiles) setUncontrolledFiles([]);
        onFilesChange?.([]);
    };

    const syncHeight = (el: HTMLTextAreaElement | null) => {
        if (!el || supportsFieldSizing) return;
        el.style.height = 'auto';
        const maxH =
            (typeof window !== 'undefined' ? Number.parseFloat(window.getComputedStyle(el).maxHeight) : Number.NaN) ||
            Number.POSITIVE_INFINITY;
        const nextH = Math.min(el.scrollHeight, maxH);
        el.style.height = `${nextH}px`;
        el.style.overflowY = el.scrollHeight > maxH ? 'auto' : 'hidden';
    };

    const submit = async () => {
        if (!canSubmit) return;
        const payload = { value: currentText, files: currentFiles };
        await onSubmitPrompt?.(payload);
        if (clearOnSubmit) {
            if (!isControlledText) setUncontrolledText('');
            if (!isControlledFiles) setUncontrolledFiles([]);
            onValueChange?.('');
            onFilesChange?.([]);
            if (textareaRef.current && !supportsFieldSizing) {
                textareaRef.current.style.height = 'auto';
            }
        }
    };

    const [textareaPad, toolbarPad] =
        size === 'sm'
            ? ['px-3 pt-2.5 pb-1.5 text-xs', 'px-2.5 pb-2 pt-1']
            : size === 'lg'
              ? ['px-4 pt-3.5 pb-2 text-base', 'px-3.5 pb-3 pt-1.5']
              : ['px-3.5 pt-3 pb-1.5 text-sm', 'px-3 pb-2.5 pt-1'];

    const variantClasses: Record<TextareaPromptVariant, string> = {
        default: hasError
            ? 'bg-background border border-destructive focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'bg-background border border-input shadow-2xs hover:border-primary/40 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
        primary: hasError
            ? 'bg-background border border-destructive focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'bg-background border border-input shadow-2xs hover:border-primary/40 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
        outline: hasError
            ? 'bg-background border border-destructive focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'bg-background border border-input shadow-2xs focus-within:border-ring focus-within:ring-2 focus-within:ring-ring/20',
        filled: hasError
            ? 'bg-destructive/10 border border-destructive focus-within:bg-background focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'bg-muted/60 border border-transparent hover:bg-muted/80 focus-within:bg-background focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
    };

    const renderAttachments = (paddingClass: string) => {
        if (!preview || currentFiles.length === 0) return null;

        return (
            <div className={cn('vibe-prompt-attachments flex flex-wrap items-center gap-2', paddingClass)}>
                {currentFiles.map((file, idx) => {
                    const previewUrl = previews[idx];
                    const isImage = file.type.startsWith('image/') && Boolean(previewUrl);
                    const ext = resolveExtension(file.name, file.type).toUpperCase();
                    const previewAria = i18n.previewImageAria.replace(':name', file.name);
                    const removeAria = i18n.removeFileAria.replace(':name', file.name);

                    return (
                        <div key={`${file.name}-${file.size}-${idx}`} className="relative group/att shrink-0">
                            {isImage ? (
                                <div className="size-16 rounded-xl border border-border bg-muted overflow-hidden shadow-2xs">
                                    {lightbox ? (
                                        <button
                                            type="button"
                                            onClick={() => setLightboxFile({ src: previewUrl, alt: file.name, size: file.size })}
                                            aria-label={previewAria}
                                            title={file.name}
                                            className="block size-full cursor-zoom-in focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                        >
                                            <img
                                                src={previewUrl}
                                                alt={file.name}
                                                className="size-full object-cover transition-transform duration-150 group-hover/att:scale-105"
                                            />
                                        </button>
                                    ) : (
                                        <img src={previewUrl} alt={file.name} className="size-full object-cover" />
                                    )}
                                </div>
                            ) : (
                                <div
                                    className="size-16 rounded-xl border border-border bg-muted overflow-hidden shadow-2xs p-1.5 flex flex-col justify-between text-left select-none"
                                    title={`${file.name} (${formatBytes(file.size)})`}
                                >
                                    <div className="flex items-center gap-1 min-w-0 pr-1">
                                        <div className="size-5 rounded-md bg-background/80 border border-border/80 flex items-center justify-center shrink-0 text-muted-foreground">
                                            <svg
                                                className="size-3"
                                                aria-hidden="true"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                strokeWidth={1.75}
                                                strokeLinecap="round"
                                                strokeLinejoin="round"
                                            >
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                <polyline points="14 2 14 8 20 8" />
                                            </svg>
                                        </div>
                                        <span className="text-[9px] font-bold leading-none tracking-tight uppercase text-muted-foreground truncate">
                                            {ext.slice(0, 4)}
                                        </span>
                                    </div>
                                    <div className="min-w-0">
                                        <p className="text-[10px] font-medium text-foreground leading-tight truncate">
                                            {file.name}
                                        </p>
                                        <p className="text-[9px] text-muted-foreground leading-tight truncate tabular-nums mt-0.5">
                                            {formatBytes(file.size)}
                                        </p>
                                    </div>
                                </div>
                            )}

                            {!disabled && !readOnly ? (
                                <button
                                    type="button"
                                    onClick={(e) => {
                                        e.stopPropagation();
                                        removeFile(idx);
                                    }}
                                    aria-label={removeAria}
                                    title={removeAria}
                                    className="absolute -top-1.5 -right-1.5 size-5 rounded-full bg-background border border-border shadow-xs flex items-center justify-center text-muted-foreground hover:text-destructive hover:border-destructive/50 transition-all cursor-pointer opacity-95 sm:opacity-0 sm:group-hover/att:opacity-100 focus-visible:opacity-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary before:content-[''] before:absolute before:-inset-1"
                                >
                                    <svg
                                        className="size-3"
                                        aria-hidden="true"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth={2.5}
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    >
                                        <line x1="18" y1="6" x2="6" y2="18" />
                                        <line x1="6" y1="6" x2="18" y2="18" />
                                    </svg>
                                </button>
                            ) : null}
                        </div>
                    );
                })}
            </div>
        );
    };

    const resolvedFilesName = filesName
        ? multiple
            ? filesName.endsWith('[]')
                ? filesName
                : `${filesName}[]`
            : filesName.replace(/\[\]$/, '')
        : undefined;

    return (
        <div className={cn('vibe-textarea-prompt w-full', wrapperClassName)}>
            <FieldLabel
                htmlFor={promptId}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${promptId}-description` : undefined}
            />

            <input
                ref={fileInputRef}
                id={resolvedFilesId}
                type="file"
                name={resolvedFilesName}
                accept={accept}
                multiple={multiple}
                disabled={disabled || readOnly}
                tabIndex={-1}
                aria-hidden="true"
                onChange={(e) => {
                    if (e.currentTarget.files?.length) {
                        addFiles(e.currentTarget.files);
                    }
                    if (!resolvedFilesName) e.currentTarget.value = '';
                }}
                className="sr-only"
            />

            <div
                onDragEnter={(e) => {
                    if (!allowDrop || disabled || readOnly) return;
                    e.preventDefault();
                    composerDragDepthRef.current += 1;
                    setComposerDragging(true);
                }}
                onDragOver={(e) => {
                    if (!allowDrop || disabled || readOnly) return;
                    e.preventDefault();
                    setComposerDragging(true);
                }}
                onDragLeave={(e) => {
                    if (!allowDrop) return;
                    e.preventDefault();
                    composerDragDepthRef.current = Math.max(0, composerDragDepthRef.current - 1);
                    if (composerDragDepthRef.current === 0) {
                        setComposerDragging(false);
                    }
                }}
                onDrop={(e) => {
                    if (!allowDrop || disabled || readOnly) return;
                    e.preventDefault();
                    composerDragDepthRef.current = 0;
                    windowDragDepthRef.current = 0;
                    setComposerDragging(false);
                    setPageDragging(false);

                    const { files: droppedFiles, hasUnsupportedEntry } = extractDroppedFiles(e.dataTransfer);
                    if (droppedFiles.length === 0) {
                        notifyRejection([i18n.unsupportedDropError]);
                        return;
                    }
                    addFiles(droppedFiles, { hasUnsupportedEntry });
                }}
                className={cn(
                    'vibe-prompt-composer relative w-full transition-colors duration-150 overflow-visible focus-within:z-20',
                    size === 'sm' && 'vibe-prompt-sm',
                    variantClasses[variant],
                    getFieldAnimationClass(animation, hasError),
                    isDragging && 'ring-4 ring-primary/10',
                    disabled && 'opacity-50 pointer-events-none bg-muted/40 cursor-not-allowed',
                    readOnly && !disabled && 'bg-muted/20',
                    className,
                )}
            >
                {header ? (
                    <div className="px-3.5 pt-2.5 pb-1.5 border-b border-border/60 flex items-center justify-between gap-2 text-xs">
                        {header}
                    </div>
                ) : null}

                {previewPosition !== 'bottom' && renderAttachments('px-3 pt-3 pb-1')}

                <textarea
                    ref={setTextareaRef}
                    id={promptId}
                    name={name}
                    rows={rows}
                    required={required}
                    maxLength={maxLength}
                    disabled={disabled}
                    readOnly={readOnly}
                    placeholder={resolvedPlaceholder}
                    value={currentText}
                    aria-invalid={hasError ? 'true' : 'false'}
                    aria-describedby={describedBy}
                    enterKeyHint={enterToSubmit ? 'send' : undefined}
                    style={{ fieldSizing: 'content', maxHeight } as React.CSSProperties}
                    onPaste={(e) => {
                        userOnPaste?.(e);
                        if (e.defaultPrevented || !allowPaste || disabled || readOnly) return;
                        const cd = e.clipboardData;
                        if (!cd) return;

                        const extracted: File[] = [];
                        if (cd.items?.length) {
                            for (const item of Array.from(cd.items)) {
                                if (item.kind === 'file') {
                                    const file = item.getAsFile();
                                    if (file) extracted.push(normalizeClipboardFile(file));
                                }
                            }
                        }
                        if (extracted.length === 0 && cd.files?.length) {
                            for (const file of Array.from(cd.files)) {
                                extracted.push(normalizeClipboardFile(file));
                            }
                        }

                        if (extracted.length === 0) return;

                        const plainText = (cd.getData('text/plain') || '').trim();
                        const isJustFilename = !plainText || extracted.some((f) => f.name === plainText);
                        if (isJustFilename) {
                            e.preventDefault();
                        }

                        addFiles(extracted);
                    }}
                    onChange={(e) => {
                        const next = e.currentTarget.value;
                        if (!isControlledText) setUncontrolledText(next);
                        onValueChange?.(next);
                        onChange?.(e);
                        syncHeight(e.currentTarget);
                    }}
                    onKeyDown={(e) => {
                        userOnKeyDown?.(e);
                        if (e.defaultPrevented || !enterToSubmit || disabled || readOnly) return;
                        if (e.key !== 'Enter' || e.shiftKey || e.ctrlKey || e.metaKey || e.altKey) return;
                        if (e.nativeEvent.isComposing || e.keyCode === 229) {
                            e.preventDefault();
                            return;
                        }
                        e.preventDefault();
                        void submit();
                    }}
                    className={cn(
                        'block w-full bg-transparent border-0 text-foreground placeholder:text-muted-foreground focus:outline-none focus-visible:outline-none focus-visible:ring-0 resize-none overflow-y-auto scrollbar disabled:cursor-not-allowed read-only:cursor-default',
                        textareaPad,
                        textareaClassName,
                    )}
                    {...props}
                />

                {previewPosition === 'bottom' && renderAttachments('px-3 pb-2 pt-1')}

                <div
                    ref={toolbarRef}
                    role="toolbar"
                    {...({ focusgroup: 'toolbar wrap' } as Record<string, unknown>)}
                    aria-label={i18n.toolbarLabel}
                    aria-controls={promptId}
                    className={cn('vibe-prompt-toolbar flex items-center justify-between gap-2', toolbarPad)}
                >
                    <div className="flex items-center gap-1.5 min-w-0 flex-wrap">
                        {showAttachButton ? (
                            <button
                                type="button"
                                disabled={disabled || readOnly}
                                onClick={() => fileInputRef.current?.click()}
                                aria-label={resolvedAttachAria}
                                title={resolvedAttachAria}
                                className={cn(
                                    'inline-flex items-center justify-center gap-1.5 min-w-8 min-h-8 rounded-full text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted/70 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary disabled:pointer-events-none disabled:opacity-50',
                                    attachLabel ? 'px-2.5' : 'px-2',
                                )}
                            >
                                <svg
                                    className="size-4 shrink-0"
                                    aria-hidden="true"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    strokeWidth={1.8}
                                    strokeLinecap="round"
                                    strokeLinejoin="round"
                                >
                                    <path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                                </svg>
                                {attachLabel ? <span>{attachLabel}</span> : null}
                            </button>
                        ) : null}

                        {toolbarStart ? (
                            toolbarStart
                        ) : showPasteHint && currentFiles.length === 0 ? (
                            <span className="hidden sm:inline text-[11px] text-muted-foreground/75 select-none truncate">
                                {enterToSubmit ? i18n.pasteHint : i18n.pasteHintNoEnter}
                            </span>
                        ) : null}

                        {currentFiles.length > 1 && !disabled && !readOnly ? (
                            <button
                                type="button"
                                onClick={clearFiles}
                                className="inline-flex items-center min-h-7 px-2 rounded-full text-[11px] font-medium text-muted-foreground hover:text-destructive hover:bg-destructive/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                            >
                                {i18n.clearFiles}
                            </button>
                        ) : null}
                    </div>

                    <div className="flex items-center gap-2 shrink-0 ml-auto">
                        {showCount && maxLength ? (
                            <span id={`${promptId}-counter`} className="text-[11px] font-mono text-muted-foreground tabular-nums">
                                {currentText.length}/{maxLength}
                            </span>
                        ) : null}

                        {toolbarEnd}

                        {submitButton ? (
                            submitButton
                        ) : showSubmitButton ? (
                            <button
                                type={loading ? 'button' : submitType}
                                disabled={disabled}
                                aria-disabled={!canSubmit && !loading ? 'true' : 'false'}
                                aria-label={loading ? resolvedStopAria : resolvedSubmitAria}
                                title={loading ? resolvedStopAria : resolvedSubmitAria}
                                onClick={(event) => {
                                    if (disabled) {
                                        event.preventDefault();
                                        return;
                                    }
                                    if (loading) {
                                        event.preventDefault();
                                        onStop?.();
                                        return;
                                    }
                                    if (!canSubmit) {
                                        event.preventDefault();
                                        return;
                                    }
                                    if (submitType === 'submit' && !onSubmitPrompt) {
                                        return;
                                    }
                                    if (submitType === 'submit') {
                                        event.preventDefault();
                                    }
                                    void submit();
                                }}
                                className={cn(
                                    'inline-flex items-center justify-center gap-1.5 min-w-8 min-h-8 rounded-full text-xs font-semibold transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-1',
                                    submitLabel ? 'px-3.5' : 'size-8',
                                    loading
                                        ? 'bg-destructive text-destructive-foreground hover:bg-destructive/90 cursor-pointer shadow-xs'
                                        : canSubmit
                                          ? 'bg-primary text-primary-foreground hover:bg-primary/90 cursor-pointer shadow-xs'
                                          : 'bg-muted text-muted-foreground opacity-60 cursor-not-allowed',
                                )}
                            >
                                {loading ? (
                                    <svg className="size-3.5 fill-current shrink-0" aria-hidden="true" viewBox="0 0 24 24">
                                        <rect x="6" y="6" width="12" height="12" rx="2" />
                                    </svg>
                                ) : (
                                    <svg
                                        className="size-4 shrink-0"
                                        aria-hidden="true"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth={2}
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    >
                                        <path d="M12 19V5" />
                                        <path d="m5 12 7-7 7 7" />
                                    </svg>
                                )}
                                {submitLabel ? <span>{loading ? resolvedStopAria : resolvedSubmitAria}</span> : null}
                            </button>
                        ) : null}
                    </div>
                </div>

                {isDragging ? (
                    <div
                        aria-hidden="true"
                        className={cn(
                            'pointer-events-none absolute -inset-px z-30 flex flex-col items-center justify-center gap-1.5 rounded-[inherit] border-[1.5px] border-dashed border-primary/70 bg-background/85 dark:bg-card/85 backdrop-blur-xs text-primary px-4 text-center',
                            size === 'sm' && 'vibe-prompt-sm',
                        )}
                    >
                        <svg
                            className="size-5 shrink-0"
                            aria-hidden="true"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            strokeWidth={1.8}
                            strokeLinecap="round"
                            strokeLinejoin="round"
                        >
                            <path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                        </svg>
                        <span className="text-xs font-medium tracking-tight">{resolvedDropLabel}</span>
                    </div>
                ) : null}
            </div>

            <p role="status" aria-live="polite" className="sr-only">
                {statusMessage}
            </p>

            <FieldMessage id={promptId} error={resolvedError} info={info} />

            {lightbox && lightboxFile ? (
                <ImageLightbox
                    open={Boolean(lightboxFile)}
                    onOpenChange={(open) => {
                        if (!open) setLightboxFile(null);
                    }}
                    src={lightboxFile.src}
                    alt={lightboxFile.alt}
                    caption={`${lightboxFile.alt} (${formatBytes(lightboxFile.size)})`}
                />
            ) : null}
        </div>
    );
});
