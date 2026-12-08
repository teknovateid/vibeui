@php
    $isReactDocs = request()->routeIs('docs.react.*');
@endphp

<div class="px-1.5 pb-1 minified:hidden">
    <vibe:button.group variant="surface" class="w-full grid grid-cols-2 rounded-lg p-0.5 text-xs font-medium" aria-label="{{ __('docs/sidebar.stack.label') }}">
        <vibe:button
            variant="plain"
            size="none"
            :navigate="false"
            href="{{ route('docs.index') }}"
            @class([
                'justify-center rounded-md px-2.5 py-1.5 text-xs transition-colors',
                'bg-card text-foreground shadow-2xs ring-1 ring-border/70 font-semibold' => ! $isReactDocs,
                'text-muted-foreground hover:text-foreground' => $isReactDocs,
            ])
            :aria-current="! $isReactDocs ? 'true' : null"
        >
            {{ __('docs/sidebar.stack.livewire') }}
        </vibe:button>
        <vibe:button
            variant="plain"
            size="none"
            :navigate="false"
            href="{{ route('docs.react.index') }}"
            @class([
                'justify-center rounded-md px-2.5 py-1.5 text-xs transition-colors',
                'bg-card text-foreground shadow-2xs ring-1 ring-border/70 font-semibold' => $isReactDocs,
                'text-muted-foreground hover:text-foreground' => ! $isReactDocs,
            ])
            :aria-current="$isReactDocs ? 'true' : null"
        >
            {{ __('docs/sidebar.stack.react') }}
        </vibe:button>
    </vibe:button.group>
</div>
