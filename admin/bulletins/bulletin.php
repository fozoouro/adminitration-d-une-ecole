<?php
include("../header.php");
include("../sidebar.php");

// Charger années et classes
$annees  = $pdo->query("SELECT * FROM AnneeScolaire")->fetchAll(PDO::FETCH_ASSOC);
$classes = $pdo->query("SELECT * FROM Classe")->fetchAll(PDO::FETCH_ASSOC);

$id_annee  = $_GET['annee']  ?? null;
$id_classe = $_GET['classe'] ?? null;
?>

<div class="content">
    <h2>Bulletin final</h2>

    <!-- Sélection année / classe -->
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
            <button class="btn btn-primary">Afficher le bulletin</button>
        </div>
    </form>

    <?php if ($id_annee && $id_classe): 
        // Récupérer élèves
        $stmt = $pdo->prepare("
            SELECT e.id_eleve, u.nom, u.prenom
            FROM Inscription i
            JOIN Eleve e ON i.id_eleve = e.id_eleve
            JOIN Utilisateur u ON e.id_utilisateur = u.id_utilisateur
            WHERE i.id_classe = ? AND i.id_annee = ?
        ");
        $stmt->execute([$id_classe, $id_annee]);
        $eleves = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Récupérer matières de la classe
        $stmt = $pdo->prepare("
            SELECT DISTINCT m.id_matiere, m.nom_matiere
            FROM Cours c
            JOIN Matiere m ON c.id_matiere = m.id_matiere
            WHERE c.id_classe = ? AND c.id_annee = ?
        ");
        $stmt->execute([$id_classe, $id_annee]);
        $matieres = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

        <table class="table table-bordered">
            <thead class="table-dark text-center">
                <tr>
                    <th>Élève</th>
                    <?php foreach ($matieres as $m): ?>
                        <th><?= htmlspecialchars($m['nom_matiere']) ?></th>
                    <?php endforeach; ?>
                    <th>Moyenne générale</th>
                    <th>Mention</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($eleves as $el): 
                    $total = 0;
                    $count = 0;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($el['prenom'].' '.$el['nom']) ?></td>
                        <?php foreach ($matieres as $m): 
                            // Moyenne par matière
                            $stmt = $pdo->prepare("
                                SELECT AVG(note) as moyenne
                                FROM Note n
                                JOIN Cours c ON n.id_cours = c.id_cours
                                WHERE n.id_eleve = ? AND c.id_matiere = ? AND n.id_annee = ?
                            ");
                            $stmt->execute([$el['id_eleve'], $m['id_matiere'], $id_annee]);
                            $res = $stmt->fetch(PDO::FETCH_ASSOC);
                            $moyenne = $res['moyenne'] ?? 0;
                            $total += $moyenne;
                            if ($moyenne > 0) $count++;
                        ?>
                            <td class="text-center"><?= $moyenne ? number_format($moyenne,2) : '-' ?></td>
                        <?php endforeach; ?>
                        <?php 
                            $moyenne_generale = $count ? $total/$count : 0;
                            if ($moyenne_generale >= 16) $mention = "Très Bien";
                            elseif ($moyenne_generale >= 14) $mention = "Bien";
                            elseif ($moyenne_generale >= 12) $mention = "Assez Bien";
                            elseif ($moyenne_generale >= 10) $mention = "Passable";
                            else $mention = "Insuffisant";
                        ?>
                        <td class="text-center"><?= number_format($moyenne_generale,2) ?></td>
                        <td class="text-center"><?= $mention ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>
</div>

<?php include("../footer.php"); ?>
