<x-docs.ui.page
    :title="__('docs/input_sub.multiple.seo_title')"
    :description="__('docs/input_sub.multiple.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/input_sub.common.home'), 'url' => '/'],
        ['name' => __('docs/input_sub.common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/input_sub.common.input'), 'url' => route('docs.input.index')],
        ['name' => __('docs/input_sub.multiple.breadcrumb'), 'url' => route('docs.input.multiple')],
    ]"
    currentRoute="docs.input.multiple"
>
    <x-docs.ui.hero
        :badge="__('docs/input_sub.common.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:input.multiple"
        :group="__('docs/input_sub.multiple.sub_badge')"
        :title="__('docs/input_sub.multiple.title')"
        :description="__('docs/input_sub.multiple.description')"
    />

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/input_sub.multiple.sections.basic.title')"
        :description="__('docs/input_sub.multiple.sections.basic.desc')"
    >
        <vibe:preview :title="__('docs/input_sub.multiple.sections.basic.preview_title')">
            <vibe:preview.code>
<\vibe:input.multiple
    name="skills"
    label="{{ __('docs/input_sub.multiple.sections.basic.label') }}"
    placeholder="{{ __('docs/input_sub.multiple.sections.basic.placeholder') }}"
    :value="['Laravel', 'Livewire', 'Tailwind CSS']"
/>
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-3">
                <vibe:input.multiple
                    name="demo_skills"
                    :label="__('docs/input_sub.multiple.sections.basic.label')"
                    :placeholder="__('docs/input_sub.multiple.sections.basic.placeholder')"
                    :value="['Laravel', 'Livewire', 'Tailwind CSS']"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Custom Separator --}}
    <x-docs.ui.section
        id="separator-kustom"
        :title="__('docs/input_sub.multiple.sections.separator.title')"
        :description="__('docs/input_sub.multiple.sections.separator.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.multiple.sections.separator.preview_title')">
            <vibe:preview.code>
<\vibe:input.multiple
    name="api_tokens"
    label="{{ __('docs/input_sub.multiple.sections.separator.label') }}"
    description="{{ __('docs/input_sub.multiple.sections.separator.desc_text') }}"
    separator="|"
    value="sk_dev_98234|sk_staging_88712|sk_prod_11902"
    placeholder="{{ __('docs/input_sub.multiple.sections.separator.placeholder') }}"
    copyable
    clearable
/>
            </vibe:preview.code>
            <div class="w-full max-w-lg space-y-3">
                <vibe:input.multiple
                    name="demo_api_tokens"
                    :label="__('docs/input_sub.multiple.sections.separator.label')"
                    :description="__('docs/input_sub.multiple.sections.separator.desc_text')"
                    separator="|"
                    value="sk_dev_98234|sk_staging_88712|sk_prod_11902"
                    :placeholder="__('docs/input_sub.multiple.sections.separator.placeholder')"
                    copyable
                    clearable
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Color Cycle --}}
    <x-docs.ui.section
        id="color-cycle"
        :title="__('docs/input_sub.multiple.sections.cycle.title')"
        :description="__('docs/input_sub.multiple.sections.cycle.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.multiple.sections.cycle.preview_title')">
            <vibe:preview.code>
<\vibe:input.multiple
    name="categories"
    label="{{ __('docs/input_sub.multiple.sections.cycle.label') }}"
    badge-variant="cycle"
    placeholder="{{ __('docs/input_sub.multiple.sections.cycle.placeholder') }}"
    :value="['Backend', 'Frontend', 'DevOps', 'Mobile', 'UI/UX', 'Cloud Computing']"
    clearable
/>
            </vibe:preview.code>
            <div class="w-full max-w-lg space-y-3">
                <vibe:input.multiple
                    name="demo_categories"
                    :label="__('docs/input_sub.multiple.sections.cycle.label')"
                    badge-variant="cycle"
                    :placeholder="__('docs/input_sub.multiple.sections.cycle.placeholder')"
                    :value="['Backend', 'Frontend', 'DevOps', 'Mobile', 'UI/UX', 'Cloud Computing']"
                    clearable
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Clipboard Paste --}}
    <x-docs.ui.section
        id="auto-paste"
        :title="__('docs/input_sub.multiple.sections.paste.title')"
        :description="__('docs/input_sub.multiple.sections.paste.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.multiple.sections.paste.preview_title')">
            <vibe:preview.code>
<\vibe:input.multiple
    name="paste_demo"
    label="{{ __('docs/input_sub.multiple.sections.paste.label') }}"
    description="{{ __('docs/input_sub.multiple.sections.paste.desc_text') }}"
    separator="|"
    badge-variant="cycle"
    placeholder="{{ __('docs/input_sub.multiple.sections.paste.placeholder') }}"
    clearable
    copyable
/>
            </vibe:preview.code>
            <div class="w-full max-w-lg space-y-3">
                <vibe:input.multiple
                    name="demo_paste_demo"
                    :label="__('docs/input_sub.multiple.sections.paste.label')"
                    :description="__('docs/input_sub.multiple.sections.paste.desc_text')"
                    separator="|"
                    badge-variant="cycle"
                    :placeholder="__('docs/input_sub.multiple.sections.paste.placeholder')"
                    clearable
                    copyable
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. POST Serialization --}}
    <x-docs.ui.section
        id="format-post"
        :title="__('docs/input_sub.multiple.sections.post_format.title')"
        :description="__('docs/input_sub.multiple.sections.post_format.desc')"
        :divider="true"
    >
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="p-4 rounded-xl border border-border bg-card/60 space-y-2">
                <span class="font-mono font-semibold text-primary">post-format="string" (Default)</span>
                <p class="text-muted-foreground">{!! __('docs/input_sub.multiple.sections.post_format.fmt_string') !!}</p>
                <code class="block p-2 rounded bg-muted/60 font-mono text-[11px] text-foreground">"laravel,nextjs,php"</code>
            </div>
            <div class="p-4 rounded-xl border border-border bg-card/60 space-y-2">
                <span class="font-mono font-semibold text-primary">post-format="array"</span>
                <p class="text-muted-foreground">{!! __('docs/input_sub.multiple.sections.post_format.fmt_array') !!}</p>
                <code class="block p-2 rounded bg-muted/60 font-mono text-[11px] text-foreground">['laravel', 'nextjs', 'php']</code>
            </div>
            <div class="p-4 rounded-xl border border-border bg-card/60 space-y-2">
                <span class="font-mono font-semibold text-primary">post-format="json"</span>
                <p class="text-muted-foreground">{!! __('docs/input_sub.multiple.sections.post_format.fmt_json') !!}</p>
                <code class="block p-2 rounded bg-muted/60 font-mono text-[11px] text-foreground">'["laravel","nextjs","php"]'</code>
            </div>
        </div>

        <vibe:preview :title="__('docs/input_sub.multiple.sections.post_format.preview_title')">
            <vibe:preview.code>
<\vibe:input.multiple
    name="technologies"
    label="{{ __('docs/input_sub.multiple.sections.post_format.label') }}"
    :delimiters="['|', ',', 'Enter']"
    post-separator=","
    badge-variant="cycle"
    value="laravel,nextjs,php"
/>
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-3">
                <vibe:input.multiple
                    name="demo_technologies"
                    :label="__('docs/input_sub.multiple.sections.post_format.label')"
                    :delimiters="['|', ',', 'Enter']"
                    post-separator=","
                    badge-variant="cycle"
                    value="laravel,nextjs,php"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Min/Max Limits --}}
    <x-docs.ui.section
        id="limit-duplikasi"
        :title="__('docs/input_sub.multiple.sections.limits.title')"
        :description="__('docs/input_sub.multiple.sections.limits.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.multiple.sections.limits.preview_title')">
            <vibe:preview.code>
<\vibe:input.multiple
    name="tags_limited"
    label="{{ __('docs/input_sub.multiple.sections.limits.label') }}"
    :max="4"
    :min="1"
    info="{{ __('docs/input_sub.multiple.sections.limits.info') }}"
    :value="['Alpha', 'Beta']"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3">
                <vibe:input.multiple
                    name="demo_tags_limited"
                    :label="__('docs/input_sub.multiple.sections.limits.label')"
                    :max="4"
                    :min="1"
                    :info="__('docs/input_sub.multiple.sections.limits.info')"
                    :value="['Alpha', 'Beta']"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Sizes --}}
    <x-docs.ui.section
        id="ukuran"
        :title="__('docs/input_sub.multiple.sections.sizes.title')"
        :description="__('docs/input_sub.multiple.sections.sizes.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.multiple.sections.sizes.preview_title')">
            <vibe:preview.code>
<\vibe:input.multiple size="sm" label="Small (sm)" :value="['Laravel', 'PHP']" />
<\vibe:input.multiple size="md" label="Medium (md - Default)" :value="['Laravel', 'Tailwind']" />
<\vibe:input.multiple size="lg" label="Large (lg)" :value="['Laravel', 'Vue.js']" />
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-4">
                <vibe:input.multiple size="sm" label="Small (sm)" :value="['Laravel', 'PHP']" />
                <vibe:input.multiple size="md" label="Medium (md - Default)" :value="['Laravel', 'Tailwind']" />
                <vibe:input.multiple size="lg" label="Large (lg)" :value="['Laravel', 'Vue.js']" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. Controller Test --}}
    <x-docs.ui.section
        id="pengujian-form"
        :title="__('docs/input_sub.multiple.sections.controller_test.title')"
        :description="__('docs/input_sub.multiple.sections.controller_test.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.multiple.sections.controller_test.preview_title')">
            <vibe:preview.code>
<\vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
    @@csrf
    <\vibe:card>
        <\vibe:card.header>
            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.multiple.sections.controller_test.card_title') }}</h3>
            <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/input_sub.multiple.sections.controller_test.card_desc') }}</p>
        </\vibe:card.header>
        <\vibe:card.content class="space-y-4">
            <\vibe:input.multiple name="skills" label="{{ __('docs/input_sub.multiple.sections.controller_test.skills_label') }}" separator="," badge-variant="cycle" :value="['Laravel', 'Next.js', 'Tailwind']" copyable clearable />
            <\vibe:input.multiple name="api_tokens" label="{{ __('docs/input_sub.multiple.sections.controller_test.tokens_label') }}" separator="|" badge-variant="cycle" :value="['KEY_DEV_1', 'KEY_STAGING_2']" copyable clearable />
        </\vibe:card.content>
        <\vibe:card.footer>
            <\vibe:button class="w-full" type="submit" variant="primary">{{ __('docs/input_sub.multiple.sections.controller_test.submit_btn') }}</\vibe:button>
        </\vibe:card.footer>
    </\vibe:card>
</\vibe:form>
            </vibe:preview.code>

            <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                @csrf
                <vibe:card>
                    <vibe:card.header>
                        <h3 class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.multiple.sections.controller_test.card_title') }}</h3>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/input_sub.multiple.sections.controller_test.card_desc') }}</p>
                    </vibe:card.header>
                    <vibe:card.content class="space-y-4">
                        <vibe:input.multiple name="skills" :label="__('docs/input_sub.multiple.sections.controller_test.skills_label')" separator="," badge-variant="cycle" :value="['Laravel', 'Next.js', 'Tailwind']" copyable clearable />
                        <vibe:input.multiple name="api_tokens" :label="__('docs/input_sub.multiple.sections.controller_test.tokens_label')" separator="|" badge-variant="cycle" :value="['KEY_DEV_1', 'KEY_STAGING_2']" copyable clearable />
                    </vibe:card.content>
                    <vibe:card.footer>
                        <vibe:button class="w-full" type="submit" variant="primary">{{ __('docs/input_sub.multiple.sections.controller_test.submit_btn') }}</vibe:button>
                    </vibe:card.footer>
                </vibe:card>
            </vibe:form>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 9. Props Reference --}}
    <x-docs.ui.section
        id="props-referensi"
        :title="__('docs/input_sub.multiple.sections.props.title')"
        :description="__('docs/input_sub.multiple.sections.props.desc')"
        :divider="true"
    >
        <x-docs.ui.props-table :items="__('docs/input_sub.multiple.props_items')" />
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
