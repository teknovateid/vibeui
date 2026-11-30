<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

test('vibe:mcp:install prints valid JSON snippets without modifying files', function () {
    $exitCode = Artisan::call('vibe:mcp:install', [
        '--client' => 'antigravity',
        '--print' => true,
    ]);

    $output = Artisan::output();
    expect($exitCode)->toBe(0)
        ->and($output)->toContain('"mcpServers"')
        ->and($output)->toContain('"vibe-ui"')
        ->and($output)->toContain('"vibe:mcp"');

    $jsonStart = strpos($output, '{');
    expect($jsonStart)->not->toBeFalse();

    $decoded = json_decode(substr($output, (int) $jsonStart), true, 512, JSON_THROW_ON_ERROR);
    expect($decoded['mcpServers']['vibe-ui']['args'])->toContain('vibe:mcp');
});

test('vibe:mcp:install writes workspace mcp json cleanly in isolated base path', function () {
    $tempBase = sys_get_temp_dir().'/vibe_mcp_install_'.uniqid();
    File::makeDirectory($tempBase, 0755, true);
    File::put($tempBase.'/.mcp.json', json_encode([
        'mcpServers' => [
            'existing-server' => ['command' => 'node', 'args' => ['server.js']],
        ],
    ], JSON_PRETTY_PRINT));

    $originalBase = app()->basePath();
    app()->setBasePath($tempBase);

    try {
        $this->artisan('vibe:mcp:install', ['--client' => 'claude-code'])
            ->assertSuccessful();

        $decoded = json_decode(File::get($tempBase.'/.mcp.json'), true);
        expect($decoded['mcpServers'])->toHaveKeys(['existing-server', 'vibe-ui'])
            ->and($decoded['mcpServers']['vibe-ui'])->toBe([
                'command' => 'php',
                'args' => ['artisan', 'vibe:mcp'],
            ]);
    } finally {
        app()->setBasePath($originalBase);
        File::deleteDirectory($tempBase);
    }
});

test('php artisan vibe:mcp responds over real CLI stdio pipe with clean JSON-RPC', function () {
    $payload = implode("\n", [
        json_encode([
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'initialize',
            'params' => ['protocolVersion' => '2025-03-26'],
        ]),
        json_encode([
            'jsonrpc' => '2.0',
            'method' => 'notifications/initialized',
        ]),
        json_encode([
            'jsonrpc' => '2.0',
            'id' => 2,
            'method' => 'tools/call',
            'params' => ['name' => 'get_component', 'arguments' => ['name' => 'badge', 'include_source' => false]],
        ]),
    ])."\n";

    $process = new Process([PHP_BINARY, base_path('artisan'), 'vibe:mcp'], base_path());
    $process->setInput($payload);
    $process->run();

    expect($process->getExitCode())->toBe(0);

    $stdoutLines = array_values(array_filter(explode("\n", trim($process->getOutput()))));
    expect($stdoutLines)->toHaveCount(2);

    $initResponse = json_decode($stdoutLines[0], true, 512, JSON_THROW_ON_ERROR);
    $toolResponse = json_decode($stdoutLines[1], true, 512, JSON_THROW_ON_ERROR);
    $badgeData = json_decode($toolResponse['result']['content'][0]['text'], true, 512, JSON_THROW_ON_ERROR);

    expect($initResponse['result']['serverInfo']['name'])->toBe('vibe-ui')
        ->and($badgeData['tag'])->toBe('vibe:badge')
        ->and(array_column($badgeData['props'], 'name'))->toContain('variant');
});
