<div
    x-show="currentView === 'month'"
    role="grid"
    aria-label="{{ $i18n['views']['month'] ?? 'Month' }}"
    class="vibe-calendar-month w-full overflow-x-auto"
>
    <div class="min-w-2xl">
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
        <div>
            <template x-for="weekOffset in [0, 7, 14, 21, 28, 35]" :key="'week-' + weekOffset">
                <div role="row" class="grid grid-cols-7 border-b border-border/60 last:border-b-0">
                    <template x-for="cell in monthCells.slice(weekOffset, weekOffset + 7)" :key="cell.iso">
                        <div
                            role="gridcell"
                            @click="if ($event.target === $event.currentTarget) handleDateClick(cell.iso, null)"
                            @contextmenu.prevent="openContextMenu($event, { date: cell.iso, dayEvents: cell.events })"
                            class="vibe-calendar-cell relative min-h-24 sm:min-h-28 p-1.5 border-r border-border/60 last:border-r-0 transition-colors flex flex-col gap-1.5"
                            :class="{
                                'bg-muted/20 text-muted-foreground': !cell.isCurrentMonth,
                                'bg-primary/4': cell.isToday,
                                'bg-muted/10': !cell.isToday && cell.isCurrentMonth && weekendTint && cell.isWeekend,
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
                            @keydown="
                                if (($event.shiftKey && $event.key === 'F10') || $event.key === 'ContextMenu') {
                                    $event.preventDefault();
                                    openContextMenu($event, { date: cell.iso, dayEvents: cell.events });
                                } else {
                                    handleGridKeydown($event, cell.iso);
                                }
                            "
                            x-text="cell.day"
                        ></button>
                    </div>

                    <div class="flex flex-col gap-1 min-w-0">
                        <template x-for="ev in cell.visibleEvents" :key="ev.id + '-' + cell.iso">
                            <button
                                type="button"
                                class="vibe-calendar-event-chip w-full flex flex-col gap-0.5 rounded-md border border-l-[3px] px-2 py-1 text-left transition-colors cursor-pointer min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                :class="ev.style.chip"
                                :title="ev.title + ' • ' + ev.timeLabel"
                                :aria-label="ev.title + ', ' + ev.timeLabel"
                                @click.stop="handleEventClick(ev, cell.iso)"
                                @contextmenu.prevent.stop="openContextMenu($event, { date: cell.iso, event: ev, dayEvents: cell.events })"
                                @keydown="if (($event.shiftKey && $event.key === 'F10') || $event.key === 'ContextMenu') { $event.preventDefault(); $event.stopPropagation(); openContextMenu($event, { date: cell.iso, event: ev, dayEvents: cell.events }); }"
                            >
                                <template x-if="ev.startTimeText">
                                    <span class="inline-flex items-center gap-1 text-[10px] font-medium text-muted-foreground tabular-nums leading-none">
                                        <span class="size-1.5 rounded-full shrink-0" :class="ev.style.dot" aria-hidden="true"></span>
                                        <span x-text="ev.startTimeText"></span>
                                    </span>
                                </template>
                                <span
                                    x-show="ev.startTimeText"
                                    class="text-[11px] font-medium text-foreground leading-snug line-clamp-2 wrap-break-word"
                                    x-text="ev.title"
                                ></span>

                                <span x-show="!ev.startTimeText" class="flex items-start gap-1.5 min-w-0">
                                    <span class="size-1.5 rounded-full shrink-0 mt-1" :class="ev.style.dot" aria-hidden="true"></span>
                                    <span class="text-[11px] font-medium text-foreground leading-snug line-clamp-2 wrap-break-word" x-text="ev.title"></span>
                                </span>
                            </button>
                        </template>

                        <template x-if="cell.overflowCount > 0">
                            <button
                                type="button"
                                class="w-full text-left px-2 py-0.5 text-[11px] font-medium text-muted-foreground hover:text-foreground hover:bg-muted/60 rounded-md transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                @click.stop="openOverflowDay(cell)"
                                x-text="cell.moreLabel"
                            ></button>
                        </template>
                    </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>
</div>
