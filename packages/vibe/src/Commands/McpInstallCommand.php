<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

use function Laravel\Prompts\select;

class McpInstallCommand extends Command
{
    /**
     * Supported AI MCP clients and whether they use project-local JSON files.
     *
     * @var array<string, array{label: string, workspace_file: ?string, global_hint: string, portable: bool}>
     */
    protected const CLIENTS = [
        'claude-code' => [
            'label' => 'Claude Code (.mcp.json)',
            'workspace_file' => '.mcp.json',
            'global_hint' => 'Written to project root .mcp.json',
            'portable' => true,
        ],
        'cursor' => [
            'label' => 'Cursor (.cursor/mcp.json)',
            'workspace_file' => '.cursor/mcp.json',
            'global_hint' => 'Written to project .cursor/mcp.json',
            'portable' => true,
        ],
        'antigravity' => [
            'label' => 'Antigravity (MCP Servers settings / mcp_config.json)',
            'workspace_file' => null,
            'global_hint' => 'Paste into Antigravity MCP configuration',
            'portable' => false,
        ],
        'claude-desktop' => [
            'label' => 'Claude Desktop (claude_desktop_config.json)',
            'workspace_file' => null,
            'global_hint' => 'Paste into claude_desktop_config.json',
            'portable' => false,
        ],
        'windsurf' => [
            'label' => 'Windsurf (~/.codeium/windsurf/mcp_config.json)',
            'workspace_file' => null,
            'global_hint' => 'Paste into Windsurf mcp_config.json',
            'portable' => false,
        ],
    ];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vibe:mcp:install
        {--client= : AI client to configure (antigravity, cursor, claude-code, claude-desktop, windsurf, all)}
        {--print : Print the MCP server JSON snippet without writing project files}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate or print MCP configuration so AI clients can connect to Vibe UI';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $client = strtolower(trim((string) $this->option('client')));
        if ($client === '') {
            $client = 'claude-code';
        }

        if ($client !== 'all' && ! isset(self::CLIENTS[$client])) {
            $this->components->error("Unsupported MCP client '{$client}'. Supported: ".implode(', ', array_keys(self::CLIENTS)).', all.');

            return self::FAILURE;
        }

        $targets = $client === 'all' ? array_keys(self::CLIENTS) : [$client];
        $printOnly = (bool) $this->option('print');

        foreach ($targets as $target) {
            $meta = self::CLIENTS[$target];
            $serverEntry = $this->buildServerEntry($meta['portable']);

            if ($printOnly || $meta['workspace_file'] === null) {
                $payload = ['mcpServers' => ['vibe-ui' => $serverEntry]];
                $this->components->info("{$meta['label']} — {$meta['global_hint']}:");
                $this->line(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
                $this->newLine();

                continue;
            }

            $filePath = base_path($meta['workspace_file']);
            $this->mergeWorkspaceConfig($filePath, $serverEntry);
            $this->components->success("Configured {$meta['label']} at {$meta['workspace_file']}.");
        }

        if (! $printOnly) {
            $this->line('Test the MCP server manually with: <fg=cyan>php artisan vibe:mcp</>');
        }

        return self::SUCCESS;
    }

    /**
     * @return array{command: string, args: array<int, string>}
     */
    protected function buildServerEntry(bool $portable): array
    {
        if ($portable) {
            return [
                'command' => 'php',
                'args' => ['artisan', 'vibe:mcp'],
            ];
        }

        return [
            'command' => PHP_BINARY,
            'args' => [base_path('artisan'), 'vibe:mcp'],
        ];
    }

    /**
     * @param  array{command: string, args: array<int, string>}  $entry
     */
    protected function mergeWorkspaceConfig(string $filePath, array $entry): void
    {
        $dir = dirname($filePath);
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $existing = [];
        if (File::isFile($filePath)) {
            $decoded = json_decode(File::get($filePath), true);
            if (is_array($decoded)) {
                $existing = $decoded;
            }
        }

        $servers = is_array($existing['mcpServers'] ?? null) ? $existing['mcpServers'] : [];
        $servers['vibe-ui'] = $entry;
        $existing['mcpServers'] = $servers;

        File::put(
            $filePath,
            json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)."\n"
        );
    }

    protected function interact(InputInterface $input, OutputInterface $output): void
    {
        if ($input->getOption('client') || ! $input->isInteractive()) {
            return;
        }

        $options = [];
        foreach (self::CLIENTS as $key => $meta) {
            $options[$key] = $meta['label'];
        }
        $options['all'] = 'All supported clients (write workspace files + print global snippets)';

        $selected = select('Which AI client would you like to configure for Vibe UI MCP?', $options, 'claude-code');
        $input->setOption('client', $selected);
    }
}
