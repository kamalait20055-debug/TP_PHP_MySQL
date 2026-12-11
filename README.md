# TP 02 — Formulaire avec CAPTCHA

## Fonctionnalités
- Génération aléatoire d'un calcul arithmétique.
- Stockage de la réponse dans `$_SESSION`.
- Bouton pour renouveler le défi.
- Vérification stricte avant traitement.
- Message d'erreur et nouveau défi après une tentative incorrecte.

## Installation (XAMPP)
1. Copier `TP02_CAPTCHA` dans `C:\xampp\htdocs\`.
2. Démarrer Apache.
3. Ouvrir `http://localhost/TP02_CAPTCHA/`.

Aucune base de données n'est nécessaire pour ce TP. Le CAPTCHA est un exercice pédagogique ; en production, il faut aussi prévoir une protection contre les abus et le CSRF.
