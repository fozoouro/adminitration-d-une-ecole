<?php
$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$annee = $_POST['annee'] ?? 0;

$stmt = $pdo->prepare("SELECT DISTINCT cl.id_classe, cl.nom_classe
                       FROM Inscription i
                       JOIN Classe cl ON i.id_classe = cl.id_classe
                       WHERE i.id_annee = ?");
$stmt->execute([$annee]);
$classes = $stmt->fetchAll();

echo '<option value="">-- Sélectionner --</option>';
foreach ($classes as $cl) {
    echo '<option value="'.$cl['id_classe'].'">'.$cl['nom_classe'].'</option>';
}
