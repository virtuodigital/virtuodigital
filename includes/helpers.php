<?php

declare(strict_types=1);

/**
 * Escape text for HTML output.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Send baseline security headers for HTML and media responses.
 */
function send_security_headers(): void
{
    if (headers_sent()) {
        return;
    }

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Permitted-Cross-Domain-Policies: none');
}

/**
 * Redirect and stop.
 */
function redirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

/**
 * Current request method.
 */
function request_method(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

/**
 * Read a trimmed POST string.
 */
function post_string(string $key, int $max = 2000): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }

    $value = trim($value);
    if (mb_strlen($value) > $max) {
        $value = mb_substr($value, 0, $max);
    }

    return $value;
}

/**
 * Read a positive integer from POST or GET.
 */
function request_id(string $key, string $source = 'post'): ?int
{
    $bag = $source === 'get' ? $_GET : $_POST;
    $raw = $bag[$key] ?? null;
    if (!is_string($raw) && !is_int($raw)) {
        return null;
    }

    if (!preg_match('/^[1-9][0-9]*$/', (string) $raw)) {
        return null;
    }

    return (int) $raw;
}

/**
 * Build a URL-safe slug.
 */
function slugify(string $text): string
{
    $converted = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
    $text = strtolower($converted !== false ? $converted : $text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    $text = trim($text, '-');

    return $text !== '' ? $text : 'categoria';
}

/**
 * Client IP for login throttling. Not used as an identity.
 */
function client_ip(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

    return is_string($ip) && $ip !== '' ? $ip : '0.0.0.0';
}

/**
 * Flash a one-time notice in the session.
 */
function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * @return array{type: string, message: string}|null
 */
function flash_take(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    if (!is_array($flash) || !isset($flash['type'], $flash['message'])) {
        return null;
    }

    return ['type' => (string) $flash['type'], 'message' => (string) $flash['message']];
}

/**
 * Whether the current script is running from the command line.
 */
function is_cli(): bool
{
    return PHP_SAPI === 'cli';
}
