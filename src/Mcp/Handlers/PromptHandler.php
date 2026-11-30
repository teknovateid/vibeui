<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Mcp\Handlers;

use InvalidArgumentException;

class PromptHandler
{
    /**
     * Return reusable Vibe UI MCP workflow prompts.
     *
     * @return array<int, array<string, mixed>>
     */
    public function listPrompts(): array
    {
        return [
            [
                'name' => 'build-vibe-page',
                'description' => 'Guide the assistant to inspect active layouts and <vibe:*> component schemas before writing a Vibe UI Blade/Livewire page.',
                'arguments' => [
                    ['name' => 'description', 'description' => 'What UI or feature page should be built.', 'required' => true],
                    ['name' => 'layout', 'description' => 'Target panel layout component name (optional).', 'required' => false],
                ],
            ],
            [
                'name' => 'scaffold-custom-layout',
                'description' => 'Guide the assistant to design a custom isolated Vibe UI panel layout with per-layout CSS/JS and scoped theme tokens.',
                'arguments' => [
                    ['name' => 'name', 'description' => 'Slug name of the custom panel/layout.', 'required' => true],
                    ['name' => 'base_style', 'description' => 'Starting style: sidebar, sidebar-classic, or topbar.', 'required' => false],
                ],
            ],
        ];
    }

    /**
     * Render prompt messages for a given prompt name and arguments.
     *
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    public function get(string $name, array $arguments): array
    {
        return match ($name) {
            'build-vibe-page' => $this->buildVibePage($arguments),
            'scaffold-custom-layout' => $this->scaffoldCustomLayout($arguments),
            default => throw new InvalidArgumentException("Unknown Vibe UI MCP prompt: {$name}"),
        };
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    protected function buildVibePage(array $arguments): array
    {
        $description = trim((string) ($arguments['description'] ?? ''));
        if ($description === '') {
            throw new InvalidArgumentException('Prompt `build-vibe-page` requires `description`.');
        }
        $layout = trim((string) ($arguments['layout'] ?? ''));
        $layoutHint = $layout !== '' ? "Use the `{$layout}` layout." : 'Inspect `get_layouts` first to pick an existing project layout.';

        return [
            'description' => 'Build a Vibe UI Blade/Livewire page using verified component props and conventions.',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [
                        'type' => 'text',
                        'text' => implode("\n", [
                            "Build a Laravel Vibe UI page for: {$description}",
                            $layoutHint,
                            'Workflow:',
                            '1. Call `inspect_project` and `get_cli_and_rules` (`topic: "rules"`) to load Vibe UI authoring rules.',
                            '2. Call `list_components` / `get_component` for every `<vibe:*>` tag you plan to use — never guess prop names.',
                            '3. Use `<vibe:*>` tag syntax (never `<x-vibe::*>`), never pass `pill` to input/button (use `class="rounded-full"`), and use semantic color tokens (`bg-card`, `text-foreground`, `bg-primary`, etc.).',
                            '4. Before finalizing, run `validate_blade_snippet` on your Blade output to verify zero rule violations.',
                        ]),
                    ],
                ],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    protected function scaffoldCustomLayout(array $arguments): array
    {
        $name = trim((string) ($arguments['name'] ?? ''));
        if ($name === '') {
            throw new InvalidArgumentException('Prompt `scaffold-custom-layout` requires `name`.');
        }
        $style = trim((string) ($arguments['base_style'] ?? 'sidebar'));

        return [
            'description' => 'Design and isolate a custom Vibe UI panel layout.',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [
                        'type' => 'text',
                        'text' => implode("\n", [
                            "Design an isolated custom Vibe UI panel layout named `{$name}` starting from `{$style}`.",
                            '1. Call `get_layouts` and `get_theme_tokens` to review the Base HTML Layout Contract and CSS token names.',
                            "2. Prefer generating via `php artisan vibe:layout {$name} --style={$style} --with-assets`.",
                            "3. Scope custom CSS tokens strictly under `.panel-{$name}` or `.layout-theme-...` (never bare `:root`) and pass `:cssVars` / `Vibe::cssVarsStyle()` to both `<body>` and `.layout-root` so teleported modals/toasts inherit the layout palette.",
                        ]),
                    ],
                ],
            ],
        ];
    }
}
