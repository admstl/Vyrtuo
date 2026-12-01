<?php

// ---------- Configuration BDD ----------
$configFile = __DIR__ . '/../config.ini';

if (!is_readable($configFile)) {
    die('Fichier config.ini introuvable.');
}

$ini = parse_ini_file($configFile, true, INI_SCANNER_TYPED);
$config = $ini['database'] ?? null;

if (!$config) {
    die('Configuration BDD invalide.');
}

try {
    $pdo = new PDO(
        "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset=utf8mb4",
        $config['user'],
        $config['password'],
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT            => 5,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Connexion à la base de données impossible.');
}

// ---------- Utilisateurs ----------
function getUserByUsername(PDO $pdo, string $username)
{
    $stmt = $pdo->prepare('SELECT id, username, password_hash, role_id FROM users WHERE username = ?');
    $stmt->execute([$username]);
    return $stmt->fetch();
}

// ---------- Fiche Machine ----------
function getMachineById(PDO $pdo, int $id)
{
    $sql = 'SELECT m.*, m.os_name AS os, m.cpu_name AS cpu,
                   (m.last_seen > NOW() - INTERVAL 30 MINUTE) AS en_ligne
            FROM machines m
            WHERE m.id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getRamModulesByMachine(PDO $pdo, int $machineId)
{
    $stmt = $pdo->prepare('SELECT slot, capacity_gb, speed_mhz, manufacturer FROM ram_modules WHERE machine_id = ? ORDER BY slot');
    $stmt->execute([$machineId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getDisksByMachine(PDO $pdo, int $machineId)
{
    $stmt = $pdo->prepare('SELECT device_id AS device, model, filesystem, total_gb AS size_gb, free_gb FROM disks WHERE machine_id = ? ORDER BY device_id');
    $stmt->execute([$machineId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getNetworkAdaptersByMachine(PDO $pdo, int $machineId)
{
    $stmt = $pdo->prepare('SELECT name, mac_address, ipv4_address, subnet_mask, default_gateway, dhcp_enabled
                           FROM network_adapters WHERE machine_id = ? ORDER BY id');
    $stmt->execute([$machineId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getSoftwareByMachine(PDO $pdo, int $machineId)
{
    $stmt = $pdo->prepare('SELECT name, version, publisher, install_date FROM software WHERE machine_id = ? ORDER BY name');
    $stmt->execute([$machineId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getLastReport(PDO $pdo, int $machineId)
{
    $stmt = $pdo->prepare('SELECT collected_at, agent_version, received_at FROM reports WHERE machine_id = ? ORDER BY COALESCE(collected_at, received_at) DESC, id DESC LIMIT 1');
    $stmt->execute([$machineId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
} 