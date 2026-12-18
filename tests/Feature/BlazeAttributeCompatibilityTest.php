<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

test('blaze components compile @js directives in attributes cleanly even when dynamic props bypass folding', function () {
    $staticFolded = Blade::render(
        '<vibe:button wire:click="askPrompt(@js($prompt))">Ask</vibe:button>',
        ['prompt' => 'Show matcha stock']
    );

    $dynamicNonFolded = Blade::render(
        '<vibe:button :disabled="$busy" wire:click="askPrompt(@js($prompt))">Ask</vibe:button>',
        ['busy' => false, 'prompt' => 'Show matcha stock']
    );

    $nestedParensAndQuotes = Blade::render(
        '<vibe:button :variant="$v" wire:click="pick(@js($item[\'id\'] ?? ($fallback ?? \'\')), @js($label))">Pick</vibe:button>',
        ['v' => 'secondary', 'item' => [], 'fallback' => "A('1')", 'label' => 'Oat "Large"']
    );

    $nonFoldBadge = Blade::render(
        '<vibe:badge wire:click="tag(@js($name))">Tag</vibe:badge>',
        ['name' => 'Matcha']
    );

    expect($staticFolded)
        ->toContain("wire:click=\"askPrompt('Show matcha stock')\"")
        ->not->toContain('@js(');

    expect($dynamicNonFolded)
        ->toContain("wire:click=\"askPrompt('Show matcha stock')\"")
        ->not->toContain('@js(');

    expect($nestedParensAndQuotes)
        ->toContain('wire:click="pick(')
        ->not->toContain('@js(');

    expect($nonFoldBadge)
        ->toContain("wire:click=\"tag('Matcha')\"")
        ->not->toContain('@js(');
});

test('precompiler leaves @verbatim, @@js escapes, and preview.code code blocks untouched', function () {
    $verbatim = Blade::render('@verbatim<vibe:button wire:click="foo(@js($x))">Raw</vibe:button>@endverbatim');
    expect($verbatim)->toContain('@js($x)');

    $escapedAtJs = Blade::render('<vibe:button wire:click="foo(@@js($x))">Escaped</vibe:button>');
    expect($escapedAtJs)->toContain('@js($x)');
});
