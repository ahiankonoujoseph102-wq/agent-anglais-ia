<?php

/*
|--------------------------------------------------------------------------
| Programme officiel d'ALLEMAND — niveau B1 (intermédiaire)
|--------------------------------------------------------------------------
|
| Contenu original, aligné sur les descripteurs B1 du CECRL : comprendre les
| points essentiels d'une discussion sur des sujets familiers, se débrouiller
| dans la plupart des situations, raconter un événement, une expérience,
| exposer brièvement des raisons ou des explications pour un projet ou une idée.
|
| Allemand standard (Hochdeutsch). Même structure que le programme d'anglais
| et que de/a2.php. Situations au Togo ou dans un cadre international, sans
| nommer de pays. Aucune promesse de voyage, de visa ni d'emploi.
|
*/

return [

    'title' => 'B1 — Intermédiaire : être autonome à l\'oral en allemand',

    'units' => [

        // 1
        [
            'title' => 'Mein Werdegang : mon parcours et mes expériences',
            'objectives' => [
                'raconter votre parcours scolaire et professionnel',
                'expliquer ce qu\'une expérience vous a appris',
                'parler de ce que vous faisiez avant et de ce qui a changé',
            ],
            'vocabulary' => [
                'der Werdegang' => 'le parcours',
                'die Erfahrung' => 'l\'expérience',
                'erleben' => 'vivre (une expérience)',
                'sich entscheiden' => 'se décider',
                'der Abschluss' => 'le diplôme obtenu / la fin des études',
                'die Herausforderung' => 'le défi',
                'schaffen' => 'réussir à faire',
                'aufgeben' => 'abandonner',
                'sich verändern' => 'changer',
                'früher' => 'autrefois',
                'damals' => 'à cette époque',
                'inzwischen' => 'entre-temps',
                'stolz auf' => 'fier de',
                'enttäuscht' => 'déçu',
                'die Entscheidung' => 'la décision',
                'verbessern' => 'améliorer',
                'der Fehler' => 'l\'erreur',
                'lernen aus' => 'tirer une leçon de',
                'die Zeit' => 'l\'époque / le temps',
            ],
            'grammar' => [
                'Le prétérit (Präteritum) pour raconter : verbes réguliers en -te (« ich arbeitete »), irréguliers à apprendre (« ich ging, ich kam, ich fand »).',
                'als pour un fait unique dans le passé, wenn pour une habitude : « Als ich zwanzig war, … », « Wenn ich Zeit hatte, … ».',
                'Les verbes réfléchis : « Ich habe mich entschieden », « Das hat sich verändert ».',
            ],
            'functions' => [
                'Raconter son parcours : « Nach dem Abitur habe ich zwei Jahre in einem Hotel gearbeitet. »',
                'Dire ce qu\'on a appris : « Aus dieser Erfahrung habe ich gelernt, geduldig zu sein. »',
                'Comparer avant et maintenant : « Früher war ich schüchtern, inzwischen spreche ich gern vor anderen. »',
            ],
            'pronunciation' => [
                'La terminaison -te du prétérit se prononce nettement : « arbeitete » (ar-bai-te-te).',
                'Le « ei » se dit « aï » et le « ie » se dit « i » : « entschied » (ent-chiit).',
            ],
            'spoken' => [
                '« Das war nicht immer leicht. » : ça n\'a pas toujours été facile.',
                '« Im Nachhinein … » : avec le recul…',
            ],
            'pitfalls' => [
                '« als » pour une seule fois dans le passé, jamais « wenn » : « Als ich in Kara war » (quand j\'étais à Kara, une fois).',
                '« Ich habe mich entschieden » : le pronom réfléchi est obligatoire, comme « je me suis décidé ».',
            ],
            'situations' => [
                ['title' => 'Présentation en formation', 'description' => 'Au premier jour d\'une formation professionnelle à Lomé animée en allemand, vous racontez votre parcours au groupe.', 'tags' => ['work', 'education']],
                ['title' => 'Rencontre d\'entrepreneurs', 'description' => 'À un événement de la Chambre de commerce du Togo, vous échangez sur vos expériences avec un entrepreneur germanophone.', 'tags' => ['business', 'conversation']],
                ['title' => 'Candidature à une bourse', 'description' => 'Un jury germanophone, en visioconférence, vous demande ce que vous avez déjà accompli et ce que vous avez appris de vos difficultés.', 'tags' => ['studies', 'exam', 'tech']],
            ],
        ],

        // 2
        [
            'title' => 'Was ist passiert? : raconter un incident',
            'objectives' => [
                'raconter un incident dans l\'ordre, avec des détails',
                'décrire ce qui se passait au moment où l\'incident est arrivé',
                'réagir avec surprise ou compassion',
            ],
            'vocabulary' => [
                'passieren' => 'se passer / arriver',
                'der Unfall' => 'l\'accident',
                'stehlen (gestohlen)' => 'voler (dérober)',
                'verlieren (verloren)' => 'perdre',
                'die Polizei' => 'la police',
                'die Anzeige' => 'la plainte',
                'der Zeuge / die Zeugin' => 'le témoin',
                'plötzlich' => 'soudain',
                'zum Glück' => 'heureusement',
                'leider' => 'malheureusement',
                'bemerken' => 'remarquer',
                'sich erschrecken' => 'avoir peur / sursauter',
                'verletzt' => 'blessé',
                'die Panne' => 'la panne',
                'der Stau' => 'l\'embouteillage',
                'beschreiben' => 'décrire',
                'nachdem' => 'après que',
                'bevor' => 'avant que',
                'während' => 'pendant que',
            ],
            'grammar' => [
                'Le plus-que-parfait (Plusquamperfekt) : hatte ou war + participe (« Ich hatte die Tür schon geschlossen »).',
                'nachdem + plus-que-parfait, puis le prétérit : « Nachdem ich ausgestiegen war, merkte ich … ».',
                'während, bevor, nachdem : le verbe va à la fin de la proposition.',
            ],
            'functions' => [
                'Raconter : « Ich wartete an der Haltestelle, als plötzlich ein Mann mein Handy nahm. »',
                'Décrire une personne : « Er war groß und trug ein rotes T-Shirt. »',
                'Réagir : « Oh nein, das tut mir leid! », « Zum Glück ist niemand verletzt. »',
            ],
            'pronunciation' => [
                '« plötzlich » : le « ö » arrondi, puis « tsl » enchaîné.',
                'Le « pf » de « Kopf » se dit d\'un seul coup, les deux lettres.',
            ],
            'spoken' => [
                '« Stell dir vor, … » : imagine-toi que…',
                '« Das gibt\'s doch nicht! » : ce n\'est pas possible !',
            ],
            'pitfalls' => [
                'Après « nachdem », le plus-que-parfait : « Nachdem ich gegessen hatte », pas « Nachdem ich aß ».',
                '« bekommen » veut dire recevoir ; « ein Problem bekommen » est correct, mais « devenir » se dit « werden ».',
            ],
            'situations' => [
                ['title' => 'Déclaration de vol à l\'étranger', 'description' => 'En voyage à l\'étranger, on vous a volé votre téléphone dans un bus : vous racontez l\'incident à la police en allemand.', 'tags' => ['travel', 'admin']],
                ['title' => 'Retard de livraison', 'description' => 'Votre camion est tombé en panne sur la route du port autonome de Lomé : vous expliquez à votre client germanophone ce qui s\'est passé.', 'tags' => ['business', 'transport', 'phone']],
                ['title' => 'Une histoire de zémidjan', 'description' => 'Vous racontez à un ami germanophone une aventure drôle ou effrayante vécue en zémidjan dans les embouteillages de Lomé.', 'tags' => ['conversation', 'transport']],
            ],
        ],

        // 3
        [
            'title' => 'Das Vorstellungsgespräch : l\'entretien d\'embauche',
            'objectives' => [
                'présenter vos points forts et un point à améliorer avec des exemples',
                'expliquer pourquoi le poste vous intéresse',
                'poser des questions pertinentes à la fin d\'un entretien',
            ],
            'vocabulary' => [
                'die Bewerbung' => 'la candidature',
                'die Stärke' => 'le point fort',
                'die Schwäche' => 'le point faible',
                'die Verantwortung' => 'la responsabilité',
                'selbstständig' => 'autonome',
                'belastbar' => 'résistant au stress',
                'die Erfahrung' => 'l\'expérience',
                'die Aufgabe' => 'la tâche',
                'der Kunde / die Kundin' => 'le client / la cliente',
                'zuständig für' => 'responsable de',
                'sich interessieren für' => 's\'intéresser à',
                'die Weiterbildung' => 'la formation continue',
                'die Arbeitszeit' => 'les horaires de travail',
                'das Team' => 'l\'équipe',
                'überzeugen' => 'convaincre',
                'die Gelegenheit' => 'l\'occasion',
                'leiten' => 'diriger',
                'unter Druck' => 'sous pression',
            ],
            'grammar' => [
                'La phrase subordonnée avec weil, dass, ob : verbe conjugué à la fin (« Ich glaube, dass ich gut passe »).',
                'Les questions indirectes polies : « Können Sie mir sagen, wie die Arbeitszeiten sind? » (verbe à la fin).',
                'La forme polie au conditionnel : « Ich würde gern mehr über … erfahren ».',
            ],
            'functions' => [
                'Parler d\'un point fort avec un exemple : « Ich bin belastbar: Im Hotel habe ich oft unter Druck gearbeitet. »',
                'Parler d\'un point faible avec ce que l\'on fait : « Ich spreche nicht gern vor vielen Leuten, deshalb übe ich das jetzt regelmäßig. »',
                'Poser une question à la fin : « Welche Aufgaben hätte ich in den ersten Monaten? »',
            ],
            'pronunciation' => [
                '« selbstständig » : beaucoup de consonnes, découper en « selbst-ständig ».',
                'Le « st » au milieu d\'un mot se dit « st », pas « cht » : « belastbar ».',
            ],
            'spoken' => [
                '« Das hat mir viel Spaß gemacht. » : ça m\'a beaucoup plu.',
                '« Darf ich eine Frage stellen? » : puis-je poser une question ?',
            ],
            'pitfalls' => [
                '« sich interessieren für » : « Ich interessiere mich für diese Stelle », jamais « an diese Stelle ».',
                'Dans une question indirecte, pas d\'inversion : « Können Sie mir sagen, wann das Gespräch ist? », pas « wann ist das Gespräch ».',
            ],
            'situations' => [
                ['title' => 'Entretien dans une banque', 'description' => 'Entretien en visioconférence pour un poste de chargé de clientèle dans une banque internationale de Lomé : questions sur vos points forts et faibles.', 'tags' => ['work', 'admin', 'tech']],
                ['title' => 'Entretien au port autonome', 'description' => 'Entretien en allemand avec une entreprise de logistique du port autonome de Lomé : comment gérez-vous la pression ?', 'tags' => ['work', 'transport']],
                ['title' => 'Entretien de stage', 'description' => 'Vous préparez un entretien en allemand avec une entreprise internationale qui propose un stage à Lomé.', 'tags' => ['studies', 'exam', 'work']],
            ],
        ],

        // 4
        [
            'title' => 'Handel und Import : commerce et importation',
            'objectives' => [
                'passer et suivre une commande auprès d\'un fournisseur',
                'négocier un prix, un délai et des conditions de paiement',
                'résoudre un problème de livraison',
            ],
            'vocabulary' => [
                'die Bestellung' => 'la commande',
                'der Lieferant' => 'le fournisseur',
                'die Lieferung' => 'la livraison',
                'liefern' => 'livrer',
                'die Menge' => 'la quantité',
                'der Rabatt' => 'la remise',
                'die Anzahlung' => 'l\'acompte',
                'die Frist' => 'le délai',
                'der Zoll' => 'la douane',
                'der Container' => 'le conteneur',
                'verhandeln' => 'négocier',
                'das Angebot' => 'l\'offre / le devis',
                'die Rechnung' => 'la facture',
                'die Ware' => 'la marchandise',
                'beschädigt' => 'endommagé',
                'im Voraus' => 'à l\'avance',
                'vereinbaren' => 'convenir de',
                'rechtzeitig' => 'à temps',
            ],
            'grammar' => [
                'Le passif (Passiv) avec werden + participe : « Die Ware wird morgen geliefert. »',
                'Le passif au passé : « Der Container wurde gestern verladen. »',
                'Les conditions avec wenn : « Wenn Sie hundert Stück bestellen, bekommen Sie zehn Prozent Rabatt. »',
            ],
            'functions' => [
                'Commander : « Wir möchten fünfhundert Meter Stoff bestellen. »',
                'Négocier : « Könnten Sie uns bei dieser Menge einen besseren Preis machen? »',
                'Signaler un problème : « Ein Teil der Ware ist beschädigt angekommen. »',
            ],
            'pronunciation' => [
                '« Zoll » : le « z » se dit « ts » : « tsol ».',
                '« Rechnung » : le « ch » soufflé après « e ».',
            ],
            'spoken' => [
                '« Da kommen wir Ihnen entgegen. » : nous allons faire un effort pour vous.',
                '« Das ist unser letztes Angebot. » : c\'est notre dernière offre.',
            ],
            'pitfalls' => [
                'Le passif se fait avec werden, pas avec sein : « Die Ware wird geliefert » (elle est livrée, en train).',
                '« Das Angebot » est l\'offre ou le devis, pas « l\'engagement ».',
            ],
            'situations' => [
                ['title' => 'Commande à un fournisseur', 'description' => 'En visioconférence, vous commandez des pagnes à un fournisseur germanophone : quantité, prix, acompte, livraison à Lomé.', 'tags' => ['business', 'phone', 'tech']],
                ['title' => 'Au port autonome de Lomé', 'description' => 'Vous suivez le dédouanement d\'un conteneur avec un transitaire germanophone au port autonome de Lomé.', 'tags' => ['business', 'transport', 'admin']],
                ['title' => 'Négociation avec un grossiste', 'description' => 'Un grossiste germanophone veut acheter vos produits en gros au Grand Marché de Lomé : vous négociez prix et conditions de paiement.', 'tags' => ['business', 'market']],
            ],
        ],

        // 5
        [
            'title' => 'Meine Meinung : donner son avis',
            'objectives' => [
                'donner et justifier votre avis',
                'réagir à l\'avis de quelqu\'un d\'autre, accord ou désaccord poli',
                'nuancer : avantages et inconvénients',
            ],
            'vocabulary' => [
                'die Meinung' => 'l\'avis',
                'meiner Meinung nach' => 'à mon avis',
                'ich finde, dass' => 'je trouve que',
                'zustimmen' => 'être d\'accord',
                'widersprechen' => 'contredire',
                'der Vorteil' => 'l\'avantage',
                'der Nachteil' => 'l\'inconvénient',
                'einerseits … andererseits' => 'd\'un côté… de l\'autre',
                'überzeugt' => 'convaincu',
                'das Argument' => 'l\'argument',
                'trotzdem' => 'quand même / malgré tout',
                'obwohl' => 'bien que',
                'deshalb' => 'c\'est pourquoi',
                'außerdem' => 'en plus',
                'das stimmt' => 'c\'est vrai',
                'im Gegenteil' => 'au contraire',
                'die Diskussion' => 'la discussion',
            ],
            'grammar' => [
                'obwohl (verbe à la fin) et trotzdem (verbe juste après) : « Obwohl es teuer ist, kaufe ich es. » / « Es ist teuer. Trotzdem kaufe ich es. »',
                'deshalb, außerdem en tête de phrase : le verbe vient juste après (« Deshalb bin ich dagegen »).',
                'meiner Meinung nach + verbe en deuxième position : « Meiner Meinung nach ist das wichtig. »',
            ],
            'functions' => [
                'Donner son avis : « Ich finde, dass Handys in der Schule verboten sein sollten. »',
                'Être d\'accord en partie : « Da haben Sie recht, aber … »',
                'Contredire poliment : « Das sehe ich anders, weil … »',
            ],
            'pronunciation' => [
                '« Meinung » : « ei » = « aï », « ng » final sans « g » prononcé.',
                '« widersprechen » : « w » = « v », « sp » = « chp ».',
            ],
            'spoken' => [
                '« Da bin ich ganz Ihrer Meinung. » : je suis tout à fait de votre avis.',
                '« Das kommt darauf an. » : ça dépend.',
            ],
            'pitfalls' => [
                'Après « deshalb » ou « trotzdem » en tête, le verbe vient tout de suite : « Deshalb bleibe ich », jamais « Deshalb ich bleibe ».',
                'Pour « je suis d\'accord », dites « Ich bin einverstanden » ou « Ich stimme zu » ; « Ich habe recht » veut dire « j\'ai raison ».',
            ],
            'situations' => [
                ['title' => 'Débat à la radio', 'description' => 'Une radio de Lomé ouvre son antenne en allemand sur l\'emploi des jeunes : vous donnez et défendez votre avis.', 'tags' => ['conversation', 'exam']],
                ['title' => 'Réunion d\'équipe', 'description' => 'Votre équipe d\'une entreprise internationale à Lomé discute d\'un nouvel horaire de travail : vous donnez votre avis et réagissez à celui de vos collègues germanophones.', 'tags' => ['work']],
                ['title' => 'Débat en classe', 'description' => 'En cours d\'allemand dans un lycée de Lomé, on débat de l\'usage du téléphone à l\'école : avantages et inconvénients.', 'tags' => ['education', 'studies']],
            ],
        ],

        // 6
        [
            'title' => 'Probleme und Beschwerden : problèmes et réclamations',
            'objectives' => [
                'expliquer un problème clairement et calmement',
                'faire une réclamation et demander une solution',
                'accepter ou refuser une proposition',
            ],
            'vocabulary' => [
                'die Beschwerde' => 'la réclamation',
                'sich beschweren über' => 'se plaindre de',
                'das Problem' => 'le problème',
                'funktionieren' => 'fonctionner',
                'reparieren' => 'réparer',
                'umtauschen' => 'échanger (un article)',
                'das Geld zurück' => 'le remboursement',
                'die Garantie' => 'la garantie',
                'der Kundendienst' => 'le service client',
                'die Lösung' => 'la solution',
                'vorschlagen' => 'proposer',
                'enttäuscht' => 'déçu',
                'unzufrieden' => 'mécontent',
                'sich entschuldigen' => 's\'excuser',
                'der Ersatz' => 'le remplacement',
                'die Quittung' => 'le reçu',
                'dringend' => 'urgent',
            ],
            'grammar' => [
                'Le subjonctif II de politesse : « Könnten Sie … ? », « Wäre es möglich, … ? », « Ich hätte gern … ».',
                'sich beschweren über + accusatif : « Ich möchte mich über den Service beschweren. »',
                'damit et um … zu pour le but : « Ich rufe an, um das Problem zu klären. »',
            ],
            'functions' => [
                'Exposer le problème : « Ich habe das Gerät letzte Woche gekauft, und es funktioniert schon nicht mehr. »',
                'Demander une solution : « Wäre es möglich, es umzutauschen? »',
                'Refuser poliment : « Das ist leider keine Lösung für mich. »',
            ],
            'pronunciation' => [
                '« Beschwerde » : « sch » comme « ch » français, accent sur « schwer ».',
                '« funktionieren » : « tion » se dit « tsion ».',
            ],
            'spoken' => [
                '« Das darf doch nicht wahr sein. » : ce n\'est pas possible (exaspération).',
                '« Ich warte noch auf eine Antwort. » : j\'attends encore une réponse.',
            ],
            'pitfalls' => [
                '« um … zu » quand le sujet est le même : « Ich komme, um zu reklamieren » ; sinon « damit ».',
                '« eventuell » veut dire « peut-être », jamais « éventuellement » au sens de « finalement » : « Eventuell kommt der Techniker morgen ».',
            ],
            'situations' => [
                ['title' => 'Téléphone en panne', 'description' => 'Le téléphone acheté dans une boutique internationale de Lomé ne marche plus après une semaine : vous demandez un échange.', 'tags' => ['market', 'tech']],
                ['title' => 'Chambre d\'hôtel à l\'étranger', 'description' => 'Votre chambre réservée dans un hôtel à l\'étranger a été donnée à quelqu\'un d\'autre : vous obtenez une solution en allemand.', 'tags' => ['travel']],
                ['title' => 'Service client en ligne', 'description' => 'En visioconférence avec le service client germanophone d\'un fournisseur, vous réclamez une livraison incomplète.', 'tags' => ['business', 'phone', 'tech']],
            ],
        ],

        // 7
        [
            'title' => 'Gesundheit und Lebensstil : santé et mode de vie',
            'objectives' => [
                'parler de vos habitudes de vie et de ce que vous voulez changer',
                'donner et recevoir un conseil de santé',
                'parler du stress et de l\'équilibre entre travail et repos',
            ],
            'vocabulary' => [
                'die Gesundheit' => 'la santé',
                'gesund' => 'sain / en bonne santé',
                'sich ernähren' => 'se nourrir',
                'die Ernährung' => 'l\'alimentation',
                'sich bewegen' => 'bouger',
                'Sport treiben' => 'faire du sport',
                'der Stress' => 'le stress',
                'sich entspannen' => 'se détendre',
                'ausreichend schlafen' => 'dormir suffisamment',
                'die Gewohnheit' => 'l\'habitude',
                'aufhören mit' => 'arrêter de',
                'anfangen mit' => 'commencer à',
                'der Rat' => 'le conseil',
                'empfehlen' => 'recommander',
                'vermeiden' => 'éviter',
                'die Pause' => 'la pause',
                'das Gleichgewicht' => 'l\'équilibre',
                'auf sich achten' => 'prendre soin de soi',
            ],
            'grammar' => [
                'Le conseil au subjonctif II : « Sie sollten mehr Wasser trinken », « An Ihrer Stelle würde ich … ».',
                'Les verbes à préposition : « aufhören mit », « achten auf », « sich kümmern um ».',
                'zu + infinitif : « Ich versuche, jeden Tag zu laufen. »',
            ],
            'functions' => [
                'Parler de ses habitudes : « Ich versuche, weniger Zucker zu essen. »',
                'Donner un conseil : « Du solltest öfter eine Pause machen. »',
                'Parler du stress : « In letzter Zeit habe ich viel Stress bei der Arbeit. »',
            ],
            'pronunciation' => [
                '« sollten » : « o » court, « tt » sec.',
                '« Gewohnheit » : le « h » est muet, « Ge-vohn-haït ».',
            ],
            'spoken' => [
                '« Das tut mir gut. » : ça me fait du bien.',
                '« Ich bin total kaputt. » : je suis épuisé (familier).',
            ],
            'pitfalls' => [
                '« Sport treiben » ou « Sport machen », pas « Sport tun ».',
                '« Ich versuche zu laufen » : la virgule et « zu » sont obligatoires avant l\'infinitif.',
            ],
            'situations' => [
                ['title' => 'Santé au travail', 'description' => 'Votre entreprise internationale à Lomé organise une journée santé : vous discutez du stress au travail avec un collègue germanophone.', 'tags' => ['work', 'health']],
                ['title' => 'Conseil à un ami', 'description' => 'En visioconférence, un ami germanophone vous dit qu\'il dort mal : vous lui donnez des conseils.', 'tags' => ['health', 'conversation', 'tech']],
                ['title' => 'Au centre sportif', 'description' => 'Dans un centre sportif de Lomé, vous expliquez à un coach germanophone vos objectifs et vos habitudes.', 'tags' => ['health']],
            ],
        ],

        // 8
        [
            'title' => 'Medien und Technik : médias, réseaux sociaux et technologie',
            'objectives' => [
                'parler de votre usage d\'internet et des réseaux sociaux',
                'expliquer simplement comment utiliser une application',
                'discuter des avantages et des dangers du numérique',
            ],
            'vocabulary' => [
                'das Internet' => 'internet',
                'soziale Netzwerke' => 'les réseaux sociaux',
                'die App' => 'l\'application',
                'herunterladen' => 'télécharger',
                'hochladen' => 'mettre en ligne',
                'das Passwort' => 'le mot de passe',
                'sich anmelden' => 'se connecter / s\'inscrire',
                'die Nachricht' => 'le message / l\'actualité',
                'teilen' => 'partager',
                'die Privatsphäre' => 'la vie privée',
                'die Falschmeldung' => 'la fausse information',
                'überprüfen' => 'vérifier',
                'abhängig' => 'dépendant',
                'der Bildschirm' => 'l\'écran',
                'die Datei' => 'le fichier',
                'speichern' => 'enregistrer',
                'benutzen' => 'utiliser',
                'das Gerät' => 'l\'appareil',
            ],
            'grammar' => [
                'Les phrases relatives : « Das ist die App, die ich jeden Tag benutze », « Der Mann, dem ich geschrieben habe, … ».',
                'Les étapes d\'une explication : zuerst, dann, danach, zum Schluss + verbe en deuxième position.',
                'Le passif avec un verbe de modalité : « Das Passwort muss geändert werden. »',
            ],
            'functions' => [
                'Expliquer une application : « Zuerst laden Sie die App herunter, dann melden Sie sich an. »',
                'Parler de son usage : « Ich verbringe zu viel Zeit am Handy. »',
                'Mettre en garde : « Man sollte jede Nachricht überprüfen, bevor man sie teilt. »',
            ],
            'pronunciation' => [
                '« herunterladen » : accent sur « run », préfixe détaché à la fin à l\'oral (« Ich lade es herunter »).',
                '« Privatsphäre » : « ph » = « f », « ä » = « è ».',
            ],
            'spoken' => [
                '« Ich bin nicht so online. » : je ne suis pas très connecté.',
                '« Schick mir den Link. » : envoie-moi le lien.',
            ],
            'pitfalls' => [
                'Dans une relative, le verbe va à la fin : « die App, die ich benutze », pas « die ich benutze sie ».',
                '« die Nachricht » est un message ou une nouvelle ; « die Notiz » est une note personnelle.',
            ],
            'situations' => [
                ['title' => 'Exposé sur le numérique', 'description' => 'À l\'université de Lomé, vous présentez en allemand les dangers et les avantages des réseaux sociaux pour les jeunes.', 'tags' => ['studies', 'education']],
                ['title' => 'Aider un collègue', 'description' => 'Vous expliquez à un collègue germanophone d\'une entreprise internationale à Lomé comment utiliser une application de réunion.', 'tags' => ['work', 'tech']],
                ['title' => 'Fausse information', 'description' => 'Dans un groupe WhatsApp avec des amis germanophones, vous expliquez pourquoi une nouvelle partagée est fausse.', 'tags' => ['tech', 'conversation', 'phone']],
            ],
        ],

        // 9
        [
            'title' => 'Geschäftsreise : voyage d\'affaires à l\'étranger',
            'objectives' => [
                'organiser un déplacement professionnel : vol, hôtel, rendez-vous',
                'vous présenter et présenter votre entreprise à l\'étranger',
                'faire face à un imprévu pendant le voyage',
            ],
            'vocabulary' => [
                'die Geschäftsreise' => 'le voyage d\'affaires',
                'die Messe' => 'le salon professionnel',
                'der Geschäftspartner' => 'le partenaire commercial',
                'die Visitenkarte' => 'la carte de visite',
                'das Unternehmen' => 'l\'entreprise',
                'vorstellen' => 'présenter',
                'die Besprechung' => 'la réunion',
                'der Flug' => 'le vol',
                'stornieren' => 'annuler (une réservation)',
                'umbuchen' => 'changer (une réservation)',
                'die Verspätung' => 'le retard',
                'der Anschlussflug' => 'la correspondance',
                'die Unterkunft' => 'l\'hébergement',
                'der Vertrag' => 'le contrat',
                'die Zusammenarbeit' => 'la collaboration',
                'vertreten' => 'représenter',
                'der Termin' => 'le rendez-vous',
            ],
            'grammar' => [
                'Le génitif courant : « der Name des Unternehmens », « wegen der Verspätung ».',
                'La déclinaison de l\'adjectif après l\'article : « ein großes Unternehmen », « der neue Vertrag ».',
                'Les prépositions de temps : vor, nach, während + datif ou génitif.',
            ],
            'functions' => [
                'Présenter son entreprise : « Unser Unternehmen produziert Kosmetik aus Sheabutter in Lomé. »',
                'Organiser : « Ich muss meinen Flug wegen der Messe umbuchen. »',
                'Gérer un imprévu : « Mein Anschlussflug hat Verspätung, ich komme leider eine Stunde später. »',
            ],
            'pronunciation' => [
                '« Unternehmen » : accent sur « neh », « h » muet.',
                '« Visitenkarte » : « v » = « v » ici (mot d\'origine étrangère).',
            ],
            'spoken' => [
                '« Es freut mich, Sie kennenzulernen. » : enchanté de vous connaître.',
                '« Auf eine gute Zusammenarbeit! » : à une bonne collaboration !',
            ],
            'pitfalls' => [
                '« die Messe » est un salon professionnel (et aussi une messe à l\'église) : le contexte décide.',
                '« stornieren » (annuler) et « umbuchen » (changer de date) ne sont pas la même chose.',
            ],
            'situations' => [
                ['title' => 'Salon professionnel international', 'description' => 'À un salon professionnel international, à l\'étranger, vous prenez rendez-vous avec un distributeur germanophone intéressé par vos produits.', 'tags' => ['business', 'work']],
                ['title' => 'Vol annulé', 'description' => 'Votre vol pour un rendez-vous d\'affaires à l\'étranger est annulé : vous changez votre réservation au guichet de l\'aéroport.', 'tags' => ['travel', 'transport']],
                ['title' => 'Accueillir une délégation', 'description' => 'Vous présentez votre entreprise à une délégation germanophone en visite à Lomé.', 'tags' => ['business', 'work']],
            ],
        ],

        // 10
        [
            'title' => 'Was wäre, wenn …? : rêves et hypothèses',
            'objectives' => [
                'parler de vos rêves et de ce que vous feriez dans une autre situation',
                'imaginer les conséquences d\'une hypothèse',
                'exprimer un regret simple',
            ],
            'vocabulary' => [
                'der Traum' => 'le rêve',
                'träumen von' => 'rêver de',
                'wünschen' => 'souhaiter',
                'der Wunsch' => 'le souhait',
                'die Möglichkeit' => 'la possibilité',
                'vielleicht' => 'peut-être',
                'stellen Sie sich vor' => 'imaginez',
                'an deiner Stelle' => 'à ta place',
                'bereuen' => 'regretter',
                'schade' => 'dommage',
                'hätte' => 'aurais',
                'wäre' => 'serais',
                'würde' => '(conditionnel)',
                'gewinnen' => 'gagner',
                'reich' => 'riche',
                'die Welt' => 'le monde',
                'verändern' => 'changer',
                'eigen' => 'propre (à soi)',
            ],
            'grammar' => [
                'Le subjonctif II (Konjunktiv II) : würde + infinitif, et les formes hätte, wäre, könnte.',
                'L\'hypothèse avec wenn : « Wenn ich mehr Zeit hätte, würde ich Deutsch lernen. »',
                'Le regret au passé : « Ich hätte früher anfangen sollen », « Wenn ich das gewusst hätte, … ».',
            ],
            'functions' => [
                'Parler d\'un rêve : « Ich träume davon, ein eigenes Restaurant in Lomé zu eröffnen. »',
                'Imaginer : « Was würden Sie machen, wenn Sie Minister wären? »',
                'Regretter : « Schade, ich hätte mich besser vorbereiten sollen. »',
            ],
            'pronunciation' => [
                '« wäre » et « hätte » : « ä » = « è », bien distinct de « war » et « hatte ».',
                '« würde » : « ü » arrondi, à ne pas dire « wurde » (devenait).',
            ],
            'spoken' => [
                '« Das wäre schön! » : ce serait bien !',
                '« Wer weiß? » : qui sait ?',
            ],
            'pitfalls' => [
                'Après « wenn » d\'hypothèse, le subjonctif aussi : « Wenn ich reich wäre », jamais « Wenn ich reich bin » pour un rêve.',
                '« würde » (ferait) et « wurde » (devenait / a été) : un tréma change tout.',
            ],
            'situations' => [
                ['title' => 'Si j\'étais ministre', 'description' => 'Dans un club de débat en allemand à l\'université de Kara, vous dites ce que vous feriez si vous étiez ministre de l\'Éducation.', 'tags' => ['studies', 'conversation', 'education']],
                ['title' => 'Rêves d\'entreprise', 'description' => 'En visioconférence avec un mentor germanophone, vous expliquez l\'entreprise que vous rêvez de créer à Lomé.', 'tags' => ['business', 'tech']],
                ['title' => 'Un choix différent', 'description' => 'Avec une amie germanophone, vous imaginez ce qu\'aurait été votre vie si vous aviez choisi d\'autres études.', 'tags' => ['conversation', 'family']],
            ],
        ],

        // 11
        [
            'title' => 'Stadt und Umwelt : la ville et l\'environnement',
            'objectives' => [
                'décrire votre ville, ses atouts et ses problèmes',
                'parler de l\'environnement et de gestes simples',
                'proposer une solution à un problème local',
            ],
            'vocabulary' => [
                'die Umwelt' => 'l\'environnement',
                'der Müll' => 'les déchets',
                'die Plastiktüte' => 'le sachet plastique',
                'recyceln' => 'recycler',
                'die Verschmutzung' => 'la pollution',
                'der Verkehr' => 'la circulation',
                'sauber' => 'propre',
                'schmutzig' => 'sale',
                'der Strom' => 'l\'électricité',
                'sparen' => 'économiser',
                'die Überschwemmung' => 'l\'inondation',
                'der Baum' => 'l\'arbre',
                'pflanzen' => 'planter',
                'schützen' => 'protéger',
                'die Lösung' => 'la solution',
                'die Bevölkerung' => 'la population',
                'wachsen' => 'grandir / croître',
                'der Stadtteil' => 'le quartier',
            ],
            'grammar' => [
                'Le passif pour les actions collectives : « Der Müll wird jeden Montag abgeholt. »',
                'man pour une règle générale : « Man sollte weniger Plastik benutzen. »',
                'um … zu pour le but : « Wir pflanzen Bäume, um die Stadt grüner zu machen. »',
            ],
            'functions' => [
                'Décrire sa ville : « Lomé wächst schnell, deshalb gibt es viel Verkehr. »',
                'Proposer : « Man könnte mehr Mülleimer am Strand aufstellen. »',
                'Réagir : « Das ist eine gute Idee, aber wer bezahlt das? »',
            ],
            'pronunciation' => [
                '« Umwelt » : « w » = « v », accent sur « um ».',
                '« Überschwemmung » : découper « Ü-ber-schwem-mung ».',
            ],
            'spoken' => [
                '« Es muss sich etwas ändern. » : il faut que quelque chose change.',
                '« Jeder kann etwas tun. » : chacun peut faire quelque chose.',
            ],
            'pitfalls' => [
                '« man » s\'écrit avec un seul « n » (on) ; « der Mann » avec deux, c\'est l\'homme.',
                '« der Müll » (les déchets) est au singulier en allemand.',
            ],
            'situations' => [
                ['title' => 'Présenter son quartier', 'description' => 'Vous faites visiter votre quartier de Lomé à un étudiant germanophone en échange : atouts et problèmes.', 'tags' => ['conversation', 'travel']],
                ['title' => 'Journée de nettoyage', 'description' => 'Une association internationale organise une journée de nettoyage de la plage de Lomé : vous proposez des idées en allemand.', 'tags' => ['work', 'conversation']],
                ['title' => 'Inondations à Lomé', 'description' => 'En visioconférence avec des partenaires germanophones d\'un projet, vous expliquez le problème des inondations à Lomé et une solution.', 'tags' => ['business', 'tech']],
            ],
        ],

        // 12
        [
            'title' => 'Ein Projekt präsentieren : présenter un projet en public',
            'objectives' => [
                'structurer une courte présentation : introduction, parties, conclusion',
                'présenter des chiffres simples et les commenter',
                'répondre aux questions du public',
            ],
            'vocabulary' => [
                'die Präsentation' => 'la présentation',
                'präsentieren' => 'présenter',
                'das Projekt' => 'le projet',
                'das Ziel' => 'l\'objectif',
                'die Einleitung' => 'l\'introduction',
                'der Schluss' => 'la conclusion',
                'zuerst' => 'd\'abord',
                'anschließend' => 'ensuite',
                'zusammenfassen' => 'résumer',
                'die Grafik' => 'le graphique',
                'steigen' => 'augmenter',
                'sinken' => 'baisser',
                'die Hälfte' => 'la moitié',
                'das Ergebnis' => 'le résultat',
                'die Frage' => 'la question',
                'beantworten' => 'répondre à',
                'überzeugend' => 'convaincant',
                'das Publikum' => 'le public',
                'der Vortrag' => 'l\'exposé',
            ],
            'grammar' => [
                'Les mots de liaison : zuerst, dann, anschließend, zum Schluss (verbe en deuxième position).',
                'Les verbes d\'évolution : steigen, sinken, sich verdoppeln (« Die Zahl ist um zwanzig Prozent gestiegen »).',
                'Le discours rapporté simple : « Sie haben gefragt, ob … » (verbe à la fin).',
            ],
            'functions' => [
                'Introduire : « Heute möchte ich Ihnen unser Projekt vorstellen. »',
                'Commenter un chiffre : « Wie Sie sehen, ist die Zahl der Kunden gestiegen. »',
                'Répondre à une question : « Das ist eine gute Frage. Ich würde sagen, … »',
            ],
            'pronunciation' => [
                '« anschließend » : « sch » puis « ß » (s dur) : « an-chlis-sent ».',
                '« gestiegen » : « st » en début de racine = « cht » : « gue-chtiguen ».',
            ],
            'spoken' => [
                '« Kommen wir zum nächsten Punkt. » : passons au point suivant.',
                '« Vielen Dank für Ihre Aufmerksamkeit. » : merci de votre attention.',
            ],
            'pitfalls' => [
                '« steigen » veut dire augmenter ; « monter dans un bus » se dit « einsteigen ».',
                '« Das Publikum » est le public d\'une salle ; « öffentlich » veut dire public (adjectif).',
            ],
            'situations' => [
                ['title' => 'Soutenance de projet', 'description' => 'À l\'université de Lomé, vous présentez en allemand votre projet de fin d\'études devant un jury germanophone.', 'tags' => ['studies', 'exam', 'education']],
                ['title' => 'Présenter à des investisseurs', 'description' => 'En visioconférence, vous présentez votre projet de boutique en ligne à des investisseurs germanophones.', 'tags' => ['business', 'tech']],
                ['title' => 'Réunion d\'association', 'description' => 'Vous présentez le bilan d\'une association de quartier de Kpalimé à des partenaires germanophones en visite.', 'tags' => ['work', 'conversation']],
            ],
        ],

    ],

];
