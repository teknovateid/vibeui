<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

test('blade accordion includes aria-hidden chevron, explicit aria-expanded, non-collapsible guard, and separated overflow-hidden', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:accordion type="multiple" :collapsible="false" variant="separated" selected="a">
            <vibe:accordion.item value="a" title="Alpha">Alpha content</vibe:accordion.item>
            <vibe:accordion.item value="b" title="Beta">Beta content</vibe:accordion.item>
        </vibe:accordion>
    BLADE);

    expect($html)
        ->toContain('if (!this.collapsible && this.selected.length <= 1) return;')
        ->toContain('overflow-hidden\': variant === \'separated\' || variant === \'card\'')
        ->toContain(':aria-expanded="isOpen(itemValue) ? \'true\' : \'false\'"')
        ->toContain(':aria-disabled="(!collapsible && isOpen(itemValue)')
        ->toContain('<span')
        ->toContain('aria-hidden="true"')
        ->not->toContain('arrowLeft');
});

test('blade tabs expose accessible tablist label, aria-hidden icons, active-only panel tabindex, and scrollIntoView', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:tabs selected="one">
            <vibe:tabs.list label="Account Sections">
                <vibe:tabs.tab name="one">
                    <x-slot:icon><svg class="size-4"><path d="M0 0h24v24H0z"/></svg></x-slot:icon>
                    One
                </vibe:tabs.tab>
                <vibe:tabs.tab name="two">Two</vibe:tabs.tab>
            </vibe:tabs.list>
            <vibe:tabs.panel name="one">Panel One</vibe:tabs.panel>
            <vibe:tabs.panel name="two">Panel Two</vibe:tabs.panel>
        </vibe:tabs>
    BLADE);

    expect($html)
        ->toContain('aria-label="Account Sections"')
        ->toContain('aria-hidden="true"')
        ->toContain(':tabindex="activeTab === \'one\' ? \'0\' : null"')
        ->toContain(':tabindex="activeTab === \'two\' ? \'0\' : null"')
        ->toContain('this.mobileMode === \'scroll\'')
        ->toContain('prefers-reduced-motion: reduce');
});

test('blade stepper provides aria-orientation, keyboard roving handlers, aria-controls, active-only panel tabindex, and disabled step skipping', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:stepper orientation="vertical">
            <vibe:stepper.header>
                <vibe:stepper.step step="1" title="Account" />
                <vibe:stepper.step step="2" title="Skipped" :disabled="true" />
                <vibe:stepper.step step="3" title="Review" />
            </vibe:stepper.header>
            <vibe:stepper.panels>
                <vibe:stepper.panel step="1">Body 1</vibe:stepper.panel>
                <vibe:stepper.panel step="2">Body 2</vibe:stepper.panel>
                <vibe:stepper.panel step="3">Body 3</vibe:stepper.panel>
            </vibe:stepper.panels>
            <vibe:stepper.actions>
                <vibe:stepper.previous />
                <vibe:stepper.next />
                <vibe:stepper.finish />
            </vibe:stepper.actions>
        </vibe:stepper>
    BLADE);

    expect($html)
        ->toContain(':aria-orientation="orientation"')
        ->toContain('focusStepByOffset($event, 1)')
        ->toContain('focusEdgeStep(\'first\')')
        ->toContain('focusEdgeStep(\'last\')')
        ->toContain('x-bind:aria-controls="stepperId + \'-panel-\' + \'1\'"')
        ->toContain('x-bind:tabindex="isStepActive(\'1\') ? \'0\' : \'-1\'"')
        ->toContain(':tabindex="isStepActive(\'1\') ? \'0\' : null"')
        ->toContain('aria-hidden="true"')
        ->toContain('.vibe-stepper-header [role=tab]:not([disabled])')
        ->not->toContain('[role="tab"]')
        ->toContain('for (let i = this.currentIndex + 1; i < this.steps.length; i++)');
});
