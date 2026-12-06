<?php

namespace App\Support\Languages;

use App\Models\User;

/**
 * Adapte au couple de langues d'un apprenant ce que reçoit le professeur (consignes, fonctions, indications).
 *
 * Les consignes de config/teacher.php ont été écrites pour la paire d'origine : interface française, anglais
 * appris (« English » = la langue apprise, « French » = la langue de l'élève, phrases modèles « … » en français).
 * Pour une autre paire, les NOMS de langue sont échangés en une seule passe (strtr), le bloc de l'anglais
 * américain est remplacé par la norme de la langue apprise, et un court préambule dit au professeur comment lire
 * les phrases modèles. Avec la paire d'origine, rien n'est touché : Teacher Joe reçoit exactement ce qu'il recevait.
 */
class LanguagePair
{
    public function __construct(public readonly string $target, public readonly string $support) {}

    public static function forUser(?User $user): self
    {
        return new self(Languages::targetOf($user), Languages::localeOf($user));
    }

    public function isOriginal(): bool
    {
        return $this->target === Languages::ENGLISH && $this->support === Languages::FRENCH;
    }

    public function targetName(): string
    {
        return Languages::promptName($this->target);
    }

    public function supportName(): string
    {
        return Languages::promptName($this->support);
    }

    /**
     * Texte adapté (consignes, indication, description d'une fonction).
     */
    public function adapt(string $text): string
    {
        if ($this->isOriginal() || $text === '') {
            return $text;
        }

        return strtr($text, $this->map());
    }

    /**
     * Adapte toutes les chaînes d'un tableau (indications du navigateur, déclarations de fonctions).
     *
     * @template T
     *
     * @param  T  $value
     * @return T
     */
    public function adaptAll(mixed $value): mixed
    {
        if ($this->isOriginal()) {
            return $value;
        }

        if (is_string($value)) {
            return $this->adapt($value);
        }

        if (is_array($value)) {
            foreach ($value as $key => $item) {
                // Les noms de fonctions, d'énumérations et de propriétés ne changent jamais : seulement les textes.
                $value[$key] = in_array($key, ['name', 'enum', 'type', 'required'], true) ? $item : $this->adaptAll($item);
            }
        }

        return $value;
    }

    /**
     * Préambule placé AVANT les consignes, pour une paire autre que celle d'origine.
     */
    public function preamble(): string
    {
        if ($this->isOriginal()) {
            return '';
        }

        $t = $this->targetName();
        $s = $this->supportName();
        $frenchQuotes = $this->support === Languages::FRENCH
            ? 'Model sentences written in French between « » are what you say in French, as written.'
            : "Model sentences written in French between « » are what you say in {$s}: always say them in natural {$s}, with the same meaning, never in French.";

        return <<<TXT
LANGUAGE PAIR (read this first, it applies to everything below)
- You teach {$t}. The learner's own language, the language of the site they use and of every explanation, is {$s}. The learner is not necessarily French-speaking and does not necessarily live in Africa: ask where they live and use examples from their real life.
- {$frenchQuotes}
- Classroom phrases written in English between double quotes ("Repeat after me", "Your turn", "Do you understand?", "Let's practice!", "Let's sum up!", "What's your name?", "How are you today?") are examples of what you say in the language you are speaking at that moment: say them in {$t} when you speak {$t}.
- The SITE GUIDE and LEARNER STATUS below are written in French for you: the learner sees the site in {$s}; translate the names of pages and buttons into natural {$s}, and never read French text to the learner unless they learn French or speak it.
- The learner's programme notes may be written in French or English: always explain in {$s} and teach {$t}.
TXT;
    }

    /**
     * Ligne de voix du professeur pour cette paire (remplace teacher.speaking_voice).
     */
    public function speakingVoice(): string
    {
        $t = $this->targetName();
        $s = $this->supportName();
        $origin = ['French' => 'from France', 'German' => 'from Germany', 'English' => 'with a clear General American accent'];

        return "YOUR VOICE: speak {$t} like a native speaker {$origin[$t]}, and {$s} like a native speaker {$origin[$s]}; every syllable clear, never another accent or another language (never Spanish, Portuguese or Italian); a tiny pause when you switch language.";
    }

    /**
     * Norme de la langue apprise (remplace le bloc de l'anglais américain quand on n'apprend pas l'anglais).
     */
    public function standard(): ?string
    {
        return $this->target === Languages::ENGLISH ? null : (string) config("languages.standard.{$this->target}");
    }

    private static function article(string $name): string
    {
        return in_array($name[0], ['A', 'E', 'I', 'O', 'U'], true) ? 'an' : 'a';
    }

    /**
     * Échange des noms de langue, en une seule passe (les plus longs d'abord).
     *
     * @return array<string, string>
     */
    private function map(): array
    {
        $t = $this->targetName();
        $s = $this->supportName();
        $standard = $this->target === Languages::ENGLISH ? 'American English' : 'standard '.$t;

        return [
            // Public et lieux de la paire d'origine.
            'a friendly online school that teaches English to French-speaking learners (adults, students and school pupils), first of all in Togo' => "a friendly online school that teaches {$t} to {$s}-speaking learners (adults, students and school pupils) all over the world",
            'Examples come from daily life in Togo (the Grand Marché of Lomé, zémidjans) or from international life. Never name another country yourself: only if the learner talks about it first.' => 'Examples come from the learner\'s own daily life (ask where they live) or from international life.',
            'French-speaking learners' => "{$s}-speaking learners",
            'French-speaking' => "{$s}-speaking",
            'French speakers' => "{$s} speakers",
            'francophones' => "{$s} speakers",
            'francophone' => "{$s}-speaking",
            'French from France' => $s,
            'AMERICAN English' => strtoupper($standard),
            'American English' => $standard,
            'A British form is never a mistake.' => $this->target === Languages::ENGLISH ? 'A British form is never a mistake.' : 'A regional form is never a mistake.',
            'A British form is NEVER a mistake' => $this->target === Languages::ENGLISH ? 'A British form is NEVER a mistake' : 'A regional form is NEVER a mistake',
            'a British form never lowers the level' => 'a regional form never lowers the level',
            // Articles devant un nom de langue (« an English sentence » → « a German sentence »).
            'an English' => self::article($t).' '.$t,
            'An English' => ucfirst(self::article($t)).' '.$t,
            'a French' => self::article($s).' '.$s,
            'A French' => ucfirst(self::article($s)).' '.$s,
            // Noms des langues (en une seule passe : l'anglais et le français peuvent s'échanger).
            'English' => $t,
            'ENGLISH' => strtoupper($t),
            'French' => $s,
            'FRENCH' => strtoupper($s),
        ];
    }
}
