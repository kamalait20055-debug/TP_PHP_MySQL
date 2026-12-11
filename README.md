# TP 03 — Mini application de chat

## Fonctionnalités
- Choix d'un pseudonyme stocké dans la session.
- Envoi de messages avec la méthode HTTP POST.
- Horodatage automatique par MySQL.
- Historique chronologique des 50 derniers messages.
- Actualisation automatique toutes les 3 secondes et bouton manuel.
- Requêtes préparées et échappement des contenus affichés.

## Installation (XAMPP)
1. Copier `TP03_CHAT` dans `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL.
3. Importer `database.sql` avec phpMyAdmin.
4. Vérifier `config/database.php` si les identifiants MySQL diffèrent.
5. Ouvrir `http://localhost/TP03_CHAT/` dans plusieurs onglets ou navigateurs pour tester les échanges.

Les messages sont partagés entre tous les visiteurs du salon. Le pseudonyme est conservé dans la session PHP.
