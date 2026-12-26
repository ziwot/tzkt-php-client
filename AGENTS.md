# AGENTS.md

## Project

`ziwot/tzkt-php-client` is a generated OpenAPI PHP client for the TzKT REST API (Tezos indexer). It is a library consumed via Composer, not an application with a runtime entrypoint.

Stack:
- PHP `^8.4`
- Guzzle 7 / PSR-7 HTTP transport
- OpenAPI Generator `7.12.0` with the `php-nextgen` generator
- PHPUnit 13, phplint, php-cs-fixer (dev tooling)
- Root namespace: `Tzkt\`

The API spec is `https://api.tzkt.io/v1/swagger.json` (configured in `config.yaml`).

## Commands

Run these after `composer install`:

- `composer install` — install runtime and dev dependencies.
- `composer test` — runs PHPUnit then phplint (CI uses this).
- `composer phpunit` or `vendor/bin/phpunit` — run PHPUnit.
- `composer phplint` or `vendor/bin/phplint lint` — lint `src/` and `tests/`.
- `make` / `make build` — regenerate the client. Requires `openapi-generator-cli` and standard shell tooling (`sed -i`, `cp`, `rm`); see `Makefile`.
- `vendor/bin/php-cs-fixer fix --dry-run --diff` — check style with `.php-cs-fixer.dist.php` (optional; no composer script).

CI (`.github/workflows/main.yml`) runs on pushes to `main` and pull requests, on PHP 8.4 and 8.5, with `composer update` followed by `composer test`.

## Layout

- `src/Api/` — generated API classes (`AccountsApi`, `OperationsApi`, etc.).
- `src/Model/` — generated models and parameter/filter models.
- `src/ApiException.php`, `src/Configuration.php`, `src/HeaderSelector.php`, `src/ObjectSerializer.php` — generated runtime/support classes.
- `src/_bootstrap.php` — hand-written Composer `files` autoload shim; requires `src/client.php`.
- `src/client.php` — hand-written `Tzkt\get_client(array $options = []): GuzzleHttp\Client`, attaches the query-normalizing Guzzle middleware.
- `src/QueryNormalizer.php` — hand-written query rewriter from filter-model JSON to TzKT dotted syntax.
- `src/Model/` and `src/Api/` contain generated code; do not hand-edit them.
- `tests/QueryNormalizerTest.php` — hand-written unit/integration tests.
- `docs/`, `TZKT.md` — generated API documentation.
- `config.yaml`, `openapitools.json` — OpenAPI Generator configuration (`php-nextgen`, generator version `7.12.0`).
- `Makefile`, `.openapi-generator-ignore` — regeneration workflow and ignore rules for hand-written files.
- `README.md` — hand-written usage guide.
- `phpunit.xml.dist`, `.phplint.yml`, `.php-cs-fixer.dist.php` — tool configuration.
- `.github/workflows/main.yml` — CI workflow.
- `.github/workflows/release.yml` — creates a GitHub Release with generated notes on `v*` tag pushes.

## Conventions and gotchas

- **Generated files are disposable.** Change generator config or hand-written files, then run `make build`; `make build` deletes/recreates `src/Api`, `src/Model`, `docs`, `src/ApiException.php`, `src/Configuration.php`, `src/HeaderSelector.php`, and `src/ObjectSerializer.php`.
- **Preserve hand-written files.** `.openapi-generator-ignore` protects `composer.json`, `.gitignore`, `phpunit.xml.dist`, `.phplint.yml`, `.travis.yml`, `src/_bootstrap.php`, `src/client.php`, `src/QueryNormalizer.php`, and `tests/QueryNormalizerTest.php`. `Makefile` also backs up/restores `README.md` around generation.
- **Query syntax is TzKT-specific.** Generated filter parameter models serialize to JSON; `QueryNormalizer` converts them to dotted parameters and comma-joined lists, e.g. `{"in":[12,14,52]}` -> `id.in=12,14,52`, `{"fields":["id","balance"]}` -> `select.fields=id,balance`. Preserve this behavior when editing `src/client.php` or `src/QueryNormalizer.php` and keep `tests/QueryNormalizerTest.php` passing.
- **`make build` intentionally deletes generated tests.** The generator is invoked with `--global-property apiTests=false,modelTests=false` and the recipe removes `tests/Api` and `tests/Model`; only hand-written tests remain.
- **`OperationError` post-processing is required.** The Makefile rewrites slash-containing enum constant names in `src/Model/OperationError.php` with `sed -i` after generation.
- **Guzzle stays on 7.x.** Generated API classes call `GuzzleHttp\Utils::jsonEncode()`, which was removed in Guzzle 8; use the latest 7.x line.
- **phplint 9.8 cache config.** `.phplint.yml` sets `no-cache: false` with `cache-adapter: never` (phplint 9.8.4's `no-cache: true` path throws in its cache adapter).
- **`composer.lock` is tracked.** Dependencies were resolved with the current PHP `^8.4` / PHPUnit 13 toolchain; CI uses `composer update` on the tested PHP matrix.
- **Style:** PSR-12 as configured in `.php-cs-fixer.dist.php`; hand-written files use `declare(strict_types=1)`. Tests live in `tests/` under `Tzkt\Test\`.
- **No generated test placeholders are kept.** Add focused tests under `tests/` and update `phpunit.xml.dist` only if needed (it currently scans `./tests`).
- **Build artifacts:** `build/` (including `build/README.md` backup and `build/phplint.cache`), `vendor/`, `.php-cs-fixer.cache`, and `.phpunit.cache` are ignored/local-only.
- **Regeneration uses the live spec URL** in `config.yaml`; a `make build` may pull newer TzKT API changes and produce large diffs.

## Do not edit directly

- `src/Api/**`, `src/Model/**`
- `src/ApiException.php`, `src/Configuration.php`, `src/HeaderSelector.php`, `src/ObjectSerializer.php`
- `docs/**`, `TZKT.md`
- `vendor/**`, `build/**`, `.php-cs-fixer.cache`, `.phpunit.cache`
- `.openapi-generator/FILES` (regenerated manifest)

Edit the generator configuration/`Makefile` or the hand-written files listed above instead.
