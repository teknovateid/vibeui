<?php

declare(strict_types=1);

use Teknovate\VibeUi\Mcp\McpServer;
use Teknovate\VibeUi\Mcp\Transport\StdioTransport;

test('McpServer completes initialize handshake and ignores notifications', function () {
    $server = app(McpServer::class);

    $init = $server->handleRequest([
        'jsonrpc' => '2.0',
        'id' => 1,
        'method' => 'initialize',
        'params' => [
            'protocolVersion' => '2025-03-26',
            'clientInfo' => ['name' => 'pest-client', 'version' => '1.0'],
        ],
    ]);

    expect($init)->toMatchArray([
        'jsonrpc' => '2.0',
        'id' => 1,
    ])
        ->and($init['result']['protocolVersion'])->toBe('2025-03-26')
        ->and($init['result']['serverInfo']['name'])->toBe('vibe-ui')
        ->and($init['result']['capabilities'])->toHaveKeys(['tools', 'resources', 'prompts']);

    $notification = $server->handleRequest([
        'jsonrpc' => '2.0',
        'method' => 'notifications/initialized',
    ]);

    expect($notification)->toBeNull();
});

test('McpServer serves all Vibe UI tools and executes tool calls accurately', function () {
    $server = app(McpServer::class);

    $list = $server->handleRequest(['jsonrpc' => '2.0', 'id' => 2, 'method' => 'tools/list']);
    $toolNames = array_column($list['result']['tools'], 'name');

    expect($toolNames)->toBe([
        'list_components',
        'get_component',
        'search_vibe',
        'get_layouts',
        'get_theme_tokens',
        'get_cli_and_rules',
        'inspect_project',
        'validate_blade_snippet',
    ]);

    $getModal = $server->handleRequest([
        'jsonrpc' => '2.0',
        'id' => 3,
        'method' => 'tools/call',
        'params' => [
            'name' => 'get_component',
            'arguments' => ['name' => 'modal'],
        ],
    ]);

    $modalPayload = json_decode($getModal['result']['content'][0]['text'], true);
    expect($getModal['result']['isError'])->toBeFalse()
        ->and($modalPayload['tag'])->toBe('vibe:modal')
        ->and(array_column($modalPayload['props'], 'name'))->toContain('maxWidth', 'dismissible', 'persist');

    $projectInfo = $server->handleRequest([
        'jsonrpc' => '2.0',
        'id' => 4,
        'method' => 'tools/call',
        'params' => ['name' => 'inspect_project', 'arguments' => []],
    ]);

    $projectPayload = json_decode($projectInfo['result']['content'][0]['text'], true);
    expect($projectPayload)->toHaveKeys(['vibe_version', 'laravel_version', 'components_total', 'published_paths', 'config_summary'])
        ->and($projectPayload['components_total'])->toBeGreaterThan(20);
});

test('validate_blade_snippet enforces Vibe UI rules and supports Blade expressions cleanly', function () {
    $server = app(McpServer::class);

    $invalid = $server->handleRequest([
        'jsonrpc' => '2.0',
        'id' => 10,
        'method' => 'tools/call',
        'params' => [
            'name' => 'validate_blade_snippet',
            'arguments' => [
                'blade' => '<x-vibe::button pill variant="primary">Save</x-vibe::button><vibe:button pill>Go</vibe:button><vibe:nonexistent-tag />',
            ],
        ],
    ]);

    $invalidResult = json_decode($invalid['result']['content'][0]['text'], true);
    $rules = array_column($invalidResult['errors'], 'rule');

    expect($invalid['result']['isError'])->toBeTrue()
        ->and($invalidResult['valid'])->toBeFalse()
        ->and($rules)->toContain('use-vibe-tag-syntax', 'no-pill-prop', 'unknown-component');

    $valid = $server->handleRequest([
        'jsonrpc' => '2.0',
        'id' => 11,
        'method' => 'tools/call',
        'params' => [
            'name' => 'validate_blade_snippet',
            'arguments' => [
                'blade' => '<vibe:modal max-width="lg" :dismissible="$user->canClose"><vibe:button class="rounded-full" variant="primary" :loading="$saving">Save</vibe:button></vibe:modal>',
            ],
        ],
    ]);

    $validResult = json_decode($valid['result']['content'][0]['text'], true);
    expect($valid['result']['isError'])->toBeFalse()
        ->and($validResult['valid'])->toBeTrue()
        ->and($validResult['errors'])->toBeEmpty()
        ->and($validResult['warnings'])->toBeEmpty();
});

test('McpServer serves resources, resource templates, and prompts', function () {
    $server = app(McpServer::class);

    $resourcesList = $server->handleRequest(['jsonrpc' => '2.0', 'id' => 20, 'method' => 'resources/list']);
    expect(array_column($resourcesList['result']['resources'], 'uri'))
        ->toContain('vibe://rules', 'vibe://components', 'vibe://theming', 'vibe://tokens.json', 'vibe://project');

    $rulesRead = $server->handleRequest([
        'jsonrpc' => '2.0',
        'id' => 21,
        'method' => 'resources/read',
        'params' => ['uri' => 'vibe://rules'],
    ]);
    expect($rulesRead['result']['contents'][0]['text'])->toContain('<vibe:component>');

    $componentRead = $server->handleRequest([
        'jsonrpc' => '2.0',
        'id' => 22,
        'method' => 'resources/read',
        'params' => ['uri' => 'vibe://component/alert'],
    ]);
    $alertData = json_decode($componentRead['result']['contents'][0]['text'], true);
    expect($alertData['tag'])->toBe('vibe:alert');

    $promptGet = $server->handleRequest([
        'jsonrpc' => '2.0',
        'id' => 23,
        'method' => 'prompts/get',
        'params' => [
            'name' => 'build-vibe-page',
            'arguments' => ['description' => 'Invoice Management'],
        ],
    ]);
    expect($promptGet['result']['messages'][0]['content']['text'])->toContain('Invoice Management');
});

test('StdioTransport handles newline-delimited framing and malformed JSON gracefully', function () {
    $input = fopen('php://memory', 'r+');
    $output = fopen('php://memory', 'r+');
    $error = fopen('php://memory', 'r+');

    fwrite($input, "{\"jsonrpc\":\"2.0\",\"id\":1,\"method\":\"ping\"}\n");
    fwrite($input, "{not valid json\n");
    fwrite($input, "{\"jsonrpc\":\"2.0\",\"method\":\"notifications/initialized\"}\n");
    rewind($input);

    $transport = new StdioTransport(app(McpServer::class), $input, $output, $error);
    $transport->listen();

    rewind($output);
    $lines = array_values(array_filter(explode("\n", trim((string) stream_get_contents($output)))));

    expect($lines)->toHaveCount(2)
        ->and(json_decode($lines[0], true)['id'])->toBe(1)
        ->and(json_decode($lines[1], true)['error']['code'])->toBe(-32700);

    fclose($input);
    fclose($output);
    fclose($error);
});
