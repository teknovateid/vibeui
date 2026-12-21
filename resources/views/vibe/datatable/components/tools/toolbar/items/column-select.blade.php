@aware(['tableName', 'isTailwind', 'isBootstrap', 'isBootstrap4', 'isBootstrap5', 'localisationPath'])

<div class="{{ $this->getColumnSelectIsHiddenOnMobile() ? 'hidden sm:block' : ($this->getColumnSelectIsHiddenOnTablet() ? 'hidden md:block' : '') }} w-full sm:w-auto shrink-0" wire:key="{{ $tableName }}-column-select-wrapper">
    <vibe:dropdown align="right" width="56" keyboard class="w-full sm:w-auto">
        <vibe:dropdown.trigger class="w-full sm:w-auto">
            <button
                type="button"
                class="vibe-datatable-control inline-flex items-center justify-between sm:justify-center gap-2 h-9 px-3 w-full sm:w-auto text-xs font-medium rounded-lg border border-border bg-background text-foreground shadow-2xs hover:bg-muted transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring select-none"
                aria-haspopup="true"
                x-bind:aria-expanded="open"
            >
                <div class="inline-flex items-center gap-2">
                    <svg class="size-3.5 text-muted-foreground shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="18" x="3" y="3" rx="4"/>
                        <path d="M9 3v18"/>
                        <path d="M15 3v18"/>
                    </svg>

                    <span>{{ __($localisationPath.'Columns') }}</span>
                </div>

                <svg class="size-3.5 text-muted-foreground transition-transform duration-200 shrink-0" :class="{ 'rotate-180': open }" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 9l-7 6-7-6"/>
                </svg>
            </button>
        </vibe:dropdown.trigger>

        <vibe:dropdown.content align="right" width="56" class="max-h-72 overflow-y-auto p-1.5">
            {{-- Select All / Deselect All --}}
            @php($canReorderCols = method_exists($this, 'getColumnReorderStatus') && $this->getColumnReorderStatus())
            @php($selectColumnsList = method_exists($this, 'getOrderedColumnsForSelect') ? $this->getOrderedColumnsForSelect() : $this->getColumnsForColumnSelect())
            <div class="border-b border-border/50 pb-1 mb-1 flex items-center justify-between gap-2">
                @php($allSelected = $this->getSelectableSelectedColumns()->count() === $this->getSelectableColumns()->count())
                <label
                    wire:loading.attr="disabled"
                    class="group flex items-center gap-2.5 px-2.5 py-1.5 text-xs font-medium rounded-lg hover:bg-muted/70 transition-colors cursor-pointer select-none text-foreground"
                >
                    <input
                        wire:loading.attr="disabled"
                        type="checkbox"
                        class="peer sr-only"
                        @checked($allSelected)
                        @if($allSelected) wire:click="deselectAllColumns" @else wire:click="selectAllColumns" @endif
                    >
                    <span class="size-4 shrink-0 rounded-md border border-input dark:border-foreground/30 bg-transparent transition-colors flex items-center justify-center shadow-2xs peer-checked:bg-primary peer-checked:border-primary text-transparent peer-checked:text-primary-foreground peer-focus-visible:ring-2 peer-focus-visible:ring-ring/20">
                        <svg class="size-2.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 12l5 5L20 7"/>
                        </svg>
                    </span>
                    <span>{{ __($localisationPath.'All Columns') }}</span>
                </label>
                @if ($canReorderCols && !empty($this->columnOrder))
                    <button
                        type="button"
                        wire:click="resetColumnOrder"
                        class="px-2 py-1 text-[11px] font-medium text-muted-foreground hover:text-foreground cursor-pointer"
                    >
                        {{ __('vibe/datatable.reset') }}
                    </button>
                @endif
            </div>

            {{-- Column List --}}
            <div class="space-y-0.5">
                @foreach ($selectColumnsList as $columnSlug => $columnTitle)
                    <div wire:key="{{ $tableName }}-columnSelect-{{ $columnSlug }}" class="flex items-center justify-between gap-1">
                        <label
                            wire:loading.attr="disabled"
                            wire:target="selectedColumns"
                            class="group flex-1 min-w-0 flex items-center gap-2.5 px-2.5 py-1.5 text-xs font-medium rounded-lg hover:bg-muted/70 transition-colors cursor-pointer select-none text-foreground disabled:opacity-50 disabled:cursor-wait"
                        >
                            <input
                                class="peer sr-only"
                                wire:model.live="selectedColumns"
                                wire:target="selectedColumns"
                                wire:loading.attr="disabled"
                                type="checkbox"
                                value="{{ $columnSlug }}"
                            />
                            <span class="size-4 shrink-0 rounded-md border border-input dark:border-foreground/30 bg-transparent transition-colors flex items-center justify-center shadow-2xs peer-checked:bg-primary peer-checked:border-primary text-transparent peer-checked:text-primary-foreground peer-focus-visible:ring-2 peer-focus-visible:ring-ring/20">
                                <svg class="size-2.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 12l5 5L20 7"/>
                                </svg>
                            </span>
                            <span class="truncate">{{ $columnTitle }}</span>
                        </label>
                        @if ($canReorderCols)
                            <span class="inline-flex items-center gap-0.5 pr-1 shrink-0">
                                <button
                                    type="button"
                                    @disabled($loop->first)
                                    wire:click="moveColumnOrder('{{ $columnSlug }}', -1)"
                                    aria-label="{{ __('vibe/datatable.move_column_up') }}: {{ $columnTitle }}"
                                    class="p-0.5 rounded text-muted-foreground hover:text-foreground hover:bg-muted disabled:opacity-30 cursor-pointer"
                                >
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M18 15l-6-6-6 6"/>
                                    </svg>
                                </button>
                                <button
                                    type="button"
                                    @disabled($loop->last)
                                    wire:click="moveColumnOrder('{{ $columnSlug }}', 1)"
                                    aria-label="{{ __('vibe/datatable.move_column_down') }}: {{ $columnTitle }}"
                                    class="p-0.5 rounded text-muted-foreground hover:text-foreground hover:bg-muted disabled:opacity-30 cursor-pointer"
                                >
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        </vibe:dropdown.content>
    </vibe:dropdown>
</div>
