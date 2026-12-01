<?php
<<<<<<< HEAD
// session_start() et require db.php sont DÉJÀ gérés par index.php
$user = $_SESSION['user'];
 
=======
>>>>>>> 4b2ae85df11c3fe0df79a2deaa0a81036ba12c61
$id      = 1;
$machine = getMachineById($pdo, $id);

if ($machine) {
    $disks      = getDisksByMachine($pdo, $id);
    $networks   = getNetworkAdaptersByMachine($pdo, $id);
    $ramModules = getRamModulesByMachine($pdo, $id);
    $softwares  = getSoftwareByMachine($pdo, $id);
    $report     = getLastReport($pdo, $id);

    // Infos générales
    $materiel = trim(($machine['manufacturer'] ?? '') . ' ' . ($machine['model'] ?? ''));
    $machine['materiel']      = $materiel ?: 'Matériel non renseigné';
    $machine['materiel_card'] = $materiel ?: '-';
    $machine['os']            = $machine['os'] ?: '-';
    $machine['os_version']    = $machine['os_version'] ?: '-';
    $machine['os_build']      = $machine['os_build'] ? ' (build ' . $machine['os_build'] . ')' : '';
    $machine['architecture']  = $machine['architecture'] ?: '-';
    $machine['domain']        = $machine['domain'] ?: '-';
    $machine['logged_user']   = $machine['logged_user'] ?: '-';
    $machine['cpu']           = $machine['cpu'] ?: '-';
    $machine['serial_number'] = $machine['serial_number'] ?: '-';
    $machine['uuid']          = $machine['uuid'] ?: '-';
    $machine['last_seen_fmt'] = $machine['last_seen'] ? date('d/m/Y H:i', strtotime($machine['last_seen'])) : '';
    $machine['last_boot_fmt'] = $machine['last_boot'] ? date('d/m/Y H:i', strtotime($machine['last_boot'])) : '-';
    $machine['ram_fmt']       = $machine['ram_total_gb'] !== null ? number_format($machine['ram_total_gb'], 1, ',', ' ') . ' Go' : '-';
    $machine['cpu_cores_fmt'] = $machine['cpu_cores'] !== null ? $machine['cpu_cores'] . ' cœurs' : '-';

    // Dernier rapport
    if ($report) {
        $date = $report['collected_at'] ?: $report['received_at'];
        $report['date_fmt']    = $date ? date('d/m/Y H:i', strtotime($date)) : '-';
        $report['version_fmt'] = $report['agent_version'] ? ' (agent ' . $report['agent_version'] . ')' : '';
    }

    // Barrettes RAM
    foreach ($ramModules as &$r) {
        $r['slot']         = $r['slot'] ?: '-';
        $r['capacity_fmt'] = $r['capacity_gb'] !== null ? number_format($r['capacity_gb'], 1, ',', ' ') . ' Go' : '-';
        $r['speed_fmt']    = $r['speed_mhz'] ? $r['speed_mhz'] . ' MHz' : '-';
        $r['manufacturer'] = $r['manufacturer'] ?: '-';
    }

    // Disques et espace total
    $totalDisk = 0;
    $freeDisk  = 0;
    $hasFree   = false;

    foreach ($disks as &$d) {
        $total = (float) $d['size_gb'];
        $totalDisk += $total;

        $d['device']    = $d['device'] ?: '-';
        $d['size_fmt']  = $total >= 1000 ? number_format($total / 1000, 2, ',', ' ') . ' To' : number_format($total, 1, ',', ' ') . ' Go';
        $d['has_usage'] = ($d['free_gb'] !== null && $total > 0);

        if ($d['has_usage']) {
            $free = (float) $d['free_gb'];
            $freeDisk += $free;
            $hasFree = true;
            $d['free_fmt']  = $free >= 1000 ? number_format($free / 1000, 2, ',', ' ') . ' To' : number_format($free, 1, ',', ' ') . ' Go';
            $d['pct']       = round(($total - $free) / $total * 100);
            $d['bar_color'] = $d['pct'] >= 90 ? 'bg-red-500' : ($d['pct'] >= 75 ? 'bg-amber-500' : 'bg-black');
        }
    }

    $freeDiskFmt  = $hasFree ? ($freeDisk >= 1000 ? number_format($freeDisk / 1000, 2, ',', ' ') . ' To' : number_format($freeDisk, 1, ',', ' ') . ' Go') : '-';
    $totalDiskFmt = $totalDisk > 0 ? ($totalDisk >= 1000 ? number_format($totalDisk / 1000, 2, ',', ' ') . ' To' : number_format($totalDisk, 1, ',', ' ') . ' Go') : '';

    // Réseau
    foreach ($networks as &$n) {
        $n['name']            = $n['name'] ?: '-';
        $n['ipv4_address']    = $n['ipv4_address'] ?: '-';
        $n['subnet_mask']     = $n['subnet_mask'] ?: '-';
        $n['default_gateway'] = $n['default_gateway'] ?: '-';
        $n['mac_address']     = $n['mac_address'] ?: '-';
        $n['dhcp_fmt']        = $n['dhcp_enabled'] === null ? '-' : ($n['dhcp_enabled'] ? 'Oui' : 'Non');
    }

    // Logiciels
    foreach ($softwares as &$s) {
        $s['search']      = $s['name'] . ' ' . $s['publisher'];
        $s['name']        = $s['name'] ?: '-';
        $s['version']     = $s['version'] ?: '-';
        $s['publisher']   = $s['publisher'] ?: '-';
        $s['install_fmt'] = $s['install_date'] ? date('d/m/Y', strtotime($s['install_date'])) : '-';
    }
}

$page_title = 'VYRTUO - ' . ($machine['hostname'] ?? 'Aucune machine');