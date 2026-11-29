<?php

/*
 * Langues enseignées par la plateforme.
 *
 * `ready` : la langue n'est proposée aux élèves (inscription, évaluation,
 * formules) que quand son programme officiel et ses consignes sont prêts et
 * validés par le fondateur. L'anglais reste la langue par défaut et la langue
 * de la marque (titres, référencement).
 */
return [
    'default' => 'en',

    'list' => [
        'en' => [
            'ready' => true,
            // Variété enseignée, voir teacher.american_english.
            'variety' => 'anglais américain',
        ],
        'de' => [
            'ready' => (bool) env('GERMAN_READY', false),
            // Allemand standard d'Allemagne (Hochdeutsch).
            'variety' => "allemand standard d'Allemagne",
        ],
    ],
];
