<?php

$user = $_SESSION['user'];

$machines  = getMachines($pdo);
$total     = count($machines);
$enLigne   = count(array_filter($machines, fn($m) => $m['statut'] === 'online'));
$echecMaj  = count(array_filter($machines, fn($m) => $m['statut'] === 'warning'));
$horsLigne = count(array_filter($machines, fn($m) => $m['statut'] === 'offline'));

$osStats        = getOsDistribution($pdo);
$recentMachines = getLatestMachines($pdo, 5);

$page_title  = 'VYRTUO - Dashboard';
$active_page = 'dashboard';

require __DIR__ . '/../view/dashboard_view.php';