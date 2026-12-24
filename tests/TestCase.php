<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * The page without its header, whose menu lists the whole catalogue.
     */
    protected function pageBody(\Illuminate\Testing\TestResponse $response): string
    {
        return \Illuminate\Support\Str::after($response->getContent(), '</header>');
    }
}
