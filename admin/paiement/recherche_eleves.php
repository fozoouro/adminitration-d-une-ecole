<?php
$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$q = $_GET['q'] ?? '';
$id_annee = $_GET['id_annee'] ?? 0;

if(!$id_annee) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("
    SELECT e.id_eleve, u.nom, u.prenom, c.nom_classe
    FROM Eleve e
    INNER JOIN Utilisateur u ON e.id_utilisateur = u.id_utilisateur
    INNER JOIN Inscription i ON e.id_eleve = i.id_eleve
    INNER JOIN Classe c ON i.id_classe = c.id_classe
    WHERE (u.nom LIKE :q OR u.prenom LIKE :q)
      AND i.id_annee = :id_annee
    ORDER BY u.nom ASC
");
$stmt->execute([':q' => "%$q%", ':id_annee' => $id_annee]);
$eleves = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($eleves);
