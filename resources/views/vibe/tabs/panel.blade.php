@blaze(fold: true)

@props([
    'name',
    'lazy' => false,
])

<div 
    role="tabpanel"
    x-bind:id="tabId + '-panel-' + @js($name)"
    x-bind:aria-labelledby="tabId + '-tab-' + @js($name)"
    x-show="activeTab === @js($name)"
    x-cloak
    @beforematch="if (activeTab !== @js($name)) activeTab = @js($name)"
    :tabindex="activeTab === @js($name) ? '0' : null"
    {{ $attributes->twMerge([
        'class' => 'vibe-tabs-panel w-full focus:outline-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring/50 rounded-md'
    ]) }}
    :class="{
        'flex-1 min-w-0': layout === 'cols' || variant === 'sidebar'
    }"
>
    @if ($lazy)
        <template x-if="activeTab === @js($name)">
            <div>{{ $slot }}</div>
        </template>
    @else
        {{ $slot }}
    @endif
</div>
