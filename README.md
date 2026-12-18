# projetGSBfrais

Application Laravel de gestion des frais de déplacement des visiteurs médicaux de GSB (BTS SIO SLAM, AP GSB Frais).

## Fonctionnalités

- **Partie 1 – Authentification** : connexion du visiteur (login / mot de passe), menu selon la connexion, déconnexion.
- **Partie 2 – Fiches de frais** : liste des fiches du visiteur connecté, ajout, modification, choix de l'état, titre de la fiche, suppression, gestion des erreurs avec `UserException`.
- **Partie 3 – Frais hors forfait** : liste, ajout, modification et suppression des frais hors forfait d'une fiche, total, et montant saisi affiché dans la liste des fiches.

## Installation

1. Installer les dépendances : `composer install`
2. Copier `.env.example` en `.env`, puis générer la clé : `php artisan key:generate`
3. Dans phpMyAdmin, lancer dans l'ordre les scripts du dossier `database/sql` :
   `1_create_base.sql`, `2_create_tables.sql`, `3_create_constraints.sql`, `4_insert_content.sql`, `5_ajout_titre.sql`
4. Lancer le site : `php artisan serve`, puis ouvrir http://localhost:8000

Visiteur de test : `Villechalane` / `secret`
