<?php

// 1. Récupération des filtres depuis l'URL
$filters = [
    'search' => $_GET['search'] ?? '',
    'os'     => $_GET['os'] ?? '',
    'groupe' => $_GET['groupe'] ?? '',
    'statut' => $_GET['statut'] ?? ''
];

// 2. Récupération des machines filtrées
$machines = getMachines($pdo, $filters);

// Calcul des statistiques
$total     = count($machines);
$enLigne   = count(array_filter($machines, fn($m) => $m['statut'] === 'online'));
$echecMaj  = count(array_filter($machines, fn($m) => $m['statut'] === 'warning'));
$horsLigne = count(array_filter($machines, fn($m) => $m['statut'] === 'offline'));

// 3. Récupération des données pour dynamiser les menus déroulants
$allGroups = getGroupes($pdo);
$allOS     = getDistinctOS($pdo);

// 4. Configuration pour le header
$page_title  = 'VYRTUO - Machines';
$active_page = 'machines';

// 5. Appelle la vue
require __DIR__ . '/../view/machines_view.php';