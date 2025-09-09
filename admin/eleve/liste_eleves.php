<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<?php
    // Récupérer niveaux, classes, années scolaires
    $annees = $pdo->query("SELECT * FROM AnneeScolaire")->fetchAll(PDO::FETCH_ASSOC);
    $classes = $pdo->query("SELECT * FROM Classe")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content">
    <h3>Selectionner la classe pour afficher les eleves de cette classe</h3>
    <form action="" method="post">
        <div class="col-md-6 mb-3">
            <label for="annee">Année scolaire</label>
            <select id="annee" name="annee" required class="form-select">
                <option value="">-- Sélectionner une année scolaire --</option>
                <?php foreach($annees as $annee): ?>
                    <option value="<?= $annee['id_annee'] ?>"><?= htmlspecialchars($annee['libelle']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label for="classe">Classe</label>
            <select id="classe" name="classe" required class="form-select">
                <option value="">-- Sélectionner une classe --</option>
                <?php foreach($classes as $classes): ?>
                    <option value="<?= $classes['id_classe'] ?>"><?= htmlspecialchars($classes['nom_classe']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Afficher</button>
    </form>

    <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['annee']) && !empty($_POST['classe'])) {
            $id_annee = $_POST['annee'];
            $id_classe = $_POST['classe'];

            // Requête pour récupérer les élèves
            $sql = "
                SELECT 
                    e.id_eleve,
                    ue.nom AS nom_eleve,
                    ue.prenom AS prenom_eleve,
                    e.date_naissance,
                    e.adresse,
                    up.nom AS nom_parent,
                    up.prenom AS prenom_parent,
                    p.telephone,
                    up.email AS email_parent
                FROM Inscription i
                INNER JOIN Eleve e ON i.id_eleve = e.id_eleve
                INNER JOIN Utilisateur ue ON e.id_utilisateur = ue.id_utilisateur
                INNER JOIN Parent p ON e.id_parent = p.id_parent
                INNER JOIN Utilisateur up ON p.id_utilisateur = up.id_utilisateur
                WHERE i.id_annee = :id_annee
                AND i.id_classe = :id_classe
                ORDER BY ue.nom, ue.prenom
            ";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':id_annee' => $id_annee,
                ':id_classe' => $id_classe
            ]);
            $eleves = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($eleves) {
                echo '<h4 class="mt-4">Liste des élèves</h4>';
                echo '<table class="table table-striped table-bordered">';
                echo '<thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Nom élève</th>
                            <th>Prénom élève</th>
                            <th>Date naissance</th>
                            <th>Adresse</th>
                            <th>Nom parent</th>
                            <th>Prénom parent</th>
                            <th>Téléphone</th>
                            <th>Email parent</th>
                        </tr>
                    </thead><tbody>';

                $n = 1;
                foreach ($eleves as $row) {
                    echo '<tr>
                            <td>' . $n++ . '</td>
                            <td>' . htmlspecialchars($row['nom_eleve']) . '</td>
                            <td>' . htmlspecialchars($row['prenom_eleve']) . '</td>
                            <td>' . htmlspecialchars($row['date_naissance']) . '</td>
                            <td>' . htmlspecialchars($row['adresse']) . '</td>
                            <td>' . htmlspecialchars($row['nom_parent']) . '</td>
                            <td>' . htmlspecialchars($row['prenom_parent']) . '</td>
                            <td>' . htmlspecialchars($row['telephone']) . '</td>
                            <td>' . htmlspecialchars($row['email_parent']) . '</td>
                        </tr>';
                }
                echo '</tbody></table>';
            } else {
                echo '<div class="alert alert-warning mt-4">Aucun élève trouvé pour cette classe et année.</div>';
            }
        }
    ?>
</div>

<?php include("../footer.php"); ?>