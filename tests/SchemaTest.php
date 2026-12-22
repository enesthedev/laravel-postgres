<?php

use Enes\LaravelPostgres\PostgresConnection;
use Enes\LaravelPostgres\Schema\Blueprint;
use Illuminate\Database\Schema\Blueprint as BaseBlueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** @return array<string, mixed> */
function indexNamed(string $table, string $name): array
{
    return collect(Schema::getIndexes($table))->firstWhere('name', strtolower($name)) ?? []; // getIndexes() lowercases names
}

it('serves the pgsql driver', function () {
    expect(DB::connection())->toBeInstanceOf(PostgresConnection::class);
});

it('creates and round-trips every column type', function (string $method, string $type, string $value) {
    Schema::create('places', fn (Blueprint $table) => $table->{$method}('col')->nullable());

    expect(Schema::getColumnType('places', 'col', true))->toBe($type);

    DB::table('places')->insert(['col' => $value]);
    expect(DB::table('places')->whereNotNull('col')->count())->toBe(1);
})->with([
    ['box', 'box', '((1,1),(0,0))'],
    ['character', 'character(255)', 'a'],
    ['circle', 'circle', '<(0,0),1>'],
    ['daterange', 'daterange', '[2026-01-01,2026-02-01)'],
    ['hstore', 'hstore', '"a"=>"1"'],
    ['int4range', 'int4range', '[1,5)'],
    ['int8range', 'int8range', '[1,5)'],
    ['line', 'line', '{1,-1,0}'],
    ['lineSegment', 'lseg', '[(0,0),(1,1)]'],
    ['money', 'money', '12.50'],
    ['netmask', 'cidr', '10.0.0.0/8'],
    ['numrange', 'numrange', '[1.5,2.5)'],
    ['path', 'path', '((0,0),(1,1))'],
    ['point', 'point', '(1,2)'],
    ['polygon', 'polygon', '((0,0),(1,1),(1,0))'],
    ['tsrange', 'tsrange', '[2026-01-01 00:00,2026-01-02 00:00)'],
    ['tstzrange', 'tstzrange', '[2026-01-01 00:00+00,2026-01-02 00:00+00)'],
    ['tsvector', 'tsvector', 'fat cat'],
]);

it('sets the character length', function () {
    Schema::create('places', fn (Blueprint $table) => $table->character('code', 3));

    expect(Schema::getColumnType('places', 'code', true))->toBe('character(3)');
});

it('works with migrations that type-hint the framework blueprint', function () {
    Schema::create('places', fn (BaseBlueprint $table) => $table->hstore('attributes')); // @phpstan-ignore method.notFound

    expect(Schema::getColumnType('places', 'attributes'))->toBe('hstore');
});

it('creates and drops gin and gist indexes', function () {
    Schema::create('places', function (Blueprint $table) {
        $table->jsonb('tags');
        $table->circle('area');
        $table->gin('tags');
        $table->gist(['area'], 'Area-Gist');
    });

    expect(indexNamed('places', 'places_tags_gin'))->toMatchArray(['type' => 'gin', 'columns' => ['tags']])
        ->and(indexNamed('places', 'Area-Gist'))->toMatchArray(['type' => 'gist', 'columns' => ['area']]);

    Schema::table('places', function (Blueprint $table) {
        $table->dropGin(['tags']);
        $table->dropGist('Area-Gist');
    });

    expect(Schema::getIndexes('places'))->toBeEmpty();
});

it('creates indexes from column modifiers next to the framework ones', function () {
    Schema::create('places', function (Blueprint $table) {
        $table->id();
        $table->tsvector('search')->gin();
        $table->daterange('period')->gist('period_idx');
        $table->string('slug')->unique();
        $table->jsonb('meta')->gin()->index('meta_btree');
    });

    expect(indexNamed('places', 'places_search_gin')['type'])->toBe('gin')
        ->and(indexNamed('places', 'period_idx')['type'])->toBe('gist')
        ->and(indexNamed('places', 'places_slug_unique')['unique'])->toBeTrue()
        ->and(indexNamed('places', 'places_meta_gin')['type'])->toBe('gin')
        ->and(indexNamed('places', 'meta_btree')['type'])->toBe('btree');
});

it('drops a modifier index when a changed column turns it off', function () {
    Schema::create('places', fn (Blueprint $table) => $table->jsonb('meta')->gin());
    Schema::table('places', fn (Blueprint $table) => $table->jsonb('meta')->nullable()->gin(false)->change());

    expect(Schema::getIndexes('places'))->toBeEmpty();
});

it('changes a column to a package type', function () {
    Schema::create('places', fn (Blueprint $table) => $table->string('code'));
    Schema::table('places', fn (Blueprint $table) => $table->character('code', 5)->change());

    expect(Schema::getColumnType('places', 'code', true))->toBe('character(5)');
});

it('inherits from a parent table, with a prefix', function () {
    DB::connection()->setTablePrefix('app_');

    Schema::create('places', fn (Blueprint $table) => $table->string('name'));
    Schema::create('cities', function (Blueprint $table) {
        $table->inherits('places');
        $table->integer('population');
    });

    DB::table('cities')->insert(['name' => 'Ankara', 'population' => 5_800_000]);

    expect(DB::table('places')->value('name'))->toBe('Ankara')
        ->and(Schema::getColumnListing('cities'))->toBe(['name', 'population']);
});

it('passes uuid generators through as defaults and quotes everything else', function (string $default) {
    Schema::create('places', function (Blueprint $table) use ($default) {
        $table->uuid('id')->default($default);
        $table->string('label')->default("it's uuid_generate_v4()");
    });

    DB::statement('insert into places default values');

    expect(DB::table('places')->value('id'))->toMatch('/^[0-9a-f-]{36}$/')
        ->and(DB::table('places')->value('label'))->toBe("it's uuid_generate_v4()");
})->with(['uuid_generate_v4()', 'uuid_generate_v1mc()', 'gen_random_uuid()']);

it('keeps a custom blueprint resolver', function () {
    $schema = DB::connection()->getSchemaBuilder();
    $used = false;
    $schema->blueprintResolver(function ($connection, $table, $callback) use (&$used) {
        $used = true;

        return new BaseBlueprint($connection, $table, $callback);
    });
    $schema->create('places', fn (BaseBlueprint $table) => $table->id());

    expect($used)->toBeTrue()->and(Schema::hasTable('places'))->toBeTrue();
});
