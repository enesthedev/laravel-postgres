<?php

namespace Enes\LaravelPostgres;

use Illuminate\Database\Connection;
use Illuminate\Support\ServiceProvider;

class LaravelPostgresServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        Connection::resolverFor('pgsql', fn ($connection, $database, $prefix, $config) => new PostgresConnection($connection, $database, $prefix, $config));
    }
}
