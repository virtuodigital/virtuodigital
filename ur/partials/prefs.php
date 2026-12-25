<?php

declare(strict_types=1);

if (!defined('UR_PAGE')) {
    http_response_code(403);
    exit;
}

/** @var callable(string, string): string $t */
/** @var string $lang */
?>
            <div class="prefs-dropdown">
                <button
                    type="button"
                    class="prefs-trigger"
                    data-prefs-trigger
                    aria-expanded="false"
                    aria-controls="ur-prefs-panel"
                    aria-haspopup="menu"
                    aria-label="<?= e($t($lang, 'settings_label')) ?>">
                    <svg class="prefs-icon" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M19.14 12.94c.04-.31.06-.63.06-.94s-.02-.63-.06-.94l2.03-1.58a.49.49 0 0 0 .12-.63l-1.92-3.32a.49.49 0 0 0-.59-.22l-2.39.96a7.02 7.02 0 0 0-1.63-.94l-.36-2.53A.484.484 0 0 0 14 2h-3.84c-.24 0-.44.17-.48.41l-.36 2.53c-.59.24-1.13.56-1.63.94l-2.39-.96a.49.49 0 0 0-.59.22L2.74 8.87c-.12.21-.08.47.12.63l2.03 1.58c-.04.31-.06.63-.06.94s.02.63.06.94l-2.03 1.58a.49.49 0 0 0-.12.63l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.04.7 1.63.94l.36 2.53c.05.24.24.41.48.41H14c.24 0 .44-.17.48-.41l.36-2.53c.59-.24 1.13-.56 1.63-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.63l-2.01-1.58ZM12 15.5A3.5 3.5 0 1 1 12 8.5a3.5 3.5 0 0 1 0 7Z"/>
                    </svg>
                    <span class="visually-hidden" data-i18n="settings_label"><?= e($t($lang, 'settings_label')) ?></span>
                </button>
                <div
                    id="ur-prefs-panel"
                    class="prefs-panel"
                    role="menu"
                    data-i18n-aria="prefs_panel_label"
                    aria-label="<?= e($t($lang, 'prefs_panel_label')) ?>"
                    hidden>
                    <fieldset class="pref-group">
                        <legend data-i18n="controls_lang"><?= e($t($lang, 'controls_lang')) ?></legend>
                        <div class="pref-toggles" role="group">
                            <button type="button" class="pref-toggle is-active" data-set-lang="es" aria-pressed="true">ES</button>
                            <button type="button" class="pref-toggle" data-set-lang="en" aria-pressed="false">EN</button>
                        </div>
                    </fieldset>
                    <fieldset class="pref-group">
                        <legend data-i18n="controls_theme"><?= e($t($lang, 'controls_theme')) ?></legend>
                        <div class="pref-toggles" role="group">
                            <button type="button" class="pref-toggle" data-set-theme="light" aria-pressed="false" data-i18n="theme_light"><?= e($t($lang, 'theme_light')) ?></button>
                            <button type="button" class="pref-toggle" data-set-theme="dark" aria-pressed="false" data-i18n="theme_dark"><?= e($t($lang, 'theme_dark')) ?></button>
                        </div>
                    </fieldset>
                </div>
            </div>