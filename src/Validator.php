<?php

namespace MeetTheBlock;

/**
 * Validator class for user input validation
 */
class Validator
{
    /**
     * Validate that a string is not empty
     *
     * @param string|null $value The value to validate
     * @return bool True if valid, false otherwise
     */
    public static function isNotEmpty(?string $value): bool
    {
        return $value !== null && trim($value) !== '';
    }

    /**
     * Validate a name (only letters, spaces, hyphens, apostrophes)
     *
     * @param string|null $name The name to validate
     * @return bool True if valid, false otherwise
     */
    public static function isValidName(?string $name): bool
    {
        if (!self::isNotEmpty($name)) {
            return false;
        }

        // Allow letters (with accents), spaces, hyphens, and apostrophes
        return preg_match("/^[a-zA-ZÀ-ÿ\s'-]+$/u", $name) === 1;
    }

    /**
     * Validate a US address format
     *
     * @param string|null $address The address to validate
     * @return bool True if valid, false otherwise
     */
    public static function isValidAddress(?string $address): bool
    {
        if (!self::isNotEmpty($address)) {
            return false;
        }

        // Basic check: should contain numbers and letters
        // More sophisticated validation could be added
        return preg_match('/\d/', $address) && preg_match('/[a-zA-Z]/', $address);
    }

    /**
     * Sanitize user input by removing potentially harmful characters
     *
     * @param string|null $input The input to sanitize
     * @return string The sanitized input
     */
    public static function sanitize(?string $input): string
    {
        if ($input === null) {
            return '';
        }

        // Remove HTML tags and encode special characters
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }
}
