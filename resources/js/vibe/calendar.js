/**
 * Vibe UI - Event & Schedule Calendar Engine (<vibe:calendar>)
 * Location-agnostic plain-date math (zero UTC midnight shift), roving grid navigation,
 * concurrent Week/Day lane overlap solver, and native Top-Layer <dialog> event details.
 */

const COLOR_STYLE_MAP = {
    primary: {
        chip: 'bg-primary/8 text-foreground border-border/70 border-l-primary hover:bg-primary/14',
        block: 'bg-primary/15 border-l-2 border-primary text-foreground hover:bg-primary/22',
        dot: 'bg-primary',
        badge: 'bg-muted/80 text-foreground border border-border/80',
    },
    info: {
        chip: 'bg-info/10 text-foreground border-border/70 border-l-info hover:bg-info/16',
        block: 'bg-info/15 border-l-2 border-info text-foreground hover:bg-info/25',
        dot: 'bg-info',
        badge: 'bg-info/15 text-info border border-info/25',
    },
    success: {
        chip: 'bg-success/10 text-foreground border-border/70 border-l-success hover:bg-success/16',
        block: 'bg-success/15 border-l-2 border-success text-foreground hover:bg-success/25',
        dot: 'bg-success',
        badge: 'bg-success/15 text-success border border-success/25',
    },
    warning: {
        chip: 'bg-warning/10 text-foreground border-border/70 border-l-warning hover:bg-warning/16',
        block: 'bg-warning/15 border-l-2 border-warning text-foreground hover:bg-warning/25',
        dot: 'bg-warning',
        badge: 'bg-warning/15 text-warning border border-warning/25',
    },
    destructive: {
        chip: 'bg-destructive/10 text-foreground border-border/70 border-l-destructive hover:bg-destructive/16',
        block: 'bg-destructive/15 border-l-2 border-destructive text-foreground hover:bg-destructive/25',
        dot: 'bg-destructive',
        badge: 'bg-destructive/15 text-destructive border border-destructive/25',
    },
    secondary: {
        chip: 'bg-secondary/65 text-foreground border-border/70 border-l-muted-foreground hover:bg-secondary/90',
        block: 'bg-secondary border-l-2 border-muted-foreground text-secondary-foreground hover:bg-secondary/80',
        dot: 'bg-muted-foreground',
        badge: 'bg-secondary text-secondary-foreground border border-border',
    },
    violet: {
        chip: 'bg-violet-500/10 text-foreground border-border/70 border-l-violet-500 hover:bg-violet-500/18',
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
        contextMenuEnabled: config.contextMenu !== false,
        categories: Array.isArray(config.categories) ? config.categories : [],
        activeCategories: [],
        searchQuery: '',
        rawEvents: Array.isArray(config.events) ? config.events : [],
        activeEvent: null,
        overflowDay: null,
        formMode: null,
        formError: '',
        eventForm: {
            id: '',
            title: '',
            allDay: false,
            startDate: initialDate,
            startTime: '09:00',
            endDate: initialDate,
            endTime: '10:00',
            category: '',
            color: 'primary',
            location: '',
            description: '',
        },
        ctxMenu: {
            open: false,
            x: 0,
            y: 0,
            targetDate: '',
            targetTime: '',
            targetEvent: null,
            dayEvents: [],
            openedAt: 0,
        },
        isModalOpen: false,
        _pointerDownOutside: false,
        _ctxOpener: null,

        init() {
            this.focusedDate = this.currentDate;
            this.$watch('currentDate', (val) => {
                if (val) this.focusedDate = val;
            });
            this._onGlobalEscape = (e) => {
                if (e.key === 'Escape' && this.ctxMenu.open) {
                    this.closeContextMenu(true);
                }
            };
            this._onGlobalCloseMenu = (e) => {
                if (!this.ctxMenu.open) return;
                if (Date.now() - (this.ctxMenu.openedAt || 0) < 80) return;
                const menuEl = this.$refs?.contextMenu;
                if (menuEl && e?.target instanceof Node && menuEl.contains(e.target)) return;
                this.closeContextMenu();
            };
            this._onGlobalScrollResize = () => {
                if (!this.ctxMenu.open) return;
                if (Date.now() - (this.ctxMenu.openedAt || 0) < 60) return;
                this.closeContextMenu();
            };
            if (typeof window !== 'undefined') {
                document.addEventListener('keydown', this._onGlobalEscape);
                document.addEventListener('pointerdown', this._onGlobalCloseMenu, true);
                window.addEventListener('scroll', this._onGlobalScrollResize, true);
                window.addEventListener('resize', this._onGlobalScrollResize);
            }
        },

        destroy() {
            if (typeof window !== 'undefined') {
                document.removeEventListener('keydown', this._onGlobalEscape);
                document.removeEventListener('pointerdown', this._onGlobalCloseMenu, true);
                window.removeEventListener('scroll', this._onGlobalScrollResize, true);
                window.removeEventListener('resize', this._onGlobalScrollResize);
            }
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

        get monthWeeks() {
            const cells = this.monthCells;
            const boundedMax = Math.max(1, this.maxEventsPerDay || 3);
            const events = this.filteredEvents;
            const weeks = [];

            for (let w = 0; w < cells.length; w += 7) {
                const days = cells.slice(w, w + 7);
                if (days.length < 7) continue;

                const weekStartIso = days[0].iso;
                const weekEndIso = days[6].iso;
                const rawWeekItems = [];

                events.forEach((ev) => {
                    if (ev.endIso < weekStartIso || ev.startIso > weekEndIso) return;
                    let startCol = -1;
                    let endCol = -1;
                    for (let c = 0; c < 7; c += 1) {
                        if (days[c].iso >= ev.startIso && days[c].iso <= ev.endIso) {
                            if (startCol === -1) startCol = c;
                            endCol = c;
                        }
                    }
                    if (startCol !== -1 && endCol !== -1) {
                        rawWeekItems.push({ ev, startCol, endCol, span: endCol - startCol + 1 });
                    }
                });

                rawWeekItems.sort((a, b) => {
                    if (b.span !== a.span) return b.span - a.span;
                    if (b.ev.allDay !== a.ev.allDay) return b.ev.allDay ? 1 : -1;
                    if (a.ev.startMin !== b.ev.startMin) return a.ev.startMin - b.ev.startMin;
                    return a.ev.title.localeCompare(b.ev.title);
                });

                const occupied = Array.from({ length: boundedMax }, () => Array(7).fill(false));
                const placedPerCol = Array(7).fill(0);
                const maxSlotPerCol = Array(7).fill(0);
                const segments = [];

                rawWeekItems.forEach((item) => {
                    let chosenSlot = -1;
                    for (let slot = 0; slot < boundedMax; slot += 1) {
                        let fits = true;
                        for (let c = item.startCol; c <= item.endCol; c += 1) {
                            if (occupied[slot][c]) {
                                fits = false;
                                break;
                            }
                        }
                        if (fits) {
                            chosenSlot = slot;
                            break;
                        }
                    }

                    if (chosenSlot === -1) return;

                    for (let c = item.startCol; c <= item.endCol; c += 1) {
                        occupied[chosenSlot][c] = true;
                        placedPerCol[c] += 1;
                        maxSlotPerCol[c] = Math.max(maxSlotPerCol[c], chosenSlot + 1);
                    }

                    const continuesBefore = item.ev.startIso < weekStartIso;
                    const continuesAfter = item.ev.endIso > weekEndIso;
                    let radiusClass = 'rounded-md';
                    if (continuesBefore && continuesAfter) {
                        radiusClass = 'rounded-none border-x-0 -mx-1 px-2.5';
                    } else if (continuesBefore) {
                        radiusClass = 'rounded-l-none rounded-r-md border-l-0 -ml-1 pl-2.5';
                    } else if (continuesAfter) {
                        radiusClass = 'rounded-l-md rounded-r-none border-r-0 -mr-1 pr-2.5';
                    }

                    segments.push({
                        key: `${item.ev.id ?? item.ev.title}-${weekStartIso}-${item.startCol}`,
                        event: item.ev,
                        anchorIso: days[item.startCol].iso,
                        startCol: item.startCol,
                        span: item.span,
                        slot: chosenSlot,
                        continuesBefore,
                        continuesAfter,
                        radiusClass,
                        gridStyle: `grid-column: ${item.startCol + 1} / span ${item.span}; grid-row: ${chosenSlot + 1};`,
                    });
                });

                const overflows = [];
                for (let c = 0; c < 7; c += 1) {
                    const hiddenCount = Math.max(0, days[c].events.length - placedPerCol[c]);
                    if (hiddenCount > 0) {
                        overflows.push({
                            iso: days[c].iso,
                            cell: days[c],
                            col: c,
                            gridStyle: `grid-column: ${c + 1} / span 1; grid-row: ${maxSlotPerCol[c] + 1};`,
                            label: (i18n.more_events || '+:count more').replace(':count', String(hiddenCount)),
                        });
                    }
                }

                weeks.push({ weekStartIso, days, segments, overflows });
            }

            return weeks;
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
            this.formMode = null;
            this.overflowDay = {
                iso: cell.iso,
                title: (i18n.events_on_day || 'Events on :date').replace(':date', cell.iso),
                events: cell.events,
            };
            this.openDialog();
        },

        openContextMenu(e, payload = {}) {
            if (!this.contextMenuEnabled) return;
            const rect = e?.currentTarget?.getBoundingClientRect?.();
            const rawX = typeof e?.clientX === 'number' && e.clientX > 0 ? e.clientX : rect ? rect.left + 12 : 24;
            const rawY = typeof e?.clientY === 'number' && e.clientY > 0 ? e.clientY : rect ? rect.bottom + 4 : 24;
            const vw = typeof window !== 'undefined' ? window.innerWidth : 1024;
            const vh = typeof window !== 'undefined' ? window.innerHeight : 768;

            const isKeyboardOpen = Boolean(e && e.type === 'keydown');
            this._ctxOpener = isKeyboardOpen ? (e.currentTarget || null) : null;

            this.ctxMenu = {
                open: true,
                x: Math.max(8, Math.min(rawX, vw - 224)),
                y: Math.max(8, Math.min(rawY, vh - 210)),
                targetDate: payload.date || payload.event?.startIso || this.currentDate,
                targetTime: payload.time || '',
                targetEvent: payload.event || null,
                dayEvents: Array.isArray(payload.dayEvents) ? payload.dayEvents : [],
                openedAt: Date.now(),
            };

            this.$nextTick(() => {
                const menuEl = this.$refs?.contextMenu;
                if (!menuEl || typeof menuEl.getBoundingClientRect !== 'function') return;
                const box = menuEl.getBoundingClientRect();
                let nextX = rawX;
                let nextY = rawY;
                if (nextX + box.width > vw - 8) nextX = Math.max(8, rawX - box.width);
                if (nextY + box.height > vh - 8) nextY = Math.max(8, rawY - box.height);
                this.ctxMenu.x = nextX;
                this.ctxMenu.y = nextY;

                const firstBtn = menuEl.querySelector('button:not([disabled])');
                if (firstBtn && (!e || e.type === 'keydown')) {
                    firstBtn.focus();
                }
            });
        },

        closeContextMenu(restoreFocus = false) {
            this.ctxMenu.open = false;
            if (restoreFocus && this._ctxOpener && typeof this._ctxOpener.focus === 'function') {
                this._ctxOpener.focus();
            }
            this._ctxOpener = null;
        },

        handleMenuKeydown(e) {
            if (e.key === 'Escape') {
                e.preventDefault();
                this.closeContextMenu(true);
                return;
            }
            if (typeof HTMLElement !== 'undefined' && 'focusGroup' in HTMLElement.prototype) return;
            if (!['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(e.key)) return;
            const container = this.$refs?.contextMenu;
            if (!container) return;
            const items = Array.from(container.querySelectorAll('button:not([disabled])'));
            if (items.length === 0) return;
            const idx = items.indexOf(document.activeElement);
            let nextIdx = 0;
            if (e.key === 'ArrowDown') nextIdx = idx >= 0 ? (idx + 1) % items.length : 0;
            else if (e.key === 'ArrowUp') nextIdx = idx >= 0 ? (idx - 1 + items.length) % items.length : items.length - 1;
            else if (e.key === 'Home') nextIdx = 0;
            else if (e.key === 'End') nextIdx = items.length - 1;
            e.preventDefault();
            items[nextIdx]?.focus();
        },

        handleViewToolbarKeydown(e) {
            if (typeof HTMLElement !== 'undefined' && 'focusGroup' in HTMLElement.prototype) return;
            if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(e.key)) return;
            const container = e.currentTarget;
            if (!container) return;
            const buttons = Array.from(container.querySelectorAll('button:not([disabled])'));
            if (buttons.length === 0) return;
            const idx = buttons.indexOf(document.activeElement);
            if (idx === -1) return;
            let nextIdx = idx;
            if (e.key === 'ArrowRight') nextIdx = (idx + 1) % buttons.length;
            else if (e.key === 'ArrowLeft') nextIdx = (idx - 1 + buttons.length) % buttons.length;
            else if (e.key === 'Home') nextIdx = 0;
            else if (e.key === 'End') nextIdx = buttons.length - 1;
            e.preventDefault();
            buttons[nextIdx]?.focus();
        },

        openCreateEventModal(date, time = '') {
            this.closeContextMenu();
            const targetIso = date || this.currentDate;
            const startClock = time || '09:00';
            const parsedClock = /^(\d{2}):(\d{2})$/.exec(startClock);
            const endHour = parsedClock ? Math.min(23, Number(parsedClock[1]) + 1) : 10;
            const endClock = `${pad2(endHour)}:${parsedClock ? parsedClock[2] : '00'}`;
            const defaultCat = this.categories[0]?.key || '';

            this.activeEvent = null;
            this.overflowDay = null;
            this.formMode = 'create';
            this.formError = '';
            this.eventForm = {
                id: '',
                title: '',
                allDay: false,
                startDate: targetIso,
                startTime: startClock,
                endDate: targetIso,
                endTime: endClock,
                category: defaultCat,
                color: this.categories[0]?.color || 'primary',
                location: '',
                description: '',
            };
            this.openDialog();
            this.$nextTick(() => {
                this.$refs?.eventTitleInput?.focus?.();
            });
        },

        openEditEventModal(event) {
            if (!event) return;
            this.closeContextMenu();
            const isAllDay = Boolean(event.allDay) && !event.timedOnSingleDay;
            const startClock = event.startTimeText || '09:00';
            const endClock = event.timedOnSingleDay ? formatMinutes(event.endMin) : '10:00';

            this.activeEvent = null;
            this.overflowDay = null;
            this.formMode = 'edit';
            this.formError = '';
            this.eventForm = {
                id: String(event.id ?? ''),
                title: String(event.title || ''),
                allDay: isAllDay,
                startDate: event.startIso || this.currentDate,
                startTime: startClock,
                endDate: event.endIso || event.startIso || this.currentDate,
                endTime: endClock,
                category: event.category || '',
                color: event.color || 'primary',
                location: event.location || '',
                description: event.description || '',
            };
            this.openDialog();
            this.$nextTick(() => {
                this.$refs?.eventTitleInput?.focus?.();
            });
        },

        submitEventForm() {
            const title = String(this.eventForm.title || '').trim();
            if (!title) {
                this.formError = i18n.form?.title_required || 'Please enter an event title.';
                this.$refs?.eventTitleInput?.focus?.();
                return;
            }
            const startIso = this.eventForm.startDate || this.currentDate;
            const endIsoRaw = this.eventForm.endDate || startIso;
            const endIso = endIsoRaw >= startIso ? endIsoRaw : startIso;
            const allDay = Boolean(this.eventForm.allDay);
            const startStr = allDay ? startIso : `${startIso}T${this.eventForm.startTime || '09:00'}`;
            const endStr = allDay ? endIso : `${endIso}T${this.eventForm.endTime || '10:00'}`;
            const chosenCat = this.categoryMap[this.eventForm.category] || null;
            const nextColor = chosenCat?.color || this.eventForm.color || 'primary';

            if (this.formMode === 'edit' && this.eventForm.id !== '') {
                const idx = this.rawEvents.findIndex((item, i) => String(item.id ?? `evt-${i}`) === String(this.eventForm.id));
                const previous = idx >= 0 ? this.rawEvents[idx] : null;
                const updated = {
                    ...(previous || {}),
                    id: previous?.id ?? this.eventForm.id,
                    title,
                    start: startStr,
                    end: endStr,
                    allDay,
                    category: this.eventForm.category || undefined,
                    color: chosenCat ? undefined : nextColor,
                    location: String(this.eventForm.location || '').trim() || undefined,
                    description: String(this.eventForm.description || '').trim() || undefined,
                };

                const nextList = [...this.rawEvents];
                if (idx >= 0) nextList[idx] = updated;
                else nextList.push(updated);

                const evt = new CustomEvent('vibe:calendar-event-update', {
                    bubbles: true,
                    cancelable: true,
                    detail: { event: updated, previousEvent: previous, events: nextList },
                });
                const proceed = this.$el ? this.$el.dispatchEvent(evt) : true;
                if (proceed) {
                    this.rawEvents = nextList;
                    this.closeDialog();
                }
                return;
            }

            const newId = `evt-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`;
            const created = {
                id: newId,
                title,
                start: startStr,
                end: endStr,
                allDay,
                category: this.eventForm.category || undefined,
                color: chosenCat ? undefined : nextColor,
                location: String(this.eventForm.location || '').trim() || undefined,
                description: String(this.eventForm.description || '').trim() || undefined,
            };
            const nextList = [...this.rawEvents, created];
            const evt = new CustomEvent('vibe:calendar-event-create', {
                bubbles: true,
                cancelable: true,
                detail: { event: created, date: startIso, events: nextList },
            });
            const proceed = this.$el ? this.$el.dispatchEvent(evt) : true;
            if (proceed) {
                this.rawEvents = nextList;
                this.closeDialog();
            }
        },

        deleteCalendarEvent(event) {
            if (!event) return;
            this.closeContextMenu();
            const targetId = String(event.id ?? '');
            const nextList = this.rawEvents.filter((item, i) => String(item.id ?? `evt-${i}`) !== targetId);
            const evt = new CustomEvent('vibe:calendar-event-delete', {
                bubbles: true,
                cancelable: true,
                detail: { event, events: nextList },
            });
            const proceed = this.$el ? this.$el.dispatchEvent(evt) : true;
            if (proceed) {
                this.rawEvents = nextList;
                this.closeDialog();
            }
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
            this.formMode = null;
            this.formError = '';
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
