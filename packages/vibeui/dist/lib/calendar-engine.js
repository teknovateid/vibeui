//#region src/lib/calendar-engine.ts
var CALENDAR_I18N = {
	en: {
		label: "Schedule Calendar",
		today: "Today",
		previous: "Previous period",
		next: "Next period",
		searchPlaceholder: "Search events...",
		allCategories: "All",
		moreEvents: "+:count more",
		allDay: "All day",
		emptyTitle: "No scheduled events",
		emptyDesc: "There are no events matching the current period or filter.",
		when: "When",
		location: "Location",
		description: "Description",
		openLink: "Open Link",
		close: "Close",
		addEvent: "Add Event",
		editEvent: "Edit Event",
		deleteEvent: "Delete Event",
		viewDayEvents: "View Events (:count)",
		contextMenuLabel: "Calendar actions",
		saveChanges: "Save Changes",
		createEvent: "Create Event",
		cancel: "Cancel",
		deleteLabel: "Delete",
		editLabel: "Edit",
		formTitle: "Event Title",
		formTitlePlaceholder: "e.g. Design Review",
		formAllDay: "All-day event",
		formStartDate: "Start Date",
		formEndDate: "End Date",
		formStartTime: "Start Time",
		formEndTime: "End Time",
		formCategory: "Category",
		formNoCategory: "None",
		formColor: "Accent Color",
		formLocation: "Location",
		formLocationPlaceholder: "Optional room or link...",
		formDescription: "Description",
		formDescriptionPlaceholder: "Add optional notes...",
		formTitleRequired: "Please enter an event title.",
		viewSwitcherLabel: "Calendar view",
		navigationLabel: "Calendar navigation",
		categoriesLabel: "Category filters",
		eventsOnDay: "Events on :date",
		views: {
			month: "Month",
			week: "Week",
			day: "Day",
			agenda: "Agenda"
		},
		months: [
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
		days: [
			"Sunday",
			"Monday",
			"Tuesday",
			"Wednesday",
			"Thursday",
			"Friday",
			"Saturday"
		],
		daysShort: [
			"Sun",
			"Mon",
			"Tue",
			"Wed",
			"Thu",
			"Fri",
			"Sat"
		]
	},
	id: {
		label: "Kalender Jadwal",
		today: "Hari Ini",
		previous: "Periode sebelumnya",
		next: "Periode berikutnya",
		searchPlaceholder: "Cari agenda...",
		allCategories: "Semua",
		moreEvents: "+:count lainnya",
		allDay: "Seharian",
		emptyTitle: "Belum ada agenda",
		emptyDesc: "Tidak ada acara yang cocok dengan periode atau filter saat ini.",
		when: "Waktu",
		location: "Lokasi",
		description: "Deskripsi",
		openLink: "Buka Tautan",
		close: "Tutup",
		addEvent: "Tambah Acara",
		editEvent: "Ubah Acara",
		deleteEvent: "Hapus Acara",
		viewDayEvents: "Lihat Agenda (:count)",
		contextMenuLabel: "Menu aksi kalender",
		saveChanges: "Simpan Perubahan",
		createEvent: "Buat Acara",
		cancel: "Batal",
		deleteLabel: "Hapus",
		editLabel: "Ubah",
		formTitle: "Judul Acara",
		formTitlePlaceholder: "mis. Tinjauan Desain",
		formAllDay: "Acara seharian",
		formStartDate: "Tanggal Mulai",
		formEndDate: "Tanggal Selesai",
		formStartTime: "Jam Mulai",
		formEndTime: "Jam Selesai",
		formCategory: "Kategori",
		formNoCategory: "Tanpa kategori",
		formColor: "Warna Aksen",
		formLocation: "Lokasi",
		formLocationPlaceholder: "Ruang atau tautan opsional...",
		formDescription: "Deskripsi",
		formDescriptionPlaceholder: "Tambahkan catatan opsional...",
		formTitleRequired: "Silakan isi judul acara.",
		viewSwitcherLabel: "Tampilan kalender",
		navigationLabel: "Navigasi kalender",
		categoriesLabel: "Filter kategori",
		eventsOnDay: "Agenda pada :date",
		views: {
			month: "Bulan",
			week: "Minggu",
			day: "Hari",
			agenda: "Agenda"
		},
		months: [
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
		days: [
			"Minggu",
			"Senin",
			"Selasa",
			"Rabu",
			"Kamis",
			"Jumat",
			"Sabtu"
		],
		daysShort: [
			"Min",
			"Sen",
			"Sel",
			"Rab",
			"Kam",
			"Jum",
			"Sab"
		]
	}
};
var CALENDAR_COLOR_STYLES = {
	primary: {
		chip: "bg-primary/8 text-foreground border-border/70 border-l-primary hover:bg-primary/14",
		block: "bg-primary/15 border-l-2 border-primary text-foreground hover:bg-primary/22",
		dot: "bg-primary",
		badge: "bg-muted/80 text-foreground border border-border/80"
	},
	info: {
		chip: "bg-info/10 text-foreground border-border/70 border-l-info hover:bg-info/16",
		block: "bg-info/15 border-l-2 border-info text-foreground hover:bg-info/25",
		dot: "bg-info",
		badge: "bg-info/15 text-info border border-info/25"
	},
	success: {
		chip: "bg-success/10 text-foreground border-border/70 border-l-success hover:bg-success/16",
		block: "bg-success/15 border-l-2 border-success text-foreground hover:bg-success/25",
		dot: "bg-success",
		badge: "bg-success/15 text-success border border-success/25"
	},
	warning: {
		chip: "bg-warning/10 text-foreground border-border/70 border-l-warning hover:bg-warning/16",
		block: "bg-warning/15 border-l-2 border-warning text-foreground hover:bg-warning/25",
		dot: "bg-warning",
		badge: "bg-warning/15 text-warning border border-warning/25"
	},
	destructive: {
		chip: "bg-destructive/10 text-foreground border-border/70 border-l-destructive hover:bg-destructive/16",
		block: "bg-destructive/15 border-l-2 border-destructive text-foreground hover:bg-destructive/25",
		dot: "bg-destructive",
		badge: "bg-destructive/15 text-destructive border border-destructive/25"
	},
	secondary: {
		chip: "bg-secondary/65 text-foreground border-border/70 border-l-muted-foreground hover:bg-secondary/90",
		block: "bg-secondary border-l-2 border-muted-foreground text-secondary-foreground hover:bg-secondary/80",
		dot: "bg-muted-foreground",
		badge: "bg-secondary text-secondary-foreground border border-border"
	},
	violet: {
		chip: "bg-violet-500/10 text-foreground border-border/70 border-l-violet-500 hover:bg-violet-500/18",
		block: "bg-violet-500/15 border-l-2 border-violet-500 text-foreground hover:bg-violet-500/25",
		dot: "bg-violet-500",
		badge: "bg-violet-500/15 text-violet-600 dark:text-violet-400 border border-violet-500/25"
	}
};
function pad2(num) {
	return String(num).padStart(2, "0");
}
function daysInMonth(year, month) {
	return new Date(Date.UTC(year, month, 0)).getUTCDate();
}
function toIsoDate(year, month, day) {
	return `${String(year).padStart(4, "0")}-${pad2(month)}-${pad2(day)}`;
}
function parsePlainDateTime(input) {
	const raw = String(input ?? "").trim();
	const match = /^(\d{4})-(\d{1,2})-(\d{1,2})(?:[T\s](\d{1,2}):(\d{2}))?/.exec(raw);
	if (!match) return null;
	const year = Number(match[1]);
	const month = Math.min(12, Math.max(1, Number(match[2])));
	const day = Math.min(daysInMonth(year, month), Math.max(1, Number(match[3])));
	const hasTime = match[4] !== void 0 && match[5] !== void 0;
	const hour = hasTime ? Math.min(23, Math.max(0, Number(match[4]))) : 0;
	const minute = hasTime ? Math.min(59, Math.max(0, Number(match[5]))) : 0;
	return {
		year,
		month,
		day,
		isoDate: toIsoDate(year, month, day),
		hasTime,
		hour,
		minute,
		minutes: hour * 60 + minute,
		hhmm: hasTime ? `${pad2(hour)}:${pad2(minute)}` : ""
	};
}
function todayIso() {
	const now = /* @__PURE__ */ new Date();
	return toIsoDate(now.getFullYear(), now.getMonth() + 1, now.getDate());
}
function getDayOfWeek(isoDate) {
	const parsed = parsePlainDateTime(isoDate);
	if (!parsed) return 0;
	return new Date(Date.UTC(parsed.year, parsed.month - 1, parsed.day)).getUTCDay();
}
function addDays(isoDate, delta) {
	const parsed = parsePlainDateTime(isoDate);
	if (!parsed) return isoDate;
	const d = new Date(Date.UTC(parsed.year, parsed.month - 1, parsed.day + delta));
	return toIsoDate(d.getUTCFullYear(), d.getUTCMonth() + 1, d.getUTCDate());
}
function addMonths(isoDate, delta) {
	const parsed = parsePlainDateTime(isoDate);
	if (!parsed) return isoDate;
	const d = new Date(Date.UTC(parsed.year, parsed.month - 1 + delta, 1));
	const targetYear = d.getUTCFullYear();
	const targetMonth = d.getUTCMonth() + 1;
	return toIsoDate(targetYear, targetMonth, Math.min(parsed.day, daysInMonth(targetYear, targetMonth)));
}
function formatMinutes(mins) {
	const bounded = Math.max(0, mins);
	const h = Math.floor(bounded / 60) % 24;
	const m = bounded % 60;
	return `${pad2(h)}:${pad2(m)}`;
}
function formatHourLabel(hour) {
	return `${pad2(hour)}:00`;
}
function normalizeCalendarEvents(events, categories, allDayLabel) {
	const catMap = /* @__PURE__ */ new Map();
	categories.forEach((c) => {
		if (c?.key) catMap.set(c.key, c);
	});
	const out = [];
	events.forEach((ev, index) => {
		const startParsed = parsePlainDateTime(ev.start);
		if (!startParsed) return;
		const endParsed = ev.end ? parsePlainDateTime(ev.end) : null;
		const startIso = startParsed.isoDate;
		const endIso = endParsed && endParsed.isoDate >= startIso ? endParsed.isoDate : startIso;
		const isAllDay = Boolean(ev.allDay) || !startParsed.hasTime;
		const isMultiDay = endIso > startIso;
		const startMin = isAllDay ? 0 : startParsed.minutes;
		let endMin = isAllDay ? 1440 : endParsed && endParsed.hasTime && !isMultiDay ? endParsed.minutes : startMin + 60;
		if (!isAllDay && endMin <= startMin) endMin = Math.min(1440, startMin + 60);
		const cat = ev.category ? catMap.get(ev.category) : void 0;
		const resolvedColor = ev.color ?? cat?.color ?? "primary";
		const style = CALENDAR_COLOR_STYLES[resolvedColor] ?? CALENDAR_COLOR_STYLES.primary;
		let timeLabel = allDayLabel;
		if (!isAllDay && !isMultiDay) timeLabel = `${startParsed.hhmm} - ${formatMinutes(endMin)}`;
		else if (!isAllDay && isMultiDay && endParsed?.hasTime) timeLabel = `${startIso} ${startParsed.hhmm} → ${endIso} ${endParsed.hhmm}`;
		else if (isMultiDay) timeLabel = `${startIso} → ${endIso}`;
		out.push({
			...ev,
			id: ev.id ?? `evt-${index}`,
			startIso,
			endIso,
			allDay: isAllDay || isMultiDay,
			timedOnSingleDay: !isAllDay && !isMultiDay,
			startMin,
			endMin,
			startTimeText: isAllDay ? "" : startParsed.hhmm,
			timeLabel,
			categoryLabel: cat?.label ?? ev.category ?? "",
			resolvedColor,
			style
		});
	});
	return out;
}
function buildWeekDays(currentDate, firstDayOfWeek, today, i18n) {
	const parsed = parsePlainDateTime(currentDate);
	if (!parsed) return [];
	const offset = (getDayOfWeek(parsed.isoDate) - firstDayOfWeek + 7) % 7;
	const startIso = addDays(parsed.isoDate, -offset);
	const list = [];
	for (let i = 0; i < 7; i += 1) {
		const iso = addDays(startIso, i);
		const p = parsePlainDateTime(iso);
		if (!p) continue;
		const wd = getDayOfWeek(iso);
		list.push({
			iso,
			year: p.year,
			month: p.month,
			day: p.day,
			dow: wd,
			isToday: iso === today,
			isWeekend: wd === 0 || wd === 6,
			dayLabel: i18n.daysShort[wd] ?? "",
			monthShort: i18n.monthsShort[p.month - 1] ?? ""
		});
	}
	return list;
}
function buildMonthCells(currentDate, firstDayOfWeek, events, today, maxEventsPerDay, showOutsideDays) {
	const parsed = parsePlainDateTime(currentDate);
	if (!parsed) return [];
	const firstOfMonth = toIsoDate(parsed.year, parsed.month, 1);
	const gridStart = addDays(firstOfMonth, -((getDayOfWeek(firstOfMonth) - firstDayOfWeek + 7) % 7));
	const cells = [];
	for (let i = 0; i < 42; i += 1) {
		const iso = addDays(gridStart, i);
		const p = parsePlainDateTime(iso);
		if (!p) continue;
		const wd = getDayOfWeek(iso);
		const isCurrentMonth = p.year === parsed.year && p.month === parsed.month;
		const dayEvents = events.filter((ev) => iso >= ev.startIso && iso <= ev.endIso);
		const overflowCount = Math.max(0, dayEvents.length - maxEventsPerDay);
		cells.push({
			iso,
			day: p.day,
			isCurrentMonth,
			isToday: iso === today,
			isWeekend: wd === 0 || wd === 6,
			visible: isCurrentMonth || showOutsideDays,
			events: dayEvents,
			visibleEvents: dayEvents.slice(0, maxEventsPerDay),
			overflowCount
		});
	}
	return cells;
}
function computeDayTimedBlocks(dayIso, events, startHour, endHour, hourHeight) {
	const minBound = startHour * 60;
	const maxBound = endHour * 60;
	const totalGridHeight = (endHour - startHour) * hourHeight;
	const raw = events.filter((ev) => ev.timedOnSingleDay && ev.startIso === dayIso && ev.endMin > minBound && ev.startMin < maxBound).map((ev) => ({
		ev,
		clampedStart: Math.max(ev.startMin, minBound),
		clampedEnd: Math.min(ev.endMin, maxBound)
	})).sort((a, b) => a.clampedStart - b.clampedStart || b.clampedEnd - a.clampedEnd);
	const clusters = [];
	let currentCluster = [];
	let clusterMaxEnd = -1;
	raw.forEach((item) => {
		if (currentCluster.length === 0 || item.clampedStart < clusterMaxEnd) {
			currentCluster.push(item);
			clusterMaxEnd = Math.max(clusterMaxEnd, item.clampedEnd);
		} else {
			clusters.push(currentCluster);
			currentCluster = [item];
			clusterMaxEnd = item.clampedEnd;
		}
	});
	if (currentCluster.length > 0) clusters.push(currentCluster);
	const positioned = [];
	clusters.forEach((cluster) => {
		const laneEnds = [];
		const placed = cluster.map((item) => {
			let laneIndex = laneEnds.findIndex((end) => end <= item.clampedStart);
			if (laneIndex === -1) {
				laneIndex = laneEnds.length;
				laneEnds.push(item.clampedEnd);
			} else laneEnds[laneIndex] = item.clampedEnd;
			return {
				item,
				laneIndex
			};
		});
		const laneCount = Math.max(1, laneEnds.length);
		placed.forEach(({ item, laneIndex }) => {
			const topPx = (item.clampedStart - minBound) / 60 * hourHeight;
			const rawHeight = Math.max(22, (item.clampedEnd - item.clampedStart) / 60 * hourHeight);
			const heightPx = Math.min(rawHeight, Math.max(22, totalGridHeight - topPx));
			const widthPct = 100 / laneCount;
			const leftPct = laneIndex * widthPct;
			positioned.push({
				...item.ev,
				topPx,
				heightPx,
				leftPct,
				widthPct
			});
		});
	});
	return positioned;
}
function buildAgendaGroups(currentDate, events, today, i18n) {
	const p = parsePlainDateTime(currentDate);
	if (!p) return [];
	const totalDays = daysInMonth(p.year, p.month);
	const monthStart = toIsoDate(p.year, p.month, 1);
	const monthEnd = toIsoDate(p.year, p.month, totalDays);
	const byDay = /* @__PURE__ */ new Map();
	events.forEach((ev) => {
		if (ev.endIso < monthStart || ev.startIso > monthEnd) return;
		for (let d = 1; d <= totalDays; d += 1) {
			const iso = toIsoDate(p.year, p.month, d);
			if (iso >= ev.startIso && iso <= ev.endIso) {
				const list = byDay.get(iso) ?? [];
				list.push(ev);
				byDay.set(iso, list);
			}
		}
	});
	return Array.from(byDay.keys()).sort().map((iso) => {
		const dp = parsePlainDateTime(iso);
		const wd = getDayOfWeek(iso);
		const dayEvents = (byDay.get(iso) ?? []).slice().sort((a, b) => a.startMin - b.startMin);
		return {
			iso,
			dayNumber: dp?.day ?? 1,
			dayName: i18n.days[wd] ?? "",
			monthShort: dp ? i18n.monthsShort[dp.month - 1] ?? "" : "",
			isToday: iso === today,
			events: dayEvents
		};
	});
}
function getPeriodBounds(currentDate, view, firstDayOfWeek, today, i18n) {
	const p = parsePlainDateTime(currentDate);
	if (!p) return {
		start: currentDate,
		end: currentDate
	};
	if (view === "day") return {
		start: currentDate,
		end: currentDate
	};
	if (view === "week") {
		const w = buildWeekDays(currentDate, firstDayOfWeek, today, i18n);
		return {
			start: w[0]?.iso ?? currentDate,
			end: w[6]?.iso ?? currentDate
		};
	}
	return {
		start: toIsoDate(p.year, p.month, 1),
		end: toIsoDate(p.year, p.month, daysInMonth(p.year, p.month))
	};
}
//#endregion
export { CALENDAR_COLOR_STYLES, CALENDAR_I18N, addDays, addMonths, buildAgendaGroups, buildMonthCells, buildWeekDays, computeDayTimedBlocks, daysInMonth, formatHourLabel, formatMinutes, getDayOfWeek, getPeriodBounds, normalizeCalendarEvents, pad2, parsePlainDateTime, toIsoDate, todayIso };
