<?php
session_start();
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../connexion.php");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$expediteur = $_SESSION['id_utilisateur'];
$destinataire = $_POST['destinataire'] ?? null;
$sujet = trim($_POST['sujet'] ?? '');
$contenu = trim($_POST['contenu'] ?? '');

if (!$destinataire || !$sujet || !$contenu) {
    $_SESSION['error'] = "Tous les champs sont obligatoires.";
    header("Location: envoyer_message.php");
    exit;
}

$stmt = $pdo->prepare("INSERT INTO Message (expediteur_id, destinataire_id, sujet, contenu, date_envoi) VALUES (?, ?, ?, ?, NOW())");
$stmt->execute([$expediteur, $destinataire, $sujet, $contenu]);

$_SESSION['success'] = "Message envoyé avec succès.";
header("Location: envoyer_message.php");
exit;
?>
