<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id_classe = $_POST['classe'] ?? null;
$id_annee  = $_POST['annee'] ?? null;

if ($id_classe && $id_annee) {
    $stmt = $pdo->prepare("
        SELECT c.id_cours, m.nom_matiere, u.nom, u.prenom
        FROM Cours c
        JOIN Matiere m ON c.id_matiere = m.id_matiere
        JOIN Enseignant e ON c.id_enseignant = e.id_enseignant
        JOIN Utilisateur u ON e.id_utilisateur = u.id_utilisateur
        WHERE c.id_classe = ? AND c.id_annee = ?
        ORDER BY m.nom_matiere
    ");
    $stmt->execute([$id_classe, $id_annee]);
    $cours = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($cours) {
        foreach ($cours as $co) {
            echo '<option value="'.$co['id_cours'].'">'
                . htmlspecialchars($co['nom_matiere']." (".$co['prenom']." ".$co['nom'].")")
                .'</option>';
        }
    } else {
        echo '<option value="">Aucun cours trouvé</option>';
    }
}
?>
