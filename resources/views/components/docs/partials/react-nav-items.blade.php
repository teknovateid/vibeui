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

    <vibe:nav.item href="{{ route('docs.react.ai') }}" :active="request()->routeIs('docs.react.ai')">
        <x-slot:icon>
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 8V4H8" />
                <rect width="16" height="12" x="4" y="8" rx="2" />
                <path d="M2 14h2M20 14h2M15 13v2M9 13v2" />
            </svg>
        </x-slot:icon>
        {{ __('docs/react.nav.ai') }}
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

@php
    $componentIcons = [
        'form' => '<path d="M3 10c0-3.771 0-5.657 1.172-6.828C5.343 2 7.229 2 11 2h2c3.771 0 5.657 0 6.828 1.172C21 4.343 21 6.229 21 10v4c0 3.771 0 5.657-1.172 6.828C18.657 22 16.771 22 13 22h-2c-3.771 0-5.657 0-6.828-1.172C3 19.657 3 17.771 3 14v-4Z" /><path d="M8 10h8M8 14h5" />',
        'input_group' => '<path d="M2 12c0-3.771 0-5.657 1.172-6.828C4.343 4 6.229 4 10 4h4c3.771 0 5.657 0 6.828 1.172C22 6.343 22 8.229 22 12c0 3.771 0 5.657-1.172 6.828C19.657 20 17.771 20 14 20h-4c-3.771 0-5.657 0-6.828-1.172C2 17.657 2 15.771 2 12Z" /><path d="M9 8.5H7.925C7.055 8.5 6.62 8.5 6.336 8.752a.7.7 0 0 0-.083.084C6 9.12 6 9.555 6 10.425M9 8.5h1.075c.87 0 1.305 0 1.589.252a.7.7 0 0 1 .083.084c.253.284.253.719.253 1.589M9 8.5v7m-2 0h4" />',
        'textarea' => '<path d="M12 22C17.523 22 22 17.523 22 12S17.523 2 12 2 2 6.477 2 12c0 1.6.376 3.112 1.043 4.453.178.356.237.763.134 1.148l-.595 2.226c-.259.966.625 1.85 1.591 1.592l2.226-.596c.385-.103.792-.044 1.148.134A9.957 9.957 0 0 0 12 22Z" /><path d="M8 10.5h8M8 14h5.5" />',
        'select' => '<rect width="18" height="18" x="3" y="3" rx="4" /><path d="M8 12h.01M12 12h.01M16 12h.01" />',
        'checkbox' => '<path d="M2 12c0-4.714 0-7.071 1.464-8.536C4.93 2 7.286 2 12 2c4.714 0 7.071 0 8.536 1.464C22 4.93 22 7.286 22 12c0 4.714 0 7.071-1.464 8.536C19.07 22 16.714 22 12 22c-4.714 0-7.071 0-8.536-1.464C2 19.07 2 16.714 2 12Z" /><path d="m8.5 12.5 2 2 5-5" />',
        'radio' => '<circle cx="12" cy="12" r="10" /><circle cx="12" cy="12" r="4" />',
        'switch' => '<rect width="20" height="12" x="2" y="6" rx="6" /><circle cx="16" cy="12" r="2.5" />',
        'range' => '<path d="M3 12h18" /><circle cx="14" cy="12" r="3" />',
        'date-time' => '<path d="M2 12c0-3.771 0-5.657 1.172-6.828C4.343 4 6.229 4 10 4h4c3.771 0 5.657 0 6.828 1.172C22 6.343 22 8.229 22 12v2c0 3.771 0 5.657-1.172 6.828C19.657 22 17.771 22 14 22h-4c-3.771 0-5.657 0-6.828-1.172C2 19.657 2 17.771 2 14v-2Z" /><path d="M7 4V2.5M17 4V2.5M2.5 9h19" />',
        'dynamic-form' => '<path d="M11 15H9M9 15L7 15M9 15L9 13M9 15L9 17" /><path d="M13 2.263V5c0 2.357 0 3.536.732 4.268C14.464 10 15.643 10 18 10h3.58" /><path stroke-linejoin="round" d="M3.171 3.172C4.343 2 6.239 2 10.03 2c1.525 0 2.287 0 2.979.266.692.265 1.256.772 2.384 1.787l3.959 3.563c1.304 1.174 1.956 1.761 2.302 2.538.346.777.346 1.654.346 3.408V14c0 3.771 0 5.657-1.172 6.828C19.657 22 17.771 22 14 22h-4c-3.772 0-5.657 0-6.828-1.172C2 19.657 2 17.771 2 14V9.998C2 6.228 2 4.343 3.171 3.172Z" />',
        'editable' => '<path d="M12 20h9" /><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />',
        'button' => '<path d="M2 12c0-4.714 0-7.071 1.464-8.536C4.93 2 7.286 2 12 2c4.714 0 7.071 0 8.536 1.464C22 4.93 22 7.286 22 12c0 4.714 0 7.071-1.464 8.536C19.07 22 16.714 22 12 22c-4.714 0-7.071 0-8.536-1.464C2 19.07 2 16.714 2 12Z" /><path d="M8 12h8" />',
        'swipe' => '<rect x="2" y="7" width="20" height="10" rx="5" /><circle cx="8" cy="12" r="2.5" /><path d="m14 12 2 0" /><path d="m15 10 2 2-2 2" />',
        'show' => '<path d="M3.275 15.296C2.425 14.192 2 13.639 2 12c0-1.639.425-2.192 1.275-3.296C4.972 6.5 7.818 4 12 4s7.028 2.5 8.725 4.704C21.575 9.808 22 10.36 22 12c0 1.639-.425 2.192-1.275 3.296C19.028 17.5 16.182 20 12 20s-7.028-2.5-8.725-4.704Z" /><circle cx="12" cy="12" r="3" />',
        'dropdown' => '<rect width="18" height="18" x="3" y="3" rx="4" /><path d="m8 10 4 4 4-4" />',
        'context' => '<path d="M20 7H4M15 12H4M9 17H4" />',
        'badge' => '<path d="M4.728 16.137C3.183 14.591 2.41 13.819 2.123 12.816c-.288-1.003-.042-2.068.45-4.197l.283-1.229C3.27 5.599 3.476 4.703 4.09 4.09c.613-.614 1.51-.82 3.301-1.234l1.228-.284c2.13-.491 3.195-.737 4.197-.45 1.003.288 1.776 1.061 3.321 2.606l1.83 1.83C20.655 9.247 22 10.592 22 12.262c0 1.67-1.345 3.015-4.034 5.704C15.278 20.655 13.933 22 12.262 22c-1.67 0-3.015-1.345-5.704-4.034L4.728 16.137Z" /><circle cx="8.607" cy="8.879" r="2" />',
        'avatar' => '<circle cx="12" cy="9" r="3" /><circle cx="12" cy="12" r="10" /><path d="M17.969 20C17.81 17.109 16.925 15 12 15s-5.81 2.109-5.969 5" />',
        'image' => '<path d="M2 12c0-4.714 0-7.071 1.464-8.536C4.93 2 7.286 2 12 2c4.714 0 7.071 0 8.536 1.464C22 4.93 22 7.286 22 12c0 4.714 0 7.071-1.464 8.536C19.07 22 16.714 22 12 22c-4.714 0-7.071 0-8.536-1.464C2 19.07 2 16.714 2 12Z" /><circle cx="16" cy="8" r="2" /><path d="m2 12.5 1.752-1.533a3 3 0 0 1 3.14 0l4.29 4.29a3 3 0 0 0 2.564.222l.298-.21a3 3 0 0 1 3.732.225L21 18.5" />',
        'slider' => '<rect x="4" y="5" width="16" height="12" rx="2.5" /><path d="M2 8v6M22 8v6M9 20h6" />',
        'card' => '<path d="M2 12c0-8 0-8 8-8h4c8 0 8 0 8 8s0 8-8 8h-4c-8 0-8 0-8-8Z" /><path d="M10 16H6M14 16h-1.5M2 10h20" />',
        'separator' => '<path d="M3 12h18" /><path d="M7 7h10M7 17h10" opacity=".45" />',
        'grid-list' => '<rect x="3" y="3" width="7" height="7" rx="2" /><rect x="14" y="3" width="7" height="7" rx="2" /><rect x="14" y="14" width="7" height="7" rx="2" /><rect x="3" y="14" width="7" height="7" rx="2" />',
        'skeleton' => '<rect width="18" height="18" x="3" y="3" rx="4" /><path d="M7 9h4M7 13h10M7 16.5h7" />',
        'empty' => '<path d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z" /><path d="M3 13h5l2 2h4l2-2h5" />',
        'header' => '<rect width="18" height="18" x="3" y="3" rx="4" /><path d="M3 9h18" />',
        'nav' => '<rect width="18" height="18" x="3" y="3" rx="4" /><path d="M9 3v18M14 9l3 3-3 3" />',
        'breadcrumb' => '<path d="m9 19 6-7-6-7" />',
        'table' => '<rect width="18" height="18" x="3" y="3" rx="4" /><path d="M3 9h18M9 21V9" />',
        'datatable' => '<rect width="18" height="18" x="3" y="3" rx="4" /><path d="M3 8h18M3 13h18M9 8v13M15 8v13" />',
        'pagination' => '<rect width="18" height="10" x="3" y="7" rx="3" /><path d="M8 10.5 6.5 12 8 13.5M16 10.5 17.5 12 16 13.5M11.5 12h1" />',
        'stat' => '<rect width="18" height="18" x="3" y="3" rx="4" /><path d="m7 15 3.5-3.5 2.5 2.5 4-4.5" /><path d="M14 9.5h3v3" />',
        'toc' => '<path d="M20 7H4M14 12H4M16 17H4" />',
        'grid' => '<rect x="3" y="3" width="7" height="7" rx="2" /><rect x="14" y="3" width="7" height="7" rx="2" /><rect x="14" y="14" width="7" height="7" rx="2" /><rect x="3" y="14" width="7" height="7" rx="2" />',
        'alert' => '<path d="M5.312 10.762C8.23 5.587 9.69 3 12 3c2.31 0 3.77 2.587 6.688 7.762l.364.644c2.425 4.3 3.638 6.45 2.542 8.022C20.498 21 17.786 21 12.364 21h-.728c-5.422 0-8.134 0-9.23-1.572-1.096-1.572.117-3.722 2.542-8.022l.364-.644Z" /><line x1="12" y1="8.5" x2="12" y2="13.25" /><circle cx="12" cy="16.75" r="1.15" fill="currentColor" stroke="none" />',
        'toast' => '<path d="M18.75 9.71V9c0-3.864-3.022-7-6.75-7S5.25 5.136 5.25 9v.71c0 .845-.24 1.672-.693 2.375L3.45 13.81c-1.012 1.575-.24 3.715 1.52 4.213 4.602 1.303 9.458 1.303 14.06 0 1.76-.498 2.532-2.638 1.52-4.213l-1.107-1.725c-.452-.703-.693-1.53-.693-2.375ZM8.5 19c.7 1.5 2 2.5 3.5 2.5s2.8-1 3.5-2.5" />',
        'modal' => '<rect width="18" height="18" x="3" y="3" rx="4" /><path d="M3 8h18M8 5.5h.01M11 5.5h.01" />',
        'sheet' => '<rect width="18" height="18" x="3" y="3" rx="4" /><path d="M15 3v18" />',
        'tabs' => '<path d="M4.979 9.685C2.993 8.89 2 8.494 2 8c0-.494.993-.89 2.979-1.685l2.808-1.124C9.773 4.397 10.766 4 12 4s2.227.397 4.213 1.191l2.808 1.124C21.007 7.11 22 7.506 22 8c0 .494-.993.89-2.979 1.685l-2.808 1.124C14.227 11.603 13.234 12 12 12s-2.227-.397-4.213-1.191L4.979 9.685Z" /><path d="M22 12c0 0-.993.89-2.979 1.685l-2.808 1.124C14.227 15.603 13.234 16 12 16s-2.227-.397-4.213-1.191L4.979 13.685C2.993 12.89 2 12 2 12M22 16c0 0-.993.89-2.979 1.685l-2.808 1.124C14.227 19.603 13.234 20 12 20s-2.227-.397-4.213-1.191L4.979 17.685C2.993 16.89 2 16 2 16" />',
        'accordion' => '<path d="M20 6L3 6" /><path d="M20 11L3 11" /><path d="M10 16H3" /><path stroke-linejoin="round" d="m14 15 3.5 3 3.5-3" />',
        'stepper' => '<circle cx="6" cy="6" r="3" /><circle cx="18" cy="18" r="3" /><path d="M6 9v3a3 3 0 0 0 3 3h6" />',
        'todo' => '<path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" /><path d="m9 12 2 2 4-4" />',
        'calendar' => '<rect width="18" height="18" x="3" y="4" rx="2" /><path d="M16 2v4M8 2v4M3 10h18" />',
        'chat' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />',
        'highlight' => '<path d="m17 7.83 1.696 1.527c1.543 1.388 2.314 2.082 2.314 2.973s-.771 1.585-2.314 2.973L17 16.83M13.987 5 12 12.415 10.013 19.83M7 7.83 5.304 9.357C3.76 10.745 2.99 11.439 2.99 12.33s.77 1.585 2.314 2.973L7 16.83" />',
        'clipboard' => '<rect width="8" height="4" x="8" y="2" rx="1" ry="1" /><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />',
        'qrcode' => '<rect width="6" height="6" x="3" y="3" rx="1.5" /><rect width="6" height="6" x="15" y="3" rx="1.5" /><rect width="6" height="6" x="3" y="15" rx="1.5" /><path d="M15 15h2v2h-2zM19 15h2v2h-2zM15 19h2v2h-2zM19 19h2v2h-2z" />',
        'chart' => '<path d="M2 12c0-4.714 0-7.071 1.464-8.536C4.93 2 7.286 2 12 2c4.714 0 7.071 0 8.536 1.464C22 4.93 22 7.286 22 12c0 4.714 0 7.071-1.464 8.536C19.07 22 16.714 22 12 22c-4.714 0-7.071 0-8.536-1.464C2 19.07 2 16.714 2 12Z" /><path d="M7 18v-9M12 18V6M17 18v-5" />',
    ];
    $renderIcon = static fn (string $key): string => '<svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">' . ($componentIcons[$key] ?? '') . '</svg>';
@endphp

<vibe:nav.label :title="__('docs/react.groups.components')" persist>
    <vibe:nav.item href="{{ route('docs.react.form') }}" :active="request()->routeIs('docs.react.form')">
        <x-slot:icon>{!! $renderIcon('form') !!}</x-slot:icon>
        {{ __('docs/react.nav.form') }}
    </vibe:nav.item>

    <vibe:nav.group :title="__('docs/react.nav.input_group')" :active="request()->routeIs('docs.react.input.*')" persist>
        <x-slot:icon>{!! $renderIcon('input_group') !!}</x-slot:icon>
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
        'docs.react.dynamic-form.index' => 'dynamic-form',
        'docs.react.editable.index' => 'editable',
        'docs.react.button.index' => 'button',
        'docs.react.swipe.index' => 'swipe',
        'docs.react.show.index' => 'show',
        'docs.react.dropdown.index' => 'dropdown',
        'docs.react.context.index' => 'context',
        'docs.react.badge.index' => 'badge',
        'docs.react.avatar.index' => 'avatar',
        'docs.react.image.index' => 'image',
        'docs.react.slider.index' => 'slider',
        'docs.react.card.index' => 'card',
        'docs.react.separator.index' => 'separator',
        'docs.react.grid-list.index' => 'grid-list',
        'docs.react.skeleton.index' => 'skeleton',
        'docs.react.empty.index' => 'empty',
        'docs.react.header.index' => 'header',
        'docs.react.nav.index' => 'nav',
        'docs.react.breadcrumb.index' => 'breadcrumb',
        'docs.react.table.index' => 'table',
        'docs.react.datatable.index' => 'datatable',
        'docs.react.pagination.index' => 'pagination',
        'docs.react.stat.index' => 'stat',
        'docs.react.toc.index' => 'toc',
        'docs.react.grid.index' => 'grid',
        'docs.react.alert.index' => 'alert',
        'docs.react.toast.index' => 'toast',
        'docs.react.modal.index' => 'modal',
        'docs.react.sheet.index' => 'sheet',
        'docs.react.tabs.index' => 'tabs',
        'docs.react.accordion.index' => 'accordion',
        'docs.react.stepper.index' => 'stepper',
        'docs.react.todo.index' => 'todo',
        'docs.react.calendar.index' => 'calendar',
        'docs.react.chat.index' => 'chat',
        'docs.react.highlight.index' => 'highlight',
        'docs.react.clipboard.index' => 'clipboard',
        'docs.react.display.qrcode' => 'qrcode',
        'docs.react.chart.index' => 'chart',
    ] as $routeName => $labelKey)
        <vibe:nav.item href="{{ route($routeName) }}" :active="request()->routeIs($routeName)">
            <x-slot:icon>{!! $renderIcon($labelKey) !!}</x-slot:icon>
            {{ __('docs/react.nav.' . $labelKey) }}
        </vibe:nav.item>
    @endforeach
</vibe:nav.label>
