<?php
$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id_eleve = $_GET['id'] ?? 0;
$id_annee = $_GET['id_annee'] ?? 0;

if(!$id_eleve || !$id_annee) {
    echo json_encode(['reste' => 0]);
    exit;
}

$stmt = $pdo->prepare("
    SELECT f.montant AS montant_total,
           IFNULL(SUM(p.montant),0) AS montant_paye
    FROM Inscription i
    INNER JOIN FraisScolarite f ON i.id_classe = f.id_classe AND i.id_annee = f.id_annee
    LEFT JOIN Paiement p ON p.id_eleve = i.id_eleve AND p.id_annee = i.id_annee
    WHERE i.id_eleve = ? AND i.id_annee = ?
    GROUP BY f.montant
");
$stmt->execute([$id_eleve, $id_annee]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

$reste = $data ? ($data['montant_total'] - $data['montant_paye']) : 0;

header('Content-Type: application/json');
echo json_encode(['reste' => $reste]);
