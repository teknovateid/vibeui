<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

test('vibe:range uses visible secondary fill, links description + error, adds ARIA & checkpoint focus ring', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:range
            id="cpu-limit"
            name="cpu[]"
            variant="secondary"
            label="CPU Limit"
            description="Max concurrent threads"
            error="Out of bounds"
            value-prefix=""
            value-suffix="%"
            :checkpoints="[25, 50, 75]"
        />
    BLADE);

    expect($html)
        ->toContain('id="cpu-limit"')
        ->toContain('--range-active-color: var(--destructive)')
        ->toContain('vibe:error="cpu-limit-error"')
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="cpu-limit-error cpu-limit-description"')
        ->toContain('id="cpu-limit-description"')
        ->toContain('focus-visible:ring-2 focus-visible:ring-ring');

    $secondaryHtml = Blade::render('<vibe:range id="sec-range" variant="secondary" label="Secondary" />');
    expect($secondaryHtml)
        ->toContain('--range-active-color: var(--secondary-foreground)');

    $vibeCss = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($vibeCss)
        ->toContain('box-shadow: 0 0 0 3px var(--ring);');
});

test('vibe:form exposes aria-busy and accessible confirm-password dialog semantics', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:form id="billing-form" action="/billing">
            <vibe:button type="submit">Save</vibe:button>
        </vibe:form>
    BLADE);

    expect($html)
        ->toContain(':aria-busy="loading ? \'true\' : null"')
        ->toContain('aria-labelledby="vibe-confirm-pwd-title-billing-form"')
        ->toContain('aria-describedby="vibe-confirm-pwd-desc-billing-form"')
        ->toContain('id="vibe-confirm-pwd-title-billing-form"')
        ->toContain('role="alert"');
});

test('vibe:select and vibe:select.remote default keyboard=true, emit accessible listbox/combobox wiring, and avoid remote selectItem DOM bug', function () {
    $selectHtml = Blade::render(<<<'BLADE'
        <vibe:select
            id="role-select"
            name="roles[]"
            label="Roles"
            description="Assign workspace roles"
            error="Role required"
            multiple
            searchable
            clearable
            required
        >
            <vibe:select.option value="admin" label="Admin" disabled />
        </vibe:select>
    BLADE);

    expect($selectHtml)
        ->toContain('\u0022keyboard\u0022:true')
        ->toContain('aria-labelledby="role-select-label"')
        ->toContain(':aria-controls="open ? \'role-select-listbox\' : null"')
        ->toContain('id="role-select-listbox"')
        ->toContain('aria-multiselectable="true"')
        ->toContain('aria-required="true"')
        ->toContain('aria-describedby="role-select-error role-select-description"')
        ->toContain('name="roles[]"')
        ->not->toContain('name="roles[][]"')
        ->toContain(':aria-disabled="isOptionDisabled')
        ->toContain('min-w-6 min-h-6');

    $remoteBlade = file_get_contents(resource_path('views/vibe/select/remote.blade.php'));
    expect($remoteBlade)
        ->toContain('if (items[0]) { items[0].click(); }')
        ->not->toContain('selectItem(items[0])')
        ->toContain('role="alert"')
        ->toContain('role="status" aria-live="polite"');
});

test('vibe:date-time emits dialog/grid/spinbutton ARIA, size-6 controls, disabled/readonly guards, and month mode support', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:date-time
            id="schedule-dt"
            name="schedule_at"
            label="Schedule"
            description="Select publishing time"
            error="Date required"
            type="datetime"
            required
            readonly
        />
    BLADE);

    expect($html)
        ->toContain('id="schedule-dt"')
        ->toContain('aria-haspopup="dialog"')
        ->toContain(':aria-controls="isOpen ? \'schedule-dt-panel\' : null"')
        ->toContain('id="schedule-dt-panel"')
        ->toContain('role="dialog"')
        ->toContain('aria-describedby="schedule-dt-error schedule-dt-description"')
        ->toContain('role="grid"')
        ->toContain('role="gridcell"')
        ->toContain('aria-live="polite"')
        ->toContain('role="spinbutton"')
        ->toContain('size-6')
        ->toContain('vibe:error="schedule-dt-error"');

    $dtJs = file_get_contents(resource_path('js/vibe/date-time.js'));
    expect($dtJs)
        ->toContain("if (this.mode === 'month')")
        ->toContain("onCalendarKeydown(e, date)")
        ->toContain('if (this.disabled || this.readonly)');
});
