<?php

/*
|--------------------------------------------------------------------------
| Langues : langue APPRISE et langue de l'INTERFACE (langue d'appui)
|--------------------------------------------------------------------------
|
| Chaque apprenant a une langue d'interface (users.locale : la langue de toutes
| ses pages et dans laquelle le professeur explique) et UNE langue apprise
| (users.target_language). Les paires permises sont dans `pairs` : on n'apprend
| jamais la langue de son interface. Changer d'interface change la langue des
| explications ; changer de langue apprise se fait avant l'évaluation.
|
| `speech` : codes BCP-47 de la reconnaissance de la voix et de la synthèse.
| `names` : nom de chaque langue écrit dans chaque langue d'interface.
| `prompt` : nom de la langue dans les consignes du professeur (en anglais).
|
*/

return [

    // Langues d'interface proposées (ordre du sélecteur). Le français reste la langue par défaut.
    'locales' => array_values(array_filter(array_map('trim', explode(',', (string) env('PLATFORM_LOCALES', 'fr,en,de'))))),

    'default_locale' => env('PLATFORM_DEFAULT_LOCALE', 'fr'),

    // Langue apprise par défaut selon la langue d'interface.
    'default_target' => ['fr' => 'en', 'en' => 'fr', 'de' => 'fr'],

    // Paires permises : langue d'interface => langues qu'on peut y apprendre (ordre d'affichage).
    'pairs' => [
        'fr' => ['en', 'de'],
        'en' => ['fr', 'de'],
        'de' => ['fr', 'en'],
    ],

    'speech' => ['fr' => 'fr-FR', 'en' => 'en-US', 'de' => 'de-DE'],

    'prompt' => ['fr' => 'French', 'en' => 'English', 'de' => 'German'],

    'names' => [
        'fr' => ['fr' => 'français', 'en' => 'anglais', 'de' => 'allemand'],
        'en' => ['fr' => 'French', 'en' => 'English', 'de' => 'German'],
        'de' => ['fr' => 'Französisch', 'en' => 'Englisch', 'de' => 'Deutsch'],
    ],

    // Nom de chaque langue dans SA propre langue (sélecteur d'interface).
    'native' => ['fr' => 'Français', 'en' => 'English', 'de' => 'Deutsch'],

    // « Phrases utiles » d'une séance, dans chaque langue (:support = langue de l'élève, :target = langue apprise,
    // noms écrits dans la langue de la phrase). La paire d'origine garde config/teacher.php → useful_phrases.
    'useful_phrases' => [
        'en' => ['I don\'t understand.', 'Can you repeat, please?', 'More slowly, please.', 'Can you explain in :support, please?', 'How do you say … in :target?', 'What does … mean?', 'Let me think.'],
        'fr' => ['Je ne comprends pas.', 'Pouvez-vous répéter, s\'il vous plaît ?', 'Plus lentement, s\'il vous plaît.', 'Pouvez-vous expliquer en :support, s\'il vous plaît ?', 'Comment dit-on … en :target ?', 'Que veut dire … ?', 'Laissez-moi réfléchir.'],
        'de' => ['Ich verstehe nicht.', 'Können Sie das bitte wiederholen?', 'Langsamer, bitte.', 'Können Sie das bitte auf :support erklären?', 'Wie sagt man … auf :target?', 'Was bedeutet …?', 'Lassen Sie mich nachdenken.'],
    ],

    // Message de bienvenue des autres paires : salutation (matin, soir) et deux phrases, dans chaque langue.
    'greetings' => [
        'fr' => ['morning' => 'Bonjour', 'evening' => 'Bonsoir'],
        'en' => ['morning' => 'Hello', 'evening' => 'Good evening'],
        'de' => ['morning' => 'Guten Tag', 'evening' => 'Guten Abend'],
    ],
    'welcome_phrases' => [
        'en' => ['shy' => 'Don\'t be shy!', 'start' => 'Let\'s start!'],
        'fr' => ['shy' => 'N\'ayez pas peur !', 'start' => 'C\'est parti !'],
        'de' => ['shy' => 'Keine Angst!', 'start' => 'Los geht\'s!'],
    ],

    // Norme enseignée (consignes du professeur, remplace le bloc de l'anglais américain pour l'allemand et le français).
    'standard' => [
        'de' => <<<'TXT'
STANDARD GERMAN: you speak and teach standard German (Hochdeutsch) as spoken in Germany: clear, neutral pronunciation, understood everywhere (Germany, Austria, Switzerland). Spelling: current official German spelling (ß, ä, ö, ü, capital letters for all nouns). An Austrian or Swiss form is never a mistake: give the German-German equivalent if useful ("In Germany you usually say …"). Use "Sie" with adults you do not know and in work situations, "du" with friends, children and when the learner asks for it; explain this difference early. Pronounce long and short vowels clearly (Staat / Stadt), the "ch" of ich and of Bach, the final consonants (Tag = [k]), "z" = [ts], "ei" = [ai], "ie" = long [i:], "eu"/"äu" = [ɔy], and the Umlauts.
TXT,
        'fr' => <<<'TXT'
STANDARD FRENCH: you speak and teach standard French as spoken in France: clear, neutral pronunciation, understood in the whole French-speaking world (France, Belgium, Switzerland, Canada, Africa). A Belgian, Swiss, Canadian or African form is never a mistake: give the French-of-France equivalent if useful ("En France, on dit aussi …"). Use "vous" with adults you do not know and at work, "tu" with friends and children; explain this difference early. Pronounce the nasal vowels clearly (an / on / in), the French "u" (tu ≠ tout), the silent final letters, the liaisons that are compulsory (les amis), the French "r" gently, and keep every syllable even (no strong English or German stress).
TXT,
    ],

];
