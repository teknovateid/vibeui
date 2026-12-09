@php
    $fontCode = <<<'TSX'
import { useState } from 'react';
import { Badge, Button, Separator } from 'vibeui';

export function TypographyExample() {
  const [tabular, setTabular] = useState(true);
  return (
    <div className="space-y-4">
      <Button size="xs" variant="secondary" onClick={() => setTabular((v) => !v)}>
        {tabular ? 'Tabular Metrics: On' : 'Tabular Metrics: Off'}
      </Button>
      <div className="rounded-xl border border-border bg-card p-5 space-y-3">
        <h1 className="text-3xl font-bold tracking-tight">Build Faster with Vibe UI React</h1>
        <Separator />
        <p className={tabular ? 'font-mono tabular-nums text-xl font-bold' : 'text-xl font-bold'}>
          Rp 48.250.000
        </p>
      </div>
    </div>
  );
}
TSX;

    $scaleCode = <<<'TSX'
export function TypeScaleSpecimen() {
  return (
    <div className="space-y-4 rounded-xl border border-border bg-card p-5">
      <h1 className="text-3xl font-bold tracking-tight">Heading H1 — 30px</h1>
      <h2 className="text-2xl font-semibold tracking-tight">Heading H2 — 24px</h2>
      <h3 className="text-lg font-semibold">Section H3 — 18px</h3>
      <p className="text-sm text-muted-foreground">Body / Helper Copy — 14px</p>
    </div>
  );
}
TSX;

    $colorsCode = <<<'TSX'
export function TextColors() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
      <p className="text-foreground font-medium">text-foreground</p>
      <p className="text-muted-foreground">text-muted-foreground</p>
      <p className="text-primary font-medium">text-primary</p>
      <p className="text-destructive font-medium">text-destructive</p>
    </div>
  );
}
TSX;

    $proseCode = <<<'TSX'
export function EditorialProse() {
  return (
    <article className="max-w-prose space-y-3 rounded-xl border border-border bg-card p-6">
      <h2 className="text-xl font-bold tracking-tight">Designing Readable Interfaces</h2>
      <p className="text-sm leading-7 text-muted-foreground">
        Constraining long-form copy to max-w-prose keeps documentation and changelogs effortless to scan.
      </p>
    </article>
  );
}
TSX;

    $fontThemeCss = <<<'CSS'
@theme inline {
  --font-sans: "Figtree", ui-sans-serif, system-ui, sans-serif;
  --font-mono: "JetBrains Mono", ui-monospace, SFMono-Regular, monospace;
}
CSS;

    $utilityClasses = [
        ['font-sans / font-mono', 'Typeface', 'Switches cleanly between UI sans-serif and code/metric monospace families.'],
        ['tabular-nums', 'Metrics', 'Aligns fixed-width currency, KPI Stat numbers, and table digits vertically.'],
        ['tracking-tight', 'Headings', 'Tight optical letter-spacing paired with bold display and card headings.'],
        ['max-w-prose', 'Editorial', 'Limits line length (~65ch) for high readability inside release notes and articles.'],
        ['text-muted-foreground', 'Hierarchy', 'WCAG-calibrated subtle label/caption gray across both light and dark modes.'],
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.typography.title')"
    :description="__('docs/react.pages.typography.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.home'), 'url' => '/'],
        ['name' => __('docs/common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.typography'), 'url' => route('docs.react.typography')],
    ]"
    currentRoute="docs.react.typography"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        secondaryBadge="Figtree · Mono"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.typography.title')"
        :description="__('docs/react.pages.typography.description')"
    />

    <x-docs.ui.section id="families" :title="__('docs/react.pages.typography.families_title')" :description="__('docs/react.pages.typography.families_desc')">
        <div class="space-y-6">
            <x-docs.ui.react-preview demo="typography-demo" :code="$fontCode" />
            <vibe:highlight language="css" title="resources/css/app.css (@theme)" :code="$fontThemeCss" />
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section id="scale" :title="__('docs/react.pages.typography.scale_title')" :description="__('docs/react.pages.typography.scale_desc')" divider>
        <x-docs.ui.react-preview demo="typography-scale" :code="$scaleCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="colors" :title="__('docs/react.pages.typography.colors_title')" :description="__('docs/react.pages.typography.colors_desc')" divider>
        <x-docs.ui.react-preview demo="typography-colors" :code="$colorsCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="prose" :title="__('docs/react.pages.typography.prose_title')" :description="__('docs/react.pages.typography.prose_desc')" divider>
        <x-docs.ui.react-preview demo="typography-prose" :code="$proseCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="accessibility" :title="__('docs/react.pages.typography.a11y_title')" :description="__('docs/react.pages.typography.a11y_desc')" divider>
        <x-docs.ui.callout variant="info" :title="__('docs/react.pages.typography.a11y_callout_title')">
            {{ __('docs/react.pages.typography.a11y_callout_body') }}
        </x-docs.ui.callout>
    </x-docs.ui.section>

    <x-docs.ui.section id="classes" :title="__('docs/react.pages.typography.classes_title')" :description="__('docs/react.pages.typography.classes_desc')" divider>
        <x-docs.ui.props-table :headers="['Utility / Token', 'Category', 'Usage']" :items="$utilityClasses" />
    </x-docs.ui.section>
</x-docs.ui.page>
