<?php

declare(strict_types=1);

/**
 * Router for the PHP built-in server.
 *
 *   php -S 127.0.0.1:8080 router.php
 *
 * The live homepage is not part of this repository. This router serves a local
 * preview at / and leaves /jesus and /joel to their own folders.
 */

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = is_string($uri) ? rawurldecode($uri) : '/';

$blocked = ['/includes', '/storage', '/bin', '/db', '/tests', '/seed', '/ur/partials'];
foreach ($blocked as $prefix) {
    if ($uri === $prefix || str_starts_with($uri, $prefix . '/')) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Acceso denegado';
        return true;
    }
}

if ($uri === '/' || $uri === '') {
    header('Content-Type: text/html; charset=UTF-8');
    readfile(__DIR__ . '/templates/local-preview.html');
    return true;
}

if (preg_match('#^/(jesus|joel)/media/([1-9][0-9]*)$#', $uri, $matches) === 1) {
    $_GET['id'] = $matches[2];
    require __DIR__ . '/' . $matches[1] . '/media.php';
    return true;
}

$path = __DIR__ . $uri;
if (is_dir($path)) {
    $index = rtrim($path, '/') . '/index.php';
    if (is_file($index)) {
        require $index;
        return true;
    }
}

if (is_file($path)) {
    return false;
}

http_response_code(404);
header('Content-Type: text/plain; charset=UTF-8');
echo 'No encontrado';
return true;
