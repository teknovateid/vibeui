{{-- Horizontal Layout --}}
<x-docs.ui.section
    id="rows-layout"
    :title="__('docs/tabs.rows.title')"
    :description="__('docs/tabs.rows.desc')"
    divider
>
    <vibe:preview :title="__('docs/tabs.rows.preview_title')">
        <vibe:preview.code>
<\vibe:tabs default="profile" layout="rows" variant="pill">
    <\vibe:tabs.list>
        <\vibe:tabs.tab name="profile">Profile</\vibe:tabs.tab>
        <\vibe:tabs.tab name="account">Account</\vibe:tabs.tab>
        <\vibe:tabs.tab name="billing">Billing</\vibe:tabs.tab>
    </\vibe:tabs.list>
    <\vibe:tabs.panel name="profile">
        <\vibe:card>
            <p class="font-semibold text-sm text-foreground">Profile</p>
            <p class="text-xs text-muted-foreground mt-1">Manage your public profile details.</p>
        </\vibe:card>
    </\vibe:tabs.panel>
    <\vibe:tabs.panel name="account">
        <\vibe:card>
            <p class="font-semibold text-sm text-foreground">Account</p>
            <p class="text-xs text-muted-foreground mt-1">Update sign-in email and preferences.</p>
        </\vibe:card>
    </\vibe:tabs.panel>
    <\vibe:tabs.panel name="billing">
        <\vibe:card>
            <p class="font-semibold text-sm text-foreground">Billing</p>
            <p class="text-xs text-muted-foreground mt-1">Manage plans and payment methods.</p>
        </\vibe:card>
    </\vibe:tabs.panel>
</\vibe:tabs>
        </vibe:preview.code>

        <div class="w-full max-w-2xl">
            <vibe:tabs default="profile" layout="rows" variant="pill">
                <vibe:tabs.list>
                    <vibe:tabs.tab name="profile">{{ __('docs/tabs.rows.tab_profile') }}</vibe:tabs.tab>
                    <vibe:tabs.tab name="account">{{ __('docs/tabs.rows.tab_account') }}</vibe:tabs.tab>
                    <vibe:tabs.tab name="billing">{{ __('docs/tabs.rows.tab_billing') }}</vibe:tabs.tab>
                </vibe:tabs.list>
                <vibe:tabs.panel name="profile">
                    <vibe:card>
                        <p class="font-semibold text-sm text-foreground">{{ __('docs/tabs.rows.profile_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-1">{{ __('docs/tabs.rows.profile_desc') }}</p>
                    </vibe:card>
                </vibe:tabs.panel>
                <vibe:tabs.panel name="account">
                    <vibe:card>
                        <p class="font-semibold text-sm text-foreground">{{ __('docs/tabs.rows.account_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-1">{{ __('docs/tabs.rows.account_desc') }}</p>
                    </vibe:card>
                </vibe:tabs.panel>
                <vibe:tabs.panel name="billing">
                    <vibe:card>
                        <p class="font-semibold text-sm text-foreground">{{ __('docs/tabs.rows.billing_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-1">{{ __('docs/tabs.rows.billing_desc') }}</p>
                    </vibe:card>
                </vibe:tabs.panel>
            </vibe:tabs>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Vertical Cols Layout --}}
<x-docs.ui.section
    id="cols-layout"
    :title="__('docs/tabs.cols.title')"
    :description="__('docs/tabs.cols.desc')"
    divider
>
    <vibe:preview :title="__('docs/tabs.cols.preview_title')">
        <vibe:preview.code>
<\vibe:tabs default="general" layout="cols" variant="pill">
    <\vibe:tabs.list>
        <\vibe:tabs.tab name="general">General</\vibe:tabs.tab>
        <\vibe:tabs.tab name="security">Security</\vibe:tabs.tab>
        <\vibe:tabs.tab name="notifications">Notifications</\vibe:tabs.tab>
        <\vibe:tabs.tab name="integrations">Integrations</\vibe:tabs.tab>
    </\vibe:tabs.list>
    <\vibe:tabs.panel name="general">
        <\vibe:card>
            <p class="font-semibold text-sm text-foreground">General</p>
            <p class="text-xs text-muted-foreground mt-1">Basic workspace settings.</p>
        </\vibe:card>
    </\vibe:tabs.panel>
    <\vibe:tabs.panel name="security">
        <\vibe:card>
            <p class="font-semibold text-sm text-foreground">Security</p>
            <p class="text-xs text-muted-foreground mt-1">Password, passkeys, and 2FA.</p>
        </\vibe:card>
    </\vibe:tabs.panel>
    <\vibe:tabs.panel name="notifications">
        <\vibe:card>
            <p class="font-semibold text-sm text-foreground">Notifications</p>
            <p class="text-xs text-muted-foreground mt-1">Email and push alerts.</p>
        </\vibe:card>
    </\vibe:tabs.panel>
    <\vibe:tabs.panel name="integrations">
        <\vibe:card>
            <p class="font-semibold text-sm text-foreground">Integrations</p>
            <p class="text-xs text-muted-foreground mt-1">Connected apps and webhooks.</p>
        </\vibe:card>
    </\vibe:tabs.panel>
</\vibe:tabs>
        </vibe:preview.code>

        <div class="w-full max-w-2xl">
            <vibe:tabs default="general" layout="cols" variant="pill">
                <vibe:tabs.list>
                    <vibe:tabs.tab name="general">{{ __('docs/tabs.cols.tab_general') }}</vibe:tabs.tab>
                    <vibe:tabs.tab name="security">{{ __('docs/tabs.cols.tab_security') }}</vibe:tabs.tab>
                    <vibe:tabs.tab name="notifications">{{ __('docs/tabs.cols.tab_notifications') }}</vibe:tabs.tab>
                    <vibe:tabs.tab name="integrations">{{ __('docs/tabs.cols.tab_integrations') }}</vibe:tabs.tab>
                </vibe:tabs.list>
                <vibe:tabs.panel name="general">
                    <vibe:card>
                        <p class="font-semibold text-sm text-foreground">{{ __('docs/tabs.cols.general_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-1">{{ __('docs/tabs.cols.general_desc') }}</p>
                    </vibe:card>
                </vibe:tabs.panel>
                <vibe:tabs.panel name="security">
                    <vibe:card>
                        <p class="font-semibold text-sm text-foreground">{{ __('docs/tabs.cols.security_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-1">{{ __('docs/tabs.cols.security_desc') }}</p>
                    </vibe:card>
                </vibe:tabs.panel>
                <vibe:tabs.panel name="notifications">
                    <vibe:card>
                        <p class="font-semibold text-sm text-foreground">{{ __('docs/tabs.cols.notif_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-1">{{ __('docs/tabs.cols.notif_desc') }}</p>
                    </vibe:card>
                </vibe:tabs.panel>
                <vibe:tabs.panel name="integrations">
                    <vibe:card>
                        <p class="font-semibold text-sm text-foreground">{{ __('docs/tabs.cols.integrations_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-1">{{ __('docs/tabs.cols.integrations_desc') }}</p>
                    </vibe:card>
                </vibe:tabs.panel>
            </vibe:tabs>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Card Integration --}}
<x-docs.ui.section
    id="card-integration"
    :title="__('docs/tabs.card.title')"
    :description="__('docs/tabs.card.desc')"
    divider
>
    <div class="space-y-6">
        <vibe:preview :title="__('docs/tabs.card.rows_preview_title')">
            <vibe:preview.code>
<\vibe:card class="p-0 overflow-hidden max-w-2xl">
    <\vibe:card.header class="border-b border-border/60">
        <\vibe:card.title>Account Settings</\vibe:card.title>
        <\vibe:card.description>Update profile, password, and notification preferences.</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:tabs default="profile" layout="rows" variant="underline" class="gap-0">
        <\vibe:tabs.list class="px-6 pt-2">
            <\vibe:tabs.tab name="profile">Profile</\vibe:tabs.tab>
            <\vibe:tabs.tab name="password">Password</\vibe:tabs.tab>
            <\vibe:tabs.tab name="notifications">Notifications</\vibe:tabs.tab>
        </\vibe:tabs.list>
        <\vibe:tabs.panel name="profile" class="p-6 space-y-4">
            <\vibe:input label="Full Name" value="Alya Kusuma" />
            <\vibe:input type="email" label="Email" value="alya@teknovate.co.id" />
            <div class="flex justify-end"><\vibe:button variant="primary">Save Profile</\vibe:button></div>
        </\vibe:tabs.panel>
        <\vibe:tabs.panel name="password" class="p-6 space-y-4">
            <\vibe:input type="password" label="Current Password" value="••••••••" />
            <\vibe:input type="password" label="New Password" />
            <div class="flex justify-end"><\vibe:button variant="primary">Update Password</\vibe:button></div>
        </\vibe:tabs.panel>
        <\vibe:tabs.panel name="notifications" class="p-6">
            <\vibe:switch label="Email Notifications" description="Receive weekly summary digests." checked />
        </\vibe:tabs.panel>
    </\vibe:tabs>
</\vibe:card>
            </vibe:preview.code>

            <vibe:card class="p-0 overflow-hidden w-full max-w-2xl">
                <vibe:card.header class="border-b border-border/60">
                    <vibe:card.title>{{ __('docs/tabs.card.rows_header_title') }}</vibe:card.title>
                    <vibe:card.description>{{ __('docs/tabs.card.rows_header_desc') }}</vibe:card.description>
                </vibe:card.header>
                <vibe:tabs default="profile" layout="rows" variant="underline" class="gap-0">
                    <vibe:tabs.list class="px-6 pt-2">
                        <vibe:tabs.tab name="profile">{{ __('docs/tabs.card.rows_tab_profile') }}</vibe:tabs.tab>
                        <vibe:tabs.tab name="password">{{ __('docs/tabs.card.rows_tab_password') }}</vibe:tabs.tab>
                        <vibe:tabs.tab name="notifications">{{ __('docs/tabs.card.rows_tab_notifications') }}</vibe:tabs.tab>
                    </vibe:tabs.list>
                    <vibe:tabs.panel name="profile" class="p-6 space-y-4">
                        <vibe:input :label="__('docs/tabs.card.rows_profile_name')" value="Alya Kusuma" />
                        <vibe:input type="email" :label="__('docs/tabs.card.rows_profile_email')" value="alya@teknovate.co.id" />
                        <div class="flex justify-end"><vibe:button variant="primary">{{ __('docs/tabs.card.rows_save_btn') }}</vibe:button></div>
                    </vibe:tabs.panel>
                    <vibe:tabs.panel name="password" class="p-6 space-y-4">
                        <vibe:input type="password" :label="__('docs/tabs.card.rows_password_current')" value="••••••••" />
                        <vibe:input type="password" :label="__('docs/tabs.card.rows_password_new')" />
                        <div class="flex justify-end"><vibe:button variant="primary">{{ __('docs/tabs.card.rows_password_btn') }}</vibe:button></div>
                    </vibe:tabs.panel>
                    <vibe:tabs.panel name="notifications" class="p-6">
                        <vibe:switch :label="__('docs/tabs.card.rows_notif_email_label')" :description="__('docs/tabs.card.rows_notif_email_desc')" checked />
                    </vibe:tabs.panel>
                </vibe:tabs>
            </vibe:card>
        </vibe:preview>

        <vibe:preview :title="__('docs/tabs.card.cols_preview_title')">
            <vibe:preview.code>
<\vibe:card class="p-0 overflow-hidden max-w-3xl">
    <\vibe:card.header class="border-b border-border/60">
        <\vibe:card.title>Workspace Settings</\vibe:card.title>
        <\vibe:card.description>Manage general info, team members, and billing.</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:tabs default="general" variant="sidebar" class="p-0">
        <\vibe:tabs.list>
            <\vibe:tabs.tab name="general">General</\vibe:tabs.tab>
            <\vibe:tabs.tab name="members" badge="2">Members</\vibe:tabs.tab>
            <\vibe:tabs.tab name="billing">Billing</\vibe:tabs.tab>
        </\vibe:tabs.list>
        <\vibe:tabs.panel name="general" class="p-6 space-y-4">
            <\vibe:input label="Workspace Name" value="Teknovate Studio" />
            <\vibe:button variant="primary">Save Workspace</\vibe:button>
        </\vibe:tabs.panel>
        <\vibe:tabs.panel name="members" class="p-6 space-y-3">
            <div class="flex items-center justify-between text-sm"><span>Fahril</span><\vibe:badge>Owner</\vibe:badge></div>
            <div class="flex items-center justify-between text-sm"><span>Nadia</span><\vibe:badge variant="secondary">Editor</\vibe:badge></div>
        </\vibe:tabs.panel>
        <\vibe:tabs.panel name="billing" class="p-6">
            <\vibe:card.alert variant="info" title="Pro Plan" description="Renews monthly." />
        </\vibe:tabs.panel>
    </\vibe:tabs>
</\vibe:card>
            </vibe:preview.code>

            <vibe:card class="p-0 overflow-hidden w-full max-w-3xl">
                <vibe:card.header class="border-b border-border/60">
                    <vibe:card.title>{{ __('docs/tabs.card.cols_header_title') }}</vibe:card.title>
                    <vibe:card.description>{{ __('docs/tabs.card.cols_header_desc') }}</vibe:card.description>
                </vibe:card.header>
                <vibe:tabs default="general" variant="sidebar">
                    <vibe:tabs.list>
                        <vibe:tabs.tab name="general">{{ __('docs/tabs.card.cols_tab_general') }}</vibe:tabs.tab>
                        <vibe:tabs.tab name="members" badge="2">{{ __('docs/tabs.card.cols_tab_members') }}</vibe:tabs.tab>
                        <vibe:tabs.tab name="billing">{{ __('docs/tabs.card.cols_tab_billing') }}</vibe:tabs.tab>
                    </vibe:tabs.list>
                    <vibe:tabs.panel name="general" class="p-6 space-y-4">
                        <vibe:input :label="__('docs/tabs.card.cols_general_name')" value="Teknovate Studio" />
                        <vibe:button variant="primary">{{ __('docs/tabs.card.cols_save_workspace') }}</vibe:button>
                    </vibe:tabs.panel>
                    <vibe:tabs.panel name="members" class="p-6 space-y-3">
                        <div class="flex items-center justify-between text-sm"><span>Fahril</span><vibe:badge>{{ __('docs/tabs.card.cols_member_1_role') }}</vibe:badge></div>
                        <div class="flex items-center justify-between text-sm"><span>Nadia</span><vibe:badge variant="secondary">{{ __('docs/tabs.card.cols_member_2_role') }}</vibe:badge></div>
                    </vibe:tabs.panel>
                    <vibe:tabs.panel name="billing" class="p-6">
                        <vibe:card.alert variant="info" :title="__('docs/tabs.card.cols_plan_title')" :description="__('docs/tabs.card.cols_plan_desc')" />
                    </vibe:tabs.panel>
                </vibe:tabs>
            </vibe:card>
        </vibe:preview>
    </div>
</x-docs.ui.section>

{{-- Visual Variants --}}
<x-docs.ui.section
    id="variants"
    :title="__('docs/tabs.variants.title')"
    :description="__('docs/tabs.variants.desc')"
    divider
>
    <vibe:preview :title="__('docs/tabs.variants.preview_title')">
        <vibe:preview.code>
<\vibe:tabs default="t1" variant="pill">
    <\vibe:tabs.list>
        <\vibe:tabs.tab name="t1">Overview</\vibe:tabs.tab>
        <\vibe:tabs.tab name="t2">Commits</\vibe:tabs.tab>
        <\vibe:tabs.tab name="t3">Settings</\vibe:tabs.tab>
    </\vibe:tabs.list>
</\vibe:tabs>

<\vibe:tabs default="t1" variant="underline">
    <\vibe:tabs.list>
        <\vibe:tabs.tab name="t1">Overview</\vibe:tabs.tab>
        <\vibe:tabs.tab name="t2">Commits</\vibe:tabs.tab>
        <\vibe:tabs.tab name="t3">Settings</\vibe:tabs.tab>
    </\vibe:tabs.list>
</\vibe:tabs>

<\vibe:tabs default="t1" variant="button">
    <\vibe:tabs.list>
        <\vibe:tabs.tab name="t1">Overview</\vibe:tabs.tab>
        <\vibe:tabs.tab name="t2">Commits</\vibe:tabs.tab>
        <\vibe:tabs.tab name="t3">Settings</\vibe:tabs.tab>
    </\vibe:tabs.list>
</\vibe:tabs>
        </vibe:preview.code>

        <div class="w-full max-w-2xl space-y-6">
            @foreach ([
                'pill' => __('docs/tabs.variants.pill_label'),
                'underline' => __('docs/tabs.variants.underline_label'),
                'button' => __('docs/tabs.variants.button_label'),
            ] as $var => $lbl)
                <div class="space-y-2">
                    <p class="text-xs font-semibold text-muted-foreground">{{ $lbl }}</p>
                    <vibe:tabs default="t1" variant="{{ $var }}">
                        <vibe:tabs.list>
                            <vibe:tabs.tab name="t1">Overview</vibe:tabs.tab>
                            <vibe:tabs.tab name="t2">Commits</vibe:tabs.tab>
                            <vibe:tabs.tab name="t3">Settings</vibe:tabs.tab>
                        </vibe:tabs.list>
                    </vibe:tabs>
                </div>
            @endforeach
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Sizes --}}
<x-docs.ui.section
    id="sizes"
    :title="__('docs/tabs.sizes.title')"
    :description="__('docs/tabs.sizes.desc')"
    divider
>
    <vibe:preview :title="__('docs/tabs.sizes.preview_title')">
        <vibe:preview.code>
<\vibe:badge variant="outline" class="font-mono">xs</\vibe:badge>
<\vibe:tabs default="a" size="xs">
    <\vibe:tabs.list>
        <\vibe:tabs.tab name="a">General</\vibe:tabs.tab>
        <\vibe:tabs.tab name="b">Billing</\vibe:tabs.tab>
        <\vibe:tabs.tab name="c">API</\vibe:tabs.tab>
    </\vibe:tabs.list>
</\vibe:tabs>

<\vibe:badge variant="outline" class="font-mono">sm</\vibe:badge>
<\vibe:tabs default="a" size="sm">
    <\vibe:tabs.list>
        <\vibe:tabs.tab name="a">General</\vibe:tabs.tab>
        <\vibe:tabs.tab name="b">Billing</\vibe:tabs.tab>
        <\vibe:tabs.tab name="c">API</\vibe:tabs.tab>
    </\vibe:tabs.list>
</\vibe:tabs>

<\vibe:badge variant="outline" class="font-mono">md</\vibe:badge>
<\vibe:tabs default="a" size="md">
    <\vibe:tabs.list>
        <\vibe:tabs.tab name="a">General</\vibe:tabs.tab>
        <\vibe:tabs.tab name="b">Billing</\vibe:tabs.tab>
        <\vibe:tabs.tab name="c">API</\vibe:tabs.tab>
    </\vibe:tabs.list>
</\vibe:tabs>

<\vibe:badge variant="outline" class="font-mono">lg</\vibe:badge>
<\vibe:tabs default="a" size="lg">
    <\vibe:tabs.list>
        <\vibe:tabs.tab name="a">General</\vibe:tabs.tab>
        <\vibe:tabs.tab name="b">Billing</\vibe:tabs.tab>
        <\vibe:tabs.tab name="c">API</\vibe:tabs.tab>
    </\vibe:tabs.list>
</\vibe:tabs>

<\vibe:badge variant="outline" class="font-mono">xl</\vibe:badge>
<\vibe:tabs default="a" size="xl">
    <\vibe:tabs.list>
        <\vibe:tabs.tab name="a">General</\vibe:tabs.tab>
        <\vibe:tabs.tab name="b">Billing</\vibe:tabs.tab>
        <\vibe:tabs.tab name="c">API</\vibe:tabs.tab>
    </\vibe:tabs.list>
</\vibe:tabs>
        </vibe:preview.code>

        <div class="w-full max-w-xl space-y-4">
            @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $sz)
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <vibe:badge variant="outline" class="font-mono w-12 justify-center shrink-0">{{ $sz }}</vibe:badge>
                    <vibe:tabs default="a" size="{{ $sz }}">
                        <vibe:tabs.list>
                            <vibe:tabs.tab name="a">General</vibe:tabs.tab>
                            <vibe:tabs.tab name="b">Billing</vibe:tabs.tab>
                            <vibe:tabs.tab name="c">API</vibe:tabs.tab>
                        </vibe:tabs.list>
                    </vibe:tabs>
                </div>
            @endforeach
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Icons & Badges --}}
<x-docs.ui.section
    id="icons-badges"
    :title="__('docs/tabs.icons.title')"
    :description="__('docs/tabs.icons.desc')"
    divider
>
    <vibe:preview :title="__('docs/tabs.icons.preview_title')">
        <vibe:preview.code>
<\vibe:tabs default="inbox" variant="pill">
    <\vibe:tabs.list>
        <\vibe:tabs.tab name="inbox" badge="12" badgeVariant="primary">
            <x-slot:icon><svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/></svg></x-slot:icon>
            Inbox
        </\vibe:tabs.tab>
        <\vibe:tabs.tab name="sent">Sent</\vibe:tabs.tab>
        <\vibe:tabs.tab name="archive">Archive</\vibe:tabs.tab>
        <\vibe:tabs.tab name="spam" badge="2" badgeVariant="destructive">Spam</\vibe:tabs.tab>
    </\vibe:tabs.list>
    <\vibe:tabs.panel name="inbox"><\vibe:card variant="container"><p class="text-sm text-muted-foreground">Unread inbox messages.</p></\vibe:card></\vibe:tabs.panel>
    <\vibe:tabs.panel name="sent"><\vibe:card variant="container"><p class="text-sm text-muted-foreground">Sent messages history.</p></\vibe:card></\vibe:tabs.panel>
    <\vibe:tabs.panel name="archive"><\vibe:card variant="container"><p class="text-sm text-muted-foreground">Archived conversations.</p></\vibe:card></\vibe:tabs.panel>
    <\vibe:tabs.panel name="spam"><\vibe:card variant="container"><p class="text-sm text-muted-foreground">Flagged spam messages.</p></\vibe:card></\vibe:tabs.panel>
</\vibe:tabs>
        </vibe:preview.code>

        <div class="w-full max-w-2xl">
            <vibe:tabs default="inbox" variant="pill">
                <vibe:tabs.list>
                    <vibe:tabs.tab name="inbox" badge="12" badgeVariant="primary">
                        <x-slot:icon>
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
                        </x-slot:icon>
                        {{ __('docs/tabs.icons.tab_inbox') }}
                    </vibe:tabs.tab>
                    <vibe:tabs.tab name="sent">{{ __('docs/tabs.icons.tab_sent') }}</vibe:tabs.tab>
                    <vibe:tabs.tab name="archive">{{ __('docs/tabs.icons.tab_archive') }}</vibe:tabs.tab>
                    <vibe:tabs.tab name="spam" badge="2" badgeVariant="destructive">{{ __('docs/tabs.icons.tab_spam') }}</vibe:tabs.tab>
                </vibe:tabs.list>
                <vibe:tabs.panel name="inbox"><vibe:card variant="container"><p class="text-sm text-muted-foreground">{{ __('docs/tabs.icons.inbox_content') }}</p></vibe:card></vibe:tabs.panel>
                <vibe:tabs.panel name="sent"><vibe:card variant="container"><p class="text-sm text-muted-foreground">{{ __('docs/tabs.icons.sent_content') }}</p></vibe:card></vibe:tabs.panel>
                <vibe:tabs.panel name="archive"><vibe:card variant="container"><p class="text-sm text-muted-foreground">{{ __('docs/tabs.icons.archive_content') }}</p></vibe:card></vibe:tabs.panel>
                <vibe:tabs.panel name="spam"><vibe:card variant="container"><p class="text-sm text-muted-foreground">{{ __('docs/tabs.icons.spam_content') }}</p></vibe:card></vibe:tabs.panel>
            </vibe:tabs>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Fitted --}}
<x-docs.ui.section
    id="fitted"
    :title="__('docs/tabs.fitted.title')"
    :description="__('docs/tabs.fitted.desc')"
    divider
>
    <vibe:preview :title="__('docs/tabs.fitted.preview_title')">
        <vibe:preview.code>
<\vibe:tabs default="daily">
    <\vibe:tabs.list :fitted="true">
        <\vibe:tabs.tab name="daily">{{ __('docs/tabs.fitted.tab_daily') }}</\vibe:tabs.tab>
        <\vibe:tabs.tab name="weekly">{{ __('docs/tabs.fitted.tab_weekly') }}</\vibe:tabs.tab>
        <\vibe:tabs.tab name="monthly">{{ __('docs/tabs.fitted.tab_monthly') }}</\vibe:tabs.tab>
        <\vibe:tabs.tab name="yearly">{{ __('docs/tabs.fitted.tab_yearly') }}</\vibe:tabs.tab>
    </\vibe:tabs.list>
</\vibe:tabs>
        </vibe:preview.code>

        <div class="w-full max-w-2xl">
            <vibe:tabs default="daily">
                <vibe:tabs.list :fitted="true">
                    <vibe:tabs.tab name="daily">{{ __('docs/tabs.fitted.tab_daily') }}</vibe:tabs.tab>
                    <vibe:tabs.tab name="weekly">{{ __('docs/tabs.fitted.tab_weekly') }}</vibe:tabs.tab>
                    <vibe:tabs.tab name="monthly">{{ __('docs/tabs.fitted.tab_monthly') }}</vibe:tabs.tab>
                    <vibe:tabs.tab name="yearly">{{ __('docs/tabs.fitted.tab_yearly') }}</vibe:tabs.tab>
                </vibe:tabs.list>
            </vibe:tabs>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Persist & URL Sync --}}
<x-docs.ui.section
    id="persistence"
    :title="__('docs/tabs.persist.title')"
    :description="__('docs/tabs.persist.desc')"
    divider
>
    <div class="space-y-4">
        <vibe:preview :title="__('docs/tabs.persist.preview_title')">
            <vibe:preview.code>
<\vibe:tabs id="demo-persist-tabs" default="step1" :persist="true">
    <\vibe:tabs.list>
        <\vibe:tabs.tab name="step1">Step 1</\vibe:tabs.tab>
        <\vibe:tabs.tab name="step2">Step 2</\vibe:tabs.tab>
        <\vibe:tabs.tab name="step3">Step 3</\vibe:tabs.tab>
    </\vibe:tabs.list>
</\vibe:tabs>
<\vibe:button
    variant="secondary"
    @click="localStorage.removeItem('vibe_tabs_demo-persist-tabs'); $vibe.toast.info('Saved tab state cleared.')"
>
    Reset Saved Tab
</\vibe:button>
            </vibe:preview.code>

            <div class="w-full max-w-xl space-y-4">
                <vibe:tabs id="demo-persist-tabs-live" default="step1" :persist="true">
                    <vibe:tabs.list>
                        <vibe:tabs.tab name="step1">{{ __('docs/tabs.persist.tab_step1') }}</vibe:tabs.tab>
                        <vibe:tabs.tab name="step2">{{ __('docs/tabs.persist.tab_step2') }}</vibe:tabs.tab>
                        <vibe:tabs.tab name="step3">{{ __('docs/tabs.persist.tab_step3') }}</vibe:tabs.tab>
                    </vibe:tabs.list>
                </vibe:tabs>
                <div class="flex justify-center">
                    <vibe:button
                        variant="secondary"
                        @click="localStorage.removeItem('vibe_tabs_demo-persist-tabs-live'); $vibe.toast.info({{ \Illuminate\Support\Js::from(__('docs/tabs.persist.reset_toast')) }})"
                    >
                        {{ __('docs/tabs.persist.reset_btn') }}
                    </vibe:button>
                </div>
            </div>
        </vibe:preview>

        <x-docs.ui.callout variant="info">
            {!! \App\Support\DocsText::inline(__('docs/tabs.persist.reload_tip')) !!}
        </x-docs.ui.callout>
    </div>
</x-docs.ui.section>

{{-- Livewire & Lazy --}}
<x-docs.ui.section
    id="livewire-lazy"
    :title="__('docs/tabs.livewire.title')"
    :description="__('docs/tabs.livewire.desc')"
    divider
>
    @php
        $livewireTabsCode = <<<'BLADE'
<vibe:tabs id="dashboard-tabs" default="overview" syncUrl="tab">
    <vibe:tabs.list>
        <vibe:tabs.tab name="overview">Overview</vibe:tabs.tab>
        <vibe:tabs.tab name="reports">Heavy Reports</vibe:tabs.tab>
    </vibe:tabs.list>
    <vibe:tabs.panel name="overview">...</vibe:tabs.panel>
    <vibe:tabs.panel name="reports" :lazy="true">
        <livewire:analytics-chart lazy />
    </vibe:tabs.panel>
</vibe:tabs>
BLADE;
    @endphp
    <vibe:highlight language="blade" :title="__('docs/tabs.livewire.blade_title')" :code="$livewireTabsCode" />
</x-docs.ui.section>

{{-- Custom Styling --}}
<x-docs.ui.section
    id="custom-styling"
    :title="__('docs/tabs.custom.title')"
    :description="__('docs/tabs.custom.desc')"
    divider
>
    <vibe:preview :title="__('docs/tabs.custom.preview_title')">
        <vibe:preview.code>
<\vibe:tabs default="all" variant="pill">
    <\vibe:tabs.list class="rounded-full bg-card/80 backdrop-blur-md border border-border p-1.5 shadow-sm">
        <\vibe:tabs.tab name="all" badge="38" class="rounded-full">All</\vibe:tabs.tab>
        <\vibe:tabs.tab name="active" badge="14" class="rounded-full">Active</\vibe:tabs.tab>
        <\vibe:tabs.tab name="done" badge="24" badgeVariant="success" class="rounded-full">Done</\vibe:tabs.tab>
    </\vibe:tabs.list>
    <\vibe:tabs.panel name="all"><\vibe:card variant="container"><p class="text-sm text-muted-foreground">Showing all 38 items.</p></\vibe:card></\vibe:tabs.panel>
    <\vibe:tabs.panel name="active"><\vibe:card variant="container"><p class="text-sm text-muted-foreground">Showing 14 active items.</p></\vibe:card></\vibe:tabs.panel>
    <\vibe:tabs.panel name="done"><\vibe:card variant="container"><p class="text-sm text-muted-foreground">Showing 24 completed items.</p></\vibe:card></\vibe:tabs.panel>
</\vibe:tabs>
        </vibe:preview.code>

        <div class="w-full max-w-xl flex flex-col items-center">
            <vibe:tabs default="all" variant="pill" class="w-full items-center">
                <vibe:tabs.list class="rounded-full bg-card/80 backdrop-blur-md border border-border p-1.5 shadow-sm">
                    <vibe:tabs.tab name="all" badge="38" class="rounded-full">{{ __('docs/tabs.custom.filter_all') }}</vibe:tabs.tab>
                    <vibe:tabs.tab name="active" badge="14" class="rounded-full">{{ __('docs/tabs.custom.filter_active') }}</vibe:tabs.tab>
                    <vibe:tabs.tab name="done" badge="24" badgeVariant="success" class="rounded-full">{{ __('docs/tabs.custom.filter_done') }}</vibe:tabs.tab>
                </vibe:tabs.list>
                <vibe:tabs.panel name="all"><vibe:card variant="container"><p class="text-sm text-muted-foreground">{{ __('docs/tabs.custom.filter_all_body') }}</p></vibe:card></vibe:tabs.panel>
                <vibe:tabs.panel name="active"><vibe:card variant="container"><p class="text-sm text-muted-foreground">{{ __('docs/tabs.custom.filter_active_body') }}</p></vibe:card></vibe:tabs.panel>
                <vibe:tabs.panel name="done"><vibe:card variant="container"><p class="text-sm text-muted-foreground">{{ __('docs/tabs.custom.filter_done_body') }}</p></vibe:card></vibe:tabs.panel>
            </vibe:tabs>
        </div>
    </vibe:preview>
</x-docs.ui.section>
