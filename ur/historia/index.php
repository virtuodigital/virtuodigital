<?php

declare(strict_types=1);

define('UR_PAGE', true);

require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';

send_security_headers();
header('Content-Type: text/html; charset=UTF-8');

/** @var array<string, array<string, string>> $copy */
$copy = require __DIR__ . '/strings.php';
$lang = 'es';
$t = static fn(string $l, string $key): string => $copy[$l][$key] ?? '';
$urRoot = '/ur';
$metaTitleKey = 'meta_title';
$metaDescKey = 'meta_description';

$img = static fn(string $file): string => $urRoot . '/assets/img/history/' . $file;
?>
<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
<?php require dirname(__DIR__) . '/partials/head.php'; ?>
</head>
<body>
    <a class="skip" href="#contenido" data-i18n="skip"><?= e($t($lang, 'skip')) ?></a>

    <header class="site-header">
        <div class="header-top">
            <div class="brand">
                <p class="kicker" data-i18n="kicker"><?= e($t($lang, 'kicker')) ?></p>
                <h1 data-i18n="title"><?= e($t($lang, 'title')) ?></h1>
            </div>
<?php require dirname(__DIR__) . '/partials/prefs.php'; ?>
        </div>

        <p class="lede" data-i18n="lede"><?= e($t($lang, 'lede')) ?></p>

        <nav class="toc" aria-label="Secciones">
            <a href="/ur/" data-i18n="link_rules"><?= e($t($lang, 'link_rules')) ?></a>
            <a href="#hallazgos" data-i18n="nav_found"><?= e($t($lang, 'nav_found')) ?></a>
            <a href="#tablilla" data-i18n="nav_tablet"><?= e($t($lang, 'nav_tablet')) ?></a>
            <a href="#hoy" data-i18n="nav_today"><?= e($t($lang, 'nav_today')) ?></a>
            <a href="#cronologia" data-i18n="nav_timeline"><?= e($t($lang, 'nav_timeline')) ?></a>
        </nav>
    </header>

    <main id="contenido" class="content">
        <section id="hallazgos" class="rule-section">
            <h2 data-i18n="found_h2"><?= e($t($lang, 'found_h2')) ?></h2>
            <p data-i18n="found_p1"><?= e($t($lang, 'found_p1')) ?></p>
            <p data-i18n="found_p2"><?= e($t($lang, 'found_p2')) ?></p>

            <div class="hist-aside">
                <h3 data-i18n="no_excavation_title"><?= e($t($lang, 'no_excavation_title')) ?></h3>
                <p data-i18n="no_excavation_p"><?= e($t($lang, 'no_excavation_p')) ?></p>
            </div>
            <div class="hist-aside">
                <h3 data-i18n="no_cemetery_title"><?= e($t($lang, 'no_cemetery_title')) ?></h3>
                <p data-i18n="no_cemetery_p"><?= e($t($lang, 'no_cemetery_p')) ?></p>
            </div>

            <figure class="hist-figure">
                <img src="<?= e($img('ziggurat-of-ur-tla2006-public-domain.jpg')) ?>" alt="" width="1200" height="800" loading="lazy">
                <figcaption>
                    <p data-i18n="img_zig1_cap"><?= e($t($lang, 'img_zig1_cap')) ?></p>
                    <p class="credit" data-i18n="img_zig1_credit"><?= e($t($lang, 'img_zig1_credit')) ?></p>
                </figcaption>
            </figure>
            <figure class="hist-figure">
                <img src="<?= e($img('ziggurat-of-ur-aziz1005-cc-by-3.jpg')) ?>" alt="" width="1936" height="1548" loading="lazy" decoding="async">
                <figcaption>
                    <p data-i18n="img_zig2_cap"><?= e($t($lang, 'img_zig2_cap')) ?></p>
                    <p class="credit" data-i18n="img_zig2_credit"><?= e($t($lang, 'img_zig2_credit')) ?></p>
                </figcaption>
            </figure>

            <h2 data-i18n="boards_h2"><?= e($t($lang, 'boards_h2')) ?></h2>
            <p data-i18n="boards_p1"><?= e($t($lang, 'boards_p1')) ?></p>
            <p data-i18n="boards_p2"><?= e($t($lang, 'boards_p2')) ?></p>

            <figure class="hist-figure">
                <img src="<?= e($img('board-british-museum-babelstone-cc0.jpg')) ?>" alt="" width="1200" height="900" loading="lazy">
                <figcaption>
                    <p data-i18n="img_board1_cap"><?= e($t($lang, 'img_board1_cap')) ?></p>
                    <p class="credit" data-i18n="img_board1_credit"><?= e($t($lang, 'img_board1_credit')) ?></p>
                </figcaption>
            </figure>
            <figure class="hist-figure">
                <img src="<?= e($img('board-british-museum-szilas-cc-by-sa-4.jpg')) ?>" alt="" width="1200" height="900" loading="lazy">
                <figcaption>
                    <p data-i18n="img_board2_cap"><?= e($t($lang, 'img_board2_cap')) ?></p>
                    <p class="credit" data-i18n="img_board2_credit"><?= e($t($lang, 'img_board2_credit')) ?></p>
                </figcaption>
            </figure>
        </section>

        <section id="tablilla" class="rule-section">
            <h2 data-i18n="tablet_h2"><?= e($t($lang, 'tablet_h2')) ?></h2>
            <p data-i18n="tablet_p1"><?= e($t($lang, 'tablet_p1')) ?></p>
            <p data-i18n="tablet_p2"><?= e($t($lang, 'tablet_p2')) ?></p>
            <p data-i18n="tablet_p3"><?= e($t($lang, 'tablet_p3')) ?></p>
            <figure class="hist-figure">
                <img src="<?= e($img('rules-tablet-bm-33333b-fae-cc-by-sa-3.jpg')) ?>" alt="" width="1200" height="900" loading="lazy">
                <figcaption>
                    <p data-i18n="img_tablet_cap"><?= e($t($lang, 'img_tablet_cap')) ?></p>
                    <p class="credit" data-i18n="img_tablet_credit"><?= e($t($lang, 'img_tablet_credit')) ?></p>
                </figcaption>
            </figure>

            <h2 data-i18n="finkel_h2"><?= e($t($lang, 'finkel_h2')) ?></h2>
            <p data-i18n="finkel_p1"><?= e($t($lang, 'finkel_p1')) ?></p>
            <p data-i18n="finkel_p2"><?= e($t($lang, 'finkel_p2')) ?></p>
            <figure class="hist-figure hist-figure--portrait">
                <img src="<?= e($img('irving-finkel-2015-adam-szedlak-cc-by-2.jpg')) ?>" alt="" width="800" height="1200" loading="lazy">
                <figcaption>
                    <p data-i18n="img_finkel_cap"><?= e($t($lang, 'img_finkel_cap')) ?></p>
                    <p class="credit" data-i18n="img_finkel_credit"><?= e($t($lang, 'img_finkel_credit')) ?></p>
                </figcaption>
            </figure>
        </section>

        <section id="hoy" class="rule-section">
            <h2 data-i18n="today_h2"><?= e($t($lang, 'today_h2')) ?></h2>
            <ul class="rule-list">
                <li data-i18n="today_li1"><?= e($t($lang, 'today_li1')) ?></li>
                <li data-i18n="today_li2"><?= e($t($lang, 'today_li2')) ?></li>
                <li data-i18n="today_li3"><?= e($t($lang, 'today_li3')) ?></li>
            </ul>
        </section>

        <section id="cronologia" class="rule-section">
            <h2 data-i18n="timeline_h2"><?= e($t($lang, 'timeline_h2')) ?></h2>
            <div class="timeline-wrap">
                <table class="timeline">
                    <thead>
                        <tr>
                            <th scope="col" data-i18n="timeline_th_when"><?= e($t($lang, 'timeline_th_when')) ?></th>
                            <th scope="col" data-i18n="timeline_th_what"><?= e($t($lang, 'timeline_th_what')) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td data-i18n="timeline_r1_when"><?= e($t($lang, 'timeline_r1_when')) ?></td>
                            <td data-i18n="timeline_r1_what"><?= e($t($lang, 'timeline_r1_what')) ?></td>
                        </tr>
                        <tr>
                            <td data-i18n="timeline_r2_when"><?= e($t($lang, 'timeline_r2_when')) ?></td>
                            <td data-i18n="timeline_r2_what"><?= e($t($lang, 'timeline_r2_what')) ?></td>
                        </tr>
                        <tr>
                            <td data-i18n="timeline_r3_when"><?= e($t($lang, 'timeline_r3_when')) ?></td>
                            <td data-i18n="timeline_r3_what"><?= e($t($lang, 'timeline_r3_what')) ?></td>
                        </tr>
                        <tr>
                            <td data-i18n="timeline_r4_when"><?= e($t($lang, 'timeline_r4_when')) ?></td>
                            <td data-i18n="timeline_r4_what"><?= e($t($lang, 'timeline_r4_what')) ?></td>
                        </tr>
                        <tr>
                            <td data-i18n="timeline_r5_when"><?= e($t($lang, 'timeline_r5_when')) ?></td>
                            <td data-i18n="timeline_r5_what"><?= e($t($lang, 'timeline_r5_what')) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rule-section hist-images-about" aria-labelledby="images-about-heading">
            <h2 id="images-about-heading" data-i18n="images_about_h2"><?= e($t($lang, 'images_about_h2')) ?></h2>
            <p data-i18n="images_about_p"><?= e($t($lang, 'images_about_p')) ?></p>
        </section>
    </main>

    <footer class="site-footer">
        <p data-i18n="footer"><?= e($t($lang, 'footer')) ?></p>
        <p><a href="/ur/" data-i18n="footer_rules"><?= e($t($lang, 'footer_rules')) ?></a></p>
    </footer>

    <script>
        window.UR_COPY = <?= json_encode($copy, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="/ur/assets/js/ur.js" defer></script>
</body>
</html>