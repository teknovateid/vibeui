<x-docs.ui.page
    :title="__('docs/textarea.title')"
    :description="__('docs/textarea.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/textarea.title'), 'url' => route('docs.textarea.index')],
    ]"
    currentRoute="docs.textarea.index"
>
    <x-docs.ui.hero
        :badge="__('docs/textarea.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:textarea"
        :group="__('docs/textarea.group')"
        :title="__('docs/textarea.title')"
        :description="__('docs/textarea.description')"
        currentRoute="docs.textarea.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/textarea.hero_preview.title')">
        <vibe:preview.code>
<\vibe:textarea
    name="summary"
    label="{{ __('docs/textarea.hero_preview.label') }}"
    placeholder="{{ __('docs/textarea.hero_preview.placeholder') }}"
    info="{{ __('docs/textarea.hero_preview.info') }}"
    :autoResize="true"
    :showCount="true"
    :maxlength="240"
    rows="3"
/>
        </vibe:preview.code>
        <div class="w-full max-w-md">
            <vibe:textarea
                name="hero_summary"
                :label="__('docs/textarea.hero_preview.label')"
                :placeholder="__('docs/textarea.hero_preview.placeholder')"
                :info="__('docs/textarea.hero_preview.info')"
                :autoResize="true"
                :showCount="true"
                :maxlength="240"
                rows="3"
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/textarea.installation.title')"
        :description="__('docs/textarea.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/textarea.installation.cli_title')"
            code="php artisan vibe:component textarea"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    @php
        $usageTextareaSnippet = <<<'BLADE'
<vibe:textarea name="bio" label="Biography" rows="3" />
BLADE;
    @endphp
    <x-docs.ui.section
        id="usage"
        :title="__('docs/textarea.usage.title')"
        :description="__('docs/textarea.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/textarea.usage.blade_title')" :code="$usageTextareaSnippet" />
    </x-docs.ui.section>

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/textarea.basic_usage.title')"
        :description="__('docs/textarea.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/textarea.basic_usage.preview_title')">
            <vibe:preview.code>
<\vibe:textarea name="bio" label="{{ __('docs/textarea.basic_usage.bio_label') }}" placeholder="{{ __('docs/textarea.basic_usage.bio_placeholder') }}" rows="3" />
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:textarea name="bio" :label="__('docs/textarea.basic_usage.bio_label')" :placeholder="__('docs/textarea.basic_usage.bio_placeholder')" rows="3" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Auto-Resize --}}
    <x-docs.ui.section
        id="auto-resize"
        :title="__('docs/textarea.autoresize.title')"
        :description="__('docs/textarea.autoresize.desc')"
        divider
    >
        <vibe:preview :title="__('docs/textarea.autoresize.preview_title')">
            <vibe:preview.code>
<\vibe:textarea name="notes" label="{{ __('docs/textarea.autoresize.feedback_label') }}" placeholder="{{ __('docs/textarea.autoresize.feedback_placeholder') }}" :autoResize="true" rows="2" />
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:textarea name="notes" :label="__('docs/textarea.autoresize.feedback_label')" :placeholder="__('docs/textarea.autoresize.feedback_placeholder')" :autoResize="true" rows="2" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Character Counter --}}
    <x-docs.ui.section
        id="penghitung-karakter"
        :title="__('docs/textarea.counter.title')"
        :description="__('docs/textarea.counter.desc')"
        divider
    >
        <vibe:preview :title="__('docs/textarea.counter.preview_title')">
            <vibe:preview.code>
<\vibe:textarea name="tweet" label="{{ __('docs/textarea.counter.tweet_label') }}" placeholder="{{ __('docs/textarea.counter.tweet_placeholder') }}" :maxlength="150" :showCount="true" rows="3" />
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:textarea name="tweet" :label="__('docs/textarea.counter.tweet_label')" :placeholder="__('docs/textarea.counter.tweet_placeholder')" :maxlength="150" :showCount="true" rows="3" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. AI Prompt Composer --}}
    <x-docs.ui.section
        id="prompt-ai"
        :title="__('docs/textarea.prompt.title')"
        :description="__('docs/textarea.prompt.desc')"
        divider
    >
        <vibe:preview :title="__('docs/textarea.prompt.preview_title')">
            <vibe:preview.code>
<\vibe:textarea.prompt
    name="prompt"
    filesName="attachments"
    label="{{ __('docs/textarea.prompt.label') }}"
    placeholder="{{ __('docs/textarea.prompt.placeholder') }}"
    info="{{ __('docs/textarea.prompt.info') }}"
    :clearOnSubmit="true"
    @vibe:prompt-submit="$vibe.toast.success('Prompt sent (' + $event.detail.files.length + ' files)')"
/>
            </vibe:preview.code>
            <div
                class="w-full max-w-2xl"
                x-data="{
                    toastTitle: @js(__('docs/textarea.prompt.submitted_toast_title')),
                    toastBody: @js(__('docs/textarea.prompt.submitted_toast_body')),
                }"
                @vibe:prompt-submit="
                    $vibe.toast.success(
                        toastBody
                            .replace(':chars', ($event.detail.value || '').length)
                            .replace(':files', ($event.detail.files || []).length),
                        toastTitle
                    );
                "
            >
                <vibe:textarea.prompt
                    name="demo_ai_prompt"
                    filesName="demo_ai_files"
                    :label="__('docs/textarea.prompt.label')"
                    :placeholder="__('docs/textarea.prompt.placeholder')"
                    :info="__('docs/textarea.prompt.info')"
                    :clearOnSubmit="true"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Custom Prompt Toolbar & Slots --}}
    <x-docs.ui.section
        id="prompt-toolbar"
        :title="__('docs/textarea.prompt.toolbar_title')"
        :description="__('docs/textarea.prompt.toolbar_desc')"
        divider
    >
        <vibe:preview :title="__('docs/textarea.prompt.toolbar_preview_title')">
            <vibe:preview.code>
<\vibe:textarea.prompt
    name="custom_prompt"
    previewPosition="bottom"
    :showCount="true"
    :maxlength="500"
    placeholder="{{ __('docs/textarea.prompt.toolbar_placeholder') }}"
>
    <x-slot:header>
        <span class="font-medium text-muted-foreground">AI Prompt Composer</span>
        <\vibe:badge variant="secondary" size="xs" class="font-mono">previewPosition="bottom"</\vibe:badge>
    </x-slot:header>
    <x-slot:toolbarStart>
        <\vibe:select
            name="ai_model"
            size="xs"
            variant="filled"
            wrapperClass="w-36!"
            value="gpt-4.1"
            :options="[
                ['value' => 'gpt-4.1', 'label' => 'GPT-4.1'],
                ['value' => 'claude-4', 'label' => 'Claude 4'],
                ['value' => 'gemini-2.5', 'label' => 'Gemini 2.5 Pro'],
            ]"
        />
    </x-slot:toolbarStart>
</\vibe:textarea.prompt>
            </vibe:preview.code>

            <div
                class="w-full max-w-2xl"
                x-data="{
                    toastTitle: @js(__('docs/textarea.prompt.submitted_toast_title')),
                    toastBody: @js(__('docs/textarea.prompt.submitted_toast_body')),
                }"
                @vibe:prompt-submit="
                    $vibe.toast.success(
                        toastBody
                            .replace(':chars', ($event.detail.value || '').length)
                            .replace(':files', ($event.detail.files || []).length),
                        toastTitle
                    );
                "
            >
                <vibe:textarea.prompt
                    name="demo_toolbar_prompt"
                    filesName="demo_toolbar_files"
                    previewPosition="bottom"
                    :showCount="true"
                    :maxlength="500"
                    :placeholder="__('docs/textarea.prompt.toolbar_placeholder')"
                >
                    <x-slot:header>
                        <span class="font-medium text-muted-foreground">{{ __('docs/textarea.prompt.toolbar_header_badge') }}</span>
                        <vibe:badge variant="secondary" size="xs" class="font-mono">previewPosition="bottom"</vibe:badge>
                    </x-slot:header>
                    <x-slot:toolbarStart>
                        <vibe:select
                            name="demo_ai_model"
                            size="xs"
                            variant="filled"
                            wrapperClass="w-38!"
                            value="gpt-4.1"
                            :options="[
                                ['value' => 'gpt-4.1', 'label' => 'GPT-4.1'],
                                ['value' => 'claude-4', 'label' => 'Claude 4'],
                                ['value' => 'gemini-2.5', 'label' => 'Gemini 2.5 Pro'],
                            ]"
                        />
                    </x-slot:toolbarStart>
                </vibe:textarea.prompt>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. File Constraints --}}
    <x-docs.ui.section
        id="prompt-validation"
        :title="__('docs/textarea.prompt.constraints_title')"
        :description="__('docs/textarea.prompt.constraints_desc')"
        divider
    >
        <vibe:preview :title="__('docs/textarea.prompt.constraints_preview_title')">
            <vibe:preview.code>
<\vibe:textarea.prompt
    name="restricted_prompt"
    label="{{ __('docs/textarea.prompt.constraints_label') }}"
    placeholder="{{ __('docs/textarea.prompt.constraints_placeholder') }}"
    accept="image/*,.pdf"
    :maxFiles="3"
    maxSize="2MB"
/>
            </vibe:preview.code>

            <div class="w-full max-w-2xl">
                <vibe:textarea.prompt
                    name="demo_restricted_prompt"
                    filesName="demo_restricted_files"
                    :label="__('docs/textarea.prompt.constraints_label')"
                    :placeholder="__('docs/textarea.prompt.constraints_placeholder')"
                    accept="image/*,.pdf"
                    :maxFiles="3"
                    maxSize="2MB"
                    :showSubmitButton="false"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Mentions (@mention), Quick Suggestions & LoadingMode --}}
    <x-docs.ui.section
        id="prompt-mentions"
        :title="__('docs/textarea.prompt.mentions_title')"
        :description="__('docs/textarea.prompt.mentions_desc')"
        divider
    >
        <vibe:preview :title="__('docs/textarea.prompt.mentions_preview_title')">
            <vibe:preview.code>
@@php
    $catalogItems = [
        [
            'id' => 'matcha',
            'label' => 'Uji Matcha Latte',
            'subtitle' => 'Signature Drinks',
            'category' => 'Produk',
            'trigger' => '@',
            // 'avatar' => 'https://example.com/matcha.jpg', // opsional thumbnail
            'children' => [
                ['id' => 'matcha-oat', 'label' => 'Oat Milk (Large)', 'subtitle' => 'Rp 36.000'],
                ['id' => 'matcha-regular', 'label' => 'Regular Ice', 'subtitle' => 'Rp 32.000'],
            ],
        ],
        ['id' => 'croissant', 'label' => 'Butter Croissant', 'subtitle' => 'Artisan Bakery', 'category' => 'Produk', 'trigger' => '@'],
        ['id' => 'cmd-stock', 'label' => 'stock-report', 'subtitle' => 'Cek stok menipis', 'category' => 'Command', 'trigger' => '/'],
    ];

    $selectedTags = [
        ['id' => 'matcha-oat', 'label' => 'Oat Milk (Large)', 'subtitle' => 'Rp 36.000', 'trigger' => '@'],
    ];
@@endphp

<\vibe:textarea.prompt
    wire:model="prompt"
    :mentions="$catalogItems"
    :mentionTriggers="['@', '/']"
    :selectedMentions="$selectedTags"
    :hasContext="count($selectedTags) > 0"
    loadingMode="spinner"
    :suggestions="['Cek stok hari ini', 'Bandingkan harga', 'Buat promo bundle']"
    @@vibe:prompt-mention-search="$wire.searchCatalog($event.detail.trigger, $event.detail.query)"
    @@vibe:prompt-mention-select="$wire.attachTag($event.detail.item)"
    @@vibe:prompt-mention-remove="$wire.removeTag($event.detail.index)"
/>
            </vibe:preview.code>

            <div class="w-full max-w-2xl">
                <vibe:textarea.prompt
                    id="demo-mentions-prompt"
                    name="demo_mentions_prompt"
                    :label="__('docs/textarea.prompt.mentions_label')"
                    :placeholder="__('docs/textarea.prompt.mentions_placeholder')"
                    loadingMode="spinner"
                    :mentionTriggers="['@', '/']"
                    :suggestions="['Cek stok Matcha Latte', 'Ringkasan omzet minggu ini', 'Cari menu terlaris']"
                    :mentions="[
                        ['id' => 'matcha', 'label' => 'Uji Matcha Latte', 'subtitle' => 'Signature Drinks', 'category' => 'Produk', 'trigger' => '@', 'children' => [
                            ['id' => 'matcha-oat', 'label' => 'Oat Milk (Large)', 'subtitle' => 'Rp 36.000'],
                            ['id' => 'matcha-regular', 'label' => 'Regular Ice', 'subtitle' => 'Rp 32.000'],
                        ]],
                        ['id' => 'croissant', 'label' => 'Butter Croissant', 'subtitle' => 'Artisan Bakery', 'category' => 'Produk', 'trigger' => '@'],
                        ['id' => 'cmd-stock', 'label' => 'stock-report', 'subtitle' => 'Cek stok menipis', 'category' => 'Command', 'trigger' => '/'],
                    ]"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. Form Testing ($request->all()) --}}
    <x-docs.ui.section
        id="pengujian-form"
        :title="__('docs/textarea.test.title')"
        :description="__('docs/textarea.test.desc')"
        divider
    >
        <vibe:preview :title="__('docs/textarea.test.preview_title')">
            <vibe:preview.code>
<\vibe:form action="{{ route('docs.form.store') }}" method="POST" enctype="multipart/form-data" class="w-full max-w-lg mx-auto">
    @@csrf
    <\vibe:card>
        <\vibe:card.header>
            <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/textarea.test.card_title') }}</p>
            <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/textarea.test.card_desc') }}</p>
        </\vibe:card.header>

        <\vibe:card.content class="space-y-4">
            <\vibe:textarea name="feedback_summary" label="{{ __('docs/textarea.test.feedback_label') }}" placeholder="{{ __('docs/textarea.test.feedback_placeholder') }}" rows="2" required />
            <\vibe:textarea name="detailed_notes" label="{{ __('docs/textarea.test.notes_label') }}" placeholder="{{ __('docs/textarea.test.notes_placeholder') }}" :autoResize="true" :showCount="true" :maxlength="300" rows="3" />
            <\vibe:textarea.prompt name="ai_prompt" filesName="attachments" label="{{ __('docs/textarea.test.prompt_label') }}" placeholder="{{ __('docs/textarea.test.prompt_placeholder') }}" :enterToSubmit="false" :showSubmitButton="false" />
        </\vibe:card.content>

        <\vibe:card.footer>
            <\vibe:button class="w-full" type="submit" variant="primary">
                {{ __('docs/textarea.test.submit_btn') }}
            </\vibe:button>
        </\vibe:card.footer>
    </\vibe:card>
</\vibe:form>
            </vibe:preview.code>

            <vibe:form action="{{ route('docs.form.store') }}" method="POST" enctype="multipart/form-data" class="w-full max-w-lg mx-auto">
                @csrf
                <vibe:card>
                    <vibe:card.header>
                        <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/textarea.test.card_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/textarea.test.card_desc') }}</p>
                    </vibe:card.header>

                    <vibe:card.content class="space-y-4">
                        <vibe:textarea name="feedback_summary" :label="__('docs/textarea.test.feedback_label')" :placeholder="__('docs/textarea.test.feedback_placeholder')" rows="2" required />
                        <vibe:textarea name="detailed_notes" :label="__('docs/textarea.test.notes_label')" :placeholder="__('docs/textarea.test.notes_placeholder')" :autoResize="true" :showCount="true" :maxlength="300" rows="3" />
                        <vibe:textarea.prompt name="ai_prompt" filesName="attachments" :label="__('docs/textarea.test.prompt_label')" :placeholder="__('docs/textarea.test.prompt_placeholder')" :enterToSubmit="false" :showSubmitButton="false" />
                    </vibe:card.content>

                    <vibe:card.footer>
                        <vibe:button class="w-full" type="submit" variant="primary">
                            {{ __('docs/textarea.test.submit_btn') }}
                        </vibe:button>
                    </vibe:card.footer>
                </vibe:card>
            </vibe:form>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. API Reference --}}
    <x-docs.ui.section
        id="referensi-props"
        :title="__('docs/textarea.props.title')"
        :description="__('docs/textarea.props.desc')"
        :divider="false"
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-textarea-props" class="text-base font-semibold text-foreground">{{ __('docs/textarea.props.main_title') }}</h3>
                <x-docs.ui.props-table :items="[
                    ['label', 'string | null', 'null', __('docs/textarea.props.items.label')],
                    ['id', 'string | null', 'auto', __('docs/textarea.props.items.id')],
                    ['name', 'string | null', 'null', __('docs/textarea.props.items.name')],
                    ['rows', 'int', '3', __('docs/textarea.props.items.rows')],
                    ['placeholder', 'string | null', 'null', __('docs/textarea.props.items.placeholder')],
                    ['size', '\'xs\' | \'sm\' | \'md\' | \'lg\' | \'xl\'', '\'md\'', __('docs/textarea.props.items.size')],
                    ['variant', '\'primary\' | \'outline\' | \'filled\' | \'flush\' | \'ghost\'', '\'primary\'', __('docs/textarea.props.items.variant')],
                    ['autoResize', 'bool', 'false', __('docs/textarea.props.items.autoResize')],
                    ['showCount', 'bool', 'false', __('docs/textarea.props.items.showCount')],
                    ['maxlength', 'int | null', 'null', __('docs/textarea.props.items.maxlength')],
                    ['description', 'string | null', 'null', __('docs/textarea.props.items.description')],
                    ['info', 'string | null', 'null', __('docs/textarea.props.items.info')],
                    ['error', 'string | bool | null', 'null', __('docs/textarea.props.items.error')],
                    ['errorName', 'string | null', 'null', __('docs/textarea.props.items.errorName')],
                    ['wrapperClass', 'string | null', 'null', __('docs/textarea.props.items.wrapperClass')],
                    ['animation', '\'shake\' | \'pop\' | \'pulse\' | \'wobble\' | \'auto\' | bool', 'false', __('docs/textarea.props.items.animation')],
                ]" />
            </div>

            <div class="space-y-3">
                <h3 id="referensi-prompt-props" class="text-base font-semibold text-foreground">{{ __('docs/textarea.props.prompt_title') }}</h3>
                <x-docs.ui.props-table :items="[
                    ['label', 'string | null', 'null', __('docs/textarea.props.prompt_items.label')],
                    ['id', 'string | null', 'auto', __('docs/textarea.props.prompt_items.id')],
                    ['name', 'string | null', 'null', __('docs/textarea.props.prompt_items.name')],
                    ['value', 'string | null', 'null', __('docs/textarea.props.prompt_items.value')],
                    ['placeholder', 'string | null', 'null', __('docs/textarea.props.prompt_items.placeholder')],
                    ['rows', 'int', '2', __('docs/textarea.props.prompt_items.rows')],
                    ['maxHeight', 'string', '\'12rem\'', __('docs/textarea.props.prompt_items.maxHeight')],
                    ['size', '\'sm\' | \'md\' | \'lg\'', '\'md\'', __('docs/textarea.props.prompt_items.size')],
                    ['variant', '\'primary\' | \'outline\' | \'filled\'', '\'primary\'', __('docs/textarea.props.prompt_items.variant')],
                    ['showCount', 'bool', 'false', __('docs/textarea.props.prompt_items.showCount')],
                    ['maxlength', 'int | null', 'null', __('docs/textarea.props.prompt_items.maxlength')],
                    ['description', 'string | null', 'null', __('docs/textarea.props.prompt_items.description')],
                    ['info', 'string | null', 'null', __('docs/textarea.props.prompt_items.info')],
                    ['error', 'string | bool | null', 'null', __('docs/textarea.props.prompt_items.error')],
                    ['errorName', 'string | null', 'null', __('docs/textarea.props.prompt_items.errorName')],
                    ['wrapperClass', 'string | null', 'null', __('docs/textarea.props.prompt_items.wrapperClass')],
                    ['textareaClass', 'string | null', 'null', __('docs/textarea.props.prompt_items.textareaClass')],
                    ['animation', '\'shake\' | \'pop\' | \'pulse\' | \'wobble\' | \'auto\' | bool', 'false', __('docs/textarea.props.prompt_items.animation')],
                    ['disabled', 'bool', 'false', __('docs/textarea.props.prompt_items.disabled')],
                    ['readonly', 'bool', 'false', __('docs/textarea.props.prompt_items.readonly')],
                    ['required', 'bool', 'false', __('docs/textarea.props.prompt_items.required')],
                    ['filesName', 'string | null', '\'attachments\'', __('docs/textarea.props.prompt_items.filesName')],
                    ['filesId', 'string | null', 'auto', __('docs/textarea.props.prompt_items.filesId')],
                    ['filesWireModel', 'string | null', 'null', __('docs/textarea.props.prompt_items.filesWireModel')],
                    ['accept', 'string | null', 'null', __('docs/textarea.props.prompt_items.accept')],
                    ['multiple', 'bool', 'true', __('docs/textarea.props.prompt_items.multiple')],
                    ['maxFiles', 'int | null', '10', __('docs/textarea.props.prompt_items.maxFiles')],
                    ['maxSize', 'string | int', '\'10MB\'', __('docs/textarea.props.prompt_items.maxSize')],
                    ['allowPaste', 'bool', 'true', __('docs/textarea.props.prompt_items.allowPaste')],
                    ['allowDrop', 'bool', 'true', __('docs/textarea.props.prompt_items.allowDrop')],
                    ['preview', 'bool', 'true', __('docs/textarea.props.prompt_items.preview')],
                    ['previewPosition', '\'top\' | \'bottom\'', '\'top\'', __('docs/textarea.props.prompt_items.previewPosition')],
                    ['lightbox', 'bool', 'true', __('docs/textarea.props.prompt_items.lightbox')],
                    ['showAttachButton', 'bool', 'true', __('docs/textarea.props.prompt_items.showAttachButton')],
                    ['attachLabel', 'string | null', 'localized', __('docs/textarea.props.prompt_items.attachLabel')],
                    ['showPasteHint', 'bool', 'true', __('docs/textarea.props.prompt_items.showPasteHint')],
                    ['enterToSubmit', 'bool', 'true', __('docs/textarea.props.prompt_items.enterToSubmit')],
                    ['showSubmitButton', 'bool', 'true', __('docs/textarea.props.prompt_items.showSubmitButton')],
                    ['submitLabel', 'string | null', 'localized', __('docs/textarea.props.prompt_items.submitLabel')],
                    ['submitType', '\'submit\' | \'button\'', '\'submit\'', __('docs/textarea.props.prompt_items.submitType')],
                    ['loading', 'bool', 'false', __('docs/textarea.props.prompt_items.loading')],
                    ['loadingMode', '\'stop\' | \'spinner\'', '\'stop\'', __('docs/textarea.props.prompt_items.loadingMode')],
                    ['sendingLabel', 'string | null', 'localized', __('docs/textarea.props.prompt_items.sendingLabel')],
                    ['stopLabel', 'string | null', 'localized', __('docs/textarea.props.prompt_items.stopLabel')],
                    ['clearOnSubmit', 'bool', 'false', __('docs/textarea.props.prompt_items.clearOnSubmit')],
                    ['hasContext', 'bool', 'false', __('docs/textarea.props.prompt_items.hasContext')],
                    ['canSubmitWhenEmpty', 'bool', 'false', __('docs/textarea.props.prompt_items.canSubmitWhenEmpty')],
                    ['suggestions', 'array | slot', '[]', __('docs/textarea.props.prompt_items.suggestions')],
                    ['suggestionAutoSubmit', 'bool', 'false', __('docs/textarea.props.prompt_items.suggestionAutoSubmit')],
                    ['mentions', 'bool | array', 'false', __('docs/textarea.props.prompt_items.mentions')],
                    ['mentionTriggers', 'array', '[\'@\']', __('docs/textarea.props.prompt_items.mentionTriggers')],
                    ['mentionItems', 'array', '[]', __('docs/textarea.props.prompt_items.mentionItems')],
                    ['selectedMentions', 'array', '[]', __('docs/textarea.props.prompt_items.selectedMentions')],
                    ['mentionDebounce', 'int', '200', __('docs/textarea.props.prompt_items.mentionDebounce')],
                    ['mentionMinChars', 'int', '0', __('docs/textarea.props.prompt_items.mentionMinChars')],
                    ['mentionLoading', 'bool', 'false', __('docs/textarea.props.prompt_items.mentionLoading')],
                    ['mentionEmptyText', 'string | null', 'localized', __('docs/textarea.props.prompt_items.mentionEmptyText')],
                    ['mentionInsertMode', '\'chip\' | \'inline\'', '\'chip\'', __('docs/textarea.props.prompt_items.mentionInsertMode')],
                ]" />
            </div>

            <div class="space-y-3">
                <h3 id="api-prompt-slots" class="text-base font-semibold text-foreground">{{ __('docs/textarea.props.prompt_slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="[
                    ['header', __('docs/textarea.props.prompt_slots.header')],
                    ['mentionChips', __('docs/textarea.props.prompt_slots.mentionChips')],
                    ['suggestions', __('docs/textarea.props.prompt_slots.suggestions')],
                    ['toolbarStart', __('docs/textarea.props.prompt_slots.toolbarStart')],
                    ['toolbarEnd', __('docs/textarea.props.prompt_slots.toolbarEnd')],
                    ['submitButton', __('docs/textarea.props.prompt_slots.submitButton')],
                ]" />
            </div>

            <div class="space-y-3">
                <h3 id="api-prompt-events" class="text-base font-semibold text-foreground">{{ __('docs/textarea.props.prompt_events_title') }}</h3>
                <x-docs.ui.props-table mode="events" :items="[
                    ['vibe:prompt-submit', '{ id, value, files, mentions }', __('docs/textarea.props.prompt_events.vibe_prompt_submit')],
                    ['vibe:prompt-stop', '{ value, files, mentions }', __('docs/textarea.props.prompt_events.vibe_prompt_stop')],
                    ['vibe:prompt-reset', '{ id?, clearFiles? }', __('docs/textarea.props.prompt_events.vibe_prompt_reset')],
                    ['vibe:prompt-sync', '{ id? }', __('docs/textarea.props.prompt_events.vibe_prompt_sync')],
                    ['vibe:prompt-suggestion', '{ id, label, prompt, item }', __('docs/textarea.props.prompt_events.vibe_prompt_suggestion')],
                    ['vibe:prompt-mention-search', '{ id, trigger, query }', __('docs/textarea.props.prompt_events.vibe_prompt_mention_search')],
                    ['vibe:prompt-mention-select', '{ id, trigger, item, parent, query }', __('docs/textarea.props.prompt_events.vibe_prompt_mention_select')],
                    ['vibe:prompt-mention-remove', '{ id, item, index }', __('docs/textarea.props.prompt_events.vibe_prompt_mention_remove')],
                ]" />
            </div>
        </div>
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
