@php
    $installCmd = <<<'BASH'
npm install vibeui clsx tailwind-merge
BASH;

    $optionalPeers = <<<'BASH'
# Optional integrations
npm install chart.js          # Required only when rendering <VibeChart>
npm install highlight.js      # Optional client syntax highlighter for <Highlight>
BASH;

    $cliCommands = <<<'BASH'
# 1. Initialize shared CSS tokens & utils in your project
npx vibeui init

# 2. Check available component slugs
npx vibeui list

# 3. Copy only specific components (or copy every component)
npx vibeui add button input modal table toast
npx vibeui add all --dir resources/js/components/vibe --force
BASH;

    $cssCode = <<<'CSS'
@import "tailwindcss";
@import "vibeui/styles.css";

/* Optional brand token overrides */
:root {
  --primary: oklch(0.55 0.22 255);
  --primary-foreground: oklch(0.99 0 0);
}
CSS;

    $teraHtml = <<<'HTML'
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="color-scheme" content="light dark" />
  <script>
    const scheme = localStorage.getItem('color-scheme') || localStorage.getItem('vibe-theme') || 'system';
    const dark = scheme === 'dark' || (scheme === 'system' && matchMedia('(prefers-color-scheme: dark)').matches);
    document.documentElement.classList.toggle('dark', dark);
  </script>
  {% block head %}{% endblock %}
</head>
<body class="bg-background text-foreground antialiased">
  {% block body %}{% endblock %}
</body>
</html>
HTML;

    $appEntryCode = <<<'TSX'
import { createInertiaApp } from '@inertiajs/react';
import { createRoot, hydrateRoot } from 'react-dom/client';
import { AlertProvider, ToastProvider } from 'vibeui';

createInertiaApp({
  resolve: (name) => import(`./pages/${name}.tsx`),
  setup({ el, App, props }) {
    const app = (
      <ToastProvider position="bottom-right">
        <AlertProvider>
          <App {...props} />
        </AlertProvider>
      </ToastProvider>
    );

    if (el.hasChildNodes()) {
      hydrateRoot(el, app);
    } else {
      createRoot(el).render(app);
    }
  },
});
TSX;

    $firstPageCode = <<<'TSX'
import { useState } from 'react';
import { Button, Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle, Input, Select, useVibeToast } from 'vibeui';

export function FirstVibePage() {
  const toast = useVibeToast();
  const [project, setProject] = useState('axum-billing');
  const [mode, setMode] = useState('npm');

  return (
    <Card className="w-full max-w-md mx-auto">
      <CardHeader>
        <CardTitle>First Vibe UI Screen</CardTitle>
        <CardDescription>Zero PHP runtime required — React 19 + Tailwind CSS v4 ready.</CardDescription>
      </CardHeader>
      <CardContent className="space-y-4">
        <Input label="App Slug" value={project} onChange={(e) => setProject(e.currentTarget.value)} prefix="vibe/" />
        <Select
          label="Install Strategy"
          value={mode}
          onValueChange={(v) => setMode(String(v))}
          options={[
            { value: 'npm', label: 'NPM Package (import from vibeui)' },
            { value: 'cli', label: 'CLI Copy-Paste (npx vibeui add)' },
          ]}
        />
      </CardContent>
      <CardFooter className="justify-end gap-2">
        <Button variant="secondary" onClick={() => setProject('axum-billing')}>Reset</Button>
        <Button variant="primary" onClick={() => toast.success(`Initialized ${project} via ${mode.toUpperCase()} mode`)}>
          Verify Setup
        </Button>
      </CardFooter>
    </Card>
  );
}
TSX;

    $verifyCmd = <<<'BASH'
# Typecheck + Vite Plus diagnostics + SSR bundle check
npx tsc --noEmit
npm run build:ssr
BASH;

    $cliRef = [
        ['npx vibeui init', '—', 'Copies Vibe CSS stylesheets (`app.css`, `tokens.css`) and `cn` helper into your workspace.'],
        ['npx vibeui add <slug...>', '--dir, --styles-dir, --force', 'Copies target React components plus their required hooks and lib helpers into your repo.'],
        ['npx vibeui add all', '--dir, --force', 'Installs every React component, hook, and layout locally for full source ownership.'],
        ['npx vibeui list', '—', 'Prints all valid component and layout slugs supported by the generator CLI.'],
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.installation.title')"
    :description="__('docs/react.pages.installation.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.home'), 'url' => '/'],
        ['name' => __('docs/common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.installation'), 'url' => route('docs.react.installation')],
    ]"
    currentRoute="docs.react.installation"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        secondaryBadge="npm / npx"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.installation.title')"
        :description="__('docs/react.pages.installation.description')"
    />

    <x-docs.ui.callout variant="info" :title="__('docs/react.pages.installation.callout_title')">
        {{ __('docs/react.pages.installation.callout_body') }}
    </x-docs.ui.callout>

    <x-docs.ui.section id="step-1" :title="__('docs/react.pages.installation.step1_title')" :description="__('docs/react.pages.installation.step1_desc')">
        <div class="space-y-4">
            <vibe:highlight language="bash" title="Terminal" :code="$installCmd" />
            <vibe:highlight language="bash" title="Optional Peer Packages" :code="$optionalPeers" />
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section id="step-2" :title="__('docs/react.pages.installation.step2_title')" :description="__('docs/react.pages.installation.step2_desc')" divider>
        <vibe:highlight language="bash" title="vibeui CLI" :code="$cliCommands" />
    </x-docs.ui.section>

    <x-docs.ui.section id="step-3" :title="__('docs/react.pages.installation.step3_title')" :description="__('docs/react.pages.installation.step3_desc')" divider>
        <div class="space-y-4">
            <vibe:highlight language="css" title="resources/css/app.css" :lineNumbers="true" :code="$cssCode" />
            <vibe:highlight language="html" title="resources/views/app.html (Tera)" :lineNumbers="true" :code="$teraHtml" />
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section id="step-4" :title="__('docs/react.pages.installation.step4_title')" :description="__('docs/react.pages.installation.step4_desc')" divider>
        <vibe:highlight language="tsx" title="resources/js/app.tsx" :lineNumbers="true" :code="$appEntryCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="step-5" :title="__('docs/react.pages.installation.step5_title')" :description="__('docs/react.pages.installation.step5_desc')" divider>
        <div class="space-y-6">
            <x-docs.ui.react-preview
                demo="installation-preview"
                :code="$firstPageCode"
                :title="__('docs/react.pages.installation.preview_title')"
            />
            <vibe:highlight language="bash" title="Typecheck & SSR Build" :code="$verifyCmd" />
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section id="cli-reference" :title="__('docs/react.pages.installation.cli_title')" :description="__('docs/react.pages.installation.cli_desc')" divider>
        <x-docs.ui.props-table :headers="['Command', 'Flags', 'Behavior']" :items="$cliRef" />
    </x-docs.ui.section>
</x-docs.ui.page>
