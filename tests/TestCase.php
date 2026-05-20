<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Tests;

use Illuminate\Foundation\Application;
use Orchestra\Testbench\TestCase as Orchestra;
use Tcgunel\Ucp\Ucp;
use Tcgunel\Ucp\UcpServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        Ucp::flush();
    }

    protected function tearDown(): void
    {
        Ucp::flush();

        parent::tearDown();
    }

    /**
     * @param  Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            UcpServiceProvider::class,
        ];
    }
}
