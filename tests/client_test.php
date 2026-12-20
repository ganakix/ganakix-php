<?php

// The client against a mock transport: no network, no key. `php tests/client_test.php`.
declare(strict_types=1);

require __DIR__ . '/../autoload.php';

use Ganakix\Client;
use Ganakix\GanakixException;

const KEY = 'test-key-not-real';
$failures = 0;
function check(bool $ok, string $what): void
{
    global $failures;
    if (!$ok) {
        $failures++;
        echo "FAIL: $what\n";
    }
}

function mock(int $status, array $reply, array &$seen): callable
{
    return static function (string $method, string $url, array $headers, ?string $body) use ($status, $reply, &$seen): array {
        $seen[] = compact('method', 'url', 'headers', 'body');
        return [$status, ['X-Request-Id' => 'req-1'], json_encode($reply)];
    };
}

// Posts JSON with the key and returns the envelope.
$seen = [];
$envelope = ['success' => true, 'version' => '1', 'request_id' => 'r', 'timestamp' => 't', 'data' => ['tithi' => 'made-up']];
$c = new Client(KEY, 'https://mock.invalid/v1/', mock(200, $envelope, $seen));
check($c->panchanga(['datetime_utc' => '2000-01-01T00:00:00Z'], 'abc') === $envelope, 'envelope');
check($seen[0]['url'] === 'https://mock.invalid/v1/panchanga', 'url ' . $seen[0]['url']);
check($seen[0]['method'] === 'POST', 'method');
check($seen[0]['headers']['authorization'] === 'Bearer ' . KEY, 'auth');
check($seen[0]['headers']['x-request-id'] === 'abc', 'request id');
check($seen[0]['body'] === '{"datetime_utc":"2000-01-01T00:00:00Z"}', 'body ' . $seen[0]['body']);

// Fills path parameters and leaves out unset query values.
$seen = [];
$c = new Client(KEY, 'https://mock.invalid/v1', mock(200, ['success' => true], $seen));
$c->tarotCardsCardId('major 00/fool');
$c->locationSearch('made-up town', 3);
check($seen[0]['url'] === 'https://mock.invalid/v1/tarot/cards/major%2000%2Ffool', 'path ' . $seen[0]['url']);
check($seen[0]['body'] === null, 'no body on GET');
check($seen[1]['url'] === 'https://mock.invalid/v1/location/search?q=made-up%20town&limit=3', 'query ' . $seen[1]['url']);

// Throws with the API's code and the request id.
$seen = [];
$c = new Client(KEY, transport: mock(422, ['error' => ['code' => 'INVALID_DATE', 'message' => 'bad date']], $seen));
try {
    $c->birthChart([]);
    check(false, 'should throw');
} catch (GanakixException $e) {
    check($e->status === 422 && $e->errorCode === 'INVALID_DATE' && $e->requestId === 'req-1', 'error fields');
    check(!str_contains($e->getMessage(), KEY) && !str_contains(print_r($c, true), KEY), 'key never shown');
}
check(str_starts_with($seen[0]['url'], 'https://api.ganakix.com/v1/birth-chart'), 'default base');
check($seen[0]['body'] === '{}', 'empty body is an object');

// Needs a key.
try {
    new Client('');
    check(false, 'empty key accepted');
} catch (\InvalidArgumentException) {
}

echo $failures === 0 ? "client_test: all checks passed\n" : "client_test: $failures failed\n";
exit($failures === 0 ? 0 : 1);
