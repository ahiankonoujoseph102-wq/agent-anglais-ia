<?php

/*
| VIDÉOS DE PRÉSENTATION de l'ÉDITION PARTENAIRE (PLATFORM_EDITION=partner, MUTOVOX), à la place de
| resources/videos/presentations.php (App\Support\Videos\PresentationScripts::definitions). Mêmes règles d'écriture
| et mêmes repères (:teacher, :platform, :site, :name_…, :price_…, :assessment_minutes…) : voir ce fichier.
|
| - « mutovox » : tout le site en quelques minutes, pour les visiteurs (page « Comment ça marche »).
| - « proprietaire » : vidéo de LIVRAISON pour la propriétaire (Mme Bossa Ablavi Alipossi) : son site, son
|   administration, ce qu'elle peut changer elle-même, les moyens de paiement, comment le faire connaître. Jamais
|   publiée : téléchargée depuis la page « Vidéos » de l'administration.
|
| Seulement des faits vérifiés dans le code. Moyens de paiement : les numéros affichés sont ceux de départ, facultatifs,
| remplaçables dans « Réglages » ; toute autre solution de paiement se décide avec Joseph (jamais promise ici).
*/

return [

    'mutovox' => [
        'title' => ':platform en 5 minutes',
        'caption' => 'Comment marche :platform, de l\'inscription à l\'attestation : je vous montre tout, écran par écran.',
        'hashtags' => ['#anglais', '#allemand', '#apprendrelanglais', '#deutschlernen', '#togo'],
        'segments' => [
            ['shot' => 'full', 'scene' => 'prepare.home', 'text' => 'Bonjour ! Je suis :teacher, professeur sur *:platform*.'],
            ['shot' => 'full', 'scene' => 'wait', 'text' => 'Avec :platform, vous apprenez à *parler* une langue, à l\'oral, depuis votre téléphone.'],
            ['shot' => 'full', 'scene' => 'wait', 'text' => 'En quelques minutes, je vous montre tout le site, étape par étape.'],
            ['shot' => 'screen', 'scene' => 'partner.home', 'chapter' => 'Bienvenue', 'text' => 'Voici l\'accueil de :platform. Le grand bouton lance votre *évaluation gratuite*.'],
            ['shot' => 'screen', 'scene' => 'partner.languages', 'chapter' => 'Les langues', 'text' => 'Depuis le français, vous apprenez l\'*anglais* ou l\'*allemand*. Le site existe aussi *en anglais et en allemand*.'],
            ['shot' => 'screen', 'scene' => 'partner.switch', 'text' => 'Changez la langue du site en bas de chaque page : *français, English, Deutsch*.'],
            ['shot' => 'screen', 'scene' => 'partner.teachers', 'chapter' => 'Deux professeurs', 'text' => 'Deux professeurs au choix : *moi, :teacher*, ou *Teacher Rose*. Même méthode, même programme.'],
            ['shot' => 'screen', 'scene' => 'partner.course', 'chapter' => 'Une séance', 'text' => 'Chaque séance a *quatre temps* : la leçon au tableau, la pratique, la conversation, puis le bilan.'],
            ['shot' => 'screen', 'scene' => 'partner.levels', 'text' => 'Six niveaux, de *A1 à C2*, chacun avec un programme de *:units unités*.'],
            ['shot' => 'screen', 'scene' => 'partner.register', 'chapter' => 'Créer un compte', 'text' => 'Pour commencer, créez votre compte : choisissez la *langue que vous voulez apprendre*.'],
            ['shot' => 'screen', 'scene' => 'partner.register.fill', 'text' => 'Puis votre *nom*, votre *pays*, votre *numéro de téléphone*, votre *e-mail* et un *mot de passe*.'],
            ['shot' => 'screen', 'scene' => 'partner.register.submit', 'text' => 'Touchez « *Créer mon compte* » : votre compte est prêt, et vous arrivez dans « *Mon espace* ».'],
            ['shot' => 'screen', 'scene' => 'dashboard.assessment', 'chapter' => 'Évaluation gratuite', 'text' => 'Ensuite, l\'*évaluation orale gratuite* : *:assessment_minutes minutes* avec moi, une seule fois par compte.'],
            ['shot' => 'screen', 'scene' => 'assessment.intro', 'text' => 'Touchez « *Commencer* », puis « *Autoriser* » quand le téléphone demande le micro.'],
            ['shot' => 'screen', 'scene' => 'assessment.talk', 'medallion' => false, 'text' => 'Je vous pose des questions, à votre niveau. Si vous ne comprenez pas, dites-le-moi, *même en français*.'],
            ['shot' => 'screen', 'scene' => 'assessment.verdict', 'medallion' => false, 'text' => 'Je vous annonce votre *niveau*, puis une petite leçon sur *vos propres erreurs*.'],
            ['shot' => 'screen', 'scene' => 'assessment.questions', 'medallion' => false, 'text' => 'Vous pouvez ensuite me poser jusqu\'à *:questions_max questions*. Tout dure *:assessment_total minutes au plus*.'],
            ['shot' => 'screen', 'scene' => 'result.level', 'chapter' => 'Votre niveau', 'text' => 'Votre niveau et mon avis restent sur la *page de résultat*. Ensuite, essayez un vrai cours : *:trial_minutes minutes offertes*, une fois par compte.'],
            ['shot' => 'screen', 'scene' => 'plans.semaine', 'chapter' => 'Les formules', 'text' => '*:name_semaine* : *:price_semaine* pour :days_semaine jours, :minutes_semaine minutes par jour.'],
            ['shot' => 'screen', 'scene' => 'plans.essentiel', 'text' => '*:name_essentiel* : *:price_essentiel* pour :days_essentiel jours, :minutes_essentiel minutes par jour.'],
            ['shot' => 'screen', 'scene' => 'plans.intensif', 'text' => '*:name_intensif* : *:price_intensif* pour :days_intensif jours, :minutes_intensif minutes par jour.'],
            ['shot' => 'screen', 'scene' => 'pay.method', 'chapter' => 'Payer', 'text' => 'Vous payez par *Mobile Money* : :pay_countries. Touchez votre *moyen de paiement*.'],
            ['shot' => 'screen', 'scene' => 'pay.step1', 'text' => '*Étape un* : copiez le numéro et vérifiez le *nom du titulaire*.'],
            ['shot' => 'screen', 'scene' => 'pay.step2', 'text' => '*Étape deux* : envoyez le *montant exact*, puis faites une *capture d\'écran* de la confirmation.'],
            ['shot' => 'screen', 'scene' => 'pay.send', 'text' => '*Étape trois* : revenez ici et envoyez votre capture.'],
            ['shot' => 'screen', 'scene' => 'pay.outcomes', 'text' => 'Si votre capture est *bien lue*, vous pouvez *commencer tout de suite*. Sinon, *notre équipe vérifie*.'],
            ['shot' => 'screen', 'scene' => 'pay.abroad', 'text' => 'Dans un autre pays ? Écrivez-nous sur *WhatsApp* : nous vous expliquons comment vous abonner.'],
            ['shot' => 'screen', 'scene' => 'welcome.page', 'chapter' => 'Votre programme', 'text' => 'Après le paiement, je vous souhaite la *bienvenue*, puis vous répondez à *quatre petits écrans* sur vos objectifs.'],
            ['shot' => 'screen', 'scene' => 'program.show', 'text' => 'Le site construit alors votre *programme personnel*, leçon par leçon.'],
            ['shot' => 'screen', 'scene' => 'lesson.board', 'chapter' => 'La séance du jour', 'medallion' => false, 'text' => 'Chaque jour, votre *séance* vous attend : j\'enseigne d\'abord *au tableau*, puis on pratique et on parle.'],
            ['shot' => 'screen', 'scene' => 'lesson.timer', 'medallion' => false, 'text' => 'Je vous préviens avant la fin, et le site arrête la séance quand votre temps du jour est fini.'],
            ['shot' => 'screen', 'scene' => 'lesson.record', 'medallion' => false, 'text' => 'Vous pouvez même *enregistrer votre séance* en vidéo. Elle reste sur votre téléphone.'],
            ['shot' => 'screen', 'scene' => 'history.show', 'chapter' => 'Mes séances', 'text' => 'Dans « *Mes séances* », retrouvez vos *résumés*, vos *devoirs* et vos *erreurs à revoir*.'],
            ['shot' => 'screen', 'scene' => 'attestation.show', 'chapter' => 'L\'attestation', 'text' => 'À la fin d\'un niveau, un *bilan oral*. Réussi, il vous donne une *attestation de niveau*, vérifiable en ligne.'],
            ['shot' => 'screen', 'scene' => 'help.whatsapp', 'chapter' => 'Besoin d\'aide ?', 'text' => 'Une question ? La page *Contact* et le bouton *WhatsApp* sont là pour vous.'],
            ['shot' => 'screen', 'scene' => 'install.page', 'text' => 'Et *installez l\'application* : :platform sera sur l\'écran d\'accueil de votre téléphone.'],
            ['shot' => 'full', 'scene' => 'wait', 'text' => 'Alors, prêt à parler ? Commencez par l\'*évaluation orale gratuite* de :assessment_minutes minutes.'],
            ['shot' => 'full', 'scene' => 'wait', 'closing' => true, 'text' => 'Rendez-vous sur *:site*. À tout de suite !'],
        ],
    ],

    'proprietaire' => [
        'title' => 'Votre plateforme :platform',
        'caption' => 'Vidéo de livraison pour la propriétaire de :platform : le site, l\'administration et ce que vous pouvez changer vous-même.',
        'hashtags' => [],
        'voice_style' => 'Lis en français comme un professeur chaleureux et respectueux qui présente à sa directrice la plateforme construite pour elle : clair, posé, souriant, à un rythme naturel. Les noms anglais avec une prononciation américaine.',
        'segments' => [
            ['shot' => 'full', 'scene' => 'prepare.home', 'text' => 'Bonjour *Madame Bossa* ! Je suis :teacher, professeur sur votre plateforme *:platform*.'],
            ['shot' => 'full', 'scene' => 'wait', 'text' => 'Félicitations : votre site est *en ligne*. Joseph l\'a construit pour vous, et je suis là pour vous le présenter.'],
            ['shot' => 'full', 'scene' => 'wait', 'text' => 'Dans cette vidéo, je vous montre votre site, votre *administration*, et tout ce que vous pouvez faire vous-même.'],
            ['shot' => 'screen', 'scene' => 'partner.home', 'chapter' => 'Votre site', 'text' => 'Votre site est à l\'adresse *:site*, avec votre nom, vos couleurs et votre logo.'],
            ['shot' => 'screen', 'scene' => 'partner.languages', 'text' => 'Vos élèves apprennent l\'*anglais*, l\'*allemand* ou le *français*. Le site parle *trois langues*.'],
            ['shot' => 'screen', 'scene' => 'partner.teachers', 'text' => 'Deux professeurs au choix : *Teacher Rose* et moi. Chaque élève choisit, et peut changer chaque jour.'],
            ['shot' => 'screen', 'scene' => 'partner.about', 'chapter' => 'C\'est vous', 'text' => 'Sur « *À propos* » et « *Contact* », c\'est *vous* que les visiteurs découvrent : votre photo, votre parcours, votre numéro.'],
            ['shot' => 'screen', 'scene' => 'partner.register', 'chapter' => 'Le parcours', 'text' => 'Un élève crée son compte, choisit sa langue, puis passe l\'*évaluation orale gratuite* avec moi.'],
            ['shot' => 'screen', 'scene' => 'plans.essentiel', 'text' => 'Il choisit une formule : *:price_semaine* la semaine, *:price_essentiel* ou *:price_intensif* le mois.'],
            ['shot' => 'screen', 'scene' => 'pay.step2', 'text' => 'Il paie par *Mobile Money*, puis envoie seulement la *capture d\'écran* de la confirmation.'],
            ['shot' => 'full', 'scene' => 'wait', 'chapter' => 'Votre administration', 'text' => 'Maintenant, votre espace à vous. Connectez-vous avec *votre numéro* : vous arrivez directement dans l\'*administration*.'],
            ['shot' => 'screen', 'scene' => 'admin.payments', 'chapter' => 'Les paiements', 'text' => 'Chaque capture arrive dans « *Paiements en attente* » : le montant lu, le numéro, et *six vérifications*.'],
            ['shot' => 'screen', 'scene' => 'admin.payment.decide', 'text' => 'Si tout est juste, l\'élève a déjà un *accès de vingt-quatre heures*. Vous touchez « *Valider* », ou « *Refuser* » si quelque chose ne va pas.'],
            ['shot' => 'screen', 'scene' => 'admin.alerts', 'chapter' => 'Les alertes', 'text' => 'Dans « *Alertes* », touchez « *Recevoir les alertes sur ce téléphone* » : vous êtes prévenue à *chaque nouveau paiement*, aussi par e-mail.'],
            ['shot' => 'screen', 'scene' => 'admin.settings.pay', 'chapter' => 'Vos réglages', 'text' => 'Dans « *Réglages* », les *numéros Mobile Money* où vos élèves envoient l\'argent.'],
            ['shot' => 'screen', 'scene' => 'admin.settings.pay', 'text' => 'Les numéros affichés aujourd\'hui sont ceux *de départ*, mis en place avec Joseph. Ils sont *facultatifs*.'],
            ['shot' => 'screen', 'scene' => 'admin.settings.fields', 'text' => 'Pour mettre *vos propres numéros*, écrivez-les ici, puis touchez « *Enregistrer* » en bas de la page. Un champ vide revient au numéro de départ.'],
            ['shot' => 'full', 'scene' => 'wait', 'text' => 'Une autre solution de paiement, ou un partenariat pour les paiements ? *Décidez-en avec Joseph* : il adaptera le site.'],
            ['shot' => 'screen', 'scene' => 'admin.settings.contact', 'text' => 'Plus bas, vos *coordonnées* : téléphone, e-mail, WhatsApp et horaires. Elles s\'affichent sur tout le site.'],
            ['shot' => 'screen', 'scene' => 'admin.users', 'chapter' => 'Vos élèves', 'text' => 'Dans « *Inscrits* », tous vos élèves : leur pays, leur niveau, leur formule. Touchez un nom pour ouvrir sa fiche.'],
            ['shot' => 'screen', 'scene' => 'admin.user.tools', 'text' => 'Sur la fiche : un *mot de passe provisoire* s\'il l\'a oublié, et « *Offrir un accès* » gratuit pour une démonstration.'],
            ['shot' => 'screen', 'scene' => 'admin.user.assistant', 'chapter' => 'Votre équipe', 'text' => 'Vous pouvez aussi *nommer un assistant* : il valide les paiements à votre place, sans voir vos réglages.'],
            ['shot' => 'screen', 'scene' => 'admin.subscribers', 'chapter' => 'Vos abonnés', 'text' => '« *Abonnés payants* » montre les formules en cours, leur fin, et un bouton *WhatsApp* pour relancer.'],
            ['shot' => 'screen', 'scene' => 'admin.follow', 'text' => '« *Suivi des élèves* » vous dit qui a fait sa séance *aujourd\'hui*, et qui ne l\'a pas encore faite.'],
            ['shot' => 'screen', 'scene' => 'admin.reviews', 'chapter' => 'Avis et coûts', 'text' => 'Dans « *Avis* », vous publiez les avis de vos élèves, et vous pouvez leur *répondre*.'],
            ['shot' => 'screen', 'scene' => 'admin.usage', 'text' => '« *Consommation* » montre les minutes de séance et leur *coût estimé*.'],
            ['shot' => 'full', 'scene' => 'wait', 'chapter' => 'Avec Joseph', 'text' => 'Les *prix*, les *formules* et les textes du site se changent avec *Joseph*. Il reste à vos côtés pour chaque amélioration.'],
            ['shot' => 'screen', 'scene' => 'partner.ambassadors', 'chapter' => 'Faire connaître', 'text' => 'Pour faire connaître :platform : le programme d\'*ambassadeurs*. Chaque ambassadeur a son lien, et gagne une *commission* sur le premier paiement.'],
            ['shot' => 'screen', 'scene' => 'partner.how', 'text' => 'Partagez le lien de votre site, la page « *Comment ça marche* » et sa vidéo, sur WhatsApp, TikTok et Facebook.'],
            ['shot' => 'full', 'scene' => 'wait', 'text' => 'Et invitez vos premiers élèves à laisser un *avis* : c\'est la meilleure publicité.'],
            ['shot' => 'full', 'scene' => 'wait', 'text' => 'Madame Bossa, merci pour votre confiance. Teacher Rose et moi, nous sommes *prêts à enseigner* !'],
            ['shot' => 'full', 'scene' => 'wait', 'closing' => true, 'text' => 'Bonne réussite avec *:platform*, sur *:site*.'],
        ],
    ],
];
