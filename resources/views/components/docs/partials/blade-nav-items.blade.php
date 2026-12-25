    <vibe:nav.label :title="__('docs/sidebar.groups.get_started')" persist>
        <!-- Docs -->
        <vibe:nav.item wire:navigate.hover href="{{ route('docs.index') }}" :active="request()->routeIs('docs.index')">
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 8c0-2.828 0-4.243.879-5.121C5.757 2 7.172 2 10 2h4c2.828 0 4.243 0 5.121.879C20 3.757 20 5.172 20 8v8c0 2.828 0 4.243-.879 5.121C18.243 22 16.828 22 14 22h-4c-2.828 0-4.243 0-5.121-.879C4 20.243 4 18.828 4 16V8Z" />
                    <path d="M19.898 16H7.898c-.93 0-1.395 0-1.777.102A3.003 3.003 0 0 0 4 18.224" />
                    <path d="M8 7h8M8 10.5h5" />
                </svg>
            </x-slot:icon>
            {{ __('docs/sidebar.nav.docs') }}
        </vibe:nav.item>

        <!-- Instalation -->
        <vibe:nav.item wire:navigate.hover href="{{ route('docs.instalation.index') }}" :active="request()->routeIs('docs.instalation.*')">
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke-linejoin="round" d="M12 7v7m-3-3 3 3 3-3" />
                    <path d="M16 17H8" />
                    <path d="M2 12c0-4.714 0-7.071 1.464-8.536C4.93 2 7.286 2 12 2c4.714 0 7.071 0 8.536 1.464C22 4.93 22 7.286 22 12c0 4.714 0 7.071-1.464 8.536C19.07 22 16.714 22 12 22c-4.714 0-7.071 0-8.536-1.464C2 19.07 2 16.714 2 12Z" />
                </svg>
            </x-slot:icon>
            {{ __('docs/sidebar.nav.instalation') }}
        </vibe:nav.item>

        <!-- Directories -->
        <vibe:nav.item wire:navigate.hover href="{{ route('docs.directories.index') }}" :active="request()->routeIs('docs.directories.*')">
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 10h-5" />
                    <path d="M2 6.95C2 6.067 2 5.626 2.069 5.258A3.75 3.75 0 0 1 5.258 2.07C5.626 2 6.067 2 6.95 2c.386 0 .58 0 .765.017a4.5 4.5 0 0 1 2.181.904c.144.119.28.256.554.529l.55.55c.816.816 1.224 1.224 1.712 1.495.269.15.553.268.849.352.537.153 1.114.153 2.268.153h.373c2.633 0 3.949 0 4.805.77a3 3 0 0 1 .224.224C22 7.85 22 9.166 22 11.798V14c0 3.771 0 5.657-1.172 6.828C19.657 22 17.771 22 14 22h-4c-3.771 0-5.657 0-6.828-1.172C2 19.657 2 17.771 2 14V6.95Z" />
                </svg>
            </x-slot:icon>
            {{ __('docs/sidebar.nav.directories') }}
        </vibe:nav.item>

        <!-- Layouts -->
        <vibe:nav.item wire:navigate.hover href="{{ route('docs.layouts.index') }}" :active="request()->routeIs('docs.layouts.*')">
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <path d="M3 9h18M9 21V9" />
                </svg>
            </x-slot:icon>
            {{ __('docs/sidebar.nav.layouts') }}
        </vibe:nav.item>

        <!-- Creating Pages -->
        <vibe:nav.item wire:navigate.hover href="{{ route('docs.pages.index') }}" :active="request()->routeIs('docs.pages.*')">
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                    <path d="M14 2v6h6M8 13h8M8 17h5" />
                </svg>
            </x-slot:icon>
            {{ __('docs/sidebar.nav.pages') }}
        </vibe:nav.item>

        <!-- Design System (Color Rules) -->
        <vibe:nav.item wire:navigate.hover href="{{ route('docs.design-system.index') }}" :active="request()->routeIs('docs.design-system.*')">
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 6c0-1.4 0-2.1.272-2.635a2.5 2.5 0 0 1 1.093-1.093C3.9 2 4.6 2 6 2s2.1 0 2.635.272a2.5 2.5 0 0 1 1.093 1.093C10 3.9 10 4.6 10 6v12c0 1.4 0 2.1-.272 2.635a2.5 2.5 0 0 1-1.093 1.093C8.1 22 7.4 22 6 22s-2.1 0-2.635-.272a2.5 2.5 0 0 1-1.093-1.093C2 20.1 2 19.4 2 18V6Z" />
                    <path d="M7 19H5" />
                    <path d="m13.314 4.929-2.142 2.142c-.578.578-.867.867-1.02 1.235C10 8.673 10 9.082 10 9.9v9.656l8.97-8.97c.99-1 1.485-1.495 1.671-2.066a2.8 2.8 0 0 0 0-1.545c-.186-.57-.68-1.066-1.67-2.056-.99-.99-1.486-1.485-2.056-1.671a2.8 2.8 0 0 0-1.545 0c-.571.186-1.066.68-2.056 1.67Z" />
                    <path d="M6 22h12c1.4 0 2.1 0 2.635-.272a2.5 2.5 0 0 0 1.093-1.093C22 20.1 22 19.4 22 18c0-1.4 0-2.1-.272-2.635a2.5 2.5 0 0 0-1.093-1.093C20.1 14 19.4 14 18 14h-2.5" />
                </svg>
            </x-slot:icon>
            {{ __('docs/sidebar.nav.design_system') }}
        </vibe:nav.item>

        <!-- Typography -->
        <vibe:nav.item wire:navigate.hover href="{{ route('docs.typography.index') }}" :active="request()->routeIs('docs.typography.*')">
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 7V4h16v3" />
                    <path d="M9 20h6" />
                    <path d="M12 4v16" />
                </svg>
            </x-slot:icon>
            {{ __('docs/sidebar.nav.typography') }}
        </vibe:nav.item>

        <!-- Appearance (Dual Storage) -->
        <vibe:nav.item wire:navigate.hover href="{{ route('docs.appearance.index') }}" :active="request()->routeIs('docs.appearance.*')">
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20" />
                    <path d="M2 12h20" />
                </svg>
            </x-slot:icon>
            {{ __('docs/sidebar.nav.appearance') }}
        </vibe:nav.item>

        <!-- AI & MCP Server -->
        <vibe:nav.item wire:navigate.hover href="{{ route('docs.mcp.index') }}" :active="request()->routeIs('docs.mcp.*')">
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3v3" />
                    <path d="M18.36 5.64 16.24 7.76" />
                    <path d="M21 12h-3" />
                    <path d="M5.64 5.64 7.76 7.76" />
                    <path d="M3 12h3" />
                    <rect x="7" y="8" width="10" height="10" rx="2" />
                    <path d="M10 13h.01M14 13h.01" />
                </svg>
            </x-slot:icon>
            {{ __('docs/sidebar.nav.mcp') }}
        </vibe:nav.item>

        <!-- Keyboard Shortcuts -->
        <vibe:nav.item wire:navigate.hover href="{{ route('docs.shortcut.index') }}" :active="request()->routeIs('docs.shortcut.*')">
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect width="20" height="14" x="2" y="5" rx="2" />
                    <path d="M6 9h.01M10 9h.01M14 9h.01M18 9h.01M6 13h.01M10 13h.01M14 13h.01M18 13h.01M8 17h8" />
                </svg>
            </x-slot:icon>
            {{ __('docs/sidebar.nav.shortcut') }}
        </vibe:nav.item>

        <!-- Sound & Audio Feedback -->
        <vibe:nav.item wire:navigate.hover href="{{ route('docs.sound.index') }}" :active="request()->routeIs('docs.sound.*')">
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" />
                    <path d="M15.54 8.46a5 5 0 0 1 0 7.07" />
                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14" />
                </svg>
            </x-slot:icon>
            {{ __('docs/sidebar.nav.sound') }}
        </vibe:nav.item>

        <!-- Motion & Animations -->
        <vibe:nav.item wire:navigate.hover href="{{ route('docs.motion.index') }}" :active="request()->routeIs('docs.motion.*')">
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3v3m0 12v3M3 12h3m12 0h3M5.64 5.64l2.12 2.12m8.48 8.48l2.12 2.12M5.64 18.36l2.12-2.12m8.48-8.48l2.12-2.12" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
            </x-slot:icon>
            {{ __('docs/sidebar.nav.motion') }}
        </vibe:nav.item>

        <!-- Authentication -->
        <vibe:nav.group :title="__('docs/sidebar.nav.auth.group')" :active="request()->routeIs('docs.auth.*')" persist>
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 16c0-2.828 0-4.243.879-5.121C3.757 10 5.172 10 8 10h8c2.828 0 4.243 0 5.121.879C22 11.757 22 13.172 22 16c0 2.828 0 4.243-.879 5.121C20.243 22 18.828 22 16 22H8c-2.828 0-4.243 0-5.121-.879C2 20.243 2 18.828 2 16Z" />
                    <circle cx="12" cy="16" r="2" />
                    <path d="M6 10V8a6 6 0 1 1 12 0v2" />
                </svg>
            </x-slot:icon>
            <vibe:nav.item wire:navigate.hover href="{{ route('docs.auth.index') }}" :active="request()->routeIs('docs.auth.index')">
                {{ __('docs/sidebar.nav.auth.overview') }}
            </vibe:nav.item>
            <vibe:nav.item wire:navigate.hover href="{{ route('docs.auth.installation') }}" :active="request()->routeIs('docs.auth.installation')">
                {{ __('docs/sidebar.nav.auth.installation') }}
            </vibe:nav.item>
            <vibe:nav.item wire:navigate.hover href="{{ route('docs.auth.confirm') }}" :active="request()->routeIs('docs.auth.confirm')">
                {{ __('docs/sidebar.nav.auth.confirm') }}
            </vibe:nav.item>
            <vibe:nav.item wire:navigate.hover href="{{ route('docs.auth.idle') }}" :active="request()->routeIs('docs.auth.idle')">
                {{ __('docs/sidebar.nav.auth.idle') }}
            </vibe:nav.item>
            <vibe:nav.item wire:navigate.hover href="{{ route('docs.auth.two-factor') }}" :active="request()->routeIs('docs.auth.two-factor')">
                {{ __('docs/sidebar.nav.auth.two_factor') }}
            </vibe:nav.item>
            <vibe:nav.item wire:navigate.hover href="{{ route('docs.auth.passkey') }}" :active="request()->routeIs('docs.auth.passkey')">
                {{ __('docs/sidebar.nav.auth.passkey') }}
            </vibe:nav.item>
            <vibe:nav.item wire:navigate.hover href="{{ route('docs.auth.qr-login') }}" :active="request()->routeIs('docs.auth.qr-login')">
                {{ __('docs/sidebar.nav.auth.qr_login') }}
            </vibe:nav.item>
        </vibe:nav.group>
    </vibe:nav.label>

    @php
        $bladeComponentGroups = [
            'display' => [
                'title' => __('docs/sidebar.component_groups.display'),
                'icon' => '<path d="M5 17H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-1" /><polygon points="12 15 17 21 7 21 12 15" />',
                'matches' => ['docs.badge.*', 'docs.avatar.*', 'docs.image.*', 'docs.slider.*', 'docs.skeleton.*', 'docs.empty.*', 'docs.list.*', 'docs.table.*', 'docs.datatable.*', 'docs.pagination.*', 'docs.stat.*', 'docs.toc.*', 'docs.show.*', 'docs.todo.*', 'docs.calendar.*', 'docs.chat.*', 'docs.clipboard.*', 'docs.display.*'],
                'items' => [
                    ['route' => 'docs.badge.index', 'match' => ['docs.badge.*'], 'label' => __('docs/sidebar.nav.badge')],
                    ['route' => 'docs.avatar.index', 'match' => ['docs.avatar.*'], 'label' => __('docs/sidebar.nav.avatar')],
                    ['route' => 'docs.image.index', 'match' => ['docs.image.*'], 'label' => __('docs/sidebar.nav.image')],
                    ['route' => 'docs.slider.index', 'match' => ['docs.slider.*'], 'label' => __('docs/sidebar.nav.slider')],
                    ['route' => 'docs.skeleton.index', 'match' => ['docs.skeleton.*'], 'label' => __('docs/sidebar.nav.skeleton')],
                    ['route' => 'docs.empty.index', 'match' => ['docs.empty.*'], 'label' => __('docs/sidebar.nav.empty')],
                    ['route' => 'docs.list.index', 'match' => ['docs.list.*'], 'label' => __('docs/sidebar.nav.list')],
                    ['route' => 'docs.table.index', 'match' => ['docs.table.*'], 'label' => __('docs/sidebar.nav.table')],
                    ['route' => 'docs.datatable.index', 'match' => ['docs.datatable.*'], 'label' => __('docs/sidebar.nav.datatable')],
                    ['route' => 'docs.pagination.index', 'match' => ['docs.pagination.*'], 'label' => __('docs/sidebar.nav.pagination')],
                    ['route' => 'docs.stat.index', 'match' => ['docs.stat.*'], 'label' => __('docs/sidebar.nav.stat')],
                    ['route' => 'docs.toc.index', 'match' => ['docs.toc.*'], 'label' => __('docs/sidebar.nav.toc')],
                    ['route' => 'docs.show.index', 'match' => ['docs.show.*'], 'label' => __('docs/sidebar.nav.show')],
                    ['route' => 'docs.todo.index', 'match' => ['docs.todo.*'], 'label' => __('docs/sidebar.nav.todo')],
                    ['route' => 'docs.calendar.index', 'match' => ['docs.calendar.*'], 'label' => __('docs/sidebar.nav.calendar')],
                    ['route' => 'docs.chat.index', 'match' => ['docs.chat.*'], 'label' => __('docs/sidebar.nav.chat')],
                    ['route' => 'docs.clipboard.index', 'match' => ['docs.clipboard.*'], 'label' => __('docs/sidebar.nav.clipboard')],
                    ['route' => 'docs.display.qrcode', 'match' => ['docs.display.*'], 'label' => __('docs/sidebar.nav.display.qrcode')],
                ],
            ],
            'input' => [
                'title' => __('docs/sidebar.component_groups.input'),
                'icon' => '<rect x="2" y="6" width="20" height="12" rx="4" /><path d="M6 10v4" />',
                'matches' => ['docs.form.*', 'docs.input.*', 'docs.textarea.*', 'docs.select.*', 'docs.checkbox.*', 'docs.radio.*', 'docs.switch.*', 'docs.range.*', 'docs.date-time.*', 'docs.dynamic-form.*', 'docs.editable.*', 'docs.button.*', 'docs.swipe.*'],
                'items' => [
                    ['route' => 'docs.form.index', 'match' => ['docs.form.*'], 'label' => __('docs/sidebar.nav.form')],
                    ['route' => 'docs.input.index', 'match' => ['docs.input.index'], 'label' => __('docs/sidebar.nav.input_group.standard')],
                    ['route' => 'docs.input.otp', 'match' => ['docs.input.otp'], 'label' => __('docs/sidebar.nav.input_group.otp')],
                    ['route' => 'docs.input.currency', 'match' => ['docs.input.currency'], 'label' => __('docs/sidebar.nav.input_group.currency')],
                    ['route' => 'docs.input.number', 'match' => ['docs.input.number'], 'label' => __('docs/sidebar.nav.input_group.number')],
                    ['route' => 'docs.input.phone', 'match' => ['docs.input.phone'], 'label' => __('docs/sidebar.nav.input_group.phone')],
                    ['route' => 'docs.input.quantity', 'match' => ['docs.input.quantity'], 'label' => __('docs/sidebar.nav.input_group.quantity')],
                    ['route' => 'docs.input.generate', 'match' => ['docs.input.generate'], 'label' => __('docs/sidebar.nav.input_group.generate')],
                    ['route' => 'docs.input.multiple', 'match' => ['docs.input.multiple'], 'label' => __('docs/sidebar.nav.input_group.multiple')],
                    ['route' => 'docs.input.file', 'match' => ['docs.input.file'], 'label' => __('docs/sidebar.nav.input_group.file')],
                    ['route' => 'docs.textarea.index', 'match' => ['docs.textarea.*'], 'label' => __('docs/sidebar.nav.textarea')],
                    ['route' => 'docs.select.index', 'match' => ['docs.select.*'], 'label' => __('docs/sidebar.nav.select')],
                    ['route' => 'docs.checkbox.index', 'match' => ['docs.checkbox.*'], 'label' => __('docs/sidebar.nav.checkbox')],
                    ['route' => 'docs.radio.index', 'match' => ['docs.radio.*'], 'label' => __('docs/sidebar.nav.radio')],
                    ['route' => 'docs.switch.index', 'match' => ['docs.switch.*'], 'label' => __('docs/sidebar.nav.switch')],
                    ['route' => 'docs.range.index', 'match' => ['docs.range.*'], 'label' => __('docs/sidebar.nav.range')],
                    ['route' => 'docs.date-time.index', 'match' => ['docs.date-time.*'], 'label' => __('docs/sidebar.nav.date-time')],
                    ['route' => 'docs.dynamic-form.index', 'match' => ['docs.dynamic-form.*'], 'label' => __('docs/sidebar.nav.dynamic-form')],
                    ['route' => 'docs.editable.index', 'match' => ['docs.editable.*'], 'label' => __('docs/sidebar.nav.editable')],
                    ['route' => 'docs.button.index', 'match' => ['docs.button.*'], 'label' => __('docs/sidebar.nav.button')],
                    ['route' => 'docs.swipe.index', 'match' => ['docs.swipe.*'], 'label' => __('docs/sidebar.nav.swipe')],
                ],
            ],
            'layout' => [
                'title' => __('docs/sidebar.component_groups.layout'),
                'icon' => '<path d="M13 7H6a3 3 0 0 0-3 3v7a3 3 0 0 0 3 3h7a3 3 0 0 0 3-3v-1" /><rect x="11" y="11" width="10" height="10" rx="2.5" />',
                'matches' => ['docs.card.*', 'docs.separator.*', 'docs.grid.*', 'docs.grid-list.*', 'docs.header.*', 'docs.nav.*', 'docs.breadcrumb.*', 'docs.tabs.*', 'docs.accordion.*', 'docs.stepper.*'],
                'items' => [
                    ['route' => 'docs.card.index', 'match' => ['docs.card.*'], 'label' => __('docs/sidebar.nav.card')],
                    ['route' => 'docs.separator.index', 'match' => ['docs.separator.*'], 'label' => __('docs/sidebar.nav.separator')],
                    ['route' => 'docs.grid.index', 'match' => ['docs.grid.*'], 'label' => __('docs/sidebar.nav.grid')],
                    ['route' => 'docs.grid-list.index', 'match' => ['docs.grid-list.*'], 'label' => __('docs/sidebar.nav.grid-list')],
                    ['route' => 'docs.header.index', 'match' => ['docs.header.*'], 'label' => __('docs/sidebar.nav.header')],
                    ['route' => 'docs.nav.index', 'match' => ['docs.nav.*'], 'label' => __('docs/sidebar.nav.nav')],
                    ['route' => 'docs.breadcrumb.index', 'match' => ['docs.breadcrumb.*'], 'label' => __('docs/sidebar.nav.breadcrumb')],
                    ['route' => 'docs.tabs.index', 'match' => ['docs.tabs.*'], 'label' => __('docs/sidebar.nav.tabs')],
                    ['route' => 'docs.accordion.index', 'match' => ['docs.accordion.*'], 'label' => __('docs/sidebar.nav.accordion')],
                    ['route' => 'docs.stepper.index', 'match' => ['docs.stepper.*'], 'label' => __('docs/sidebar.nav.stepper')],
                ],
            ],
            'overlay' => [
                'title' => __('docs/sidebar.component_groups.overlay'),
                'icon' => '<path d="m12 2 9 4.5-9 4.5-9-4.5L12 2Z" /><path d="m3 11.5 9 4.5 9-4.5" /><path d="m3 16.5 9 4.5 9-4.5" />',
                'matches' => ['docs.modal.*', 'docs.sheet.*', 'docs.dropdown.*', 'docs.popover.*', 'docs.tooltip.*', 'docs.context.*', 'docs.alert.*', 'docs.toast.*'],
                'items' => [
                    ['route' => 'docs.modal.index', 'match' => ['docs.modal.*'], 'label' => __('docs/sidebar.nav.modal')],
                    ['route' => 'docs.sheet.index', 'match' => ['docs.sheet.*'], 'label' => __('docs/sidebar.nav.sheet')],
                    ['route' => 'docs.dropdown.index', 'match' => ['docs.dropdown.*'], 'label' => __('docs/sidebar.nav.dropdown')],
                    ['route' => 'docs.popover.index', 'match' => ['docs.popover.*'], 'label' => __('docs/sidebar.nav.popover')],
                    ['route' => 'docs.tooltip.index', 'match' => ['docs.tooltip.*'], 'label' => __('docs/sidebar.nav.tooltip')],
                    ['route' => 'docs.context.index', 'match' => ['docs.context.*'], 'label' => __('docs/sidebar.nav.context')],
                    ['route' => 'docs.alert.index', 'match' => ['docs.alert.*'], 'label' => __('docs/sidebar.nav.alert')],
                    ['route' => 'docs.toast.index', 'match' => ['docs.toast.*'], 'label' => __('docs/sidebar.nav.toast')],
                ],
            ],
            'external' => [
                'title' => __('docs/sidebar.component_groups.external'),
                'icon' => '<path d="M15 3h6v6" /><path d="M10 14 21 3" /><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />',
                'matches' => ['docs.editor.*', 'docs.document-editor.*', 'docs.filepond.*', 'docs.highlight.*', 'docs.highlightjs.*', 'docs.chart.*'],
                'items' => [
                    ['route' => 'docs.editor.index', 'match' => ['docs.editor.*'], 'label' => __('docs/sidebar.nav.editor')],
                    ['route' => 'docs.document-editor.index', 'match' => ['docs.document-editor.*'], 'label' => __('docs/sidebar.nav.document-editor')],
                    ['route' => 'docs.filepond.index', 'match' => ['docs.filepond.*'], 'label' => __('docs/sidebar.nav.filepond')],
                    ['route' => 'docs.highlight.index', 'match' => ['docs.highlight.*', 'docs.highlightjs.*'], 'label' => __('docs/sidebar.nav.highlight') ?: __('docs/sidebar.nav.highlightjs')],
                    ['route' => 'docs.chart.index', 'match' => ['docs.chart.*'], 'label' => __('docs/sidebar.nav.chart')],
                ],
            ],
        ];
    @endphp

    <vibe:nav.label :title="__('docs/sidebar.groups.components')" persist>
        @foreach ($bladeComponentGroups as $groupKey => $group)
            <vibe:nav.group :id="'components-' . $groupKey" :title="$group['title']" :active="request()->routeIs(...$group['matches'])" persist>
                <x-slot:icon>
                    <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">{!! $group['icon'] !!}</svg>
                </x-slot:icon>
                @foreach ($group['items'] as $item)
                    <vibe:nav.item wire:navigate.hover href="{{ route($item['route']) }}" :active="request()->routeIs(...$item['match'])">
                        {{ $item['label'] }}
                    </vibe:nav.item>
                @endforeach
            </vibe:nav.group>
        @endforeach
    </vibe:nav.label>

    <vibe:nav.label :title="__('docs/sidebar.groups.pages')" persist>
        <vibe:nav.group :title="__('docs/sidebar.groups.dashboard')" :active="request()->routeIs('docs.dashboard.*')">
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3.742 20.555C4.941 22 7.174 22 11.64 22h.72c4.466 0 6.699 0 7.898-1.445 1.2-1.446.789-3.64-.034-8.03l-.823-4.39C18.816 5.03 18.523 3.47 17.412 2.548 16.3 1.626 14.714 1.626 11.538 1.626h-.72c-3.176 0-4.762 0-5.874.922-.977.81-1.27 2.37-1.855 5.49L2.266 12.525c-.823 4.39-1.235 6.584-.034 8.03Z" />
                    <path d="M9 6V5a3 3 0 0 1 6 0v1" />
                </svg>
            </x-slot:icon>
            <vibe:nav.item wire:navigate.hover href="{{ route('docs.dashboard.show', 'index') }}" :active="request()->routeIs('docs.dashboard.*') && request()->route('view') === 'index'">{{ __('docs/sidebar.dashboard_items.products') }}</vibe:nav.item>
            <vibe:nav.item wire:navigate.hover href="{{ route('docs.dashboard.show', 'index2') }}" :active="request()->routeIs('docs.dashboard.*') && request()->route('view') === 'index2'" badge="14" badgeColor="warning">{{ __('docs/sidebar.dashboard_items.orders') }}</vibe:nav.item>
            <vibe:nav.item wire:navigate.hover href="{{ route('docs.dashboard.show', 'index') }}">{{ __('docs/sidebar.dashboard_items.customers') }}</vibe:nav.item>
        </vibe:nav.group>

        <vibe:nav.item wire:navigate.hover href="{{ route('docs.settings.index') }}" :active="request()->routeIs('docs.settings.*')">
            <x-slot:icon>
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3" />
                    <path d="M13.765 2.152C13.398 2 12.932 2 12 2c-.932 0-1.398 0-1.765.152a2.6 2.6 0 0 0-1.083.916 3.6 3.6 0 0 1-.143.864c-.02.557-.306 1.074-.79 1.353-.483.279-1.073.268-1.566.008a3.2 3.2 0 0 0-.82-.308 2.6 2.6 0 0 0-1.478.396 6.3 6.3 0 0 0-1.015 1.453c-.466.807-.7 1.21-.752 1.605a2.6 2.6 0 0 0 .396 1.478c.148.193.355.354.676.556.473.297.777.803.777 1.361s-.304 1.064-.777 1.361c-.321.202-.529.363-.676.556a2.6 2.6 0 0 0-.396 1.478c.052.395.286.798.752 1.605.466.807.7 1.21 1.015 1.453a2.6 2.6 0 0 0 1.478.396 3.2 3.2 0 0 0 .82-.308c.493-.26 1.083-.27 1.566.008.483.279.77.796.79 1.353.014.38.05.64.143.864a2.6 2.6 0 0 0 1.083.916C10.602 22 11.068 22 12 22c.932 0 1.398 0 1.765-.152a2.6 2.6 0 0 0 1.083-.916c.092-.224.129-.484.143-.864.02-.557.306-1.074.79-1.353.483-.279 1.073-.268 1.566-.008.336.177.58.276.82.308a2.6 2.6 0 0 0 1.479-.396c.315-.242.549-.646 1.014-1.453.466-.807.7-1.21.752-1.605a2.6 2.6 0 0 0-.396-1.478c-.148-.193-.355-.354-.676-.556a1.6 1.6 0 0 1-.777-1.361c0-.558.304-1.064.777-1.361.321-.202.528-.363.676-.556a2.6 2.6 0 0 0 .396-1.478c-.052-.395-.286-.798-.752-1.605-.465-.807-.7-1.21-1.014-1.453a2.6 2.6 0 0 0-1.479-.396 3.2 3.2 0 0 0-.82.308c-.493.26-1.083.27-1.566-.008-.483-.279-.77-.796-.79-1.353-.014-.38-.05-.64-.143-.864a2.6 2.6 0 0 0-1.083-.916Z" />
                </svg>
            </x-slot:icon>
            {{ __('docs/page/settings/index.breadcrumb.settings') }}
        </vibe:nav.item>
    </vibe:nav.label>
