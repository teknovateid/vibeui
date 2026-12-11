<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if ($this->app->bound('livewire')) {
            $this->app->make('livewire')->flushState();
        }

        $this->withoutVite();
    }
}

