<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<?php
// Récupération classes et années
$classes = $pdo->query("SELECT * FROM Classe")->fetchAll(PDO::FETCH_ASSOC);
$annees  = $pdo->query("SELECT * FROM AnneeScolaire")->fetchAll(PDO::FETCH_ASSOC);

// Enregistrement frais
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_classe = $_POST['classe'];
    $id_annee = $_POST['annee'];
    $montant = $_POST['montant'];

    // Vérifie si existe déjà
    $check = $pdo->prepare("SELECT id_frais FROM FraisScolarite WHERE id_classe=? AND id_annee=?");
    $check->execute([$id_classe, $id_annee]);

    if ($check->rowCount() > 0) {
        // Mise à jour
        $update = $pdo->prepare("UPDATE FraisScolarite SET montant=? WHERE id_classe=? AND id_annee=?");
        $update->execute([$montant, $id_classe, $id_annee]);
        $msg = "Montant mis à jour avec succès.";
    } else {
        // Insertion
        $insert = $pdo->prepare("INSERT INTO FraisScolarite (id_classe, id_annee, montant) VALUES (?, ?, ?)");
        $insert->execute([$id_classe, $id_annee, $montant]);
        $msg = "Montant ajouté avec succès.";
    }
}
?>

<div class="content">
    <h2>Définir les frais de scolarité</h2>
    <?php if (!empty($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
    <form method="POST" class="row g-3">
        <div class="col-md-4">
            <label>Classe</label>
            <select name="classe" class="form-select" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach($classes as $c): ?>
                    <option value="<?= $c['id_classe'] ?>"><?= htmlspecialchars($c['nom_classe']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label>Année scolaire</label>
            <select name="annee" class="form-select" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach($annees as $a): ?>
                    <option value="<?= $a['id_annee'] ?>"><?= htmlspecialchars($a['libelle']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label>Montant (FCFA)</label>
            <input type="number" step="0.01" name="montant" class="form-control" required>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-success">Enregistrer</button>
        </div>
    </form>
</div>

<?php include("../footer.php"); ?>