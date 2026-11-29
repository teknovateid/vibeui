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

            {{-- 4. Form Testing ($request->all()) --}}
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
                        <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                            @csrf
                            <vibe:card>
                                <vibe:card.header>
                                    <h3 class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/textarea.test.card_title') }}</h3>
                                    <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/textarea.test.card_desc') }}</p>
                                </vibe:card.header>

                                <vibe:card.content class="space-y-4">
                                    <vibe:textarea name="feedback_summary" :label="__('docs/textarea.test.feedback_label')" :placeholder="__('docs/textarea.test.feedback_placeholder')" rows="2" required />

                                    <vibe:textarea name="detailed_notes" :label="__('docs/textarea.test.notes_label')" :placeholder="__('docs/textarea.test.notes_placeholder')" :autoResize="true" :showCount="true" :maxlength="300" rows="3" />
                                </vibe:card.content>

                                <vibe:card.footer>
                                    <vibe:button class="w-full" type="submit" variant="primary">
                                        {{ __('docs/textarea.test.submit_btn') }}
                                    </vibe:button>
                                </vibe:card.footer>
                            </vibe:card>
                        </vibe:form>
                    </vibe:preview.code>

                    <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                        @csrf
                        <vibe:card>
                            <vibe:card.header>
                                <h3 class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/textarea.test.card_title') }}</h3>
                                <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/textarea.test.card_desc') }}</p>
                            </vibe:card.header>

                            <vibe:card.content class="space-y-4">
                                <vibe:textarea name="feedback_summary" :label="__('docs/textarea.test.feedback_label')" :placeholder="__('docs/textarea.test.feedback_placeholder')" rows="2" required />

                                <vibe:textarea name="detailed_notes" :label="__('docs/textarea.test.notes_label')" :placeholder="__('docs/textarea.test.notes_placeholder')" :autoResize="true" :showCount="true" :maxlength="300" rows="3" />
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

            {{-- 5. Props Reference --}}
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

    <x-slot:overlays>
        {{-- Reusable Modal Pengujian $request->all() --}}
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
