<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Teknovate\VibeUi\Commands\InstallCommand;
use Teknovate\VibeUi\Mcp\Parsers\BladePropParser;
use Teknovate\VibeUi\Mcp\Registry\ComponentRegistry;
use Teknovate\VibeUi\Support\AssetPublisher;

test('chat components render split, left, and right alignments, grouped spacers, replies, size-16 attachments, reactions, and composer slots cleanly', function () {
    app()->setLocale('en');

    $attachments = [
        ['name' => 'mockup.png', 'type' => 'image/png', 'src' => 'https://example.com/mockup.png', 'size' => '420 KB'],
        ['name' => 'spec.pdf', 'type' => 'application/pdf', 'size' => '1.4 MB'],
    ];

    $html = Blade::render(<<<'BLADE'
<vibe:chat id="demo-chat" align="split" :surface="true" :autoScroll="true">
    <x-slot:header><span>Engineering Thread</span></x-slot:header>

    <vibe:chat.date label="Today" />

    <vibe:chat.bubble
        position="start"
        name="Sarah"
        role="Design"
        time="09:40"
        :avatar="['name' => 'Sarah', 'indicator' => 'online']"
        :attachments="$attachments"
        :reactions="[['emoji' => '🔥', 'count' => 2, 'active' => true]]"
    >
        Shared the mockup and PDF spec.
    </vibe:chat.bubble>

    <vibe:chat.bubble
        position="end"
        :grouped="true"
        name="You"
        time="09:41"
        status="error"
        id="failed-msg"
        :reply="['author' => 'Sarah', 'text' => 'Shared the mockup and PDF spec.']"
        :edited="true"
    >
        Looks great!
    </vibe:chat.bubble>

    <vibe:chat.typing position="start" name="Alex" label="writing reply" />

    <x-slot:composer>
        <vibe:textarea name="reply" placeholder="Reply here..." />
    </x-slot:composer>
</vibe:chat>
@stack('head')
BLADE, ['attachments' => $attachments]);

    expect($html)
        ->toContain('id="demo-chat"')
        ->toContain('vibe:chat="demo-chat"')
        ->toContain('vibe-chat-split')
        ->toContain('vibe-chat-row-start')
        ->toContain('vibe-chat-row-end')
        ->toContain('vibe-chat-avatar-spacer')
        ->toContain('vibe-chat-typing-dot')
        ->toContain('vibe-chat-date')
        ->toContain('size-16 rounded-xl')
        ->toContain('Engineering Thread')
        ->toContain('Sarah')
        ->toContain('Design')
        ->toContain('Edited')
        ->toContain('Failed to send')
        ->toContain('Retry sending')
        ->toContain('writing reply')
        ->toContain('window.VibeChatI18n')
        ->toContain('vibeImageLightbox')
        ->not->toContain('pill');

    $leftHtml = Blade::render('<vibe:chat align="left"><vibe:chat.bubble position="end">Left</vibe:chat.bubble></vibe:chat>');
    $rightHtml = Blade::render('<vibe:chat align="right"><vibe:chat.bubble position="start">Right</vibe:chat.bubble></vibe:chat>');
    $noTailHtml = Blade::render('<vibe:chat><vibe:chat.bubble :tail="false">Flat corner</vibe:chat.bubble></vibe:chat>');

    expect($leftHtml)->toContain('vibe-chat-left')
        ->and($rightHtml)->toContain('vibe-chat-right')
        ->and($noTailHtml)->not->toContain('vibe-chat-bubble-tail');
});

test('chat supports composer integrations with standard textarea and textarea.prompt cleanly', function () {
    app()->setLocale('en');

    $promptHtml = Blade::render(<<<'BLADE'
<vibe:chat :surface="true" align="split">
    <vibe:chat.bubble position="start" name="Copilot">Ask anything</vibe:chat.bubble>
    <x-slot:composer>
        <vibe:textarea.prompt name="prompt" filesName="attachments" :clearOnSubmit="true" />
    </x-slot:composer>
</vibe:chat>
BLADE);

    $emptyHtml = Blade::render('<vibe:chat locale="id" />');

    expect($promptHtml)
        ->toContain('vibe-chat-composer')
        ->toContain('vibe-textarea-prompt')
        ->and($emptyHtml)
        ->toContain(__('vibe/chat.empty_title', [], 'id'))
        ->toContain(__('vibe/chat.empty_desc', [], 'id'));
});

test('chat blade and js sources follow Vibe conventions without data- selectors or forbidden props', function () {
    $indexSource = File::get(resource_path('views/vibe/chat/index.blade.php'));
    $bubbleSource = File::get(resource_path('views/vibe/chat/bubble.blade.php'));
    $typingSource = File::get(resource_path('views/vibe/chat/typing.blade.php'));
    $dateSource = File::get(resource_path('views/vibe/chat/date.blade.php'));
    $jsSource = File::get(resource_path('js/vibe/chat.js'));

    expect($indexSource.$bubbleSource.$typingSource.$dateSource)
        ->toContain('resources/js/vibe/chat.js')
        ->not->toContain('data-')
        ->not->toContain('pill')
        ->not->toContain('variant="outline"');

    expect($jsSource)
        ->toContain('vibeChat')
        ->toContain('vibe:chat-reaction')
        ->toContain('vibe:chat-retry')
        ->toContain('vibe:chat-copy')
        ->not->toContain('data-');
});

test('AssetPublisher, InstallCommand, ComponentRegistry, and artisan publish support chat', function () {
    expect(AssetPublisher::COMPONENT_ASSET_MAP['chat'] ?? null)
        ->toBe(['js' => ['chat.js', 'image-lightbox.js']]);

    $assets = (new InstallCommand)->getVibeAssets();
    expect($assets)->toContain('resources/js/vibe/chat.js');

    $this->artisan('vibe:component', ['name' => 'chat', '--silent' => true])
        ->assertSuccessful();

    $registry = new ComponentRegistry(
        new BladePropParser,
        base_path('packages/vibe'),
        base_path(),
    );
    $schema = $registry->get('chat');

    expect($schema)->not->toBeNull()
        ->and($schema['category'] ?? null)->toBe('Data Display, Feedback & Utilities');
});

test('docs chat pages render 200 across en and id locales with alignment and composer sections', function () {
    foreach (['en', 'id'] as $locale) {
        $this->withSession(['locale' => $locale])
            ->get(route('docs.chat.index'))
            ->assertStatus(200)
            ->assertSee('vibe-chat-split', false)
            ->assertSee('vibe-chat-left', false)
            ->assertSee('vibe-chat-right', false)
            ->assertSee('chat-standard-textarea-input', false)
            ->assertSee('chat-ai-prompt-input', false)
            ->assertSee('php artisan vibe:component chat', false);
    }

    $enDocs = require base_path('lang/en/docs/chat.php');
    $idDocs = require base_path('lang/id/docs/chat.php');
    expect(array_keys(\Illuminate\Support\Arr::dot($enDocs)))
        ->toEqual(array_keys(\Illuminate\Support\Arr::dot($idDocs)));
});
