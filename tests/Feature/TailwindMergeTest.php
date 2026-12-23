<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\View\ComponentAttributeBag;

test('twMerge helper merges conflicting tailwind classes', function () {
    expect(twMerge('px-2 py-1 bg-red-500', 'px-4 bg-blue-500'))
        ->toBe('py-1 px-4 bg-blue-500');
});

test('ComponentAttributeBag twMerge macro merges classes correctly', function () {
    $bag = new ComponentAttributeBag(['class' => 'rounded-full bg-blue-600']);
    $merged = $bag->twMerge(['class' => 'px-4 bg-red-500 rounded-md']);

    expect($merged->get('class'))
        ->toBe('px-4 rounded-full bg-blue-600');
});

test('Blade renders vibe components with merged classes', function () {
    $html = Blade::render('<vibe:button class="rounded-full bg-blue-600">Test</vibe:button>');

    expect($html)
        ->toContain('rounded-full')
        ->toContain('bg-blue-600');
});

test('TailwindMerge uses bounded in-memory cache by default in production without touching external cache stores', function () {
    $originalEnv = app()->environment();
    config([
        'cache.default' => 'database',
        'tailwind-merge.cache' => null,
        'vibe.tailwind_merge_cache' => null,
        'database.default' => 'sqlite',
        'database.connections.sqlite.database' => '/tmp/nonexistent-test-db-' . uniqid() . '.sqlite',
    ]);

    app()->detectEnvironment(fn () => 'production');
    try {
        app()->forgetInstance('tailwind-merge');
        app()->forgetInstance(\TailwindMerge\Contracts\TailwindMergeContract::class);

        $merged = twMerge('px-2 py-1', 'px-4');
        expect($merged)->toBe('py-1 px-4');

        $html = Blade::render('<vibe:button class="px-6">Test</vibe:button>');
        expect($html)->toContain('px-6');

        $instance = app(\TailwindMerge\Contracts\TailwindMergeContract::class);
        $ref = new ReflectionObject($instance);
        $cacheProp = $ref->getProperty('cache');
        expect($cacheProp->getValue($instance))->toBeInstanceOf(\Teknovate\VibeUi\Support\BoundedArrayCache::class);
    } finally {
        app()->detectEnvironment(fn () => $originalEnv);
        app()->forgetInstance('tailwind-merge');
        app()->forgetInstance(\TailwindMerge\Contracts\TailwindMergeContract::class);
    }
});

test('BoundedArrayCache evicts oldest entries once capacity is reached', function () {
    $cache = new \Teknovate\VibeUi\Support\BoundedArrayCache(2);

    $cache->set('a', '1');
    $cache->set('b', '2');
    $cache->set('c', '3');

    expect($cache->count())->toBe(2)
        ->and($cache->has('a'))->toBeFalse()
        ->and($cache->get('b'))->toBe('2')
        ->and($cache->get('c'))->toBe('3');
});

test('TailwindMerge honors explicit cache store override when configured', function () {
    config([
        'vibe.tailwind_merge_cache' => 'array',
    ]);

    try {
        app()->forgetInstance('tailwind-merge');
        app()->forgetInstance(\TailwindMerge\Contracts\TailwindMergeContract::class);

        $instance = app(\TailwindMerge\Contracts\TailwindMergeContract::class);
        $ref = new ReflectionObject($instance);
        $cacheProp = $ref->getProperty('cache');
        expect($cacheProp->getValue($instance))->not->toBeInstanceOf(\Teknovate\VibeUi\Support\BoundedArrayCache::class);
    } finally {
        config(['vibe.tailwind_merge_cache' => null]);
        app()->forgetInstance('tailwind-merge');
        app()->forgetInstance(\TailwindMerge\Contracts\TailwindMergeContract::class);
    }
});

