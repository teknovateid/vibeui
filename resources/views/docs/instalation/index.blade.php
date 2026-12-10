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
    />

    {{-- Step 1: Install Package --}}
    <x-docs.ui.section
        id="install-package"
        :title="'1. ' . __('docs/instalation.steps.step_1.title')"
        :description="__('docs/instalation.steps.step_1.desc')"
        divider
    >
        <vibe:highlight language="bash" title="Terminal" code="composer require teknovate/vibeui" />
    </x-docs.ui.section>

    {{-- Step 2: Publish Assets & Config --}}
    <x-docs.ui.section
        id="publish-assets"
        :title="'2. ' . __('docs/instalation.steps.step_2.title')"
        :description="__('docs/instalation.steps.step_2.desc')"
        divider
    >
        <vibe:highlight language="bash" title="Terminal" code="php artisan vibe:install" />
    </x-docs.ui.section>

    {{-- Step 3: Configure Tailwind CSS --}}
    <x-docs.ui.section
        id="configure-css"
        :title="'3. ' . __('docs/instalation.steps.step_3.title')"
        :description="__('docs/instalation.steps.step_3.desc')"
        divider
    >
        @php
            $tailwindCssCode = <<<'CSS'
@import "./vibe/app.css";
@import "tailwindcss";

@source '../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';
@source '../../storage/framework/views/*.php';
CSS;
        @endphp
        <vibe:highlight language="css" title="resources/css/app.css" :lineNumbers="true" :code="$tailwindCssCode" />
    </x-docs.ui.section>

    {{-- Step 4: Setup Base Layout --}}
    <x-docs.ui.section
        id="setup-layout"
        :title="'4. ' . __('docs/instalation.steps.step_4.title')"
        :description="__('docs/instalation.steps.step_4.desc')"
        divider
    >
        @php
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

    <vibe:alert position="top-right" />
    <vibe:toast position="top-right" />
    @livewireScripts
    @stack('body')
</body>

</html>
HTML;
        @endphp
        <vibe:highlight language="blade" title="resources/views/components/layouts/base.blade.php" :lineNumbers="true" :code="$baseLayoutCode" />
    </x-docs.ui.section>

    {{-- Step 5: Ready to Use Components --}}
    <x-docs.ui.section
        id="start-using-components"
        :title="'5. ' . __('docs/instalation.steps.step_5.title')"
        :description="__('docs/instalation.steps.step_5.desc')"
        divider
    >
        @php
            $saveBtn = __('docs/instalation.steps.step_5.btn_save');
            $cancelBtn = __('docs/instalation.steps.step_5.btn_cancel');
            $componentsExampleCode = <<<HTML
<div class="p-6 space-y-4">
    <!-- Primary Button -->
    <vibe:button variant="primary">
        {$saveBtn}
    </vibe:button>

    <!-- Secondary Button -->
    <vibe:button variant="secondary">
        {$cancelBtn}
    </vibe:button>

    <!-- Syntax Highlighter -->
    <vibe:highlight language="php" title="Controller.php">
        public function index()
        {
            return view('dashboard');
        }
    </vibe:highlight>
</div>
HTML;
        @endphp
        <vibe:highlight language="blade" title="resources/views/example.blade.php" :lineNumbers="true" :code="$componentsExampleCode" />
    </x-docs.ui.section>
</x-docs.ui.page>
