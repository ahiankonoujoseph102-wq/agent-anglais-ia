<?php

/*
| Programme officiel d'ALLEMAND — niveau B2 (intermédiaire avancé). Notes en français ; phrases allemandes entre « ».
| Aligné sur les descripteurs B2 du CECRL : discussions spontanées et argumentées, sujets abstraits,
| langue professionnelle, nuances et précision.
*/

return [

    'title' => 'B2 — Intermédiaire avancé : argumenter et nuancer',

    'units' => [

        // 1
        [
            'title' => 'Débattre d\'un sujet de société',
            'objectives' => ['défendre une position de façon structurée', 'réfuter un argument avec diplomatie', 'utiliser des connecteurs logiques variés'],
            'vocabulary' => ['die These' => 'la thèse', 'die Behauptung' => 'l\'affirmation', 'begründen' => 'justifier', 'widerlegen' => 'réfuter', 'der Standpunkt' => 'le point de vue', 'die Folge' => 'la conséquence', 'die Ursache' => 'la cause', 'beeinflussen' => 'influencer', 'zweifellos' => 'sans aucun doute', 'hingegen' => 'en revanche', 'folglich' => 'par conséquent', 'sofern' => 'à condition que', 'abwägen' => 'peser (le pour et le contre)', 'berücksichtigen' => 'prendre en compte', 'die Debatte' => 'le débat', 'umstritten' => 'controversé'],
            'grammar' => ['Les connecteurs à deux éléments : zwar … aber, sowohl … als auch, weder … noch, entweder … oder.', 'Les participes adjectivés : « die steigenden Preise », « das gelöste Problem ».'],
            'functions' => ['Réfuter : « Das mag zwar stimmen, aber man darf nicht vergessen, dass … »', 'Conclure : « Alles in allem bin ich der Meinung, dass … »'],
            'pronunciation' => ['L\'accent de phrase sur le mot nouveau ou contrasté : « Das ist nicht das PROBLEM, sondern die LÖSUNG. »'],
            'spoken' => ['« Da muss ich dir widersprechen. » : je dois te contredire (ferme mais poli).'],
            'pitfalls' => ['« sondern » (mais plutôt) après une négation, « aber » ailleurs : « nicht teuer, sondern billig ».'],
            'situations' => [
                ['title' => 'Débat sur les réseaux sociaux', 'description' => 'Dans une table ronde, défendez votre position : les réseaux sociaux font-ils plus de bien que de mal ?', 'tags' => ['conversation', 'tech']],
                ['title' => 'Conseil de quartier', 'description' => 'Au conseil de quartier, on discute d\'une nouvelle route. Pesez le pour et le contre devant les habitants.', 'tags' => ['admin', 'conversation']],
                ['title' => 'Séminaire universitaire', 'description' => 'Au séminaire, présentez et défendez une thèse sur l\'immigration de travailleurs qualifiés.', 'tags' => ['studies', 'education']],
            ],
        ],

        // 2
        [
            'title' => 'Le monde du travail qui change',
            'objectives' => ['parler des évolutions du travail (numérique, télétravail)', 'exprimer des hypothèses sur l\'avenir', 'décrire des compétences recherchées'],
            'vocabulary' => ['die Digitalisierung' => 'la numérisation', 'die künstliche Intelligenz' => 'l\'intelligence artificielle', 'ersetzen' => 'remplacer', 'der Fachkräftemangel' => 'la pénurie de main-d\'œuvre qualifiée', 'flexibel' => 'flexible', 'die Work-Life-Balance' => 'l\'équilibre vie pro / vie perso', 'die Arbeitsbedingungen' => 'les conditions de travail', 'die Kompetenz' => 'la compétence', 'lebenslanges Lernen' => 'la formation tout au long de la vie', 'die Branche' => 'le secteur', 'der Wandel' => 'le changement', 'voraussichtlich' => 'probablement', 'sich anpassen' => 's\'adapter', 'befristet' => 'à durée déterminée', 'unbefristet' => 'à durée indéterminée', 'die Gewerkschaft' => 'le syndicat'],
            'grammar' => ['Le futur II pour une supposition : « Bis 2030 werden viele Berufe sich verändert haben. »', 'Les verbes de modalité pour la probabilité : « Das dürfte stimmen. », « Er muss krank sein. »'],
            'functions' => ['Faire une hypothèse : « Es ist gut möglich, dass Maschinen einfache Aufgaben übernehmen. »', 'Nuancer : « Das trifft nicht auf alle Branchen zu. »'],
            'pronunciation' => ['Les mots longs : découper en éléments pour bien les dire : « Fach-kräfte-mangel ».'],
            'spoken' => ['« Das ist Zukunftsmusik. » : c\'est encore pour un futur lointain.'],
            'pitfalls' => ['« eventuell » veut dire « peut-être », pas « finalement » (= « schließlich »).'],
            'situations' => [
                ['title' => 'Discussion entre collègues', 'description' => 'Votre entreprise introduit de nouveaux outils numériques. Discutez des conséquences pour votre métier.', 'tags' => ['work', 'tech']],
                ['title' => 'Conférence étudiante', 'description' => 'Présentez à des étudiants les compétences qui seront importantes dans dix ans.', 'tags' => ['studies', 'education', 'tech']],
                ['title' => 'Négocier ses conditions', 'description' => 'On vous propose un contrat à durée déterminée. Négociez télétravail, salaire et formation.', 'tags' => ['work', 'business']],
            ],
        ],

        // 3
        [
            'title' => 'Présenter et convaincre en public',
            'objectives' => ['faire une présentation claire de cinq minutes', 'commenter un graphique', 'répondre aux questions du public'],
            'vocabulary' => ['der Vortrag' => 'l\'exposé', 'die Grafik' => 'le graphique', 'der Anteil' => 'la part', 'steigen / sinken' => 'augmenter / baisser', 'deutlich' => 'nettement', 'leicht' => 'légèrement', 'im Vergleich zu' => 'par rapport à', 'die Mehrheit' => 'la majorité', 'die Minderheit' => 'la minorité', 'auf etwas hinweisen' => 'attirer l\'attention sur', 'veranschaulichen' => 'illustrer', 'das Fazit' => 'la conclusion', 'die Zuhörer' => 'le public', 'überleiten' => 'faire la transition', 'betonen' => 'souligner', 'die Quelle' => 'la source'],
            'grammar' => ['Les prépositions de valeurs chiffrées : um 5 % steigen (de), auf 20 % steigen (à), von … auf …', 'Le style nominal des présentations : « die Zunahme der Kosten » au lieu de « die Kosten nehmen zu ».'],
            'functions' => ['Commenter : « Die Grafik zeigt, dass der Anteil der Studierenden deutlich gestiegen ist. »', 'Gérer une question : « Gute Frage. Darauf komme ich gleich zurück. »'],
            'pronunciation' => ['Les nombres et pourcentages : « zwanzig Prozent », « drei Komma fünf » (virgule = Komma).'],
            'spoken' => ['« Kommen wir nun zum nächsten Punkt. » : passons au point suivant.'],
            'pitfalls' => ['« um » indique l\'écart (« um 5 % gestiegen »), « auf » le résultat (« auf 25 % gestiegen ») : ne les confondez pas.'],
            'situations' => [
                ['title' => 'Résultats trimestriels', 'description' => 'Présentez à votre équipe les chiffres de ventes du trimestre à partir d\'un graphique.', 'tags' => ['work', 'business']],
                ['title' => 'Exposé à l\'université', 'description' => 'Faites un exposé de cinq minutes sur un sujet de votre domaine d\'études et répondez aux questions.', 'tags' => ['studies', 'education']],
                ['title' => 'Présenter son entreprise', 'description' => 'Lors d\'un salon, présentez l\'activité de votre entreprise à des partenaires potentiels.', 'tags' => ['business', 'work']],
            ],
        ],

        // 4
        [
            'title' => 'Médias et information',
            'objectives' => ['résumer une information lue ou entendue', 'distinguer faits et opinions', 'rapporter les paroles d\'autrui'],
            'vocabulary' => ['die Nachrichten' => 'les informations', 'die Zeitung' => 'le journal', 'der Artikel' => 'l\'article', 'die Schlagzeile' => 'le gros titre', 'berichten' => 'rapporter', 'die Quelle' => 'la source', 'die Falschmeldung' => 'la fausse information', 'zuverlässig' => 'fiable', 'der Journalist' => 'le journaliste', 'die Pressefreiheit' => 'la liberté de la presse', 'überprüfen' => 'vérifier', 'laut' => 'selon', 'angeblich' => 'prétendument', 'die Umfrage' => 'le sondage', 'veröffentlichen' => 'publier', 'die Meinungsbildung' => 'la formation de l\'opinion'],
            'grammar' => ['Le discours indirect au Konjunktiv I : « Der Minister sagte, er sei zufrieden. »', 'Les prépositions laut, zufolge, nach (« laut einer Studie »).'],
            'functions' => ['Résumer : « In dem Artikel geht es um … Der Autor vertritt die Meinung, dass … »', 'Prendre de la distance : « Angeblich soll der Preis steigen, aber das ist nicht bestätigt. »'],
            'pronunciation' => ['Le Konjunktiv I « sei », « habe » : bien prononcer le « e » final.'],
            'spoken' => ['À l\'oral, le discours indirect se fait souvent avec « dass » + indicatif : « Er hat gesagt, dass er kommt. »'],
            'pitfalls' => ['« aktuell » veut dire « actuel, d\'actualité », pas « en fait » (= « eigentlich »).'],
            'situations' => [
                ['title' => 'Revue de presse', 'description' => 'Résumez à vos collègues un article important de la semaine et dites ce que vous en pensez.', 'tags' => ['work', 'conversation']],
                ['title' => 'Une rumeur en ligne', 'description' => 'Un ami partage une information douteuse. Discutez de la manière de vérifier la source.', 'tags' => ['tech', 'conversation']],
                ['title' => 'Interview pour la radio', 'description' => 'Une radio locale vous interroge sur un événement de votre quartier. Rapportez ce que vous avez vu et entendu.', 'tags' => ['conversation']],
            ],
        ],

        // 5
        [
            'title' => 'Environnement et développement durable',
            'objectives' => ['parler des enjeux écologiques avec précision', 'proposer des mesures', 'exprimer une condition et une conséquence'],
            'vocabulary' => ['der Klimawandel' => 'le changement climatique', 'die Erderwärmung' => 'le réchauffement planétaire', 'die erneuerbaren Energien' => 'les énergies renouvelables', 'der CO2-Ausstoß' => 'les émissions de CO2', 'nachhaltig' => 'durable', 'der Verbrauch' => 'la consommation', 'verschwenden' => 'gaspiller', 'die Maßnahme' => 'la mesure', 'die Dürre' => 'la sécheresse', 'die Überschwemmung' => 'l\'inondation', 'verringern' => 'réduire', 'fördern' => 'encourager', 'das Verbot' => 'l\'interdiction', 'der Verzicht' => 'le renoncement', 'die Verantwortung tragen' => 'porter la responsabilité', 'umweltfreundlich' => 'écologique'],
            'grammar' => ['Les subordonnées conditionnelles sans « wenn » : « Würde jeder weniger fliegen, ginge der Ausstoß zurück. »', 'Le passif avec agent : « Die Maßnahmen werden von der Regierung beschlossen. »'],
            'functions' => ['Proposer : « Man sollte den öffentlichen Verkehr stärker fördern. »', 'Avertir : « Wenn nichts geschieht, werden die Folgen schwerwiegend sein. »'],
            'pronunciation' => ['Les groupes de consonnes : « Ausstoß », « Verbrauch » : articuler sans ajouter de voyelle.'],
            'spoken' => ['« Jeder kann seinen Beitrag leisten. » : chacun peut apporter sa contribution.'],
            'pitfalls' => ['« die Umwelt » (l\'environnement) ne prend pas d\'article indéfini et pas de pluriel courant.'],
            'situations' => [
                ['title' => 'Projet écologique au travail', 'description' => 'Proposez à votre direction trois mesures concrètes pour rendre l\'entreprise plus durable.', 'tags' => ['work', 'business']],
                ['title' => 'Le climat chez moi', 'description' => 'Expliquez à un public germanophone comment le changement climatique touche votre région d\'origine.', 'tags' => ['conversation', 'education']],
                ['title' => 'Association de quartier', 'description' => 'Dans une association, débattez : faut-il interdire les voitures au centre-ville ?', 'tags' => ['conversation', 'transport']],
            ],
        ],

        // 6
        [
            'title' => 'Négocier et trouver un compromis',
            'objectives' => ['mener une négociation simple', 'faire une concession', 'conclure un accord clair'],
            'vocabulary' => ['verhandeln' => 'négocier', 'das Angebot' => 'l\'offre', 'das Gegenangebot' => 'la contre-proposition', 'der Kompromiss' => 'le compromis', 'entgegenkommen' => 'faire un pas vers', 'die Bedingung' => 'la condition', 'der Rabatt' => 'la remise', 'die Frist' => 'le délai', 'vereinbaren' => 'convenir', 'die Vereinbarung' => 'l\'accord', 'ablehnen' => 'refuser', 'akzeptieren' => 'accepter', 'unter der Voraussetzung' => 'à condition que', 'im Gegenzug' => 'en contrepartie', 'verbindlich' => 'contraignant', 'die Einigung' => 'l\'entente'],
            'grammar' => ['Le Konjunktiv II pour les propositions prudentes : « Wir könnten Ihnen 5 % Rabatt anbieten, wenn … »', 'falls / sofern / vorausgesetzt, dass (conditions).'],
            'functions' => ['Proposer : « Wie wäre es, wenn wir uns in der Mitte treffen? »', 'Conclure : « Dann halten wir fest: Lieferung bis zum 15., Zahlung in 30 Tagen. »'],
            'pronunciation' => ['Ton calme et posé : baisser l\'intonation en fin de proposition pour paraître sûr de soi.'],
            'spoken' => ['« Da kommen wir Ihnen gern entgegen. » : nous faisons volontiers un geste.'],
            'pitfalls' => ['« Das wäre eventuell möglich » n\'est pas un oui : « eventuell » veut dire « peut-être » ; demandez une confirmation claire (« Können Sie mir das verbindlich bestätigen? »).'],
            'situations' => [
                ['title' => 'Négocier avec un fournisseur', 'description' => 'Négociez le prix et le délai de livraison d\'une commande importante avec un fournisseur.', 'tags' => ['business', 'work']],
                ['title' => 'Partager les tâches en colocation', 'description' => 'En colocation, mettez-vous d\'accord sur le ménage et les dépenses communes.', 'tags' => ['family', 'conversation']],
                ['title' => 'Demander une augmentation', 'description' => 'Préparez et menez un entretien avec votre responsable pour demander une augmentation.', 'tags' => ['work']],
            ],
        ],

        // 7
        [
            'title' => 'Éducation et systèmes scolaires',
            'objectives' => ['comparer deux systèmes éducatifs', 'parler de vos études et de votre spécialité', 'discuter de l\'égalité des chances'],
            'vocabulary' => ['das Schulsystem' => 'le système scolaire', 'die Grundschule' => 'l\'école primaire', 'das Gymnasium' => 'le lycée (filière générale)', 'die Berufsschule' => 'l\'école professionnelle', 'das duale System' => 'la formation en alternance', 'das Studium' => 'les études supérieures', 'das Fach' => 'la matière', 'der Abschluss' => 'le diplôme (de fin)', 'die Anerkennung' => 'la reconnaissance', 'die Chancengleichheit' => 'l\'égalité des chances', 'die Studiengebühren' => 'les frais de scolarité', 'das Stipendium' => 'la bourse', 'der Studiengang' => 'la filière', 'die Vorlesung' => 'le cours magistral', 'das Praktikum' => 'le stage', 'sich einschreiben' => 's\'inscrire'],
            'grammar' => ['Les relatives avec préposition : « das Fach, für das ich mich interessiere ».', 'Les comparaisons avec « im Gegensatz zu » et « während ».'],
            'functions' => ['Comparer : « Im Gegensatz zu meinem Land gibt es hier eine duale Ausbildung. »', 'Présenter ses études : « Ich habe Informatik studiert, mit dem Schwerpunkt Netzwerke. »'],
            'pronunciation' => ['« Gymnasium » se dit [gumnâzioum] : le « y » allemand = « ü ».'],
            'spoken' => ['« Ich bin im dritten Semester. » : je suis en troisième semestre.'],
            'pitfalls' => ['« das Gymnasium » est un lycée, pas une salle de sport (= « das Fitnessstudio »).'],
            'situations' => [
                ['title' => 'Faire reconnaître un diplôme', 'description' => 'À l\'office de reconnaissance, expliquez votre parcours et votre diplôme pour obtenir une équivalence.', 'tags' => ['admin', 'studies']],
                ['title' => 'Réunion de parents', 'description' => 'À l\'école de votre enfant, discutez avec l\'enseignant de son orientation.', 'tags' => ['family', 'education']],
                ['title' => 'Comparer deux systèmes', 'description' => 'Dans un séminaire, comparez le système scolaire de votre pays et celui de l\'Allemagne.', 'tags' => ['studies', 'education']],
            ],
        ],

        // 8
        [
            'title' => 'Relations et émotions',
            'objectives' => ['exprimer des sentiments nuancés', 'réagir avec empathie', 'parler d\'un conflit et de sa résolution'],
            'vocabulary' => ['das Gefühl' => 'le sentiment', 'enttäuscht' => 'déçu', 'erleichtert' => 'soulagé', 'eifersüchtig' => 'jaloux', 'verletzt' => 'blessé', 'dankbar' => 'reconnaissant', 'das Vertrauen' => 'la confiance', 'der Streit' => 'la dispute', 'sich versöhnen' => 'se réconcilier', 'verzeihen' => 'pardonner', 'das Missverständnis' => 'le malentendu', 'die Unterstützung' => 'le soutien', 'Verständnis haben für' => 'comprendre (avoir de la compréhension pour)', 'sich Sorgen machen' => 's\'inquiéter', 'trösten' => 'consoler', 'die Freundschaft' => 'l\'amitié'],
            'grammar' => ['Les verbes pronominaux avec préposition : sich ärgern über, sich freuen über / auf, sich kümmern um.', 'Les pronoms réfléchis au datif : « Das kann ich mir vorstellen. »'],
            'functions' => ['Montrer de l\'empathie : « Das tut mir wirklich leid. Ich kann gut verstehen, dass du enttäuscht bist. »', 'Proposer une réconciliation : « Lass uns noch einmal in Ruhe darüber reden. »'],
            'pronunciation' => ['Intonation douce et descendante pour consoler ; éviter l\'intonation sèche.'],
            'spoken' => ['« Kopf hoch! » : courage ! (relève la tête).'],
            'pitfalls' => ['« sich freuen auf » (attendre avec joie, futur) ≠ « sich freuen über » (se réjouir de, présent / passé).'],
            'situations' => [
                ['title' => 'Un ami déçu', 'description' => 'Un ami n\'a pas obtenu le poste qu\'il espérait. Consolez-le et encouragez-le.', 'tags' => ['conversation', 'family']],
                ['title' => 'Malentendu entre collègues', 'description' => 'Un malentendu a créé une tension avec une collègue. Parlez-lui pour clarifier la situation.', 'tags' => ['work', 'conversation']],
                ['title' => 'Parler de ses émotions', 'description' => 'Dans un groupe de parole, racontez un moment où vous vous êtes senti(e) seul(e) dans un nouveau pays.', 'tags' => ['conversation', 'health']],
            ],
        ],

        // 9
        [
            'title' => 'Santé publique et système de soins',
            'objectives' => ['discuter du système de santé', 'parler de prévention', 'comprendre et expliquer des informations médicales'],
            'vocabulary' => ['das Gesundheitswesen' => 'le système de santé', 'die Vorsorge' => 'la prévention', 'die Impfung' => 'la vaccination', 'die Krankenversicherung' => 'l\'assurance maladie', 'gesetzlich / privat versichert' => 'assuré au régime public / privé', 'die Pflege' => 'les soins, l\'aide aux personnes', 'das Pflegepersonal' => 'le personnel soignant', 'die Wartezeit' => 'le temps d\'attente', 'die Behandlung' => 'le traitement', 'die Diagnose' => 'le diagnostic', 'chronisch' => 'chronique', 'der Hausarzt' => 'le médecin traitant', 'die Lebenserwartung' => 'l\'espérance de vie', 'die Ernährungsweise' => 'le mode d\'alimentation', 'die Sucht' => 'la dépendance', 'vorbeugen' => 'prévenir'],
            'grammar' => ['Les participes I et II comme adjectifs dans le style médical : « der behandelnde Arzt », « die verschriebenen Medikamente ».', 'Les nominalisations : « die Behandlung von …, die Einnahme des Medikaments ».'],
            'functions' => ['Comparer : « Bei uns muss man oft lange warten, hier hingegen braucht man einen Termin. »', 'Expliquer : « Vorbeugen ist besser als heilen. »'],
            'pronunciation' => ['Les mots savants : accent sur la syllabe d\'origine : « DiaGNOse », « chRONisch » (ch = [k]).'],
            'spoken' => ['« Ich bin gesetzlich versichert. » : réponse habituelle à l\'accueil d\'un cabinet.'],
            'pitfalls' => ['« Die Pflege » désigne les soins infirmiers et l\'aide aux personnes, pas la « médecine » en général.'],
            'situations' => [
                ['title' => 'Formation d\'aide-soignant', 'description' => 'En formation, expliquez à un patient âgé un traitement simple et rassurez-le.', 'tags' => ['health', 'work']],
                ['title' => 'Comparer deux systèmes de santé', 'description' => 'Avec des collègues, comparez le système de santé de votre pays à celui de l\'Allemagne.', 'tags' => ['health', 'conversation']],
                ['title' => 'Campagne de prévention', 'description' => 'Votre association prépare une campagne de prévention. Proposez des messages clairs.', 'tags' => ['health', 'education']],
            ],
        ],

        // 10
        [
            'title' => 'Économie et consommation',
            'objectives' => ['parler d\'argent, de budget et de prix', 'expliquer un phénomène économique simple', 'conseiller sur une décision financière'],
            'vocabulary' => ['die Wirtschaft' => 'l\'économie', 'die Inflation' => 'l\'inflation', 'die Preise steigen' => 'les prix augmentent', 'das Einkommen' => 'le revenu', 'die Ausgaben' => 'les dépenses', 'sparen' => 'épargner', 'der Kredit' => 'le crédit', 'die Schulden' => 'les dettes', 'die Zinsen' => 'les intérêts', 'überweisen' => 'virer (argent)', 'die Steuer' => 'l\'impôt', 'das Unternehmen' => 'l\'entreprise', 'gründen' => 'créer, fonder', 'der Gewinn' => 'le bénéfice', 'der Verlust' => 'la perte', 'sich leisten' => 's\'offrir, se permettre'],
            'grammar' => ['Les subordonnées de conséquence : so … dass, sodass (« Die Preise sind so gestiegen, dass viele weniger kaufen. »).', 'Les prépositions de cause au génitif : aufgrund, infolge.'],
            'functions' => ['Expliquer : « Aufgrund der Inflation können sich viele Familien weniger leisten. »', 'Conseiller : « An deiner Stelle würde ich zuerst die Schulden zurückzahlen. »'],
            'pronunciation' => ['« Zinsen » : le « z » initial = [ts], le « s » entre voyelles = [z] : [tsinzen].'],
            'spoken' => ['« Das kann ich mir nicht leisten. » : je ne peux pas me le permettre.'],
            'pitfalls' => ['« die Ausgaben » (les dépenses) ≠ « die Ausgabe » (l\'édition, la distribution).'],
            'situations' => [
                ['title' => 'Créer une petite entreprise', 'description' => 'À la chambre de commerce, présentez votre projet d\'entreprise et posez des questions sur le financement.', 'tags' => ['business', 'admin']],
                ['title' => 'Budget du foyer', 'description' => 'Avec votre partenaire, faites le point sur le budget du mois et décidez où économiser.', 'tags' => ['family', 'conversation']],
                ['title' => 'Envoyer de l\'argent à la famille', 'description' => 'À la banque, comparez les moyens d\'envoyer de l\'argent à l\'étranger et leurs frais.', 'tags' => ['admin', 'family', 'business']],
            ],
        ],

        // 11
        [
            'title' => 'Allemand familier et registres',
            'objectives' => ['comprendre l\'allemand familier courant', 'passer d\'un registre à l\'autre', 'utiliser les particules modales'],
            'vocabulary' => ['doch' => 'mais si, donc (particule)', 'mal' => 'donc, un peu (adoucit)', 'halt / eben' => 'c\'est comme ça', 'ja' => 'bien (évidence)', 'eigentlich' => 'en fait', 'echt' => 'vraiment', 'krass' => 'dingue (jeune)', 'cool' => 'cool', 'Na?' => 'alors ? (salut familier)', 'Na ja' => 'bon, eh bien', 'Quatsch!' => 'n\'importe quoi !', 'Mist!' => 'zut !', 'Keine Ahnung' => 'aucune idée', 'Alles klar' => 'tout est clair, d\'accord', 'quatschen' => 'bavarder', 'die Kumpel' => 'les potes'],
            'grammar' => ['Les particules modales doch, mal, ja, halt : elles donnent le ton (« Komm doch mal vorbei! » = passe donc nous voir !).', 'Les ellipses de l\'oral : « Hab keine Zeit » (sujet et terminaison supprimés).'],
            'functions' => ['Inviter de façon chaleureuse : « Komm doch heute Abend mal vorbei! »', 'Changer de registre : « Könnten Sie mir bitte helfen? » (formel) / « Kannst du mal kurz helfen? » (familier)'],
            'pronunciation' => ['Les contractions de l\'oral : « haben wir » → [hammer], « ist es » → [isses].'],
            'spoken' => ['« Passt schon! » : ça va, pas de problème (très courant dans le sud).'],
            'pitfalls' => ['N\'utilisez pas l\'argot avec un supérieur ou dans une administration : gardez « Sie » et un ton neutre.'],
            'situations' => [
                ['title' => 'Soirée entre amis', 'description' => 'À une soirée, des amis germanophones parlent de façon très familière. Participez à la conversation.', 'tags' => ['conversation']],
                ['title' => 'Du bureau à la pause', 'description' => 'Passez d\'une réunion formelle avec votre directrice à une discussion détendue avec un collègue à la pause.', 'tags' => ['work', 'conversation']],
                ['title' => 'Comprendre une série', 'description' => 'Vous regardez une série allemande. Expliquez à un ami les expressions familières entendues.', 'tags' => ['conversation', 'education']],
            ],
        ],

        // 12
        [
            'title' => 'Préparer l\'examen B2',
            'objectives' => ['présenter et défendre un point de vue en quatre minutes', 'mener une discussion de groupe argumentée', 'gérer le temps et les relances de l\'examinateur'],
            'vocabulary' => ['die Stellungnahme' => 'la prise de position', 'die Diskussion leiten' => 'animer la discussion', 'auf den Punkt bringen' => 'résumer l\'essentiel', 'ergänzen' => 'compléter', 'einwenden' => 'objecter', 'nachfragen' => 'demander des précisions', 'überleiten' => 'faire la transition', 'die Schlussfolgerung' => 'la conclusion', 'das Pro und Contra' => 'le pour et le contre', 'abschweifen' => 'faire une digression', 'zusammenfassend' => 'en résumé', 'aus meiner Sicht' => 'de mon point de vue', 'darüber hinaus' => 'de plus', 'demgegenüber' => 'à l\'inverse', 'ausschlaggebend' => 'décisif', 'nachvollziehbar' => 'compréhensible'],
            'grammar' => ['Révision : Konjunktiv I et II, passif, participes adjectivés.', 'Révision : la place du verbe dans les phrases complexes (deux subordonnées imbriquées).'],
            'functions' => ['Relancer : « Was meinen Sie dazu? »', 'Recadrer : « Um auf unsere Frage zurückzukommen: … »'],
            'pronunciation' => ['Fluidité : relier les mots d\'un même groupe, pause entre les idées.'],
            'spoken' => ['« Das ist ein wichtiger Punkt, den ich noch ergänzen möchte. »'],
            'pitfalls' => ['Ne monopolisez pas la parole : l\'examen B2 évalue aussi votre capacité à laisser parler et à réagir.'],
            'situations' => [
                ['title' => 'Simulation : prise de position', 'description' => 'Présentez votre position sur « Faut-il travailler quatre jours par semaine ? » et défendez-la.', 'tags' => ['exam', 'work']],
                ['title' => 'Simulation : discussion en binôme', 'description' => 'Discutez avec votre partenaire d\'examen des avantages et inconvénients de vivre en ville.', 'tags' => ['exam', 'conversation']],
                ['title' => 'Relances de l\'examinateur', 'description' => 'L\'examinateur vous pose des questions difficiles sur votre présentation. Restez précis et calme.', 'tags' => ['exam']],
            ],
        ],

    ],

];
