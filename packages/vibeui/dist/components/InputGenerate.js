'use client';
import { cn } from "../lib/cn.js";
import { FieldLabel, FieldMessage, buildDescribedBy } from "./Field.js";
import { useFieldError } from "./Form.js";
import { INPUT_SIZE_CONFIG, getFieldAnimationClass, getInputVariantClasses } from "./Input.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/InputGenerate.tsx
var CHARSETS = {
	alphanumeric: "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789",
	numeric: "0123456789",
	alphabetic: "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz",
	uppercase: "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789",
	lowercase: "abcdefghijklmnopqrstuvwxyz0123456789",
	hex: "0123456789abcdef"
};
function randomIndex(max) {
	if (typeof crypto !== "undefined" && typeof crypto.getRandomValues === "function") {
		const arr = /* @__PURE__ */ new Uint32Array(1);
		crypto.getRandomValues(arr);
		return arr[0] % max;
	}
	return Math.floor(Math.random() * max);
}
function buildGeneratedValue(opts) {
	if (opts.generator === "uuid") {
		if (typeof crypto !== "undefined" && typeof crypto.randomUUID === "function") return opts.uppercase ? crypto.randomUUID().toUpperCase() : crypto.randomUUID();
		return "xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx".replace(/[xy]/g, (c) => {
			const r = randomIndex(16);
			return (c === "x" ? r : r & 3 | 8).toString(16);
		});
	}
	let core = "";
	if (opts.generator === "pattern" && opts.pattern) {
		const letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
		const lowerLetters = "abcdefghijklmnopqrstuvwxyz";
		const digits = "0123456789";
		const alnum = CHARSETS.uppercase;
		core = opts.pattern.split("").map((ch) => {
			if (ch === "#") return digits[randomIndex(10)];
			if (ch === "@") return letters[randomIndex(26)];
			if (ch === "?") return lowerLetters[randomIndex(26)];
			if (ch === "*") return alnum[randomIndex(alnum.length)];
			return ch;
		}).join("");
	} else if (opts.generator === "slug") {
		const pool = CHARSETS.lowercase;
		core = `${Array.from({ length: 4 }, () => pool[randomIndex(pool.length)]).join("")}-${Array.from({ length: Math.max(4, opts.length - 4) }, () => pool[randomIndex(pool.length)]).join("")}`;
	} else {
		const pool = CHARSETS[opts.charset] ?? opts.charset;
		core = Array.from({ length: opts.length }, () => pool[randomIndex(pool.length)]).join("");
		if (opts.chunk && opts.chunk > 0 && opts.separator) {
			const parts = [];
			for (let i = 0; i < core.length; i += opts.chunk) parts.push(core.slice(i, i + opts.chunk));
			core = parts.join(opts.separator);
		}
	}
	if (opts.uppercase && opts.generator !== "slug" && opts.generator !== "pattern") core = core.toUpperCase();
	return `${opts.prefix ?? ""}${core}${opts.suffix ?? ""}`;
}
var InputGenerate = React$1.forwardRef(function InputGenerate({ id, name, label, description, info, error, errorName, value, defaultValue = "", onValueChange, onGenerate, onAvailabilityChange, generator = "random", length = 8, charset = "alphanumeric", pattern, prefix, suffix, separator, chunk, uppercase = true, copyable = true, autoGenerate = false, leadingIcon, icon, url, method = "POST", responseKey = "code", checkUrl, checkMethod = "GET", checkDebounce = 400, autoCheck = true, headers, checkHeaders, params, size = "md", variant = "primary", animation = false, disabled = false, readOnly = false, wrapperClassName, className, autoComplete = "off", spellCheck = false, onChange: userOnChange, ...props }, ref) {
	const reactId = React$1.useId();
	const inputId = id ?? name ?? `vibe-generate-${reactId}`;
	const formError = useFieldError(errorName ?? name ?? "");
	const resolvedError = error !== void 0 ? error : formError;
	const hasError = Boolean(resolvedError);
	const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;
	const describedBy = buildDescribedBy(inputId, {
		error: resolvedError,
		description,
		info
	});
	const [uncontrolled, setUncontrolled] = React$1.useState(defaultValue);
	const [copied, setCopied] = React$1.useState(false);
	const [generating, setGenerating] = React$1.useState(false);
	const [availability, setAvailability] = React$1.useState("idle");
	const [availabilityMessage, setAvailabilityMessage] = React$1.useState("");
	const [liveAnnouncement, setLiveAnnouncement] = React$1.useState("");
	const current = value !== void 0 ? value : uncontrolled;
	const didAutoGenRef = React$1.useRef(false);
	const inputRef = React$1.useRef(null);
	const setRefs = React$1.useCallback((node) => {
		inputRef.current = node;
		if (typeof ref === "function") ref(node);
		else if (ref) ref.current = node;
	}, [ref]);
	const resolvedIcon = leadingIcon ?? icon;
	const announce = React$1.useCallback((message) => {
		setLiveAnnouncement("");
		window.setTimeout(() => setLiveAnnouncement(message), 20);
	}, []);
	const setStatus = React$1.useCallback((status, message = "") => {
		setAvailability(status);
		setAvailabilityMessage(message);
		onAvailabilityChange?.(status);
	}, [onAvailabilityChange]);
	React$1.useEffect(() => {
		if (!checkUrl || !autoCheck || !current) {
			setStatus("idle", "");
			return;
		}
		const ac = new AbortController();
		const timer = window.setTimeout(async () => {
			setStatus("checking", "");
			try {
				const targetUrl = new URL(checkUrl, window.location.origin);
				if (params) Object.entries(params).forEach(([k, v]) => targetUrl.searchParams.set(k, v));
				let fetchUrl = targetUrl.toString();
				const init = {
					method: checkMethod,
					headers: {
						Accept: "application/json",
						...headers ?? {},
						...checkHeaders ?? {}
					},
					signal: ac.signal
				};
				if (checkMethod === "GET") {
					targetUrl.searchParams.set("code", current.trim());
					fetchUrl = targetUrl.toString();
				} else {
					init.headers = {
						"Content-Type": "application/json",
						...init.headers
					};
					init.body = JSON.stringify({
						code: current.trim(),
						...params ?? {}
					});
				}
				const res = await fetch(fetchUrl, init);
				if (!res.ok) throw new Error(`HTTP ${res.status}`);
				const data = await res.json();
				if ((data?.available === true || data?.valid === true || data?.status === "available" || data?.is_unique === true || data?.available === void 0) && data?.available !== false && data?.valid !== false) setStatus("available", data?.message ?? "Available");
				else setStatus("taken", data?.message ?? "Already taken or invalid");
			} catch {
				if (!ac.signal.aborted) setStatus("error", "Failed to verify code availability");
			}
		}, checkDebounce);
		return () => {
			window.clearTimeout(timer);
			ac.abort();
		};
	}, [
		autoCheck,
		checkDebounce,
		checkHeaders,
		checkMethod,
		checkUrl,
		current,
		headers,
		params,
		setStatus
	]);
	const triggerGenerate = React$1.useCallback(async () => {
		if (disabled || readOnly || generator === "none" || generating) return;
		let generated = "";
		if (url) {
			setGenerating(true);
			try {
				const targetUrl = new URL(url, window.location.origin);
				if (params) Object.entries(params).forEach(([k, v]) => targetUrl.searchParams.set(k, v));
				const res = await fetch(targetUrl.toString(), {
					method,
					headers: {
						Accept: "application/json",
						"Content-Type": "application/json",
						...headers ?? {}
					},
					body: method === "POST" ? JSON.stringify(params ?? {}) : void 0
				});
				if (!res.ok) throw new Error(`HTTP ${res.status}`);
				const data = await res.json();
				let resolvedValue;
				if (responseKey.includes(".")) resolvedValue = responseKey.split(".").reduce((acc, part) => {
					if (acc && typeof acc === "object") return acc[part];
				}, data);
				else {
					const nestedData = data.data;
					resolvedValue = data[responseKey] !== void 0 ? data[responseKey] : nestedData?.[responseKey] !== void 0 ? nestedData[responseKey] : data.code ?? data.value;
				}
				generated = resolvedValue !== null && resolvedValue !== void 0 ? String(resolvedValue) : "";
			} catch {
				setStatus("error", "Failed to generate code from server");
			} finally {
				setGenerating(false);
			}
		} else generated = buildGeneratedValue({
			generator,
			length,
			charset,
			pattern,
			prefix,
			suffix,
			separator,
			chunk,
			uppercase
		});
		if (!generated) return;
		if (value === void 0) setUncontrolled(generated);
		onValueChange?.(generated);
		onGenerate?.(generated);
		announce(generated);
	}, [
		announce,
		charset,
		chunk,
		disabled,
		generating,
		generator,
		headers,
		length,
		method,
		onGenerate,
		onValueChange,
		params,
		pattern,
		prefix,
		readOnly,
		responseKey,
		separator,
		setStatus,
		suffix,
		uppercase,
		url,
		value
	]);
	React$1.useEffect(() => {
		if (autoGenerate && !didAutoGenRef.current && !current && !disabled && !readOnly && generator !== "none") {
			didAutoGenRef.current = true;
			triggerGenerate();
		}
	}, [
		autoGenerate,
		current,
		disabled,
		generator,
		readOnly,
		triggerGenerate
	]);
	const handleCopy = () => {
		if (!current || disabled || typeof navigator === "undefined" || !navigator.clipboard) return;
		navigator.clipboard.writeText(current).then(() => {
			setCopied(true);
			announce("Copied to clipboard!");
			window.setTimeout(() => setCopied(false), 1800);
		}).catch(() => {
			announce("Copy failed");
		});
	};
	const shouldUppercase = uppercase && generator !== "uuid" && generator !== "slug";
	return /* @__PURE__ */ jsxs("div", {
		className: cn("vibe-input-generate w-full", wrapperClassName),
		children: [
			/* @__PURE__ */ jsx(FieldLabel, {
				htmlFor: inputId,
				label,
				required: props.required,
				description,
				descriptionId: description ? `${inputId}-description` : void 0
			}),
			/* @__PURE__ */ jsxs("div", {
				onClick: (event) => {
					if (!event.target.closest("button, a, input")) inputRef.current?.focus();
				},
				className: cn("vibe-input-control relative w-full flex items-center cursor-text overflow-hidden transition-colors duration-150", variant === "flush" ? `${sc.heightText} rounded-none px-0` : `${sc.heightText} ${sc.radius}`, getInputVariantClasses(variant, hasError), disabled && "opacity-50 pointer-events-none bg-muted/40 cursor-not-allowed", !disabled && readOnly && "bg-muted/20 cursor-default", getFieldAnimationClass(animation, hasError), className),
				children: [
					resolvedIcon ? /* @__PURE__ */ jsx("div", {
						className: cn("flex items-center shrink-0 text-muted-foreground select-none pointer-events-none", sc.leadingPad),
						"aria-hidden": "true",
						children: /* @__PURE__ */ jsx("span", {
							className: cn("flex items-center justify-center", sc.iconSize),
							children: resolvedIcon
						})
					}) : null,
					/* @__PURE__ */ jsx("input", {
						...props,
						ref: setRefs,
						id: inputId,
						name,
						type: "text",
						autoComplete,
						spellCheck,
						value: current,
						disabled,
						readOnly,
						"aria-invalid": hasError ? "true" : "false",
						"aria-describedby": describedBy,
						onChange: (e) => {
							const rawNext = e.currentTarget.value;
							const next = shouldUppercase ? rawNext.toUpperCase() : rawNext;
							if (value === void 0) setUncontrolled(next);
							onValueChange?.(next);
							userOnChange?.(e);
						},
						className: cn("w-full flex-1 min-w-0 h-full bg-transparent border-0 font-mono tracking-wide focus:outline-none focus:ring-0 disabled:pointer-events-none read-only:cursor-default", resolvedIcon ? "pl-0" : sc.plDefault, sc.inputFont, hasError ? "text-destructive placeholder:text-destructive/50" : "text-foreground placeholder:text-muted-foreground")
					}),
					/* @__PURE__ */ jsxs("div", {
						className: cn("flex items-center gap-1 shrink-0", sc.trailingPad),
						children: [
							checkUrl && availability !== "idle" ? /* @__PURE__ */ jsx("span", {
								className: cn("inline-flex items-center justify-center mr-0.5", availability === "available" && "text-success", availability === "taken" && "text-destructive", availability === "error" && "text-warning", availability === "checking" && "text-primary"),
								title: availabilityMessage || availability,
								"aria-hidden": "true",
								children: availability === "checking" ? /* @__PURE__ */ jsxs("svg", {
									className: cn("animate-spin", sc.iconSize),
									viewBox: "0 0 24 24",
									fill: "none",
									"aria-hidden": "true",
									children: [/* @__PURE__ */ jsx("circle", {
										className: "opacity-25",
										cx: "12",
										cy: "12",
										r: "10",
										stroke: "currentColor",
										strokeWidth: "3"
									}), /* @__PURE__ */ jsx("path", {
										className: "opacity-75",
										fill: "currentColor",
										d: "M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
									})]
								}) : availability === "available" ? /* @__PURE__ */ jsxs("svg", {
									className: sc.iconSize,
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2",
									"aria-hidden": "true",
									children: [/* @__PURE__ */ jsx("path", { d: "M22 11.08V12a10 10 0 1 1-5.93-9.14" }), /* @__PURE__ */ jsx("polyline", { points: "22 4 12 14.01 9 11.01" })]
								}) : availability === "error" ? /* @__PURE__ */ jsxs("svg", {
									className: sc.iconSize,
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2",
									"aria-hidden": "true",
									children: [
										/* @__PURE__ */ jsx("path", { d: "m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" }),
										/* @__PURE__ */ jsx("line", {
											x1: "12",
											y1: "9",
											x2: "12",
											y2: "13"
										}),
										/* @__PURE__ */ jsx("line", {
											x1: "12",
											y1: "17",
											x2: "12.01",
											y2: "17"
										})
									]
								}) : /* @__PURE__ */ jsxs("svg", {
									className: sc.iconSize,
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2",
									"aria-hidden": "true",
									children: [/* @__PURE__ */ jsx("circle", {
										cx: "12",
										cy: "12",
										r: "10"
									}), /* @__PURE__ */ jsx("path", { d: "m15 9-6 6M9 9l6 6" })]
								})
							}) : null,
							copyable ? /* @__PURE__ */ jsx("button", {
								type: "button",
								onClick: handleCopy,
								disabled: !current || disabled,
								title: copied ? "Copied to clipboard!" : "Copy to clipboard",
								"aria-label": "Copy code",
								className: "inline-flex min-w-6 min-h-6 p-1 items-center justify-center rounded-md text-muted-foreground hover:text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer disabled:opacity-40 disabled:pointer-events-none",
								children: copied ? /* @__PURE__ */ jsx("svg", {
									className: "size-3.5 text-success",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2.5",
									"aria-hidden": "true",
									children: /* @__PURE__ */ jsx("path", { d: "M5 13l4 4L19 7" })
								}) : /* @__PURE__ */ jsxs("svg", {
									className: "size-3.5",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "1.75",
									"aria-hidden": "true",
									children: [/* @__PURE__ */ jsx("rect", {
										x: "9",
										y: "9",
										width: "13",
										height: "13",
										rx: "2"
									}), /* @__PURE__ */ jsx("path", { d: "M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" })]
								})
							}) : null,
							copyable && generator !== "none" ? /* @__PURE__ */ jsx("span", {
								className: "h-3.5 w-px bg-border/80 self-center",
								"aria-hidden": "true"
							}) : null,
							generator !== "none" ? /* @__PURE__ */ jsx("button", {
								type: "button",
								onClick: () => void triggerGenerate(),
								disabled: disabled || readOnly || generating,
								"aria-label": "Generate code",
								title: generating ? "Generating..." : "Generate new code",
								className: "inline-flex min-w-6 min-h-6 p-1 items-center justify-center rounded-md text-primary hover:text-primary-foreground hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer transition-colors disabled:opacity-50 disabled:pointer-events-none",
								children: /* @__PURE__ */ jsxs("svg", {
									className: cn("size-3.5", generating && "animate-spin"),
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "1.8",
									"aria-hidden": "true",
									children: [
										/* @__PURE__ */ jsx("path", { d: "M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" }),
										/* @__PURE__ */ jsx("path", { d: "M3 3v5h5" }),
										/* @__PURE__ */ jsx("path", { d: "M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" }),
										/* @__PURE__ */ jsx("path", { d: "M16 16h5v5" })
									]
								})
							}) : null
						]
					})
				]
			}),
			/* @__PURE__ */ jsx("p", {
				role: "status",
				"aria-live": "polite",
				className: "sr-only",
				children: liveAnnouncement
			}),
			checkUrl && availabilityMessage && !hasError ? /* @__PURE__ */ jsx("div", {
				role: "status",
				"aria-live": "polite",
				className: cn("mt-1.5 text-xs flex items-center gap-1.5 font-medium", availability === "available" && "text-success", availability === "taken" && "text-destructive", availability === "error" && "text-warning", availability === "checking" && "text-muted-foreground"),
				children: /* @__PURE__ */ jsx("span", { children: availabilityMessage })
			}) : /* @__PURE__ */ jsx(FieldMessage, {
				id: inputId,
				error: resolvedError,
				info
			})
		]
	});
});
//#endregion
export { InputGenerate };
