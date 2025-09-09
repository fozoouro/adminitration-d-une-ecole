<?php
    header('Content-Type: application/json');

    try {
        include 'connexion.php';
    } catch (PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
        exit;
    }

    $niveau = $_GET['niveau'] ?? '';

    if ($niveau) {
        // Correction : id_niveau au lieu de NIVEAU
        $sql = "SELECT id_classe AS ID_CLASSE, nom_classe AS NOM_CLASSE FROM Classe WHERE id_niveau = :niveau";
        $stmt = $bdd->prepare($sql);
        $stmt->execute([':niveau' => $niveau]);
        $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($classes);
    } else {
        echo json_encode([]);
    }
?>
