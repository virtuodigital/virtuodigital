<?php

declare(strict_types=1);

define('UR_PAGE', true);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

send_security_headers();
header('Content-Type: text/html; charset=UTF-8');

/** @var array<string, array<string, string>> $copy */
$copy = require __DIR__ . '/strings.php';
$t = static fn(string $lang, string $key): string => $copy[$lang][$key] ?? '';

$lang = 'es';
$urRoot = '/ur';
$sketch = static fn(string $file): string => $urRoot . '/assets/img/sketches/' . $file;
$metaTitleKey = 'meta_title';
$metaDescKey = 'meta_description';
$sharePath = '/ur/';
$shareImagePath = '/ur/assets/img/hero.jpg';
$shareImageWidth = 1024;
$shareImageHeight = 576;
?>
<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
<?php require __DIR__ . '/partials/head.php'; ?>
</head>
<body>
    <a class="skip" href="#contenido" data-i18n="skip"><?= e($t('es', 'skip')) ?></a>

    <header class="site-header">
        <div class="header-top">
            <div class="brand">
                <p class="kicker" data-i18n="kicker"><?= e($t('es', 'kicker')) ?></p>
                <h1 data-i18n="title"><?= e($t('es', 'title')) ?></h1>
            </div>
<?php require __DIR__ . '/partials/prefs.php'; ?>
        </div>

        <figure class="hero">
            <img src="/ur/assets/img/hero.jpg" width="1600" height="1067" alt="" data-i18n-alt="title">
            <figcaption>
                <p data-i18n="hero_caption"><?= e($t('es', 'hero_caption')) ?></p>
            </figcaption>
        </figure>

        <p class="lede" data-i18n="lede"><?= e($t('es', 'lede')) ?></p>

        <nav class="toc" aria-label="Secciones">
            <a href="#tablero" data-i18n="nav_board"><?= e($t('es', 'nav_board')) ?></a>
            <a href="#preparacion" data-i18n="nav_setup"><?= e($t('es', 'nav_setup')) ?></a>
            <a href="#jugar" data-i18n="nav_play"><?= e($t('es', 'nav_play')) ?></a>
            <a href="#ganar" data-i18n="nav_win"><?= e($t('es', 'nav_win')) ?></a>
            <a href="/ur/historia/" data-i18n="nav_history"><?= e($t('es', 'nav_history')) ?></a>
        </nav>
    </header>

    <main id="contenido" class="content">
        <section id="tablero" class="rule-section">
            <h2 data-i18n="board_h2"><?= e($t('es', 'board_h2')) ?></h2>
            <p data-i18n="board_p1"><?= e($t('es', 'board_p1')) ?></p>
            <p data-i18n="board_p2"><?= e($t('es', 'board_p2')) ?></p>
            <p data-i18n="board_p3"><?= e($t('es', 'board_p3')) ?></p>

            <figure class="sketch-figure">
                <img src="<?= e($sketch('path-numbered.jpg')) ?>" width="1024" height="672" loading="lazy" decoding="async" data-i18n-alt="sketch_path_alt">
                <figcaption>
                    <p data-i18n="sketch_path"><?= e($t('es', 'sketch_path')) ?></p>
                </figcaption>
            </figure>
        </section>

        <section id="preparacion" class="rule-section">
            <h2 data-i18n="setup_h2"><?= e($t('es', 'setup_h2')) ?></h2>
            <ul class="rule-list">
                <li data-i18n="setup_li1"><?= e($t('es', 'setup_li1')) ?></li>
                <li data-i18n="setup_li2"><?= e($t('es', 'setup_li2')) ?></li>
                <li data-i18n="setup_li3"><?= e($t('es', 'setup_li3')) ?></li>
                <li data-i18n="setup_li4"><?= e($t('es', 'setup_li4')) ?></li>
            </ul>
            <figure class="sketch-figure">
                <img src="<?= e($sketch('setup.jpg')) ?>" width="1024" height="697" loading="lazy" decoding="async" data-i18n-alt="sketch_setup_alt">
                <figcaption>
                    <p data-i18n="sketch_setup"><?= e($t('es', 'sketch_setup')) ?></p>
                </figcaption>
            </figure>
        </section>

        <section id="jugar" class="rule-section">
            <h2 data-i18n="dice_h2"><?= e($t('es', 'dice_h2')) ?></h2>
            <p data-i18n="dice_p1"><?= e($t('es', 'dice_p1')) ?></p>
            <p data-i18n="dice_p2"><?= e($t('es', 'dice_p2')) ?></p>
            <p data-i18n="dice_p3"><?= e($t('es', 'dice_p3')) ?></p>

            <h2 data-i18n="move_h2"><?= e($t('es', 'move_h2')) ?></h2>
            <ul class="rule-list">
                <li data-i18n="move_li1"><?= e($t('es', 'move_li1')) ?></li>
                <li data-i18n="move_li2"><?= e($t('es', 'move_li2')) ?></li>
                <li data-i18n="move_li3"><?= e($t('es', 'move_li3')) ?></li>
            </ul>
            <figure class="sketch-figure">
                <img src="<?= e($sketch('enter.jpg')) ?>" width="1024" height="768" loading="lazy" decoding="async" data-i18n-alt="sketch_move_alt">
                <figcaption>
                    <p data-i18n="sketch_move"><?= e($t('es', 'sketch_move')) ?></p>
                </figcaption>
            </figure>

            <h2 data-i18n="rosette_h2"><?= e($t('es', 'rosette_h2')) ?></h2>
            <ul class="rule-list">
                <li data-i18n="rosette_li1"><?= e($t('es', 'rosette_li1')) ?></li>
                <li data-i18n="rosette_li2"><?= e($t('es', 'rosette_li2')) ?></li>
                <li data-i18n="rosette_li3"><?= e($t('es', 'rosette_li3')) ?></li>
            </ul>
            <figure class="sketch-figure">
                <img src="<?= e($sketch('rosette.jpg')) ?>" width="1024" height="650" loading="lazy" decoding="async" data-i18n-alt="sketch_rosette_alt">
                <figcaption>
                    <p data-i18n="sketch_rosette"><?= e($t('es', 'sketch_rosette')) ?></p>
                </figcaption>
            </figure>

            <h2 data-i18n="capture_h2"><?= e($t('es', 'capture_h2')) ?></h2>
            <p data-i18n="capture_p1"><?= e($t('es', 'capture_p1')) ?></p>
            <p data-i18n="capture_p2"><?= e($t('es', 'capture_p2')) ?></p>
            <figure class="sketch-figure">
                <img src="<?= e($sketch('capture.jpg')) ?>" width="1024" height="668" loading="lazy" decoding="async" data-i18n-alt="sketch_capture_alt">
                <figcaption>
                    <p data-i18n="sketch_capture"><?= e($t('es', 'sketch_capture')) ?></p>
                </figcaption>
            </figure>

            <h2 data-i18n="bear_h2"><?= e($t('es', 'bear_h2')) ?></h2>
            <p data-i18n="bear_p1"><?= e($t('es', 'bear_p1')) ?></p>
            <p data-i18n="bear_p2"><?= e($t('es', 'bear_p2')) ?></p>
            <figure class="sketch-figure">
                <img src="<?= e($sketch('bear-off.jpg')) ?>" width="1024" height="708" loading="lazy" decoding="async" data-i18n-alt="sketch_bear_alt">
                <figcaption>
                    <p data-i18n="sketch_bear"><?= e($t('es', 'sketch_bear')) ?></p>
                </figcaption>
            </figure>
        </section>

        <section id="ganar" class="rule-section">
            <h2 data-i18n="win_h2"><?= e($t('es', 'win_h2')) ?></h2>
            <p data-i18n="win_p"><?= e($t('es', 'win_p')) ?></p>
        </section>
    </main>

    <footer class="site-footer">
        <p data-i18n="footer"><?= e($t('es', 'footer')) ?></p>
        <p class="credit" data-i18n="footer_credit"><?= e($t('es', 'footer_credit')) ?></p>
        <p><a href="/ur/historia/" data-i18n="nav_history"><?= e($t('es', 'nav_history')) ?></a></p>
    </footer>

    <script>
        window.UR_COPY = <?= json_encode($copy, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="/ur/assets/js/ur.js" defer></script>
</body>
</html>