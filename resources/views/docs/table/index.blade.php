<x-docs.ui.page
    :title="__('docs/table.title')"
    :description="__('docs/table.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/table.title'), 'url' => route('docs.table.index')],
    ]"
    currentRoute="docs.table.index"
>
    <x-docs.ui.hero
        :badge="__('docs/table.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:table"
        :group="__('docs/table.group')"
        :title="__('docs/table.title')"
        :description="__('docs/table.description')"
        currentRoute="docs.table.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/table.hero_preview.title')" :center="false">
        <vibe:preview.code>
<\vibe:table>
    <\vibe:table.header>
        <\vibe:table.column>{{ __('docs/table.columns.name') }}</\vibe:table.column>
        <\vibe:table.column>{{ __('docs/table.columns.email') }}</\vibe:table.column>
        <\vibe:table.column>{{ __('docs/table.columns.role') }}</\vibe:table.column>
        <\vibe:table.column align="right">{{ __('docs/table.columns.status') }}</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:table.rows>
        <\vibe:table.row>
            <\vibe:table.cell variant="strong">Ahmad Fauzi</\vibe:table.cell>
            <\vibe:table.cell variant="muted">ahmad@teknovate.co.id</\vibe:table.cell>
            <\vibe:table.cell>{{ __('docs/table.sample_data.roles.admin') }}</\vibe:table.cell>
            <\vibe:table.cell align="right"><\vibe:badge variant="success">{{ __('docs/table.sample_data.statuses.active') }}</\vibe:badge></\vibe:table.cell>
        </\vibe:table.row>
    </\vibe:table.rows>
</\vibe:table>
        </vibe:preview.code>

        <div class="w-full">
            <vibe:table>
                <vibe:table.header>
                    <vibe:table.column>{{ __('docs/table.columns.name') }}</vibe:table.column>
                    <vibe:table.column>{{ __('docs/table.columns.email') }}</vibe:table.column>
                    <vibe:table.column>{{ __('docs/table.columns.role') }}</vibe:table.column>
                    <vibe:table.column align="right">{{ __('docs/table.columns.status') }}</vibe:table.column>
                </vibe:table.header>
                <vibe:table.rows>
                    <vibe:table.row>
                        <vibe:table.cell variant="strong">Ahmad Fauzi</vibe:table.cell>
                        <vibe:table.cell variant="muted">ahmad@teknovate.co.id</vibe:table.cell>
                        <vibe:table.cell>{{ __('docs/table.sample_data.roles.admin') }}</vibe:table.cell>
                        <vibe:table.cell align="right"><vibe:badge variant="success">{{ __('docs/table.sample_data.statuses.active') }}</vibe:badge></vibe:table.cell>
                    </vibe:table.row>
                    <vibe:table.row>
                        <vibe:table.cell variant="strong">Siti Nurhaliza</vibe:table.cell>
                        <vibe:table.cell variant="muted">siti@teknovate.co.id</vibe:table.cell>
                        <vibe:table.cell>{{ __('docs/table.sample_data.roles.editor') }}</vibe:table.cell>
                        <vibe:table.cell align="right"><vibe:badge variant="warning">{{ __('docs/table.sample_data.statuses.pending') }}</vibe:badge></vibe:table.cell>
                    </vibe:table.row>
                    <vibe:table.row>
                        <vibe:table.cell variant="strong">Budi Santoso</vibe:table.cell>
                        <vibe:table.cell variant="muted">budi@teknovate.co.id</vibe:table.cell>
                        <vibe:table.cell>{{ __('docs/table.sample_data.roles.developer') }}</vibe:table.cell>
                        <vibe:table.cell align="right"><vibe:badge variant="secondary">{{ __('docs/table.sample_data.statuses.offline') }}</vibe:badge></vibe:table.cell>
                    </vibe:table.row>
                </vibe:table.rows>
            </vibe:table>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/table.installation.title')"
        :description="__('docs/table.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/table.installation.cli_title')"
            code="php artisan vibe:component table"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/table.usage.title')"
        :description="__('docs/table.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/table.usage.blade_title')">
<\vibe:table>
    <\vibe:table.header>
        <\vibe:table.column>{{ __('docs/table.usage.col_name') }}</\vibe:table.column>
        <\vibe:table.column>{{ __('docs/table.usage.col_email') }}</\vibe:table.column>
        <\vibe:table.column>{{ __('docs/table.usage.col_role') }}</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:table.rows>
        <\vibe:table.row>
            <\vibe:table.cell variant="strong">Alya Kusuma</\vibe:table.cell>
            <\vibe:table.cell variant="muted">alya@teknovate.co.id</\vibe:table.cell>
            <\vibe:table.cell>{{ __('docs/table.usage.sample_role') }}</\vibe:table.cell>
        </\vibe:table.row>
    </\vibe:table.rows>
</\vibe:table>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Visual Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/table.variants.title')"
        :description="__('docs/table.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/table.variants.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:table variant="default">
    <\vibe:table.header>
        <\vibe:table.column>Product</\vibe:table.column>
        <\vibe:table.column>Category</\vibe:table.column>
        <\vibe:table.column align="right">Price</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:table.rows>
        <\vibe:table.row>
            <\vibe:table.cell variant="strong">Mechanical Keyboard</\vibe:table.cell>
            <\vibe:table.cell variant="muted">Accessories</\vibe:table.cell>
            <\vibe:table.cell align="right">Rp 1.250.000</\vibe:table.cell>
        </\vibe:table.row>
    </\vibe:table.rows>
</\vibe:table>

<\vibe:table variant="striped">
    <\vibe:table.header>
        <\vibe:table.column>Product</\vibe:table.column>
        <\vibe:table.column>Category</\vibe:table.column>
        <\vibe:table.column align="right">Price</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:table.rows>
        <\vibe:table.row>
            <\vibe:table.cell variant="strong">Wireless Mouse</\vibe:table.cell>
            <\vibe:table.cell variant="muted">Accessories</\vibe:table.cell>
            <\vibe:table.cell align="right">Rp 450.000</\vibe:table.cell>
        </\vibe:table.row>
    </\vibe:table.rows>
</\vibe:table>

<\vibe:table variant="bordered">
    <\vibe:table.header>
        <\vibe:table.column>Product</\vibe:table.column>
        <\vibe:table.column>Category</\vibe:table.column>
        <\vibe:table.column align="right">Price</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:table.rows>
        <\vibe:table.row>
            <\vibe:table.cell variant="strong">4K Monitor</\vibe:table.cell>
            <\vibe:table.cell variant="muted">Display</\vibe:table.cell>
            <\vibe:table.cell align="right">Rp 5.900.000</\vibe:table.cell>
        </\vibe:table.row>
    </\vibe:table.rows>
</\vibe:table>

<\vibe:table variant="flush">
    <\vibe:table.header>
        <\vibe:table.column>Product</\vibe:table.column>
        <\vibe:table.column>Category</\vibe:table.column>
        <\vibe:table.column align="right">Price</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:table.rows>
        <\vibe:table.row>
            <\vibe:table.cell variant="strong">Mechanical Keyboard</\vibe:table.cell>
            <\vibe:table.cell variant="muted">Accessories</\vibe:table.cell>
            <\vibe:table.cell align="right">Rp 1.250.000</\vibe:table.cell>
        </\vibe:table.row>
    </\vibe:table.rows>
</\vibe:table>
            </vibe:preview.code>

            <div class="w-full space-y-8">
                @foreach ([
                    'default' => __('docs/table.variants.default'),
                    'striped' => __('docs/table.variants.striped'),
                    'bordered' => __('docs/table.variants.bordered'),
                    'flush' => __('docs/table.variants.flush'),
                ] as $var => $lbl)
                    <div class="space-y-2">
                        <p class="text-xs font-semibold text-muted-foreground">{{ $lbl }}</p>
                        <vibe:table variant="{{ $var }}">
                            <vibe:table.header>
                                <vibe:table.column>{{ __('docs/table.variants.product') }}</vibe:table.column>
                                <vibe:table.column>{{ __('docs/table.variants.category') }}</vibe:table.column>
                                <vibe:table.column align="right">{{ __('docs/table.variants.price') }}</vibe:table.column>
                            </vibe:table.header>
                            <vibe:table.rows>
                                <vibe:table.row>
                                    <vibe:table.cell variant="strong">{{ __('docs/table.variants.keyboard') }}</vibe:table.cell>
                                    <vibe:table.cell variant="muted">{{ __('docs/table.variants.cat_accessories') }}</vibe:table.cell>
                                    <vibe:table.cell align="right">Rp 1.250.000</vibe:table.cell>
                                </vibe:table.row>
                                <vibe:table.row>
                                    <vibe:table.cell variant="strong">{{ __('docs/table.variants.mouse') }}</vibe:table.cell>
                                    <vibe:table.cell variant="muted">{{ __('docs/table.variants.cat_accessories') }}</vibe:table.cell>
                                    <vibe:table.cell align="right">Rp 450.000</vibe:table.cell>
                                </vibe:table.row>
                                <vibe:table.row>
                                    <vibe:table.cell variant="strong">{{ __('docs/table.variants.monitor') }}</vibe:table.cell>
                                    <vibe:table.cell variant="muted">{{ __('docs/table.variants.cat_display') }}</vibe:table.cell>
                                    <vibe:table.cell align="right">Rp 5.900.000</vibe:table.cell>
                                </vibe:table.row>
                            </vibe:table.rows>
                        </vibe:table>
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Dense & Footer --}}
    <x-docs.ui.section
        id="dense"
        :title="__('docs/table.dense.title')"
        :description="__('docs/table.dense.desc')"
        divider
    >
        <vibe:preview :title="__('docs/table.dense.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:table dense>
    <\vibe:table.header>
        <\vibe:table.column>Invoice</\vibe:table.column>
        <\vibe:table.column>Date</\vibe:table.column>
        <\vibe:table.column>Client</\vibe:table.column>
        <\vibe:table.column align="right">Amount</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:table.rows>
        <\vibe:table.row>
            <\vibe:table.cell class="font-mono">INV-2026-001</\vibe:table.cell>
            <\vibe:table.cell variant="muted">2026-08-01</\vibe:table.cell>
            <\vibe:table.cell>PT Sinar Karya</\vibe:table.cell>
            <\vibe:table.cell align="right">$1,500.00</\vibe:table.cell>
        </\vibe:table.row>
        <\vibe:table.row>
            <\vibe:table.cell class="font-mono">INV-2026-002</\vibe:table.cell>
            <\vibe:table.cell variant="muted">2026-08-05</\vibe:table.cell>
            <\vibe:table.cell>Teknovate Corp</\vibe:table.cell>
            <\vibe:table.cell align="right">$2,750.00</\vibe:table.cell>
        </\vibe:table.row>
    </\vibe:table.rows>
    <\vibe:table.footer>
        <\vibe:table.cell colspan="3" variant="strong">Total</\vibe:table.cell>
        <\vibe:table.cell align="right" variant="strong">$4,250.00</\vibe:table.cell>
    </\vibe:table.footer>
</\vibe:table>
            </vibe:preview.code>

            <div class="w-full">
                <vibe:table dense>
                    <vibe:table.header>
                        <vibe:table.column>{{ __('docs/table.dense.invoice') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/table.dense.date') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/table.dense.client') }}</vibe:table.column>
                        <vibe:table.column align="right">{{ __('docs/table.dense.amount') }}</vibe:table.column>
                    </vibe:table.header>
                    <vibe:table.rows>
                        <vibe:table.row>
                            <vibe:table.cell class="font-mono">INV-2026-001</vibe:table.cell>
                            <vibe:table.cell variant="muted">2026-08-01</vibe:table.cell>
                            <vibe:table.cell>PT Sinar Karya</vibe:table.cell>
                            <vibe:table.cell align="right">$1,500.00</vibe:table.cell>
                        </vibe:table.row>
                        <vibe:table.row>
                            <vibe:table.cell class="font-mono">INV-2026-002</vibe:table.cell>
                            <vibe:table.cell variant="muted">2026-08-05</vibe:table.cell>
                            <vibe:table.cell>Teknovate Corp</vibe:table.cell>
                            <vibe:table.cell align="right">$2,750.00</vibe:table.cell>
                        </vibe:table.row>
                    </vibe:table.rows>
                    <vibe:table.footer>
                        <vibe:table.cell colspan="3" variant="strong">{{ __('docs/table.dense.total') }}</vibe:table.cell>
                        <vibe:table.cell align="right" variant="strong">$4,250.00</vibe:table.cell>
                    </vibe:table.footer>
                </vibe:table>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Sortable Columns --}}
    <x-docs.ui.section
        id="sortable"
        :title="__('docs/table.sortable.title')"
        :description="__('docs/table.sortable.desc')"
        divider
    >
        <vibe:preview :title="__('docs/table.sortable.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:table>
    <\vibe:table.header>
        <\vibe:table.column sortable :sorted="true" direction="asc">Department</\vibe:table.column>
        <\vibe:table.column sortable align="right">Performance</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:table.rows>
        <\vibe:table.row>
            <\vibe:table.cell variant="strong">Engineering</\vibe:table.cell>
            <\vibe:table.cell align="right">98%</\vibe:table.cell>
        </\vibe:table.row>
        <\vibe:table.row>
            <\vibe:table.cell variant="strong">Product</\vibe:table.cell>
            <\vibe:table.cell align="right">94%</\vibe:table.cell>
        </\vibe:table.row>
        <\vibe:table.row>
            <\vibe:table.cell variant="strong">Design</\vibe:table.cell>
            <\vibe:table.cell align="right">96%</\vibe:table.cell>
        </\vibe:table.row>
    </\vibe:table.rows>
</\vibe:table>
            </vibe:preview.code>

            <div class="w-full">
                <vibe:table>
                    <vibe:table.header>
                        <vibe:table.column sortable :sorted="true" direction="asc">{{ __('docs/table.sortable.department') }}</vibe:table.column>
                        <vibe:table.column sortable align="right">{{ __('docs/table.sortable.performance') }}</vibe:table.column>
                    </vibe:table.header>
                    <vibe:table.rows>
                        <vibe:table.row>
                            <vibe:table.cell variant="strong">{{ __('docs/table.sortable.dept_engineering') }}</vibe:table.cell>
                            <vibe:table.cell align="right">98%</vibe:table.cell>
                        </vibe:table.row>
                        <vibe:table.row>
                            <vibe:table.cell variant="strong">{{ __('docs/table.sortable.dept_product') }}</vibe:table.cell>
                            <vibe:table.cell align="right">94%</vibe:table.cell>
                        </vibe:table.row>
                        <vibe:table.row>
                            <vibe:table.cell variant="strong">{{ __('docs/table.sortable.dept_design') }}</vibe:table.cell>
                            <vibe:table.cell align="right">96%</vibe:table.cell>
                        </vibe:table.row>
                    </vibe:table.rows>
                </vibe:table>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Selectable Rows --}}
    <x-docs.ui.section
        id="selection"
        :title="__('docs/table.selection.title')"
        :description="__('docs/table.selection.desc')"
        divider
    >
        <vibe:preview :title="__('docs/table.selection.preview_title')" :center="false">
            <vibe:preview.code>
<div x-data="{ selectedValues: ['1'] }" @vibe-table-selection-change="selectedValues = $event.detail.values" class="space-y-3">
    <div class="flex items-center justify-between text-xs text-muted-foreground">
        <span>Hold Shift to select a range.</span>
        <\vibe:badge variant="secondary" class="font-mono" x-text="selectedValues.length + ' selected'" />
    </div>
    <\vibe:table selectable>
        <\vibe:table.header>
            <\vibe:table.column class="w-10">
                <\vibe:checkbox vibe:table:select-all aria-label="Select all rows" />
            </\vibe:table.column>
            <\vibe:table.column>User</\vibe:table.column>
            <\vibe:table.column>Plan</\vibe:table.column>
            <\vibe:table.column align="right">Action</\vibe:table.column>
        </\vibe:table.header>
        <\vibe:table.rows>
            <\vibe:table.row value="1" :selected="true">
                <\vibe:table.cell><\vibe:checkbox checked aria-label="Select row 1" /></\vibe:table.cell>
                <\vibe:table.cell variant="strong">Dani Ramadhan</\vibe:table.cell>
                <\vibe:table.cell variant="muted">Enterprise</\vibe:table.cell>
                <\vibe:table.cell align="right"><\vibe:button size="xs" variant="secondary">Edit</\vibe:button></\vibe:table.cell>
            </\vibe:table.row>
        </\vibe:table.rows>
    </\vibe:table>
</div>
            </vibe:preview.code>

            <div class="w-full space-y-3" x-data="{ selectedValues: ['1'] }" @vibe-table-selection-change="selectedValues = $event.detail.values">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-muted-foreground">
                    <span>{{ __('docs/table.selection.shift_hint') }}</span>
                    <vibe:badge variant="secondary" class="font-mono" x-text="selectedValues.length + ' {{ __('docs/table.selection.selected_count') }}'" />
                </div>

                <vibe:table selectable>
                    <vibe:table.header>
                        <vibe:table.column class="w-10 align-middle">
                            <vibe:checkbox vibe:table:select-all wrapperClass="flex items-center" :aria-label="__('docs/table.selection.select_all_rows')" />
                        </vibe:table.column>
                        <vibe:table.column>{{ __('docs/table.selection.user') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/table.selection.plan') }}</vibe:table.column>
                        <vibe:table.column align="right">{{ __('docs/table.selection.action') }}</vibe:table.column>
                    </vibe:table.header>

                    <vibe:table.rows>
                        @foreach ([
                            ['id' => '1', 'name' => 'Dani Ramadhan', 'plan' => 'Enterprise', 'selected' => true],
                            ['id' => '2', 'name' => 'Eka Wulandari', 'plan' => 'Pro', 'selected' => false],
                            ['id' => '3', 'name' => 'Fajar Nugroho', 'plan' => 'Starter', 'selected' => false],
                            ['id' => '4', 'name' => 'Gita Pertiwi', 'plan' => 'Enterprise', 'selected' => false],
                        ] as $row)
                            <vibe:table.row :value="$row['id']" :selected="$row['selected']">
                                <vibe:table.cell>
                                    <vibe:checkbox :checked="$row['selected']" wrapperClass="flex items-center" :aria-label="__('docs/table.selection.select_row', ['name' => $row['name']])" />
                                </vibe:table.cell>
                                <vibe:table.cell variant="strong">
                                    {{ $row['name'] }}
                                    @if ($row['selected'])
                                        <span class="text-xs font-normal text-muted-foreground">{{ __('docs/table.selection.selected_badge') }}</span>
                                    @endif
                                </vibe:table.cell>
                                <vibe:table.cell variant="muted">{{ $row['plan'] }}</vibe:table.cell>
                                <vibe:table.cell align="right">
                                    <vibe:button size="xs" variant="secondary">{{ __('docs/table.selection.edit') }}</vibe:button>
                                </vibe:table.cell>
                            </vibe:table.row>
                        @endforeach
                    </vibe:table.rows>
                </vibe:table>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Empty State --}}
    <x-docs.ui.section
        id="empty-state"
        :title="__('docs/table.empty_state.title')"
        :description="__('docs/table.empty_state.desc')"
        divider
    >
        <vibe:preview :title="__('docs/table.empty_state.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:table>
    <\vibe:table.header>
        <\vibe:table.column>{{ __('docs/table.variants.product') }}</\vibe:table.column>
        <\vibe:table.column>{{ __('docs/table.empty_state.stock') }}</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:table.rows>
        <\vibe:table.empty
            title="{{ __('docs/table.empty_state.empty_title') }}"
            description="{{ __('docs/table.empty_state.empty_desc') }}"
        >
            <\vibe:button variant="secondary">{{ __('docs/table.empty_state.clear_filters') }}</\vibe:button>
        </\vibe:table.empty>
    </\vibe:table.rows>
</\vibe:table>
            </vibe:preview.code>

            <div class="w-full">
                <vibe:table>
                    <vibe:table.header>
                        <vibe:table.column>{{ __('docs/table.variants.product') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/table.variants.category') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/table.empty_state.stock') }}</vibe:table.column>
                    </vibe:table.header>
                    <vibe:table.rows>
                        <vibe:table.empty
                            :title="__('docs/table.empty_state.empty_title')"
                            :description="__('docs/table.empty_state.empty_desc')"
                        >
                            <vibe:button variant="secondary">{{ __('docs/table.empty_state.clear_filters') }}</vibe:button>
                        </vibe:table.empty>
                    </vibe:table.rows>
                </vibe:table>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Row & Column Reorder --}}
    <x-docs.ui.section
        id="reorder"
        :title="__('docs/table.reorder.title')"
        :description="__('docs/table.reorder.desc')"
        divider
    >
        <vibe:preview :title="__('docs/table.reorder.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:table reorder-rows reorder-columns>
    <\vibe:table.header>
        <\vibe:table.column column-key="task">{{ __('docs/table.reorder.col_task') }}</\vibe:table.column>
        <\vibe:table.column column-key="owner">{{ __('docs/table.reorder.col_owner') }}</\vibe:table.column>
        <\vibe:table.column column-key="priority" align="right">{{ __('docs/table.reorder.col_priority') }}</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:table.rows>
        <\vibe:table.row value="t-1">
            <\vibe:table.cell variant="strong">Design tokens</\vibe:table.cell>
            <\vibe:table.cell variant="muted">Nadia</\vibe:table.cell>
            <\vibe:table.cell align="right"><\vibe:badge variant="danger">High</\vibe:badge></\vibe:table.cell>
        </\vibe:table.row>
    </\vibe:table.rows>
</\vibe:table>
            </vibe:preview.code>

            <div
                class="w-full space-y-3"
                x-data="{ rowOrder: ['t-1', 't-2', 't-3'], colOrder: ['task', 'owner', 'priority'] }"
                @vibe-table-row-reorder="rowOrder = $event.detail.order"
                @vibe-table-column-reorder="colOrder = $event.detail.order"
            >
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-muted-foreground">
                    <span>{{ __('docs/table.reorder.hint') }}</span>
                    <div class="flex flex-wrap items-center gap-1.5 font-mono">
                        <vibe:badge variant="secondary" x-text="'rows: ' + rowOrder.join(' → ')" />
                        <vibe:badge variant="secondary" x-text="'cols: ' + colOrder.join(' → ')" />
                    </div>
                </div>

                <vibe:table reorder-rows reorder-columns>
                    <vibe:table.header>
                        <vibe:table.column column-key="task">{{ __('docs/table.reorder.col_task') }}</vibe:table.column>
                        <vibe:table.column column-key="owner">{{ __('docs/table.reorder.col_owner') }}</vibe:table.column>
                        <vibe:table.column column-key="priority" align="right">{{ __('docs/table.reorder.col_priority') }}</vibe:table.column>
                    </vibe:table.header>
                    <vibe:table.rows>
                        <vibe:table.row value="t-1">
                            <vibe:table.cell variant="strong">{{ __('docs/table.reorder.row_1') }}</vibe:table.cell>
                            <vibe:table.cell variant="muted">Nadia</vibe:table.cell>
                            <vibe:table.cell align="right"><vibe:badge variant="danger" class="rounded-full">High</vibe:badge></vibe:table.cell>
                        </vibe:table.row>
                        <vibe:table.row value="t-2">
                            <vibe:table.cell variant="strong">{{ __('docs/table.reorder.row_2') }}</vibe:table.cell>
                            <vibe:table.cell variant="muted">Raka</vibe:table.cell>
                            <vibe:table.cell align="right"><vibe:badge variant="warning" class="rounded-full">Medium</vibe:badge></vibe:table.cell>
                        </vibe:table.row>
                        <vibe:table.row value="t-3">
                            <vibe:table.cell variant="strong">{{ __('docs/table.reorder.row_3') }}</vibe:table.cell>
                            <vibe:table.cell variant="muted">Bima</vibe:table.cell>
                            <vibe:table.cell align="right"><vibe:badge variant="secondary" class="rounded-full">Normal</vibe:badge></vibe:table.cell>
                        </vibe:table.row>
                    </vibe:table.rows>
                </vibe:table>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Column Resizing & Density Size Control --}}
    <x-docs.ui.section
        id="resize-density"
        :title="__('docs/table.resize_density.title')"
        :description="__('docs/table.resize_density.desc')"
        divider
    >
        <vibe:preview :title="__('docs/table.resize_density.preview_title')" :center="false">
            <vibe:preview.code>
<div x-data="{ rowOrder: ['t-1', 't-2', 't-3'], colOrder: ['task', 'owner', 'priority'] }" class="space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-muted-foreground">
        <span>Drag handles to reorder rows or columns.</span>
        <div class="flex flex-wrap items-center gap-1.5 font-mono">
            <\vibe:badge variant="secondary" x-text="'rows: ' + rowOrder.join(' -> ')" />
            <\vibe:badge variant="secondary" x-text="'cols: ' + colOrder.join(' -> ')" />
        </div>
    </div>
    <\vibe:table resizable show-size-control size="md" storage-key="docs-table-layout">
        <\vibe:table.header>
            <\vibe:table.column column-key="service" width="220" min-width="140">Service</\vibe:table.column>
            <\vibe:table.column column-key="region" width="160">Region</\vibe:table.column>
            <\vibe:table.column column-key="status" width="140">Status</\vibe:table.column>
            <\vibe:table.column column-key="latency" :resizable="false" align="right">Latency</\vibe:table.column>
        </\vibe:table.header>
        <\vibe:table.rows>
            <\vibe:table.row>
                <\vibe:table.cell variant="strong">Auth Gateway</\vibe:table.cell>
                <\vibe:table.cell variant="muted">ap-southeast-1</\vibe:table.cell>
                <\vibe:table.cell><\vibe:badge variant="success" class="rounded-full">Healthy</\vibe:badge></\vibe:table.cell>
                <\vibe:table.cell align="right">18 ms</\vibe:table.cell>
            </\vibe:table.row>
        </\vibe:table.rows>
    </\vibe:table>
</div>
            </vibe:preview.code>

            <div class="w-full space-y-2">
                <p class="text-xs text-muted-foreground">{{ __('docs/table.resize_density.hint') }}</p>
                <vibe:table resizable show-size-control size="md" storage-key="docs-table-layout">
                    <vibe:table.header>
                        <vibe:table.column column-key="service" width="220" min-width="140">{{ __('docs/table.resize_density.col_service') }}</vibe:table.column>
                        <vibe:table.column column-key="region" width="160">{{ __('docs/table.resize_density.col_region') }}</vibe:table.column>
                        <vibe:table.column column-key="status" width="140">{{ __('docs/table.resize_density.col_status') }}</vibe:table.column>
                        <vibe:table.column column-key="latency" :resizable="false" align="right">{{ __('docs/table.resize_density.col_latency') }}</vibe:table.column>
                    </vibe:table.header>
                    <vibe:table.rows>
                        <vibe:table.row>
                            <vibe:table.cell variant="strong">Auth Gateway</vibe:table.cell>
                            <vibe:table.cell variant="muted">ap-southeast-1</vibe:table.cell>
                            <vibe:table.cell><vibe:badge variant="success" class="rounded-full">Healthy</vibe:badge></vibe:table.cell>
                            <vibe:table.cell align="right">18 ms</vibe:table.cell>
                        </vibe:table.row>
                        <vibe:table.row>
                            <vibe:table.cell variant="strong">Billing Worker</vibe:table.cell>
                            <vibe:table.cell variant="muted">ap-southeast-3</vibe:table.cell>
                            <vibe:table.cell><vibe:badge variant="warning" class="rounded-full">Degraded</vibe:badge></vibe:table.cell>
                            <vibe:table.cell align="right">142 ms</vibe:table.cell>
                        </vibe:table.row>
                        <vibe:table.row>
                            <vibe:table.cell variant="strong">Webhook Relay</vibe:table.cell>
                            <vibe:table.cell variant="muted">us-east-1</vibe:table.cell>
                            <vibe:table.cell><vibe:badge variant="success" class="rounded-full">Healthy</vibe:badge></vibe:table.cell>
                            <vibe:table.cell align="right">31 ms</vibe:table.cell>
                        </vibe:table.row>
                    </vibe:table.rows>
                </vibe:table>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. Sticky Header, Scrollable Body, Sticky Footer & Pinned Columns --}}
    <x-docs.ui.section
        id="sticky-pinned"
        :title="__('docs/table.sticky_pinned.title')"
        :description="__('docs/table.sticky_pinned.desc')"
        divider
    >
        <vibe:preview :title="__('docs/table.sticky_pinned.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:table sticky-header sticky-footer max-height="280px" variant="striped">
    <\vibe:table.header>
        <\vibe:table.column pin="left" width="90">{{ __('docs/table.sticky_pinned.col_id') }}</\vibe:table.column>
        <\vibe:table.column pin="left" width="180">{{ __('docs/table.sticky_pinned.col_service') }}</\vibe:table.column>
        <\vibe:table.column width="180">{{ __('docs/table.sticky_pinned.col_region') }}</\vibe:table.column>
        <\vibe:table.column width="220">{{ __('docs/table.sticky_pinned.col_owner') }}</\vibe:table.column>
        <\vibe:table.column width="220">{{ __('docs/table.sticky_pinned.col_endpoint') }}</\vibe:table.column>
        <\vibe:table.column pin="right" width="120" align="right">{{ __('docs/table.sticky_pinned.col_status') }}</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:table.rows>
        <\vibe:table.row>
            <\vibe:table.cell>SVC-01</\vibe:table.cell>
            <\vibe:table.cell variant="strong">Auth Gateway</\vibe:table.cell>
            <\vibe:table.cell variant="muted">ap-southeast-1</\vibe:table.cell>
            <\vibe:table.cell variant="muted">Platform Security</\vibe:table.cell>
            <\vibe:table.cell class="font-mono text-xs">https://auth.edge.internal/v2/token</\vibe:table.cell>
            <\vibe:table.cell align="right"><\vibe:badge variant="success" class="rounded-full">Healthy</\vibe:badge></\vibe:table.cell>
        </\vibe:table.row>
    </\vibe:table.rows>
    <\vibe:table.footer>
        <\vibe:table.cell colspan="5">{{ __('docs/table.sticky_pinned.total_label') }}</\vibe:table.cell>
        <\vibe:table.cell align="right" class="font-mono">8 services</\vibe:table.cell>
    </\vibe:table.footer>
</\vibe:table>
            </vibe:preview.code>

            <div class="w-full space-y-2">
                <p class="text-xs text-muted-foreground">{{ __('docs/table.sticky_pinned.hint') }}</p>
                <vibe:table sticky-header sticky-footer max-height="280px" variant="striped">
                    <vibe:table.header>
                        <vibe:table.column pin="left" width="90">{{ __('docs/table.sticky_pinned.col_id') }}</vibe:table.column>
                        <vibe:table.column pin="left" width="180">{{ __('docs/table.sticky_pinned.col_service') }}</vibe:table.column>
                        <vibe:table.column width="170">{{ __('docs/table.sticky_pinned.col_region') }}</vibe:table.column>
                        <vibe:table.column width="200">{{ __('docs/table.sticky_pinned.col_owner') }}</vibe:table.column>
                        <vibe:table.column width="280">{{ __('docs/table.sticky_pinned.col_endpoint') }}</vibe:table.column>
                        <vibe:table.column width="160">{{ __('docs/table.sticky_pinned.col_sla') }}</vibe:table.column>
                        <vibe:table.column pin="right" width="120" align="right">{{ __('docs/table.sticky_pinned.col_status') }}</vibe:table.column>
                    </vibe:table.header>
                    <vibe:table.rows>
                        @foreach ([
                            ['SVC-01', 'Auth Gateway', 'ap-southeast-1', 'Platform Security', 'https://auth.edge.internal/v2/token', '99.99%', 'Healthy', 'success'],
                            ['SVC-02', 'Billing Worker', 'ap-southeast-3', 'Revenue Core', 'https://billing.edge.internal/v1/ledger', '99.95%', 'Healthy', 'success'],
                            ['SVC-03', 'Webhook Relay', 'us-east-1', 'Integrations', 'https://hooks.edge.internal/v2/dispatch', '99.50%', 'Degraded', 'warning'],
                            ['SVC-04', 'Media Transcoder', 'eu-west-1', 'Content Pipeline', 'https://media.edge.internal/v1/encode', '99.98%', 'Healthy', 'success'],
                            ['SVC-05', 'Search Indexer', 'ap-southeast-1', 'Discovery', 'https://search.edge.internal/v3/query', '99.99%', 'Healthy', 'success'],
                            ['SVC-06', 'Notification Bus', 'us-west-2', 'Messaging', 'https://notify.edge.internal/v1/push', '99.90%', 'Healthy', 'success'],
                            ['SVC-07', 'Report Generator', 'ap-southeast-1', 'Analytics', 'https://reports.edge.internal/v1/export', '99.85%', 'Healthy', 'success'],
                            ['SVC-08', 'Audit Archive', 'eu-central-1', 'Compliance', 'https://audit.edge.internal/v1/events', '99.99%', 'Healthy', 'success'],
                        ] as [$svcId, $svcName, $region, $owner, $endpoint, $sla, $statusLabel, $badgeVariant])
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono text-xs" nowrap>{{ $svcId }}</vibe:table.cell>
                                <vibe:table.cell variant="strong" nowrap>{{ $svcName }}</vibe:table.cell>
                                <vibe:table.cell variant="muted" nowrap>{{ $region }}</vibe:table.cell>
                                <vibe:table.cell variant="muted" nowrap>{{ $owner }}</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-xs" nowrap>{{ $endpoint }}</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-xs" nowrap>{{ $sla }}</vibe:table.cell>
                                <vibe:table.cell align="right" nowrap><vibe:badge :variant="$badgeVariant" class="rounded-full">{{ $statusLabel }}</vibe:badge></vibe:table.cell>
                            </vibe:table.row>
                        @endforeach
                    </vibe:table.rows>
                    <vibe:table.footer>
                        <vibe:table.cell colspan="6">{{ __('docs/table.sticky_pinned.total_label') }}</vibe:table.cell>
                        <vibe:table.cell align="right" class="font-mono">8 services</vibe:table.cell>
                    </vibe:table.footer>
                </vibe:table>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    @include('docs.table.partials.api-reference')
</x-docs.ui.page>
