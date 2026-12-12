<div
    x-ref="contextMenu"
    x-show="contextMenuEnabled && ctxMenu.open"
    x-cloak
    focusgroup="menu nomemory"
    aria-label="{{ $i18n['context_menu_label'] ?? 'Calendar actions' }}"
    :style="'left: ' + ctxMenu.x + 'px; top: ' + ctxMenu.y + 'px;'"
    @keydown="handleMenuKeydown($event)"
    @contextmenu.prevent.stop
    class="vibe-context-menu vibe-calendar-context-menu fixed z-100 min-w-52 max-w-68 rounded-xl border border-border bg-popover text-popover-foreground p-1.5 shadow-xl"
>
    <div class="px-2.5 py-1.5 mb-1 border-b border-border/60">
        <template x-if="ctxMenu.targetEvent">
            <div class="flex items-center gap-2 min-w-0">
                <span class="size-2 rounded-full shrink-0" :class="ctxMenu.targetEvent.style.dot" aria-hidden="true"></span>
                <span class="text-xs font-semibold text-foreground truncate" x-text="ctxMenu.targetEvent.title"></span>
            </div>
        </template>
        <template x-if="!ctxMenu.targetEvent">
            <p class="text-xs font-semibold text-muted-foreground tabular-nums truncate" x-text="ctxMenu.targetTime ? ctxMenu.targetDate + ' · ' + ctxMenu.targetTime : ctxMenu.targetDate"></p>
        </template>
    </div>

    <template x-if="ctxMenu.targetEvent">
        <div class="flex flex-col gap-0.5">
            <button
                type="button"
                role="menuitem"
                @click="openEditEventModal(ctxMenu.targetEvent)"
                class="vibe-context-item w-full flex items-center gap-2 px-2.5 py-1.5 text-sm rounded-md text-popover-foreground hover:bg-muted focus-visible:bg-muted focus-visible:outline-none transition-colors cursor-pointer text-left"
            >
                <svg class="size-4 shrink-0 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 20h9" />
                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />
                </svg>
                <span>{{ $i18n['edit_event'] ?? 'Edit Event' }}</span>
            </button>

            <button
                type="button"
                role="menuitem"
                @click="deleteCalendarEvent(ctxMenu.targetEvent)"
                class="vibe-context-item w-full flex items-center gap-2 px-2.5 py-1.5 text-sm rounded-md text-destructive hover:bg-destructive/10 focus-visible:bg-destructive/10 focus-visible:outline-none transition-colors cursor-pointer text-left"
            >
                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 6h18" />
                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                </svg>
                <span>{{ $i18n['delete_event'] ?? 'Delete Event' }}</span>
            </button>

            <hr aria-hidden="true" class="my-1 border-t border-border/60" />

            <button
                type="button"
                role="menuitem"
                @click="openCreateEventModal(ctxMenu.targetDate, ctxMenu.targetTime)"
                class="vibe-context-item w-full flex items-center gap-2 px-2.5 py-1.5 text-sm rounded-md text-popover-foreground hover:bg-muted focus-visible:bg-muted focus-visible:outline-none transition-colors cursor-pointer text-left"
            >
                <svg class="size-4 shrink-0 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
                <span>{{ $i18n['add_event'] ?? 'Add Event' }}</span>
            </button>
        </div>
    </template>

    <template x-if="!ctxMenu.targetEvent">
        <div class="flex flex-col gap-0.5">
            <button
                type="button"
                role="menuitem"
                @click="openCreateEventModal(ctxMenu.targetDate, ctxMenu.targetTime)"
                class="vibe-context-item w-full flex items-center gap-2 px-2.5 py-1.5 text-sm rounded-md text-popover-foreground hover:bg-muted focus-visible:bg-muted focus-visible:outline-none transition-colors cursor-pointer text-left"
            >
                <svg class="size-4 shrink-0 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
                <span>{{ $i18n['add_event'] ?? 'Add Event' }}</span>
            </button>

            <template x-if="ctxMenu.dayEvents && ctxMenu.dayEvents.length > 0">
                <button
                    type="button"
                    role="menuitem"
                    @click="closeContextMenu(); openOverflowDay({ iso: ctxMenu.targetDate, events: ctxMenu.dayEvents })"
                    class="vibe-context-item w-full flex items-center gap-2 px-2.5 py-1.5 text-sm rounded-md text-popover-foreground hover:bg-muted focus-visible:bg-muted focus-visible:outline-none transition-colors cursor-pointer text-left"
                >
                    <svg class="size-4 shrink-0 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="18" x="3" y="4" rx="2" />
                        <path d="M16 2v4M8 2v4M3 10h18" />
                    </svg>
                    <span x-text="(@js($i18n['view_day_events'] ?? 'View Events (:count)')).replace(':count', ctxMenu.dayEvents.length)"></span>
                </button>
            </template>
        </div>
    </template>
</div>
