<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

send_security_headers();
header('Content-Type: text/html; charset=UTF-8');

$ready = app_ready();
$settings = [];
$shoots = [];
$photosByShoot = [];
$experience = [];
$publishedPhotos = [];

if ($ready) {
    $data = new SiteData(app_db());
    $settings = $data->joelSettings();
    $shoots = $data->joelShoots(true);
    foreach ($data->joelPhotos(null, true) as $photo) {
        $shootId = (int) ($photo['shoot_id'] ?? 0);
        $photosByShoot[$shootId][] = $photo;
        $publishedPhotos[] = $photo;
    }
    $experience = $data->joelExperience(true);
}

$setting = static function (string $key, string $default = '') use ($settings): string {
    return $settings[$key] ?? $default;
};

$kindLabels = [
    'teatro' => 'Teatro',
    'cine' => 'Cine',
    'television' => 'Televisión',
    'comercial' => 'Comercial',
    'pasarela' => 'Pasarela',
    'formacion' => 'Formación',
];

$heroPhoto = null;
$preferredHero = ['Retrato con lentes', 'Retrato en blanco y negro', 'Mirada al horizonte'];
foreach ($preferredHero as $wanted) {
    foreach ($publishedPhotos as $photo) {
        if ((string) $photo['title'] === $wanted) {
            $heroPhoto = $photo;
            break 2;
        }
    }
}
if ($heroPhoto === null && $publishedPhotos !== []) {
    $heroPhoto = $publishedPhotos[0];
}

$collage = array_fill(0, 9, null);
if (is_array($heroPhoto)) {
    $collage[4] = $heroPhoto;
    $slot = 0;
    foreach ($publishedPhotos as $photo) {
        if ((int) $photo['id'] === (int) $heroPhoto['id']) {
            continue;
        }
        while ($slot < 9 && $collage[$slot] !== null) {
            $slot++;
        }
        if ($slot >= 9) {
            break;
        }
        $collage[$slot] = $photo;
        $slot++;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($setting('hero_title', 'Joel')) ?> · Book profesional</title>
    <meta name="description" content="Book profesional y experiencia de Joel para directores de casting y agencias.">
    <link rel="stylesheet" href="/joel/assets/css/joel.css">
</head>
<body>
    <a class="skip" href="#book">Saltar al book</a>
    <header class="site-header">
        <a class="brand" href="#inicio"><?= e($setting('hero_title', 'Joel')) ?></a>
        <nav aria-label="Secciones">
            <a href="#book">Book</a>
            <a href="#experiencia">Experiencia</a>
            <a href="#contacto">Contacto</a>
        </nav>
    </header>

    <div class="hero-track" id="inicio" data-hero-track>
        <div class="hero-sticky">
            <?php if (is_array($heroPhoto)): ?>
                <div class="hero-grid" data-hero-grid>
                    <?php foreach ($collage as $index => $photo): ?>
                        <?php if (!is_array($photo)): ?>
                            <div class="hero-tile is-empty" aria-hidden="true"></div>
                        <?php else: ?>
                            <figure class="hero-tile<?= $index === 4 ? ' is-hero' : '' ?>">
                                <img src="/joel/media.php?id=<?= (int) $photo['id'] ?>"
                                     alt="<?= $index === 4 ? e((string) $photo['title']) : '' ?>"
                                     width="<?= (int) $photo['width'] ?>"
                                     height="<?= (int) $photo['height'] ?>"
                                     <?= $index === 4 ? '' : 'loading="lazy"' ?>>
                            </figure>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="hero-shade" data-hero-shade></div>
            <div class="hero-copy" data-hero-copy>
                <p class="kicker"><?= e($setting('hero_kicker', 'Book profesional')) ?></p>
                <h1><?= e($setting('hero_title', 'Joel')) ?></h1>
                <p class="role"><?= e($setting('hero_role', 'Modelo y actor')) ?></p>
                <p class="intro"><?= e($setting('hero_intro')) ?></p>
                <a class="button" href="#book">Ver el book</a>
            </div>
        </div>
    </div>

    <?php if (!$ready): ?>
        <main class="wrap"><p>El book aún no está preparado. Ejecuta la instalación en el servidor local.</p></main>
    <?php else: ?>
        <section class="wrap about" aria-labelledby="presentacion">
            <h2 id="presentacion"><?= e($setting('about_title', 'Presentación')) ?></h2>
            <p><?= nl2br(e($setting('about_body'))) ?></p>
            <dl class="stats">
                <div><dt>Estatura</dt><dd><?= e($setting('stats_height')) ?></dd></div>
                <div><dt>Ojos</dt><dd><?= e($setting('stats_eyes')) ?></dd></div>
                <div><dt>Cabello</dt><dd><?= e($setting('stats_hair')) ?></dd></div>
                <div><dt>Base</dt><dd><?= e($setting('stats_base')) ?></dd></div>
            </dl>
        </section>

        <main id="book" class="wrap">
            <h2>Book</h2>
            <?php if ($shoots === []): ?>
                <p>Todavía no hay sesiones publicadas.</p>
            <?php endif; ?>
            <?php foreach ($shoots as $shoot): ?>
                <?php $photos = $photosByShoot[(int) $shoot['id']] ?? []; ?>
                <section class="shoot" aria-labelledby="shoot-<?= (int) $shoot['id'] ?>">
                    <header>
                        <p class="year"><?= e((string) $shoot['year']) ?></p>
                        <h3 id="shoot-<?= (int) $shoot['id'] ?>"><?= e((string) $shoot['title']) ?></h3>
                        <p><?= e((string) $shoot['summary']) ?></p>
                    </header>
                    <div class="book-grid">
                        <?php foreach ($photos as $photo): ?>
                            <figure>
                                <button type="button" class="open-photo"
                                    data-full="/joel/media.php?id=<?= (int) $photo['id'] ?>"
                                    data-title="<?= e((string) $photo['title']) ?>">
                                    <img src="/joel/media.php?id=<?= (int) $photo['id'] ?>&amp;thumb=1"
                                         alt="<?= e((string) $photo['title']) ?>"
                                         width="<?= (int) $photo['width'] ?>"
                                         height="<?= (int) $photo['height'] ?>"
                                         loading="lazy">
                                </button>
                                <figcaption><?= e((string) $photo['title']) ?></figcaption>
                            </figure>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </main>

        <section id="experiencia" class="experience" aria-labelledby="experiencia-titulo">
            <div class="wrap">
                <h2 id="experiencia-titulo">Experiencia</h2>
                <p><?= e($setting('experience_intro')) ?></p>
                <ol>
                    <?php foreach ($experience as $item): ?>
                        <li>
                            <p class="kind"><?= e($kindLabels[(string) $item['kind']] ?? (string) $item['kind']) ?> · <?= e((string) $item['year']) ?></p>
                            <h3><?= e((string) $item['title']) ?></h3>
                            <p class="org"><?= e((string) $item['organization']) ?></p>
                            <p><?= e((string) $item['detail']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </section>

        <section id="contacto" class="wrap contact">
            <h2><?= e($setting('contact_label', 'Contacto')) ?></h2>
            <p><?= e($setting('contact_value')) ?></p>
            <a class="button" href="#book">Ver el book</a>
        </section>
    <?php endif; ?>

    <dialog class="lightbox" id="lightbox">
        <form method="dialog"><button class="close" aria-label="Cerrar">Cerrar</button></form>
        <img alt="">
        <p class="lightbox-title"></p>
    </dialog>

    <footer class="wrap site-footer">
        <p><?= e($setting('footer_note', 'Book profesional.')) ?></p>
        <a href="/joel/admin/">Administrar</a>
    </footer>
    <script src="/joel/assets/js/joel.js" defer></script>
</body>
</html>
