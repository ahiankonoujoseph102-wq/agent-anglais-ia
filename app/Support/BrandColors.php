<?php

namespace App\Support;

/**
 * Couleurs écrites en dur dans les e-mails et les PDF (ils ne lisent pas public/css/tokens.css) : remplacées par
 * celles de la marque de l'édition partenaire (config('platform.brand.colors')). Talkami : rien n'est changé.
 */
class BrandColors
{
    /** Bouton orange des e-mails : son texte bleu nuit devient le texte prévu sur le corail (contraste AA). */
    private const BUTTON = 'background:#FF7A1A;color:#0E2A5C;';

    public static function apply(string $html): string
    {
        $map = (array) config('platform.brand.colors', []);
        if ($map === []) {
            return $html;
        }

        if (isset($map['button'])) {
            $html = str_ireplace(self::BUTTON, $map['button'], $html);
            unset($map['button']);
        }

        $pairs = [];
        foreach ($map as $from => $to) {
            $pairs[strtoupper($from)] = $to;
            $pairs[strtolower($from)] = $to;
        }

        return strtr($html, $pairs);
    }
}
