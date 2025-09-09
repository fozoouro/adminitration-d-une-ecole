<?php
    session_start();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: connexion.php");
        exit;
    }

    $pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id_eleve = $_POST['id_eleve'] ?? '';
    $id_annee = $_POST['id_annee'] ?? '';
    $montant = $_POST['montant'] ?? '';
    $periode = $_POST['periode'] ?? '';
    $mode_paiement = $_POST['mode_paiement'] ?? '';

    if (!$id_eleve || !$id_annee || !$montant || !$periode || !$mode_paiement) {
        header("Location: enregistrement_paiement.php?id_annee=$id_annee&error=1");
        exit;
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO Paiement (id_eleve, id_annee, date_paiement, montant, periode, mode_paiement)
            VALUES (?, ?, NOW(), ?, ?, ?)
        ");
        $stmt->execute([$id_eleve, $id_annee, $montant, $periode, $mode_paiement]);

        header("Location: enregistrement_paiement.php?id_annee=$id_annee&success=1");
        exit;
    } catch (Exception $e) {
        header("Location: enregistrement_paiement.php?id_annee=$id_annee&error=1");
        exit;
    }
?>
