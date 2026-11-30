<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Mcp\Handlers;

use InvalidArgumentException;
use Teknovate\VibeUi\Mcp\Registry\VibeMetadataRegistry;

class ToolHandler
{
    public function __construct(
        protected VibeMetadataRegistry $registry,
    ) {}

    /**
     * Return all MCP tool definitions with strict JSON Schemas.
     *
     * @return array<int, array<string, mixed>>
     */
    public function definitions(): array
    {
        return [
            [
                'name' => 'list_components',
                'description' => 'List all Vibe UI <vibe:*> components grouped with category, descriptions, prop counts, subcomponents, and local published override status.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'category' => ['type' => 'string', 'description' => 'Optional category filter (e.g. Forms & Inputs, UI Primitives).'],
                        'search' => ['type' => 'string', 'description' => 'Optional keyword filter matching component name, prop, or description.'],
                        'published_only' => ['type' => 'boolean', 'description' => 'Only return components locally published under resources/views/vibe/.'],
                    ],
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
            [
                'name' => 'get_component',
                'description' => 'Get full schema for a specific Vibe UI component (e.g. "button", "select.remote", "modal"): @props with defaults/options, slots, subcomponents, JS/CSS assets, rules, snippet, and Blade source.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'name' => ['type' => 'string', 'description' => 'Component tag name with or without `vibe:` prefix (e.g. "button", "vibe:input.currency", "select.remote").'],
                        'include_source' => ['type' => 'boolean', 'description' => 'Whether to include raw Blade template source (default: true).'],
                    ],
                    'required' => ['name'],
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
            [
                'name' => 'search_vibe',
                'description' => 'Search across Vibe UI components, props, panel/auth layouts, CSS theme tokens, CLI commands, and JS helpers.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'query' => ['type' => 'string', 'description' => 'Search term (e.g. "remote", "sidebar", "--primary", "toast").'],
                        'scope' => ['type' => 'string', 'enum' => ['all', 'components', 'layouts', 'tokens', 'commands', 'guides'], 'description' => 'Optional search scope (default: all).'],
                    ],
                    'required' => ['query'],
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
            [
                'name' => 'get_layouts',
                'description' => 'List built-in panel/auth layouts and active custom project layouts under resources/views/components/**/layouts/, including props, named slots, and per-layout CSS/JS overrides.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'include_source' => ['type' => 'boolean', 'description' => 'Include raw Blade template source of layout files (default: false).'],
                    ],
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
            [
                'name' => 'get_theme_tokens',
                'description' => 'Get Vibe UI CSS variables (--background, --primary, --sidebar, etc.) for light/dark modes, @theme inline Tailwind bindings, and ThemeService storage mode.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'mode' => ['type' => 'string', 'enum' => ['both', 'light', 'dark'], 'description' => 'Which color scheme tokens to include (default: both).'],
                    ],
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
            [
                'name' => 'get_cli_and_rules',
                'description' => 'Get critical Vibe UI coding rules (<vibe:*> tag syntax, no pill prop, class-only styling, vibe:* hooks), Artisan generators (vibe:layout, vibe:crud, etc.), $vibe JS APIs, and Blade directives.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'topic' => ['type' => 'string', 'enum' => ['all', 'rules', 'cli', 'js-api', 'overlays', 'forms', 'auth', 'shortcuts'], 'description' => 'Topic filter (default: all).'],
                    ],
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
            [
                'name' => 'inspect_project',
                'description' => 'Inspect the current Laravel application Vibe UI installation: version, Laravel/PHP versions, published assets/views/config/skills, custom layouts, and non-sensitive config flags.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object) [],
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
            [
                'name' => 'validate_blade_snippet',
                'description' => 'Statically validate a Blade snippet against Vibe UI conventions: rejects <x-vibe::*>, forbidden `pill` prop, unknown <vibe:*> tags, and flags data-* styling selectors or undeclared props.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'blade' => ['type' => 'string', 'description' => 'Blade template snippet to validate.'],
                    ],
                    'required' => ['blade'],
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
        ];
    }

    /**
     * Execute an MCP tool call and return an MCP `tools/call` result envelope.
     *
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    public function call(string $name, array $arguments): array
    {
        $payload = match ($name) {
            'list_components' => [
                'count' => count($items = $this->registry->components->list(
                    isset($arguments['category']) ? (string) $arguments['category'] : null,
                    isset($arguments['search']) ? (string) $arguments['search'] : null,
                    (bool) ($arguments['published_only'] ?? false),
                )),
                'components' => $items,
            ],
            'get_component' => $this->resolveComponent($arguments),
            'search_vibe' => $this->resolveSearch($arguments),
            'get_layouts' => $this->registry->layouts->list((bool) ($arguments['include_source'] ?? false)),
            'get_theme_tokens' => $this->registry->guides->themeTokens((string) ($arguments['mode'] ?? 'both')),
            'get_cli_and_rules' => $this->registry->guides->rulesAndGuides((string) ($arguments['topic'] ?? 'all')),
            'inspect_project' => $this->registry->guides->projectSnapshot(
                $this->registry->components->list(),
                $this->registry->layouts->list(false),
            ),
            'validate_blade_snippet' => $this->resolveValidate($arguments),
            default => throw new InvalidArgumentException("Unknown MCP tool: {$name}"),
        };

        $encoded = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        return [
            'content' => [
                ['type' => 'text', 'text' => $encoded],
            ],
            'isError' => isset($payload['error']) || (isset($payload['valid']) && $payload['valid'] === false),
        ];
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    protected function resolveComponent(array $arguments): array
    {
        $componentName = trim((string) ($arguments['name'] ?? ''));
        if ($componentName === '') {
            throw new InvalidArgumentException('Missing required argument: name');
        }

        $includeSource = array_key_exists('include_source', $arguments)
            ? (bool) $arguments['include_source']
            : true;

        $component = $this->registry->components->get($componentName, $includeSource);
        if ($component === null) {
            return [
                'error' => "Vibe UI component '{$componentName}' not found. Call `list_components` or `search_vibe` to inspect available component names.",
            ];
        }

        return $component;
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    protected function resolveSearch(array $arguments): array
    {
        $query = trim((string) ($arguments['query'] ?? ''));
        if ($query === '') {
            throw new InvalidArgumentException('Missing required argument: query');
        }

        return $this->registry->search($query, (string) ($arguments['scope'] ?? 'all'));
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    protected function resolveValidate(array $arguments): array
    {
        if (! array_key_exists('blade', $arguments) || ! is_string($arguments['blade'])) {
            throw new InvalidArgumentException('Missing required string argument: blade');
        }

        return $this->registry->validator->validate($arguments['blade']);
    }
}
