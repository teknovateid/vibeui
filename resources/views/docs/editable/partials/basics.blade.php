{{-- 1. Basic Usage --}}
<x-docs.ui.section
    id="basic-usage"
    :title="__('docs/editable.basic.title')"
    :description="__('docs/editable.basic.desc')"
    divider
>
    <vibe:preview :title="__('docs/editable.basic.preview')">
        <vibe:preview.code>
{{-- Default: clean buttonless inline edit (Enter / blur saves, Esc cancels) --}}
<\vibe:editable name="title" value="Vibe UI Design System" saved-toast />

{{-- Optional: explicit Check & X action buttons (stacked below for narrow cells via action-layout="below") --}}
<\vibe:editable name="with_actions" :actions="true" action-layout="inline" value="With Check & X buttons" saved-toast />

{{-- Empty placeholder & custom empty-text --}}
<\vibe:editable name="subtitle" placeholder="Click to add subtitle..." empty-text="No subtitle yet — click to edit" />
        </vibe:preview.code>
        <div class="grid gap-4 sm:grid-cols-2 w-full max-w-2xl">
            <div class="space-y-1.5">
                <span class="block text-xs font-semibold text-muted-foreground">{{ __('docs/editable.basic.without_buttons') }}</span>
                <vibe:editable id="demo-basic-title" name="title" value="Vibe UI Design System" saved-toast block />
            </div>
            <div class="space-y-1.5">
                <span class="block text-xs font-semibold text-muted-foreground">{{ __('docs/editable.basic.with_buttons') }}</span>
                <vibe:editable id="demo-basic-buttons" name="with_actions" :actions="true" value="With Check & X buttons" saved-toast block />
            </div>
            <div class="sm:col-span-2 pt-1">
                <vibe:editable id="demo-basic-empty" name="subtitle" placeholder="Click to add subtitle..." empty-text="No subtitle yet — click to edit" block />
            </div>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- 2. Variants, Sizes & Triggers --}}
<x-docs.ui.section
    id="variants-sizes"
    :title="__('docs/editable.variants.title')"
    :description="__('docs/editable.variants.desc')"
    divider
>
    <vibe:preview :title="__('docs/editable.variants.preview')">
        <vibe:preview.code>
{{-- Variants --}}
<\vibe:editable variant="ghost" value="Ghost (default)" />
<\vibe:editable variant="outline" value="Outline" />
<\vibe:editable variant="underline" value="Underline" />
<\vibe:editable variant="flush" value="Flush compact" />
<\vibe:editable block variant="outline" value="Full-width block editable" />

{{-- Sizes (xs - xl) --}}
<\vibe:editable size="xs" variant="outline" value="Extra Small (xs)" />
<\vibe:editable size="sm" variant="outline" value="Small (sm)" />
<\vibe:editable size="md" variant="outline" value="Medium (md)" />
<\vibe:editable size="lg" variant="outline" value="Large (lg)" />
<\vibe:editable size="xl" variant="outline" value="Extra Large (xl)" />

{{-- Triggers & Optional Custom Icon Slot --}}
<\vibe:editable trigger="dblclick" value="Double-click to edit" />
<\vibe:editable trigger="button" value="Dedicated Edit button" />
<\vibe:editable value="Custom icon slot">
    <\x-slot:icon>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M12 20h9" />
            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />
        </svg>
    </\x-slot:icon>
</\vibe:editable>
<\vibe:editable show-edit-icon="hover" value="Custom icon on hover">
    <\x-slot:icon>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M12 20h9" />
            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />
        </svg>
    </\x-slot:icon>
</\vibe:editable>
        </vibe:preview.code>
        <div class="w-full max-w-2xl space-y-5">
            <div class="space-y-3">
                <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    {{ __('docs/editable.variants.variants_heading') }}
                </p>
                <div class="flex flex-wrap items-center justify-center gap-2.5">
                    <vibe:editable variant="ghost" value="Ghost (default)" />
                    <vibe:editable variant="outline" value="Outline" />
                    <vibe:editable variant="underline" value="Underline" />
                    <vibe:editable variant="flush" value="Flush compact" />
                </div>
                <div class="max-w-md mx-auto">
                    <vibe:editable block variant="outline" value="Full-width block editable" />
                </div>
            </div>

            <div class="border-t border-border/60 pt-4 space-y-2.5">
                <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    {{ __('docs/editable.variants.sizes_heading') }}
                </p>
                <div class="flex flex-wrap items-center justify-center gap-2.5">
                    <vibe:editable size="xs" variant="outline" value="xs" />
                    <vibe:editable size="sm" variant="outline" value="sm" />
                    <vibe:editable size="md" variant="outline" value="md" />
                    <vibe:editable size="lg" variant="outline" value="lg" />
                    <vibe:editable size="xl" variant="outline" value="xl" />
                </div>
            </div>

            <div class="border-t border-border/60 pt-4 space-y-2.5">
                <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    {{ __('docs/editable.variants.triggers_heading') }}
                </p>
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <vibe:editable trigger="dblclick" variant="outline" value="Double-click to edit" />
                    <vibe:editable trigger="button" value="Dedicated Edit button" />
                    <vibe:editable variant="outline" value="Custom icon slot">
                        <x-slot:icon>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                <path d="m15 5 4 4" />
                            </svg>
                        </x-slot:icon>
                    </vibe:editable>
                    <vibe:editable variant="outline" show-edit-icon="hover" value="Custom icon on hover">
                        <x-slot:icon>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                <path d="m15 5 4 4" />
                            </svg>
                        </x-slot:icon>
                    </vibe:editable>
                </div>
            </div>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- 3. Labels, Prefix/Suffix, Custom Display Slot & Locked States --}}
<x-docs.ui.section
    id="labels-slots"
    :title="__('docs/editable.labels_slots.title')"
    :description="__('docs/editable.labels_slots.desc')"
    divider
>
    <vibe:preview :title="__('docs/editable.labels_slots.preview')">
        <vibe:preview.code>
{{-- Label, description, required, prefix & suffix --}}
<\vibe:editable
    label="Workspace Slug"
    description="Used in public project links."
    name="slug"
    value="vibe-design-system"
    variant="outline"
    required
    block
>
    <\x-slot:prefix>
        <span class="text-xs text-muted-foreground">vibeui.id/</span>
    </\x-slot:prefix>
    <\x-slot:suffix>
        <\vibe:badge variant="secondary" size="xs">Live</\vibe:badge>
    </\x-slot:suffix>
</\vibe:editable>

{{-- Custom display badge + lazy select editor --}}
<\vibe:editable
    label="Visibility"
    type="select"
    name="visibility"
    value="public"
    :options="['public' => 'Public', 'team' => 'Team Only', 'private' => 'Private']"
    variant="outline"
    block
>
    <\x-slot:display>
        <\vibe:badge variant="success" dot>Public</\vibe:badge>
    </\x-slot:display>
</\vibe:editable>

{{-- Readonly & Disabled --}}
<\vibe:editable label="Readonly Field" value="Owner (Read-Only)" variant="outline" readonly block />
<\vibe:editable label="Disabled Field" value="vk_live_locked" variant="outline" disabled block />
        </vibe:preview.code>
        <div class="grid gap-4 md:grid-cols-2 w-full max-w-2xl">
            <vibe:editable
                id="demo-label-prefix"
                label="Workspace Slug"
                description="Shown with prefix/suffix and accessible field description."
                name="slug"
                value="vibe-design-system"
                variant="outline"
                required
                block
            >
                <x-slot:prefix>
                    <span class="text-xs text-muted-foreground">vibeui.id/</span>
                </x-slot:prefix>
                <x-slot:suffix>
                    <vibe:badge variant="secondary" size="xs">Live</vibe:badge>
                </x-slot:suffix>
            </vibe:editable>

            <vibe:editable
                id="demo-custom-display"
                label="Custom Display Slot"
                type="select"
                name="visibility"
                value="public"
                :options="['public' => 'Public', 'team' => 'Team Only', 'private' => 'Private']"
                variant="outline"
                block
            >
                <x-slot:display>
                    <vibe:badge variant="success" dot>Public</vibe:badge>
                </x-slot:display>
            </vibe:editable>

            <vibe:editable label="Readonly Field" value="Owner (Read-Only)" variant="outline" readonly block />
            <vibe:editable label="Disabled Field" value="vk_live_locked" variant="outline" disabled block />
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- 4. Built-in Types --}}
<x-docs.ui.section
    id="field-types"
    :title="__('docs/editable.types.title')"
    :description="__('docs/editable.types.desc')"
    divider
>
    <vibe:preview :title="__('docs/editable.types.preview')">
        <vibe:preview.code>
<\vibe:editable
    type="select"
    variant="outline"
    :options="['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']"
    value="draft"
    :searchable="true"
    :clearable="true"
    block
/>

<\vibe:editable type="date" variant="outline" value="2026-12-03" block />

{{-- Force native browser HTML control instead of Vibe widget --}}
<\vibe:editable type="select" variant="outline" :native="true" :options="['id' => 'Indonesia', 'en' => 'English']" value="id" block />

<\vibe:editable
    type="textarea"
    variant="outline"
    :rows="2"
    :auto-resize="true"
    value="Multiline note: Enter submits, Shift+Enter adds a new line, Esc cancels."
    block
/>
        </vibe:preview.code>
        <div class="grid gap-4 md:grid-cols-2 w-full max-w-2xl">
            <vibe:editable
                label="Status (vibe:select)"
                type="select"
                variant="outline"
                :options="['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']"
                value="draft"
                :searchable="true"
                :clearable="true"
                block
            />
            <vibe:editable
                label="Release Date (vibe:date-time)"
                type="date"
                variant="outline"
                value="2026-12-03"
                block
            />
            <vibe:editable
                label="Native Browser Select (:native='true')"
                type="select"
                :native="true"
                variant="outline"
                :options="['id' => 'Indonesia', 'en' => 'English']"
                value="id"
                block
            />
            <vibe:editable
                label="Numeric / Email Input"
                type="email"
                variant="outline"
                value="team@vibeui.id"
                block
            />
            <div class="md:col-span-2">
                <vibe:editable
                    label="Notes (vibe:textarea)"
                    type="textarea"
                    variant="outline"
                    :rows="2"
                    value="Multiline note: Enter submits, Shift+Enter inserts a new line, and Esc exits edit mode."
                    block
                />
            </div>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- 5. Keyboard Shortcuts, Blur Rules & Validation Errors --}}
<x-docs.ui.section
    id="keyboard-errors"
    :title="__('docs/editable.keyboard_errors.title')"
    :description="__('docs/editable.keyboard_errors.desc')"
    divider
>
    <x-docs.ui.props-table
        mode="slots"
        :headers="[__('docs/editable.keyboard_errors.shortcuts_title'), __('docs/common.table.description')]"
        :items="__('docs/editable.keyboard_errors.shortcuts')"
    />
</x-docs.ui.section>
