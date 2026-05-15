<?php

namespace App\Exceptions;

use RuntimeException;

class WeatherApiException extends RuntimeException
{
    /**
     * @param string $message User-facing message.
     * @param int $statusCode Upstream HTTP status code (if known).
     */
    public function __construct(
        string $message,
        public readonly int $statusCode = 0
    ) {
        parent::__construct($message);
    }
}

