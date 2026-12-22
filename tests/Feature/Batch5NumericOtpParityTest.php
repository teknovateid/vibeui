<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

test('vibe:input.number preserves dot decimals, applies variant/aria cleanly, and uses normalizeRaw in steppers', function () {
    $errors = new ViewErrorBag;
    $errors->put('default', new MessageBag(['price' => 'Price is invalid.']));
    view()->share('errors', $errors);

    try {
        $html = Blade::render('<vibe:input.number name="price" value="1234.56" precision="2" variant="flush" description="Unit price" stepper animation="shake" />');

        expect($html)
            ->toContain("rawValue: '1234.56'")
            ->toContain('this.normalizeRaw(str)')
            ->toContain('border-b border-destructive')
            ->toContain('rounded-none px-0')
            ->toContain('animate-vibe-shake')
            ->toContain('tabular-nums')
            ->toContain('aria-invalid="true"')
            ->toContain('aria-describedby="price-error price-description"')
            ->not->toContain('vibe-input-control relative flex items-center w-full border shadow-2xs');
    } finally {
        view()->share('errors', new ViewErrorBag);
    }
});

test('vibe:input.currency removes forced border shadow on flush/ghost and places ARIA on visible input', function () {
    $errors = new ViewErrorBag;
    $errors->put('default', new MessageBag(['budget' => 'Invalid budget.']));
    view()->share('errors', $errors);

    try {
        $html = Blade::render('<vibe:input.currency name="budget" variant="ghost" description="Max budget" keep-format />');

        expect($html)
            ->toContain('isRaw: false')
            ->toContain('tabular-nums')
            ->toContain('aria-describedby="budget-error budget-description"')
            ->toContain('vibe:error="budget-error"')
            ->not->toContain('vibe-input-control relative flex items-center w-full border shadow-2xs');
    } finally {
        view()->share('errors', new ViewErrorBag);
    }
});

test('vibe:input.quantity renders description in label header and info in field-message without inversion', function () {
    $html = Blade::render('<vibe:input.quantity name="qty" label="Quantity" description="How many items" info="Max 10 per order" :step="0.5" animation="pop" />');

    expect($html)
        ->toContain('id="qty-description"')
        ->toContain('How many items')
        ->toContain('id="qty-info"')
        ->toContain('Max 10 per order')
        ->toContain('aria-describedby="qty-description qty-info"')
        ->toContain('inputmode="decimal"')
        ->toContain('animate-vibe-pop')
        ->not->toContain('role="tooltip"');
});

test('vibe:input.otp puts one-time-code autocomplete only on slot 0, uses maxlength=length, role=group, and ARIA errors on boxes', function () {
    $errors = new ViewErrorBag;
    $errors->put('default', new MessageBag(['pin' => 'Invalid PIN.']));
    view()->share('errors', $errors);

    try {
        $html = Blade::render('<vibe:input.otp name="pin" label="One-Time Code" description="Check SMS" length="6" />');

        expect(substr_count($html, 'autocomplete="one-time-code"'))->toBe(1)
            ->and(substr_count($html, 'autocomplete="off"'))->toBe(5)
            ->and(substr_count($html, 'maxlength="6"'))->toBe(6)
            ->and(substr_count($html, 'aria-invalid="true"'))->toBe(6)
            ->and($html)
            ->toContain('role="group"')
            ->toContain('aria-labelledby="pin-label"')
            ->toContain('aria-describedby="pin-error pin-description"')
            ->toContain('<line x1="12" y1="7.5" x2="12" y2="12.75" />')
            ->toContain('<circle cx="12" cy="16.25" r="1.15" fill="currentColor" stroke="none" />')
            ->not->toContain('M12 8v5M12 16h.01')
            ->toContain('useWebOtp: true');
    } finally {
        view()->share('errors', new ViewErrorBag);
    }
});
