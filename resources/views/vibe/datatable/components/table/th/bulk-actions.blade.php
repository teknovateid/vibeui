@aware(['tableName', 'isTailwind', 'isBootstrap', 'localisationPath'])
@php
    $hasCustomBulkTh = $this->hasBulkActionsThAttributes;
    $customAttributes = $hasCustomBulkTh ? $this->getBulkActionsThAttributes : $this->getAllThAttributes($this->getBulkActionsColumn())['customAttributes'];
    $bulkActionsThCheckboxAttributes = $this->getBulkActionsThCheckboxAttributes();
    if (! $hasCustomBulkTh && isset($customAttributes['class'])) {
        $customAttributes['class'] = twMerge($customAttributes['class'], 'w-14 min-w-14 px-2 text-center align-middle select-none');
    }
@endphp

@if ($this->bulkActionsAreEnabled() && $this->hasBulkActions())
    @php($hasLeftPin = method_exists($this, 'hasLeftPinnedColumns') && $this->hasLeftPinnedColumns())
    <th 
        scope="col" 
        wire:key="{{ $tableName }}-thead-bulk-actions"
        @if ($hasLeftPin) vibe:datatable:pin="left" @endif
        {{ 
            $attributes->merge($customAttributes)
                ->class([
                    'w-14 min-w-14 px-2 py-3 text-center align-middle text-table-header-foreground font-medium text-xs select-none' => ($customAttributes['default-styling'] ?? true) || ($customAttributes['default'] ?? true),
                    'vibe-table-pin-left' => $hasLeftPin,
                ])
                ->except(['default', 'default-colors', 'default-styling'])
        }}
    >
        <div
            x-data="{
                indeterminateCheckbox: false,
                bulkActionHeaderChecked: false,
                init() {
                    this.$watch('selectedItems', value => {
                        const len = Array.isArray(value) ? value.length : 0;
                        this.indeterminateCheckbox = (!this.selectAllStatus && len > 0 && len < this.paginationTotalItemCount);
                    });
                    this.$watch('indeterminateCheckbox', value => {
                        if (this.$refs.checkbox) {
                            this.$refs.checkbox.indeterminate = value;
                        }
                    });
                }
            }"
            x-cloak 
            x-show="currentlyReorderingStatus !== true"
            class="flex items-center justify-center"
        >
            <div class="relative inline-flex items-center justify-center">
                {{-- Checkbox Utama: terpusat agar sejajar dengan checkbox body --}}
                <vibe:checkbox
                    x-ref="checkbox"
                    aria-label="{{ __($localisationPath.'Select All') }}"
                    x-bind:checked="selectAllStatus || ((selectedItems?.length ?? 0) > 0 && (selectedItems?.length ?? 0) >= paginationCurrentCount)"
                    x-on:click="
                        if (selectAllStatus || (selectedItems?.length ?? 0) > 0) {
                            $el.indeterminate = false;
                            clearSelected();
                            bulkActionHeaderChecked = false;
                        } else {
                            bulkActionHeaderChecked = true;
                            $el.indeterminate = false;
                            selectAllOnPage();
                        }
                    "
                />

                {{-- Dropdown Trigger untuk Pilihan Halaman vs Semua --}}
                <div class="absolute left-full top-1/2 -translate-y-1/2 ml-0.5 flex items-center">
                    <vibe:dropdown align="left" width="56">
                        <vibe:dropdown.trigger>
                            <button
                                type="button"
                                class="flex items-center justify-center size-4 rounded text-muted-foreground hover:text-foreground hover:bg-muted/60 transition-colors focus-visible:outline-none cursor-pointer"
                                title="{{ __('vibe/datatable.select_page_or_all') }}"
                                aria-label="{{ __('vibe/datatable.select_page_or_all') }}"
                            >
                                <svg class="size-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 9l-7 6-7-6"/>
                                </svg>
                            </button>
                        </vibe:dropdown.trigger>

                        <vibe:dropdown.items align="left" width="56">
                            {{-- Opsi 1: Pilih 1 Halaman yang Kelihatan Saja --}}
                            <vibe:dropdown.item @click="selectAllOnPage(); close()" class="justify-between text-xs">
                                <span class="flex items-center gap-1.5 font-medium">
                                    <svg class="size-3.5 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <rect width="18" height="18" x="3" y="3" rx="4"/>
                                        <path d="M8 12h8"/>
                                    </svg>
                                    <span>{{ __('vibe/datatable.select_this_page') }}</span>
                                </span>
                                <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-muted text-muted-foreground" x-text="paginationCurrentCount"></span>
                            </vibe:dropdown.item>

                            {{-- Opsi 2: Pilih Semua Data di Seluruh Halaman --}}
                            <vibe:dropdown.item @click="setAllSelected(); close()" class="justify-between text-xs">
                                <span class="flex items-center gap-1.5 font-medium">
                                    <svg class="size-3.5 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <rect width="18" height="18" x="3" y="3" rx="4"/>
                                        <path d="m8 12 3 3 5-5"/>
                                    </svg>
                                    <span>{{ __('vibe/datatable.select_all') }}</span>
                                </span>
                                <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-muted text-muted-foreground" x-text="paginationTotalItemCount"></span>
                            </vibe:dropdown.item>

                            {{-- Opsi 3: Batalkan Pilihan --}}
                            <template x-if="(selectedItems?.length ?? 0) > 0 || selectAllStatus">
                                <div class="flex flex-col gap-0.5 w-full">
                                    <vibe:dropdown.divider />
                                    <vibe:dropdown.item @click="clearSelected(); close()" destructive class="text-xs font-medium gap-1.5">
                                        <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10"/>
                                            <path d="m15 9-6 6M9 9l6 6"/>
                                        </svg>
                                        <span>{{ __('vibe/datatable.deselect_all') }}</span>
                                    </vibe:dropdown.item>
                                </div>
                            </template>
                        </vibe:dropdown.items>
                    </vibe:dropdown>
                </div>
            </div>
        </div>
    </th>
@endif
