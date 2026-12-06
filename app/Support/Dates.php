<?php

namespace App\Support;

use Carbon\CarbonInterface;

/**
 * Dates écrites dans la langue du site : « 2 novembre 2026 », « November 2, 2026 », « 2. November 2026 ».
 */
final class Dates
{
    public static function day(CarbonInterface $at, bool $year = true): string
    {
        $locale = app()->getLocale();
        $format = match ($locale) {
            'en' => $year ? 'F j, Y' : 'F j',
            'de' => $year ? 'j. F Y' : 'j. F',
            default => $year ? 'j F Y' : 'j F',
        };

        return $at->copy()->locale($locale)->translatedFormat($format);
    }
}
