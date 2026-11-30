<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Mcp;

use InvalidArgumentException;
use Teknovate\VibeUi\Mcp\Handlers\PromptHandler;
use Teknovate\VibeUi\Mcp\Handlers\ResourceHandler;
use Teknovate\VibeUi\Mcp\Handlers\ToolHandler;
use Teknovate\VibeUi\Vibe;
use Throwable;

class McpServer
{
    public const SUPPORTED_PROTOCOL_VERSIONS = [
        '2025-03-26',
        '2024-11-05',
    ];

    public function __construct(
        protected ToolHandler $tools,
        protected ResourceHandler $resources,
        protected PromptHandler $prompts,
    ) {}

    /**
     * Dispatch a single decoded JSON-RPC 2.0 request and return a response payload (or null for notifications).
     *
     * @param  array<string, mixed>  $request
     * @return array<string, mixed>|null
     */
    public function handleRequest(array $request): ?array
    {
        $id = $request['id'] ?? null;
        $isNotification = ! array_key_exists('id', $request);
        $method = $request['method'] ?? null;
        $params = is_array($request['params'] ?? null) ? $request['params'] : [];

        if (($request['jsonrpc'] ?? null) !== '2.0' || ! is_string($method) || $method === '') {
            return $this->error($id, -32600, 'Invalid JSON-RPC 2.0 request.');
        }

        // Notifications do not receive JSON-RPC responses per spec.
        if (str_starts_with($method, 'notifications/')) {
            return null;
        }

        try {
            $result = match ($method) {
                'initialize' => $this->initialize($params),
                'ping' => (object) [],
                'tools/list' => ['tools' => $this->tools->definitions()],
                'tools/call' => $this->callTool($params),
                'resources/list' => ['resources' => $this->resources->listResources()],
                'resources/templates/list' => ['resourceTemplates' => $this->resources->listTemplates()],
                'resources/read' => $this->readResource($params),
                'prompts/list' => ['prompts' => $this->prompts->listPrompts()],
                'prompts/get' => $this->getPrompt($params),
                default => null,
            };

            if ($result === null) {
                return $isNotification ? null : $this->error($id, -32601, "Method not found: {$method}");
            }

            if ($isNotification) {
                return null;
            }

            return [
                'jsonrpc' => '2.0',
                'id' => $id,
                'result' => $result,
            ];
        } catch (InvalidArgumentException $e) {
            return $isNotification ? null : $this->error($id, -32602, $e->getMessage());
        } catch (Throwable $e) {
            return $isNotification ? null : $this->error($id, -32603, 'Internal MCP server error: '.$e->getMessage());
        }
    }

    /**
     * Build a standard JSON-RPC 2.0 error envelope.
     *
     * @return array<string, mixed>
     */
    public function error(mixed $id, int $code, string $message): array
    {
        return [
            'jsonrpc' => '2.0',
            'id' => $id,
            'error' => [
                'code' => $code,
                'message' => $message,
            ],
        ];
    }

    /**
     * Negotiate MCP protocol capabilities during `initialize`.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    protected function initialize(array $params): array
    {
        $requestedVersion = (string) ($params['protocolVersion'] ?? '2024-11-05');
        $negotiated = in_array($requestedVersion, self::SUPPORTED_PROTOCOL_VERSIONS, true)
            ? $requestedVersion
            : '2024-11-05';

        return [
            'protocolVersion' => $negotiated,
            'capabilities' => [
                'tools' => ['listChanged' => false],
                'resources' => ['subscribe' => false, 'listChanged' => false],
                'prompts' => ['listChanged' => false],
            ],
            'serverInfo' => [
                'name' => 'vibe-ui',
                'version' => Vibe::version(),
            ],
            'instructions' => 'Use Vibe UI MCP tools (`list_components`, `get_component`, `get_layouts`, `get_theme_tokens`, `get_cli_and_rules`, `validate_blade_snippet`) before authoring `<vibe:*>` Blade views.',
        ];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    protected function callTool(array $params): array
    {
        $name = (string) ($params['name'] ?? '');
        if ($name === '') {
            throw new InvalidArgumentException('Missing tool name.');
        }

        $arguments = is_array($params['arguments'] ?? null) ? $params['arguments'] : [];

        return $this->tools->call($name, $arguments);
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    protected function readResource(array $params): array
    {
        $uri = (string) ($params['uri'] ?? '');
        if ($uri === '') {
            throw new InvalidArgumentException('Missing resource URI.');
        }

        return ['contents' => $this->resources->read($uri)];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    protected function getPrompt(array $params): array
    {
        $name = (string) ($params['name'] ?? '');
        if ($name === '') {
            throw new InvalidArgumentException('Missing prompt name.');
        }

        $arguments = is_array($params['arguments'] ?? null) ? $params['arguments'] : [];

        return $this->prompts->get($name, $arguments);
    }
}
