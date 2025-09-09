<?php
include("../header.php");
include("../sidebar.php");

// Connexion PDO
$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// 1️⃣ Récupérer l'année scolaire la plus récente
$stmt = $pdo->query("SELECT * FROM AnneeScolaire ORDER BY id_annee DESC LIMIT 1");
$annee = $stmt->fetch(PDO::FETCH_ASSOC);
$id_annee = $annee['id_annee'] ?? null;

// 2️⃣ Charger toutes les classes
$classes = $pdo->query("SELECT * FROM Classe")->fetchAll(PDO::FETCH_ASSOC);
$id_classe = $_GET['classe'] ?? null;

// 3️⃣ Taux de réussite par matière
$taux_matieres = [];
if ($id_classe && $id_annee) {
    $stmt = $pdo->prepare("
        SELECT m.nom_matiere, 
               AVG(n.note) AS moyenne
        FROM Note n
        JOIN Cours c ON n.id_cours = c.id_cours
        JOIN Matiere m ON c.id_matiere = m.id_matiere
        WHERE c.id_classe = ? AND c.id_annee = ?
        GROUP BY m.id_matiere
    ");
    $stmt->execute([$id_classe, $id_annee]);
    $taux_matieres = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 4️⃣ Classement par élève
$classement = [];
if ($id_classe && $id_annee) {
    $stmt = $pdo->prepare("
        SELECT e.id_eleve, u.nom, u.prenom, AVG(n.note) AS moyenne
        FROM Note n
        JOIN Cours c ON n.id_cours = c.id_cours
        JOIN Eleve e ON n.id_eleve = e.id_eleve
        JOIN Utilisateur u ON e.id_utilisateur = u.id_utilisateur
        WHERE c.id_classe = ? AND c.id_annee = ?
        GROUP BY e.id_eleve
        ORDER BY moyenne DESC
    ");
    $stmt->execute([$id_classe, $id_annee]);
    $classement = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 5️⃣ Progression d’un élève (optionnel, prend le premier de la classe si aucun choisi)
$eleve_id = $_GET['eleve'] ?? ($classement[0]['id_eleve'] ?? null);
$progression = [];
if ($eleve_id) {
    $stmt = $pdo->prepare("
        SELECT t.libelle AS trimestre, AVG(n.note) AS moyenne
        FROM Note n
        JOIN Cours c ON n.id_cours = c.id_cours
        JOIN Trimestre t ON n.id_trimestre = t.id_trimestre
        WHERE n.id_eleve = ? AND c.id_annee = ?
        GROUP BY t.id_trimestre
        ORDER BY t.id_trimestre
    ");
    $stmt->execute([$eleve_id, $id_annee]);
    $progression = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="content">
    <h2>Tableau de bord Administrateur</h2>

    <!-- Sélection de la classe -->
    <form method="get" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">Classe</label>
            <select name="classe" class="form-select" onchange="this.form.submit()">
                <option value="">-- Toutes les classes --</option>
                <?php foreach ($classes as $c): ?>
                    <option value="<?= $c['id_classe'] ?>" <?= ($id_classe==$c['id_classe'])?'selected':'' ?>>
                        <?= htmlspecialchars($c['nom_classe']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>

    <?php if ($id_classe): ?>
        <!-- Graphique 1: Taux de réussite par matière -->
        <h4>Taux de réussite par matière</h4>
        <canvas id="chartMatieres"></canvas>

        <!-- Graphique 2: Classement par élève -->
        <h4 class="mt-4">Classement par élève</h4>
        <canvas id="chartClassement"></canvas>

        <!-- Graphique 3: Progression d'un élève -->
        <?php if ($progression): ?>
            <h4 class="mt-4">Progression de l'élève <?= htmlspecialchars($classement[0]['prenom'].' '.$classement[0]['nom']) ?></h4>
            <canvas id="chartProgression"></canvas>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if ($taux_matieres): ?>
new Chart(document.getElementById('chartMatieres'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($taux_matieres,'nom_matiere')) ?>,
        datasets: [{
            label: 'Moyenne par matière',
            data: <?= json_encode(array_map(fn($t)=>floatval($t['moyenne']), $taux_matieres)) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.7)'
        }]
    },
    options: { scales: { y: { beginAtZero: true, max: 20 } } }
});
<?php endif; ?>

<?php if ($classement): ?>
new Chart(document.getElementById('chartClassement'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_map(fn($c)=>$c['prenom'].' '.$c['nom'], $classement)) ?>,
        datasets: [{
            label: 'Moyenne générale',
            data: <?= json_encode(array_map(fn($c)=>floatval($c['moyenne']), $classement)) ?>,
            backgroundColor: 'rgba(255, 99, 132, 0.7)'
        }]
    },
    options: { scales: { y: { beginAtZero: true, max: 20 } } }
});
<?php endif; ?>

<?php if ($progression): ?>
new Chart(document.getElementById('chartProgression'), {
    type: 'line',
    data: {
        labels: <?= json_encode(array_column($progression,'trimestre')) ?>,
        datasets: [{
            label: 'Moyenne de l\'élève',
            data: <?= json_encode(array_map(fn($p)=>floatval($p['moyenne']), $progression)) ?>,
            borderColor: 'rgba(75, 192, 192, 1)',
            fill: false,
            tension: 0.3
        }]
    },
    options: { scales: { y: { beginAtZero: true, max: 20 } } }
});
<?php endif; ?>
</script>

<?php include("../footer.php"); ?>
