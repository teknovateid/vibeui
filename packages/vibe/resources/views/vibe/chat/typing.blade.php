@blaze

@aware([
    'align' => 'split',
])

@props([
    'position' => 'start', // start | end | left | right | incoming | outgoing
    'variant' => 'secondary',
    'avatar' => null,
    'avatarSize' => 'sm',
    'showAvatar' => true,
    'name' => null,
    'label' => null,
    'tail' => true,
    'wrapperClass' => null,
    'locale' => null,
])

@php
    $resolvedLocale = $locale ?: app()->getLocale();
    $rawI18n = trans('vibe/chat', [], $resolvedLocale);
    if (!is_array($rawI18n)) {
        $rawI18n = trans('vibe::vibe/chat', [], $resolvedLocale);
    }
    $i18n = is_array($rawI18n) ? $rawI18n : [];

    $normalizedPosition = in_array($position, ['end', 'right', 'outgoing'], true) ? 'end' : 'start';
    $rowPositionClass = $normalizedPosition === 'end' ? 'vibe-chat-row-end' : 'vibe-chat-row-start';

    $variantClasses = match ($variant) {
        'primary' => 'bg-primary text-primary-foreground shadow-2xs',
        'soft' => 'bg-primary/10 text-foreground border border-primary/20',
        'bordered' => 'bg-background text-foreground border border-border',
        default => 'bg-secondary text-secondary-foreground border border-border/50',
    };

    $tailClass = $tail ? 'vibe-chat-bubble-tail' : '';
    $radiusClasses = $tail
        ? ($align === 'right' || ($align !== 'left' && $normalizedPosition === 'end')
            ? 'rounded-2xl rounded-tr-xs'
            : 'rounded-2xl rounded-tl-xs')
        : 'rounded-2xl';
    $wrapperAttrBag = new \Illuminate\View\ComponentAttributeBag($wrapperClass ? ['class' => $wrapperClass] : []);
    $avatarCfg = is_array($avatar) ? $avatar : ($avatar ? ['src' => (string) $avatar] : []);
    $avatarSrc = $avatarCfg['src'] ?? null;
    $avatarName = $avatarCfg['name'] ?? $name;
    $avatarInitials = $avatarCfg['initials'] ?? null;
    $avatarIndicator = $avatarCfg['indicator'] ?? null;
    $avatarColor = $avatarCfg['color'] ?? 'auto';
    $shouldRenderAvatar = $showAvatar && ($avatarSrc || $avatarName || $avatarInitials);

    $resolvedAria = $label
        ?? ($name
            ? str_replace(':name', (string) $name, $i18n['typing_named'] ?? ':name is typing...')
            : ($i18n['typing'] ?? 'Typing...'));
@endphp

<div
    role="status"
    aria-label="{{ $resolvedAria }}"
    {{ $attributes->except(['class']) }}
    {{ $wrapperAttrBag->twMerge(['class' => "vibe-chat-row {$rowPositionClass} vibe-chat-typing flex items-start gap-2.5 w-full"]) }}
>
    @if ($shouldRenderAvatar)
        <div class="vibe-chat-avatar shrink-0 mt-0.5">
            <vibe:avatar
                :src="$avatarSrc"
                :name="$avatarName"
                :initials="$avatarInitials"
                :size="$avatarSize"
                :indicator="$avatarIndicator"
                :color="$avatarColor"
            />
        </div>
    @endif

    <div class="vibe-chat-col flex flex-col gap-1 min-w-0">
        @if ($name)
            <span class="px-1 text-xs font-semibold text-foreground">{{ $name }}</span>
        @endif

        <div {{ $attributes->only(['class'])->twMerge(['class' => trim("vibe-chat-bubble px-3.5 py-3 inline-flex items-center gap-1.5 {$radiusClasses} {$variantClasses} {$tailClass}")]) }}>
            <span class="vibe-chat-typing-dot size-1.5 rounded-full bg-current opacity-60" aria-hidden="true"></span>
            <span class="vibe-chat-typing-dot size-1.5 rounded-full bg-current opacity-60" aria-hidden="true"></span>
            <span class="vibe-chat-typing-dot size-1.5 rounded-full bg-current opacity-60" aria-hidden="true"></span>
            @if ($label)
                <span class="ml-1.5 text-xs text-muted-foreground">{{ $label }}</span>
            @endif
        </div>
    </div>
</div>
