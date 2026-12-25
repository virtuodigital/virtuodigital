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
?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($t($lang, $metaTitleKey)) ?></title>
    <meta name="description" content="<?= e($t($lang, $metaDescKey)) ?>">
    <meta name="color-scheme" content="light dark">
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