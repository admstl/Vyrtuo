<?php
// Configuration pour le header
$page_title = 'VYRTUO - Machines';
$active_page = 'machines';

require __DIR__ . '/layout/header.php';
?>

<div class="max-w-6xl mx-auto">

    <!-- En-tête : Titre, sous-titre et bouton d'export -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight mb-2">Liste des machines</h1>
            <p class="text-gray-500 text-sm font-medium">
                <?= $total ?> machines
                <span class="mx-2">|</span> <span class="text-green-600 font-bold"><?= $enLigne ?> en ligne</span>
                <span class="mx-2">|</span> <span class="text-orange-500 font-bold"><?= $echecMaj ?> échec MàJ</span>
                <span class="mx-2">|</span> <?= $horsLigne ?> hors ligne
            </p>
        </div>
        <?php if ($user['role'] === 'ADM'): ?>
            <a href="index.php?<?= http_build_query(array_merge($_GET, ['page' => 'export_csv'])) ?>" class="px-5 py-2.5 bg-gray-500 text-white font-bold text-xs uppercase tracking-wider rounded-2xl hover:bg-gray-600 transition-colors shadow-sm flex items-center gap-2">
                Exporter CSV
            </a>
        <?php endif; ?>
    </div>

    <!-- Barre de recherche et filtres -->
    <form method="GET" action="index.php" class="flex flex-col lg:flex-row gap-4 mb-6">
        
        <div class="flex-1 relative">
            <input type="text" name="search" value="<?= htmlspecialchars($filters['search']) ?>" placeholder="Rechercher hostname / IP" class="w-full border border-gray-300 px-4 py-3 focus:border-black focus:outline-none transition-colors rounded-2xl bg-white text-sm shadow-sm">
            <button type="submit" class="absolute right-4 top-3 text-gray-400 hover:text-black font-bold text-xs uppercase transition-colors">Ok</button>
        </div>

        <div class="flex flex-col sm:flex-row gap-4">
            <select name="os" onchange="this.form.submit()" class="border border-gray-300 px-4 py-3 focus:border-black focus:outline-none transition-colors rounded-2xl bg-white text-sm shadow-sm appearance-none cursor-pointer pr-10 min-w-[140px]">
                <option value="">OS : tous</option>
                <?php foreach($allOS as $os): ?>
                    <option value="<?= htmlspecialchars($os) ?>" <?= $filters['os'] === $os ? 'selected' : '' ?>>
                        <?= htmlspecialchars($os) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="groupe" onchange="this.form.submit()" class="border border-gray-300 px-4 py-3 focus:border-black focus:outline-none transition-colors rounded-2xl bg-white text-sm shadow-sm appearance-none cursor-pointer pr-10 min-w-[140px]">
                <option value="">Groupe : tous</option>
                <?php foreach($allGroups as $g): ?>
                    <option value="<?= $g['id'] ?>" <?= (int)$filters['groupe'] === (int)$g['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($g['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="statut" onchange="this.form.submit()" class="border border-gray-300 px-4 py-3 focus:border-black focus:outline-none transition-colors rounded-2xl bg-white text-sm shadow-sm appearance-none cursor-pointer pr-10 min-w-[170px]">
                <option value="">Statut : tous</option>
                <option value="online" <?= $filters['statut'] === 'online' ? 'selected' : '' ?>>En ligne</option>
                <option value="warning" <?= $filters['statut'] === 'warning' ? 'selected' : '' ?>>Échec mise à jour</option>
                <option value="offline" <?= $filters['statut'] === 'offline' ? 'selected' : '' ?>>Hors ligne</option>
            </select>
        </div>
    </form>

    <!-- Tableau -->
    <?php if (empty($machines)): ?>
        <div class="p-8 bg-white border border-gray-200 rounded-2xl text-gray-500 text-sm font-medium shadow-sm text-center">
            Aucune machine enregistrée.
        </div>
    <?php else: ?>
        <div class="overflow-x-auto bg-white border border-gray-200 rounded-2xl shadow-sm">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="py-4 px-6 font-bold uppercase tracking-wider text-xs text-gray-500">Hostname</th>
                        <th class="py-4 px-6 font-bold uppercase tracking-wider text-xs text-gray-500">Statut</th>
                        <th class="py-4 px-6 font-bold uppercase tracking-wider text-xs text-gray-500">IP</th>
                        <th class="py-4 px-6 font-bold uppercase tracking-wider text-xs text-gray-500">OS</th>
                        <th class="py-4 px-6 font-bold uppercase tracking-wider text-xs text-gray-500">CPU</th>
                        <th class="py-4 px-6 font-bold uppercase tracking-wider text-xs text-gray-500">RAM</th>
                        <th class="py-4 px-6 font-bold uppercase tracking-wider text-xs text-gray-500">Groupe</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($machines as $m): ?>
                        <tr class="hover:bg-gray-50 transition-colors cursor-pointer group" onclick="window.location='index.php?page=machine_detail&id=<?= $m['id'] ?>'">
                            <td class="py-4 px-6 font-bold text-black">
                                <?= htmlspecialchars($m['hostname']) ?>
                            </td>
                            <td class="py-4 px-6">
                                <?php if ($m['statut'] === 'online'): ?>
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-200">
                                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                                        En ligne
                                    </span>
                                <?php elseif ($m['statut'] === 'warning'): ?>
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-orange-50 text-orange-600 border border-orange-200" title="Dernière collecte entre 30 min et 1 h : échec de mise à jour">
                                        <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                        Échec MàJ
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-500 border border-gray-200">
                                        <span class="h-2 w-2 rounded-full bg-gray-400"></span>
                                        Hors ligne
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 px-6 text-gray-600 font-medium"><?= htmlspecialchars($m['ip'] ?? '') ?></td>
                            <td class="py-4 px-6 text-gray-600"><?= htmlspecialchars($m['os'] ?? '') ?></td>
                            <td class="py-4 px-6 text-gray-600"><?= htmlspecialchars($m['cpu'] ?? '') ?></td>
                            <td class="py-4 px-6 text-gray-600 font-medium">
                                <?= $m['ram_mb'] ? round($m['ram_mb'] / 1024) . ' Go' : '' ?>
                            </td>
                            <td class="py-4 px-6">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-bold group-hover:bg-white group-hover:border group-hover:border-gray-200 transition-colors">
                                    <?= htmlspecialchars($m['groupe'] ?? '—') ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
