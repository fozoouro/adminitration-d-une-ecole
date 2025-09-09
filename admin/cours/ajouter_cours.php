<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<div class="content">
<?php

$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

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

    // Vérification : tous les champs obligatoires
    if ($id_enseignant && $id_matiere && $id_classe && $id_annee) {
        
        // Si nouvelle matière
        if ($id_matiere === 'new' && $nouvelle_matiere) {
            // Vérifier si la matière existe déjà
            $stmt = $pdo->prepare("SELECT id_matiere FROM Matiere WHERE nom_matiere = ?");
            $stmt->execute([$nouvelle_matiere]);
            $matiere_exist = $stmt->fetchColumn();

            if ($matiere_exist) {
                $id_matiere = $matiere_exist;
            } else {
                $stmt = $pdo->prepare("INSERT INTO Matiere (nom_matiere) VALUES (?)");
                $stmt->execute([$nouvelle_matiere]);
                $id_matiere = $pdo->lastInsertId();
            }
        }

        // Insertion dans Cours
        $stmt = $pdo->prepare("INSERT INTO Cours (id_enseignant, id_matiere, id_classe, id_annee) 
                               VALUES (?, ?, ?, ?)");
        $stmt->execute([$id_enseignant, $id_matiere, $id_classe, $id_annee]);

        $_SESSION['success'] = "Cours ajouté avec succès.";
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

<h2>Ajouter un cours</h2>

<?php if (!empty($_SESSION['error'])): ?>
  <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<form method="post" class="row g-3 needs-validation" novalidate>
  <div class="col-md-3">
    <label class="form-label">Enseignant</label>
    <select name="enseignant" class="form-select" required>
      <option value="">-- Choisir --</option>
      <?php foreach ($enseignants as $e): ?>
        <option value="<?= $e['id_enseignant'] ?>"><?= $e['prenom']." ".$e['nom'] ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-md-3">
    <label class="form-label">Matière</label>
    <select name="matiere" class="form-select" required onchange="checkMatiere(this)">
      <option value="">-- Choisir --</option>
      <?php foreach ($matieres as $m): ?>
        <option value="<?= $m['id_matiere'] ?>"><?= $m['nom_matiere'] ?></option>
      <?php endforeach; ?>
      <option value="new">➕ Ajouter nouvelle matière</option>
    </select>
    <input type="text" name="nouvelle_matiere" id="nouvelleMatiere" 
           class="form-control mt-2" placeholder="Nouvelle matière" style="display:none;">
  </div>

  <div class="col-md-3">
    <label class="form-label">Classe</label>
    <select name="classe" class="form-select" required>
      <option value="">-- Choisir --</option>
      <?php foreach ($classes as $c): ?>
        <option value="<?= $c['id_classe'] ?>"><?= $c['nom_classe'] ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-md-3">
    <label class="form-label">Année</label>
    <select name="annee" class="form-select" required>
      <option value="">-- Choisir --</option>
      <?php foreach ($annees as $a): ?>
        <option value="<?= $a['id_annee'] ?>"><?= $a['libelle'] ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-12">
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="liste_cours.php" class="btn btn-secondary">Annuler</a>
  </div>
</form>



</div>

<?php include("../footer.php"); ?>
