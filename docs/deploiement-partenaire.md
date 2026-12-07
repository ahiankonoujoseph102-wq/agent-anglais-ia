# Mettre en ligne MUTOVOX, l'édition de Mme Bossa Ablavi Alipossi (Laravel Cloud)

Ce guide complète `docs/deploiement-laravel-cloud.md` (le guide complet, pas à pas, pour téléphone). Il ne dit que
ce qui CHANGE pour l'édition partenaire : anglais, allemand et français, site en trois langues, coordonnées de
Mme Bossa, mêmes formules et mêmes numéros de paiement Mobile Money que Talkami (contrat de partenariat).

## 1. Le code à déployer

Le code est sur la branche `ccr-964d8305-elz66w` du dépôt `ahiankonoujoseph102-wq/agent-anglais-ia`.

- **Le plus simple** : Joseph ajoute Mme Bossa comme collaboratrice du dépôt sur GitHub (Settings, Collaborators),
  ou crée un dépôt à son nom avec cette branche comme branche principale ; elle relie ce dépôt à SON compte
  Laravel Cloud (guide complet, étapes 2 et 3), branche de l'environnement = la branche de son édition.
- Ne jamais déployer cette branche sur l'application de Talkami : elle est faite pour l'édition partenaire.

## 2. Les variables qui changent (Settings, General, Environment variables)

Toutes les variables du guide complet (étape 7) restent valables. Ajoutez ou changez :

| Variable | Valeur | Pourquoi |
|---|---|---|
| `PLATFORM_EDITION` | `partner` | Coordonnées, responsable des données et carte de Mme Bossa (config/platform.php → partner) |
| `PLATFORM_LOCALES` | `fr,en,de` | Les trois langues du site (valeur par défaut) |
| `PLATFORM_DEFAULT_LOCALE` | `fr` | Langue d'un visiteur qui n'a rien choisi (valeur par défaut) |
| `APP_URL` | l'adresse de SON site, en `https://` | Liens, référencement, e-mails |
| `REDIRECT_FROM_HOSTS` | vide | Aucune ancienne adresse à rediriger |
| `GEMINI_API_KEY` (et `_2`, `_3`) | SES clés Google | Voix et intelligence du professeur ; jamais celles de Talkami |
| `OPENAI_API_KEY` | SA clé, facultative | Secours payant |
| `MAIL_*`, `ADMIN_ALERT_EMAIL`, `ADMIN_RECOVERY_EMAIL` | SON service d'envoi et SON adresse | Alertes de paiement, documents de révision, récupération de l'administratrice |
| `WHATSAPP_GROUP_URL` | lien de SON groupe, facultatif | Bouton WhatsApp de la page 404 |
| `GOOGLE_SITE_VERIFICATION` | SA balise Search Console, facultative | Référencement |

Ne collez JAMAIS une clé dans une conversation ni dans le dépôt : uniquement dans Laravel Cloud.

## 3. Ce qui est déjà prêt dans le code

- **Langues** : site en français, anglais et allemand (sélecteur en haut de chaque page). On apprend l'anglais ou
  l'allemand depuis le français ; le français ou l'allemand depuis l'anglais ; le français ou l'anglais depuis
  l'allemand. Programmes officiels A1 à C2 dans les trois langues (`resources/curriculum/`, `de/`, `fr/`).
- **Coordonnées affichées** (avec `PLATFORM_EDITION=partner`) : e-mail tinebossa@gmail.com, téléphone et WhatsApp
  +228 90 69 57 34, sans adresse de bureau ; responsable des données : Bossa Ablavi Alipossi (page
  « Confidentialité »). Tout se change sans redéployer dans « Réglages » de l'administration.
- **Nom : MUTOVOX** (choisi par Mme Bossa : MUTO = le courage, de l'allemand « Mut » ; VOX = la voix, en latin),
  slogan « Trouve ta voix, et parle au monde » (« Find your voice. Speak the world. »). Avec
  `PLATFORM_EDITION=partner`, le site prend tout seul ce nom, ce slogan, ses logos, ses icônes (onglet, application
  installée), son image de partage et le logo des PDF (`config/platform.php` → `partner.brand`). Ne PAS régler
  `PLATFORM_NAME`. Logos et icônes : ceux fournis par Mme Bossa (bleu pétrole et corail, originaux dans
  `docs/brand/mutovox/`), préparés par `tools/brand/partner-brand.py` (à relancer en local pour les changer). Couleurs
  du site, des e-mails et des PDF : bleu pétrole et corail, automatiquement (`public/css/mutovox.css`).
  Teacher Joe et Teacher Rose portent aussi la tenue MUTOVOX (gilet bleu pétrole, cravate et foulard corail),
  en séance, sur les portraits du site et dans les vidéos ; rien à régler. Accueil et
  « À propos » : la version de toutes les langues, aussi en français. Teacher Joe et Teacher Rose gardent leur nom.
  Le fichier `public/favicon.ico` reste celui de Talkami (les pages annoncent celui de MUTOVOX) : pour Google, il
  faut quelques jours.
- **Sa carte** (photo, présentation qu'elle a écrite, « fondatrice de MUTOVOX, entre le Togo et l'Allemagne ») : accueil, « À propos », Contact (« Ablavi vous répond »),
  mot du Club des abonnés. Elle est aussi présentée partout comme fondatrice et conceptrice de Teacher Joe (« À propos »,
  pied de page, données structurées, réponse du professeur) : aucune mention de Talkami ni de Joseph Ahiankonou.
- **Paiement** : mêmes formules, mêmes prix et mêmes numéros Mobile Money que Talkami. Les prix sont en francs
  CFA ; sur le site en anglais ou en allemand, l'équivalent en euros est écrit à côté (taux fixe 655,957).
  Hors des quatre pays de paiement (Togo, Burkina Faso, Bénin, Côte d'Ivoire), l'élève écrit sur WhatsApp et
  l'administratrice ouvre l'accès avec « Offrir un accès ».
- **Club des abonnés** : aucun lien de groupe au départ ; elle colle le lien de SON groupe dans « Réglages »,
  « Club des abonnés ».

## 4. Après le premier déploiement

1. Commandes de déploiement (guide complet, étape 4) : `php artisan migrate --force` puis
   `php artisan app:prepare-voice`.
2. Créer son compte administratrice : guide complet, étape 10 (`php artisan app:create-admin --no-interaction`
   avec `ADMIN_PHONE` et `ADMIN_PASSWORD` temporaires).
3. Activer le planificateur (étape 9).
4. Contrôle : `php artisan app:check-deployment`.
5. Essayer, depuis un téléphone : inscription avec chaque langue du site, une évaluation gratuite en allemand
   (site en français), une en français (site en anglais), le paiement d'une formule.

## 5. Les messages vocaux des nouvelles langues

Les messages de bienvenue et du résultat de l'évaluation sont préparés par `php artisan app:prepare-voice`
(toutes les 10 minutes). Pour une paire de langues nouvelle (par exemple un élève au site en anglais qui apprend
le français), ils sont préparés dès que le premier élève de cette paire a un accès ; en attendant, le texte
s'affiche à l'écran et la page reste utilisable.
