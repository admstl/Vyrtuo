<?php
// session_start() et require db.php sont déjà gérés par index.php
$user = $_SESSION['user'];

// Récupère l'ID depuis l'URL (ex: index.php?page=machine_detail&id=2)
$id = (int)($_GET['id'] ?? 0);
$machine = getMachineById($pdo, $id);

// Si la machine n'existe pas, on redirige vers la liste
if (!$machine) {
    header('Location: index.php?page=machines');
    exit;
}

// Récupération des données liées au poste
$disks      = getDisksByMachine($pdo, $id);
$networks   = getNetworkAdaptersByMachine($pdo, $id);
$softwares  = getSoftwareByMachine($pdo, $id);
$ramModules = getRamModulesByMachine($pdo, $id);

// Configuration pour le header
$page_title  = 'VYRTUO - Détail de la machine';
$active_page = 'machines';

require __DIR__ . '/../view/machine_detail_view.php';