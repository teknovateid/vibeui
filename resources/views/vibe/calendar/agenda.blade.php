<div x-show="currentView === 'agenda'" x-cloak class="vibe-calendar-agenda p-3.5 sm:p-4">
    <template x-if="agendaGroups.length === 0">
        <div>
            @if (isset($emptySlot) && $emptySlot->isNotEmpty())
                {{ $emptySlot }}
            @else
                <vibe:empty
                    variant="dashed"
                    size="sm"
                    :title="$resolvedEmptyTitle"
                    :description="$resolvedEmptyDesc"
                />
            @endif
        </div>
    </template>

    <div x-show="agendaGroups.length > 0" class="space-y-4">
        <template x-for="group in agendaGroups" :key="'agenda-' + group.iso">
            <div class="rounded-xl border border-border/80 bg-background/60 overflow-hidden">
                <div
                    @contextmenu.prevent="openContextMenu($event, { date: group.iso, dayEvents: group.events })"
                    class="flex items-center justify-between gap-2 px-3.5 py-2 border-b border-border/60"
                    :class="group.isToday ? 'bg-primary/8' : 'bg-muted/35'"
                >
                    <div class="flex items-center gap-2">
                        <span
                            class="inline-flex items-center justify-center size-7 rounded-full text-xs font-bold tabular-nums"
                            :class="group.isToday ? 'bg-primary text-primary-foreground' : 'bg-muted text-foreground'"
                            x-text="group.dayNumber"
                        ></span>
                        <div class="leading-tight">
                            <span class="text-xs font-semibold text-foreground" x-text="group.dayName"></span>
                            <span class="text-xs text-muted-foreground ml-1" x-text="group.monthShort"></span>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="text-[11px] font-mono text-muted-foreground hover:text-foreground cursor-pointer rounded px-1.5 py-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        @click="handleDateClick(group.iso, null)"
                        x-text="group.iso"
                    ></button>
                </div>

                <div class="divide-y divide-border/50">
                    <template x-for="ev in group.events" :key="'ag-ev-' + ev.id + '-' + group.iso">
                        <button
                            type="button"
                            class="w-full flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-3.5 py-2.5 text-left hover:bg-muted/40 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-ring"
                            @click="handleEventClick(ev, group.iso)"
                            @contextmenu.prevent.stop="openContextMenu($event, { date: group.iso, event: ev, dayEvents: group.events })"
                        >
                            <div class="flex items-start sm:items-center gap-2.5 min-w-0">
                                <span class="size-2.5 rounded-full shrink-0 mt-1 sm:mt-0" :class="ev.style.dot" aria-hidden="true"></span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-medium text-foreground truncate" x-text="ev.title"></p>
                                    <p
                                        x-show="ev.location"
                                        class="text-xs text-muted-foreground truncate mt-0.5"
                                        x-text="ev.location"
                                    ></p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0 pl-5 sm:pl-0">
                                <span
                                    x-show="ev.categoryLabel"
                                    class="inline-flex items-center rounded-md px-2 py-0.5 text-[11px] font-medium"
                                    :class="ev.style.badge"
                                    x-text="ev.categoryLabel"
                                ></span>
                                <span class="text-xs font-mono text-muted-foreground tabular-nums" x-text="ev.timeLabel"></span>
                            </div>
                        </button>
                    </template>
                </div>
            </div>
        </template>
    </div>
</div>
