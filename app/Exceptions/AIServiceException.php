<?php

namespace App\Exceptions;

use Exception;

class AIServiceException extends Exception
{
    public static function apiCallFailed(string $message, ?\Throwable $previous = null): self
    {
        return new self("AI service API call failed: {$message}", 0, $previous);
    }

    public static function rateLimitExceeded(): self
    {
        return new self('AI service rate limit exceeded. Please try again later.', 429);
    }

    public static function invalidResponse(): self
    {
        return new self('AI service returned an invalid response.', 500);
    }
}
