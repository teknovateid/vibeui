@blaze

@props([
    'part' => 'popover', // popover | chips
    'id' => 'prompt',
    'mentionsLabel' => 'Mention suggestions',
    'mentionsEmpty' => 'No matches found',
    'mentionsLoading' => 'Searching...',
    'mentionsBack' => 'Back',
    'mentionsVariantsLabel' => ':count variants',
    'removeMentionAria' => 'Remove :name',
])

@if ($part === 'chips')
    <template x-if="selectedMentions.length > 0">
        <div class="vibe-prompt-mention-chips px-3.5 pt-2.5 pb-1 flex flex-wrap items-center gap-1.5">
            <template x-for="(item, idx) in selectedMentions" :key="(item.id ?? item.label ?? idx) + '-' + idx">
                <vibe:badge
                    variant="secondary"
                    size="md"
                    class="rounded-full max-w-full h-7 pl-2.5 pr-1.5 border border-border/60 bg-secondary/85 font-medium [&>span]:min-w-0 [&>span]:gap-1.5"
                >
                    <template x-if="item.trigger">
                        <span class="text-primary/80 font-mono font-semibold text-[11px] leading-none shrink-0" x-text="item.trigger"></span>
                    </template>
                    <span class="text-xs font-medium text-foreground leading-none truncate" x-text="item.label ?? item.name ?? ''"></span>
                    <template x-if="item.subtitle">
                        <span class="contents">
                            <span class="h-3 w-px bg-border/80 shrink-0" aria-hidden="true"></span>
                            <span class="text-[11px] font-normal text-muted-foreground leading-none truncate max-w-28" x-text="item.subtitle"></span>
                        </span>
                    </template>
                    <button
                        type="button"
                        x-show="!isDisabled && !isReadonly"
                        @click.stop="removeMention(idx)"
                        :aria-label="@js($removeMentionAria).replace(':name', item.label ?? item.name ?? 'tag')"
                        class="relative shrink-0 ml-0.5 size-4.5 rounded-full inline-flex items-center justify-center text-muted-foreground/80 hover:text-foreground hover:bg-foreground/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    >
                        <svg class="size-2.5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </vibe:badge>
            </template>
        </div>
    </template>
@else
    <div
        x-show="mentionOpen"
        x-cloak
        :id="mentionListboxId"
        role="listbox"
        aria-label="{{ $mentionsLabel }}"
        class="vibe-prompt-mentions-popover absolute bottom-full left-0 w-full sm:w-92 max-w-full mb-2 z-40 rounded-xl border border-border/80 bg-popover/95 text-popover-foreground backdrop-blur-md shadow-xl shadow-black/20 overflow-hidden"
    >
        {{-- Header / Drilldown Breadcrumb --}}
        <div class="flex items-center justify-between gap-2 px-3 py-2 border-b border-border/50 text-[11px] text-muted-foreground">
            <template x-if="mentionParent">
                <button
                    type="button"
                    @mousedown.prevent
                    @click.stop="closeMentionChildren()"
                    class="inline-flex items-center gap-1 font-medium text-foreground hover:text-primary transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded px-1 -ml-1"
                >
                    <svg class="size-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    <span>{{ $mentionsBack }}</span>
                    <span class="text-muted-foreground">•</span>
                    <span class="truncate max-w-40" x-text="mentionParent.label ?? mentionParent.name"></span>
                </button>
            </template>
            <template x-if="!mentionParent">
                <span class="flex items-center gap-2 min-w-0">
                    <vibe:badge variant="secondary" size="xs" class="rounded-md font-mono font-semibold text-foreground px-1.5">
                        <span x-text="mentionTrigger || '@'">@</span>
                    </vibe:badge>
                    <span class="truncate font-medium" x-text="mentionQuery ? mentionQuery : @js($mentionsLabel)"></span>
                </span>
            </template>
            <template x-if="mentionLoading">
                <span class="inline-flex items-center gap-1 text-muted-foreground shrink-0">
                    <svg class="size-3 animate-spin" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle class="opacity-25" cx="12" cy="12" r="10" />
                        <path d="M12 2a10 10 0 0 1 10 10" />
                    </svg>
                    <span>{{ $mentionsLoading }}</span>
                </span>
            </template>
            <template x-if="!mentionLoading">
                <span class="hidden sm:inline-block text-[10px] text-muted-foreground/65 font-mono tracking-wide shrink-0">↑↓  ↵  Esc</span>
            </template>
        </div>

        {{-- Options List --}}
        <div x-ref="mentionList" class="max-h-64 overflow-y-auto scrollbar p-1.5 space-y-0.5">
            <template x-if="!mentionLoading && filteredMentionItems.length === 0">
                <div class="px-3 py-4 text-center text-xs text-muted-foreground">
                    {{ $mentionsEmpty }}
                </div>
            </template>

            <template x-for="(item, idx) in filteredMentionItems" :key="(item.id ?? item.label ?? idx) + '-' + idx">
                <div
                    role="option"
                    :id="mentionOptionId(idx)"
                    :aria-selected="mentionActiveIndex === idx ? 'true' : 'false'"
                    @mouseenter="mentionActiveIndex = idx"
                    @mousedown.prevent
                    @click.prevent.stop="selectMention(item)"
                    class="flex items-center justify-between gap-2.5 px-2 py-2 rounded-lg text-xs cursor-pointer transition-colors"
                    :class="mentionActiveIndex === idx ? 'bg-secondary text-secondary-foreground' : 'text-popover-foreground hover:bg-muted/60'"
                >
                    <div class="flex items-center gap-2.5 min-w-0 flex-1">
                        <template x-if="item.avatar || item.image">
                            <img :src="item.avatar || item.image" :alt="item.label ?? item.name ?? ''" class="size-7 rounded-lg object-cover border border-border/60 shrink-0" loading="lazy" />
                        </template>
                        <template x-if="!(item.avatar || item.image)">
                            <span
                                class="size-7 rounded-lg flex items-center justify-center shrink-0 font-mono text-[11px] font-semibold transition-colors"
                                :class="mentionActiveIndex === idx ? 'bg-background/80 text-foreground' : 'bg-muted/70 text-muted-foreground'"
                                x-text="item.trigger || mentionTrigger || '@'"
                            >@</span>
                        </template>
                        <div class="min-w-0 flex-1">
                            <p class="text-[13px] font-medium leading-snug truncate" x-text="item.label ?? item.name"></p>
                            <template x-if="item.subtitle">
                                <p class="text-[11px] text-muted-foreground leading-snug truncate" x-text="item.subtitle"></p>
                            </template>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <template x-if="item.category">
                            <vibe:badge variant="ghost" size="sm" class="rounded-full shrink-0 bg-muted/70 text-muted-foreground font-medium">
                                <span x-text="item.category"></span>
                            </vibe:badge>
                        </template>
                        <template x-if="Array.isArray(item.children) && item.children.length > 0">
                            <button
                                type="button"
                                @mousedown.prevent
                                @click.prevent.stop="openMentionChildren(item)"
                                class="inline-flex items-center rounded-full cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                :title="@js($mentionsVariantsLabel).replace(':count', String(item.children.length))"
                            >
                                <vibe:badge variant="secondary" size="sm" class="rounded-full shrink-0 bg-foreground/8 hover:bg-foreground/15 text-foreground font-medium">
                                    <span x-text="@js($mentionsVariantsLabel).replace(':count', String(item.children.length))"></span>
                                    <svg class="size-3 opacity-70" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </vibe:badge>
                            </button>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>
@endif
