<?php
// Section "Supervision" de la fiche machine : chiffres actuels + courbes.
// Les mesures sont chargées en JavaScript depuis index.php?page=metrics_controle (JSON),
// puis rafraîchies toutes les 30 secondes. Variable attendue : $machine.
?>
<!-- Supervision en temps réel -->
<div id="supervision" data-machine-id="<?= (int)$machine['id'] ?>" class="p-8 bg-white border border-gray-200 rounded-2xl shadow-sm mb-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider">Supervision</h3>
            <p id="sup-etat" class="text-xs text-gray-500 mt-1">Chargement des mesures...</p>
        </div>
        <div class="flex gap-2" id="sup-durees">
            <?php foreach (['15m' => '15 min', '1h' => '1 h', '6h' => '6 h', '24h' => '24 h'] as $k => $libelle): ?>
                <button type="button" data-range="<?= $k ?>"
                        class="sup-duree px-3 py-1.5 text-xs font-bold rounded-2xl border border-gray-300 hover:bg-gray-50 transition-colors">
                    <?= $libelle ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Message si les mesures ne sont pas disponibles -->
    <div id="sup-erreur" class="hidden text-sm text-gray-500 bg-gray-50 border border-gray-200 rounded-2xl p-4"></div>

    <div id="sup-contenu" class="hidden">
        <!-- Chiffres actuels -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="p-4 border border-gray-200 rounded-2xl">
                <div class="text-gray-400 text-xs font-bold uppercase">Processeur</div>
                <div id="sup-cpu" class="text-2xl font-bold mt-1">-</div>
            </div>
            <div class="p-4 border border-gray-200 rounded-2xl">
                <div class="text-gray-400 text-xs font-bold uppercase">Mémoire utilisée</div>
                <div id="sup-ram" class="text-2xl font-bold mt-1">-</div>
            </div>
            <div class="p-4 border border-gray-200 rounded-2xl">
                <div class="text-gray-400 text-xs font-bold uppercase">Allumé depuis</div>
                <div id="sup-uptime" class="text-2xl font-bold mt-1">-</div>
            </div>
            <div class="p-4 border border-gray-200 rounded-2xl">
                <div class="text-gray-400 text-xs font-bold uppercase">Agent de supervision</div>
                <div id="sup-agent" class="text-2xl font-bold mt-1">-</div>
            </div>
        </div>

        <!-- Courbes -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <div>
                <div class="text-gray-400 text-xs font-bold uppercase mb-2">Processeur (%)</div>
                <div class="h-48"><canvas id="graph-cpu"></canvas></div>
            </div>
            <div>
                <div class="text-gray-400 text-xs font-bold uppercase mb-2">Mémoire utilisée (%)</div>
                <div class="h-48"><canvas id="graph-ram"></canvas></div>
            </div>
            <div>
                <div class="text-gray-400 text-xs font-bold uppercase mb-2">Réseau (débit)</div>
                <div class="h-48"><canvas id="graph-net"></canvas></div>
            </div>
            <div>
                <div class="text-gray-400 text-xs font-bold uppercase mb-2">Disques (lecture / écriture)</div>
                <div class="h-48"><canvas id="graph-disk"></canvas></div>
            </div>
        </div>

        <!-- Occupation des disques -->
        <div class="text-gray-400 text-xs font-bold uppercase mb-3">Occupation des disques</div>
        <div id="sup-disques" class="space-y-3"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script>
(function () {
    const bloc      = document.getElementById('supervision');
    const machineId = bloc.dataset.machineId;
    let duree       = '1h';
    let graphiques  = {};
    let minuteur    = null;

    // ---------- Mise en forme ----------
    const pct = v => (v === null || v === undefined) ? '-' : v.toLocaleString('fr-FR', {maximumFractionDigits: 1}) + ' %';

    function debit(octets) {
        if (octets === null || octets === undefined) return '-';
        const unites = ['o/s', 'Ko/s', 'Mo/s', 'Go/s'];
        let i = 0;
        while (octets >= 1024 && i < unites.length - 1) { octets /= 1024; i++; }
        return octets.toLocaleString('fr-FR', {maximumFractionDigits: 1}) + ' ' + unites[i];
    }

    function dureeLisible(sec) {
        if (sec === null || sec === undefined) return '-';
        const j = Math.floor(sec / 86400), h = Math.floor((sec % 86400) / 3600), m = Math.floor((sec % 3600) / 60);
        if (j > 0) return j + ' j ' + h + ' h';
        if (h > 0) return h + ' h ' + m + ' min';
        return m + ' min';
    }

    function heure(ts) {
        const d = new Date(ts * 1000);
        const opts = duree === '24h' || duree === '6h'
            ? {hour: '2-digit', minute: '2-digit'}
            : {hour: '2-digit', minute: '2-digit', second: '2-digit'};
        return d.toLocaleTimeString('fr-FR', opts);
    }

    function couleurSeuil(v) {
        if (v >= 90) return 'bg-red-500';
        if (v >= 75) return 'bg-orange-400';
        return 'bg-black';
    }

    // ---------- Graphiques ----------
    function creerGraphique(id, series, options) {
        const ctx = document.getElementById(id);
        return new Chart(ctx, {
            type: 'line',
            data: {labels: [], datasets: series.map(s => ({
                label: s.label, data: [], borderColor: s.couleur, backgroundColor: s.fond || 'transparent',
                fill: !!s.fond, borderWidth: 1.5, pointRadius: 0, tension: 0.25,
            }))},
            options: {
                responsive: true, maintainAspectRatio: false, animation: false,
                interaction: {mode: 'index', intersect: false},
                plugins: {
                    legend: {display: series.length > 1, position: 'bottom', labels: {boxWidth: 10, font: {size: 11}}},
                    tooltip: {callbacks: {label: c => c.dataset.label + ' : ' + options.format(c.parsed.y)}},
                },
                scales: {
                    x: {ticks: {maxTicksLimit: 6, font: {size: 10}}, grid: {display: false}},
                    y: {min: 0, max: options.max, ticks: {font: {size: 10}, callback: v => options.format(v)},
                        grid: {color: '#f3f4f6'}},
                },
            },
        });
    }

    function initGraphiques() {
        graphiques.cpu  = creerGraphique('graph-cpu',  [{label: 'Processeur', couleur: '#000', fond: 'rgba(0,0,0,0.06)'}], {max: 100, format: pct});
        graphiques.ram  = creerGraphique('graph-ram',  [{label: 'Mémoire', couleur: '#000', fond: 'rgba(0,0,0,0.06)'}],    {max: 100, format: pct});
        graphiques.net  = creerGraphique('graph-net',  [{label: 'Reçu', couleur: '#000'}, {label: 'Envoyé', couleur: '#9ca3af'}], {format: debit});
        graphiques.disk = creerGraphique('graph-disk', [{label: 'Lecture', couleur: '#000'}, {label: 'Écriture', couleur: '#f97316'}], {format: debit});
    }

    // Met une ou plusieurs séries dans un graphique (les séries ont les mêmes horodatages)
    function remplir(graphique, ...series) {
        const reference = series.find(s => s.length) || [];
        graphique.data.labels = reference.map(p => heure(p[0]));
        series.forEach((s, i) => { graphique.data.datasets[i].data = s.map(p => p[1]); });
        graphique.update();
    }

    // ---------- Affichage ----------
    function afficherErreur(message) {
        document.getElementById('sup-contenu').classList.add('hidden');
        const e = document.getElementById('sup-erreur');
        e.textContent = message;
        e.classList.remove('hidden');
        document.getElementById('sup-etat').textContent = 'Mesures indisponibles';
    }

    function afficher(d) {
        document.getElementById('sup-erreur').classList.add('hidden');
        document.getElementById('sup-contenu').classList.remove('hidden');
        if (!graphiques.cpu) initGraphiques();

        document.getElementById('sup-cpu').textContent    = pct(d.now.cpu);
        document.getElementById('sup-ram').textContent    = pct(d.now.ram);
        document.getElementById('sup-uptime').textContent = dureeLisible(d.now.uptime);
        const agent = document.getElementById('sup-agent');
        agent.textContent = d.agent_up ? 'En ligne' : 'Hors ligne';
        agent.className   = 'text-2xl font-bold mt-1 ' + (d.agent_up ? 'text-green-600' : 'text-red-600');

        remplir(graphiques.cpu,  d.series.cpu);
        remplir(graphiques.ram,  d.series.ram);
        remplir(graphiques.net,  d.series.net_rx, d.series.net_tx);
        remplir(graphiques.disk, d.series.disk_read, d.series.disk_write);

        // Barres d'occupation (textContent : aucun nom de disque n'est interprété comme du HTML)
        const conteneur = document.getElementById('sup-disques');
        conteneur.replaceChildren();
        Object.entries(d.now.disks).forEach(([nom, valeur]) => {
            const ligne = document.createElement('div');
            ligne.innerHTML = '<div class="flex justify-between text-xs mb-1"><span class="font-mono"></span><span class="font-bold"></span></div>'
                            + '<div class="w-full bg-gray-100 rounded-full h-2"><div class="h-2 rounded-full"></div></div>';
            ligne.querySelector('.font-mono').textContent = nom;
            ligne.querySelector('.font-bold').textContent = pct(valeur);
            const barre = ligne.querySelector('.h-2.rounded-full:not(.bg-gray-100)');
            barre.style.width = Math.min(100, Math.max(0, valeur)) + '%';
            barre.classList.add(couleurSeuil(valeur));
            conteneur.appendChild(ligne);
        });
        if (!conteneur.children.length) conteneur.textContent = 'Aucune donnée de disque.';

        document.getElementById('sup-etat').textContent =
            'Source : Prometheus (' + d.instance + ') - mis à jour à ' + new Date().toLocaleTimeString('fr-FR');
    }

    // ---------- Chargement ----------
    async function charger() {
        try {
            const reponse = await fetch('index.php?page=metrics_controle&scope=machine&id=' + encodeURIComponent(machineId)
                                        + '&range=' + encodeURIComponent(duree), {credentials: 'same-origin'});
            const d = await reponse.json();
            d.ok ? afficher(d) : afficherErreur(d.error || 'Mesures indisponibles.');
        } catch (e) {
            afficherErreur('Impossible de charger les mesures.');
        }
    }

    function choisirDuree(nouvelle) {
        duree = nouvelle;
        document.querySelectorAll('.sup-duree').forEach(b => {
            const actif = b.dataset.range === duree;
            b.classList.toggle('bg-black', actif);
            b.classList.toggle('text-white', actif);
            b.classList.toggle('border-black', actif);
        });
        charger();
    }

    document.querySelectorAll('.sup-duree').forEach(b => b.addEventListener('click', () => choisirDuree(b.dataset.range)));

    // Rafraîchissement toutes les 30 s, en pause quand l'onglet n'est pas affiché
    function demarrer() { minuteur = setInterval(charger, 30000); }
    document.addEventListener('visibilitychange', () => {
        clearInterval(minuteur);
        if (!document.hidden) { charger(); demarrer(); }
    });

    choisirDuree(duree);
    demarrer();
})();
</script>
