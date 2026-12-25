@php
    $titleCase = static fn (string $label): string => \Illuminate\Support\Str::title(mb_strtolower($label));
    $isReactDocs = request()->routeIs('docs.react.*');

    $getStartedItems = $isReactDocs
        ? [
            ['route' => 'docs.react.index', 'match' => 'docs.react.index', 'label' => __('docs/react.nav.overview')],
            ['route' => 'docs.react.installation', 'match' => 'docs.react.installation', 'label' => __('docs/react.nav.installation')],
            ['route' => 'docs.react.directories', 'match' => 'docs.react.directories', 'label' => __('docs/react.nav.directories')],
            ['route' => 'docs.react.design_system', 'match' => 'docs.react.design_system', 'label' => __('docs/react.nav.design_system')],
            ['route' => 'docs.react.typography', 'match' => 'docs.react.typography', 'label' => __('docs/react.nav.typography')],
            ['route' => 'docs.react.theming', 'match' => 'docs.react.theming', 'label' => __('docs/react.nav.theming')],
            ['route' => 'docs.react.layouts', 'match' => 'docs.react.layouts', 'label' => __('docs/react.nav.layouts')],
            ['route' => 'docs.react.pages', 'match' => 'docs.react.pages', 'label' => __('docs/react.nav.pages')],
            ['route' => 'docs.react.ai', 'match' => 'docs.react.ai', 'label' => __('docs/react.nav.ai')],
            ['route' => 'docs.react.shortcut', 'match' => 'docs.react.shortcut', 'label' => __('docs/react.nav.shortcut')],
            ['route' => 'docs.react.sound', 'match' => 'docs.react.sound', 'label' => __('docs/react.nav.sound')],
            ['route' => 'docs.react.motion', 'match' => 'docs.react.motion', 'label' => __('docs/react.nav.motion')],
        ]
        : [
        ['route' => 'docs.index', 'match' => 'docs.index', 'label' => __('docs/sidebar.nav.docs')],
        ['route' => 'docs.instalation.index', 'match' => 'docs.instalation.*', 'label' => __('docs/sidebar.nav.instalation')],
        ['route' => 'docs.directories.index', 'match' => 'docs.directories.*', 'label' => __('docs/sidebar.nav.directories')],
        ['route' => 'docs.layouts.index', 'match' => 'docs.layouts.*', 'label' => __('docs/sidebar.nav.layouts')],
        ['route' => 'docs.pages.index', 'match' => 'docs.pages.*', 'label' => __('docs/sidebar.nav.pages')],
        ['route' => 'docs.design-system.index', 'match' => 'docs.design-system.*', 'label' => __('docs/sidebar.nav.design_system')],
        ['route' => 'docs.typography.index', 'match' => 'docs.typography.*', 'label' => __('docs/sidebar.nav.typography')],
        ['route' => 'docs.appearance.index', 'match' => 'docs.appearance.*', 'label' => __('docs/sidebar.nav.appearance')],
        ['route' => 'docs.mcp.index', 'match' => 'docs.mcp.*', 'label' => __('docs/sidebar.nav.mcp')],
        ['route' => 'docs.shortcut.index', 'match' => 'docs.shortcut.*', 'label' => __('docs/sidebar.nav.shortcut')],
        ['route' => 'docs.sound.index', 'match' => 'docs.sound.*', 'label' => __('docs/sidebar.nav.sound')],
        ['route' => 'docs.motion.index', 'match' => 'docs.motion.*', 'label' => __('docs/sidebar.nav.motion')],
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
            __('docs/react.component_groups.display') => [
                ['route' => 'docs.react.badge.index', 'match' => 'docs.react.badge.index', 'label' => __('docs/react.nav.badge')],
                ['route' => 'docs.react.avatar.index', 'match' => 'docs.react.avatar.index', 'label' => __('docs/react.nav.avatar')],
                ['route' => 'docs.react.image.index', 'match' => 'docs.react.image.index', 'label' => __('docs/react.nav.image')],
                ['route' => 'docs.react.slider.index', 'match' => 'docs.react.slider.index', 'label' => __('docs/react.nav.slider')],
                ['route' => 'docs.react.skeleton.index', 'match' => 'docs.react.skeleton.index', 'label' => __('docs/react.nav.skeleton')],
                ['route' => 'docs.react.empty.index', 'match' => 'docs.react.empty.index', 'label' => __('docs/react.nav.empty')],
                ['route' => 'docs.react.list.index', 'match' => 'docs.react.list.index', 'label' => __('docs/react.nav.list')],
                ['route' => 'docs.react.table.index', 'match' => 'docs.react.table.index', 'label' => __('docs/react.nav.table')],
                ['route' => 'docs.react.datatable.index', 'match' => 'docs.react.datatable.index', 'label' => __('docs/react.nav.datatable')],
                ['route' => 'docs.react.pagination.index', 'match' => 'docs.react.pagination.index', 'label' => __('docs/react.nav.pagination')],
                ['route' => 'docs.react.stat.index', 'match' => 'docs.react.stat.index', 'label' => __('docs/react.nav.stat')],
                ['route' => 'docs.react.toc.index', 'match' => 'docs.react.toc.index', 'label' => __('docs/react.nav.toc')],
                ['route' => 'docs.react.show.index', 'match' => 'docs.react.show.index', 'label' => __('docs/react.nav.show')],
                ['route' => 'docs.react.todo.index', 'match' => 'docs.react.todo.index', 'label' => __('docs/react.nav.todo')],
                ['route' => 'docs.react.calendar.index', 'match' => 'docs.react.calendar.index', 'label' => __('docs/react.nav.calendar')],
                ['route' => 'docs.react.chat.index', 'match' => 'docs.react.chat.index', 'label' => __('docs/react.nav.chat')],
                ['route' => 'docs.react.clipboard.index', 'match' => 'docs.react.clipboard.index', 'label' => __('docs/react.nav.clipboard')],
                ['route' => 'docs.react.display.qrcode', 'match' => 'docs.react.display.qrcode', 'label' => __('docs/react.nav.qrcode')],
            ],
            __('docs/react.component_groups.input') => [
                ['route' => 'docs.react.form', 'match' => 'docs.react.form', 'label' => __('docs/react.nav.form')],
                ['route' => 'docs.react.input.index', 'match' => 'docs.react.input.index', 'label' => __('docs/react.nav.input')],
                ['route' => 'docs.react.input.otp', 'match' => 'docs.react.input.otp', 'label' => __('docs/react.nav.input-otp')],
                ['route' => 'docs.react.input.currency', 'match' => 'docs.react.input.currency', 'label' => __('docs/react.nav.input-currency')],
                ['route' => 'docs.react.input.number', 'match' => 'docs.react.input.number', 'label' => __('docs/react.nav.input-number')],
                ['route' => 'docs.react.input.phone', 'match' => 'docs.react.input.phone', 'label' => __('docs/react.nav.input-phone')],
                ['route' => 'docs.react.input.quantity', 'match' => 'docs.react.input.quantity', 'label' => __('docs/react.nav.input-quantity')],
                ['route' => 'docs.react.input.generate', 'match' => 'docs.react.input.generate', 'label' => __('docs/react.nav.input-generate')],
                ['route' => 'docs.react.input.multiple', 'match' => 'docs.react.input.multiple', 'label' => __('docs/react.nav.input-multiple')],
                ['route' => 'docs.react.input.file', 'match' => 'docs.react.input.file', 'label' => __('docs/react.nav.input-file')],
                ['route' => 'docs.react.textarea.index', 'match' => 'docs.react.textarea.index', 'label' => __('docs/react.nav.textarea')],
                ['route' => 'docs.react.select.index', 'match' => 'docs.react.select.index', 'label' => __('docs/react.nav.select')],
                ['route' => 'docs.react.checkbox.index', 'match' => 'docs.react.checkbox.index', 'label' => __('docs/react.nav.checkbox')],
                ['route' => 'docs.react.radio.index', 'match' => 'docs.react.radio.index', 'label' => __('docs/react.nav.radio')],
                ['route' => 'docs.react.switch.index', 'match' => 'docs.react.switch.index', 'label' => __('docs/react.nav.switch')],
                ['route' => 'docs.react.range.index', 'match' => 'docs.react.range.index', 'label' => __('docs/react.nav.range')],
                ['route' => 'docs.react.date-time.index', 'match' => 'docs.react.date-time.index', 'label' => __('docs/react.nav.date-time')],
                ['route' => 'docs.react.dynamic-form.index', 'match' => 'docs.react.dynamic-form.index', 'label' => __('docs/react.nav.dynamic-form')],
                ['route' => 'docs.react.editable.index', 'match' => 'docs.react.editable.index', 'label' => __('docs/react.nav.editable')],
                ['route' => 'docs.react.button.index', 'match' => 'docs.react.button.index', 'label' => __('docs/react.nav.button')],
                ['route' => 'docs.react.swipe.index', 'match' => 'docs.react.swipe.index', 'label' => __('docs/react.nav.swipe')],
            ],
            __('docs/react.component_groups.layout') => [
                ['route' => 'docs.react.card.index', 'match' => 'docs.react.card.index', 'label' => __('docs/react.nav.card')],
                ['route' => 'docs.react.separator.index', 'match' => 'docs.react.separator.index', 'label' => __('docs/react.nav.separator')],
                ['route' => 'docs.react.grid.index', 'match' => 'docs.react.grid.index', 'label' => __('docs/react.nav.grid')],
                ['route' => 'docs.react.grid-list.index', 'match' => 'docs.react.grid-list.index', 'label' => __('docs/react.nav.grid-list')],
                ['route' => 'docs.react.header.index', 'match' => 'docs.react.header.index', 'label' => __('docs/react.nav.header')],
                ['route' => 'docs.react.nav.index', 'match' => 'docs.react.nav.index', 'label' => __('docs/react.nav.nav')],
                ['route' => 'docs.react.breadcrumb.index', 'match' => 'docs.react.breadcrumb.index', 'label' => __('docs/react.nav.breadcrumb')],
                ['route' => 'docs.react.tabs.index', 'match' => 'docs.react.tabs.index', 'label' => __('docs/react.nav.tabs')],
                ['route' => 'docs.react.accordion.index', 'match' => 'docs.react.accordion.index', 'label' => __('docs/react.nav.accordion')],
                ['route' => 'docs.react.stepper.index', 'match' => 'docs.react.stepper.index', 'label' => __('docs/react.nav.stepper')],
            ],
            __('docs/react.component_groups.overlay') => [
                ['route' => 'docs.react.modal.index', 'match' => 'docs.react.modal.index', 'label' => __('docs/react.nav.modal')],
                ['route' => 'docs.react.sheet.index', 'match' => 'docs.react.sheet.index', 'label' => __('docs/react.nav.sheet')],
                ['route' => 'docs.react.dropdown.index', 'match' => 'docs.react.dropdown.index', 'label' => __('docs/react.nav.dropdown')],
                ['route' => 'docs.react.popover.index', 'match' => 'docs.react.popover.index', 'label' => __('docs/react.nav.popover')],
                ['route' => 'docs.react.tooltip.index', 'match' => 'docs.react.tooltip.index', 'label' => __('docs/react.nav.tooltip')],
                ['route' => 'docs.react.context.index', 'match' => 'docs.react.context.index', 'label' => __('docs/react.nav.context')],
                ['route' => 'docs.react.alert.index', 'match' => 'docs.react.alert.index', 'label' => __('docs/react.nav.alert')],
                ['route' => 'docs.react.toast.index', 'match' => 'docs.react.toast.index', 'label' => __('docs/react.nav.toast')],
            ],
            __('docs/react.component_groups.external') => [
                ['route' => 'docs.react.highlight.index', 'match' => 'docs.react.highlight.index', 'label' => __('docs/react.nav.highlight')],
                ['route' => 'docs.react.chart.index', 'match' => 'docs.react.chart.index', 'label' => __('docs/react.nav.chart')],
                ['route' => 'docs.react.document-editor.index', 'match' => 'docs.react.document-editor.index', 'label' => __('docs/react.nav.document-editor')],
            ],
        ]
        : [
            __('docs/sidebar.component_groups.display') => [
                ['route' => 'docs.badge.index', 'match' => 'docs.badge.*', 'label' => __('docs/sidebar.nav.badge')],
                ['route' => 'docs.avatar.index', 'match' => 'docs.avatar.*', 'label' => __('docs/sidebar.nav.avatar')],
                ['route' => 'docs.image.index', 'match' => 'docs.image.*', 'label' => __('docs/sidebar.nav.image')],
                ['route' => 'docs.slider.index', 'match' => 'docs.slider.*', 'label' => __('docs/sidebar.nav.slider')],
                ['route' => 'docs.skeleton.index', 'match' => 'docs.skeleton.*', 'label' => __('docs/sidebar.nav.skeleton')],
                ['route' => 'docs.empty.index', 'match' => 'docs.empty.*', 'label' => __('docs/sidebar.nav.empty')],
                ['route' => 'docs.list.index', 'match' => 'docs.list.*', 'label' => __('docs/sidebar.nav.list')],
                ['route' => 'docs.table.index', 'match' => 'docs.table.*', 'label' => __('docs/sidebar.nav.table')],
                ['route' => 'docs.datatable.index', 'match' => 'docs.datatable.*', 'label' => __('docs/sidebar.nav.datatable')],
                ['route' => 'docs.pagination.index', 'match' => 'docs.pagination.*', 'label' => __('docs/sidebar.nav.pagination')],
                ['route' => 'docs.stat.index', 'match' => 'docs.stat.*', 'label' => __('docs/sidebar.nav.stat')],
                ['route' => 'docs.toc.index', 'match' => 'docs.toc.*', 'label' => __('docs/sidebar.nav.toc')],
                ['route' => 'docs.show.index', 'match' => 'docs.show.*', 'label' => __('docs/sidebar.nav.show')],
                ['route' => 'docs.todo.index', 'match' => 'docs.todo.*', 'label' => __('docs/sidebar.nav.todo')],
                ['route' => 'docs.calendar.index', 'match' => 'docs.calendar.*', 'label' => __('docs/sidebar.nav.calendar')],
                ['route' => 'docs.chat.index', 'match' => 'docs.chat.*', 'label' => __('docs/sidebar.nav.chat')],
                ['route' => 'docs.clipboard.index', 'match' => 'docs.clipboard.*', 'label' => __('docs/sidebar.nav.clipboard')],
                ['route' => 'docs.display.qrcode', 'match' => 'docs.display.*', 'label' => __('docs/sidebar.nav.display.qrcode')],
            ],
            __('docs/sidebar.component_groups.input') => [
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
                ['route' => 'docs.select.index', 'match' => 'docs.select.*', 'label' => __('docs/sidebar.nav.select')],
                ['route' => 'docs.checkbox.index', 'match' => 'docs.checkbox.*', 'label' => __('docs/sidebar.nav.checkbox')],
                ['route' => 'docs.radio.index', 'match' => 'docs.radio.*', 'label' => __('docs/sidebar.nav.radio')],
                ['route' => 'docs.switch.index', 'match' => 'docs.switch.*', 'label' => __('docs/sidebar.nav.switch')],
                ['route' => 'docs.range.index', 'match' => 'docs.range.*', 'label' => __('docs/sidebar.nav.range')],
                ['route' => 'docs.date-time.index', 'match' => 'docs.date-time.*', 'label' => __('docs/sidebar.nav.date-time')],
                ['route' => 'docs.dynamic-form.index', 'match' => 'docs.dynamic-form.*', 'label' => __('docs/sidebar.nav.dynamic-form')],
                ['route' => 'docs.editable.index', 'match' => 'docs.editable.*', 'label' => __('docs/sidebar.nav.editable')],
                ['route' => 'docs.button.index', 'match' => 'docs.button.*', 'label' => __('docs/sidebar.nav.button')],
                ['route' => 'docs.swipe.index', 'match' => 'docs.swipe.*', 'label' => __('docs/sidebar.nav.swipe')],
            ],
            __('docs/sidebar.component_groups.layout') => [
                ['route' => 'docs.card.index', 'match' => 'docs.card.*', 'label' => __('docs/sidebar.nav.card')],
                ['route' => 'docs.separator.index', 'match' => 'docs.separator.*', 'label' => __('docs/sidebar.nav.separator')],
                ['route' => 'docs.grid.index', 'match' => 'docs.grid.*', 'label' => __('docs/sidebar.nav.grid')],
                ['route' => 'docs.grid-list.index', 'match' => 'docs.grid-list.*', 'label' => __('docs/sidebar.nav.grid-list')],
                ['route' => 'docs.header.index', 'match' => 'docs.header.*', 'label' => __('docs/sidebar.nav.header')],
                ['route' => 'docs.nav.index', 'match' => 'docs.nav.*', 'label' => __('docs/sidebar.nav.nav')],
                ['route' => 'docs.breadcrumb.index', 'match' => 'docs.breadcrumb.*', 'label' => __('docs/sidebar.nav.breadcrumb')],
                ['route' => 'docs.tabs.index', 'match' => 'docs.tabs.*', 'label' => __('docs/sidebar.nav.tabs')],
                ['route' => 'docs.accordion.index', 'match' => 'docs.accordion.*', 'label' => __('docs/sidebar.nav.accordion')],
                ['route' => 'docs.stepper.index', 'match' => 'docs.stepper.*', 'label' => __('docs/sidebar.nav.stepper')],
            ],
            __('docs/sidebar.component_groups.overlay') => [
                ['route' => 'docs.modal.index', 'match' => 'docs.modal.*', 'label' => __('docs/sidebar.nav.modal')],
                ['route' => 'docs.sheet.index', 'match' => 'docs.sheet.*', 'label' => __('docs/sidebar.nav.sheet')],
                ['route' => 'docs.dropdown.index', 'match' => 'docs.dropdown.*', 'label' => __('docs/sidebar.nav.dropdown')],
                ['route' => 'docs.popover.index', 'match' => 'docs.popover.*', 'label' => __('docs/sidebar.nav.popover')],
                ['route' => 'docs.tooltip.index', 'match' => 'docs.tooltip.*', 'label' => __('docs/sidebar.nav.tooltip')],
                ['route' => 'docs.context.index', 'match' => 'docs.context.*', 'label' => __('docs/sidebar.nav.context')],
                ['route' => 'docs.alert.index', 'match' => 'docs.alert.*', 'label' => __('docs/sidebar.nav.alert')],
                ['route' => 'docs.toast.index', 'match' => 'docs.toast.*', 'label' => __('docs/sidebar.nav.toast')],
            ],
            __('docs/sidebar.component_groups.external') => [
                ['route' => 'docs.editor.index', 'match' => 'docs.editor.*', 'label' => __('docs/sidebar.nav.editor')],
                ['route' => 'docs.document-editor.index', 'match' => 'docs.document-editor.*', 'label' => __('docs/sidebar.nav.document-editor')],
                ['route' => 'docs.filepond.index', 'match' => 'docs.filepond.*', 'label' => __('docs/sidebar.nav.filepond')],
                ['route' => 'docs.highlight.index', 'match' => ['docs.highlight.*', 'docs.highlightjs.*'], 'label' => __('docs/sidebar.nav.highlight') ?: __('docs/sidebar.nav.highlightjs')],
                ['route' => 'docs.chart.index', 'match' => 'docs.chart.*', 'label' => __('docs/sidebar.nav.chart')],
            ],
        ];

    $isGetStartedActive = $isReactDocs
        ? request()->routeIs('docs.react.index', 'docs.react.installation', 'docs.react.directories', 'docs.react.design_system', 'docs.react.typography', 'docs.react.theming', 'docs.react.layouts', 'docs.react.pages', 'docs.react.ai', 'docs.react.shortcut', 'docs.react.sound', 'docs.react.motion')
        : request()->routeIs('docs.index', 'docs.instalation.*', 'docs.directories.*', 'docs.layouts.*', 'docs.pages.*', 'docs.design-system.*', 'docs.typography.*', 'docs.appearance.*', 'docs.mcp.*', 'docs.shortcut.*', 'docs.sound.*', 'docs.motion.*');
    $isAuthActive = ! $isReactDocs && request()->routeIs('docs.auth.*');
    $isPagesActive = ! $isReactDocs && request()->routeIs('docs.dashboard.*', 'docs.settings.*');
    $isComponentsActive = $isReactDocs
        ? ! $isGetStartedActive
        : (! $isGetStartedActive && ! $isAuthActive && ! $isPagesActive && request()->routeIs('docs.*'));

    $topLinkClass = 'topbar-link inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium leading-tight no-underline transition-colors cursor-pointer text-header-foreground/75 hover:bg-nav-hover-bg hover:text-nav-hover-fg aria-[current=page]:bg-nav-active-bg aria-[current=page]:text-nav-active-fg aria-[current=page]:font-semibold aria-[current=page]:shadow-[inset_0_0_0_1px_color-mix(in_oklab,var(--border)_85%,transparent)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring';
    $subTriggerBaseClass = 'topbar-subtrigger topbar-submenu-trigger inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium leading-tight transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring';
    $subTriggerIdleClass = 'text-header-foreground/75 hover:bg-nav-hover-bg hover:text-nav-hover-fg';
    $subTriggerActiveClass = 'bg-nav-active-bg text-nav-active-fg font-semibold shadow-[inset_0_0_0_1px_color-mix(in_oklab,var(--border)_85%,transparent)]';
    $submenuClass = 'topbar-submenu fixed inset-auto m-0 z-60 hidden [&:popover-open]:grid [&.\:popover-open]:grid min-w-54 max-w-[min(46rem,calc(100dvw-2rem))] p-2 gap-0.5 list-none rounded-2xl bg-popover text-popover-foreground border border-border shadow-xl';
    $megamenuClass = 'topbar-submenu topbar-megamenu fixed inset-auto m-0 z-60 hidden [&:popover-open]:grid [&.\:popover-open]:grid min-w-[min(52rem,calc(100dvw-2rem))] max-w-[min(62rem,calc(100dvw-2rem))] p-2 rounded-2xl bg-popover text-popover-foreground border border-border shadow-xl';
    $subLinkClass = 'topbar-link flex w-full items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg text-[13px] font-medium no-underline transition-colors text-muted-foreground hover:bg-nav-hover-bg hover:text-nav-hover-fg aria-[current=page]:bg-nav-active-bg aria-[current=page]:text-nav-active-fg aria-[current=page]:font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring';
@endphp

<li>
    <a href="{{ route($isReactDocs ? 'docs.react.index' : 'docs.index') }}" wire:navigate class="{{ $topLinkClass }}" @if (request()->routeIs($isReactDocs ? 'docs.react.index' : 'docs.index')) aria-current="page" @endif>
        {{ __('docs/sidebar.nav.docs') }}
    </a>
</li>

<li>
    <a href="{{ route($isReactDocs ? 'docs.index' : 'docs.react.index') }}" class="{{ $topLinkClass }}">
        {{ $isReactDocs ? __('docs/sidebar.stack.blade') : __('docs/sidebar.stack.react') }}
    </a>
</li>

@php $getStartedActive = $isGetStartedActive && ! request()->routeIs('docs.index'); @endphp
<li class="topbar-dropdown {{ $getStartedActive ? 'is-active' : '' }}">
    <button
        type="button"
        class="{{ $subTriggerBaseClass }} {{ $getStartedActive ? $subTriggerActiveClass : $subTriggerIdleClass }}"
        popovertarget="topbar-sub-get-started"
        aria-expanded="false"
        aria-controls="topbar-sub-get-started"
    >
        <span>{{ $titleCase(__('docs/sidebar.groups.get_started')) }}</span>
        <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m6 9 6 6 6-6" />
        </svg>
    </button>
    <ul id="topbar-sub-get-started" class="{{ $submenuClass }}">
        @foreach ($getStartedItems as $item)
            <li>
                <a href="{{ route($item['route']) }}" wire:navigate class="{{ $subLinkClass }}" @if (request()->routeIs($item['match'])) aria-current="page" @endif>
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
        class="{{ $subTriggerBaseClass }} {{ $isAuthActive ? $subTriggerActiveClass : $subTriggerIdleClass }}"
        popovertarget="topbar-sub-auth"
        aria-expanded="false"
        aria-controls="topbar-sub-auth"
    >
        <span>{{ __('docs/sidebar.nav.auth.group') }}</span>
        <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m6 9 6 6 6-6" />
        </svg>
    </button>
    <ul id="topbar-sub-auth" class="{{ $submenuClass }}">
        @foreach ($authItems as $item)
            <li>
                <a href="{{ route($item['route']) }}" wire:navigate class="{{ $subLinkClass }}" @if (request()->routeIs($item['match'])) aria-current="page" @endif>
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
        class="{{ $subTriggerBaseClass }} {{ $isComponentsActive ? $subTriggerActiveClass : $subTriggerIdleClass }}"
        popovertarget="topbar-sub-components"
        aria-expanded="false"
        aria-controls="topbar-sub-components"
    >
        <span>{{ $titleCase(__('docs/sidebar.groups.components')) }}</span>
        <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m6 9 6 6 6-6" />
        </svg>
    </button>
    <div id="topbar-sub-components" class="{{ $megamenuClass }}">
        <div class="topbar-submenu-scroll max-h-[min(30rem,calc(100dvh-6rem))] overflow-y-auto overflow-x-hidden overscroll-contain p-0.5 scrollbar">
            <div class="topbar-megamenu-grid grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 items-start">
                @foreach ($componentColumns as $heading => $items)
                    <div class="topbar-submenu-section flex flex-col gap-0.5 min-w-0">
                        <div class="topbar-submenu-heading px-2.5 pt-1.5 pb-1 text-[11px] font-semibold tracking-wider uppercase text-muted-foreground">{{ $heading }}</div>
                        @foreach ($items as $item)
                            <a href="{{ route($item['route']) }}" wire:navigate class="{{ $subLinkClass }}" @if (request()->routeIs(...(array) $item['match'])) aria-current="page" @endif>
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
        class="{{ $subTriggerBaseClass }} {{ $isPagesActive ? $subTriggerActiveClass : $subTriggerIdleClass }}"
        popovertarget="topbar-sub-pages"
        aria-expanded="false"
        aria-controls="topbar-sub-pages"
    >
        <span>{{ $titleCase(__('docs/sidebar.groups.pages')) }}</span>
        <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m6 9 6 6 6-6" />
        </svg>
    </button>
    <ul id="topbar-sub-pages" class="{{ $submenuClass }}">
        <li>
            <a href="{{ route('docs.dashboard.show', 'index') }}" wire:navigate class="{{ $subLinkClass }}" @if (request()->routeIs('docs.dashboard.*')) aria-current="page" @endif>
                {{ __('docs/sidebar.groups.dashboard') }}
            </a>
        </li>
        <li>
            <a href="{{ route('docs.settings.index') }}" wire:navigate class="{{ $subLinkClass }}" @if (request()->routeIs('docs.settings.*')) aria-current="page" @endif>
                {{ __('docs/page/settings/index.breadcrumb.settings') }}
            </a>
        </li>
    </ul>
</li>
@endif
