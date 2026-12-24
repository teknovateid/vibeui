@php
    $cliPageCode = <<<'BASH'
# 1. Interactive prompt (lets you pick layout, static vs CRUD, or page type)
php artisan vibe:page

# 2. Standard page with starter cards & modal
php artisan vibe:page admin reports

# 3. Clean blank page inside topbar layout
php artisan vibe:page admin changelog --blank --style=topbar

# 4. Separate index, create, and edit resource views + grouped sidebar menu
php artisan vibe:page admin products --resource
BASH;

    $manualViewCode = <<<'BLADE'
{{-- resources/views/admin/invoices/index.blade.php --}}
<x-admin.layouts.sidebar>
    <vibe:seo title="Invoices" description="Manage customer invoices and payments." />

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-foreground">Invoices</h1>
                <p class="text-sm text-muted-foreground">Track pending balances and export monthly statements.</p>
            </div>
            <div class="flex items-center gap-2">
                <vibe:button variant="secondary" href="{{ route('admin.index') }}" wire:navigate>
                    Back to Overview
                </vibe:button>
                <vibe:button variant="primary" href="{{ route('admin.invoices.create') }}" wire:navigate>
                    New Invoice
                </vibe:button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <vibe:stat label="Paid This Month" value="$24,800" change="+12.4%" trend="up" />
            <vibe:stat label="Pending" value="$4,120" change="8 open" trend="neutral" />
            <vibe:stat label="Overdue" value="$680" change="-2.1%" trend="down" />
        </div>

        <vibe:card>
            <vibe:card.header>
                <vibe:card.title>Recent Activity</vibe:card.title>
                <vibe:card.description>Latest billing events across workspaces.</vibe:card.description>
            </vibe:card.header>
            <vibe:card.content>
                <vibe:empty title="No invoices filtered" description="Select a period or create a new invoice to begin." />
            </vibe:card.content>
        </vibe:card>
    </div>
</x-admin.layouts.sidebar>
BLADE;

    $manualRouteCode = <<<'PHP'
// routes/admin.php
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.index')->name('index');
    Route::view('/invoices', 'admin.invoices.index')->name('invoices.index');
    Route::view('/invoices/create', 'admin.invoices.create')->name('invoices.create');
});
PHP;

    $manualMenuCode = <<<'BLADE'
{{-- resources/views/components/admin/partials/sidebar-menu.blade.php --}}
<vibe:nav.item
    wire:navigate.hover
    href="{{ route('admin.invoices.index') }}"
    :active="request()->routeIs('admin.invoices.*')"
>
    Invoices
</vibe:nav.item>
BLADE;

    $livewirePhpCode = <<<'PHP'
<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.admin.layouts.sidebar')]
#[Title('Billing Settings')]
class BillingSettings extends Component
{
    public string $company = 'Acme Studio';
    public string $currency = 'USD';

    public function save(): void
    {
        $this->validate([
            'company' => ['required', 'string', 'max:120'],
            'currency' => ['required', 'in:USD,IDR,EUR'],
        ]);

        $this->dispatch('vibe-toast', type: 'success', message: 'Billing settings saved.');
    }

    public function render()
    {
        return view('livewire.admin.billing-settings');
    }
}
PHP;

    $livewireRouteAndViewCode = <<<'BLADE'
{{-- routes/admin.php: Route::get('/billing', \App\Livewire\Admin\BillingSettings::class)->name('billing'); --}}
{{-- resources/views/livewire/admin/billing-settings.blade.php --}}
<div class="mx-auto max-w-2xl space-y-6">
    <vibe:card>
        <vibe:card.header>
            <vibe:card.title>Billing Settings</vibe:card.title>
            <vibe:card.description>Managed reactively by a full-page Livewire 3 component.</vibe:card.description>
        </vibe:card.header>
        <vibe:card.content>
            <form wire:submit="save" class="space-y-4">
                <vibe:input label="Company Name" wire:model="company" required />
                <vibe:select
                    label="Default Currency"
                    wire:model="currency"
                    :options="['USD' => 'US Dollar ($)', 'IDR' => 'Indonesian Rupiah (Rp)', 'EUR' => 'Euro (€)']"
                />
                <div class="flex justify-end gap-2 pt-2">
                    <vibe:button type="button" variant="secondary" wire:navigate href="{{ route('admin.index') }}">
                        Cancel
                    </vibe:button>
                    <vibe:button type="submit" variant="primary" wire:loading.attr="disabled" wire:target="save">
                        Save Settings
                    </vibe:button>
                </div>
            </form>
        </vibe:card.content>
    </vibe:card>
</div>
BLADE;

    $crudCliCode = <<<'BASH'
# Single-page DataTable + Slide-over Sheet form from App\Models\Product
php artisan vibe:crud admin products --model=Product --type=crud-sheet

# Single-page DataTable + Modal form
php artisan vibe:crud admin categories --model=Category --type=crud-index

# Multi-page Resource (Index + Create + Edit)
php artisan vibe:crud admin orders --model=Order --type=crud-resource
BASH;
@endphp

<x-docs.ui.page
    :title="__('docs/pages.title')"
    :description="__('docs/pages.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/pages.title'), 'url' => route('docs.pages.index')],
    ]"
    currentRoute="docs.pages.index"
>
    <x-docs.ui.hero
        :badge="__('docs/pages.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:page"
        :group="__('docs/pages.subtitle')"
        :title="__('docs/pages.title')"
        :description="__('docs/pages.description')"
        currentRoute="docs.pages.index"
    >
        <div class="flex flex-wrap items-center gap-2 pt-1">
            <vibe:button href="#cli-page" variant="primary">
                {{ __('docs/pages.hero_actions.cli') }}
            </vibe:button>
            <vibe:button href="#manual-blade-page" variant="secondary">
                {{ __('docs/pages.hero_actions.manual') }}
            </vibe:button>
            <vibe:button href="#livewire-page" variant="secondary">
                {{ __('docs/pages.hero_actions.livewire') }}
            </vibe:button>
            <vibe:button href="#crud-generator" variant="secondary">
                {{ __('docs/pages.hero_actions.crud') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    {{-- Section 1: CLI Page Generator (NO divider on first section below Hero) --}}
    <x-docs.ui.section
        :id="__('docs/pages.cli_page.id')"
        :title="__('docs/pages.cli_page.title')"
        :description="__('docs/pages.cli_page.desc')"
    >
        <x-docs.ui.callout
            variant="info"
            :title="__('docs/pages.cli_page.callout_title')"
        >
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! \App\Support\DocsText::inline(__('docs/pages.cli_page.callout_desc')) !!}
            </p>
        </x-docs.ui.callout>

        <div class="space-y-6">
            <div class="space-y-2">
                <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">
                    {{ __('docs/pages.cli_page.cli_title') }}
                </h3>
                <vibe:highlight language="bash" title="Terminal" :code="$cliPageCode" />
            </div>

            <div class="space-y-2.5">
                <h3 id="page-cli-outputs" class="text-base font-semibold text-foreground">
                    {{ __('docs/pages.cli_page.outputs_title') }}
                </h3>
                <x-docs.ui.props-table
                    :headers="__('docs/pages.cli_page.outputs_headers')"
                    :items="__('docs/pages.cli_page.outputs_rows')"
                />
            </div>
        </div>
    </x-docs.ui.section>

    {{-- Section 2: Manual Blade Page --}}
    <x-docs.ui.section
        :id="__('docs/pages.manual_page.id')"
        :title="__('docs/pages.manual_page.title')"
        :description="__('docs/pages.manual_page.desc')"
        divider
    >
        <div class="space-y-5">
            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/pages.manual_page.view_caption')) !!}
                </p>
                <vibe:highlight language="blade" title="resources/views/admin/invoices/index.blade.php" :lineNumbers="true" :code="$manualViewCode" />
            </div>

            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/pages.manual_page.route_caption')) !!}
                </p>
                <vibe:highlight language="php" title="routes/admin.php" :lineNumbers="true" :code="$manualRouteCode" />
            </div>

            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/pages.manual_page.menu_caption')) !!}
                </p>
                <vibe:highlight language="blade" title="resources/views/components/admin/partials/sidebar-menu.blade.php" :lineNumbers="true" :code="$manualMenuCode" />
            </div>
        </div>
    </x-docs.ui.section>

    {{-- Section 3: Full-Page Livewire 3 Component --}}
    <x-docs.ui.section
        :id="__('docs/pages.livewire_page.id')"
        :title="__('docs/pages.livewire_page.title')"
        :description="__('docs/pages.livewire_page.desc')"
        divider
    >
        <div class="space-y-5">
            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/pages.livewire_page.php_caption')) !!}
                </p>
                <vibe:highlight language="php" title="app/Livewire/Admin/BillingSettings.php" :lineNumbers="true" :code="$livewirePhpCode" />
            </div>

            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/pages.livewire_page.blade_caption')) !!}
                </p>
                <vibe:highlight language="blade" title="resources/views/livewire/admin/billing-settings.blade.php" :lineNumbers="true" :code="$livewireRouteAndViewCode" />
            </div>
        </div>
    </x-docs.ui.section>

    {{-- Section 4: Schema-Driven CRUD Pages --}}
    <x-docs.ui.section
        :id="__('docs/pages.crud_generator.id')"
        :title="__('docs/pages.crud_generator.title')"
        :description="__('docs/pages.crud_generator.desc')"
        divider
    >
        <div class="space-y-5">
            <div class="space-y-2">
                <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">
                    {{ __('docs/pages.crud_generator.cli_title') }}
                </h3>
                <vibe:highlight language="bash" title="Terminal" :code="$crudCliCode" />
            </div>

            <x-docs.ui.callout
                variant="info"
                :title="__('docs/pages.crud_generator.callout_title')"
            >
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/pages.crud_generator.callout_desc')) !!}
                </p>
            </x-docs.ui.callout>
        </div>
    </x-docs.ui.section>

    {{-- Section 5: CLI Reference --}}
    <x-docs.ui.section
        :id="__('docs/pages.api_reference.id')"
        :title="__('docs/pages.api_reference.title')"
        :description="__('docs/pages.api_reference.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-vibe-page" class="text-base font-semibold text-foreground">
                    {!! \App\Support\DocsText::inline(__('docs/pages.api_reference.page_title')) !!}
                </h3>
                <x-docs.ui.props-table
                    :headers="__('docs/pages.api_reference.page_headers')"
                    :items="__('docs/pages.api_reference.page_rows')"
                />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-vibe-crud" class="text-base font-semibold text-foreground">
                    {!! \App\Support\DocsText::inline(__('docs/pages.api_reference.crud_title')) !!}
                </h3>
                <x-docs.ui.props-table
                    :headers="__('docs/pages.api_reference.crud_headers')"
                    :items="__('docs/pages.api_reference.crud_rows')"
                />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
