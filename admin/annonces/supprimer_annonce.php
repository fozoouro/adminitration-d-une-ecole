<?php
    session_start();
    $pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id = $_GET['id'] ?? null;

    if (!$id) {
        $_SESSION['error'] = "Annonce introuvable.";
        header("Location: liste_annonces.php");
        exit;
    }

    // Supprimer l'annonce
    $stmt = $pdo->prepare("DELETE FROM Annonce WHERE id_annonce = ?");
    $stmt->execute([$id]);

    $_SESSION['success'] = "Annonce supprimée avec succès.";
    header("Location: liste_annonces.php");
    exit;
?>