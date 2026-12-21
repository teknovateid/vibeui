@blaze

@props([
    'confirmId',
    'type' => 'action',
    'title' => null,
    'params' => [],
    'paramsJson' => '{}',
    'paramsView' => 'table',
    'paramsOpen' => false,
    'editableParams' => false,
    'hasNestedParams' => false,
    'code' => null,
    'language' => null,
    'filename' => null,
    'lineNumbers' => false,
    'codeMaxHeight' => '16rem',
    'copyable' => true,
    'options' => [],
    'multiple' => false,
    'optionsLayout' => 'list',
    'allowOther' => false,
    'otherLabel' => 'Other',
    'otherPlaceholder' => 'Type your answer...',
    'summary' => [],
    'total' => null,
    'note' => null,
    'i18n' => [],
    'readOnly' => false,
])

@php
    $paramsCount = is_array($params) ? count($params) : 0;
    $hasParams = $paramsCount > 0;
    $hasCode = is_string($code) && trim($code) !== '';
    $hasSummary = (is_array($summary) && count($summary) > 0) || !empty($total) || !empty($note);
    $detailsLabel = $readOnly
        ? ($i18n['details_toggle'] ?? 'View details')
        : ($i18n['params_toggle'] ?? 'Parameters');
@endphp

@if ($type === 'action' && $hasParams)
    <details class="vibe-chat-confirm-details rounded-xl border border-border/70 bg-card/70 dark:bg-background/40 overflow-hidden" @if($paramsOpen && !$readOnly) open @endif>
        <summary class="flex items-center justify-between gap-2 px-3 py-2 text-xs font-medium text-foreground/90 cursor-pointer select-none hover:bg-muted/45 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset">
            <span class="flex items-center gap-2 min-w-0">
                <span>{{ $detailsLabel }}</span>
                <span class="inline-flex items-center justify-center min-w-5 h-4.5 px-1.5 rounded-full bg-muted text-[10.5px] font-mono tabular-nums text-muted-foreground">{{ $paramsCount }}</span>
            </span>
            <vibe:partials.chat-bubble-icon name="chevron-down" class="vibe-chat-confirm-chevron size-3.5 text-muted-foreground shrink-0 transition-transform duration-150" />
        </summary>

        <div class="border-t border-border/60 bg-background/60 dark:bg-card/40 p-3 space-y-2.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="inline-flex items-center rounded-lg border border-border/70 bg-muted/50 p-0.5 text-[11px]" role="group" aria-label="{{ $detailsLabel }}">
                    <button
                        type="button"
                        @click="setParamsView('table')"
                        :aria-pressed="paramsView === 'table' ? 'true' : 'false'"
                        class="px-2 py-0.5 rounded-md font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        :class="paramsView === 'table' ? 'bg-background text-foreground shadow-2xs' : 'text-muted-foreground hover:text-foreground'"
                    >
                        {{ $i18n['view_table'] ?? 'Table' }}
                    </button>
                    <button
                        type="button"
                        @click="setParamsView('json')"
                        :aria-pressed="paramsView === 'json' ? 'true' : 'false'"
                        class="px-2 py-0.5 rounded-md font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        :class="paramsView === 'json' ? 'bg-background text-foreground shadow-2xs' : 'text-muted-foreground hover:text-foreground'"
                    >
                        {{ $i18n['view_json'] ?? 'JSON' }}
                    </button>
                </div>

                @if ($editableParams && !$readOnly)
                    <vibe:button
                        type="button"
                        variant="ghost"
                        size="xs"
                        x-bind:disabled="isLocked"
                        @click="toggleEditParams()"
                    >
                        <vibe:partials.chat-bubble-icon name="edit" class="size-3" />
                        <span x-text="isEditingParams ? @js($i18n['done_editing'] ?? 'Done') : @js($i18n['edit_params'] ?? 'Edit parameters')">
                            {{ $i18n['edit_params'] ?? 'Edit parameters' }}
                        </span>
                    </vibe:button>
                @endif
            </div>

            {{-- Table View --}}
            <div x-show="paramsView === 'table'" class="overflow-x-auto">
                @if ($editableParams && !$readOnly && !$hasNestedParams)
                    <div x-show="isEditingParams" x-cloak class="space-y-2">
                        @foreach ($params as $pKey => $pVal)
                            @php
                                $pType = is_bool($pVal) ? 'boolean' : ((is_int($pVal) || is_float($pVal)) ? 'number' : 'string');
                                $inputId = "{$confirmId}-param-" . Str::slug((string) $pKey);
                            @endphp
                            <div class="grid grid-cols-1 sm:grid-cols-[minmax(7rem,36%)_1fr] items-center gap-1.5 text-xs">
                                <label for="{{ $inputId }}" class="font-mono text-[11px] font-medium text-muted-foreground truncate">
                                    {{ $pKey }}
                                </label>
                                @if ($pType === 'boolean')
                                    <label class="inline-flex items-center gap-2 cursor-pointer">
                                        <input
                                            id="{{ $inputId }}"
                                            type="checkbox"
                                            :checked="Boolean(editedParams[@js((string) $pKey)])"
                                            :disabled="isLocked"
                                            @change="updateParamValue(@js((string) $pKey), $event.target.checked, 'boolean')"
                                            class="size-4 rounded border-input accent-primary cursor-pointer focus-visible:ring-2 focus-visible:ring-ring"
                                        />
                                        <span class="font-mono text-xs text-foreground" x-text="editedParams[@js((string) $pKey)] ? 'true' : 'false'">
                                            {{ $pVal ? 'true' : 'false' }}
                                        </span>
                                    </label>
                                @else
                                    <input
                                        id="{{ $inputId }}"
                                        type="{{ $pType === 'number' ? 'number' : 'text' }}"
                                        :value="editedParams[@js((string) $pKey)]"
                                        :disabled="isLocked"
                                        @input="updateParamValue(@js((string) $pKey), $event.target.value, @js($pType))"
                                        class="w-full h-8 px-2.5 rounded-lg border border-input bg-background font-mono text-xs text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                    />
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                <div @if($editableParams && !$readOnly && !$hasNestedParams) x-show="!isEditingParams" @endif>
                    <table class="w-full text-left border-collapse text-xs">
                        <tbody class="divide-y divide-border/50">
                            @foreach ($params as $pKey => $pVal)
                                @php
                                    $formattedVal = is_bool($pVal)
                                        ? ($pVal ? 'true' : 'false')
                                        : (is_array($pVal) || is_object($pVal)
                                            ? json_encode($pVal, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                                            : (string) ($pVal ?? 'null'));
                                @endphp
                                <tr>
                                    <th scope="row" class="py-1.5 pr-3 font-mono text-[11px] font-medium text-muted-foreground align-top whitespace-nowrap">
                                        {{ $pKey }}
                                    </th>
                                    <td
                                        class="py-1.5 font-mono text-[11px] text-foreground break-all"
                                        @if ($editableParams && !$readOnly && !$hasNestedParams)
                                            x-text="typeof editedParams[@js((string) $pKey)] === 'object' ? JSON.stringify(editedParams[@js((string) $pKey)]) : String(editedParams[@js((string) $pKey)] ?? '')"
                                        @endif
                                    >{{ $formattedVal }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- JSON View / Nested JSON Editor --}}
            <div x-show="paramsView === 'json' || (isEditingParams && hasNestedParams)" x-cloak class="space-y-1.5">
                @if ($editableParams && !$readOnly)
                    <div x-show="isEditingParams && (paramsView === 'json' || hasNestedParams)" x-cloak>
                        <label for="{{ $confirmId }}-json-editor" class="sr-only">{{ $i18n['view_json'] ?? 'JSON' }}</label>
                        <textarea
                            id="{{ $confirmId }}-json-editor"
                            rows="5"
                            x-model="editedJson"
                            :disabled="isLocked"
                            @input="updateJsonParams($event.target.value)"
                            class="w-full p-2.5 rounded-lg border border-input bg-background font-mono text-xs text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        ></textarea>
                    </div>
                @endif
                <pre
                    @if ($editableParams && !$readOnly) x-show="!(isEditingParams && (paramsView === 'json' || hasNestedParams))" @endif
                    class="p-2.5 rounded-lg bg-muted/45 border border-border/60 font-mono text-[11px] text-foreground overflow-x-auto leading-relaxed"
                ><code x-text="edited ? JSON.stringify(editedParams, null, 2) : @js($paramsJson)">{{ $paramsJson }}</code></pre>
            </div>

            <p x-show="paramsError" x-cloak role="alert" class="text-[11px] font-medium text-destructive" x-text="paramsError"></p>
        </div>
    </details>
@elseif ($type === 'code' && $hasCode)
    @if ($readOnly)
        <details class="vibe-chat-confirm-details rounded-xl border border-border/70 bg-card/70 dark:bg-background/40 overflow-hidden">
            <summary class="flex items-center justify-between gap-2 px-3 py-2 text-xs font-medium text-foreground/90 cursor-pointer select-none hover:bg-muted/45 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset">
                <span>{{ $detailsLabel }}</span>
                <vibe:partials.chat-bubble-icon name="chevron-down" class="vibe-chat-confirm-chevron size-3.5 text-muted-foreground shrink-0 transition-transform duration-150" />
            </summary>
            <div class="border-t border-border/60">
                <vibe:highlight
                    :code="$code"
                    :language="$language"
                    :filename="$filename"
                    :lineNumbers="$lineNumbers"
                    :maxHeight="$codeMaxHeight"
                    :copyable="$copyable"
                    class="rounded-none border-0 shadow-none"
                />
            </div>
        </details>
    @else
        <div class="min-w-0">
            <vibe:highlight
                :code="$code"
                :language="$language"
                :filename="$filename"
                :lineNumbers="$lineNumbers"
                :maxHeight="$codeMaxHeight"
                :copyable="$copyable"
                class="rounded-xl"
            />
        </div>
    @endif
@elseif ($type === 'question' && !$readOnly)
    <fieldset class="space-y-2 border-0 p-0 m-0 min-w-0">
        <legend class="sr-only">{{ $title ?: ($i18n['group_label'] ?? 'Confirmation required') }}</legend>

        @if ($optionsLayout === 'chips')
            <div
                role="{{ $multiple ? 'group' : 'radiogroup' }}"
                aria-label="{{ $title ?: ($i18n['group_label'] ?? 'Confirmation required') }}"
                class="flex flex-wrap items-center gap-1.5"
            >
                @foreach ($options as $opt)
                    @php
                        $optVal = (string) ($opt['value'] ?? '');
                        $optLabel = (string) ($opt['label'] ?? $optVal);
                        $optBadge = $opt['badge'] ?? null;
                        $optDisabled = !empty($opt['disabled']);
                    @endphp
                    <button
                        type="button"
                        role="{{ $multiple ? 'checkbox' : 'radio' }}"
                        :aria-checked="isOptionSelected(@js($optVal)) ? 'true' : 'false'"
                        :disabled="isLocked || {{ $optDisabled ? 'true' : 'false' }}"
                        @click="toggleChipOption(@js($optVal))"
                        class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-50 disabled:cursor-not-allowed"
                        :class="isOptionSelected(@js($optVal))
                            ? 'bg-primary text-primary-foreground border-primary shadow-2xs'
                            : 'bg-background text-foreground border-border hover:bg-muted/60'"
                    >
                        @if ($multiple)
                            <span
                                class="size-3.5 rounded-[4px] border flex items-center justify-center shrink-0 transition-colors"
                                :class="isOptionSelected(@js($optVal)) ? 'border-primary-foreground/60 bg-primary-foreground text-primary' : 'border-muted-foreground/45 bg-transparent'"
                                aria-hidden="true"
                            >
                                <svg class="size-2.5" :class="isOptionSelected(@js($optVal)) ? 'opacity-100' : 'opacity-0'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </span>
                        @else
                            <span
                                class="size-3.5 rounded-full border flex items-center justify-center shrink-0 transition-colors"
                                :class="isOptionSelected(@js($optVal)) ? 'border-primary-foreground/80' : 'border-muted-foreground/45'"
                                aria-hidden="true"
                            >
                                <span
                                    class="size-1.5 rounded-full transition-transform duration-150"
                                    :class="isOptionSelected(@js($optVal)) ? 'bg-primary-foreground scale-100' : 'scale-0'"
                                ></span>
                            </span>
                        @endif
                        <span>{{ $optLabel }}</span>
                        @if ($optBadge)
                            <span class="text-[10px] opacity-80 tabular-nums">{{ $optBadge }}</span>
                        @endif
                    </button>
                @endforeach

                @if ($allowOther)
                    <button
                        type="button"
                        role="{{ $multiple ? 'checkbox' : 'radio' }}"
                        :aria-checked="otherSelected ? 'true' : 'false'"
                        :disabled="isLocked"
                        @click="otherSelected = !otherSelected; if (!multiple && otherSelected) { selected = ''; }"
                        class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-50 disabled:cursor-not-allowed"
                        :class="otherSelected
                            ? 'bg-primary text-primary-foreground border-primary shadow-2xs'
                            : 'bg-background text-foreground border-border hover:bg-muted/60'"
                    >
                        @if ($multiple)
                            <span
                                class="size-3.5 rounded-[4px] border flex items-center justify-center shrink-0 transition-colors"
                                :class="otherSelected ? 'border-primary-foreground/60 bg-primary-foreground text-primary' : 'border-muted-foreground/45 bg-transparent'"
                                aria-hidden="true"
                            >
                                <svg class="size-2.5" :class="otherSelected ? 'opacity-100' : 'opacity-0'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </span>
                        @else
                            <span
                                class="size-3.5 rounded-full border flex items-center justify-center shrink-0 transition-colors"
                                :class="otherSelected ? 'border-primary-foreground/80' : 'border-muted-foreground/45'"
                                aria-hidden="true"
                            >
                                <span
                                    class="size-1.5 rounded-full transition-transform duration-150"
                                    :class="otherSelected ? 'bg-primary-foreground scale-100' : 'scale-0'"
                                ></span>
                            </span>
                        @endif
                        <span>{{ $otherLabel }}</span>
                    </button>
                @endif
            </div>
        @else
            <div class="space-y-1.5">
                @foreach ($options as $optIdx => $opt)
                    @php
                        $optVal = (string) ($opt['value'] ?? '');
                        $optLabel = (string) ($opt['label'] ?? $optVal);
                        $optDesc = $opt['description'] ?? null;
                        $optBadge = $opt['badge'] ?? null;
                        $optDisabled = !empty($opt['disabled']);
                        $optId = "{$confirmId}-opt-{$optIdx}";
                    @endphp
                    <label
                        for="{{ $optId }}"
                        class="flex items-start gap-2.5 rounded-xl border px-3 py-2.5 transition-colors cursor-pointer select-none"
                        :class="isOptionSelected(@js($optVal))
                            ? 'border-primary/70 bg-primary/8 ring-1 ring-primary/15'
                            : 'border-border/75 bg-card/70 dark:bg-background/40 hover:bg-muted/45'"
                    >
                        <span class="relative mt-0.5 inline-flex size-4 shrink-0 items-center justify-center">
                            <input
                                id="{{ $optId }}"
                                name="{{ $confirmId }}-choice{{ $multiple ? '[]' : '' }}"
                                type="{{ $multiple ? 'checkbox' : 'radio' }}"
                                value="{{ $optVal }}"
                                x-model="selected"
                                :disabled="isLocked || {{ $optDisabled ? 'true' : 'false' }}"
                                @if (!$multiple) @change="otherSelected = false" @endif
                                class="peer sr-only"
                            />
                            @if ($multiple)
                                <span
                                    class="size-4 rounded-[5px] border border-border bg-background flex items-center justify-center transition-colors peer-checked:bg-primary peer-checked:border-primary peer-checked:text-primary-foreground peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50"
                                    aria-hidden="true"
                                >
                                    <svg
                                        class="size-2.5 transition-opacity"
                                        :class="isOptionSelected(@js($optVal)) ? 'opacity-100' : 'opacity-0'"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="3"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </span>
                            @else
                                <span
                                    class="size-4 rounded-full border border-border bg-background flex items-center justify-center transition-colors peer-checked:border-primary peer-checked:bg-primary/10 peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50"
                                    aria-hidden="true"
                                >
                                    <span
                                        class="size-2 rounded-full bg-primary transition-transform duration-150"
                                        :class="isOptionSelected(@js($optVal)) ? 'scale-100' : 'scale-0'"
                                    ></span>
                                </span>
                            @endif
                        </span>
                        <span class="flex-1 min-w-0">
                            <span class="flex items-center justify-between gap-2">
                                <span class="text-xs font-medium text-foreground">{{ $optLabel }}</span>
                                @if ($optBadge)
                                    <vibe:badge variant="secondary" size="xs">{{ $optBadge }}</vibe:badge>
                                @endif
                            </span>
                            @if ($optDesc)
                                <span class="mt-0.5 block text-[11px] text-muted-foreground leading-snug">{{ $optDesc }}</span>
                            @endif
                        </span>
                    </label>
                @endforeach

                @if ($allowOther)
                    @php $otherCheckId = "{$confirmId}-opt-other"; @endphp
                    <label
                        for="{{ $otherCheckId }}"
                        class="flex items-start gap-2.5 rounded-xl border px-3 py-2.5 transition-colors cursor-pointer select-none"
                        :class="otherSelected ? 'border-primary/70 bg-primary/8 ring-1 ring-primary/15' : 'border-border/75 bg-card/70 dark:bg-background/40 hover:bg-muted/45'"
                    >
                        <span class="relative mt-0.5 inline-flex size-4 shrink-0 items-center justify-center">
                            <input
                                id="{{ $otherCheckId }}"
                                type="{{ $multiple ? 'checkbox' : 'radio' }}"
                                name="{{ $confirmId }}-choice{{ $multiple ? '[]' : '' }}"
                                value="__other__"
                                :checked="otherSelected"
                                :disabled="isLocked"
                                @change="
                                    if (multiple) {
                                        otherSelected = $event.target.checked;
                                    } else {
                                        otherSelected = $event.target.checked;
                                        if (otherSelected) selected = '';
                                    }
                                "
                                class="peer sr-only"
                            />
                            @if ($multiple)
                                <span
                                    class="size-4 rounded-[5px] border border-border bg-background flex items-center justify-center transition-colors peer-checked:bg-primary peer-checked:border-primary peer-checked:text-primary-foreground peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50"
                                    aria-hidden="true"
                                >
                                    <svg
                                        class="size-2.5 transition-opacity"
                                        :class="otherSelected ? 'opacity-100' : 'opacity-0'"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="3"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </span>
                            @else
                                <span
                                    class="size-4 rounded-full border border-border bg-background flex items-center justify-center transition-colors peer-checked:border-primary peer-checked:bg-primary/10 peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50"
                                    aria-hidden="true"
                                >
                                    <span
                                        class="size-2 rounded-full bg-primary transition-transform duration-150"
                                        :class="otherSelected ? 'scale-100' : 'scale-0'"
                                    ></span>
                                </span>
                            @endif
                        </span>
                        <span class="flex-1 min-w-0 text-xs font-medium text-foreground">{{ $otherLabel }}</span>
                    </label>
                @endif
            </div>
        @endif

        @if ($allowOther)
            <div x-show="otherSelected" x-cloak class="pt-1">
                <label for="{{ $confirmId }}-other-input" class="sr-only">{{ $otherLabel }}</label>
                <input
                    id="{{ $confirmId }}-other-input"
                    type="text"
                    x-model="otherText"
                    :disabled="isLocked"
                    placeholder="{{ $otherPlaceholder }}"
                    class="w-full h-8.5 px-3 rounded-lg border border-input bg-background text-xs text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                />
            </div>
        @endif
    </fieldset>
@elseif ($type === 'summary' && $hasSummary)
    @if ($readOnly)
        <details class="vibe-chat-confirm-details rounded-xl border border-border/70 bg-card/70 dark:bg-background/40 overflow-hidden">
            <summary class="flex items-center justify-between gap-2 px-3 py-2 text-xs font-medium text-foreground/90 cursor-pointer select-none hover:bg-muted/45 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset">
                <span>{{ $detailsLabel }}</span>
                <vibe:partials.chat-bubble-icon name="chevron-down" class="vibe-chat-confirm-chevron size-3.5 text-muted-foreground shrink-0 transition-transform duration-150" />
            </summary>
            <div class="border-t border-border/60">
                @if (is_array($summary) && count($summary) > 0)
                    <dl class="divide-y divide-border/50 px-3.5 py-2 text-xs">
                        @foreach ($summary as $row)
                            <div class="py-1.5 flex items-start justify-between gap-3">
                                <dt class="min-w-0">
                                    <span class="block font-medium text-foreground">{{ $row['label'] ?? '' }}</span>
                                    @if (!empty($row['meta']))
                                        <span class="block text-[11px] text-muted-foreground">{{ $row['meta'] }}</span>
                                    @endif
                                </dt>
                                <dd class="shrink-0 font-mono tabular-nums {{ !empty($row['emphasis']) ? 'font-semibold text-foreground' : 'text-muted-foreground' }}">
                                    {{ $row['value'] ?? '' }}
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
                @if ($total)
                    <div class="px-3.5 py-2.5 border-t border-border/60 bg-muted/25 flex items-center justify-between gap-3 text-xs font-semibold text-foreground">
                        <span>{{ is_array($total) ? ($total['label'] ?? 'Total') : 'Total' }}</span>
                        <span class="font-mono tabular-nums">{{ is_array($total) ? ($total['value'] ?? '') : $total }}</span>
                    </div>
                @endif
            </div>
        </details>
    @else
        <div class="space-y-2">
            <div class="rounded-xl border border-border/70 bg-card/70 dark:bg-background/40 overflow-hidden">
                @if (is_array($summary) && count($summary) > 0)
                    <dl class="divide-y divide-border/50 px-3.5 py-2.5 text-xs">
                        @foreach ($summary as $row)
                            <div class="py-1.5 first:pt-0 last:pb-0 flex items-start justify-between gap-3">
                                <dt class="min-w-0">
                                    <span class="block font-medium text-foreground">{{ $row['label'] ?? '' }}</span>
                                    @if (!empty($row['meta']))
                                        <span class="block text-[11px] text-muted-foreground">{{ $row['meta'] }}</span>
                                    @endif
                                </dt>
                                <dd class="shrink-0 font-mono tabular-nums {{ !empty($row['emphasis']) ? 'font-semibold text-foreground' : 'text-foreground/90' }}">
                                    {{ $row['value'] ?? '' }}
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                @endif

                @if ($total)
                    <div class="px-3.5 py-2.5 border-t border-border/60 bg-muted/30 flex items-center justify-between gap-3 text-xs font-semibold text-foreground">
                        <span>{{ is_array($total) ? ($total['label'] ?? 'Total') : 'Total' }}</span>
                        <span class="font-mono tabular-nums">{{ is_array($total) ? ($total['value'] ?? '') : $total }}</span>
                    </div>
                @endif
            </div>

            @if ($note)
                <p class="px-0.5 text-[11px] text-muted-foreground leading-relaxed">{{ $note }}</p>
            @endif
        </div>
    @endif
@endif
