<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$annee   = $_POST['annee']   ?? null;
$classe  = $_POST['classe']  ?? null;
$jour    = $_POST['jour']    ?? null;
$creneau = $_POST['creneau'] ?? null;
$cours   = $_POST['cours']   ?? null;

if (!$annee || !$classe || !$jour || !$creneau || !$cours) {
    $_SESSION['error'] = "Champs manquants.";
    header("Location: emploi_classe.php");
    exit;
}

try {
    // Vérifier le prof du cours
    $stmt = $pdo->prepare("SELECT id_enseignant FROM Cours WHERE id_cours=?");
    $stmt->execute([$cours]);
    $id_enseignant = $stmt->fetchColumn();

    // Vérif chevauchement pour la classe
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM emploi_du_temps 
        WHERE id_classe=? AND id_annee=? AND jour=? AND id_creneau=?");
    $stmt->execute([$classe,$annee,$jour,$creneau]);
    if ($stmt->fetchColumn() > 0) {
        throw new Exception("Ce créneau est déjà occupé pour la classe.");
    }

    // Vérif chevauchement pour l’enseignant
    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM emploi_du_temps e
        JOIN Cours c ON e.id_cours = c.id_cours
        WHERE c.id_enseignant=? AND e.id_annee=? AND e.jour=? AND e.id_creneau=?");
    $stmt->execute([$id_enseignant,$annee,$jour,$creneau]);
    if ($stmt->fetchColumn() > 0) {
        throw new Exception("L'enseignant a déjà cours à cette heure.");
    }

    // Insérer
    $stmt = $pdo->prepare("INSERT INTO emploi_du_temps (id_cours, id_classe, id_annee, jour, id_creneau)
                           VALUES (?,?,?,?,?)");
    $stmt->execute([$cours,$classe,$annee,$jour,$creneau]);

    $_SESSION['success'] = "Cours ajouté avec succès.";
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
}

header("Location: emploi_classe.php?annee=$annee&classe=$classe");
exit;
