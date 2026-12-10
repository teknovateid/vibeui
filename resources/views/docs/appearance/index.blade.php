@php
    $gateProviderCode = <<<'PHP'
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('vibe.manage-theme', function ($user = null) {
            return in_array($user?->email, ['admin@example.com']);
        });
    }
}
PHP;

    $themeConfigCode = <<<'PHP'
'theme' => [
    'storage_mode' => env('VIBE_THEME_STORAGE_MODE', 'hybrid'), // 'hybrid', 'local_only', 'global_only'
    'gate' => env('VIBE_THEME_GATE', 'vibe.manage-theme'),
    'cache_key' => 'vibe:theme:global',
],
PHP;

    $themeServiceCode = <<<'PHP'
use Teknovate\VibeUi\Services\ThemeService;

$themeService = app(ThemeService::class);

$global = $themeService->getGlobalTheme();
$storageMode = $themeService->getStorageMode();

$themeService->saveStorageMode('global_only', auth()->user()?->name ?? 'Admin');

$themeService->saveGlobalTheme(
    tokens: [
        'mode' => 'dark',
        'customHex' => '#6366f1',
        'selectedRadius' => '0.75rem',
        'selectedFontName' => 'Inter',
    ],
    css: ':root { --primary: #6366f1; }',
    isLocked: true,
    updatedBy: auth()->user()?->name ?? 'Admin'
);

$themeService->resetGlobalTheme();
$themeService->clearCache();
PHP;
@endphp

<x-docs.ui.page
    :title="__('docs/appearance.seo_title')"
    :description="__('docs/appearance.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/sidebar.nav.appearance'), 'url' => route('docs.appearance.index')],
    ]"
    currentRoute="docs.appearance.index"
>
    <x-docs.ui.hero
        :badge="__('docs/appearance.badge')"
        badgeVariant="primary"
        secondaryBadge="ThemeService"
        :group="__('docs/appearance.group')"
        :title="__('docs/appearance.title')"
        :description="__('docs/appearance.description')"
        currentRoute="docs.appearance.index"
    />

    {{-- Section 1: Two Storage Methods --}}
    <x-docs.ui.section
        :id="__('docs/appearance.storage.id')"
        :title="__('docs/appearance.storage.title')"
        :description="__('docs/appearance.storage.desc')"
        divider
    >
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <vibe:card class="p-5 space-y-3 bg-card border-border">
                <div class="flex items-center gap-2.5">
                    <div class="size-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                        <svg class="size-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect width="20" height="14" x="2" y="3" rx="2" />
                            <line x1="8" x2="16" y1="21" y2="21" />
                            <line x1="12" x2="12" y1="17" y2="21" />
                        </svg>
                    </div>
                    <div>
                        <h3 vibe:toc:ignore class="font-semibold text-foreground text-sm">{{ __('docs/appearance.storage.local.title') }}</h3>
                        <span class="text-[11px] text-muted-foreground">{{ __('docs/appearance.storage.local.subtitle') }}</span>
                    </div>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/appearance.storage.local.desc')) !!}
                </p>
            </vibe:card>

            <vibe:card class="p-5 space-y-3 bg-card border-border">
                <div class="flex items-center gap-2.5">
                    <div class="size-8 rounded-lg bg-success/10 text-success flex items-center justify-center shrink-0">
                        <svg class="size-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20" />
                            <path d="M2 12h20" />
                        </svg>
                    </div>
                    <div>
                        <h3 vibe:toc:ignore class="font-semibold text-foreground text-sm">{{ __('docs/appearance.storage.global.title') }}</h3>
                        <span class="text-[11px] text-muted-foreground">{{ __('docs/appearance.storage.global.subtitle') }}</span>
                    </div>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/appearance.storage.global.desc')) !!}
                </p>
            </vibe:card>
        </div>
    </x-docs.ui.section>

    {{-- Section 2: Cascade Strategy --}}
    <x-docs.ui.section
        :id="__('docs/appearance.cascade.id')"
        :title="__('docs/appearance.cascade.title')"
        :description="__('docs/appearance.cascade.desc')"
        divider
    >
        <div class="p-4 sm:p-5 rounded-xl border border-border bg-muted/30 text-xs sm:text-sm leading-relaxed text-muted-foreground">
            <ol class="list-decimal list-inside space-y-2.5">
                @foreach (__('docs/appearance.cascade.steps') as $step)
                    <li>{!! \App\Support\DocsText::inline($step) !!}</li>
                @endforeach
            </ol>
        </div>
    </x-docs.ui.section>

    {{-- Section 3: Authorization Gate --}}
    <x-docs.ui.section
        :id="__('docs/appearance.gate.id')"
        :title="__('docs/appearance.gate.title')"
        :description="__('docs/appearance.gate.desc')"
        divider
    >
        <div class="space-y-4">
            <p class="text-xs sm:text-sm text-muted-foreground">
                {!! \App\Support\DocsText::inline(__('docs/appearance.gate.provider_note')) !!}
            </p>

            <vibe:highlight language="php" title="app/Providers/AppServiceProvider.php" :lineNumbers="true" :code="$gateProviderCode" />

            <p class="text-xs sm:text-sm text-muted-foreground">
                {!! \App\Support\DocsText::inline(__('docs/appearance.gate.config_note')) !!}
            </p>

            <vibe:highlight language="php" title="config/vibe.php" :lineNumbers="true" :code="$themeConfigCode" />
        </div>
    </x-docs.ui.section>

    {{-- Section 4: Programmatic Usage --}}
    <x-docs.ui.section
        :id="__('docs/appearance.service.id')"
        :title="__('docs/appearance.service.title')"
        :description="__('docs/appearance.service.desc')"
        divider
    >
        <vibe:highlight language="php" title="PHP / Controller Usage" :lineNumbers="true" :code="$themeServiceCode" />
    </x-docs.ui.section>

    {{-- Section 5: HTTP Endpoints --}}
    <x-docs.ui.section
        :id="__('docs/appearance.endpoints.id')"
        :title="__('docs/appearance.endpoints.title')"
        :description="__('docs/appearance.endpoints.desc')"
        divider
    >
        <vibe:table containerClass="rounded-lg" class="w-full min-w-[740px]">
            <vibe:table.header>
                <vibe:table.column class="whitespace-nowrap">{{ __('docs/appearance.endpoints.columns.method') }}</vibe:table.column>
                <vibe:table.column class="whitespace-nowrap">{{ __('docs/appearance.endpoints.columns.url') }}</vibe:table.column>
                <vibe:table.column class="whitespace-nowrap">{{ __('docs/appearance.endpoints.columns.name') }}</vibe:table.column>
                <vibe:table.column class="min-w-[260px]">{{ __('docs/appearance.endpoints.columns.desc') }}</vibe:table.column>
            </vibe:table.header>
            <vibe:table.rows>
                @foreach (__('docs/appearance.endpoints.rows') as [$method, $variant, $url, $routeName, $desc])
                    <vibe:table.row>
                        <vibe:table.cell class="whitespace-nowrap"><vibe:badge :variant="$variant">{{ $method }}</vibe:badge></vibe:table.cell>
                        <vibe:table.cell class="font-mono text-xs text-foreground whitespace-nowrap">{{ $url }}</vibe:table.cell>
                        <vibe:table.cell class="font-mono text-xs text-muted-foreground whitespace-nowrap">{{ $routeName }}</vibe:table.cell>
                        <vibe:table.cell class="text-muted-foreground text-xs whitespace-normal break-words">{!! \App\Support\DocsText::inline($desc) !!}</vibe:table.cell>
                    </vibe:table.row>
                @endforeach
            </vibe:table.rows>
        </vibe:table>
    </x-docs.ui.section>
</x-docs.ui.page>
