<?php
include("../header.php");
include("../sidebar.php");

$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id = $_GET['id'] ?? null;

if (!$id) {
    $_SESSION['error'] = "Annonce introuvable.";
    header("Location: liste_annonces.php");
    exit;
}

// Récupérer l'annonce
$stmt = $pdo->prepare("SELECT * FROM Annonce WHERE id_annonce = ?");
$stmt->execute([$id]);
$annonce = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$annonce) {
    $_SESSION['error'] = "Annonce introuvable.";
    header("Location: liste_annonces.php");
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $motif   = trim($_POST['motif']);
    $contenu = trim($_POST['contenu']);
    $date    = $_POST['date_publication'];

    // Gérer le fichier (facultatif)
    $fichier = $annonce['fichier'];
    if (!empty($_FILES['fichier']['name'])) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $targetFile = $targetDir . basename($_FILES['fichier']['name']);
        if (move_uploaded_file($_FILES['fichier']['tmp_name'], $targetFile)) {
            $fichier = "uploads/" . basename($_FILES['fichier']['name']);
        }
    }

    $stmt = $pdo->prepare("UPDATE Annonce SET motif=?, contenu=?, fichier=?, date_publication=? WHERE id_annonce=?");
    $stmt->execute([$motif, $contenu, $fichier, $date, $id]);

    $_SESSION['success'] = "Annonce modifiée avec succès.";
    header("Location: liste_annonces.php");
    exit;
}
?>

<div class="content">
    <h2>Modifier l'annonce</h2>

    <form method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="mb-3">
            <label class="form-label">Motif</label>
            <input type="text" name="motif" class="form-control" value="<?= htmlspecialchars($annonce['motif']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Contenu</label>
            <textarea name="contenu" class="form-control" rows="5" required><?= htmlspecialchars($annonce['contenu']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Fichier (optionnel)</label>
            <input type="file" name="fichier" class="form-control">
            <?php if ($annonce['fichier']): ?>
                <small>Fichier actuel : <a href="../<?= htmlspecialchars($annonce['fichier']) ?>" target="_blank">Télécharger</a></small>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Date de publication</label>
            <input type="date" name="date_publication" class="form-control" value="<?= $annonce['date_publication'] ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="liste_annonces.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<?php include("../footer.php"); ?>
