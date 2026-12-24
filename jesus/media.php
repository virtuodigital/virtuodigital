<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

$id = request_id('id', 'get');
if ($id === null || !app_ready()) {
    http_response_code(404);
    exit('Imagen no encontrada');
}

$auth = new Auth(app_db(), 'jesus');
$auth->startSession();

$media = new Media(app_db(), new ImageProcessor(uploads_dir('jesus')), 'jesus');
$media->serve($id, isset($_GET['thumb']), $auth->check());
