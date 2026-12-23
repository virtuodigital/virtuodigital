<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';

send_security_headers();

if (!app_ready()) {
    http_response_code(503);
    exit('El panel aún no está preparado.');
}

$db = app_db();
$auth = new Auth($db, 'jesus');
$auth->startSession();
$auth->requireOwner();
$data = new SiteData($db);
$images = new ImageProcessor(uploads_dir('jesus'));

if (request_method() === 'POST') {
    Csrf::verify();
    $action = post_string('action', 40);

    try {
        $message = match ($action) {
            'upload' => jesus_upload($db, $data, $images),
            'update_image' => jesus_update_image($db),
            'delete_image' => jesus_delete_image($db, $images),
            'move_image' => jesus_move($data, 'jesus_images'),
            'create_category' => jesus_create_category($db, $data),
            'rename_category' => jesus_rename_category($db),
            'delete_category' => jesus_delete_category($db),
            'move_category' => jesus_move($data, 'jesus_categories'),
            'change_password' => jesus_change_password($auth),
            default => throw new InvalidArgumentException('Acción no reconocida.'),
        };
        flash_set('ok', $message);
    } catch (InvalidArgumentException $exception) {
        flash_set('bad', $exception->getMessage());
    } catch (Throwable) {
        flash_set('bad', 'No se pudo completar la acción.');
    }

    redirect('/jesus/admin/');
}

function jesus_move(SiteData $data, string $table): string
{
    $id = request_id('id');
    $direction = post_string('direction', 8);
    if ($id === null) {
        throw new InvalidArgumentException('Elemento no válido.');
    }
    $data->move($table, $id, $direction);

    return 'Orden actualizado.';
}

function jesus_upload(Database $db, SiteData $data, ImageProcessor $images): string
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
    $categoryId = request_id('category_id');
    $db->run(
        'INSERT INTO jesus_images
            (category_id, title, caption, filename, thumb_filename, width, height, bytes, sort_order, is_published, created_at)
         VALUES
            (:category_id, :title, :caption, :filename, :thumb_filename, :width, :height, :bytes, :sort_order, :published, :created_at)',
        [
            'category_id' => $categoryId,
            'title' => $title,
            'caption' => post_string('caption', 400),
            'filename' => $stored['filename'],
            'thumb_filename' => $stored['thumb_filename'],
            'width' => $stored['width'],
            'height' => $stored['height'],
            'bytes' => $stored['bytes'],
            'sort_order' => $data->nextSort('jesus_images'),
            'published' => isset($_POST['is_published']) ? 1 : 0,
            'created_at' => gmdate('c'),
        ]
    );
    return $stored['resized']
        ? 'Imagen subida y redimensionada a un máximo de 2000 px.'
        : 'Imagen subida.';
}

function jesus_update_image(Database $db): string
{
    $id = request_id('id');
    if ($id === null) {
        throw new InvalidArgumentException('Fotografía no válida.');
    }
    $title = post_string('title', 160);
    if ($title === '') {
        throw new InvalidArgumentException('El título no puede quedar vacío.');
    }
    $db->run(
        'UPDATE jesus_images
         SET title = :title, caption = :caption, category_id = :category_id, is_published = :published
         WHERE id = :id',
        [
            'title' => $title,
            'caption' => post_string('caption', 400),
            'category_id' => request_id('category_id'),
            'published' => isset($_POST['is_published']) ? 1 : 0,
            'id' => $id,
        ]
    );

    return 'Fotografía actualizada.';
}

function jesus_delete_image(Database $db, ImageProcessor $images): string
{
    $id = request_id('id');
    if ($id === null) {
        throw new InvalidArgumentException('Fotografía no válida.');
    }
    $row = $db->one('SELECT filename, thumb_filename FROM jesus_images WHERE id = :id', ['id' => $id]);
    if ($row === null) {
        throw new InvalidArgumentException('Esa fotografía ya no existe.');
    }
    $db->run('DELETE FROM jesus_images WHERE id = :id', ['id' => $id]);
    $images->delete((string) $row['filename'], (string) $row['thumb_filename']);

    return 'Fotografía eliminada.';
}

function jesus_create_category(Database $db, SiteData $data): string
{
    $name = post_string('name', 80);
    if ($name === '') {
        throw new InvalidArgumentException('Escribe el nombre de la categoría.');
    }
    $slug = slugify($name);
    $existing = $db->one('SELECT id FROM jesus_categories WHERE slug = :slug', ['slug' => $slug]);
    if ($existing !== null) {
        throw new InvalidArgumentException('Ya existe una categoría con ese nombre.');
    }
    $db->run(
        'INSERT INTO jesus_categories (name, slug, sort_order) VALUES (:name, :slug, :sort_order)',
        ['name' => $name, 'slug' => $slug, 'sort_order' => $data->nextSort('jesus_categories')]
    );

    return 'Categoría creada.';
}

function jesus_rename_category(Database $db): string
{
    $id = request_id('id');
    $name = post_string('name', 80);
    if ($id === null || $name === '') {
        throw new InvalidArgumentException('Categoría no válida.');
    }
    $slug = slugify($name);
    $clash = $db->one('SELECT id FROM jesus_categories WHERE slug = :slug AND id != :id', ['slug' => $slug, 'id' => $id]);
    if ($clash !== null) {
        throw new InvalidArgumentException('Ya existe una categoría con ese nombre.');
    }
    $db->run(
        'UPDATE jesus_categories SET name = :name, slug = :slug WHERE id = :id',
        ['name' => $name, 'slug' => $slug, 'id' => $id]
    );

    return 'Categoría actualizada.';
}

function jesus_delete_category(Database $db): string
{
    $id = request_id('id');
    if ($id === null) {
        throw new InvalidArgumentException('Categoría no válida.');
    }
    $db->run('DELETE FROM jesus_categories WHERE id = :id', ['id' => $id]);

    return 'Categoría eliminada.';
}

function jesus_change_password(Auth $auth): string
{
    $current = post_string('current_password', 200);
    $next = post_string('new_password', 200);
    if (!$auth->attempt($current)) {
        throw new InvalidArgumentException('La contraseña actual no es correcta.');
    }
    $auth->setPassword($next);

    return 'Contraseña actualizada.';
}

$categories = $data->jesusCategories();
$photos = $data->jesusImages(null, false);
$flash = flash_take();
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrar · Jesús</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
    <script src="/assets/js/admin.js" defer></script>
</head>
<body>
    <header class="admin-bar">
        <h1>Panel de Jesús</h1>
        <nav>
            <a href="/jesus/">Ver portafolio</a>
            <form method="post" action="/jesus/admin/logout.php">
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
            <h2>Subir fotografía</h2>
            <p>Las imágenes grandes se reducen antes de guardarse. El lado más largo queda en 2000 px como máximo.</p>
            <form method="post" enctype="multipart/form-data">
                <?= Csrf::field() ?>
                <input type="hidden" name="action" value="upload">
                <label for="image">Imagen</label>
                <div class="file-row">
                    <input id="image" class="file-input" name="image" type="file" accept="image/jpeg,image/png,image/webp,image/gif">
                    <label class="button secondary" for="image">Elegir imagen</label>
                    <span class="file-name" data-file-name-for="image">Ningún archivo elegido</span>
                </div>
                <label for="title">Título</label>
                <input id="title" name="title" maxlength="160">
                <label for="caption">Pie de foto</label>
                <input id="caption" name="caption" maxlength="400">
                <label for="category_id">Categoría</label>
                <select id="category_id" name="category_id">
                    <option value="">Sin categoría</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>"><?= e((string) $category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <label><input type="checkbox" name="is_published" value="1" checked> Publicada</label>
                <p><button type="submit">Subir</button></p>
            </form>
        </section>

        <section class="panel">
            <h2>Categorías</h2>
            <form method="post" class="grid two">
                <?= Csrf::field() ?>
                <input type="hidden" name="action" value="create_category">
                <div>
                    <label for="name">Nueva categoría</label>
                    <input id="name" name="name" maxlength="80" required>
                </div>
                <p><button type="submit">Crear</button></p>
            </form>
            <?php foreach ($categories as $category): ?>
                <form method="post" class="item">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
                    <div>
                        <label>Nombre</label>
                        <input name="name" value="<?= e((string) $category['name']) ?>" maxlength="80">
                        <div class="row-actions">
                            <button type="submit" name="action" value="rename_category">Guardar</button>
                            <button class="secondary" type="submit" name="action" value="move_category" data-direction="up" onclick="this.form.direction.value='up'">Subir</button>
                            <button class="secondary" type="submit" name="action" value="move_category" onclick="this.form.direction.value='down'">Bajar</button>
                            <button class="secondary" type="submit" name="action" value="delete_category">Eliminar</button>
                        </div>
                        <input type="hidden" name="direction" value="">
                    </div>
                </form>
            <?php endforeach; ?>
        </section>

        <section class="panel">
            <h2>Orden y datos de las fotografías</h2>
            <?php foreach ($photos as $photo): ?>
                <form method="post" class="item">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $photo['id'] ?>">
                    <img src="/jesus/media.php?id=<?= (int) $photo['id'] ?>&amp;thumb=1" alt="">
                    <div>
                        <label>Título</label>
                        <input name="title" value="<?= e((string) $photo['title']) ?>" maxlength="160">
                        <label>Pie de foto</label>
                        <input name="caption" value="<?= e((string) $photo['caption']) ?>" maxlength="400">
                        <label>Categoría</label>
                        <select name="category_id">
                            <option value="">Sin categoría</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= (int) $category['id'] ?>" <?= (int) $photo['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
                                    <?= e((string) $category['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label><input type="checkbox" name="is_published" value="1" <?= (int) $photo['is_published'] === 1 ? 'checked' : '' ?>> Publicada</label>
                        <p><?= (int) $photo['width'] ?> × <?= (int) $photo['height'] ?> px</p>
                        <div class="row-actions">
                            <button type="submit" name="action" value="update_image">Guardar</button>
                            <button class="secondary" type="submit" name="action" value="move_image" onclick="this.form.direction.value='up'">Subir</button>
                            <button class="secondary" type="submit" name="action" value="move_image" onclick="this.form.direction.value='down'">Bajar</button>
                            <button class="secondary" type="submit" name="action" value="delete_image">Eliminar</button>
                        </div>
                        <input type="hidden" name="direction" value="">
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
