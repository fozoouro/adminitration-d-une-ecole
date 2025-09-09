<?php
include("../header.php");
include("../sidebar.php");

// Récupérer années et classes
$annees  = $pdo->query("SELECT * FROM AnneeScolaire")->fetchAll(PDO::FETCH_ASSOC);
$classes = $pdo->query("SELECT * FROM Classe")->fetchAll(PDO::FETCH_ASSOC);

// Filtres
$id_annee  = $_GET['annee']  ?? null;
$id_classe = $_GET['classe'] ?? null;

// Jours (conformes à ton ENUM)
$jours = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi'];

// Charger tous les créneaux unitaires (1h)
$creneaux = $pdo->query("
    SELECT id_creneau, numero,
           TIME_FORMAT(heure_debut,'%H:%i') AS hd,
           TIME_FORMAT(heure_fin,'%H:%i') AS hf
    FROM Creneau
    ORDER BY numero
")->fetchAll(PDO::FETCH_ASSOC);

// Charger l'emploi du temps (si filtre choisi)
$map = [];
if ($id_annee && $id_classe) {
    $stmt = $pdo->prepare("
        SELECT e.id_emploi, e.jour, e.id_creneau,
               m.nom_matiere,
               u.prenom AS prof_prenom, u.nom AS prof_nom
        FROM emploi_du_temps e
        JOIN Cours co       ON e.id_cours = co.id_cours
        JOIN Matiere m      ON co.id_matiere = m.id_matiere
        JOIN Enseignant en  ON co.id_enseignant = en.id_enseignant
        JOIN Utilisateur u  ON en.id_utilisateur = u.id_utilisateur
        WHERE e.id_classe = ? AND e.id_annee = ?
    ");
    $stmt->execute([$id_classe, $id_annee]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $map[$r['jour']][$r['id_creneau']] = $r;
    }
}
?>
<div class="content">
    <h2>Emploi du temps</h2>

    <!-- Sélection -->
    <form method="get" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">Année scolaire</label>
            <select name="annee" class="form-select" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($annees as $a): ?>
                    <option value="<?= $a['id_annee'] ?>" <?= ($id_annee==$a['id_annee'])?'selected':'' ?>>
                        <?= htmlspecialchars($a['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Classe</label>
            <select name="classe" class="form-select" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($classes as $c): ?>
                    <option value="<?= $c['id_classe'] ?>" <?= ($id_classe==$c['id_classe'])?'selected':'' ?>>
                        <?= htmlspecialchars($c['nom_classe']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 align-self-end">
            <button class="btn btn-primary">Afficher</button>
        </div>
    </form>

    <?php if ($id_annee && $id_classe): ?>
        <table class="table table-bordered text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Heure</th>
                    <?php foreach ($jours as $j): ?>
                        <th><?= $j ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($creneaux as $cr): ?>
                <tr>
                    <td><strong><?= $cr['hd'] ?> - <?= $cr['hf'] ?></strong></td>
                    <?php foreach ($jours as $j): ?>
                        <td>
                            <?php if (isset($map[$j][$cr['id_creneau']])): 
                                $e = $map[$j][$cr['id_creneau']]; ?>
                                <div><strong><?= htmlspecialchars($e['nom_matiere']) ?></strong></div>
                                <small><?= htmlspecialchars($e['prof_prenom'].' '.$e['prof_nom']) ?></small>
                                <div class="mt-1">
                                    <a class="btn btn-sm btn-warning"
                                       href="modifier_emploi.php?id=<?= $e['id_emploi'] ?>&annee=<?= $id_annee ?>&classe=<?= $id_classe ?>">
                                        Modifier
                                    </a>
                                    <a class="btn btn-sm btn-danger"
                                       href="supprimer_emploi.php?id=<?= $e['id_emploi'] ?>&annee=<?= $id_annee ?>&classe=<?= $id_classe ?>"
                                       onclick="return confirm('Supprimer ce cours ?')">
                                        Supprimer
                                    </a>
                                </div>
                            <?php else: ?>
                                <a class="btn btn-sm btn-success"
                                   href="ajouter_emploi.php?classe=<?= $id_classe ?>&annee=<?= $id_annee ?>&jour=<?= urlencode($j) ?>&creneau=<?= $cr['id_creneau'] ?>">
                                    +
                                </a>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>

                <!-- Lignes de pause -->
                <?php if ((int)$cr['numero'] === 3): ?>
                    <tr class="table-secondary">
                        <td colspan="<?= count($jours)+1 ?>"><em>Pause (09:45 - 10:00)</em></td>
                    </tr>
                <?php elseif ((int)$cr['numero'] === 5): ?>
                    <tr class="table-secondary">
                        <td colspan="<?= count($jours)+1 ?>"><em>Pause déjeuner (12:00 - 15:00)</em></td>
                    </tr>
                <?php endif; ?>

            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
