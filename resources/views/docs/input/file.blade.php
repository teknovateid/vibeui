<x-docs.ui.page
    :title="__('docs/input_sub.file.seo_title')"
    :description="__('docs/input_sub.file.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/input_sub.common.input'), 'url' => route('docs.input.index')],
        ['name' => __('docs/input_sub.file.breadcrumb'), 'url' => route('docs.input.file')],
    ]"
    currentRoute="docs.input.file"
>
    <x-docs.ui.hero
        :badge="__('docs/input_sub.common.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:input.file"
        :group="__('docs/input_sub.file.sub_badge')"
        :title="__('docs/input_sub.file.title')"
        :description="__('docs/input_sub.file.description')"
        currentRoute="docs.input.file"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/input_sub.file.hero_preview.title')">
        <vibe:preview.code>
<\vibe:input.file
    label="{{ __('docs/input_sub.file.hero_preview.label') }}"
    name="resume"
    accept=".pdf,.docx"
    max-size="5MB"
    hint="{{ __('docs/input_sub.file.hero_preview.hint') }}"
/>
        </vibe:preview.code>
        <div class="w-full max-w-md">
            <vibe:input.file
                :label="__('docs/input_sub.file.hero_preview.label')"
                name="resume_hero"
                accept=".pdf,.docx"
                max-size="5MB"
                :hint="__('docs/input_sub.file.hero_preview.hint')"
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
        :description="__('docs/input_sub.file.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/input_sub.common.usage.blade_title')"
        >
<\vibe:input.file name="attachment" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- Example 1: Size --}}
    <x-docs.ui.section
        id="size"
        :title="__('docs/input_sub.file.sections.size.title')"
        :description="__('docs/input_sub.file.sections.size.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.file.sections.size.preview_title')">
            <vibe:preview.code>
<\vibe:input.file name="file_xs" size="xs" />
<\vibe:input.file name="file_sm" size="sm" />
<\vibe:input.file name="file_md" size="md" />
<\vibe:input.file name="file_lg" size="lg" />
<\vibe:input.file name="file_xl" size="xl" />
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-3">
                @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $sz)
                    <div class="space-y-1">
                        <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">size="{{ $sz }}"</span>
                        <vibe:input.file :name="'file_size_' . $sz" :size="$sz" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 2: Dropzone Variant --}}
    <x-docs.ui.section
        id="dropzone"
        :title="__('docs/input_sub.file.sections.dropzone.title')"
        :description="__('docs/input_sub.file.sections.dropzone.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.file.sections.dropzone.preview_title')">
            <vibe:preview.code>
<\vibe:input.file
    variant="dropzone"
    label="{{ __('docs/input_sub.file.sections.dropzone.label') }}"
    name="attachment"
    accept="image/*,.pdf"
    max-size="10MB"
    hint="{{ __('docs/input_sub.file.sections.dropzone.hint') }}"
/>
            </vibe:preview.code>
            <div class="w-full max-w-lg">
                <vibe:input.file
                    variant="dropzone"
                    :label="__('docs/input_sub.file.sections.dropzone.label')"
                    name="attachment_dropzone"
                    accept="image/*,.pdf"
                    max-size="10MB"
                    :hint="__('docs/input_sub.file.sections.dropzone.hint')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 3: Logo Variant --}}
    <x-docs.ui.section
        id="logo"
        :title="__('docs/input_sub.file.sections.logo.title')"
        :description="__('docs/input_sub.file.sections.logo.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.file.sections.logo.preview_title')">
            <vibe:preview.code>
<\vibe:input.file
    variant="logo"
    aspect-ratio="horizontal"
    label="{{ __('docs/input_sub.file.sections.logo.logo_label') }}"
    name="app_logo"
    accept="image/png,image/svg+xml,image/webp,image/jpeg"
    hint="{{ __('docs/input_sub.file.sections.logo.logo_hint') }}"
    description="{{ __('docs/input_sub.file.sections.logo.logo_desc') }}"
/>

<\vibe:input.file
    variant="logo"
    aspect-ratio="square"
    label="{{ __('docs/input_sub.file.sections.logo.icon_label') }}"
    name="app_icon"
    accept="image/png,image/svg+xml,image/x-icon"
    hint="{{ __('docs/input_sub.file.sections.logo.icon_hint') }}"
/>
            </vibe:preview.code>
            <div class="w-full max-w-xl space-y-6">
                <vibe:input.file
                    variant="logo"
                    aspect-ratio="horizontal"
                    :label="__('docs/input_sub.file.sections.logo.logo_label')"
                    name="demo_app_logo"
                    accept="image/png,image/svg+xml,image/webp,image/jpeg"
                    :hint="__('docs/input_sub.file.sections.logo.logo_hint')"
                    :description="__('docs/input_sub.file.sections.logo.logo_desc')"
                />

                <vibe:input.file
                    variant="logo"
                    aspect-ratio="square"
                    :label="__('docs/input_sub.file.sections.logo.icon_label')"
                    name="demo_app_icon"
                    accept="image/png,image/svg+xml,image/x-icon"
                    :hint="__('docs/input_sub.file.sections.logo.icon_hint')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 4: Avatar Variant --}}
    <x-docs.ui.section
        id="avatar"
        :title="__('docs/input_sub.file.sections.avatar.title')"
        :description="__('docs/input_sub.file.sections.avatar.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.file.sections.avatar.preview_title')">
            <vibe:preview.code>
<\vibe:input.file
    variant="avatar"
    label="{{ __('docs/input_sub.file.sections.avatar.label') }}"
    name="profile_photo"
    accept="image/*"
    max-size="2MB"
/>
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:input.file
                    variant="avatar"
                    :label="__('docs/input_sub.file.sections.avatar.label')"
                    name="demo_profile_photo"
                    accept="image/*"
                    max-size="2MB"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 5: Multi-File --}}
    <x-docs.ui.section
        id="multiple"
        :title="__('docs/input_sub.file.sections.multiple.title')"
        :description="__('docs/input_sub.file.sections.multiple.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.file.sections.multiple.preview_title')">
            <vibe:preview.code>
<\vibe:input.file
    variant="dropzone"
    label="{{ __('docs/input_sub.file.sections.multiple.label') }}"
    name="gallery[]"
    multiple
    max-files="6"
    accept="image/*"
    hint="{{ __('docs/input_sub.file.sections.multiple.hint') }}"
/>
            </vibe:preview.code>
            <div class="w-full max-w-xl">
                <vibe:input.file
                    variant="dropzone"
                    :label="__('docs/input_sub.file.sections.multiple.label')"
                    name="demo_gallery"
                    multiple
                    max-files="6"
                    accept="image/*"
                    :hint="__('docs/input_sub.file.sections.multiple.hint')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 6: Edit Mode --}}
    <x-docs.ui.section
        id="edit-mode"
        :title="__('docs/input_sub.file.sections.edit.title')"
        :description="__('docs/input_sub.file.sections.edit.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.file.sections.edit.preview_title')">
            <vibe:preview.code>
<\vibe:input.file
    variant="logo"
    label="{{ __('docs/input_sub.file.sections.edit.label') }}"
    name="company_logo"
    existing-url="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=400&auto=format&fit=crop&q=60"
    hint="{{ __('docs/input_sub.file.sections.edit.hint') }}"
/>
            </vibe:preview.code>
            <div class="w-full max-w-xl">
                <vibe:input.file
                    variant="logo"
                    :label="__('docs/input_sub.file.sections.edit.label')"
                    name="demo_existing_logo"
                    existing-url="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=400&auto=format&fit=crop&q=60"
                    :hint="__('docs/input_sub.file.sections.edit.hint')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 7: Disabled & Error States --}}
    <x-docs.ui.section
        id="states"
        :title="__('docs/input_sub.file.sections.states.title')"
        :description="__('docs/input_sub.file.sections.states.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.file.sections.states.preview_title')">
            <vibe:preview.code>
<\vibe:input.file name="locked_file" label="{{ __('docs/input_sub.file.sections.states.disabled_label') }}" disabled />

<\vibe:input.file
    name="invalid_avatar"
    variant="avatar"
    label="{{ __('docs/input_sub.file.sections.states.error_label') }}"
    error="{{ __('docs/input_sub.file.sections.states.error_msg') }}"
/>
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-5">
                <vibe:input.file
                    name="locked_file"
                    :label="__('docs/input_sub.file.sections.states.disabled_label')"
                    disabled
                />
                <vibe:input.file
                    name="invalid_avatar"
                    variant="avatar"
                    :label="__('docs/input_sub.file.sections.states.error_label')"
                    :error="__('docs/input_sub.file.sections.states.error_msg')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 8: Livewire 3 Integration --}}
    <x-docs.ui.section
        id="livewire"
        :title="__('docs/input_sub.file.sections.livewire.title')"
        :description="__('docs/input_sub.file.sections.livewire.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/input_sub.file.sections.livewire.blade_title')">
<\vibe:input.file
    wire:model="avatar"
    variant="avatar"
    label="Profile Photo"
    :existing-url="$user->avatar_url"
/>

<\vibe:input.file
    wire:model="documents"
    variant="dropzone"
    multiple
    label="Claim Documents"
/>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/input_sub.common.api.title')"
        :description="__('docs/input_sub.file.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-input-file" class="text-base font-semibold text-foreground">{{ __('docs/input_sub.file.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/input_sub.file.api.props')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
