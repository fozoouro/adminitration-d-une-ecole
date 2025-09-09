<?php
include("../header.php");
include("../sidebar.php");

// Connexion PDO
$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $motif = trim($_POST['motif'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    $fichier = null;

    // Vérification des champs obligatoires
    if (!$motif || !$contenu) {
        $_SESSION['error'] = "Veuillez remplir tous les champs obligatoires.";
        header("Location: ajouter_annonce.php");
        exit;
    }

    // Gestion de l'upload
    if (!empty($_FILES['fichier']['name'])) {
        $allowed = ['pdf','jpg','jpeg','png','doc','docx'];
        $ext = strtolower(pathinfo($_FILES['fichier']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $_SESSION['error'] = "Format de fichier non autorisé !";
            header("Location: ajouter_annonce.php");
            exit;
        }
        $fichier = 'uploads/'.uniqid().'_'.basename($_FILES['fichier']['name']);
        move_uploaded_file($_FILES['fichier']['tmp_name'], '../'.$fichier);
    }

    // Insertion en base
    $stmt = $pdo->prepare("INSERT INTO Annonce (motif, contenu, fichier, date_publication) VALUES (?, ?, ?, CURDATE())");
    $stmt->execute([$motif, $contenu, $fichier]);

    $_SESSION['success'] = "Annonce ajoutée avec succès !";
    header("Location: liste_annonces.php");
    exit;
}
?>

<div class="content">
    <h2>Ajouter une annonce</h2>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="mb-3">
            <label class="form-label">Motif *</label>
            <input type="text" name="motif" class="form-control" required>
            <div class="invalid-feedback">Veuillez saisir un motif.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Contenu *</label>
            <textarea name="contenu" class="form-control" rows="5" required></textarea>
            <div class="invalid-feedback">Veuillez saisir le contenu de l'annonce.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Fichier (optionnel)</label>
            <input type="file" name="fichier" class="form-control">
            <small class="text-muted">Formats autorisés: pdf, jpg, jpeg, png, doc, docx</small>
        </div>
        <button type="submit" class="btn btn-primary">Ajouter</button>
        <a href="liste_annonces.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<script>
(() => {
  'use strict';
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>

<?php include("../footer.php"); ?>
