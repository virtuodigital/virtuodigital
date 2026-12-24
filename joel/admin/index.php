<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';

send_security_headers();

if (!app_ready()) {
    http_response_code(503);
    exit('El panel aún no está preparado.');
}

$db = app_db();
$auth = new Auth($db, 'joel');
$auth->startSession();
$auth->requireOwner();
$data = new SiteData($db);
$images = new ImageProcessor(uploads_dir('joel'));

$settingFields = [
    'hero_kicker' => 'Antetítulo',
    'hero_title' => 'Nombre',
    'hero_role' => 'Oficio',
    'hero_intro' => 'Introducción',
    'about_title' => 'Título de presentación',
    'about_body' => 'Presentación',
    'experience_intro' => 'Introducción de experiencia',
    'contact_label' => 'Título de contacto',
    'contact_value' => 'Texto de contacto',
    'footer_note' => 'Nota al pie',
    'stats_height' => 'Estatura',
    'stats_eyes' => 'Ojos',
    'stats_hair' => 'Cabello',
    'stats_base' => 'Base',
];

$kinds = [
    'teatro' => 'Teatro',
    'cine' => 'Cine',
    'television' => 'Televisión',
    'comercial' => 'Comercial',
    'pasarela' => 'Pasarela',
    'formacion' => 'Formación',
];

if (request_method() === 'POST') {
    Csrf::verify();
    $action = post_string('action', 40);

    try {
        $message = match ($action) {
            'save_settings' => joel_save_settings($data, $settingFields),
            'create_shoot' => joel_create_shoot($db, $data),
            'update_shoot' => joel_update_shoot($db),
            'delete_shoot' => joel_delete_shoot($db),
            'move_shoot' => joel_move($data, 'joel_shoots'),
            'upload_photo' => joel_upload_photo($db, $data, $images),
            'update_photo' => joel_update_photo($db),
            'delete_photo' => joel_delete_photo($db, $images),
            'move_photo' => joel_move($data, 'joel_photos'),
            'create_experience' => joel_create_experience($db, $data, $kinds),
            'update_experience' => joel_update_experience($db, $kinds),
            'delete_experience' => joel_delete_experience($db),
            'move_experience' => joel_move($data, 'joel_experience'),
            'change_password' => joel_change_password($auth),
            default => throw new InvalidArgumentException('Acción no reconocida.'),
        };
        flash_set('ok', $message);
    } catch (InvalidArgumentException $exception) {
        flash_set('bad', $exception->getMessage());
    } catch (Throwable) {
        flash_set('bad', 'No se pudo completar la acción.');
    }

    redirect('/joel/admin/');
}

/**
 * @param array<string, string> $fields
 */
function joel_save_settings(SiteData $data, array $fields): string
{
    foreach ($fields as $key => $label) {
        $max = in_array($key, ['hero_intro', 'about_body', 'experience_intro', 'footer_note', 'contact_value'], true) ? 2000 : 180;
        $data->saveJoelSetting($key, post_string($key, $max));
    }

    return 'Textos de la página guardados.';
}

function joel_move(SiteData $data, string $table): string
{
    $id = request_id('id');
    if ($id === null) {
        throw new InvalidArgumentException('Elemento no válido.');
    }
    $data->move($table, $id, post_string('direction', 8));

    return 'Orden actualizado.';
}

function joel_create_shoot(Database $db, SiteData $data): string
{
    $title = post_string('title', 160);
    if ($title === '') {
        throw new InvalidArgumentException('La sesión necesita un título.');
    }
    $db->run(
        'INSERT INTO joel_shoots (title, summary, year, sort_order, is_published)
         VALUES (:title, :summary, :year, :sort_order, :published)',
        [
            'title' => $title,
            'summary' => post_string('summary', 400),
            'year' => post_string('year', 20),
            'sort_order' => $data->nextSort('joel_shoots'),
            'published' => isset($_POST['is_published']) ? 1 : 0,
        ]
    );

    return 'Sesión creada.';
}

function joel_update_shoot(Database $db): string
{
    $id = request_id('id');
    $title = post_string('title', 160);
    if ($id === null || $title === '') {
        throw new InvalidArgumentException('Sesión no válida.');
    }
    $db->run(
        'UPDATE joel_shoots SET title = :title, summary = :summary, year = :year, is_published = :published WHERE id = :id',
        [
            'title' => $title,
            'summary' => post_string('summary', 400),
            'year' => post_string('year', 20),
            'published' => isset($_POST['is_published']) ? 1 : 0,
            'id' => $id,
        ]
    );

    return 'Sesión actualizada.';
}

function joel_delete_shoot(Database $db): string
{
    $id = request_id('id');
    if ($id === null) {
        throw new InvalidArgumentException('Sesión no válida.');
    }
    $db->run('DELETE FROM joel_shoots WHERE id = :id', ['id' => $id]);

    return 'Sesión eliminada. Sus fotos quedan sin sesión.';
}

function joel_upload_photo(Database $db, SiteData $data, ImageProcessor $images): string
{
    $file = $_FILES['image'] ?? null;
    if (!is_array($file)) {
        throw new InvalidArgumentException('Elige una imagen para subir.');
    }
    $stored = $images->storeUpload($file);
    $title = post_string('title', 160);
    if ($title === '') {
        $title = 'Sin título';
    }
    $db->run(
        'INSERT INTO joel_photos
            (shoot_id, title, filename, thumb_filename, width, height, bytes, sort_order, is_published, created_at)
         VALUES
            (:shoot_id, :title, :filename, :thumb_filename, :width, :height, :bytes, :sort_order, :published, :created_at)',
        [
            'shoot_id' => request_id('shoot_id'),
            'title' => $title,
            'filename' => $stored['filename'],
            'thumb_filename' => $stored['thumb_filename'],
            'width' => $stored['width'],
            'height' => $stored['height'],
            'bytes' => $stored['bytes'],
            'sort_order' => $data->nextSort('joel_photos'),
            'published' => isset($_POST['is_published']) ? 1 : 0,
            'created_at' => gmdate('c'),
        ]
    );

    return $stored['resized']
        ? 'Foto subida y redimensionada a un máximo de 2000 px.'
        : 'Foto subida.';
}

function joel_update_photo(Database $db): string
{
    $id = request_id('id');
    $title = post_string('title', 160);
    if ($id === null || $title === '') {
        throw new InvalidArgumentException('Foto no válida.');
    }
    $db->run(
        'UPDATE joel_photos SET title = :title, shoot_id = :shoot_id, is_published = :published WHERE id = :id',
        [
            'title' => $title,
            'shoot_id' => request_id('shoot_id'),
            'published' => isset($_POST['is_published']) ? 1 : 0,
            'id' => $id,
        ]
    );

    return 'Foto actualizada.';
}

function joel_delete_photo(Database $db, ImageProcessor $images): string
{
    $id = request_id('id');
    if ($id === null) {
        throw new InvalidArgumentException('Foto no válida.');
    }
    $row = $db->one('SELECT filename, thumb_filename FROM joel_photos WHERE id = :id', ['id' => $id]);
    if ($row === null) {
        throw new InvalidArgumentException('Esa foto ya no existe.');
    }
    $db->run('DELETE FROM joel_photos WHERE id = :id', ['id' => $id]);
    $images->delete((string) $row['filename'], (string) $row['thumb_filename']);

    return 'Foto eliminada.';
}

/**
 * @param array<string, string> $kinds
 */
function joel_create_experience(Database $db, SiteData $data, array $kinds): string
{
    $title = post_string('title', 160);
    $kind = post_string('kind', 40);
    if ($title === '' || !isset($kinds[$kind])) {
        throw new InvalidArgumentException('La experiencia necesita título y tipo.');
    }
    $db->run(
        'INSERT INTO joel_experience (kind, title, organization, year, detail, sort_order, is_published)
         VALUES (:kind, :title, :organization, :year, :detail, :sort_order, :published)',
        [
            'kind' => $kind,
            'title' => $title,
            'organization' => post_string('organization', 160),
            'year' => post_string('year', 20),
            'detail' => post_string('detail', 600),
            'sort_order' => $data->nextSort('joel_experience'),
            'published' => isset($_POST['is_published']) ? 1 : 0,
        ]
    );

    return 'Experiencia agregada.';
}

/**
 * @param array<string, string> $kinds
 */
function joel_update_experience(Database $db, array $kinds): string
{
    $id = request_id('id');
    $title = post_string('title', 160);
    $kind = post_string('kind', 40);
    if ($id === null || $title === '' || !isset($kinds[$kind])) {
        throw new InvalidArgumentException('Experiencia no válida.');
    }
    $db->run(
        'UPDATE joel_experience
         SET kind = :kind, title = :title, organization = :organization, year = :year, detail = :detail, is_published = :published
         WHERE id = :id',
        [
            'kind' => $kind,
            'title' => $title,
            'organization' => post_string('organization', 160),
            'year' => post_string('year', 20),
            'detail' => post_string('detail', 600),
            'published' => isset($_POST['is_published']) ? 1 : 0,
            'id' => $id,
        ]
    );

    return 'Experiencia actualizada.';
}

function joel_delete_experience(Database $db): string
{
    $id = request_id('id');
    if ($id === null) {
        throw new InvalidArgumentException('Experiencia no válida.');
    }
    $db->run('DELETE FROM joel_experience WHERE id = :id', ['id' => $id]);

    return 'Experiencia eliminada.';
}

function joel_change_password(Auth $auth): string
{
    if (!$auth->attempt(post_string('current_password', 200))) {
        throw new InvalidArgumentException('La contraseña actual no es correcta.');
    }
    $auth->setPassword(post_string('new_password', 200));

    return 'Contraseña actualizada.';
}

$settings = $data->joelSettings();
$shoots = $data->joelShoots(false);
$photos = $data->joelPhotos(null, false);
$experience = $data->joelExperience(false);
$flash = flash_take();
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrar · Joel</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
    <script src="/assets/js/admin.js" defer></script>
</head>
<body>
    <header class="admin-bar">
        <h1>Panel de Joel</h1>
        <nav>
            <a href="/joel/">Ver book</a>
            <form method="post" action="/joel/admin/logout.php">
                <?= Csrf::field() ?>
                <button class="secondary" type="submit">Salir</button>
            </form>
        </nav>
    </header>
    <main>
        <?php if ($flash !== null): ?>
            <p class="flash <?= $flash['type'] === 'ok' ? 'ok' : 'bad' ?>"><?= e($flash['message']) ?></p>
        <?php endif; ?>

        <section class="panel">
            <h2>Textos de la página</h2>
            <form method="post">
                <?= Csrf::field() ?>
                <input type="hidden" name="action" value="save_settings">
                <?php foreach ($settingFields as $key => $label): ?>
                    <label for="<?= e($key) ?>"><?= e($label) ?></label>
                    <?php if (in_array($key, ['hero_intro', 'about_body', 'experience_intro', 'footer_note', 'contact_value'], true)): ?>
                        <textarea id="<?= e($key) ?>" name="<?= e($key) ?>"><?= e($settings[$key] ?? '') ?></textarea>
                    <?php else: ?>
                        <input id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e($settings[$key] ?? '') ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
                <p><button type="submit">Guardar textos</button></p>
            </form>
        </section>

        <section class="panel">
            <h2>Sesiones del book</h2>
            <form method="post">
                <?= Csrf::field() ?>
                <input type="hidden" name="action" value="create_shoot">
                <label for="shoot_title">Nueva sesión</label>
                <input id="shoot_title" name="title" maxlength="160" required>
                <label for="shoot_summary">Descripción</label>
                <input id="shoot_summary" name="summary" maxlength="400">
                <label for="shoot_year">Año</label>
                <input id="shoot_year" name="year" maxlength="20">
                <label><input type="checkbox" name="is_published" value="1" checked> Publicada</label>
                <p><button type="submit">Crear sesión</button></p>
            </form>
            <?php foreach ($shoots as $shoot): ?>
                <form method="post" class="item">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $shoot['id'] ?>">
                    <div>
                        <label>Título</label>
                        <input name="title" value="<?= e((string) $shoot['title']) ?>">
                        <label>Descripción</label>
                        <input name="summary" value="<?= e((string) $shoot['summary']) ?>">
                        <label>Año</label>
                        <input name="year" value="<?= e((string) $shoot['year']) ?>">
                        <label><input type="checkbox" name="is_published" value="1" <?= (int) $shoot['is_published'] === 1 ? 'checked' : '' ?>> Publicada</label>
                        <input type="hidden" name="direction" value="">
                        <div class="row-actions">
                            <button type="submit" name="action" value="update_shoot">Guardar</button>
                            <button class="secondary" type="submit" name="action" value="move_shoot" onclick="this.form.direction.value='up'">Subir</button>
                            <button class="secondary" type="submit" name="action" value="move_shoot" onclick="this.form.direction.value='down'">Bajar</button>
                            <button class="secondary" type="submit" name="action" value="delete_shoot">Eliminar</button>
                        </div>
                    </div>
                </form>
            <?php endforeach; ?>
        </section>

        <section class="panel">
            <h2>Fotos</h2>
            <form method="post" enctype="multipart/form-data">
                <?= Csrf::field() ?>
                <input type="hidden" name="action" value="upload_photo">
                <label for="image">Imagen</label>
                <div class="file-row">
                    <input id="image" class="file-input" name="image" type="file" accept="image/jpeg,image/png,image/webp,image/gif">
                    <label class="button secondary" for="image">Elegir imagen</label>
                    <span class="file-name" data-file-name-for="image">Ningún archivo elegido</span>
                </div>
                <label for="photo_title">Título</label>
                <input id="photo_title" name="title" maxlength="160">
                <label for="photo_shoot">Sesión</label>
                <select id="photo_shoot" name="shoot_id">
                    <option value="">Sin sesión</option>
                    <?php foreach ($shoots as $shoot): ?>
                        <option value="<?= (int) $shoot['id'] ?>"><?= e((string) $shoot['title']) ?></option>
                    <?php endforeach; ?>
                </select>
                <label><input type="checkbox" name="is_published" value="1" checked> Publicada</label>
                <p><button type="submit">Subir foto</button></p>
            </form>
            <?php foreach ($photos as $photo): ?>
                <form method="post" class="item">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $photo['id'] ?>">
                    <img src="/joel/media.php?id=<?= (int) $photo['id'] ?>&amp;thumb=1" alt="">
                    <div>
                        <label>Título</label>
                        <input name="title" value="<?= e((string) $photo['title']) ?>">
                        <label>Sesión</label>
                        <select name="shoot_id">
                            <option value="">Sin sesión</option>
                            <?php foreach ($shoots as $shoot): ?>
                                <option value="<?= (int) $shoot['id'] ?>" <?= (int) $photo['shoot_id'] === (int) $shoot['id'] ? 'selected' : '' ?>>
                                    <?= e((string) $shoot['title']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label><input type="checkbox" name="is_published" value="1" <?= (int) $photo['is_published'] === 1 ? 'checked' : '' ?>> Publicada</label>
                        <p><?= (int) $photo['width'] ?> × <?= (int) $photo['height'] ?> px</p>
                        <input type="hidden" name="direction" value="">
                        <div class="row-actions">
                            <button type="submit" name="action" value="update_photo">Guardar</button>
                            <button class="secondary" type="submit" name="action" value="move_photo" onclick="this.form.direction.value='up'">Subir</button>
                            <button class="secondary" type="submit" name="action" value="move_photo" onclick="this.form.direction.value='down'">Bajar</button>
                            <button class="secondary" type="submit" name="action" value="delete_photo">Eliminar</button>
                        </div>
                    </div>
                </form>
            <?php endforeach; ?>
        </section>

        <section class="panel">
            <h2>Experiencia</h2>
            <form method="post">
                <?= Csrf::field() ?>
                <input type="hidden" name="action" value="create_experience">
                <label for="exp_kind">Tipo</label>
                <select id="exp_kind" name="kind">
                    <?php foreach ($kinds as $value => $label): ?>
                        <option value="<?= e($value) ?>"><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="exp_title">Título</label>
                <input id="exp_title" name="title" required>
                <label for="exp_org">Producción o compañía</label>
                <input id="exp_org" name="organization">
                <label for="exp_year">Año</label>
                <input id="exp_year" name="year">
                <label for="exp_detail">Detalle</label>
                <textarea id="exp_detail" name="detail"></textarea>
                <label><input type="checkbox" name="is_published" value="1" checked> Publicada</label>
                <p><button type="submit">Agregar experiencia</button></p>
            </form>
            <?php foreach ($experience as $item): ?>
                <form method="post" class="item">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                    <div>
                        <label>Tipo</label>
                        <select name="kind">
                            <?php foreach ($kinds as $value => $label): ?>
                                <option value="<?= e($value) ?>" <?= $item['kind'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label>Título</label>
                        <input name="title" value="<?= e((string) $item['title']) ?>">
                        <label>Producción o compañía</label>
                        <input name="organization" value="<?= e((string) $item['organization']) ?>">
                        <label>Año</label>
                        <input name="year" value="<?= e((string) $item['year']) ?>">
                        <label>Detalle</label>
                        <textarea name="detail"><?= e((string) $item['detail']) ?></textarea>
                        <label><input type="checkbox" name="is_published" value="1" <?= (int) $item['is_published'] === 1 ? 'checked' : '' ?>> Publicada</label>
                        <input type="hidden" name="direction" value="">
                        <div class="row-actions">
                            <button type="submit" name="action" value="update_experience">Guardar</button>
                            <button class="secondary" type="submit" name="action" value="move_experience" onclick="this.form.direction.value='up'">Subir</button>
                            <button class="secondary" type="submit" name="action" value="move_experience" onclick="this.form.direction.value='down'">Bajar</button>
                            <button class="secondary" type="submit" name="action" value="delete_experience">Eliminar</button>
                        </div>
                    </div>
                </form>
            <?php endforeach; ?>
        </section>

        <section class="panel">
            <h2>Cambiar contraseña</h2>
            <form method="post">
                <?= Csrf::field() ?>
                <input type="hidden" name="action" value="change_password">
                <label for="current_password">Contraseña actual</label>
                <input id="current_password" name="current_password" type="password" required>
                <label for="new_password">Nueva contraseña</label>
                <input id="new_password" name="new_password" type="password" minlength="10" required>
                <p><button type="submit">Actualizar</button></p>
            </form>
        </section>
    </main>
</body>
</html>
