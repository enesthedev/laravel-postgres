<?php

namespace Enes\LaravelPostgres\Schema;

use Illuminate\Database\Schema\Blueprint as BaseBlueprint;
use Illuminate\Database\Schema\Grammars\PostgresGrammar as BasePostgresGrammar;
use Illuminate\Support\Fluent;

class PostgresGrammar extends BasePostgresGrammar
{
    /**
     * @param  Fluent<string, mixed>  $command
     * @return string
     */
    public function compileCreate(BaseBlueprint $blueprint, Fluent $command)
    {
        $sql = parent::compileCreate($blueprint, $command);

        if ($blueprint instanceof Blueprint && $blueprint->inherits !== null) {
            $sql .= ' inherits ('.$this->wrapTable($blueprint->inherits).')';
        }

        return $sql;
    }

    /**
     * @param  mixed  $value
     * @return string
     */
    protected function getDefaultValue($value)
    {
        // UUID generator calls are passed to PostgreSQL as written instead of quoted.
        if (is_string($value) && preg_match('/^(\w+\.)?(uuid_generate_v\w+|gen_random_uuid|uuidv[47])\([^;]*\)\z/i', $value)) {
            return $value;
        }

        return parent::getDefaultValue($value);
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeBox(Fluent $column): string
    {
        return 'box';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeCharacter(Fluent $column): string
    {
        return "character({$column->get('length')})";
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeCircle(Fluent $column): string
    {
        return 'circle';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeDaterange(Fluent $column): string
    {
        return 'daterange';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeHstore(Fluent $column): string
    {
        return 'hstore';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeInt4range(Fluent $column): string
    {
        return 'int4range';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeInt8range(Fluent $column): string
    {
        return 'int8range';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeLine(Fluent $column): string
    {
        return 'line';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeLineSegment(Fluent $column): string
    {
        return 'lseg';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeMoney(Fluent $column): string
    {
        return 'money';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeNetmask(Fluent $column): string
    {
        return 'cidr';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeNumrange(Fluent $column): string
    {
        return 'numrange';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typePath(Fluent $column): string
    {
        return 'path';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typePoint(Fluent $column): string
    {
        return 'point';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typePolygon(Fluent $column): string
    {
        return 'polygon';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeTsrange(Fluent $column): string
    {
        return 'tsrange';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeTstzrange(Fluent $column): string
    {
        return 'tstzrange';
    }

    /** @param  Fluent<string, mixed>  $column */
    protected function typeTsvector(Fluent $column): string
    {
        return 'tsvector';
    }
}
