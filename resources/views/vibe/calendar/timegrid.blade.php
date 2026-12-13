<div
    x-show="currentView === 'week' || currentView === 'day'"
    x-cloak
    class="vibe-calendar-timegrid w-full overflow-x-auto"
>
    <div :class="currentView === 'week' ? 'min-w-176' : 'w-full'">
        {{-- Sticky Day Headers & All-Day Strip --}}
        <div
            class="grid border-b border-border/80 bg-muted/25"
            :style="'grid-template-columns: 4rem repeat(' + activeTimeGridDays.length + ', minmax(0, 1fr));'"
        >
            <div class="px-2 py-2.5 text-[10px] font-medium uppercase tracking-wider text-muted-foreground border-r border-border/60 flex items-center justify-end">
                {{ $i18n['all_day'] ?? 'All day' }}
            </div>
            <template x-for="day in activeTimeGridDays" :key="'tg-head-' + day.iso">
                <div
                    @contextmenu.prevent="openContextMenu($event, { date: day.iso })"
                    class="border-r last:border-r-0 border-border/60 px-2 py-2 flex flex-col gap-1.5"
                >
                    <button
                        type="button"
                        :aria-current="day.isToday ? 'date' : null"
                        class="inline-flex items-center gap-1.5 text-left cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-md px-1 py-0.5 self-start hover:bg-muted/60"
                        @click="handleDateClick(day.iso, null)"
                    >
                        <span class="text-[11px] font-medium text-muted-foreground uppercase" x-text="day.dayLabel"></span>
                        <span
                            class="inline-flex items-center justify-center size-6 rounded-full text-xs font-semibold tabular-nums"
                            :class="day.isToday ? 'bg-primary text-primary-foreground' : 'text-foreground'"
                            x-text="day.day"
                        ></span>
                    </button>

                    <div class="flex flex-col gap-1 min-w-0">
                        <template x-for="ev in getDayAllDayEvents(day.iso)" :key="'allday-' + ev.id + '-' + day.iso">
                            <button
                                type="button"
                                class="w-full flex items-center gap-1.5 rounded-md border border-l-[3px] px-1.5 py-0.5 text-left text-[11px] font-medium transition-colors cursor-pointer min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                :class="ev.style.chip"
                                :title="ev.title"
                                @click.stop="handleEventClick(ev, day.iso)"
                                @contextmenu.prevent.stop="openContextMenu($event, { date: day.iso, event: ev })"
                            >
                                <span class="size-1.5 rounded-full shrink-0" :class="ev.style.dot" aria-hidden="true"></span>
                                <span class="min-w-0 flex-1 truncate" x-text="ev.title"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        {{-- Scrollable Timed Rows --}}
        <div
            class="grid relative max-h-128 overflow-y-auto scrollbar"
            :style="'grid-template-columns: 4rem repeat(' + activeTimeGridDays.length + ', minmax(0, 1fr));'"
        >
            {{-- Left Sticky Hour Gutter --}}
            <div class="border-r border-border/60 bg-background/80 select-none">
                <template x-for="h in hours" :key="'gutter-' + h.hour">
                    <div
                        class="relative pr-2 text-right border-b border-border/40"
                        :style="'height: ' + hourHeight + 'px;'"
                    >
                        <span
                            class="text-[10px] font-mono text-muted-foreground tabular-nums relative -top-2 bg-card px-0.5"
                            x-text="h.label"
                        ></span>
                    </div>
                </template>
            </div>

            {{-- Day Time Columns --}}
            <template x-for="day in activeTimeGridDays" :key="'tg-col-' + day.iso">
                <div
                    class="relative border-r last:border-r-0 border-border/60"
                    :class="weekendTint && day.isWeekend ? 'bg-muted/10' : ''"
                    :style="'height: ' + (hours.length * hourHeight) + 'px;'"
                >
                    {{-- Background Clickable Hour Slots --}}
                    <template x-for="h in hours" :key="'slot-' + day.iso + '-' + h.hour">
                        <button
                            type="button"
                            class="block w-full border-b border-border/40 hover:bg-muted/35 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-ring"
                            :style="'height: ' + hourHeight + 'px;'"
                            :aria-label="day.iso + ' ' + h.label"
                            @click="handleDateClick(day.iso, h.label)"
                            @contextmenu.prevent.stop="openContextMenu($event, { date: day.iso, time: h.label })"
                        ></button>
                    </template>

                    {{-- Concurrent Overlap-Solved Timed Event Blocks --}}
                    <template x-for="ev in getDayTimedBlocks(day.iso)" :key="'timed-' + ev.id + '-' + day.iso">
                        <button
                            type="button"
                            class="vibe-calendar-timed-event absolute z-10 rounded-md px-2 py-1 text-left shadow-2xs transition-colors cursor-pointer overflow-hidden focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            :class="ev.style.block"
                            :style="ev.styleAttr"
                            :title="ev.title + ' (' + ev.timeLabel + ')'"
                            @click.stop="handleEventClick(ev, day.iso)"
                            @contextmenu.prevent.stop="openContextMenu($event, { date: day.iso, time: ev.startTimeText, event: ev })"
                        >
                            <p class="text-[11px] font-semibold leading-tight truncate" x-text="ev.title"></p>
                            <p
                                x-show="ev.heightPx >= 36"
                                class="text-[10px] font-mono opacity-80 leading-tight truncate tabular-nums mt-0.5"
                                x-text="ev.timeLabel"
                            ></p>
                        </button>
                    </template>
                </div>
            </template>
        </div>
    </div>
</div>
