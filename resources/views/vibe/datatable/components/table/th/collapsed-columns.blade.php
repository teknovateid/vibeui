@aware(['isTailwind', 'isBootstrap'])
@if ($this->collapsingColumnsAreEnabled && $this->hasCollapsedColumns)
    <th
        scope="col"
        aria-label="{{ __('vibe/datatable.details') }}"
        :class="{ 'laravel-livewire-tables-reorderingMinimised': ! currentlyReorderingStatus }"
        {{
            $attributes->merge()
                ->class([
                    'w-12 min-w-12 px-2 py-3 text-center align-middle text-table-header-foreground whitespace-nowrap select-none laravel-livewire-tables-reorderingMinimised' => $isTailwind,
                    'md:hidden' => $isTailwind && !$this->shouldCollapseAlways() && !$this->shouldCollapseOnTablet() && $this->shouldCollapseOnMobile(),
                    'lg:hidden' => $isTailwind && !$this->shouldCollapseAlways() && $this->shouldCollapseOnTablet(),
                    'd-table-cell laravel-livewire-tables-reorderingMinimised' => $isBootstrap,
                    'd-md-none' => $isBootstrap && !$this->shouldCollapseAlways() && !$this->shouldCollapseOnTablet() && $this->shouldCollapseOnMobile(),
                    'd-lg-none' => $isBootstrap && !$this->shouldCollapseAlways() && $this->shouldCollapseOnTablet(),
                ])
        }}
    ></th>
@endif
