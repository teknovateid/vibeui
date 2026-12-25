<vibe:nav.label :title="__('docs/react.groups.get_started')" persist>
    <vibe:nav.item wire:navigate.hover href="{{ route('docs.react.index') }}" :active="request()->routeIs('docs.react.index')">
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

    <vibe:nav.item wire:navigate.hover href="{{ route('docs.react.installation') }}" :active="request()->routeIs('docs.react.installation')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 7v7m-3-3 3 3 3-3" />
                <path d="M16 17H8" />
                <rect width="18" height="18" x="3" y="3" rx="4" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.installation') }}
    </vibe:nav.item>

    <vibe:nav.item wire:navigate.hover href="{{ route('docs.react.directories') }}" :active="request()->routeIs('docs.react.directories')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.directories') }}
    </vibe:nav.item>

    <vibe:nav.item wire:navigate.hover href="{{ route('docs.react.design_system') }}" :active="request()->routeIs('docs.react.design_system')">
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

    <vibe:nav.item wire:navigate.hover href="{{ route('docs.react.typography') }}" :active="request()->routeIs('docs.react.typography')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 7V4h16v3M9 20h6M12 4v16" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.typography') }}
    </vibe:nav.item>

    <vibe:nav.item wire:navigate.hover href="{{ route('docs.react.theming') }}" :active="request()->routeIs('docs.react.theming')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 3v18" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.theming') }}
    </vibe:nav.item>

    <vibe:nav.item wire:navigate.hover href="{{ route('docs.react.layouts') }}" :active="request()->routeIs('docs.react.layouts')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" />
                <path d="M3 9h18M9 21V9" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.layouts') }}
    </vibe:nav.item>

    <vibe:nav.item wire:navigate.hover href="{{ route('docs.react.pages') }}" :active="request()->routeIs('docs.react.pages')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                <path d="M14 2v6h6M8 13h8M8 17h5" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.pages') }}
    </vibe:nav.item>

    <vibe:nav.item wire:navigate.hover href="{{ route('docs.react.ai') }}" :active="request()->routeIs('docs.react.ai')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 8V4H8" />
                <rect width="16" height="12" x="4" y="8" rx="2" />
                <path d="M2 14h2M20 14h2M15 13v2M9 13v2" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.ai') }}
    </vibe:nav.item>

    <vibe:nav.item wire:navigate.hover href="{{ route('docs.react.shortcut') }}" :active="request()->routeIs('docs.react.shortcut')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <rect width="20" height="14" x="2" y="5" rx="2" />
                <path d="M6 9h.01M10 9h.01M14 9h.01M18 9h.01M8 17h8" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.shortcut') }}
    </vibe:nav.item>

    <vibe:nav.item wire:navigate.hover href="{{ route('docs.react.sound') }}" :active="request()->routeIs('docs.react.sound')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" />
                <path d="M15.54 8.46a5 5 0 0 1 0 7.07" />
                <path d="M19.07 4.93a10 10 0 0 1 0 14.14" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.sound') }}
    </vibe:nav.item>

    <vibe:nav.item wire:navigate.hover href="{{ route('docs.react.motion') }}" :active="request()->routeIs('docs.react.motion')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3v3m0 12v3M3 12h3m12 0h3M5.64 5.64l2.12 2.12m8.48 8.48l2.12 2.12M5.64 18.36l2.12-2.12m8.48-8.48l2.12-2.12" />
                <circle cx="12" cy="12" r="3" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.motion') }}
    </vibe:nav.item>
</vibe:nav.label>

@php
    $reactComponentGroups = [
        'display' => [
            'title' => __('docs/react.component_groups.display'),
            'icon' => '<path d="M5 17H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-1" /><polygon points="12 15 17 21 7 21 12 15" />',
            'routes' => [
                'docs.react.badge.index' => 'badge',
                'docs.react.avatar.index' => 'avatar',
                'docs.react.image.index' => 'image',
                'docs.react.slider.index' => 'slider',
                'docs.react.skeleton.index' => 'skeleton',
                'docs.react.empty.index' => 'empty',
                'docs.react.list.index' => 'list',
                'docs.react.table.index' => 'table',
                'docs.react.datatable.index' => 'datatable',
                'docs.react.pagination.index' => 'pagination',
                'docs.react.stat.index' => 'stat',
                'docs.react.toc.index' => 'toc',
                'docs.react.show.index' => 'show',
                'docs.react.todo.index' => 'todo',
                'docs.react.calendar.index' => 'calendar',
                'docs.react.chat.index' => 'chat',
                'docs.react.clipboard.index' => 'clipboard',
                'docs.react.display.qrcode' => 'qrcode',
            ],
        ],
        'input' => [
            'title' => __('docs/react.component_groups.input'),
            'icon' => '<rect x="2" y="6" width="20" height="12" rx="4" /><path d="M6 10v4" />',
            'routes' => [
                'docs.react.form' => 'form',
                'docs.react.input.index' => 'input',
                'docs.react.input.otp' => 'input-otp',
                'docs.react.input.currency' => 'input-currency',
                'docs.react.input.number' => 'input-number',
                'docs.react.input.phone' => 'input-phone',
                'docs.react.input.quantity' => 'input-quantity',
                'docs.react.input.generate' => 'input-generate',
                'docs.react.input.multiple' => 'input-multiple',
                'docs.react.input.file' => 'input-file',
                'docs.react.textarea.index' => 'textarea',
                'docs.react.select.index' => 'select',
                'docs.react.checkbox.index' => 'checkbox',
                'docs.react.radio.index' => 'radio',
                'docs.react.switch.index' => 'switch',
                'docs.react.range.index' => 'range',
                'docs.react.date-time.index' => 'date-time',
                'docs.react.dynamic-form.index' => 'dynamic-form',
                'docs.react.editable.index' => 'editable',
                'docs.react.button.index' => 'button',
                'docs.react.swipe.index' => 'swipe',
            ],
        ],
        'layout' => [
            'title' => __('docs/react.component_groups.layout'),
            'icon' => '<path d="M13 7H6a3 3 0 0 0-3 3v7a3 3 0 0 0 3 3h7a3 3 0 0 0 3-3v-1" /><rect x="11" y="11" width="10" height="10" rx="2.5" />',
            'routes' => [
                'docs.react.card.index' => 'card',
                'docs.react.separator.index' => 'separator',
                'docs.react.grid.index' => 'grid',
                'docs.react.grid-list.index' => 'grid-list',
                'docs.react.header.index' => 'header',
                'docs.react.nav.index' => 'nav',
                'docs.react.breadcrumb.index' => 'breadcrumb',
                'docs.react.tabs.index' => 'tabs',
                'docs.react.accordion.index' => 'accordion',
                'docs.react.stepper.index' => 'stepper',
            ],
        ],
        'overlay' => [
            'title' => __('docs/react.component_groups.overlay'),
            'icon' => '<path d="m12 2 9 4.5-9 4.5-9-4.5L12 2Z" /><path d="m3 11.5 9 4.5 9-4.5" /><path d="m3 16.5 9 4.5 9-4.5" />',
            'routes' => [
                'docs.react.modal.index' => 'modal',
                'docs.react.sheet.index' => 'sheet',
                'docs.react.dropdown.index' => 'dropdown',
                'docs.react.popover.index' => 'popover',
                'docs.react.tooltip.index' => 'tooltip',
                'docs.react.context.index' => 'context',
                'docs.react.alert.index' => 'alert',
                'docs.react.toast.index' => 'toast',
            ],
        ],
        'external' => [
            'title' => __('docs/react.component_groups.external'),
            'icon' => '<path d="M15 3h6v6" /><path d="M10 14 21 3" /><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />',
            'routes' => [
                'docs.react.highlight.index' => 'highlight',
                'docs.react.chart.index' => 'chart',
                'docs.react.document-editor.index' => 'document-editor',
            ],
        ],
    ];
@endphp

<vibe:nav.label :title="__('docs/react.groups.components')" persist>
    @foreach ($reactComponentGroups as $groupKey => $group)
        @php $groupRoutes = array_keys($group['routes']); @endphp
        <vibe:nav.group :id="'react-components-' . $groupKey" :title="$group['title']" :active="request()->routeIs(...$groupRoutes)" persist>
            <x-slot:icon>
                <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">{!! $group['icon'] !!}</svg>
            </x-slot:icon>
            @foreach ($group['routes'] as $routeName => $labelKey)
                <vibe:nav.item wire:navigate.hover href="{{ route($routeName) }}" :active="request()->routeIs($routeName)">
                    {{ __('docs/react.nav.' . $labelKey) }}
                </vibe:nav.item>
            @endforeach
        </vibe:nav.group>
    @endforeach
</vibe:nav.label>
