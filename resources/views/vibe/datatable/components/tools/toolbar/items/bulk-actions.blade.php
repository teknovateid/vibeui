@aware(['tableName', 'isTailwind', 'isBootstrap', 'isBootstrap4', 'isBootstrap5', 'localisationPath'])

@if ($this->bulkActionsAreEnabled() && $this->hasBulkActions())
    @php
        $canSelectAllPages = ! method_exists($this, 'isPaginationMethod') || ! $this->isPaginationMethod('simple');
    @endphp

    <div
        x-cloak
        x-show="!currentlyReorderingStatus && ((selectedItems?.length ?? 0) > 0 || selectAllStatus || hideBulkActionsWhenEmpty == false)"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 translate-y-2 scale-[0.98]"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-2 scale-[0.98]"
        class="pointer-events-none sticky bottom-5 z-20 mt-4 flex justify-center px-3 w-full"
        wire:key="{{ $tableName }}-bulk-actions-toolbar-wrapper"
    >
        <div
            role="toolbar"
            focusgroup="toolbar wrap"
            data-vibe-bulk-toolbar="true"
            aria-label="{{ __($localisationPath . 'Bulk Actions') }}"
            class="pointer-events-auto inline-flex flex-wrap items-center justify-center gap-2 max-w-full rounded-2xl sm:rounded-full border border-border/75 dark:border-border/80 bg-popover/95 supports-[backdrop-filter]:bg-popover/85 text-popover-foreground backdrop-blur-xl px-3 py-1.5 sm:ps-4 sm:pe-1.5 sm:py-1.5 shadow-[0_10px_28px_-6px_rgb(0_0_0/0.14),0_2px_6px_-1px_rgb(0_0_0/0.06)] dark:shadow-[0_10px_28px_-6px_rgb(0_0_0/0.45),0_2px_8px_-2px_rgb(0_0_0/0.25)]"
        >
            {{-- Selection summary & quick controls --}}
            <div role="group" aria-label="{{ __('vibe/datatable.selected_count') }}" class="flex flex-wrap items-center gap-1.5 text-xs">
                <span class="inline-flex items-center gap-1 text-xs whitespace-nowrap">
                    <span class="font-semibold text-foreground tabular-nums" x-text="selectAllStatus ? paginationTotalItemCount : (selectedItems?.length ?? 0)"></span>
                    <span class="text-muted-foreground">{{ __('vibe/datatable.selected_count') }}</span>
                </span>

                @if ($canSelectAllPages)
                    <button
                        type="button"
                        x-show="(selectedItems?.length ?? 0) > 0 && (selectedItems?.length ?? 0) < paginationTotalItemCount && !selectAllStatus"
                        x-on:click="setAllSelected()"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center min-h-7 min-w-6 px-2 rounded-full text-xs font-medium text-primary hover:bg-primary/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    >
                        <span>{{ __('vibe/datatable.select_all') }} (<span class="tabular-nums" x-text="paginationTotalItemCount"></span>)</span>
                    </button>
                @endif

                <button
                    type="button"
                    x-show="(selectedItems?.length ?? 0) > 0 || selectAllStatus"
                    x-on:click="clearSelected()"
                    class="inline-flex items-center min-h-7 min-w-6 px-2 rounded-full text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted/70 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <span>{{ __('vibe/datatable.clear_selected') }}</span>
                </button>
            </div>

            <span role="separator" aria-orientation="vertical" class="hidden sm:block h-4 w-0 border-l border-border/80 shrink-0 mx-0.5"></span>

            {{-- Bulk Action Controls --}}
            <div role="group" aria-label="{{ __($localisationPath . 'Bulk Actions') }}" class="flex flex-wrap items-center justify-center gap-1.5 shrink-0">
                @if (method_exists($this, 'isBulkActionsAsDropdown') && $this->isBulkActionsAsDropdown())
                    <vibe:dropdown align="right" width="56" keyboard>
                        <vibe:dropdown.trigger>
                            <vibe:button variant="secondary" size="xs" class="rounded-full min-h-7 px-3 gap-1.5 font-medium shadow-none" aria-haspopup="true" x-bind:aria-expanded="open">
                                <svg class="size-3.5 text-muted-foreground" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 6h16M4 12h10M4 18h7" />
                                </svg>

                                <span>{{ __($localisationPath . 'Bulk Actions') }}<span x-show="(selectedItems?.length ?? 0) > 0" x-text="' (' + (selectedItems?.length ?? 0) + ')'"></span></span>

                                <svg class="size-3.5 text-muted-foreground transition-transform duration-200" aria-hidden="true" :class="{ 'rotate-180': open }" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 9l-7 6-7-6" />
                                </svg>
                            </vibe:button>
                        </vibe:dropdown.trigger>

                        <vibe:dropdown.items width="48">
                            @foreach ($this->getBulkActions() as $action => $title)
                                @php
                                    $actionLower = strtolower($action);
                                    $titleLower = strtolower($title);
                                    $isExport = str_contains($actionLower, 'export') || str_contains($titleLower, 'export') || str_contains($titleLower, 'ekspor') || str_contains($titleLower, 'csv');
                                    $isDelete = str_contains($actionLower, 'delete') || str_contains($titleLower, 'delete') || str_contains($titleLower, 'hapus') || str_contains($titleLower, 'trash');
                                    $deleteClasses = 'text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 hover:bg-red-500/10 dark:hover:bg-red-500/20 focus-visible:bg-red-500/10 focus-visible:text-red-600 dark:focus-visible:text-red-400';
                                @endphp

                                <vibe:dropdown.item wire:click="{{ $action }}" :wire:confirm="$this->hasConfirmationMessage($action) ? $this->getBulkActionConfirmMessage($action) : null" wire:key="{{ $tableName }}-bulk-action-{{ $action }}" @click="close()" class="flex items-center gap-2 {{ $isDelete ? $deleteClasses : '' }}">
                                    @if ($isExport)
                                        <svg class="size-3.5 text-emerald-600 dark:text-emerald-400 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4 7c0-1.886 0-2.828.586-3.414C5.172 3 6.114 3 8 3h6.172a3 3 0 0 1 2.121.879l2.828 2.828A3 3 0 0 1 20 8.828V17c0 1.886 0 2.828-.586 3.414C18.828 21 17.886 21 16 21H8c-1.886 0-2.828 0-3.414-.586C4 19.828 4 18.886 4 17V7z" />
                                            <path d="M8 12h8M8 16h5" />
                                        </svg>
                                    @elseif($isDelete)
                                        <svg class="size-3.5 text-red-600 dark:text-red-400 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" />
                                        </svg>
                                    @else
                                        <svg class="size-3.5 text-muted-foreground shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M8 12l3 3 5-5" />
                                        </svg>
                                    @endif
                                    <span>{{ $title }}</span>
                                </vibe:dropdown.item>
                            @endforeach
                        </vibe:dropdown.items>
                    </vibe:dropdown>
                @elseif (method_exists($this, 'bulkActionsView') && ! empty($this->bulkActionsView()))
                    {!! \Illuminate\Support\Facades\Blade::render($this->bulkActionsView(), ['table' => $this, 'tableName' => $tableName]) !!}
                @endif
            </div>
        </div>
    </div>
@endif


