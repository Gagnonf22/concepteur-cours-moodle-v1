---
name: concepteur-cours-moodle-v1
description: Créer un cours Moodle, le concevoir, le réviser ou examiner une sauvegarde .mbz. Utiliser pour préparer le parcours et les maquettes, une vidéo interactive H5P, un test, un devoir, une attestation ou la rétroaction ; choisir les activités, configurer le suivi et vérifier une restauration. Fournit des procédures et des outils de fabrication et de vérification, exploitables dans un Moodle de développement autorisé ou hors ligne ; leur portée est précisée par capacité.
---

# Construire des cours Moodle

Transformer le besoin en un cours modifiable et vérifiable. Adapter la forme aux objectifs et au public : une vidéo interactive, un devoir, un Livre et un test natif répondent à des besoins différents.

Pour créer un cours, appliquer la [démarche de cocréation](references/conception-cours.md) et le [modèle de base](references/modele-cours-de-base.md) : socle commun, activités de sections adaptées aux objectifs. La personne responsable valide chaque phase ; le plan justifie les choix et écarts au socle et distingue fabrication par la skill et création manuelle dans Moodle. Une petite modification ou un essai de composants reprend seulement les phases pertinentes ; ne pas le juger comme un cours achevé. Si le projet désigne un cours de référence approuvé, reprendre par défaut sa direction et son attestation.

**Cinq passes :** 1. Conception → 2. Brouillon fonctionnel, construit et vérifié dans l'atelier s'il existe, puis parcouru et commenté par la personne responsable → 3. Maquettes UX à partir du contenu validé et des captures → 4. Finalisation → 5. Essai. La mise en production est une opération distincte, autorisée pour sa cible. À chaque passage, annoncer **ce qui est prêt, ce qui reste provisoire, la validation attendue et la suite** ; attendre cette validation avant la passe suivante. La finition visuelle vient après le brouillon utilisable, en conservant lisibilité et accessibilité de base dès le départ.

La construction attend la validation du tableau obligatoire de phase 1, une ligne par activité ou ressource. Tout changement d’outil ultérieur revient à la personne responsable avant exécution ; voir [la démarche](references/conception-cours.md).

Les validations humaines portent sur les choix pédagogiques, les changements significatifs de contenu, d'activité ou d'achèvement, la direction visuelle et la mise en production. À l'intérieur d'une passe, les opérations techniques déjà autorisées — construire, restaurer, parcourir, mesurer, diagnostiquer, corriger un défaut technique, reconstruire — s'enchaînent sans validation par itération ; le bilan de passe les résume. Corriger seulement les défauts réellement constatés. Signaler toute incapacité, erreur, limite ou contradiction au lieu de la contourner en silence.

## Commencer

**Choisir l'atelier.** Relever les moyens réellement disponibles et autorisés pour ce projet : Moodle de développement ou de test, PHP CLI, navigateur automatisable, service ou connecteur, FFmpeg. Les consignes du projet ou de l'environnement (son `CLAUDE.md`, `AGENTS.md` ou équivalent) désignent l'instance autorisée, qui la démarre et ce qui peut y être créé ; les suivre. Voir l'[exemple de consignes d'atelier](assets/exemple-consignes-atelier.md).

- **Atelier disponible :** l'exploiter pleinement. Construire, restaurer dans un cours distinct, parcourir sous compte apprenant de test, vérifier, corriger et reconstruire, puis livrer le `.mbz` et ses compléments pour l'essai sur le site cible. Chaque outil garde ses conditions propres : les scripts PHP fournis n'agissent que sur une instance en boucle locale ; voir [leurs conditions](references/automatisation.md).
- **Sans atelier :** ne jamais demander d'installer, de démarrer ou de transporter un serveur Moodle. Préparer hors ligne les livrables réellement réalisables, puis guider leur import dans un cours de test du Moodle existant, avec fiche d'essai ; recueillir les observations et corriger. Sans voie de fabrication pour une fonction, annoncer la limite et fournir ressources et opérations manuelles, sans promettre un `.mbz` autonome. Voir [le parcours d'import](references/sauvegardes.md#parcours-utilisateur-sans-serveur-local).

Un succès dans l'atelier s'annonce « vérifié en instance de développement » : le rendu et le parcours restent à valider sur le site cible, dont le thème et les composants peuvent différer.

Créer ou reprendre un dossier de projet propre au cours, distinct de la skill : sources, `DECISIONS.md` et `ROADMAP.md`. Réutiliser son organisation existante. Reprendre le plan, les décisions et les sources déjà présents dans le projet. Identifier la demande : concevoir, fabriquer un contenu, intervenir dans Moodle, examiner une sauvegarde ou corriger un problème. Ne charger que la référence utile ci-dessous.

Pour une intervention dans Moodle, relever version, rôle, format, thème et composants nécessaires à cette intervention. Pour un travail hors ligne, consigner les inconnues qui affecteront l'import ; ne pas exiger un accès au site pour rédiger un plan ou fabriquer un média.

Choisir la voie réellement disponible : atelier, préparation de fichiers ou retouche de copie ; interface ou service du site cible uniquement si l'intervention y est autorisée. La présence d'un composant dans une sauvegarde ne prouve pas qu'un outil peut le créer sur le site cible.

## Trouver la bonne procédure

| Besoin | Lire seulement ce qui s'applique |
|---|---|
| Concevoir un cours, choisir sa structure et ses activités | [conception-cours.md](references/conception-cours.md) ; [outil de choix](references/modele-cours-de-base.md#choisir-les-activités) |
| Organiser une section, ses titres, médias et actions selon KISS | [concevoir-section.md](references/concevoir-section.md) |
| Savoir ce qui est déjà automatisé et choisir la voie de réalisation | [capacites.md](references/capacites.md) |
| Créer sections, Pages, Livres, fichiers ou navigation | [structure-ressources.md](references/structure-ressources.md) |
| Encoder une vidéo, préparer un VTT, construire Interactive Video ou Question Set | [chaine-video-h5p.md](references/chaine-video-h5p.md) |
| Intégrer un H5P dans une section et conserver une activité de suivi | [h5p-integration.md](references/h5p-integration.md) |
| Créer un test Moodle et sa banque, choisir ou reprendre des types de questions | [tests-questions.md](references/tests-questions.md) |
| Construire un devoir, une remise, une grille ou un guide de correction | [devoirs-correction.md](references/devoirs-correction.md) |
| Recueillir une rétroaction : Feedback ou Questionnaire | [retroaction.md](references/retroaction.md) |
| Forum, glossaire, leçon, jeu ou autre activité spécialisée | [activites-specialisees.md](references/activites-specialisees.md) |
| Notes, achèvement, restrictions, badges ou attestation | [suivi-reconnaissance.md](references/suivi-reconnaissance.md) |
| Salutation par prénom et barre de progression | [personnalisation-progression.md](references/personnalisation-progression.md) ; prévoir les replis sans composant RÉCIT |
| Examiner, modifier, sauvegarder ou restaurer un .mbz | [sauvegardes.md](references/sauvegardes.md) ; [retouches H5P/attestation](references/retouches-activites.md) ; socle technique : [mbz-retouches-locales.md](references/mbz-retouches-locales.md) |
| Choisir une API, un connecteur ou un script privilégié | [automatisation.md](references/automatisation.md) ; [contrat de vérification](references/contrat-structure.md) ; [contrat v5](references/contrat-experience-v5.md) pour ressources et progression |
| Mettre en forme, essayer le cours ou diagnostiquer un dysfonctionnement | [qualite-validation.md](references/qualite-validation.md) ; [boutons H5P vides après import](references/retouches-activites.md#boutons-h5p-vides-après-import) |

## Contraintes qui changent la réalisation

- Préserver les sources. Identifier les objets par des clés de projet stables ; relever ou remapper leurs identifiants Moodle, sans recopier ceux d'un autre cours.
- Distinguer paquet H5P, banque de contenus, activité source, affichage intégré, tentative, note et achèvement. Vérifier les liens nécessaires au besoin réel.
- Ne jamais simplifier silencieusement une question, sa notation ou les dépendances d'une activité pour la rendre exportable.
- Séparer les deux publics : cours utilisable pour l’apprenant, choix/statuts/réserves dans les fichiers du responsable. Les données d’exercice peuvent être inventées sans étiqueter le produit « fictif ». Conserver données et secrets uniquement dans les emplacements autorisés ; les exemples de la skill restent synthétiques.
- Aucune opération destructrice sans autorisation explicite qui la nomme, y compris dans l'atelier : suppression de cours, d'activité ou de compte, restauration qui remplace un contenu, purge ou réinitialisation. Pour recommencer, créer une nouvelle version (suffixe d'itération) ; les scripts fournis ne suppriment rien.
- L'autorisation de préparer des fichiers ou de travailler dans l'atelier ne vaut pas autorisation d'installer, d'envoyer ou de publier sur le site cible. Les scripts PHP fournis n'agissent que sur une instance en boucle locale : ne jamais les déployer sur un site de production ni lever leurs garde-fous.

## Livrer

Présenter les fichiers utiles, les opérations réellement faites, les vérifications et les limites restantes. Employer les statuts de [capacites.md](references/capacites.md) : une observation de sauvegarde, un test hors ligne et un essai étudiant ne couvrent pas la même chose. Ne pas transformer une réussite sur un cours en garantie générale. Pour une vérification de provenance ou un ajout de capacité, consulter [sources-portee.md](references/sources-portee.md).
