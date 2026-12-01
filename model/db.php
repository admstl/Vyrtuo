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
    die('Erreur BDD : ' . $e->getMessage());
}

// ---------- Utilisateurs ----------
function getUserByUsername(PDO $pdo, string $username)
{
    $stmt = $pdo->prepare('SELECT id, username, password_hash, role_id FROM users WHERE username = ?');
    $stmt->execute([$username]);
    return $stmt->fetch();
}

function createUser(PDO $pdo, string $username, string $password, string $roleId = 'USR')
{
    $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, role_id) VALUES (?, ?, ?)');
    $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $roleId]);
}

function getAllUsers(PDO $pdo)
{
    return $pdo->query('SELECT id, username, role_id FROM users ORDER BY username')->fetchAll(PDO::FETCH_ASSOC);
}

// ---------- Machines ----------
function getMachines(PDO $pdo, array $filters = [])
{
    $sql = "SELECT m.id, m.hostname, m.os_name AS os, m.cpu_name AS cpu, (m.ram_total_gb * 1024) AS ram_mb,
                   m.last_seen,
                   g.name AS groupe,
                   (SELECT ipv4_address FROM network_adapters WHERE machine_id = m.id LIMIT 1) AS ip,
                   CASE
                       WHEN m.last_seen >= NOW() - INTERVAL 30 MINUTE THEN 'online'
                       WHEN m.last_seen >= NOW() - INTERVAL 60 MINUTE THEN 'warning'
                       ELSE 'offline'
                   END AS statut
            FROM machines m
            LEFT JOIN machine_groups g ON g.id = m.group_id
            WHERE 1=1";
    $params = [];

    if (!empty($filters['search'])) {
        $sql .= ' AND (m.hostname LIKE ? OR (SELECT ipv4_address FROM network_adapters WHERE machine_id = m.id LIMIT 1) LIKE ?)';
        $params[] = '%' . $filters['search'] . '%';
        $params[] = '%' . $filters['search'] . '%';
    }
    if (!empty($filters['os'])) {
        $sql .= ' AND m.os_name LIKE ?';
        $params[] = '%' . $filters['os'] . '%';
    }
    if (!empty($filters['groupe'])) {
        $sql .= ' AND g.id = ?';
        $params[] = $filters['groupe'];
    }
    if (!empty($filters['statut'])) {
        if ($filters['statut'] === 'online') {
            $sql .= ' AND m.last_seen >= NOW() - INTERVAL 30 MINUTE';
        } elseif ($filters['statut'] === 'warning') {
            $sql .= ' AND m.last_seen < NOW() - INTERVAL 30 MINUTE AND m.last_seen >= NOW() - INTERVAL 60 MINUTE';
        } elseif ($filters['statut'] === 'offline') {
            $sql .= ' AND (m.last_seen < NOW() - INTERVAL 60 MINUTE OR m.last_seen IS NULL)';
        }
    }

    $sql .= ' ORDER BY m.hostname';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getMachinesWithIps(PDO $pdo): array
{
    $sql = "SELECT m.id, m.hostname, m.os_name AS os,
                   GROUP_CONCAT(DISTINCT n.ipv4_address SEPARATOR ',') AS ips
            FROM machines m
            LEFT JOIN network_adapters n ON n.machine_id = m.id
            GROUP BY m.id, m.hostname, m.os_name
            ORDER BY m.hostname";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function getDistinctOS(PDO $pdo)
{
    return $pdo->query('SELECT DISTINCT os_name FROM machines WHERE os_name IS NOT NULL AND os_name != "" ORDER BY os_name')->fetchAll(PDO::FETCH_COLUMN);
}

// ---------- Groupes ----------
function getGroupes(PDO $pdo)
{
    $sql = 'SELECT g.id, g.name AS nom, COUNT(m.id) AS count
            FROM machine_groups g
            LEFT JOIN machines m ON m.group_id = g.id
            GROUP BY g.id ORDER BY g.name';
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function renameGroupe(PDO $pdo, int $id, string $nom)
{
    try {
        $stmt = $pdo->prepare('UPDATE machine_groups SET name = ? WHERE id = ?');
        $stmt->execute([$nom, $id]);
        return true;
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            return false;
        }
        throw $e;
    }
}

function deleteGroupe(PDO $pdo, int $id)
{
    $stmt = $pdo->prepare('DELETE FROM machine_groups WHERE id = ?');
    $stmt->execute([$id]);
}

// ---------- Fiche Machine ----------
function getMachineById(PDO $pdo, int $id)
{
    $sql = "SELECT m.*, m.os_name AS os, m.cpu_name AS cpu, (m.ram_total_gb * 1024) AS ram_mb,
                   g.name AS groupe,
                   (SELECT ipv4_address FROM network_adapters WHERE machine_id = m.id LIMIT 1) AS ip,
                   CASE
                       WHEN m.last_seen >= NOW() - INTERVAL 30 MINUTE THEN 'online'
                       WHEN m.last_seen >= NOW() - INTERVAL 60 MINUTE THEN 'warning'
                       ELSE 'offline'
                   END AS statut
            FROM machines m
            LEFT JOIN machine_groups g ON g.id = m.group_id
            WHERE m.id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getDisksByMachine(PDO $pdo, int $machineId)
{
    $stmt = $pdo->prepare('SELECT device_id AS device, total_gb AS size_gb, free_gb, filesystem, model FROM disks WHERE machine_id = ? ORDER BY device_id');
    $stmt->execute([$machineId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getNetworkAdaptersByMachine(PDO $pdo, int $machineId)
{
    $stmt = $pdo->prepare('SELECT id, name, mac_address, ipv4_address, subnet_mask, default_gateway, dhcp_enabled FROM network_adapters WHERE machine_id = ? ORDER BY id');
    $stmt->execute([$machineId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getSoftwareByMachine(PDO $pdo, int $machineId)
{
    $stmt = $pdo->prepare('SELECT id, name, version, publisher, install_date FROM software WHERE machine_id = ? ORDER BY name');
    $stmt->execute([$machineId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRamModulesByMachine(PDO $pdo, int $machineId)
{
    $stmt = $pdo->prepare('SELECT slot, capacity_gb, speed_mhz, manufacturer FROM ram_modules WHERE machine_id = ? ORDER BY slot');
    $stmt->execute([$machineId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Extrait CPU détaillé, carte mère et GPU depuis le dernier rapport JSON si disponible
function getLastReportHardwareDetails(PDO $pdo, int $machineId): array
{
    $default = ['cpuRep' => [], 'board' => [], 'gpus' => []];
    try {
        $stmt = $pdo->prepare('SELECT * FROM reports WHERE machine_id = ? ORDER BY id DESC LIMIT 1');
        $stmt->execute([$machineId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return $default;
        }
        $raw = $row['raw_json'] ?? $row['payload_json'] ?? $row['payload'] ?? $row['json_data'] ?? null;
        if (!$raw || !is_string($raw)) {
            return $default;
        }
        $data = json_decode($raw, true);
        $hw   = $data['hardware'] ?? [];
        $gpus = $hw['gpus'] ?? ($hw['gpu'] ?? []);
        if (isset($gpus['name'])) {
            $gpus = [$gpus]; // Si un seul GPU sous forme d'objet
        }
        return [
            'cpuRep' => is_array($hw['cpu'] ?? null) ? $hw['cpu'] : [],
            'board'  => is_array($hw['motherboard'] ?? ($hw['board'] ?? null)) ? ($hw['motherboard'] ?? $hw['board']) : [],
            'gpus'   => is_array($gpus) ? $gpus : [],
        ];
    } catch (Throwable $e) {
        return $default;
    }
}

// ---------- Dashboard ----------
function getOsDistribution(PDO $pdo)
{
    return $pdo->query("SELECT COALESCE(os_name, 'Inconnu') AS os, COUNT(*) AS nb FROM machines GROUP BY os_name ORDER BY nb DESC")->fetchAll(PDO::FETCH_ASSOC);
}

function getLatestMachines(PDO $pdo, int $limit = 5)
{
    $limit = max(1, $limit);
    return $pdo->query("SELECT id, hostname, os_name AS os, (ram_total_gb * 1024) AS ram_mb,
                               CASE
                                   WHEN last_seen >= NOW() - INTERVAL 30 MINUTE THEN 'online'
                                   WHEN last_seen >= NOW() - INTERVAL 60 MINUTE THEN 'warning'
                                   ELSE 'offline'
                               END AS statut
                        FROM machines
                        ORDER BY created_at DESC, id DESC
                        LIMIT $limit")->fetchAll(PDO::FETCH_ASSOC);
}
function getMachineById(PDO $pdo, int $id)
{
    $sql = "SELECT m.*,
                   m.os_name AS os,
                   m.cpu_name AS cpu,
                   (m.ram_total_gb * 1024) AS ram_mb,
                   g.name AS groupe,
                   (SELECT ipv4_address FROM network_adapters WHERE machine_id = m.id LIMIT 1) AS ip,
                   CASE
                       WHEN m.last_seen >= NOW() - INTERVAL 30 MINUTE THEN 'online'
                       WHEN m.last_seen >= NOW() - INTERVAL 60 MINUTE THEN 'warning'
                       ELSE 'offline'
                   END AS statut
            FROM machines m
            LEFT JOIN machine_groups g ON g.id = m.group_id
            WHERE m.id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getDisksByMachine(PDO $pdo, int $machineId)
{
    $stmt = $pdo->prepare('SELECT *, device_id AS device, total_gb AS size_gb FROM disks WHERE machine_id = ? ORDER BY device_id');
    $stmt->execute([$machineId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getNetworkAdaptersByMachine(PDO $pdo, int $machineId)
{
    $stmt = $pdo->prepare('SELECT * FROM network_adapters WHERE machine_id = ? ORDER BY id');
    $stmt->execute([$machineId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getSoftwareByMachine(PDO $pdo, int $machineId)
{
    $stmt = $pdo->prepare('SELECT * FROM software WHERE machine_id = ? ORDER BY name');
    $stmt->execute([$machineId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRamModulesByMachine(PDO $pdo, int $machineId)
{
    $stmt = $pdo->prepare('SELECT * FROM ram_modules WHERE machine_id = ? ORDER BY slot');
    $stmt->execute([$machineId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getMachinesWithIps(PDO $pdo): array
{
    $sql = "SELECT m.id, m.hostname, m.os_name AS os,
                   GROUP_CONCAT(DISTINCT n.ipv4_address SEPARATOR ',') AS ips
            FROM machines m
            LEFT JOIN network_adapters n ON n.machine_id = m.id
            GROUP BY m.id, m.hostname, m.os_name
            ORDER BY m.hostname";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
// ---------- Supervision globale du parc (Dashboard) ----------
function getDashboardMetrics(array $machinesWithIps, string $range): array
{
    $cfg = getPrometheusConfig();
    if (!$cfg) {
        return ['ok' => false, 'error' => 'Supervision non configurée (section [prometheus] absente de config.ini).'];
    }

    $ipToMachine = [];
    foreach ($machinesWithIps as $m) {
        foreach (explode(',', (string)($m['ips'] ?? '')) as $ip) {
            $ip = trim($ip);
            if ($ip !== '') {
                $ipToMachine[$ip] = [
                    'id'       => (int)$m['id'],
                    'hostname' => $m['hostname'],
                    'os'       => $m['os'] ?? '',
                ];
            }
        }
    }

    $upData = prometheusCall($cfg, '/api/v1/query', ['query' => 'up']);
    if ($upData === null) {
        return ['ok' => false, 'error' => 'Prometheus ne répond pas sur ' . $cfg['url'] . '.'];
    }

    $targets = [];
    foreach ($upData['result'] ?? [] as $res) {
        $instance = $res['metric']['instance'] ?? '';
        $ip       = explode(':', $instance)[0];
        $isUp     = (int)($res['value'][1] ?? 0) === 1;
        $matched  = $ipToMachine[$ip] ?? null;

        $targets[$instance] = [
            'instance'   => $instance,
            'ip'         => $ip,
            'machine_id' => $matched['id'] ?? null,
            'hostname'   => $matched['hostname'] ?? $ip,
            'os'         => $matched['os'] ?? ($res['metric']['job'] ?? '-'),
            'up'         => $isUp,
            'cpu'        => null,
            'ram'        => null,
            'disk_max'   => null,
        ];
    }

    $r     = METRICS_RANGES[$range] ?? METRICS_RANGES['1h'];
    $end   = time();
    $start = $end - $r['seconds'];
    $rate  = $r['rate'];

    $cpuQuery = "(100 - avg by (instance) (rate(node_cpu_seconds_total{mode=\"idle\"}[$rate])) * 100)"
              . " or (100 - avg by (instance) (rate(windows_cpu_time_total{mode=\"idle\"}[$rate])) * 100)";
    $cpuRange = prometheusCall($cfg, '/api/v1/query_range', [
        'query' => $cpuQuery, 'start' => $start, 'end' => $end, 'step' => $r['step'],
    ]);

    $cpuBuckets = [];
    foreach ($cpuRange['result'] ?? [] as $res) {
        $inst = $res['metric']['instance'] ?? '';
        $vals = $res['values'] ?? [];
        if ($vals && isset($targets[$inst])) {
            $targets[$inst]['cpu'] = round((float)end($vals)[1], 1);
        }
        foreach ($vals as $p) {
            $cpuBuckets[(int)$p[0]][] = (float)$p[1];
        }
    }
    ksort($cpuBuckets);
    $cpuSeries = [];
    foreach ($cpuBuckets as $ts => $arr) {
        $cpuSeries[] = [$ts, round(array_sum($arr) / count($arr), 2)];
    }

    $ramQuery = "((1 - sum by (instance) (node_memory_MemAvailable_bytes) / sum by (instance) (node_memory_MemTotal_bytes)) * 100)"
              . " or ((1 - sum by (instance) (windows_memory_physical_free_bytes) / sum by (instance) (windows_memory_physical_total_bytes)) * 100)"
              . " or ((1 - sum by (instance) (windows_os_physical_memory_free_bytes) / sum by (instance) (windows_cs_physical_memory_bytes)) * 100)";
    $ramRange = prometheusCall($cfg, '/api/v1/query_range', [
        'query' => $ramQuery, 'start' => $start, 'end' => $end, 'step' => $r['step'],
    ]);

    $ramBuckets = [];
    foreach ($ramRange['result'] ?? [] as $res) {
        $inst = $res['metric']['instance'] ?? '';
        $vals = $res['values'] ?? [];
        if ($vals && isset($targets[$inst])) {
            $targets[$inst]['ram'] = round((float)end($vals)[1], 1);
        }
        foreach ($vals as $p) {
            $ramBuckets[(int)$p[0]][] = (float)$p[1];
        }
    }
    ksort($ramBuckets);
    $ramSeries = [];
    foreach ($ramBuckets as $ts => $arr) {
        $ramSeries[] = [$ts, round(array_sum($arr) / count($arr), 2)];
    }

    $diskQuery = "(100 - node_filesystem_avail_bytes{fstype!~\"tmpfs|devtmpfs|overlay|squashfs|ramfs|vfat\"} / node_filesystem_size_bytes{fstype!~\"tmpfs|devtmpfs|overlay|squashfs|ramfs|vfat\"} * 100)"
               . " or (100 - windows_logical_disk_free_bytes{volume!~\"HarddiskVolume.*\"} / windows_logical_disk_size_bytes{volume!~\"HarddiskVolume.*\"} * 100)";
    $diskData = prometheusCall($cfg, '/api/v1/query', ['query' => $diskQuery]);
    $diskAlerts = 0;
    foreach ($diskData['result'] ?? [] as $res) {
        $inst = $res['metric']['instance'] ?? '';
        $val  = round((float)($res['value'][1] ?? 0), 1);
        if ($val >= 75) {
            $diskAlerts++;
        }
        if (isset($targets[$inst])) {
            if ($targets[$inst]['disk_max'] === null || $val > $targets[$inst]['disk_max']) {
                $targets[$inst]['disk_max'] = $val;
            }
        }
    }

    $hosts = array_values($targets);
    usort($hosts, fn($a, $b) => strcasecmp($a['hostname'], $b['hostname']));

    return [
        'ok'     => true,
        'range'  => array_key_exists($range, METRICS_RANGES) ? $range : '1h',
        'now'    => [
            'agents_up'    => count(array_filter($hosts, fn($h) => $h['up'])),
            'agents_total' => count($hosts),
            'cpu_avg'      => $cpuSeries ? end($cpuSeries)[1] : null,
            'ram_avg'      => $ramSeries ? end($ramSeries)[1] : null,
            'disk_alerts'  => $diskAlerts,
        ],
        'series' => [
            'cpu' => $cpuSeries,
            'ram' => $ramSeries,
        ],
        'hosts'  => $hosts,
    ];
}