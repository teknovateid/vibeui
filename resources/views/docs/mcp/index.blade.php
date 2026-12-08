@php
    $workspaceJsonSnippet = <<<'JSON'
{
    "mcpServers": {
        "vibe-ui": {
            "command": "php",
            "args": ["artisan", "vibe:mcp"]
        }
    }
}
JSON;

    $absoluteJsonSnippet = <<<'JSON'
{
    "mcpServers": {
        "vibe-ui": {
            "command": "/usr/bin/php8.4",
            "args": [
                "/abs/path/to/your-laravel-app/artisan",
                "vibe:mcp"
            ]
        }
    }
}
JSON;

    $sailJsonSnippet = <<<'JSON'
{
    "mcpServers": {
        "vibe-ui": {
            "command": "./vendor/bin/sail",
            "args": ["artisan", "vibe:mcp"]
        }
    }
}
JSON;

    $configSnippet = <<<'PHP'
'mcp' => [
    'enabled' => env('VIBE_MCP_ENABLED', true),
    'include_component_source' => env('VIBE_MCP_INCLUDE_SOURCE', true),
],
PHP;

    $smokeTestSnippet = <<<'BASH'
printf '%s\n%s\n%s\n' \
  '{"jsonrpc":"2.0","id":1,"method":"initialize","params":{"protocolVersion":"2025-03-26"}}' \
  '{"jsonrpc":"2.0","method":"notifications/initialized"}' \
  '{"jsonrpc":"2.0","id":2,"method":"tools/list"}' \
  | php artisan vibe:mcp
BASH;

    $cliSnippets = [
        'antigravity' => [
            'cmd' => 'php artisan vibe:mcp:install --client=antigravity --print',
            'json' => $absoluteJsonSnippet,
            'file' => 'mcp_config.json',
        ],
        'cursor' => [
            'cmd' => 'php artisan vibe:mcp:install --client=cursor',
            'json' => $workspaceJsonSnippet,
            'file' => '.cursor/mcp.json',
        ],
        'claude_code' => [
            'cmd' => 'php artisan vibe:mcp:install --client=claude-code',
            'json' => $workspaceJsonSnippet,
            'file' => '.mcp.json',
        ],
        'claude_desktop' => [
            'cmd' => 'php artisan vibe:mcp:install --client=claude-desktop --print',
            'json' => $absoluteJsonSnippet,
            'file' => 'claude_desktop_config.json',
        ],
        'windsurf' => [
            'cmd' => 'php artisan vibe:mcp:install --client=windsurf --print',
            'json' => $absoluteJsonSnippet,
            'file' => 'mcp_config.json',
        ],
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/mcp.title')"
    :description="__('docs/mcp.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.home'), 'url' => '/'],
        ['name' => __('docs/common.docs'), 'url' => '/docs'],
        ['name' => __('docs/mcp.title'), 'url' => route('docs.mcp.index')],
    ]"
    currentRoute="docs.mcp.index"
>
    <x-docs.ui.hero
        :badge="__('docs/mcp.badge')"
        :group="__('docs/mcp.subtitle')"
        :title="__('docs/mcp.title')"
        :description="__('docs/mcp.description')"
    >
        <div class="flex flex-wrap items-center gap-1.5 pb-2">
            @foreach (['vibe:mcp', 'vibe:mcp:install', 'stdio JSON-RPC 2.0', '8 Tools', '5 Resources', '2 Prompts', 'validate_blade_snippet'] as $chip)
                <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $chip }}</vibe:badge>
            @endforeach
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button href="#hubungkan-client-ai" variant="primary" size="sm">
                {{ __('docs/mcp.hero_actions.quick_setup') }}
            </vibe:button>
            <vibe:button href="#kapabilitas-mcp" variant="secondary" size="sm">
                {{ __('docs/mcp.hero_actions.tools') }}
            </vibe:button>
            <vibe:button href="#contoh-prompt" variant="ghost" size="sm">
                {{ __('docs/mcp.hero_actions.prompts') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    {{-- Section 1: Connect an AI Client --}}
    <x-docs.ui.section
        id="hubungkan-client-ai"
        :title="__('docs/mcp.sections.setup.title')"
        :description="__('docs/mcp.sections.setup.desc')"
    >
        <x-docs.ui.callout
            variant="info"
            :title="__('docs/mcp.sections.setup.cli_callout_title')"
        >
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! __('docs/mcp.sections.setup.cli_callout_desc') !!}
            </p>
        </x-docs.ui.callout>

        <vibe:tabs default="antigravity" layout="rows" variant="pill">
            <vibe:tabs.list>
                @foreach (array_keys($cliSnippets) as $clientKey)
                    <vibe:tabs.tab :name="$clientKey">
                        {{ __("docs/mcp.sections.setup.tabs.{$clientKey}") }}
                    </vibe:tabs.tab>
                @endforeach
            </vibe:tabs.list>

            @foreach ($cliSnippets as $clientKey => $clientMeta)
                <vibe:tabs.panel :name="$clientKey" class="space-y-4 pt-2">
                    <vibe:card class="p-4 space-y-2">
                        <div class="text-xs font-mono text-foreground font-semibold">
                            {{ __("docs/mcp.sections.setup.clients.{$clientKey}.path") }}
                        </div>
                        <p class="text-xs text-muted-foreground leading-relaxed">
                            {!! __("docs/mcp.sections.setup.clients.{$clientKey}.note") !!}
                        </p>
                    </vibe:card>

                    <vibe:highlight language="bash" title="Terminal" :code="$clientMeta['cmd']" />
                    <vibe:highlight language="json" :title="$clientMeta['file']" :code="$clientMeta['json']" :lineNumbers="true" />
                </vibe:tabs.panel>
            @endforeach
        </vibe:tabs>
    </x-docs.ui.section>

    {{-- Section 2: Capabilities --}}
    <x-docs.ui.section
        id="kapabilitas-mcp"
        divider
        :title="__('docs/mcp.sections.capabilities.title')"
        :description="__('docs/mcp.sections.capabilities.desc')"
    >
        <div class="space-y-6">
            <div class="space-y-3">
                <h3 class="text-base font-semibold text-foreground">
                    {{ __('docs/mcp.sections.capabilities.tools_title') }}
                </h3>
                <x-docs.ui.props-table
                    mode="props"
                    :headers="__('docs/mcp.sections.capabilities.tools_headers')"
                    :items="__('docs/mcp.sections.capabilities.tools')"
                />
            </div>

            <div class="space-y-3">
                <h3 class="text-base font-semibold text-foreground">
                    {{ __('docs/mcp.sections.capabilities.resources_title') }}
                </h3>
                <x-docs.ui.props-table
                    mode="events"
                    :headers="__('docs/mcp.sections.capabilities.resources_headers')"
                    :items="__('docs/mcp.sections.capabilities.resources')"
                />
            </div>
        </div>
    </x-docs.ui.section>

    {{-- Section 3: Configuration, Security & Verification --}}
    <x-docs.ui.section
        id="konfigurasi-keamanan"
        divider
        :title="__('docs/mcp.sections.config_security.title')"
        :description="__('docs/mcp.sections.config_security.desc')"
    >
        <x-docs.ui.callout
            variant="success"
            :title="__('docs/mcp.sections.config_security.safety_callout_title')"
        >
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! __('docs/mcp.sections.config_security.safety_callout_desc') !!}
            </p>
        </x-docs.ui.callout>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="space-y-2">
                <h3 class="text-sm font-semibold text-foreground">
                    {{ __('docs/mcp.sections.config_security.config_title') }}
                </h3>
                <vibe:highlight language="php" title="config/vibe.php" :code="$configSnippet" />
            </div>

            <div class="space-y-2">
                <h3 class="text-sm font-semibold text-foreground">
                    {{ __('docs/mcp.sections.config_security.verify_title') }}
                </h3>
                <vibe:highlight language="bash" title="Stdio Smoke Test" :code="$smokeTestSnippet" />
            </div>
        </div>
    </x-docs.ui.section>

    {{-- Section 4: Prompts & Troubleshooting --}}
    <x-docs.ui.section
        id="contoh-prompt"
        divider
        :title="__('docs/mcp.sections.prompts_troubleshooting.title')"
        :description="__('docs/mcp.sections.prompts_troubleshooting.desc')"
    >
        <vibe:card class="p-5 space-y-3">
            <h3 class="text-sm font-semibold text-foreground">
                {{ __('docs/mcp.sections.prompts_troubleshooting.prompt_examples_title') }}
            </h3>
            <ul class="space-y-2 text-xs text-muted-foreground list-disc pl-5 leading-relaxed">
                @foreach (__('docs/mcp.sections.prompts_troubleshooting.prompt_examples') as $promptExample)
                    <li class="text-foreground/90">{{ $promptExample }}</li>
                @endforeach
            </ul>
        </vibe:card>

        <div class="space-y-3">
            <h3 class="text-base font-semibold text-foreground">
                {{ __('docs/mcp.sections.prompts_troubleshooting.troubleshooting_title') }}
            </h3>
            <x-docs.ui.props-table
                mode="events"
                :headers="__('docs/mcp.sections.prompts_troubleshooting.troubleshooting_headers')"
                :items="__('docs/mcp.sections.prompts_troubleshooting.troubleshooting')"
            />
        </div>

        <vibe:highlight language="json" title="Docker / Laravel Sail (.mcp.json)" :code="$sailJsonSnippet" />
    </x-docs.ui.section>
</x-docs.ui.page>
