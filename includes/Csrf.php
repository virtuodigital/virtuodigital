<?php

declare(strict_types=1);

/**
 * Per-session CSRF token for owner forms.
 */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf" value="' . e(self::token()) . '">';
    }

    public static function verify(): void
    {
        $sent = $_POST['csrf'] ?? '';
        $expected = $_SESSION['csrf'] ?? '';
        if (!is_string($sent) || !is_string($expected) || $expected === '' || !hash_equals($expected, $sent)) {
            http_response_code(403);
            exit('La sesión expiró. Vuelve a cargar la página e inténtalo de nuevo.');
        }
    }
}
