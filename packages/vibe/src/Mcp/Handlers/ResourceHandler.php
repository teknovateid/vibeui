<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Mcp\Handlers;

use InvalidArgumentException;
use Teknovate\VibeUi\Mcp\Registry\VibeMetadataRegistry;

class ResourceHandler
{
    public function __construct(
        protected VibeMetadataRegistry $registry,
    ) {}

    /**
     * List static `vibe://` MCP resources.
     *
     * @return array<int, array<string, string>>
     */
    public function listResources(): array
    {
        return [
            [
                'uri' => 'vibe://rules',
                'name' => 'Vibe UI Coding Rules (SKILL.md)',
                'description' => 'Core rules for <vibe:*> tag syntax, no pill prop, class-only styling, vibe:* hooks, and workflow.',
                'mimeType' => 'text/markdown',
            ],
            [
                'uri' => 'vibe://components',
                'name' => 'Vibe UI Component Reference',
                'description' => 'Compact markdown index of Vibe UI components, subcomponents, and key props.',
                'mimeType' => 'text/markdown',
            ],
            [
                'uri' => 'vibe://theming',
                'name' => 'Vibe UI CLI, Layouts & Theming Guide',
                'description' => 'Artisan generators, Base HTML Layout Contract, middleware, CSS tokens, and custom variants.',
                'mimeType' => 'text/markdown',
            ],
            [
                'uri' => 'vibe://tokens.json',
                'name' => 'Vibe UI Theme Tokens JSON',
                'description' => 'Live extracted light & dark CSS variables and Tailwind @theme inline bindings.',
                'mimeType' => 'application/json',
            ],
            [
                'uri' => 'vibe://project',
                'name' => 'Host Project Vibe Setup Snapshot',
                'description' => 'Current application Vibe UI version, published assets, active panel layouts, and safe config flags.',
                'mimeType' => 'application/json',
            ],
        ];
    }

    /**
     * List parameterized MCP resource templates.
     *
     * @return array<int, array<string, string>>
     */
    public function listTemplates(): array
    {
        return [
            [
                'uriTemplate' => 'vibe://component/{name}',
                'name' => 'Vibe UI Component Specification',
                'description' => 'JSON schema (@props, slots, subcomponents, assets, Blade source) for a specific Vibe UI component.',
                'mimeType' => 'application/json',
            ],
        ];
    }

    /**
     * Resolve and read a `vibe://` resource URI.
     *
     * @return array<int, array{uri: string, mimeType: string, text: string}>
     */
    public function read(string $uri): array
    {
        return match (true) {
            $uri === 'vibe://rules' => [[
                'uri' => $uri,
                'mimeType' => 'text/markdown',
                'text' => $this->registry->guides->readSkillFile('SKILL.md'),
            ]],
            $uri === 'vibe://components' => [[
                'uri' => $uri,
                'mimeType' => 'text/markdown',
                'text' => $this->registry->guides->readSkillFile('references/components.md'),
            ]],
            $uri === 'vibe://theming' => [[
                'uri' => $uri,
                'mimeType' => 'text/markdown',
                'text' => $this->registry->guides->readSkillFile('references/cli-and-theming.md'),
            ]],
            $uri === 'vibe://tokens.json' => [[
                'uri' => $uri,
                'mimeType' => 'application/json',
                'text' => json_encode(
                    $this->registry->guides->themeTokens('both'),
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
                ),
            ]],
            $uri === 'vibe://project' => [[
                'uri' => $uri,
                'mimeType' => 'application/json',
                'text' => json_encode(
                    $this->registry->guides->projectSnapshot(
                        $this->registry->components->list(),
                        $this->registry->layouts->list(false),
                    ),
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
                ),
            ]],
            str_starts_with($uri, 'vibe://component/') => $this->readComponentResource($uri),
            default => throw new InvalidArgumentException("Unknown Vibe UI MCP resource URI: {$uri}"),
        };
    }

    /**
     * @return array<int, array{uri: string, mimeType: string, text: string}>
     */
    protected function readComponentResource(string $uri): array
    {
        $name = substr($uri, strlen('vibe://component/'));
        $component = $this->registry->components->get($name, true);

        if ($component === null) {
            throw new InvalidArgumentException("Component resource not found: {$uri}");
        }

        return [[
            'uri' => $uri,
            'mimeType' => 'application/json',
            'text' => json_encode($component, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ]];
    }
}
