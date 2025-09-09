<?php
include("../header.php");
include("../sidebar.php");

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../connexion.php");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id_user = $_SESSION['id_utilisateur'];

// Messages reçus
$stmt = $pdo->prepare("
    SELECT m.id_message, m.sujet, m.contenu, m.date_envoi,
           u.nom, u.prenom
    FROM Message m
    JOIN Utilisateur u ON m.expediteur_id = u.id_utilisateur
    WHERE m.destinataire_id = ?
    ORDER BY m.date_envoi DESC
");
$stmt->execute([$id_user]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content">
    <h2>Mes messages reçus</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Expéditeur</th>
                <th>Sujet</th>
                <th>Date</th>
                <th>Message</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($messages as $m): ?>
            <tr>
                <td><?= htmlspecialchars($m['prenom'].' '.$m['nom']) ?></td>
                <td><?= htmlspecialchars($m['sujet']) ?></td>
                <td><?= $m['date_envoi'] ?></td>
                <td><?= nl2br(htmlspecialchars($m['contenu'])) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include("../footer.php"); ?>
