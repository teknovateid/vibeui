<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

test('vibe:input routes layout classes to wrapper and visual classes to control without duplicating both', function () {
    $html = Blade::render('<vibe:input name="search" class="w-56 md:col-span-2 rounded-full" />');

    preg_match('/<div class="([^"]*vibe-input[^"]*)">/', $html, $outerMatch);
    preg_match('/<div[^>]*class="([^"]*vibe-input-control[^"]*)"/', $html, $controlMatch);

    expect($outerMatch[1] ?? '')
        ->toContain('w-56')
        ->toContain('md:col-span-2')
        ->not->toContain('w-full')
        ->not->toContain('rounded-full');

    expect($controlMatch[1] ?? '')
        ->toContain('rounded-full')
        ->toContain('w-full')
        ->not->toContain('w-56')
        ->not->toContain('md:col-span-2');
});

test('vibe:input keeps description in aria-describedby alongside error and renders 24px accessible password toggle', function () {
    $errors = new ViewErrorBag;
    $errors->put('default', new MessageBag(['secret' => 'Password is invalid.']));
    view()->share('errors', $errors);

    try {
        $html = Blade::render('<vibe:input name="secret" type="password" viewable description="Must be 8 chars" />');

        expect($html)
            ->toContain('aria-describedby="secret-error secret-description"')
            ->toContain('min-w-6 min-h-6')
            ->toContain('[&_button]:pointer-events-auto')
            ->toContain('aria-hidden="true"')
            ->not->toContain('aria-describedby="secret-error"');
    } finally {
        view()->share('errors', new ViewErrorBag);
    }
});

test('vibe:textarea avoids duplicate counters, separates layout classes, and merges autoResize style cleanly', function () {
    $noLabelHtml = Blade::render('<vibe:textarea name="notes" class="md:col-span-2 bg-muted/20" :show-count="true" :maxlength="100" :auto-resize="true" style="min-height: 90px;" />');

    preg_match('/<div class="([^"]*vibe-textarea[^"]*)"/', $noLabelHtml, $outerMatch);
    preg_match('/<textarea[^>]*class="([^"]*vibe-textarea-control[^"]*)"/', $noLabelHtml, $controlMatch);

    expect(substr_count($noLabelHtml, 'id="notes-counter"'))->toBe(1);
    expect($outerMatch[1] ?? '')->toContain('md:col-span-2')->not->toContain('bg-muted/20');
    expect($controlMatch[1] ?? '')->toContain('bg-muted/20')->toContain('resize-none')->not->toContain('md:col-span-2')->not->toContain('overflow-hidden');
    expect($noLabelHtml)->toContain('style="field-sizing: content; min-height: 90px;"');
    expect(substr_count($noLabelHtml, 'style="'))->toBe(1);
});

test('vibe:textarea.prompt keeps readonly guards, description aria-describedby with errors, and 24px remove targets', function () {
    $errors = new ViewErrorBag;
    $errors->put('default', new MessageBag(['prompt' => 'Required.']));
    view()->share('errors', $errors);

    try {
        $html = Blade::render('<vibe:textarea.prompt name="prompt" label="Prompt" description="Helper desc" :readonly="true" />');

        expect($html)
            ->toContain('aria-describedby="prompt-error prompt-description"')
            ->toContain('!this.isDisabled && !this.isReadonly && !this.isLoading && this.hasContent')
            ->toContain('files.length > 1 && !isDisabled && !isReadonly')
            ->toContain('x-show="!isDisabled && !isReadonly"')
            ->toContain("before:content-[''] before:absolute before:-inset-1");
    } finally {
        view()->share('errors', new ViewErrorBag);
    }
});

test('vibe:input.multiple supports nameless instances, flush/ghost borderless variants, partials, and live region', function () {
    app()->setLocale('en');

    $flushHtml = Blade::render('<vibe:input.multiple variant="flush" label="Tags" description="Comma separated" :copyable="true" :clearable="true" />');

    expect($flushHtml)
        ->toContain('Add item...')
        ->toContain('border-b border-input')
        ->not->toContain('vibe-input-control relative flex flex-wrap items-center w-full border shadow-2xs')
        ->toContain('role="status" aria-live="polite"')
        ->toContain('min-w-6 min-h-6')
        ->toContain('for=')
        ->toContain('-input"');
});
