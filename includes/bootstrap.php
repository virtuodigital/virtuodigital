<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Csrf.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/ImageProcessor.php';
require_once __DIR__ . '/Media.php';
require_once __DIR__ . '/SiteData.php';

/**
 * Absolute path to the site root (folder that contains jesus/ and joel/).
 */
function site_root(): string
{
    return dirname(__DIR__);
}

/**
 * Resolve the private data directory. Prefer a folder outside the web root.
 */
function storage_dir(): string
{
    $local = site_root() . '/includes/config.local.php';
    if (is_file($local)) {
        $config = require $local;
        if (is_array($config) && isset($config['storage']) && is_string($config['storage']) && $config['storage'] !== '') {
            return rtrim($config['storage'], '/');
        }
    }

    $env = getenv('VIRTUODIGITAL_STORAGE');
    if (is_string($env) && $env !== '') {
        return rtrim($env, '/');
    }

    $marker = site_root() . '/storage/.use-local';
    if (is_file($marker)) {
        return site_root() . '/storage';
    }

    $sibling = dirname(site_root()) . '/virtuodigital-data';
    if (is_dir($sibling)) {
        return $sibling;
    }

    return site_root() . '/storage';
}

function database_path(): string
{
    return storage_dir() . '/virtuodigital.sqlite';
}

function uploads_dir(string $site): string
{
    return storage_dir() . '/uploads/' . $site;
}

/**
 * Open the shared database, creating schema when the file is new.
 */
function app_db(): Database
{
    static $db = null;
    if ($db instanceof Database) {
        return $db;
    }

    $dir = storage_dir();
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
        throw new RuntimeException('No se pudo preparar el almacenamiento.');
    }
    chmod($dir, 0700);

    $db = Database::connect(database_path());
    $db->migrate(site_root() . '/db/schema.sql');

    return $db;
}

function app_ready(): bool
{
    return is_file(database_path());
}
