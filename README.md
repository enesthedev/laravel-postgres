<p align="center">
  <img src=".github/assets/logo.svg" alt="Laravel Postgres logo" width="160">
</p>

<h1 align="center">Laravel Postgres</h1>

<p align="center">
  Extra PostgreSQL column types, indexes and table inheritance for Laravel migrations.
</p>

<p align="center">
  <a href="#requirements">Requirements</a> ·
  <a href="#installation">Installation</a> ·
  <a href="#usage">Usage</a> ·
  <a href="#development">Development</a> ·
  <a href="#credits">Credits</a> ·
  <a href="#license">License</a>
</p>

Laravel Postgres extends Laravel's `pgsql` driver with a schema builder that knows more PostgreSQL column types, such as `hstore`, `money`, `cidr`, ranges and geometric types. It builds on the work of the Bosnadev team and Breki Tomasson, whose package is no longer maintained.

## Features

- **Extra column types** on the migration blueprint: `hstore`, `money`, `cidr`, ranges and geometric types (full list below).
- **GIN and GiST indexes** through `gin()` and `gist()`, also as column modifiers (`->gin()`, `->gist()`).
- **Table inheritance** with `$table->inherits('parent')`.
- **UUID generator defaults** such as `uuid_generate_v4()` and `gen_random_uuid()` are passed to PostgreSQL as written.

## Requirements

| Dependency | Version |
|---|---|
| PHP | 8.3 or newer, with `pdo_pgsql` |
| Laravel | 12 or 13 |
| PostgreSQL | Any version your Laravel version supports |

`hstore` columns need `create extension hstore`, and `uuid_generate_v4()` needs `create extension "uuid-ossp"`. `gen_random_uuid()` needs PostgreSQL 13, `uuidv7()` needs PostgreSQL 18.

## Installation

```bash
composer require enesthedev/laravel-postgres
```

The service provider is discovered automatically and applies to every connection that uses the `pgsql` driver. There is nothing to configure. It cannot be combined with another package that replaces the `pgsql` connection: the one registered last wins. If your app sets its own blueprint (`Schema::blueprintResolver()` or a container binding), it must extend `Enes\LaravelPostgres\Schema\Blueprint`.

## Usage

Type-hint the package's `Blueprint` in migrations so your editor knows the extra methods. Laravel's own `Illuminate\Database\Schema\Blueprint` type-hint works too.

### Column types

```php
use Enes\LaravelPostgres\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

Schema::create('places', function (Blueprint $table) {
    $table->uuid('id')->primary()->default('gen_random_uuid()');
    $table->hstore('attributes');
    $table->money('price');
    $table->daterange('open_period')->gist();
    $table->circle('area');
    $table->tsvector('search')->gin();
});
```

| Blueprint method | PostgreSQL type |
|---|---|
| `box($column)` | `box` |
| `character($column, $length = 255)` | `character(n)` |
| `circle($column)` | `circle` |
| `daterange($column)` | `daterange` |
| `hstore($column)` | `hstore` |
| `int4range($column)` | `int4range` |
| `int8range($column)` | `int8range` |
| `line($column)` | `line` |
| `lineSegment($column)` | `lseg` |
| `money($column)` | `money` |
| `netmask($column)` | `cidr` |
| `numrange($column)` | `numrange` |
| `path($column)` | `path` |
| `point($column)` | `point` |
| `polygon($column)` | `polygon` |
| `tsrange($column)` | `tsrange` |
| `tstzrange($column)` | `tstzrange` |
| `tsvector($column)` | `tsvector` |

UUID generator calls (`uuid_generate_v*()`, `gen_random_uuid()`, `uuidv4()`, `uuidv7()`) work as string defaults. Use `DB::raw()` for any other SQL expression.

PostgreSQL cannot cast every type automatically. When you change an existing column, say how to convert it:

```php
$table->money('amount')->using('amount::money')->change();
```

### Indexes

```php
$table->gin('tags');                         // places_tags_gin
$table->gist(['area'], 'places_area_gist');

$table->dropGin(['tags']);                   // by column
$table->dropGist('places_area_gist');        // by name
```

For an operator class or an expression, pass `DB::raw()` and name the index yourself:

```php
$table->gin([DB::raw('name gin_trgm_ops')], 'places_name_trgm');  // needs the pg_trgm extension
```

### Table inheritance

```php
Schema::create('cities', function (Blueprint $table) {
    $table->inherits('places');
    $table->integer('population');
});
```

`inherits()` works in `Schema::create()` only. The connection's table prefix is applied to the parent table. PostgreSQL does not inherit indexes, primary keys or foreign keys, so declare them on the child table as well.

### UUID primary keys in Eloquent

Use Laravel's own `HasUuids` (ordered) or `HasVersion4Uuids` trait on the model.

## Upgrading from 1.x

In 1.x the service provider returned before it registered the driver, so none of the features took effect. 2.0 is the first version where they work.

- PHP 8.3 and Laravel 12 are the minimum.
- `UUIDTrait` is removed. Use Laravel's `HasVersion4Uuids`.
- The empty `LaravelPostgres` class and facade are removed.
- `doctrine/dbal`, `ramsey/uuid` and `spatie/laravel-package-tools` are no longer installed by this package. Require them yourself if your app uses them.

## Development

The tests need a PostgreSQL server with an empty `laravel_postgres_test` database. **They drop every table in it.** Override the connection with `DB_HOST`, `DB_PORT`, `DB_USERNAME` and `DB_PASSWORD`.

```bash
composer install
composer test
composer analyse
composer format
```

## Credits

- [Enes Bayraktar](https://github.com/enesthedev)
- The Bosnadev team and Breki Tomasson, authors of the original package

## License

The MIT License (MIT). See [LICENSE.md](LICENSE.md).
