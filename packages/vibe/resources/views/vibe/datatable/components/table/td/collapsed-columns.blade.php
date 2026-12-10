@aware(['tableName', 'primaryKey' => 'id', 'row' => null, 'isTailwind', 'isBootstrap'])
@props(['rowIndex', 'hidden' => false])

@php
    $rowKey = ($row && isset($row->{$primaryKey})) ? $row->{$primaryKey} : $rowIndex;
    $detailsRowId = "{$tableName}-row-{$rowKey}-collapsed-contents";
@endphp

@if ($this->collapsingColumnsAreEnabled && $this->hasCollapsedColumns)
    <td
        x-data="{ open: false }"
        {{
            $attributes
                ->merge()
                ->class([
                    'w-12 min-w-12 px-2 py-2.5 table-cell text-center align-middle' => $isTailwind,
                    'md:hidden' => $isTailwind && !$this->shouldCollapseAlways() && !$this->shouldCollapseOnTablet() && $this->shouldCollapseOnMobile(),
                    'lg:hidden' => $isTailwind && !$this->shouldCollapseAlways() && $this->shouldCollapseOnTablet(),
                    'd-md-none' => $isBootstrap && !$this->shouldCollapseAlways() && !$this->shouldCollapseOnTablet() && $this->shouldCollapseOnMobile(),
                    'd-lg-none' => $isBootstrap && !$this->shouldCollapseAlways() && $this->shouldCollapseOnTablet(),
                ])
        }}
        :class="currentlyReorderingStatus ? 'laravel-livewire-tables-reorderingMinimised' : ''"
    >
        @if (! $hidden)
            <button
                type="button"
                x-cloak
                x-show="!currentlyReorderingStatus"
                x-on:click.prevent="open = !open; $dispatch('toggle-row-content', { tableName: '{{ $tableName }}', row: {{ $rowIndex }}, open })"
                x-bind:aria-expanded="open.toString()"
                aria-controls="{{ $detailsRowId }}"
                aria-label="{{ __('vibe/datatable.toggle_details') }}"
                title="{{ __('vibe/datatable.toggle_details') }}"
                class="vibe-datatable-collapse-btn inline-flex size-7 items-center justify-center rounded-md border border-border/80 bg-secondary/60 text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer"
            >
                <svg
                    class="size-3.5 transition-transform duration-150"
                    :class="{ 'rotate-90 text-foreground': open }"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </button>
        @endif
    </td>
@endif
