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

            <figure class="board-diagram">
                <h3 class="diagram-title" data-i18n="diagram_title"><?= e($t('es', 'diagram_title')) ?></h3>
                <div class="diagram-wrap">
                <svg viewBox="0 0 520 340" role="img" aria-labelledby="diagram-title-svg" preserveAspectRatio="xMidYMid meet">
                    <title id="diagram-title-svg">Royal Game of Ur path</title>
                    <defs>
                        <marker id="arrow" markerWidth="8" markerHeight="8" refX="6" refY="4" orient="auto">
                            <path d="M0,0 L8,4 L0,8 z" fill="currentColor"/>
                        </marker>
                    </defs>
                    <g class="svg-board">
                        <!-- Top arm (player A far / exit) 13-16 -->
                        <g transform="translate(120,24)">
                            <rect class="sq exit" x="0" y="0" width="44" height="44" rx="4"/><text x="22" y="28" text-anchor="middle">13</text>
                            <rect class="sq rosette exit" x="52" y="0" width="44" height="44" rx="4"/><text x="74" y="24" text-anchor="middle">✿</text><text x="74" y="38" text-anchor="middle" font-size="9">14</text>
                            <rect class="sq" x="104" y="0" width="44" height="44" rx="4"/><text x="126" y="28" text-anchor="middle">15</text>
                            <rect class="sq" x="156" y="0" width="44" height="44" rx="4"/><text x="178" y="28" text-anchor="middle">16</text>
                        </g>
                        <!-- Middle shared 5-12 -->
                        <g transform="translate(24,120)">
                            <rect class="sq shared" x="0" y="0" width="44" height="44" rx="4"/><text x="22" y="28" text-anchor="middle">5</text>
                            <rect class="sq shared" x="52" y="0" width="44" height="44" rx="4"/><text x="74" y="28" text-anchor="middle">6</text>
                            <rect class="sq shared" x="104" y="0" width="44" height="44" rx="4"/><text x="126" y="28" text-anchor="middle">7</text>
                            <rect class="sq shared rosette" x="156" y="0" width="44" height="44" rx="4"/><text x="178" y="24" text-anchor="middle">✿</text><text x="178" y="38" text-anchor="middle" font-size="9">8</text>
                            <rect class="sq shared" x="208" y="0" width="44" height="44" rx="4"/><text x="230" y="28" text-anchor="middle">9</text>
                            <rect class="sq shared" x="260" y="0" width="44" height="44" rx="4"/><text x="282" y="28" text-anchor="middle">10</text>
                            <rect class="sq shared" x="312" y="0" width="44" height="44" rx="4"/><text x="334" y="28" text-anchor="middle">11</text>
                            <rect class="sq shared" x="364" y="0" width="44" height="44" rx="4"/><text x="386" y="28" text-anchor="middle">12</text>
                        </g>
                        <!-- Bottom arm (player A entry) 1-4 -->
                        <g transform="translate(120,216)">
                            <rect class="sq entry" x="0" y="0" width="44" height="44" rx="4"/><text x="22" y="28" text-anchor="middle">1</text>
                            <rect class="sq entry" x="52" y="0" width="44" height="44" rx="4"/><text x="74" y="28" text-anchor="middle">2</text>
                            <rect class="sq entry" x="104" y="0" width="44" height="44" rx="4"/><text x="126" y="28" text-anchor="middle">3</text>
                            <rect class="sq entry rosette" x="156" y="0" width="44" height="44" rx="4"/><text x="178" y="24" text-anchor="middle">✿</text><text x="178" y="38" text-anchor="middle" font-size="9">4</text>
                        </g>
                        <!-- Path arrows for player A -->
                        <path class="path-arrow" d="M 142 260 H 298" marker-end="url(#arrow)"/>
                        <path class="path-arrow" d="M 320 238 V 142" marker-end="url(#arrow)"/>
                        <path class="path-arrow" d="M 298 142 H 48" marker-end="url(#arrow)"/>
                        <path class="path-arrow" d="M 48 142 V 238" marker-end="url(#arrow)"/>
                        <path class="path-arrow" d="M 142 96 H 298" marker-end="url(#arrow)"/>
                    </g>
                </svg>
                </div>
                <ul class="diagram-legend">
                    <li><span class="swatch entry"></span> <span data-i18n="diagram_legend_entry"><?= e($t('es', 'diagram_legend_entry')) ?></span></li>
                    <li><span class="swatch shared"></span> <span data-i18n="diagram_legend_shared"><?= e($t('es', 'diagram_legend_shared')) ?></span></li>
                    <li><span class="swatch rosette"></span> <span data-i18n="diagram_legend_rosette"><?= e($t('es', 'diagram_legend_rosette')) ?></span></li>
                    <li><span class="swatch exit"></span> <span data-i18n="diagram_legend_exit"><?= e($t('es', 'diagram_legend_exit')) ?></span></li>
                </ul>
                <figcaption data-i18n="diagram_caption"><?= e($t('es', 'diagram_caption')) ?></figcaption>
            </figure>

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

            <figure class="sketch-figure">
                <img src="<?= e($sketch('enter.jpg')) ?>" width="1024" height="768" loading="lazy" decoding="async" data-i18n-alt="sketch_enter_alt">
                <figcaption>
                    <p data-i18n="sketch_enter"><?= e($t('es', 'sketch_enter')) ?></p>
                </figcaption>
            </figure>

            <h2 data-i18n="move_h2"><?= e($t('es', 'move_h2')) ?></h2>
            <ul class="rule-list">
                <li data-i18n="move_li1"><?= e($t('es', 'move_li1')) ?></li>
                <li data-i18n="move_li2"><?= e($t('es', 'move_li2')) ?></li>
                <li data-i18n="move_li3"><?= e($t('es', 'move_li3')) ?></li>
                <li data-i18n="move_li4"><?= e($t('es', 'move_li4')) ?></li>
            </ul>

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