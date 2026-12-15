<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" translate="no">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google" content="notranslate">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vibeStyles
    @php
        $seoPage = $payload['page'] ?? [];
    @endphp
    <vibe:seo
        :title="$seoPage['title'] ?? __('docs/react.pages.overview.title')"
        :description="$seoPage['description'] ?? ''"
        :breadcrumbs="$payload['breadcrumbs'] ?? []"
    />
    @stack('seo')
    @viteReactRefresh
    @vite([
        'resources/css/app.css',
        'resources/css/vibe/layouts/sidebar.css',
        'resources/css/vibe/layouts/sidebar-classic.css',
        'resources/css/vibe/layouts/topbar.css',
        'resources/css/vibe/highlightjs.css',
        'resources/css/vibe/chart.css',
        'resources/css/vibe/slider.css',
        'resources/js/react-docs.tsx',
    ])
</head>
<body class="font-normal font-sans antialiased bg-background text-foreground scrollbar layout-theme-sidebar layout-theme-group-panel">
    <div id="vibe-react-docs-root"></div>
    <script id="vibe-react-docs-payload" type="application/json">@json($payload)</script>
</body>
</html>
