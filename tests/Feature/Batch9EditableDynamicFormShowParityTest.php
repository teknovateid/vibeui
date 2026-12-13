<?php

use Illuminate\Support\Facades\Blade;

test('vibe:editable renders prefix/suffix when readonly/disabled, links error+description ARIA, and passes required to auto editors', function () {
    $readonlyHtml = Blade::render(<<<'BLADE'
        <vibe:editable id="ro-ed" name="handle" value="vibe" :readonly="true">
            <x-slot:prefix>@</x-slot:prefix>
            <x-slot:suffix>.dev</x-slot:suffix>
        </vibe:editable>
    BLADE);

    expect($readonlyHtml)
        ->toContain('vibe-editable-static')
        ->toContain('vibe-editable-prefix')
        ->toContain('@')
        ->toContain('vibe-editable-suffix')
        ->toContain('.dev');

    $errorHtml = Blade::render(
        '<vibe:editable id="err-ed" name="email" description="Public email" error="Invalid email address" value="bad" :required="true" />'
    );

    expect($errorHtml)
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="err-ed-description err-ed-error"')
        ->toContain('border-destructive')
        ->toContain('role="alert"')
        ->toContain('Invalid email address');

    $script = file_get_contents(resource_path('js/vibe/editable.js'));
    expect($script)
        ->toContain("config.type === 'datetime'")
        ->toContain("'datetime-local'")
        ->toContain('linkControlError')
        ->toContain("control.setAttribute('aria-invalid', shown ? 'true' : 'false')")
        ->toContain('if (!config.submitOnEnter) return;');
});

test('vibe:dynamic-form renders required, error message, polite announcer, variant button ARIA, and moveBefore progressive enhancement', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:dynamic-form
            id="df-parity"
            name="endpoints"
            label="Endpoints"
            description="Configured webhooks"
            error="At least one valid endpoint is required."
            :required="true"
            variant="bordered"
            :max="5"
            :schema="[
                ['name' => 'url', 'label' => 'URL', 'type' => 'input'],
                ['name' => 'active', 'label' => 'Active', 'type' => 'switch'],
                ['name' => 'verify', 'label' => 'Verify SSL', 'type' => 'checkbox'],
            ]"
        />
    BLADE);

    expect($html)
        ->toContain('role="status"')
        ->toContain('aria-live="polite"')
        ->toContain('Endpoints')
        ->toContain('At least one valid endpoint is required.')
        ->toContain('type="checkbox"')
        ->toContain('role="switch"')
        ->toContain('aria-label="')
        ->toContain('aria-expanded="true"')
        ->toContain('x-bind:disabled="!canAdd"')
        ->toContain('focus-visible:ring-2');

    $tableHtml = Blade::render(
        '<vibe:dynamic-form.item index="0" variant="table" :allow-reorder="true" :allow-duplicate="true" />'
    );

    expect($tableHtml)
        ->toContain('aria-label=')
        ->toContain('focus-visible:ring-2')
        ->toContain('aria-hidden="true"')
        ->toContain('x-bind:disabled="!canAdd"');

    $script = file_get_contents(resource_path('js/vibe/dynamic-form.js'));
    expect($script)
        ->toContain("Object.hasOwn(Element.prototype, 'moveBefore')")
        ->toContain('moveNodeBefore')
        ->toContain('focusTarget')
        ->toContain('announce(')
        ->toContain("btn.setAttribute('aria-expanded'");

    $css = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($css)
        ->toContain('.vibe-drag-handle')
        ->toContain('-webkit-user-select: none');
});

test('vibe:show and vibe:show.each support format/empty attributes, semantic list empty state, and prototype guards', function () {
    $showHtml = Blade::render(
        '<vibe:show key="invoice.total" format="currency" locale="id-ID" currency="IDR" empty="Rp 0" />'
    );

    expect($showHtml)
        ->toContain('vibe:show="invoice.total"')
        ->toContain('vibe:show:format="currency"')
        ->toContain('vibe:show:locale="id-ID"')
        ->toContain('vibe:show:currency="IDR"')
        ->toContain('vibe:show:empty="Rp 0"');

    $listHtml = Blade::render(<<<'BLADE'
        <vibe:show.each key="items" as="ul" empty="Kosong">
            <li vibe:show="title"></li>
        </vibe:show.each>
    BLADE);

    expect($listHtml)
        ->toContain('<ul')
        ->toContain('<li vibe:show:empty');

    $script = file_get_contents(resource_path('js/vibe/show.js'));
    expect($script)
        ->toContain("key === '__proto__'")
        ->toContain('Object.prototype.hasOwnProperty.call')
        ->toContain("el.getAttribute('vibe:show:format')")
        ->toContain("'aria-busy', 'true'")
        ->toContain("typeof alpineComponent.setValue === 'function'");
});
