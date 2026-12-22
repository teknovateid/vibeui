<dialog
    id="{{ $calendarId }}-modal"
    closedby="any"
    aria-labelledby="{{ $calendarId }}-modal-title"
    class="vibe-modal {{ $detailModal ? 'vibe-calendar-dialog' : 'vibe-calendar-form-dialog' }} m-auto w-[calc(100%-2rem)] sm:max-w-md max-h-[calc(100dvh-2rem)] bg-card text-card-foreground border border-border shadow-2xl p-0 overflow-hidden backdrop:bg-black/60 backdrop:backdrop-blur-xs"
    @cancel="if ($el.querySelector('[popover]:popover-open')) { $event.preventDefault(); }"
    @close="onDialogClose()"
    @pointerdown="handleDialogPointerDown($event)"
    @pointerup="handleDialogPointerUp($event)"
>
    @if ($detailModal)
        {{-- Single Event Detail Mode --}}
        <template x-if="activeEvent">
            <div class="flex flex-col">
                <vibe:modal.header class="flex-row items-start justify-between gap-3 px-5 py-4 space-y-0">
                    <div class="min-w-0 flex-1 space-y-1.5">
                        <template x-if="activeEvent.categoryLabel">
                            <div>
                                <vibe:badge
                                    variant="secondary"
                                    size="sm"
                                    class="gap-1.5 font-medium"
                                    ::class="activeEvent.style.badge"
                                >
                                    <span class="size-1.5 rounded-full shrink-0" :class="activeEvent.style.dot" aria-hidden="true"></span>
                                    <span x-text="activeEvent.categoryLabel"></span>
                                </vibe:badge>
                            </div>
                        </template>
                        <div class="flex items-center gap-2 min-w-0">
                            <span
                                x-show="!activeEvent.categoryLabel"
                                class="size-2.5 rounded-full shrink-0"
                                :class="activeEvent.style.dot"
                                aria-hidden="true"
                            ></span>
                            <h3
                                id="{{ $calendarId }}-modal-title"
                                class="text-base font-semibold tracking-tight text-foreground leading-snug wrap-break-word"
                                x-text="activeEvent.title"
                            ></h3>
                        </div>
                    </div>
                    <vibe:button
                        type="button"
                        variant="ghost"
                        size="icon-sm"
                        class="text-muted-foreground hover:text-foreground rounded-lg shrink-0"
                        :x-data="false"
                        @click="closeDialog()"
                        aria-label="{{ $i18n['close'] ?? 'Close' }}"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </vibe:button>
                </vibe:modal.header>

                <vibe:modal.content class="px-5 py-4 space-y-4 text-sm">
                    <div class="rounded-xl border border-border/70 bg-muted/25 divide-y divide-border/60">
                        <div class="flex items-center gap-3 px-3.5 py-2.5">
                            <span class="size-8 rounded-lg bg-background border border-border/60 flex items-center justify-center shrink-0 text-muted-foreground">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-muted-foreground">{{ $i18n['when'] ?? 'When' }}</p>
                                <p
                                    class="text-sm font-medium text-foreground tabular-nums mt-0.5"
                                    x-text="(activeEvent.endIso && activeEvent.endIso > activeEvent.startIso) ? activeEvent.timeLabel : (activeEvent.startIso + (activeEvent.timeLabel ? ' · ' + activeEvent.timeLabel : ''))"
                                ></p>
                            </div>
                        </div>

                        <template x-if="activeEvent.location">
                            <div class="flex items-center gap-3 px-3.5 py-2.5">
                                <span class="size-8 rounded-lg bg-background border border-border/60 flex items-center justify-center shrink-0 text-muted-foreground">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-muted-foreground">{{ $i18n['location'] ?? 'Location' }}</p>
                                    <p class="text-sm font-medium text-foreground wrap-break-word mt-0.5" x-text="activeEvent.location"></p>
                                </div>
                            </div>
                        </template>
                    </div>

                    <template x-if="activeEvent.description">
                        <div class="space-y-1.5 px-0.5">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-muted-foreground">{{ $i18n['description'] ?? 'Description' }}</p>
                            <p class="text-sm text-muted-foreground leading-relaxed whitespace-pre-line" x-text="activeEvent.description"></p>
                        </div>
                    </template>
                </vibe:modal.content>

                <vibe:modal.footer class="justify-between gap-2 px-5 py-3.5 bg-muted/25">
                    <div class="flex items-center gap-1.5">
                        <template x-if="contextMenuEnabled">
                            <vibe:button
                                type="button"
                                variant="secondary"
                                size="sm"
                                :x-data="false"
                                @click="openEditEventModal(activeEvent)"
                            >
                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 20h9" />
                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                </svg>
                                <span>{{ $i18n['edit'] ?? 'Edit' }}</span>
                            </vibe:button>
                        </template>
                        <template x-if="contextMenuEnabled">
                            <vibe:button
                                type="button"
                                variant="ghost"
                                size="sm"
                                class="text-destructive hover:bg-destructive/10 hover:text-destructive"
                                :x-data="false"
                                @click="deleteCalendarEvent(activeEvent)"
                            >
                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 6h18" />
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                </svg>
                                <span>{{ $i18n['delete'] ?? 'Delete' }}</span>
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
                </vibe:modal.footer>
            </div>
        </template>
    @endif

    {{-- Overflow "+N more" Day Events List Mode --}}
    <template x-if="!activeEvent && overflowDay">
        <div class="flex flex-col">
            <vibe:modal.header class="flex-row items-center justify-between gap-3 px-5 py-4 space-y-0">
                <h3 id="{{ $calendarId }}-modal-title" class="text-base font-semibold tracking-tight text-foreground" x-text="overflowDay.title"></h3>
                <vibe:button
                    type="button"
                    variant="ghost"
                    size="icon-sm"
                    class="text-muted-foreground hover:text-foreground rounded-lg shrink-0"
                    :x-data="false"
                    @click="closeDialog()"
                    aria-label="{{ $i18n['close'] ?? 'Close' }}"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </vibe:button>
            </vibe:modal.header>

            <vibe:modal.content class="px-5 py-4 space-y-2 max-h-80 text-sm">
                <template x-for="ev in overflowDay.events" :key="'ov-' + ev.id">
                    <button
                        type="button"
                        class="w-full flex items-center justify-between gap-2.5 rounded-lg border border-l-[3px] px-3 py-2 text-left text-xs transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        :class="ev.style.chip"
                        @click="handleEventClick(ev, overflowDay.iso)"
                        @contextmenu.prevent.stop="openContextMenu($event, { date: overflowDay.iso, event: ev, dayEvents: overflowDay.events })"
                    >
                        <span class="flex items-center gap-2 min-w-0">
                            <span class="size-2 rounded-full shrink-0" :class="ev.style.dot" aria-hidden="true"></span>
                            <span class="font-medium truncate" x-text="ev.title"></span>
                        </span>
                        <span class="text-[11px] font-medium opacity-80 shrink-0 tabular-nums" x-text="ev.timeLabel"></span>
                    </button>
                </template>
            </vibe:modal.content>

            <vibe:modal.footer class="justify-between items-center gap-2 px-5 py-3.5 bg-muted/25">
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
            </vibe:modal.footer>
        </div>
    </template>

    {{-- Create / Edit Event Form Mode --}}
    <template x-if="formMode">
        <form @submit.prevent="submitEventForm()" class="flex flex-col">
            <vibe:modal.header class="flex-row items-center justify-between gap-3 px-5 py-4 space-y-0">
                <h3
                    id="{{ $calendarId }}-modal-title"
                    class="text-base font-semibold text-foreground"
                    x-text="formMode === 'edit' ? @js($i18n['edit_event'] ?? 'Edit Event') : @js($i18n['add_event'] ?? 'Add Event')"
                ></h3>
                <vibe:button
                    type="button"
                    variant="ghost"
                    size="icon-sm"
                    class="text-muted-foreground hover:text-foreground rounded-lg shrink-0"
                    :x-data="false"
                    @click="closeDialog()"
                    aria-label="{{ $i18n['close'] ?? 'Close' }}"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </vibe:button>
            </vibe:modal.header>

            <vibe:modal.content
                class="px-5 py-4 space-y-3.5 text-sm"
                @vibe-date-time-change.stop="
                    if ($event.detail?.id === '{{ $calendarId }}-evt-start-date') {
                        eventForm.startDate = $event.detail.value || '';
                        if (eventForm.endDate < eventForm.startDate) eventForm.endDate = eventForm.startDate;
                    } else if ($event.detail?.id === '{{ $calendarId }}-evt-end-date') {
                        eventForm.endDate = $event.detail.value || '';
                    } else if ($event.detail?.id === '{{ $calendarId }}-evt-start-time') {
                        eventForm.startTime = $event.detail.value || '09:00';
                    } else if ($event.detail?.id === '{{ $calendarId }}-evt-end-time') {
                        eventForm.endTime = $event.detail.value || '10:00';
                    }
                "
            >
                <div class="space-y-1">
                    <vibe:input
                        :id="$calendarId . '-evt-title'"
                        :label="$i18n['form']['title'] ?? 'Event Title'"
                        x-ref="eventTitleInput"
                        x-model="eventForm.title"
                        required
                        :placeholder="$i18n['form']['title_placeholder'] ?? 'e.g. Design Review'"
                        @input="if (formError) formError = ''"
                    />
                    <p x-show="formError" x-cloak role="alert" class="mt-1.5 text-xs font-medium text-destructive flex items-center gap-1">
                        <svg class="size-3.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="7.5" x2="12" y2="12.75" />
                            <circle cx="12" cy="16.25" r="1.15" fill="currentColor" stroke="none" />
                        </svg>
                        <span x-text="formError"></span>
                    </p>
                </div>

                <vibe:checkbox
                    :id="$calendarId . '-evt-allday'"
                    :label="$i18n['form']['all_day'] ?? 'All-day event'"
                    x-model="eventForm.allDay"
                />

                <div class="grid grid-cols-2 gap-3">
                    <vibe:date-time
                        :id="$calendarId . '-evt-start-date'"
                        type="single"
                        :clearable="false"
                        :locale="$resolvedLocale"
                        :firstDayOfWeek="$firstDayOfWeek"
                        :label="$i18n['form']['start_date'] ?? 'Start Date'"
                        x-effect="
                            const targetDate = String(eventForm.startDate || '');
                            if (typeof setValue === 'function' && formValue !== targetDate) {
                                setValue(targetDate, true);
                            }
                        "
                    />
                    <vibe:date-time
                        :id="$calendarId . '-evt-end-date'"
                        type="single"
                        :clearable="false"
                        :locale="$resolvedLocale"
                        :firstDayOfWeek="$firstDayOfWeek"
                        :label="$i18n['form']['end_date'] ?? 'End Date'"
                        x-effect="
                            const targetDate = String(eventForm.endDate || '');
                            if (typeof setValue === 'function' && formValue !== targetDate) {
                                setValue(targetDate, true);
                            }
                        "
                    />
                </div>

                <div x-show="!eventForm.allDay" class="grid grid-cols-2 gap-3">
                    <vibe:date-time
                        :id="$calendarId . '-evt-start-time'"
                        type="time"
                        :clearable="false"
                        :time24="true"
                        :locale="$resolvedLocale"
                        :label="$i18n['form']['start_time'] ?? 'Start Time'"
                        x-effect="
                            const targetTime = String(eventForm.startTime || '09:00');
                            if (typeof setValue === 'function' && formValue !== targetTime) {
                                setValue(targetTime, true);
                            }
                        "
                    />
                    <vibe:date-time
                        :id="$calendarId . '-evt-end-time'"
                        type="time"
                        :clearable="false"
                        :time24="true"
                        :locale="$resolvedLocale"
                        :label="$i18n['form']['end_time'] ?? 'End Time'"
                        x-effect="
                            const targetTime = String(eventForm.endTime || '10:00');
                            if (typeof setValue === 'function' && formValue !== targetTime) {
                                setValue(targetTime, true);
                            }
                        "
                    />
                </div>

                @if (!empty($categories))
                    <div
                        class="space-y-1"
                        @vibe-select-change.stop="eventForm.category = $event.detail?.value ?? ''"
                    >
                        <vibe:select
                            :id="$calendarId . '-evt-cat'"
                            :label="$i18n['form']['category'] ?? 'Category'"
                            :placeholder="$i18n['form']['no_category'] ?? 'None'"
                            :clearable="true"
                            x-effect="
                                const targetCat = String(eventForm.category ?? '');
                                if (typeof updateSelectionFromValue === 'function' && String(value ?? '') !== targetCat) {
                                    value = targetCat;
                                    updateSelectionFromValue();
                                }
                            "
                        >
                            @foreach ($categories as $cat)
                                @php
                                    $catKey = is_array($cat) ? ($cat['key'] ?? '') : '';
                                    $catLabel = is_array($cat) ? ($cat['label'] ?? $catKey) : (string) $cat;
                                @endphp
                                @if ($catKey !== '')
                                    <vibe:select.option :value="$catKey" :label="$catLabel" />
                                @endif
                            @endforeach
                        </vibe:select>
                    </div>
                @endif

                <div x-show="!eventForm.category" class="space-y-1.5">
                    <span class="block text-xs font-semibold text-foreground">{{ $i18n['form']['color'] ?? 'Accent Color' }}</span>
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach ([['primary', 'bg-primary'], ['info', 'bg-info'], ['success', 'bg-success'], ['warning', 'bg-warning'], ['destructive', 'bg-destructive'], ['violet', 'bg-violet-500'], ['secondary', 'bg-muted-foreground']] as [$cKey, $cDot])
                            <button
                                type="button"
                                @click="eventForm.color = @js($cKey)"
                                class="inline-flex items-center justify-center size-6 rounded-full border transition-transform cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                :class="eventForm.color === @js($cKey) ? 'border-foreground scale-110 ring-2 ring-ring' : 'border-border/80 opacity-80 hover:opacity-100'"
                                :aria-pressed="eventForm.color === @js($cKey) ? 'true' : 'false'"
                                aria-label="{{ $cKey }}"
                            >
                                <span class="size-3.5 rounded-full {{ $cDot }}" aria-hidden="true"></span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <vibe:input
                    :id="$calendarId . '-evt-loc'"
                    :label="$i18n['form']['location'] ?? 'Location'"
                    x-model="eventForm.location"
                    :placeholder="$i18n['form']['location_placeholder'] ?? 'Optional room or link...'"
                />

                <vibe:textarea
                    :id="$calendarId . '-evt-desc'"
                    :label="$i18n['form']['description'] ?? 'Description'"
                    :rows="2"
                    x-model="eventForm.description"
                    :placeholder="$i18n['form']['description_placeholder'] ?? 'Add optional notes...'"
                />
            </vibe:modal.content>

            <vibe:modal.footer class="justify-between gap-2 px-5 py-3.5 bg-muted/25">
                <div>
                    <template x-if="formMode === 'edit'">
                        <vibe:button
                            type="button"
                            variant="ghost"
                            size="sm"
                            class="text-destructive hover:bg-destructive/10 hover:text-destructive"
                            :x-data="false"
                            @click="deleteCalendarEvent({ id: eventForm.id, title: eventForm.title })"
                        >
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 6h18" />
                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                            </svg>
                            <span>{{ $i18n['delete'] ?? 'Delete' }}</span>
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
            </vibe:modal.footer>
        </form>
    </template>
</dialog>
