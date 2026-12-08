@php
    $tree = <<<'TEXT'
laravel-rust-app/
├── src/
│   ├── controllers/                 # Axum handlers returning Inertia props & JSON errors
│   └── main.rs                      # Router, session/CSRF & Inertia SSR server setup
├── resources/
│   ├── views/
│   │   └── app.html                 # Tera root shell (<meta name="color-scheme"> + dark script)
│   ├── css/
│   │   ├── app.css                  # @import "tailwindcss"; + @import "vibeui/styles.css";
│   │   └── vibe/                    # Optional copied tokens when using `npx vibeui init`
│   │       ├── index.css
│   │       ├── app.css              # OKLCH light/dark palette tokens & radius scale
│   │       ├── vibe.css             # Core .vibe-* component rules & .vibe-prose
│   │       ├── dialog-top-layer.css # <dialog> & [popover] Top-Layer entry/exit transitions
│   │       ├── slider.css           # Native range & carousel scroll-snap utility rules
│   │       └── animation.css        # Keyframes (vibe-pop, vibe-shake, vibe-pulse, vibe-wobble)
│   └── js/
│       ├── app.tsx                  # Inertia root wrapped in <ToastProvider> + <AlertProvider>
│       ├── components/
│       │   └── vibe/                # Editable local TSX files copied via `npx vibeui add`
│       │       ├── lib/
│       │       │   ├── cn.ts
│       │       │   ├── chart-theme.ts
│       │       │   ├── number-format.ts
│       │       │   └── qrcode-engine.ts
│       │       ├── hooks/
│       │       │   ├── useVibeTheme.ts
│       │       │   ├── useVibeShortcut.ts
│       │       │   └── useDialogController.ts
│       │       ├── layouts/
│       │       │   ├── SidebarLayout.tsx
│       │       │   └── TopbarLayout.tsx
│       │       └── components/      # Button, Input, Select, Modal, Sheet, Table, etc.
│       └── pages/                   # Inertia TSX pages importing from 'vibeui' or '@/components/vibe'
└── package.json                     # npm dependencies (vibeui, clsx, tailwind-merge)
TEXT;
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.directories.title')"
    :description="__('docs/react.pages.directories.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.directories'), 'url' => route('docs.react.directories')],
    ]"
    currentRoute="docs.react.directories"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.directories.title')"
        :description="__('docs/react.pages.directories.description')"
    >
        <div class="flex flex-wrap gap-1.5">
            @foreach (['resources/views/app.html', 'resources/css/app.css', 'resources/js/app.tsx', 'npx vibeui add'] as $tag)
                <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $tag }}</vibe:badge>
            @endforeach
        </div>
    </x-docs.ui.hero>

    <x-docs.ui.section
        id="project-tree"
        :title="__('docs/react.pages.directories.tree_title')"
        :description="__('docs/react.pages.directories.tree_desc')"
    >
        <vibe:highlight language="plaintext" title="laravel-rust-app/" :lineNumbers="true" :code="$tree" />
    </x-docs.ui.section>

    <x-docs.ui.section
        id="import-modes"
        :title="__('docs/react.pages.directories.modes_title')"
        :description="__('docs/react.pages.directories.modes_desc')"
        divider
    >
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <vibe:card>
                <vibe:card.header>
                    <vibe:card.title class="text-base">{{ __('docs/react.pages.directories.npm_title') }}</vibe:card.title>
                </vibe:card.header>
                <vibe:card.content class="text-xs text-muted-foreground leading-relaxed space-y-2">
                    <p>{{ __('docs/react.pages.directories.npm_desc') }}</p>
                    <code class="block rounded-lg bg-muted p-2.5 font-mono text-foreground">import { Button, Input, Modal } from 'vibeui';</code>
                </vibe:card.content>
            </vibe:card>

            <vibe:card>
                <vibe:card.header>
                    <vibe:card.title class="text-base">{{ __('docs/react.pages.directories.cli_title') }}</vibe:card.title>
                </vibe:card.header>
                <vibe:card.content class="text-xs text-muted-foreground leading-relaxed space-y-2">
                    <p>{{ __('docs/react.pages.directories.cli_desc') }}</p>
                    <code class="block rounded-lg bg-muted p-2.5 font-mono text-foreground">npx vibeui init && npx vibeui add button modal</code>
                </vibe:card.content>
            </vibe:card>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
