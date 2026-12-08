@php
    $titleCase = static fn (string $label): string => \Illuminate\Support\Str::title(mb_strtolower($label));
    $isReactDocs = request()->routeIs('docs.react.*');

    $getStartedItems = $isReactDocs
        ? [
            ['route' => 'docs.react.index', 'match' => 'docs.react.index', 'label' => __('docs/react.nav.overview')],
            ['route' => 'docs.react.installation', 'match' => 'docs.react.installation', 'label' => __('docs/react.nav.installation')],
            ['route' => 'docs.react.theming', 'match' => 'docs.react.theming', 'label' => __('docs/react.nav.theming')],
            ['route' => 'docs.react.layouts', 'match' => 'docs.react.layouts', 'label' => __('docs/react.nav.layouts')],
            ['route' => 'docs.react.shortcut', 'match' => 'docs.react.shortcut', 'label' => __('docs/react.nav.shortcut')],
        ]
        : [
        ['route' => 'docs.index', 'match' => 'docs.index', 'label' => __('docs/sidebar.nav.docs')],
        ['route' => 'docs.instalation.index', 'match' => 'docs.instalation.*', 'label' => __('docs/sidebar.nav.instalation')],
        ['route' => 'docs.directories.index', 'match' => 'docs.directories.*', 'label' => __('docs/sidebar.nav.directories')],
        ['route' => 'docs.layouts.index', 'match' => 'docs.layouts.*', 'label' => __('docs/sidebar.nav.layouts')],
        ['route' => 'docs.design-system.index', 'match' => 'docs.design-system.*', 'label' => __('docs/sidebar.nav.design_system')],
        ['route' => 'docs.typography.index', 'match' => 'docs.typography.*', 'label' => __('docs/sidebar.nav.typography')],
        ['route' => 'docs.appearance.index', 'match' => 'docs.appearance.*', 'label' => __('docs/sidebar.nav.appearance')],
        ['route' => 'docs.mcp.index', 'match' => 'docs.mcp.*', 'label' => __('docs/sidebar.nav.mcp')],
        ['route' => 'docs.shortcut.index', 'match' => 'docs.shortcut.*', 'label' => __('docs/sidebar.nav.shortcut')],
    ];

    $authItems = [
        ['route' => 'docs.auth.index', 'match' => 'docs.auth.index', 'label' => __('docs/sidebar.nav.auth.overview')],
        ['route' => 'docs.auth.installation', 'match' => 'docs.auth.installation', 'label' => __('docs/sidebar.nav.auth.installation')],
        ['route' => 'docs.auth.confirm', 'match' => 'docs.auth.confirm', 'label' => __('docs/sidebar.nav.auth.confirm')],
        ['route' => 'docs.auth.idle', 'match' => 'docs.auth.idle', 'label' => __('docs/sidebar.nav.auth.idle')],
        ['route' => 'docs.auth.two-factor', 'match' => 'docs.auth.two-factor', 'label' => __('docs/sidebar.nav.auth.two_factor')],
        ['route' => 'docs.auth.passkey', 'match' => 'docs.auth.passkey', 'label' => __('docs/sidebar.nav.auth.passkey')],
        ['route' => 'docs.auth.qr-login', 'match' => 'docs.auth.qr-login', 'label' => __('docs/sidebar.nav.auth.qr_login')],
    ];

    $componentColumns = $isReactDocs
        ? [
            __('docs/react.groups.forms') => [
                ['route' => 'docs.react.form', 'match' => 'docs.react.form', 'label' => __('docs/react.nav.form')],
                ['route' => 'docs.react.input.index', 'match' => 'docs.react.input.index', 'label' => __('docs/react.nav.input')],
                ['route' => 'docs.react.textarea.index', 'match' => 'docs.react.textarea.index', 'label' => __('docs/react.nav.textarea')],
                ['route' => 'docs.react.select.index', 'match' => 'docs.react.select.index', 'label' => __('docs/react.nav.select')],
                ['route' => 'docs.react.checkbox.index', 'match' => 'docs.react.checkbox.index', 'label' => __('docs/react.nav.checkbox')],
                ['route' => 'docs.react.radio.index', 'match' => 'docs.react.radio.index', 'label' => __('docs/react.nav.radio')],
                ['route' => 'docs.react.switch.index', 'match' => 'docs.react.switch.index', 'label' => __('docs/react.nav.switch')],
            ],
            __('docs/react.groups.actions') => [
                ['route' => 'docs.react.button.index', 'match' => 'docs.react.button.index', 'label' => __('docs/react.nav.button')],
                ['route' => 'docs.react.badge.index', 'match' => 'docs.react.badge.index', 'label' => __('docs/react.nav.badge')],
                ['route' => 'docs.react.card.index', 'match' => 'docs.react.card.index', 'label' => __('docs/react.nav.card')],
                ['route' => 'docs.react.clipboard.index', 'match' => 'docs.react.clipboard.index', 'label' => __('docs/react.nav.clipboard')],
            ],
            __('docs/react.groups.data_nav') => [
                ['route' => 'docs.react.table.index', 'match' => 'docs.react.table.index', 'label' => __('docs/react.nav.table')],
                ['route' => 'docs.react.modal.index', 'match' => 'docs.react.modal.index', 'label' => __('docs/react.nav.modal')],
                ['route' => 'docs.react.sheet.index', 'match' => 'docs.react.sheet.index', 'label' => __('docs/react.nav.sheet')],
                ['route' => 'docs.react.tabs.index', 'match' => 'docs.react.tabs.index', 'label' => __('docs/react.nav.tabs')],
                ['route' => 'docs.react.alert.index', 'match' => 'docs.react.alert.index', 'label' => __('docs/react.nav.alert')],
                ['route' => 'docs.react.toast.index', 'match' => 'docs.react.toast.index', 'label' => __('docs/react.nav.toast')],
                ['route' => 'docs.react.chart.index', 'match' => 'docs.react.chart.index', 'label' => __('docs/react.nav.chart')],
            ],
        ]
        : [
        __('docs/sidebar.topbar_sections.forms') => [
            ['route' => 'docs.form.index', 'match' => 'docs.form.*', 'label' => __('docs/sidebar.nav.form')],
            ['route' => 'docs.input.index', 'match' => 'docs.input.index', 'label' => __('docs/sidebar.nav.input_group.standard')],
            ['route' => 'docs.input.otp', 'match' => 'docs.input.otp', 'label' => __('docs/sidebar.nav.input_group.otp')],
            ['route' => 'docs.input.currency', 'match' => 'docs.input.currency', 'label' => __('docs/sidebar.nav.input_group.currency')],
            ['route' => 'docs.input.number', 'match' => 'docs.input.number', 'label' => __('docs/sidebar.nav.input_group.number')],
            ['route' => 'docs.input.phone', 'match' => 'docs.input.phone', 'label' => __('docs/sidebar.nav.input_group.phone')],
            ['route' => 'docs.input.quantity', 'match' => 'docs.input.quantity', 'label' => __('docs/sidebar.nav.input_group.quantity')],
            ['route' => 'docs.input.generate', 'match' => 'docs.input.generate', 'label' => __('docs/sidebar.nav.input_group.generate')],
            ['route' => 'docs.input.multiple', 'match' => 'docs.input.multiple', 'label' => __('docs/sidebar.nav.input_group.multiple')],
            ['route' => 'docs.input.file', 'match' => 'docs.input.file', 'label' => __('docs/sidebar.nav.input_group.file')],
            ['route' => 'docs.textarea.index', 'match' => 'docs.textarea.*', 'label' => __('docs/sidebar.nav.textarea')],
            ['route' => 'docs.editor.index', 'match' => 'docs.editor.*', 'label' => __('docs/sidebar.nav.editor')],
            ['route' => 'docs.select.index', 'match' => 'docs.select.*', 'label' => __('docs/sidebar.nav.select')],
            ['route' => 'docs.checkbox.index', 'match' => 'docs.checkbox.*', 'label' => __('docs/sidebar.nav.checkbox')],
            ['route' => 'docs.radio.index', 'match' => 'docs.radio.*', 'label' => __('docs/sidebar.nav.radio')],
            ['route' => 'docs.switch.index', 'match' => 'docs.switch.*', 'label' => __('docs/sidebar.nav.switch')],
            ['route' => 'docs.range.index', 'match' => 'docs.range.*', 'label' => __('docs/sidebar.nav.range')],
            ['route' => 'docs.date-time.index', 'match' => 'docs.date-time.*', 'label' => __('docs/sidebar.nav.date-time')],
            ['route' => 'docs.dynamic-form.index', 'match' => 'docs.dynamic-form.*', 'label' => __('docs/sidebar.nav.dynamic-form')],
            ['route' => 'docs.filepond.index', 'match' => 'docs.filepond.*', 'label' => __('docs/sidebar.nav.filepond')],
            ['route' => 'docs.editable.index', 'match' => 'docs.editable.*', 'label' => __('docs/sidebar.nav.editable')],
        ],
        __('docs/sidebar.topbar_sections.actions') => [
            ['route' => 'docs.button.index', 'match' => 'docs.button.*', 'label' => __('docs/sidebar.nav.button')],
            ['route' => 'docs.swipe.index', 'match' => 'docs.swipe.*', 'label' => __('docs/sidebar.nav.swipe')],
            ['route' => 'docs.show.index', 'match' => 'docs.show.*', 'label' => __('docs/sidebar.nav.show')],
            ['route' => 'docs.dropdown.index', 'match' => 'docs.dropdown.*', 'label' => __('docs/sidebar.nav.dropdown')],
            ['route' => 'docs.context.index', 'match' => 'docs.context.*', 'label' => __('docs/sidebar.nav.context')],
            ['route' => 'docs.clipboard.index', 'match' => 'docs.clipboard.*', 'label' => __('docs/sidebar.nav.clipboard')],
            ['route' => 'docs.badge.index', 'match' => 'docs.badge.*', 'label' => __('docs/sidebar.nav.badge')],
            ['route' => 'docs.avatar.index', 'match' => 'docs.avatar.*', 'label' => __('docs/sidebar.nav.avatar')],
            ['route' => 'docs.image.index', 'match' => 'docs.image.*', 'label' => __('docs/sidebar.nav.image')],
            ['route' => 'docs.slider.index', 'match' => 'docs.slider.*', 'label' => __('docs/sidebar.nav.slider')],
            ['route' => 'docs.card.index', 'match' => 'docs.card.*', 'label' => __('docs/sidebar.nav.card')],
            ['route' => 'docs.grid-list.index', 'match' => 'docs.grid-list.*', 'label' => __('docs/sidebar.nav.grid-list')],
            ['route' => 'docs.alert.index', 'match' => 'docs.alert.*', 'label' => __('docs/sidebar.nav.alert')],
            ['route' => 'docs.toast.index', 'match' => 'docs.toast.*', 'label' => __('docs/sidebar.nav.toast')],
            ['route' => 'docs.modal.index', 'match' => 'docs.modal.*', 'label' => __('docs/sidebar.nav.modal')],
            ['route' => 'docs.sheet.index', 'match' => 'docs.sheet.*', 'label' => __('docs/sidebar.nav.sheet')],
        ],
        __('docs/sidebar.topbar_sections.data') => [
            ['route' => 'docs.header.index', 'match' => 'docs.header.*', 'label' => __('docs/sidebar.nav.header')],
            ['route' => 'docs.nav.index', 'match' => 'docs.nav.*', 'label' => __('docs/sidebar.nav.nav')],
            ['route' => 'docs.breadcrumb.index', 'match' => 'docs.breadcrumb.*', 'label' => __('docs/sidebar.nav.breadcrumb')],
            ['route' => 'docs.tabs.index', 'match' => 'docs.tabs.*', 'label' => __('docs/sidebar.nav.tabs')],
            ['route' => 'docs.accordion.index', 'match' => 'docs.accordion.*', 'label' => __('docs/sidebar.nav.accordion')],
            ['route' => 'docs.stepper.index', 'match' => 'docs.stepper.*', 'label' => __('docs/sidebar.nav.stepper')],
            ['route' => 'docs.table.index', 'match' => 'docs.table.*', 'label' => __('docs/sidebar.nav.table')],
            ['route' => 'docs.grid.index', 'match' => 'docs.grid.*', 'label' => __('docs/sidebar.nav.grid')],
            ['route' => 'docs.datatable.index', 'match' => 'docs.datatable.*', 'label' => __('docs/sidebar.nav.datatable')],
            ['route' => 'docs.todo.index', 'match' => 'docs.todo.*', 'label' => __('docs/sidebar.nav.todo')],
            ['route' => 'docs.highlight.index', 'match' => ['docs.highlight.*', 'docs.highlightjs.*'], 'label' => __('docs/sidebar.nav.highlight') ?: __('docs/sidebar.nav.highlightjs')],
            ['route' => 'docs.display.qrcode', 'match' => 'docs.display.*', 'label' => __('docs/sidebar.nav.display.qrcode')],
            ['route' => 'docs.chart.index', 'match' => 'docs.chart.*', 'label' => __('docs/sidebar.nav.chart')],
        ],
    ];

    $isGetStartedActive = $isReactDocs
        ? request()->routeIs('docs.react.index', 'docs.react.installation', 'docs.react.theming', 'docs.react.layouts', 'docs.react.shortcut')
        : request()->routeIs('docs.index', 'docs.instalation.*', 'docs.directories.*', 'docs.layouts.*', 'docs.design-system.*', 'docs.typography.*', 'docs.appearance.*', 'docs.mcp.*', 'docs.shortcut.*');
    $isAuthActive = ! $isReactDocs && request()->routeIs('docs.auth.*');
    $isPagesActive = ! $isReactDocs && request()->routeIs('docs.dashboard.*', 'docs.settings.*');
    $isComponentsActive = $isReactDocs
        ? ! $isGetStartedActive
        : (! $isGetStartedActive && ! $isAuthActive && ! $isPagesActive && request()->routeIs('docs.*'));
@endphp

<li>
    <a href="{{ route($isReactDocs ? 'docs.react.index' : 'docs.index') }}" wire:navigate class="topbar-link" @if (request()->routeIs($isReactDocs ? 'docs.react.index' : 'docs.index')) aria-current="page" @endif>
        {{ __('docs/sidebar.nav.docs') }}
    </a>
</li>

<li>
    <a href="{{ route($isReactDocs ? 'docs.index' : 'docs.react.index') }}" class="topbar-link">
        {{ $isReactDocs ? __('docs/sidebar.stack.livewire') : __('docs/sidebar.stack.react') }}
    </a>
</li>

<li class="topbar-dropdown {{ $isGetStartedActive && ! request()->routeIs('docs.index') ? 'is-active' : '' }}">
    <button
        type="button"
        class="topbar-subtrigger topbar-submenu-trigger"
        popovertarget="topbar-sub-get-started"
        aria-expanded="false"
        aria-controls="topbar-sub-get-started"
    >
        <span>{{ $titleCase(__('docs/sidebar.groups.get_started')) }}</span>
        <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m6 9 6 6 6-6" />
        </svg>
    </button>
    <ul id="topbar-sub-get-started" class="topbar-submenu">
        @foreach ($getStartedItems as $item)
            <li>
                <a href="{{ route($item['route']) }}" wire:navigate class="topbar-link" @if (request()->routeIs($item['match'])) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</li>

@if (! $isReactDocs)
<li class="topbar-dropdown {{ $isAuthActive ? 'is-active' : '' }}">
    <button
        type="button"
        class="topbar-subtrigger topbar-submenu-trigger"
        popovertarget="topbar-sub-auth"
        aria-expanded="false"
        aria-controls="topbar-sub-auth"
    >
        <span>{{ __('docs/sidebar.nav.auth.group') }}</span>
        <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m6 9 6 6 6-6" />
        </svg>
    </button>
    <ul id="topbar-sub-auth" class="topbar-submenu">
        @foreach ($authItems as $item)
            <li>
                <a href="{{ route($item['route']) }}" wire:navigate class="topbar-link" @if (request()->routeIs($item['match'])) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</li>
@endif

<li class="topbar-dropdown {{ $isComponentsActive ? 'is-active' : '' }}">
    <button
        type="button"
        class="topbar-subtrigger topbar-submenu-trigger"
        popovertarget="topbar-sub-components"
        aria-expanded="false"
        aria-controls="topbar-sub-components"
    >
        <span>{{ $titleCase(__('docs/sidebar.groups.components')) }}</span>
        <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m6 9 6 6 6-6" />
        </svg>
    </button>
    <div id="topbar-sub-components" class="topbar-submenu topbar-megamenu">
        <div class="topbar-submenu-scroll scrollbar">
            <div class="topbar-megamenu-grid">
                @foreach ($componentColumns as $heading => $items)
                    <div class="topbar-submenu-section">
                        <div class="topbar-submenu-heading">{{ $heading }}</div>
                        @foreach ($items as $item)
                            <a href="{{ route($item['route']) }}" wire:navigate class="topbar-link" @if (request()->routeIs(...(array) $item['match'])) aria-current="page" @endif>
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</li>

@if (! $isReactDocs)
<li class="topbar-dropdown {{ $isPagesActive ? 'is-active' : '' }}">
    <button
        type="button"
        class="topbar-subtrigger topbar-submenu-trigger"
        popovertarget="topbar-sub-pages"
        aria-expanded="false"
        aria-controls="topbar-sub-pages"
    >
        <span>{{ $titleCase(__('docs/sidebar.groups.pages')) }}</span>
        <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m6 9 6 6 6-6" />
        </svg>
    </button>
    <ul id="topbar-sub-pages" class="topbar-submenu">
        <li>
            <a href="{{ route('docs.dashboard.show', 'index') }}" wire:navigate class="topbar-link" @if (request()->routeIs('docs.dashboard.*')) aria-current="page" @endif>
                {{ __('docs/sidebar.groups.dashboard') }}
            </a>
        </li>
        <li>
            <a href="{{ route('docs.settings.index') }}" wire:navigate class="topbar-link" @if (request()->routeIs('docs.settings.*')) aria-current="page" @endif>
                {{ __('docs/page/settings/index.breadcrumb.settings') }}
            </a>
        </li>
    </ul>
</li>
@endif
