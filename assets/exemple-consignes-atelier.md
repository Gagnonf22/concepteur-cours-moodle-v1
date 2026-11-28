# Exemple de consignes d'atelier

Ces consignes appartiennent au projet ou à l'environnement (`CLAUDE.md`, `AGENTS.md` ou équivalent), pas à la skill. Elles disent à l'agent quel Moodle de développement il peut exploiter et comment. Toutes les valeurs ci-dessous sont fictives : les adapter.

```markdown
## Atelier Moodle

- Instance autorisée : http://127.0.0.1:8080, code dans `D:\moodle-dev\moodle` (Moodle 5.1). Instance de développement, sans donnée réelle de personne.
- PHP CLI : `D:\moodle-dev\php\php.exe`.
- Démarrer : `D:\moodle-dev\demarrer.ps1` ; arrêter : `D:\moodle-dev\arreter.ps1`. Autorisé sans demander. (Variante : « Demander avant de démarrer ou d'arrêter ».)
- Autorisé sans validation par itération : créer des cours d'essai, restaurer des sauvegardes, créer des comptes fictifs, parcourir comme apprenant, prendre des captures, diagnostiquer, corriger et reconstruire.
- Interdit : le site de production https://moodle.exemple.org, toute donnée réelle d'élève ou de personnel, l'installation de plugins sans demande.
- En fin de travail : masquer les cours d'essai, suspendre les comptes fictifs, arrêter l'instance.
- Déclaration : le fichier `concepteur-cours-moodle-atelier.txt` est déposé à la racine de `D:\moodle-dev\moodledata` ; il permet les options `--atelier` des scripts (cours visible pour l'export, la reprise du Glossaire et la vérification). Il atteste la nature de l'instance et n'autorise rien par lui-même.
- Site cible : thème Boost ; Custom certificate disponible ; activités furtives permises.
```

Sans consignes de ce type, demander à la personne responsable si un atelier existe avant d'en supposer un. Ne jamais en exiger l'installation : préparer alors les livrables hors ligne.
