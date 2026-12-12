<dialog
    id="{{ $calendarId }}-modal"
    closedby="any"
    aria-labelledby="{{ $calendarId }}-modal-title"
    class="vibe-modal vibe-calendar-dialog m-auto w-[calc(100%-2rem)] sm:max-w-md bg-card text-card-foreground border border-border shadow-xl p-0 overflow-hidden backdrop:bg-black/55 backdrop:backdrop-blur-xs"
    @close="onDialogClose()"
    @pointerdown="handleDialogPointerDown($event)"
    @pointerup="handleDialogPointerUp($event)"
>
    {{-- Single Event Detail Mode --}}
    <template x-if="activeEvent">
        <div class="flex flex-col">
            <div class="flex items-start justify-between gap-3 px-5 py-4 border-b border-border/80">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2 flex-wrap mb-1">
                        <span class="size-2.5 rounded-full shrink-0" :class="activeEvent.style.dot" aria-hidden="true"></span>
                        <span
                            x-show="activeEvent.categoryLabel"
                            class="inline-flex items-center rounded-md px-2 py-0.5 text-[11px] font-medium"
                            :class="activeEvent.style.badge"
                            x-text="activeEvent.categoryLabel"
                        ></span>
                    </div>
                    <h3
                        id="{{ $calendarId }}-modal-title"
                        class="text-base font-semibold text-foreground leading-snug"
                        x-text="activeEvent.title"
                    ></h3>
                </div>
                <vibe:button
                    type="button"
                    variant="secondary"
                    size="icon-xs"
                    :x-data="false"
                    @click="closeDialog()"
                    aria-label="{{ $i18n['close'] ?? 'Close' }}"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </vibe:button>
            </div>

            <div class="px-5 py-4 space-y-3 text-sm">
                <div class="flex items-start gap-2.5 text-foreground">
                    <svg class="size-4 text-muted-foreground shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                    <div class="min-w-0">
                        <p class="text-[11px] uppercase tracking-wider text-muted-foreground">{{ $i18n['when'] ?? 'When' }}</p>
                        <p class="font-medium tabular-nums" x-text="activeEvent.startIso + (activeEvent.timeLabel ? ' · ' + activeEvent.timeLabel : '')"></p>
                    </div>
                </div>

                <template x-if="activeEvent.location">
                    <div class="flex items-start gap-2.5 text-foreground">
                        <svg class="size-4 text-muted-foreground shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        <div class="min-w-0">
                            <p class="text-[11px] uppercase tracking-wider text-muted-foreground">{{ $i18n['location'] ?? 'Location' }}</p>
                            <p class="font-medium wrap-break-word" x-text="activeEvent.location"></p>
                        </div>
                    </div>
                </template>

                <template x-if="activeEvent.description">
                    <div class="pt-1 border-t border-border/60">
                        <p class="text-[11px] uppercase tracking-wider text-muted-foreground mb-1">{{ $i18n['description'] ?? 'Description' }}</p>
                        <p class="text-sm text-muted-foreground leading-relaxed whitespace-pre-line" x-text="activeEvent.description"></p>
                    </div>
                </template>
            </div>

            <div class="flex items-center justify-end gap-2 px-5 py-3.5 bg-muted/25 border-t border-border/80">
                <template x-if="activeEvent.url && /^(https?:\/\/|\/)/i.test(activeEvent.url)">
                    <vibe:button
                        href="#"
                        :navigate="false"
                        variant="primary"
                        size="sm"
                        :x-data="false"
                        ::href="/^(https?:\/\/|\/)/i.test(activeEvent.url || '') ? activeEvent.url : '#'"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        {{ $i18n['open_link'] ?? 'Open Link' }}
                    </vibe:button>
                </template>
                <vibe:button
                    type="button"
                    variant="secondary"
                    size="sm"
                    :x-data="false"
                    @click="closeDialog()"
                >
                    {{ $i18n['close'] ?? 'Close' }}
                </vibe:button>
            </div>
        </div>
    </template>

    {{-- Overflow "+N more" Day Events List Mode --}}
    <template x-if="!activeEvent && overflowDay">
        <div class="flex flex-col">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-border/80">
                <h3 id="{{ $calendarId }}-modal-title" class="text-sm font-semibold text-foreground" x-text="overflowDay.title"></h3>
                <vibe:button
                    type="button"
                    variant="secondary"
                    size="icon-xs"
                    :x-data="false"
                    @click="closeDialog()"
                    aria-label="{{ $i18n['close'] ?? 'Close' }}"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </vibe:button>
            </div>

            <div class="p-4 space-y-2 max-h-80 overflow-y-auto scrollbar">
                <template x-for="ev in overflowDay.events" :key="'ov-' + ev.id">
                    <button
                        type="button"
                        class="w-full flex items-center justify-between gap-2.5 rounded-lg border px-3 py-2 text-left text-xs transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        :class="ev.style.chip"
                        @click="handleEventClick(ev, overflowDay.iso)"
                    >
                        <span class="flex items-center gap-2 min-w-0">
                            <span class="size-2 rounded-full shrink-0" :class="ev.style.dot" aria-hidden="true"></span>
                            <span class="font-medium truncate" x-text="ev.title"></span>
                        </span>
                        <span class="font-mono text-[11px] opacity-80 shrink-0 tabular-nums" x-text="ev.timeLabel"></span>
                    </button>
                </template>
            </div>

            <div class="flex justify-end px-5 py-3 bg-muted/25 border-t border-border/80">
                <vibe:button type="button" variant="secondary" size="sm" :x-data="false" @click="closeDialog()">
                    {{ $i18n['close'] ?? 'Close' }}
                </vibe:button>
            </div>
        </div>
    </template>
</dialog>
