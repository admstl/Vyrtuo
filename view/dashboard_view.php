<?php
$page_title = 'VYRTUO - Dashboard';
$active_page = 'dashboard';

require __DIR__ . '/layout/header.php';
?>

<div class="max-w-6xl mx-auto">

    <!-- 1. Chiffres clés de l'inventaire (3 états de collecte) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="p-8 bg-white border border-gray-200 rounded-2xl shadow-sm">
            <div class="text-xs uppercase tracking-widest font-bold text-gray-500 mb-2">Total Machines</div>
            <div class="text-5xl font-bold text-black"><?= $total ?? 0 ?></div>
        </div>
        <div class="p-8 bg-white border border-gray-200 rounded-2xl shadow-sm">
            <div class="text-xs uppercase tracking-widest font-bold text-gray-500 mb-2">En ligne</div>
            <div class="text-5xl font-bold text-green-600"><?= $enLigne ?? 0 ?></div>
            <div class="text-[11px] text-gray-400 mt-2">Inventaire &lt; 30 min</div>
        </div>
        <div class="p-8 bg-white border border-gray-200 rounded-2xl shadow-sm">
            <div class="text-xs uppercase tracking-widest font-bold text-gray-500 mb-2">Échec MàJ</div>
            <div class="text-5xl font-bold text-orange-500"><?= $echecMaj ?? 0 ?></div>
            <div class="text-[11px] text-gray-400 mt-2">Entre 30 min et 1 h</div>
        </div>
        <div class="p-8 bg-white border border-gray-200 rounded-2xl shadow-sm">
            <div class="text-xs uppercase tracking-widest font-bold text-gray-500 mb-2">Hors ligne</div>
            <div class="text-5xl font-bold text-gray-400"><?= $horsLigne ?? 0 ?></div>
            <div class="text-[11px] text-gray-400 mt-2">Inactif &gt; 1 h</div>
        </div>
    </div>

    <!-- 2. Supervision du parc en temps réel (Prometheus) -->
    <div id="dash-supervision" class="p-8 bg-white border border-gray-200 rounded-2xl shadow-sm mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider">Supervision du parc en temps réel</h3>
                <p id="dash-sup-etat" class="text-xs text-gray-500 mt-1">Chargement des mesures Prometheus...</p>
            </div>
            <div class="flex gap-2">
                <?php foreach (['15m' => '15 min', '1h' => '1 h', '6h' => '6 h', '24h' => '24 h'] as $k => $libelle): ?>
                    <button type="button" data-range="<?= $k ?>"
                            class="dash-duree px-3 py-1.5 text-xs font-bold rounded-2xl border border-gray-300 hover:bg-gray-50 transition-colors">
                        <?= $libelle ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div id="dash-sup-erreur" class="hidden text-sm text-gray-500 bg-gray-50 border border-gray-200 rounded-2xl p-4"></div>

        <div id="dash-sup-contenu" class="hidden">
            <!-- 4 indicateurs temps réel du parc -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div class="p-4 border border-gray-200 rounded-2xl">
                    <div class="text-gray-400 text-xs font-bold uppercase">Agents actifs</div>
                    <div id="dash-agents" class="text-2xl font-bold mt-1">-</div>
                </div>
                <div class="p-4 border border-gray-200 rounded-2xl">
                    <div class="text-gray-400 text-xs font-bold uppercase">CPU moyen du parc</div>
                    <div id="dash-cpu" class="text-2xl font-bold mt-1">-</div>
                </div>
                <div class="p-4 border border-gray-200 rounded-2xl">
                    <div class="text-gray-400 text-xs font-bold uppercase">Mémoire moyenne</div>
                    <div id="dash-ram" class="text-2xl font-bold mt-1">-</div>
                </div>
                <div class="p-4 border border-gray-200 rounded-2xl">
                    <div class="text-gray-400 text-xs font-bold uppercase">Partitions &ge; 75 %</div>
                    <div id="dash-disks" class="text-2xl font-bold mt-1">-</div>
                </div>
            </div>

            <!-- 2 courbes d'évolution globale -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <div class="text-gray-400 text-xs font-bold uppercase mb-2">Charge CPU moyenne du parc (%)</div>
                    <div class="h-48"><canvas id="dash-graph-cpu"></canvas></div>
                </div>
                <div>
                    <div class="text-gray-400 text-xs font-bold uppercase mb-2">Mémoire utilisée moyenne du parc (%)</div>
                    <div class="h-48"><canvas id="dash-graph-ram"></canvas></div>
                </div>
            </div>

            <!-- État temps réel par poste supervisé -->
            <div class="text-gray-400 text-xs font-bold uppercase mb-3">Postes supervisés</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="border-b border-gray-100">
                        <tr>
                            <th class="pb-3 px-3 font-bold uppercase tracking-wider text-xs text-gray-400">Machine</th>
                            <th class="pb-3 px-3 font-bold uppercase tracking-wider text-xs text-gray-400">Agent</th>
                            <th class="pb-3 px-3 font-bold uppercase tracking-wider text-xs text-gray-400">CPU</th>
                            <th class="pb-3 px-3 font-bold uppercase tracking-wider text-xs text-gray-400">RAM</th>
                            <th class="pb-3 px-3 font-bold uppercase tracking-wider text-xs text-gray-400">Disque max</th>
                        </tr>
                    </thead>
                    <tbody id="dash-hosts-body" class="divide-y divide-gray-50"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 3. Répartition OS & Dernières machines -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Répartition par OS -->
        <div class="p-8 bg-white border border-gray-200 rounded-2xl shadow-sm lg:col-span-1">
            <h3 class="text-sm font-bold uppercase tracking-wider mb-6">Répartition par OS</h3>
            <div class="space-y-4">
                <?php
                foreach ($osStats as $row):
                    $os = $row['os'];
                    $percent = $total > 0 ? round($row['nb'] / $total * 100) : 0;
                ?>
                    <div>
                        <div class="flex justify-between text-xs font-bold text-gray-600 mb-1">
                            <span><?= htmlspecialchars($os) ?></span>
                            <span><?= $percent ?>%</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            <div class="bg-black h-2 rounded-full" style="width: <?= $percent ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Dernières machines ajoutées -->
        <div class="p-8 bg-white border border-gray-200 rounded-2xl shadow-sm lg:col-span-2">
            <h3 class="text-sm font-bold uppercase tracking-wider mb-6">Dernières machines ajoutées</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="border-b border-gray-100">
                        <tr>
                            <th class="pb-3 px-2 font-bold uppercase tracking-wider text-xs text-gray-400">Hostname</th>
                            <th class="pb-3 px-2 font-bold uppercase tracking-wider text-xs text-gray-400">OS</th>
                            <th class="pb-3 px-2 font-bold uppercase tracking-wider text-xs text-gray-400">RAM</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php
                        $recent_machines = $recentMachines ?? [];
                        foreach ($recent_machines as $m):
                            $dotClass = match ($m['statut'] ?? 'offline') {
                                'online'  => 'bg-green-500',
                                'warning' => 'bg-orange-500',
                                default   => 'bg-gray-300',
                            };
                        ?>
                            <tr class="hover:bg-gray-50 transition-colors cursor-pointer" onclick="window.location='index.php?page=machine_detail&id=<?= (int)$m['id'] ?>'">
                                <td class="py-3 px-2 font-bold flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full <?= $dotClass ?>"></span>
                                    <?= htmlspecialchars($m['hostname']) ?>
                                </td>
                                <td class="py-3 px-2 text-gray-600"><?= htmlspecialchars($m['os']) ?></td>
                                <td class="py-3 px-2 text-gray-600"><?= round($m['ram_mb'] / 1024) ?> Go</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script>
(function () {
    let duree      = '1h';
    let graphiques = {};
    let minuteur   = null;

    const pct = v => (v === null || v === undefined) ? '-' : v.toLocaleString('fr-FR', {maximumFractionDigits: 1}) + ' %';

    function heure(ts) {
        const d = new Date(ts * 1000);
        const opts = (duree === '24h' || duree === '6h')
            ? {hour: '2-digit', minute: '2-digit'}
            : {hour: '2-digit', minute: '2-digit', second: '2-digit'};
        return d.toLocaleTimeString('fr-FR', opts);
    }

    function creerGraphique(id, label) {
        return new Chart(document.getElementById(id), {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    label: label,
                    data: [],
                    borderColor: '#000',
                    backgroundColor: 'rgba(0,0,0,0.06)',
                    fill: true,
                    borderWidth: 1.5,
                    pointRadius: 0,
                    tension: 0.25,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                interaction: {mode: 'index', intersect: false},
                plugins: {
                    legend: {display: false},
                    tooltip: {callbacks: {label: c => c.dataset.label + ' : ' + pct(c.parsed.y)}},
                },
                scales: {
                    x: {ticks: {maxTicksLimit: 6, font: {size: 10}}, grid: {display: false}},
                    y: {min: 0, max: 100, ticks: {font: {size: 10}, callback: v => pct(v)}, grid: {color: '#f3f4f6'}},
                },
            },
        });
    }

    function remplir(graphique, serie) {
        graphique.data.labels = serie.map(p => heure(p[0]));
        graphique.data.datasets[0].data = serie.map(p => p[1]);
        graphique.update();
    }

    function afficherErreur(msg) {
        document.getElementById('dash-sup-contenu').classList.add('hidden');
        const e = document.getElementById('dash-sup-erreur');
        e.textContent = msg;
        e.classList.remove('hidden');
        document.getElementById('dash-sup-etat').textContent = 'Mesures indisponibles';
    }

    function afficher(d) {
        document.getElementById('dash-sup-erreur').classList.add('hidden');
        document.getElementById('dash-sup-contenu').classList.remove('hidden');

        if (!graphiques.cpu) {
            graphiques.cpu = creerGraphique('dash-graph-cpu', 'CPU moyen');
            graphiques.ram = creerGraphique('dash-graph-ram', 'Mémoire moyenne');
        }

        const ag = document.getElementById('dash-agents');
        ag.textContent = d.now.agents_up + ' / ' + d.now.agents_total;
        ag.className   = 'text-2xl font-bold mt-1 ' + (d.now.agents_up === d.now.agents_total && d.now.agents_total > 0 ? 'text-green-600' : 'text-orange-500');

        document.getElementById('dash-cpu').textContent = pct(d.now.cpu_avg);
        document.getElementById('dash-ram').textContent = pct(d.now.ram_avg);

        const dk = document.getElementById('dash-disks');
        dk.textContent = d.now.disk_alerts;
        dk.className   = 'text-2xl font-bold mt-1 ' + (d.now.disk_alerts > 0 ? 'text-orange-500' : 'text-black');

        remplir(graphiques.cpu, d.series.cpu);
        remplir(graphiques.ram, d.series.ram);

        const tbody = document.getElementById('dash-hosts-body');
        tbody.replaceChildren();
        d.hosts.forEach(h => {
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-gray-50 transition-colors' + (h.machine_id ? ' cursor-pointer' : '');
            if (h.machine_id) {
                tr.addEventListener('click', () => {
                    window.location = 'index.php?page=machine_detail&id=' + encodeURIComponent(h.machine_id);
                });
            }

            const tdName = document.createElement('td');
            tdName.className = 'py-3 px-3 font-bold';
            tdName.textContent = h.hostname + ' ';
            const spanIp = document.createElement('span');
            spanIp.className = 'text-xs font-mono font-normal text-gray-400';
            spanIp.textContent = '(' + h.instance + ')';
            tdName.appendChild(spanIp);

            const tdAgent = document.createElement('td');
            tdAgent.className = 'py-3 px-3';
            const badge = document.createElement('span');
            badge.className = h.up
                ? 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-200'
                : 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-200';
            badge.textContent = h.up ? 'En ligne' : 'Hors ligne';
            tdAgent.appendChild(badge);

            const tdCpu = document.createElement('td');
            tdCpu.className = 'py-3 px-3 font-medium';
            tdCpu.textContent = pct(h.cpu);

            const tdRam = document.createElement('td');
            tdRam.className = 'py-3 px-3 font-medium';
            tdRam.textContent = pct(h.ram);

            const tdDisk = document.createElement('td');
            tdDisk.className = 'py-3 px-3 font-bold ' + (h.disk_max >= 90 ? 'text-red-600' : (h.disk_max >= 75 ? 'text-orange-500' : 'text-gray-700'));
            tdDisk.textContent = pct(h.disk_max);

            tr.append(tdName, tdAgent, tdCpu, tdRam, tdDisk);
            tbody.appendChild(tr);
        });

        document.getElementById('dash-sup-etat').textContent =
            'Source : Prometheus - mis à jour à ' + new Date().toLocaleTimeString('fr-FR');
    }

    async function charger() {
        try {
            const res = await fetch('index.php?page=metrics_controle&scope=dashboard&range=' + encodeURIComponent(duree), {credentials: 'same-origin'});
            const d = await res.json();
            d.ok ? afficher(d) : afficherErreur(d.error || 'Mesures indisponibles.');
        } catch (e) {
            afficherErreur('Impossible de charger les mesures du parc.');
        }
    }

    function choisirDuree(nouvelle) {
        duree = nouvelle;
        document.querySelectorAll('.dash-duree').forEach(b => {
            const actif = b.dataset.range === duree;
            b.classList.toggle('bg-black', actif);
            b.classList.toggle('text-white', actif);
            b.classList.toggle('border-black', actif);
        });
        charger();
    }

    document.querySelectorAll('.dash-duree').forEach(b => b.addEventListener('click', () => choisirDuree(b.dataset.range)));

    function demarrer() { minuteur = setInterval(charger, 30000); }
    document.addEventListener('visibilitychange', () => {
        clearInterval(minuteur);
        if (!document.hidden) { charger(); demarrer(); }
    });

    choisirDuree(duree);
    demarrer();
})();
</script>

<?php require __DIR__ . '/layout/footer.php'; ?>