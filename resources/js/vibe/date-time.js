import { positionFloatingPopover, resetFloatingPopover } from './core';

/**
 * Vibe UI - Interactive Date & Time Picker Component for Alpine.js
 * Supports single date, datetime, date range, datetime range, time only, multiple dates,
 * fast-jump month/year navigation, quick presets, event markers, and dual form outputs.
 */

export function vibeDateTime(config = {}) {
    return {
        id: config.id || 'vibe-dt-' + Math.random().toString(36).substring(2, 9),
        mode: config.mode || 'single', // 'single', 'datetime', 'range', 'datetime-range', 'time', 'time-range', 'multiple', 'month'
        locale: config.locale || 'id', // 'id', 'en'
        firstDayOfWeek: config.firstDayOfWeek !== undefined ? parseInt(config.firstDayOfWeek, 10) : 1, // 1 = Monday, 0 = Sunday
        time24: config.time24 !== undefined ? Boolean(config.time24) : true,
        minuteStep: parseInt(config.minuteStep || 1, 10),
        secondStep: parseInt(config.secondStep || 1, 10),
        showSeconds: Boolean(config.showSeconds),
        minDate: config.minDate || null,
        maxDate: config.maxDate || null,
        minRange: (config.minRange !== null && config.minRange !== undefined) ? parseInt(config.minRange, 10) : null,
        maxRange: (config.maxRange !== null && config.maxRange !== undefined) ? parseInt(config.maxRange, 10) : null,
        disabledDates: Array.isArray(config.disabledDates) ? config.disabledDates : [],
        disabledDaysOfWeek: Array.isArray(config.disabledDaysOfWeek) ? config.disabledDaysOfWeek.map(Number) : [],
        markers: typeof config.markers === 'object' && config.markers !== null ? config.markers : {},
        inline: Boolean(config.inline),
        clearable: config.clearable !== undefined ? Boolean(config.clearable) : true,
        disabled: Boolean(config.disabled),
        readonly: Boolean(config.readonly),
        dualMonth: Boolean(config.dualMonth),
        startName: config.startName || null,
        endName: config.endName || null,
        format: config.format || '',
        displayFormat: config.displayFormat || '',
        presets: config.presets !== undefined ? config.presets : false,
        activePreset: null,
        wireModelName: config.wireModelName || null,
        isWireLive: Boolean(config.isWireLive),
        value: config.value !== undefined ? config.value : null,

        // UI State
        isOpen: false,
        openUp: false,
        elevatedAncestors: [],
        viewMode: config.mode === 'month' ? 'months' : (config.mode === 'year' ? 'years' : 'days'), // 'days', 'months', 'years'
        currentMonth: new Date().getMonth(),
        currentYear: new Date().getFullYear(),
        yearsStart: Math.floor(new Date().getFullYear() / 12) * 12,

        // Selection State
        selectedDate: null,       // Date object or null (single, datetime)
        rangeStart: null,         // Date object or null (range, datetime-range)
        rangeEnd: null,           // Date object or null (range, datetime-range)
        hoverDate: null,          // Date object (range hover preview)
        multipleDates: [],        // Array of Date objects
        
        // Time State (for single datetime or time-only)
        time: {
            hours: 12,
            minutes: 0,
            seconds: 0,
            period: 'AM'
        },
        // Range End Time State (for datetime-range)
        endTime: {
            hours: 12,
            minutes: 0,
            seconds: 0,
            period: 'PM'
        },

        // Text input representation
        inputText: '',
        inputStartText: '',
        inputEndText: '',

        // Localization Dictionary supplied from Laravel lang/id or lang/en/vibe/date-time.php
        dict: (config.i18n && typeof config.i18n === 'object' && Object.keys(config.i18n).length > 0)
            ? config.i18n
            : (typeof window !== 'undefined' && window.VibeDateTimeI18n && config.locale && window.VibeDateTimeI18n[config.locale])
                ? window.VibeDateTimeI18n[config.locale]
                : {
                months: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
                monthsShort: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                days: ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
                daysShort: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
                daysMin: ['Mg', 'Sn', 'Sl', 'Rb', 'Km', 'Jm', 'Sb'],
                presets: {
                    today: 'Hari Ini',
                    yesterday: 'Kemarin',
                    thisWeek: 'Minggu Ini',
                    lastWeek: 'Minggu Lalu',
                    last7Days: '7 Hari Terakhir',
                    last14Days: '14 Hari Terakhir',
                    last30Days: '30 Hari Terakhir',
                    thisMonth: 'Bulan Ini',
                    lastMonth: 'Bulan Lalu',
                    last3Months: '3 Bulan Terakhir',
                    last6Months: '6 Bulan Terakhir',
                    thisQuarter: 'Kuartal Ini',
                    lastQuarter: 'Kuartal Lalu',
                    thisYear: 'Tahun Ini',
                    lastYear: 'Tahun Lalu',
                    yearToDate: 'Tahun Berjalan (YTD)',
                    tomorrow: 'Besok',
                    next7Days: '7 Hari Mendatang',
                    next14Days: '14 Hari Mendatang',
                    next30Days: '30 Hari Mendatang',
                    nextMonth: 'Bulan Depan',
                    nextYear: 'Tahun Depan',
                },
                daysCountLabel: 'hari',
                dayCountLabel: 'hari',
                rangeDuration: ':count hari',
                timeLabels: {
                    time: 'Waktu',
                    hours: 'Jam',
                    minutes: 'Menit',
                    seconds: 'Detik',
                    startTime: 'Waktu Mulai',
                    endTime: 'Waktu Selesai',
                    now: 'Sekarang',
                    decrementHours: 'Kurangi jam',
                    incrementHours: 'Tambah jam',
                    decrementMinutes: 'Kurangi menit',
                    incrementMinutes: 'Tambah menit',
                    decrementSeconds: 'Kurangi detik',
                    incrementSeconds: 'Tambah detik'
                },
                previous: 'Sebelumnya',
                next: 'Berikutnya',
                clear: 'Bersihkan',
                apply: 'Terapkan',
                selectDate: 'Pilih Tanggal',
                selectTime: 'Pilih Jam',
                selectMonth: 'Pilih Bulan',
                selectYear: 'Pilih Tahun',
                multipleSelected: ':count tanggal terpilih'
            },

        init() {
            if (this.inline) {
                this.isOpen = true;
            }

            // Initialize default time
            const now = new Date();
            this.time.hours = this.time24 ? now.getHours() : ((now.getHours() % 12) || 12);
            this.time.minutes = Math.floor(now.getMinutes() / this.minuteStep) * this.minuteStep;
            this.time.period = now.getHours() >= 12 ? 'PM' : 'AM';

            this.endTime.hours = this.time24 ? Math.min(23, now.getHours() + 1) : (((now.getHours() + 1) % 12) || 12);
            this.endTime.minutes = this.time.minutes;
            this.endTime.period = (now.getHours() + 1) >= 12 ? 'PM' : 'AM';

            // Watch for value changes (from Livewire, external Alpine data, or reset)
            this.$watch('value', (newVal) => {
                if (newVal === this.formValue) return;
                this.setValue(newVal, true);
            });

            // Parse initial value if provided (either from entangled this.value or config.value)
            const initialVal = (this.value !== undefined && this.value !== null && this.value !== '')
                ? this.value
                : config.value;
            this.parseInitialValue(initialVal);

            if (this.selectedDate) {
                this.currentMonth = this.selectedDate.getMonth();
                this.currentYear = this.selectedDate.getFullYear();
            } else if (this.rangeStart) {
                this.currentMonth = this.rangeStart.getMonth();
                this.currentYear = this.rangeStart.getFullYear();
            } else if (this.minDate) {
                const minD = this.parseDateBound(this.minDate, false);
                if (minD && minD > new Date()) {
                    this.currentMonth = minD.getMonth();
                    this.currentYear = minD.getFullYear();
                }
            }
            this.yearsStart = Math.floor(this.currentYear / 12) * 12;

            this.updateInputDisplay();

            // Ensure this.value is synced if initial formValue was present
            if (this.wireModelName && this.formValue && !this.value) {
                this.value = this.formValue;
            }

            // Watch for open state changes
            this.$watch('isOpen', (val) => {
                if (val && !this.inline) {
                    this.elevateAncestors();
                    this.$nextTick(() => this.adjustPosition());
                } else if (!val && !this.inline) {
                    this.restoreAncestors();
                    resetFloatingPopover(this.$refs?.popover);
                }
            });
        },

        destroy() {
            this.restoreAncestors();
            resetFloatingPopover(this.$refs?.popover);
        },

        parseInitialValue(val) {
            if (!val) return;

            try {
                if (this.mode === 'single' || this.mode === 'datetime') {
                    const parsed = this.parseDateString(val);
                    if (parsed) {
                        this.selectedDate = parsed;
                        if (this.mode === 'datetime') {
                            this.time.hours = this.time24 ? parsed.getHours() : ((parsed.getHours() % 12) || 12);
                            this.time.minutes = parsed.getMinutes();
                            this.time.seconds = parsed.getSeconds();
                            this.time.period = parsed.getHours() >= 12 ? 'PM' : 'AM';
                        }
                    }
                } else if (this.mode === 'range' || this.mode === 'datetime-range') {
                    if (Array.isArray(val) && val.length >= 2) {
                        this.rangeStart = this.parseDateString(val[0]);
                        this.rangeEnd = this.parseDateString(val[1]);
                    } else if (typeof val === 'string' && (val.includes(' to ') || val.includes(' - '))) {
                        const separator = val.includes(' to ') ? ' to ' : ' - ';
                        const parts = val.split(separator);
                        this.rangeStart = this.parseDateString(parts[0].trim());
                        this.rangeEnd = this.parseDateString(parts[1].trim());
                    } else if (typeof val === 'string' && val.trim() !== '') {
                        const single = this.parseDateString(val.trim());
                        if (single) {
                            this.rangeStart = single;
                            this.rangeEnd = single;
                        }
                    }
                    if (this.mode === 'datetime-range') {
                        if (this.rangeStart) {
                            this.time.hours = this.time24 ? this.rangeStart.getHours() : ((this.rangeStart.getHours() % 12) || 12);
                            this.time.minutes = this.rangeStart.getMinutes();
                            this.time.seconds = this.rangeStart.getSeconds();
                            this.time.period = this.rangeStart.getHours() >= 12 ? 'PM' : 'AM';
                        }
                        if (this.rangeEnd) {
                            this.endTime.hours = this.time24 ? this.rangeEnd.getHours() : ((this.rangeEnd.getHours() % 12) || 12);
                            this.endTime.minutes = this.rangeEnd.getMinutes();
                            this.endTime.seconds = this.rangeEnd.getSeconds();
                            this.endTime.period = this.rangeEnd.getHours() >= 12 ? 'PM' : 'AM';
                        }
                    }
                } else if (this.mode === 'month') {
                    const parsed = this.parseDateString(val);
                    if (parsed) {
                        this.selectedDate = new Date(parsed.getFullYear(), parsed.getMonth(), 1);
                    }
                } else if (this.mode === 'multiple' && Array.isArray(val)) {
                    this.multipleDates = val.map(d => this.parseDateString(d)).filter(Boolean);
                } else if (this.mode === 'time') {
                    this.parseTimeString(val, 'start');
                } else if (this.mode === 'time-range') {
                    if (Array.isArray(val) && val.length >= 2) {
                        this.parseTimeString(val[0], 'start');
                        this.parseTimeString(val[1], 'end');
                    } else if (typeof val === 'string' && (val.includes(' to ') || val.includes(' - ') || val.includes(' — '))) {
                        const separator = val.includes(' to ') ? ' to ' : (val.includes(' — ') ? ' — ' : ' - ');
                        const parts = val.split(separator);
                        this.parseTimeString(parts[0].trim(), 'start');
                        this.parseTimeString(parts[1].trim(), 'end');
                    }
                }
            } catch (e) {
                console.warn('VibeDateTime: Error parsing initial value', e);
            }
        },

        parseDateString(str) {
            if (!str) return null;
            if (str instanceof Date) return isNaN(str.getTime()) ? null : str;
            if (typeof str === 'string') {
                const s = str.trim();
                const ymMatch = s.match(/^(\d{4})-(\d{1,2})$/);
                if (ymMatch) {
                    return new Date(parseInt(ymMatch[1], 10), parseInt(ymMatch[2], 10) - 1, 1);
                }
                const ymdMatch = s.match(/^(\d{4})-(\d{1,2})-(\d{1,2})(?:[ T](\d{1,2}):(\d{1,2})(?::(\d{1,2}))?)?/);
                if (ymdMatch) {
                    const year = parseInt(ymdMatch[1], 10);
                    const month = parseInt(ymdMatch[2], 10) - 1;
                    const day = parseInt(ymdMatch[3], 10);
                    const hours = ymdMatch[4] ? parseInt(ymdMatch[4], 10) : 0;
                    const minutes = ymdMatch[5] ? parseInt(ymdMatch[5], 10) : 0;
                    const seconds = ymdMatch[6] ? parseInt(ymdMatch[6], 10) : 0;
                    return new Date(year, month, day, hours, minutes, seconds);
                }
                const d = new Date(s);
                return isNaN(d.getTime()) ? null : d;
            }
            return null;
        },

        parseTimeString(str, target = 'start') {
            if (!str || typeof str !== 'string') return;
            const timeObj = target === 'end' ? this.endTime : this.time;
            const parts = str.trim().split(':');
            if (parts.length >= 2) {
                let h = parseInt(parts[0], 10);
                let m = parseInt(parts[1], 10);
                let s = parts[2] ? parseInt(parts[2], 10) : 0;
                let period = 'AM';

                if (str.toLowerCase().includes('pm')) {
                    period = 'PM';
                } else if (str.toLowerCase().includes('am')) {
                    period = 'AM';
                }

                timeObj.hours = isNaN(h) ? 12 : h;
                timeObj.minutes = isNaN(m) ? 0 : m;
                timeObj.seconds = isNaN(s) ? 0 : s;
                timeObj.period = period;
            }
        },

        // --- Navigation ---
        canPrevMonth() {
            if (!this.minDate) return true;
            const minD = this.parseDateBound(this.minDate, false);
            if (!minD) return true;
            const prevMonthEnd = new Date(this.currentYear, this.currentMonth, 0, 23, 59, 59, 999);
            return prevMonthEnd >= minD;
        },

        canNextMonth() {
            if (!this.maxDate) return true;
            const maxD = this.parseDateBound(this.maxDate, true);
            if (!maxD) return true;
            const nextMonthStart = new Date(this.currentYear, this.currentMonth + 1, 1, 0, 0, 0, 0);
            return nextMonthStart <= maxD;
        },

        prevMonth() {
            if (!this.canPrevMonth()) return;
            if (this.currentMonth === 0) {
                this.currentMonth = 11;
                this.currentYear--;
            } else {
                this.currentMonth--;
            }
            this.yearsStart = Math.floor(this.currentYear / 12) * 12;
        },

        nextMonth() {
            if (!this.canNextMonth()) return;
            if (this.currentMonth === 11) {
                this.currentMonth = 0;
                this.currentYear++;
            } else {
                this.currentMonth++;
            }
            this.yearsStart = Math.floor(this.currentYear / 12) * 12;
        },

        prevDecade() {
            this.yearsStart -= 12;
        },

        nextDecade() {
            this.yearsStart += 12;
        },

        setYear(year) {
            if (this.disabled || this.readonly || this.isYearDisabled(year)) return;
            this.currentYear = year;
            this.viewMode = 'months';
        },

        setMonth(monthIndex) {
            if (this.disabled || this.readonly || this.isMonthDisabled(monthIndex)) return;
            this.currentMonth = monthIndex;
            if (this.mode === 'month') {
                this.selectedDate = new Date(this.currentYear, monthIndex, 1);
                this.updateInputDisplay();
                this.dispatchChange();
                if (!this.inline) {
                    this.close(true);
                }
                return;
            }
            this.viewMode = 'days';
        },

        toggle() {
            if (this.disabled || this.readonly) return;
            this.isOpen = !this.isOpen;
        },

        close(restoreFocus = false) {
            if (this.inline) return;
            this.isOpen = false;
            if (restoreFocus) {
                this.$nextTick(() => {
                    this.$refs?.triggerInput?.focus();
                });
            }
        },

        onCalendarKeydown(e, date) {
            if (this.disabled || this.readonly || !date) return;
            const key = e.key;
            let deltaDays = 0;
            if (key === 'ArrowLeft') deltaDays = -1;
            else if (key === 'ArrowRight') deltaDays = 1;
            else if (key === 'ArrowUp') deltaDays = -7;
            else if (key === 'ArrowDown') deltaDays = 7;
            else if (key === 'Home') deltaDays = -(date.getDate() - 1);
            else if (key === 'End') {
                const lastDay = new Date(date.getFullYear(), date.getMonth() + 1, 0).getDate();
                deltaDays = lastDay - date.getDate();
            } else if (key === 'PageUp') {
                const target = new Date(date.getFullYear(), date.getMonth() - (e.shiftKey ? 12 : 1), date.getDate());
                this.focusCalendarDate(target);
                e.preventDefault();
                return;
            } else if (key === 'PageDown') {
                const target = new Date(date.getFullYear(), date.getMonth() + (e.shiftKey ? 12 : 1), date.getDate());
                this.focusCalendarDate(target);
                e.preventDefault();
                return;
            } else {
                return;
            }
            e.preventDefault();
            const target = new Date(date.getFullYear(), date.getMonth(), date.getDate() + deltaDays);
            this.focusCalendarDate(target);
        },

        focusCalendarDate(target) {
            this.currentMonth = target.getMonth();
            this.currentYear = target.getFullYear();
            this.yearsStart = Math.floor(this.currentYear / 12) * 12;
            const iso = this.formatDateISO(target);
            this.$nextTick(() => {
                const btn = this.$refs?.popover?.querySelector?.(`button[data-vibe-date="${iso}"]`);
                if (btn && !btn.disabled) {
                    btn.focus();
                }
            });
        },

        toggleViewMode(mode) {
            if (this.viewMode === mode) {
                this.viewMode = 'days';
            } else {
                this.viewMode = mode;
                if (mode === 'years') {
                    this.yearsStart = Math.floor(this.currentYear / 12) * 12;
                }
            }
        },

        // --- Presets & Range Helpers ---
        get availablePresets() {
            if (!this.presets) return [];

            const defaultKeys = [
                'today', 'yesterday',
                'thisWeek', 'lastWeek',
                'last7Days', 'last14Days', 'last30Days',
                'thisMonth', 'lastMonth', 'last3Months',
                'thisQuarter', 'lastQuarter',
                'thisYear', 'lastYear', 'yearToDate'
            ];

            const keys = Array.isArray(this.presets) ? this.presets : defaultKeys;

            return keys.map(key => {
                return {
                    key: key,
                    label: this.dict?.presets?.[key] || key
                };
            }).filter(p => Boolean(p.label));
        },

        get rangeDaysCount() {
            if (!this.rangeStart || !this.rangeEnd) return 0;
            const s = new Date(this.rangeStart.getFullYear(), this.rangeStart.getMonth(), this.rangeStart.getDate());
            const e = new Date(this.rangeEnd.getFullYear(), this.rangeEnd.getMonth(), this.rangeEnd.getDate());
            const diff = Math.abs(e.getTime() - s.getTime());
            return Math.round(diff / (1000 * 60 * 60 * 24)) + 1;
        },

        // --- Calendar Day Generation ---
        get weekDayNames() {
            const days = [...this.dict.daysShort];
            if (this.firstDayOfWeek === 1) {
                const sunday = days.shift();
                days.push(sunday);
            }
            return days;
        },

        getMonthDays(year = this.currentYear, month = this.currentMonth) {
            const firstDayOfMonth = new Date(year, month, 1);
            const lastDayOfMonth = new Date(year, month + 1, 0);
            const daysInMonth = lastDayOfMonth.getDate();

            let startingDay = firstDayOfMonth.getDay();
            if (this.firstDayOfWeek === 1) {
                startingDay = startingDay === 0 ? 6 : startingDay - 1;
            }

            const days = [];

            // Previous month padding
            const prevMonthLastDay = new Date(year, month, 0).getDate();
            for (let i = startingDay - 1; i >= 0; i--) {
                const date = new Date(year, month - 1, prevMonthLastDay - i);
                days.push({
                    date,
                    dayNumber: date.getDate(),
                    isCurrentMonth: false,
                    isToday: this.isSameDay(date, new Date()),
                    isSelected: this.isDateSelected(date),
                    isInRange: this.isDateInRange(date),
                    isRangeStart: this.isRangeStart(date),
                    isRangeEnd: this.isRangeEnd(date),
                    isDisabled: this.isDateDisabled(date),
                    marker: this.getDateMarker(date)
                });
            }

            // Current month days
            for (let i = 1; i <= daysInMonth; i++) {
                const date = new Date(year, month, i);
                days.push({
                    date,
                    dayNumber: i,
                    isCurrentMonth: true,
                    isToday: this.isSameDay(date, new Date()),
                    isSelected: this.isDateSelected(date),
                    isInRange: this.isDateInRange(date),
                    isRangeStart: this.isRangeStart(date),
                    isRangeEnd: this.isRangeEnd(date),
                    isDisabled: this.isDateDisabled(date),
                    marker: this.getDateMarker(date)
                });
            }

            // Next month padding to fill a 6-row grid (42 cells) or 35 cells
            const totalCells = days.length <= 35 ? 35 : 42;
            const remainingDays = totalCells - days.length;
            for (let i = 1; i <= remainingDays; i++) {
                const date = new Date(year, month + 1, i);
                days.push({
                    date,
                    dayNumber: i,
                    isCurrentMonth: false,
                    isToday: this.isSameDay(date, new Date()),
                    isSelected: this.isDateSelected(date),
                    isInRange: this.isDateInRange(date),
                    isRangeStart: this.isRangeStart(date),
                    isRangeEnd: this.isRangeEnd(date),
                    isDisabled: this.isDateDisabled(date),
                    marker: this.getDateMarker(date)
                });
            }

            return days;
        },

        get secondMonthDays() {
            let m = this.currentMonth + 1;
            let y = this.currentYear;
            if (m > 11) {
                m = 0;
                y++;
            }
            return this.getMonthDays(y, m);
        },

        get secondMonthLabel() {
            let m = this.currentMonth + 1;
            let y = this.currentYear;
            if (m > 11) {
                m = 0;
                y++;
            }
            return this.dict.months[m] + ' ' + y;
        },

        get yearsList() {
            const list = [];
            for (let i = 0; i < 12; i++) {
                list.push(this.yearsStart + i);
            }
            return list;
        },

        // --- Date Selection Handlers ---
        selectDay(dayObj) {
            if (this.disabled || this.readonly || dayObj.isDisabled) return;
            this.activePreset = null;
            const date = dayObj.date;

            if (this.mode === 'single' || this.mode === 'datetime') {
                this.selectedDate = new Date(date.getFullYear(), date.getMonth(), date.getDate());
                if (this.mode === 'datetime') {
                    this.applyTime(this.selectedDate, this.time);
                }
                this.updateInputDisplay();
                this.dispatchChange();
                if (this.mode === 'single' && !this.inline) {
                    this.isOpen = false;
                }
            } else if (this.mode === 'range' || this.mode === 'datetime-range') {
                if (!this.rangeStart || (this.rangeStart && this.rangeEnd)) {
                    // Start new range
                    this.rangeStart = new Date(date.getFullYear(), date.getMonth(), date.getDate());
                    if (this.mode === 'datetime-range') {
                        this.applyTime(this.rangeStart, this.time);
                    }
                    this.rangeEnd = null;
                    this.hoverDate = null;
                } else if (this.rangeStart && !this.rangeEnd) {
                    if (this.isSameDay(date, this.rangeStart)) {
                        if (this.minRange && this.minRange > 1) {
                            this.rangeStart = new Date(date.getFullYear(), date.getMonth(), date.getDate());
                            this.rangeEnd = null;
                            this.hoverDate = null;
                            return;
                        }
                    }

                    // Complete range
                    let end = new Date(date.getFullYear(), date.getMonth(), date.getDate());
                    if (this.mode === 'datetime-range') {
                        this.applyTime(end, this.endTime);
                    }

                    if (end < this.rangeStart) {
                        this.rangeEnd = this.rangeStart;
                        this.rangeStart = end;
                    } else {
                        this.rangeEnd = end;
                    }
                    this.hoverDate = null;
                    this.updateInputDisplay();
                    this.dispatchChange();
                    if (this.mode === 'range' && !this.inline) {
                        this.isOpen = false;
                    }
                }
            } else if (this.mode === 'multiple') {
                const existingIdx = this.multipleDates.findIndex(d => this.isSameDay(d, date));
                if (existingIdx > -1) {
                    this.multipleDates.splice(existingIdx, 1);
                } else {
                    this.multipleDates.push(new Date(date.getFullYear(), date.getMonth(), date.getDate()));
                    this.multipleDates.sort((a, b) => a - b);
                }
                this.updateInputDisplay();
                this.dispatchChange();
            } else if (this.mode === 'month') {
                this.selectedDate = new Date(date.getFullYear(), date.getMonth(), 1);
                this.updateInputDisplay();
                this.dispatchChange();
                if (!this.inline) this.isOpen = false;
            }
        },

        onDayHover(dayObj) {
            if (dayObj.isDisabled) return;
            if ((this.mode === 'range' || this.mode === 'datetime-range') && this.rangeStart && !this.rangeEnd) {
                this.hoverDate = dayObj.date;
            }
        },

        // --- Validation & Helper Queries ---
        isSameDay(d1, d2) {
            if (!d1 || !d2) return false;
            return d1.getFullYear() === d2.getFullYear() &&
                   d1.getMonth() === d2.getMonth() &&
                   d1.getDate() === d2.getDate();
        },

        isDateSelected(date) {
            if (this.mode === 'single' || this.mode === 'datetime' || this.mode === 'month') {
                return this.isSameDay(date, this.selectedDate);
            }
            if (this.mode === 'range' || this.mode === 'datetime-range') {
                return this.isSameDay(date, this.rangeStart) || this.isSameDay(date, this.rangeEnd);
            }
            if (this.mode === 'multiple') {
                return this.multipleDates.some(d => this.isSameDay(d, date));
            }
            return false;
        },

        isRangeStart(date) {
            return this.isSameDay(date, this.rangeStart);
        },

        isRangeEnd(date) {
            return this.isSameDay(date, this.rangeEnd) || (!this.rangeEnd && this.isSameDay(date, this.hoverDate));
        },

        isDateInRange(date) {
            if (this.mode !== 'range' && this.mode !== 'datetime-range') return false;
            const start = this.rangeStart;
            const end = this.rangeEnd || this.hoverDate;
            if (!start || !end) return false;

            const min = start < end ? start : end;
            const max = start < end ? end : start;

            const time = new Date(date.getFullYear(), date.getMonth(), date.getDate()).getTime();
            const minTime = new Date(min.getFullYear(), min.getMonth(), min.getDate()).getTime();
            const maxTime = new Date(max.getFullYear(), max.getMonth(), max.getDate()).getTime();

            return time >= minTime && time <= maxTime;
        },

        parseDateBound(val, isMax = false) {
            if (!val) return null;
            if (val instanceof Date) {
                return isNaN(val.getTime()) ? null : val;
            }
            if (typeof val === 'string') {
                const str = val.trim();
                if (str.toLowerCase() === 'today' || str.toLowerCase() === 'now') {
                    const now = new Date();
                    return isMax
                        ? new Date(now.getFullYear(), now.getMonth(), now.getDate(), 23, 59, 59, 999)
                        : new Date(now.getFullYear(), now.getMonth(), now.getDate(), 0, 0, 0, 0);
                }
                const ymdMatch = str.match(/^(\d{4})-(\d{1,2})-(\d{1,2})/);
                if (ymdMatch) {
                    const year = parseInt(ymdMatch[1], 10);
                    const month = parseInt(ymdMatch[2], 10) - 1;
                    const day = parseInt(ymdMatch[3], 10);
                    return isMax
                        ? new Date(year, month, day, 23, 59, 59, 999)
                        : new Date(year, month, day, 0, 0, 0, 0);
                }
                const d = new Date(str);
                return isNaN(d.getTime()) ? null : d;
            }
            return null;
        },

        getDayDiff(d1, d2) {
            if (!d1 || !d2) return 0;
            const utc1 = Date.UTC(d1.getFullYear(), d1.getMonth(), d1.getDate());
            const utc2 = Date.UTC(d2.getFullYear(), d2.getMonth(), d2.getDate());
            return Math.round(Math.abs(utc2 - utc1) / 86400000);
        },

        isDateDisabled(date) {
            const time = new Date(date.getFullYear(), date.getMonth(), date.getDate()).getTime();

            if (this.minDate) {
                const min = this.parseDateBound(this.minDate, false);
                if (min) {
                    const minTime = new Date(min.getFullYear(), min.getMonth(), min.getDate()).getTime();
                    if (time < minTime) return true;
                }
            }

            if (this.maxDate) {
                const max = this.parseDateBound(this.maxDate, true);
                if (max) {
                    const maxTime = new Date(max.getFullYear(), max.getMonth(), max.getDate()).getTime();
                    if (time > maxTime) return true;
                }
            }

            if (this.disabledDaysOfWeek.length > 0) {
                if (this.disabledDaysOfWeek.includes(date.getDay())) return true;
            }

            if (this.disabledDates.length > 0) {
                const str = this.formatDateISO(date);
                if (this.disabledDates.includes(str)) return true;
            }

            // Enforce minRange and maxRange when selecting the end date of a range
            if ((this.mode === 'range' || this.mode === 'datetime-range') && this.rangeStart && !this.rangeEnd) {
                const isSameAsStart = this.isSameDay(date, this.rangeStart);
                const diff = this.getDayDiff(this.rangeStart, date);

                if (this.maxRange !== null && diff > this.maxRange) {
                    return true;
                }

                if (this.minRange !== null && !isSameAsStart && diff < this.minRange) {
                    return true;
                }
            }

            return false;
        },

        isMonthDisabled(monthIdx, year = this.currentYear) {
            if (this.minDate) {
                const minD = this.parseDateBound(this.minDate, false);
                if (minD) {
                    const minYear = minD.getFullYear();
                    const minMonth = minD.getMonth();
                    if (year < minYear || (year === minYear && monthIdx < minMonth)) return true;
                }
            }
            if (this.maxDate) {
                const maxD = this.parseDateBound(this.maxDate, true);
                if (maxD) {
                    const maxYear = maxD.getFullYear();
                    const maxMonth = maxD.getMonth();
                    if (year > maxYear || (year === maxYear && monthIdx > maxMonth)) return true;
                }
            }
            return false;
        },

        isYearDisabled(year) {
            if (this.minDate) {
                const minD = this.parseDateBound(this.minDate, false);
                if (minD && year < minD.getFullYear()) return true;
            }
            if (this.maxDate) {
                const maxD = this.parseDateBound(this.maxDate, true);
                if (maxD && year > maxD.getFullYear()) return true;
            }
            return false;
        },

        getDateMarker(date) {
            const str = this.formatDateISO(date);
            return this.markers[str] || null;
        },

        // --- Presets ---
        selectPreset(presetKey) {
            if (this.disabled || this.readonly) return;
            const today = new Date();
            const now = new Date(today.getFullYear(), today.getMonth(), today.getDate());
            let start = null;
            let end = null;

            if (presetKey === 'today') {
                start = new Date(now);
                end = new Date(now);
            } else if (presetKey === 'yesterday') {
                const y = new Date(now);
                y.setDate(y.getDate() - 1);
                start = new Date(y);
                end = new Date(y);
            } else if (presetKey === 'tomorrow') {
                const tm = new Date(now);
                tm.setDate(tm.getDate() + 1);
                start = new Date(tm);
                end = new Date(tm);
            } else if (presetKey === 'thisWeek') {
                const day = now.getDay();
                const diff = (day - this.firstDayOfWeek + 7) % 7;
                start = new Date(now.getFullYear(), now.getMonth(), now.getDate() - diff);
                end = new Date(start.getFullYear(), start.getMonth(), start.getDate() + 6);
            } else if (presetKey === 'lastWeek') {
                const day = now.getDay();
                const diff = (day - this.firstDayOfWeek + 7) % 7;
                const lastWeekEnd = new Date(now.getFullYear(), now.getMonth(), now.getDate() - diff - 1);
                start = new Date(lastWeekEnd.getFullYear(), lastWeekEnd.getMonth(), lastWeekEnd.getDate() - 6);
                end = lastWeekEnd;
            } else if (presetKey === 'last7Days') {
                start = new Date(now);
                start.setDate(start.getDate() - 6);
                end = new Date(now);
            } else if (presetKey === 'last14Days') {
                start = new Date(now);
                start.setDate(start.getDate() - 13);
                end = new Date(now);
            } else if (presetKey === 'last30Days') {
                start = new Date(now);
                start.setDate(start.getDate() - 29);
                end = new Date(now);
            } else if (presetKey === 'thisMonth') {
                start = new Date(now.getFullYear(), now.getMonth(), 1);
                end = new Date(now.getFullYear(), now.getMonth() + 1, 0);
            } else if (presetKey === 'lastMonth') {
                start = new Date(now.getFullYear(), now.getMonth() - 1, 1);
                end = new Date(now.getFullYear(), now.getMonth(), 0);
            } else if (presetKey === 'last3Months') {
                start = new Date(now.getFullYear(), now.getMonth() - 3, now.getDate());
                end = new Date(now);
            } else if (presetKey === 'last6Months') {
                start = new Date(now.getFullYear(), now.getMonth() - 6, now.getDate());
                end = new Date(now);
            } else if (presetKey === 'thisQuarter') {
                const qMonth = Math.floor(now.getMonth() / 3) * 3;
                start = new Date(now.getFullYear(), qMonth, 1);
                end = new Date(now.getFullYear(), qMonth + 3, 0);
            } else if (presetKey === 'lastQuarter') {
                const qMonth = Math.floor(now.getMonth() / 3) * 3;
                start = new Date(now.getFullYear(), qMonth - 3, 1);
                end = new Date(now.getFullYear(), qMonth, 0);
            } else if (presetKey === 'thisYear') {
                start = new Date(now.getFullYear(), 0, 1);
                end = new Date(now.getFullYear(), 11, 31);
            } else if (presetKey === 'lastYear') {
                start = new Date(now.getFullYear() - 1, 0, 1);
                end = new Date(now.getFullYear() - 1, 11, 31);
            } else if (presetKey === 'yearToDate') {
                start = new Date(now.getFullYear(), 0, 1);
                end = new Date(now);
            } else if (presetKey === 'next7Days') {
                start = new Date(now);
                end = new Date(now);
                end.setDate(end.getDate() + 6);
            } else if (presetKey === 'next14Days') {
                start = new Date(now);
                end = new Date(now);
                end.setDate(end.getDate() + 13);
            } else if (presetKey === 'next30Days') {
                start = new Date(now);
                end = new Date(now);
                end.setDate(end.getDate() + 29);
            } else if (presetKey === 'nextMonth') {
                start = new Date(now.getFullYear(), now.getMonth() + 1, 1);
                end = new Date(now.getFullYear(), now.getMonth() + 2, 0);
            } else if (presetKey === 'nextYear') {
                start = new Date(now.getFullYear() + 1, 0, 1);
                end = new Date(now.getFullYear() + 1, 11, 31);
            }

            if (!start || !end) return;

            // Clamping against minDate / maxDate if set
            if (this.minDate) {
                const minD = this.parseDateBound(this.minDate, false);
                if (minD) {
                    const minTime = new Date(minD.getFullYear(), minD.getMonth(), minD.getDate());
                    if (start < minTime) start = new Date(minTime);
                    if (end < minTime) end = new Date(minTime);
                }
            }
            if (this.maxDate) {
                const maxD = this.parseDateBound(this.maxDate, true);
                if (maxD) {
                    const maxTime = new Date(maxD.getFullYear(), maxD.getMonth(), maxD.getDate());
                    if (start > maxTime) start = new Date(maxTime);
                    if (end > maxTime) end = new Date(maxTime);
                }
            }
            if (start > end) {
                start = new Date(end);
            }

            // Clamping against maxRange if set
            if ((this.mode === 'range' || this.mode === 'datetime-range') && this.maxRange !== null) {
                const diff = this.getDayDiff(start, end);
                if (diff > this.maxRange) {
                    end = new Date(start.getFullYear(), start.getMonth(), start.getDate() + this.maxRange);
                }
            }

            if (this.mode === 'range' || this.mode === 'datetime-range') {
                this.rangeStart = start;
                this.rangeEnd = end;
                if (this.mode === 'datetime-range') {
                    this.applyTime(this.rangeStart, this.time);
                    this.applyTime(this.rangeEnd, this.endTime);
                }
            } else {
                this.selectedDate = start;
                if (this.mode === 'datetime') {
                    this.applyTime(this.selectedDate, this.time);
                }
            }

            this.activePreset = presetKey;

            if (this.rangeStart) {
                this.currentMonth = this.rangeStart.getMonth();
                this.currentYear = this.rangeStart.getFullYear();
            } else if (this.selectedDate) {
                this.currentMonth = this.selectedDate.getMonth();
                this.currentYear = this.selectedDate.getFullYear();
            }
            this.yearsStart = Math.floor(this.currentYear / 12) * 12;
            this.hoverDate = null;

            this.updateInputDisplay();
            this.dispatchChange();
            if (!this.inline && this.mode !== 'datetime-range') {
                this.isOpen = false;
            }
        },

        // --- Time Operations ---
        applyTime(dateObj, timeObj) {
            if (!dateObj) return;
            let hours = timeObj.hours;
            if (!this.time24) {
                if (timeObj.period === 'PM' && hours < 12) hours += 12;
                if (timeObj.period === 'AM' && hours === 12) hours = 0;
            }
            dateObj.setHours(hours);
            dateObj.setMinutes(timeObj.minutes);
            dateObj.setSeconds(this.showSeconds ? timeObj.seconds : 0);
        },

        updateTime(type, field, val) {
            if (this.disabled || this.readonly) return;
            const target = type === 'end' ? this.endTime : this.time;
            let num = parseInt(val, 10);
            if (isNaN(num)) num = 0;

            if (field === 'hours') {
                const max = this.time24 ? 23 : 12;
                const min = this.time24 ? 0 : 1;
                target.hours = Math.max(min, Math.min(max, num));
            } else if (field === 'minutes') {
                target.minutes = Math.max(0, Math.min(59, num));
            } else if (field === 'seconds') {
                target.seconds = Math.max(0, Math.min(59, num));
            } else if (field === 'period') {
                target.period = val === 'PM' ? 'PM' : 'AM';
            }

            if (this.mode === 'datetime' && this.selectedDate) {
                this.applyTime(this.selectedDate, this.time);
            } else if (this.mode === 'datetime-range') {
                if (this.rangeStart) this.applyTime(this.rangeStart, this.time);
                if (this.rangeEnd) this.applyTime(this.rangeEnd, this.endTime);
            }

            this.updateInputDisplay();
            this.dispatchChange();
        },

        setTimeNow(type = 'start') {
            const now = new Date();
            const target = type === 'end' ? this.endTime : this.time;
            target.hours = this.time24 ? now.getHours() : ((now.getHours() % 12) || 12);
            target.minutes = now.getMinutes();
            target.seconds = now.getSeconds();
            target.period = now.getHours() >= 12 ? 'PM' : 'AM';

            if (this.mode === 'datetime' && this.selectedDate) {
                this.applyTime(this.selectedDate, this.time);
            } else if (this.mode === 'datetime-range') {
                if (type === 'start' && this.rangeStart) this.applyTime(this.rangeStart, this.time);
                if (type === 'end' && this.rangeEnd) this.applyTime(this.rangeEnd, this.endTime);
            }
            this.updateInputDisplay();
            this.dispatchChange();
        },

        getTimeValue(type, field) {
            const target = type === 'end' ? this.endTime : this.time;
            return target && target[field] !== undefined ? target[field] : 0;
        },

        onTimeFocus(type, field, event) {
            this._timeBuffer = '';
            if (event.target && typeof event.target.select === 'function') {
                event.target.select();
            }
        },

        stepTime(type, field, delta) {
            const target = type === 'end' ? this.endTime : this.time;
            let current = parseInt(target[field], 10);
            if (isNaN(current)) current = 0;

            if (field === 'hours') {
                const min = this.time24 ? 0 : 1;
                const max = this.time24 ? 23 : 12;
                const range = max - min + 1;
                let next = current + delta;
                if (next > max) {
                    next = min + ((next - min) % range);
                } else if (next < min) {
                    next = max - ((min - next - 1) % range);
                }
                target.hours = next;
            } else if (field === 'minutes') {
                let next = current + delta;
                if (next > 59) {
                    next = next % 60;
                } else if (next < 0) {
                    next = 60 + (next % 60);
                }
                target.minutes = next;
            } else if (field === 'seconds') {
                let next = current + delta;
                if (next > 59) {
                    next = next % 60;
                } else if (next < 0) {
                    next = 60 + (next % 60);
                }
                target.seconds = next;
            }

            if (this.mode === 'datetime' && this.selectedDate) {
                this.applyTime(this.selectedDate, this.time);
            } else if (this.mode === 'datetime-range') {
                if (this.rangeStart) this.applyTime(this.rangeStart, this.time);
                if (this.rangeEnd) this.applyTime(this.rangeEnd, this.endTime);
            }

            this.updateInputDisplay();
            this.dispatchChange();
        },

        onTimeKeydown(type, field, event, nextRef, prevRef) {
            const key = event.key;

            if (key === 'ArrowUp') {
                event.preventDefault();
                const step = field === 'minutes' ? (this.minuteStep || 1) : (field === 'seconds' ? (this.secondStep || 1) : 1);
                this.stepTime(type, field, step);
                event.target.value = String(this.getTimeValue(type, field)).padStart(2, '0');
                this.$nextTick(() => { if (event.target && typeof event.target.select === 'function') event.target.select(); });
                return;
            }

            if (key === 'ArrowDown') {
                event.preventDefault();
                const step = field === 'minutes' ? (this.minuteStep || 1) : (field === 'seconds' ? (this.secondStep || 1) : 1);
                this.stepTime(type, field, -step);
                event.target.value = String(this.getTimeValue(type, field)).padStart(2, '0');
                this.$nextTick(() => { if (event.target && typeof event.target.select === 'function') event.target.select(); });
                return;
            }

            if (key === 'ArrowRight' && nextRef) {
                if (event.target.selectionEnd === event.target.value.length) {
                    event.preventDefault();
                    if (typeof nextRef.focus === 'function') {
                        nextRef.focus();
                        if (typeof nextRef.select === 'function') nextRef.select();
                    }
                    return;
                }
            }

            if (key === 'ArrowLeft' && prevRef) {
                if (event.target.selectionStart === 0) {
                    event.preventDefault();
                    if (typeof prevRef.focus === 'function') {
                        prevRef.focus();
                        if (typeof prevRef.select === 'function') prevRef.select();
                    }
                    return;
                }
            }

            if (['Tab', 'Escape', 'Enter'].includes(key)) {
                return;
            }

            if (key === 'Backspace' || key === 'Delete') {
                this._timeBuffer = '';
                return;
            }

            if (/^[0-9]$/.test(key)) {
                event.preventDefault();

                const isAllSelected = event.target.selectionStart === 0 && event.target.selectionEnd === event.target.value.length;
                if (isAllSelected || !this._timeBuffer) {
                    this._timeBuffer = '';
                }

                this._timeBuffer += key;
                const digit = parseInt(key, 10);
                const bufferVal = parseInt(this._timeBuffer, 10);

                let isComplete = false;
                let finalVal = bufferVal;

                if (this._timeBuffer.length === 1) {
                    if (field === 'hours') {
                        if (this.time24) {
                            if (digit >= 3) {
                                isComplete = true;
                                finalVal = digit;
                            }
                        } else {
                            if (digit >= 2) {
                                isComplete = true;
                                finalVal = digit;
                            }
                        }
                    } else if (field === 'minutes' || field === 'seconds') {
                        if (digit >= 6) {
                            isComplete = true;
                            finalVal = digit;
                        }
                    }
                } else if (this._timeBuffer.length >= 2) {
                    isComplete = true;
                    finalVal = bufferVal;
                    this._timeBuffer = '';
                }

                if (isComplete) {
                    const max = field === 'hours' ? (this.time24 ? 23 : 12) : 59;
                    const min = field === 'hours' ? (this.time24 ? 0 : 1) : 0;
                    finalVal = Math.max(min, Math.min(max, finalVal));

                    this.updateTime(type, field, finalVal);
                    event.target.value = String(finalVal).padStart(2, '0');
                    this._timeBuffer = '';

                    if (nextRef && typeof nextRef.focus === 'function') {
                        this.$nextTick(() => {
                            nextRef.focus();
                            if (typeof nextRef.select === 'function') {
                                nextRef.select();
                            }
                        });
                    }
                } else {
                    event.target.value = this._timeBuffer;
                }
                return;
            }

            event.preventDefault();
        },

        onTimeBlur(type, field, event) {
            let val = parseInt(event.target.value, 10);
            if (isNaN(val)) {
                val = this.getTimeValue(type, field);
            }
            const max = field === 'hours' ? (this.time24 ? 23 : 12) : 59;
            const min = field === 'hours' ? (this.time24 ? 0 : 1) : 0;
            val = Math.max(min, Math.min(max, val));

            this.updateTime(type, field, val);
            event.target.value = String(val).padStart(2, '0');
            this._timeBuffer = '';
        },

        onTimeInput(type, field, event, nextRef) {
            let val = (event.target.value || '').replace(/\D/g, '');
            if (val.length >= 2) {
                val = val.slice(-2);
                const max = field === 'hours' ? (this.time24 ? 23 : 12) : 59;
                const min = field === 'hours' ? (this.time24 ? 0 : 1) : 0;
                let num = Math.max(min, Math.min(max, parseInt(val, 10) || 0));
                this.updateTime(type, field, num);
                event.target.value = String(num).padStart(2, '0');
                if (nextRef && typeof nextRef.focus === 'function') {
                    this.$nextTick(() => {
                        nextRef.focus();
                        if (typeof nextRef.select === 'function') nextRef.select();
                    });
                }
            }
        },

        onTimeWheel(type, field, event) {
            event.preventDefault();
            const step = field === 'minutes' ? (this.minuteStep || 1) : (field === 'seconds' ? (this.secondStep || 1) : 1);
            if (event.deltaY < 0) {
                this.stepTime(type, field, step);
            } else if (event.deltaY > 0) {
                this.stepTime(type, field, -step);
            }
            event.target.value = String(this.getTimeValue(type, field)).padStart(2, '0');
        },

        // --- Formatting & Text Display ---
        formatDateISO(d) {
            if (!d) return '';
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            return `${y}-${m}-${day}`;
        },

        formatDateDisplay(d) {
            if (!d) return '';
            const day = d.getDate();
            const monthShort = this.dict.monthsShort[d.getMonth()];
            const year = d.getFullYear();
            return `${day} ${monthShort} ${year}`;
        },

        formatDateTimeDisplay(d) {
            if (!d) return '';
            const dateStr = this.formatDateDisplay(d);
            const timeStr = this.formatTimeDisplay(d);
            return `${dateStr} ${timeStr}`;
        },

        formatTimeDisplay(dOrTime) {
            let h, m, s, p;
            if (dOrTime instanceof Date) {
                h = this.time24 ? dOrTime.getHours() : ((dOrTime.getHours() % 12) || 12);
                m = dOrTime.getMinutes();
                s = dOrTime.getSeconds();
                p = dOrTime.getHours() >= 12 ? 'PM' : 'AM';
            } else {
                h = dOrTime.hours;
                m = dOrTime.minutes;
                s = dOrTime.seconds;
                p = dOrTime.period;
            }

            const hStr = String(h).padStart(2, '0');
            const mStr = String(m).padStart(2, '0');
            const sStr = String(s).padStart(2, '0');

            if (this.time24) {
                return this.showSeconds ? `${hStr}:${mStr}:${sStr}` : `${hStr}:${mStr}`;
            } else {
                return this.showSeconds ? `${hStr}:${mStr}:${sStr} ${p}` : `${hStr}:${mStr} ${p}`;
            }
        },

        updateInputDisplay() {
            if (this.mode === 'single') {
                this.inputText = this.selectedDate ? this.formatDateDisplay(this.selectedDate) : '';
            } else if (this.mode === 'datetime') {
                this.inputText = this.selectedDate ? this.formatDateTimeDisplay(this.selectedDate) : '';
            } else if (this.mode === 'range') {
                if (this.rangeStart && this.rangeEnd) {
                    this.inputText = `${this.formatDateDisplay(this.rangeStart)} — ${this.formatDateDisplay(this.rangeEnd)}`;
                    this.inputStartText = this.formatDateISO(this.rangeStart);
                    this.inputEndText = this.formatDateISO(this.rangeEnd);
                } else if (this.rangeStart) {
                    this.inputText = `${this.formatDateDisplay(this.rangeStart)} — ...`;
                    this.inputStartText = this.formatDateISO(this.rangeStart);
                    this.inputEndText = '';
                } else {
                    this.inputText = '';
                    this.inputStartText = '';
                    this.inputEndText = '';
                }
            } else if (this.mode === 'datetime-range') {
                if (this.rangeStart && this.rangeEnd) {
                    this.inputText = `${this.formatDateTimeDisplay(this.rangeStart)} — ${this.formatDateTimeDisplay(this.rangeEnd)}`;
                    this.inputStartText = this.formatDateISO(this.rangeStart) + ' ' + this.formatTimeDisplay(this.rangeStart);
                    this.inputEndText = this.formatDateISO(this.rangeEnd) + ' ' + this.formatTimeDisplay(this.rangeEnd);
                } else if (this.rangeStart) {
                    this.inputText = `${this.formatDateTimeDisplay(this.rangeStart)} — ...`;
                    this.inputStartText = this.formatDateISO(this.rangeStart) + ' ' + this.formatTimeDisplay(this.rangeStart);
                    this.inputEndText = '';
                } else {
                    this.inputText = '';
                    this.inputStartText = '';
                    this.inputEndText = '';
                }
            } else if (this.mode === 'multiple') {
                if (this.multipleDates.length === 0) {
                    this.inputText = '';
                } else if (this.multipleDates.length === 1) {
                    this.inputText = this.formatDateDisplay(this.multipleDates[0]);
                } else {
                    const pattern = this.dict.multipleSelected || ':count tanggal terpilih';
                    this.inputText = pattern.replace(':count', this.multipleDates.length);
                }
            } else if (this.mode === 'time') {
                this.inputText = this.formatTimeDisplay(this.time);
            } else if (this.mode === 'time-range') {
                const s = this.formatTimeDisplay(this.time);
                const e = this.formatTimeDisplay(this.endTime);
                this.inputText = `${s} — ${e}`;
                this.inputStartText = s;
                this.inputEndText = e;
            } else if (this.mode === 'month') {
                this.inputText = this.selectedDate ? `${this.dict.months[this.selectedDate.getMonth()]} ${this.selectedDate.getFullYear()}` : '';
            }
        },

        // --- Manual Direct Typing Input ---
        onManualInput(event) {
            const raw = event.target.value.trim();
            if (!raw) {
                this.clear();
                return;
            }

            if (this.mode === 'single' || this.mode === 'datetime') {
                const parsed = this.parseDateString(raw);
                if (parsed) {
                    this.selectedDate = parsed;
                    this.currentMonth = parsed.getMonth();
                    this.currentYear = parsed.getFullYear();
                    this.yearsStart = Math.floor(this.currentYear / 12) * 12;
                    this.dispatchChange();
                }
            } else if (this.mode === 'range' || this.mode === 'datetime-range') {
                if (raw.includes(' to ') || raw.includes(' - ')) {
                    const sep = raw.includes(' to ') ? ' to ' : ' - ';
                    const parts = raw.split(sep);
                    const s = this.parseDateString(parts[0].trim());
                    const e = this.parseDateString(parts[1].trim());
                    if (s && e) {
                        this.rangeStart = s < e ? s : e;
                        this.rangeEnd = s < e ? e : s;
                        this.currentMonth = this.rangeStart.getMonth();
                        this.currentYear = this.rangeStart.getFullYear();
                        this.yearsStart = Math.floor(this.currentYear / 12) * 12;
                        this.dispatchChange();
                    }
                }
            }
        },

        // --- Clear & Reset ---
        clear(silent = false) {
            if (!silent && (this.disabled || this.readonly)) return;
            this.selectedDate = null;
            this.rangeStart = null;
            this.rangeEnd = null;
            this.hoverDate = null;
            this.multipleDates = [];
            this.inputText = '';
            this.inputStartText = '';
            this.inputEndText = '';
            this.activePreset = null;
            if (!silent) {
                this.dispatchChange();
            }
        },

        // --- Value Output for Forms & Livewire ---
        get formValue() {
            if (this.mode === 'single') {
                return this.selectedDate ? this.formatDateISO(this.selectedDate) : '';
            }
            if (this.mode === 'datetime') {
                return this.selectedDate ? (this.formatDateISO(this.selectedDate) + ' ' + this.formatTimeDisplay(this.selectedDate)) : '';
            }
            if (this.mode === 'range') {
                if (this.rangeStart && this.rangeEnd) {
                    return `${this.formatDateISO(this.rangeStart)} to ${this.formatDateISO(this.rangeEnd)}`;
                }
                return this.rangeStart ? this.formatDateISO(this.rangeStart) : '';
            }
            if (this.mode === 'datetime-range') {
                if (this.rangeStart && this.rangeEnd) {
                    return `${this.formatDateISO(this.rangeStart)} ${this.formatTimeDisplay(this.rangeStart)} to ${this.formatDateISO(this.rangeEnd)} ${this.formatTimeDisplay(this.rangeEnd)}`;
                }
                return '';
            }
            if (this.mode === 'multiple') {
                return this.multipleDates.map(d => this.formatDateISO(d)).join(',');
            }
            if (this.mode === 'time') {
                return this.formatTimeDisplay(this.time);
            }
            if (this.mode === 'time-range') {
                return `${this.formatTimeDisplay(this.time)} to ${this.formatTimeDisplay(this.endTime)}`;
            }
            if (this.mode === 'month') {
                return this.selectedDate ? `${this.selectedDate.getFullYear()}-${String(this.selectedDate.getMonth() + 1).padStart(2, '0')}` : '';
            }
            return '';
        },

        set formValue(val) {
            this.setValue(val);
        },

        setValue(val, silent = false) {
            if (!val) {
                this.clear(silent);
                return;
            }
            this.parseInitialValue(val);
            if (this.selectedDate) {
                this.currentMonth = this.selectedDate.getMonth();
                this.currentYear = this.selectedDate.getFullYear();
            } else if (this.rangeStart) {
                this.currentMonth = this.rangeStart.getMonth();
                this.currentYear = this.rangeStart.getFullYear();
            }
            this.yearsStart = Math.floor(this.currentYear / 12) * 12;
            this.updateInputDisplay();
            if (!silent) {
                this.dispatchChange();
            }
        },

        apply() {
            if (this.disabled || this.readonly) return;
            this.updateInputDisplay();
            this.dispatchChange();
            this.close(true);
        },

        dispatchChange() {
            // 1. Sync entangled Livewire property if present
            if (this.wireModelName || this.value !== undefined) {
                if (this.value !== this.formValue) {
                    this.value = this.formValue;
                }
            }

            // 2. Sync hidden input element & trigger its events for form listeners
            const hiddenInput = (this.$refs && this.$refs.hiddenInput) 
                ? this.$refs.hiddenInput 
                : (this.$el ? this.$el.querySelector('input[type="hidden"]') : null);
            if (hiddenInput) {
                hiddenInput.value = this.formValue;
                hiddenInput.dispatchEvent(new Event('input', { bubbles: true }));
                hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
            }

            const detail = {
                id: this.id,
                mode: this.mode,
                value: this.formValue,
                start: this.inputStartText || (this.rangeStart ? this.formatDateISO(this.rangeStart) : null),
                end: this.inputEndText || (this.rangeEnd ? this.formatDateISO(this.rangeEnd) : null),
                selectedDate: this.selectedDate,
                multipleDates: this.multipleDates
            };

            // 3. Dispatch standard and custom events
            if (this.$el) {
                this.$el.dispatchEvent(new CustomEvent('input', {
                    bubbles: true,
                    composed: true,
                    detail: this.formValue
                }));
                this.$el.dispatchEvent(new CustomEvent('change', {
                    bubbles: true,
                    composed: true,
                    detail: detail
                }));
                this.$el.dispatchEvent(new CustomEvent('vibe-date-time-change', {
                    bubbles: true,
                    composed: true,
                    detail: detail
                }));
            }
            window.dispatchEvent(new CustomEvent('vibe-date-time-change', { detail }));
        },

        // --- Dynamic Ancestor Elevation (Stacking Context Protection) ---
        elevateAncestors() {
            this.restoreAncestors();
            let parent = this.$el ? this.$el.parentElement : null;
            while (parent && parent !== document.body && parent !== document.documentElement) {
                const style = window.getComputedStyle(parent);
                const hasStackingContext = 
                    (style.backdropFilter && style.backdropFilter !== 'none') ||
                    (style.filter && style.filter !== 'none') ||
                    (style.transform && style.transform !== 'none') ||
                    (style.perspective && style.perspective !== 'none') ||
                    (style.contain && (style.contain.includes('paint') || style.contain.includes('layout'))) ||
                    (style.opacity && parseFloat(style.opacity) < 1) ||
                    (style.position !== 'static' && (style.zIndex === 'auto' || parseInt(style.zIndex, 10) < 50));

                if (hasStackingContext) {
                    this.elevatedAncestors.push({
                        el: parent,
                        prevZIndex: parent.style.zIndex,
                        prevPosition: parent.style.position,
                    });
                    if (style.position === 'static') {
                        parent.style.position = 'relative';
                    }
                    parent.style.zIndex = '50';
                }
                parent = parent.parentElement;
            }
        },

        restoreAncestors() {
            if (!this.elevatedAncestors || this.elevatedAncestors.length === 0) return;
            for (const item of this.elevatedAncestors) {
                if (item.el) {
                    item.el.style.zIndex = item.prevZIndex;
                    item.el.style.position = item.prevPosition;
                }
            }
            this.elevatedAncestors = [];
        },

        // --- Popover Smart Positioning ---
        adjustPosition() {
            if (this.inline || !this.$refs.popover) return;
            const popover = this.$refs.popover;
            const inputEl = this.$el ? (this.$el.querySelector('input:not([type="hidden"])') || this.$el) : this.$el;

            const floatingRes = positionFloatingPopover(inputEl, popover, {
                align: 'start',
                placement: 'auto',
                gap: 6,
            });
            if (floatingRes.fixed) {
                this.openUp = floatingRes.openUp;
                return;
            }

            // Check vertical placement (open upwards if not enough room below)
            if (inputEl) {
                const rect = inputEl.getBoundingClientRect();
                const popoverHeight = popover.offsetHeight || 380;
                const spaceBelow = window.innerHeight - rect.bottom;
                const spaceAbove = rect.top;
                this.openUp = spaceBelow < popoverHeight && spaceAbove > spaceBelow;
            }

            // Horizontal alignment
            popover.classList.remove('right-0');
            popover.classList.add('left-0');

            const rect = popover.getBoundingClientRect();
            if (rect.right > window.innerWidth - 16) {
                popover.classList.remove('left-0');
                popover.classList.add('right-0');

                const newRect = popover.getBoundingClientRect();
                if (newRect.left < 16) {
                    popover.classList.remove('right-0');
                    popover.classList.add('left-0');
                }
            }
        }
    };
}

// Auto-register in Alpine when available
function registerVibeDateTime() {
    if (typeof window !== 'undefined' && window.Alpine && typeof window.Alpine.data === 'function') {
        window.Alpine.data('vibeDateTime', vibeDateTime);
    }
}

if (typeof window !== 'undefined') {
    window.vibeDateTime = vibeDateTime;
    registerVibeDateTime();
    document.addEventListener('alpine:init', registerVibeDateTime);
    document.addEventListener('livewire:init', registerVibeDateTime);
    document.addEventListener('livewire:navigated', registerVibeDateTime);
    window.dispatchEvent(new CustomEvent('vibe-date-time-ready'));
}
