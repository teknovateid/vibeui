<x-docs.ui.page
    :title="__('docs/clipboard.title')"
    :description="__('docs/clipboard.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/clipboard.title'), 'url' => route('docs.clipboard.index')],
    ]"
    currentRoute="docs.clipboard.index"
>
    <x-docs.ui.hero
        :badge="__('docs/clipboard.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:clipboard"
        :group="__('docs/clipboard.group')"
        :title="__('docs/clipboard.title')"
        :description="__('docs/clipboard.description')"
        currentRoute="docs.clipboard.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/clipboard.hero_preview.title')">
        <vibe:preview.code>
<\vibe:clipboard
    variant="code"
    prefix="$"
    label="{{ __('docs/clipboard.hero_preview.label') }}"
    value="php artisan vibe:component clipboard"
    class="max-w-lg w-full"
/>
        </vibe:preview.code>
        <div class="w-full max-w-lg flex justify-center">
            <vibe:clipboard
                variant="code"
                prefix="$"
                label="{{ __('docs/clipboard.hero_preview.label') }}"
                value="php artisan vibe:component clipboard"
                class="w-full"
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/clipboard.installation.title')"
        :description="__('docs/clipboard.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/clipboard.installation.cli_title')"
            code="php artisan vibe:component clipboard"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/clipboard.usage.title')"
        :description="__('docs/clipboard.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/clipboard.usage.blade_title')">
<\vibe:clipboard value="vibe_live_98a7f6e5d4c3b2a1" aria-label="Copy token" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Standalone Triggers --}}
    <x-docs.ui.section
        id="basic-usage"
        :title="__('docs/clipboard.basic_usage.title')"
        :description="__('docs/clipboard.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/clipboard.basic_usage.preview_title')">
            <vibe:preview.code>
<\vibe:clipboard value="vibe_live_98a7f6e5d4c3b2a1" variant="secondary" aria-label="Copy token" />
<\vibe:clipboard value="vibe_live_98a7f6e5d4c3b2a1" variant="primary">{{ __('docs/clipboard.basic_usage.copy_token') }}</\vibe:clipboard>
<\vibe:clipboard value="https://vibeui.teknovate.co.id" variant="secondary">{{ __('docs/clipboard.basic_usage.copy_url') }}</\vibe:clipboard>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:clipboard value="vibe_live_98a7f6e5d4c3b2a1" variant="secondary" aria-label="Copy token" />
                <vibe:clipboard value="vibe_live_98a7f6e5d4c3b2a1" variant="primary">{{ __('docs/clipboard.basic_usage.copy_token') }}</vibe:clipboard>
                <vibe:clipboard value="https://vibeui.teknovate.co.id" variant="secondary">{{ __('docs/clipboard.basic_usage.copy_url') }}</vibe:clipboard>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Target Element (Invoker Commands) --}}
    <x-docs.ui.section
        id="target-element"
        :title="__('docs/clipboard.target.title')"
        :description="__('docs/clipboard.target.desc')"
        divider
    >
        <vibe:preview :title="__('docs/clipboard.target.preview_title')">
            <vibe:preview.code>
<div class="flex items-center gap-2">
    <code id="component-cmd-snippet" class="px-3 py-1.5 rounded-lg bg-muted font-mono text-sm">php artisan vibe:component clipboard</code>
    <\vibe:clipboard target="component-cmd-snippet" variant="secondary" aria-label="Copy command" />
</div>

<div class="flex items-center gap-2 mt-4">
    <div class="flex-1">
        <\vibe:input id="webhook-endpoint-input" value="https://api.example.com/webhooks/vibe" readonly />
    </div>
    <\vibe:clipboard target="webhook-endpoint-input" variant="secondary">{{ __('docs/clipboard.target.target_label') }}</\vibe:clipboard>
</div>
            </vibe:preview.code>
            <div class="w-full max-w-xl space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs text-muted-foreground">{{ __('docs/clipboard.target.command_note') }}</span>
                    <code id="component-cmd-snippet" class="px-3 py-1.5 rounded-lg bg-muted font-mono text-xs sm:text-sm text-foreground border border-border">php artisan vibe:component clipboard</code>
                    <vibe:clipboard target="component-cmd-snippet" variant="secondary" aria-label="Copy command" />
                </div>

                <div class="flex items-center gap-2">
                    <div class="flex-1 min-w-0">
                        <vibe:input id="webhook-endpoint-input" value="https://api.example.com/webhooks/vibe" readonly />
                    </div>
                    <vibe:clipboard target="webhook-endpoint-input" variant="secondary" class="shrink-0">{{ __('docs/clipboard.target.target_label') }}</vibe:clipboard>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Field & Code Box Variants --}}
    <x-docs.ui.section
        id="field-code"
        :title="__('docs/clipboard.field_code.title')"
        :description="__('docs/clipboard.field_code.desc')"
        divider
    >
        <vibe:preview :title="__('docs/clipboard.field_code.preview_title')">
            <vibe:preview.code>
<\vibe:clipboard
    variant="field"
    label="{{ __('docs/clipboard.field_code.share_label') }}"
    value="https://vibeui.teknovate.co.id/invite/team-alpha"
/>

<\vibe:clipboard
    variant="field"
    label="{{ __('docs/clipboard.field_code.api_label') }}"
    description="{{ __('docs/clipboard.field_code.api_desc') }}"
    value="sk_live_51N9x8K2mPqRsTuVwXyZ"
    masked
/>

<\vibe:clipboard
    variant="code"
    prefix="$"
    value="php artisan vibe:component clipboard"
/>
            </vibe:preview.code>
            <div class="w-full max-w-xl space-y-5">
                <vibe:clipboard
                    variant="field"
                    :label="__('docs/clipboard.field_code.share_label')"
                    value="https://vibeui.teknovate.co.id/invite/team-alpha"
                />

                <vibe:clipboard
                    variant="field"
                    :label="__('docs/clipboard.field_code.api_label')"
                    :description="__('docs/clipboard.field_code.api_desc')"
                    value="sk_live_51N9x8K2mPqRsTuVwXyZ"
                    masked
                />

                <vibe:clipboard
                    variant="code"
                    prefix="$"
                    value="php artisan vibe:component clipboard"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Sizes, Bubbles & Toast --}}
    <x-docs.ui.section
        id="sizes-bubbles"
        :title="__('docs/clipboard.sizes_bubbles.title')"
        :description="__('docs/clipboard.sizes_bubbles.desc')"
        divider
    >
        <vibe:preview :title="__('docs/clipboard.sizes_bubbles.preview_title')">
            <vibe:preview.code>
<\vibe:clipboard size="xs" variant="secondary" value="Size xs" aria-label="Copy xs" />
<\vibe:clipboard size="sm" variant="secondary" value="Size sm" aria-label="Copy sm" />
<\vibe:clipboard size="md" variant="secondary" value="Size md" aria-label="Copy md" />
<\vibe:clipboard size="lg" variant="secondary" value="Size lg" aria-label="Copy lg" />
<\vibe:clipboard size="xl" variant="secondary" value="Size xl" aria-label="Copy xl" />

<\vibe:clipboard value="Notification payload" variant="primary" toast>{{ __('docs/clipboard.sizes_bubbles.with_toast') }}</\vibe:clipboard>
<\vibe:clipboard value="Right bubble" bubble="right" variant="secondary">{{ __('docs/clipboard.sizes_bubbles.bubble_right') }}</\vibe:clipboard>
            </vibe:preview.code>
            <div class="w-full flex flex-col items-center gap-4">
                <div class="flex flex-wrap items-center justify-center gap-3">
                    @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $sz)
                        <vibe:clipboard :size="$sz" variant="secondary" value="Size {{ $sz }}" aria-label="Copy {{ $sz }}" />
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center justify-center gap-3">
                    <vibe:clipboard value="Notification payload" variant="primary" toast>{{ __('docs/clipboard.sizes_bubbles.with_toast') }}</vibe:clipboard>
                    <vibe:clipboard value="Right bubble" bubble="right" variant="secondary">{{ __('docs/clipboard.sizes_bubbles.bubble_right') }}</vibe:clipboard>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Repeated Copyable Blocks --}}
    <x-docs.ui.section
        id="hover-block"
        :title="__('docs/clipboard.hover_block.title')"
        :description="__('docs/clipboard.hover_block.desc')"
        divider
    >
        <vibe:preview :title="__('docs/clipboard.hover_block.preview_title')">
            <vibe:preview.code>
<div class="vibe-copyable rounded-xl border border-border bg-muted/40 p-4 pr-12 font-mono text-xs sm:text-sm">
    <div id="env-snippet" class="whitespace-pre overflow-x-auto" tabindex="0">VIBE_PREFIX=vibe
VIBE_THEME=system</div>
    <\vibe:clipboard target="env-snippet" bubble="left" variant="secondary" aria-label="Copy environment variables" />
</div>
            </vibe:preview.code>
            <div class="vibe-copyable w-full max-w-xl rounded-xl border border-border bg-muted/40 p-4 pr-12 font-mono text-xs sm:text-sm">
                <div id="env-snippet-demo" class="whitespace-pre overflow-x-auto focus:outline-none" tabindex="0">VIBE_PREFIX=vibe
VIBE_THEME=system</div>
                <vibe:clipboard target="env-snippet-demo" bubble="left" variant="secondary" aria-label="Copy environment variables" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Large Bank Account Number --}}
    <x-docs.ui.section
        id="bank-account"
        :title="__('docs/clipboard.bank_account.title')"
        :description="__('docs/clipboard.bank_account.desc')"
        divider
    >
        <vibe:preview :title="__('docs/clipboard.bank_account.preview_title')">
            <vibe:preview.code>
<\vibe:card class="w-full max-w-xl p-5 sm:p-6">
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">{{ __('docs/clipboard.bank_account.bank_label') }}</p>
            <p class="mt-0.5 text-sm font-medium text-foreground">{{ __('docs/clipboard.bank_account.holder_name') }}</p>
        </div>
        <\vibe:badge variant="info">{{ __('docs/clipboard.bank_account.badge') }}</\vibe:badge>
    </div>

    <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-xl border border-border/80 bg-muted/40 px-4 py-3.5">
        <span class="font-mono text-xl sm:text-3xl font-bold tracking-wide tabular-nums text-foreground select-all">
            8801 2345 6789 0120
        </span>
        <\vibe:clipboard
            value="8801234567890120"
            variant="secondary"
            bubble="top"
            toast="{{ __('docs/clipboard.bank_account.toast_copied') }}"
            copy-label="{{ __('docs/clipboard.bank_account.copy_btn') }}"
            copied-label="{{ __('docs/clipboard.bank_account.copied_btn') }}"
            class="shrink-0 self-start sm:self-auto"
        />
    </div>
</\vibe:card>
            </vibe:preview.code>

            <vibe:card class="w-full max-w-xl p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">{{ __('docs/clipboard.bank_account.bank_label') }}</p>
                        <p class="mt-0.5 text-sm font-medium text-foreground">{{ __('docs/clipboard.bank_account.holder_name') }}</p>
                    </div>
                    <vibe:badge variant="info">{{ __('docs/clipboard.bank_account.badge') }}</vibe:badge>
                </div>

                <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-xl border border-border/80 bg-muted/40 px-4 py-3.5">
                    <span class="font-mono text-xl sm:text-3xl font-bold tracking-wide tabular-nums text-foreground select-all">
                        8801 2345 6789 0120
                    </span>
                    <vibe:clipboard
                        value="8801234567890120"
                        variant="secondary"
                        bubble="top"
                        :toast="__('docs/clipboard.bank_account.toast_copied')"
                        :copy-label="__('docs/clipboard.bank_account.copy_btn')"
                        :copied-label="__('docs/clipboard.bank_account.copied_btn')"
                        class="shrink-0 self-start sm:self-auto"
                    />
                </div>
            </vibe:card>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/clipboard.api.title')"
        :description="__('docs/clipboard.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-clipboard" class="text-base font-semibold text-foreground">{{ __('docs/clipboard.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/clipboard.api.main_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-events" class="text-base font-semibold text-foreground">{{ __('docs/clipboard.api.events_title') }}</h3>
                <x-docs.ui.props-table mode="events" :headers="__('docs/clipboard.api.events_headers')" :items="__('docs/clipboard.api.events')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
