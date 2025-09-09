<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<div class="content">
<?php

$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Suppression d’un cours
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM Cours WHERE id_cours = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "Cours supprimé avec succès.";
    header("Location: liste_cours.php");
    exit;
}

// Liste des cours
$cours = $pdo->query("SELECT c.id_cours, u.nom, u.prenom, m.nom_matiere, cl.nom_classe, a.libelle
                      FROM Cours c
                      JOIN Enseignant e ON c.id_enseignant = e.id_enseignant
                      JOIN Utilisateur u ON e.id_utilisateur = u.id_utilisateur
                      JOIN Matiere m ON c.id_matiere = m.id_matiere
                      JOIN Classe cl ON c.id_classe = cl.id_classe
                      JOIN AnneeScolaire a ON c.id_annee = a.id_annee")->fetchAll();
?>


<h2>Liste des cours</h2>

<?php if (!empty($_SESSION['success'])): ?>
  <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<p>
  <a href="ajouter_cours.php" class="btn btn-primary">Ajouter un nouveau cours</a>
</p>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th>
      <th>Enseignant</th>
      <th>Matière</th>
      <th>Classe</th>
      <th>Année</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($cours as $c): ?>
      <tr>
        <td><?= $c['id_cours'] ?></td>
        <td><?= $c['prenom']." ".$c['nom'] ?></td>
        <td><?= $c['nom_matiere'] ?></td>
        <td><?= $c['nom_classe'] ?></td>
        <td><?= $c['libelle'] ?></td>
        <td>
          <a href="modifier_cours.php?id=<?= $c['id_cours'] ?>" class="btn btn-warning btn-sm">Modifier</a>
          <a href="liste_cours.php?delete=<?= $c['id_cours'] ?>" class="btn btn-danger btn-sm"
             onclick="return confirm('Supprimer ce cours ?')">Supprimer</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>


</div>

<?php include("../footer.php"); ?>
