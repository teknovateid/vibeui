/**
 * Vibe UI - Event & Schedule Calendar Engine (<vibe:calendar>)
 * Location-agnostic plain-date math (zero UTC midnight shift), roving grid navigation,
 * concurrent Week/Day lane overlap solver, and native Top-Layer <dialog> event details.
 */

const COLOR_STYLE_MAP = {
    primary: {
        chip: 'bg-primary/12 text-primary border-primary/25 hover:bg-primary/20',
        block: 'bg-primary/15 border-l-2 border-primary text-foreground hover:bg-primary/22',
        dot: 'bg-primary',
        badge: 'bg-primary/12 text-primary border border-primary/25',
    },
    info: {
        chip: 'bg-info/15 text-info border-info/25 hover:bg-info/25',
        block: 'bg-info/15 border-l-2 border-info text-foreground hover:bg-info/25',
        dot: 'bg-info',
        badge: 'bg-info/15 text-info border border-info/25',
    },
    success: {
        chip: 'bg-success/15 text-success border-success/25 hover:bg-success/25',
        block: 'bg-success/15 border-l-2 border-success text-foreground hover:bg-success/25',
        dot: 'bg-success',
        badge: 'bg-success/15 text-success border border-success/25',
    },
    warning: {
        chip: 'bg-warning/15 text-warning border-warning/25 hover:bg-warning/25',
        block: 'bg-warning/15 border-l-2 border-warning text-foreground hover:bg-warning/25',
        dot: 'bg-warning',
        badge: 'bg-warning/15 text-warning border border-warning/25',
    },
    destructive: {
        chip: 'bg-destructive/15 text-destructive border-destructive/25 hover:bg-destructive/25',
        block: 'bg-destructive/15 border-l-2 border-destructive text-foreground hover:bg-destructive/25',
        dot: 'bg-destructive',
        badge: 'bg-destructive/15 text-destructive border border-destructive/25',
    },
    secondary: {
        chip: 'bg-secondary text-secondary-foreground border-border hover:bg-secondary/80',
        block: 'bg-secondary border-l-2 border-muted-foreground text-secondary-foreground hover:bg-secondary/80',
        dot: 'bg-muted-foreground',
        badge: 'bg-secondary text-secondary-foreground border border-border',
    },
    violet: {
        chip: 'bg-violet-500/15 text-violet-600 dark:text-violet-400 border-violet-500/25 hover:bg-violet-500/25',
        block: 'bg-violet-500/15 border-l-2 border-violet-500 text-foreground hover:bg-violet-500/25',
        dot: 'bg-violet-500',
        badge: 'bg-violet-500/15 text-violet-600 dark:text-violet-400 border border-violet-500/25',
    },
};

export function pad2(num) {
    return String(num).padStart(2, '0');
}

export function daysInMonth(year, month) {
    return new Date(Date.UTC(year, month, 0)).getUTCDate();
}

export function parsePlainDateTime(input) {
    const raw = String(input || '').trim();
    const match = /^(\d{4})-(\d{1,2})-(\d{1,2})(?:[T\s](\d{1,2}):(\d{2}))?/.exec(raw);
    if (!match) {
        return null;
    }
    const year = Number(match[1]);
    const month = Math.min(12, Math.max(1, Number(match[2])));
    const day = Math.min(daysInMonth(year, month), Math.max(1, Number(match[3])));
    const hasTime = match[4] !== undefined && match[5] !== undefined;
    const hour = hasTime ? Math.min(23, Math.max(0, Number(match[4]))) : 0;
    const minute = hasTime ? Math.min(59, Math.max(0, Number(match[5]))) : 0;

    return {
        year,
        month,
        day,
        isoDate: `${String(year).padStart(4, '0')}-${pad2(month)}-${pad2(day)}`,
        hasTime,
        hour,
        minute,
        minutes: hour * 60 + minute,
        hhmm: hasTime ? `${pad2(hour)}:${pad2(minute)}` : '',
    };
}

export function toIsoDate(year, month, day) {
    return `${String(year).padStart(4, '0')}-${pad2(month)}-${pad2(day)}`;
}

export function todayIso() {
    const now = new Date();
    return toIsoDate(now.getFullYear(), now.getMonth() + 1, now.getDate());
}

export function getDayOfWeek(isoDate) {
    const parsed = parsePlainDateTime(isoDate);
    if (!parsed) return 0;
    return new Date(Date.UTC(parsed.year, parsed.month - 1, parsed.day)).getUTCDay();
}

export function addDays(isoDate, delta) {
    const parsed = parsePlainDateTime(isoDate);
    if (!parsed) return isoDate;
    const d = new Date(Date.UTC(parsed.year, parsed.month - 1, parsed.day + delta));
    return toIsoDate(d.getUTCFullYear(), d.getUTCMonth() + 1, d.getUTCDate());
}

export function addMonths(isoDate, delta) {
    const parsed = parsePlainDateTime(isoDate);
    if (!parsed) return isoDate;
    const zeroBasedMonth = parsed.month - 1 + delta;
    const d = new Date(Date.UTC(parsed.year, zeroBasedMonth, 1));
    const targetYear = d.getUTCFullYear();
    const targetMonth = d.getUTCMonth() + 1;
    const clampedDay = Math.min(parsed.day, daysInMonth(targetYear, targetMonth));
    return toIsoDate(targetYear, targetMonth, clampedDay);
}

export function resolveColorStyle(color) {
    return COLOR_STYLE_MAP[color] || COLOR_STYLE_MAP.primary;
}

export function formatMinutes(mins) {
    const h = Math.floor(Math.max(0, mins) / 60) % 24;
    const m = Math.max(0, mins) % 60;
    return `${pad2(h)}:${pad2(m)}`;
}

export function formatHourLabel(hour) {
    return `${pad2(hour)}:00`;
}

export function getDefaultI18n() {
    if (typeof window !== 'undefined' && window.VibeCalendarI18n && typeof window.VibeCalendarI18n === 'object') {
        return window.VibeCalendarI18n;
    }
    return {
        today: 'Today',
        previous: 'Previous period',
        next: 'Next period',
        search_placeholder: 'Search events...',
        all_categories: 'All',
        more_events: '+:count more',
        all_day: 'All day',
        empty_title: 'No scheduled events',
        empty_desc: 'There are no events matching the current period or filter.',
        no_day_events: 'No events scheduled for this day.',
        when: 'When',
        category: 'Category',
        location: 'Location',
        description: 'Description',
        open_link: 'Open Link',
        close: 'Close',
        events_on_day: 'Events on :date',
        views: { month: 'Month', week: 'Week', day: 'Day', agenda: 'Agenda' },
        months: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
        monthsShort: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        days: ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
        daysShort: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
    };
}

export function vibeCalendar(config = {}) {
    const i18n = config.i18n && typeof config.i18n === 'object' ? config.i18n : getDefaultI18n();
    const views = Array.isArray(config.views) && config.views.length > 0 ? config.views : ['month', 'week', 'day', 'agenda'];
    const initialView = views.includes(config.defaultView) ? config.defaultView : views[0];
    const initialDate = parsePlainDateTime(config.date)?.isoDate || todayIso();

    return {
        calendarId: config.id || 'vibe-calendar',
        modalId: `${config.id || 'vibe-calendar'}-modal`,
        views,
        currentView: initialView,
        currentDate: initialDate,
        focusedDate: initialDate,
        firstDayOfWeek: Number(config.firstDayOfWeek ?? 1) % 7,
        startHour: Math.max(0, Math.min(22, Number(config.startHour ?? 7))),
        endHour: Math.max(1, Math.min(24, Number(config.endHour ?? 21))),
        hourHeight: Math.max(36, Number(config.hourHeight ?? 56)),
        maxEventsPerDay: Math.max(1, Number(config.maxEventsPerDay ?? 3)),
        showOutsideDays: config.showOutsideDays !== false,
        weekendTint: config.weekendTint !== false,
        detailModalEnabled: config.detailModal !== false,
        categories: Array.isArray(config.categories) ? config.categories : [],
        activeCategories: [],
        searchQuery: '',
        rawEvents: Array.isArray(config.events) ? config.events : [],
        activeEvent: null,
        overflowDay: null,
        isModalOpen: false,
        _pointerDownOutside: false,

        init() {
            this.focusedDate = this.currentDate;
            this.$watch('currentDate', (val) => {
                if (val) this.focusedDate = val;
            });
        },

        get categoryMap() {
            const map = {};
            this.categories.forEach((cat) => {
                if (cat && cat.key) map[cat.key] = cat;
            });
            return map;
        },

        get normalizedEvents() {
            const catMap = this.categoryMap;
            return this.rawEvents
                .map((ev, index) => {
                    const startParsed = parsePlainDateTime(ev.start);
                    if (!startParsed) return null;
                    const endParsed = ev.end ? parsePlainDateTime(ev.end) : null;
                    const startIso = startParsed.isoDate;
                    const endIso = endParsed && endParsed.isoDate >= startIso ? endParsed.isoDate : startIso;
                    const isAllDay = Boolean(ev.allDay) || !startParsed.hasTime;
                    const isMultiDay = endIso > startIso;
                    const startMin = isAllDay ? 0 : startParsed.minutes;
                    let endMin = isAllDay
                        ? 1440
                        : endParsed && endParsed.hasTime && !isMultiDay
                          ? endParsed.minutes
                          : startMin + 60;
                    if (!isAllDay && endMin <= startMin) {
                        endMin = Math.min(1440, startMin + 60);
                    }
                    const cat = ev.category ? catMap[ev.category] : null;
                    const color = ev.color || cat?.color || 'primary';
                    const style = resolveColorStyle(color);

                    let timeLabel = i18n.all_day || 'All day';
                    if (!isAllDay && !isMultiDay) {
                        timeLabel = `${startParsed.hhmm} - ${formatMinutes(endMin)}`;
                    } else if (!isAllDay && isMultiDay && endParsed?.hasTime) {
                        timeLabel = `${startIso} ${startParsed.hhmm} → ${endIso} ${endParsed.hhmm}`;
                    } else if (isMultiDay) {
                        timeLabel = `${startIso} → ${endIso}`;
                    }

                    return {
                        ...ev,
                        id: ev.id ?? `evt-${index}`,
                        title: String(ev.title || ''),
                        startIso,
                        endIso,
                        allDay: isAllDay || isMultiDay,
                        timedOnSingleDay: !isAllDay && !isMultiDay,
                        startMin,
                        endMin,
                        startTimeText: isAllDay ? '' : startParsed.hhmm,
                        timeLabel,
                        categoryLabel: cat?.label || ev.category || '',
                        color,
                        style,
                    };
                })
                .filter(Boolean);
        },

        get filteredEvents() {
            const q = this.searchQuery.trim().toLowerCase();
            return this.normalizedEvents.filter((ev) => {
                if (this.activeCategories.length > 0 && !this.activeCategories.includes(ev.category)) {
                    return false;
                }
                if (q) {
                    const hay = `${ev.title} ${ev.location || ''} ${ev.description || ''} ${ev.categoryLabel || ''}`.toLowerCase();
                    if (!hay.includes(q)) return false;
                }
                return true;
            });
        },

        get weekdayHeaders() {
            const labels = i18n.daysShort || ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            const headers = [];
            for (let i = 0; i < 7; i += 1) {
                const dow = (this.firstDayOfWeek + i) % 7;
                headers.push({ dow, label: labels[dow], isWeekend: dow === 0 || dow === 6 });
            }
            return headers;
        },

        get periodTitle() {
            const parsed = parsePlainDateTime(this.currentDate);
            if (!parsed) return '';
            const months = i18n.months || [];
            const monthsShort = i18n.monthsShort || months;
            if (this.currentView === 'day') {
                const days = i18n.days || [];
                const dow = getDayOfWeek(parsed.isoDate);
                return `${days[dow] || ''}, ${parsed.day} ${months[parsed.month - 1] || ''} ${parsed.year}`.trim();
            }
            if (this.currentView === 'week') {
                const week = this.weekDays;
                const first = week[0];
                const last = week[6];
                if (!first || !last) return '';
                if (first.month === last.month) {
                    return `${months[first.month - 1]} ${first.day}–${last.day}, ${first.year}`;
                }
                if (first.year === last.year) {
                    return `${monthsShort[first.month - 1]} ${first.day} – ${monthsShort[last.month - 1]} ${last.day}, ${first.year}`;
                }
                return `${monthsShort[first.month - 1]} ${first.day}, ${first.year} – ${monthsShort[last.month - 1]} ${last.day}, ${last.year}`;
            }
            return `${months[parsed.month - 1] || ''} ${parsed.year}`;
        },

        get weekDays() {
            const parsed = parsePlainDateTime(this.currentDate);
            if (!parsed) return [];
            const dow = getDayOfWeek(parsed.isoDate);
            const offset = (dow - this.firstDayOfWeek + 7) % 7;
            const startIso = addDays(parsed.isoDate, -offset);
            const today = todayIso();
            const daysShort = i18n.daysShort || ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            const monthsShort = i18n.monthsShort || ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

            const res = [];
            for (let i = 0; i < 7; i += 1) {
                const iso = addDays(startIso, i);
                const p = parsePlainDateTime(iso);
                const wd = getDayOfWeek(iso);
                res.push({
                    iso,
                    year: p.year,
                    month: p.month,
                    day: p.day,
                    dow: wd,
                    isToday: iso === today,
                    isWeekend: wd === 0 || wd === 6,
                    dayLabel: daysShort[wd],
                    monthShort: monthsShort[p.month - 1],
                });
            }
            return res;
        },

        get monthCells() {
            const parsed = parsePlainDateTime(this.currentDate);
            if (!parsed) return [];
            const firstOfMonth = toIsoDate(parsed.year, parsed.month, 1);
            const firstDow = getDayOfWeek(firstOfMonth);
            const leadingDays = (firstDow - this.firstDayOfWeek + 7) % 7;
            const gridStart = addDays(firstOfMonth, -leadingDays);
            const today = todayIso();
            const events = this.filteredEvents;

            const cells = [];
            for (let i = 0; i < 42; i += 1) {
                const iso = addDays(gridStart, i);
                const p = parsePlainDateTime(iso);
                const wd = getDayOfWeek(iso);
                const isCurrentMonth = p.year === parsed.year && p.month === parsed.month;
                const dayEvents = events.filter((ev) => iso >= ev.startIso && iso <= ev.endIso);
                const hiddenCount = Math.max(0, dayEvents.length - this.maxEventsPerDay);
                cells.push({
                    iso,
                    day: p.day,
                    isCurrentMonth,
                    isToday: iso === today,
                    isFocused: iso === this.focusedDate,
                    isWeekend: wd === 0 || wd === 6,
                    visible: isCurrentMonth || this.showOutsideDays,
                    events: dayEvents,
                    visibleEvents: dayEvents.slice(0, this.maxEventsPerDay),
                    overflowCount: hiddenCount,
                    moreLabel: (i18n.more_events || '+:count more').replace(':count', String(hiddenCount)),
                });
            }
            return cells;
        },

        get hours() {
            const list = [];
            for (let h = this.startHour; h < this.endHour; h += 1) {
                list.push({ hour: h, label: formatHourLabel(h) });
            }
            return list;
        },

        get activeTimeGridDays() {
            if (this.currentView === 'day') {
                const p = parsePlainDateTime(this.currentDate);
                const wd = getDayOfWeek(this.currentDate);
                const daysShort = i18n.daysShort || ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                const monthsShort = i18n.monthsShort || ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                return [{
                    iso: this.currentDate,
                    year: p.year,
                    month: p.month,
                    day: p.day,
                    dow: wd,
                    isToday: this.currentDate === todayIso(),
                    isWeekend: wd === 0 || wd === 6,
                    dayLabel: daysShort[wd],
                    monthShort: monthsShort[p.month - 1],
                }];
            }
            return this.weekDays;
        },

        getDayAllDayEvents(iso) {
            return this.filteredEvents.filter((ev) => iso >= ev.startIso && iso <= ev.endIso && ev.allDay);
        },

        getDayTimedBlocks(iso) {
            const minBound = this.startHour * 60;
            const maxBound = this.endHour * 60;
            const totalGridHeight = (this.endHour - this.startHour) * this.hourHeight;
            const raw = this.filteredEvents
                .filter((ev) => ev.timedOnSingleDay && ev.startIso === iso && ev.endMin > minBound && ev.startMin < maxBound)
                .map((ev) => ({
                    ...ev,
                    clampedStart: Math.max(ev.startMin, minBound),
                    clampedEnd: Math.min(ev.endMin, maxBound),
                }))
                .sort((a, b) => a.clampedStart - b.clampedStart || b.clampedEnd - a.clampedEnd);

            const clusters = [];
            let currentCluster = [];
            let clusterMaxEnd = -1;

            raw.forEach((ev) => {
                if (currentCluster.length === 0 || ev.clampedStart < clusterMaxEnd) {
                    currentCluster.push(ev);
                    clusterMaxEnd = Math.max(clusterMaxEnd, ev.clampedEnd);
                } else {
                    clusters.push(currentCluster);
                    currentCluster = [ev];
                    clusterMaxEnd = ev.clampedEnd;
                }
            });
            if (currentCluster.length > 0) clusters.push(currentCluster);

            const positioned = [];
            clusters.forEach((cluster) => {
                const laneEnds = [];
                const placed = cluster.map((ev) => {
                    let laneIndex = laneEnds.findIndex((end) => end <= ev.clampedStart);
                    if (laneIndex === -1) {
                        laneIndex = laneEnds.length;
                        laneEnds.push(ev.clampedEnd);
                    } else {
                        laneEnds[laneIndex] = ev.clampedEnd;
                    }
                    return { ev, laneIndex };
                });

                const laneCount = Math.max(1, laneEnds.length);
                placed.forEach(({ ev, laneIndex }) => {
                    const topPx = ((ev.clampedStart - minBound) / 60) * this.hourHeight;
                    const heightPx = Math.max(22, ((ev.clampedEnd - ev.clampedStart) / 60) * this.hourHeight);
                    const boundedHeight = Math.min(heightPx, Math.max(22, totalGridHeight - topPx));
                    const widthPct = 100 / laneCount;
                    const leftPct = laneIndex * widthPct;
                    positioned.push({
                        ...ev,
                        topPx,
                        heightPx: boundedHeight,
                        styleAttr: `top: ${topPx}px; height: ${boundedHeight}px; left: calc(${leftPct}% + 2px); width: calc(${widthPct}% - 4px);`,
                    });
                });
            });

            return positioned;
        },

        get agendaGroups() {
            const p = parsePlainDateTime(this.currentDate);
            if (!p) return [];
            const monthStart = toIsoDate(p.year, p.month, 1);
            const monthEnd = toIsoDate(p.year, p.month, daysInMonth(p.year, p.month));
            const today = todayIso();
            const days = i18n.days || ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            const monthsShort = i18n.monthsShort || ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

            const byDay = {};
            const totalDays = daysInMonth(p.year, p.month);
            this.filteredEvents.forEach((ev) => {
                if (ev.endIso < monthStart || ev.startIso > monthEnd) return;
                for (let d = 1; d <= totalDays; d += 1) {
                    const iso = toIsoDate(p.year, p.month, d);
                    if (iso >= ev.startIso && iso <= ev.endIso) {
                        if (!byDay[iso]) byDay[iso] = [];
                        byDay[iso].push(ev);
                    }
                }
            });

            return Object.keys(byDay)
                .sort()
                .map((iso) => {
                    const dp = parsePlainDateTime(iso);
                    const wd = getDayOfWeek(iso);
                    return {
                        iso,
                        dayNumber: dp.day,
                        dayName: days[wd] || '',
                        monthShort: monthsShort[dp.month - 1] || '',
                        isToday: iso === today,
                        events: byDay[iso].sort((a, b) => a.startMin - b.startMin),
                    };
                });
        },

        getPeriodBounds() {
            const p = parsePlainDateTime(this.currentDate);
            if (!p) return { start: this.currentDate, end: this.currentDate };
            if (this.currentView === 'day') {
                return { start: this.currentDate, end: this.currentDate };
            }
            if (this.currentView === 'week') {
                const w = this.weekDays;
                return { start: w[0]?.iso || this.currentDate, end: w[6]?.iso || this.currentDate };
            }
            return {
                start: toIsoDate(p.year, p.month, 1),
                end: toIsoDate(p.year, p.month, daysInMonth(p.year, p.month)),
            };
        },

        setView(view) {
            if (!this.views.includes(view) || this.currentView === view) return;
            this.currentView = view;
            const bounds = this.getPeriodBounds();
            this.$el?.dispatchEvent(
                new CustomEvent('vibe:calendar-view-change', {
                    bubbles: true,
                    detail: { view, currentDate: this.currentDate, start: bounds.start, end: bounds.end },
                }),
            );
        },

        navigatePeriod(direction) {
            const step = direction >= 0 ? 1 : -1;
            if (this.currentView === 'day') {
                this.currentDate = addDays(this.currentDate, step);
            } else if (this.currentView === 'week') {
                this.currentDate = addDays(this.currentDate, step * 7);
            } else {
                this.currentDate = addMonths(this.currentDate, step);
            }
            this.focusedDate = this.currentDate;
            this.emitNavigate();
        },

        goToday() {
            this.currentDate = todayIso();
            this.focusedDate = this.currentDate;
            this.emitNavigate();
        },

        emitNavigate() {
            const bounds = this.getPeriodBounds();
            this.$el?.dispatchEvent(
                new CustomEvent('vibe:calendar-navigate', {
                    bubbles: true,
                    detail: {
                        currentDate: this.currentDate,
                        view: this.currentView,
                        start: bounds.start,
                        end: bounds.end,
                    },
                }),
            );
        },

        toggleCategory(key) {
            if (key === '__all__') {
                this.activeCategories = [];
                return;
            }
            if (this.activeCategories.includes(key)) {
                this.activeCategories = this.activeCategories.filter((k) => k !== key);
            } else {
                this.activeCategories = [...this.activeCategories, key];
            }
        },

        handleDateClick(iso, time = null) {
            const dayEvents = this.filteredEvents.filter((ev) => iso >= ev.startIso && iso <= ev.endIso);
            this.$el?.dispatchEvent(
                new CustomEvent('vibe:calendar-date-click', {
                    bubbles: true,
                    detail: { date: iso, time, view: this.currentView, events: dayEvents },
                }),
            );
        },

        handleEventClick(event, iso) {
            const evt = new CustomEvent('vibe:calendar-event-click', {
                bubbles: true,
                cancelable: true,
                detail: { event, date: iso || event.startIso, view: this.currentView },
            });
            const proceed = this.$el ? this.$el.dispatchEvent(evt) : true;
            if (proceed && this.detailModalEnabled) {
                this.overflowDay = null;
                this.activeEvent = event;
                this.openDialog();
            }
        },

        openOverflowDay(cell) {
            this.activeEvent = null;
            this.overflowDay = {
                iso: cell.iso,
                title: (i18n.events_on_day || 'Events on :date').replace(':date', cell.iso),
                events: cell.events,
            };
            this.openDialog();
        },

        openDialog() {
            const dialog = document.getElementById(this.modalId);
            if (!dialog || typeof dialog.showModal !== 'function') return;
            dialog.returnValue = '';
            this.isModalOpen = true;
            if (!dialog.open) {
                dialog.showModal();
            }
        },

        closeDialog() {
            const dialog = document.getElementById(this.modalId);
            this.isModalOpen = false;
            if (dialog && dialog.open) {
                dialog.close();
            }
        },

        onDialogClose() {
            this.isModalOpen = false;
            this.activeEvent = null;
            this.overflowDay = null;
        },

        handleDialogPointerDown(e) {
            this._pointerDownOutside = e.target === e.currentTarget;
        },

        handleDialogPointerUp(e) {
            if (this._pointerDownOutside && e.target === e.currentTarget) {
                this.closeDialog();
            }
            this._pointerDownOutside = false;
        },

        handleGridKeydown(e, iso) {
            let delta = null;
            if (e.key === 'ArrowLeft') delta = -1;
            else if (e.key === 'ArrowRight') delta = 1;
            else if (e.key === 'ArrowUp') delta = -7;
            else if (e.key === 'ArrowDown') delta = 7;
            else if (e.key === 'Home' || e.key === 'End') {
                const p = parsePlainDateTime(iso);
                if (!p) return;
                const targetIso = e.key === 'Home' ? toIsoDate(p.year, p.month, 1) : toIsoDate(p.year, p.month, daysInMonth(p.year, p.month));
                e.preventDefault();
                this.focusGridCell(targetIso);
                return;
            }
            if (delta === null) return;
            e.preventDefault();
            this.focusGridCell(addDays(iso, delta));
        },

        focusGridCell(targetIso) {
            const p = parsePlainDateTime(targetIso);
            const cur = parsePlainDateTime(this.currentDate);
            if (p && cur && (p.year !== cur.year || p.month !== cur.month)) {
                this.currentDate = targetIso;
                this.emitNavigate();
            }
            this.focusedDate = targetIso;
            this.$nextTick(() => {
                const btn = this.$el?.querySelector(`.vibe-calendar-day-btn[aria-label*="${targetIso}"]`);
                if (btn) btn.focus();
            });
        },
    };
}

if (typeof window !== 'undefined') {
    window.vibeCalendar = vibeCalendar;
    if (window.Alpine && typeof window.Alpine.data === 'function') {
        window.Alpine.data('vibeCalendar', vibeCalendar);
    }
    window.dispatchEvent(new CustomEvent('vibe-calendar-ready'));
}

export default vibeCalendar;
