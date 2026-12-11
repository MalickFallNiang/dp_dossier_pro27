# Socle Symfony – Bibliothèque Inclusive Accessible

## 1. Choix de la version

| Version | Type | PHP minimum | Fin de maintenance |
|---|---|---|---|
| Symfony 7.4 | LTS (support long terme) | 8.2 | bugs : novembre 2028 ; sécurité : novembre 2029 |
| Symfony 8.1 | version standard | 8.4 | janvier 2027 |

**Version retenue : Symfony 8.1, avec PHP 8.4.**

- C'est la version déjà installée, et PHP 8.4 est le minimum qu'elle demande.
- Le projet profite des fonctionnalités les plus récentes du framework.

Limite assumée : 8.1 n'est plus maintenu après janvier 2027. Une montée de version est à prévoir dans la maintenance (TMA), vers les versions 8.x suivantes puis la 8.4 LTS.

## 2. Architecture : YAML ou attributs ?

**Choix : attributs PHP pour les routes et les droits d'accès, YAML pour la configuration des composants.**

| Élément | Méthode | Raison |
|---|---|---|
| Routes | `#[Route]` | la route est lisible à côté du code qu'elle déclenche |
| Droits d'accès | `#[IsGranted]` | le rôle requis est visible sur le contrôleur |
| Validation, mapping des entités | `#[Assert\...]`, `#[ORM\...]` | règles regroupées avec les données |
| Sécurité, base de données, services externes | YAML (`config/packages/`) | réglages globaux, variables selon l'environnement |

C'est la pratique recommandée par la documentation officielle de Symfony.

Organisation du code (MVC) :

- `src/Controller/` : reçoit la requête et renvoie la réponse, sans logique métier ;
- `src/Service/` : logique métier (streaming sécurisé, synthèse vocale, journalisation) ;
- `src/Entity/` et `src/Repository/` : données (diagramme de classes) ;
- `templates/` : pages HTML accessibles (RGAA 4.1).

## 3. Des cas d'utilisation aux contrôleurs

Un contrôleur regroupe les actions portant sur un même objet. Chaque cas d'utilisation devient une ou plusieurs actions.

| Cas | Contrôleur | Actions | Accès |
|---|---|---|---|
| UC01 Consulter le catalogue | `CatalogueController` | liste, recherche, filtres | public |
| UC02 Consulter la fiche d'un livre | `CatalogueController` | fiche | public |
| UC03 Personnaliser l'accessibilité | `AccessibiliteController` | réglages, aide | public |
| UC04 Créer un compte | `InscriptionController` | formulaire, confirmation par e-mail | public |
| UC05 Se connecter | `SecurityController` | connexion, déconnexion, mot de passe oublié | public |
| UC06 Lire un livre | `LectureController` | choix du format, lecteur, flux, position | `ROLE_USER` |
| UC07 Gérer ses favoris | `FavoriController` | liste, ajouter, retirer | `ROLE_USER` |
| UC08 Reprendre une lecture | `HistoriqueController` | liste, reprendre, effacer | `ROLE_USER` |
| UC09 Déposer un enregistrement | `Donneur\EnregistrementController` | nouveau, soumettre | `ROLE_DONNEUR` |
| UC10 Suivre ses enregistrements | `Donneur\EnregistrementController` | liste, détail, modifier, supprimer | `ROLE_DONNEUR` |
| UC11 Gérer les livres | `Admin\LivreController` | liste, ajouter, modifier, publier, retirer | `ROLE_ADMIN` |
| UC12 Gérer les versions accessibles | `Admin\VersionAccessibleController` | importer, générer (TTS), modifier, archiver | `ROLE_ADMIN` |
| UC13 Valider un enregistrement | `Admin\ValidationController` | liste, écouter, valider, refuser | `ROLE_ADMIN` |
| UC14 Gérer les utilisateurs | `Admin\UtilisateurController` | créer, modifier, réinitialiser, désactiver | `ROLE_ADMIN` |
| UC15 Consulter les statistiques | `Admin\StatistiqueController` | tableau de bord, export | `ROLE_ADMIN` |
| UC16 Gérer les rôles et permissions | `SuperAdmin\RoleController` | attribuer, retirer, matrice des droits | `ROLE_SUPER_ADMIN` |

Les 16 cas d'utilisation sont couverts par 15 contrôleurs. `ROLE_SUPER_ADMIN` hérite de `ROLE_ADMIN`.

Le service de synthèse vocale (TTS), acteur secondaire, n'a pas de contrôleur : c'est un service appelé par UC06 et UC12.
