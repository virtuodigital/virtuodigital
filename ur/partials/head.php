<?php

declare(strict_types=1);

if (!defined('UR_PAGE')) {
    http_response_code(403);
    exit;
}

/** @var callable(string, string): string $t */
/** @var string $lang */
/** @var string $metaTitleKey */
/** @var string $metaDescKey */
/** @var string $urRoot */

$urRoot = $urRoot ?? '/ur';
$shareBase = 'https://virtuodigital.com';
$sharePath = $sharePath ?? '/ur/';
$shareImagePath = $shareImagePath ?? '/ur/assets/img/hero.jpg';
$shareCanonical = $shareBase . $sharePath;
$shareImage = $shareBase . $shareImagePath;
$shareImageWidth = $shareImageWidth ?? 1024;
$shareImageHeight = $shareImageHeight ?? 576;
$shareImageAltKey = $shareImageAltKey ?? $metaTitleKey;
$shareTitle = $t($lang, $metaTitleKey);
$shareDescription = $t($lang, $metaDescKey);
$shareImageAlt = $t($lang, $shareImageAltKey);
?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($shareTitle) ?></title>
    <meta name="description" content="<?= e($shareDescription) ?>">
    <meta name="color-scheme" content="light dark">
    <link rel="canonical" href="<?= e($shareCanonical) ?>">
    <meta property="og:title" content="<?= e($shareTitle) ?>" data-share-key="meta_title">
    <meta property="og:description" content="<?= e($shareDescription) ?>" data-share-key="meta_description">
    <meta property="og:url" content="<?= e($shareCanonical) ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?= e($shareImage) ?>">
    <meta property="og:image:alt" content="<?= e($shareImageAlt) ?>" data-share-key="<?= e($shareImageAltKey) ?>">
    <meta property="og:image:width" content="<?= e((string) $shareImageWidth) ?>">
    <meta property="og:image:height" content="<?= e((string) $shareImageHeight) ?>">
    <meta property="og:locale" content="es_MX" data-share-locale>
    <meta property="og:locale:alternate" content="en_US">
    <meta property="og:site_name" content="Virtuodigital">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($shareTitle) ?>" data-share-key="meta_title">
    <meta name="twitter:description" content="<?= e($shareDescription) ?>" data-share-key="meta_description">
    <meta name="twitter:image" content="<?= e($shareImage) ?>">
    <meta name="twitter:image:alt" content="<?= e($shareImageAlt) ?>" data-share-key="<?= e($shareImageAltKey) ?>">
    <link rel="stylesheet" href="<?= e($urRoot) ?>/assets/css/ur.css">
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