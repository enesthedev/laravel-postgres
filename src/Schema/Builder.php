<?php

namespace Enes\LaravelPostgres\Schema;

use Closure;
use Illuminate\Container\Container;
use Illuminate\Database\Schema\Blueprint as BaseBlueprint;
use Illuminate\Database\Schema\PostgresBuilder;

class Builder extends PostgresBuilder
{
    /**
     * @param  string  $table
     * @return BaseBlueprint
     */
    protected function createBlueprint($table, ?Closure $callback = null)
    {
        // A blueprint resolver or container binding set by the app keeps precedence.
        return isset($this->resolver) || Container::getInstance()->bound(BaseBlueprint::class)
            ? parent::createBlueprint($table, $callback)
            : new Blueprint($this->connection, $table, $callback);
    }
}
