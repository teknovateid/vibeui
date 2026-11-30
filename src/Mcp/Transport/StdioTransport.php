<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Mcp\Transport;

use JsonException;
use Teknovate\VibeUi\Mcp\McpServer;
use Throwable;

class StdioTransport
{
    /**
     * @param  resource|null  $input
     * @param  resource|null  $output
     * @param  resource|null  $error
     */
    public function __construct(
        protected McpServer $server,
        protected $input = null,
        protected $output = null,
        protected $error = null,
    ) {
        $this->input ??= STDIN;
        $this->output ??= STDOUT;
        $this->error ??= STDERR;
    }

    /**
     * Run newline-delimited JSON-RPC 2.0 loop until STDIN closes.
     */
    public function listen(): void
    {
        while (! feof($this->input)) {
            $line = fgets($this->input);
            if ($line === false) {
                break;
            }

            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }

            $this->processLine($trimmed);
        }
    }

    /**
     * Decode a single JSON-RPC line, dispatch to McpServer, and write response if applicable.
     */
    public function processLine(string $line): void
    {
        try {
            $decoded = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $this->writePayload($this->server->error(null, -32700, 'Parse error: malformed JSON.'));

            return;
        }

        if (! is_array($decoded)) {
            $this->writePayload($this->server->error(null, -32600, 'Invalid Request: expected JSON object.'));

            return;
        }

        try {
            $response = $this->server->handleRequest($decoded);
            if ($response !== null) {
                $this->writePayload($response);
            }
        } catch (Throwable $e) {
            fwrite($this->error, '[vibe:mcp] '.$e->getMessage()."\n");
            $this->writePayload($this->server->error($decoded['id'] ?? null, -32603, 'Internal server error.'));
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected function writePayload(array $payload): void
    {
        $json = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        fwrite($this->output, $json."\n");
        fflush($this->output);
    }
}
