@aware(['tableName', 'isTailwind', 'isBootstrap'])
@props([])
@php($toolBarAttributes = $this->getToolBarAttributesBag)

<div
    {{
        $toolBarAttributes->merge()
            ->class([
                'flex flex-col gap-3 mb-4' => ($toolBarAttributes['default-styling'] ?? true),
            ])
            ->except(['default', 'default-styling', 'default-colors'])
    }}
>
    {{-- Controls Row: Left (Search, filters) & Right (Columns, Per-page) --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between w-full">
        {{-- Left Toolbar Items --}}
        <div class="flex items-center gap-2 w-full sm:w-auto sm:flex-1">
            @if ($this->hasConfigurableAreaFor('toolbar-left-start'))
                <div x-cloak x-show="!currentlyReorderingStatus" class="inline-flex items-center shrink-0">
                    @include($this->getConfigurableAreaFor('toolbar-left-start'), $this->getParametersForConfigurableArea('toolbar-left-start'))
                </div>
            @endif

            @if ($this->showReorderButton())
                <div class="shrink-0">
                    <x-livewire-tables::tools.toolbar.items.reorder-buttons />
                </div>
            @endif

            @if ($this->showSearchField())
                <div class="flex-1 min-w-0 sm:max-w-xs">
                    <x-livewire-tables::tools.toolbar.items.search-field />
                </div>
            @endif

            @if ($this->showFiltersButton())
                <div class="shrink-0">
                    <x-livewire-tables::tools.toolbar.items.filter-button />
                </div>
            @endif

            @if($this->showActionsInToolbarLeft())
                <div class="shrink-0">
                    <x-livewire-tables::includes.actions/>
                </div>
            @endif

            @if ($this->hasConfigurableAreaFor('toolbar-left-end'))
                <div x-cloak x-show="!currentlyReorderingStatus" class="inline-flex items-center shrink-0">
                    @include($this->getConfigurableAreaFor('toolbar-left-end'), $this->getParametersForConfigurableArea('toolbar-left-end'))
                </div>
            @endif
        </div>

        {{-- Right Toolbar Items --}}
        <div x-cloak x-show="!currentlyReorderingStatus" class="flex items-center gap-2 w-full sm:w-auto sm:justify-end">
            @includeWhen($this->hasConfigurableAreaFor('toolbar-right-start'), $this->getConfigurableAreaFor('toolbar-right-start'), $this->getParametersForConfigurableArea('toolbar-right-start'))

            @if($this->showActionsInToolbarRight())
                <x-livewire-tables::includes.actions/>
            @endif

            @if ($this->columnSelectIsEnabled)
                <div class="w-1/2 sm:w-auto flex-1 sm:flex-none">
                    <x-livewire-tables::tools.toolbar.items.column-select />
                </div>
            @endif

            @if (method_exists($this, 'getDensityToggleStatus') && $this->getDensityToggleStatus())
                @php($currentDensity = method_exists($this, 'getDensity') ? $this->getDensity() : 'default')
                @php($densityLabel = __('vibe/datatable.density') . ': ' . __('vibe/datatable.density_' . $currentDensity))
                <div class="shrink-0">
                    <vibe:dropdown align="right" width="40" keyboard>
                        <vibe:dropdown.trigger>
                            <button
                                type="button"
                                aria-label="{{ __('vibe/datatable.density') }}"
                                title="{{ $densityLabel }}"
                                class="vibe-datatable-control inline-flex items-center justify-center size-9 rounded-lg border border-border bg-background text-muted-foreground hover:text-foreground hover:bg-muted shadow-2xs transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring select-none"
                            >
                                @if ($currentDensity === 'compact')
                                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
                                        <path d="M4 7h16M4 10.3h16M4 13.7h16M4 17h16"/>
                                    </svg>
                                @elseif ($currentDensity === 'relaxed')
                                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
                                        <path d="M4 6h16M4 18h16"/>
                                    </svg>
                                @else
                                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
                                        <path d="M4 6.5h16M4 12h16M4 17.5h16"/>
                                    </svg>
                                @endif
                            </button>
                        </vibe:dropdown.trigger>
                        <vibe:dropdown.content align="right" width="40" class="p-1">
                            <div class="px-2.5 py-1 text-[11px] font-medium text-muted-foreground">
                                {{ __('vibe/datatable.density') }}
                            </div>
                            @foreach (['compact', 'default', 'relaxed'] as $dKey)
                                <vibe:dropdown.item
                                    wire:click="setDensity('{{ $dKey }}')"
                                    class="flex items-center justify-between gap-2 text-xs {{ $currentDensity === $dKey ? 'bg-muted font-medium text-foreground' : '' }}"
                                >
                                    <span>{{ __('vibe/datatable.density_' . $dKey) }}</span>
                                    @if ($currentDensity === $dKey)
                                        <svg class="size-3.5 text-primary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M20 6 9 17l-5-5"/>
                                        </svg>
                                    @endif
                                </vibe:dropdown.item>
                            @endforeach
                        </vibe:dropdown.content>
                    </vibe:dropdown>
                </div>
            @endif

            @if ($this->showPaginationDropdown())
                <div class="w-1/2 sm:w-auto flex-1 sm:flex-none">
                    <x-livewire-tables::tools.toolbar.items.pagination-dropdown />
                </div>
            @endif

            @includeWhen($this->hasConfigurableAreaFor('toolbar-right-end'), $this->getConfigurableAreaFor('toolbar-right-end'), $this->getParametersForConfigurableArea('toolbar-right-end'))
        </div>
    </div>
</div>
