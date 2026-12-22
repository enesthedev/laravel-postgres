<?php

namespace Enes\LaravelPostgres\Tests;

use Enes\LaravelPostgres\LaravelPostgresServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropAllTables();
        DB::statement('create extension if not exists hstore');
        DB::statement('create extension if not exists "uuid-ossp"');
    }

    protected function getPackageProviders($app): array
    {
        return [LaravelPostgresServiceProvider::class];
    }
}
