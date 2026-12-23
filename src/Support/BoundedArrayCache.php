<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Support;

use DateInterval;
use Psr\SimpleCache\CacheInterface;

class BoundedArrayCache implements CacheInterface
{
    /**
     * @var array<string, mixed>
     */
    private array $items = [];

    private int $maxItems;

    public function __construct(int $maxItems = 4096)
    {
        $this->maxItems = max(1, $maxItems);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return array_key_exists($key, $this->items) ? $this->items[$key] : $default;
    }

    public function set(string $key, mixed $value, null|int|DateInterval $ttl = null): bool
    {
        if (! array_key_exists($key, $this->items) && count($this->items) >= $this->maxItems) {
            unset($this->items[array_key_first($this->items)]);
        }

        $this->items[$key] = $value;

        return true;
    }

    public function delete(string $key): bool
    {
        unset($this->items[$key]);

        return true;
    }

    public function clear(): bool
    {
        $this->items = [];

        return true;
    }

    /**
     * @param  iterable<string>  $keys
     * @return iterable<string, mixed>
     */
    public function getMultiple(iterable $keys, mixed $default = null): iterable
    {
        $results = [];

        foreach ($keys as $key) {
            $results[$key] = $this->get($key, $default);
        }

        return $results;
    }

    /**
     * @param  iterable<string, mixed>  $values
     */
    public function setMultiple(iterable $values, null|int|DateInterval $ttl = null): bool
    {
        foreach ($values as $key => $value) {
            $this->set((string) $key, $value, $ttl);
        }

        return true;
    }

    /**
     * @param  iterable<string>  $keys
     */
    public function deleteMultiple(iterable $keys): bool
    {
        foreach ($keys as $key) {
            unset($this->items[$key]);
        }

        return true;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->items);
    }

    public function count(): int
    {
        return count($this->items);
    }
}
