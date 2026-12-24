@php
    $appCssCode = <<<'CSS'
@import "./vibe/app.css";
@import "tailwindcss";

@source '../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';
@source '../../storage/framework/views/*.php';
CSS;

    $appJsCode = <<<'JS'
import './bootstrap';
import './vibe/app';
JS;

    $installFlagsCode = <<<'BASH'
# Skip running npm install automatically (use if you prefer pnpm/bun/manual npm install)
php artisan vibe:install --skip-npm

# Also publish CSS & JS for every built-in layout (sidebar, sidebar-classic, topbar, auth-*)
php artisan vibe:install --all-layouts
BASH;

    $devCommandsCode = <<<'BASH'
php artisan optimize:clear
npm run dev
BASH;

    $panelCliCode = <<<'BASH'
# Generate an admin panel using the modern inset sidebar layout
php artisan vibe:layout admin --style=sidebar

# Add your first page inside the admin panel
php artisan vibe:page admin reports
BASH;

    $baseLayoutCode = <<<'HTML'
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vibeStyles
    @stack('seo')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('head')
</head>
<body class="bg-background text-foreground scrollbar font-normal font-sans antialiased">
    {{ $slot }}

    <vibe:alert position="center" />
    <vibe:toast position="top-right" />
    @livewireScripts
    @stack('body')
</body>
</html>
HTML;

    $saveBtn = __('docs/instalation.start_using.btn_save');
    $cancelBtn = __('docs/instalation.start_using.btn_cancel');
    $firstComponentCode = <<<BLADE
<vibe:card class="max-w-lg">
    <vibe:card.header>
        <vibe:card.title>Project Profile</vibe:card.title>
        <vibe:card.description>Quick check using Vibe UI Blade components.</vibe:card.description>
    </vibe:card.header>
    <vibe:card.content class="space-y-4">
        <vibe:input name="name" label="Project Name" placeholder="Acme Billing" />
    </vibe:card.content>
    <vibe:card.footer class="justify-end gap-2">
        <vibe:button type="button" variant="secondary">
            {$cancelBtn}
        </vibe:button>
        <vibe:button type="submit" variant="primary">
            {$saveBtn}
        </vibe:button>
    </vibe:card.footer>
</vibe:card>
BLADE;
@endphp

<x-docs.ui.page
    :title="__('docs/instalation.title')"
    :description="__('docs/instalation.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/instalation.title'), 'url' => route('docs.instalation.index')],
    ]"
    currentRoute="docs.instalation.index"
>
    <x-docs.ui.hero
        :badge="__('docs/instalation.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:install"
        :group="__('docs/instalation.subtitle')"
        :title="__('docs/instalation.title')"
        :description="__('docs/instalation.description')"
        currentRoute="docs.instalation.index"
    >
        <div class="flex flex-wrap items-center gap-2 pt-1">
            <vibe:button href="#install-package" variant="primary">
                {{ __('docs/instalation.hero_actions.quick_start') }}
            </vibe:button>
            <vibe:button href="{{ route('docs.layouts.index') }}" variant="secondary" wire:navigate>
                {{ __('docs/instalation.hero_actions.layout_guide') }}
            </vibe:button>
            <vibe:button href="{{ route('docs.pages.index') }}" variant="secondary" wire:navigate>
                {{ __('docs/instalation.hero_actions.page_guide') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    {{-- 1. Prerequisites (NO divider on first section below Hero) --}}
    <x-docs.ui.section
        id="prerequisites"
        :title="__('docs/instalation.prerequisites.title')"
        :description="__('docs/instalation.prerequisites.desc')"
    >
        <x-docs.ui.callout
            variant="info"
            :title="__('docs/instalation.prerequisites.callout_title')"
        >
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! \App\Support\DocsText::inline(__('docs/instalation.prerequisites.callout_desc')) !!}
            </p>
        </x-docs.ui.callout>

        <x-docs.ui.props-table
            :headers="__('docs/instalation.prerequisites.headers')"
            :items="__('docs/instalation.prerequisites.rows')"
        />
    </x-docs.ui.section>

    {{-- 2. Install Package --}}
    <x-docs.ui.section
        id="install-package"
        :title="__('docs/instalation.install_package.title')"
        :description="__('docs/instalation.install_package.desc')"
        divider
    >
        <vibe:highlight language="bash" title="Terminal" code="composer require teknovate/vibeui" />
    </x-docs.ui.section>

    {{-- 3. Automated Setup (`vibe:install`) --}}
    <x-docs.ui.section
        id="publish-assets"
        :title="__('docs/instalation.publish_assets.title')"
        :description="__('docs/instalation.publish_assets.desc')"
        divider
    >
        <div class="space-y-6">
            <div class="space-y-2">
                <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">
                    {{ __('docs/instalation.publish_assets.cli_title') }}
                </h3>
                <vibe:highlight language="bash" title="Terminal" code="php artisan vibe:install" />
            </div>

            <div class="space-y-2">
                <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">
                    {{ __('docs/instalation.publish_assets.flags_title') }}
                </h3>
                <vibe:highlight language="bash" title="Terminal" :code="$installFlagsCode" />
            </div>

            <div class="space-y-2.5">
                <h3 id="install-automated" class="text-base font-semibold text-foreground">
                    {{ __('docs/instalation.publish_assets.auto_title') }}
                </h3>
                <x-docs.ui.props-table
                    :headers="__('docs/instalation.publish_assets.auto_headers')"
                    :items="__('docs/instalation.publish_assets.auto_rows')"
                />
            </div>

            <div class="space-y-2.5">
                <h3 id="install-options" class="text-base font-semibold text-foreground">
                    {{ __('docs/instalation.publish_assets.options_title') }}
                </h3>
                <x-docs.ui.props-table
                    :headers="__('docs/instalation.publish_assets.options_headers')"
                    :items="__('docs/instalation.publish_assets.options_rows')"
                />
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 4. Verify CSS & JS Entrypoints --}}
    <x-docs.ui.section
        id="verify-assets"
        :title="__('docs/instalation.verify_assets.title')"
        :description="__('docs/instalation.verify_assets.desc')"
        divider
    >
        <div class="space-y-5">
            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/instalation.verify_assets.css_caption')) !!}
                </p>
                <vibe:highlight language="css" title="resources/css/app.css" :lineNumbers="true" :code="$appCssCode" />
            </div>

            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/instalation.verify_assets.js_caption')) !!}
                </p>
                <vibe:highlight language="javascript" title="resources/js/app.js" :lineNumbers="true" :code="$appJsCode" />
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 5. Start Dev Server & Clear Caches --}}
    <x-docs.ui.section
        id="run-dev"
        :title="__('docs/instalation.run_dev.title')"
        :description="__('docs/instalation.run_dev.desc')"
        divider
    >
        <vibe:highlight language="bash" title="Terminal" :code="$devCommandsCode" />
    </x-docs.ui.section>

    {{-- 6. Choose Layout Setup --}}
    <x-docs.ui.section
        id="setup-layout"
        :title="__('docs/instalation.setup_layout.title')"
        :description="__('docs/instalation.setup_layout.desc')"
        divider
    >
        <div class="space-y-6">
            <div class="space-y-3">
                <h3 id="setup-option-a" class="text-base font-semibold text-foreground">
                    {{ __('docs/instalation.setup_layout.option_a_title') }}
                </h3>
                <p class="text-sm text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/instalation.setup_layout.option_a_desc')) !!}
                </p>
                <vibe:highlight language="bash" title="Terminal" :code="$panelCliCode" />
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <vibe:button href="{{ route('docs.layouts.index') }}" variant="secondary" wire:navigate>
                        {{ __('docs/instalation.setup_layout.option_a_cta_layouts') }}
                    </vibe:button>
                    <vibe:button href="{{ route('docs.pages.index') }}" variant="secondary" wire:navigate>
                        {{ __('docs/instalation.setup_layout.option_a_cta_pages') }}
                    </vibe:button>
                </div>
            </div>

            <div class="space-y-3 pt-5 border-t border-border/60">
                <h3 id="setup-option-b" class="text-base font-semibold text-foreground">
                    {{ __('docs/instalation.setup_layout.option_b_title') }}
                </h3>
                <p class="text-sm text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/instalation.setup_layout.option_b_desc')) !!}
                </p>
                <vibe:highlight language="blade" title="resources/views/components/layouts/base.blade.php" :lineNumbers="true" :code="$baseLayoutCode" />
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 7. Start Using Components --}}
    <x-docs.ui.section
        id="start-using-components"
        :title="__('docs/instalation.start_using.title')"
        :description="__('docs/instalation.start_using.desc')"
        divider
    >
        <vibe:highlight language="blade" title="resources/views/example.blade.php" :lineNumbers="true" :code="$firstComponentCode" />
    </x-docs.ui.section>

    {{-- 8. Troubleshooting --}}
    <x-docs.ui.section
        id="troubleshooting"
        :title="__('docs/instalation.troubleshooting.title')"
        :description="__('docs/instalation.troubleshooting.desc')"
        divider
    >
        <x-docs.ui.props-table
            :headers="__('docs/instalation.troubleshooting.headers')"
            :items="__('docs/instalation.troubleshooting.rows')"
        />
    </x-docs.ui.section>
</x-docs.ui.page>
