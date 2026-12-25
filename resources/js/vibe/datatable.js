/**
 * Vibe DataTable - Bundled Rappasoft Livewire Tables v3 Alpine Components
 * Self-contained module loaded via @pushOnce('head', 'vibe-datatable-scripts').
 */

import { animateTableBody, attachShiftDragRowSelection, syncPinnedTableColumns } from './core.js';

const pendingPageAnimTables = new WeakSet();
let pendingPageAnimCount = 0;

const bindPageClickTracker = () => {
    if (typeof document === 'undefined' || window.__vibeDatatablePageClickBound) return;
    window.__vibeDatatablePageClickBound = true;
    document.addEventListener('click', (event) => {
        const trigger = event.target?.closest?.('.vibe-datatable-pagination button, .vibe-datatable-pagination a');
        if (!trigger || trigger.hasAttribute('disabled') || trigger.getAttribute('aria-disabled') === 'true') return;
        const root = trigger.closest('[x-data*="laravellivewiretable"]') || trigger.closest('.vibe-datatable-root');
        const tableEl = root?.querySelector?.('table');
        if (tableEl && !pendingPageAnimTables.has(tableEl)) {
            pendingPageAnimTables.add(tableEl);
            pendingPageAnimCount += 1;
        }
    }, true);
};

export function registerLivewireTableComponents(Alpine = window.Alpine, force = false) {
    if (!Alpine || typeof Alpine.data !== 'function') return;
    if (Alpine._vibeLivewireTablesRegistered && !force) return;
    Alpine._vibeLivewireTablesRegistered = true;

    const hasValidWire = (wire) => Boolean(wire && typeof wire.entangle === 'function');

    Alpine.data('laravellivewiretable', (i) => {
        const validWire = hasValidWire(i);

        return {
            __hasLivewireWire: validWire,
            tableId: '',
            showBulkActionsAlpine: false,
            primaryKeyName: '',
            shouldBeDisplayed: validWire ? i.entangle('shouldBeDisplayed') : true,
            tableName: validWire ? i.entangle('tableName') : '',
            dataTableFingerprint: validWire ? i.entangle('dataTableFingerprint') : '',
            listeners: [],
            childElementOpen: false,
            filtersOpen: validWire ? i.entangle('filterSlideDownDefaultVisible') : false,
            filterSlideDownDefaultVisible: validWire ? i.entangle('filterSlideDownDefaultVisible') : false,
            filterPopoverOpen: false,
            paginationCurrentCount: validWire ? i.entangle('paginationCurrentCount') : 0,
            paginationTotalItemCount: validWire ? i.entangle('paginationTotalItemCount') : 0,
            paginationCurrentItems: validWire ? i.entangle('paginationCurrentItems') : [],
            selectedItems: validWire ? i.entangle('selected') : [],
            selectAllStatus: validWire ? i.entangle('selectAll') : false,
            delaySelectAll: validWire ? i.entangle('delaySelectAll') : false,
            hideBulkActionsWhenEmpty: validWire ? i.entangle('hideBulkActionsWhenEmpty') : true,
            dragging: false,
            reorderEnabled: false,
            sourceID: '',
            targetID: '',
            evenRowClasses: '',
            oddRowClasses: '',
            currentlyHighlightedElement: '',
            evenRowClassArray: {},
            oddRowClassArray: {},
            evenNotInOdd: {},
            oddNotInEven: {},
            orderedRows: [],
            defaultReorderColumn: validWire ? i.entangle('defaultReorderColumn') : '',
            reorderStatus: validWire ? i.entangle('reorderStatus') : false,
            currentlyReorderingStatus: validWire ? i.entangle('currentlyReorderingStatus') : false,
            hideReorderColumnUnlessReorderingStatus: validWire ? i.entangle('hideReorderColumnUnlessReorderingStatus') : false,
            reorderDisplayColumn: validWire ? i.entangle('reorderDisplayColumn') : false,
            externalFilterPillsVals: validWire ? i.entangle('externalFilterPillsValues') : [],
            internalFilterPillsVals: validWire ? i.entangle('internalFilterPillsVals') : [],
            showFilterPillLabel: [],
            filterPillsSeparator: ', ',
            showFilterPillsSection: true,
            childRow: -1,
            toggleChildRow(e) {
                this.childRow = e === this.childRow ? -1 : e;
            },
            removeHTMLTags(e) {
                return (new DOMParser().parseFromString(e, 'text/html').body.innerText || '').trim();
            },
            resetSpecificFilter(e) {
                if (this.externalFilterPillsVals) {
                    this.externalFilterPillsVals[e] = [];
                }
                if (validWire) {
                    i.call('resetFilter', e);
                }
            },
            resetAllFilters() {
                this.externalFilterPillsVals = [];
                if (validWire) {
                    i.call('setFilterDefaults');
                }
            },
            setInternalFilterPillVal(e, t) {
                if (typeof t !== 'undefined' && this.internalFilterPillsVals) {
                    this.internalFilterPillsVals[e] = t;
                }
            },
            syncExternalFilterPillsValues(e, t) {
                if (this.externalFilterPillsVals) {
                    this.externalFilterPillsVals[e] = t;
                }
                this.showFilterPillLabel[e] = this.getFilterPillsLength(e);
            },
            getFilterPillsLength(e) {
                const target = this.externalFilterPillsVals ? this.externalFilterPillsVals[e] : null;
                return target ? Object.keys(target).length ?? 0 : 0;
            },
            showFilterPillsValue(e, t) {
                if (!this.externalFilterPillsVals) return;
                this.externalFilterPillsVals[e] = typeof t !== 'undefined' ? t : null;
            },
            setFilterPillsLength(e) {
                return typeof e !== 'undefined' && e !== null ? Object.keys(e).length ?? 0 : 0;
            },
            showFilterPillsLabel(e) {
                return this.getFilterPillsLength(e) > 0;
            },
            getFilterPillImplodedValues(e, t) {
                const l = this.externalFilterPillsVals ? this.externalFilterPillsVals[e] : undefined;
                return typeof l !== 'undefined' && Array.isArray(l) ? l.join(t) : '';
            },
            showFilterPillsSeparator(e, t) {
                return t + 1 < this.getFilterPillsLength(e);
            },
            getReorderTable() {
                if (!validWire || !i.$el) {
                    if (!this.tableId) return null;
                    return document.getElementById(this.tableId);
                }
                return Array.from(i.$el.querySelectorAll('table')).find(
                    (e) =>
                        e.id === this.tableId &&
                        e.closest('[wire\\:id]') === i.$el &&
                        e.parentElement.closest('table')?.closest('[wire\\:id]') !== i.$el
                );
            },
            getReorderRows() {
                const e = this.getReorderTable();
                if (!e) return [];
                return Array.from(e.tBodies).flatMap((t) =>
                    Array.from(t.children).filter(
                        (l) => l.tagName === 'TR' && l.hasAttribute('rowpk') && (!validWire || !i.$el || l.closest('[wire\\:id]') === i.$el)
                    )
                );
            },
            dragStart(e) {
                this.sourceID = '';
                const t = e.target.closest('tr');
                if (this.getReorderRows().includes(t)) {
                    this.$nextTick(() => {
                        this.setupEvenOddClasses();
                    });
                    this.sourceID = t.id;
                    e.dataTransfer.effectAllowed = 'move';
                    e.dataTransfer.setData('text/plain', t.id);
                    if (validWire && i.$el) {
                        e.dataTransfer.setData(
                            'application/x-livewire-tables',
                            JSON.stringify([i.$el.getAttribute('wire:id'), this.tableId])
                        );
                    }
                    t.classList.add('laravel-livewire-tables-dragging');
                }
            },
            dragOverEvent(e) {
                if (typeof this.currentlyHighlightedElement === 'object' && this.currentlyHighlightedElement) {
                    this.currentlyHighlightedElement.classList.remove(
                        'laravel-livewire-tables-highlight-bottom',
                        'laravel-livewire-tables-highlight-top'
                    );
                }
                const t = e.target.closest('tr');
                const l = this.getReorderRows();
                if (!l.some((s) => s.id === this.sourceID) || !l.includes(t)) return;
                this.currentlyHighlightedElement = t;
                if (e.offsetY < t.getBoundingClientRect().height / 2) {
                    t.classList.add('laravel-livewire-tables-highlight-top');
                    t.classList.remove('laravel-livewire-tables-highlight-bottom');
                } else {
                    t.classList.remove('laravel-livewire-tables-highlight-top');
                    t.classList.add('laravel-livewire-tables-highlight-bottom');
                }
            },
            dragLeaveEvent(e) {
                const t = e.target.closest('tr');
                if (this.getReorderRows().includes(t)) {
                    t.classList.remove('laravel-livewire-tables-highlight-bottom', 'laravel-livewire-tables-highlight-top');
                }
            },
            dropEvent(e) {
                if (typeof this.currentlyHighlightedElement === 'object' && this.currentlyHighlightedElement) {
                    this.currentlyHighlightedElement.classList.remove(
                        'laravel-livewire-tables-highlight-bottom',
                        'laravel-livewire-tables-highlight-top'
                    );
                }
                const t = this.getReorderRows();
                const l = e.target.closest('tr');
                const s = t.find((r) => r.id === this.sourceID);
                this.sourceID = '';
                if (
                    !s ||
                    !t.includes(l) ||
                    (validWire &&
                        i.$el &&
                        e.dataTransfer.getData('application/x-livewire-tables') !==
                            JSON.stringify([i.$el.getAttribute('wire:id'), this.tableId]))
                ) {
                    return;
                }
                s.classList.remove('laravel-livewire-tables-dragging');
                if (s === l) return;
                if (e.offsetY > l.getBoundingClientRect().height / 2) {
                    l.parentNode.insertBefore(s, l.nextSibling);
                } else {
                    l.parentNode.insertBefore(s, l);
                }
                let a = 'even';
                for (const r of this.getReorderRows()) {
                    if (!r.classList.contains('hidden') && !r.classList.contains('md:hidden')) {
                        if (a === 'even') {
                            r.classList.remove(...(Array.isArray(this.oddNotInEven) ? this.oddNotInEven : []));
                            r.classList.add(...(Array.isArray(this.evenNotInOdd) ? this.evenNotInOdd : []));
                            a = 'odd';
                        } else {
                            r.classList.remove(...(Array.isArray(this.evenNotInOdd) ? this.evenNotInOdd : []));
                            r.classList.add(...(Array.isArray(this.oddNotInEven) ? this.oddNotInEven : []));
                            a = 'even';
                        }
                    }
                }
            },
            reorderToggle() {
                if (!validWire) return;
                if (this.currentlyReorderingStatus) {
                    i.disableReordering();
                } else {
                    if (this.hideReorderColumnUnlessReorderingStatus) {
                        this.reorderDisplayColumn = true;
                    }
                    this.setupEvenOddClasses();
                    i.enableReordering();
                }
                this.$nextTick(() => {
                    this.setupEvenOddClasses();
                });
            },
            cancelReorder() {
                if (this.hideReorderColumnUnlessReorderingStatus) {
                    this.reorderDisplayColumn = false;
                }
                if (validWire) {
                    i.disableReordering();
                }
            },
            updateOrderedItems() {
                if (!validWire || !this.getReorderTable()) return;
                const e = this.getReorderRows().map((t, l) => ({
                    [this.primaryKeyName]: t.getAttribute('rowpk'),
                    [this.defaultReorderColumn]: l + 1,
                }));
                i.storeReorder(e);
            },
            setupEvenOddClasses() {
                if (
                    this.evenNotInOdd.length === void 0 ||
                    this.evenNotInOdd.length === 0 ||
                    this.oddNotInEven.length === void 0 ||
                    this.oddNotInEven.length === 0
                ) {
                    const e = this.getReorderRows();
                    if (e[0] !== void 0 && e[1] !== void 0) {
                        const t = Array.from(e[0].classList);
                        const l = Array.from(e[1].classList);
                        this.evenNotInOdd = t.filter((s) => !l.includes(s));
                        this.oddNotInEven = l.filter((s) => !t.includes(s));
                    }
                }
            },
            toggleSelectAll() {
                if (!this.showBulkActionsAlpine) return;
                const selectedLen = Array.isArray(this.selectedItems) ? this.selectedItems.length : 0;
                if (this.paginationTotalItemCount === selectedLen) {
                    this.clearSelected();
                    this.selectAllStatus = false;
                } else if (this.delaySelectAll) {
                    this.setAllItemsSelected();
                } else {
                    this.setAllSelected();
                }
            },
            setAllItemsSelected() {
                if (this.showBulkActionsAlpine) {
                    this.selectAllStatus = true;
                    this.selectAllOnPage();
                }
            },
            setAllSelected() {
                if (!this.showBulkActionsAlpine) return;
                if (this.delaySelectAll) {
                    this.selectAllStatus = true;
                    this.selectAllOnPage();
                } else if (validWire) {
                    i.setAllSelected();
                }
            },
            unsetAllSelected() {
                this.selectAllStatus = false;
            },
            clearSelected() {
                if (this.showBulkActionsAlpine) {
                    this.selectAllStatus = false;
                    if (validWire) {
                        i.clearSelected();
                    } else {
                        this.selectedItems = [];
                    }
                } else {
                    this.selectAllStatus = false;
                    this.selectedItems = [];
                }
            },
            selectAllOnPage() {
                if (!this.showBulkActionsAlpine) return;
                const e = Array.isArray(this.selectedItems) ? [...this.selectedItems] : [];
                const items = this.paginationCurrentItems && typeof this.paginationCurrentItems.values === 'function'
                    ? this.paginationCurrentItems.values()
                    : [];
                for (const l of items) {
                    e.push(l.toString());
                }
                this.selectedItems = [...new Set(e)];
            },
            setTableId(e) {
                this.tableId = e;
            },
            setAlpineBulkActions(e) {
                this.showBulkActionsAlpine = Boolean(e && e !== '0' && e !== 'false');
            },
            setPrimaryKeyName(e) {
                this.primaryKeyName = e;
            },
            showTable(e) {
                const t = e?.detail?.tableName ?? '';
                const l = e?.detail?.tableFingerpint ?? e?.detail?.tableFingerprint ?? '';
                if ((t !== '' && t === this.tableName) || (l !== '' && l === this.dataTableFingerprint)) {
                    this.shouldBeDisplayed = true;
                }
            },
            hideTable(e) {
                const t = e?.detail?.tableName ?? '';
                const l = e?.detail?.tableFingerpint ?? e?.detail?.tableFingerprint ?? '';
                if ((t !== '' && t === this.tableName) || (l !== '' && l === this.dataTableFingerprint)) {
                    this.shouldBeDisplayed = false;
                }
            },
            destroy() {
                if (Array.isArray(this.listeners)) {
                    this.listeners.forEach((e) => {
                        if (typeof e === 'function') e();
                    });
                }
            },
        };
    });

    Alpine.data('booleanFilter', (i, e, t, l) => {
        const validWire = hasValidWire(i);
        return {
            localListeners: [],
            switchOn: false,
            value: validWire ? i.entangle('filterComponents.' + e).live : null,
            init() {
                this.switchOn = false;
                if (typeof this.value !== 'undefined') {
                    this.switchOn = Boolean(Number(this.value));
                }
                if (window.Livewire && typeof window.Livewire.on === 'function') {
                    this.localListeners.push(
                        window.Livewire.on('filter-was-set', (s) => {
                            if (s.tableName == this.tableName && s.filterKey == e) {
                                this.switchOn = s.value ?? l;
                            }
                        })
                    );
                }
            },
            destroy() {
                this.localListeners.forEach((s) => {
                    if (typeof s === 'function') s();
                });
            },
        };
    });

    Alpine.data('newBooleanFilter', (i, e, t) => ({
        booleanFilterKey: i,
        switchOn: false,
        value: false,
        toggleStatus() {
            const s = !Boolean(Number(this.$wire?.get('filterComponents.' + this.booleanFilterKey) ?? this.value));
            this.switchOn = this.value = s;
            return Number(s);
        },
        toggleStatusWithUpdate() {
            const l = this.toggleStatus();
            this.$wire?.set('filterComponents.' + this.booleanFilterKey, l);
        },
        toggleStatusWithReset() {
            this.toggleStatus();
            this.$wire?.call('resetFilter', this.booleanFilterKey);
        },
        setSwitchOn(l) {
            const s = Number(l ?? 0);
            this.switchOn = Boolean(s);
        },
        init() {
            this.$nextTick(() => {
                this.value = this.$wire?.get('filterComponents.' + this.booleanFilterKey) ?? t;
                this.setSwitchOn(this.value ?? 0);
            });
            if (window.Livewire && typeof window.Livewire.on === 'function' && Array.isArray(this.listeners)) {
                this.listeners.push(
                    window.Livewire.on('filter-was-set', (l) => {
                        if (l.tableName == this.tableName && l.filterKey == this.booleanFilterKey) {
                            this.switchOn = l.value ?? t;
                        }
                    })
                );
            }
        },
    }));

    Alpine.data('booleanFilterLatest', (i) => ({
        booleanFilterKey: i?.filterKey,
        booleanFilterDefaultValue: i?.defaultValue,
        switchOn: false,
        value: false,
        toggleStatus() {
            const t = !Boolean(Number(this.$wire?.get('filterComponents.' + this.booleanFilterKey) ?? this.value));
            this.switchOn = this.value = t;
            return Number(t);
        },
        toggleStatusWithUpdate() {
            const e = this.toggleStatus();
            this.$wire?.set('filterComponents.' + this.booleanFilterKey, e);
        },
        toggleStatusWithReset() {
            this.toggleStatus();
            this.$wire?.call('resetFilter', this.booleanFilterKey);
        },
        setSwitchOn(e) {
            const t = Number(e ?? 0);
            this.switchOn = Boolean(t);
        },
        init() {
            this.$nextTick(() => {
                this.value = this.$wire?.get('filterComponents.' + this.booleanFilterKey) ?? this.booleanFilterDefaultValue;
                this.setSwitchOn(this.value ?? 0);
            });
            if (window.Livewire && typeof window.Livewire.on === 'function' && Array.isArray(this.listeners)) {
                this.listeners.push(
                    window.Livewire.on('filter-was-set', (e) => {
                        if (e.tableName == this.tableName && e.filterKey == this.booleanFilterKey) {
                            this.switchOn = e.value ?? this.booleanFilterDefaultValue;
                        }
                    })
                );
            }
        },
    }));

    Alpine.data('numberRangeFilter', (i, e, t, l, s) => {
        const validWire = hasValidWire(i);
        return {
            allFilters: validWire ? i.entangle('filterComponents', false) : {},
            originalMin: 0,
            originalMax: 100,
            filterMin: 0,
            filterMax: 100,
            currentMin: 0,
            currentMax: 100,
            hasUpdate: false,
            wireValues: validWire ? i.entangle('filterComponents.' + e, false) : {},
            defaultMin: l?.minRange ?? 0,
            defaultMax: l?.maxRange ?? 100,
            restrictUpdates: false,
            initialiseStyles() {
                const a = document.getElementById(t);
                if (!a) return;
                a.style.setProperty('--value-a', this.wireValues?.min ?? this.filterMin);
                a.style.setProperty('--text-value-a', JSON.stringify(this.wireValues?.min ?? this.filterMin));
                a.style.setProperty('--value-b', this.wireValues?.max ?? this.filterMax);
                a.style.setProperty('--text-value-b', JSON.stringify(this.wireValues?.max ?? this.filterMax));
            },
            updateStyles(a, r) {
                const o = document.getElementById(t);
                if (!o) return;
                o.style.setProperty('--value-a', a);
                o.style.setProperty('--text-value-a', JSON.stringify(a));
                o.style.setProperty('--value-b', r);
                o.style.setProperty('--text-value-b', JSON.stringify(r));
            },
            setupWire() {
                if (this.wireValues !== void 0) {
                    this.filterMin = this.originalMin = this.wireValues.min !== void 0 ? this.wireValues.min : this.defaultMin;
                    this.filterMax = this.originalMax = this.wireValues.max !== void 0 ? this.wireValues.max : this.defaultMax;
                } else {
                    this.filterMin = this.originalMin = this.defaultMin;
                    this.filterMax = this.originalMax = this.defaultMax;
                }
                this.updateStyles(this.filterMin, this.filterMax);
            },
            allowUpdates() {
                this.updateWire();
            },
            updateWire() {
                const a = parseInt(this.filterMin);
                const r = parseInt(this.filterMax);
                if (a !== this.originalMin || r !== this.originalMax) {
                    if (r < a) {
                        this.filterMin = r;
                        this.filterMax = a;
                    }
                    this.hasUpdate = true;
                    this.originalMin = a;
                    this.originalMax = r;
                }
                this.updateStyles(this.filterMin, this.filterMax);
            },
            updateWireable() {
                if (this.hasUpdate) {
                    this.hasUpdate = false;
                    this.wireValues = { min: this.filterMin, max: this.filterMax };
                    if (validWire) {
                        i.set('filterComponents.' + e, this.wireValues);
                    }
                }
            },
            init() {
                this.initialiseStyles();
                this.setupWire();
                this.$watch('allFilters', () => this.setupWire());
            },
        };
    });

    Alpine.data('flatpickrFilter', (i, e, t, l, s) => {
        const validWire = hasValidWire(i);
        return {
            wireValues: validWire ? i.entangle('filterComponents.' + e) : {},
            flatpickrInstance:
                typeof flatpickr === 'function'
                    ? flatpickr(l, {
                          mode: 'range',
                          altFormat: t?.altFormat ?? 'F j, Y',
                          altInput: t?.altInput ?? false,
                          allowInput: t?.allowInput ?? false,
                          allowInvalidPreload: t?.allowInvalidPreload ?? true,
                          ariaDateFormat: t?.ariaDateFormat ?? 'F j, Y',
                          clickOpens: true,
                          dateFormat: t?.dateFormat ?? 'Y-m-d',
                          defaultDate: t?.defaultDate ?? null,
                          defaultHour: t?.defaultHour ?? 12,
                          defaultMinute: t?.defaultMinute ?? 0,
                          enableTime: t?.enableTime ?? false,
                          enableSeconds: t?.enableSeconds ?? false,
                          hourIncrement: t?.hourIncrement ?? 1,
                          locale: t?.locale ?? 'en',
                          minDate: t?.earliestDate ?? null,
                          maxDate: t?.latestDate ?? null,
                          minuteIncrement: t?.minuteIncrement ?? 5,
                          shorthandCurrentMonth: t?.shorthandCurrentMonth ?? false,
                          time_24hr: t?.time_24hr ?? false,
                          weekNumbers: t?.weekNumbers ?? false,
                          onOpen: function () {
                              window.childElementOpen = true;
                          },
                          onChange: function (a, r) {
                              if (a.length > 1) {
                                  const n = r.split(' ');
                                  window.childElementOpen = false;
                                  window.filterPopoverOpen = false;
                                  const h = { minDate: n[0], maxDate: typeof n[2] === 'undefined' ? n[0] : n[2] };
                                  if (validWire) {
                                      i.set('filterComponents.' + e, h);
                                  }
                              }
                          },
                      })
                    : null,
            changedValue(a) {
                if (a.length < 5 && this.flatpickrInstance) {
                    this.flatpickrInstance.setDate([]);
                    if (validWire) {
                        i.set('filterComponents.' + e, {});
                    }
                }
            },
            setupWire() {
                if (!this.flatpickrInstance) return;
                if (this.wireValues !== void 0 && this.wireValues.minDate !== void 0 && this.wireValues.maxDate !== void 0) {
                    this.flatpickrInstance.setDate([this.wireValues.minDate, this.wireValues.maxDate]);
                } else {
                    this.flatpickrInstance.setDate([]);
                }
            },
            init() {
                this.setupWire();
                this.$watch('wireValues', () => this.setupWire());
            },
        };
    });

    Alpine.data('tableWrapper', (i, e) => {
        const validWire = hasValidWire(i);
        return {
            shouldBeDisplayed: validWire ? i.entangle('shouldBeDisplayed') : true,
            listeners: [],
            childElementOpen: false,
            filtersOpen: validWire ? i.entangle('filterSlideDownDefaultVisible') : false,
            filterPopoverOpen: false,
            paginationCurrentCount: validWire ? i.entangle('paginationCurrentCount') : 0,
            paginationTotalItemCount: validWire ? i.entangle('paginationTotalItemCount') : 0,
            paginationCurrentItems: validWire ? i.entangle('paginationCurrentItems') : [],
            selectedItems: validWire ? i.entangle('selected') : [],
            selectAllStatus: validWire ? i.entangle('selectAll') : false,
            delaySelectAll: validWire ? i.entangle('delaySelectAll') : false,
            hideBulkActionsWhenEmpty: validWire ? i.entangle('hideBulkActionsWhenEmpty') : true,
            toggleSelectAll() {
                if (!e) return;
                const selectedLen = Array.isArray(this.selectedItems) ? this.selectedItems.length : 0;
                if (this.paginationTotalItemCount === selectedLen) {
                    this.clearSelected();
                    this.selectAllStatus = false;
                } else if (this.delaySelectAll) {
                    this.setAllItemsSelected();
                } else {
                    this.setAllSelected();
                }
            },
            setAllItemsSelected() {
                if (e) {
                    this.selectAllStatus = true;
                    this.selectAllOnPage();
                }
            },
            setAllSelected() {
                if (!e) return;
                if (this.delaySelectAll) {
                    this.selectAllStatus = true;
                    this.selectAllOnPage();
                } else if (validWire) {
                    i.setAllSelected();
                }
            },
            clearSelected() {
                if (e) {
                    this.selectAllStatus = false;
                    if (validWire) {
                        i.clearSelected();
                    }
                }
            },
            selectAllOnPage() {
                if (!e) return;
                const t = Array.isArray(this.selectedItems) ? [...this.selectedItems] : [];
                const l = this.paginationCurrentItems && typeof this.paginationCurrentItems.values === 'function'
                    ? this.paginationCurrentItems.values()
                    : [];
                for (const s of l) {
                    t.push(s.toString());
                }
                this.selectedItems = [...new Set(t)];
            },
            destroy() {
                this.listeners.forEach((t) => {
                    if (typeof t === 'function') t();
                });
            },
        };
    });

    Alpine.data('reorderFunction', (i, e, t) => {
        const validWire = hasValidWire(i);
        return {
            dragging: false,
            reorderEnabled: false,
            sourceID: '',
            targetID: '',
            evenRowClasses: '',
            oddRowClasses: '',
            currentlyHighlightedElement: '',
            evenRowClassArray: {},
            oddRowClassArray: {},
            evenNotInOdd: {},
            oddNotInEven: {},
            orderedRows: [],
            defaultReorderColumn: validWire ? i.get('defaultReorderColumn') : '',
            reorderStatus: validWire ? i.get('reorderStatus') : false,
            currentlyReorderingStatus: validWire ? i.entangle('currentlyReorderingStatus') : false,
            hideReorderColumnUnlessReorderingStatus: validWire ? i.entangle('hideReorderColumnUnlessReorderingStatus') : false,
            reorderDisplayColumn: validWire ? i.entangle('reorderDisplayColumn') : false,
            getReorderTable() {
                if (!validWire || !i.$el) return document.getElementById(e);
                return Array.from(i.$el.querySelectorAll('table')).find(
                    (l) =>
                        l.id === e &&
                        l.closest('[wire\\:id]') === i.$el &&
                        l.parentElement.closest('table')?.closest('[wire\\:id]') !== i.$el
                );
            },
            getReorderRows() {
                const l = this.getReorderTable();
                if (!l) return [];
                return Array.from(l.tBodies).flatMap((s) =>
                    Array.from(s.children).filter(
                        (a) => a.tagName === 'TR' && a.hasAttribute('rowpk') && (!validWire || !i.$el || a.closest('[wire\\:id]') === i.$el)
                    )
                );
            },
            dragStart(l) {
                this.sourceID = '';
                const s = l.target.closest('tr');
                if (this.getReorderRows().includes(s)) {
                    this.$nextTick(() => {
                        this.setupEvenOddClasses();
                    });
                    this.sourceID = s.id;
                    l.dataTransfer.effectAllowed = 'move';
                    l.dataTransfer.setData('text/plain', s.id);
                    if (validWire && i.$el) {
                        l.dataTransfer.setData('application/x-livewire-tables', JSON.stringify([i.$el.getAttribute('wire:id'), e]));
                    }
                    s.classList.add('laravel-livewire-tables-dragging');
                }
            },
            dragOverEvent(l) {
                if (typeof this.currentlyHighlightedElement === 'object' && this.currentlyHighlightedElement) {
                    this.currentlyHighlightedElement.classList.remove(
                        'laravel-livewire-tables-highlight-bottom',
                        'laravel-livewire-tables-highlight-top'
                    );
                }
                const s = l.target.closest('tr');
                const a = this.getReorderRows();
                if (!a.some((r) => r.id === this.sourceID) || !a.includes(s)) return;
                this.currentlyHighlightedElement = s;
                if (l.offsetY < s.getBoundingClientRect().height / 2) {
                    s.classList.add('laravel-livewire-tables-highlight-top');
                    s.classList.remove('laravel-livewire-tables-highlight-bottom');
                } else {
                    s.classList.remove('laravel-livewire-tables-highlight-top');
                    s.classList.add('laravel-livewire-tables-highlight-bottom');
                }
            },
            dragLeaveEvent(l) {
                const s = l.target.closest('tr');
                if (this.getReorderRows().includes(s)) {
                    s.classList.remove('laravel-livewire-tables-highlight-bottom', 'laravel-livewire-tables-highlight-top');
                }
            },
            dropEvent(l) {
                if (typeof this.currentlyHighlightedElement === 'object' && this.currentlyHighlightedElement) {
                    this.currentlyHighlightedElement.classList.remove(
                        'laravel-livewire-tables-highlight-bottom',
                        'laravel-livewire-tables-highlight-top'
                    );
                }
                const s = this.getReorderRows();
                const a = l.target.closest('tr');
                const r = s.find((n) => n.id === this.sourceID);
                this.sourceID = '';
                if (
                    !r ||
                    !s.includes(a) ||
                    (validWire &&
                        i.$el &&
                        l.dataTransfer.getData('application/x-livewire-tables') !== JSON.stringify([i.$el.getAttribute('wire:id'), e]))
                ) {
                    return;
                }
                r.classList.remove('laravel-livewire-tables-dragging');
                if (r === a) return;
                if (l.offsetY > a.getBoundingClientRect().height / 2) {
                    a.parentNode.insertBefore(r, a.nextSibling);
                } else {
                    a.parentNode.insertBefore(r, a);
                }
                let o = 'even';
                for (const n of this.getReorderRows()) {
                    if (!n.classList.contains('hidden') && !n.classList.contains('md:hidden')) {
                        if (o === 'even') {
                            n.classList.remove(...(Array.isArray(this.oddNotInEven) ? this.oddNotInEven : []));
                            n.classList.add(...(Array.isArray(this.evenNotInOdd) ? this.evenNotInOdd : []));
                            o = 'odd';
                        } else {
                            n.classList.remove(...(Array.isArray(this.evenNotInOdd) ? this.evenNotInOdd : []));
                            n.classList.add(...(Array.isArray(this.oddNotInEven) ? this.oddNotInEven : []));
                            o = 'even';
                        }
                    }
                }
            },
            reorderToggle() {
                if (!validWire) return;
                this.$nextTick(() => {
                    this.setupEvenOddClasses();
                });
                if (this.currentlyReorderingStatus) {
                    i.disableReordering();
                } else {
                    this.setupEvenOddClasses();
                    if (this.hideReorderColumnUnlessReorderingStatus) {
                        this.reorderDisplayColumn = true;
                    }
                    i.enableReordering();
                }
            },
            cancelReorder() {
                if (this.hideReorderColumnUnlessReorderingStatus) {
                    this.reorderDisplayColumn = false;
                }
                if (validWire) {
                    i.disableReordering();
                }
            },
            updateOrderedItems() {
                if (!validWire || !this.getReorderTable()) return;
                const l = this.getReorderRows().map((s, a) => ({
                    [t]: s.getAttribute('rowpk'),
                    [this.defaultReorderColumn]: a + 1,
                }));
                i.storeReorder(l);
            },
            setupEvenOddClasses() {
                if (
                    this.evenNotInOdd.length === void 0 ||
                    this.evenNotInOdd.length === 0 ||
                    this.oddNotInEven.length === void 0 ||
                    this.oddNotInEven.length === 0
                ) {
                    const l = this.getReorderRows();
                    if (l[0] !== void 0 && l[1] !== void 0) {
                        const s = Array.from(l[0].classList);
                        const a = Array.from(l[1].classList);
                        this.evenNotInOdd = s.filter((r) => !a.includes(r));
                        this.oddNotInEven = a.filter((r) => !s.includes(r));
                    }
                }
            },
            init() {},
        };
    });

    Alpine.data('filterPillsHandler', (i) => ({
        localData: i || {},
        localFilterKey: '',
        localFilterTitle: '',
        isExternalFilter: false,
        shouldRenderAsHTML: false,
        shouldWatchPillValues: false,
        pillsSeparator: ',',
        pillValues: null,
        pillHasValues: false,
        displayString: '',
        generateLocalFilterPillImplodedValues(e) {
            if (typeof e !== 'undefined') {
                const t = '---tablepillsseparator---';
                const l = new RegExp(t, 'g');
                let s = Array.isArray(e) ? e.join(t) : e;
                if (!this.shouldRenderAsHTML) {
                    s = this.removeHTMLTags(s);
                }
                return s !== null && typeof s === 'string' ? s.replace(l, this.pillsSeparator) : '';
            }
            return '';
        },
        clearExternalFilterPill() {
            if (this.isExternalFilter) {
                this.externalFilterPillsVals[this.localFilterKey] = [];
                this.displayString = this.generateLocalFilterPillImplodedValues(this.externalFilterPillsVals[this.localFilterKey]);
                this.updatePillHasValues();
                this.resetSpecificFilter(this.localFilterKey);
            }
        },
        trigger: {
            '@filterpillupdate.window'(e) {
                this.watchForUpdateEvent(e);
            },
        },
        checkEventIsValid(e, t) {
            return this.tableName === e && this.localFilterKey === t;
        },
        watchForUpdateEvent(e) {
            if (this.checkEventIsValid(e.detail?.tableName ?? '', e.detail?.filterKey ?? '')) {
                let t = e.detail?.pillItem ?? '';
                if (!this.shouldRenderAsHTML) {
                    t = this.removeHTMLTags(t);
                }
                if (t !== '') {
                    if (this.isExternalFilter) {
                        const l = this.externalFilterPillsVals[this.localFilterKey] || [];
                        l.push(t);
                        this.updatePillValues(l);
                    } else {
                        this.updatePillValues(t);
                    }
                }
            }
        },
        updatePillValues(e) {
            this.pillValues = e;
            this.displayString = this.generateLocalFilterPillImplodedValues(e);
            this.updatePillHasValues();
            return this.displayString;
        },
        updatePillHasValues() {
            this.pillHasValues = this.displayString.length > 0;
        },
        init() {
            this.localFilterKey = this.localData.filterKey ?? 'unknown';
            this.localFilterTitle = this.localData.filterPillTitle ?? 'Unknown';
            this.pillsSeparator = this.localData.separator ?? ',';
            this.shouldWatchPillValues = Boolean(this.localData.watchForEvents ?? 0);
            this.isExternalFilter = Boolean(this.localData.isAnExternalLivewireFilter ?? 0);
            this.shouldRenderAsHTML = Boolean(this.localData.renderPillsAsHtml ?? 0);
            this.pillValues = this.localData.pillValues ?? null;
            this.$nextTick(() => {
                if (this.isExternalFilter) {
                    this.updatePillValues(this.externalFilterPillsVals?.[this.localFilterKey]);
                } else {
                    this.updatePillValues(this.pillValues);
                }
            });
            if (this.isExternalFilter && this.shouldWatchPillValues) {
                this.$watch('externalFilterPillsVals.' + this.localFilterKey, (e) => {
                    this.updatePillValues(e);
                });
            }
        },
    }));

    Alpine.data('tablesExternalFilter', (i, e) => {
        const validWire = hasValidWire(i);
        return {
            externalFilterKey: e,
            pillValues: [],
            optionsAvailable: validWire ? i.entangle('optionsAvailable') : {},
            optionsSelected: validWire ? i.entangle('optionsSelected').live : [],
            selectedItems: validWire ? i.entangle('selectedItems') : [],
            sendValueToPill(t) {
                const l = this.removeHTMLTags(t);
                this.$dispatch('filterpillupdate', {
                    tableName: this.tableName,
                    filterKey: this.externalFilterKey,
                    pillItem: l,
                });
            },
            overridePill(t) {
                const l = this.removeHTMLTags(t);
                this.$dispatch('filterpillupdate', {
                    tableName: this.tableName,
                    filterKey: this.externalFilterKey,
                    pillItem: l,
                });
            },
            syncItems(t) {
                this.pillValues = [];
                if (Array.isArray(t)) {
                    t.forEach((l) => {
                        this.pillValues.push(this.optionsAvailable?.[l]);
                    });
                }
                if (this.pillValues.length > 0) {
                    this.pillValues.sort();
                    this.syncExternalFilterPillsValues(this.externalFilterKey, this.pillValues);
                }
                this.optionsSelected = this.selectedItems;
                if (validWire) {
                    i.set('value', this.selectedItems);
                }
            },
            init() {
                this.selectedItems = this.optionsSelected;
                this.syncItems(this.selectedItems);
                this.$watch('selectedItems', (t) => this.syncItems(t));
            },
        };
    });
}

export function isTableElementInitialized(el) {
    if (!el || !Array.isArray(el._x_dataStack) || el._x_dataStack.length === 0) {
        return false;
    }

    return el._x_dataStack.some(
        (scope) =>
            scope &&
            typeof scope.setTableId === 'function' &&
            typeof scope.setAlpineBulkActions === 'function' &&
            typeof scope.setPrimaryKeyName === 'function' &&
            scope.__hasLivewireWire !== false
    );
}

export function resetAlpineSubtree(el) {
    if (!el) return;

    if (window.Alpine && typeof window.Alpine.destroyTree === 'function') {
        try {
            window.Alpine.destroyTree(el);
        } catch (_) {
            // Ignore cleanup errors on partially initialized subtrees
        }
    }

    const clearNode = (node) => {
        if (!node) return;
        delete node._x_marker;
        delete node._x_dataStack;
    };

    clearNode(el);
    if (typeof el.querySelectorAll === 'function') {
        el.querySelectorAll('*').forEach(clearNode);
    }
}

export function ensureDatatablesReady(root = document) {
    registerLivewireTableComponents(window.Alpine);

    if (!window.Alpine || typeof window.Alpine.initTree !== 'function') {
        return;
    }

    const scopeRoot = root && typeof root.querySelectorAll === 'function' ? root : document;
    const selector = '[x-data*="laravellivewiretable"]';
    const tables = [];

    if (scopeRoot instanceof Element && scopeRoot.matches(selector)) {
        tables.push(scopeRoot);
    }
    scopeRoot.querySelectorAll(selector).forEach((el) => tables.push(el));

    if (tables.length === 0) {
        initDataTableEnhancements(scopeRoot);
        return;
    }

    const livewireBootFinished = Boolean(window.Livewire?.initialRenderIsFinished);

    tables.forEach((el) => {
        const wireRoot = el.closest('[wire\\:id]');

        // Never call Alpine.initTree(el) before Livewire has mounted its enclosing [wire:id] component.
        // Initializing the inner table before wireRoot.__livewire exists causes "$wire is not defined"
        // and stamps _x_marker on the subtree, blocking Livewire's own initialization.
        if (!wireRoot) {
            return;
        }

        if (!wireRoot.__livewire) {
            if (livewireBootFinished) {
                try {
                    window.Alpine.initTree(wireRoot);
                } catch (_) {
                    // Wait for Livewire to mount wireRoot
                }
            }

            if (!wireRoot.__livewire) {
                return;
            }
        }

        if (!isTableElementInitialized(el)) {
            resetAlpineSubtree(el);
            try {
                window.Alpine.initTree(el);
            } catch (err) {
                console.warn('[Vibe UI DataTable] Re-init warning:', err);
            }
        }

        if (isTableElementInitialized(el)) {
            if (el.hasAttribute('x-cloak')) {
                el.removeAttribute('x-cloak');
            }
            const wrapperRoot = el.closest('.vibe-datatable-root');
            if (wrapperRoot && wrapperRoot.hasAttribute('x-cloak')) {
                wrapperRoot.removeAttribute('x-cloak');
            }

            const dtTable = Array.from(el.querySelectorAll('table[vibe\\:datatable\\:bulk-select="true"], table[vibe\\:datatable\\:drag-select="true"]')).find(
                (t) => t.closest('[x-data*="laravellivewiretable"]') === el
            );
            const firstTable = dtTable || el.querySelector('table');
            if (firstTable?.tBodies?.[0]) {
                animateTableBody(firstTable.tBodies[0]);
            }
            if (dtTable) {
                const resolveScope = () => el._x_dataStack?.find(
                    (s) => s && typeof s.setTableId === 'function' && typeof s.setAlpineBulkActions === 'function'
                );

                const rowCheckboxCache = new WeakMap();
                const getRowCheckbox = (tr) => {
                    let cb = rowCheckboxCache.get(tr);
                    if (cb === undefined) {
                        const candidates = Array.from(tr.querySelectorAll('td input[type="checkbox"][value]'));
                        cb = candidates.find((el) => el.closest('td')?.classList.contains('vibe-datatable-bulk-cell'))
                            || candidates.find((el) => el.getAttribute('role') !== 'switch' && !el.hasAttribute('switch'))
                            || null;
                        rowCheckboxCache.set(tr, cb);
                    }
                    return cb;
                };

                const dragMarkedRows = new Set();

                attachShiftDragRowSelection(dtTable, {
                    allowDrag: dtTable.getAttribute('vibe:datatable:drag-select') !== 'false' && dtTable.hasAttribute('vibe:datatable:drag-select'),
                    isEnabled: () => {
                        const s = resolveScope();
                        return Boolean(s && s.showBulkActionsAlpine && !s.currentlyReorderingStatus && dtTable.getAttribute('vibe:datatable:drag-select') === 'true');
                    },
                    isEscapeEnabled: () => {
                        const s = resolveScope();
                        return Boolean(s && s.showBulkActionsAlpine && !s.currentlyReorderingStatus);
                    },
                    getScrollContainer: (tbl) => tbl.closest('.overflow-y-auto, [data-vibe-scroll-container]'),
                    getRows: () => Array.from(dtTable.querySelectorAll('tbody > tr[rowpk]')).filter(
                        (tr) => tr.closest('table') === dtTable && Boolean(getRowCheckbox(tr))
                    ),
                    getRowKey: (tr) => String(tr.getAttribute('rowpk') || ''),
                    getSelectedKeys: () => {
                        const s = resolveScope();
                        return Array.isArray(s?.selectedItems) ? s.selectedItems.map(String) : [];
                    },
                    getSelectedCount: () => {
                        const s = resolveScope();
                        if (!s) return 0;
                        if (s.selectAllStatus) {
                            return Number(s.paginationTotalItemCount) || (Array.isArray(s.selectedItems) ? s.selectedItems.length : 0);
                        }
                        return Array.isArray(s.selectedItems) ? s.selectedItems.length : 0;
                    },
                    clearAllSelection: () => {
                        const s = resolveScope();
                        if (!s) return;
                        if (typeof s.clearSelected === 'function') {
                            s.clearSelected();
                        } else {
                            s.selectedItems = [];
                            s.selectAllStatus = false;
                        }
                        dtTable.querySelectorAll('tbody > tr[rowpk]').forEach((tr) => {
                            const cb = getRowCheckbox(tr);
                            if (cb && cb.checked) cb.checked = false;
                        });
                    },
                    onDragStart: (rowEntries) => {
                        for (const entry of rowEntries) {
                            if (entry.wasSelected) {
                                entry.tr.classList.add('is-selected');
                                dragMarkedRows.add(entry.tr);
                            }
                        }
                    },
                    onDragEnd: () => {
                        dragMarkedRows.forEach((tr) => tr.classList.remove('is-selected'));
                        dragMarkedRows.clear();
                    },
                    applyPreview: (tr, previewSelected) => {
                        const nextChecked = Boolean(previewSelected);
                        tr.classList.toggle('is-selected', nextChecked);
                        if (nextChecked) {
                            dragMarkedRows.add(tr);
                        } else {
                            dragMarkedRows.delete(tr);
                        }
                        const cb = getRowCheckbox(tr);
                        if (!cb) return;
                        if (!('_vibePreDragChecked' in cb)) {
                            cb._vibePreDragChecked = cb.checked;
                        }
                        if (cb.checked !== nextChecked) {
                            cb.checked = nextChecked;
                        }
                    },
                    clearPreview: (tr, { commit = false } = {}) => {
                        const cb = getRowCheckbox(tr);
                        if (!cb || !('_vibePreDragChecked' in cb)) return;
                        if (!commit) {
                            const prevChecked = Boolean(cb._vibePreDragChecked);
                            if (cb.checked !== prevChecked) {
                                cb.checked = prevChecked;
                            }
                        }
                        delete cb._vibePreDragChecked;
                    },
                    commitSelection: (nextKeys, meta) => {
                        const s = resolveScope();
                        if (!s) return;
                        const targetEntries = meta?.touchedEntries || meta?.rowEntries || [];
                        targetEntries.forEach((entry) => {
                            const cb = getRowCheckbox(entry.tr);
                            if (!cb) return;
                            const shouldSelect = nextKeys.has(entry.key);
                            if (cb.checked !== shouldSelect) {
                                cb.checked = shouldSelect;
                            }
                        });
                        s.selectedItems = Array.from(nextKeys);
                        if (meta?.deselectedAny) {
                            s.selectAllStatus = false;
                        }
                    },
                });
            }
        }
    });

    if (typeof HTMLElement === 'undefined' || !('focusGroup' in HTMLElement.prototype)) {
        const bars = root instanceof Element && root.matches('[data-vibe-bulk-toolbar]')
            ? [root]
            : Array.from((root || document).querySelectorAll('[data-vibe-bulk-toolbar]'));

        bars.forEach((bar) => {
            if (bar._vibeToolbarBound) return;
            bar._vibeToolbarBound = true;
            bar.addEventListener('keydown', (e) => {
                const items = Array.from(bar.querySelectorAll('button:not([disabled])')).filter((b) => b.offsetParent !== null);
                const idx = items.indexOf(document.activeElement);
                if (idx === -1 || items.length < 2) return;
                const rtl = getComputedStyle(bar).direction === 'rtl';
                const step = e.key === (rtl ? 'ArrowLeft' : 'ArrowRight') ? 1 : (e.key === (rtl ? 'ArrowRight' : 'ArrowLeft') ? -1 : 0);
                const targetIdx = e.key === 'Home' ? 0 : (e.key === 'End' ? items.length - 1 : (step ? (idx + step + items.length) % items.length : -1));
                if (targetIdx !== -1) {
                    e.preventDefault();
                    items[targetIdx]?.focus();
                }
            });
        });
    }

    initDataTableEnhancements(scopeRoot);
}

const boundDtResizableTables = new WeakSet();
const boundDtColReorderTables = new WeakSet();

function dtMoveNodeBefore(container, item, refNode) {
    if (!container || !item) return;
    if ('moveBefore' in Element.prototype && typeof container.moveBefore === 'function') {
        try {
            container.moveBefore(item, refNode || null);
            return;
        } catch {
            // Fall through to standard DOM move
        }
    }
    if (refNode) {
        refNode.before(item);
    } else {
        container.append(item);
    }
}

function dtReadStorage(storageKey, suffix) {
    if (!storageKey || typeof window === 'undefined') return null;
    try {
        const raw = window.localStorage.getItem(`${storageKey}:${suffix}`);
        return raw ? JSON.parse(raw) : null;
    } catch {
        return null;
    }
}

function dtWriteStorage(storageKey, suffix, value) {
    if (!storageKey || typeof window === 'undefined') return;
    try {
        if (!value || (typeof value === 'object' && Object.keys(value).length === 0)) {
            window.localStorage.removeItem(`${storageKey}:${suffix}`);
        } else {
            window.localStorage.setItem(`${storageKey}:${suffix}`, JSON.stringify(value));
        }
    } catch {
        // Ignore storage quota/privacy errors
    }
}

function dtClampWidth(val, min, max) {
    const rounded = Math.round(val);
    const withMin = Math.max(min, rounded);
    return Number.isFinite(max) && max >= min ? Math.min(max, withMin) : withMin;
}

function dtEnsureColgroup(tableEl) {
    const ths = Array.from(tableEl.querySelectorAll(':scope > thead > tr:first-child > th'));
    if (ths.length === 0) return { ths: [], cols: [] };
    let colgroup = tableEl.querySelector(':scope > colgroup');
    if (!colgroup) {
        colgroup = document.createElement('colgroup');
        tableEl.insertBefore(colgroup, tableEl.firstChild);
    }
    while (colgroup.children.length < ths.length) {
        colgroup.appendChild(document.createElement('col'));
    }
    while (colgroup.children.length > ths.length) {
        colgroup.lastElementChild?.remove();
    }
    return { ths, cols: Array.from(colgroup.children) };
}

function dtSyncTableWidth(tableEl, activeColIndex = -1, snapshotWidths = null) {
    const cols = Array.from(tableEl.querySelectorAll(':scope > colgroup > col'));
    if (cols.length === 0) return;
    const ths = Array.from(tableEl.querySelectorAll(':scope > thead > tr:first-child > th'));
    const lastIdx = cols.length - 1;
    const colWidths = [];
    let total = 0;
    let hasAll = true;
    for (let i = 0; i < cols.length; i++) {
        const key = ths[i]?.getAttribute('vibe:datatable:col-key') || '';
        const parsed = parseFloat(cols[i].style.width);
        const snap = key && snapshotWidths ? snapshotWidths[key] : undefined;
        const val = Number.isFinite(parsed) && parsed > 0 ? parsed : (typeof snap === 'number' && Number.isFinite(snap) && snap > 0 ? snap : 0);
        if (val > 0) {
            colWidths.push(val);
            total += val;
        } else {
            colWidths.push(0);
            hasAll = false;
        }
    }
    if (total === 0) {
        tableEl.style.width = '';
        return;
    }
    const wrapperWidth = tableEl.parentElement?.clientWidth || 0;
    if (hasAll && wrapperWidth > 0 && total < wrapperWidth && activeColIndex !== lastIdx) {
        for (let i = 0; i < lastIdx; i++) {
            cols[i].style.width = `${Math.round(colWidths[i])}px`;
        }
        cols[lastIdx].style.width = '';
        tableEl.style.width = '100%';
    } else if (hasAll && total > 0) {
        for (let i = 0; i < cols.length; i++) {
            cols[i].style.width = `${Math.round(colWidths[i])}px`;
        }
        tableEl.style.width = `${Math.round(total)}px`;
    } else if (wrapperWidth > 0 && total < wrapperWidth) {
        tableEl.style.width = '100%';
    }
}

function dtApplyWidths(tableEl, widths) {
    const { ths, cols } = dtEnsureColgroup(tableEl);
    let hasAny = false;
    ths.forEach((th, idx) => {
        const key = th.getAttribute('vibe:datatable:col-key');
        const w = key ? widths[key] : undefined;
        if (typeof w === 'number' && Number.isFinite(w) && w > 0) {
            cols[idx].style.width = `${Math.round(w)}px`;
            hasAny = true;
        } else {
            cols[idx].style.width = '';
        }
    });
    tableEl.classList.toggle('vibe-datatable-resized', hasAny);
    if (hasAny) {
        dtSyncTableWidth(tableEl);
    } else {
        tableEl.style.width = '';
    }
}

function dtCommitColumnOrder(tableEl, orderedKeys, fromIdx, toIdx) {
    const wireRoot = tableEl.closest('[wire\\:id]');
    const wireId = wireRoot?.getAttribute('wire:id');
    const component = wireId && window.Livewire?.find ? window.Livewire.find(wireId) : null;
    if (component && typeof component.call === 'function') {
        component.call('updateColumnOrder', orderedKeys);
        return;
    }
    const { cols } = dtEnsureColgroup(tableEl);
    const colgroup = tableEl.querySelector(':scope > colgroup');
    if (colgroup && cols[fromIdx]) {
        const refCol = toIdx > fromIdx ? (cols[toIdx + 1] || null) : (cols[toIdx] || null);
        dtMoveNodeBefore(colgroup, cols[fromIdx], refCol);
    }
    tableEl.querySelectorAll(':scope > thead > tr, :scope > tbody > tr, :scope > tfoot > tr').forEach((tr) => {
        const cells = Array.from(tr.children);
        const srcCell = cells[fromIdx];
        if (!srcCell) return;
        const refCell = toIdx > fromIdx ? (cells[toIdx + 1] || null) : (cells[toIdx] || null);
        dtMoveNodeBefore(tr, srcCell, refCell);
    });
}

function dtClearColDropMarkers(tableEl) {
    tableEl.querySelectorAll('.vibe-table-col-dragging, .vibe-table-col-drop-start, .vibe-table-col-drop-end').forEach((el) => {
        el.classList.remove('vibe-table-col-dragging', 'vibe-table-col-drop-start', 'vibe-table-col-drop-end');
    });
}

function initDataTableEnhancements(root = document) {
    if (typeof document === 'undefined') return;
    const scope = root && typeof root.querySelectorAll === 'function' ? root : document;

    const resizableTables = [];
    if (scope instanceof Element && scope.matches('table[vibe\\:datatable\\:resizable="true"]')) {
        resizableTables.push(scope);
    }
    scope.querySelectorAll('table[vibe\\:datatable\\:resizable="true"]').forEach((t) => resizableTables.push(t));

    resizableTables.forEach((tableEl) => {
        const storageKey = tableEl.getAttribute('vibe:datatable:storage-key') || '';
        if (!tableEl._vibeDtWidths) {
            const stored = dtReadStorage(storageKey, 'widths');
            tableEl._vibeDtWidths = stored && typeof stored === 'object' && !Array.isArray(stored) ? { ...stored } : {};
        }
        dtApplyWidths(tableEl, tableEl._vibeDtWidths);

        if (boundDtResizableTables.has(tableEl)) return;
        boundDtResizableTables.add(tableEl);

        const defaultMin = parseInt(tableEl.getAttribute('vibe:datatable:min-col-width') || '64', 10) || 64;
        let dragState = null;

        const commitWidths = () => {
            dtWriteStorage(storageKey, 'widths', tableEl._vibeDtWidths);
            tableEl.dispatchEvent(new CustomEvent('vibe-datatable-column-resize', {
                bubbles: true,
                detail: { widths: { ...tableEl._vibeDtWidths } },
            }));
        };

        const cleanupResize = (commit) => {
            if (!dragState) return;
            const st = dragState;
            dragState = null;
            if (st.rafId !== null) cancelAnimationFrame(st.rafId);
            document.body.classList.remove('vibe-body-col-resizing');
            st.handle.classList.remove('is-resizing');
            document.removeEventListener('pointermove', onPointerMove);
            document.removeEventListener('pointerup', onPointerUp);
            document.removeEventListener('pointercancel', onPointerCancel);
            document.removeEventListener('keydown', onEscapeKey, true);
            try {
                if (st.handle.hasPointerCapture?.(st.pointerId)) {
                    st.handle.releasePointerCapture(st.pointerId);
                }
            } catch {}

            if (commit) {
                tableEl._vibeDtWidths[st.key] = st.currentWidth;
                if (st.colEl) st.colEl.style.width = `${st.currentWidth}px`;
                dtSyncTableWidth(tableEl, st.colIdx, tableEl._vibeDtWidths);
                syncPinnedTableColumns(tableEl, { pinAttr: 'vibe:datatable:pin', hasPinnedClass: 'vibe-datatable-has-pinned' });
                commitWidths();
            } else if (st.colEl) {
                const prev = tableEl._vibeDtWidths[st.key];
                st.colEl.style.width = prev ? `${prev}px` : '';
                if (Object.keys(tableEl._vibeDtWidths).length === 0) {
                    tableEl.classList.remove('vibe-datatable-resized');
                    tableEl.style.width = '';
                } else {
                    dtSyncTableWidth(tableEl, -1, tableEl._vibeDtWidths);
                }
                syncPinnedTableColumns(tableEl, { pinAttr: 'vibe:datatable:pin', hasPinnedClass: 'vibe-datatable-has-pinned' });
            }
        };

        const onPointerMove = (e) => {
            if (!dragState || e.pointerId !== dragState.pointerId) return;
            const deltaRaw = e.clientX - dragState.startX;
            const delta = dragState.rtl ? -deltaRaw : deltaRaw;
            dragState.currentWidth = dtClampWidth(dragState.startWidth + delta, dragState.min, dragState.max);
            if (dragState.rafId === null) {
                const st = dragState;
                let ran = false;
                const id = requestAnimationFrame(() => {
                    ran = true;
                    if (!dragState) return;
                    dragState.rafId = null;
                    if (dragState.colEl) dragState.colEl.style.width = `${dragState.currentWidth}px`;
                    dtSyncTableWidth(tableEl, dragState.colIdx, tableEl._vibeDtWidths);
                });
                if (!ran && dragState === st) {
                    st.rafId = id;
                }
            }
        };

        const onPointerUp = (e) => {
            if (!dragState || e.pointerId !== dragState.pointerId) return;
            cleanupResize(true);
        };

        const onPointerCancel = (e) => {
            if (!dragState || e.pointerId !== dragState.pointerId) return;
            cleanupResize(false);
        };

        const onEscapeKey = (e) => {
            if (e.key === 'Escape' && dragState) {
                e.preventDefault();
                e.stopPropagation();
                cleanupResize(false);
            }
        };

        tableEl.addEventListener('pointerdown', (e) => {
            const handle = e.target?.closest?.('[vibe\\:datatable\\:resize-handle]');
            if (!handle || handle.closest('table') !== tableEl) return;
            if (e.button !== 0 || dragState) return;
            const th = handle.closest('th');
            if (!th) return;
            const key = th.getAttribute('vibe:datatable:col-key');
            if (!key) return;

            e.preventDefault();
            e.stopPropagation();

            const { ths, cols } = dtEnsureColgroup(tableEl);
            const idx = ths.indexOf(th);
            if (idx < 0) return;

            ths.forEach((otherTh, i) => {
                const otherKey = otherTh.getAttribute('vibe:datatable:col-key');
                if (otherKey && !tableEl._vibeDtWidths[otherKey]) {
                    const rectW = otherTh.getBoundingClientRect().width;
                    if (rectW > 0) {
                        tableEl._vibeDtWidths[otherKey] = dtClampWidth(rectW, defaultMin, Infinity);
                        if (cols[i]) cols[i].style.width = `${tableEl._vibeDtWidths[otherKey]}px`;
                    }
                }
            });

            const startWidth = dtClampWidth(tableEl._vibeDtWidths[key] || th.getBoundingClientRect().width || 120, defaultMin, Infinity);
            const rtl = typeof getComputedStyle === 'function' && getComputedStyle(tableEl).direction === 'rtl';

            dragState = {
                pointerId: e.pointerId,
                key,
                colIdx: idx,
                colEl: cols[idx] || null,
                handle,
                startX: e.clientX,
                startWidth,
                currentWidth: startWidth,
                min: defaultMin,
                max: Infinity,
                rtl,
                rafId: null,
            };

            tableEl.classList.add('vibe-datatable-resized');
            document.body.classList.add('vibe-body-col-resizing');
            handle.classList.add('is-resizing');
            try { handle.setPointerCapture?.(e.pointerId); } catch {}

            document.addEventListener('pointermove', onPointerMove);
            document.addEventListener('pointerup', onPointerUp);
            document.addEventListener('pointercancel', onPointerCancel);
            document.addEventListener('keydown', onEscapeKey, true);
        });

        tableEl.addEventListener('dblclick', (e) => {
            const handle = e.target?.closest?.('[vibe\\:datatable\\:resize-handle]');
            if (!handle || handle.closest('table') !== tableEl) return;
            const th = handle.closest('th');
            const key = th?.getAttribute('vibe:datatable:col-key');
            if (!key) return;
            e.preventDefault();
            e.stopPropagation();
            delete tableEl._vibeDtWidths[key];
            dtApplyWidths(tableEl, tableEl._vibeDtWidths);
            commitWidths();
        });

        tableEl.addEventListener('keydown', (e) => {
            const handle = e.target?.closest?.('[vibe\\:datatable\\:resize-handle]');
            if (!handle || handle.closest('table') !== tableEl) return;
            const th = handle.closest('th');
            const key = th?.getAttribute('vibe:datatable:col-key');
            if (!key) return;

            if (e.key === 'Home') {
                e.preventDefault();
                delete tableEl._vibeDtWidths[key];
                dtApplyWidths(tableEl, tableEl._vibeDtWidths);
                commitWidths();
                return;
            }
            if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
            e.preventDefault();
            const rtl = typeof getComputedStyle === 'function' && getComputedStyle(tableEl).direction === 'rtl';
            const step = e.shiftKey ? 32 : 12;
            const delta = (e.key === 'ArrowRight' ? step : -step) * (rtl ? -1 : 1);
            const current = tableEl._vibeDtWidths[key] || th.getBoundingClientRect().width || 120;
            tableEl._vibeDtWidths[key] = dtClampWidth(current + delta, defaultMin, Infinity);
            dtApplyWidths(tableEl, tableEl._vibeDtWidths);
            commitWidths();
        });
    });

    const reorderTables = [];
    if (scope instanceof Element && scope.matches('table[vibe\\:datatable\\:column-reorder="true"]')) {
        reorderTables.push(scope);
    }
    scope.querySelectorAll('table[vibe\\:datatable\\:column-reorder="true"]').forEach((t) => reorderTables.push(t));

    reorderTables.forEach((tableEl) => {
        if (boundDtColReorderTables.has(tableEl)) return;
        boundDtColReorderTables.add(tableEl);

        let colDrag = null;
        let kbGrab = null;

        const getKeyedHeaders = () => Array.from(tableEl.querySelectorAll(':scope > thead > tr:first-child > th'))
            .map((th, idx) => ({ th, idx, key: th.getAttribute('vibe:datatable:col-key') }))
            .filter((entry) => Boolean(entry.key));

        const cleanupColDrag = (commit) => {
            if (!colDrag) return;
            const st = colDrag;
            colDrag = null;
            document.body.classList.remove('vibe-body-table-reordering');
            dtClearColDropMarkers(tableEl);
            document.removeEventListener('pointermove', onColMove);
            document.removeEventListener('pointerup', onColUp);
            document.removeEventListener('pointercancel', onColCancel);
            document.removeEventListener('keydown', onColEsc, true);
            try {
                if (st.handle.hasPointerCapture?.(st.pointerId)) {
                    st.handle.releasePointerCapture(st.pointerId);
                }
            } catch {}

            if (st.active && !st.immediate) {
                const suppressClick = (clickEvt) => {
                    clickEvt.preventDefault();
                    clickEvt.stopPropagation();
                };
                document.addEventListener('click', suppressClick, true);
                setTimeout(() => document.removeEventListener('click', suppressClick, true), 0);
            }

            if (st.active && commit && st.targetKey && st.targetKey !== st.sourceKey) {
                const entries = getKeyedHeaders();
                const keys = entries.map((en) => en.key);
                const fromKeyIdx = keys.indexOf(st.sourceKey);
                let toKeyIdx = keys.indexOf(st.targetKey);
                if (fromKeyIdx !== -1 && toKeyIdx !== -1) {
                    const [moved] = keys.splice(fromKeyIdx, 1);
                    if (st.placeAfter && fromKeyIdx > toKeyIdx) toKeyIdx += 1;
                    if (!st.placeAfter && fromKeyIdx < toKeyIdx) toKeyIdx -= 1;
                    keys.splice(Math.max(0, Math.min(keys.length, toKeyIdx)), 0, moved);
                    const fromDomIdx = entries[fromKeyIdx].idx;
                    const toDomIdx = entries[Math.max(0, Math.min(entries.length - 1, toKeyIdx))].idx;
                    dtCommitColumnOrder(tableEl, keys, fromDomIdx, toDomIdx);
                    syncPinnedTableColumns(tableEl, { pinAttr: 'vibe:datatable:pin', hasPinnedClass: 'vibe-datatable-has-pinned' });
                    tableEl.dispatchEvent(new CustomEvent('vibe-datatable-column-reorder', {
                        bubbles: true,
                        detail: { order: keys },
                    }));
                }
            }
        };

        const activateColDrag = () => {
            if (!colDrag || colDrag.active) return;
            colDrag.active = true;
            colDrag.sourceTh.classList.add('vibe-table-col-dragging');
            document.body.classList.add('vibe-body-table-reordering');
            try { colDrag.handle.setPointerCapture?.(colDrag.pointerId); } catch {}
        };

        const onColMove = (e) => {
            if (!colDrag || e.pointerId !== colDrag.pointerId) return;
            if (!colDrag.active) {
                if (Math.abs(e.clientX - colDrag.startX) < 5) return;
                activateColDrag();
            }
            const entries = getKeyedHeaders();
            if (entries.length < 2) return;
            const rtl = typeof getComputedStyle === 'function' && getComputedStyle(tableEl).direction === 'rtl';
            let target = null;
            for (const entry of entries) {
                const r = entry.th.getBoundingClientRect();
                if (e.clientX >= r.left && e.clientX <= r.right) {
                    const mid = r.left + r.width / 2;
                    target = { entry, after: rtl ? e.clientX < mid : e.clientX >= mid };
                    break;
                }
            }
            dtClearColDropMarkers(tableEl);
            colDrag.sourceTh.classList.add('vibe-table-col-dragging');
            if (target && target.entry.key !== colDrag.sourceKey) {
                colDrag.targetKey = target.entry.key;
                colDrag.placeAfter = target.after;
                target.entry.th.classList.add(target.after ? 'vibe-table-col-drop-end' : 'vibe-table-col-drop-start');
            } else {
                colDrag.targetKey = null;
            }
        };

        const onColUp = (e) => {
            if (!colDrag || e.pointerId !== colDrag.pointerId) return;
            cleanupColDrag(true);
        };

        const onColCancel = (e) => {
            if (!colDrag || e.pointerId !== colDrag.pointerId) return;
            cleanupColDrag(false);
        };

        const onColEsc = (e) => {
            if (colDrag?.active && e.key === 'Escape') {
                e.preventDefault();
                e.stopPropagation();
                cleanupColDrag(false);
            }
        };

        tableEl.addEventListener('pointerdown', (e) => {
            if (e.button !== 0 || colDrag) return;
            const target = e.target;
            if (target?.closest?.('[vibe\\:datatable\\:resize-handle], input, select, textarea, label')) return;
            const gripHandle = target?.closest?.('[vibe\\:datatable\\:col-handle]');
            const th = gripHandle ? gripHandle.closest('th') : target?.closest?.('th[vibe\\:datatable\\:col-key]');
            if (!th || th.closest('table') !== tableEl) return;
            const key = th.getAttribute('vibe:datatable:col-key');
            if (!key) return;

            const immediate = Boolean(gripHandle);
            if (immediate) {
                e.preventDefault();
                e.stopPropagation();
            }

            colDrag = {
                pointerId: e.pointerId,
                handle: gripHandle || th,
                sourceTh: th,
                sourceKey: key,
                startX: e.clientX,
                immediate,
                active: immediate,
                targetKey: null,
                placeAfter: false,
            };
            if (immediate) {
                th.classList.add('vibe-table-col-dragging');
                document.body.classList.add('vibe-body-table-reordering');
                try { colDrag.handle.setPointerCapture?.(e.pointerId); } catch {}
            }

            document.addEventListener('pointermove', onColMove);
            document.addEventListener('pointerup', onColUp);
            document.addEventListener('pointercancel', onColCancel);
            document.addEventListener('keydown', onColEsc, true);
        });

        tableEl.addEventListener('keydown', (e) => {
            const handle = e.target?.closest?.('[vibe\\:datatable\\:col-handle]');
            if (!handle || handle.closest('table') !== tableEl) return;
            const th = handle.closest('th');
            const key = th?.getAttribute('vibe:datatable:col-key');
            if (!key) return;

            if (e.key === ' ' || e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation();
                if (kbGrab && kbGrab.key === key) {
                    kbGrab = null;
                    handle.setAttribute('aria-pressed', 'false');
                    th.classList.remove('vibe-table-col-dragging');
                } else {
                    if (kbGrab) {
                        kbGrab.handle.setAttribute('aria-pressed', 'false');
                        kbGrab.th.classList.remove('vibe-table-col-dragging');
                    }
                    kbGrab = { handle, th, key };
                    handle.setAttribute('aria-pressed', 'true');
                    th.classList.add('vibe-table-col-dragging');
                }
                return;
            }

            if (e.key === 'Escape' && kbGrab && kbGrab.key === key) {
                e.preventDefault();
                e.stopPropagation();
                kbGrab = null;
                handle.setAttribute('aria-pressed', 'false');
                th.classList.remove('vibe-table-col-dragging');
                return;
            }

            if (kbGrab && kbGrab.key === key && (e.key === 'ArrowLeft' || e.key === 'ArrowRight')) {
                e.preventDefault();
                e.stopPropagation();
                const rtl = typeof getComputedStyle === 'function' && getComputedStyle(tableEl).direction === 'rtl';
                const delta = (e.key === 'ArrowRight' ? 1 : -1) * (rtl ? -1 : 1);
                const entries = getKeyedHeaders();
                const keys = entries.map((en) => en.key);
                const fromKeyIdx = keys.indexOf(key);
                const toKeyIdx = fromKeyIdx + delta;
                if (fromKeyIdx !== -1 && toKeyIdx >= 0 && toKeyIdx < keys.length) {
                    const [moved] = keys.splice(fromKeyIdx, 1);
                    keys.splice(toKeyIdx, 0, moved);
                    dtCommitColumnOrder(tableEl, keys, entries[fromKeyIdx].idx, entries[toKeyIdx].idx);
                    syncPinnedTableColumns(tableEl, { pinAttr: 'vibe:datatable:pin', hasPinnedClass: 'vibe-datatable-has-pinned' });
                    tableEl.dispatchEvent(new CustomEvent('vibe-datatable-column-reorder', {
                        bubbles: true,
                        detail: { order: keys },
                    }));
                    queueMicrotask(() => {
                        const refreshed = tableEl.querySelector(`th[vibe\\:datatable\\:col-key="${CSS.escape ? CSS.escape(key) : key}"] [vibe\\:datatable\\:col-handle]`);
                        refreshed?.focus?.({ preventScroll: true });
                    });
                }
            }
        });
    });

    const stickyOrPinnedTables = new Set();
    if (scope instanceof Element && scope.matches('table[vibe\\:datatable\\:pinned="true"], table.vibe-datatable-sticky-header, table.vibe-datatable-sticky-footer')) {
        stickyOrPinnedTables.add(scope);
    }
    scope.querySelectorAll('table[vibe\\:datatable\\:pinned="true"], table.vibe-datatable-sticky-header, table.vibe-datatable-sticky-footer').forEach((t) => stickyOrPinnedTables.add(t));
    stickyOrPinnedTables.forEach((tableEl) => {
        syncPinnedTableColumns(tableEl, { pinAttr: 'vibe:datatable:pin', hasPinnedClass: 'vibe-datatable-has-pinned' });
    });
}

// Expose global helpers for VibeServiceProvider and Blade hooks
window.VibeRegisterDataTableComponents = registerLivewireTableComponents;
window.VibeInitDataTable = ensureDatatablesReady;

if (window.Alpine) {
    registerLivewireTableComponents(window.Alpine);
}

const scheduledEnsureRoots = new WeakMap();

const scheduleEnsureDatatables = (root = document) => {
    const target = root || document;
    ensureDatatablesReady(target);
    const existing = scheduledEnsureRoots.get(target);
    if (existing && (existing.rafId !== null || existing.timerId !== null)) {
        return;
    }
    const entry = { rafId: null, timerId: null };
    scheduledEnsureRoots.set(target, entry);
    if (typeof requestAnimationFrame === 'function') {
        entry.rafId = requestAnimationFrame(() => {
            entry.rafId = null;
            ensureDatatablesReady(target);
        });
    }
    entry.timerId = setTimeout(() => {
        entry.timerId = null;
        ensureDatatablesReady(target);
    }, 60);
};

const bindLivewireHooks = () => {
    if (!window.Livewire || typeof window.Livewire.hook !== 'function') return;
    if (window.__vibeDatatableLivewireHookRegistered) return;
    window.__vibeDatatableLivewireHookRegistered = true;

    const pendingMorphRoots = new Set();
    let morphFlushScheduled = false;
    const relevantSelector = '[x-data*="laravellivewiretable"], table[vibe\\:datatable\\:resizable="true"], table[vibe\\:datatable\\:column-reorder="true"], table[vibe\\:datatable\\:pinned="true"]';

    const queueMorphReady = (el, fromNodeUpdate = false) => {
        const target = el instanceof Element
            ? (el.closest('[wire\\:id]') || el.closest('.vibe-datatable-root') || el)
            : document;
        if (pendingMorphRoots.has(document) || pendingMorphRoots.has(target)) {
            return;
        }
        if (fromNodeUpdate && target instanceof Element) {
            if (!target.matches('[x-data*="laravellivewiretable"]') && !target.querySelector(relevantSelector)) {
                return;
            }
        }
        pendingMorphRoots.add(target);
        if (morphFlushScheduled) return;
        morphFlushScheduled = true;
        queueMicrotask(() => {
            morphFlushScheduled = false;
            const roots = pendingMorphRoots.has(document) ? [document] : Array.from(pendingMorphRoots);
            pendingMorphRoots.clear();
            roots.forEach((r) => ensureDatatablesReady(r));
        });
    };

    window.Livewire.hook('morph.updated', ({ el }) => {
        queueMorphReady(el, true);
    });

    window.Livewire.hook('morphed', ({ el }) => {
        queueMorphReady(el, false);
        if (pendingPageAnimCount === 0) return;
        const scope = el instanceof Element ? (el.closest('[wire\\:id]') || el) : document;
        const tables = scope.matches?.('table') ? [scope] : Array.from(scope.querySelectorAll?.('table') || []);
        tables.forEach((tbl) => {
            if (!pendingPageAnimTables.has(tbl)) return;
            pendingPageAnimTables.delete(tbl);
            pendingPageAnimCount = Math.max(0, pendingPageAnimCount - 1);
            if (tbl.tBodies?.[0]) {
                animateTableBody(tbl.tBodies[0], { force: true });
            }
        });
    });
};

bindPageClickTracker();

// Register Alpine component definitions BEFORE Livewire/Alpine walks the DOM tree
document.addEventListener('alpine:init', () => {
    registerLivewireTableComponents(window.Alpine, true);
});

document.addEventListener('livewire:init', () => {
    registerLivewireTableComponents(window.Alpine);
    bindLivewireHooks();
});

// Run tree verification ONLY AFTER Livewire/Alpine initial boot or SPA navigation finishes
document.addEventListener('livewire:initialized', () => {
    bindLivewireHooks();
    scheduleEnsureDatatables(document);
});

document.addEventListener('alpine:initialized', () => {
    scheduleEnsureDatatables(document);
});

document.addEventListener('livewire:navigated', () => {
    bindLivewireHooks();
    scheduleEnsureDatatables(document);
});

// If this module was loaded on-demand (e.g. via @pushOnce('head') during wire:navigate) after Livewire booted
if (window.Livewire?.initialRenderIsFinished) {
    bindLivewireHooks();
    scheduleEnsureDatatables(document);
}

window.dispatchEvent(new CustomEvent('vibe-datatable-ready'));
