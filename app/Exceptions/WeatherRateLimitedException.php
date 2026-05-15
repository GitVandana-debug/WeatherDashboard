<?php

namespace App\Exceptions;

class WeatherRateLimitedException extends WeatherApiException
{
    /**
     * @param string $message User-facing message.
     * @param int $retryAfterSeconds Retry delay recommended by upstream (if known).
     * @param int $statusCode Upstream HTTP status code (usually 429).
     */
    public function __construct(
        string $message,
        public readonly int $retryAfterSeconds = 0,
        int $statusCode = 429
    ) {
        parent::__construct($message, $statusCode);
    }
}

