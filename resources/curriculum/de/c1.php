<?php

/*
|--------------------------------------------------------------------------
| Programme officiel d'ALLEMAND — niveau C1 (avancé)
|--------------------------------------------------------------------------
|
| Contenu original, aligné sur les descripteurs C1 du CECRL : s'exprimer
| spontanément et couramment sans trop devoir chercher ses mots, utiliser la
| langue de façon efficace et souple dans la vie sociale, professionnelle ou
| académique, s'exprimer sur des sujets complexes de façon claire et bien
| structurée.
|
| Allemand standard (Hochdeutsch). Même structure que le programme d'anglais
| et que de/b2.php. Situations au Togo ou dans un cadre international, sans
| nommer de pays. Aucune promesse de voyage, de visa ni d'emploi.
|
*/

return [

    'title' => 'C1 — Avancé : diriger, négocier et nuancer en allemand',

    'units' => [

        // 1
        [
            'title' => 'Eine Sitzung leiten : animer une réunion et faire décider',
            'objectives' => [
                'ouvrir, cadrer et conduire une réunion jusqu\'à une décision',
                'donner la parole, recadrer et gérer les désaccords',
                'formuler les décisions, les responsables et les échéances',
            ],
            'vocabulary' => [
                'die Sitzung leiten' => 'animer la réunion',
                'der Konsens' => 'le consensus',
                'einen Beschluss fassen' => 'prendre une décision formelle',
                'zur Abstimmung bringen' => 'mettre au vote',
                'abwägen' => 'peser (le pour et le contre)',
                'die Prioritäten setzen' => 'fixer les priorités',
                'zurückstellen' => 'mettre de côté (pour plus tard)',
                'auf den Punkt kommen' => 'en venir au fait',
                'abschweifen' => 's\'écarter du sujet',
                'das Anliegen' => 'la préoccupation, la demande',
                'vertagen' => 'ajourner',
                'die Zuständigkeit' => 'la responsabilité (de qui)',
                'federführend' => 'chef de file',
                'die Umsetzung' => 'la mise en œuvre',
                'festlegen' => 'arrêter, fixer',
                'Bedenken äußern' => 'exprimer des réserves',
                'einen Kompromiss ausloten' => 'explorer un compromis',
                'verbindlich' => 'qui engage',
            ],
            'grammar' => [
                'Les verbes à complément prépositionnel complexes et leur pronom : « Darauf sollten wir uns einigen », « Worauf kommt es an? ».',
                'Le subjonctif II pour adoucir une décision : « Ich würde vorschlagen, dass wir … », « Wäre es denkbar, … ? ».',
                'Les constructions nominales du registre professionnel : « die Umsetzung der Maßnahmen erfolgt bis Ende Juni ».',
            ],
            'functions' => [
                'Recadrer : « Ich schlage vor, dass wir wieder auf den eigentlichen Punkt zurückkommen. »',
                'Faire décider : « Wenn es keine weiteren Einwände gibt, halten wir das so fest. »',
                'Attribuer : « Frau Agbeko übernimmt die Federführung, Termin ist der fünfzehnte. »',
            ],
            'pronunciation' => [
                'Les mots composés longs gardent l\'accent sur le premier élément : « TAgesordnungspunkt ».',
                'Une intonation descendante et ferme pour conclure une décision.',
            ],
            'spoken' => [
                '« Lassen Sie uns das kurz festhalten. » : notons-le.',
                '« Das sprengt den Rahmen. » : cela dépasse le cadre de la réunion.',
            ],
            'pitfalls' => [
                '« beschließen » (décider formellement) n\'est pas « schließen » (fermer).',
                '« die Sitzung » est une réunion formelle ; une rencontre moins formelle est « das Treffen ».',
            ],
            'situations' => [
                ['title' => 'Comité de pilotage', 'description' => 'Vous animez à Lomé le comité de pilotage d\'un projet commun avec des partenaires germanophones et obtenez une décision sur le budget.', 'tags' => ['work', 'business']],
                ['title' => 'Réunion en visioconférence', 'description' => 'En visioconférence avec une équipe germanophone à l\'étranger, vous recadrez une discussion qui s\'éternise et fixez les responsabilités.', 'tags' => ['work', 'tech']],
                ['title' => 'Assemblée générale', 'description' => 'Vous présidez l\'assemblée générale d\'une association de Kara avec des membres germanophones et faites voter une décision difficile.', 'tags' => ['conversation', 'work']],
            ],
        ],

        // 2
        [
            'title' => 'Geschickt verhandeln : négocier avec finesse',
            'objectives' => [
                'préparer une négociation : intérêts, marge et alternative',
                'utiliser la reformulation et le silence pour avancer',
                'sortir d\'une impasse sans perdre la relation',
            ],
            'vocabulary' => [
                'die Verhandlungsposition' => 'la position de négociation',
                'der Spielraum' => 'la marge de manœuvre',
                'die Schmerzgrenze' => 'la limite à ne pas dépasser',
                'die Alternative' => 'la solution de repli',
                'das Entgegenkommen' => 'la concession',
                'im Gegenzug' => 'en contrepartie',
                'sich auf etwas einlassen' => 'accepter de s\'engager dans quelque chose',
                'die Pattsituation' => 'l\'impasse',
                'ausloten' => 'sonder',
                'beharren auf' => 'insister sur',
                'nachgeben' => 'céder',
                'sich annähern' => 'se rapprocher',
                'das Paketangebot' => 'l\'offre globale',
                'unverbindlich' => 'sans engagement (formel)',
                'die Vertraulichkeit' => 'la confidentialité',
                'die Geschäftsbeziehung' => 'la relation d\'affaires',
                'tragfähig' => 'viable',
            ],
            'grammar' => [
                'La conditionnelle sans « wenn » au subjonctif : « Wären Sie bereit, die Laufzeit zu verlängern, könnten wir … ».',
                'Les adverbes modalisateurs : durchaus, allenfalls, keineswegs, ohnehin.',
                'Le discours indirect pour rapporter la position de l\'autre : « Sie sagen, der Preis sei nicht verhandelbar. »',
            ],
            'functions' => [
                'Sonder : « Wo genau sehen Sie Spielraum? »',
                'Proposer un paquet : « Wir kämen Ihnen beim Preis entgegen, sofern Sie die Abnahmemenge verdoppeln. »',
                'Débloquer : « Lassen Sie uns einen Schritt zurücktreten und schauen, was uns beiden wichtig ist. »',
            ],
            'pronunciation' => [
                'Les pauses volontaires après une offre : ne pas combler le silence.',
                '« verhandelbar » : accent sur « han ».',
            ],
            'spoken' => [
                '« Darüber lässt sich reden. » : on peut en discuter.',
                '« Das ist mein letztes Wort. » : c\'est mon dernier mot.',
            ],
            'pitfalls' => [
                '« unverbindlich » veut dire sans obligation formelle, pas « impoli » (« unhöflich »).',
                '« eventuell » reste « peut-être » : « Eventuell können wir nachgeben » n\'est pas une promesse.',
            ],
            'situations' => [
                ['title' => 'Accord de distribution', 'description' => 'Vous négociez avec une entreprise germanophone l\'exclusivité de la distribution de ses produits au Togo et sortez d\'une impasse sur les quantités.', 'tags' => ['business']],
                ['title' => 'Contrat de partenariat', 'description' => 'En visioconférence, vous négociez avec une fondation germanophone les conditions d\'un partenariat pour une école de Kpalimé.', 'tags' => ['business', 'education', 'tech']],
                ['title' => 'Rachat d\'une part', 'description' => 'Un investisseur germanophone veut entrer au capital de votre entreprise de Lomé : vous défendez la valeur de votre société.', 'tags' => ['business']],
            ],
        ],

        // 3
        [
            'title' => 'Die große Rede : le discours et la présentation de haut niveau',
            'objectives' => [
                'construire un discours structuré avec une accroche et une chute',
                'adapter le registre au public et à l\'occasion',
                'maîtriser le rythme, les pauses et l\'insistance',
            ],
            'vocabulary' => [
                'die Rede halten' => 'prononcer un discours',
                'der Redner / die Rednerin' => 'l\'orateur / l\'oratrice',
                'das Publikum fesseln' => 'captiver le public',
                'der Spannungsbogen' => 'l\'arc de tension (dramaturgie)',
                'die Kernbotschaft' => 'le message essentiel',
                'veranschaulichen' => 'illustrer',
                'die Anekdote' => 'l\'anecdote',
                'der Höhepunkt' => 'le point culminant',
                'überleiten' => 'faire la transition',
                'zusammenführen' => 'rassembler',
                'mitreißen' => 'entraîner, enthousiasmer',
                'die Würdigung' => 'l\'hommage',
                'sich bedanken bei' => 'remercier',
                'feierlich' => 'solennel',
                'pointiert' => 'incisif',
                'der Schlussappell' => 'l\'appel final',
                'der Zuhörer' => 'l\'auditeur',
            ],
            'grammar' => [
                'Les procédés d\'emphase : déplacement en tête (« Gerade diese Jugend ist es, die … »), « nicht nur …, sondern vor allem … ».',
                'Les participes étendus du style oratoire : « die von uns gemeinsam erreichten Ziele ».',
                'L\'impératif de la première personne du pluriel : « Lassen Sie uns gemeinsam … ».',
            ],
            'functions' => [
                'Accrocher : « Vor zehn Jahren stand ich genau hier, mit nichts als einer Idee. »',
                'Faire une transition : « Damit komme ich zu einem Punkt, der mir besonders am Herzen liegt. »',
                'Conclure : « Lassen Sie uns diese Chance gemeinsam ergreifen. »',
            ],
            'pronunciation' => [
                'Ralentir et marquer une pause avant la phrase clé.',
                'Accentuer un seul mot par phrase importante pour la faire porter.',
            ],
            'spoken' => [
                '« Es ist mir eine große Ehre, … » : c\'est un grand honneur pour moi de…',
                '« Ich danke Ihnen für Ihre Aufmerksamkeit. » : je vous remercie de votre attention.',
            ],
            'pitfalls' => [
                '« die Rede » est un discours ; « das Gespräch » une conversation.',
                '« aktuell » veut dire « actuel, d\'aujourd\'hui », jamais « réel » (« tatsächlich »).',
            ],
            'situations' => [
                ['title' => 'Discours d\'inauguration', 'description' => 'Vous prononcez le discours d\'inauguration d\'un centre de formation à Lomé devant des partenaires germanophones.', 'tags' => ['work', 'education']],
                ['title' => 'Remise de prix', 'description' => 'Lors d\'une cérémonie internationale, vous recevez un prix au nom de votre association togolaise et prononcez un discours de remerciement en allemand.', 'tags' => ['work', 'conversation']],
                ['title' => 'Conférence d\'ouverture', 'description' => 'À l\'université de Kara, vous ouvrez une conférence avec des chercheurs germanophones en visioconférence.', 'tags' => ['studies', 'education', 'tech']],
            ],
        ],

        // 4
        [
            'title' => 'Öffentliche Politik : débattre de politiques publiques',
            'objectives' => [
                'présenter une politique publique, ses objectifs et ses effets attendus',
                'critiquer avec des arguments fondés et nuancés',
                'proposer une alternative crédible',
            ],
            'vocabulary' => [
                'die Maßnahme' => 'la mesure',
                'die Regierung' => 'le gouvernement',
                'die Gesetzgebung' => 'la législation',
                'die Finanzierung' => 'le financement',
                'die Haushaltsmittel' => 'les crédits budgétaires',
                'die Wirksamkeit' => 'l\'efficacité',
                'die Nebenwirkung' => 'l\'effet secondaire',
                'die Zielgruppe' => 'le public visé',
                'umsetzen' => 'mettre en œuvre',
                'die Bürgerbeteiligung' => 'la participation citoyenne',
                'die Grundversorgung' => 'les services de base',
                'die Bildungspolitik' => 'la politique éducative',
                'die Arbeitsmarktpolitik' => 'la politique de l\'emploi',
                'kurzfristig' => 'à court terme',
                'langfristig' => 'à long terme',
                'nachhaltig' => 'durable',
                'der Zielkonflikt' => 'le conflit d\'objectifs',
                'die Bilanz ziehen' => 'faire le bilan',
            ],
            'grammar' => [
                'Le subjonctif I et II dans la critique : « Kritiker behaupten, die Maßnahme sei zu teuer. Wäre sie besser geplant gewesen, … »',
                'Les connecteurs de concession et d\'opposition : zwar … aber, wohingegen, gleichwohl, demgegenüber.',
                'Les tournures impersonnelles et le passif modal : « Es ist zu befürchten, dass … », « Die Kosten lassen sich kaum beziffern ».',
            ],
            'functions' => [
                'Présenter : « Ziel der Maßnahme ist es, die Jugendarbeitslosigkeit langfristig zu senken. »',
                'Nuancer une critique : « So sinnvoll der Ansatz auch ist, die Umsetzung lässt zu wünschen übrig. »',
                'Proposer : « Wirksamer wäre es, die Mittel gezielt in die Berufsausbildung zu lenken. »',
            ],
            'pronunciation' => [
                '« Arbeitsmarktpolitik » : découper en « Arbeits-markt-politik », accent sur « Ar ».',
                'Marquer la concession par une montée sur « zwar ».',
            ],
            'spoken' => [
                '« Das greift zu kurz. » : c\'est trop limité comme analyse.',
                '« Unterm Strich … » : au bout du compte…',
            ],
            'pitfalls' => [
                '« die Politik » désigne à la fois la politique (domaine) et une politique précise ; « die Richtlinie » est une directive.',
                '« konsequent » veut dire « cohérent, qui va jusqu\'au bout », pas « important ».',
            ],
            'situations' => [
                ['title' => 'Débat télévisé', 'description' => 'Sur une chaîne internationale, vous débattez en allemand de la politique d\'emploi des jeunes au Togo.', 'tags' => ['conversation', 'work']],
                ['title' => 'Séminaire universitaire', 'description' => 'À l\'université de Lomé, vous présentez à des chercheurs germanophones une analyse critique de la politique éducative.', 'tags' => ['studies', 'education', 'exam']],
                ['title' => 'Rencontre avec un bailleur', 'description' => 'En visioconférence, vous expliquez à un partenaire germanophone pourquoi un programme de santé à Kara mérite d\'être financé.', 'tags' => ['work', 'health', 'tech']],
            ],
        ],

        // 5
        [
            'title' => 'Berichte und Anträge : rédaction professionnelle, rapports et propositions',
            'objectives' => [
                'dicter un rapport clair : contexte, constats, recommandations',
                'rédiger une proposition de projet convaincante',
                'adopter le ton juste entre neutralité et persuasion',
            ],
            'vocabulary' => [
                'der Bericht' => 'le rapport',
                'der Antrag' => 'la demande (de financement)',
                'die Ausgangslage' => 'la situation de départ',
                'der Befund' => 'le constat',
                'die Empfehlung' => 'la recommandation',
                'die Zielsetzung' => 'l\'objectif fixé',
                'der Zeitplan' => 'le calendrier',
                'die Kostenaufstellung' => 'le détail des coûts',
                'die Wirkung' => 'l\'impact',
                'die Nachhaltigkeit' => 'la durabilité',
                'erläutern' => 'expliquer en détail',
                'darlegen' => 'exposer',
                'belegen' => 'justifier par des preuves',
                'hervorheben' => 'souligner',
                'zusammenfassend' => 'en résumé',
                'im Hinblick auf' => 'en ce qui concerne',
                'gemäß' => 'conformément à',
            ],
            'grammar' => [
                'Le style nominal de l\'écrit : « Nach Abschluss der Erhebung erfolgte die Auswertung. »',
                'Les prépositions du génitif : angesichts, hinsichtlich, aufgrund, zwecks.',
                'Le passif et le passif d\'état pour un ton neutre : « Es wurde festgestellt, dass … », « Die Mittel sind bereitgestellt ».',
            ],
            'functions' => [
                'Exposer la situation : « Ausgangslage ist ein deutlicher Rückgang der Einschulungsquote. »',
                'Recommander : « Wir empfehlen, die Maßnahme auf zwei weitere Bezirke auszuweiten. »',
                'Justifier un budget : « Die beantragten Mittel decken ausschließlich die Personalkosten. »',
            ],
            'pronunciation' => [
                'Dicter clairement la structure : « Punkt eins », « Unterpunkt », « neuer Absatz ».',
                '« hinsichtlich » : accent sur « hin ».',
            ],
            'spoken' => [
                '« Kurz zusammengefasst: … » : en bref : …',
                '« Ich schicke Ihnen den Entwurf zur Durchsicht. » : je vous envoie le projet pour relecture.',
            ],
            'pitfalls' => [
                '« der Antrag » est une demande formelle, pas un « entraînement ».',
                '« evaluieren » existe, mais on dit plus souvent « auswerten » ou « bewerten ».',
            ],
            'situations' => [
                ['title' => 'Rapport de mission', 'description' => 'Vous dictez au professeur le rapport d\'une mission menée dans la région des Savanes, au Togo, pour un partenaire germanophone.', 'tags' => ['work']],
                ['title' => 'Demande de financement', 'description' => 'Vous préparez en allemand la demande de financement d\'un projet d\'école numérique à Kpalimé pour une fondation internationale.', 'tags' => ['work', 'education', 'business']],
                ['title' => 'Note à la direction', 'description' => 'Vous rédigez pour la direction germanophone de votre entreprise à Lomé une note de recommandation sur un nouveau fournisseur.', 'tags' => ['work', 'business']],
            ],
        ],

        // 6
        [
            'title' => 'Ein Team führen : diriger une équipe',
            'objectives' => [
                'fixer un cap, déléguer et motiver',
                'faire un retour exigeant mais respectueux',
                'accompagner un collaborateur en difficulté',
            ],
            'vocabulary' => [
                'die Führungskraft' => 'le cadre dirigeant',
                'delegieren' => 'déléguer',
                'die Eigenverantwortung' => 'l\'autonomie, la responsabilité personnelle',
                'motivieren' => 'motiver',
                'das Mitarbeitergespräch' => 'l\'entretien individuel',
                'das Feedback geben' => 'faire un retour',
                'die Wertschätzung' => 'la reconnaissance',
                'die Erwartung' => 'l\'attente',
                'die Zielvereinbarung' => 'l\'accord sur les objectifs',
                'die Leistung' => 'la performance',
                'überfordert' => 'débordé',
                'die Unterstützung' => 'le soutien',
                'der Teamgeist' => 'l\'esprit d\'équipe',
                'die Rückmeldung' => 'le retour',
                'konstruktiv' => 'constructif',
                'Vertrauen schenken' => 'faire confiance',
                'die Verantwortung übertragen' => 'confier une responsabilité',
            ],
            'grammar' => [
                'Les phrases à plusieurs subordonnées bien ordonnées : « Ich möchte, dass Sie, sobald das Projekt startet, die Leitung übernehmen. »',
                '« lassen » au sens de faire faire : « Ich lasse das prüfen. »',
                'Les nuances de l\'obligation : müssen, sollen, haben zu, sein zu.',
            ],
            'functions' => [
                'Déléguer : « Ich möchte Ihnen die Verantwortung für den Kundenkontakt übertragen. »',
                'Retour exigeant : « Ihre Analyse ist stark. Was mir noch fehlt, ist ein klarer Zeitplan. »',
                'Soutenir : « Ich habe den Eindruck, dass Sie gerade sehr viel auf dem Tisch haben. Wie kann ich helfen? »',
            ],
            'pronunciation' => [
                'Un ton posé et des phrases courtes pour un retour difficile.',
                '« Wertschätzung » : « ä » ouvert, accent sur « Wert ».',
            ],
            'spoken' => [
                '« Das haben Sie richtig gut gemacht. » : vous avez vraiment bien fait.',
                '« Wo drückt der Schuh? » : qu\'est-ce qui pose problème ?',
            ],
            'pitfalls' => [
                '« Sie haben zu … » exprime une obligation ferme : « Sie haben pünktlich zu sein » est très sec.',
                '« der Chef » est familier ; à l\'écrit : « die Vorgesetzte », « der Vorgesetzte ».',
            ],
            'situations' => [
                ['title' => 'Entretien annuel', 'description' => 'Vous menez en allemand l\'entretien annuel d\'un collaborateur de votre agence internationale à Lomé.', 'tags' => ['work']],
                ['title' => 'Équipe à distance', 'description' => 'En visioconférence, vous répartissez les tâches d\'un projet entre des collègues germanophones à l\'étranger et à Lomé.', 'tags' => ['work', 'tech']],
                ['title' => 'Collaboratrice débordée', 'description' => 'Une collaboratrice germanophone de votre équipe à Kara est débordée : vous l\'aidez à réorganiser son travail.', 'tags' => ['work']],
            ],
        ],

        // 7
        [
            'title' => 'Redewendungen und Partikeln : expressions idiomatiques et particules',
            'objectives' => [
                'comprendre et utiliser des expressions idiomatiques courantes',
                'employer les particules modales (doch, ja, mal, eben, halt) avec justesse',
                'reconnaître le registre d\'une expression',
            ],
            'vocabulary' => [
                'doch' => 'pourtant / (insistance)',
                'ja' => '(évidence partagée)',
                'mal' => '(adoucit une demande)',
                'eben' => 'justement, c\'est comme ça',
                'halt' => '(familier) c\'est comme ça',
                'schon' => '(atténuation, confiance)',
                'eigentlich' => 'en fait',
                'Das ist nicht mein Bier.' => 'ce ne sont pas mes affaires',
                'Ich verstehe nur Bahnhof.' => 'je n\'y comprends rien',
                'Daumen drücken' => 'croiser les doigts',
                'auf dem Holzweg sein' => 'faire fausse route',
                'um den heißen Brei herumreden' => 'tourner autour du pot',
                'die Nase voll haben' => 'en avoir assez',
                'ins Fettnäpfchen treten' => 'faire une gaffe',
                'Schwein haben' => 'avoir de la chance',
                'Hals- und Beinbruch!' => 'bonne chance !',
                'unter vier Augen' => 'en tête à tête',
            ],
            'grammar' => [
                'La place des particules modales : après le verbe conjugué et les pronoms, avant l\'élément important (« Komm doch mal vorbei! »).',
                '« doch » en réponse à une question négative : « Kommst du nicht? — Doch! »',
                'Les expressions figées ne se traduisent pas mot à mot.',
            ],
            'functions' => [
                'Adoucir une demande : « Könnten Sie mir das mal kurz zeigen? »',
                'Insister poliment : « Das haben wir doch schon besprochen. »',
                'Dire qu\'on ne comprend rien, avec humour : « Ehrlich gesagt verstehe ich nur Bahnhof. »',
            ],
            'pronunciation' => [
                'Les particules ne sont presque jamais accentuées : « Komm doch MAL » est rare, on dit « KOMM doch mal ».',
                '« Fettnäpfchen » : « pf » d\'un seul coup.',
            ],
            'spoken' => [
                '« Na ja, … » : bon, eh bien…',
                '« Mal schauen. » : on verra.',
            ],
            'pitfalls' => [
                '« Schwein haben » est positif (avoir de la chance) ; ce n\'est pas une insulte.',
                'Trop de particules à l\'écrit professionnel donne un ton familier : les garder pour l\'oral.',
            ],
            'situations' => [
                ['title' => 'Pause café', 'description' => 'Pendant une pause dans une entreprise internationale à Lomé, vous plaisantez avec des collègues germanophones en utilisant des expressions courantes.', 'tags' => ['conversation', 'work']],
                ['title' => 'Série en allemand', 'description' => 'Avec un ami germanophone en visioconférence, vous expliquez les expressions d\'un épisode de série que vous avez regardé.', 'tags' => ['conversation', 'tech']],
                ['title' => 'Accueil d\'un stagiaire', 'description' => 'Vous accueillez à Kpalimé un stagiaire germanophone et décodez avec lui les expressions qu\'il entend.', 'tags' => ['work', 'conversation']],
            ],
        ],

        // 8
        [
            'title' => 'Internationaler Handel : commerce international',
            'objectives' => [
                'parler des échanges commerciaux, des règles et des normes',
                'comparer des conditions de livraison et de paiement',
                'présenter les atouts d\'une entreprise togolaise à l\'export',
            ],
            'vocabulary' => [
                'der Außenhandel' => 'le commerce extérieur',
                'die Ausfuhr' => 'l\'exportation',
                'die Einfuhr' => 'l\'importation',
                'das Zollabkommen' => 'l\'accord douanier',
                'der Freihandel' => 'le libre-échange',
                'die Lieferkette' => 'la chaîne d\'approvisionnement',
                'die Norm' => 'la norme',
                'die Konformitätsprüfung' => 'le contrôle de conformité',
                'das Akkreditiv' => 'le crédit documentaire',
                'die Lieferbedingungen' => 'les conditions de livraison',
                'die Wettbewerbsfähigkeit' => 'la compétitivité',
                'der Absatzmarkt' => 'le débouché',
                'die Wertschöpfung' => 'la création de valeur',
                'verarbeiten' => 'transformer (un produit)',
                'der Rohstoff' => 'la matière première',
                'der Handelspartner' => 'le partenaire commercial',
                'erschließen' => 'ouvrir (un marché)',
            ],
            'grammar' => [
                'Les participes I et II comme adjectifs dans les analyses : « die wachsende Nachfrage », « die verarbeiteten Produkte ».',
                'Les comparaisons chiffrées : « um ein Drittel gestiegen », « doppelt so hoch wie im Vorjahr ».',
                'Le passif avec indication de l\'agent : « Die Ware wird von einem Spediteur abgeholt. »',
            ],
            'functions' => [
                'Présenter un atout : « Wir verarbeiten die Rohstoffe vor Ort und steigern so die Wertschöpfung. »',
                'Comparer : « Im Vergleich zum Seeweg ist die Luftfracht dreimal so teuer. »',
                'Négocier une condition : « Wir bevorzugen ein Akkreditiv als Zahlungsform. »',
            ],
            'pronunciation' => [
                '« Akkreditiv » : accent sur la dernière syllabe, « tiv ».',
                '« Lieferkette » : « ie » long, accent sur « Lie ».',
            ],
            'spoken' => [
                '« Das rechnet sich. » : c\'est rentable.',
                '« Wir sind gut aufgestellt. » : nous sommes bien positionnés.',
            ],
            'pitfalls' => [
                '« die Norm » est une norme technique ; « normal » veut dire habituel, sans lien avec une règle.',
                '« der Rohstoff » est une matière première, pas un « tissu brut ».',
            ],
            'situations' => [
                ['title' => 'Salon de l\'export', 'description' => 'Lors d\'un salon international, à l\'étranger, vous présentez en allemand le beurre de karité transformé par votre coopérative togolaise.', 'tags' => ['business', 'travel']],
                ['title' => 'Négociation logistique', 'description' => 'Au port autonome de Lomé, vous comparez avec un transitaire germanophone les conditions d\'expédition par mer et par air.', 'tags' => ['business', 'transport']],
                ['title' => 'Analyse de marché', 'description' => 'En visioconférence, vous présentez à des investisseurs germanophones les débouchés de votre entreprise de Lomé.', 'tags' => ['business', 'tech']],
            ],
        ],

        // 9
        [
            'title' => 'Interview und Medien : interview et prise de parole dans les médias',
            'objectives' => [
                'répondre à un journaliste avec des messages clés',
                'gérer une question piège sans se laisser déstabiliser',
                'adapter son discours à la radio, à la télévision ou à un podcast',
            ],
            'vocabulary' => [
                'das Interview' => 'l\'interview',
                'der Journalist / die Journalistin' => 'le / la journaliste',
                'die Pressemitteilung' => 'le communiqué de presse',
                'die Kernaussage' => 'le message clé',
                'ausweichen' => 'esquiver',
                'die Fangfrage' => 'la question piège',
                'richtigstellen' => 'rectifier',
                'zitieren' => 'citer',
                'die Schlagzeile' => 'le gros titre',
                'die Sendung' => 'l\'émission',
                'live' => 'en direct',
                'die Stellungnahme' => 'la prise de position',
                'kein Kommentar' => 'pas de commentaire',
                'sachlich bleiben' => 'rester factuel',
                'überzeugend' => 'convaincant',
                'die Glaubwürdigkeit' => 'la crédibilité',
            ],
            'grammar' => [
                'Le discours indirect au subjonctif I pour rapporter ce qui a été dit : « Sie behaupten, wir hätten die Frist versäumt. »',
                'Les phrases courtes et le parallélisme pour des messages clés.',
                'Les tournures de rectification : « Nicht …, sondern … », « Vielmehr … ».',
            ],
            'functions' => [
                'Recentrer : « Das ist eine berechtigte Frage. Entscheidend ist aber, dass … »',
                'Rectifier : « Das muss ich richtigstellen: Wir haben nicht gekürzt, sondern umgeschichtet. »',
                'Conclure : « Unsere Botschaft ist ganz einfach: … »',
            ],
            'pronunciation' => [
                'À la radio, articuler davantage et sourire en parlant : cela s\'entend.',
                '« Glaubwürdigkeit » : accent sur « Glaub ».',
            ],
            'spoken' => [
                '« Gute Frage. » : bonne question (pour gagner une seconde).',
                '« Lassen Sie mich das kurz einordnen. » : permettez-moi de remettre cela en contexte.',
            ],
            'pitfalls' => [
                '« eventuell » dans une interview sonne comme une hésitation : préférer « möglicherweise » ou une réponse nette.',
                '« Kein Kommentar » paraît fermé ; mieux vaut « Dazu kann ich mich im Moment nicht äußern ».',
            ],
            'situations' => [
                ['title' => 'Interview radio', 'description' => 'Une radio internationale vous interroge en allemand sur la start-up que vous avez créée à Lomé.', 'tags' => ['business', 'conversation']],
                ['title' => 'Question piège', 'description' => 'Lors d\'une conférence de presse à Lomé, un journaliste germanophone vous pose une question piège sur les retards de votre projet.', 'tags' => ['work', 'business']],
                ['title' => 'Podcast', 'description' => 'En visioconférence, vous participez à un podcast germanophone sur l\'innovation au Togo.', 'tags' => ['tech', 'conversation']],
            ],
        ],

        // 10
        [
            'title' => 'Komplexes einfach erklären : expliquer un sujet complexe simplement',
            'objectives' => [
                'vulgariser un sujet technique pour un public non spécialiste',
                'utiliser des comparaisons et des exemples parlants',
                'vérifier la compréhension sans être condescendant',
            ],
            'vocabulary' => [
                'erklären' => 'expliquer',
                'vereinfachen' => 'simplifier',
                'der Vergleich' => 'la comparaison',
                'das Beispiel' => 'l\'exemple',
                'anschaulich' => 'concret, parlant',
                'verständlich' => 'compréhensible',
                'der Fachbegriff' => 'le terme technique',
                'sich etwas vorstellen' => 's\'imaginer quelque chose',
                'im Grunde' => 'au fond',
                'sozusagen' => 'pour ainsi dire',
                'das heißt' => 'c\'est-à-dire',
                'Schritt für Schritt' => 'pas à pas',
                'der Zusammenhang' => 'le lien, le rapport',
                'die Ursache' => 'la cause',
                'die Wirkung' => 'l\'effet',
                'nachvollziehbar' => 'compréhensible (logique)',
                'auf den Punkt bringen' => 'résumer l\'essentiel',
            ],
            'grammar' => [
                'Les relatives et les comparaisons avec « wie » : « Das funktioniert wie ein Wasserhahn, den man auf- und zudreht. »',
                'Les connecteurs logiques de cause et de conséquence : dadurch, folglich, sodass, infolgedessen.',
                'Les reformulations : « mit anderen Worten », « anders gesagt ».',
            ],
            'functions' => [
                'Comparer : « Stellen Sie sich das Netz wie ein Straßensystem vor. »',
                'Définir un terme : « Inflation heißt, dass man mit dem gleichen Geld weniger kaufen kann. »',
                'Vérifier : « Ist der Zusammenhang so nachvollziehbar, oder soll ich ein Beispiel geben? »',
            ],
            'pronunciation' => [
                'Ralentir sur le mot technique, puis reprendre le rythme normal.',
                '« anschaulich » : accent sur « an ».',
            ],
            'spoken' => [
                '« Kurz gesagt: … » : en bref : …',
                '« Das klingt kompliziert, ist es aber nicht. » : ça a l\'air compliqué, mais ça ne l\'est pas.',
            ],
            'pitfalls' => [
                '« sozusagen » répété à chaque phrase affaiblit le discours.',
                '« das heißt » (c\'est-à-dire) s\'abrège à l\'écrit, mais se dit toujours en entier à l\'oral.',
            ],
            'situations' => [
                ['title' => 'Paiement mobile expliqué', 'description' => 'Vous expliquez simplement le fonctionnement du paiement mobile à un visiteur germanophone au Grand Marché de Lomé.', 'tags' => ['tech', 'market', 'conversation']],
                ['title' => 'Cours à l\'université', 'description' => 'À l\'université de Kara, vous expliquez un concept économique difficile à des étudiants germanophones en échange.', 'tags' => ['studies', 'education']],
                ['title' => 'Santé publique', 'description' => 'En visioconférence, vous expliquez à des partenaires germanophones comment se transmet une maladie et comment la prévenir au Togo.', 'tags' => ['health', 'tech']],
            ],
        ],

        // 11
        [
            'title' => 'Interkulturelle Kommunikation : communication interculturelle',
            'objectives' => [
                'parler des différences de codes culturels sans stéréotypes',
                'éviter et réparer un malentendu culturel',
                'présenter des usages togolais à des interlocuteurs germanophones',
            ],
            'vocabulary' => [
                'die Kultur' => 'la culture',
                'der kulturelle Unterschied' => 'la différence culturelle',
                'das Missverständnis' => 'le malentendu',
                'das Vorurteil' => 'le préjugé',
                'das Klischee' => 'le cliché',
                'die Gepflogenheit' => 'l\'usage, la coutume',
                'die Pünktlichkeit' => 'la ponctualité',
                'die Direktheit' => 'la franchise, le franc-parler',
                'die Höflichkeitsform' => 'la forme de politesse',
                'duzen' => 'tutoyer',
                'siezen' => 'vouvoyer',
                'respektieren' => 'respecter',
                'sich anpassen' => 's\'adapter',
                'der Perspektivwechsel' => 'le changement de point de vue',
                'aufgeschlossen' => 'ouvert d\'esprit',
                'verallgemeinern' => 'généraliser',
                'das Fingerspitzengefühl' => 'le tact',
            ],
            'grammar' => [
                'Les nuances de la généralisation : « häufig », « tendenziell », « in vielen Fällen » plutôt que « immer ».',
                'Le subjonctif II pour un conseil délicat : « Es wäre vielleicht besser, zuerst nach der Familie zu fragen. »',
                '« man » et le passif pour parler des usages : « Bei uns wird zuerst begrüßt. »',
            ],
            'functions' => [
                'Expliquer un usage : « Bei uns in Togo begrüßt man zuerst alle Anwesenden, bevor man zur Sache kommt. »',
                'Réparer un malentendu : « Ich glaube, da gab es ein Missverständnis. Ich wollte nicht unhöflich sein. »',
                'Demander : « Ist es hier üblich, sich zu duzen? »',
            ],
            'pronunciation' => [
                '« Fingerspitzengefühl » : découper « Finger-spitzen-gefühl ».',
                '« siezen » et « duzen » : le « z » se dit « ts ».',
            ],
            'spoken' => [
                '« Andere Länder, andere Sitten. » : autres pays, autres mœurs.',
                '« Wollen wir uns duzen? » : on se tutoie ?',
            ],
            'pitfalls' => [
                'Passer au « du » se propose, il ne s\'impose pas : attendre que la personne plus âgée ou le supérieur le propose.',
                '« das Klischee » (cliché) et « das Vorurteil » (préjugé) ne sont pas synonymes.',
            ],
            'situations' => [
                ['title' => 'Accueil d\'une délégation', 'description' => 'Vous expliquez les usages de salutation togolais à une délégation germanophone en visite à Lomé.', 'tags' => ['work', 'conversation']],
                ['title' => 'Malentendu au travail', 'description' => 'Dans une équipe internationale en visioconférence, un collègue germanophone a mal compris votre retard : vous dissipez le malentendu.', 'tags' => ['work', 'tech']],
                ['title' => 'Mariage à Kpalimé', 'description' => 'Vous préparez un ami germanophone invité à un mariage traditionnel à Kpalimé.', 'tags' => ['family', 'conversation']],
            ],
        ],

        // 12
        [
            'title' => 'Krisenkommunikation : communication de crise',
            'objectives' => [
                'informer vite, clairement et honnêtement pendant une crise',
                'exprimer des regrets sans reconnaître une faute non établie',
                'annoncer des mesures et un suivi',
            ],
            'vocabulary' => [
                'die Krise' => 'la crise',
                'der Vorfall' => 'l\'incident',
                'die Panne' => 'la panne, l\'incident',
                'bedauern' => 'regretter',
                'die Verantwortung übernehmen' => 'assumer la responsabilité',
                'die Ursache klären' => 'établir la cause',
                'die Sofortmaßnahme' => 'la mesure immédiate',
                'die Betroffenen' => 'les personnes concernées',
                'informieren' => 'informer',
                'transparent' => 'transparent',
                'beruhigen' => 'rassurer',
                'die Schadensbegrenzung' => 'la limitation des dégâts',
                'der Krisenstab' => 'la cellule de crise',
                'die Entschädigung' => 'le dédommagement',
                'vorbeugen' => 'prévenir',
                'die Lehre ziehen' => 'tirer la leçon',
                'auf dem Laufenden halten' => 'tenir informé',
            ],
            'grammar' => [
                'Le passif pour décrire les faits sans accuser : « Die Lieferung wurde unterbrochen. »',
                'Le subjonctif I pour les informations non vérifiées : « Ersten Berichten zufolge sei niemand verletzt. »',
                'Les connecteurs temporels précis : sobald, bis, seitdem, unmittelbar nach.',
            ],
            'functions' => [
                'Informer : « Heute Morgen kam es zu einem Stromausfall in unserem Lager. Niemand wurde verletzt. »',
                'Regretter : « Wir bedauern die Unannehmlichkeiten für unsere Kundinnen und Kunden sehr. »',
                'Annoncer un suivi : « Sobald die Ursache geklärt ist, informieren wir Sie umgehend. »',
            ],
            'pronunciation' => [
                'Voix calme, phrases courtes, pauses régulières.',
                '« Schadensbegrenzung » : accent sur « Scha ».',
            ],
            'spoken' => [
                '« Wir arbeiten mit Hochdruck an einer Lösung. » : nous travaillons d\'arrache-pied à une solution.',
                '« Das darf nicht wieder passieren. » : cela ne doit pas se reproduire.',
            ],
            'pitfalls' => [
                '« sich entschuldigen » peut valoir aveu de faute ; « bedauern » exprime un regret sans l\'établir.',
                'Ne jamais donner de chiffre non vérifié : dire « nach ersten Erkenntnissen ».',
            ],
            'situations' => [
                ['title' => 'Panne d\'électricité', 'description' => 'Une panne a arrêté la production de votre usine près de Lomé : vous informez vos clients germanophones par visioconférence.', 'tags' => ['business', 'tech']],
                ['title' => 'Produit défectueux', 'description' => 'Un lot défectueux est arrivé chez un distributeur à l\'étranger : vous gérez la communication avec ses responsables germanophones.', 'tags' => ['business', 'phone']],
                ['title' => 'Événement annulé', 'description' => 'Un festival international prévu à Kara est annulé à cause d\'une tempête : vous informez les partenaires germanophones.', 'tags' => ['work', 'travel']],
            ],
        ],

    ],

];
