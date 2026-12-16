<?php

use Illuminate\Support\Facades\Blade;

test('sheet renders default and card variant with card colors', function ($variant) {
    $html = Blade::render(
        '<vibe:sheet id="test-sheet" variant="' . $variant . '">Content</vibe:sheet>'
    );

    expect($html)
        ->toContain('bg-card')
        ->toContain('text-card-foreground')
        ->toContain('border-border');
})->with(['default', 'card']);

test('sheet renders sidebar variant with sidebar colors', function () {
    $html = Blade::render(
        '<vibe:sheet id="test-sidebar-sheet" variant="sidebar">Content</vibe:sheet>'
    );

    expect($html)
        ->toContain('bg-sidebar')
        ->toContain('text-sidebar-foreground')
        ->toContain('border-sidebar-border')
        ->toContain('sheet-variant-sidebar');
});

test('sheet renders muted variant with respective colors', function () {
    $mutedHtml = Blade::render(
        '<vibe:sheet id="test-muted-sheet" variant="muted">Content</vibe:sheet>'
    );
    expect($mutedHtml)
        ->toContain('bg-muted')
        ->toContain('text-muted-foreground');
});

test('sheet header and footer support variant sidebar styling', function () {
    $html = Blade::render(
        <<<'BLADE'
        <vibe:sheet id="test-sub-sheet" variant="sidebar">
            <vibe:sheet.header>Header</vibe:sheet.header>
            <vibe:sheet.content>Content</vibe:sheet.content>
            <vibe:sheet.footer>Footer</vibe:sheet.footer>
        </vibe:sheet>
        BLADE
    );

    expect($html)
        ->toContain('group-[.vibe-sheet-variant-sidebar]/sheet:border-sidebar-border');
});

test('sheet with position right uses right: 0 in inner styling', function () {
    $html = Blade::render(
        '<vibe:sheet id="test-right-sheet" position="right" layout="fixed" default-size="400">Content</vibe:sheet>'
    );

    expect($html)
        ->toContain('top: 0; right: 0; bottom: 0; width: 400px')
        ->toContain('top: 0; right: 0; bottom: 0; width: ${size}px');
});

test('sheet defaults to fixed full height drawer with backdrop and collapsed state', function () {
    $html = Blade::render(
        '<vibe:sheet id="demo-sheet-basic" position="right" behavior="collapsible" :defaultSize="320">Content</vibe:sheet>'
    );

    expect($html)
        ->toContain('fixed right-0 top-0 bottom-0 h-dvh shadow-2xl')
        ->toContain('sheet-fixed')
        ->toContain('is-collapsed')
        ->toContain('sheet-dismissible')
        ->toContain('x-teleport="body"')
        ->toContain('backdrop-blur-xs');
});

test('sheet supports size presets', function () {
    $htmlSm = Blade::render(
        '<vibe:sheet id="test-sm" size="sm">Content</vibe:sheet>'
    );
    expect($htmlSm)->toContain('width: 300px');

    $htmlMd = Blade::render(
        '<vibe:sheet id="test-md" size="md">Content</vibe:sheet>'
    );
    expect($htmlMd)->toContain('width: 380px');

    $htmlLg = Blade::render(
        '<vibe:sheet id="test-lg" size="lg">Content</vibe:sheet>'
    );
    expect($htmlLg)->toContain('width: 500px');
});

test('sheet with layout relative defaults to expanded state without backdrop', function () {
    $html = Blade::render(
        '<vibe:sheet id="test-relative-sheet" layout="relative">Content</vibe:sheet>'
    );

    expect($html)
        ->toContain('sheet-relative')
        ->toContain('is-expanded')
        ->not->toContain('sheet-dismissible')
        ->not->toContain('x-teleport="body"');
});

test('sheet applies responsive mobile width constraint on sidebar variant and supports mobileSize prop', function () {
    $htmlSidebar = Blade::render(
        '<vibe:sheet id="test-mobile-sheet" variant="sidebar" position="left" layout="relative">Content</vibe:sheet>'
    );

    expect($htmlSidebar)
        ->toContain('max-w-[calc(100vw-3rem)]')
        ->toContain('md:max-w-full')
        ->toContain('\u0022mobileSize\u0022:\u0022280\u0022');

    $htmlCustom = Blade::render(
        '<vibe:sheet id="test-custom-mobile" position="left" layout="relative" mobileSize="260">Content</vibe:sheet>'
    );

    expect($htmlCustom)
        ->toContain('\u0022mobileSize\u0022:\u0022260\u0022');
});

test('sheet supports mobileSize full and w-full class on mobile with max-w on larger screens', function () {
    $htmlFull = Blade::render(
        '<vibe:sheet id="test-full-sheet" position="right" layout="absolute" mobileSize="full" class="w-full sm:max-w-md">Content</vibe:sheet>'
    );

    expect($htmlFull)
        ->toContain('\u0022mobileSize\u0022:\u0022full\u0022')
        ->toContain('w-full')
        ->toContain('sm:max-w-md')
        ->not->toContain('max-w-[calc(100vw-3rem)]');
});

test('sheet with dismissibleButton false does not render outer floating close button', function () {
    $htmlWithoutBtn = Blade::render(
        '<vibe:sheet id="test-no-dismiss-btn" layout="absolute" :dismissibleButton="false"><vibe:sheet.header>Header</vibe:sheet.header></vibe:sheet>'
    );

    expect($htmlWithoutBtn)
        ->not->toContain('absolute top-3 inset-e-3 z-30');
});

test('overlay sheet suppresses floating dismiss button automatically when header already renders vibe:sheet.close', function () {
    $htmlWithHeaderClose = Blade::render(
        '<vibe:sheet id="test-single-close" layout="fixed" position="right"><vibe:sheet.header><div class="flex items-center justify-between"><span>Header</span><vibe:sheet.close /></div></vibe:sheet.header><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>'
    );
    $htmlWithoutHeaderClose = Blade::render(
        '<vibe:sheet id="test-auto-close" layout="fixed" position="right"><vibe:sheet.header>Header</vibe:sheet.header><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>'
    );

    expect(substr_count($htmlWithHeaderClose, 'vibe-sheet-close'))->toBe(1)
        ->and(substr_count($htmlWithoutHeaderClose, 'vibe-sheet-close'))->toBe(1);
});

test('sheet delegates logic to vibeSheet module in both teleport and non-teleport modes', function () {
    $htmlTeleport = Blade::render(
        '<vibe:sheet id="test-teleport-sheet" layout="fixed">Content</vibe:sheet>'
    );
    $htmlRelative = Blade::render(
        '<vibe:sheet id="test-relative-sheet" layout="relative">Content</vibe:sheet>'
    );

    expect($htmlTeleport)
        ->toContain('window.vibeSheet(')
        ->toContain('x-teleport="body"')
        ->not->toContain('doResize(e)');

    expect($htmlRelative)
        ->toContain('window.vibeSheet(')
        ->not->toContain('x-teleport="body"')
        ->not->toContain('doResize(e)');

    $sheetJs = file_get_contents(resource_path('js/vibe/sheet.js'));
    expect($sheetJs)
        ->toContain('function vibeSheet(')
        ->toContain('window.vibeSheet')
        ->toContain('vibe-sheet-ready');
});

test('sheet allows overflow when expanded or minified so dropdowns and popovers are not clipped', function () {
    $relativeHtml = Blade::render(
        '<vibe:sheet id="test-sidebar-overflow" variant="sidebar" position="left" layout="relative" behavior="minify">Content</vibe:sheet>'
    );
    $fixedHtml = Blade::render(
        '<vibe:sheet id="test-fixed-overflow" position="right" layout="fixed">Content</vibe:sheet>'
    );

    expect($relativeHtml)
        ->toContain('overflow-visible group-[.is-collapsed]/sheet:overflow-hidden')
        ->not->toContain('group-[.is-minified]/sheet:overflow-visible');

    expect($fixedHtml)
        ->toContain('overflow-visible group-[.is-collapsed]/sheet:overflow-hidden')
        ->not->toContain('group-[.is-minified]/sheet:overflow-visible');
});

test('resizable sheet supports customizable in-sheet handle, both handles, and custom edge SVG slot', function () {
    $edgeOnlyHtml = Blade::render(
        '<vibe:sheet id="test-edge-handle" layout="relative" position="left" :resizable="true"><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>'
    );
    $customInSheetHtml = Blade::render(
        '<vibe:sheet id="test-custom-handle" layout="absolute" position="bottom" :resizable="true"><vibe:sheet.handle><svg class="custom-grip" /></vibe:sheet.handle><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>'
    );
    $bothHandlesHtml = Blade::render(
        '<vibe:sheet id="test-both-handles" layout="relative" position="left" :resizable="true" resizeHandle="both"><vibe:sheet.handle /><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>'
    );
    $customEdgeSlotHtml = Blade::render(
        '<vibe:sheet id="test-edge-slot" layout="relative" position="left" :resizable="true"><x-slot:resizeHandle><svg class="edge-svg" /></x-slot:resizeHandle><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>'
    );

    expect($edgeOnlyHtml)
        ->toContain('vibe-sheet-resize-handle')
        ->not->toContain('vibe-sheet-custom-handle');

    expect($customInSheetHtml)
        ->toContain('vibe-sheet-custom-handle')
        ->toContain('inline-flex w-fit')
        ->toContain('custom-grip')
        ->not->toContain('vibe-sheet-resize-handle');

    expect(preg_match('/<div[^>]*vibe-sheet-custom-handle[^>]*>/', $customInSheetHtml, $handleMatch))->toBe(1)
        ->and($handleMatch[0])
        ->toContain('inline-flex w-fit')
        ->not->toContain('w-full');

    expect($bothHandlesHtml)
        ->toContain('vibe-sheet-custom-handle')
        ->toContain('vibe-sheet-resize-handle');

    expect($customEdgeSlotHtml)
        ->toContain('vibe-sheet-resize-handle')
        ->toContain('top-1/2 -translate-y-1/2')
        ->toContain('edge-svg')
        ->not->toContain('top-0 bottom-0');
});

