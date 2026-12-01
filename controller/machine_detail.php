<?php
$user = $_SESSION['user'];

$id = (int)($_GET['id'] ?? 0);
$machine = getMachineById($pdo, $id);

if (!$machine) {
    header('Location: index.php?page=machines');
    exit;
}

$disks      = getDisksByMachine($pdo, $id);
$networks   = getNetworkAdaptersByMachine($pdo, $id);
$softwares  = getSoftwareByMachine($pdo, $id);
$ramModules = getRamModulesByMachine($pdo, $id);
$hwDetails  = getLastReportHardwareDetails($pdo, $id);

$cpuRep = $hwDetails['cpuRep'];
$board  = $hwDetails['board'];
$gpus   = $hwDetails['gpus'];

$page_title  = 'VYRTUO - Détail de la machine';
$active_page = 'machines';

require __DIR__ . '/../view/machine_detail_view.php';