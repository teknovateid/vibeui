'use client';
import { cn } from "../lib/cn.js";
import { Button } from "./Button.js";
import { Badge } from "./Badge.js";
import { useOptionalChatBlockingContext } from "./ChatBlockingContext.js";
import { Highlight } from "./Highlight.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/ChatConfirm.tsx
var CONFIRM_I18N = {
	en: {
		groupLabel: "Confirmation required",
		risk: {
			info: "Info",
			warning: "Review",
			destructive: "High risk"
		},
		status: {
			pending: "Awaiting confirmation",
			submitting: "Processing...",
			approved: "Approved",
			answered: "Answered",
			rejected: "Rejected",
			skipped: "Skipped",
			expired: "Expired",
			error: "Action failed"
		},
		actions: {
			approve: "Approve",
			run: "Run",
			submit: "Submit answer",
			confirm: "Confirm",
			reject: "Reject",
			cancel: "Cancel",
			skip: "Skip",
			retry: "Retry"
		},
		paramsToggle: "Parameters",
		detailsToggle: "View details",
		viewTable: "Table",
		viewJson: "JSON",
		editParams: "Edit parameters",
		doneEditing: "Done",
		invalidJson: "Invalid JSON syntax.",
		sessionRemember: "Allow for this session",
		otherLabel: "Other",
		otherPlaceholder: "Type your answer...",
		expiringSoon: "Confirmation expiring soon",
		resolvedBy: "by :name",
		resolvedSession: "Allowed for session",
		blockingNotice: "Please respond to the pending confirmation before sending a new message."
	},
	id: {
		groupLabel: "Konfirmasi diperlukan",
		risk: {
			info: "Info",
			warning: "Tinjau",
			destructive: "Risiko tinggi"
		},
		status: {
			pending: "Menunggu konfirmasi",
			submitting: "Memproses...",
			approved: "Disetujui",
			answered: "Dijawab",
			rejected: "Ditolak",
			skipped: "Dilewati",
			expired: "Kedaluwarsa",
			error: "Aksi gagal"
		},
		actions: {
			approve: "Setujui",
			run: "Jalankan",
			submit: "Kirim jawaban",
			confirm: "Konfirmasi",
			reject: "Tolak",
			cancel: "Batalkan",
			skip: "Lewati",
			retry: "Coba lagi"
		},
		paramsToggle: "Parameter",
		detailsToggle: "Lihat detail",
		viewTable: "Tabel",
		viewJson: "JSON",
		editParams: "Edit parameter",
		doneEditing: "Selesai",
		invalidJson: "Format JSON tidak valid.",
		sessionRemember: "Izinkan untuk sesi ini",
		otherLabel: "Lainnya",
		otherPlaceholder: "Tulis jawaban Anda...",
		expiringSoon: "Konfirmasi segera berakhir",
		resolvedBy: "oleh :name",
		resolvedSession: "Diizinkan untuk sesi ini",
		blockingNotice: "Harap tanggapi konfirmasi yang tertunda sebelum mengirim pesan baru."
	}
};
var TERMINAL_STATUSES = [
	"approved",
	"answered",
	"rejected",
	"skipped",
	"expired"
];
function parseExpiresMs(expiresAt, ttl) {
	if (expiresAt !== void 0 && expiresAt !== null && expiresAt !== "") {
		if (typeof expiresAt === "number" && Number.isFinite(expiresAt)) return expiresAt < 0xe8d4a51000 ? expiresAt * 1e3 : expiresAt;
		const raw = String(expiresAt).trim();
		if (/^\d+$/.test(raw)) {
			const num = Number(raw);
			return num < 0xe8d4a51000 ? num * 1e3 : num;
		}
		const parsed = Date.parse(raw);
		if (!Number.isNaN(parsed)) return parsed;
	}
	if (ttl !== void 0 && ttl !== null && ttl > 0) return Date.now() + ttl * 1e3;
	return null;
}
function formatNowHHMM() {
	const d = /* @__PURE__ */ new Date();
	return `${String(d.getHours()).padStart(2, "0")}:${String(d.getMinutes()).padStart(2, "0")}`;
}
function normalizeParams(raw) {
	if (!raw) return {};
	if (typeof raw === "string") {
		try {
			const parsed = JSON.parse(raw);
			if (parsed && typeof parsed === "object" && !Array.isArray(parsed)) return parsed;
		} catch {
			return { value: raw };
		}
		return { value: raw };
	}
	return raw;
}
function ConfirmTypeIcon({ type, risk, className }) {
	const props = {
		className: cn("size-3.5 shrink-0", className),
		"aria-hidden": true,
		viewBox: "0 0 24 24",
		fill: "none",
		stroke: "currentColor",
		strokeWidth: 2,
		strokeLinecap: "round",
		strokeLinejoin: "round"
	};
	if (type === "code") return /* @__PURE__ */ jsxs("svg", {
		...props,
		children: [/* @__PURE__ */ jsx("polyline", { points: "4 17 10 11 4 5" }), /* @__PURE__ */ jsx("line", {
			x1: "12",
			x2: "20",
			y1: "19",
			y2: "19"
		})]
	});
	if (type === "question") return /* @__PURE__ */ jsxs("svg", {
		...props,
		children: [
			/* @__PURE__ */ jsx("circle", {
				cx: "12",
				cy: "12",
				r: "10"
			}),
			/* @__PURE__ */ jsx("path", { d: "M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" }),
			/* @__PURE__ */ jsx("path", { d: "M12 17h.01" })
		]
	});
	if (type === "summary") return /* @__PURE__ */ jsxs("svg", {
		...props,
		children: [
			/* @__PURE__ */ jsx("path", { d: "m3 17 2 2 4-4" }),
			/* @__PURE__ */ jsx("path", { d: "m3 7 2 2 4-4" }),
			/* @__PURE__ */ jsx("path", { d: "M13 6h8" }),
			/* @__PURE__ */ jsx("path", { d: "M13 12h8" }),
			/* @__PURE__ */ jsx("path", { d: "M13 18h8" })
		]
	});
	if (risk === "info") return /* @__PURE__ */ jsx("svg", {
		...props,
		children: /* @__PURE__ */ jsx("path", { d: "M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" })
	});
	return /* @__PURE__ */ jsxs("svg", {
		...props,
		children: [
			/* @__PURE__ */ jsx("path", { d: "m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" }),
			/* @__PURE__ */ jsx("path", { d: "M12 9v4" }),
			/* @__PURE__ */ jsx("path", { d: "M12 17h.01" })
		]
	});
}
/**
* Human-in-the-loop confirmation card for AI tool approvals, code/command runs, clarification questions, and summaries.
*/
var ChatConfirm = React$1.forwardRef(function ChatConfirm({ id, type = "action", status: controlledStatus, defaultStatus = "pending", risk = "info", title, description, tool = null, badge, params, paramsView: initialParamsView = "table", paramsOpen = false, approveLabel, rejectLabel, showReject = true, errorMessage: controlledError = null, resolvedBy: controlledResolvedBy = null, resolvedAt: controlledResolvedAt = null, resolvedSummary: controlledResolvedSummary = null, autoResolve = false, embedded = false, grouped = false, locale, code = null, language, filename, lineNumbers = false, codeMaxHeight = "16rem", copyable = true, options: rawOptions = [], multiple = false, optionsLayout = "list", selected: initialSelected = null, allowOther = false, otherLabel, otherPlaceholder, allowSkip = false, summary: rawSummary = [], total = null, note = null, expiresAt = null, ttl = null, editableParams = false, allowSessionRemember = false, sessionRememberLabel, blocking = false, blockingMessage, escapeToReject = false, headerSlot, bodySlot, actionsSlot, resolvedSlot, onDecision, onExpire, children, className, ...props }, ref) {
	const generatedId = React$1.useId().replace(/:/g, "");
	const confirmId = id ?? `vibe-confirm-${generatedId}`;
	const blockingCtx = useOptionalChatBlockingContext();
	const i18n = CONFIRM_I18N[(locale || blockingCtx?.locale || "en").toLowerCase().startsWith("id") ? "id" : "en"];
	const cardRef = React$1.useRef(null);
	const setCardRef = React$1.useCallback((node) => {
		cardRef.current = node;
		if (typeof ref === "function") ref(node);
		else if (ref) ref.current = node;
	}, [ref]);
	const [internalStatus, setInternalStatus] = React$1.useState(defaultStatus);
	const status = controlledStatus ?? internalStatus;
	const isTerminal = TERMINAL_STATUSES.includes(status);
	const isSubmitting = status === "submitting";
	const isLocked = isTerminal || isSubmitting;
	const submittingRef = React$1.useRef(false);
	React$1.useEffect(() => {
		if (status !== "submitting") submittingRef.current = false;
	}, [status]);
	const [activeDecision, setActiveDecision] = React$1.useState(null);
	const [internalError, setInternalError] = React$1.useState("");
	const [internalResolvedBy, setInternalResolvedBy] = React$1.useState("");
	const [internalResolvedAt, setInternalResolvedAt] = React$1.useState("");
	const [internalResolvedSummary, setInternalResolvedSummary] = React$1.useState("");
	const errorMsg = controlledError ?? internalError;
	const resolvedBy = controlledResolvedBy ?? internalResolvedBy;
	const resolvedAt = controlledResolvedAt ?? internalResolvedAt;
	const baseParams = React$1.useMemo(() => normalizeParams(params), [params]);
	const hasNestedParams = React$1.useMemo(() => Object.values(baseParams).some((v) => v !== null && typeof v === "object"), [baseParams]);
	const [paramsView, setParamsView] = React$1.useState(initialParamsView);
	const [isEditingParams, setIsEditingParams] = React$1.useState(false);
	const [editedParams, setEditedParams] = React$1.useState(baseParams);
	const [editedJson, setEditedJson] = React$1.useState(() => JSON.stringify(baseParams, null, 2));
	const [paramsError, setParamsError] = React$1.useState("");
	const [edited, setEdited] = React$1.useState(false);
	const [remember, setRemember] = React$1.useState(false);
	React$1.useEffect(() => {
		setEditedParams(baseParams);
		setEditedJson(JSON.stringify(baseParams, null, 2));
	}, [baseParams]);
	const normalizedOptions = React$1.useMemo(() => rawOptions.map((opt) => typeof opt === "string" ? {
		value: opt,
		label: opt
	} : {
		...opt,
		label: opt.label ?? opt.value
	}), [rawOptions]);
	const [selectedSingle, setSelectedSingle] = React$1.useState(() => !multiple && initialSelected !== null ? Array.isArray(initialSelected) ? String(initialSelected[0] ?? "") : String(initialSelected) : "");
	const [selectedMulti, setSelectedMulti] = React$1.useState(() => multiple && initialSelected !== null ? Array.isArray(initialSelected) ? initialSelected.map(String) : [String(initialSelected)] : []);
	const [otherSelected, setOtherSelected] = React$1.useState(false);
	const [otherText, setOtherText] = React$1.useState("");
	const normalizedSummary = React$1.useMemo(() => {
		if (Array.isArray(rawSummary)) return rawSummary;
		if (rawSummary && typeof rawSummary === "object") return Object.entries(rawSummary).map(([k, v]) => ({
			label: k,
			value: String(v)
		}));
		return [];
	}, [rawSummary]);
	const totalText = typeof total === "string" ? total : total?.value ?? null;
	const [announcement, setAnnouncement] = React$1.useState("");
	const announce = React$1.useCallback((text) => {
		setAnnouncement("");
		setTimeout(() => setAnnouncement(text), 25);
	}, []);
	const expiresAtMs = React$1.useMemo(() => parseExpiresMs(expiresAt, ttl), [expiresAt, ttl]);
	const [remainingSeconds, setRemainingSeconds] = React$1.useState(() => expiresAtMs !== null && !isTerminal ? Math.max(0, Math.ceil((expiresAtMs - Date.now()) / 1e3)) : null);
	const warnedSoonRef = React$1.useRef(false);
	React$1.useEffect(() => {
		if (expiresAtMs === null || isTerminal) return;
		const tick = () => {
			const rem = Math.max(0, Math.ceil((expiresAtMs - Date.now()) / 1e3));
			setRemainingSeconds(rem);
			if (rem > 0 && rem <= 30 && !warnedSoonRef.current) {
				warnedSoonRef.current = true;
				announce(i18n.expiringSoon);
			}
			if (rem <= 0) {
				if (controlledStatus === void 0) setInternalStatus("expired");
				setIsEditingParams(false);
				announce(i18n.status.expired);
				onExpire?.(confirmId);
				cardRef.current?.dispatchEvent(new CustomEvent("vibe:chat-confirm-expired", {
					bubbles: true,
					detail: {
						id: confirmId,
						type,
						tool
					}
				}));
				return false;
			}
			return true;
		};
		if (!tick()) return;
		const idTimer = window.setInterval(() => {
			if (!tick()) window.clearInterval(idTimer);
		}, 1e3);
		return () => window.clearInterval(idTimer);
	}, [
		announce,
		confirmId,
		controlledStatus,
		expiresAtMs,
		i18n.expiringSoon,
		i18n.status.expired,
		isTerminal,
		onExpire,
		tool,
		type
	]);
	const resolvedBlockingMsg = blockingMessage || i18n.blockingNotice;
	React$1.useEffect(() => {
		if (!blockingCtx) return;
		if (blocking && !isTerminal) blockingCtx.registerBlocking(confirmId, resolvedBlockingMsg, cardRef.current);
		else blockingCtx.unregisterBlocking(confirmId);
		return () => {
			blockingCtx.unregisterBlocking(confirmId);
		};
	}, [
		blocking,
		blockingCtx,
		confirmId,
		isTerminal,
		resolvedBlockingMsg
	]);
	const canSubmitQuestion = type !== "question" || (multiple ? selectedMulti.length > 0 : selectedSingle.trim() !== "") || otherSelected && otherText.trim().length > 0;
	const formatQuestionAnswer = () => {
		const lookupLabel = (val) => normalizedOptions.find((o) => o.value === val)?.label ?? val;
		const parts = multiple ? selectedMulti.map(lookupLabel) : selectedSingle ? [lookupLabel(selectedSingle)] : [];
		if (otherSelected && otherText.trim()) parts.push(otherText.trim());
		return parts.join(", ");
	};
	const resolvedSummaryText = controlledResolvedSummary ?? (internalResolvedSummary || (status === "answered" ? formatQuestionAnswer() : remember && status === "approved" ? i18n.resolvedSession : ""));
	const primaryDecision = type === "question" ? "answered" : "approved";
	const defaultApproveLabel = type === "code" ? i18n.actions.run : type === "question" ? i18n.actions.submit : type === "summary" ? i18n.actions.confirm : i18n.actions.approve;
	const resolvedApproveLabel = approveLabel || defaultApproveLabel;
	const resolvedRejectLabel = rejectLabel || (type === "code" ? i18n.actions.cancel : i18n.actions.reject);
	const submitDecision = async (decision) => {
		if (submittingRef.current || isLocked) return;
		if (type === "question" && decision === "answered" && !canSubmitQuestion) return;
		let payload = {};
		if (type === "action") if (isEditingParams && (paramsView === "json" || hasNestedParams)) try {
			payload = JSON.parse(editedJson || "{}");
			setEditedParams(payload);
			setParamsError("");
		} catch {
			setParamsError(i18n.invalidJson);
			return;
		}
		else payload = edited ? { ...editedParams } : { ...baseParams };
		else if (type === "code") payload = {
			language: language ?? null,
			code: code ?? ""
		};
		else if (type === "question") payload = {
			selected: multiple ? [...selectedMulti] : selectedSingle || null,
			other: otherSelected ? otherText.trim() : "",
			answer: formatQuestionAnswer()
		};
		else payload = {
			summaryCount: normalizedSummary.length,
			total: totalText
		};
		submittingRef.current = true;
		setActiveDecision(decision);
		setInternalError("");
		setIsEditingParams(false);
		const detail = {
			id: confirmId,
			type,
			tool: tool ?? null,
			decision,
			payload,
			remember,
			edited
		};
		if (controlledStatus === void 0) if (autoResolve) {
			setInternalStatus(decision);
			if (!internalResolvedAt) setInternalResolvedAt(formatNowHHMM());
			if (decision === "answered") setInternalResolvedSummary(formatQuestionAnswer());
			else if (decision === "approved" && remember) setInternalResolvedSummary(i18n.resolvedSession);
			announce(i18n.status[decision]);
			submittingRef.current = false;
		} else setInternalStatus("submitting");
		cardRef.current?.dispatchEvent(new CustomEvent("vibe:chat-confirm", {
			bubbles: true,
			detail
		}));
		if (onDecision) try {
			await onDecision(detail);
			if (controlledStatus === void 0 && !autoResolve) {
				setInternalStatus(decision);
				if (!internalResolvedAt) setInternalResolvedAt(formatNowHHMM());
				if (decision === "answered") setInternalResolvedSummary(formatQuestionAnswer());
				else if (decision === "approved" && remember) setInternalResolvedSummary(i18n.resolvedSession);
				announce(i18n.status[decision]);
			}
		} catch (err) {
			if (controlledStatus === void 0) {
				setInternalStatus("error");
				setInternalError(err instanceof Error ? err.message : i18n.status.error);
				announce(i18n.status.error);
			}
		} finally {
			submittingRef.current = false;
		}
	};
	const handleKeyDown = (event) => {
		if (event.key !== "Escape") return;
		if (isEditingParams) {
			event.preventDefault();
			event.stopPropagation();
			setIsEditingParams(false);
			setParamsError("");
			blockingCtx?.notifyConfirmResize();
			return;
		}
		if (escapeToReject && !isLocked) {
			event.preventDefault();
			event.stopPropagation();
			submitDecision("rejected");
		}
	};
	const riskIconTone = risk === "destructive" ? "text-destructive" : risk === "warning" ? "text-warning" : "text-muted-foreground";
	const riskDotClass = risk === "destructive" ? "bg-destructive" : risk === "warning" ? "bg-warning" : "bg-info";
	const riskPillClasses = risk === "destructive" ? "border-destructive/30 bg-destructive/8 text-destructive" : risk === "warning" ? "border-border/75 bg-background/80 text-foreground/85" : "border-border/70 bg-background/70 text-muted-foreground";
	const cardBorderClass = risk === "destructive" ? "border-destructive/30" : "border-border/80";
	const headerContextLabel = tool || (type === "code" && filename ? filename : i18n.groupLabel);
	const headerContextIsMono = Boolean(tool || type === "code" && filename);
	const terminalDotClass = status === "approved" || status === "answered" ? "bg-success" : status === "rejected" ? "bg-destructive" : status === "expired" ? "bg-warning" : "bg-muted-foreground/60";
	const terminalPillClasses = status === "approved" || status === "answered" ? "border-success/25 bg-success/8 text-success" : status === "rejected" ? "border-destructive/25 bg-destructive/8 text-destructive" : status === "expired" ? "border-warning/30 bg-warning/10 text-warning" : "border-border/70 bg-background/70 text-muted-foreground";
	const paramsEntries = Object.entries(edited ? editedParams : baseParams);
	const hasAuditDetails = type === "action" && paramsEntries.length > 0 || type === "code" && Boolean(code?.trim()) || type === "summary" && (normalizedSummary.length > 0 || Boolean(total));
	const remainingLabel = remainingSeconds !== null ? `${String(Math.floor(remainingSeconds / 60)).padStart(2, "0")}:${String(remainingSeconds % 60).padStart(2, "0")}` : "";
	const isExpiringSoon = remainingSeconds !== null && remainingSeconds > 0 && remainingSeconds <= 30;
	const renderAuditDetails = () => {
		if (!hasAuditDetails) return null;
		if (type === "action") return /* @__PURE__ */ jsxs("details", {
			onToggle: () => blockingCtx?.notifyConfirmResize(),
			className: "vibe-chat-confirm-details rounded-xl border border-border/70 bg-card/70 dark:bg-background/40 overflow-hidden",
			children: [/* @__PURE__ */ jsxs("summary", {
				className: "flex items-center justify-between gap-2 px-3 py-2 text-xs font-medium text-foreground/90 cursor-pointer select-none hover:bg-muted/45 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset",
				children: [/* @__PURE__ */ jsxs("span", {
					className: "flex items-center gap-2 min-w-0",
					children: [/* @__PURE__ */ jsx("span", { children: i18n.detailsToggle }), /* @__PURE__ */ jsx("span", {
						className: "inline-flex items-center justify-center min-w-5 h-4.5 px-1.5 rounded-full bg-muted text-[10.5px] font-mono tabular-nums text-muted-foreground",
						children: paramsEntries.length
					})]
				}), /* @__PURE__ */ jsx("svg", {
					"aria-hidden": "true",
					className: "vibe-chat-confirm-chevron size-3.5 text-muted-foreground shrink-0 transition-transform duration-150",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: 2,
					strokeLinecap: "round",
					strokeLinejoin: "round",
					children: /* @__PURE__ */ jsx("path", { d: "m6 9 6 6 6-6" })
				})]
			}), /* @__PURE__ */ jsx("div", {
				className: "border-t border-border/60 bg-background/60 dark:bg-card/40 p-2.5 overflow-x-auto",
				children: /* @__PURE__ */ jsx("pre", {
					className: "p-2.5 rounded-lg bg-muted/45 border border-border/60 font-mono text-[11px] text-foreground overflow-x-auto leading-relaxed",
					children: /* @__PURE__ */ jsx("code", { children: JSON.stringify(edited ? editedParams : baseParams, null, 2) })
				})
			})]
		});
		if (type === "code" && code) return /* @__PURE__ */ jsxs("details", {
			onToggle: () => blockingCtx?.notifyConfirmResize(),
			className: "vibe-chat-confirm-details rounded-xl border border-border/70 bg-card/70 dark:bg-background/40 overflow-hidden",
			children: [/* @__PURE__ */ jsx("summary", {
				className: "flex items-center justify-between gap-2 px-3 py-2 text-xs font-medium text-foreground/90 cursor-pointer select-none hover:bg-muted/45 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset",
				children: /* @__PURE__ */ jsx("span", { children: i18n.detailsToggle })
			}), /* @__PURE__ */ jsx("div", {
				className: "border-t border-border/60",
				children: /* @__PURE__ */ jsx(Highlight, {
					code,
					language,
					filename,
					lineNumbers,
					maxHeight: codeMaxHeight,
					copyable,
					className: "rounded-none border-0 shadow-none"
				})
			})]
		});
		if (type === "summary") return /* @__PURE__ */ jsxs("details", {
			onToggle: () => blockingCtx?.notifyConfirmResize(),
			className: "vibe-chat-confirm-details rounded-xl border border-border/70 bg-card/70 dark:bg-background/40 overflow-hidden",
			children: [/* @__PURE__ */ jsx("summary", {
				className: "flex items-center justify-between gap-2 px-3 py-2 text-xs font-medium text-foreground/90 cursor-pointer select-none hover:bg-muted/45 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset",
				children: /* @__PURE__ */ jsx("span", { children: i18n.detailsToggle })
			}), /* @__PURE__ */ jsxs("div", {
				className: "border-t border-border/60",
				children: [/* @__PURE__ */ jsx("dl", {
					className: "divide-y divide-border/50 px-3.5 py-2 text-xs",
					children: normalizedSummary.map((item, idx) => /* @__PURE__ */ jsxs("div", {
						className: "py-1.5 flex items-start justify-between gap-3",
						children: [/* @__PURE__ */ jsx("dt", {
							className: "font-medium text-foreground",
							children: item.label
						}), /* @__PURE__ */ jsx("dd", {
							className: "font-mono tabular-nums text-muted-foreground",
							children: item.value
						})]
					}, `${item.label}-${idx}`))
				}), total ? /* @__PURE__ */ jsxs("div", {
					className: "px-3.5 py-2.5 border-t border-border/60 bg-muted/25 flex items-center justify-between text-xs font-semibold text-foreground",
					children: [/* @__PURE__ */ jsx("span", { children: typeof total === "string" ? "Total" : total.label || "Total" }), /* @__PURE__ */ jsx("span", {
						className: "font-mono tabular-nums",
						children: totalText
					})]
				}) : null]
			})]
		});
		return null;
	};
	const card = /* @__PURE__ */ jsxs("div", {
		ref: setCardRef,
		id: confirmId,
		role: "group",
		"aria-labelledby": `${confirmId}-title`,
		"aria-describedby": description ? `${confirmId}-desc` : void 0,
		"aria-busy": isSubmitting ? "true" : "false",
		onKeyDown: handleKeyDown,
		className: cn("vibe-chat-confirm relative w-full min-w-0 max-w-full rounded-2xl border bg-background/90 dark:bg-muted/20 text-card-foreground shadow-[0_1px_2px_0_rgb(0_0_0/0.04)] dark:shadow-none overflow-hidden", cardBorderClass, `vibe-chat-confirm-${risk}`, className),
		...props,
		children: [/* @__PURE__ */ jsx("span", {
			role: "status",
			"aria-live": "polite",
			className: "sr-only",
			children: announcement
		}), isTerminal ? /* @__PURE__ */ jsx("div", {
			className: "vibe-chat-confirm-resolved px-4 py-2.5 bg-muted/20 space-y-2.5",
			children: resolvedSlot ?? /* @__PURE__ */ jsxs(Fragment, { children: [
				/* @__PURE__ */ jsxs("div", {
					className: "flex flex-wrap items-center justify-between gap-2.5",
					children: [/* @__PURE__ */ jsxs("div", {
						className: "flex items-center gap-2.5 min-w-0",
						children: [/* @__PURE__ */ jsx("span", {
							className: "shrink-0 text-muted-foreground",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx(ConfirmTypeIcon, {
								type,
								risk
							})
						}), /* @__PURE__ */ jsxs("div", {
							className: "min-w-0",
							children: [/* @__PURE__ */ jsx("p", {
								id: `${confirmId}-title`,
								className: "text-xs font-medium text-foreground truncate",
								children: title || tool || i18n.groupLabel
							}), resolvedSummaryText || resolvedBy || resolvedAt ? /* @__PURE__ */ jsx("p", {
								className: "text-[11px] text-muted-foreground truncate",
								children: [
									resolvedSummaryText,
									resolvedBy ? i18n.resolvedBy.replace(":name", resolvedBy) : "",
									resolvedAt
								].filter(Boolean).join(" · ")
							}) : null]
						})]
					}), /* @__PURE__ */ jsxs("span", {
						className: cn("inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[11px] font-medium shrink-0", terminalPillClasses),
						children: [/* @__PURE__ */ jsx("span", {
							className: cn("size-1.5 rounded-full", terminalDotClass),
							"aria-hidden": "true"
						}), /* @__PURE__ */ jsx("span", { children: i18n.status[status] })]
					})]
				}),
				description ? /* @__PURE__ */ jsx("p", {
					id: `${confirmId}-desc`,
					className: "sr-only",
					children: description
				}) : null,
				renderAuditDetails()
			] })
		}) : /* @__PURE__ */ jsxs("div", { children: [
			/* @__PURE__ */ jsx("div", {
				className: "px-4 py-2.5 border-b border-border/60 bg-muted/35 flex items-center justify-between gap-3",
				children: headerSlot ?? /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsxs("div", {
					className: "flex items-center gap-2 min-w-0",
					children: [/* @__PURE__ */ jsx("span", {
						className: cn("shrink-0", riskIconTone),
						"aria-hidden": "true",
						children: /* @__PURE__ */ jsx(ConfirmTypeIcon, {
							type,
							risk
						})
					}), headerContextIsMono ? /* @__PURE__ */ jsx("code", {
						className: "font-mono text-[11.5px] font-medium text-foreground/85 truncate",
						children: headerContextLabel
					}) : /* @__PURE__ */ jsx("span", {
						className: "text-[11.5px] font-medium text-muted-foreground truncate",
						children: headerContextLabel
					})]
				}), /* @__PURE__ */ jsxs("div", {
					className: "flex items-center gap-2 shrink-0",
					children: [remainingSeconds !== null && remainingSeconds > 0 ? /* @__PURE__ */ jsx("span", {
						className: cn("inline-flex items-center gap-1 font-mono text-[11px] tabular-nums", isExpiringSoon ? "text-warning font-medium" : "text-muted-foreground"),
						children: remainingLabel
					}) : null, /* @__PURE__ */ jsxs("span", {
						className: cn("inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[11px] font-medium", riskPillClasses),
						children: [/* @__PURE__ */ jsx("span", {
							className: cn("size-1.5 rounded-full", riskDotClass),
							"aria-hidden": "true"
						}), /* @__PURE__ */ jsx("span", { children: badge || i18n.risk[risk] })]
					})]
				})] })
			}),
			/* @__PURE__ */ jsxs("div", {
				className: "px-4 py-3.5 space-y-3",
				children: [
					/* @__PURE__ */ jsxs("div", {
						className: "space-y-1",
						children: [/* @__PURE__ */ jsx("h3", {
							id: `${confirmId}-title`,
							className: "text-[13.5px] font-semibold text-foreground tracking-[-0.01em] leading-snug",
							children: title || i18n.groupLabel
						}), description ? /* @__PURE__ */ jsx("p", {
							id: `${confirmId}-desc`,
							className: "text-xs text-muted-foreground leading-relaxed",
							children: description
						}) : null]
					}),
					type === "action" && paramsEntries.length > 0 ? /* @__PURE__ */ jsxs("details", {
						open: paramsOpen,
						onToggle: () => blockingCtx?.notifyConfirmResize(),
						className: "vibe-chat-confirm-details rounded-xl border border-border/70 bg-card/70 dark:bg-background/40 overflow-hidden",
						children: [/* @__PURE__ */ jsxs("summary", {
							className: "flex items-center justify-between gap-2 px-3 py-2 text-xs font-medium text-foreground/90 cursor-pointer select-none hover:bg-muted/45 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset",
							children: [/* @__PURE__ */ jsxs("span", {
								className: "flex items-center gap-2 min-w-0",
								children: [/* @__PURE__ */ jsx("span", { children: i18n.paramsToggle }), /* @__PURE__ */ jsx("span", {
									className: "inline-flex items-center justify-center min-w-5 h-4.5 px-1.5 rounded-full bg-muted text-[10.5px] font-mono tabular-nums text-muted-foreground",
									children: paramsEntries.length
								})]
							}), /* @__PURE__ */ jsx("svg", {
								"aria-hidden": "true",
								className: "vibe-chat-confirm-chevron size-3.5 text-muted-foreground shrink-0 transition-transform duration-150",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: 2,
								strokeLinecap: "round",
								strokeLinejoin: "round",
								children: /* @__PURE__ */ jsx("path", { d: "m6 9 6 6 6-6" })
							})]
						}), /* @__PURE__ */ jsxs("div", {
							className: "border-t border-border/60 bg-background/60 dark:bg-card/40 p-3 space-y-2.5",
							children: [
								/* @__PURE__ */ jsxs("div", {
									className: "flex flex-wrap items-center justify-between gap-2",
									children: [/* @__PURE__ */ jsxs("div", {
										className: "inline-flex items-center rounded-lg border border-border/70 bg-muted/50 p-0.5 text-[11px]",
										children: [/* @__PURE__ */ jsx("button", {
											type: "button",
											onClick: () => setParamsView("table"),
											"aria-pressed": paramsView === "table",
											className: cn("px-2 py-0.5 rounded-md font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", paramsView === "table" ? "bg-background text-foreground shadow-2xs" : "text-muted-foreground hover:text-foreground"),
											children: i18n.viewTable
										}), /* @__PURE__ */ jsx("button", {
											type: "button",
											onClick: () => {
												setEditedJson(JSON.stringify(editedParams, null, 2));
												setParamsView("json");
											},
											"aria-pressed": paramsView === "json",
											className: cn("px-2 py-0.5 rounded-md font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", paramsView === "json" ? "bg-background text-foreground shadow-2xs" : "text-muted-foreground hover:text-foreground"),
											children: i18n.viewJson
										})]
									}), editableParams ? /* @__PURE__ */ jsx(Button, {
										type: "button",
										variant: "ghost",
										size: "xs",
										disabled: isLocked,
										onClick: () => {
											if (isEditingParams && (paramsView === "json" || hasNestedParams)) try {
												const parsed = JSON.parse(editedJson || "{}");
												setEditedParams(parsed);
												setParamsError("");
											} catch {
												setParamsError(i18n.invalidJson);
												return;
											}
											setIsEditingParams((v) => !v);
											blockingCtx?.notifyConfirmResize();
										},
										children: isEditingParams ? i18n.doneEditing : i18n.editParams
									}) : null]
								}),
								paramsView === "table" && !(isEditingParams && hasNestedParams) ? /* @__PURE__ */ jsx("div", {
									className: "overflow-x-auto",
									children: isEditingParams && editableParams ? /* @__PURE__ */ jsx("div", {
										className: "space-y-2",
										children: paramsEntries.map(([k, v]) => {
											const inputId = `${confirmId}-param-${k}`;
											if (typeof v === "boolean") return /* @__PURE__ */ jsxs("div", {
												className: "grid grid-cols-1 sm:grid-cols-[minmax(7rem,36%)_1fr] items-center gap-1.5 text-xs",
												children: [/* @__PURE__ */ jsx("label", {
													htmlFor: inputId,
													className: "font-mono text-[11px] font-medium text-muted-foreground truncate",
													children: k
												}), /* @__PURE__ */ jsx("input", {
													id: inputId,
													type: "checkbox",
													checked: Boolean(v),
													disabled: isLocked,
													onChange: (e) => {
														const next = {
															...editedParams,
															[k]: e.target.checked
														};
														setEditedParams(next);
														setEditedJson(JSON.stringify(next, null, 2));
														setEdited(true);
													},
													className: "size-4 rounded border-input accent-primary cursor-pointer focus-visible:ring-2 focus-visible:ring-ring"
												})]
											}, k);
											return /* @__PURE__ */ jsxs("div", {
												className: "grid grid-cols-1 sm:grid-cols-[minmax(7rem,36%)_1fr] items-center gap-1.5 text-xs",
												children: [/* @__PURE__ */ jsx("label", {
													htmlFor: inputId,
													className: "font-mono text-[11px] font-medium text-muted-foreground truncate",
													children: k
												}), /* @__PURE__ */ jsx("input", {
													id: inputId,
													type: typeof v === "number" ? "number" : "text",
													value: String(v ?? ""),
													disabled: isLocked,
													onChange: (e) => {
														const raw = e.target.value;
														const val = typeof v === "number" && raw !== "" && !Number.isNaN(Number(raw)) ? Number(raw) : raw;
														const next = {
															...editedParams,
															[k]: val
														};
														setEditedParams(next);
														setEditedJson(JSON.stringify(next, null, 2));
														setEdited(true);
													},
													className: "w-full h-8 px-2.5 rounded-lg border border-input bg-background font-mono text-xs text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
												})]
											}, k);
										})
									}) : /* @__PURE__ */ jsx("table", {
										className: "w-full text-left border-collapse text-xs",
										children: /* @__PURE__ */ jsx("tbody", {
											className: "divide-y divide-border/50",
											children: paramsEntries.map(([k, v]) => /* @__PURE__ */ jsxs("tr", { children: [/* @__PURE__ */ jsx("th", {
												scope: "row",
												className: "py-1.5 pr-3 font-mono text-[11px] font-medium text-muted-foreground align-top whitespace-nowrap",
												children: k
											}), /* @__PURE__ */ jsx("td", {
												className: "py-1.5 font-mono text-[11px] text-foreground break-all",
												children: typeof v === "object" ? JSON.stringify(v) : String(v ?? "null")
											})] }, k))
										})
									})
								}) : /* @__PURE__ */ jsx("div", {
									className: "space-y-1.5",
									children: isEditingParams && editableParams ? /* @__PURE__ */ jsx("textarea", {
										"aria-label": i18n.viewJson,
										rows: 5,
										value: editedJson,
										disabled: isLocked,
										onChange: (e) => {
											const raw = e.target.value;
											setEditedJson(raw);
											setEdited(true);
											try {
												setEditedParams(JSON.parse(raw || "{}"));
												setParamsError("");
											} catch {
												setParamsError(i18n.invalidJson);
											}
										},
										className: "w-full p-2.5 rounded-lg border border-input bg-background font-mono text-xs text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
									}) : /* @__PURE__ */ jsx("pre", {
										className: "p-2.5 rounded-lg bg-muted/45 border border-border/60 font-mono text-[11px] text-foreground overflow-x-auto leading-relaxed",
										children: /* @__PURE__ */ jsx("code", { children: JSON.stringify(edited ? editedParams : baseParams, null, 2) })
									})
								}),
								paramsError ? /* @__PURE__ */ jsx("p", {
									role: "alert",
									className: "text-[11px] font-medium text-destructive",
									children: paramsError
								}) : null
							]
						})]
					}) : null,
					type === "code" && code ? /* @__PURE__ */ jsx("div", {
						className: "min-w-0",
						children: /* @__PURE__ */ jsx(Highlight, {
							code,
							language,
							filename,
							lineNumbers,
							maxHeight: codeMaxHeight,
							copyable,
							className: "rounded-xl"
						})
					}) : null,
					type === "question" ? /* @__PURE__ */ jsxs("fieldset", {
						className: "space-y-2 border-0 p-0 m-0 min-w-0",
						children: [
							/* @__PURE__ */ jsx("legend", {
								className: "sr-only",
								children: typeof title === "string" ? title : i18n.groupLabel
							}),
							optionsLayout === "chips" ? /* @__PURE__ */ jsxs("div", {
								role: multiple ? "group" : "radiogroup",
								className: "flex flex-wrap items-center gap-1.5",
								children: [normalizedOptions.map((opt) => {
									const selectedState = multiple ? selectedMulti.includes(opt.value) : selectedSingle === opt.value;
									return /* @__PURE__ */ jsxs("button", {
										type: "button",
										role: multiple ? "checkbox" : "radio",
										"aria-checked": selectedState,
										disabled: isLocked || opt.disabled,
										onClick: () => {
											if (multiple) setSelectedMulti((prev) => prev.includes(opt.value) ? prev.filter((x) => x !== opt.value) : [...prev, opt.value]);
											else {
												setSelectedSingle(opt.value);
												setOtherSelected(false);
											}
										},
										className: cn("inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-50 disabled:cursor-not-allowed", selectedState ? "bg-primary text-primary-foreground border-primary shadow-2xs" : "bg-card text-foreground border-border/80 hover:bg-muted/60"),
										children: [
											multiple ? /* @__PURE__ */ jsx("span", {
												className: cn("size-3.5 rounded-lg border flex items-center justify-center shrink-0 transition-colors", selectedState ? "border-primary-foreground/60 bg-primary-foreground text-primary" : "border-muted-foreground/45 bg-transparent"),
												"aria-hidden": "true",
												children: /* @__PURE__ */ jsx("svg", {
													className: cn("size-2.5", selectedState ? "opacity-100" : "opacity-0"),
													viewBox: "0 0 24 24",
													fill: "none",
													stroke: "currentColor",
													strokeWidth: 3,
													strokeLinecap: "round",
													strokeLinejoin: "round",
													children: /* @__PURE__ */ jsx("polyline", { points: "20 6 9 17 4 12" })
												})
											}) : /* @__PURE__ */ jsx("span", {
												className: cn("size-3.5 rounded-full border flex items-center justify-center shrink-0 transition-colors", selectedState ? "border-primary-foreground/80" : "border-muted-foreground/45"),
												"aria-hidden": "true",
												children: /* @__PURE__ */ jsx("span", { className: cn("size-1.5 rounded-full transition-transform duration-150", selectedState ? "bg-primary-foreground scale-100" : "scale-0") })
											}),
											/* @__PURE__ */ jsx("span", { children: opt.label }),
											opt.badge ? /* @__PURE__ */ jsx("span", {
												className: "text-[10px] opacity-80 tabular-nums",
												children: opt.badge
											}) : null
										]
									}, opt.value);
								}), allowOther ? /* @__PURE__ */ jsxs("button", {
									type: "button",
									role: multiple ? "checkbox" : "radio",
									"aria-checked": otherSelected,
									disabled: isLocked,
									onClick: () => {
										setOtherSelected((prev) => {
											const next = !prev;
											if (!multiple && next) setSelectedSingle("");
											return next;
										});
									},
									className: cn("inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-50 disabled:cursor-not-allowed", otherSelected ? "bg-primary text-primary-foreground border-primary shadow-2xs" : "bg-card text-foreground border-border/80 hover:bg-muted/60"),
									children: [multiple ? /* @__PURE__ */ jsx("span", {
										className: cn("size-3.5 rounded-lg border flex items-center justify-center shrink-0 transition-colors", otherSelected ? "border-primary-foreground/60 bg-primary-foreground text-primary" : "border-muted-foreground/45 bg-transparent"),
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("svg", {
											className: cn("size-2.5", otherSelected ? "opacity-100" : "opacity-0"),
											viewBox: "0 0 24 24",
											fill: "none",
											stroke: "currentColor",
											strokeWidth: 3,
											strokeLinecap: "round",
											strokeLinejoin: "round",
											children: /* @__PURE__ */ jsx("polyline", { points: "20 6 9 17 4 12" })
										})
									}) : /* @__PURE__ */ jsx("span", {
										className: cn("size-3.5 rounded-full border flex items-center justify-center shrink-0 transition-colors", otherSelected ? "border-primary-foreground/80" : "border-muted-foreground/45"),
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("span", { className: cn("size-1.5 rounded-full transition-transform duration-150", otherSelected ? "bg-primary-foreground scale-100" : "scale-0") })
									}), /* @__PURE__ */ jsx("span", { children: otherLabel || i18n.otherLabel })]
								}) : null]
							}) : /* @__PURE__ */ jsxs("div", {
								className: "space-y-1.5",
								children: [normalizedOptions.map((opt, idx) => {
									const optId = `${confirmId}-opt-${idx}`;
									const checked = multiple ? selectedMulti.includes(opt.value) : selectedSingle === opt.value;
									return /* @__PURE__ */ jsxs("label", {
										htmlFor: optId,
										className: cn("flex items-start gap-2.5 rounded-xl border px-3 py-2.5 transition-colors cursor-pointer select-none", checked ? "border-primary/70 bg-primary/8 ring-1 ring-primary/15" : "border-border/75 bg-card/70 dark:bg-background/40 hover:bg-muted/45"),
										children: [/* @__PURE__ */ jsxs("span", {
											className: "relative mt-0.5 inline-flex size-4 shrink-0 items-center justify-center",
											children: [/* @__PURE__ */ jsx("input", {
												id: optId,
												type: multiple ? "checkbox" : "radio",
												name: `${confirmId}-choice`,
												value: opt.value,
												checked,
												disabled: isLocked || opt.disabled,
												onChange: (e) => {
													if (multiple) setSelectedMulti((prev) => e.target.checked ? [...prev, opt.value] : prev.filter((x) => x !== opt.value));
													else {
														setSelectedSingle(opt.value);
														setOtherSelected(false);
													}
												},
												className: "peer sr-only"
											}), multiple ? /* @__PURE__ */ jsx("span", {
												className: "size-4 rounded-xl border border-border bg-background flex items-center justify-center transition-colors peer-checked:bg-primary peer-checked:border-primary peer-checked:text-primary-foreground peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50",
												"aria-hidden": "true",
												children: /* @__PURE__ */ jsx("svg", {
													className: cn("size-2.5 transition-opacity", checked ? "opacity-100" : "opacity-0"),
													viewBox: "0 0 24 24",
													fill: "none",
													stroke: "currentColor",
													strokeWidth: 3,
													strokeLinecap: "round",
													strokeLinejoin: "round",
													children: /* @__PURE__ */ jsx("polyline", { points: "20 6 9 17 4 12" })
												})
											}) : /* @__PURE__ */ jsx("span", {
												className: "size-4 rounded-full border border-border bg-background flex items-center justify-center transition-colors peer-checked:border-primary peer-checked:bg-primary/10 peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50",
												"aria-hidden": "true",
												children: /* @__PURE__ */ jsx("span", { className: cn("size-2 rounded-full bg-primary transition-transform duration-150", checked ? "scale-100" : "scale-0") })
											})]
										}), /* @__PURE__ */ jsxs("span", {
											className: "flex-1 min-w-0",
											children: [/* @__PURE__ */ jsxs("span", {
												className: "flex items-center justify-between gap-2",
												children: [/* @__PURE__ */ jsx("span", {
													className: "text-xs font-medium text-foreground",
													children: opt.label
												}), opt.badge ? /* @__PURE__ */ jsx(Badge, {
													variant: "secondary",
													size: "xs",
													children: opt.badge
												}) : null]
											}), opt.description ? /* @__PURE__ */ jsx("span", {
												className: "mt-0.5 block text-[11px] text-muted-foreground leading-snug",
												children: opt.description
											}) : null]
										})]
									}, opt.value);
								}), allowOther ? /* @__PURE__ */ jsxs("label", {
									htmlFor: `${confirmId}-opt-other`,
									className: cn("flex items-start gap-2.5 rounded-xl border px-3 py-2.5 transition-colors cursor-pointer select-none", otherSelected ? "border-primary/70 bg-primary/8 ring-1 ring-primary/15" : "border-border/75 bg-card/70 dark:bg-background/40 hover:bg-muted/45"),
									children: [/* @__PURE__ */ jsxs("span", {
										className: "relative mt-0.5 inline-flex size-4 shrink-0 items-center justify-center",
										children: [/* @__PURE__ */ jsx("input", {
											id: `${confirmId}-opt-other`,
											type: multiple ? "checkbox" : "radio",
											name: `${confirmId}-choice`,
											value: "__other__",
											checked: otherSelected,
											disabled: isLocked,
											onChange: (e) => {
												setOtherSelected(e.target.checked);
												if (!multiple && e.target.checked) setSelectedSingle("");
											},
											className: "peer sr-only"
										}), multiple ? /* @__PURE__ */ jsx("span", {
											className: "size-4 rounded-xl border border-border bg-background flex items-center justify-center transition-colors peer-checked:bg-primary peer-checked:border-primary peer-checked:text-primary-foreground peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50",
											"aria-hidden": "true",
											children: /* @__PURE__ */ jsx("svg", {
												className: cn("size-2.5 transition-opacity", otherSelected ? "opacity-100" : "opacity-0"),
												viewBox: "0 0 24 24",
												fill: "none",
												stroke: "currentColor",
												strokeWidth: 3,
												strokeLinecap: "round",
												strokeLinejoin: "round",
												children: /* @__PURE__ */ jsx("polyline", { points: "20 6 9 17 4 12" })
											})
										}) : /* @__PURE__ */ jsx("span", {
											className: "size-4 rounded-full border border-border bg-background flex items-center justify-center transition-colors peer-checked:border-primary peer-checked:bg-primary/10 peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50",
											"aria-hidden": "true",
											children: /* @__PURE__ */ jsx("span", { className: cn("size-2 rounded-full bg-primary transition-transform duration-150", otherSelected ? "scale-100" : "scale-0") })
										})]
									}), /* @__PURE__ */ jsx("span", {
										className: "flex-1 min-w-0 text-xs font-medium text-foreground",
										children: otherLabel || i18n.otherLabel
									})]
								}) : null]
							}),
							allowOther && otherSelected ? /* @__PURE__ */ jsxs("div", {
								className: "pt-1",
								children: [/* @__PURE__ */ jsx("label", {
									htmlFor: `${confirmId}-other-input`,
									className: "sr-only",
									children: otherLabel || i18n.otherLabel
								}), /* @__PURE__ */ jsx("input", {
									id: `${confirmId}-other-input`,
									type: "text",
									value: otherText,
									disabled: isLocked,
									onChange: (e) => setOtherText(e.target.value),
									placeholder: otherPlaceholder || i18n.otherPlaceholder,
									className: "w-full h-8.5 px-3 rounded-lg border border-input bg-background text-xs text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
								})]
							}) : null
						]
					}) : null,
					type === "summary" && (normalizedSummary.length > 0 || total || note) ? /* @__PURE__ */ jsxs("div", {
						className: "space-y-2",
						children: [/* @__PURE__ */ jsxs("div", {
							className: "rounded-xl border border-border/70 bg-card/70 dark:bg-background/40 overflow-hidden",
							children: [normalizedSummary.length > 0 ? /* @__PURE__ */ jsx("dl", {
								className: "divide-y divide-border/50 px-3.5 py-2.5 text-xs",
								children: normalizedSummary.map((row, idx) => /* @__PURE__ */ jsxs("div", {
									className: "py-1.5 first:pt-0 last:pb-0 flex items-start justify-between gap-3",
									children: [/* @__PURE__ */ jsxs("dt", {
										className: "min-w-0",
										children: [/* @__PURE__ */ jsx("span", {
											className: "block font-medium text-foreground",
											children: row.label
										}), row.meta ? /* @__PURE__ */ jsx("span", {
											className: "block text-[11px] text-muted-foreground",
											children: row.meta
										}) : null]
									}), /* @__PURE__ */ jsx("dd", {
										className: cn("shrink-0 font-mono tabular-nums", row.emphasis ? "font-semibold text-foreground" : "text-foreground/90"),
										children: row.value
									})]
								}, `${row.label}-${idx}`))
							}) : null, total ? /* @__PURE__ */ jsxs("div", {
								className: "px-3.5 py-2.5 border-t border-border/60 bg-muted/30 flex items-center justify-between gap-3 text-xs font-semibold text-foreground",
								children: [/* @__PURE__ */ jsx("span", { children: typeof total === "string" ? "Total" : total.label || "Total" }), /* @__PURE__ */ jsx("span", {
									className: "font-mono tabular-nums",
									children: totalText
								})]
							}) : null]
						}), note ? /* @__PURE__ */ jsx("p", {
							className: "px-0.5 text-[11px] text-muted-foreground leading-relaxed",
							children: note
						}) : null]
					}) : null,
					bodySlot || children ? /* @__PURE__ */ jsx("div", {
						className: "vibe-chat-confirm-custom-body text-xs text-foreground",
						children: bodySlot ?? children
					}) : null,
					status === "error" && errorMsg ? /* @__PURE__ */ jsx("div", {
						role: "alert",
						className: "flex items-start gap-2 rounded-xl border border-destructive/25 bg-destructive/8 px-3 py-2 text-xs text-destructive",
						children: /* @__PURE__ */ jsx("span", { children: errorMsg })
					}) : null
				]
			}),
			/* @__PURE__ */ jsx("div", {
				className: "vibe-chat-confirm-actions px-4 py-2.5 border-t border-border/60 bg-muted/20 flex flex-wrap items-center justify-between gap-2.5",
				children: actionsSlot ?? /* @__PURE__ */ jsxs(Fragment, { children: [allowSessionRemember && type !== "question" ? /* @__PURE__ */ jsxs("label", {
					htmlFor: `${confirmId}-remember`,
					className: "inline-flex items-center gap-2 text-xs text-muted-foreground hover:text-foreground transition-colors cursor-pointer select-none",
					children: [/* @__PURE__ */ jsxs("span", {
						className: "relative inline-flex items-center justify-center shrink-0",
						children: [/* @__PURE__ */ jsx("input", {
							id: `${confirmId}-remember`,
							type: "checkbox",
							checked: remember,
							disabled: isLocked,
							onChange: (e) => setRemember(e.target.checked),
							className: "peer sr-only"
						}), /* @__PURE__ */ jsx("span", {
							className: "size-4 rounded-xl border border-border bg-background flex items-center justify-center transition-colors peer-checked:bg-primary peer-checked:border-primary peer-checked:text-primary-foreground peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("svg", {
								className: cn("size-2.5 transition-opacity", remember ? "opacity-100" : "opacity-0"),
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: 3,
								strokeLinecap: "round",
								strokeLinejoin: "round",
								children: /* @__PURE__ */ jsx("polyline", { points: "20 6 9 17 4 12" })
							})
						})]
					}), /* @__PURE__ */ jsx("span", { children: sessionRememberLabel || i18n.sessionRemember })]
				}) : null, /* @__PURE__ */ jsxs("div", {
					className: "flex items-center gap-2 ml-auto",
					children: [type === "question" && allowSkip ? /* @__PURE__ */ jsx(Button, {
						type: "button",
						variant: "secondary",
						size: "sm",
						loading: isSubmitting && activeDecision === "skipped",
						disabled: isLocked,
						onClick: () => void submitDecision("skipped"),
						children: i18n.actions.skip
					}) : showReject ? /* @__PURE__ */ jsx(Button, {
						type: "button",
						variant: "secondary",
						size: "sm",
						loading: isSubmitting && activeDecision === "rejected",
						disabled: isLocked,
						onClick: () => void submitDecision("rejected"),
						children: resolvedRejectLabel
					}) : null, /* @__PURE__ */ jsx(Button, {
						type: "button",
						variant: risk === "destructive" ? "destructive" : "primary",
						size: "sm",
						loading: isSubmitting && activeDecision === primaryDecision,
						disabled: isLocked || type === "question" && !canSubmitQuestion,
						onClick: () => void submitDecision(primaryDecision),
						children: status === "error" ? i18n.actions.retry : resolvedApproveLabel
					})]
				})] })
			})
		] })]
	});
	if (embedded) return card;
	return /* @__PURE__ */ jsx("div", {
		className: cn("vibe-chat-confirm-row vibe-chat-row vibe-chat-row-start flex items-start w-full", grouped && "-mt-1"),
		children: /* @__PURE__ */ jsx("div", {
			className: "vibe-chat-col flex flex-col gap-1 min-w-0 w-full sm:max-w-[88%]",
			children: card
		})
	});
});
ChatConfirm.displayName = "ChatConfirm";
//#endregion
export { ChatConfirm };
