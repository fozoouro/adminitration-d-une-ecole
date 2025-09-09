<?php
include("../header.php");
include("../sidebar.php");

// Charger années et classes
$annees  = $pdo->query("SELECT * FROM AnneeScolaire")->fetchAll(PDO::FETCH_ASSOC);
$classes = $pdo->query("SELECT * FROM Classe")->fetchAll(PDO::FETCH_ASSOC);

$id_annee  = $_GET['annee']  ?? null;
$id_classe = $_GET['classe'] ?? null;
$id_cours  = $_GET['cours']  ?? null;

// Charger cours uniquement si année + classe choisis
$cours = [];
if ($id_annee && $id_classe) {
    $stmt = $pdo->prepare("
        SELECT c.id_cours, m.nom_matiere, u.nom, u.prenom
        FROM Cours c
        JOIN Matiere m ON c.id_matiere = m.id_matiere
        JOIN Enseignant e ON c.id_enseignant = e.id_enseignant
        JOIN Utilisateur u ON e.id_utilisateur = u.id_utilisateur
        WHERE c.id_classe = ? AND c.id_annee = ?
    ");
    $stmt->execute([$id_classe, $id_annee]);
    $cours = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Charger élèves si année + classe choisis
$eleves = [];
if ($id_annee && $id_classe) {
    $stmt = $pdo->prepare("
        SELECT e.id_eleve, u.nom, u.prenom
        FROM Inscription i
        JOIN Eleve e ON i.id_eleve = e.id_eleve
        JOIN Utilisateur u ON e.id_utilisateur = u.id_utilisateur
        WHERE i.id_classe = ? AND i.id_annee = ?
    ");
    $stmt->execute([$id_classe, $id_annee]);
    $eleves = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="content">

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <h2>Saisie des notes</h2>

    <!-- Étape 1 : choisir année et classe -->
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
            <button class="btn btn-primary">Valider</button>
        </div>
    </form>

    <!-- Étape 2 : seulement si année et classe sont choisis -->
    <?php if ($id_annee && $id_classe && $eleves): ?>
        <form method="post" action="save_note.php">
            <input type="hidden" name="annee" value="<?= $id_annee ?>">
            <input type="hidden" name="classe" value="<?= $id_classe ?>">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Cours</label>
                    <select name="cours" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($cours as $co): ?>
                            <option value="<?= $co['id_cours'] ?>" <?= ($id_cours==$co['id_cours'])?'selected':'' ?>>
                                <?= htmlspecialchars($co['nom_matiere']." (".$co['prenom']." ".$co['nom'].")") ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Type de note</label>
                    <select name="type_note" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <option value="interrogation">Interrogation</option>
                        <option value="devoir">Devoir</option>
                        <option value="examen">Examen</option>
                    </select>
                </div>
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Élève</th>
                        <th>Note (/20)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($eleves as $el): ?>
                        <tr>
                            <td><?= htmlspecialchars($el['prenom']." ".$el['nom']) ?></td>
                            <td>
                                <input type="number" name="notes[<?= $el['id_eleve'] ?>]"
                                       class="form-control" step="0.25" min="0" max="20">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="mb-3">
                <button type="submit" class="btn btn-success">Enregistrer les notes</button>
                <a href="ajouter_note.php" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include("../footer.php"); ?>
