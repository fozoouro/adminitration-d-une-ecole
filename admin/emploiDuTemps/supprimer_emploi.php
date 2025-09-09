<?php
    session_start();
    $pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id     = $_GET['id']     ?? null;
    $annee  = $_GET['annee']  ?? null;
    $classe = $_GET['classe'] ?? null;

    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM emploi_du_temps WHERE id_emploi=?");
        $stmt->execute([$id]);
        $_SESSION['success'] = "Cours supprimé.";
    }

    header("Location: emploi_classe.php?annee=$annee&classe=$classe");
    exit;
?>