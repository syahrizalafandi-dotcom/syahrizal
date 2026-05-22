<?php
namespace Core;

class Csrf
{
    public static function tokenName(): string
    {
        return getenv('CSRF_TOKEN_NAME') ?: '_csrf_token';
    }

    public static function generate(): string
    {
        $token = bin2hex(random_bytes(32));
        $_SESSION[self::tokenName()] = $token;
        return $token;
    }

    public static function verify(?string $token): bool
    {
        $stored = $_SESSION[self::tokenName()] ?? '';

        return is_string($token)
            && is_string($stored)
            && $stored !== ''
            && hash_equals($stored, $token);
    }
}
