<x-docs.ui.page
    :title="__('docs/input_sub.multiple.seo_title')"
    :description="__('docs/input_sub.multiple.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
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
        currentRoute="docs.input.multiple"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/input_sub.multiple.hero_preview.title')">
        <vibe:preview.code>
<\vibe:input.multiple
    name="skills"
    label="{{ __('docs/input_sub.multiple.hero_preview.label') }}"
    placeholder="{{ __('docs/input_sub.multiple.hero_preview.placeholder') }}"
    :value="['Laravel', 'Livewire', 'Tailwind CSS']"
/>
        </vibe:preview.code>
        <div class="w-full max-w-md">
            <vibe:input.multiple
                name="demo_skills_hero"
                :label="__('docs/input_sub.multiple.hero_preview.label')"
                :placeholder="__('docs/input_sub.multiple.hero_preview.placeholder')"
                :value="['Laravel', 'Livewire', 'Tailwind CSS']"
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/input_sub.common.installation.title')"
        :description="__('docs/input_sub.common.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/input_sub.common.installation.cli_title')"
            code="php artisan vibe:component input"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/input_sub.common.usage.title')"
        :description="__('docs/input_sub.multiple.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/input_sub.common.usage.blade_title')"
        >
<\vibe:input.multiple name="skills" :value="['Laravel', 'Livewire']" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- Example 1: Size --}}
    <x-docs.ui.section
        id="size"
        :title="__('docs/input_sub.multiple.sections.size.title')"
        :description="__('docs/input_sub.multiple.sections.size.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.multiple.sections.size.preview_title')">
            <vibe:preview.code>
<\vibe:input.multiple size="xs" :value="['Laravel', 'PHP']" />
<\vibe:input.multiple size="sm" :value="['Laravel', 'PHP']" />
<\vibe:input.multiple size="md" :value="['Laravel', 'Tailwind']" />
<\vibe:input.multiple size="lg" :value="['Laravel', 'Vue.js']" />
<\vibe:input.multiple size="xl" :value="['Laravel', 'Alpine']" />
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-3">
                @foreach (['xs' => ['Laravel', 'PHP'], 'sm' => ['Laravel', 'PHP'], 'md' => ['Laravel', 'Tailwind'], 'lg' => ['Laravel', 'Vue.js'], 'xl' => ['Laravel', 'Alpine']] as $sz => $vals)
                    <div class="space-y-1">
                        <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">size="{{ $sz }}"</span>
                        <vibe:input.multiple :name="'multi_size_' . $sz" :size="$sz" :value="$vals" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 2: Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/input_sub.multiple.sections.variants.title')"
        :description="__('docs/input_sub.multiple.sections.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.multiple.sections.variants.preview_title')">
            <vibe:preview.code>
<\vibe:input.multiple variant="primary" :value="['Primary']" />
<\vibe:input.multiple variant="outline" :value="['Outline']" />
<\vibe:input.multiple variant="filled" :value="['Filled']" />
<\vibe:input.multiple variant="flush" :value="['Flush']" />
<\vibe:input.multiple variant="ghost" :value="['Ghost']" />
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-3">
                @foreach (['primary', 'outline', 'filled', 'flush', 'ghost'] as $var)
                    <div class="space-y-1">
                        <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">variant="{{ $var }}"</span>
                        <vibe:input.multiple :name="'multi_var_' . $var" :variant="$var" :value="[ucfirst($var)]" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 3: Custom Separator --}}
    <x-docs.ui.section
        id="separator"
        :title="__('docs/input_sub.multiple.sections.separator.title')"
        :description="__('docs/input_sub.multiple.sections.separator.desc')"
        divider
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
            <div class="w-full max-w-lg">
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

    {{-- Example 4: Badge Variants & Color Cycle --}}
    <x-docs.ui.section
        id="badge-variants"
        :title="__('docs/input_sub.multiple.sections.cycle.title')"
        :description="__('docs/input_sub.multiple.sections.cycle.desc')"
        divider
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
            <div class="w-full max-w-lg">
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

    {{-- Example 5: Clipboard Auto-Paste --}}
    <x-docs.ui.section
        id="clipboard-paste"
        :title="__('docs/input_sub.multiple.sections.paste.title')"
        :description="__('docs/input_sub.multiple.sections.paste.desc')"
        divider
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
            <div class="w-full max-w-lg">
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

    {{-- Example 6: Min/Max Limits --}}
    <x-docs.ui.section
        id="limits"
        :title="__('docs/input_sub.multiple.sections.limits.title')"
        :description="__('docs/input_sub.multiple.sections.limits.desc')"
        divider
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
            <div class="w-full max-w-sm">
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

    {{-- Example 7: POST Serialization Formats --}}
    <x-docs.ui.section
        id="post-format"
        :title="__('docs/input_sub.multiple.sections.post_format.title')"
        :description="__('docs/input_sub.multiple.sections.post_format.desc')"
        divider
    >
        <div class="space-y-6">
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
                <div class="w-full max-w-md">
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

            <div class="space-y-4">
                <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.multiple.sections.post_format.modes_title') }}</h3>
                <div class="space-y-5">
                    <div class="space-y-2">
                        <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/input_sub.multiple.sections.post_format.string_desc')) !!}</p>
                        <vibe:highlight language="blade" :title="__('docs/input_sub.multiple.sections.post_format.string_title')">
<\vibe:input.multiple name="technologies" post-format="string" post-separator="," value="laravel,nextjs,php" />
{{-- $request->input('technologies') => "laravel,nextjs,php" --}}
                        </vibe:highlight>
                    </div>

                    <div class="space-y-2">
                        <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/input_sub.multiple.sections.post_format.array_desc')) !!}</p>
                        <vibe:highlight language="blade" :title="__('docs/input_sub.multiple.sections.post_format.array_title')">
<\vibe:input.multiple name="technologies" post-format="array" :value="['laravel', 'nextjs', 'php']" />
{{-- $request->input('technologies') => ['laravel', 'nextjs', 'php'] --}}
                        </vibe:highlight>
                    </div>

                    <div class="space-y-2">
                        <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/input_sub.multiple.sections.post_format.json_desc')) !!}</p>
                        <vibe:highlight language="blade" :title="__('docs/input_sub.multiple.sections.post_format.json_title')">
<\vibe:input.multiple name="technologies" post-format="json" :value="['laravel', 'nextjs', 'php']" />
{{-- $request->input('technologies') => '["laravel","nextjs","php"]' --}}
                        </vibe:highlight>
                    </div>
                </div>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- Example 8: Controller Test --}}
    <x-docs.ui.section
        id="controller-test"
        :title="__('docs/input_sub.multiple.sections.controller_test.title')"
        :description="__('docs/input_sub.multiple.sections.controller_test.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.multiple.sections.controller_test.preview_title')">
            <vibe:preview.code>
<\vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
    @@csrf
    <\vibe:card>
        <\vibe:card.header>
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.multiple.sections.controller_test.card_title') }}</h3>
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
                        <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.multiple.sections.controller_test.card_title') }}</h3>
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

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/input_sub.common.api.title')"
        :description="__('docs/input_sub.multiple.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-input-multiple" class="text-base font-semibold text-foreground">{{ __('docs/input_sub.multiple.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/input_sub.multiple.api.props')" />
            </div>
        </div>
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
