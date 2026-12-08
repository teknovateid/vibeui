<vibe:nav.label :title="__('docs/react.groups.get_started')" persist>
    <vibe:nav.item href="{{ route('docs.react.index') }}" :active="request()->routeIs('docs.react.index')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="2" />
                <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(30 12 12)" />
                <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(90 12 12)" />
                <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(150 12 12)" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.overview') }}
    </vibe:nav.item>

    <vibe:nav.item href="{{ route('docs.react.installation') }}" :active="request()->routeIs('docs.react.installation')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 7v7m-3-3 3 3 3-3" />
                <path d="M16 17H8" />
                <rect width="18" height="18" x="3" y="3" rx="4" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.installation') }}
    </vibe:nav.item>

    <vibe:nav.item href="{{ route('docs.react.directories') }}" :active="request()->routeIs('docs.react.directories')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.directories') }}
    </vibe:nav.item>

    <vibe:nav.item href="{{ route('docs.react.design_system') }}" :active="request()->routeIs('docs.react.design_system')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="13.5" cy="6.5" r="0.5" fill="currentColor" />
                <circle cx="17.5" cy="10.5" r="0.5" fill="currentColor" />
                <circle cx="8.5" cy="7.5" r="0.5" fill="currentColor" />
                <circle cx="6.5" cy="12.5" r="0.5" fill="currentColor" />
                <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.design_system') }}
    </vibe:nav.item>

    <vibe:nav.item href="{{ route('docs.react.typography') }}" :active="request()->routeIs('docs.react.typography')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 7V4h16v3M9 20h6M12 4v16" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.typography') }}
    </vibe:nav.item>

    <vibe:nav.item href="{{ route('docs.react.theming') }}" :active="request()->routeIs('docs.react.theming')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 3v18" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.theming') }}
    </vibe:nav.item>

    <vibe:nav.item href="{{ route('docs.react.layouts') }}" :active="request()->routeIs('docs.react.layouts')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" />
                <path d="M3 9h18M9 21V9" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.layouts') }}
    </vibe:nav.item>

    <vibe:nav.item href="{{ route('docs.react.shortcut') }}" :active="request()->routeIs('docs.react.shortcut')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <rect width="20" height="14" x="2" y="5" rx="2" />
                <path d="M6 9h.01M10 9h.01M14 9h.01M18 9h.01M8 17h8" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.shortcut') }}
    </vibe:nav.item>
</vibe:nav.label>

<vibe:nav.label :title="__('docs/react.groups.forms')" persist>
    <vibe:nav.item href="{{ route('docs.react.form') }}" :active="request()->routeIs('docs.react.form')">
        {{ __('docs/react.nav.form') }}
    </vibe:nav.item>

    <vibe:nav.group :title="__('docs/react.nav.input_group')" :active="request()->routeIs('docs.react.input.*')" persist>
        @foreach ([
            'docs.react.input.index' => 'input',
            'docs.react.input.otp' => 'input-otp',
            'docs.react.input.currency' => 'input-currency',
            'docs.react.input.number' => 'input-number',
            'docs.react.input.phone' => 'input-phone',
            'docs.react.input.quantity' => 'input-quantity',
            'docs.react.input.generate' => 'input-generate',
            'docs.react.input.multiple' => 'input-multiple',
            'docs.react.input.file' => 'input-file',
        ] as $routeName => $labelKey)
            <vibe:nav.item href="{{ route($routeName) }}" :active="request()->routeIs($routeName)">
                {{ __('docs/react.nav.' . $labelKey) }}
            </vibe:nav.item>
        @endforeach
    </vibe:nav.group>

    @foreach ([
        'docs.react.textarea.index' => 'textarea',
        'docs.react.select.index' => 'select',
        'docs.react.checkbox.index' => 'checkbox',
        'docs.react.radio.index' => 'radio',
        'docs.react.switch.index' => 'switch',
        'docs.react.range.index' => 'range',
        'docs.react.date-time.index' => 'date-time',
        'docs.react.editable.index' => 'editable',
        'docs.react.dynamic-form.index' => 'dynamic-form',
    ] as $routeName => $labelKey)
        <vibe:nav.item href="{{ route($routeName) }}" :active="request()->routeIs($routeName)">
            {{ __('docs/react.nav.' . $labelKey) }}
        </vibe:nav.item>
    @endforeach
</vibe:nav.label>

<vibe:nav.label :title="__('docs/react.groups.actions')" persist>
    @foreach ([
        'docs.react.button.index' => 'button',
        'docs.react.badge.index' => 'badge',
        'docs.react.avatar.index' => 'avatar',
        'docs.react.swipe.index' => 'swipe',
        'docs.react.clipboard.index' => 'clipboard',
        'docs.react.card.index' => 'card',
        'docs.react.separator.index' => 'separator',
        'docs.react.header.index' => 'header',
        'docs.react.nav.index' => 'nav',
        'docs.react.breadcrumb.index' => 'breadcrumb',
        'docs.react.grid.index' => 'grid',
        'docs.react.grid-list.index' => 'grid-list',
        'docs.react.skeleton.index' => 'skeleton',
        'docs.react.empty.index' => 'empty',
    ] as $routeName => $labelKey)
        <vibe:nav.item href="{{ route($routeName) }}" :active="request()->routeIs($routeName)">
            {{ __('docs/react.nav.' . $labelKey) }}
        </vibe:nav.item>
    @endforeach
</vibe:nav.label>

<vibe:nav.label :title="__('docs/react.groups.data_nav')" persist>
    @foreach ([
        'docs.react.dropdown.index' => 'dropdown',
        'docs.react.context.index' => 'context',
        'docs.react.modal.index' => 'modal',
        'docs.react.sheet.index' => 'sheet',
        'docs.react.tabs.index' => 'tabs',
        'docs.react.accordion.index' => 'accordion',
        'docs.react.stepper.index' => 'stepper',
        'docs.react.slider.index' => 'slider',
        'docs.react.image.index' => 'image',
        'docs.react.alert.index' => 'alert',
        'docs.react.toast.index' => 'toast',
        'docs.react.table.index' => 'table',
        'docs.react.stat.index' => 'stat',
        'docs.react.highlight.index' => 'highlight',
        'docs.react.todo.index' => 'todo',
        'docs.react.display.qrcode' => 'qrcode',
        'docs.react.show.index' => 'show',
        'docs.react.chart.index' => 'chart',
    ] as $routeName => $labelKey)
        <vibe:nav.item href="{{ route($routeName) }}" :active="request()->routeIs($routeName)">
            {{ __('docs/react.nav.' . $labelKey) }}
        </vibe:nav.item>
    @endforeach
</vibe:nav.label>
