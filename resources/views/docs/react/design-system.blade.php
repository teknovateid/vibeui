@php
    $tokensDemoCode = <<<'TSX'
import { Badge, Button, useVibeTheme } from 'vibeui';

export function TokenPalette() {
  const { isDark, toggle } = useVibeTheme();
  return (
    <div className="space-y-4">
      <Button size="xs" variant="secondary" onClick={toggle}>
        Preview {isDark ? 'Light' : 'Dark'} Tokens
      </Button>
      <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div className="p-3 rounded-xl bg-primary text-primary-foreground">--primary</div>
        <div className="p-3 rounded-xl bg-secondary text-secondary-foreground">--secondary</div>
        <div className="p-3 rounded-xl bg-success text-success-foreground">--success</div>
        <div className="p-3 rounded-xl bg-destructive text-destructive-foreground">--destructive</div>
      </div>
    </div>
  );
}
TSX;

    $surfacesCode = <<<'TSX'
import { AlertBanner, Badge, Button, Card, CardContent, CardFooter, CardHeader, CardTitle, Input } from 'vibeui';

export function SurfaceAnatomy() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Card>
        <CardHeader>
          <div className="flex items-center justify-between">
            <CardTitle>Semantic Card Surface</CardTitle>
            <Badge variant="success" dot>Active</Badge>
          </div>
        </CardHeader>
        <CardContent>
          <Input label="API Endpoint" defaultValue="https://rust.vibe.test/api" />
        </CardContent>
        <CardFooter className="justify-end gap-2">
          <Button variant="secondary">Cancel</Button>
          <Button variant="primary">Save Token</Button>
        </CardFooter>
      </Card>
      <AlertBanner variant="info" title="Border & Ring Cascade">
        Controls share --input borders and --ring focus halos automatically.
      </AlertBanner>
    </div>
  );
}
TSX;

    $alphaCode = <<<'TSX'
export function AlphaModifiers() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
      <div className="rounded-xl border border-primary/25 bg-primary/10 p-4 text-primary">bg-primary/10</div>
      <div className="rounded-xl border border-success/30 bg-success/10 p-4 text-success">bg-success/10</div>
      <div className="rounded-xl border border-destructive/30 bg-destructive/10 p-4 text-destructive">bg-destructive/10</div>
    </div>
  );
}
TSX;

    $tokensOverride = <<<'CSS'
@import "tailwindcss";
@import "vibeui/styles.css";

:root {
  --radius: 0.625rem;
  --primary: oklch(0.55 0.22 255);
  --primary-foreground: oklch(0.99 0 0);
  --ring: oklch(0.55 0.22 255 / 0.35);
}

.dark {
  --primary: oklch(0.72 0.17 255);
  --primary-foreground: oklch(0.16 0.02 255);
}
CSS;

    $tokenTable = [
        ['--background / --foreground', 'Surface', 'Main canvas background and base text Ink contrast.'],
        ['--card / --card-foreground', 'Surface', 'Elevated panels, modals, sheets, and table shells.'],
        ['--primary / --primary-foreground', 'Brand', 'Primary CTAs, active nav pills, and checked switches.'],
        ['--secondary / --muted', 'Subtle', 'Secondary controls, badges, and muted helper containers.'],
        ['--border / --input / --ring', 'Stroke', '1px hairlines, form field outlines, and focus halos.'],
        ['--destructive / --success / --warning / --info', 'Semantic', 'Status badges, toast alerts, and field validation colors.'],
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.design_system.title')"
    :description="__('docs/react.pages.design_system.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.home'), 'url' => '/'],
        ['name' => __('docs/common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.design_system'), 'url' => route('docs.react.design_system')],
    ]"
    currentRoute="docs.react.design_system"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        secondaryBadge="OKLCH"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.design_system.title')"
        :description="__('docs/react.pages.design_system.description')"
    />

    <x-docs.ui.callout variant="info" :title="__('docs/react.nav.typography')">
        {{ __('docs/react.pages.design_system.typography_callout') }}
    </x-docs.ui.callout>

    <x-docs.ui.section id="semantic-tokens" :title="__('docs/react.pages.design_system.tokens_title')" :description="__('docs/react.pages.design_system.tokens_desc')">
        <div class="space-y-6">
            <x-docs.ui.react-preview demo="design-system-tokens" :code="$tokensDemoCode" />
            <x-docs.ui.props-table :headers="['Token Pair', 'Role', 'Usage']" :items="$tokenTable" />
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section id="oklch-scale" :title="__('docs/react.pages.design_system.oklch_title')" :description="__('docs/react.pages.design_system.oklch_desc')" divider>
        <x-docs.ui.callout variant="info" :title="__('docs/react.pages.design_system.oklch_callout_title')">
            {{ __('docs/react.pages.design_system.oklch_callout_body') }}
        </x-docs.ui.callout>
    </x-docs.ui.section>

    <x-docs.ui.section id="surface-anatomy" :title="__('docs/react.pages.design_system.surfaces_title')" :description="__('docs/react.pages.design_system.surfaces_desc')" divider>
        <x-docs.ui.react-preview demo="design-system-surfaces" :code="$surfacesCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="alpha-mixing" :title="__('docs/react.pages.design_system.alpha_title')" :description="__('docs/react.pages.design_system.alpha_desc')" divider>
        <x-docs.ui.react-preview demo="design-system-alpha" :code="$alphaCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="token-overrides" :title="__('docs/react.pages.design_system.override_title')" :description="__('docs/react.pages.design_system.override_desc')" divider>
        <vibe:highlight language="css" title="resources/css/app.css" :lineNumbers="true" :code="$tokensOverride" />
    </x-docs.ui.section>

    <x-docs.ui.section id="guidelines" :title="__('docs/react.pages.design_system.guidelines_title')" :description="__('docs/react.pages.design_system.guidelines_desc')" divider>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-docs.ui.callout variant="success" :title="__('docs/react.pages.design_system.dos_title')">
                {{ __('docs/react.pages.design_system.dos_body') }}
            </x-docs.ui.callout>
            <x-docs.ui.callout variant="destructive" :title="__('docs/react.pages.design_system.donts_title')">
                {{ __('docs/react.pages.design_system.donts_body') }}
            </x-docs.ui.callout>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
