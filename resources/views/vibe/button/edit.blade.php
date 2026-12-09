@blaze()

@props([
    'variant' => 'ghost',
    'size' => 'md',
    'href' => null,
    'url' => null,
    'method' => 'GET',
    'headers' => [],
    'params' => [],
    'credentials' => null,
    'beforeRequest' => null,
    'request' => [],
    'target' => null,
    'action' => null,
    'data' => null,
    'onSuccess' => null,
    'onError' => null,
    'resetErrors' => true,
    'title' => null,
])

@php
    $title = $title ?? __('vibe/button.edit_title');
    $hasSlotContent = $slot->isNotEmpty() && trim((string) $slot) !== '';
    $resolvedSize = (! $hasSlotContent && in_array($size, ['xs', 'sm', 'md', 'lg', 'xl'], true))
        ? "icon-{$size}"
        : $size;
    $iconSizeClass = match ($resolvedSize) {
        'icon-xs', 'icon-sm' => 'size-3.5',
        'icon-lg', 'icon-xl', 'icon-2xl', '10', 'icon-10', '12', 'icon-12' => 'size-5',
        default => 'size-4',
    };
    $wireClick = $attributes->wire('click')->value();
    $customClick = trim((string) (
        $attributes->whereStartsWith('x-on:click')->first()
        ?? $attributes->whereStartsWith('@click')->first()
        ?? ''
    ), "; \t\n\r");
    $buttonAttributes = $attributes->whereDoesntStartWith(['wire:click', 'x-on:click', '@click']);

    $hasTarget = !empty($target);
    $hasUrl = !empty($url);
    $hasData = !empty($data);
    $hasHref = !empty($href);
    $hasWireClick = !empty($wireClick);

    // Build trigger JS expression
    $wirePart = '';
    if ($hasWireClick) {
        $cleanWire = rtrim(trim((string) $wireClick), ';');
        if (!str_starts_with($cleanWire, '$wire.') && !str_starts_with($cleanWire, 'Livewire.')) {
            if (str_contains($cleanWire, '(') || str_ends_with($cleanWire, ')')) {
                $cleanWire = "\$wire.{$cleanWire}";
            } else {
                $cleanWire = "\$wire.{$cleanWire}()";
            }
        }
        $wirePart = "{$cleanWire}; ";
    }

    $customPart = $customClick !== '' ? "{$customClick}; " : '';

    if ($hasTarget || $hasUrl || $hasData) {
        $clickJs = $wirePart . $customPart . "window.vibeTriggerEdit(\$el)";
    } else {
        $clickJs = trim($wirePart . $customPart);
    }

    $encodeAttr = static function ($val): ?string {
        if ($val instanceof \Illuminate\Contracts\Support\Arrayable) {
            $val = $val->toArray();
        }
        if (empty($val)) {
            return null;
        }
        return is_string($val) ? $val : json_encode($val);
    };

    $mergedData = [
        'class' => 'vibe-button-edit',
        'title' => $title,
        'vibe:url' => $url,
        'vibe:target' => $target,
        'vibe:action' => $action,
        'vibe:href' => $href,
        'vibe:reset-errors' => $resetErrors ? 'true' : 'false',
        'vibe:on-success' => $onSuccess,
        'vibe:on-error' => $onError,
    ];
    if (! $hasSlotContent && ! $attributes->has('aria-label')) {
        $mergedData['aria-label'] = $title;
    }

    if (!empty($method) && strtoupper((string) $method) !== 'GET') {
        $mergedData['vibe:method'] = strtoupper((string) $method);
    }
    foreach ([
        'vibe:headers' => $encodeAttr($headers),
        'vibe:params' => $encodeAttr($params),
        'vibe:credentials' => $credentials ? (string) $credentials : null,
        'vibe:before-request' => $beforeRequest ? (string) $beforeRequest : null,
        'vibe:request' => $encodeAttr($request),
    ] as $attrKey => $attrVal) {
        if ($attrVal !== null) {
            $mergedData[$attrKey] = $attrVal;
        }
    }

    $mergedAttributes = $buttonAttributes->merge($mergedData);

    if ($hasData) {
        $mergedAttributes = $mergedAttributes->merge([
            'vibe:row-data' => is_string($data) ? $data : json_encode($data),
        ]);
    }

    // Always stop event propagation on click to protect Datatable from row selection / reloads
    if (!empty($clickJs)) {
        $mergedAttributes = $mergedAttributes->merge([
            'x-on:click.stop' => $clickJs,
        ]);
    } else {
        $mergedAttributes = $mergedAttributes->merge([
            'x-on:click.stop' => '',
        ]);
    }

    // Only pass href when there is NO target (i.e. pure page redirect mode)
    $buttonHref = (!$hasTarget && $hasHref) ? $href : null;
@endphp

@pushOnce('body', 'vibe-show')
    @vite('resources/js/vibe/show.js')
@endPushOnce

@pushOnce('head', 'vibe-edit-handler')
    <script>
        if (typeof window.vibeTriggerEdit === 'undefined') {
            window.vibeTriggerEdit = function(triggerEl, customOpts) {
                if (!triggerEl) return;

                var options = customOpts || {};
                var target = options.target || triggerEl.getAttribute('vibe:target');
                var url = options.url || triggerEl.getAttribute('vibe:url');
                var action = options.action || triggerEl.getAttribute('vibe:action');
                var href = options.href || triggerEl.getAttribute('vibe:href');
                var resetErrors = options.resetErrors !== undefined ? options.resetErrors : triggerEl.getAttribute('vibe:reset-errors') !== 'false';
                var onSuccessStr = options.onSuccess || triggerEl.getAttribute('vibe:on-success');
                var onErrorStr = options.onError || triggerEl.getAttribute('vibe:on-error');

                var rowData = options.data || null;
                if (!rowData) {
                    var rawDataAttr = triggerEl.getAttribute('vibe:row-data') || triggerEl.getAttribute(':vibe:row-data');
                    if (rawDataAttr) {
                        try {
                            if (rawDataAttr.indexOf("JSON.parse('") === 0 && rawDataAttr.slice(-2) === "')") {
                                var inner = rawDataAttr.slice(12, -2).replace(/\\'/g, "'");
                                rowData = JSON.parse(inner);
                            } else {
                                rowData = JSON.parse(rawDataAttr);
                            }
                        } catch (e) {
                            console.warn('[VibeButtonEdit] Invalid JSON in vibe:row-data:', e);
                        }
                    }
                }

                // 1. Locate target element (polymorphic: sheet or modal)
                var targetEl = null;
                var cleanTargetId = '';
                if (target) {
                    cleanTargetId = String(target).trim().replace(/^#/, '');
                    targetEl = document.getElementById(cleanTargetId);
                    if (!targetEl) {
                        try { targetEl = document.querySelector(target); } catch (e) {}
                    }
                }

                // Helper to open sheet or modal container
                function openContainer() {
                    if (!cleanTargetId) return;

                    if (window.$vibe) {
                        if (window.$vibe.sheet && typeof window.$vibe.sheet === 'function') {
                            try { window.$vibe.sheet(cleanTargetId).open(); } catch (e) {}
                        }
                        if (window.$vibe.modal && typeof window.$vibe.modal === 'function') {
                            try { window.$vibe.modal(cleanTargetId).open(); } catch (e) {}
                        }
                    }

                    window.dispatchEvent(new CustomEvent('open-sheet', { detail: cleanTargetId }));
                    window.dispatchEvent(new CustomEvent('open-modal', { detail: cleanTargetId }));
                }

                // Helper to update form action URL
                function updateFormAction() {
                    if (!action || !targetEl) return;
                    var formEl = targetEl.tagName === 'FORM' ? targetEl : targetEl.querySelector('form');
                    if (formEl) {
                        formEl.setAttribute('action', action);
                        if ('action' in formEl) {
                            formEl.action = action;
                        }
                    }
                }

                // Helper to reset error states
                function clearValidationErrors() {
                    if (!resetErrors || !targetEl) return;
                    targetEl.querySelectorAll('.border-destructive, [aria-invalid="true"]').forEach(function(el) {
                        el.classList.remove('border-destructive');
                        el.removeAttribute('aria-invalid');
                    });
                    targetEl.querySelectorAll('[vibe\\:field-error], [vibe\\:error], .field-error').forEach(function(el) {
                        el.replaceChildren();
                    });
                }

                // Helper to populate data into target
                function populateData(dataObj) {
                    if (!dataObj || !targetEl) return;
                    if (window.VibeShow && typeof window.VibeShow.populate === 'function') {
                        window.VibeShow.populate(dataObj, targetEl);
                    } else if (window.vibeShow && typeof window.vibeShow.populate === 'function') {
                        window.vibeShow.populate(dataObj, targetEl);
                    } else {
                        // Fallback simple property mapping
                        Object.keys(dataObj).forEach(function(key) {
                            var val = dataObj[key];
                            var input = targetEl.querySelector('[name="' + key + '"]');
                            if (input) {
                                input.value = val !== null && val !== undefined ? val : '';
                                input.dispatchEvent(new Event('input', { bubbles: true }));
                                input.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                        });
                    }
                }

                // Helper to trigger onSuccess
                function handleSuccess(payload) {
                    if (!onSuccessStr) return;
                    try {
                        if (typeof onSuccessStr === 'function') {
                            onSuccessStr(payload, targetEl, triggerEl);
                        } else {
                            var fn = new Function('$data', '$target', '$el', onSuccessStr);
                            fn(payload, targetEl, triggerEl);
                        }
                    } catch (e) {
                        console.error('[VibeButtonEdit] onSuccess error:', e);
                    }
                }

                // Helper to trigger onError
                function handleError(err) {
                    console.error('[VibeButtonEdit] Error:', err);
                    if (window.$vibe && window.$vibe.toast) {
                        window.$vibe.toast.error(err.message || '{{ __('vibe/button.edit_error') }}');
                    }
                    if (onErrorStr) {
                        try {
                            if (typeof onErrorStr === 'function') {
                                onErrorStr(err, triggerEl);
                            } else {
                                var fn = new Function('$error', '$el', onErrorStr);
                                fn(err, triggerEl);
                            }
                        } catch (e) {
                            console.error('[VibeButtonEdit] onError error:', e);
                        }
                    }
                }

                // A. Instant Mode (data provided locally)
                if (rowData && typeof rowData === 'object') {
                    clearValidationErrors();
                    updateFormAction();
                    populateData(rowData);
                    openContainer();
                    handleSuccess(rowData);
                    return;
                }

                // B. AJAX Mode (url provided)
                if (url) {
                    if (triggerEl instanceof Element) {
                        triggerEl.disabled = true;
                        triggerEl.setAttribute('vibe:loading', 'true');
                        triggerEl.classList.add('is-loading');
                    }

                    var attrHeaders = triggerEl instanceof Element ? triggerEl.getAttribute('vibe:headers') : null;
                    var attrParams = triggerEl instanceof Element ? triggerEl.getAttribute('vibe:params') : null;
                    var attrCredentials = triggerEl instanceof Element ? triggerEl.getAttribute('vibe:credentials') : null;
                    var attrBeforeRequest = triggerEl instanceof Element ? triggerEl.getAttribute('vibe:before-request') : null;
                    var attrMethod = triggerEl instanceof Element ? triggerEl.getAttribute('vibe:method') : null;
                    var attrRequest = triggerEl instanceof Element ? triggerEl.getAttribute('vibe:request') : null;

                    var buildRequestPromise = (window.VibeCore && typeof window.VibeCore.buildApiRequest === 'function')
                        ? window.VibeCore.buildApiRequest({
                            component: 'button.edit',
                            el: triggerEl instanceof Element ? triggerEl : null,
                            url: url,
                            method: options.method || attrMethod || 'GET',
                            headers: attrHeaders,
                            extraHeaders: options.headers,
                            params: Object.assign(
                                {},
                                window.VibeCore.normalizeRequestMap(attrParams),
                                window.VibeCore.normalizeRequestMap(options.params)
                            ),
                            credentials: options.credentials !== undefined ? options.credentials : (attrCredentials || undefined),
                            beforeRequest: options.beforeRequest || attrBeforeRequest || undefined,
                            fetchOptions: Object.assign(
                                {},
                                window.VibeCore.normalizeRequestMap(attrRequest),
                                window.VibeCore.normalizeRequestMap(options.request)
                            )
                        })
                        : Promise.resolve({
                            url: url,
                            fetchOptions: {
                                method: options.method || attrMethod || 'GET',
                                headers: Object.assign({
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }, options.headers || {})
                            }
                        });

                    buildRequestPromise.then(function(req) {
                        return fetch(req.url, req.fetchOptions);
                    })
                    .then(function(res) {
                        if (!res.ok) throw new Error('HTTP ' + res.status + ': ' + res.statusText);
                        return res.json();
                    })
                    .then(function(json) {
                        var payload = json;
                        if (json && typeof json === 'object' && 'data' in json && typeof json.data === 'object' && json.data !== null && Object.keys(json).length <= 2) {
                            payload = json.data;
                        }
                        clearValidationErrors();
                        updateFormAction();
                        populateData(payload);
                        openContainer();
                        handleSuccess(payload);
                    })
                    .catch(function(err) {
                        handleError(err);
                    })
                    .finally(function() {
                        if (triggerEl instanceof Element) {
                            triggerEl.disabled = false;
                            triggerEl.removeAttribute('vibe:loading');
                            triggerEl.classList.remove('is-loading');
                        }
                    });
                    return;
                }

                // C. Target Only (no local data, no url)
                if (target) {
                    clearValidationErrors();
                    updateFormAction();
                    openContainer();
                    handleSuccess(null);
                    return;
                }

                // D. Page Redirect Mode
                if (href) {
                    if (window.Livewire && typeof window.Livewire.navigate === 'function') {
                        window.Livewire.navigate(href);
                    } else {
                        window.location.href = href;
                    }
                }
            };
        }
    </script>
@endPushOnce

<vibe:button :href="$buttonHref" :variant="$variant" :size="$resolvedSize" :attributes="$mergedAttributes">
    @if ($hasSlotContent)
        {{ $slot }}
    @else
        <svg class="{{ $iconSizeClass }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
            <path d="m15 5 4 4" />
        </svg>
    @endif
</vibe:button>
