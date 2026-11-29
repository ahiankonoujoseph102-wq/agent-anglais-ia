<?php

/*
|--------------------------------------------------------------------------
| Programme officiel d'ALLEMAND — niveau A2 (élémentaire)
|--------------------------------------------------------------------------
|
| Contenu original, aligné sur les descripteurs A2 du CECRL : comprendre des
| phrases isolées et des expressions fréquentes, communiquer lors de tâches
| simples et habituelles, décrire avec des moyens simples sa formation, son
| environnement et ses besoins.
|
| Allemand standard (Hochdeutsch). Même structure que le programme d'anglais
| et que de/a1.php. Situations au Togo ou dans un cadre international, sans
| nommer de pays. Aucune promesse de voyage, de visa ni d'emploi.
|
*/

return [

    'title' => 'A2 — Élémentaire : se débrouiller au quotidien en allemand',

    'units' => [

        // 1
        [
            'title' => 'Gestern : raconter sa journée passée',
            'objectives' => [
                'raconter ce que vous avez fait hier ou le week-end',
                'dire à quelle heure et dans quel ordre les choses se sont passées',
                'poser des questions sur la journée de quelqu\'un',
            ],
            'vocabulary' => [
                'gestern' => 'hier',
                'vorgestern' => 'avant-hier',
                'letzte Woche' => 'la semaine dernière',
                'am Wochenende' => 'le week-end',
                'zuerst' => 'd\'abord',
                'dann' => 'ensuite',
                'danach' => 'après',
                'später' => 'plus tard',
                'am Ende' => 'à la fin',
                'aufstehen (ist aufgestanden)' => 'se lever',
                'frühstücken (hat gefrühstückt)' => 'prendre le petit-déjeuner',
                'arbeiten (hat gearbeitet)' => 'travailler',
                'einkaufen (hat eingekauft)' => 'faire les courses',
                'gehen (ist gegangen)' => 'aller (à pied)',
                'fahren (ist gefahren)' => 'aller (en véhicule)',
                'essen (hat gegessen)' => 'manger',
                'treffen (hat getroffen)' => 'rencontrer',
                'schlafen (hat geschlafen)' => 'dormir',
                'müde' => 'fatigué',
                'der Tag' => 'la journée',
            ],
            'grammar' => [
                'Le passé composé (Perfekt) : haben ou sein + participe en fin de phrase (« Ich habe gearbeitet », « Ich bin gefahren »).',
                'Le participe passé : ge-…-t pour les verbes réguliers (gemacht), ge-…-en pour beaucoup de verbes irréguliers (gegessen).',
                'Sein au passé pour les déplacements et les changements d\'état : gehen, fahren, kommen, aufstehen.',
            ],
            'functions' => [
                'Raconter sa journée dans l\'ordre : « Zuerst bin ich aufgestanden, dann habe ich gefrühstückt. »',
                'Demander : « Was haben Sie gestern gemacht? »',
                'Réagir : « Oh, das klingt gut! », « Das war ein langer Tag! »',
            ],
            'pronunciation' => [
                'Le préfixe ge- se dit « gue », jamais « je » : gemacht, gegessen.',
                'Le « ch » de gemacht se souffle au fond de la gorge, comme un « r » doux.',
            ],
            'spoken' => [
                '« Wie war Ihr Tag? » : façon naturelle de demander comment s\'est passée la journée.',
                '« Nichts Besonderes. » : rien de spécial.',
            ],
            'pitfalls' => [
                'Avec gehen, fahren et kommen, on dit « Ich bin gegangen », jamais « Ich habe gegangen ».',
                'Le participe va à la fin : « Ich habe gestern Reis gegessen », pas « Ich habe gegessen gestern Reis ».',
            ],
            'situations' => [
                ['title' => 'Rapport au chef', 'description' => 'Votre responsable germanophone vous demande ce que vous avez fait hier pendant votre journée au port autonome de Lomé.', 'tags' => ['work']],
                ['title' => 'Retour de week-end', 'description' => 'Vous racontez à une amie germanophone votre week-end à Kpalimé : la route, le marché, le repas en famille.', 'tags' => ['travel', 'conversation', 'family']],
                ['title' => 'Absent au cours', 'description' => 'Un camarade de l\'université de Lomé vous demande en allemand pourquoi vous étiez absent hier.', 'tags' => ['studies', 'education']],
            ],
        ],

        // 2
        [
            'title' => 'Feste : fêtes et événements',
            'objectives' => [
                'parler d\'une fête ou d\'un événement passé',
                'féliciter, souhaiter et remercier',
                'inviter quelqu\'un et répondre à une invitation',
            ],
            'vocabulary' => [
                'das Fest' => 'la fête',
                'die Hochzeit' => 'le mariage',
                'der Geburtstag' => 'l\'anniversaire',
                'die Taufe' => 'le baptême',
                'die Feier' => 'la célébration',
                'einladen' => 'inviter',
                'die Einladung' => 'l\'invitation',
                'feiern' => 'fêter',
                'tanzen' => 'danser',
                'das Geschenk' => 'le cadeau',
                'die Gäste' => 'les invités',
                'Herzlichen Glückwunsch!' => 'félicitations !',
                'Alles Gute!' => 'tous mes vœux !',
                'Frohe Weihnachten!' => 'joyeux Noël !',
                'Gutes neues Jahr!' => 'bonne année !',
                'Vielen Dank für…' => 'merci beaucoup pour…',
                'Leider kann ich nicht' => 'malheureusement, je ne peux pas',
                'Gern!' => 'avec plaisir !',
            ],
            'grammar' => [
                'Le prétérit de sein et haben, très utilisé à l\'oral : « Die Hochzeit war schön. Wir hatten viele Gäste. »',
                'Le datif après danken, gratulieren et helfen : « Ich gratuliere dir », « Ich danke Ihnen ».',
                'Les dates : « am 27. April » (am siebenundzwanzigsten April).',
            ],
            'functions' => [
                'Inviter : « Möchten Sie am Samstag zu unserer Feier kommen? »',
                'Accepter ou refuser poliment : « Gern, danke! » / « Leider kann ich nicht, ich muss arbeiten. »',
                'Féliciter : « Herzlichen Glückwunsch zur Hochzeit! »',
            ],
            'pronunciation' => [
                'Le « ü » de Glückwunsch : lèvres arrondies comme pour « ou », en disant « i ».',
                'Le « w » allemand se dit « v » : Weihnachten, Wunsch.',
            ],
            'spoken' => [
                '« Das war super! » : c\'était génial !',
                '« Wir haben bis spät in die Nacht getanzt. » : on a dansé tard dans la nuit.',
            ],
            'pitfalls' => [
                '« Ich gratuliere dir », pas « Ich gratuliere dich » : gratulieren demande le datif.',
                '« Fest » est une fête, « Feier » une célébration ; « die Party » se dit aussi pour une soirée entre amis.',
            ],
            'situations' => [
                ['title' => 'Raconter un mariage traditionnel', 'description' => 'Vous racontez à une collègue germanophone d\'une entreprise internationale le mariage traditionnel auquel vous êtes allé à Kpalimé.', 'tags' => ['family', 'conversation', 'work']],
                ['title' => 'Présenter une fête togolaise', 'description' => 'Un visiteur germanophone à Lomé vous demande comment on fête l\'Indépendance du 27 avril au Togo.', 'tags' => ['conversation', 'travel']],
                ['title' => 'Message de félicitations', 'description' => 'Vous laissez un message vocal WhatsApp à un partenaire d\'affaires germanophone pour féliciter sa famille d\'une naissance.', 'tags' => ['phone', 'business']],
            ],
        ],

        // 3
        [
            'title' => 'Vergleichen : comparer et choisir',
            'objectives' => [
                'comparer deux objets, deux lieux ou deux offres',
                'dire ce que vous préférez et pourquoi',
                'demander un conseil avant de choisir',
            ],
            'vocabulary' => [
                'billig' => 'bon marché',
                'teuer' => 'cher',
                'groß' => 'grand',
                'klein' => 'petit',
                'schnell' => 'rapide',
                'langsam' => 'lent',
                'gut' => 'bon',
                'besser' => 'meilleur',
                'am besten' => 'le meilleur',
                'die Qualität' => 'la qualité',
                'der Preis' => 'le prix',
                'das Angebot' => 'l\'offre',
                'lieber' => 'plutôt (préférer)',
                'gefallen' => 'plaire',
                'empfehlen' => 'recommander',
                'der Unterschied' => 'la différence',
                'genauso … wie' => 'aussi … que',
                'als' => 'que (comparaison)',
            ],
            'grammar' => [
                'Le comparatif : adjectif + -er + als (« billiger als »), avec inflexion pour les courts : groß → größer, alt → älter.',
                'Le superlatif : am + adjectif + -sten (« am billigsten »), et les irréguliers gut → besser → am besten, viel → mehr → am meisten.',
                'Préférer avec lieber : « Ich trinke lieber Tee als Kaffee. »',
            ],
            'functions' => [
                'Comparer : « Dieses Handy ist billiger als das andere. »',
                'Donner sa préférence : « Mir gefällt das blaue besser. »',
                'Demander un conseil : « Was empfehlen Sie mir? »',
            ],
            'pronunciation' => [
                'Le « ö » de größer : bouche en « o », langue en « é ».',
                'Le « r » final de besser et größer se dit presque « a » : « bessa ».',
            ],
            'spoken' => [
                '« Was ist der Unterschied? » : quelle est la différence ?',
                '« Das lohnt sich. » : ça vaut le coup.',
            ],
            'pitfalls' => [
                'Comparer avec « als », pas avec « wie » : « größer als ich » (plus grand que moi) ; « wie » sert à « aussi … que ».',
                '« Mir gefällt » : la chose qui plaît est le sujet, comme « ça me plaît », pas « je plais ».',
            ],
            'situations' => [
                ['title' => 'Acheter un téléphone', 'description' => 'Dans une boutique de téléphones du Grand Marché de Lomé, vous comparez deux modèles avec un vendeur germanophone.', 'tags' => ['market', 'phone', 'tech']],
                ['title' => 'Comparer deux fournisseurs', 'description' => 'Vous comparez au téléphone les prix et la qualité de deux fournisseurs de tissu, l\'un à Lomé, l\'autre à l\'étranger, avec un client germanophone.', 'tags' => ['business', 'phone']],
                ['title' => 'Choisir son université', 'description' => 'Avec un conseiller, vous comparez en allemand l\'université de Lomé et celle de Kara : coût, distance, cours.', 'tags' => ['studies', 'education']],
            ],
        ],

        // 4
        [
            'title' => 'Am Telefon : au téléphone et sur WhatsApp',
            'objectives' => [
                'répondre au téléphone et se présenter',
                'laisser et prendre un message simple',
                'fixer un rendez-vous par message',
            ],
            'vocabulary' => [
                'anrufen' => 'appeler',
                'zurückrufen' => 'rappeler',
                'die Nachricht' => 'le message',
                'die Sprachnachricht' => 'le message vocal',
                'die Nummer' => 'le numéro',
                'Wer spricht?' => 'qui est à l\'appareil ?',
                'Hier ist…' => 'ici… (c\'est…)',
                'Moment, bitte' => 'un instant, s\'il vous plaît',
                'nicht erreichbar' => 'injoignable',
                'besetzt' => 'occupé',
                'verbinden' => 'mettre en relation',
                'der Termin' => 'le rendez-vous',
                'passen' => 'convenir',
                'schreiben' => 'écrire',
                'schicken' => 'envoyer',
                'die Verbindung' => 'la connexion',
                'Ich verstehe Sie schlecht' => 'je vous entends mal',
            ],
            'grammar' => [
                'Les verbes séparables : le préfixe va à la fin (« Ich rufe Sie morgen an », « Können Sie mich zurückrufen? »).',
                'Les verbes de modalité au présent : können, müssen, möchten + infinitif en fin de phrase.',
                'Proposer un moment : « Passt Ihnen Montag um zehn Uhr? »',
            ],
            'functions' => [
                'Répondre : « Hallo, hier ist Kofi Mensah. Wer spricht? »',
                'Laisser un message : « Können Sie ihm sagen, dass ich angerufen habe? »',
                'Fixer un rendez-vous : « Passt Ihnen Dienstag? — Ja, das passt. »',
            ],
            'pronunciation' => [
                'Dire les numéros chiffre par chiffre : « null, neun, zwo, drei ».',
                '« zwo » remplace souvent « zwei » au téléphone, pour ne pas confondre avec « drei ».',
            ],
            'spoken' => [
                '« Ich melde mich. » : je vous recontacte.',
                '« Die Verbindung ist schlecht. » : la ligne est mauvaise.',
            ],
            'pitfalls' => [
                '« Der Termin » est un rendez-vous, pas un « terme ».',
                'Avec un verbe séparable, ne pas oublier le préfixe à la fin : « Ich rufe an », jamais « Ich rufe » seul pour « j\'appelle ».',
            ],
            'situations' => [
                ['title' => 'Appel d\'un client', 'description' => 'Un client germanophone appelle votre boutique de Lomé ; votre patron est absent, vous prenez un message.', 'tags' => ['phone', 'business', 'work']],
                ['title' => 'Rendez-vous par WhatsApp', 'description' => 'Vous fixez par message vocal un rendez-vous en visioconférence avec une partenaire germanophone.', 'tags' => ['phone', 'tech', 'business']],
                ['title' => 'Mauvaise connexion', 'description' => 'Pendant un appel en visioconférence avec un professeur germanophone, la connexion coupe : vous expliquez et proposez de rappeler.', 'tags' => ['tech', 'studies', 'phone']],
            ],
        ],

        // 5
        [
            'title' => 'Reisen : voyager à l\'étranger',
            'objectives' => [
                'vous débrouiller à l\'aéroport et à la gare',
                'demander votre chemin et comprendre une réponse simple',
                'parler d\'un voyage passé ou prévu',
            ],
            'vocabulary' => [
                'die Reise' => 'le voyage',
                'der Flughafen' => 'l\'aéroport',
                'der Flug' => 'le vol',
                'der Reisepass' => 'le passeport',
                'das Gepäck' => 'les bagages',
                'der Koffer' => 'la valise',
                'der Ausgang' => 'la sortie',
                'der Eingang' => 'l\'entrée',
                'das Gleis' => 'le quai (gare)',
                'die Abfahrt' => 'le départ',
                'die Ankunft' => 'l\'arrivée',
                'verspätet' => 'en retard',
                'umsteigen' => 'changer (de train, de bus)',
                'geradeaus' => 'tout droit',
                'links' => 'à gauche',
                'rechts' => 'à droite',
                'die Haltestelle' => 'l\'arrêt',
                'die Fahrkarte' => 'le billet',
            ],
            'grammar' => [
                'Les prépositions de lieu avec le datif ou l\'accusatif : « Ich bin am Flughafen » (où ?), « Ich fahre zum Flughafen » (vers où ?).',
                'zu + datif pour aller chez ou vers : zum Bahnhof, zur Haltestelle.',
                'L\'impératif de politesse : « Gehen Sie geradeaus! », « Nehmen Sie den Bus! »',
            ],
            'functions' => [
                'Demander son chemin : « Entschuldigung, wie komme ich zum Ausgang? »',
                'Comprendre une indication : « Gehen Sie geradeaus und dann links. »',
                'Signaler un problème : « Mein Koffer ist nicht angekommen. »',
            ],
            'pronunciation' => [
                'Le « äu » de Gepäck se dit « è » ; le « eu » de « Reise » se dit « aï ».',
                '« Flughafen » : accent sur la première syllabe, FLUG-hafen.',
            ],
            'spoken' => [
                '« Wo ist hier…? » : où se trouve… ici ?',
                '« Ist das weit? » : c\'est loin ?',
            ],
            'pitfalls' => [
                '« zum » et « zur » : zum = zu dem (masculin, neutre), zur = zu der (féminin).',
                '« Gleis » est le quai d\'une gare, pas « glace ».',
            ],
            'situations' => [
                ['title' => 'À l\'aéroport', 'description' => 'À l\'aéroport, à l\'étranger, vous cherchez la sortie et votre valise n\'est pas arrivée : vous expliquez au guichet en allemand.', 'tags' => ['travel', 'transport']],
                ['title' => 'Accueillir des visiteurs', 'description' => 'À l\'aéroport de Lomé, vous accueillez un groupe de visiteurs germanophones et vous leur indiquez la navette.', 'tags' => ['travel', 'work', 'transport']],
                ['title' => 'Raconter un voyage', 'description' => 'Vous racontez à un ami germanophone en visioconférence votre voyage en bus de Lomé à Kara.', 'tags' => ['travel', 'conversation']],
            ],
        ],

        // 6
        [
            'title' => 'Im Hotel und im Restaurant',
            'objectives' => [
                'réserver une chambre ou une table',
                'commander un repas et demander l\'addition',
                'exprimer un problème poliment',
            ],
            'vocabulary' => [
                'das Zimmer' => 'la chambre',
                'reservieren' => 'réserver',
                'die Reservierung' => 'la réservation',
                'das Einzelzimmer' => 'la chambre simple',
                'das Doppelzimmer' => 'la chambre double',
                'die Nacht' => 'la nuit',
                'das Frühstück' => 'le petit-déjeuner',
                'die Speisekarte' => 'le menu',
                'bestellen' => 'commander',
                'das Getränk' => 'la boisson',
                'die Vorspeise' => 'l\'entrée',
                'das Hauptgericht' => 'le plat principal',
                'scharf' => 'épicé',
                'die Rechnung' => 'l\'addition / la facture',
                'bezahlen' => 'payer',
                'das Trinkgeld' => 'le pourboire',
                'Ich hätte gern…' => 'j\'aimerais… / je voudrais…',
                'kaputt' => 'en panne / cassé',
            ],
            'grammar' => [
                'La forme de politesse « Ich hätte gern… » et « Ich möchte… » pour commander.',
                'L\'accusatif après bestellen, nehmen, möchten : « Ich nehme den Fisch » (der → den).',
                'Les questions polies : « Könnten Sie…? », « Haben Sie noch ein Zimmer frei? »',
            ],
            'functions' => [
                'Réserver : « Ich möchte ein Doppelzimmer für zwei Nächte reservieren. »',
                'Commander : « Ich hätte gern den Fisch mit Reis, bitte. »',
                'Signaler un problème : « Die Klimaanlage ist kaputt. Können Sie jemanden schicken? »',
            ],
            'pronunciation' => [
                'Le « z » se dit « ts » : Zimmer = « tsimmer ».',
                'Le « sp » en début de mot se dit « chp » : Speisekarte.',
            ],
            'spoken' => [
                '« Zahlen, bitte! » : l\'addition, s\'il vous plaît !',
                '« Stimmt so. » : gardez la monnaie.',
            ],
            'pitfalls' => [
                '« Die Rechnung » est l\'addition ; « die Note » est une note à l\'école.',
                '« Ich will » est trop direct pour commander ; dites « Ich hätte gern » ou « Ich möchte ».',
            ],
            'situations' => [
                ['title' => 'Réserver un hôtel', 'description' => 'Vous appelez un hôtel à l\'étranger pour réserver une chambre pour un séminaire international.', 'tags' => ['travel', 'phone', 'business']],
                ['title' => 'Restaurant à Lomé', 'description' => 'Vous recommandez des plats togolais à un client germanophone dans un restaurant de Lomé et vous commandez pour lui.', 'tags' => ['business', 'conversation']],
                ['title' => 'Problème de chambre', 'description' => 'Dans votre hôtel, à l\'étranger, la climatisation est en panne : vous appelez la réception en allemand.', 'tags' => ['travel', 'phone']],
            ],
        ],

        // 7
        [
            'title' => 'Beim Arzt : chez le médecin',
            'objectives' => [
                'dire où vous avez mal et depuis quand',
                'comprendre un conseil simple du médecin',
                'prendre ou déplacer un rendez-vous médical',
            ],
            'vocabulary' => [
                'der Arzt / die Ärztin' => 'le médecin',
                'die Apotheke' => 'la pharmacie',
                'das Rezept' => 'l\'ordonnance',
                'die Tablette' => 'le comprimé',
                'das Fieber' => 'la fièvre',
                'der Husten' => 'la toux',
                'die Erkältung' => 'le rhume',
                'Kopfschmerzen' => 'mal de tête',
                'Bauchschmerzen' => 'mal au ventre',
                'weh tun' => 'faire mal',
                'seit' => 'depuis',
                'krank' => 'malade',
                'gesund' => 'en bonne santé',
                'sich ausruhen' => 'se reposer',
                'dreimal täglich' => 'trois fois par jour',
                'die Sprechstunde' => 'la consultation',
                'der Notfall' => 'l\'urgence',
            ],
            'grammar' => [
                'seit + datif pour « depuis » : « seit zwei Tagen », « seit gestern ».',
                'Le datif avec weh tun : « Mir tut der Kopf weh. »',
                'Le conseil avec sollen : « Sie sollen viel trinken. »',
            ],
            'functions' => [
                'Expliquer : « Ich habe seit drei Tagen Fieber und Kopfschmerzen. »',
                'Montrer où l\'on a mal : « Hier tut es weh. »',
                'Comprendre une consigne : « Nehmen Sie die Tabletten dreimal täglich nach dem Essen. »',
            ],
            'pronunciation' => [
                'Le « ä » de Ärztin se dit « è ».',
                'Le « z » final de Arzt se dit « ts » : « artst ».',
            ],
            'spoken' => [
                '« Gute Besserung! » : bon rétablissement !',
                '« Mir geht es nicht gut. » : je ne vais pas bien.',
            ],
            'pitfalls' => [
                '« Das Rezept » est l\'ordonnance chez le médecin (et aussi une recette de cuisine).',
                '« Seit » (depuis) n\'est pas « seid » (vous êtes) : même son, sens différent.',
            ],
            'situations' => [
                ['title' => 'Chez le médecin', 'description' => 'À l\'étranger, pendant un stage, vous expliquez en allemand à une médecin que vous avez de la fièvre depuis deux jours.', 'tags' => ['health', 'travel']],
                ['title' => 'À la pharmacie', 'description' => 'Dans une pharmacie de Lomé, vous aidez un visiteur germanophone à acheter un médicament contre le rhume.', 'tags' => ['health', 'conversation']],
                ['title' => 'Déplacer un rendez-vous', 'description' => 'Vous appelez un cabinet médical international pour déplacer votre rendez-vous à la semaine suivante.', 'tags' => ['health', 'phone', 'admin']],
            ],
        ],

        // 8
        [
            'title' => 'Schule und Universität : l\'école et l\'université',
            'objectives' => [
                'parler de vos études et de vos matières',
                'demander une information à un professeur ou à un service',
                'dire ce que vous devez faire et ce que vous pouvez faire',
            ],
            'vocabulary' => [
                'die Schule' => 'l\'école',
                'die Universität / die Uni' => 'l\'université',
                'das Studium' => 'les études',
                'studieren' => 'faire des études',
                'das Fach' => 'la matière',
                'die Prüfung' => 'l\'examen',
                'bestehen' => 'réussir (un examen)',
                'die Note' => 'la note',
                'die Vorlesung' => 'le cours magistral',
                'der Kurs' => 'le cours',
                'die Hausaufgabe' => 'le devoir',
                'lernen' => 'apprendre / réviser',
                'die Bibliothek' => 'la bibliothèque',
                'die Anmeldung' => 'l\'inscription',
                'der Stundenplan' => 'l\'emploi du temps',
                'das Semester' => 'le semestre',
                'die Frist' => 'la date limite',
            ],
            'grammar' => [
                'Les verbes de modalité müssen, können, dürfen, sollen : « Ich muss eine Prüfung machen. »',
                'La phrase avec weil : le verbe va à la fin (« weil ich lernen muss »).',
                'Le prétérit des verbes de modalité : « Ich musste », « Ich konnte ».',
            ],
            'functions' => [
                'Présenter ses études : « Ich studiere Informatik an der Universität Lomé. »',
                'Demander une information : « Bis wann muss ich mich anmelden? »',
                'Expliquer une absence : « Ich konnte nicht kommen, weil ich krank war. »',
            ],
            'pronunciation' => [
                '« studieren » : le « st » en début de mot se dit « cht » : « chtoudiren ».',
                'Le « ü » de Prüfung, lèvres arrondies.',
            ],
            'spoken' => [
                '« Wie läuft das Studium? » : comment se passent les études ?',
                '« Drück mir die Daumen! » : croise les doigts pour moi !',
            ],
            'pitfalls' => [
                '« Das Gymnasium » est un lycée, pas une salle de sport.',
                '« Bekommen » veut dire recevoir (« eine gute Note bekommen »), jamais « devenir ».',
            ],
            'situations' => [
                ['title' => 'Parler de ses études', 'description' => 'Un étudiant germanophone en échange à l\'université de Lomé vous demande ce que vous étudiez et pourquoi.', 'tags' => ['studies', 'education', 'conversation']],
                ['title' => 'Au service des inscriptions', 'description' => 'Vous demandez en visioconférence à une université à l\'étranger les documents pour une inscription et la date limite.', 'tags' => ['studies', 'admin', 'tech']],
                ['title' => 'Préparer un examen', 'description' => 'Vous expliquez à votre professeur d\'allemand de Kara pourquoi vous n\'avez pas pu rendre votre devoir.', 'tags' => ['education', 'studies']],
            ],
        ],

        // 9
        [
            'title' => 'Arbeit suchen : chercher un emploi',
            'objectives' => [
                'présenter votre expérience et vos compétences',
                'comprendre une petite annonce simple',
                'répondre aux questions simples d\'un entretien',
            ],
            'vocabulary' => [
                'die Stelle' => 'le poste',
                'die Stellenanzeige' => 'l\'offre d\'emploi',
                'die Bewerbung' => 'la candidature',
                'sich bewerben' => 'postuler',
                'der Lebenslauf' => 'le CV',
                'die Erfahrung' => 'l\'expérience',
                'die Kenntnisse' => 'les connaissances',
                'die Ausbildung' => 'la formation',
                'das Praktikum' => 'le stage',
                'Vollzeit' => 'temps plein',
                'Teilzeit' => 'temps partiel',
                'das Gehalt' => 'le salaire',
                'der Arbeitgeber' => 'l\'employeur',
                'das Vorstellungsgespräch' => 'l\'entretien d\'embauche',
                'zuverlässig' => 'fiable',
                'teamfähig' => 'qui sait travailler en équipe',
                'die Stärke' => 'le point fort',
            ],
            'grammar' => [
                'Le passé composé pour l\'expérience : « Ich habe drei Jahre als Verkäufer gearbeitet. »',
                'seit + présent pour ce qui dure encore : « Ich arbeite seit 2022 im Hotel. »',
                'La phrase avec dass : « Ich glaube, dass ich gut ins Team passe. » (verbe à la fin)',
            ],
            'functions' => [
                'Se présenter : « Ich habe eine Ausbildung als Elektriker gemacht. »',
                'Parler de ses points forts : « Ich bin zuverlässig und teamfähig. »',
                'Poser une question : « Wie sind die Arbeitszeiten? »',
            ],
            'pronunciation' => [
                '« Bewerbung » : le « w » se dit « v » deux fois : « bévèrboung ».',
                'Le « ung » final se dit « oung ».',
            ],
            'spoken' => [
                '« Erzählen Sie mal etwas über sich. » : parlez-moi un peu de vous.',
                '« Was sind Ihre Stärken? » : quels sont vos points forts ?',
            ],
            'pitfalls' => [
                '« Der Chef » existe, mais en entretien on dit plutôt « der Vorgesetzte » ou le nom de la personne.',
                'Avec seit, le présent : « Ich arbeite seit zwei Jahren hier », pas le passé composé.',
            ],
            'situations' => [
                ['title' => 'Entretien en visioconférence', 'description' => 'Vous répondez aux premières questions d\'un recruteur germanophone d\'une entreprise internationale en visioconférence.', 'tags' => ['work', 'tech', 'exam']],
                ['title' => 'Lire une annonce', 'description' => 'Avec un ami de Lomé, vous lisez une petite annonce en allemand pour un stage dans une entreprise à l\'étranger.', 'tags' => ['work', 'studies']],
                ['title' => 'Présenter son expérience', 'description' => 'Vous présentez votre expérience au port autonome de Lomé à un partenaire germanophone qui cherche un employé.', 'tags' => ['work', 'business']],
            ],
        ],

        // 10
        [
            'title' => 'Menschen beschreiben : décrire les personnes',
            'objectives' => [
                'décrire l\'apparence et le caractère de quelqu\'un',
                'dire ce que vous pensez d\'une personne',
                'parler de votre famille et de vos amis en détail',
            ],
            'vocabulary' => [
                'groß' => 'grand',
                'klein' => 'petit',
                'schlank' => 'mince',
                'kräftig' => 'costaud',
                'jung' => 'jeune',
                'alt' => 'âgé',
                'die Haare' => 'les cheveux',
                'kurz' => 'court',
                'lang' => 'long',
                'die Brille' => 'les lunettes',
                'freundlich' => 'aimable',
                'lustig' => 'drôle',
                'ruhig' => 'calme',
                'fleißig' => 'travailleur',
                'ehrlich' => 'honnête',
                'hilfsbereit' => 'serviable',
                'nett' => 'gentil',
                'geduldig' => 'patient',
            ],
            'grammar' => [
                'L\'adjectif après sein ne change pas : « Er ist freundlich. »',
                'L\'adjectif devant le nom prend une terminaison : « ein netter Mann », « eine nette Frau », « ein nettes Kind ».',
                'Le possessif au datif : « mit meinem Bruder », « mit meiner Schwester ».',
            ],
            'functions' => [
                'Décrire : « Sie ist groß, hat kurze Haare und trägt eine Brille. »',
                'Donner son avis : « Ich finde ihn sehr hilfsbereit. »',
                'Comparer deux personnes : « Mein Bruder ist ruhiger als ich. »',
            ],
            'pronunciation' => [
                'Le « ß » se dit comme un « ss » : groß, fleißig.',
                '« ehrlich » : le « h » après une voyelle ne se prononce pas, il allonge la voyelle.',
            ],
            'spoken' => [
                '« Er ist total nett. » : il est vraiment gentil.',
                '« Sie sieht aus wie ihre Mutter. » : elle ressemble à sa mère.',
            ],
            'pitfalls' => [
                '« sympathisch » veut dire agréable, et « sympathique » se dit aussi « nett ».',
                '« Ich finde ihn nett » : « finden » sert à donner son avis, pas seulement à trouver un objet.',
            ],
            'situations' => [
                ['title' => 'Retrouver quelqu\'un à l\'aéroport', 'description' => 'Vous décrivez au téléphone votre collègue à un chauffeur qui doit l\'attendre à l\'aéroport de Lomé.', 'tags' => ['phone', 'transport', 'work']],
                ['title' => 'Présenter sa famille', 'description' => 'En visioconférence, vous présentez votre famille à une amie germanophone : âge, caractère, métier.', 'tags' => ['family', 'conversation', 'tech']],
                ['title' => 'Recommander un collègue', 'description' => 'Un partenaire germanophone d\'une entreprise internationale vous demande de décrire un collègue pour un projet.', 'tags' => ['work', 'business']],
            ],
        ],

        // 11
        [
            'title' => 'Bank und Behörden : banque, transferts et administration',
            'objectives' => [
                'faire une démarche simple à la banque ou dans un bureau',
                'comprendre et remplir un formulaire simple',
                'demander et vérifier une information officielle',
            ],
            'vocabulary' => [
                'die Bank' => 'la banque',
                'das Konto' => 'le compte',
                'überweisen' => 'virer (de l\'argent)',
                'die Überweisung' => 'le virement',
                'abheben' => 'retirer (de l\'argent)',
                'die Gebühr' => 'les frais',
                'das Formular' => 'le formulaire',
                'ausfüllen' => 'remplir',
                'unterschreiben' => 'signer',
                'die Unterschrift' => 'la signature',
                'der Ausweis' => 'la pièce d\'identité',
                'die Adresse' => 'l\'adresse',
                'das Geburtsdatum' => 'la date de naissance',
                'der Schalter' => 'le guichet',
                'die Wartenummer' => 'le ticket d\'attente',
                'die Bestätigung' => 'la confirmation',
                'gültig' => 'valable',
            ],
            'grammar' => [
                'Les verbes séparables à l\'oral : « Ich möchte Geld abheben », « Füllen Sie das Formular aus. »',
                'Le passif simple pour comprendre : « Das Formular wird geprüft. » (est vérifié)',
                'Les questions indirectes : « Können Sie mir sagen, wo der Schalter ist? »',
            ],
            'functions' => [
                'Demander : « Ich möchte Geld an meine Familie überweisen. Wie hoch ist die Gebühr? »',
                'Comprendre une consigne : « Unterschreiben Sie bitte hier. »',
                'Vérifier : « Ist mein Ausweis noch gültig? »',
            ],
            'pronunciation' => [
                '« Überweisung » : « ü » arrondi, puis « veis » comme « vaïs ».',
                '« Schalter » : le « sch » se dit « ch ».',
            ],
            'spoken' => [
                '« Ziehen Sie bitte eine Nummer. » : prenez un ticket, s\'il vous plaît.',
                '« Das dauert ein paar Minuten. » : cela prend quelques minutes.',
            ],
            'pitfalls' => [
                '« Die Bank » est la banque, et aussi le banc : le contexte aide.',
                '« Also » veut dire « donc », jamais « aussi » (aussi = « auch »).',
            ],
            'situations' => [
                ['title' => 'Envoyer de l\'argent', 'description' => 'Dans une banque de Lomé, vous aidez un client germanophone à faire un virement international.', 'tags' => ['admin', 'business']],
                ['title' => 'Remplir un formulaire', 'description' => 'Vous remplissez en allemand un formulaire d\'inscription pour une formation internationale en ligne.', 'tags' => ['admin', 'studies', 'tech']],
                ['title' => 'Au guichet', 'description' => 'À l\'étranger, au guichet d\'un bureau administratif, vous demandez quels documents apporter.', 'tags' => ['admin', 'travel']],
            ],
        ],

        // 12
        [
            'title' => 'Pläne : projets et prévisions',
            'objectives' => [
                'parler de vos projets pour le week-end, l\'année ou l\'avenir',
                'faire une prévision simple et parler du temps qu\'il fera',
                'dire ce que vous aimeriez faire',
            ],
            'vocabulary' => [
                'der Plan' => 'le projet',
                'planen' => 'prévoir',
                'vorhaben' => 'avoir l\'intention de',
                'nächste Woche' => 'la semaine prochaine',
                'nächstes Jahr' => 'l\'année prochaine',
                'bald' => 'bientôt',
                'vielleicht' => 'peut-être',
                'sicher' => 'sûrement',
                'der Traum' => 'le rêve',
                'das Ziel' => 'l\'objectif',
                'sparen' => 'économiser',
                'werden' => 'devenir / (futur)',
                'hoffen' => 'espérer',
                'die Zukunft' => 'l\'avenir',
                'das Wetter' => 'le temps (météo)',
                'regnen' => 'pleuvoir',
                'die Sonne scheint' => 'il y a du soleil',
            ],
            'grammar' => [
                'Le futur avec werden + infinitif en fin de phrase : « Ich werde nächstes Jahr Deutsch sprechen. »',
                'Le présent avec une indication de temps, très courant : « Am Samstag besuche ich meine Familie. »',
                'Le souhait avec würde gern : « Ich würde gern ein eigenes Geschäft eröffnen. »',
            ],
            'functions' => [
                'Parler d\'un projet : « Nächste Woche fahre ich nach Kara. »',
                'Exprimer un souhait : « Ich würde gern im Hotelbereich arbeiten. »',
                'Faire une prévision : « Morgen wird es wahrscheinlich regnen. »',
            ],
            'pronunciation' => [
                '« würde » : « ü » arrondi, « r » doux.',
                '« vielleicht » : « fi-laïcht », accent sur la deuxième syllabe.',
            ],
            'spoken' => [
                '« Mal sehen. » : on verra.',
                '« Ich habe vor, … » : j\'ai l\'intention de…',
            ],
            'pitfalls' => [
                '« werden » veut dire devenir, mais sert aussi au futur : « Ich werde lernen » (j\'apprendrai).',
                '« Ich will » (je veux) n\'est pas un futur : pour un projet, dites « Ich werde » ou « Ich habe vor ».',
            ],
            'situations' => [
                ['title' => 'Projets du week-end', 'description' => 'Une collègue germanophone de votre entreprise internationale vous demande ce que vous faites ce week-end à Lomé.', 'tags' => ['conversation', 'work']],
                ['title' => 'Projet professionnel', 'description' => 'Vous expliquez en visioconférence à un partenaire germanophone votre projet d\'ouvrir une boutique à Lomé.', 'tags' => ['business', 'tech']],
                ['title' => 'Le temps qu\'il fera', 'description' => 'Avant un voyage à Kpalimé avec un groupe germanophone, vous parlez du temps prévu et de ce qu\'il faut emporter.', 'tags' => ['travel', 'conversation']],
            ],
        ],

    ],

];
