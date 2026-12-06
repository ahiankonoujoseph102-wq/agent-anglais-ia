<?php

/*
| Programme officiel d'ALLEMAND — niveau A1 (débutant). Notes en français ; les phrases allemandes
| sont entre « » ; vocabulaire : allemand => français. Contenu original, aligné sur les descripteurs A1
| du CECRL (Goethe-Institut, Start Deutsch 1 : se présenter, besoins concrets, questions simples).
*/

return [

    'title' => 'A1 — Débutant : les premiers pas en allemand',

    'units' => [

        // 1
        [
            'title' => 'Hallo ! Se saluer et se présenter',
            'objectives' => [
                'saluer quelqu\'un selon le moment de la journée',
                'dire votre nom, votre pays et votre ville',
                'demander à quelqu\'un comment il s\'appelle et d\'où il vient',
            ],
            'vocabulary' => [
                'Hallo' => 'bonjour, salut',
                'Guten Morgen' => 'bonjour (le matin)',
                'Guten Tag' => 'bonjour (dans la journée)',
                'Guten Abend' => 'bonsoir',
                'Auf Wiedersehen' => 'au revoir',
                'Tschüss' => 'salut (en partant)',
                'Ich heiße …' => 'je m\'appelle …',
                'der Name' => 'le nom',
                'der Vorname' => 'le prénom',
                'Ich komme aus …' => 'je viens de …',
                'Ich wohne in …' => 'j\'habite à …',
                'das Land' => 'le pays',
                'die Stadt' => 'la ville',
                'Freut mich!' => 'enchanté(e) !',
                'Wie geht es Ihnen?' => 'comment allez-vous ?',
                'Gut, danke.' => 'bien, merci',
                'bitte' => 's\'il vous plaît / je vous en prie',
                'danke' => 'merci',
            ],
            'grammar' => [
                'Le verbe sein au présent : ich bin, du bist, er/sie ist, wir sind, Sie sind (« Ich bin Afi. »).',
                'Les questions avec W : wie, woher, wo (« Wie heißen Sie? », « Woher kommen Sie? », « Wo wohnen Sie? »).',
                'Le verbe toujours en DEUXIÈME position dans la phrase affirmative (« Ich komme aus Togo. »).',
            ],
            'functions' => [
                'Saluer : « Guten Morgen, Frau Müller! »',
                'Se présenter : « Ich heiße Afi. Ich komme aus Togo. Ich wohne in Lomé. »',
                'Demander des nouvelles : « Wie geht es Ihnen? — Gut, danke. Und Ihnen? »',
            ],
            'pronunciation' => [
                'Le « ch » de « ich » se dit en soufflant doucement, langue contre le palais (ni « ik » ni « ich » à la française).',
                'Le « ei » de « heiße » se dit [aï] et le « ß » se dit [s] : « heiße » = [haïsse].',
            ],
            'spoken' => [
                '« Hallo! » et « Tschüss! » s\'emploient partout entre amis ; « Guten Tag » et « Auf Wiedersehen » restent polis.',
            ],
            'pitfalls' => [
                'Ne dites pas « Ich bin aus Togo » pour l\'origine : on dit le plus souvent « Ich komme aus Togo ».',
                '« Sie » (vous de politesse) prend toujours une majuscule à l\'écrit ; « sie » (elle, ils) non.',
            ],
            'situations' => [
                ['title' => 'Premier cours de langue', 'description' => 'Au premier cours d\'allemand de votre centre de formation, l\'enseignant demande à chacun de se présenter. Saluez, dites votre nom, votre pays et votre ville.', 'tags' => ['studies', 'education', 'conversation']],
                ['title' => 'Un voisin dans l\'immeuble', 'description' => 'Vous rencontrez votre nouveau voisin germanophone dans l\'escalier. Saluez-le, présentez-vous et demandez-lui son nom.', 'tags' => ['family', 'conversation']],
                ['title' => 'Accueil d\'un visiteur au bureau', 'description' => 'Un visiteur germanophone arrive à votre bureau. Saluez-le poliment, présentez-vous et demandez d\'où il vient.', 'tags' => ['work', 'conversation']],
            ],
        ],

        // 2
        [
            'title' => 'Chiffres, âge et numéro de téléphone',
            'objectives' => [
                'compter de 0 à 100',
                'dire votre âge et votre numéro de téléphone',
                'épeler votre nom avec l\'alphabet allemand',
            ],
            'vocabulary' => [
                'eins, zwei, drei' => 'un, deux, trois',
                'vier, fünf, sechs' => 'quatre, cinq, six',
                'sieben, acht, neun, zehn' => 'sept, huit, neuf, dix',
                'zwanzig' => 'vingt',
                'hundert' => 'cent',
                'die Zahl' => 'le nombre',
                'das Alter' => 'l\'âge',
                'Jahre alt' => 'ans (âge)',
                'die Telefonnummer' => 'le numéro de téléphone',
                'die Handynummer' => 'le numéro de portable',
                'die Adresse' => 'l\'adresse',
                'die Straße' => 'la rue',
                'die Hausnummer' => 'le numéro de la maison',
                'buchstabieren' => 'épeler',
                'Wie bitte?' => 'pardon ? comment ?',
                'noch einmal' => 'encore une fois',
            ],
            'grammar' => [
                'Les nombres de 21 à 99 se disent à l\'envers : « einundzwanzig » (un-et-vingt = 21).',
                'Le verbe haben (avoir) : ich habe, du hast, er hat ; et l\'âge avec sein : « Ich bin 25 Jahre alt. »',
            ],
            'functions' => [
                'Dire son âge : « Ich bin dreißig Jahre alt. »',
                'Donner un numéro : « Meine Nummer ist null eins fünf sieben … »',
                'Demander de répéter : « Wie bitte? Noch einmal, bitte. »',
            ],
            'pronunciation' => [
                'Le « z » se dit [ts] : « zwei » = [tsvaï], « zehn » = [tsén].',
                'Le « ü » de « fünf » : lèvres arrondies comme pour « ou », mais dites « i » (proche du « u » français).',
            ],
            'spoken' => [
                'Au téléphone, on dit souvent « zwo » au lieu de « zwei » pour ne pas confondre avec « drei ».',
            ],
            'pitfalls' => [
                'Ne dites pas « Ich habe 25 Jahre » (calque du français) : on dit « Ich bin 25 Jahre alt ».',
                'Attention à l\'ordre : 45 = « fünfundvierzig », jamais « vierzigfünf ».',
            ],
            'situations' => [
                ['title' => 'Inscription à la salle de sport', 'description' => 'Vous vous inscrivez dans une salle de sport. L\'employé demande votre nom (à épeler), votre âge et votre numéro de portable.', 'tags' => ['admin', 'phone']],
                ['title' => 'Échange de numéros', 'description' => 'Après un cours, un camarade germanophone veut garder contact. Échangez vos numéros de téléphone et vérifiez-les.', 'tags' => ['studies', 'phone', 'conversation']],
                ['title' => 'À l\'accueil d\'un cabinet médical', 'description' => 'Vous prenez votre premier rendez-vous. La secrétaire vous demande votre adresse, votre date de naissance et votre numéro.', 'tags' => ['health', 'admin']],
            ],
        ],

        // 3
        [
            'title' => 'Ma famille et moi',
            'objectives' => [
                'présenter les membres de votre famille',
                'dire si vous êtes marié(e) et si vous avez des enfants',
                'poser des questions simples sur la famille de quelqu\'un',
            ],
            'vocabulary' => [
                'die Familie' => 'la famille',
                'der Vater' => 'le père',
                'die Mutter' => 'la mère',
                'die Eltern' => 'les parents',
                'der Bruder' => 'le frère',
                'die Schwester' => 'la sœur',
                'die Geschwister' => 'les frères et sœurs',
                'der Sohn' => 'le fils',
                'die Tochter' => 'la fille',
                'das Kind / die Kinder' => 'l\'enfant / les enfants',
                'der Mann' => 'le mari, l\'homme',
                'die Frau' => 'la femme, l\'épouse',
                'verheiratet' => 'marié(e)',
                'ledig' => 'célibataire',
                'die Großeltern' => 'les grands-parents',
                'älter / jünger' => 'plus âgé / plus jeune',
            ],
            'grammar' => [
                'Les articles der, die, das (masculin, féminin, neutre) : apprenez chaque nom AVEC son article.',
                'Les possessifs mein / meine, dein / deine (« mein Bruder », « meine Schwester »).',
                'La négation kein / keine devant un nom (« Ich habe keine Kinder. »).',
            ],
            'functions' => [
                'Présenter sa famille : « Das ist meine Mutter. Sie heißt Ama. »',
                'Parler de ses enfants : « Ich habe zwei Kinder, einen Sohn und eine Tochter. »',
            ],
            'pronunciation' => [
                'Le « v » de « Vater » se dit [f] ; le « w » se dit [v].',
                'Le « er » final de « Vater », « Bruder » se dit comme un « a » léger : [fâta].',
            ],
            'spoken' => [
                '« Mama » et « Papa » sont très courants à l\'oral, même entre adultes.',
            ],
            'pitfalls' => [
                '« das Kind » est neutre : « mein Kind », jamais « meine Kind ».',
                'Ne dites pas « Ich habe nicht Kinder » : devant un nom, on dit « keine Kinder ».',
            ],
            'situations' => [
                ['title' => 'Photos de famille', 'description' => 'Un collègue vous montre des photos de sa famille et vous demande de montrer les vôtres. Présentez chaque personne.', 'tags' => ['family', 'work', 'conversation']],
                ['title' => 'Formulaire de la mairie', 'description' => 'À la mairie, un agent vous pose des questions pour un formulaire : situation de famille, nombre d\'enfants, leur âge.', 'tags' => ['admin', 'family']],
                ['title' => 'Conversation dans le train', 'description' => 'Une dame âgée vous parle dans le train et vous pose des questions sur votre famille. Répondez et posez-lui des questions.', 'tags' => ['travel', 'family', 'conversation']],
            ],
        ],

        // 4
        [
            'title' => 'Mon quotidien et l\'heure',
            'objectives' => [
                'dire l\'heure et parler de vos horaires',
                'raconter une journée habituelle',
                'proposer une heure de rendez-vous',
            ],
            'vocabulary' => [
                'die Uhr' => 'l\'heure, la montre',
                'Wie spät ist es?' => 'quelle heure est-il ?',
                'halb' => 'demi (halb acht = 7 h 30)',
                'Viertel nach / vor' => 'et quart / moins le quart',
                'aufstehen' => 'se lever',
                'frühstücken' => 'prendre le petit-déjeuner',
                'arbeiten' => 'travailler',
                'zu Mittag essen' => 'déjeuner',
                'nach Hause gehen' => 'rentrer à la maison',
                'schlafen' => 'dormir',
                'morgens' => 'le matin',
                'abends' => 'le soir',
                'immer' => 'toujours',
                'oft' => 'souvent',
                'manchmal' => 'parfois',
                'nie' => 'jamais',
            ],
            'grammar' => [
                'Les verbes à particule séparable : « aufstehen » → « Ich stehe um sechs Uhr auf. » (la particule va à la fin).',
                'Le verbe en deuxième position même après un complément de temps : « Morgens trinke ich Tee. » (inversion).',
            ],
            'functions' => [
                'Dire l\'heure : « Es ist halb acht. » (= 7 h 30)',
                'Raconter sa journée : « Um acht Uhr fange ich an zu arbeiten. »',
                'Proposer un rendez-vous : « Treffen wir uns um drei Uhr? »',
            ],
            'pronunciation' => [
                'Le « h » se prononce (on souffle) : « halb », « Hause ».',
                'Le « r » allemand se dit au fond de la gorge, doux ; en fin de mot il devient presque « a » (« Uhr » = [ou-a]).',
            ],
            'spoken' => [
                'À l\'oral, on dit souvent l\'heure sur 12 heures (« um acht ») et sur 24 heures à l\'écrit et dans les annonces.',
            ],
            'pitfalls' => [
                '« halb acht » veut dire 7 h 30 (une demi-heure AVANT huit heures), pas 8 h 30.',
                'Ne gardez pas l\'ordre français « Le matin je bois » → « Morgens ich trinke » ✗ : dites « Morgens trinke ich ».',
            ],
            'situations' => [
                ['title' => 'Rendez-vous avec un collègue', 'description' => 'Un collègue veut préparer une réunion avec vous. Comparez vos horaires de la semaine et fixez une heure.', 'tags' => ['work', 'conversation']],
                ['title' => 'Une journée d\'étudiant', 'description' => 'Pour un échange linguistique, vous racontez une journée normale de cours à un étudiant germanophone.', 'tags' => ['studies', 'conversation']],
                ['title' => 'Horaires d\'un magasin', 'description' => 'Vous appelez un magasin pour connaître ses horaires d\'ouverture et savoir à quelle heure il ferme le samedi.', 'tags' => ['phone', 'market']],
            ],
        ],

        // 5
        [
            'title' => 'Manger et boire : au café et au marché',
            'objectives' => [
                'commander à boire et à manger',
                'demander un prix et payer',
                'dire ce que vous aimez ou n\'aimez pas',
            ],
            'vocabulary' => [
                'das Wasser' => 'l\'eau',
                'der Kaffee' => 'le café',
                'der Tee' => 'le thé',
                'das Brot' => 'le pain',
                'der Reis' => 'le riz',
                'das Obst' => 'les fruits',
                'das Gemüse' => 'les légumes',
                'das Fleisch' => 'la viande',
                'der Fisch' => 'le poisson',
                'Ich möchte …' => 'je voudrais …',
                'Was kostet …?' => 'combien coûte … ?',
                'der Euro' => 'l\'euro',
                'bezahlen' => 'payer',
                'die Rechnung' => 'l\'addition',
                'lecker' => 'délicieux',
                'gern' => 'volontiers (j\'aime …)',
            ],
            'grammar' => [
                'L\'accusatif masculin : « der » devient « den », « ein » devient « einen » (« Ich möchte einen Kaffee. »).',
                '« gern » après le verbe pour dire qu\'on aime faire : « Ich trinke gern Tee. »',
            ],
            'functions' => [
                'Commander : « Ich möchte einen Tee und ein Wasser, bitte. »',
                'Demander le prix : « Was kostet das? — Drei Euro fünfzig. »',
                'Payer : « Die Rechnung, bitte! Zusammen oder getrennt? »',
            ],
            'pronunciation' => [
                'Le « w » de « Wasser » se dit [v] ; « Wasser » = [vassa].',
                'Le « ö » de « möchte » : lèvres arrondies comme pour « o », mais dites « é » (proche de « eu »).',
            ],
            'spoken' => [
                '« Zusammen oder getrennt? » : au restaurant, le serveur demande si vous payez ensemble ou séparément.',
            ],
            'pitfalls' => [
                'Ne dites pas « Ich will einen Kaffee » au café : c\'est très direct ; « Ich möchte » est poli.',
                'Ne dites pas « Ich mag trinken Tee » : on dit « Ich trinke gern Tee ».',
            ],
            'situations' => [
                ['title' => 'Au café de la gare', 'description' => 'Vous attendez votre train. Commandez une boisson et un sandwich, demandez le prix et payez.', 'tags' => ['travel', 'market']],
                ['title' => 'Au marché du samedi', 'description' => 'Au marché, vous achetez des fruits et des légumes. Demandez les prix et la quantité.', 'tags' => ['market', 'conversation']],
                ['title' => 'Déjeuner avec des collègues', 'description' => 'À la cantine, des collègues vous demandent ce que vous aimez manger. Parlez de vos plats préférés.', 'tags' => ['work', 'conversation']],
            ],
        ],

        // 6
        [
            'title' => 'Faire des courses et s\'habiller',
            'objectives' => [
                'demander un article dans un magasin',
                'parler de taille, de couleur et de prix',
                'dire que quelque chose vous plaît ou est trop cher',
            ],
            'vocabulary' => [
                'das Geschäft' => 'le magasin',
                'kaufen' => 'acheter',
                'die Kleidung' => 'les vêtements',
                'das Hemd' => 'la chemise',
                'die Hose' => 'le pantalon',
                'das Kleid' => 'la robe',
                'die Schuhe' => 'les chaussures',
                'die Jacke' => 'la veste',
                'die Größe' => 'la taille',
                'die Farbe' => 'la couleur',
                'rot, blau, grün' => 'rouge, bleu, vert',
                'schwarz, weiß' => 'noir, blanc',
                'teuer' => 'cher',
                'billig / günstig' => 'bon marché',
                'anprobieren' => 'essayer (un vêtement)',
                'gefallen' => 'plaire',
            ],
            'grammar' => [
                'Le pluriel des noms : plusieurs formes à apprendre avec le nom (das Kleid → die Kleider, der Schuh → die Schuhe).',
                '« Das gefällt mir » (ça me plaît) : la chose est le sujet, la personne au datif.',
            ],
            'functions' => [
                'Demander : « Haben Sie diese Jacke in Größe M? »',
                'Essayer : « Kann ich das anprobieren? »',
                'Donner son avis : « Das gefällt mir, aber es ist zu teuer. »',
            ],
            'pronunciation' => [
                'Le « sch » se dit [ch] : « schwarz », « Schuhe ».',
                'Le « e » final se prononce, faible : « Hose » = [hôze], jamais muet comme en français.',
            ],
            'spoken' => [
                '« Ich schaue nur, danke. » : je regarde seulement, merci (au vendeur qui propose son aide).',
            ],
            'pitfalls' => [
                'Ne dites pas « Ich gefalle das » : on dit « Das gefällt mir ».',
                'Le « e » final de « Größe », « Jacke » n\'est jamais muet.',
            ],
            'situations' => [
                ['title' => 'Acheter une veste pour l\'hiver', 'description' => 'Il commence à faire froid. Vous cherchez une veste chaude dans un magasin : taille, couleur, prix.', 'tags' => ['market', 'conversation']],
                ['title' => 'Tenue pour un entretien', 'description' => 'Vous avez un entretien la semaine prochaine. Demandez conseil à un vendeur pour une chemise et un pantalon.', 'tags' => ['work', 'market']],
                ['title' => 'Échanger un article', 'description' => 'Les chaussures achetées hier sont trop petites. Retournez au magasin et demandez une autre taille.', 'tags' => ['market', 'admin']],
            ],
        ],

        // 7
        [
            'title' => 'Mon logement',
            'objectives' => [
                'décrire votre appartement ou votre maison',
                'dire où se trouvent les objets',
                'poser des questions sur un logement à louer',
            ],
            'vocabulary' => [
                'die Wohnung' => 'l\'appartement',
                'das Haus' => 'la maison',
                'das Zimmer' => 'la pièce, la chambre',
                'die Küche' => 'la cuisine',
                'das Bad' => 'la salle de bain',
                'das Schlafzimmer' => 'la chambre à coucher',
                'das Wohnzimmer' => 'le salon',
                'der Balkon' => 'le balcon',
                'die Miete' => 'le loyer',
                'groß / klein' => 'grand / petit',
                'hell / dunkel' => 'clair / sombre',
                'der Tisch' => 'la table',
                'der Stuhl' => 'la chaise',
                'das Bett' => 'le lit',
                'der Schrank' => 'l\'armoire',
                'im ersten Stock' => 'au premier étage',
            ],
            'grammar' => [
                'Les prépositions de lieu avec le datif : in, auf, neben, unter (« Das Bett steht im Zimmer. »).',
                '« Es gibt » + accusatif pour dire ce qu\'il y a : « Es gibt einen Balkon. »',
            ],
            'functions' => [
                'Décrire : « Meine Wohnung hat drei Zimmer und einen Balkon. »',
                'Situer : « Der Schrank steht neben dem Bett. »',
                'Se renseigner : « Wie hoch ist die Miete? »',
            ],
            'pronunciation' => [
                'Le « ü » de « Küche » et le « ch » doux après « ü » : [kuche] avec un « ch » soufflé.',
                'Le « st » en début de mot se dit [cht] : « Stock », « Stuhl ».',
            ],
            'spoken' => [
                '« WG » (Wohngemeinschaft) : colocation, très courant chez les étudiants.',
            ],
            'pitfalls' => [
                'Ne dites pas « Il y a un balcon » → « Es hat einen Balkon » ✗ en allemand standard : dites « Es gibt einen Balkon ».',
                '« das Zimmer » est neutre : « ein Zimmer », « das Zimmer ».',
            ],
            'situations' => [
                ['title' => 'Visite d\'un appartement', 'description' => 'Vous visitez un appartement à louer. Posez des questions sur les pièces, le loyer et la date d\'entrée.', 'tags' => ['admin', 'family']],
                ['title' => 'Décrire sa chambre d\'étudiant', 'description' => 'Au téléphone avec un ami, vous décrivez votre nouvelle chambre en résidence universitaire.', 'tags' => ['studies', 'phone']],
                ['title' => 'Un collègue vient dîner', 'description' => 'Un collègue vient chez vous pour la première fois. Faites-lui visiter votre logement.', 'tags' => ['work', 'family', 'conversation']],
            ],
        ],

        // 8
        [
            'title' => 'En ville : demander son chemin',
            'objectives' => [
                'demander où se trouve un lieu',
                'comprendre et donner un itinéraire simple',
                'nommer les lieux importants d\'une ville',
            ],
            'vocabulary' => [
                'der Bahnhof' => 'la gare',
                'die Haltestelle' => 'l\'arrêt (bus, tram)',
                'die Apotheke' => 'la pharmacie',
                'die Bank' => 'la banque',
                'die Post' => 'la poste',
                'das Krankenhaus' => 'l\'hôpital',
                'der Supermarkt' => 'le supermarché',
                'geradeaus' => 'tout droit',
                'links / rechts' => 'à gauche / à droite',
                'die Ampel' => 'le feu',
                'die Kreuzung' => 'le carrefour',
                'weit / nah' => 'loin / près',
                'Entschuldigung' => 'excusez-moi',
                'Wo ist …?' => 'où est … ?',
                'zu Fuß' => 'à pied',
                'die erste Straße' => 'la première rue',
            ],
            'grammar' => [
                'L\'impératif de politesse : « Gehen Sie geradeaus! Nehmen Sie die zweite Straße links! »',
                'Les prépositions de direction : zu + datif (« zum Bahnhof », « zur Post »).',
            ],
            'functions' => [
                'Demander : « Entschuldigung, wie komme ich zum Bahnhof? »',
                'Indiquer : « Gehen Sie geradeaus und dann an der Ampel rechts. »',
                'Vérifier : « Ist das weit? — Nein, nur fünf Minuten zu Fuß. »',
            ],
            'pronunciation' => [
                'Le « h » placé après une voyelle ne se prononce pas : il allonge la voyelle (« Bahn » = [bâne], « Uhr » = [our]).',
                'L\'accent tombe en général sur la première syllabe (« BAHNhof », « KREUzung ») ; exception à retenir : « ApoTHEke ».',
            ],
            'spoken' => [
                '« Da vorne » (là-devant) et « gleich um die Ecke » (juste au coin) : très fréquents à l\'oral.',
            ],
            'pitfalls' => [
                'Ne dites pas « Ich gehe zu der Bahnhof » : « zu dem » devient « zum » (masculin, neutre), « zu der » devient « zur » (féminin).',
            ],
            'situations' => [
                ['title' => 'Perdu dans une ville inconnue', 'description' => 'Vous arrivez en voyage dans une ville germanophone. Demandez le chemin de votre hôtel à un passant.', 'tags' => ['travel', 'transport']],
                ['title' => 'Trouver une pharmacie', 'description' => 'Vous avez mal à la tête et cherchez la pharmacie la plus proche. Demandez à quelqu\'un dans la rue.', 'tags' => ['health', 'transport']],
                ['title' => 'Indiquer le chemin à un touriste', 'description' => 'Un touriste germanophone vous demande comment aller au marché central. Expliquez-lui le chemin.', 'tags' => ['conversation', 'market']],
            ],
        ],

        // 9
        [
            'title' => 'Transports et voyages',
            'objectives' => [
                'acheter un billet de bus ou de train',
                'demander les horaires et le quai',
                'parler de vos moyens de transport',
            ],
            'vocabulary' => [
                'der Zug' => 'le train',
                'der Bus' => 'le bus',
                'die U-Bahn' => 'le métro',
                'das Auto' => 'la voiture',
                'das Fahrrad' => 'le vélo',
                'das Flugzeug' => 'l\'avion',
                'die Fahrkarte' => 'le billet',
                'das Gleis' => 'la voie, le quai',
                'abfahren' => 'partir (véhicule)',
                'ankommen' => 'arriver',
                'umsteigen' => 'changer (de train)',
                'die Verspätung' => 'le retard',
                'einfach / hin und zurück' => 'aller simple / aller-retour',
                'fahren' => 'aller (en véhicule)',
                'fliegen' => 'voler, prendre l\'avion',
                'pünktlich' => 'à l\'heure',
            ],
            'grammar' => [
                'Les verbes irréguliers au présent : fahren → du fährst, er fährt ; nehmen → du nimmst, er nimmt.',
                'mit + datif pour le moyen de transport : « mit dem Bus », « mit der U-Bahn ».',
            ],
            'functions' => [
                'Acheter un billet : « Eine Fahrkarte nach Köln, bitte. Hin und zurück. »',
                'Se renseigner : « Wann fährt der nächste Zug ab? Von welchem Gleis? »',
                'Parler du trajet : « Ich fahre jeden Tag mit dem Bus zur Arbeit. »',
            ],
            'pronunciation' => [
                'Le « ä » de « fährt » se dit comme un « è » ouvert.',
                'Le « g » final de « Zug » se dit [k] : [tsouk].',
            ],
            'spoken' => [
                'Annonce fréquente : « Der Zug hat zehn Minuten Verspätung. »',
            ],
            'pitfalls' => [
                'Ne dites pas « Ich gehe mit dem Bus » : on « fährt » en véhicule (« Ich fahre mit dem Bus »).',
            ],
            'situations' => [
                ['title' => 'Au guichet de la gare', 'description' => 'Vous voulez aller dans une autre ville pour le week-end. Achetez un billet aller-retour et demandez le quai.', 'tags' => ['travel', 'transport']],
                ['title' => 'Train en retard', 'description' => 'Votre train est annoncé en retard. Demandez à un agent si vous aurez votre correspondance.', 'tags' => ['travel', 'transport']],
                ['title' => 'Le trajet du travail', 'description' => 'Un nouveau collègue vous demande comment vous venez au travail et combien de temps dure le trajet.', 'tags' => ['work', 'transport', 'conversation']],
            ],
        ],

        // 10
        [
            'title' => 'Loisirs et week-end',
            'objectives' => [
                'parler de vos loisirs',
                'dire ce que vous savez faire',
                'proposer, accepter ou refuser une sortie',
            ],
            'vocabulary' => [
                'die Freizeit' => 'le temps libre',
                'das Hobby' => 'le loisir',
                'Fußball spielen' => 'jouer au football',
                'schwimmen' => 'nager',
                'lesen' => 'lire',
                'Musik hören' => 'écouter de la musique',
                'tanzen' => 'danser',
                'kochen' => 'cuisiner',
                'ins Kino gehen' => 'aller au cinéma',
                'Freunde treffen' => 'voir des amis',
                'das Wochenende' => 'le week-end',
                'Lust haben' => 'avoir envie',
                'leider' => 'malheureusement',
                'Zeit haben' => 'avoir le temps',
                'können' => 'pouvoir, savoir faire',
                'gern / lieber / am liebsten' => 'aimer / préférer / préférer par-dessus tout',
            ],
            'grammar' => [
                'Les verbes de modalité können, wollen : le second verbe va à la FIN à l\'infinitif (« Ich kann gut kochen. »).',
                'gern, lieber, am liebsten pour exprimer ses préférences.',
            ],
            'functions' => [
                'Parler de ses loisirs : « In meiner Freizeit spiele ich gern Fußball. »',
                'Proposer : « Hast du Lust, am Samstag ins Kino zu gehen? »',
                'Refuser poliment : « Leider kann ich nicht, ich muss arbeiten. »',
            ],
            'pronunciation' => [
                'Le « u » allemand se dit « ou » : « Lust » = [loust], « Musik » = [mouzik].',
            ],
            'spoken' => [
                '« Hast du Lust?» est la façon la plus naturelle de proposer une sortie entre amis.',
            ],
            'pitfalls' => [
                'Ne dites pas « Ich kann kochen gut » : l\'infinitif va à la fin (« Ich kann gut kochen »).',
            ],
            'situations' => [
                ['title' => 'Organiser un week-end', 'description' => 'Avec un ami, vous organisez votre samedi : proposez des activités, acceptez ou refusez.', 'tags' => ['conversation', 'family']],
                ['title' => 'S\'inscrire à un club', 'description' => 'Vous voulez rejoindre un club de football ou de danse. Présentez-vous et dites ce que vous savez faire.', 'tags' => ['conversation', 'admin']],
                ['title' => 'Pause café au bureau', 'description' => 'Lundi matin, un collègue vous demande ce que vous avez fait le week-end et ce que vous aimez faire.', 'tags' => ['work', 'conversation']],
            ],
        ],

        // 11
        [
            'title' => 'Santé : chez le médecin',
            'objectives' => [
                'dire où vous avez mal',
                'prendre un rendez-vous chez le médecin',
                'comprendre un conseil simple',
            ],
            'vocabulary' => [
                'der Arzt / die Ärztin' => 'le médecin',
                'krank' => 'malade',
                'gesund' => 'en bonne santé',
                'der Kopf' => 'la tête',
                'der Bauch' => 'le ventre',
                'der Hals' => 'la gorge, le cou',
                'der Rücken' => 'le dos',
                'Schmerzen' => 'des douleurs',
                'das Fieber' => 'la fièvre',
                'die Erkältung' => 'le rhume',
                'das Medikament' => 'le médicament',
                'der Termin' => 'le rendez-vous',
                'weh tun' => 'faire mal',
                'sich ausruhen' => 'se reposer',
                'die Versichertenkarte' => 'la carte d\'assurance maladie',
                'Gute Besserung!' => 'bon rétablissement !',
            ],
            'grammar' => [
                'Le datif des pronoms : « Mir tut der Kopf weh. » (j\'ai mal à la tête).',
                'Le verbe müssen (devoir) : « Sie müssen im Bett bleiben. »',
            ],
            'functions' => [
                'Prendre rendez-vous : « Ich brauche bitte einen Termin. Heute, wenn möglich. »',
                'Décrire : « Ich habe seit gestern Fieber und Halsschmerzen. »',
                'Comprendre un conseil : « Trinken Sie viel und ruhen Sie sich aus. »',
            ],
            'pronunciation' => [
                'Le « au » se dit [ao] : « Bauch » = [baoch] avec le « ch » dur du fond de la gorge.',
            ],
            'spoken' => [
                '« Ich bin krankgeschrieben » : j\'ai un arrêt maladie (très courant au travail).',
            ],
            'pitfalls' => [
                'Ne dites pas « Ich habe mal am Kopf » : on dit « Ich habe Kopfschmerzen » ou « Mir tut der Kopf weh ».',
            ],
            'situations' => [
                ['title' => 'Appeler le cabinet médical', 'description' => 'Vous êtes malade. Appelez le cabinet pour avoir un rendez-vous rapidement et expliquez vos symptômes.', 'tags' => ['health', 'phone']],
                ['title' => 'Chez le médecin', 'description' => 'Le médecin vous demande où vous avez mal, depuis quand, et vous donne un conseil.', 'tags' => ['health']],
                ['title' => 'Prévenir son employeur', 'description' => 'Vous ne pouvez pas venir travailler aujourd\'hui. Appelez votre responsable pour le prévenir.', 'tags' => ['work', 'health', 'phone']],
            ],
        ],

        // 12
        [
            'title' => 'Le travail et la formation',
            'objectives' => [
                'dire votre métier et votre lieu de travail',
                'parler de vos études ou de votre formation',
                'raconter très simplement ce que vous avez fait hier',
            ],
            'vocabulary' => [
                'der Beruf' => 'le métier',
                'die Arbeit' => 'le travail',
                'die Firma' => 'l\'entreprise',
                'der Kollege / die Kollegin' => 'le / la collègue',
                'der Chef / die Chefin' => 'le / la chef',
                'Lehrer / Lehrerin' => 'enseignant / enseignante',
                'Krankenpfleger / Krankenschwester' => 'infirmier / infirmière',
                'Verkäufer / Verkäuferin' => 'vendeur / vendeuse',
                'die Ausbildung' => 'la formation professionnelle',
                'studieren' => 'faire des études',
                'die Universität' => 'l\'université',
                'arbeitslos' => 'au chômage',
                'Vollzeit / Teilzeit' => 'temps plein / temps partiel',
                'verdienen' => 'gagner (de l\'argent)',
                'gestern' => 'hier',
                'die Bewerbung' => 'la candidature',
            ],
            'grammar' => [
                'Le métier sans article : « Ich bin Lehrerin. » (jamais « eine Lehrerin » pour dire son métier).',
                'Premier passé composé avec haben : « Ich habe gearbeitet. Ich habe Deutsch gelernt. » (participe à la fin).',
            ],
            'functions' => [
                'Dire son métier : « Ich bin Krankenpfleger und arbeite in einem Krankenhaus. »',
                'Parler de sa formation : « Ich mache eine Ausbildung als Elektriker. »',
                'Raconter hier : « Gestern habe ich acht Stunden gearbeitet. »',
            ],
            'pronunciation' => [
                'Le préfixe « ge- » du participe se dit avec un « g » dur : « gearbeitet » = [gué-arbaïtet].',
            ],
            'spoken' => [
                '« Was machen Sie beruflich? » : la question polie pour demander le métier de quelqu\'un.',
            ],
            'pitfalls' => [
                'Ne dites pas « Ich bin ein Lehrer » pour votre métier : « Ich bin Lehrer ».',
                'Au passé composé, le participe va à la fin : « Ich habe gestern gearbeitet », jamais « Ich habe gearbeitet gestern » à l\'écrit soigné.',
            ],
            'situations' => [
                ['title' => 'Premier jour au travail', 'description' => 'C\'est votre premier jour dans une nouvelle entreprise. Présentez-vous à vos collègues : métier, expérience, formation.', 'tags' => ['work', 'conversation']],
                ['title' => 'Au bureau de l\'emploi', 'description' => 'Un conseiller vous pose des questions sur votre métier, votre formation et le travail que vous cherchez.', 'tags' => ['work', 'admin']],
                ['title' => 'Étudier à l\'étranger', 'description' => 'Au service des étudiants internationaux, vous expliquez ce que vous étudiez et pourquoi vous êtes venu.', 'tags' => ['studies', 'admin']],
            ],
        ],

    ],

];
