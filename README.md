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

Laravel Postgres extends Laravel's `pgsql` driver with a schema builder that knows more PostgreSQL data types, such as `hstore`, `uuid`, `jsonb`, ranges and geometric types. It builds on the work of the Bosnadev team and Breki Tomasson. Their package is no longer maintained, so this one was made compatible with newer Laravel versions.

## Features

- **Extra column types** on the migration blueprint: `hstore`, `money`, `tsvector`, `character`, ranges and geometric types (full list below).
- **GIN and GiST indexes** through `gin()` and `gist()`, also as fluent column modifiers (`->gin()`, `->gist()`).
- **Table inheritance** with `$table->inherits('parent')`, which adds `INHERITS ("parent")` to `CREATE TABLE`.
- **UUID defaults** like `uuid_generate_v4()` are passed to PostgreSQL as written.
- **`UUIDTrait`** for Eloquent models that fills a UUID v4 primary key on create.

## Requirements

| Dependency | Version |
|---|---|
| PHP | ^8.2, with `ext-pdo` |
| Laravel (`illuminate/database`) | 10.x |
| `doctrine/dbal` | 3.9 |
| PostgreSQL | Any version with the types you use (`hstore` needs the `hstore` extension) |

## Installation

```bash
composer require enesthedev/laravel-postgres
```

The service provider and the `LaravelPostgres` facade alias are registered through Laravel package discovery.

## Usage

### Column types

```php
use Illuminate\Support\Facades\Schema;

Schema::create('places', function ($table) {
    $table->uuid('id')->primary();
    $table->hstore('attributes');
    $table->jsonb('meta');
    $table->money('price');
    $table->daterange('open_period');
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
| `tsrange($column)` | `tsrange` |
| `tstzrange($column)` | `tstzrange` |
| `tsvector($column)` | `tsvector` |

### Indexes

```php
$table->gin('tags');
$table->gist(['area'], 'places_area_gist');
```

### Table inheritance

```php
Schema::create('cities', function ($table) {
    $table->inherits('places');
    $table->integer('population');
});
```

### UUID primary keys

Use the trait on a model with a non-incrementing key. It sets a UUID v4 on create when the key is empty, and throws a `RuntimeException` if `$incrementing` is not `false`.

```php
use Enes\LaravelPostgres\Traits\UUIDTrait;
use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    use UUIDTrait;

    public $incrementing = false;

    protected $keyType = 'string';
}
```

## Development

Code style uses [Laravel Pint](https://github.com/laravel/pint):

```bash
composer install
composer format
```

## Credits

- [Enes Bayraktar](https://github.com/enesthedev)
- The Bosnadev team and Breki Tomasson, authors of the original package

## License

The MIT License (MIT). See [LICENSE.md](LICENSE.md).
