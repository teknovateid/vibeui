<div
    x-show="currentView === 'month'"
    role="grid"
    aria-label="{{ $i18n['views']['month'] ?? 'Month' }}"
    class="vibe-calendar-month w-full overflow-x-auto"
>
    <div class="min-w-168">
        {{-- Weekday Column Headers --}}
        <div role="row" class="grid grid-cols-7 border-b border-border/80 bg-muted/30">
            <template x-for="day in weekdayHeaders" :key="day.dow">
                <div
                    role="columnheader"
                    class="px-2 py-2 text-center text-[11px] font-semibold uppercase tracking-wider text-muted-foreground"
                    :class="weekendTint && day.isWeekend ? 'text-muted-foreground/75' : ''"
                    x-text="day.label"
                ></div>
            </template>
        </div>

        {{-- 6-Week Date Grid --}}
        <div class="grid grid-cols-7 divide-x divide-y divide-border/60 border-b border-border/60">
            <template x-for="cell in monthCells" :key="cell.iso">
                <div
                    role="gridcell"
                    class="vibe-calendar-cell relative min-h-24 sm:min-h-28 p-1.5 transition-colors flex flex-col gap-1"
                    :class="{
                        'bg-muted/20 text-muted-foreground': !cell.isCurrentMonth,
                        'bg-muted/10': cell.isCurrentMonth && weekendTint && cell.isWeekend,
                        'bg-primary/5': cell.isToday,
                        'opacity-30': !cell.visible,
                    }"
                >
                    <div class="flex items-center justify-between gap-1">
                        <button
                            type="button"
                            class="vibe-calendar-day-btn inline-flex items-center justify-center size-6 rounded-full text-xs font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            :tabindex="cell.isFocused ? 0 : -1"
                            :aria-current="cell.isToday ? 'date' : null"
                            :aria-label="cell.iso + (cell.events.length ? ' (' + cell.events.length + ')' : '')"
                            :class="cell.isToday
                                ? 'bg-primary text-primary-foreground font-semibold'
                                : (cell.isCurrentMonth ? 'text-foreground hover:bg-muted' : 'text-muted-foreground/70 hover:bg-muted/60')"
                            @click="handleDateClick(cell.iso, null)"
                            @keydown="handleGridKeydown($event, cell.iso)"
                            x-text="cell.day"
                        ></button>
                    </div>

                    <div class="flex flex-col gap-1 min-w-0">
                        <template x-for="ev in cell.visibleEvents" :key="ev.id + '-' + cell.iso">
                            <button
                                type="button"
                                class="vibe-calendar-event-chip w-full flex items-center gap-1.5 rounded-md border px-1.5 py-0.5 text-left text-[11px] font-medium transition-colors cursor-pointer min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                :class="ev.style.chip"
                                :title="ev.title + ' • ' + ev.timeLabel"
                                :aria-label="ev.title + ', ' + ev.timeLabel"
                                @click.stop="handleEventClick(ev, cell.iso)"
                            >
                                <span class="size-1.5 rounded-full shrink-0" :class="ev.style.dot" aria-hidden="true"></span>
                                <span
                                    x-show="ev.startTimeText"
                                    class="shrink-0 font-mono text-[10px] opacity-80 tabular-nums"
                                    x-text="ev.startTimeText"
                                ></span>
                                <span class="min-w-0 flex-1 truncate" x-text="ev.title"></span>
                            </button>
                        </template>

                        <template x-if="cell.overflowCount > 0">
                            <button
                                type="button"
                                class="w-full text-left px-1.5 py-0.5 text-[11px] font-medium text-muted-foreground hover:text-foreground hover:bg-muted/60 rounded-md transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                @click.stop="openOverflowDay(cell)"
                                x-text="cell.moreLabel"
                            ></button>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
