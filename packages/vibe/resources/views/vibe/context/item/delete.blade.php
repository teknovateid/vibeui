@blaze()

@props([
    'variant' => 'ghost',
    'title' => null,
    'message' => null,
    'confirmText' => null,
    'cancelText' => null,
    'action' => null,
    'url' => null,
    'ajax' => false,
    'method' => 'DELETE',
    'headers' => [],
    'params' => [],
    'credentials' => null,
    'beforeRequest' => null,
    'request' => [],
    'onSuccess' => null,
    'onError' => null,
    'label' => null,
    'closeOnClick' => true,
])

@php
    $closeOnClick = filter_var($closeOnClick, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? true;
    $title = $title ?? __('vibe/context.delete_title');
    $message = $message ?? __('vibe/context.delete_message');
    $confirmText = $confirmText ?? __('vibe/context.delete_confirm');
    $cancelText = $cancelText ?? __('vibe/context.delete_cancel');

    $wireClick = $attributes->wire('click')->value();
    $itemAttributes = $attributes->whereDoesntStartWith('wire:click');
    $encodeAttr = static function ($val): ?string {
        if ($val instanceof \Illuminate\Contracts\Support\Arrayable) {
            $val = $val->toArray();
        }
        if (empty($val)) {
            return null;
        }
        return is_string($val) ? $val : json_encode($val);
    };

    $isApiDelete = !empty($url) && (
        $ajax
        || !empty($headers)
        || !empty($params)
        || !empty($credentials)
        || !empty($beforeRequest)
        || !empty($request)
    );
    $formId = (!empty($url) && !$isApiDelete) ? 'ctx-delete-form-' . uniqid() : null;

    // Build the JS callback matching vibe:button.delete
    $callbackJs = match (true) {
        !empty($wireClick) => str_contains($wireClick, '(') ? "\$wire.{$wireClick}" : "\$wire.{$wireClick}()",
        !empty($action)    => $action,
        $isApiDelete       => "(window.VibeCore?.submitDeleteRequest || window.vibeSubmitDelete)?.(\$el.getAttribute('vibe:url') || '', \$el)",
        !empty($url)       => "document.getElementById(" . \Illuminate\Support\Js::from($formId) . ")?.submit()",
        default            => "\$el.closest('form')?.submit()",
    };

    $defaultClasses = match ($variant) {
        'ghost' => 'text-destructive hover:text-destructive hover:bg-destructive/15 dark:hover:bg-destructive/25 focus-visible:bg-destructive/15 focus-visible:text-destructive active:bg-destructive/25',
        'outline' => 'border border-destructive/30 text-destructive hover:bg-destructive/10 focus-visible:bg-destructive/10 focus-visible:text-destructive',
        default => 'text-destructive hover:text-destructive hover:bg-destructive/15 dark:hover:bg-destructive/25 focus-visible:bg-destructive/15 focus-visible:text-destructive active:bg-destructive/25',
    };

    $itemClasses = "vibe-context-item vibe-context-delete w-full justify-start font-normal px-3 py-1.5 text-sm rounded-md transition-colors {$defaultClasses}";

    $mergedData = [
        'type' => 'button',
        'role' => 'menuitem',
        'tabindex' => '-1',
        'vibe:confirm:title' => $title,
        'vibe:confirm:message' => $message,
        'vibe:confirm:text' => $confirmText,
        'vibe:confirm:cancel' => $cancelText,
        'vibe:context:close-on-click' => $closeOnClick ? 'true' : 'false',
        'x-on:click.stop' => "vibeConfirmDelete(\$el, () => { {$callbackJs} })",
        'class' => $itemClasses,
    ];
    if (!empty($url)) $mergedData['vibe:url'] = $url;
    if ($ajax) $mergedData['vibe:ajax'] = 'true';
    if (!empty($method) && strtoupper((string) $method) !== 'DELETE') $mergedData['vibe:method'] = strtoupper((string) $method);
    foreach ([
        'vibe:headers' => $encodeAttr($headers),
        'vibe:params' => $encodeAttr($params),
        'vibe:credentials' => $credentials ? (string) $credentials : null,
        'vibe:before-request' => $beforeRequest ? (string) $beforeRequest : null,
        'vibe:request' => $encodeAttr($request),
        'vibe:on-success' => $onSuccess ? (string) $onSuccess : null,
        'vibe:on-error' => $onError ? (string) $onError : null,
    ] as $attrKey => $attrVal) {
        if ($attrVal !== null) {
            $mergedData[$attrKey] = $attrVal;
        }
    }

    $mergedAttributes = $itemAttributes->merge($mergedData);
@endphp

<vibe:button :variant="$variant" :attributes="$mergedAttributes">
    <svg class="size-4 mr-2 shrink-0 text-destructive" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M9.17 4a3.001 3.001 0 0 1 5.66 0M20.5 6H3.5m15.333 2.5l-.46 6.899c-.177 2.655-.265 3.983-1.13 4.792C16.378 21 15.047 21 12.387 21h-.774c-2.66 0-3.991 0-4.856-.809-.865-.809-.953-2.137-1.13-4.792L5.167 8.5M9.5 11l.5 5m4.5-5l-.5 5" />
    </svg>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @elseif ($label)
        {{ $label }}
    @elseif ($title && $title !== __('vibe/context.delete_title') && $title !== __('vibe/button.delete_title'))
        {{ $title }}
    @else
        {{ __('vibe/context.delete') }}
    @endif
</vibe:button>

@if ($url && !$isApiDelete)
    <form id="{{ $formId }}" action="{{ $url }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
@endif

@pushOnce('head', 'vibe-confirm-delete-handler')
    <script>
        if (typeof window.vibeConfirmDelete === 'undefined') {
            window.vibeConfirmDelete = function(target, callback) {
                var options = {};
                var cb = callback;

                if (target instanceof Element) {
                    options = {
                        title: target.getAttribute('vibe:confirm:title'),
                        message: target.getAttribute('vibe:confirm:message'),
                        confirmText: target.getAttribute('vibe:confirm:text'),
                        cancelText: target.getAttribute('vibe:confirm:cancel')
                    };
                } else if (typeof target === 'object' && target !== null) {
                    options = target;
                    cb = callback || target.callback;
                }

                var safeCb = function() {
                    if (typeof cb === 'function') {
                        try {
                            var res = cb();
                            if (res && typeof res.catch === 'function') {
                                res.catch(function(e) {
                                    console.error('Error executing delete action promise:', e);
                                });
                            }
                        } catch (e) {
                            console.error('Error executing delete action:', e);
                        }
                    }
                };

                if (typeof vibeAlert !== 'undefined') {
                    vibeAlert({
                        type: 'confirm',
                        title: options.title,
                        message: options.message,
                        confirmButton: {
                            text: options.confirmText,
                            class: 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
                            action: safeCb
                        },
                        closeButton: {
                            text: options.cancelText
                        }
                    });
                } else if (confirm(options.message)) {
                    safeCb();
                }
            };
        }
    </script>
@endPushOnce
