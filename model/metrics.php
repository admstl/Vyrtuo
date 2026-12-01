<?php
// ---------- Supervision : lecture des mesures dans Prometheus ----------
// Prometheus tourne sur la machine maître. Il récupère les mesures des postes
// (node_exporter sous Linux, windows_exporter sous Windows) toutes les 15 s.
// Ce fichier l'interroge côté serveur : le navigateur ne parle jamais à Prometheus.

// Durées proposées sur la fiche : durée => [pas entre deux points, fenêtre de calcul des débits]
const METRICS_RANGES = [
    '15m' => ['seconds' => 900,   'step' => 15,  'rate' => '1m'],
    '1h'  => ['seconds' => 3600,  'step' => 30,  'rate' => '2m'],
    '6h'  => ['seconds' => 21600, 'step' => 180, 'rate' => '5m'],
    '24h' => ['seconds' => 86400, 'step' => 600, 'rate' => '15m'],
];

// Lit la section [prometheus] de config.ini. Renvoie null si la supervision n'est pas configurée.
function getPrometheusConfig(): ?array
{
    $ini = parse_ini_file(__DIR__ . '/../config.ini', true, INI_SCANNER_TYPED);
    $url = trim((string)($ini['prometheus']['url'] ?? ''));
    if ($url === '') {
        return null;
    }
    return [
        'url'     => rtrim($url, '/'),
        'timeout' => (int)($ini['prometheus']['timeout'] ?? 4),
    ];
}

// Appel HTTP à l'API de Prometheus. Renvoie le tableau "data" ou null en cas d'erreur.
function prometheusCall(array $cfg, string $path, array $params): ?array
{
    $url = $cfg['url'] . $path . '?' . http_build_query($params);

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => $cfg['timeout'],
            CURLOPT_TIMEOUT        => $cfg['timeout'],
        ]);
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($body === false || $code !== 200) {
            return null;
        }
    } else {
        $ctx  = stream_context_create(['http' => ['timeout' => $cfg['timeout'], 'ignore_errors' => true]]);
        $body = @file_get_contents($url, false, $ctx);
        if ($body === false) {
            return null;
        }
    }

    $json = json_decode($body, true);
    if (!is_array($json) || ($json['status'] ?? '') !== 'success') {
        return null;
    }
    return $json['data'] ?? null;
}

// Filtre PromQL qui retrouve un poste par ses adresses IP (ex. instance="10.29.160.78:9182").
// Les IP viennent de la base, mais on les valide quand même avant de les mettre dans la requête.
function buildInstanceFilter(array $ips): ?string
{
    $parts = [];
    foreach ($ips as $ip) {
        $ip = trim((string)$ip);
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $parts[] = str_replace('.', '\\\\.', $ip);   // "." littéral dans l'expression régulière
        }
    }
    if ($parts === []) {
        return null;
    }
    return 'instance=~"(' . implode('|', array_unique($parts)) . '):[0-9]+"';
}

// Requêtes PromQL selon le système. {I} = filtre du poste, {R} = fenêtre de calcul des débits.
function getMetricQueries(bool $isWindows): array
{
    if ($isWindows) {
        $vol = 'volume!~"HarddiskVolume.*"';
        $nic = 'nic!~"(?i).*(isatap|loopback|teredo|pseudo).*"';
        return [
            'cpu'        => '100 - avg(rate(windows_cpu_time_total{{I},mode="idle"}[{R}])) * 100',
            // les noms des mesures mémoire ont changé avec windows_exporter 0.30 : on essaie les deux
            'ram'        => '(1 - sum(windows_memory_physical_free_bytes{{I}}) / sum(windows_memory_physical_total_bytes{{I}})) * 100'
                          . ' or (1 - sum(windows_os_physical_memory_free_bytes{{I}}) / sum(windows_cs_physical_memory_bytes{{I}})) * 100',
            'net_rx'     => 'sum(rate(windows_net_bytes_received_total{{I},' . $nic . '}[{R}]))',
            'net_tx'     => 'sum(rate(windows_net_bytes_sent_total{{I},' . $nic . '}[{R}]))',
            'disk_read'  => 'sum(rate(windows_logical_disk_read_bytes_total{{I},' . $vol . '}[{R}]))',
            'disk_write' => 'sum(rate(windows_logical_disk_write_bytes_total{{I},' . $vol . '}[{R}]))',
            'disk_used'  => '100 - windows_logical_disk_free_bytes{{I},' . $vol . '} / windows_logical_disk_size_bytes{{I},' . $vol . '} * 100',
            'disk_label' => 'volume',
            // heure de démarrage : nouveau nom, puis ancien nom (qui contenait déjà un horodatage)
            'uptime'     => 'time() - max(windows_system_boot_time_timestamp_seconds{{I}})'
                          . ' or time() - max(windows_system_system_up_time{{I}})',
        ];
    }

    $fs  = 'fstype!~"tmpfs|devtmpfs|overlay|squashfs|ramfs|vfat"';
    $dev = 'device!~"lo|veth.*|docker.*|br-.*|virbr.*"';
    return [
        'cpu'        => '100 - avg(rate(node_cpu_seconds_total{{I},mode="idle"}[{R}])) * 100',
        'ram'        => '(1 - sum(node_memory_MemAvailable_bytes{{I}}) / sum(node_memory_MemTotal_bytes{{I}})) * 100',
        'net_rx'     => 'sum(rate(node_network_receive_bytes_total{{I},' . $dev . '}[{R}]))',
        'net_tx'     => 'sum(rate(node_network_transmit_bytes_total{{I},' . $dev . '}[{R}]))',
        'disk_read'  => 'sum(rate(node_disk_read_bytes_total{{I}}[{R}]))',
        'disk_write' => 'sum(rate(node_disk_written_bytes_total{{I}}[{R}]))',
        'disk_used'  => '100 - node_filesystem_avail_bytes{{I},' . $fs . '} / node_filesystem_size_bytes{{I},' . $fs . '} * 100',
        'disk_label' => 'mountpoint',
        'uptime'     => 'time() - max(node_boot_time_seconds{{I}})',
    ];
}

// Remplace {I} et {R} dans une requête.
function fillQuery(string $q, string $instance, string $rate): string
{
    return str_replace(['{I}', '{R}'], [$instance, $rate], $q);
}

// Une courbe (requête qui ne renvoie qu'une série) : liste de [horodatage, valeur].
function fetchSeries(array $cfg, string $query, int $start, int $end, int $step): array
{
    $data = prometheusCall($cfg, '/api/v1/query_range', [
        'query' => $query, 'start' => $start, 'end' => $end, 'step' => $step,
    ]);
    $values = $data['result'][0]['values'] ?? [];
    return array_map(fn($p) => [(int)$p[0], round((float)$p[1], 2)], $values);
}

// Valeur actuelle d'une requête (une seule valeur).
function fetchValue(array $cfg, string $query): ?float
{
    $data = prometheusCall($cfg, '/api/v1/query', ['query' => $query]);
    $v = $data['result'][0]['value'][1] ?? null;
    return $v === null ? null : round((float)$v, 2);
}

// Point d'entrée : toutes les mesures d'une machine pour une durée donnée.
// $machine = ligne de getMachineById(), $networks = getNetworkAdaptersByMachine().
function getMachineMetrics(array $machine, array $networks, string $range): array
{
    $cfg = getPrometheusConfig();
    if (!$cfg) {
        return ['ok' => false, 'error' => 'Supervision non configurée (section [prometheus] absente de config.ini).'];
    }

    $instance = buildInstanceFilter(array_column($networks, 'ipv4_address'));
    if (!$instance) {
        return ['ok' => false, 'error' => 'Aucune adresse IPv4 connue pour ce poste.'];
    }

    // Le poste est-il suivi par Prometheus, et l'agent répond-il ?
    $up = prometheusCall($cfg, '/api/v1/query', ['query' => 'up{' . $instance . '}']);
    if ($up === null) {
        return ['ok' => false, 'error' => 'Prometheus ne répond pas.'];
    }
    if (empty($up['result'])) {
        return ['ok' => false, 'error' => "Ce poste n'est pas encore supervisé (agent non installé ou absent de la config Prometheus)."];
    }
    $agentUp = (int)($up['result'][0]['value'][1] ?? 0) === 1;

    $r         = METRICS_RANGES[$range] ?? METRICS_RANGES['1h'];
    $end       = time();
    $start     = $end - $r['seconds'];
    $isWindows = stripos((string)($machine['os'] ?? ''), 'windows') !== false;
    $q         = getMetricQueries($isWindows);
    $fill      = fn($key) => fillQuery($q[$key], $instance, $r['rate']);

    $series = [];
    foreach (['cpu', 'ram', 'net_rx', 'net_tx', 'disk_read', 'disk_write'] as $key) {
        $series[$key] = fetchSeries($cfg, $fill($key), $start, $end, $r['step']);
    }

    // Occupation actuelle de chaque disque / partition
    $disks = [];
    $data  = prometheusCall($cfg, '/api/v1/query', ['query' => $fill('disk_used')]);
    foreach ($data['result'] ?? [] as $res) {
        $label = $res['metric'][$q['disk_label']] ?? '?';
        $disks[$label] = round((float)$res['value'][1], 1);
    }
    ksort($disks);

    $last = fn($key) => $series[$key] ? end($series[$key])[1] : null;

    return [
        'ok'       => true,
        'agent_up' => $agentUp,
        'os'       => $isWindows ? 'windows' : 'linux',
        'instance' => $up['result'][0]['metric']['instance'] ?? null,
        'range'    => array_key_exists($range, METRICS_RANGES) ? $range : '1h',
        'series'   => $series,
        'now'      => [
            'cpu'    => $last('cpu'),
            'ram'    => $last('ram'),
            'uptime' => fetchValue($cfg, $fill('uptime')),
            'disks'  => $disks,
        ],
    ];
}
