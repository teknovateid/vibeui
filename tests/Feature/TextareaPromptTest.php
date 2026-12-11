<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Teknovate\VibeUi\Commands\InstallCommand;

test('textarea prompt renders composer shell, hidden synced file input, accessible toolbar, and lightbox integration', function () {
    app()->setLocale('en');

    $html = Blade::render(<<<'BLADE'
<vibe:textarea.prompt
    name="prompt"
    files-name="attachments"
    label="AI Prompt"
    description="Paste screenshots or drop documents"
    info="Press Shift+Enter for a newline"
    accept="image/*,.pdf"
    :max-files="5"
    max-size="2MB"
    :show-count="true"
    :maxlength="400"
/>
@stack('head')
@stack('body')
BLADE);

    expect($html)
        ->toContain('textarea-prompt')
        ->toContain('vibe:textarea:prompt="prompt"')
        ->toContain('prompt-composer')
        ->toContain('overflow-visible')
        ->not->toContain('prompt-composer relative w-full transition-colors duration-150 overflow-hidden')
        ->toContain('prompt-toolbar')
        ->toContain('role="toolbar"')
        ->toContain('focusgroup="toolbar wrap"')
        ->toContain('role="status"')
        ->toContain('aria-live="polite"')
        ->toContain('for="prompt"')
        ->toContain('AI Prompt')
        ->toContain('id="prompt"')
        ->toContain('name="prompt"')
        ->toContain('type="file"')
        ->toContain('id="prompt-files"')
        ->toContain('name="attachments[]"')
        ->toContain('accept="image/*,.pdf"')
        ->toContain('multiple')
        ->toContain('\u0022maxFiles\u0022:5')
        ->toContain('\u0022maxSizeBytes\u0022:2097152')
        ->toContain('field-sizing: content;')
        ->toContain('enterkeyhint="send"')
        ->toContain('image-lightbox')
        ->toContain('vibeImageLightbox');
});

test('textarea prompt supports single file mode, bottom preview, slots, loading stop state, and livewire forwarding', function () {
    app()->setLocale('id');

    $html = Blade::render(<<<'BLADE'
<vibe:textarea.prompt
    wire:model.live="message"
    files-wire-model="uploads"
    files-name="attachment"
    :multiple="false"
    preview-position="bottom"
    :enter-to-submit="false"
    :loading="true"
    :lightbox="false"
>
    <x-slot:header><span>Model Context</span></x-slot:header>
    <x-slot:toolbarStart><button type="button">Model Picker</button></x-slot:toolbarStart>
    <x-slot:toolbarEnd><span>Extras</span></x-slot:toolbarEnd>
</vibe:textarea.prompt>
@stack('body')
BLADE);

    expect($html)
        ->toContain('wire:model.live="message"')
        ->toContain('wire:model="uploads"')
        ->toContain('name="attachment"')
        ->not->toContain('name="attachment[]"')
        ->toContain('Model Context')
        ->toContain('Model Picker')
        ->toContain('Extras')
        ->toContain('isLoading: true')
        ->toContain('\u0022enterToSubmit\u0022:false')
        ->toContain(__('vibe/textarea.stop_button', [], 'id'))
        ->not->toContain('enterkeyhint="send"')
        ->not->toContain('image-lightbox');
});

test('textarea prompt links server validation errors from either text field or attachment field', function () {
    $errors = new ViewErrorBag;
    $errors->put('default', new MessageBag([
        'attachments.0' => 'Each attachment must be an image or PDF.',
    ]));

    view()->share('errors', $errors);

    try {
        $html = Blade::render('<vibe:textarea.prompt name="prompt" files-name="attachments" label="Prompt" />');

        expect($html)
            ->toContain('aria-invalid="true"')
            ->toContain('vibe:error="prompt-error"')
            ->toContain('aria-describedby="prompt-error"')
            ->toContain('id="prompt-error"')
            ->toContain('Each attachment must be an image or PDF.');
    } finally {
        view()->share('errors', new ViewErrorBag);
    }
});

test('textarea prompt handles disabled and readonly states without attribute styling selectors', function () {
    $disabledHtml = Blade::render('<vibe:textarea.prompt name="p1" disabled />');
    $readonlyHtml = Blade::render('<vibe:textarea.prompt name="p2" readonly />');

    expect($disabledHtml)
        ->toContain('disabled')
        ->toContain('opacity-50');

    expect($readonlyHtml)
        ->toContain('readonly')
        ->toContain('bg-muted/20');

    $bladeSource = File::get(resource_path('views/vibe/textarea/prompt.blade.php'));
    $attachmentsSource = File::get(resource_path('views/vibe/partials/prompt-attachments.blade.php'));
    $jsSource = File::get(resource_path('js/vibe/textarea.js'));

    expect($bladeSource)
        ->toContain("resources/js/vibe/textarea.js")
        ->toContain("resources/js/vibe/image-lightbox.js")
        ->not->toContain('data-')
        ->not->toContain('pill');

    expect($attachmentsSource)
        ->toContain('size-16 rounded-xl border border-border bg-muted')
        ->not->toContain('max-w-56');

    expect($jsSource)
        ->toContain('handlePaste')
        ->toContain('DataTransfer')
        ->toContain('isComposing')
        ->toContain('vibe:prompt-submit')
        ->toContain('vibeImageLightbox')
        ->toContain('hasDraggedFiles')
        ->toContain('extractDroppedFiles')
        ->toContain('notifyToast')
        ->toContain("window.addEventListener('dragenter'")
        ->toContain('unsupported_drop_error');

    expect($bladeSource)
        ->toContain('border-dashed border-primary/70')
        ->toContain('backdrop-blur-xs')
        ->toContain('rounded-[inherit]');
});

test('InstallCommand discovers textarea.js and vibe:component publishes textarea prompt assets', function () {
    $assets = (new InstallCommand)->getVibeAssets();

    expect($assets)
        ->toContain('resources/js/vibe/textarea.js')
        ->toContain('resources/js/vibe/image-lightbox.js');

    $this->artisan('vibe:component', ['name' => 'textarea', '--silent' => true])
        ->assertSuccessful();

    expect(File::isFile(resource_path('views/vibe/textarea/prompt.blade.php')))->toBeTrue()
        ->and(File::isFile(resource_path('js/vibe/textarea.js')))->toBeTrue();
});

test('docs textarea page renders prompt composer examples across en and id locales', function () {
    foreach (['en', 'id'] as $locale) {
        $this->withSession(['locale' => $locale])
            ->get(route('docs.textarea.index'))
            ->assertStatus(200)
            ->assertSee('vibe:textarea.prompt', false)
            ->assertSee('vibe:textarea:prompt', false)
            ->assertSee('vibe:prompt-submit', false)
            ->assertSee('referensi-prompt-props', false)
            ->assertSee(__('vibe/textarea.drop_overlay', [], $locale), false);
    }
});
