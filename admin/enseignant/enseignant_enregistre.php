<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<?php
if (!isset($_SESSION['enseignant_info'])) {
    header("Location: ajouter_enseignant.php");
    exit;
}

$enseignant = $_SESSION['enseignant_info'];
unset($_SESSION['enseignant_info']);
?>

<div class="content">
    <h3>Enseignant enregistré avec succès !</h3>
    <table class="table table-bordered">
        <tr><th>Nom</th><td><?=htmlspecialchars($enseignant['nom'])?></td></tr>
        <tr><th>Prénom</th><td><?=htmlspecialchars($enseignant['prenom'])?></td></tr>
        <tr><th>Email</th><td><?=htmlspecialchars($enseignant['email'])?></td></tr>
        <tr><th>Date de naissance</th><td><?=htmlspecialchars($enseignant['date_naissance'])?></td></tr>
        <tr><th>Téléphone</th><td><?=htmlspecialchars($enseignant['telephone'])?></td></tr>
        <tr><th>Identifiant</th><td><?=htmlspecialchars($enseignant['identifiant'])?></td></tr>
        <tr><th>Mot de passe</th><td><?=htmlspecialchars($enseignant['mot_de_passe'])?></td></tr>
    </table>

    <a href="ajouter_enseignant.php" class="btn btn-primary mt-3">Ajouter un autre enseignant</a>
</div>

<?php include("../footer.php"); ?>