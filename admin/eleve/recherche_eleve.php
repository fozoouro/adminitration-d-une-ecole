<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<?php
    $eleves = [];
    $search = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $search = trim($_POST['search'] ?? '');

        if ($search !== '') {
            $sql = "SELECT e.id_eleve, u.nom, u.prenom, e.date_naissance, e.adresse,
                        p.id_parent, up.nom AS nom_parent, up.prenom AS prenom_parent, p.telephone,
                        c.nom_classe, a.libelle AS annee_scolaire
                    FROM Eleve e
                    JOIN Utilisateur u ON e.id_utilisateur = u.id_utilisateur
                    JOIN Parent p ON e.id_parent = p.id_parent
                    JOIN Utilisateur up ON p.id_utilisateur = up.id_utilisateur
                    JOIN Inscription i ON e.id_eleve = i.id_eleve
                    JOIN Classe c ON i.id_classe = c.id_classe
                    JOIN AnneeScolaire a ON i.id_annee = a.id_annee
                    WHERE u.nom LIKE ? OR u.prenom LIKE ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(["%$search%", "%$search%"]);
            $eleves = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
?>
<div class="content">
    <h3>Recherche d'un élève</h3>
    <form method="post" class="row g-3">
        <div class="col-md-6">
            <label for="search" class="form-label">Nom ou prénom</label>
            <input type="text" name="search" id="search" value="<?= htmlspecialchars($search) ?>" class="form-control" placeholder="Ex: Dupont" required>
        </div>
        <div class="col-md-6 d-flex align-items-end">
            <button type="submit" class="btn btn-primary">Rechercher</button>
        </div>
    </form>

    <?php if (!empty($eleves)): ?>
        <table class="table table-bordered table-striped mt-4">
            <thead class="table-dark">
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Date naissance</th>
                    <th>Adresse</th>
                    <th>Nom parent</th>
                    <th>Téléphone parent</th>
                    <th>Classe</th>
                    <th>Année scolaire</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($eleves as $el): ?>
                    <tr>
                        <td><?= htmlspecialchars($el['nom']) ?></td>
                        <td><?= htmlspecialchars($el['prenom']) ?></td>
                        <td><?= $el['date_naissance'] ?></td>
                        <td><?= htmlspecialchars($el['adresse']) ?></td>
                        <td><?= htmlspecialchars($el['nom_parent']) ?> <?= htmlspecialchars($el['prenom_parent']) ?></td>
                        <td><?= htmlspecialchars($el['telephone']) ?></td>
                        <td><?= htmlspecialchars($el['nom_classe']) ?></td>
                        <td><?= htmlspecialchars($el['annee_scolaire']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <p class="mt-4 alert alert-warning">Aucun élève trouvé.</p>
    <?php endif; ?>
</div>

<?php include("../footer.php"); ?>