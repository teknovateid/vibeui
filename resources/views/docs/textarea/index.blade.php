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
        :group="__('docs/textarea.group')"
        :title="__('docs/textarea.title')"
        :description="__('docs/textarea.description')"
    >
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach (['primary', 'outline', 'filled', 'flush', 'ghost'] as $v)
                <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $v }}</vibe:badge>
            @endforeach
            <span class="text-muted-foreground/40 text-xs">|</span>
            <vibe:badge variant="primary" size="sm" class="font-mono text-[11px]">vibe:textarea.prompt</vibe:badge>
            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">:autoResize="true"</vibe:badge>
            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">:showCount="true"</vibe:badge>
            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">rows="3"</vibe:badge>
        </div>
    </x-docs.ui.hero>

            {{-- 1. Basic Usage --}}
            <section id="penggunaan-dasar" class="space-y-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/textarea.basic_usage.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/textarea.basic_usage.desc') !!}
                    </p>
                </div>

                <vibe:preview :title="__('docs/textarea.basic_usage.preview_title')">
                    <vibe:preview.code>
                        <vibe:textarea name="bio" label="{{ __('docs/textarea.basic_usage.bio_label') }}" placeholder="{{ __('docs/textarea.basic_usage.bio_placeholder') }}" rows="3" />
                    </vibe:preview.code>
                    <div class="w-full max-w-md">
                        <vibe:textarea name="bio" :label="__('docs/textarea.basic_usage.bio_label')" :placeholder="__('docs/textarea.basic_usage.bio_placeholder')" rows="3" />
                    </div>
                </vibe:preview>
            </section>

            {{-- 2. Auto-Resize --}}
            <section id="auto-resize" class="space-y-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/textarea.autoresize.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/textarea.autoresize.desc') !!}
                    </p>
                </div>

                <vibe:preview :title="__('docs/textarea.autoresize.preview_title')">
                    <vibe:preview.code>
                        <vibe:textarea name="notes" label="{{ __('docs/textarea.autoresize.feedback_label') }}" placeholder="{{ __('docs/textarea.autoresize.feedback_placeholder') }}" :autoResize="true" rows="2" />
                    </vibe:preview.code>
                    <div class="w-full max-w-md">
                        <vibe:textarea name="notes" :label="__('docs/textarea.autoresize.feedback_label')" :placeholder="__('docs/textarea.autoresize.feedback_placeholder')" :autoResize="true" rows="2" />
                    </div>
                </vibe:preview>
            </section>

            {{-- 3. Character Counter --}}
            <section id="penghitung-karakter" class="space-y-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/textarea.counter.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/textarea.counter.desc') !!}
                    </p>
                </div>

                <vibe:preview :title="__('docs/textarea.counter.preview_title')">
                    <vibe:preview.code>
                        <vibe:textarea name="tweet" label="{{ __('docs/textarea.counter.tweet_label') }}" placeholder="{{ __('docs/textarea.counter.tweet_placeholder') }}" :maxlength="150" :showCount="true" rows="3" />
                    </vibe:preview.code>
                    <div class="w-full max-w-md">
                        <vibe:textarea name="tweet" :label="__('docs/textarea.counter.tweet_label')" :placeholder="__('docs/textarea.counter.tweet_placeholder')" :maxlength="150" :showCount="true" rows="3" />
                    </div>
                </vibe:preview>
            </section>

            {{-- 4. AI Prompt Composer (Clipboard Paste & File Preview) --}}
            <section id="prompt-ai" class="space-y-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="text-xl font-bold text-foreground">{{ __('docs/textarea.prompt.title') }}</h2>
                        <vibe:badge variant="primary" size="sm" class="font-mono rounded-full">{{ __('docs/textarea.prompt.badge') }}</vibe:badge>
                    </div>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/textarea.prompt.desc') !!}
                    </p>
                </div>

                <vibe:preview :title="__('docs/textarea.prompt.preview_title')">
                    <vibe:preview.code>
                        <vibe:textarea.prompt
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
            </section>

            {{-- 5. Custom Prompt Toolbar & Slots --}}
            <section id="prompt-toolbar" class="space-y-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/textarea.prompt.toolbar_title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/textarea.prompt.toolbar_desc') !!}
                    </p>
                </div>

                <vibe:preview :title="__('docs/textarea.prompt.toolbar_preview_title')">
                    <vibe:preview.code>
                        <vibe:textarea.prompt
                            name="custom_prompt"
                            previewPosition="bottom"
                            :showCount="true"
                            :maxlength="500"
                            placeholder="{{ __('docs/textarea.prompt.toolbar_placeholder') }}"
                        >
                            <x-slot:header>
                                <span class="text-muted-foreground">{{ __('docs/textarea.prompt.toolbar_header_badge') }}</span>
                            </x-slot:header>
                            <x-slot:toolbarStart>
                                <vibe:select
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
                        </vibe:textarea.prompt>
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
                                <vibe:badge variant="outline" size="xs" class="font-mono">previewPosition="bottom"</vibe:badge>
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
            </section>

            {{-- 6. File Constraints --}}
            <section id="prompt-validation" class="space-y-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/textarea.prompt.constraints_title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/textarea.prompt.constraints_desc') !!}
                    </p>
                </div>

                <vibe:preview :title="__('docs/textarea.prompt.constraints_preview_title')">
                    <vibe:preview.code>
                        <vibe:textarea.prompt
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
            </section>

            {{-- 7. Form Testing ($request->all()) --}}
            <section id="pengujian-form" class="space-y-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-bold text-foreground">{{ __('docs/textarea.test.title') }}</h2>
                        <vibe:badge variant="primary" size="sm" class="rounded-full">{{ __('docs/textarea.test.badge') }}</vibe:badge>
                    </div>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/textarea.test.desc') !!}
                    </p>
                </div>

                <vibe:preview :title="__('docs/textarea.test.preview_title')">
                    <vibe:preview.code>
                        <vibe:form action="{{ route('docs.form.store') }}" method="POST" enctype="multipart/form-data" class="w-full max-w-lg mx-auto">
                            @csrf
                            <vibe:card>
                                <vibe:card.header>
                                    <h3 class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/textarea.test.card_title') }}</h3>
                                    <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/textarea.test.card_desc') }}</p>
                                </vibe:card.header>

                                <vibe:card.content class="space-y-4">
                                    <vibe:textarea name="feedback_summary" label="{{ __('docs/textarea.test.feedback_label') }}" placeholder="{{ __('docs/textarea.test.feedback_placeholder') }}" rows="2" required />

                                    <vibe:textarea name="detailed_notes" label="{{ __('docs/textarea.test.notes_label') }}" placeholder="{{ __('docs/textarea.test.notes_placeholder') }}" :autoResize="true" :showCount="true" :maxlength="300" rows="3" />

                                    <vibe:textarea.prompt name="ai_prompt" filesName="attachments" label="{{ __('docs/textarea.test.prompt_label') }}" placeholder="{{ __('docs/textarea.test.prompt_placeholder') }}" :enterToSubmit="false" :showSubmitButton="false" />
                                </vibe:card.content>

                                <vibe:card.footer>
                                    <vibe:button class="w-full" type="submit" variant="primary">
                                        {{ __('docs/textarea.test.submit_btn') }}
                                    </vibe:button>
                                </vibe:card.footer>
                            </vibe:card>
                        </vibe:form>
                    </vibe:preview.code>

                    <vibe:form action="{{ route('docs.form.store') }}" method="POST" enctype="multipart/form-data" class="w-full max-w-lg mx-auto">
                        @csrf
                        <vibe:card>
                            <vibe:card.header>
                                <h3 class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/textarea.test.card_title') }}</h3>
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
            </section>

            {{-- 8. Props Reference (<vibe:textarea>) --}}
            <section id="referensi-props" class="space-y-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/textarea.props.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/textarea.props.desc') !!}
                    </p>
                </div>

                <vibe:table>
                    <vibe:table.header>
                        <vibe:table.column class="whitespace-nowrap">{{ __('docs/textarea.props.columns.prop') }}</vibe:table.column>
                        <vibe:table.column class="whitespace-nowrap">{{ __('docs/textarea.props.columns.type') }}</vibe:table.column>
                        <vibe:table.column class="whitespace-nowrap">{{ __('docs/textarea.props.columns.default') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/textarea.props.columns.desc') }}</vibe:table.column>
                    </vibe:table.header>
                    <vibe:table.rows>
                        @php
                            $textareaProps = [['name', 'string', 'null', __('docs/textarea.props.items.name')], ['id', 'string', 'auto', __('docs/textarea.props.items.id')], ['label', 'string', 'null', __('docs/textarea.props.items.label')], ['description', 'string', 'null', __('docs/textarea.props.items.description')], ['placeholder', 'string', 'null', __('docs/textarea.props.items.placeholder')], ['rows', 'int', '3', __('docs/textarea.props.items.rows')], ['size', "'xs'|'sm'|'md'|'lg'|'xl'", "'md'", __('docs/textarea.props.items.size')], ['variant', "'primary'|'outline'|'filled'|'flush'|'ghost'", "'primary'", __('docs/textarea.props.items.variant')], ['autoResize', 'bool', 'false', __('docs/textarea.props.items.autoResize')], ['showCount', 'bool', 'false', __('docs/textarea.props.items.showCount')], ['maxlength', 'int', 'null', __('docs/textarea.props.items.maxlength')], ['info', 'string', 'null', __('docs/textarea.props.items.info')], ['error', 'string|bool', 'null', __('docs/textarea.props.items.error')], ['errorName', 'string', 'null', __('docs/textarea.props.items.errorName')], ['animation', "'shake'|'pop'|'pulse'|'wobble'|'auto'|bool", 'false', __('docs/textarea.props.items.animation')], ['disabled', 'bool', 'false', __('docs/textarea.props.items.disabled')], ['readonly', 'bool', 'false', __('docs/textarea.props.items.readonly')], ['wrapperClass', 'string', 'null', __('docs/textarea.props.items.wrapperClass')]];
                        @endphp
                        @foreach ($textareaProps as [$prop, $type, $default, $desc])
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">{{ $prop }}</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground whitespace-nowrap">{{ $type }}</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground/70 whitespace-nowrap">{{ $default }}</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{!! $desc !!}</vibe:table.cell>
                            </vibe:table.row>
                        @endforeach
                    </vibe:table.rows>
                </vibe:table>
            </section>

            {{-- 9. Prompt Props Reference (<vibe:textarea.prompt>) --}}
            <section id="referensi-prompt-props" class="space-y-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/textarea.props.prompt_title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/textarea.props.prompt_desc') !!}
                    </p>
                </div>

                <vibe:table>
                    <vibe:table.header>
                        <vibe:table.column class="whitespace-nowrap">{{ __('docs/textarea.props.columns.prop') }}</vibe:table.column>
                        <vibe:table.column class="whitespace-nowrap">{{ __('docs/textarea.props.columns.type') }}</vibe:table.column>
                        <vibe:table.column class="whitespace-nowrap">{{ __('docs/textarea.props.columns.default') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/textarea.props.columns.desc') }}</vibe:table.column>
                    </vibe:table.header>
                    <vibe:table.rows>
                        @php
                            $promptProps = [
                                ['filesName', 'string', "'attachments'", __('docs/textarea.props.prompt_items.filesName')],
                                ['filesWireModel', 'string', 'null', __('docs/textarea.props.prompt_items.filesWireModel')],
                                ['accept', 'string', 'null', __('docs/textarea.props.prompt_items.accept')],
                                ['multiple', 'bool', 'true', __('docs/textarea.props.prompt_items.multiple')],
                                ['maxFiles', 'int|null', '10', __('docs/textarea.props.prompt_items.maxFiles')],
                                ['maxSize', 'string|int', "'10MB'", __('docs/textarea.props.prompt_items.maxSize')],
                                ['allowPaste', 'bool', 'true', __('docs/textarea.props.prompt_items.allowPaste')],
                                ['allowDrop', 'bool', 'true', __('docs/textarea.props.prompt_items.allowDrop')],
                                ['preview', 'bool', 'true', __('docs/textarea.props.prompt_items.preview')],
                                ['previewPosition', "'top'|'bottom'", "'top'", __('docs/textarea.props.prompt_items.previewPosition')],
                                ['lightbox', 'bool', 'true', __('docs/textarea.props.prompt_items.lightbox')],
                                ['enterToSubmit', 'bool', 'true', __('docs/textarea.props.prompt_items.enterToSubmit')],
                                ['maxHeight', 'string', "'12rem'", __('docs/textarea.props.prompt_items.maxHeight')],
                                ['loading', 'bool', 'false', __('docs/textarea.props.prompt_items.loading')],
                                ['clearOnSubmit', 'bool', 'false', __('docs/textarea.props.prompt_items.clearOnSubmit')],
                                ['slots', 'slot', '—', __('docs/textarea.props.prompt_items.slots')],
                            ];
                        @endphp
                        @foreach ($promptProps as [$prop, $type, $default, $desc])
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">{{ $prop }}</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground whitespace-nowrap">{{ $type }}</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground/70 whitespace-nowrap">{{ $default }}</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{!! $desc !!}</vibe:table.cell>
                            </vibe:table.row>
                        @endforeach
                    </vibe:table.rows>
                </vibe:table>
            </section>

    <x-slot:overlays>
        {{-- Reusable Modal Pengujian $request->all() --}}
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
