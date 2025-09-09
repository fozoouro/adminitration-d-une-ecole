<?php
$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$classe = $_POST['classe'] ?? 0;
$annee  = $_POST['annee'] ?? 0;

$stmt = $pdo->prepare("
    SELECT c.id_cours, m.nom_matiere, u.nom, u.prenom
    FROM Cours c
    JOIN Matiere m ON c.id_matiere = m.id_matiere
    JOIN Enseignant e ON c.id_enseignant = e.id_enseignant
    JOIN Utilisateur u ON e.id_utilisateur = u.id_utilisateur
    WHERE c.id_classe = ? AND c.id_annee = ?
");
$stmt->execute([$classe, $annee]);
$cours = $stmt->fetchAll();

echo '<option value="">-- Sélectionner --</option>';
foreach ($cours as $c) {
    echo '<option value="'.$c['id_cours'].'">'.$c['nom_matiere']." - ".$c['prenom']." ".$c['nom'].'</option>';
}
