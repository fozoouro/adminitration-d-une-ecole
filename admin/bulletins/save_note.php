<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

try {
    $id_annee = $_POST['annee'];
    $id_classe = $_POST['classe'];
    $id_cours = $_POST['cours'];
    $type_note = $_POST['type_note'];
    $notes = $_POST['notes']; // tableau id_eleve => note

    foreach ($notes as $id_eleve => $note) {
        if ($note !== '') {
            $stmt = $pdo->prepare("INSERT INTO Note (id_eleve, id_cours, id_annee, type_note, note, date_saisie) 
                                   VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$id_eleve, $id_cours, $id_annee, $type_note, $note]);
        }
    }

    $_SESSION['success'] = "Les notes ont été enregistrées avec succès ✅.";
} catch (Exception $e) {
    $_SESSION['error'] = "Erreur lors de l'enregistrement : " . $e->getMessage();
}

header("Location: ajouter_note.php?annee=$id_annee&classe=$id_classe&cours=$id_cours");
exit;
?>
