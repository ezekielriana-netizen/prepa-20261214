# TODO — TP Préparation Examen (Décembre 2026)

**Coopérative de livraison à moto, Antananarivo** — PHP Flight MVC, MySQL ou PostgreSQL

## Consignes de remplissage

- Ce fichier est à placer à la racine du dépôt Git du groupe, sous le nom `TODO.md`.
- Cocher chaque case terminée : `[ ]` devient `[x]`.
- Renseigner la colonne **Statut** : `À faire`, `En cours`, `Fait` ou `Bloqué`.
- Renseigner la colonne **Qui** avec le prénom de la personne responsable.
- Faire un commit à chaque étape cochée, puis pousser sur le dépôt (`git push`) afin de rendre l'avancement visible.
- Indiquer en dernière colonne le point bloquant éventuel ou une remarque courte.

## Identification du groupe

| Champ                             | Valeur                          |
| --------------------------------- | ------------------------------- |
| Étudiant 1 : nom, prénom          | ANDRIAMIHARISOA Riana Ezekiel   |
| Étudiant 1 : numéro étudiant      | ETU004738                       |
| Étudiant 1 : user Git             | ezekielriana-netizen            |
| Étudiant 2 : nom, prénom          | RAMILIJAONA Harindranto Koloina |
| Étudiant 2 : numéro étudiant      | ETU005031                       |
| Étudiant 2 : user Git             |                                 |
| SGBD choisi (MySQL ou PostgreSQL) | MySQL                           |
| Lien du dépôt Git                 |                                 |
| Date de dernière mise à jour      | 14/12/26                        |

## Avancement global

| Partie                                 | Progression (cases cochées / total) |
| -------------------------------------- | ----------------------------------- |
| 0. Préparation                         | 6/ 6                                |
| 1. Conception de la base               | 8/ 8                                |
| 2. Jeu de données de test              | 6/ 6                                |
| 3. Saisie des tournées                 | 5/ 5                                |
| 4. Requêtes : bénéfices et rentabilité | / 6                                 |
| 5. Pannes et disponibilité             | / 5                                 |
| 6. Salaire des livreurs                | / 7                                 |
| 7. Application web (Flight MVC)        | / 7                                 |
| 8. Finalisation                        | / 5                                 |

---

## 0. Préparation

| ✔    | Tâche                                                                      | Qui        | Statut | Remarque                    |
| ---- | -------------------------------------------------------------------------- | ---------- | ------ | --------------------------- |
| [ x] | Dépôt Git créé et partagé avec l'enseignant                                | Etudiant 1 | fais   | partager avec l'enseignant? |
| [x]  | Projet Flight MVC installé (`composer install`) et page d'accueil affichée | Etudiant 1 | fais   |                             |
| [x]  | Structure MVC en place (`controllers`, `models`, `views`, `config`)        | Etudiant 1 | fais   |                             |
| [ x] | Connexion à la base configurée et testée                                   | Etudiant 1 | fais   |                             |
| [x ] | Répartition des tâches entre les deux membres du binôme                    | Etudiant 1 | fais   |                             |
| [x ] | Lecture complète du sujet et liste des questions au besoin                 | Etudiant 1 | fais   |                             |

## 1. Conception de la base de données

| ✔    | Tâche                                                                                              | Qui        | Statut | Remarque |
| ---- | -------------------------------------------------------------------------------------------------- | ---------- | ------ | -------- |
| [ x] | Règles de gestion listées (livreur change de moto d'un jour à l'autre, jamais en cours de tournée) | Etudiant 2 | fais   |          |
| [x ] | Modèle conceptuel de données (MCD) dessiné                                                         | Etudiant 2 | fais   |          |
| [x ] | Modèle logique de données (MLD) rédigé                                                             | Etudiant 2 | fais   |          |
| [x ] | Tables de référence : motos, livreurs, dépôts, zones de livraison                                  | Etudiant 2 | fais   |          |
| [x ] | Distance en km définie par couple (dépôt de départ, zone de livraison)                             | Etudiant 2 | fais   |          |
| [x ] | Table des tournées : début, fin, recette, carburant, moto, livreur, dépôt, zone                    | Etudiant 2 | fais   |          |
| [x ] | Table des pannes de moto (date de début, date de fin)                                              | Etudiant 2 | fais   |          |
| [x ] | Paramètres du salaire : versement minimum par moto, pourcentages 25 % et 8 % (historisés)          | Etudiant 2 | fais   |          |

Livrables de cette partie : schéma (image ou PDF) et script `create_tables.sql` dans le dépôt.

## 2. Jeu de données de test

| ✔    | Tâche                                                                         | Qui            | Statut | Remarque |
| ---- | ----------------------------------------------------------------------------- | -------------- | ------ | -------- |
| [ x] | Script `insert_data.sql` créé                                                 | Etudiant 1     | fais   |          |
| [x ] | Au moins 4 motos et 4 livreurs                                                | Etudiant 1<br> | fais   |          |
| [x ] | Au moins 2 dépôts et 4 zones (ex : Analakely, Ivandry) avec distances         | Etudiant 1<br> | fais   |          |
| [x ] | Tournées réparties sur au moins 2 mois, avec plusieurs tournées par jour      | Etudiant 1<br> | fais   |          |
| [x ] | Cas particuliers présents : un livreur sur deux motos à deux jours différents | Etudiant 1<br> | fais   |          |
| [x ] | Pannes insérées, dont une qui chevauche deux mois                             | Etudiant 1     | fais   |          |
|      |                                                                               |                |        |          |

## 3. Saisie des tournées

| ✔    | Tâche                                                                                               | Qui        | Statut | Remarque |
| ---- | --------------------------------------------------------------------------------------------------- | ---------- | ------ | -------- |
| [ x] | Formulaire de saisie : date et heure de début                                                       | Etudiant 2 | fais   |          |
| [x ] | Formulaire de saisie : date et heure de fin                                                         | Etudiant 2 | fais   |          |
| [x ] | Formulaire de saisie : montant de la recette (frais de livraison encaissés)                         | Etudiant 2 | fais   |          |
| [x ] | Formulaire de saisie : montant du carburant                                                         | Etudiant 2 | fais   |          |
| [x ] | Contrôle : un livreur ne change pas de moto en cours de tournée, et la fin est postérieure au début | Etudiant 2 | fais   |          |

## 4. Requêtes : bénéfices et rentabilité

| ✔   | Tâche                                                                      | Qui        | Statut  | Remarque |
| --- | -------------------------------------------------------------------------- | ---------- | ------- | -------- |
| [ ] | 1. Liste par jour des motos et du livreur correspondant                    | Etudiant 1 | À faire |          |
| [ ] | 1.a Colonne « kilomètres effectués »                                       | Etudiant 1 | À faire |          |
| [ ] | 1.b Colonne « montant recette »                                            | Etudiant 1 | À faire |          |
| [ ] | 1.c Colonne « montant carburant »                                          | Etudiant 1 | À faire |          |
| [ ] | 2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant | Etudiant 1 | À faire |          |
| [ ] | 3. Total du montant bénéfice par jour                                      | Etudiant 1 | À faire |          |
| [ ] | 4. Tournées les plus rentables par jour                                    | Etudiant 1 | À faire |          |

Livrable : fichier `requetes.sql` contenant les requêtes numérotées comme dans le sujet.

## 5. Pannes et disponibilité

| ✔   | Tâche                                                                                        | Qui        | Statut  | Remarque |
| --- | -------------------------------------------------------------------------------------------- | ---------- | ------- | -------- |
| [ ] | Saisie d'une période de panne pour une moto                                                  | Etudiant 2 | À faire |          |
| [ ] | 1. Motos disponibles à une date donnée (non en panne à cette date)                           | Etudiant 2 | À faire |          |
| [ ] | 2. Taux de pannes par mois et par moto, en pourcentage (base : 25 jours de travail par mois) | Etudiant 2 | À faire |          |
| [ ] | Cas testé : panne à cheval sur deux mois                                                     | Etudiant 2 | À faire |          |
| [ ] | Résultats vérifiés à la main sur un exemple                                                  | Etudiant 2 | À faire |          |

## 6. Salaire des livreurs

| ✔   | Tâche                                                                                      | Qui        | Statut  | Remarque |
| --- | ------------------------------------------------------------------------------------------ | ---------- | ------- | -------- |
| [ ] | Saisie du versement minimum par moto                                                       | Etudiant 1 | À faire |          |
| [ ] | Versement du jour = total des recettes de la moto pour la journée                          | Etudiant 1 | À faire |          |
| [ ] | Règle : 25 % du versement si versement ≥ minimum                                           | Etudiant 1 | À faire |          |
| [ ] | Règle : 8 % du versement si versement < minimum                                            | Etudiant 1 | À faire |          |
| [ ] | Pourcentages (25 % et 8 %) modifiables depuis l'application                                | Etudiant 1 | À faire |          |
| [ ] | Affichage du salaire journalier de chaque livreur                                          | Etudiant 1 | À faire |          |
| [ ] | Vérification : après modification des pourcentages, les anciens salaires restent inchangés | Etudiant 1 | À faire |          |

Indice de conception : conserver l'historique des paramètres avec une date d'application, ou enregistrer le pourcentage utilisé au moment du calcul.

## 7. Application web (Flight MVC)

| ✔   | Tâche                                                           | Qui        | Statut  | Remarque |
| --- | --------------------------------------------------------------- | ---------- | ------- | -------- |
| [ ] | Routes définies et documentées                                  | Etudiant 2 | À faire |          |
| [ ] | Page liste journalière motos / livreurs (requête 1)             | Etudiant 2 | À faire |          |
| [ ] | Pages bénéfice par moto et bénéfice par jour (requêtes 2 et 3)  | Etudiant 2 | À faire |          |
| [ ] | Page des tournées les plus rentables par jour (requête 4)       | Etudiant 2 | À faire |          |
| [ ] | Pages pannes : saisie, motos disponibles, taux de pannes        | Etudiant 2 | À faire |          |
| [ ] | Page salaire journalier et page de paramétrage des pourcentages | Etudiant 2 | À faire |          |
| [ ] | Navigation entre les pages (menu)                               | Etudiant 2 | À faire |          |

## 8. Finalisation

| ✔   | Tâche                                                                                      | Qui        | Statut  | Remarque |
| --- | ------------------------------------------------------------------------------------------ | ---------- | ------- | -------- |
| [ ] | Application testée de bout en bout avec le jeu de données                                  | Etudiant 1 | À faire |          |
| [ ] | Dépôt propre : `create_tables.sql`, `insert_data.sql`, `requetes.sql`, schéma, `README.md` | Etudiant 1 | À faire |          |
| [ ] | `README.md` : installation, identifiants de test, répartition du travail                   | Etudiant 1 | À faire |          |
| [ ] | Dernier commit poussé avant l'heure limite                                                 | Etudiant 1 | À faire |          |
| [ ] | Les deux membres du binôme sont capables d'expliquer toutes les requêtes                   | Etudiant 1 | À faire |          |

---

## Journal de bord 

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| | | | |
| | | | |
| | | | |


