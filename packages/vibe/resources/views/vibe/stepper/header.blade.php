@blaze
<nav
    aria-label="{{ __('vibe/stepper.progress') }}"
    {{ $attributes->twMerge([
        'class' => 'stepper-header w-full'
    ]) }}
>
    <ol
        role="tablist"
        class="stepper-list transition-all duration-200"
        :class="headerListClasses()"
    >
        {{ $slot }}
    </ol>
</nav>
