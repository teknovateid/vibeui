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
        <vibe:button size="xs" ::variant="align === 'split' ? 'primary' : 'secondary'" @click="align = 'split'">Split</vibe:button>
        <vibe:button size="xs" ::variant="align === 'left' ? 'primary' : 'secondary'" @click="align = 'left'">All Left</vibe:button>
        <vibe:button size="xs" ::variant="align === 'right' ? 'primary' : 'secondary'" @click="align = 'right'">All Right</vibe:button>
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
    <vibe:chat.bubble position="start" variant="default" name="Default">Card surface</vibe:chat.bubble>
    <vibe:chat.bubble position="end" variant="primary" name="Primary">Primary surface</vibe:chat.bubble>
    <vibe:chat.bubble position="end" variant="soft" name="Soft AI">Tinted accent</vibe:chat.bubble>
    <vibe:chat.bubble position="start" variant="minimal" name="Minimal">Minimal prose bubble</vibe:chat.bubble>
    <vibe:chat.bubble position="start" variant="success" :showAvatar="false">Deployment passed</vibe:chat.bubble>
    <vibe:chat.bubble position="start" variant="destructive" :tail="false" :showAvatar="false">Webhook failed</vibe:chat.bubble>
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

    {{-- 3. Rich Features --}}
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
                    <vibe:chat.bubble position="start" :avatar="$ninaAvatar" name="Nina" role="PM" time="17:45">
                        Can you share the latest dashboard screenshot plus the audit PDF?
                        <x-slot:actions>
                            <vibe:button
                                size="xs"
                                variant="secondary"
                                x-data="{}"
                                @click="window.navigator?.clipboard?.writeText?.('Can you share the latest dashboard screenshot plus the audit PDF?'); window.$vibe?.toast?.success?.('Copied message to clipboard');"
                            >
                                Copy
                            </vibe:button>
                        </x-slot:actions>
                    </vibe:chat.bubble>

                    <vibe:chat.date label="Today" />
                    <vibe:chat.bubble
                        position="end"
                        :avatar="$youAvatar"
                        name="You"
                        time="09:10"
                        status="read"
                        :reply="['author' => 'Nina', 'text' => 'Can you share the latest dashboard screenshot plus the audit PDF?']"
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
                <vibe:chat id="chat-composer-textarea-demo" :surface="true" :autoScroll="true" log-class="h-72">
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
                <vibe:chat id="chat-composer-prompt-demo" :surface="true" :autoScroll="true" log-class="h-72">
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
