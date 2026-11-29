<x-docs.ui.page
    :title="__('docs/input_sub.file.seo_title')"
    :description="__('docs/input_sub.file.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/input_sub.common.home'), 'url' => '/'],
        ['name' => __('docs/input_sub.common.docs'), 'url' => route('docs.index')],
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
    />

    {{-- 1. Default Inline Variant --}}
    <x-docs.ui.section
        id="varian-default"
        :title="__('docs/input_sub.file.sections.default.title')"
        :description="__('docs/input_sub.file.sections.default.desc')"
    >
        <vibe:preview :title="__('docs/input_sub.file.sections.default.preview_title')">
            <vibe:preview.code>
<\vibe:input.file
    label="{{ __('docs/input_sub.file.sections.default.label') }}"
    name="resume"
    accept=".pdf,.docx"
    max-size="5MB"
    hint="{{ __('docs/input_sub.file.sections.default.hint') }}"
/>
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-4">
                <vibe:input.file
                    :label="__('docs/input_sub.file.sections.default.label')"
                    name="resume"
                    accept=".pdf,.docx"
                    max-size="5MB"
                    :hint="__('docs/input_sub.file.sections.default.hint')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Dropzone Variant --}}
    <x-docs.ui.section
        id="varian-dropzone"
        :title="__('docs/input_sub.file.sections.dropzone.title')"
        :description="__('docs/input_sub.file.sections.dropzone.desc')"
        :divider="true"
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
            <div class="w-full max-w-lg space-y-4">
                <vibe:input.file
                    variant="dropzone"
                    :label="__('docs/input_sub.file.sections.dropzone.label')"
                    name="attachment"
                    accept="image/*,.pdf"
                    max-size="10MB"
                    :hint="__('docs/input_sub.file.sections.dropzone.hint')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Logo Variant --}}
    <x-docs.ui.section
        id="varian-logo"
        :title="__('docs/input_sub.file.sections.logo.title')"
        :description="__('docs/input_sub.file.sections.logo.desc')"
        :divider="true"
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

    {{-- 4. Avatar Variant --}}
    <x-docs.ui.section
        id="varian-avatar"
        :title="__('docs/input_sub.file.sections.avatar.title')"
        :description="__('docs/input_sub.file.sections.avatar.desc')"
        :divider="true"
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
            <div class="w-full max-w-md space-y-4">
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

    {{-- 5. Multi-File --}}
    <x-docs.ui.section
        id="multi-file"
        :title="__('docs/input_sub.file.sections.multiple.title')"
        :description="__('docs/input_sub.file.sections.multiple.desc')"
        :divider="true"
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
            <div class="w-full max-w-xl space-y-4">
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

    {{-- 6. Edit Mode --}}
    <x-docs.ui.section
        id="mode-edit"
        :title="__('docs/input_sub.file.sections.edit.title')"
        :description="__('docs/input_sub.file.sections.edit.desc')"
        :divider="true"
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
            <div class="w-full max-w-xl space-y-4">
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

    {{-- 7. Livewire 3 --}}
    <x-docs.ui.section
        id="integrasi-livewire"
        :title="__('docs/input_sub.file.sections.livewire.title')"
        :description="__('docs/input_sub.file.sections.livewire.desc')"
        :divider="true"
    >
        <vibe:highlight language="blade">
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

    {{-- 8. Props Specification --}}
    <x-docs.ui.section
        id="spesifikasi-props"
        :title="__('docs/input_sub.file.sections.props.title')"
        :description="__('docs/input_sub.file.sections.props.desc')"
        :divider="true"
    >
        <x-docs.ui.props-table :items="__('docs/input_sub.file.props_items')" />
    </x-docs.ui.section>
</x-docs.ui.page>
