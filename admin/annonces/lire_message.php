<?php
include("../header.php");
include("../sidebar.php");

if (!isset($_SESSION['id_utilisateur']) || !isset($_GET['id'])) {
    header("Location: boite_messages.php");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id_msg = $_GET['id'];
$id_user = $_SESSION['id_utilisateur'];

// Vérifier que l'utilisateur est destinataire ou expéditeur
$stmt = $pdo->prepare("
    SELECT m.*, u1.nom AS exp_nom, u1.prenom AS exp_prenom, u1.role AS exp_role,
           u2.nom AS dest_nom, u2.prenom AS dest_prenom, u2.role AS dest_role
    FROM Message m
    JOIN Utilisateur u1 ON m.expediteur_id = u1.id_utilisateur
    JOIN Utilisateur u2 ON m.destinataire_id = u2.id_utilisateur
    WHERE m.id_message = ? AND (m.expediteur_id = ? OR m.destinataire_id = ?)
");
$stmt->execute([$id_msg, $id_user, $id_user]);
$msg = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$msg) {
    $_SESSION['error'] = "Message introuvable ou accès refusé.";
    header("Location: boite_messages.php");
    exit;
}
?>

<div class="content">
    <h2>Message : <?= htmlspecialchars($msg['sujet']) ?></h2>
    <p><strong>De :</strong> <?= htmlspecialchars($msg['exp_prenom'].' '.$msg['exp_nom'].' ('.$msg['exp_role'].')') ?></p>
    <p><strong>À :</strong> <?= htmlspecialchars($msg['dest_prenom'].' '.$msg['dest_nom'].' ('.$msg['dest_role'].')') ?></p>
    <p><strong>Date :</strong> <?= $msg['date_envoi'] ?></p>
    <hr>
    <p><?= nl2br(htmlspecialchars($msg['contenu'])) ?></p>
    <a href="boite_messages.php" class="btn btn-secondary mt-3">Retour</a>
</div>

<?php include("../footer.php"); ?>
