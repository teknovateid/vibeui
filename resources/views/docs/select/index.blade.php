<x-docs.ui.page
    :title="__('docs/select.title')"
    :description="__('docs/select.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/select.title'), 'url' => route('docs.select.index')],
    ]"
    currentRoute="docs.select.index"
>
    <x-docs.ui.hero
        :badge="__('docs/select.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:select"
        :group="__('docs/select.group')"
        :title="__('docs/select.title')"
        :description="__('docs/select.description')"
        currentRoute="docs.select.index"
    />

    @php
        $selectHeroCode = <<<'BLADE'
<vibe:select name="framework" label="Primary Framework" placeholder="Select framework...">
    <vibe:select.option value="laravel">Laravel</vibe:select.option>
    <vibe:select.option value="react">React</vibe:select.option>
    <vibe:select.option value="vue">Vue.js</vibe:select.option>
</vibe:select>
BLADE;

        $selectUsageCode = <<<'BLADE'
<vibe:select name="role" label="Account Role" placeholder="Select account role...">
    <vibe:select.option value="admin">Administrator</vibe:select.option>
    <vibe:select.option value="editor">Editor</vibe:select.option>
</vibe:select>
BLADE;
    @endphp

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/select.hero_preview.title')">
        <vibe:preview.code :code="$selectHeroCode" />
        <div class="w-full max-w-sm">
            <vibe:select name="hero_framework" :label="__('docs/select.hero_preview.label')" :placeholder="__('docs/select.hero_preview.placeholder')" searchable>
                <vibe:select.option value="laravel">Laravel</vibe:select.option>
                <vibe:select.option value="react">React</vibe:select.option>
                <vibe:select.option value="vue">Vue.js</vibe:select.option>
                <vibe:select.option value="svelte">Svelte</vibe:select.option>
            </vibe:select>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/select.installation.title')"
        :description="__('docs/select.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/select.installation.cli_title')"
            code="php artisan vibe:component select"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/select.usage.title')"
        :description="__('docs/select.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/select.usage.blade_title')"
            :code="$selectUsageCode"
        />
    </x-docs.ui.section>

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/select.basic_usage.title')"
        :description="__('docs/select.basic_usage.desc')"
        divider
    >

                <vibe:preview :title="__('docs/select.basic_usage.preview_title')" :center="false" minHeight="340px">
                    <vibe:preview.code>
                        <vibe:select name="role" label="{{ __('docs/select.basic_usage.label') }}" placeholder="{{ __('docs/select.basic_usage.placeholder') }}">
                            <vibe:select.option value="admin">Administrator</vibe:select.option>
                            <vibe:select.option value="editor">Editor</vibe:select.option>
                            <vibe:select.option value="author">Author</vibe:select.option>
                            <vibe:select.option value="subscriber">Subscriber</vibe:select.option>
                        </vibe:select>
                    </vibe:preview.code>
                    <div class="w-full max-w-sm mx-auto">
                        <vibe:select name="role" :label="__('docs/select.basic_usage.label')" :placeholder="__('docs/select.basic_usage.placeholder')">
                            <vibe:select.option value="admin">Administrator</vibe:select.option>
                            <vibe:select.option value="editor">Editor</vibe:select.option>
                            <vibe:select.option value="author">Author</vibe:select.option>
                            <vibe:select.option value="subscriber">Subscriber</vibe:select.option>
                        </vibe:select>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Selected Values (2 Methods: value & selected) --}}
    <x-docs.ui.section
        id="opsi-terpilih"
        :title="__('docs/select.selected_methods.title')"
        :description="__('docs/select.selected_methods.desc')"
        divider
    >

                {{-- A. Single Select --}}
                <div class="space-y-3">
                    <h3 class="text-sm font-semibold text-foreground">{{ __('docs/select.selected_methods.single_tab') }}</h3>
                    <vibe:preview :title="__('docs/select.selected_methods.single_tab')" :center="false" minHeight="360px">
                        <vibe:preview.code>
<\vibe:card class="space-y-2">
    <div class="flex items-center justify-between gap-2">
        <span class="text-xs font-bold text-foreground">Method 1: value prop</span>
        <\vibe:badge variant="primary" class="font-mono text-[10px]">value="active"</\vibe:badge>
    </div>
    <\vibe:select name="status" label="Status" value="active">
        <\vibe:select.option value="draft">Draft</\vibe:select.option>
        <\vibe:select.option value="active">Active</\vibe:select.option>
        <\vibe:select.option value="archived">Archived</\vibe:select.option>
    </\vibe:select>
</\vibe:card>

<\vibe:card class="space-y-2">
    <div class="flex items-center justify-between gap-2">
        <span class="text-xs font-bold text-foreground">Method 2: selected attribute</span>
        <\vibe:badge variant="success" class="font-mono text-[10px]">&lt;option selected&gt;</\vibe:badge>
    </div>
    <\vibe:select name="department" label="Department">
        <\vibe:select.option value="engineering">Engineering</\vibe:select.option>
        <\vibe:select.option value="design" selected>Product Design</\vibe:select.option>
        <\vibe:select.option value="marketing">Marketing</\vibe:select.option>
    </\vibe:select>
</\vibe:card>
                        </vibe:preview.code>

                        <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                            {{-- Card Metode 1 Single --}}
                            <vibe:card class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-foreground">{{ __('docs/select.selected_methods.method1_title') }}</span>
                                    <vibe:badge variant="primary" class="font-mono text-[10px]">value="active"</vibe:badge>
                                </div>
                                <vibe:select name="demo_status" :label="__('docs/select.selected_methods.method1_label')" :placeholder="__('docs/select.selected_methods.method1_placeholder')" value="active">
                                    <vibe:select.option value="draft">Draft (Konsep)</vibe:select.option>
                                    <vibe:select.option value="active">Active (Dipublikasikan)</vibe:select.option>
                                    <vibe:select.option value="archived">Archived (Diarsipkan)</vibe:select.option>
                                </vibe:select>
                            </vibe:card>

                            {{-- Card Metode 2 Single --}}
                            <vibe:card class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-foreground">{{ __('docs/select.selected_methods.method2_title') }}</span>
                                    <vibe:badge variant="success" class="font-mono text-[10px]">&lt;option selected&gt;</vibe:badge>
                                </div>
                                <vibe:select name="demo_department" :label="__('docs/select.selected_methods.method2_label')" :placeholder="__('docs/select.selected_methods.method2_placeholder')">
                                    <vibe:select.option value="engineering">Engineering</vibe:select.option>
                                    <vibe:select.option value="design" selected>Product Design</vibe:select.option>
                                    <vibe:select.option value="marketing">Marketing</vibe:select.option>
                                </vibe:select>
                            </vibe:card>
                        </div>
                    </vibe:preview>
                </div>

                {{-- B. Multiple Select --}}
                <div class="space-y-3 pt-2">
                    <h3 class="text-sm font-semibold text-foreground">{{ __('docs/select.selected_methods.multi_tab') }}</h3>
                    <vibe:preview :title="__('docs/select.selected_methods.multi_tab')" :center="false" minHeight="360px">
                        <vibe:preview.code>
<\vibe:card class="space-y-2">
    <div class="flex items-center justify-between gap-2">
        <span class="text-xs font-bold text-foreground">Method 1: :value array</span>
        <\vibe:badge variant="primary" class="font-mono text-[10px]">:value="['react', 'vue']"</\vibe:badge>
    </div>
    <\vibe:select name="frontend" label="Frontend Stack" multiple :value="['react', 'vue']">
        <\vibe:select.option value="react">React</\vibe:select.option>
        <\vibe:select.option value="vue">Vue.js</\vibe:select.option>
        <\vibe:select.option value="svelte">Svelte</\vibe:select.option>
        <\vibe:select.option value="angular">Angular</\vibe:select.option>
    </\vibe:select>
</\vibe:card>

<\vibe:card class="space-y-2">
    <div class="flex items-center justify-between gap-2">
        <span class="text-xs font-bold text-foreground">Method 2: selected attributes</span>
        <\vibe:badge variant="success" class="font-mono text-[10px]">multiple &lt;option selected&gt;</\vibe:badge>
    </div>
    <\vibe:select name="backend" label="Backend Stack" multiple>
        <\vibe:select.option value="php" selected>PHP</\vibe:select.option>
        <\vibe:select.option value="laravel" selected>Laravel</\vibe:select.option>
        <\vibe:select.option value="nodejs">Node.js</\vibe:select.option>
        <\vibe:select.option value="python">Python</\vibe:select.option>
    </\vibe:select>
</\vibe:card>
                        </vibe:preview.code>

                        <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                            {{-- Card Metode 1 Multiple --}}
                            <vibe:card class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-foreground">{{ __('docs/select.selected_methods.multi_method1_title') }}</span>
                                    <vibe:badge variant="primary" class="font-mono text-[10px]">:value="['react', 'vue']"</vibe:badge>
                                </div>
                                <vibe:select name="demo_frontend" :label="__('docs/select.selected_methods.multi_method1_label')" :placeholder="__('docs/select.selected_methods.multi_method1_placeholder')" multiple :value="['react', 'vue']">
                                    <vibe:select.option value="react">React</vibe:select.option>
                                    <vibe:select.option value="vue">Vue.js</vibe:select.option>
                                    <vibe:select.option value="svelte">Svelte</vibe:select.option>
                                    <vibe:select.option value="angular">Angular</vibe:select.option>
                                </vibe:select>
                            </vibe:card>

                            {{-- Card Metode 2 Multiple --}}
                            <vibe:card class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-foreground">{{ __('docs/select.selected_methods.multi_method2_title') }}</span>
                                    <vibe:badge variant="success" class="font-mono text-[10px]">multiple &lt;option selected&gt;</vibe:badge>
                                </div>
                                <vibe:select name="demo_backend" :label="__('docs/select.selected_methods.multi_method2_label')" :placeholder="__('docs/select.selected_methods.multi_method2_placeholder')" multiple>
                                    <vibe:select.option value="php" selected>PHP</vibe:select.option>
                                    <vibe:select.option value="laravel" selected>Laravel</vibe:select.option>
                                    <vibe:select.option value="nodejs">Node.js</vibe:select.option>
                                    <vibe:select.option value="python">Python</vibe:select.option>
                                </vibe:select>
                            </vibe:card>
                        </div>
                    </vibe:preview>
                </div>
    </x-docs.ui.section>

    {{-- 3. Searchable --}}
    <x-docs.ui.section
        id="pencarian"
        :title="__('docs/select.searchable.title')"
        :description="__('docs/select.searchable.desc')"
        divider
    >

                <vibe:preview :title="__('docs/select.searchable.preview_title')" :center="false" minHeight="380px">
                    <vibe:preview.code>
                        <vibe:select name="country" label="{{ __('docs/select.searchable.label') }}" placeholder="{{ __('docs/select.searchable.placeholder') }}" searchable searchPlaceholder="{{ __('docs/select.searchable.search_placeholder') }}">
                            <vibe:select.option value="id">Indonesia</vibe:select.option>
                            <vibe:select.option value="my">Malaysia</vibe:select.option>
                            <vibe:select.option value="sg">Singapura</vibe:select.option>
                            <vibe:select.option value="th">Thailand</vibe:select.option>
                            <vibe:select.option value="ph">Filipina</vibe:select.option>
                            <vibe:select.option value="vn">Vietnam</vibe:select.option>
                            <vibe:select.option value="jp">Jepang</vibe:select.option>
                        </vibe:select>
                    </vibe:preview.code>
                    <div class="w-full max-w-sm mx-auto">
                        <vibe:select name="country" :label="__('docs/select.searchable.label')" :placeholder="__('docs/select.searchable.placeholder')" searchable :searchPlaceholder="__('docs/select.searchable.search_placeholder')">
                            <vibe:select.option value="id">Indonesia</vibe:select.option>
                            <vibe:select.option value="my">Malaysia</vibe:select.option>
                            <vibe:select.option value="sg">Singapura</vibe:select.option>
                            <vibe:select.option value="th">Thailand</vibe:select.option>
                            <vibe:select.option value="ph">Filipina</vibe:select.option>
                            <vibe:select.option value="vn">Vietnam</vibe:select.option>
                            <vibe:select.option value="jp">Jepang</vibe:select.option>
                        </vibe:select>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Option Groups --}}
    <x-docs.ui.section
        id="pengelompokan-opsi"
        :title="__('docs/select.groups.title')"
        :description="__('docs/select.groups.desc')"
        divider
    >

                <vibe:preview :title="__('docs/select.groups.preview_title')" :center="false" minHeight="400px">
                    <vibe:preview.code>
                        <vibe:select name="skill" label="{{ __('docs/select.groups.label') }}" placeholder="{{ __('docs/select.groups.placeholder') }}" searchable>
                            <vibe:select.group label="Frontend">
                                <vibe:select.option value="vue" description="Progressive Framework">Vue.js</vibe:select.option>
                                <vibe:select.option value="react" description="Declarative UI Library">React</vibe:select.option>
                                <vibe:select.option value="svelte" description="Cybernetically Enhanced Web Apps">Svelte</vibe:select.option>
                            </vibe:select.group>

                            <vibe:select.group label="Backend">
                                <vibe:select.option value="laravel" description="The PHP Framework for Web Artisans">Laravel</vibe:select.option>
                                <vibe:select.option value="django" description="The Python Web Framework">Django</vibe:select.option>
                                <vibe:select.option value="go" description="High Performance Cloud & Systems">Golang</vibe:select.option>
                            </vibe:select.group>
                        </vibe:select>
                    </vibe:preview.code>
                    <div class="w-full max-w-sm mx-auto">
                        <vibe:select name="skill" :label="__('docs/select.groups.label')" :placeholder="__('docs/select.groups.placeholder')" searchable>
                            <vibe:select.group label="Frontend">
                                <vibe:select.option value="vue" description="Progressive Framework">Vue.js</vibe:select.option>
                                <vibe:select.option value="react" description="Declarative UI Library">React</vibe:select.option>
                                <vibe:select.option value="svelte" description="Cybernetically Enhanced Web Apps">Svelte</vibe:select.option>
                            </vibe:select.group>

                            <vibe:select.group label="Backend">
                                <vibe:select.option value="laravel" description="The PHP Framework for Web Artisans">Laravel</vibe:select.option>
                                <vibe:select.option value="django" description="The Python Web Framework">Django</vibe:select.option>
                                <vibe:select.option value="go" description="High Performance Cloud & Systems">Golang</vibe:select.option>
                            </vibe:select.group>
                        </vibe:select>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Avatars & Icons --}}
    <x-docs.ui.section
        id="avatar-dan-ikon"
        :title="__('docs/select.avatars_icons.title')"
        :description="__('docs/select.avatars_icons.desc')"
        divider
    >

                <vibe:preview :title="__('docs/select.avatars_icons.preview_title')" :center="false" minHeight="400px">
                    <vibe:preview.code>
                        <vibe:select name="assignee" label="{{ __('docs/select.avatars_icons.label') }}" placeholder="{{ __('docs/select.avatars_icons.placeholder') }}" searchable>
                            <vibe:select.option value="sarah" avatar="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=64&h=64&fit=crop&crop=face" description="Lead Product Designer">
                                Sarah Jenkins
                            </vibe:select.option>

                            <vibe:select.option value="michael" avatar="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=64&h=64&fit=crop&crop=face" description="Senior Backend Engineer">
                                Michael Chen
                            </vibe:select.option>

                            <vibe:select.option value="alex" avatar="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=64&h=64&fit=crop&crop=face" description="Full Stack Developer">
                                Alex Johnson
                            </vibe:select.option>
                        </vibe:select>
                    </vibe:preview.code>
                    <div class="w-full max-w-sm mx-auto">
                        <vibe:select name="assignee" :label="__('docs/select.avatars_icons.label')" :placeholder="__('docs/select.avatars_icons.placeholder')" searchable>
                            <vibe:select.option value="sarah" avatar="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=64&h=64&fit=crop&crop=face" description="Lead Product Designer">
                                Sarah Jenkins
                            </vibe:select.option>

                            <vibe:select.option value="michael" avatar="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=64&h=64&fit=crop&crop=face" description="Senior Backend Engineer">
                                Michael Chen
                            </vibe:select.option>

                            <vibe:select.option value="alex" avatar="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=64&h=64&fit=crop&crop=face" description="Full Stack Developer">
                                Alex Johnson
                            </vibe:select.option>
                        </vibe:select>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Variants --}}
    <x-docs.ui.section
        id="varian-tampilan"
        :title="__('docs/select.variants.title')"
        :description="__('docs/select.variants.desc')"
        divider
    >

                <vibe:preview :title="__('docs/select.variants.preview_title')" :center="false" minHeight="420px">
                    <vibe:preview.code>
                        {{-- primary (default) --}}
                        <vibe:select label="Primary" placeholder="Varian primary (default)...">
                            <vibe:select.option value="1">Opsi Satu</vibe:select.option>
                            <vibe:select.option value="2">Opsi Dua</vibe:select.option>
                        </vibe:select>

                        {{-- outline --}}
                        <vibe:select variant="outline" label="Outline" placeholder="Varian outline...">
                            <vibe:select.option value="1">Opsi Satu</vibe:select.option>
                            <vibe:select.option value="2">Opsi Dua</vibe:select.option>
                        </vibe:select>

                        {{-- filled --}}
                        <vibe:select variant="filled" label="Filled" placeholder="Varian filled...">
                            <vibe:select.option value="1">Opsi Satu</vibe:select.option>
                            <vibe:select.option value="2">Opsi Dua</vibe:select.option>
                        </vibe:select>

                        {{-- flush --}}
                        <vibe:select variant="flush" label="Flush" placeholder="Varian flush (underline)...">
                            <vibe:select.option value="1">Opsi Satu</vibe:select.option>
                            <vibe:select.option value="2">Opsi Dua</vibe:select.option>
                        </vibe:select>

                        {{-- ghost --}}
                        <vibe:select variant="ghost" label="Ghost" placeholder="Varian ghost...">
                            <vibe:select.option value="1">Opsi Satu</vibe:select.option>
                            <vibe:select.option value="2">Opsi Dua</vibe:select.option>
                        </vibe:select>
                    </vibe:preview.code>
                    <div class="w-full max-w-sm mx-auto space-y-4">
                        <vibe:select label="Primary" placeholder="Varian primary (default)...">
                            <vibe:select.option value="1">Opsi Satu</vibe:select.option>
                            <vibe:select.option value="2">Opsi Dua</vibe:select.option>
                        </vibe:select>

                        <vibe:select variant="outline" label="Outline" placeholder="Varian outline...">
                            <vibe:select.option value="1">Opsi Satu</vibe:select.option>
                            <vibe:select.option value="2">Opsi Dua</vibe:select.option>
                        </vibe:select>

                        <vibe:select variant="filled" label="Filled" placeholder="Varian filled...">
                            <vibe:select.option value="1">Opsi Satu</vibe:select.option>
                            <vibe:select.option value="2">Opsi Dua</vibe:select.option>
                        </vibe:select>

                        <vibe:select variant="flush" label="Flush" placeholder="Varian flush (underline)...">
                            <vibe:select.option value="1">Opsi Satu</vibe:select.option>
                            <vibe:select.option value="2">Opsi Dua</vibe:select.option>
                        </vibe:select>

                        <vibe:select variant="ghost" label="Ghost" placeholder="Varian ghost...">
                            <vibe:select.option value="1">Opsi Satu</vibe:select.option>
                            <vibe:select.option value="2">Opsi Dua</vibe:select.option>
                        </vibe:select>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Sizes --}}
    <x-docs.ui.section
        id="skala-ukuran"
        :title="__('docs/select.sizes.title')"
        :description="__('docs/select.sizes.desc')"
        divider
    >

                <vibe:preview :title="__('docs/select.sizes.preview_title')" :center="false" minHeight="440px">
                    <vibe:preview.code>
                        <vibe:select size="xs" label="Ekstra Kecil (xs - h-7)" placeholder="Ukuran xs...">
                            <vibe:select.option value="xs1">Ekstra Kecil (XS)</vibe:select.option>
                        </vibe:select>

                        <vibe:select size="sm" label="Kecil (sm - h-8)" placeholder="Ukuran sm...">
                            <vibe:select.option value="sm1">{{ __('docs/select.demo_options.sm') }}</vibe:select.option>
                        </vibe:select>

                        <vibe:select size="md" label="Sedang (md - h-9)" placeholder="Ukuran md (default)...">
                            <vibe:select.option value="md1">{{ __('docs/select.demo_options.md') }}</vibe:select.option>
                        </vibe:select>

                        <vibe:select size="lg" label="Besar (lg - h-10)" placeholder="Ukuran lg...">
                            <vibe:select.option value="lg1">{{ __('docs/select.demo_options.lg') }}</vibe:select.option>
                        </vibe:select>

                        <vibe:select size="xl" label="Ekstra (xl - h-11)" placeholder="Ukuran xl...">
                            <vibe:select.option value="xl1">{{ __('docs/select.demo_options.xl') }}</vibe:select.option>
                        </vibe:select>
                    </vibe:preview.code>
                    <div class="w-full max-w-sm mx-auto space-y-4">
                        <vibe:select size="xs" label="Ekstra Kecil (xs - h-7)" placeholder="Ukuran xs...">
                            <vibe:select.option value="xs1">Ekstra Kecil (XS)</vibe:select.option>
                        </vibe:select>

                        <vibe:select size="sm" label="Kecil (sm - h-8)" placeholder="Ukuran sm...">
                            <vibe:select.option value="sm1">{{ __('docs/select.demo_options.sm') }}</vibe:select.option>
                        </vibe:select>

                        <vibe:select size="md" label="Sedang (md - h-9)" placeholder="Ukuran md (default)...">
                            <vibe:select.option value="md1">{{ __('docs/select.demo_options.md') }}</vibe:select.option>
                        </vibe:select>

                        <vibe:select size="lg" label="Besar (lg - h-10)" placeholder="Ukuran lg...">
                            <vibe:select.option value="lg1">{{ __('docs/select.demo_options.lg') }}</vibe:select.option>
                        </vibe:select>

                        <vibe:select size="xl" label="Ekstra (xl - h-11)" placeholder="Ukuran xl...">
                            <vibe:select.option value="xl1">{{ __('docs/select.demo_options.xl') }}</vibe:select.option>
                        </vibe:select>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. States --}}
    <x-docs.ui.section
        id="status-dan-validasi"
        :title="__('docs/select.states.title')"
        :description="__('docs/select.states.desc')"
        divider
    >

                <vibe:preview :title="__('docs/select.states.preview_title')" :center="false" minHeight="380px">
                    <vibe:preview.code>
                        {{-- Disabled select --}}
                        <vibe:select name="locked_region" label="{{ __('docs/select.states.disabled_label') }}" placeholder="{{ __('docs/select.states.disabled_placeholder') }}" disabled />

                        {{-- Error & Required --}}
                        <vibe:select name="service_category" label="{{ __('docs/select.states.error_label') }}" required error="{{ __('docs/select.states.error_msg') }}" placeholder="Pilih kategori...">
                            <vibe:select.option value="1">Konsultasi Bisnis</vibe:select.option>
                            <vibe:select.option value="2">Pengembangan Perangkat Lunak</vibe:select.option>
                        </vibe:select>

                        {{-- Individual Disabled Option --}}
                        <vibe:select name="server_slot" label="{{ __('docs/select.demo_options.server_label') }}" placeholder="{{ __('docs/select.demo_options.server_placeholder') }}">
                            <vibe:select.option value="sg1" description="Latensi rendah, siap pakai">Singapore Node 1</vibe:select.option>
                            <vibe:select.option value="us1" description="Kapasitas penuh (Maintenance)" disabled>US East Node 1 (Disabled)</vibe:select.option>
                        </vibe:select>
                    </vibe:preview.code>
                    <div class="w-full max-w-sm mx-auto space-y-4">
                        <vibe:select name="locked_region" :label="__('docs/select.states.disabled_label')" :placeholder="__('docs/select.states.disabled_placeholder')" disabled />

                        <vibe:select name="service_category" :label="__('docs/select.states.error_label')" required :error="__('docs/select.states.error_msg')" placeholder="Pilih kategori...">
                            <vibe:select.option value="1">Konsultasi Bisnis</vibe:select.option>
                            <vibe:select.option value="2">Pengembangan Perangkat Lunak</vibe:select.option>
                        </vibe:select>

                        <vibe:select name="server_slot" :label="__('docs/select.demo_options.server_label')" :placeholder="__('docs/select.demo_options.server_placeholder')">
                            <vibe:select.option value="sg1" description="Latensi rendah, siap pakai">Singapore Node 1</vibe:select.option>
                            <vibe:select.option value="us1" description="Kapasitas penuh (Maintenance)" disabled>US East Node 1 (Disabled)</vibe:select.option>
                        </vibe:select>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 9. Keyboard Navigation --}}
    <x-docs.ui.section
        id="navigasi-keyboard"
        :title="__('docs/select.keyboard.title')"
        :description="__('docs/select.keyboard.desc')"
        divider
    >

                <vibe:preview :title="__('docs/select.keyboard.preview_title')" :center="false" minHeight="380px">
                    <vibe:preview.code>
                        <vibe:select name="os" label="{{ __('docs/select.keyboard.label') }}" placeholder="{{ __('docs/select.keyboard.placeholder') }}" keyboard searchable>
                            <vibe:select.option value="mac">macOS Sonoma</vibe:select.option>
                            <vibe:select.option value="linux">Ubuntu Linux</vibe:select.option>
                            <vibe:select.option value="windows">Windows 11 Pro</vibe:select.option>
                            <vibe:select.option value="fedora">Fedora Workstation</vibe:select.option>
                            <vibe:select.option value="arch">Arch Linux</vibe:select.option>
                        </vibe:select>
                    </vibe:preview.code>
                    <div class="w-full max-w-sm mx-auto">
                        <vibe:select name="os" :label="__('docs/select.keyboard.label')" :placeholder="__('docs/select.keyboard.placeholder')" keyboard searchable>
                            <vibe:select.option value="mac">macOS Sonoma</vibe:select.option>
                            <vibe:select.option value="linux">Ubuntu Linux</vibe:select.option>
                            <vibe:select.option value="windows">Windows 11 Pro</vibe:select.option>
                            <vibe:select.option value="fedora">Fedora Workstation</vibe:select.option>
                            <vibe:select.option value="arch">Arch Linux</vibe:select.option>
                        </vibe:select>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 10. Multiple Selection & Limits --}}
    <x-docs.ui.section
        id="pilihan-ganda"
        :title="__('docs/select.multiple.title')"
        :description="__('docs/select.multiple.desc')"
        divider
    >

                {{-- Demo 1: Basic Multiple Select --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-foreground">{{ __('docs/select.multiple.basic_title') }}</h3>
                        <vibe:badge variant="outline" class="font-mono text-[10px]">{{ __('docs/select.demo_options.no_limits_badge') }}</vibe:badge>
                    </div>
                    <vibe:preview :title="__('docs/select.multiple.basic_title')" :center="false" minHeight="460px">
                        <vibe:preview.code>
                            <vibe:select name="skills" label="{{ __('docs/select.multiple.basic_label') }}" placeholder="{{ __('docs/select.multiple.basic_placeholder') }}" multiple keyboard :value="['php', 'laravel']">
                                <vibe:select.option value="php">PHP</vibe:select.option>
                                <vibe:select.option value="laravel">Laravel</vibe:select.option>
                                <vibe:select.option value="livewire">Livewire</vibe:select.option>
                                <vibe:select.option value="tailwind">Tailwind CSS</vibe:select.option>
                                <vibe:select.option value="alpine">Alpine.js</vibe:select.option>
                                <vibe:select.option value="vue">Vue.js</vibe:select.option>
                                <vibe:select.option value="react">React</vibe:select.option>
                            </vibe:select>
                        </vibe:preview.code>
                        <div class="w-full max-w-md mx-auto">
                            <vibe:select name="skills" :label="__('docs/select.multiple.basic_label')" :placeholder="__('docs/select.multiple.basic_placeholder')" multiple keyboard :value="['php', 'laravel']">
                                <vibe:select.option value="php">PHP</vibe:select.option>
                                <vibe:select.option value="laravel">Laravel</vibe:select.option>
                                <vibe:select.option value="livewire">Livewire</vibe:select.option>
                                <vibe:select.option value="tailwind">Tailwind CSS</vibe:select.option>
                                <vibe:select.option value="alpine">Alpine.js</vibe:select.option>
                                <vibe:select.option value="vue">Vue.js</vibe:select.option>
                                <vibe:select.option value="react">React</vibe:select.option>
                            </vibe:select>
                        </div>
                    </vibe:preview>
                </div>

                {{-- Demo 2: Multiple with Searchable --}}
                <div class="space-y-2 pt-2">
                    <h3 class="text-sm font-semibold text-foreground">{{ __('docs/select.multiple.searchable_title') }}</h3>
                    <vibe:preview :title="__('docs/select.multiple.searchable_title')" :center="false" minHeight="460px">
                        <vibe:preview.code>
                            <vibe:select name="tech_stack" label="{{ __('docs/select.multiple.searchable_label') }}" placeholder="{{ __('docs/select.multiple.searchable_placeholder') }}" multiple keyboard searchable searchPlaceholder="Ketik untuk mencari teknologi...">
                                <vibe:select.option value="docker">Docker</vibe:select.option>
                                <vibe:select.option value="k8s">Kubernetes</vibe:select.option>
                                <vibe:select.option value="redis">Redis Cache</vibe:select.option>
                                <vibe:select.option value="postgres">PostgreSQL</vibe:select.option>
                                <vibe:select.option value="mysql">MySQL Server</vibe:select.option>
                                <vibe:select.option value="aws">Amazon Web Services</vibe:select.option>
                                <vibe:select.option value="gcp">Google Cloud Platform</vibe:select.option>
                            </vibe:select>
                        </vibe:preview.code>
                        <div class="w-full max-w-md mx-auto">
                            <vibe:select name="tech_stack" :label="__('docs/select.multiple.searchable_label')" :placeholder="__('docs/select.multiple.searchable_placeholder')" multiple keyboard searchable searchPlaceholder="Ketik untuk mencari teknologi...">
                                <vibe:select.option value="docker">Docker</vibe:select.option>
                                <vibe:select.option value="k8s">Kubernetes</vibe:select.option>
                                <vibe:select.option value="redis">Redis Cache</vibe:select.option>
                                <vibe:select.option value="postgres">PostgreSQL</vibe:select.option>
                                <vibe:select.option value="mysql">MySQL Server</vibe:select.option>
                                <vibe:select.option value="aws">Amazon Web Services</vibe:select.option>
                                <vibe:select.option value="gcp">Google Cloud Platform</vibe:select.option>
                            </vibe:select>
                        </div>
                    </vibe:preview>
                </div>

                {{-- Demo 3: Min and Max Constraints --}}
                <div class="space-y-2 pt-2">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-foreground">{{ __('docs/select.multiple.limits_title') }}</h3>
                        <vibe:badge variant="warning" class="font-mono text-[10px]">:min="2" / :max="4"</vibe:badge>
                    </div>
                    <vibe:preview :title="__('docs/select.multiple.limits_title')" :center="false" minHeight="460px">
                        <vibe:preview.code>
                            <vibe:select name="interests" label="{{ __('docs/select.multiple.limits_label') }}" placeholder="{{ __('docs/select.multiple.limits_placeholder') }}" info="{{ __('docs/select.multiple.limits_info') }}" multiple keyboard :min="2" :max="4" :value="['ai', 'cloud']">
                                <vibe:select.option value="ai">Artificial Intelligence</vibe:select.option>
                                <vibe:select.option value="cloud">Cloud Computing</vibe:select.option>
                                <vibe:select.option value="cyber">Cyber Security</vibe:select.option>
                                <vibe:select.option value="data">Data Science</vibe:select.option>
                                <vibe:select.option value="mobile">Mobile Development</vibe:select.option>
                                <vibe:select.option value="devops">DevOps & CI/CD</vibe:select.option>
                                <vibe:select.option value="blockchain">Blockchain</vibe:select.option>
                            </vibe:select>
                        </vibe:preview.code>
                        <div class="w-full max-w-md mx-auto">
                            <vibe:select name="interests" :label="__('docs/select.multiple.limits_label')" :placeholder="__('docs/select.multiple.limits_placeholder')" :info="__('docs/select.multiple.limits_info')" multiple keyboard :min="2" :max="4" :value="['ai', 'cloud']">
                                <vibe:select.option value="ai">Artificial Intelligence</vibe:select.option>
                                <vibe:select.option value="cloud">Cloud Computing</vibe:select.option>
                                <vibe:select.option value="cyber">Cyber Security</vibe:select.option>
                                <vibe:select.option value="data">Data Science</vibe:select.option>
                                <vibe:select.option value="mobile">Mobile Development</vibe:select.option>
                                <vibe:select.option value="devops">DevOps & CI/CD</vibe:select.option>
                                <vibe:select.option value="blockchain">Blockchain</vibe:select.option>
                            </vibe:select>
                        </div>
                    </vibe:preview>
                </div>

                {{-- Demo 4: Multiple Select dengan Separator POST --}}
                <div class="space-y-2">
                    <h3 class="text-sm font-semibold text-foreground">{{ __('docs/select.multiple.separator_title') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! \App\Support\DocsText::inline(__('docs/select.multiple.separator_desc')) !!}
                    </p>
                    <vibe:preview :title="__('docs/select.multiple.separator_preview')" :center="false" minHeight="460px">
                        <vibe:preview.code>
<vibe:select 
    name="tech_tags" 
    label="Pilihan Teknologi (Dipost: 'laravel,vue')" 
    placeholder="Pilih teknologi..." 
    multiple 
    separator="," 
    value="laravel,vue"
>
    <vibe:select.option value="laravel" label="Laravel" />
    <vibe:select.option value="vue" label="Vue.js" />
    <vibe:select.option value="react" label="React" />
    <vibe:select.option value="tailwind" label="Tailwind CSS" />
</vibe:select>
                        </vibe:preview.code>
                        <div class="w-full max-w-sm mx-auto">
                            <vibe:select 
                                name="tech_tags" 
                                label="Pilihan Teknologi (Dipost: 'laravel,vue')" 
                                placeholder="Pilih teknologi..." 
                                multiple 
                                separator="," 
                                value="laravel,vue"
                            >
                                <vibe:select.option value="laravel" label="Laravel" />
                                <vibe:select.option value="vue" label="Vue.js" />
                                <vibe:select.option value="react" label="React" />
                                <vibe:select.option value="tailwind" label="Tailwind CSS" />
                            </vibe:select>
                        </div>
                    </vibe:preview>
                </div>

                {{-- Demo 5: Kustomisasi Tampilan Badge & Color Cycle --}}
                <div class="space-y-2 pt-2">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-foreground">{{ __('docs/select.multiple.badge_variant_title') }}</h3>
                        <vibe:badge variant="primary" class="font-mono text-[10px]">badge-variant="cycle"</vibe:badge>
                    </div>
                    <p class="text-xs text-muted-foreground">
                        {!! \App\Support\DocsText::inline(__('docs/select.multiple.badge_variant_desc')) !!}
                    </p>
                    <vibe:preview :title="__('docs/select.multiple.badge_variant_preview')" :center="false" minHeight="520px">
                        <vibe:preview.code>
<div class="space-y-4">
    {{-- Color Cycle --}}
    <vibe:select 
        name="topics_cycle" 
        label="Topik Minat (Color Cycle)" 
        multiple 
        badge-variant="cycle"
        :value="['ai', 'cloud', 'devops', 'security']"
    >
        <vibe:select.option value="ai" label="Artificial Intelligence" />
        <vibe:select.option value="cloud" label="Cloud Computing" />
        <vibe:select.option value="devops" label="DevOps & CI/CD" />
        <vibe:select.option value="security" label="Cyber Security" />
        <vibe:select.option value="blockchain" label="Blockchain Technology" />
    </vibe:select>

    {{-- Varian Primary & Outline --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <vibe:select 
            name="tags_primary" 
            label="Badge Primary" 
            multiple 
            badge-variant="primary"
            :value="['laravel', 'tailwind']"
        >
            <vibe:select.option value="laravel" label="Laravel" />
            <vibe:select.option value="tailwind" label="Tailwind CSS" />
            <vibe:select.option value="vue" label="Vue.js" />
        </vibe:select>

        <vibe:select 
            name="tags_outline" 
            label="Badge Outline" 
            multiple 
            badge-variant="outline"
            :value="['api', 'graphql']"
        >
            <vibe:select.option value="api" label="REST API" />
            <vibe:select.option value="graphql" label="GraphQL" />
            <vibe:select.option value="grpc" label="gRPC" />
        </vibe:select>
    </div>
</div>
                        </vibe:preview.code>
                        <div class="w-full max-w-lg mx-auto space-y-4">
                            <vibe:select 
                                name="demo_topics_cycle" 
                                label="Topik Minat (Color Cycle)" 
                                multiple 
                                badge-variant="cycle"
                                :value="['ai', 'cloud', 'devops', 'security']"
                            >
                                <vibe:select.option value="ai" label="Artificial Intelligence" />
                                <vibe:select.option value="cloud" label="Cloud Computing" />
                                <vibe:select.option value="devops" label="DevOps & CI/CD" />
                                <vibe:select.option value="security" label="Cyber Security" />
                                <vibe:select.option value="blockchain" label="Blockchain Technology" />
                            </vibe:select>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <vibe:select 
                                    name="demo_tags_primary" 
                                    label="Badge Primary" 
                                    multiple 
                                    badge-variant="primary"
                                    :value="['laravel', 'tailwind']"
                                >
                                    <vibe:select.option value="laravel" label="Laravel" />
                                    <vibe:select.option value="tailwind" label="Tailwind CSS" />
                                    <vibe:select.option value="vue" label="Vue.js" />
                                </vibe:select>

                                <vibe:select 
                                    name="demo_tags_outline" 
                                    label="Badge Outline" 
                                    multiple 
                                    badge-variant="outline"
                                    :value="['api', 'graphql']"
                                >
                                    <vibe:select.option value="api" label="REST API" />
                                    <vibe:select.option value="graphql" label="GraphQL" />
                                    <vibe:select.option value="grpc" label="gRPC" />
                                </vibe:select>
                            </div>
                        </div>
                    </vibe:preview>
                </div>
    </x-docs.ui.section>

    {{-- 11. Select Berbasis API (vibe:select.remote) --}}
    <x-docs.ui.section
        id="select-remote"
        :title="__('docs/select.remote.title')"
        :description="__('docs/select.remote.desc')"
        divider
    >

                {{-- Demo 1: Basic Remote API Search --}}
                <div class="space-y-2">
                    <h3 class="text-sm font-semibold text-foreground">{{ __('docs/select.remote.basic_title') }}</h3>
                    <vibe:preview :title="__('docs/select.remote.basic_title')" :center="false" minHeight="460px">
                        <vibe:preview.code>
                            <vibe:select.remote
                                name="user_id"
                                label="{{ __('docs/select.remote.basic_label') }}"
                                placeholder="{{ __('docs/select.remote.basic_placeholder') }}"
                                :api="route('docs.select.api')"
                                keyboard
                                clearable
                            />
                        </vibe:preview.code>
                        <div class="w-full max-w-sm mx-auto">
                            <vibe:select.remote
                                name="demo_user_id"
                                :label="__('docs/select.remote.basic_label')"
                                :placeholder="__('docs/select.remote.basic_placeholder')"
                                :api="route('docs.select.api')"
                                keyboard
                                clearable
                            />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Demo 2: Edit Mode with Pre-filled Value & Initial Label --}}
                <div class="space-y-2">
                    <h3 class="text-sm font-semibold text-foreground">{{ __('docs/select.remote.edit_title') }}</h3>
                    <vibe:preview :title="__('docs/select.remote.edit_title')" :center="false" minHeight="460px">
                        <vibe:preview.code>
                            <vibe:select.remote
                                name="lead_id"
                                label="{{ __('docs/select.remote.edit_label') }}"
                                :api="route('docs.select.api')"
                                value="13"
                                initial-label="Alanna Schimmel"
                                keyboard
                                clearable
                            />
                        </vibe:preview.code>
                        <div class="w-full max-w-sm mx-auto">
                            <vibe:select.remote
                                name="demo_lead_id"
                                :label="__('docs/select.remote.edit_label')"
                                :placeholder="__('docs/select.remote.edit_placeholder')"
                                :api="route('docs.select.api')"
                                value="13"
                                initial-label="Alanna Schimmel"
                                keyboard
                                clearable
                            />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Demo 3: Multi-Select API --}}
                <div class="space-y-2">
                    <h3 class="text-sm font-semibold text-foreground">{{ __('docs/select.remote.multiple_title') }}</h3>
                    <vibe:preview :title="__('docs/select.remote.multiple_title')" :center="false" minHeight="500px">
                        <vibe:preview.code>
                            <vibe:select.remote
                                name="assigned_members[]"
                                label="{{ __('docs/select.remote.multiple_label') }}"
                                placeholder="{{ __('docs/select.remote.multiple_placeholder') }}"
                                :api="route('docs.select.api')"
                                multiple
                                :max="4"
                                keyboard
                                clearable
                            />
                        </vibe:preview.code>
                        <div class="w-full max-w-md mx-auto">
                            <vibe:select.remote
                                name="demo_assigned_members[]"
                                :label="__('docs/select.remote.multiple_label')"
                                :placeholder="__('docs/select.remote.multiple_placeholder')"
                                :api="route('docs.select.api')"
                                multiple
                                :max="4"
                                keyboard
                                clearable
                            />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Demo 4: Multi-Select Remote Edit Mode (Pre-filled Values & Options) --}}
                <div class="space-y-2">
                    <h3 class="text-sm font-semibold text-foreground">{{ __('docs/select.remote.edit_multiple_title') }}</h3>
                    <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/select.remote.edit_multiple_desc')) !!}</p>
                    <vibe:preview :title="__('docs/select.remote.edit_multiple_title')" :center="false" minHeight="520px">
                        <vibe:preview.code>
                            @@php
                                $collaborators = [
                                    [
                                        'value' => '13',
                                        'label' => 'Alanna Schimmel',
                                        'description' => 'patsy07@example.org • @qmaggio',
                                        'icon' => 'https://ui-avatars.com/api/?name=Alanna+Schimmel&background=random&color=fff&size=64',
                                    ],
                                    [
                                        'value' => '24',
                                        'label' => 'Corene Smith',
                                        'description' => 'lind.misael@example.com • @amelia01',
                                        'icon' => 'https://ui-avatars.com/api/?name=Corene+Smith&background=random&color=fff&size=64',
                                    ],
                                ];
                            @@endphp

                            <vibe:select.remote
                                name="project_collaborators[]"
                                label="{{ __('docs/select.remote.edit_multiple_label') }}"
                                placeholder="{{ __('docs/select.remote.multiple_placeholder') }}"
                                :api="route('docs.select.api')"
                                multiple
                                :value="$collaborators"
                                keyboard
                                clearable
                            />
                        </vibe:preview.code>
                        <div class="w-full max-w-md mx-auto">
                            @php
                                $demoCollaborators = [
                                    [
                                        'value' => '13',
                                        'label' => 'Alanna Schimmel',
                                        'description' => 'patsy07@example.org • @qmaggio',
                                        'icon' => 'https://ui-avatars.com/api/?name=Alanna+Schimmel&background=random&color=fff&size=64'
                                    ],
                                    [
                                        'value' => '24',
                                        'label' => 'Corene Smith',
                                        'description' => 'lind.misael@example.com • @amelia01',
                                        'icon' => 'https://ui-avatars.com/api/?name=Corene+Smith&background=random&color=fff&size=64'
                                    ]
                                ];
                            @endphp
                            <vibe:select.remote
                                name="demo_project_collaborators[]"
                                :label="__('docs/select.remote.edit_multiple_label')"
                                :placeholder="__('docs/select.remote.multiple_placeholder')"
                                :api="route('docs.select.api')"
                                multiple
                                :value="$demoCollaborators"
                                keyboard
                                clearable
                            />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Panduan Backend Controller & Skema JSON --}}
                <div class="space-y-4 pt-4 border-t border-border/60">
                    <div class="space-y-1">
                        <h3 class="text-base font-semibold text-foreground">{{ __('docs/select.remote.backend_title') }}</h3>
                        <p class="text-sm text-muted-foreground">
                            {!! \App\Support\DocsText::inline(__('docs/select.remote.backend_desc')) !!}
                        </p>
                    </div>

                    @php
                        $routeCode = <<<'PHP'
use App\Http\Controllers\SelectController;

// routes/web.php atau routes/api.php
Route::get('/docs/blade/select/api', [SelectController::class, 'api'])->name('docs.select.api');
PHP;

                        $controllerCode = <<<'PHP'
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SelectController extends Controller
{
    public function api(Request $request): JsonResponse
    {
        // 1. Ambil keyword pencarian dari query string (default param: 'q')
        $query = trim((string) $request->input('q', ''));
        $like = config('database.default') === 'pgsql' ? 'ilike' : 'like';

        // 2. Query data model dari database (contoh tabel users)
        $users = User::query()
            ->when($query !== '', function ($q) use ($query, $like) {
                $q->where(function ($sub) use ($query, $like) {
                    $sub->where('name', $like, "%{$query}%")
                        ->orWhere('email', $like, "%{$query}%")
                        ->orWhere('username', $like, "%{$query}%");
                });
            })
            ->limit(12)
            ->get();

        // 3. Petakan (map) koleksi data ke dalam format standar <vibe:select.remote>
        $data = $users->map(function ($user) {
            $descParts = array_filter([
                $user->email,
                $user->username ? '@' . $user->username : null,
            ]);

            return [
                'value' => (string) $user->id,
                'label' => $user->name,
                'description' => implode(' • ', $descParts),
                'icon' => 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=random&color=fff&size=64',
            ];
        });

        // 4. Kembalikan response berupa JSON Array murni
        return response()->json($data);
    }
}
PHP;

                        $schemaCode = <<<'JSON'
[
  {
    "value": "13",
    "label": "Alanna Schimmel",
    "description": "patsy07@example.org • @qmaggio",
    "icon": "https://ui-avatars.com/api/?name=Alanna+Schimmel&background=random&color=fff&size=64"
  },
  {
    "value": "24",
    "label": "Corene Smith",
    "description": "lind.misael@example.com • @amelia01",
    "icon": "https://ui-avatars.com/api/?name=Corene+Smith&background=random&color=fff&size=64"
  },
  {
    "value": "99",
    "label": "Akun Terkunci",
    "description": "Pengguna nonaktif / tidak dapat dipilih",
    "disabled": true
  }
]
JSON;

                        $advancedBladeCode = <<<'BLADE'
<vibe:select.remote
    name="customer_id"
    label="Pilih Pelanggan"
    placeholder="Ketik minimal 2 karakter..."
    :api="route('api.customers.search')"
    searchParam="query"
    :minChars="2"
    :debounce="400"
    :headers="['X-Custom-Auth' => 'Bearer token_secret']"
    keyboard
    clearable
/>
BLADE;
                    @endphp

                    {{-- 1. Route Definition --}}
                    <div class="space-y-2">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">{{ __('docs/select.remote.route_title') }}</h4>
                        <vibe:highlight language="php" title="routes/web.php" :code="$routeCode" />
                    </div>

                    {{-- 2. Controller Function Implementation --}}
                    <div class="space-y-2">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">{{ __('docs/select.remote.controller_title') }}</h4>
                        <p class="text-xs text-muted-foreground">{{ __('docs/select.remote.controller_desc') }}</p>
                        <vibe:highlight language="php" title="app/Http/Controllers/SelectController.php" :code="$controllerCode" />
                    </div>

                    {{-- 3. JSON Response Schema Structure --}}
                    <div class="space-y-2">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">{{ __('docs/select.remote.schema_title') }}</h4>
                        <p class="text-xs text-muted-foreground">{{ __('docs/select.remote.schema_desc') }}</p>
                        <vibe:highlight language="json" title="Response JSON Schema" :code="$schemaCode" />

                        <div class="pt-2">
                            <x-docs.ui.props-table
                                :headers="[
                                    __('docs/select.remote.schema_col_key'),
                                    __('docs/select.remote.schema_col_type'),
                                    __('docs/select.remote.schema_col_status'),
                                    __('docs/select.props.col_desc'),
                                ]"
                                :items="[
                                    ['value', 'string | int', __('docs/select.remote.schema_required'), __('docs/select.remote.schema_value')],
                                    ['label', 'string', __('docs/select.remote.schema_required'), __('docs/select.remote.schema_label')],
                                    ['description', 'string | null', __('docs/select.remote.schema_optional'), __('docs/select.remote.schema_description')],
                                    ['icon', 'string | null', __('docs/select.remote.schema_optional'), __('docs/select.remote.schema_icon')],
                                    ['disabled', 'bool', __('docs/select.remote.schema_optional'), __('docs/select.remote.schema_disabled')],
                                ]"
                            />
                        </div>
                    </div>

                    {{-- 4. Advanced Props --}}
                    <div class="space-y-2 pt-2">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">{{ __('docs/select.remote.advanced_title') }}</h4>
                        <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/select.remote.advanced_desc')) !!}</p>
                        <vibe:highlight language="blade" :title="__('docs/select.remote.advanced_code_title')" :code="$advancedBladeCode" />
                    </div>
                </div>
    </x-docs.ui.section>

    {{-- 12. Form Submission Test --}}
    <x-docs.ui.section
        id="pengujian-form"
        :title="__('docs/select.test.title')"
        :description="__('docs/select.test.desc')"
        divider
    >

                <vibe:preview :title="__('docs/select.test.preview_title')" :center="false">
                    <vibe:preview.code>
                        <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                            @@csrf
                            <vibe:card>
                                <vibe:card.header>
                                    <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/select.test.card_title') }}</p>
                                    <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/select.test.card_desc') }}</p>
                                </vibe:card.header>

                                <vibe:card.content class="space-y-4">
                                    <vibe:select name="role" label="{{ __('docs/select.test.role_label') }}" placeholder="{{ __('docs/select.test.role_placeholder') }}">
                                        <vibe:select.option value="superadmin">{{ __('docs/select.test.role_superadmin') }}</vibe:select.option>
                                        <vibe:select.option value="editor" selected>{{ __('docs/select.test.role_editor') }}</vibe:select.option>
                                        <vibe:select.option value="developer">{{ __('docs/select.test.role_developer') }}</vibe:select.option>
                                    </vibe:select>

                                    <vibe:select.remote name="lead_developer_id" label="Lead Developer (API Remote)" placeholder="Cari dari database pengguna..." :api="route('docs.select.api')" clearable />

                                    <vibe:select name="department" label="{{ __('docs/select.test.dept_label') }}" searchable placeholder="{{ __('docs/select.test.dept_placeholder') }}">
                                        <vibe:select.option value="engineering" selected>{{ __('docs/select.test.dept_engineering') }}</vibe:select.option>
                                        <vibe:select.option value="design">{{ __('docs/select.test.dept_design') }}</vibe:select.option>
                                        <vibe:select.option value="marketing">{{ __('docs/select.test.dept_marketing') }}</vibe:select.option>
                                        <vibe:select.option value="finance">{{ __('docs/select.test.dept_finance') }}</vibe:select.option>
                                    </vibe:select>

                                    <vibe:select name="frameworks" label="{{ __('docs/select.test.frameworks_label') }}" multiple searchable placeholder="{{ __('docs/select.test.frameworks_placeholder') }}">
                                        <vibe:select.option value="laravel" selected>Laravel Framework</vibe:select.option>
                                        <vibe:select.option value="vue" selected>Vue.js 3</vibe:select.option>
                                        <vibe:select.option value="react">React.js</vibe:select.option>
                                        <vibe:select.option value="tailwind" selected>Tailwind CSS</vibe:select.option>
                                        <vibe:select.option value="flutter">Flutter SDK</vibe:select.option>
                                    </vibe:select>
                                </vibe:card.content>

                                <vibe:card.footer>
                                    <vibe:button class="w-full" type="submit" variant="primary">
                                        {{ __('docs/select.test.submit_btn') }}
                                    </vibe:button>
                                </vibe:card.footer>
                            </vibe:card>
                        </vibe:form>
                    </vibe:preview.code>

                    <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                        @csrf
                        <vibe:card>
                            <vibe:card.header>
                                <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/select.test.card_title') }}</p>
                                <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/select.test.card_desc') }}</p>
                            </vibe:card.header>

                            <vibe:card.content class="space-y-4">
                                <vibe:select name="role" :label="__('docs/select.test.role_label')" :placeholder="__('docs/select.test.role_placeholder')">
                                    <vibe:select.option value="superadmin">{{ __('docs/select.test.role_superadmin') }}</vibe:select.option>
                                    <vibe:select.option value="editor" selected>{{ __('docs/select.test.role_editor') }}</vibe:select.option>
                                    <vibe:select.option value="developer">{{ __('docs/select.test.role_developer') }}</vibe:select.option>
                                </vibe:select>

                                <vibe:select.remote name="lead_developer_id" label="Lead Developer (API Remote)" placeholder="Cari dari database pengguna..." :api="route('docs.select.api')" clearable />

                                <vibe:select name="department" :label="__('docs/select.test.dept_label')" searchable :placeholder="__('docs/select.test.dept_placeholder')">
                                    <vibe:select.option value="engineering" selected>{{ __('docs/select.test.dept_engineering') }}</vibe:select.option>
                                    <vibe:select.option value="design">{{ __('docs/select.test.dept_design') }}</vibe:select.option>
                                    <vibe:select.option value="marketing">{{ __('docs/select.test.dept_marketing') }}</vibe:select.option>
                                    <vibe:select.option value="finance">{{ __('docs/select.test.dept_finance') }}</vibe:select.option>
                                </vibe:select>

                                <vibe:select name="frameworks" :label="__('docs/select.test.frameworks_label')" multiple searchable :placeholder="__('docs/select.test.frameworks_placeholder')">
                                    <vibe:select.option value="laravel" selected>Laravel Framework</vibe:select.option>
                                    <vibe:select.option value="vue" selected>Vue.js 3</vibe:select.option>
                                    <vibe:select.option value="react">React.js</vibe:select.option>
                                    <vibe:select.option value="tailwind" selected>Tailwind CSS</vibe:select.option>
                                    <vibe:select.option value="flutter">Flutter SDK</vibe:select.option>
                                </vibe:select>
                            </vibe:card.content>

                            <vibe:card.footer>
                                <vibe:button class="w-full" type="submit" variant="primary">
                                    {{ __('docs/select.test.submit_btn') }}
                                </vibe:button>
                            </vibe:card.footer>
                        </vibe:card>
                    </vibe:form>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 13. Component Properties Table --}}
    @include('docs.select.partials.api-reference')

    <x-slot:overlays>
        {{-- Reusable Modal Pengujian $request->all() --}}
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
