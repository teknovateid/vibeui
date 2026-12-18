@blaze

@props([
    'id' => null,
    'type' => 'action', // action | code | question | summary
    'status' => 'pending', // pending | submitting | approved | answered | rejected | skipped | expired | error
    'risk' => 'info', // info | warning | destructive
    'title' => null,
    'description' => null,
    'tool' => null,
    'badge' => null,
    'params' => null, // array or JSON string
    'paramsView' => 'table', // table | json
    'paramsOpen' => false,
    'approveLabel' => null,
    'rejectLabel' => null,
    'showReject' => true,
    'errorMessage' => null,
    'resolvedBy' => null,
    'resolvedAt' => null,
    'resolvedSummary' => null,
    'autoResolve' => false,
    'embedded' => false,
    'grouped' => false,
    'locale' => null,
    // code variant
    'code' => null,
    'language' => null,
    'filename' => null,
    'lineNumbers' => false,
    'codeMaxHeight' => '16rem',
    'copyable' => true,
    // question variant
    'options' => [],
    'multiple' => false,
    'optionsLayout' => 'list', // list | chips
    'selected' => null,
    'allowOther' => false,
    'otherLabel' => null,
    'otherPlaceholder' => null,
    'allowSkip' => false,
    // summary variant
    'summary' => [],
    'total' => null,
    'note' => null,
    // lifecycle & governance
    'expiresAt' => null,
    'ttl' => null,
    'editableParams' => false,
    'allowSessionRemember' => false,
    'sessionRememberLabel' => null,
    'blocking' => false,
    'blockingMessage' => null,
    'escapeToReject' => false,
])

@php
    $confirmId = $id ?? 'vibe-confirm-' . Str::random(8);
    $resolvedLocale = $locale ?: app()->getLocale();
    $rawChatI18n = trans('vibe/chat', [], $resolvedLocale);
    if (!is_array($rawChatI18n)) {
        $rawChatI18n = trans('vibe::vibe/chat', [], $resolvedLocale);
    }
    $chatI18n = is_array($rawChatI18n) ? $rawChatI18n : [];
    $i18n = is_array($chatI18n['confirm'] ?? null) ? $chatI18n['confirm'] : [];

    $resolvedType = in_array($type, ['action', 'code', 'question', 'summary'], true) ? $type : 'action';
    $resolvedRisk = in_array($risk, ['info', 'warning', 'destructive'], true) ? $risk : 'info';
    $resolvedStatus = in_array($status, ['pending', 'submitting', 'approved', 'answered', 'rejected', 'skipped', 'expired', 'error'], true)
        ? $status
        : 'pending';
    $isInitiallyTerminal = in_array($resolvedStatus, ['approved', 'answered', 'rejected', 'skipped', 'expired'], true);

    // Normalize params array from array or JSON string
    $normalizedParams = [];
    if (is_array($params)) {
        $normalizedParams = $params;
    } elseif (is_string($params) && trim($params) !== '') {
        $decoded = json_decode($params, true);
        if (is_array($decoded)) {
            $normalizedParams = $decoded;
        } else {
            $normalizedParams = ['value' => $params];
        }
    }
    $hasNestedParams = false;
    foreach ($normalizedParams as $pVal) {
        if (is_array($pVal) || is_object($pVal)) {
            $hasNestedParams = true;
            break;
        }
    }
    $paramsJson = !empty($normalizedParams)
        ? json_encode($normalizedParams, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        : '{}';

    // Normalize options array for question variant
    $normalizedOptions = [];
    if (is_array($options)) {
        foreach ($options as $opt) {
            if (is_string($opt) || is_numeric($opt)) {
                $val = (string) $opt;
                $normalizedOptions[] = ['value' => $val, 'label' => $val];
            } elseif (is_array($opt)) {
                $val = (string) ($opt['value'] ?? $opt['id'] ?? $opt['label'] ?? '');
                $lbl = (string) ($opt['label'] ?? $opt['title'] ?? $val);
                if ($val !== '' || $lbl !== '') {
                    $normalizedOptions[] = [
                        'value' => $val !== '' ? $val : $lbl,
                        'label' => $lbl !== '' ? $lbl : $val,
                        'description' => $opt['description'] ?? null,
                        'badge' => $opt['badge'] ?? null,
                        'disabled' => !empty($opt['disabled']),
                    ];
                }
            }
        }
    }

    // Normalize summary rows
    $normalizedSummary = [];
    if (is_array($summary)) {
        foreach ($summary as $key => $row) {
            if (is_array($row)) {
                $normalizedSummary[] = [
                    'label' => (string) ($row['label'] ?? $row['key'] ?? $key),
                    'value' => (string) ($row['value'] ?? ''),
                    'meta' => $row['meta'] ?? null,
                    'emphasis' => !empty($row['emphasis']),
                ];
            } else {
                $normalizedSummary[] = [
                    'label' => (string) $key,
                    'value' => (string) $row,
                    'meta' => null,
                    'emphasis' => false,
                ];
            }
        }
    }
    $totalText = is_array($total) ? (string) ($total['value'] ?? '') : ($total !== null ? (string) $total : null);

    // Default decision & action labels per type
    $primaryDecision = $resolvedType === 'question' ? 'answered' : 'approved';
    $defaultApproveLabel = match ($resolvedType) {
        'code' => $i18n['actions']['run'] ?? 'Run',
        'question' => $i18n['actions']['submit'] ?? 'Submit answer',
        'summary' => $i18n['actions']['confirm'] ?? 'Confirm',
        default => $i18n['actions']['approve'] ?? 'Approve',
    };
    $resolvedApproveLabel = $approveLabel ?: $defaultApproveLabel;
    $resolvedRejectLabel = $rejectLabel ?: ($resolvedType === 'code'
        ? ($i18n['actions']['cancel'] ?? 'Cancel')
        : ($i18n['actions']['reject'] ?? 'Reject'));
    $resolvedSkipLabel = $i18n['actions']['skip'] ?? 'Skip';
    $resolvedOtherLabel = $otherLabel ?: ($i18n['other_label'] ?? 'Other');
    $resolvedOtherPlaceholder = $otherPlaceholder ?: ($i18n['other_placeholder'] ?? 'Type your answer...');
    $resolvedRememberLabel = $sessionRememberLabel ?: ($i18n['session_remember'] ?? 'Allow for this session');
    $resolvedBlockingMessage = $blockingMessage ?: ($i18n['blocking_notice'] ?? 'Please respond to the pending confirmation before sending a new message.');

    $approveVariant = $resolvedRisk === 'destructive' ? 'destructive' : 'primary';

    $riskBadgeText = $badge ?: ($i18n['risk'][$resolvedRisk] ?? ucfirst($resolvedRisk));
    $riskIcon = match ($resolvedType) {
        'code' => 'terminal',
        'question' => 'help-circle',
        'summary' => 'list-checks',
        default => ($resolvedRisk === 'info' ? 'shield' : 'alert-triangle'),
    };
    $riskIconTone = match ($resolvedRisk) {
        'destructive' => 'text-destructive',
        'warning' => 'text-warning',
        default => 'text-muted-foreground',
    };
    $riskDotClass = match ($resolvedRisk) {
        'destructive' => 'bg-destructive',
        'warning' => 'bg-warning',
        default => 'bg-info',
    };
    $riskPillClasses = match ($resolvedRisk) {
        'destructive' => 'border-destructive/30 bg-destructive/8 text-destructive',
        'warning' => 'border-border/75 bg-background/80 text-foreground/85',
        default => 'border-border/70 bg-background/70 text-muted-foreground',
    };
    $cardBorderClass = $resolvedRisk === 'destructive' ? 'border-destructive/30' : 'border-border/80';

    $headerContextLabel = $tool ?: ($resolvedType === 'code' && $filename ? $filename : ($i18n['group_label'] ?? 'Confirmation required'));
    $headerContextIsMono = (bool) ($tool || ($resolvedType === 'code' && $filename));

    $terminalDotClass = match ($resolvedStatus) {
        'approved', 'answered' => 'bg-success',
        'rejected' => 'bg-destructive',
        'expired' => 'bg-warning',
        default => 'bg-muted-foreground/60',
    };
    $terminalPillClasses = match ($resolvedStatus) {
        'approved', 'answered' => 'border-success/25 bg-success/8 text-success',
        'rejected' => 'border-destructive/25 bg-destructive/8 text-destructive',
        'expired' => 'border-warning/30 bg-warning/10 text-warning',
        default => 'border-border/70 bg-background/70 text-muted-foreground',
    };
    $terminalStatusText = $i18n['status'][$resolvedStatus] ?? ucfirst($resolvedStatus);

    $hasHeaderSlot = isset($header) && $header->isNotEmpty();
    $hasBodySlot = (isset($body) && $body->isNotEmpty()) || $slot->isNotEmpty();
    $hasActionsSlot = isset($actions) && $actions->isNotEmpty();
    $hasResolvedSlot = isset($resolved) && $resolved->isNotEmpty();
    $hasAuditDetails = ($resolvedType === 'action' && count($normalizedParams) > 0)
        || ($resolvedType === 'code' && is_string($code) && trim($code) !== '')
        || ($resolvedType === 'summary' && (count($normalizedSummary) > 0 || $total));

    $confirmConfig = [
        'id' => $confirmId,
        'type' => $resolvedType,
        'tool' => $tool,
        'risk' => $resolvedRisk,
        'status' => $resolvedStatus,
        'errorMessage' => $errorMessage ?? '',
        'resolvedBy' => $resolvedBy ?? '',
        'resolvedAt' => $resolvedAt ?? '',
        'resolvedSummary' => $resolvedSummary ?? '',
        'autoResolve' => (bool) $autoResolve,
        'blocking' => (bool) $blocking,
        'blockingMessage' => $resolvedBlockingMessage,
        'escapeToReject' => (bool) $escapeToReject,
        'params' => (object) $normalizedParams,
        'paramsView' => $paramsView === 'json' ? 'json' : 'table',
        'editableParams' => (bool) $editableParams,
        'code' => is_string($code) ? $code : '',
        'language' => $language,
        'options' => $normalizedOptions,
        'multiple' => (bool) $multiple,
        'selected' => $selected,
        'summaryCount' => count($normalizedSummary),
        'totalText' => $totalText,
        'expiresAt' => $expiresAt,
        'ttl' => $ttl,
        'i18n' => $i18n,
    ];
@endphp

@pushOnce('head', 'vibe-chat-scripts')
    @vite(['resources/js/vibe/chat.js'])
    <script>
        window.VibeChatI18n = @js($chatI18n);
    </script>
@endPushOnce

@if (!$embedded)
    <div class="vibe-chat-confirm-row vibe-chat-row vibe-chat-row-start flex items-start w-full {{ $grouped ? '-mt-1' : '' }}">
        <div class="vibe-chat-col flex flex-col gap-1 min-w-0 w-full sm:max-w-[88%]">
@endif

<div
    id="{{ $confirmId }}"
    role="group"
    aria-labelledby="{{ $confirmId }}-title"
    @if ($description) aria-describedby="{{ $confirmId }}-desc" @endif
    :aria-busy="isSubmitting ? 'true' : 'false'"
    vibe:confirm="{{ $confirmId }}"
    vibe:confirm:type="{{ $resolvedType }}"
    vibe:confirm:status="{{ $resolvedStatus }}"
    vibe:confirm:risk="{{ $resolvedRisk }}"
    vibe:confirm:blocking="{{ $blocking ? '1' : '0' }}"
    vibe:confirm:error="{{ $errorMessage ?? '' }}"
    vibe:confirm:resolved-by="{{ $resolvedBy ?? '' }}"
    vibe:confirm:resolved-at="{{ $resolvedAt ?? '' }}"
    vibe:confirm:resolved-summary="{{ $resolvedSummary ?? '' }}"
    @keydown="handleKeydown($event)"
    x-data="typeof window.vibeChatConfirm === 'function' ? window.vibeChatConfirm(@js($confirmConfig)) : {
        id: @js($confirmId),
        status: @js($resolvedStatus),
        activeDecision: null,
        errorMessage: @js($errorMessage ?? ''),
        resolvedBy: @js($resolvedBy ?? ''),
        resolvedAt: @js($resolvedAt ?? ''),
        resolvedSummary: @js($resolvedSummary ?? ''),
        paramsView: @js($paramsView === 'json' ? 'json' : 'table'),
        isEditingParams: false,
        editedParams: @js((object) $normalizedParams),
        hasNestedParams: {{ $hasNestedParams ? 'true' : 'false' }},
        editedJson: @js($paramsJson),
        paramsError: '',
        edited: false,
        remember: false,
        selected: @js($multiple ? (is_array($selected) ? $selected : []) : ($selected ?? '')),
        otherSelected: false,
        otherText: '',
        remainingSeconds: null,
        formattedRemaining: '',
        isExpiringSoon: false,
        announcement: '',
        get isTerminal() { return ['approved', 'answered', 'rejected', 'skipped', 'expired'].includes(this.status); },
        get isSubmitting() { return this.status === 'submitting'; },
        get isLocked() { return this.isTerminal || this.isSubmitting; },
        get canSubmitQuestion() { return true; },
        get resolvedBadgeVariant() { return 'secondary'; },
        get resolvedStatusLabel() { return this.status; },
        get displayResolvedSummary() { return this.resolvedSummary; },
        setParamsView(v) { this.paramsView = v; },
        toggleEditParams() { this.isEditingParams = !this.isEditingParams; },
        isOptionSelected(v) { return Array.isArray(this.selected) ? this.selected.includes(String(v)) : String(this.selected) === String(v); },
        toggleChipOption() {},
        submitDecision() {},
        handleKeydown() {},
        init() {
            var self = this;
            var bound = false;
            var bindConfirm = function () {
                if (bound) return;
                if (typeof window.vibeChatConfirm === 'function') {
                    bound = true;
                    clearInterval(timer);
                    if (window.Alpine && typeof window.Alpine.initTree === 'function' && self.$el) {
                        var el = self.$el;
                        if (typeof window.Alpine.destroyTree === 'function') {
                            try { window.Alpine.destroyTree(el); } catch (e) {}
                        }
                        delete el._x_dataStack;
                        window.Alpine.initTree(el);
                    }
                }
            };
            window.addEventListener('vibe-chat-ready', bindConfirm, { once: true });
            var timer = setInterval(function () {
                if (typeof window.vibeChatConfirm === 'function') bindConfirm();
            }, 25);
            setTimeout(function () { clearInterval(timer); }, 3000);
        }
    }"
    {{ $attributes->twMerge(['class' => "vibe-chat-confirm vibe-chat-confirm-{$resolvedRisk} relative w-full min-w-0 max-w-full rounded-2xl border {$cardBorderClass} bg-background/90 dark:bg-muted/20 text-card-foreground shadow-[0_1px_2px_0_rgb(0_0_0/0.04)] dark:shadow-none overflow-hidden"]) }}
>
    <span role="status" aria-live="polite" class="sr-only" x-text="announcement"></span>

    {{-- Compact Auto-Locked View (Rendered directly when SSR terminal; toggled via Alpine after live resolution) --}}
    @if ($isInitiallyTerminal)
        <div class="vibe-chat-confirm-resolved px-4 py-2.5 bg-muted/20 space-y-2.5">
            @if ($hasResolvedSlot)
                {{ $resolved }}
            @else
                <div class="flex flex-wrap items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="shrink-0 text-muted-foreground" aria-hidden="true">
                            <vibe:partials.chat-bubble-icon :name="$riskIcon" class="size-3.5" />
                        </span>
                        <div class="min-w-0">
                            <p id="{{ $confirmId }}-title" class="text-xs font-medium text-foreground truncate">
                                {{ $title ?: ($tool ?: ($i18n['group_label'] ?? 'Confirmation required')) }}
                            </p>
                            @if ($resolvedBy || $resolvedAt || $resolvedSummary)
                                <p class="text-[11px] text-muted-foreground truncate">
                                    @if ($resolvedSummary)<span>{{ $resolvedSummary }}</span>@endif
                                    @if ($resolvedSummary && ($resolvedBy || $resolvedAt))<span> · </span>@endif
                                    @if ($resolvedBy)<span>{{ str_replace(':name', $resolvedBy, $i18n['resolved_by'] ?? 'by :name') }}</span>@endif
                                    @if ($resolvedBy && $resolvedAt)<span> · </span>@endif
                                    @if ($resolvedAt)<span class="tabular-nums">{{ $resolvedAt }}</span>@endif
                                </p>
                            @endif
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[11px] font-medium shrink-0 {{ $terminalPillClasses }}">
                        <span class="size-1.5 rounded-full {{ $terminalDotClass }}" aria-hidden="true"></span>
                        <span>{{ $terminalStatusText }}</span>
                    </span>
                </div>
                @if ($description)
                    <p id="{{ $confirmId }}-desc" class="sr-only">{{ $description }}</p>
                @endif
                @if ($hasAuditDetails)
                    <vibe:partials.chat-confirm-body
                        :confirmId="$confirmId . '-audit'"
                        :type="$resolvedType"
                        :params="$normalizedParams"
                        :paramsJson="$paramsJson"
                        :paramsView="$paramsView"
                        :code="$code"
                        :language="$language"
                        :filename="$filename"
                        :lineNumbers="$lineNumbers"
                        :codeMaxHeight="$codeMaxHeight"
                        :copyable="$copyable"
                        :summary="$normalizedSummary"
                        :total="$total"
                        :note="$note"
                        :i18n="$i18n"
                        :readOnly="true"
                    />
                @endif
            @endif
        </div>
    @else
        {{-- Live Transitioned Compact Locked View (Zero action buttons rendered when isTerminal) --}}
        <template x-if="isTerminal">
            <div class="vibe-chat-confirm-resolved px-4 py-2.5 bg-muted/20 space-y-2.5">
                @if ($hasResolvedSlot)
                    {{ $resolved }}
                @else
                    <div class="flex flex-wrap items-center justify-between gap-2.5">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="shrink-0 text-muted-foreground" aria-hidden="true">
                                <vibe:partials.chat-bubble-icon :name="$riskIcon" class="size-3.5" />
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-medium text-foreground truncate">
                                    {{ $title ?: ($tool ?: ($i18n['group_label'] ?? 'Confirmation required')) }}
                                </p>
                                <p x-show="resolvedBy || resolvedAt || displayResolvedSummary" class="text-[11px] text-muted-foreground truncate">
                                    <span x-show="displayResolvedSummary" x-text="displayResolvedSummary"></span>
                                    <span x-show="displayResolvedSummary && (resolvedBy || resolvedAt)"> · </span>
                                    <span x-show="resolvedBy" x-text="(@js($i18n['resolved_by'] ?? 'by :name')).replace(':name', resolvedBy)"></span>
                                    <span x-show="resolvedBy && resolvedAt"> · </span>
                                    <span x-show="resolvedAt" class="tabular-nums" x-text="resolvedAt"></span>
                                </p>
                            </div>
                        </div>

                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[11px] font-medium shrink-0"
                            x-bind:class="resolvedBadgeVariant === 'success'
                                ? 'border-success/25 bg-success/8 text-success'
                                : (resolvedBadgeVariant === 'destructive'
                                    ? 'border-destructive/25 bg-destructive/8 text-destructive'
                                    : (resolvedBadgeVariant === 'warning'
                                        ? 'border-warning/30 bg-warning/10 text-warning'
                                        : 'border-border/70 bg-background/70 text-muted-foreground'))"
                        >
                            <span
                                class="size-1.5 rounded-full"
                                aria-hidden="true"
                                x-bind:class="resolvedBadgeVariant === 'success'
                                    ? 'bg-success'
                                    : (resolvedBadgeVariant === 'destructive'
                                        ? 'bg-destructive'
                                        : (resolvedBadgeVariant === 'warning' ? 'bg-warning' : 'bg-muted-foreground/60'))"
                            ></span>
                            <span x-text="resolvedStatusLabel"></span>
                        </span>
                    </div>

                    @if ($hasAuditDetails)
                        <vibe:partials.chat-confirm-body
                            :confirmId="$confirmId . '-audit'"
                            :type="$resolvedType"
                            :params="$normalizedParams"
                            :paramsJson="$paramsJson"
                            :paramsView="$paramsView"
                            :code="$code"
                            :language="$language"
                            :filename="$filename"
                            :lineNumbers="$lineNumbers"
                            :codeMaxHeight="$codeMaxHeight"
                            :copyable="$copyable"
                            :summary="$normalizedSummary"
                            :total="$total"
                            :note="$note"
                            :i18n="$i18n"
                            :readOnly="true"
                        />
                    @endif
                @endif
            </div>
        </template>

        {{-- Active Confirmation Card (3-Zone Anatomy: Header Bar -> Body -> Action Footer) --}}
        <div x-show="!isTerminal">
            {{-- Zone 1: Structured Header Bar --}}
            <div class="px-4 py-2.5 border-b border-border/60 bg-muted/35 flex items-center justify-between gap-3">
                @if ($hasHeaderSlot)
                    {{ $header }}
                @else
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="shrink-0 {{ $riskIconTone }}" aria-hidden="true">
                            <vibe:partials.chat-bubble-icon :name="$riskIcon" class="size-3.5" />
                        </span>
                        @if ($headerContextIsMono)
                            <code class="font-mono text-[11.5px] font-medium text-foreground/85 truncate">{{ $headerContextLabel }}</code>
                        @else
                            <span class="text-[11.5px] font-medium text-muted-foreground truncate">{{ $headerContextLabel }}</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <template x-if="remainingSeconds !== null && remainingSeconds > 0">
                            <span
                                class="inline-flex items-center gap-1 font-mono text-[11px] tabular-nums"
                                x-bind:class="isExpiringSoon ? 'text-warning font-medium' : 'text-muted-foreground'"
                            >
                                <vibe:partials.chat-bubble-icon name="clock" class="size-3" />
                                <span x-text="formattedRemaining"></span>
                            </span>
                        </template>
                        <span class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[11px] font-medium {{ $riskPillClasses }}">
                            <span class="size-1.5 rounded-full {{ $riskDotClass }}" aria-hidden="true"></span>
                            <span>{{ $riskBadgeText }}</span>
                        </span>
                    </div>
                @endif
            </div>

            {{-- Zone 2: Body --}}
            <div class="px-4 py-3.5 space-y-3">
                {{-- Title & Description --}}
                <div class="space-y-1">
                    <h3 id="{{ $confirmId }}-title" class="text-[13.5px] font-semibold text-foreground tracking-[-0.01em] leading-snug">
                        {{ $title ?: ($i18n['group_label'] ?? 'Confirmation required') }}
                    </h3>
                    @if ($description)
                        <p id="{{ $confirmId }}-desc" class="text-xs text-muted-foreground leading-relaxed">
                            {{ $description }}
                        </p>
                    @endif
                </div>

                {{-- Type-Specific Body --}}
                <vibe:partials.chat-confirm-body
                    :confirmId="$confirmId"
                    :type="$resolvedType"
                    :title="$title"
                    :params="$normalizedParams"
                    :paramsJson="$paramsJson"
                    :paramsView="$paramsView"
                    :paramsOpen="$paramsOpen"
                    :editableParams="$editableParams"
                    :hasNestedParams="$hasNestedParams"
                    :code="$code"
                    :language="$language"
                    :filename="$filename"
                    :lineNumbers="$lineNumbers"
                    :codeMaxHeight="$codeMaxHeight"
                    :copyable="$copyable"
                    :options="$normalizedOptions"
                    :multiple="$multiple"
                    :optionsLayout="$optionsLayout"
                    :allowOther="$allowOther"
                    :otherLabel="$resolvedOtherLabel"
                    :otherPlaceholder="$resolvedOtherPlaceholder"
                    :summary="$normalizedSummary"
                    :total="$total"
                    :note="$note"
                    :i18n="$i18n"
                    :readOnly="false"
                />

                {{-- Custom Body / Default Slot --}}
                @if ($hasBodySlot)
                    <div class="vibe-chat-confirm-custom-body text-xs text-foreground">
                        @if (isset($body) && $body->isNotEmpty())
                            {{ $body }}
                        @else
                            {{ $slot }}
                        @endif
                    </div>
                @endif

                {{-- Error Banner --}}
                <div
                    x-show="status === 'error' && errorMessage"
                    @if ($resolvedStatus !== 'error' || !$errorMessage) x-cloak @endif
                    role="alert"
                    class="flex items-start gap-2 rounded-xl border border-destructive/25 bg-destructive/8 px-3 py-2 text-xs text-destructive"
                >
                    <vibe:partials.chat-bubble-icon name="alert-triangle" class="size-3.5 shrink-0 mt-0.5" />
                    <span x-text="errorMessage">{{ $errorMessage }}</span>
                </div>
            </div>

            {{-- Zone 3: Action Footer Bar --}}
            <div class="vibe-chat-confirm-actions px-4 py-2.5 border-t border-border/60 bg-muted/20 flex flex-wrap items-center justify-between gap-2.5">
                @if ($hasActionsSlot)
                    {{ $actions }}
                @else
                    @if ($allowSessionRemember && $resolvedType !== 'question')
                        <label
                            for="{{ $confirmId }}-remember"
                            class="inline-flex items-center gap-2 text-xs text-muted-foreground hover:text-foreground transition-colors cursor-pointer select-none"
                        >
                            <span class="relative inline-flex items-center justify-center shrink-0">
                                <input
                                    id="{{ $confirmId }}-remember"
                                    type="checkbox"
                                    x-model="remember"
                                    :disabled="isLocked"
                                    class="peer sr-only"
                                />
                                <span
                                    class="size-4 rounded-[5px] border border-border bg-background flex items-center justify-center transition-colors peer-checked:bg-primary peer-checked:border-primary peer-checked:text-primary-foreground peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50"
                                    aria-hidden="true"
                                >
                                    <svg
                                        class="size-2.5 opacity-0 transition-opacity peer-checked:opacity-100"
                                        :class="remember ? 'opacity-100' : 'opacity-0'"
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
                            </span>
                            <span>{{ $resolvedRememberLabel }}</span>
                        </label>
                    @endif

                    <div class="flex items-center gap-2 ml-auto">
                        @if ($resolvedType === 'question' && $allowSkip)
                            <vibe:button
                                type="button"
                                variant="secondary"
                                size="sm"
                                x-bind:loading="isSubmitting && activeDecision === 'skipped'"
                                x-bind:disabled="isLocked"
                                @click="submitDecision('skipped')"
                            >
                                <span>{{ $resolvedSkipLabel }}</span>
                            </vibe:button>
                        @elseif ($showReject)
                            <vibe:button
                                type="button"
                                variant="secondary"
                                size="sm"
                                x-bind:loading="isSubmitting && activeDecision === 'rejected'"
                                x-bind:disabled="isLocked"
                                @click="submitDecision('rejected')"
                            >
                                <span>{{ $resolvedRejectLabel }}</span>
                            </vibe:button>
                        @endif

                        <vibe:button
                            type="button"
                            :variant="$approveVariant"
                            size="sm"
                            x-bind:loading="isSubmitting && activeDecision === @js($primaryDecision)"
                            x-bind:disabled="isLocked || (@js($resolvedType) === 'question' && !canSubmitQuestion)"
                            @click="submitDecision(@js($primaryDecision))"
                        >
                            <span x-text="status === 'error' ? @js($i18n['actions']['retry'] ?? 'Retry') : @js($resolvedApproveLabel)">
                                {{ $resolvedStatus === 'error' ? ($i18n['actions']['retry'] ?? 'Retry') : $resolvedApproveLabel }}
                            </span>
                        </vibe:button>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>

@if (!$embedded)
        </div>
    </div>
@endif
