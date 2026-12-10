<x-docs.ui.page
    :title="__('docs/highlight.title')"
    :description="__('docs/highlight.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/highlight.title'), 'url' => route('docs.highlight.index')],
    ]"
    currentRoute="docs.highlight.index"
>
    <x-docs.ui.hero
        :badge="__('docs/highlight.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:highlight"
        :group="__('docs/highlight.group')"
        :title="__('docs/highlight.title')"
        :description="__('docs/highlight.description')"
        currentRoute="docs.highlight.index"
    />

    @php
        $heroSnippet = <<<'PHP'
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/v1/projects', [ProjectController::class, 'index']);
    Route::post('/v1/projects/{project}/deploy', DeployController::class);
});
PHP;

        $usageSnippet = <<<'BLADE'
<vibe:highlight language="php" title="app/Services/Billing.php">
    public function total(int $amount): int
    {
        return $amount * 111 / 100;
    }
</vibe:highlight>
BLADE;

        $jsSnippet = <<<'JS'
export async function syncDeployment(id) {
    const res = await fetch(`/api/deployments/${id}`, { method: 'POST' });
    return res.json();
}
JS;

        $lineNumbersSnippet = <<<'PHP'
namespace App\Actions;

final class GenerateToken
{
    public function handle(string $scope): string
    {
        return bin2hex(random_bytes(24));
    }
}
PHP;

        $longLogSnippet = implode("\n", [
            '[2026-08-15 10:00:01] INFO  Starting Vite file sync watcher...',
            '[2026-08-15 10:00:02] INFO  Indexed 53 component directories cleanly.',
            '[2026-08-15 10:00:04] INFO  Compiled light + dark semantic token maps.',
            '[2026-08-15 10:00:06] INFO  Synchronized packages/vibe resources.',
            '[2026-08-15 10:00:08] INFO  Zero drift detected across EN & ID dictionaries.',
            '[2026-08-15 10:00:10] INFO  Ready on http://127.0.0.1:8001',
        ]);

        $wrappedLineSnippet = 'curl -X POST https://api.vibeui.teknovate.co.id/v1/workspaces/production/webhooks -H "Authorization: Bearer vibe_live_token_example_99887766" -d \'{"event":"deploy.finished","status":"success"}\'';
    @endphp

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/highlight.hero_preview.title')" :center="false">
        <vibe:preview.code>
<\vibe:highlight language="php" title="{{ __('docs/highlight.hero_preview.file_title') }}" :lineNumbers="true" :code="$routesCode" />
        </vibe:preview.code>

        <div class="w-full">
            <vibe:highlight language="php" :title="__('docs/highlight.hero_preview.file_title')" :lineNumbers="true" :code="$heroSnippet" />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/highlight.installation.title')"
        :description="__('docs/highlight.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/highlight.installation.cli_title')"
            code="php artisan vibe:component highlight"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/highlight.usage.title')"
        :description="__('docs/highlight.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/highlight.usage.blade_title')" :code="$usageSnippet" />
    </x-docs.ui.section>

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="basic-usage"
        :title="__('docs/highlight.basic_usage.title')"
        :description="__('docs/highlight.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/highlight.basic_usage.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:highlight language="javascript" :code="$jsCode" />
            </vibe:preview.code>

            <div class="w-full">
                <vibe:highlight language="javascript" :code="$jsSnippet" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Titles & Auto Terminal --}}
    <x-docs.ui.section
        id="titles-terminal"
        :title="__('docs/highlight.titles_terminal.title')"
        :description="__('docs/highlight.titles_terminal.desc')"
        divider
    >
        <vibe:preview :title="__('docs/highlight.titles_terminal.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:highlight code="php artisan vibe:sync --check" />
<\vibe:highlight filename="resources/js/app.js" language="javascript" :code="$jsCode" />
            </vibe:preview.code>

            <div class="w-full space-y-4">
                <vibe:highlight code="php artisan vibe:sync --check" />
                <vibe:highlight filename="resources/js/app.js" language="javascript" :code="$jsSnippet" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Line Numbers --}}
    <x-docs.ui.section
        id="line-numbers"
        :title="__('docs/highlight.line_numbers.title')"
        :description="__('docs/highlight.line_numbers.desc')"
        divider
    >
        <vibe:preview :title="__('docs/highlight.line_numbers.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:highlight language="php" title="app/Actions/GenerateToken.php" :lineNumbers="true" :code="$phpCode" />
            </vibe:preview.code>

            <div class="w-full">
                <vibe:highlight language="php" title="app/Actions/GenerateToken.php" :lineNumbers="true" :code="$lineNumbersSnippet" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Headerless & Custom Badge --}}
    <x-docs.ui.section
        id="copy-and-badges"
        :title="__('docs/highlight.copy_and_badges.title')"
        :description="__('docs/highlight.copy_and_badges.desc')"
        divider
    >
        <vibe:preview :title="__('docs/highlight.copy_and_badges.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:highlight :header="false" language="bash" code="composer require teknovate/vibeui" />
<\vibe:highlight language="javascript" title="webhook.js" badge="ESM" :code="$jsCode" />
            </vibe:preview.code>

            <div class="w-full space-y-4">
                <vibe:highlight :header="false" language="bash" code="composer require teknovate/vibeui" />
                <vibe:highlight language="javascript" title="webhook.js" badge="ESM" :code="$jsSnippet" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Max Height & Wrap --}}
    <x-docs.ui.section
        id="height-wrap"
        :title="__('docs/highlight.height_wrap.title')"
        :description="__('docs/highlight.height_wrap.desc')"
        divider
    >
        <vibe:preview :title="__('docs/highlight.height_wrap.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:highlight language="bash" title="deploy.log" maxHeight="120" :code="$logs" />
<\vibe:highlight language="bash" title="curl" :wrap="true" :code="$longCurl" />
            </vibe:preview.code>

            <div class="w-full space-y-4">
                <vibe:highlight language="bash" title="deploy.log" maxHeight="120" :code="$longLogSnippet" />
                <vibe:highlight language="bash" title="webhook-request.sh" :wrap="true" :code="$wrappedLineSnippet" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/highlight.api.title')"
        :description="__('docs/highlight.api.desc')"
    >
        <div class="space-y-3">
            <h3 id="api-highlight-props" class="text-base font-semibold text-foreground">{{ __('docs/highlight.api.main_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/highlight.api.main_props')" />
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
