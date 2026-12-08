@php
    $npmInstallCode = <<<'BASH'
npm install vibeui clsx tailwind-merge
# Optional: include Chart.js if using <VibeChart>
npm install chart.js
BASH;

    $cliScaffoldCode = <<<'BASH'
# 1. Copy Tailwind CSS v4 tokens & Top-Layer styles into resources/css/vibe/
npx vibeui init

# 2. Scaffold local editable TSX components into resources/js/components/vibe/
npx vibeui add button input textarea select checkbox radio switch modal sheet tabs alert toast table chart clipboard
BASH;

    $cssSetupCode = <<<'CSS'
@import "tailwindcss";
@import "vibeui/styles.css";

@source "../views/app.html";
@source "../js/**/*.tsx";
CSS;

    $teraShellCode = <<<'HTML'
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

    $appTsxCode = <<<'TSX'
import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import { AlertProvider, ToastProvider } from 'vibeui';

createInertiaApp({
  resolve: (name) => {
    const pages = import.meta.glob('./pages/**/*.tsx', { eager: true });
    return pages[`./pages/${name}.tsx`];
  },
  setup({ el, App, props }) {
    createRoot(el).render(
      <ToastProvider position="bottom-right">
        <AlertProvider>
          <App {...props} />
        </AlertProvider>
      </ToastProvider>,
    );
  },
});
TSX;

    $verifyCode = <<<'BASH'
# Vite Plus strict check (Rust/React template)
vp check

# Or standard TypeScript compiler check + SSR bundle
npx tsc --noEmit
npm run build:ssr
BASH;
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.installation.title')"
    :description="__('docs/react.pages.installation.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.installation'), 'url' => route('docs.react.installation')],
    ]"
    currentRoute="docs.react.installation"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.installation.title')"
        :description="__('docs/react.pages.installation.description')"
    >
        <div class="flex flex-wrap gap-1.5">
            @foreach (['npm', 'npx vibeui', 'Laravel Rust 0.2', 'Inertia v3', 'Vite Plus'] as $tag)
                <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $tag }}</vibe:badge>
            @endforeach
        </div>
    </x-docs.ui.hero>

    <x-docs.ui.callout variant="success" :title="__('docs/react.pages.installation.callout_title')">
        {{ __('docs/react.pages.installation.callout_body') }}
    </x-docs.ui.callout>

    <x-docs.ui.section id="step-1" :title="__('docs/react.pages.installation.step1_title')" :description="__('docs/react.pages.installation.step1_desc')">
        <vibe:highlight language="bash" :code="$npmInstallCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="step-2" :title="__('docs/react.pages.installation.step2_title')" :description="__('docs/react.pages.installation.step2_desc')" divider>
        <vibe:highlight language="bash" :code="$cliScaffoldCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="step-3" :title="__('docs/react.pages.installation.step3_title')" :description="__('docs/react.pages.installation.step3_desc')" divider>
        <div class="space-y-4">
            <vibe:highlight language="css" title="resources/css/app.css" :lineNumbers="true" :code="$cssSetupCode" />
            <vibe:highlight language="html" title="resources/views/app.html (Tera)" :lineNumbers="true" :code="$teraShellCode" />
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section id="step-4" :title="__('docs/react.pages.installation.step4_title')" :description="__('docs/react.pages.installation.step4_desc')" divider>
        <vibe:highlight language="tsx" title="resources/js/app.tsx" :lineNumbers="true" :code="$appTsxCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="step-5" :title="__('docs/react.pages.installation.step5_title')" :description="__('docs/react.pages.installation.step5_desc')" divider>
        <vibe:highlight language="bash" :code="$verifyCode" />
    </x-docs.ui.section>
</x-docs.ui.page>
