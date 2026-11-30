<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Mcp\Registry;

use Teknovate\VibeUi\Mcp\Parsers\BladePropParser;

class VibeMetadataRegistry
{
    public readonly ComponentRegistry $components;

    public readonly LayoutRegistry $layouts;

    public readonly ThemeAndGuideRegistry $guides;

    public readonly BladeSnippetValidator $validator;

    public function __construct(?string $packageRoot = null, ?string $appBasePath = null)
    {
        $resolvedPackageRoot = $packageRoot ?? dirname(__DIR__, 3);
        $resolvedAppRoot = $appBasePath ?? base_path();

        $parser = new BladePropParser;
        $this->components = new ComponentRegistry($parser, $resolvedPackageRoot, $resolvedAppRoot);
        $this->layouts = new LayoutRegistry($parser, $resolvedPackageRoot, $resolvedAppRoot);
        $this->guides = new ThemeAndGuideRegistry($resolvedPackageRoot, $resolvedAppRoot);
        $this->validator = new BladeSnippetValidator($this->components);
    }

    /**
     * Unified keyword search across components, props, layouts, CSS tokens, CLI commands, and skill guides.
     *
     * @return array<string, mixed>
     */
    public function search(string $query, string $scope = 'all'): array
    {
        $needle = strtolower(trim($query));
        if ($needle === '') {
            return ['query' => $query, 'scope' => $scope, 'matches' => []];
        }

        $matches = [];
        $searchScope = strtolower(trim($scope));

        if ($searchScope === 'all' || $searchScope === 'components') {
            foreach ($this->components->list(null, $query) as $component) {
                $matches[] = [
                    'type' => 'component',
                    'name' => $component['tag'],
                    'category' => $component['category'],
                    'summary' => $component['description'],
                ];
            }
        }

        if ($searchScope === 'all' || $searchScope === 'layouts') {
            $layouts = $this->layouts->list(false);
            foreach (['built_in_panel_layouts', 'built_in_auth_layouts', 'project_panel_layouts'] as $bucket) {
                foreach ($layouts[$bucket] ?? [] as $layout) {
                    $haystack = strtolower($layout['name'].' '.($layout['panel'] ?? '').' '.implode(' ', $layout['slots']));
                    if (str_contains($haystack, $needle)) {
                        $matches[] = [
                            'type' => 'layout',
                            'name' => $layout['blade_component'] ?? $layout['name'],
                            'kind' => $layout['kind'],
                            'summary' => 'Slots: '.implode(', ', $layout['slots']),
                        ];
                    }
                }
            }
        }

        if ($searchScope === 'all' || $searchScope === 'tokens') {
            $theme = $this->guides->themeTokens('both');
            foreach ($theme['tokens']['light'] ?? [] as $var => $val) {
                if (str_contains(strtolower($var.' '.$val), $needle)) {
                    $matches[] = [
                        'type' => 'theme_token',
                        'name' => $var,
                        'light_value' => $val,
                        'dark_value' => $theme['tokens']['dark'][$var] ?? null,
                    ];
                }
            }
        }

        if ($searchScope === 'all' || $searchScope === 'commands' || $searchScope === 'guides') {
            $guides = $this->guides->rulesAndGuides('all');
            foreach ($guides['cli_commands'] ?? [] as $cli) {
                if (str_contains(strtolower($cli['command'].' '.$cli['purpose']), $needle)) {
                    $matches[] = [
                        'type' => 'cli_command',
                        'name' => $cli['command'],
                        'summary' => $cli['purpose'],
                    ];
                }
            }

            foreach ($guides['js_and_overlays']['window_vibe_helpers'] ?? [] as $helper) {
                if (str_contains(strtolower($helper), $needle)) {
                    $matches[] = [
                        'type' => 'js_helper',
                        'name' => $helper,
                    ];
                }
            }
        }

        return [
            'query' => $query,
            'scope' => $scope,
            'total_matches' => count($matches),
            'matches' => $matches,
        ];
    }
}
