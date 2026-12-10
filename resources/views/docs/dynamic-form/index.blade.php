<x-docs.ui.page
    :title="__('docs/dynamic-form.title')"
    :description="__('docs/dynamic-form.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/dynamic-form.title'), 'url' => route('docs.dynamic-form.index')],
    ]"
    currentRoute="docs.dynamic-form.index"
>
    <x-docs.ui.hero
        :badge="__('docs/dynamic-form.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:dynamic-form"
        :group="__('docs/dynamic-form.group')"
        :title="__('docs/dynamic-form.title')"
        :description="__('docs/dynamic-form.description')"
        currentRoute="docs.dynamic-form.index"
    />

    @php
        $demoExisting = [
            [
                'id' => 101,
                'company' => 'PT Teknovate Solution',
                'position' => 'Senior Frontend Engineer',
                'type' => 'fulltime',
                'start_date' => '2023-02-15',
                'notes' => 'Mengembangkan arsitektur UI berbasis Blade dan Tailwind CSS.',
            ],
            [
                'id' => 102,
                'company' => 'Inovasi Digital Labs',
                'position' => 'UI/UX Designer',
                'type' => 'contract',
                'start_date' => '2022-06-01',
                'notes' => 'Merancang design system dan prototipe aplikasi mobile.',
            ],
        ];
        $heroDfSnippet = <<<'BLADE'
<vibe:dynamic-form name="skills" label="Technical Skills" min="1" max="5">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <vibe:input name="skill" label="Skill Name" placeholder="Laravel, TypeScript..." required />
        <vibe:select name="level" label="Proficiency" :options="['mid' => 'Intermediate', 'senior' => 'Senior']" />
    </div>
</vibe:dynamic-form>
BLADE;
        $usageDfSnippet = <<<'BLADE'
<vibe:dynamic-form name="contacts" label="Team Contacts">
    <vibe:input name="email" type="email" label="Email Address" placeholder="member@company.com" />
</vibe:dynamic-form>
BLADE;
        $basicDfSnippet = <<<'BLADE'
<vibe:dynamic-form name="experiences" label="Work Experience" description="Add one or more work history records." min="1" max="5" add-text="Add Experience" variant="card" :allow-reorder="true" :allow-duplicate="true">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <vibe:input name="company" label="Company" placeholder="Acme Corp" required />
        <vibe:input name="position" label="Role / Title" placeholder="Web Developer" required />
        <vibe:select name="type" label="Employment Type" placeholder="Select type" :options="[
            'fulltime' => 'Full-time',
            'contract' => 'Contract',
            'freelance' => 'Freelance / Remote'
        ]" />
        <vibe:date-time name="start_date" label="Start Date" placeholder="Pick a date..." />
        <vibe:textarea name="notes" label="Responsibilities" rows="2" class="md:col-span-2" placeholder="Describe key responsibilities..." />
    </div>
</vibe:dynamic-form>
BLADE;
        $foreachDfSnippet = <<<'BLADE'
<vibe:dynamic-form name="careers" label="Career History" variant="card" add-text="Add Career Entry">
    @foreach ($userCareers as $index => $item)
        <vibe:dynamic-form.item :index="$index" :title="$item['company']">
            <input type="hidden" name="careers[{{ $index }}][id]" value="{{ $item['id'] }}" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <vibe:input name="careers[{{ $index }}][company]" label="Company" :value="$item['company']" required />
                <vibe:input name="careers[{{ $index }}][position]" label="Role" :value="$item['position']" required />
                <vibe:select name="careers[{{ $index }}][type]" label="Type" :value="$item['type']" :options="['fulltime' => 'Full-time', 'contract' => 'Contract', 'freelance' => 'Freelance']" />
                <vibe:date-time name="careers[{{ $index }}][start_date]" label="Start Date" :value="$item['start_date']" />
                <vibe:textarea name="careers[{{ $index }}][notes]" label="Notes" class="md:col-span-2">{{ $item['notes'] }}</vibe:textarea>
            </div>
        </vibe:dynamic-form.item>
    @endforeach

    <x-slot:template>
        <vibe:dynamic-form.item index="__INDEX__" title="New Record">
            <input type="hidden" name="careers[__INDEX__][id]" value="" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <vibe:input name="careers[__INDEX__][company]" label="Company" placeholder="Company name..." required />
                <vibe:input name="careers[__INDEX__][position]" label="Role" placeholder="Position..." required />
                <vibe:select name="careers[__INDEX__][type]" label="Type" :options="['fulltime' => 'Full-time', 'contract' => 'Contract', 'freelance' => 'Freelance']" />
                <vibe:date-time name="careers[__INDEX__][start_date]" label="Start Date" />
                <vibe:textarea name="careers[__INDEX__][notes]" label="Notes" class="md:col-span-2" />
            </div>
        </vibe:dynamic-form.item>
    </x-slot:template>
</vibe:dynamic-form>
BLADE;
        $tableDfSnippet = <<<'BLADE'
<vibe:dynamic-form name="order_items" label="Order Line Items" variant="table" add-text="Add Line Item" min="1">
    <div class="grid grid-cols-12 gap-3 items-center">
        <div class="col-span-12 md:col-span-5">
            <vibe:input name="item_name" placeholder="Product or service name" required />
        </div>
        <div class="col-span-6 md:col-span-3">
            <vibe:select name="category" placeholder="Category" :options="['hw' => 'Hardware', 'sw' => 'Software', 'srv' => 'Support']" />
        </div>
        <div class="col-span-6 md:col-span-2">
            <vibe:input name="qty" type="number" placeholder="Qty" value="1" min="1" />
        </div>
        <div class="col-span-12 md:col-span-2">
            <vibe:date-time name="due_date" placeholder="Ship date" />
        </div>
    </div>
</vibe:dynamic-form>
BLADE;
        $schemaDfSnippet = <<<'BLADE'
<vibe:dynamic-form name="education" label="Education History" :schema="[
    ['type' => 'input', 'name' => 'institution', 'label' => 'Institution', 'required' => true],
    ['type' => 'select', 'name' => 'degree', 'label' => 'Degree', 'options' => ['bachelor' => 'Bachelor', 'master' => 'Master', 'diploma' => 'Diploma']],
    ['type' => 'date-time', 'name' => 'graduation_date', 'label' => 'Graduation Date'],
    ['type' => 'textarea', 'name' => 'achievements', 'label' => 'Achievements', 'colSpan' => 2]
]" />
BLADE;
        $remoteDfSnippet = <<<'BLADE'
<vibe:dynamic-form name="project_tasks" label="Project Task Assignments" min="1" max="5" variant="card" :allow-reorder="true" :allow-duplicate="true">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <vibe:input name="task_title" label="Task Title" placeholder="Integrate payment gateway" required />
        <vibe:select.remote name="assignee_id" label="Assignee" placeholder="Search user..." :api="route('docs.select.api')" clearable keyboard />
        <vibe:select name="priority" label="Priority" :options="['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent']" />
        <vibe:date-time name="due_date" label="Due Date" />
    </div>
</vibe:dynamic-form>
BLADE;
        $submitDfSnippet = <<<'BLADE'
<vibe:form action="{{ route('docs.form.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <vibe:dynamic-form name="members" label="Team Members" min="1" max="4" variant="card" :allow-reorder="true" :allow-duplicate="true">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <vibe:input name="member_name" label="Full Name" required />
            <vibe:select.remote name="supervisor_id" label="Supervisor" :api="route('docs.select.api')" clearable />
        </div>
    </vibe:dynamic-form>
    <vibe:button type="submit" variant="primary" class="mt-4">Save Form & View $request->all()</vibe:button>
</vibe:form>
BLADE;
    @endphp

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/dynamic-form.hero_preview.title')" :code="$heroDfSnippet" :center="false">
        <div class="w-full max-w-2xl mx-auto p-2">
            <vibe:dynamic-form name="skills_hero" label="Technical Skills" min="1" max="5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <vibe:input name="skill" label="Skill Name" placeholder="Laravel, TypeScript..." required />
                    <vibe:select name="level" label="Proficiency" :options="['mid' => 'Intermediate', 'senior' => 'Senior']" />
                </div>
            </vibe:dynamic-form>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/dynamic-form.installation.title')"
        :description="__('docs/dynamic-form.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/dynamic-form.installation.cli_title')"
            code="php artisan vibe:component dynamic-form"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/dynamic-form.usage.title')"
        :description="__('docs/dynamic-form.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/dynamic-form.usage.blade_title')" :code="$usageDfSnippet" />
    </x-docs.ui.section>

    {{-- 1. Basic Usage (Card Variant) --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/dynamic-form.basic_usage.title')"
        :description="__('docs/dynamic-form.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/dynamic-form.basic_usage.preview_title')" :code="$basicDfSnippet" :center="false">
            <div class="w-full max-w-2xl mx-auto p-2">
                <vibe:dynamic-form name="experiences_demo" label="Riwayat Pengalaman Kerja" description="Tambahkan satu atau lebih pengalaman kerja Anda." min="1" max="5" add-text="Tambah Pengalaman" variant="card" :allow-reorder="true" :allow-duplicate="true">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <vibe:input name="company" label="Perusahaan" placeholder="PT Contoh Nama" required />
                        <vibe:input name="position" label="Posisi / Jabatan" placeholder="Web Developer" required />
                        <vibe:select name="type" label="Tipe Pekerjaan" placeholder="Pilih status kerja" :options="[
                            'fulltime' => 'Purna Waktu (Full-time)',
                            'contract' => 'Kontrak',
                            'freelance' => 'Freelance / Remote'
                        ]" />
                        <vibe:date-time name="start_date" label="Tanggal Mulai Bekerja" placeholder="Pilih tanggal..." />
                        <vibe:textarea name="notes" label="Deskripsi Pekerjaan" rows="2" class="md:col-span-2" placeholder="Tuliskan ringkasan tanggung jawab..." />
                    </div>
                </vibe:dynamic-form>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Edit Mode with PHP @foreach --}}
    <x-docs.ui.section
        id="mode-foreach"
        :title="__('docs/dynamic-form.foreach_mode.title')"
        :description="__('docs/dynamic-form.foreach_mode.desc')"
        divider
    >
        <vibe:preview :title="__('docs/dynamic-form.foreach_mode.preview_title')" :code="$foreachDfSnippet" :center="false">
            <div class="w-full max-w-2xl mx-auto p-2">
                <vibe:dynamic-form name="careers_demo" label="Riwayat Karir Pengguna" variant="card" add-text="Tambah Riwayat Baru">
                    @foreach ($demoExisting as $index => $item)
                        <vibe:dynamic-form.item :index="$index" :title="$item['company']">
                            <input type="hidden" name="careers_demo[{{ $index }}][id]" value="{{ $item['id'] }}" />

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <vibe:input name="careers_demo[{{ $index }}][company]" label="Perusahaan" value="{{ $item['company'] }}" required />
                                <vibe:input name="careers_demo[{{ $index }}][position]" label="Jabatan" value="{{ $item['position'] }}" required />
                                <vibe:select name="careers_demo[{{ $index }}][type]" label="Tipe" :value="$item['type']" :options="['fulltime' => 'Full-time', 'contract' => 'Kontrak', 'freelance' => 'Freelance']" />
                                <vibe:date-time name="careers_demo[{{ $index }}][start_date]" label="Tanggal Mulai" :value="$item['start_date']" />
                                <vibe:textarea name="careers_demo[{{ $index }}][notes]" label="Catatan" class="md:col-span-2">{{ $item['notes'] }}</vibe:textarea>
                            </div>
                        </vibe:dynamic-form.item>
                    @endforeach

                    <x-slot:template>
                        <vibe:dynamic-form.item index="__INDEX__" title="Riwayat Baru">
                            <input type="hidden" name="careers_demo[__INDEX__][id]" value="" />

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <vibe:input name="careers_demo[__INDEX__][company]" label="Perusahaan" placeholder="Nama perusahaan..." required />
                                <vibe:input name="careers_demo[__INDEX__][position]" label="Jabatan" placeholder="Posisi..." required />
                                <vibe:select name="careers_demo[__INDEX__][type]" label="Tipe" :options="['fulltime' => 'Full-time', 'contract' => 'Kontrak', 'freelance' => 'Freelance']" />
                                <vibe:date-time name="careers_demo[__INDEX__][start_date]" label="Tanggal Mulai" />
                                <vibe:textarea name="careers_demo[__INDEX__][notes]" label="Catatan" class="md:col-span-2" />
                            </div>
                        </vibe:dynamic-form.item>
                    </x-slot:template>
                </vibe:dynamic-form>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Table Variant --}}
    <x-docs.ui.section
        id="varian-tabel"
        :title="__('docs/dynamic-form.table_variant.title')"
        :description="__('docs/dynamic-form.table_variant.desc')"
        divider
    >
        <vibe:preview :title="__('docs/dynamic-form.table_variant.preview_title')" :code="$tableDfSnippet" :center="false">
            <div class="w-full max-w-3xl mx-auto p-2">
                <vibe:dynamic-form name="order_items_demo" :label="__('docs/dynamic-form.order_demo.label')" variant="table" :add-text="__('docs/dynamic-form.order_demo.add_text')" min="1">
                    <div class="grid grid-cols-12 gap-3 items-center">
                        <div class="col-span-12 md:col-span-5">
                            <vibe:input name="item_name" placeholder="Nama produk / layanan" required />
                        </div>
                        <div class="col-span-6 md:col-span-3">
                            <vibe:select name="category" placeholder="Pilih Kategori" :options="['hw' => 'Hardware', 'sw' => 'Software', 'srv' => 'Layanan Support']" />
                        </div>
                        <div class="col-span-6 md:col-span-2">
                            <vibe:input name="qty" type="number" placeholder="Qty" value="1" min="1" />
                        </div>
                        <div class="col-span-12 md:col-span-2">
                            <vibe:date-time name="due_date" placeholder="Tgl kirim" />
                        </div>
                    </div>
                </vibe:dynamic-form>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Schema Mode --}}
    <x-docs.ui.section
        id="mode-skema"
        :title="__('docs/dynamic-form.schema_mode.title')"
        :description="__('docs/dynamic-form.schema_mode.desc')"
        divider
    >
        <vibe:preview :title="__('docs/dynamic-form.schema_mode.preview_title')" :code="$schemaDfSnippet" :center="false">
            <div class="w-full max-w-2xl mx-auto p-2">
                <vibe:dynamic-form name="education_demo" label="Riwayat Pendidikan" :schema="[
                    ['type' => 'input', 'name' => 'institution', 'label' => 'Nama Kampus / Sekolah', 'required' => true],
                    ['type' => 'select', 'name' => 'degree', 'label' => 'Jenjang', 'options' => ['s1' => 'S1 Sarjana', 's2' => 'S2 Magister', 'd3' => 'D3 Diploma']],
                    ['type' => 'date-time', 'name' => 'graduation_date', 'label' => 'Tgl Kelulusan'],
                    ['type' => 'textarea', 'name' => 'achievements', 'label' => 'Penghargaan / Aktivitas', 'colSpan' => 2]
                ]" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Select Remote Integration --}}
    <x-docs.ui.section
        id="select-remote"
        :title="__('docs/dynamic-form.select_remote.title')"
        :description="__('docs/dynamic-form.select_remote.desc')"
        divider
    >
        <vibe:preview :title="__('docs/dynamic-form.select_remote.preview_title')" :code="$remoteDfSnippet" :center="false" minHeight="360px">
            <div class="w-full max-w-2xl mx-auto p-2">
                <vibe:dynamic-form name="project_tasks_demo" :label="__('docs/dynamic-form.select_remote.form_label')" :description="__('docs/dynamic-form.select_remote.form_desc')" min="1" max="5" :add-text="__('docs/dynamic-form.select_remote.add_task')" variant="card" :allow-reorder="true" :allow-duplicate="true">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <vibe:input name="task_title" :label="__('docs/dynamic-form.select_remote.task_title')" :placeholder="__('docs/dynamic-form.select_remote.task_placeholder')" required />
                        <vibe:select.remote name="assignee_id" :label="__('docs/dynamic-form.select_remote.assignee')" :placeholder="__('docs/dynamic-form.select_remote.assignee_placeholder')" :api="route('docs.select.api')" clearable keyboard />
                        <vibe:select name="priority" :label="__('docs/dynamic-form.select_remote.priority')" :placeholder="__('docs/dynamic-form.select_remote.priority_placeholder')" :options="[
                            'low' => 'Rendah (Low)',
                            'medium' => 'Sedang (Medium)',
                            'high' => 'Tinggi (High)',
                            'urgent' => 'Mendesak (Urgent)'
                        ]" />
                        <vibe:date-time name="due_date" :label="__('docs/dynamic-form.select_remote.due_date')" :placeholder="__('docs/dynamic-form.select_remote.due_placeholder')" />
                    </div>
                </vibe:dynamic-form>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Form Submission Test --}}
    <x-docs.ui.section
        id="pengujian-submit"
        :title="__('docs/dynamic-form.test_submit.title')"
        :description="__('docs/dynamic-form.test_submit.desc')"
        divider
    >
        <vibe:preview :title="__('docs/dynamic-form.test_submit.preview_title')" :code="$submitDfSnippet" :center="false">
            <vibe:form action="{{ route('docs.form.store') }}" method="POST" enctype="multipart/form-data" class="w-full max-w-3xl mx-auto p-2">
                @csrf
                <vibe:card>
                    <vibe:card.header>
                        <p class="text-sm font-semibold text-foreground">{{ __('docs/dynamic-form.test_form.card_title') }}</p>
                        <p class="text-xs text-muted-foreground">{{ __('docs/dynamic-form.test_form.card_desc') }}</p>
                    </vibe:card.header>

                    <vibe:card.content>
                        <vibe:dynamic-form name="members" min="1" max="4" :add-text="__('docs/dynamic-form.test_form.add_member')" variant="card" :allow-reorder="true" :allow-duplicate="true">
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                    <vibe:input name="member_name" :label="__('docs/dynamic-form.test_form.member_name')" :placeholder="__('docs/dynamic-form.test_form.name_placeholder')" />
                                    <vibe:select.remote name="supervisor_id" :label="__('docs/dynamic-form.test_form.supervisor')" :placeholder="__('docs/dynamic-form.test_form.supervisor_placeholder')" :api="route('docs.select.api')" clearable keyboard />
                                    <vibe:select name="role" :label="__('docs/dynamic-form.test_form.role')" :options="[
                                        'lead' => 'Project Lead',
                                        'dev' => 'Developer',
                                        'ui_ux' => 'UI/UX Designer',
                                        'qa' => 'QA Engineer'
                                    ]" :placeholder="__('docs/dynamic-form.test_form.role_placeholder')" />
                                    <vibe:date-time name="join_date" :label="__('docs/dynamic-form.test_form.join_date')" :placeholder="__('docs/dynamic-form.test_form.join_placeholder')" />
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <vibe:textarea name="notes" :label="__('docs/dynamic-form.test_form.notes')" rows="3" :placeholder="__('docs/dynamic-form.test_form.notes_placeholder')" />
                                    <div class="space-y-3">
                                        <vibe:range name="skill_score" :label="__('docs/dynamic-form.test_form.skill_score')" :min="0" :max="100" :step="5" :value="80" :showValue="true" valueSuffix="%" />
                                        <vibe:switch name="is_remote" :label="__('docs/dynamic-form.test_form.is_remote')" :description="__('docs/dynamic-form.test_form.remote_desc')" :checked="true" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-border/40">
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-semibold text-foreground">{{ __('docs/dynamic-form.test_form.contract_type') }}</label>
                                        <vibe:radio name="contract_type" value="fulltime" label="Full-Time" :checked="true" />
                                        <vibe:radio name="contract_type" value="contract" :label="__('docs/dynamic-form.test_form.contract')" />
                                        <vibe:radio name="contract_type" value="freelance" label="Freelance" />
                                    </div>
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-semibold text-foreground">{{ __('docs/dynamic-form.test_form.facilities') }}</label>
                                        <vibe:checkbox name="has_laptop" value="1" :label="__('docs/dynamic-form.test_form.laptop')" :checked="true" />
                                        <vibe:checkbox name="has_server_access" value="1" :label="__('docs/dynamic-form.test_form.server_access')" />
                                        <vibe:checkbox name="signed_nda" value="1" :label="__('docs/dynamic-form.test_form.signed_nda')" :checked="true" />
                                    </div>
                                </div>
                                <vibe:filepond name="avatar" :label="__('docs/dynamic-form.test_form.avatar')" :imagePreview="true" />
                            </div>
                        </vibe:dynamic-form>
                    </vibe:card.content>

                    <vibe:card.footer class="flex items-center justify-between gap-3 flex-wrap">
                        <p class="text-xs text-muted-foreground">{{ __('docs/dynamic-form.test_form.ajax_hint') }}</p>
                        <vibe:button type="submit" variant="primary">
                            <svg class="size-3.5 mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                <polyline points="17 21 17 13 7 13 7 21" />
                                <polyline points="7 3 7 8 15 8" />
                            </svg>
                            <span>{{ __('docs/dynamic-form.test_form.submit_btn') }}</span>
                        </vibe:button>
                    </vibe:card.footer>
                </vibe:card>
            </vibe:form>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. API Reference --}}
    <x-docs.ui.section
        id="props-reference"
        :title="__('docs/dynamic-form.props.title')"
        :description="__('docs/dynamic-form.props.desc')"
        :divider="false"
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-df-props" class="text-base font-semibold text-foreground">{{ __('docs/dynamic-form.props.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/dynamic-form.props.items')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-df-item-props" class="text-base font-semibold text-foreground">{{ __('docs/dynamic-form.props.item_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/dynamic-form.props.item_items')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-df-empty-props" class="text-base font-semibold text-foreground">{{ __('docs/dynamic-form.props.empty_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/dynamic-form.props.empty_items')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-df-slots" class="text-base font-semibold text-foreground">{{ __('docs/dynamic-form.props.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/dynamic-form.props.slots')" />
            </div>
        </div>
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
