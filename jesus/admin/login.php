<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';

send_security_headers();
header('Content-Type: text/html; charset=UTF-8');

if (!app_ready()) {
    http_response_code(503);
    echo 'El panel aún no está preparado. Ejecuta php bin/setup.php.';
    exit;
}

$auth = new Auth(app_db(), 'jesus');
$auth->startSession();

if ($auth->check()) {
    redirect('/jesus/admin/');
}

$error = '';
if (request_method() === 'POST') {
    Csrf::verify();
    if (!$auth->hasPassword()) {
        $error = 'Todavía no hay una contraseña. Ejecuta la instalación.';
    } elseif ($auth->tooManyAttempts()) {
        $error = 'Demasiados intentos. Espera unos minutos.';
    } elseif ($auth->attempt(post_string('password', 200))) {
        redirect('/jesus/admin/');
    } else {
        $error = 'No se pudo entrar. Revisa la contraseña.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar · Jesús</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="login-wrap">
    <main class="login-card">
        <h1>Panel de Jesús</h1>
        <p>Acceso solo para el dueño de esta página.</p>
        <?php if ($error !== ''): ?><p class="flash bad"><?= e($error) ?></p><?php endif; ?>
        <form method="post">
            <?= Csrf::field() ?>
            <label for="password">Contraseña</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <p><button type="submit">Entrar</button></p>
        </form>
        <p><a href="/jesus/">Volver al portafolio</a></p>
    </main>
</body>
</html>
