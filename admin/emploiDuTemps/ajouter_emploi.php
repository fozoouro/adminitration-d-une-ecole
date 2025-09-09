<?php
include("../header.php");
include("../sidebar.php");

$annee   = $_GET['annee']   ?? null;
$classe  = $_GET['classe']  ?? null;
$jour    = $_GET['jour']    ?? null;
$creneau = $_GET['creneau'] ?? null;

if (!$annee || !$classe || !$jour || !$creneau) {
    header("Location: emploi_classe.php");
    exit;
}

// Récupérer la liste des cours pour la classe + année
$stmt = $pdo->prepare("
    SELECT c.id_cours, m.nom_matiere, u.prenom, u.nom
    FROM Cours c
    JOIN Matiere m     ON c.id_matiere = m.id_matiere
    JOIN Enseignant e  ON c.id_enseignant = e.id_enseignant
    JOIN Utilisateur u ON e.id_utilisateur = u.id_utilisateur
    WHERE c.id_classe = ? AND c.id_annee = ?
");
$stmt->execute([$classe, $annee]);
$cours = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content">
    <h2>Ajouter un cours (<?= htmlspecialchars($jour) ?>, créneau <?= $creneau ?>)</h2>

    <form method="post" action="save_emploi.php" class="row g-3 needs-validation" novalidate>
        <input type="hidden" name="annee" value="<?= $annee ?>">
        <input type="hidden" name="classe" value="<?= $classe ?>">
        <input type="hidden" name="jour" value="<?= $jour ?>">
        <input type="hidden" name="creneau" value="<?= $creneau ?>">

        <div class="col-md-6">
            <label class="form-label">Cours</label>
            <select name="cours" class="form-select" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($cours as $c): ?>
                    <option value="<?= $c['id_cours'] ?>">
                        <?= htmlspecialchars($c['nom_matiere']." - ".$c['prenom']." ".$c['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback">Veuillez choisir un cours.</div>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-success">Enregistrer</button>
            <a href="emploi_classe.php?annee=<?= $annee ?>&classe=<?= $classe ?>" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
