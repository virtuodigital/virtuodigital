<?php

declare(strict_types=1);

/**
 * Create private storage, schema, sample content, and owner passwords.
 *
 * Passwords are never stored in the repository. Provide them as environment
 * variables, or let this script generate them and print them once:
 *
 *   JESUS_OWNER_PASSWORD='...' JOEL_OWNER_PASSWORD='...' php bin/setup.php
 *
 * Reset a password later:
 *
 *   php bin/setup.php --reset-password=jesus
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/seed.php';

$reset = null;
foreach (array_slice($argv, 1) as $argument) {
    if (str_starts_with($argument, '--reset-password=')) {
        $reset = substr($argument, strlen('--reset-password='));
    }
}

$storage = storage_dir();
if (!is_dir($storage) && !mkdir($storage, 0700, true) && !is_dir($storage)) {
    fwrite(STDERR, "No se pudo crear el almacenamiento en {$storage}\n");
    exit(1);
}
chmod($storage, 0700);
foreach (['jesus', 'joel'] as $site) {
    $dir = uploads_dir($site);
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
        fwrite(STDERR, "No se pudo crear {$dir}\n");
        exit(1);
    }
}

$db = app_db();
seed_sample_content($db, site_root());

$generated = [];
foreach (['jesus' => 'JESUS_OWNER_PASSWORD', 'joel' => 'JOEL_OWNER_PASSWORD'] as $site => $envName) {
    $auth = new Auth($db, $site);
    $password = getenv($envName);
    $password = is_string($password) ? $password : '';
    $shouldSet = !$auth->hasPassword() || $reset === $site;

    if (!$shouldSet) {
        echo "La contraseña de {$site} ya está configurada.\n";
        continue;
    }

    if ($password === '') {
        $password = bin2hex(random_bytes(6));
        $generated[$site] = $password;
    }

    try {
        $auth->setPassword($password);
    } catch (InvalidArgumentException $exception) {
        fwrite(STDERR, $exception->getMessage() . "\n");
        exit(1);
    }

    echo "Contraseña de {$site} guardada.\n";
}

echo "Datos: " . database_path() . "\n";
echo "Imágenes: " . storage_dir() . "/uploads\n";

if ($generated !== []) {
    echo "\nContraseñas generadas (se muestran una sola vez, no se guardan en el repositorio):\n";
    foreach ($generated as $site => $password) {
        echo "  {$site}: {$password}\n";
    }
}
