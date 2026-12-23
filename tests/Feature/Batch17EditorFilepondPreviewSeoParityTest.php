<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;

test('editor blade marks required asterisk and error icon aria-hidden, combines aria-describedby, and css respects reduced motion', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:editor
            id="parity-editor"
            name="body"
            label="Article Content"
            description="Write markdown or rich HTML."
            info="Supports template variables."
            :required="true"
            error="Content is required."
        />
    BLADE);

    expect($html)
        ->toContain('<span class="text-destructive font-semibold ml-0.5" aria-hidden="true">*</span>')
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="parity-editor-description parity-editor-info parity-editor-error"')
        ->toContain('<svg aria-hidden="true" class="size-3.5 shrink-0"');

    $editorCss = File::get(resource_path('css/vibe/editor.css'));
    expect($editorCss)->toContain('prefers-reduced-motion: reduce');
});

test('filepond blade adds aria-hidden on svg icons, keyboard button role on fallback dropzone, combines describedby, and fixes loadExistingFiles context', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:filepond
            id="parity-fp"
            name="attachments"
            label="Documents"
            description="Attach supporting PDFs."
            info="Max 5MB each."
            error="Upload failed."
        />
    BLADE);

    expect($html)
        ->toContain('aria-describedby="parity-fp-description parity-fp-info parity-fp-error"')
        ->toContain('role="button" tabindex="0" class="filepond--fallback-dropzone')
        ->toContain('<svg aria-hidden="true" class="size-11 text-foreground/80"')
        ->toContain('<svg aria-hidden="true" class="size-3.5 shrink-0"')
        ->toContain('var pond = this.pond;')
        ->not->toContain('self.pond.addFile');

    $filepondCss = File::get(resource_path('css/vibe/filepond.css'));
    $filepondJs = File::get(resource_path('js/vibe/filepond.js'));
    expect($filepondCss)
        ->toContain('.vibe-filepond-avatar .filepond--avatar-fallback')
        ->toContain('.vibe-filepond-avatar .filepond--avatar-fallback-name')
        ->toContain('text-overflow: ellipsis');
    expect($filepondJs)
        ->toContain('showAvatarFallback')
        ->toContain('avatarImg.onerror');
});

test('preview blade renders toolbar landmarks, aria-label groups, aria-hidden patterns, fixed code selector, and aria-pressed persist sync', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:preview id="parity-preview" title="Alert Card" pattern="dots" :persist="true" code="<p>Hello</p>">
            <div>Hello World</div>
        </vibe:preview>
    BLADE);

    expect($html)
        ->toContain('role="toolbar" aria-label="Alert Card controls"')
        ->toContain('aria-label="View mode"')
        ->toContain('aria-label="Viewport size"')
        ->toContain('aria-label="Canvas theme"')
        ->toContain("\$el.closest('.vibe-preview')?.querySelectorAll")
        ->toContain('<div aria-hidden="true" class="pointer-events-none absolute inset-0 rounded-b-[inherit]')
        ->toContain("btnPreview.setAttribute('aria-pressed'")
        ->toContain("btn.setAttribute('aria-pressed'");
});

test('seo blade filters null publisher logo & breadcrumb url, forwards favicon array options, and renders twitter:image:alt', function () {
    $rendered = Blade::render(<<<'BLADE'
        <vibe:seo
            title="Docs"
            description="Documentation page"
            schema="article"
            image="/img/og.png"
            imageAlt="Docs Preview"
            :breadcrumbs="['Home', ['name' => 'Docs', 'url' => '/docs']]"
            :favicon="['enabled' => true, 'dir' => '/assets/fav', 'themeColor' => '#09090b', 'msTileColor' => '#18181b']"
        />
        @stack('head')
        @stack('seo')
    BLADE);

    expect($rendered)
        ->toContain('/assets/fav/favicon.svg')
        ->toContain('<meta name="theme-color" content="#09090b">')
        ->toContain('<meta name="msapplication-TileColor" content="#18181b">')
        ->toContain('<meta property="og:image:alt" content="Docs Preview">')
        ->toContain('<meta name="twitter:image:alt" content="Docs Preview">')
        ->toContain('"@type": "BreadcrumbList"')
        ->not->toContain('"logo": null')
        ->not->toContain('"item": null');
});
