# ganakix (PHP)

A thin client for the Ganakix astrology API: one method per route. PHP 8.1+
with the curl and json extensions; nothing else.

> Preview release, version 0.1.0.

## Install

From Packagist ([ganakix/ganakix](https://packagist.org/packages/ganakix/ganakix)):

```sh
composer require ganakix/ganakix
```

Or from GitHub:

```sh
composer config repositories.ganakix vcs https://github.com/ganakix/ganakix-php
composer require ganakix/ganakix:dev-main
```

## Quickstart

```php
<?php
require 'vendor/autoload.php'; // or require 'autoload.php' without Composer

use Ganakix\Client;
use Ganakix\GanakixException;

$ganakix = new Client(getenv('GANAKIX_API_KEY'));

try {
    $reply = $ganakix->panchanga([
        'datetime_utc' => '2024-06-15T04:00:00Z',
        'latitude' => 51.5074,
        'longitude' => -0.1278,
        'timezone' => 'Europe/London',
    ]);
    print_r($reply['data']);
} catch (GanakixException $e) {
    echo $e->status, ' ', $e->errorCode, ' ', $e->requestId, PHP_EOL;
}
```

POST routes take the request body as an array; GET routes take their path and
query parameters as arguments. Every method takes `$requestId` last. The
constructor takes `$baseUrl`, a `$transport` callable (for tests or another
HTTP library) and `$timeout` in seconds.

## Live smoke test

One live `/birth-chart` call with a made-up chart, to check a key and a server. It needs `GANAKIX_API_KEY`; `GANAKIX_BASE_URL` is optional (the default is `https://api.ganakix.com/v1`). It prints the request id and exits 0 on success, 1 on an error reply, 2 without a key. It never prints the key.

```sh
GANAKIX_API_KEY=... php smoke/smoke.php
```

## Develop

```sh
php tests/client_test.php
```
