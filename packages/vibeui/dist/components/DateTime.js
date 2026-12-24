'use client';
import { cn } from "../lib/cn.js";
import { FieldLabel, FieldMessage, buildDescribedBy } from "./Field.js";
import { useFieldError } from "./Form.js";
import { INPUT_SIZE_CONFIG, getFieldAnimationClass, getInputVariantClasses } from "./Input.js";
import { useFloatingPosition } from "../hooks/useFloatingPosition.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/DateTime.tsx
var DATE_TIME_I18N = {
	en: {
		monthsFull: [
			"January",
			"February",
			"March",
			"April",
			"May",
			"June",
			"July",
			"August",
			"September",
			"October",
			"November",
			"December"
		],
		monthsShort: [
			"Jan",
			"Feb",
			"Mar",
			"Apr",
			"May",
			"Jun",
			"Jul",
			"Aug",
			"Sep",
			"Oct",
			"Nov",
			"Dec"
		],
		daysShort: [
			"Sun",
			"Mon",
			"Tue",
			"Wed",
			"Thu",
			"Fri",
			"Sat"
		],
		presets: {
			today: "Today",
			yesterday: "Yesterday",
			tomorrow: "Tomorrow",
			last7Days: "Last 7 Days",
			next7Days: "Next 7 Days",
			plus7Days: "+7 Days",
			thisMonth: "This Month",
			lastMonth: "Last Month"
		},
		time: "Time",
		startTime: "Start time",
		endTime: "End time",
		hours: "Hours",
		minutes: "Minutes",
		seconds: "Seconds",
		now: "Now",
		clear: "Clear",
		clearDate: "Clear date",
		apply: "Apply",
		daysUnit: "days",
		selectDate: "Select date",
		selectTime: "Select time",
		toggleCalendar: "Toggle calendar",
		selectMonth: "Select month",
		selectYear: "Select year",
		previous: "Previous",
		next: "Next",
		selectMonthHint: "(Select Month)",
		selectYearHint: "(Select Year)",
		datesSelected: (n) => `${n} dates selected`
	},
	id: {
		monthsFull: [
			"Januari",
			"Februari",
			"Maret",
			"April",
			"Mei",
			"Juni",
			"Juli",
			"Agustus",
			"September",
			"Oktober",
			"November",
			"Desember"
		],
		monthsShort: [
			"Jan",
			"Feb",
			"Mar",
			"Apr",
			"Mei",
			"Jun",
			"Jul",
			"Agu",
			"Sep",
			"Okt",
			"Nov",
			"Des"
		],
		daysShort: [
			"Min",
			"Sen",
			"Sel",
			"Rab",
			"Kam",
			"Jum",
			"Sab"
		],
		presets: {
			today: "Hari Ini",
			yesterday: "Kemarin",
			tomorrow: "Besok",
			last7Days: "7 Hari Terakhir",
			next7Days: "7 Hari Mendatang",
			plus7Days: "+7 Hari",
			thisMonth: "Bulan Ini",
			lastMonth: "Bulan Lalu"
		},
		time: "Waktu",
		startTime: "Waktu Mulai",
		endTime: "Waktu Selesai",
		hours: "Jam",
		minutes: "Menit",
		seconds: "Detik",
		now: "Sekarang",
		clear: "Bersihkan",
		clearDate: "Bersihkan tanggal",
		apply: "Terapkan",
		daysUnit: "hari",
		selectDate: "Pilih Tanggal",
		selectTime: "Pilih Jam",
		toggleCalendar: "Buka tutup kalender",
		selectMonth: "Pilih Bulan",
		selectYear: "Pilih Tahun",
		previous: "Sebelumnya",
		next: "Berikutnya",
		selectMonthHint: "(Pilih Bulan)",
		selectYearHint: "(Pilih Tahun)",
		datesSelected: (n) => `${n} tanggal dipilih`
	}
};
function applyDatePattern(pattern, parts, monthsShort, monthsFull) {
	const mIdx = Math.max(0, Math.min(11, Number(parts.month) - 1));
	return pattern.replace(/YYYY/g, parts.year).replace(/MMMM/g, monthsFull[mIdx] ?? parts.month).replace(/MMM/g, monthsShort[mIdx] ?? parts.month).replace(/MM/g, parts.month).replace(/DD/g, parts.day).replace(/HH/g, parts.hour ?? "00").replace(/mm/g, parts.minute ?? "00").replace(/ss/g, parts.second ?? "00").replace(/Y/g, parts.year).replace(/m/g, parts.month).replace(/d/g, parts.day).replace(/H/g, parts.hour ?? "00").replace(/i/g, parts.minute ?? "00").replace(/s/g, parts.second ?? "00");
}
var TRIGGER_SIZE_CLASSES = {
	xs: {
		base: "h-7 text-xs rounded-md pl-7",
		padClear: "pr-12",
		padPlain: "pr-7",
		leading: "size-3.5 left-2"
	},
	sm: {
		base: "h-8 text-xs rounded-md pl-8",
		padClear: "pr-13",
		padPlain: "pr-8",
		leading: "size-3.5 left-2.5"
	},
	md: {
		base: "h-9 text-sm rounded-lg pl-9",
		padClear: "pr-13",
		padPlain: "pr-9",
		leading: "size-4 left-3"
	},
	lg: {
		base: "h-10 text-sm rounded-lg pl-10",
		padClear: "pr-14",
		padPlain: "pr-10",
		leading: "size-4.5 left-3"
	},
	xl: {
		base: "h-11 text-base rounded-xl pl-11",
		padClear: "pr-15",
		padPlain: "pr-11",
		leading: "size-5 left-3.5"
	}
};
function toIsoDate(d) {
	return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`;
}
function parseIsoDate(iso) {
	if (!iso) return null;
	const trimmed = iso.trim();
	if (trimmed === "today" || trimmed === "now") {
		const n = /* @__PURE__ */ new Date();
		return new Date(n.getFullYear(), n.getMonth(), n.getDate());
	}
	const ymMatch = /^(\d{4})-(\d{1,2})$/.exec(trimmed);
	if (ymMatch) return new Date(Number(ymMatch[1]), Number(ymMatch[2]) - 1, 1);
	const match = /^(\d{4})-(\d{1,2})-(\d{1,2})/.exec(trimmed);
	if (!match) return null;
	return new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
}
function resolveDateBoundIso(bound) {
	if (!bound) return void 0;
	const trimmed = bound.trim();
	if (trimmed === "today" || trimmed === "now") return toIsoDate(/* @__PURE__ */ new Date());
	return trimmed.slice(0, 10);
}
function format12HourTime(hhmm) {
	const [hStr = "09", mStr = "00", sStr] = hhmm.split(":");
	const h = Number.parseInt(hStr, 10) || 0;
	const suffix = h >= 12 ? "PM" : "AM";
	const hour12 = h % 12 === 0 ? 12 : h % 12;
	const secPart = sStr !== void 0 ? `:${sStr}` : "";
	return `${String(hour12).padStart(2, "0")}:${mStr}${secPart} ${suffix}`;
}
function parseTimeParts(raw) {
	const [hStr = "09", mStr = "00", sStr = "00"] = (raw || "").split(":");
	return {
		hour24: Math.min(23, Math.max(0, Number.parseInt(hStr, 10) || 0)),
		minute: Math.min(59, Math.max(0, Number.parseInt(mStr, 10) || 0)),
		second: Math.min(59, Math.max(0, Number.parseInt(sStr, 10) || 0))
	};
}
function toTimeSeconds(raw) {
	const match = /^(\d{1,2}):(\d{2})(?::(\d{2}))?$/.exec((raw || "").trim());
	if (!match) return null;
	const h = Number.parseInt(match[1], 10);
	const m = Number.parseInt(match[2], 10);
	const s = match[3] ? Number.parseInt(match[3], 10) : 0;
	if (h < 0 || h > 23 || m < 0 || m > 59 || s < 0 || s > 59) return null;
	return h * 3600 + m * 60 + s;
}
function buildClampedTime(hour24, minute, second, showSeconds, minTime, maxTime) {
	let total = Math.min(23, Math.max(0, hour24)) * 3600 + Math.min(59, Math.max(0, minute)) * 60 + Math.min(59, Math.max(0, second));
	const minSec = minTime ? toTimeSeconds(minTime) : null;
	const maxSec = maxTime ? toTimeSeconds(maxTime) : null;
	if (minSec !== null && total < minSec) total = minSec;
	if (maxSec !== null && total > maxSec) total = maxSec;
	const h = String(Math.floor(total / 3600)).padStart(2, "0");
	const m = String(Math.floor(total % 3600 / 60)).padStart(2, "0");
	const s = String(total % 60).padStart(2, "0");
	return showSeconds ? `${h}:${m}:${s}` : `${h}:${m}`;
}
function DateTimeTimeBox({ label, value, disabled, compact, time24, showSeconds, minuteStep, secondStep, minTime, maxTime, hoursLabel, minutesLabel, secondsLabel, nowLabel, onChange }) {
	const parts = parseTimeParts(value);
	const period = parts.hour24 >= 12 ? "PM" : "AM";
	const displayHour = time24 ? parts.hour24 : parts.hour24 % 12 === 0 ? 12 : parts.hour24 % 12;
	const [hourDraft, setHourDraft] = React$1.useState(String(displayHour).padStart(2, "0"));
	const [minuteDraft, setMinuteDraft] = React$1.useState(String(parts.minute).padStart(2, "0"));
	const [secondDraft, setSecondDraft] = React$1.useState(String(parts.second).padStart(2, "0"));
	const hourRef = React$1.useRef(null);
	const minuteRef = React$1.useRef(null);
	const secondRef = React$1.useRef(null);
	React$1.useEffect(() => {
		setHourDraft(String(displayHour).padStart(2, "0"));
		setMinuteDraft(String(parts.minute).padStart(2, "0"));
		setSecondDraft(String(parts.second).padStart(2, "0"));
	}, [
		displayHour,
		parts.minute,
		parts.second
	]);
	const commitParts = (nextHour24, nextMinute, nextSecond) => {
		if (disabled) return;
		onChange(buildClampedTime(nextHour24, nextMinute, nextSecond, showSeconds, minTime, maxTime));
	};
	const toHour24 = (rawHour, targetPeriod) => {
		if (time24) return Math.min(23, Math.max(0, rawHour));
		const clamped = Math.min(12, Math.max(1, rawHour));
		if (targetPeriod === "AM") return clamped === 12 ? 0 : clamped;
		return clamped === 12 ? 12 : clamped + 12;
	};
	const inputClassName = cn("text-center font-mono font-bold rounded-lg border border-input bg-background text-foreground tabular-nums focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 disabled:opacity-50", compact ? "w-9 h-7.5 text-xs" : "w-10 h-8 text-sm");
	const stepField = (field, delta) => {
		if (disabled) return;
		if (field === "hour") commitParts((parts.hour24 + delta + 24) % 24, parts.minute, parts.second);
		else if (field === "minute") {
			const stepVal = Math.max(1, minuteStep);
			commitParts(parts.hour24, (parts.minute + delta * stepVal + 60) % 60, parts.second);
		} else {
			const stepVal = Math.max(1, secondStep);
			commitParts(parts.hour24, parts.minute, (parts.second + delta * stepVal + 60) % 60);
		}
	};
	const handleStepKey = (event, field) => {
		if (event.key === "ArrowRight") {
			if (field === "hour") {
				event.preventDefault();
				minuteRef.current?.focus();
			} else if (field === "minute" && showSeconds) {
				event.preventDefault();
				secondRef.current?.focus();
			}
			return;
		}
		if (event.key === "ArrowLeft") {
			if (field === "minute") {
				event.preventDefault();
				hourRef.current?.focus();
			} else if (field === "second") {
				event.preventDefault();
				minuteRef.current?.focus();
			}
			return;
		}
		if (event.key !== "ArrowUp" && event.key !== "ArrowDown") return;
		event.preventDefault();
		stepField(field, event.key === "ArrowUp" ? 1 : -1);
	};
	return /* @__PURE__ */ jsxs("div", {
		className: cn("rounded-xl bg-card border border-border/70 shadow-2xs", compact ? "p-2.5 space-y-2" : "p-3 space-y-2.5"),
		children: [/* @__PURE__ */ jsxs("div", {
			className: "flex items-center justify-between gap-2",
			children: [/* @__PURE__ */ jsxs("div", {
				className: "flex items-center gap-1.5 text-xs font-medium text-muted-foreground",
				children: [/* @__PURE__ */ jsxs("svg", {
					className: "size-3.5 shrink-0",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "1.75",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: [/* @__PURE__ */ jsx("circle", {
						cx: "12",
						cy: "12",
						r: "9"
					}), /* @__PURE__ */ jsx("path", { d: "M12 7v5l3 2" })]
				}), /* @__PURE__ */ jsx("span", { children: label })]
			}), /* @__PURE__ */ jsx("button", {
				type: "button",
				disabled,
				onClick: () => {
					const now = /* @__PURE__ */ new Date();
					commitParts(now.getHours(), now.getMinutes(), showSeconds ? now.getSeconds() : 0);
				},
				className: "text-[11px] font-medium text-primary hover:underline cursor-pointer disabled:opacity-40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded px-1",
				children: nowLabel
			})]
		}), /* @__PURE__ */ jsxs("div", {
			className: "flex items-center justify-between gap-2",
			children: [/* @__PURE__ */ jsxs("div", {
				className: "flex items-center gap-1",
				children: [
					/* @__PURE__ */ jsx("input", {
						ref: hourRef,
						type: "text",
						role: "spinbutton",
						"aria-valuenow": displayHour,
						"aria-valuemin": time24 ? 0 : 1,
						"aria-valuemax": time24 ? 23 : 12,
						inputMode: "numeric",
						maxLength: 2,
						disabled,
						"aria-label": `${label} ${hoursLabel}`,
						value: hourDraft,
						onKeyDown: (e) => handleStepKey(e, "hour"),
						onWheel: (e) => {
							e.preventDefault();
							stepField("hour", e.deltaY < 0 ? 1 : -1);
						},
						onChange: (e) => {
							const digits = e.currentTarget.value.replace(/\D/g, "").slice(0, 2);
							setHourDraft(digits);
							if (digits.length === 2) {
								commitParts(toHour24(Number.parseInt(digits, 10), period), parts.minute, parts.second);
								minuteRef.current?.focus();
							}
						},
						onBlur: () => {
							const parsed = Number.parseInt(hourDraft || "0", 10);
							const nextH = toHour24(Number.isFinite(parsed) ? parsed : displayHour, period);
							commitParts(nextH, parts.minute, parts.second);
							setHourDraft(String(time24 ? nextH : nextH % 12 === 0 ? 12 : nextH % 12).padStart(2, "0"));
						},
						className: inputClassName
					}),
					/* @__PURE__ */ jsx("span", {
						className: "font-mono font-bold text-muted-foreground select-none",
						children: ":"
					}),
					/* @__PURE__ */ jsx("input", {
						ref: minuteRef,
						type: "text",
						role: "spinbutton",
						"aria-valuenow": parts.minute,
						"aria-valuemin": 0,
						"aria-valuemax": 59,
						inputMode: "numeric",
						maxLength: 2,
						disabled,
						"aria-label": `${label} ${minutesLabel}`,
						value: minuteDraft,
						onKeyDown: (e) => handleStepKey(e, "minute"),
						onWheel: (e) => {
							e.preventDefault();
							stepField("minute", e.deltaY < 0 ? 1 : -1);
						},
						onChange: (e) => {
							const digits = e.currentTarget.value.replace(/\D/g, "").slice(0, 2);
							setMinuteDraft(digits);
							if (digits.length === 2) {
								const parsed = Math.min(59, Math.max(0, Number.parseInt(digits, 10)));
								commitParts(parts.hour24, parsed, parts.second);
								if (showSeconds) secondRef.current?.focus();
							}
						},
						onBlur: () => {
							const parsed = Number.parseInt(minuteDraft || "0", 10);
							const clamped = Math.min(59, Math.max(0, Number.isFinite(parsed) ? parsed : parts.minute));
							commitParts(parts.hour24, clamped, parts.second);
							setMinuteDraft(String(clamped).padStart(2, "0"));
						},
						className: inputClassName
					}),
					showSeconds ? /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx("span", {
						className: "font-mono font-bold text-muted-foreground select-none",
						children: ":"
					}), /* @__PURE__ */ jsx("input", {
						ref: secondRef,
						type: "text",
						role: "spinbutton",
						"aria-valuenow": parts.second,
						"aria-valuemin": 0,
						"aria-valuemax": 59,
						inputMode: "numeric",
						maxLength: 2,
						disabled,
						"aria-label": `${label} ${secondsLabel}`,
						value: secondDraft,
						onKeyDown: (e) => handleStepKey(e, "second"),
						onWheel: (e) => {
							e.preventDefault();
							stepField("second", e.deltaY < 0 ? 1 : -1);
						},
						onChange: (e) => {
							const digits = e.currentTarget.value.replace(/\D/g, "").slice(0, 2);
							setSecondDraft(digits);
							if (digits.length === 2) {
								const parsed = Math.min(59, Math.max(0, Number.parseInt(digits, 10)));
								commitParts(parts.hour24, parts.minute, parsed);
							}
						},
						onBlur: () => {
							const parsed = Number.parseInt(secondDraft || "0", 10);
							const clamped = Math.min(59, Math.max(0, Number.isFinite(parsed) ? parsed : parts.second));
							commitParts(parts.hour24, parts.minute, clamped);
							setSecondDraft(String(clamped).padStart(2, "0"));
						},
						className: inputClassName
					})] }) : null
				]
			}), !time24 ? /* @__PURE__ */ jsx("div", {
				className: "inline-flex items-center rounded-lg border border-border/80 bg-muted/40 p-0.5 shrink-0",
				children: ["AM", "PM"].map((meridiem) => {
					const active = period === meridiem;
					return /* @__PURE__ */ jsx("button", {
						type: "button",
						"aria-pressed": active,
						disabled,
						onClick: () => {
							if (active) return;
							const shifted = meridiem === "AM" ? parts.hour24 >= 12 ? parts.hour24 - 12 : parts.hour24 : parts.hour24 < 12 ? parts.hour24 + 12 : parts.hour24;
							commitParts(shifted, parts.minute, parts.second);
						},
						className: cn("px-2 py-1 text-[11px] font-semibold rounded-md transition-colors cursor-pointer disabled:opacity-40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", active ? "bg-primary text-primary-foreground shadow-2xs" : "text-muted-foreground hover:text-foreground"),
						children: meridiem
					}, meridiem);
				})
			}) : null]
		})]
	});
}
function buildMonthCells(year, month, firstDayOfWeek) {
	const daysInMonth = new Date(year, month + 1, 0).getDate();
	let startingDay = new Date(year, month, 1).getDay();
	if (firstDayOfWeek === 1) startingDay = startingDay === 0 ? 6 : startingDay - 1;
	const cells = [];
	const prevMonthLastDay = new Date(year, month, 0).getDate();
	for (let i = startingDay - 1; i >= 0; i--) {
		const d = new Date(year, month - 1, prevMonthLastDay - i);
		cells.push({
			iso: toIsoDate(d),
			year: d.getFullYear(),
			month: d.getMonth(),
			dayNumber: d.getDate(),
			isCurrentMonth: false
		});
	}
	for (let i = 1; i <= daysInMonth; i++) {
		const d = new Date(year, month, i);
		cells.push({
			iso: toIsoDate(d),
			year: d.getFullYear(),
			month: d.getMonth(),
			dayNumber: i,
			isCurrentMonth: true
		});
	}
	const trailingCount = (cells.length <= 35 ? 35 : 42) - cells.length;
	for (let i = 1; i <= trailingCount; i++) {
		const d = new Date(year, month + 1, i);
		cells.push({
			iso: toIsoDate(d),
			year: d.getFullYear(),
			month: d.getMonth(),
			dayNumber: i,
			isCurrentMonth: false
		});
	}
	return cells;
}
var DateTime = React$1.forwardRef(function DateTime({ id, name, startName, endName, label, description, info, error, errorName, type: rawType = "single", mode, value, defaultValue = "", onValueChange, placeholder, startPlaceholder, endPlaceholder, startLabel, endLabel, startTimeLabel, endTimeLabel, timeLabel, format, displayFormat, locale = "en", min, max, minDate, maxDate, minRange, maxRange, minTime, maxTime, minuteStep = 1, secondStep = 1, showSeconds = false, time24 = true, clearable = true, allowClear, defaultOpen = false, presets = false, dualMonth = false, firstDayOfWeek = 1, disabledDates = [], disabledDaysOfWeek = [], markers = {}, inline = false, placement = "auto", size = "md", variant = "primary", animation, disabled = false, readOnly = false, required = false, wrapperClassName, className }, ref) {
	const type = mode ?? rawType;
	const isRangeMode = type === "range" || type === "datetime-range";
	const effectiveMinIso = resolveDateBoundIso(minDate ?? min);
	const effectiveMaxIso = resolveDateBoundIso(maxDate ?? max);
	const i18n = locale.toLowerCase().startsWith("id") ? DATE_TIME_I18N.id : DATE_TIME_I18N.en;
	const reactId = React$1.useId();
	const inputId = id ?? name ?? `vibe-datetime-${reactId}`;
	const formError = useFieldError(errorName ?? name ?? "");
	const resolvedError = error !== void 0 ? error : formError;
	const hasError = Boolean(resolvedError);
	const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;
	const tsc = TRIGGER_SIZE_CLASSES[size] ?? TRIGGER_SIZE_CLASSES.md;
	const animClass = getFieldAnimationClass(animation, hasError);
	const describedBy = buildDescribedBy(inputId, {
		error: resolvedError,
		description,
		info
	});
	const canClear = allowClear ?? clearable;
	const rootRef = React$1.useRef(null);
	const triggerRef = React$1.useRef(null);
	const setTriggerRefs = React$1.useCallback((node) => {
		triggerRef.current = node;
		if (typeof ref === "function") ref(node);
		else if (ref) ref.current = node;
	}, [ref]);
	const panelRef = React$1.useRef(null);
	const wasOpenRef = React$1.useRef(false);
	const normalizeValue = React$1.useCallback((rawVal) => {
		if (Array.isArray(rawVal)) return rawVal;
		if ((isRangeMode || type === "time-range") && typeof rawVal === "string") {
			if (rawVal.includes(" to ")) return rawVal.split(" to ").map((s) => s.trim());
			if (rawVal.includes(" — ")) return rawVal.split(" — ").map((s) => s.trim());
		}
		return rawVal;
	}, [isRangeMode, type]);
	const [open, setOpen] = React$1.useState(inline || defaultOpen);
	const [uncontrolled, setUncontrolled] = React$1.useState(() => normalizeValue(defaultValue));
	const current = normalizeValue(value !== void 0 ? value : uncontrolled);
	const { flippedUp } = useFloatingPosition({
		open: !inline && open,
		anchorRef: triggerRef,
		floatingRef: panelRef,
		align: "start",
		placement,
		gap: 6
	});
	const firstDate = React$1.useMemo(() => {
		return parseIsoDate(Array.isArray(current) ? current[0] : current) ?? /* @__PURE__ */ new Date();
	}, [current]);
	const [viewMode, setViewMode] = React$1.useState(() => type === "month" ? "months" : "days");
	const [viewYear, setViewYear] = React$1.useState(() => firstDate.getFullYear());
	const [viewMonth, setViewMonth] = React$1.useState(() => firstDate.getMonth());
	const [yearsStart, setYearsStart] = React$1.useState(() => Math.floor(firstDate.getFullYear() / 12) * 12);
	const [hoverIso, setHoverIso] = React$1.useState(null);
	const [activePreset, setActivePreset] = React$1.useState(null);
	const [startTime, setStartTime] = React$1.useState(() => {
		const raw = Array.isArray(current) ? current[0] ?? "" : current;
		const m = /(\d{2}:\d{2}(?::\d{2})?)/.exec(raw);
		return m ? m[1] : showSeconds ? "09:00:00" : "09:00";
	});
	const [endTime, setEndTime] = React$1.useState(() => {
		const raw = Array.isArray(current) ? current[1] ?? "" : "";
		const m = /(\d{2}:\d{2}(?::\d{2})?)/.exec(raw);
		return m ? m[1] : showSeconds ? "17:00:00" : "17:00";
	});
	React$1.useEffect(() => {
		if (!Array.isArray(current)) {
			const m = /(\d{2}:\d{2}(?::\d{2})?)/.exec(current || "");
			if (m) setStartTime(m[1]);
			return;
		}
		if (current[0]) {
			const m0 = /(\d{2}:\d{2}(?::\d{2})?)/.exec(current[0]);
			if (m0) setStartTime(m0[1]);
		}
		if (current[1]) {
			const m1 = /(\d{2}:\d{2}(?::\d{2})?)/.exec(current[1]);
			if (m1) setEndTime(m1[1]);
		}
	}, [current]);
	React$1.useEffect(() => {
		const wasOpen = wasOpenRef.current;
		wasOpenRef.current = open;
		if (!open || wasOpen) return;
		setViewMode(type === "month" ? "months" : "days");
		const anchorDate = firstDate;
		setViewYear(anchorDate.getFullYear());
		setViewMonth(anchorDate.getMonth());
		setYearsStart(Math.floor(anchorDate.getFullYear() / 12) * 12);
	}, [
		firstDate,
		open,
		type
	]);
	React$1.useEffect(() => {
		if (inline || !open) return;
		const handleOutside = (event) => {
			const target = event.target;
			if (!target) return;
			if (rootRef.current?.contains(target) || panelRef.current?.contains(target)) return;
			setOpen(false);
		};
		const handleEscape = (event) => {
			if (event.key === "Escape") {
				event.stopPropagation();
				setOpen(false);
				requestAnimationFrame(() => triggerRef.current?.focus());
			}
		};
		document.addEventListener("mousedown", handleOutside);
		document.addEventListener("keydown", handleEscape);
		return () => {
			document.removeEventListener("mousedown", handleOutside);
			document.removeEventListener("keydown", handleEscape);
		};
	}, [inline, open]);
	const commit = (next) => {
		if (disabled || readOnly) return;
		if (value === void 0) setUncontrolled(next);
		onValueChange?.(next);
	};
	const hasCalendar = type !== "time" && type !== "time-range";
	const hasTime = type === "time" || type === "time-range" || type === "datetime" || type === "datetime-range";
	const weekDayNames = React$1.useMemo(() => {
		const names = [...i18n.daysShort];
		if (firstDayOfWeek === 1) {
			const sunday = names.shift();
			if (sunday) names.push(sunday);
		}
		return names;
	}, [firstDayOfWeek, i18n.daysShort]);
	const primaryCells = React$1.useMemo(() => buildMonthCells(viewYear, viewMonth, firstDayOfWeek), [
		firstDayOfWeek,
		viewMonth,
		viewYear
	]);
	const secondYear = viewMonth === 11 ? viewYear + 1 : viewYear;
	const secondMonth = viewMonth === 11 ? 0 : viewMonth + 1;
	const secondaryCells = React$1.useMemo(() => dualMonth ? buildMonthCells(secondYear, secondMonth, firstDayOfWeek) : [], [
		dualMonth,
		firstDayOfWeek,
		secondMonth,
		secondYear
	]);
	const yearsList = React$1.useMemo(() => Array.from({ length: 12 }, (_, idx) => yearsStart + idx), [yearsStart]);
	const selectedStartIso = isRangeMode && Array.isArray(current) && current[0] ? current[0].slice(0, 10) : null;
	const selectedEndIso = isRangeMode && Array.isArray(current) && current[1] ? current[1].slice(0, 10) : null;
	const isDayDisabled = (iso) => {
		if (disabled || readOnly) return true;
		if (effectiveMinIso && iso < effectiveMinIso) return true;
		if (effectiveMaxIso && iso > effectiveMaxIso) return true;
		if (disabledDates.includes(iso)) return true;
		if (disabledDaysOfWeek.length > 0) {
			const parsed = parseIsoDate(iso);
			if (parsed && disabledDaysOfWeek.includes(parsed.getDay())) return true;
		}
		if (isRangeMode && selectedStartIso && !selectedEndIso && (minRange || maxRange)) {
			const sObj = parseIsoDate(selectedStartIso);
			const cObj = parseIsoDate(iso);
			if (sObj && cObj) {
				const spanDays = Math.round(Math.abs(Date.UTC(cObj.getFullYear(), cObj.getMonth(), cObj.getDate()) - Date.UTC(sObj.getFullYear(), sObj.getMonth(), sObj.getDate())) / 864e5) + 1;
				if (minRange && spanDays < minRange && iso !== selectedStartIso) return true;
				if (maxRange && spanDays > maxRange) return true;
			}
		}
		return false;
	};
	const isMonthDisabled = (mIdx) => {
		const minY = effectiveMinIso ? Number(effectiveMinIso.slice(0, 4)) : null;
		const minM = effectiveMinIso ? Number(effectiveMinIso.slice(5, 7)) - 1 : null;
		const maxY = effectiveMaxIso ? Number(effectiveMaxIso.slice(0, 4)) : null;
		const maxM = effectiveMaxIso ? Number(effectiveMaxIso.slice(5, 7)) - 1 : null;
		if (minY !== null && minM !== null && (viewYear < minY || viewYear === minY && mIdx < minM)) return true;
		if (maxY !== null && maxM !== null && (viewYear > maxY || viewYear === maxY && mIdx > maxM)) return true;
		return false;
	};
	const isYearDisabled = (yr) => {
		if (effectiveMinIso && yr < Number(effectiveMinIso.slice(0, 4))) return true;
		if (effectiveMaxIso && yr > Number(effectiveMaxIso.slice(0, 4))) return true;
		return false;
	};
	const canPrevMonth = React$1.useMemo(() => {
		if (!effectiveMinIso) return true;
		const minY = Number(effectiveMinIso.slice(0, 4));
		const minM = Number(effectiveMinIso.slice(5, 7)) - 1;
		return viewYear > minY || viewYear === minY && viewMonth > minM;
	}, [
		effectiveMinIso,
		viewMonth,
		viewYear
	]);
	const canNextMonth = React$1.useMemo(() => {
		if (!effectiveMaxIso) return true;
		const maxY = Number(effectiveMaxIso.slice(0, 4));
		const maxM = Number(effectiveMaxIso.slice(5, 7)) - 1;
		return viewYear < maxY || viewYear === maxY && viewMonth < maxM;
	}, [
		effectiveMaxIso,
		viewMonth,
		viewYear
	]);
	const effectiveEndIso = selectedEndIso ?? hoverIso;
	const rangeMinIso = selectedStartIso && effectiveEndIso ? selectedStartIso <= effectiveEndIso ? selectedStartIso : effectiveEndIso : null;
	const rangeMaxIso = selectedStartIso && effectiveEndIso ? selectedStartIso <= effectiveEndIso ? effectiveEndIso : selectedStartIso : null;
	const rangeDaysCount = React$1.useMemo(() => {
		if (!isRangeMode || !selectedStartIso || !selectedEndIso) return 0;
		const d0 = parseIsoDate(selectedStartIso);
		const d1 = parseIsoDate(selectedEndIso);
		if (!d0 || !d1) return 0;
		const utc0 = Date.UTC(d0.getFullYear(), d0.getMonth(), d0.getDate());
		const utc1 = Date.UTC(d1.getFullYear(), d1.getMonth(), d1.getDate());
		return Math.round(Math.abs(utc1 - utc0) / 864e5) + 1;
	}, [
		isRangeMode,
		selectedEndIso,
		selectedStartIso
	]);
	const isSelectedDay = (iso) => {
		if (Array.isArray(current)) return current.some((v) => v.slice(0, 10) === iso);
		return typeof current === "string" && current.slice(0, 10) === iso;
	};
	const isInMidRange = (iso) => {
		if (!isRangeMode || !rangeMinIso || !rangeMaxIso) return false;
		return iso > rangeMinIso && iso < rangeMaxIso;
	};
	const handleDayClick = (cell) => {
		if (isDayDisabled(cell.iso)) return;
		setActivePreset(null);
		setViewYear(cell.year);
		setViewMonth(cell.month);
		if (isRangeMode) {
			const arr = Array.isArray(current) ? current : [];
			const fmtStart = (d) => type === "datetime-range" ? `${d} ${startTime}` : d;
			const fmtEnd = (d) => type === "datetime-range" ? `${d} ${endTime}` : d;
			if (arr.length === 0 || arr.length === 2) {
				commit([fmtStart(cell.iso)]);
				setHoverIso(null);
			} else {
				const d0 = arr[0].slice(0, 10);
				const orderedDates = cell.iso < d0 ? [cell.iso, d0] : [d0, cell.iso];
				const startObj = parseIsoDate(orderedDates[0]);
				const endObj = parseIsoDate(orderedDates[1]);
				if (startObj && endObj && (minRange || maxRange)) {
					const spanDays = Math.round(Math.abs(Date.UTC(endObj.getFullYear(), endObj.getMonth(), endObj.getDate()) - Date.UTC(startObj.getFullYear(), startObj.getMonth(), startObj.getDate())) / 864e5) + 1;
					if (minRange && spanDays < minRange || maxRange && spanDays > maxRange) return;
				}
				const ordered = [fmtStart(orderedDates[0]), fmtEnd(orderedDates[1])];
				commit(ordered);
				setHoverIso(null);
				if (!inline && type === "range") setOpen(false);
			}
			return;
		}
		if (type === "multiple") {
			const arr = Array.isArray(current) ? current : current ? [current] : [];
			const next = arr.includes(cell.iso) ? arr.filter((d) => d !== cell.iso) : [...arr, cell.iso].sort();
			commit(next);
			return;
		}
		if (type === "datetime") {
			commit(`${cell.iso} ${startTime}`);
			return;
		}
		commit(cell.iso);
		if (!inline) setOpen(false);
	};
	const displayLabel = React$1.useMemo(() => {
		const formatSingleItem = (raw) => {
			if (!raw) return "";
			if (type === "month") {
				const m = /^(\d{4})-(\d{2})$/.exec(raw.trim());
				if (m) {
					const monthIdx = Math.max(0, Math.min(11, Number(m[2]) - 1));
					if (displayFormat) return applyDatePattern(displayFormat, {
						year: m[1],
						month: m[2],
						day: "01"
					}, i18n.monthsShort, i18n.monthsFull);
					return `${i18n.monthsFull[monthIdx]} ${m[1]}`;
				}
			}
			if (type === "time" || type === "time-range") return time24 ? raw : format12HourTime(raw);
			const dtMatch = /^(\d{4})-(\d{2})-(\d{2})(?:\s+(\d{2}):(\d{2})(?::(\d{2}))?)?/.exec(raw.trim());
			if (dtMatch) {
				if (displayFormat) return applyDatePattern(displayFormat, {
					year: dtMatch[1],
					month: dtMatch[2],
					day: dtMatch[3],
					hour: dtMatch[4],
					minute: dtMatch[5],
					second: dtMatch[6]
				}, i18n.monthsShort, i18n.monthsFull);
				const monthIdx = Math.max(0, Math.min(11, Number(dtMatch[2]) - 1));
				const datePart = `${Number(dtMatch[3])} ${i18n.monthsShort[monthIdx]} ${dtMatch[1]}`;
				if (dtMatch[4] && dtMatch[5]) {
					const hhmm = dtMatch[6] ? `${dtMatch[4]}:${dtMatch[5]}:${dtMatch[6]}` : `${dtMatch[4]}:${dtMatch[5]}`;
					return `${datePart} ${time24 ? hhmm : format12HourTime(hhmm)}`;
				}
				return datePart;
			}
			return raw;
		};
		if (Array.isArray(current)) {
			if (current.length === 0) return "";
			if (isRangeMode || type === "time-range") return current.length === 2 ? `${formatSingleItem(current[0])} — ${formatSingleItem(current[1])}` : `${formatSingleItem(current[0])} — ${endPlaceholder ?? "..."}`;
			if (current.length === 1) return formatSingleItem(current[0]);
			return i18n.datesSelected(current.length);
		}
		return formatSingleItem(current);
	}, [
		current,
		displayFormat,
		endPlaceholder,
		i18n,
		isRangeMode,
		time24,
		type
	]);
	const todayIso = toIsoDate(/* @__PURE__ */ new Date());
	const presetButtons = React$1.useMemo(() => {
		if (!presets || !hasCalendar || type === "month" || type === "multiple") return [];
		const addDays = (days) => toIsoDate(new Date(Date.now() + days * 864e5));
		if (isRangeMode) {
			const now = /* @__PURE__ */ new Date();
			const startOfMonth = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, "0")}-01`;
			const lastMonthStart = new Date(now.getFullYear(), now.getMonth() - 1, 1);
			const lastMonthEnd = new Date(now.getFullYear(), now.getMonth(), 0);
			return [
				{
					key: "today",
					label: i18n.presets.today,
					val: [todayIso, todayIso]
				},
				{
					key: "yesterday",
					label: i18n.presets.yesterday,
					val: [addDays(-1), addDays(-1)]
				},
				{
					key: "last7Days",
					label: i18n.presets.last7Days,
					val: [addDays(-6), todayIso]
				},
				{
					key: "next7Days",
					label: i18n.presets.next7Days,
					val: [todayIso, addDays(6)]
				},
				{
					key: "thisMonth",
					label: i18n.presets.thisMonth,
					val: [startOfMonth, todayIso]
				},
				{
					key: "lastMonth",
					label: i18n.presets.lastMonth,
					val: [toIsoDate(lastMonthStart), toIsoDate(lastMonthEnd)]
				}
			];
		}
		return [
			{
				key: "today",
				label: i18n.presets.today,
				val: todayIso
			},
			{
				key: "yesterday",
				label: i18n.presets.yesterday,
				val: addDays(-1)
			},
			{
				key: "tomorrow",
				label: i18n.presets.tomorrow,
				val: addDays(1)
			},
			{
				key: "next7Days",
				label: i18n.presets.plus7Days,
				val: addDays(7)
			}
		];
	}, [
		hasCalendar,
		i18n.presets,
		isRangeMode,
		presets,
		todayIso,
		type
	]);
	const stepPrev = () => {
		if (viewMode === "days") if (viewMonth === 0) {
			setViewMonth(11);
			setViewYear((y) => y - 1);
		} else setViewMonth((m) => m - 1);
		else if (viewMode === "months") setViewYear((y) => y - 1);
		else setYearsStart((s) => s - 12);
	};
	const stepNext = () => {
		if (viewMode === "days") if (viewMonth === 11) {
			setViewMonth(0);
			setViewYear((y) => y + 1);
		} else setViewMonth((m) => m + 1);
		else if (viewMode === "months") setViewYear((y) => y + 1);
		else setYearsStart((s) => s + 12);
	};
	const focusCalendarDate = (target) => {
		setViewYear(target.getFullYear());
		setViewMonth(target.getMonth());
		setYearsStart(Math.floor(target.getFullYear() / 12) * 12);
		const iso = toIsoDate(target);
		requestAnimationFrame(() => {
			(panelRef.current?.querySelector(`button[data-vibe-date="${iso}"]:not(:disabled)`))?.focus();
		});
	};
	const handleCalendarKeyDown = (event, cell) => {
		let target = null;
		if (event.key === "ArrowLeft") target = new Date(cell.year, cell.month, cell.dayNumber - 1);
		else if (event.key === "ArrowRight") target = new Date(cell.year, cell.month, cell.dayNumber + 1);
		else if (event.key === "ArrowUp") target = new Date(cell.year, cell.month, cell.dayNumber - 7);
		else if (event.key === "ArrowDown") target = new Date(cell.year, cell.month, cell.dayNumber + 7);
		else if (event.key === "Home") target = new Date(cell.year, cell.month, 1);
		else if (event.key === "End") target = new Date(cell.year, cell.month + 1, 0);
		else if (event.key === "PageUp") target = new Date(cell.year, cell.month - (event.shiftKey ? 12 : 1), cell.dayNumber);
		else if (event.key === "PageDown") target = new Date(cell.year, cell.month + (event.shiftKey ? 12 : 1), cell.dayNumber);
		if (!target) return;
		event.preventDefault();
		focusCalendarDate(target);
	};
	const renderMonthGrid = (gridCells, title) => /* @__PURE__ */ jsxs("div", {
		role: "grid",
		"aria-label": title ?? `${i18n.monthsFull[viewMonth]} ${viewYear}`,
		className: cn("w-65", dualMonth && "shrink-0"),
		children: [
			title ? /* @__PURE__ */ jsx("div", {
				className: "text-xs font-semibold text-center pb-2 text-foreground/80",
				children: title
			}) : null,
			/* @__PURE__ */ jsx("div", {
				role: "row",
				className: "grid grid-cols-7 text-center gap-1 mb-1",
				children: weekDayNames.map((w) => /* @__PURE__ */ jsx("div", {
					role: "columnheader",
					className: "text-[11px] font-semibold text-muted-foreground py-1 select-none",
					children: w
				}, w))
			}),
			/* @__PURE__ */ jsx("div", {
				className: "grid grid-cols-7 gap-y-1 text-center",
				children: gridCells.map((cell) => {
					const disabledDay = isDayDisabled(cell.iso);
					const isSelected = isSelectedDay(cell.iso);
					const isStart = Boolean(selectedStartIso && cell.iso === rangeMinIso);
					const isEnd = Boolean(rangeMaxIso && cell.iso === rangeMaxIso);
					const midRange = isInMidRange(cell.iso);
					const isToday = cell.iso === todayIso;
					const marker = markers[cell.iso];
					return /* @__PURE__ */ jsx("div", {
						role: "gridcell",
						"aria-selected": isSelected || isStart || isEnd,
						className: cn("relative p-0.5", midRange && "bg-primary/15", isStart && effectiveEndIso && rangeMinIso !== rangeMaxIso && "rounded-l-lg bg-primary/15", isEnd && selectedStartIso && rangeMinIso !== rangeMaxIso && "rounded-r-lg bg-primary/15"),
						children: /* @__PURE__ */ jsxs("button", {
							type: "button",
							"data-vibe-date": cell.iso,
							disabled: disabledDay,
							"aria-label": `${cell.dayNumber} ${i18n.monthsFull[cell.month]} ${cell.year}`,
							"aria-current": isToday ? "date" : void 0,
							onKeyDown: (e) => handleCalendarKeyDown(e, cell),
							onMouseEnter: () => isRangeMode && selectedStartIso && !selectedEndIso && setHoverIso(cell.iso),
							onClick: () => handleDayClick(cell),
							className: cn("relative size-8 mx-auto flex flex-col items-center justify-center text-xs rounded-lg transition-colors select-none font-medium tabular-nums cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", isSelected || isStart || isEnd ? "bg-primary text-primary-foreground font-bold shadow-xs hover:bg-primary/90" : midRange ? "text-primary font-semibold hover:bg-primary/20" : !cell.isCurrentMonth ? "text-muted-foreground/40 hover:bg-muted/50" : "hover:bg-muted text-foreground", isToday && !isSelected && !midRange && "ring-1 ring-primary/40 font-semibold", disabledDay && "opacity-25 cursor-not-allowed pointer-events-none line-through"),
							children: [/* @__PURE__ */ jsx("span", { children: cell.dayNumber }), marker ? /* @__PURE__ */ jsx("span", {
								"aria-hidden": "true",
								className: cn("size-1 rounded-full absolute bottom-1", isSelected || isStart || isEnd ? "bg-primary-foreground" : marker === "emerald" || marker === "success" ? "bg-emerald-500" : marker === "amber" || marker === "warning" ? "bg-amber-500" : marker === "rose" || marker === "destructive" ? "bg-rose-500" : "bg-primary")
							}) : null]
						})
					}, cell.iso);
				})
			})
		]
	});
	const handleClear = () => {
		setActivePreset(null);
		setHoverIso(null);
		commit(Array.isArray(current) ? [] : "");
	};
	const formatSubmittedValue = React$1.useCallback((raw) => {
		if (!format || !raw) return raw;
		const dtMatch = /^(\d{4})-(\d{2})-(\d{2})(?:\s+(\d{2}):(\d{2})(?::(\d{2}))?)?/.exec(raw.trim());
		if (!dtMatch) return raw;
		return applyDatePattern(format, {
			year: dtMatch[1],
			month: dtMatch[2],
			day: dtMatch[3],
			hour: dtMatch[4],
			minute: dtMatch[5],
			second: dtMatch[6]
		}, i18n.monthsShort, i18n.monthsFull);
	}, [
		format,
		i18n.monthsFull,
		i18n.monthsShort
	]);
	const hiddenStartValue = Array.isArray(current) && current[0] ? formatSubmittedValue(current[0]) : "";
	const hiddenEndValue = Array.isArray(current) && current[1] ? formatSubmittedValue(current[1]) : "";
	const hiddenValue = Array.isArray(current) ? (isRangeMode || type === "time-range") && current.length === 2 ? `${hiddenStartValue} to ${hiddenEndValue}` : current.map(formatSubmittedValue).join(",") : formatSubmittedValue(current);
	const handleStartTimeChange = (nextTime) => {
		if (disabled || readOnly) return;
		setStartTime(nextTime);
		if (type === "time") commit(nextTime);
		else if (type === "time-range") commit([nextTime, endTime]);
		else if (type === "datetime-range" && Array.isArray(current) && current[0]) {
			const d0 = current[0].slice(0, 10);
			const updated = current.length === 2 ? [`${d0} ${nextTime}`, current[1]] : [`${d0} ${nextTime}`];
			commit(updated);
		} else if (typeof current === "string" && current) {
			const datePart = current.split(" ")[0];
			commit(`${datePart} ${nextTime}`);
		}
	};
	const handleEndTimeChange = (nextTime) => {
		if (disabled || readOnly) return;
		setEndTime(nextTime);
		if (type === "time-range") commit([startTime, nextTime]);
		else if (type === "datetime-range" && Array.isArray(current) && current.length === 2) commit([current[0], `${current[1].slice(0, 10)} ${nextTime}`]);
	};
	const calendarPanel = /* @__PURE__ */ jsx("div", {
		ref: !inline ? panelRef : void 0,
		id: `${inputId}-panel`,
		role: inline ? "group" : "dialog",
		"aria-modal": inline ? void 0 : "false",
		"aria-label": typeof label === "string" ? label : type === "time" || type === "time-range" ? i18n.selectTime : i18n.selectDate,
		className: cn("vibe-date-time-panel p-0 border border-border bg-card text-card-foreground shadow-xl overflow-hidden focus:outline-none w-max max-w-[calc(100vw-2rem)]", inline ? "shadow-2xs w-full sm:w-max" : cn("absolute left-0 z-50 animate-vibe-fade-up", flippedUp ? "bottom-full mb-1.5" : "top-full mt-1.5")),
		children: /* @__PURE__ */ jsxs("div", {
			className: "flex flex-col sm:flex-row w-full sm:items-stretch",
			children: [presetButtons.length > 0 ? /* @__PURE__ */ jsx("div", {
				className: "vibe-date-time-presets w-full sm:w-44 sm:shrink-0 relative",
				children: /* @__PURE__ */ jsx("div", {
					className: "sm:absolute sm:inset-0 w-full h-full flex flex-row sm:flex-col gap-1 p-2 sm:p-2.5 sm:border-r border-b sm:border-b-0 border-border/70 overflow-x-auto sm:overflow-y-auto scrollbar bg-muted/20 select-none",
					children: presetButtons.map((preset) => {
						const isActivePreset = activePreset === preset.key;
						return /* @__PURE__ */ jsx("button", {
							type: "button",
							"aria-pressed": isActivePreset,
							disabled: disabled || readOnly,
							onClick: () => {
								if (disabled || readOnly) return;
								setActivePreset(preset.key);
								const nextVal = Array.isArray(preset.val) ? type === "datetime-range" ? [`${preset.val[0]} ${startTime}`, `${preset.val[1]} ${endTime}`] : preset.val : type === "datetime" ? `${preset.val} ${startTime}` : preset.val;
								commit(nextVal);
								const targetDate = parseIsoDate(Array.isArray(nextVal) ? nextVal[0] : nextVal);
								if (targetDate) {
									setViewYear(targetDate.getFullYear());
									setViewMonth(targetDate.getMonth());
								}
								if (!inline) setOpen(false);
							},
							className: cn("flex items-center justify-between text-left whitespace-nowrap px-2.5 py-1.5 rounded-lg text-xs font-medium shrink-0 transition-colors cursor-pointer disabled:opacity-40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", isActivePreset ? "bg-primary text-primary-foreground font-semibold shadow-2xs hover:bg-primary/90" : "text-muted-foreground hover:text-foreground hover:bg-muted"),
							children: /* @__PURE__ */ jsx("span", { children: preset.label })
						}, preset.key);
					})
				})
			}) : null, /* @__PURE__ */ jsxs("div", {
				className: "shrink-0",
				children: [
					hasCalendar ? /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsxs("div", {
						className: "vibe-date-time-header flex items-center justify-between px-3.5 py-2.5 border-b border-border/70 select-none",
						children: [/* @__PURE__ */ jsx("div", {
							"aria-live": "polite",
							className: "flex items-center gap-1.5 font-semibold text-sm",
							children: viewMode === "days" ? /* @__PURE__ */ jsxs("div", {
								className: "flex items-center gap-1",
								children: [/* @__PURE__ */ jsxs("button", {
									type: "button",
									"aria-label": `${i18n.selectMonth}: ${i18n.monthsFull[viewMonth]}`,
									"aria-expanded": false,
									onClick: () => setViewMode("months"),
									className: "inline-flex items-center gap-1 h-7 px-2 py-1 rounded-md text-xs font-semibold text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer",
									children: [/* @__PURE__ */ jsx("span", { children: i18n.monthsFull[viewMonth] }), /* @__PURE__ */ jsx("svg", {
										className: "size-3 text-muted-foreground",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M19 9l-7 6-7-6" })
									})]
								}), /* @__PURE__ */ jsxs("button", {
									type: "button",
									"aria-label": `${i18n.selectYear}: ${viewYear}`,
									"aria-expanded": false,
									onClick: () => setViewMode("years"),
									className: "inline-flex items-center gap-1 h-7 px-2 py-1 rounded-md text-xs font-semibold text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer",
									children: [/* @__PURE__ */ jsx("span", { children: viewYear }), /* @__PURE__ */ jsx("svg", {
										className: "size-3 text-muted-foreground",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M19 9l-7 6-7-6" })
									})]
								})]
							}) : viewMode === "months" ? /* @__PURE__ */ jsxs("button", {
								type: "button",
								"aria-label": `${i18n.selectYear}: ${viewYear}`,
								onClick: () => setViewMode("years"),
								className: "inline-flex items-center gap-1.5 h-7 px-2 py-1 rounded-md text-xs font-semibold text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer",
								children: [
									/* @__PURE__ */ jsx("span", { children: viewYear }),
									/* @__PURE__ */ jsx("span", {
										className: "text-xs font-normal text-muted-foreground",
										children: i18n.selectMonthHint
									}),
									/* @__PURE__ */ jsx("svg", {
										className: "size-3 text-muted-foreground",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M19 9l-7 6-7-6" })
									})
								]
							}) : /* @__PURE__ */ jsxs("div", {
								className: "px-2 py-1 text-foreground text-xs font-semibold flex items-center gap-1",
								children: [/* @__PURE__ */ jsxs("span", { children: [
									yearsStart,
									" — ",
									yearsStart + 11
								] }), /* @__PURE__ */ jsx("span", {
									className: "text-xs font-normal text-muted-foreground",
									children: i18n.selectYearHint
								})]
							})
						}), /* @__PURE__ */ jsxs("div", {
							className: "flex items-center gap-1",
							children: [/* @__PURE__ */ jsx("button", {
								type: "button",
								disabled: disabled || readOnly || viewMode === "days" && !canPrevMonth,
								"aria-label": i18n.previous,
								onClick: stepPrev,
								className: "inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer disabled:opacity-25 disabled:pointer-events-none",
								children: /* @__PURE__ */ jsx("svg", {
									className: "size-4",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "1.5",
									strokeLinecap: "round",
									strokeLinejoin: "round",
									"aria-hidden": "true",
									children: /* @__PURE__ */ jsx("path", { d: "M15 19l-7-7 7-7" })
								})
							}), /* @__PURE__ */ jsx("button", {
								type: "button",
								disabled: disabled || readOnly || viewMode === "days" && !canNextMonth,
								"aria-label": i18n.next,
								onClick: stepNext,
								className: "inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer disabled:opacity-25 disabled:pointer-events-none",
								children: /* @__PURE__ */ jsx("svg", {
									className: "size-4",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "1.5",
									strokeLinecap: "round",
									strokeLinejoin: "round",
									"aria-hidden": "true",
									children: /* @__PURE__ */ jsx("path", { d: "M9 5l7 7-7 7" })
								})
							})]
						})]
					}), /* @__PURE__ */ jsx("div", {
						className: "vibe-date-time-calendar p-3",
						children: viewMode === "days" ? /* @__PURE__ */ jsxs("div", {
							className: "flex flex-col sm:flex-row gap-4",
							children: [renderMonthGrid(primaryCells, dualMonth ? `${i18n.monthsFull[viewMonth]} ${viewYear}` : void 0), dualMonth ? /* @__PURE__ */ jsx("div", {
								className: "hidden sm:block border-l border-border/70 pl-4",
								children: renderMonthGrid(secondaryCells, `${i18n.monthsFull[secondMonth]} ${secondYear}`)
							}) : null]
						}) : viewMode === "months" ? /* @__PURE__ */ jsx("div", {
							className: "w-65 grid grid-cols-3 gap-2 py-2",
							children: i18n.monthsFull.map((mName, mIdx) => {
								const mDisabled = isMonthDisabled(mIdx);
								const ym = `${viewYear}-${String(mIdx + 1).padStart(2, "0")}`;
								const isCurrentM = type === "month" ? current === ym : viewMonth === mIdx;
								return /* @__PURE__ */ jsx("button", {
									type: "button",
									"aria-pressed": isCurrentM,
									disabled: disabled || readOnly || mDisabled,
									onClick: () => {
										if (type === "month") {
											commit(ym);
											if (!inline) setOpen(false);
										} else {
											setViewMonth(mIdx);
											setViewMode("days");
										}
									},
									className: cn("py-2.5 px-2 text-xs rounded-lg font-medium transition-colors text-center cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", isCurrentM ? "bg-primary text-primary-foreground font-bold shadow-xs" : "hover:bg-muted text-foreground", mDisabled && "opacity-25 cursor-not-allowed pointer-events-none line-through"),
									children: type === "month" ? i18n.monthsShort[mIdx] : mName
								}, mName);
							})
						}) : /* @__PURE__ */ jsx("div", {
							className: "w-65 grid grid-cols-3 gap-2 py-2",
							children: yearsList.map((yNum) => {
								const yDisabled = isYearDisabled(yNum);
								const isCurrentY = viewYear === yNum;
								return /* @__PURE__ */ jsx("button", {
									type: "button",
									"aria-pressed": isCurrentY,
									disabled: disabled || readOnly || yDisabled,
									onClick: () => {
										setViewYear(yNum);
										setViewMode(type === "month" ? "months" : "days");
									},
									className: cn("py-2.5 px-2 text-xs rounded-lg font-medium font-mono transition-colors text-center cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", isCurrentY ? "bg-primary text-primary-foreground font-bold shadow-xs" : "hover:bg-muted text-foreground", yDisabled && "opacity-25 cursor-not-allowed pointer-events-none"),
									children: yNum
								}, yNum);
							})
						})
					})] }) : null,
					hasTime ? /* @__PURE__ */ jsxs("div", {
						className: cn("vibe-date-time-time px-3.5 py-3 bg-muted/20 space-y-3 min-w-64", hasCalendar && "border-t border-border/70"),
						children: [/* @__PURE__ */ jsx(DateTimeTimeBox, {
							label: type === "time-range" || type === "datetime-range" ? startTimeLabel ?? startLabel ?? i18n.startTime : timeLabel ?? i18n.time,
							value: startTime,
							disabled: disabled || readOnly,
							compact: type === "time-range" || type === "datetime-range",
							time24,
							showSeconds,
							minuteStep,
							secondStep,
							minTime,
							maxTime,
							hoursLabel: i18n.hours,
							minutesLabel: i18n.minutes,
							secondsLabel: i18n.seconds,
							nowLabel: i18n.now,
							onChange: handleStartTimeChange
						}), (type === "time-range" || type === "datetime-range") && /* @__PURE__ */ jsx(DateTimeTimeBox, {
							label: endTimeLabel ?? endLabel ?? i18n.endTime,
							value: endTime,
							disabled: disabled || readOnly,
							compact: true,
							time24,
							showSeconds,
							minuteStep,
							secondStep,
							minTime,
							maxTime,
							hoursLabel: i18n.hours,
							minutesLabel: i18n.minutes,
							secondsLabel: i18n.seconds,
							nowLabel: i18n.now,
							onChange: handleEndTimeChange
						})]
					}) : null,
					canClear || rangeDaysCount > 0 || !inline ? /* @__PURE__ */ jsxs("div", {
						className: "flex items-center justify-between gap-2 px-3.5 py-2 border-t border-border/70 bg-muted/20 text-xs",
						children: [/* @__PURE__ */ jsxs("div", {
							className: "flex items-center gap-2",
							children: [canClear && !disabled && !readOnly ? /* @__PURE__ */ jsx("button", {
								type: "button",
								onClick: handleClear,
								className: "inline-flex items-center justify-center rounded-md hover:bg-muted text-xs font-medium text-muted-foreground hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring px-2 h-7 transition-colors cursor-pointer",
								children: i18n.clear
							}) : null, rangeDaysCount > 0 ? /* @__PURE__ */ jsxs("span", {
								className: "vibe-badge vibe-badge-sm inline-flex items-center rounded-md px-2 py-0.5 text-xs font-semibold bg-primary/10 text-primary border border-primary/20",
								children: [
									rangeDaysCount,
									" ",
									i18n.daysUnit
								]
							}) : null]
						}), !inline ? /* @__PURE__ */ jsx("button", {
							type: "button",
							disabled: disabled || readOnly,
							onClick: () => setOpen(false),
							className: "inline-flex items-center justify-center font-medium h-8 rounded-md bg-primary text-primary-foreground shadow-xs hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring px-3 text-xs transition-colors cursor-pointer disabled:opacity-40",
							children: i18n.apply
						}) : null]
					}) : null
				]
			})]
		})
	});
	const placeholderText = placeholder || (startPlaceholder && endPlaceholder ? `${startPlaceholder} — ${endPlaceholder}` : startPlaceholder) || (isRangeMode ? "Select date range..." : type === "time-range" ? "Select time range..." : type === "time" ? "Select time..." : type === "month" ? "Select month & year..." : "Select date...");
	return /* @__PURE__ */ jsxs("div", {
		ref: rootRef,
		className: cn("vibe-date-time relative w-full", wrapperClassName),
		children: [
			/* @__PURE__ */ jsx(FieldLabel, {
				htmlFor: inline ? void 0 : inputId,
				label,
				required,
				description,
				descriptionId: description ? `${inputId}-description` : void 0
			}),
			name ? /* @__PURE__ */ jsx("input", {
				type: "hidden",
				name,
				value: hiddenValue
			}) : null,
			startName ? /* @__PURE__ */ jsx("input", {
				type: "hidden",
				name: startName,
				value: hiddenStartValue
			}) : null,
			endName ? /* @__PURE__ */ jsx("input", {
				type: "hidden",
				name: endName,
				value: hiddenEndValue
			}) : null,
			!inline ? /* @__PURE__ */ jsxs("div", {
				className: cn("relative w-full", open && "z-50"),
				children: [
					/* @__PURE__ */ jsx("span", {
						className: cn("pointer-events-none absolute top-1/2 -translate-y-1/2 flex items-center justify-center text-muted-foreground z-10", tsc.leading),
						children: type === "time" || type === "time-range" ? /* @__PURE__ */ jsxs("svg", {
							className: "size-full",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: "1.5",
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: [/* @__PURE__ */ jsx("circle", {
								cx: "12",
								cy: "12",
								r: "10"
							}), /* @__PURE__ */ jsx("path", { d: "M12 6v6l4 2" })]
						}) : /* @__PURE__ */ jsx("svg", {
							className: "size-full",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: "1.5",
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("path", { d: "M8 2v3M16 2v3M3.5 9.09h17M21 8.5V17c0 3-1.5 5-5 5H8c-3.5 0-5-2-5-5V8.5c0-3 1.5-5 5-5h8c3.5 0 5 2 5 5Z" })
						})
					}),
					/* @__PURE__ */ jsx("button", {
						ref: setTriggerRefs,
						id: inputId,
						type: "button",
						disabled,
						"aria-haspopup": "dialog",
						"aria-expanded": open,
						"aria-controls": open ? `${inputId}-panel` : void 0,
						"aria-readonly": readOnly || void 0,
						"aria-required": required || void 0,
						"aria-invalid": hasError ? "true" : "false",
						"aria-describedby": describedBy,
						onKeyDown: (e) => {
							if (e.key === "ArrowDown" && !disabled && !readOnly && !open) {
								e.preventDefault();
								setOpen(true);
							}
						},
						onClick: () => !readOnly && setOpen((prev) => !prev),
						className: cn("vibe-date-time-trigger vibe-input-control w-full flex items-center text-left transition-colors duration-150 focus-visible:outline-none", variant === "flush" ? `${sc.heightText} rounded-none pl-7 ${canClear ? "pr-12" : "pr-7"}` : `${tsc.base} ${canClear ? tsc.padClear : tsc.padPlain}`, getInputVariantClasses(variant, hasError), disabled && "opacity-50 pointer-events-none bg-muted/40 cursor-not-allowed", !disabled && (readOnly ? "bg-muted/20 cursor-default" : "cursor-pointer"), animClass, className),
						children: /* @__PURE__ */ jsx("span", {
							className: cn("truncate tabular-nums", sc.inputFont, displayLabel ? "text-foreground" : "text-muted-foreground"),
							children: displayLabel || placeholderText
						})
					}),
					/* @__PURE__ */ jsxs("div", {
						className: "absolute right-2.5 top-1/2 -translate-y-1/2 flex items-center gap-1",
						children: [canClear && displayLabel && !disabled && !readOnly ? /* @__PURE__ */ jsx("button", {
							type: "button",
							"aria-label": i18n.clearDate,
							title: i18n.clear,
							onClick: (e) => {
								e.stopPropagation();
								handleClear();
							},
							className: "inline-flex items-center justify-center size-6 rounded-md text-muted-foreground hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer",
							children: /* @__PURE__ */ jsx("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "1.5",
								strokeLinecap: "round",
								strokeLinejoin: "round",
								"aria-hidden": "true",
								children: /* @__PURE__ */ jsx("path", { d: "M18 6L6 18M6 6l12 12" })
							})
						}) : null, /* @__PURE__ */ jsx("button", {
							type: "button",
							tabIndex: -1,
							disabled: disabled || readOnly,
							"aria-label": i18n.toggleCalendar,
							onClick: () => !disabled && !readOnly && setOpen((prev) => !prev),
							className: cn("inline-flex items-center justify-center size-6 rounded-md text-muted-foreground hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-50 disabled:pointer-events-none transition-transform duration-200 cursor-pointer", open && "rotate-180 text-foreground"),
							children: /* @__PURE__ */ jsx("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "1.5",
								strokeLinecap: "round",
								strokeLinejoin: "round",
								"aria-hidden": "true",
								children: /* @__PURE__ */ jsx("path", { d: "M19 9l-7 6-7-6" })
							})
						})]
					}),
					open ? calendarPanel : null
				]
			}) : calendarPanel,
			/* @__PURE__ */ jsx(FieldMessage, {
				id: inputId,
				error: resolvedError,
				info
			})
		]
	});
});
//#endregion
export { DateTime };
