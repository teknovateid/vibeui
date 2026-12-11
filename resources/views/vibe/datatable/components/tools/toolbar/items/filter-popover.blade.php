@aware(['tableName', 'localisationPath'])

<div
    x-cloak
    x-show="filterPopoverOpen"
    x-transition:enter="transition ease-out duration-150"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-100"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-2"
    class="vibe-datatable-filter-popover absolute left-0 z-50 mt-2 w-72 max-w-[calc(100vw-2rem)] border border-border bg-popover p-4 text-popover-foreground shadow-lg origin-top-left focus:outline-none space-y-4"
    role="menu"
    aria-orientation="vertical"
    aria-labelledby="filters-menu"
>
    {{-- Popover Header --}}
    <div class="flex items-center justify-between border-b border-border/50 pb-2.5">
        <span class="text-[11px] font-bold uppercase tracking-wider text-muted-foreground">
            {{ __($localisationPath.'Filters') }}
        </span>

        @if ($this->hasAppliedVisibleFiltersWithValuesThatCanBeCleared())
            <button
                wire:click="clearFilterValues"
                type="button"
                class="text-xs font-medium text-destructive hover:underline cursor-pointer focus:outline-none transition-colors"
            >
                {{ __('vibe/datatable.reset_filter') }}
            </button>
        @endif
    </div>

    {{-- Filter Controls --}}
    <div class="space-y-3">
        @foreach ($this->getVisibleFilters() as $filter)
            <div id="{{ $tableName }}-filter-{{ $filter->getKey() }}-wrapper" wire:key="{{ $tableName }}-filter-{{ $filter->getKey() }}-toolbar">
                {{ $filter->setGenericDisplayData($this->getFilterGenericData)->render() }}
            </div>
        @endforeach
    </div>
</div>
