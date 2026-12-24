'use client';
import { cn } from "../lib/cn.js";
import { FieldLabel, FieldMessage, buildDescribedBy } from "./Field.js";
import { Badge } from "./Badge.js";
import { useOptionalVibeToast } from "./Toast.js";
import { useFieldError } from "./Form.js";
import { getFieldAnimationClass } from "./Input.js";
import { useOptionalChatBlockingContext } from "./ChatBlockingContext.js";
import { ImageLightbox } from "./Image.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/TextareaPrompt.tsx
var PROMPT_I18N = {
	en: {
		placeholder: "Ask anything, or paste / drop files here...",
		toolbarLabel: "Prompt actions",
		attachAria: "Attach files from device",
		submitLabel: "Send prompt",
		sendingLabel: "Sending...",
		stopLabel: "Stop generating",
		suggestionsLabel: "Quick prompt suggestions",
		mentionsLabel: "Mention suggestions",
		mentionsEmpty: "No matches found",
		mentionsLoading: "Searching...",
		mentionsBack: "Back",
		mentionsVariants: ":count variants",
		removeMentionAria: "Remove :name",
		dropOverlay: "Drop files here",
		pasteHint: "Paste or drop files • Shift+Enter for new line",
		pasteHintNoEnter: "Paste or drop files to attach",
		previewImageAria: "Preview image :name",
		removeFileAria: "Remove :name",
		clearFiles: "Clear all",
		statusAddedOne: "1 file attached. Total :total.",
		statusAddedMany: ":count files attached. Total :total.",
		statusRemoved: "Removed :name.",
		fileMaxFilesError: "Maximum :count files allowed.",
		fileMaxSizeError: "File ':name' exceeds the :max limit.",
		fileTypeError: "File ':name' does not match accepted formats (:accept).",
		unsupportedFileTitle: "Unsupported file",
		unsupportedDropError: "Only supported files can be dropped here.",
		lockedBanner: "Confirmation required before continuing.",
		lockedJump: "View confirmation"
	},
	id: {
		placeholder: "Tulis prompt apa saja, atau tempel / seret file ke sini...",
		toolbarLabel: "Aksi prompt",
		attachAria: "Lampirkan file dari perangkat",
		submitLabel: "Kirim prompt",
		sendingLabel: "Mengirim...",
		stopLabel: "Hentikan proses",
		suggestionsLabel: "Saran prompt cepat",
		mentionsLabel: "Pilihan tag & entitas",
		mentionsEmpty: "Tidak ada yang cocok",
		mentionsLoading: "Mencari...",
		mentionsBack: "Kembali",
		mentionsVariants: ":count varian",
		removeMentionAria: "Hapus :name",
		dropOverlay: "Lepaskan file di sini",
		pasteHint: "Tempel atau seret file • Shift+Enter baris baru",
		pasteHintNoEnter: "Tempel atau seret file untuk melampirkan",
		previewImageAria: "Pratinjau gambar :name",
		removeFileAria: "Hapus :name",
		clearFiles: "Hapus semua",
		statusAddedOne: "1 file dilampirkan. Total :total.",
		statusAddedMany: ":count file dilampirkan. Total :total.",
		statusRemoved: "Menghapus :name.",
		fileMaxFilesError: "Maksimal :count file diperbolehkan.",
		fileMaxSizeError: "Ukuran file ':name' melebihi batas :max.",
		fileTypeError: "File ':name' tidak sesuai format yang diizinkan (:accept).",
		unsupportedFileTitle: "File tidak didukung",
		unsupportedDropError: "Hanya file yang didukung yang dapat dilepas di sini.",
		lockedBanner: "Konfirmasi diperlukan sebelum melanjutkan.",
		lockedJump: "Lihat konfirmasi"
	}
};
function resolvePromptLocale(explicit) {
	return (explicit ?? (typeof document !== "undefined" ? document.documentElement.lang : "en")).toLowerCase().startsWith("id") ? "id" : "en";
}
function parseBytes(maxSize) {
	if (maxSize === void 0 || maxSize === null || maxSize === "") return null;
	if (typeof maxSize === "number") return Number.isFinite(maxSize) && maxSize > 0 ? maxSize * 1024 * 1024 : null;
	const raw = String(maxSize).trim().toUpperCase();
	const num = Number.parseFloat(raw);
	if (!Number.isFinite(num) || num <= 0) return null;
	if (raw.endsWith("GB")) return num * 1024 * 1024 * 1024;
	if (raw.endsWith("KB")) return num * 1024;
	if (raw.endsWith("B") && !raw.endsWith("MB")) return num;
	return num * 1024 * 1024;
}
function formatBytes(bytes) {
	if (!bytes || bytes <= 0) return "0 B";
	const k = 1024;
	const units = [
		"B",
		"KB",
		"MB",
		"GB"
	];
	const i = Math.min(Math.floor(Math.log(bytes) / Math.log(k)), units.length - 1);
	return `${Number.parseFloat((bytes / Math.pow(k, i)).toFixed(1))} ${units[i]}`;
}
function resolveExtension(name, mime) {
	if (name && name.includes(".")) {
		const ext = name.split(".").pop()?.trim().toLowerCase();
		if (ext && ext.length <= 8) return ext;
	}
	if (mime && mime.includes("/")) {
		const sub = mime.split("/").pop()?.split("+")[0]?.trim().toLowerCase();
		if (sub === "jpeg") return "jpg";
		if (sub === "plain") return "txt";
		if (sub) return sub.slice(0, 8);
	}
	return "file";
}
function matchesAccept(file, acceptString) {
	if (!acceptString || typeof acceptString !== "string") return true;
	const tokens = acceptString.split(",").map((t) => t.trim().toLowerCase()).filter(Boolean);
	if (tokens.length === 0) return true;
	const fileName = (file.name || "").toLowerCase();
	const fileMime = (file.type || "").toLowerCase();
	return tokens.some((token) => {
		if (token === "*" || token === "*/*") return true;
		if (token.startsWith(".")) return fileName.endsWith(token);
		if (token.endsWith("/*")) return fileMime.startsWith(token.slice(0, -1));
		return fileMime === token;
	});
}
function hasDraggedFiles(dataTransfer) {
	const types = dataTransfer?.types;
	if (!types) return false;
	return Array.from(types).includes("Files");
}
function extractDroppedFiles(dataTransfer) {
	const files = [];
	let hasUnsupportedEntry = false;
	const rawItems = dataTransfer?.items ? Array.from(dataTransfer.items) : [];
	if (rawItems.length > 0) for (const item of rawItems) {
		if (item.kind !== "file") {
			hasUnsupportedEntry = true;
			continue;
		}
		const withEntry = item;
		if ((typeof withEntry.webkitGetAsEntry === "function" ? withEntry.webkitGetAsEntry() : null)?.isDirectory) {
			hasUnsupportedEntry = true;
			continue;
		}
		const file = item.getAsFile();
		if (file) files.push(file);
	}
	if (files.length === 0 && !hasUnsupportedEntry && dataTransfer?.files?.length) return {
		files: Array.from(dataTransfer.files),
		hasUnsupportedEntry
	};
	return {
		files,
		hasUnsupportedEntry
	};
}
var TextareaPrompt = React$1.forwardRef(function TextareaPrompt({ id, name, label, description, info, error, errorName, value, defaultValue = "", onChange, onValueChange, onSubmitPrompt, onStop, placeholder, rows = 1, maxHeight = "12rem", size = "md", variant = "primary", animation = false, showCount = false, maxLength, accept, multiple = true, maxFiles = 10, maxSize = "10MB", allowPaste = true, allowDrop = true, preview = true, previewPosition = "top", lightbox = true, filesName, filesId, showAttachButton = true, attachLabel, showPasteHint = true, enterToSubmit = true, showSubmitButton = true, submitLabel, submitType = "button", stopLabel, sendingLabel, loading = false, loadingMode = "stop", clearOnSubmit = false, hasContext = false, canSubmitWhenEmpty = false, locked = false, lockMessage, suggestions, suggestionAutoSubmit = false, onSuggestionSelect, mentions = false, mentionTriggers = ["@"], mentionItems, selectedMentions: selectedMentionsProp, defaultSelectedMentions = [], mentionDebounce = 200, mentionMinChars = 0, mentionLoading = false, mentionEmptyText, mentionInsertMode = "chip", mentionChips, onMentionSearch, onMentionSelect, onMentionRemove, files: filesProp, onFilesChange, onPaste: userOnPaste, onKeyDown: userOnKeyDown, onClick: userOnClick, onKeyUp: userOnKeyUp, disabled = false, readOnly = false, required = false, header, toolbarStart, toolbarEnd, submitButton, dropLabel, locale, textareaClassName, wrapperClassName, className, ...props }, ref) {
	const reactId = React$1.useId();
	const promptId = id ?? name ?? `vibe-prompt-${reactId}`;
	const resolvedFilesId = filesId ?? `${promptId}-files`;
	const formError = useFieldError(errorName ?? name ?? "");
	const toast = useOptionalVibeToast();
	const blockingCtx = useOptionalChatBlockingContext();
	const i18n = PROMPT_I18N[resolvePromptLocale(locale || blockingCtx?.locale)];
	const isLockedByConfirm = Boolean(locked) || Boolean(blockingCtx?.isLocked);
	const resolvedLockMessage = lockMessage || blockingCtx?.lockMessage || i18n.lockedBanner;
	const effectiveDisabled = disabled || isLockedByConfirm;
	const textareaRef = React$1.useRef(null);
	const setTextareaRef = React$1.useCallback((node) => {
		textareaRef.current = node;
		if (typeof ref === "function") ref(node);
		else if (ref) ref.current = node;
	}, [ref]);
	const rootRef = React$1.useRef(null);
	const toolbarRef = React$1.useRef(null);
	const fileInputRef = React$1.useRef(null);
	const mentionListRef = React$1.useRef(null);
	const pasteSeqRef = React$1.useRef(0);
	const composerDragDepthRef = React$1.useRef(0);
	const windowDragDepthRef = React$1.useRef(0);
	const mentionTimerRef = React$1.useRef(null);
	const lastSearchedKeyRef = React$1.useRef(null);
	const dismissedKeyRef = React$1.useRef(null);
	const [uncontrolledText, setUncontrolledText] = React$1.useState(String(defaultValue ?? ""));
	const [uncontrolledFiles, setUncontrolledFiles] = React$1.useState([]);
	const [uncontrolledMentions, setUncontrolledMentions] = React$1.useState(() => Array.isArray(defaultSelectedMentions) ? defaultSelectedMentions : []);
	const [previews, setPreviews] = React$1.useState([]);
	const [composerDragging, setComposerDragging] = React$1.useState(false);
	const [pageDragging, setPageDragging] = React$1.useState(false);
	const [clientError, setClientError] = React$1.useState(null);
	const [statusMessage, setStatusMessage] = React$1.useState("");
	const [lightboxFile, setLightboxFile] = React$1.useState(null);
	const [mentionOpen, setMentionOpen] = React$1.useState(false);
	const [mentionTrigger, setMentionTrigger] = React$1.useState("@");
	const [mentionQuery, setMentionQuery] = React$1.useState("");
	const [mentionStart, setMentionStart] = React$1.useState(-1);
	const [mentionActiveIndex, setMentionActiveIndex] = React$1.useState(0);
	const [mentionParent, setMentionParent] = React$1.useState(null);
	const isControlledText = value !== void 0;
	const currentText = isControlledText ? String(value) : uncontrolledText;
	const isControlledFiles = filesProp !== void 0;
	const currentFiles = isControlledFiles ? filesProp : uncontrolledFiles;
	const isControlledMentions = selectedMentionsProp !== void 0;
	const currentSelectedMentions = isControlledMentions ? selectedMentionsProp : uncontrolledMentions;
	const mentionsEnabled = mentions !== false && mentions !== void 0;
	const isStaticMentions = Array.isArray(mentions) && mentions.length > 0 && !(mentionItems && mentionItems.length > 0);
	const resolvedMentionSource = React$1.useMemo(() => mentionItems && mentionItems.length > 0 ? mentionItems : Array.isArray(mentions) ? mentions : [], [mentionItems, mentions]);
	const resolvedMentionTriggers = React$1.useMemo(() => Array.isArray(mentionTriggers) && mentionTriggers.length > 0 ? mentionTriggers.map(String) : ["@"], [mentionTriggers]);
	const mentionListboxId = `${promptId}-mentions-listbox`;
	const getMentionOptionId = (idx) => `${promptId}-mention-option-${idx}`;
	const resolvedError = error !== void 0 ? error : clientError ?? formError;
	const hasError = Boolean(resolvedError);
	const describedBy = buildDescribedBy(promptId, {
		error: resolvedError,
		description,
		info
	});
	const maxBytes = parseBytes(maxSize);
	const maxSizeLabel = maxBytes !== null ? typeof maxSize === "number" ? `${maxSize}MB` : String(maxSize || "") : "";
	const supportsFieldSizing = typeof CSS !== "undefined" && typeof CSS.supports === "function" && CSS.supports("field-sizing", "content");
	const resolvedPlaceholder = placeholder ?? i18n.placeholder;
	const resolvedAttachAria = attachLabel ?? i18n.attachAria;
	const resolvedSubmitAria = submitLabel ?? i18n.submitLabel;
	const resolvedSendingAria = sendingLabel ?? i18n.sendingLabel;
	const resolvedStopAria = stopLabel ?? i18n.stopLabel;
	const resolvedDropLabel = dropLabel ?? i18n.dropOverlay;
	const resolvedMentionEmptyText = mentionEmptyText ?? i18n.mentionsEmpty;
	const isDragging = allowDrop && !effectiveDisabled && !readOnly && (composerDragging || pageDragging);
	const hasContent = currentText.trim().length > 0 || currentFiles.length > 0 || currentSelectedMentions.length > 0 || hasContext || canSubmitWhenEmpty;
	const canSubmit = !effectiveDisabled && !readOnly && !loading && hasContent;
	const filteredMentionItems = React$1.useMemo(() => {
		const source = mentionParent && Array.isArray(mentionParent.children) ? mentionParent.children : resolvedMentionSource;
		const q = mentionQuery.trim().toLowerCase();
		return source.filter((item) => {
			if (!item || typeof item !== "object") return false;
			if (item.trigger && mentionTrigger && item.trigger !== mentionTrigger) return false;
			if (!isStaticMentions && !mentionParent) return true;
			if (!q || mentionParent) return true;
			return [
				item.label,
				item.name,
				item.subtitle,
				item.category
			].filter(Boolean).join(" ").toLowerCase().includes(q);
		});
	}, [
		isStaticMentions,
		mentionParent,
		mentionQuery,
		mentionTrigger,
		resolvedMentionSource
	]);
	const normalizedSuggestions = React$1.useMemo(() => {
		if (!suggestions) return {
			isNode: false,
			items: []
		};
		if (Array.isArray(suggestions)) {
			const list = [];
			for (const s of suggestions) if (typeof s === "string" && s.trim() !== "") list.push({
				label: s,
				prompt: s
			});
			else if (s && typeof s === "object" && "prompt" in s && (s.label || s.prompt)) list.push(s);
			return {
				isNode: false,
				items: list
			};
		}
		return {
			isNode: true,
			items: [],
			node: suggestions
		};
	}, [suggestions]);
	const announce = React$1.useCallback((text) => {
		setStatusMessage("");
		setTimeout(() => setStatusMessage(text), 20);
	}, []);
	React$1.useEffect(() => {
		if (!preview || typeof URL === "undefined") {
			setPreviews([]);
			return;
		}
		const urls = currentFiles.map((f) => f.type.startsWith("image/") ? URL.createObjectURL(f) : "");
		setPreviews(urls);
		return () => {
			urls.forEach((u) => {
				if (u) URL.revokeObjectURL(u);
			});
		};
	}, [currentFiles, preview]);
	React$1.useEffect(() => {
		const input = fileInputRef.current;
		if (!input || typeof DataTransfer === "undefined") return;
		try {
			if (currentFiles.length === 0) {
				input.value = "";
				return;
			}
			const dt = new DataTransfer();
			currentFiles.forEach((f) => dt.items.add(f));
			input.files = dt.files;
		} catch {}
	}, [currentFiles]);
	React$1.useEffect(() => {
		const bar = toolbarRef.current;
		if (!bar || typeof HTMLElement === "undefined" || "focusGroup" in HTMLElement.prototype) return;
		const getAllControls = () => Array.from(bar.querySelectorAll("button, [role=\"button\"], select"));
		const getItems = () => getAllControls().filter((el) => {
			return !el.disabled && !el.closest("[hidden], [role=\"menu\"], [role=\"listbox\"]");
		});
		const syncTabStops = (active) => {
			const items = getItems();
			const resolvedActive = active && items.includes(active) ? active : items[0];
			for (const el of getAllControls()) el.tabIndex = el === resolvedActive ? 0 : -1;
		};
		syncTabStops();
		const onFocusIn = (event) => {
			const target = event.target;
			if (!target) return;
			if (getItems().includes(target)) syncTabStops(target);
		};
		const onKeyDown = (event) => {
			if (event.target?.closest("[role=\"menu\"], [role=\"listbox\"], input, textarea")) return;
			const items = getItems();
			const activeEl = document.activeElement;
			const idx = activeEl ? items.indexOf(activeEl) : -1;
			if (idx === -1 || items.length < 2) return;
			const rtl = getComputedStyle(bar).direction === "rtl";
			const step = event.key === "ArrowRight" ? rtl ? -1 : 1 : event.key === "ArrowLeft" ? rtl ? 1 : -1 : event.key === "Home" ? -idx : event.key === "End" ? items.length - 1 - idx : 0;
			if (!step && event.key !== "Home" && event.key !== "End") return;
			event.preventDefault();
			const next = items[(idx + step + items.length) % items.length];
			if (next) {
				syncTabStops(next);
				next.focus();
			}
		};
		bar.addEventListener("focusin", onFocusIn);
		bar.addEventListener("keydown", onKeyDown);
		return () => {
			bar.removeEventListener("focusin", onFocusIn);
			bar.removeEventListener("keydown", onKeyDown);
		};
	}, [
		currentFiles.length,
		disabled,
		readOnly,
		loading,
		showAttachButton,
		showSubmitButton
	]);
	React$1.useEffect(() => {
		if (typeof window === "undefined" || !allowDrop || disabled || readOnly) {
			setPageDragging(false);
			windowDragDepthRef.current = 0;
			return;
		}
		const isExternalDropzone = (target) => target instanceof Element && Boolean(target.closest(".vibe-filepond"));
		const onWindowDragEnter = (event) => {
			if (!hasDraggedFiles(event.dataTransfer)) return;
			if (isExternalDropzone(event.target)) return;
			windowDragDepthRef.current += 1;
			setPageDragging(true);
		};
		const onWindowDragOver = (event) => {
			if (!hasDraggedFiles(event.dataTransfer)) return;
			if (isExternalDropzone(event.target)) {
				setPageDragging(false);
				return;
			}
			setPageDragging(true);
		};
		const onWindowDragLeave = (event) => {
			windowDragDepthRef.current = Math.max(0, windowDragDepthRef.current - 1);
			if (windowDragDepthRef.current <= 0 || !event.relatedTarget && (event.target === document.documentElement || event.target === document) || event.clientX <= 0 || event.clientY <= 0 || event.clientX >= window.innerWidth || event.clientY >= window.innerHeight) {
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
		window.addEventListener("dragenter", onWindowDragEnter);
		window.addEventListener("dragover", onWindowDragOver);
		window.addEventListener("dragleave", onWindowDragLeave);
		window.addEventListener("drop", resetDragState);
		window.addEventListener("dragend", resetDragState);
		window.addEventListener("blur", resetDragState);
		return () => {
			window.removeEventListener("dragenter", onWindowDragEnter);
			window.removeEventListener("dragover", onWindowDragOver);
			window.removeEventListener("dragleave", onWindowDragLeave);
			window.removeEventListener("drop", resetDragState);
			window.removeEventListener("dragend", resetDragState);
			window.removeEventListener("blur", resetDragState);
		};
	}, [
		allowDrop,
		disabled,
		readOnly
	]);
	const validateFile = React$1.useCallback((file) => {
		if (accept && !matchesAccept(file, accept)) return i18n.fileTypeError.replace(":name", file.name || "file").replace(":accept", accept);
		if (maxBytes !== null && file.size > maxBytes) return i18n.fileMaxSizeError.replace(":name", file.name || "file").replace(":max", maxSizeLabel || formatBytes(maxBytes));
		return null;
	}, [
		accept,
		i18n.fileMaxSizeError,
		i18n.fileTypeError,
		maxBytes,
		maxSizeLabel
	]);
	const normalizeClipboardFile = React$1.useCallback((file) => {
		const rawName = (file.name || "").trim();
		if (!(!rawName || rawName === "image.png" || rawName === "blob")) return file;
		pasteSeqRef.current += 1;
		const ext = resolveExtension(rawName, file.type);
		const nextName = `${(file.type || "").startsWith("image/") ? "pasted-image" : "pasted-file"}-${pasteSeqRef.current}.${ext}`;
		try {
			return new File([file], nextName, {
				type: file.type || "application/octet-stream",
				lastModified: file.lastModified || Date.now()
			});
		} catch {
			return file;
		}
	}, []);
	const notifyRejection = React$1.useCallback((rejections) => {
		if (rejections.length === 0) return;
		const first = rejections[0];
		setClientError(first);
		announce(first);
		const toastMessage = rejections.length > 1 ? `${first} (+${rejections.length - 1})` : first;
		toast?.error(toastMessage, i18n.unsupportedFileTitle);
	}, [
		announce,
		i18n.unsupportedFileTitle,
		toast
	]);
	const addFiles = React$1.useCallback((incomingList, meta) => {
		if (disabled || readOnly) return;
		const incoming = Array.from(incomingList);
		if (incoming.length === 0 && !meta?.hasUnsupportedEntry) return;
		setClientError(null);
		const rejections = [];
		if (meta?.hasUnsupportedEntry) rejections.push(i18n.unsupportedDropError);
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
			announce(i18n.statusAddedOne.replace(":total", "1"));
			if (rejections.length > 0) notifyRejection(rejections);
			return;
		}
		const nextFiles = [...currentFiles];
		let added = 0;
		for (const file of incoming) {
			if (maxFiles && nextFiles.length >= maxFiles) {
				rejections.push(i18n.fileMaxFilesError.replace(":count", String(maxFiles)));
				break;
			}
			const err = validateFile(file);
			if (err) {
				rejections.push(err);
				continue;
			}
			if (nextFiles.some((existing) => existing.name === file.name && existing.size === file.size && existing.lastModified === file.lastModified)) continue;
			nextFiles.push(file);
			added += 1;
		}
		if (added > 0) {
			if (!isControlledFiles) setUncontrolledFiles(nextFiles);
			onFilesChange?.(nextFiles);
			const status = added === 1 ? i18n.statusAddedOne.replace(":total", String(nextFiles.length)) : i18n.statusAddedMany.replace(":count", String(added)).replace(":total", String(nextFiles.length));
			announce(status);
		}
		if (rejections.length > 0) notifyRejection(rejections);
	}, [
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
		validateFile
	]);
	const removeFile = (idx) => {
		const removed = currentFiles[idx];
		const next = currentFiles.filter((_, i) => i !== idx);
		setClientError(null);
		if (!isControlledFiles) setUncontrolledFiles(next);
		onFilesChange?.(next);
		if (removed) announce(i18n.statusRemoved.replace(":name", removed.name));
	};
	const clearFiles = () => {
		setClientError(null);
		if (!isControlledFiles) setUncontrolledFiles([]);
		onFilesChange?.([]);
	};
	const syncHeight = (el) => {
		if (!el || supportsFieldSizing) return;
		el.style.height = "auto";
		const maxH = (typeof window !== "undefined" ? Number.parseFloat(window.getComputedStyle(el).maxHeight) : NaN) || Number.POSITIVE_INFINITY;
		const nextH = Math.min(el.scrollHeight, maxH);
		el.style.height = `${nextH}px`;
		el.style.overflowY = el.scrollHeight > maxH ? "auto" : "hidden";
	};
	const closeMentions = React$1.useCallback(() => {
		setMentionOpen(false);
		setMentionParent(null);
		setMentionActiveIndex(0);
		lastSearchedKeyRef.current = null;
		if (mentionTimerRef.current) {
			clearTimeout(mentionTimerRef.current);
			mentionTimerRef.current = null;
		}
	}, []);
	React$1.useEffect(() => {
		if (!mentionOpen) return;
		const onDocMouseDown = (event) => {
			if (rootRef.current && !rootRef.current.contains(event.target)) closeMentions();
		};
		document.addEventListener("mousedown", onDocMouseDown);
		return () => document.removeEventListener("mousedown", onDocMouseDown);
	}, [closeMentions, mentionOpen]);
	React$1.useEffect(() => {
		const list = mentionListRef.current;
		if (!list || !mentionOpen) return;
		list.querySelector("[aria-selected=\"true\"]")?.scrollIntoView?.({ block: "nearest" });
	}, [
		mentionActiveIndex,
		mentionOpen,
		mentionParent
	]);
	const detectMention = React$1.useCallback((textOverride, cursorOverride) => {
		if (!mentionsEnabled || disabled || readOnly) return;
		const el = textareaRef.current;
		const raw = textOverride ?? el?.value ?? currentText;
		const cursor = typeof cursorOverride === "number" ? cursorOverride : el && typeof el.selectionStart === "number" ? el.selectionStart : raw.length;
		const beforeCursor = raw.slice(0, cursor);
		let bestIndex = -1;
		let bestTrigger = "";
		for (const trig of resolvedMentionTriggers) {
			if (!trig) continue;
			let searchFrom = beforeCursor.length;
			while (searchFrom >= 0) {
				const idx = beforeCursor.lastIndexOf(trig, searchFrom);
				if (idx === -1) break;
				const charBefore = idx === 0 ? "" : beforeCursor[idx - 1];
				if ((idx === 0 || /[\s(\[{]/.test(charBefore)) && idx > bestIndex) {
					const segment = beforeCursor.slice(idx + trig.length);
					if (!segment.includes("\n") && !/\s{2,}$/.test(segment) && segment.length <= 40) {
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
		if (dismissedKeyRef.current === tokenKey) return;
		dismissedKeyRef.current = null;
		if (mentionOpen && mentionTrigger === bestTrigger && mentionQuery === q && mentionStart === bestIndex) return;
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
		const emit = () => onMentionSearch?.({
			id: promptId,
			trigger: bestTrigger,
			query: q
		});
		if (mentionDebounce <= 0) emit();
		else mentionTimerRef.current = setTimeout(emit, mentionDebounce);
	}, [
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
		resolvedMentionTriggers
	]);
	const selectMention = React$1.useCallback((item) => {
		if (!item) return;
		const el = textareaRef.current;
		const trig = mentionTrigger || "@";
		const parent = mentionParent;
		const q = mentionQuery;
		const labelText = String(item.label ?? item.name ?? item.id ?? "");
		if (mentionStart >= 0) {
			const raw = el?.value ?? currentText;
			const cursor = el && typeof el.selectionStart === "number" ? el.selectionStart : raw.length;
			const before = raw.slice(0, mentionStart);
			const after = raw.slice(cursor);
			const insertion = mentionInsertMode === "inline" ? `${trig}${labelText} ` : "";
			const nextBefore = mentionInsertMode === "chip" && before.endsWith(" ") && after.startsWith(" ") ? before.slice(0, -1) : before;
			const nextValue = `${nextBefore}${insertion}${after}`;
			const nextCaret = nextBefore.length + insertion.length;
			if (!isControlledText) setUncontrolledText(nextValue);
			onValueChange?.(nextValue);
			if (el) {
				el.value = nextValue;
				try {
					el.setSelectionRange(nextCaret, nextCaret);
				} catch {}
				syncHeight(el);
			}
		}
		const entry = {
			...item,
			trigger: trig,
			parentId: parent?.id ?? null,
			parentLabel: parent ? parent.label ?? parent.name ?? null : null
		};
		if (mentionInsertMode === "chip" && !isControlledMentions) {
			const key = `${trig}:${entry.id ?? labelText}`;
			setUncontrolledMentions((prev) => {
				return prev.some((m) => `${m.trigger ?? "@"}:${m.id ?? m.label ?? m.name}` === key) ? prev : [...prev, entry];
			});
		}
		dismissedKeyRef.current = null;
		closeMentions();
		setTimeout(() => textareaRef.current?.focus(), 0);
		onMentionSelect?.({
			id: promptId,
			trigger: trig,
			item: entry,
			parent,
			query: q
		});
	}, [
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
		promptId
	]);
	const removeMention = (idx) => {
		if (disabled || readOnly) return;
		const target = currentSelectedMentions[idx];
		if (!target) return;
		if (!isControlledMentions) setUncontrolledMentions((prev) => prev.filter((_, i) => i !== idx));
		onMentionRemove?.({
			id: promptId,
			item: target,
			index: idx
		});
	};
	const submitWithPayload = async (textVal) => {
		if (disabled || readOnly || loading) return;
		if (!(textVal.trim().length > 0 || currentFiles.length > 0 || currentSelectedMentions.length > 0 || hasContext || canSubmitWhenEmpty)) return;
		await onSubmitPrompt?.({
			value: textVal,
			files: currentFiles,
			mentions: currentSelectedMentions
		});
		if (clearOnSubmit) {
			if (!isControlledText) setUncontrolledText("");
			if (!isControlledFiles) setUncontrolledFiles([]);
			onValueChange?.("");
			onFilesChange?.([]);
			closeMentions();
			if (textareaRef.current && !supportsFieldSizing) textareaRef.current.style.height = "auto";
		}
	};
	const applySuggestion = (sug) => {
		if (disabled || readOnly) return;
		const promptText = String(sug.prompt ?? sug.label ?? "");
		if (!isControlledText) setUncontrolledText(promptText);
		onValueChange?.(promptText);
		if (textareaRef.current) {
			textareaRef.current.value = promptText;
			syncHeight(textareaRef.current);
			textareaRef.current.focus();
		}
		onSuggestionSelect?.(sug);
		if ((sug.submit !== void 0 ? Boolean(sug.submit) : suggestionAutoSubmit) && !loading) submitWithPayload(promptText);
	};
	const submit = async () => {
		if (!canSubmit) return;
		await submitWithPayload(currentText);
	};
	const [textareaPad, toolbarPad] = size === "sm" ? ["px-3 pt-2 pb-1 text-xs leading-relaxed", "px-2 pb-1.5 pt-0.5"] : size === "lg" ? ["px-4 pt-3 pb-1.5 text-base leading-relaxed", "px-3 pb-2.5 pt-1"] : ["px-3.5 pt-2.5 pb-1 text-sm leading-relaxed", "px-2.5 pb-2 pt-1"];
	const variantClasses = {
		default: hasError ? "bg-card dark:bg-muted/35 border border-destructive focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20" : "bg-card dark:bg-muted/35 border border-border/90 shadow-[0_1px_2px_0_rgb(0_0_0/0.04)] dark:shadow-none hover:border-foreground/20 focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8",
		primary: hasError ? "bg-card dark:bg-muted/35 border border-destructive focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20" : "bg-card dark:bg-muted/35 border border-border/90 shadow-[0_1px_2px_0_rgb(0_0_0/0.04)] dark:shadow-none hover:border-foreground/20 focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8",
		outline: hasError ? "bg-card dark:bg-muted/35 border border-destructive focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20" : "bg-card dark:bg-muted/35 border border-border/90 shadow-[0_1px_2px_0_rgb(0_0_0/0.04)] dark:shadow-none hover:border-foreground/20 focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8",
		filled: hasError ? "bg-destructive/10 border border-destructive focus-within:bg-card focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20" : "bg-muted/60 border border-transparent hover:bg-muted/80 focus-within:bg-card dark:focus-within:bg-muted/45 focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8",
		transparent: hasError ? "bg-transparent border border-destructive focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20" : "bg-transparent border border-border/70 hover:border-border focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8",
		glass: hasError ? "bg-card/60 backdrop-blur-md border border-destructive focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20" : "bg-card/65 backdrop-blur-md border border-border/70 shadow-sm hover:border-foreground/20 focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8",
		minimal: hasError ? "bg-transparent border border-destructive focus-within:ring-1 focus-within:ring-destructive/20" : "bg-transparent border border-transparent hover:bg-muted/30 focus-within:bg-background/70 focus-within:border-border/70"
	};
	const renderAttachments = (paddingClass) => {
		if (!preview || currentFiles.length === 0) return null;
		return /* @__PURE__ */ jsx("div", {
			className: cn("vibe-prompt-attachments flex flex-wrap items-center gap-2", paddingClass),
			children: currentFiles.map((file, idx) => {
				const previewUrl = previews[idx];
				const isImage = file.type.startsWith("image/") && Boolean(previewUrl);
				const ext = resolveExtension(file.name, file.type).toUpperCase();
				const previewAria = i18n.previewImageAria.replace(":name", file.name);
				const removeAria = i18n.removeFileAria.replace(":name", file.name);
				return /* @__PURE__ */ jsxs("div", {
					className: "relative group/att shrink-0",
					children: [isImage ? /* @__PURE__ */ jsx("div", {
						className: "size-16 rounded-xl border border-border bg-muted overflow-hidden shadow-2xs ring-1 ring-inset ring-foreground/5",
						children: lightbox ? /* @__PURE__ */ jsx("button", {
							type: "button",
							onClick: () => setLightboxFile({
								src: previewUrl,
								alt: file.name,
								size: file.size
							}),
							"aria-label": previewAria,
							title: file.name,
							className: "block size-full cursor-zoom-in focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
							children: /* @__PURE__ */ jsx("img", {
								src: previewUrl,
								alt: file.name,
								className: "size-full object-cover transition-transform duration-200 group-hover/att:scale-105"
							})
						}) : /* @__PURE__ */ jsx("img", {
							src: previewUrl,
							alt: file.name,
							className: "size-full object-cover"
						})
					}) : /* @__PURE__ */ jsxs("div", {
						className: "size-16 rounded-xl border border-border bg-muted overflow-hidden shadow-2xs p-1.5 flex flex-col justify-between text-left select-none",
						title: `${file.name} (${formatBytes(file.size)})`,
						children: [/* @__PURE__ */ jsxs("div", {
							className: "flex items-center gap-1 min-w-0 pr-1",
							children: [/* @__PURE__ */ jsx("div", {
								className: "size-5 rounded-md bg-background/80 border border-border/80 flex items-center justify-center shrink-0 text-muted-foreground",
								children: /* @__PURE__ */ jsxs("svg", {
									className: "size-3",
									"aria-hidden": "true",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: 1.75,
									strokeLinecap: "round",
									strokeLinejoin: "round",
									children: [/* @__PURE__ */ jsx("path", { d: "M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" }), /* @__PURE__ */ jsx("polyline", { points: "14 2 14 8 20 8" })]
								})
							}), /* @__PURE__ */ jsx("span", {
								className: "text-[9px] font-bold leading-none tracking-tight uppercase text-muted-foreground truncate",
								children: ext.slice(0, 4)
							})]
						}), /* @__PURE__ */ jsxs("div", {
							className: "min-w-0",
							children: [/* @__PURE__ */ jsx("p", {
								className: "text-[10px] font-medium text-foreground leading-tight truncate",
								children: file.name
							}), /* @__PURE__ */ jsx("p", {
								className: "text-[9px] text-muted-foreground leading-tight truncate tabular-nums mt-0.5",
								children: formatBytes(file.size)
							})]
						})]
					}), !disabled && !readOnly ? /* @__PURE__ */ jsx("button", {
						type: "button",
						onClick: (e) => {
							e.stopPropagation();
							removeFile(idx);
						},
						"aria-label": removeAria,
						title: removeAria,
						className: "absolute -top-1.5 -right-1.5 size-5 rounded-full bg-background/95 dark:bg-card/95 border border-border/90 shadow-sm flex items-center justify-center text-muted-foreground hover:text-destructive hover:border-destructive/50 hover:bg-background transition-all cursor-pointer opacity-90 hover:opacity-100 focus-visible:opacity-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring before:content-[''] before:absolute before:-inset-1",
						children: /* @__PURE__ */ jsxs("svg", {
							className: "size-3",
							"aria-hidden": "true",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: 2.5,
							strokeLinecap: "round",
							strokeLinejoin: "round",
							children: [/* @__PURE__ */ jsx("line", {
								x1: "18",
								y1: "6",
								x2: "6",
								y2: "18"
							}), /* @__PURE__ */ jsx("line", {
								x1: "6",
								y1: "6",
								x2: "18",
								y2: "18"
							})]
						})
					}) : null]
				}, `${file.name}-${file.size}-${idx}`);
			})
		});
	};
	const resolvedFilesName = filesName ? multiple ? filesName.endsWith("[]") ? filesName : `${filesName}[]` : filesName.replace(/\[\]$/, "") : void 0;
	return /* @__PURE__ */ jsxs("div", {
		ref: rootRef,
		className: cn("vibe-textarea-prompt w-full", wrapperClassName),
		children: [
			/* @__PURE__ */ jsx(FieldLabel, {
				htmlFor: promptId,
				label,
				required,
				description,
				descriptionId: description ? `${promptId}-description` : void 0
			}),
			normalizedSuggestions.isNode ? /* @__PURE__ */ jsx("div", {
				className: "vibe-prompt-suggestions flex items-center gap-1.5 overflow-x-auto pb-2",
				role: "group",
				"aria-label": i18n.suggestionsLabel,
				children: normalizedSuggestions.node
			}) : normalizedSuggestions.items.length > 0 ? /* @__PURE__ */ jsx("div", {
				className: "vibe-prompt-suggestions flex items-center gap-1.5 overflow-x-auto pb-2",
				role: "group",
				"aria-label": i18n.suggestionsLabel,
				children: normalizedSuggestions.items.map((sug, sIdx) => /* @__PURE__ */ jsxs("button", {
					type: "button",
					disabled: disabled || readOnly,
					onClick: () => applySuggestion(sug),
					className: "shrink-0 inline-flex items-center gap-1.5 rounded-full border border-border/80 bg-card hover:bg-muted/70 px-3 py-1.5 text-xs font-medium text-foreground transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary whitespace-nowrap disabled:pointer-events-none disabled:opacity-50",
					children: [sug.icon ? /* @__PURE__ */ jsx("span", {
						"aria-hidden": "true",
						children: sug.icon
					}) : null, /* @__PURE__ */ jsx("span", { children: sug.label ?? sug.prompt })]
				}, `${sug.label ?? sug.prompt}-${sIdx}`))
			}) : null,
			/* @__PURE__ */ jsx("input", {
				ref: fileInputRef,
				id: resolvedFilesId,
				type: "file",
				name: resolvedFilesName,
				accept,
				multiple,
				disabled: disabled || readOnly,
				tabIndex: -1,
				"aria-hidden": "true",
				onChange: (e) => {
					if (e.currentTarget.files?.length) addFiles(e.currentTarget.files);
					if (!resolvedFilesName) e.currentTarget.value = "";
				},
				className: "sr-only"
			}),
			isLockedByConfirm ? /* @__PURE__ */ jsxs("div", {
				role: "note",
				className: "vibe-prompt-lock-banner mb-2 flex items-center justify-between gap-3 rounded-xl border border-border/80 bg-muted/40 px-3 py-2 text-xs text-muted-foreground",
				children: [/* @__PURE__ */ jsxs("span", {
					className: "inline-flex items-center gap-2 min-w-0",
					children: [
						/* @__PURE__ */ jsx("span", {
							className: "size-1.5 rounded-full bg-warning shrink-0",
							"aria-hidden": "true"
						}),
						/* @__PURE__ */ jsxs("svg", {
							className: "size-3.5 shrink-0 text-muted-foreground",
							"aria-hidden": "true",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: 2,
							strokeLinecap: "round",
							strokeLinejoin: "round",
							children: [/* @__PURE__ */ jsx("rect", {
								width: "18",
								height: "11",
								x: "3",
								y: "11",
								rx: "2",
								ry: "2"
							}), /* @__PURE__ */ jsx("path", { d: "M7 11V7a5 5 0 0 1 10 0v4" })]
						}),
						/* @__PURE__ */ jsx("span", {
							className: "truncate text-foreground/85",
							children: resolvedLockMessage
						})
					]
				}), blockingCtx ? /* @__PURE__ */ jsx("button", {
					type: "button",
					onClick: () => blockingCtx.jumpToBlocking(),
					className: "shrink-0 inline-flex items-center gap-1 rounded-lg border border-border/80 bg-background text-foreground hover:bg-muted px-2.5 py-1 text-[11px] font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
					children: i18n.lockedJump
				}) : null]
			}) : null,
			/* @__PURE__ */ jsxs("div", {
				onDragEnter: (e) => {
					if (!allowDrop || effectiveDisabled || readOnly) return;
					e.preventDefault();
					composerDragDepthRef.current += 1;
					setComposerDragging(true);
				},
				onDragOver: (e) => {
					if (!allowDrop || effectiveDisabled || readOnly) return;
					e.preventDefault();
					setComposerDragging(true);
				},
				onDragLeave: (e) => {
					if (!allowDrop) return;
					e.preventDefault();
					composerDragDepthRef.current = Math.max(0, composerDragDepthRef.current - 1);
					if (composerDragDepthRef.current === 0) setComposerDragging(false);
				},
				onDrop: (e) => {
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
				},
				className: cn("vibe-prompt-composer relative w-full transition-colors duration-150 overflow-visible focus-within:z-20", size === "sm" && "vibe-prompt-sm", variantClasses[variant], getFieldAnimationClass(animation, hasError), isDragging && "ring-4 ring-primary/10", effectiveDisabled && "opacity-50 pointer-events-none bg-muted/40 cursor-not-allowed", readOnly && !effectiveDisabled && "bg-muted/20", className),
				children: [
					header ? /* @__PURE__ */ jsx("div", {
						className: "px-3.5 pt-2.5 pb-1.5 border-b border-border/60 flex items-center justify-between gap-2 text-xs",
						children: header
					}) : null,
					mentionChips ? /* @__PURE__ */ jsx("div", {
						className: "vibe-prompt-mention-chips px-3.5 pt-2.5 pb-1 flex flex-wrap items-center gap-1.5",
						children: mentionChips
					}) : mentionsEnabled && currentSelectedMentions.length > 0 ? /* @__PURE__ */ jsx("div", {
						className: "vibe-prompt-mention-chips px-3.5 pt-2.5 pb-1 flex flex-wrap items-center gap-1.5",
						children: currentSelectedMentions.map((item, idx) => {
							const tagLabel = String(item.label ?? item.name ?? "");
							return /* @__PURE__ */ jsxs(Badge, {
								variant: "secondary",
								size: "md",
								className: "rounded-full max-w-full h-7 pl-2.5 pr-1.5 border border-border/60 bg-secondary/85 font-medium [&>span]:min-w-0 [&>span]:gap-1.5",
								onDismiss: !disabled && !readOnly ? () => removeMention(idx) : void 0,
								dismissLabel: i18n.removeMentionAria.replace(":name", tagLabel || "tag"),
								children: [
									item.trigger ? /* @__PURE__ */ jsx("span", {
										className: "text-primary/80 font-mono font-semibold text-[11px] leading-none shrink-0",
										children: item.trigger
									}) : null,
									/* @__PURE__ */ jsx("span", {
										className: "text-xs font-medium text-foreground leading-none truncate",
										children: tagLabel
									}),
									item.subtitle ? /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx("span", {
										className: "h-3 w-px bg-border/80 shrink-0",
										"aria-hidden": "true"
									}), /* @__PURE__ */ jsx("span", {
										className: "text-[11px] font-normal text-muted-foreground leading-none truncate max-w-28",
										children: item.subtitle
									})] }) : null
								]
							}, `${String(item.id ?? tagLabel)}-${idx}`);
						})
					}) : null,
					mentionsEnabled && mentionOpen ? /* @__PURE__ */ jsxs("div", {
						id: mentionListboxId,
						role: "listbox",
						"aria-label": i18n.mentionsLabel,
						className: "vibe-prompt-mentions-popover absolute bottom-full left-0 w-full sm:w-92 max-w-full mb-2 z-40 rounded-xl border border-border/80 bg-popover/95 text-popover-foreground backdrop-blur-md shadow-xl shadow-black/20 overflow-hidden",
						children: [/* @__PURE__ */ jsxs("div", {
							className: "flex items-center justify-between gap-2 px-3 py-2 border-b border-border/50 text-[11px] text-muted-foreground",
							children: [mentionParent ? /* @__PURE__ */ jsxs("button", {
								type: "button",
								onMouseDown: (e) => e.preventDefault(),
								onClick: (e) => {
									e.stopPropagation();
									setMentionParent(null);
									setMentionActiveIndex(0);
								},
								className: "inline-flex items-center gap-1 font-medium text-foreground hover:text-primary transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded px-1 -ml-1",
								children: [
									/* @__PURE__ */ jsx("svg", {
										className: "size-3.5",
										"aria-hidden": "true",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: 2,
										strokeLinecap: "round",
										strokeLinejoin: "round",
										children: /* @__PURE__ */ jsx("path", { d: "m15 18-6-6 6-6" })
									}),
									/* @__PURE__ */ jsx("span", { children: i18n.mentionsBack }),
									/* @__PURE__ */ jsx("span", {
										className: "text-muted-foreground",
										children: "•"
									}),
									/* @__PURE__ */ jsx("span", {
										className: "truncate max-w-40",
										children: mentionParent.label ?? mentionParent.name
									})
								]
							}) : /* @__PURE__ */ jsxs("span", {
								className: "flex items-center gap-2 min-w-0",
								children: [/* @__PURE__ */ jsx(Badge, {
									variant: "secondary",
									size: "xs",
									className: "rounded-md font-mono font-semibold text-foreground px-1.5",
									children: mentionTrigger || "@"
								}), /* @__PURE__ */ jsx("span", {
									className: "truncate font-medium",
									children: mentionQuery ? mentionQuery : i18n.mentionsLabel
								})]
							}), mentionLoading ? /* @__PURE__ */ jsxs("span", {
								className: "inline-flex items-center gap-1 text-muted-foreground shrink-0",
								children: [/* @__PURE__ */ jsxs("svg", {
									className: "size-3 animate-spin",
									"aria-hidden": "true",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: 2,
									children: [/* @__PURE__ */ jsx("circle", {
										className: "opacity-25",
										cx: "12",
										cy: "12",
										r: "10"
									}), /* @__PURE__ */ jsx("path", { d: "M12 2a10 10 0 0 1 10 10" })]
								}), /* @__PURE__ */ jsx("span", { children: i18n.mentionsLoading })]
							}) : /* @__PURE__ */ jsx("span", {
								className: "hidden sm:inline-block text-[10px] text-muted-foreground/65 font-mono tracking-wide shrink-0",
								children: "↑↓  ↵  Esc"
							})]
						}), /* @__PURE__ */ jsxs("div", {
							ref: mentionListRef,
							className: "max-h-64 overflow-y-auto scrollbar p-1.5 space-y-0.5",
							children: [!mentionLoading && filteredMentionItems.length === 0 ? /* @__PURE__ */ jsx("div", {
								className: "px-3 py-4 text-center text-xs text-muted-foreground",
								children: resolvedMentionEmptyText
							}) : null, filteredMentionItems.map((item, idx) => {
								const thumb = item.avatar || item.image;
								const isActive = mentionActiveIndex === idx;
								return /* @__PURE__ */ jsxs("div", {
									id: getMentionOptionId(idx),
									role: "option",
									"aria-selected": isActive ? "true" : "false",
									onMouseEnter: () => setMentionActiveIndex(idx),
									onMouseDown: (e) => e.preventDefault(),
									onClick: (e) => {
										e.preventDefault();
										e.stopPropagation();
										selectMention(item);
									},
									className: cn("flex items-center justify-between gap-2.5 px-2 py-2 rounded-lg text-xs cursor-pointer transition-colors", isActive ? "bg-secondary text-secondary-foreground" : "text-popover-foreground hover:bg-muted/60"),
									children: [/* @__PURE__ */ jsxs("div", {
										className: "flex items-center gap-2.5 min-w-0 flex-1",
										children: [thumb ? /* @__PURE__ */ jsx("img", {
											src: thumb,
											alt: item.label ?? item.name ?? "",
											className: "size-7 rounded-lg object-cover border border-border/60 shrink-0",
											loading: "lazy"
										}) : /* @__PURE__ */ jsx("span", {
											className: cn("size-7 rounded-lg flex items-center justify-center shrink-0 font-mono text-[11px] font-semibold transition-colors", isActive ? "bg-background/80 text-foreground" : "bg-muted/70 text-muted-foreground"),
											children: item.trigger || mentionTrigger || "@"
										}), /* @__PURE__ */ jsxs("div", {
											className: "min-w-0 flex-1",
											children: [/* @__PURE__ */ jsx("p", {
												className: "text-[13px] font-medium leading-snug truncate",
												children: item.label ?? item.name
											}), item.subtitle ? /* @__PURE__ */ jsx("p", {
												className: "text-[11px] text-muted-foreground leading-snug truncate",
												children: item.subtitle
											}) : null]
										})]
									}), /* @__PURE__ */ jsxs("div", {
										className: "flex items-center gap-1.5 shrink-0",
										children: [item.category ? /* @__PURE__ */ jsx(Badge, {
											variant: "ghost",
											size: "sm",
											className: "rounded-full shrink-0 bg-muted/70 text-muted-foreground font-medium",
											children: item.category
										}) : null, Array.isArray(item.children) && item.children.length > 0 ? /* @__PURE__ */ jsx("button", {
											type: "button",
											onMouseDown: (e) => e.preventDefault(),
											onClick: (e) => {
												e.preventDefault();
												e.stopPropagation();
												setMentionParent(item);
												setMentionActiveIndex(0);
											},
											title: i18n.mentionsVariants.replace(":count", String(item.children.length)),
											className: "inline-flex items-center rounded-full cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
											children: /* @__PURE__ */ jsxs(Badge, {
												variant: "secondary",
												size: "sm",
												className: "rounded-full shrink-0 bg-foreground/8 hover:bg-foreground/15 text-foreground font-medium",
												children: [/* @__PURE__ */ jsx("span", { children: i18n.mentionsVariants.replace(":count", String(item.children.length)) }), /* @__PURE__ */ jsx("svg", {
													className: "size-3 opacity-70",
													"aria-hidden": "true",
													viewBox: "0 0 24 24",
													fill: "none",
													stroke: "currentColor",
													strokeWidth: 2,
													strokeLinecap: "round",
													strokeLinejoin: "round",
													children: /* @__PURE__ */ jsx("path", { d: "m9 18 6-6-6-6" })
												})]
											})
										}) : null]
									})]
								}, `${String(item.id ?? item.label ?? idx)}-${idx}`);
							})]
						})]
					}) : null,
					previewPosition !== "bottom" && renderAttachments("px-3.5 pt-3 pb-0.5"),
					/* @__PURE__ */ jsx("textarea", {
						ref: setTextareaRef,
						id: promptId,
						name,
						rows,
						required,
						maxLength,
						disabled: effectiveDisabled,
						readOnly,
						placeholder: resolvedPlaceholder,
						value: currentText,
						"aria-invalid": hasError ? "true" : "false",
						"aria-describedby": describedBy,
						enterKeyHint: enterToSubmit ? "send" : void 0,
						role: mentionsEnabled ? "combobox" : void 0,
						"aria-autocomplete": mentionsEnabled ? "list" : void 0,
						"aria-expanded": mentionsEnabled ? mentionOpen : void 0,
						"aria-controls": mentionsEnabled ? mentionListboxId : void 0,
						"aria-activedescendant": mentionsEnabled && mentionOpen && filteredMentionItems.length > 0 ? getMentionOptionId(mentionActiveIndex) : void 0,
						style: {
							fieldSizing: "content",
							maxHeight
						},
						onClick: (e) => {
							userOnClick?.(e);
							detectMention();
						},
						onKeyUp: (e) => {
							userOnKeyUp?.(e);
							if (e.key === "ArrowLeft" || e.key === "ArrowRight") detectMention();
						},
						onPaste: (e) => {
							userOnPaste?.(e);
							if (e.defaultPrevented || !allowPaste || disabled || readOnly) return;
							const cd = e.clipboardData;
							if (!cd) return;
							const extracted = [];
							if (cd.items?.length) {
								for (const item of Array.from(cd.items)) if (item.kind === "file") {
									const file = item.getAsFile();
									if (file) extracted.push(normalizeClipboardFile(file));
								}
							}
							if (extracted.length === 0 && cd.files?.length) for (const file of Array.from(cd.files)) extracted.push(normalizeClipboardFile(file));
							if (extracted.length === 0) return;
							const plainText = (cd.getData("text/plain") || "").trim();
							if (!plainText || extracted.some((f) => f.name === plainText)) e.preventDefault();
							addFiles(extracted);
						},
						onChange: (e) => {
							const next = e.currentTarget.value;
							const caret = e.currentTarget.selectionStart;
							if (!isControlledText) setUncontrolledText(next);
							onValueChange?.(next);
							onChange?.(e);
							syncHeight(e.currentTarget);
							if (mentionsEnabled) detectMention(next, caret);
						},
						onKeyDown: (e) => {
							userOnKeyDown?.(e);
							if (e.defaultPrevented || disabled || readOnly) return;
							if (mentionsEnabled && mentionOpen) {
								if (e.key === "ArrowDown") {
									e.preventDefault();
									e.stopPropagation();
									if (filteredMentionItems.length > 0) setMentionActiveIndex((prev) => (prev + 1) % filteredMentionItems.length);
									return;
								}
								if (e.key === "ArrowUp") {
									e.preventDefault();
									e.stopPropagation();
									if (filteredMentionItems.length > 0) setMentionActiveIndex((prev) => (prev - 1 + filteredMentionItems.length) % filteredMentionItems.length);
									return;
								}
								if (e.key === "ArrowRight" && filteredMentionItems.length > 0) {
									const current = filteredMentionItems[mentionActiveIndex];
									if (current && Array.isArray(current.children) && current.children.length > 0) {
										e.preventDefault();
										e.stopPropagation();
										setMentionParent(current);
										setMentionActiveIndex(0);
										return;
									}
								}
								if (e.key === "ArrowLeft" && mentionParent) {
									e.preventDefault();
									e.stopPropagation();
									setMentionParent(null);
									setMentionActiveIndex(0);
									return;
								}
								if (e.key === "Escape") {
									e.preventDefault();
									e.stopPropagation();
									dismissedKeyRef.current = `${mentionStart}:${mentionTrigger}:${mentionQuery}`;
									closeMentions();
									return;
								}
								if ((e.key === "Enter" || e.key === "Tab") && !e.shiftKey) {
									e.preventDefault();
									e.stopPropagation();
									if (filteredMentionItems.length > 0) selectMention(filteredMentionItems[mentionActiveIndex] || filteredMentionItems[0]);
									else closeMentions();
									return;
								}
							}
							if (!enterToSubmit) return;
							if (e.key !== "Enter" || e.shiftKey || e.ctrlKey || e.metaKey || e.altKey) return;
							if (e.nativeEvent.isComposing || e.keyCode === 229) {
								e.preventDefault();
								return;
							}
							e.preventDefault();
							submit();
						},
						className: cn("block w-full bg-transparent border-0 text-foreground placeholder:text-muted-foreground focus:outline-none focus-visible:outline-none focus-visible:ring-0 resize-none overflow-y-auto scrollbar disabled:cursor-not-allowed read-only:cursor-default", textareaPad, textareaClassName),
						...props
					}),
					previewPosition === "bottom" && renderAttachments("px-3.5 pb-1.5 pt-1"),
					/* @__PURE__ */ jsxs("div", {
						ref: toolbarRef,
						role: "toolbar",
						focusgroup: "toolbar wrap",
						"aria-label": i18n.toolbarLabel,
						"aria-controls": promptId,
						className: cn("vibe-prompt-toolbar flex items-center justify-between gap-2", toolbarPad),
						children: [/* @__PURE__ */ jsxs("div", {
							className: "flex items-center gap-1.5 min-w-0 flex-wrap",
							children: [
								showAttachButton ? /* @__PURE__ */ jsxs("button", {
									type: "button",
									disabled: effectiveDisabled || readOnly,
									onClick: () => fileInputRef.current?.click(),
									"aria-label": resolvedAttachAria,
									title: resolvedAttachAria,
									className: cn("inline-flex items-center justify-center gap-1.5 min-w-8 min-h-8 rounded-full text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50", attachLabel ? "px-2.5" : "size-8"),
									children: [/* @__PURE__ */ jsx("svg", {
										className: "size-4 shrink-0",
										"aria-hidden": "true",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: 1.8,
										strokeLinecap: "round",
										strokeLinejoin: "round",
										children: /* @__PURE__ */ jsx("path", { d: "m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48" })
									}), attachLabel ? /* @__PURE__ */ jsx("span", { children: attachLabel }) : null]
								}) : null,
								toolbarStart ? toolbarStart : showPasteHint && currentFiles.length === 0 ? /* @__PURE__ */ jsx("span", {
									className: "hidden sm:inline text-[11px] text-muted-foreground/65 select-none truncate",
									children: enterToSubmit ? i18n.pasteHint : i18n.pasteHintNoEnter
								}) : null,
								currentFiles.length > 1 && !disabled && !readOnly ? /* @__PURE__ */ jsx("button", {
									type: "button",
									onClick: clearFiles,
									className: "inline-flex items-center min-h-7 px-2 rounded-lg text-[11px] font-medium text-muted-foreground hover:text-destructive hover:bg-destructive/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
									children: i18n.clearFiles
								}) : null
							]
						}), /* @__PURE__ */ jsxs("div", {
							className: "flex items-center gap-2 shrink-0 ml-auto",
							children: [
								showCount && maxLength ? /* @__PURE__ */ jsxs("span", {
									id: `${promptId}-counter`,
									className: "text-[11px] font-mono text-muted-foreground tabular-nums",
									children: [
										currentText.length,
										"/",
										maxLength
									]
								}) : null,
								toolbarEnd,
								showSubmitButton ? submitButton ?? /* @__PURE__ */ jsxs("button", {
									type: loading ? "button" : submitType,
									disabled: effectiveDisabled || loading && loadingMode === "spinner",
									"aria-busy": loading && loadingMode === "spinner" ? "true" : "false",
									"aria-disabled": !canSubmit && !(loading && loadingMode === "stop") ? "true" : "false",
									"aria-label": loading ? loadingMode === "spinner" ? resolvedSendingAria : resolvedStopAria : resolvedSubmitAria,
									title: loading ? loadingMode === "spinner" ? resolvedSendingAria : resolvedStopAria : resolvedSubmitAria,
									onClick: (event) => {
										if (effectiveDisabled) {
											event.preventDefault();
											return;
										}
										if (loading) {
											event.preventDefault();
											if (loadingMode === "stop") onStop?.();
											return;
										}
										if (!canSubmit) {
											event.preventDefault();
											return;
										}
										if (submitType === "submit" && !onSubmitPrompt) return;
										if (submitType === "submit") event.preventDefault();
										submit();
									},
									className: cn("inline-flex items-center justify-center gap-1.5 min-w-8 min-h-8 rounded-full text-xs font-semibold transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-1", submitLabel ? "px-3.5" : "size-8", loading ? loadingMode === "spinner" ? "bg-muted text-muted-foreground opacity-80 cursor-wait" : "bg-destructive text-destructive-foreground hover:bg-destructive/90 cursor-pointer shadow-xs" : canSubmit ? "bg-primary text-primary-foreground hover:bg-primary/90 active:scale-95 cursor-pointer shadow-xs" : "bg-muted/80 text-muted-foreground/60 cursor-not-allowed"),
									children: [loading && loadingMode === "spinner" ? /* @__PURE__ */ jsxs("svg", {
										className: "size-4 animate-spin shrink-0",
										"aria-hidden": "true",
										fill: "none",
										viewBox: "0 0 24 24",
										children: [/* @__PURE__ */ jsx("circle", {
											className: "opacity-25",
											cx: "12",
											cy: "12",
											r: "10",
											stroke: "currentColor",
											strokeWidth: 3
										}), /* @__PURE__ */ jsx("path", {
											className: "opacity-75",
											fill: "currentColor",
											d: "M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
										})]
									}) : loading ? /* @__PURE__ */ jsx("svg", {
										className: "size-3.5 fill-current shrink-0",
										"aria-hidden": "true",
										viewBox: "0 0 24 24",
										children: /* @__PURE__ */ jsx("rect", {
											x: "6",
											y: "6",
											width: "12",
											height: "12",
											rx: "2"
										})
									}) : /* @__PURE__ */ jsxs("svg", {
										className: "size-4 shrink-0",
										"aria-hidden": "true",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: 2,
										strokeLinecap: "round",
										strokeLinejoin: "round",
										children: [/* @__PURE__ */ jsx("path", { d: "M12 19V5" }), /* @__PURE__ */ jsx("path", { d: "m5 12 7-7 7 7" })]
									}), submitLabel ? /* @__PURE__ */ jsx("span", { children: loading ? loadingMode === "spinner" ? resolvedSendingAria : resolvedStopAria : resolvedSubmitAria }) : null]
								}) : null
							]
						})]
					}),
					isDragging ? /* @__PURE__ */ jsxs("div", {
						"aria-hidden": "true",
						className: cn("pointer-events-none absolute -inset-px z-30 flex flex-col items-center justify-center gap-1.5 rounded-[inherit] border-[1.5px] border-dashed border-primary/70 bg-background/85 dark:bg-card/85 backdrop-blur-xs text-primary px-4 text-center", size === "sm" && "vibe-prompt-sm"),
						children: [/* @__PURE__ */ jsx("svg", {
							className: "size-5 shrink-0",
							"aria-hidden": "true",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: 1.8,
							strokeLinecap: "round",
							strokeLinejoin: "round",
							children: /* @__PURE__ */ jsx("path", { d: "m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48" })
						}), /* @__PURE__ */ jsx("span", {
							className: "text-xs font-medium tracking-tight",
							children: resolvedDropLabel
						})]
					}) : null
				]
			}),
			/* @__PURE__ */ jsx("p", {
				role: "status",
				"aria-live": "polite",
				className: "sr-only",
				children: statusMessage
			}),
			/* @__PURE__ */ jsx(FieldMessage, {
				id: promptId,
				error: resolvedError,
				info
			}),
			lightbox && lightboxFile ? /* @__PURE__ */ jsx(ImageLightbox, {
				open: Boolean(lightboxFile),
				onOpenChange: (open) => {
					if (!open) setLightboxFile(null);
				},
				src: lightboxFile.src,
				alt: lightboxFile.alt,
				caption: `${lightboxFile.alt} (${formatBytes(lightboxFile.size)})`
			}) : null
		]
	});
});
//#endregion
export { TextareaPrompt };
