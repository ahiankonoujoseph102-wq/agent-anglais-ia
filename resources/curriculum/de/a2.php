<?php

/*
| Programme officiel d'ALLEMAND — niveau A2 (élémentaire). Notes en français ; phrases allemandes entre « ».
| Aligné sur les descripteurs A2 du CECRL : échanges simples sur des sujets familiers, raconter au passé,
| décrire son environnement, se débrouiller dans les situations courantes.
*/

return [

    'title' => 'A2 — Élémentaire : se débrouiller au quotidien en allemand',

    'units' => [

        // 1
        [
            'title' => 'Raconter son passé',
            'objectives' => [
                'raconter un événement passé avec le passé composé (Perfekt)',
                'choisir entre haben et sein',
                'situer un événement dans le temps',
            ],
            'vocabulary' => [
                'letzte Woche' => 'la semaine dernière',
                'letztes Jahr' => 'l\'année dernière',
                'vor zwei Tagen' => 'il y a deux jours',
                'damals' => 'à l\'époque',
                'geboren' => 'né(e)',
                'umziehen' => 'déménager',
                'die Kindheit' => 'l\'enfance',
                'die Schule besuchen' => 'aller à l\'école',
                'reisen' => 'voyager',
                'erleben' => 'vivre (une expérience)',
                'passieren' => 'se passer, arriver',
                'zuerst' => 'd\'abord',
                'dann' => 'ensuite',
                'danach' => 'après',
                'zum Schluss' => 'pour finir',
                'die Erinnerung' => 'le souvenir',
            ],
            'grammar' => [
                'Le Perfekt avec sein pour les verbes de mouvement et de changement d\'état (« Ich bin nach Berlin gefahren. », « Er ist eingeschlafen. »).',
                'Les participes irréguliers à apprendre : gehen → gegangen, kommen → gekommen, essen → gegessen, schreiben → geschrieben.',
            ],
            'functions' => [
                'Raconter : « Letzte Woche bin ich nach Hamburg gefahren. Zuerst habe ich das Hotel gesucht, dann bin ich spazieren gegangen. »',
                'Situer : « Ich bin 1995 in Lomé geboren. »',
            ],
            'pronunciation' => [
                'Le préfixe « ge- » est toujours inaccentué : « geGANGen », « geSCHRIEben ».',
            ],
            'spoken' => [
                'À l\'oral, on raconte le passé presque toujours au Perfekt, rarement au prétérit (sauf sein, haben et les modaux).',
            ],
            'pitfalls' => [
                'Ne dites pas « Ich habe gegangen » : les verbes de mouvement prennent sein (« Ich bin gegangen »).',
            ],
            'situations' => [
                ['title' => 'Le récit d\'un voyage', 'description' => 'De retour de vacances, vous racontez à un collègue où vous êtes allé et ce que vous avez fait.', 'tags' => ['travel', 'work', 'conversation']],
                ['title' => 'Mon parcours', 'description' => 'Dans un groupe de conversation, vous racontez où vous êtes né, où vous avez grandi et quand vous êtes arrivé ici.', 'tags' => ['conversation', 'family']],
                ['title' => 'Un week-end mouvementé', 'description' => 'Un ami vous demande ce qui s\'est passé ce week-end. Racontez dans l\'ordre.', 'tags' => ['conversation']],
            ],
        ],

        // 2
        [
            'title' => 'Décrire les personnes',
            'objectives' => [
                'décrire l\'apparence physique d\'une personne',
                'parler du caractère',
                'comparer deux personnes',
            ],
            'vocabulary' => [
                'groß / klein' => 'grand / petit',
                'schlank' => 'mince',
                'die Haare' => 'les cheveux',
                'lang / kurz' => 'long / court',
                'die Brille' => 'les lunettes',
                'der Bart' => 'la barbe',
                'freundlich' => 'aimable',
                'hilfsbereit' => 'serviable',
                'lustig' => 'drôle',
                'ruhig' => 'calme',
                'fleißig' => 'travailleur',
                'ehrlich' => 'honnête',
                'ungeduldig' => 'impatient',
                'aussehen' => 'avoir l\'air',
                'ähnlich' => 'semblable',
                'der Charakter' => 'le caractère',
            ],
            'grammar' => [
                'Le comparatif et le superlatif : groß → größer → am größten ; « größer als » (plus grand que), « so groß wie » (aussi grand que).',
                'La déclinaison de l\'adjectif après « ein » au nominatif : « ein netter Mann, eine nette Frau, ein nettes Kind ».',
            ],
            'functions' => [
                'Décrire : « Meine Schwester hat lange schwarze Haare und trägt eine Brille. »',
                'Comparer : « Mein Bruder ist größer als ich, aber ich bin ruhiger. »',
            ],
            'pronunciation' => [
                'Le « ig » final se dit [ich] (avec le « ch » doux) : « lustig », « ruhig ».',
            ],
            'spoken' => [
                '« Er ist echt nett! » : « echt » (vraiment) est très fréquent à l\'oral.',
            ],
            'pitfalls' => [
                'Ne dites pas « plus grand que » → « mehr groß als » : on dit « größer als ».',
            ],
            'situations' => [
                ['title' => 'Retrouver quelqu\'un à l\'aéroport', 'description' => 'Un collègue doit chercher votre ami à l\'aéroport. Décrivez votre ami pour qu\'il le reconnaisse.', 'tags' => ['travel', 'work']],
                ['title' => 'Mon meilleur ami', 'description' => 'Dans un échange linguistique, vous décrivez votre meilleur ami : apparence et caractère.', 'tags' => ['conversation', 'family']],
                ['title' => 'Le nouveau collègue idéal', 'description' => 'Votre équipe recrute. Dites quelles qualités le nouveau collègue doit avoir.', 'tags' => ['work', 'conversation']],
            ],
        ],

        // 3
        [
            'title' => 'Faire des projets',
            'objectives' => [
                'parler de vos projets avec le futur et le présent',
                'exprimer une intention et un souhait',
                'donner une raison avec weil',
            ],
            'vocabulary' => [
                'der Plan' => 'le projet',
                'vorhaben' => 'avoir l\'intention de',
                'planen' => 'prévoir',
                'nächste Woche' => 'la semaine prochaine',
                'bald' => 'bientôt',
                'später' => 'plus tard',
                'der Traum' => 'le rêve',
                'sparen' => 'économiser',
                'das Ziel' => 'le but',
                'die Prüfung' => 'l\'examen',
                'bestehen' => 'réussir (un examen)',
                'vielleicht' => 'peut-être',
                'sicher' => 'sûrement',
                'hoffen' => 'espérer',
                'werden' => 'devenir (et futur)',
                'weil' => 'parce que',
            ],
            'grammar' => [
                'Le futur avec werden + infinitif à la fin (« Ich werde nächstes Jahr studieren. »), ou simplement le présent + un mot de temps.',
                'La subordonnée avec weil : le verbe conjugué va à la FIN (« …, weil ich in Deutschland arbeiten möchte. »).',
            ],
            'functions' => [
                'Dire son projet : « Nächstes Jahr möchte ich eine Ausbildung machen. »',
                'Justifier : « Ich lerne Deutsch, weil ich in Deutschland studieren will. »',
            ],
            'pronunciation' => [
                'Le « w » de « werden », « weil » se dit [v].',
            ],
            'spoken' => [
                'À l\'oral, on dit souvent « denn » à la place de « weil » sans changer l\'ordre des mots : « …, denn ich will dort studieren. »',
            ],
            'pitfalls' => [
                'Après « weil », le verbe va à la fin : « weil ich Deutsch lerne », jamais « weil ich lerne Deutsch » à l\'écrit.',
                '« Ich will » (je veux) est fort ; « ich möchte » est plus poli pour parler de ses souhaits.',
            ],
            'situations' => [
                ['title' => 'Entretien d\'orientation', 'description' => 'Un conseiller vous demande vos projets pour les deux prochaines années et pourquoi.', 'tags' => ['studies', 'work']],
                ['title' => 'Bonnes résolutions', 'description' => 'Au Nouvel An, vous parlez avec des amis de vos projets et de vos rêves pour l\'année.', 'tags' => ['conversation', 'family']],
                ['title' => 'Préparer un examen de langue', 'description' => 'Vous expliquez à votre professeur quand vous voulez passer votre examen et comment vous allez vous préparer.', 'tags' => ['exam', 'studies']],
            ],
        ],

        // 4
        [
            'title' => 'Au restaurant et inviter',
            'objectives' => [
                'réserver une table et commander un repas complet',
                'inviter quelqu\'un et répondre à une invitation',
                'faire une réclamation polie',
            ],
            'vocabulary' => [
                'reservieren' => 'réserver',
                'die Speisekarte' => 'la carte, le menu',
                'die Vorspeise' => 'l\'entrée',
                'das Hauptgericht' => 'le plat principal',
                'die Nachspeise' => 'le dessert',
                'bestellen' => 'commander',
                'empfehlen' => 'recommander',
                'scharf' => 'épicé',
                'kalt / warm' => 'froid / chaud',
                'das Trinkgeld' => 'le pourboire',
                'einladen' => 'inviter',
                'die Einladung' => 'l\'invitation',
                'zusagen / absagen' => 'accepter / annuler',
                'sich beschweren' => 'se plaindre',
                'Guten Appetit!' => 'bon appétit !',
                'Prost!' => 'santé ! (en trinquant)',
            ],
            'grammar' => [
                'Le Konjunktiv II de politesse : « Ich hätte gern …, Könnten Sie …?, Würden Sie …? »',
                'Le datif avec certains verbes : empfehlen, schmecken (« Das schmeckt mir. »).',
            ],
            'functions' => [
                'Réserver : « Ich möchte für Samstag einen Tisch für vier Personen reservieren. »',
                'Commander : « Ich hätte gern das Hähnchen mit Reis. »',
                'Réclamer poliment : « Entschuldigung, die Suppe ist leider kalt. »',
            ],
            'pronunciation' => [
                'Le « ä » de « hätte » : comme un « è » français.',
            ],
            'spoken' => [
                'En Allemagne, on donne en général 5 à 10 % de pourboire en disant le total arrondi : « Machen Sie 20 Euro. »',
            ],
            'pitfalls' => [
                'Ne dites pas « Ich will das Hähnchen » au serveur : « Ich hätte gern … » ou « Ich nehme … ».',
            ],
            'situations' => [
                ['title' => 'Dîner d\'équipe', 'description' => 'Votre chef vous demande de réserver une table pour le dîner d\'équipe. Appelez le restaurant.', 'tags' => ['work', 'phone']],
                ['title' => 'Un plat qui ne convient pas', 'description' => 'Au restaurant, votre plat est froid et trop salé. Expliquez poliment le problème au serveur.', 'tags' => ['market', 'conversation']],
                ['title' => 'Inviter des amis chez soi', 'description' => 'Vous organisez un repas pour votre anniversaire. Invitez des amis, répondez à leurs questions.', 'tags' => ['family', 'conversation']],
            ],
        ],

        // 5
        [
            'title' => 'Fêtes et traditions',
            'objectives' => [
                'parler d\'une fête de votre pays',
                'souhaiter et féliciter',
                'situer une date',
            ],
            'vocabulary' => [
                'das Fest' => 'la fête',
                'feiern' => 'fêter',
                'der Geburtstag' => 'l\'anniversaire',
                'Weihnachten' => 'Noël',
                'Ostern' => 'Pâques',
                'Silvester' => 'la Saint-Sylvestre',
                'die Hochzeit' => 'le mariage',
                'das Geschenk' => 'le cadeau',
                'schenken' => 'offrir',
                'gratulieren' => 'féliciter',
                'Herzlichen Glückwunsch!' => 'félicitations ! joyeux anniversaire !',
                'die Tradition' => 'la tradition',
                'der Gast' => 'l\'invité',
                'traditionell' => 'traditionnel',
                'am ersten Mai' => 'le premier mai',
                'das Datum' => 'la date',
            ],
            'grammar' => [
                'Les nombres ordinaux pour les dates : « am ersten Januar », « am dritten Oktober ».',
                'Les verbes avec datif et accusatif : « Ich schenke meiner Mutter eine Tasche. » (la personne au datif).',
            ],
            'functions' => [
                'Féliciter : « Herzlichen Glückwunsch zum Geburtstag! »',
                'Raconter une fête : « Bei uns feiert man das Neujahr mit der ganzen Familie. »',
            ],
            'pronunciation' => [
                'Le « ü » de « Glückwunsch » : bouche arrondie, son « i ».',
            ],
            'spoken' => [
                '« Alles Gute! » (tous mes vœux) convient à toutes les occasions.',
            ],
            'pitfalls' => [
                'On ne souhaite jamais un anniversaire en avance en Allemagne : cela porte malheur selon la tradition.',
            ],
            'situations' => [
                ['title' => 'Une fête de chez moi', 'description' => 'Des collègues vous demandent comment on fête le Nouvel An ou une grande fête dans votre pays.', 'tags' => ['work', 'conversation']],
                ['title' => 'Anniversaire d\'une collègue', 'description' => 'C\'est l\'anniversaire d\'une collègue. Félicitez-la et parlez du cadeau de l\'équipe.', 'tags' => ['work', 'conversation']],
                ['title' => 'Invitation à un mariage', 'description' => 'Un ami vous invite à son mariage. Répondez, posez des questions sur le lieu et la tenue.', 'tags' => ['family', 'conversation']],
            ],
        ],

        // 6
        [
            'title' => 'Le travail au quotidien',
            'objectives' => [
                'décrire vos tâches au travail',
                'demander et proposer de l\'aide',
                'parler de vos conditions de travail',
            ],
            'vocabulary' => [
                'die Aufgabe' => 'la tâche',
                'zuständig sein für' => 'être responsable de',
                'die Besprechung' => 'la réunion',
                'der Kunde / die Kundin' => 'le client / la cliente',
                'erledigen' => 'régler, faire (une tâche)',
                'die Schicht' => 'l\'équipe, le poste (travail posté)',
                'die Überstunden' => 'les heures supplémentaires',
                'der Urlaub' => 'les congés',
                'das Gehalt' => 'le salaire',
                'der Vertrag' => 'le contrat',
                'die Pause' => 'la pause',
                'helfen' => 'aider',
                'die E-Mail' => 'le courriel',
                'drucken' => 'imprimer',
                'der Drucker' => 'l\'imprimante',
                'Bescheid sagen' => 'prévenir, informer',
            ],
            'grammar' => [
                'Les verbes de modalité sollen, dürfen, müssen : obligation, permission (« Ich muss heute länger bleiben. », « Darf ich früher gehen? »).',
                'Les subordonnées avec dass : « Der Chef sagt, dass die Besprechung um zehn beginnt. »',
            ],
            'functions' => [
                'Décrire son travail : « Ich bin für die Kundenbetreuung zuständig. »',
                'Demander de l\'aide : « Kannst du mir bitte kurz helfen? Der Drucker funktioniert nicht. »',
                'Demander une permission : « Darf ich am Freitag Urlaub nehmen? »',
            ],
            'pronunciation' => [
                'Le « sch » au début et le « st » de « Besprechung » : [bechprèchoung].',
            ],
            'spoken' => [
                'Entre collègues, on se tutoie souvent ; avec le chef, on attend qu\'il le propose.',
            ],
            'pitfalls' => [
                '« Ich muss nicht » veut dire « je n\'ai pas besoin de », pas « je ne dois pas » (= « ich darf nicht »).',
            ],
            'situations' => [
                ['title' => 'Présenter son poste', 'description' => 'Un stagiaire arrive dans votre service. Expliquez-lui vos tâches et votre journée.', 'tags' => ['work', 'conversation']],
                ['title' => 'Demander un jour de congé', 'description' => 'Vous avez besoin d\'un jour de congé vendredi. Parlez-en à votre responsable.', 'tags' => ['work', 'admin']],
                ['title' => 'Problème d\'ordinateur', 'description' => 'Votre ordinateur ne marche plus. Appelez le service informatique et expliquez le problème.', 'tags' => ['work', 'tech', 'phone']],
            ],
        ],

        // 7
        [
            'title' => 'Démarches administratives',
            'objectives' => [
                'remplir un formulaire et répondre aux questions d\'un agent',
                'demander des informations par téléphone',
                'comprendre une démarche en plusieurs étapes',
            ],
            'vocabulary' => [
                'das Amt' => 'le service administratif',
                'das Formular' => 'le formulaire',
                'ausfüllen' => 'remplir',
                'unterschreiben' => 'signer',
                'der Ausweis' => 'la pièce d\'identité',
                'der Reisepass' => 'le passeport',
                'die Aufenthaltserlaubnis' => 'le titre de séjour',
                'sich anmelden' => 's\'inscrire, déclarer son domicile',
                'der Antrag' => 'la demande (officielle)',
                'beantragen' => 'demander (officiellement)',
                'die Unterlagen' => 'les documents',
                'die Kopie' => 'la copie',
                'gültig' => 'valable',
                'die Frist' => 'le délai',
                'die Wartenummer' => 'le numéro d\'attente',
                'die Bescheinigung' => 'l\'attestation',
            ],
            'grammar' => [
                'Les questions indirectes : « Können Sie mir sagen, wo das Formular ist? » (verbe à la fin).',
                'Le passif simple pour comprendre les consignes : « Das Formular wird unterschrieben. »',
            ],
            'functions' => [
                'Se renseigner : « Welche Unterlagen brauche ich für die Anmeldung? »',
                'Demander de répéter lentement : « Könnten Sie das bitte langsamer sagen? »',
            ],
            'pronunciation' => [
                'Les mots composés : accent sur le premier élément : « AUFenthaltserlaubnis ».',
            ],
            'spoken' => [
                '« Ziehen Sie bitte eine Nummer! » : prenez un numéro (dans les administrations).',
            ],
            'pitfalls' => [
                'Dans une question indirecte, le verbe va à la fin : « Wissen Sie, wann das Amt öffnet? », pas « wann öffnet das Amt ».',
            ],
            'situations' => [
                ['title' => 'Déclarer son domicile', 'description' => 'Vous venez d\'emménager. À la mairie, vous déclarez votre nouvelle adresse et répondez aux questions de l\'agent.', 'tags' => ['admin']],
                ['title' => 'Ouvrir un compte bancaire', 'description' => 'Vous voulez ouvrir un compte. Demandez les documents nécessaires et les frais.', 'tags' => ['admin', 'business']],
                ['title' => 'Renouveler un document', 'description' => 'Votre titre de séjour expire bientôt. Appelez le service compétent pour prendre rendez-vous.', 'tags' => ['admin', 'phone']],
            ],
        ],

        // 8
        [
            'title' => 'Au téléphone',
            'objectives' => [
                'commencer et finir un appel téléphonique',
                'laisser et prendre un message',
                'épeler et noter des informations',
            ],
            'vocabulary' => [
                'anrufen' => 'appeler',
                'zurückrufen' => 'rappeler',
                'am Apparat' => 'à l\'appareil',
                'verbinden' => 'passer (quelqu\'un), mettre en relation',
                'besetzt' => 'occupé',
                'die Nachricht' => 'le message',
                'der Anrufbeantworter' => 'le répondeur',
                'ausrichten' => 'transmettre (un message)',
                'erreichen' => 'joindre',
                'die Verbindung' => 'la connexion, la ligne',
                'schlecht verstehen' => 'mal comprendre',
                'Moment, bitte.' => 'un instant, s\'il vous plaît',
                'Auf Wiederhören!' => 'au revoir (au téléphone)',
                'die Durchwahl' => 'le numéro direct',
                'Bescheid geben' => 'tenir au courant',
                'per SMS' => 'par SMS',
            ],
            'grammar' => [
                'Les verbes séparables au présent et au Perfekt : « Ich rufe Sie zurück. », « Ich habe ihn angerufen. »',
                'Le datif des pronoms personnels : « Können Sie ihm etwas ausrichten? »',
            ],
            'functions' => [
                'Se présenter au téléphone : « Guten Tag, hier ist Kofi Mensah von der Firma … »',
                'Laisser un message : « Können Sie Frau Weber bitte ausrichten, dass ich angerufen habe? »',
                'Finir : « Vielen Dank, auf Wiederhören! »',
            ],
            'pronunciation' => [
                'Épeler avec l\'alphabet allemand : A [â], E [é], I [i], J [yott], V [faou], W [vé], Y [upsilon].',
            ],
            'spoken' => [
                'Au téléphone, on se présente par son NOM de famille : « Mensah, guten Tag. »',
            ],
            'pitfalls' => [
                'Au téléphone, on dit « Auf Wiederhören » (au revoir… entendre), pas « Auf Wiedersehen ».',
            ],
            'situations' => [
                ['title' => 'Appeler un client', 'description' => 'Vous appelez un client pour confirmer une livraison, mais il n\'est pas là. Laissez un message à sa collègue.', 'tags' => ['work', 'phone', 'business']],
                ['title' => 'Prendre un message', 'description' => 'Le téléphone de votre collègue sonne. Répondez, prenez le message et notez le numéro.', 'tags' => ['work', 'phone']],
                ['title' => 'Annuler un rendez-vous', 'description' => 'Vous ne pouvez pas aller à votre rendez-vous chez le dentiste. Appelez pour l\'annuler et en fixer un autre.', 'tags' => ['health', 'phone']],
            ],
        ],

        // 9
        [
            'title' => 'Voyage et hébergement',
            'objectives' => [
                'réserver une chambre d\'hôtel',
                'décrire un problème pendant un séjour',
                'demander des conseils touristiques',
            ],
            'vocabulary' => [
                'das Hotel' => 'l\'hôtel',
                'das Einzelzimmer' => 'la chambre simple',
                'das Doppelzimmer' => 'la chambre double',
                'mit Frühstück' => 'avec petit-déjeuner',
                'die Übernachtung' => 'la nuit (d\'hôtel)',
                'einchecken / auschecken' => 'arriver / quitter (l\'hôtel)',
                'der Schlüssel' => 'la clé',
                'funktionieren' => 'fonctionner',
                'die Heizung' => 'le chauffage',
                'die Klimaanlage' => 'la climatisation',
                'das WLAN' => 'le wifi',
                'die Sehenswürdigkeit' => 'le lieu touristique',
                'der Ausflug' => 'l\'excursion',
                'das Gepäck' => 'les bagages',
                'die Rezeption' => 'la réception',
                'buchen' => 'réserver (voyage)',
            ],
            'grammar' => [
                'Les prépositions de temps : vom … bis zum (« vom 3. bis zum 5. Mai »), für drei Nächte.',
                'Les verbes pronominaux : « sich freuen auf », « sich erholen ».',
            ],
            'functions' => [
                'Réserver : « Haben Sie vom 3. bis zum 5. Mai ein Doppelzimmer frei? »',
                'Signaler un problème : « Die Heizung in meinem Zimmer funktioniert nicht. »',
                'Demander conseil : « Was kann man hier in der Nähe besichtigen? »',
            ],
            'pronunciation' => [
                'Le « ch » après « a, o, u » est dur (fond de la gorge) : « Nacht », « Buch » ; après « e, i, ä, ü » il est doux : « nicht », « ich ».',
            ],
            'spoken' => [
                '« Ist das Frühstück inklusive? » : le petit-déjeuner est-il compris ?',
            ],
            'pitfalls' => [
                'Ne confondez pas « buchen » (réserver un voyage, un vol) et « reservieren » (réserver une table, une chambre) : les deux existent, mais un « Buch » est un livre !',
            ],
            'situations' => [
                ['title' => 'Réserver pour un déplacement', 'description' => 'Votre entreprise vous envoie à une conférence. Réservez une chambre pour trois nuits.', 'tags' => ['work', 'travel', 'phone']],
                ['title' => 'Un problème à l\'hôtel', 'description' => 'Le wifi et le chauffage ne marchent pas dans votre chambre. Expliquez-le à la réception.', 'tags' => ['travel']],
                ['title' => 'Conseils à l\'office du tourisme', 'description' => 'Vous avez une journée libre en voyage. Demandez des idées de visites et d\'excursions.', 'tags' => ['travel', 'conversation']],
            ],
        ],

        // 10
        [
            'title' => 'Médias et technologie',
            'objectives' => [
                'parler de votre usage du téléphone et d\'internet',
                'expliquer un problème technique simple',
                'donner votre avis sur les réseaux sociaux',
            ],
            'vocabulary' => [
                'das Handy' => 'le téléphone portable',
                'das Internet' => 'internet',
                'die App' => 'l\'application',
                'herunterladen' => 'télécharger',
                'das Passwort' => 'le mot de passe',
                'speichern' => 'enregistrer',
                'löschen' => 'effacer',
                'der Akku' => 'la batterie',
                'aufladen' => 'recharger',
                'online / offline' => 'en ligne / hors ligne',
                'die Nachricht schicken' => 'envoyer un message',
                'die sozialen Medien' => 'les réseaux sociaux',
                'die Videokonferenz' => 'la visioconférence',
                'der Bildschirm' => 'l\'écran',
                'nützlich' => 'utile',
                'gefährlich' => 'dangereux',
            ],
            'grammar' => [
                'Les conjonctions wenn (si, quand) avec le verbe à la fin : « Wenn der Akku leer ist, lade ich das Handy auf. »',
                'La subordonnée avec dass pour donner son avis : « Ich finde, dass Handys nützlich sind. »',
            ],
            'functions' => [
                'Donner son avis : « Meiner Meinung nach verbringen Kinder zu viel Zeit am Handy. »',
                'Expliquer un problème : « Ich kann mich nicht einloggen, ich habe mein Passwort vergessen. »',
            ],
            'pronunciation' => [
                'Les mots anglais gardent souvent leur prononciation anglaise : « Handy » [hèndi], « online ».',
            ],
            'spoken' => [
                '« Das Handy » (le portable) n\'existe pas en anglais : c\'est un mot allemand !',
            ],
            'pitfalls' => [
                'Ne dites pas « Ich finde dass ist gut » : après « dass », le verbe va à la fin (« dass das gut ist »).',
            ],
            'situations' => [
                ['title' => 'Aider un collègue avec une application', 'description' => 'Un collègue ne sait pas installer l\'application de l\'entreprise. Expliquez-lui étape par étape.', 'tags' => ['work', 'tech']],
                ['title' => 'Débat : les enfants et les écrans', 'description' => 'Avec des parents à l\'école, vous discutez du temps que les enfants passent sur les écrans.', 'tags' => ['family', 'tech', 'conversation']],
                ['title' => 'Préparer une visioconférence', 'description' => 'Avant une réunion en ligne, vous vérifiez avec un collègue le son, la caméra et la connexion.', 'tags' => ['work', 'tech']],
            ],
        ],

        // 11
        [
            'title' => 'Environnement et météo',
            'objectives' => [
                'parler du temps qu\'il fait et des saisons',
                'comparer le climat de deux pays',
                'parler de gestes simples pour l\'environnement',
            ],
            'vocabulary' => [
                'das Wetter' => 'le temps (météo)',
                'die Sonne scheint' => 'le soleil brille',
                'es regnet' => 'il pleut',
                'es schneit' => 'il neige',
                'der Wind' => 'le vent',
                'heiß / kalt' => 'très chaud / froid',
                'die Jahreszeit' => 'la saison',
                'der Sommer / der Winter' => 'l\'été / l\'hiver',
                'die Regenzeit' => 'la saison des pluies',
                'das Klima' => 'le climat',
                'die Umwelt' => 'l\'environnement',
                'der Müll' => 'les déchets',
                'trennen' => 'trier',
                'Energie sparen' => 'économiser l\'énergie',
                'die Plastiktüte' => 'le sac plastique',
                'schützen' => 'protéger',
            ],
            'grammar' => [
                'Les verbes impersonnels avec « es » : « es regnet, es ist kalt, es gibt viel Regen ».',
                'Le comparatif dans les comparaisons de pays : « Bei uns ist es wärmer als hier. »',
            ],
            'functions' => [
                'Parler du temps : « Heute ist es sonnig, aber morgen soll es regnen. »',
                'Comparer : « In meinem Land gibt es keinen Schnee, aber eine Regenzeit. »',
            ],
            'pronunciation' => [
                'Le « ei » de « scheint », « schneit » : [aï].',
            ],
            'spoken' => [
                '« Was für ein Wetter! » : quel temps ! (pour se plaindre ou s\'émerveiller).',
            ],
            'pitfalls' => [
                'Ne dites pas « Es fait froid » → « Es macht kalt » : on dit « Es ist kalt ».',
            ],
            'situations' => [
                ['title' => 'Premier hiver', 'description' => 'C\'est votre premier hiver dans un pays froid. Un voisin vous demande comment vous le vivez.', 'tags' => ['conversation', 'family']],
                ['title' => 'Le tri au travail', 'description' => 'Votre entreprise met en place le tri des déchets. Expliquez les règles à un nouveau collègue.', 'tags' => ['work']],
                ['title' => 'Le climat de mon pays', 'description' => 'Un ami germanophone veut vous rendre visite. Il demande quelle est la meilleure saison pour venir.', 'tags' => ['travel', 'conversation']],
            ],
        ],

        // 12
        [
            'title' => 'Apprendre et se former',
            'objectives' => [
                'parler de votre apprentissage de l\'allemand',
                'donner des conseils',
                'parler de votre parcours scolaire',
            ],
            'vocabulary' => [
                'lernen' => 'apprendre',
                'üben' => 's\'exercer',
                'wiederholen' => 'répéter, réviser',
                'verstehen' => 'comprendre',
                'die Grammatik' => 'la grammaire',
                'die Aussprache' => 'la prononciation',
                'der Wortschatz' => 'le vocabulaire',
                'der Fehler' => 'la faute',
                'der Kurs' => 'le cours',
                'das Zeugnis' => 'le bulletin, le certificat scolaire',
                'die Note' => 'la note',
                'das Abitur' => 'le baccalauréat (Allemagne)',
                'schwierig / leicht' => 'difficile / facile',
                'der Tipp' => 'le conseil',
                'sich verbessern' => 's\'améliorer',
                'Fortschritte machen' => 'faire des progrès',
            ],
            'grammar' => [
                'Le prétérit des verbes de modalité pour parler du passé scolaire : « Ich musste viel lernen. », « Ich konnte gut rechnen. »',
                'Le conseil avec sollte : « Du solltest jeden Tag ein bisschen sprechen. »',
            ],
            'functions' => [
                'Parler de son apprentissage : « Deutsch ist schwierig, aber ich mache Fortschritte. »',
                'Donner un conseil : « Du solltest Filme auf Deutsch ansehen. »',
            ],
            'pronunciation' => [
                'Le « ü » de « üben » est long ; le « ö » de « Wörter » est bref.',
            ],
            'spoken' => [
                '« Ich verstehe nur Bahnhof » : je n\'y comprends rien (mot à mot : je ne comprends que « gare ») !',
            ],
            'pitfalls' => [
                'Ne confondez pas « lernen » (apprendre, étudier) et « lehren » (enseigner).',
            ],
            'situations' => [
                ['title' => 'Bilan avec le professeur', 'description' => 'Votre professeur vous demande ce qui est facile ou difficile pour vous en allemand et comment vous travaillez.', 'tags' => ['studies', 'education']],
                ['title' => 'Conseils à un débutant', 'description' => 'Un ami commence à apprendre l\'allemand. Donnez-lui vos meilleurs conseils.', 'tags' => ['conversation', 'education']],
                ['title' => 'Faire reconnaître ses diplômes', 'description' => 'Au bureau d\'orientation, vous parlez de votre parcours scolaire et de vos diplômes.', 'tags' => ['admin', 'studies', 'work']],
            ],
        ],

    ],

];
