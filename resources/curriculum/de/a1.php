<?php

/*
|--------------------------------------------------------------------------
| Programme officiel d'ALLEMAND — niveau A1 (débutant)
|--------------------------------------------------------------------------
|
| Contenu original, aligné sur les descripteurs A1 du CECRL : comprendre et
| utiliser des expressions familières et quotidiennes, se présenter, poser
| des questions simples sur des sujets familiers, si l'interlocuteur parle
| lentement et distinctement.
|
| Allemand standard (Hochdeutsch). Même structure que le programme d'anglais
| (voir App\Support\Curriculum\Curriculum) : `vocabulary` = allemand => français,
| `spoken` = allemand parlé naturel, `pitfalls` = difficultés des francophones.
| Situations au Togo ou dans un cadre international, sans nommer de pays.
|
*/

return [

    'title' => "A1 — Débutant : les premiers pas en allemand à l'oral",

    'units' => [

        // 1
        [
            'title' => 'Hallo ! Se saluer et se présenter',
            'objectives' => [
                "saluer quelqu'un le matin, la journée et le soir",
                'dire votre nom, votre ville et votre pays',
                "demander à quelqu'un comment il s'appelle et d'où il vient",
            ],
            'vocabulary' => [
                'Hallo' => 'bonjour / salut',
                'Guten Morgen' => 'bonjour (le matin)',
                'Guten Tag' => 'bonjour (dans la journée)',
                'Guten Abend' => 'bonsoir',
                'Gute Nacht' => 'bonne nuit',
                'Auf Wiedersehen' => 'au revoir',
                'Tschüss' => 'salut (pour partir)',
                'Bis später' => 'à plus tard',
                'Ich heiße…' => "je m'appelle…",
                'der Vorname' => 'le prénom',
                'der Nachname' => 'le nom de famille',
                'Ich komme aus…' => 'je viens de…',
                'Ich wohne in…' => "j'habite à…",
                'das Land' => 'le pays',
                'die Stadt' => 'la ville',
                'Freut mich!' => 'enchanté(e) !',
                'Wie geht es Ihnen?' => 'comment allez-vous ?',
                'Gut, danke' => 'bien, merci',
                'Und Ihnen?' => 'et vous ?',
                'bitte' => "s'il vous plaît / je vous en prie",
                'danke' => 'merci',
                'Entschuldigung' => 'excusez-moi',
            ],
            'grammar' => [
                'Le verbe sein (être) au présent : ich bin, du bist, er/sie ist, wir sind, Sie sind (« Ich bin Kofi »).',
                'Le verbe heißen (s\'appeler) : ich heiße, du heißt, Sie heißen (« Wie heißen Sie? »).',
                'Les questions avec wie, woher et wo : « Wie heißen Sie? », « Woher kommen Sie? », « Wo wohnen Sie? ».',
            ],
            'functions' => [
                'Saluer selon le moment de la journée : « Guten Morgen! », « Guten Tag! », « Guten Abend! »',
                'Se présenter : « Ich heiße Afi. Ich komme aus Togo. Ich wohne in Lomé. »',
                'Demander des nouvelles et répondre : « Wie geht es Ihnen? — Gut, danke. Und Ihnen? »',
            ],
            'pronunciation' => [
                'Le « h » de Hallo et heißen se souffle, il ne disparaît jamais (« allo » ✗).',
                'Le « ei » se dit « aï » (heißen = « haïssen ») et le « ie » se dit « i » long (Sie = « zi »).',
                'Le « s » devant une voyelle se dit « z » : Sie, sind, sehr.',
            ],
            'spoken' => [
                '« Hallo! Wie geht\'s? » : façon décontractée de dire bonjour entre amis.',
                '« Freut mich! — Mich auch! » : la réponse naturelle à « enchanté ».',
            ],
            'pitfalls' => [
                'Ne dites pas « Ich habe 25 Jahre » : en allemand, on dit « Ich bin 25 Jahre alt ».',
                '« Sie » (avec une majuscule) est le vouvoiement ; « du » est le tutoiement, entre amis et en famille.',
            ],
            'situations' => [
                ['title' => 'Premier cours au centre de langues de Lomé', 'description' => 'Au premier cours d\'allemand d\'un centre de langues de Lomé, le professeur germanophone salue la classe. Saluez-le et présentez-vous : nom, ville d\'origine, quartier.', 'tags' => ['studies', 'education']],
                ['title' => 'Un client germanophone à la boutique', 'description' => 'Un client germanophone de passage à Lomé entre dans votre boutique du quartier Bè. Saluez-le, demandez son nom et d\'où il vient, présentez-vous.', 'tags' => ['business', 'market', 'conversation']],
                ['title' => 'Accueil d\'un visiteur à l\'hôtel', 'description' => 'Vous travaillez à la réception d\'un hôtel de Lomé. Accueillez un visiteur germanophone qui arrive et présentez-vous.', 'tags' => ['work', 'travel', 'conversation']],
            ],
        ],

        // 2
        [
            'title' => 'Meine Familie : ma famille',
            'objectives' => [
                'présenter les membres de votre famille',
                'dire si vous êtes marié(e) et si vous avez des enfants',
                "poser des questions simples sur la famille de quelqu'un",
            ],
            'vocabulary' => [
                'die Familie' => 'la famille',
                'die Mutter' => 'la mère',
                'der Vater' => 'le père',
                'die Eltern' => 'les parents',
                'der Bruder' => 'le frère',
                'die Schwester' => 'la sœur',
                'die Geschwister' => 'les frères et sœurs',
                'der Sohn' => 'le fils',
                'die Tochter' => 'la fille (enfant)',
                'die Kinder' => 'les enfants',
                'der Mann' => "le mari / l'homme",
                'die Frau' => 'la femme / l\'épouse',
                'die Großmutter' => 'la grand-mère',
                'der Großvater' => 'le grand-père',
                'der Onkel' => "l'oncle",
                'die Tante' => 'la tante',
                'verheiratet' => 'marié(e)',
                'ledig' => 'célibataire',
                'haben' => 'avoir',
                'mein / meine' => 'mon / ma',
            ],
            'grammar' => [
                'Le genre des noms : der (masculin), die (féminin), das (neutre). On apprend chaque mot AVEC son article : « der Vater », « die Mutter », « das Kind ».',
                'Le verbe haben (avoir) : ich habe, du hast, er/sie hat, wir haben, Sie haben (« Ich habe zwei Kinder »).',
                'Les possessifs mein / meine et Ihr / Ihre : « mein Bruder », « meine Schwester », « Ihre Familie ».',
            ],
            'functions' => [
                'Présenter quelqu\'un : « Das ist meine Mutter. Das ist mein Bruder Kodjo. »',
                'Parler de soi : « Ich bin verheiratet. Ich habe drei Kinder. »',
                'Poser des questions : « Haben Sie Kinder? », « Haben Sie Geschwister? »',
            ],
            'pronunciation' => [
                'Le « ch » après a, o, u se dit au fond de la gorge, comme un « r » soufflé : Tochter, auch.',
                'Le « ü » se dit « i » avec les lèvres arrondies : Brüder, müde.',
                'Le « ä » se dit « è » : Väter, Mädchen.',
            ],
            'spoken' => [
                '« Das sind meine Eltern » : pour présenter plusieurs personnes à la fois.',
                '« Meine Mama, mein Papa » : très courant entre amis à la place de Mutter et Vater.',
            ],
            'pitfalls' => [
                '« das Mädchen » (la fille) est NEUTRE en allemand : on dit « das Mädchen », jamais « die Mädchen » au singulier.',
                'Le pluriel de « die Mutter » est « die Mütter », celui de « der Bruder » est « die Brüder » : beaucoup de pluriels changent la voyelle.',
            ],
            'situations' => [
                ['title' => 'La photo de famille sur WhatsApp', 'description' => 'Une collègue germanophone de votre entreprise internationale à Lomé vous demande de lui montrer les photos de votre famille sur WhatsApp. Présentez chaque personne.', 'tags' => ['family', 'phone', 'conversation']],
                ['title' => 'Famille d\'accueil à Lomé', 'description' => 'Vous accueillez chez vous, à Agoè, un jeune volontaire germanophone. Présentez-lui les membres de la famille.', 'tags' => ['family', 'conversation', 'travel']],
                ['title' => 'Pause au bureau', 'description' => 'Pendant la pause, un collègue germanophone de votre entreprise internationale à Lomé vous parle de ses enfants. Posez-lui des questions et parlez des vôtres.', 'tags' => ['work', 'conversation']],
            ],
        ],

        // 3
        [
            'title' => "Die Zahlen : les nombres, l'âge et le téléphone",
            'objectives' => [
                'compter de 0 à 100',
                'dire votre âge et demander celui de quelqu\'un',
                'donner et noter un numéro de téléphone, épeler votre nom',
            ],
            'vocabulary' => [
                'eins, zwei, drei' => 'un, deux, trois',
                'vier, fünf, sechs' => 'quatre, cinq, six',
                'sieben, acht, neun' => 'sept, huit, neuf',
                'zehn, elf, zwölf' => 'dix, onze, douze',
                'zwanzig' => 'vingt',
                'einundzwanzig' => 'vingt et un',
                'dreißig' => 'trente',
                'fünfzig' => 'cinquante',
                'hundert' => 'cent',
                'null' => 'zéro',
                'die Zahl' => 'le nombre',
                'alt' => 'âgé / vieux',
                'Wie alt sind Sie?' => 'quel âge avez-vous ?',
                'die Telefonnummer' => 'le numéro de téléphone',
                'das Handy' => 'le téléphone portable',
                'buchstabieren' => 'épeler',
                'noch einmal, bitte' => 'encore une fois, s\'il vous plaît',
                'langsam' => 'lentement',
            ],
            'grammar' => [
                'Les nombres de 21 à 99 se disent À L\'ENVERS : l\'unité d\'abord, puis la dizaine : « einundzwanzig » = un-et-vingt = 21.',
                'Dire son âge avec sein : « Ich bin 30 Jahre alt. » ou simplement « Ich bin 30. »',
                'La question « Wie ist Ihre Telefonnummer? » et la réponse chiffre par chiffre.',
            ],
            'functions' => [
                'Dire son âge : « Ich bin zweiundzwanzig Jahre alt. »',
                'Donner son numéro : « Meine Nummer ist null-neun-zwei-acht… »',
                'Épeler son nom : « Mein Name ist Mensah: M-E-N-S-A-H. »',
            ],
            'pronunciation' => [
                'Le « z » allemand se dit « ts » : zwei = « tsvaï », zehn = « tséne », zwanzig.',
                'Le « w » allemand se dit « v » : zwei, wie, wo.',
                'L\'alphabet : A « a », E « é », I « i », J « yott », V « faou », W « vé », Y « upsilonne ».',
            ],
            'spoken' => [
                'Au téléphone, on dit souvent « zwo » au lieu de « zwei » pour ne pas confondre avec « drei ».',
                '« Wie bitte? » : pour demander poliment de répéter.',
            ],
            'pitfalls' => [
                '« dreiundvierzig » = 43, pas 34 : on entend « trois » en premier, mais le nombre commence par 4.',
                'On ne dit pas « Ich habe 25 Jahre » ✗ : on dit « Ich bin 25 Jahre alt ».',
            ],
            'situations' => [
                ['title' => 'Échanger les numéros au port', 'description' => 'Après une réunion au port autonome de Lomé, le représentant germanophone d\'une compagnie maritime internationale vous demande votre numéro WhatsApp. Dictez-le et notez le sien.', 'tags' => ['phone', 'business', 'work']],
                ['title' => 'Inscription au cours d\'allemand', 'description' => 'À l\'accueil d\'un centre de langues de Lomé, vous épelez votre nom, donnez votre âge et votre numéro de téléphone.', 'tags' => ['education', 'admin']],
                ['title' => 'Le standard de la clinique', 'description' => 'Vous appelez une clinique de Lomé où consulte un médecin germanophone : épelez le nom d\'un proche et laissez votre numéro.', 'tags' => ['health', 'phone']],
            ],
        ],

        // 4
        [
            'title' => 'Auf dem Markt : acheter et compter l\'argent',
            'objectives' => [
                'demander un prix et le comprendre',
                'dire la quantité que vous voulez',
                'négocier poliment et payer',
            ],
            'vocabulary' => [
                'der Markt' => 'le marché',
                'kaufen' => 'acheter',
                'verkaufen' => 'vendre',
                'Was kostet das?' => 'combien ça coûte ?',
                'Wie viel?' => 'combien ?',
                'teuer' => 'cher',
                'billig' => 'bon marché',
                'der Preis' => 'le prix',
                'das Geld' => "l'argent",
                'der Franc' => 'le franc (FCFA)',
                'das Kilo' => 'le kilo',
                'die Tomate' => 'la tomate',
                'die Zwiebel' => "l'oignon",
                'der Reis' => 'le riz',
                'das Obst' => 'les fruits',
                'das Gemüse' => 'les légumes',
                'der Stoff' => 'le tissu',
                'Ich möchte…' => 'je voudrais…',
                'Das ist zu teuer.' => "c'est trop cher",
                'Ich nehme das.' => 'je prends ça',
            ],
            'grammar' => [
                '« Ich möchte » + nom : la façon polie de demander (« Ich möchte zwei Kilo Tomaten »).',
                'L\'accusatif de l\'article indéfini masculin : « ein » devient « einen » après un verbe comme kaufen ou nehmen (« Ich kaufe einen Stoff »).',
                'Les questions « Was kostet…? » (un objet) et « Was kosten…? » (plusieurs).',
            ],
            'functions' => [
                'Demander le prix : « Was kostet ein Kilo Reis? — Achthundert Franc. »',
                'Négocier : « Das ist zu teuer. Geht es billiger? »',
                'Conclure : « Gut, ich nehme das. Hier, bitte. — Danke schön! »',
            ],
            'pronunciation' => [
                'Le « ö » se dit « eu » avec les lèvres arrondies : möchte.',
                'Le « r » allemand se dit au fond de la gorge ; en fin de mot il devient presque « a » : teuer = « toïa ».',
            ],
            'spoken' => [
                '« Geht es billiger? » : la façon simple et polie de demander un meilleur prix.',
                '« Stimmt so! » : pour dire « gardez la monnaie ».',
            ],
            'pitfalls' => [
                'On ne dit pas « Ich veux… » ni « Ich will » au marché : « Ich möchte… » est poli, « Ich will… » sonne comme un ordre.',
                'Le « eu » allemand se dit « oï » : teuer = « toïer », jamais « teur ».',
            ],
            'situations' => [
                ['title' => 'Au Grand Marché de Lomé', 'description' => 'Une touriste germanophone veut acheter du pagne et des tomates à votre étal du Grand Marché. Donnez les prix et négociez.', 'tags' => ['market', 'business']],
                ['title' => 'Au marché, en voyage à l\'étranger', 'description' => 'En voyage à l\'étranger, vous achetez des fruits et des légumes dans un marché où l\'on parle allemand. Demandez les prix et payez.', 'tags' => ['travel', 'market']],
                ['title' => 'Commande au grossiste', 'description' => 'Vous appelez un grossiste international germanophone pour connaître le prix d\'un sac de riz livré au port autonome de Lomé.', 'tags' => ['business', 'phone']],
            ],
        ],

        // 5
        [
            'title' => 'Mein Zuhause : chez moi et dans mon quartier',
            'objectives' => [
                'décrire votre maison ou votre appartement',
                'dire ce qu\'il y a dans votre quartier',
                'demander où se trouve un lieu proche',
            ],
            'vocabulary' => [
                'das Haus' => 'la maison',
                'die Wohnung' => "l'appartement",
                'das Zimmer' => 'la pièce / la chambre',
                'die Küche' => 'la cuisine',
                'das Bad' => 'la salle de bains',
                'das Schlafzimmer' => 'la chambre à coucher',
                'der Garten' => 'le jardin',
                'groß' => 'grand',
                'klein' => 'petit',
                'schön' => 'beau',
                'das Viertel' => 'le quartier',
                'die Apotheke' => 'la pharmacie',
                'die Schule' => "l'école",
                'die Kirche' => "l'église",
                'die Moschee' => 'la mosquée',
                'der Supermarkt' => 'le supermarché',
                'es gibt' => 'il y a',
                'in der Nähe' => 'à proximité',
                'weit' => 'loin',
            ],
            'grammar' => [
                '« Es gibt » + accusatif : « Es gibt einen Markt in der Nähe. »',
                'La négation « kein / keine » devant un nom : « Es gibt keine Apotheke hier. »',
                'Les questions avec « Wo ist…? » et « Gibt es…? ».',
            ],
            'functions' => [
                'Décrire son logement : « Meine Wohnung hat drei Zimmer. Die Küche ist klein. »',
                'Parler du quartier : « In meinem Viertel gibt es eine Schule und eine Apotheke. »',
                'Demander : « Entschuldigung, gibt es hier eine Apotheke? »',
            ],
            'pronunciation' => [
                'Le « sch » se dit « ch » français : Schule, schön.',
                'Le « st » et le « sp » en début de mot se disent « cht » et « chp » : Stadt, sprechen.',
            ],
            'spoken' => [
                '« Gleich um die Ecke » : juste au coin de la rue.',
                '« Das ist nicht weit » : ce n\'est pas loin.',
            ],
            'pitfalls' => [
                'Pour dire « il n\'y a pas de… », on n\'emploie pas « nicht » devant un nom : « Es gibt keine Bank », jamais « Es gibt nicht eine Bank ».',
                '« die Bank » veut dire la banque, mais aussi le banc. Faux ami : « das Gymnasium » est le lycée, pas la salle de sport.',
            ],
            'situations' => [
                ['title' => 'Louer une chambre près du campus', 'description' => 'Un étudiant germanophone en échange cherche une chambre à louer près de l\'université de Lomé. Décrivez la chambre et le quartier.', 'tags' => ['business', 'studies']],
                ['title' => 'Accueillir un collègue', 'description' => 'Un collègue germanophone vient dîner chez vous à Hédzranawoé. Décrivez votre maison et ce qu\'il y a près de chez vous.', 'tags' => ['work', 'conversation', 'family']],
                ['title' => 'Le quartier de l\'hôtel', 'description' => 'Un client germanophone d\'un hôtel de Lomé vous demande s\'il y a une pharmacie, un distributeur et un supermarché près de l\'hôtel.', 'tags' => ['travel', 'health', 'work']],
            ],
        ],

        // 6
        [
            'title' => 'Mein Tag : ma journée et l\'heure',
            'objectives' => [
                'dire et demander l\'heure',
                'raconter les grandes étapes de votre journée',
                'fixer un rendez-vous simple',
            ],
            'vocabulary' => [
                'Wie spät ist es?' => 'quelle heure est-il ?',
                'die Uhr' => "l'heure / la montre",
                'um acht Uhr' => 'à huit heures',
                'halb neun' => 'huit heures et demie',
                'Viertel nach' => 'et quart',
                'Viertel vor' => 'moins le quart',
                'der Morgen' => 'le matin',
                'der Mittag' => 'le midi',
                'der Abend' => 'le soir',
                'aufstehen' => 'se lever',
                'frühstücken' => 'prendre le petit-déjeuner',
                'arbeiten' => 'travailler',
                'essen' => 'manger',
                'schlafen' => 'dormir',
                'heute' => "aujourd'hui",
                'morgen' => 'demain',
                'der Termin' => 'le rendez-vous',
                'Haben Sie Zeit?' => 'avez-vous le temps ?',
            ],
            'grammar' => [
                'Le verbe en DEUXIÈME position : « Um sieben Uhr stehe ich auf. » (et non « Um sieben Uhr ich stehe auf » ✗).',
                'Les verbes à particule séparable : aufstehen → « Ich stehe um sechs Uhr auf. »',
                'Les jours de la semaine avec « am » : « am Montag », « am Freitag ».',
            ],
            'functions' => [
                'Dire l\'heure : « Es ist acht Uhr. Es ist halb neun. »',
                'Raconter sa journée : « Ich stehe um sechs Uhr auf. Ich arbeite von acht bis fünf. »',
                'Fixer un rendez-vous : « Haben Sie morgen um zehn Uhr Zeit? — Ja, das passt. »',
            ],
            'pronunciation' => [
                'Le « au » se dit « aou » : auf, aufstehen.',
                'Le « ü » de « frühstücken » : « i » avec les lèvres arrondies.',
            ],
            'spoken' => [
                '« Das passt! » : ça me convient.',
                '« Bis morgen! » : à demain !',
            ],
            'pitfalls' => [
                '« halb neun » veut dire 8 heures 30 (une demi-heure AVANT neuf), pas 9 heures 30.',
                'Le verbe change de place selon le début de la phrase : « Ich arbeite heute » mais « Heute arbeite ich ».',
            ],
            'situations' => [
                ['title' => 'Entretien pour un petit emploi', 'description' => 'Le gérant germanophone d\'un restaurant de Lomé vous demande à quelle heure vous pouvez commencer et comment se passe votre journée.', 'tags' => ['work']],
                ['title' => 'Emploi du temps à l\'université de Kara', 'description' => 'Un étudiant germanophone en échange à l\'université de Kara compare sa journée de cours avec la vôtre.', 'tags' => ['studies', 'conversation']],
                ['title' => 'Rendez-vous téléphonique', 'description' => 'Un client germanophone veut passer à votre boutique pendant son séjour à Lomé : fixez une heure qui convient aux deux.', 'tags' => ['business', 'phone']],
            ],
        ],

        // 7
        [
            'title' => 'Essen und Trinken : manger et boire',
            'objectives' => [
                'dire ce que vous aimez manger et boire',
                'commander au restaurant',
                'proposer quelque chose à boire ou à manger',
            ],
            'vocabulary' => [
                'das Essen' => 'le repas / la nourriture',
                'das Getränk' => 'la boisson',
                'das Wasser' => "l'eau",
                'der Saft' => 'le jus',
                'der Kaffee' => 'le café',
                'der Tee' => 'le thé',
                'das Brot' => 'le pain',
                'der Fisch' => 'le poisson',
                'das Fleisch' => 'la viande',
                'das Huhn' => 'le poulet',
                'scharf' => 'pimenté',
                'lecker' => 'délicieux',
                'die Speisekarte' => 'la carte (du restaurant)',
                'bestellen' => 'commander',
                'die Rechnung' => "l'addition",
                'gern' => 'volontiers',
                'Ich esse gern…' => "j'aime manger…",
                'Hunger haben' => 'avoir faim',
                'Durst haben' => 'avoir soif',
            ],
            'grammar' => [
                '« gern » après le verbe pour dire qu\'on aime faire quelque chose : « Ich esse gern Fisch. », « Ich trinke nicht gern Kaffee. »',
                '« Ich hätte gern… » : la façon polie de commander (« Ich hätte gern ein Wasser, bitte »).',
                'Le verbe essen change de voyelle : ich esse, du isst, er isst.',
            ],
            'functions' => [
                'Commander : « Ich hätte gern den Fisch und einen Saft, bitte. »',
                'Proposer : « Möchten Sie etwas trinken? — Ja, gern. Ein Wasser, bitte. »',
                'Demander l\'addition : « Die Rechnung, bitte. »',
            ],
            'pronunciation' => [
                'Le « ch » après i, e, ä, ü se dit doucement, comme un « ch » souriant : ich, Rechnung, möchten.',
                'Le « ü » se dit « i » avec les lèvres arrondies : Frühstück.',
            ],
            'spoken' => [
                '« Guten Appetit! » : bon appétit !',
                '« Zum Wohl! » ou « Prost! » : pour trinquer.',
            ],
            'pitfalls' => [
                'Pour dire « j\'ai faim », on dit « Ich habe Hunger », jamais « Ich bin hungrig » dans la vie courante.',
                'Faux ami : « das Gift » veut dire « le poison », pas « le cadeau » (le cadeau = « das Geschenk »).',
            ],
            'situations' => [
                ['title' => 'Au maquis avec un client', 'description' => 'Vous invitez un client germanophone dans un maquis de Lomé. Expliquez-lui l\'akoumé, le fufu et le poisson braisé, et commandez pour vous deux.', 'tags' => ['business', 'conversation']],
                ['title' => 'Restaurant à l\'étranger', 'description' => 'En voyage à l\'étranger, dans un restaurant germanophone, vous lisez la carte, posez des questions sur les plats et commandez.', 'tags' => ['travel']],
                ['title' => 'Recevoir à la maison', 'description' => 'Une amie germanophone vient chez vous à Lomé. Proposez-lui à boire et à manger et parlez de vos plats togolais préférés.', 'tags' => ['family', 'conversation']],
            ],
        ],

        // 8
        [
            'title' => 'Unterwegs : se déplacer en ville',
            'objectives' => [
                'demander et indiquer un chemin simple',
                'parler des moyens de transport',
                'demander un prix de course et une durée',
            ],
            'vocabulary' => [
                'Wo ist…?' => 'où est… ?',
                'geradeaus' => 'tout droit',
                'links' => 'à gauche',
                'rechts' => 'à droite',
                'die Straße' => 'la rue',
                'die Kreuzung' => 'le carrefour',
                'die Ampel' => 'le feu',
                'der Bus' => 'le bus',
                'das Taxi' => 'le taxi',
                'das Motorradtaxi' => 'le zémidjan (taxi-moto)',
                'das Auto' => 'la voiture',
                'zu Fuß' => 'à pied',
                'der Flughafen' => "l'aéroport",
                'der Bahnhof' => 'la gare',
                'fahren' => 'aller (en véhicule)',
                'gehen' => 'aller (à pied)',
                'Wie lange dauert es?' => 'combien de temps ça prend ?',
                'die Minute' => 'la minute',
            ],
            'grammar' => [
                'L\'impératif poli : « Gehen Sie geradeaus! Fahren Sie links! »',
                '« mit » + moyen de transport : « mit dem Bus », « mit dem Taxi », mais « zu Fuß ».',
                'La différence entre gehen (à pied) et fahren (en véhicule) : « Ich fahre mit dem Taxi zum Flughafen. »',
            ],
            'functions' => [
                'Demander le chemin : « Entschuldigung, wo ist der Grand Marché? »',
                'Indiquer le chemin : « Gehen Sie geradeaus und dann links. Es ist nicht weit. »',
                'Prendre un taxi : « Zum Flughafen, bitte. Was kostet das? Wie lange dauert es? »',
            ],
            'pronunciation' => [
                'Le « h » après une voyelle ne se prononce pas : il allonge la voyelle (Bahnhof = « baan-hof », fahren = « faaren »).',
                'Le « ch » de « rechts » se dit doucement, entre les dents.',
            ],
            'spoken' => [
                '« Da vorne » : là-devant.',
                '« Steigen Sie hier aus » : descendez ici.',
            ],
            'pitfalls' => [
                'Ne mélangez pas gehen et fahren : « Ich gehe mit dem Bus » ✗ ; on dit « Ich fahre mit dem Bus ».',
                '« links » = à gauche, « rechts » = à droite : beaucoup de francophones les inversent, répétez-les avec un geste de la main.',
            ],
            'situations' => [
                ['title' => 'Un touriste perdu à Lomé', 'description' => 'Un touriste germanophone cherche le Grand Marché de Lomé. Indiquez-lui le chemin depuis le rond-point du port.', 'tags' => ['conversation', 'travel']],
                ['title' => 'Zémidjan pour l\'aéroport', 'description' => 'Un visiteur germanophone doit aller de Tokoin à l\'aéroport de Lomé. Aidez-le à négocier le prix avec un conducteur de zémidjan.', 'tags' => ['transport', 'travel']],
                ['title' => 'Livraison client', 'description' => 'Vous êtes livreur à Lomé ; un client germanophone vous guide au téléphone jusqu\'à sa maison à Baguida.', 'tags' => ['transport', 'work', 'phone']],
            ],
        ],

        // 9
        [
            'title' => 'Die Arbeit : le travail et les métiers',
            'objectives' => [
                'dire votre métier et où vous travaillez',
                'décrire ce que vous faites au travail',
                "demander à quelqu'un ce qu'il fait",
            ],
            'vocabulary' => [
                'der Beruf' => 'le métier',
                'die Arbeit' => 'le travail',
                'arbeiten als…' => 'travailler comme…',
                'der Lehrer / die Lehrerin' => "l'enseignant / l'enseignante",
                'der Arzt / die Ärztin' => 'le médecin',
                'der Krankenpfleger / die Krankenpflegerin' => "l'infirmier / l'infirmière",
                'der Verkäufer / die Verkäuferin' => 'le vendeur / la vendeuse',
                'der Fahrer / die Fahrerin' => 'le chauffeur',
                'der Schneider / die Schneiderin' => 'le tailleur / la couturière',
                'der Student / die Studentin' => "l'étudiant / l'étudiante",
                'die Firma' => "l'entreprise",
                'das Büro' => 'le bureau',
                'der Kollege / die Kollegin' => 'le collègue',
                'der Kunde / die Kundin' => 'le client',
                'arbeitslos' => 'sans emploi',
                'selbstständig' => 'à son compte',
                'Was sind Sie von Beruf?' => 'quel est votre métier ?',
            ],
            'grammar' => [
                'Le métier sans article : « Ich bin Lehrer. », « Sie ist Ärztin. » (jamais « Ich bin ein Lehrer » dans ce sens).',
                'Le féminin des métiers en « -in » : der Lehrer → die Lehrerin, der Verkäufer → die Verkäuferin.',
                'Les prépositions de lieu : « bei » + entreprise (« bei einer Bank »), « in » + lieu (« in einem Büro »).',
            ],
            'functions' => [
                'Dire son métier : « Ich bin Krankenpflegerin. Ich arbeite in einem Krankenhaus in Lomé. »',
                'Décrire son travail : « Ich verkaufe Stoffe. Ich habe viele Kunden. »',
                'Demander : « Was sind Sie von Beruf? Wo arbeiten Sie? »',
            ],
            'pronunciation' => [
                'Le « ä » de Ärztin se dit « è ».',
                'L\'accent tombe en général sur la première syllabe : ARbeit, KUNde ; mais jamais sur be- : beRUF.',
            ],
            'spoken' => [
                '« Was machen Sie beruflich? » : autre façon courante de demander le métier.',
                '« Ich bin im Ruhestand » : je suis à la retraite.',
            ],
            'pitfalls' => [
                'Faux ami : « der Chef » est le patron, pas seulement le chef cuisinier ; « das Handy » est le téléphone portable.',
                'On n\'ajoute pas « ein » devant le métier : « Ich bin Fahrer », pas « Ich bin ein Fahrer ».',
            ],
            'situations' => [
                ['title' => 'Salon professionnel à Lomé', 'description' => 'À la Foire internationale de Lomé, présentez votre métier et votre entreprise à un visiteur germanophone.', 'tags' => ['business', 'work']],
                ['title' => 'Le centre de santé', 'description' => 'Un médecin germanophone en mission dans un centre de santé de Kara vous demande quel est votre rôle.', 'tags' => ['health', 'work']],
                ['title' => 'Projet d\'études', 'description' => 'Un étudiant de l\'université de Lomé explique à un enseignant germanophone ce qu\'il étudie et le métier qu\'il veut faire plus tard.', 'tags' => ['studies', 'education']],
            ],
        ],

        // 10
        [
            'title' => 'Kleidung und Wetter : les vêtements, les couleurs et le temps',
            'objectives' => [
                'décrire des vêtements et leurs couleurs',
                'dire le temps qu\'il fait',
                'acheter un vêtement dans la bonne taille',
            ],
            'vocabulary' => [
                'die Kleidung' => 'les vêtements',
                'das Hemd' => 'la chemise',
                'die Hose' => 'le pantalon',
                'das Kleid' => 'la robe',
                'die Schuhe' => 'les chaussures',
                'die Jacke' => 'la veste',
                'rot' => 'rouge',
                'blau' => 'bleu',
                'grün' => 'vert',
                'gelb' => 'jaune',
                'schwarz' => 'noir',
                'weiß' => 'blanc',
                'die Größe' => 'la taille',
                'das Wetter' => 'le temps (météo)',
                'die Sonne' => 'le soleil',
                'der Regen' => 'la pluie',
                'heiß' => 'très chaud',
                'warm' => 'chaud',
                'kalt' => 'froid',
                'Es regnet.' => 'il pleut',
            ],
            'grammar' => [
                'Le temps avec « es » : « Es ist heiß. », « Es regnet. », « Die Sonne scheint. »',
                'Après le verbe sein, l\'adjectif ne change pas : « Das Kleid ist rot. », « Die Schuhe sind schwarz. »',
                'Les démonstratifs simples : « Ich nehme das hier. », « Haben Sie das in Blau? »',
            ],
            'functions' => [
                'Décrire : « Ich trage ein weißes Hemd und eine blaue Hose. »',
                'Parler du temps : « Heute ist es sehr heiß in Lomé. Morgen regnet es. »',
                'Acheter : « Haben Sie das in Größe 40? Kann ich es anprobieren? »',
            ],
            'pronunciation' => [
                'Le « ß » se dit comme deux « s » : weiß, heiß, Größe.',
                'Le « ei » se dit « aï » : weiß, Kleid, heiß.',
            ],
            'spoken' => [
                '« Das steht Ihnen gut! » : ça vous va bien !',
                '« Was für ein Wetter! » : quel temps !',
            ],
            'pitfalls' => [
                'Pour dire « j\'ai froid », on dit « Mir ist kalt », jamais « Ich bin kalt » (qui veut dire « je suis froid, sans cœur »).',
                '« heiß » (très chaud) et « heißen » (s\'appeler) se ressemblent : écoutez la fin du mot.',
            ],
            'situations' => [
                ['title' => 'Chez la couturière', 'description' => 'Une cliente germanophone de passage veut faire coudre une robe en pagne dans votre atelier de Lomé : couleurs, tissu, taille et date de livraison.', 'tags' => ['business', 'market']],
                ['title' => 'Valise pour l\'étranger', 'description' => 'Un ami vous demande quels vêtements prendre pour un voyage à l\'étranger en saison froide. Conseillez-le.', 'tags' => ['travel', 'conversation']],
                ['title' => 'La météo au téléphone', 'description' => 'Une collègue germanophone en visioconférence vous demande quel temps il fait à Lomé pendant la saison des pluies.', 'tags' => ['work', 'phone', 'conversation']],
            ],
        ],

        // 11
        [
            'title' => 'Gesundheit : la santé et le corps',
            'objectives' => [
                'dire où vous avez mal',
                'expliquer simplement un problème de santé',
                'comprendre un conseil simple du médecin ou du pharmacien',
            ],
            'vocabulary' => [
                'der Kopf' => 'la tête',
                'der Bauch' => 'le ventre',
                'der Rücken' => 'le dos',
                'der Hals' => 'la gorge / le cou',
                'das Auge' => "l'œil",
                'die Hand' => 'la main',
                'das Bein' => 'la jambe',
                'der Zahn' => 'la dent',
                'krank' => 'malade',
                'müde' => 'fatigué',
                'das Fieber' => 'la fièvre',
                'die Schmerzen' => 'les douleurs',
                'Kopfschmerzen' => 'mal de tête',
                'der Arzt' => 'le médecin',
                'das Krankenhaus' => "l'hôpital",
                'das Medikament' => 'le médicament',
                'die Tablette' => 'le comprimé',
                'Gute Besserung!' => 'bon rétablissement !',
            ],
            'grammar' => [
                'Dire où l\'on a mal : « Ich habe Kopfschmerzen. », « Mein Bauch tut weh. »',
                'Le verbe modal « müssen » (devoir) : « Sie müssen viel Wasser trinken. »',
                'La négation « nicht » après le verbe : « Ich fühle mich nicht gut. »',
            ],
            'functions' => [
                'Décrire : « Ich bin krank. Ich habe Fieber und Halsschmerzen. »',
                'Demander : « Haben Sie etwas gegen Kopfschmerzen? »',
                'Comprendre un conseil : « Nehmen Sie dreimal am Tag eine Tablette. »',
            ],
            'pronunciation' => [
                'Le « ü » de « müde » et de « Rücken » : « i » avec les lèvres arrondies.',
                'Le « z » de « Zahn » se dit « ts ».',
            ],
            'spoken' => [
                '« Mir geht es nicht gut » : je ne me sens pas bien.',
                '« Was fehlt Ihnen? » : qu\'est-ce qui ne va pas ? (question du médecin)',
            ],
            'pitfalls' => [
                'On ne dit pas « J\'ai mal à la tête » mot à mot : on dit « Ich habe Kopfschmerzen » ou « Mein Kopf tut weh ».',
                '« Ich bin müde » (fatigué) n\'est pas « Ich bin krank » (malade) : ne les confondez pas chez le médecin.',
            ],
            'situations' => [
                ['title' => 'À la pharmacie de Tokoin', 'description' => 'Un voyageur germanophone entre dans votre pharmacie à Lomé avec de la fièvre. Comprenez ce qu\'il ressent et conseillez-le.', 'tags' => ['health', 'work']],
                ['title' => 'Prévenir un collègue', 'description' => 'Vous êtes malade ; appelez votre responsable germanophone de l\'entreprise internationale où vous travaillez à Lomé pour dire que vous ne viendrez pas.', 'tags' => ['health', 'work', 'phone']],
                ['title' => 'Consultation au CHU', 'description' => 'Au CHU de Lomé, un médecin germanophone en mission vous pose des questions simples sur vos douleurs.', 'tags' => ['health']],
            ],
        ],

        // 12
        [
            'title' => 'Ich kann… : mes capacités et mes projets',
            'objectives' => [
                'dire ce que vous savez faire et ne savez pas faire',
                'parler de vos loisirs',
                'parler d\'un projet simple pour demain ou le week-end',
            ],
            'vocabulary' => [
                'können' => 'pouvoir / savoir faire',
                'sprechen' => 'parler',
                'Deutsch' => "l'allemand (la langue)",
                'Französisch' => 'le français (la langue)',
                'schwimmen' => 'nager',
                'kochen' => 'cuisiner',
                'tanzen' => 'danser',
                'singen' => 'chanter',
                'Fußball spielen' => 'jouer au football',
                'lesen' => 'lire',
                'das Hobby' => 'le loisir',
                'das Wochenende' => 'le week-end',
                'besuchen' => 'rendre visite',
                'lernen' => 'apprendre',
                'ein bisschen' => 'un peu',
                'sehr gut' => 'très bien',
                'nächste Woche' => 'la semaine prochaine',
                'Ich möchte… lernen' => 'je voudrais apprendre…',
            ],
            'grammar' => [
                'Le verbe modal « können » + infinitif À LA FIN : « Ich kann gut kochen. », « Ich kann nicht schwimmen. »',
                'Le futur proche avec le présent et un mot de temps : « Am Wochenende besuche ich meine Familie. »',
                'Les verbes qui changent de voyelle : sprechen → du sprichst, er spricht ; lesen → er liest.',
            ],
            'functions' => [
                'Dire ce qu\'on sait faire : « Ich spreche Französisch und ein bisschen Deutsch. »',
                'Parler de ses loisirs : « In meiner Freizeit spiele ich gern Fußball. »',
                'Parler d\'un projet : « Nächste Woche möchte ich einen Deutschkurs machen. »',
            ],
            'pronunciation' => [
                'Le « eu » de Deutsch se dit « oï » : « doïtch ».',
                'Le « sp » de sprechen se dit « chp » : « chprèchen ».',
            ],
            'spoken' => [
                '« Ich lerne gerade Deutsch » : j\'apprends l\'allemand en ce moment.',
                '« Können Sie bitte langsamer sprechen? » : pouvez-vous parler plus lentement ?',
            ],
            'pitfalls' => [
                'Avec können, l\'autre verbe va à la FIN de la phrase : « Ich kann gut kochen », jamais « Ich kann kochen gut ».',
                'Les noms de langues prennent une majuscule : Deutsch, Französisch, Englisch.',
            ],
            'situations' => [
                ['title' => 'Se présenter au club de football', 'description' => 'Un entraîneur germanophone en visite à Lomé demande aux joueurs ce qu\'ils savent faire et ce qu\'ils aiment.', 'tags' => ['conversation']],
                ['title' => 'Entretien pour un stage', 'description' => 'Lors d\'un entretien en visioconférence avec une entreprise internationale, dites quelles langues vous parlez et ce que vous savez faire.', 'tags' => ['work', 'studies']],
                ['title' => 'Projet du week-end', 'description' => 'Une amie germanophone installée à Lomé vous propose une sortie à Kpalimé ce week-end. Parlez de vos projets et décidez ensemble.', 'tags' => ['travel', 'conversation']],
            ],
        ],

    ],

];
