<?php

/*
|--------------------------------------------------------------------------
| Programme officiel d'ALLEMAND — niveau B2 (intermédiaire avancé)
|--------------------------------------------------------------------------
|
| Contenu original, aligné sur les descripteurs B2 du CECRL : communiquer avec
| spontanéité et aisance avec un locuteur natif, s'exprimer de façon claire et
| détaillée sur une grande gamme de sujets, défendre un point de vue en
| développant les avantages et les inconvénients de différentes options.
|
| Allemand standard (Hochdeutsch). Même structure que le programme d'anglais
| et que de/b1.php. Situations au Togo ou dans un cadre international, sans
| nommer de pays. Aucune promesse de voyage, de visa ni d'emploi.
|
*/

return [

    'title' => 'B2 — Intermédiaire avancé : convaincre et travailler en allemand',

    'units' => [

        // 1
        [
            'title' => 'In der Besprechung : participer à une réunion',
            'objectives' => [
                'prendre la parole, interrompre poliment et garder la parole',
                'reformuler, résumer et vérifier que tout le monde a compris',
                'conduire une réunion : ordre du jour, temps, décisions',
            ],
            'vocabulary' => [
                'die Besprechung' => 'la réunion',
                'die Tagesordnung' => 'l\'ordre du jour',
                'der Tagesordnungspunkt' => 'le point de l\'ordre du jour',
                'das Protokoll' => 'le compte rendu',
                'die Entscheidung treffen' => 'prendre une décision',
                'zusammenfassen' => 'résumer',
                'unterbrechen' => 'interrompre',
                'das Wort ergreifen' => 'prendre la parole',
                'zustimmen' => 'approuver',
                'einwenden' => 'objecter',
                'der Einwand' => 'l\'objection',
                'festhalten' => 'retenir (noter)',
                'die Frist' => 'l\'échéance',
                'verschieben' => 'reporter',
                'zuständig sein für' => 'être chargé de',
                'der Vorschlag' => 'la proposition',
                'abstimmen' => 'voter',
                'sich einigen auf' => 'se mettre d\'accord sur',
                'im Großen und Ganzen' => 'dans l\'ensemble',
            ],
            'grammar' => [
                'Les connecteurs à deux éléments : sowohl … als auch, weder … noch, entweder … oder, nicht nur … sondern auch.',
                'Le subjonctif II pour adoucir : « Ich würde vorschlagen, dass … », « Dürfte ich kurz etwas ergänzen? ».',
                'Les verbes à préposition et le pronom adverbial : « Worüber sprechen wir? — Darüber haben wir schon gesprochen. »',
            ],
            'functions' => [
                'Interrompre poliment : « Entschuldigung, darf ich kurz unterbrechen? »',
                'Reformuler : « Wenn ich Sie richtig verstehe, meinen Sie, dass … »',
                'Conclure : « Halten wir fest: Wir verschieben die Entscheidung auf nächste Woche. »',
            ],
            'pronunciation' => [
                'L\'accent de la phrase sur le mot important : « Wir verschieben die Entscheidung auf NÄCHSTE Woche. »',
                '« Tagesordnung » : accent sur « Ta », les syllabes suivantes plus légères.',
            ],
            'spoken' => [
                '« Lassen Sie mich ausreden. » : laissez-moi finir.',
                '« Gut, dann machen wir weiter. » : bien, alors continuons.',
            ],
            'pitfalls' => [
                '« darüber, dafür, damit » remplacent « über das, für das » quand il s\'agit d\'une chose, jamais d\'une personne : « über ihn » pour une personne.',
                '« Protokoll » est le compte rendu d\'une réunion, pas seulement le « protocole » diplomatique.',
            ],
            'situations' => [
                ['title' => 'Réunion de projet', 'description' => 'Réunion à Lomé avec des partenaires germanophones sur un projet commun : vous prenez la parole, interrompez et faites le résumé.', 'tags' => ['work', 'business']],
                ['title' => 'Visioconférence internationale', 'description' => 'Visioconférence entre vos bureaux de Lomé et une filiale à l\'étranger : la connexion est mauvaise, vous gérez les échanges et clarifiez en allemand.', 'tags' => ['work', 'tech', 'phone']],
                ['title' => 'Conseil d\'association', 'description' => 'Vous présidez une réunion d\'une association d\'anciens élèves de Kara avec des membres germanophones et faites respecter l\'ordre du jour.', 'tags' => ['conversation', 'work']],
            ],
        ],

        // 2
        [
            'title' => 'Verhandeln : négocier un accord',
            'objectives' => [
                'présenter une offre et défendre vos intérêts',
                'faire une concession en échange d\'une contrepartie',
                'conclure un accord et en vérifier les termes',
            ],
            'vocabulary' => [
                'verhandeln' => 'négocier',
                'die Verhandlung' => 'la négociation',
                'das Angebot' => 'l\'offre',
                'das Gegenangebot' => 'la contre-proposition',
                'die Bedingung' => 'la condition',
                'der Kompromiss' => 'le compromis',
                'entgegenkommen' => 'faire un pas vers',
                'im Gegenzug' => 'en contrepartie',
                'die Exklusivität' => 'l\'exclusivité',
                'die Laufzeit' => 'la durée (d\'un contrat)',
                'die Kaution' => 'la caution',
                'der Mietvertrag' => 'le bail',
                'die Gewinnspanne' => 'la marge',
                'sich lohnen' => 'valoir la peine',
                'ablehnen' => 'refuser',
                'annehmen' => 'accepter',
                'unterschreiben' => 'signer',
                'verbindlich' => 'ferme, qui engage',
            ],
            'grammar' => [
                'Les conditions au subjonctif II : « Wenn Sie die Laufzeit verlängern würden, könnten wir den Preis senken. »',
                'La conditionnelle sans « wenn », verbe en tête : « Sollten Sie mehr bestellen, gewähren wir zehn Prozent. »',
                'Le passif avec un modal pour les conditions : « Die Ware muss bis Ende Mai geliefert werden. »',
            ],
            'functions' => [
                'Proposer une contrepartie : « Wir kommen Ihnen beim Preis entgegen, wenn Sie im Voraus zahlen. »',
                'Refuser sans fermer la porte : « Das können wir so leider nicht annehmen, aber … »',
                'Vérifier l\'accord : « Damit wir uns richtig verstehen: Die Laufzeit beträgt zwei Jahre, richtig? »',
            ],
            'pronunciation' => [
                '« Verhandlung » : « ver » sans accent, accent sur « hand ».',
                'Garder une intonation calme et montante pour une proposition : « Wie wäre es mit …? »',
            ],
            'spoken' => [
                '« Das ist unser letztes Wort. » : c\'est notre dernier mot.',
                '« Da müssen wir noch einmal drüber reden. » : il faut qu\'on en reparle.',
            ],
            'pitfalls' => [
                '« eventuell » veut dire « peut-être » ; « finalement » se dit « schließlich ».',
                '« Die Kaution » est la caution d\'une location ; « garantie » d\'un produit se dit « die Garantie ».',
            ],
            'situations' => [
                ['title' => 'Contrat de distribution', 'description' => 'Vous négociez avec une entreprise internationale germanophone l\'exclusivité de la distribution de ses produits au Togo.', 'tags' => ['business']],
                ['title' => 'Salaire à l\'embauche', 'description' => 'Une entreprise internationale du port autonome de Lomé vous propose un poste : vous négociez votre salaire et vos avantages en allemand.', 'tags' => ['work']],
                ['title' => 'Location d\'entrepôt', 'description' => 'Vous négociez le loyer et la durée du bail d\'un entrepôt près du port autonome de Lomé avec un investisseur germanophone.', 'tags' => ['business', 'admin']],
            ],
        ],

        // 3
        [
            'title' => 'Karriere : carrière et développement professionnel',
            'objectives' => [
                'présenter vos réussites avec des résultats concrets',
                'parler de vos objectifs professionnels et de ce qui vous motive',
                'recevoir et donner un avis sur un travail',
            ],
            'vocabulary' => [
                'die Karriere' => 'la carrière',
                'die Beförderung' => 'la promotion',
                'befördert werden' => 'être promu',
                'die Leistung' => 'la performance',
                'das Ergebnis' => 'le résultat',
                'die Verantwortung übernehmen' => 'prendre des responsabilités',
                'die Führungskraft' => 'le cadre dirigeant',
                'die Weiterbildung' => 'la formation continue',
                'die Kompetenz' => 'la compétence',
                'das Feedback' => 'le retour',
                'das Mitarbeitergespräch' => 'l\'entretien annuel',
                'die Zielvereinbarung' => 'la fixation d\'objectifs',
                'sich weiterentwickeln' => 'progresser',
                'das Netzwerk' => 'le réseau',
                'die Herausforderung' => 'le défi',
                'erreichen' => 'atteindre',
                'steigern' => 'augmenter',
                'überzeugen' => 'convaincre',
            ],
            'grammar' => [
                'Le passif au passé composé : « Ich bin letztes Jahr befördert worden. »',
                'Les participes employés comme adjectifs : « die erreichten Ziele », « ein wachsendes Team ».',
                'Les propositions infinitives : « Mein Ziel ist es, ein Team zu leiten. »',
            ],
            'functions' => [
                'Présenter un résultat : « Unter meiner Leitung ist der Umsatz um fünfzehn Prozent gestiegen. »',
                'Dire son objectif : « In drei Jahren möchte ich die Abteilung leiten. »',
                'Recevoir une critique : « Danke für das Feedback, daran werde ich arbeiten. »',
            ],
            'pronunciation' => [
                '« Beförderung » : « ö » arrondi, accent sur « för ».',
                'Les chiffres en pourcentage : « fünfzehn Prozent », accent sur « zent ».',
            ],
            'spoken' => [
                '« Das hat sich ausgezahlt. » : ça a payé.',
                '« Ich bin am Ball geblieben. » : j\'ai persévéré.',
            ],
            'pitfalls' => [
                '« die Karriere » se prononce à la française mais s\'écrit avec deux « r » ; « Kariere » est faux.',
                'Passif au passé composé : « worden », pas « geworden » : « Ich bin befördert worden ».',
            ],
            'situations' => [
                ['title' => 'Entretien de promotion', 'description' => 'Vous défendez votre candidature à un poste de responsable régional devant la direction germanophone de votre entreprise internationale à Lomé.', 'tags' => ['work']],
                ['title' => 'Entretien d\'évaluation', 'description' => 'Votre responsable germanophone, en visite à Lomé, fait le bilan de votre année : résultats, difficultés, objectifs.', 'tags' => ['work']],
                ['title' => 'Réseautage à l\'étranger', 'description' => 'Lors d\'un salon professionnel international, à l\'étranger, vous présentez votre parcours à une personne influente germanophone.', 'tags' => ['business', 'travel']],
            ],
        ],

        // 4
        [
            'title' => 'Gesellschaft : débattre de questions de société',
            'objectives' => [
                'exposer un point de vue argumenté avec des exemples',
                'nuancer, concéder et réfuter un argument',
                'conclure un débat en résumant les positions',
            ],
            'vocabulary' => [
                'die Gesellschaft' => 'la société',
                'die Jugendarbeitslosigkeit' => 'le chômage des jeunes',
                'die Bildung' => 'l\'éducation',
                'die Chancengleichheit' => 'l\'égalité des chances',
                'das Argument' => 'l\'argument',
                'behaupten' => 'affirmer',
                'widerlegen' => 'réfuter',
                'einräumen' => 'concéder',
                'zwar … aber' => 'certes… mais',
                'dennoch' => 'néanmoins',
                'hingegen' => 'en revanche',
                'die Auswirkung' => 'l\'effet',
                'der Einfluss' => 'l\'influence',
                'die Verantwortung' => 'la responsabilité',
                'fördern' => 'encourager',
                'verhindern' => 'empêcher',
                'die Lösung' => 'la solution',
                'nachhaltig' => 'durable',
            ],
            'grammar' => [
                'Concéder avec « zwar … aber » : « Das ist zwar teuer, aber es lohnt sich. »',
                'Le discours indirect au subjonctif I : « Er sagt, das sei nicht möglich. »',
                'Les connecteurs hingegen, dennoch, folglich, avec le verbe en deuxième position.',
            ],
            'functions' => [
                'Exposer : « Ich bin der Ansicht, dass die Schule mehr Praxis anbieten sollte. »',
                'Concéder : « Ich gebe zu, dass das ein gutes Argument ist. Dennoch … »',
                'Résumer : « Zusammenfassend lässt sich sagen, dass … »',
            ],
            'pronunciation' => [
                '« Gesellschaft » : « sch » + « aft », accent sur « sell ».',
                'Les mots longs se découpent : « Jugend-arbeits-losigkeit ».',
            ],
            'spoken' => [
                '« Da ist etwas dran. » : il y a du vrai là-dedans.',
                '« Das sehe ich ganz anders. » : je vois les choses tout autrement.',
            ],
            'pitfalls' => [
                'Le subjonctif I (« sei », « habe ») sert à rapporter les paroles d\'un autre, pas à donner son propre avis.',
                '« Die Bildung » veut dire l\'éducation, la formation, pas « le bâtiment » (« das Gebäude »).',
            ],
            'situations' => [
                ['title' => 'Débat sur l\'emploi des jeunes', 'description' => 'Dans un débat en allemand à l\'université de Lomé, vous défendez ou critiquez l\'idée que les jeunes diplômés devraient créer leur entreprise.', 'tags' => ['studies', 'exam', 'education']],
                ['title' => 'Table ronde sur l\'éducation', 'description' => 'Vous participez à une table ronde avec des enseignants germanophones sur l\'enseignement des langues dans les écoles togolaises.', 'tags' => ['education', 'work']],
                ['title' => 'Discussion entre amis', 'description' => 'En visioconférence, vous débattez avec des amis germanophones de l\'effet des réseaux sociaux sur la jeunesse togolaise.', 'tags' => ['conversation', 'tech']],
            ],
        ],

        // 5
        [
            'title' => 'Marketing und Wettbewerb : marketing, clients et concurrence',
            'objectives' => [
                'présenter un produit, sa cible et ce qui le distingue',
                'analyser des ventes et la concurrence',
                'proposer une action commerciale et la justifier',
            ],
            'vocabulary' => [
                'die Marke' => 'la marque',
                'die Zielgruppe' => 'le public cible',
                'der Wettbewerb' => 'la concurrence',
                'der Konkurrent' => 'le concurrent',
                'der Marktanteil' => 'la part de marché',
                'der Umsatz' => 'le chiffre d\'affaires',
                'der Gewinn' => 'le bénéfice',
                'die Werbung' => 'la publicité',
                'die Kampagne' => 'la campagne',
                'das Alleinstellungsmerkmal' => 'l\'atout unique',
                'die Kundenbindung' => 'la fidélisation',
                'der Vertrieb' => 'la distribution',
                'die Nachfrage' => 'la demande',
                'das Angebot' => 'l\'offre',
                'sich abheben von' => 'se distinguer de',
                'einführen' => 'lancer (un produit)',
                'das Quartal' => 'le trimestre',
                'die Umfrage' => 'le sondage',
            ],
            'grammar' => [
                'Les participes présents comme adjectifs : « die steigende Nachfrage », « ein überzeugendes Angebot ».',
                'Le génitif dans les analyses : « der Umsatz des letzten Quartals ».',
                'Les comparaisons de chiffres : « doppelt so hoch wie », « um zehn Prozent niedriger als ».',
            ],
            'functions' => [
                'Présenter un produit : « Unser Saft hebt sich durch natürliche Zutaten von der Konkurrenz ab. »',
                'Analyser : « Im Vergleich zum Vorquartal ist der Umsatz leicht gesunken. »',
                'Proposer : « Ich schlage eine Kampagne auf WhatsApp vor, um junge Kunden zu erreichen. »',
            ],
            'pronunciation' => [
                '« Quartal » : « qu » se dit « kv » : « kvar-tal ».',
                '« Alleinstellungsmerkmal » : découper « Allein-stellungs-merkmal ».',
            ],
            'spoken' => [
                '« Das kommt bei den Kunden gut an. » : ça plaît aux clients.',
                '« Wir müssen am Ball bleiben. » : il ne faut pas lâcher.',
            ],
            'pitfalls' => [
                '« der Umsatz » (chiffre d\'affaires) n\'est pas « der Gewinn » (bénéfice).',
                '« die Konkurrenz » désigne la concurrence ; un concurrent est « der Konkurrent » ou « der Wettbewerber ».',
            ],
            'situations' => [
                ['title' => 'Présenter sa marque', 'description' => 'Vous présentez votre marque de jus de fruits togolais à l\'acheteur germanophone d\'une chaîne internationale de supermarchés.', 'tags' => ['business', 'market']],
                ['title' => 'Réunion marketing', 'description' => 'Vous analysez les ventes du trimestre avec votre équipe internationale à Lomé et proposez une campagne sur WhatsApp.', 'tags' => ['work', 'business', 'tech']],
                ['title' => 'Étude de cas', 'description' => 'En école de commerce à Lomé, vous analysez en allemand la stratégie d\'une entreprise togolaise.', 'tags' => ['studies', 'exam']],
            ],
        ],

        // 6
        [
            'title' => 'Hätte ich doch … : regrets, reproches et hypothèses sur le passé',
            'objectives' => [
                'exprimer un regret sur ce qui s\'est passé',
                'faire un reproche poli',
                'imaginer ce qui se serait passé autrement',
            ],
            'vocabulary' => [
                'bereuen' => 'regretter',
                'der Fehler' => 'l\'erreur',
                'der Vorwurf' => 'le reproche',
                'vorwerfen' => 'reprocher',
                'hätte … sollen' => 'aurait dû',
                'hätte … können' => 'aurait pu',
                'rechtzeitig' => 'à temps',
                'die Folge' => 'la conséquence',
                'vermeiden' => 'éviter',
                'die Ursache' => 'la cause',
                'schiefgehen' => 'mal tourner',
                'verpassen' => 'manquer, rater',
                'sich vorbereiten' => 'se préparer',
                'aus Fehlern lernen' => 'apprendre de ses erreurs',
                'an deiner Stelle' => 'à ta place',
                'im Nachhinein' => 'avec le recul',
                'eigentlich' => 'en fait',
                'leider' => 'malheureusement',
            ],
            'grammar' => [
                'Le subjonctif II passé : « Wenn ich das gewusst hätte, wäre ich früher gekommen. »',
                'Le double infinitif avec un modal : « Wir hätten den Kunden anrufen sollen. »',
                'Le regret avec doch : « Hätte ich doch mehr gespart! »',
            ],
            'functions' => [
                'Regretter : « Ich hätte mich besser vorbereiten sollen. »',
                'Faire un reproche poli : « Sie hätten uns früher informieren können. »',
                'Faire une hypothèse : « Wäre der Lastwagen nicht ausgefallen, wäre das Paket pünktlich angekommen. »',
            ],
            'pronunciation' => [
                '« hätte » et « wäre » : bien distinguer « ä » (è) de « hatte » et « war ».',
                'Le double infinitif : accent sur le verbe principal : « Ich hätte ANRUFEN sollen. »',
            ],
            'spoken' => [
                '« Hinterher ist man immer schlauer. » : après coup, on est toujours plus malin.',
                '« Das ist dumm gelaufen. » : ça s\'est mal passé (familier).',
            ],
            'pitfalls' => [
                'Avec un modal au subjonctif passé, deux infinitifs à la fin : « hätte kommen sollen », jamais « hätte gesollt kommen ».',
                '« eigentlich » veut dire « en fait », pas « effectivement » (« tatsächlich »).',
            ],
            'situations' => [
                ['title' => 'Bilan d\'un projet raté', 'description' => 'Le lancement de votre produit au Grand Marché de Lomé a échoué : vous analysez avec votre associé germanophone ce que vous auriez dû faire.', 'tags' => ['business', 'market']],
                ['title' => 'Colis perdu', 'description' => 'Un colis envoyé à l\'étranger n\'est jamais arrivé : vous faites des hypothèses avec le transporteur germanophone au téléphone.', 'tags' => ['transport', 'business', 'phone']],
                ['title' => 'Conseils à un cadet', 'description' => 'Un jeune de votre famille, étudiant à Kara, vous demande en allemand ce que vous auriez fait différemment à son âge.', 'tags' => ['family', 'studies']],
            ],
        ],

        // 7
        [
            'title' => 'Geschäftliche Kommunikation : communication professionnelle écrite et dictée',
            'objectives' => [
                'dicter un e-mail professionnel clair et poli',
                'choisir le bon niveau de formalité',
                'relancer, s\'excuser et demander un délai par écrit',
            ],
            'vocabulary' => [
                'die E-Mail' => 'l\'e-mail',
                'Sehr geehrte Frau …' => 'Madame …',
                'Sehr geehrter Herr …' => 'Monsieur …',
                'Mit freundlichen Grüßen' => 'cordialement',
                'der Betreff' => 'l\'objet',
                'im Anhang' => 'en pièce jointe',
                'die Rechnung' => 'la facture',
                'die Zahlungserinnerung' => 'la relance de paiement',
                'fällig' => 'échu',
                'umgehend' => 'sans délai',
                'sich entschuldigen für' => 's\'excuser de',
                'um Verständnis bitten' => 'demander de la compréhension',
                'die Verlängerung' => 'la prolongation',
                'die Bewerbung' => 'la candidature',
                'der Lebenslauf' => 'le CV',
                'beifügen' => 'joindre',
                'Ich freue mich auf Ihre Antwort' => 'dans l\'attente de votre réponse',
            ],
            'grammar' => [
                'Les formules nominales du style écrit : « nach Erhalt der Zahlung », « bei Rückfragen ».',
                'La politesse par le subjonctif II : « Wir wären Ihnen dankbar, wenn … ».',
                'Les prépositions du génitif : aufgrund, wegen, trotz, innerhalb (« innerhalb von zehn Tagen »).',
            ],
            'functions' => [
                'Relancer : « Leider haben wir bis heute keine Zahlung erhalten. Wir bitten Sie, den Betrag umgehend zu überweisen. »',
                'Demander un délai : « Wäre es möglich, die Frist um eine Woche zu verlängern? »',
                'Joindre : « Im Anhang finden Sie meinen Lebenslauf. »',
            ],
            'pronunciation' => [
                'Dicter la ponctuation : « Komma », « Punkt », « neuer Absatz ».',
                '« Grüßen » : « ü » arrondi et « ß » = « s » dur.',
            ],
            'spoken' => [
                '« Ich melde mich bis Freitag. » : je vous recontacte d\'ici vendredi.',
                '« Kurze Rückfrage: … » : petite question : …',
            ],
            'pitfalls' => [
                'Après « Sehr geehrte Frau Mensah, », la phrase suivante commence par une minuscule en allemand.',
                '« Mit freundlichen Grüßen » s\'écrit sans virgule à la fin.',
            ],
            'situations' => [
                ['title' => 'Relance de paiement', 'description' => 'Vous dictez au professeur un e-mail de relance poli mais ferme pour un client germanophone en retard de paiement.', 'tags' => ['business', 'work']],
                ['title' => 'Candidature par e-mail', 'description' => 'Vous préparez l\'e-mail qui accompagne votre CV pour un poste dans une organisation internationale installée à Lomé.', 'tags' => ['work']],
                ['title' => 'Message à un professeur', 'description' => 'Vous rédigez un message formel à votre directeur de mémoire germanophone de l\'université de Lomé pour demander un délai.', 'tags' => ['studies', 'education']],
            ],
        ],

        // 8
        [
            'title' => 'Öffentliche Gesundheit : santé publique et services',
            'objectives' => [
                'expliquer une démarche de santé étape par étape',
                'informer sur une campagne de prévention',
                'présenter les résultats d\'une action',
            ],
            'vocabulary' => [
                'die Gesundheit' => 'la santé',
                'die Vorsorge' => 'la prévention',
                'die Impfung' => 'la vaccination',
                'impfen' => 'vacciner',
                'die Krankenversicherung' => 'l\'assurance maladie',
                'das Krankenhaus' => 'l\'hôpital',
                'die Notaufnahme' => 'les urgences',
                'die Aufnahme' => 'l\'admission',
                'der Patient / die Patientin' => 'le patient / la patiente',
                'die Behandlung' => 'le traitement',
                'die Untersuchung' => 'l\'examen',
                'die Aufklärung' => 'la sensibilisation',
                'die Kampagne' => 'la campagne',
                'die Bevölkerung' => 'la population',
                'verbreiten' => 'répandre',
                'die Ergebnisse' => 'les résultats',
                'der Bericht' => 'le rapport',
                'die Spende' => 'le don',
            ],
            'grammar' => [
                'Le passif d\'état (sein + participe) : « Die Station ist geschlossen. »',
                'Le passif avec un modal pour expliquer une démarche : « Zuerst muss das Formular ausgefüllt werden. »',
                'Les subordonnées de but et de conséquence : damit, sodass.',
            ],
            'functions' => [
                'Expliquer : « Zuerst werden Sie an der Aufnahme registriert, danach untersucht Sie eine Ärztin. »',
                'Informer : « Die Impfung ist kostenlos und dauert nur wenige Minuten. »',
                'Présenter un résultat : « Dank der Kampagne haben sich deutlich mehr Familien impfen lassen. »',
            ],
            'pronunciation' => [
                '« Notaufnahme » : accent sur « Not ».',
                '« Untersuchung » : « ch » soufflé après « u ».',
            ],
            'spoken' => [
                '« Machen Sie sich keine Sorgen. » : ne vous inquiétez pas.',
                '« Das wird schon wieder. » : ça va s\'arranger.',
            ],
            'pitfalls' => [
                'Passif d\'action (« wird geschlossen ») et passif d\'état (« ist geschlossen ») : le premier décrit l\'action, le second le résultat.',
                '« sich impfen lassen » : se faire vacciner, avec « lassen ».',
            ],
            'situations' => [
                ['title' => 'Campagne de vaccination', 'description' => 'Vous expliquez à une famille germanophone installée à Lomé le déroulement d\'une campagne de vaccination.', 'tags' => ['health', 'family']],
                ['title' => 'Accueil hospitalier', 'description' => 'Vous êtes agent d\'accueil au CHU de Kara : vous expliquez les étapes d\'une hospitalisation à un patient germanophone venu de l\'étranger.', 'tags' => ['health', 'work']],
                ['title' => 'Rapport de mission', 'description' => 'En visioconférence, vous présentez à un partenaire germanophone les résultats d\'une campagne de sensibilisation au Togo.', 'tags' => ['work', 'health', 'tech']],
            ],
        ],

        // 9
        [
            'title' => 'Technik und Innovation : technologie et innovation au Togo',
            'objectives' => [
                'expliquer le fonctionnement d\'un service numérique',
                'discuter des avantages, des risques et des solutions',
                'répondre aux craintes des utilisateurs',
            ],
            'vocabulary' => [
                'die Innovation' => 'l\'innovation',
                'die Digitalisierung' => 'la numérisation',
                'die Anwendung' => 'l\'application',
                'das mobile Bezahlen' => 'le paiement mobile',
                'die Sicherheit' => 'la sécurité',
                'der Datenschutz' => 'la protection des données',
                'die Daten' => 'les données',
                'das Risiko' => 'le risque',
                'die Benutzerfreundlichkeit' => 'la facilité d\'utilisation',
                'entwickeln' => 'développer',
                'der Entwickler / die Entwicklerin' => 'le développeur / la développeuse',
                'das Start-up' => 'la jeune entreprise',
                'die Verbindung' => 'la connexion',
                'zuverlässig' => 'fiable',
                'die Bedenken' => 'les craintes',
                'ausräumen' => 'dissiper',
                'der Fortschritt' => 'le progrès',
                'nutzen' => 'utiliser, profiter de',
            ],
            'grammar' => [
                'Les relatives avec préposition : « die App, mit der man bezahlen kann ».',
                'Les phrases conditionnelles réelles et irréelles comparées : « Wenn das Netz ausfällt, … » / « Wenn es keine Verbindung gäbe, … ».',
                'Les noms en -ung et -heit/-keit formés à partir de verbes et d\'adjectifs.',
            ],
            'functions' => [
                'Expliquer : « Mit dieser App können Händlerinnen ihre Einnahmen jeden Abend überprüfen. »',
                'Répondre à une crainte : « Ihre Bedenken verstehe ich. Deshalb sind alle Zahlungen geschützt. »',
                'Comparer : « Im Vergleich zu Bargeld ist das schneller und sicherer. »',
            ],
            'pronunciation' => [
                '« Datenschutz » : « tz » final = « ts ».',
                'Les mots anglais gardent souvent leur prononciation : « Start-up », « App ».',
            ],
            'spoken' => [
                '« Das ist kinderleicht. » : c\'est très facile.',
                '« Probieren Sie es einfach aus. » : essayez, tout simplement.',
            ],
            'pitfalls' => [
                '« die Daten » (les données) est au pluriel ; « das Datum » est une date du calendrier.',
                '« Bedenken » (craintes) s\'emploie surtout au pluriel : « Ich habe Bedenken ».',
            ],
            'situations' => [
                ['title' => 'Présenter une application', 'description' => 'Vous présentez une application de paiement mobile à des commerçantes du Grand Marché de Lomé et à un investisseur germanophone, et répondez à leurs craintes.', 'tags' => ['tech', 'market', 'business']],
                ['title' => 'Conférence tech internationale', 'description' => 'Dans une conférence technologique internationale, à l\'étranger, vous échangez avec une développeuse germanophone sur l\'innovation au Togo.', 'tags' => ['tech', 'travel']],
                ['title' => 'Débat en classe', 'description' => 'À l\'université de Lomé, vous débattez en allemand des effets du numérique sur l\'emploi au Togo.', 'tags' => ['studies', 'tech']],
            ],
        ],

        // 10
        [
            'title' => 'Konflikte lösen : gérer les tensions et les conflits',
            'objectives' => [
                'calmer une personne mécontente',
                'écouter les deux côtés et reformuler sans prendre parti',
                'proposer une solution acceptable pour tous',
            ],
            'vocabulary' => [
                'der Konflikt' => 'le conflit',
                'der Streit' => 'la dispute',
                'das Missverständnis' => 'le malentendu',
                'sich beschweren' => 'se plaindre',
                'beruhigen' => 'calmer',
                'vermitteln' => 'servir de médiateur',
                'der Standpunkt' => 'le point de vue',
                'nachvollziehen' => 'comprendre (la logique)',
                'Verständnis haben für' => 'comprendre',
                'sachlich' => 'objectif, calme',
                'die Lösung' => 'la solution',
                'sich einigen' => 'se mettre d\'accord',
                'der Kompromiss' => 'le compromis',
                'respektieren' => 'respecter',
                'sich entschuldigen' => 's\'excuser',
                'Druck machen' => 'mettre la pression',
                'die Spannung' => 'la tension',
                'klären' => 'clarifier',
            ],
            'grammar' => [
                'Le discours indirect pour rapporter chaque point de vue : « Sie sagt, sie habe mehr Arbeit als die anderen. »',
                'Les verbes réfléchis à préposition : sich beschweren über, sich einigen auf, sich kümmern um.',
                'Les adoucisseurs : vielleicht, eigentlich, eventuell, ein bisschen.',
            ],
            'functions' => [
                'Calmer : « Ich verstehe, dass Sie verärgert sind. Lassen Sie uns gemeinsam eine Lösung finden. »',
                'Reformuler : « Wenn ich Sie richtig verstehe, fühlen Sie sich ungerecht behandelt. »',
                'Proposer : « Wie wäre es, wenn wir die Aufgaben neu verteilen? »',
            ],
            'pronunciation' => [
                'Voix basse et rythme lent pour calmer : l\'intonation compte autant que les mots.',
                '« Missverständnis » : « ss » dur, accent sur « Miss ».',
            ],
            'spoken' => [
                '« Lassen Sie uns sachlich bleiben. » : restons calmes et objectifs.',
                '« Schwamm drüber. » : on n\'en parle plus (familier).',
            ],
            'pitfalls' => [
                '« nachvollziehen » (comprendre une logique) est plus fin que « verstehen » : « Ich kann Ihren Ärger nachvollziehen ».',
                '« Sie haben recht » veut dire « vous avez raison » : à utiliser seulement si c\'est vrai.',
            ],
            'situations' => [
                ['title' => 'Conflit dans l\'équipe', 'description' => 'Deux collègues de votre agence internationale à Lomé ne s\'entendent pas sur la répartition du travail : vous servez de médiateur en allemand.', 'tags' => ['work']],
                ['title' => 'Client mécontent', 'description' => 'Un client germanophone mécontent élève la voix au téléphone : vous calmez la situation et trouvez une solution.', 'tags' => ['business', 'phone']],
                ['title' => 'Malentendu familial', 'description' => 'En visioconférence, vous réglez calmement un malentendu avec un parent germanophone installé à l\'étranger.', 'tags' => ['family', 'conversation', 'tech']],
            ],
        ],

        // 11
        [
            'title' => 'Verträge und Rechte : contrats, droits et démarches',
            'objectives' => [
                'comprendre et faire expliquer les clauses d\'un contrat',
                'défendre vos droits poliment et précisément',
                'vous renseigner sur une démarche administrative',
            ],
            'vocabulary' => [
                'der Vertrag' => 'le contrat',
                'die Klausel' => 'la clause',
                'die Kündigung' => 'la résiliation',
                'die Kündigungsfrist' => 'le préavis',
                'die Probezeit' => 'la période d\'essai',
                'das Recht' => 'le droit',
                'die Pflicht' => 'l\'obligation',
                'der Anspruch' => 'le droit à (prétention)',
                'Anspruch haben auf' => 'avoir droit à',
                'der Vermieter' => 'le propriétaire (bailleur)',
                'der Mieter' => 'le locataire',
                'die Kaution' => 'la caution',
                'zurückzahlen' => 'rembourser',
                'der Anwalt / die Anwältin' => 'l\'avocat / l\'avocate',
                'die Behörde' => 'l\'administration',
                'der Antrag' => 'la demande (formulaire)',
                'beantragen' => 'faire une demande de',
                'die Unterlagen' => 'les documents',
            ],
            'grammar' => [
                'Les prépositions du génitif du langage juridique : laut, gemäß, aufgrund, innerhalb.',
                'Le passif avec « sein zu » et « lassen sich » : « Der Vertrag ist bis Freitag zu unterschreiben. »',
                'Les questions précises avec Fragewort + préposition : « Wofür …? », « Bis wann …? ».',
            ],
            'functions' => [
                'Faire expliquer une clause : « Was genau bedeutet diese Klausel zur Kündigungsfrist? »',
                'Défendre ses droits : « Laut Vertrag habe ich Anspruch auf die Rückzahlung der Kaution. »',
                'Se renseigner : « Welche Unterlagen brauche ich für den Antrag? »',
            ],
            'pronunciation' => [
                '« Kündigungsfrist » : « ü » arrondi, accent sur « Kün ».',
                '« Anspruch » : « sp » = « chp » : « an-chprouch ».',
            ],
            'spoken' => [
                '« Das steht so im Vertrag. » : c\'est écrit dans le contrat.',
                '« Das lasse ich mir schriftlich geben. » : je vais le demander par écrit.',
            ],
            'pitfalls' => [
                '« die Kündigung » est une résiliation ou un licenciement, pas une « condition ».',
                '« der Vermieter » (bailleur) et « der Mieter » (locataire) sont souvent confondus.',
            ],
            'situations' => [
                ['title' => 'Ouvrir une filiale à l\'étranger', 'description' => 'En visioconférence, vous vous renseignez auprès d\'un conseiller germanophone sur les démarches pour ouvrir une filiale de votre entreprise à l\'étranger.', 'tags' => ['business', 'admin', 'tech']],
                ['title' => 'Litige de location', 'description' => 'Votre propriétaire à Lomé refuse de rendre la caution : vous expliquez vos droits à une avocate germanophone en vous appuyant sur le bail.', 'tags' => ['admin']],
                ['title' => 'Contrat de travail', 'description' => 'Avant de signer avec une entreprise internationale de Lomé, vous posez des questions précises en allemand sur les clauses de votre contrat.', 'tags' => ['work', 'admin']],
            ],
        ],

        // 12
        [
            'title' => 'Überzeugend präsentieren : convaincre en présentation',
            'objectives' => [
                'structurer une présentation persuasive',
                'appuyer vos idées sur des chiffres et des exemples',
                'répondre aux objections du public avec calme',
            ],
            'vocabulary' => [
                'überzeugen' => 'convaincre',
                'die Präsentation' => 'la présentation',
                'der Einstieg' => 'l\'introduction',
                'der Kernpunkt' => 'le point essentiel',
                'belegen' => 'prouver, appuyer',
                'die Zahl' => 'le chiffre',
                'die Statistik' => 'la statistique',
                'der Nutzen' => 'le bénéfice, l\'utilité',
                'die Investition' => 'l\'investissement',
                'die Rendite' => 'le rendement',
                'der Einwand' => 'l\'objection',
                'eingehen auf' => 'répondre à (traiter)',
                'das Publikum' => 'le public',
                'der Geldgeber' => 'le bailleur de fonds',
                'das Budget' => 'le budget',
                'die Machbarkeit' => 'la faisabilité',
                'nachhaltig' => 'durable',
                'zum Schluss' => 'pour finir',
            ],
            'grammar' => [
                'Les structures d\'emphase : « Was uns unterscheidet, ist … », « Es ist gerade die Qualität, die … ».',
                'Les participes étendus du style soutenu : « das von uns entwickelte Projekt ».',
                'Les connecteurs de conclusion : folglich, somit, daher, abschließend.',
            ],
            'functions' => [
                'Accrocher : « Stellen Sie sich vor, jede Bäuerin könnte ihre Ernte direkt verkaufen. »',
                'Appuyer : « Diese Zahl belegt, dass das Projekt funktioniert. »',
                'Traiter une objection : « Das ist ein berechtigter Einwand. Lassen Sie mich darauf eingehen. »',
            ],
            'pronunciation' => [
                'Les pauses avant un chiffre important le mettent en valeur.',
                '« Machbarkeit » : « ch » soufflé, accent sur « mach ».',
            ],
            'spoken' => [
                '« Kurz gesagt: … » : en bref : …',
                '« Ich komme gleich darauf zurück. » : j\'y reviens tout de suite.',
            ],
            'pitfalls' => [
                '« eingehen auf » (répondre à un point) n\'a rien à voir avec « entrer » : « Ich gehe auf Ihre Frage ein ».',
                '« die Rendite » est le rendement d\'un investissement, pas une « rente ».',
            ],
            'situations' => [
                ['title' => 'Convaincre un bailleur', 'description' => 'Vous présentez un projet agricole de la région des Plateaux, au Togo, à un bailleur de fonds germanophone et répondez à ses objections.', 'tags' => ['business', 'work']],
                ['title' => 'Concours de pitch', 'description' => 'Concours de jeunes entrepreneurs à Lomé : vous avez cinq minutes pour convaincre un jury germanophone.', 'tags' => ['business', 'exam']],
                ['title' => 'Proposition à la direction', 'description' => 'Vous proposez à la direction de votre entreprise internationale à Lomé d\'adopter un nouvel outil de gestion et vous défendez le budget.', 'tags' => ['work', 'business']],
            ],
        ],

    ],

];
