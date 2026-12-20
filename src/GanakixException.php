<?php

declare(strict_types=1);

namespace Ganakix;

/** A reply that is not a success: the HTTP status, and the API's error code and message when it sent them. */
final class GanakixException extends \RuntimeException
{
    public readonly ?string $errorCode;

    public function __construct(
        public readonly int $status,
        public readonly mixed $body,
        public readonly ?string $requestId,
    ) {
        $err = is_array($body) && isset($body['error']) && is_array($body['error']) ? $body['error'] : [];
        $this->errorCode = isset($err['code']) ? (string) $err['code'] : null;
        $msg = $status . ($this->errorCode ? ' ' . $this->errorCode : '') . (isset($err['message']) ? ': ' . $err['message'] : '');
        parent::__construct($msg, $status);
    }
}
