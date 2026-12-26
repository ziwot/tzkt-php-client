# tzkt-php-client

![tests](https://github.com/ziwot/tzkt-php-client/workflows/tests/badge.svg)
[![Latest Stable Version](https://poser.pugx.org/ziwot/tzkt-php-client/v)](https://packagist.org/packages/ziwot/tzkt-php-client)
[![Total Downloads](https://poser.pugx.org/ziwot/tzkt-php-client/downloads)](https://packagist.org/packages/ziwot/tzkt-php-client)
[![Latest Unstable Version](https://poser.pugx.org/ziwot/tzkt-php-client/v/unstable)](https://packagist.org/packages/ziwot/tzkt-php-client)
[![License](https://poser.pugx.org/ziwot/tzkt-php-client/license)](https://packagist.org/packages/ziwot/tzkt-php-client)
[![PHP Version Require](https://poser.pugx.org/ziwot/tzkt-php-client/require/php)](https://packagist.org/packages/ziwot/tzkt-php-client)

Generated OpenAPI client for the [TzKT](https://tzkt.io) REST API (Tezos indexer).

## Requirements

- PHP `^8.4`
- Extensions: `curl`, `json`, `mbstring`

## Installation

```bash
composer require ziwot/tzkt-php-client
```

## Usage

```php
require 'vendor/autoload.php';

$protocols = new \Tzkt\Api\ProtocolsApi(\Tzkt\get_client());
$protocol = $protocols->protocolsGetCurrent();

echo $protocol->getHash(), PHP_EOL;
// "PtTALLiNtPec7mE7yY4m3k26J8Qukef3E3ehzhfXgFZKGtDdAXu"
```

Enable client debug mode by passing a configuration object:

```php
$config = (new \Tzkt\Configuration())->setDebug(true);
$protocols = new \Tzkt\Api\ProtocolsApi(\Tzkt\get_client(), $config);
```

Request failures throw `\Tzkt\ApiException`. Generated `*Async` methods are also available and return Guzzle promises.

See [OpenAPI generated docs](./TZKT.md) for the full endpoint and model reference.

### Filtering and selection

Filter models are automatically rewritten to TzKT's dotted query syntax, including comma-separated list values:

```php
$accounts = new \Tzkt\Api\AccountsApi(\Tzkt\get_client());

$list = $accounts->accountsGet(
    id: new \Tzkt\Model\AccountsGetIdParameter(['in' => [12, 14, 52]]),
    select: new \Tzkt\Model\AccountsGetSelectParameter(['fields' => ['address', 'balance']]),
);
// Sends: ?id.in=12,14,52&select.fields=address,balance&...
```

### TzKT Pro

Pass Guzzle client options through `get_client()` to configure headers, authentication, timeouts, or proxy/TLS settings:

```php
$client = \Tzkt\get_client(['headers' => ['apikey' => 'your-key']]);
$api = new \Tzkt\Api\ProtocolsApi($client);
```

To use another network, set the host on the configuration:

```php
$config = (new \Tzkt\Configuration())->setHost('https://api.ghostnet.tzkt.io');
$api = new \Tzkt\Api\ProtocolsApi(\Tzkt\get_client(), $config);
```

### TzKT API terms

Free-tier use requires attribution ("Powered by TzKT API", "Built with TzKT API", or "Data provided by TzKT API") with a direct link to [tzkt.io](https://tzkt.io). See [tzkt.io/api](https://tzkt.io/api) for tier differences and rate limits.

## Development

```bash
composer install
```

Run tests and linter:

```bash
composer test
```

Individual commands: `composer phpunit`, `composer phplint`, and `vendor/bin/php-cs-fixer fix --dry-run --diff`.

Regenerate the client:

```bash
make
```

This requires `openapi-generator-cli` (version `7.12.0` pinned in `openapitools.json`; it needs a Java runtime) and standard Unix tools (`sed -i`, `cp`, `rm`). The build downloads the live spec from `config.yaml`, regenerates `src/`, `docs/`, and `TZKT.md`, and preserves hand-written files via `.openapi-generator-ignore` and the Makefile. Upstream API updates may introduce breaking changes.

## License

MIT — see [LICENSE](./LICENSE).
