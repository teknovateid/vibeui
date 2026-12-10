<x-docs.ui.page
    :title="__('docs/editor.title')"
    :description="__('docs/editor.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/editor.title'), 'url' => route('docs.editor.index')],
    ]"
    currentRoute="docs.editor.index"
>
    <x-docs.ui.hero
        :badge="__('docs/editor.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:editor"
        :group="__('docs/editor.group')"
        :title="__('docs/editor.title')"
        :description="__('docs/editor.description')"
        currentRoute="docs.editor.index"
    />

    @php
        $editorHeroCode = <<<'BLADE'
<vibe:editor
    name="announcement"
    label="Announcement Draft"
    placeholder="Compose your announcement here..."
    preset="basic"
    :height="220"
/>
BLADE;

        $editorUsageCode = <<<'BLADE'
<vibe:editor name="article_body" label="Article Content" />
BLADE;
    @endphp

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/editor.hero_preview.title')">
        <vibe:preview.code :code="$editorHeroCode" />
        <div class="w-full">
            <vibe:editor
                name="hero_announcement"
                :label="__('docs/editor.hero_preview.label')"
                :placeholder="__('docs/editor.hero_preview.placeholder')"
                preset="basic"
                :height="220"
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/editor.installation.title')"
        :description="__('docs/editor.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/editor.installation.cli_title')"
            code="php artisan vibe:component editor"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/editor.usage.title')"
        :description="__('docs/editor.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/editor.usage.blade_title')"
            :code="$editorUsageCode"
        />
    </x-docs.ui.section>

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/editor.basic_usage.title')"
        :description="__('docs/editor.basic_usage.desc')"
        divider
    >

                <vibe:preview :title="__('docs/editor.basic_usage.preview_title')">
                    <vibe:preview.code>
                        <\vibe:editor 
                            name="article_body" 
                            label="{{ __('docs/editor.basic_usage.label') }}" 
                            placeholder="{{ __('docs/editor.basic_usage.placeholder') }}" 
                            :height="280" 
                        />
                    </vibe:preview.code>
                    <div class="w-full">
                        <vibe:editor 
                            name="article_body" 
                            :label="__('docs/editor.basic_usage.label')" 
                            :placeholder="__('docs/editor.basic_usage.placeholder')" 
                            :height="280" 
                        />
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Variable Autocomplete & Dropdown --}}
    <x-docs.ui.section
        id="variabel-autocomplete"
        :title="__('docs/editor.variables.title')"
        :description="__('docs/editor.variables.desc')"
        divider
    >

                @php
                    $demoVariables = [
                        'user' => [
                            'label' => 'Data Pengguna',
                            'items' => [
                                'name' => 'Nama Lengkap',
                                'email' => 'Alamat Email',
                                'phone' => 'Nomor WhatsApp',
                                'role' => 'Peran Akun',
                            ],
                        ],
                        'order' => [
                            'label' => 'Data Pesanan',
                            'items' => [
                                'number' => 'Nomor Pesanan',
                                'amount' => 'Total Pembayaran',
                                'status' => 'Status Transaksi',
                                'date' => 'Tanggal Pesanan',
                            ],
                        ],
                        'company' => [
                            'label' => 'Perusahaan',
                            'items' => [
                                'name' => 'Nama Toko / Perusahaan',
                                'support_email' => 'Email Bantuan',
                            ],
                        ],
                    ];
                @endphp

                @php
                    $sampleVarsCode = <<<'PHP'
$variables = [
    'user' => [
        'label' => 'Data Pengguna',
        'items' => [
            'name' => 'Nama Lengkap',
            'email' => 'Alamat Email',
            'phone' => 'Nomor WhatsApp',
        ],
    ],
    'order' => [
        'label' => 'Data Pesanan',
        'items' => [
            'number' => 'Nomor Pesanan',
            'amount' => 'Total Pembayaran',
            'status' => 'Status Transaksi',
        ],
    ],
    'company' => [
        'label' => 'Perusahaan',
        'items' => [
            'name' => 'Nama Toko / Perusahaan',
            'support_email' => 'Email Bantuan',
        ],
    ],
];
PHP;

                    $vibeParseSnippet = <<<'PHP'
use Teknovate\VibeUi\Vibe;

// 1. Ambil template HTML yang tersimpan dari database
$rawHtml = $template->body;

// 2. Siapkan data (Mendukung Eloquent Model, Objek, maupun Array bersarang)
$data = [
    'user' => $user, // Instance User model ($user->name, $user->email)
    'order' => [
        'number' => 'ORD-2026-9812',
        'amount' => number_format(250000, 0, ',', '.'),
        'status' => 'Lunas / Berhasil',
    ],
    'company' => [
        'name' => config('app.name', 'Teknovate Store'),
        'support_email' => 'helpdesk@teknovate.com',
    ],
];

// 3. Interpolasi template ke HTML murni siap kirim atau cetak PDF
$cleanHtml = Vibe::parseTemplate($rawHtml, $data);

// Atau gunakan helper function global:
$cleanHtml = vibe_parse_template($rawHtml, $data);
PHP;

                    $mailableSnippet = <<<'PHP'
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Teknovate\VibeUi\Vibe;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $templateHtml,
        public array $placeholders
    ) {}

    public function build()
    {
        // Parsing variabel ke HTML bersih (menghapus tag badge editor)
        $html = Vibe::parseTemplate($this->templateHtml, $this->placeholders);

        return $this->subject('Konfirmasi Pesanan #' . data_get($this->placeholders, 'order.number'))
                    ->html($html);
    }
}
PHP;

                    $manualRegexSnippet = <<<'PHP'
function customTemplateParser(string $html, array $data): string 
{
    // 1. Parsing tag badge <span class="editor-variable" vibe:editor:variable="key">
    $html = preg_replace_callback(
        '/<span[^>]*class="[^"]*editor-variable[^"]*"[^>]*vibe:editor:variable="([^"]+)"[^>]*>.*?<\/span>/is',
        function ($matches) use ($data) {
            $key = trim($matches[1]);
            $val = array_key_exists($key, $data) ? $data[$key] : data_get($data, $key, '');
            return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
        },
        $html
    );

    // 2. Parsing token kurung kurawal ganda standar {{ key }}
    return preg_replace_callback(
        '/\{\{\s*([a-zA-Z0-9_\-\.]+)\s*\}\}/',
        function ($matches) use ($data) {
            $key = trim($matches[1]);
            $val = array_key_exists($key, $data) ? $data[$key] : data_get($data, $key, '');
            return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
        },
        $html
    );
}
PHP;

                    $uploadApiSnippet = <<<'PHP'
// routes/api.php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::post('/editor/upload', function (Request $request) {
    $request->validate([
        'file' => 'required|image|max:5120', // Maksimal 5MB
    ]);

    $path = $request->file('file')->store('editor-images', 'public');

    return response()->json([
        'location' => Storage::url($path),
    ]);
});
PHP;

                    $uploadBladeSnippet = '<vibe:editor name="blog_post" label="Konten Blog" upload-url="/api/editor/upload" />';

                    $livewireClassSnippet = <<<'PHP'
namespace App\Livewire;

use Livewire\Component;
use App\Models\Article;

class ArticleForm extends Component
{
    public string $body = '<p>Konten awal dari Livewire...</p>';

    public function save()
    {
        // $this->body berisi string HTML terbaru dari TinyMCE
        Article::create(['body' => $this->body]);
    }

    public function render()
    {
        return view('livewire.article-form');
    }
}
PHP;

                    $livewireBladeSnippet = <<<'BLADE'
{{-- Debounced binding untuk performa optimal saat mengetik --}}
<vibe:editor 
    wire:model.live.debounce.500ms="body" 
    label="Isi Artikel" 
    :height="320" 
/>

<div class="mt-3 flex justify-end">
    <vibe:button wire:click="save" variant="primary">Simpan Artikel</vibe:button>
</div>
BLADE;
                @endphp

                <vibe:preview :title="__('docs/editor.variables.preview_title')">
                    <vibe:preview.code>
                        <\vibe:editor 
                            name="notification_template" 
                            label="{{ __('docs/editor.variables.label') }}" 
                            placeholder="{{ __('docs/editor.variables.placeholder') }}"
                            :variables="$variables"
                            :height="300"
                        >
                            <p>Halo <span class="editor-variable mceNonEditable" contenteditable="false" vibe:editor:variable="user.name">&#123;&#123; user.name &#125;&#125;</span>,</p>
                            <p>Terima kasih telah berbelanja di <strong><span class="editor-variable mceNonEditable" contenteditable="false" vibe:editor:variable="company.name">&#123;&#123; company.name &#125;&#125;</span></strong>. Pesanan Anda dengan nomor <strong><span class="editor-variable mceNonEditable" contenteditable="false" vibe:editor:variable="order.number">&#123;&#123; order.number &#125;&#125;</span></strong> sebesar <strong><span class="editor-variable mceNonEditable" contenteditable="false" vibe:editor:variable="order.amount">&#123;&#123; order.amount &#125;&#125;</span></strong> saat ini berstatus <strong><span class="editor-variable mceNonEditable" contenteditable="false" vibe:editor:variable="order.status">&#123;&#123; order.status &#125;&#125;</span></strong>.</p>
                        </\vibe:editor>
                    </vibe:preview.code>
                    <div class="w-full">
                        <vibe:editor 
                            name="notification_template" 
                            :label="__('docs/editor.variables.label')" 
                            :placeholder="__('docs/editor.variables.placeholder')"
                            :variables="$demoVariables"
                            :height="300"
                        >
                            <p>Halo <span class="editor-variable mceNonEditable" contenteditable="false" vibe:editor:variable="user.name">@{{ user.name }}</span>,</p>
                            <p>Terima kasih telah berbelanja di <strong><span class="editor-variable mceNonEditable" contenteditable="false" vibe:editor:variable="company.name">@{{ company.name }}</span></strong>. Pesanan Anda dengan nomor <strong><span class="editor-variable mceNonEditable" contenteditable="false" vibe:editor:variable="order.number">@{{ order.number }}</span></strong> sebesar <strong><span class="editor-variable mceNonEditable" contenteditable="false" vibe:editor:variable="order.amount">@{{ order.amount }}</span></strong> saat ini berstatus <strong><span class="editor-variable mceNonEditable" contenteditable="false" vibe:editor:variable="order.status">@{{ order.status }}</span></strong>.</p>
                            <p>Ketik tanda <code>@{{</code> untuk mencoba menyisipkan variabel baru lainnya!</p>
                        </vibe:editor>
                    </div>
                </vibe:preview>

                <div class="space-y-2 pt-2">
                    <h3 class="text-sm font-semibold text-foreground">{{ __('docs/editor.variables.structure_title') }}</h3>
                    <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/editor.variables.structure_desc')) !!}</p>
                    <vibe:highlight language="php" :title="__('docs/editor.variables.sample_code_title')" :code="$sampleVarsCode" />
                </div>
    </x-docs.ui.section>

    {{-- 3. Backend Template Parsing --}}
    <x-docs.ui.section
        id="parsing-template"
        :title="__('docs/editor.parsing.title')"
        :description="__('docs/editor.parsing.desc')"
        divider
    >

                <div class="space-y-4">
                    {{-- 1. Built-in Vibe Helper --}}
                    <div class="rounded-xl border border-border bg-card p-5 space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-foreground flex items-center gap-2">
                                <span class="size-2 rounded-full bg-emerald-500"></span>
                                {{ __('docs/editor.parsing.method_title') }}
                            </h3>
                            <vibe:badge variant="outline" class="font-mono text-[11px]">Vibe::parseTemplate()</vibe:badge>
                        </div>
                        <p class="text-xs text-muted-foreground leading-relaxed">
                            {!! \App\Support\DocsText::inline(__('docs/editor.parsing.method_desc')) !!}
                        </p>

                        <vibe:highlight language="php" title="Controller / Service Integration" :code="$vibeParseSnippet" />
                    </div>

                    {{-- 2. Contoh Mailable Laravel --}}
                    <div class="rounded-xl border border-border bg-card p-5 space-y-3">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/editor.parsing.mailable_title') }}</h3>
                            <vibe:badge variant="outline" class="font-mono text-[11px]">Laravel Mailable</vibe:badge>
                        </div>
                        <p class="text-xs text-muted-foreground leading-relaxed">
                            {!! \App\Support\DocsText::inline(__('docs/editor.parsing.mailable_desc')) !!}
                        </p>

                        <vibe:highlight language="php" title="app/Mail/OrderConfirmationMail.php" :code="$mailableSnippet" />
                    </div>

                    {{-- 3. Contoh Custom Regex Manual --}}
                    <div class="rounded-xl border border-border bg-card p-5 space-y-3">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/editor.parsing.manual_title') }}</h3>
                            <vibe:badge variant="outline" class="font-mono text-[10px]">Pure PHP / Regex</vibe:badge>
                        </div>
                        <p class="text-xs text-muted-foreground leading-relaxed">
                            {!! \App\Support\DocsText::inline(__('docs/editor.parsing.manual_desc')) !!}
                        </p>

                        <vibe:highlight language="php" title="Custom Regex Parser" :code="$manualRegexSnippet" />
                    </div>
                </div>
    </x-docs.ui.section>

    {{-- 4. Toolbar Presets --}}
    <x-docs.ui.section
        id="preset-toolbar"
        :title="__('docs/editor.presets.title')"
        :description="__('docs/editor.presets.desc')"
        divider
    >
        <ul class="list-disc list-inside text-xs text-muted-foreground space-y-1">
            <li>{!! \App\Support\DocsText::inline(__('docs/editor.presets.items.minimal')) !!}</li>
            <li>{!! \App\Support\DocsText::inline(__('docs/editor.presets.items.basic')) !!}</li>
            <li>{!! \App\Support\DocsText::inline(__('docs/editor.presets.items.standard')) !!}</li>
            <li>{!! \App\Support\DocsText::inline(__('docs/editor.presets.items.full')) !!}</li>
        </ul>

                <vibe:preview :title="__('docs/editor.presets.preview_title')">
                    <vibe:preview.code>
                        {{-- Minimal Preset --}}
                        <\vibe:editor name="comment" label="{{ __('docs/editor.presets.minimal_label') }}" preset="minimal" :height="170" />

                        {{-- Full Preset --}}
                        <\vibe:editor name="full_doc" label="{{ __('docs/editor.presets.full_label') }}" preset="full" :menubar="true" :height="360" />
                    </vibe:preview.code>
                    <div class="w-full space-y-6">
                        <vibe:editor name="comment" :label="__('docs/editor.presets.minimal_label')" preset="minimal" :height="170" />
                        <vibe:editor name="full_doc" :label="__('docs/editor.presets.full_label')" preset="full" :menubar="true" :height="360" />
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Custom Toolbar & Plugins --}}
    <x-docs.ui.section
        id="custom-toolbar"
        :title="__('docs/editor.custom_toolbar.title')"
        :description="__('docs/editor.custom_toolbar.desc')"
        divider
    >

                <vibe:preview :title="__('docs/editor.custom_toolbar.preview_title')">
                    <vibe:preview.code>
                        <\vibe:editor 
                            name="custom_editor" 
                            label="{{ __('docs/editor.custom_toolbar.label') }}" 
                            toolbar="undo redo | bold italic underline | bullist numlist | code" 
                            :plugins="['code', 'lists']" 
                            :height="220" 
                        />
                    </vibe:preview.code>
                    <div class="w-full">
                        <vibe:editor 
                            name="custom_editor" 
                            :label="__('docs/editor.custom_toolbar.label')" 
                            toolbar="undo redo | bold italic underline | bullist numlist | code" 
                            :plugins="['code', 'lists']" 
                            :height="220" 
                        />
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Autoresize Mode --}}
    <x-docs.ui.section
        id="autoresize"
        :title="__('docs/editor.autoresize.title')"
        :description="__('docs/editor.autoresize.desc')"
        divider
    >

                <vibe:preview :title="__('docs/editor.autoresize.preview_title')">
                    <vibe:preview.code>
                        <\vibe:editor 
                            name="auto_content" 
                            label="{{ __('docs/editor.autoresize.label') }}" 
                            :autoresize="true" 
                            :min-height="160" 
                            :max-height="450" 
                            preset="basic" 
                        />
                    </vibe:preview.code>
                    <div class="w-full">
                        <vibe:editor 
                            name="auto_content" 
                            :label="__('docs/editor.autoresize.label')" 
                            :autoresize="true" 
                            :min-height="160" 
                            :max-height="450" 
                            preset="basic" 
                        />
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Image Upload Integration --}}
    <x-docs.ui.section
        id="unggah-gambar"
        :title="__('docs/editor.image_upload.title')"
        :description="__('docs/editor.image_upload.desc')"
        divider
    >

                <div class="rounded-xl border border-border bg-card p-5 space-y-3">
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-semibold text-foreground">{{ __('docs/editor.image_upload.controller_title') }}</h3>
                        <vibe:badge variant="outline" class="font-mono text-[10px]">Laravel Route</vibe:badge>
                    </div>
                    <p class="text-xs text-muted-foreground">
                        {!! \App\Support\DocsText::inline(__('docs/editor.image_upload.controller_desc')) !!}
                    </p>
                    <vibe:highlight language="php" title="routes/api.php" :code="$uploadApiSnippet" />

                    <div class="pt-2">
                        <div class="text-xs font-medium text-foreground mb-1">{{ __('docs/editor.image_upload.blade_usage_label') }}</div>
                        <vibe:highlight language="blade" :code="$uploadBladeSnippet" />
                    </div>
                </div>
    </x-docs.ui.section>

    {{-- 8. Livewire v3 Integration --}}
    <x-docs.ui.section
        id="livewire"
        :title="__('docs/editor.livewire.title')"
        :description="__('docs/editor.livewire.desc')"
        divider
    >

                <div class="rounded-xl border border-border bg-card p-5 space-y-4">
                    <div class="space-y-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-muted-foreground">{{ __('docs/editor.livewire.class_step') }}</h4>
                        <vibe:highlight language="php" title="app/Livewire/ArticleForm.php" :code="$livewireClassSnippet" />
                    </div>

                    <div class="space-y-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-muted-foreground">{{ __('docs/editor.livewire.blade_step') }}</h4>
                        <vibe:highlight language="blade" title="resources/views/livewire/article-form.blade.php" :code="$livewireBladeSnippet" />
                    </div>
                </div>
    </x-docs.ui.section>

    {{-- 9. Interaction States (Readonly, Disabled, Error) --}}
    <x-docs.ui.section
        id="status-interaksi"
        :title="__('docs/editor.states.title')"
        :description="__('docs/editor.states.desc')"
        divider
    >

                <vibe:preview :title="__('docs/editor.states.preview_title')">
                    <vibe:preview.code>
                        {{-- Readonly --}}
                        <\vibe:editor 
                            name="article_preview" 
                            label="{{ __('docs/editor.states.readonly_label') }}" 
                            :readonly="true" 
                            :height="180" 
                        >
                            <p>Artikel ini telah <strong>dipublikasikan</strong> secara resmi. Pengguna lain hanya dapat membaca dokumen ini tanpa dapat menyunting toolbar.</p>
                        </\vibe:editor>

                        {{-- Validation Error State --}}
                        <\vibe:editor 
                            name="summary" 
                            label="{{ __('docs/editor.states.error_label') }}" 
                            error="{{ __('docs/editor.states.error_msg') }}" 
                            :height="180" 
                        />
                    </vibe:preview.code>
                    <div class="w-full space-y-6">
                        <vibe:editor 
                            name="article_preview" 
                            :label="__('docs/editor.states.readonly_label')" 
                            :readonly="true" 
                            :height="180" 
                        >
                            <p>Artikel ini telah <strong>dipublikasikan</strong> secara resmi. Pengguna lain hanya dapat membaca dokumen ini tanpa dapat menyunting toolbar.</p>
                        </vibe:editor>

                        <vibe:editor 
                            name="summary" 
                            :label="__('docs/editor.states.error_label')" 
                            :error="__('docs/editor.states.error_msg')" 
                            :height="180" 
                        />
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 10. Form Testing ($request->all()) --}}
    <x-docs.ui.section
        id="pengujian-form"
        :title="__('docs/editor.test.title')"
        :description="__('docs/editor.test.desc')"
        divider
    >

                <vibe:preview :title="__('docs/editor.test.preview_title')">
                    <vibe:preview.code>
                        <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-2xl mx-auto">
                            @@csrf
                            <vibe:card>
                                <vibe:card.header>
                                    <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/editor.test.card_title') }}</p>
                                    <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/editor.test.card_desc') }}</p>
                                </vibe:card.header>

                                <vibe:card.content class="space-y-4">
                                    <\vibe:editor 
                                        name="newsletter_content" 
                                        label="{{ __('docs/editor.test.label') }}" 
                                        :variables="$variables" 
                                        :height="260" 
                                        required 
                                    />
                                </vibe:card.content>

                                <vibe:card.footer>
                                    <vibe:button class="w-full" type="submit" variant="primary">
                                        {{ __('docs/editor.test.submit_btn') }}
                                    </vibe:button>
                                </vibe:card.footer>
                            </vibe:card>
                        </vibe:form>
                    </vibe:preview.code>

                    <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-2xl mx-auto">
                        @csrf
                        <vibe:card>
                            <vibe:card.header>
                                <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/editor.test.card_title') }}</p>
                                <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/editor.test.card_desc') }}</p>
                            </vibe:card.header>

                            <vibe:card.content class="space-y-4">
                                <vibe:editor 
                                    name="newsletter_content" 
                                    :label="__('docs/editor.test.label')" 
                                    :variables="$demoVariables" 
                                    :height="260" 
                                    required 
                                />
                            </vibe:card.content>

                            <vibe:card.footer>
                                <vibe:button class="w-full" type="submit" variant="primary">
                                    {{ __('docs/editor.test.submit_btn') }}
                                </vibe:button>
                            </vibe:card.footer>
                        </vibe:card>
                    </vibe:form>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 11. API Reference --}}
    @include('docs.editor.partials.api-reference')

    <x-slot:overlays>
        {{-- Reusable Modal Pengujian $request->all() --}}
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
