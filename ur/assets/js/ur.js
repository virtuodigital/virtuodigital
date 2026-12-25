const STORAGE_LANG = 'virtuodigital-ur-lang';
const STORAGE_THEME = 'virtuodigital-ur-theme';

/** @type {Record<string, Record<string, string>>} */
const copy = window.UR_COPY ?? {};

const prefsTrigger = document.querySelector('[data-prefs-trigger]');
const prefsPanel = document.querySelector('#ur-prefs-panel');

function resolveTheme() {
    const stored = localStorage.getItem(STORAGE_THEME);
    if (stored === 'light' || stored === 'dark') {
        return stored;
    }
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

function resolveLang() {
    const stored = localStorage.getItem(STORAGE_LANG);
    return stored === 'en' || stored === 'es' ? stored : 'es';
}

function isPrefsOpen() {
    return prefsPanel instanceof HTMLElement && !prefsPanel.hidden;
}

function updatePrefsTriggerLabel(lang) {
    if (!(prefsTrigger instanceof HTMLButtonElement)) {
        return;
    }
    const strings = copy[lang];
    if (!strings) {
        return;
    }
    const key = isPrefsOpen() ? 'settings_close' : 'settings_label';
    const label = strings[key] ?? strings.settings_label ?? '';
    if (label !== '') {
        prefsTrigger.setAttribute('aria-label', label);
    }
}

function setPrefsOpen(open) {
    if (!(prefsTrigger instanceof HTMLButtonElement) || !(prefsPanel instanceof HTMLElement)) {
        return;
    }
    prefsPanel.hidden = !open;
    prefsTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    updatePrefsTriggerLabel(resolveLang());
}

function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem(STORAGE_THEME, theme);
    document.querySelectorAll('[data-set-theme]').forEach((button) => {
        if (!(button instanceof HTMLButtonElement)) {
            return;
        }
        const active = button.getAttribute('data-set-theme') === theme;
        button.classList.toggle('is-active', active);
        button.setAttribute('aria-pressed', active ? 'true' : 'false');
    });
}

function applyLang(lang) {
    const strings = copy[lang];
    if (!strings) {
        return;
    }

    document.documentElement.lang = lang;
    localStorage.setItem(STORAGE_LANG, lang);

    if (strings.meta_title) {
        document.title = strings.meta_title;
    }
    const meta = document.querySelector('meta[name="description"]');
    if (meta instanceof HTMLMetaElement && strings.meta_description) {
        meta.content = strings.meta_description;
    }

    document.querySelectorAll('meta[data-share-key]').forEach((node) => {
        if (!(node instanceof HTMLMetaElement)) {
            return;
        }
        const key = node.getAttribute('data-share-key');
        if (!key || !(key in strings)) {
            return;
        }
        node.content = strings[key];
    });

    const ogLocale = document.querySelector('meta[data-share-locale]');
    if (ogLocale instanceof HTMLMetaElement) {
        ogLocale.content = lang === 'en' ? 'en_US' : 'es_MX';
    }

    document.querySelectorAll('[data-i18n]').forEach((node) => {
        const key = node.getAttribute('data-i18n');
        if (!key || !(key in strings)) {
            return;
        }
        node.textContent = strings[key];
    });

    document.querySelectorAll('[data-i18n-alt]').forEach((node) => {
        const key = node.getAttribute('data-i18n-alt');
        if (!(node instanceof HTMLElement) || !key || !(key in strings)) {
            return;
        }
        if (node instanceof HTMLImageElement) {
            node.alt = strings[key];
        }
    });

    document.querySelectorAll('[data-i18n-aria]').forEach((node) => {
        const key = node.getAttribute('data-i18n-aria');
        if (!(node instanceof HTMLElement) || !key || !(key in strings)) {
            return;
        }
        node.setAttribute('aria-label', strings[key]);
    });

    document.querySelectorAll('[data-set-lang]').forEach((button) => {
        if (!(button instanceof HTMLButtonElement)) {
            return;
        }
        const active = button.getAttribute('data-set-lang') === lang;
        button.classList.toggle('is-active', active);
        button.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    updatePrefsTriggerLabel(lang);
}

document.querySelectorAll('[data-set-lang]').forEach((button) => {
    button.addEventListener('click', () => {
        const lang = button.getAttribute('data-set-lang');
        if (lang === 'es' || lang === 'en') {
            applyLang(lang);
        }
    });
});

document.querySelectorAll('[data-set-theme]').forEach((button) => {
    button.addEventListener('click', () => {
        const theme = button.getAttribute('data-set-theme');
        if (theme === 'light' || theme === 'dark') {
            applyTheme(theme);
        }
    });
});

if (prefsTrigger instanceof HTMLButtonElement && prefsPanel instanceof HTMLElement) {
    prefsTrigger.addEventListener('click', (event) => {
        event.stopPropagation();
        setPrefsOpen(prefsPanel.hidden);
    });

    document.addEventListener('click', (event) => {
        if (prefsPanel.hidden) {
            return;
        }
        const target = event.target;
        if (!(target instanceof Node)) {
            return;
        }
        if (prefsTrigger.contains(target) || prefsPanel.contains(target)) {
            return;
        }
        setPrefsOpen(false);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !prefsPanel.hidden) {
            setPrefsOpen(false);
            prefsTrigger.focus();
        }
    });
}

applyTheme(resolveTheme());
applyLang(resolveLang());