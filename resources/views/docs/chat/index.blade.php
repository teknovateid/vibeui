@php
    $sarahAvatar = [
        'src' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80',
        'name' => 'Sarah',
        'indicator' => 'online',
    ];
    $alexAvatar = [
        'src' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80',
        'name' => 'Alex',
        'indicator' => 'online',
    ];
    $ninaAvatar = [
        'src' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&auto=format&fit=crop&q=80',
        'name' => 'Nina',
        'indicator' => 'online',
    ];
    $youAvatar = [
        'name' => 'You',
        'indicator' => 'online',
    ];
    $previewImage = 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80';

    $heroAttachments = [
        [
            'name' => 'header-tokens-preview.jpg',
            'type' => 'image/jpeg',
            'src' => $previewImage,
            'size' => '420 KB',
        ],
        [
            'name' => 'vibe-tokens-v4.pdf',
            'type' => 'application/pdf',
            'size' => '1.4 MB',
        ],
    ];

    $richAttachments = [
        [
            'name' => 'dashboard-capture.jpg',
            'type' => 'image/jpeg',
            'src' => $previewImage,
            'size' => '384 KB',
        ],
        [
            'name' => 'ui-audit-summary.pdf',
            'type' => 'application/pdf',
            'size' => '2.1 MB',
        ],
    ];

    $heroSnippet = <<<'BLADE'
<vibe:chat :surface="true" :autoScroll="true">
    <x-slot:header>
        <div class="flex items-center gap-2.5">
            <vibe:avatar :src="$sarah['src']" name="Design Sync" size="sm" indicator="online" />
            <div>
                <p class="text-sm font-semibold">Design Review #408</p>
                <p class="text-xs text-muted-foreground">3 active collaborators</p>
            </div>
        </div>
        <vibe:badge variant="success" size="xs" :dot="true">Live</vibe:badge>
    </x-slot:header>

    <vibe:chat.date label="Today" />

    <vibe:chat.bubble
        position="start"
        :avatar="$sarah"
        name="Sarah"
        role="Design"
        time="09:40"
        :attachments="$attachments"
        :reactions="[['emoji' => '🔥', 'count' => 3, 'active' => true]]"
    >
        Uploaded the revised header tokens and spec PDF — click the thumbnail to inspect inside ImageLightbox.
    </vibe:chat.bubble>

    <vibe:chat.bubble
        position="end"
        :avatar="['name' => 'You', 'indicator' => 'online']"
        name="You"
        time="09:42"
        status="read"
        :reply="['author' => 'Sarah', 'text' => 'Uploaded the revised header tokens and spec PDF...']"
    >
        Mobile spacing looks razor-sharp! Merging after CI finishes.
    </vibe:chat.bubble>

    <vibe:chat.typing position="start" name="Alex" :avatar="$alex" />
</vibe:chat>
BLADE;

    $usageSnippet = <<<'BLADE'
<vibe:chat :surface="true" align="split">
    <vibe:chat.bubble position="start" name="Sarah" time="09:40">
        Hey! Ready for the v1.9 launch review?
    </vibe:chat.bubble>

    <vibe:chat.bubble position="end" name="You" time="09:41" status="read">
        Yes, all documentation checks are green.
    </vibe:chat.bubble>
</vibe:chat>
BLADE;

    $interactiveAlignSnippet = <<<'BLADE'
<div x-data="{ align: 'split' }" class="space-y-3">
    <div class="inline-flex gap-1.5">
        <button type="button" class="inline-flex items-center justify-center rounded-lg px-2.5 h-7 text-xs font-medium transition-colors cursor-pointer" :class="align === 'split' ? 'bg-primary text-primary-foreground shadow-2xs' : 'bg-secondary text-secondary-foreground hover:bg-secondary/80'" @click="align = 'split'">Split</button>
        <button type="button" class="inline-flex items-center justify-center rounded-lg px-2.5 h-7 text-xs font-medium transition-colors cursor-pointer" :class="align === 'left' ? 'bg-primary text-primary-foreground shadow-2xs' : 'bg-secondary text-secondary-foreground hover:bg-secondary/80'" @click="align = 'left'">All Left</button>
        <button type="button" class="inline-flex items-center justify-center rounded-lg px-2.5 h-7 text-xs font-medium transition-colors cursor-pointer" :class="align === 'right' ? 'bg-primary text-primary-foreground shadow-2xs' : 'bg-secondary text-secondary-foreground hover:bg-secondary/80'" @click="align = 'right'">All Right</button>
    </div>

    <vibe:chat :surface="true" x-bind:class="'vibe-chat-' + align">
        <vibe:chat.bubble position="start" name="Sarah" time="09:40">Incoming bubble</vibe:chat.bubble>
        <vibe:chat.bubble position="end" name="You" time="09:41" status="read">Outgoing bubble</vibe:chat.bubble>
    </vibe:chat>
</div>
BLADE;

    $splitSnippet = <<<'BLADE'
<vibe:chat :surface="true" align="split">
    <vibe:chat.bubble position="start" name="Sarah" time="09:40">Left side</vibe:chat.bubble>
    <vibe:chat.bubble position="end" name="You" time="09:41" status="read">Right side</vibe:chat.bubble>
</vibe:chat>
BLADE;

    $leftSnippet = <<<'BLADE'
<vibe:chat :surface="true" align="left">
    <vibe:chat.bubble position="start" name="Sarah" time="09:40">Aligned left</vibe:chat.bubble>
    <vibe:chat.bubble position="end" name="You" time="09:41" status="read">Also aligned left</vibe:chat.bubble>
</vibe:chat>
BLADE;

    $rightSnippet = <<<'BLADE'
<vibe:chat :surface="true" align="right">
    <vibe:chat.bubble position="start" name="Sarah" time="09:40">Aligned right</vibe:chat.bubble>
    <vibe:chat.bubble position="end" name="You" time="09:41" status="read">Also aligned right</vibe:chat.bubble>
</vibe:chat>
BLADE;

    $variantsSnippet = <<<'BLADE'
<vibe:chat :surface="true">
    <vibe:chat.bubble position="start" variant="auto" name="Auto (Incoming)">Resolves to secondary</vibe:chat.bubble>
    <vibe:chat.bubble position="end" variant="auto" name="Auto (Outgoing)">Resolves to primary</vibe:chat.bubble>
    <vibe:chat.bubble position="start" variant="default" name="Default">Card surface</vibe:chat.bubble>
    <vibe:chat.bubble position="end" variant="primary" name="Primary">Primary surface</vibe:chat.bubble>
    <vibe:chat.bubble position="start" variant="secondary" name="Secondary">Secondary surface</vibe:chat.bubble>
    <vibe:chat.bubble position="end" variant="soft" name="Soft AI">Tinted accent</vibe:chat.bubble>
    <vibe:chat.bubble position="start" variant="bordered" name="Bordered">Transparent bordered surface</vibe:chat.bubble>
    <vibe:chat.bubble position="start" variant="minimal" name="Minimal">Minimal prose bubble</vibe:chat.bubble>
    <vibe:chat.bubble position="start" variant="info" :showAvatar="false">Info notice</vibe:chat.bubble>
    <vibe:chat.bubble position="start" variant="success" :showAvatar="false">Deployment passed</vibe:chat.bubble>
    <vibe:chat.bubble position="start" variant="warning" :tail="false" :showAvatar="false">Webhook latency elevated</vibe:chat.bubble>
    <vibe:chat.bubble position="start" variant="destructive" :tail="false" :showAvatar="false">Webhook failed</vibe:chat.bubble>
</vibe:chat>
BLADE;

    $sizesSnippet = <<<'BLADE'
<vibe:chat :surface="true">
    <vibe:chat.bubble position="start" size="sm" name="Compact">Small bubble (`size="sm"`)</vibe:chat.bubble>
    <vibe:chat.bubble position="start" size="md" name="Default">Medium bubble (`size="md"`)</vibe:chat.bubble>
    <vibe:chat.bubble position="end" size="lg" name="Large" :tail="false">Large uniform corners (`:tail="false"`)</vibe:chat.bubble>
</vibe:chat>
BLADE;

    $repliesSnippet = <<<'BLADE'
<vibe:chat :surface="true">
    <vibe:chat.bubble id="orig-msg" position="start" name="Nina" time="10:02">
        Screenshot UI audit dan PDF laporan sudah saya unggah.
    </vibe:chat.bubble>

    {{-- 1. Inset card (default) with thumbnail, attachment & clickable jump --}}
    <vibe:chat.bubble
        position="end"
        name="You"
        time="10:04"
        replyStyle="inset"
        :reply="[
            'id' => 'orig-msg',
            'author' => 'Nina',
            'time' => '10:02',
            'text' => 'Screenshot UI audit dan PDF laporan sudah saya unggah.',
            'attachment' => 'ui-audit-v4.pdf',
            'image' => $previewImage,
        ]"
    >
        Sudah aku cek — klik kutipan di atas untuk melompat ke pesan Nina.
    </vibe:chat.bubble>

    {{-- 2. Above floating style & Minimal inline quote --}}
    <vibe:chat.bubble
        position="start"
        name="Alex"
        replyStyle="above"
        :reply="['id' => 'orig-msg', 'author' => 'Nina', 'text' => 'Screenshot UI audit & PDF...']"
    >
        Gaya floating di atas bubble (`replyStyle="above"`).
    </vibe:chat.bubble>

    <vibe:chat.bubble
        position="end"
        variant="soft"
        name="Vibe AI"
        replyStyle="minimal"
        :reply="['id' => 'orig-msg', 'author' => 'Nina', 'text' => 'Screenshot UI audit']"
    >
        Gaya ringkas 1 baris (`replyStyle="minimal"`).
    </vibe:chat.bubble>
</vibe:chat>
BLADE;

    $bubbleActionsSnippet = <<<'BLADE'
<vibe:chat :surface="true">
    {{-- 1. Compact Dropdown Actions (kebab menu) --}}
    <vibe:chat.bubble
        position="end"
        :copyable="true"
        :editable="true"
        :deletable="true"
        actionsVisibility="always"
        actionsLayout="dropdown"
        :actionButtons="[['label' => 'Pin pesan', 'action' => 'pin', 'icon' => 'pin']]"
    >
        Semua aksi utilitas terlipat rapi di dalam dropdown `⋯`.
    </vibe:chat.bubble>

    {{-- 2. Below actions + Dynamic AI confirmation buttons --}}
    <vibe:chat.bubble
        position="start"
        name="Vibe AI"
        :copyable="true"
        actionsLayout="below"
        buttonsPlacement="inside"
        :buttons="[
            ['label' => 'Setujui', 'action' => 'approve', 'variant' => 'primary', 'icon' => 'check'],
            ['label' => 'Pilih Aksi', 'type' => 'dropdown', 'variant' => 'secondary', 'items' => [
                ['label' => 'Simpan Draft', 'action' => 'draft', 'icon' => 'pin'],
                ['separator' => true],
                ['label' => 'Hapus Saran', 'action' => 'discard', 'variant' => 'destructive', 'icon' => 'trash'],
            ]],
            ['type' => 'pill', 'label' => 'Detail', 'action' => 'details', 'variant' => 'secondary'],
        ]"
    >
        Apakah perubahan stok Matcha Latte boleh langsung diterapkan?
    </vibe:chat.bubble>
</vibe:chat>
BLADE;

    $composerStylesSnippet = <<<'BLADE'
{{-- Modular 3-part layout: header + content + footer --}}
<vibe:chat id="ai-chat" :surface="true" :fullHeight="true" class="h-150">
    <vibe:chat.header variant="transparent">
        <span class="text-sm font-semibold">AI Workspace</span>
        <vibe:badge variant="secondary" size="xs">transparent</vibe:badge>
    </vibe:chat.header>

    <vibe:chat.content>
        <vibe:chat.bubble position="start" variant="minimal" name="Assistant">
            Bagi `<vibe:chat>` menjadi `header`, `content`, dan `footer` dengan gaya `transparent`, `floating`, `glass`, atau `muted`.
        </vibe:chat.bubble>
    </vibe:chat.content>

    <vibe:chat.footer variant="transparent">
        <vibe:textarea.prompt variant="transparent" name="prompt" />
        <div class="flex items-center justify-between text-[11px] text-muted-foreground">
            <span>Shift+Enter untuk baris baru</span>
            <span>Footer komposer menyatu mulus</span>
        </div>
    </vibe:chat.footer>
</vibe:chat>
BLADE;

    $groupingSnippet = <<<'BLADE'
<vibe:chat :surface="true">
    <vibe:chat.bubble position="start" name="Alex" time="10:12">First message renders header & avatar.</vibe:chat.bubble>
    <vibe:chat.bubble position="start" :grouped="true" time="10:12">Consecutive bubble keeps indent alignment.</vibe:chat.bubble>
    <vibe:chat.bubble position="end" name="You" time="10:14" status="sending">Uploading checksum...</vibe:chat.bubble>
    <vibe:chat.bubble position="end" :grouped="true" time="10:14" status="read" :edited="true">Updated tag v1.9.4.</vibe:chat.bubble>
    <vibe:chat.bubble position="end" :grouped="true" id="retry-msg" time="10:15" status="error">Trigger webhook deployment.</vibe:chat.bubble>
</vibe:chat>
BLADE;

    $richSnippet = <<<'BLADE'
<vibe:chat :surface="true">
    <vibe:chat.date label="Today" />
    <vibe:chat.bubble
        position="end"
        name="You"
        status="read"
        :reply="['author' => 'Nina', 'text' => 'Can you share the screenshot and PDF?']"
        :attachments="$attachments"
        :reactions="[['emoji' => '👍', 'count' => 4, 'active' => true]]"
    >
        Attached both below — click the image thumbnail to open ImageLightbox.
    </vibe:chat.bubble>
    <vibe:chat.typing position="start" name="Nina" label="reviewing attachments" />
</vibe:chat>
BLADE;

    $composerTextareaSnippet = <<<'BLADE'
<vibe:chat :surface="true" :autoScroll="true" align="split">
    <vibe:chat.date label="Today" />
    <vibe:chat.bubble position="start" name="Nina" role="Support" time="10:02">
        Hi there! How can we help with your Vibe UI integration?
    </vibe:chat.bubble>

    <x-slot:composer>
        <div class="space-y-2">
            <vibe:textarea
                name="message"
                :rows="2"
                :autoResize="true"
                placeholder="Write a message (Enter to send, Shift+Enter for new line)..."
            />
            <div class="flex justify-end">
                <vibe:button size="sm" variant="primary" type="button">Send Message</vibe:button>
            </div>
        </div>
    </x-slot:composer>
</vibe:chat>
BLADE;

    $composerPromptSnippet = <<<'BLADE'
<vibe:chat :surface="true" :autoScroll="true" align="split">
    <vibe:chat.date label="Today" />
    <vibe:chat.bubble position="start" name="Vibe AI" role="Copilot" variant="soft" time="10:15">
        Drop screenshots or PDF files anywhere, paste from clipboard (Ctrl/Cmd+V), and ask any question.
    </vibe:chat.bubble>

    <x-slot:composer>
        <vibe:textarea.prompt
            name="prompt"
            filesName="attachments"
            accept="image/*,.pdf,.md,.txt"
            :maxFiles="4"
            maxSize="5MB"
            :clearOnSubmit="true"
            @vibe:prompt-submit="sendPrompt($event.detail)"
        />
    </x-slot:composer>
</vibe:chat>
BLADE;
@endphp

<x-docs.ui.page
    :title="__('docs/chat.title')"
    :description="__('docs/chat.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/chat.title'), 'url' => route('docs.chat.index')],
    ]"
    currentRoute="docs.chat.index"
>
    <x-docs.ui.hero
        :badge="__('docs/chat.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:chat"
        :group="__('docs/chat.group')"
        :title="__('docs/chat.title')"
        :description="__('docs/chat.description')"
        currentRoute="docs.chat.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/chat.hero_preview.title')" :code="$heroSnippet">
        <div
            class="w-full max-w-2xl"
            @vibe:chat-reaction="window.$vibe?.toast?.info?.($event.detail.emoji + ' (' + $event.detail.count + ')')"
        >
            <vibe:chat id="hero-chat-demo" :surface="true" :autoScroll="true">
                <x-slot:header>
                    <div class="flex items-center gap-2.5 min-w-0">
                        <vibe:avatar :src="$sarahAvatar['src']" name="Design Sync" size="sm" indicator="online" />
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-foreground truncate">Design Review #408</p>
                            <p class="text-xs text-muted-foreground truncate">3 active collaborators</p>
                        </div>
                    </div>
                    <vibe:badge variant="success" size="xs" :dot="true">Live</vibe:badge>
                </x-slot:header>

                <vibe:chat.date label="Today" />

                <vibe:chat.bubble
                    position="start"
                    :avatar="$sarahAvatar"
                    name="Sarah"
                    role="Design"
                    time="09:40"
                    :attachments="$heroAttachments"
                    :reactions="[['emoji' => '🔥', 'count' => 3, 'active' => true], ['emoji' => '👀', 'count' => 1]]"
                >
                    Uploaded the revised header tokens and spec PDF — click the thumbnail to inspect it inside the lightbox.
                </vibe:chat.bubble>

                <vibe:chat.bubble
                    position="end"
                    :avatar="$youAvatar"
                    name="You"
                    time="09:42"
                    status="read"
                    :reply="['author' => 'Sarah', 'text' => 'Uploaded the revised header tokens and spec PDF...']"
                >
                    Mobile spacing looks razor-sharp! Merging this right after checks turn green.
                </vibe:chat.bubble>

                <vibe:chat.bubble
                    position="end"
                    :grouped="true"
                    :avatar="$youAvatar"
                    time="09:42"
                    status="read"
                    :reactions="[['emoji' => '✅', 'count' => 2]]"
                >
                    Both Blade and React chat primitives share the exact same bubble tokens.
                </vibe:chat.bubble>

                <vibe:chat.typing position="start" name="Alex" :avatar="$alexAvatar" />
            </vibe:chat>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/chat.installation.title')"
        :description="__('docs/chat.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/chat.installation.cli_title')"
            code="php artisan vibe:component chat"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/chat.usage.title')"
        :description="__('docs/chat.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/chat.usage.blade_title')" :code="$usageSnippet" />
    </x-docs.ui.section>

    {{-- 1. Alignment Modes (Split, Left & Right) --}}
    <x-docs.ui.section
        id="alignments"
        :title="__('docs/chat.alignments.title')"
        :description="__('docs/chat.alignments.desc')"
        divider
    >
        <div class="space-y-6">
            {{-- Interactive Alignment Switcher --}}
            <vibe:preview :title="__('docs/chat.alignments.interactive_title')" :code="$interactiveAlignSnippet">
                <div
                    x-data="{
                        align: 'split',
                        setAlign(mode) {
                            this.align = mode;
                            const log = this.$refs.alignHost?.querySelector('.vibe-chat-log');
                            if (!log) return;
                            log.classList.remove('vibe-chat-split', 'vibe-chat-left', 'vibe-chat-right');
                            log.classList.add('vibe-chat-' + mode);
                        }
                    }"
                    class="w-full max-w-2xl space-y-3"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-medium text-muted-foreground">
                            align="<span class="font-mono text-foreground" x-text="align">split</span>"
                        </span>
                        <div class="inline-flex items-center gap-1.5">
                            <button
                                type="button"
                                @click="setAlign('split')"
                                class="inline-flex items-center justify-center rounded-lg px-2.5 h-7 text-xs font-medium transition-colors cursor-pointer"
                                :class="align === 'split' ? 'bg-primary text-primary-foreground shadow-2xs' : 'bg-secondary text-secondary-foreground hover:bg-secondary/80'"
                            >
                                {{ __('docs/chat.alignments.split_label') }}
                            </button>
                            <button
                                type="button"
                                @click="setAlign('left')"
                                class="inline-flex items-center justify-center rounded-lg px-2.5 h-7 text-xs font-medium transition-colors cursor-pointer"
                                :class="align === 'left' ? 'bg-primary text-primary-foreground shadow-2xs' : 'bg-secondary text-secondary-foreground hover:bg-secondary/80'"
                            >
                                {{ __('docs/chat.alignments.left_label') }}
                            </button>
                            <button
                                type="button"
                                @click="setAlign('right')"
                                class="inline-flex items-center justify-center rounded-lg px-2.5 h-7 text-xs font-medium transition-colors cursor-pointer"
                                :class="align === 'right' ? 'bg-primary text-primary-foreground shadow-2xs' : 'bg-secondary text-secondary-foreground hover:bg-secondary/80'"
                            >
                                {{ __('docs/chat.alignments.right_label') }}
                            </button>
                        </div>
                    </div>

                    <div x-ref="alignHost">
                        <vibe:chat id="chat-align-interactive" :surface="true" align="split">
                            <vibe:chat.date label="Today" />
                            <vibe:chat.bubble position="start" :avatar="$sarahAvatar" name="Sarah" role="Design" time="09:40">
                                Updated the button spacing and chat surface tokens. Want to review the diff before launch?
                            </vibe:chat.bubble>
                            <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="09:41" status="read">
                                Yes! Everything looks super crisp in dark mode. Ready when CI finishes.
                            </vibe:chat.bubble>
                            <vibe:chat.bubble position="end" :grouped="true" :avatar="$youAvatar" time="09:41" status="delivered">
                                I also verified keyboard navigation across the composer area.
                            </vibe:chat.bubble>
                        </vibe:chat>
                    </div>
                </div>
            </vibe:preview>

            {{-- Split (Left & Right) --}}
            <vibe:preview :title="__('docs/chat.alignments.split_title')" :code="$splitSnippet">
                <div class="w-full max-w-2xl">
                    <vibe:chat id="chat-align-split" :surface="true" align="split">
                        <vibe:chat.date label="Today" />
                        <vibe:chat.bubble position="start" :avatar="$sarahAvatar" name="Sarah" role="Design" time="09:40">
                            Updated the button spacing and chat surface tokens. Want to review the diff before launch?
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="09:41" status="read">
                            Yes! Everything looks super crisp in dark mode. Ready when CI finishes.
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="end" :grouped="true" :avatar="$youAvatar" time="09:41" status="delivered">
                            I also verified keyboard navigation across the composer area.
                        </vibe:chat.bubble>
                    </vibe:chat>
                </div>
            </vibe:preview>

            {{-- All Left --}}
            <vibe:preview :title="__('docs/chat.alignments.left_title')" :code="$leftSnippet">
                <div class="w-full max-w-2xl">
                    <vibe:chat id="chat-align-left" :surface="true" align="left">
                        <vibe:chat.date label="Today" />
                        <vibe:chat.bubble position="start" :avatar="$sarahAvatar" name="Sarah" role="Design" time="09:40">
                            Updated the button spacing and chat surface tokens. Want to review the diff before launch?
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="09:41" status="read">
                            Yes! Everything looks super crisp in dark mode. Ready when CI finishes.
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="end" :grouped="true" :avatar="$youAvatar" time="09:41" status="delivered">
                            I also verified keyboard navigation across the composer area.
                        </vibe:chat.bubble>
                    </vibe:chat>
                </div>
            </vibe:preview>

            {{-- All Right --}}
            <vibe:preview :title="__('docs/chat.alignments.right_title')" :code="$rightSnippet">
                <div class="w-full max-w-2xl">
                    <vibe:chat id="chat-align-right" :surface="true" align="right">
                        <vibe:chat.date label="Today" />
                        <vibe:chat.bubble position="start" :avatar="$sarahAvatar" name="Sarah" role="Design" time="09:40">
                            Updated the button spacing and chat surface tokens. Want to review the diff before launch?
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="09:41" status="read">
                            Yes! Everything looks super crisp in dark mode. Ready when CI finishes.
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="end" :grouped="true" :avatar="$youAvatar" time="09:41" status="delivered">
                            I also verified keyboard navigation across the composer area.
                        </vibe:chat.bubble>
                    </vibe:chat>
                </div>
            </vibe:preview>
        </div>
    </x-docs.ui.section>

    {{-- 2. Variants, Grouping & Status --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/chat.variants.title')"
        :description="__('docs/chat.variants.desc')"
        divider
    >
        <div class="space-y-6">
            <vibe:preview :title="__('docs/chat.variants.variants_title')" :code="$variantsSnippet">
                <div class="w-full max-w-2xl">
                    <vibe:chat id="chat-variants-demo" :surface="true">
                        <vibe:chat.bubble position="start" variant="auto" :avatar="$sarahAvatar" name="Auto (Incoming)">
                            Automatic incoming tone (`variant="auto"` -> `secondary`).
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="end" variant="auto" :avatar="$youAvatar" name="Auto (Outgoing)">
                            Automatic outgoing tone (`variant="auto"` -> `primary`).
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="start" variant="default" :avatar="$sarahAvatar" name="Default">
                            Card background (`default`) with hairline border.
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="end" variant="primary" :avatar="$youAvatar" name="Primary">
                            High-contrast primary brand surface (`primary`).
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="start" variant="secondary" :avatar="$alexAvatar" name="Secondary">
                            Subtle muted surface (`secondary`).
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="end" variant="soft" :avatar="['name' => 'AI']" name="Soft AI">
                            Tinted accent container (`soft`).
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="start" variant="bordered" :avatar="$ninaAvatar" name="Bordered">
                            Clean transparent bordered surface (`bordered`).
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="start" variant="minimal" :avatar="['name' => 'Copilot']" name="Minimal Prose">
                            Flush assistant typography without an outer pill box (`minimal`).
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="start" variant="info" :showAvatar="false">
                            Info system notice (`info`).
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="start" variant="success" :showAvatar="false">
                            Deployment checks passed (`success`).
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="start" variant="warning" :tail="false" :showAvatar="false">
                            Webhook latency elevated (`warning`, `:tail="false"`).
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="start" variant="destructive" :tail="false" :showAvatar="false">
                            Payment authorization declined (`destructive`, `:tail="false"`).
                        </vibe:chat.bubble>
                    </vibe:chat>
                </div>
            </vibe:preview>

            <vibe:preview :title="__('docs/chat.variants.sizes_title')" :code="$sizesSnippet">
                <div class="w-full max-w-2xl">
                    <vibe:chat id="chat-sizes-demo" :surface="true">
                        <vibe:chat.bubble position="start" size="sm" :avatar="$sarahAvatar" name="Small (sm)">
                            Compact spacing and `text-xs` (`size="sm"`).
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="start" size="md" :avatar="$alexAvatar" name="Medium (md)">
                            Standard spacing and `text-sm` (`size="md"`, default).
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="end" size="lg" :avatar="$youAvatar" name="Large (lg) • No Tail" :tail="false" status="read">
                            Roomy padding (`size="lg"`) with uniform rounded corners (`:tail="false"`).
                        </vibe:chat.bubble>
                    </vibe:chat>
                </div>
            </vibe:preview>

            <vibe:preview :title="__('docs/chat.variants.grouping_title')" :code="$groupingSnippet">
                <div
                    class="w-full max-w-2xl"
                    @vibe:chat-retry="window.$vibe?.toast?.success?.('Message resent and delivered.')"
                >
                    <vibe:chat id="chat-grouping-demo" :surface="true">
                        <vibe:chat.bubble position="start" :avatar="$alexAvatar" name="Alex" time="10:12">
                            First message renders the avatar and header row.
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="start" :grouped="true" :avatar="$alexAvatar" time="10:12">
                            Second consecutive bubble collapses the avatar while preserving exact alignment indent.
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="start" :grouped="true" :avatar="$alexAvatar" time="10:13">
                            Third grouped bubble sits tightly in the stack.
                        </vibe:chat.bubble>

                        <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="10:14" status="sending">
                            Uploading release checksum...
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="end" :grouped="true" :avatar="$youAvatar" time="10:14" status="read" :edited="true">
                            Updated version tag to v1.9.4.
                        </vibe:chat.bubble>
                        <vibe:chat.bubble position="end" :grouped="true" id="retry-demo-msg" :avatar="$youAvatar" time="10:15" status="error">
                            Trigger webhook notification to staging cluster.
                        </vibe:chat.bubble>
                    </vibe:chat>
                </div>
            </vibe:preview>
        </div>
    </x-docs.ui.section>

    {{-- 3. Quoted Replies --}}
    <x-docs.ui.section
        id="replies"
        :title="__('docs/chat.replies.title')"
        :description="__('docs/chat.replies.desc')"
        divider
    >
        <vibe:preview :title="__('docs/chat.replies.styles_title')" :code="$repliesSnippet">
            <div class="w-full max-w-2xl">
                <vibe:chat id="chat-replies-demo" :surface="true">
                    <vibe:chat.bubble id="docs-reply-source-nina" position="start" :avatar="$ninaAvatar" name="Nina" role="PM" time="10:02">
                        Can you review the revised token contrast & PDF summary before launch?
                    </vibe:chat.bubble>

                    <vibe:chat.bubble
                        position="end"
                        :avatar="$youAvatar"
                        name="You"
                        time="10:04"
                        status="read"
                        replyStyle="inset"
                        :reply="[
                            'id' => 'docs-reply-source-nina',
                            'author' => 'Nina',
                            'time' => '10:02',
                            'text' => 'Can you review the revised token contrast & PDF summary before launch?',
                            'attachment' => 'ui-audit-v4.pdf',
                            'image' => $previewImage,
                        ]"
                    >
                        Inset card (`replyStyle="inset"`) with inner pill bar, attachment badge, thumbnail & click-to-jump!
                    </vibe:chat.bubble>

                    <vibe:chat.bubble
                        position="start"
                        :avatar="$alexAvatar"
                        name="Alex"
                        time="10:06"
                        replyStyle="above"
                        :reply="[
                            'id' => 'docs-reply-source-nina',
                            'author' => 'Nina',
                            'time' => '10:02',
                            'text' => 'Can you review the revised token contrast & PDF summary before launch?',
                        ]"
                    >
                        Floating quote positioned cleanly above the bubble (`replyStyle="above"`).
                    </vibe:chat.bubble>

                    <vibe:chat.bubble
                        position="end"
                        variant="soft"
                        :avatar="['name' => 'Vibe AI', 'color' => 'primary']"
                        name="Vibe AI"
                        time="10:07"
                        replyStyle="minimal"
                        :reply="[
                            'id' => 'docs-reply-source-nina',
                            'author' => 'Nina',
                            'text' => 'Can you review the revised token contrast & PDF summary before launch?',
                        ]"
                    >
                        Compact single-line reference (`replyStyle="minimal"`).
                    </vibe:chat.bubble>
                </vibe:chat>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Bubble Actions & Dynamic AI Buttons --}}
    <x-docs.ui.section
        id="bubble-actions"
        :title="__('docs/chat.bubble_actions.title')"
        :description="__('docs/chat.bubble_actions.desc')"
        divider
    >
        <vibe:preview :title="__('docs/chat.bubble_actions.layouts_title')" :code="$bubbleActionsSnippet">
            <div
                class="w-full max-w-2xl"
                x-data="{ lastEvent: '' }"
                @vibe:chat-action="lastEvent = $event.detail?.action + ($event.detail?.payload ? ' (' + JSON.stringify($event.detail.payload) + ')' : ''); window.$vibe?.toast?.info?.('Action: ' + $event.detail?.action);"
                @vibe:chat-edit="window.$vibe?.toast?.info?.('Edit requested')"
                @vibe:chat-delete="window.$vibe?.toast?.warning?.('Delete requested')"
            >
                <vibe:chat id="chat-actions-layouts-demo" :surface="true">
                    <vibe:chat.bubble
                        id="actions-toolbar-ex"
                        position="end"
                        name="Toolbar Capsule"
                        :avatar="$youAvatar"
                        :copyable="true"
                        :editable="true"
                        :deletable="true"
                        actionsVisibility="always"
                        actionsLayout="toolbar"
                        :actionButtons="[['label' => 'Pin', 'action' => 'pin', 'icon' => 'pin', 'placement' => 'menu']]"
                    >
                        <code class="font-mono text-xs px-1 py-0.5 rounded bg-muted/60">actionsLayout="toolbar"</code> keeps icon actions &amp; menu inside one clean floating capsule.
                    </vibe:chat.bubble>

                    <vibe:chat.bubble
                        id="actions-dropdown-ex"
                        position="end"
                        name="Dropdown Menu"
                        :avatar="$youAvatar"
                        :copyable="true"
                        :editable="true"
                        :deletable="true"
                        actionsVisibility="always"
                        actionsLayout="dropdown"
                        :actionButtons="[['label' => 'Bookmark', 'action' => 'bookmark', 'icon' => 'pin']]"
                    >
                        <code class="font-mono text-xs px-1 py-0.5 rounded bg-muted/60">actionsLayout="dropdown"</code> collapses all utilities into a crisp <code class="font-mono text-xs px-1 py-0.5 rounded bg-muted/60">⋯</code> <code class="font-mono text-xs px-1 py-0.5 rounded bg-muted/60">&lt;vibe:dropdown&gt;</code>.
                    </vibe:chat.bubble>

                    <vibe:chat.bubble
                        id="actions-split-ex"
                        position="start"
                        name="Split Capsule"
                        :avatar="$sarahAvatar"
                        :copyable="true"
                        :editable="true"
                        :deletable="true"
                        actionsVisibility="always"
                        actionsLayout="split"
                        :actionButtons="[['label' => 'Follow up', 'action' => 'followup', 'icon' => 'sparkles']]"
                    >
                        <code class="font-mono text-xs px-1 py-0.5 rounded bg-muted/60">actionsLayout="split"</code> pairs 1-click Copy with a <code class="font-mono text-xs px-1 py-0.5 rounded bg-muted/60">⋯</code> dropdown for everything else.
                    </vibe:chat.bubble>

                    <vibe:chat.bubble
                        id="actions-ai-dynamic-ex"
                        position="start"
                        name="Vibe AI"
                        role="Copilot"
                        variant="soft"
                        :avatar="['name' => 'Vibe AI', 'color' => 'primary']"
                        :copyable="true"
                        actionsVisibility="always"
                        actionsLayout="below"
                        :actionButtons="[['label' => 'Regenerate', 'action' => 'regenerate', 'icon' => 'refresh']]"
                        buttonsPlacement="inside"
                        :buttons="[
                            ['label' => 'Setujui Tool Call', 'action' => 'approve-tool', 'variant' => 'primary', 'icon' => 'check', 'payload' => ['scope' => 'stock']],
                            ['label' => 'Mode Eksekusi', 'type' => 'dropdown', 'variant' => 'secondary', 'icon' => 'sliders', 'items' => [
                                ['label' => 'Dry Run (Preview)', 'action' => 'mode-dry', 'icon' => 'sparkles'],
                                ['label' => 'Apply Immediately', 'action' => 'mode-apply', 'icon' => 'check'],
                                ['separator' => true],
                                ['label' => 'Tolak & Laporkan', 'action' => 'mode-reject', 'variant' => 'destructive', 'icon' => 'x'],
                            ]],
                            ['type' => 'pill', 'label' => 'Lihat Log', 'action' => 'view-log', 'variant' => 'secondary'],
                            ['type' => 'icon', 'title' => 'Helpful', 'action' => 'helpful', 'icon' => 'thumbs-up'],
                        ]"
                    >
                        `actionsLayout="below"` + `:buttons` (`primary`, `dropdown`, `pill`, `icon`) for AI confirmations.
                        <x-slot:footer>
                            <span x-show="lastEvent" x-text="'Triggered: ' + lastEvent"></span>
                        </x-slot:footer>
                    </vibe:chat.bubble>
                </vibe:chat>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Rich Features --}}
    <x-docs.ui.section
        id="rich"
        :title="__('docs/chat.rich.title')"
        :description="__('docs/chat.rich.desc')"
        divider
    >
        <vibe:preview :title="__('docs/chat.rich.preview_title')" :code="$richSnippet">
            <div class="w-full max-w-2xl">
                <vibe:chat id="chat-rich-demo" :surface="true">
                    <vibe:chat.date label="Yesterday" />
                    <vibe:chat.bubble id="rich-nina-msg" position="start" :avatar="$ninaAvatar" name="Nina" role="PM" time="17:45" :copyable="true" actionsLayout="toolbar">
                        Can you share the latest dashboard screenshot plus the audit PDF?
                    </vibe:chat.bubble>

                    <vibe:chat.date label="Today" />
                    <vibe:chat.bubble
                        position="end"
                        :avatar="$youAvatar"
                        name="You"
                        time="09:10"
                        status="read"
                        :reply="[
                            'id' => 'rich-nina-msg',
                            'author' => 'Nina',
                            'time' => '17:45',
                            'text' => 'Can you share the latest dashboard screenshot plus the audit PDF?',
                            'image' => $previewImage,
                            'attachment' => '2 files',
                        ]"
                        :attachments="$richAttachments"
                        :reactions="[['emoji' => '👍', 'count' => 4, 'active' => true], ['emoji' => '🚀', 'count' => 2]]"
                    >
                        Attached both below! Click the image tile to zoom inside ImageLightbox.
                    </vibe:chat.bubble>

                    <vibe:chat.typing position="start" name="Nina" :avatar="$ninaAvatar" label="reviewing attachments" />
                </vibe:chat>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Interactive Chat with Standard Textarea --}}
    <x-docs.ui.section
        id="composer-textarea"
        :title="__('docs/chat.composer_textarea.title')"
        :description="__('docs/chat.composer_textarea.desc')"
        divider
    >
        <vibe:preview :title="__('docs/chat.composer_textarea.preview_title')" :code="$composerTextareaSnippet">
            <div
                x-data="window.vibeDocsChatTextareaDemo()"
                class="w-full max-w-2xl"
            >
                <vibe:chat id="chat-composer-textarea-demo" :surface="true" :autoScroll="true" :fullHeight="true" class="h-145">
                    <x-slot:header>
                        <div class="flex flex-wrap items-center justify-between w-full gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <vibe:avatar :src="$ninaAvatar['src']" name="Nina" size="sm" indicator="online" />
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-foreground truncate">{{ __('docs/chat.composer_textarea.header_title') }}</p>
                                    <p class="text-xs text-muted-foreground truncate">{{ __('docs/chat.composer_textarea.header_subtitle') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <template x-for="mode in ['split', 'left', 'right']" :key="mode">
                                    <button
                                        type="button"
                                        @click="setAlign(mode)"
                                        class="inline-flex items-center justify-center rounded-lg px-2 h-6 text-xs font-medium transition-colors cursor-pointer"
                                        :class="align === mode ? 'bg-primary text-primary-foreground shadow-2xs' : 'bg-secondary text-secondary-foreground hover:bg-secondary/80'"
                                        x-text="mode"
                                    ></button>
                                </template>
                                <vibe:button size="xs" variant="secondary" type="button" @click="reset()">
                                    {{ __('docs/chat.composer_textarea.reset_label') }}
                                </vibe:button>
                            </div>
                        </div>
                    </x-slot:header>

                    <vibe:chat.date label="Today" />
                    <vibe:chat.bubble position="start" :avatar="$ninaAvatar" name="Nina" role="Support" time="10:02">
                        Hi there! How can we help with your Vibe UI integration today?
                    </vibe:chat.bubble>
                    <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="10:03" status="read">
                        Testing the standard Textarea composer inside &lt;vibe:chat&gt;.
                    </vibe:chat.bubble>
                    <vibe:chat.bubble position="end" :grouped="true" :avatar="$youAvatar" time="10:03" status="read">
                        We also want to verify how multiple turns scroll cleanly above the docked composer.
                    </vibe:chat.bubble>
                    <vibe:chat.bubble position="start" :avatar="$ninaAvatar" name="Nina" role="Support" time="10:04">
                        Great! Try switching between Split, Left, and Right alignment above or pressing Enter to send a new message.
                    </vibe:chat.bubble>
                    <vibe:chat.bubble position="start" :grouped="true" :avatar="$ninaAvatar" time="10:04">
                        Consecutive grouped messages keep avatar alignment automatically.
                    </vibe:chat.bubble>
                    <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="10:05" status="read">
                        Looks crisp — autoScroll keeps the newest reply anchored in view.
                    </vibe:chat.bubble>

                    <template x-for="msg in messages" :key="msg.id">
                        <div
                            class="vibe-chat-row flex items-start gap-2.5 w-full"
                            :class="msg.position === 'end' ? 'vibe-chat-row-end' : 'vibe-chat-row-start'"
                        >
                            <template x-if="!msg.grouped">
                                <div class="vibe-chat-avatar shrink-0 mt-0.5">
                                    <span
                                        class="inline-flex items-center justify-center size-8 rounded-full text-xs font-semibold border border-border"
                                        :class="msg.position === 'end' ? 'bg-primary/15 text-primary' : 'bg-secondary text-secondary-foreground'"
                                        x-text="msg.initials"
                                    ></span>
                                </div>
                            </template>
                            <template x-if="msg.grouped">
                                <span class="vibe-chat-avatar-spacer size-8 shrink-0" aria-hidden="true"></span>
                            </template>

                            <div class="vibe-chat-col flex flex-col gap-1 min-w-0 max-w-[85%] sm:max-w-[75%]">
                                <template x-if="!msg.grouped">
                                    <div class="vibe-chat-meta flex items-center gap-1.5 px-1 text-xs">
                                        <span class="font-semibold text-foreground" x-text="msg.name"></span>
                                        <span class="text-[11px] text-muted-foreground tabular-nums" x-text="msg.time"></span>
                                    </div>
                                </template>
                                <div
                                    class="vibe-chat-bubble relative min-w-0 px-3.5 py-2.5 text-sm leading-relaxed vibe-chat-bubble-tail"
                                    :class="msg.position === 'end' ? 'bg-primary text-primary-foreground shadow-2xs' : 'bg-secondary text-secondary-foreground border border-border/50'"
                                >
                                    <div class="vibe-chat-text whitespace-pre-wrap" x-text="msg.text"></div>
                                </div>
                                <template x-if="msg.status">
                                    <div class="vibe-chat-status flex items-center gap-1.5 px-1 text-[11px] text-muted-foreground" x-text="msg.status"></div>
                                </template>
                            </div>
                        </div>
                    </template>

                    <template x-if="isTyping">
                        <vibe:chat.typing position="start" name="Nina" :avatar="$ninaAvatar" />
                    </template>

                    <x-slot:composer>
                        <div class="space-y-2" @keydown="if ($event.key === 'Enter' && !$event.shiftKey) { $event.preventDefault(); send(); }">
                            <vibe:textarea
                                id="chat-standard-textarea-input"
                                name="chat_standard_textarea"
                                :rows="2"
                                :autoResize="true"
                                :placeholder="__('docs/chat.composer_textarea.placeholder')"
                            />
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] text-muted-foreground">
                                    <kbd class="font-mono px-1 py-0.5 rounded bg-muted">Enter</kbd> send · <kbd class="font-mono px-1 py-0.5 rounded bg-muted">Shift+Enter</kbd> newline
                                </span>
                                <vibe:button size="sm" variant="primary" type="button" @click="send()">
                                    {{ __('docs/chat.composer_textarea.send_label') }}
                                </vibe:button>
                            </div>
                        </div>
                    </x-slot:composer>
                </vibe:chat>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Interactive AI Chat with Prompt Textarea --}}
    <x-docs.ui.section
        id="composer-prompt"
        :title="__('docs/chat.composer_prompt.title')"
        :description="__('docs/chat.composer_prompt.desc')"
        divider
    >
        <vibe:preview :title="__('docs/chat.composer_prompt.preview_title')" :code="$composerPromptSnippet">
            <div
                x-data="window.vibeDocsChatPromptDemo()"
                @vibe:prompt-submit="handlePrompt($event.detail)"
                class="w-full max-w-2xl"
            >
                <vibe:chat id="chat-composer-prompt-demo" :surface="true" :autoScroll="true" :fullHeight="true" class="h-150">
                    <x-slot:header>
                        <div class="flex flex-wrap items-center justify-between w-full gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <vibe:avatar name="Vibe AI" color="primary" size="sm" indicator="online" />
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-foreground truncate">{{ __('docs/chat.composer_prompt.header_title') }}</p>
                                    <p class="text-xs text-muted-foreground truncate">{{ __('docs/chat.composer_prompt.header_subtitle') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <template x-for="mode in ['split', 'left', 'right']" :key="mode">
                                    <button
                                        type="button"
                                        @click="setAlign(mode)"
                                        class="inline-flex items-center justify-center rounded-lg px-2 h-6 text-xs font-medium transition-colors cursor-pointer"
                                        :class="align === mode ? 'bg-primary text-primary-foreground shadow-2xs' : 'bg-secondary text-secondary-foreground hover:bg-secondary/80'"
                                        x-text="mode"
                                    ></button>
                                </template>
                                <vibe:button size="xs" variant="secondary" type="button" @click="reset()">
                                    {{ __('docs/chat.composer_prompt.reset_label') }}
                                </vibe:button>
                            </div>
                        </div>
                    </x-slot:header>

                    <vibe:chat.date label="Today" />
                    <vibe:chat.bubble
                        position="start"
                        variant="soft"
                        :avatar="['name' => 'Vibe AI', 'color' => 'primary', 'indicator' => 'online']"
                        name="Vibe AI"
                        role="Copilot"
                        time="10:15"
                        :reactions="[['emoji' => '✨', 'count' => 1]]"
                    >
                        Drop screenshots or PDF files anywhere, paste from clipboard (Ctrl/Cmd+V), and ask any question.
                    </vibe:chat.bubble>
                    <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="10:16" status="read">
                        Can you review our checkout spacing and contrast before we ship v1.9?
                    </vibe:chat.bubble>
                    <vibe:chat.bubble
                        position="start"
                        variant="soft"
                        :avatar="['name' => 'Vibe AI', 'color' => 'primary', 'indicator' => 'online']"
                        name="Vibe AI"
                        role="Copilot"
                        time="10:16"
                    >
                        Checked your cards and summary panel: primary CTA contrast passes AA cleanly, and increasing vertical padding between line items improves scanability.
                    </vibe:chat.bubble>
                    <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="10:17" status="read">
                        Perfect. Drop another screenshot here if we want to compare mobile breakpoints!
                    </vibe:chat.bubble>
                    <vibe:chat.bubble
                        position="start"
                        variant="soft"
                        :avatar="['name' => 'Vibe AI', 'color' => 'primary', 'indicator' => 'online']"
                        name="Vibe AI"
                        role="Copilot"
                        time="10:18"
                        :reactions="[['emoji' => '👍', 'count' => 2]]"
                    >
                        Ready whenever you are — send or paste any image to inspect it with ImageLightbox.
                    </vibe:chat.bubble>

                    <template x-for="msg in messages" :key="msg.id">
                        <div
                            class="vibe-chat-row flex items-start gap-2.5 w-full"
                            :class="msg.position === 'end' ? 'vibe-chat-row-end' : 'vibe-chat-row-start'"
                        >
                            <div class="vibe-chat-avatar shrink-0 mt-0.5">
                                <span
                                    class="inline-flex items-center justify-center size-8 rounded-full text-xs font-semibold border border-border"
                                    :class="msg.position === 'end' ? 'bg-primary/15 text-primary' : 'bg-primary/10 text-primary'"
                                    x-text="msg.initials"
                                ></span>
                            </div>

                            <div class="vibe-chat-col flex flex-col gap-1 min-w-0 max-w-[85%] sm:max-w-[75%]">
                                <div class="vibe-chat-meta flex items-center gap-1.5 px-1 text-xs">
                                    <span class="font-semibold text-foreground" x-text="msg.name"></span>
                                    <span class="text-[11px] text-muted-foreground tabular-nums" x-text="msg.time"></span>
                                </div>
                                <div
                                    class="vibe-chat-bubble relative min-w-0 px-3.5 py-2.5 text-sm leading-relaxed vibe-chat-bubble-tail"
                                    :class="msg.position === 'end' ? 'bg-primary text-primary-foreground shadow-2xs' : 'bg-primary/10 text-foreground border border-primary/20'"
                                >
                                    <div class="vibe-chat-text whitespace-pre-wrap" x-text="msg.text"></div>

                                    <template x-if="msg.attachments && msg.attachments.length > 0">
                                        <div class="vibe-chat-attachments mt-2 flex flex-wrap items-center gap-2">
                                            <template x-for="(att, idx) in msg.attachments" :key="idx">
                                                <div>
                                                    <template x-if="att.isImage && att.src">
                                                        <div class="size-16 rounded-xl border border-border bg-muted overflow-hidden shadow-2xs shrink-0">
                                                            <button
                                                                type="button"
                                                                @click.stop="openLightbox(att)"
                                                                :aria-label="'Preview ' + att.name"
                                                                class="block size-full cursor-zoom-in"
                                                            >
                                                                <img :src="att.src" :alt="att.name" class="size-full object-cover" />
                                                            </button>
                                                        </div>
                                                    </template>
                                                    <template x-if="!att.isImage">
                                                        <div class="size-16 rounded-xl border border-border bg-background/95 text-foreground overflow-hidden shadow-2xs p-1.5 flex flex-col justify-between text-left shrink-0 select-none">
                                                            <div class="flex items-center gap-1 min-w-0">
                                                                <span class="text-[9px] font-bold uppercase text-muted-foreground truncate" x-text="att.ext"></span>
                                                            </div>
                                                            <div class="min-w-0">
                                                                <p class="text-[10px] font-medium text-foreground leading-tight truncate" x-text="att.name"></p>
                                                                <p class="text-[9px] text-muted-foreground leading-tight truncate tabular-nums mt-0.5" x-text="att.size"></p>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>

                    <template x-if="streaming">
                        <vibe:chat.typing
                            position="start"
                            variant="soft"
                            name="Vibe AI"
                            :avatar="['name' => 'Vibe AI', 'color' => 'primary', 'indicator' => 'online']"
                            label="thinking..."
                        />
                    </template>

                    <x-slot:composer>
                        <vibe:textarea.prompt
                            id="chat-ai-prompt-input"
                            name="chat_ai_prompt"
                            filesName="chat_ai_files"
                            accept="image/*,.pdf,.md,.txt"
                            :maxFiles="4"
                            maxSize="5MB"
                            :placeholder="__('docs/chat.composer_prompt.placeholder')"
                            :info="__('docs/chat.composer_prompt.info')"
                            :clearOnSubmit="true"
                            @vibe:prompt-stop="stopStream()"
                        />
                    </x-slot:composer>
                </vibe:chat>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Full-Height Assistant, Extras, Rich Text & Livewire + @blaze Guide --}}
    <x-docs.ui.section
        id="livewire-dan-blaze"
        :title="__('docs/chat.livewire_ai.title')"
        :description="__('docs/chat.livewire_ai.desc')"
        divider
    >
        <div class="space-y-6">
            <vibe:preview :title="__('docs/chat.livewire_ai.preview_title')">
                <vibe:preview.code>
@@php
    $mentionCatalog = [
        [
            'id' => 'matcha',
            'label' => 'Matcha Latte',
            'subtitle' => 'Beverage',
            'category' => 'Menu',
            'trigger' => '@',
            // 'avatar' => 'https://example.com/matcha.jpg', // opsional thumbnail
            'children' => [
                ['id' => 'matcha-oat', 'label' => 'Matcha Latte — Oat Milk', 'subtitle' => 'Rp 36.000'],
                ['id' => 'matcha-almond', 'label' => 'Matcha Latte — Almond Milk', 'subtitle' => 'Rp 38.000'],
            ],
        ],
        ['id' => 'croissant', 'label' => 'Butter Croissant', 'subtitle' => 'Bakery', 'category' => 'Menu', 'trigger' => '@'],
        ['id' => 'cmd-stock', 'label' => 'stock-report', 'subtitle' => 'Cek stok menipis', 'category' => 'Command', 'trigger' => '/'],
        ['id' => 'tag-seasonal', 'label' => 'menu-musiman', 'subtitle' => 'Koleksi menu musiman', 'category' => 'Tag', 'trigger' => '#'],
    ];
@@endphp

<\vibe:chat id="ai-assistant" :surface="true" :fullHeight="true" :autoScroll="true" class="h-160">
    <\x-slot:header>
        <div class="flex items-center justify-between w-full">
            <span class="text-sm font-semibold text-foreground">Assistant Full-Height Preview</span>
            <\vibe:badge variant="secondary" size="xs">fullHeight="true"</\vibe:badge>
        </div>
    </\x-slot:header>

    <\vibe:chat.date label="Today" />

    <\vibe:chat.bubble
        position="start"
        name="Smart Cafe AI"
        role="MCP"
        :rich="true"
        :copyable="true"
        actionsLayout="below"
        :actionButtons="[
            ['label' => 'Regenerate', 'action' => 'regenerate', 'icon' => 'refresh'],
            ['label' => 'Pin', 'action' => 'pin', 'icon' => 'pin', 'placement' => 'menu'],
        ]"
        buttonsPlacement="inside"
        :buttons="[
            ['label' => 'Setujui & Tambah', 'action' => 'approve-order', 'variant' => 'primary', 'icon' => 'check', 'payload' => ['qty' => 2]],
            ['label' => 'Ubah Varian', 'type' => 'dropdown', 'variant' => 'secondary', 'icon' => 'sliders', 'items' => [
                ['label' => 'Oat Milk (Rp 36.000)', 'action' => 'set-variant', 'payload' => ['variant' => 'Oat Milk'], 'icon' => 'sparkles'],
                ['label' => 'Almond Milk (Rp 38.000)', 'action' => 'set-variant', 'payload' => ['variant' => 'Almond Milk'], 'icon' => 'sparkles'],
                ['separator' => true],
                ['label' => 'Tanpa Tambahan', 'action' => 'set-variant', 'payload' => ['variant' => 'Regular']],
            ]],
            ['label' => 'Batalkan', 'action' => 'cancel-order', 'variant' => 'ghost', 'icon' => 'x'],
            ['type' => 'pill', 'label' => 'Lihat Resep', 'action' => 'view-recipe', 'variant' => 'secondary'],
        ]"
    >
        Rekomendasi **Matcha Latte**:
        - Gunakan susu oat untuk rasa lebih creamy
        - Cek stok di [Katalog Produk](/products/matcha)
        <\x-slot:extras>
            <div class="rounded-xl border border-border/80 bg-card p-3 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-foreground truncate">Uji Matcha Latte</p>
                    <p class="text-[11px] text-muted-foreground">Rp 32.000 • Stok 14</p>
                </div>
                <\vibe:badge variant="secondary" size="xs">Pending</\vibe:badge>
            </div>
        </\x-slot:extras>
        <\x-slot:footer>
            <span>2 alat MCP dipanggil</span>
        </\x-slot:footer>
    </\vibe:chat.bubble>

    <\vibe:chat.bubble
        id="msg-failed"
        position="end"
        status="error"
        errorMessage="Koneksi MCP timeout (504)."
        :copyable="true"
        :editable="true"
        :deletable="true"
        actionsVisibility="always"
        actionsLayout="dropdown"
        :actionButtons="[['label' => 'Pin pesan', 'action' => 'pin', 'icon' => 'pin']]"
        @@vibe:chat-retry="Livewire.dispatch('retry-message', { id: $event.detail.id })"
    >
        Tolong cek pesanan meja 4
        <\x-slot:footer>
            <span>Model: Fast</span>
        </\x-slot:footer>
    </\vibe:chat.bubble>

    <\x-slot:composer>
        <\vibe:textarea.prompt
            name="prompt"
            filesName="attachments"
            accept="image/*,.pdf,.md,.txt"
            :maxFiles="4"
            maxSize="5MB"
            loadingMode="spinner"
            :mentionTriggers="['@', '/', '#']"
            :mentions="$mentionCatalog"
            :suggestions="['Cek stok hari ini', 'Ringkas penjualan']"
        />
    </\x-slot:composer>
</\vibe:chat>
                </vibe:preview.code>

                <div
                    class="w-full max-w-2xl h-160"
                    x-data="{
                        aiStatus: 'pending',
                        selectedVariant: 'Oat Milk',
                        lastAction: ''
                    }"
                    @vibe:chat-action="
                        const d = $event.detail || {};
                        if (d.action === 'approve-order') {
                            aiStatus = 'approved';
                            lastAction = 'Pesanan (' + selectedVariant + ') disetujui';
                        } else if (d.action === 'cancel-order') {
                            aiStatus = 'cancelled';
                            lastAction = 'Dibatalkan pengguna';
                        } else if (d.action === 'set-variant' && d.payload?.variant) {
                            selectedVariant = d.payload.variant;
                            aiStatus = 'pending';
                            lastAction = 'Varian diubah ke ' + d.payload.variant;
                        } else if (d.action) {
                            lastAction = 'Aksi: ' + d.action;
                        }
                    "
                >
                    <vibe:chat id="chat-fullheight-preview" :surface="true" :fullHeight="true" :autoScroll="true">
                        <x-slot:header>
                            <div class="flex items-center justify-between w-full">
                                <span class="text-sm font-semibold text-foreground">Assistant Full-Height Preview</span>
                                <vibe:badge variant="secondary" size="xs">fullHeight="true"</vibe:badge>
                            </div>
                        </x-slot:header>

                        <vibe:chat.date label="Today" />

                        <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="10:28" status="read">
                            Halo Vibe AI, tolong cek ringkasan penjualan minuman terlaris pagi ini.
                        </vibe:chat.bubble>

                        <vibe:chat.bubble position="start" :avatar="['name' => 'Vibe AI', 'color' => 'primary']" name="Vibe AI" role="MCP" time="10:28">
                            Pagi ini Matcha Latte memimpin dengan 38 cup terjual, disusul Es Kopi Susu (29 cup) dan Butter Croissant (21 pcs).
                        </vibe:chat.bubble>

                        <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="10:29" status="read">
                            Sip! Menu apa yang paling cocok direkomendasikan untuk stok varian susu oat?
                        </vibe:chat.bubble>

                        <vibe:chat.bubble position="start" :avatar="['name' => 'Vibe AI', 'color' => 'primary']" name="Vibe AI" role="MCP" time="10:29">
                            Saya siapkan rekomendasi pesanan &amp; opsi varian di bawah agar bisa langsung disetujui satu klik.
                        </vibe:chat.bubble>

                        <vibe:chat.bubble
                            id="preview-ai-msg"
                            position="start"
                            name="Vibe AI"
                            role="MCP"
                            time="10:30"
                            :rich="true"
                            :copyable="true"
                            actionsLayout="below"
                            :actionButtons="[
                                ['label' => 'Regenerate', 'action' => 'regenerate', 'icon' => 'refresh'],
                                ['label' => 'Pin', 'action' => 'pin', 'icon' => 'pin', 'placement' => 'menu'],
                            ]"
                            buttonsPlacement="inside"
                            :buttons="[
                                ['label' => 'Setujui & Tambah', 'action' => 'approve-order', 'variant' => 'primary', 'icon' => 'check', 'payload' => ['qty' => 2]],
                                ['label' => 'Ubah Varian', 'type' => 'dropdown', 'variant' => 'secondary', 'icon' => 'sliders', 'items' => [
                                    ['label' => 'Oat Milk (Rp 36.000)', 'action' => 'set-variant', 'payload' => ['variant' => 'Oat Milk'], 'icon' => 'sparkles'],
                                    ['label' => 'Almond Milk (Rp 38.000)', 'action' => 'set-variant', 'payload' => ['variant' => 'Almond Milk'], 'icon' => 'sparkles'],
                                    ['separator' => true],
                                    ['label' => 'Tanpa Tambahan', 'action' => 'set-variant', 'payload' => ['variant' => 'Regular']],
                                ]],
                                ['label' => 'Batalkan', 'action' => 'cancel-order', 'variant' => 'ghost', 'icon' => 'x'],
                                ['type' => 'pill', 'label' => 'Lihat Resep', 'action' => 'view-recipe', 'variant' => 'secondary'],
                            ]"
                        >
                            Rekomendasi **Matcha Latte**:
                            - Gunakan susu oat untuk tekstur lebih lembut
                            - Detail resep ada di [Dokumen Menu](/docs/blade/chat)
                            <x-slot:extras>
                                <div class="rounded-xl border border-border/80 bg-card p-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-foreground truncate">Uji Matcha Latte</p>
                                        <p class="text-[11px] text-muted-foreground">
                                            <span x-text="selectedVariant">Oat Milk</span> • <span x-text="lastAction || 'Menunggu konfirmasi'">Menunggu konfirmasi</span>
                                        </p>
                                    </div>
                                    <vibe:badge
                                        size="xs"
                                        x-bind:class="aiStatus === 'approved' ? 'bg-success/15 text-success border-success/30' : (aiStatus === 'cancelled' ? 'bg-destructive/15 text-destructive border-destructive/30' : '')"
                                        variant="secondary"
                                        x-text="aiStatus === 'approved' ? 'Approved' : (aiStatus === 'cancelled' ? 'Cancelled' : 'Pending')"
                                    >Pending</vibe:badge>
                                </div>
                            </x-slot:extras>
                            <x-slot:footer>
                                <span>Tool: catalog_lookup</span>
                            </x-slot:footer>
                        </vibe:chat.bubble>

                        <vibe:chat.bubble
                            id="preview-retry-msg"
                            position="end"
                            name="You"
                            time="10:31"
                            status="error"
                            errorMessage="Timeout menghubungi server."
                            :copyable="true"
                            :editable="true"
                            :deletable="true"
                            actionsVisibility="always"
                            actionsLayout="dropdown"
                            :actionButtons="[['label' => 'Pin pesan', 'action' => 'pin', 'icon' => 'pin']]"
                        >
                            Tampilkan stok varian oat ukuran Large
                            <x-slot:footer>
                                <span>Draft tersimpan</span>
                            </x-slot:footer>
                        </vibe:chat.bubble>

                        <x-slot:composer>
                            <vibe:textarea.prompt
                                id="chat-fullheight-prompt"
                                name="chat_fullheight_prompt"
                                filesName="chat_fullheight_files"
                                accept="image/*,.pdf,.md,.txt"
                                :maxFiles="4"
                                maxSize="5MB"
                                :placeholder="__('docs/chat.livewire_ai.prompt_placeholder')"
                                loadingMode="spinner"
                                :mentionTriggers="['@', '/', '#']"
                                :mentions="[
                                    ['id' => 'matcha', 'label' => 'Matcha Latte', 'subtitle' => 'Beverage', 'category' => 'Menu', 'trigger' => '@', 'children' => [
                                        ['id' => 'matcha-oat', 'label' => 'Matcha Latte — Oat Milk', 'subtitle' => 'Rp 36.000'],
                                        ['id' => 'matcha-almond', 'label' => 'Matcha Latte — Almond Milk', 'subtitle' => 'Rp 38.000'],
                                    ]],
                                    ['id' => 'croissant', 'label' => 'Butter Croissant', 'subtitle' => 'Bakery', 'category' => 'Menu', 'trigger' => '@'],
                                    ['id' => 'kopi-susu', 'label' => 'Es Kopi Susu', 'subtitle' => 'Signature Coffee', 'category' => 'Menu', 'trigger' => '@'],
                                    ['id' => 'cmd-stock', 'label' => 'stock-report', 'subtitle' => 'Cek stok menipis', 'category' => 'Command', 'trigger' => '/'],
                                    ['id' => 'cmd-sales', 'label' => 'sales-summary', 'subtitle' => 'Ringkas penjualan hari ini', 'category' => 'Command', 'trigger' => '/'],
                                    ['id' => 'cmd-promo', 'label' => 'promo-bundle', 'subtitle' => 'Buat paket promo', 'category' => 'Command', 'trigger' => '/'],
                                    ['id' => 'tag-seasonal', 'label' => 'menu-musiman', 'subtitle' => 'Koleksi menu musiman', 'category' => 'Tag', 'trigger' => '#'],
                                    ['id' => 'tag-vip', 'label' => 'meja-vip', 'subtitle' => 'Pesanan area VIP', 'category' => 'Tag', 'trigger' => '#'],
                                ]"
                                :suggestions="['Cek stok hari ini', 'Ringkas penjualan']"
                            />
                        </x-slot:composer>
                    </vibe:chat>
                </div>
            </vibe:preview>

            <vibe:alert variant="info" :title="__('docs/chat.livewire_ai.blaze_title')">
                {{ __('docs/chat.livewire_ai.blaze_desc') }}
            </vibe:alert>
        </div>
    </x-docs.ui.section>

    {{-- Composer, Header & Footer Surface Variants --}}
    <x-docs.ui.section
        id="composer-styles"
        :title="__('docs/chat.composer_styles.title')"
        :description="__('docs/chat.composer_styles.desc')"
        divider
    >
        <vibe:preview :title="__('docs/chat.composer_styles.preview_title')" :code="$composerStylesSnippet">
            @php
                $surfaceVariantOptions = [
                    ['value' => 'default', 'label' => __('docs/chat.composer_styles.default_label')],
                    ['value' => 'transparent', 'label' => __('docs/chat.composer_styles.transparent_label')],
                    ['value' => 'floating', 'label' => __('docs/chat.composer_styles.floating_label')],
                    ['value' => 'glass', 'label' => __('docs/chat.composer_styles.glass_label')],
                    ['value' => 'muted', 'label' => __('docs/chat.composer_styles.muted_label')],
                ];
            @endphp
            <div
                class="w-full max-w-2xl"
                x-data="{ headerMode: 'transparent', footerMode: 'transparent' }"
                @vibe-select-change="
                    if ($event.detail?.name === 'chat_header_mode' && $event.detail?.value) headerMode = $event.detail.value;
                    if ($event.detail?.name === 'chat_footer_mode' && $event.detail?.value) footerMode = $event.detail.value;
                "
                x-effect="
                    const root = $el.querySelector('#chat-composer-styles-demo');
                    if (!root) return;
                    const hdr = root.querySelector('.vibe-chat-header');
                    const ftr = root.querySelector('.vibe-chat-footer');
                    const box = root.querySelector('.vibe-prompt-composer');
                    const strip = (el, cls) => cls.forEach(c => el && el.classList.remove(c));
                    const apply = (el, add) => add.forEach(c => el && el.classList.add(c));
                    const allHdr = ['vibe-chat-header-floating', 'absolute', 'inset-x-3', 'top-3', 'z-20', 'rounded-xl', 'border', 'border-border/75', 'px-4', 'py-3', 'px-3.5', 'py-2.5', 'first:rounded-t-[inherit]', 'bg-card/85', 'shadow-md', 'shadow-black/15', 'border-b', 'border-b-0', 'border-border/80', 'border-border/50', 'bg-muted/25', 'bg-muted/40', 'bg-background/55', 'bg-transparent', 'backdrop-blur-md'];
                    const allFtr = ['vibe-chat-footer-floating', 'relative', 'absolute', 'inset-x-0', 'bottom-0', 'pt-4', 'pt-8', 'pointer-events-none', '[&>*]:pointer-events-auto', 'bg-linear-to-t', 'from-card', 'via-card/85', 'to-transparent', 'border-t', 'border-t-0', 'border-border/80', 'border-border/75', 'border-border/50', 'bg-background/60', 'bg-background/55', 'bg-muted/30', 'bg-transparent', 'backdrop-blur-md'];
                    const allBox = ['bg-background', 'bg-transparent', 'bg-card/65', 'bg-muted/60', 'backdrop-blur-md', 'border-input', 'border-border/70', 'border-transparent', 'shadow-2xs', 'shadow-sm'];
                    strip(hdr, allHdr); strip(ftr, allFtr); strip(box, allBox);
                    if (headerMode === 'transparent') {
                        apply(hdr, ['px-4', 'py-3', 'first:rounded-t-[inherit]', 'border-b-0', 'bg-transparent']);
                    } else if (headerMode === 'floating') {
                        apply(hdr, ['vibe-chat-header-floating', 'absolute', 'inset-x-3', 'top-3', 'z-20', 'rounded-xl', 'border', 'border-border/75', 'px-3.5', 'py-2.5', 'bg-card/85', 'backdrop-blur-md', 'shadow-md', 'shadow-black/15']);
                    } else if (headerMode === 'glass') {
                        apply(hdr, ['px-4', 'py-3', 'first:rounded-t-[inherit]', 'border-b', 'border-border/50', 'bg-background/55', 'backdrop-blur-md']);
                    } else if (headerMode === 'muted') {
                        apply(hdr, ['px-4', 'py-3', 'first:rounded-t-[inherit]', 'border-b', 'border-border/75', 'bg-muted/40']);
                    } else {
                        apply(hdr, ['px-4', 'py-3', 'first:rounded-t-[inherit]', 'border-b', 'border-border/80', 'bg-muted/25']);
                    }
                    if (footerMode === 'transparent') {
                        apply(ftr, ['relative', 'border-t-0', 'bg-transparent']);
                        apply(box, ['bg-transparent', 'border-border/70']);
                    } else if (footerMode === 'floating') {
                        apply(ftr, ['vibe-chat-footer-floating', 'absolute', 'inset-x-0', 'bottom-0', 'border-t-0', 'pt-8', 'pointer-events-none', '[&>*]:pointer-events-auto', 'bg-linear-to-t', 'from-card', 'via-card/85', 'to-transparent']);
                        apply(box, ['bg-card/65', 'backdrop-blur-md', 'border-border/70', 'shadow-sm']);
                    } else if (footerMode === 'glass') {
                        apply(ftr, ['relative', 'border-t', 'border-border/50', 'bg-background/55', 'backdrop-blur-md']);
                        apply(box, ['bg-card/65', 'backdrop-blur-md', 'border-border/70']);
                    } else if (footerMode === 'muted') {
                        apply(ftr, ['relative', 'border-t', 'border-border/75', 'bg-muted/30']);
                        apply(box, ['bg-background', 'border-input', 'shadow-2xs']);
                    } else {
                        apply(ftr, ['relative', 'border-t', 'border-border/80', 'bg-background/60']);
                        apply(box, ['bg-background', 'border-input', 'shadow-2xs']);
                    }
                "
            >
                <vibe:chat
                    id="chat-composer-styles-demo"
                    :surface="true"
                    :fullHeight="true"
                    class="h-150"
                >
                    <vibe:chat.header variant="transparent">
                        <div class="flex items-center justify-between gap-3 w-full">
                            <span class="text-xs font-semibold text-foreground truncate">Chat Shell Surface</span>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="text-[11px] text-muted-foreground">Header</span>
                                <vibe:select
                                    id="chat-header-mode-select"
                                    name="chat_header_mode"
                                    size="xs"
                                    variant="filled"
                                    wrapperClass="w-32!"
                                    value="transparent"
                                    :clearable="false"
                                    :options="$surfaceVariantOptions"
                                    aria-label="Header variant"
                                />
                            </div>
                        </div>
                    </vibe:chat.header>

                    <vibe:chat.content>
                        <vibe:chat.date label="Today" />

                        <vibe:chat.bubble position="start" variant="minimal" :avatar="['name' => 'Vibe AI', 'color' => 'primary']" name="Vibe AI" time="09:42">
                            Gunakan struktur modular <code class="font-mono text-xs px-1 py-0.5 rounded bg-muted">&lt;vibe:chat.header&gt;</code>, <code class="font-mono text-xs px-1 py-0.5 rounded bg-muted">&lt;vibe:chat.content&gt;</code>, dan <code class="font-mono text-xs px-1 py-0.5 rounded bg-muted">&lt;vibe:chat.footer&gt;</code> bersama <code class="font-mono text-xs px-1 py-0.5 rounded bg-muted">&lt;vibe:textarea.prompt variant="transparent|glass|minimal" /&gt;</code>.
                        </vibe:chat.bubble>

                        <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="09:43" status="read">
                            Sekarang layout header, content &amp; footer rapi seperti sheet dan card!
                        </vibe:chat.bubble>

                        <vibe:chat.bubble position="start" variant="secondary" :avatar="['name' => 'Vibe AI', 'color' => 'primary']" name="Vibe AI" time="09:44">
                            Saat mode <code class="font-mono text-xs px-1 py-0.5 rounded bg-muted">floating</code> aktif, header dan komposer melayang di atas area scroll dengan efek blur dan fade gradasi.
                        </vibe:chat.bubble>

                        <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="09:45" status="read">
                            Scroll utas pesan ini untuk melihat gelembung mengalir halus di balik komposer.
                        </vibe:chat.bubble>

                        <vibe:chat.bubble position="end" :grouped="true" :avatar="$youAvatar" time="09:45" status="read">
                            Mode <code class="font-mono text-xs px-1 py-0.5 rounded bg-muted">transparent</code> juga menghilangkan garis pemisah agar terasa seperti satu kanvas utuh.
                        </vibe:chat.bubble>

                        <vibe:chat.bubble position="start" variant="minimal" :avatar="['name' => 'Vibe AI', 'color' => 'primary']" name="Vibe AI" time="09:46">
                            Betul! Anda bisa mencampur varian berbeda, misalnya header <code class="font-mono text-xs px-1 py-0.5 rounded bg-muted">glass</code> dengan footer <code class="font-mono text-xs px-1 py-0.5 rounded bg-muted">floating</code> sesuai karakter aplikasi.
                        </vibe:chat.bubble>

                        <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="09:47" status="read">
                            Mantap, tinggi ruang scroll sekarang juga lebih lega untuk percakapan panjang.
                        </vibe:chat.bubble>

                        <vibe:chat.bubble position="start" variant="soft" :avatar="['name' => 'Vibe AI', 'color' => 'primary']" name="Vibe AI" time="09:48">
                            Pilih varian langsung dari Select di header atau footer untuk mencampur tampilan secara independen.
                        </vibe:chat.bubble>
                    </vibe:chat.content>

                    <vibe:chat.footer variant="transparent">
                        <vibe:textarea.prompt
                            id="chat-composer-styles-prompt"
                            name="chat_composer_styles_prompt"
                            variant="transparent"
                            :showAttachButton="true"
                            :showPasteHint="false"
                            :suggestions="['Mode Transparan', 'Mode Glass']"
                        />
                        <div class="flex items-center justify-between gap-2 text-[11px] text-muted-foreground px-0.5">
                            <span>Shift+Enter untuk baris baru</span>
                            <div class="flex items-center gap-2 shrink-0">
                                <span>Footer</span>
                                <vibe:select
                                    id="chat-footer-mode-select"
                                    name="chat_footer_mode"
                                    size="xs"
                                    variant="filled"
                                    placement="top"
                                    wrapperClass="w-32!"
                                    value="transparent"
                                    :clearable="false"
                                    :options="$surfaceVariantOptions"
                                    aria-label="Footer variant"
                                />
                            </div>
                        </div>
                    </vibe:chat.footer>
                </vibe:chat>
        </div>
    </vibe:preview>
</x-docs.ui.section>

    {{-- Human-in-the-Loop / AI Confirmation (<vibe:chat.confirm>) --}}
    <x-docs.ui.section
        id="confirm"
        :title="__('docs/chat.confirm.title')"
        :description="__('docs/chat.confirm.desc')"
        divider
    >
        @php
            $confirmDocsSnippet = <<<'BLADE'
<vibe:chat :surface="true" :autoScroll="true" :fullHeight="true" class="h-160" @vibe:chat-confirm="$wire.decide($event.detail)">
    <vibe:chat.content>
        {{-- 1. MCP Tool Approval (with Edit Parameters + Session Remember + Blocking Composer) --}}
        <vibe:chat.confirm
            id="confirm-discount"
            type="action"
            risk="warning"
            tool="mcp.pos.apply_discount"
            title="Terapkan diskon 25% ke Order #INV-2041"
            description="Mengubah total tagihan dan mencatat log audit."
            :params="['invoice_id' => 'INV-2041', 'discount_percent' => 25, 'reason' => 'Member loyalty']"
            :editableParams="true"
            :allowSessionRemember="true"
            :blocking="true"
            :autoResolve="true"
        />

        {{-- 2. Code / Diff Confirmation (powered by <vibe:highlight>) --}}
        <vibe:chat.confirm
            id="confirm-diff"
            type="code"
            risk="destructive"
            title="Terapkan perubahan batas rate limiter API"
            filename="config/vibe.php"
            language="diff"
            :lineNumbers="true"
            :code="$diffPatch"
            :autoResolve="true"
        />

        {{-- 3a. Interactive Clarification Card (Radio Single-Select + Other + Skip) --}}
        <vibe:chat.confirm
            id="confirm-milk"
            type="question"
            title="Pilih jenis susu untuk Matcha Latte"
            optionsLayout="list"
            :allowOther="true"
            :allowSkip="true"
            :options="[
                ['value' => 'oat', 'label' => 'Oat Milk', 'description' => 'Lembut dan creamy, cocok untuk matcha', 'badge' => '+Rp 6.000'],
                ['value' => 'almond', 'label' => 'Almond Milk', 'description' => 'Lebih ringan dengan aroma kacang', 'badge' => '+Rp 8.000'],
                ['value' => 'fresh', 'label' => 'Fresh Milk', 'description' => 'Susu segar standar'],
            ]"
            :autoResolve="true"
        />

        {{-- 3b. Interactive Clarification Card (Checkbox Multi-Select) --}}
        <vibe:chat.confirm
            id="confirm-toppings"
            type="question"
            title="Pilih topping & penyesuaian tambahan"
            :multiple="true"
            optionsLayout="list"
            :allowOther="true"
            :options="[
                ['value' => 'espresso', 'label' => 'Extra Espresso Shot', 'description' => 'Tambah 1 shot arabika', 'badge' => '+Rp 8.000'],
                ['value' => 'cheese_foam', 'label' => 'Cheese Foam', 'description' => 'Lapisan krim keju gurih di atas', 'badge' => '+Rp 7.000'],
                ['value' => 'less_sugar', 'label' => 'Less Sugar & Less Ice', 'description' => 'Kurangi gula 50% dan es batu'],
            ]"
            :autoResolve="true"
        />

        {{-- 4. Order / Mutation Summary Confirmation --}}
        <vibe:chat.confirm
            id="confirm-order"
            type="summary"
            risk="warning"
            title="Konfirmasi pesanan meja #12"
            :summary="[
                ['label' => 'Uji Matcha Latte (Oat Milk)', 'value' => 'Rp 36.000', 'meta' => '2x · Less Ice'],
                ['label' => 'Butter Croissant', 'value' => 'Rp 32.000', 'meta' => '1x · Warmed'],
            ]"
            :total="['label' => 'Total Pembayaran', 'value' => 'Rp 104.000']"
            :autoResolve="true"
        />
    </vibe:chat.content>

    <vibe:chat.footer>
        <vibe:textarea.prompt name="confirm_prompt" />
    </vibe:chat.footer>
</vibe:chat>
BLADE;
            $confirmDiffPatch = "--- a/config/vibe.php\n+++ b/config/vibe.php\n-    'rate_limit' => 60,\n+    'rate_limit' => 120,";
        @endphp

        <vibe:preview :title="__('docs/chat.confirm.preview_title')" :code="$confirmDocsSnippet">
            <div
                class="w-full max-w-2xl"
                x-data="{
                    lastEvent: null,
                    demoKey: 1,
                    resetConfirmDemo() {
                        this.lastEvent = null;
                        this.demoKey += 1;
                    }
                }"
                @vibe:chat-confirm="lastEvent = $event.detail"
            >
                <vibe:chat
                    id="chat-confirm-docs-demo"
                    :surface="true"
                    :fullHeight="true"
                    :autoScroll="true"
                    class="h-170"
                >
                    <vibe:chat.header>
                        <div class="flex items-center justify-between gap-2 w-full">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="text-sm font-semibold text-foreground truncate">AI Agent Approval Flow</span>
                                <vibe:badge variant="secondary" size="xs">Human-in-the-Loop</vibe:badge>
                            </div>
                            <span x-show="lastEvent" x-cloak class="text-[11px] font-mono text-muted-foreground truncate" x-text="lastEvent ? (lastEvent.id + ': ' + lastEvent.decision) : ''"></span>
                        </div>
                    </vibe:chat.header>

                    <vibe:chat.content>
                        <vibe:chat.bubble position="end" :avatar="$youAvatar" name="You" time="10:30" status="read">
                            Berikan diskon 25% ke #INV-2041, siapkan patch rate limiter, tanyakan pilihan susu, dan buat ringkasan order meja #12.
                        </vibe:chat.bubble>

                        {{-- 1. Action / MCP Tool Approval (blocking until resolved!) --}}
                        <vibe:chat.confirm
                            id="docs-confirm-action"
                            locale="id"
                            type="action"
                            risk="warning"
                            tool="mcp.pos.apply_discount"
                            title="Terapkan diskon 25% ke Order #INV-2041"
                            description="AI akan mengubah total tagihan pelanggan. Setujui atau tolak kartu ini untuk membuka komposer di bawah."
                            :params="['invoice_id' => 'INV-2041', 'discount_percent' => 25, 'reason' => 'Member loyalty']"
                            :editableParams="true"
                            :allowSessionRemember="true"
                            :blocking="true"
                            :autoResolve="true"
                        />

                        {{-- 2. Code / Diff Confirmation --}}
                        <vibe:chat.confirm
                            id="docs-confirm-code"
                            locale="id"
                            type="code"
                            risk="destructive"
                            title="Perbarui batas rate limiter API"
                            description="Pratinjau diff terintegrasi langsung dengan komponen vibe:highlight."
                            filename="config/vibe.php"
                            language="diff"
                            :lineNumbers="true"
                            :code="$confirmDiffPatch"
                            :autoResolve="true"
                        />

                        {{-- 3a. Interactive Question Card (Radio Single-Select) --}}
                        <vibe:chat.confirm
                            id="docs-confirm-question"
                            locale="id"
                            type="question"
                            title="Pilih jenis susu untuk Matcha Latte"
                            description="Pilih satu opsi radio atau ketik jawaban khusus di Lainnya."
                            optionsLayout="list"
                            :allowOther="true"
                            :allowSkip="true"
                            :options="[
                                ['value' => 'oat', 'label' => 'Oat Milk', 'description' => 'Lembut dan creamy, cocok untuk matcha', 'badge' => '+Rp 6.000'],
                                ['value' => 'almond', 'label' => 'Almond Milk', 'description' => 'Lebih ringan dengan aroma kacang', 'badge' => '+Rp 8.000'],
                                ['value' => 'fresh', 'label' => 'Fresh Milk', 'description' => 'Susu segar standar'],
                            ]"
                            :autoResolve="true"
                        />

                        {{-- 3b. Interactive Question Card (Checkbox Multi-Select) --}}
                        <vibe:chat.confirm
                            id="docs-confirm-question-multi"
                            locale="id"
                            type="question"
                            title="Pilih topping & penyesuaian tambahan"
                            description="Pilih satu atau lebih opsi checkbox sebelum mengirim jawaban."
                            :multiple="true"
                            optionsLayout="list"
                            :allowOther="true"
                            :options="[
                                ['value' => 'espresso', 'label' => 'Extra Espresso Shot', 'description' => 'Tambah 1 shot arabika', 'badge' => '+Rp 8.000'],
                                ['value' => 'cheese_foam', 'label' => 'Cheese Foam', 'description' => 'Lapisan krim keju gurih di atas', 'badge' => '+Rp 7.000'],
                                ['value' => 'less_sugar', 'label' => 'Less Sugar & Less Ice', 'description' => 'Kurangi gula 50% dan es batu'],
                            ]"
                            :autoResolve="true"
                        />

                        {{-- 4. Order / Mutation Summary Confirmation --}}
                        <vibe:chat.confirm
                            id="docs-confirm-summary"
                            locale="id"
                            type="summary"
                            risk="warning"
                            title="Konfirmasi pesanan meja #12"
                            :summary="[
                                ['label' => 'Uji Matcha Latte (Oat Milk)', 'value' => 'Rp 36.000', 'meta' => '2x · Less Ice'],
                                ['label' => 'Butter Croissant', 'value' => 'Rp 32.000', 'meta' => '1x · Warmed'],
                                ['label' => 'Pajak & Layanan (10%)', 'value' => 'Rp 10.400'],
                            ]"
                            :total="['label' => 'Total Pembayaran', 'value' => 'Rp 114.400']"
                            note="Pesanan tidak dapat dibatalkan setelah diproses dapur."
                            :autoResolve="true"
                        />

                        {{-- Compact Locked Example --}}
                        <vibe:chat.confirm
                            id="docs-confirm-locked"
                            locale="id"
                            type="action"
                            status="approved"
                            tool="mcp.pos.sync_menu"
                            title="Sinkronisasi katalog menu"
                            :params="['outlet' => 'Flagship Jakarta', 'force' => false]"
                            resolvedBy="Fahril"
                            resolvedAt="10:28"
                            resolvedSummary="Diizinkan untuk sesi ini"
                        />
                    </vibe:chat.content>

                    <vibe:chat.footer>
                        <vibe:textarea.prompt
                            id="docs-confirm-prompt"
                            name="docs_confirm_prompt"
                            locale="id"
                            placeholder="Komposer otomatis terbuka setelah konfirmasi blocking disetujui/ditolak..."
                        />
                    </vibe:chat.footer>
                </vibe:chat>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    @include('docs.chat.partials.api-reference')
</x-docs.ui.page>

@pushOnce('body', 'vibe-chat-docs-demos-script')
    <script>
        (function () {
            function formatTime() {
                var d = new Date();
                return String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
            }

            function formatBytes(bytes) {
                if (!bytes || bytes <= 0) return '0 B';
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
            }

            window.vibeDocsChatTextareaDemo = function () {
                return {
                    align: 'split',
                    messages: [],
                    isTyping: false,
                    setAlign(mode) {
                        this.align = mode;
                        var log = this.$el.querySelector('.vibe-chat-log');
                        if (!log) return;
                        log.classList.remove('vibe-chat-split', 'vibe-chat-left', 'vibe-chat-right');
                        log.classList.add('vibe-chat-' + mode);
                    },
                    send() {
                        var el = document.getElementById('chat-standard-textarea-input');
                        if (!el) return;
                        var val = String(el.value || '').trim();
                        if (!val) return;

                        var msgId = 'blade-tx-' + Date.now();
                        var prev = this.messages[this.messages.length - 1];
                        this.messages.push({
                            id: msgId,
                            position: 'end',
                            name: 'You',
                            initials: 'YO',
                            time: formatTime(),
                            status: 'Sending...',
                            grouped: prev ? prev.position === 'end' : true,
                            text: val,
                        });
                        el.value = '';
                        el.dispatchEvent(new Event('input', { bubbles: true }));
                        this.isTyping = true;

                        var self = this;
                        setTimeout(function () {
                            self.isTyping = false;
                            for (var i = 0; i < self.messages.length; i++) {
                                if (self.messages[i].id === msgId) self.messages[i].status = 'Read';
                            }
                            self.messages.push({
                                id: 'blade-tx-reply-' + Date.now(),
                                position: 'start',
                                name: 'Nina',
                                initials: 'NI',
                                time: formatTime(),
                                grouped: false,
                                text: 'Received "' + val.slice(0, 72) + (val.length > 72 ? '...' : '') + '". Rendered live with align="' + self.align + '".',
                            });
                        }, 850);
                    },
                    reset() {
                        this.isTyping = false;
                        this.messages = [];
                    },
                };
            };

            window.vibeDocsChatPromptDemo = function () {
                return {
                    align: 'split',
                    messages: [],
                    streaming: false,
                    streamTimer: null,
                    createdUrls: [],
                    setAlign(mode) {
                        this.align = mode;
                        var log = this.$el.querySelector('.vibe-chat-log');
                        if (!log) return;
                        log.classList.remove('vibe-chat-split', 'vibe-chat-left', 'vibe-chat-right');
                        log.classList.add('vibe-chat-' + mode);
                    },
                    openLightbox(att) {
                        var store = window.Alpine && window.Alpine.store ? window.Alpine.store('vibeImageLightbox') : window.VibeImageLightbox;
                        if (!store) return;
                        var item = { src: att.src, alt: att.name, caption: att.size ? att.name + ' (' + att.size + ')' : att.name };
                        if (typeof store.openStandalone === 'function') store.openStandalone(item);
                        else if (typeof store.openWithItems === 'function') store.openWithItems([item], 0);
                    },
                    setPromptLoading(state) {
                        var promptRoot = this.$el.querySelector('.vibe-textarea-prompt');
                        if (promptRoot && window.Alpine && typeof window.Alpine.$data === 'function') {
                            try {
                                window.Alpine.$data(promptRoot).isLoading = Boolean(state);
                            } catch (e) {}
                        }
                    },
                    handlePrompt(detail) {
                        var text = String((detail && detail.value) || '').trim();
                        var rawFiles = Array.isArray(detail && detail.files) ? detail.files : [];
                        if (!text && rawFiles.length === 0) return;

                        var self = this;
                        var mapped = rawFiles.map(function (file) {
                            var isImg = file && file.type && file.type.indexOf('image/') === 0;
                            var src = isImg ? URL.createObjectURL(file) : '';
                            if (src) self.createdUrls.push(src);
                            var name = (file && file.name) || 'attachment';
                            var ext = name.indexOf('.') !== -1 ? name.split('.').pop().slice(0, 4).toUpperCase() : 'FILE';
                            return {
                                name: name,
                                size: formatBytes(file ? file.size : 0),
                                isImage: isImg,
                                src: src,
                                ext: ext,
                            };
                        });

                        this.messages.push({
                            id: 'blade-ai-u-' + Date.now(),
                            position: 'end',
                            name: 'You',
                            initials: 'YO',
                            time: formatTime(),
                            text: text || ('Sent ' + mapped.length + ' attachment(s).'),
                            attachments: mapped,
                        });

                        this.streaming = true;
                        this.setPromptLoading(true);
                        this.streamTimer = setTimeout(function () {
                            self.streaming = false;
                            self.setPromptLoading(false);
                            self.streamTimer = null;
                            var attNote = mapped.length > 0 ? ' Reviewed ' + mapped.length + ' attachment(s) as size-16 tiles.' : '';
                            self.messages.push({
                                id: 'blade-ai-b-' + Date.now(),
                                position: 'start',
                                name: 'Vibe AI',
                                initials: 'AI',
                                time: formatTime(),
                                text: 'Analyzed "' + (text || 'attached assets').slice(0, 64) + '".' + attNote,
                            });
                        }, 900);
                    },
                    stopStream() {
                        if (this.streamTimer) {
                            clearTimeout(this.streamTimer);
                            this.streamTimer = null;
                        }
                        if (this.streaming) {
                            this.streaming = false;
                            this.setPromptLoading(false);
                            this.messages.push({
                                id: 'blade-ai-stop-' + Date.now(),
                                position: 'start',
                                name: 'Vibe AI',
                                initials: 'AI',
                                time: formatTime(),
                                text: 'Generation stopped before completion.',
                            });
                        }
                    },
                    reset() {
                        if (this.streamTimer) {
                            clearTimeout(this.streamTimer);
                            this.streamTimer = null;
                        }
                        this.streaming = false;
                        this.setPromptLoading(false);
                        this.messages = [];
                        this.createdUrls.forEach(function (u) {
                            try { URL.revokeObjectURL(u); } catch (e) {}
                        });
                        this.createdUrls = [];
                    },
                };
            };
        })();
    </script>
@endPushOnce
