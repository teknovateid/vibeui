import * as React from 'react';
import { cn } from '../lib/cn';
import { Badge } from './Badge';
import { useOptionalChatBlockingContext } from './ChatBlockingContext';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import { ImageLightbox } from './Image';
import { getFieldAnimationClass, type InputAnimation, type InputSize, type InputVariant } from './Input';
import { useOptionalVibeToast } from './Toast';

export type TextareaPromptVariant =
    | Extract<InputVariant, 'default' | 'primary' | 'outline' | 'filled'>
    | 'transparent'
    | 'glass'
    | 'minimal';
export type TextareaPromptLoadingMode = 'stop' | 'spinner';

export interface TextareaPromptSuggestion {
    label?: string;
    prompt: string;
    icon?: React.ReactNode;
    submit?: boolean;
}

export interface TextareaPromptMentionItem {
    id?: string | number;
    label: string;
    name?: string;
    subtitle?: string;
    category?: string;
    trigger?: string;
    avatar?: string;
    image?: string;
    children?: TextareaPromptMentionItem[];
    [key: string]: unknown;
}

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
    sendingLabel?: string;
    loading?: boolean;
    loadingMode?: TextareaPromptLoadingMode;
    clearOnSubmit?: boolean;
    hasContext?: boolean;
    canSubmitWhenEmpty?: boolean;
    locked?: boolean;
    lockMessage?: string;
    suggestions?: Array<string | TextareaPromptSuggestion> | React.ReactNode;
    suggestionAutoSubmit?: boolean;
    onSuggestionSelect?: (item: TextareaPromptSuggestion) => void;
    mentions?: boolean | TextareaPromptMentionItem[];
    mentionTriggers?: string[];
    mentionItems?: TextareaPromptMentionItem[];
    selectedMentions?: TextareaPromptMentionItem[];
    defaultSelectedMentions?: TextareaPromptMentionItem[];
    mentionDebounce?: number;
    mentionMinChars?: number;
    mentionLoading?: boolean;
    mentionEmptyText?: string;
    mentionInsertMode?: 'chip' | 'inline';
    mentionChips?: React.ReactNode;
    onMentionSearch?: (detail: { id: string; trigger: string; query: string }) => void;
    onMentionSelect?: (detail: {
        id: string;
        trigger: string;
        item: TextareaPromptMentionItem;
        parent: TextareaPromptMentionItem | null;
        query: string;
    }) => void;
    onMentionRemove?: (detail: { id: string; item: TextareaPromptMentionItem; index: number }) => void;
    files?: File[];
    onFilesChange?: (files: File[]) => void;
    onValueChange?: (value: string) => void;
    onSubmitPrompt?: (payload: {
        value: string;
        files: File[];
        mentions: TextareaPromptMentionItem[];
    }) => void | Promise<void>;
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
        sendingLabel: 'Sending...',
        stopLabel: 'Stop generating',
        suggestionsLabel: 'Quick prompt suggestions',
        mentionsLabel: 'Mention suggestions',
        mentionsEmpty: 'No matches found',
        mentionsLoading: 'Searching...',
        mentionsBack: 'Back',
        mentionsVariants: ':count variants',
        removeMentionAria: 'Remove :name',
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
        lockedBanner: 'Confirmation required before continuing.',
        lockedJump: 'View confirmation',
    },
    id: {
        placeholder: 'Tulis prompt apa saja, atau tempel / seret file ke sini...',
        toolbarLabel: 'Aksi prompt',
        attachAria: 'Lampirkan file dari perangkat',
        submitLabel: 'Kirim prompt',
        sendingLabel: 'Mengirim...',
        stopLabel: 'Hentikan proses',
        suggestionsLabel: 'Saran prompt cepat',
        mentionsLabel: 'Pilihan tag & entitas',
        mentionsEmpty: 'Tidak ada yang cocok',
        mentionsLoading: 'Mencari...',
        mentionsBack: 'Kembali',
        mentionsVariants: ':count varian',
        removeMentionAria: 'Hapus :name',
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
        lockedBanner: 'Konfirmasi diperlukan sebelum melanjutkan.',
        lockedJump: 'Lihat konfirmasi',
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
            rows = 1,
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
            sendingLabel,
            loading = false,
            loadingMode = 'stop',
            clearOnSubmit = false,
            hasContext = false,
            canSubmitWhenEmpty = false,
            locked = false,
            lockMessage,
            suggestions,
            suggestionAutoSubmit = false,
            onSuggestionSelect,
            mentions = false,
            mentionTriggers = ['@'],
            mentionItems,
            selectedMentions: selectedMentionsProp,
            defaultSelectedMentions = [],
            mentionDebounce = 200,
            mentionMinChars = 0,
            mentionLoading = false,
            mentionEmptyText,
            mentionInsertMode = 'chip',
            mentionChips,
            onMentionSearch,
            onMentionSelect,
            onMentionRemove,
            files: filesProp,
            onFilesChange,
            onPaste: userOnPaste,
            onKeyDown: userOnKeyDown,
            onClick: userOnClick,
            onKeyUp: userOnKeyUp,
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
        const blockingCtx = useOptionalChatBlockingContext();
        const i18n = PROMPT_I18N[resolvePromptLocale(locale || blockingCtx?.locale)];
        const isLockedByConfirm = Boolean(locked) || Boolean(blockingCtx?.isLocked);
        const resolvedLockMessage = lockMessage || blockingCtx?.lockMessage || i18n.lockedBanner;
        const effectiveDisabled = disabled || isLockedByConfirm;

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
        const rootRef = React.useRef<HTMLDivElement | null>(null);
        const toolbarRef = React.useRef<HTMLDivElement | null>(null);
        const fileInputRef = React.useRef<HTMLInputElement | null>(null);
        const mentionListRef = React.useRef<HTMLDivElement | null>(null);
        const pasteSeqRef = React.useRef(0);
        const composerDragDepthRef = React.useRef(0);
        const windowDragDepthRef = React.useRef(0);
        const mentionTimerRef = React.useRef<ReturnType<typeof setTimeout> | null>(null);
        const lastSearchedKeyRef = React.useRef<string | null>(null);
        const dismissedKeyRef = React.useRef<string | null>(null);

        const [uncontrolledText, setUncontrolledText] = React.useState(String(defaultValue ?? ''));
        const [uncontrolledFiles, setUncontrolledFiles] = React.useState<File[]>([]);
        const [uncontrolledMentions, setUncontrolledMentions] = React.useState<TextareaPromptMentionItem[]>(
            () => (Array.isArray(defaultSelectedMentions) ? defaultSelectedMentions : []),
        );
        const [previews, setPreviews] = React.useState<string[]>([]);
        const [composerDragging, setComposerDragging] = React.useState(false);
        const [pageDragging, setPageDragging] = React.useState(false);
        const [clientError, setClientError] = React.useState<string | null>(null);
        const [statusMessage, setStatusMessage] = React.useState('');
        const [lightboxFile, setLightboxFile] = React.useState<{ src: string; alt: string; size: number } | null>(null);

        const [mentionOpen, setMentionOpen] = React.useState(false);
        const [mentionTrigger, setMentionTrigger] = React.useState('@');
        const [mentionQuery, setMentionQuery] = React.useState('');
        const [mentionStart, setMentionStart] = React.useState(-1);
        const [mentionActiveIndex, setMentionActiveIndex] = React.useState(0);
        const [mentionParent, setMentionParent] = React.useState<TextareaPromptMentionItem | null>(null);

        const isControlledText = value !== undefined;
        const currentText = isControlledText ? String(value) : uncontrolledText;
        const isControlledFiles = filesProp !== undefined;
        const currentFiles = isControlledFiles ? filesProp : uncontrolledFiles;
        const isControlledMentions = selectedMentionsProp !== undefined;
        const currentSelectedMentions = isControlledMentions ? selectedMentionsProp : uncontrolledMentions;

        const mentionsEnabled = mentions !== false && mentions !== undefined;
        const isStaticMentions = Array.isArray(mentions) && mentions.length > 0 && !(mentionItems && mentionItems.length > 0);
        const resolvedMentionSource = React.useMemo<TextareaPromptMentionItem[]>(
            () =>
                mentionItems && mentionItems.length > 0
                    ? mentionItems
                    : Array.isArray(mentions)
                      ? mentions
                      : [],
            [mentionItems, mentions],
        );
        const resolvedMentionTriggers = React.useMemo(
            () => (Array.isArray(mentionTriggers) && mentionTriggers.length > 0 ? mentionTriggers.map(String) : ['@']),
            [mentionTriggers],
        );
        const mentionListboxId = `${promptId}-mentions-listbox`;
        const getMentionOptionId = (idx: number) => `${promptId}-mention-option-${idx}`;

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
    const resolvedSendingAria = sendingLabel ?? i18n.sendingLabel;
    const resolvedStopAria = stopLabel ?? i18n.stopLabel;
    const resolvedDropLabel = dropLabel ?? i18n.dropOverlay;
    const resolvedMentionEmptyText = mentionEmptyText ?? i18n.mentionsEmpty;

    const isDragging = allowDrop && !effectiveDisabled && !readOnly && (composerDragging || pageDragging);
    const hasContent =
        currentText.trim().length > 0 ||
        currentFiles.length > 0 ||
        currentSelectedMentions.length > 0 ||
        hasContext ||
        canSubmitWhenEmpty;
    const canSubmit = !effectiveDisabled && !readOnly && !loading && hasContent;

    const filteredMentionItems = React.useMemo(() => {
        const source =
            mentionParent && Array.isArray(mentionParent.children)
                ? mentionParent.children
                : resolvedMentionSource;
        const q = mentionQuery.trim().toLowerCase();
        return source.filter((item) => {
            if (!item || typeof item !== 'object') return false;
            if (item.trigger && mentionTrigger && item.trigger !== mentionTrigger) return false;
            if (!isStaticMentions && !mentionParent) return true;
            if (!q || mentionParent) return true;
            const hay = [item.label, item.name, item.subtitle, item.category].filter(Boolean).join(' ').toLowerCase();
            return hay.includes(q);
        });
    }, [isStaticMentions, mentionParent, mentionQuery, mentionTrigger, resolvedMentionSource]);

    const normalizedSuggestions = React.useMemo<{ isNode: boolean; items: TextareaPromptSuggestion[]; node?: React.ReactNode }>(() => {
        if (!suggestions) return { isNode: false, items: [] };
        if (Array.isArray(suggestions)) {
            const list: TextareaPromptSuggestion[] = [];
            for (const s of suggestions) {
                if (typeof s === 'string' && s.trim() !== '') {
                    list.push({ label: s, prompt: s });
                } else if (s && typeof s === 'object' && 'prompt' in s && (s.label || s.prompt)) {
                    list.push(s as TextareaPromptSuggestion);
                }
            }
            return { isNode: false, items: list };
        }
        return { isNode: true, items: [], node: suggestions };
    }, [suggestions]);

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

    const closeMentions = React.useCallback(() => {
        setMentionOpen(false);
        setMentionParent(null);
        setMentionActiveIndex(0);
        lastSearchedKeyRef.current = null;
        if (mentionTimerRef.current) {
            clearTimeout(mentionTimerRef.current);
            mentionTimerRef.current = null;
        }
    }, []);

    React.useEffect(() => {
        if (!mentionOpen) return;
        const onDocMouseDown = (event: MouseEvent) => {
            if (rootRef.current && !rootRef.current.contains(event.target as Node)) {
                closeMentions();
            }
        };
        document.addEventListener('mousedown', onDocMouseDown);
        return () => document.removeEventListener('mousedown', onDocMouseDown);
    }, [closeMentions, mentionOpen]);

    React.useEffect(() => {
        const list = mentionListRef.current;
        if (!list || !mentionOpen) return;
        const active = list.querySelector<HTMLElement>('[aria-selected="true"]');
        active?.scrollIntoView?.({ block: 'nearest' });
    }, [mentionActiveIndex, mentionOpen, mentionParent]);

    const detectMention = React.useCallback(
        (textOverride?: string, cursorOverride?: number | null) => {
            if (!mentionsEnabled || disabled || readOnly) return;
            const el = textareaRef.current;
            const raw = textOverride ?? el?.value ?? currentText;
            const cursor =
                typeof cursorOverride === 'number'
                    ? cursorOverride
                    : el && typeof el.selectionStart === 'number'
                      ? el.selectionStart
                      : raw.length;
            const beforeCursor = raw.slice(0, cursor);

            let bestIndex = -1;
            let bestTrigger = '';

            for (const trig of resolvedMentionTriggers) {
                if (!trig) continue;
                let searchFrom = beforeCursor.length;
                while (searchFrom >= 0) {
                    const idx = beforeCursor.lastIndexOf(trig, searchFrom);
                    if (idx === -1) break;
                    const charBefore = idx === 0 ? '' : beforeCursor[idx - 1];
                    const validBoundary = idx === 0 || /[\s(\[{]/.test(charBefore);
                    if (validBoundary && idx > bestIndex) {
                        const segment = beforeCursor.slice(idx + trig.length);
                        if (!segment.includes('\n') && !/\s{2,}$/.test(segment) && segment.length <= 40) {
                            bestIndex = idx;
                            bestTrigger = trig;
                        }
                        break;
                    }
                    searchFrom = idx - 1;
                }
            }

            if (bestIndex === -1) {
                dismissedKeyRef.current = null;
                closeMentions();
                return;
            }

            const q = beforeCursor.slice(bestIndex + bestTrigger.length);
            if (q.length < mentionMinChars) {
                dismissedKeyRef.current = null;
                closeMentions();
                return;
            }

            const tokenKey = `${bestIndex}:${bestTrigger}:${q}`;
            if (dismissedKeyRef.current === tokenKey) {
                return;
            }
            dismissedKeyRef.current = null;

            if (mentionOpen && mentionTrigger === bestTrigger && mentionQuery === q && mentionStart === bestIndex) {
                return;
            }

            setMentionTrigger(bestTrigger);
            setMentionQuery(q);
            setMentionStart(bestIndex);
            setMentionParent(null);
            setMentionActiveIndex(0);
            setMentionOpen(true);

            const searchKey = `${bestTrigger}:${q}`;
            if (lastSearchedKeyRef.current === searchKey) return;
            lastSearchedKeyRef.current = searchKey;

            if (mentionTimerRef.current) clearTimeout(mentionTimerRef.current);
            const emit = () => onMentionSearch?.({ id: promptId, trigger: bestTrigger, query: q });
            if (mentionDebounce <= 0) {
                emit();
            } else {
                mentionTimerRef.current = setTimeout(emit, mentionDebounce);
            }
        },
        [
            closeMentions,
            currentText,
            disabled,
            mentionDebounce,
            mentionMinChars,
            mentionOpen,
            mentionQuery,
            mentionStart,
            mentionTrigger,
            mentionsEnabled,
            onMentionSearch,
            promptId,
            readOnly,
            resolvedMentionTriggers,
        ],
    );

    const selectMention = React.useCallback(
        (item: TextareaPromptMentionItem) => {
            if (!item) return;
            const el = textareaRef.current;
            const trig = mentionTrigger || '@';
            const parent = mentionParent;
            const q = mentionQuery;
            const labelText = String(item.label ?? item.name ?? item.id ?? '');

            if (mentionStart >= 0) {
                const raw = el?.value ?? currentText;
                const cursor = el && typeof el.selectionStart === 'number' ? el.selectionStart : raw.length;
                const before = raw.slice(0, mentionStart);
                const after = raw.slice(cursor);
                const insertion = mentionInsertMode === 'inline' ? `${trig}${labelText} ` : '';
                const nextBefore =
                    mentionInsertMode === 'chip' && before.endsWith(' ') && after.startsWith(' ')
                        ? before.slice(0, -1)
                        : before;
                const nextValue = `${nextBefore}${insertion}${after}`;
                const nextCaret = nextBefore.length + insertion.length;

                if (!isControlledText) setUncontrolledText(nextValue);
                onValueChange?.(nextValue);
                if (el) {
                    el.value = nextValue;
                    try {
                        el.setSelectionRange(nextCaret, nextCaret);
                    } catch {
                        // ignore
                    }
                    syncHeight(el);
                }
            }

            const entry: TextareaPromptMentionItem = {
                ...item,
                trigger: trig,
                parentId: parent?.id ?? null,
                parentLabel: parent ? (parent.label ?? parent.name ?? null) : null,
            };

            if (mentionInsertMode === 'chip' && !isControlledMentions) {
                const key = `${trig}:${entry.id ?? labelText}`;
                setUncontrolledMentions((prev) => {
                    const exists = prev.some((m) => `${m.trigger ?? '@'}:${m.id ?? m.label ?? m.name}` === key);
                    return exists ? prev : [...prev, entry];
                });
            }

            dismissedKeyRef.current = null;
            closeMentions();
            setTimeout(() => textareaRef.current?.focus(), 0);
            onMentionSelect?.({ id: promptId, trigger: trig, item: entry, parent, query: q });
        },
        [
            closeMentions,
            currentText,
            isControlledMentions,
            isControlledText,
            mentionInsertMode,
            mentionParent,
            mentionQuery,
            mentionStart,
            mentionTrigger,
            onMentionSelect,
            onValueChange,
            promptId,
        ],
    );

    const removeMention = (idx: number) => {
        if (disabled || readOnly) return;
        const target = currentSelectedMentions[idx];
        if (!target) return;
        if (!isControlledMentions) {
            setUncontrolledMentions((prev) => prev.filter((_, i) => i !== idx));
        }
        onMentionRemove?.({ id: promptId, item: target, index: idx });
    };

    const submitWithPayload = async (textVal: string) => {
        if (disabled || readOnly || loading) return;
        const trimmedHas =
            textVal.trim().length > 0 ||
            currentFiles.length > 0 ||
            currentSelectedMentions.length > 0 ||
            hasContext ||
            canSubmitWhenEmpty;
        if (!trimmedHas) return;
        await onSubmitPrompt?.({
            value: textVal,
            files: currentFiles,
            mentions: currentSelectedMentions,
        });
        if (clearOnSubmit) {
            if (!isControlledText) setUncontrolledText('');
            if (!isControlledFiles) setUncontrolledFiles([]);
            onValueChange?.('');
            onFilesChange?.([]);
            closeMentions();
            if (textareaRef.current && !supportsFieldSizing) {
                textareaRef.current.style.height = 'auto';
            }
        }
    };

    const applySuggestion = (sug: TextareaPromptSuggestion) => {
        if (disabled || readOnly) return;
        const promptText = String(sug.prompt ?? sug.label ?? '');
        if (!isControlledText) setUncontrolledText(promptText);
        onValueChange?.(promptText);
        if (textareaRef.current) {
            textareaRef.current.value = promptText;
            syncHeight(textareaRef.current);
            textareaRef.current.focus();
        }
        onSuggestionSelect?.(sug);
        const shouldSubmit = sug.submit !== undefined ? Boolean(sug.submit) : suggestionAutoSubmit;
        if (shouldSubmit && !loading) {
            void submitWithPayload(promptText);
        }
    };

    const submit = async () => {
        if (!canSubmit) return;
        await submitWithPayload(currentText);
    };

    const [textareaPad, toolbarPad] =
        size === 'sm'
            ? ['px-3 pt-2 pb-1 text-xs leading-relaxed', 'px-2 pb-1.5 pt-0.5']
            : size === 'lg'
              ? ['px-4 pt-3 pb-1.5 text-base leading-relaxed', 'px-3 pb-2.5 pt-1']
              : ['px-3.5 pt-2.5 pb-1 text-sm leading-relaxed', 'px-2.5 pb-2 pt-1'];

    const variantClasses: Record<TextareaPromptVariant, string> = {
        default: hasError
            ? 'bg-card dark:bg-muted/35 border border-destructive focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20'
            : 'bg-card dark:bg-muted/35 border border-border/90 shadow-[0_1px_2px_0_rgb(0_0_0/0.04)] dark:shadow-none hover:border-foreground/20 focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8',
        primary: hasError
            ? 'bg-card dark:bg-muted/35 border border-destructive focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20'
            : 'bg-card dark:bg-muted/35 border border-border/90 shadow-[0_1px_2px_0_rgb(0_0_0/0.04)] dark:shadow-none hover:border-foreground/20 focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8',
        outline: hasError
            ? 'bg-card dark:bg-muted/35 border border-destructive focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20'
            : 'bg-card dark:bg-muted/35 border border-border/90 shadow-[0_1px_2px_0_rgb(0_0_0/0.04)] dark:shadow-none hover:border-foreground/20 focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8',
        filled: hasError
            ? 'bg-destructive/10 border border-destructive focus-within:bg-card focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20'
            : 'bg-muted/60 border border-transparent hover:bg-muted/80 focus-within:bg-card dark:focus-within:bg-muted/45 focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8',
        transparent: hasError
            ? 'bg-transparent border border-destructive focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20'
            : 'bg-transparent border border-border/70 hover:border-border focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8',
        glass: hasError
            ? 'bg-card/60 backdrop-blur-md border border-destructive focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20'
            : 'bg-card/65 backdrop-blur-md border border-border/70 shadow-sm hover:border-foreground/20 focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8',
        minimal: hasError
            ? 'bg-transparent border border-destructive focus-within:ring-1 focus-within:ring-destructive/20'
            : 'bg-transparent border border-transparent hover:bg-muted/30 focus-within:bg-background/70 focus-within:border-border/70',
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
                                <div className="size-16 rounded-xl border border-border bg-muted overflow-hidden shadow-2xs ring-1 ring-inset ring-foreground/5">
                                    {lightbox ? (
                                        <button
                                            type="button"
                                            onClick={() => setLightboxFile({ src: previewUrl, alt: file.name, size: file.size })}
                                            aria-label={previewAria}
                                            title={file.name}
                                            className="block size-full cursor-zoom-in focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                        >
                                            <img
                                                src={previewUrl}
                                                alt={file.name}
                                                className="size-full object-cover transition-transform duration-200 group-hover/att:scale-105"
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
                                    className="absolute -top-1.5 -right-1.5 size-5 rounded-full bg-background/95 dark:bg-card/95 border border-border/90 shadow-sm flex items-center justify-center text-muted-foreground hover:text-destructive hover:border-destructive/50 hover:bg-background transition-all cursor-pointer opacity-90 hover:opacity-100 focus-visible:opacity-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring before:content-[''] before:absolute before:-inset-1"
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
        <div ref={rootRef} className={cn('vibe-textarea-prompt w-full', wrapperClassName)}>
            <FieldLabel
                htmlFor={promptId}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${promptId}-description` : undefined}
            />

            {normalizedSuggestions.isNode ? (
                <div
                    className="vibe-prompt-suggestions flex items-center gap-1.5 overflow-x-auto pb-2"
                    role="group"
                    aria-label={i18n.suggestionsLabel}
                >
                    {normalizedSuggestions.node}
                </div>
            ) : normalizedSuggestions.items.length > 0 ? (
                <div
                    className="vibe-prompt-suggestions flex items-center gap-1.5 overflow-x-auto pb-2"
                    role="group"
                    aria-label={i18n.suggestionsLabel}
                >
                    {normalizedSuggestions.items.map((sug, sIdx) => (
                        <button
                            key={`${sug.label ?? sug.prompt}-${sIdx}`}
                            type="button"
                            disabled={disabled || readOnly}
                            onClick={() => applySuggestion(sug)}
                            className="shrink-0 inline-flex items-center gap-1.5 rounded-full border border-border/80 bg-card hover:bg-muted/70 px-3 py-1.5 text-xs font-medium text-foreground transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary whitespace-nowrap disabled:pointer-events-none disabled:opacity-50"
                        >
                            {sug.icon ? <span aria-hidden="true">{sug.icon}</span> : null}
                            <span>{sug.label ?? sug.prompt}</span>
                        </button>
                    ))}
                </div>
            ) : null}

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

            {isLockedByConfirm ? (
                <div
                    role="note"
                    className="vibe-prompt-lock-banner mb-2 flex items-center justify-between gap-3 rounded-xl border border-border/80 bg-muted/40 px-3 py-2 text-xs text-muted-foreground"
                >
                    <span className="inline-flex items-center gap-2 min-w-0">
                        <span className="size-1.5 rounded-full bg-warning shrink-0" aria-hidden="true" />
                        <svg
                            className="size-3.5 shrink-0 text-muted-foreground"
                            aria-hidden="true"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            strokeWidth={2}
                            strokeLinecap="round"
                            strokeLinejoin="round"
                        >
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        <span className="truncate text-foreground/85">{resolvedLockMessage}</span>
                    </span>
                    {blockingCtx ? (
                        <button
                            type="button"
                            onClick={() => blockingCtx.jumpToBlocking()}
                            className="shrink-0 inline-flex items-center gap-1 rounded-lg border border-border/80 bg-background text-foreground hover:bg-muted px-2.5 py-1 text-[11px] font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            {i18n.lockedJump}
                        </button>
                    ) : null}
                </div>
            ) : null}

            <div
                onDragEnter={(e) => {
                    if (!allowDrop || effectiveDisabled || readOnly) return;
                    e.preventDefault();
                    composerDragDepthRef.current += 1;
                    setComposerDragging(true);
                }}
                onDragOver={(e) => {
                    if (!allowDrop || effectiveDisabled || readOnly) return;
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
                    if (!allowDrop || effectiveDisabled || readOnly) return;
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
                    effectiveDisabled && 'opacity-50 pointer-events-none bg-muted/40 cursor-not-allowed',
                    readOnly && !effectiveDisabled && 'bg-muted/20',
                    className,
                )}
            >
                {header ? (
                    <div className="px-3.5 pt-2.5 pb-1.5 border-b border-border/60 flex items-center justify-between gap-2 text-xs">
                        {header}
                    </div>
                ) : null}

                {mentionChips ? (
                    <div className="vibe-prompt-mention-chips px-3.5 pt-2.5 pb-1 flex flex-wrap items-center gap-1.5">
                        {mentionChips}
                    </div>
                ) : mentionsEnabled && currentSelectedMentions.length > 0 ? (
                    <div className="vibe-prompt-mention-chips px-3.5 pt-2.5 pb-1 flex flex-wrap items-center gap-1.5">
                        {currentSelectedMentions.map((item, idx) => {
                            const tagLabel = String(item.label ?? item.name ?? '');
                            return (
                                <Badge
                                    key={`${String(item.id ?? tagLabel)}-${idx}`}
                                    variant="secondary"
                                    size="md"
                                    className="rounded-full max-w-full h-7 pl-2.5 pr-1.5 border border-border/60 bg-secondary/85 font-medium [&>span]:min-w-0 [&>span]:gap-1.5"
                                    onDismiss={!disabled && !readOnly ? () => removeMention(idx) : undefined}
                                    dismissLabel={i18n.removeMentionAria.replace(':name', tagLabel || 'tag')}
                                >
                                    {item.trigger ? (
                                        <span className="text-primary/80 font-mono font-semibold text-[11px] leading-none shrink-0">
                                            {item.trigger}
                                        </span>
                                    ) : null}
                                    <span className="text-xs font-medium text-foreground leading-none truncate">
                                        {tagLabel}
                                    </span>
                                    {item.subtitle ? (
                                        <>
                                            <span className="h-3 w-px bg-border/80 shrink-0" aria-hidden="true" />
                                            <span className="text-[11px] font-normal text-muted-foreground leading-none truncate max-w-28">
                                                {item.subtitle}
                                            </span>
                                        </>
                                    ) : null}
                                </Badge>
                            );
                        })}
                    </div>
                ) : null}

                {mentionsEnabled && mentionOpen ? (
                    <div
                        id={mentionListboxId}
                        role="listbox"
                        aria-label={i18n.mentionsLabel}
                        className="vibe-prompt-mentions-popover absolute bottom-full left-0 w-full sm:w-92 max-w-full mb-2 z-40 rounded-xl border border-border/80 bg-popover/95 text-popover-foreground backdrop-blur-md shadow-xl shadow-black/20 overflow-hidden"
                    >
                        <div className="flex items-center justify-between gap-2 px-3 py-2 border-b border-border/50 text-[11px] text-muted-foreground">
                            {mentionParent ? (
                                <button
                                    type="button"
                                    onMouseDown={(e) => e.preventDefault()}
                                    onClick={(e) => {
                                        e.stopPropagation();
                                        setMentionParent(null);
                                        setMentionActiveIndex(0);
                                    }}
                                    className="inline-flex items-center gap-1 font-medium text-foreground hover:text-primary transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded px-1 -ml-1"
                                >
                                    <svg
                                        className="size-3.5"
                                        aria-hidden="true"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth={2}
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    >
                                        <path d="m15 18-6-6 6-6" />
                                    </svg>
                                    <span>{i18n.mentionsBack}</span>
                                    <span className="text-muted-foreground">•</span>
                                    <span className="truncate max-w-40">
                                        {mentionParent.label ?? mentionParent.name}
                                    </span>
                                </button>
                            ) : (
                                <span className="flex items-center gap-2 min-w-0">
                                    <Badge
                                        variant="secondary"
                                        size="xs"
                                        className="rounded-md font-mono font-semibold text-foreground px-1.5"
                                    >
                                        {mentionTrigger || '@'}
                                    </Badge>
                                    <span className="truncate font-medium">
                                        {mentionQuery ? mentionQuery : i18n.mentionsLabel}
                                    </span>
                                </span>
                            )}

                            {mentionLoading ? (
                                <span className="inline-flex items-center gap-1 text-muted-foreground shrink-0">
                                    <svg
                                        className="size-3 animate-spin"
                                        aria-hidden="true"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth={2}
                                    >
                                        <circle className="opacity-25" cx="12" cy="12" r="10" />
                                        <path d="M12 2a10 10 0 0 1 10 10" />
                                    </svg>
                                    <span>{i18n.mentionsLoading}</span>
                                </span>
                            ) : (
                                <span className="hidden sm:inline-block text-[10px] text-muted-foreground/65 font-mono tracking-wide shrink-0">
                                    {'↑↓  ↵  Esc'}
                                </span>
                            )}
                        </div>

                        <div ref={mentionListRef} className="max-h-64 overflow-y-auto scrollbar p-1.5 space-y-0.5">
                            {!mentionLoading && filteredMentionItems.length === 0 ? (
                                <div className="px-3 py-4 text-center text-xs text-muted-foreground">
                                    {resolvedMentionEmptyText}
                                </div>
                            ) : null}

                            {filteredMentionItems.map((item, idx) => {
                                const thumb = item.avatar || item.image;
                                const isActive = mentionActiveIndex === idx;
                                return (
                                    <div
                                        key={`${String(item.id ?? item.label ?? idx)}-${idx}`}
                                        id={getMentionOptionId(idx)}
                                        role="option"
                                        aria-selected={isActive ? 'true' : 'false'}
                                        onMouseEnter={() => setMentionActiveIndex(idx)}
                                        onMouseDown={(e) => e.preventDefault()}
                                        onClick={(e) => {
                                            e.preventDefault();
                                            e.stopPropagation();
                                            selectMention(item);
                                        }}
                                        className={cn(
                                            'flex items-center justify-between gap-2.5 px-2 py-2 rounded-lg text-xs cursor-pointer transition-colors',
                                            isActive
                                                ? 'bg-secondary text-secondary-foreground'
                                                : 'text-popover-foreground hover:bg-muted/60',
                                        )}
                                    >
                                        <div className="flex items-center gap-2.5 min-w-0 flex-1">
                                            {thumb ? (
                                                <img
                                                    src={thumb}
                                                    alt={item.label ?? item.name ?? ''}
                                                    className="size-7 rounded-lg object-cover border border-border/60 shrink-0"
                                                    loading="lazy"
                                                />
                                            ) : (
                                                <span
                                                    className={cn(
                                                        'size-7 rounded-lg flex items-center justify-center shrink-0 font-mono text-[11px] font-semibold transition-colors',
                                                        isActive
                                                            ? 'bg-background/80 text-foreground'
                                                            : 'bg-muted/70 text-muted-foreground',
                                                    )}
                                                >
                                                    {item.trigger || mentionTrigger || '@'}
                                                </span>
                                            )}
                                            <div className="min-w-0 flex-1">
                                                <p className="text-[13px] font-medium leading-snug truncate">{item.label ?? item.name}</p>
                                                {item.subtitle ? (
                                                    <p className="text-[11px] text-muted-foreground leading-snug truncate">
                                                        {item.subtitle}
                                                    </p>
                                                ) : null}
                                            </div>
                                        </div>
                                        <div className="flex items-center gap-1.5 shrink-0">
                                            {item.category ? (
                                                <Badge
                                                    variant="ghost"
                                                    size="sm"
                                                    className="rounded-full shrink-0 bg-muted/70 text-muted-foreground font-medium"
                                                >
                                                    {item.category}
                                                </Badge>
                                            ) : null}
                                            {Array.isArray(item.children) && item.children.length > 0 ? (
                                                <button
                                                    type="button"
                                                    onMouseDown={(e) => e.preventDefault()}
                                                    onClick={(e) => {
                                                        e.preventDefault();
                                                        e.stopPropagation();
                                                        setMentionParent(item);
                                                        setMentionActiveIndex(0);
                                                    }}
                                                    title={i18n.mentionsVariants.replace(
                                                        ':count',
                                                        String(item.children.length),
                                                    )}
                                                    className="inline-flex items-center rounded-full cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                                >
                                                    <Badge
                                                        variant="secondary"
                                                        size="sm"
                                                        className="rounded-full shrink-0 bg-foreground/8 hover:bg-foreground/15 text-foreground font-medium"
                                                    >
                                                        <span>
                                                            {i18n.mentionsVariants.replace(
                                                                ':count',
                                                                String(item.children.length),
                                                            )}
                                                        </span>
                                                        <svg
                                                            className="size-3 opacity-70"
                                                            aria-hidden="true"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            strokeWidth={2}
                                                            strokeLinecap="round"
                                                            strokeLinejoin="round"
                                                        >
                                                            <path d="m9 18 6-6-6-6" />
                                                        </svg>
                                                    </Badge>
                                                </button>
                                            ) : null}
                                        </div>
                                    </div>
                                );
                            })}
                        </div>
                    </div>
                ) : null}

                {previewPosition !== 'bottom' && renderAttachments('px-3.5 pt-3 pb-0.5')}

                <textarea
                    ref={setTextareaRef}
                    id={promptId}
                    name={name}
                    rows={rows}
                    required={required}
                    maxLength={maxLength}
                    disabled={effectiveDisabled}
                    readOnly={readOnly}
                    placeholder={resolvedPlaceholder}
                    value={currentText}
                    aria-invalid={hasError ? 'true' : 'false'}
                    aria-describedby={describedBy}
                    enterKeyHint={enterToSubmit ? 'send' : undefined}
                    role={mentionsEnabled ? 'combobox' : undefined}
                    aria-autocomplete={mentionsEnabled ? 'list' : undefined}
                    aria-expanded={mentionsEnabled ? mentionOpen : undefined}
                    aria-controls={mentionsEnabled ? mentionListboxId : undefined}
                    aria-activedescendant={
                        mentionsEnabled && mentionOpen && filteredMentionItems.length > 0
                            ? getMentionOptionId(mentionActiveIndex)
                            : undefined
                    }
                    style={{ fieldSizing: 'content', maxHeight } as React.CSSProperties}
                    onClick={(e) => {
                        userOnClick?.(e);
                        detectMention();
                    }}
                    onKeyUp={(e) => {
                        userOnKeyUp?.(e);
                        if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
                            detectMention();
                        }
                    }}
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
                        const caret = e.currentTarget.selectionStart;
                        if (!isControlledText) setUncontrolledText(next);
                        onValueChange?.(next);
                        onChange?.(e);
                        syncHeight(e.currentTarget);
                        if (mentionsEnabled) {
                            detectMention(next, caret);
                        }
                    }}
                    onKeyDown={(e) => {
                        userOnKeyDown?.(e);
                        if (e.defaultPrevented || disabled || readOnly) return;

                        if (mentionsEnabled && mentionOpen) {
                            if (e.key === 'ArrowDown') {
                                e.preventDefault();
                                e.stopPropagation();
                                if (filteredMentionItems.length > 0) {
                                    setMentionActiveIndex((prev) => (prev + 1) % filteredMentionItems.length);
                                }
                                return;
                            }
                            if (e.key === 'ArrowUp') {
                                e.preventDefault();
                                e.stopPropagation();
                                if (filteredMentionItems.length > 0) {
                                    setMentionActiveIndex(
                                        (prev) => (prev - 1 + filteredMentionItems.length) % filteredMentionItems.length,
                                    );
                                }
                                return;
                            }
                            if (e.key === 'ArrowRight' && filteredMentionItems.length > 0) {
                                const current = filteredMentionItems[mentionActiveIndex];
                                if (current && Array.isArray(current.children) && current.children.length > 0) {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    setMentionParent(current);
                                    setMentionActiveIndex(0);
                                    return;
                                }
                            }
                            if (e.key === 'ArrowLeft' && mentionParent) {
                                e.preventDefault();
                                e.stopPropagation();
                                setMentionParent(null);
                                setMentionActiveIndex(0);
                                return;
                            }
                            if (e.key === 'Escape') {
                                e.preventDefault();
                                e.stopPropagation();
                                dismissedKeyRef.current = `${mentionStart}:${mentionTrigger}:${mentionQuery}`;
                                closeMentions();
                                return;
                            }
                            if ((e.key === 'Enter' || e.key === 'Tab') && !e.shiftKey) {
                                e.preventDefault();
                                e.stopPropagation();
                                if (filteredMentionItems.length > 0) {
                                    selectMention(filteredMentionItems[mentionActiveIndex] || filteredMentionItems[0]);
                                } else {
                                    closeMentions();
                                }
                                return;
                            }
                        }

                        if (!enterToSubmit) return;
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

                {previewPosition === 'bottom' && renderAttachments('px-3.5 pb-1.5 pt-1')}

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
                                disabled={effectiveDisabled || readOnly}
                                onClick={() => fileInputRef.current?.click()}
                                aria-label={resolvedAttachAria}
                                title={resolvedAttachAria}
                                className={cn(
                                    'inline-flex items-center justify-center gap-1.5 min-w-8 min-h-8 rounded-full text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50',
                                    attachLabel ? 'px-2.5' : 'size-8',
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
                            <span className="hidden sm:inline text-[11px] text-muted-foreground/65 select-none truncate">
                                {enterToSubmit ? i18n.pasteHint : i18n.pasteHintNoEnter}
                            </span>
                        ) : null}

                        {currentFiles.length > 1 && !disabled && !readOnly ? (
                            <button
                                type="button"
                                onClick={clearFiles}
                                className="inline-flex items-center min-h-7 px-2 rounded-lg text-[11px] font-medium text-muted-foreground hover:text-destructive hover:bg-destructive/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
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

                        {showSubmitButton ? (
                            submitButton ?? (
                                <button
                                    type={loading ? 'button' : submitType}
                                    disabled={effectiveDisabled || (loading && loadingMode === 'spinner')}
                                    aria-busy={loading && loadingMode === 'spinner' ? 'true' : 'false'}
                                    aria-disabled={!canSubmit && !(loading && loadingMode === 'stop') ? 'true' : 'false'}
                                    aria-label={
                                        loading
                                            ? loadingMode === 'spinner'
                                                ? resolvedSendingAria
                                                : resolvedStopAria
                                            : resolvedSubmitAria
                                    }
                                    title={
                                        loading
                                            ? loadingMode === 'spinner'
                                                ? resolvedSendingAria
                                                : resolvedStopAria
                                            : resolvedSubmitAria
                                    }
                                    onClick={(event) => {
                                        if (effectiveDisabled) {
                                            event.preventDefault();
                                            return;
                                        }
                                        if (loading) {
                                            event.preventDefault();
                                            if (loadingMode === 'stop') onStop?.();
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
                                        'inline-flex items-center justify-center gap-1.5 min-w-8 min-h-8 rounded-full text-xs font-semibold transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-1',
                                        submitLabel ? 'px-3.5' : 'size-8',
                                        loading
                                            ? loadingMode === 'spinner'
                                                ? 'bg-muted text-muted-foreground opacity-80 cursor-wait'
                                                : 'bg-destructive text-destructive-foreground hover:bg-destructive/90 cursor-pointer shadow-xs'
                                            : canSubmit
                                              ? 'bg-primary text-primary-foreground hover:bg-primary/90 active:scale-95 cursor-pointer shadow-xs'
                                              : 'bg-muted/80 text-muted-foreground/60 cursor-not-allowed',
                                    )}
                                >
                                    {loading && loadingMode === 'spinner' ? (
                                        <svg
                                            className="size-4 animate-spin shrink-0"
                                            aria-hidden="true"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                        >
                                            <circle
                                                className="opacity-25"
                                                cx="12"
                                                cy="12"
                                                r="10"
                                                stroke="currentColor"
                                                strokeWidth={3}
                                            />
                                            <path
                                                className="opacity-75"
                                                fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                                            />
                                        </svg>
                                    ) : loading ? (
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
                                    {submitLabel ? (
                                        <span>
                                            {loading
                                                ? loadingMode === 'spinner'
                                                    ? resolvedSendingAria
                                                    : resolvedStopAria
                                                : resolvedSubmitAria}
                                        </span>
                                    ) : null}
                                </button>
                            )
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
