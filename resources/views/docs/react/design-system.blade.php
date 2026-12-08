@php
    $palette = [
        ['name' => 'primary', 'bg' => 'bg-primary', 'text' => 'text-primary-foreground', 'token' => '--primary', 'value' => '#18181b / #fafafa (dark)', 'role' => __('docs/design-system.sections.tokens.palette.primary.role')],
        ['name' => 'secondary', 'bg' => 'bg-secondary', 'text' => 'text-secondary-foreground', 'token' => '--secondary', 'value' => '#f4f4f5 / #27272a (dark)', 'role' => __('docs/design-system.sections.tokens.palette.secondary.role')],
        ['name' => 'success', 'bg' => 'bg-success', 'text' => 'text-success-foreground', 'token' => '--success', 'value' => '#10b981', 'role' => __('docs/design-system.sections.tokens.palette.success.role')],
        ['name' => 'warning', 'bg' => 'bg-warning', 'text' => 'text-warning-foreground', 'token' => '--warning', 'value' => '#f59e0b', 'role' => __('docs/design-system.sections.tokens.palette.warning.role')],
        ['name' => 'destructive', 'bg' => 'bg-destructive', 'text' => 'text-destructive-foreground', 'token' => '--destructive', 'value' => '#ef4444', 'role' => __('docs/design-system.sections.tokens.palette.destructive.role')],
        ['name' => 'info', 'bg' => 'bg-info', 'text' => 'text-info-foreground', 'token' => '--info', 'value' => '#0ea5e9', 'role' => __('docs/design-system.sections.tokens.palette.info.role')],
        ['name' => 'muted', 'bg' => 'bg-muted', 'text' => 'text-muted-foreground', 'token' => '--muted', 'value' => '#f4f4f5 / #1f1f23 (dark)', 'role' => __('docs/design-system.sections.tokens.palette.muted.role')],
    ];

    $overrideCss = <<<'CSS'
@import "tailwindcss";
@import "vibeui/styles.css";

:root,
.canvas-theme-light {
  --primary: oklch(0.55 0.22 260);
  --primary-foreground: oklch(0.99 0 0);
  --ring: var(--primary);
  --radius: 0.625rem;
}

.dark,
.canvas-theme-dark {
  --primary: oklch(0.72 0.18 260);
  --primary-foreground: oklch(0.14 0.02 260);
}
CSS;
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.design_system.title')"
    :description="__('docs/react.pages.design_system.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.design_system'), 'url' => route('docs.react.design_system')],
    ]"
    currentRoute="docs.react.design_system"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.design_system.title')"
        :description="__('docs/react.pages.design_system.description')"
    >
        <div class="flex flex-wrap gap-1.5">
            @foreach (['--primary', '--secondary', '--success', '--warning', '--destructive', '--info', '--radius', 'vibeui/styles.css'] as $t)
                <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $t }}</vibe:badge>
            @endforeach
        </div>
    </x-docs.ui.hero>

    <x-docs.ui.section
        id="palette-tokens"
        :title="__('docs/design-system.sections.tokens.title')"
        :description="__('docs/design-system.sections.tokens.desc')"
    >
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
            @foreach ($palette as $color)
                <vibe:card class="overflow-hidden p-0!">
                    <div class="{{ $color['bg'] }} {{ $color['text'] }} px-4 py-5 flex flex-col gap-1">
                        <span class="text-xs font-mono font-bold opacity-80">{{ $color['token'] }}</span>
                        <span class="text-base font-semibold capitalize">{{ $color['name'] }}</span>
                    </div>
                    <div class="px-3 py-2.5 space-y-0.5">
                        <p class="text-[11px] text-muted-foreground font-mono truncate">{{ $color['value'] }}</p>
                        <p class="text-[11px] text-muted-foreground/70">{{ $color['role'] }}</p>
                    </div>
                </vibe:card>
            @endforeach
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section
        id="custom-tokens"
        :title="__('docs/react.pages.design_system.override_title')"
        :description="__('docs/react.pages.design_system.override_desc')"
        divider
    >
        <vibe:highlight language="css" title="resources/css/app.css" :lineNumbers="true" :code="$overrideCss" />
    </x-docs.ui.section>
</x-docs.ui.page>
