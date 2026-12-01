<?php
// Renvoie en JSON les mesures Prometheus pour le dashboard ou une fiche machine.
// session_start(), db.php et la vérification de connexion sont DÉJÀ gérés par index.php.
require_once __DIR__ . '/../model/metrics.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$scope = (string)($_GET['scope'] ?? 'machine');
$range = (string)($_GET['range'] ?? '1h');

if ($scope === 'dashboard') {
    $machinesWithIps = getMachinesWithIps($pdo);
    echo json_encode(getDashboardMetrics($machinesWithIps, $range));
    exit;
}

$id      = (int)($_GET['id'] ?? 0);
$machine = getMachineById($pdo, $id);

if (!$machine) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Machine introuvable.']);
    exit;
}

$networks = getNetworkAdaptersByMachine($pdo, $id);
echo json_encode(getMachineMetrics($machine, $networks, $range));
