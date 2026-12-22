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

test('chat supports fullHeight, extras slot, persistent footer + retry, compact status, whitespace trim, and safe rich formatting', function () {
    app()->setLocale('en');

    $fullHeightHtml = Blade::render(<<<'BLADE'
<vibe:chat id="fh-chat" :surface="true" :fullHeight="true" :autoScroll="true">
    <x-slot:header><span>Header</span></x-slot:header>
    <vibe:chat.bubble
        id="err-bubble"
        position="end"
        status="error"
        errorMessage="MCP gateway timeout"
        :showStatusLabel="false"
    >
        Need stock check
        <x-slot:extras>
            <div class="rounded-lg border p-2">Recommended Product Card</div>
        </x-slot:extras>
        <x-slot:footer>
            <span>2 tool calls</span>
        </x-slot:footer>
    </vibe:chat.bubble>

    <vibe:chat.bubble id="sending-compact" position="end" status="sending" :showStatusLabel="false">
        Loading status check
    </vibe:chat.bubble>

    <vibe:chat.bubble id="trimmed-bubble">
        Hello indented world
    </vibe:chat.bubble>

    <vibe:chat.bubble id="preserved-bubble" :preserveWhitespace="true">
        Preserved line
    </vibe:chat.bubble>

    <vibe:chat.bubble id="rich-bubble" :rich="true">
        **Summary**:
        - Check [Docs](/docs/blade/chat)
        - Ignore [Bad](javascript:alert(1))
        - Code: `artisan vibe:sync`
        <script>alert('xss')</script>
    </vibe:chat.bubble>
</vibe:chat>
BLADE);

    expect($fullHeightHtml)
        ->toContain('vibe-chat-full-height')
        ->toContain('h-full min-h-0')
        ->toContain('flex flex-col')
        ->toContain('vibe-chat-optimistic-layer')
        ->toContain('wire:ignore')
        ->toContain('vibe-chat-extras w-full')
        ->toContain('Recommended Product Card')
        ->toContain('vibe-chat-status w-full')
        ->toContain('2 tool calls')
        ->toContain('MCP gateway timeout')
        ->toContain('Retry sending')
        ->toContain('vibe:chat-retry')
        ->toContain('<span class="sr-only">Sending...</span>')
        ->toContain('<div class="vibe-chat-text wrap-anywhere whitespace-pre-wrap">Hello indented world</div>')
        ->toContain('<strong>Summary</strong>')
        ->toContain('<ul><li>')
        ->toContain('<a href="/docs/blade/chat"')
        ->toContain('<code>artisan vibe:sync</code>')
        ->not->toContain('<script>')
        ->not->toContain('javascript:')
        ->not->toContain('data-');

    $autoBoundedHtml = Blade::render(<<<'BLADE'
<vibe:chat :surface="true" class="h-[420px]">
    <vibe:chat.bubble>Hi</vibe:chat.bubble>
    <x-slot:composer>
        <vibe:textarea.prompt id="bounded-prompt" name="bounded_prompt" :mentions="[['id' => 'm1', 'label' => 'Matcha']]" />
    </x-slot:composer>
</vibe:chat>
BLADE);
    expect($autoBoundedHtml)
        ->toContain('vibe-chat-bounded')
        ->toContain('vibe-chat-surface border border-border bg-card text-card-foreground shadow-2xs overflow-visible')
        ->toContain('vibe-chat-composer relative z-20')
        ->toContain('flex flex-col')
        ->toContain('min-h-0');

    $docsHtml = view('docs.chat.index')->render();
    expect($docsHtml)
        ->toContain('h-160')
        ->toContain('h-150')
        ->toContain('id="chat-composer-styles-demo"')
        ->toContain('id="chat-composer-styles-prompt"')
        ->toContain('id="chat-fullheight-prompt"')
        ->toContain('id="chat-fullheight-prompt-files"')
        ->toContain('accept="image/*,.pdf,.md,.txt"')
        ->toContain('Attach files from device')
        ->toContain('mentionTriggers')
        ->toContain('\u0022@\u0022,\u0022\\\\\\/\u0022,\u0022#\u0022')
        ->toContain('stock-report')
        ->toContain('menu-musiman')
        ->not->toContain('::variant=');

    $jsSource = File::get(resource_path('js/vibe/chat.js'));
    expect($jsSource)
        ->toContain('ResizeObserver')
        ->toContain('addOptimisticMessage')
        ->toContain('clearOptimisticMessages')
        ->toContain('editMessage')
        ->toContain('deleteMessage')
        ->toContain('triggerAction')
        ->toContain('vibe:chat-optimistic')
        ->toContain('vibe:chat-scroll')
        ->not->toContain('data-');

    $actionsHtml = Blade::render(<<<'BLADE'
<vibe:chat id="actions-chat">
    <vibe:chat.bubble
        id="msg-actions"
        position="end"
        status="error"
        errorMessage="Timeout menghubungi server."
        :copyable="true"
        :editable="true"
        :deletable="true"
        actionsVisibility="always"
        :actionButtons="[
            ['label' => 'Pin', 'action' => 'pin'],
            ['label' => 'Open', 'href' => '/docs/blade/chat'],
        ]"
    >
        Pesan dapat diedit
        <x-slot:actions>
            <button type="button">Regenerate</button>
        </x-slot:actions>
    </vibe:chat.bubble>
</vibe:chat>
BLADE);

    expect($actionsHtml)
        ->toContain('vibe-chat-bubble-row')
        ->toContain('vibe-chat-actions')
        ->toContain('opacity-100')
        ->toContain('vibe:chat-copy')
        ->toContain('vibe:chat-edit')
        ->toContain('vibe:chat-delete')
        ->toContain('vibe:chat-action')
        ->toContain('Pin')
        ->toContain('href="/docs/blade/chat"')
        ->toContain('Regenerate')
        ->toContain('<line x1="12" y1="7.5" x2="12" y2="12.75" />')
        ->toContain('<circle cx="12" cy="16.25" r="1.15" fill="currentColor" stroke="none" />')
        ->not->toContain('M12 8v4M12 16h.01')
        ->not->toContain('data-');

    $dropdownHtml = Blade::render(<<<'BLADE'
<vibe:chat id="dropdown-actions-chat">
    <vibe:chat.bubble
        id="msg-dropdown"
        position="end"
        :copyable="true"
        :editable="true"
        :deletable="true"
        actionsVisibility="always"
        actionsLayout="dropdown"
        :actionButtons="[['label' => 'Pin pesan', 'action' => 'pin', 'icon' => 'pin']]"
    >
        Dropdown menu actions
    </vibe:chat.bubble>

    <vibe:chat.bubble
        id="msg-split"
        position="start"
        :copyable="true"
        :editable="true"
        :deletable="true"
        actionsLayout="split"
        :actionButtons="[['label' => 'Regenerate', 'action' => 'regenerate', 'icon' => 'refresh']]"
    >
        Split capsule actions
    </vibe:chat.bubble>

    <vibe:chat.bubble
        id="msg-dynamic-ai"
        position="start"
        :copyable="true"
        actionsLayout="below"
        buttonsPlacement="inside"
        :buttons="[
            ['label' => 'Approve AI', 'action' => 'approve', 'variant' => 'primary', 'icon' => 'check', 'payload' => ['qty' => 2]],
            ['label' => 'Variants', 'type' => 'dropdown', 'variant' => 'secondary', 'icon' => 'sliders', 'items' => [
                ['label' => 'Oat Milk', 'action' => 'set-variant', 'payload' => ['variant' => 'oat'], 'icon' => 'sparkles'],
                ['separator' => true],
                ['label' => 'Regular', 'action' => 'set-variant', 'payload' => ['variant' => 'regular']],
            ]],
            ['type' => 'pill', 'label' => 'Docs', 'action' => 'docs', 'variant' => 'secondary'],
            ['type' => 'icon', 'title' => 'Like', 'action' => 'like', 'icon' => 'thumbs-up'],
            ['type' => 'link', 'label' => 'Recipe', 'href' => '/docs/blade/chat'],
            ['label' => 'Locked', 'action' => 'locked', 'disabled' => true],
            ['label' => 'Running', 'action' => 'running', 'loading' => true],
        ]"
    >
        AI confirmation message
    </vibe:chat.bubble>

    <vibe:chat.bubble id="msg-slot-buttons" buttonsPlacement="below">
        Custom button slot
        <x-slot:buttons>
            <vibe:button size="xs" variant="secondary">Custom CTA</vibe:button>
        </x-slot:buttons>
    </vibe:chat.bubble>
</vibe:chat>
BLADE);

    expect($dropdownHtml)
        ->toContain('vibe-dropdown')
        ->toContain('vibe-dropdown-popover')
        ->toContain('bg-transparent border-0 p-0 overflow-visible')
        ->toContain('vibe-dropdown-divider')
        ->toContain('role="menu"')
        ->toContain('role="menuitem"')
        ->toContain('More actions')
        ->toContain('Pin pesan')
        ->toContain('<hr aria-hidden="true"')
        ->toContain('vibe-chat-actions-capsule')
        ->toContain('vibe-chat-actions-below')
        ->toContain('vibe-chat-buttons-inside')
        ->toContain('vibe-chat-buttons-below')
        ->toContain('Approve AI')
        ->toContain('Oat Milk')
        ->toContain('rounded-full')
        ->toContain('aria-label="Like"')
        ->toContain('href="/docs/blade/chat"')
        ->toContain('disabled')
        ->toContain('is-loading')
        ->toContain('Custom CTA')
        ->not->toContain('data-');

    $replyAndSurfaceHtml = Blade::render(<<<'BLADE'
<vibe:chat
    id="surface-variants-chat"
    :surface="true"
    headerVariant="transparent"
    composerVariant="transparent"
    footerVariant="transparent"
>
    <x-slot:header><span>Header</span></x-slot:header>
    <vibe:chat.bubble
        id="reply-target-1"
        position="start"
        name="Nina"
    >
        Original message
    </vibe:chat.bubble>
    <vibe:chat.bubble
        id="reply-inset-msg"
        position="end"
        replyStyle="inset"
        :reply="[
            'id' => 'reply-target-1',
            'author' => 'Nina',
            'time' => '10:02',
            'text' => 'Original message',
            'attachment' => 'audit.pdf',
            'image' => 'https://example.com/thumb.jpg',
        ]"
    >
        Inset reply
    </vibe:chat.bubble>
    <vibe:chat.bubble
        id="reply-above-msg"
        position="start"
        replyStyle="above"
        :reply="['author' => 'Nina', 'text' => 'Above quote']"
    >
        Above reply
    </vibe:chat.bubble>
    <vibe:chat.bubble
        id="reply-minimal-msg"
        position="end"
        replyStyle="minimal"
        :reply="['author' => 'Nina', 'text' => 'Minimal quote']"
    >
        Minimal reply
    </vibe:chat.bubble>
    <x-slot:composer>
        <vibe:textarea.prompt id="transparent-prompt" name="tp" variant="transparent" />
    </x-slot:composer>
    <x-slot:footer><span>Footer text</span></x-slot:footer>
</vibe:chat>

<vibe:chat
    id="floating-glass-chat"
    :surface="false"
    composerVariant="floating"
    footerVariant="glass"
>
    <vibe:chat.bubble>Body</vibe:chat.bubble>
    <x-slot:composer>
        <vibe:textarea.prompt id="glass-prompt" name="gp" variant="glass" />
    </x-slot:composer>
    <x-slot:footer><span>Glass footer</span></x-slot:footer>
</vibe:chat>
BLADE);

    expect($replyAndSurfaceHtml)
        ->toContain('vibe-chat-reply-inset')
        ->toContain('vibe-chat-reply-above')
        ->toContain('vibe-chat-reply-minimal')
        ->toContain('vibe:chat-reply-click')
        ->toContain('audit.pdf')
        ->toContain('https://example.com/thumb.jpg')
        ->not->toContain('border-l-2')
        ->toContain('vibe-chat-header shrink-0 px-4 py-3 border-b-0 bg-transparent')
        ->toContain('vibe-chat-composer relative z-20 shrink-0 p-3 sm:p-4 border-t-0 bg-transparent')
        ->toContain('vibe-chat-footer shrink-0 px-4 py-2.5 border-t-0 bg-transparent')
        ->toContain('bg-transparent border border-border/70')
        ->toContain('from-background via-background/85 to-transparent')
        ->toContain('bg-card/65 backdrop-blur-md')
        ->not->toContain('data-');

    $docsFullHtml = view('docs.chat.index')->render();
    expect($docsFullHtml)
        ->toContain('id="variants"')
        ->toContain('id="replies"')
        ->toContain('id="bubble-actions"')
        ->toContain('id="composer-styles"')
        ->toContain('chat-sizes-demo')
        ->toContain('chat-replies-demo')
        ->toContain('chat-actions-layouts-demo')
        ->toContain('chat-composer-styles-demo');
});

test('chat supports modular header, content, and footer subcomponents with @aware inheritance and overrides', function () {
    $composedHtml = Blade::render(<<<'BLADE'
<vibe:chat id="composed-chat" align="left" gap="sm">
    <vibe:chat.header variant="transparent">
        <span>AI Header</span>
    </vibe:chat.header>
    <vibe:chat.content>
        <vibe:chat.bubble position="end" name="You">Hello modular world</vibe:chat.bubble>
    </vibe:chat.content>
    <vibe:chat.footer variant="floating">
        <vibe:textarea.prompt id="composed-prompt" name="composed_prompt" variant="glass" />
    </vibe:chat.footer>
</vibe:chat>
BLADE);

    expect($composedHtml)
        ->toContain('vibe-chat relative w-full')
        ->toContain('vibe-chat-surface')
        ->toContain('vibe-chat-header shrink-0 px-4 py-3 border-b-0 bg-transparent')
        ->toContain('vibe-chat-content vibe-chat-log vibe-chat-left')
        ->toContain('gap-2')
        ->toContain('x-ref="log"')
        ->toContain('x-ref="optimistic"')
        ->toContain('vibe-chat-footer vibe-chat-footer-floating absolute inset-x-0 bottom-0 z-20 shrink-0')
        ->toContain('pointer-events-none')
        ->toContain('from-card via-card/85 to-transparent')
        ->toContain('Hello modular world')
        ->not->toContain('data-');

    $floatingHeaderHtml = Blade::render(<<<'BLADE'
<vibe:chat id="floating-hdr-chat">
    <vibe:chat.header variant="floating"><span>Float Header</span></vibe:chat.header>
    <vibe:chat.content><vibe:chat.bubble>Body</vibe:chat.bubble></vibe:chat.content>
</vibe:chat>
BLADE);

    expect($floatingHeaderHtml)
        ->toContain('vibe-chat-header-floating absolute inset-x-3 top-3 z-20 rounded-xl')
        ->toContain('bg-card/85 backdrop-blur-md')
        ->not->toContain('data-');

    expect(substr_count($composedHtml, 'role="log"'))->toBe(1);
    expect(substr_count($composedHtml, 'class="vibe-chat-header'))->toBe(1);
    expect(substr_count($composedHtml, 'class="vibe-chat-footer'))->toBe(1);

    $overrideEmptyHtml = Blade::render(<<<'BLADE'
<vibe:chat id="composed-override-chat" align="left" emptyTitle="Parent Empty">
    <vibe:chat.content align="right" class="p-6" emptyDescription="Custom empty override"></vibe:chat.content>
</vibe:chat>
BLADE);

    expect($overrideEmptyHtml)
        ->toContain('vibe-chat-content vibe-chat-log vibe-chat-right')
        ->toContain('p-6')
        ->not->toContain('p-4')
        ->toContain('Parent Empty')
        ->toContain('Custom empty override')
        ->not->toContain('align="right"')
        ->not->toContain('emptyDescription=')
        ->not->toContain('data-');

    foreach (['header', 'content', 'footer'] as $part) {
        $src = File::get(resource_path("views/vibe/chat/{$part}.blade.php"));
        expect($src)->not->toContain('data-');
    }

    $customClassHtml = Blade::render(<<<'BLADE'
<vibe:chat id="custom-class-chat">
    <vibe:chat.bubble class="text-lg rounded-none px-6" wrapperClass="mt-4" wire:key="msg-custom">Custom styled</vibe:chat.bubble>
    <vibe:chat.typing class="rounded-full px-5" wrapperClass="mt-2" />
</vibe:chat>
BLADE);

    expect($customClassHtml)
        ->toMatch('/class="[^"]*vibe-chat-row[^"]*mt-4[^"]*"/s')
        ->toContain('wire:key="msg-custom"')
        ->toMatch('/class="[^"]*\bvibe-chat-bubble\s[^"]*text-lg[^"]*rounded-none[^"]*px-6[^"]*"/s')
        ->toMatch('/class="[^"]*vibe-chat-row[^"]*vibe-chat-typing[^"]*mt-2[^"]*"/s')
        ->toMatch('/class="[^"]*\bvibe-chat-bubble\s[^"]*rounded-full[^"]*px-5[^"]*"/s');

    preg_match('/<div[^>]*wire:key="msg-custom"[^>]*>.*?<div[^>]*class="([^"]*\bvibe-chat-bubble\s[^"]*)"/s', $customClassHtml, $bubbleMatch);
    expect($bubbleMatch[1] ?? '')
        ->toContain('text-lg', 'rounded-none', 'px-6')
        ->not->toContain('text-sm')
        ->not->toContain('rounded-2xl')
        ->not->toContain('rounded-tl-xs')
        ->not->toContain('px-3.5');
});

it('routes width and margin tokens from class on chat bubble without maxWidth prop', function () {
    $html = Blade::render(<<<'BLADE'
<vibe:chat id="width-chat">
    <vibe:chat.bubble wire:key="msg-default">Default width</vibe:chat.bubble>
    <vibe:chat.bubble class="max-w-[60%] mt-3 text-lg" wire:key="msg-routed">Routed tokens</vibe:chat.bubble>
</vibe:chat>
BLADE);

    preg_match('/<div[^>]*wire:key="msg-default"[^>]*>.*?<div[^>]*class="([^"]*\bvibe-chat-col\b[^"]*)"/s', $html, $defaultCol);
    expect($defaultCol[1] ?? '')->toContain('max-w-[85%]', 'sm:max-w-[75%]');

    preg_match('/<div[^>]*wire:key="msg-routed"[^>]*class="([^"]*\bvibe-chat-row\b[^"]*)"/s', $html, $routedRow);
    expect($routedRow[1] ?? '')->toContain('mt-3');

    preg_match('/<div[^>]*wire:key="msg-routed"[^>]*>.*?<div[^>]*class="([^"]*\bvibe-chat-col\b[^"]*)"/s', $html, $routedCol);
    expect($routedCol[1] ?? '')
        ->toContain('max-w-[60%]')
        ->not->toContain('max-w-[85%]')
        ->not->toContain('sm:max-w-[75%]');

    preg_match('/<div[^>]*wire:key="msg-routed"[^>]*>.*?<div[^>]*class="([^"]*\bvibe-chat-bubble\s[^"]*)"/s', $html, $routedBubble);
    expect($routedBubble[1] ?? '')
        ->toContain('text-lg')
        ->not->toContain('max-w-[60%]')
        ->not->toContain('mt-3');
});

it('gates smooth new-message entry animations behind vibe-chat-ready with reduced-motion support', function () {
    $html = Blade::render('<vibe:chat id="animated-chat"><vibe:chat.bubble>Hello</vibe:chat.bubble></vibe:chat>');

    expect($html)
        ->toContain(':class="{ \'vibe-chat-ready\': ready }"')
        ->not->toContain('data-');

    $css = File::get(resource_path('css/vibe/vibe.css'));
    expect($css)
        ->toContain('.vibe-chat-ready :where(.vibe-chat-row, .vibe-chat-date):not(.vibe-chat-no-enter)')
        ->toContain('@starting-style')
        ->toContain('--vibe-chat-enter-x')
        ->toContain('translate: none;')
        ->toContain('scale: none;')
        ->toContain('prefers-reduced-motion: reduce');

    $js = File::get(resource_path('js/vibe/chat.js'));
    expect($js)
        ->toContain('ready: false')
        ->toContain('this.ready = true')
        ->toContain('vibe-chat-no-enter');
});
