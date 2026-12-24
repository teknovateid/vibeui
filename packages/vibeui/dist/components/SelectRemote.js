'use client';
import { cn } from "../lib/cn.js";
import { FieldLabel, FieldMessage, buildDescribedBy } from "./Field.js";
import { useFieldError } from "./Form.js";
import { useFloatingPosition } from "../hooks/useFloatingPosition.js";
import { SELECT_TRIGGER_SIZES, SelectAvatarOrIcon, SelectMultiCounter, SelectOptionItem, SelectSearchInput, SelectSelectedBadges, SelectTrailingControls, findInitialSelectActiveIndex, getSelectOpenClasses, getSelectVariantClasses, handleSelectKeyDown, handleSelectKeyUp, isSafeSelectUrl, normalizeSelectValueList } from "./Select.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/SelectRemote.tsx
function buildSeedOptionMap(selectedValues, opts) {
	const map = {};
	(opts.initialOptions ?? []).forEach((item) => {
		map[String(item.value)] = {
			...item,
			value: String(item.value)
		};
	});
	const lblArr = Array.isArray(opts.lbls) ? opts.lbls : opts.lbls ? [opts.lbls] : [];
	const avArr = Array.isArray(opts.avatars) ? opts.avatars : opts.avatars ? [opts.avatars] : [];
	const icArr = Array.isArray(opts.icons) ? opts.icons : opts.icons ? [opts.icons] : [];
	selectedValues.forEach((val, idx) => {
		const existing = map[val];
		map[val] = {
			value: val,
			label: existing?.label ?? lblArr[idx] ?? val,
			description: existing?.description,
			avatar: existing?.avatar ?? avArr[idx],
			icon: existing?.icon ?? icArr[idx]
		};
	});
	return map;
}
var SelectRemote = React$1.forwardRef(function SelectRemote({ id, name, label, required = false, description, info, error, errorName, api, method = "GET", searchParam = "q", minChars = 0, debounce = 300, headers, params, credentials, beforeRequest, request, initialLabel, initialAvatar, initialIcon, initialOptions, selectedLabel, selectedAvatar, selectedIcon, avatar, icon, dataKey = "data", valueKey = "value", labelKey = "label", mapOption, value, defaultValue, onValueChange, placeholder = "Select an option...", searchPlaceholder = "Type to search...", emptyText = "No matching options found.", multiple = false, clearable = false, placement = "auto", keyboard = true, separator, badgeVariant = "secondary", colorCycle, min, max, defaultOpen = false, disabled = false, readOnly = false, size = "md", variant = "primary", wrapperClassName, className, "aria-label": ariaLabel }, ref) {
	const reactId = React$1.useId();
	const selectId = id ?? name ?? `vibe-select-remote-${reactId}`;
	const labelId = `${selectId}-label`;
	const listboxId = `${selectId}-listbox`;
	const formError = useFieldError(errorName ?? name ?? "");
	const resolvedError = error !== void 0 ? error : formError;
	const hasError = Boolean(resolvedError);
	const describedBy = buildDescribedBy(selectId, {
		error: resolvedError,
		description,
		info
	});
	const resolvedInitialValues = React$1.useMemo(() => {
		if (defaultValue !== void 0) return normalizeSelectValueList(defaultValue, multiple, separator);
		if (initialOptions && initialOptions.length > 0) return multiple ? initialOptions.map((o) => String(o.value)) : [String(initialOptions[0].value)];
		return [];
	}, [
		defaultValue,
		initialOptions,
		multiple,
		separator
	]);
	const [internalVal, setInternalVal] = React$1.useState(() => {
		if (multiple) return resolvedInitialValues;
		return resolvedInitialValues[0] ?? "";
	});
	const isControlled = value !== void 0;
	const currentValue = isControlled ? value : internalVal;
	const selectedValues = React$1.useMemo(() => normalizeSelectValueList(currentValue, multiple, separator), [
		currentValue,
		multiple,
		separator
	]);
	const [open, setOpen] = React$1.useState(defaultOpen);
	const [search, setSearch] = React$1.useState("");
	const [loading, setLoading] = React$1.useState(false);
	const [hasNetworkError, setHasNetworkError] = React$1.useState(false);
	const [hasLoadedOnce, setHasLoadedOnce] = React$1.useState(false);
	const [fetchNonce, setFetchNonce] = React$1.useState(0);
	const [activeIndex, setActiveIndex] = React$1.useState(0);
	const [remoteOptions, setRemoteOptions] = React$1.useState([]);
	const [knownOptions, setKnownOptions] = React$1.useState(() => buildSeedOptionMap(selectedValues, {
		initialOptions,
		lbls: initialLabel ?? selectedLabel,
		avatars: initialAvatar ?? avatar ?? selectedAvatar,
		icons: initialIcon ?? icon ?? selectedIcon
	}));
	const rootRef = React$1.useRef(null);
	const triggerRef = React$1.useRef(null);
	const setTriggerRefs = React$1.useCallback((node) => {
		triggerRef.current = node;
		if (typeof ref === "function") ref(node);
		else if (ref) ref.current = node;
	}, [ref]);
	const floatingRef = React$1.useRef(null);
	const searchInputRef = React$1.useRef(null);
	const optionRefs = React$1.useRef([]);
	const suppressSpaceKeyUpRef = React$1.useRef(false);
	const hasLoadedOnceRef = React$1.useRef(false);
	const headersRef = React$1.useRef(headers);
	const paramsRef = React$1.useRef(params);
	const requestRef = React$1.useRef(request);
	const beforeRequestRef = React$1.useRef(beforeRequest);
	const mapOptionRef = React$1.useRef(mapOption);
	headersRef.current = headers;
	paramsRef.current = params;
	requestRef.current = request;
	beforeRequestRef.current = beforeRequest;
	mapOptionRef.current = mapOption;
	const paramsKey = React$1.useMemo(() => JSON.stringify(params ?? {}), [params]);
	const headersKey = React$1.useMemo(() => JSON.stringify(headers ?? {}), [headers]);
	React$1.useEffect(() => {
		const nextSeed = buildSeedOptionMap(selectedValues, {
			initialOptions,
			lbls: initialLabel ?? selectedLabel,
			avatars: initialAvatar ?? avatar ?? selectedAvatar,
			icons: initialIcon ?? icon ?? selectedIcon
		});
		if (Object.keys(nextSeed).length === 0) return;
		setKnownOptions((prev) => ({
			...nextSeed,
			...prev
		}));
	}, [
		avatar,
		icon,
		initialAvatar,
		initialIcon,
		initialLabel,
		initialOptions,
		selectedAvatar,
		selectedIcon,
		selectedLabel,
		selectedValues
	]);
	const { flippedUp } = useFloatingPosition({
		open,
		anchorRef: triggerRef,
		floatingRef,
		align: "start",
		placement,
		gap: 6,
		matchAnchorWidth: true
	});
	React$1.useEffect(() => {
		if (!open) return;
		const onDown = (e) => {
			if (rootRef.current && !rootRef.current.contains(e.target)) {
				setOpen(false);
				setSearch("");
			}
		};
		document.addEventListener("mousedown", onDown);
		requestAnimationFrame(() => searchInputRef.current?.focus());
		return () => document.removeEventListener("mousedown", onDown);
	}, [open]);
	React$1.useEffect(() => {
		if (!open || !api) return;
		const trimmed = search.trim();
		if (trimmed.length < minChars) {
			setRemoteOptions([]);
			setLoading(false);
			setHasNetworkError(false);
			return;
		}
		const ac = new AbortController();
		const delayMs = !hasLoadedOnceRef.current && trimmed === "" ? 0 : debounce;
		const timer = window.setTimeout(async () => {
			setLoading(true);
			setHasNetworkError(false);
			try {
				const upperMethod = method.toUpperCase();
				const reqOpts = requestRef.current;
				const mergedHeaders = {
					Accept: "application/json",
					...headersRef.current ?? {}
				};
				if (reqOpts?.headers && !(reqOpts.headers instanceof Headers) && !Array.isArray(reqOpts.headers)) Object.assign(mergedHeaders, reqOpts.headers);
				const mergedParams = { ...paramsRef.current ?? {} };
				let targetUrl = api;
				let customBody;
				if (beforeRequestRef.current) {
					const patch = await beforeRequestRef.current({
						url: targetUrl,
						method: upperMethod,
						headers: mergedHeaders,
						params: mergedParams,
						query: trimmed,
						searchParam
					});
					if (patch?.url) targetUrl = patch.url;
					if (patch?.headers) Object.assign(mergedHeaders, patch.headers);
					if (patch?.params) Object.assign(mergedParams, patch.params);
					if (patch?.body !== void 0) customBody = patch.body;
				}
				const origin = typeof window !== "undefined" ? window.location.origin : "http://localhost";
				const url = new URL(targetUrl, origin);
				Object.entries(mergedParams).forEach(([k, v]) => {
					if (v !== null && v !== void 0) url.searchParams.set(k, String(v));
				});
				const finalHeaders = {};
				Object.entries(mergedHeaders).forEach(([k, v]) => {
					if (v !== null && v !== void 0) finalHeaders[k] = String(v);
				});
				const isBodyMethod = upperMethod !== "GET" && upperMethod !== "HEAD";
				const init = {
					...reqOpts ?? {},
					method: upperMethod,
					headers: finalHeaders,
					signal: ac.signal
				};
				if (credentials) init.credentials = credentials;
				if (!isBodyMethod) url.searchParams.set(searchParam, trimmed);
				else {
					const reqBodyObj = reqOpts?.body && typeof reqOpts.body === "object" && !(reqOpts.body instanceof FormData) && !(reqOpts.body instanceof URLSearchParams) && !(reqOpts.body instanceof Blob) ? reqOpts.body : {};
					init.headers = {
						"Content-Type": "application/json",
						...finalHeaders
					};
					init.body = JSON.stringify(customBody ?? {
						...reqBodyObj,
						[searchParam]: trimmed
					});
				}
				const res = await fetch(url.toString(), init);
				if (!res.ok) throw new Error(`HTTP ${res.status}`);
				const payload = await res.json();
				const rawList = Array.isArray(payload) ? payload : Array.isArray(payload[dataKey]) ? payload[dataKey] : Array.isArray(payload.data) ? payload.data : Array.isArray(payload.items) ? payload.items : Array.isArray(payload.results) ? payload.results : [];
				const mapper = mapOptionRef.current;
				const normalized = rawList.map((row) => {
					if (mapper) return mapper(row);
					const rawAv = typeof row.avatar === "string" ? row.avatar : "";
					const rawIc = typeof row.icon === "string" ? row.icon : "";
					const iconAsImg = rawIc && isSafeSelectUrl(rawIc) && !rawIc.trim().startsWith("<");
					return {
						value: String(row[valueKey] ?? row.id ?? ""),
						label: String(row[labelKey] ?? row.name ?? row.title ?? row[valueKey] ?? row.id ?? ""),
						description: typeof (row.description ?? row.desc) === "string" ? String(row.description ?? row.desc) : void 0,
						avatar: rawAv && isSafeSelectUrl(rawAv) ? rawAv : iconAsImg ? rawIc : void 0,
						icon: rawIc && !iconAsImg ? rawIc : void 0,
						disabled: Boolean(row.disabled)
					};
				});
				hasLoadedOnceRef.current = true;
				setRemoteOptions(normalized);
				setHasLoadedOnce(true);
				setActiveIndex(0);
				setKnownOptions((prev) => {
					const next = { ...prev };
					normalized.forEach((opt) => {
						next[opt.value] = opt;
					});
					return next;
				});
			} catch {
				if (!ac.signal.aborted) {
					setHasNetworkError(true);
					setRemoteOptions([]);
				}
			} finally {
				if (!ac.signal.aborted) setLoading(false);
			}
		}, delayMs);
		return () => {
			window.clearTimeout(timer);
			ac.abort();
		};
	}, [
		api,
		credentials,
		dataKey,
		debounce,
		fetchNonce,
		headersKey,
		labelKey,
		method,
		minChars,
		open,
		paramsKey,
		search,
		searchParam,
		valueKey
	]);
	const updateValue = React$1.useCallback((next) => {
		if (!isControlled) setInternalVal(next);
		onValueChange?.(next);
	}, [isControlled, onValueChange]);
	const toggleOption = React$1.useCallback((opt) => {
		if (disabled || readOnly || opt.disabled) return;
		setKnownOptions((prev) => ({
			...prev,
			[opt.value]: opt
		}));
		if (multiple) if (selectedValues.includes(opt.value)) {
			if (min !== void 0 && selectedValues.length <= min) return;
			updateValue(selectedValues.filter((v) => v !== opt.value));
		} else {
			if (max !== void 0 && selectedValues.length >= max) return;
			updateValue([...selectedValues, opt.value]);
		}
		else {
			updateValue(opt.value);
			setOpen(false);
			setSearch("");
			requestAnimationFrame(() => triggerRef.current?.focus());
		}
	}, [
		disabled,
		readOnly,
		max,
		min,
		multiple,
		selectedValues,
		updateValue
	]);
	const handleClear = React$1.useCallback(() => {
		if (disabled || readOnly) return;
		if (multiple) {
			if (min !== void 0 && min > 0) {
				if (selectedValues.length > min) updateValue(selectedValues.slice(0, min));
				return;
			}
			updateValue([]);
			return;
		}
		updateValue("");
	}, [
		disabled,
		readOnly,
		min,
		multiple,
		selectedValues,
		updateValue
	]);
	const toggleOpen = () => {
		if (disabled || readOnly) return;
		if (open) {
			setOpen(false);
			setSearch("");
		} else {
			setActiveIndex(findInitialSelectActiveIndex(remoteOptions, selectedValues, multiple, max));
			setOpen(true);
		}
	};
	const handleKeyDown = (event) => handleSelectKeyDown(event, {
		disabled: disabled || readOnly,
		keyboard,
		open,
		searchable: true,
		multiple,
		max,
		options: remoteOptions,
		selectedValues,
		activeIndex,
		setOpen,
		setActiveIndex,
		clearSearch: () => setSearch(""),
		onSelectOption: toggleOption,
		triggerRef,
		searchInputRef,
		optionRefs,
		suppressSpaceKeyUpRef
	});
	optionRefs.current.length = remoteOptions.length;
	const sc = SELECT_TRIGGER_SIZES[size] ?? SELECT_TRIGGER_SIZES.md;
	const selectedItems = React$1.useMemo(() => selectedValues.map((v) => knownOptions[v] ?? {
		value: v,
		label: v
	}), [selectedValues, knownOptions]);
	const hasRightClear = clearable && selectedValues.length > 0 && !disabled && !readOnly;
	const activeOptionId = open && remoteOptions[activeIndex] ? `${selectId}-opt-${activeIndex}` : void 0;
	const triggerClasses = cn("vibe-select-trigger relative w-full flex items-center justify-between text-left transition-colors duration-150 focus:outline-none focus-visible:outline-none select-none cursor-pointer disabled:pointer-events-none disabled:opacity-50 disabled:bg-muted/40 disabled:cursor-not-allowed", multiple ? sc.multi : sc.single, sc.textClass, variant === "flush" ? cn("rounded-none pl-0", sc.gap, hasRightClear ? sc.flushPrClear : sc.flushPr) : cn(sc.radius, sc.pl, sc.gap, hasRightClear ? sc.prClear : sc.pr), getSelectVariantClasses(variant, hasError), open && getSelectOpenClasses(variant, hasError), disabled && "pointer-events-none opacity-50 bg-muted/40", !disabled && readOnly && "bg-muted/20 cursor-default", className);
	const triggerDisplay = /* @__PURE__ */ jsx("div", {
		className: cn("flex items-center min-w-0 flex-1", multiple ? "flex-wrap gap-1.5 py-0.5 sm:py-0" : "gap-2 truncate"),
		children: selectedItems.length === 0 ? /* @__PURE__ */ jsx("span", {
			className: "truncate text-muted-foreground",
			children: placeholder
		}) : multiple ? /* @__PURE__ */ jsx(SelectSelectedBadges, {
			items: selectedItems,
			sc,
			badgeVariant,
			colorCycle,
			disabled: disabled || readOnly,
			min,
			onRemove: (val) => updateValue(selectedValues.filter((v) => v !== val))
		}) : /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(SelectAvatarOrIcon, {
			avatar: selectedItems[0]?.avatar,
			icon: selectedItems[0]?.icon,
			alt: "",
			mediaSize: "trigger"
		}), /* @__PURE__ */ jsx("span", {
			className: "truncate text-foreground font-medium",
			children: selectedItems[0]?.label
		})] })
	});
	const multiInputName = name ? name.endsWith("[]") ? name : `${name}[]` : void 0;
	return /* @__PURE__ */ jsxs("div", {
		ref: rootRef,
		className: cn("vibe-select vibe-select-remote", multiple ? "vibe-select-multiple" : "vibe-select-single", "relative w-full", wrapperClassName),
		"vibe:select": "",
		...multiple ? { "vibe:select:multiple": "" } : {},
		onKeyDown: handleKeyDown,
		onKeyUp: (event) => handleSelectKeyUp(event, suppressSpaceKeyUpRef, searchInputRef),
		children: [
			/* @__PURE__ */ jsx(FieldLabel, {
				labelId: label ? labelId : void 0,
				htmlFor: `${selectId}-trigger`,
				label,
				required,
				description,
				descriptionId: description ? `${selectId}-description` : void 0
			}),
			name ? multiple ? separator ? /* @__PURE__ */ jsx("input", {
				type: "hidden",
				name,
				value: selectedValues.join(separator)
			}) : selectedValues.map((v) => /* @__PURE__ */ jsx("input", {
				type: "hidden",
				name: multiInputName,
				value: v
			}, v)) : /* @__PURE__ */ jsx("input", {
				type: "hidden",
				name,
				value: selectedValues[0] ?? ""
			}) : null,
			/* @__PURE__ */ jsxs("div", {
				className: "relative",
				children: [
					multiple ? /* @__PURE__ */ jsx("div", {
						ref: setTriggerRefs,
						id: `${selectId}-trigger`,
						role: "combobox",
						tabIndex: disabled ? -1 : 0,
						"aria-label": !label ? ariaLabel : void 0,
						"aria-labelledby": label ? labelId : void 0,
						"aria-expanded": open,
						"aria-controls": open ? listboxId : void 0,
						"aria-haspopup": "listbox",
						"aria-activedescendant": activeOptionId,
						"aria-disabled": disabled || void 0,
						"aria-readonly": readOnly || void 0,
						"aria-required": required || void 0,
						"aria-invalid": hasError ? "true" : "false",
						"aria-describedby": describedBy,
						onClick: toggleOpen,
						className: triggerClasses,
						children: triggerDisplay
					}) : /* @__PURE__ */ jsx("button", {
						ref: setTriggerRefs,
						id: `${selectId}-trigger`,
						type: "button",
						role: "combobox",
						"aria-label": !label ? ariaLabel : void 0,
						"aria-expanded": open,
						"aria-controls": open ? listboxId : void 0,
						"aria-haspopup": "listbox",
						"aria-activedescendant": activeOptionId,
						"aria-readonly": readOnly || void 0,
						"aria-required": required || void 0,
						"aria-invalid": hasError ? "true" : "false",
						"aria-describedby": describedBy,
						disabled,
						onClick: toggleOpen,
						className: triggerClasses,
						children: triggerDisplay
					}),
					/* @__PURE__ */ jsx(SelectTrailingControls, {
						sc,
						clearable,
						hasValue: selectedValues.length > 0,
						disabled: disabled || readOnly,
						open,
						hasError,
						onClear: handleClear
					}),
					open ? /* @__PURE__ */ jsxs("div", {
						ref: floatingRef,
						className: cn("vibe-select-dropdown absolute left-0 right-0 z-50 w-full p-0 border border-border bg-popover text-popover-foreground shadow-xl overflow-hidden focus:outline-none animate-vibe-fade-up", flippedUp ? "bottom-full mb-1.5" : "top-full mt-1.5"),
						children: [
							/* @__PURE__ */ jsx(SelectSearchInput, {
								inputRef: searchInputRef,
								value: search,
								placeholder: searchPlaceholder,
								loading,
								onChange: (next) => {
									setSearch(next);
									setActiveIndex(0);
								},
								onClear: () => {
									setSearch("");
									setFetchNonce((n) => n + 1);
								}
							}),
							multiple ? /* @__PURE__ */ jsx(SelectMultiCounter, {
								count: selectedValues.length,
								min,
								max,
								onReset: handleClear
							}) : null,
							/* @__PURE__ */ jsx("div", {
								id: listboxId,
								role: "listbox",
								"aria-multiselectable": multiple || void 0,
								className: "max-h-52 overflow-y-auto p-1 space-y-0.5 scrollbar focus:outline-none",
								children: loading && remoteOptions.length === 0 ? /* @__PURE__ */ jsxs("div", {
									role: "status",
									"aria-live": "polite",
									className: "py-8 px-4 text-center text-xs text-muted-foreground flex flex-col items-center justify-center gap-2",
									children: [/* @__PURE__ */ jsx("svg", {
										className: "size-5 animate-spin text-primary",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "2.5",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M21 12a9 9 0 1 1-6.219-8.56" })
									}), /* @__PURE__ */ jsx("span", { children: "Loading options..." })]
								}) : hasNetworkError ? /* @__PURE__ */ jsxs("div", {
									role: "alert",
									className: "py-6 px-3 text-center text-xs text-destructive flex flex-col items-center gap-1.5",
									children: [
										/* @__PURE__ */ jsxs("svg", {
											className: "size-5 text-destructive/80",
											viewBox: "0 0 24 24",
											fill: "none",
											stroke: "currentColor",
											strokeWidth: "1.5",
											strokeLinecap: "round",
											strokeLinejoin: "round",
											"aria-hidden": "true",
											children: [
												/* @__PURE__ */ jsx("circle", {
													cx: "12",
													cy: "12",
													r: "10"
												}),
												/* @__PURE__ */ jsx("line", {
													x1: "12",
													y1: "7.5",
													x2: "12",
													y2: "12.75"
												}),
												/* @__PURE__ */ jsx("circle", {
													cx: "12",
													cy: "16.25",
													r: "1.15",
													fill: "currentColor",
													stroke: "none"
												})
											]
										}),
										/* @__PURE__ */ jsx("span", { children: "Failed to load options." }),
										/* @__PURE__ */ jsx("button", {
											type: "button",
											onClick: () => setFetchNonce((n) => n + 1),
											className: "mt-1 px-2 py-1 rounded-xs text-[11px] underline text-foreground hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer",
											children: "Retry"
										})
									]
								}) : search.trim().length < minChars && remoteOptions.length === 0 ? /* @__PURE__ */ jsxs("div", {
									role: "status",
									"aria-live": "polite",
									className: "py-6 px-3 text-center text-xs text-muted-foreground",
									children: [
										"Type at least ",
										minChars,
										" ",
										minChars === 1 ? "character" : "characters",
										"..."
									]
								}) : remoteOptions.length === 0 && hasLoadedOnce ? /* @__PURE__ */ jsxs("div", {
									role: "status",
									"aria-live": "polite",
									className: "py-6 px-3 text-center text-xs text-muted-foreground",
									children: [/* @__PURE__ */ jsxs("svg", {
										className: "size-6 mx-auto mb-1.5 text-muted-foreground/50",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: [
											/* @__PURE__ */ jsx("circle", {
												cx: "11.5",
												cy: "11.5",
												r: "9.5"
											}),
											/* @__PURE__ */ jsx("path", { d: "m20 20-2-2" }),
											/* @__PURE__ */ jsx("path", { d: "M9 11.5h5" })
										]
									}), /* @__PURE__ */ jsx("span", { children: emptyText })]
								}) : remoteOptions.map((opt, idx) => {
									const isSelected = selectedValues.includes(opt.value);
									const isMaxLocked = multiple && max !== void 0 && !isSelected && selectedValues.length >= max;
									return /* @__PURE__ */ jsx(SelectOptionItem, {
										id: `${selectId}-opt-${idx}`,
										option: opt,
										multiple,
										isSelected,
										isFocused: idx === activeIndex,
										isDisabled: Boolean(opt.disabled) || isMaxLocked,
										buttonRef: (el) => {
											optionRefs.current[idx] = el;
										},
										onHover: () => setActiveIndex(idx),
										onSelect: () => toggleOption(opt)
									}, opt.value);
								})
							})
						]
					}) : null
				]
			}),
			/* @__PURE__ */ jsx(FieldMessage, {
				id: selectId,
				error: resolvedError,
				info
			})
		]
	});
});
//#endregion
export { SelectRemote };
