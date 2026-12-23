<x-docs.ui.page
    :title="__('docs/dropdown.title')"
    :description="__('docs/dropdown.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/dropdown.title'), 'url' => route('docs.dropdown.index')],
    ]"
    currentRoute="docs.dropdown.index"
>
    <x-docs.ui.hero
        :badge="__('docs/dropdown.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:dropdown"
        :group="__('docs/dropdown.group')"
        :title="__('docs/dropdown.title')"
        :description="__('docs/dropdown.description')"
        currentRoute="docs.dropdown.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/dropdown.hero_preview.title')" minHeight="280px">
        <vibe:preview.code>
<\vibe:dropdown>
    <x-slot:trigger>
        <\vibe:button variant="secondary">{{ __('docs/dropdown.hero_preview.trigger') }}</\vibe:button>
    </x-slot:trigger>

    <\vibe:dropdown.content align="left" width="56">
        <\vibe:dropdown.label>{{ __('docs/dropdown.hero_preview.account_label') }}</\vibe:dropdown.label>
        <\vibe:dropdown.item>{{ __('docs/dropdown.hero_preview.profile') }}</\vibe:dropdown.item>
        <\vibe:dropdown.item>{{ __('docs/dropdown.hero_preview.billing') }}</\vibe:dropdown.item>
        <\vibe:dropdown.sub label="{{ __('docs/dropdown.hero_preview.more_tools') }}">
            <\vibe:dropdown.item>{{ __('docs/dropdown.hero_preview.api_keys') }}</\vibe:dropdown.item>
            <\vibe:dropdown.item>{{ __('docs/dropdown.hero_preview.webhooks') }}</\vibe:dropdown.item>
        </\vibe:dropdown.sub>
        <\vibe:dropdown.divider />
        <\vibe:dropdown.item destructive>{{ __('docs/dropdown.hero_preview.logout') }}</\vibe:dropdown.item>
    </\vibe:dropdown.content>
</\vibe:dropdown>
        </vibe:preview.code>

        <div class="flex justify-center">
            <vibe:dropdown>
                <x-slot:trigger>
                    <vibe:button variant="secondary">
                        <span>{{ __('docs/dropdown.hero_preview.trigger') }}</span>
                        <svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                    </vibe:button>
                </x-slot:trigger>

                <vibe:dropdown.content align="left" width="56">
                    <vibe:dropdown.label>{{ __('docs/dropdown.hero_preview.account_label') }}</vibe:dropdown.label>
                    <vibe:dropdown.item>{{ __('docs/dropdown.hero_preview.profile') }}</vibe:dropdown.item>
                    <vibe:dropdown.item>{{ __('docs/dropdown.hero_preview.billing') }}</vibe:dropdown.item>
                    <vibe:dropdown.item>{{ __('docs/dropdown.hero_preview.team') }}</vibe:dropdown.item>
                    <vibe:dropdown.sub :label="__('docs/dropdown.hero_preview.more_tools')">
                        <vibe:dropdown.item>{{ __('docs/dropdown.hero_preview.api_keys') }}</vibe:dropdown.item>
                        <vibe:dropdown.item>{{ __('docs/dropdown.hero_preview.webhooks') }}</vibe:dropdown.item>
                    </vibe:dropdown.sub>
                    <vibe:dropdown.divider />
                    <vibe:dropdown.item destructive>{{ __('docs/dropdown.hero_preview.logout') }}</vibe:dropdown.item>
                </vibe:dropdown.content>
            </vibe:dropdown>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/dropdown.installation.title')"
        :description="__('docs/dropdown.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/dropdown.installation.cli_title')"
            code="php artisan vibe:component dropdown"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/dropdown.usage.title')"
        :description="__('docs/dropdown.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/dropdown.usage.blade_title')">
<\vibe:dropdown>
    <x-slot:trigger>
        <\vibe:button variant="secondary">{{ __('docs/dropdown.usage.trigger') }}</\vibe:button>
    </x-slot:trigger>

    <\vibe:dropdown.content>
        <\vibe:dropdown.item>{{ __('docs/dropdown.usage.edit') }}</\vibe:dropdown.item>
        <\vibe:dropdown.item>{{ __('docs/dropdown.usage.duplicate') }}</\vibe:dropdown.item>
        <\vibe:dropdown.divider />
        <\vibe:dropdown.item destructive>{{ __('docs/dropdown.usage.delete') }}</\vibe:dropdown.item>
    </\vibe:dropdown.content>
</\vibe:dropdown>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Basic Structure --}}
    <x-docs.ui.section
        id="basic-usage"
        :title="__('docs/dropdown.basic_usage.title')"
        :description="__('docs/dropdown.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/dropdown.basic_usage.preview_title')" minHeight="240px">
            <vibe:preview.code>
<\vibe:dropdown>
    <x-slot:trigger>
        <\vibe:button variant="secondary">{{ __('docs/dropdown.basic_usage.btn_options') }}</\vibe:button>
    </x-slot:trigger>

    <\vibe:dropdown.content>
        <\vibe:dropdown.item>{{ __('docs/dropdown.basic_usage.edit_doc') }}</\vibe:dropdown.item>
        <\vibe:dropdown.item>{{ __('docs/dropdown.basic_usage.duplicate') }}</\vibe:dropdown.item>
        <\vibe:dropdown.item>{{ __('docs/dropdown.basic_usage.share') }}</\vibe:dropdown.item>
        <\vibe:dropdown.divider />
        <\vibe:dropdown.item destructive>{{ __('docs/dropdown.basic_usage.delete') }}</\vibe:dropdown.item>
    </\vibe:dropdown.content>
</\vibe:dropdown>
            </vibe:preview.code>

            <div class="flex justify-center">
                <vibe:dropdown>
                    <x-slot:trigger>
                        <vibe:button variant="secondary">
                            <span>{{ __('docs/dropdown.basic_usage.btn_options') }}</span>
                            <svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </vibe:button>
                    </x-slot:trigger>

                    <vibe:dropdown.content>
                        <vibe:dropdown.item>{{ __('docs/dropdown.basic_usage.edit_doc') }}</vibe:dropdown.item>
                        <vibe:dropdown.item>{{ __('docs/dropdown.basic_usage.duplicate') }}</vibe:dropdown.item>
                        <vibe:dropdown.item>{{ __('docs/dropdown.basic_usage.share') }}</vibe:dropdown.item>
                        <vibe:dropdown.divider />
                        <vibe:dropdown.item destructive>{{ __('docs/dropdown.basic_usage.delete') }}</vibe:dropdown.item>
                    </vibe:dropdown.content>
                </vibe:dropdown>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Labels, Icons & Shortcuts --}}
    <x-docs.ui.section
        id="icons-shortcuts"
        :title="__('docs/dropdown.icons_shortcuts.title')"
        :description="__('docs/dropdown.icons_shortcuts.desc')"
        divider
    >
        <vibe:preview :title="__('docs/dropdown.icons_shortcuts.preview_title')" minHeight="280px">
            <vibe:preview.code>
<\vibe:dropdown>
    <x-slot:trigger>
        <\vibe:button variant="secondary">{{ __('docs/dropdown.icons_shortcuts.btn_account') }}</\vibe:button>
    </x-slot:trigger>

    <\vibe:dropdown.content width="64">
        <\vibe:dropdown.label>{{ __('docs/dropdown.icons_shortcuts.group_account') }}</\vibe:dropdown.label>
        <\vibe:dropdown.item class="justify-between">
            <span>{{ __('docs/dropdown.icons_shortcuts.profile') }}</span>
            <kbd class="text-[10px] text-muted-foreground font-mono">⌘P</kbd>
        </\vibe:dropdown.item>
        <\vibe:dropdown.item class="justify-between">
            <span>{{ __('docs/dropdown.icons_shortcuts.billing') }}</span>
            <kbd class="text-[10px] text-muted-foreground font-mono">⌘B</kbd>
        </\vibe:dropdown.item>
        <\vibe:dropdown.divider />
        <\vibe:dropdown.item destructive>{{ __('docs/dropdown.icons_shortcuts.logout') }}</\vibe:dropdown.item>
    </\vibe:dropdown.content>
</\vibe:dropdown>
            </vibe:preview.code>

            <div class="flex justify-center">
                <vibe:dropdown>
                    <x-slot:trigger>
                        <vibe:button variant="secondary">
                            <svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <span>{{ __('docs/dropdown.icons_shortcuts.btn_account') }}</span>
                        </vibe:button>
                    </x-slot:trigger>

                    <vibe:dropdown.content width="64">
                        <vibe:dropdown.label>{{ __('docs/dropdown.icons_shortcuts.group_account') }}</vibe:dropdown.label>
                        <vibe:dropdown.item class="justify-between" @click="$vibe.toast.info(@js(__('docs/dropdown.icons_shortcuts.toast_profile')))">
                            <span>{{ __('docs/dropdown.icons_shortcuts.profile') }}</span>
                            <kbd class="text-[10px] text-muted-foreground font-mono">⌘P</kbd>
                        </vibe:dropdown.item>
                        <vibe:dropdown.item class="justify-between" @click="$vibe.toast.info(@js(__('docs/dropdown.icons_shortcuts.toast_billing')))">
                            <span>{{ __('docs/dropdown.icons_shortcuts.billing') }}</span>
                            <kbd class="text-[10px] text-muted-foreground font-mono">⌘B</kbd>
                        </vibe:dropdown.item>
                        <vibe:dropdown.item class="justify-between" @click="$vibe.toast.info(@js(__('docs/dropdown.icons_shortcuts.toast_settings')))">
                            <span>{{ __('docs/dropdown.icons_shortcuts.settings') }}</span>
                            <kbd class="text-[10px] text-muted-foreground font-mono">⌘,</kbd>
                        </vibe:dropdown.item>
                        <vibe:dropdown.divider />
                        <vibe:dropdown.label>{{ __('docs/dropdown.icons_shortcuts.group_support') }}</vibe:dropdown.label>
                        <vibe:dropdown.item @click="$vibe.toast.info(@js(__('docs/dropdown.icons_shortcuts.toast_docs')))">
                            {{ __('docs/dropdown.icons_shortcuts.docs') }}
                        </vibe:dropdown.item>
                        <vibe:dropdown.divider />
                        <vibe:dropdown.item destructive class="justify-between" @click="$vibe.toast.error(@js(__('docs/dropdown.icons_shortcuts.toast_logout')))">
                            <span>{{ __('docs/dropdown.icons_shortcuts.logout') }}</span>
                            <kbd class="text-[10px] font-mono opacity-75">⇧⌘Q</kbd>
                        </vibe:dropdown.item>
                    </vibe:dropdown.content>
                </vibe:dropdown>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Alignment & Width --}}
    <x-docs.ui.section
        id="alignment"
        :title="__('docs/dropdown.alignment.title')"
        :description="__('docs/dropdown.alignment.desc')"
        divider
    >
        <vibe:preview :title="__('docs/dropdown.alignment.preview_title')" minHeight="260px">
            <vibe:preview.code>
<\vibe:dropdown>
    <x-slot:trigger><\vibe:button variant="secondary">Align Left</\vibe:button></x-slot:trigger>
    <\vibe:dropdown.content align="left" width="56">
        <\vibe:dropdown.label>Left Menu</\vibe:dropdown.label>
        <\vibe:dropdown.item>Item One</\vibe:dropdown.item>
        <\vibe:dropdown.item>Item Two</\vibe:dropdown.item>
    </\vibe:dropdown.content>
</\vibe:dropdown>

<\vibe:dropdown>
    <x-slot:trigger><\vibe:button variant="secondary">Align Right</\vibe:button></x-slot:trigger>
    <\vibe:dropdown.content align="right" width="64">
        <\vibe:dropdown.label>Notifications</\vibe:dropdown.label>
        <\vibe:dropdown.item>
            <div class="flex flex-col text-left py-0.5">
                <span class="font-medium text-foreground text-xs">Deployment Complete</span>
                <span class="text-[11px] text-muted-foreground">Production rolled out 2 minutes ago.</span>
            </div>
        </\vibe:dropdown.item>
        <\vibe:dropdown.divider />
        <\vibe:dropdown.item>Mark all as read</\vibe:dropdown.item>
        <\vibe:dropdown.item>View all</\vibe:dropdown.item>
    </\vibe:dropdown.content>
</\vibe:dropdown>

<\vibe:dropdown>
    <x-slot:trigger><\vibe:button variant="secondary">Drop Up (top)</\vibe:button></x-slot:trigger>
    <\vibe:dropdown.content align="top" width="48">
        <\vibe:dropdown.label>Top Menu</\vibe:dropdown.label>
        <\vibe:dropdown.item>Item One</\vibe:dropdown.item>
        <\vibe:dropdown.item>Item Two</\vibe:dropdown.item>
    </\vibe:dropdown.content>
</\vibe:dropdown>
            </vibe:preview.code>

            <div class="flex flex-wrap items-center justify-center gap-4">
                <vibe:dropdown>
                    <x-slot:trigger>
                        <vibe:button variant="secondary">{{ __('docs/dropdown.alignment.btn_left') }}</vibe:button>
                    </x-slot:trigger>
                    <vibe:dropdown.content align="left" width="56">
                        <vibe:dropdown.label>{{ __('docs/dropdown.alignment.left_label') }}</vibe:dropdown.label>
                        <vibe:dropdown.item>{{ __('docs/dropdown.alignment.item_one') }}</vibe:dropdown.item>
                        <vibe:dropdown.item>{{ __('docs/dropdown.alignment.item_two') }}</vibe:dropdown.item>
                    </vibe:dropdown.content>
                </vibe:dropdown>

                <vibe:dropdown>
                    <x-slot:trigger>
                        <vibe:button variant="secondary">{{ __('docs/dropdown.alignment.btn_right') }}</vibe:button>
                    </x-slot:trigger>
                    <vibe:dropdown.content align="right" width="64">
                        <vibe:dropdown.label>{{ __('docs/dropdown.alignment.right_label') }}</vibe:dropdown.label>
                        <vibe:dropdown.item>
                            <div class="flex flex-col text-left py-0.5">
                                <span class="font-medium text-foreground text-xs">{{ __('docs/dropdown.alignment.notif_title') }}</span>
                                <span class="text-[11px] text-muted-foreground">{{ __('docs/dropdown.alignment.notif_desc') }}</span>
                            </div>
                        </vibe:dropdown.item>
                        <vibe:dropdown.divider />
                        <vibe:dropdown.item>{{ __('docs/dropdown.alignment.mark_read') }}</vibe:dropdown.item>
                        <vibe:dropdown.item>{{ __('docs/dropdown.alignment.view_all') }}</vibe:dropdown.item>
                    </vibe:dropdown.content>
                </vibe:dropdown>

                <vibe:dropdown>
                    <x-slot:trigger>
                        <vibe:button variant="secondary">{{ __('docs/dropdown.alignment.btn_top') }}</vibe:button>
                    </x-slot:trigger>
                    <vibe:dropdown.content align="top" width="48">
                        <vibe:dropdown.label>{{ __('docs/dropdown.alignment.top_label') }}</vibe:dropdown.label>
                        <vibe:dropdown.item>{{ __('docs/dropdown.alignment.item_one') }}</vibe:dropdown.item>
                        <vibe:dropdown.item>{{ __('docs/dropdown.alignment.item_two') }}</vibe:dropdown.item>
                    </vibe:dropdown.content>
                </vibe:dropdown>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Nested Submenus --}}
    <x-docs.ui.section
        id="submenus"
        :title="__('docs/dropdown.submenus.title')"
        :description="__('docs/dropdown.submenus.desc')"
        divider
    >
        <vibe:preview :title="__('docs/dropdown.submenus.preview_title')" minHeight="280px">
            <vibe:preview.code>
<\vibe:dropdown>
    <x-slot:trigger>
        <\vibe:button variant="secondary">{{ __('docs/dropdown.submenus.btn_user_menu') }}</\vibe:button>
    </x-slot:trigger>

    <\vibe:dropdown.content width="56">
        <\vibe:dropdown.item>{{ __('docs/dropdown.submenus.profile') }}</\vibe:dropdown.item>

        {{-- Cascading popout submenu --}}
        <\vibe:dropdown.sub label="{{ __('docs/dropdown.submenus.invite_label') }}">
            <\vibe:dropdown.item>{{ __('docs/dropdown.submenus.invite_email') }}</\vibe:dropdown.item>
            <\vibe:dropdown.item>{{ __('docs/dropdown.submenus.invite_link') }}</\vibe:dropdown.item>
            <\vibe:dropdown.item>{{ __('docs/dropdown.submenus.share_slack') }}</\vibe:dropdown.item>
        </\vibe:dropdown.sub>

        {{-- Inline tree submenu --}}
        <\vibe:dropdown.sub label="{{ __('docs/dropdown.submenus.export_label') }}" position="inline">
            <\vibe:dropdown.item>{{ __('docs/dropdown.submenus.export_csv') }}</\vibe:dropdown.item>
            <\vibe:dropdown.item>{{ __('docs/dropdown.submenus.export_pdf') }}</\vibe:dropdown.item>
        </\vibe:dropdown.sub>

        <\vibe:dropdown.divider />
        <\vibe:dropdown.item>{{ __('docs/dropdown.submenus.settings') }}</\vibe:dropdown.item>
    </\vibe:dropdown.content>
</\vibe:dropdown>
            </vibe:preview.code>

            <div class="flex justify-center">
                <vibe:dropdown>
                    <x-slot:trigger>
                        <vibe:button variant="secondary">
                            <span>{{ __('docs/dropdown.submenus.btn_user_menu') }}</span>
                            <svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </vibe:button>
                    </x-slot:trigger>

                    <vibe:dropdown.content width="56">
                        <vibe:dropdown.item>{{ __('docs/dropdown.submenus.profile') }}</vibe:dropdown.item>

                        <vibe:dropdown.sub :label="__('docs/dropdown.submenus.invite_label')">
                            <vibe:dropdown.item>{{ __('docs/dropdown.submenus.invite_email') }}</vibe:dropdown.item>
                            <vibe:dropdown.item>{{ __('docs/dropdown.submenus.invite_link') }}</vibe:dropdown.item>
                            <vibe:dropdown.item>{{ __('docs/dropdown.submenus.share_slack') }}</vibe:dropdown.item>
                        </vibe:dropdown.sub>

                        <vibe:dropdown.sub :label="__('docs/dropdown.submenus.export_label')" position="inline">
                            <vibe:dropdown.item>{{ __('docs/dropdown.submenus.export_csv') }}</vibe:dropdown.item>
                            <vibe:dropdown.item>{{ __('docs/dropdown.submenus.export_pdf') }}</vibe:dropdown.item>
                        </vibe:dropdown.sub>

                        <vibe:dropdown.divider />
                        <vibe:dropdown.item>{{ __('docs/dropdown.submenus.settings') }}</vibe:dropdown.item>
                    </vibe:dropdown.content>
                </vibe:dropdown>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Keyboard Navigation --}}
    <x-docs.ui.section
        id="keyboard"
        :title="__('docs/dropdown.keyboard.title')"
        :description="__('docs/dropdown.keyboard.desc')"
        divider
    >
        <vibe:preview :title="__('docs/dropdown.keyboard.preview_title')" minHeight="250px">
            <vibe:preview.code>
<\vibe:dropdown keyboard>
    <x-slot:trigger>
        <\vibe:button variant="secondary">{{ __('docs/dropdown.keyboard.btn_open') }}</\vibe:button>
    </x-slot:trigger>

    <\vibe:dropdown.content width="56">
        <\vibe:dropdown.label>{{ __('docs/dropdown.keyboard.group_nav') }}</\vibe:dropdown.label>
        <\vibe:dropdown.item>{{ __('docs/dropdown.keyboard.nav_home') }}</\vibe:dropdown.item>
        <\vibe:dropdown.item>{{ __('docs/dropdown.keyboard.nav_reports') }}</\vibe:dropdown.item>
        <\vibe:dropdown.item>{{ __('docs/dropdown.keyboard.nav_audit') }}</\vibe:dropdown.item>
        <\vibe:dropdown.divider />
        <\vibe:dropdown.item destructive>{{ __('docs/dropdown.keyboard.nav_danger') }}</\vibe:dropdown.item>
    </\vibe:dropdown.content>
</\vibe:dropdown>
            </vibe:preview.code>

            <div class="flex justify-center">
                <vibe:dropdown keyboard>
                    <x-slot:trigger>
                        <vibe:button variant="secondary">{{ __('docs/dropdown.keyboard.btn_open') }}</vibe:button>
                    </x-slot:trigger>

                    <vibe:dropdown.content width="56">
                        <vibe:dropdown.label>{{ __('docs/dropdown.keyboard.group_nav') }}</vibe:dropdown.label>
                        <vibe:dropdown.item>{{ __('docs/dropdown.keyboard.nav_home') }}</vibe:dropdown.item>
                        <vibe:dropdown.item>{{ __('docs/dropdown.keyboard.nav_reports') }}</vibe:dropdown.item>
                        <vibe:dropdown.item>{{ __('docs/dropdown.keyboard.nav_audit') }}</vibe:dropdown.item>
                        <vibe:dropdown.divider />
                        <vibe:dropdown.item destructive>{{ __('docs/dropdown.keyboard.nav_danger') }}</vibe:dropdown.item>
                    </vibe:dropdown.content>
                </vibe:dropdown>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Custom Triggers --}}
    <x-docs.ui.section
        id="custom-triggers"
        :title="__('docs/dropdown.custom_trigger.title')"
        :description="__('docs/dropdown.custom_trigger.desc')"
        divider
    >
        <vibe:preview :title="__('docs/dropdown.custom_trigger.preview_title')" minHeight="250px">
            <vibe:preview.code>
<\vibe:dropdown>
    <x-slot:trigger>
        <div class="flex items-center gap-3 px-3 py-2 rounded-xl border border-border bg-card hover:bg-muted/40 transition-colors cursor-pointer">
            <\vibe:avatar name="Alex Rivera" size="sm" />
            <div class="text-left">
                <p class="text-xs font-semibold text-foreground leading-tight">Alex Rivera</p>
                <p class="text-[11px] text-muted-foreground leading-tight">alex@company.com</p>
            </div>
        </div>
    </x-slot:trigger>
    <\vibe:dropdown.content align="left" width="52">
        <\vibe:dropdown.item>My Profile</\vibe:dropdown.item>
        <\vibe:dropdown.item>Billing</\vibe:dropdown.item>
        <\vibe:dropdown.divider />
        <\vibe:dropdown.item destructive>Logout</\vibe:dropdown.item>
    </\vibe:dropdown.content>
</\vibe:dropdown>

<\vibe:dropdown>
    <x-slot:trigger>
        <\vibe:button variant="secondary" size="icon" aria-label="More actions">
            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
        </\vibe:button>
    </x-slot:trigger>
    <\vibe:dropdown.content align="right" width="48">
        <\vibe:dropdown.item>View Detail</\vibe:dropdown.item>
        <\vibe:dropdown.item>Edit Data</\vibe:dropdown.item>
        <\vibe:dropdown.divider />
        <\vibe:dropdown.item destructive>Delete Data</\vibe:dropdown.item>
    </\vibe:dropdown.content>
</\vibe:dropdown>
            </vibe:preview.code>

            <div class="flex flex-wrap items-center justify-center gap-8">
                <vibe:dropdown>
                    <x-slot:trigger>
                        <div class="flex items-center gap-3 px-3 py-2 rounded-xl border border-border bg-card hover:bg-muted/40 transition-colors cursor-pointer">
                            <vibe:avatar :name="__('docs/dropdown.custom_trigger.user_name')" size="sm" />
                            <div class="text-left">
                                <p class="text-xs font-semibold text-foreground leading-tight">{{ __('docs/dropdown.custom_trigger.user_name') }}</p>
                                <p class="text-[11px] text-muted-foreground leading-tight">{{ __('docs/dropdown.custom_trigger.user_email') }}</p>
                            </div>
                            <svg class="size-4 text-muted-foreground ml-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                    </x-slot:trigger>
                    <vibe:dropdown.content align="left" width="52">
                        <vibe:dropdown.item>{{ __('docs/dropdown.custom_trigger.my_profile') }}</vibe:dropdown.item>
                        <vibe:dropdown.item>{{ __('docs/dropdown.custom_trigger.billing') }}</vibe:dropdown.item>
                        <vibe:dropdown.divider />
                        <vibe:dropdown.item destructive>{{ __('docs/dropdown.custom_trigger.logout') }}</vibe:dropdown.item>
                    </vibe:dropdown.content>
                </vibe:dropdown>

                <vibe:dropdown>
                    <x-slot:trigger>
                        <vibe:button variant="secondary" size="icon" :aria-label="__('docs/dropdown.custom_trigger.more_actions')">
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                        </vibe:button>
                    </x-slot:trigger>
                    <vibe:dropdown.content align="right" width="48">
                        <vibe:dropdown.item>{{ __('docs/dropdown.custom_trigger.view_detail') }}</vibe:dropdown.item>
                        <vibe:dropdown.item>{{ __('docs/dropdown.custom_trigger.edit_data') }}</vibe:dropdown.item>
                        <vibe:dropdown.divider />
                        <vibe:dropdown.item destructive>{{ __('docs/dropdown.custom_trigger.delete_data') }}</vibe:dropdown.item>
                    </vibe:dropdown.content>
                </vibe:dropdown>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Programmatic Control --}}
    <x-docs.ui.section
        id="programmatic"
        :title="__('docs/dropdown.programmatic.title')"
        :description="__('docs/dropdown.programmatic.desc')"
        divider
    >
        <vibe:preview :title="__('docs/dropdown.programmatic.preview_title')" minHeight="260px">
            <vibe:preview.code>
<\vibe:button variant="primary" @click="$vibe.dropdown('remote-demo').toggle()">Toggle</\vibe:button>
<\vibe:button variant="secondary" @click="$vibe.dropdown('remote-demo').show()">Open</\vibe:button>
<\vibe:button variant="secondary" @click="$vibe.dropdowns.close()">Close All</\vibe:button>

<\vibe:dropdown id="remote-demo">
    <x-slot:trigger>
        <\vibe:button variant="secondary">Target Dropdown</\vibe:button>
    </x-slot:trigger>

    <\vibe:dropdown.content align="left" width="56">
        <\vibe:dropdown.label>Quick Actions</\vibe:dropdown.label>
        <\vibe:dropdown.item>Edit Profile</\vibe:dropdown.item>
        <\vibe:dropdown.item>Account Settings</\vibe:dropdown.item>
        <\vibe:dropdown.divider />
        <\vibe:dropdown.item destructive @click="$vibe.dropdown('remote-demo').close()">
            Close Dropdown
        </\vibe:dropdown.item>
    </\vibe:dropdown.content>
</\vibe:dropdown>
            </vibe:preview.code>

            <div class="w-full flex flex-col sm:flex-row items-center justify-center gap-6 p-4">
                <div class="flex flex-wrap gap-2 items-center justify-center">
                    <vibe:button variant="primary" @click="$vibe.dropdown('remote-demo-live').toggle()">
                        {{ __('docs/dropdown.programmatic.toggle_btn') }}
                    </vibe:button>
                    <vibe:button variant="secondary" @click="$vibe.dropdown('remote-demo-live').show()">
                        {{ __('docs/dropdown.programmatic.open_btn_short') }}
                    </vibe:button>
                    <vibe:button variant="secondary" @click="$vibe.dropdowns.close()">
                        {{ __('docs/dropdown.programmatic.close_all_btn_short') }}
                    </vibe:button>
                </div>

                <vibe:dropdown id="remote-demo-live">
                    <x-slot:trigger>
                        <vibe:button variant="secondary">
                            <span>{{ __('docs/dropdown.programmatic.target_dropdown') }}</span>
                            <svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </vibe:button>
                    </x-slot:trigger>

                    <vibe:dropdown.content align="left" width="56">
                        <vibe:dropdown.label>{{ __('docs/dropdown.programmatic.quick_actions') }}</vibe:dropdown.label>
                        <vibe:dropdown.item>{{ __('docs/dropdown.programmatic.edit_profile') }}</vibe:dropdown.item>
                        <vibe:dropdown.item>{{ __('docs/dropdown.programmatic.account_settings') }}</vibe:dropdown.item>
                        <vibe:dropdown.divider />
                        <vibe:dropdown.item destructive @click="$vibe.dropdown('remote-demo-live').close()">
                            {{ __('docs/dropdown.programmatic.close_dropdown') }}
                        </vibe:dropdown.item>
                    </vibe:dropdown.content>
                </vibe:dropdown>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/dropdown.api.title')"
        :description="__('docs/dropdown.api.desc')"
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-dropdown-props" class="text-base font-semibold text-foreground">{{ __('docs/dropdown.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/dropdown.api.main_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-dropdown-content-props" class="text-base font-semibold text-foreground">{{ __('docs/dropdown.api.content_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/dropdown.api.content_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-dropdown-item-props" class="text-base font-semibold text-foreground">{{ __('docs/dropdown.api.item_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/dropdown.api.item_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-dropdown-sub-props" class="text-base font-semibold text-foreground">{{ __('docs/dropdown.api.sub_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/dropdown.api.sub_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-dropdown-slots" class="text-base font-semibold text-foreground">{{ __('docs/dropdown.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/dropdown.api.slots')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-dropdown-events" class="text-base font-semibold text-foreground">{{ __('docs/dropdown.api.events_title') }}</h3>
                <x-docs.ui.props-table mode="events" :headers="__('docs/dropdown.api.events_headers')" :items="__('docs/dropdown.api.events')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
