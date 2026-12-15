<x-docs.ui.page
    :title="__('docs/form.title')"
    :description="__('docs/form.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/form.title'), 'url' => route('docs.form.index')],
    ]"
    currentRoute="docs.form.index"
>
    <x-docs.ui.hero
        :badge="__('docs/form.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:form"
        :group="__('docs/form.group')"
        :title="__('docs/form.title')"
        :description="__('docs/form.description')"
        currentRoute="docs.form.index"
    />

    {{-- Live AJAX / Controller Alert Banner --}}
    <div x-data="{
        submittedData: {{ json_encode(session('submitted_data', null)) }},
        submittedAt: '{{ session('submitted_at', '') }}',
        init() {
            window.addEventListener('vibe-form-submitted', (e) => {
                const resData = e.detail?.data || {};
                this.submittedData = resData.submitted_data || resData;
                this.submittedAt = resData.submitted_at || new Date().toLocaleTimeString();
            });
        }
    }">
        <template x-if="submittedData">
            <div class="p-4 rounded-xl border border-success/30 bg-success/10 text-foreground flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-2xs">
                <div class="flex items-center gap-2.5">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-success/20 text-success">
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-semibold text-foreground">{{ __('docs/form.ajax_alert.success_title') }}</p>
                        <p class="text-[11px] text-muted-foreground">{{ __('docs/form.ajax_alert.time_prefix') }} <span class="font-mono" x-text="submittedAt"></span> • <span x-text="Object.keys(submittedData || {}).length"></span> {{ __('docs/form.ajax_alert.fields_suffix') }}</p>
                    </div>
                </div>
                <vibe:button @click="window.dispatchEvent(new CustomEvent('open-modal', { detail: 'form-test-submission-modal' }))" variant="secondary" class="shrink-0 text-xs">
                    {{ __('docs/form.ajax_alert.view_payload_btn') }}
                </vibe:button>
            </div>
        </template>
    </div>

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/form.hero_preview.title')">
        <vibe:preview.code>
<\vibe:form
    action="{{ route('docs.form.store') }}"
    method="POST"
    :status="true"
    onSuccess="$vibe.toast.success('Saved!')"
    class="space-y-4 max-w-md mx-auto"
>
    @@csrf
    <\vibe:input name="full_name" label="{{ __('docs/form.hero_preview.name_label') }}" placeholder="{{ __('docs/form.hero_preview.name_placeholder') }}" required />
    <\vibe:input type="email" name="email" label="{{ __('docs/form.hero_preview.email_label') }}" placeholder="{{ __('docs/form.hero_preview.email_placeholder') }}" required />
    <\vibe:button type="submit" variant="primary">{{ __('docs/form.hero_preview.submit_btn') }}</\vibe:button>
</\vibe:form>
        </vibe:preview.code>
        <div class="w-full max-w-md mx-auto p-4 sm:p-6">
            <vibe:form
                class="space-y-4"
                action="{{ route('docs.form.store') }}"
                method="POST"
                :status="true"
                onSuccess="$vibe.toast.success('Saved!')"
            >
                @csrf
                <vibe:input name="hero_name" :label="__('docs/form.hero_preview.name_label')" :placeholder="__('docs/form.hero_preview.name_placeholder')" required />
                <vibe:input type="email" name="hero_email" :label="__('docs/form.hero_preview.email_label')" :placeholder="__('docs/form.hero_preview.email_placeholder')" required />
                <vibe:button type="submit" variant="primary">{{ __('docs/form.hero_preview.submit_btn') }}</vibe:button>
            </vibe:form>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/form.installation.title')"
        :description="__('docs/form.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/form.installation.cli_title')"
            code="php artisan vibe:component form"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    @php
        $usageFormSnippet = <<<'BLADE'
<vibe:form action="/profile" method="POST" :status="true" onSuccess="$vibe.toast.success('Saved!')">
    @csrf
    <vibe:input name="name" label="Name" required />
    <vibe:button type="submit" variant="primary">Save</vibe:button>
</vibe:form>
BLADE;
    @endphp
    <x-docs.ui.section
        id="usage"
        :title="__('docs/form.usage.title')"
        :description="__('docs/form.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/form.usage.blade_title')" :code="$usageFormSnippet" />
    </x-docs.ui.section>

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/form.basic_usage.title')"
        :description="__('docs/form.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/form.basic_usage.preview_title')">
            <vibe:preview.code>
<\vibe:form class="space-y-4 max-w-lg mx-auto" action="{{ route('docs.form.store') }}" method="POST">
    @@csrf

    <\vibe:input name="full_name" label="{{ __('docs/form.basic_usage.name_label') }}" placeholder="{{ __('docs/form.basic_usage.name_placeholder') }}" required />

    <\vibe:input type="email" name="email" label="{{ __('docs/form.basic_usage.email_label') }}" placeholder="{{ __('docs/form.basic_usage.email_placeholder') }}" required />

    <\vibe:textarea name="message" label="{{ __('docs/form.basic_usage.message_label') }}" rows="3" placeholder="{{ __('docs/form.basic_usage.message_placeholder') }}" />

    <div class="pt-2">
        <\vibe:button type="submit" variant="primary" class="w-full sm:w-auto">
            {{ __('docs/form.basic_usage.submit_btn') }}
        </\vibe:button>
    </div>
</\vibe:form>
            </vibe:preview.code>
            <div class="w-full max-w-xl mx-auto p-4 sm:p-6">
                <vibe:form class="space-y-4" action="{{ route('docs.form.store') }}" method="POST">
                    @csrf
                    <vibe:input name="demo_full_name" :label="__('docs/form.basic_usage.name_label')" :placeholder="__('docs/form.basic_usage.name_placeholder')" />

                    <vibe:input type="email" name="demo_email" :label="__('docs/form.basic_usage.email_label')" :placeholder="__('docs/form.basic_usage.email_placeholder')" />

                    <vibe:textarea name="demo_message" :label="__('docs/form.basic_usage.message_label')" rows="3" :placeholder="__('docs/form.basic_usage.message_placeholder')" />

                    <div class="pt-2 flex items-center justify-end">
                        <vibe:button type="submit" variant="primary">
                            {{ __('docs/form.basic_usage.submit_btn') }}
                        </vibe:button>
                    </div>
                </vibe:form>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Session Storage (storageType="session") --}}
    <x-docs.ui.section
        id="penyimpanan-session-storage"
        :title="__('docs/form.session_storage.title')"
        :description="__('docs/form.session_storage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/form.session_storage.preview_title')">
            <vibe:preview.code>
<\vibe:form id="checkout-session-form" :save-to-storage="true" storage-type="session" class="space-y-4">
    <\vibe:input name="card_holder" label="{{ __('docs/form.session_storage.card_holder') }}" placeholder="Alex Morgan" />

    <\vibe:input name="card_number" label="{{ __('docs/form.session_storage.card_number') }}" placeholder="TX-2026-9812-4410" />

    <\vibe:textarea name="notes" label="{{ __('docs/form.session_storage.notes') }}" rows="2" placeholder="{{ __('docs/form.session_storage.notes_placeholder') }}" />

    <div class="flex items-center gap-2 pt-2">
        <\vibe:button type="submit" variant="primary">
            {{ __('docs/form.session_storage.submit_btn') }}
        </\vibe:button>
        <\vibe:button type="reset" variant="secondary">
            {{ __('docs/form.session_storage.clear_btn') }}
        </\vibe:button>
    </div>
</\vibe:form>
            </vibe:preview.code>
            <div class="w-full max-w-xl mx-auto p-4 sm:p-6 space-y-4">
                <x-docs.ui.callout variant="info" :title="__('docs/form.session_storage.badge')">
                    {!! \App\Support\DocsText::inline(__('docs/form.session_storage.hint')) !!}
                </x-docs.ui.callout>

                <vibe:form id="demo-checkout-session-form" :save-to-storage="true" storage-type="session" action="{{ route('docs.form.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <vibe:input name="demo_card_holder" :label="__('docs/form.session_storage.card_holder')" placeholder="Alex Morgan" />

                    <vibe:input name="demo_card_number" :label="__('docs/form.session_storage.card_number')" placeholder="TX-2026-9812-4410" />

                    <vibe:textarea name="demo_checkout_notes" :label="__('docs/form.session_storage.notes')" rows="2" :placeholder="__('docs/form.session_storage.notes_placeholder')" />

                    <div class="flex items-center gap-2 pt-2">
                        <vibe:button type="submit" variant="primary">
                            {{ __('docs/form.session_storage.submit_btn') }}
                        </vibe:button>
                        <vibe:button type="reset" variant="secondary">
                            {{ __('docs/form.session_storage.clear_btn') }}
                        </vibe:button>
                    </div>
                </vibe:form>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Local Storage (storageType="local") --}}
    <x-docs.ui.section
        id="penyimpanan-local-storage"
        :title="__('docs/form.local_storage.title')"
        :description="__('docs/form.local_storage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/form.local_storage.preview_title')">
            <vibe:preview.code>
<\vibe:form id="article-draft-form" :save-to-storage="true" storage-type="local" :expire-hours="48" class="space-y-4">
    <\vibe:input name="article_title" label="{{ __('docs/form.local_storage.article_title') }}" placeholder="{{ __('docs/form.local_storage.article_placeholder') }}" />

    <\vibe:textarea name="content" label="{{ __('docs/form.local_storage.content_label') }}" rows="3" placeholder="{{ __('docs/form.local_storage.content_placeholder') }}" />

    <div class="flex items-center gap-2 pt-2">
        <\vibe:button type="submit" variant="primary">
            {{ __('docs/form.local_storage.submit_btn') }}
        </\vibe:button>
        <\vibe:button type="reset" variant="secondary">
            {{ __('docs/form.local_storage.reset_btn') }}
        </\vibe:button>
    </div>
</\vibe:form>
            </vibe:preview.code>
            <div class="w-full max-w-xl mx-auto p-4 sm:p-6 space-y-4">
                <vibe:card class="p-3 text-xs text-muted-foreground flex items-center gap-2">
                    <span class="size-2 rounded-full bg-success"></span>
                    <span>{!! \App\Support\DocsText::inline(__('docs/form.local_storage.hint')) !!}</span>
                </vibe:card>

                <vibe:form id="demo-article-draft-form" :save-to-storage="true" storage-type="local" :expire-hours="48" action="{{ route('docs.form.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <vibe:input name="demo_article_title" :label="__('docs/form.local_storage.article_title')" :placeholder="__('docs/form.local_storage.article_placeholder')" />

                    <vibe:textarea name="demo_article_content" :label="__('docs/form.local_storage.content_label')" rows="3" :placeholder="__('docs/form.local_storage.content_placeholder')" />

                    <div class="flex items-center gap-2 pt-2">
                        <vibe:button type="submit" variant="primary">
                            {{ __('docs/form.local_storage.submit_btn') }}
                        </vibe:button>
                        <vibe:button type="reset" variant="secondary">
                            {{ __('docs/form.local_storage.reset_btn') }}
                        </vibe:button>
                    </div>
                </vibe:form>
            </div>
        </vibe:preview>

        <x-docs.ui.callout variant="warning" :title="__('docs/form.local_storage.security_title')">
            <div class="space-y-2 text-xs">
                <p>{!! \App\Support\DocsText::inline(__('docs/form.local_storage.security_desc')) !!}</p>
                <ul class="space-y-1 list-disc list-inside">
                    <li>{!! \App\Support\DocsText::inline(__('docs/form.local_storage.security_points.sensitive')) !!}</li>
                    <li>{!! \App\Support\DocsText::inline(__('docs/form.local_storage.security_points.shared_device')) !!}</li>
                    <li>{!! \App\Support\DocsText::inline(__('docs/form.local_storage.security_points.alternative')) !!}</li>
                </ul>
            </div>
        </x-docs.ui.callout>
    </x-docs.ui.section>

    {{-- 4. Multi-Column Grid Layout --}}
    <x-docs.ui.section
        id="tata-letak-grid"
        :title="__('docs/form.grid_layout.title')"
        :description="__('docs/form.grid_layout.desc')"
        divider
    >
        <vibe:preview :title="__('docs/form.grid_layout.preview_title')">
            <vibe:preview.code>
<\vibe:form class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <\vibe:input name="first_name" label="{{ __('docs/form.grid_layout.first_name') }}" placeholder="Alex" />

    <\vibe:input name="last_name" label="{{ __('docs/form.grid_layout.last_name') }}" placeholder="Morgan" />

    <\vibe:input type="tel" name="phone" label="{{ __('docs/form.grid_layout.phone') }}" placeholder="+62 812 3456 7890" />

    <\vibe:input name="role" label="{{ __('docs/form.grid_layout.role') }}" placeholder="Frontend Engineer" />

    <div class="col-span-1 md:col-span-2">
        <\vibe:textarea name="address" label="{{ __('docs/form.grid_layout.address') }}" rows="2" placeholder="{{ __('docs/form.grid_layout.address_placeholder') }}" />
    </div>

    <div class="col-span-1 md:col-span-2 flex items-center justify-end gap-3 pt-2">
        <\vibe:button type="reset" variant="secondary">{{ __('docs/form.grid_layout.cancel_btn') }}</\vibe:button>
        <\vibe:button type="submit" variant="primary">{{ __('docs/form.grid_layout.save_btn') }}</\vibe:button>
    </div>
</\vibe:form>
            </vibe:preview.code>
            <div class="w-full max-w-3xl mx-auto p-4 sm:p-6">
                <vibe:form class="grid grid-cols-1 md:grid-cols-2 gap-4" action="{{ route('docs.form.store') }}" method="POST">
                    @csrf
                    <vibe:input name="demo_first_name" :label="__('docs/form.grid_layout.first_name')" placeholder="Alex" />

                    <vibe:input name="demo_last_name" :label="__('docs/form.grid_layout.last_name')" placeholder="Morgan" />

                    <vibe:input type="tel" name="demo_phone" :label="__('docs/form.grid_layout.phone')" placeholder="+62 812 3456 7890" />

                    <vibe:input name="demo_role" :label="__('docs/form.grid_layout.role')" placeholder="Frontend Engineer" />

                    <div class="col-span-1 md:col-span-2">
                        <vibe:textarea name="demo_address" :label="__('docs/form.grid_layout.address')" rows="2" :placeholder="__('docs/form.grid_layout.address_placeholder')" />
                    </div>

                    <div class="col-span-1 md:col-span-2 flex items-center justify-end gap-3 pt-2">
                        <vibe:button type="reset" variant="secondary">{{ __('docs/form.grid_layout.cancel_btn') }}</vibe:button>
                        <vibe:button type="submit" variant="primary">{{ __('docs/form.grid_layout.save_btn') }}</vibe:button>
                    </div>
                </vibe:form>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Card Form Layout --}}
    <x-docs.ui.section
        id="form-dalam-card"
        :title="__('docs/form.card_form.title')"
        :description="__('docs/form.card_form.desc')"
        divider
    >
        <vibe:preview :title="__('docs/form.card_form.preview_title')">
            <vibe:preview.code>
<\vibe:card class="max-w-xl mx-auto">
    <\vibe:form action="{{ route('docs.form.store') }}" method="POST">
        @@csrf
        <\vibe:card.header>
            <\vibe:card.title tag="p">{{ __('docs/form.card_form.card_title') }}</\vibe:card.title>
            <\vibe:card.description>{{ __('docs/form.card_form.card_desc') }}</\vibe:card.description>
        </\vibe:card.header>

        <\vibe:card.content class="space-y-4">
            <\vibe:input name="username" label="{{ __('docs/form.card_form.username') }}" placeholder="alexmorgan" value="alexmorgan" />
            <\vibe:textarea name="bio" label="{{ __('docs/form.card_form.bio') }}" rows="3" placeholder="{{ __('docs/form.card_form.bio_placeholder') }}" />
        </\vibe:card.content>

        <\vibe:card.footer class="flex justify-end gap-2">
            <\vibe:button type="reset" variant="secondary">{{ __('docs/form.card_form.cancel_btn') }}</\vibe:button>
            <\vibe:button type="submit" variant="primary">{{ __('docs/form.card_form.save_changes') }}</\vibe:button>
        </\vibe:card.footer>
    </\vibe:form>
</\vibe:card>
            </vibe:preview.code>
            <div class="w-full max-w-xl mx-auto p-4 sm:p-6">
                <vibe:card>
                    <vibe:form id="demo-card-form" action="{{ route('docs.form.store') }}" method="POST">
                        @csrf
                        <vibe:card.header>
                            <vibe:card.title tag="p">{{ __('docs/form.card_form.card_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/form.card_form.card_desc') }}</vibe:card.description>
                        </vibe:card.header>

                        <vibe:card.content class="space-y-4">
                            <vibe:input name="demo_username" :label="__('docs/form.card_form.username')" placeholder="alexmorgan" value="alexmorgan" />
                            <vibe:textarea name="demo_bio" :label="__('docs/form.card_form.bio')" rows="3" :placeholder="__('docs/form.card_form.bio_placeholder')" />
                        </vibe:card.content>

                        <vibe:card.footer class="flex justify-end gap-2">
                            <vibe:button type="reset" variant="secondary">{{ __('docs/form.card_form.cancel_btn') }}</vibe:button>
                            <vibe:button type="submit" variant="primary">{{ __('docs/form.card_form.save_changes') }}</vibe:button>
                        </vibe:card.footer>
                    </vibe:form>
                </vibe:card>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5b. All Vibe Components in Form (Complete Server Payload) --}}
    @php
        $allInputsSnippet = <<<'BLADE'
<vibe:form action="{{ route('docs.form.store') }}" method="POST" class="space-y-4">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <vibe:input name="showcase_full_name" label="Full Name (Input)" value="Alex Morgan" required />
        <vibe:input.phone name="showcase_phone" label="Phone Number" value="+62 812-3456-7890" />
        <vibe:input.currency name="showcase_budget" label="Project Budget" prefix="Rp" value="12500000" />
        <vibe:input.number name="showcase_seats" label="Team Seats" value="15" :min="1" :max="500" />
        <vibe:input.quantity name="showcase_quantity" label="License Quantity" :value="3" :min="1" :max="99" />
        <vibe:input.generate name="showcase_code" label="Access Code" generator="random" value="VIBE-2026" />
        <vibe:input.otp name="showcase_otp" label="Verification OTP" :length="6" />
        <vibe:input.multiple name="showcase_tags" label="Tech Stack Tags" post-format="array" :value="['Laravel', 'Alpine', 'Tailwind']" />
        <div class="md:col-span-2">
            <vibe:textarea name="showcase_summary" label="Project Summary" rows="2" value="Complete Blade form payload test." />
        </div>
        <div class="md:col-span-2">
            <vibe:textarea.prompt name="showcase_prompt" label="AI Prompt Composer" rows="2" placeholder="Ask AI to summarize payload..." />
        </div>
    </div>
    <div class="flex items-center justify-end gap-2 pt-2">
        <vibe:button type="reset" variant="secondary">Reset</vibe:button>
        <vibe:button type="submit" variant="primary">Submit & Inspect Server Data</vibe:button>
    </div>
</vibe:form>
BLADE;

        $allSelectionSnippet = <<<'BLADE'
<vibe:form action="{{ route('docs.form.store') }}" method="POST" class="space-y-4">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <vibe:select name="showcase_department" label="Department (Select)" value="engineering" :options="['engineering' => 'Engineering', 'design' => 'Product Design', 'ops' => 'Operations']" />
        <vibe:select name="showcase_skills" label="Skills (Multi Select)" multiple :value="['laravel', 'tailwind']" :options="['laravel' => 'Laravel', 'livewire' => 'Livewire', 'react' => 'React', 'tailwind' => 'Tailwind CSS']" />
        <vibe:select.remote name="showcase_assignee_id" label="Assignee (Select Remote API)" :api="route('docs.select.api')" value="13" initial-label="Alanna Schimmel" keyboard clearable />
        <vibe:date-time name="showcase_launch_date" label="Launch Date (DateTime)" value="2026-12-20" />
        <div class="md:col-span-2">
            <vibe:date-time type="range" start-name="showcase_sprint_start" end-name="showcase_sprint_end" label="Sprint Window (DateTime Range)" />
        </div>
        <vibe:checkbox.group label="Notification Channels" orientation="horizontal">
            <vibe:checkbox name="showcase_channels[]" value="email" label="Email" checked />
            <vibe:checkbox name="showcase_channels[]" value="slack" label="Slack" checked />
            <vibe:checkbox name="showcase_channels[]" value="webhook" label="Webhook" />
        </vibe:checkbox.group>
        <vibe:radio.group name="showcase_priority" label="Priority Level" orientation="horizontal">
            <vibe:radio name="showcase_priority" value="low" label="Low" />
            <vibe:radio name="showcase_priority" value="medium" label="Medium" />
            <vibe:radio name="showcase_priority" value="high" label="High" checked />
        </vibe:radio.group>
        <vibe:switch name="showcase_publish_now" value="1" label="Publish Immediately" :checked="true" />
        <vibe:range name="showcase_confidence" label="Confidence Score" :min="0" :max="100" :step="5" :value="80" :show-value="true" value-suffix="%" />
    </div>
    <div class="flex items-center justify-end gap-2 pt-2">
        <vibe:button type="reset" variant="secondary">Reset</vibe:button>
        <vibe:button type="submit" variant="primary">Submit & Inspect Server Data</vibe:button>
    </div>
</vibe:form>
BLADE;

        $allRichMediaSnippet = <<<'BLADE'
<vibe:form action="{{ route('docs.form.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <vibe:input.file name="showcase_cover" label="Cover Image (Input File)" accept="image/*" />
        <vibe:filepond name="showcase_attachment" label="Supporting Document (Filepond)" max-file-size="5MB" />
    </div>
    <vibe:editor name="showcase_article_html" label="Rich Content (Editor)" :height="220" value="<p>Formatted <strong>HTML content</strong> posted to Laravel.</p>" />
    <vibe:dynamic-form name="showcase_members" label="Project Milestones (Dynamic Form)" min="1" max="4" variant="card" :allow-reorder="true" :allow-duplicate="true">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <vibe:input name="member_name" label="Member Name" placeholder="Alex Morgan" />
            <vibe:select name="role" label="Role" :options="['lead' => 'Lead', 'dev' => 'Developer', 'qa' => 'QA']" />
            <vibe:select.remote name="supervisor_id" label="Supervisor" :api="route('docs.select.api')" keyboard clearable />
        </div>
    </vibe:dynamic-form>
    <div class="flex items-center justify-end gap-2 pt-2">
        <vibe:button type="reset" variant="secondary">Reset</vibe:button>
        <vibe:button type="submit" variant="primary">Submit & Inspect Server Data</vibe:button>
    </div>
</vibe:form>
BLADE;

        $modalSheetSnippet = <<<'BLADE'
<vibe:button variant="primary" @click="$vibe.modal('demo-integration-modal').open()">
    Open Modal Form
</vibe:button>
<vibe:button variant="secondary" @click="$vibe.sheet('demo-integration-sheet').open()">
    Open Sheet Form
</vibe:button>

<vibe:modal id="demo-integration-modal" maxWidth="md">
    <vibe:form id="demo-integration-modal-form" :save-to-storage="true" action="{{ route('docs.form.store') }}" method="POST" onSuccess="$vibe.modal('demo-integration-modal').close()">
        @csrf
        <vibe:modal.header>Create Workspace</vibe:modal.header>
        <vibe:modal.content class="space-y-4">
            <vibe:input name="modal_workspace" label="Workspace Name" value="Core Infrastructure" required />
            <vibe:select name="modal_region" label="Region" value="sg" :options="['sg' => 'Singapore', 'id' => 'Jakarta', 'us' => 'US East']" />
        </vibe:modal.content>
        <vibe:modal.footer>
            <vibe:button type="submit" variant="primary">Save & Inspect Server Data</vibe:button>
        </vibe:modal.footer>
    </vibe:form>
</vibe:modal>
BLADE;
    @endphp
    <x-docs.ui.section
        id="komponen-form-vibe"
        :title="__('docs/form.all_components.title')"
        :description="__('docs/form.all_components.desc')"
        divider
    >
        <div class="space-y-6">
            <vibe:preview :title="__('docs/form.all_components.inputs_preview')" :code="$allInputsSnippet" :center="false">
                <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-3xl mx-auto p-2 sm:p-4 space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <vibe:input name="showcase_full_name" label="Full Name (Input)" value="Alex Morgan" required />
                        <vibe:input.phone name="showcase_phone" label="Phone Number (Input Phone)" value="+62 812-3456-7890" />
                        <vibe:input.currency name="showcase_budget" label="Project Budget (Input Currency)" prefix="Rp" value="12500000" />
                        <vibe:input.number name="showcase_seats" label="Team Seats (Input Number)" value="15" :min="1" :max="500" />
                        <vibe:input.quantity name="showcase_quantity" label="License Quantity (Input Quantity)" :value="3" :min="1" :max="99" />
                        <vibe:input.generate name="showcase_code" label="Access Code (Input Generate)" generator="random" value="VIBE-2026" />
                        <vibe:input.otp name="showcase_otp" label="Verification OTP (Input OTP)" :length="6" value="482910" />
                        <vibe:input.multiple name="showcase_tags" label="Tech Stack Tags (Input Multiple)" post-format="array" :value="['Laravel', 'Alpine', 'Tailwind']" />
                        <div class="md:col-span-2">
                            <vibe:textarea name="showcase_summary" label="Project Summary (Textarea)" rows="2" value="Complete Vibe UI Blade form payload submission test." />
                        </div>
                        <div class="md:col-span-2">
                            <vibe:textarea.prompt name="showcase_prompt" label="AI Prompt Composer (Textarea Prompt)" rows="2" placeholder="Ask AI to summarize payload..." value="Summarize all submitted fields concisely." />
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-2">
                        <vibe:button type="reset" variant="secondary">{{ __('docs/form.all_components.reset_btn') }}</vibe:button>
                        <vibe:button type="submit" variant="primary">{{ __('docs/form.all_components.submit_btn') }}</vibe:button>
                    </div>
                </vibe:form>
            </vibe:preview>

            <vibe:preview :title="__('docs/form.all_components.selection_preview')" :code="$allSelectionSnippet" :center="false">
                <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-3xl mx-auto p-2 sm:p-4 space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <vibe:select
                            name="showcase_department"
                            label="Department (Select)"
                            value="engineering"
                            :options="['engineering' => 'Engineering', 'design' => 'Product Design', 'ops' => 'Operations']"
                        />
                        <vibe:select
                            name="showcase_skills"
                            label="Skills (Multi Select)"
                            multiple
                            :value="['laravel', 'tailwind']"
                            :options="['laravel' => 'Laravel', 'livewire' => 'Livewire', 'react' => 'React', 'tailwind' => 'Tailwind CSS']"
                        />
                        <vibe:select.remote
                            name="showcase_assignee_id"
                            label="Assignee (Select Remote API)"
                            placeholder="Search user from server..."
                            :api="route('docs.select.api')"
                            value="13"
                            initial-label="Alanna Schimmel"
                            keyboard
                            clearable
                        />
                        <vibe:date-time
                            name="showcase_launch_date"
                            label="Launch Date (DateTime)"
                            value="2026-12-20"
                        />
                        <div class="md:col-span-2">
                            <vibe:date-time
                                type="range"
                                start-name="showcase_sprint_start"
                                end-name="showcase_sprint_end"
                                label="Sprint Window (DateTime Range)"
                                :value="['2026-12-16', '2026-12-23']"
                            />
                        </div>
                        <vibe:checkbox.group label="Notification Channels (Checkbox Group)" orientation="horizontal">
                            <vibe:checkbox name="showcase_channels[]" value="email" label="Email" checked />
                            <vibe:checkbox name="showcase_channels[]" value="slack" label="Slack" checked />
                            <vibe:checkbox name="showcase_channels[]" value="webhook" label="Webhook" />
                        </vibe:checkbox.group>
                        <vibe:radio.group name="showcase_priority" label="Priority Level (Radio Group)" orientation="horizontal">
                            <vibe:radio name="showcase_priority" value="low" label="Low" />
                            <vibe:radio name="showcase_priority" value="medium" label="Medium" />
                            <vibe:radio name="showcase_priority" value="high" label="High" checked />
                        </vibe:radio.group>
                        <div class="flex items-center pt-1">
                            <vibe:switch
                                name="showcase_publish_now"
                                value="1"
                                label="Publish Immediately (Switch)"
                                description="Make this release visible right after server confirmation."
                                :checked="true"
                            />
                        </div>
                        <vibe:range
                            name="showcase_confidence"
                            label="Confidence Score (Range)"
                            :min="0"
                            :max="100"
                            :step="5"
                            :value="80"
                            :show-value="true"
                            value-suffix="%"
                        />
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-2">
                        <vibe:button type="reset" variant="secondary">{{ __('docs/form.all_components.reset_btn') }}</vibe:button>
                        <vibe:button type="submit" variant="primary">{{ __('docs/form.all_components.submit_btn') }}</vibe:button>
                    </div>
                </vibe:form>
            </vibe:preview>

            <vibe:preview :title="__('docs/form.all_components.rich_media_preview')" :code="$allRichMediaSnippet" :center="false">
                <vibe:form action="{{ route('docs.form.store') }}" method="POST" enctype="multipart/form-data" class="w-full max-w-3xl mx-auto p-2 sm:p-4 space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <vibe:input.file name="showcase_cover" label="Cover Image (Input File)" accept="image/*" />
                        <vibe:filepond name="showcase_attachment" label="Supporting Document (Filepond)" max-file-size="5MB" />
                    </div>

                    <vibe:editor
                        name="showcase_article_html"
                        label="Rich Content (Editor)"
                        :height="220"
                        value="<p>Formatted <strong>HTML content</strong> posted directly to Laravel <code>FormController::store</code>.</p>"
                    />

                    <vibe:dynamic-form
                        name="showcase_members"
                        label="Project Milestones & Team (Dynamic Form)"
                        min="1"
                        max="4"
                        variant="card"
                        :allow-reorder="true"
                        :allow-duplicate="true"
                    >
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <vibe:input name="member_name" label="Member Name" placeholder="Alex Morgan" value="Alex Morgan" />
                            <vibe:select
                                name="role"
                                label="Role"
                                value="lead"
                                :options="['lead' => 'Project Lead', 'dev' => 'Developer', 'qa' => 'QA Engineer']"
                            />
                            <vibe:select.remote
                                name="supervisor_id"
                                label="Supervisor (Remote)"
                                placeholder="Search supervisor..."
                                :api="route('docs.select.api')"
                                keyboard
                                clearable
                            />
                        </div>
                    </vibe:dynamic-form>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <vibe:button type="reset" variant="secondary">{{ __('docs/form.all_components.reset_btn') }}</vibe:button>
                        <vibe:button type="submit" variant="primary">{{ __('docs/form.all_components.submit_btn') }}</vibe:button>
                    </div>
                </vibe:form>
            </vibe:preview>
        </div>
    </x-docs.ui.section>

    {{-- 6. Modal & Sheet Awareness --}}
    <x-docs.ui.section
        id="integrasi-modal-sheet"
        :title="__('docs/form.modal_sheet.title')"
        :description="__('docs/form.modal_sheet.desc')"
        divider
    >
        <vibe:preview :title="__('docs/form.modal_sheet.preview_title')" :code="$modalSheetSnippet">
            <div class="flex flex-wrap items-center justify-center gap-3 p-4">
                <vibe:button type="button" variant="primary" @click="$vibe.modal('demo-integration-modal').open()">
                    {{ __('docs/form.modal_sheet.open_modal_btn') }}
                </vibe:button>
                <vibe:button type="button" variant="secondary" @click="$vibe.sheet('demo-integration-sheet').open()">
                    {{ __('docs/form.modal_sheet.open_sheet_btn') }}
                </vibe:button>

                <vibe:modal id="demo-integration-modal" maxWidth="md">
                    <vibe:form id="demo-integration-modal-form" :save-to-storage="true" action="{{ route('docs.form.store') }}" method="POST" onSuccess="$vibe.modal('demo-integration-modal').close()">
                        @csrf
                        <vibe:modal.header>{{ __('docs/form.modal_sheet.modal_title') }}</vibe:modal.header>
                        <vibe:modal.content class="space-y-4">
                            <vibe:input name="modal_workspace" label="Workspace Name" value="Core Infrastructure" required />
                            <vibe:select
                                name="modal_region"
                                label="Region"
                                value="sg"
                                :options="['sg' => 'Singapore', 'id' => 'Jakarta', 'us' => 'US East']"
                            />
                        </vibe:modal.content>
                        <vibe:modal.footer class="justify-end gap-2">
                            <vibe:button type="button" variant="secondary" @click="$vibe.modal('demo-integration-modal').close()">
                                {{ __('docs/form.card_form.cancel_btn') }}
                            </vibe:button>
                            <vibe:button type="submit" variant="primary">
                                {{ __('docs/form.modal_sheet.modal_submit_btn') }}
                            </vibe:button>
                        </vibe:modal.footer>
                    </vibe:form>
                </vibe:modal>

                <vibe:sheet id="demo-integration-sheet" class="panel-sheet" position="right" layout="fixed" behavior="collapsible" defaultState="collapsed" :closeOnOutsideClick="true" :defaultSize="400">
                    <vibe:form id="demo-integration-sheet-form" :save-to-storage="true" action="{{ route('docs.form.store') }}" method="POST" onSuccess="$vibe.sheet('demo-integration-sheet').close()">
                        @csrf
                        <vibe:sheet.header>
                            <p class="font-semibold text-foreground">{{ __('docs/form.modal_sheet.sheet_title') }}</p>
                        </vibe:sheet.header>
                        <vibe:sheet.content class="space-y-3">
                            <vibe:input name="sheet_topic" label="Topic" value="Release Sign-off" required />
                            <vibe:textarea name="sheet_notes" label="Notes" rows="3" value="Ready for production deployment." />
                        </vibe:sheet.content>
                        <vibe:sheet.footer>
                            <vibe:button type="submit" variant="primary" class="w-full">{{ __('docs/form.modal_sheet.sheet_submit_btn') }}</vibe:button>
                        </vibe:sheet.footer>
                    </vibe:form>
                </vibe:sheet>
            </div>
        </vibe:preview>

        <vibe:card class="space-y-3">
            <div class="flex items-center gap-3">
                <span class="flex size-9 items-center justify-center rounded-lg bg-primary/10 text-primary">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-semibold text-foreground">{{ __('docs/form.modal_sheet.card_title') }}</p>
                    <p class="text-xs text-muted-foreground">{{ __('docs/form.modal_sheet.card_subtitle') }}</p>
                </div>
            </div>
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! \App\Support\DocsText::inline(__('docs/form.modal_sheet.card_desc')) !!}
            </p>
        </vibe:card>
    </x-docs.ui.section>

    {{-- 7. Status & Notification --}}
    <x-docs.ui.section
        id="notifikasi-status"
        :title="__('docs/form.notifications.title')"
        :description="__('docs/form.notifications.desc')"
        divider
    >
        <vibe:preview :title="__('docs/form.notifications.toast_preview')">
            <vibe:preview.code>
<\vibe:form class="space-y-4 max-w-md mx-auto" action="{{ route('docs.form.store') }}" method="POST" :status="true"
    onSuccess="$vibe.toast.success('Data berhasil disimpan!')"
>
    @@csrf
    <\vibe:input name="name" label="Full Name" placeholder="Enter your name" required />
    <\vibe:input type="email" name="email" label="Email" placeholder="Enter your email" required />
    <\vibe:button type="submit" variant="primary">Submit</\vibe:button>
</\vibe:form>
            </vibe:preview.code>
            <div class="w-full max-w-md mx-auto p-4 sm:p-6">
                <vibe:form class="space-y-4" action="{{ route('docs.form.store') }}" method="POST" :status="true"
                    onSuccess="$vibe.toast.success('Data berhasil disimpan!')"
                >
                    @csrf
                    <vibe:input name="demo_status_name" label="Full Name" placeholder="Enter your name" />
                    <vibe:input type="email" name="demo_status_email" label="Email" placeholder="Enter your email" />
                    <vibe:button type="submit" variant="primary">Submit</vibe:button>
                </vibe:form>
            </div>
        </vibe:preview>

        <vibe:preview :title="__('docs/form.notifications.alert_preview')">
            <vibe:preview.code>
<\vibe:form class="space-y-4 max-w-md mx-auto" action="{{ route('docs.form.store') }}" method="POST" status="alert"
    onSuccess="$vibe.alert.success('Data berhasil disimpan!')"
>
    @@csrf
    <\vibe:input name="name" label="Full Name" placeholder="Enter your name" required />
    <\vibe:button type="submit" variant="primary">Submit</\vibe:button>
</\vibe:form>
            </vibe:preview.code>
            <div class="w-full max-w-md mx-auto p-4 sm:p-6">
                <vibe:form class="space-y-4" action="{{ route('docs.form.store') }}" method="POST" status="alert"
                    onSuccess="$vibe.alert.success('Data berhasil disimpan!')"
                >
                    @csrf
                    <vibe:input name="demo_alert_name" label="Full Name" placeholder="Enter your name" />
                    <vibe:button type="submit" variant="primary">Submit</vibe:button>
                </vibe:form>
            </div>
        </vibe:preview>

        <div class="space-y-3 pt-2">
            <div>
                <h3 id="error-parsing" class="text-base font-semibold text-foreground">{{ __('docs/form.notifications.error_parsing_title') }}</h3>
                <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/form.notifications.error_parsing_desc') }}</p>
            </div>
            <x-docs.ui.props-table
                mode="events"
                :headers="[__('docs/form.notifications.columns.status'), __('docs/form.notifications.columns.title'), __('docs/form.notifications.columns.message')]"
                :items="__('docs/form.notifications.rows')"
            />
        </div>
    </x-docs.ui.section>

    {{-- 8. Post-Submit Actions --}}
    <x-docs.ui.section
        id="aksi-pasca-submit"
        :title="__('docs/form.post_submit.title')"
        :description="__('docs/form.post_submit.desc')"
        divider
    >
        <vibe:preview :title="__('docs/form.post_submit.preview_sheet')">
            <vibe:preview.code>
<\vibe:button variant="primary" @click="$vibe.sheet('demo-form-sheet').open()">
    {{ __('docs/form.post_submit.sheet_btn') }}
</\vibe:button>

<\vibe:sheet id="demo-form-sheet" class="panel-sheet" position="right" layout="fixed" behavior="collapsible" defaultState="collapsed" :closeOnOutsideClick="true" :defaultSize="400">
    <\vibe:form
        action="{{ route('docs.form.store') }}"
        method="POST"
        :status="true"
        onSuccess="$vibe.sheet('demo-form-sheet').close(); $vibe.toast.success('Saved!')"
    >
        @@csrf
        <\vibe:sheet.header>
            <p class="font-semibold text-foreground">{{ __('docs/form.post_submit.sheet_title') }}</p>
        </\vibe:sheet.header>
        <\vibe:sheet.content class="space-y-3">
            <\vibe:input name="sheet_name" label="Name" placeholder="Enter your name" />
            <\vibe:input type="email" name="sheet_email" label="Email" placeholder="Enter your email" />
        </\vibe:sheet.content>
        <\vibe:sheet.footer>
            <\vibe:button type="submit" variant="primary" class="w-full">{{ __('docs/form.post_submit.sheet_save') }}</\vibe:button>
        </\vibe:sheet.footer>
    </\vibe:form>
</\vibe:sheet>
            </vibe:preview.code>
            <div class="p-4 flex justify-center">
                <vibe:button variant="primary" @click="$vibe.sheet('demo-form-sheet').open()">{{ __('docs/form.post_submit.sheet_btn') }}</vibe:button>
                <vibe:sheet id="demo-form-sheet" class="panel-sheet" position="right" layout="fixed" behavior="collapsible" defaultState="collapsed" :closeOnOutsideClick="true" :defaultSize="400">
                    <vibe:form action="{{ route('docs.form.store') }}" method="POST" :status="true" onSuccess="$vibe.sheet('demo-form-sheet').close(); $vibe.toast.success('Data berhasil disimpan!')">
                        @csrf
                        <vibe:sheet.header>
                            <p class="font-semibold text-foreground">{{ __('docs/form.post_submit.sheet_title') }}</p>
                        </vibe:sheet.header>
                        <vibe:sheet.content class="space-y-3">
                            <vibe:input name="demo_sheet_name" label="Name" placeholder="Enter your name" />
                            <vibe:input type="email" name="demo_sheet_email" label="Email" placeholder="Enter your email" />
                        </vibe:sheet.content>
                        <vibe:sheet.footer>
                            <vibe:button type="submit" variant="primary" class="w-full">{{ __('docs/form.post_submit.sheet_save') }}</vibe:button>
                        </vibe:sheet.footer>
                    </vibe:form>
                </vibe:sheet>
            </div>
        </vibe:preview>

        <vibe:preview :title="__('docs/form.post_submit.preview_reset')">
            <vibe:preview.code>
<\vibe:form
    class="space-y-4 max-w-md mx-auto"
    action="{{ route('docs.form.store') }}"
    method="POST"
    :status="true"
    onSuccess="$el.reset(); $vibe.toast.success('Sent!')"
>
    @@csrf
    <\vibe:input name="sender_name" label="Sender Name" placeholder="Enter your name..." required />
    <\vibe:input name="quick_message" label="Quick Message" placeholder="Type a message..." required />
    <\vibe:button type="submit" variant="primary">Send & Reset</\vibe:button>
</\vibe:form>
            </vibe:preview.code>
            <div class="w-full max-w-md mx-auto p-4 sm:p-6 space-y-3">
                <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/form.post_submit.reset_hint')) !!}</p>
                <vibe:form
                    class="space-y-4"
                    action="{{ route('docs.form.store') }}"
                    method="POST"
                    :status="true"
                    onSuccess="$el.reset(); $vibe.toast.success('Message sent and form reset!')"
                >
                    @csrf
                    <vibe:input name="demo_reset_name" label="Sender Name" placeholder="Enter your name..." required />
                    <vibe:input name="demo_reset_message" label="Quick Message" placeholder="Type a message..." required />
                    <vibe:button type="submit" variant="primary">Send &amp; Reset</vibe:button>
                </vibe:form>
            </div>
        </vibe:preview>

        <x-docs.ui.props-table
            mode="events"
            :headers="[__('docs/form.post_submit.columns.prop'), __('docs/form.post_submit.columns.example'), __('docs/form.post_submit.columns.desc')]"
            :items="__('docs/form.post_submit.rows')"
        />

        <div class="space-y-3 pt-2">
            <div>
                <h3 id="callback-scope" class="text-base font-semibold text-foreground">{{ __('docs/form.post_submit.scope_title') }}</h3>
                <p class="text-xs text-muted-foreground mt-0.5">{!! \App\Support\DocsText::inline(__('docs/form.post_submit.scope_desc')) !!}</p>
            </div>
            <x-docs.ui.props-table
                mode="events"
                :headers="[__('docs/form.post_submit.scope_columns.variable'), __('docs/form.post_submit.scope_columns.type'), __('docs/form.post_submit.scope_columns.desc')]"
                :items="__('docs/form.post_submit.scope_rows')"
            />
        </div>
    </x-docs.ui.section>

    {{-- 9. Confirm Submit --}}
    <x-docs.ui.section
        id="konfirmasi-submit"
        :title="__('docs/form.confirm_submit.title')"
        :description="__('docs/form.confirm_submit.desc')"
        divider
    >
        <vibe:preview :title="__('docs/form.confirm_submit.preview_confirm')">
            <vibe:preview.code>
<\vibe:form
    action="{{ route('docs.form.store') }}"
    method="POST"
    :status="true"
    onSuccess="$vibe.toast.success('Saved!')"
>
    @@csrf
    <\vibe:input name="name" label="Name" placeholder="Enter your name" />
    <\vibe:input type="email" name="email" label="Email" placeholder="Enter your email" />

    <\vibe:button
        type="button"
        variant="primary"
        @click="$vibe.alert.confirm('{{ __('docs/form.confirm_submit.confirm_message') }}', () => submit())"
    >
        {{ __('docs/form.confirm_submit.btn_confirm') }}
    </\vibe:button>
</\vibe:form>
            </vibe:preview.code>
            <div class="w-full max-w-md mx-auto p-4 sm:p-6">
                <vibe:form class="space-y-4" action="{{ route('docs.form.store') }}" method="POST" :status="true"
                    onSuccess="$vibe.toast.success('Saved!')"
                >
                    @csrf
                    <vibe:input name="demo_confirm_name" label="Name" placeholder="Enter your name" />
                    <vibe:input type="email" name="demo_confirm_email" label="Email" placeholder="Enter your email" />
                    <vibe:button
                        type="button"
                        variant="primary"
                        @click="$vibe.alert.confirm({{ \Illuminate\Support\Js::from(__('docs/form.confirm_submit.confirm_message')) }}, () => submit())"
                    >
                        {{ __('docs/form.confirm_submit.btn_confirm') }}
                    </vibe:button>
                </vibe:form>
            </div>
        </vibe:preview>

        @php
            $confirmCustomSnippet = <<<'BLADE'
<vibe:button
    type="button"
    variant="destructive"
    @click="$vibe.alert.confirm(
        'This action cannot be undone. Are you sure?',
        () => submit(),
        'Confirm Deletion'
    )"
>
    Delete Data
</vibe:button>
BLADE;
        @endphp
        <vibe:highlight language="blade" :title="__('docs/form.confirm_submit.preview_custom')" :code="$confirmCustomSnippet" />

        <x-docs.ui.props-table
            mode="events"
            :headers="[__('docs/form.confirm_submit.columns.api'), __('docs/form.confirm_submit.columns.signature'), __('docs/form.confirm_submit.columns.desc')]"
            :items="__('docs/form.confirm_submit.rows')"
        />
    </x-docs.ui.section>

    {{-- 10. In-Place Password Confirmation (HTTP 423 / Sudo Mode) --}}
    <x-docs.ui.section
        id="konfirmasi-kata-sandi-in-place"
        :title="__('docs/form.password_confirm.title')"
        :description="__('docs/form.password_confirm.desc')"
        divider
    >
        <vibe:preview :title="__('docs/form.password_confirm.preview_title')">
            <vibe:preview.code>
<\vibe:form
    action="/admin/security-settings"
    method="POST"
    :confirm-password="true"
    :status="true"
    onSuccess="$vibe.toast.success('Security settings saved!')"
>
    @@csrf
    <\vibe:input name="apiKey" label="API Secret Key" value="sk_live_98374982348" />
    <\vibe:button type="submit" variant="primary">{{ __('docs/form.password_confirm.btn_submit') }}</\vibe:button>
</\vibe:form>
            </vibe:preview.code>
            <div class="w-full max-w-md mx-auto p-4 sm:p-6">
                <vibe:form
                    class="space-y-4"
                    action="{{ route('docs.form.store') }}"
                    method="POST"
                    :confirm-password="true"
                    :status="true"
                    onSuccess="$vibe.toast.success('Security settings updated!')"
                >
                    @csrf
                    <vibe:input name="demo_api_key" label="API Secret Key" value="sk_live_98374982348" />
                    <vibe:button type="submit" variant="primary">{{ __('docs/form.password_confirm.btn_submit') }}</vibe:button>
                </vibe:form>
            </div>
        </vibe:preview>

        <vibe:card class="p-5 space-y-4">
            <div class="flex items-center gap-3">
                <span class="flex size-9 items-center justify-center rounded-lg bg-primary/10 text-primary">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 16c0-2.828 0-4.243.879-5.121C3.757 10 5.172 10 8 10h8c2.828 0 4.243 0 5.121.879C22 11.757 22 13.172 22 16c0 2.828 0 4.243-.879 5.121C20.243 22 18.828 22 16 22H8c-2.828 0-4.243 0-5.121-.879C2 20.243 2 18.828 2 16Z" />
                        <circle cx="12" cy="16" r="2" />
                        <path d="M6 10V8a6 6 0 1 1 12 0v2" />
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-semibold text-foreground">{{ __('docs/form.password_confirm.features_title') }}</p>
                    <p class="text-xs text-muted-foreground">{{ __('docs/form.password_confirm.card_desc') }}</p>
                </div>
            </div>
            <ul class="text-xs text-muted-foreground space-y-2 list-disc list-inside">
                @foreach(__('docs/form.password_confirm.features') as $feature)
                    <li><strong class="text-foreground">{{ $feature['title'] }}:</strong> {{ $feature['desc'] }}</li>
                @endforeach
            </ul>
        </vibe:card>
    </x-docs.ui.section>

    {{-- 11. API Reference --}}
    <x-docs.ui.section
        id="referensi-props"
        :title="__('docs/form.props.title')"
        :description="__('docs/form.props.desc')"
        :divider="false"
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-form-props" class="text-base font-semibold text-foreground">{{ __('docs/form.props.form_title') }}</h3>
                <x-docs.ui.props-table :items="[
                    ['id', 'string | null', 'null', __('docs/form.props_items.id')],
                    ['ajax', 'bool', 'true', __('docs/form.props_items.ajax')],
                    ['saveToStorage', 'bool', 'false', __('docs/form.props_items.saveToStorage')],
                    ['storageType', '\'session\' | \'local\'', '\'session\'', __('docs/form.props_items.storageType')],
                    ['expireHours', 'int', '24', __('docs/form.props_items.expireHours')],
                    ['status', '\'toast\' | \'alert\' | bool', '\'toast\'', __('docs/form.props_items.status')],
                    ['delay', 'int | null', 'null', __('docs/form.props_items.delay')],
                    ['redirectTo', 'string | null', 'null', __('docs/form.props_items.redirectTo')],
                    ['onSuccess', 'string | null', 'null', __('docs/form.props_items.onSuccess')],
                    ['onError', 'string | null', 'null', __('docs/form.props_items.onError')],
                    ['confirmPassword', 'bool', 'true', __('docs/form.props_items.confirmPassword')],
                    ['confirmPasswordUrl', 'string | null', 'null', __('docs/form.props_items.confirmPasswordUrl')],
                    ['headers', 'array', '[]', __('docs/form.props_items.headers')],
                    ['params', 'array', '[]', __('docs/form.props_items.params')],
                    ['credentials', '\'same-origin\' | \'include\' | \'omit\' | null', 'null', __('docs/form.props_items.credentials')],
                    ['beforeRequest', 'string | null', 'null', __('docs/form.props_items.beforeRequest')],
                    ['request', 'array', '[]', __('docs/form.props_items.request')],
                    ['autoSubmit', '\'auto\' | bool', '\'auto\'', __('docs/form.props_items.autoSubmit')],
                    ['locale', 'string | null', 'null', __('docs/form.props_items.locale')],
                ]" />
            </div>

            <div class="space-y-3">
                <h3 id="api-storage-comparison" class="text-base font-semibold text-foreground">{{ __('docs/form.storage_comparison.title') }}</h3>
                <x-docs.ui.props-table
                    :headers="[
                        __('docs/form.storage_comparison.columns.mechanism'),
                        __('docs/form.storage_comparison.columns.location'),
                        __('docs/form.storage_comparison.columns.lifetime'),
                        __('docs/form.storage_comparison.columns.best_for'),
                    ]"
                    :items="[
                        ['storageType=&quot;session&quot;', __('docs/form.storage_comparison.session_location'), __('docs/form.storage_comparison.session_lifetime'), __('docs/form.storage_comparison.session_best_for')],
                        ['storageType=&quot;local&quot;', __('docs/form.storage_comparison.local_location'), __('docs/form.storage_comparison.local_lifetime'), __('docs/form.storage_comparison.local_best_for')],
                    ]"
                />
            </div>

            <div class="space-y-3">
                <h3 id="api-automated-features" class="text-base font-semibold text-foreground">{{ __('docs/form.features.title') }}</h3>
                <x-docs.ui.props-table
                    mode="slots"
                    :headers="[__('docs/form.features.columns.feature'), __('docs/form.features.columns.desc')]"
                    :items="[
                        ['@input.debounce.500ms', __('docs/form.features_items.debounce')],
                        ['@submit -> clearStorage()', __('docs/form.features_items.clear')],
                        ['open-modal / open-sheet', __('docs/form.features_items.modal_sheet')],
                        ['Sanitization', __('docs/form.features_items.sanitize')],
                    ]"
                />
            </div>
        </div>
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
