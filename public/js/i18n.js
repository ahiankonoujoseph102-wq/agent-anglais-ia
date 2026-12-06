/**
 * Textes des scripts dans la langue du site. Les textes sont écrits en français dans le code (comme les vues) ;
 * sur une page anglaise ou allemande, le gabarit ajoute leurs traductions (<script id="i18n-strings">, lang/js/*.json).
 * t('Il vous reste :minutes minutes', { minutes: 3 }) : même syntaxe que __() de Laravel.
 */
let strings = null;

function load() {
    if (strings === null) {
        try {
            const node = globalThis.document?.getElementById('i18n-strings');
            strings = node ? JSON.parse(node.textContent || '{}') : {};
        } catch {
            strings = {};
        }
    }

    return strings;
}

export function t(text, params = {}) {
    let out = load()[text] ?? text;

    for (const [key, value] of Object.entries(params)) {
        out = out.split(`:${key}`).join(String(value));
    }

    return out;
}

/** Langue du site (attribut lang de la page). */
export function locale() {
    return (globalThis.document?.documentElement?.lang || 'fr').slice(0, 2);
}
