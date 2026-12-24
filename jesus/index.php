<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

send_security_headers();
header('Content-Type: text/html; charset=UTF-8');

$ready = app_ready();
$categories = [];
$images = [];
$activeSlug = isset($_GET['categoria']) && is_string($_GET['categoria']) ? $_GET['categoria'] : '';

if ($ready) {
    $data = new SiteData(app_db());
    $categories = $data->jesusCategories();
    $categoryId = null;
    if ($activeSlug !== '') {
        foreach ($categories as $category) {
            if ($category['slug'] === $activeSlug) {
                $categoryId = (int) $category['id'];
                break;
            }
        }
        if ($categoryId === null) {
            $activeSlug = '';
        }
    }
    $images = $data->jesusImages($categoryId, true);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jesús · Fotografía</title>
    <meta name="description" content="Portafolio fotográfico de Jesús. Paisaje, arquitectura, naturaleza y bodegón.">
    <link rel="stylesheet" href="/jesus/assets/css/jesus.css">
</head>
<body>
    <a class="skip" href="#obra">Saltar a la obra</a>
    <header class="site-header">
        <div>
            <p class="kicker">Fotografía</p>
            <h1>Jesús</h1>
        </div>
        <p class="lede">Obra en imagen: paisaje, arquitectura, naturaleza y bodegón. Las fotografías de esta página de muestra son piezas generadas para el portafolio.</p>
    </header>

    <?php if (!$ready): ?>
        <main class="empty">
            <p>El portafolio aún no está preparado. Ejecuta la instalación en el servidor local.</p>
        </main>
    <?php else: ?>
        <nav class="filters" aria-label="Categorías">
            <a href="/jesus/" class="<?= $activeSlug === '' ? 'is-active' : '' ?>">Todas</a>
            <?php foreach ($categories as $category): ?>
                <a href="/jesus/?categoria=<?= e((string) $category['slug']) ?>" class="<?= $activeSlug === $category['slug'] ? 'is-active' : '' ?>">
                    <?= e((string) $category['name']) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <main id="obra" class="gallery">
            <?php if ($images === []): ?>
                <p class="empty">Todavía no hay fotografías publicadas en esta categoría.</p>
            <?php endif; ?>
            <?php foreach ($images as $image): ?>
                <figure class="card">
                    <button type="button" class="open-photo"
                        data-full="/jesus/media.php?id=<?= (int) $image['id'] ?>"
                        data-title="<?= e((string) $image['title']) ?>"
                        data-caption="<?= e((string) $image['caption']) ?>">
                        <img
                            src="/jesus/media.php?id=<?= (int) $image['id'] ?>&amp;thumb=1"
                            alt="<?= e((string) $image['title']) ?>"
                            width="<?= (int) $image['width'] ?>"
                            height="<?= (int) $image['height'] ?>"
                            loading="lazy">
                    </button>
                    <figcaption>
                        <strong><?= e((string) $image['title']) ?></strong>
                        <?php if ((string) $image['category_name'] !== ''): ?>
                            <span><?= e((string) $image['category_name']) ?></span>
                        <?php endif; ?>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </main>
    <?php endif; ?>

    <dialog class="lightbox" id="lightbox">
        <form method="dialog">
            <button class="close" value="close" aria-label="Cerrar">Cerrar</button>
        </form>
        <img alt="">
        <p class="lightbox-title"></p>
        <p class="lightbox-caption"></p>
    </dialog>

    <footer class="site-footer">
        <p>Jesús · fotografía</p>
        <a href="/jesus/admin/">Administrar</a>
    </footer>
    <script src="/jesus/assets/js/jesus.js" defer></script>
</body>
</html>
