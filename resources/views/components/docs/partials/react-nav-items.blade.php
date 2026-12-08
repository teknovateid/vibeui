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
    @foreach ([
        'docs.react.form' => 'form',
        'docs.react.input.index' => 'input',
        'docs.react.textarea.index' => 'textarea',
        'docs.react.select.index' => 'select',
        'docs.react.checkbox.index' => 'checkbox',
        'docs.react.radio.index' => 'radio',
        'docs.react.switch.index' => 'switch',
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
        'docs.react.card.index' => 'card',
        'docs.react.clipboard.index' => 'clipboard',
    ] as $routeName => $labelKey)
        <vibe:nav.item href="{{ route($routeName) }}" :active="request()->routeIs($routeName)">
            {{ __('docs/react.nav.' . $labelKey) }}
        </vibe:nav.item>
    @endforeach
</vibe:nav.label>

<vibe:nav.label :title="__('docs/react.groups.data_nav')" persist>
    @foreach ([
        'docs.react.table.index' => 'table',
        'docs.react.modal.index' => 'modal',
        'docs.react.sheet.index' => 'sheet',
        'docs.react.tabs.index' => 'tabs',
        'docs.react.alert.index' => 'alert',
        'docs.react.toast.index' => 'toast',
        'docs.react.chart.index' => 'chart',
    ] as $routeName => $labelKey)
        <vibe:nav.item href="{{ route($routeName) }}" :active="request()->routeIs($routeName)">
            {{ __('docs/react.nav.' . $labelKey) }}
        </vibe:nav.item>
    @endforeach
</vibe:nav.label>
