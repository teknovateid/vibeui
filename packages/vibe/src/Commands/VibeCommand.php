<?php

namespace Teknovate\VibeUi\Commands;

use Illuminate\Console\Command;

use Illuminate\Console\OutputStyle;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

use function Laravel\Prompts\select;

class VibeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vibe';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Vibe UI Interactive Console';

    /**
     * Run the console command.
     */
    public function run(InputInterface $input, OutputInterface $output): int
    {
        $this->laravel->bind(OutputStyle::class, OutputStyle::class);
        $output->setDecorated(true);

        return parent::run($input, $output);
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->newLine();
        $this->line(' <fg=cyan;options=bold>
  __      __  _  _            _    _  _____ 
  \ \    / / (_)| |          | |  | ||_   _|
   \ \  / /   _ | |__    ___ | |  | |  | |  
    \ \/ /   | || \'_ \  / _ \| |  | |  | |  
     \  /    | || |_) ||  __/| |__| | _| |_ 
      \/     |_||_.__/  \___| \____/ |_____|
        </>');
        $this->line(' <fg=gray>Teknovate Vibe UI Interactive Console</>');
        $this->newLine();

        $action = select(
            'What would you like to do?',
            $this->getAvailableActions()
        );

        if ($action === 'exit') {
            $this->components->info('Goodbye!');

            return;
        }

        if ($action === 'install') {
            $this->call('vibe:install');
        } elseif ($action === 'assets') {
            $this->call('vibe:assets');
        } elseif ($action === 'auth') {
            $this->call('vibe:auth');
        } elseif ($action === 'component') {
            $this->call('vibe:component');
        } elseif ($action === 'table') {
            $this->call('vibe:table');
        } elseif ($action === 'layout') {
            $this->call('vibe:layout');
        } elseif ($action === 'page') {
            $this->call('vibe:page');
        } elseif ($action === 'sync') {
            $this->call('vibe:sync');
        } elseif ($action === 'release') {
            $this->call('vibe:release');
        } elseif ($action === 'mcp') {
            $this->call('vibe:mcp:install');
        } elseif ($action === 'clean') {
            $this->call('vibe:clean');
        }
    }

    /**
     * Get the available actions based on installation status and environment.
     *
     * @return array<string, string>
     */
    public function getAvailableActions(): array
    {
        $actions = [];

        $actions['auth'] = 'Scaffold Authentication system (Login, Register, Password Reset)';
        $actions['page'] = 'Generate a new page inside a layout';
        $actions['table'] = 'Create a new Livewire DataTable component';
        $actions['layout'] = 'Generate a layout panel';

        if (! InstallCommand::isInstalled()) {
            $actions['install'] = 'Install Vibe UI (Publish config & inject assets)';
        }

        $actions['component'] = 'Publish a Vibe UI component';
        $actions['assets'] = 'Publish Vibe UI assets (Core, Layout, or Component)';

        if ($this->hasPackagesDirectory()) {
            $actions['sync'] = 'Synchronize resources into packages/vibe';
            $actions['release'] = 'Create a new release (Bump version, changelog, and tag)';
        }

        $actions['clean'] = 'Clean unused published components';
        $actions['mcp'] = 'Configure AI MCP integration (Antigravity, Cursor, Claude)';
        $actions['exit'] = 'Exit';

        return $actions;
    }

    /**
     * Determine if the packages directory exists in the project root.
     */
    public function hasPackagesDirectory(): bool
    {
        return is_dir(base_path('packages'));
    }
}
