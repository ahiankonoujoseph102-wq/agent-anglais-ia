/*
 * Tableau de la séance du jour : quel élément Teacher Joe est en train d'expliquer, et à quelle étape en est la
 * séance (leçon, pratique, conversation, bilan). Tout est déduit de la transcription de sa voix, sans appel de
 * fonction (les appels de fonction de l'API Live faisaient répéter le modèle), comme la phrase de fin de
 * l'évaluation ; l'étape suit aussi le temps écoulé quand la phrase de passage n'a pas été entendue.
 * Logique pure (BoardTracker), testée par tests/js/lesson-board.test.mjs ; affichage : BoardView.
 */
import { t as tr } from './i18n.js';

export const PHASES = ['lesson', 'practice', 'conversation', 'summary'];

export const PHASE_LABELS = {
    lesson: tr('Leçon'),
    practice: tr('Pratique'),
    conversation: tr('Conversation'),
    summary: tr('Bilan'),
};

/**
 * Annonce affichée sous le professeur quand la séance change de temps (aucun bouton : c'est lui qui mène la
 * séance). « :teacher » = nom du professeur.
 */
export const PHASE_NOTES = {
    practice: tr('Maintenant : la pratique. Répétez et complétez les phrases avec :teacher.'),
    conversation: tr('Maintenant : la conversation. Parlez avec :teacher en réutilisant la leçon.'),
    summary: tr('Maintenant : le bilan. :teacher résume ce que vous avez appris aujourd\'hui.'),
};

/** Texte de l'annonce d'un temps, ou null (début de la séance : rien à annoncer). */
export function phaseNote(phase, teacher) {
    return PHASE_NOTES[phase]?.replaceAll(':teacher', teacher) ?? null;
}

/**
 * Texte comparable : minuscules, sans accents, sans apostrophes (« let's » = « lets ») ni ponctuation.
 */
export function normalizeSpeech(text) {
    return String(text ?? '')
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .replace(/['’]/g, '')
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, ' ')
        .trim();
}

/**
 * Ce qu'il faut entendre pour allumer un élément du tableau : une phrase (ses 6 premiers mots au plus), ou
 * chaque forme d'un mot (« mother / mom », « went (go) » → « went »).
 */
export function keysFor(text, kind = 'phrase') {
    const raw = String(text ?? '');

    if (kind === 'phrase') {
        const words = normalizeSpeech(raw).split(' ').filter(Boolean);

        return words.length ? [words.slice(0, 6).join(' ')] : [];
    }

    if (kind === 'verb') {
        const forms = raw.split(/[\/,]/).map((form) => normalizeSpeech(form)).filter(Boolean);
        const keys = forms.length > 1 ? [forms.join(' ')] : [];

        // Formes assez longues pour ne pas s'allumer à tort (« went », « gone », « bought »).
        forms.slice(1).forEach((form) => { if (form.length >= 4) keys.push(form); });

        return [...new Set(keys)];
    }

    return raw
        .replace(/\([^)]*\)/g, ' ')
        .split('/')
        .map((part) => normalizeSpeech(part))
        .filter((part) => part.length >= 2);
}

export class BoardTracker {
    /**
     * @param {{id: string, kind?: string, keys: string[], span?: number}[]} items   éléments du tableau, dans l'ordre
     * @param {{phrases?: Object, starts?: Object, merged?: boolean}} phases  envoyées par le serveur (/connexion)
     * @param {number} grace  retard toléré (secondes) avant de suivre le temps quand la phrase de passage manque
     */
    constructor(items = [], phases = {}, grace = 90) {
        this.items = items.map((item) => ({ ...item, from: 0 }));
        this.grace = grace;
        this.raw = '';
        this.detected = 0;
        this.current = null;
        this.endingFrom = 0;
        this.endingSaid = false;
        this.corrections = 0;
        this.configure(phases);
    }

    configure({ phrases = {}, starts = {}, merged = false, endings = [], early_margin = 60, max_corrections = 3 } = {}) {
        this.phrases = Object.fromEntries(Object.entries(phrases).map(([phase, phrase]) => [phase, normalizeSpeech(phrase)]));
        this.phraseFrom ??= {};
        this.phraseFrom = Object.fromEntries(Object.keys(this.phrases).map((phase) => [phase, this.phraseFrom[phase] ?? 0]));
        this.starts = starts;
        this.merged = merged;
        this.endings = endings.map((phrase) => normalizeSpeech(phrase)).filter(Boolean);
        this.earlyMargin = early_margin;
        this.maxCorrections = max_corrections;
    }

    /**
     * Nouveau morceau de la transcription du professeur. Renvoie l'élément qui s'allume (ou null).
     */
    feed(text) {
        this.raw += String(text ?? '');
        // Le dernier mot peut être incomplet (« sis… ») : on ne cherche que jusqu'au dernier espace.
        const normalized = ` ${normalizeSpeech(this.raw)} `;
        const complete = /[\s.,!?;:]$/.test(this.raw) ? normalized : normalized.slice(0, normalized.trimEnd().lastIndexOf(' ') + 1);

        for (const [phase, phrase] of Object.entries(this.phrases)) {
            const at = phrase ? complete.indexOf(` ${phrase} `, this.phraseFrom[phase]) : -1;

            if (at >= 0) {
                this.phraseFrom[phase] = at + 1;
                this.detected = Math.max(this.detected, PHASES.indexOf(phase));
            }
        }

        // Au revoir (« À demain », « See you ») : noté, pour ramener le professeur à la leçon s'il est trop tôt.
        for (const ending of this.endings) {
            const at = complete.indexOf(` ${ending} `, this.endingFrom);

            if (at >= 0) {
                this.endingFrom = at + 1;
                this.endingSaid = true;
            }
        }

        // Les phrases d'abord : un mot dit à l'intérieur d'une phrase du tableau ne s'allume pas seul.
        const found = [];
        const spans = [];

        for (const item of [...this.items].sort((a, b) => (a.kind === 'phrase' ? 0 : 1) - (b.kind === 'phrase' ? 0 : 1))) {
            for (const key of item.keys) {
                // Dernière fois que le professeur l'a dit (après la précédente déjà comptée).
                const at = complete.lastIndexOf(` ${key} `);

                if (at < item.from) {
                    continue;
                }

                const end = at + (item.kind === 'phrase' ? Math.max(key.length, item.span ?? 0) : key.length);

                if (item.kind !== 'phrase' && spans.some(([from, to]) => at >= from && at < to)) {
                    item.from = at + key.length + 1;
                    continue;
                }

                if (item.kind === 'phrase') {
                    spans.push([at, end + 1]);
                }

                item.from = at + key.length + 1;
                found.push({ id: item.id, end, length: key.length });
            }
        }

        // Le dernier élément nommé s'allume ; à fin égale, le plus long (« go, went, gone » plutôt que « went »).
        let lit = null;

        for (const match of found) {
            if (lit === null || match.end > lit.end || (match.end === lit.end && match.length > lit.length)) {
                lit = match;
            }
        }

        if (lit !== null) {
            this.current = lit.id;
        }

        return lit?.id ?? null;
    }

    /**
     * Étape prévue par le temps seul (avec le retard toléré), sans tenir compte de ce que dit le professeur.
     */
    timeIndex(elapsed) {
        let byTime = 0;

        PHASES.forEach((phase, index) => {
            const start = this.starts?.[phase];

            if (index > 0 && typeof start === 'number' && elapsed >= start + (phase === 'summary' ? 0 : this.grace)) {
                byTime = Math.max(byTime, index);
            }
        });

        return byTime;
    }

    /**
     * Le professeur saute une étape trop tôt (« Let's sum up! » à la quatrième minute) ou dit au revoir bien avant le
     * bilan : renvoie l'étape où il doit revenir (d'après le temps), sinon null. Il n'a pas d'horloge : le site, si.
     * Au plus quelques fois par séance, jamais pendant le bilan prévu.
     */
    earlyMove(elapsed) {
        if (this.corrections >= this.maxCorrections) {
            return null;
        }

        const summary = this.starts?.summary;

        if (typeof summary !== 'number' || elapsed >= summary - this.earlyMargin) {
            this.endingSaid = false;

            return null;
        }

        const expected = this.timeIndex(elapsed);
        const jumped = this.detected > expected && typeof this.starts?.[PHASES[this.detected]] === 'number'
            && this.starts[PHASES[this.detected]] - elapsed > this.earlyMargin;

        if (!jumped && !this.endingSaid) {
            return null;
        }

        // L'écran revient à l'étape prévue ; la phrase de passage pourra être reconnue plus tard, à son heure.
        this.detected = Math.min(this.detected, expected);
        this.endingSaid = false;
        this.corrections += 1;

        return PHASES[this.merged && expected === 1 ? 0 : expected];
    }

    /**
     * Étape en cours : la plus avancée entre celle annoncée par le professeur et celle du temps écoulé (avec un
     * retard toléré, sauf pour le bilan, déclenché à l'heure par l'indication de fin).
     */
    phase(elapsed) {
        let index = Math.max(this.detected, this.timeIndex(elapsed));

        // Séance courte : leçon et pratique ne font qu'un.
        if (this.merged && index === 1) {
            index = 0;
        }

        return PHASES[index];
    }

    /**
     * Une seule relance douce : la conversation aurait dû commencer depuis une minute et le professeur ne l'a pas annoncée.
     */
    needsConversationNudge(elapsed) {
        const start = this.starts?.conversation;

        return typeof start === 'number' && start > 0 && this.detected < 2 && elapsed >= start + 60
            && elapsed < (this.starts?.summary ?? Infinity);
    }
}

/**
 * Position du tableau (en pixels) qui place l'élément allumé au tiers haut de sa partie visible.
 * Fonction pure, testée par tests/js/lesson-board.test.mjs.
 */
export function followTop(itemTop, itemHeight, viewHeight) {
    return Math.round(itemTop - Math.max(0, (viewHeight - itemHeight) / 3));
}

/**
 * Affichage du tableau (#board) : étape en cours, élément allumé, éléments déjà vus.
 */
export class BoardView {
    constructor(root, labels = PHASE_LABELS) {
        this.root = root;
        this.labels = labels;
        this.phaseEl = root.querySelector('[data-board-phase]');
        this.nowEl = root.querySelector('[data-board-now]');
        this.elements = new Map([...root.querySelectorAll('[data-board-item]')].map((el) => [el.dataset.boardItem, el]));
        this.lastPhase = null;
    }

    items() {
        return [...this.elements.values()].map((el) => ({
            id: el.dataset.boardItem,
            kind: el.dataset.kind,
            keys: keysFor(el.dataset.say, el.dataset.kind),
            // Phrase : toute sa longueur (les mots qu'elle contient ne s'allument pas seuls).
            span: normalizeSpeech(el.dataset.say).length,
            label: el.dataset.say,
        }));
    }

    light(id) {
        const el = this.elements.get(id);

        if (!el) {
            return;
        }

        this.root.querySelectorAll('.is-lit').forEach((other) => {
            other.classList.remove('is-lit');
            other.classList.add('is-seen');
        });
        el.classList.add('is-lit');
        el.classList.remove('is-seen');

        if (this.nowEl) {
            this.nowEl.textContent = el.dataset.say;
        }

        this.follow(el);
    }

    /**
     * L'élément dont parle le professeur vient tout seul au milieu du tableau : seul le tableau défile, jamais la page,
     * et l'élève n'a rien à chercher. Saut direct avec « réduire les animations ».
     */
    follow(el) {
        const body = el.closest?.('.board-body');

        if (!body || typeof body.scrollTo !== 'function') {
            return;
        }

        const top = Math.max(0, followTop(el.offsetTop, el.offsetHeight, body.clientHeight));
        const reduce = globalThis.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches;
        body.scrollTo({ top, behavior: reduce ? 'auto' : 'smooth' });
    }

    /** Change l'étape affichée ; vrai si elle a changé (la séance passe à un autre temps). */
    setPhase(phase, merged = false) {
        if (phase === this.lastPhase) {
            return false;
        }

        const changed = this.lastPhase !== null;
        this.lastPhase = phase;
        this.root.dataset.phase = phase;

        if (this.phaseEl) {
            this.phaseEl.textContent = phase === 'lesson' && merged ? tr('Leçon et pratique') : this.labels[phase];
        }

        return changed;
    }

    label(id) {
        return this.elements.get(id)?.dataset.say ?? null;
    }
}
