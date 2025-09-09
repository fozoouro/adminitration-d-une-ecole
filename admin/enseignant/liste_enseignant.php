<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<?php
// On récupère les enseignants avec leurs matières directement liées
$sql = "
SELECT 
  e.id_enseignant,
  u.nom,
  u.prenom,
  u.email,
  e.date_naissance,
  e.telephone
FROM Enseignant e
JOIN Utilisateur u ON e.id_utilisateur = u.id_utilisateur
ORDER BY u.nom, u.prenom
";

$enseignants = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content">
    <h2>Liste des enseignants</h2>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Date de naissance</th>
                <th>Téléphone</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($enseignants as $e): ?>
            <tr>
                <td><?= htmlspecialchars($e['nom']) ?></td>
                <td><?= htmlspecialchars($e['prenom']) ?></td>
                <td><?= htmlspecialchars($e['email']) ?></td>
                <td><?= htmlspecialchars($e['date_naissance']) ?></td>
                <td><?= htmlspecialchars($e['telephone']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include("../footer.php"); ?>