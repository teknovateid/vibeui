<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Commands;

use Illuminate\Console\Command;
use Teknovate\VibeUi\Mcp\Handlers\PromptHandler;
use Teknovate\VibeUi\Mcp\Handlers\ResourceHandler;
use Teknovate\VibeUi\Mcp\Handlers\ToolHandler;
use Teknovate\VibeUi\Mcp\McpServer;
use Teknovate\VibeUi\Mcp\Registry\VibeMetadataRegistry;
use Teknovate\VibeUi\Mcp\Transport\StdioTransport;

class McpCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vibe:mcp
        {--cwd= : Optional Laravel project root path override}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Start the Vibe UI Model Context Protocol (MCP) stdio server for AI assistants';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (! config('vibe.mcp.enabled', true)) {
            fwrite(STDERR, "Vibe UI MCP server is disabled in config/vibe.php (mcp.enabled = false).\n");

            return self::FAILURE;
        }

        // Keep STDOUT strictly reserved for newline-delimited JSON-RPC messages.
        @ini_set('display_errors', '0');

        $cwd = $this->option('cwd');
        if (is_string($cwd) && $cwd !== '') {
            if (! is_dir($cwd)) {
                fwrite(STDERR, "Provided --cwd directory does not exist: {$cwd}\n");

                return self::FAILURE;
            }

            $registry = new VibeMetadataRegistry(null, realpath($cwd) ?: $cwd);
            $server = new McpServer(
                new ToolHandler($registry),
                new ResourceHandler($registry),
                new PromptHandler,
            );
        } else {
            $server = app(McpServer::class);
        }

        (new StdioTransport($server))->listen();

        return self::SUCCESS;
    }
}
