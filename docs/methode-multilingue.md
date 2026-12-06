# Méthode multilingue : anglais, allemand et français

Ce document complète `docs/methode-teacher-joe.md` (méthode d'origine, anglais pour francophones). Il explique
comment la même méthode s'applique à TROIS langues apprises et TROIS langues d'interface, et sur quelles
recherches les choix reposent. Il est écrit pour l'édition de Mme Bossa Ablavi Alipossi (décembre 2026).

## 1. Ce que le site propose

| Langue du site (et des explications) | Langues qu'on peut y apprendre |
|---|---|
| Français | anglais (paire d'origine, inchangée), allemand |
| Anglais | français, allemand |
| Allemand | français, anglais |

On n'apprend jamais la langue de son interface (`config/languages.php` → `pairs`). La langue apprise se choisit à
l'inscription et se change jusqu'à l'évaluation gratuite (« Mon compte » → « Mes langues ») ; la langue du site se
change à tout moment (sélecteur en haut des pages, ou « Mon compte »).

## 2. Une seule méthode, adaptée à la paire de langues

La méthode de Teacher Joe (leçon, pratique guidée, conversation, bilan ; correction qui fait chercher l'élève ;
révision espacée ; l'élève parle le plus) n'est PAS réécrite pour chaque langue : les consignes d'origine sont
adaptées par `App\Support\Languages\LanguagePair` :

- les noms de langue sont échangés en une seule passe (« English » = la langue apprise, « French » = la langue de
  l'élève) ;
- le bloc de l'anglais américain est remplacé par la norme de la langue apprise (`languages.standard` : allemand
  standard d'Allemagne, français de France ; une forme autrichienne, suisse, belge, canadienne ou africaine n'est
  jamais une faute) ;
- un court préambule dit au professeur comment lire les phrases modèles et la fiche du site ;
- la voix : chaque langue dite comme par un natif (`LanguagePair::speakingVoice`).

Avec la paire d'origine (site en français, anglais appris), rien n'est touché : Teacher Joe reçoit exactement ce
qu'il recevait (`tests/Feature/Teachers/TeacherJoeUnchangedTest.php`).

## 3. Ce que dit la recherche, et ce que nous en faisons

### 3.1 La correction : faire chercher plutôt que redonner

- Lyster et Saito (2010), méta-analyse de 15 études en classe (827 apprenants) : la correction orale a des effets
  durables ; les effets sont plus grands pour les **incitations** (l'élève est amené à se corriger lui-même) que pour
  les **reformulations** (le professeur redit la bonne forme), surtout pour la parole libre.
- Ammar et Spada (2006) : les apprenants **débutants** profitent nettement plus des incitations ; les avancés
  profitent autant des deux.
- Mackey et Goo (2007) : effets plus forts en laboratoire qu'en classe, d'où l'intérêt des études en classe.

**Ce que fait le professeur** (`teacher.correction`, toutes les paires) : un indice d'abord, la bonne forme
seulement si l'élève ne trouve pas, puis la phrase entière redite ; une ou deux erreurs qui gênent la
compréhension, jamais une liste ; en conversation libre, correction différée au retour sur la langue.

### 3.2 La langue de l'élève : un filet de sécurité, pas la langue du cours

Le cours se fait dans la langue apprise, au niveau de l'élève ; la langue de l'élève sert à débloquer (échelle de
« WHEN THE LEARNER DOES NOT UNDERSTAND » : langue apprise plus simple, puis courte explication dans la langue de
l'élève, puis retour à la langue apprise). Les questions de vérification se posent dans la langue de l'élève et
la réponse se donne dans la langue apprise. Les questions pratiques sur le site sont toujours répondues dans la
langue de l'élève.

### 3.3 Les difficultés propres à chaque paire

- **Francophones qui apprennent l'allemand** (Trouvain et al. 2016 ; Fauth et al. 2014, Université de la Sarre) :
  la longueur des voyelles (Staat / Stadt), qui ne distingue pas les mots en français ; les voyelles arrondies
  (ü, ö) ; les lettres qui se lisent autrement (z = [ts], au = [aʊ]) ; le h aspiré. En grammaire : les cas
  (articles et adjectifs possessifs), la place du verbe, le genre des noms.
- **Germanophones qui apprennent le français** (mêmes corpus) : les consonnes finales muettes, les voyelles
  nasales (an / on / in), la liaison, l'accent régulier sur chaque syllabe.
- **Anglophones qui apprennent le français** : peu d'études trouvées ; le programme suit les difficultés connues
  des enseignants (genre, nasales, « u » / « ou », accord du participe, « tu » et « vous »).

Ces difficultés sont dans les programmes officiels (`resources/curriculum/de/` et `fr/`, champ `pitfalls` de chaque
unité) et deviennent le « piège du jour » au tableau.

### 3.4 Ce que font les meilleurs professeurs virtuels (2026)

Les comparatifs publics (Langua, Praktika, Speak, TalkPal) relèvent : un professeur qui **se souvient** des
objectifs et des erreurs de l'élève, une pratique orale **rassurante** pour les timides, des réponses rapides, et
une mise en garde : un grand nombre de langues proposées ne veut pas dire la même profondeur dans chaque langue.

**Ce que nous en faisons** : trois langues seulement, chacune avec un vrai programme A1 à C2 (12 unités par
niveau), les erreurs à revoir gardées d'une séance à l'autre, le rappel de la veille et la révision espacée, et le
même professeur, patient, dans toutes les paires.

## 4. Ce qui reste volontairement identique

Prix, formules, paiement par Mobile Money (mêmes numéros que Talkami, contrat de partenariat), temps du jour partagé,
évaluation gratuite de 5 minutes, séance d'essai, « Mes cours », attestation de niveau, administration.

## 5. Limites connues

- Les notes du programme sont écrites en français ou en anglais ; pour un site en allemand, elles sont traduites
  une fois par le modèle texte, après la réponse (`App\Support\Curriculum\UnitTranslations`), puis gardées.
- Les messages vocaux (bienvenue, résultat) d'une nouvelle paire sont préparés par `app:prepare-voice` dès qu'un
  élève de cette paire a un accès : en attendant, le texte s'affiche.
- Les vidéos de promotion et du Club restent en anglais pour francophones.

## Sources

- Lyster, R., & Saito, K. (2010). Oral feedback in classroom SLA: A meta-analysis. *Studies in Second Language
  Acquisition*, 32(2).
- Ammar, A., & Spada, N. (2006). One size fits all? Recasts, prompts, and L2 learning. *Studies in Second Language
  Acquisition*, 28(4).
- Mackey, A., & Goo, J. (2007). Interaction research in SLA: A meta-analysis and research synthesis.
- Trouvain, J., et al. (2016). The IFCASL corpus of French and German non-native and native read speech;
  Fauth, C., et al. (2014). Segmental difficulties in French learners of German (Université de la Sarre).
- Comparatifs publics des applications de pratique orale (StoryLearning, Promova, Upskillist, 2026) : lus avec
  prudence, plusieurs ont des liens commerciaux.
