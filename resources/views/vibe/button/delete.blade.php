@blaze()

@props([
    'variant' => 'ghost',
    'size' => 'md',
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
])

@php
    $title = $title ?? __('vibe/button.delete_title');
    $message = $message ?? __('vibe/button.delete_message');
    $confirmText = $confirmText ?? __('vibe/button.delete_confirm');
    $cancelText = $cancelText ?? __('vibe/button.delete_cancel');
    $wireClick = $attributes->wire('click')->value();
    $buttonAttributes = $attributes->whereDoesntStartWith('wire:click');
    $isGhost = $variant === 'ghost';
    $hasSlotContent = $slot->isNotEmpty() && trim((string) $slot) !== '';
    $resolvedSize = (! $hasSlotContent && in_array($size, ['xs', 'sm', 'md', 'lg', 'xl'], true))
        ? "icon-{$size}"
        : $size;
    $iconSizeClass = match ($resolvedSize) {
        'icon-xs', 'icon-sm' => 'size-3.5',
        'icon-lg', 'icon-xl', 'icon-2xl', '10', 'icon-10', '12', 'icon-12' => 'size-5',
        default => 'size-4',
    };

    $encodeAttr = static function ($val): ?string {
        if ($val instanceof \Illuminate\Contracts\Support\Arrayable) {
            $val = $val->toArray();
        }
        if (empty($val)) {
            return null;
        }
        return is_string($val) ? $val : json_encode($val);
    };

    $defaultClasses = match ($variant) {
        'ghost' => 'vibe-button-delete text-destructive/80 hover:text-destructive hover:bg-destructive/30',
        'outline' => 'vibe-button-delete border-destructive/30 text-destructive hover:bg-destructive/10',
        'destructive', 'danger' => 'vibe-button-delete',
        default => 'vibe-button-delete text-destructive/80 hover:text-destructive hover:bg-destructive/30',
    };

    $callbackJs = match (true) {
        !empty($url) => "window.vibeSubmitDelete(\$el.getAttribute('vibe:url') || '', \$el)",
        !empty($wireClick) => str_contains($wireClick, '(') ? "\$wire.{$wireClick}" : "\$wire.{$wireClick}()",
        !empty($action) => $action,
        default => "\$el.closest('form')?.submit()",
    };

    $mergedData = [
        'class' => $defaultClasses,
        'title' => $title,
        'vibe:url' => $url,
        'vibe:confirm:title' => $title,
        'vibe:confirm:message' => $message,
        'vibe:confirm:text' => $confirmText,
        'vibe:confirm:cancel' => $cancelText,
        'x-on:click.stop' => "vibeConfirmDelete(\$el, () => { {$callbackJs} })",
    ];
    if (! $hasSlotContent && ! $attributes->has('aria-label')) {
        $mergedData['aria-label'] = $title;
    }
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

    $mergedAttributes = $buttonAttributes->merge($mergedData);
@endphp

<vibe:button :variant="$variant" :size="$resolvedSize" :attributes="$mergedAttributes">
    @if ($hasSlotContent)
        {{ $slot }}
    @else
        <svg class="{{ $iconSizeClass }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9.17 4a3.001 3.001 0 0 1 5.66 0M20.5 6H3.5m15.333 2.5l-.46 6.899c-.177 2.655-.265 3.983-1.13 4.792C16.378 21 15.047 21 12.387 21h-.774c-2.66 0-3.991 0-4.856-.809-.865-.809-.953-2.137-1.13-4.792L5.167 8.5M9.5 11l.5 5m4.5-5l-.5 5" />
        </svg>
    @endif
</vibe:button>

@pushOnce('head', 'vibe-confirm-delete-handler')
    <script>
        if (typeof window.vibeSubmitDelete === 'undefined') {
            window.vibeSubmitDelete = function(url, triggerEl) {
                if (window.VibeCore && typeof window.VibeCore.submitDeleteRequest === 'function') {
                    return window.VibeCore.submitDeleteRequest(url, triggerEl);
                }
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = url;
                var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                var tokenInput = document.createElement('input');
                tokenInput.type = 'hidden';
                tokenInput.name = '_token';
                tokenInput.value = token;
                var methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.replaceChildren(tokenInput, methodInput);
                document.body.appendChild(form);
                form.submit();
            };
        }

        if (typeof window.vibeConfirmDelete === 'undefined') {
            window.vibeConfirmDelete = function(target, callback) {
                var options = {};
                var cb = callback;

                if (target instanceof Element) {
                    options = {
                        title: target.getAttribute('vibe:confirm:title'),
                        message: target.getAttribute('vibe:confirm:message'),
                        confirmText: target.getAttribute('vibe:confirm:text'),
                        cancelText: target.getAttribute('vibe:confirm:cancel'),
                        url: target.getAttribute('vibe:url')
                    };
                } else if (typeof target === 'object' && target !== null) {
                    options = target;
                    cb = callback || target.callback;
                }

                if (!cb && options.url) {
                    cb = function() {
                        window.vibeSubmitDelete(options.url);
                    };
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
