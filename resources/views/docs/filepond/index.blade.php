<x-docs.ui.page
    :title="__('docs/filepond.title')"
    :description="__('docs/filepond.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/filepond.title'), 'url' => route('docs.filepond.index')],
    ]"
    currentRoute="docs.filepond.index"
>
    <x-docs.ui.hero
        :badge="__('docs/filepond.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:filepond"
        :group="__('docs/filepond.group')"
        :title="__('docs/filepond.title')"
        :description="__('docs/filepond.description')"
        currentRoute="docs.filepond.index"
    />

    @php
        $filepondHeroCode = <<<'BLADE'
<vibe:filepond
    name="attachments[]"
    label="Project Attachments"
    description="Drag and drop files or browse from your device."
    multiple
/>
BLADE;

        $filepondUsageCode = <<<'BLADE'
<vibe:filepond name="document" label="Upload Document" />
BLADE;
    @endphp

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/filepond.hero_preview.title')">
        <vibe:preview.code :code="$filepondHeroCode" />
        <div class="w-full max-w-lg">
            <vibe:filepond
                name="hero_attachments"
                :label="__('docs/filepond.hero_preview.label')"
                :description="__('docs/filepond.hero_preview.description')"
                multiple
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/filepond.installation.title')"
        :description="__('docs/filepond.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/filepond.installation.cli_title')"
            code="php artisan vibe:component filepond"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/filepond.usage.title')"
        :description="__('docs/filepond.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/filepond.usage.blade_title')"
            :code="$filepondUsageCode"
        />
    </x-docs.ui.section>

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/filepond.basic_usage.title')"
        :description="__('docs/filepond.basic_usage.desc')"
        divider
    >

                <vibe:preview :title="__('docs/filepond.basic_usage.preview_title')">
                    <vibe:preview.code>
                        <\vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <\vibe:filepond name="document" label="Unggah Dokumen" />
                            <div class="flex justify-end pt-1">
                                <\vibe:button type="submit" variant="primary">
                                    {{ __('docs/filepond.buttons.submit_form') }}
                                </\vibe:button>
                            </div>
                        </\vibe:form>
                    </vibe:preview.code>
                    <div class="w-full max-w-lg">
                        <vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <vibe:filepond name="document" label="Unggah Dokumen" />
                            <div class="flex justify-end pt-1">
                                <vibe:button type="submit" variant="primary">
                                    <svg class="size-3.5 mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m22 2-7 20-4-9-9-4Z" />
                                        <path d="M22 2 11 13" />
                                    </svg>
                                    {{ __('docs/filepond.buttons.submit_form') }}
                                </vibe:button>
                            </div>
                        </vibe:form>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Tampilan Berkas Terunggah (Uploaded File Card) --}}
    <x-docs.ui.section
        id="tampilan-berkas"
        :title="__('docs/filepond.card_preview.title')"
        :description="__('docs/filepond.card_preview.desc')"
        divider
    >

                <vibe:preview :title="__('docs/filepond.card_preview.preview_title') . ' (my-cv.pdf)'">
                    <vibe:preview.code>
                        <\vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <\vibe:filepond name="cv_preview" label="Curriculum Vitae" demo />
                            <div class="flex justify-end pt-1">
                                <\vibe:button type="submit" variant="primary">
                                    {{ __('docs/filepond.buttons.submit_form') }}
                                </\vibe:button>
                            </div>
                        </\vibe:form>
                    </vibe:preview.code>
                    <div class="w-full max-w-lg">
                        <vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <vibe:filepond name="cv_preview" label="Curriculum Vitae" demo />
                            <div class="flex justify-end pt-1">
                                <vibe:button type="submit" variant="primary">
                                    <svg class="size-3.5 mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m22 2-7 20-4-9-9-4Z" />
                                        <path d="M22 2 11 13" />
                                    </svg>
                                    {{ __('docs/filepond.buttons.submit_form') }}
                                </vibe:button>
                            </div>
                        </vibe:form>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Multiple Files & Image Preview --}}
    <x-docs.ui.section
        id="multiple-preview"
        :title="__('docs/filepond.multiple_preview.title')"
        :description="__('docs/filepond.multiple_preview.desc')"
        divider
    >

                <vibe:preview :title="__('docs/filepond.multiple_preview.preview_title')">
                    <vibe:preview.code>
                        <\vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <\vibe:filepond name="photos" label="{{ __('docs/filepond.multiple_preview.label') }}" description="{{ __('docs/filepond.multiple_preview.description') }}" multiple max-files="5" accepted-file-types="image/*" />
                            <div class="flex justify-end pt-1">
                                <\vibe:button type="submit" variant="primary">
                                    {{ __('docs/filepond.buttons.submit_multiple') }}
                                </\vibe:button>
                            </div>
                        </\vibe:form>
                    </vibe:preview.code>
                    <div class="w-full max-w-lg">
                        <vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <vibe:filepond name="photos" :label="__('docs/filepond.multiple_preview.label')" :description="__('docs/filepond.multiple_preview.description')" multiple max-files="5" accepted-file-types="image/*" />
                            <div class="flex justify-end pt-1">
                                <vibe:button type="submit" variant="primary">
                                    <svg class="size-3.5 mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m22 2-7 20-4-9-9-4Z" />
                                        <path d="M22 2 11 13" />
                                    </svg>
                                    {{ __('docs/filepond.buttons.submit_multiple') }}
                                </vibe:button>
                            </div>
                        </vibe:form>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Avatar / Circular Mode --}}
    <x-docs.ui.section
        id="avatar-mode"
        :title="__('docs/filepond.avatar_mode.title')"
        :description="__('docs/filepond.avatar_mode.desc')"
        divider
    >

                <vibe:preview :title="__('docs/filepond.avatar_mode.preview_title')">
                    <vibe:preview.code>
                        <\vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-4 max-w-xs mx-auto text-center">
                            <\vibe:filepond name="avatar" label="{{ __('docs/filepond.avatar_mode.label') }}" description="{{ __('docs/filepond.avatar_mode.description') }}" avatar accepted-file-types="image/png, image/jpeg" />
                            <div class="flex justify-center">
                                <\vibe:button type="submit" variant="primary">
                                    {{ __('docs/filepond.buttons.submit_avatar') }}
                                </\vibe:button>
                            </div>
                        </\vibe:form>
                    </vibe:preview.code>
                    <div class="w-full max-w-xs mx-auto">
                        <vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-center">
                            <vibe:filepond name="avatar" :label="__('docs/filepond.avatar_mode.label')" :description="__('docs/filepond.avatar_mode.description')" avatar accepted-file-types="image/png, image/jpeg" />
                            <div class="flex justify-center">
                                <vibe:button type="submit" variant="primary">
                                    <svg class="size-3.5 mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m22 2-7 20-4-9-9-4Z" />
                                        <path d="M22 2 11 13" />
                                    </svg>
                                    {{ __('docs/filepond.buttons.submit_avatar') }}
                                </vibe:button>
                            </div>
                        </vibe:form>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Validation --}}
    <x-docs.ui.section
        id="validasi-berkas"
        :title="__('docs/filepond.validation.title')"
        :description="__('docs/filepond.validation.desc')"
        divider
    >

                <vibe:preview :title="__('docs/filepond.validation.preview_title')">
                    <vibe:preview.code>
                        <\vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <\vibe:filepond name="attachment" label="{{ __('docs/filepond.validation.label') }}" max-file-size="2MB" accepted-file-types="application/pdf, image/*" info="Maksimal ukuran 2MB per file" />
                            <div class="flex justify-end pt-1">
                                <\vibe:button type="submit" variant="primary">
                                    {{ __('docs/filepond.compact.submit_btn') }}
                                </\vibe:button>
                            </div>
                        </\vibe:form>
                    </vibe:preview.code>
                    <div class="w-full max-w-lg">
                        <vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <vibe:filepond name="attachment" :label="__('docs/filepond.validation.label')" max-file-size="2MB" accepted-file-types="application/pdf, image/*" info="Maksimal ukuran 2MB per file" />
                            <div class="flex justify-end pt-1">
                                <vibe:button type="submit" variant="primary">
                                    <svg class="size-3.5 mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m22 2-7 20-4-9-9-4Z" />
                                        <path d="M22 2 11 13" />
                                    </svg>
                                    {{ __('docs/filepond.compact.submit_btn') }}
                                </vibe:button>
                            </div>
                        </vibe:form>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Kustomisasi Tampilan & Konten --}}
    <x-docs.ui.section
        id="kustomisasi-dropzone"
        :title="__('docs/filepond.custom_header.heading')"
        :description="__('docs/filepond.custom_header.desc')"
        divider
    >

                <vibe:preview :title="__('docs/filepond.custom_header.preview_title')">
                    <vibe:preview.code>
                        <\vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <\vibe:filepond name="resume" label="Unggah Berkas Lamaran" title="Tarik & Letakkan Berkas Lamaran (CV)" subtitle="Format PDF, DOCX, atau RTF hingga maksimal 15MB" browse-label="Pilih CV Saya" accepted-file-types="application/pdf, .doc, .docx" max-file-size="15MB" />
                            <div class="flex justify-end pt-1">
                                <\vibe:button type="submit" variant="primary">
                                    {{ __('docs/filepond.validation.submit_btn') }}
                                </\vibe:button>
                            </div>
                        </\vibe:form>
                    </vibe:preview.code>
                    <div class="w-full max-w-xl">
                        <vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <vibe:filepond name="resume" label="Unggah Berkas Lamaran" title="Tarik & Letakkan Berkas Lamaran (CV)" subtitle="Format PDF, DOCX, atau RTF hingga maksimal 15MB" browse-label="Pilih CV Saya" accepted-file-types="application/pdf, .doc, .docx" max-file-size="15MB" />
                            <div class="flex justify-end pt-1">
                                <vibe:button type="submit" variant="primary">
                                    <svg class="size-3.5 mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m22 2-7 20-4-9-9-4Z" />
                                        <path d="M22 2 11 13" />
                                    </svg>
                                    {{ __('docs/filepond.validation.submit_btn') }}
                                </vibe:button>
                            </div>
                        </vibe:form>
                    </div>
                </vibe:preview>

                <vibe:preview :title="__('docs/filepond.compact.preview_title')">
                    <vibe:preview.code>
                        <\vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <\vibe:filepond name="quick_attachment" label="{{ __('docs/filepond.compact.label') }}" variant="compact" title="{{ __('docs/filepond.compact.title') }}" subtitle="{{ __('docs/filepond.compact.subtitle') }}" browse-label="{{ __('docs/filepond.compact.browse_label') }}" />
                            <div class="flex justify-end pt-1">
                                <\vibe:button type="submit" variant="primary">
                                    {{ __('docs/filepond.compact.submit_btn') }}
                                </\vibe:button>
                            </div>
                        </\vibe:form>
                    </vibe:preview.code>
                    <div class="w-full max-w-xl">
                        <vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <vibe:filepond name="quick_attachment" :label="__('docs/filepond.compact.label')" variant="compact" :title="__('docs/filepond.compact.title')" :subtitle="__('docs/filepond.compact.subtitle')" :browse-label="__('docs/filepond.compact.browse_label')" />
                            <div class="flex justify-end pt-1">
                                <vibe:button type="submit" variant="primary">
                                    <svg class="size-3.5 mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m22 2-7 20-4-9-9-4Z" />
                                        <path d="M22 2 11 13" />
                                    </svg>
                                    {{ __('docs/filepond.compact.submit_btn') }}
                                </vibe:button>
                            </div>
                        </vibe:form>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Kontrol Programatis & Pilihan Ukuran --}}
    @php
        $demoProgrammaticCode = "<div x-data=\"{\n    pondRef() {\n        var el = document.getElementById('api-pond-container') || document.getElementById('api-pond')?.closest('.filepond-field, [vibe\\\\:filepond]');\n        return el?._x_dataStack?.find(s => s && (s.pond || s.browse));\n    }\n}\" class=\"space-y-3\">\n    <vibe:filepond id=\"api-pond\" name=\"api_pond\" label=\"Small Dropzone\" size=\"sm\" />\n    <div class=\"flex items-center gap-2\">\n        <vibe:button type=\"button\" variant=\"secondary\" @click=\"pondRef()?.browse()\">\n            Open File Picker\n        </vibe:button>\n        <vibe:button type=\"button\" variant=\"destructive\" @click=\"pondRef()?.clear()\">\n            Clear Files\n        </vibe:button>\n    </div>\n</div>";
    @endphp
    <x-docs.ui.section
        id="kontrol-programatis"
        :title="__('docs/filepond.programmatic.title')"
        :description="__('docs/filepond.programmatic.desc')"
        divider
    >

                <vibe:preview :title="__('docs/filepond.programmatic.preview_title')" :code="$demoProgrammaticCode">
                    <div class="w-full max-w-lg" x-data="{
                        pondRef() {
                            var el = document.getElementById('api-pond-container') || document.getElementById('api-pond')?.closest('.filepond-field, [vibe\\:filepond]');
                            return el?._x_dataStack?.find(s => s && (s.pond || s.browse));
                        }
                    }">
                        <vibe:filepond id="api-pond" name="api_pond" :label="__('docs/filepond.programmatic.label_sm')" size="sm" demo />
                        <div class="flex items-center gap-2 mt-3">
                            <vibe:button type="button" variant="secondary" @click="pondRef()?.browse()">
                                <svg class="size-3.5 mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z" />
                                </svg>
                                {{ __('docs/filepond.programmatic.btn_browse') }}
                            </vibe:button>
                            <vibe:button type="button" variant="destructive" @click="pondRef()?.clear()">
                                <svg class="size-3.5 mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18m-2 0v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6m3 0V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                </svg>
                                {{ __('docs/filepond.programmatic.btn_clear') }}
                            </vibe:button>
                        </div>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. Presigned URL Direct-to-Cloud Upload (S3, Cloudflare R2, MinIO) --}}
    <x-docs.ui.section
        id="presigned-url"
        :title="__('docs/filepond.presigned.title')"
        :description="__('docs/filepond.presigned.desc')"
        divider
    >

                <vibe:preview :title="__('docs/filepond.presigned.preview_title')">
                    <vibe:preview.code>
                        <div class="flex items-center gap-2 p-3.5 rounded-xl border border-border/80 bg-muted/30">
                            <span class="text-xs font-semibold text-foreground">Direct Cloud Upload</span>
                            <\vibe:badge variant="success" size="xs" class="rounded-full">S3 / R2 PUT</\vibe:badge>
                        </div>

                        <\vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" class="space-y-3">
                            <\vibe:filepond protect-upload name="cloud_file" label="Cloud File" description="Uploads directly to S3 / R2 via presigned PUT URL." presign-url="{{ route('docs.filepond.presigned') }}" presign-method="PUT" max-file-size="500MB" />
                            <div class="flex justify-end pt-1">
                                <\vibe:button type="submit" variant="primary">Submit Upload</\vibe:button>
                            </div>
                        </\vibe:form>
                    </vibe:preview.code>
                    <div class="w-full max-w-xl space-y-4">
                        {{-- Cloud Service Pill Banner --}}
                        <div class="flex items-center justify-between p-3.5 rounded-xl border border-border/80 bg-muted/30 backdrop-blur-xs">
                            <div class="flex items-center gap-3">
                                <div class="p-2 rounded-lg bg-primary/10 text-primary">
                                    <svg class="size-4.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 0 1 2.5 8.242" />
                                        <path d="M12 12v9" />
                                        <path d="m16 16-4-4-4 4" />
                                    </svg>
                                </div>
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-semibold text-foreground">{{ __('docs/filepond.presigned.pill_title') }}</span>
                                        <vibe:badge variant="success" size="xs" class="rounded-full">
                                            S3 / R2 PUT
                                        </vibe:badge>
                                    </div>
                                    <p class="text-[11px] text-muted-foreground">{{ __('docs/filepond.presigned.pill_desc') }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Standalone Presigned FilePond Form Instance --}}
                        <vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" class="space-y-3">
                            <vibe:filepond protect-upload name="cloud_file" :label="__('docs/filepond.presigned.label')" :description="__('docs/filepond.presigned.description')" presign-url="{{ route('docs.filepond.presigned') }}" max-file-size="500MB" />
                            <div class="flex justify-end pt-1">
                                <vibe:button type="submit" variant="primary">
                                    <svg class="size-3.5 mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m22 2-7 20-4-9-9-4Z" />
                                        <path d="M22 2 11 13" />
                                    </svg>
                                    {{ __('docs/filepond.presigned.submit_btn') }}
                                </vibe:button>
                            </div>
                        </vibe:form>

                        {{-- Real-Time Cloud Upload Monitor Card --}}
                        {{-- <vibe:card class="p-3.5 space-y-2.5 text-xs shadow-xs transition-all" x-data="{
                            state: 'idle',
                            fileName: '',
                            fileSize: '',
                            progress: 0,
                            s3Key: '',
                            errorMessage: '',
                            formatBytes(bytes) {
                                if (!bytes || bytes === 0) return '0 B';
                                const k = 1024;
                                const sizes = ['B', 'KB', 'MB', 'GB'];
                                const i = Math.floor(Math.log(bytes) / Math.log(k));
                                return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
                            }
                        }" @vibe-filepond-presigned-start.window="
                                state = 'uploading';
                                fileName = $event.detail.name;
                                fileSize = formatBytes($event.detail.size);
                                progress = 0;
                                s3Key = '';
                                errorMessage = '';
                            " @vibe-filepond-presigned-progress.window="
                                state = 'uploading';
                                progress = $event.detail.percentage || 0;
                            " @vibe-filepond-presigned-success.window="
                                state = 'success';
                                progress = 100;
                                s3Key = $event.detail.key;
                            " @vibe-filepond-presigned-error.window="
                                state = 'error';
                                errorMessage = $event.detail.error || 'Gagal mengunggah berkas';
                            " @vibe-filepond-presigned-revert.window="
                                state = 'idle';
                                progress = 0;
                                s3Key = '';
                            ">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="relative flex size-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75" :class="{
                                            'bg-success': state === 'idle' || state === 'success',
                                            'bg-primary': state === 'uploading',
                                            'bg-destructive': state === 'error'
                                        }"></span>
                                        <span class="relative inline-flex rounded-full size-2" :class="{
                                            'bg-success': state === 'idle' || state === 'success',
                                            'bg-primary': state === 'uploading',
                                            'bg-destructive': state === 'destructive'
                                        }"></span>
                                    </span>
                                    <span class="font-semibold text-foreground">Status Sinkronisasi Cloud:</span>
                                </div>

                                <template x-if="state === 'idle'">
                                    <span class="inline-flex items-center gap-1 font-medium text-muted-foreground text-[11px]">
                                        <svg class="size-3.5 text-success" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                        Siap mengunggah langsung ke storage
                                    </span>
                                </template>

                                <template x-if="state === 'uploading'">
                                    <span class="inline-flex items-center gap-1.5 font-semibold text-primary text-[11px]">
                                        <svg class="size-3.5 animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 12a9 9 0 1 1-6.219-8.56" />
                                        </svg>
                                        Mengunggah direct PUT... <span class="font-mono" x-text="progress + '%'"></span>
                                    </span>
                                </template>

                                <template x-if="state === 'success'">
                                    <span class="inline-flex items-center gap-1 font-semibold text-success text-[11px]">
                                        <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12" />
                                        </svg>
                                        Tersimpan di Cloud Bucket
                                    </span>
                                </template>

                                <template x-if="state === 'error'">
                                    <span class="inline-flex items-center gap-1 font-semibold text-destructive text-[11px]" x-text="errorMessage"></span>
                                </template>
                            </div>
                            <div x-show="state === 'uploading'" x-transition class="space-y-1 pt-1">
                                <div class="w-full bg-muted rounded-full h-2 overflow-hidden p-0.5">
                                    <div class="bg-linear-to-r from-primary to-success h-full rounded-full transition-all duration-150" :style="'width: ' + progress + '%'"></div>
                                </div>
                                <div class="flex justify-between text-[11px] text-muted-foreground font-mono">
                                    <span class="truncate max-w-64" x-text="fileName + (fileSize ? ' (' + fileSize + ')' : '')"></span>
                                    <span x-text="progress + '%'"></span>
                                </div>
                            </div>
                            <div x-show="state === 'success'" x-transition class="p-2.5 rounded-lg bg-success/10 border border-success/20 text-success space-y-1.5">
                                <div class="flex items-center justify-between text-[11px] font-medium">
                                    <span>Cloud Object Key (Disimpan di Form):</span>
                                    <vibe:badge variant="success" size="xs">Direct PUT Validated</vibe:badge>
                                </div>
                                <div class="font-mono text-[11px] break-all select-all font-semibold bg-background/50 p-2 rounded border border-success/20" x-text="s3Key"></div>
                            </div>
                        </vibe:card> --}}



                    </div>
                </vibe:preview>

                {{-- Backend Example Alert & Code Block --}}
                <vibe:card class="space-y-3">
                    <div class="flex items-center gap-2">
                        <svg class="size-5 text-primary" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                        <h3 class="font-semibold text-sm text-foreground">{{ __('docs/filepond.presigned.backend_title') }}</h3>
                    </div>
                    <p class="text-xs text-muted-foreground leading-relaxed">
                        {{ __('docs/filepond.presigned.backend_desc') }}
                    </p>

                    <vibe:highlight language="php">
                        // App\Http\Controllers\FilepondController.php
    public function presigned(Request $request)
    {
        // Validasi dilakukan oleh Controller di sisi backend
        $request->validate([
            'filename' => ['required', 'string'],
            'type' => ['nullable', 'string'],
            'size' => ['required', 'integer', 'max:' . (50 * 1024 * 1024)], // Maks 50MB
        ]);

        $rawFilename = $request->filename ?? Str::random(10);
        $extension = pathinfo($rawFilename, PATHINFO_EXTENSION);
        $hashedName = hash('sha256', $rawFilename . microtime()) . ($extension ? '.' . $extension : '');
        
        $url = Storage::temporaryUploadUrl('public/presigned/' . $hashedName, now()->addMinutes(15));

        return response()->json([
            'url' => $url,
        ]);
    }
                    </vibe:highlight>
                </vibe:card>
    </x-docs.ui.section>

    {{-- 9. Preloaded / Existing Files (Form Edit - File Exist) --}}
    <x-docs.ui.section
        id="berkas-tersimpan"
        :title="__('docs/filepond.existing_files_section.title')"
        :description="__('docs/filepond.existing_files_section.desc')"
        divider
    >

                <x-docs.ui.callout
                    variant="info"
                    :title="__('docs/filepond.existing_files_section.info_keys_title')"
                    :description="__('docs/filepond.existing_files_section.info_keys')"
                />

                {{-- Demo 1: Multiple Existing Files (S3 PDF & Image) --}}
                <vibe:preview :title="__('docs/filepond.existing_files_section.preview_multiple_title')">
                    <vibe:preview.code>
                        <\vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <\vibe:filepond 
                                name="documents" 
                                label="Lampiran Dokumen Proyek" 
                                description="Berkas yang tersimpan di S3/Cloud Storage dimuat secara otomatis dan dapat diunduh."
                                :files="$existingFiles" 
                                multiple 
                            />
                            <div class="flex justify-end pt-1">
                                <\vibe:button type="submit" variant="primary">
                                    {{ __('docs/filepond.existing_files_section.btn_submit') }}
                                </\vibe:button>
                            </div>
                        </\vibe:form>
                    </vibe:preview.code>
                    <div class="w-full max-w-xl">
                        <vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <vibe:filepond 
                                name="documents" 
                                label="Lampiran Dokumen Proyek" 
                                description="Berkas yang tersimpan di S3/Cloud Storage dimuat secara otomatis dan dapat diunduh."
                                :files="$existingFiles" 
                                multiple 
                            />
                            <div class="flex justify-end pt-1">
                                <vibe:button type="submit" variant="primary">
                                    <svg class="size-3.5 mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m22 2-7 20-4-9-9-4Z" />
                                        <path d="M22 2 11 13" />
                                    </svg>
                                    {{ __('docs/filepond.existing_files_section.btn_submit') }}
                                </vibe:button>
                            </div>
                        </vibe:form>
                    </div>
                </vibe:preview>

                {{-- Demo 2: Avatar Mode dengan Existing File --}}
                <vibe:preview :title="__('docs/filepond.existing_files_section.preview_avatar_title')">
                    <vibe:preview.code>
                        <\vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <\vibe:filepond 
                                name="avatar" 
                                label="Foto Profil" 
                                avatar 
                                :files="$existingAvatar" 
                            />
                            <div class="flex justify-center pt-1">
                                <\vibe:button type="submit" variant="primary">
                                    {{ __('docs/filepond.existing_files_section.btn_submit') }}
                                </\vibe:button>
                            </div>
                        </\vibe:form>
                    </vibe:preview.code>
                    <div class="w-full max-w-sm mx-auto flex flex-col items-center">
                        <vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="w-full space-y-3">
                            <vibe:filepond 
                                name="avatar" 
                                label="Foto Profil" 
                                avatar 
                                :files="$existingAvatar" 
                            />
                            <div class="flex justify-center pt-1">
                                <vibe:button type="submit" variant="primary">
                                    <svg class="size-3.5 mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m22 2-7 20-4-9-9-4Z" />
                                        <path d="M22 2 11 13" />
                                    </svg>
                                    {{ __('docs/filepond.existing_files_section.btn_submit') }}
                                </vibe:button>
                            </div>
                        </vibe:form>
                    </div>
                </vibe:preview>

                {{-- Panduan Penggunaan dalam Model Eloquent / Controller --}}
                <vibe:card class="p-5 space-y-3 border-border/80">
                    <div class="space-y-1">
                        <h3 class="text-sm font-bold text-foreground">{{ __('docs/filepond.existing_files_section.eloquent_title') }}</h3>
                        <p class="text-xs text-muted-foreground">
                            {!! \App\Support\DocsText::inline(__('docs/filepond.existing_files_section.eloquent_desc')) !!}
                        </p>
                    </div>

                    @php
                        $editFormBladeCode = <<<'BLADE'
{{-- resources/views/users/edit.blade.php --}}
<vibe:form action="{{ route('profile.update', $user) }}" method="POST" enctype="multipart/form-data">
    @method('PUT')

    {{-- 1. Single File (Avatar Profil dari Cloud Storage S3 / Local) --}}
    <vibe:filepond 
        name="avatar" 
        label="Foto Profil" 
        avatar 
        :files="$user->avatar_url" 
    />

    {{-- 2. Multiple Files (Lampiran Dokumen Proyek) --}}
    <vibe:filepond 
        name="attachments" 
        label="Lampiran Berkas" 
        :files="$project->documents->pluck('file_url')->toArray()" 
        multiple 
    />

    <vibe:button type="submit" variant="primary">Simpan Perubahan</vibe:button>
</vibe:form>
BLADE;
                    @endphp
                    <vibe:highlight language="blade" :code="$editFormBladeCode" />
                </vibe:card>
    </x-docs.ui.section>

    {{-- 10. Reorder Berkas --}}
    <x-docs.ui.section
        id="reorder-berkas"
        :title="__('docs/filepond.reorder_section.title')"
        :description="__('docs/filepond.reorder_section.desc')"
        divider
    >

                <x-docs.ui.callout
                    variant="info"
                    :title="__('docs/filepond.reorder_section.concept_title')"
                    :description="__('docs/filepond.reorder_section.concept_desc')"
                />

                <vibe:preview :title="__('docs/filepond.reorder_section.preview_title')">
                    <vibe:preview.code>
                        <\vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <\vibe:filepond
                                name="gallery"
                                label="{{ __('docs/filepond.reorder_section.label') }}"
                                description="{{ __('docs/filepond.reorder_section.description') }}"
                                multiple
                                reorder
                                :files="$existingFiles"
                            />
                            <div class="flex justify-end pt-1">
                                <\vibe:button type="submit" variant="primary">
                                    {{ __('docs/filepond.reorder_section.submit_btn') }}
                                </\vibe:button>
                            </div>
                        </\vibe:form>
                    </vibe:preview.code>
                    <div class="w-full max-w-lg">
                        <vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <vibe:filepond
                                name="gallery"
                                :label="__('docs/filepond.reorder_section.label')"
                                :description="__('docs/filepond.reorder_section.description')"
                                multiple
                                reorder
                                :files="$existingFiles"
                            />
                            <div class="flex justify-end pt-1">
                                <vibe:button type="submit" variant="primary">
                                    <svg class="size-3.5 mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m22 2-7 20-4-9-9-4Z" />
                                        <path d="M22 2 11 13" />
                                    </svg>
                                    {{ __('docs/filepond.reorder_section.submit_btn') }}
                                </vibe:button>
                            </div>
                        </vibe:form>
                    </div>
                </vibe:preview>

                @php
                    $reorderControllerCode = <<<'PHP'
namespace App\Http\Controllers;

use App\Models\Product;
use App\Traits\HandlesOrderedUploads;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductGalleryController extends Controller
{
    use HandlesOrderedUploads;

    /**
     * Memperbarui galeri produk dan menyinkronkan urutan berkas lama serta berkas baru.
     */
    public function update(Request $request, Product $product)
    {
        // 1. Gabungkan $_POST dan $_FILES dengan urutan numerik visual UI
        $payload = $this->mergeInputsAndFiles($request->input(), $request->allFiles());
        $gallery = $payload['gallery'] ?? [];

        DB::transaction(function () use ($product, $gallery) {
            $activePaths = [];

            foreach ($gallery as $orderIndex => $item) {
                if ($item instanceof UploadedFile) {
                    // === A. BERKAS BARU DIUNGGAH ===
                    // Simpan file fisik ke storage (disk 'public' atau 's3')
                    $path = $item->store('products/gallery', 'public');
                    $activePaths[] = $path;

                    // Buat record baru di database dengan posisi sort_order
                    $product->images()->create([
                        'path' => $path,
                        'sort_order' => $orderIndex,
                    ]);
                } elseif (is_string($item) && !empty($item)) {
                    // === B. BERKAS LAMA YANG DIPERTAHANKAN ===
                    // Bersihkan prefix domain jika $item berupa URL absolut
                    $storagePrefix = Storage::disk('public')->url('');
                    $path = str_replace($storagePrefix, '', $item);
                    $activePaths[] = $path;

                    // Perbarui sort_order pada berkas lama
                    $product->images()
                        ->where('path', $path)
                        ->orWhere('path', $item)
                        ->update(['sort_order' => $orderIndex]);
                }
            }

            // === C. HAPUS BERKAS YANG DIKELUARKAN DARI UI ===
            // Berkas lama yang tidak ada di daftar $activePaths berarti telah dihapus pengguna di FilePond
            $deletedImages = $product->images()
                ->whereNotIn('path', $activePaths)
                ->get();

            foreach ($deletedImages as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
        });

        return redirect()->back()->with('success', 'Galeri berhasil disimpan sesuai urutan!');
    }
}
PHP;

                    $reorderTraitCode = <<<'PHP'
namespace App\Traits;

use Illuminate\Http\UploadedFile;

trait HandlesOrderedUploads
{
    /**
     * Menggabungkan request input ($request->input()) dan uploaded files ($request->allFiles())
     * dengan aman, mempertahankan indeks numerik sesuai urutan visual di antarmuka (0, 1, 2, ...).
     */
    public function mergeInputsAndFiles(array $input, array $files): array
    {
        $merged = $input;

        foreach ($files as $key => $fileVal) {
            if (!isset($merged[$key])) {
                $merged[$key] = $fileVal;
            } elseif (is_array($merged[$key]) && is_array($fileVal)) {
                $keyIntersection = array_intersect_key($merged[$key], $fileVal);
                if (empty($keyIntersection)) {
                    $merged[$key] = $fileVal + $merged[$key];
                    ksort($merged[$key], SORT_NUMERIC);
                    $merged[$key] = array_values($merged[$key]);
                } elseif (array_is_list($merged[$key]) && array_is_list($fileVal)) {
                    $merged[$key] = array_merge($merged[$key], $fileVal);
                } else {
                    $merged[$key] = $this->mergeInputsAndFiles($merged[$key], $fileVal);
                    ksort($merged[$key], SORT_NUMERIC);
                    $merged[$key] = array_values($merged[$key]);
                }
            } elseif (is_array($merged[$key])) {
                $merged[$key][] = $fileVal;
            } else {
                $merged[$key] = [$merged[$key], $fileVal];
            }
        }

        return $merged;
    }
}
PHP;

                    $reorderQuickTipCode = <<<'PHP'
// Alternatif cepat satu baris di Controller khusus field 'gallery' tunggal:
$gallery = $request->file('gallery', []) + $request->input('gallery', []);
ksort($gallery, SORT_NUMERIC);
$gallery = array_values($gallery);
PHP;

                    $reorderValidationCode = <<<'PHP'
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class UpdateProductGalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'gallery' => ['nullable', 'array'],
            'gallery.*' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    // Validasi berkas baru (UploadedFile)
                    if ($value instanceof UploadedFile) {
                        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
                        if (!in_array($value->getMimeType(), $allowedMimes)) {
                            $fail("Item {$attribute} harus berupa gambar (JPG, PNG, WEBP).");
                        }

                        if ($value->getSize() > 5 * 1024 * 1024) { // Maks 5 MB
                            $fail("Ukuran berkas {$attribute} tidak boleh lebih dari 5MB.");
                        }
                    } elseif (!is_string($value)) {
                        $fail("Data berkas pada {$attribute} tidak valid.");
                    }
                },
            ],
        ];
    }
}
PHP;

                    $reorderBladeCode = '{{-- resources/views/products/edit.blade.php --}}' . "\n"
                        . '@' . "php\n"
                        . '    // Ambil gambar yang sudah ada dari database terurut sort_order' . "\n"
                        . '    $existingGallery = $product->images()' . "\n"
                        . '        ->orderBy(\'sort_order\', \'asc\')' . "\n"
                        . '        ->get()' . "\n"
                        . '        ->map(fn($img) => Storage::disk(\'public\')->url($img->path))' . "\n"
                        . '        ->toArray();' . "\n"
                        . '@' . "endphp\n\n"
                        . '<\vibe:form action="{{ route(\'products.gallery.update\', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-4">' . "\n"
                        . '    @' . "method('PUT')\n\n"
                        . '    <\vibe:filepond' . "\n"
                        . '        name="gallery"' . "\n"
                        . '        label="Foto Galeri Produk"' . "\n"
                        . '        description="Seret kartu gambar atau klik panah untuk mengatur urutan susunan foto."' . "\n"
                        . '        multiple' . "\n"
                        . '        reorder' . "\n"
                        . '        :files="$existingGallery"' . "\n"
                        . '        accepted-file-types="image/jpeg, image/png, image/webp"' . "\n"
                        . '        max-file-size="5MB"' . "\n"
                        . '    />' . "\n\n"
                        . '    <div class="flex justify-end pt-2">' . "\n"
                        . '        <\vibe:button type="submit" variant="primary">' . "\n"
                        . '            Simpan Perubahan Galeri' . "\n"
                        . '        </\vibe:button>' . "\n"
                        . '    </div>' . "\n"
                        . '</\vibe:form>';

                    $reorderMigrationCode = <<<'PHP'
// 1. database/migrations/2026_01_01_000001_create_product_images_table.php
Schema::create('product_images', function (Blueprint $table) {
    $table->id();
    $table->foreignId('product_id')->constrained()->cascadeOnDelete();
    $table->string('path'); // Lokasi path berkas di storage
    $table->unsignedInteger('sort_order')->default(0); // Posisi indeks urutan (0, 1, 2, ...)
    $table->timestamps();
});

// 2. app/Models/Product.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order', 'asc');
    }
}
PHP;

                    $reorderJsonTipCode = <<<'PHP'
// Pendekatan alternatif: Menyimpan daftar path langsung ke kolom JSON 'gallery_paths'
$finalPaths = [];
foreach ($gallery as $item) {
    if ($item instanceof UploadedFile) {
        $finalPaths[] = $item->store('products', 'public');
    } elseif (is_string($item)) {
        $finalPaths[] = $item;
    }
}
$product->update(['gallery_paths' => $finalPaths]);
PHP;
                @endphp

                <vibe:tabs default="controller" layout="rows" variant="pill" class="space-y-4">
                    <vibe:tabs.list class="flex-wrap">
                        <vibe:tabs.tab name="controller">
                            <x-slot:icon>
                                <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            </x-slot:icon>
                            {{ __('docs/filepond.reorder_section.tab_controller') }}
                        </vibe:tabs.tab>
                        <vibe:tabs.tab name="trait">
                            <x-slot:icon>
                                <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16.5 9.4 7.55 4.24a1.78 1.78 0 0 0-2.5 1.55v12.42a1.78 1.78 0 0 0 2.5 1.55L16.5 14.6a1.78 1.78 0 0 0 0-3.2z"/></svg>
                            </x-slot:icon>
                            {{ __('docs/filepond.reorder_section.tab_trait') }}
                        </vibe:tabs.tab>
                        <vibe:tabs.tab name="validation">
                            <x-slot:icon>
                                <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>
                            </x-slot:icon>
                            {{ __('docs/filepond.reorder_section.tab_validation') }}
                        </vibe:tabs.tab>
                        <vibe:tabs.tab name="blade">
                            <x-slot:icon>
                                <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                            </x-slot:icon>
                            {{ __('docs/filepond.reorder_section.tab_blade') }}
                        </vibe:tabs.tab>
                        <vibe:tabs.tab name="migration">
                            <x-slot:icon>
                                <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"/></svg>
                            </x-slot:icon>
                            {{ __('docs/filepond.reorder_section.tab_migration') }}
                        </vibe:tabs.tab>
                    </vibe:tabs.list>

                    {{-- Tab 1: Controller & Eloquent --}}
                    <vibe:tabs.panel name="controller">
                        <vibe:card class="p-5 space-y-3">
                            <div class="space-y-1">
                                <h3 class="text-sm font-semibold text-foreground">{{ __('docs/filepond.reorder_section.controller_card_title') }}</h3>
                                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/filepond.reorder_section.controller_card_desc')) !!}</p>
                            </div>
                            <vibe:highlight language="php" :code="$reorderControllerCode" />
                        </vibe:card>
                    </vibe:tabs.panel>

                    {{-- Tab 2: Trait HandlesOrderedUploads --}}
                    <vibe:tabs.panel name="trait">
                        <vibe:card class="p-5 space-y-4">
                            <div class="space-y-1">
                                <h3 class="text-sm font-semibold text-foreground">{{ __('docs/filepond.reorder_section.trait_card_title') }}</h3>
                                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/filepond.reorder_section.trait_card_desc')) !!}</p>
                            </div>
                            <vibe:highlight language="php" :code="$reorderTraitCode" />

                            {{-- Quick Tip One-Liner --}}
                            <div class="p-4 rounded-xl border border-border/70 bg-muted/30 space-y-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-semibold text-foreground">{{ __('docs/filepond.reorder_section.quick_tip_title') }}</span>
                                    <vibe:badge variant="secondary" size="xs">Shortcut</vibe:badge>
                                </div>
                                <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/filepond.reorder_section.quick_tip_desc') }}</p>
                                <vibe:highlight language="php" :code="$reorderQuickTipCode" />
                            </div>
                        </vibe:card>
                    </vibe:tabs.panel>

                    {{-- Tab 3: Form Request Validation --}}
                    <vibe:tabs.panel name="validation">
                        <vibe:card class="p-5 space-y-3">
                            <div class="space-y-1">
                                <h3 class="text-sm font-semibold text-foreground">{{ __('docs/filepond.reorder_section.validation_card_title') }}</h3>
                                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/filepond.reorder_section.validation_card_desc')) !!}</p>
                            </div>
                            <vibe:highlight language="php" :code="$reorderValidationCode" />
                        </vibe:card>
                    </vibe:tabs.panel>

                    {{-- Tab 4: Blade View --}}
                    <vibe:tabs.panel name="blade">
                        <vibe:card class="p-5 space-y-3">
                            <div class="space-y-1">
                                <h3 class="text-sm font-semibold text-foreground">{{ __('docs/filepond.reorder_section.blade_card_title') }}</h3>
                                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/filepond.reorder_section.blade_card_desc')) !!}</p>
                            </div>
                            <vibe:highlight language="blade" :code="$reorderBladeCode" />
                        </vibe:card>
                    </vibe:tabs.panel>

                    {{-- Tab 5: Migration & Model --}}
                    <vibe:tabs.panel name="migration">
                        <vibe:card class="p-5 space-y-4">
                            <div class="space-y-1">
                                <h3 class="text-sm font-semibold text-foreground">{{ __('docs/filepond.reorder_section.migration_card_title') }}</h3>
                                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/filepond.reorder_section.migration_card_desc')) !!}</p>
                            </div>
                            <vibe:highlight language="php" :code="$reorderMigrationCode" />

                            {{-- JSON Column Alternative --}}
                            <div class="p-4 rounded-xl border border-border/70 bg-muted/30 space-y-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-semibold text-foreground">{{ __('docs/filepond.reorder_section.json_tip_title') }}</span>
                                    <vibe:badge variant="warning" size="xs">Alternative</vibe:badge>
                                </div>
                                <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/filepond.reorder_section.json_tip_desc') }}</p>
                                <vibe:highlight language="php" :code="$reorderJsonTipCode" />
                            </div>
                        </vibe:card>
                    </vibe:tabs.panel>
                </vibe:tabs>
    </x-docs.ui.section>

    {{-- 11. Form Submission & Backend Controller --}}
    <x-docs.ui.section
        id="form-controller"
        :title="__('docs/filepond.form_controller.title')"
        :description="__('docs/filepond.form_controller.desc')"
        divider
    >

                <x-docs.ui.callout
                    variant="warning"
                    :title="__('docs/filepond.form_controller.protect_title')"
                    :description="__('docs/filepond.form_controller.protect_desc')"
                />

                <vibe:preview :title="__('docs/filepond.form_controller.preview_title')">
                    <vibe:preview.code>
                        <\vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-4 max-w-lg">
                            <\vibe:filepond name="dokumen_test" label="{{ __('docs/filepond.form_controller.doc_label') }}" max-file-size="5MB" />

                            <div class="flex justify-end pt-2">
                                <\vibe:button type="submit" variant="primary">
                                    {{ __('docs/filepond.form_controller.submit_btn') }}
                                </\vibe:button>
                            </div>
                        </\vibe:form>
                    </vibe:preview.code>
                    <div class="w-full max-w-lg">
                        <vibe:form action="{{ route('docs.filepond.request_test') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            <vibe:filepond id="doc-test" name="dokumen_test" :label="__('docs/filepond.form_controller.doc_label')" max-file-size="5MB" />

                            <div class="flex justify-end pt-2">
                                <vibe:button type="submit" variant="primary">
                                    <svg class="size-3.5 mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m22 2-7 20-4-9-9-4Z" />
                                        <path d="M22 2 11 13" />
                                    </svg>
                                    {{ __('docs/filepond.form_controller.submit_btn') }}
                                </vibe:button>
                            </div>
                        </vibe:form>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 12. Livewire Integration --}}
    <x-docs.ui.section
        id="integrasi-livewire"
        :title="__('docs/filepond.livewire.title')"
        :description="__('docs/filepond.livewire.desc')"
        divider
    >

                <vibe:card class="space-y-4">
                    <vibe:highlight language="php">
                        namespace App\Livewire;

                        use Livewire\Component;
                        use Livewire\WithFileUploads;

                        class UploadGallery extends Component
                        {
                        use WithFileUploads;

                        public $photos = [];

                        public function save()
                        {
                        $this->validate([
                        'photos.*' => 'image|max:5120', // 5MB Max
                        ]);

                        foreach ($this->photos as $photo) {
                        $photo->store('gallery', 'public');
                        }

                        $this->reset('photos');
                        session()->flash('message', 'Foto berhasil disimpan.');
                        }

                        public function render()
                        {
                        return view('livewire.upload-gallery');
                        }
                        }
                    </vibe:highlight>

                    @php
                        $livewireBladeCode = <<<'BLADE'
                        <form wire:submit="save">
                            <vibe:filepond
                                wire:model="photos"
                                label="Foto Galeri"
                                multiple
                                max-files="5"
                                accepted-file-types="image/*"
                            />

                            <vibe:button type="submit" class="mt-4">Save Gallery</vibe:button>
                        </form>
                        BLADE;
                    @endphp
                    <vibe:highlight language="blade" :code="$livewireBladeCode" />
                </vibe:card>
    </x-docs.ui.section>

    {{-- 13. Manajemen Event & Pelacakan Berkas (vibe-filepond) --}}
    <x-docs.ui.section
        id="event-filepond"
        :title="__('docs/filepond.events.title')"
        :description="__('docs/filepond.events.desc')"
        divider
    >

                {{-- Tabel Event & Aksi --}}
                <x-docs.ui.props-table
                    mode="events"
                    :headers="[
                        __('docs/filepond.events.table.columns.event'),
                        __('docs/filepond.events.table.columns.target'),
                        __('docs/filepond.events.table.columns.desc'),
                    ]"
                    :items="[
                        ['add', 'Window & Element', __('docs/filepond.events.table.items.add')],
                        ['start', 'Window & Element', __('docs/filepond.events.table.items.start')],
                        ['progress', 'Window & Element', __('docs/filepond.events.table.items.progress')],
                        ['success', 'Window & Element', __('docs/filepond.events.table.items.success')],
                        ['revert', 'Window & Element', __('docs/filepond.events.table.items.revert')],
                        ['abort', 'Window & Element', __('docs/filepond.events.table.items.abort')],
                        ['remove', 'Window & Element', __('docs/filepond.events.table.items.remove')],
                        ['error', 'Window & Element', __('docs/filepond.events.table.items.error')],
                    ]"
                />

                {{-- Card Struktur Payload Event --}}
                <div class="space-y-3">
                    <h3 class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/filepond.events.payload_title')) !!}</h3>
                    <p class="text-xs text-muted-foreground">
                        {{ __('docs/filepond.events.payload_desc') }}
                    </p>
                    <vibe:card class="space-y-3 bg-muted/30">
                        <vibe:highlight language="javascript">
                            // Objek $event.detail yang dikirimkan pada setiap event
                            {
                            id: 'avatar', // [string] ID komponen FilePond (contoh: id="avatar")
                            name: 'avatar_input', // [string] Nilai atribut name input form
                            event: 'success', // [string] Jenis aksi ('add', 'start', 'progress', 'success', 'revert', 'abort', 'remove', 'error')
                            file: File, // [File|null] Objek berkas native JavaScript (name, size, type)
                            filename: 'profil.png', // [string] Nama berkas yang sedang diproses
                            size: 1048576, // [number] Ukuran berkas dalam bytes
                            type: 'image/png', // [string] Format MIME type
                            progress: 100, // [number] Persentase upload real-time (0 hingga 100)
                            loaded: 1048576, // [number] Jumlah bytes yang telah terkirim
                            total: 1048576, // [number] Total ukuran berkas dalam bytes
                            key: 'uploads/foto.jpg', // [string|null] Storage key cloud storage (S3 / R2 / GCS)
                            keys: ['...'], // [array] Seluruh storage key berkas yang telah terunggah
                            error: null, // [string|object|null] Pesan/objek error jika terjadi galat
                            pond: FilePondInstance // [object] Instance FilePond aktif untuk kontrol manual
                            }
                        </vibe:highlight>
                    </vibe:card>
                </div>

                @php
$eventPatternACode = <<<'BLADE'
<div @vibe-filepond.window="
    if ($event.detail.id === 'avatar') {
        if ($event.detail.event === 'success') {
            console.log('Avatar sukses:', $event.detail.key);
        }
        if ($event.detail.event === 'revert') {
            console.log('Avatar dibatalkan:', $event.detail.key);
        }
    }
">
    <vibe:filepond id="avatar" name="avatar" />
</div>
BLADE;

$eventPatternBCode = <<<'BLADE'
<div 
    @vibe-filepond:success.window="
        if ($event.detail.id === 'dokumen') {
            alert('Upload tuntas: ' + $event.detail.filename);
        }
    "
    @vibe-filepond:revert.window="
        if ($event.detail.id === 'dokumen') {
            alert('Berkas dibatalkan: ' + $event.detail.key);
        }
    "
>
    <vibe:filepond id="dokumen" name="doc" />
</div>
BLADE;

$eventPatternCCode = <<<'BLADE'
<vibe:filepond 
    id="profil" 
    name="foto"
    @file-add="console.log('Berkas dipilih:', $event.detail.filename)"
    @file-success="console.log('Selesai:', $event.detail.key)"
    @file-revert="console.log('Dibatalkan:', $event.detail.key)"
    @file-error="alert('Gagal: ' + $event.detail.error)"
/>
BLADE;

$eventPatternDCode = <<<'JS'
window.addEventListener('vibe-filepond', (event) => {
    const { id, event: action, filename, key } = event.detail;

    if (id === 'avatar' && action === 'revert') {
        console.warn('Hapus foto dari storage:', key);
    }
});
JS;

$recipe1Code = <<<'BLADE'
<vibe:filepond id="ktp_upload" name="ktp" presign-url="/api/presigned" />
<p id="ktp-status" class="mt-2 text-xs text-muted-foreground"></p>

<script>
window.addEventListener('vibe-filepond', (event) => {
    const { id, event: action, key, filename } = event.detail;
    if (id !== 'ktp_upload') return;

    const statusEl = document.getElementById('ktp-status');

    // 1. Saat berkas sukses diunggah ke storage
    if (action === 'success') {
        statusEl.textContent = `Berkas tersimpan: ${key}`;
        console.log('Upload berhasil:', filename, key);
    }

    // 2. Saat berkas yang sudah diunggah dibatalkan/dihapus oleh pengguna
    if (action === 'revert') {
        // Panggil endpoint API untuk menghapus file di cloud storage/backend
        fetch('/api/storage/delete', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ key })
        });

        statusEl.textContent = 'Berkas telah dibatalkan & dibersihkan dari server.';
        console.warn('Berkas dibatalkan oleh pengguna:', key);
    }
});
</script>
BLADE;

$recipe2Code = <<<'BLADE'
<form id="permohonan-form" action="/simpan-data" method="POST">
    <vibe:filepond id="dokumen_permohonan" name="dokumen" />

    <div class="mt-4 flex justify-end">
        <vibe:button id="btn-submit" type="submit" variant="primary">
            <span id="btn-text">Simpan Permohonan</span>
        </vibe:button>
    </div>
</form>

<script>
const submitBtn = document.getElementById('btn-submit');
const btnText = document.getElementById('btn-text');

window.addEventListener('vibe-filepond', (event) => {
    const { id, event: action } = event.detail;
    if (id !== 'dokumen_permohonan') return;

    // Kunci tombol submit saat proses pengunggahan dimulai
    if (action === 'start') {
        submitBtn.disabled = true;
        btnText.textContent = 'Sedang mengunggah berkas...';
    }

    // Aktifkan kembali saat upload selesai, dibatalkan, atau gagal
    if (['success', 'error', 'abort', 'revert'].includes(action)) {
        submitBtn.disabled = false;
        btnText.textContent = 'Simpan Permohonan';
    }
});
</script>
BLADE;

$recipe3Code = <<<'BLADE'
<vibe:filepond id="video_upload" name="video" presign-url="/api/presigned" />

<!-- Bilah kemajuan kustom Vanilla JS -->
<div id="video-progress-box" class="mt-3 space-y-1 text-xs" style="display: none;">
    <div class="flex justify-between font-medium">
        <span>Mengunggah ke Cloud Storage...</span>
        <span id="video-progress-text">0%</span>
    </div>
    <div class="w-full bg-muted h-2 rounded-full overflow-hidden">
        <div id="video-progress-bar" class="bg-primary h-full transition-all duration-150" style="width: 0%"></div>
    </div>
</div>

<script>
const progressBox = document.getElementById('video-progress-box');
const progressText = document.getElementById('video-progress-text');
const progressBar = document.getElementById('video-progress-bar');

window.addEventListener('vibe-filepond', (event) => {
    const { id, event: action, progress } = event.detail;
    if (id !== 'video_upload') return;

    if (action === 'start') {
        progressBox.style.display = 'block';
        progressBar.style.width = '0%';
        progressText.textContent = '0%';
    }

    if (action === 'progress') {
        progressBar.style.width = `${progress}%`;
        progressText.textContent = `${progress}%`;
    }

    if (action === 'success') {
        progressBar.style.width = '100%';
        progressText.textContent = '100%';
        setTimeout(() => {
            progressBox.style.display = 'none';
        }, 2000);
    }

    if (['abort', 'error', 'revert'].includes(action)) {
        progressBox.style.display = 'none';
    }
});
</script>
BLADE;

$demoLiveMonitorCode = <<<'BLADE'
<div class="space-y-4" x-data="{
    currentAction: 'idle',
    currentFilename: '',
    currentProgress: 0,
    currentKey: null,
    isUploading: false,
    logs: [],
    handleEvent(detail) {
        if (detail.id !== 'demo-event-pond') return;
        if (!detail.event) return; // abaikan event legacy tanpa field 'event' (e.g. vibe-filepond-presigned-success)

        this.currentAction = detail.event;
        this.currentFilename = detail.filename || '-';

        if (detail.event === 'start') {
            this.isUploading = true;
            this.currentProgress = 0;
            this.currentKey = null;
        } else if (detail.event === 'progress') {
            this.isUploading = true;
            this.currentProgress = detail.progress || 0;
        } else if (detail.event === 'success') {
            this.isUploading = false;
            this.currentProgress = 100;
            this.currentKey = detail.key;
        } else if (['abort', 'error', 'revert', 'remove'].includes(detail.event)) {
            this.isUploading = false;
            if (detail.event !== 'revert') {
                this.currentProgress = 0;
            }
        }

        // Perbarui log progres terakhir jika beruntun
        const lastLog = this.logs[0];
        if (detail.event === 'progress' && lastLog && lastLog.action === 'progress') {
            lastLog.detail = detail.progress + '%';
            lastLog.progress = detail.progress;
            lastLog.time = new Date().toLocaleTimeString();
            return;
        }

        let detailText = '';
        if (detail.event === 'progress') detailText = detail.progress + '%';
        else if (detail.event === 'success') detailText = detail.key || 'Selesai';
        else if (detail.event === 'revert') detailText = 'Batal (' + (detail.key || '-') + ')';
        else if (detail.event === 'error') detailText = detail.error || 'Galat';
        else detailText = detail.size ? (detail.size / 1024).toFixed(1) + ' KB' : '-';

        this.logs.unshift({
            time: new Date().toLocaleTimeString(),
            action: detail.event,
            name: detail.filename || '-',
            detail: detailText
        });

        if (this.logs.length > 7) this.logs.pop();
    },
    clearLogs() {
        this.logs = [];
        this.currentAction = 'idle';
        this.currentFilename = '';
        this.currentProgress = 0;
        this.currentKey = null;
        this.isUploading = false;
    }
}" @vibe-filepond.window="handleEvent($event.detail)">

    {{-- Dropzone dengan simulasi upload untuk uji coba event --}}
    <vibe:filepond id="demo-event-pond" name="demo_event" label="Select File to Test Events" :presign-url="route('docs.filepond.presigned')" presign-method="PUT"/>

    {{-- Kartu Status Real-Time & Progress Bar --}}
    <div class="p-4 rounded-xl border border-border bg-card/60 space-y-3">
        <div class="flex items-center justify-between gap-2 border-b border-border/60 pb-3">
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-foreground">Status Aktivitas:</span>
                <span class="text-[11px] font-mono px-2 py-0.5 rounded-full font-bold uppercase"
                    :class="{
                        'bg-muted text-muted-foreground': currentAction === 'idle',
                        'bg-primary/15 text-primary': currentAction === 'add',
                        'bg-amber-500/15 text-amber-600': currentAction === 'start',
                        'bg-sky-500/15 text-sky-600': currentAction === 'progress',
                        'bg-emerald-500/15 text-emerald-600': currentAction === 'success',
                        'bg-rose-500/15 text-rose-600': currentAction === 'revert',
                        'bg-orange-500/15 text-orange-600': currentAction === 'abort',
                        'bg-zinc-500/15 text-zinc-600': currentAction === 'remove',
                        'bg-red-500/15 text-red-600': currentAction === 'error',
                    }"
                    x-text="currentAction">
                </span>
            </div>

            <button type="button" @click="clearLogs" class="text-[11px] text-muted-foreground hover:text-foreground underline cursor-pointer">
                Reset Log
            </button>
        </div>

        {{-- Bilah Kemajuan (tampil dinamis saat upload berlangsung) --}}
        <div x-show="currentProgress > 0 || isUploading" x-transition class="space-y-1.5 pt-1">
            <div class="flex items-center justify-between text-xs font-medium">
                <span class="text-foreground truncate max-w-65" x-text="currentFilename"></span>
                <span class="font-mono text-primary font-bold" x-text="currentProgress + '%'"></span>
            </div>
            <div class="w-full bg-muted h-2 rounded-full overflow-hidden">
                <div class="h-full transition-all duration-200"
                    :class="currentAction === 'success' ? 'bg-emerald-500' : 'bg-primary'"
                    :style="'width: ' + currentProgress + '%'"></div>
            </div>
        </div>

        {{-- Key Penyimpanan Cloud saat Berhasil --}}
        <div x-show="currentKey" x-transition class="text-[11px] font-mono p-2 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 flex items-center justify-between">
            <span>Storage Key:</span>
            <span class="font-bold truncate max-w-70" x-text="currentKey"></span>
        </div>

        {{-- Aliran Riwayat Event --}}
        <div class="space-y-1 pt-1">
            <div class="text-[11px] font-medium text-muted-foreground">Riwayat Event Terakhir:</div>
            <template x-if="logs.length === 0">
                <div class="text-[11px] text-muted-foreground/70 italic py-1">Belum ada event yang tertangkap. Silakan pilih berkas di atas.</div>
            </template>
            <template x-for="(log, idx) in logs" :key="idx">
                <div class="flex items-center justify-between text-[11px] font-mono text-muted-foreground border-t border-border/40 py-1 gap-2">
                    <div class="flex items-center gap-1.5 truncate">
                        <span class="text-[10px] text-muted-foreground/60" x-text="log.time"></span>
                        <span class="px-1.5 py-0.2 rounded text-[10px] font-bold"
                            :class="{
                                'bg-primary/10 text-primary': log.action === 'add',
                                'bg-amber-500/10 text-amber-600': log.action === 'start',
                                'bg-sky-500/10 text-sky-600': log.action === 'progress',
                                'bg-emerald-500/10 text-emerald-600': log.action === 'success',
                                'bg-rose-500/10 text-rose-600': log.action === 'revert',
                                'bg-orange-500/10 text-orange-600': log.action === 'abort',
                                'bg-zinc-500/10 text-zinc-500': log.action === 'remove',
                                'bg-red-500/10 text-red-600': log.action === 'error'
                            }"
                            x-text="'[' + log.action + ']'"></span>
                        <span class="text-foreground truncate max-w-45" x-text="log.name"></span>
                    </div>
                    <span class="text-[10px] shrink-0 font-medium" x-text="log.detail"></span>
                </div>
            </template>
        </div>
    </div>
</div>
BLADE;
                @endphp

                {{-- 4 Pola Mendengarkan Event --}}
                <div class="space-y-3 pt-2">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/filepond.events.ways_title') }}</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <vibe:card class="space-y-2 p-4 text-xs">
                            <div class="font-bold text-foreground flex items-center gap-1.5">
                                <span class="size-2 rounded-full bg-primary inline-block"></span>
                                {{ __('docs/filepond.patterns.pattern_a_title') }}
                            </div>
                            <p class="text-muted-foreground text-[11px]">{!! \App\Support\DocsText::inline(__('docs/filepond.patterns.pattern_a_desc')) !!}</p>
                            <vibe:highlight language="blade" :code="$eventPatternACode" />
                        </vibe:card>

                        <vibe:card class="space-y-2 p-4 text-xs">
                            <div class="font-bold text-foreground flex items-center gap-1.5">
                                <span class="size-2 rounded-full bg-success inline-block"></span>
                                {{ __('docs/filepond.patterns.pattern_b_title') }}
                            </div>
                            <p class="text-muted-foreground text-[11px]">{!! \App\Support\DocsText::inline(__('docs/filepond.patterns.pattern_b_desc')) !!}</p>
                            <vibe:highlight language="blade" :code="$eventPatternBCode" />
                        </vibe:card>

                        <vibe:card class="space-y-2 p-4 text-xs">
                            <div class="font-bold text-foreground flex items-center gap-1.5">
                                <span class="size-2 rounded-full bg-warning inline-block"></span>
                                {{ __('docs/filepond.patterns.pattern_c_title') }}
                            </div>
                            <p class="text-muted-foreground text-[11px]">{!! \App\Support\DocsText::inline(__('docs/filepond.patterns.pattern_c_desc')) !!}</p>
                            <vibe:highlight language="blade" :code="$eventPatternCCode" />
                        </vibe:card>

                        <vibe:card class="space-y-2 p-4 text-xs">
                            <div class="font-bold text-foreground flex items-center gap-1.5">
                                <span class="size-2 rounded-full bg-accent inline-block"></span>
                                {{ __('docs/filepond.patterns.pattern_d_title') }}
                            </div>
                            <p class="text-muted-foreground text-[11px]">{!! \App\Support\DocsText::inline(__('docs/filepond.patterns.pattern_d_desc')) !!}</p>
                            <vibe:highlight language="javascript" :code="$eventPatternDCode" />
                        </vibe:card>
                    </div>
                </div>

                {{-- 3 Resep Kasus Nyata --}}
                <div class="space-y-3 pt-2">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/filepond.events.cookbook_title') }}</h3>

                    {{-- Resep 1: Pembatalan Revert --}}
                    <vibe:card class="space-y-3 p-4 text-xs border-l-4 border-l-destructive">
                        <div class="font-bold text-foreground text-sm">{{ __('docs/filepond.events.recipe_1_title') }}</div>
                        <p class="text-muted-foreground leading-relaxed">
                            {!! \App\Support\DocsText::inline(__('docs/filepond.events.recipe_1_desc')) !!}
                        </p>
                        <vibe:highlight language="blade" :code="$recipe1Code" />
                    </vibe:card>

                    {{-- Resep 2: Auto-Disable Tombol Submit --}}
                    <vibe:card class="space-y-3 p-4 text-xs border-l-4 border-l-primary">
                        <div class="font-bold text-foreground text-sm">{{ __('docs/filepond.events.recipe_2_title') }}</div>
                        <p class="text-muted-foreground leading-relaxed">
                            {!! \App\Support\DocsText::inline(__('docs/filepond.events.recipe_2_desc')) !!}
                        </p>
                        <vibe:highlight language="blade" :code="$recipe2Code" />
                    </vibe:card>

                    {{-- Resep 3: Custom Progress Bar --}}
                    <vibe:card class="space-y-3 p-4 text-xs border-l-4 border-l-success">
                        <div class="font-bold text-foreground text-sm">{{ __('docs/filepond.events.recipe_3_title') }}</div>
                        <p class="text-muted-foreground leading-relaxed">
                            {!! \App\Support\DocsText::inline(__('docs/filepond.events.recipe_3_desc')) !!}
                        </p>
                        <vibe:highlight language="blade" :code="$recipe3Code" />
                    </vibe:card>
                </div>

                {{-- Preview Live Monitor Event --}}
                <div class="pt-2">
                    <vibe:preview :title="__('docs/filepond.events.sandbox_title')" :code="$demoLiveMonitorCode">
                        <div class="w-full max-w-xl space-y-4" x-data="{
                            currentAction: 'idle',
                            currentFilename: '',
                            currentProgress: 0,
                            currentKey: null,
                            isUploading: false,
                            logs: [],
                            handleEvent(detail) {
                                if (detail.id !== 'demo-event-pond') return;
                                if (!detail.event) return; // abaikan event legacy tanpa field 'event'
                        
                                this.currentAction = detail.event;
                                this.currentFilename = detail.filename || '-';
                        
                                if (detail.event === 'start') {
                                    this.isUploading = true;
                                    this.currentProgress = 0;
                                    this.currentKey = null;
                                } else if (detail.event === 'progress') {
                                    this.isUploading = true;
                                    this.currentProgress = detail.progress || 0;
                                } else if (detail.event === 'success') {
                                    this.isUploading = false;
                                    this.currentProgress = 100;
                                    this.currentKey = detail.key;
                                } else if (['abort', 'error', 'revert', 'remove'].includes(detail.event)) {
                                    this.isUploading = false;
                                    if (detail.event !== 'revert') {
                                        this.currentProgress = 0;
                                    }
                                }
                        
                                // Perbarui log progres terakhir jika beruntun
                                const lastLog = this.logs[0];
                                if (detail.event === 'progress' && lastLog && lastLog.action === 'progress') {
                                    lastLog.detail = detail.progress + '%';
                                    lastLog.progress = detail.progress;
                                    lastLog.time = new Date().toLocaleTimeString();
                                    return;
                                }
                        
                                let detailText = '';
                                if (detail.event === 'progress') detailText = detail.progress + '%';
                                else if (detail.event === 'success') detailText = detail.key || 'Selesai';
                                else if (detail.event === 'revert') detailText = 'Batal (' + (detail.key || '-') + ')';
                                else if (detail.event === 'error') detailText = detail.error || 'Galat';
                                else detailText = detail.size ? (detail.size / 1024).toFixed(1) + ' KB' : '-';
                        
                                this.logs.unshift({
                                    time: new Date().toLocaleTimeString(),
                                    action: detail.event,
                                    name: detail.filename || '-',
                                    detail: detailText
                                });
                        
                                if (this.logs.length > 7) this.logs.pop();
                            },
                            clearLogs() {
                                this.logs = [];
                                this.currentAction = 'idle';
                                this.currentFilename = '';
                                this.currentProgress = 0;
                                this.currentKey = null;
                                this.isUploading = false;
                            }
                        }" @vibe-filepond.window="handleEvent($event.detail)">

                            {{-- Dropzone dengan simulasi upload untuk uji coba event --}}
                            <vibe:filepond id="demo-event-pond" name="demo_event" :label="__('docs/filepond.events.drop_label')" :presign-url="route('docs.filepond.presigned')" presign-method="PUT"/>

                            {{-- Kartu Status Real-Time & Progress Bar --}}
                            <div class="p-4 rounded-xl border border-border bg-card/60 space-y-3">
                                <div class="flex items-center justify-between gap-2 border-b border-border/60 pb-3">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-semibold text-foreground">Status Aktivitas:</span>
                                        <span class="text-[11px] font-mono px-2 py-0.5 rounded-full font-bold uppercase transition-colors" :class="{
                                            'bg-muted text-muted-foreground': currentAction === 'idle',
                                            'bg-primary/15 text-primary border border-primary/30': currentAction === 'add',
                                            'bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/30': currentAction === 'start',
                                            'bg-sky-500/15 text-sky-600 dark:text-sky-400 border border-sky-500/30': currentAction === 'progress',
                                            'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30': currentAction === 'success',
                                            'bg-rose-500/15 text-rose-600 dark:text-rose-400 border border-rose-500/30': currentAction === 'revert',
                                            'bg-orange-500/15 text-orange-600 dark:text-orange-400 border border-orange-500/30': currentAction === 'abort',
                                            'bg-zinc-500/15 text-zinc-600 dark:text-zinc-400 border border-zinc-500/30': currentAction === 'remove',
                                            'bg-red-500/15 text-red-600 dark:text-red-400 border border-red-500/30': currentAction === 'error',
                                        }" x-text="currentAction">
                                        </span>
                                    </div>

                                    <button type="button" @click="clearLogs" class="text-[11px] text-muted-foreground hover:text-foreground underline cursor-pointer">
                                        Reset Log
                                    </button>
                                </div>

                                {{-- Bilah Kemajuan (tampil dinamis saat upload berlangsung) --}}
                                <div x-show="currentProgress > 0 || isUploading" x-transition class="space-y-1.5 pt-1">
                                    <div class="flex items-center justify-between text-xs font-medium">
                                        <span class="text-foreground truncate max-w-xs" x-text="currentFilename"></span>
                                        <span class="font-mono text-primary font-bold" x-text="currentProgress + '%'"></span>
                                    </div>
                                    <div class="w-full bg-muted h-2 rounded-full overflow-hidden">
                                        <div class="h-full transition-all duration-200" :class="currentAction === 'success' ? 'bg-emerald-500' : 'bg-primary'" :style="'width: ' + currentProgress + '%'"></div>
                                    </div>
                                </div>

                                {{-- Key Penyimpanan Cloud saat Berhasil --}}
                                <div x-show="currentKey" x-transition class="text-[11px] font-mono p-2 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-between">
                                    <span>Storage Key:</span>
                                    <span class="font-bold truncate max-w-xs" x-text="currentKey"></span>
                                </div>

                                {{-- Aliran Riwayat Event --}}
                                <div class="space-y-1 pt-1">
                                    <div class="text-[11px] font-medium text-muted-foreground">Riwayat Event Terakhir:</div>
                                    <template x-if="logs.length === 0">
                                        <div class="text-[11px] text-muted-foreground/70 italic py-1">{{ __('docs/filepond.events.empty_events') }}</div>
                                    </template>
                                    <template x-for="(log, idx) in logs" :key="idx">
                                        <div class="flex items-center justify-between text-[11px] font-mono text-muted-foreground border-t border-border/40 py-1 gap-2">
                                            <div class="flex items-center gap-1.5 truncate">
                                                <span class="text-[10px] text-muted-foreground/60" x-text="log.time"></span>
                                                <span class="px-1.5 py-0.2 rounded text-[10px] font-bold" :class="{
                                                    'bg-primary/10 text-primary': log.action === 'add',
                                                    'bg-amber-500/10 text-amber-600': log.action === 'start',
                                                    'bg-sky-500/10 text-sky-600': log.action === 'progress',
                                                    'bg-emerald-500/10 text-emerald-600': log.action === 'success',
                                                    'bg-rose-500/10 text-rose-600': log.action === 'revert',
                                                    'bg-orange-500/10 text-orange-600': log.action === 'abort',
                                                    'bg-zinc-500/10 text-zinc-500': log.action === 'remove',
                                                    'bg-red-500/10 text-red-600': log.action === 'error'
                                                }" x-text="'[' + log.action + ']'"></span>
                                                <span class="text-foreground truncate max-w-48" x-text="log.name"></span>
                                            </div>
                                            <span class="text-[10px] shrink-0 font-medium" x-text="log.detail"></span>
                                        </div>
                                    </template>
                                </div>

                                <div class="text-[10px] text-muted-foreground/80 italic border-t border-border/40 pt-2">
                                    {!! \App\Support\DocsText::inline(__('docs/filepond.events.tip')) !!}
                                </div>
                            </div>
                        </div>
                    </vibe:preview>
                </div>
    </x-docs.ui.section>

    {{-- 14. API Reference --}}
    @include('docs.filepond.partials.api-reference')

    <x-slot:overlays>
        {{-- Reusable Modal Pengujian $request->all() untuk FilePond --}}
        @include('docs.partials.filepond-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
