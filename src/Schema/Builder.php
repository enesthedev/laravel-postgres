<?php

namespace Enes\LaravelPostgres\Schema;

use Closure;
use Illuminate\Database\Schema\PostgresBuilder;

class Builder extends PostgresBuilder
{
    /**
     * @param  string  $table
     * @return \Illuminate\Database\Schema\Blueprint
     */
    protected function createBlueprint($table, ?Closure $callback = null)
    {
        // A resolver set through Schema::blueprintResolver() keeps precedence.
        return isset($this->resolver)
            ? parent::createBlueprint($table, $callback)
            : new Blueprint($this->connection, $table, $callback);
    }
}
