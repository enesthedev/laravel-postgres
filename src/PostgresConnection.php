<?php

namespace Enes\LaravelPostgres;

use Enes\LaravelPostgres\Schema\Builder;
use Enes\LaravelPostgres\Schema\PostgresGrammar;
use Illuminate\Database\PostgresConnection as BasePostgresConnection;

class PostgresConnection extends BasePostgresConnection
{
    public function getSchemaBuilder(): Builder
    {
        if ($this->schemaGrammar === null) {
            $this->useDefaultSchemaGrammar();
        }

        return new Builder($this);
    }

    protected function getDefaultSchemaGrammar(): PostgresGrammar
    {
        return new PostgresGrammar($this);
    }
}
