# TP 01 — CRUD des étudiants

## Fonctionnalités
- Ajouter un étudiant avec confirmation.
- Afficher et rechercher les étudiants.
- Modifier un étudiant avec formulaire prérempli.
- Supprimer après confirmation.
- PDO et requêtes préparées ; échappement HTML avec `htmlspecialchars`.

## Installation (XAMPP)
1. Copier le dossier `TP01_CRUD` dans `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL.
3. Ouvrir phpMyAdmin (`http://localhost/phpmyadmin`) et importer `database.sql`.
4. Vérifier les identifiants dans `config/database.php` (par défaut XAMPP : `root`, mot de passe vide).
5. Ouvrir `http://localhost/TP01_CRUD/`.

La base `tp01_crud` et la table `etudiants` sont créées par le script SQL.
