<?php

use Illuminate\Support\Facades\Blade;

test('chat.confirm renders all 4 scenarios with proper semantics, highlight integration, and accessibility', function () {
    // 1. Action / Tool approval
    $actionHtml = Blade::render(<<<'BLADE'
<vibe:chat.confirm
    id="c-action"
    type="action"
    risk="warning"
    tool="mcp.pos.apply_discount"
    title="Apply discount 25%"
    description="Applies a promotional discount to order #INV-2041."
    :params="['invoice_id' => 'INV-2041', 'discount_percent' => 25]"
    :editableParams="true"
    :allowSessionRemember="true"
/>
BLADE);

    expect($actionHtml)
        ->toContain('id="c-action"')
        ->toContain('role="group"')
        ->toContain('aria-labelledby="c-action-title"')
        ->toContain('aria-describedby="c-action-desc"')
        ->toContain('role="status" aria-live="polite"')
        ->toContain('mcp.pos.apply_discount')
        ->toContain('Apply discount 25%')
        ->toContain('INV-2041')
        ->toContain('Edit parameters')
        ->toContain('Allow for this session')
        ->toContain('Approve')
        ->toContain('Reject')
        ->not->toContain('data-')
        ->not->toContain('bg-accent');

    // 2. Code / Diff confirmation powered by <vibe:highlight>
    $codeHtml = Blade::render(<<<'BLADE'
<vibe:chat.confirm
    id="c-code"
    type="code"
    risk="destructive"
    title="Apply database migration"
    filename="Terminal"
    language="bash"
    code="php artisan migrate --force"
/>
BLADE);

    expect($codeHtml)
        ->toContain('id="c-code"')
        ->toContain('vibe-highlight')
        ->toContain('php artisan migrate --force')
        ->toContain('Run')
        ->toContain('Cancel')
        ->toContain('bg-destructive')
        ->not->toContain('data-');

    // 3. Question clarification card (list + chips + allowOther + allowSkip)
    $questionListHtml = Blade::render(<<<'BLADE'
<vibe:chat.confirm
    id="c-q-list"
    type="question"
    title="Select milk option"
    optionsLayout="list"
    :allowOther="true"
    :allowSkip="true"
    :options="[
        ['value' => 'oat', 'label' => 'Oat Milk', 'description' => 'Creamy plant-based', 'badge' => '+Rp 6.000'],
        ['value' => 'almond', 'label' => 'Almond Milk'],
    ]"
/>
BLADE);

    expect($questionListHtml)
        ->toContain('<fieldset')
        ->toContain('<legend')
        ->toContain('type="radio"')
        ->toContain('Oat Milk')
        ->toContain('Other')
        ->toContain('Submit answer')
        ->toContain('Skip')
        ->not->toContain('<ul')
        ->not->toContain('data-');

    $questionMultiListHtml = Blade::render(<<<'BLADE'
<vibe:chat.confirm
    id="c-q-multi-list"
    type="question"
    title="Select add-ons"
    :multiple="true"
    optionsLayout="list"
    :options="[
        ['value' => 'shot', 'label' => 'Extra Shot', 'badge' => '+Rp 8.000'],
        ['value' => 'foam', 'label' => 'Cheese Foam'],
    ]"
/>
BLADE);

    expect($questionMultiListHtml)
        ->toContain('type="checkbox"')
        ->toContain('Extra Shot')
        ->toContain('Cheese Foam')
        ->not->toContain('data-');

    $questionChipsHtml = Blade::render(<<<'BLADE'
<vibe:chat.confirm
    id="c-q-chips"
    type="question"
    title="Select toppings"
    optionsLayout="chips"
    :multiple="true"
    :options="['Pearl', 'Cheese Foam']"
/>
BLADE);

    expect($questionChipsHtml)
        ->toContain('role="checkbox"')
        ->toContain('Pearl')
        ->toContain('Cheese Foam')
        ->toContain('rounded-full');

    // 4. Order / Mutation Summary
    $summaryHtml = Blade::render(<<<'BLADE'
<vibe:chat.confirm
    id="c-summary"
    type="summary"
    risk="warning"
    title="Confirm order #12"
    :summary="[
        ['label' => 'Matcha Latte', 'value' => 'Rp 36.000', 'meta' => '2x · Less Ice'],
        ['label' => 'Croissant', 'value' => 'Rp 32.000'],
    ]"
    :total="['label' => 'Total', 'value' => 'Rp 104.000']"
    note="Cannot be cancelled once prepared."
/>
BLADE);

    expect($summaryHtml)
        ->toContain('<dl')
        ->toContain('Matcha Latte')
        ->toContain('Rp 104.000')
        ->toContain('Cannot be cancelled once prepared.')
        ->toContain('Confirm')
        ->not->toContain('data-');
});

test('chat.confirm supports all lifecycle states, terminal auto-locking, error alerts, and i18n en/id', function () {
    foreach (['approved', 'answered', 'rejected', 'skipped', 'expired'] as $terminalStatus) {
        $lockedHtml = Blade::render(
            '<vibe:chat.confirm id="c-term" :status="$status" title="Sync catalog" resolvedBy="Fahril" resolvedAt="10:30" resolvedSummary="Done" :params="[\'force\' => false]" />',
            ['status' => $terminalStatus]
        );

        expect($lockedHtml)
            ->toContain('vibe-chat-confirm-resolved')
            ->toContain('vibe:confirm:status="' . $terminalStatus . '"')
            ->toContain('Fahril')
            ->toContain('10:30')
            ->toContain('View details')
            ->not->toContain('submitDecision(\'approved\')')
            ->not->toContain('submitDecision(\'rejected\')');
    }

    $errorHtml = Blade::render(<<<'BLADE'
<vibe:chat.confirm
    id="c-err"
    status="error"
    title="Webhook call"
    errorMessage="Gateway timed out (504)."
/>
BLADE);

    expect($errorHtml)
        ->toContain('role="alert"')
        ->toContain('Gateway timed out (504).')
        ->toContain('Retry');

    $idHtml = Blade::render(<<<'BLADE'
<vibe:chat.confirm
    id="c-id"
    locale="id"
    title="Hapus data"
    risk="destructive"
    :allowSessionRemember="true"
/>
BLADE);

    expect($idHtml)
        ->toContain('Risiko tinggi')
        ->toContain('Izinkan untuk sesi ini')
        ->toContain('Setujui')
        ->toContain('Tolak');
});

test('chat.confirm embeds cleanly inside chat.bubble extras without breaking status or retry, supports prompt lock, is blaze-safe, and has zero outline/pill', function () {
    $confirmSrc = file_get_contents(resource_path('views/vibe/chat/confirm.blade.php'));
    $bodySrc = file_get_contents(resource_path('views/vibe/partials/chat-confirm-body.blade.php'));

    expect($confirmSrc)->not->toContain('data-');
    expect($bodySrc)->not->toContain('data-');
    expect($confirmSrc)->not->toContain('variant="outline"');
    expect($bodySrc)->not->toContain('variant="outline"');
    expect($confirmSrc)->not->toContain(':pill=');
    expect($confirmSrc)->not->toContain(' pill ');

    $embeddedHtml = Blade::render(<<<'BLADE'
<vibe:chat :surface="true" :fullHeight="true">
    <vibe:chat.content>
        <vibe:chat.bubble id="bubble-err" position="start" status="error" errorMessage="Tool failed">
            Please review this step.
            <x-slot:extras>
                <vibe:chat.confirm id="c-emb" :embedded="true" :blocking="true" title="Run step" />
            </x-slot:extras>
        </vibe:chat.bubble>
    </vibe:chat.content>
    <vibe:chat.footer>
        <vibe:textarea.prompt id="locked-prompt" name="locked_prompt" :locked="true" lockMessage="Confirm pending step first." />
    </vibe:chat.footer>
</vibe:chat>
BLADE);

    expect($embeddedHtml)
        ->toContain('vibe-chat-status')
        ->toContain('vibe:chat-retry')
        ->toContain('vibe-prompt-lock-banner')
        ->toContain('Confirm pending step first.')
        ->toContain('View confirmation')
        ->toContain('vibe:prompt:locked="1"')
        ->not->toContain('@js(')
        ->not->toContain('data-');

    $docsHtml = view('docs.chat.index')->render();
    expect($docsHtml)
        ->toContain('id="confirm"')
        ->toContain('id="chat-confirm-docs-demo"')
        ->toContain('id="docs-confirm-question"')
        ->toContain('id="docs-confirm-question-multi"')
        ->toContain('id="api-confirm"')
        ->not->toContain('Undefined variable');
});
