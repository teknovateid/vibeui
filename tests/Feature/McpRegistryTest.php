<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Teknovate\VibeUi\Mcp\Parsers\BladePropParser;
use Teknovate\VibeUi\Mcp\Registry\VibeMetadataRegistry;

test('BladePropParser safely parses @props defaults, inline comments, @aware, slots, and @vite assets', function () {
    $parser = new BladePropParser;

    $template = <<<'BLADE'
@blaze(fold: true)

@props([
    'variant' => 'primary', // primary, outline, ghost
    'size' => 'md',
    'disabled' => false,
    'items' => ['a', 'b'],
])

@aware(['groupVariant' => 'default'])

@pushOnce('head', 'test')
    @vite(['resources/js/vibe/test.js'])
@endPushOnce

<div>
    @isset($header)
        <header>{{ $header }}</header>
    @endisset
    {{ $slot }}
</div>
BLADE;

    $parsed = $parser->parse($template);

    expect($parsed['blaze'])->toBe('fold: true')
        ->and($parsed['has_default_slot'])->toBeTrue()
        ->and($parsed['slots'])->toContain('header')
        ->and($parsed['assets'])->toBe(['resources/js/vibe/test.js']);

    $propsByName = collect($parsed['props'])->keyBy('name');
    expect($propsByName->get('variant'))->toMatchArray([
        'name' => 'variant',
        'default' => 'primary',
        'description' => 'primary, outline, ghost',
        'aware' => false,
    ])
        ->and($propsByName->get('disabled')['default'])->toBeFalse()
        ->and($propsByName->get('groupVariant')['aware'])->toBeTrue();
});

test('ComponentRegistry discovers components, subcomponents, and local overrides safely', function () {
    $registry = app(VibeMetadataRegistry::class);

    $button = $registry->components->get('vibe:button');
    expect($button)->not->toBeNull()
        ->and($button['tag'])->toBe('vibe:button')
        ->and(array_column($button['props'], 'name'))->toContain('variant', 'size', 'loading')
        ->and(array_column($button['subcomponents'], 'tag'))->toContain('vibe:button.delete', 'vibe:button.edit');

    $selectRemote = $registry->components->get('select.remote');
    expect($selectRemote)->not->toBeNull()
        ->and(array_column($selectRemote['props'], 'name'))->toContain('api', 'headers', 'params', 'credentials', 'beforeRequest');

    // Path traversal or invalid tag names must be rejected
    expect($registry->components->get('../../.env'))->toBeNull()
        ->and($registry->components->get(''))->toBeNull();
});

test('ComponentRegistry prefers host published views over package defaults in isolated workspace', function () {
    $tempRoot = sys_get_temp_dir().'/vibe_mcp_override_'.uniqid();
    File::makeDirectory($tempRoot.'/resources/views/vibe/badge', 0755, true);
    File::put($tempRoot.'/resources/views/vibe/badge/index.blade.php', "@props(['customTone' => 'brand'])\n<span>{{ \$slot }}</span>");

    try {
        $registry = new VibeMetadataRegistry(base_path('packages/vibe'), $tempRoot);
        $badge = $registry->components->get('badge');

        expect($badge)->not->toBeNull()
            ->and($badge['source_origin'])->toBe('host_published')
            ->and(array_column($badge['props'], 'name'))->toBe(['customTone']);
    } finally {
        File::deleteDirectory($tempRoot);
    }
});

test('LayoutRegistry and ThemeAndGuideRegistry extract layouts and CSS light/dark tokens', function () {
    $registry = app(VibeMetadataRegistry::class);

    $layouts = $registry->layouts->list(false);
    $builtInNames = array_column($layouts['built_in_panel_layouts'], 'name');
    $authNames = array_column($layouts['built_in_auth_layouts'], 'name');

    expect($builtInNames)->toContain('base', 'sidebar', 'sidebar-classic', 'topbar')
        ->and($authNames)->toContain('card', 'simple', 'split');

    $tokens = $registry->guides->themeTokens('both');
    expect($tokens['tokens']['light'])->toHaveKeys(['--background', '--foreground', '--primary', '--sidebar', '--header'])
        ->and($tokens['tokens']['dark'])->toHaveKeys(['--background', '--foreground', '--primary', '--sidebar', '--header'])
        ->and($tokens['tailwind_theme_inline'])->toHaveKeys(['--color-primary', '--color-background']);
});
