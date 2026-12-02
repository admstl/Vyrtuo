<?php

$user = $_SESSION['user'];

$id = (int)($_GET['id'] ?? 0);
$machine = getMachineById($pdo, $id);

if (!$machine) {
    header('Location: index.php?page=machines');
    exit;
}

// Toutes les tables liées du schéma v2
$disks      = getDisksByMachine($pdo, $id);
$networks   = getNetworkAdaptersByMachine($pdo, $id);
$softwares  = getSoftwareByMachine($pdo, $id);
$ramModules = getRamModulesByMachine($pdo, $id);

// Détails supplémentaires issus du dernier rapport JSON (table reports)
$stmtRep = $pdo->prepare('SELECT * FROM reports WHERE machine_id = ? ORDER BY id DESC LIMIT 1');
$stmtRep->execute([$id]);
$lastReport = $stmtRep->fetch(PDO::FETCH_ASSOC);

$reportData = [];
if ($lastReport) {
    foreach (['data_json', 'raw_json', 'payload_json', 'payload', 'json_data', 'report_json'] as $col) {
        if (!empty($lastReport[$col]) && is_string($lastReport[$col])) {
            $decoded = json_decode($lastReport[$col], true);
            if (is_array($decoded)) {
                $reportData = $decoded;
                break;
            }
        }
    }
}

$hw     = $reportData['hardware'] ?? [];
$sys    = $reportData['system']   ?? [];
$cpuRep = is_array($hw['cpu'] ?? null) ? $hw['cpu'] : [];
$board  = is_array($hw['motherboard'] ?? ($hw['board'] ?? null)) ? ($hw['motherboard'] ?? $hw['board']) : [];
$gpus   = $hw['gpus'] ?? ($hw['gpu'] ?? []);
if (isset($gpus['name'])) {
    $gpus = [$gpus];
}

$page_title  = 'VYRTUO - ' . $machine['hostname'];
$active_page = 'machines';

require __DIR__ . '/../view/machine_detail_view.php';