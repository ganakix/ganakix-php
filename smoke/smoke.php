<?php
// Live smoke test: one /birth-chart call. Needs GANAKIX_API_KEY;
// GANAKIX_BASE_URL is optional. Never prints the key.
//
//   php smoke/smoke.php

declare(strict_types=1);

require __DIR__ . '/../autoload.php';

use Ganakix\Client;
use Ganakix\GanakixException;

// A made-up chart, not a real person's birth details.
const CHART = [
    'datetime_utc' => '1992-08-14T09:30:00Z',
    'latitude' => 40.7128,
    'longitude' => -74.006,
    'timezone' => 'America/New_York',
];

$key = getenv('GANAKIX_API_KEY');
if ($key === false || $key === '') {
    fwrite(STDERR, "Set GANAKIX_API_KEY (and GANAKIX_BASE_URL for another server).\n");
    exit(2);
}
$base = getenv('GANAKIX_BASE_URL');
$ganakix = ($base === false || $base === '') ? new Client($key) : new Client($key, $base);

try {
    $reply = $ganakix->birthChart(CHART);
} catch (GanakixException $e) {
    echo "failed: status={$e->status} code={$e->errorCode} request_id={$e->requestId}\n";
    exit(1);
} catch (\Throwable $e) {
    echo 'failed: ', get_class($e), ': ', $e->getMessage(), "\n";
    exit(1);
}
$data = $reply['data'] ?? null;
if (($reply['success'] ?? null) !== true || $data === null) {
    echo "failed: the reply has no data\n";
    exit(1);
}
$fields = is_array($data) ? count($data) : 0;
echo "ok: request_id={$reply['request_id']} version={$reply['version']} data fields={$fields}\n";
exit(0);
