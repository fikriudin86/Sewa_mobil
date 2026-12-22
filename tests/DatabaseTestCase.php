<?php

namespace Tests;

use Illuminate\Support\Facades\DB;

abstract class DatabaseTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Never migrate a developer or production database.
        if (!app()->environment('testing') || app()->configurationIsCached()
            || config('database.default') !== 'sqlite'
            || config('database.connections.sqlite.database') !== ':memory:'
            || config('database.connections.sqlite.url')
            || DB::connection()->getDriverName() !== 'sqlite'
            || DB::connection()->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('Pengujian dihentikan: wajib testing + SQLite :memory: tanpa config cache.');
        }

        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
    }
}
