<?php

/*
|--------------------------------------------------------------------------
| Réglages de la plateforme
|--------------------------------------------------------------------------
|
| Tout ce qui relève du commerce (nom, formules, prix, durées) se règle ici
| et nulle part ailleurs : le code et les vues lisent ces valeurs via
| config('platform.…'). Sur Laravel Cloud, chaque déploiement reconstruit le cache de configuration
| (« php artisan optimize ») : modifier une variable, puis redéployer.
|
*/

return [

    // Nom commercial affiché sur tout le site.
    'name' => env('PLATFORM_NAME', 'Talkami'),

    /*
    | Marque : logos, accroche, nom court et couleurs de l'application installée.
    | Le nom est ci-dessus ; les pages l'affichent via config('platform.name')
    | et le logo via <x-logo>. Logos officiels dans public/brand/ (préparés par
    | tools/brand/prepare-logos.py à partir de docs/brand/reference/).
    | Le professeur garde son propre nom : config('avatar.model.name').
    */
    'brand' => [
        'short_name' => env('PLATFORM_SHORT_NAME', 'Talkami'),
        'tagline' => 'Votre professeur d\'anglais à l\'oral',
        // Titre de l'accueil pour les moteurs de recherche et le partage : « {nom} · {home_title} »
        // (60 caractères au plus en tout ; :teacher = nom du professeur, config('avatar.model.name')).
        'home_title' => 'Apprendre l\'anglais en ligne avec :teacher',
        'logo' => [
            'header' => 'brand/logo-horizontal-320.webp',  // fond clair (320 pixels : affiché à environ 130 pixels)
            'footer' => 'brand/logo-blanc-320.webp',       // fond bleu nuit
            'schema' => 'brand/logo-vertical.png',         // données structurées (Organization)
            'pdf' => 'logo-blanc.png',                     // attestation et documents de révision (dans resources/pdf)
        ],
        // Dossier des icônes du site et de l'application (dans public/), favicon et image de partage par défaut.
        'icons' => 'icons',
        'favicon' => 'favicon.ico',
        'share_image' => 'images/partage-talkami.jpg',
        // Portraits fixes de Teacher Joe (accueil, « À propos », panneaux d'aide, petit visage) et pastille « pensif ».
        'portrait' => 'images/teacher-joe.webp',
        'portrait_thinking' => 'images/teacher-joe-pensif.webp',
        // Feuille de style de la marque, chargée après app.css (édition partenaire : public/css/mutovox.css).
        'stylesheet' => null,
        // Couleurs à remplacer dans les e-mails et les PDF (édition partenaire seulement, App\Support\BrandColors).
        'colors' => [],
        // Couleurs de l'application installée (barre d'état, écran de démarrage).
        // Les garder identiques à --c-primary et --c-bg de public/css/tokens.css.
        'theme_color' => '#0E2A5C',
        'background_color' => '#F4F6FB',
        // Style des pastilles d'icône, sur tout le site (comparer sur /admin/icones) :
        // « night » (bleu nuit en relief, icône orange), « gradient » (dégradé orange, icône blanche)
        // ou « duotone » (fond blanc, icône bleu nuit remplie d'orange clair). App\Support\IconStyle.
        'icon_style' => 'night',
        // Signature en bas du pied de page : « Développé par … ».
        'developer' => 'Joseph Ahiankonou',
    ],

    // Devise utilisée pour les prix.
    'currency' => 'FCFA',

    /*
    |--------------------------------------------------------------------------
    | Évaluation orale gratuite
    |--------------------------------------------------------------------------
    */
    // Alerte de coût par abonné (« Consommation », alerte à l'administrateur, App\Support\Live\CostWatch) : quand
    // le coût estimé des séances d'un abonné, depuis le début de sa formule, dépasse ce pourcentage du prix de la
    // formule. Taux de change pour comparer le coût (dollars US) au prix (francs CFA). Réglables dans « Réglages ».
    'cost_alert' => [
        'percent' => 50,
        'xof_per_usd' => 600,
    ],

    'assessment' => [
        // Durée maximale de l'évaluation, en minutes (une seule par compte).
        'max_minutes' => 5,
        // Le professeur est prévenu ce nombre de minutes avant la fin pour conclure.
        'warning_minutes_before_end' => 1,
        // Niveau demandé avant ce temps d'évaluation (en secondes) : la première demande est refusée et le professeur
        // pose encore quelques questions (App\Support\Live\LiveEarlyEnd) ; dans les vraies évaluations, il donnait
        // souvent le niveau au bout de deux minutes, pour une évaluation annoncée de cinq.
        'min_verdict_seconds' => 180,
        // Après l'annonce du niveau : mini-leçon personnelle (les vraies erreurs de l'apprenant, App\Support\Live\AssessmentMiniLesson), questions libres puis
        // conclusion, en français. Ces temps s'ajoutent à partir du verdict (durée totale coupée par le serveur :
        // max_minutes + discovery_seconds + questions_seconds au plus, soit 8 minutes).
        'questions_seconds' => 120,
        'discovery_seconds' => 60,
        // Mini-leçon : phrase dite mot pour mot pour l'ouvrir, et nombre de phrases montrées au tableau.
        'discovery_intro' => 'Laissez-moi vous montrer comment nous allons travailler ensemble.',
        'discovery_phrases' => 3,
        // Nombre de questions auxquelles le professeur répond.
        'questions_max' => 3,
        // UNE indication « passez à la conclusion » ce nombre de secondes avant la fin.
        'conclusion_cue_seconds' => 30,
        // Phrase fixe qui termine la conclusion : sa détection coupe la conversation.
        'closing_phrase' => 'On se retrouve de l\'autre côté !',
        // À la limite, la phrase en cours peut finir pendant ce nombre de secondes au plus.
        'closing_grace_seconds' => 6,
        // Niveau reçu juste AVANT que le professeur l'annonce : l'écran et la vidéo (même instant) le montrent quand
        // sa voix le dit (repéré dans sa transcription), sinon ce délai après le résultat une fois qu'il s'est tu,
        // et au plus tard level_reveal_max_seconds après. L'enregistrement en base n'attend jamais.
        'level_reveal_delay_seconds' => 4,
        'level_reveal_max_seconds' => 12,
        // Nouvelle évaluation (accueil humain, hésitation remarquée, français quand la personne bloque, vrai niveau :
        // consignes teacher.assessment_new) : « off » (personne), « test » (comptes de test seulement), « all » (tout le
        // monde). Réglable dans « Réglages » (App\Support\Live\AssessmentVersion) ; par défaut, comptes de test seulement.
        'new_version' => 'test',
        // Après l'indication de conclusion, s'il ne dit plus rien pendant ce nombre de secondes, la conversation se
        // termine (jamais de séance en direct et muette jusqu'au bout du minuteur).
        'silent_end_seconds' => 10,
    ],

    /*
    |--------------------------------------------------------------------------
    | Séances quotidiennes
    |--------------------------------------------------------------------------
    */
    'lessons' => [
        // Le professeur prévient l'apprenant ce nombre de minutes avant la fin.
        'warning_minutes_before_end' => 2,
        // Bilan demandé alors qu'il reste plus que (warning + ceci) minutes, et plus du tiers de la séance : la
        // première demande est refusée et le professeur reprend la séance (App\Support\Live\LiveEarlyEnd).
        'early_end_extra_minutes' => 3,
        // Phrases de passage d'un temps à l'autre de la séance du jour, dites MOT POUR MOT par le professeur
        // (config/teacher.php → lesson) : l'écran les reconnaît dans sa transcription et affiche la phase en cours.
        // Où retrouver le devoir et la révision : dit par le professeur dans sa conclusion (cues.lesson_conclude) et
        // écrit sous le devoir sur l'écran de fin de séance.
        'find_note' => 'Votre devoir est dans Mon espace, carte « Dernière séance ». Le tableau de la séance et vos erreurs à revoir sont dans Mes séances.',
        'phase_phrases' => [
            'practice' => "Now, let's practice!",
            'conversation' => "Now, let's talk!",
            'summary' => "Let's sum up!",
        ],
        // Au revoir dit bien avant le bilan prévu (séance du 2 novembre 2026 : « On va s'arrêter ici… À demain ! » à
        // la huitième minute d'une séance de quinze) : le navigateur ramène le professeur à l'étape prévue
        // (indication teacher.cues.lesson_too_early, au plus trois fois par séance).
        'early_endings' => ['À demain', 'See you', "On va s'arrêter ici", 'Goodbye'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Suivi des élèves payants : rappels et séances manquées
    |--------------------------------------------------------------------------
    |
    | App\Support\Reminders\LessonReminders, commande learners:remind (chaque minute, le serveur est déjà
    | allumé). Seulement les abonnés PAYANTS (ni accès offert, ni mois d'ambassadeur) qui ont un programme avec
    | une heure de séance, les jours de travail choisis, à l'heure de leur pays. Notifications gratuites ;
    | e-mails dans la limite gratuite de Brevo, avec une réserve pour le reste.
    |
    */
    'reminders' => [
        'enabled' => (bool) env('LEARNER_REMINDERS', true),
        // Premier rappel : e-mail et notification.
        'soon_minutes' => 30,
        // Dernier rappel : notification seulement.
        'now_minutes' => 1,
        // Séance pas faite ce temps après l'heure prévue : relance (e-mail et notification), une fois par jour.
        'missed_after_minutes' => 120,
        // « Manque souvent » : au moins missed_threshold jours de travail manqués sur les missed_days derniers jours.
        'missed_days' => 7,
        'missed_threshold' => 3,
        // E-mails de rappel par jour au plus, et seulement tant que mail_reserve e-mails restent libres dans la
        // limite du jour (documents de révision, alertes, vidéos envoyées au fondateur).
        'daily_emails' => 150,
        'mail_reserve' => 100,
        // Un rappel en retard de plus de ce temps n'est plus envoyé (serveur arrêté, déploiement).
        'late_minutes' => 10,
        // Fin d'abonnement : rappel la veille du dernier jour (e-mail et notification), à partir de cette heure-là
        // (heure du pays de l'élève) et jusqu'à renew_until_hour exclue ; jamais s'il est déjà renouvelé.
        'renew_hour' => 10,
        'renew_until_hour' => 21,
    ],

    /*
    |--------------------------------------------------------------------------
    | Temps du jour, partagé entre la séance quotidienne et « Mes cours »
    |--------------------------------------------------------------------------
    |
    | Chaque formule donne UN temps par jour (plans.*.daily_minutes), à partager librement
    | entre la séance orale du jour et les séances « Mes cours ». Le décompte repart à zéro
    | à minuit, heure de l'application (APP_TIMEZONE, Africa/Lome). L'évaluation gratuite et
    | le bilan de niveau n'y comptent pas. Le serveur accorde le temps au début de chaque
    | séance et la coupe à la fin, quel que soit le fournisseur (App\Models\User::remainingSecondsToday).
    |
    */
    'daily_time' => [
        // En dessous de ce temps restant aujourd'hui, aucune nouvelle séance n'est ouverte (2 minutes).
        'min_start_seconds' => 120,
    ],

    /*
    |--------------------------------------------------------------------------
    | Texte des conversations (jamais l'audio)
    |--------------------------------------------------------------------------
    |
    | Toutes les séances orales (évaluation, séance du jour, « Mes cours », bilan de niveau) : le
    | navigateur envoie les répliques de l'apprenant et de Teacher Joe par petits lots pendant la
    | séance, puis à la fin. L'administrateur les relit (fiche d'un inscrit). Effacées automatiquement
    | (commande transcripts:purge, chaque jour) après keep_days jours.
    |
    */
    'transcripts' => [
        // Durée de conservation du texte des conversations, en jours.
        'keep_days' => 90,
        // Répliques acceptées seulement pour une séance commencée il y a moins de ce nombre d'heures.
        'accept_hours' => 6,
        // Taille des envois : répliques par envoi, caractères par réplique, répliques par séance.
        'max_lines_per_request' => 50,
        'max_line_characters' => 4000,
        'max_lines_per_conversation' => 3000,
        // Événements de la séance (reconnexion, micro fermé, pause…) : par envoi et par séance.
        'max_events_per_request' => 50,
        'max_events_per_conversation' => 2000,
        // Délai de réponse affiché en orange au-delà de cette durée (« Lire la conversation »).
        'slow_reply_seconds' => 5,
    ],

    /*
    |--------------------------------------------------------------------------
    | Confidentialité (page /confidentialite)
    |--------------------------------------------------------------------------
    |
    | Responsable du traitement des données, affiché sur la page « Confidentialité ».
    |
    */
    'privacy' => [
        'controller' => 'Joseph Ahiankonou',
        'email' => 'contact@talkami.net',
        'phone' => '+228 72 24 02 31',
    ],

    /*
    |--------------------------------------------------------------------------
    | « Mes cours » : l'apprenant apporte une leçon d'anglais, Teacher Joe la réexplique
    |--------------------------------------------------------------------------
    |
    | Ces séances prennent sur le temps du jour de la formule (daily_time ci-dessus), partagé
    | avec la séance orale quotidienne. Fichiers sur le disque privé (App\Support\PrivateStorage).
    |
    */
    'courses' => [
        // Durée d'une séance au plus, en minutes, et jamais plus que le temps restant du jour
        // (le serveur coupe à la limite).
        'max_session_minutes' => 10,
        // Minuteur en orange ce nombre de secondes avant la fin. La fin elle-même (annonce d'une minute, puis
        // conclusion) suit live.session_end, comme la séance du jour.
        'warning_seconds' => 60,
        // Photos : nombre de pages, poids d'une photo et de l'ensemble (kilooctets). Le navigateur les
        // réduit avant l'envoi (côté le plus long, qualité JPEG) ; ces plafonds valent sans réduction.
        'max_photos' => 4,
        'photo_max_kilobytes' => 6144,
        'photos_total_max_kilobytes' => 16384,
        'photo_max_side' => 1600,
        'photo_quality' => 0.82,
        // PDF : poids (kilooctets) et nombre de pages. Gemini et OpenAI acceptent 50 mégaoctets par PDF envoyé
        // directement (documentation lue le 20 octobre 2026) : ces limites restent bien en dessous.
        'pdf_max_kilobytes' => 20480,
        'pdf_max_pages' => 50,
        // Un PDF de plus de part_max_pages pages est lu en deux temps : à l'envoi, un sommaire page par page ;
        // avant la séance, la partie choisie (part_max_pages pages au plus), relue et gardée (course_parts).
        'part_max_pages' => 10,
        // Passage décrit par l'élève (« l'exercice 2 ») : caractères au plus.
        'part_description_max' => 150,
        // Délai accordé à CHAQUE fournisseur pour lire un sommaire ou une partie (secondes) ; le navigateur
        // abandonne l'attente après browser_timeout_seconds avec un message clair.
        'read_timeout_seconds' => 30,
        'browser_timeout_seconds' => 100,
        // « Diagnostic des fournisseurs », essai de l'attente : aussi long que la lecture la plus longue.
        'check_wait_seconds' => 60,
        // Lectures de leçons (réussies ou non) par heure et par apprenant : protège le coût de la lecture.
        'reads_per_hour' => 10,
        // Dossier des fichiers sur le disque privé.
        'directory' => 'courses',
        // Texte de la leçon transmis à Teacher Joe, en caractères au plus.
        'text_limit' => 12000,
        // Document personnel de révision après une séance (App\Support\CourseReviews) : préparé par la tâche
        // du planificateur « courses:prepare-reviews » (chaque minute, jamais deux fois en même temps), au plus
        // batch séances par passage, delay_seconds après la fin de la séance (le texte de la séance a le temps
        // d'arriver). Séance trop courte (min_seconds, min_learner_words mots dits par l'élève) : pas de document.
        // Échec : nouvel essai après retry_minutes, max_attempts essais au plus, puis « Réessayer » (retries_per_hour).
        'review' => [
            'delay_seconds' => 120,
            'batch' => 3,
            'lookback_days' => 7,
            'min_seconds' => 120,
            'min_learner_words' => 15,
            'max_attempts' => 3,
            'retry_minutes' => 10,
            'retries_per_hour' => 3,
            'timeout_seconds' => 45,
            'transcript_limit' => 12000,
            'directory' => 'course-reviews',
            // E-mails de documents par jour : la limite gratuite de Brevo (mail.daily_limit, 300) moins 20 gardés pour
            // les alertes de l'administrateur. Au-delà : document téléchargeable seulement, administrateur prévenu.
            'daily_emails' => 280,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Message de bienvenue de Teacher Joe (après l'inscription, puis à l'ouverture d'un accès)
    |--------------------------------------------------------------------------
    |
    | Salutation selon l'heure du pays de l'apprenant (déduit de l'indicatif du téléphone,
    | fuseaux dans config/payment.php) : « Bonjour » de morning_from à evening_from (exclu),
    | « Bonsoir » le reste du temps. Les textes sont dans config/teacher.php (welcome).
    |
    */
    'welcome' => [
        // Heures (0 à 23, heure locale du pays) : bascule du « Bonjour » au « Bonsoir ».
        'morning_from' => 5,
        'evening_from' => 15,
        // Prénom : premier mot du nom saisi, lettres, tirets et apostrophes seulement, longueur au plus.
        'name_max_length' => 30,
    ],

    /*
    |--------------------------------------------------------------------------
    | Accès offert par l'administrateur (démonstrations dans les écoles, auprès des parents)
    |--------------------------------------------------------------------------
    |
    | Mêmes droits que la formule choisie (le même temps par jour, séance orale et « Mes cours »).
    | Jamais un paiement ni un revenu. Se règle ici.
    |
    */
    /*
    | Programme d'ambassadeurs : un accès gratuit renouvelé mois par mois (6 mois au plus), un lien, un code et un
    | code QR personnels. Le nombre de places se change dans « Réglages » (clé ambassadors.places) ; cette valeur
    | est celle par défaut. Une place = un ambassadeur actif ; un ambassadeur retiré libère sa place.
    */
    'ambassadors' => [
        'places' => 10,
        // Formule de l'accès gratuit (clé de « plans ») et durée d'un mois offert, en jours.
        'plan' => 'essentiel',
        'month_days' => 30,
        'max_months' => 6,
        // Régularité affichée dans l'administration : jours avec une séance du jour sur cette période.
        'activity_days' => 30,
        // Mémoire du lien personnel (cookie du site, sans outil extérieur), en jours : le PREMIER lien utilisé l'emporte.
        'link_days' => 30,
        // Signal « même réseau qu'un autre inscrit » : inscriptions comparées sur ce nombre de jours.
        'shared_network_days' => 30,
        // Commission : ce pourcentage du prix de la formule, sur le PREMIER paiement validé d'un compte rattaché,
        // seulement s'il est validé dans ce nombre de jours après l'inscription du compte.
        'commission_percent' => 20,
        'commission_days' => 90,
    ],

    /*
    |--------------------------------------------------------------------------
    | Avis des élèves
    |--------------------------------------------------------------------------
    |
    | Un avis par compte (élève gratuit après son évaluation, élève abonné après
    | une séance du jour). Publié tout de suite, sauf une note très basse ou un
    | texte qui accroche une vérification automatique : il attend alors
    | l'administrateur (alerte). Le professeur en parle UNE fois, à la fin de la
    | 3e séance du jour. 15 minutes offertes pour tout avis, quelle que soit la note.
    |
    */
    // Bandeau de l'accueil qui défile : phrases d'anglais américain du quotidien, avec leur sens (aucun chiffre, aucune
    // promesse). Lomé seulement comme ville : public d'abord togolais, aucun autre pays nommé.
    'phrase_ticker' => [
        ['Nice to meet you.', 'Enchanté.'],
        ['How much is it?', 'C\'est combien ?'],
        ['I live in Lomé.', 'J\'habite à Lomé.'],
        ['What do you do?', 'Que faites-vous dans la vie ?'],
        ['I don\'t understand.', 'Je ne comprends pas.'],
        ['Can you repeat, please?', 'Pouvez-vous répéter ?'],
        ['I\'m learning English.', 'J\'apprends l\'anglais.'],
        ['Have a nice day!', 'Bonne journée !'],
        ['See you tomorrow!', 'À demain !'],
    ],

    'reviews' => [
        // Lien public « laisser un avis » de la fiche Google de l'établissement (learners:google-review, /avis-google).
        // Aucune récompense en échange d'un avis Google (règle de Google) : jamais de minutes offertes pour celui-ci.
        'google_url' => env('GOOGLE_REVIEW_URL', 'https://g.page/r/CfH06o_5Vb82EAI/review'),
        'min_characters' => 20,
        'max_characters' => 500,
        // Note jusqu'à laquelle l'avis attend l'administrateur (1 ou 2 étoiles : « très négatif »).
        'hold_rating_at_most' => 2,
        // Minutes offertes une seule fois par compte, pour tout avis envoyé : une journée de la formule Essentiel.
        'bonus_minutes' => 15,
        // Le professeur invite à laisser un avis à la fin de CHAQUE séance du jour et « Mes cours » (séance d'essai
        // comprise), une phrase, tant que l'élève n'a pas laissé d'avis (App\Support\Reviews\ReviewAsk).
        'teacher_asks' => true,
        // Invitations par e-mail (App\Support\Reviews\ReviewInvitations, envoyées par learners:follow-up) : la première
        // quelques heures après la première expérience (évaluation ou séance), un rappel quelques jours après, puis rien.
        'email_after_hours' => 3,
        'email_reminder_days' => 5,
        'emails_per_day' => (int) env('REVIEW_EMAILS_PER_DAY', 40),
        // Bloc de l'accueil seulement à partir de ce nombre d'avis publiés ; note moyenne à partir de ce nombre.
        'home_min' => 1,
        'average_min' => 10,
        'home_count' => 3,
        'per_page' => 20,
        // Mots qui font attendre l'administrateur (insultes, mots grossiers) : comparés sans accents, mots entiers.
        'blocked_words' => [
            'arnaque', 'arnaqueur', 'arnaqueurs', 'escroc', 'escrocs', 'escroquerie', 'voleur', 'voleurs',
            'con', 'cons', 'connard', 'connards', 'connasse', 'salaud', 'salauds', 'salope', 'pute', 'putain',
            'merde', 'merdique', 'nul', 'nuls', 'nulle', 'debile', 'idiot', 'idiots', 'imbecile', 'abruti',
            'encule', 'enfoire', 'batard', 'fdp', 'ntm', 'tg', 'ta gueule',
            'scam', 'scammer', 'fraud', 'thief', 'idiot', 'stupid', 'fuck', 'shit', 'bitch', 'bastard', 'asshole',
        ],
        // Marques : jamais sur une page publique (règle du site) ; un avis qui en cite une attend l'administrateur.
        'brand_words' => ['google', 'gemini', 'openai', 'chatgpt', 'gpt', 'claude', 'anthropic', 'duolingo', 'babbel'],
    ],

    /*
    | Séance d'essai gratuite (App\Support\Trial) : après l'évaluation, UNE fois par compte, pour un élève qui n'a
    | jamais payé ni essayé. Un accès ordinaire (programme, séance du jour, « Mes cours ») de `minutes` minutes EN
    | TOUT, valable `valid_hours` heures, sans paiement et jamais un revenu. `plan` : formule dont l'essai prend les
    | réglages (temps par jour). TRIAL_ENABLED=false retire l'offre partout.
    */
    'trial' => [
        'enabled' => (bool) env('TRIAL_ENABLED', true),
        'minutes' => 15,
        'valid_hours' => 48,
        'plan' => 'essentiel',
    ],

    /*
    | E-mails de relance des inscrits qui n'ont pas encore d'abonnement payé (App\Support\Reminders\FollowUps,
    | `learners:follow-up`, chaque heure). Chaque campagne part UNE fois par compte, jamais deux e-mails de relance à
    | moins de `gap_hours` heures, jamais à qui a cliqué « Ne plus recevoir ces e-mails ». `daily_emails` : au plus
    | par jour (dans la limite partagée de mail.daily_limit, toujours `mail_reserve` gardés pour le reste).
    */
    'follow_ups' => [
        'enabled' => (bool) env('LEARNER_FOLLOW_UPS', true),
        // Décision du fondateur (2 novembre 2026) : 180 par jour, surtout le matin (lots de 30 chaque heure dès 6 heures).
        'daily_emails' => (int) env('LEARNER_FOLLOW_UPS_PER_DAY', 180),
        'mail_reserve' => 80,
        'batch' => 30,
        'gap_hours' => 48,
        // Délais (heures) : inscrit sans évaluation, évaluation sans essai, essai terminé sans formule.
        'no_assessment_after_hours' => 24,
        'no_trial_after_hours' => 24,
        'trial_ended_after_hours' => 2,
        // On ne relance plus quelqu'un inscrit depuis plus longtemps que ceci (jours), sauf la campagne « offer ».
        'max_age_days' => 60,
        // Relances pour pousser à choisir une formule (après l'essai, et anciens abonnés sans renouvellement) : au plus
        // per_day e-mails par jour d'envoi, un jour sur every_days (jamais chaque jour), les plus anciens d'abord.
        'sales' => [
            'per_day' => (int) env('LEARNER_SALES_PER_DAY', 10),
            'every_days' => 2,
            // Jours après la fin de l'essai : deuxième et troisième relance (la première, le bilan, part 2 heures après).
            'trial_ended_days' => [4, 10],
            // Jours après la fin d'une formule payée : trois relances (le bilan part le jour de la fin), puis plus rien.
            'lapsed_days' => [3, 10, 21],
            // Ancien abonné dont la formule est finie depuis plus longtemps : plus aucune relance automatique.
            'lapsed_max_days' => 60,
        ],
    ],

    'granted_access' => [
        // Durées proposées en un geste (jours) ; une durée au choix est aussi possible.
        'presets' => [1, 3, 7],
        // Durée la plus longue qu'on puisse offrir, en jours.
        'max_days' => 30,
        // L'apprenant est invité à choisir une formule ce nombre de jours avant la fin (1 : le jour de la fin et la veille).
        'reminder_days' => 1,
    ],

    /*
    |--------------------------------------------------------------------------
    | Suivi des conversations vocales (évaluation et séances)
    |--------------------------------------------------------------------------
    |
    | Le navigateur envoie un signal toutes les « heartbeat_seconds ». Sans
    | signal depuis « stale_after_seconds », la conversation est considérée
    | comme interrompue et clôturée par le serveur.
    |
    */
    'live' => [
        'heartbeat_seconds' => 15,
        // Fin de la séance du jour et de « Mes cours » (public/js/session-closing.js), d'après le TEMPS RESTANT
        // calculé par le site, jamais d'après le volume du micro. Vers « announce_seconds » de la fin, le
        // professeur dit « announce_phrase » et ne commence rien de nouveau ; vers « conclude_seconds » (quand il
        // ne parle pas, au plus tard « latest_seconds »), UNE conclusion qui commence par « stop_phrase » et finit
        // par « closing_phrase » ; la séance se ferme dès cette phrase dite (voix terminée), sinon après
        // « silent_end_seconds » de silence. Minuteur à zéro : la phrase en cours finit (« grace_seconds »), et si
        // la conclusion n'a pas pu être dite, elle a encore « overtime_seconds » (temps compté inchangé : le
        // serveur plafonne toujours au temps accordé).
        'session_end' => [
            'announce_seconds' => 60,
            'conclude_seconds' => 40,
            'latest_seconds' => 25,
            'grace_seconds' => 8,
            'overtime_seconds' => 30,
            'silent_end_seconds' => 10,
            'announce_phrase' => 'Il nous reste environ une minute.',
            'stop_phrase' => 'On va s\'arrêter ici pour aujourd\'hui.',
            'closing_phrase' => 'À demain !',
        ],
        'stale_after_seconds' => 60,
        // Coupure de connexion : le temps de séance est mis en pause (IsLiveConversation). Une coupure compte sur un
        // signal explicite du navigateur (connexion avec le professeur perdue), ou au-delà de ce temps sans aucun
        // signal ; au plus « disconnect_pause_max_seconds » de coupure par séance, ensuite le temps compte de nouveau
        // et la séance se termine si le navigateur ne revient pas. Le bouton « Pause » de l'élève n'est PAS une
        // coupure : le temps continue (pause_max_seconds).
        'disconnect_after_seconds' => 30,
        // LA phrase de cette règle, reprise telle quelle partout (écran de séance, conseils, foire aux questions,
        // fiche du site ; le message vocal de bienvenue la dit aussi) : tests/Feature/DisconnectionRuleTextTest.php.
        'disconnect_rule' => 'Si la connexion est coupée, reprenez votre séance dès que possible : le temps de la coupure est mis en pause, vous ne perdez pas de minutes.',
        // 10 minutes au plus par séance. Décision du fondateur (6 novembre 2026, séance avec plus d'une minute et demie
        // de silence du professeur) : tout le temps perdu par un problème de connexion est rendu à l'élève, silences du
        // professeur qui ne répond plus compris (lost_seconds du signal). 3 minutes du 3 au 6 novembre 2026 ; le
        // minuteur affiche alors « Temps en pause (connexion) » pour qu'on comprenne pourquoi il ne bouge pas.
        'disconnect_pause_max_seconds' => (int) env('LIVE_DISCONNECT_PAUSE_MAX_SECONDS', 600),
        // Demi-duplex : le micro n'est pas envoyé pendant la voix du professeur, ni
        // pendant ce délai après (sa voix ne doit pas revenir par le haut-parleur).
        'echo_guard_ms' => 400,
        // Le temps continue pendant une pause ; au-delà de cette durée, la conversation se termine.
        'pause_max_seconds' => 120,
        // Volume de la voix du professeur (1 = tel quel). Un limiteur empêche toute saturation.
        // LIVE_VOICE_GAIN (l'ancienne GEMINI_VOICE_GAIN est encore lue) ; absente, vide ou nulle : 1 (volume normal :
        // l'apprenant le règle avec les boutons de son téléphone ; une voix forcée plus forte, 2,5 jusqu'au
        // 2 novembre 2026, sortait comme un haut-parleur et empêchait le micro de l'entendre).
        'voice_gain' => (float) (env('LIVE_VOICE_GAIN') ?: env('GEMINI_VOICE_GAIN')) ?: 1.0,
        // « Voix plus nette » (App\Support\Live\VoiceClarity, public/js/voice-clarity.js) : même voix, rendu plus net
        // dans le téléphone. Activé dans « Réglages » seulement (désactivé par défaut). Mesuré le 31 octobre 2026
        // dans Chromium (voix de synthèse anglaise et française) : aucun échantillon saturé quel que soit le niveau
        // reçu (le son actuel en avait jusqu'à 61 quand la voix arrive forte), consonnes plus présentes de 1,5 à
        // 2 décibels, volume moyen comparable (1,5 décibel plus bas pour une voix forte, 1 plus haut pour une faible).
        'voice_clarity' => [
            'gain' => 1.8,
            'highpass_hz' => 120,
            'mud_hz' => 320,
            'mud_db' => -2,
            'presence_hz' => 3000,
            'presence_db' => 3,
            'presence_q' => 0.9,
            'compressor_threshold' => -20,
            'compressor_knee' => 12,
            'compressor_ratio' => 3,
        ],
        // Annulation d'écho du navigateur, PARTOUT par défaut, Android compris (comme un appel ou Google Meet :
        // la voix sort au volume normal du téléphone, réglé par ses boutons, et le micro entend l'apprenant).
        // Du 30 octobre au 2 novembre 2026, elle était coupée sur Android : la voix sortait comme un haut-parleur
        // et le micro n'entendait plus l'apprenant. Seules les valeurs « false », « 0 », « off » ou « no » la coupent.
        'echo_cancellation' => ! in_array(env('LIVE_ECHO_CANCELLATION'), [false, '0', 'off', 'no'], true),
        'echo_cancellation_android' => ! in_array(env('LIVE_ECHO_CANCELLATION_ANDROID'), [false, '0', 'off', 'no'], true),
        // Réduction de bruit du navigateur sur Android : activée par défaut, comme ailleurs (réglage normal d'un
        // appel). « false », « 0 », « off » ou « no » la coupent.
        'noise_suppression_android' => ! in_array(env('LIVE_NOISE_SUPPRESSION_ANDROID'), [false, '0', 'off', 'no'], true),
        // Sans aucun son capté pendant ce temps alors que c'est à l'apprenant de parler : message.
        'silent_mic_seconds' => 8,
        // Micro trop faible (public/js/mic-input.js, MicBoost) : volume du micro remonté automatiquement d'après
        // les crêtes de la VOIX de l'apprenant (gain 1 pour une voix normale), jusqu'à `max` fois, sans jamais
        // porter le bruit de fond au-dessus de `noise_ceiling` ; limiteur ensuite (aucune saturation).
        // LIVE_MIC_BOOST=false le coupe.
        'mic_boost' => [
            'enabled' => ! in_array(env('LIVE_MIC_BOOST'), [false, '0', 'off', 'no'], true),
            'max' => 40,
            'target' => 0.05,
            'floor' => 0.0002,
            'noise_ceiling' => 0.006,
        ],
        // Fin de tour (public/js/turn-watch.js) : la voix de l'apprenant, mesurée dans le navigateur, est finie
        // depuis ce temps et le fournisseur n'a ni clos le tour ni commencé à répondre (bruit de fond, longue
        // réponse) : le navigateur signale lui-même la fin du tour, en envoyant un VRAI silence que la détection du
        // fournisseur voit comme la fin de la parole (OpenAI : piste muette ; Gemini : paquets de zéros pendant
        // end_of_turn_silence_seconds, puis audioStreamEnd). Avant le 28 octobre 2026, Gemini ne recevait que
        // audioStreamEnd, micro fermé : sa détection n'entendait plus rien et la réponse tardait (17,9 secondes) ou
        // ne venait pas avant que l'élève reparle.
        'end_of_turn_seconds' => 2,
        'end_of_turn_silence_seconds' => 3,
        // Attente de la réponse : ce temps après la fin de la parole, « Un instant… » et un léger geste de Teacher Joe
        // (hochement, sourire).
        'instant_seconds' => 2,
        // Toujours aucune voix du professeur : « La connexion est un peu lente, Teacher Joe arrive… ».
        'no_answer_seconds' => 8,
        // Toujours rien : le site relance Teacher Joe tout seul (message près du professeur, sans bouton à chercher).
        'stuck_seconds' => 20,
        // L'élève parle par-dessus le professeur : le professeur s'arrête et l'écoute, comme avec « Interrompre le
        // professeur » (public/js/barge-in.js). LIVE_BARGE_IN : true ou false ; absente, activé dans l'édition
        // partenaire seulement (AppServiceProvider). Niveaux efficaces du micro, après l'annulation d'écho.
        'barge_in' => [
            'enabled' => env('LIVE_BARGE_IN') === null ? null : filter_var(env('LIVE_BARGE_IN'), FILTER_VALIDATE_BOOLEAN),
            'min_level' => 0.05,
            'echo_ratio' => 4,
            'sustain_ms' => 450,
            'grace_ms' => 700,
            'max_false' => 2,
        ],
        // Après la relance automatique, toujours aucune réponse pendant ce temps : la connexion est rouverte.
        'stuck_reconnect_seconds' => 15,
        // Textes de l'attente et des coupures (marqueur :teacher). Jamais « réfléchit », « chargement » ni
        // « traitement », jamais un nom de fournisseur.
        'messages' => [
            'instant' => 'Un instant…',
            'slow' => 'La connexion est un peu lente, :teacher arrive…',
            'stuck' => ':teacher ne répond pas. Touchez « Relancer :teacher » pour reprendre.',
            // Aucune réponse : le site le relance tout seul, puis rouvre la connexion (problème de son côté).
            'stuck_auto' => 'Petit problème de connexion avec :teacher. Un instant, nous rétablissons la séance…',
            'nudged' => ':teacher va vous répondre…',
            // Toujours rien après les relances : la séance est arrêtée proprement, sans perte de minutes.
            'teacher_down' => ':teacher a un problème de connexion. Nous arrêtons la séance pour le moment : le temps de la coupure est mis en pause, vous ne perdez pas de minutes. Reprenez-la dans deux minutes au plus avec « Reprendre la séance ».',
            'reconnecting' => ':teacher revient, un instant…',
            'cut' => ':rule Vérifiez votre connexion internet, puis touchez « Reprendre la séance ».',
            'cut_again' => ':rule Touchez « Reprendre la séance » pour réessayer, ou relancez la séance un peu plus tard.',
            'unavailable' => ':teacher a un petit problème de connexion. Revenez dans deux minutes au plus, ou écrivez-nous sur WhatsApp.',
            // La même séance ouverte sur une autre page (App\Support\Live\LivePage) : cette page s'arrête.
            'superseded' => 'Cette séance est maintenant ouverte sur un autre écran ou dans un autre onglet : elle continue là-bas.',
        ],
        // OpenAI : voix annoncée mais plus rien d'audible depuis ce temps (fin de voix perdue) : micro rouvert.
        'voice_stuck_seconds' => 4,
        // Niveau ou bilan demandé trop tôt : la première demande est refusée, le professeur continue
        // (App\Support\Live\LiveEarlyEnd ; seuils : assessment.min_verdict_seconds, lessons.early_end_extra_minutes).
        'refuse_early_end' => true,
        // Gemini : réponse pas encore finie mais plus de son reçu (trou du réseau) : le micro reste fermé au plus ce
        // temps (sans cela, l'écho de la suite de sa phrase partait vers Gemini : phrase coupée ou réponse à lui-même).
        'voice_gap_hold_seconds' => 3,
        // Accueil ou reprise demandés : micro fermé jusqu'à la première parole du professeur, au plus ce temps.
        'greeting_wait_seconds' => 5,
    ],

    /*
    | « Réviser à voix haute » (après une séance du jour) : l'élève écoute chaque phrase, mot et verbe du tableau de
    | SA leçon (voix du professeur, gardée et partagée : une même phrase n'est demandée qu'une fois), la réécoute plus
    | lentement, s'enregistre et compare. L'enregistrement reste dans le navigateur, jamais envoyé. Aucun temps du jour
    | consommé. Voix pas encore prête : la voix anglaise du téléphone en attendant.
    */
    'practice' => [
        'enabled' => (bool) env('PRACTICE_ENABLED', true),
        // Éléments du tableau gardés (phrases, puis mots, puis verbes).
        'max_items' => 14,
        // Caractères au plus par demande de synthèse (plusieurs éléments en une demande, audio recoupé au silence).
        'group_characters' => 1500,
        // Pause après un échec de préparation (secondes) : aucune nouvelle demande pour ce tableau pendant ce temps.
        'retry_after' => 600,
        // Durée maximale d'un enregistrement de l'élève (secondes).
        'record_seconds' => 12,
        // Vitesse de « Plus lentement » (lecture ralentie sans changer la hauteur de la voix).
        'slow_rate' => 0.75,
        'style' => 'Say this in clear, natural AMERICAN English, like a friendly teacher modeling the sentence for a learner '
            .'to repeat: calm, warm, well articulated, a little slower than normal conversation, with a short pause after each sentence.',
    ],

    /*
    | « Enregistrer ma séance » : vidéo de la séance (Teacher Joe, sa voix et celle de l'apprenant) fabriquée
    | ENTIÈREMENT dans le navigateur (public/js/session-recorder.js), jamais envoyée au serveur. Format vertical
    | 9:16, MP4 si le navigateur sait le faire, sinon WebM. Mention discrète en bas : l'adresse du site (APP_URL).
    | Lu par App\Support\SessionRecording.
    */
    'recording' => [
        'enabled' => true,
        // Évaluation gratuite et séance du jour seulement.
        'modes' => ['assessment', 'lesson'],
        'width' => 540,
        'height' => 960,
        'fps' => 24,
        // Débits modestes : la vidéo reste dans la mémoire du téléphone jusqu'au téléchargement
        // (environ 7 mégaoctets par minute).
        'video_bits_per_second' => 900_000,
        'audio_bits_per_second' => 96_000,
        // Écran partagé : le tableau de la séance en haut (part de la hauteur), Teacher Joe en dessous. Sans
        // tableau (évaluation avant le verdict) : Teacher Joe sur toute la hauteur, transition douce entre les deux.
        'board_share' => 0.45,
        'transition_ms' => 700,
        // Taille du texte anglais du tableau, en pixels : la plus grande où tout tient (de max à min), sinon les
        // éléments autour de celui qui est expliqué, à la taille « window ».
        'board_sizes' => ['max' => 34, 'min' => 24, 'window' => 28],
        // Caméra de la VIDÉO seulement (l'écran de la séance garde config/avatar.php → camera) : point visé,
        // demi-hauteur et demi-largeur visibles, en mètres. Plein cadre : du bureau à l'air au-dessus de la tête ;
        // écran partagé : tête et épaules.
        'camera_full' => ['target' => [0, 0.52, 0], 'half_height' => 0.4, 'half_width' => 0.26],
        'camera_split' => ['target' => [0, 0.62, 0], 'half_height' => 0.3, 'half_width' => 0.32],
        // Protection de la séance : au-delà de ce coût moyen par image (millisecondes), l'image de Teacher Joe dans
        // la vidéo perd de la définition, puis une image sur deux (session-recorder.js → adaptQuality).
        'frame_budget_ms' => 14,
        // Professeur 3D encore en chargement au début de l'enregistrement : la vidéo attend sa première vraie image
        // (couverture). Au-delà (3D jamais arrivée, au-delà du délai de chargement de 30 secondes de teacher-view.js),
        // elle commence avec le visage simple.
        'teacher_wait_ms' => 35_000,
        // Évaluation gratuite : la vidéo garde l'écran partagé du début à la fin. Avant le verdict, un tableau NEUTRE
        // (jamais un niveau, une question ni un score) avec le temps de l'écran ; au verdict (même instant que l'écran,
        // live-session.js → showAssessmentResult), le niveau trouvé pendant reveal_ms, puis le tableau « Découverte ».
        // Marqueurs : :teacher (config('avatar.model.name')), :minutes (assessment.max_minutes).
        'assessment_board' => [
            'phase' => 'Évaluation',
            'title' => "Évaluation gratuite d'anglais",
            'text' => 'Parlez anglais avec :teacher. Découvrez votre niveau en :minutes minutes.',
            'result_phase' => 'Résultat',
            'level_heading' => 'Votre niveau',
            'level_text' => 'Bravo ! Votre parcours commence ici.',
            'reveal_ms' => 4_000,
        ],
    ],

    /*
    | Messages vocaux préparés (bienvenue, résultat de l'évaluation) : crête de l'audio, en décibels (0 = plein
    | volume). Chaque fichier y est amené à l'enregistrement (App\Support\Speech\Loudness).
    */
    'speech' => [
        // Volume des messages préparés (SpeechLoudness) : sonie des vidéos, crêtes sous peak_db.
        'target_lufs' => -14.0,
        'peak_db' => -1.0,
        // Préparation : plusieurs paragraphes par demande de synthèse vocale (au plus ce nombre de caractères),
        // recoupés au silence comme les vidéos ; 0 : un paragraphe par demande.
        'group_characters' => 1200,
        // Page de bienvenue : volume de lecture (les fichiers sont déjà à −14 LUFS ; un limiteur garde les crêtes).
        'page_gain' => 1.0,
        // Message pas encore prêt quand l'élève touche « Écouter » : texte affiché, léger geste de Teacher Joe,
        // lecture automatique dès qu'il est prêt. Jamais « Préparation du message… ».
        'wait_poll_seconds' => 3,
        'late_after_seconds' => 30,
        'give_up_after_seconds' => 180,
        'messages' => [
            'instant' => 'Un instant…',
            'late' => 'Le message arrive. Vous pouvez le lire juste en dessous : il démarrera tout seul.',
            'unavailable' => 'Le message vocal n\'est pas disponible pour le moment. Vous pouvez le lire juste en dessous.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Formules d'abonnement
    |--------------------------------------------------------------------------
    |
    | La clé (essentiel, intensif, semaine) est enregistrée en base avec chaque
    | abonnement : ne pas la renommer une fois des abonnements vendus.
    | Le nom, les minutes, le prix et la durée sont recopiés dans l'abonnement
    | au moment de l'achat : les modifier ici ne touche que les futurs achats.
    |
    | - daily_minutes : temps par jour, partagé entre la séance orale et « Mes cours »
    | - price         : prix en FCFA
    | - period        : « month » ou « week » (sert au libellé « par mois »)
    | - duration_days : nombre de jours de validité de l'abonnement
    |
    */
    // ORDRE D'AFFICHAGE : les formules sont présentées partout (accueil, /formules, résultat de l'évaluation, paiement,
    // données structurées, fiche du site de Teacher Joe) dans l'ordre de cette liste, du prix le plus bas au plus haut.
    // Pour changer l'ordre, déplacer une formule dans cette liste : rien d'autre à modifier.
    'plans' => [
        'semaine' => [
            'name' => 'Semaine',
            'daily_minutes' => 15,
            'price' => 2000,
            'period' => 'week',
            'duration_days' => 7,
            'badge' => 'Pour essayer',
        ],
        'essentiel' => [
            'name' => 'Essentiel',
            'daily_minutes' => 15,
            'price' => 7500,
            'period' => 'month',
            'duration_days' => 30,
            // Badge affiché sur la carte de la formule, partout (jamais de statistique).
            'badge' => 'Recommandée',
            // Formule mise en avant : badge orange et contour orange de la carte.
            'recommended' => true,
        ],
        'intensif' => [
            'name' => 'Intensif',
            'daily_minutes' => 30,
            'price' => 14000,
            'period' => 'month',
            'duration_days' => 30,
            'badge' => 'Progrès plus rapides',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Coordonnées du centre
    |--------------------------------------------------------------------------
    |
    | Affichées dans le pied de page, sur la page Contact, les attestations et les
    | boutons WhatsApp. Valeurs PAR DÉFAUT : une valeur saisie dans l'administration,
    | page « Réglages » (App\Support\SiteSettings), les remplace ; un champ vide dans
    | les Réglages revient à ces valeurs. Les horaires ne se règlent qu'ici.
    |
    */
    'contact' => [
        'address' => 'Adidogomé, Lycée moderne 2, Lomé, Togo',
        'hours' => 'Du lundi au samedi, de 8 heures à 20 heures',
        'phones' => ['+228 72 24 02 31', '+228 79 74 21 27', '+228 79 16 23 90'],
        'email' => 'contact@talkami.net',
        'whatsapp' => '+228 72 24 02 31',
        // Lien d'invitation du GROUPE WhatsApp (https://chat.whatsapp.com/…), À COMPLÉTER quand il existe.
        // Vide : le bouton WhatsApp de la page 404 ouvre une conversation avec le numéro ci-dessus.
        'whatsapp_group' => env('WHATSAPP_GROUP_URL'),
        // Réseaux de la plateforme (liens publics, sans secret) : pied de page des pages publiques
        // (social_routes, jamais l'accueil, le paiement, l'évaluation ni l'administration) et page Contact.
        // Vide : le lien n'est pas affiché.
        'tiktok' => 'https://www.tiktok.com/@talkami8',
        'whatsapp_channel' => 'https://whatsapp.com/channel/0029VbDtfS2HbFV796odSi0n',
        'social_routes' => ['plans', 'about', 'how', 'courses-help', 'interview', 'guides.*', 'country', 'contact', 'register', 'privacy', 'install'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Fondateur (page « À propos » et données structurées Person)
    |--------------------------------------------------------------------------
    |
    | Uniquement des faits vérifiés, donnés par le fondateur. « bio » : sa phrase (page « À propos »,
    | carte « Qui est derrière … ? » de l'accueil, données structurées) ; vide, elle n'est pas affichée
    | et « php artisan app:check-deployment » le signale. Marqueur :platform = nom de la plateforme. « photo » : chemin dans public/ (carré, WebP).
    | « headline » : ce qui suit le nom sur la carte de l'accueil.
    | « story » : l'histoire vraie de la plateforme, racontée par le fondateur (page « À propos », un
    | paragraphe par ligne) ; marqueurs :platform, :founder (nom) et :price_from (formule la moins chère,
    | « 2 000 FCFA par semaine », lue dans les formules). Aucun chiffre ajouté à ceux qu'il a donnés.
    |
    */
    /*
    |--------------------------------------------------------------------------
    | Édition partenaire (PLATFORM_EDITION=partner)
    |--------------------------------------------------------------------------
    |
    | Site d'un partenaire de Talkami (contrat de partenariat) : même plateforme, mêmes formules et mêmes numéros
    | de paiement Mobile Money. Seulement avec PLATFORM_EDITION=partner, AppServiceProvider remplace les coordonnées
    | (contact) et le responsable des données (privacy) par celles du bloc « partner », et les pages montrent la
    | partenaire (accueil, « À propos », Contact, Club des abonnés). Le fondateur reste Joseph Ahiankonou, qui a
    | conçu Teacher Joe. Les Réglages de l'administration remplacent toujours ces valeurs, champ par champ.
    | Sans la variable : Talkami, inchangé.
    |
    */
    'edition' => env('PLATFORM_EDITION', 'talkami'),

    'partner' => [
        'name' => 'Bossa Ablavi Alipossi',
        'first_name' => 'Ablavi',
        // Accordé : « fondatrice » ; affiché « Bossa Ablavi Alipossi, fondatrice de MUTOVOX ».
        'role' => 'fondatrice',
        'founder_role' => 'Fondatrice',
        // Présentée seule partout (aucune mention de Talkami, décision du fondateur de Talkami, décembre 2026).
        'headline' => 'fondatrice de :platform, entre le Togo et l\'Allemagne',
        'country' => 'Togo',
        'country_code' => 'TG',
        /*
        | Marque de l'édition partenaire, choisie par la partenaire (décembre 2026) : MUTO = le courage (de l'allemand
        | « Mut »), VOX = la voix (latin). Remplace le nom, le slogan, les logos et les icônes de Talkami (AppServiceProvider).
        | Logos et icônes dessinés par tools/brand/partner-brand.py (EN LOCAL). Teacher Joe et Teacher Rose gardent leur nom.
        */
        'brand' => [
            'name' => 'MUTOVOX',
            'short_name' => 'MUTOVOX',
            'tagline' => 'Trouve ta voix, et parle au monde',
            'meaning' => 'MUTO : le courage (de l\'allemand « Mut »). VOX : la voix (latin).',
            'home_title' => 'Anglais, allemand et français avec :teacher',
            'logo' => [
                'header' => 'brand/mutovox/logo-horizontal-320.webp',
                'footer' => 'brand/mutovox/logo-blanc-320.webp',
                'schema' => 'brand/mutovox/logo-vertical.png',
                'pdf' => 'mutovox/logo-blanc.png',
            ],
            'icons' => 'icons/mutovox',
            'favicon' => 'icons/mutovox/favicon.ico',
            'share_image' => 'images/partage-mutovox.jpg',
            'stylesheet' => 'css/mutovox.css',
            'theme_color' => '#0A4F62',
            'background_color' => '#F3F7F8',
            // Couleurs des e-mails et des PDF (App\Support\BrandColors) : bleu nuit → bleu pétrole, orange → corail.
            'colors' => [
                'button' => 'background:#FF6B4A;color:#04262F;',
                '#0E2A5C' => '#0A4F62', '#FF7A1A' => '#FF6B4A', '#F4F6FB' => '#F3F7F8', '#B25512' => '#B8432A',
                '#FFF1E6' => '#FFEAE4', '#51607F' => '#4A5D63', '#5A6B85' => '#4A5D63', '#D6DEEC' => '#D8E3E6',
                '#1E2A3B' => '#10262D', '#EEF2F9' => '#E6EEF0', '#E3E8F3' => '#E3F0F2', '#C9D4E8' => '#BBD7DD',
                '#A0AEC4' => '#7A8C91',
            ],
        ],
        // Professeurs 3D en tenue MUTOVOX (gilet bleu pétrole, cravate et foulard corail : PALETTE=mutovox
        // node tools/teacher3d/build-teacher-joe.mjs), portraits fixes et couleurs du décor de la classe.
        'avatar' => [
            'files' => [
                'model' => 'teacher3d/models/mutovox/teacher-joe.glb',
                'rose' => 'teacher3d/models/mutovox/teacher-rose.glb',
            ],
            'palette' => ['accent' => '#ff6b4a', 'primary' => '#0a4f62', 'board' => '#0d3f4d'],
            'portraits' => [
                'joe' => 'images/mutovox/teacher-joe.webp',
                'rose' => 'images/mutovox/teacher-rose.webp',
                'pensif' => 'images/mutovox/teacher-joe-pensif.webp',
            ],
        ],
        'bio' => 'Mon parcours est marqué par la détermination, l\'adaptabilité et la volonté constante d\'évoluer. Originaire du Togo, j\'ai poursuivi mon développement académique et professionnel en Allemagne, où j\'ai su relever de nouveaux défis, acquérir des compétences et m\'intégrer dans un environnement multiculturel. Mon expérience reflète mon engagement, ma capacité d\'apprentissage et mon ambition de construire un avenir solide. Je reste motivée par de nouveaux objectifs, le développement de mes compétences et la recherche constante de nouvelles opportunités.',
        'photo' => 'images/partenaire-bossa-ablavi-alipossi.webp',
        'contact' => [
            'address' => null,
            'phones' => ['+228 90 69 57 34'],
            'email' => 'tinebossa@gmail.com',
            'whatsapp' => '+228 90 69 57 34',
            // Réseaux de Talkami : jamais sur le site de la partenaire (à remplir quand elle aura les siens).
            'tiktok' => null,
            'whatsapp_channel' => null,
        ],
        'privacy' => [
            'controller' => 'Bossa Ablavi Alipossi',
            'email' => 'tinebossa@gmail.com',
            'phone' => '+228 90 69 57 34',
        ],
    ],

    'founder' => [
        'name' => 'Joseph Ahiankonou',
        // Plateforme qu'il a fondée : vide = le nom du site. Édition partenaire : tout ce bloc est remplacé par la
        // partenaire (AppServiceProvider).
        'platform' => null,
        'role' => 'Fondateur',
        'headline' => 'coach et formateur à Lomé',
        'city' => 'Lomé',
        'country' => 'Togo',
        'country_code' => 'TG',
        'bio' => 'J\'ai créé :platform pour que chaque francophone puisse enfin oser parler anglais, depuis son téléphone, sans gêne.',
        'photo' => 'images/fondateur-joseph-ahiankonou.webp',
        'story' => [
            ':founder voulait apprendre à parler anglais. Un cours privé lui coûtait 350 000 FCFA pour six mois.',
            'Il a donc conçu :platform : un professeur d\'anglais disponible chaque jour sur le téléphone, qui fait parler anglais à l\'oral, du débutant au niveau avancé, avec des formules à partir de :price_from.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Numéros de téléphone
    |--------------------------------------------------------------------------
    |
    | Les numéros sont enregistrés au format international (+22890123456).
    | Un numéro saisi sans indicatif et de la longueur locale attendue reçoit
    | l'indicatif par défaut.
    |
    */
    'phone' => [
        'default_country_code' => env('PHONE_DEFAULT_COUNTRY_CODE', '228'),
        'local_length' => (int) env('PHONE_LOCAL_LENGTH', 8),
    ],

];
