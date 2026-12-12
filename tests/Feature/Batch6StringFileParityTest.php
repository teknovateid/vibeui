<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

test('vibe:input.phone separates layout vs control classes, flush variant, and links error + description in aria-describedby', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:input.phone
            id="contact-phone"
            name="phone"
            label="Phone Number"
            description="Include active WhatsApp number"
            error="Phone number is invalid"
            variant="flush"
            animation="shake"
            class="mt-4 max-w-md"
        />
    BLADE);

    expect($html)
        ->toContain('id="contact-phone"')
        ->toContain('mt-4 max-w-md')
        ->toContain('animate-vibe-shake')
        ->toContain('rounded-none px-0')
        ->toContain('border-b')
        ->toContain('bg-transparent')
        ->toContain('inputmode="tel"')
        ->toContain('autocomplete="tel"')
        ->toContain('tabular-nums')
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="contact-phone-error contact-phone-description"')
        ->toContain('vibe:error')
        ->toContain('aria-hidden="true"')
        ->toContain('Phone number is invalid');
});

test('vibe:input.generate hides generate controls for generator="none", supports slug, and adds accessible button targets and live status', function () {
    $noneHtml = Blade::render('<vibe:input.generate id="manual-code" name="code" generator="none" value="ABC-123" />');

    expect($noneHtml)
        ->toContain('id="manual-code"')
        ->toContain('autocomplete="off"')
        ->toContain('spellcheck="false"')
        ->toContain('min-w-6 min-h-6')
        ->toContain('focus-visible:ring-2')
        ->not->toContain('tabindex="-1"')
        ->not->toContain('@click="generate()"');

    $slugHtml = Blade::render(<<<'BLADE'
        <vibe:input.generate
            id="article-slug"
            name="slug"
            generator="slug"
            check-url="/api/check-slug"
            description="URL-safe identifier"
            error="Slug taken"
            readonly
        />
    BLADE);

    expect($slugHtml)
        ->toContain('\u0022generator\u0022:\u0022slug\u0022')
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="article-slug-error article-slug-description"')
        ->toContain('role="status"')
        ->toContain('aria-live="polite"')
        ->toContain('disabled || readonly');

    expect(file_get_contents(resource_path('views/vibe/input/generate.blade.php')))
        ->toContain("this.generator === 'slug'");
});

test('vibe:input.file syncs single-file drag-and-drop, treats maxSize="0" as unlimited, and includes keyboard/ARIA attributes', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:input.file
            id="doc-upload"
            name="document"
            variant="dropzone"
            label="Supporting Document"
            description="PDF or DOCX"
            error="Document required"
            :max-size="0"
        />
    BLADE);

    expect($html)
        ->toContain('maxSizeBytes: null')
        ->toContain('handleFiles($event.dataTransfer.files, true)')
        ->toContain('if (fromDrop) {')
        ->toContain('this.syncInput();')
        ->toContain('role="button"')
        ->toContain('tabindex="0"')
        ->toContain('@keydown.enter.prevent')
        ->toContain('@keydown.space.prevent')
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="doc-upload-error doc-upload-description"')
        ->toContain('role="alert"')
        ->toContain('x-text="clientError"')
        ->toContain('role="progressbar"')
        ->toContain(':aria-valuenow="uploadProgress"')
        ->toContain('min-w-6 min-h-6');
});
