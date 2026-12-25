<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

send_security_headers();
header('Content-Type: text/html; charset=UTF-8');

/** @var array<string, array<string, string>> $copy */
$copy = require __DIR__ . '/strings.php';
$t = static fn(string $lang, string $key): string => $copy[$lang][$key] ?? '';

$langs = ['es', 'en'];
?>
<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($t('es', 'meta_title')) ?></title>
    <meta name="description" content="<?= e($t('es', 'meta_description')) ?>">
    <meta name="color-scheme" content="light dark">
    <link rel="stylesheet" href="/ur/assets/css/ur.css">
    <script>
        (function () {
            var kLang = 'virtuodigital-ur-lang';
            var kTheme = 'virtuodigital-ur-theme';
            var lang = localStorage.getItem(kLang);
            var theme = localStorage.getItem(kTheme);
            if (lang === 'en' || lang === 'es') {
                document.documentElement.lang = lang;
            }
            if (theme === 'light' || theme === 'dark') {
                document.documentElement.setAttribute('data-theme', theme);
            } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
</head>
<body>
    <a class="skip" href="#contenido" data-i18n="skip"><?= e($t('es', 'skip')) ?></a>

    <header class="site-header">
        <div class="header-top">
            <div class="brand">
                <p class="kicker" data-i18n="kicker"><?= e($t('es', 'kicker')) ?></p>
                <h1 data-i18n="title"><?= e($t('es', 'title')) ?></h1>
            </div>
            <div class="prefs-menu">
                <button
                    type="button"
                    class="prefs-trigger"
                    data-prefs-trigger
                    aria-expanded="false"
                    aria-controls="ur-prefs-panel"
                    aria-haspopup="true"
                    aria-label="<?= e($t('es', 'settings_label')) ?>">
                    <svg class="prefs-icon" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M19.14 12.94c.04-.31.06-.63.06-.94s-.02-.63-.06-.94l2.03-1.58a.49.49 0 0 0 .12-.63l-1.92-3.32a.49.49 0 0 0-.59-.22l-2.39.96a7.02 7.02 0 0 0-1.63-.94l-.36-2.53A.484.484 0 0 0 14 2h-3.84c-.24 0-.44.17-.48.41l-.36 2.53c-.59.24-1.13.56-1.63.94l-2.39-.96a.49.49 0 0 0-.59.22L2.74 8.87c-.12.21-.08.47.12.63l2.03 1.58c-.04.31-.06.63-.06.94s.02.63.06.94l-2.03 1.58a.49.49 0 0 0-.12.63l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.04.7 1.63.94l.36 2.53c.05.24.24.41.48.41H14c.24 0 .44-.17.48-.41l.36-2.53c.59-.24 1.13-.56 1.63-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.63l-2.01-1.58ZM12 15.5A3.5 3.5 0 1 1 12 8.5a3.5 3.5 0 0 1 0 7Z"/>
                    </svg>
                    <span class="visually-hidden" data-i18n="settings_label"><?= e($t('es', 'settings_label')) ?></span>
                </button>
                <div
                    id="ur-prefs-panel"
                    class="prefs-panel"
                    role="region"
                    data-i18n-aria="prefs_panel_label"
                    aria-label="<?= e($t('es', 'prefs_panel_label')) ?>"
                    hidden>
                    <fieldset class="pref-group">
                        <legend data-i18n="controls_lang"><?= e($t('es', 'controls_lang')) ?></legend>
                        <div class="pill-group" role="group">
                            <button type="button" class="pill is-active" data-set-lang="es" aria-pressed="true">ES</button>
                            <button type="button" class="pill" data-set-lang="en" aria-pressed="false">EN</button>
                        </div>
                    </fieldset>
                    <fieldset class="pref-group">
                        <legend data-i18n="controls_theme"><?= e($t('es', 'controls_theme')) ?></legend>
                        <div class="pill-group" role="group">
                            <button type="button" class="pill" data-set-theme="light" aria-pressed="false" data-i18n="theme_light"><?= e($t('es', 'theme_light')) ?></button>
                            <button type="button" class="pill" data-set-theme="dark" aria-pressed="false" data-i18n="theme_dark"><?= e($t('es', 'theme_dark')) ?></button>
                        </div>
                    </fieldset>
                </div>
            </div>
        </div>

        <figure class="hero">
            <img src="/ur/assets/img/hero.jpg" width="1600" height="1067" alt="" data-i18n-alt="title">
            <figcaption>
                <p data-i18n="hero_caption"><?= e($t('es', 'hero_caption')) ?></p>
                <p class="note" data-i18n="dice_note"><?= e($t('es', 'dice_note')) ?></p>
            </figcaption>
        </figure>

        <p class="lede" data-i18n="lede"><?= e($t('es', 'lede')) ?></p>

        <nav class="toc" aria-label="Secciones">
            <a href="#tablero" data-i18n="nav_board"><?= e($t('es', 'nav_board')) ?></a>
            <a href="#preparacion" data-i18n="nav_setup"><?= e($t('es', 'nav_setup')) ?></a>
            <a href="#jugar" data-i18n="nav_play"><?= e($t('es', 'nav_play')) ?></a>
            <a href="#ganar" data-i18n="nav_win"><?= e($t('es', 'nav_win')) ?></a>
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
        </section>

        <section id="preparacion" class="rule-section">
            <h2 data-i18n="setup_h2"><?= e($t('es', 'setup_h2')) ?></h2>
            <ul class="rule-list">
                <li data-i18n="setup_li1"><?= e($t('es', 'setup_li1')) ?></li>
                <li data-i18n="setup_li2"><?= e($t('es', 'setup_li2')) ?></li>
                <li data-i18n="setup_li3"><?= e($t('es', 'setup_li3')) ?></li>
                <li data-i18n="setup_li4"><?= e($t('es', 'setup_li4')) ?></li>
            </ul>
            <aside class="sketch-slot" aria-label="Boceto">
                <div class="sketch-frame" role="img" aria-hidden="true"></div>
                <p class="sketch-caption" data-i18n="sketch_enter"><?= e($t('es', 'sketch_enter')) ?></p>
            </aside>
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
                <li data-i18n="move_li4"><?= e($t('es', 'move_li4')) ?></li>
            </ul>

            <h2 data-i18n="rosette_h2"><?= e($t('es', 'rosette_h2')) ?></h2>
            <ul class="rule-list">
                <li data-i18n="rosette_li1"><?= e($t('es', 'rosette_li1')) ?></li>
                <li data-i18n="rosette_li2"><?= e($t('es', 'rosette_li2')) ?></li>
                <li data-i18n="rosette_li3"><?= e($t('es', 'rosette_li3')) ?></li>
            </ul>
            <aside class="sketch-slot" aria-label="Boceto">
                <div class="sketch-frame" role="img" aria-hidden="true"></div>
                <p class="sketch-caption" data-i18n="sketch_rosette"><?= e($t('es', 'sketch_rosette')) ?></p>
            </aside>

            <h2 data-i18n="capture_h2"><?= e($t('es', 'capture_h2')) ?></h2>
            <p data-i18n="capture_p1"><?= e($t('es', 'capture_p1')) ?></p>
            <p data-i18n="capture_p2"><?= e($t('es', 'capture_p2')) ?></p>
            <aside class="sketch-slot" aria-label="Boceto">
                <div class="sketch-frame" role="img" aria-hidden="true"></div>
                <p class="sketch-caption" data-i18n="sketch_capture"><?= e($t('es', 'sketch_capture')) ?></p>
            </aside>

            <h2 data-i18n="bear_h2"><?= e($t('es', 'bear_h2')) ?></h2>
            <p data-i18n="bear_p1"><?= e($t('es', 'bear_p1')) ?></p>
            <p data-i18n="bear_p2"><?= e($t('es', 'bear_p2')) ?></p>
            <aside class="sketch-slot" aria-label="Boceto">
                <div class="sketch-frame" role="img" aria-hidden="true"></div>
                <p class="sketch-caption" data-i18n="sketch_bear"><?= e($t('es', 'sketch_bear')) ?></p>
            </aside>
        </section>

        <section id="ganar" class="rule-section">
            <h2 data-i18n="win_h2"><?= e($t('es', 'win_h2')) ?></h2>
            <p data-i18n="win_p"><?= e($t('es', 'win_p')) ?></p>
        </section>
    </main>

    <footer class="site-footer">
        <p data-i18n="footer"><?= e($t('es', 'footer')) ?></p>
        <p class="credit" data-i18n="footer_credit"><?= e($t('es', 'footer_credit')) ?></p>
    </footer>

    <script>
        window.UR_COPY = <?= json_encode($copy, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="/ur/assets/js/ur.js" defer></script>
</body>
</html>