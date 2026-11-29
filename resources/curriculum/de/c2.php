<?php

/*
|--------------------------------------------------------------------------
| Programme officiel d'ALLEMAND — niveau C2 (maîtrise)
|--------------------------------------------------------------------------
|
| Contenu original, aligné sur les descripteurs C2 du CECRL : comprendre sans
| effort pratiquement tout ce qu'on entend, restituer faits et arguments de
| diverses sources de façon cohérente, s'exprimer spontanément, très
| couramment et de façon précise, en rendant distinctes de fines nuances de
| sens en rapport avec des sujets complexes.
|
| Allemand standard (Hochdeutsch). Même structure que le programme d'anglais
| et que de/c1.php. Situations au Togo ou dans un cadre international, sans
| nommer de pays. Aucune promesse de voyage, de visa ni d'emploi.
|
*/

return [

    'title' => 'C2 — Maîtrise : précision, style et influence en allemand',

    'units' => [

        // 1
        [
            'title' => 'Das treffende Wort : précision lexicale et connotations',
            'objectives' => [
                'choisir le mot exact parmi des quasi-synonymes',
                'percevoir les connotations positives, neutres ou péjoratives',
                'adapter le registre (soutenu, courant, familier)',
            ],
            'vocabulary' => [
                'behaupten' => 'affirmer (sans preuve)',
                'feststellen' => 'constater',
                'betonen' => 'souligner',
                'andeuten' => 'laisser entendre',
                'unterstellen' => 'insinuer, prêter une intention',
                'sparsam' => 'économe',
                'geizig' => 'avare',
                'ehrgeizig' => 'ambitieux',
                'verbissen' => 'acharné (péjoratif)',
                'beharrlich' => 'persévérant',
                'die Absicht' => 'l\'intention',
                'der Hintergedanke' => 'l\'arrière-pensée',
                'beiläufig' => 'en passant',
                'ausdrücklich' => 'expressément',
                'der Beigeschmack' => 'l\'arrière-goût, la connotation',
                'umgangssprachlich' => 'familier',
                'gehoben' => 'soutenu',
                'abwertend' => 'péjoratif',
            ],
            'grammar' => [
                'Les préfixes qui changent le sens : erzählen / verzählen, stellen / unterstellen / feststellen.',
                'Les nuances des adjectifs en -lich, -ig, -isch : « kindlich » (propre à l\'enfance) et « kindisch » (puéril).',
                'Les nominalisations précises : « das Anliegen », « das Ansinnen », « die Zumutung ».',
            ],
            'functions' => [
                'Nuancer un jugement : « Er ist nicht geizig, sondern eher sparsam. »',
                'Corriger une connotation : « Ich würde nicht „verbissen“ sagen, eher „beharrlich“. »',
                'Signaler un sous-entendu : « Wollen Sie damit andeuten, dass … ? »',
            ],
            'pronunciation' => [
                'L\'intonation peut faire basculer un mot neutre vers l\'ironie : travailler l\'accent de phrase.',
                '« ausdrücklich » : accent sur « aus ».',
            ],
            'spoken' => [
                '« Das ist Ansichtssache. » : c\'est une question de point de vue.',
                '« Wie soll ich sagen … » : comment dire…',
            ],
            'pitfalls' => [
                '« kindisch » (puéril) n\'est pas « kindlich » (enfantin, propre à l\'enfance).',
                '« sensibel » veut dire sensible (émotif) ; « vernünftig » veut dire sensé, raisonnable.',
            ],
            'situations' => [
                ['title' => 'Relecture d\'un communiqué', 'description' => 'Vous relisez avec une collègue germanophone un communiqué de votre organisation à Lomé et choisissez chaque mot avec soin.', 'tags' => ['work']],
                ['title' => 'Critique littéraire', 'description' => 'En visioconférence, vous discutez avec un club de lecture germanophone de la façon dont un auteur décrit ses personnages.', 'tags' => ['conversation', 'tech']],
                ['title' => 'Lettre de recommandation', 'description' => 'Vous dictez une lettre de recommandation nuancée pour une étudiante de l\'université de Lomé qui postule dans une université internationale.', 'tags' => ['studies', 'work']],
            ],
        ],

        // 2
        [
            'title' => 'Rhetorik und Überzeugung : rhétorique et persuasion',
            'objectives' => [
                'construire une argumentation persuasive rigoureuse',
                'utiliser des figures de style avec mesure',
                'repérer et démonter une manipulation rhétorique',
            ],
            'vocabulary' => [
                'die Rhetorik' => 'la rhétorique',
                'das Argument' => 'l\'argument',
                'der Einwand' => 'l\'objection',
                'die Prämisse' => 'la prémisse',
                'der Fehlschluss' => 'le sophisme',
                'die rhetorische Frage' => 'la question rhétorique',
                'die Wiederholung' => 'la répétition',
                'die Steigerung' => 'la gradation',
                'die Gegenüberstellung' => 'l\'antithèse',
                'die Metapher' => 'la métaphore',
                'an Gefühle appellieren' => 'faire appel aux émotions',
                'entkräften' => 'réfuter, désamorcer',
                'schlüssig' => 'cohérent, concluant',
                'stichhaltig' => 'solide (argument)',
                'polemisch' => 'polémique',
                'sachlich' => 'objectif',
                'die Glaubwürdigkeit' => 'la crédibilité',
            ],
            'grammar' => [
                'Les constructions concessives soutenues : « So überzeugend dieses Argument auch klingen mag, … ».',
                'L\'inversion pour l\'emphase : « Nie zuvor hatten wir eine solche Chance. »',
                'Les structures parallèles et ternaires : « Wir wollen lernen, wir wollen wachsen, wir wollen gestalten. »',
            ],
            'functions' => [
                'Démonter un sophisme : « Daraus folgt keineswegs, dass … »',
                'Concéder pour mieux rebondir : « Zugegeben, der Weg ist lang. Aber gerade deshalb … »',
                'Conclure avec force : « Die Frage ist nicht, ob wir handeln, sondern wann. »',
            ],
            'pronunciation' => [
                'La gradation se porte par une montée progressive de la voix.',
                'Les pauses avant la dernière partie d\'une structure ternaire.',
            ],
            'spoken' => [
                '« Das ist ein Totschlagargument. » : c\'est un argument qui coupe court au débat.',
                '« Da muss ich widersprechen. » : là, je dois vous contredire.',
            ],
            'pitfalls' => [
                '« polemisch » est péjoratif en allemand : ne pas l\'utiliser pour « animé ».',
                '« eventuell » et « gegebenenfalls » affaiblissent une argumentation s\'ils sont trop fréquents.',
            ],
            'situations' => [
                ['title' => 'Plaidoyer', 'description' => 'Devant des partenaires germanophones réunis à Lomé, vous plaidez pour un programme de bourses destiné aux jeunes Togolais.', 'tags' => ['work', 'education']],
                ['title' => 'Concours d\'éloquence', 'description' => 'À l\'université de Kara, vous participez à un concours d\'éloquence en allemand devant un jury germanophone.', 'tags' => ['studies', 'exam']],
                ['title' => 'Démonter une rumeur', 'description' => 'En visioconférence, vous répondez à un partenaire germanophone qui reprend une information fausse sur votre entreprise.', 'tags' => ['business', 'tech']],
            ],
        ],

        // 3
        [
            'title' => 'Verhandlung und Vermittlung : négociations à fort enjeu et médiation',
            'objectives' => [
                'conduire une négociation complexe à plusieurs parties',
                'jouer le rôle de médiateur neutre',
                'formaliser un accord équilibré et durable',
            ],
            'vocabulary' => [
                'die Vermittlung' => 'la médiation',
                'der Vermittler / die Vermittlerin' => 'le médiateur / la médiatrice',
                'die Konfliktpartei' => 'la partie au conflit',
                'die Interessenlage' => 'les intérêts en présence',
                'neutral bleiben' => 'rester neutre',
                'die Vertrauensbasis' => 'la base de confiance',
                'die Pattsituation' => 'l\'impasse',
                'die Zugeständnisse' => 'les concessions',
                'der Interessenausgleich' => 'l\'équilibre des intérêts',
                'die Absichtserklärung' => 'la déclaration d\'intention',
                'verbindlich festhalten' => 'consigner de façon contraignante',
                'die Schlichtung' => 'la conciliation',
                'eskalieren' => 's\'envenimer',
                'deeskalieren' => 'apaiser',
                'das Gesicht wahren' => 'sauver la face',
                'die Gegenleistung' => 'la contrepartie',
                'tragfähig' => 'viable',
            ],
            'grammar' => [
                'Les subordonnées de condition et de restriction : sofern, soweit, vorausgesetzt, dass.',
                'Le subjonctif I pour reformuler fidèlement chaque partie : « Sie sagen, man habe Ihnen nichts angeboten. »',
                'Les formules juridiques : « vorbehaltlich der Zustimmung », « im gegenseitigen Einvernehmen ».',
            ],
            'functions' => [
                'Reformuler en médiateur : « Wenn ich beide Seiten richtig verstehe, geht es Ihnen um Sicherheit, Ihnen um Flexibilität. »',
                'Proposer un équilibre : « Wäre eine gestaffelte Lösung für beide Seiten tragbar? »',
                'Formaliser : « Halten wir im gegenseitigen Einvernehmen Folgendes fest: … »',
            ],
            'pronunciation' => [
                'Ton égal pour les deux parties : la neutralité s\'entend.',
                '« Einvernehmen » : accent sur « Ein ».',
            ],
            'spoken' => [
                '« Lassen Sie uns die Kirche im Dorf lassen. » : n\'exagérons rien.',
                '« Wir sitzen alle im selben Boot. » : nous sommes tous dans le même bateau.',
            ],
            'pitfalls' => [
                '« die Schlichtung » (conciliation) est plus formelle que « die Vermittlung » (médiation).',
                '« vorausgesetzt, dass » introduit une condition, pas une supposition.',
            ],
            'situations' => [
                ['title' => 'Conflit entre partenaires', 'description' => 'Vous servez de médiateur entre une entreprise germanophone et un fournisseur de Lomé en désaccord sur un contrat.', 'tags' => ['business']],
                ['title' => 'Négociation à plusieurs', 'description' => 'En visioconférence, vous négociez avec trois partenaires internationaux germanophones le partage des coûts d\'un projet au Togo.', 'tags' => ['business', 'tech']],
                ['title' => 'Litige foncier', 'description' => 'Vous aidez à apaiser un litige foncier à Kpalimé entre une association locale et un investisseur germanophone.', 'tags' => ['admin', 'conversation']],
            ],
        ],

        // 4
        [
            'title' => 'Schlagfertigkeit : improvisation et répartie',
            'objectives' => [
                'parler sans préparation sur un sujet imprévu',
                'répondre avec humour et à-propos à une remarque',
                'gagner du temps avec élégance quand on ne sait pas',
            ],
            'vocabulary' => [
                'die Schlagfertigkeit' => 'la répartie',
                'spontan' => 'spontané',
                'improvisieren' => 'improviser',
                'aus dem Stegreif' => 'au pied levé',
                'die Pointe' => 'la chute (d\'une histoire)',
                'kontern' => 'répliquer',
                'geistreich' => 'spirituel',
                'witzig' => 'drôle',
                'gelassen' => 'serein',
                'ins Stocken geraten' => 'perdre le fil',
                'den Faden verlieren' => 'perdre le fil',
                'überspielen' => 'masquer',
                'die Verlegenheit' => 'l\'embarras',
                'auf Zeit spielen' => 'gagner du temps',
                'zugeben' => 'admettre',
                'die Steilvorlage' => 'la perche tendue',
                'souverän' => 'avec aisance, maîtrise',
            ],
            'grammar' => [
                'Les phrases elliptiques de l\'oral : « Gute Frage, ehrlich gesagt. », « Kurz: ja. ».',
                'Les particules pour nuancer une réplique : « Na ja, schon, aber … », « Tja, … ».',
                'Les structures pour gagner du temps : « Wenn ich darüber nachdenke, … », « Darf ich kurz ausholen? »',
            ],
            'functions' => [
                'Gagner du temps : « Interessante Frage, darüber muss ich kurz nachdenken. »',
                'Répliquer avec humour : « Wenn das ein Kompliment war, nehme ich es gern an. »',
                'Reconnaître qu\'on ne sait pas : « Das weiß ich offen gesagt nicht, aber ich finde es heraus. »',
            ],
            'pronunciation' => [
                'Garder un rythme naturel même en improvisant : les pauses valent mieux que les « äh ».',
                '« Schlagfertigkeit » : accent sur « Schlag ».',
            ],
            'spoken' => [
                '« Da haben Sie mich kalt erwischt. » : là, vous me prenez au dépourvu.',
                '« Touché! » : touché !',
            ],
            'pitfalls' => [
                '« witzig » veut dire drôle ; « geistreich » veut dire spirituel, plus fin.',
                'Trop de « äh » donne une impression d\'hésitation : préférer une courte pause silencieuse.',
            ],
            'situations' => [
                ['title' => 'Question du public', 'description' => 'Après votre exposé à l\'université de Lomé, un auditeur germanophone vous pose une question inattendue et un peu provocante.', 'tags' => ['studies', 'conversation']],
                ['title' => 'Interview en direct', 'description' => 'En direct sur une radio internationale, on vous demande votre avis sur un sujet que vous n\'aviez pas préparé.', 'tags' => ['conversation', 'work']],
                ['title' => 'Dîner d\'affaires', 'description' => 'Pendant un dîner à Lomé avec des partenaires germanophones, vous répondez avec humour à une remarque sur le football.', 'tags' => ['business', 'conversation']],
            ],
        ],

        // 5
        [
            'title' => 'Der professionelle Schreibstil : le style professionnel écrit',
            'objectives' => [
                'dicter des textes d\'une grande précision et d\'un ton juste',
                'varier la structure des phrases pour la clarté et l\'élégance',
                'relire et corriger le style d\'un texte',
            ],
            'vocabulary' => [
                'der Schreibstil' => 'le style d\'écriture',
                'prägnant' => 'concis, percutant',
                'weitschweifig' => 'verbeux',
                'der Nominalstil' => 'le style nominal',
                'der Verbalstil' => 'le style verbal',
                'der Satzbau' => 'la construction de phrase',
                'die Wiederholung vermeiden' => 'éviter les répétitions',
                'straffen' => 'resserrer (un texte)',
                'umformulieren' => 'reformuler',
                'die Gliederung' => 'le plan',
                'der Fließtext' => 'le texte suivi',
                'die Floskel' => 'la formule creuse',
                'stilsicher' => 'au style assuré',
                'angemessen' => 'approprié',
                'die Lektorierung' => 'la relecture éditoriale',
                'der Entwurf' => 'le brouillon',
                'die Endfassung' => 'la version définitive',
            ],
            'grammar' => [
                'Choisir entre style nominal et style verbal : « nach Prüfung des Antrags » / « nachdem wir den Antrag geprüft haben ».',
                'La place des éléments dans la phrase pour mettre en valeur l\'information nouvelle (fin de phrase).',
                'Les participes étendus et leurs limites : les remplacer par une relative quand la phrase devient lourde.',
            ],
            'functions' => [
                'Resserrer : « Diesen Absatz können wir auf zwei Sätze straffen. »',
                'Remplacer une formule creuse : « Statt „im Rahmen von“ schreiben wir einfach „bei“. »',
                'Valider un ton : « Für einen Förderantrag ist dieser Ton angemessen. »',
            ],
            'pronunciation' => [
                'En dictée, préciser la ponctuation et les majuscules des noms.',
                '« weitschweifig » : accent sur « weit ».',
            ],
            'spoken' => [
                '« Das liest sich gut. » : ça se lit bien.',
                '« Weniger ist mehr. » : moins, c\'est plus.',
            ],
            'pitfalls' => [
                'Le style nominal en excès rend un texte lourd : un verbe conjugué est souvent plus clair.',
                '« Floskel » (formule creuse) n\'est pas « Floß » (radeau) : faux rapprochement.',
            ],
            'situations' => [
                ['title' => 'Rapport annuel', 'description' => 'Vous dictez au professeur la préface du rapport annuel de votre organisation à Lomé, destiné à des partenaires germanophones.', 'tags' => ['work']],
                ['title' => 'Article spécialisé', 'description' => 'Vous révisez le style d\'un article en allemand sur l\'agriculture durable au Togo avant sa publication dans une revue internationale.', 'tags' => ['studies', 'work']],
                ['title' => 'Lettre officielle', 'description' => 'Vous rédigez une lettre officielle et délicate à une institution internationale germanophone pour contester une décision.', 'tags' => ['admin', 'work']],
            ],
        ],

        // 6
        [
            'title' => 'Humor, Ironie und Andeutungen : humour, ironie et sous-entendus',
            'objectives' => [
                'comprendre l\'ironie et l\'humour pince-sans-rire',
                'utiliser l\'humour sans blesser',
                'décoder ce qui est dit à demi-mot',
            ],
            'vocabulary' => [
                'die Ironie' => 'l\'ironie',
                'ironisch' => 'ironique',
                'der Sarkasmus' => 'le sarcasme',
                'trocken' => 'pince-sans-rire',
                'die Anspielung' => 'l\'allusion',
                'zwischen den Zeilen lesen' => 'lire entre les lignes',
                'augenzwinkernd' => 'avec un clin d\'œil',
                'der Seitenhieb' => 'la pique',
                'sich lustig machen über' => 'se moquer de',
                'auf den Arm nehmen' => 'faire marcher (taquiner)',
                'Spaß verstehen' => 'avoir de l\'humour',
                'das Fettnäpfchen' => 'la gaffe',
                'taktlos' => 'sans tact',
                'schmunzeln' => 'sourire avec amusement',
                'die Selbstironie' => 'l\'autodérision',
                'heikel' => 'délicat',
                'verletzend' => 'blessant',
            ],
            'grammar' => [
                'Les marqueurs d\'ironie : particules (« ja », « wohl »), exagération, ton.',
                'Le subjonctif II pour l\'ironie polie : « Das hätten Sie mir aber auch früher sagen können. »',
                'Les expressions figées détournées : reconnaître le jeu de mots.',
            ],
            'functions' => [
                'Répondre avec autodérision : « Pünktlichkeit ist nicht meine größte Stärke, aber ich arbeite daran. »',
                'Signaler qu\'on a compris l\'ironie : « Ich nehme an, das war ironisch gemeint? »',
                'Désamorcer : « Nehmen Sie es mir nicht übel, das war nur ein Scherz. »',
            ],
            'pronunciation' => [
                'L\'ironie passe par un ton plat et une légère insistance sur un mot.',
                '« Sarkasmus » : accent sur « kas ».',
            ],
            'spoken' => [
                '« Na toll! » : génial… (souvent ironique)',
                '« Das war ein Witz, oder? » : c\'était une blague, non ?',
            ],
            'pitfalls' => [
                '« Na toll! » est souvent ironique : il exprime la contrariété, pas l\'enthousiasme.',
                '« jemanden auf den Arm nehmen » veut dire taquiner, pas porter quelqu\'un.',
            ],
            'situations' => [
                ['title' => 'Collègues taquins', 'description' => 'Dans une entreprise internationale à Lomé, des collègues germanophones vous taquinent avec humour : vous répondez du tac au tac.', 'tags' => ['work', 'conversation']],
                ['title' => 'Film en allemand', 'description' => 'En visioconférence avec un ami germanophone, vous décodez l\'ironie d\'une scène de film.', 'tags' => ['conversation', 'tech']],
                ['title' => 'Discours de mariage', 'description' => 'Vous préparez un discours plein d\'humour pour le mariage d\'un ami germanophone célébré à Kpalimé.', 'tags' => ['family', 'conversation']],
            ],
        ],

        // 7
        [
            'title' => 'Ethik und Philosophie : débats éthiques et philosophiques',
            'objectives' => [
                'débattre de questions morales avec rigueur et respect',
                'exposer des positions abstraites et les illustrer',
                'faire la synthèse de points de vue opposés',
            ],
            'vocabulary' => [
                'die Ethik' => 'l\'éthique',
                'die Moral' => 'la morale',
                'das Gewissen' => 'la conscience (morale)',
                'die Verantwortung' => 'la responsabilité',
                'die Freiheit' => 'la liberté',
                'die Gerechtigkeit' => 'la justice',
                'die Menschenwürde' => 'la dignité humaine',
                'das Dilemma' => 'le dilemme',
                'abwägen' => 'mettre en balance',
                'rechtfertigen' => 'justifier',
                'der Grundsatz' => 'le principe',
                'die Wertvorstellung' => 'le système de valeurs',
                'vertretbar' => 'défendable',
                'fragwürdig' => 'discutable',
                'die Folgen' => 'les conséquences',
                'der Mensch als Zweck' => 'l\'être humain comme fin',
                'der Standpunkt' => 'le point de vue',
            ],
            'grammar' => [
                'Les hypothèses complexes au subjonctif II passé : « Hätte man die Folgen gekannt, wäre man anders vorgegangen. »',
                'Les subordonnées concessives : obgleich, wenngleich, selbst wenn.',
                'Les noms abstraits et leurs prépositions : « die Verantwortung für », « das Recht auf ».',
            ],
            'functions' => [
                'Exposer un dilemme : « Einerseits geht es um Freiheit, andererseits um den Schutz der Schwächsten. »',
                'Nuancer : « Selbst wenn das Ziel richtig ist, rechtfertigt es nicht jedes Mittel. »',
                'Synthétiser : « Gemeinsam ist beiden Positionen, dass … »',
            ],
            'pronunciation' => [
                'Les mots abstraits longs : accent sur la syllabe principale (« GErechtigkeit »).',
                'Ralentir pour les distinctions fines.',
            ],
            'spoken' => [
                '« Das ist eine Gewissensfrage. » : c\'est une question de conscience.',
                '« Darüber kann man streiten. » : ça se discute.',
            ],
            'pitfalls' => [
                '« das Gewissen » (conscience morale) n\'est pas « das Bewusstsein » (conscience, lucidité).',
                '« die Moral » d\'une histoire est sa morale ; « die Stimmung » est le moral, l\'humeur.',
            ],
            'situations' => [
                ['title' => 'Séminaire d\'éthique', 'description' => 'À l\'université de Lomé, vous débattez en allemand de l\'éthique des données personnelles avec des chercheurs germanophones.', 'tags' => ['studies', 'tech']],
                ['title' => 'Comité d\'éthique', 'description' => 'En visioconférence, vous participez à un comité international germanophone sur un projet de santé au Togo.', 'tags' => ['health', 'work', 'tech']],
                ['title' => 'Débat entre amis', 'description' => 'Avec des amis germanophones de passage à Kara, vous discutez de la place de la tradition et de la liberté individuelle.', 'tags' => ['conversation', 'family']],
            ],
        ],

        // 8
        [
            'title' => 'Kultur und Literatur : culture, littérature et langue',
            'objectives' => [
                'présenter et analyser une œuvre (roman, poème, film)',
                'parler de la culture togolaise avec profondeur',
                'comparer des traditions sans hiérarchie',
            ],
            'vocabulary' => [
                'die Literatur' => 'la littérature',
                'der Roman' => 'le roman',
                'das Gedicht' => 'le poème',
                'die Erzählung' => 'le récit',
                'der Erzähler' => 'le narrateur',
                'die Figur' => 'le personnage',
                'das Motiv' => 'le motif',
                'die Handlung' => 'l\'intrigue',
                'die Sprachbilder' => 'les images (style)',
                'die mündliche Überlieferung' => 'la tradition orale',
                'das Sprichwort' => 'le proverbe',
                'der Griot' => 'le griot',
                'das Kulturerbe' => 'le patrimoine culturel',
                'deuten' => 'interpréter',
                'die Deutung' => 'l\'interprétation',
                'sich auseinandersetzen mit' => 'se confronter à',
                'vielschichtig' => 'à plusieurs niveaux',
            ],
            'grammar' => [
                'Le présent de narration et le prétérit littéraire : savoir passer de l\'un à l\'autre.',
                'Le subjonctif I pour rapporter le propos d\'un auteur : « Der Autor meint, Erinnerung sei Widerstand. »',
                'Les participes et appositions du discours critique : « Der Roman, ein Meisterwerk der Erzählkunst, … ».',
            ],
            'functions' => [
                'Présenter une œuvre : « Der Roman erzählt die Geschichte einer Familie über drei Generationen. »',
                'Interpréter : « Das Motiv des Flusses lässt sich als Bild der Zeit deuten. »',
                'Partager un proverbe : « Bei uns sagt man: … Auf Deutsch hieße das ungefähr: … »',
            ],
            'pronunciation' => [
                'Lire un poème à voix haute : respecter le rythme et les pauses de vers.',
                '« vielschichtig » : accent sur « viel ».',
            ],
            'spoken' => [
                '« Das hat mich sehr berührt. » : cela m\'a beaucoup touché.',
                '« Das regt zum Nachdenken an. » : cela fait réfléchir.',
            ],
            'pitfalls' => [
                '« die Figur » est un personnage de roman ; « die Person » une personne réelle.',
                '« der Roman » est un roman ; une histoire d\'amour se dit « die Liebesgeschichte ».',
            ],
            'situations' => [
                ['title' => 'Festival littéraire', 'description' => 'Lors d\'un festival littéraire international, à l\'étranger, vous présentez en allemand un roman d\'un auteur togolais.', 'tags' => ['conversation', 'travel']],
                ['title' => 'Club de lecture', 'description' => 'En visioconférence, vous animez un club de lecture germanophone consacré à la tradition orale et aux proverbes.', 'tags' => ['conversation', 'tech']],
                ['title' => 'Visite culturelle', 'description' => 'Vous guidez des visiteurs germanophones dans un lieu de patrimoine à Lomé et racontez son histoire.', 'tags' => ['travel', 'conversation']],
            ],
        ],

        // 9
        [
            'title' => 'Fachexperte : expert de son domaine',
            'objectives' => [
                'parler de votre domaine avec le vocabulaire exact',
                'débattre d\'égal à égal avec des spécialistes',
                'adapter le niveau technique à l\'interlocuteur',
            ],
            'vocabulary' => [
                'die Fachsprache' => 'la langue de spécialité',
                'der Fachbegriff' => 'le terme technique',
                'das Fachgebiet' => 'le domaine de spécialité',
                'die Expertise' => 'l\'expertise',
                'der Stand der Forschung' => 'l\'état de la recherche',
                'die Methode' => 'la méthode',
                'die Hypothese' => 'l\'hypothèse',
                'die Studie' => 'l\'étude',
                'belegen' => 'prouver',
                'widerlegen' => 'réfuter',
                'die Datenlage' => 'les données disponibles',
                'aussagekräftig' => 'significatif',
                'die Fachtagung' => 'le colloque',
                'der Fachartikel' => 'l\'article spécialisé',
                'die Fachkollegin' => 'la collègue spécialiste',
                'präzisieren' => 'préciser',
                'einordnen' => 'situer, mettre en contexte',
            ],
            'grammar' => [
                'Le passif et les tournures impersonnelles du discours scientifique : « Es konnte gezeigt werden, dass … ».',
                'Les modalités de la certitude : vermutlich, nachweislich, offenbar, angeblich.',
                'Les nominalisations précises : « die Erhebung », « die Auswertung », « die Übertragbarkeit ».',
            ],
            'functions' => [
                'Situer une recherche : « Nach aktuellem Stand der Forschung ist dieser Zusammenhang gut belegt. »',
                'Contester avec rigueur : « Die Datenlage ist hier nicht aussagekräftig genug, um das zu verallgemeinern. »',
                'Vulgariser pour un public mixte : « Vereinfacht gesagt bedeutet das … »',
            ],
            'pronunciation' => [
                'Les termes techniques d\'origine étrangère gardent souvent leur accent : « Hypothese » (accent sur « the »).',
                'Articuler les chiffres et les unités.',
            ],
            'spoken' => [
                '« Das ist nicht mein Spezialgebiet, aber … » : ce n\'est pas ma spécialité, mais…',
                '« Da muss ich etwas ausholen. » : il faut que je reprenne de plus loin.',
            ],
            'pitfalls' => [
                '« nachweislich » (de façon prouvée) n\'est pas « angeblich » (prétendument).',
                '« die Studie » est une étude ; « das Studium » est le cursus universitaire.',
            ],
            'situations' => [
                ['title' => 'Colloque international', 'description' => 'Lors d\'un colloque international, à l\'étranger, vous présentez en allemand vos travaux d\'ingénieur sur l\'énergie solaire au Togo.', 'tags' => ['work', 'studies', 'travel']],
                ['title' => 'Échange entre spécialistes', 'description' => 'En visioconférence, vous discutez d\'égal à égal avec une médecin germanophone d\'une étude menée à Kara.', 'tags' => ['health', 'tech', 'work']],
                ['title' => 'Conseil technique', 'description' => 'Vous conseillez une entreprise germanophone qui s\'installe près du port autonome de Lomé sur les contraintes logistiques.', 'tags' => ['business', 'transport']],
            ],
        ],

        // 10
        [
            'title' => 'Diplomatie : diplomatie et relations internationales',
            'objectives' => [
                's\'exprimer avec la retenue et la précision du langage diplomatique',
                'formuler un désaccord sans rompre le dialogue',
                'rédiger et présenter une déclaration commune',
            ],
            'vocabulary' => [
                'die Diplomatie' => 'la diplomatie',
                'diplomatisch' => 'diplomatique',
                'die Zusammenarbeit' => 'la coopération',
                'die Partnerschaft' => 'le partenariat',
                'das Abkommen' => 'l\'accord',
                'die Verhandlungsrunde' => 'le cycle de négociations',
                'die gemeinsame Erklärung' => 'la déclaration commune',
                'Besorgnis äußern' => 'exprimer sa préoccupation',
                'begrüßen' => 'saluer (une décision)',
                'bedauern' => 'regretter',
                'zurückhaltend' => 'réservé',
                'der Gesprächsfaden' => 'le fil du dialogue',
                'die Delegation' => 'la délégation',
                'das Protokoll' => 'le protocole',
                'die Gegenseitigkeit' => 'la réciprocité',
                'im Dialog bleiben' => 'rester en dialogue',
                'konstruktiv' => 'constructif',
            ],
            'grammar' => [
                'Les formules atténuées au subjonctif II : « Wir würden es begrüßen, wenn … », « Es wäre wünschenswert, … ».',
                'Le passif et le style impersonnel : « Es wurde vereinbart, … ».',
                'Les adverbes de nuance : durchaus, weitgehend, grundsätzlich, gleichwohl.',
            ],
            'functions' => [
                'Saluer : « Wir begrüßen ausdrücklich die Bereitschaft zum Dialog. »',
                'Exprimer un désaccord poli : « Wir teilen diese Einschätzung nur teilweise. »',
                'Conclure une déclaration : « Beide Seiten bekräftigen ihren Willen zur weiteren Zusammenarbeit. »',
            ],
            'pronunciation' => [
                'Ton calme, rythme régulier, aucune insistance agressive.',
                '« Gegenseitigkeit » : accent sur « Ge ».',
            ],
            'spoken' => [
                '« Das nehmen wir zur Kenntnis. » : nous en prenons acte.',
                '« Wir sind offen für Gespräche. » : nous sommes ouverts au dialogue.',
            ],
            'pitfalls' => [
                '« grundsätzlich » peut signifier « en principe, mais… » : c\'est souvent une réserve.',
                '« zur Kenntnis nehmen » veut dire prendre acte, pas approuver.',
            ],
            'situations' => [
                ['title' => 'Accueil d\'une délégation', 'description' => 'Vous accueillez à Lomé une délégation germanophone d\'une organisation internationale et présentez la coopération en cours.', 'tags' => ['work', 'admin']],
                ['title' => 'Déclaration commune', 'description' => 'En visioconférence, vous mettez au point avec des partenaires germanophones une déclaration commune sur un projet éducatif au Togo.', 'tags' => ['work', 'education', 'tech']],
                ['title' => 'Réunion tendue', 'description' => 'Lors d\'une réunion internationale, à l\'étranger, vous exprimez avec tact le désaccord de votre organisation.', 'tags' => ['work', 'travel']],
            ],
        ],

        // 11
        [
            'title' => 'Sprachmittlung : reformuler, résumer et servir d\'intermédiaire',
            'objectives' => [
                'résumer fidèlement un texte ou un échange long',
                'servir d\'intermédiaire entre un francophone et un germanophone',
                'reformuler sans trahir le sens ni le ton',
            ],
            'vocabulary' => [
                'die Sprachmittlung' => 'la médiation linguistique',
                'dolmetschen' => 'interpréter (oral)',
                'übersetzen' => 'traduire (écrit)',
                'zusammenfassen' => 'résumer',
                'wiedergeben' => 'restituer',
                'sinngemäß' => 'selon le sens',
                'wörtlich' => 'mot à mot',
                'die Kernaussage' => 'l\'idée principale',
                'weglassen' => 'omettre',
                'ergänzen' => 'compléter',
                'nachfragen' => 'demander une précision',
                'der Zusammenhang' => 'le contexte',
                'missverständlich' => 'ambigu',
                'die Nuance' => 'la nuance',
                'der Tonfall' => 'le ton',
                'vermitteln' => 'transmettre, servir d\'intermédiaire',
                'neutral' => 'neutre',
            ],
            'grammar' => [
                'Le discours indirect complet : subjonctif I, et subjonctif II quand le I ressemble à l\'indicatif (« sie hätten »).',
                'Les verbes introducteurs variés : erklären, betonen, einräumen, bemängeln, vorschlagen.',
                'Les marqueurs de résumé : im Wesentlichen, kurz zusammengefasst, insgesamt.',
            ],
            'functions' => [
                'Restituer : « Herr Koffi sagt, er sei grundsätzlich einverstanden, brauche aber mehr Zeit. »',
                'Résumer : « Im Wesentlichen geht es um drei Punkte: … »',
                'Vérifier : « Habe ich Sie richtig verstanden, dass … ? »',
            ],
            'pronunciation' => [
                'Garder une voix neutre en interprétant : ce sont les mots de l\'autre.',
                '« sinngemäß » : accent sur « sinn ».',
            ],
            'spoken' => [
                '« Er meint damit, dass … » : il veut dire par là que…',
                '« Sinngemäß sagt sie: … » : en substance, elle dit : …',
            ],
            'pitfalls' => [
                '« dolmetschen » est oral, « übersetzen » est écrit : ne pas les confondre.',
                'Restituer « ich » de l\'orateur par « er » ou « sie » en discours indirect, jamais « ich ».',
            ],
            'situations' => [
                ['title' => 'Réunion bilingue', 'description' => 'Lors d\'une réunion à Lomé entre un commerçant francophone et un acheteur germanophone, vous servez d\'intermédiaire.', 'tags' => ['business', 'market']],
                ['title' => 'Résumé d\'un rapport', 'description' => 'Vous résumez oralement en allemand un long rapport en français pour un partenaire germanophone en visioconférence.', 'tags' => ['work', 'tech']],
                ['title' => 'Rendez-vous médical', 'description' => 'À l\'hôpital de Kara, vous aidez un patient germanophone à comprendre ce que lui explique le médecin.', 'tags' => ['health']],
            ],
        ],

        // 12
        [
            'title' => 'Inspirierend führen : leadership inspirant et récit',
            'objectives' => [
                'raconter une histoire qui porte un message',
                'inspirer une équipe ou un public vers un but commun',
                'relier valeurs, vision et actions concrètes',
            ],
            'vocabulary' => [
                'die Vision' => 'la vision',
                'die Werte' => 'les valeurs',
                'inspirieren' => 'inspirer',
                'begeistern' => 'enthousiasmer',
                'die Geschichte erzählen' => 'raconter une histoire',
                'der Wendepunkt' => 'le tournant',
                'die Herausforderung meistern' => 'relever le défi',
                'der Rückschlag' => 'le revers',
                'die Ausdauer' => 'l\'endurance, la persévérance',
                'das Vorbild' => 'le modèle',
                'Mut machen' => 'donner du courage',
                'der Zusammenhalt' => 'la cohésion',
                'gemeinsam gestalten' => 'construire ensemble',
                'die Zukunft' => 'l\'avenir',
                'überzeugt sein von' => 'être convaincu de',
                'die Sinnfrage' => 'la question du sens',
                'nachhaltig wirken' => 'avoir un effet durable',
            ],
            'grammar' => [
                'Le prétérit du récit et le présent pour rendre une scène vivante.',
                'Les subordonnées temporelles : als, nachdem, bevor, sobald, solange.',
                'Les structures d\'emphase pour la chute : « Was ich damals gelernt habe, ist Folgendes: … »',
            ],
            'functions' => [
                'Ouvrir par une histoire : « Als ich zum ersten Mal vor einer Klasse stand, zitterten meine Hände. »',
                'Relier au message : « Genau diese Erfahrung hat mir gezeigt, warum Ausdauer zählt. »',
                'Appeler à agir : « Ich lade Sie ein, diesen Weg gemeinsam mit uns zu gehen. »',
            ],
            'pronunciation' => [
                'Varier le tempo : plus lent pour le tournant, plus vif pour l\'élan final.',
                '« begeistern » : accent sur « geis ».',
            ],
            'spoken' => [
                '« Das hat mich geprägt. » : cela m\'a marqué.',
                '« Gemeinsam schaffen wir das. » : ensemble, nous y arriverons.',
            ],
            'pitfalls' => [
                '« das Vorbild » est un modèle à suivre ; « das Modell » est une maquette ou un modèle technique.',
                '« begeistert » veut dire enthousiaste, pas « inspiré » au sens artistique (« inspiriert »).',
            ],
            'situations' => [
                ['title' => 'Lancement de projet', 'description' => 'Vous lancez à Lomé un grand projet avec une équipe mixte et inspirez vos collègues germanophones par votre histoire.', 'tags' => ['work']],
                ['title' => 'Discours de fin d\'année', 'description' => 'Vous prononcez le discours de fin d\'année d\'une école de Kpalimé devant des partenaires germanophones.', 'tags' => ['education', 'work']],
                ['title' => 'Témoignage international', 'description' => 'Lors d\'une conférence internationale en visioconférence, vous racontez en allemand le parcours de votre entreprise togolaise.', 'tags' => ['business', 'tech']],
            ],
        ],

    ],

];
