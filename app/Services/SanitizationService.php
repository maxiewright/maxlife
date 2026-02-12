<?php

namespace App\Services;

use Illuminate\Support\Str;

class SanitizationService
{
    /**
     * Sanitize user input string to prevent XSS attacks.
     */
    public function sanitizeString(string $input): string
    {
        // Remove null bytes
        $input = str_replace("\0", '', $input);

        // Strip HTML tags but preserve basic formatting if needed
        // For AI chat, we want to allow some basic formatting but sanitize dangerous content
        $input = strip_tags($input);

        // Trim whitespace
        $input = trim($input);

        // Remove control characters except newlines and tabs
        $input = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $input);

        return $input;
    }

    /**
     * Sanitize text for display (more permissive, allows some HTML).
     */
    public function sanitizeForDisplay(string $input): string
    {
        // Remove null bytes
        $input = str_replace("\0", '', $input);

        // Allow only safe HTML tags (if needed in future)
        // For now, strip all HTML
        $input = strip_tags($input);

        // Trim whitespace
        $input = trim($input);

        return $input;
    }

    /**
     * Sanitize filename for file uploads.
     */
    public function sanitizeFilename(string $filename): string
    {
        // Remove path components
        $filename = basename($filename);

        // Remove null bytes
        $filename = str_replace("\0", '', $filename);

        // Remove dangerous characters
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);

        // Limit length
        $filename = Str::limit($filename, 255, '');

        return $filename;
    }

    /**
     * Validate and sanitize email address.
     */
    public function sanitizeEmail(string $email): string
    {
        $email = trim($email);
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);

        return $email;
    }
}
