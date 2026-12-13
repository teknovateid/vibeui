@blaze
<nav
    aria-label="{{ __('vibe/stepper.progress') }}"
    {{ $attributes->twMerge([
        'class' => 'vibe-stepper-header w-full'
    ]) }}
>
    <ol
        role="tablist"
        :aria-orientation="orientation"
        @keydown.right.prevent="if (orientation === 'horizontal') focusStepByOffset($event, 1)"
        @keydown.left.prevent="if (orientation === 'horizontal') focusStepByOffset($event, -1)"
        @keydown.down.prevent="if (orientation === 'vertical') focusStepByOffset($event, 1)"
        @keydown.up.prevent="if (orientation === 'vertical') focusStepByOffset($event, -1)"
        @keydown.home.prevent="focusEdgeStep('first')"
        @keydown.end.prevent="focusEdgeStep('last')"
        class="vibe-stepper-list transition-all duration-200"
        :class="headerListClasses()"
    >
        {{ $slot }}
    </ol>
</nav>
