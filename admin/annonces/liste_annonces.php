<?php
include("../header.php");
include("../sidebar.php");

$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Récupérer toutes les annonces (les plus récentes en premier)
$annonces = $pdo->query("SELECT * FROM Annonce ORDER BY date_publication DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content">
    <h2>Liste des annonces</h2>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <a href="ajouter_annonce.php" class="btn btn-primary mb-3">Nouvelle annonce</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Date</th>
                <th>Motif</th>
                <th>Contenu</th>
                <th>Fichier</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($annonces): ?>
                <?php foreach ($annonces as $a): ?>
                    <tr>
                        <td><?= htmlspecialchars($a['date_publication']) ?></td>
                        <td><?= htmlspecialchars($a['motif']) ?></td>
                        <td><?= nl2br(htmlspecialchars($a['contenu'])) ?></td>
                        <td>
                            <?php if ($a['fichier']): ?>
                                <a href="../<?= htmlspecialchars($a['fichier']) ?>" target="_blank">Télécharger</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="modifier_annonce.php?id=<?= $a['id_annonce'] ?>" class="btn btn-sm btn-warning">Modifier</a>
                            <a href="supprimer_annonce.php?id=<?= $a['id_annonce'] ?>" class="btn btn-sm btn-danger" 
                               onclick="return confirm('Voulez-vous vraiment supprimer cette annonce ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">Aucune annonce trouvée</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include("../footer.php"); ?>
