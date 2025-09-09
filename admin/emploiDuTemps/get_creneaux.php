<?php
$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$cours = $_POST['cours'] ?? null;
$enseignant = $_POST['enseignant'] ?? null;
$classe = $_POST['classe'] ?? null;
$annee  = $_POST['annee'] ?? null;
$jour   = $_POST['jour'] ?? null;

if (!$cours || !$enseignant || !$classe || !$annee || !$jour) {
    exit("<option value=''>Paramètres manquants</option>");
}

// Récupérer tous les créneaux
$creneaux = $pdo->query("SELECT * FROM Creneau ORDER BY numero")->fetchAll();

foreach ($creneaux as $cr) {
    $id_cr = $cr['numero'];

    // Vérifier si occupé par la classe ou l'enseignant
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM emploi_du_temps e
        JOIN Cours c ON e.id_cours = c.id_cours
        WHERE e.id_annee=? AND e.jour=? AND e.id_creneau=? 
          AND (e.id_classe=? OR c.id_enseignant=?)
    ");
    $stmt->execute([$annee, $jour, $id_cr, $classe, $enseignant]);

    if ($stmt->fetchColumn() == 0) {
        echo "<option value='{$id_cr}'>{$cr['numero']} (".substr($cr['heure_debut'],0,5)." - ".substr($cr['heure_fin'],0,5).")</option>";
    }
}
