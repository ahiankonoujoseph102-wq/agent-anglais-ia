// L'élève parle pendant que le professeur parle : le professeur s'arrête et l'écoute (comme « Interrompre le
// professeur », sans toucher le bouton). Décidé dans le navigateur, d'après le seul NIVEAU du micro (après
// l'annulation d'écho du téléphone) comparé à ce que la voix du professeur laisse revenir dans le micro (écho) :
// - le couplage de l'écho (niveau du micro ÷ niveau de la voix) est appris pendant que le professeur parle ;
// - une voix de l'élève = un niveau nettement au-dessus de cet écho et d'un minimum, tenu `sustainMs` ;
// - jamais dans les `graceMs` premières millisecondes d'une réponse (l'annulation d'écho s'adapte) ;
// - fausse alerte (l'élève ne parle pas juste après) : comptée ; après `maxFalse`, plus rien dans cette séance.

const median = (values) => {
    if (values.length === 0) {
        return 0;
    }

    const sorted = [...values].sort((a, b) => a - b);

    return sorted[Math.floor(sorted.length / 2)];
};

export class BargeIn {
    constructor({ minLevel = 0.05, echoRatio = 4, sustainMs = 450, graceMs = 700, maxFalse = 2, confirmMs = 2500, voiceHoldMs = 300, learnMs = 4000 } = {}) {
        Object.assign(this, { minLevel, echoRatio, sustainMs, graceMs, maxFalse, confirmMs, voiceHoldMs, learnMs });
        this.ratios = [];
        this.voices = [];
        this.talkingSince = null;
        this.aboveSince = null;
        this.firedAt = null;
        this.falseCount = 0;
        this.disabled = false;
    }

    /** Plus grand niveau de la voix sur les `voiceHoldMs` dernières millisecondes (l'écho arrive un peu après). */
    heldVoice(now) {
        this.voices = this.voices.filter((v) => now - v.at <= this.voiceHoldMs);

        return this.voices.reduce((max, v) => Math.max(max, v.level), 0);
    }

    /** Seuil au-dessus duquel le micro entend l'élève, et non l'écho du professeur. */
    threshold(now) {
        const coupling = median(this.ratios.map((r) => r.value));

        return Math.max(this.minLevel, this.echoRatio * coupling * this.heldVoice(now));
    }

    /** Le professeur ne parle pas : rien à surveiller. */
    idle() {
        this.talkingSince = null;
        this.aboveSince = null;
    }

    /**
     * @param {number} now         millisecondes
     * @param {number} micLevel    niveau efficace du micro (0 à 1)
     * @param {number} voiceLevel  niveau efficace de la voix du professeur (0 à 1)
     * @return {boolean} vrai : interrompre le professeur maintenant
     */
    update(now, micLevel, voiceLevel) {
        this.talkingSince ??= now;
        this.voices.push({ at: now, level: voiceLevel });
        this.settle(now);

        const threshold = this.threshold(now);
        const held = this.heldVoice(now);

        const inGrace = now - this.talkingSince < this.graceMs;

        // Couplage appris au début de la réponse, puis seulement quand le micro reste sous le seuil (de l'écho).
        if (held > 0.02 && (inGrace || micLevel < threshold)) {
            this.ratios.push({ at: now, value: micLevel / held });
            this.ratios = this.ratios.filter((r) => now - r.at <= this.learnMs).slice(-200);
        }

        if (this.disabled || this.firedAt !== null || inGrace || micLevel < threshold) {
            this.aboveSince = null;

            return false;
        }

        this.aboveSince ??= now;

        if (now - this.aboveSince < this.sustainMs) {
            return false;
        }

        this.firedAt = now;
        this.aboveSince = null;

        return true;
    }

    /** L'élève parle (détection de la parole quand c'est son tour) : l'interruption était juste. */
    learnerSpoke(now) {
        if (this.firedAt !== null && now - this.firedAt <= this.confirmMs) {
            this.firedAt = null;
            this.falseCount = 0;
        }
    }

    /** Interruption sans parole de l'élève ensuite : fausse alerte comptée. */
    settle(now) {
        if (this.firedAt !== null && now - this.firedAt > this.confirmMs) {
            this.firedAt = null;
            this.falseCount += 1;
            this.disabled = this.falseCount >= this.maxFalse;
        }
    }
}
