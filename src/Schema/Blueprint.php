<?php

namespace Enes\LaravelPostgres\Schema;

use Illuminate\Database\Schema\Blueprint as BaseBlueprint;
use Illuminate\Database\Schema\ColumnDefinition;
use Illuminate\Support\Fluent;
use LogicException;

class Blueprint extends BaseBlueprint
{
    /** The parent table, for PostgreSQL table inheritance. */
    public ?string $inherits = null;

    public function inherits(string $table): void
    {
        if (! $this->creating()) {
            throw new LogicException('inherits() is only supported when creating a table.');
        }

        $this->inherits = $table;
    }

    /**
     * @param  string|list<string>  $columns
     * @return Fluent<string, mixed>
     */
    public function gin(array|string $columns, ?string $name = null): Fluent
    {
        return $this->index($columns, $name ?? $this->createIndexName('gin', (array) $columns), 'gin');
    }

    /**
     * @param  string|list<string>  $columns
     * @return Fluent<string, mixed>
     */
    public function gist(array|string $columns, ?string $name = null): Fluent
    {
        return $this->index($columns, $name ?? $this->createIndexName('gist', (array) $columns), 'gist');
    }

    /**
     * Drop a GIN index by name, or by the columns it was created on.
     *
     * @param  string|list<string>  $index
     * @return Fluent<string, mixed>
     */
    public function dropGin(array|string $index): Fluent
    {
        return $this->dropIndexCommand('dropIndex', 'gin', $index);
    }

    /**
     * Drop a GiST index by name, or by the columns it was created on.
     *
     * @param  string|list<string>  $index
     * @return Fluent<string, mixed>
     */
    public function dropGist(array|string $index): Fluent
    {
        return $this->dropIndexCommand('dropIndex', 'gist', $index);
    }

    public function box(string $column): ColumnDefinition
    {
        return $this->addColumn('box', $column);
    }

    public function character(string $column, int $length = 255): ColumnDefinition
    {
        return $this->addColumn('character', $column, ['length' => $length]);
    }

    public function circle(string $column): ColumnDefinition
    {
        return $this->addColumn('circle', $column);
    }

    public function daterange(string $column): ColumnDefinition
    {
        return $this->addColumn('daterange', $column);
    }

    public function hstore(string $column): ColumnDefinition
    {
        return $this->addColumn('hstore', $column);
    }

    public function int4range(string $column): ColumnDefinition
    {
        return $this->addColumn('int4range', $column);
    }

    public function int8range(string $column): ColumnDefinition
    {
        return $this->addColumn('int8range', $column);
    }

    public function line(string $column): ColumnDefinition
    {
        return $this->addColumn('line', $column);
    }

    public function lineSegment(string $column): ColumnDefinition
    {
        return $this->addColumn('lineSegment', $column);
    }

    public function money(string $column): ColumnDefinition
    {
        return $this->addColumn('money', $column);
    }

    public function netmask(string $column): ColumnDefinition
    {
        return $this->addColumn('netmask', $column);
    }

    public function numrange(string $column): ColumnDefinition
    {
        return $this->addColumn('numrange', $column);
    }

    public function path(string $column): ColumnDefinition
    {
        return $this->addColumn('path', $column);
    }

    public function point(string $column): ColumnDefinition
    {
        return $this->addColumn('point', $column);
    }

    public function polygon(string $column): ColumnDefinition
    {
        return $this->addColumn('polygon', $column);
    }

    public function tsrange(string $column): ColumnDefinition
    {
        return $this->addColumn('tsrange', $column);
    }

    public function tstzrange(string $column): ColumnDefinition
    {
        return $this->addColumn('tstzrange', $column);
    }

    /**
     * Untyped to stay compatible with the method newer Laravel versions ship.
     *
     * @param  string  $column
     * @return ColumnDefinition
     */
    public function tsvector($column)
    {
        return $this->addColumn('tsvector', $column);
    }

    /**
     * Turn the ->gin() and ->gist() column modifiers into index commands.
     *
     * @return void
     */
    protected function addFluentIndexes()
    {
        foreach ($this->columns as $column) {
            foreach (['gin', 'gist'] as $index) {
                $value = $column->get($index);

                if ($value === false && $column->get('change')) {
                    $this->{'drop'.ucfirst($index)}([$column->get('name')]);
                } elseif ($value) {
                    $this->{$index}($column->get('name'), $value === true ? null : $value);
                }

                // Cleared so that compiling the blueprint twice adds the index once.
                $column->offsetSet($index, null);
            }
        }

        parent::addFluentIndexes();
    }
}
