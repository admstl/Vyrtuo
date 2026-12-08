<?php
// Contrôleur de la page d'accueil publique VYRTUO.
// La session et la connexion PDO sont déjà initialisées par index.php.

$page_title = 'VYRTUO — Inventaire et supervision de parc informatique';
$isLoggedIn = !empty($_SESSION['user']);

require __DIR__ . '/../view/accueil_view.php';