# Changelog

All notable changes to `laravel-postgres` will be documented in this file.

## 2.0.0 - 2026-12-22

The first version whose features take effect: in 1.x the service provider returned before it registered the driver. See "Upgrading from 1.x" in the README.

### Changed

- PHP 8.3+ and Laravel 12 or 13.
- The driver is registered through Laravel's `Connection::resolverFor()` instead of replacing the `db` and `db.factory` bindings.
- `gin()` and `gist()` use Laravel's own index command, so index names are quoted.
- The parent table of `inherits()` gets the connection's table prefix.
- Classes moved: `Enes\LaravelPostgres\PostgresConnection` and `Enes\LaravelPostgres\Schema\PostgresGrammar`.

### Added

- `point()` and `polygon()` column types.
- `dropGin()` and `dropGist()`.
- `gen_random_uuid()`, `uuidv4()` and `uuidv7()` defaults are passed to PostgreSQL as written, like `uuid_generate_v*()`.
- Tests against a real PostgreSQL server, on PHP 8.3, 8.4 and 8.5 with Laravel 12 and 13. PHPStan at level 8.

### Fixed

- The service provider never registered the driver, and the connection referenced classes that did not exist.
- Only complete UUID generator calls are passed through as defaults. Anything else that starts with `uuid_generate_v` is quoted.
- A column with `->gin()` or `->gist()` can carry another index modifier too.

### Removed

- `UUIDTrait`, which failed when its model booted. Use Laravel's `HasVersion4Uuids`.
- The empty `LaravelPostgres` class and facade.
- The `doctrine/dbal`, `ramsey/uuid` and `spatie/laravel-package-tools` dependencies.
