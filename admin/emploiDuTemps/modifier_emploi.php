<?php
include("../header.php");
include("../sidebar.php");

$id       = $_GET['id']      ?? null;
$annee    = $_GET['annee']   ?? null;
$classe   = $_GET['classe']  ?? null;

if (!$id || !$annee || !$classe) {
    header("Location: emploi_classe.php");
    exit;
}

// Charger le cours existant
$stmt = $pdo->prepare("SELECT * FROM emploi_du_temps WHERE id_emploi=?");
$stmt->execute([$id]);
$emploi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$emploi) {
    header("Location: emploi_classe.php");
    exit;
}

// Récupérer liste cours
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
    <h2>Modifier un créneau</h2>

    <form method="post" action="update_emploi.php" class="row g-3 needs-validation" novalidate>
        <input type="hidden" name="id_emploi" value="<?= $id ?>">
        <input type="hidden" name="annee" value="<?= $annee ?>">
        <input type="hidden" name="classe" value="<?= $classe ?>">

        <div class="col-md-6">
            <label class="form-label">Cours</label>
            <select name="cours" class="form-select" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($cours as $c): ?>
                    <option value="<?= $c['id_cours'] ?>" <?= ($c['id_cours']==$emploi['id_cours'])?'selected':'' ?>>
                        <?= htmlspecialchars($c['nom_matiere']." - ".$c['prenom']." ".$c['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-warning">Modifier</button>
            <a href="emploi_classe.php?annee=<?= $annee ?>&classe=<?= $classe ?>" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
