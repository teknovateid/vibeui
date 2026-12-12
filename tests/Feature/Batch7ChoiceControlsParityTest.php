<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

test('vibe:checkbox links description and error in aria-describedby, hides decorative SVGs, and fills card layout', function () {
    $inlineHtml = Blade::render(<<<'BLADE'
        <vibe:checkbox
            id="cb-terms"
            name="terms[]"
            label="Accept Terms"
            description="Must read before continuing"
            error="Acceptance required"
            disabled
        />
    BLADE);

    expect($inlineHtml)
        ->toContain('id="cb-terms"')
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="cb-terms-error cb-terms-description"')
        ->toContain('id="cb-terms-description"')
        ->toContain('aria-hidden="true"')
        ->toContain('has-disabled:opacity-50')
        ->toContain('peer-focus-visible:ring-ring')
        ->toContain('text-destructive');

    $cardHtml = Blade::render(<<<'BLADE'
        <vibe:checkbox
            name="plans[pro]"
            card
            label="Pro Plan"
            description="Unlimited seats"
        />
    BLADE);

    expect($cardHtml)
        ->toContain('vibe-checkbox w-full')
        ->toContain('h-full')
        ->toContain('has-focus-visible:ring-ring')
        ->not->toContain('plans[pro]-');
});

test('vibe:radio and vibe:radio.group link aria-describedby, support disabled/columns="1", and style error dot', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:radio.group
            id="billing-group"
            name="billing"
            label="Billing Cycle"
            description="Choose frequency"
            error="Billing cycle required"
            orientation="grid"
            :columns="1"
            disabled
        >
            <vibe:radio
                id="billing-monthly"
                name="billing"
                value="monthly"
                label="Monthly"
                description="Billed monthly"
                error="Invalid cycle"
            />
        </vibe:radio.group>
    BLADE);

    expect($html)
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="billing-group-error billing-group-description"')
        ->toContain('id="billing-group-description"')
        ->toContain('grid-cols-1')
        ->toContain('role="alert"')
        ->toContain('vibe:error="billing-monthly-error"')
        ->toContain('aria-describedby="billing-monthly-error billing-monthly-description"')
        ->toContain('id="billing-monthly-description"')
        ->toContain('bg-destructive');
});

test('vibe:switch and vibe:checkbox.group include accessible track/thumb semantics, secondary dark track contrast, and group ARIA', function () {
    $switchHtml = Blade::render(<<<'BLADE'
        <vibe:switch
            id="sw-notify"
            name="notify"
            variant="secondary"
            label="Notifications"
            info="Instant push delivery"
        />
    BLADE);

    expect($switchHtml)
        ->toContain('switch')
        ->toContain('role="switch"')
        ->toContain('aria-describedby="sw-notify-info"')
        ->toContain('aria-hidden="true"')
        ->toContain('dark:peer-checked:bg-zinc-600')
        ->toContain('peer-focus-visible:ring-ring');

    $groupHtml = Blade::render(<<<'BLADE'
        <vibe:checkbox.group
            id="scope-group"
            label="Scopes"
            description="Select API permissions"
            error="Select at least one scope"
        >
            <vibe:checkbox name="scopes[]" value="read" label="Read" />
        </vibe:checkbox.group>
    BLADE);

    expect($groupHtml)
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="scope-group-error scope-group-description"')
        ->toContain('id="scope-group-description"')
        ->toContain('role="alert"')
        ->toContain('id="scope-group-error"');
});
