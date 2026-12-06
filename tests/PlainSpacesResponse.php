<?php

namespace Tests;

use App\Support\Typography;
use Illuminate\Testing\TestResponse;

/**
 * Réponse de test qui compare le texte avec des espaces ordinaires : les espaces insécables ajoutés par
 * App\Support\Typography (devant « ? ! ; : » et dans les guillemets) sont remis en espaces simples, pour que
 * les tests écrivent « Mes cours » comme dans le code. rawContent() rend la page telle qu'elle est envoyée
 * (vérifiée par tests/Feature/TypographyTest.php). Les autres espaces insécables (prix, durées) ne changent pas.
 * L'apostrophe aussi : un texte traduit (__() dans {{ }}) l'envoie en « &#039; », un texte écrit dans la vue en « ' » ;
 * le navigateur affiche la même chose, les tests comparent donc les deux formes comme une seule.
 */
class PlainSpacesResponse extends TestResponse
{
    public function getContent(): string|false
    {
        $content = $this->baseResponse->getContent();

        return is_string($content) ? self::plain($content) : $content;
    }

    public function rawContent(): string|false
    {
        return $this->baseResponse->getContent();
    }

    public static function plain(string $content): string
    {
        // Fichiers (PDF, WAV…) : jamais touchés.
        if (! mb_check_encoding($content, 'UTF-8')) {
            return $content;
        }

        $content = (string) preg_replace_callback(
            '/«'.Typography::NBSP.'([^«»\r\n]{1,'.Typography::SHORT_QUOTE.'}?)'.Typography::NBSP.'»/u',
            fn (array $match) => '«'.Typography::NBSP.str_replace(Typography::NBSP, ' ', $match[1]).Typography::NBSP.'»',
            $content,
        );

        return str_replace(
            ['&#039;', Typography::THIN.'?', Typography::THIN.'!', Typography::THIN.';', Typography::NBSP.':', '«'.Typography::NBSP, Typography::NBSP.'»'],
            ["'", ' ?', ' !', ' ;', ' :', '« ', ' »'],
            $content,
        );
    }

    /**
     * Valeurs cherchées, échappées comme le ferait Laravel, avec l'apostrophe sous sa forme simple.
     *
     * @return list<string>
     */
    private static function needles(mixed $value, bool $escape): array
    {
        return array_map(fn ($item) => str_replace('&#039;', "'", $escape ? e($item) : (string) $item), (array) $value);
    }

    public function assertSee($value, $escape = true)
    {
        return parent::assertSee(self::needles($value, $escape), false);
    }

    public function assertDontSee($value, $escape = true)
    {
        return parent::assertDontSee(self::needles($value, $escape), false);
    }

    public function assertSeeInOrder(array $values, $escape = true)
    {
        return parent::assertSeeInOrder(self::needles($values, $escape), false);
    }

    public function assertSeeText($value, $escape = true)
    {
        return parent::assertSeeText(self::needles($value, $escape), false);
    }

    public function assertDontSeeText($value, $escape = true)
    {
        return parent::assertDontSeeText(self::needles($value, $escape), false);
    }

    public function assertSeeTextInOrder(array $values, $escape = true)
    {
        return parent::assertSeeTextInOrder(self::needles($values, $escape), false);
    }
}
