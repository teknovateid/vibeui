<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" translate="no">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google" content="notranslate">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        (function () {
            try {
                var rawTheme = localStorage.getItem('vibe-theme');
                var mode = null;
                if (rawTheme && rawTheme.charAt(0) === '{') {
                    var parsed = JSON.parse(rawTheme);
                    if (parsed && typeof parsed.mode === 'string') {
                        mode = parsed.mode;
                    }
                } else if (rawTheme === 'light' || rawTheme === 'dark' || rawTheme === 'system') {
                    mode = rawTheme;
                }
                if (!mode) {
                    var cs = localStorage.getItem('color-scheme');
                    mode = (cs === 'light' || cs === 'dark') ? cs : 'system';
                }
                var dark = mode === 'dark' || (mode === 'system' && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.classList.toggle('dark', dark);
                document.documentElement.classList.toggle('light', !dark);
            } catch (e) {}
        })();
    </script>
    @vibeStyles
    @php
        $seoPage = $payload['page'] ?? [];
    @endphp
    <vibe:seo
        :title="$seoPage['title'] ?? 'React 19 Documentation'"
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
<body class="font-normal font-sans antialiased bg-background text-foreground">
    <div id="vibe-react-docs-root"></div>
    <script id="vibe-react-docs-payload" type="application/json">@json($payload)</script>
</body>
</html>
