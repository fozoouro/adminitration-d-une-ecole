<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<div class="content">
<?php

$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: liste_cours.php");
    exit;
}

// Charger les infos du cours
$stmt = $pdo->prepare("SELECT * FROM Cours WHERE id_cours = ?");
$stmt->execute([$id]);
$cours = $stmt->fetch();
if (!$cours) {
    $_SESSION['error'] = "Cours introuvable.";
    header("Location: liste_cours.php");
    exit;
}

// Charger données liées
$enseignants = $pdo->query("SELECT e.id_enseignant, u.nom, u.prenom 
                            FROM Enseignant e 
                            JOIN Utilisateur u ON e.id_utilisateur = u.id_utilisateur")->fetchAll();
$matieres = $pdo->query("SELECT id_matiere, nom_matiere FROM Matiere")->fetchAll();
$classes = $pdo->query("SELECT id_classe, nom_classe FROM Classe")->fetchAll();
$annees   = $pdo->query("SELECT id_annee, libelle FROM AnneeScolaire")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_enseignant = $_POST['enseignant'] ?? '';
    $id_matiere    = $_POST['matiere'] ?? '';
    $nouvelle_matiere = trim($_POST['nouvelle_matiere'] ?? '');
    $id_classe     = $_POST['classe'] ?? '';
    $id_annee      = $_POST['annee'] ?? '';

    // Si nouvelle matière
    if ($id_matiere === 'new' && $nouvelle_matiere) {
        $stmt = $pdo->prepare("INSERT INTO Matiere (nom_matiere) VALUES (?)");
        $stmt->execute([$nouvelle_matiere]);
        $id_matiere = $pdo->lastInsertId();
    }

    if ($id_enseignant && $id_matiere && $id_classe && $id_annee) {
        $stmt = $pdo->prepare("UPDATE Cours 
                               SET id_enseignant=?, id_matiere=?, id_classe=?, id_annee=? 
                               WHERE id_cours=?");
        $stmt->execute([$id_enseignant, $id_matiere, $id_classe, $id_annee, $id]);

        $_SESSION['success'] = "Cours modifié avec succès.";
        header("Location: liste_cours.php");
        exit;
    } else {
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
    }
}
?>
  <script>
  // Affiche le champ "Nouvelle matière" si "Ajouter nouvelle" est choisi
  function checkMatiere(select) {
    const input = document.getElementById('nouvelleMatiere');
    if (select.value === 'new') {
      input.style.display = 'block';
    } else {
      input.style.display = 'none';
    }
  }
  </script>

<h2>Modifier un cours</h2>

<?php if (!empty($_SESSION['error'])): ?>
  <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<form method="post" class="row g-3 needs-validation" novalidate>
  <div class="col-md-3">
    <label class="form-label">Enseignant</label>
    <select name="enseignant" class="form-select" required>
      <option value="">-- Choisir --</option>
      <?php foreach ($enseignants as $e): ?>
        <option value="<?= $e['id_enseignant'] ?>" 
          <?= ($cours['id_enseignant'] == $e['id_enseignant']) ? 'selected' : '' ?>>
          <?= $e['prenom']." ".$e['nom'] ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-md-3">
    <label class="form-label">Matière</label>
    <select name="matiere" class="form-select" required onchange="checkMatiere(this)">
      <option value="">-- Choisir --</option>
      <?php foreach ($matieres as $m): ?>
        <option value="<?= $m['id_matiere'] ?>" 
          <?= ($cours['id_matiere'] == $m['id_matiere']) ? 'selected' : '' ?>>
          <?= $m['nom_matiere'] ?>
        </option>
      <?php endforeach; ?>
      <option value="new">➕ Ajouter nouvelle matière</option>
    </select>
    <input type="text" name="nouvelle_matiere" id="nouvelleMatiere" 
           class="form-control mt-2" placeholder="Nouvelle matière" style="display:none;">
  </div>

  <div class="col-md-2">
    <label class="form-label">Classe</label>
    <select name="classe" class="form-select" required>
      <option value="">-- Choisir --</option>
      <?php foreach ($classes as $c): ?>
        <option value="<?= $c['id_classe'] ?>" 
          <?= ($cours['id_classe'] == $c['id_classe']) ? 'selected' : '' ?>>
          <?= $c['nom_classe'] ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-md-2">
    <label class="form-label">Année</label>
    <select name="annee" class="form-select" required>
      <option value="">-- Choisir --</option>
      <?php foreach ($annees as $a): ?>
        <option value="<?= $a['id_annee'] ?>" 
          <?= ($cours['id_annee'] == $a['id_annee']) ? 'selected' : '' ?>>
          <?= $a['libelle'] ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-md-2 d-flex align-items-end">
    <button type="submit" class="btn btn-success w-100">Mettre à jour</button>
  </div>
</form>

<p class="mt-4">
  <a href="liste_cours.php" class="btn btn-secondary">⬅ Retour à la liste</a>
</p>

</div>

<?php include("../footer.php"); ?>
