@blaze

@props([
    'title' => null,
    'description' => null,
    'addText' => null,
    'locale' => null,
])

@php
    $resolvedLocale = $locale ?? app()->getLocale();
    $rawTranslations = trans('vibe/dynamic-form', [], $resolvedLocale);
    if (!is_array($rawTranslations)) {
        $rawTranslations = trans('vibe::vibe/dynamic-form', [], $resolvedLocale);
    }
    $i18n = is_array($rawTranslations) ? $rawTranslations : [];

    $title = $title ?? ($i18n['empty_title'] ?? __('vibe/dynamic-form.empty_title', [], $resolvedLocale));
    $description = $description ?? ($i18n['empty_description'] ?? __('vibe/dynamic-form.empty_description', [], $resolvedLocale));
    $addText = $addText ?? ($i18n['add_first_row'] ?? __('vibe/dynamic-form.add_first_row', [], $resolvedLocale));
@endphp

<vibe:empty
    variant="dashed"
    size="md"
    icon="checklist"
    titleTag="h4"
    :title="$title"
    :description="$description"
    :locale="$resolvedLocale"
    x-show="isEmpty"
    x-cloak
    {{ $attributes->twMerge(['class' => 'vibe-dynamic-form-empty rounded-none border-border/80 bg-muted/20 p-8 gap-2']) }}
>
    <x-slot:actions>
        <vibe:button type="button" size="sm" variant="secondary" @click="addItem()">
            <svg class="size-3.5 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14M5 12h14" />
            </svg>
            <span>{{ $addText }}</span>
        </vibe:button>
    </x-slot:actions>
</vibe:empty>
