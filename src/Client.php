<?php

declare(strict_types=1);

namespace Ganakix;

/**
 * The Ganakix API client: one method per route (see Operations.php).
 *
 * The HTTP call behind every method puts the key in the Authorization header,
 * sends and reads JSON, and throws GanakixException for any reply that is not
 * a success. No retry, no cache, no dependency beyond the curl extension;
 * pass your own transport callable for tests or another HTTP library.
 *
 *     $ganakix = new \Ganakix\Client(getenv('GANAKIX_API_KEY'));
 *     $reply = $ganakix->panchanga(['datetime_utc' => '...', 'latitude' => 0, 'longitude' => 0]);
 */
final class Client extends Operations
{
    public const DEFAULT_BASE_URL = 'https://api.ganakix.com/v1';
    public const VERSION = '0.1.0';

    /** @var callable(string,string,array<string,string>,?string):array{0:int,1:array<string,string>,2:string} */
    private $transport;

    public function __construct(
        private readonly string $apiKey,
        private readonly string $baseUrl = self::DEFAULT_BASE_URL,
        ?callable $transport = null,
        private readonly int $timeout = 30,
    ) {
        if ($apiKey === '') {
            throw new \InvalidArgumentException('apiKey is required');
        }
        $this->transport = $transport ?? [$this, 'curlTransport'];
    }

    /** Never shows the key. */
    public function __debugInfo(): array
    {
        return ['baseUrl' => $this->baseUrl];
    }

    /**
     * @param array<string,string> $pathParams
     * @param array<string,mixed> $query
     */
    public static function buildUrl(string $baseUrl, string $path, array $pathParams = [], array $query = []): string
    {
        $filled = preg_replace_callback('/\{(\w+)\}/', static function (array $m) use ($pathParams): string {
            $v = $pathParams[$m[1]] ?? '';
            if ($v === '') {
                throw new \InvalidArgumentException("missing path parameter {$m[1]}");
            }
            return rawurlencode($v);
        }, $path);
        $pairs = [];
        foreach ($query as $k => $v) {
            if ($v === null) {
                continue;
            }
            $pairs[] = rawurlencode((string) $k) . '=' . rawurlencode(is_bool($v) ? ($v ? 'true' : 'false') : (string) $v);
        }
        return rtrim($baseUrl, '/') . $filled . ($pairs ? '?' . implode('&', $pairs) : '');
    }

    protected function call(string $method, string $path, array $pathParams, array $query, ?array $body, ?string $requestId): array
    {
        $headers = [
            'authorization' => 'Bearer ' . $this->apiKey,
            'accept' => 'application/json',
            'user-agent' => 'ganakix-php/' . self::VERSION,
        ];
        $json = null;
        if ($body !== null) {
            $headers['content-type'] = 'application/json';
            $json = json_encode($body === [] ? new \stdClass() : $body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }
        if ($requestId !== null && $requestId !== '') {
            $headers['x-request-id'] = $requestId;
        }
        [$status, $resHeaders, $raw] = ($this->transport)($method, self::buildUrl($this->baseUrl, $path, $pathParams, $query), $headers, $json);
        $parsed = $raw === '' ? null : json_decode($raw, true);
        if ($raw !== '' && $parsed === null && json_last_error() !== JSON_ERROR_NONE) {
            $parsed = $raw;
        }
        if ($status < 200 || $status > 299) {
            $lower = array_change_key_case($resHeaders, CASE_LOWER);
            throw new GanakixException($status, $parsed, $lower['x-request-id'] ?? null);
        }
        return is_array($parsed) ? $parsed : [];
    }

    /** @return array{0:int,1:array<string,string>,2:string} */
    private function curlTransport(string $method, string $url, array $headers, ?string $body): array
    {
        $ch = curl_init($url);
        $lines = [];
        foreach ($headers as $k => $v) {
            $lines[] = "$k: $v";
        }
        $resHeaders = [];
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $lines,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HEADERFUNCTION => static function ($ch, string $line) use (&$resHeaders): int {
                $parts = explode(':', $line, 2);
                if (count($parts) === 2) {
                    $resHeaders[strtolower(trim($parts[0]))] = trim($parts[1]);
                }
                return strlen($line);
            },
        ]);
        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }
        $raw = curl_exec($ch);
        if ($raw === false) {
            $err = curl_error($ch);
            curl_close($ch);
            throw new \RuntimeException('ganakix: ' . $err);
        }
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        return [$status, $resHeaders, (string) $raw];
    }
}
