'use client';
import { cn } from "../lib/cn.js";
import { useOptionalVibeAlert } from "../lib/alert-context.js";
import { useOptionalVibeToast } from "./Toast.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Form.tsx
var FormErrorsContext = React$1.createContext({
	errors: {},
	processing: false,
	isDirty: false,
	hasErrors: false,
	clearDraft: () => {}
});
function toDotKey(field) {
	return field.replace(/\[([^\]]*)\]/g, ".$1").replace(/^\.+|\.+$/g, "");
}
function normalizeInertiaError(errors, field) {
	if (!errors || !field) return void 0;
	const raw = errors[field] ?? errors[toDotKey(field)];
	if (Array.isArray(raw)) return raw[0];
	return typeof raw === "string" && raw.length > 0 ? raw : void 0;
}
function useFormErrors() {
	return React$1.useContext(FormErrorsContext).errors;
}
function useFormStatus() {
	return React$1.useContext(FormErrorsContext);
}
function useFieldError(field) {
	const { errors } = React$1.useContext(FormErrorsContext);
	return normalizeInertiaError(errors, field);
}
function getDraftStorage(storageType) {
	if (typeof window === "undefined") return null;
	try {
		return storageType === "local" ? window.localStorage : window.sessionStorage;
	} catch {
		return null;
	}
}
function useVibeFormDraft({ id, enabled = true, storageType = "session", expireHours = 24, values, onRestore }) {
	const key = id ? `vibe-form:${id}` : null;
	const restoredRef = React$1.useRef(false);
	const clearDraft = React$1.useCallback(() => {
		if (!key) return;
		const storage = getDraftStorage(storageType);
		try {
			storage?.removeItem(key);
		} catch {}
	}, [key, storageType]);
	React$1.useEffect(() => {
		if (!enabled || !key || restoredRef.current) return;
		restoredRef.current = true;
		const storage = getDraftStorage(storageType);
		if (!storage) return;
		try {
			const raw = storage.getItem(key);
			if (!raw) return;
			const parsed = JSON.parse(raw);
			if (!parsed || typeof parsed !== "object" || !parsed.data) return;
			const maxAgeMs = expireHours * 60 * 60 * 1e3;
			if (typeof parsed.savedAt === "number" && maxAgeMs > 0 && Date.now() - parsed.savedAt > maxAgeMs) {
				storage.removeItem(key);
				return;
			}
			onRestore?.(parsed.data);
		} catch {}
	}, [
		enabled,
		expireHours,
		key,
		onRestore,
		storageType
	]);
	React$1.useEffect(() => {
		if (!enabled || !key || values === void 0) return;
		const storage = getDraftStorage(storageType);
		if (!storage) return;
		const timer = window.setTimeout(() => {
			try {
				storage.setItem(key, JSON.stringify({
					savedAt: Date.now(),
					data: values
				}));
			} catch {}
		}, 150);
		return () => window.clearTimeout(timer);
	}, [
		enabled,
		key,
		storageType,
		values
	]);
	return { clearDraft };
}
var VibeForm = React$1.forwardRef(function VibeForm({ id, errors = {}, processing = false, isDirty = false, preventUnsaved = false, autoSubmit = "auto", saveToStorage = false, storageType = "session", expireHours = 24, ajax = false, headers, params, credentials, beforeRequest, requestInit, status = false, statusMessages, confirmSubmit = false, delay, redirectTo, clearErrors, onSuccess, onError, onSubmit, action, method = "POST", className, children, ...props }, ref) {
	const formRef = React$1.useRef(null);
	const setFormRefs = React$1.useCallback((node) => {
		formRef.current = node;
		if (typeof ref === "function") ref(node);
		else if (ref) ref.current = node;
	}, [ref]);
	const submittingRef = React$1.useRef(false);
	const [ajaxProcessing, setAjaxProcessing] = React$1.useState(false);
	const [serverErrors, setServerErrors] = React$1.useState({});
	const vibeToast = useOptionalVibeToast();
	const vibeAlert = useOptionalVibeAlert();
	const effectiveProcessing = processing || ajaxProcessing;
	const draftKey = saveToStorage && id ? `vibe-form:${id}` : null;
	const mergedErrors = React$1.useMemo(() => ({
		...serverErrors,
		...errors
	}), [errors, serverErrors]);
	const clearDraft = React$1.useCallback(() => {
		if (!draftKey) return;
		try {
			getDraftStorage(storageType)?.removeItem(draftKey);
		} catch {}
	}, [draftKey, storageType]);
	React$1.useEffect(() => {
		if (!effectiveProcessing) submittingRef.current = false;
	}, [effectiveProcessing]);
	React$1.useEffect(() => {
		if (!draftKey || !formRef.current || typeof window === "undefined") return;
		const storage = getDraftStorage(storageType);
		if (!storage) return;
		try {
			const raw = storage.getItem(draftKey);
			if (!raw) return;
			const parsed = JSON.parse(raw);
			const maxAgeMs = expireHours * 60 * 60 * 1e3;
			if (typeof parsed.savedAt === "number" && maxAgeMs > 0 && Date.now() - parsed.savedAt > maxAgeMs) {
				storage.removeItem(draftKey);
				return;
			}
			if (!parsed.data) return;
			const form = formRef.current;
			for (const [fieldName, savedVal] of Object.entries(parsed.data)) {
				const elements = Array.from(form.elements).filter((el) => el instanceof HTMLElement && "name" in el && el.name === fieldName);
				for (const el of elements) {
					const inputType = el instanceof HTMLInputElement ? el.type.toLowerCase() : "";
					if (inputType === "password" || inputType === "file" || inputType === "hidden") continue;
					if (el instanceof HTMLInputElement && (inputType === "checkbox" || inputType === "radio")) if (Array.isArray(savedVal)) el.checked = savedVal.includes(el.value);
					else if (typeof savedVal === "boolean") el.checked = savedVal;
					else el.checked = el.value === String(savedVal);
					else if (savedVal !== void 0 && !Array.isArray(savedVal)) el.value = String(savedVal);
					el.dispatchEvent(new Event("input", { bubbles: true }));
					el.dispatchEvent(new Event("change", { bubbles: true }));
				}
			}
		} catch {}
	}, [
		draftKey,
		expireHours,
		storageType
	]);
	React$1.useEffect(() => {
		if (!preventUnsaved || !isDirty || typeof window === "undefined") return;
		const onBeforeUnload = (event) => {
			if (submittingRef.current || effectiveProcessing) return;
			event.preventDefault();
			event.returnValue = "";
		};
		window.addEventListener("beforeunload", onBeforeUnload);
		return () => window.removeEventListener("beforeunload", onBeforeUnload);
	}, [
		effectiveProcessing,
		isDirty,
		preventUnsaved
	]);
	const saveDraftFromDom = React$1.useCallback(() => {
		if (!draftKey || !formRef.current) return;
		const storage = getDraftStorage(storageType);
		if (!storage) return;
		const data = {};
		const form = formRef.current;
		for (const el of Array.from(form.elements)) {
			if (!(el instanceof HTMLInputElement || el instanceof HTMLSelectElement || el instanceof HTMLTextAreaElement)) continue;
			const fieldName = el.name;
			if (!fieldName || fieldName === "_token" || fieldName === "_method") continue;
			const inputType = el instanceof HTMLInputElement ? el.type.toLowerCase() : "";
			if (inputType === "password" || inputType === "file" || inputType === "hidden") continue;
			if (el instanceof HTMLInputElement && inputType === "checkbox") if (fieldName.endsWith("[]")) {
				const list = Array.isArray(data[fieldName]) ? data[fieldName] : [];
				if (el.checked) list.push(el.value);
				data[fieldName] = list;
			} else data[fieldName] = el.checked;
			else if (el instanceof HTMLInputElement && inputType === "radio") {
				if (el.checked) data[fieldName] = el.value;
			} else data[fieldName] = el.value;
		}
		try {
			storage.setItem(draftKey, JSON.stringify({
				savedAt: Date.now(),
				data
			}));
		} catch {}
	}, [draftKey, storageType]);
	const notifyStatus = React$1.useCallback((kind, message) => {
		if (!status) return;
		if (status === "alert" && vibeAlert) kind === "success" ? vibeAlert.success(message) : vibeAlert.error(message);
		else if (vibeToast) if (kind === "success") vibeToast.success(message);
		else vibeToast.error(message);
	}, [
		status,
		vibeAlert,
		vibeToast
	]);
	const hasErrors = React$1.useMemo(() => Object.values(mergedErrors).some((v) => Array.isArray(v) ? v.length > 0 : typeof v === "string" && v.length > 0), [mergedErrors]);
	const ctxClearErrors = React$1.useCallback(() => {
		setServerErrors({});
		clearErrors?.();
	}, [clearErrors]);
	const ctxValue = React$1.useMemo(() => ({
		errors: mergedErrors,
		processing: effectiveProcessing,
		isDirty,
		hasErrors,
		clearErrors: ctxClearErrors,
		clearDraft
	}), [
		clearDraft,
		ctxClearErrors,
		effectiveProcessing,
		hasErrors,
		isDirty,
		mergedErrors
	]);
	const handleFormSubmit = async (event) => {
		if (effectiveProcessing) {
			event.preventDefault();
			return;
		}
		if (confirmSubmit) {
			event.preventDefault();
			const cfg = typeof confirmSubmit === "object" ? confirmSubmit : {};
			const title = cfg.title ?? "Confirm submission";
			const message = cfg.message ?? "Are you sure you want to submit this form?";
			let confirmed = true;
			if (vibeAlert) confirmed = await vibeAlert.confirm({
				title,
				message,
				confirmText: cfg.confirmText ?? "Continue",
				cancelText: cfg.cancelText ?? "Cancel",
				destructive: cfg.destructive ?? false
			});
			else if (typeof window !== "undefined" && typeof window.confirm === "function") confirmed = window.confirm(`${title}\n${message}`);
			if (!confirmed) return;
		}
		submittingRef.current = true;
		onSubmit?.(event);
		if (event.defaultPrevented && !ajax) return;
		if (!ajax) return;
		event.preventDefault();
		const form = formRef.current;
		if (!form) return;
		setServerErrors({});
		setAjaxProcessing(true);
		try {
			const formData = new FormData(form);
			const rawMethod = (method || "POST").toUpperCase();
			let targetUrl = typeof action === "string" && action.length > 0 ? action : typeof window !== "undefined" ? window.location.href : "/";
			if (params && Object.keys(params).length > 0) {
				const search = new URLSearchParams();
				for (const [k, v] of Object.entries(params)) if (v !== void 0 && v !== null) search.set(k, String(v));
				const glue = targetUrl.includes("?") ? "&" : "?";
				targetUrl = `${targetUrl}${glue}${search.toString()}`;
			}
			const mergedHeaders = new Headers(headers);
			if (!mergedHeaders.has("Accept")) mergedHeaders.set("Accept", "application/json");
			if (typeof document !== "undefined" && !mergedHeaders.has("X-CSRF-TOKEN")) {
				const csrfToken = document.querySelector("meta[name=\"csrf-token\"]")?.content;
				if (csrfToken) mergedHeaders.set("X-CSRF-TOKEN", csrfToken);
			}
			let init = {
				method: rawMethod,
				headers: mergedHeaders,
				credentials,
				...requestInit
			};
			if (rawMethod === "GET" || rawMethod === "HEAD") {
				const query = new URLSearchParams();
				formData.forEach((v, k) => {
					if (typeof v === "string") query.append(k, v);
				});
				const qs = query.toString();
				if (qs) targetUrl = `${targetUrl}${targetUrl.includes("?") ? "&" : "?"}${qs}`;
			} else init.body = formData;
			if (beforeRequest) {
				const maybe = beforeRequest({
					form,
					formData,
					init
				});
				if (maybe === false) {
					setAjaxProcessing(false);
					return;
				}
				if (maybe && typeof maybe === "object") init = maybe;
			}
			const response = await fetch(targetUrl, init);
			const payload = (response.headers?.get?.("content-type") ?? "").includes("application/json") ? await response.json().catch(() => null) : await response.text().catch(() => null);
			if (!response.ok) {
				const jsonPayload = payload;
				if (response.status === 422 && jsonPayload?.errors) {
					setServerErrors(jsonPayload.errors);
					if (typeof window !== "undefined") window.requestAnimationFrame(() => {
						formRef.current?.querySelector("[aria-invalid=\"true\"]")?.focus();
					});
				}
				const errMessage = jsonPayload?.message ?? statusMessages?.error ?? (response.status === 422 ? statusMessages?.validationError ?? "Please check the highlighted fields." : `Request failed (${response.status}).`);
				notifyStatus("error", errMessage);
				onError?.(Object.assign(new Error(errMessage), {
					response,
					payload
				}));
				return;
			}
			clearDraft();
			const jsonSuccess = payload;
			const okMsg = jsonSuccess?.message ?? statusMessages?.success ?? "Changes saved successfully.";
			notifyStatus("success", okMsg);
			const redirectTarget = redirectTo ?? jsonSuccess?.redirect;
			const resolvedDelay = delay ?? (status && (onSuccess || redirectTarget) ? 900 : 0);
			if (resolvedDelay > 0) window.setTimeout(() => {
				onSuccess?.(payload, response);
				if (redirectTarget && typeof window !== "undefined") window.location.assign(redirectTarget);
			}, resolvedDelay);
			else {
				onSuccess?.(payload, response);
				if (redirectTarget && typeof window !== "undefined") window.location.assign(redirectTarget);
			}
		} catch (err) {
			const errMessage = err instanceof Error ? err.message : statusMessages?.error ?? "Network request failed.";
			notifyStatus("error", errMessage);
			onError?.(err);
		} finally {
			setAjaxProcessing(false);
		}
	};
	return /* @__PURE__ */ jsx(FormErrorsContext.Provider, {
		value: ctxValue,
		children: /* @__PURE__ */ jsx("form", {
			ref: setFormRefs,
			id,
			action,
			method,
			onInput: (event) => {
				props.onInput?.(event);
				saveDraftFromDom();
			},
			onChange: (event) => {
				props.onChange?.(event);
				saveDraftFromDom();
			},
			onSubmit: (event) => {
				handleFormSubmit(event);
			},
			onKeyDown: (event) => {
				props.onKeyDown?.(event);
				if (autoSubmit === false && event.key === "Enter" && !event.nativeEvent.isComposing && event.target instanceof HTMLInputElement && ![
					"submit",
					"button",
					"reset",
					"checkbox",
					"radio"
				].includes(event.target.type.toLowerCase())) event.preventDefault();
			},
			"aria-busy": effectiveProcessing || void 0,
			className: cn("vibe-form", className),
			...props,
			children
		})
	});
});
var FormSection = React$1.forwardRef(function FormSection({ title, description, className, children, ...props }, ref) {
	return /* @__PURE__ */ jsxs("div", {
		ref,
		className: cn("grid grid-cols-1 md:grid-cols-3 gap-5 py-5 border-b border-border/70 last:border-b-0", className),
		...props,
		children: [title || description ? /* @__PURE__ */ jsxs("div", {
			className: "space-y-1",
			children: [title ? /* @__PURE__ */ jsx("h3", {
				className: "text-sm font-semibold text-foreground",
				children: title
			}) : null, description ? /* @__PURE__ */ jsx("p", {
				className: "text-xs text-muted-foreground leading-relaxed",
				children: description
			}) : null]
		}) : null, /* @__PURE__ */ jsx("div", {
			className: "md:col-span-2 space-y-4",
			children
		})]
	});
});
var FormActions = React$1.forwardRef(function FormActions({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("flex flex-wrap items-center justify-end gap-2.5 pt-2", className),
		...props
	});
});
//#endregion
export { FormActions, FormSection, VibeForm, normalizeInertiaError, useFieldError, useFormErrors, useFormStatus, useVibeFormDraft };
