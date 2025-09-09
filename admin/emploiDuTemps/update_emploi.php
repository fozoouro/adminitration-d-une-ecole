<?php
    session_start();
    $pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id_emploi = $_POST['id_emploi'] ?? null;
    $cours     = $_POST['cours']     ?? null;
    $annee     = $_POST['annee']     ?? null;
    $classe    = $_POST['classe']    ?? null;

    if (!$id_emploi || !$cours || !$annee || !$classe) {
        $_SESSION['error'] = "Champs manquants.";
        header("Location: emploi_classe.php");
        exit;
    }

    try {
        // 🔹 Récup info du créneau actuel
        $stmt = $pdo->prepare("SELECT jour, id_creneau FROM emploi_du_temps WHERE id_emploi=?");
        $stmt->execute([$id_emploi]);
        $emploi = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$emploi) {
            throw new Exception("Créneau introuvable.");
        }

        $jour      = $emploi['jour'];
        $id_creneau = $emploi['id_creneau'];

        // 🔹 Récupérer l'enseignant du nouveau cours
        $stmt = $pdo->prepare("SELECT id_enseignant FROM Cours WHERE id_cours=?");
        $stmt->execute([$cours]);
        $id_enseignant = $stmt->fetchColumn();

        if (!$id_enseignant) {
            throw new Exception("Cours introuvable.");
        }

        // 🔹 Vérif chevauchement pour la classe (sauf ce même créneau)
        $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM emploi_du_temps 
            WHERE id_classe=? AND id_annee=? AND jour=? AND id_creneau=? AND id_emploi<>?
        ");
        $stmt->execute([$classe, $annee, $jour, $id_creneau, $id_emploi]);
        if ($stmt->fetchColumn() > 0) {
            throw new Exception("Ce créneau est déjà occupé pour la classe.");
        }

        // 🔹 Vérif chevauchement pour l’enseignant (sauf ce même créneau)
        $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM emploi_du_temps e
            JOIN Cours c ON e.id_cours = c.id_cours
            WHERE c.id_enseignant=? AND e.id_annee=? AND e.jour=? AND e.id_creneau=? AND e.id_emploi<>?
        ");
        $stmt->execute([$id_enseignant, $annee, $jour, $id_creneau, $id_emploi]);
        if ($stmt->fetchColumn() > 0) {
            throw new Exception("L'enseignant a déjà cours à cette heure.");
        }

        // 🔹 Mise à jour
        $stmt = $pdo->prepare("UPDATE emploi_du_temps SET id_cours=? WHERE id_emploi=?");
        $stmt->execute([$cours, $id_emploi]);

        $_SESSION['success'] = "Créneau modifié avec succès.";

    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }

    header("Location: emploi_classe.php?annee=$annee&classe=$classe");
    exit;
?>