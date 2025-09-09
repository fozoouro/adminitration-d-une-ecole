<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<?php
// Récupération des années scolaires
$annees = $pdo->query("SELECT * FROM AnneeScolaire ORDER BY libelle DESC")->fetchAll(PDO::FETCH_ASSOC);

$annee_id = isset($_GET['annee']) ? intval($_GET['annee']) : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Initialisation tableau vide
$paiements = [];
$total = 0;

if ($annee_id > 0) {
    $sql = "SELECT p.*, u.nom, u.prenom, c.nom_classe 
            FROM Paiement p
            JOIN Eleve e ON p.id_eleve = e.id_eleve
            JOIN Utilisateur u ON e.id_utilisateur = u.id_utilisateur
            JOIN Inscription i ON e.id_eleve = i.id_eleve AND i.id_annee = p.id_annee
            JOIN Classe c ON i.id_classe = c.id_classe
            WHERE p.id_annee = :annee";

    if ($search !== "") {
        $sql .= " AND (u.nom LIKE :search OR u.prenom LIKE :search)";
    }

    $sql .= " ORDER BY p.date_paiement DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':annee', $annee_id, PDO::PARAM_INT);
    if ($search !== "") {
        $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
    }
    $stmt->execute();
    $paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calcul du total
    foreach ($paiements as $p) {
        $total += $p['montant'];
    }
}
?>

<div class="content">
    <h3>Historique des paiements</h3>

    <!-- Sélection de l'année -->
    <form method="get" class="row mb-3">
        <div class="col-md-4">
            <select name="annee" class="form-select" required onchange="this.form.submit()">
                <option value="">-- Sélectionnez une année scolaire --</option>
                <?php foreach($annees as $a): ?>
                    <option value="<?= $a['id_annee'] ?>" <?= ($annee_id == $a['id_annee']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($a['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($annee_id > 0): ?>
        <div class="col-md-4">
            <input type="text" name="search" placeholder="Rechercher un élève" class="form-control" value="<?= htmlspecialchars($search) ?>" oninput="this.form.submit()">
        </div>
        <?php endif; ?>
    </form>

    <?php if ($annee_id > 0): ?>
        <?php if (!empty($paiements)): ?>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Classe</th>
                        <th>Date</th>
                        <th>Période</th>
                        <th>Montant</th>
                        <th>Mode</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($paiements as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['nom']) ?></td>
                            <td><?= htmlspecialchars($p['prenom']) ?></td>
                            <td><?= htmlspecialchars($p['nom_classe']) ?></td>
                            <td><?= date("d/m/Y", strtotime($p['date_paiement'])) ?></td>
                            <td><?= htmlspecialchars($p['periode']) ?></td>
                            <td><?= number_format($p['montant'], 2, ',', ' ') ?> FCFA</td>
                            <td><?= htmlspecialchars($p['mode_paiement']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <h5>Total : <strong><?= number_format($total, 2, ',', ' ') ?> FCFA</strong></h5>
        <?php else: ?>
            <div class="alert alert-warning">Aucun paiement trouvé pour cette année scolaire.</div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include("../footer.php"); ?>