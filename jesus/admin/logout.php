<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';

$auth = new Auth(app_db(), 'jesus');
$auth->startSession();
if (request_method() === 'POST') {
    Csrf::verify();
    $auth->logout();
}
redirect('/jesus/admin/login.php');
