{{-- Sheet Group (Stacked Sheets) --}}
<x-docs.ui.section
    id="sheet-group"
    :title="__('docs/sheet.sheet_group.title')"
    :description="__('docs/sheet.sheet_group.desc')"
    divider
>
    <div class="space-y-6">
        <vibe:preview :title="__('docs/sheet.sheet_group.preview_one_title')">
            <vibe:preview.code>
<\vibe:button variant="primary" @click="$vibe.sheet('order-sheet').show()">
    {{ __('docs/sheet.sheet_group.open_one_btn') }}
</\vibe:button>
<\vibe:button variant="secondary" @click="$vibe.sheet('order-sheet').show(); $vibe.sheet('customer-sheet').show(); $vibe.sheet('address-sheet').show()">
    {{ __('docs/sheet.sheet_group.open_three_btn') }}
</\vibe:button>

<\vibe:sheet.group id="order-group" close-mode="one">
    <\vibe:sheet id="order-sheet" size="lg">
        <\vibe:sheet.header>
            <p class="font-semibold text-sm">Order #1024</p>
        </\vibe:sheet.header>
        <\vibe:sheet.content class="space-y-4">
            <p class="text-sm text-muted-foreground">{{ __('docs/sheet.sheet_group.order_desc') }}</p>
            <\vibe:button variant="secondary" @click="$vibe.sheet('customer-sheet').show()">
                {{ __('docs/sheet.sheet_group.open_customer_btn') }}
            </\vibe:button>
        </\vibe:sheet.content>
    </\vibe:sheet>

    <\vibe:sheet id="customer-sheet" size="md">
        <\vibe:sheet.header>
            <p class="font-semibold text-sm">{{ __('docs/sheet.sheet_group.customer_title') }}</p>
        </\vibe:sheet.header>
        <\vibe:sheet.content class="space-y-4">
            <p class="text-sm text-muted-foreground">{{ __('docs/sheet.sheet_group.customer_desc') }}</p>
            <\vibe:button variant="secondary" @click="$vibe.sheet('address-sheet').show()">
                {{ __('docs/sheet.sheet_group.open_address_btn') }}
            </\vibe:button>
        </\vibe:sheet.content>
    </\vibe:sheet>

    <\vibe:sheet id="address-sheet" size="sm">
        <\vibe:sheet.header>
            <p class="font-semibold text-sm">{{ __('docs/sheet.sheet_group.address_title') }}</p>
        </\vibe:sheet.header>
        <\vibe:sheet.content class="space-y-3">
            <p class="text-sm text-muted-foreground">{{ __('docs/sheet.sheet_group.address_desc') }}</p>
        </\vibe:sheet.content>
        <\vibe:sheet.footer class="flex justify-end gap-2">
            <\vibe:button type="button" variant="secondary" @click="$vibe.sheetGroup('order-group').closeTop()">{{ __('docs/sheet.sheet_group.close_top_btn') }}</\vibe:button>
            <\vibe:button type="button" variant="primary" @click="$vibe.sheetGroup('order-group').closeAll()">{{ __('docs/sheet.sheet_group.close_all_btn') }}</\vibe:button>
        </\vibe:sheet.footer>
    </\vibe:sheet>
</\vibe:sheet.group>
            </vibe:preview.code>

            <div class="w-full flex flex-wrap items-center justify-center gap-2.5">
                <vibe:button variant="primary" @click="$vibe.sheet('demo-grp-one-order').show()">
                    {{ __('docs/sheet.sheet_group.open_one_btn') }}
                </vibe:button>
                <vibe:button variant="secondary" @click="$vibe.sheet('demo-grp-one-order').show(); $vibe.sheet('demo-grp-one-customer').show(); $vibe.sheet('demo-grp-one-address').show()">
                    {{ __('docs/sheet.sheet_group.open_three_btn') }}
                </vibe:button>

                <vibe:sheet.group id="demo-grp-one" close-mode="one">
                    <vibe:sheet id="demo-grp-one-order" size="lg">
                        <vibe:sheet.header>
                            <p vibe:toc:ignore class="font-semibold text-sm text-foreground">Order #1024</p>
                            <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/sheet.sheet_group.mode_one_badge') }}</p>
                        </vibe:sheet.header>
                        <vibe:sheet.content class="space-y-4">
                            <p class="text-sm text-muted-foreground">{{ __('docs/sheet.sheet_group.order_desc') }}</p>
                            <vibe:button variant="secondary" @click="$vibe.sheet('demo-grp-one-customer').show()">
                                {{ __('docs/sheet.sheet_group.open_customer_btn') }}
                            </vibe:button>
                        </vibe:sheet.content>
                    </vibe:sheet>

                    <vibe:sheet id="demo-grp-one-customer" size="md">
                        <vibe:sheet.header>
                            <p vibe:toc:ignore class="font-semibold text-sm text-foreground">{{ __('docs/sheet.sheet_group.customer_title') }}</p>
                        </vibe:sheet.header>
                        <vibe:sheet.content class="space-y-4">
                            <p class="text-sm text-muted-foreground">{{ __('docs/sheet.sheet_group.customer_desc') }}</p>
                            <vibe:button variant="secondary" @click="$vibe.sheet('demo-grp-one-address').show()">
                                {{ __('docs/sheet.sheet_group.open_address_btn') }}
                            </vibe:button>
                        </vibe:sheet.content>
                    </vibe:sheet>

                    <vibe:sheet id="demo-grp-one-address" size="sm">
                        <vibe:sheet.header>
                            <p vibe:toc:ignore class="font-semibold text-sm text-foreground">{{ __('docs/sheet.sheet_group.address_title') }}</p>
                        </vibe:sheet.header>
                        <vibe:sheet.content class="space-y-3">
                            <p class="text-sm text-muted-foreground">{{ __('docs/sheet.sheet_group.address_desc') }}</p>
                        </vibe:sheet.content>
                        <vibe:sheet.footer class="flex justify-end gap-2">
                            <vibe:button type="button" variant="secondary" @click="$vibe.sheetGroup('demo-grp-one').closeTop()">{{ __('docs/sheet.sheet_group.close_top_btn') }}</vibe:button>
                            <vibe:button type="button" variant="primary" @click="$vibe.sheetGroup('demo-grp-one').closeAll()">{{ __('docs/sheet.sheet_group.close_all_btn') }}</vibe:button>
                        </vibe:sheet.footer>
                    </vibe:sheet>
                </vibe:sheet.group>
            </div>
        </vibe:preview>

        <vibe:preview :title="__('docs/sheet.sheet_group.preview_all_title')">
            <vibe:preview.code>
<\vibe:button variant="primary" @click="$vibe.sheet('filter-sheet').show()">
    {{ __('docs/sheet.sheet_group.open_all_btn') }}
</\vibe:button>
<\vibe:button variant="secondary" @click="$vibe.sheet('filter-sheet').show(); $vibe.sheet('date-sheet').show(); $vibe.sheet('sort-sheet').show()">
    {{ __('docs/sheet.sheet_group.open_three_btn') }}
</\vibe:button>

<\vibe:sheet.group id="filter-group" close-mode="all" escape-mode="one">
    <\vibe:sheet id="filter-sheet" size="lg">
        <\vibe:sheet.header>
            <p class="font-semibold text-sm">{{ __('docs/sheet.sheet_group.filter_title') }}</p>
        </\vibe:sheet.header>
        <\vibe:sheet.content class="space-y-4">
            <p class="text-sm text-muted-foreground">{{ __('docs/sheet.sheet_group.filter_desc') }}</p>
            <\vibe:button variant="secondary" @click="$vibe.sheet('date-sheet').show()">
                {{ __('docs/sheet.sheet_group.open_date_btn') }}
            </\vibe:button>
        </\vibe:sheet.content>
    </\vibe:sheet>

    <\vibe:sheet id="date-sheet" size="md">
        <\vibe:sheet.header>
            <p class="font-semibold text-sm">{{ __('docs/sheet.sheet_group.date_title') }}</p>
        </\vibe:sheet.header>
        <\vibe:sheet.content class="space-y-4">
            <p class="text-sm text-muted-foreground">{{ __('docs/sheet.sheet_group.date_desc') }}</p>
            <\vibe:button variant="secondary" @click="$vibe.sheet('sort-sheet').show()">
                {{ __('docs/sheet.sheet_group.open_sort_btn') }}
            </\vibe:button>
        </\vibe:sheet.content>
    </\vibe:sheet>

    <\vibe:sheet id="sort-sheet" size="sm">
        <\vibe:sheet.header>
            <p class="font-semibold text-sm">{{ __('docs/sheet.sheet_group.sort_title') }}</p>
        </\vibe:sheet.header>
        <\vibe:sheet.content>
            <p class="text-sm text-muted-foreground">{{ __('docs/sheet.sheet_group.sort_desc') }}</p>
        </\vibe:sheet.content>
    </\vibe:sheet>
</\vibe:sheet.group>
            </vibe:preview.code>

            <div class="w-full flex flex-wrap items-center justify-center gap-2.5">
                <vibe:button variant="primary" @click="$vibe.sheet('demo-grp-all-filter').show()">
                    {{ __('docs/sheet.sheet_group.open_all_btn') }}
                </vibe:button>
                <vibe:button variant="secondary" @click="$vibe.sheet('demo-grp-all-filter').show(); $vibe.sheet('demo-grp-all-date').show(); $vibe.sheet('demo-grp-all-sort').show()">
                    {{ __('docs/sheet.sheet_group.open_three_btn') }}
                </vibe:button>

                <vibe:sheet.group id="demo-grp-all" close-mode="all" escape-mode="one">
                    <vibe:sheet id="demo-grp-all-filter" size="lg">
                        <vibe:sheet.header>
                            <p vibe:toc:ignore class="font-semibold text-sm text-foreground">{{ __('docs/sheet.sheet_group.filter_title') }}</p>
                            <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/sheet.sheet_group.mode_all_badge') }}</p>
                        </vibe:sheet.header>
                        <vibe:sheet.content class="space-y-4">
                            <p class="text-sm text-muted-foreground">{{ __('docs/sheet.sheet_group.filter_desc') }}</p>
                            <vibe:button variant="secondary" @click="$vibe.sheet('demo-grp-all-date').show()">
                                {{ __('docs/sheet.sheet_group.open_date_btn') }}
                            </vibe:button>
                        </vibe:sheet.content>
                    </vibe:sheet>

                    <vibe:sheet id="demo-grp-all-date" size="md">
                        <vibe:sheet.header>
                            <p vibe:toc:ignore class="font-semibold text-sm text-foreground">{{ __('docs/sheet.sheet_group.date_title') }}</p>
                        </vibe:sheet.header>
                        <vibe:sheet.content class="space-y-4">
                            <p class="text-sm text-muted-foreground">{{ __('docs/sheet.sheet_group.date_desc') }}</p>
                            <vibe:button variant="secondary" @click="$vibe.sheet('demo-grp-all-sort').show()">
                                {{ __('docs/sheet.sheet_group.open_sort_btn') }}
                            </vibe:button>
                        </vibe:sheet.content>
                    </vibe:sheet>

                    <vibe:sheet id="demo-grp-all-sort" size="sm">
                        <vibe:sheet.header>
                            <p vibe:toc:ignore class="font-semibold text-sm text-foreground">{{ __('docs/sheet.sheet_group.sort_title') }}</p>
                        </vibe:sheet.header>
                        <vibe:sheet.content>
                            <p class="text-sm text-muted-foreground">{{ __('docs/sheet.sheet_group.sort_desc') }}</p>
                        </vibe:sheet.content>
                    </vibe:sheet>
                </vibe:sheet.group>
            </div>
        </vibe:preview>

        <div class="space-y-5">
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/sheet.sheet_group.patterns_title') }}</h3>

            <div class="space-y-2">
                <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/sheet.sheet_group.child_sizing_caption')) !!}</p>
                <vibe:highlight language="blade" :title="__('docs/sheet.sheet_group.child_sizing_title')">
<\vibe:sheet.group id="stacked-sizes" close-mode="one" :offset="24" :max-visible-depth="3">
    {{-- Lapisan 1 (paling lebar / belakang): 500px --}}
    <\vibe:sheet id="layer-1" size="lg">...</\vibe:sheet>

    {{-- Lapisan 2 (tengah): 420px kustom --}}
    <\vibe:sheet id="layer-2" :defaultSize="420">...</\vibe:sheet>

    {{-- Lapisan 3 (paling depan): 300px, penuh di layar mobile --}}
    <\vibe:sheet id="layer-3" size="sm" mobileSize="full" class="w-full sm:max-w-[300px]">...</\vibe:sheet>
</\vibe:sheet.group>
                </vibe:highlight>
            </div>

            <div class="space-y-2">
                <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/sheet.sheet_group.detached_caption')) !!}</p>
                <vibe:highlight language="blade" :title="__('docs/sheet.sheet_group.detached_title')">
<\vibe:sheet.group id="checkout-stack" close-mode="one" underlay-click="focus" />

{{-- Inside separate Livewire components or partials --}}
<\vibe:sheet id="cart-sheet" group="checkout-stack">...</\vibe:sheet>
<\vibe:sheet id="voucher-sheet" group="checkout-stack">...</\vibe:sheet>
                </vibe:highlight>
            </div>

            <div class="space-y-2">
                <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/sheet.sheet_group.programmatic_caption')) !!}</p>
                <vibe:highlight language="js" :title="__('docs/sheet.sheet_group.programmatic_title')">
$vibe.sheetGroup('checkout-stack').count();
$vibe.sheetGroup('checkout-stack').top();
$vibe.sheetGroup('checkout-stack').closeTop();
$vibe.sheetGroup('checkout-stack').closeAll();

window.addEventListener('sheet-group-change', (e) => {
    console.log(e.detail.id, e.detail.stack, e.detail.count, e.detail.topId);
});
                </vibe:highlight>
            </div>
        </div>
    </div>
</x-docs.ui.section>
