<dialog
    id="{{ $calendarId }}-modal"
    closedby="any"
    aria-labelledby="{{ $calendarId }}-modal-title"
    class="vibe-modal {{ $detailModal ? 'vibe-calendar-dialog' : 'vibe-calendar-form-dialog' }} m-auto w-[calc(100%-2rem)] sm:max-w-md bg-card text-card-foreground border border-border shadow-xl p-0 overflow-hidden backdrop:bg-black/55 backdrop:backdrop-blur-xs"
    @close="onDialogClose()"
    @pointerdown="handleDialogPointerDown($event)"
    @pointerup="handleDialogPointerUp($event)"
>
    @if ($detailModal)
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

            <div class="flex items-center justify-between gap-2 px-5 py-3.5 bg-muted/25 border-t border-border/80">
                <div class="flex items-center gap-2">
                    <template x-if="contextMenuEnabled">
                        <vibe:button
                            type="button"
                            variant="destructive"
                            size="sm"
                            :x-data="false"
                            @click="deleteCalendarEvent(activeEvent)"
                        >
                            {{ $i18n['delete'] ?? 'Delete' }}
                        </vibe:button>
                    </template>
                    <template x-if="contextMenuEnabled">
                        <vibe:button
                            type="button"
                            variant="secondary"
                            size="sm"
                            :x-data="false"
                            @click="openEditEventModal(activeEvent)"
                        >
                            {{ $i18n['edit'] ?? 'Edit' }}
                        </vibe:button>
                    </template>
                </div>

                <div class="flex items-center gap-2">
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
        </div>
        </template>
    @endif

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
                        @contextmenu.prevent.stop="openContextMenu($event, { date: overflowDay.iso, event: ev, dayEvents: overflowDay.events })"
                    >
                        <span class="flex items-center gap-2 min-w-0">
                            <span class="size-2 rounded-full shrink-0" :class="ev.style.dot" aria-hidden="true"></span>
                            <span class="font-medium truncate" x-text="ev.title"></span>
                        </span>
                        <span class="font-mono text-[11px] opacity-80 shrink-0 tabular-nums" x-text="ev.timeLabel"></span>
                    </button>
                </template>
            </div>

            <div class="flex justify-between items-center gap-2 px-5 py-3 bg-muted/25 border-t border-border/80">
                <div>
                    <template x-if="contextMenuEnabled">
                        <vibe:button
                            type="button"
                            variant="secondary"
                            size="sm"
                            :x-data="false"
                            @click="openCreateEventModal(overflowDay.iso)"
                        >
                            {{ $i18n['add_event'] ?? 'Add Event' }}
                        </vibe:button>
                    </template>
                </div>
                <vibe:button type="button" variant="secondary" size="sm" :x-data="false" @click="closeDialog()">
                    {{ $i18n['close'] ?? 'Close' }}
                </vibe:button>
            </div>
        </div>
    </template>

    {{-- Create / Edit Event Form Mode --}}
    <template x-if="formMode">
        <form @submit.prevent="submitEventForm()" class="flex flex-col">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-border/80">
                <h3
                    id="{{ $calendarId }}-modal-title"
                    class="text-base font-semibold text-foreground"
                    x-text="formMode === 'edit' ? @js($i18n['edit_event'] ?? 'Edit Event') : @js($i18n['add_event'] ?? 'Add Event')"
                ></h3>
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

            <div class="px-5 py-4 space-y-3.5 text-sm">
                <div class="space-y-1.5">
                    <label for="{{ $calendarId }}-evt-title" class="block text-xs font-medium text-foreground">
                        {{ $i18n['form']['title'] ?? 'Event Title' }}
                    </label>
                    <input
                        id="{{ $calendarId }}-evt-title"
                        x-ref="eventTitleInput"
                        type="text"
                        required
                        x-model="eventForm.title"
                        placeholder="{{ $i18n['form']['title_placeholder'] ?? 'e.g. Design Review' }}"
                        class="w-full h-9 rounded-lg border border-input bg-background px-3 text-sm text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    />
                    <p x-show="formError" x-text="formError" class="text-xs text-destructive"></p>
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-medium text-foreground cursor-pointer select-none">
                    <input
                        type="checkbox"
                        x-model="eventForm.allDay"
                        class="size-4 rounded border border-input accent-primary cursor-pointer"
                    />
                    <span>{{ $i18n['form']['all_day'] ?? 'All-day event' }}</span>
                </label>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label for="{{ $calendarId }}-evt-start-date" class="block text-xs font-medium text-muted-foreground">
                            {{ $i18n['form']['start_date'] ?? 'Start Date' }}
                        </label>
                        <input
                            id="{{ $calendarId }}-evt-start-date"
                            type="date"
                            x-model="eventForm.startDate"
                            class="w-full h-9 rounded-lg border border-input bg-background px-2.5 text-xs text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </div>
                    <div class="space-y-1">
                        <label for="{{ $calendarId }}-evt-end-date" class="block text-xs font-medium text-muted-foreground">
                            {{ $i18n['form']['end_date'] ?? 'End Date' }}
                        </label>
                        <input
                            id="{{ $calendarId }}-evt-end-date"
                            type="date"
                            x-model="eventForm.endDate"
                            class="w-full h-9 rounded-lg border border-input bg-background px-2.5 text-xs text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </div>
                </div>

                <div x-show="!eventForm.allDay" class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label for="{{ $calendarId }}-evt-start-time" class="block text-xs font-medium text-muted-foreground">
                            {{ $i18n['form']['start_time'] ?? 'Start Time' }}
                        </label>
                        <input
                            id="{{ $calendarId }}-evt-start-time"
                            type="time"
                            x-model="eventForm.startTime"
                            class="w-full h-9 rounded-lg border border-input bg-background px-2.5 text-xs text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </div>
                    <div class="space-y-1">
                        <label for="{{ $calendarId }}-evt-end-time" class="block text-xs font-medium text-muted-foreground">
                            {{ $i18n['form']['end_time'] ?? 'End Time' }}
                        </label>
                        <input
                            id="{{ $calendarId }}-evt-end-time"
                            type="time"
                            x-model="eventForm.endTime"
                            class="w-full h-9 rounded-lg border border-input bg-background px-2.5 text-xs text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </div>
                </div>

                <div x-show="categories.length > 0" class="space-y-1">
                    <label for="{{ $calendarId }}-evt-cat" class="block text-xs font-medium text-muted-foreground">
                        {{ $i18n['form']['category'] ?? 'Category' }}
                    </label>
                    <select
                        id="{{ $calendarId }}-evt-cat"
                        x-model="eventForm.category"
                        class="w-full h-9 rounded-lg border border-input bg-background px-2.5 text-xs text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    >
                        <option value="">{{ $i18n['form']['no_category'] ?? 'None' }}</option>
                        <template x-for="c in categories" :key="c.key">
                            <option :value="c.key" x-text="c.label"></option>
                        </template>
                    </select>
                </div>

                <div x-show="!eventForm.category" class="space-y-1.5">
                    <span class="block text-xs font-medium text-muted-foreground">{{ $i18n['form']['color'] ?? 'Accent Color' }}</span>
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach ([['primary', 'bg-primary'], ['info', 'bg-info'], ['success', 'bg-success'], ['warning', 'bg-warning'], ['destructive', 'bg-destructive'], ['violet', 'bg-violet-500'], ['secondary', 'bg-muted-foreground']] as [$cKey, $cDot])
                            <button
                                type="button"
                                @click="eventForm.color = @js($cKey)"
                                class="inline-flex items-center justify-center size-6 rounded-full border transition-transform cursor-pointer"
                                :class="eventForm.color === @js($cKey) ? 'border-foreground scale-110 ring-2 ring-ring' : 'border-border/80 opacity-80 hover:opacity-100'"
                                aria-label="{{ $cKey }}"
                            >
                                <span class="size-3.5 rounded-full {{ $cDot }}" aria-hidden="true"></span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-1">
                    <label for="{{ $calendarId }}-evt-loc" class="block text-xs font-medium text-muted-foreground">
                        {{ $i18n['form']['location'] ?? 'Location' }}
                    </label>
                    <input
                        id="{{ $calendarId }}-evt-loc"
                        type="text"
                        x-model="eventForm.location"
                        placeholder="{{ $i18n['form']['location_placeholder'] ?? 'Optional room or link...' }}"
                        class="w-full h-9 rounded-lg border border-input bg-background px-3 text-xs text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    />
                </div>

                <div class="space-y-1">
                    <label for="{{ $calendarId }}-evt-desc" class="block text-xs font-medium text-muted-foreground">
                        {{ $i18n['form']['description'] ?? 'Description' }}
                    </label>
                    <textarea
                        id="{{ $calendarId }}-evt-desc"
                        rows="2"
                        x-model="eventForm.description"
                        placeholder="{{ $i18n['form']['description_placeholder'] ?? 'Add optional notes...' }}"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-xs text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring resize-y"
                    ></textarea>
                </div>
            </div>

            <div class="flex items-center justify-between gap-2 px-5 py-3.5 bg-muted/25 border-t border-border/80">
                <div>
                    <template x-if="formMode === 'edit'">
                        <vibe:button
                            type="button"
                            variant="destructive"
                            size="sm"
                            :x-data="false"
                            @click="deleteCalendarEvent({ id: eventForm.id, title: eventForm.title })"
                        >
                            {{ $i18n['delete'] ?? 'Delete' }}
                        </vibe:button>
                    </template>
                </div>
                <div class="flex items-center gap-2">
                    <vibe:button type="button" variant="secondary" size="sm" :x-data="false" @click="closeDialog()">
                        {{ $i18n['cancel'] ?? 'Cancel' }}
                    </vibe:button>
                    <vibe:button type="submit" variant="primary" size="sm" :x-data="false">
                        <span x-text="formMode === 'edit' ? @js($i18n['save_changes'] ?? 'Save Changes') : @js($i18n['create_event'] ?? 'Create Event')"></span>
                    </vibe:button>
                </div>
            </div>
        </form>
    </template>
</dialog>
