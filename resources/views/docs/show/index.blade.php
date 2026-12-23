<x-docs.ui.page
    :title="__('docs/show.title')"
    :description="__('docs/show.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/show.title'), 'url' => route('docs.show.index')],
    ]"
    currentRoute="docs.show.index"
>
    <x-docs.ui.hero
        :badge="__('docs/show.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:show"
        :group="__('docs/show.group')"
        :title="__('docs/show.title')"
        :description="__('docs/show.description')"
        currentRoute="docs.show.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/show.hero_preview.title')">
        <vibe:preview.code>
<\vibe:button.show url="/docs/button/show-demo" target="user-hero-modal" variant="primary">
    View User Profile
</\vibe:button.show>

<\vibe:modal id="user-hero-modal" maxWidth="2xl">
    <\vibe:modal.content class="space-y-5">
        <div class="flex items-center gap-4">
            <\vibe:avatar vibe:show="avatar" size="xl" />
            <div>
                <div class="flex items-center gap-2">
                    <p class="text-lg font-bold text-foreground" vibe:show="name"></p>
                    <\vibe:badge variant="success" vibe:show="status" />
                </div>
                <p class="text-xs text-muted-foreground" vibe:show="email"></p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <\vibe:input name="name" label="Full Name" />
            <\vibe:input name="email" label="Email" />
            <\vibe:textarea name="bio" label="Bio" class="sm:col-span-2" rows="2" />
            <\vibe:select name="role" label="Role" :options="['admin' => 'Administrator', 'user' => 'Regular User']" />
            <\vibe:input.currency name="min_spent" label="Minimum Spent" prefix="Rp" placeholder="0" />
        </div>

        <div class="space-y-2">
            <p class="text-xs font-semibold text-foreground uppercase tracking-wider">Products</p>
            <\vibe:table dense>
                <\vibe:table.header>
                    <\vibe:table.column class="w-12 text-center">#</\vibe:table.column>
                    <\vibe:table.column>Product</\vibe:table.column>
                    <\vibe:table.column class="text-right">Price</\vibe:table.column>
                </\vibe:table.header>
                <tbody vibe:show:each="products" class="divide-y divide-border/60">
                    <template>
                        <tr>
                            <td class="py-2 px-3 text-center text-xs text-muted-foreground" vibe:show="$iteration"></td>
                            <td class="py-2 px-3 font-medium text-foreground" vibe:show="name"></td>
                            <td class="py-2 px-3 text-right font-semibold text-primary" vibe:show="price"></td>
                        </tr>
                    </template>
                    <tr vibe:show:empty class="show-empty hidden">
                        <td colspan="3" class="py-4 text-center text-xs text-muted-foreground">No products found.</td>
                    </tr>
                </tbody>
            </\vibe:table>
        </div>
    </\vibe:modal.content>
</\vibe:modal>
        </vibe:preview.code>

        <div class="flex justify-center">
            <vibe:button.show
                :url="route('docs.button.show-demo')"
                target="user-hero-modal-live"
                variant="primary"
            >
                {{ __('docs/show.hero_preview.trigger_btn') }}
            </vibe:button.show>

            <vibe:modal id="user-hero-modal-live" maxWidth="2xl">
                <vibe:modal.content class="space-y-5">
                    <div class="flex items-center gap-4">
                        <vibe:avatar vibe:show="avatar" size="xl" />
                        <div>
                            <div class="flex items-center gap-2">
                                <p class="text-lg font-bold text-foreground" vibe:show="name"></p>
                                <vibe:badge variant="success" vibe:show="status" />
                            </div>
                            <p class="text-xs text-muted-foreground" vibe:show="email"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <vibe:input name="name" :label="__('docs/show.hero_preview.modal_name_label')" />
                        <vibe:input name="email" :label="__('docs/show.hero_preview.modal_email_label')" />
                        <vibe:textarea name="bio" :label="__('docs/show.hero_preview.modal_bio_label')" class="sm:col-span-2" rows="2" />
                        <vibe:select name="role" :label="__('docs/show.hero_preview.modal_role_label')" :options="['admin' => 'Administrator', 'user' => 'Regular User']" />
                        <vibe:input.currency name="min_spent" :label="__('docs/show.hero_preview.modal_min_spent_label')" prefix="Rp" placeholder="0" />
                    </div>

                    <div class="space-y-2">
                        <p class="text-xs font-semibold text-foreground uppercase tracking-wider">{{ __('docs/show.hero_preview.products_heading') }}</p>
                        <vibe:table dense>
                            <vibe:table.header>
                                <vibe:table.column class="w-12 text-center">{{ __('docs/show.hero_preview.col_no') }}</vibe:table.column>
                                <vibe:table.column>{{ __('docs/show.hero_preview.col_product') }}</vibe:table.column>
                                <vibe:table.column class="text-right">{{ __('docs/show.hero_preview.col_price') }}</vibe:table.column>
                            </vibe:table.header>
                            <tbody vibe:show:each="products" class="divide-y divide-border/60">
                                <template>
                                    <tr>
                                        <td class="py-2 px-3 text-center text-xs text-muted-foreground" vibe:show="$iteration"></td>
                                        <td class="py-2 px-3 font-medium text-foreground" vibe:show="name"></td>
                                        <td class="py-2 px-3 text-right font-semibold text-primary" vibe:show="price"></td>
                                    </tr>
                                </template>
                                <tr vibe:show:empty class="show-empty hidden">
                                    <td colspan="3" class="py-4 text-center text-xs text-muted-foreground">{{ __('docs/show.hero_preview.empty_products') }}</td>
                                </tr>
                            </tbody>
                        </vibe:table>
                    </div>
                </vibe:modal.content>
            </vibe:modal>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/show.installation.title')"
        :description="__('docs/show.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/show.installation.cli_title')"
            code="php artisan vibe:component show"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/show.usage.title')"
        :description="__('docs/show.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/show.usage.blade_title')">
<\vibe:button.show url="/api/users/1" target="user-card">{{ __('docs/show.usage.trigger_btn') }}</\vibe:button.show>

<\vibe:card id="user-card">
    <p class="font-bold" vibe:show="name"></p>
    <\vibe:show key="user.profile.role" as="p" class="text-xs text-muted-foreground" />
</\vibe:card>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Key & Dot Notation --}}
    <x-docs.ui.section
        id="basic-usage"
        :title="__('docs/show.basic_usage.title')"
        :description="__('docs/show.basic_usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/show.basic_usage.preview_title')">
{{-- Component tag vs direct attribute --}}
<\vibe:show key="user.profile.name" as="h3" class="font-bold" />
<span vibe:show="items[0].title"></span>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 2. Attribute & Safe HTML Binding --}}
    <x-docs.ui.section
        id="advanced-binding"
        :title="__('docs/show.advanced_binding.title')"
        :description="__('docs/show.advanced_binding.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/show.advanced_binding.preview_title')">
{{-- Bind element attributes cleanly via vibe:show:attr --}}
<\vibe:show key="user.avatar" as="img" attr="src" alt="Avatar" class="size-10 rounded-full" />
<a vibe:show="docs_url" vibe:show:attr="href">Documentation</a>

{{-- Inject sanitized HTML via vibe:show:html --}}
<\vibe:show key="changelog_html" as="div" html />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 3. AJAX Triggers --}}
    <x-docs.ui.section
        id="trigger-fetch"
        :title="__('docs/show.button_show.title')"
        :description="__('docs/show.button_show.desc')"
        divider
    >
        <vibe:preview :title="__('docs/show.button_show.preview_title')">
            <vibe:preview.code>
<\vibe:button.show url="/docs/button/show-demo" target="user-sheet" variant="secondary">
    Open Sheet
</\vibe:button.show>

<\vibe:button.show url="/docs/button/show-demo" target="user-inline-card" variant="secondary">
    Populate Inline Card
</\vibe:button.show>

<\vibe:sheet id="user-sheet" position="right" size="md">
    <\vibe:sheet.header>
        <p class="font-bold text-base" vibe:show="name">User</p>
        <p class="text-xs text-muted-foreground" vibe:show="email"></p>
    </\vibe:sheet.header>
    <\vibe:sheet.content class="space-y-4">
        <div class="flex items-center gap-3">
            <\vibe:avatar vibe:show="avatar" size="lg" />
            <div>
                <p class="font-semibold text-sm text-foreground" vibe:show="name"></p>
                <\vibe:badge variant="outline" vibe:show="role"></\vibe:badge>
            </div>
        </div>
        <p class="text-xs text-muted-foreground leading-relaxed" vibe:show="bio"></p>
        <\vibe:show.each key="skills" as="div" class="flex flex-wrap gap-1.5">
            <\vibe:badge variant="surface" vibe:show="."></\vibe:badge>
        </\vibe:show.each>
    </\vibe:sheet.content>
</\vibe:sheet>

<\vibe:card id="user-inline-card" variant="container" class="border-dashed">
    <div class="flex items-center gap-3">
        <\vibe:avatar vibe:show="avatar" size="md" />
        <div>
            <p class="font-semibold text-sm text-foreground" vibe:show="name">Waiting for data</p>
            <p class="text-xs text-muted-foreground" vibe:show="email">Click a button above to fetch JSON.</p>
        </div>
    </div>
</\vibe:card>
            </vibe:preview.code>

            <div class="w-full max-w-xl space-y-5">
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <vibe:button.show :url="route('docs.button.show-demo')" target="user-sheet-live" variant="secondary">
                        {{ __('docs/show.button_show.trigger_sheet_btn') }}
                    </vibe:button.show>

                    <vibe:button.show :url="route('docs.button.show-demo')" target="user-inline-card-live" variant="secondary">
                        {{ __('docs/show.button_show.trigger_inline_btn') }}
                    </vibe:button.show>
                </div>

                <vibe:sheet id="user-sheet-live" position="right" size="md">
                    <vibe:sheet.header>
                        <p class="font-bold text-base" vibe:show="name">User</p>
                        <p class="text-xs text-muted-foreground" vibe:show="email"></p>
                    </vibe:sheet.header>
                    <vibe:sheet.content class="space-y-4">
                        <div class="flex items-center gap-3">
                            <vibe:avatar vibe:show="avatar" size="lg" />
                            <div>
                                <p class="font-semibold text-sm text-foreground" vibe:show="name"></p>
                                <vibe:badge variant="outline" vibe:show="role"></vibe:badge>
                            </div>
                        </div>
                        <p class="text-xs text-muted-foreground leading-relaxed" vibe:show="bio"></p>
                        <vibe:show.each key="skills" as="div" class="flex flex-wrap gap-1.5">
                            <vibe:badge variant="surface" vibe:show="."></vibe:badge>
                        </vibe:show.each>
                    </vibe:sheet.content>
                </vibe:sheet>

                <vibe:card id="user-inline-card-live" variant="container" class="border-dashed">
                    <div class="flex items-center gap-3">
                        <vibe:avatar vibe:show="avatar" size="md" />
                        <div>
                            <p class="font-semibold text-sm text-foreground" vibe:show="name">{{ __('docs/show.button_show.waiting_title') }}</p>
                            <p class="text-xs text-muted-foreground" vibe:show="email">{{ __('docs/show.button_show.waiting_subtitle') }}</p>
                        </div>
                    </div>
                </vibe:card>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Collection Looping --}}
    <x-docs.ui.section
        id="looping"
        :title="__('docs/show.looping.title')"
        :description="__('docs/show.looping.desc')"
        divider
    >
        <div class="space-y-5">
            <vibe:highlight language="blade" :title="__('docs/show.looping.preview_title')">
<\vibe:table>
    <\vibe:table.header>
        <\vibe:table.column>#</\vibe:table.column>
        <\vibe:table.column>Name</\vibe:table.column>
        <\vibe:table.column class="text-right">Price</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:show.each key="user.products" as="tbody" empty="No records" emptyColspan="3">
        <tr>
            <td vibe:show="$iteration"></td>
            <td vibe:show="name"></td>
            <td vibe:show="price"></td>
        </tr>
    </\vibe:show.each>
</\vibe:table>
            </vibe:highlight>

            <vibe:highlight language="blade" :title="__('docs/show.looping.grid_preview_title')">
<\vibe:show.each key="skills" as="div" class="flex flex-wrap gap-1.5">
    <\vibe:badge variant="surface" vibe:show="." />
</\vibe:show.each>
            </vibe:highlight>
        </div>
    </x-docs.ui.section>

    {{-- 5. Form Controls Sync --}}
    <x-docs.ui.section
        id="components-support"
        :title="__('docs/show.components_support.title')"
        :description="__('docs/show.components_support.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/show.components_support.preview_title')">
<\vibe:card id="edit-form-card">
    <\vibe:input name="name" label="Name" />
    <\vibe:input name="email" label="Email" />
    <\vibe:textarea name="bio" label="Bio" />
    <\vibe:select name="role" label="Role" :options="['admin' => 'Admin', 'user' => 'User']" />
    <\vibe:switch name="is_active" label="Active" />
    <\vibe:range name="skill_level" label="Skill Level" :min="0" :max="100" />
</\vibe:card>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 6. Programmatic JS & Livewire --}}
    <x-docs.ui.section
        id="javascript-api"
        :title="__('docs/show.javascript_api.title')"
        :description="__('docs/show.javascript_api.desc')"
        divider
    >
        <vibe:preview :title="__('docs/show.javascript_api.preview_title')">
            <vibe:preview.code>
<div x-data="{ status: '' }" @vibe:show:success="status = new Date().toLocaleTimeString()" class="space-y-4">
    <\vibe:button variant="secondary" @click="VibeShow.populate({
        title: 'Teknovate Design System',
        description: 'Declarative JSON population across cards, badges, inputs, and loops.',
        tags: ['Blade', 'Tailwind v4', 'Alpine.js', 'Pest']
    }, $el.closest('[x-data]'))">
        Populate via JavaScript
    </\vibe:button>

    <\vibe:card variant="container" class="text-left space-y-2">
        <div class="flex items-center justify-between gap-2">
            <p class="font-semibold text-sm text-foreground" vibe:show="title">Default Title</p>
            <\vibe:badge variant="outline" class="font-mono" x-show="status" x-text="status" />
        </div>
        <p class="text-xs text-muted-foreground" vibe:show="description">Click the button above to populate this card.</p>
        <\vibe:show.each key="tags" as="div" class="flex flex-wrap gap-1.5 pt-1">
            <\vibe:badge variant="secondary" vibe:show="."></\vibe:badge>
        </\vibe:show.each>
    </\vibe:card>
</div>
            </vibe:preview.code>

            <div
                id="js-api-demo-container"
                x-data="{
                    status: '',
                    loadData() {
                        VibeShow.populate({
                            title: 'Teknovate Design System',
                            description: 'Declarative JSON population across cards, badges, inputs, and loops.',
                            tags: ['Blade', 'Tailwind v4', 'Alpine.js', 'Pest']
                        }, this.$el);
                    }
                }"
                @vibe:show:success="status = new Date().toLocaleTimeString()"
                class="w-full max-w-lg space-y-4 text-center"
            >
                <vibe:button variant="secondary" @click="loadData()">
                    {{ __('docs/show.javascript_api.demo_btn') }}
                </vibe:button>

                <vibe:card variant="container" class="text-left space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-semibold text-sm text-foreground" vibe:show="title">{{ __('docs/show.javascript_api.default_title') }}</p>
                        <vibe:badge variant="outline" class="font-mono" x-show="status" x-text="status" />
                    </div>
                    <p class="text-xs text-muted-foreground" vibe:show="description">{{ __('docs/show.javascript_api.default_desc') }}</p>
                    <vibe:show.each key="tags" as="div" class="flex flex-wrap gap-1.5 pt-1">
                        <vibe:badge variant="secondary" vibe:show="."></vibe:badge>
                    </vibe:show.each>
                </vibe:card>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    @include('docs.show.partials.api-reference')
</x-docs.ui.page>
